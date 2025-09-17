<?php
    /*********************************
    *
    *
    * Developed by : MHP ( 2022/03/23 )
    *
    *
    **********************************/
?>

<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow b{
        margin-top: 4px;
    }
    .select2-container--default .select2-selection--single{
        border: 1px solid rgba(0,0,0,0.2);
        border-radius: 4px;
        height: 34px;
        padding-top: 6px;
        padding-left: 6px;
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
        /* .col-md-2,
        .col-sm-2,
        .col-lg-2 {
            width: 17.5%;
            padding: 0px 3px 0px 0px;
            *width: 17.5%;
        } */
    }
    table td {
        padding: 5px 8px !important;
    }
    .p-0{padding:0 !important}
    .pr-3{padding-right: 3px !important}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header" style="padding-top:10px;">
        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Onhand PD cheque Report
            </h1>
        </div>
        <div class="col-md-6 pull-right no-padding" style="text-align: right">

            <?php //if($this->viewper[0]->maintenancereport==1){?>
                <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View</label>
            <?php //}?>

            <?php //if($this->exportper[0]->maintenancereport==1){?>
                <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="9"
                    data-table-export-name="Onhand PD cheque Report  From - <?php echo $from ?> To - <?php echo $to ?>"
                    data-table-export-heading="Onhand PD cheque Report <br>From - <?php echo $from ?> To - <?php echo $to ?>"
                    value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Excel
                </button>
            <?php //}?>
            
            <?php //if($this->exportper[0]->maintenancereport==1){?>
                <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="9"
                    data-table-export-name="Onhand PD cheque Report  From - <?php echo $from ?> To - <?php echo $to ?>"
                    data-table-export-heading="Onhand PD cheque Report <br>From - <?php echo $from ?> To - <?php echo $to ?>"
                    value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> PDF
                </button>
            <?php //}?>
            
            <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
        </div>
    </section>

    <div class="clearfix"></div>

    <!-- Main content -->
    <section class="content" style="padding-top:10px;">

        <div class="sys-notifications">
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
                if (!empty($error_msg)) { ?>
                    <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                        <i class="fa fa-thumbs-o-down fa-fw"></i>
                    <?php echo $this->session->flashdata('error_msg'); ?>
                    </div>
                    <?php $this->session->set_flashdata("error_msg", "");
                } 
            ?>   
        </div>

        <div class="panel panel-primary">
            <div class="">

                <div class="">
                    <div class="">
                        <form class="form-horizontal" action="<?php echo base_url('Report_5/Onhand_pd_cheque_report'); ?>" method="post">
                            
                            <div class="panel-body" style="padding:10px 15px 0 15px;">

                                <style>

                                </style>

                                <!-- Date -->
                                <div class="col-sm-1 p-0 pr-3 " style="width:14%">
                                    <div class="form-group">
                                        <label for="dates" class="col-sm-12">Dates </label>
                                        <div class="col-sm-12">
                                            <select name="dates" id="erp_date_range_category_select" class="form-control required">
                                                <?php foreach ($this->date_range_types as $value): ?>
                                                    <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'Today': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php echo form_error('dates'); ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- From -->
                                <div class="col-sm-1 p-0 pr-3" style="width:14%">
                                    <div class="form-group">
                                        <label for="from" class="col-sm-12"> From </label>
                                        <div class="col-sm-12">
                                        <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                            <?php echo form_error('from'); ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- To -->
                                <div class="col-sm-1 p-0 pr-3" style="width:14%">
                                    <div class="form-group">
                                        <label for="to" class="col-sm-12"> To</label>
                                        <div class="col-sm-12 ">
                                        <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                            <?php echo form_error('to'); ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Search -->
                                <div class="col-sm-1 hidden" style="width:14%">
                                    <div class="form-group">
                                        <label for="to" class="col-sm-12"> Search</label>
                                        <div class="col-sm-12">
                                            <input type="text" data-table="table_report" data-table-cols="12" class="form-control search-table required w-100" value="" name="searchText" id="searchText" placeholder="">
                                        </div>
                                    </div>
                                </div>

                            </div>                                                            
                            <!-- /.box-body -->


                            <div class="box-footer hide">
                                <div class="col-sm-4 btn-toolbar "></div>
                                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                    <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                    <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                    <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                    <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                </div>
                            </div><!-- /.box-footer -->
                        </form>
                        <!--<hr>-->
                    </div>                        
                </div> 

                <div class="clearfix"></div>

                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">

                    <div class="">
                        
                        <table style=" font-size: 10pt;background-color: #fff;" class=" change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                            
                            <thead>
                                <tr>
                                    <th style="text-align:center;width:150px;">Transaction No</th>
                                    <th style="text-align:center;width:80px;">Date</th>
                                    <th style="text-align:center;width:100px;">PD Date</th>
                                    <th style="text-align:center;width:120px;">Cheque No</th>
                                    <th style="text-align:center;width:200px;">Received From</th>
                                    <th style="text-align:center;width:120px;">Amount</th>
                                    <th style="text-align:center;width:55px;" class="remove"><i class="fa fa-hand-o-up remove"></i></th>
                                </tr>
                            </thead>
                            
                            <tbody >
                                
                                <?php 
                                    if($table_data){

                                        $total = 0;

                                        foreach($table_data as $key=>$row){

                                            $total += $row->amount;
                                            $form_type = $row->type;
                                            $id = $row->id;

                                            $hand_mark_url = "";
                                            
                                            if($form_type=="cusPmt"){
                                                $hand_mark_url = base_url("customer_controll/Customer_payment_control/selectUpdate/".$id);
                                            }else if($form_type=="deposit"){
                                                $hand_mark_url = base_url("Deposits_controll/SelectUpdate/".$id);
                                            }else if($form_type=="Jurnal"){
                                                $hand_mark_url = base_url("journal_controll/selectUpdate/".$id);
                                            }else if($form_type=="CashSales"){
                                                $hand_mark_url = base_url("customer_controll/Cash_invoice_controll/selectUpdate//".$id);
                                            }
                                ?>
                                    <tr>
                                        <td><?php echo $row->serialNo2; ?></td>
                                        <td><?php echo $row->date; ?></td>
                                        <td><?php echo $row->pd_date; ?></td>
                                        <td><?php echo $row->cardno; ?></td>
                                        <td><?php echo $row->cusname; ?></td>
                                        <td class="text-right"><?php echo number_format($row->amount,2); ?></td>
                                        <td class="text-blue text-center remove"><a href="<?php echo $hand_mark_url; ?>" class="btn btn-link fa fa-hand-o-up"></a></td>
                                    </tr>
                                <?php

                                        }

                                    }
                                ?>

                                <tr>
                                    <td colspan="5"><b>Total</b></td>
                                    <td class="text-right"><b><?php echo number_format($total,2); ?></b></td>
                                </tr>
                                
                            
                            </tbody>

                        </table>

                    </div>
                </div>
            </div>        
        </div><!-- /.box -->
                <!--*************************end of creating your amazing application!********************-->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->
