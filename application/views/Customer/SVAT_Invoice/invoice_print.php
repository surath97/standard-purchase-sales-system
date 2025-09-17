
<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
    <head>

        <TITLE> Cheque Payment voucher </TITLE>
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
            function printdoc() {
                var x = window.document.getElementById("print").innerHTML;
                var body = document.body.innerHTML;
                document.body.innerHTML = x;
                window.print();
                document.body.innerHTML = body;
                // x.print();
            }

        </script>
    </Head>

<?php
        //$companyData=$this->db->query("SELECT * FROM company")->result();
		$site=$this->db->escape($this->input->post("site"));
        $companyData=$this->db->query("SELECT * FROM site WHERE siteName=$site")->result();
    ?>
    <input type="button" style="  background-color: #4CAF50;; border: none;
           color:white;
           padding: 15px 32px;
           text-align: center;
           text-decoration: none;
           display: inline-block;
           font-size: 16px;
           margin: 4px 2px;
           cursor: pointer;"  value="Print this Report" onClick="printdoc()">
        <div id="print" style= "width:1000px;  height:1500px;margin-left:5px">
            <div id="content" class="content" style="max-width:595px;margin:auto;width:120%;">
                <?php //echo $d;  ?>
                <?php //echo '<pre>'; print_r($count); exit(); // echo $amount = explode('.',$res1[0]->amount);  print_r($amount); exit();?>

                <center>
<!--                    <img src="<?php echo base_url() . "assets/img/"; ?>masterGraphic1.jpg" style=" width:75%;">-->
                    <h1><?php echo $companyData[0]->companyName; ?></h1>
                </center>
                <center><?php echo $companyData[0]->address; ?><br/>Telephone No. <?php echo $companyData[0]->phone; ?> Fax No.<?php echo $companyData[0]->fax; ?><br/>Email. <?php echo $companyData[0]->email; ?></center>
                <center><h2 style=" text-transform:uppercase">Invoice </h2></center>
                <div class="col-md-12">
                    <div class="col-md-6">
                        <div style="clear:both;"></div>
                        <div class="col-md-6">
                            <div style="clear:both;"></div>
                            <?php // echo $rowCount; exit();?>
                            </div> </div><br/>
                </div>

                <div class="header">
<!--                    <p style="text-align: left;font-size:14px"">To:<p style="text-align: left;font-size:14px">Delivery Address:</p></p>
                    -->

                    <table class="fixed" style="border:none;">

                        <tr style="border:none; ">
                            <td style="border:none;vertical-align: top;text-align: left;font-size:16px;min-width:80px;">
                               Customer:   </td><td style="border:none; "><?php echo $res1['venName']; ?>

								 </td>
								     </tr>
									     <tr style="border:none; ">
								 <td style="border:none;position:absolute; ">Address:  </td><td style="border:none; "><?php
                                $splitStr = explode("\n", $res1['address']);
//                                print_r($splitStr);
//                                exit();
                                foreach ($splitStr as $str) {
                                    print_r( $str);
                                    echo '<br>';
                                }
                                ?></td>
                        </tr>


                    </table>
<!--                             <table class="fixed" style="border:none;width:40%;height:110px;float:left;">

                        <tr style="border:none;height:110px;">
                            <td style="border:none;vertical-align: top;text-align: left;font-size:14px">
                                <?php //echo $res1['venName']; ?>
                                </br> <?php
//                                $splitStr = explode("\n", $res1['address']);
////                                print_r($splitStr);
////                                exit();
//                                foreach ($splitStr as $str) {
//                                    print_r( $str);
//                                    echo '<br>';
//                                }
//                                ?></td>
                        </tr>


                    </table>-->


                    <table class="fixed" style="border:none;width:40%;height:110px;float:left;">

                        <tr style="border:none;height:110px;">
                            <td style="border:none;vertical-align: top;text-align: left;font-size:16px;min-width:80px;">
                                <p>Date: <?php echo $res1['date']; ?></p>
                                <p>Invoice No: <?php echo $res1['serialno']; ?></p>

                                <p>Job Name: <?php echo $res1['jobName'];     ?></p>
                                <p>Job No: <?php echo $res1['jobTicketID']; ?></p>
                                <?php
//                                $splitStr = explode("\n", $res1['deliverDestination']);
////                                print_r($splitStr);
////                                exit();
//                                foreach ($splitStr as $str) {
//                                    print_r( $str);
//                                    echo '<br>';
//                                }
                                ?>

                            </td>

                        </tr>

                    </table>
                </div>
                <table style="border:none;width:45%;height:30px;float:right;">

                    <tr style="border:none;">
                        <td style="border:none;"><?php //echo $header['cusName'];    ?></td>
                  <!--<td style="border:none;"><?php //echo $header['cusName'];    ?></td>-->
                    </tr>

                </table>
                <br/>
                <br><br/><br/>
                    <table style="width:100%;font-size:15px;">
                        <tr > <th style="width:15%"><center>I.No</center></th>
                            <th style="width:35%"><center>Item</center></th>
                            <th style="width:30%"><center>Description</center></th>

							<?php if($res1['productType']=="positive"){
								?>
							<th style=""><center>Width</center></th>
                            <th><center>Height</center></th>
                            <th><center>Size</center></th>


						<?php
							}?>
