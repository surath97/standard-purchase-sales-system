<html>
<head>
    <title>
        AP Aging Details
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
                    <h2 style="margin-left: 60px;">AP Aging Details </h2>
                </center>
            </div>
        </table>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="box-body">
                    <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered" id="dtt">
                        <thead>
                        <tr>
                            <th style="text-align: center" ></th>
                            <th style="text-align: center" >Type</th>
                            <th style="text-align: center" >Date</th>
                            <th style="text-align: center" >Number</th>
                            <th style="text-align: center" >Site</th>
                            <th style="text-align: center" >Class</th>
                            <th style="text-align: center" >Name</th>
                            <th style="text-align: center" >Terms</th>
                            <th style="text-align: center" >Due Date</th>
                            <th style="text-align: center" >Aging</th>
                            <th style="text-align: center" >Open Balance</th>
<!--                            <th style="text-align: center" >Action</th>-->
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



                        foreach($table_data as $row){

                            if($row->debit!=0){
                                $base_amount    =   $row->debit * -1;
                            }else{
                                $base_amount    =   $row->credit;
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


                                if($aging<1){
                                    $data_1[$inc_1]['type']=$row->type;
                                    $data_1[$inc_1]['date']=$row->date;
                                    $data_1[$inc_1]['serialNo']=$row->serialNo;
                                    $data_1[$inc_1]['cusName']=$row->cusName;
                                    $data_1[$inc_1]['class']=$row->class;
                                    $data_1[$inc_1]['site']=$row->site;
                                    $data_1[$inc_1]['aging']=$aging;
                                    $data_1[$inc_1]['due_date']=$due_date;
                                    $data_1[$inc_1]['terms']="";
                                    $data_1[$inc_1]['base_amount']=$base_amount;
                                    $inc_1++;
                                }else if($aging<31){
                                    $data_2[$inc_2]['type']=$row->type;
                                    $data_2[$inc_2]['date']=$row->date;
                                    $data_2[$inc_2]['serialNo']=$row->serialNo;
                                    $data_2[$inc_2]['cusName']=$row->cusName;
                                    $data_2[$inc_2]['class']=$row->class;
                                    $data_2[$inc_2]['site']=$row->site;
                                    $data_2[$inc_2]['aging']=$aging;
                                    $data_2[$inc_2]['due_date']=$due_date;
                                    $data_2[$inc_2]['terms']="";
                                    $data_2[$inc_2]['base_amount']=$base_amount;
                                    $inc_2++;
                                }else if($aging<61){
                                    $data_3[$inc_3]['type']=$row->type;
                                    $data_3[$inc_3]['date']=$row->date;
                                    $data_3[$inc_3]['serialNo']=$row->serialNo;
                                    $data_3[$inc_3]['cusName']=$row->cusName;
                                    $data_3[$inc_3]['class']=$row->class;
                                    $data_3[$inc_3]['site']=$row->site;
                                    $data_3[$inc_3]['aging']=$aging;
                                    $data_3[$inc_3]['due_date']=$due_date;
                                    $data_3[$inc_3]['terms']="";
                                    $data_3[$inc_3]['base_amount']=$base_amount;
                                    $inc_3++;
                                }else if($aging<91){
                                    $data_4[$inc_4]['type']=$row->type;
                                    $data_4[$inc_4]['date']=$row->date;
                                    $data_4[$inc_4]['serialNo']=$row->serialNo;
                                    $data_4[$inc_4]['cusName']=$row->cusName;
                                    $data_4[$inc_4]['class']=$row->class;
                                    $data_4[$inc_4]['site']=$row->site;
                                    $data_4[$inc_4]['aging']=$aging;
                                    $data_4[$inc_4]['due_date']=$due_date;
                                    $data_4[$inc_4]['terms']="";
                                    $data_4[$inc_4]['base_amount']=$base_amount;
                                    $inc_4++;
                                }else{
                                    $data_5[$inc_5]['type']=$row->type;
                                    $data_5[$inc_5]['date']=$row->date;
                                    $data_5[$inc_5]['serialNo']=$row->serialNo;
                                    $data_5[$inc_5]['cusName']=$row->cusName;
                                    $data_5[$inc_5]['class']=$row->class;
                                    $data_5[$inc_5]['site']=$row->site;
                                    $data_5[$inc_5]['aging']=$aging;
                                    $data_5[$inc_5]['due_date']=$due_date;
                                    $data_5[$inc_5]['terms']="";
                                    $data_5[$inc_5]['base_amount']=$base_amount;
                                    $inc_5++;
                                }
                            }
                        }

                        $v=0;
                        $prev   =   "";
                        $prev   =   "";
                        ?>

                        <?php if(count($data_1)>0){?>
                            <tr>
                                <td style="text-align: center" ><b>Current</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                            <?php
                            $sub_total  =   0;
                            foreach($data_1 as $row){?>

                                <tr>
                                    <td style="text-align: center" ></td>
                                    <td style="text-align: center" ><?php echo $row['type'];?></td>
                                    <td style="text-align: center" ><?php echo $row['date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['serialNo'];?></td>
                                    <td style="text-align: center" ><?php echo $row['site'];?></td>
                                    <td style="text-align: center" ><?php echo $row['class'];?></td>
                                    <td style="text-align: center" ><?php echo $row['cusName'];?></td>
                                    <td style="text-align: center" ><?php echo $row['terms'];?></td>
                                    <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['aging'];?></td>
                                    <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
<!--                                    <td style="text-align: center" >-->
<!--                                        <form-->
<!--                                            action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--"-->
<!--                                            method="post" target="_blank">-->
<!--                                            <input type="hidden" name="view_report" value="view_report">-->
<!--                                            <input type="hidden" name="dates" value="All">-->
<!--                                            <input type="hidden" name="from" value="--><?php //echo $from; ?><!--">-->
<!--                                            <input type="hidden" name="to" value="--><?php //echo $to; ?><!--">-->
<!--                                            <input type="hidden" name="type"-->
<!--                                                   value="--><?php //echo $row['type'];?><!--">-->
<!--                                            <input type="hidden" name="serialNo"-->
<!--                                                   value="--><?php //echo $row['serialNo'];?><!--">-->
<!--                                            <input type="hidden" name="filter"-->
<!--                                                   value="--><?php //// echo $t_data->accountSubName;
//                                                   ?><!--">-->
<!--                                            <button type="submit"-->
<!--                                                    class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                        </form>-->
<!--                                    </td>-->
                                </tr>


                                <?php
                                $sub_total+=$row['base_amount'];
                            }
                            ?>

                            <tr>
                                <td style="text-align: center" ><b>Total Current</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: right" ><b><?php echo number_format($sub_total,2);?></b></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                        <?php } ?>


                        <!-- ONE TO THIRTY -->
                        <?php if(count($data_2)>0){?>
                            <tr>
                                <td style="text-align: center" ><b>1 - 30</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                            <?php
                            $sub_total  =   0;
                            foreach($data_2 as $row){?>

                                <tr>
                                    <td style="text-align: center" ></td>
                                    <td style="text-align: center" ><?php echo $row['type'];?></td>
                                    <td style="text-align: center" ><?php echo $row['date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['serialNo'];?></td>
                                    <td style="text-align: center" ><?php echo $row['site'];?></td>
                                    <td style="text-align: center" ><?php echo $row['class'];?></td>
                                    <td style="text-align: center" ><?php echo $row['cusName'];?></td>
                                    <td style="text-align: center" ><?php echo $row['terms'];?></td>
                                    <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['aging'];?></td>
                                    <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
<!--                                    <td style="text-align: center" >-->
<!--                                        <form-->
<!--                                            action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--"-->
<!--                                            method="post" target="_blank">-->
<!--                                            <input type="hidden" name="view_report" value="view_report">-->
<!--                                            <input type="hidden" name="dates" value="All">-->
<!--                                            <input type="hidden" name="from" value="--><?php //echo $from; ?><!--">-->
<!--                                            <input type="hidden" name="to" value="--><?php //echo $to; ?><!--">-->
<!--                                            <input type="hidden" name="type"-->
<!--                                                   value="--><?php //echo $row['type'];?><!--">-->
<!--                                            <input type="hidden" name="serialNo"-->
<!--                                                   value="--><?php //echo $row['serialNo'];?><!--">-->
<!--                                            <input type="hidden" name="filter"-->
<!--                                                   value="--><?php //// echo $t_data->accountSubName;
//                                                   ?><!--">-->
<!--                                            <button type="submit"-->
<!--                                                    class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                        </form>-->
<!--                                    </td>-->
                                </tr>


                                <?php
                                $sub_total+=$row['base_amount'];
                            }
                            ?>

                            <tr>
                                <td style="text-align: center" ><b>Total 1 - 30</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: right" ><b><?php echo number_format($sub_total,2);?></b></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                        <?php } ?>
                        <!-- THIRTY TO SIXTY -->
                        <?php if(count($data_3)>0){?>
                            <tr>
                                <td style="text-align: center" ><b>31 - 60</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                            <?php
                            $sub_total  =   0;
                            foreach($data_3 as $row){?>

                                <tr>
                                    <td style="text-align: center" ></td>
                                    <td style="text-align: center" ><?php echo $row['type'];?></td>
                                    <td style="text-align: center" ><?php echo $row['date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['serialNo'];?></td>
                                    <td style="text-align: center" ><?php echo $row['site'];?></td>
                                    <td style="text-align: center" ><?php echo $row['class'];?></td>
                                    <td style="text-align: center" ><?php echo $row['cusName'];?></td>
                                    <td style="text-align: center" ><?php echo $row['terms'];?></td>
                                    <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['aging'];?></td>
                                    <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
<!--                                    <td style="text-align: center" >-->
<!--                                        <form-->
<!--                                            action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--"-->
<!--                                            method="post" target="_blank">-->
<!--                                            <input type="hidden" name="view_report" value="view_report">-->
<!--                                            <input type="hidden" name="dates" value="All">-->
<!--                                            <input type="hidden" name="from" value="--><?php //echo $from; ?><!--">-->
<!--                                            <input type="hidden" name="to" value="--><?php //echo $to; ?><!--">-->
<!--                                            <input type="hidden" name="type"-->
<!--                                                   value="--><?php //echo $row['type'];?><!--">-->
<!--                                            <input type="hidden" name="serialNo"-->
<!--                                                   value="--><?php //echo $row['serialNo'];?><!--">-->
<!--                                            <input type="hidden" name="filter"-->
<!--                                                   value="--><?php //// echo $t_data->accountSubName;
//                                                   ?><!--">-->
<!--                                            <button type="submit"-->
<!--                                                    class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                        </form>-->
<!--                                    </td>-->
                                </tr>


                                <?php
                                $sub_total+=$row['base_amount'];
                            }
                            ?>

                            <tr>
                                <td style="text-align: center" ><b>Total 31 - 60</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: right" ><b><?php echo number_format($sub_total,2);?></b></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                        <?php } ?>
                        <!-- SIXTY TO NINETY -->
                        <?php if(count($data_4)>0){?>
                            <tr>
                                <td style="text-align: center" ><b>61 - 90</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                            <?php
                            $sub_total  =   0;
                            foreach($data_4 as $row){?>

                                <tr>
                                    <td style="text-align: center" ></td>
                                    <td style="text-align: center" ><?php echo $row['type'];?></td>
                                    <td style="text-align: center" ><?php echo $row['date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['serialNo'];?></td>
                                    <td style="text-align: center" ><?php echo $row['site'];?></td>
                                    <td style="text-align: center" ><?php echo $row['class'];?></td>
                                    <td style="text-align: center" ><?php echo $row['cusName'];?></td>
                                    <td style="text-align: center" ><?php echo $row['terms'];?></td>
                                    <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['aging'];?></td>
                                    <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
<!--                                    <td style="text-align: center" >-->
<!--                                        <form-->
<!--                                            action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--"-->
<!--                                            method="post" target="_blank">-->
<!--                                            <input type="hidden" name="view_report" value="view_report">-->
<!--                                            <input type="hidden" name="dates" value="All">-->
<!--                                            <input type="hidden" name="from" value="--><?php //echo $from; ?><!--">-->
<!--                                            <input type="hidden" name="to" value="--><?php //echo $to; ?><!--">-->
<!--                                            <input type="hidden" name="type"-->
<!--                                                   value="--><?php //echo $row['type'];?><!--">-->
<!--                                            <input type="hidden" name="serialNo"-->
<!--                                                   value="--><?php //echo $row['serialNo'];?><!--">-->
<!--                                            <input type="hidden" name="filter"-->
<!--                                                   value="--><?php //// echo $t_data->accountSubName;
//                                                   ?><!--">-->
<!--                                            <button type="submit"-->
<!--                                                    class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                        </form>-->
<!--                                    </td>-->
                                </tr>


                                <?php
                                $sub_total+=$row['base_amount'];
                            }
                            ?>

                            <tr>
                                <td style="text-align: center" ><b>Total 61 - 90</b></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: right" ><b><?php echo number_format($sub_total,2);?></b></th>
<!--                                <td style="text-align: center" ></th>-->
                            </tr>

                        <?php } ?>


                        <!-- SIXTY TO NINETY -->
                        <?php if(count($data_5)>0){?>
                            <tr>
                                <td style="text-align: center" ><b>>90/b></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
                                <td style="text-align: center" ></th>
<!--                                <td style="text-align: center" ></th>-->
                            </tr>

                            <?php
                            $sub_total  =   0;
                            foreach($data_5 as $row){?>

                                <tr>
                                    <td style="text-align: center" ></td>
                                    <td style="text-align: center" ><?php echo $row['type'];?></td>
                                    <td style="text-align: center" ><?php echo $row['date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['serialNo'];?></td>
                                    <td style="text-align: center" ><?php echo $row['site'];?></td>
                                    <td style="text-align: center" ><?php echo $row['class'];?></td>
                                    <td style="text-align: center" ><?php echo $row['cusName'];?></td>
                                    <td style="text-align: center" ><?php echo $row['terms'];?></td>
                                    <td style="text-align: center" ><?php echo $row['due_date'];?></td>
                                    <td style="text-align: center" ><?php echo $row['aging'];?></td>
                                    <td style="text-align: right" ><?php echo number_format($row['base_amount'],2);?></td>
<!--                                    <td style="text-align: center" >-->
<!--                                        <form-->
<!--                                            action="--><?php //echo base_url('Transactionbyacc/selectview'); ?><!--"-->
<!--                                            method="post" target="_blank">-->
<!--                                            <input type="hidden" name="view_report" value="view_report">-->
<!--                                            <input type="hidden" name="dates" value="All">-->
<!--                                            <input type="hidden" name="from" value="--><?php //echo $from; ?><!--">-->
<!--                                            <input type="hidden" name="to" value="--><?php //echo $to; ?><!--">-->
<!--                                            <input type="hidden" name="type"-->
<!--                                                   value="--><?php //echo $row['type'];?><!--">-->
<!--                                            <input type="hidden" name="serialNo"-->
<!--                                                   value="--><?php //echo $row['serialNo'];?><!--">-->
<!--                                            <input type="hidden" name="filter"-->
<!--                                                   value="--><?php //// echo $t_data->accountSubName;
//                                                   ?><!--">-->
<!--                                            <button type="submit"-->
<!--                                                    class="btn btn-link fa fa-hand-o-up"></button>-->
<!--                                        </form>-->
<!--                                    </td>-->
                                </tr>


                                <?php
                                $sub_total+=$row['base_amount'];
                            }
                            ?>

                            <tr>
                                <td style="text-align: center" ><b>Total >90</b></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: center" ></td>
                                <td style="text-align: right" ><b><?php echo number_format($sub_total,2);?></b></td>
<!--                                <td style="text-align: center" ></td>-->
                            </tr>

                        <?php } ?>


                        <tr>
                            <td style="text-align: center" ><b>Final Total</b></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: center" ></td>
                            <td style="text-align: right" ><b><?php echo number_format($all_total,2);?></b></td>
<!--                            <td style="text-align: center" ></td>-->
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


