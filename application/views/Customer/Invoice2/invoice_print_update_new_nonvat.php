<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    <?php // $gg['res']=$res1; ?>
    <TITLE> Credit sales invoice </TITLE>
    <STYLE>
        BODY{
            FONT-FAMILY:cambria;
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
            //         var res1=json.stringify($res1);
            //        alert('dsd');
            //        console.log(<?php // echo $res1  ?>);

            //        var arr_res= new array();
            //      arr_res = JSON.stringify(<?php $res1 ?>);
            //      arr_res = <?php // $res1['serialNo'] ;  ?>
            //      alert(arr_res);
            //  window.print();
//              window.location.href = "<?php // echo site_url('Invoice_control/updatePrintedData'); ?>";
            document.getElementById("link").src = "<?php ?>";
//               document.getElementById("link").src = "<?php //echo site_url('Invoice_control/updatePrintedData'); ?>";
            var x = window.document.getElementById("print").innerHTML;
            var body = document.body.innerHTML;
            document.body.innerHTML = x;
            window.print();
            document.body.innerHTML = body;
//                return false
            // window.location.href = "<?php //echo site_url('Invoice_control/add');   ?>";
            // x.print();
            //window.location.href = "<?php //echo site_url('Invoice_control/add');   ?>";
        }


        //  function saveafterprintdata() {
        //                            var id = document.getElementById("saveafterprint").value;
        //                            if (id !== '') {
        ////                                alert(id);
        //                                $.ajax({
        //                                    url: '<?php //echo site_url("Invoice_control/add");   ?>',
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

<?php // echo '<pre>' .  $_SESSION['pass_data']['rate'] . '</pre>';   ?>
<?php
// echo '<pre>' ;
// print_r($_SESSION['pass_data']['res1']);
//  echo '</pre>';
?>


<?php //$gg=$res1['serialNo'];  ?>
<!--<form id="your_form" action="Invoice_control/add" method="post">-->


<!--<BODY onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';}   ?>">//-->
<?php //if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';}  ?>
<!--  <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>//-->
<input type="button" id="saveafterprint" style="  background-color: #4CAF50; border: none;
           color:white;
           padding: 15px 32px;
           text-align: center;
           text-decoration: none;
           display: inline-block;
           font-size: 16px;
           margin: 4px 2px;
           cursor: pointer;"  value="Print" onClick="printdoc();">
