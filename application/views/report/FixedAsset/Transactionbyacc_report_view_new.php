<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header text-center">
        <div class="col-sm-4">
        </div>
        <div class="panel-title  col-sm-4">

            <h3>
                <i class="fa  fa-list -alt fa-fw "></i>
                Transaction by Account
                <!--<small>it all starts here</small>-->
            </h3>
            <h3>
                <!--<i class="fa  fa-list -alt fa-fw "></i>-->
                As of <?php echo '' . $to; ?>
            </h3>
        </div> 

        <div class=" btn-toolbar col-sm-offset-4 pull-right ">
            <form class="form-horizontal" action="<?php echo base_url('Transactionbyacc/submitLedgerReport_new'); ?>" method="post">

                <input type="hidden" value="<?php echo $to; ?>" name="to">
                <input type="hidden" name="dates" value="All" >
                <input type="hidden" name="from" value="1900-01-01" >
                <input type="hidden" name="filter" value="<?php echo $filter; ?>">

                <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                <!--<button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>-->
            </form>
        </div>

    </section>
    <div style="clear:both;"></div>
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
                <!--***********************Start creating your amazing application!**********************-->
                <div class="box box-primary col-sm-10">
                    <div class="box-header with-border">
                        <!--<h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                    </div><!-- /.box-header -->
                    <!-- form start -->

                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body">
                                <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                    <!--<table style="width: 100%; font-size: 7pt;" class="table table-striped table-condensed- table-bordered">-->
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Date</th>
                                            <th>Number</th>
                                            <th>Description</th>
                                            <!--<th>Account</th>-->
                                            <th style="text-align: right">Debit</th>
                                            <th style="text-align: right">Credit</th>                                        
                                            <th style="text-align: right">Balance</th>                                        
                                            <th style="text-align: right">Action</th>                                        
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
                                        $thisType;
                                        $thisName;
                                        $type;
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

