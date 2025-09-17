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
        Write Cheque Details
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="14"
      data-table-export-name="Write Cheque Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Write Cheque Details<br>From - <?php echo $from ?> To - <?php echo $to ?>"
      value="create_report" name="create_report" class="pdf-export hide btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="14"
      data-table-export-name="Write Cheque Details From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Write Cheque Details<br>From - <?php echo $from ?> To - <?php echo $to ?>"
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
            <form class="form-horizontal" action="<?php echo base_url('Report_5/submit_Write_Cheque_detail'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2" style="width : 14%;">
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
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Category</label>
                    <div class="col-sm-12">
                      <select name="category"  id="category" class="form-control required select2"  >
                        <option value="">All</option>
                        <option value="Customer" <?php  if($customer == 'Customer' )echo 'selected'; ?>>Customer</option>
                        <option value="Vendor" <?php  if($customer == 'Vendor' )echo 'selected'; ?>>Vendor</option>
                        <option value="OtherName" <?php  if($customer == 'OtherName' )echo 'selected'; ?>>Other Name</option>
                      </select>
                      <?php echo form_error('category'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="names" class="col-sm-12"> Names</label>
                    <div class="col-sm-12">
                      <select name="names"  id="names" class="form-control required select2"  >
                        <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                        <?PHP if(isset($names_list)){
                          foreach ($names_list as $name_list) {
                            ?>
                            <option value="<?PHP echo $name_list->Name; ?>"<?PHP if ($class==$name_list->Name) echo 'selected';?>><?PHP echo $name_list->Name; ?></option>
                            <?PHP
                          }
                        }?>
                      </select>
                      <?php echo form_error('name'); ?>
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
                        <th style="text-align: center" >Number</th>
                        <th style="text-align: center;width:8%" >Date</th>
                        <th style="text-align: center" >Name</th>
                        <th style="text-align: center" >Cheque No</th>
                        <th style="text-align: center;width:8%" >Cheque Date</th>
                        <th style="text-align: center" >Memo</th>
                        <th style="text-align: center" >Item</th>
                        <th style="text-align: center" >Item Description</th>
                        <th style="text-align: center" >Account</th>
                        <th style="text-align: center" >Class</th>
                        <th style="text-align: center" >Site</th>
                        <th style="text-align: center" >Rep</th>
                        <th style="text-align: center" >Debit</th>
                        <th style="text-align: center" >Credit</th>
                        <th style="text-align: center" >Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 0;

                      $type = '';
                      $total_amount = 0;
                      $total_balance = 0;
                      $previousType = '';


                      $Debit_balance =0;
                      $total_Debit= 0;

                      $Credit_balance =0;
                      $total_Credit= 0;


                      if (!empty($table_data)) {
                        foreach ($table_data as $t_data) {

                          $i++;
                          $type = $t_data->Number;
                          $Date = $t_data->Date;
                          // $name = $t_data->PayTo;
                          // $name = $t_data->VenCus;
                          $name = $t_data->Name;

                          if ($i == 1){  // Only For the First row
                            ?>
                            <tr>
                              <td style="text-align: left"><?php echo $type; ?></td>
                              <td style="text-align: center"><?php echo $Date; ?></td>
                              <td style="text-align: left;"><?php echo $name; ?></td>
                              <td colspan="2"></td>
                              <td style="text-align: left;"><?php  echo $t_data->HeaderMemo; ?></td>
                              <td colspan="2"></td>
                              <td style="text-align: left;"><?php  echo $t_data->HeaderAccount; ?></td>
                              <td colspan="4"></td>
                              <td style="text-align: right;"><?php echo number_format($t_data->HeaderCreditAmount,'2','.',',');  ?></td>
                            </tr>
                            <?php
                            //                                                    continue;
                          }// end of first column


                          // for other rows
                          IF($i>1){ // new add ------**

                            $previousType = $table_data[($i - 2)]->Number;
                          }
                          //                                                echo '$previousType='.($i-1).' '.$previousType;
                          if( ($previousType == $type) || ($i == 1) ){



                            $Debit_balance += $t_data->ExpenseDebitAmount+$t_data->ItemDebitAmount ;
                            // $Debit_balance += $t_data->ItemDebitAmount;

                            $Credit_balance = $t_data->HeaderCreditAmount;

                            //
                            if($type!=""){
                              ?>
                              <!--all rows data view row reject one data set // allowed another data set-->
                              <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td  style="text-align: right" ><?php echo $t_data->ChequeNO;  ?> </td>
                                <td  style="text-align: center" > <?php echo $t_data->ChequeDate; ?></td>
                                <td  style="text-align: left;" > <?php echo $t_data->ExpenseMemo; ?></td>
                                <td  style="text-align: left" > <?php echo $t_data->Item; ?></td>
                                <td  style="text-align: left" > <?php echo $t_data->Description; ?></td>
                                <td  style="text-align: left;" > <?php echo  $t_data->ItemAccount. $t_data->ExpenseAccount; ?></td>
                                <td  style="text-align: left" > <?php echo $t_data->HeaderClass; ?></td>
                                <td  style="text-align: left;" > <?php echo $t_data->HeaderSite; ?></td>
                                <td  style="text-align: left" > <?php echo $t_data->HeaderRep; ?></td>
                                <td  style="text-align: right" ><?php echo number_format($t_data->ExpenseDebitAmount+$t_data->ItemDebitAmount,'2','.',','); ?></td>
                                <td  style="text-align: right" > <?php echo number_format('0','2','.',','); ?></td>
                                <td  class="text-blue text-right"  style="text-align: center" ><a href="<?php echo base_url().'Bank_con/SelectUpdate/'.$t_data->ID; ?>" target="_blank"><i class="fa fa-hand-o-up "></i></a></td>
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
                              <!--
                            -->                                                         <tr>
                            <td colspan="12"></td>
                            <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Debit_balance,'2','.',','); ?></b></td>
                            <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Credit_balance,'2','.',','); ?></b></td>
                          </tr>
                          <?php

                          //                                                     $total_Debit += $Debit_balance;
                          $Debit_balance = 0;
                          $Debit_balance += $t_data->ExpenseDebitAmount+$t_data->ItemDebitAmount;
                          //  $Debit_balance += $t_data->ItemDebitAmount;

                          //                                                    $total_Credit += $Credit_balance;

                          $Credit_balance = 0;
                          $Credit_balance = $t_data->HeaderCreditAmount;


                        }
                        ?>

                        <tr>
                          <td style="text-align: left"><?php echo $type; ?></td>
                          <td style="text-align: center"><?php echo $Date; ?></td>
                          <td style="text-align: left;"><?php echo $name; ?></td>
                          <td colspan="2"></td>
                          <td style="text-align: left;"><?php  echo $t_data->HeaderMemo; ?></td>
                          <td colspan="2"></td>
                          <td style="text-align: left;"><?php  echo $t_data->HeaderAccount; ?></td>
                          <td colspan="4"></td>
                          <td style="text-align: right;"><?php echo number_format($t_data->HeaderCreditAmount,'2','.',',');  ?></td>
                        </tr>
                        <!--
                        <?php
                        if($type!=""){ //add new line
                        ?>
                        <!--  1< reult set frist row result set-->
                        <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td  style="text-align: rigth" ><?php echo $t_data->ChequeNO;  ?> </td>
                          <td  style="text-align: center" > <?php echo $t_data->ChequeDate; ?></td>
                          <td  style="text-align: left;" > <?php echo $t_data->ExpenseMemo; ?></td>
                          <td  style="text-align: left" > <?php echo $t_data->Item; ?></td>
                          <td  style="text-align: left" > <?php echo $t_data->Description; ?></td>
                          <td  style="text-align: left;" > <?php echo $t_data->ItemAccount . $t_data->ExpenseAccount; ?></td>
                          <td  style="text-align: left" > <?php echo $t_data->HeaderClass; ?></td>
                          <td  style="text-align: left;" > <?php echo $t_data->HeaderSite; ?></td>
                          <td  style="text-align: left" > <?php echo $t_data->HeaderRep; ?></td>
                          <td  style="text-align: right" ><?php echo number_format($t_data->ExpenseDebitAmount+$t_data->ItemDebitAmount,'2','.',','); ?></td>
                          <td  style="text-align: right" > <?php echo number_format('0','2','.',','); ?></td>
                          <td  class="text-blue text-right"  style="text-align: center" ><a href="<?php echo base_url().'Bank_con/SelectUpdate/'.$t_data->ID; ?>" target="_blank"><i class="fa fa-hand-o-up "></i></a></td>
                        </tr>
                        <?php
                        continue;
                        //                                                    break;
                      }
                    }

                    ?>

                    <?php


                  } // end of for loop


                  $total_Descount += $Descount_balance;

                  $total_amount += $total_balance;




                  ?>
                  <!--last data set last row  total amount-->


                  <tr>
                    <td colspan="12"></td>
                    <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Debit_balance,'2','.',','); ?></b></td>
                    <td style="border-top:1px solid #000;text-align: right;"><b><?php echo number_format($Credit_balance,'2','.',','); ?></b></td>
                  </tr>
                  <!-- external row -->
                  <!--all  recode totals----->
                  <!--                                                <tr>
                  <td  colspan="8"></td>
                  <td style="text-align: right" ><b><?php echo number_format($total_amount,'2','.',','); ?></b></td>
                </tr>-->
                <?php
              }
              ?>
            </tbody>
          </table>

        </div>
      </div>
    <!-- </div> -->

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
$('#category').change(function() {
  var classSite = document.getElementById("category").value;
  if (classSite != 'All') {
    $.ajax({
      url: "<?php echo base_url("Report_5/get_names"); ?>",
      type: 'POST',
      data: {
        "category": classSite,
      },
      success: function (data) {
        //alert(data);
        var json_value = JSON.parse(data);
        var str = "<option value=''>Select</option>";
        for (var i = 0; i < json_value.length; i++) {
          str += "<option value='" + json_value[i].Name + "'>" + json_value[i].Name + "</option> ";
        }
        document.getElementById('names').innerHTML = str;
      }
    });
  }
});
</script>
