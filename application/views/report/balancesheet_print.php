<html>
<head>
    <title>
        Balance Sheet
    </title>

    <STYLE>
        BODY{
            FONT-FAMILY:Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
        }

        table, th, td,tr {
            border: 1px solid black;
            text-align:left;
            padding:5px;
        }
        .button {
            background-color: #4CAF50; /* Green */
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
        }

        .button2 {background-color: #008CBA;} /* Blue */
        .button3 {background-color: #f44336;} /* Red */
        .button4 {background-color: #e7e7e7; color: black;} /* Gray */
        .button5 {background-color: #555555;} /* Black */
        .button:hover{
            opacity:0.6;
        }
        .button:active{
            position:relative;
            top:-2px;
            left:2px;
        }
    </STYLE>
    <style type="text/css">
        @page {


            size: A4;
        }

        @media (max-width: 6in) {
            @page {
                size: A4;
            }
        }
    </style>


    <script>
        function printdoc(){

            document.getElementById("link").src = "<?php //echo site_url('customer_controll/Cash_invoice_controll/savePrintedData'); ?>";
            var x =window.document.getElementById("print").innerHTML;
            var body =document.body.innerHTML;
            document.body.innerHTML = x;
            window.print();
            document.body.innerHTML = body;
        }


    </script>
</head>

<body>
<input type="submit" id="saveafterprint" style="  background-color: #4CAF50; border: none;
    color:white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;"  value="Print" onClick="printdoc();">
<div id="print" style= "width:1000px;  height:1500px;margin-left:5px">
    <div id="content" class="content" style="max-width:595px;margin:auto;width:120%;">
        <iframe id="link" name="link" style="display:none"></iframe>

        <table>

            <img src="<?php echo base_url(); ?>assets/img/logo/mislogo.jpg" style="margin-bottom: -44px;margin-left: 39px;width: 110px;"
            />
            <h3 style="text-align: center;margin-top: -27px;">Erp Lanka (Pvt) Ltd</h3>
            <h4 style="text-align: center;margin-top: -12px;">22 F, Main Street Battaramulla Colombo</h4>
            <h4 style="text-align: center;margin-top: -12px;">Phone:-+94 715 60 60 60</h4>
            <h4 style="text-align: center;margin-top: -11px;">E-mail:-contact@quickbalanze.com</h4>
            <div class="" id="save_draft">
                <center>
                    <h2 style="margin-left: 60px;">Balance Sheet </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
<!--                    --><?php //print_r($table_data);?>
                    <table style=" font-size: 10pt;width: 100%" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <!--                                        <tr>
                                                                    <th style="text-align: center" >Account Name</th>
                                                                    <th style="text-align: center" >Debit</th>
                                                                    <th style="text-align: center" >Credit</th>
                                                                </tr>-->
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
                        //print_r($net_income_site);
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
                        foreach ($allsite as $site) {

                            foreach ($table_data2 as $row) {

                                if ($row->site == $site->siteName) {

                                    if ($row->accounttype == "Account Payable" || $row->accounttype == "Equity" || $row->accounttype == "Other Current Liability" || $row->accounttype == "Long Term Liability") {
                                        $row->other1 = $row->other1 * (-1);
                                    }
                                }
                            }
                            foreach ($net_income_site as $ni) {
                                if ($ni->site == $site->siteName) {
                                    $net_income2[$site->siteName] == 0;

                                    if ($ni->other2 == '1') {
                                        $net_income2[$site->siteName]+=$ni->other1 * (-1);
                                    } else {
                                        $net_income2[$site->siteName]-=$ni->other1;
                                    }
                                }
                            }

                            foreach ($retaining_earnings_site as $ni) {
                                if ($ni->site == $site->siteName) {
                                    $retaining_earnings2[$site->siteName] == 0;

                                    if ($ni->other2 == '1') {
                                        $retaining_earnings2[$site->siteName]+=$ni->other1 * (-1);
                                    } else {
                                        $retaining_earnings2[$site->siteName]-=$ni->other1;
                                    }
                                }
                            }
                        }

                        if (!empty($table_data)) {
                            foreach ($table_data as $t_data) {
//                                                if ($t_data->accounttype != "Cost of Goods Sold" && $t_data->accounttype != "Expencse" ){
                                $one_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                $subNameLastAmount = $t_data->other1;
                                $type = $t_data->accounttype;
                                $SubNameFirst = $t_data->Sub1;
                                $subNameLast = $t_data->accountName;
                                $subName = $t_data->subName;
                                $i++;
//                                                    echo $count .' - '.$i;
//                                                    exit('sdfsfsdfsfsdfsfdsfsdfsdfsdf');
//                                                    if ($type == "Cost of Goods Sold" || $type == "Expencse" ){
//                                                        continue;
//                                                    }

                                if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability" || $type == "Long Term Liability") {
                                    // to get real Value Its Mines  Making Plus Value
                                    $subNameLastAmount = $subNameLastAmount * -1;
                                }

                                if ($i == 1) {  // Only For the First Row
                                    ?>
                                    <tr>
                                        <td><b><?php echo $type; ?></b></td>
                                        <?php
                                        foreach ($allsite as $site) {
                                            $typeAmount2[$site->siteName] = 0;
                                            echo '<td><b>' . htmlentities($site->siteName) . '</b></td>';
                                        }
                                        ?>
                                        <td></td>
<!--                                        <td style="text-align: center"><b>Action</b></td>-->
                                    </tr>
                                    <?php
                                }// end of first row
                                // for other rows
                                if ($i > 1) {
                                    $previousType = $table_data[($i - 2)]->accounttype;
                                }
                                //                                                echo '$previousType='.($i-1).' '.$previousType;
                                if (($previousType == $type) || ($i == 1)) {
                                    if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                                        ?>
                                        <tr>
                                            <td> <?php echo $one_tab . $subNameLast; ?></td>


                                            <?php
                                            foreach ($allsite as $site) {
                                                $valOutput = 0;
                                                foreach ($table_data2 as $row) {

                                                    if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                        $valOutput = $row->other1;
                                                    }
                                                }
                                                ?>
                                                <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                <?php
                                            }
                                            ?>
                                            <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
<!--                                            <td class="text-blue text-center">-->
<!--                                                <form action="--><?php //echo base_url('Transactionbyacc/submitLedgerReport'); ?><!--" method="post" target="_blank">-->
<!--                                                    <input type="hidden" name="view_report" value="view_report" >-->
<!--                                                    <input type="hidden" name="dates" value="All" >-->
<!--                                                    <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                    <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                    <!--<input type="hidden" name="filter" value="--><?php //// echo $t_data->accountSubName;   ?><!--" >-->
<!--                                                    <input type="hidden" name="filter" value="--><?php //echo $subName; ?><!--" >-->
<!--                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                </form>-->
<!--                                            </td>-->
                                        </tr>
                                        <?php
                                    } else {   //  if it has a second subname
                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                            ?>
                                            <tr>
                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                <td></td>
                                            </tr>
                                        <?php } ?>
                                        <tr>
                                            <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                            <?php
                                            foreach ($allsite as $site) {
                                                $valOutput = 0;
                                                foreach ($table_data2 as $row) {

                                                    if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                        $valOutput = $row->other1;
                                                    }
                                                }
                                                ?>
                                                <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                <?php
                                            }
                                            ?>
                                            <td style="text-align: right" ><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
<!--                                            <td class="text-blue text-center">-->
<!--                                                <form action="--><?php //echo base_url('Transactionbyacc/submitLedgerReport'); ?><!--" method="post" target="_blank">-->
<!--                                                    <input type="hidden" name="view_report" value="view_report" >-->
<!--                                                    <input type="hidden" name="dates" value="All" >-->
<!--                                                    <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                    <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                    <!--<input type="hidden" name="filter" value="--><?php //// echo $t_data->accountSubName;   ?><!--" >-->
<!--                                                    <input type="hidden" name="filter" value="--><?php //echo $subName; ?><!--" >-->
<!--                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                </form>-->
<!--                                            </td>-->
                                        </tr>
                                        <?php
                                        $subNameFirstAmount += $subNameLastAmount;

                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                            ?>
                                            <tr>
                                                <td><b><?php echo $one_tab . 'Totals ' . $SubNameFirst; ?></b></td>

                                                <?php
                                                foreach ($allsite as $site) {
                                                    $valOutput = 0;
                                                    foreach ($table_data2 as $row) {

                                                        if ($row->site == $site->siteName AND $row->Sub1 == $SubNameFirst) {
                                                            $valOutput+=$row->other1;
                                                            $typeAmount2[$site->siteName]+=$row->other1;
                                                        }
                                                    }
                                                    ?>
                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                    <?php
                                                }
                                                ?>


                                                <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                            </tr>
                                            <?php
                                            $subNameFirstAmount = 0;
                                        }
                                    }
                                    $typeAmount += $subNameLastAmount;
                                } else { // if new type
                                    if (($previousType == "Equity")) {
                                        // $typeAmount += $net_income - $retaining_earnings; // changed on:2016-04-23
                                        $typeAmount += $net_income + $retaining_earnings;


                                        //
                                        ?>


                                        <tr>
                                            <td><?php echo $one_tab . 'Net Income  '; ?></td>

                                            <?php
                                            foreach ($allsite as $site) {
                                                $valOutput = $net_income2[$site->siteName];
                                                $typeAmount2[$site->siteName]+=$net_income2[$site->siteName];
                                                ?>
                                                <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                <?php
                                            }
                                            ?>


                                            <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>


                                        </tr>
                                        <tr>
                                            <td><?php echo $one_tab . 'Retaining Earnings '; ?></td>
                                            <?php
                                            foreach ($allsite as $site) {
                                                $valOutput = $retaining_earnings2[$site->siteName];
                                                $typeAmount2[$site->siteName]+=$retaining_earnings2[$site->siteName];
                                                ?>
                                                <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                <?php
                                            }
                                            ?>


                                            <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>


                                    <tr>
                                        <td><b><?php echo 'Total ' . $previousType; ?></b></td>

                                        <?php
                                        foreach ($allsite as $site) {
                                            $valOutput = 0;
                                            foreach ($table_data2 as $row) {

                                                if ($row->site == $site->siteName AND $row->accounttype == $previousType) {
                                                    $valOutput+=$row->other1;
                                                }
                                            }
                                            ?>
                                            <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                            <?php
                                            if ($previousType == 'Fixed Asset') {
                                                $total_fixed_asset2[$site->siteName] = $valOutput;
                                            }
                                            if ($previousType == 'Other Current Asset') {
                                                $total_other_current_assets2[$site->siteName] = $valOutput;
                                            }
                                            if ($previousType == 'Other Asset') {
                                                $total_other_assets2[$site->siteName] = $valOutput;
                                            }
                                            if ($previousType == 'Account Receivable') {
                                                $total_accounts_receviable2[$site->siteName] = $valOutput;
                                            }
                                            if ($previousType == 'Bank') {
                                                $total_bank2[$site->siteName] = $valOutput;
                                            }
                                            if ($previousType == 'Equity') {
                                                $total_equity2[$site->siteName] = $valOutput;
//                                                            $total_equity = $typeAmount + $net_income + $retaining_earnings; // chnged on: 2016-04-23
                                            }
                                            if ($previousType == 'Account Payable') {
                                                $total_accounts_payable2[$site->siteName] = $valOutput;
                                            }
                                            if ($previousType == 'Other Current Liability') {
                                                $total_other_current_liabality2[$site->siteName] = $valOutput;
                                            }
                                            if ($previousType == 'Long Term Liability') {
                                                $total_long_term_liabality2[$site->siteName] = $valOutput;
                                            }
                                            $typeAmount2[$site->siteName] = 0;
                                        }
                                        ?>

                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                    </tr>
                                    <?php
                                    if ($previousType == 'Fixed Asset') {
                                        $total_fixed_asset = $typeAmount;
                                    }
                                    if ($previousType == 'Other Current Asset') {
                                        $total_other_current_assets = $typeAmount;
                                    }

                                    if ($previousType == 'Other Asset') {
                                        $total_other_assets = $typeAmount;
                                    }
                                    if ($previousType == 'Account Receivable') {
                                        $total_accounts_receviable = $typeAmount;
                                    }
                                    if ($previousType == 'Bank') {
                                        $total_bank = $typeAmount;
                                    }
                                    if ($previousType == 'Equity') {
                                        $total_equity = $typeAmount; // chnged on: 2016-04-23
//                                                            $total_equity = $typeAmount + $net_income + $retaining_earnings; // chnged on: 2016-04-23
                                    }
                                    if ($previousType == 'Account Payable') {
                                        $total_accounts_payable = $typeAmount;
                                    }
                                    if ($previousType == 'Other Current Liability') {
                                        $total_other_current_liabality = $typeAmount;
                                    }
                                    if ($previousType == 'Long Term Liability') {
                                        $total_long_term_liabality = $typeAmount;
                                    }

                                    $typeAmount = 0;

                                    if (
                                        ($previousType == "Fixed Asset" && $type == "Equity") || ($previousType == "Fixed Asset" && $type == "Account Payable") || ($previousType == "Fixed Asset" && $type == "Other Current Liability") || ($previousType == "Fixed Asset" && $type == "Long Term Liability") || ($previousType == "Other Current Asset" && $type == "Equity") || ($previousType == "Other Current Asset" && $type == "Account Payable") || ($previousType == "Other Current Asset" && $type == "Other Current Liability") || ($previousType == "Other Current Asset" && $type == "Long Term Liability") || ($previousType == "Account Receivable" && $type == "Equity") || ($previousType == "Account Receivable" && $type == "Account Payable") || ($previousType == "Account Receivable" && $type == "Other Current Liability") || ($previousType == "Account Receivable" && $type == "Long Term Liability") || ($previousType == "Bank" && $type == "Equity") || ($previousType == "Bank" && $type == "Account Payable") || ($previousType == "Bank" && $type == "Other Current Liability") || ($previousType == "Bank" && $type == "Long Term Liability") || ($count == $i && $type == "Fixed Asset") || ($count == $i && $type == "Other Current Asset") || ($count == $i && $type == "Account Receivable") || ($count == $i && $type == "Bank")
//                                                                || ($count == $i )
//                                                                || ($previousType == "Bank" && $type == "Long Term Liability")
//                                                                || ($previousType == "Other Current Asset" && $type == "Account Payable")
//                                                                || ($previousType == "Account Receivable" && $type == "Account Payable")
//                                                                || ($previousType == "Bank" && $type == "Account Payable")
//                                                                || ($previousType == "Other Current Asset" && $type == "Other Current Liability")
//                                                                || ($previousType == "Account Receivable" && $type == "Other Current Liabilitye")
//                                                                || ($previousType == "Bank" && $type == "Other Current Liability")
                                    ) {
//                                                            exit('sdfsf');
                                        ?>

<!--                                        <tr>-->
<!--                                            <td colspan="2"></td>-->
<!--                                        </tr>-->
                                        <tr>
                                            <?php $total_assets = $total_other_current_assets + $total_other_assets + $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                            <td><b><?php echo 'Total Assests '; ?></b></td>

                                            <?php
                                            foreach ($allsite as $site) {
                                                $valOutput = 0;

                                                $valOutput = $total_other_current_assets2[$site->siteName] + $total_other_assets2[$site->siteName] + $total_accounts_receviable2[$site->siteName] + $total_bank2[$site->siteName] + $total_fixed_asset2[$site->siteName];
                                                ?>
                                                <td style="text-align: right"><b><u><?php echo number_format($valOutput, '2', '.', ','); ?></u></b></td>
                                                <?php
                                            }
                                            ?>

                                            <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                        </tr>
<!--                                        <tr>-->
<!--                                            <td colspan="2"></td>-->
<!--                                        </tr>-->
                                        <?php
                                        //if not equity add it as a first name
                                        if (($is_equity_exists !== "true")) {
                                            $typeAmount = 0;
                                            $typeAmount += $net_income + $retaining_earnings;
                                            $total_equity = $typeAmount;
                                            //
                                            ?>
                                            <tr>
                                                <td><b> Equity  </b></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo $one_tab . 'Net Income '; ?></td>

                                                <?php
                                                foreach ($allsite as $site) {
                                                    $typeAmount2[$site->siteName] = 0;

                                                    $valOutput = $net_income2[$site->siteName];
                                                    $typeAmount2[$site->siteName]+=$net_income2[$site->siteName];
                                                    ?>
                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                    <?php
                                                }
                                                ?>

                                                <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php echo $one_tab . 'Retaining Earnings '; ?></td>

                                                <?php
                                                foreach ($allsite as $site) {


                                                    $valOutput = $retaining_earnings2[$site->siteName];
                                                    $typeAmount2[$site->siteName]+=$retaining_earnings2[$site->siteName];
                                                    ?>
                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                    <?php
                                                }
                                                ?>
                                                <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                            </tr>
                                            <tr>
                                                <td><b><?php echo 'Total Equity'; ?></b></td>

                                                <?php
                                                foreach ($allsite as $site) {


                                                    $valOutput = $typeAmount2[$site->siteName];
                                                    ?>
                                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                                    <?php
                                                }
                                                ?>

                                                <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                            </tr>
                                            <?php
                                            $typeAmount = 0;
                                        }
                                    }
                                    ?>
<!--                                    <tr>-->
<!--                                        <td colspan="2"></td>-->
<!--                                    </tr>-->
                                    <tr>
                                        <td><b><?php echo $type; ?></b></td>
                                        <td></td>
                                    </tr>
                                    <?php
                                    if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                                        ?>
                                        <tr>
                                            <!--<td> <?php // echo '$pT='.($i-2).' '.$previousType.' $T= '.$type. $one_tab.$subNameLast;              ?></td>-->
                                            <td> <?php echo $one_tab . $subNameLast; ?></td>

                                            <?php
                                            foreach ($allsite as $site) {
                                                $valOutput = 0;
                                                foreach ($table_data2 as $row) {

                                                    if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                        //	print_r($row);
                                                        $valOutput+=$row->other1;
                                                    }
                                                }
                                                ?>
                                                <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                <?php
                                            }
                                            ?>

                                            <td style="text-align: right"><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
<!--                                            <td class="text-blue text-center">-->
<!--                                                <form action="--><?php //echo base_url('Transactionbyacc/submitLedgerReport'); ?><!--" method="post" target="_blank">-->
<!--                                                    <input type="hidden" name="view_report" value="view_report" >-->
<!--                                                    <input type="hidden" name="dates" value="All" >-->
<!--                                                    <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                    <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                    <input type="hidden" name="filter" value="--><?php //echo $subName; ?><!--" >-->
<!--                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                </form>-->
<!--                                            </td>-->
                                        </tr>
                                        <?php
                                    } else {   //  if it has a second subname
                                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                            ?>
                                            <tr>
                                                <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                <td></td>
                                            </tr>
                                        <?php } ?>
                                        <tr>
                                            <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
                                            <?php
                                            foreach ($allsite as $site) {
                                                $valOutput = 0;
                                                foreach ($table_data2 as $row) {

                                                    if ($row->site == $site->siteName AND $row->accountName == $subNameLast) {
                                                        $valOutput = $row->other1;
                                                        $typeAmount2[$site->siteName]+=$row->other1;
                                                    }
                                                }
                                                ?>
                                                <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                                <?php
                                            }
                                            ?>
                                            <td style="text-align: right" ><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
