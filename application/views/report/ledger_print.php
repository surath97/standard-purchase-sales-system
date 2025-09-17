<html>
<head>
    <title>
        General Ledger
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
                    <h2 style="margin-left: 60px;">General Ledger </h2>
                </center>
            </div>
        </table>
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
                            <th>Cheque No</th>
                            <th>Description</th>
                            <!--<th>Account</th>-->
                            <th style="text-align: right">Debit</th>
                            <th style="text-align: right">Credit</th>
                            <th style="text-align: right">Balance</th>
<!--                            <th style="text-align: right">Action</th>-->
                        </tr>
                        </thead>
                        <tbody>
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

                        //                                    $total_debit = 0; $total_credit = 0; $final_debit_total = 0; $final_credit_total = 0;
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

//                                            $mainDebitAmount += $t_data->Debit;
//                                            $mainCreditAmount += $t_data->credit;


                                if( ($i == 1) ){  // if and only for first row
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
                                        <td ></td>
                                        <td style="text-align: right"><b><?php echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
<!--                                        <td></td>-->
                                    </tr>
                                    <tr>
                                        <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;'.$accName; ?></b></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <td style="text-align: right"><b><?php echo number_format($accNameAmnt, '2', '.', ','); ?></b></td>
<!--                                        <td></td>-->
                                    </tr>
                                    <?php
                                    $balance = $accNameAmnt;  // $t_data->other2;
                                    $balance += $debit;  // $t_data->Debit;
                                    $balance -= $credit; // $t_data->credit;

                                    $nameDebitAmount += $debit;
                                    $nameCreditAmount += $credit;
                                    ?>
                                    <tr>
                                        <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;' . $type; ?></td>
                                        <td ><?php echo $date; ?></td>
                                        <td style="text-align: right" ><?php echo $serialNo; ?></td>
                                        <td style="text-align: right" ><?php echo $chequeNo; ?></td>
                                        <td ><?php echo $name; ?></td>
                                        <!--<td ><?php // echo $t_data->accountName;                                       ?></td>-->
                                        <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                        <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                        <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
<!--                                        <td class="text-blue text-right">-->
<!--                                            <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                <!--<form action="--><?php //// echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->-->
<!--                                                <input type="hidden" name="view_report" value="view_report">-->
<!--                                                <input type="hidden" name="dates" value="All" >-->
<!--                                                <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                <input type="hidden" name="type" value="--><?php //echo $type; ?><!--" >-->
<!--                                                <input type="hidden" name="id" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                <input type="hidden" name="serialNo" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                <input type="hidden" name="filter" value="--><?php //// echo $t_data->accountSubName;   ?><!--" >-->
<!--                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                            </form>-->
<!--                                        </td>-->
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
                                                <td style="text-align: right" ><?php echo $chequeNo; ?></td>
                                                <td ><?php echo $name; ?></td>
                                                <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                                <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                                <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                                <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
<!--                                                <td class="text-blue text-right">-->
<!--                                                    <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                        <input type="hidden" name="view_report" value="view_report" >-->
<!--                                                        <input type="hidden" name="dates" value="All" >-->
<!--                                                        <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                        <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                        <input type="hidden" name="type" value="--><?php //echo $type; ?><!--" >-->
<!--                                                        <input type="hidden" name="id" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                        <input type="hidden" name="serialNo" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                        <input type="hidden" name="filter" value="--><?php //// echo $t_data->accountSubName;   ?><!--" >-->
<!--                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                    </form>-->
<!--                                                </td>-->
                                            </tr>
                                            <?php
                                        } else { // if new account name
//                                                    $nameDebitAmount = 0;
//                                                    $nameCreditAmount = 0;
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;

                                            ?>
                                            <tr>
                                                <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total '.$thisName; ?></b></td>
                                                <td ></td>
                                                <td ></td>
                                                <td ></td>
                                                <td ></td>
                                                <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                                <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                                <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                                <!--<td style="text-align: right"><b><?php // echo number_format(($balance) ,'2','.',','); ?></b></td>-->
                                                <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',' '); ?></b></td>
<!--                                                <td></td>-->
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
                                                <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;'.$accName; ?></b></td>
                                                <td ></td>
                                                <td ></td>
                                                <td ></td>
                                                <td ></td>
                                                <td ></td>
                                                <td ></td>
                                                <td style="text-align: right"><b><?php echo number_format($accTypeAmnt,'2','.',','); ?></b></td>
<!--                                                <td></td>-->
                                            </tr>
                                            <tr>
                                                <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;'.$type; ?></td>
                                                <td ><?php echo $date; ?></td>
                                                <td style="text-align: right" ><?php echo $serialNo ; ?></td>
                                                <td style="text-align: right" ><?php echo $chequeNo ; ?></td>
                                                <td ><?php echo $name; ?></td>
                                                <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                                <td style="text-align: right"><?php echo number_format($debit,'2','.',','); ?></td>
                                                <td style="text-align: right"><?php echo number_format($credit,'2','.',','); ?></td>
                                                <td style="text-align: right"><?php echo number_format($balance,'2','.',','); ?></td>
<!--                                                <td class="text-blue text-right">-->
<!--                                                    <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                        <input type="hidden" name="view_report" value="view_report" >-->
<!--                                                        <input type="hidden" name="dates" value="All" >-->
<!--                                                        <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                        <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                        <input type="hidden" name="type" value="--><?php //echo $type; ?><!--" >-->
<!--                                                        <input type="hidden" name="id" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                        <input type="hidden" name="serialNo" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                        <input type="hidden" name="filter" value="--><?php //// echo $t_data->accountSubName;   ?><!--" >-->
<!--                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                    </form>-->
<!--                                                </td>-->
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
                                            <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total '.$thisName; ?></b></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                            <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                            <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                            <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',','); ?></b></td>
