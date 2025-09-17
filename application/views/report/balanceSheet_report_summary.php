<style>
.select2-container--default .select2-selection--single .select2-selection__arrow b{
  margin-top: 4px;
}
.select2-container--default .select2-selection--single
{
  border: 1px solid rgba(0,0,0,0.2);
  border-radius:4px;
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
        Balance Sheet Summary
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="2"
      data-table-export-name="Balance Sheet Summary As of <?php echo $date?>"
      data-table-export-heading="Balance Sheet Summary<br>As of <?php echo $date?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="2"
      data-table-export-name="Balance Sheet Summary As of <?php echo $date?>"
      data-table-export-heading="Balance Sheet Summary<br>As of <?php echo $date?>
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
            <form class="form-horizontal" action="<?php echo base_url('Report_con_new/submitbalanceSheetSummaryReport'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">

                <div class="col-sm-4 hide">
                  <div class="form-group">
                    <label for="dates" class="col-sm-3 control-label ">Dates:</label>
                    <div class="col-sm-9">
                      <select name="dates"  id="erp_date_range_category_select" >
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
                    <label for="date" class="col-sm-12"> Date</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required" value="<?php echo $date; ?>"data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('date'); ?>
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
                <div class="col-sm-12 btn-toolbar col-sm-offset-6 hide">
                  <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>

                  <!--<button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>-->
                  <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                  <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->

                  <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                </div>
              </div>
              <!-- /.box-footer -->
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
                    <th style="text-align: left" >Account </th>
                    <th style="text-align: center" ></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 0;
                  //                                        $hasOtherIncome = false;
                  $subNameLastAmount = 0;
                  $subNameFirstAmount = 0;
                  $typeAmount = 0;
                  //                                        $reportTotal = 0;

                  $total_other_current_assets = 0;
                  $total_accounts_receviable = 0;
                  $total_bank = 0;
                  $total_accounts_payable = 0;
                  $total_equity = 0;
                  $total_other_current_liabality = 0;
                  $total_assets = 0;
                  $total_fixed_asset = 0;
                  $total_long_term_liabality = 0;

                  //                                        $netProfit = 0;
                  //                                        $grossProfit = 0;
                  //                                        $otheIncomeAmount = 0;
                  //                                        $otheExpenceAmount = 0;

                  $type = '';
                  $previousType = '';
                  $SubNameFirst = '';
                  $subNameLast = '';
                  $count = count($table_data);
                  $previousType = '';

                  /*$new_array= array();
                  $b=0;

                  $sort[0]="Bank";
                  $sort[1]="Account Receivable";
                  $sort[2]="Other Current Asset";
                  $sort[3]="Fixed Asset";
                  $sort[4]="Account Payable";
                  $sort[5]="Other Current Liability";
                  $sort[6]="Income";
                  $sort[7]="Long Term Liability";
                  $sort[8]="Equity";



                  for($p=0;$p<14;$p++){
                  foreach ($table_data as $row){
                  if($row->accounttype!=""){

                  if($row->accounttype==$sort[$p]){
                  $new_array[$b]->accounttype=$row->accounttype;
                  $new_array[$b]->Sub1=$row->Sub1;
                  $new_array[$b]->accountName=$row->accountName;
                  $new_array[$b]->other1=$row->other1;
                  $new_array[$b]->other2=$row->other2;
                  $new_array[$b]->other3=$row->other3;
                  $row->accountType="";

                  $b++;
                }
              }
            }
          }*/


          if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
              //                                                if ($t_data->accounttype != "Cost of Goods Sold" && $t_data->accounttype != "Expencse" ){
              $one_tab = "";
              $subNameLastAmount = $t_data->other1;
              $type = $t_data->accounttype;
              $SubNameFirst = $t_data->Sub1;
              $subNameLast = $t_data->accountName;
              $i++;
              //                                                    echo $count .' - '.$i;
              //                                                    exit('sdfsfsdfsfsdfsfdsfsdfsdfsdf');
              //                                                    if ($type == "Cost of Goods Sold" || $type == "Expencse" ){
              //                                                        continue;
              //                                                    }

              if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability" || $type == "Long Term Liability"){
                // to get real Value Its Mines  Making Plus Value
                $subNameLastAmount = $subNameLastAmount * -1;
              }

              if ($i == 1){  // Only For the First Row
                ?>
                <!-- <tr>
                <td><b><?php echo $type; ?></b></td>
                <td></td>
              </tr> -->
              <?php
              /*                                                    if ($SubNameFirst == $subNameLast){ // if only it has subNameOne
              ?>
              <tr>
              <td> <?php echo $one_tab.$subNameLast; ?></td>
              <td style="text-align: right" ><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
              </tr>
              <?php
            }
            else{   //  if it has a second subname

            ?>
            <tr>
            <td><b><?php echo $one_tab.$SubNameFirst; ?></b></td>
            <td></td>
            </tr>


            <tr>
            <td> <?php echo $one_tab.$one_tab.$subNameLast; ?></td>
            <td style="text-align: right"><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
            </tr>
            <?php
            $subNameFirstAmount  += $subNameLastAmount;

            if( ($count == $i) || (($table_data[($i)]->Sub1 != $SubNameFirst)) ){ ?>
            <tr>
            <td><b><?php echo $one_tab.'Total '.$SubNameFirst; ?></b></td>
            <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount,'2','.',','); ?></b></td>
            </tr>
            <?php
            $subNameFirstAmount = 0;
          }
        }
        //                                                    exit();
        continue;
        */
      }// end of first row


      // for other rows
      if($i > 1){
        $previousType = $table_data[($i - 2)]->accounttype;
      }
      //                                                echo '$previousType='.($i-1).' '.$previousType;
      if( ($previousType == $type) || ($i == 1) ){
        if ($SubNameFirst == $subNameLast){ // if only it has subNameOne
          ?>
          <!-- <tr>
          <td> <?php echo $one_tab.$subNameLast; ?></td>
          <td style="text-align: right"><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
        </tr> -->
        <?php
      }
      else{   //  if it has a second subname

        if($table_data[($i - 2)]->Sub1 != $SubNameFirst){ ?>
          <!--   <tr>
          <td><b><?php echo $one_tab.$SubNameFirst; ?></b></td>
          <td></td>
        </tr>-->
      <?php  } ?>
      <!--  <tr>
      <td> <?php echo $one_tab.$one_tab.$subNameLast; ?></td>
      <td style="text-align: right" ><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
    </tr> -->
    <?php
    $subNameFirstAmount  += $subNameLastAmount;

    if( ($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)){ ?>
      <tr>
        <td><?php echo $one_tab.''.$SubNameFirst; ?></td>
        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount,'2','.',','); ?></b></td>
      </tr>
      <?php
      $subNameFirstAmount = 0;
    }
  }
  $typeAmount += $subNameLastAmount;

}
else { // if new type
  if (($previousType == "Equity")){
    // $typeAmount += $net_income - $retaining_earnings; // changed on:2016-04-23
    $typeAmount += $net_income + $retaining_earnings;
    //                                                         ?>
    <!--  <tr>
    <td><?php echo $one_tab.'Net Income '; ?></td>
    <td style="text-align: right" ><?php echo number_format(($net_income),'2','.',','); ?></td>
  </tr>
  <tr>
  <td><?php echo $one_tab.'Retaining Earnings '; ?></td>
  <td style="text-align: right" ><?php echo number_format(($retaining_earnings),'2','.',','); ?></td>
</tr>-->
<?php
}


?>


<tr>
  <td><?php echo ''. $previousType; ?></td>
  <td style="text-align: right"><b><?php echo number_format($typeAmount,'2','.',','); ?></b></td>
</tr>
<?php

if($previousType == 'Fixed Asset'){
  $total_fixed_asset = $typeAmount;
}
if($previousType == 'Other Current Asset'){
  $total_other_current_assets = $typeAmount;
}
if($previousType == 'Account Receivable'){
  $total_accounts_receviable = $typeAmount;
}
if($previousType == 'Bank'){
  $total_bank = $typeAmount;
}
if($previousType == 'Equity'){
  $total_equity = $typeAmount; // chnged on: 2016-04-23
  //                                                            $total_equity = $typeAmount + $net_income + $retaining_earnings; // chnged on: 2016-04-23
}
if($previousType == 'Account Payable'){
  $total_accounts_payable = $typeAmount;
}
if($previousType == 'Other Current Liability'){
  $total_other_current_liabality = $typeAmount;
}
if($previousType == 'Long Term Liability'){
  $total_long_term_liabality = $typeAmount  ;
}

$typeAmount = 0;

if (
  ($previousType == "Fixed Asset" && $type == "Equity")
  || ($previousType == "Fixed Asset" && $type == "Account Payable")
  || ($previousType == "Fixed Asset" && $type == "Other Current Liability")
  || ($previousType == "Fixed Asset" && $type == "Long Term Liability")

  ||  ($previousType == "Other Current Asset" && $type == "Equity")
  ||  ($previousType == "Other Current Asset" && $type == "Account Payable")
  ||  ($previousType == "Other Current Asset" && $type == "Other Current Liability")
  ||  ($previousType == "Other Current Asset" && $type == "Long Term Liability")

  || ($previousType == "Account Receivable" && $type == "Equity")
  || ($previousType == "Account Receivable" && $type == "Account Payable")
  || ($previousType == "Account Receivable" && $type == "Other Current Liability")
  || ($previousType == "Account Receivable" && $type == "Long Term Liability")

  || ($previousType == "Bank" && $type == "Equity")
  || ($previousType == "Bank" && $type == "Account Payable")
  || ($previousType == "Bank" && $type == "Other Current Liability")
  || ($previousType == "Bank" && $type == "Long Term Liability")

  || ($count == $i && $type == "Fixed Asset")
  || ($count == $i && $type == "Other Current Asset")
  || ($count == $i && $type == "Account Receivable")
  || ($count == $i && $type == "Bank")
  //                                                                || ($count == $i )

  //                                                                || ($previousType == "Bank" && $type == "Long Term Liability")
  //                                                                || ($previousType == "Other Current Asset" && $type == "Account Payable")
  //                                                                || ($previousType == "Account Receivable" && $type == "Account Payable")
  //                                                                || ($previousType == "Bank" && $type == "Account Payable")
  //                                                                || ($previousType == "Other Current Asset" && $type == "Other Current Liability")
  //                                                                || ($previousType == "Account Receivable" && $type == "Other Current Liabilitye")
  //                                                                || ($previousType == "Bank" && $type == "Other Current Liability")



){
  //                                                            exit('sdfsf');
  ?>

  <tr>
    <td></td>
    <td></td>
  </tr>
  <tr class="pdf-header-2">
    <?php $total_assets = $total_other_current_assets+$total_accounts_receviable+$total_bank+$total_fixed_asset; ?>
    <td><b><?php echo 'Total Assets '; ?></b></td>
    <td style="text-align: right" ><b><u><?php echo number_format(($total_assets),'2','.',','); ?></u></b></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  <?php
  //if not equity add it as a first name
  if (($is_equity_exists !== "true")){
    $typeAmount = 0;
    $typeAmount += $net_income + $retaining_earnings;
    $total_equity = $typeAmount;
    //                                                         ?>
    <!--  <tr>
    <td><b> Equity  </b></td>
    <td></td>
  </tr>
  <tr>
  <td><?php echo $one_tab.'Net Income '; ?></td>
  <td style="text-align: right" ><?php echo number_format(($net_income),'2','.',','); ?></td>
</tr>
<tr>
<td><?php echo $one_tab.'Retaining Earnings '; ?></td>
<td style="text-align: right" ><?php echo number_format(($retaining_earnings),'2','.',','); ?></td>
</tr>
<tr>-->
<td><?php echo 'Equity'; ?></td>
<td style="text-align: right"><b><?php echo number_format($typeAmount,'2','.',','); ?></b></td>
</tr>
<?php
$typeAmount = 0;
}
}


?>
<!--  <tr>
<td colspan="2"></td>
</tr>
<tr>
<td><b><?php echo $type; ?></b></td>
<td></td>
</tr>-->
<?php

if ($SubNameFirst == $subNameLast){ // if only it has subNameOne
  ?>
  <!-- <tr>
  <!--<td> <?php // echo '$pT='.($i-2).' '.$previousType.' $T= '.$type. $one_tab.$subNameLast; ?></td>
  <td> <?php echo $one_tab.$subNameLast; ?></td>
  <td style="text-align: right"><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
</tr>-->
<?php
}
else{   //  if it has a second subname
  if($table_data[($i - 2)]->Sub1 != $SubNameFirst){ ?>
    <!-- <tr>
    <td><b><?php echo $one_tab.$SubNameFirst; ?></b></td>
    <td></td>
  </tr>-->
<?php  } ?>
<!-- <tr>
<td> <?php echo $one_tab.$one_tab.$subNameLast; ?></td>
<td style="text-align: right" ><?php echo number_format($subNameLastAmount,'2','.',','); ?></td>
</tr> -->
<?php
$subNameFirstAmount  += $subNameLastAmount;

if( ($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)){ ?>
  <tr>
    <td><?php echo $one_tab.''.$SubNameFirst; ?></td>
    <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount,'2','.',','); ?></b></td>
  </tr>
  <?php
  $subNameFirstAmount = 0;
}
}
$typeAmount += $subNameLastAmount;