<!--                                            <td class="text-blue text-center">-->
<!--                                                <form action="--><?php //echo base_url('Transactionbyacc/submitLedgerReport'); ?><!--" method="post" target="_blank">-->
<!--                                                    <input type="hidden" name="view_report" value="view_report" >-->
<!--                                                    <input type="hidden" name="dates" value="All" >-->
<!--                                                    <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                    <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                    <input type="hidden" name="filter" value="--><?php //echo $subName; ?><!--" >-->
<!--                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                </form>-->
<!--                                            </td>-->
                                        </tr>
                                        <?php
                                        $subNameFirstAmount += $subNameLastAmount;

                                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                            ?>
                                            <tr>
                                                <td><b><?php echo $one_tab . 'Totals ' . $SubNameFirst; ?></b></td>
                                                <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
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




                            if ($type == 'Other Current Asset') {
                                $total_other_current_assets = $typeAmount;
                            }

                            if ($previousType == 'Other Asset') {
                                $total_other_assets = $typeAmount;
                            }
                            if ($type == 'Account Receivable') {
                                $total_accounts_receviable = $typeAmount;
                            }
                            if ($type == 'Bank') {
                                $total_bank = $typeAmount;
                            }
                            if ($type == 'Equity') {
                                // $total_equity = $typeAmount; // changed 2016-04-23
                                $total_equity = $typeAmount + $net_income + $retaining_earnings;
//                                                $total_equity = $typeAmount + $net_income + $retaining_earnings;
                            }
                            if ($type == 'Account Payable') {
                                $total_accounts_payable = $typeAmount;
                            }
                            if ($type == 'Other Current Liability') {
                                $total_other_current_liabality = $typeAmount;
                            }
                            if ($type == 'Long Term Liability') {
                                $total_long_term_liabality = $typeAmount;
                            }




