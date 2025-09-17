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
                    <form action="<?php echo base_url('customize/Budget_con/submitForm');?>" method="post">
                        <div class="col-sm-6">

                            <div class="col-sm-4 no-padding" style="border-right: 1px solid white;">
                                <button style="width: 100%;" type="button" class="btn bg-purple btn-flat" onclick="showStandard();"> <i class="fa fa fa-book"></i> Standard</button>
                            </div>
                            <div class="col-sm-4 no-padding" style="border-right: 1px solid white;">
                                <button style="width: 100%;" type="button" class="btn bg-blue btn-flat" onclick="showClass();"> <i class="fa fa-filter"></i> Class</button>
                            </div>
                            <div class="col-sm-4 no-padding" style="border-right: 1px solid white;">
                                <button style="width: 100%;" type="button" class="btn bg-navy btn-flat" onclick="showSite();"> <i class="fa fa fa-code-fork"></i> Site</button>
                            </div>

                            <br/><br/><br/>

                            <div class="form-group" id="class_select" style="display: none">
                                <label class="label-control">Class</label>
                                <br/>

                                <select name="class" id="class" class="form-control" onchange="setClassBudget();" >
                                    <option></option>
                                    <?php
                                    foreach($classList as $row){
                                        echo "<option value='".$row->className."'>".$row->className.'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group" id="site_select" style="display: none">
                                <label class="label-control">Site</label>
                                <br/>

                                <select name="site" id="site" class="form-control" onchange="setSiteBudget();" required>
                                    <option></option>
                                    <?php
                                    foreach($siteList as $row){
                                        echo "<option value='".$row->siteName."'>".$row->siteName.'</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="label-control">Select Budget</label>
                                <br/>

                                <select name="budget" id="budget" class="form-control" required>
                                    <option></option>
                                    <?php
                                    foreach($saved_budgets as $row){
                                        echo "<option style='display:none'  data-class='".$row->class."' data-site='".$row->site."' data-type='".$row->budget_type."' value='".$row->name."'>".$row->name.'</option>';
                                    }
                                    ?>
                                </select>
                            </div>



                            <div class="form-group">
                                <input type="hidden" name="budget_type" id="budget_type" value=""/>
                                <br/>
                                <button type="submit" class="btn btn-primary btn-flat" name="budgetvsactual" value="budgetvsactual"><i class="fa fa-save"></i> View Report</button>
                            </div>
                        </div>
                    </form>
                </div>

                <script>

                    function setClassBudget() {
                        var current =   $("#class").val();
                        $("#budget option").hide();

                        $("#budget").find("[data-class='" + current + "'][data-type='class']").show();
                    }

                    function setSiteBudget() {
                        var current =   $("#site").val();
                        $("#budget option").hide();

                        $("#budget").find("[data-site='" + current + "'][data-type='site']").show();
                    }

                    function showClass() {
                        $("#site_select").hide();
                        $("#class_select").show();
                        $("#budget option").hide();
                        $("#class").val('');
                        $("#site").val('');
                        $("#site").removeAttr("required");
                        $("#class").attr("required",true);
                        $("#budget_type").val('class');
                    }
                    function showSite() {
                        $("#class_select").hide();
                        $("#site_select").show();
                        $("#budget option").hide();
                        $("#class").val('');
                        $("#site").val('');
                        $("#class").removeAttr("required");
                        $("#site").attr("required",true);
                        $("#budget_type").val('site');
                    }
                    function showStandard() {
                        $("#class_select").hide();
                        $("#site_select").hide();

                        $("#class").removeAttr("required");
                        $("#site").removeAttr("required");
                        $("#budget_type").val('standard');
                        var current =   "standard";
                        $("#budget option").hide();
                        $("#budget").find("[data-type='" + current + "']").show();
                    }
                </script>
            <?php }else{ ?>



            <?php

            $month  =   $budget_data[0]->month;
            $budget_year=$budget_data[0]->year;

            $months =   array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
            $months2 =   array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");


            $month_new  =   substr($month,0,3);

            $z          =   1;
            $budget_year_new    =   substr($budget_year,strlen($budget_year)-2,2);

            foreach ($months as $row){
                if($row==$month_new){
                    $month_row  =   $z;
                }
                $z++;
            }

            $zz =   $month_row;
            $year_short = $budget_year_new;
            for($i=1;$i<=12;$i++){
                if($zz>12){
                    $year_short++;
                    $zz=1;
                }

                $month_name =   $months2[$zz-1]." ".$year_short."#".($zz)."#".strtolower($months2[$zz-1]);
                $months[$i-1]=    $month_name;
                $zz++;
            }

            $budget_name    =   "Budget ";

            if($year_short!=$budget_year_new){
                $budget_name.=  $budget_year."-".$year_short;
            }else{
                $budget_name.=  $budget_year;
            }

            $first   =   $months[0];
            $first2  =   $months[count($months)-1];

            $first  =   explode("#",$first);
            $first  =   $first[0];

            $first2  =   explode("#",$first2);
            $first2  =   $first2[0];

            if($pnl=="1"){
                $budget_name.= "(".$first." - ".$first2.")(".$job.") By Profit & loss";
            }else{
                $budget_name.= "(".$first." - ".$first2.")(".$job.") - By Balance Sheet";
            }

            ?>



                <p style="color:red">* If can't see data scroll right</p>

                <div class="col-sm-12" style="overflow: auto;">
                    <h3><?php echo $budget_data[0]->name;?></h3>
                    <table id="example1" class=" change_order_items table table-striped table-condensed- table-bordered">

                        <thead>
                        <tr>
                            <td></td>

                            <?php
                            foreach($months as $row){
                                $rowz   =   explode("#",$row);
                                ?>
                                <th><?php echo $rowz[0];?></th>
                                <th>Budget</th>
                                <th>Over Budget</th>
                                <th>% Of Budget</th>

                            <?php } ?>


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
                                            $kk=0;
                                            foreach($months as $rowx) {
                                                $rowz = explode("#", $rowx);
                                                $sub_show[$key]['total2'][$kk] += $row->{$rowz[2]};


                                                $sub_show[$key]['total3'][$kk] += $row->{"b_".$rowz[2]};

                                                $kk++;
                                            }


                                        }else{
                                            $sub_show[$key]['total']=$row->other5;
                                            $sub_show[$key]['total6']=$row->other6;

                                            $kk=0;
                                            foreach($months as $rowx) {
                                                $rowz = explode("#", $rowx);
                                                $sub_show[$key]['total2'][$kk] = $row->{$rowz[2]};

                                                $sub_show[$key]['total3'][$kk] = $row->{"b_".$rowz[2]};
                                                $kk++;
                                            }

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
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[0]-$last_type_am_month_b[0])/$last_type_am_month_b[0])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1]-$last_type_am_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[1]-$last_type_am_month_b[1])/$last_type_am_month_b[1])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2]-$last_type_am_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[2]-$last_type_am_month_b[2])/$last_type_am_month_b[2])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3]-$last_type_am_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[3]-$last_type_am_month_b[3])/$last_type_am_month_b[3])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4]-$last_type_am_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[4]-$last_type_am_month_b[4])/$last_type_am_month_b[4])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5]-$last_type_am_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[5]-$last_type_am_month_b[5])/$last_type_am_month_b[5])*100,2)."%</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6]-$last_type_am_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[6]-$last_type_am_month_b[6])/$last_type_am_month_b[6])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7]-$last_type_am_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[7]-$last_type_am_month_b[7])/$last_type_am_month_b[7])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8]-$last_type_am_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[8]-$last_type_am_month_b[8])/$last_type_am_month_b[8])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9]-$last_type_am_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[9]-$last_type_am_month_b[9])/$last_type_am_month_b[9])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10]-$last_type_am_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[10]-$last_type_am_month_b[10])/$last_type_am_month_b[10])*100,2)."%</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11]-$last_type_am_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[11]-$last_type_am_month_b[11])/$last_type_am_month_b[11])*100,2)."%</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($last_type_am-$last_type_am6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($last_type_am-$last_type_am6)/$last_type_am6)*100,2)."%</b></td>";

                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                }
                                if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND ($gross_profit!="" OR $gross_profit6!="") ){
                                    echo "<tr><td><b>"."Gross Profit</b></td>";


                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[0]-$gross_profit_month_b[0],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[0]-$gross_profit_month_b[0])/$gross_profit_month_b[0])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[1]-$gross_profit_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[1]-$gross_profit_month_b[1])/$gross_profit_month_b[1])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[2]-$gross_profit_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[2]-$gross_profit_month_b[2])/$gross_profit_month_b[2])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[3]-$gross_profit_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[3]-$gross_profit_month_b[3])/$gross_profit_month_b[3])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[4]-$gross_profit_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[4]-$gross_profit_month_b[4])/$gross_profit_month_b[4])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[5]-$gross_profit_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[5]-$gross_profit_month_b[5])/$gross_profit_month_b[5])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[6]-$gross_profit_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[6]-$gross_profit_month_b[6])/$gross_profit_month_b[0])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[7]-$gross_profit_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[7]-$gross_profit_month_b[7])/$gross_profit_month_b[7])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[8]-$gross_profit_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[8]-$gross_profit_month_b[8])/$gross_profit_month_b[8])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[9]-$gross_profit_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[9]-$gross_profit_month_b[9])/$gross_profit_month_b[9])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[10]-$gross_profit_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[10]-$gross_profit_month_b[10])/$gross_profit_month_b[10])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit_month[11]-$gross_profit_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit_month[11]-$gross_profit_month_b[11])/$gross_profit_month_b[11])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit-$gross_profit6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($gross_profit-$gross_profit6)/$gross_profit6)*100,2)."%</b></td>";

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
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[0]-$total_expense_month[0])-($gross_profit2_month_b[0]-$total_expense_month_b[0]))/($gross_profit2_month_b[0]-$total_expense_month_b[0]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[1]-$total_expense_month[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[1]-$total_expense_month_b[1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[1]-$total_expense_month[1])-($gross_profit2_month_b[1]-$total_expense_month_b[1]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[1]-$total_expense_month[1])-($gross_profit2_month_b[1]-$total_expense_month_b[1]))/($gross_profit2_month_b[1]-$total_expense_month_b[1]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[2]-$total_expense_month[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[2]-$total_expense_month_b[2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[2]-$total_expense_month[2])-($gross_profit2_month_b[2]-$total_expense_month_b[2]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[2]-$total_expense_month[2])-($gross_profit2_month_b[2]-$total_expense_month_b[2]))/($gross_profit2_month_b[2]-$total_expense_month_b[2]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[3]-$total_expense_month[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[3]-$total_expense_month_b[3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[3]-$total_expense_month[3])-($gross_profit2_month_b[3]-$total_expense_month_b[3]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[3]-$total_expense_month[3])-($gross_profit2_month_b[3]-$total_expense_month_b[3]))/($gross_profit2_month_b[3]-$total_expense_month_b[3]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[4]-$total_expense_month[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[4]-$total_expense_month_b[4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[4]-$total_expense_month[4])-($gross_profit2_month_b[4]-$total_expense_month_b[4]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[4]-$total_expense_month[4])-($gross_profit2_month_b[4]-$total_expense_month_b[4]))/($gross_profit2_month_b[4]-$total_expense_month_b[4]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[5]-$total_expense_month[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[5]-$total_expense_month_b[5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[5]-$total_expense_month[5])-($gross_profit2_month_b[5]-$total_expense_month_b[5]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[5]-$total_expense_month[5])-($gross_profit2_month_b[5]-$total_expense_month_b[5]))/($gross_profit2_month_b[5]-$total_expense_month_b[5]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[6]-$total_expense_month[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[6]-$total_expense_month_b[6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[6]-$total_expense_month[6])-($gross_profit2_month_b[6]-$total_expense_month_b[6]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[6]-$total_expense_month[6])-($gross_profit2_month_b[6]-$total_expense_month_b[6]))/($gross_profit2_month_b[6]-$total_expense_month_b[6]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[7]-$total_expense_month[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[7]-$total_expense_month_b[7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[7]-$total_expense_month[7])-($gross_profit2_month_b[7]-$total_expense_month_b[7]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[7]-$total_expense_month[7])-($gross_profit2_month_b[7]-$total_expense_month_b[7]))/($gross_profit2_month_b[7]-$total_expense_month_b[7]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[8]-$total_expense_month[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[8]-$total_expense_month_b[8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[8]-$total_expense_month[8])-($gross_profit2_month_b[8]-$total_expense_month_b[8]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[8]-$total_expense_month[8])-($gross_profit2_month_b[8]-$total_expense_month_b[8]))/($gross_profit2_month_b[8]-$total_expense_month_b[8]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[9]-$total_expense_month[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[9]-$total_expense_month_b[9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[9]-$total_expense_month[9])-($gross_profit2_month_b[9]-$total_expense_month_b[9]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[9]-$total_expense_month[9])-($gross_profit2_month_b[9]-$total_expense_month_b[9]))/($gross_profit2_month_b[9]-$total_expense_month_b[9]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[10]-$total_expense_month[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[10]-$total_expense_month_b[10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[10]-$total_expense_month[10])-($gross_profit2_month_b[10]-$total_expense_month_b[10]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[10]-$total_expense_month[10])-($gross_profit2_month_b[10]-$total_expense_month_b[10]))/($gross_profit2_month_b[10]-$total_expense_month_b[10]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month[11]-$total_expense_month[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2_month_b[11]-$total_expense_month_b[11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2_month[11]-$total_expense_month[11])-($gross_profit2_month_b[11]-$total_expense_month_b[11]),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2_month[11]-$total_expense_month[11])-($gross_profit2_month_b[11]-$total_expense_month_b[11]))/($gross_profit2_month_b[11]-$total_expense_month_b[11]))*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit7-$total_expense6,2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(($gross_profit2-$total_expense)-($gross_profit7-$total_expense6),2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format(((($gross_profit2-$total_expense)-($gross_profit7-$total_expense6))/($gross_profit7-$total_expense6))*100,2)."%</b></td>";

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
                                        $kk=0;
                                        foreach($months as $rowx) {
                                            $rowz = explode("#", $rowx);
                                            $sub_show[$id_array]['total2'][$kk]   =   $row->{$rowz[2]};
                                            $kk++;
                                        }

                                        $sub_show[$id_array]['total3']  =   array();

                                        $kk=0;
                                        foreach($months as $rowx) {
                                            $rowz = explode("#", $rowx);
                                            $sub_show[$id_array]['total3'][$kk] = $row->{"b_".$rowz[2]};
                                            $kk++;
                                        }

                                    }
                                }
                            }

                            ?>

                            <?php
                            if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                if($row->accountType=="Income"){

                                    $gross_profit+= $row->other5;
                                    $gross_profit6+= $row->other6;

                                    $kk=0;
                                    foreach($months as $rowx) {
                                        $rowz = explode("#", $rowx);
                                        $gross_profit_month[$kk] += $row->{$rowz[2]};

                                        $gross_profit_month_b[$kk] += $row->{"b_".$rowz[2]};

                                        $net_income_month[$kk]   +=   $row->{$rowz[2]};

                                        $net_income_month_b[$kk]   +=   $row->{"b_".$rowz[2]};
                                        $kk++;
                                    }
                                    $net_income+= $row->other5;
                                    $net_income6+= $row->other6;

                                }
                                if($row->accountType=="Cost of Goods Sold"){

                                    $gross_profit-= $row->other5;
                                    $gross_profit6-= $row->other6;

                                    $kk=0;
                                    foreach($months as $rowx) {
                                        $rowz = explode("#", $rowx);
                                        $gross_profit_month[$kk] -= $row->{$rowz[2]};

                                        $gross_profit_month_b[$kk] -= $row->{"b_".$rowz[2]};

                                        $net_income_month[$kk]   -=   $row->{$rowz[2]};

                                        $net_income_month_b[$kk]   -=   $row->{"b_".$rowz[2]};

                                        $kk++;
                                    }

                                    $net_income-= $row->other5;
                                    $net_income6-= $row->other6;


                                }

                            }
                            if($row->accountType=="Expense"){


                                $kk=0;
                                foreach($months as $rowx) {
                                    $rowz = explode("#", $rowx);
                                    $total_expense_month[$kk] += $row->{$rowz[2]};

                                    $total_expense_month_b[$kk] += $row->{"b_".$rowz[2]};

                                    $net_income_month[$kk]   -=   $row->{$rowz[2]};

                                    $net_income_month_b[$kk]   -=   $row->{"b_".$rowz[2]};

                                    $kk++;
                                }

                                $total_expense+= $row->other5;
                                $total_expense6+= $row->other6;

                                $net_income-= $row->other5;
                                $net_income6-= $row->other6;

                            }
                            if($row->accountType=="Other Income"){

                                $kk=0;
                                foreach($months as $rowx) {
                                    $rowz = explode("#", $rowx);
                                    $net_income_month[$kk] += $row->{$rowz[2]};

                                    $net_income_month_b[$kk] += $row->{"b_".$rowz[2]};
                                    $kk++;
                                }
                                $net_income+= $row->other5;
                                $net_income6+= $row->other6;
                            }
                            if($row->accountType=="Other Expense"){
                                $kk=0;
                                foreach($months as $rowx) {
                                    $rowz = explode("#", $rowx);
                                    $net_income_month[$kk] -= $row->{$rowz[2]};

                                    $net_income_month_b[$kk] -= $row->{"b_".$rowz[2]};
                                    $k++;
                                }
                                $net_income-= $row->other5;
                                $net_income2-= $row->other6;
                            }
                            $last_type_am+=$row->other5;
                            $last_type_am6+=$row->other6;

                            $kk=0;
                            foreach($months as $rowx) {
                                $rowz = explode("#", $rowx);
                                $last_type_am_month[$kk] += $row->{$rowz[2]};

                                $last_type_am_month_b[$kk] += $row->{"b_".$rowz[2]};

                                $kk++;
                            }

                            if($row->subof!=null AND $row->subof!=""){
                                ?>
                                <tr>
                                    <td><b><?php echo $spaces.$row->accountName;?></b></td>

                                    <?php
                                    foreach($months as $rowx) {
                                        $rowz = explode("#", $rowx);
                                        ?>
                                        <td style='text-align: right;'><?php echo number_format($row->{$rowz[2]}, 2); ?></td>
                                        <td style='text-align: right;'><?php echo number_format($row->{"b_".$rowz[2]}, 2); ?></td>
                                        <td style='text-align: right;'><?php echo number_format($row->{$rowz[2]} - $row->{"b_".$rowz[2]}, 2); ?></td>
                                        <td style='text-align: right;'><?php echo number_format((($row->{$rowz[2]} - $row->{"b_".$rowz[2]}) / $row->{"b_".$rowz[2]}) * 100, 2); ?>
                                            %
                                        </td>

                                        <?php
                                    }
                                    ?>

                                    <td style='text-align: right;'><?php echo number_format($row->other5,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other5-$row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format((($row->other5-$row->other6)/$row->other6)*100,2);?>%</td>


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

                                    <?php
                                    foreach($months as $rowx) {
                                        $rowz = explode("#", $rowx);

                                        ?>
                                        <td style='text-align: right;'><?php echo number_format($row->{$rowz[2]}, 2); ?></td>
                                        <td style='text-align: right;'><?php echo number_format($row->{"b_".$rowz[2]}, 2); ?></td>
                                        <td style='text-align: right;'><?php echo number_format($row->{$rowz[2]} - $row->{"b_".$rowz[2]}, 2); ?></td>
                                        <td style='text-align: right;'><?php echo number_format((($row->{$rowz[2]} - $row->{"b_".$rowz[2]}) / $row->{"b_".$rowz[2]}) * 100, 2); ?>
                                            %
                                        </td>

                                        <?php
                                    }
                                    ?>

                                    <td style='text-align: right;'><?php echo number_format($row->other5,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format($row->other5-$row->other6,2);?></td>
                                    <td style='text-align: right;'><?php echo number_format((($row->other5-$row->other6)/$row->other6)*100,2);?>%</td>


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
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][0]-$sub_show[$s]['total3'][0])/$sub_show[$s]['total3'][0])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][1]-$sub_show[$s]['total3'][1],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][1]-$sub_show[$s]['total3'][1])/$sub_show[$s]['total3'][1])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][2]-$sub_show[$s]['total3'][2],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][2]-$sub_show[$s]['total3'][2])/$sub_show[$s]['total3'][2])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][3]-$sub_show[$s]['total3'][3],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][3]-$sub_show[$s]['total3'][3])/$sub_show[$s]['total3'][3])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][4]-$sub_show[$s]['total3'][4],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][4]-$sub_show[$s]['total3'][4])/$sub_show[$s]['total3'][4])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][5]-$sub_show[$s]['total3'][5],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][5]-$sub_show[$s]['total3'][5])/$sub_show[$s]['total3'][5])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][6]-$sub_show[$s]['total3'][6],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][6]-$sub_show[$s]['total3'][6])/$sub_show[$s]['total3'][6])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][7]-$sub_show[$s]['total3'][7],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][7]-$sub_show[$s]['total3'][7])/$sub_show[$s]['total3'][7])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][8]-$sub_show[$s]['total3'][8],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][8]-$sub_show[$s]['total3'][8])/$sub_show[$s]['total3'][8])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][9]-$sub_show[$s]['total3'][9],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][9]-$sub_show[$s]['total3'][9])/$sub_show[$s]['total3'][9])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][10]-$sub_show[$s]['total3'][10],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][10]-$sub_show[$s]['total3'][10])/$sub_show[$s]['total3'][10])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total3'][11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total2'][11]-$sub_show[$s]['total3'][11],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total2'][11]-$sub_show[$s]['total3'][11])/$sub_show[$s]['total3'][11])*100,2)."%</b></td>";

                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total'],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total6'],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format($sub_show[$s]['total']-$sub_show[$s]['total6'],2)."</b></td>";
                                    echo "<td style='text-align: right;'><b>".number_format((($sub_show[$s]['total']-$sub_show[$s]['total6'])/$sub_show[$s]['total6'])*100,2)."%</b></td>";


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
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[0]-$last_type_am_month_b[0])/$last_type_am_month_b[0])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[1],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[1]-$last_type_am_month_b[1],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[1]-$last_type_am_month_b[1])/$last_type_am_month_b[1])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[2],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[2]-$last_type_am_month_b[2],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[2]-$last_type_am_month_b[2])/$last_type_am_month_b[2])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[3],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[3]-$last_type_am_month_b[3],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[3]-$last_type_am_month_b[3])/$last_type_am_month_b[3])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[4],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[4]-$last_type_am_month_b[4],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[4]-$last_type_am_month_b[4])/$last_type_am_month_b[4])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[5],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[5]-$last_type_am_month_b[5],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[5]-$last_type_am_month_b[5])/$last_type_am_month_b[5])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[6],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[6]-$last_type_am_month_b[6],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[6]-$last_type_am_month_b[6])/$last_type_am_month_b[6])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[7],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[7]-$last_type_am_month_b[7],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[7]-$last_type_am_month_b[7])/$last_type_am_month_b[7])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[8],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[8]-$last_type_am_month_b[8],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[8]-$last_type_am_month_b[8])/$last_type_am_month_b[8])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[9],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[9]-$last_type_am_month_b[9],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[9]-$last_type_am_month_b[9])/$last_type_am_month_b[9])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[10],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[10]-$last_type_am_month_b[10],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[10]-$last_type_am_month_b[10])/$last_type_am_month_b[10])*100,2)."%</b></td>";



                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month_b[11],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am_month[11]-$last_type_am_month_b[11],2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am_month[11]-$last_type_am_month_b[11])/$last_type_am_month_b[11])*100,2)."%</b></td>";

                            echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am6,2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format($last_type_am-$last_type_am6,2)."</b></td>";
                            echo "<td style='text-align: right;'><b>".number_format((($last_type_am-$last_type_am6)/$last_type_am6)*100,2)."%</b></td>";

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
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[0]-$net_income_month_b[0])/$net_income_month_b[0])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[1],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[1],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[1]-$net_income_month_b[1],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[1]-$net_income_month_b[1])/$net_income_month_b[1])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[2],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[2],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[2]-$net_income_month_b[2],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[2]-$net_income_month_b[2])/$net_income_month_b[2])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[3],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[3],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[3]-$net_income_month_b[3],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[3]-$net_income_month_b[3])/$net_income_month_b[3])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[4],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[4],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[4]-$net_income_month_b[4],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[4]-$net_income_month_b[4])/$net_income_month_b[4])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[5],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[5],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[5]-$net_income_month_b[5],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[5]-$net_income_month_b[5])/$net_income_month_b[5])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[6],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[6],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[6]-$net_income_month_b[6],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[6]-$net_income_month_b[6])/$net_income_month_b[6])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[7],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[7],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[7]-$net_income_month_b[7],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[7]-$net_income_month_b[7])/$net_income_month_b[7])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[8],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[8],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[8]-$net_income_month_b[8],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[8]-$net_income_month_b[8])/$net_income_month_b[8])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[9],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[9],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[9]-$net_income_month_b[9],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[9]-$net_income_month_b[9])/$net_income_month_b[9])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[10],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[10],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[10]-$net_income_month_b[10],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[10]-$net_income_month_b[10])/$net_income_month_b[10])*100,2)."%</b></td>";


                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[11],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month_b[11],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income_month[11]-$net_income_month_b[11],2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income_month[11]-$net_income_month_b[11])/$net_income_month_b[11])*100,2)."%</b></td>";

                        echo "<td style='text-align: right;'><b>".number_format($net_income,2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income6,2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format($net_income-$net_income6,2)."</b></td>";
                        echo "<td style='text-align: right;'><b>".number_format((($net_income-$net_income6)/$net_income6)*100,2)."%</b></td>";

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
        showStandard();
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

function set_array($array,$value,$months){
    $k=0;
    foreach($months as $rowx) {
        $rowz = explode("#", $rowx);
        $array[$k] += $value->{$rowz[2]};
        $k++;
    }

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