<html>
<head>
    <title>
        Sale by Rep Detail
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
                    <h2 style="margin-left: 60px;"> Sale by Rep Detail </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <tr>
                            <th style="text-align: center" >Rep</th>
                            <th style="text-align: center" >Type</th>
                            <th style="text-align: center" >Date</th>
                            <th style="text-align: center" >Number</th>
                            <!--<th style="text-align: center" >Memo</th>-->
                            <th style="text-align: center" >Class</th>
                            <th style="text-align: center" >Site</th>
                            <th style="text-align: center" >Item</th>
                            <th style="text-align: center" >Qty</th>
                            <th style="text-align: center" >Amount</th>
                            <th style="text-align: center" >Balance</th>
<!--                            <th style="text-align: center" >Action</th>-->
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;

                        $type = '';
                        $total_amount = 0;
                        $total_balance = 0;
                        $total_qty = 0;
                        $final_total_qty = 0;

                        if (!empty($table_data)) {
                            foreach ($table_data as $t_data) {
                                $i++;
                                $type = $t_data->Rep;

                                if ($i == 1){  // Only For the First Row
                                    ?>
                                    <tr>
                                        <td><b><?php echo $type; ?></b></td>
                                        <td colspan="10"></td>
                                    </tr>
                                    <?php
//                                                    continue;
                                }// end of first row


                                // for other rows
                                IF($i>1){
                                    $previousType = $table_data[($i - 2)]->Rep;
                                }
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                                if( ($i == 1)  || ($previousType == $type) ){
                                    $total_balance += $t_data->ItemTotalAmount;
                                    $total_qty += $t_data->Qty;
                                    ?>
                                    <tr>
                                        <td>  </td>
                                        <td> <?php echo $t_data->Type; ?></td>
                                        <td> <?php echo $t_data->Date; ?></td>
                                        <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                        <td> <?php echo $t_data->Class; ?></td>
                                        <td> <?php echo $t_data->Site; ?></td>
                                        <td> <?php echo $t_data->Item; ?></td>
                                        <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                        <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
<!--                                        <td style="text-align: center">-->
<!--                                            <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                <input type="hidden" name="type" value="--><?php //echo $t_data->Type; ?><!--" >-->
<!--                                                <!--<input type="hidden" name="serialNo" value="--><?php //echo $t_data->id2; ?><!--" >-->-->
<!--                                                <input type="hidden" name="serialNo" value="--><?php //echo $t_data->SerialNo; ?><!--" >-->
<!--                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                            </form>-->
<!--                                        </td>-->
                                    </tr>
                                    <?php
                                }
                                else { // if new type

                                    ?>
                                    <tr>
                                        <td><b><?php echo 'Total '. $previousType; ?></b></td>
                                        <td colspan="6"></td>
                                        <td style="text-align: right"><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                    </tr>
                                    <?php
                                    $total_amount += $total_balance;
                                    $total_balance = 0;
                                    $total_balance += $t_data->ItemTotalAmount;

                                    $final_total_qty += $total_qty;
                                    $total_qty = 0;
                                    $total_qty += $t_data->Qty;
                                    ?>
<!--                                    <tr>-->
<!--                                        <td colspan="10"></td>-->
<!--                                    </tr>-->
                                    <tr>
                                        <td><b><?php echo $type; ?></b></td>
                                        <td colspan="8"></td>
                                    </tr>
                                    <?php

                                    ?>
                                    <tr>
                                        <td>  </td>
                                        <td> <?php echo $t_data->Type; ?></td>
                                        <td> <?php echo $t_data->Date; ?></td>
                                        <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                        <td> <?php echo $t_data->Class; ?></td>
                                        <td> <?php echo $t_data->Site; ?></td>
                                        <td> <?php echo $t_data->Item; ?></td>
                                        <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                        <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
<!--                                        <td style="text-align: center">-->
<!--                                            <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                <input type="hidden" name="type" value="--><?php //echo $t_data->Type; ?><!--" >-->
<!--                                                <!--<input type="hidden" name="serialNo" value="--><?php //echo $t_data->id2; ?><!--" >-->-->
<!--                                                <input type="hidden" name="serialNo" value="--><?php //echo $t_data->SerialNo; ?><!--" >-->
<!--                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                            </form>-->
<!--                                        </td>-->
                                    </tr>
                                    <?php
                                    continue;
                                    //                                                    break;
                                }

                                ?>

                                <?php


                            } // end of for loop
                            $total_amount += $total_balance;
                            $final_total_qty += $total_qty;
                            ?>
                            <tr>
                                <td><b><?php echo 'Total '. $type; ?></b></td>
                                <td style="text-align: center" colspan="6"></td>
                                <td style="text-align: right"><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                            </tr>
<!--                            <tr>-->
<!--                                <td style="text-align: center" colspan="10"></td>-->
<!--                            </tr>-->
                            <tr>
                                <td styles="text-align: center"><b>Total </b></td>
                                <td style="text-align: center" colspan="6"></td>
                                <td style="text-align: right" ><b><u><?php echo number_format($final_total_qty,'2','.',','); ?></u></b></td>
                                <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                                <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                            </tr>
                            <?php
                        } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!--</form>-->
