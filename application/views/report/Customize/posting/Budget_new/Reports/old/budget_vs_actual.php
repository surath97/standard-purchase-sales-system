<div class="content-wrapper" id="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Budget Vs Actual
        </h1>
    </section>

    <section class="content">
        <div class="box col-sm-12 "  style="padding: 0px">


                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) { ?>
                        <h5 class=" box-title col-sm-11">
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        </h5>
                        <br>
                        <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                            <h5 class=" box-title col-sm-11">
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                            </h5>
                        <br>
                        <?php $this->session->set_flashdata("error_msg", "");
                    } ?>


                <?php if($form!="Report"){?>

                <div class="col-sm-3 budget_img "></div>
                <div class="col-sm-8">
                    <h3 style="font-weight: 300;">Budget Vs Actual</h3>
                    <form action="<?php echo base_url('Budget_con/submitForm');?>" method="post">
                        <div class="col-sm-6">
                        <div class="form-group">
                            <label class="label-control">Select Budget</label>
                            <br/>

                            <select name="budget" id="budget" class="form-control" required>
                                <option></option>
                                <?php
                                    foreach($saved_budgets as $row){
                                        echo "<option value='".$row->name."'>".$row->name.'</option>';
                                    }
                                ?>
                            </select>
                        </div>



                            <div class="form-group">
                                <br/>
                                <button type="submit" class="btn btn-primary btn-flat" name="budgetvsactual" value="budgetvsactual"><i class="fa fa-save"></i> View Report</button>
                            </div>
                        </div>
                    </form>
                </div>

            <?php }else{ ?>




                    <p style="color:red">* If can't see data scroll right</p>

                    <div class="col-sm-12" style="overflow: auto;">
                    <table id="example1" class=" change_order_items table table-striped table-condensed- table-bordered">

                        <thead>
                        <tr>
                            <td></td>

                            <th>Jan</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Feb</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Mar</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Apr</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>May</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Jun</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Jul</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Aug</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Sep</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Oct</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Nov</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Dec</th>
                            <th>Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>

                            <th>Total</th>
                            <th>Total Budget</th>
                            <th>Over Budget</th>
                            <th>% Of Budget</th>
                            <td></td>
                        </tr>
                        </thead>

                        <tbody>

                        <?php

                        $space          =   "&nbsp;";
                        $space2          =   "&nbsp;&nbsp;&nbsp;";
                        $last_space          =   "";

                        $gross_profit   =   0;
                        $gross_profit2   =   0;
                        $gross_profit6   =   0;
                        $gross_profit2_b   =   0;
                        $total_expense   =   0;
                        $total_expense2   =   0;
                        $total_expense2_b   =   0;


                        $gross_profit_month   =   array();
                        $gross_profit2_month   =   array();
                        $total_expense_month   =   array();
                        $total_expense2_month   =   array();
                        $net_income_month   =   array();



                        $gross_profit_month_b   =   array();
                        $gross_profit2_month_b   =   array();
                        $total_expense_month_b   =   array();
                        $total_expense2_month_b   =   array();
                        $net_income_month_b   =   array();


                        $last_type      =   "";
                        $last_type_am   =   "FSADA";
                        $last_type_am6   =   "FSADA";


                        $last_type_am_month   =   array();

                        $net_income     =   0;
                        $net_income2     =   0;
                        $net_income6     =   0;

                        $sub_show       =   array();
                        $i              =   0;

                        $k              =   0;

                        foreach ($report as $row){
                            $numofsub   =   explode(":",$row->subName2);
                            $spaces     =   "";
                            $spaces2     =   "";

                            if($row->subof!=null AND $row->subof!="") {
                                $id_array = $k;
                                $k++;
                                $sub_show[$id_array]['name'] = $row->accountName;
                                $sub_show[$id_array]['showd'] = 0;
                                $sub_show[$id_array]['space'] = $space;
                            }
                            if(count($numofsub)==1){
                                $last_space="";
                            }
                            for($z=0;$z<count($numofsub);$z++){
                                $spaces.=$space2;
                            }
                            for($z=0;$z<count($numofsub);$z++){
                                $spaces2.=$space;
                            }
                            foreach ($numofsub as $subs){
                                $last_space.=$space;
                                foreach($sub_show as $key=>$rowz){
                                    if($sub_show[$key]['name']==$subs){
                                        if(isset($sub_show[$key]['total'])){
                                            $sub_show[$key]['total']+=$row->other5;
                                            $sub_show[$key]['total6']+=$row->other6;

                                            $sub_show[$key]['total2'][0]   +=   $row->jan;
                                            $sub_show[$key]['total2'][1]   +=   $row->feb;
                                            $sub_show[$key]['total2'][2]   +=   $row->mar;
                                            $sub_show[$key]['total2'][3]   +=   $row->apr;
                                            $sub_show[$key]['total2'][4]   +=   $row->may;
                                            $sub_show[$key]['total2'][5]   +=   $row->jun;
                                            $sub_show[$key]['total2'][6]   +=   $row->jul;
                                            $sub_show[$key]['total2'][7]   +=   $row->aug;
                                            $sub_show[$key]['total2'][8]   +=   $row->sep;
                                            $sub_show[$key]['total2'][9]   +=   $row->oct;
                                            $sub_show[$key]['total2'][10]  +=  $row->nov;
                                            $sub_show[$key]['total2'][11]  +=  $row->dec;


                                            $sub_show[$key]['total3'][0]   +=   $row->b_jan;
                                            $sub_show[$key]['total3'][1]   +=   $row->b_feb;
                                            $sub_show[$key]['total3'][2]   +=   $row->b_mar;
                                            $sub_show[$key]['total3'][3]   +=   $row->b_apr;
                                            $sub_show[$key]['total3'][4]   +=   $row->b_may;
                                            $sub_show[$key]['total3'][5]   +=   $row->b_jun;
                                            $sub_show[$key]['total3'][6]   +=   $row->b_jul;
                                            $sub_show[$key]['total3'][7]   +=   $row->b_aug;
                                            $sub_show[$key]['total3'][8]   +=   $row->b_sep;
                                            $sub_show[$key]['total3'][9]   +=   $row->b_oct;
                                            $sub_show[$key]['total3'][10]  +=  $row->b_nov;
                                            $sub_show[$key]['total3'][11]  +=  $row->b_dec;


                                        }else{
                                            $sub_show[$key]['total']=$row->other5;
                                            $sub_show[$key]['total6']=$row->other6;


                                            $sub_show[$key]['total2'][0]   =   $row->jan;
                                            $sub_show[$key]['total2'][1]   =   $row->feb;
                                            $sub_show[$key]['total2'][2]   =   $row->mar;
                                            $sub_show[$key]['total2'][3]   =   $row->apr;
                                            $sub_show[$key]['total2'][4]   =   $row->may;
                                            $sub_show[$key]['total2'][5]   =   $row->jun;
                                            $sub_show[$key]['total2'][6]   =   $row->jul;
                                            $sub_show[$key]['total2'][7]   =   $row->aug;
                                            $sub_show[$key]['total2'][8]   =   $row->sep;
                                            $sub_show[$key]['total2'][9]   =   $row->oct;
                                            $sub_show[$key]['total2'][10]  =  $row->nov;
                                            $sub_show[$key]['total2'][11]  =  $row->dec;

                                            $sub_show[$key]['total3'][0]   =   $row->b_jan;
                                            $sub_show[$key]['total3'][1]   =   $row->b_feb;
                                            $sub_show[$key]['total3'][2]   =   $row->b_mar;
                                            $sub_show[$key]['total3'][3]   =   $row->b_apr;
                                            $sub_show[$key]['total3'][4]   =   $row->b_may;
                                            $sub_show[$key]['total3'][5]   =   $row->b_jun;
                                            $sub_show[$key]['total3'][6]   =   $row->b_jul;
                                            $sub_show[$key]['total3'][7]   =   $row->b_aug;
                                            $sub_show[$key]['total3'][8]   =   $row->b_sep;
                                            $sub_show[$key]['total3'][9]   =   $row->b_oct;
                                            $sub_show[$key]['total3'][10]  =  $row->b_nov;
                                            $sub_show[$key]['total3'][11]  =  $row->b_dec;



                                        }
                                    }
                                }
                            }
                            if($row->accountType!=$last_type){
                                if($last_type_am!="FSADA" OR $last_type_am6!="FSADA"){
                                    echo "<tr><td><b>Total ".$last_type."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[0]-$last_type_am_month_b[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[0]-$last_type_am_month_b[0])/$last_type_am_month[0],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1]-$last_type_am_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[1]-$last_type_am_month_b[1])/$last_type_am_month[1],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2]-$last_type_am_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[2]-$last_type_am_month_b[2])/$last_type_am_month[2],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3]-$last_type_am_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[3]-$last_type_am_month_b[3])/$last_type_am_month[3],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4]-$last_type_am_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[4]-$last_type_am_month_b[4])/$last_type_am_month[4],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5]-$last_type_am_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[5]-$last_type_am_month_b[5])/$last_type_am_month[5],2)."%</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6]-$last_type_am_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[6]-$last_type_am_month_b[6])/$last_type_am_month[6],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7]-$last_type_am_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[7]-$last_type_am_month_b[7])/$last_type_am_month[7],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8]-$last_type_am_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[8]-$last_type_am_month_b[8])/$last_type_am_month[8],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9]-$last_type_am_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[9]-$last_type_am_month_b[9])/$last_type_am_month[9],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10]-$last_type_am_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[10]-$last_type_am_month_b[10])/$last_type_am_month[10],2)."%</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11]-$last_type_am_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[11]-$last_type_am_month_b[11])/$last_type_am_month[11],2)."%</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am-$last_type_am6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($last_type_am-$last_type_am6)/$last_type_am,2)."%</b></td>";

                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                }
                                if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND ($gross_profit!="" OR $gross_profit6!="") ){
                                    echo "<tr><td><b>"."Gross Profit</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[0]-$gross_profit_month_b[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[0]-$gross_profit_month_b[0])/$gross_profit_month[0],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[1]-$gross_profit_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[1]-$gross_profit_month_b[1])/$gross_profit_month[1],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[2]-$gross_profit_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[2]-$gross_profit_month_b[2])/$gross_profit_month[2],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[3]-$gross_profit_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[3]-$gross_profit_month_b[3])/$gross_profit_month[3],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[4]-$gross_profit_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[4]-$gross_profit_month_b[4])/$gross_profit_month[4],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[5]-$gross_profit_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[5]-$gross_profit_month_b[5])/$gross_profit_month[5],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[6]-$gross_profit_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[6]-$gross_profit_month_b[6])/$gross_profit_month[0],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[7]-$gross_profit_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[7]-$gross_profit_month_b[7])/$gross_profit_month[7],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[8]-$gross_profit_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[8]-$gross_profit_month_b[8])/$gross_profit_month[8],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[9]-$gross_profit_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[9]-$gross_profit_month_b[9])/$gross_profit_month[9],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[10]-$gross_profit_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[10]-$gross_profit_month_b[10])/$gross_profit_month[10],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[11]-$gross_profit_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit_month[11]-$gross_profit_month_b[11])/$gross_profit_month[11],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit-$gross_profit6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit-$gross_profit6)/$gross_profit,2)."%</b></td>";

                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                    $gross_profit2=$gross_profit;
                                    $gross_profit7=$gross_profit6;


                                    $gross_profit2_month[0]   =  $gross_profit_month[0];
                                    $gross_profit2_month[1]   =  $gross_profit_month[1];
                                    $gross_profit2_month[2]   =  $gross_profit_month[2];
                                    $gross_profit2_month[3]   =  $gross_profit_month[3];
                                    $gross_profit2_month[4]   =  $gross_profit_month[4];
                                    $gross_profit2_month[5]   =  $gross_profit_month[5];
                                    $gross_profit2_month[6]   =  $gross_profit_month[6];
                                    $gross_profit2_month[7]   =  $gross_profit_month[7];
                                    $gross_profit2_month[8]   =  $gross_profit_month[8];
                                    $gross_profit2_month[9]   =  $gross_profit_month[9];
                                    $gross_profit2_month[10]  =  $gross_profit_month[10];
                                    $gross_profit2_month[11]  =  $gross_profit_month[11];

                                    $gross_profit_month[0]   =  0;
                                    $gross_profit_month[1]   =  0;
                                    $gross_profit_month[2]   =  0;
                                    $gross_profit_month[3]   =  0;
                                    $gross_profit_month[4]   =  0;
                                    $gross_profit_month[5]   =  0;
                                    $gross_profit_month[6]   =  0;
                                    $gross_profit_month[7]   =  0;
                                    $gross_profit_month[8]   =  0;
                                    $gross_profit_month[9]   =  0;
                                    $gross_profit_month[10]  =  0;
                                    $gross_profit_month[11]  =  0;



                                    $gross_profit2_month_b[0]   =  $gross_profit_month_b[0];
                                    $gross_profit2_month_b[1]   =  $gross_profit_month_b[1];
                                    $gross_profit2_month_b[2]   =  $gross_profit_month_b[2];
                                    $gross_profit2_month_b[3]   =  $gross_profit_month_b[3];
                                    $gross_profit2_month_b[4]   =  $gross_profit_month_b[4];
                                    $gross_profit2_month_b[5]   =  $gross_profit_month_b[5];
                                    $gross_profit2_month_b[6]   =  $gross_profit_month_b[6];
                                    $gross_profit2_month_b[7]   =  $gross_profit_month_b[7];
                                    $gross_profit2_month_b[8]   =  $gross_profit_month_b[8];
                                    $gross_profit2_month_b[9]   =  $gross_profit_month_b[9];
                                    $gross_profit2_month_b[10]  =  $gross_profit_month_b[10];
                                    $gross_profit2_month_b[11]  =  $gross_profit_month_b[11];

                                    $gross_profit_month_b[0]   =  0;
                                    $gross_profit_month_b[1]   =  0;
                                    $gross_profit_month_b[2]   =  0;
                                    $gross_profit_month_b[3]   =  0;
                                    $gross_profit_month_b[4]   =  0;
                                    $gross_profit_month_b[5]   =  0;
                                    $gross_profit_month_b[6]   =  0;
                                    $gross_profit_month_b[7]   =  0;
                                    $gross_profit_month_b[8]   =  0;
                                    $gross_profit_month_b[9]   =  0;
                                    $gross_profit_month_b[10]  =  0;
                                    $gross_profit_month_b[11]  =  0;


                                    $gross_profit="";
                                    $gross_profit6="";
                                }

                                if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND ($total_expense!="" OR $total_expense6!="") ){
                                    echo "<tr><td><b>"."Net Ordinary Income</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[0]-$total_expense_month[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[0]-$total_expense_month_b[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[0]-$total_expense_month[0])-($gross_profit2_month_b[0]-$total_expense_month_b[0]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[0]-$total_expense_month[0])-($gross_profit2_month_b[0]-$total_expense_month_b[0]))/($gross_profit2_month[0]-$total_expense_month[0]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[1]-$total_expense_month[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[1]-$total_expense_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[1]-$total_expense_month[1])-($gross_profit2_month_b[1]-$total_expense_month_b[1]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[1]-$total_expense_month[1])-($gross_profit2_month_b[1]-$total_expense_month_b[1]))/($gross_profit2_month[1]-$total_expense_month[1]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[2]-$total_expense_month[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[2]-$total_expense_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[2]-$total_expense_month[2])-($gross_profit2_month_b[2]-$total_expense_month_b[2]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[2]-$total_expense_month[2])-($gross_profit2_month_b[2]-$total_expense_month_b[2]))/($gross_profit2_month[2]-$total_expense_month[2]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[3]-$total_expense_month[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[3]-$total_expense_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[3]-$total_expense_month[3])-($gross_profit2_month_b[3]-$total_expense_month_b[3]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[3]-$total_expense_month[3])-($gross_profit2_month_b[3]-$total_expense_month_b[3]))/($gross_profit2_month[3]-$total_expense_month[3]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[4]-$total_expense_month[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[4]-$total_expense_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[4]-$total_expense_month[4])-($gross_profit2_month_b[4]-$total_expense_month_b[4]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[4]-$total_expense_month[4])-($gross_profit2_month_b[4]-$total_expense_month_b[4]))/($gross_profit2_month[4]-$total_expense_month[4]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[5]-$total_expense_month[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[5]-$total_expense_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[5]-$total_expense_month[5])-($gross_profit2_month_b[5]-$total_expense_month_b[5]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[5]-$total_expense_month[5])-($gross_profit2_month_b[5]-$total_expense_month_b[5]))/($gross_profit2_month[5]-$total_expense_month[5]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[6]-$total_expense_month[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[6]-$total_expense_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[6]-$total_expense_month[6])-($gross_profit2_month_b[6]-$total_expense_month_b[6]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[6]-$total_expense_month[6])-($gross_profit2_month_b[6]-$total_expense_month_b[6]))/($gross_profit2_month[6]-$total_expense_month[6]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[7]-$total_expense_month[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[7]-$total_expense_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[7]-$total_expense_month[7])-($gross_profit2_month_b[7]-$total_expense_month_b[7]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[7]-$total_expense_month[7])-($gross_profit2_month_b[7]-$total_expense_month_b[7]))/($gross_profit2_month[7]-$total_expense_month[7]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[8]-$total_expense_month[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[8]-$total_expense_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[8]-$total_expense_month[8])-($gross_profit2_month_b[8]-$total_expense_month_b[8]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[8]-$total_expense_month[8])-($gross_profit2_month_b[8]-$total_expense_month_b[8]))/($gross_profit2_month[8]-$total_expense_month[8]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[9]-$total_expense_month[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[9]-$total_expense_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[9]-$total_expense_month[9])-($gross_profit2_month_b[9]-$total_expense_month_b[9]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[9]-$total_expense_month[9])-($gross_profit2_month_b[9]-$total_expense_month_b[9]))/($gross_profit2_month[9]-$total_expense_month[9]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[10]-$total_expense_month[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[10]-$total_expense_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[10]-$total_expense_month[10])-($gross_profit2_month_b[10]-$total_expense_month_b[10]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[10]-$total_expense_month[10])-($gross_profit2_month_b[10]-$total_expense_month_b[10]))/($gross_profit2_month[10]-$total_expense_month[10]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[11]-$total_expense_month[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[11]-$total_expense_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[11]-$total_expense_month[11])-($gross_profit2_month_b[11]-$total_expense_month_b[11]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2_month[11]-$total_expense_month[11])-($gross_profit2_month_b[11]-$total_expense_month_b[11]))/($gross_profit2_month[11]-$total_expense_month[11]),2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit7-$total_expense6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2-$total_expense)-($gross_profit7-$total_expense6),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit2-$total_expense)-($gross_profit7-$total_expense6))/($gross_profit2-$total_expense),2)."%</b></td>";

                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                    echo "<tr><td></td><td></td><td></td></tr> ";

                                    $total_expense2=$total_expense;

                                    $total_expense2_month[0]   =  $total_expense_month[0];
                                    $total_expense2_month[1]   =  $total_expense_month[1];
                                    $total_expense2_month[2]   =  $total_expense_month[2];
                                    $total_expense2_month[3]   =  $total_expense_month[3];
                                    $total_expense2_month[4]   =  $total_expense_month[4];
                                    $total_expense2_month[5]   =  $total_expense_month[5];
                                    $total_expense2_month[6]   =  $total_expense_month[6];
                                    $total_expense2_month[7]   =  $total_expense_month[7];
                                    $total_expense2_month[8]   =  $total_expense_month[8];
                                    $total_expense2_month[9]   =  $total_expense_month[9];
                                    $total_expense2_month[10]  =  $total_expense_month[10];
                                    $total_expense2_month[11]  =  $total_expense_month[11];

                                    $total_expense_month[0]   =  0;
                                    $total_expense_month[1]   =  0;
                                    $total_expense_month[2]   =  0;
                                    $total_expense_month[3]   =  0;
                                    $total_expense_month[4]   =  0;
                                    $total_expense_month[5]   =  0;
                                    $total_expense_month[6]   =  0;
                                    $total_expense_month[7]   =  0;
                                    $total_expense_month[8]   =  0;
                                    $total_expense_month[9]   =  0;
                                    $total_expense_month[10]  =  0;
                                    $total_expense_month[11]  =  0;


                                    $total_expense2_month_b[0]   =  $total_expense_month_b[0];
                                    $total_expense2_month_b[1]   =  $total_expense_month_b[1];
                                    $total_expense2_month_b[2]   =  $total_expense_month_b[2];
                                    $total_expense2_month_b[3]   =  $total_expense_month_b[3];
                                    $total_expense2_month_b[4]   =  $total_expense_month_b[4];
                                    $total_expense2_month_b[5]   =  $total_expense_month_b[5];
                                    $total_expense2_month_b[6]   =  $total_expense_month_b[6];
                                    $total_expense2_month_b[7]   =  $total_expense_month_b[7];
                                    $total_expense2_month_b[8]   =  $total_expense_month_b[8];
                                    $total_expense2_month_b[9]   =  $total_expense_month_b[9];
                                    $total_expense2_month_b[10]  =  $total_expense_month_b[10];
                                    $total_expense2_month_b[11]  =  $total_expense_month_b[11];

                                    $total_expense_month_b[0]   =  0;
                                    $total_expense_month_b[1]   =  0;
                                    $total_expense_month_b[2]   =  0;
                                    $total_expense_month_b[3]   =  0;
                                    $total_expense_month_b[4]   =  0;
                                    $total_expense_month_b[5]   =  0;
                                    $total_expense_month_b[6]   =  0;
                                    $total_expense_month_b[7]   =  0;
                                    $total_expense_month_b[8]   =  0;
                                    $total_expense_month_b[9]   =  0;
                                    $total_expense_month_b[10]  =  0;
                                    $total_expense_month_b[11]  =  0;


                                    $total_expense="";
                                }
                                echo "<tr><td><b>".$row->accountType."</b></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td>";
                                echo "<td></td></tr>";
                                $last_type      =   $row->accountType;
                                $last_type_am   =   0;
                                $last_type_am6   =   0;

                                $last_type_am_month[0]   =  0;
                                $last_type_am_month[1]   =  0;
                                $last_type_am_month[2]   =  0;
                                $last_type_am_month[3]   =  0;
                                $last_type_am_month[4]   =  0;
                                $last_type_am_month[5]   =  0;
                                $last_type_am_month[6]   =  0;
                                $last_type_am_month[7]   =  0;
                                $last_type_am_month[8]   =  0;
                                $last_type_am_month[9]   =  0;
                                $last_type_am_month[10]  =  0;
                                $last_type_am_month[11]  =  0;

                                $last_type_am_month_b[0]   =  0;
                                $last_type_am_month_b[1]   =  0;
                                $last_type_am_month_b[2]   =  0;
                                $last_type_am_month_b[3]   =  0;
                                $last_type_am_month_b[4]   =  0;
                                $last_type_am_month_b[5]   =  0;
                                $last_type_am_month_b[6]   =  0;
                                $last_type_am_month_b[7]   =  0;
                                $last_type_am_month_b[8]   =  0;
                                $last_type_am_month_b[9]   =  0;
                                $last_type_am_month_b[10]  =  0;
                                $last_type_am_month_b[11]  =  0;

                            }

                            foreach ($numofsub as $subs){
                                if($subs!=$row->accountName){
                                    $last_space.=$space;
                                    if(!showdSub($subs,$sub_show)){
                                        echo "<tr><td><b>".$last_space.$subs."</b></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";
                                        echo "<td></td>";

                                        echo "<td></td></tr>";
                                        $id_array = $k;
                                        $k++;
                                        $sub_show[$id_array]['name']=$subs;
                                        $sub_show[$id_array]['showd']=0;
                                        $sub_show[$id_array]['space']=$last_space;
                                        $sub_show[$id_array]['total']=$row->other5;
                                        $sub_show[$id_array]['total6']=$row->other6;

                                        $sub_show[$id_array]['total2']  =   array();

                                        $sub_show[$id_array]['total2'][0]   =   $row->jan;
                                        $sub_show[$id_array]['total2'][1]   =   $row->feb;
                                        $sub_show[$id_array]['total2'][2]   =   $row->mar;
                                        $sub_show[$id_array]['total2'][3]   =   $row->apr;
                                        $sub_show[$id_array]['total2'][4]   =   $row->may;
                                        $sub_show[$id_array]['total2'][5]   =   $row->jun;
                                        $sub_show[$id_array]['total2'][6]   =   $row->jul;
                                        $sub_show[$id_array]['total2'][7]   =   $row->aug;
                                        $sub_show[$id_array]['total2'][8]   =   $row->sep;
                                        $sub_show[$id_array]['total2'][9]   =   $row->oct;
                                        $sub_show[$id_array]['total2'][10]  =  $row->nov;
                                        $sub_show[$id_array]['total2'][11]  =  $row->dec;


                                        $sub_show[$id_array]['total3']  =   array();

                                        $sub_show[$id_array]['total3'][0]   =   $row->b_jan;
                                        $sub_show[$id_array]['total3'][1]   =   $row->b_feb;
                                        $sub_show[$id_array]['total3'][2]   =   $row->b_mar;
                                        $sub_show[$id_array]['total3'][3]   =   $row->b_apr;
                                        $sub_show[$id_array]['total3'][4]   =   $row->b_may;
                                        $sub_show[$id_array]['total3'][5]   =   $row->b_jun;
                                        $sub_show[$id_array]['total3'][6]   =   $row->b_jul;
                                        $sub_show[$id_array]['total3'][7]   =   $row->b_aug;
                                        $sub_show[$id_array]['total3'][8]   =   $row->b_sep;
                                        $sub_show[$id_array]['total3'][9]   =   $row->b_oct;
                                        $sub_show[$id_array]['total3'][10]  =  $row->b_nov;
                                        $sub_show[$id_array]['total3'][11]  =  $row->b_dec;


                                    }
                                }
                            }
                            ?>

                            <?php
                            if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                if($row->accountType=="Income"){

                                    $gross_profit+= $row->other5;
                                    $gross_profit6+= $row->other6;

                                    $gross_profit_month[0]   +=   $row->jan;
                                    $gross_profit_month[1]   +=   $row->feb;
                                    $gross_profit_month[2]   +=   $row->mar;
                                    $gross_profit_month[3]   +=   $row->apr;
                                    $gross_profit_month[4]   +=   $row->may;
                                    $gross_profit_month[5]   +=   $row->jun;
                                    $gross_profit_month[6]   +=   $row->jul;
                                    $gross_profit_month[7]   +=   $row->aug;
                                    $gross_profit_month[8]   +=   $row->sep;
                                    $gross_profit_month[9]   +=   $row->oct;
                                    $gross_profit_month[10]  +=  $row->nov;
                                    $gross_profit_month[11]  +=  $row->dec;

                                    $gross_profit_month_b[0]   +=   $row->b_jan;
                                    $gross_profit_month_b[1]   +=   $row->b_feb;
                                    $gross_profit_month_b[2]   +=   $row->b_mar;
                                    $gross_profit_month_b[3]   +=   $row->b_apr;
                                    $gross_profit_month_b[4]   +=   $row->b_may;
                                    $gross_profit_month_b[5]   +=   $row->b_jun;
                                    $gross_profit_month_b[6]   +=   $row->b_jul;
                                    $gross_profit_month_b[7]   +=   $row->b_aug;
                                    $gross_profit_month_b[8]   +=   $row->b_sep;
                                    $gross_profit_month_b[9]   +=   $row->b_oct;
                                    $gross_profit_month_b[10]  +=  $row->b_nov;
                                    $gross_profit_month_b[11]  +=  $row->b_dec;

                                    $net_income+= $row->other5;
                                    $net_income6+= $row->other6;

                                    $net_income_month[0]   +=   $row->jan;
                                    $net_income_month[1]   +=   $row->feb;
                                    $net_income_month[2]   +=   $row->mar;
                                    $net_income_month[3]   +=   $row->apr;
                                    $net_income_month[4]   +=   $row->may;
                                    $net_income_month[5]   +=   $row->jun;
                                    $net_income_month[6]   +=   $row->jul;
                                    $net_income_month[7]   +=   $row->aug;
                                    $net_income_month[8]   +=   $row->sep;
                                    $net_income_month[9]   +=   $row->oct;
                                    $net_income_month[10]  +=  $row->nov;
                                    $net_income_month[11]  +=  $row->dec;

                                    $net_income_month_b[0]   +=   $row->b_jan;
                                    $net_income_month_b[1]   +=   $row->b_feb;
                                    $net_income_month_b[2]   +=   $row->b_mar;
                                    $net_income_month_b[3]   +=   $row->b_apr;
                                    $net_income_month_b[4]   +=   $row->b_may;
                                    $net_income_month_b[5]   +=   $row->b_jun;
                                    $net_income_month_b[6]   +=   $row->b_jul;
                                    $net_income_month_b[7]   +=   $row->b_aug;
                                    $net_income_month_b[8]   +=   $row->b_sep;
                                    $net_income_month_b[9]   +=   $row->b_oct;
                                    $net_income_month_b[10]  +=  $row->b_nov;
                                    $net_income_month_b[11]  +=  $row->b_dec;

                                }
                                if($row->accountType=="Cost of Goods Sold"){

                                    $gross_profit-= $row->other5;
                                    $gross_profit6-= $row->other6;

                                    $gross_profit_month[0]   -=   $row->jan;
                                    $gross_profit_month[1]   -=   $row->feb;
                                    $gross_profit_month[2]   -=   $row->mar;
                                    $gross_profit_month[3]   -=   $row->apr;
                                    $gross_profit_month[4]   -=   $row->may;
                                    $gross_profit_month[5]   -=   $row->jun;
                                    $gross_profit_month[6]   -=   $row->jul;
                                    $gross_profit_month[7]   -=   $row->aug;
                                    $gross_profit_month[8]   -=   $row->sep;
                                    $gross_profit_month[9]   -=   $row->oct;
                                    $gross_profit_month[10]  -=  $row->nov;
                                    $gross_profit_month[11]  -=  $row->dec;


                                    $gross_profit_month_b[0]   -=   $row->b_jan;
                                    $gross_profit_month_b[1]   -=   $row->b_feb;
                                    $gross_profit_month_b[2]   -=   $row->b_mar;
                                    $gross_profit_month_b[3]   -=   $row->b_apr;
                                    $gross_profit_month_b[4]   -=   $row->b_may;
                                    $gross_profit_month_b[5]   -=   $row->b_jun;
                                    $gross_profit_month_b[6]   -=   $row->b_jul;
                                    $gross_profit_month_b[7]   -=   $row->b_aug;
                                    $gross_profit_month_b[8]   -=   $row->b_sep;
                                    $gross_profit_month_b[9]   -=   $row->b_oct;
                                    $gross_profit_month_b[10]  -=  $row->b_nov;
                                    $gross_profit_month_b[11]  -=  $row->b_dec;


                                    $net_income-= $row->other5;
                                    $net_income6-= $row->other6;

                                    $net_income_month[0]   -=   $row->jan;
                                    $net_income_month[1]   -=   $row->feb;
                                    $net_income_month[2]   -=   $row->mar;
                                    $net_income_month[3]   -=   $row->apr;
                                    $net_income_month[4]   -=   $row->may;
                                    $net_income_month[5]   -=   $row->jun;
                                    $net_income_month[6]   -=   $row->jul;
                                    $net_income_month[7]   -=   $row->aug;
                                    $net_income_month[8]   -=   $row->sep;
                                    $net_income_month[9]   -=   $row->oct;
                                    $net_income_month[10]  -=  $row->nov;
                                    $net_income_month[11]  -=  $row->dec;

                                    $net_income_month_b[0]   -=   $row->b_jan;
                                    $net_income_month_b[1]   -=   $row->b_feb;
                                    $net_income_month_b[2]   -=   $row->b_mar;
                                    $net_income_month_b[3]   -=   $row->b_apr;
                                    $net_income_month_b[4]   -=   $row->b_may;
                                    $net_income_month_b[5]   -=   $row->b_jun;
                                    $net_income_month_b[6]   -=   $row->b_jul;
                                    $net_income_month_b[7]   -=   $row->b_aug;
                                    $net_income_month_b[8]   -=   $row->b_sep;
                                    $net_income_month_b[9]   -=   $row->b_oct;
                                    $net_income_month_b[10]  -=  $row->b_nov;
                                    $net_income_month_b[11]  -=  $row->b_dec;


                                }

                            }
                            if($row->accountType=="Expense"){
                                $total_expense_month[0]   +=   $row->jan;
                                $total_expense_month[1]   +=   $row->feb;
                                $total_expense_month[2]   +=   $row->mar;
                                $total_expense_month[3]   +=   $row->apr;
                                $total_expense_month[4]   +=   $row->may;
                                $total_expense_month[5]   +=   $row->jun;
                                $total_expense_month[6]   +=   $row->jul;
                                $total_expense_month[7]   +=   $row->aug;
                                $total_expense_month[8]   +=   $row->sep;
                                $total_expense_month[9]   +=   $row->oct;
                                $total_expense_month[10]  +=  $row->nov;
                                $total_expense_month[11]  +=  $row->dec;

                                $total_expense_month_b[0]   +=   $row->b_jan;
                                $total_expense_month_b[1]   +=   $row->b_feb;
                                $total_expense_month_b[2]   +=   $row->b_mar;
                                $total_expense_month_b[3]   +=   $row->b_apr;
                                $total_expense_month_b[4]   +=   $row->b_may;
                                $total_expense_month_b[5]   +=   $row->b_jun;
                                $total_expense_month_b[6]   +=   $row->b_jul;
                                $total_expense_month_b[7]   +=   $row->b_aug;
                                $total_expense_month_b[8]   +=   $row->b_sep;
                                $total_expense_month_b[9]   +=   $row->b_oct;
                                $total_expense_month_b[10]  +=  $row->b_nov;
                                $total_expense_month_b[11]  +=  $row->b_dec;

                                $total_expense+= $row->other5;
                                $total_expense6+= $row->other6;

                                $net_income-= $row->other5;
                                $net_income6-= $row->other6;

                                $net_income_month[0]   -=   $row->jan;
                                $net_income_month[1]   -=   $row->feb;
                                $net_income_month[2]   -=   $row->mar;
                                $net_income_month[3]   -=   $row->apr;
                                $net_income_month[4]   -=   $row->may;
                                $net_income_month[5]   -=   $row->jun;
                                $net_income_month[6]   -=   $row->jul;
                                $net_income_month[7]   -=   $row->aug;
                                $net_income_month[8]   -=   $row->sep;
                                $net_income_month[9]   -=   $row->oct;
                                $net_income_month[10]  -=  $row->nov;
                                $net_income_month[11]  -=  $row->dec;

                                $net_income_month_b[0]   -=   $row->b_jan;
                                $net_income_month_b[1]   -=   $row->b_feb;
                                $net_income_month_b[2]   -=   $row->b_mar;
                                $net_income_month_b[3]   -=   $row->b_apr;
                                $net_income_month_b[4]   -=   $row->b_may;
                                $net_income_month_b[5]   -=   $row->b_jun;
                                $net_income_month_b[6]   -=   $row->b_jul;
                                $net_income_month_b[7]   -=   $row->b_aug;
                                $net_income_month_b[8]   -=   $row->b_sep;
                                $net_income_month_b[9]   -=   $row->b_oct;
                                $net_income_month_b[10]  -=  $row->b_nov;
                                $net_income_month_b[11]  -=  $row->b_dec;

                            }
                            if($row->accountType=="Other Income"){
                                $net_income_month[0]   +=   $row->jan;
                                $net_income_month[1]   +=   $row->feb;
                                $net_income_month[2]   +=   $row->mar;
                                $net_income_month[3]   +=   $row->apr;
                                $net_income_month[4]   +=   $row->may;
                                $net_income_month[5]   +=   $row->jun;
                                $net_income_month[6]   +=   $row->jul;
                                $net_income_month[7]   +=   $row->aug;
                                $net_income_month[8]   +=   $row->sep;
                                $net_income_month[9]   +=   $row->oct;
                                $net_income_month[10]  +=  $row->nov;
                                $net_income_month[11]  +=  $row->dec;

                                $net_income_month_b[0]   +=   $row->b_jan;
                                $net_income_month_b[1]   +=   $row->b_feb;
                                $net_income_month_b[2]   +=   $row->b_mar;
                                $net_income_month_b[3]   +=   $row->b_apr;
                                $net_income_month_b[4]   +=   $row->b_may;
                                $net_income_month_b[5]   +=   $row->b_jun;
                                $net_income_month_b[6]   +=   $row->b_jul;
                                $net_income_month_b[7]   +=   $row->b_aug;
                                $net_income_month_b[8]   +=   $row->b_sep;
                                $net_income_month_b[9]   +=   $row->b_oct;
                                $net_income_month_b[10]  +=  $row->b_nov;
                                $net_income_month_b[11]  +=  $row->b_dec;

                                $net_income+= $row->other5;
                                $net_income6+= $row->other6;
                            }
                            if($row->accountType=="Other Expense"){

                                $net_income_month[0]   -=   $row->jan;
                                $net_income_month[1]   -=   $row->feb;
                                $net_income_month[2]   -=   $row->mar;
                                $net_income_month[3]   -=   $row->apr;
                                $net_income_month[4]   -=   $row->may;
                                $net_income_month[5]   -=   $row->jun;
                                $net_income_month[6]   -=   $row->jul;
                                $net_income_month[7]   -=   $row->aug;
                                $net_income_month[8]   -=   $row->sep;
                                $net_income_month[9]   -=   $row->oct;
                                $net_income_month[10]  -=  $row->nov;
                                $net_income_month[11]  -=  $row->dec;

                                $net_income_month_b[0]   -=   $row->b_jan;
                                $net_income_month_b[1]   -=   $row->b_feb;
                                $net_income_month_b[2]   -=   $row->b_mar;
                                $net_income_month_b[3]   -=   $row->b_apr;
                                $net_income_month_b[4]   -=   $row->b_may;
                                $net_income_month_b[5]   -=   $row->b_jun;
                                $net_income_month_b[6]   -=   $row->b_jul;
                                $net_income_month_b[7]   -=   $row->b_aug;
                                $net_income_month_b[8]   -=   $row->b_sep;
                                $net_income_month_b[9]   -=   $row->b_oct;
                                $net_income_month_b[10]  -=  $row->b_nov;
                                $net_income_month_b[11]  -=  $row->b_dec;

                                $net_income-= $row->other5;
                                $net_income2-= $row->other6;
                            }
                            $last_type_am+=$row->other5;
                            $last_type_am6+=$row->other6;


                            $last_type_am_month[0]   +=   $row->jan;
                            $last_type_am_month[1]   +=   $row->feb;
                            $last_type_am_month[2]   +=   $row->mar;
                            $last_type_am_month[3]   +=   $row->apr;
                            $last_type_am_month[4]   +=   $row->may;
                            $last_type_am_month[5]   +=   $row->jun;
                            $last_type_am_month[6]   +=   $row->jul;
                            $last_type_am_month[7]   +=   $row->aug;
                            $last_type_am_month[8]   +=   $row->sep;
                            $last_type_am_month[9]   +=   $row->oct;
                            $last_type_am_month[10]  +=  $row->nov;
                            $last_type_am_month[11]  +=  $row->dec;

                            $last_type_am_month_b[0]   +=   $row->b_jan;
                            $last_type_am_month_b[1]   +=   $row->b_feb;
                            $last_type_am_month_b[2]   +=   $row->b_mar;
                            $last_type_am_month_b[3]   +=   $row->b_apr;
                            $last_type_am_month_b[4]   +=   $row->b_may;
                            $last_type_am_month_b[5]   +=   $row->b_jun;
                            $last_type_am_month_b[6]   +=   $row->b_jul;
                            $last_type_am_month_b[7]   +=   $row->b_aug;
                            $last_type_am_month_b[8]   +=   $row->b_sep;
                            $last_type_am_month_b[9]   +=   $row->b_oct;
                            $last_type_am_month_b[10]  +=  $row->b_nov;
                            $last_type_am_month_b[11]  +=  $row->b_dec;


                            if($row->subof!=null AND $row->subof!=""){
                                ?>
                                <tr>
                                    <td><b><?php echo $spaces.$row->accountName;?></b></td>

                                    <td style='text-align: right;'><?php echo number_format($row->jan,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_jan,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->jan-$row->b_jan,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->jan-$row->b_jan)/$row->jan,2);?>%</td>


                                    <td style='text-align: right;'><?php echo number_format($row->feb,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_feb,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->feb-$row->b_feb,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->feb-$row->b_feb)/$row->feb,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->mar,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_mar,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->mar-$row->b_mar,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->mar-$row->b_mar)/$row->mar,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->apr,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_apr,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->apr-$row->b_apr,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->apr-$row->b_apr)/$row->apr,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->may,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_may,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->may-$row->b_may,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->may-$row->b_may)/$row->may,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->jun,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_jun,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->jun-$row->b_jun,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->jun-$row->b_jun)/$row->jun,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->jul,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_jul,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->jul-$row->b_jul,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->jul-$row->b_jul)/$row->jul,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->aug,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_aug,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->aug-$row->b_aug,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->aug-$row->b_aug)/$row->aug,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->sep,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_sep,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->sep-$row->b_sep,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->sep-$row->b_sep)/$row->sep,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->oct,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_oct,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->oct-$row->b_oct,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->oct-$row->b_oct)/$row->oct,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->nov,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_nov,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->nov-$row->b_nov,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->nov-$row->b_nov)/$row->nov,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->dec,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_dec,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->dec-$row->b_dec,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->dec-$row->b_dec)/$row->dec,2);?>%</td>


                                    <td style='text-align: right;'><?php echo number_format($row->other5,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other5-$row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->other5-$row->other6)/$row->other5,2);?>%</td>


                                    <td><form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                                            <input name="view_report" value="view_report" type="hidden">
                                            <input name="dates" value="All" type="hidden">
                                            <input name="from" value="<?php echo $from;?>" type="hidden">
                                            <input name="to" value="<?php echo $to;?>" type="hidden">
                                            <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                        </form></td>
                                </tr>
                                <?php
                            }else{
                                ?>
                                <tr>
                                    <td><?php echo $spaces.$row->accountName;?></td>

                                    <td style='text-align: right;'><?php echo number_format($row->jan,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_jan,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->jan-$row->b_jan,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->jan-$row->b_jan)/$row->jan,2);?>%</td>


                                    <td style='text-align: right;'><?php echo number_format($row->feb,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_feb,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->feb-$row->b_feb,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->feb-$row->b_feb)/$row->feb,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->mar,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_mar,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->mar-$row->b_mar,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->mar-$row->b_mar)/$row->mar,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->apr,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_apr,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->apr-$row->b_apr,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->apr-$row->b_apr)/$row->apr,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->may,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_may,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->may-$row->b_may,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->may-$row->b_may)/$row->may,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->jun,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_jun,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->jun-$row->b_jun,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->jun-$row->b_jun)/$row->jun,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->jul,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_jul,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->jul-$row->b_jul,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->jul-$row->b_jul)/$row->jul,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->aug,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_aug,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->aug-$row->b_aug,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->aug-$row->b_aug)/$row->aug,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->sep,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_sep,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->sep-$row->b_sep,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->sep-$row->b_sep)/$row->sep,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->oct,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_oct,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->oct-$row->b_oct,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->oct-$row->b_oct)/$row->oct,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->nov,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_nov,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->nov-$row->b_nov,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->nov-$row->b_nov)/$row->nov,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->dec,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->b_dec,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->dec-$row->b_dec,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->dec-$row->b_dec)/$row->dec,2);?>%</td>

                                    <td style='text-align: right;'><?php echo number_format($row->other5,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other5-$row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format(($row->other5-$row->other6)/$row->other5,2);?>%</td>


                                    <td><form action="<?php echo base_url();?>Transactionbyacc/submitLedgerReport" method="post" target="_blank">
                                            <input name="view_report" value="view_report" type="hidden">
                                            <input name="dates" value="All" type="hidden">
                                            <input name="from" value="<?php echo $from;?>" type="hidden">
                                            <input name="to" value="<?php echo $to;?>" type="hidden">
                                            <input name="filter" value="<?php echo $row->subName2;?>" type="hidden">
                                            <button type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                            }
                            $i++;
                            $next_val   =   $report[$i]->subName2;
                            $numofsub   =   explode(":",$next_val);
                            $spaces     =   "";
                            $spaces2     =   "";
                            $last_space2="";
                            $pp=0;

                            for($s=(count($sub_show)-1);$s>-1;$s--){
                                $zz=false;
                                $last_space2.=$space;
                                foreach ($numofsub as $subs){
                                    if($sub_show[$s]['name']==$subs){
                                        $zz=true;
                                    }
                                }
                                if($zz==false AND $sub_show[$s]['showd']!=1){
                                    echo "<tr><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][0]-$sub_show[$s]['total3'][0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][0]-$sub_show[$s]['total3'][0])/$sub_show[$s]['total2'][0],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][1]-$sub_show[$s]['total3'][1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][1]-$sub_show[$s]['total3'][1])/$sub_show[$s]['total2'][1],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][2]-$sub_show[$s]['total3'][2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][2]-$sub_show[$s]['total3'][2])/$sub_show[$s]['total2'][2],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][3]-$sub_show[$s]['total3'][3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][3]-$sub_show[$s]['total3'][3])/$sub_show[$s]['total2'][3],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][4]-$sub_show[$s]['total3'][4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][4]-$sub_show[$s]['total3'][4])/$sub_show[$s]['total2'][4],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][5]-$sub_show[$s]['total3'][5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][5]-$sub_show[$s]['total3'][5])/$sub_show[$s]['total2'][5],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][6]-$sub_show[$s]['total3'][6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][6]-$sub_show[$s]['total3'][6])/$sub_show[$s]['total2'][6],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][7]-$sub_show[$s]['total3'][7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][7]-$sub_show[$s]['total3'][7])/$sub_show[$s]['total2'][7],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][8]-$sub_show[$s]['total3'][8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][8]-$sub_show[$s]['total3'][8])/$sub_show[$s]['total2'][8],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][9]-$sub_show[$s]['total3'][9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][9]-$sub_show[$s]['total3'][9])/$sub_show[$s]['total2'][9],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][10]-$sub_show[$s]['total3'][10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][10]-$sub_show[$s]['total3'][10])/$sub_show[$s]['total2'][10],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][11]-$sub_show[$s]['total3'][11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total2'][11]-$sub_show[$s]['total3'][11])/$sub_show[$s]['total2'][11],2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total'],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total6'],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total']-$sub_show[$s]['total6'],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($sub_show[$s]['total']-$sub_show[$s]['total6'])/$sub_show[$s]['total'],2)."%</b></td>";


                                    echo "<td></td></tr>";
                                    $sub_show[$s]['showd'] = 1;

                                }
                                $pp++;
                            }
                        }
                        ?>
                        <?php
                        if($last_type_am!="FSADA" OR $last_type_am6!="FSADA" OR 1==1){
                            echo "<tr><td><b>Total ".$last_type."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[0],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[0],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[0]-$last_type_am_month_b[0],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[0]-$last_type_am_month_b[0])/$last_type_am_month[0],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[1],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1]-$last_type_am_month_b[1],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[1]-$last_type_am_month_b[1])/$last_type_am_month[1],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[2],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2]-$last_type_am_month_b[2],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[2]-$last_type_am_month_b[2])/$last_type_am_month[2],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[3],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3]-$last_type_am_month_b[3],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[3]-$last_type_am_month_b[3])/$last_type_am_month[3],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[4],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4]-$last_type_am_month_b[4],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[4]-$last_type_am_month_b[4])/$last_type_am_month[4],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[5],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5]-$last_type_am_month_b[5],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[5]-$last_type_am_month_b[5])/$last_type_am_month[5],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[6],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6]-$last_type_am_month_b[6],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[6]-$last_type_am_month_b[6])/$last_type_am_month[6],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[7],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7]-$last_type_am_month_b[7],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[7]-$last_type_am_month_b[7])/$last_type_am_month[7],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[8],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8]-$last_type_am_month_b[8],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[8]-$last_type_am_month_b[8])/$last_type_am_month[8],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[9],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9]-$last_type_am_month_b[9],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[9]-$last_type_am_month_b[9])/$last_type_am_month[9],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[10],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10]-$last_type_am_month_b[10],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[10]-$last_type_am_month_b[10])/$last_type_am_month[10],2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[11],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11]-$last_type_am_month_b[11],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am_month[11]-$last_type_am_month_b[11])/$last_type_am_month[11],2)."%</b></td>";

                            echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am6,2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am-$last_type_am6,2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format(($last_type_am-$last_type_am6)/$last_type_am,2)."%</b></td>";

                            echo "<td></td></tr>";
                            echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
                        }
                        ?>
                        <?php
                        echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
                        echo "<tr><td><b>Total Profit / Loss</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[0],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[0],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[0]-$net_income_month_b[0],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[0]-$net_income_month_b[0])/$net_income_month[0],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[1],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[1],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[1]-$net_income_month_b[1],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[1]-$net_income_month_b[1])/$net_income_month[1],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[2],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[2],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[2]-$net_income_month_b[2],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[2]-$net_income_month_b[2])/$net_income_month[2],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[3],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[3],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[3]-$net_income_month_b[3],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[3]-$net_income_month_b[3])/$net_income_month[3],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[4],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[4],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[4]-$net_income_month_b[4],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[4]-$net_income_month_b[4])/$net_income_month[4],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[5],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[5],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[5]-$net_income_month_b[5],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[5]-$net_income_month_b[5])/$net_income_month[5],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[6],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[6],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[6]-$net_income_month_b[6],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[6]-$net_income_month_b[6])/$net_income_month[6],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[7],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[7],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[7]-$net_income_month_b[7],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[7]-$net_income_month_b[7])/$net_income_month[7],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[8],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[8],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[8]-$net_income_month_b[8],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[8]-$net_income_month_b[8])/$net_income_month[8],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[9],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[9],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[9]-$net_income_month_b[9],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[9]-$net_income_month_b[9])/$net_income_month[9],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[10],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[10],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[10]-$net_income_month_b[10],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[10]-$net_income_month_b[10])/$net_income_month[10],2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[11],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[11],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[11]-$net_income_month_b[11],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income_month[11]-$net_income_month_b[11])/$net_income_month[11],2)."%</b></td>";

                        echo "<td style='text-align: right;'><b>".number_format($net_income,2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income6,2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income-$net_income6,2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format(($net_income-$net_income6)/$net_income,2)."%</b></td>";

                        echo "<td></td></tr>";
                        echo "<tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
                        ?>
                        </tbody>
                    </table>
                    </div>



            <?php } ?>
            <div class="apnel-footer"></div>
        </div>
    </section>
