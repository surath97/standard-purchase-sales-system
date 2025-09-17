<html>
<head>
    <title>
        AR Aging Summary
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
                    <h2 style="margin-left: 60px;">AR Aging Summary </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered" id="dtt">
                        <thead>

                        <tr>
                            <th style="text-align: center" >Name</th>
                            <th style="text-align: center" >Current</th>
                            <th style="text-align: center" >1-30</th>
                            <th style="text-align: center" >31-60</th>
                            <th style="text-align: center" >61-90</th>
                            <th style="text-align: center" >>90</th>
                            <th style="text-align: center" >Total</th>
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

                        $data_1         =   array();
                        $data_2         =   array();
                        $data_3         =   array();
                        $data_4         =   array();
                        $data_5         =   array();

                        $inc_1          =   0;
                        $inc_2          =   0;
                        $inc_3          =   0;
                        $inc_4          =   0;
                        $inc_5          =   0;


                        $all_total      =   0;
                        $all_total1      =   0;
                        $all_total2      =   0;
                        $all_total3      =   0;
                        $all_total4      =   0;
                        $all_total5      =   0;

                        /*      echo "<pre>";
                              print_r($table_data);
                              echo "</pre>";
                              die();*/

                        foreach($table_data as $row){

                            if($row->debit!=0){
                                $base_amount    =   $row->debit ;
                            }else{
                                $base_amount    =   $row->credit* -1;
                            }

                            if($base_amount<>0){
                                $all_total+=$base_amount;
                                if(empty($row->due_date)){
                                    $due_date   =   $row->date;
                                }else{
                                    $due_date   =   $row->due_date;
                                }
                                $date1          =   date_create($due_date);
                                $date2          =   date_create($to);
                                $diff           =   date_diff($date1,$date2);
                                $aging          =   $diff->format("%a");

                                if(!isset($data_1[$row->cusName]['o_7'])){
                                    $data_1[$row->cusName]['o_7']=0;
                                }

                                if($aging<1){
                                    $data_1[$row->cusName]['cusName']=$row->cusName;
                                    if(!isset($data_1[$row->cusName]['o_1'])){
                                        $data_1[$row->cusName]['o_1']=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }else{
                                        $data_1[$row->cusName]['o_1']+=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }
                                    $all_total1+=$base_amount;
                                }else if($aging<31){
                                    $data_1[$row->cusName]['cusName']=$row->cusName;
                                    if(!isset($data_1[$row->cusName]['o_2'])){
                                        $data_1[$row->cusName]['o_2']=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }else{
                                        $data_1[$row->cusName]['o_2']+=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }
                                    $all_total2+=$base_amount;
                                }else if($aging<61){
                                    $data_1[$row->cusName]['cusName']=$row->cusName;
                                    if(!isset($data_1[$row->cusName]['o_3'])){
                                        $data_1[$row->cusName]['o_3']=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }else{
                                        $data_1[$row->cusName]['o_3']+=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }
                                    $all_total3+=$base_amount;
                                }else if($aging<91){
                                    $data_1[$row->cusName]['cusName']=$row->cusName;
                                    if(!isset($data_1[$row->cusName]['o_4'])){
                                        $data_1[$row->cusName]['o_4']=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }else{
                                        $data_1[$row->cusName]['o_4']+=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }
                                    $all_total4+=$base_amount;
                                }else{
                                    $data_1[$row->cusName]['cusName']=$row->cusName;
                                    if(!isset($data_1[$row->cusName]['o_5'])){
                                        $data_1[$row->cusName]['o_5']=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }else{
                                        $data_1[$row->cusName]['o_5']+=$base_amount;
                                        $data_1[$row->cusName]['o_7']+=$base_amount;
                                    }
                                    $all_total5+=$base_amount;
                                }
                            }
                        }

                        $v=0;
                        $prev   =   "";
                        $prev   =   "";
                        ?>

                        <?php
                        foreach($data_1 as $row){?>
                            <tr>
                                <td style="text-align: left" ><?php echo $row['cusName'];?></td>
                                <td style="text-align: right" ><?php echo number_format($row['o_1'],2);?></td>
                                <td style="text-align: right" ><?php echo number_format($row['o_2'],2);?></td>
                                <td style="text-align: right" ><?php echo number_format($row['o_3'],2);?></td>
                                <td style="text-align: right" ><?php echo number_format($row['o_4'],2);?></td>
                                <td style="text-align: right" ><?php echo number_format($row['o_5'],2);?></td>
                                <td style="text-align: right" ><?php echo number_format($row['o_7'],2);?></td>
                            </tr>

                            <?php

                        }
                        ?>


                        <tr>
                            <th style="text-align: left" ><b>Final Total</b></th>
                            <th style="text-align: right" ><b><?php echo number_format($all_total1,2);?></b></th>
                            <th style="text-align: right" ><b><?php echo number_format($all_total2,2);?></b></th>
                            <th style="text-align: right" ><b><?php echo number_format($all_total3,2);?></b></th>
                            <th style="text-align: right" ><b><?php echo number_format($all_total4,2);?></b></th>
                            <th style="text-align: right" ><b><?php echo number_format($all_total5,2);?></b></th>
                            <th style="text-align: right" ><b><?php echo number_format($all_total,2);?></b></th>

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


