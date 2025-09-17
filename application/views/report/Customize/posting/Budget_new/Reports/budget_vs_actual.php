<div class="content-wrapper" id="content-wrapper">
    <section class="content-header">
        
        <div class="col-md-4">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Budget Vs Actual
            </h1>
        </div>
        <div class="col-md-6 pull-right no-padding" style="text-align: right">
            <label for="submit"  class="btn btn-info btn-flat hide" style="margin-bottom: 5px;"><i class="fa fa-list "></i> View Report</label>
            <button type="button" data-table="example1" data-table-cols="11" data-table-export-name="Budget Vs Actual" data-table-export-heading="Budget Vs Actual"  value="create_excel" name="create_excel" id="btnCreateExcel" class="excel-export btn bg-olive btn-flat" style="margin-bottom: 5px;"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
        </div>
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
                    <form id="budget_form" action="<?php echo base_url('customize/Budget_con_new/submitForm');?>" method="post">

                        <input type="hidden" name="show_given_date_data" id="show_given_date_data" value="F">
                        <input type="hidden" name="last_posted_date" id="last_posted_date" value="<?php  echo $this->lastpostingDate[0]->date;?>">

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
                                <button type="submit" class="btn btn-primary btn-flat hidden" name="budgetvsactual" id="budgetvsactual" value="budgetvsactual"><i class="fa fa-save"></i> 1 View Report</button> <!-- HIDE - MHP 2022/06/13 Ja000631 -->
                                <button type="button" class="btn btn-primary btn-flat" onclick="OpenModel();" ><i class="fa fa-save"></i> 1 View Report</button> <!-- ADDED - MHP 2022/06/13 Ja000631 -->
                            </div>
                        </div>

                        <div class="col-sm-8 pull-right hide">
                            <button type="button" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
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
                    <script>
                            window.onload=function () {

                                $("body").addClass('sidebar-collapse');
                                $(".date-picker2").datepicker( {
                                    format: "yyyy",
                                    viewMode: "years",
                                    minViewMode: "years"
                                });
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

                <div class="panel">
                    <div class="panel-body">
                        <div class="clearfix"></div>
                        <form class="form-horizontal" action="<?php echo base_url('customize/Budget_con_new/submit_budget_vs_actual'); ?>" method="post">
                        <input type="text" id="txtBudgetSelected" hidden name="txtBudgetSelected" value="<?php echo $budget_data[0]->name;?>">
                        <input type="text" id="txtBudget_type" hidden name="txtBudget_type" value="<?php if(!empty($budget_type)){echo $budget_type;}else{echo $budget_type_selected;} ?>"> 
                            <div class="box-body">
                                    <script>
                            window.onload=function () {

                                $("body").addClass('sidebar-collapse');

                                

                                $(".date-picker2").datepicker( {
                                    format: "yyyy",
                                    viewMode: "years",
                                    minViewMode: "years"
                                });

                                

                            }
                                    </script>

                                <div class="col-sm-4 hide">
                                    <div class="">
                                        <label for="from" class="col-sm-2 control-label"> Year: </label>
                                        <div class="col-sm-8 no-padding ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker2 required" value="<?php echo $from; ?>"data-date-format="yyyy"  name="from" id="from" placeholder="">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                            </div>
                                            <?php echo form_error('from'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4 hide">
                                    <div class="">
                                        <label for="from" class="col-sm-2 control-label"> From: </label>
                                        <div class="col-sm-8 no-padding ">
                                            <select name="selFromMonth" id="selFromMonth" class="form-control">
                                                <option value="1" data-colnum='10'  <?php if(empty($monthFromSelected)){echo 'selected';}else if($monthFromSelected == '1'){echo 'selected';}?>>January</option>
                                                <option value="2" data-colnum='11'  <?php if($monthFromSelected == '2'){echo 'selected';}?>>February</option>
                                                <option value="3" data-colnum='12'  <?php if($monthFromSelected == '3'){echo 'selected';}?>>March</option>
                                                <option value="4" data-colnum='1' <?php if($monthFromSelected == '4'){echo 'selected';}?>>April</option>
                                                <option value="5" data-colnum='2'  <?php if($monthFromSelected == '5'){echo 'selected';}?>>May</option>
                                                <option value="6" data-colnum='3'  <?php if($monthFromSelected == '6'){echo 'selected';}?>>June</option>
                                                <option value="7" data-colnum='4'  <?php if($monthFromSelected == '7'){echo 'selected';}?>>July</option>
                                                <option value="8" data-colnum='5'  <?php if($monthFromSelected == '8'){echo 'selected';}?>>August</option>
                                                <option value="9" data-colnum='6'  <?php if($monthFromSelected == '9'){echo 'selected';}?>>September</option>
                                                <option value="10" data-colnum='7'  <?php if($monthFromSelected == '10'){echo 'selected';}?>>October</option>
                                                <option value="11" data-colnum='8'  <?php if($monthFromSelected == '11'){echo 'selected';}?>>November</option>
                                                <option value="12" data-colnum='9'  <?php if($monthFromSelected == '12'){echo 'selected';}?>>December</option>
                                            </select>
                                            <?php echo form_error('from'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="">
                                        <label for="from" class="col-sm-3 control-label"> Month: </label>
                                        <div class="col-sm-8 no-padding ">
                                        <select name="selToMonth" id="selToMonth" class="form-control" onchange="columnHideByMonth();">
                                            <option value="">--- Select Month ---</option>

                                        <?php 
                                        $MonthNo = 1;
                                        foreach($months as $row){  
                                            $rowz   =   explode("#",$row);
                                            ?>
                                            <option value="<?php echo $MonthNo;?>"><?php echo $rowz[0];?></option>

                                        <?php $MonthNo++; } ?>

                                                <!-- <option value="1" <?php if($monthToSelected == '1'){echo 'selected';}?>>January</option>
                                                <option value="2" <?php if($monthToSelected == '2'){echo 'selected';}?>>February</option>
                                                <option value="3" <?php if($monthToSelected == '3'){echo 'selected';}?>>March</option>
                                                <option value="4" <?php if($monthToSelected == '4'){echo 'selected';}?>>April</option>
                                                <option value="5" <?php if($monthToSelected == '5'){echo 'selected';}?>>May</option>
                                                <option value="6" <?php if($monthToSelected == '6'){echo 'selected';}?>>June</option>
                                                <option value="7" <?php if($monthToSelected == '7'){echo 'selected';}?>>July</option>
                                                <option value="8" <?php if($monthToSelected == '8'){echo 'selected';}?>>August</option>
                                                <option value="9" <?php if($monthToSelected == '9'){echo 'selected';}?>>September</option>
                                                <option value="10" <?php if($monthToSelected == '10'){echo 'selected';}?>>October</option>
                                                <option value="11" <?php if($monthToSelected == '11'){echo 'selected';}?>>November</option>
                                                <option value="12" <?php if(empty($monthToSelected)){echo 'selected';}else if($monthToSelected == '12'){echo 'selected';}?>>December</option> -->
                                            </select>
                                            <?php echo form_error('from'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- /.box-body -->

                            <div class="box-footer hide">
                                <div class="col-sm-4 btn-toolbar "></div>
                                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                    <button type="reset"  id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                    <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                    <button type="submit" value="view_report" name="submit"  id="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                </div>
                            </div><!-- /.box-footer -->
                        </form>
                        <!--<hr>-->
                    </div>
                </div>


            



                    <p style="color:red">* If can't see data scroll right</p>
                    <h3><?php echo $budget_data[0]->name;?></h3>
                    <div class="col-sm-12 example no-padding" style="overflow: auto;">
                       
                    <table id="example1" class=" change_order_items table table-striped table-condensed- table-bordered">

                        <thead>
                        <tr>
                            <td hidden></td>
                            <th>Account No</th>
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

                        // $space          =   "&nbsp;";
                        // $space2          =   "&nbsp;&nbsp;&nbsp;";
                        // $last_space          =   "";

                        $space          =   "";
                        $space2          =   "";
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
                                    echo "<tr><td hidden></td><td></td><td><b>Total ".$last_type."</b></td>";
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
                                    echo "<tr><td hidden></td><td></td><td><b>"."Gross Profit</b></td>";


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
                                    echo "<tr><td hidden></td><td></td><td><b>"."Net Ordinary Income</b></td>";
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
                                echo "<tr><td hidden></td><td></td><td><b>".$row->accountType."</b></td>";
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
                                        echo "<tr><td hidden></td><td></td><td><b>".$last_space.$subs."</b></td>";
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
                                    <td hidden></td>
                                     <td><?php echo $row->acc_no;?></td>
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
                                    <td hidden></td>
                                    <td><?php echo $row->acc_no;?></td>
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
                                    echo "<tr><td hidden></td><td></td><td><b>".$sub_show[$s]['space']."Total ".$sub_show[$s]['name']."</b></td>";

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
                            echo "<tr><td hidden></td><td></td><td><b>Total ".$last_type."</b></td>";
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
                            echo "<tr><td hidden></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
                        }
                        ?>
                        <?php
                        echo "<tr><td hidden></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
                        echo "<tr><td hidden></td><td></td><td><b>Total Profit / Loss</b></td>";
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
                        echo "<tr><td hidden></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td> </tr> ";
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

<script>
$(document).ready(function() {
    $(".example").freezeTable({
    'columnNum': 3
    });

    var from = $('#selToMonth').val();
   
    if (from == '') {
        $('#btnCreateExcel').attr('data-table-cols','54');
    } 
});

function columnHideByMonth() {
    var from = $('#selToMonth').val();
//  var to = $('#selToMonth').val();
    for(var x=1;x<13;x++){
        // if(x < from || x > to){ 
            if(from!=x){
            var num = (x*4); 
            console.log(x+' '+num); 
            $('#example1 th:nth-child('+num+')').hide();
            $("#example1 th:nth-child("+num+")").addClass('remove'); 
            $('#example1 th:nth-child('+(num+1)+')').hide(); 
            $("#example1 th:nth-child("+(num+1)+")").addClass('remove'); 
            $('#example1 th:nth-child('+(num+2)+')').hide(); 
            $("#example1 th:nth-child("+(num+2)+")").addClass('remove'); 
            $('#example1 th:nth-child('+(num+3)+')').hide(); 
            $("#example1 th:nth-child("+(num+3)+")").addClass('remove'); 

            $('#example1 td:nth-child('+num+')').hide(); 
            $("#example1 td:nth-child("+num+")").addClass('remove'); 
            $('#example1 td:nth-child('+(num+1)+')').hide(); 
            $("#example1 td:nth-child("+(num+1)+")").addClass('remove');
            $('#example1 td:nth-child('+(num+2)+')').hide(); 
            $("#example1 td:nth-child("+(num+2)+")").addClass('remove'); 
            $('#example1 td:nth-child('+(num+3)+')').hide(); 
            $("#example1 td:nth-child("+(num+3)+")").addClass('remove');
        }else{
            var num = (x*4);
            // console.log(x+' '+num); 
            $('#example1 th:nth-child('+num+')').show();
            $("#example1 th:nth-child("+num+")").removeClass('remove'); 
            $('#example1 th:nth-child('+(num+1)+')').show(); 
            $("#example1 th:nth-child("+(num+1)+")").removeClass('remove'); 
            $('#example1 th:nth-child('+(num+2)+')').show(); 
            $("#example1 th:nth-child("+(num+2)+")").removeClass('remove'); 
            $('#example1 th:nth-child('+(num+3)+')').show(); 
            $("#example1 th:nth-child("+(num+3)+")").removeClass('remove'); 

            $('#example1 td:nth-child('+num+')').show(); 
            $("#example1 td:nth-child("+num+")").removeClass('remove'); 
            $('#example1 td:nth-child('+(num+1)+')').show(); 
            $("#example1 td:nth-child("+(num+1)+")").removeClass('remove');
            $('#example1 td:nth-child('+(num+2)+')').show(); 
            $("#example1 td:nth-child("+(num+2)+")").removeClass('remove'); 
            $('#example1 td:nth-child('+(num+3)+')').show(); 
            $("#example1 td:nth-child("+(num+3)+")").removeClass('remove');
        } 
       
    }

    $(".example").freezeTable('destroy');
    $('#btnCreateExcel').attr('data-table-cols','10');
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

<!-- =========================== MHP 2022/06/13 Ja000631 - start ========================= -->
<script>

    function OpenModel() {
        let budget_type  = $("#budget_type").val();
        let budget = $("#budget").val();

        if(budget_type=='standard'){

            if(budget==""){
                $('#Error_Modal').modal('show');
                $('#Error_Modal_Message p').html('Please Select a Budget');
            }else{
                $('#notificationModal_2').modal('show');
            }

        }else if(budget_type=='class'){

            let class_selected = $("#class").val();

            if(budget=="" || class_selected==""){
                $('#Error_Modal').modal('show');
                $('#Error_Modal_Message p').html('Please Select a Class and a Budget');
            }else{
                $('#notificationModal_2').modal('show');
            }

        }else if(budget_type=='site'){

            let site_selected = $("#site").val();

            if(budget=="" || site_selected ==""){
                $('#Error_Modal').modal('show');
                $('#Error_Modal_Message p').html('Please Select a Site and a Budget');
            }else{
                $('#notificationModal_2').modal('show');
            }

        }else{
            alert("Select a budget Option");
        }
    }

</script>

<div id="notificationModal_2" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Notification</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <p>Your last postion date is <?php   echo $this->lastpostingDate[0]->date;?>. Therefore your Report Generate to till <?php echo $this->lastpostingDate[0]->date;?>. Do you want consider after posting date transactions? </p>
            </div>
            <div class="modal-footer">
                <center>
                    <button onclick="$('#show_given_date_data').val('T');$('#budgetvsactual').trigger('click');" data-dismiss="modal" class="btn btn-success">OK</button>
                    <button onclick="$('#show_given_date_data').val('F');$('#budgetvsactual').trigger('click');" data-dismiss="modal" class="btn btn-danger">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>

<div id="Error_Modal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Validation</h4>
            </div>
            <div class="modal-body" id="Error_Modal_Message" style="text-align: center;">
                <p></p>
            </div>
            <div class="modal-footer">
                <center>
                    <button onclick="" data-dismiss="modal" class="btn btn-success">OK</button>
                </center>
            </div>
        </div>

    </div>
</div>

<!-- =========================== MHP 2022/06/13 Ja000631 - end ========================= -->