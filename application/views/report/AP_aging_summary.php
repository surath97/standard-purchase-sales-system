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
        AP Aging Summary
      </h1>
    </div>
    <div class="col-sm-6 pull-right" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="7" data-table-export-name="AP Aging Summary As Of <?php echo $to; echo (!empty($cus)? ' ('.$cus.')': '');?>" data-table-export-heading="AP Aging Summary As Of - <?php echo $to ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  style="border-radius: 4px;" data-table="table_report" data-table-cols="7" data-table-export-name="AP Aging Summary As Of <?php echo $to ?>" data-table-export-heading="AP Aging Summary As Of - <?php echo $to ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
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
              <form class="form-horizontal" action="<?php echo base_url('Vendor_reports/aging_summary'); ?>" method="post">
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-3 hide">
                    <div class="">
                      <label for="dates" class="col-sm-3 control-label hide">Dates:</label>
                      <div class="col-sm-9">
                        <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                          <?php foreach ($this->date_range_types as $value): ?>
                            <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                          <?php endforeach; ?>
                        </select>
                        <?php echo form_error('dates'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4 hide ">
                    <div class="">
                      <label for="from" class="col-sm-4 control-label"> From:</label>
                      <div class="col-sm-8 ">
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
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="from" class="col-sm-12"> Vendor</label>
                      <div class="col-sm-12">
                        <select name="customer" class="form-control selectize">
                          <option value="">All</option>
                          <?php foreach ($vendorList as $value)
                          {?>
                            <option <?php if($cus==$value->cusName){?> selected=""<?php } ?> ><?php echo $value->cusName;?></option>
                          <?php }?>
                        </select>

                        <?php echo form_error('from'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="to" class="col-sm-12"> As of</label>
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

                  <div class="col-sm-2 checkb">
                    <div class="form-group" style="margin: 2px 10px;color: #666;">
                      <input id="box-3" type="checkbox" name="nopd" id="nopd" value="1" <?php if($nopd==1){echo "checked";}?>>
                      <label for="box-3" style="color: #666;"><b>Without PD</b></label>
                    </div>
                  </div>

                  <!-- <div class="col-sm-3">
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

                  <style>
                  .checkb input[type="checkbox"] { display: none; }

                  .checkb input[type="checkbox"] + label {
                    display: block;
                    position: relative;
                    padding-left: 35px;
                    margin-bottom: 20px;
                    font: 14px/20px 'Open Sans', Arial, sans-serif;
                    color: #ddd;
                    cursor: pointer;
                    -webkit-user-select: none;
                    -moz-user-select: none;
                    -ms-user-select: none;
                  }

                  .checkb input[type="checkbox"] + label:last-child { margin-bottom: 0; }

                  .checkb input[type="checkbox"] + label:before {
                    content: '';
                    display: block;
                    width: 20px;
                    height: 20px;
                    border: 1px solid #6cc0e5;
                    position: absolute;
                    left: 0;
                    top: 0;
                    opacity: .6;
                    -webkit-transition: all .12s, border-color .08s;
                    transition: all .12s, border-color .08s;
                  }

                  .checkb input[type="checkbox"]:checked + label:before {
                    width: 10px;
                    top: -5px;
                    left: 5px;
                    border-radius: 0;
                    opacity: 1;
                    border-top-color: transparent;
                    border-left-color: transparent;
                    -webkit-transform: rotate(45deg);
                    transform: rotate(45deg);
                  }
                  .dt-button{
                    display:none !important;
                  }
                  </style>



                  <div class="col-sm-6 pull-right hide" style="width: 595px">

                    <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <button type="button" onclick="$('.dt-button.buttons-pdf.buttons-html5').trigger('click');" value="create_report"  name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    <button type="button" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                    <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                    <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                    <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                  </div>
                </div>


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
                      <th style="text-align: center" >Name</th>
                      <th style="text-align: center" >Current</th>
                      <th style="text-align: center" >1-30</th>
                      <th style="text-align: center" >31-60</th>
                      <th style="text-align: center" >61-90</th>
                      <th style="text-align: center" >>90</th>
                      <th style="text-align: center" >Total</th>
                      <th class="text-blue text-right" style="text-align: center" style="width:3%;"><i class="fa fa-hand-o-up "></i></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $prev   =   "";
                    $final_total    =   0;
                    $sub_total      =   0;
                    $i              =   0;
                    $openingBal     =   0;
                    $v              =   0;

                    $data_1         =   array();
                    $data_2         =   array();
                    $data_3         =   array();
                    $data_4         =   array();
                    $data_5         =   array();

                    $inc_1          =   0;
                    $inc_2          =   0;
                    $inc_3          =   0;
                    $inc_4          =   0;
                    $inc_5          =   0;

                    $all_total      =   0;
                    $all_total1      =   0;
                    $all_total2      =   0;
                    $all_total3      =   0;
                    $all_total4      =   0;
                    $all_total5      =   0;

                    foreach($table_data as $row){

                      if($row->debit!=0){
                        $base_amount    =   $row->debit* -1;
                      }else{
                        $base_amount    =   $row->credit ;
                      }

                      if($base_amount<>0){
                        $all_total+=$base_amount;
                        if(empty($row->due_date)){
                          $due_date   =   $row->date;
                        }else{
                          $due_date   =   $row->due_date;
                        }
                        $date1          =   date_create($due_date);
                        $date2          =   date_create($to);
                        $diff           =   date_diff($date1,$date2);
                        $aging          =   $diff->format("%a");

                        if(!isset($data_1[$row->cusName]['o_7'])){
                          $data_1[$row->cusName]['o_7']=0;
                        }

                        if($to<$due_date){
                          $aging  =  "";
                        }
                        if($aging<1){
                          $data_1[$row->cusName]['cusName']=$row->cusName;
                          if(!isset($data_1[$row->cusName]['o_1'])){
                            $data_1[$row->cusName]['o_1']=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }else{
                            $data_1[$row->cusName]['o_1']+=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }
                          $all_total1+=$base_amount;
                        }else if($aging<31){
                          $data_1[$row->cusName]['cusName']=$row->cusName;
                          if(!isset($data_1[$row->cusName]['o_2'])){
                            $data_1[$row->cusName]['o_2']=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;


                          }else{
                            $data_1[$row->cusName]['o_2']+=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }

                          $all_total2+=$base_amount;
                        }else if($aging<61){
                          $data_1[$row->cusName]['cusName']=$row->cusName;
                          if(!isset($data_1[$row->cusName]['o_3'])){
                            $data_1[$row->cusName]['o_3']=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }else{
                            $data_1[$row->cusName]['o_3']+=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }
                          $all_total3+=$base_amount;
                        }else if($aging<91){
                          $data_1[$row->cusName]['cusName']=$row->cusName;
                          if(!isset($data_1[$row->cusName]['o_4'])){
                            $data_1[$row->cusName]['o_4']=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }else{
                            $data_1[$row->cusName]['o_4']+=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }
                          $all_total4+=$base_amount;
                        }else{
                          $data_1[$row->cusName]['cusName']=$row->cusName;
                          if(!isset($data_1[$row->cusName]['o_5'])){
                            $data_1[$row->cusName]['o_5']=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }else{
                            $data_1[$row->cusName]['o_5']+=$base_amount;
                            $data_1[$row->cusName]['o_7']+=$base_amount;
                          }
                          $all_total5+=$base_amount;
                        }
                      }
                    }

                    $v=0;
                    $prev   =   "";
                    $prev   =   "";
                    ?>

                    <?php

                    foreach($data_1 as $row){
                      /*if(round($row['o_7'],2)<>0){*/
                      ?>
                      <tr>
                        <td style="text-align: left" ><?php echo $row['cusName'];?></td>
                        <td style="text-align: right" ><?php echo number_format($row['o_1'],2);?></td>
                        <td style="text-align: right" ><?php echo number_format($row['o_2'],2);?></td>
                        <td style="text-align: right" ><?php echo number_format($row['o_3'],2);?></td>
                        <td style="text-align: right" ><?php echo number_format($row['o_4'],2);?></td>
                        <td style="text-align: right" ><?php echo number_format($row['o_5'],2);?></td>
                        <td style="text-align: right" ><?php echo number_format($row['o_7'],2);?></td>
                        <td class="text-blue text-right" style="text-align: center;width:5%;"><form action="<?php echo base_url('Vendor_reports/aging_details'); ?>" method="post" target="_blank"><input type="hidden" name="view_report" value="view_report"><input type="hidden" name="dates" value="All"><input type="hidden" name="from" value="<?php echo $from; ?>"><input type="hidden" name="to" value="<?php echo $to; ?>"><input type="hidden" name="customer" value="<?php echo $row['cusName']; ?>"><button type="submit" class="btn btn-link fa fa-hand-o-up"></button></form> </td>
                      </tr>

                      <?php
                      /*  }*/
                    }
                    ?>


                    <tr>
                      <th style="text-align: left; text-decoration:inherit;" ><b>Final Total</b></th>

                      <th style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($all_total1,2);?></b></th>
                      <th style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($all_total2,2);?></b></th>
                      <th style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($all_total3,2);?></b></th>
                      <th style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($all_total4,2);?></b></th>
                      <th style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($all_total5,2);?></b></th>
                      <th style="text-align: right; text-decoration:inherit;"><b><?php echo number_format($all_total,2);?></b></th>

                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div><!-- /.box -->

      </div><!-- /.box-body -->
      <div class="apnel-footer">
        <!--Footer-->
      </div><!-- /.box-footer-->
    </div><!-- /.box -->

  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
$(document).ready(function(){
  $('.selectize').select2();
});
</script>
