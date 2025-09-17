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

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            Supplier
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
                             <div class="col-sm-3  label-info details-label">
                                <div class="row zoom"> 
                                 <label class="amount">LKR&nbsp; <?php $amount=0;//$amount= $ammuntPO[0]->total;
                                                           echo number_format($amount,2,".",",");?> </label> <br>
                                </div>
                                <div class="row"> 
                                 <span> PURCHASE ORDERS </span>
                                </div>
                             </div> 
                         </a>
                         
                         <a href="#">
                             <div class="col-sm-3  label-warning details-label">
                               <div class="row zoom">  
                                 <label class="amount">LKR 80,000.00 <?php //echo $ammuntPO[0]->total; ?> </label> <br>
                               </div>
                               <div class="row">  
                                 <span> OPEN BILLS </span>
                               </div>       
                             </div>
                         </a>
                         
                         <a href="#">
                             <div class="col-sm-3  label-danger  details-label-danger ">
                               <div class="row">  
                                 <label class="amount zoom"> LKR 80,000.00 </label> <br>
                               </div>
                               <div class="row">  
                                 <span> OVERDUE </span>
                               </div>  
                             </div>
                         </a>
                         
                         <a href="#">
                             <div class="col-sm-3  label-success details-label">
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
                         
                          <div class="btn-group pull-left" role="group"> 
                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Create New
                                <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('Purches_requsisition_Control/LoadAddNewAccountView'); ?>">Purchase Requisition</a></li>
                                <li><a href="<?php echo base_url('Purchase_order_controll/LoadAddNewAccountView'); ?>">Purchase Order</a></li>
                                <li><a href="<?php echo base_url('Grn_returns_control/LoadAddNewAccountView'); ?>">GRN Returns</a></li>
                                <li><a href="<?php echo base_url('Grn_control/LoadAddNewGRNView'); ?>">GRN</a></li> 
                                <li><a href="<?php echo base_url('Issue_note_controll/LoadAddNewAccountView'); ?>">Issue Note</a></li>
                                <li><a href="<?php echo base_url('Bill_Controll/LoadAddBill_View'); ?>">Bill</a></li>
                                <li><a href="<?php echo base_url('Pay_bill_control/loadAddpayBill_view'); ?>">Pay Bill</a></li>
                                
