<?php
    /*********************************
    *
    *
    * Developed by : MHP ( 2021/12/03 )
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
                Cash Book Report
            </h1>
        </div>
        <div class="col-md-6 pull-right no-padding" style="text-align: right">

            <?php //if($this->viewper[0]->maintenancereport==1){?>
                <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View</label>
            <?php //}?>

            <?php //if($this->exportper[0]->maintenancereport==1){?>
                <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="9"
                    data-table-export-name="Cash Book Report From - <?php echo $from ?> To - <?php echo $to ?>"
                    data-table-export-heading="Cash Book Report<br>From - <?php echo $from ?> To - <?php echo $to ?>
                    <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
                    value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Excel
                </button>
            <?php //}?>
            
            <?php //if($this->exportper[0]->maintenancereport==1){?>
                <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="9"
                    data-table-export-name="Cash Book Report From - <?php echo $from ?> To - <?php echo $to ?>"
                    data-table-export-heading="Cash Book Report<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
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
                        <form class="form-horizontal" action="<?php echo base_url('Report_5/Cash_book_report'); ?>" method="post">
                            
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
                                
                                <!-- Cash Book Account -->
                                <div class="col-sm-1 p-0 pr-3" style="width:20%">
                                    <div class="form-group">
                                        <label for="account" class="col-sm-12"> Cash Book Account</label>
                                        <div class="col-sm-12 ">
                                            <select name="account"  id="account" value="<?php //echo $selected_asset; ?>" class="form-control required select2 w-100">
                                                <option value="">All</option>
                                                <?php foreach($accounts_list as $row){?>
                                                    <option value="<?php echo $row->subName2;?>"  <?php if($account == $row->subName2 )echo 'selected'; ?>><?php echo $row->subName2;?></option>
                                                <?php } ?>
                                            </select>
                                            <?php echo form_error('account'); ?>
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
                                    <th style="text-align:center;width:150px;">Type</th>
                                    <th style="text-align:center;width:80px;">Date</th>
                                    <th style="text-align:center;width:100px;">No</th>
                                    <th style="text-align:center;width:120px;">Cheque No</th>
                                    <th style="text-align:center;width:200px;">Description</th>
                                    <th style="text-align:center;width:120px;">Debit</th>
                                    <th style="text-align:center;width:120px;">Credit</th>
                                    <th style="text-align:center;width:150px;">Balance</th>
                                    <th style="text-align:center;width:55px;" class="remove"><i class="fa fa-hand-o-up remove"></i></th>
                                </tr>
                            </thead>
                            
                            <tbody >

                                <?php

                                    $i = 0;
                                    $thisType;
                                    $thisName;
                                    $type ;
                                    $date;
                                    $serialNo;
                                    $name;
                                    $accType;
                                    $accName;
                                    $debit;
                                    $credit;
                                    $accTypeAmnt;
                                    $accNameAmnt;

                                    // For name total
                                    $nameDebitAmount = 0;
                                    $nameCreditAmount = 0;

                                    // For Type Total
                                    $typeDebitAmount = 0;
                                    $typeCreditAmount = 0;

                                    //For main total
                                    $mainDebitAmount = 0;
                                    $mainCreditAmount = 0;

                                    $balance = 0 ; // calculate the debit and credit
                                    $count = count($table_data);

                                    if (!empty($table_data)) {

                                        foreach ($table_data as $t_data) {

                                            $type = $t_data->typ;
                                            $date = $t_data->date;
                                            $serialNo = $t_data->serialNo;
                                            $chequeNo = $t_data->chqno;
                                            $name = $t_data->desc;
                                            $accType = $t_data->accountType;
                                            $accName = $t_data->accountName;
                                            $debit = $t_data->Debit;
                                            $credit = $t_data->credit;

                                            $i++;

                                            $accTypeAmnt = $t_data->other2;
                                            $accNameAmnt = $t_data->other1;

                                            $words = explode(" ", $t_data->date);
                                            $date = $words[0];

                                            if( ($i == 1) ){  // if and only for first row

                                                $thisType = $accType;
                                                $thisName = $accName;
                                                    
                                ?>


                                                <tr hidden>
                                                    <td ><b><?php echo $accType; ?></b></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td style="text-align: right"><b><?php ///echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
                                                    <td></td>
                                                </tr>

                                                <tr style="">
                                                    <td ><b><?php echo $accName; ?></b></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td style="text-align: right"><b><?php echo number_format($accNameAmnt, '2', '.', ','); ?></b></td>
                                                    <td></td>
                                                </tr>

                                <?php

                                                $accNameAmnt    =   0;
                                                $balance = $accNameAmnt;  // $t_data->other2;
                                                $balance += $debit;  // $t_data->Debit;
                                                $balance -= $credit; // $t_data->credit;

                                                if($accNameAmnt<0){$nameCreditAmount+=($accNameAmnt*-1);}
                                                if($accNameAmnt>0){$nameDebitAmount+=($accNameAmnt);}

                                                $nameDebitAmount += $debit;
                                                $nameCreditAmount += $credit;

                                ?>

                                                <tr style="">
                                                    <td ><?php echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp".$type; ?></td>
                                                    <td style="text-align: center"><?php echo $date; ?></td>
                                                    <td style="text-align: center" ><?php echo $serialNo; ?></td>
                                                    <td style="text-align: center" ><?php echo $chequeNo; ?></td>
                                                    <td ><?php echo $name; ?></td>
                                                    <!--<td ><?php // echo $t_data->accountName;                                       ?></td>-->
                                                    <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                                    <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                                    <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                                                    <td class="text-blue text-right">
                                                    <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                        <!--<form action="<?php // echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">-->
                                                        <input type="hidden" name="view_report" value="view_report">
                                                        <input type="hidden" name="dates" value="All" >
                                                        <input type="hidden" name="from" value="1900-01-01" >
                                                        <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                        <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                                        <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                                        <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                                        <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                    </form>
                                                    </td>
                                                </tr>

                                <?php

                                            } else { // if not first row

                                                if ($thisType == $accType) {

                                                    if ($thisName == $accName) {

                                                        $balance += $debit;
                                                        $balance -= $credit;

                                                        $nameDebitAmount += $debit;
                                                        $nameCreditAmount += $credit;

                                ?>

                                                        <tr style="">
                                                            <td ><?php echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp".$type; ?></td>
                                                            <td style="text-align: center"><?php echo $date; ?></td>
                                                            <td style="text-align: center" ><?php echo $serialNo; ?></td>
                                                            <td style="text-align: center" ><?php echo $chequeNo; ?></td>
                                                            <td ><?php echo $name; ?></td>
                                                            <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                                            <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                                            <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                                            <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                                                            <td class="text-blue text-right">
                                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report" >
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value="1900-01-01" >
                                                                <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                                <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                                                <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                                                <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                                                <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>
                                                            </td>
                                                        </tr>

                                <?php

                                                    } else { // if new account name

                                ?>
                                                        <tr class="pdf-header-2" style="">
                                                            <td ><b><?php echo $thisName; ?></b></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                                            <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                                            <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                                            <!--<td style="text-align: right"><b><?php // echo number_format(($balance) ,'2','.',','); ?></b></td>-->
                                                            <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',' '); ?></b></td>
                                                            <td></td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="8" ></td>
                                                        </tr>

                                <?php

                                                        $typeDebitAmount += $nameDebitAmount;
                                                        $typeCreditAmount += $nameCreditAmount;

                                                        $nameDebitAmount = $nameCreditAmount = 0;
                                                        $thisName = $accName;

                                                        $balance = 0;
                                                        $balance += $debit;
                                                        $balance -= $credit;

                                                        $nameDebitAmount += $debit;
                                                        $nameCreditAmount += $credit;

                                ?>

                                                        <tr style="">
                                                            <td ><b><?php echo $accName; ?></b></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td style="text-align: right"><b><?php  echo number_format($accNameAmnt,'2','.',','); ?></b></td>
                                                            <td></td>
                                                        </tr>

                                <?php

                                                        $accNameAmnt = 0;

                                                        if($accNameAmnt<0){$nameCreditAmount+=($accNameAmnt*-1);}
                                                        if($accNameAmnt>0){$nameDebitAmount+=($accNameAmnt);}

                                ?>

                                                        <tr style="">
                                                            <td ><?php echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp".$type; ?></td>
                                                            <td style="text-align: center"><?php echo $date; ?></td>
                                                            <td style="text-align: center" ><?php echo $serialNo ; ?></td>
                                                            <td style="text-align: center" ><?php echo $chequeNo ; ?></td>
                                                            <td ><?php echo $name; ?></td>
                                                            <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                                            <td style="text-align: right"><?php echo number_format($debit,'2','.',','); ?></td>
                                                            <td style="text-align: right"><?php echo number_format($credit,'2','.',','); ?></td>
                                                            <td style="text-align: right"><?php echo number_format($balance,'2','.',','); ?></td>
                                                            <td class="text-blue text-right">
                                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report" >
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value="1900-01-01" >
                                                                <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                                <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                                                <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                                                <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                                                <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>
                                                            </td>
                                                        </tr>

                                <?php
                                                    }

                                                } else { // if new accountType

                                                    $typeDebitAmount += $nameDebitAmount;
                                                    $typeCreditAmount += $nameCreditAmount;

                                                    $mainDebitAmount += $typeDebitAmount;
                                                    $mainCreditAmount += $typeCreditAmount;

                                ?>

                                                    <tr class="pdf-header-2" style=";">
                                                        <td ><b><?php echo $thisName; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                                        <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',','); ?></b></td>
                                                        <td></td>
                                                    </tr>

                                                    <tr>
                                                        <td colspan="9" ></td>
                                                    </tr>

                                                    <tr class="pdf-header-2" style="">
                                                        <td ><b><?php echo 'Total '.$thisType; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeDebitAmount,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeCreditAmount,'2','.',','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format(($typeDebitAmount - $typeCreditAmount),'2','.',','); ?></b></td>
                                                        <td></td>
                                                    </tr>

                                                    <tr>
                                                        <td colspan="9" ></td>
                                                    </tr>

                                <?php

                                                    // $mainDebitAmount += $typeDebitAmount;
                                                    // $mainCreditAmount += $typeCreditAmount;
                                                    // $typeDebitAmount += $nameDebitAmount;
                                                    // $typeCreditAmount += $nameCreditAmount;

                                                    $nameDebitAmount = $nameCreditAmount = 0;
                                                    $typeDebitAmount = $typeCreditAmount = 0;

                                                    // $thisName = $accName;

                                                    // for new type
                                                    // $nameDebitAmount += $debit;
                                                    // $nameCreditAmount += $credit;

                                                    $thisType = $accType;
                                                    $thisName = $accName;

                                ?>


                                                    <tr style="">
                                                        <td ><b><?php echo $accType; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td style="text-align: right"><b><?php //echo number_format($accTypeAmnt,'2','.',','); ?></b></td>
                                                        <td></td>
                                                    </tr>

                                                    <tr style="">
                                                        <td ><b><?php echo $accName; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td style="text-align: right"><b><?php echo number_format($accNameAmnt,'2','.',','); ?></b></td>
                                                        <td></td>
                                                    </tr>

                                <?php
                                                    $accNameAmnt    =   0;
                                                    $balance = $accNameAmnt;
                                                    $balance += $debit;
                                                    $balance -= $credit;

                                                    if($accNameAmnt<0){$nameCreditAmount+=($accNameAmnt*-1);}
                                                    if($accNameAmnt>0){$nameDebitAmount+=($accNameAmnt);}

                                                    $balance = $accNameAmnt;  // $t_data->other2;
                                                    $balance += $debit;  // $t_data->Debit;
                                                    $balance -= $credit; // $t_data->credit;

                                                    $nameDebitAmount += $debit;
                                                    $nameCreditAmount += $credit;

                                ?>

                                                    <tr style="">
                                                        <td ><?php echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp".$type; ?></td>
                                                        <td style="text-align: center"><?php echo $date; ?></td>
                                                        <td style="text-align: center" ><?php echo $serialNo ; ?></td>
                                                        <td style="text-align: center" ><?php echo $chequeNo ; ?></td>
                                                        <td ><?php echo $name; ?></td>
                                                        <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                                        <td style="text-align: right"><?php echo number_format($debit,'2','.',','); ?></td>
                                                        <td style="text-align: right"><?php echo number_format($credit,'2','.',','); ?></td>
                                                        <td style="text-align: right"><?php echo number_format($balance,'2','.',','); ?></td>
                                                        <td class="text-blue text-right">
                                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                            <input type="hidden" name="view_report" value="view_report" >
                                                            <input type="hidden" name="dates" value="All" >
                                                            <input type="hidden" name="from" value="1900-01-01" >
                                                            <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                            <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                                            <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                                            <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                                            <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                                            <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                <?php

                                                }

                                            }

                                            if($i == $count){ // if last row

                                                $typeDebitAmount += $nameDebitAmount;
                                                $typeCreditAmount += $nameCreditAmount;

                                                $mainDebitAmount += $typeDebitAmount;
                                                $mainCreditAmount += $typeCreditAmount;

                                ?>

                                                <tr class="pdf-header-2" style="">
                                                    <td ><b><?php echo $thisName; ?></b></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                                    <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',','); ?></b></td>
                                                    <td></td>
                                                </tr>

                                                <tr>
                                                    <td colspan="9" ></td>
                                                </tr>

                                                <tr hidden class="pdf-header-2" style="">
                                                    <td ><b><?php echo 'Total '.$thisType; ?></b></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td style="text-align: right"><b><?php echo number_format($typeDebitAmount,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($typeCreditAmount,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format(($typeDebitAmount - $typeCreditAmount),'2','.',','); ?></b></td>
                                                    <td></td>
                                                </tr>

                                                <tr>
                                                    <td colspan="9" ></td>
                                                </tr>

                                                <tr hidden class="pdf-header-1" style="">
                                                    <td colspan="5" ><b>Final Total </b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($mainDebitAmount,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format($mainCreditAmount,'2','.',','); ?></b></td>
                                                    <td style="text-align: right"><b><?php echo number_format(($mainDebitAmount - $mainCreditAmount),'2','.',','); ?></b></td>
                                                    <td></td>
                                                </tr>

                                <?php

                                            }

                                        }

                                    }

                                ?>
                            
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
