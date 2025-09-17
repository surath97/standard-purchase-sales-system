<html>
<head>
    <title>
        Stock Valuation Summary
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
            <h3 style="text-align: center;margin-top: -27px;"><?php echo $companydata[0]->comName;?></h3>
            <h4 style="text-align: center;margin-top: -12px;"><?php echo $companydata[0]->address;?></h4>
            <h4 style="text-align: center;margin-top: -12px;">Phone: <?php echo $companydata[0]->phone;?></h4>
            <h4 style="text-align: center;margin-top: -11px;">E-mail:- <?php echo $companydata[0]->email;?></h4>
            <div class="" id="save_draft">
                <center>
                    <h2 style="margin-left: 60px;">Stock Valuation Summary </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <th style="text-align: center" >Name</th>
                        <th style="text-align: center;width: 350px;" >Description</th>
                        <th style="text-align: center" >OnHand</th>
                        <th style="text-align: center" >AVG. Cost</th>
                        <th style="text-align: center" >Asset Value</th>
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
                                $rate=0;
                                $qty=0;
                                $amount=0;
                                $onhand=0;
                                $asset=0;
                                $avg=0;
                                foreach($table_data as $data)
                                {
                                    if($names->ItemName == $data->ItemName)
                                    {
                                        //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                                        if($data->Type == 'GRN' OR $data->Type == 'WRITECHECK'  OR $data->Type == 'Stock Adjustment')
                                        {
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
                                            $rate = $avg;//$data->Amount;
                                            $qty  = $data->Quantity;
                                            $amount= $rate * $qty;
                                            $onhand-=$qty;
                                            $asset -= $amount;
                                            //$avg = $asset / $onhand;
                                            //echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                        }
                                    }
                                    else
                                    {
                                        continue;
                                    }
                                    //

                                }
                                ?>
                                <tr>
                                    <td><?php echo $names->ItemName;?></td>
                                    <td><?php echo $names->Description;?></td>
                                    <td class="text-right"><?php echo $onhand;?></td>
                                    <td class="text-right"><?php echo  number_format($avg,'2','.',',');?></td>
                                    <td class="text-right"><?php echo number_format($asset,'2','.',',');?></td>
                                </tr>
                                <?php
                                $t_hand+=$onhand;
                                $t_tot +=$asset;

                            }?>
                            <tr>
                                <th colspan="2">Total</th>
                                <th style="text-align: right;"><?php echo $t_hand;?></th>
                                <th style="text-align: right;"> </th>
                                <th style="text-align: right;"><?php echo number_format($t_tot   ,'2','.',',');?></th>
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


