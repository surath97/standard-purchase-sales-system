
<!-- Content Wrapper. Contains page content -->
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
        Invoice Details
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="11"
      data-table-export-name="Invoice Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Invoice Details<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="11"
      data-table-export-name="Invoice Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Invoice Details<br>From - <?php echo $from ?> To - <?php echo $to ?>
      <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('Report_4/submit_invoice_Report'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">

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
                <div class="col-sm-2">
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
                <div class="col-sm-2">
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
                <!-- <div class="col-sm-2">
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
                </div> -->
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Customer</label>
                    <div class="col-sm-12">
                      <select name="customer"  id="customer" class="form-control required select2"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($customers)){
                          foreach($customers as $cus){ ?>
                            <option value="<?php  echo $cus->cusName; ?>"  <?php if($cus->cusName == $customer )echo 'selected'; ?>  > <?php  echo $cus->cusName; ?></option>
                          <?php } } ?>
                      </select>
                      <?php echo form_error('customer'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="from" class="col-sm-12"> Class</label>
                    <div class="col-sm-12">
                      <select name="class"  id="class" class="form-control required select2"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($classes) ){
                          foreach($classes as $cls){ ?>
                            <option value="<?php  echo $cls->className; ?>"  <?php if($cls->className == $class )echo 'selected'; ?>  > <?php  echo $cls->className; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('class'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> Site</label>
                    <div class="col-sm-12">
                      <select name="site"  id="site" class="form-control required select2"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?php if(!empty($sites) ){
                          foreach($sites as $site){ ?>
                            <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected )echo 'selected'; ?>  > <?php  echo $site->siteName; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('site'); ?>
                    </div>
                  </div>
                </div>

                <!-- Search bar -->
                <div class="col-sm-2">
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
              <!-- <div class="panel-body well"> -->
                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
                  <div class="">
                    <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                      <thead>
                        <tr>
                          <th style="text-align: center " >Number</th>
                          <th style="text-align: center" >Date</th>
                          <th style="text-align: center" >Name</th>
                          <th style="text-align: center" >Site</th>
                          <th style="text-align: center" >Class</th>
                          <th style="text-align: center" >Item code</th>
                          <th style="text-align: center" >Item Description</th>
                          <th style="text-align: center" >Qty</th>
                          <th style="text-align: center" >Unit Price</th>
                          <th style="text-align: center" >Discount</th>
                          <th style="text-align: center" >Amount</th>
                          <th style="text-align: center" ></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 0;

                        $type = '';
                        $total_amount = 0;
                        $total_balance = 0;
                        $previousType = '';

                        $total_NBT= 0;
                        $NBT_balance =0;

                        $total_VAT= 0;
                        $VAT_balance =0;

                        $total_Descount= 0;
                        $Descount_balance =0;


                        if (!empty($table_data)) {
                          foreach ($table_data as $t_data) {

                            $i++;
                            $type = $t_data->SerialNo;

                            if ($i == 1){  // Only For the First row
                              ?>
                              <tr>
                                <td colspan="11"></td>
                                <!--                                                            <td colspan="2"></td>
                                <td><b><?php // echo $type; ?></b></td>
                                <td colspan="2"></td>-->
                              </tr>
                              <?php
                              //                                                    continue;
                            }// end of first column


                            // for other rows
                            IF($i>1){ // new add ------**

                              $previousType = $table_data[($i - 2)]->SerialNo;
                            }
                            //                                                echo '$previousType='.($i-1).' '.$previousType;
                            if( ($previousType == $type) || ($i == 1) ){



                              $NBT_balance = $t_data->FooterNBTAmount;

                              $VAT_balance = $t_data->FooterVATAmount;

                              $Descount_balance += $t_data->DiscountAmount;

                              $total_balance = $t_data->TotalAmount;

                              if($type!=""){
                                ?>
                                <!--all rows data view row reject one data set // allowed another data set-->
                                <tr>
                                  <td  style="text-align: left" > <?php echo $t_data->SerialNo; ?></td>
                                  <td  style="text-align: center" > <?php echo $t_data->Date; ?></td>
                                  <td  style="text-align: left" ><?php echo $t_data->Customer; ?> </td>
                                  <td  style="text-align: left" > <?php echo $t_data->Site; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->Class; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->ItemCode; ?></td>
                                  <td  style="text-align: left" > <?php echo $t_data->ItemDescription; ?></td>
                                  <td  style="text-align: right" > <?php echo $t_data->Qty; ?></td>
                                  <td  style="text-align: right" > <?php echo number_format($t_data->UnitPrice,'2','.',','); ?></td>
                                  <td  style="text-align: right" > <?php echo number_format($t_data->DiscountAmount,'2','.',','); ?></td>
                                  <td style="text-align: right"> <?php echo number_format($t_data->SubItemAmount,'2','.',','); ?></td>
                                    
                                  <td  class="text-blue text-right"  style="text-align: center" ><form target='_blank' action='<?php echo base_url("Transaction_con/select_id");?>' method='post'><button class="btn btn-link fa fa-hand-o-up "></button><input type='hidden' name='serial' id='serial' value='<?php echo $t_data->SerialNo;?>'><input type='hidden' name='type' id='type' value='Invoice'></form></td>
                                </tr>
                                <?php
                              }
                            }
                            else { // if new type
                              if($previousType!=""){
                                //                                 --------- over one recode end type total
                                ?>
                                <?php
                                //                                                            echo "<pre>";
                                //                                                            print_r($t_data);
                                //                                                            ?>
                                <tr>
                                  <td colspan="5"></td>
                                  <td colspan="5"><b>NBT</b></td>
                                  <td style="text-align: right" ><b><?php echo number_format($NBT_balance,'2','.',','); ?></b></td>
                                </tr>
                                <tr>
                                  <td colspan="5"></td>
                                  <td colspan="5"><b>VAT</b></td>
                                  <td style="text-align: right" ><b><?php echo number_format($VAT_balance,'2','.',',');?></b></td>
                                </tr>
                                <tr class="pdf-header-2">
                                  <td colspan="5"></td>
                                  <td colspan="4"><b><?php echo 'Total '; ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format($Descount_balance,'2','.',','); ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                </tr>
                                <?php

                                $total_NBT += $NBT_balance;
                                $NBT_balance = 0;
                                $NBT_balance =$t_data->FooterNBTAmount;

                                $total_VAT += $VAT_balance;
                                $VAT_balance = 0;
                                $VAT_balance =$t_data->FooterVATAmount;

                                $total_Descount += $Descount_balance;
                                $Descount_balance = 0;
                                $Descount_balance +=$t_data->DiscountAmount;


                                $total_amount += $total_balance;
                                $total_balance = 0;
                                $total_balance = $t_data->TotalAmount;


                              }
                              ?>
                              <tr>
                                <td colspan="11"></td>
                              </tr>
                              <!--                                                        <tr>
                              <td><b><?php // echo $type; ?></b></td>
                              <td colspan="4"></td>
                            </tr>-->
                            <?php
                            if($type!=""){ //add new line
                              ?>
                              <!--  1< reult set frist row result set-->
                              <tr>
                                <td  style="text-align: left" > <?php echo $t_data->SerialNo; ?></td>
                                <td  style="text-align: center" > <?php echo $t_data->Date; ?></td>
                                <td  style="text-align: left" ><?php echo $t_data->Customer; ?> </td>
                                <td  style="text-align: left" > <?php echo $t_data->Site; ?></td>
                                <td  style="text-align: left" > <?php echo $t_data->Class; ?></td>
                                <td  style="text-align: left" > <?php echo $t_data->ItemCode; ?></td>
                                <td  style="text-align: left" > <?php echo $t_data->ItemDescription; ?></td>
                                <td  style="text-align: right" > <?php echo $t_data->Qty; ?></td>
                                <td  style="text-align: right" > <?php echo number_format($t_data->UnitPrice,'2','.',','); ?></td>
                                <td  style="text-align: right" > <?php echo number_format($t_data->DiscountAmount,'2','.',','); ?></td>
                                <td style="text-align: right"> <?php echo number_format($t_data->SubItemAmount,'2','.',','); ?></td>
                                <td  class="text-blue text-right"  style="text-align: center" ><form target='_blank' action='<?php echo base_url("Transaction_con/select_id");?>' method='post'><button class="btn btn-link fa fa-hand-o-up "></button><input type='hidden' name='serial' id='serial' value='<?php echo $t_data->SerialNo;?>'><input type='hidden' name='type' id='type' value='Invoice'></form></td>
                            
                              </tr>
                              <?php
                              continue;
                              //                                                    break;
                            }
                          }

                          ?>

                          <?php


                        } // end of for loop


                        $total_NBT += $NBT_balance;
                        $total_VAT += $VAT_balance;
                        $total_Descount += $Descount_balance;

                        $total_amount += $total_balance;




                        ?>
                        <!--last data set last row  total amount-->
                        <tr>
                          <td colspan="5"></td>
                          <td colspan="5"><b>NBT</b></td>
                          <td style="text-align: right" ><b><?php echo number_format( $NBT_balance,'2','.',','); ?></b></td>
                        </tr>
                        <tr>
                          <td colspan="5"></td>
                          <td colspan="5"><b>VAT</b></td>
                          <td style="text-align: right" ><b><?php echo number_format($VAT_balance,'2','.',',');?></b></td>
                        </tr>
                        <tr class="pdf-header-2">
                          <td colspan="5"></td>
                          <td colspan="4"><b><?php echo 'Total '; ?></b></td>
                          <td style="text-align: right"><b><?php echo number_format($Descount_balance,'2','.',','); ?></b></td>
                          <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                        </tr>
                        <!-- external row -->
                        <tr>
                          <td style="text-align: center" colspan="11"></td>
                        </tr>
                        <!--all  recode totals-->
                        <tr class="pdf-header-1">
                          <td colspan="10" styles="text-align: center"><b>Total </b></td>
                          <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                        </tr>
                        <?php
                      } ?>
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
