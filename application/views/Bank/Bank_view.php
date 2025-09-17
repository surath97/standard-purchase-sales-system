<?php
  /*
  * Created by PhpStorm.
  * User/Developer: Dinesh Lakmal
  * Date: 20/03/2017
  * Time: 2:54 PM
  */
?>
<?php
    $noper  =   '<div class="" style="padding:0px 10px 0px 10px;">
    <br/><br/>
    <center><div class="alert alert-danger"><strong>Forbidden!</strong> <h3> You don\'t have permission to access to this module at this moment</h3>
    </div></center>
    </div>';
?>
<!-- Content Wrapper. Contains page content -->
<style>
.table-hover thead tr:hover th,
.table-hover tbody tr:hover td {
  background-color: #C0C0C0;
}

div.dataTables_filter input{
  width: 202px !important;
  /*margin-left: -21px !important;*/
}
 
#reportUl li a{
padding-left:3px;
}
#my_data_tabless_filter {
      float: left !important;
      margin-left:-140px !important;
  }

  .content {
      min-height: 250px;
      padding: 15px 15px 0 15px;
      margin-right: auto;
      margin-left: auto;
      padding-left: 15px;
      padding-right: 15px;
      margin-bottom:auto;
  }

  tbody{
      font-size: 14px;
  }
</style>
<script>
window.onload= $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
</script>

<?php
$ref    = '';
if(isset($_SERVER['HTTP_REFERER'])){
  $ref  = $_SERVER['HTTP_REFERER'];
}
$prev_page      =   "customerPay";
$current_con2    =   explode("/",str_replace(base_url(),"",$ref));
$current_con     =   $current_con2[0];

if($current_con=="Bank_con" || $current_con=="Payment_to_deposit_controler"){
    $current_con    =   $current_con2[0]."/".$current_con2[1];
}

$list_array = [
    'Bank_con/Load_AddWriteChques_View#customerPay',// Wc create
    'Bank_con/SelectUpdate#customerPay', // Wc update / petty cash update
    'Bank_con/createPettyCash#job_order', // petty cash create
    'Bank_con/LoadFundTransferView#estimate', // fund transfer create
    'Bank_con/fundSummery#estimate', // fund transfer update
    'Bank_con/loadAdd_Deposit_view#proforma_invoice', // deposit create
    'Bank_con/SelectUpdate3#proforma_invoice', // deposit update
    'Payment_to_deposit_controler/submitForm#proforma_invoice'// payment to deposit create

];   


foreach ($list_array as $row){
    $arr    =   explode("#",$row);

    if($arr[0]==$current_con){
        $prev_page  =   $arr[1];
    }
}


?>