<!--                                <li><a href="<?php // echo base_url('Invoice_control/SVAT_invoice_Add_UI'); ?>">SVAT Invoice</a></li>
                                <li><a href="<?php // echo base_url('customer_controll/sales_return_controll'); ?>">Sales Return</a></li>
                                <li><a href="<?php // echo base_url('customer_controll/dispatch_note_controll'); ?>">Dispatch Note</a></li>-->
                            </ul>
                        </div> 
                        <br><br>
                            <!--<div class="col-sm-1 pull-right">-->
                                                   
                          
                            <!--</div>-->
                       

                        <!--                        <div class="col-sm-1 pull-right">
                                                    <a href="<?php echo base_url('Invoice_control/LoadAddInvoicetView'); ?>" class="btn btn-success pull-right btn-flat" >Create Invoice</a> 
                                                </div> -->
                        
                        <ul style="background-color:palegoldenrod" class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#PurchaseRequisition">Purchase Requisition</a></li>
                            <li ><a data-toggle="tab" href="#PurchaseOrder">Purchase Order</a></li>
                            <li><a data-toggle="tab" href="#GRNReturns">GRN Returns</a></li>
                            <li ><a data-toggle="tab" href="#GRN">GRN</a></li>
                            <li ><a data-toggle="tab" href="#IssueNote">Issue Note</a></li>                            
                            <li ><a data-toggle="tab" href="#Bill">Bill</a></li>
                            <li ><a data-toggle="tab" href="#payBill">Pay Bill</a></li>

                        </ul>
                        <!--<hr>-->
                        <br>
                        <div class="box-body tab-content">
                            <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                            <div id="PurchaseRequisition" class="col-sm-12 tab-pane fade in active">                            
                                <table id="my_data_table" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Vendor Name</th>
                                            
                                            <th>User Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadPr)) {
                                            foreach ($loadPr as $list) {
                                                ?>
                                                <tr>
                                                     <td> <?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    
                                                    <td><?php echo $list->cusName ?></td>
                                                    
                                                    <td><?php echo $list->username ?></td>
                                                     <td style="text-align:right;"> <?php echo number_format($list->totalAmount4,2) ; ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType      ?></td>
                                                    <td><?php // echo $list_pr->Description      ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('Purches_requsisition_Control/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End Purchase Requisition Table-->
                            <div id="GRNReturns" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table1" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Vendor Name</th>
                                            
                                            <th>User Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadGrnReturn)) {
                                            foreach ($loadGrnReturn as $list) {
                                                ?>  
                                                <tr>
                                                    <td> <?php echo $list->date; ?></td>
                                                   <td> <?php echo $list->serialNo; ?></td>
                                                    
                                                    <td><?php echo $list->cusName ?></td>
                                                    
                                                    <td><?php echo $list->username ?></td>
                                                    <td style="text-align:right;"> <?php echo number_format($list->totalAmount4,2) ; ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType      ?></td>
                                                    <td><?php // echo $list_pr->Description      ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('Grn_returns_control/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End GRN Returns Table-->
                            <div id="GRN" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table2" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                             <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Vendor Name</th>
                                            
                                            <th>User Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadGrn)) {
                                            foreach ($loadGrn as $list) {
                                                ?>
                                                <tr>
                                                     <td> <?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    
                                                    <td><?php echo $list->cusName ?></td>
                                                    
                                                    <td><?php echo $list->username ?></td>
                                                     <td style="text-align:right;"> <?php echo number_format($list->totalAmount4,2) ; ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType      ?></td>
                                                    <td><?php // echo $list_pr->Description      ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('Grn_control/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End  Table-->
                            <div id="Bill" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table3" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Vendor Name</th>
                                            
                                            <!--<th> Type</th>-->   
                                            <th>Amount</th>
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadBill)) {
                                            foreach ($loadBill as $list) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list->Date ;?></td>
                                                    <td> <?php echo $list->SerialNo; ?></td>
                                                    <td><?php echo $list->Name_Vendor; ?></td>
                                                    
                                                    <td style="text-align: right"><?php echo number_format($list->Amount, '2', '.', ','); ?></td> 

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('Bill_Controll/selectUpdate'). '/' .$list->SerialNo; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End Bill Table-->
                            <div id="IssueNote" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table4" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Customer Name</th>
                                            
                                            <th>User Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadIssueNote)) {
                                            foreach ($loadIssueNote as $list) {
                                                ?>
                                                <tr>
                                                    <td> <?php echo $list->date; ?></td>
                                                    <td> <?php echo $list->serialNo; ?></td>
                                                    
                                                    <td><?php echo $list->cusName ?></td>
                                                     
                                                    <td><?php echo $list->username ?></td>
                                                     <td style="text-align:right;"> <?php echo number_format($list->totalAmount4,2) ; ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType       ?></td>
                                                    <td><?php // echo $list_pr->Description       ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('Issue_note_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End  Table-->
                            <div id="PurchaseOrder" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table5" name="my_data_table5" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th>Date</th>
                                            <th>Serial No</th>
                                            <th>Vendor Name</th>
                                            
                                            <th>User Name</th>
                                            <th>Total</th>
                                            <!--<th> Type</th>-->   
                                            <!--<th>Description</th>-->
                                            <th>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadPurchaseOrder)) {
                                            foreach ($loadPurchaseOrder as $list) {
                                                ?>
                                                <tr>
                                                     <td> <?php echo $list->date; ?></td>
                                                     <td> <?php echo $list->serialNo; ?></td>
                                                    
                                                    <td><?php echo $list->cusName ?></td>
                                                    
                                                    <td><?php echo $list->username ?></td>
                                                     <td style="text-align:right;"> <?php echo number_format($list->totalAmount4,2) ; ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType      ?></td>
                                                    <td><?php // echo $list_pr->Description      ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                        <a type="button" href="<?php echo base_url('Purchase_order_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End Purchase Order Table-->
                            <div id="payBill" class="col-sm-12 tab-pane fade in ">                            
                                <table id="my_data_table6" name="my_data_table6" class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                             <th style="text-align: left">Date</th> 
                                            <th style="text-align: center">Serial No</th>
                                            <th style="text-align: center">Vendor Name</th>
                                            <!--<th>User Name</th>-->
                                             
                                            <th style="text-align: center">Total</th>
                                            <th style="text-align: center">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadpayBill)) {
                                            foreach ($loadpayBill as $list_pay) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $list_pay->date ?></td>
                                                    <td> <?php echo $list_pay->id; ?></td>
                                                    <td><?php echo $list_pay->vender ?></td>
                                                    
                                                    <td style="text-align: right"><?php echo number_format( $list_pay->total_amt, '2', '.',','); ?></td>
            <!--                                                <td><?php // echo $list_pr->accountType      ?></td>
                                                    <td><?php // echo $list_pr->Description      ?></td>-->

                                                    <td class="text-blue text-right">                                        
                                                         <a type="button" href="<?php echo base_url('Pay_bill_control/selectUpdate') . '/' . $list_pay->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <!--<a type="button" href="<?php // echo base_url('Pay_bill_control/selectUpdate') . '/' . $list_pay->id; ?>"><i class="fa fa-hand-o-up "></i></a>-->
                                                        <!--<a type="button" href="<?php // echo base_url('Purchase_order_controll/selectUpdate') . '/' . $list->id; ?>"><i class="fa fa-hand-o-up "></i></a>-->

                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div><!-- End Purchase Order Table-->
                            
                        </div><!-- End box-body tab-content  -->
                    </div>
                </div>
                <script>
                   
                </script>


            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->