</body>
<script>
    function printIt(){<html>
    <head>
    <title>
    Sale by Rep Summary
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
                    <h2 style="margin-left: 60px;">Sale by Rep Summary </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <tr>
                            <th style="text-align: center" >Class</th>
                            <th style="text-align: center" >Type</th>
                            <th style="text-align: center" >Date</th>
                            <th style="text-align: center" >Number</th>
                            <!--<th style="text-align: center" >Memo</th>-->
                            <th style="text-align: center" >Class</th>
                            <th style="text-align: center" >Site</th>
                            <th style="text-align: center" >Item</th>
                            <th style="text-align: center" >Qty</th>
                            <th style="text-align: center" >Amount</th>
                            <th style="text-align: center" >Balance</th>
                            <th style="text-align: center" >Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;

                        $type = '';
                        $total_amount = 0;
                        $total_balance = 0;
                        $total_qty = 0;
                        $final_total_qty = 0;

                        if (!empty($table_data)) {
                            foreach ($table_data as $t_data) {
                                $i++;
                                $type = $t_data->Class;

                                if ($i == 1){  // Only For the First Row
                                    ?>
                                    <tr>
                                        <td><b><?php echo $type; ?></b></td>
                                        <td colspan="11"></td>
                                    </tr>
                                    <?php
//                                                    continue;
                                }// end of first row


                                // for other rows
                                IF($i>1){
                                    $previousType = $table_data[($i - 2)]->Class;
                                }
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
//                                                echo '$previousType='.($i-2).'  -  '.$previousType.'<br>';
                                if( ($i == 1)  || ($previousType == $type) ){
                                    $total_balance += $t_data->ItemTotalAmount;
                                    $total_qty += $t_data->Qty;
                                    ?>
                                    <tr>
                                        <td>  </td>
                                        <td> <?php echo $t_data->Type; ?></td>
                                        <td> <?php echo $t_data->Date; ?></td>
                                        <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                        <td> <?php echo $t_data->Class; ?></td>
                                        <td> <?php echo $t_data->Site; ?></td>
                                        <td> <?php echo $t_data->Item; ?></td>
                                        <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                        <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                        <td style="text-align: center">
                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                <input type="hidden" name="type" value="<?php echo $t_data->Type; ?>" >
                                                <!--<input type="hidden" name="serialNo" value="<?php echo $t_data->id2; ?>" >-->
                                                <input type="hidden" name="serialNo" value="<?php echo $t_data->SerialNo; ?>" >
                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                else { // if new type

                                    ?>
                                    <tr>
                                        <td><b><?php echo 'Total '. $previousType; ?></b></td>
                                        <td colspan="6"></td>
                                        <td style="text-align: right"><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                        <td></td>
                                    </tr>
                                    <?php
                                    $total_amount += $total_balance;
                                    $total_balance = 0;
                                    $total_balance += $t_data->ItemTotalAmount;

                                    $final_total_qty += $total_qty;
                                    $total_qty = 0;
                                    $total_qty += $t_data->Qty;
                                    ?>
                                    <tr>
                                        <td colspan="11"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo $type; ?></b></td>
                                        <td colspan="10"></td>
                                    </tr>
                                    <?php

                                    ?>
                                    <tr>
                                        <td>  </td>
                                        <td> <?php echo $t_data->Type; ?></td>
                                        <td> <?php echo $t_data->Date; ?></td>
                                        <td style="text-align: right" > <?php echo $t_data->SerialNo; ?></td>
                                        <!--<td> <?php // echo $t_data->Memo; ?></td>-->
                                        <td> <?php echo $t_data->Class; ?></td>
                                        <td> <?php echo $t_data->Site; ?></td>
                                        <td> <?php echo $t_data->Item; ?></td>
                                        <td style="text-align: right"> <?php echo $t_data->Qty; ?></td>
                                        <td style="text-align: right"> <?php echo number_format($t_data->ItemTotalAmount,'2','.',','); ?></td>
                                        <td style="text-align: right"><?php echo number_format($total_balance,'2','.',','); ?></td>
                                        <td style="text-align: center">
                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                                <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                <input type="hidden" name="type" value="<?php echo $t_data->Type; ?>" >
                                                <!--<input type="hidden" name="serialNo" value="<?php  echo $t_data->id2; ?>" >-->
                                                <input type="hidden" name="serialNo" value="<?php echo $t_data->SerialNo; ?>" >
                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                    continue;
                                    //                                                    break;
                                }

                                ?>

                                <?php


                            } // end of for loop
                            $total_amount += $total_balance;
                            $final_total_qty += $total_qty;
                            ?>
                            <tr>
                                <td><b><?php echo 'Total '. $type; ?></b></td>
                                <td style="text-align: center" colspan="6"></td>
                                <td style="text-align: right"><b><?php echo number_format($total_qty,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($total_balance,'2','.',','); ?></b></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="text-align: center" colspan="11"></td>
                            </tr>
                            <tr>
                                <td styles="text-align: center"><b>Total </b></td>
                                <td style="text-align: center" colspan="6"></td>
                                <td style="text-align: right" ><b><u><?php echo number_format($final_total_qty,'2','.',','); ?></u></b></td>
                                <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                                <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                                <td></td>
                            </tr>
                            <?php
                        } ?>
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



//            alert(document.getElementById('itemlist').offsetHeight);
        window.print();
    }
</script>
</html>