<div id="print" style= "width:1000px;  height:1500px;margin-left:5px">
    <div id="content" class="content" style="max-width:661px;margin:auto;width:120%;">
        <iframe id="link" name="link" style="display:none;"></iframe>

        <!--<iframe id="link" style="display:none"> </iframe>-->
        <!--<center><img src="<?php echo base_url(); ?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>-->
        <!--        <center><h1>--><?php //echo $header[0]->comName;?><!--</h1></center>-->
        <!--        <center><p>--><?php //echo $header[0]->address;?><!-- Tel.--><?php //echo $header[0]->phone." "."Fax:".$header[0]->fax;?><!--<br/>-->
        <!--                E-mail: --><?php //echo $header[0]->email;?><!--</p></center>-->
        <!---->
        <!--        <center><h3> CREDIT SALES INVOICE</h3></center>-->
        <!---->
        <!--        <b><hr> </hr><b>-->
        <!--<p><b>====================================================================================<b></p>-->
        <!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
        -->

        </br> </br> </br> </br> </br> </br></br> </br> </br> </br> </br> </br>
        <center><h2><u> NON TAX INVOICE</u></h2></center>

        <div class="col-md-12">
            <div class="col-md-6">
                <div style="clear:both;"></div>
                <TABLE style="border:1px solid black;float:right;font-size:12px "><thead>
                    <tr><th bgcolor=" #50ba96" style="front-size:10px;width: 100px;height: 25px;">Date </TH>


                        <td style="border:1px solid black;font-size:12px;width: 109px;height: 25px;" id="serialNo"><?php echo $res1['date']; ?></td>
                    </tr>
                    <tr style="border:1px solid black;font-size:12px;height: 25px;">
                        <th bgcolor=" #50ba96" style="front-size:10px;width: 100px;height: 25px;">Job No </TH>
                        <td style="1px solid black;font-size:12px;width: 109px;height: 25px;" id="date"><?php //echo $res1['date']; ?></td></tr>
                    <tr style="border:1px solid black;font-size:12px;">
                        <th bgcolor=" #50ba96" style="front-size:10px;width: 100px;height: 25px;">D/No </TH>
                        <td style="border:1px solid black;font-size:12px;width: 109px;height: 25px;" id="date"><?php //echo $res1['date']; ?></td></tr>
                    <tr style="border:1px solid black;font-size:12px;">
                        <th bgcolor=" #50ba96" style="front-size:10px;width: 100px;height: 25px;">Invoice No </TH>
                        <td style="border:1px solid black;font-size:12px;width: 109px;height: 25px;" id="date"><?php echo $res1['serialNo']; ?></td></tr>


                    </thead>
                </TABLE> </div>


            <div class="col-md-8">
                <TABLE style="border: 1px solid black;float:left;font-size:12px;width: 341px;height: 105px;"><thead>
                    <tr  >

                        <td bgcolor=" #50ba96 " style="border:1px solid black;font-size:12px;text-align: center"><?php echo $res1['cusName']; ?></td>
                    </tr>


                    </thead>
                </TABLE>

            </div>
        </div>
        <br>
        </br></br>

        <div style="clear:both;">
            <?php if(!empty($res1['memo'])){?>
                <table style="border:solid white;font-size:12px;">     <td ><b>Memo:</b>

                        <?php echo $res1['memo']; ?>

                    </td></table>
            <?php } ?>
        </div><br/>

        <table style="width:100%;font-size:12px;">
            <tr >

                <th bgcolor=" #50ba96" style="width:5%"><center>Qty</center></th>
                <th bgcolor=" #50ba96" style="width: 358px;"><center>Description</center></th>
                <th bgcolor=" #50ba96" style="width: 76px;"><center>Rate</center></th>
                <th colspan="2" bgcolor=" #50ba96" style="width: 76px;"><center>Amount</center></th>


            </tr>

            <?php
            $d = sizeof($res3);
            for ($i = 0; $i < $d; $i++) {
                if(!empty($_SESSION['save_update_data']['res3'][$i]['0_item_code'])){
                    if ($i == count($res3)) {
                        $style = "";
                    } else {
                        $style = "border-bottom:1px solid#FFF;";
                    }




                    $cost=explode('.',$res3[$i]['7_sub_tot']);
                    if(isset($cost[0]))
                        $totrs+=(double)$cost[0];
                    if(isset($cost[1]))
                        $totct+=(double)$cost[1];



                    ?>
                    <tr style="border-bottom:white;<?php echo $style; ?>" >

                        <td style="align:left;<?php echo $style; ?>" ><center><?php echo $_SESSION['save_update_data']['res3'][$i]['2_qty']; ?></center></td>
                        <td style="align:left;<?php echo $style; ?>" ><?php echo $_SESSION['save_update_data']['res3'][$i]['1_des'] ?></td>
                        <td style="text-align:right;<?php echo $style; ?>" ><?php echo number_format((double) $_SESSION['save_update_data']['res3'][$i]['3_rate'], 2); ?></td>

                        <td style="text-align:right;<?php echo $style; ?>"><?php if(isset($cost[0])) echo number_format((double) $cost[0]);?> </td>
                        <td style="text-align:right;width: 23px;;<?php echo $style; ?>"><?php if(isset($cost[1])) {echo $cost[1];}else {echo '00';} ?> </td>

                    </tr> <?php

                }}
            if (count($res3) < 20) {
                for ($i = 0; $i < (20 - count($res3)); $i++) {
                    ?>
                    <tr style="border-bottom:1px solid white;<?php
                    if ($i != (19 - count($res3))) {
                        echo 'border-bottom:1px solid white;';
                    }
                    ?>" >

                        <td style="border-bottom:1px solid white;<?php
                        if ($i != (19 - count($res3))) {
                            echo 'border-bottom:1px solid white;';
                        }
                        ?>" ></td>
                        <td style="border-bottom:1px solid white;<?php
                        if ($i != (19 - count($res3))) {
                            echo 'border-bottom:1px solid white;';
                        }
                        ?>" ><center></center></td>
                        <td style="text-align:right;border-bottom:1px solid white;<?php
                        if ($i != (19 - count($res3))) {
                            echo 'border-bottom:1px solid white;';
                        }
                        ?>" ></td>
                        <td style="text-align:right;border-bottom:1px solid white;<?php
                        if ($i != (19 - count($res3))) {
                            echo 'border-bottom:1px solid white;';
                        }
                        ?>" ></td>

                        <td style="text-align:right;width: 23px;border-bottom:1px solid white;<?php
                        if ($i != (19 - count($res3))) {
                            echo 'border-bottom:1px solid white;';
                        }
                        ?>"></td>

                    </tr>
                    <?php
                }}

            ?>

            <tr style="border-top: 1px solid white">
                <td style="border-top: 1px solid white"></td>
                <td style="border-top: 1px solid white;text-align: center"><b>"DIGIMAX CALANDER STAND 2018"</b></td>
                <td style="border-top: 1px solid white"></td>
                <td style="border-top: 1px solid white"></td>
                <td style="border-top: 1px solid white"></td>
            </tr>

            <tr style="border:1px solid white;">

                <td colspan="3" style="border:1px solid black;text-align: right">TOTAL </td>
                <td style="text-align:right;border:1px solid black;"><b><?php echo number_format((double)$totrs ); ?></b></td>
                <td style="border :1px solid black;width: 23px;"><?php if(isset($totct)) {echo $totct;}else{echo '00';}; ?> </td>
            </tr>


        </table>


        <p style="font-size: 14px;"><b>Terms:-</b></p>
        <p style="margin-top: -13px;font-size: 14px;"><b>Important</b></p>
        <p style="margin-top: -10px;
font-size: 14px;">Cheque shouls bedrawn  in favor of <i><b>"PRINT FINISH (PVT) LTD"</b></i> and crossed </br><i><b>"ACCOUNT PAYEE ONLY"</b></i>. Any dispute on the contents of the invoice should be </br>
            communicated to print Finish (Pvt) Ltd.in writing within 30 days of the invoice date.</br>Delayed payment will be subjected to an interest payment at 2% per month</p>



        <div style="clear:both;"></div><br><br>
        <div class="col-lg-12">

        </div>
        <table class="fixed" id="itemlist"   style="align:right"><thead>
            <tr >
                <td style="border:solid white;font-size:12px;" width="140px"><p>..........................................</br>Prepared By</p></td>
                <td style="border:solid white;" width="60px"><p style="font-color:white"></td>
                <td style="border:solid white;font-size:12px;" width="140px"><p>..........................................</br>Checked By</p></td>
                <td style="border:solid white;" width="50px"><p style="font-color:white"></td>
                <td style="border:solid white;font-size:12px;" width="170px"><p>........................................</br>Authorized By</p></td>
                <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
                <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">..........................................</br>Customer Signature</p></td>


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