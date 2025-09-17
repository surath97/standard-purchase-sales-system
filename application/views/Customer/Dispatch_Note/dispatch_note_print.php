<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
    <head>
        <?php // $gg['res']=$res1; ?>
        <TITLE> dispatch note </TITLE>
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
                //alert('sdfsd');
                
                 document.getElementById("link").src = "<?php ?>";
                var x = window.document.getElementById("print").innerHTML;
                var body = document.body.innerHTML;
                document.body.innerHTML = x;
                              window.print();
//                if (window.print()) {
////                    alert('zxc');
//                    
//                }
                document.body.innerHTML = body;
                
            }
            
//            function redirect() {
//                document.getElementById("link").src = "<?php //echo site_url('customer_controll/Dispatch_note_controll/savePrintedData'); ?>";
//            }
            
            
        </script>
    </Head>

    <?php // echo '<pre>' .  $_SESSION['pass_data']['rate'] . '</pre>';   ?>
    <?php
    // echo '<pre>' ;
// print_r($_SESSION['pass_data']['res1']);
//  echo '</pre>';  
    ?>


<?php //$gg=$res1['serialNo'];  ?>
    <!--<form id="your_form" action="Invoice_control/add" method="post">-->


<!--<BODY onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';}  ?>">//-->
<?php //if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';}  ?>
    <!--  <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>//-->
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
                <iframe id="link" name="link" style="display:none;"></iframe>

    <!--<center><img src="<?php echo base_url(); ?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>-->
                    <center><h1><?php echo $header[0]->comName;?></h1></center>
             <center><p><?php echo $header[0]->address;?> Tel.<?php echo $header[0]->phone." "."Fax:".$header[0]->fax;?><br/>
                 E-mail: <?php echo $header[0]->email;?></p></center>
                    <center><h3> ITEM DISPATCH NOTE </h3></center>
                    <b><hr> </hr><b>
                    <!--<p><b>====================================================================================<b></p>-->
                            <!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
                            -->
                            <div class="col-md-12">
                                <div class="col-md-6">
                                    <div style="clear:both;"></div>
                                    <TABLE style="border:solid white;float:left;font-size:12px "><thead>
                                            <tr><th style="front-size:10px">Dispatch Note no:</TH>


                                                <td style="border:solid white;font-size:12px;width:100px" id="serialNo"><?php echo $res1['serialNo']; ?></td>
                                            </tr>
                                            <tr style="border:solid white;font-size:12px;">
                                                <th style="front-size:10px">Date:</TH>
                                                <td style="border:solid white;font-size:12px;" id="date"><?php echo $res1['date']; ?></td></tr>

                                        </thead>
                                    </TABLE> </div>


                                <div class="col-md-8">
                                    <TABLE style="border:solid white;float:right;font-size:12px;"><thead>
                                            <tr  ><th></TH>

                                                <td style="border:solid white;font-size:12px;"><?php// echo $res1['Address'];?></td></tr>
                                            <tr >
                                                <td style="border:solid white;font-size:12px;">
                                                </td>
                                                <td style="border:solid white;font-size:12px;"><?php //echo  $res1['deliverDestination']; ?></td></tr>

                                        </thead>
                                    </TABLE>

                                </div>
                            </div>
                            <br>
                            </br>
                            <div style="clear:both;"></div><br/>

                            <table style="width:100%;font-size:12px;">
                                <tr > <th style="width:6%"><center>Sr.No</center></th>
                                    <th style="width:25%"><center>Item Name</center></th>
                                    <th style="width:39"><center>Description</center></th>
                                    <th style="width:20%"><center>Qty</center></th>


                                </tr>