//                                        $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
//                                        echo '<tr><td colspan="2">'.$total_equity.'<br>'.$total_accounts_payable.'<br>'.$total_other_current_liabality.'</td>  </tr>';
                            ?>


                            <tr>
                                <td><b><?php echo 'Total ' . $type; ?></b></td>

                                <?php
                                //print_r($typeAmount2) ;
                                foreach ($allsite as $site) {
                                    $valOutput = 0;
                                    foreach ($table_data2 as $row) {

                                        if ($row->site == $site->siteName AND $row->accounttype == $type) {
                                            $valOutput+=$row->other1;
                                            $typeAmount2[$site->siteName] = 0;
                                            $typeAmount2[$site->siteName]+=$row->other1;
                                        }
                                    }
                                    ?>
                                    <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                    <?php
                                }
                                ?>

                                <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                            </tr>
<!--                            <tr>-->
<!--                                <td style="text-align: center" colspan="2"></td>-->
<!--                            </tr>-->

                            <?php
                            // if nor previous types beofre equity and this is final round
                            if (
                                ($count == $i && $type == "Fixed Asset") || ($count == $i && $type == "Other Current Asset") || ($count == $i && $type == "Account Receivable") || ($count == $i && $type == "Bank")
                            ) {
                                ?>

<!--                                <tr>-->
<!--                                    <td colspan="2"></td>-->
<!--                                </tr>-->
                                <tr>

                                    <?php
                                    foreach ($allsite as $site) {

                                        $valOutput = 0;
                                        foreach ($table_data2 as $row) {
                                            $typeAmount2[$site->siteName] = 0;
                                            $valOutput = 0;
                                            if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Asset') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_other_current_assets2[$site->siteName] = $valOutput;
                                            }

                                            if ($row->site == $site->siteName AND $row->accounttype == 'Other Asset') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_other_assets2[$site->siteName] = $valOutput;
                                            }

                                            if ($row->site == $site->siteName AND $row->accounttype == 'Account Receivable') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_accounts_receviable2[$site->siteName] = $valOutput;
                                            }
                                            if ($row->site == $site->siteName AND $row->accounttype == 'Bank') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_bank2[$site->siteName] = $valOutput;
                                            }
                                            if (($is_equity_exists !== "true")) {

                                                $typeAmount2[$site->siteName]+=$net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                                $total_equity2[$site->siteName] = $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                            }
                                            if ($row->site == $site->siteName AND $row->accounttype == 'Equity') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_equity2[$site->siteName] = $valOutput + $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                            }
                                            if ($row->site == $site->siteName AND $row->accounttype == 'Account Payable') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_accounts_payable2[$site->siteName] = $valOutput;
                                            }
                                            if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Liability') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_other_current_liabality2[$site->siteName] = $valOutput;
                                            }

                                            if ($row->site == $site->siteName AND $row->accounttype == 'Long Term Liability') {
                                                $valOutput+=$row->other1;
                                                $typeAmount2[$site->siteName]+=$row->other1;
                                                $total_long_term_liabality2[$site->siteName] = $valOutput;
                                            }
                                        }
                                    }
                                    ?>

                                    <?php $total_assets = $total_other_current_assets + $total_accounts_receviable + $total_bank + $total_fixed_asset; ?>
                                    <td><b><?php echo 'Total Assests '; ?></b></td>

                                    <?php
                                    //print_r($typeAmount2) ;
                                    foreach ($allsite as $site) {
                                        $valOutput = 0;

                                        $valOutput = $total_other_current_assets2[$site->siteName] + $total_accounts_receviable2[$site->siteName] + $total_bank2[$site->siteName] + $total_fixed_asset2[$site->siteName];
                                        ?>
                                        <td style="text-align: right"><b><u><?php echo number_format($valOutput, '2', '.', ','); ?></u></b></td>
                                        <?php
                                    }
                                    ?>

                                    <td style="text-align: right" ><b><u><?php echo number_format(($total_assets), '2', '.', ','); ?></u></b></td>
                                </tr>
