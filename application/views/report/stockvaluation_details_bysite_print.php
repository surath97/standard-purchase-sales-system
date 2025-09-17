<html>
<head>
    <title>
        Stock By Site Details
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
                    <h2 style="margin-left: 60px;">Stock By Site Details</h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <tr>
                            <th style="text-align: center;" >Site</th>
                            <th style="text-align: center;" >Item</th>
                            <th style="text-align: center;" >Type</th>
                            <th style="text-align: center;" >Date</th>
                            <th style="text-align: center;" >Number</th>
                            <th style="text-align: center;" >Class</th>
                            <th style="text-align: center;" >QTY</th>
                            <th style="text-align: center;" >Cost</th>
                            <th style="text-align: center;" >On Hand</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php

                        if(count($table_data)==0){
                            echo "<tr><td colspan='8'><h4 style='color:red;'>No Details Found!</h4></td></tr>";
                        }
                        else
                        {

                            $onhand=0;
                            $total_hand=0;
                            $sitecount=0;
                            $qty=0;
                            $it_name='';
                            foreach($names as $site)
                            {   $itemname='';
                                $it_name='';
                                $onhand=0;
                                ?>
                                <tr>
                                    <td  colspan="8"><b><?php echo $site->siteName; ?></b></td>
                                    <td></td>
                                </tr>
                                <?php
                                foreach($table_data as $data)
                                {


                                    if($site->siteName == $data->site)
                                    {
                                        if($itemname ==='')
                                        {
                                            $onhand=0;
                                            if($data->Category == 'GRN' || $data->Category == 'Sales Return'|| $data->Category == 'ISSURT' ||$data->Category == 'Stock Transfer(+)' ||$data->Category == 'Stock Adjustment')
                                            {
                                                $qty=$data->Qty;
                                            }
                                            else
                                            {
                                                $qty0=$data->Qty;
                                                $qty=0-$qty0;
                                            }
                                            $onhand+=$qty;
                                            $dat=$data->Date;
                                            $dat0 = strtotime($dat);
                                            $date1=date('Y-m-d',$dat0);
                                            ?>
                                            <tr>
                                                <td></td>
                                                <td><b><?php echo $data->Item;?></b></td>
                                                <td colspan="7"></td>
                                            </tr>
                                            <?php
                                            $itemname = $data->Item;
                                            ?>
                                            <tr><td colspan="1">&nbsp;<td>
                                                <td><?php echo $data->Category;?></td>
                                                <td><?php echo $date1;?></td>
                                                <td><?php echo $data->serialNo;?></td>
                                                <td><?php echo $data->class;?></td>
                                                <td style='text-align: right;'><?php echo $qty;?></td>
                                                <td style='text-align: right;'><?php echo number_format($data->Cost,'2','.',',');?></td>
                                                <td style='text-align: right;'><?php echo number_format($onhand,'2','.',',');?></td>
                                            </tr>
                                            <?php


                                        }
                                        elseif($itemname != $data->Item)
                                        {
                                            $sitecount+=$onhand;
                                            ?>

                                            <tr>
                                                <td>&nbsp;</td>
                                                <td colspan="7"><b>Total&nbsp; <?php echo $itemname;?></b></td>
                                                <td style='text-align: right;'><b><?php echo $onhand;?><b></td>
                                            </tr>
                                            <tr>
                                                <td colspan="8">&nbsp;<td>
                                            </tr>
                                            <?php
                                            $onhand=0;
                                            if($data->Category == 'GRN' || $data->Category == 'Sales Return'|| $data->Category == 'ISSURT' ||$data->Category == 'Stock Transfer(+)' ||$data->Category == 'Stock Adjustment')
                                            {
                                                $qty=$data->Qty;
                                            }
                                            else
                                            {
                                                $qty0=$data->Qty;
                                                $qty=0-$qty0;
                                            }
                                            $onhand+=$qty;
                                            $itemname = $data->Item;
                                            $dat=$data->Date;
                                            $dat0 = strtotime($dat);
                                            $date1=date('Y-m-d',$dat0);
                                            ?>
                                            <tr>
                                                <td>&nbsp;</td>
                                                <td><b><?php echo $data->Item;?> </b></td>
                                                <td colspan="7"></td>
                                            </tr>


                                            <tr>
                                                <td colspan="1">&nbsp;<td>
                                                <td><?php echo $data->Category;?></td>
                                                <td><?php echo $date1;?></td>
                                                <td><?php echo $data->serialNo;?></td>
                                                <td><?php echo $data->class;?></td>
                                                <td style='text-align: right;'><?php echo $qty;?></td>
                                                <td style='text-align: right;'><?php echo number_format($data->Cost,'2','.',',');?></td>
                                                <td style='text-align: right;'><?php echo number_format($onhand,'2','.',',');?></td>
                                            </tr>


                                            <?php
                                        }
                                        else
                                        {

                                            if($data->Category == 'GRN' || $data->Category == 'Sales Return'|| $data->Category == 'ISSURT' ||$data->Category == 'Stock Transfer(+)' ||$data->Category == 'Stock Adjustment')
                                            {
                                                $qty=$data->Qty;
                                            }
                                            else
                                            {
                                                $qty0=$data->Qty;
                                                $qty=0-$qty0;
                                            }
                                            $onhand+=$qty;
                                            $dat=$data->Date;
                                            $dat0 = strtotime($dat);
                                            $date1=date('Y-m-d',$dat0);

                                            ?>
                                            <tr>
                                                <td colspan="1">&nbsp;<td>
                                                <td><?php echo $data->Category;?></td>
                                                <td><?php echo $date1;?></td>
                                                <td><?php echo $data->serialNo;?></td>
                                                <td><?php echo $data->class;?></td>
                                                <td style='text-align: right;'><?php echo $qty;?></td>
                                                <td style='text-align: right;'><?php echo number_format($data->Cost,'2','.',',');?></td>
                                                <td style='text-align: right;'><?php echo number_format($onhand,'2','.',',');?></td>
                                            </tr>
                                            <?php


                                        }
                                        $it_name=$itemname;
                                    }
                                    else
                                    {
                                        $itemname='';
                                    }


                                }
                                $sitecount+=$onhand;
                                if($it_name !=''){
                                    ?>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td colspan="7"><b>Total&nbsp;<?php echo $it_name;?></b></td>
                                        <td style='text-align: right;'><b><?php  echo $onhand;?><b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="8">&nbsp;<td>
                                    </tr>
                                <?php }?>


                                <tr>
                                    <td colspan="8"><b>Total&nbsp;<?php echo $site->siteName;?></b></td>
                                    <td style='text-align: right;'><b><?php echo number_format($sitecount,'2','.',',');?><b></td>
                                </tr>
                                <tr>
                                    <td colspan="8">&nbsp;<td>
                                </tr>
                                <?php
                                $total_hand+=$sitecount;
                                $sitecount=0;

                            }
                            ?>
                            <tr>
                                <th >Total</th>
                                <th colspan="7">&nbsp;</th>
                                <th style="text-align: right;"><?php echo number_format($total_hand,'2','.',',');?></th>
                            </tr>

                        <?php        }?>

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


