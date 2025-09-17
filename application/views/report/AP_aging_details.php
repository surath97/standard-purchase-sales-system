<style>
  .select2-container--default .select2-selection--single .select2-selection__arrow b{
    margin-top: 4px;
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
        AP Aging Details
      </h1>
    </div>
    <div class="col-sm-6 pull-right" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="11" data-table-export-name="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? $cus:'' ?>" data-table-export-heading="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? '('.$cus.')':'' ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="11" data-table-export-name="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? $cus:'' ?>" data-table-export-heading="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? '('.$cus.')':'' ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>

  <!-- Main content -->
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
          <div id="info"></div>
          <div class="">
            <div class="">
              <form class="form-horizontal" action="<?php echo base_url('Vendor_reports/aging_details'); ?>" method="post">
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-3 hide">
                    <div class="form-group">
                      <label for="dates" class="col-sm-3 control-label "> Dates:</label>
                      <div class="col-sm-9">
                        <select name="dates"  id="erp_date_range_category_select" class="form-control required" >
                          <?php foreach ($this->date_range_types as $value): ?>
                            <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                          <?php endforeach; ?>
                        </select>
                        <?php echo form_error('dates'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4 hide">
                    <div class="form-group">
                      <label for="from" class="col-sm-4 control-label"> From:</label>
                      <div class="col-sm-8 ">
                        <div class=" input-group">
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
                      <div class="col-sm-12 ">
                        <div class=" input-group">
                          <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                          <!-- <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div> -->
                        </div>
                        <?php echo form_error('to'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="from" class="col-sm-12"> Vendor</label>
                      <div class="col-sm-12 ">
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



                  <div class="col-sm-6 pull-right hide"  style="width: 595px">

                    <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <button type="button" onclick="$('.dt-button.buttons-pdf.buttons-html5').trigger('click');" value="create_report"  name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    <button type="button" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                    <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                    <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                    <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="clearfix"></div>
          <!-- <div class="panel-body well"> -->
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
              <div class="">
                <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                  <thead>
                    <tr>
                      <th style="text-align: center" ></th>
                      <th style="text-align: center" >Type</th>
                      <th style="text-align: center" >Date</th>
                      <th style="text-align: center" >Number</th>
                      <th style="text-align: center" >Site</th>
                      <th style="text-align: center" >Class</th>
                      <th style="text-align: center" >Name</th>
                      <th style="text-align: center" >Terms</th>
                      <th style="text-align: center" >Due Date</th>
                      <th style="text-align: center" >Aging</th>
                      <th style="text-align: center" >Open Balance</th>
                      <th class="text-blue text-right" style="text-align: center" class="remove" ><i class="fa fa-hand-o-up "></i></th>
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
                    $today          =   date("Y-m-d");


                    foreach($table_data as $row){

                      if($row->debit!=0){
                        $base_amount    =   $row->debit * -1;
                      }else{
                        $base_amount    =   $row->credit;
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

                        if($to<$due_date){
                          $aging  =  "";
                        }

                        if($aging<1){
                          $data_1[$inc_1]['type']=$row->type;
                          $data_1[$inc_1]['date']=$row->date;
                          $data_1[$inc_1]['serialNo']=$row->serialNo;
                          $data_1[$inc_1]['cusName']=$row->cusName;
                          $data_1[$inc_1]['class']=$row->class;
                          $data_1[$inc_1]['site']=$row->site;
                          $data_1[$inc_1]['aging']=$aging;
                          $data_1[$inc_1]['due_date']=$due_date;
                          $data_1[$inc_1]['terms']="";
                          $data_1[$inc_1]['base_amount']=$base_amount;
                          $inc_1++;
                        }else if($aging<31){
                          $data_2[$inc_2]['type']=$row->type;
                          $data_2[$inc_2]['date']=$row->date;
                          $data_2[$inc_2]['serialNo']=$row->serialNo;
                          $data_2[$inc_2]['cusName']=$row->cusName;
                          $data_2[$inc_2]['class']=$row->class;
                          $data_2[$inc_2]['site']=$row->site;
                          $data_2[$inc_2]['aging']=$aging;
                          $data_2[$inc_2]['due_date']=$due_date;
                          $data_2[$inc_2]['terms']="";
                          $data_2[$inc_2]['base_amount']=$base_amount;
                          $inc_2++;
                        }else if($aging<61){
                          $data_3[$inc_3]['type']=$row->type;
                          $data_3[$inc_3]['date']=$row->date;
                          $data_3[$inc_3]['serialNo']=$row->serialNo;
                          $data_3[$inc_3]['cusName']=$row->cusName;
                          $data_3[$inc_3]['class']=$row->class;
                          $data_3[$inc_3]['site']=$row->site;
                          $data_3[$inc_3]['aging']=$aging;
                          $data_3[$inc_3]['due_date']=$due_date;
                          $data_3[$inc_3]['terms']="";
                          $data_3[$inc_3]['base_amount']=$base_amount;
                          $inc_3++;
                        }else if($aging<91){
                          $data_4[$inc_4]['type']=$row->type;
                          $data_4[$inc_4]['date']=$row->date;
                          $data_4[$inc_4]['serialNo']=$row->serialNo;
                          $data_4[$inc_4]['cusName']=$row->cusName;
                          $data_4[$inc_4]['class']=$row->class;
                          $data_4[$inc_4]['site']=$row->site;
                          $data_4[$inc_4]['aging']=$aging;
                          $data_4[$inc_4]['due_date']=$due_date;
                          $data_4[$inc_4]['terms']="";
                          $data_4[$inc_4]['base_amount']=$base_amount;
                          $inc_4++;
                        }else{
                          $data_5[$inc_5]['type']=$row->type;
                          $data_5[$inc_5]['date']=$row->date;
                          $data_5[$inc_5]['serialNo']=$row->serialNo;
                          $data_5[$inc_5]['cusName']=$row->cusName;
                          $data_5[$inc_5]['class']=$row->class;
                          $data_5[$inc_5]['site']=$row->site;
                          $data_5[$inc_5]['aging']=$aging;
                          $data_5[$inc_5]['due_date']=$due_date;
                          $data_5[$inc_5]['terms']="";
                          $data_5[$inc_5]['base_amount']=$base_amount;
                          $inc_5++;
                        }
                      }
                    }

                    $v=0;
                    $prev   =   "";
                    $prev   =   "";
                    ?>

                    <?php if(count($data_1)>0){?>
                      <tr>
                        <td style="text-align: center" ><b>Current</b></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: center" ></td>
                      </tr>

                      <?php
                      $sub_total  =   0;
                      foreach($data_1 as $row){?>

                        <tr>
                          <td style="text-align: left" ></td>
                          <td style="text-align: left" ><?php echo $row['type'];?></td>
                          <td style="text-align: center;background-color: <?php if ($row['date'] > $today) {echo $this->highlightedColor;} ?>" ><?php echo $row['date'];?></td>
                          <td style="text-align: left" ><?php echo $row['serialNo'];?></td>
                          <td style="text-align: left" ><?php echo $row['site'];?></td>
                          <td style="text-align: left" ><?php echo $row['class'];?></td>
                          <td style="text-align: left" ><?php echo $row['cusName'];?></td>
                          <td style="text-align: left" ><?php echo $row['terms'];?></td>
                          <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                          <td style="text-align: right" ><?php echo $row['aging'];?></td>
                          <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
                          <td style="text-align: center" >
                            <form
                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                            method="post" target="_blank">
                            <input type="hidden" name="view_report" value="view_report">
                            <input type="hidden" name="dates" value="All">
                            <input type="hidden" name="from" value="<?php echo $from; ?>">
                            <input type="hidden" name="to" value="<?php echo $to; ?>">
                            <input type="hidden" name="type"
                            value="<?php echo $row['type'];?>">
                            <input type="hidden" name="serialNo"
                            value="<?php echo $row['serialNo'];?>">
                            <input type="hidden" name="filter"
                            value="<?php // echo $t_data->accountSubName;
                            ?>">
                            <button type="submit"
                            class="btn btn-link fa fa-hand-o-up"></button>
                          </form>
                        </td>
                      </tr>


                      <?php
                      $sub_total+=$row['base_amount'];
                    }
                    ?>

                    <tr>
                      <td style="text-align: center" ><b>Total Current</b></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: right" ><b><?php echo number_format($sub_total,2);?></b></td>
                      <td style="text-align: center" ></td>
                    </tr>

                  <?php } ?>


                  <!-- ONE TO THIRTY -->
                  <?php if(count($data_2)>0){?>
                    <tr>
                      <td style="text-align: left" colspan="10"><b>1 - 30</b></td>
                      <td style="text-align: center"></td>
                      <td style="text-align: center"></td>
                    </tr>
                    <?php
                    $sub_total  =   0;
                    foreach($data_2 as $row){?>
                      <tr>
                        <td style="text-align: left" ></td>
                        <td style="text-align: left" ><?php echo $row['type'];?></td>
                        <td style="text-align: center;background-color: <?php if ($row['date'] > $today) {echo $this->highlightedColor;} ?>" ><?php echo $row['date'];?></td>
                        <td style="text-align: left" ><?php echo $row['serialNo'];?></td>
                        <td style="text-align: left" ><?php echo $row['site'];?></td>
                        <td style="text-align: left" ><?php echo $row['class'];?></td>
                        <td style="text-align: left" ><?php echo $row['cusName'];?></td>
                        <td style="text-align: left" ><?php echo $row['terms'];?></td>
                        <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                        <td style="text-align: right" ><?php echo $row['aging'];?></td>
                        <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
                        <td style="text-align: center" >
                          <form
                          action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                          method="post" target="_blank">
                          <input type="hidden" name="view_report" value="view_report">
                          <input type="hidden" name="dates" value="All">
                          <input type="hidden" name="from" value="<?php echo $from; ?>">
                          <input type="hidden" name="to" value="<?php echo $to; ?>">
                          <input type="hidden" name="type"
                          value="<?php echo $row['type'];?>">
                          <input type="hidden" name="serialNo"
                          value="<?php echo $row['serialNo'];?>">
                          <input type="hidden" name="filter"
                          value="<?php // echo $t_data->accountSubName;
                          ?>">
                          <button type="submit"
                          class="btn btn-link fa fa-hand-o-up"></button>
                        </form>
                      </td>
                    </tr>
                    <?php
                    $sub_total+=$row['base_amount'];
                  }
                  ?>
                  <tr>
                    <td style="text-decoration:unset;" colspan="10"><b>Total 1 - 30</b></td>
                    <td style="text-align: right; text-decoration:unset;" ><b><?php echo number_format($sub_total,2);?></b></td>
                    <td style="text-align: center"></td>
                  </tr>
                <?php } ?>
                <!-- THIRTY TO SIXTY -->
                <?php if(count($data_3)>0){?>
                  <tr>
                    <td style="text-align: left" colspan="10"><b>31 - 60</b></td>
                    <td style="text-align: center" ></td>
                    <td style="text-align: center" ></td>
                  </tr>
                  <?php
                  $sub_total  =   0;
                  foreach($data_3 as $row){?>
                    <tr>
                      <td style="text-align: left" ></td>
                      <td style="text-align: left" ><?php echo $row['type'];?></td>
                      <td style="text-align: center;background-color: <?php if ($row['date'] > $today) {echo $this->highlightedColor;} ?>" ><?php echo $row['date'];?></td>
                      <td style="text-align: left" ><?php echo $row['serialNo'];?></td>
                      <td style="text-align: left" ><?php echo $row['site'];?></td>
                      <td style="text-align: left" ><?php echo $row['class'];?></td>
                      <td style="text-align: left" ><?php echo $row['cusName'];?></td>
                      <td style="text-align: left" ><?php echo $row['terms'];?></td>
                      <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                      <td style="text-align: right" ><?php echo $row['aging'];?></td>
                      <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
                      <td style="text-align: center" >
                        <form
                        action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                        method="post" target="_blank">
                        <input type="hidden" name="view_report" value="view_report">
                        <input type="hidden" name="dates" value="All">
                        <input type="hidden" name="from" value="<?php echo $from; ?>">
                        <input type="hidden" name="to" value="<?php echo $to; ?>">
                        <input type="hidden" name="type"
                        value="<?php echo $row['type'];?>">
                        <input type="hidden" name="serialNo"
                        value="<?php echo $row['serialNo'];?>">
                        <input type="hidden" name="filter"
                        value="<?php // echo $t_data->accountSubName;
                        ?>">
                        <button type="submit"
                        class="btn btn-link fa fa-hand-o-up"></button>
                      </form>
                    </td>
                  </tr>


                  <?php
                  $sub_total+=$row['base_amount'];
                }
                ?>

                <tr>
                  <td style="text-decoration:unset;" colspan="10"><b>Total 31 - 60</b></td>
                  <td style="text-align: right; text-decoration:unset;" ><b><?php echo number_format($sub_total,2);?></b></td>
                  <td style="text-align: center"></td>
                </tr>
              <?php } ?>
              <?php if(count($data_4)>0){?>
                <tr>
                  <td style="text-align: left" colspan="10"><b>61 - 90</b></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                </tr>

                <?php
                $sub_total  =   0;
                foreach($data_4 as $row){?>

                  <tr>
                    <td style="text-align: left" ></td>
                    <td style="text-align: left" ><?php echo $row['type'];?></td>
                    <td style="text-align: center;background-color: <?php if ($row['date'] > $today) {echo $this->highlightedColor;} ?>" ><?php echo $row['date'];?></td>
                    <td style="text-align: left" ><?php echo $row['serialNo'];?></td>
                    <td style="text-align: left" ><?php echo $row['site'];?></td>
                    <td style="text-align: left" ><?php echo $row['class'];?></td>
                    <td style="text-align: left" ><?php echo $row['cusName'];?></td>
                    <td style="text-align: left" ><?php echo $row['terms'];?></td>
                    <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                    <td style="text-align: right" ><?php echo $row['aging'];?></td>
                    <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
                    <td style="text-align: center" >
                      <form
                      action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                      method="post" target="_blank">
                      <input type="hidden" name="view_report" value="view_report">
                      <input type="hidden" name="dates" value="All">
                      <input type="hidden" name="from" value="<?php echo $from; ?>">
                      <input type="hidden" name="to" value="<?php echo $to; ?>">
                      <input type="hidden" name="type"
                      value="<?php echo $row['type'];?>">
                      <input type="hidden" name="serialNo"
                      value="<?php echo $row['serialNo'];?>">
                      <input type="hidden" name="filter"
                      value="<?php // echo $t_data->accountSubName;
                      ?>">
                      <button type="submit"
                      class="btn btn-link fa fa-hand-o-up"></button>
                    </form>
                  </td>
                </tr>
                <?php
                $sub_total+=$row['base_amount'];
              }
              ?>
              <tr>
                <td colspan="10" style="text-decoration:unset;" ><b>Total 61 - 90</b></td>
                <td style="text-align: right; text-decoration:unset;" ><b><?php echo number_format($sub_total,2);?></b></td>
                <td style="text-align: center" ></td>
              </tr>
            <?php } ?>
            <!-- SIXTY TO NINETY -->
            <?php if(count($data_5)>0){?>
              <tr>
                <td style="text-align: center" ><b>>90/b></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                  <td style="text-align: center" ></td>
                </tr>
                <?php
                $sub_total  =   0;
                foreach($data_5 as $row){?>
                  <tr>
                    <td style="text-align: left" ></td>
                    <td style="text-align: left" ><?php echo $row['type'];?></td>
                    <td style="text-align: center;background-color: <?php if ($row['date'] > $today) {echo $this->highlightedColor;} ?>" ><?php echo $row['date'];?></td>
                    <td style="text-align: left" ><?php echo $row['serialNo'];?></td>
                    <td style="text-align: left" ><?php echo $row['site'];?></td>
                    <td style="text-align: left" ><?php echo $row['class'];?></td>
                    <td style="text-align: left" ><?php echo $row['cusName'];?></td>
                    <td style="text-align: left" ><?php echo $row['terms'];?></td>
                    <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                    <td style="text-align: right" ><?php echo $row['aging'];?></td>
                    <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
                    <td style="text-align: center" >
                      <form
                      action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                      method="post" target="_blank">
                      <input type="hidden" name="view_report" value="view_report">
                      <input type="hidden" name="dates" value="All">
                      <input type="hidden" name="from" value="<?php echo $from; ?>">
                      <input type="hidden" name="to" value="<?php echo $to; ?>">
                      <input type="hidden" name="type"
                      value="<?php echo $row['type'];?>">
                      <input type="hidden" name="serialNo"
                      value="<?php echo $row['serialNo'];?>">
                      <input type="hidden" name="filter"
                      value="<?php // echo $t_data->accountSubName;
                      ?>">
                      <button type="submit"
                      class="btn btn-link fa fa-hand-o-up"></button>
                    </form>
                  </td>
                </tr>


                <?php
                $sub_total+=$row['base_amount'];
              }
              ?>

              <tr>
                <td style="text-decoration:unset;" colspan="10"><b>Total >90</b></td>
                <td style="text-align: right; text-decoration:unset;" ><b><?php echo number_format($sub_total,2);?></b></td>
                <td style="text-align: center"></td>
              </tr>
            <?php } ?>


            <tr style="">
              <td style="text-decoration:inherit;" colspan="10"><b>Final Total</b></td>
              <td style="text-align: right; text-decoration:inherit;" ><b><?php echo number_format($all_total,2);?></b></td>
              <td style="text-align: center" ></td>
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
  $('#table_report tbody tr td:last-child').addClass('remove');
});
</script>
