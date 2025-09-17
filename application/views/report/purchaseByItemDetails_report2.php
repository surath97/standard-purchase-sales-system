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
        Purchase by Item Details
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="10"
      data-table-export-name="Purchase by Item Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Purchase by Item Details<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" data-table-width="0,0,0,0,40" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="10"
      data-table-export-name="Purchase by Item Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Purchase by Item Details<br>From - <?php echo $from ?> To - <?php echo $to ?>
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
            <form class="form-horizontal" action="<?php echo base_url('Report_three/submitPurchaseByItemDetailsReport'); ?>" method="post">
              <div class="panel-body">
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="dates" class="col-sm-4 control-label ">Dates</label>
                    <div class="col-sm-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required" >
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
                    <label for="dates" class="col-sm-4 control-label ">Items</label>
                    <div class="col-sm-8 no-padding">
                      <select name="customer"  id="customer" class="form-control required"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($items)){
                          foreach($items as $cus){ ?>
                            <option value="<?php  echo $cus->subName2; ?>"  <?php if($cus->subName2 == $customer ) {echo 'selected'; }?>  > <?php  echo $cus->subName; ?></option>
                          <?php } } ?>
                        </select>
                        <?php echo form_error('customer'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-3">
                    <div class="form-group">
                      <label for="from" class="col-sm-4 control-label"> Class</label>
                      <div class="col-sm-8 no-padding">
                        <select name="class"  id="class" class="form-control required"  >
                          <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                          <option value="Unclassified" <?php if($class == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                          <?php if(!empty($classes) ){
                            foreach($classes as $cls){ ?>
                              <option value="<?php  echo $cls->className; ?>"  <?php if($cls->className == $class ) {echo 'selected';} ?>  > <?php  echo $cls->className; ?></option>
                            <?php } }?>
                          </select>
                          <?php echo form_error('class'); ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="form-group">
                        <label for="to" class="col-sm-4 control-label"> Site</label>
                        <div class="col-sm-8 no-padding">
                          <select name="site"  id="site" class="form-control required"  >
                            <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                            <option value="Unclassified" <?php if($site_selected == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                            <?php if(!empty($sites) ){
                              foreach($sites as $site){ ?>
                                <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected ) {echo 'selected';} ?>  > <?php  echo $site->siteName; ?></option>
                              <?php } }?>
                            </select>
                            <?php echo form_error('site'); ?>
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
                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                        <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                      </div>
                    </div><!-- /.box-footer -->
                  </form>
                  <!--<hr>-->
                </div>
              </div>
              <div class="">
                <div class="panel-body well">
                  <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
                    <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                      <thead>
                        <tr>
                          <th style="text-align: center" >Item     </th>
                          <th style="text-align: center" >Type     </th>
                          <th style="text-align: center" >Date     </th>
                          <th style="text-align: center" >Number   </th>
                          <th style="text-align: center" >Vendor </th>
                          <th style="text-align: center" >Class    </th>
                          <th style="text-align: center" >Site     </th>
                          <th style="text-align: center" >Qty      </th>
                          <th style="text-align: center" >Amount   </th>
                          <th style="text-align: center" >Balance  </th>
                        </tr>
                      </thead>


                      <tbody>
                        <?php
                        $i = 0;

                        $type = '';
                        $total_amount = 0;
                        $total_balance = 0;
                        $total_qty = 0;
                        $final_total_qty = 0;
                        $pre_item = '';
                        $item_total = 0;
                        $item_qty = 0;

                        if (!empty($table_data)) {
                          foreach ($table_data as $t_data) {
                            $i++;
                            $type = $t_data->ItemType;

                            if ($i == 1){  // Only For the First Row
                              ?>
                              <tr>
                                <td colspan="10"><b><?php echo $type; ?></b></td>
                              </tr>
                              <tr>
                                <td colspan="10"><b><?php echo $t_data->Item; ?></b></td>
                              </tr>
                              <?php
                              //                                                    $item_qty += $t_data->Qty;
                              //                                                    $item_total +=  $t_data->ItemTotalAmount;
                              //                                                    continue;
                            }// end of first row

                            // for other rows
                            IF($i>1){
                              $previousType = $table_data[($i - 2)]->ItemType;
                              $pre_item = $table_data[($i - 2)]->Item;
                            } else {
                              $previousType = '';
                              $pre_item = '';
                            }
                            //                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                            //                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';

                            if( ($i == 1)  || ($previousType == $type) ){
                              $total_balance += $t_data->ItemTotalAmount;
                              $total_qty += $t_data->Qty;
                              if( ($i != 1)  && ($pre_item != $t_data->Item) ){
                                //                                                        echo '<br>'. $i.' - '.$pre_item. ' - '.$t_data->Item;
                                //                                                        $item_qty += $t_data->Qty;
                                //                                                        $item_total +=  $t_data->ItemTotalAmount;
                                ?>

                                <tr class="pdf-header-2">
                                  <td colspan="7"><b><?php echo 'Total '.$pre_item; ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format($item_qty,'2','.',','); ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format($item_total,'2','.',','); ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format($item_total,'2','.',','); ?></b></td>
                                </tr>
                                <?php
                                $item_qty  = 0;
                                $item_total  = 0;
                                ?>

                                <tr>
                                  <td colspan="10"><b><?php echo $t_data->Item; ?></b></td>
                                </tr>
                              <?php  }
                              $item_qty += $t_data->Qty;
                              $item_total +=  $t_data->ItemTotalAmount;
                              ?>

                              <tr>
                                <td><span class="remove"><?php echo $t_data->Item; ?></span></td>
                                <td> <?php echo $t_data->Type; ?></td>
                                <td> <?php echo $t_data->Date; ?></td>
                                <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                <td> <?php echo $t_data->Customer; ?></td>
                                <td> <?php echo $t_data->Class; ?></td>
                                <td> <?php echo $t_data->Site; ?></td>
                                <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                              </tr>
                              <?php
                            }
                            else { // if new type

                              ?>
                              <tr class="pdf-header-2">
                                <td colspan="7"><b><?php echo 'Total '.$pre_item; ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($item_qty,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($item_total,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($item_total,'2','.',','); ?></b></td>
                              </tr>

                              <tr class="pdf-header-2">
                                <td colspan="7"><b><?php echo 'Total '.$previousType; ?></b></td>
                                <td style="text-align: right" class="overline" ><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                                <td style="text-align: right" class="overline" ><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                <td style="text-align: right" class="overline" ><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                              </tr>
                              <?php
                              $total_amount += $total_balance;
                              $total_balance = 0;
                              $total_balance += $t_data->ItemTotalAmount;

                              $final_total_qty += $total_qty;
                              $total_qty = 0;
                              $total_qty += $t_data->Qty;

                              $item_qty = 0;
                              $item_total =  0;
                              $item_qty += $t_data->Qty;
                              $item_total +=  $t_data->ItemTotalAmount;
                              ?>
                              <tr>
                                <td colspan="10"></td>
                              </tr>
                              <tr>
                                <td colspan="10"><b><?php echo $type; ?></b></td>
                              </tr>

                              <tr>
                                <td colspan="10"><b><?php echo $t_data->Item; ?></b></td>
                              </tr>

                              <?php

                              ?>
                              <tr>
                                <td><span class="remove"><?php echo $t_data->Item; ?></span></td>
                                <td> <?php echo $t_data->Type; ?></td>
                                <td> <?php echo $t_data->Date; ?></td>
                                <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                <td> <?php echo $t_data->Customer; ?></td>
                                <td> <?php echo $t_data->Class; ?></td>
                                <td> <?php echo $t_data->Site; ?></td>
                                <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                              </tr>
                              <?php
                              continue;
                            }

                            ?>

                            <?php


                          } // end of for loop
                          $total_amount += $total_balance;
                          $final_total_qty += $total_qty;
                          ?>

                          <tr class="pdf-header-2">
                            <td colspan="7"><b><?php echo 'Total '.$pre_item; ?></b></td>
                            <td style="text-align: right" ><b><?php echo number_format($item_qty,'2','.',','); ?></b></td>
                            <td style="text-align: right" ><b><?php echo number_format($item_total,'2','.',','); ?></b></td>
                            <td style="text-align: right" ><b><?php echo number_format($item_total,'2','.',','); ?></b></td>
                          </tr>
                          <tr class="pdf-header-2">
                            <td colspan="7"><b><?php echo 'Total '. $type; ?></b></td>
                            <td style="text-align: right" class="overline" ><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                            <td style="text-align: right" class="overline" ><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                            <td style="text-align: right" class="overline" ><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                          </tr>
                          <tr>
                            <td style="text-align: center" colspan="10"></td>
                          </tr>
                          <tr class="pdf-header-1">
                            <td colspan="7" styles="text-align: center"><b>Total  </b></td>
                            <td style="text-align: right"  ><span  class="underline" ><b> <?php echo number_format($final_total_qty,'2','.',','); ?></b></span></td>
                            <td style="text-align: right"  ><span  class="underline" ><b> <?php echo number_format($total_amount,'2','.',','); ?>   </b></span></td>
                            <td style="text-align: right"  ><span  class="underline" ><b> <?php echo number_format($total_amount,'2','.',','); ?>   </b></span></td>
                          </tr>
                          <?php
                        } ?>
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