<!--                                            <td></td>-->
                                        </tr>
                                        <tr>
                                            <td colspan="9" ></td>
                                        </tr>
                                        <tr>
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
                                            <td colspan="8" ></td>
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
                                            <td ></td>
                                            <td style="text-align: right"><b><?php echo number_format($accTypeAmnt,'2','.',','); ?></b></td>
<!--                                            <td></td>-->
                                        </tr>
                                        <tr>
                                            <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;'.$accName; ?></b></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td ></td>
                                            <td style="text-align: right"><b><?php echo number_format($accTypeAmnt,'2','.',','); ?></b></td>
<!--                                            <td></td>-->
                                        </tr>
                                        <?php
                                        $balance = $accTypeAmnt;  // $t_data->other2;
                                        $balance += $debit;  // $t_data->Debit;
                                        $balance -= $credit; // $t_data->credit;

                                        $nameDebitAmount += $debit;
                                        $nameCreditAmount += $credit;
                                        ?>
                                        <tr>
                                            <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;'.$type; ?></td>
                                            <td ><?php echo $date; ?></td>
                                            <td style="text-align: right" ><?php echo $serialNo ; ?></td>
                                            <td style="text-align: right" ><?php echo $chequeNo ; ?></td>
                                            <td ><?php echo $name; ?></td>
                                            <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                            <td style="text-align: right"><?php echo number_format($debit,'2','.',','); ?></td>
                                            <td style="text-align: right"><?php echo number_format($credit,'2','.',','); ?></td>
                                            <td style="text-align: right"><?php echo number_format($balance,'2','.',','); ?></td>
<!--                                            <td class="text-blue text-right">-->
<!--                                                <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                    <input type="hidden" name="view_report" value="view_report" >-->
<!--                                                    <input type="hidden" name="dates" value="All" >-->
<!--                                                    <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                    <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                    <input type="hidden" name="type" value="--><?php //echo $type; ?><!--" >-->
<!--                                                    <input type="hidden" name="id" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                    <input type="hidden" name="serialNo" value="--><?php //echo $serialNo; ?><!--" >-->
<!--                                                    <input type="hidden" name="filter" value="--><?php //// echo $t_data->accountSubName;   ?><!--" >-->
<!--                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                </form>-->
<!--                                            </td>-->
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

                                if($i == $count){ // if last row

                                    $typeDebitAmount += $nameDebitAmount;
                                    $typeCreditAmount += $nameCreditAmount;

                                    $mainDebitAmount += $typeDebitAmount;
                                    $mainCreditAmount += $typeCreditAmount;
                                    ?>
                                    <tr>
                                        <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total '.$thisName; ?></b></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                        <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',','); ?></b></td>
<!--                                        <td></td>-->
                                    </tr>
                                    <tr>
                                        <td colspan="9" ></td>
                                    </tr>
                                    <tr>
                                        <td ><b><?php echo 'Total '.$thisType; ?></b></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <td ></td>
                                        <td style="text-align: right"><b><?php echo number_format($typeDebitAmount,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($typeCreditAmount,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format(($typeDebitAmount - $typeCreditAmount),'2','.',','); ?></b></td>
<!--                                        <td></td>-->
                                    </tr>
                                    <tr>
                                        <td colspan="9" ></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" ><b>Final Total </b></td>
                                        <td style="text-align: right"><b><?php echo number_format($mainDebitAmount,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($mainCreditAmount,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format(($mainDebitAmount - $mainCreditAmount),'2','.',','); ?></b></td>
<!--                                        <td></td>-->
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

        <!--</form>-->
</body>
<script>
    function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
        window.print();
    }
</script>
</html>


