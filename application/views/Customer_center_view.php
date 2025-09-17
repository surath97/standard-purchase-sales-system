<?php

/**
 * Created by PhpStorm.
 * User/Developer: Dinesh Lakmal
 * Date: 11/29/2016
 * Time: 2:54 PM
 */
?>
<!-- Content Wrapper. Contains page content -->
<style>
  .table-hover thead tr:hover th,
  .table-hover tbody tr:hover td {
    background-color: #C0C0C0;
  }
  tbody{
    font-size: 14px;
}

  label {
    display: inline-block;
    max-width: 100%;
    margin-bottom: 5px;
  }

  div.dataTables_filter input {
    width: 202px !important;
    /*margin-left: -21px !important;*/
  }
  #reportUl{
  /* margin-left:-40px; */
  /* height:500px; */
  height:325px;
  overflow:auto;
  /* width: 220px; */
}

#reportUl li a{
  padding-left:2px;
}
.content {
    min-height: 250px;
    padding: 15px 15px 0 15px;
    margin-right: auto;
    margin-left: auto;
    margin-bottom:auto;
}
#my_data_tabless_filter {
        float: left !important;
        margin-left:-140px !important;
    }
</style>
<script>
  window.onload = $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
</script>
<?php
$prev_page      =   "";
$current_con2    =   explode("/", str_replace(base_url(), "", $_SERVER['HTTP_REFERER']));
$current_con     =   $current_con2[0];
if ($current_con == "customer_controll") {
  $current_con    =   $current_con2[0] . "/" . $current_con2[1];
}
$list_array = array('customer_controll/job_order_controll#job_order', 'customer_controll/estimate_controll#estimate', 'customer_controll/job_order_controll#job_order', 'customer_controll/proforma_invoice_controll#proforma_invoice', 'Invoice_control#invoice', 'customer_controll/Cash_invoice_controll#cash_invoice', 'Svat_invoice#svat_invoice', 'customer_controll/sales_return_controll#sales_return', 'customer_controll/Svat_return_controll#sales_return3', 'customer_controll/dispatch_note_controll#dispatch_note', 'customer_controll/Customer_payment_control#customerPay');

foreach ($list_array as $row) {
  $arr    =   explode("#", $row);

  if ($arr[0] == $current_con) {
    $prev_page  =   $arr[1];
  }
}



