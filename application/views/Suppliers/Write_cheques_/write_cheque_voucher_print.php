<html xmlns="http://www.w3.org/1999/xhtml" moznomarginboxes mozdisallowselectionprint>
<head>
    <?php
    // $gg['res']=$res1; ?>
    <TITLE> Wrie cheque </TITLE>
    <STYLE>
        BODY {
            FONT-FAMILY: cambria;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
        }

        table, th, td, tr {
            border: 1px solid black;
            text-align: left;
            padding: 5px;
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

        .button2 {
            background-color: #008CBA;
        }

        /* Blue */
        .button3 {
            background-color: #f44336;
        }

        /* Red */
        .button4 {
            background-color: #e7e7e7;
            color: black;
        }

        /* Gray */
        .button5 {
            background-color: #555555;
        }

        /* Black */
        .button:hover {
            opacity: 0.6;
        }

        .button:active {
            position: relative;
            top: -2px;
            left: 2px;
        }
    </STYLE>
    <style type="text/css">
        /* @page {


            size: A4;
          }

          @media (max-width: 3in) {
            @page {
              size: A4;
            }
          }*/
    </style>

    <script>
        function printdoc() {
//         var res1=json.stringify($res1);
//        alert('dsd');
//        console.log(<?php // echo $res1?>);

//        var arr_res= new array();
//      arr_res = JSON.stringify(<?php $res1?>);
//      arr_res = <?php // $res1['serialNo'] ;?>
//      alert(arr_res);

            document.getElementById("link").src = "<?php ?>";
            // window.location.href = "<?php //echo site_url('Invoice_control/savePrintedData'); ?>";
            var x = window.document.getElementById("print").innerHTML;
            var body = document.body.innerHTML;
            document.body.innerHTML = x;
            window.print();
            document.body.innerHTML = body;
//     $.ajax({
//            url: '<?php// echo site_url("Invoice_control/add"); ?>',
//                    type: 'POST',
//                    data: {
//                    // "id": id,
//
//                    },
//                    success: function (data) {
//                    });
//                    //                                //                    getRate();
//            }
//    
            // window.location.href = "<?php //echo site_url('Invoice_control/add'); ?>";
            // x.print();
            //window.location.href = "<?php //echo site_url('Invoice_control/add'); ?>";
        }


        //  function saveafterprintdata() {
        //                            var id = document.getElementById("saveafterprint").value;
        //                            if (id !== '') {
        ////                                alert(id);
        //                                $.ajax({
        //                                    url: '<?php //echo site_url("Invoice_control/add"); ?>',
        //                                    type: 'POST',
        //                                    data: {
        //                                        "id": id,
        //
        //                                    },
        //                                    success: function (data) {
        //                                        var json_value = JSON.parse(data);
        //                                      console.log(json_value);
        //
        //                                        document.getElementById('serialNo').value = json_value[0]['serialNo'];
        //                                        document.getElementById('date').value = json_value[0]['date'];
        ////
        ////                                        document.getElementById('Address').value = json_value[0]['Address'];
        ////                                        document.getElementById('email').value = json_value[0]['email'];
        ////                                        document.getElementById('pms').value = json_value[0]['pms'];
        ////                                        document.getElementById('tas').value = json_value[0]['tas'];
        ////                                        document.getElementById('qbl_erp_b').value = json_value[0]['qbl_erp_b'];
        ////                                        document.getElementById('qbl_erp_p').value = json_value[0]['qbl_erp_p'];
        ////                                        document.getElementById('qbl_erp_s').value = json_value[0]['qbl_erp_s'];
        ////                                        document.getElementById('qbl_oas_b').value = json_value[0]['qbl_oas_b'];
        ////                                        document.getElementById('qbl_oas_s').value = json_value[0]['qbl_oas_s'];
        ////                                        document.getElementById('qbl_oas_p').value = json_value[0]['qbl_oas_p'];
        ////                                        document.getElementById('qbl_sms').value = json_value[0]['qbl_sms'];
        ////                                        document.getElementById('qbl_ops').value = json_value[0]['qbl_ops'];
        ////                                        document.getElementById('qbl_fsm').value = json_value[0]['qbl_fsm'];
        ////                                        document.getElementById('qbl_pos').value = json_value[0]['qbl_pos'];
        ////                                        document.getElementById('qbl_ppc').value = json_value[0]['qbl_ppc'];
        ////                                        document.getElementById('qbl_lms').value = json_value[0]['qbl_lms'];
        ////                                        document.getElementById('qbl_fam').value = json_value[0]['qbl_fam'];
        ////                                        document.getElementById('qbl_hrm').value = json_value[0]['qbl_hrm'];
        ////                                        document.getElementById('qbl_hms').value = json_value[0]['qbl_hms'];
        ////                                        document.getElementById('qbl_rpm').value = json_value[0]['qbl_rpm'];
        ////                                        document.getElementById('qbl_cms').value = json_value[0]['qbl_cms'];
        //
        //
        ////                                         document.getElementById('select').value = json_value[0]['tas'];
        ////                                        var txtNetDu = json_value[0][0]['due'];
        ////                                        var dys = parseInt(txtNetDu);
        ////                                        if (dys == '' || dys <= 0) {
        ////
        ////                                        } else {
        ////                                            addDays(date, dys);
        ////                                        }
        //
        //                                    }
        //                                });
        //                                //                    getRate();
        //                            }
        //                        }
    </script>
</Head>

<?php // echo '<pre>' .  $_SESSION['pass_data']['rate'] . '</pre>';  ?>
<?php // echo '<pre>' ;

// print_r($_SESSION['pass_data']['res1']);


//  echo '</pre>';  ?>


<?php //$gg=$res1['serialNo']; ?>
<!--<form id="your_form" action="Invoice_control/add" method="post">-->


<!--<BODY onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';} ?>">//-->
<?php //if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';} ?>
<!--  <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>//-->
<input type="submit" id="saveafterprint" style="  background-color: #4CAF50; border: none;
    color:white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;" value="Print" onClick="printdoc();">
<div id="print" style="width:1000px;  height:1500px;margin-left:5px">
    <div id="content" class="content" style="max-width:595px;margin:auto;width:120%;">
        <iframe id="link" name="link" style="display:none;"></iframe>

        <!--<center><img src="<?php echo base_url(); ?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>-->
        <center><h1><?php echo $header[0]->comName; ?></h1></center>
        <center><p><?php echo $header[0]->address; ?>
                Tel.<?php echo $header[0]->phone . " " . "Fax:" . $header[0]->fax; ?><br/>
                E-mail: <?php echo $header[0]->email; ?></p></center>
        <?php if ($head['typ'] == 'petty') { ?>
            <center><h3>PETTY CASH VOUCHER </h3></center>
        <?php } else { ?>
            <center><h3>PAYMENT VOUCHER </h3></center>
        <?php } ?>
        <b>
            <hr>
            </hr><b>
                <!--<p><b>====================================================================================<b></p>-->
                <!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
                        -->
                <div class="col-md-12">
                    <div class="col-md-6">
                        <div style="clear:both;"></div>
                        <TABLE style="border:solid white;float:left;font-size:12px ">
                            <thead>
                            <tr>
                                <th style="front-size:10px;width:1500px;border:solid white;text-align:left;">
                                    Voucher No:<?php echo "  " . $head['SerialNo']; ?><br><br>
                                    Pay To:&nbsp;<?php echo $head['payTo']; ?><br><br>
                                </th>
                                <th style="front-size:10px;border:solid white;width:2500px"></TH>
                                <th style="border:solid white;font-size:12px;text-align: left;width:1000px" id="date">
                                    <span style="padding-left: 51px;">Date:</span>&nbsp;&nbsp;<?php echo $head['Date']; ?><br>
                                    <span style="padding-left: 39px;">Che.No:</span>&nbsp;&nbsp;<?php echo $head['Cheque_No']; ?><br>
                                    <span style="padding-left: 49px;">Bank:</span>&nbsp;&nbsp;<?php echo $head['Acc_Name']; ?><br>
                                    <span style="padding-left: 10px;">Realize&nbsp;Date:</span>&nbsp;&nbsp;<?php echo $head['Cheque_Date']; ?>
                                </th>
                                <td style="border:solid white;font-size:12px;width:100px" id="serialNo"></td>
                            </tr>
                            <tr style="border:solid white;font-size:12px;">
                                <td  colspan="3" style="border:solid white;font-size:12px;width:1000px;">
                                    Paid a sum of <?php echo $number . " " . "" ?>
                                </td>
                            </tr>
                            </thead>
                        </TABLE>

                        <p></p>
                    </div>

                    <div class="col-md-8">
                        <table style="width:100%;height:30px;float:left">
<!--                            <tr style="border:solid white;">-->
<!--                                <td style="font-size: 12px"> Paid a sum of --><?php //echo $number . " " . "" ?><!--</td>-->
<!--                            </tr>-->
                            <tr style="border:solid white;">
                                <td style="font-size: 12px"> TO</td>
                            </tr>
                        </table>
                        <table style="width:98%;height:30px;float:right">
                            <tr style="width:120%;height:30px;">
                                <td style="width:75%;border:none;font-size:12px;padding-left: 0">
                                    <?php echo $head['payTo']; ?> </td>
                                <td style="width:25%;border:none;font-size: 12px"><?php echo number_format((double)$head['Amount'], 2); ?></td>
                            </tr>
                        </table>
                        </p>
                        <TABLE style="border:solid white;float:left;font-size:12px;">
                            <thead>
                            <tr>
                                <td style="border:solid white;font-size:12px;">
                                    Towards <?php echo $head['payTo']; ?></td>
                            </tr>
                            <tr>
                            </thead>
                        </TABLE>
                    </div><div>
                    </div>
                    <div style="clear:both;"></div>
                </div>

                <div style="clear:both;"></div>
                <br/>
                <TABLE id="tbl1" style="height:20px;width:33%; float:left; font-size:10px;border:white">
                    <thead>
                    </thead>
                    <?php if ($head['typ'] == 'petty') { ?>
                        <tr style="border:white">
                            <td style="border:white">Cheque Amount</td>
                            <td style="border:white;text-align: right"><?php echo number_format((double)0, 2); ?></td>
                        </tr>
                        <tr style="border:white">
                            <td style="border:white">Cash Amount</td>
                            <td style="border:white;text-align: right"><?php echo number_format((double)$head['Amount'], 2); ?></td>
                        </tr>

                    <?php } else { ?>
                        <tr style="border:white">
                            <td style="border:white">Cheque Amount</td>
                            <td style="border:white;text-align: right"><?php echo number_format((double)$head['Amount'], 2); ?></td>
                        </tr>
                        <tr style="border:white">
                            <td style="border:white">Cash Amount</td>
                            <td style="border:white;text-align: right"><?php echo number_format((double)0, 2); ?></td>
                        </tr>

                    <?php } ?>
                    <tr style="border:white">
                        <td style="border:white">Credit Card Amount</td>
                        <td style="border:white;text-align: right"><?php echo number_format((double)0, 2); ?></td>
                    </tr>
                    <tr style="border:white">
                        <td style="border:white">Third Party Cheques</td>
                        <td style="border:white;text-align: right"><?php echo number_format((double)0, 2); ?> </td>
                    </tr>
                    <tr style="border:white">
                        <td style="border:white">Discount</td>
                        <td style="border:white;text-align: right"><?php echo number_format((double)0, 2); ?></td>
                    </tr>
                    <tr style=""><b>
                            <td style="border:white;"></td>
                            <td style="border:white;text-align: right;font-size:12px">
                                <b><?php echo number_format((double)$head['Amount'], 2); ?></b></td>
                        </b></tr>
                </table>


                </br>
                <TABLE id="itemlist" style="height:20px;width:65%; float:right; ">
                    <thead>
                    <tr>
                        <?php if ($head['typ'] == 'petty') { ?>
<!--                            <th style="font-size:12px;font-weight:bold;text-align:center;width:15%;">Voucher.no</TH>-->
                            <th style="font-weight:bold;font-size:12px;text-align:center;width:30%">Description</th>
                        <?php } else { ?>
<!--                            <th style="font-size:12px;font-weight:bold;text-align:center;width:15%;">Account</TH>-->
                            <th style="font-weight:bold;font-size:12px;text-align:center;width:30%"> Description</TH>
                        <?php } ?>
                        <th style="font-weight:bold;font-size:12px;text-align:center;width:6%;text-align:center;">
                            Amount
                        </th>
                    </tr>
                    </thead>

                    <TBODY style="height:20px;overflow:hidden;">
                    <?php
                    $rowCount = $ex[0]['rowCount'] - 1;
                    for($i = 0; $i < $rowCount; $i++) {
                        ?>
                        <tr>
<!--                        <td style=" font-size:12px--><?php ////echo $style;
//                        ?><!--">-->
<!--                            --><?php //echo $ex[$i]['account_se'];//echo $res2[$i]['0_item_code'];
//                            ?>
<!--                        </td>-->
                        <td style="font-size:12px<?php //echo $style;
                        ?>">
                            <?php echo $ex[$i]['Memo'];//echo    $res2[$i]['1_des'];
                            ?>
                        </td>
                        <td style="font-size:12px">
                        <?php echo number_format((double)$ex[$i]['Amount'], 2);//echo    $res2[$i]['1_des'];
                        ?>
                        </td>
                        </tr>
                        <?php
                        if($i==3){
                            break;
                        }
                    }
                    ?>

                    <?php //$amount=$res2[$i]['4_amount']; ?>
<!--                    <td style="text-align:right;font-size:12px--><?php ////echo $style;?><!--">-->
<!--                        --><?php //echo $head['Cheque_Date'];//if($amount!=Null){echo number_format((double)$amount,2); }?>
<!--                    </td>-->
                    <!--                           <?php //$disc=$res2[$i]['6_discount']; ?>
                <td style="text-align:right;<?php //echo $style;?>">
                    <?php //if($disc!=null){ echo  number_format((double)$disc ,2);} ?>
                </td>
                    <td style="text-align:right;<?php // echo $style;?>">
                   <?php // echo   $res2[$i]['6_discount'].".00";   ?>
                </td>
                    
                       <td style="text-align:right;<?php //echo $style;?>">
                    <?php //if($netvalue!=null){echo number_format((double)$netvalue,2);} ?>
                </td>-->
                    </TBODY>
                </TABLE>

                <!--hfjghfjgh-->


                <div style="clear:both;"></div>
                <br><br>
                <div class="col-lg-12">

                </div>
                <table class="fixed" id="itemlist" style="align:right">
                    <thead>
                    <tr>
                        <td style="border:solid white;font-size:12px;" width="140px"><p>
                                ...................................................</br>
                            <center>Prepared By</center>
                            </p></td>
                        <td style="border:solid white;" width="40px"><p style="font-color:white"></td>
                        <td style="border:solid white;font-size:12px;" width="140px"><p>
                                ...................................................</br>
                            <center>Checked By</center>
                            </p></td>
                        <td style="border:solid white;font-size:12px; align:right" width="40px"></td>
                        <td style="border:solid white;font-size:12px;" width="140px"><p>
                                ...................................................</br>
                            <center>Authorized Signature</center>
                            </p></td>
                        <td style="border:solid white;font-size:12px; align:right" width="40px"></td>
                        <div style="align:right">
                            <td style="align:right;border:solid white;font-size:12px; " width="140px"><p
                                        style="align:right">
                                    ...................................................</br>
                                <center>Receipient Signature</center>
                                </p></td>

                    </thead>
                </table>
                </br>
                <!--<center><b>"This is a computer generated invoice and does not require any stamp or signature"</b></center>
                <br/><br/>
                <center>Cheque should be drawn in favour of "QB LANKA (PVT) LTD" & Crossed A/C Payee Only. Any disputed on the contents of the invoice should be communicated.</center>-->


    </div>
<!--    --><?php //print_r($ex);
//    echo $ex[0]['account_se'];
//    ?>
    <!--</form>-->
    </BODY>
    <script>
        function printIt() {
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
    </script>
</div>
</html>
