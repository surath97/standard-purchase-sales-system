<!-- Content Wrapper. Contains page content -->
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
        Credit & Debit Notes Schedule
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="10"
      data-table-export-name="Credit and Debit Notes Schedule From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Credit and Debit Notes Schedule<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="10"
      data-table-export-name="Credit and Debit Notes Schedule From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Credit and Debit Notes Schedule<br>From - <?php echo $from ?> To - <?php echo $to ?>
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
            <form class="form-horizontal" action="<?php echo base_url('Tax_report_con/submitcr_dbNotesSchedule'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2" style="width : 14%;">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Dates</label>
                    <div class="col-md-12">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2" style="width : 8%;">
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
                <div class="col-sm-2" style="width : 8%;">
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
                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                  <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                  <!--                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>-->
                  <!--                                        window.top.location.href='--><?PHP //echo base_url('Report_three/OutputScheduleReport');?><!--'-->
                  <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat" onclick="setTimeout1();"><i class="fa fa-file-excel-o"></i> Convert to CSV</button>
                  <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                </div>
              </div><!-- /.box-footer -->
            </form>
            <!--<hr>-->
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;  padding-top:0px;">
          <div class="">
            <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
              <thead>
                <tr>
                  <th style="text-align: center" >Serial No</th>
                  <th style="text-align: center" >TIN No</th>
                  <th style="text-align: center" >Invoice Date</th>
                  <th style="text-align: center" >Invoice No</th>
                  <!--<th style="text-align: center" >Memo</th>-->
                  <th style="text-align: center" >Tax Credit / Tax Debit Note</th>
                  <th style="text-align: center" >Date of Tax Credit / Tax Debit Note</th>
                  <th style="text-align: center" >Tax Credit No. / Tax Debit Note No.</th>
                  <th style="text-align: center" >Value of Tax Credit Note / Tax Debit Note</th>
                  <th style="text-align: center" >VAT Amount</th>
                  <th style="text-align: center" >Issued By Me</th>
                  <th style="text-align: center" ></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 0;

                $type = '';
                $previousType = '';
                //                                        $total_amount = 0;
                $total_balance = 0;
                $total_tax_amount = 0;
                $total_InPut_net_amount = 0;
                $total_InPut_tax_amount = 0;
                $total_OutPut_net_amount = 0;
                $total_OutPut_tax_amount = 0;
                $total_crdb=0;
                $total_crdb_tax=0;

                if (!empty($table_data)) {
                  foreach ($table_data as $t_data) {
                    $i++;
                    $type = $t_data->TaxType;

                    if ($i == 1){  // Only For the First Row

                      //                                                    continue;
                    }// end of first row


                    // for other rows
                    IF($i>1){
                      $previousType = $table_data[($i - 2)]->TaxType;
                    }
                    //                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                    //                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                    if( ($i == 1)  || ($previousType == $type) ){
                      $total_balance += $t_data->NetAmount;
                      $total_tax_amount += $t_data->{'VAT Amount'};
                      //                                                    $total_qty += $t_data->Qty;
                      ?>
                      <tr>
                        <td style="text-align: center;"> <?php echo $i; ?></td>
                        <td>  <?php echo $t_data->TinNo; ?> </td>
                        <td> <?php echo $t_data->LoadedDate; ?></td>
                        <td style="text-align: right" > <?php echo $t_data->LoadedNo; ?></td>
                        <td style="text-align: center;">
                          <?php
                          if ($t_data->Type=='GRN-R')
                          echo 'Debit';
                          else
                          echo 'Credit';
                          //echo $t_data->Memo;
                          ?>
                        </td>
                        <td style="text-align: center;"> <?php echo date('m/d/Y', strtotime($t_data->Date)); ?></td>
                        <td style="text-align: center;" > <?php echo $t_data->No; ?></td>
                        <td style="text-align: right;"> <?php $total_crdb+=$t_data->NetAmount; echo number_format(($t_data->NetAmount*-1),'2','.',','); ?></td>
                        <td style="text-align: right"> <?php $total_crdb_tax+=$t_data->{'VAT Amount'}; echo number_format(($t_data->{'VAT Amount'}*-1),'2','.',','); ?></td>
                        <td style="text-align: center;"> <?php echo 'Y';//echo number_format($t_data->NetAmount,'2','.',','); ?></td>
                      </tr>
                      <?php
                    }
                    else { // if new type


                      //                                                echo $previousType;
                      if($previousType == 'InPut'){

                        //                                                    echo $previousType.'<br>';
                        $total_InPut_net_amount = $total_balance;
                        $total_InPut_tax_amount = $total_tax_amount;
                        //                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
                      }
                      else if($previousType == 'OutPut'){
                        //                                                    exit('opdfgfdgfggd');
                        $total_OutPut_net_amount = $total_balance;
                        $total_OutPut_tax_amount = $total_tax_amount;
                        //                                                    echo $previousType.'<br>';
                        //                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
                      }

                      $total_balance = 0;
                      $total_tax_amount = 0;
                      $total_balance += $t_data->NetAmount;
                      $total_tax_amount += $t_data->{'VAT Amount'};



                      ?>
                      <tr>
                        <td style="text-align: left;"> <?php echo $i; ?></td>
                        <td style="text-align: left;">  <?php echo $t_data->TinNo; ?> </td>
                        <td style="text-align: center;"> <?php echo $t_data->LoadedDate; ?></td>
                        <td style="text-align: left" > <?php echo $t_data->LoadedNo; ?></td>
                        <td style="text-align: center;">
                          <?php
                          if ($t_data->Type=='GRN-R')
                          echo 'Debit';
                          else
                          echo 'Credit';
                          //echo $t_data->Memo;
                          ?>
                        </td>
                        <td style="text-align: left;"> <?php echo date('m/d/Y', strtotime($t_data->Date)); ?></td>
                        <td style="text-align: left;" > <?php echo $t_data->No; ?></td>
                        <td style="text-align: right;"> <?php $total_crdb+=$t_data->NetAmount; echo number_format(($t_data->NetAmount*-1),'2','.',','); ?></td>
                        <td style="text-align: right"> <?php $total_crdb_tax+=$t_data->{'VAT Amount'}; echo number_format(($t_data->{'VAT Amount'}*-1),'2','.',','); ?></td>
                        <td style="text-align: center;"> <?php echo 'Y';//echo number_format($t_data->NetAmount,'2','.',','); ?></td>
                        <td  class="text-blue text-right"  style="text-align: center" ><i class="fa fa-hand-o-up "></i></td>
                      </tr>
                      <?php
                      continue;
                      //                                                    break;
                    }

                    ?>

                    <?php


                  } // end of for loop
                  if($previousType == 'InPut'){

                    //                                                    echo $previousType.'<br>';
                    $total_InPut_net_amount = $total_balance;
                    $total_InPut_tax_amount = $total_tax_amount;
                    //                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
                  }
                  else if($previousType == 'OutPut'){
                    //                                                    exit('opdfgfdgfggd');
                    $total_OutPut_net_amount = $total_balance;
                    $total_OutPut_tax_amount = $total_tax_amount;
                    //                                                    echo $previousType.'<br>';
                    //                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
                  }
                  //                                                echo $total_InPut_net_amount.'<->'. $total_OutPut_net_amount
                  ?>
                  <!--                                        <tr>-->
                  <!--                                            <td><b>--><?php //echo 'Total '. $type; ?><!--</b></td>-->
                  <!--                                            <td style="text-align: center" colspan="7"></td>-->
                  <!--                                            <td style="text-align: right"><b>--><?php //echo number_format($total_balance,'2','.',','); ?><!--</b></td>-->
                  <!--                                            <td style="text-align: right"><b>--><?php //echo number_format($total_tax_amount,'2','.',','); ?><!--</b></td>-->
                  <!--                                        </tr>-->
                  <!--                                        <tr>-->
                  <!--                                            <td style="text-align: center" colspan="10"></td>-->
                  <!--                                        </tr>-->
                  <tr class="pdf-header-1">
                    <td styles="text-align: center" colspan="7"><b>Total </b></td>
                    <td style="text-align: right" ><b><u><?php echo number_format( $total_crdb*-1,'2','.',','); ?></u></b></td>
                    <td style="text-align: right" ><b><u><?php echo number_format($total_crdb_tax*-1,'2','.',','); //number_format( ($total_OutPut_net_amount - $total_InPut_net_amount),'2','.',','); ?></u></b></td>
                    <td></td>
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
  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
function setTimeout1() {

  setTimeout(function() {
    window.top.location.href="<?PHP echo base_url('Tax_report_con/cr_dbNotesSchedule');?>";
  }, 2000);
}
</script>