//                                    $total_debit = 0; $total_credit = 0; $final_debit_total = 0; $final_credit_total = 0;
                                        $balance = 0; // calculate the debit and credit
                                        $count = count($table_data);

                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {
                                                $type = $t_data->type;
                                                $date = $t_data->date;
                                                $serialNo = $t_data->serialNo;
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

//                                            $mainDebitAmount += $t_data->Debit;
//                                            $mainCreditAmount += $t_data->credit;


                                                if (($i == 1)) {  // if and only for first row 
                                                    $thisType = $accType;
                                                    $thisName = $accName;
                                                    ?>


                                                    <tr>
                                                        <td ><b><?php echo $accType; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td style="text-align: right"><b><?php echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;' . $accName; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td style="text-align: right"><b><?php echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
                                                        <td></td>
                                                    </tr>
                                                    <?php
                                                    $balance = $accTypeAmnt;  // $t_data->other2;
                                                    $balance += $debit;  // $t_data->Debit;
                                                    $balance -= $credit; // $t_data->credit;

                                                    $nameDebitAmount += $debit;
                                                    $nameCreditAmount += $credit;
                                                    ?>
                                                    <tr>
                                                        <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;' . $type; ?></td>
                                                        <td ><?php echo $date; ?></td>
                                                        <td style="text-align: right" ><?php echo $serialNo; ?></td>
                                                        <td ><?php echo $name; ?></td>
                                                        <!--<td ><?php // echo $t_data->accountName;                                       ?></td>-->
                                                        <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                                        <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                                        <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                                                        <td class="text-blue text-right">     
                                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report">
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value="1900-01-01" >
                                                                <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                                <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                                                <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                                                <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>  
                                                        </td>
                                                    </tr>

                                                    <?php
                                                } else {         // if not first row
                                                    if ($thisType == $accType) {
                                                        if ($thisName == $accName) {

//                                                    $balance = $accTypeAmnt;  
                                                            $balance += $debit;
                                                            $balance -= $credit;

                                                            $nameDebitAmount += $debit;
                                                            $nameCreditAmount += $credit;
                                                            ?>
                                                            <tr>
                                                                <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;' . $type; ?></td>
                                                                <td ><?php echo $date; ?></td>
                                                                <td style="text-align: right" ><?php echo $serialNo; ?></td>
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
                                                                        <!--<input type="hidden" name="id" value="<?php echo $serialNo; ?>" >-->
                                                                        <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                                                        <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                                    </form>  
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        } else { // if new account name
//                                                    $nameDebitAmount = 0;
//                                                    $nameCreditAmount = 0;
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit; 
                                                            ?>
                                                            <tr>
                                                                <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total ' . $thisName; ?></b></td>
                                                                <td ></td>
                                                                <td ></td>
                                                                <td ></td>
                                                                <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                                                <td style="text-align: right"><b><?php echo number_format($nameDebitAmount, '2', '.', ','); ?></b></td>
                                                                <td style="text-align: right"><b><?php echo number_format($nameCreditAmount, '2', '.', ','); ?></b></td>
                                                                <!--<td style="text-align: right"><b><?php // echo number_format(($balance) ,'2','.',',');   ?></b></td>-->
                                                                <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ' '); ?></b></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="7" ></td>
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

                                                            <tr>
                                                                <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;' . $accName; ?></b></td>
                                                                <td ></td>
                                                                <td ></td>
                                                                <td ></td>
                                                                <td ></td>
                                                                <td ></td>
                                                                <td style="text-align: right"><b><?php echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
                                                            </tr>
                                                            <tr>
                                                                <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;' . $type; ?></td>
                                                                <td ><?php echo $date; ?></td>
                                                                <td style="text-align: right" ><?php echo $serialNo; ?></td>
                                                                <td ><?php echo $name; ?></td>
                                                                <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                                                <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                                                <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                                                            </tr>

                                                            <?php
                                                        }
                                                    } else { // if new accountType
                                                        $typeDebitAmount += $nameDebitAmount;
                                                        $typeCreditAmount += $nameCreditAmount;

                                                        $mainDebitAmount += $typeDebitAmount;
                                                        $mainCreditAmount += $typeCreditAmount;
                                                        ?>
                                                        <tr>
                                                            <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total ' . $thisName; ?></b></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                                            <td style="text-align: right"><b><?php echo number_format($nameDebitAmount, '2', '.', ','); ?></b></td>
                                                            <td style="text-align: right"><b><?php echo number_format($nameCreditAmount, '2', '.', ','); ?></b></td>
                                                            <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ','); ?></b></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="7" ></td>
                                                        </tr>
                                                        <tr>
                                                            <td ><b><?php echo 'Total ' . $thisType; ?></b></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td style="text-align: right"><b><?php echo number_format($typeDebitAmount, '2', '.', ','); ?></b></td>
                                                            <td style="text-align: right"><b><?php echo number_format($typeCreditAmount, '2', '.', ','); ?></b></td>
                                                            <td style="text-align: right"><b><?php echo number_format(($typeDebitAmount - $typeCreditAmount), '2', '.', ','); ?></b></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="7" ></td>
                                                        </tr>
                                                        <?php
//                                                    $mainDebitAmount += $typeDebitAmount;
//                                                    $mainCreditAmount += $typeCreditAmount;
//                                                    $typeDebitAmount += $nameDebitAmount;
//                                                    $typeCreditAmount += $nameCreditAmount;
//
                                                        $nameDebitAmount = $nameCreditAmount = 0;
                                                        $typeDebitAmount = $typeCreditAmount = 0;
//                                                    $thisName = $accName;
                                                        // for new type
                                                        $balance = $accTypeAmnt;
                                                        $balance += $debit;
                                                        $balance -= $credit;

//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit; 

                                                        $thisType = $accType;
                                                        $thisName = $accName;
                                                        ?>


                                                        <tr>
                                                            <td ><b><?php echo $accType; ?></b></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td style="text-align: right"><b><?php echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
                                                        </tr>
                                                        <tr>
                                                            <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;' . $accName; ?></b></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td ></td>
                                                            <td style="text-align: right"><b><?php echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
                                                        </tr>
                                                        <?php
                                                        $balance = $accTypeAmnt;  // $t_data->other2;
                                                        $balance += $debit;  // $t_data->Debit;
                                                        $balance -= $credit; // $t_data->credit;

                                                        $nameDebitAmount += $debit;
                                                        $nameCreditAmount += $credit;
                                                        ?>
                                                        <tr>
                                                            <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;' . $type; ?></td>
                                                            <td ><?php echo $date; ?></td>
                                                            <td style="text-align: right" ><?php echo $serialNo; ?></td>
                                                            <td ><?php echo $name; ?></td>
                                                            <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                                            <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                                            <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                                            <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                                                        </tr>
                                                        <?php
//                                                    $balance = $accTypeAmnt;  // $t_data->other2;
//                                                    $balance += $debit;  // $t_data->Debit;
//                                                    $balance -= $credit; // $t_data->credit;
//
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;
                                                    }
                                                }

                                                if ($i == $count) { // if last row
                                                    $typeDebitAmount += $nameDebitAmount;
                                                    $typeCreditAmount += $nameCreditAmount;

                                                    $mainDebitAmount += $typeDebitAmount;
                                                    $mainCreditAmount += $typeCreditAmount;
                                                    ?>
                                                    <tr>
                                                        <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total ' . $thisName; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                                        <td style="text-align: right"><b><?php echo number_format($nameDebitAmount, '2', '.', ','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($nameCreditAmount, '2', '.', ','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ','); ?></b></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="7" ></td>
                                                    </tr>
                                                    <tr>
                                                        <td ><b><?php echo 'Total ' . $thisType; ?></b></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td ></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeDebitAmount, '2', '.', ','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($typeCreditAmount, '2', '.', ','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format(($typeDebitAmount - $typeCreditAmount), '2', '.', ','); ?></b></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="7" ></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4" ><b>Final Total </b></td>
            <!--                                                    <td ></td>
                                                        <td ></td>
                                                        <td ></td>-->
                                                        <td style="text-align: right"><b><?php echo number_format($mainDebitAmount, '2', '.', ','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format($mainCreditAmount, '2', '.', ','); ?></b></td>
                                                        <td style="text-align: right"><b><?php echo number_format(($mainDebitAmount - $mainCreditAmount), '2', '.', ','); ?></b></td>
                                                    </tr>
                                                    <?php
                                                }
                                            } // end of foreach
                                        } // end of not empty
                                        ?>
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
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->