?>
<div class="content-wrapper">
  <section class="content">
    <!-- Default box -->
    <div class="box">
      <div class="box-header with-border">
        <h5 class=" box-title col-sm-11">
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
        <div class="col-sm-12 no-padding">
          <div class="col-sm-6 text-left header-new-child no-padding">
            <section class="content-header">
              <h1 class="" style="margin-top:-12px; position:absolute;">
                  <i class="fa fa-bars"></i> &nbsp;
                  Customer Center
              </h1>
            </section>
          </div>

          <div class="col-sm-6 header-new-child">
            <span class="pull-right">
              <div class="btn-group" role="group">
                <a class="btn btn-success" href=" <?php echo base_url('Customer_list_control/LoadCustomerView'); ?>">New Customer</a>
                <!-- <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  New Customer
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  <li><a href="<?php //echo base_url('Customer_list_control/LoadCustomerView'); 
                                ?>">New</a></li>
                  <li><a href="<?php //echo base_url('Customer_center_con/loadInactiveCustomerView'); 
                                ?>">Inactive List</a></li>
                </ul> -->
                <!--</div>-->
              </div>
              <div class="btn-group" role="group">
                <!--<div class="col-sm-1 pull-right">-->
                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  New Transaction
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  <!-- <li class=""><a href="<?php echo base_url('customer_controll/job_order_controll'); ?>">Job Order</a></li> -->
                  <!-- <li class=""><a href="<?php echo base_url('customer_controll/estimate_controll'); ?>">Estimate</a></li> -->
                  <!-- <li class=""><a href="<?php echo base_url('customer_controll/proforma_invoice_controll'); ?>">Proforma Invoice</a></li> -->
                  <li><a href="<?php echo base_url('Invoice_control/LoadAddInvoicetView'); ?>">Invoice</a></li>
                  <li class=""><a href="<?php echo base_url('customer_controll/Cash_invoice_controll'); ?>">Cash Invoice</a></li>
                  <!-- <li class=""><a href="<?php echo base_url('Svat_invoice'); ?>">SVAT Invoice</a></li> -->
                  <!--                <li><a href="<?php /*echo base_url('Invoice_Cuscontrol/LoadAddInvoicetView'); */ ?>">Non Vat Invoice</a></li>-->
                  <li class=""><a href="<?php echo base_url('customer_controll/sales_return_controll'); ?>">Sales Return</a></li>
                  <!-- <li class=""><a href="<?php echo base_url('customer_controll/Svat_return_controll'); ?>">SVAT Return</a></li> -->
                  <!-- <li class=""><a href="<?php echo base_url('customer_controll/dispatch_note_controll'); ?>">Dispatch Note</a></li> -->
                  <li ><a href="<?php echo base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'); ?>">Customer Payment</a></li>
                  
                </ul>
              </div>
              <div class="btn-group " role="group">
                <label class="btn btn-flat btn-success new-btn pull-right dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Customer Reports <span class="caret"></span></label>
                
                    <ul class="dropdown-menu dropdown-menu-right" id="reportUl">
                    <?php if($this->viewper[0]->customeragingsummary==1){?>
                            <li><a  onclick="" href="<?php echo base_url('Customer_reports/aging_summary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Customer Aging Summary</a></li>
                          <?php } ?>
                          <?php if($this->viewper[0]->customeragingdetail==1){?>
                            <li><a  onclick="" href="<?php echo base_url('Customer_reports/aging_details'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Customer Aging Details</a></li>
                          <?php } ?>
                          <?php if($this->viewper[0]->customerstatement==1){?>
                            <li><a  onclick="" href="<?php echo base_url('Report/CustomerStatement'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Customer Statement</a></li>
                          <?php } ?>
                          <?php if($this->viewper[0]->customerbalancedetail==1){?>
                            <li><a  onclick="" href="<?php echo base_url('Customer_reports/customerBalanceDetails'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Customer Balance Details</a></li>
                          <?php } ?>
                          <?php if($this->viewper[0]->customerbalancesummary==1){?>
                            <li><a  onclick="" href="<?php echo base_url('Customer_reports/customerBalanceSummary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Customer Balance Summary</a></li>
                          <?php } ?>
                          <?php if($this->viewper[0]->openinvoice==1){?>
                            <li><a  onclick="" href="<?php echo base_url('Customer_reports/open_invoice'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Open Invoices</a></li>
                          <?php } ?>
                          <?php if($this->viewper[0]->voideinvoice==1){?>
                            <li><a  onclick="" href="<?php echo base_url('Customer_reports/void_invoice_view'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> void Invoices</a></li>
                          <?php } ?>

                          <?php //if($this->viewper[0]->salesbycustomersummary==1){?>
                          <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByCustomerSummaryReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Customer Summary</a></li>
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbycustomerdetail==1){?>
                          <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByCustomerDetailsReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Customer Details</a></li>
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbyrepsummary==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByRepSummaryReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Rep Summary</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbyrepdetail==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByRepDetailsReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Rep Details</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbyitemsummary==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByItemSummaryReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Item Summary</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbyitemdetail==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByItemDetailsReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Item Details</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbyclasssummary==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByClassSummaryReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Class Summary</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbyclassdetail==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByClassDetailsReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Class Details</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbysitesummary==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleBySiteSummaryReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Site Summary</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->salesbysitedetail==1){?>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleBySiteDetailsReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sale by Site Details</a></li> -->
                          <!--                            --><?php //} ?>
                          <!--                            --><?php //if($this->viewper[0]->customerbalancesummary==1){?>
                          <li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/items_sold_to_customersReport'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Items Sold to Customers</a></li>
                          <?php //} ?>
                          <li hidden><a  onclick="" href="<?php echo base_url('Customer_reports/customer_movement'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Customer Movement</a></li>
                          <li hidden><a  onclick="setLoading();" href="<?php echo base_url('customize/Invoice_settlement_report'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Invoice Settlement </a></li>
                          <li hidden><a  onclick="setLoading();" href="<?php echo base_url('Open_reports_con/open_pi_report'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Open PI </a></li>
                          <li hidden><a  onclick="setLoading();" href="<?php echo base_url('Open_reports_con/open_pi_detail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Open PI Detail </a></li>
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Open_reports_con/open_jo_report'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Open Job Order </a></li> -->
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Open_reports_con/open_jo_detail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Open Job Order Detail</a></li> -->
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Open_reports_con/open_estimate_report'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Open Estimate </a></li> -->
                          <!-- <li><a  onclick="setLoading();" href="<?php echo base_url('Open_reports_con/open_estimate_detail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Open Estimate Detail</a></li> -->
                          <li><a href="<?php echo base_url('Report_4/createInvoiceReport'); ?>" target="_blank"><i class="fa fa-file-text-o " ></i> Invoice Details</a></li>
                          <li><a href="<?php echo base_url('Report_4/InvoiceSummary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Invoice Summary</a></li>
                          <!-- <li><a href="<?php echo base_url('Report_4/Cash_invoice_Deatail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Cash Invoice Details</a></li> -->
                          <!-- <li><a href="<?php echo base_url('Report_4/Cash_invoice_Summary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Cash Invoice Summary</a></li> -->
                          <!-- <li><a href="<?php echo base_url('Report_4/Sales_return_Detail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sales return Details</a></li> -->
                          <!-- <li><a href="<?php echo base_url('Report_4/Sales_return_Summary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i> Sales return Summary</a></li> -->
                          <li><a href="<?php echo base_url('Report_noncon_1/PI_detail');?>" target="_blank"><i class="fa fa-file-text-o "></i>PI Details</a></li>
                          <li><a href="<?php echo base_url('Report_noncon_1/PI_summary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i>PI  Summary</a></li>
                          <!-- <li><a href="<?php echo base_url('Report_noncon_2/JobOrder_detail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i>JobOrder Detail</a></li> -->
                          <!-- <li><a href="<?php echo base_url('Report_noncon_2/JobOrder_summary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i>JobOrder Summary</a></li> -->
                          <!-- <li><a href="<?php echo base_url('Report_noncon_2/Estimate_detail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i>Estimate Detail</a></li> -->
                          <!-- <li><a href="<?php echo base_url('Report_noncon_2/Estimate_summary'); ?>" target="_blank"><i class="fa fa-file-text-o "></i>Estimate Summary</a></li> -->
                          <!-- <li><a href="<?php echo base_url('Report_noncon_2/DeliverNote_detail'); ?>" target="_blank"><i class="fa fa-file-text-o "></i>Deliver Note Detail</a></li> -->
                    </ul>
                  </div>
            </div>
          </span>
        </div>
      </div>


      <div class="box-body well">

        <div class="col-sm-12 animated zoomIn" style="padding: 0px;">
          <!--                    <div class="">-->

          <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
          <div class="col-sm-3" style="padding: 0 10px 0 0;">
            <ul class="nav nav-tabs">
              <li id="cus_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#Expenses"><span>Customer</span></a></li>
              <li class="active" id="trans_tab" style="width: 50%;text-align: center;"><a data-toggle="tab" href="#items"><span>Transactions</span></a></li>

            </ul>
            <div class="tab-content" style="border: 1px solid #e3dddd;">
              <div id="Expenses" class="tab-pane fade in " style="overflow: auto;overflow-x:hidden;height: 697px;">
                <br>

                <script>

                </script>
                <table id="my_data_table_cus222" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                  <thead style="background-color: white;">
                    <tr>
                      <th style="text-align: center" class="hide">Customer Name</th>
                      <th style="text-align: center" class="hide">Amount</th>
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
                      $i = 0;
                      foreach ($list as $list_item) {
                    ?>
                        <tr>
                          <td id="cus_name_td<?PHP echo $i; ?>" onclick="show_detail(<?PHP echo $i; ?>);"> <?php echo $list_item->cusName; ?>
                            <input type="hidden" name="cus_name<?PHP echo $i; ?>" id="cus_name<?PHP echo $i; ?>" value="<?php echo $list_item->cusName; ?>">
                          </td>
                          <td class="hide" id="cus_amount<?PHP echo $i; ?>" style="text-align: right" onclick="show_detail(<?PHP echo $i; ?>);">
                            <?php ?>
                          </td>
                          <td class="hide" id="cus_code<?PHP echo $i; ?>"> <?php echo $list_item->cc; ?></td>
                          <td class="hide" id="com_name<?PHP echo $i; ?>"> <?php echo $list_item->companyName; ?></td>
                          <td class="hide" id="cus_add<?PHP echo $i; ?>"> <?php echo $list_item->address; ?></td>
                          <td class="hide" id="con_person<?PHP echo $i; ?>"> <?php echo $list_item->contact; ?></td>
                          <td class="hide" id="cus_phone<?PHP echo $i; ?>"> <?php echo $list_item->phone; ?></td>
                          <td class="hide" id="cus_fax<?PHP echo $i; ?>"> <?php echo $list_item->fax; ?></td>
                          <td class="hide" id="cus_email<?PHP echo $i; ?>"> <?php echo $list_item->email; ?></td>
                          <td class="hide" id="cus_id<?PHP echo $i; ?>"> <?php echo $list_item->cusnum; ?></td>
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
                  <!-- <li class="" id=""><a data-toggle="tab" href="#job_order" onclick="show_tab('job_order');">Job Order</a></li> -->
                  <!-- <li class="" id=""><a data-toggle="tab" href="#estimate" onclick="show_tab('estimate');">Estimate</a></li> -->
                  <!-- <li class="" id=""><a data-toggle="tab" href="#proforma_invoice" onclick="show_tab('proforma_invoice');">Proforma Invoice</a></li> -->
                  <li class="active" id=""><a data-toggle="tab" href="#invoice" onclick="show_tab('invoice');">Invoice</a></li>
                  <li class="" id=""><a data-toggle="tab" href="#cash_invoice" onclick="show_tab('cash_invoice');">Cash Invoice</a></li>
                  <!-- <li class="" id=""><a data-toggle="tab" href="#svat_invoice" onclick="show_tab('svat_invoice');">SVAT Invoice</a></li> -->
                  <!--                  <li id=""><a data-toggle="tab" href="#non_vat_invoice" onclick="show_tab('non_vat_invoice');">Non Vat Invoice</a></li>-->
                  <li class="" id=""><a data-toggle="tab" href="#sales_return" onclick="show_tab('sales_return');">Sales Return</a></li>
                  <!-- <li class="" id=""><a data-toggle="tab" href="#sales_return3" onclick="show_tab('sales_return3');">SVAT Return</a></li> -->
                  <!-- <li class="" id=""><a data-toggle="tab" href="#dispatch_note" onclick="show_tab('dispatch_note');">Dispatch Note</a></li> -->
                  <li  id=""><a data-toggle="tab" href="#customerPay" onclick="show_tab('customerPay');">Customer Pay</a></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-sm-9 no-padding" style="margin-bottom: -20px;">
            <button type="button" class="btn btn-info pull-right" id="back" style="display: none;"><i class="fa fa-hand-o-left" aria-hidden="true"></i>&nbsp;Back</button>
            <div class="panel" id="cus_panel" style="display: none;margin-left: -28px; margin-bottom:auto !important; height: 740px;">
              <div class="panel-heading" style="margin-top: -20px;padding-left: 10px;">
                <h3>Customer Information<small>&nbsp;&nbsp;&nbsp;&nbsp;
                <a id="edit_cus" class="btn btn-default" data-toggle="tooltip" title="" data-widget="chat-pane-toggle" data-original-title="Edit Customer" onclick="goEdit();"> <i class="fa fa-pencil"></i></a></small></h3>
                <hr style="border: 1px solid #e3dddd; margin-top: 0px;">
              </div>
              <div class="panel panel-body">
                <div class="row" style="margin-top: -26px;">
                  <div class="col-sm-12" style="padding-left: 12px;">
                    <div class="col-sm-6" style="padding-left: 0px;">
                      <table class="cont_info" style="width: 440px;" id="cont_info">
                        <tbody style="font-size:14px">
                          <tr>
                            <th style="width: 100px;vertical-align: top;">Code</th>
                            <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                            <td style="width: 320px;vertical-align: top;"><span id="code"></span></td>
                          </tr>
                          <tr>
                            <th style="width: 100px;vertical-align: top;">Company Name</th>
                            <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                            <td style="width: 320px;vertical-align: top;"><span id="com_name"></span></td>
                          </tr>
                            <th style="width: 100px;vertical-align: top;">Address</th>
                            <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>
                            <td style="width: 320px;vertical-align: top;"><span id="addr"></span></td>
                          </tr>
                        </tbody>
                      </table>

                    </div>
                    <div class="col-sm-6">
                      <table class="cont_info" style="width: 440px;">
                        <tbody style="font-size:14px">
                          <tr>
                            <th style="width: 100px;vertical-align: top;">Contact Person</th>
                            <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th> 
                            <td style="width: 320px;vertical-align: top;"><span id="con_person"></span></td>
                          </tr>
                          <tr>
                            <th style="width: 100px;vertical-align: top;">Phone&nbsp;:</th>
                            <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th>  
                            <td style="width: 320px;vertical-align: top;"><span id="phone"></span></td>
                          </tr>
                          <tr>
                            <th style="width: 100px;vertical-align: top;">Fax&nbsp;:</th>
                            <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th> 
                            <td style="width: 320px;vertical-align: top;"><span id="fax"></span></td>
                          </tr>
                          <tr>
                            <th style="width: 100px;vertical-align: top;">Email&nbsp;:</th>
                            <th style="width: 20px;vertical-align: top;">&nbsp; : &nbsp;</th> 
                            <td style="width: 320px;vertical-align: top;"><span id="email"></span></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <div class="col-sm-6">
                      <input id="cus_no" class="hide">
                      <input id="cus_name" class="hide">
                    </div>
                    <div class="col-sm-2 hide">
                      <button type="button" class="btn btn-info" id="snapshot" style="margin-right: 16px;margin-top: 2px;"><i class="fa fa-eye" aria-hidden="true"></i>&nbsp; Snapshot</button>
                    </div>
                  </div>
                  <br><br><br><br><br><br><br>
                  <!--=================starting of customer information below tab panes==============-->
                  <style>
                    .nav-pills {
                      border-top: 1px solid #337ab7;
                    }

                    .nav-pills li a:hover {
                      background-color: #337ab7;
                      color: #FFF;
                    }

                    .nav-pills2 {
                      border-top: 1px solid #337ab7;
                      border-bottom: 1px solid #337ab7;
                    }
                    #cusTabs li a{
                      padding-left:7px;
                      padding-right:7px;
                  }
                  </style>
                  <ul style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; width: 100%; margin-top: -45px;" class="nav nav-pills">
                    <!-- <li class="active"><a data-toggle="tab" href="#PR1" id="jb1" onclick="showjb();">Job Order</a></li> -->
                    <!-- <li ><a data-toggle="tab" href="#JBTOrder">Job Ticket</a></li>-->
                    <!-- <li class=""><a data-toggle="tab" href="#Estimate1" id="est1" onclick="showEsti()">Estimate</a></li> -->
                    <!-- <li class=""><a data-toggle="tab" href="#ProformaInvoice1" id="pro_in1" onclick="showProIn();">Proforma Invoice</a></li> -->
                    <li><a data-toggle="tab" href="#Invoice1" id="in1" onclick="showIn();">Invoice</a></li>
                    <li class=""><a data-toggle="tab" href="#CashInvoice1" id="ca_in1" onclick="showCashIn();">Cash Invoice</a></li>
                    <!-- <li class=""><a data-toggle="tab" href="#SVATInvoice1" id="svat1" onclick="showSVAT();">SVAT</a></li> -->
                    <li class=""><a data-toggle="tab" href="#SalesReturn1" id="sale_re1" onclick="showSalere();">Sales Return</a></li>
                    <!-- <li class=""><a data-toggle="tab" href="#SalesReturn2" id="sale_re2" onclick="showSalerev();">SVAT Return</a></li> -->
                    <!-- <li class=""><a data-toggle="tab" href="#DispatchNote1" id="disno1" onclick="showDis();">Dispatch Note</a></li> -->
                    <li ><a data-toggle="tab" href="#customerPay1" id="cus_pay1" onclick="showCusPay();">Customer Pay</a></li>

                  </ul>
                  <!--<hr>-->
                  <br>
                  <div class="box-body tab-content">
                    <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                    <div id="PR1" class="col-sm-12 tab-pane fade in active no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                        <!--<table id="my_data_table7" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">-->

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="JBOrder1_body">

                        </tbody>
                      </table>
                    </div>

                    <div id="Invoice1" class="col-sm-12 tab-pane fade in no-padding" style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table112" name="Invoice" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="Invoice1_body">

                        </tbody>
                      </table>
                    </div><!-- End Invoice Table-->
                    <div id="Estimate1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table111" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="Estimate1_body">

                        </tbody>
                      </table>
                    </div><!-- End Estimate Table-->
                    <div id="ProformaInvoice1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table21" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="ProformaInvoice1_body">

                        </tbody>
                      </table>
                    </div><!-- End Proforma Invoice Table-->
                    <div id="CashInvoice1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table31" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="CashInvoice1_body">

                        </tbody>
                      </table>
                    </div><!-- End Cash Invoice Table-->
                    <div id="SVATInvoice1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table41" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="SVATInvoice1_body">

                        </tbody>
                      </table>
                    </div><!-- End SVAT Invoice  Table-->
                    <div id="SalesReturn1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table51" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="SalesReturn1_body">

                        </tbody>
                      </table>
                    </div><!-- End Sales Return  Table-->

                    <!-- End SVAT Return  Table-->
                    <div id="SalesReturn2" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table52" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="SalesReturn2_body">

                        </tbody>
                      </table>
                    </div><!-- End Sales Return  Table-->
                    <div id="DispatchNote1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table61" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:100px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="DispatchNote1_body">

                        </tbody>
                      </table>
                    </div>
                    <div id="customerPay1" class="col-sm-12 tab-pane fade in no-padding " style="overflow: auto; height: 400px; margin-top: -20px;">
                      <table id="my_data_table61" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                          <tr>
                            <th style="text-align: center;width:200px">Number</th>
                            <th style="text-align: center;width:200px">Date</th>
                            <!--                                                        <th style="text-align: center">Customer Name</th>-->

                            <th style="text-align: center;width:100px">Amount</th>
                            <!--<th> Type</th>-->
                            <!--<th>Description</th>-->
                            <th style="text-align: center;width:100px">Action </th>
                          </tr>
                        </thead>
                        <tbody id="customerPay1_body">

                        </tbody>
                      </table>
                    </div><!-- End Dispatch Note  Table-->
                  </div><!-- End box-body tab-content  -->

                  <!--ending of customer information below tab panes-->
                </div>
              </div>
            </div>
            <div class="panel" id="snapshot_panel" style="display: none;">
              <div class="panel-heading" style="margin-top: -20px;">
                <h3>Snapshot &nbsp; </h3>
                <hr style="border: 1px solid #e3dddd; margin-top: 0px;">
              </div>
              <div class="panel panel-body" style="margin-top: -32px;">
                <!--stating of the charts in snapshort panel-->
                <form action="<?PHP echo base_url(); ?>Snapshot_con/viewsaleByCustomerDetailsReport" method="post">
                  <div class="col-sm-4" style="padding: 0px;">
                    <div class="form-group">
                      <label for="dates" class="col-sm-3 control-label ">Customer:
                        <!--<span style="color:red;" >*</span>-->
                      </label>
                      <!--                                            --><?PHP //echo $customer;
                                                                          ?>
                      <div class="col-sm-9">
                        <select name="customer" id="customerName" class="form-control required">
                          <!--                                                        <option value="All"  >All</option>-->
                          <?PHP foreach ($customers as $customer) { ?>
                            <option value="<?PHP echo $customer->cusName; ?>" <?PHP if ($customer->cusName == $customer1) {
                                                                                echo 'selected';
                                                                              } ?>><?PHP echo $customer->cusName; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                    <br>
                  </div>
                </form>
                <br><br><br>
                <div class="col-md-6">
                  <!-- BAR CHART -->
                  <div class="box box-success">
                    <div class="box-header with-border">
                      <h3 class="box-title">Sales History</h3>
                      <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <!--                                            <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>-->
                      </div>
                    </div>
                    <div class="box-body">
                      <iframe src="<?PHP echo base_url('Customer_center_con/iframe_snap_sales'); ?>" style="border:none;width:106%;height:261px; margin-left: -3%;" name="newurl2" id="newurl2"></iframe>
                    </div><!-- /.box-body -->
                  </div><!-- /.box -->
                </div><!-- /.col -->
                <div class="col-md-6">
                  <script>
                    function change_datePickers() {
                      var value = $('#dates').val();
                      //                                                alert(value);
                      var from, to;
                      var today = new Date();

                      var dd = today.getDate();
                      if (dd < 10) dd = '0' + dd;

                      var mm = today.getMonth() + 1; //January is 0!
                      var yyyy = today.getFullYear();

                      today_date = yyyy + '-' + mm + '-' + dd;
                      //                                                alert(dd);
                      //                                                alert(yyyy+'-'+mm+'-'+dd);
                      if (value === "All") { // ok
                        from = "1900-01-01";
                        to = today_date;
                      }
                      if (value === "Today") { // ok
                        from = today_date;
                        to = today_date;
                      }
                      if (value === "This Month") {
                        from = yyyy + '-' + mm + '-01';
                        //                                                    var last_day = new Date(yyyy, mm, 0).getDate();
                        //                                                    to = yyyy+'-'+mm +'-'+last_day;
                        var last_day = new Date(yyyy, mm, 0).getDate();
                        to = yyyy + '-' + (mm) + '-' + last_day;
                        //                                                    to = today_date;
                      }
                      if (value === "This Week") {

                        //                                                    var d = new Date();
                        //alert(d);
                        //get no of the day of this week
                        var day = today.getDay();
                        //                                                    console.log('day= '+ day);
                        //                                                    alert(day);
                        //                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                        var diff = today.getDate() - day;
                        //                                                    alert(today.getDate());
                        //                                                    console.log('diff= '+ diff);
                        //                                                    alert(diff);
                        //alert(d.setDate(diff));
                        var x = new Date(today.setDate(diff));
                        //                                                    alert(diff);
                        //                                                    alert(x);
                        //                                                    console.log(x);
                        //                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                        from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                        to = today_date;
                      }
                      if (value === "Last Week") {

                        var day = today.getDay();
                        var day2 = day + 7;
                        day += 1;
                        //                                                   console.log('day= '+ day);
                        //                                                   console.log('day2= '+ day2);
                        //                                                    alert(day);

                        var diff = today.getDate() - day;
                        var diff2 = today.getDate() - day2;
                        //alert(d.setDate(diff));
                        //                                                    console.log('today= '+ today);
                        //                                                    console.log( '');
                        //                                                    console.log('diff = '+ diff );
                        var x = new Date(today.setDate(diff));
                        //                                                    console.log('new Date(today.setDate(diff)) ' );
                        //                                                    console.log('today1= '+ today);
                        //                                                    console.log('new Date x '+x);
                        today = new Date();
                        var x2 = new Date(today.setDate(diff2));
                        //                                                    console.log( '');
                        //                                                    console.log('new Date(today.setDate(diff2)) ' );
                        //                                                    console.log('diff2= '+ diff2);
                        //                                                    console.log('today2= '+ today);
                        //                                                    console.log('new Date x2 '+x2);
                        //                                                    alert(diff);
                        //                                                    alert(x);
                        //                                                    console.log('-----------------------------------');
                        //                                                    console.log('today= '+ today);
                        //                                                    console.log(new Date(today.setDate(-8)));
                        //                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                        from = x2.getFullYear() + '-' + (x2.getMonth() + 1) + '-' + x2.getDate();
                        to = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                      }
                      if (value === "Last Month") {
                        //                                                    alert(mm);
                        if (mm === 1) {
                          var temp_mm = 12;
                          var temp_yy = yyyy - 1;
                        } else {
                          var temp_mm = mm - 1;
                          var temp_yy = yyyy;
                        }
                        from = temp_yy + '-' + temp_mm + '-01';
                        var last_day = new Date(temp_yy, temp_mm, 0).getDate();
                        to = temp_yy + '-' + temp_mm + '-' + last_day;
                      }

                      if (value === "This Financial Year") {
                        //                                                    var d1 = new Date();
                        var d2 = new Date(yyyy + '-04-01');
                        if (today.getTime() <= d2.getTime()) {
                          from = (yyyy - 1) + '-04-01';
                          to = yyyy + '-03-31';
                          //                                                        console.log('today lt');
                        } else {
                          from = yyyy + '-04-01';
                          to = (yyyy + 1) + '-03-31';
                          //                                                        console.log('today gt');
                        }

                      }

                      if (value === "Last Financial Year") {
                        var d2 = new Date(yyyy + '-04-01');
                        if (today.getTime() <= d2.getTime()) {
                          from = (yyyy - 2) + '-04-01';
                          to = (yyyy - 1) + '-03-31';
                        } else {
                          from = (yyyy - 1) + '-04-01';
                          to = (yyyy) + '-03-31';
                        }
                        //                                                    from = (yyyy-1)+'-04-01';
                        //                                                    to = (yyyy)+'-03-31';
                      }
                      //                                                console.log(from);
                      //                                                console.log(to);
                      $('#from').val(from);
                      $('#to').val(to);
                    }
                  </script>
                  <!-- BAR CHART -->
                  <form action="<?PHP echo base_url('Snapshot_con/viewsaleByItemDetailsReport'); ?>" method="post">
                    <div class="box box-success">
                      <div class="col-sm-4 hide">
                        <div class="form-group">
                          <label for="from" class="col-sm-4 control-label"> From: &nbsp;
                            <!--<span style="color:red;" >*</span>-->
                          </label>
                          <div class="col-sm-8 ">
                            <div class=" input-group">
                              <input type="text" class="form-control date-picker required" value="<?php echo $from; ?>" data-date-format="yyyy-mm-dd" name="from" id="from" placeholder="">
                              <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                              </div>
                            </div>
                            <?php echo form_error('from'); ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-4 hide">
                        <div class="form-group">
                          <label for="to" class="col-sm-4 control-label"> To: &nbsp;
                            <!--<span style="color:red;" >*</span>-->
                          </label>
                          <div class="col-sm-8 ">
                            <div class=" input-group">
                              <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd" name="to" id="to" placeholder="">
                              <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                              </div>
                            </div>
                            <?php echo form_error('to'); ?>
                          </div>
                        </div>
                      </div>
                      <div class="box-header with-border">
                        <h3 class="box-title">Best Selling Item</h3>
                        <div class="box-tools pull-right">

                          <input type="text" name="customer2" id="customer2" value="<?PHP if (isset($customer1)) {
                                                                                      echo $customer1;
                                                                                    } ?>" class="hide">
                        </div>

                      </div>
                      <div class="box-body">
                        <iframe src="<?PHP echo base_url('Snapshot_con/iframe_snap_1'); ?>" style="border:none;width:105%;height:261px; margin-left: -2%" name="newurl" id="newurl"></iframe>
                      </div><!-- /.box-body -->
                    </div><!-- /.box -->
                  </form>
                </div>
                <!--ending of the charts in snapshort panel-->

              </div>
            </div>

            <div class="panel" id="trans_panel">
              <div class="panel panel-body tab-content">
                <div class="row" style="margin-top: -26px;">
                  <div id="customerPay" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_cp" name="customerPay" class="table table-bordered table-striped table-hover table-responsive ">

                      <?php
                          foreach($cp_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="80"/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($cp_list_cols as $row){?>
                                <th class="text-center"><?php echo $row->column_alias;?></th>
                            <?php } ?>
                            <th style="text-align: center;">Action </th>

                        </thead>

                      <tbody>
                        <?php
                        if (!empty($customerPay)) {
                          foreach ($customerPay as $list_pay) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list_pay->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list_pay->date ?></td>
                              <td style="text-align: left;"><?php echo $list_pay->cusname ?></td>

                              <td style="text-align: right"><?php echo number_format($list_pay->amount, '2', '.', ','); ?></td>
                              <!--                                                    <td><?php // echo $list_pr->accountType 
                                                                                          ?></td>-->
                              <!--<td><?php // echo $list_pr->Description       
                                      ?></td>-->

                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url(); ?>customer_controll/Customer_payment_control/selectUpdate/<?php echo $list_pay->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                <!--<a type="button" href="<?php // echo base_url('Invoice_control/selectUpdate') . '/' . $list->id; 
                                                            ?>"><i class="fa fa-hand-o-up "></i></a>-->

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
                    <table id="my_data_table_jo" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                      <!--<table id="my_data_table7" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">-->

                        <colgroup>
                        <?php
                          foreach($jo_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="80"/>
                          <col width="80"/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($jo_list_cols as $row){?>
                                <th class="text-center"><?php if ($row->column_alias == 'Serial No') {
                                    echo 'Number';
                                  }else if($row->column_alias == 'Customer Name'){
                                    echo 'Customer ';
                                  }else{
                                    echo $row->column_alias;
                                  }?></th>
                            <?php } ?>
                      
                            <th style="text-align: center;">Loading </th>
                            <th class="hidden" style="text-align: center;">Approved </th>
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        if (!empty($loadJoborder)) {
                          foreach ($loadJoborder as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list->date; ?></td>
                              <td style="text-align: center;"><?php echo $list->cusName; ?></td>

                              <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                      ?>
                              <!--</td>-->
                              <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                              <!--                                                    <td><?php // echo $list_pr->accountType 
                                                                                          ?></td>-->
                              <!--<td><?php // echo $list_pr->Description       
                                      ?></td>-->

                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('customer_controll/job_order_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                  
                  <div id="invoice" class="col-sm-12 tab-pane fade in">
                    <br>
                    <table id="my_data_table_inv" name="Invoice" class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;">
                      <colgroup>
                        <?php
                          foreach($inv_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          
                          <col width="100"/>
                          <col width="80"/>
                      </colgroup>  
                      <thead style="background-color: white;">
                        <tr>
                            <?php
                            foreach($inv_list_cols as $row){?>
                                <th class="text-center"><?php if ($row->column_alias == 'Serial No') {
                                    echo 'Number';
                                  }else if($row->column_alias == 'Customer Name'){
                                    echo 'Customer ';
                                  }else{
                                    echo $row->column_alias;
                                  }?></th>
                            <?php } ?>
                      
                          
                            <th style="text-align: center;">Loaded </th>
                            <th style="text-align: center;">Action </th>
                          </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($loadInvoice)) {
                          foreach ($loadInvoice as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list->date ?></td>
                              <td style="text-align: center;"><?php echo $list->cusName ?></td>
                              <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                            echo number_format($amount, '2', '.', ',');  ?></td>
                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('Invoice_control/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Invoice Table-->
                  <div id="estimate" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_est" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                      <colgroup>
                        <?php
                          foreach($est_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="80px"/>
                          <col width="80px"/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($est_list_cols as $row){?>
                                <th class="text-center"><?php echo $row->column_alias;?></th>
                            <?php } ?>
                            <th style="text-align: center;">Loaded </th>
                            <th class="hidden" style="text-align: center;">Approved </th>
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        if (!empty($loadEstimate)) {
                          foreach ($loadEstimate as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list->date; ?></td>
                              <td style="text-align: center;"><?php echo $list->cusName; ?></td>

                              <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                      ?>
                              <!--</td>-->
                              <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                              <!--                                                    <td><?php // echo $list_pr->accountType 
                                                                                          ?></td>-->
                              <!--<td><?php // echo $list_pr->Description       
                                      ?></td>-->

                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('customer_controll/Estimate_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Estimate Table-->
                  
                  
                  <div id="proforma_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_pi" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                      <colgroup>
                        <?php
                          foreach($pi_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="100"/>
                          <col width="100"/>
                          <col width="80"/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($pi_list_cols as $row){?>
                                <th class="text-center"><?php if ($row->column_alias == 'Serial No') {
                                    echo 'Number';
                                  }else if($row->column_alias == 'Customer Name'){
                                    echo 'Customer ';
                                  }else{
                                    echo $row->column_alias;
                                  }?></th>
                            <?php } ?>
                      
                            <th style="text-align: center;">Approved </th>
                            <th style="text-align: center;">Loaded </th>
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        if (!empty($loadProformaInvoice)) {
                          foreach ($loadProformaInvoice as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list->date; ?></td>
                              <td style="text-align: left;"><?php echo $list->cusName; ?></td>

                              <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                      ?>
                              <!--</td>-->
                              <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                              <!--                                                <td><?php // echo $list_pr->accountType       
                                                                                      ?></td>
                              <td><?php // echo $list_pr->Description       
                                  ?></td>-->

                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('customer_controll/proforma_invoice_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Proforma Invoice Table-->
                  <div id="cash_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_cinv" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                    <colgroup>
                      <?php
                        foreach($cashinv_list_cols as $row){?>
                            <col width="<?php echo $row->width;?>"/>
                        <?php } ?>
                        <col width="80"/>
                        <col width="80"/>
                        <col width=""/>
                    </colgroup>
                      <thead style="background-color: white;">
                        <tr>
                          <?php
                          foreach($cashinv_list_cols as $row){?>
                              <th class="text-center"><?php if ($row->column_alias == 'Serial No') {
                                  echo 'Number';
                                }else if($row->column_alias == 'Customer Name'){
                                  echo 'Customer ';
                                }else{
                                  echo $row->column_alias;
                                }?></th>
                          <?php } ?>
                          <th class="hidden" style="text-align: center;">Approval </th>
                          <th style="text-align: center;">Loaded </th>
                          <th style="text-align: center;">Action </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($loadCashInvoice)) {
                          foreach ($loadCashInvoice as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list->date; ?></td>
                              <td style="text-align: center;"><?php echo $list->cusName; ?></td>

                              <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                      ?>
                              <!--</td>-->
                              <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                              <!--                                                <td><?php // echo $list_pr->accountType       
                                                                                      ?></td>
                              <td><?php // echo $list_pr->Description       
                                  ?></td>-->

                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('customer_controll/Cash_invoice_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Cash Invoice Table-->
                  <div id="svat_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_svatinv" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                      <colgroup>
                        <?php
                          foreach($svatinv_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="100"/>
                          <col width="80"/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($svatinv_list_cols as $row){?>
                                <th class="text-center"><?php if ($row->column_alias == 'Serial No') {
                                    echo 'Number';
                                  }else if($row->column_alias == 'Customer Name'){
                                    echo 'Customer ';
                                  }else{
                                    echo $row->column_alias;
                                  }?></th>
                            <?php } ?>
                      
                            <th style="text-align: center;">Loaded </th>
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        if (!empty($loadsvatInvoice)) {
                          foreach ($loadsvatInvoice as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list->date; ?></td>
                              <td style="text-align: center;"><?php echo $list->cusName; ?></td>

                              <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                      ?>
                              <!--</td>-->
                              <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                            echo number_format($amount, '2', '.', ',');  ?></td>

                              <!--                                                <td><?php // echo $list_pr->accountType       
                                                                                      ?></td>
                              <td><?php // echo $list_pr->Description       
                                  ?></td>-->

                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('Svat_invoice/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End SVAT Invoice  Table-->
                  <div id="non_vat_invoice" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_nonvat" name="Invoice_nonvat" class="table table-bordered table-striped table-hover table-responsive ">

                      <thead style="background-color: white;">
                        <tr>
                          <th>Serial No</th>
                          <th>Date</th>
                          <th>Customer Name</th>

                          <!--<th>user Name</th>-->
                          <th>Amount</th>
                          <!--<th>Description</th>-->
                          <th>Action </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($loadInvoice_non)) {
                          foreach ($loadInvoice_non as $list) {
                        ?>
                            <tr>
                              <td><?php echo $list->date ?></td>
                              <td> <?php echo $list->serialNo; ?></td>
                              <td><?php echo $list->cusName ?></td>

                              <td><?php echo $list->username ?></td>
                              <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                            echo number_format($amount, '2', '.', ',');  ?></td>
                              <!--                                                <td><?php // echo $list_pr->accountType       
                                                                                      ?></td>
                              <td><?php // echo $list_pr->Description       
                                  ?></td>-->

                              <td class="text-blue text-right">
                                <a type="button" href="<?php echo base_url('Invoice_Cuscontrol/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Non VAT Invoice  Table-->
                  <div id="sales_return" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_sr" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                      <colgroup>
                        <?php
                          foreach($sr_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="100"/>
                          <col width="80"/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($sr_list_cols as $row){?>
                                <th class="text-center"><?php  if ($row->column_alias == 'Serial No') {
                                    echo 'Number';
                                  }else if($row->column_alias == 'Customer Name'){
                                    echo 'Customer ';
                                  }else{
                                    echo $row->column_alias;
                                  }?></th>
                            <?php } ?>
                      
                            <th style="text-align: center;">Approved </th>
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        if (!empty($loadSalesReturn)) {
                          foreach ($loadSalesReturn as $list) {
                            if ($list->svat == "0") {
                        ?>
                              <tr>
                                <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                                <td style="text-align: center;"><?php echo $list->date; ?></td>
                                <td style="text-align: center;"><?php echo $list->cusName; ?></td>

                                <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                        ?>
                                <!--</td>-->
                                <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                              echo number_format($amount, '2', '.', ',');  ?></td>

                                <!--                                                <td><?php // echo $list_pr->accountType       
                                                                                        ?></td>
                                <td><?php // echo $list_pr->Description       
                                    ?></td>-->

                                <td class="text-blue text-center">
                                  <a type="button" href="<?php echo base_url('customer_controll/Sales_return_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                </td>
                              </tr>
                        <?php
                            }
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Sales Return  Table-->

                  <!-- End SVAT Invoice  Table-->
                  <div id="sales_return3" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_svsr" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                      <colgroup>
                        <?php
                          foreach($svatsr_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="100"/>
                          <col width=""/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($svatsr_list_cols as $row){?>
                                <th class="text-center"><?php  if ($row->column_alias == 'Serial No') {
                                    echo 'Number';
                                  }else if($row->column_alias == 'Customer Name'){
                                    echo 'Customer ';
                                  }else{
                                    echo $row->column_alias;
                                  }?></th>
                            <?php } ?>
                      
                            <th class="hidden" style="text-align: center;">Approved </th>
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                      <tbody>
                        <?php
                        if (!empty($loadSalesReturn)) {
                          foreach ($loadSalesReturn as $list) {
                            if ($list->svat == "1") {
                        ?>
                              <tr>
                                <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                                <td style="text-align: center;"><?php echo $list->date; ?></td>
                                <td style="text-align: center;"><?php echo $list->cusName; ?></td>

                                <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                        ?>
                                <!--</td>-->
                                <td style="text-align: right"><?php $amount = (float) $list->totalAmount4;
                                                              echo number_format($amount, '2', '.', ',');  ?></td>

                                <!--                                                <td><?php // echo $list_pr->accountType       
                                                                                        ?></td>
                                  <td><?php // echo $list_pr->Description       
                                      ?></td>-->

                                <td class="text-blue text-center">
                                  <a type="button" href="<?php echo base_url('customer_controll/Svat_return_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                </td>
                              </tr>
                        <?php
                            }
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Sales Return  Table-->
                  <div id="dispatch_note" class="col-sm-12 tab-pane fade in " style="display: none;">
                    <br>
                    <table id="my_data_table_dn" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                      <colgroup>
                        <?php
                          foreach($dn_list_cols as $row){?>
                              <col width="<?php echo $row->width;?>"/>
                          <?php } ?>

                          <col width="80"/>
                      </colgroup>
                        <thead style="background-color: white;">
                          <tr>
                            <?php
                            foreach($dn_list_cols as $row){?>
                                <th class="text-center"><?php if ($row->column_alias == 'Serial No') {
                                    echo 'Number';
                                  }else if($row->column_alias == 'Customer Name'){
                                    echo 'Customer ';
                                  }else{
                                    echo $row->column_alias;
                                  }?></th>
                            <?php } ?>
                      
                            <th style="text-align: center;">Action </th>
                          </tr>
                        </thead>
                      
                      <tbody>
                        <?php
                        if (!empty($loadDispatchNote)) {
                          foreach ($loadDispatchNote as $list) {
                        ?>
                            <tr>
                              <td style="text-align: center;"> <?php echo $list->serialNo; ?></td>
                              <td style="text-align: center;"><?php echo $list->date; ?></td>
                              <td style="text-align: center;"><?php echo $list->cusName; ?></td>

                              <!--                                                            <td>--><?php //echo $list->username; 
                                                                                                      ?>
                              <!--</td>-->
                              <td style="text-align: right"><?php echo $list->qty;  ?></td>

                              <!--                                                <td><?php // echo $list_pr->accountType       
                                                                                      ?></td>
                                  <td><?php // echo $list_pr->Description       
                                      ?></td>-->

                              <td class="text-blue text-center">
                                <a type="button" href="<?php echo base_url('customer_controll/dispatch_note_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                              </td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div><!-- End Dispatch Note  Table-->
                </div>
              </div>
            </div>
          </div>
          <!--                    </div>-->
        </div>
        <script>

          $('#trans_tab').click(function() {
            $('#trans_panel').attr('style', '');
            $('#cus_panel').attr('style', 'display:none;');


            $('#snapshot_panel').attr('style', 'display:none;');
            $('#back').attr('style', 'display:none;');

          });

          $('#cus_tab').click(function() {
            $('#cus_panel').attr('style', '');
            $('#trans_panel').attr('style', 'display:none;');

          });

          var myTblNew1;
          var myTblNew2;
          var myTblNew3;
          var myTblNew4;
          var myTblNew5;
          var myTblNew6;
          var myTblNew7;
          var myTblNew8;
          var myTblNew9;
          var myTblNew10;
          var myTblNew11;
          var myTblNew12;
          var myTblNew13;
          var myTblNew14; 
          var myTblNew15;

          $(document).ready(function() {

            $('#my_data_table7').DataTable();
            //$('#my_data_table52').DataTable();
            $('#my_data_table53').DataTable();
            <?php if (!empty($prev_page)) { ?>

              $('a[href="#<?php echo $prev_page; ?>"]').tab('show');
              $('a[href="#<?php echo $prev_page; ?>"]').trigger('click');
            <?php } ?>

            $('#my_data_table_cus222').on('click', 'td', function() {

              show_detail($(this).find(".cus_id_sq").val());
            });


            //NEW DATATATBLE

            // DN CODE
            myTblNew5 = $('#my_data_table_jo').dataTable({
              
              // "bProcessing": true,
              // "bServerSide": true,
              // "sAjaxSource": "<?php echo base_url('Customer_center_con/get_joborder_list_ajax'); ?>",
              // "order": [0, "desc"],
              // "searchDelay": 450,
              // "aoColumns": [

                // {"sClass": "text-center"},
                // {"sClass": "text-center hidden"},
                // {"sClass": "text-center"}
                // {"sClass": "text-center"}
                
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-left"
                // },
                // {
                //   "sClass": "text-left"
                // },
                // {
                //   "sClass": "text-right"
                // },
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-center"
                // }
              // ]
            });

            $('#my_data_table_jo_filter input').unbind();
            $('#my_data_table_jo_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew5.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_jo','JOBORDER');

            // INVOICE CODE
            myTblNew2 = $('#my_data_table_cinv').dataTable({
              "bProcessing": true,
              "bServerSide": true,
              "sAjaxSource": "<?php echo base_url('Customer_center_con/get_cashinvoice_list_ajax'); ?>",
              "order": [0, "desc"],
              "searchDelay": 450,
              "aoColumns": [

                <?php
                        foreach($cashinv_list_cols as $row){?>
                          {"sClass":"text-<?php echo $row->align;?>"},
                      <?php } ?>

                {"sClass": "text-center hidden"},
                {"sClass": "text-center"},
                {"sClass": "text-center"}
                  
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-left"
                // },
                // {
                //   "sClass": "text-right"
                // },
                // {
                //   "sClass": "text-center"
                // }
              ]
            });

            $('#my_data_table_cinv_filter input').unbind();
            $('#my_data_table_cinv_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew2.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_cinv','CASHINVOICE');

            // SR CODE
            myTblNew9 = $('#my_data_table_cp').dataTable({
              "bProcessing": true,
              "bServerSide": true,
              "sAjaxSource": "<?php echo base_url('Customer_center_con/get_cus_pay_list_ajax'); ?>",
              "order": [0, "desc"],
              "searchDelay": 450,
              "aoColumns": [

                <?php
                        foreach($cp_list_cols as $row){?>
                          {"sClass":"text-<?php echo $row->align;?>"},
                        <?php } ?>
                {"sClass": "text-center"}
                
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-left"
                // },
                // {
                //   "sClass": "text-right"
                // },
                // {
                //   "sClass": "text-center"
                // }
              ]
            });

            $('#my_data_table_cp_filter input').unbind();
            $('#my_data_table_cp_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew9.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_cp','CUSTOMERPAYMENT');

            // DN CODE
            myTblNew4 = $('#my_data_table_dn').dataTable({
              // "bProcessing": true,
              // "bServerSide": true,
              // "sAjaxSource": "<?php echo base_url('Customer_center_con/get_dispatch_note_list_ajax'); ?>", // DPN No
              // "order": [0, "desc"],
              // "searchDelay": 450,
              // "aoColumns": [
                <?php
                          // foreach($dn_list_cols as $row){?>
                          //   {"sClass":"text-<?php echo $row->align;?>"},
                          <?php // } ?>

                // {"sClass": "text-center"}
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-left"
                // },
                // {
                //   "sClass": "text-right"
                // },
                // {
                //   "sClass": "text-center"
                // }
              // ]
            });

            $('#my_data_table_dn_filter input').unbind();
            $('#my_data_table_dn_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew4.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_dn','DELIVERYNOTE');

            // SR CODE
            myTblNew10 = $('#my_data_table_svsr').dataTable({
             
            });

            $('#my_data_table_svsr_filter input').unbind();
            $('#my_data_table_svsr_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew10.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_svsr','SVATSALESRETURN');

            // SR CODE
            myTblNew7 = $('#my_data_table_sr').dataTable({
              "bProcessing": true,
              "bServerSide": true,
              "sAjaxSource": "<?php echo base_url('Customer_center_con/get_sales_return_list_ajax'); ?>",
              "order": [0, "desc"],
              "searchDelay": 450,
              "aoColumns": [

                <?php
                        foreach($sr_list_cols as $row){?>
                          {"sClass":"text-<?php echo $row->align;?>"},
                        <?php } ?>

                {"sClass": "text-center"},
                {"sClass": "text-center"}
                
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-left"
                // },
                // {
                //   "sClass": "text-right"
                // },
                // {
                //   "sClass": "text-center"
                // },
                // {
                //   "sClass": "text-center"
                // }
              ]
            });

            $('#my_data_table_sr_filter input').unbind();
            $('#my_data_table_sr_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew7.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_sr','SALESRETURN');

            myTblNew1 = $('#my_data_table_inv').dataTable({
              "bProcessing": true,
              "bServerSide": true,
              "sAjaxSource": "<?php echo base_url('Customer_center_con/get_invoice_list_ajax'); ?>",
              "order": [0, "desc"],
              "searchDelay": 450,
              // "aoColumns": [{
              //     "sClass": "text-center"
              //   },
              //   {
              //     "sClass": "text-center"
              //   },
              //   {
              //     "sClass": "text-left"
              //   },
              //   {
              //     "sClass": "text-right"
              //   },
              //   {
              //     "sClass": "text-center"
              //   }
              // ]
              "aoColumns": [
                <?php
                        foreach($inv_list_cols as $row){?>
                          {"sClass":"text-<?php echo $row->align;?>"},
                        <?php } ?>

                  
                {"sClass": "text-center"},
                {"sClass": "text-center"}
              ]
            });

            $('#my_data_table_inv_filter input').unbind();
            $('#my_data_table_inv_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew1.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_inv','INVOICE');

            // PI CODE
            myTblNew6 = $('#my_data_table_pi').dataTable({
             
            });

            $('#my_data_table_pi_filter input').unbind();
            $('#my_data_table_pi_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew6.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_pi','PERFORMAINV');


            // INVOICE CODE
            myTblNew3 = $('#my_data_table_svatinv').dataTable({
          
            });

            $('#my_data_table_svatinv_filter input').unbind();
            $('#my_data_table_svatinv_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew3.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_svatinv','SVATINVOICE');


            // SR CODE
            myTblNew11 = $('#my_data_table_cus222').dataTable({

              "bProcessing": true,
              "bServerSide": true,
              "sAjaxSource": "<?php echo base_url('Customer_center_con/get_customer_list_ajax'); ?>",
              "searchDelay": 450,
              "pageLength": 100,
              // "bPaginate": false,
              "aoColumns": [{
                  "sClass": "text-left show_cus"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
                {
                  "sClass": "hidden"
                },
              ]
            });

            $('#my_data_table_cus222_filter input').unbind();
            $('#my_data_table_cus222_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew11.fnFilter(this.value);
              }
            });

            // SR CODE
            myTblNew8 = $('#my_data_table_est').dataTable({
            
            });

            $('#my_data_table_est_filter input').unbind();
            $('#my_data_table_est_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew8.fnFilter(this.value);
              }
            });
            init_customize_colum('#my_data_table_est','ESTIMATE');

            

            


            myTblNew13 = $('#my_data_table_nonvat').dataTable({
        
            });

            $('#my_data_table_nonvat_filter input').unbind();
            $('#my_data_table_nonvat_filter input').bind('keyup', function(e) {

              if (e.keyCode == 13) {
                myTblNew13.fnFilter(this.value);
              }
            });

            
            // INVOICE CODE

          });
          $(document).ready(function() {
            //below code will hide pagination and other some parts from data table
            //                        $('.dataTables_filterinput[type="search"]').css(
            //                            {'width':'350px !important','display':'inline-block'}
            //
            //                        );
            $('#my_data_table_cus222_length').addClass('hide');
            $('#my_data_table_cus222_info').addClass('hide');
            $('#my_data_table_cus222_paginate').parent().removeClass('col-sm-7');
            $('#my_data_table_cus222_paginate').parent().addClass('col-sm-12');
            //  $('#my_data_table_cus222_paginate').addClass('hide');
            $('#my_data_table_cus222_filter').attr('style', 'margin-left: -122px');
            $('#my_data_table_cus222_filter .form-control').attr('style', 'width:75% !important');
            $('#my_data_table7_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table1_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table11_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table2_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table3_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table4_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table5_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table52_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table53_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table6_filter').attr('style', 'margin-left: 90px');
            $('#my_data_table_jo_filter').css('float','right');
              $('#my_data_table_est_filter').css('float','right');
              $('#my_data_table_inv_filter').css('float','right');
              $('#my_data_table_svatinv_filter').css('float','right');
              $('#my_data_table_cinv_filter').css('float','right');
              $('#my_data_table_sr_filter').css('float','right');
              $('#my_data_table_svsr_filter').css('float','right');
              $('#my_data_table_dn_filter').css('float','right');
              $('#my_data_table_cp_filter').css('float','right');
              $('#my_data_table_pi_filter').css('float','right');
              
              
            //                        $('#form-control input-sm').attr('style','margin-left: -70px');

          });

          function show_detail(id) {

            var cus_code_tbl = document.getElementById('cus_code' + id).innerHTML;
            var cus_name_tbl = document.getElementById('cus_name' + id).value;
            var com_name_tbl = document.getElementById('com_name' + id).innerHTML;
            var cus_add_tbl = document.getElementById('cus_add' + id).innerHTML;
            var con_person_tbl = document.getElementById('con_person' + id).innerHTML;
            var cus_phone_tbl = document.getElementById('cus_phone' + id).innerHTML;
            var cus_fax_tbl = document.getElementById('cus_fax' + id).innerHTML;
            var cus_email_tbl = document.getElementById('cus_email' + id).innerHTML;
            var cus_no_tbl = document.getElementById('cus_id' + id).innerHTML;

            document.getElementById('code').innerHTML = cus_code_tbl;
            document.getElementById('com_name').innerHTML = com_name_tbl;
            document.getElementById('addr').innerHTML = cus_add_tbl;
            document.getElementById('con_person').innerHTML = con_person_tbl;
            document.getElementById('phone').innerHTML = cus_phone_tbl;
            document.getElementById('fax').innerHTML = cus_fax_tbl;
            document.getElementById('email').innerHTML = cus_email_tbl;

            document.getElementById('cus_no').value = cus_no_tbl;
            document.getElementById('cus_name').value = cus_name_tbl;
            //                        showjob(cus_name_tbl);
            // showjb();
            // showEsti();
            // showProIn();
            showIn();
            showCashIn();
            // showSVAT();
            showSalere();
            // showDis();
            showCusPay();

          }

          function goEdit() {
            var cus_id = document.getElementById('cus_no').value;

            cus_id = cus_id.replace(/\s/g, '');
            //                        document.getElementById('edit_cus');
            $('#edit_cus').attr('href', '<?PHP echo base_url(); ?>Customer_list_control/selectUpdate/' + cus_id);
          }

          function show_tab(tab) {

            $('.nav-pills a[href="#' + tab + '"]').tab('show');
            //                        $('#'+tab)._toggleAttr('style');
            if (tab == 'job_order') {

              $('#' + tab).attr('style', '');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'estimate') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'proforma_invoice') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'invoice') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'cash_invoice') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'svat_invoice') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'sales_return') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'sales_return3') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              //$('#sales_return3').attr('style','display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'dispatch_note') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'customerPay') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            } else if (tab == 'non_vat_invoice') {
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            }else if(tab == 'supp_estimate'){
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#timeSheet').attr('style', 'display:none;');
            }else if(tab == 'timeSheet'){
              $('#' + tab).attr('style', '');
              $('#job_order').attr('style', 'display:none;');
              $('#estimate').attr('style', 'display:none;');
              $('#proforma_invoice').attr('style', 'display:none;');
              $('#invoice').attr('style', 'display:none;');
              $('#cash_invoice').attr('style', 'display:none;');
              $('#svat_invoice').attr('style', 'display:none;');
              $('#sales_return').attr('style', 'display:none;');
              $('#dispatch_note').attr('style', 'display:none;');
              $('#sales_return3').attr('style', 'display:none;');
              $('#customerPay').attr('style', 'display:none;');
              $('#non_vat_invoice').attr('style', 'display:none;');
              $('#supp_estimate').attr('style', 'display:none;');
            }
          }
          //get the customer specific details using ajax into clicked table

          function showCusPay() {

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_customerPayment'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';

                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusname + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].amount, 2, ',') + "</td>" +
                      "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/Customer_payment_control/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";



                  }
                  $('#customerPay1_body').empty();
                  $('#customerPay1_body').html(str);
                } else {

                  str = "<tr>No data available in table</tr>";
                  $('#customerPay1_body').empty();
                }
              }
            });
          };

          function showjb() {

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_JobOrder'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/job_order_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";



                  }
                  $('#JBOrder1_body').empty();
                  $('#JBOrder1_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#JBOrder1_body').empty();
                }
              }
            });
          };

          function showIn() {

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_Incoice'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';

                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Invoice_control/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";



                  }
                  $('#Invoice1_body').empty();
                  $('#Invoice1_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#Invoice1_body').empty();
                }
              }
            });
          };

          function showEsti() {

            var cus_id = document.getElementById('cus_no').value;
            cus_id = cus_id.replace(/\s/g, '');

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_Estimate'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {

                  if (data != 'NV') {
                    var json_data = JSON.parse(data);

                    for (var i = 0; i < json_data.length; i++) {
                      str += "<tr>" +
                        "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                        "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                        //                                            "<td>" + json_data[i].cusName + "</td>" +
                        "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                        "<td style='text-align:center;' class='text-blue  text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/Estimate_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                        "</tr>";



                    }
                    $('#Estimate1_body').empty();
                    $('#Estimate1_body').html(str);
                  } else {

                    str = "<tr></tr>";
                    //                                    $('#JBOrder1_body').html(str);
                    $('#Estimate1_body').empty();
                  }
                }
              }
            });
          };

          function showProIn() {

            var cus_id = document.getElementById('cus_no').value;
            cus_id = cus_id.replace(/\s/g, '');

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_ProformaInvoice'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/proforma_invoice_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";



                  }
                  $('#ProformaInvoice1_body').empty();
                  $('#ProformaInvoice1_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#ProformaInvoice1_body').empty();
                }
              }
            });
          };

          function showCashIn() {

            var cus_id = document.getElementById('cus_no').value;
            cus_id = cus_id.replace(/\s/g, '');

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_CashInvoice'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/Cash_invoice_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";



                  }
                  $('#CashInvoice1_body').empty();
                  $('#CashInvoice1_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#CashInvoice1_body').empty();
                }
              }
            });
          };

          function showSVAT() {

            var cus_id = document.getElementById('cus_no').value;
            cus_id = cus_id.replace(/\s/g, '');

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_svatIncoice'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>Svat_invoice/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";



                  }
                  $('#SVATInvoice1_body').empty();
                  $('#SVATInvoice1_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#SVATInvoice1_body').empty();
                }
              }
            });
          };

          function showSalere() {

            var cus_id = document.getElementById('cus_no').value;
            cus_id = cus_id.replace(/\s/g, '');

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_SalesReturn'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center; class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/Sales_return_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";
                  }
                  $('#SalesReturn1_body').empty();
                  $('#SalesReturn1_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#SalesReturn1_body').empty();
                }
              }
            });
          };

          function showSalerev() {

            var cus_id = document.getElementById('cus_no').value;
            cus_id = cus_id.replace(/\s/g, '');

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_SvatReturn'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center; class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/Svat_return_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";
                  }
                  $('#SalesReturn2_body').empty();
                  $('#SalesReturn2_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  $('#SalesReturn2_body').empty();
                }
              }
            });
          };

          function showDis() {

            var cus_id = document.getElementById('cus_no').value;
            cus_id = cus_id.replace(/\s/g, '');

            var cus_name = document.getElementById('cus_name').value;
            //                        cus_name =cus_name.replace(/\s/g, '');

            //                        alert(cus_name);
            $.ajax({
              url: '<?php echo base_url('Customer_center_con/loadAll_DispatchNote'); ?>',
              type: 'POST',
              data: {
                cus_name: cus_name
              },
              success: function(data) {
                //                                alert(data);
                var str = '';
                if (data != 'NV') {
                  var json_data = JSON.parse(data);

                  for (var i = 0; i < json_data.length; i++) {
                    str += "<tr>" +
                      "<td style='text-align:center;'>" + json_data[i].serialNo + "</td>" +
                      "<td style='text-align:center;'>" + json_data[i].date + "</td>" +
                      //                                            "<td>" + json_data[i].cusName + "</td>" +
                      "<td style='text-align: right;'>" + accounting.formatNumber(json_data[i].totalAmount4, 2, ',') + "</td>" +
                      "<td style='text-align:center;' class='text-blue text-right'><a type='button' href='<?PHP echo base_url(); ?>customer_controll/dispatch_note_controll/selectUpdate/" + json_data[i].id + "'><i class='fa fa-hand-o-up '></i></a></td>" +
                      "</tr>";
                  }
                  $('#DispatchNote1_body').empty();
                  $('#DispatchNote1_body').html(str);
                } else {

                  str = "<tr></tr>";
                  //                                    $('#JBOrder1_body').html(str);
                  //                                    alert('hiii');
                  $('#DispatchNote1_body').empty();
                }
              }
            });
          };

          /*===================== starting of js code for snapshot charts=============*/

          $('#snapshot').click(function() {
            $('#cus_panel').attr('style', 'display:none;');
            $('#snapshot_panel').attr('style', '');
            $('#back').attr('style', 'margin-right: 16px !important;margin-top: 2px !important;');
          });

          $('#back').click(function() {
            $('#cus_panel').attr('style', '');
            $('#snapshot_panel').attr('style', 'display:none;');
            $('#back').attr('style', 'display:none;');
          });

          $("#dates").change(function() {
            var from_date = $("#from").val();
            var to_date = $("#to").val();
            var cus_name = $("#customer2").val();

            document.getElementById("newurl").src = "<?PHP echo base_url(); ?>Snapshot_con/iframe_snap_1?from" + encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
          });




          $('#customerName').change(function() {

            //        $("#customer2").val()=$('#customerName').val();
            document.getElementById('customer2').value = $('#customerName').val();

            var from_date = $("#from").val();
            var to_date = $("#to").val();
            var cus_name = $("#customer2").val();
            //        alert(cus_name);

            document.getElementById("newurl").src = "<?PHP echo base_url(); ?>Snapshot_con/iframe_snap_1?from" + encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
            document.getElementById("newurl2").src = "<?PHP echo base_url(); ?>Customer_center_con/iframe_snap_sales?from" + encodeURI(from_date) + "&to=" + encodeURI(to_date) + "&customer2=" + encodeURI(cus_name);
          });

          /*===================== ending of js code for snapshot charts=============*/
        </script>


      </div><!-- /.box-body -->
      <div class="apnel-footer">
        <!--Footer-->
      </div><!-- /.box-footer-->
    </div><!-- /.box -->

  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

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

  function show_error_msg_modal(msg){
      $("#alertErrorModal").modal('show');
      $("#alert_error_modal_msg").html(msg);
  }

</script>