<!--                                <tr>-->
<!--                                    <td colspan="2"></td>-->
<!--                                </tr>-->
                                <?php
                                //if not equity add it as a first name   equity123
                                if (($is_equity_exists !== "true")) {
                                    $typeAmount = 0;
                                    $typeAmount += $net_income + $retaining_earnings;
                                    $total_equity = $typeAmount;
                                    //
                                    ?>
                                    <tr>
                                        <td><b> Equity  </b></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td><?php echo $one_tab . 'Net Income '; ?></td>
                                        <?php
                                        foreach ($allsite as $site) {
                                            $typeAmount3[$site->siteName] = 0;
                                            $valOutput = $net_income2[$site->siteName];
                                            $typeAmount3[$site->siteName]+=$net_income2[$site->siteName];
                                            ?>
                                            <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                            <?php
                                        }
                                        ?>
                                        <td style="text-align: right" ><?php echo number_format(($net_income), '2', '.', ','); ?></td>
                                    </tr>
                                    <tr>
                                        <td><?php echo $one_tab . 'Retaining Earnings '; ?></td>

                                        <?php
                                        foreach ($allsite as $site) {

                                            $valOutput = $retaining_earnings2[$site->siteName];
                                            $typeAmount3[$site->siteName]+=$retaining_earnings2[$site->siteName];
                                            ?>
                                            <td style="text-align: right"><?php echo number_format($valOutput, '2', '.', ','); ?></td>
                                            <?php
                                        }
                                        ?>

                                        <td style="text-align: right" ><?php echo number_format(($retaining_earnings), '2', '.', ','); ?></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo 'Total Equity'; ?></b></td>

                                        <?php
                                        foreach ($allsite as $site) {

                                            $valOutput = $typeAmount3[$site->siteName];
                                            ?>
                                            <td style="text-align: right"><b><?php echo number_format($valOutput, '2', '.', ','); ?></b></td>
                                            <?php
                                        }
                                        ?>

                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                    </tr>
                                    <?php
//                                                               $typeAmount = 0;
                                }
                            }// end of new if
                            $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality + $total_long_term_liabality;
