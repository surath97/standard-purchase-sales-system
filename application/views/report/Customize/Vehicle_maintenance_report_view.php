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
        Vehicle Maintenance Report
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="6"
      data-table-export-name="Vehicle Maintenance Report "
      data-table-export-heading="Vehicle Maintenance Report<br> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="6"
      data-table-export-name="Vehicle Maintenance Report "
      data-table-export-heading="Vehicle Maintenance Report<br>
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
            <form class="form-horizontal" action="<?php echo base_url('Vehicle_maintenance_report_con/submit_VM'); ?>" method="post">
              <div class="panel-body">
                <div class="col-sm-3 hide">

                  <div class="form-group">
                    <label for="dates" class="col-sm-4 control-label ">Dates</label>
                    <div class="col-sm-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required selectize" >
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3 ">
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
                <div class="col-sm-3 ">
                  <div class="form-group">
                    <label for="to" class="col-sm-2 control-label"> To</label>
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
                <div class="col-md-3 hide">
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
                    <label for="selVehicle" class="col-sm-4 control-label ">Vehicle</label>
                    <div class="col-sm-8 no-padding">
                      <select name="selVehicle"  id="selVehicle" class="form-control required selectize"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($vehicles)){
                          foreach($vehicles as $vehi){ ?>
                            <option value="<?php  echo $vehi->vehicle_number; ?>"  <?php if($vehi->vehicle_number == $vehicle )echo 'selected'; ?>  > <?php  echo $vehi->vehicle_number; ?></option>
                          <?php } } ?>
                        </select>
                        <?php echo form_error('selVehicle'); ?>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-12 row">
                    <div class="col-sm-6 form-group">
                      <label for="account_se" class="col-sm-2 control-label ">Account</label>
                      <div class="col-sm-8 no-padding">
                        <?php $account = $accountCmbData['rowCount'];?>
                        <select name="account_se" class="form-control-sm required selectize" id="account_se" style="margin-left:5px;">
                            <option value="All">All</option>
                            <?php  for ($j = 0; $j < $account; $j++) { ?>
                                <option value="<?php echo $accountCmbData[$j]['value']; ?>" <?php if($accountCmbData[$j]['value'] == $accounts )echo 'selected'; ?>><?php echo $accountCmbData[$j]['text']; ?></option>
                            <?PHP } ?>
                        </select>
                        <?php echo form_error('selVehicle'); ?>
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
                    <table style="font-size: 10pt;background-color: #fff;width:100%;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                      <thead>
                        <tr>
                          <th style="text-align: center" >Date</th>
                          <th style="text-align: center" >Meter</th>
                          <th style="text-align: center" >Value</th>
                          <th style="text-align: center" >Description</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php


                        $i = 0;

                        $type = '';

                        $total_balance = 0;
                        $total_Amount=0;
                        $total_NBT= 0;
                        $total_Value= 0;
                        $prevMeter = 0;
                        $currentMeter = 0;
                        $milage = 0;
                        $LPKM = 0;

                        $previousType = '';




                        if (!empty($table_data)) {
                          foreach ($table_data as $t_data) {

                            $i++;
                            $type = $t_data->id;

                            // for other rows
                            IF($i>1){ // new add ------**
                              $previousType = $table_data[($i - 2)]->id;
                            }
                            //                                                echo '$previousType='.($i-1).' '.$previousType;
                            if( ($previousType == $type) || ($i == 1) ){

                              //                                                   only 1st row total balance

                              $total_balance += $t_data->Total;

                              $total_Amount += $t_data->Amount;
                              $total_NBT += $t_data->NBT;
                              $total_Value += $t_data->total;


                              if($type!=""){
                                ?>
                                <!--all rows data view row reject one data set // allowed another data set-->
                                <tr>
                                  <td  style="text-align: center" > <?php echo $t_data->date; ?></td>
                                  <td  style="text-align: right" > <?php echo number_format($t_data->odo); ?></td>
                                  <td  style="text-align: right" > <?php echo number_format($t_data->amount,'2','.',','); ?></td>
                                  <td style="text-align: left"><b><?php echo $t_data->description; ?></b></td>
                                </tr>
                                <?php
                              }
                            }
                            else { // if new type
                              if($previousType!=""){
                                //                                 --------- over one recode end type total
                                ?>

                                <?php

                                //                                            ----------------------------------------------------
                                $total_Amount+= $t_data->Amount;
                                $total_NBT += $t_data->NBT;
                                $total_Value += $t_data->total;
                                $total_balance += $t_data->Total;

                              }
                              ?>
                              <!--
                              <?php
                              if($type!=""){ //add new line

                                $prevMeter = $table_data[($i - 2)]->meter;
                                $currentMeter = $t_data->meter;
                                $milage = $currentMeter - $prevMeter;
                                $LPKM = $milage/($t_data->total/$t_data->rate);
                              ?>
                              <!--  1< reult set frist row result set-->
                              <tr>
                                  <td  style="text-align: center" > <?php echo $t_data->date; ?></td>
                                  <td  style="text-align: right" > <?php echo number_format($t_data->odo); ?></td>
                                  <td  style="text-align: right" > <?php echo number_format($t_data->amount,'2','.',','); ?></td>
                                  <td style="text-align: left"><b><?php echo $t_data->description; ?></b></td>
                              </tr>
                              <?php
                              continue;
                              //      break;
                            }
                          }

                          ?>

                          <?php


                        } // end of for loop

                        //                 ***************************only 1st row**********************

                        ?>
                        <!--last data set last row  total amount-->

                        <!-- external row -->
                        <!-- <tr>
                          <td style="text-align: center" colspan="9"></td>
                        </tr> -->
                        <!--all  recode totals----->
                        <!-- <tr class="pdf-header-1 hide">
                          <td colspan="2" styles="text-align: center"><b>Total </b></td>
                          <td style="text-align: right" ><b><u><?php echo number_format($total_Amount,'2','.',','); ?></u></b></td>
                          <td style="text-align: right" ><b><u><?php echo number_format($total_NBT,'2','.',','); ?></u></b></td>
                          <td style="text-align: right" ><b><u><?php echo number_format($total_Value,'2','.',','); ?></u></b></td>
                          <td style="text-align: right" ><b><u><?php echo number_format($total_balance,'2','.',','); ?></u></b></td>
                        </tr> -->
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

      <script>
        // $(document).ready(function(){
        //     $('.selectize').select2();
        // });
      </script>

    </section><!-- /.content -->
  </div> <!-- /.content-wrapper -->