<div class="content-wrapper">
  <!-- Content Header (Page header) Removed-->

  <!-- Main content -->
  <section class="content">
    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">
        <h5 class=" box-title col-sm-12">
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
        </h5>
          <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
          <!-- <br> -->
        <div class="col-sm-12 no-padding" style="">
          <div class="col-sm-6 header-new-child no-padding"style="">
              <section class="content-header">
                  <h1 class="" style="margin-top:-12px; position:absolute;">
                      <i class="fa fa-bars"></i> &nbsp;
                      Banking Center
                  </h1>
              </section>
          </div>

          <div class="col-sm-6  header-new-child" style="">
            <span class="pull-right" style="">
              <div class="btn-group" role="group" style="">
                <a type="button" class="btn btn-success" href=" <?php echo base_url('account_controll/LoadAddNewAccountView'); ?>">New Bank</a>
              </div>
              <div class="btn-group" role="group">
                <!--<div class="col-sm-1 pull-right">-->
                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  New Transaction
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  <li><a href="<?php echo base_url('Bank_con/Load_AddWriteChques_View'); ?>">Write Cheques</a></li>
                  <li><a href="<?php echo base_url('Bank_con/createPettyCash'); ?>">Petty Cash</a></li>
                  <!-- <li><a href="<?php echo base_url('Bank_con/LoadFundTransferView'); ?>">Fund Transfer</a></li> -->
                  <li><a href="<?php echo base_url('Bank_con/loadAdd_Deposit_view'); ?>">Deposits</a></li>
                  <li><a href="<?php echo base_url('Payment_to_deposit_controler/loadAdd_Deposit_view'); ?>">Payment To Deposits</a></li>
                  <li><a href="<?php echo base_url('Return_check_con'); ?>">Return Check</a></li>
                  <li><a href="<?php echo base_url('Return_check_con/reBanking'); ?>">Re Banking</a></li>
                </ul>
                <!--</div>-->
              </div>
              <div class="btn-group " role="group" style="">
                <!--<div class="col-sm-1 pull-right">-->
                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Banking Reports
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-right <?php if($this->viewper[0]->banking_reports==1){ } else {echo 'hide';}?>" id="reportUl">
                  <li><a  href="<?php echo base_url('Customized_reports/wcandpaybills'); ?>"><i class="fa fa-file-text-o "></i>   Cheque Details</a></li>
                  <li><a  href="<?php echo base_url('Report_5/Diposit_detail'); ?>"><i class="fa fa-file-text-o "></i>Deposit Details</a></li>
                  <li><a  href="<?php echo base_url('Report_three/bankReconciliationSummary'); ?>"><i class="fa fa-file-text-o "></i> Bank Reconciliation Summary</a></li>
                  <li><a  href="<?php echo base_url('Report_three/bankReconciliationDetail'); ?>"><i class="fa fa-file-text-o "></i> Bank Reconciliation Details</a></li>
                  <li><a  href="<?php echo base_url('Report_con_6/PD_cheque_receviedReport'); ?>"><i class="fa fa-file-text-o "></i>PD Cheque Recevied Report</a></li>
                  <li><a  href="<?php echo base_url('Report_con_6/PD_cheque_issuedReport'); ?>"><i class="fa fa-file-text-o "></i>PD Issued Report</a></li>
                </ul>
                <!--</div>-->
              </div>
            </span>
          </div>
        </div>
      </div>
      <div class="box-body well">

        <div class="col-sm-12 animated zoomIn" style="padding: 0px;">
          <!--                    <div class="">-->

          <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
          <div class="col-sm-3" style="padding: 0 10px 0 0;">
            <ul class="nav nav-tabs">
              <li class="" id="cus_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#Bank"><span>Bank</span></a></li>
              <li class="active" id="trans_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#items"><span>Transactions</span></a></li>

            </ul>
            <div class="tab-content" style="border: 1px solid #e3dddd;">
              <div id="Bank" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                <br>

                <script>

                </script>
                <table id="my_data_tabless" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                  <thead style="background-color: white;">
                    <tr>
                      <th style="text-align: center" hidden>Bank Name</th>
                      <!-- <th style="text-align: center" class="hide">Amount</th> -->
                      <th class="hide"></th>
                      <th class="hide"></th>
                      <th class="hide"></th>
                      <th class="hide"></th>
                      <th class="hide"></th>
                      <th class="hide"></th>
                      <th class="hide"></th>
                      <th class="hide"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    
                    if (!empty($list)) {
                    //     echo '<pre>';
                    // print_r($list);
                      $i=0;
                      foreach ($list as $list_item) {
                        ?>
                        <tr>
                          <td id="bank_name_td<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);" > <?php echo $list_item->accountName; ?>
                            <input type="hidden" name="bank_name<?PHP echo $i; ?>" id="bank_name<?PHP echo $i; ?>" value="<?php echo $list_item->accountName; ?>">
                          </td>
                          <!-- <td  class="hide" id="cus_amount<?PHP echo $i; ?>" style="text-align: right" onclick="show_detail(<?PHP echo $i; ?>);">
                            <?php ?>
                          </td> -->
                          <td class="hide"
                          id="bank_num<?PHP echo $i; ?>"> <?php echo $list_item->userDifineNo; ?></td>
                          <td class="hide"
                          id="branch<?PHP echo $i; ?>"> <?php echo $list_item->accountName; ?></td>
                          <td class="hide"
                          id="currancy<?PHP echo $i; ?>"> <?php echo $list_item->currency; ?></td>
                          <td class="hide"
                          id="description<?PHP echo $i; ?>"> <?php echo $list_item->Description; ?></td>
                          <td class="hide"
                          id="acc_num<?PHP echo $i; ?>"> <?php echo $list_item->accountNum; ?></td>
                          <td class="hide"
                          id="wc_type<?PHP echo $i; ?>"> <?php echo $list_item->wc_type; ?></td>
                          <td class="hide"
                          id="cheque_book<?PHP echo $i; ?>"> <?php echo $list_item->bookName; ?></td>
                          <td class="hide"
                          id="bank_id<?PHP echo $i; ?>"> <?php echo $list_item->number; ?></td>
                        </tr>
                        <?php
                        $i++;
                      }
                    }
                    ?>
                  </tbody>
                </table>
              </div>
              <div id="items" class="tab-pane fade in active" style="overflow: auto;overflow-x:hidden;height: 697px;">
                <ul class="nav nav-pills nav-stacked">
                  <li class="active"><a data-toggle="tab" href="#customerPay" onclick="show_tab('customerPay');">Write Cheques</a></li>
                  <li><a data-toggle="tab" href="#job_order" onclick="show_tab('job_order');">Petty Cash</a></li>
                  <!-- <li><a data-toggle="tab" href="#estimate" onclick="show_tab('estimate');">Fund Transfer</a></li> -->
                  <li><a data-toggle="tab" href="#proforma_invoice" onclick="show_tab('proforma_invoice');">Deposits</a></li>
                  <!--                                    <li><a data-toggle="tab" href="#invoice" onclick="show_tab('invoice');">Payment To Deposits</a></li>-->
                </ul>
              </div>
            </div>
          </div>
          <div class="col-sm-9 pull-right" style="padding: 0px; margin-bottom: -20px; ">

          <div class="panel" id="cus_panel" style="display: none;margin-left: -28px;height: 740px;">
              <div class="panel-heading" style="margin-top: -20px;">
                <h3>Bank Information<small>&nbsp;&nbsp;&nbsp;&nbsp;
                <a id="edit_bank" class="btn btn-default" data-toggle="tooltip" title="" data-widget="chat-pane-toggle" data-original-title="Edit Customer" onclick="goEdit();"> <i class="fa fa-pencil"></i></a>
                <!-- <a class="btn btn-default bank_cutomize_cols" title=""  data-tbl="#cont_info" data-form="BANK_CENTER"> <i class="fa fa-cogs"></i></a> -->
                </small></h3>
                <hr style="border: 1px solid #e3dddd; margin-top: 0px;">
              </div>
              <div class="panel panel-body">
                <div class="row" style="margin-top: -26px;">
                  <div class="col-sm-12">
                    <div class="col-sm-6" style="padding-left: 0px;">

                              
                    <table class="cont_info" style="width: 440px;">
                      <tbody style="font-size:14px">
                          <tr>
                              <th style="width: 70px;vertical-align: top;">Number</th>
                              <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                              <td style="width: 350px;vertical-align: top;"> <span id="bank_number"></span></td>
                          </tr>
                          <tr>
                              <th style="width: 70px;vertical-align: top;">Name</th>
                              <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                              <td style="width: 350px;vertical-align: top;"> <span id="bank_name"></span></td>
                          </tr>
                          <tr>
                              <th style="width: 70px;vertical-align: top;">Branch</th>
                              <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                              <td style="width: 350px;vertical-align: top;"> <span id="branch"></span></td>
                          </tr>
                          <tr>
                              <th style="width:70px;vertical-align: top;">Currancy</th>
                              <th style="width:20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                              <td style="width:350px;vertical-align: top;"> <span id="currancy"></span></td>
                          </tr>
                          <!-- <tr class="<?php //if(!$show_creditLimit){echo 'hidden';}?>">
                              <th style="width:70px;vertical-align: top;">Credit Limit</th>
                              <th style="width:20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                              <td style="width:350px;vertical-align: top;"> <span id="crdtlimit"></span></td>
                          </tr> -->
                      </tbody>
                    </table>
                    </div>
                    <div class="col-sm-6">
                      <table class="cont_info" style="width: 440px;">
                        <tbody style="font-size:14px">
                            <tr>
                                <th style="width: 150px;vertical-align: top;">Description</th>
                                <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                <td style="width: 270px;vertical-align: top;"> <span id="description"></span></td>
                            </tr>
                            <tr>
                                <th style="width: 150px;vertical-align: top;">Account Number</th>
                                <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                <td style="width: 270px;vertical-align: top;"> <span id="acc_num"></span></td>
                            </tr>
                            <tr>
                                <th style="width: 150px;vertical-align: top;">Write Cheque Type</th>
                                <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                <td style="width: 270px;vertical-align: top;"> <span id="wc_type"></span></td>
                            </tr>
                            <tr>
                                <th style="width:150px;vertical-align: top;"> Cheque Book</th>
                                <th style="width:20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                <td style="width:270px;vertical-align: top;"> <span id="cheque_book"></span></td>
                            </tr>
                            <!-- <tr class="<?php //if(!$show_creditLimit){echo 'hidden';}?>">
                                <th style="width:70px;vertical-align: top;">Credit Limit</th>
                                <th style="width:20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                                <td style="width:350px;vertical-align: top;"> <span id="crdtlimit"></span></td>
                            </tr> -->
                        </tbody>
                      </table>
                    </div>
                    <input id="bank_no" class="hide">
                    <input id="bank_name" class="hide">
                  </div>
                  
                  <br><br><br><br>
                  <!--=================starting of customer information below tab panes==============-->
                  <style>
                  .nav-pills{
                    border-top:1px solid #337ab7;
                  }
                  .nav-pills li a:hover{
                    background-color:#337ab7;
                    color:#FFF;
                  }
                  .nav-pills2{
                    border-top:1px solid #337ab7;
                    border-bottom:1px solid #337ab7;
                  }
                  </style>
                  <ul style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; width: 100%;margin-top:20px;" class="nav nav-pills">
                    <li class="active"><a data-toggle="tab" href="#PR1" id="jb1" onclick="show_WC();">Write Cheques</a></li>
                    <!--                            <li ><a data-toggle="tab" href="#JBTOrder">Job Ticket</a></li>-->
                    <li><a data-toggle="tab" href="#Estimate1" id="est1" onclick="showPetty()">Petty Cash</a></li>
                    <!-- <li><a data-toggle="tab" href="#ProformaInvoice1" id="pro_in1" onclick="getSubName2();">Fund Transfer</a></li> -->
                    <li ><a data-toggle="tab" href="#Invoice1" id="in1" onclick="getSubName2();">Deposits</a></li>
                    <!-- <li ><a data-toggle="tab" href="#CashInvoice1" id="ca_in1" onclick="showCashIn();">Cash Invoice</a></li>
                    <li><a data-toggle="tab" href="#SVATInvoice1" id="svat1" onclick="showSVAT();">SVAT</a></li>
                    <li><a data-toggle="tab" href="#SalesReturn1" id="sale_re1" onclick="showSalere();">Sales Return</a></li>
                    <li><a data-toggle="tab" href="#SalesReturn2" id="sale_re2" onclick="showSalerev();">SVAT Return</a></li>
                    <li><a data-toggle="tab" href="#DispatchNote1" id="disno1" onclick="showDis();">Dispatch Note</a></li>
                    <li><a data-toggle="tab" href="#customerPay1" id="cus_pay1" onclick="showCusPay();">Customer Pay</a></li> -->

                  </ul>
                  <!--<hr>-->
                  <br>
                  <div class="box-body tab-content">
                    <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                    <div id="PR1" class="col-sm-12 tab-pane fade in active no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->joborder==1){ ?>
                      <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                        <!--<table id="my_data_table7" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">-->

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:100px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <th style="text-align: center">Memo</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <th style="text-align: center;width:200px">User</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="JBOrder1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div>

                    <div id="Invoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->invoice==1){ ?>
                      <table id="my_data_table112" name="Invoice" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:100px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <th style="text-align: center">Memo</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <th style="text-align: center;width:200px">User</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="Invoice1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End Invoice Table-->
                    <div id="Estimate1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->estimate==1){ ?>
                      <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:100px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <th style="text-align: center">Memo</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <th style="text-align: cente;width:200px">User</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="Estimate1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End Estimate Table-->
                    <div id="ProformaInvoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->proformainvoice==1){ ?>
                      <table id="my_data_table21" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:100px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <th style="text-align: center">Memo</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <th style="text-align: center;width:200px">User</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="ProformaInvoice1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End Proforma Invoice Table-->
                    <div id="CashInvoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->cashinvoice==1){ ?>
                      <table id="my_data_table31" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center">CINV No</th>
                            <th style="text-align: center">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center">Action </th>
                          </tr>
                        </thead>
                        <tbody id="CashInvoice1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End Cash Invoice Table-->
                    <div id="SVATInvoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->svatinvoice==1){ ?>
                      <table id="my_data_table41" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center">SVAT No</th>
                            <th style="text-align: center">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                        <tbody id="SVATInvoice1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End SVAT Invoice  Table-->
                    <div id="SalesReturn1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->salesreturn==1){ ?>
                      <table id="my_data_table51" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center">SRTN No</th>
                            <th style="text-align: center">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                        <tbody id="SalesReturn1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End Sales Return  Table-->

                    <!-- End SVAT Return  Table-->
                    <div id="SalesReturn2" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->salesreturn==1){ ?>
                      <table id="my_data_table52" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center">SVTR No</th>
                            <th style="text-align: center">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                        <tbody id="SalesReturn2_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End Sales Return  Table-->
                    <div id="DispatchNote1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->dispatchinvoice==1){ ?>
                      <table id="my_data_table61" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center">DPN No</th>
                            <th style="text-align: center">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                        <tbody id="DispatchNote1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div>
                    <div id="customerPay1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                    <?php if($this->viewper[0]->cuspay==1){ ?>
                      <table id="my_data_table61" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center">Number</th>
                            <th style="text-align: center">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                        <tbody id="customerPay1_body">

                        </tbody>
                      </table>
                      <?php }else{echo $noper;} ?>
                    </div><!-- End Dispatch Note  Table-->
                  </div><!-- End box-body tab-content  -->

                  <!--ending of customer information below tab panes-->
                </div>
              </div>
            </div>

            <div class="panel" id="trans_panel" style="height: 740px;">
              <div class="panel panel-body tab-content">
                <div class="row" style="margin-top: -26px;">
                  <div id="customerPay" class="col-sm-12 tab-pane fade in ">
                    <br>
                    <table id="my_data_tablewc" name="Bill_list" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                      <!-- <colgroup>
                        <col width="10%">
                        <col width="10%">
                        <col width="10%">
                        <col width="15%">
                        <col width="15%">
                        <col width="15%">
                        <col width="12%">
                        <col width="13%">
                      </colgroup> -->
                      <thead style="background-color: white;">
                        <tr>
                          <th style="text-align: center;width:50px">Number</th>
                          <th style="text-align: center;width:50px">Date</th>
                          <th style="text-align: center">Cheque No</th>
                          <th style="text-align: center;width:100px">Bank Account</th>
                          <th style="text-align: center">Pay To</th>
                          <th style="text-align: center;width:80px">Amount</th>
                          <th style="text-align: center;width:80px">Status</th>
                          <th style="text-align: center;width:65px">Action </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($writeChk)) {
                          foreach ($writeChk as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->SerialNo; ?></td>
                              <td style="text-align: center;"> <?php echo $list->date; ?></td>
                              <td style="text-align: center;"> <?php echo $list->Cheque_No; ?></td>
                              <td style="text-align: center;"> <?php echo $list->Acc_Name; ?></td>
                              <td>
                                <?php
                                if (empty($list->payTo)) {
                                  echo $list->payTo1;
                                } else {
                                  echo $list->payTo;
                                }
                                if (empty($list->payTo) && empty($list->payTo1)) echo $list->otherName;
                                echo $list->Employee;
                                ?>
                              </td>
                              <td style="text-align: right"> <?php echo  number_format($list->Amount, '2', '.', ','); ?></td>

                              <?php if ($list->approveWc == 'T') {
                              ?>
                                <td style="text-align: center;"><span class="label label-info" style="font-size: 12px;">Approved</span></td>
                              <?php
                              } else {
                              ?>
                                <td style="text-align: center;"><span class="label label-default" style="font-size: 12px;">Pending..</span></td>
                              <?php
                              } ?>

                              <td style="text-align: center;" class="text-blue text-right">
                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('Bank_con/SelectUpdate/') . "/" . $list->ID; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Write_cheques_controll/printView/') . "/" . $list->ID; ?>"><i class="fa fa-print "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                  <div id="job_order" class="col-sm-12 tab-pane fade in active" style="display: none;">
                    <br>
                    <table id="my_data_tablepc" name="Bill_list" class="table table-bordered table-striped table-hover table-responsive" style="table-layout:fixed;">
                      <colgroup>
                        <col width="10%">
                        <col width="10%">
                        <col width="12%">
                        <col width="20%">
                        <col width="20%">
                        <col width="15%">
                        <col width="13%">
                      </colgroup>
                      <thead style="background-color: white;">
                        <tr>
                          <th style="text-align: center;width:50px">Number</th>
                          <th style="text-align: center;width:50px">Date</th>
                          <th style="text-align: center">Voucher No</th>
                          <th style="text-align: center;width:100px">Bank Account</th>
                          <th style="text-align: center">Pay To</th>
                          <th style="text-align: center;width:80px">Amount</th>
                          <th style="text-align: center;width:65px">Action </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($PettyCash)) {
                          foreach ($PettyCash as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->SerialNo; ?></td>
                              <td style="text-align: center"> <?php echo $list->date; ?></td>
                              <td style="text-align: center"> <?php echo $list->Cheque_No; ?></td>
                              <td style="text-align: center"> <?php echo $list->Acc_Name; ?></td>
                              <td>
                                <?php
                                if (empty($list->payTo)) {
                                  echo $list->payTo1;
                                } else {
                                  echo $list->payTo;
                                }
                                if (empty($list->payTo) && empty($list->payTo1)) echo $list->otherName;
                                ?>
                              </td>
                              <td style="text-align: right"> <?php echo  number_format($list->Amount, '2', '.', ','); ?></td>

                              <td style="text-align: center;" class="text-blue text-right">
                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('Bank_con/SelectUpdate_PC/') . "/" . $list->ID; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Write_cheques_controll/printView/') . "/" . $list->ID; ?>"><i class="fa fa-print "></i></a>
                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                  <div id="estimate" class="col-sm-12 tab-pane fade in" style="display: none;">
                    <br>
                    <table id="my_data_table11_fundtranser" name="vender_list" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                      <colgroup>
                        <col width="10%">
                        <col width="12%">
                        <col width="20%">
                        <col width="20%">
                        <col width="10%">
                        <col width="15%">
                        <col width="13%">
                      </colgroup>
                      <thead style="background-color: white;">
                        <tr>
                          <th style="text-align: center;">Number</th>
                          <th style="text-align: center;">Date</th>
                          <th style="text-align: center;">Fund From</th>
                          <th style="text-align: center;">Fund To</th>
                          <th style="text-align: center;">Currency</th>
                          <th style="text-align: center;">Amount</th>
                          <th style="text-align: center;">Action </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($listCom)) {
                          foreach ($listCom as $list_item) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list_item->serialNo; ?></td>
                              <td style="text-align: center"> <?php echo $list_item->date; ?></td>
                              <td style="text-align: center"> <?php echo $list_item->transFrom; ?></td>
                              <td style="text-align: center"> <?php echo $list_item->transTo; ?></td>
                              <td style="text-align: center"> <?php echo $list_item->currency; ?></td>

                              <?php $amount = $list_item->transAmount; ?>
                              <td class="text-right"> <?php echo number_format($amount, 2, '.', ',') ?></td>
                              <td style="text-align: center;" class="text-blue text-right">
                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url('Bank_con/fundSummery') . '/' . $list_item->id; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Bank_con/printViewFT/') . "/" . $list_item->id; ?>"><i class="fa fa-print "></i></a>
                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Invoice Table-->
                  <div id="proforma_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table2_deposits" name="journal" class="table table-bordered table-striped table-hover table-responsive" style="table-layout: fixed;">
                      <colgroup>
                        <col width="12%">
                        <col width="10%">
                        <col width="30%">
                        <col width="20%">
                        <col width="15%">
                        <col width="13%">
                      </colgroup>
                      <thead style="background-color:white">
                        <tr>
                          <th style="text-align: center;">Number</th>
                          <th style="text-align: center;">Date</th>
                          <th style="text-align: center;">Deposit To</th>
                          <th style="text-align: center;">User</th>
                          <th style="text-align: center;">Total </th>
                          <th style="text-align: center;">Action </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($deposits)) {
                          foreach ($deposits as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center"> <?php echo $list->date; ?></td>
                              <td style="text-align: center"> <?php echo $list->depositTo; ?></td>
                              <td style="text-align: center"> <?php echo $list->user; ?></td>
                              <td style="text-align: right;"> <?php echo number_format($list->total, 2, '.', ','); ?></td>
                              <td style="text-align: center;" class="text-blue text-right">
                                <a type="button" class="btn bg-olive btn-sm" href="<?php echo base_url("Bank_con/SelectUpdate3") . "/" . $list->ID; ?>" style="margin-right: 10px;"><i class="fa fa-hand-o-up "></i></a>
                                <a type="button" class="btn bg-olive btn-sm" target="_blank" href="<?php echo base_url('Bank_con/printView3/') . "/" . $list->ID; ?>"><i class="fa fa-print "></i></a>
                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Estimate Table-->
                  <div id="invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table3" name="journal" class="table table-bordered table-striped table-hover table-responsive ">

                      <thead style="background-color:white">
                        <tr>

                          <th style="text-align: center;">Number</th>
                          <th style="text-align: center;">Date</th>
                          <th style="text-align: center;">Deposit To</th>
                          <th style="text-align: center;">User</th>
                          <th style="text-align: center;">Total </th>
                          <th style="text-align: center;">Action </th>

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($deposits)) {
                          foreach ($deposits as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td> <?php echo $list->date; ?></td>
                              <td> <?php echo $list->depositTo; ?></td>
                              <td> <?php echo $list->user; ?></td>
                              <td> <?php echo number_format($list->total, 2, '.', ','); ?></td>
                              <!--<td> <?php // echo $list->deposit_total; 
                                        ?></td>-->
                              <td style="text-align: center;" class="text-blue text-right">
                                <a type="button" href="<?php echo base_url("Bank_con/SelectUpdate3") . "/" . $list->ID; ?>"><i class="fa fa-hand-o-up "></i></a>
                                <!--<a type="button" href="<?php // echo base_url('Bank_con/selectUpdate').'/'.$list->ID; 
                                                            ?>"><i class="fa fa-hand-o-up "></i></a>-->

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Proforma Invoice Table-->
                </div>
              </div>
            </div>
          </div>
          <!--                    </div>-->
        </div>
        <script>

          $('#trans_tab').click(function () {
              $('#trans_panel').attr('style','height: 740px;');
              $('#cus_panel').attr('style','display:none;');

              $('#snapshot_panel').attr('style','display:none;');
              $('#back').attr('style','display:none;');

          });
          $('#cus_tab').click(function () {
              $('#cus_panel').attr('style','height: 740px;');
              $('#trans_panel').attr('style','display:none;');
          });

        // var myTblNew1;

        $(document).ready(function(){
          $('#my_data_table7').DataTable();
          $('#my_data_tablewc').DataTable({
              "order":[0,"desc"]
          });
          $('#my_data_tablepc').DataTable({
              "order": [0, "desc"]
            });
          $('#my_data_table2_deposits').DataTable({
              "order": [0, "desc"]
            });

          // init_customize_colum('#my_data_tablewc','WC');
          // init_customize_colum('#my_data_tablepcnew','PETTYCASH');


          $('#my_data_tabless').dataTable({

            // "language": {
            //   search: '<div class="input-group"><span class="input-group-append" style="padding: 3px!important; border: none;"><span class="glyphicon glyphicon-search" style="margin-top:7px;margin-left:2px;"></span></span>',
            //   searchPlaceholder: 'Search...',
            //   lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
            // },
            "paging":   false,
            "ordering": false,
            "info":     false
            });


          // $( '#my_data_table_cus222' ).on( 'click', 'td', function () {
          //   show_detail($(this).find(".bank_id_sq").val());
          // });

          // myTblNew1   =   $('#my_data_table_cus222').dataTable( {

          //   "bProcessing": true,
          //   "bServerSide": true,
          //   "sAjaxSource": "<?php echo base_url('Bank_con/get_bank_list_ajax');?>",
          //   "searchDelay": 450,
          //   "pageLength": 100,
          //   // "bPaginate": false,
          //   "aoColumns": [
          //     {"sClass": "text-left show_cus"},
          //     // {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //     {"sClass": "hidden"},
          //   ]
          //   } );

            // $('#my_data_table_cus222_filter input').unbind();
            // $('#my_data_table_cus222_filter input').bind('keyup', function(e) {

            // if(e.keyCode == 13) {
            //   myTblNew1.fnFilter(this.value);
            // }
            // });

        });

        $(document).ready(function(){


          <?php if (!empty($prev_page)) { ?>
            $('a[href="#<?php echo $prev_page; ?>"]').tab('show');
            $('a[href="#<?php echo $prev_page; ?>"]').trigger('click');
          <?php } ?>

            //below code will hide pagination and other some parts from data table
            
            //                        $('.dataTables_filterinput[type="search"]').css(
            //                            {'width':'350px !important','display':'inline-block'}
            //
            //                        );
            $('#my_data_table_cus222_length').addClass('hide');
            $('#my_data_table_cus222_info').addClass('hide');
            $('#my_data_table_cus222_paginate').addClass('hide');
            $('#my_data_table_cus222_filter').attr('style','margin-left: -122px');

            $('#my_data_tabless_length').addClass('hide');
            $('#my_data_tabless_info').addClass('hide');
            $('#my_data_tabless_paginate').addClass('hide');
            $('#my_data_tabless_filter').attr('style','margin-left: -122px');


            // $('#my_data_table_cus222_length').addClass('hide');
            // $('#my_data_table_cus222_info').addClass('hide');
            // $('#my_data_table_cus222_paginate').parent().removeClass('col-sm-7');
            // $('#my_data_table_cus222_paginate').parent().addClass('col-sm-12');
            // //  $('#my_data_table_cus222_paginate').addClass('hide');
            // $('#my_data_table_cus222_filter').attr('style','margin-left: -122px');
            // $('#my_data_table_cus222_filter .form-control').attr('style','width:75% !important');

          });

        $(document).ready(function(){
          //below code will hide pagination and other some parts from data table
        
          $('#my_data_table_cus_length').addClass('hide');
            $('#my_data_table_cus_info').addClass('hide');
            $('#my_data_table_cus_paginate').addClass('hide');
            $('#my_data_table_cus_filter').attr('style', 'margin-left: -122px');
            $('#my_data_table7_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table1_filter').attr('style', 'margin-left: 90px');
            $('#my_data_tablewc_filter').css('float', 'right');
            
            $('#my_data_tablepc_filter').css('float', 'right');
            $('#my_data_table11_fundtranser_filter').css('float', 'right');
            $('#my_data_table2_deposits_filter').css('float', 'right');      
            $('#my_data_table_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table3_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table4_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table5_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table6_filter').attr('style', 'margin-left: 90px');
         
        });

        function show_detail(id) {

          var bank_num_tbl = document.getElementById('bank_num'+id).innerHTML;
          var bank_name_tbl = document.getElementById('bank_name'+id).value;
          var branch_name_tbl =document.getElementById('branch'+id).innerHTML;
          var currancy_tbl =document.getElementById('currancy'+id).innerHTML;
          var description_tbl =document.getElementById('description'+id).innerHTML;
          var acc_num_tbl =document.getElementById('acc_num'+id).innerHTML;
          var wc_type_tbl =document.getElementById('wc_type'+id).innerHTML;
          var cheque_book_tbl =document.getElementById('cheque_book'+id).innerHTML;
          var bank_id_tbl =document.getElementById('bank_id'+id).innerHTML;

          document.getElementById('bank_number').innerHTML = bank_num_tbl;
          document.getElementById('bank_name').innerHTML = bank_name_tbl;
          document.getElementById('branch').innerHTML = branch_name_tbl;
          document.getElementById('currancy').innerHTML = currancy_tbl;
          document.getElementById('description').innerHTML = description_tbl;
          document.getElementById('acc_num').innerHTML = acc_num_tbl;
          document.getElementById('wc_type').innerHTML = wc_type_tbl;
          document.getElementById('cheque_book').innerHTML = cheque_book_tbl;

          document.getElementById('bank_no').value = bank_id_tbl;
          document.getElementById('bank_name').value = bank_name_tbl;
          //                        showjob(cus_name_tbl);
          show_WC();showPetty();getSubName2();
          
          //showCashIn();showSVAT();showSalere();showDis();showCusPay();

        }
        function goEdit() {
          var bank_id = document.getElementById('bank_no').value;

          bank_id =bank_id.replace(/\s/g, '');
          //                        document.getElementById('edit_cus');
          $('#edit_bank').attr('href','<?PHP echo base_url();?>Chatof_account_controll/selectUpdate/'+bank_id);
        }

        function show_tab(tab) {

          $('.nav-pills a[href="#' + tab + '"]').tab('show');
          //                        $('#'+tab)._toggleAttr('style');
          if (tab=='job_order'){

            $('#'+tab).attr('style','');
            $('#estimate').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='estimate'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='proforma_invoice'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#estimate').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='invoice'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#estimate').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='cash_invoice'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#estimate').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='svat_invoice'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#estimate').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='sales_return'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#estimate').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='dispatch_note'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#estimate').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#customerPay').attr('style','display:none;');
          }
          else if (tab=='customerPay'){
            $('#'+tab).attr('style','');
            $('#job_order').attr('style','display:none;');
            $('#estimate').attr('style','display:none;');
            $('#proforma_invoice').attr('style','display:none;');
            $('#invoice').attr('style','display:none;');
            $('#cash_invoice').attr('style','display:none;');
            $('#svat_invoice').attr('style','display:none;');
            $('#sales_return').attr('style','display:none;');
            $('#dispatch_note').attr('style','display:none;');
          }
        }
        //get the customer specific details using ajax into clicked table

        function showCusPay() {

          var cus_name = document.getElementById('cus_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

          //                        alert(cus_name);
          $.ajax({
            url:'<?php echo base_url('Customer_center_con/loadAll_customerPayment');?>',
            type:'POST',
            data: {
              cus_name:cus_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';

              if(data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  //                                            "<td>" + json_data[i].cusname + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                  "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/Customer_payment_control/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                  "</tr>";



                }
                $('#customerPay1_body').empty();
                $('#customerPay1_body').html(str);
              }else {

                str="<tr>No data available in table</tr>";
                $('#customerPay1_body').empty();
              }
            }
          });
        };

        function show_WC() {

          var bank_name = document.getElementById('bank_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

                                //  alert(bank_name);
          // document.getElementById("JBOrder1_body").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
          $.ajax({
            url:'<?php echo base_url('Bank_con/loadAll_WC');?>',
            type:'POST',
            data: {
              bank_name:bank_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';
              if (data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:left;'>" + json_data[i].SerialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  "<td style='text-align:left;'>" + json_data[i].Memo + "</td>" +
                  //                                            "<td>" + json_data[i].cusName + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].Amount, 2, ',') + "</td>" +
                  "<td style='text-align:left;'>" + json_data[i].Save_User + "</td>" +
                  "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Bank_con/SelectUpdate/"+json_data[i].ID+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                  "</tr>";



                }
                $('#JBOrder1_body').empty();
                $('#JBOrder1_body').html(str);
              }else {

                str="<tr></tr>";
                //                                    $('#JBOrder1_body').html(str);
                $('#JBOrder1_body').empty();
              }
            }
          });
        };

        function showDeposit(subname2) {

          var bank_name = subname2;

          // var cus_name = document.getElementById('cus_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

          //                        alert(cus_name);
          $.ajax({
            url:'<?php echo base_url('Bank_con/loadAll_deposit');?>',
            type:'POST',
            data: {
              bank_name:bank_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';

              if(data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:left;'>" + json_data[i].serialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  "<td style='text-align:left;'>" + json_data[i].memo + "</td>" +
                  //                                            "<td>" + json_data[i].cusName + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].total, 2, ',') + "</td>" +
                  "<td style='text-align:left;'>" + json_data[i].user + "</td>" +
                  "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Bank_con/SelectUpdate3/"+json_data[i].ID+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                  "</tr>";



                }
                $('#Invoice1_body').empty();
                $('#Invoice1_body').html(str);
              }
              else {

                str="<tr></tr>";
                //                                    $('#JBOrder1_body').html(str);
                $('#Invoice1_body').empty();
              }
            }
          });
        };

        function showPetty() {

          // var cus_id = document.getElementById('cus_no').value;
          // cus_id =cus_id.replace(/\s/g, '');

          var bank_name = document.getElementById('bank_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

          //                        alert(cus_name);
          $.ajax({
            url:'<?php echo base_url('Bank_con/loadAll_Petty');?>',
            type:'POST',
            data: {
              bank_name:bank_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';
              if(data!='NV') {

                if(data!='NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                    "<td style='text-align:left;'>" + json_data[i].SerialNo + "</td>" +
                    "<td style='text-align:center;'>" + json_data[i].Date + "</td>" +
                    "<td style='text-align:left;'>" + json_data[i].Memo + "</td>" +
                    //                                            "<td>" + json_data[i].cusName + "</td>" +
                    "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].Amount, 2, ',') + "</td>" +
                    "<td style='text-align:left;'>" + json_data[i].Save_User + "</td>" +
                    "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Bank_con/selectUpdatePetty/"+json_data[i].ID+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                    "</tr>";



                  }
                  $('#Estimate1_body').empty();
                  $('#Estimate1_body').html(str);
                }else {

                  str="<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#Estimate1_body').empty();
                }
              }
            }
          });
        };

        function getSubName2() {
           var bank_name = document.getElementById('bank_name').value;

           $.ajax({
            url:'<?php echo base_url('Bank_con/get_subname2');?>',
            type:'POST',
            data: {
              bank_name:bank_name
            },
            success: function (data) {
              var json_data = JSON.parse(data);
              var subname2 = json_data[0]['subName2'];
              // alert(json_data[0]['subName2']);

              showFundTrf(subname2);
              showDeposit(subname2);
            }
          });

        }

        function showFundTrf(subname2) {

          // var cus_id = document.getElementById('cus_no').value;
          // cus_id =cus_id.replace(/\s/g, '');

          var bank_name = subname2;
          //                        cus_name =cus_name.replace(/\s/g, '');

                                //  alert(bank_name);
          $.ajax({
            url:'<?php echo base_url('Bank_con/loadAll_FundTransfer');?>',
            type:'POST',
            data: {
              bank_name:bank_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';
              if(data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:left;'>" + json_data[i].serialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  "<td style='text-align:left;'>" + json_data[i].memo + "</td>" +
                  //                                            "<td>" + json_data[i].cusName + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].transAmount, 2, ',') + "</td>" +
                  "<td style='text-align:left;'>" + json_data[i].username + "</td>" +
                  "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Bank_con/fundSummery/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                  "</tr>";



                }
                $('#ProformaInvoice1_body').empty();
                $('#ProformaInvoice1_body').html(str);
              }
              else {

                str="<tr></tr>";
                //                                    $('#JBOrder1_body').html(str);
                $('#ProformaInvoice1_body').empty();
              }
            }
          });
        };

        function showCashIn() {

          var cus_id = document.getElementById('cus_no').value;
          cus_id =cus_id.replace(/\s/g, '');

          var cus_name = document.getElementById('cus_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

          //                        alert(cus_name);
          $.ajax({
            url:'<?php echo base_url('Customer_center_con/loadAll_CashInvoice');?>',
            type:'POST',
            data: {
              cus_name:cus_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';
              if(data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:left;'>" + json_data[i].serialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  //                                            "<td>" + json_data[i].cusName + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                  "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/Cash_invoice_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                  "</tr>";



                }
                $('#CashInvoice1_body').empty();
                $('#CashInvoice1_body').html(str);
              }
              else {

                str="<tr></tr>";
                //                                    $('#JBOrder1_body').html(str);
                $('#CashInvoice1_body').empty();
              }
            }
          });
        };

        function showSVAT() {

          var cus_id = document.getElementById('cus_no').value;
          cus_id =cus_id.replace(/\s/g, '');

          var cus_name = document.getElementById('cus_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

          //                        alert(cus_name);
          $.ajax({
            url:'<?php echo base_url('Customer_center_con/loadAll_svatIncoice');?>',
            type:'POST',
            data: {
              cus_name:cus_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';
              if(data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  //                                            "<td>" + json_data[i].cusName + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                  "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>Svat_invoice/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                  "</tr>";



                }
                $('#SVATInvoice1_body').empty();
                $('#SVATInvoice1_body').html(str);
              }
              else {

                str="<tr></tr>";
                //                                    $('#JBOrder1_body').html(str);
                $('#SVATInvoice1_body').empty();
              }
            }
          });
        };

        function showSalere() {

          var cus_id = document.getElementById('cus_no').value;
          cus_id =cus_id.replace(/\s/g, '');

          var cus_name = document.getElementById('cus_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

          //                        alert(cus_name);
          $.ajax({
            url:'<?php echo base_url('Customer_center_con/loadAll_SalesReturn');?>',
            type:'POST',
            data: {
              cus_name:cus_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';
              if(data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  //                                            "<td>" + json_data[i].cusName + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                  "<td style='text-align:center; class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/Sales_return_controll/selectUpdate/"+json_data[i].id+"'><i class='fa fa-hand-o-up '></i></a></td>" +
                  "</tr>";
                }
                $('#SalesReturn1_body').empty();
                $('#SalesReturn1_body').html(str);
              }
              else {

                str="<tr></tr>";
                //                                    $('#JBOrder1_body').html(str);
                $('#SalesReturn1_body').empty();
              }
            }
          });
        };

        function showDis() {

          var cus_id = document.getElementById('cus_no').value;
          cus_id =cus_id.replace(/\s/g, '');

          var cus_name = document.getElementById('cus_name').value;
          //                        cus_name =cus_name.replace(/\s/g, '');

          //                        alert(cus_name);
          $.ajax({
            url:'<?php echo base_url('Customer_center_con/loadAll_DispatchNote');?>',
            type:'POST',
            data: {
              cus_name:cus_name
            },
            success: function (data) {
              //                                alert(data);
              var str='';
              if(data!='NV') {
                var json_data = JSON.parse(data);

                for (var i = 0; i < json_data.length; i++) {
                  str += "<tr>" +
                  "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                  "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                  //                                            "<td>" + json_data[i].cusName + "</td>" +
                  "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                  "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url();?>customer_controll/dispatch_note_controll/selectUpdate/"+json_data[i].id+"'></a></td>" +
                  "</tr>";
                }
                $('#DispatchNote1_body').empty();
                $('#DispatchNote1_body').html(str);
              }
              else {

                str="<tr></tr>";
                //                                    $('#JBOrder1_body').html(str);
                //                                    alert('hiii');
                $('#DispatchNote1_body').empty();
              }
            }
          });
        };

        /*===================== starting of js code for snapshot charts=============*/

        $('#snapshot').click(function () {
          $('#cus_panel').attr('style','display:none;');
          $('#snapshot_panel').attr('style','');
          $('#back').attr('style','margin-right: 16px !important;margin-top: 2px !important;');
        });

        $('#back').click(function () {
          $('#cus_panel').attr('style','');
          $('#snapshot_panel').attr('style','display:none;');
          $('#back').attr('style','display:none;');
        });

        $("#dates").change(function () {
          var from_date =$("#from").val();
          var to_date =$("#to").val();
          var cus_name =$("#customer2").val();

          document.getElementById("newurl").src="<?PHP echo base_url();?>Snapshot_con/iframe_snap_1?from"+ encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
        });




        $('#customerName').change(function () {

          //        $("#customer2").val()=$('#customerName').val();
          document.getElementById('customer2').value = $('#customerName').val();

          var from_date =$("#from").val();
          var to_date =$("#to").val();
          var cus_name =$("#customer2").val();
          //        alert(cus_name);

          document.getElementById("newurl").src="<?PHP echo base_url();?>Snapshot_con/iframe_snap_1?from"+encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
          document.getElementById("newurl2").src="<?PHP echo base_url();?>Customer_center_con/iframe_snap_sales?from"+encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
        });

        /*===================== ending of js code for snapshot charts=============*/
        </script>


        <!-------------------------------------start column customization modules  ------------------------------->


        <div id="modalCustomizeColumns" class="modal fade" role="dialog">
                    <div class="modal-dialog" style="border:8px solid #222d32;">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header " style="background:#222d32;color:white;">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Customize Columns</h4>
                            </div>
                            <div class="modal-body" id="errormodal2" style="text-align: left;max-height:400px;overflow:auto">
                                <p>Please select required columns</p>
                                <form id="customize_columns_show" >
                                

                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal"  class="btn btn-primary btn-flat " id="ok">Cancel</button>
                                <button type="button" class="btn bg-purple btn-flat customize_columns_btn_2" >Update</button>

                            </div>
                        </div>

                    </div>
                </div>



                 <script>
                 
                        function init_customize_colum(tbl,formType,margin=false){
                            var marginLeft  =   '20px';

                            if(margin){
                                marginLeft  =   '0px';
                            }
                            $(tbl+"_length").append('<button type="button" data-tbl="'+tbl+'" data-form="'+formType+'" class="btn btn-sm btn-flat bg-blue cutomize_cols" style="margin-left: '+marginLeft+';"><i class="fa fa-cogs"></i> Column Customize</button>');
                        }

                        $(".customize_columns_btn_2").on('click',function(){

                            var numberOfChecked = $('.col_cus_chk:checked').length;

                            // alert(numberOfChecked);

                            if (numberOfChecked > 8) {
                                show_error_msg_modal("Can not update, You have reached the maximum number of columns.");
                            } else {
                                $.ajax({
                                url: "<?php echo base_url("Column_customize_con/save_columns"); ?>",
                                type: 'POST',
                                data: $("#customize_columns_show").serialize(),
                                success: function (data) {
                                    var data_json   =   JSON.parse(data);
                                    $("#modalCustomizeColumns").modal('hide');

                                    show_error_msg_modal("Successfully update, Please refresh the page for changes.");
                                    
                                }
                                });
                            }
                            
                        })
                        $('body').on('click','.bank_cutomize_cols',function(){
                            var formName    =   $(this).attr('data-form');
                            var tblName     =   $(this).attr('data-tbl');

                            $.ajax({
                                    url: "<?php echo base_url("Column_customize_con/get_columns_active"); ?>",
                                    type: 'POST',
                                    data: {
                                        "formName": formName,
                                    },
                                    success: function (data) {
                                        var data_json   =   JSON.parse(data);
                                        $("#customize_columns_show").html('<input type="hidden" name="formName" value="'+formName+'"/>');
                                        $("#customize_columns_show").append('<input type="hidden" name="tblName" value="'+tblName+'"/>');

                                        $("#customize_columns_show").append('<table class="table" style="width:100%"><thead><tr><th>Column</th><th>Width</th></tr></thead><tbody>');
                                        for(var i=0;i<data_json.length;i++){
                                            var check_col   =   "";
                                            var disable_col   =   "";
                                            if(data_json[i]['enable']==1){check_col="checked";}
                                            if(data_json[i]['locked']==1){disable_col="disabled title='Locked Column Cannot Untick'";}

                                            var table_data  =   '<tr>';
                                            table_data      +=   '<td>';
                                            table_data      +=   '<input class="col_cus_chk" type="checkbox" name="check_column_cus_'+data_json[i]['id']+'" value="1"'+check_col+' '+disable_col+'/> ';
                                            table_data      +=   '<span>'+data_json[i]['column_alias']+'</span>';
                                            table_data      +=   '<input type="hidden" name="column_cus_id[]" value="'+data_json[i]['id']+'"/> ';
                                            table_data      +=   '</td>';
                                            table_data      +=   '<td>';
                                            table_data      +=   '<input type="text" name="check_width_cus_'+data_json[i]['id']+'" value="'+data_json[i]['width']+'"'+check_col+'/> ';
                                            table_data      +=   '</td>';
                                            table_data      +=   '</tr>';
                                            $("#customize_columns_show table").append(table_data);

                                            // $("#customize_columns_show").append('<input type="checkbox" name="check_column_cus_'+data_json[i]['id']+'" value="1"'+check_col+'/> ');
                                            // $("#customize_columns_show").append('<span>'+data_json[i]['column_alias']+'</span>');
                                            // $("#customize_columns_show").append('<input type="hidden" name="column_cus_id[]" value="'+data_json[i]['id']+'"/> ');
                                            // $("#customize_columns_show").append('<br/>');
                                        }
                                        $("#customize_columns_show").append('</tbody></table>');


                                        $("#modalCustomizeColumns").modal('show');
                                        
                                    }
                                });
                        });
                        function show_error_msg_modal(msg){
                            $("#alertErrorModal").modal('show');
                            $("#alert_error_modal_msg").html(msg);
                        }

                 </script>
                 <!-------------------------------------end column customization modules  ------------------------------->


      </div><!-- /.box-body -->
      <div class="apnel-footer">
        <!--Footer-->
      </div><!-- /.box-footer-->
    </div><!-- /.box -->

  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
