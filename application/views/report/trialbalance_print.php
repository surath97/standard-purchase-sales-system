<html>
<head>
    <title>
        Trial Balance Report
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
                    <h2 style="margin-left: 60px;">Trial Balance Report </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;width:100%;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <tr>
                            <th style="text-align: center" >Account Name</th>
                            <th style="text-align: center" >Debit</th>
                            <th style="text-align: center" >Credit</th>
<!--                            <th style="text-align: center" >Action</th>-->
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $debit;
                        $credit;
                        $amount;

                        $mainCredit=0;
                        $mainDebit=0;
                        //                                    $count = count($table_data);

                        $new_array= array();
                        $b=0;

                        $sort[0]="Bank";
                        $sort[1]="Account Receivable";
                        $sort[2]="Other Current Asset";
                        $sort[3]="Fixed Asset";
                        $sort[4]="Account Payable";
                        $sort[5]="Other Current Liability";
                        $sort[6]="Income";
                        $sort[7]="Long Term Liability";
                        $sort[8]="Equity";
                        $sort[9]="Cost of Goods Sold";
                        $sort[10]="Expense";
                        $sort[11]="Other Income";
                        $sort[12]="Other Expense";


                        for($p=0;$p<14;$p++){
                            foreach ($table_data as $row){
                                if($row->accountType!=""){

                                    if($row->accountType==$sort[$p]){
                                        $new_array[$b]->accountName=$row->accountName;
                                        $new_array[$b]->accountSubName=$row->accountSubName;
                                        $new_array[$b]->accountType=$row->accountType;
                                        $new_array[$b]->accounttype=$row->accounttype;
                                        $new_array[$b]->other1=$row->other1;
                                        $row->accountType="";

                                        $b++;
                                    }
                                }
                            }
                        }

                        if (!empty($new_array)) {
                            foreach ($new_array as $t_data) {
//                                                $amount=0;
//                                                $debit = 0;
//                                                $credit=0;

                                $amount = $t_data->other1;
                                if($amount < 0){
                                    $credit = ($amount * -1);
                                    $credit = number_format($credit,'2','.',',');
                                    $debit = '';
                                    $mainCredit += $amount;
                                }
                                else{
                                    $debit = $amount;
                                    $debit = number_format($debit,'2','.',',');
                                    $credit= '';
                                    $mainDebit += $amount;
                                }

                                ?>
                                <tr>
                                    <td ><?php echo $t_data->accountSubName; ?></td>
                                    <td style="text-align: right" ><?php echo $debit; ?></td>
                                    <td style="text-align: right" ><?php echo $credit; ?></td>
<!--                                    <td class="text-blue text-right">-->
<!--                                        <form action="--><?php //echo base_url('Transactionbyacc/submitLedgerReport'); ?><!--" method="post" target="_blank">-->
<!--                                            <input type="hidden" name="view_report" value="view_report" >-->
<!--                                            <input type="hidden" name="dates" value="All" >-->
<!--                                            <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                            <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                            <input type="hidden" name="filter" value="--><?php //echo $t_data->accountSubName; ?><!--" >-->
<!---->
<!--                                            <!--<a type="button" href="--><?php //echo base_url( 'Bill_Controll/selectUpdate'). '/' .$list->SerialNo; ?><!--"><i class="fa fa-hand-o-up "></i></a>-->
<!--                                            <!--<a type="button" href="--><?php //echo base_url('Transactionbyacc/selectView') . '?name=' . $t_data->accountSubName; ?><!--" target="_blank"><i class="fa fa-hand-o-up "></i></a>-->
<!--                                            <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                        </form>-->
<!--                                    </td>-->
                                </tr>

                                <?php


                            } ?>
<!--                            <tr>-->
<!--                                <td style="text-align: center" colspan="4"></td>-->
<!--                            </tr>-->
                            <tr>
                                <td style="text-align: center" ><b>Final Total</b></td>
                                <td style="text-align: right"><b><?php echo number_format($mainDebit,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format(($mainCredit * -1),'2','.',','); ?></b></td>
                                <!--<td style="text-align: right"><b><?php echo number_format(($mainCredit * -1),'2','.',','); ?></b></td>-->
<!--                                <td></td>-->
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


