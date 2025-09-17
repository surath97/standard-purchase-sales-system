<html>
<head>
    <title>
        Stock Valuation Details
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
                    <h2 style="margin-left: 60px;">Stock Valuation Details</h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <th style="text-align: center;" >Type</th>
                        <th style="text-align: center;" >Date</th>
                        <th style="text-align: center;" >Name</th>
                        <th style="text-align: center;" >No.</th>
                        <th style="text-align: center;" >QTY</th>
                        <th style="text-align: center;" >Cost</th>
                        <th style="text-align: center;" >On Hand</th>
                        <th style="text-align: center;" >AVG. Cost</th>
                        <th style="text-align: center;" >Asset Value</th>
<!--                        <th style="text-align: center;" >Action</th>-->
                        </thead>
                        <tbody>
                        <?php

                        if(count($table_data)==0){
                            echo "<h4 style='color:red;'>No Details Found!</h4>";
                        }
                        else
                        {
                            $t_hand=0;
                            $t_tot=0;
                            foreach($names as $names)
                            {
                                $date=0;
                                $no=0;
                                $c_name='';
                                $rate=0;
                                $type='';
                                $qty=0;
                                $amount=0;
                                $onhand=0;
                                $asset=0;
                                $avg=0;

                                foreach($bydate as $data0)
                                {
                                    if($names->ItemName === $data0->ItemName && $from>=$data0->Date)
                                    {
                                        //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                                        if($data0->Type == 'GRN' OR $data->Type == 'WRITECHECK' OR $data->Type == 'Stock Adjustment')
                                        {
                                            $c_name=$data0->Name;
                                            $no=$data0->Number;
                                            $date=$data0->Date;
                                            $type= $data0->Type;
                                            $rate = $data0->Amount;
                                            $qty  = $data0->Quantity;
                                            if($data->Type == 'Stock Adjustment'){
                                                $amount= $rate;
                                            }else{
                                                $amount= $rate * $qty;
                                            }
                                            $onhand+=$qty;
                                            $asset += $amount;
                                            $avg = $asset / $onhand;
                                            //echo "GRN____   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                        }
                                        elseif($data0->Type == 'ISSURT')
                                        {
                                            $c_name=$data0->Name;
                                            $no=$data0->Number;
                                            $date=$data0->Date;
                                            $type= $data0->Type;
                                            $rate = $avg;
                                            $qty  = $data0->Quantity;
                                            $amount= $rate * $qty;
                                            $onhand+=$qty;
                                            $asset += $amount;
                                            //$avg = $asset / $onhand;
                                            //echo "ISSURT_   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";

                                        }
                                        else//($data->Type == 'INVOICE')
                                        {
                                            $c_name=$data0->Name;
                                            $no=$data0->Number;
                                            $date=$data0->Date;
                                            $type= $data0->Type;
                                            $rate = $avg;//$data->Amount;
                                            $qty  = $data0->Quantity;
                                            $amount= $rate * $qty;
                                            $onhand-=$qty;
                                            $asset -= $amount;
                                            //$avg = $asset / $onhand;
                                            //echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                        }
                                    }
                                }
                                ?>
                                <tr>
                                    <td colspan="6"><?php echo "<b>".$names->ItemName."<b>";?></td>
                                    <td class="text-right"><?php echo "<b>".$onhand."<b>";?></td>
                                    <td></td>
                                    <td></td>
<!--                                    <td></td>-->
                                </tr>
                                <?php
                                foreach($table_data as $data)
                                {
                                    if($names->ItemName === $data->ItemName && $from<=$data->Date)
                                    {


                                        //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                                        if($data->Type == 'GRN' OR $data->Type == 'WRITECHECK' OR $data->Type == 'Stock Adjustment')
                                        {
                                            $c_name=$data->Name;
                                            $no=$data->Number;
                                            $date=$data->Date;
                                            $type= $data->Type;
                                            $rate = $data->Amount;
                                            $qty  = $data->Quantity;
                                            if($data->Type == 'Stock Adjustment'){
                                                $amount= $rate;
                                            }else{
                                                $amount= $rate * $qty;
                                            }
                                            $onhand+=$qty;
                                            $asset += $amount;
                                            $avg = $asset / $onhand;
                                            //echo "GRN____   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                        }
                                        elseif($data->Type == 'ISSURT')
                                        {
                                            $c_name=$data->Name;
                                            $no=$data->Number;
                                            $date=$data->Date;
                                            $type= $data->Type;

                                            $rate = $avg;
                                            $qty  = $data->Quantity;
                                            $amount= $rate * $qty;
                                            $onhand+=$qty;
                                            $asset += $amount;
                                            //$avg = $asset / $onhand;
                                            //echo "ISSURT_   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";

                                        }
                                        else//($data->Type == 'INVOICE')
                                        {
                                            $c_name=$data->Name;
                                            $no=$data->Number;
                                            $date=$data->Date;
                                            $type= $data->Type;
                                            $rate = $avg;//$data->Amount;
                                            $qty  = $data->Quantity;
                                            $amount= $rate * $qty;
                                            $onhand-=$qty;
                                            $asset -= $amount;
                                            //$avg = $asset / $onhand;
                                            //echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                        }

                                        ?>
                                        <tr>
                                            <td><?php echo $type;?></td>
                                            <td><?php echo date('Y-m-d', strtotime($date));?></td>
                                            <td><?php echo $c_name;?></td>
                                            <td><?php echo $no;?></td>
                                            <td class="text-right"><?php if($type!='GRN' && $type!='ISSURT' && $type!= 'WRITECHECK' && $type!= 'Stock Adjustment'){echo"-".$qty;}else {echo $qty;}?></td>
                                            <td class="text-right"><?php if($type!='GRN' && $type!='ISSURT' && $type!= 'WRITECHECK' && $type!= 'Stock Adjustment'){echo"-".number_format($amount,'2','.',',');}else{echo number_format($amount,'2','.',',');}?></td>
                                            <td class="text-right"><?php echo $onhand;?></td>
                                            <td class="text-right"><?php echo number_format($avg,'2','.',',') ;?></td>
                                            <td class="text-right"><?php echo number_format($asset,'2','.',',');?></td>
<!--                                            <td class="text-blue text-right">-->
<!--                                                <form action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--" method="post" target="_blank">-->
<!--                                                    <input type="hidden" name="view_report" value="view_report">-->
<!--                                                    <input type="hidden" name="dates" value="All" >-->
<!--                                                    <input type="hidden" name="from" value="1900-01-01" >-->
<!--                                                    <input type="hidden" name="to" value="--><?php //echo $date; ?><!--" >-->
<!--                                                    <input type="hidden" name="type" value="--><?php //echo $type; ?><!--" >-->
<!--                                                    <input type="hidden" name="id" value="--><?php //echo $no; ?><!--" >-->
<!--                                                    <input type="hidden" name="serialNo" value="--><?php //echo $no; ?><!--" >-->
<!--                                                    <input type="hidden" name="filter" value="--><?php //// echo $t_data->accountSubName;   ?><!--" >-->
<!--                                                    <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                                </form>-->
<!--                                            </td>-->

                                        </tr>

                                        <?php
                                    }


                                }
                                $t_hand+=$onhand;
                                $t_tot +=$asset;

                                ?>
                                <tr>
                                    <td><?php echo "<b>Total<b>";?></td>
                                    <td colspan="5"><?php echo "<b>".$names->ItemName."<b>";?></td>
                                    <td class="text-right"><?php echo "<b>".$onhand."<b>";?></td>
                                    <td></td>
                                    <td class="text-right"><?php echo "<b>".number_format($asset,'2','.',',')."<b>";?></td>
<!--                                    <td></td>-->
                                </tr>
                                <tr>
                                    <td colspan="8">&nbsp;</td>
                                </tr>

                                <?php
                            } ?>
                            <tr>
                                <th colspan="5">&nbsp;</th>
                                <th >Total</th>
                                <th style="text-align: right;"><?php echo  number_format($t_hand   ,'2','.',',') ;?></th>
                                <!--<th style="text-align: right;"><?php // echo $t_hand;?></th>-->
                                <th style="text-align: right;"> </th>
                                <th style="text-align: right;"><?php echo number_format($t_tot   ,'2','.',',');?></th>
<!--                                <td></td>-->
                            </tr>

                            <?php
                        }?>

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


