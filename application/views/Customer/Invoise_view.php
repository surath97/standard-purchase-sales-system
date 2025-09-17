<style>
    .details-label{
        min-height:50px;       
        margin-top:5px;
        margin-bottom:5px;
        text-align: center;
        z-index:1;
        
    }        
    
    .details-label-danger{
        margin-top:5px;
        min-height:50px;
        text-align: center;
    }
       
    .amount{
       font-size:20px;  
    }
</style>
<!--energy-->
<!-- Content Wrapper. Contains page content MG-->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            Customer 
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');

                    if (!empty($success_msg)) {
                        ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("success_msg", "");
                    }
                    ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) {
                        ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>
<!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body well">
                <div class="box box-primary col-sm-12">
                    <div class="row">                                              
                         <a href="#"> 
                             <div class="col-sm-2  label-primary details-label">
                                <div class="row zoom"> 
                                 <label class="amount">LKR&nbsp; <?php // $amount= $ammuntPO[0]->total;
//                                                           echo number_format($amount,2,".",",");?> </label> <br>
                                </div>
                                <div class="row"> 
                                 <span> ESTIMATES </span>
                                </div>
                             </div> 
                         </a>

                         <a href="#">
                             <div class="col-sm-2  label-info details-label">
                               <div class="row zoom">  
                                 <label class="amount"> LKR 60,000.00 </label> <br>
                               </div>
                               <div class="row">  
                                 <span> UNBILLED ACTIVITY </span>
                               </div>       
                             </div>
                         </a>

                         <a href="<?php echo base_url('Report/openInvoiceReport'); ?>">
                             <div class="col-sm-2  label-warning details-label">
                               <div class="row zoom">  
                                 <label class="amount"> LKR <?php echo number_format($totalopeninvoice,2); ?> </label> <br>
                               </div>
                               <div class="row">  
                                 <span> OPEN INVOICES </span>
                               </div>       
                             </div>
                         </a>
                         
                         <a href="#">
                             <div class="col-sm-2  label-danger  details-label-danger ">
                               <div class="row">  
                                 <label class="amount zoom"> LKR 80,000.00 </label> <br>
                               </div>
                               <div class="row">  
                                 <span> OVERDUE </span>
                               </div>  
                             </div>
                         </a>
                         
                         <a href="#">
                             <div class="col-sm-4  label-success details-label">
                               <div class="row">  
                                <label class="amount zoom"> LKR 90,000.00 </label> <br>
                               </div>   
                               <div class="row"> 
                                <span>PAID LAST 30 DAYS </span>
                               </div>  
                             </div> 
                         </a>     
                           
                          </div>
                    
                    <div class="panel panel-body well ">
                        <div class="btn-group " role="group">
                            <!--<div class="col-sm-1 pull-right">-->
                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Create New
                                <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('customer_controll/job_order_controll'); ?>">Job Order</a></li>
                          
                                <li><a href="<?php echo base_url('customer_controll/estimate_controll'); ?>">Estimate</a></li>
                                <li><a href="<?php echo base_url('customer_controll/proforma_invoice_controll'); ?>">Proforma Invoice</a></li>
                                <li><a href="<?php echo base_url('Invoice_control/LoadAddInvoicetView'); ?>">Invoice</a></li>
                                <li><a href="<?php echo base_url('customer_controll/Cash_invoice_controll'); ?>">Cash Invoice</a></li>
                                <li><a href="<?php echo base_url('Svat_invoice'); ?>">SVAT Invoice</a></li>
                                <li><a href="<?php echo base_url('customer_controll/sales_return_controll'); ?>">Sales Return</a></li>
                                <li><a href="<?php echo base_url('customer_controll/dispatch_note_controll'); ?>">Dispatch Note</a></li>
                                <li><a href="<?php echo base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'); ?>">Customer Payment</a></li>
                            </ul>
                            <!--</div>-->
                        </div>

                        <!--                        <div class="col-sm-1 pull-right">
                                                    <a href="<?php echo base_url('Invoice_control/LoadAddInvoicetView'); ?>" class="btn btn-success pull-right btn-flat" >Create Invoice</a> 
                                                </div> -->
                        <br>

                        <br>
                        <ul style="background-color:palegoldenrod" class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#JBOrder">Job Order</a></li>
<!--                            <li ><a data-toggle="tab" href="#JBTOrder">Job Ticket</a></li>-->
                            <li><a data-toggle="tab" href="#Estimate">Estimate</a></li>
                            <li><a data-toggle="tab" href="#ProformaInvoice">Proforma Invoice</a></li>
                            <li ><a data-toggle="tab" href="#Invoice">Invoice</a></li>
                            <li ><a data-toggle="tab" href="#CashInvoice">Cash Invoice</a></li>
                            <li><a data-toggle="tab" href="#SVATInvoice">SVAT Invoice</a></li>
                            <li><a data-toggle="tab" href="#SalesReturn">Sales Return</a></li>
                            <li><a data-toggle="tab" href="#DispatchNote">Dispatch Note</a></li>
                            <li><a data-toggle="tab" href="#customerPay">Customer Pay</a></li>

                        </ul>
                        <!--<hr>-->
                        <br>
                        <div class="box-body tab-content">
                            <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                            <div id="customerPay" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table7" name="customerPay" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                             <th style="text-align: center">Date</th>
                                            <th style="text-align: center">Serial No</th>
                                            <th style="text-align: center">Customer Name</th>
                                           
                                            <th style="text-align: center">Amount</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($customerPay)) {
                                            foreach ($customerPay as $list_pay) {
                                                ?>
                                                <tr>
                                                     <td><?php echo $list_pay->date ?></td>
                                                    <td> <?php echo $list_pay->serialNo; ?></td>
                                                    <td><?php echo $list_pay->cusname ?></td>
                                                   
                                                    <td style="text-align: right"><?php echo number_format($list_pay->amount, '2', '.', ',');?></td>
        <!--                                                    <td><?php // echo $list_pr->accountType ?></td>-->
                                                    <!--<td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url(); ?>customer_controll/Customer_payment_control/selectUpdate/<?php echo $list_pay->id;?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <!--<a type="button" href="<?php // echo base_url('Invoice_control/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>-->

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div id="JBOrder" class="col-sm-12 tab-pane fade in active">                            
                                <table id="my_data_table1" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                <!--<table id="my_data_table7" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">-->

                                    <thead style="background-color: white;">
                                        <tr>
                                              <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                          
                                            <th>user Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadJoborder)) {
                                            foreach ($loadJoborder as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                    
                                                    <td><?php echo $list->username; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>

        <!--                                                    <td><?php // echo $list_pr->accountType ?></td>-->
                                                    <!--<td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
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
                            
                           <!--JOB TICKET--> 
                           
<!--                            <div id="JBTOrder" class="col-sm-12 tab-pane fade in ">                         
                                <table id="my_data_table1" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                <!--<table id="my_data_table7" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Total</th>
                                            <th> Type</th>
                                            <th>Description</th>
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadJobticket)) {
                                            foreach ($loadJobticket as $list) {
                                                ?>
                                                <tr>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                    <td><?php echo $list->date; ?></td>
                                                    <td><?php echo $list->jobMethod; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount; echo number_format($amount, '2', '.', ',');  ?></td>

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('customer_controll/Job_ticket_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>   -->
                            <div id="Invoice" class="col-sm-12 tab-pane fade in">                            
                                <table id="my_data_table" name="Invoice" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>user Name</th>
                                            <th>Amount</th>   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadInvoice)) {
                                            foreach ($loadInvoice as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName ?></td>
                                                    
                                                    <td><?php echo $list->username ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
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
                            <div id="Estimate" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table11" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>user Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadEstimate)) {
                                            foreach ($loadEstimate as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                    
                                                    <td><?php echo $list->username; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>

        <!--                                                    <td><?php // echo $list_pr->accountType ?></td>-->
                                                    <!--<td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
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
                            <div id="ProformaInvoice" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table2" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                             <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                           
                                            <th>user Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadProformaInvoice)) {
                                            foreach ($loadProformaInvoice as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                    
                                                    <td><?php echo $list->username; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>

            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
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
                            <div id="CashInvoice" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table3" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>user Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadCashInvoice)) {
                                            foreach ($loadCashInvoice as $list) {
                                                ?>
                                                <tr>
                                                     <td><?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                   
                                                    <td><?php echo $list->username; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>

            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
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
                            <div id="SVATInvoice" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table4" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>user Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadsvatInvoice)) {
                                            foreach ($loadsvatInvoice as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                    
                                                    <td><?php echo $list->username; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>

            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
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
                            <div id="SalesReturn" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table5" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>user Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadSalesReturn)) {
                                            foreach ($loadSalesReturn as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                    
                                                    <td><?php echo $list->username; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>

            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('customer_controll/Sales_return_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End Sales Return  Table-->
                            <div id="DispatchNote" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table6" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>user Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadDispatchNote)) {
                                            foreach ($loadDispatchNote as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    <td><?php echo $list->cusName; ?></td>
                                                    
                                                    <td><?php echo $list->username; ?></td>
                                                    <td style="text-align: right"><?php $amount = (float) $list->totalAmount4; echo number_format($amount, '2', '.', ',');  ?></td>

            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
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
                        </div><!-- End box-body tab-content  -->
                    </div>
                </div>
                <script>
$(document).ready(function(){
    $('#my_data_table7').DataTable();
});
 
                </script>


            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->