<?php
$d = sizeof($res3);
for ($i = 0; $i < $d; $i++) {
     if(!empty($res3[$i]['0_item_code'])){
    if ($i == count($res3)) {
        $style = "";
    } else {
        $style = "border-bottom:1px solid#FFF;";
    }
    ?>
                                    <tr style="border-bottom:white;<?php echo $style; ?>" >
                                        <td style="<?php echo $style; ?>"     ><center><?php echo $i + 1; ?></center></td>
                                        <td style="align:left;<?php echo $style; ?>"><?php echo $res3[$i]['itemCode_se']; ?></td>
                                        <td style="align:left;<?php echo $style; ?>" ><?php echo $res3[$i]['1_des'] ?></td>
                                        <td style="align:left;<?php echo $style; ?>" ><center><?php echo $res3[$i]['2_qty']; ?></center></td>
        <!--                                    <td style="text-align:right;<?php //echo $style; ?>" ><?php // echo number_format((double) $_SESSION['pass_data']['res3'][$i]['3_rate'], 2);   ?></td>
                                                <td style="text-align:right;<?php //echo $style; ?>" ><?php //echo number_format((double) $_SESSION['pass_data']['res3'][$i]['6_discount'], 2);   ?></td>
                                            <td><center><?php //echo $res2[$i]['rate_txt'];    ?> </center></td> 
                                        <td style="text-align:right;<?php //echo $style; ?>"><?php //echo number_format((double) $res3[$i]['7_sub_tot'], 2);   ?> </td>-->
        <!--                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2);  ?></td>
                                        <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt'];  ?></center></td>
                                           <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2);  ?></td>-->
                                    </tr> <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
}}
                            if (count($res3) < 20) {
                                for ($i = 0; $i < (20 - count($res3)); $i++) {
        ?>
                                        <tr style="<?php if ($i != (19 - count($res3))) {
                                    echo 'border-bottom:1px solid#FFF;';
                                } ?>" >
                                <td style="<?php if ($i != (19 - count($res3))) { echo 'border-bottom:1px solid#FFF;'; } ?>"><center></center></td>
                                <td style="<?php if ($i != (19 - count($res3))) { echo 'border-bottom:1px solid#FFF;'; } ?>"><center></center></td>
                                <td style="<?php if ($i != (19 - count($res3))) { echo 'border-bottom:1px solid#FFF;'; } ?>"></td>
                                <td style="<?php if ($i != (19 - count($res3))) { echo 'border-bottom:1px solid#FFF;'; } ?>" ></td>
        <!--                                    <td style="<?php if ($i != (19 - count($res3))) {
                                    echo 'border-bottom:1px solid#FFF;';
                                } ?>" ><center></center></td>
                                            <td style="text-align:right;<?php //if($i!=(19-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                            <td style="text-align:right;<?php //if($i!=(19-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                                <td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td> 
                                            <td style="text-align:right;<?php //i/f($i!=(19-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>-->
            <!--                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2);  ?></td>
                                            <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt'];  ?></center></td>
                                               <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2);  ?></td>-->
                                        </tr>                        
        <?php
    }
}
?>
  
     <tr style="border:1px solid white;"> 
                         <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                                <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                                <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black;border-top:1px solid black; "><center><b><i>TOTAL</i></b></center><?php //$res2[$i]['number_txt'];   ?></td>
                                <td style="text-align:right;"><b><center><?php echo number_format((double)$res4['qty'],0) ?></center></b></td>
                       
     </tr>
     <tr style="border:none"></tr>


                            </table>







                            <div style="clear:both;"></div><br><br>
                                    <div class="col-lg-12">

                                    </div>
                                    <table class="fixed" id="itemlist"   style="align:right"><thead>
                                            <tr >    <td style="border:solid white;font-size:12px;" width="140px"><p><?php //echo "O/P"." ";  ?><?php //echo  $_SESSION['session_user_data']['userName']; ?></td>
                                                <td style="border:solid white;" width="60px"><p style="font-color:white"></td>
                                                <td style="border:solid white;font-size:12px;" width="140px"><p>..........................................<center>Prepard By</center></p></td>
                                                <td style="border:solid white;" width="50px"><p style="font-color:white"></td>
                                                <td style="border:solid white;font-size:12px;" width="170px"></td>
                                                <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
                                                <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="900px"><p style="text-align:left">Goods checked and received in good condition<br/><br/><br/>...........................................................................................<center>Signature with rubber stamp</center><br/>Name:</br>I/C No:<br/>Date:
                                                                            
                                                           </p></td>


                                                    </thead></table></br>
                                             <!--<center><b>"This is a computer generated invoice and does not require any stamp or signature"</b></center>
                                             <br/><br/>
                                             <center>Cheque should be drawn in favour of "QB LANKA (PVT) LTD" & Crossed A/C Payee Only. Any disputed on the contents of the invoice should be communicated.</center>-->


                                                </div>
                                                <!--</form>-->    
                                                </BODY>
                                                <script>
                                                    function printIt() {
                                                        //            alert(document.getElementById('itemlist').offsetHeight);
                                                        window.print();
                                                    }
                                                </script>
                                                </html>