//                                        echo '<tr><td colspan="2">'.$total_equity.'<br>'.$total_accounts_payable.'<br>'.$total_other_current_liabality.'</td>  </tr>';
                            ?>

                            <?php
                            foreach ($allsite as $site) {

                                $valOutput = 0;
                                foreach ($table_data2 as $row) {
                                    $typeAmount2[$site->siteName] = 0;
                                    $valOutput = 0;
                                    if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Asset') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_other_current_assets2[$site->siteName] = $valOutput;
                                    }

                                    if ($row->site == $site->siteName AND $row->accounttype == 'Other Asset') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_other_assets2[$site->siteName] = $valOutput;
                                    }

                                    if ($row->site == $site->siteName AND $row->accounttype == 'Account Receivable') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_accounts_receviable2[$site->siteName] = $valOutput;
                                    }
                                    if ($row->site == $site->siteName AND $row->accounttype == 'Bank') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_bank2[$site->siteName] = $valOutput;
                                    }
                                    if (($is_equity_exists !== "true")) {

                                        $typeAmount2[$site->siteName]+=$net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                        $total_equity2[$site->siteName] = $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                    }
                                    if ($row->site == $site->siteName AND $row->accounttype == 'Equity') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_equity2[$site->siteName] = $valOutput + $net_income2[$site->siteName] + $retaining_earnings2[$site->siteName];
                                    }
                                    if ($row->site == $site->siteName AND $row->accounttype == 'Account Payable') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_accounts_payable2[$site->siteName] = $valOutput;
                                    }
                                    if ($row->site == $site->siteName AND $row->accounttype == 'Other Current Liability') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_other_current_liabality2[$site->siteName] = $valOutput;
                                    }

                                    if ($row->site == $site->siteName AND $row->accounttype == 'Long Term Liability') {
                                        $valOutput+=$row->other1;
                                        $typeAmount2[$site->siteName]+=$row->other1;
                                        $total_long_term_liabality2[$site->siteName] = $valOutput;
                                    }
                                }
                            }
                            ?>

                            <tr>
                                <td styles="text-align: center"><b>Total Equity and Liability</b></td>

                                <?php
                                foreach ($allsite as $site) {
                                    $valOutput = 0;
                                    $valOutput = $total_equity2[$site->siteName] + $total_accounts_payable2[$site->siteName] + $total_other_current_liabality2[$site->siteName] + $total_long_term_liabality2[$site->siteName];
                                    ?>
                                    <td style="text-align: right"><b><u><?php echo number_format($valOutput, '2', '.', ','); ?></u></b></td>
                                    <?php
                                }
                                ?>


                                <td style="text-align: right" ><b><u><?php echo number_format($total_equivity_and_liability, '2', '.', ','); ?></u></b></td>
                            </tr>
                        <?php }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!--</form>-->
</body>
<script>
    function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
        window.print();
    }
</script>
</html>


