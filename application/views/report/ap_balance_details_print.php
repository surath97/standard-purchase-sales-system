<html>
<head>
    <title>
        Vendor Balance Details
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
                    <h2 style="margin-left: 60px;">Vendor Balance Details </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table id="example1" style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <tr>

                            <th style="text-align: center" >Vendor</th>
                            <th style="text-align: center" >Type</th>
                            <th style="text-align: center" >Date</th>
                            <th style="text-align: center" >Number</th>
                            <th style="text-align: center" >Class</th>
                            <th style="text-align: center" >Site</th>
                            <th style="text-align: center" >Amount</th>
                            <th style="text-align: center" >Balance</th>
<!--                            <th style="text-align: center" ></th>-->
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $prev   =   "";
                        $final_total    =   0;
                        $sub_total      =   0;
                        $i              =   0;
                        $openingBal     =   0;
                        $v              =   0;

                        foreach ($table_data as $row) {

                            if ($row->cusName != $prev) {

                                $openingBal = 0;
                                foreach ($opening_bal as $rw) {

                                    if ($rw->cusName == $row->cusName) {
                                        if ($row->debit != 0) {
                                            $openingBal += $row->debit * -1;
                                        } else {
                                            $openingBal += $row->credit;
                                        }

                                        $openingBal =   ($row->total_cr )+($row->total_dbt* -1);
                                    }

                                }
                                $prev   =   $row->cusName;
                                $table_data[$v]->opening_bal   =   $openingBal;
                            }

                            $v++;
                        }
                        $v=0;
                        $prev   =   "";
                        foreach ($opening_bal as $row) {

                            if ($row->cusName != $prev) {

                                $openingBal = 0;
                                $av         =   false;
                                foreach ($table_data as $rw) {

                                    if ($rw->cusName == $row->cusName) {
                                        $av=true;
                                    }

                                }

                                if ($row->debit != 0) {
                                    $openingBal += $row->debit * -1;
                                } else {
                                    $openingBal += $row->credit;
                                }


                                $openingBal =   ($row->total_cr)+($row->total_dbt * -1);
                                $prev   =   $row->cusName;

                                if($av==false AND $openingBal!=0){
                                    $new_val    =   count($table_data)+$v;
                                    $table_data[$new_val]->cusName   =   $row->cusName;
                                    $table_data[$new_val]->opening_bal   =   $openingBal;
                                    $table_data[$new_val]->crdt   =   ($row->credit);
                                    $table_data[$new_val]->dby   =   ($row->debit  * -1);
                                }

                            }

                            $v++;
                        }

                        $prev   =   "";

                        foreach($table_data as $row){
                            $openingBal    =   0;

                            if($row->debit!=0){
                                $base_amount    =   $row->debit* -1;
                            }else{
                                $base_amount    =   $row->credit ;
                            }


                            if($row->cusName!=$prev){

                                $openingBal=0;
                                foreach($opening_bal as $rw){

                                    if($rw->cusName==$row->cusName){

                                        if($rw->debit!=0){
                                            $openingBal    +=   $rw->debit * -1;
                                        }else{
                                            $openingBal    +=   $rw->credit;
                                        }

                                        $openingBal =   ($rw->total_cr)+($rw->total_dbt * -1);
                                    }

                                }

                                if($i!=0){
                                    ?>

                                    <tr>
                                        <td style="text-align: left"  ><b>Total <?php echo $prev;?></b></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: center"></td>
                                        <td style="text-align: right"><b><?php echo number_format($sub_total,2);?></b></td>
                                        <td style="text-align: right"><b><?php echo number_format($sub_total,2);?></b></td>
<!--                                        <td style="text-align: center"></td>-->
                                    </tr>

                                    <?php
                                    $sub_total=0;
                                }
                                ?>
                                <tr>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
<!--                                    <td style="text-align: center" ><b></b></td>-->
                                </tr>
                                <tr>
                                    <td style="text-align: left" ><b><?php echo $row->cusName;?></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
                                    <td style="text-align: center" ><b></b></td>
<!--                                    <td style="text-align: center" ><b></b></td>-->
                                </tr>
                                <?php
                                $prev=$row->cusName;
                                $sub_total          +=$openingBal;
                                $final_total         +=$openingBal;
                                ?>

                                <tr>
                                    <td style="text-align: center" ></td>
                                    <td style="text-align: left" >Opening Balance</td>
                                    <td style="text-align: left" ><?php echo date("Y-m-d", strtotime("-1 days", strtotime($from)));?></td>
                                    <td style="text-align: left" ></td>
                                    <td style="text-align: left" ></td>
                                    <td style="text-align: left" ></td>
                                    <td style="text-align: right" ><?php echo number_format($openingBal,2);?></td>
                                    <td style="text-align: right" ><?php echo number_format($openingBal,2);?></td>
<!--                                    <td style="text-align: center" >-->
<!--                                    </td>-->
                                </tr>

                                <?php
                            }

                            $sub_total          +=$base_amount;
                            $final_total         +=$base_amount;
                            if(!empty($row->type)) {
                                ?>

                                <tr>
                                    <td style="text-align: center"></td>
                                    <td style="text-align: left"><?php echo $row->type; ?></td>
                                    <td style="text-align: left"><?php echo $row->date; ?></td>
                                    <td style="text-align: left"><?php echo $row->serialNo; ?></td>
                                    <td style="text-align: left"><?php echo $row->class; ?></td>
                                    <td style="text-align: left"><?php echo $row->site; ?></td>
                                    <td style="text-align: right"><?php echo number_format($base_amount, 2); ?></td>
                                    <td style="text-align: right"><?php echo number_format($sub_total, 2); ?></td>
<!--                                    <td style="text-align: center">-->
<!---->
<!--                                        <form-->
<!--                                            action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--"-->
<!--                                            method="post" target="_blank">-->
<!--                                            <input type="hidden" name="view_report" value="view_report">-->
<!--                                            <input type="hidden" name="dates" value="All">-->
<!--                                            <input type="hidden" name="from" value="--><?php //echo $from; ?><!--">-->
<!--                                            <input type="hidden" name="to" value="--><?php //echo $to; ?><!--">-->
<!--                                            <input type="hidden" name="type"-->
<!--                                                   value="--><?php //echo $row->type; ?><!--">-->
<!--                                            <input type="hidden" name="serialNo"-->
<!--                                                   value="--><?php //echo $row->serialNo; ?><!--">-->
<!--                                            <input type="hidden" name="filter"-->
<!--                                                   value="--><?php //// echo $t_data->accountSubName;
//                                                   ?><!--">-->
<!--                                            <button type="submit"-->
<!--                                                    class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                        </form>-->
<!---->
<!--                                    </td>-->
                                </tr>


                                <?php
                            }
                            $i++;
                        }
                        ?>

                        <tr>
                            <td style="text-align: left"  ><b>Total <?php echo $prev;?></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: right"><b><?php echo number_format($sub_total,2);?></b></td>
                            <td style="text-align: right"><b><?php echo number_format($sub_total,2);?></b></td>
<!--                            <td style="text-align: center"></td>-->
                        </tr>

                        <tr>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center"><b></b></td>
                            <td style="text-align: right"><b></b></td>
<!--                            <td style="text-align: center"></td>-->
                        </tr>

                        <tr>
                            <td style="text-align: left"  ><b> Total</b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: center" ><b></b></td>
                            <td style="text-align: right"><b><?php echo number_format($final_total,2);?></b></td>
                            <td style="text-align: right"><b><?php echo number_format($final_total,2);?></b></td>
<!--                            <td style="text-align: center"></td>-->
                        </tr>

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