</div>

<script>

    window.onload=function () {
        $("#month").val("<?php echo $financial_month;?>");
        document.getElementById("content-wrapper").style.height=    $(document).height()+"px";
    }
</script>

<style>
    .budget_img{
        background: url('<?php echo base_url('assets/img/budget_home_2.jpg');?>');
        background-position-x: 0%;
        background-size: auto auto;
        width: 284px;
        height: 360px;
        background-size: cover;
        background-position-x: -20px;
    }
</style>


<?php


function showdSub($name,$arr){
    foreach($arr as $p){
        if($p['name']==$name){
            return true;
        }
    }
    return false;
}

function updateSub($name,$arr,$cost){
    foreach($arr as $p){
        if($p['name']==$name){
            if(isset($p['total'])){
                $p['total']+=(float)str_replace(",","",$cost);
                $p['showd'] = 0;
            }else{
                $p['total'] = (float)str_replace(",","",$cost);
                $p['showd'] = 0;
            }
        }
    }
    return false;
}

function updateSub2($name,$arr){
    foreach($arr as $p){
        if($p['name']==$name){
            if(isset($p['total'])){

                $p['showd'] = 1;
            }else{

                $p['showd'] = 1;
            }
        }
    }
    return false;
}


function subShowd($name,$arr){

    foreach($arr as $p){
        if(isset($p['total'])){
            if($p['name']==$name AND $p['showd']==0  ){
                return $p['total'];
            }}
    }
    return "";
}