continue;
//                                                    break;
}

?>

<?php


//                                            } // end of if
} // end of for loop

if($type == 'Other Current Asset'){
  $total_other_current_assets = $typeAmount;
}
if($type == 'Account Receivable'){
  $total_accounts_receviable = $typeAmount;
}
if($type == 'Bank'){
  $total_bank = $typeAmount;
}
if($type == 'Equity'){
  // $total_equity = $typeAmount; // changed 2016-04-23
  $total_equity = $typeAmount + $net_income + $retaining_earnings;
  //                                                $total_equity = $typeAmount + $net_income + $retaining_earnings;
}
if($type == 'Account Payable'){
  $total_accounts_payable = $typeAmount;
}
if($type == 'Other Current Liability'){
  $total_other_current_liabality = $typeAmount;
}
if($type == 'Long Term Liability'){
  $total_long_term_liabality = $typeAmount;
}



//                                        $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
//                                        echo '<tr><td colspan="2">'.$total_equity.'<br>'.$total_accounts_payable.'<br>'.$total_other_current_liabality.'</td>  </tr>';
?>


<tr>
  <td><?php echo ''. $type; ?></td>
  <td style="text-align: right"><b><?php echo number_format($typeAmount,'2','.',','); ?></b></td>
</tr>
<tr>
  <td></td>
  <td></td>