<!--
                            <th style="width:25%"><center>Width</center></th>
                             <th style="width:15%"><center>Height</center></th>
                            <th style="width:35%"><center>Size</center></th>
-->
                            <th style="width:15%"><center>QTY</center></th>
                            <th style="width:25"><center>Rate</center></th>
<!--                            <th style="width:25%"><center>Price</center></th>-->

                            <th style="width:25%"><center>Amount</center></th>
                        </tr>
                        <?php
                        $d = sizeof($res2);
                        for ($i = 0; $i < $d; $i++) {
                            ?>
                            <tr>
                                <td><center><?php echo $i+1; ?></center></td>
                                <td style="align:left"><?php echo $res2[$i]['itemCode_se']; ?></td>
                                <td style="align:left" ><?php echo $res2[$i]['desc_td']; ?></td>

									<?php if($res1['productType']=="positive"){
								?>
							<td style=""><center><?php echo $res2[$i]['width']; ?></center></td>
                            <td><center><?php echo $res2[$i]['height']; ?></center></td>
                            <td><center><?php echo $res2[$i]['height']*$res2[$i]['width']; ?></center></td>


						<?php
							}?>

<!--
                                <td style="align:left" ></td>
                                    <td style="align:left" ></td>
                                        <td style="align:left" ></td>
-->
                                  <td style="align:left" ><center><?php echo $res2[$i]['qty_txt']; ?></center></td>
                                    <!--<td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td>-->
                                <td style="text-align:right"><?php echo number_format((double) $res2[$i]['rate_txt'], 2);  ?> </td>


                                   <td style="text-align:right"><?php echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>
                                    <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
                            }
                            ?>
                        </tr>
                        <tr>
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                            <td style="border: none;text-align:right;font-size:12px"><b><i>SUB TOTAL</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                            <td style="border: none;text-align: right"></td>

								<?php if($res1['productType']=="positive"){
								?>
                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
							<?php
							}?>

                            <td style="text-align:right;text-align: right"><b><?php echo number_format((double) $res1['subTot'], 2); ?></b></td>
                        </tr>
                        <tr>
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                            <td style="border: none;text-align:right;font-size:12px"><b><i>NBT</i></b><?php //$res2[$i]['number_txt'];   ?></td>

                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>

								<?php if($res1['productType']=="positive"){
								?>
                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
							<?php
							}?>

                            <td style="text-align:right;text-align: right"><b><?php echo number_format((double) $res1['NBT'], 2); ?></b></td>
                        </tr>
                        <tr>
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                            <td style="border: none;text-align:right;font-size:12px"><b><i>VAT</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>

                            <td style="border: none;text-align: right"></td>
								<?php if($res1['productType']=="positive"){
								?>

                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
							<?php
							}?>

                            <td style="text-align:right;text-align: right"><b><?php echo number_format((double) $res1['VAT'], 2); ?></b></td>
                        </tr>
                        <tr>
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                            <td style="border: none;text-align:right;font-size:12px"><b><i>TOTAL</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>

                            <td style="border: none;text-align: right"></td>
								<?php if($res1['productType']=="positive"){
								?>

                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
                            <td style="border: none;text-align: right"></td>
							<?php
							}?>

                            <td style="border: none;text-align:right"><b><?php echo number_format((double) $res1['txtTot'], 2); ?></b></td>
                        </tr>
                    </table>
                    <p><i>Thank you for your business with <font-style:text-transform:capitalize><?php echo $companyData[0]->companyName; ?></font></i></p>
					<p>Outstand Balance :  <?php echo number_format($cusBalance,2); ?></p>
					<br/> <br/><br/>

                    <br/> <br/><br/>
                    <br/> <br/><br/>
                    <table style="width:100%;border:white">
                        <tr style="border:white">
                    <td style="width:50%;border:white"><p style="font-size:15px;text-align:left">.................................</br>
                    Customer Signature
                    </p></td>
                    <td style="width:50%;border:white"><p style="font-size:15px;text-align:right">.......................</br>
                    Authorized by
                    </p></td>

                        </tr>
                    </table>

                </BODY>
                <script>
                    function printIt() {
                        //            alert(document.getElementById('itemlist').offsetHeight);
                        window.print();
                    }
                </script>
                </html>