function set_array($array,$value){

    $array[0]   +=   $value->jan;
    $array[1]   +=   $value->feb;
    $array[2]   +=   $value->mar;
    $array[3]   +=   $value->apr;
    $array[4]   +=   $value->may;
    $array[5]   +=   $value->jun;
    $array[6]   +=   $value->jul;
    $array[7]   +=   $value->aug;
    $array[8]   +=   $value->sep;
    $array[9]   +=   $value->oct;
    $array[10]  +=  $value->nov;
    $array[11]  +=  $value->dec;

}

function set_array3($array,$value){
    $array[0]   =   $value[0];
    $array[1]   =   $value[1];
    $array[2]   =   $value[2];
    $array[3]   =   $value[3];
    $array[4]   =   $value[4];
    $array[5]   =   $value[5];
    $array[6]   =   $value[6];
    $array[7]   =   $value[7];
    $array[8]   =   $value[8];
    $array[9]   =   $value[9];
    $array[10]   =  $value[10];
    $array[11]   =  $value[11];
}
function set_array4($array,$value){
    $array[0]   =   $value[0];
    $array[1]   =   $value[1];
    $array[2]   =   $value[2];
    $array[3]   =   $value[3];
    $array[4]   =   $value[4];
    $array[5]   =   $value[5];
    $array[6]   =   $value[6];
    $array[7]   =   $value[7];
    $array[8]   =   $value[8];
    $array[9]   =   $value[9];
    $array[10]   =  $value[10];
    $array[11]   =  $value[11];
}

function set_array2($array,$value){
    $array[0]   =   $value;
    $array[1]   =   $value;
    $array[2]   =   $value;
    $array[3]   =   $value;
    $array[4]   =   $value;
    $array[5]   =   $value;
    $array[6]   =   $value;
    $array[7]   =   $value;
    $array[8]   =   $value;
    $array[9]   =   $value;
    $array[10]   =  $value;
    $array[11]   =  $value;
}

?>