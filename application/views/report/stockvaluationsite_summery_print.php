<html>
<head>
    <title>
        Stock by Site Summary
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
                    <h2 style="margin-left: 60px;">  Stock by Site Summary </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                        <thead>
                        <tr>
                            <th style="text-align: center;" >Item</th>
                            <?php
                            foreach($names as $row){?>
                                <th style="text-align: center;" ><?php echo $row->siteName; ?></th>
                            <?php } ?>
                            <th style="text-align: center;" >Total Qty</th>
                            <!-- <th style="text-align: center;" >Amount</th>-->
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $last_item="";
                        $i=0;
                        $z=0;
                        $siteQty	=	0;
                        $amount	=	0;
                        $nozr   =   $this->input->post("nozero");
                        foreach($itemList as $roww){
                            if($nozr==1){
                                $no_zero    =   false;
                            }else{
                                $no_zero    =   true;
                            }
                            $siteQty	=	0;
                            $amount	=	0;
                            echo '<tr  class="'.sha1($roww->subName2).'_item" >
										<td><b>'.$roww->subName2.'</b></td>';
                            foreach($names as $sites){


                                foreach($table_data as $row){
                                    $newItem	=	"";
                                    $qty		=	0;
                                    $site		=	"";
                                    if($row->site==$sites->siteName AND $row->Item==$roww->subName2){
                                        $newItem	=	$row->Item;
                                        $qty		=	$row->Qty;
                                        $site		=	$row->site;
                                        $amount		=	$row->Cost;
                                        break;
                                    }
                                }
                                if($qty<>0){
                                    $no_zero    =   true;
                                }
                                $siteQty+=$qty;
                                ?>
                                <?php ?>
                                <td style="text-align: center;" ><?php echo $qty; ?></td>
                            <?php }?>

                            <td style="text-align: center;" ><?php echo $siteQty; ?></td>
                            <!-- <td style="text-align: center;" ><?php echo $amount; ?></td>-->
                            <?php echo "</tr>";
                            if($no_zero==false){
                                //echo "<style>.".sha1($roww->subName2)."_item{display:none;}</style>";
                                echo "<script>$('.".sha1($roww->subName2)."_item').hide();</script>";

                            }}  ?>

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