</tr>

<?php
// if nor previous types beofre equity and this is final round
if(
  ($count == $i && $type == "Fixed Asset")
  || ($count == $i && $type == "Other Current Asset")
  || ($count == $i && $type == "Account Receivable")
  || ($count == $i && $type == "Bank")
){
  ?>

  <tr>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <?php $total_assets = $total_other_current_assets+$total_accounts_receviable+$total_bank+$total_fixed_asset; ?>
    <td><?php echo 'Assests '; ?></td>
    <td style="text-align: right" ><b><u><?php echo number_format(($total_assets),'2','.',','); ?></u></b></td>
  </tr>
  <tr>
    <td></td>
    <td></td>
  </tr>
  <?php
  //if not equity add it as a first name
  if (($is_equity_exists !== "true")){
    $typeAmount = 0;
    $typeAmount += $net_income + $retaining_earnings;
    $total_equity = $typeAmount;
    //                                                         ?>
    <!-- <tr>
    <td><b> Equity  </b></td>
    <td></td>
  </tr>
  <tr>
  <td><?php echo $one_tab.'Net Income '; ?></td>
  <td style="text-align: right" ><?php echo number_format(($net_income),'2','.',','); ?></td>
</tr>
<tr>
<td><?php echo $one_tab.'Retaining Earnings '; ?></td>
<td style="text-align: right" ><?php echo number_format(($retaining_earnings),'2','.',','); ?></td>
</tr>-->
<tr>
  <td><?php echo 'Equity'; ?></td>
  <td style="text-align: right"><b><?php echo number_format($typeAmount,'2','.',','); ?></b></td>
</tr>
<?php
//                                                               $typeAmount = 0;
}
}// end of new if
$total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
//                                        echo '<tr><td colspan="2">'.$total_equity.'<br>'.$total_accounts_payable.'<br>'.$total_other_current_liabality.'</td>  </tr>';
?>



<tr class="pdf-header-2">
  <td styles="text-align: center"><b>Equity and Liability</b></td>
  <td style="text-align: right" ><b><u><?php echo number_format($total_equivity_and_liability,'2','.',','); ?></u></b></td>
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
<div class="apnel-footer">
  <!--Footer-->
</div><!-- /.box-footer-->

</section><!-- /.content -->
</div>
