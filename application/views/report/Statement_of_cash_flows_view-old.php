<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) JE -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Statement of Cash Flows<?php
            $siteorclass = $this->input->post("filter");
            if ($siteorclass == "Site") {
                echo "By Site";
            }
            if ($siteorclass == "Class") {
                echo "By Class";
            }
            ?>
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                        ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("success_msg", "");
                    }
                    ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) {
                        ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>
                    <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body well">
                <!--***********************Start creating your amazing application!**********************-->
                <div class="box box-primary col-sm-10">
                    <div class="box-header with-border">
                        <!--<h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <div class="panel panel-primary">
                        <div class="panel-heading"><h4->Filter Panel</h4-></div>
                        <div class="panel-body">
                            <form class="form-horizontal" action="<?php echo base_url('Statement_of_cash_flows_con/submit_socf_Report'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Dates:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9">
                                                <select name="dates"  id="dates" class="form-control required" onchange="change_datePickers();">
                                                    <option value="All" <?php if ($dates == 'All') echo 'selected'; ?> >All</option>
                                                    <option value="Today" <?php if ($dates == 'Today') echo 'selected'; ?> >Today</option>
                                                    <option value="This Week" <?php if ($dates == 'This Week') echo 'selected'; ?> >This Week</option>
                                                    <option value="This Month" <?php if ($dates == 'This Month') echo 'selected'; ?> >This Month</option>
                                                    <option value="Last Week" <?php if ($dates == 'Last Week') echo 'selected'; ?> >Last Week</option>
                                                    <option value="Last Month" <?php if ($dates == 'Last Month') echo 'selected'; ?> >Last Month</option>
                                                    <option value="This Financial Year" <?php if ($dates == 'This Financial Year') echo 'selected'; ?> >This Financial Year</option>
                                                    <option value="Last Financial Year" <?php if ($dates == 'Last Financial Year') echo 'selected'; ?> >Last Financial Year</option>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                            function change_datePickers(){
                                                var value = $('#dates').val();
//                                                alert(value);
                                                var from, to;
                                                var today = new Date();

                                                var dd = today.getDate();
                                                if (dd < 10)
                                                    dd = '0' + dd;

                                                var mm = today.getMonth() + 1; //January is 0!
                                                var yyyy = today.getFullYear();

                                                today_date = yyyy + '-' + mm + '-' + dd;
//                                                alert(dd);
//                                                alert(yyyy+'-'+mm+'-'+dd);
                                                if (value == "All") { // ok
                                                      from = "<?php echo $this->superFrom;?>";
                                                    to = today_date;
                                                }
                                                if (value == "Today") { // ok
                                                    from = today_date;
                                                    to = today_date;
                                                }
                                                if (value == "This Month") {
                                                    from = yyyy + '-' + mm + '-01';
//                                                    var last_day = new Date(yyyy, mm, 0).getDate();
//                                                    to = yyyy+'-'+mm +'-'+last_day;
                                                    var last_day = new Date(yyyy, mm, 0).getDate();
                                                    to = yyyy + '-' + (mm) + '-' + last_day;
//                                                    to = today_date;
                                                }
                                                if (value == "This Week") {

//                                                    var d = new Date();
                                                    //alert(d);
                                                    var day = today.getDay();
//                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                                                    var diff = today.getDate() - day;
                                                    //alert(d.setDate(diff));
                                                    var x = new Date(today.setDate(diff));
//                                                    console.log(x);
                                                    //alert(x);
//                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                    from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                    to = today_date;
                                                }
                                                if (value == "Last Week") {
                                                    var day = today.getDay();
//                                                    alert(day);
//                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                                                    var diff = today.getDate() - day + (day == 0 ? -12 : -6);
                                                    var diff2 = today.getDate() - day + (day == 0 ? -6 : 0);
//                                                    alert('diff '+(diff));
                                                    var x = new Date(today.setDate(diff));
                                                    var y = new Date(today.setDate(diff2));
//                                                    alert(x);
//                                                    alert(y);
//                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                                                    from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                                                    to = y.getFullYear() + '-' + (y.getMonth() + 1) + '-' + y.getDate();
                                                }
                                                if (value == "Last Month") {
                                                    from = yyyy + '-' + (mm - 1) + '-01';
                                                    var last_day = new Date(yyyy, mm - 1, 0).getDate();
                                                    to = yyyy + '-' + (mm - 1) + '-' + last_day;
                                                }
                                                if (value == "This Financial Year") {
                                                    from = (yyyy - 1) + '-04-01';
                                                    to = (yyyy) + '-03-31';
                                                }
                                                if (value == "Last Financial Year") {
                                                    from = (yyyy - 2) + '-04-01';
                                                    to = (yyyy - 1) + '-03-31';
                                                }
                                                console.log(from);
                                                console.log(to);
                                                $('#from').val(from);
                                                $('#to').val(to);
                                                
                                                 $('#from').datepicker('setDate', $('#from').val());
                                                 $('#to').datepicker('setDate', $('#to').val());
                                            }
                                        </script>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> From: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-4 control-label"> To: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-body hide">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-3 control-label"> filter: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
                                                <select name="filter"  id="filter" class="form-control required" onchange="loadSite_class()" >
                                                    <option value="Select"<?php
                                                    if ($fillter_item == 'Select') {
                                                        echo 'selected';
                                                    }
                                                    ?>>--Select--</option>
                                                    <option value="Site"<?php
                                                    if ($fillter_item == 'Site') {
                                                        echo 'selected';
                                                    }
                                                    ?>>Site</option>
                                                    <option value="Class"<?php
                                                    if ($fillter_item == 'Class') {
                                                        echo 'selected';
                                                    }
                                                    ?>>Class</option>

                                                </select>
                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $(document).ready(function () {
//                                            loadSite_class();
                                        });
                                        function loadSite_class() {
                                            var classSite = document.getElementById("filter").value;
                                            if (classSite != 'Select') {
                                                $.ajax({
                                                    url: "<?php echo base_url("Report/loadSite_class"); ?>",
                                                    type: 'POST',
                                                    data: {
                                                        "classSite": classSite,
                                                    },
                                                    success: function (data) {
                                                        var json_value = JSON.parse(data);
                                                        var str = "<option value=''>Select</option>";
                                                        for (var i = 0; i < json_value.length; i++) {
                                                            str += "<option value='" + json_value[i].name + "'>" + json_value[i].name + "</option> ";
                                                        }
                                                        document.getElementById('site_class').innerHTML = str;
                                                    }
                                                });
                                            }

                                        }

                                    </script>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-3 control-label"> Site/Class:&nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
                                                <select name="site_class"  id="site_class" class="form-control required" onchange=" " >
                                                    <option value="">Select</option>
                                                    <?php
                                                    foreach ($site_class_list as $list) {
                                                        ?>
                                                        <option  value="<?php echo $list->name; ?>"<?php
                                                        if ($selectedSite_class == $list->name) {
                                                            echo 'selected';
                                                        }
                                                        ?>><?php echo $list->name; ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                    <!--                                                    <option value="All">All</option>
                                                                                                        <option value="Unclassified">Unclassified</option>
                                                    -->
                                                </select>
                                                <?php echo form_error('site'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- /.box-body -->

                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body">
                                <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered">
                                    <thead>
                                    </thead>
                                    <tbody>
                                    <?PHP

                                    $totalBankIncome=0;
                                    $totalIncome=0;
                                    $totalCOG=0;
                                    $totalExpenses=0;
                                    $totalOExpenses=0;
                                    $totalOIncome=0;
                                    if (!empty($table_data2)) {
                                        if (isset($fillter)) {

//                                            foreach ($fillter as $name) {

                                                foreach ($table_data2 as $row) {
                                                    if ($row->accountType == "Income" ) {
                                                        $totalIncome+=($row->other4 * 1);
                                                    }

                                                    if ($row->accountType == "Cost of Goods Sold" ) {
                                                        $totalCOG+=($row->other4);
                                                    }

                                                    if ($row->accountType == "Expense" ) {
                                                        $totalExpenses+=($row->other4);
                                                    }
//                                                    if ($row->accountType == "Other Expense" ) {
//                                                        $totalOExpenses+=($row->other4);
//
//                                                    }if ($row->accountType == "Other Income" ) {
//                                                        $totalOIncome+=($row->other4 * 1);
//                                                    }
//                                                    $net_incomes = ($totalIncome - $totalCOG - $totalExpenses) + $totalOIncome - $totalOExpenses;
                                                    $net_incomes = ($totalIncome - $totalCOG - $totalExpenses);

                                                }
//                                                print_r($net_incomes);
//                                            }
//                                            echo "netsAll";

                                        }
                                    }else{
                                        $net_incomes =0.00;
                                    }
                                    if (!empty($table_data)) {

//                                            foreach ($fillter as $name) {

                                            foreach ($table_data as $row) {
                                                $totalBankIncome;
                                                if ($row->accounttype == "Bank" ) {
                                                    $totalBankIncome+=($row->other1 * -1);
                                                }
                                            }
//                                                print_r($net_incomes);
//                                            }
//                                            echo "netsAll";
                                    }else{
                                        $totalBankIncome =0.00;
                                    }

//                                    print_r($totalBankIncome);

                                    $tree_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                    $two_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                    $one_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                    $style_one ="style='font-weight: bold;'";

                                    ?>
                                    <tr>
                                        <td <?PHP echo $style_one;?>><?PHP echo $one_tab;?>
                                            OPERATING ACTIVITIES
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><?PHP echo $two_tab;?>
                                            Net Income
                                        </td>
                                        <td style="text-align: right;" >
                                            <b><?php echo number_format($net_incomes, '2', '.', ','); ?></b>
                                        </td>
                                        <td>
                                            &nbsp;
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <b><?PHP echo $two_tab;?>
                                                Adjustments to reconcile Net Income to net cash provided by operations:
                                            </b>
                                        </td>
                                    </tr>
                                    <?PHP
                                    foreach ($table_data as $t_data) {
                                        foreach ($acc_names1 as $acc_name1) {
                                            ?>

                                            <tr>

                                                <?php
                                                if ($t_data->accountName == $acc_name1->accountName) {
                                                    ?>
                                                    <td>
                                                        <?PHP echo $tree_tab . $acc_name1->accountName; ?>
                                                    </td>
                                                    <td style="text-align: right;">
                                                        <?PHP echo number_format($t_data->other1 * -1, '2', '.', ','); ?>
                                                    </td>
                                                    <?php
                                                }
                                                ?>

                                            </tr>

                                            <?PHP
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td>
                                            <b><?PHP echo $two_tab;?>
                                                Net cash provided by Operating Activities
                                            </b>
                                        </td>
                                        <td style="text-align: right;">
                                            <hr style="background-color: #0c0c0c; height: 1px; margin-bottom: 2px; margin-top: 0px;">
                                            <?PHP
                                            $net_ope_activities=0;
                                            foreach ($table_data as $t_data) {
                                                $net_ope_activities;
                                                foreach ($acc_names1 as $acc_name1) {
                                                    $net_ope_activities;

                                                    if ($t_data->accountName == $acc_name1->accountName) {
                                                        $net_ope_activities +=$t_data->other1 * -1;
                                                    }


                                                }

                                            }
                                            $all_net_ope_activities =$net_ope_activities+$net_incomes;
                                            echo "<b>".number_format($all_net_ope_activities, '2', '.', ',')."</b>";
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td <?PHP echo $style_one;?>><?PHP echo $one_tab;?>
                                            INVESTING ACTIVITIES
                                        </td>
                                    </tr>

                                    <?PHP
                                    foreach ($table_data as $t_data) {
                                        foreach ($acc_names2 as $acc_name2) {
                                            ?>
                                            <tr>
                                                <?php
                                                if ($t_data->accountName == $acc_name2->accountName) {
                                                    ?>
                                                    <td>
                                                        <?PHP echo $tree_tab . $acc_name2->accountName; ?>
                                                    </td>
                                                    <td style="text-align: right;">
                                                        <?PHP echo number_format($t_data->other1 * -1, '2', '.', ','); ?>
                                                    </td>
                                                    <?php
                                                }
                                                ?>
                                            </tr>
                                            <?PHP
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td>
                                            <b><?PHP echo $two_tab;?>
                                                Net cash provided by Investing Activities
                                            </b>
                                        </td>
                                        <td style="text-align: right;">
                                            <hr style="background-color: #0c0c0c; height: 1px; margin-bottom: 2px; margin-top: 0px;">
                                            <?PHP
                                            $net_inve_activities=0;
                                            foreach ($table_data as $t_data) {
                                                $net_inve_activities;
                                                foreach ($acc_names2 as $acc_name2) {
                                                    $net_inve_activities;

                                                    if ($t_data->accountName == $acc_name2->accountName) {
                                                        $net_inve_activities +=$t_data->other1 * -1;
                                                    }


                                                }

                                            }
                                            $all_net_inve_activities =$net_inve_activities;
                                            echo "<b>".number_format($all_net_inve_activities, '2', '.', ',')."</b>";
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td <?PHP echo $style_one;?>><?PHP echo $one_tab;?>
                                            FINANCING ACTIVITIES
                                        </td>
                                    </tr>
                                    <?PHP
                                    foreach ($table_data as $t_data) {
                                        foreach ($acc_names3 as $acc_name3) {
                                            ?>
                                            <tr>
                                                <?php
                                                if ($t_data->accountName == $acc_name3->accountName) {
                                                    ?>
                                                    <td>
                                                        <?PHP echo $tree_tab . $acc_name3->accountName; ?>
                                                    </td>
                                                    <td style="text-align: right;">
                                                        <?PHP echo number_format($t_data->other1 * -1, '2', '.', ','); ?>
                                                    </td>
                                                    <?php
                                                }
                                                ?>
                                            </tr>
                                            <?PHP
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td>
                                            <b><?PHP echo $two_tab;?>
                                                Net cash provided by Financing Activities
                                            </b>
                                        </td>
                                        <td style="text-align: right;">
                                            <hr style="background-color: #0c0c0c; height: 1px; margin-bottom: 2px; margin-top: 0px;">
                                            <?PHP
                                            $net_fin_activities=0;
                                            foreach ($table_data as $t_data) {
                                                $net_fin_activities;
                                                foreach ($acc_names3 as $acc_name3) {
                                                    $net_fin_activities;

                                                    if ($t_data->accountName == $acc_name3->accountName) {
                                                        $net_fin_activities +=$t_data->other1 * -1;
                                                    }


                                                }

                                            }
                                            $all_net_fin_activities =$net_fin_activities;
                                            echo "<b>".number_format($all_net_fin_activities, '2', '.', ',')."</b>";
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <b><?PHP echo $one_tab;?>
                                                Net cash increase for period
                                            </b>
                                        </td>
                                        <td style="text-align: right;">
                                            <?PHP
                                                $n_cash_inc_for_pe =$all_net_ope_activities+$all_net_inve_activities+$all_net_fin_activities;
                                            echo "<b>".number_format($n_cash_inc_for_pe, '2', '.', ',')."</b>"
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <b><?PHP echo $one_tab;?>
                                                Cash at beginning of period
                                            </b>
                                        </td>
                                        <td style="text-align: right;">
                                            <?PHP
                                                
                                                 $cash_end_of_pe = $n_cash_inc_for_pe+$totalBankIncome;
                                                 if($table_data3){
                                                 $cash_begi = $table_data3[0]->other1;
                                                 }
                                                 else{
                                                     $cash_begi = 0.00;
                                                 }
//                                                echo "<b>".number_format($cash_end_of_pe, '2', '.', ',')."</b>";
                                                echo "<b>".number_format($cash_begi, '2', '.', ',')."</b>";
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <b>
                                                Cash at end of period
                                            </b>
                                        </td>
                                        <td style="text-align: right;">
                                            <hr style="background-color: #0c0c0c; height: 1px; margin-bottom: 2px; margin-top: 0px;">
                                            <?PHP
//                                            $end_bal = $cash_begi - ($totalBankIncome * -1);
                                            $end_bal = $n_cash_inc_for_pe + ($cash_begi);
                                                echo "<b>".number_format($end_bal, '2', '.', ',')."</b>";
                                            ?>
                                            <hr style="background-color: #0c0c0c; height: 1px; margin-top: 2px; margin-bottom: 2px;">
                                            <hr style="background-color: #0c0c0c; height: 1px; margin-top: 1px;">
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div><!-- /.box -->
                <!-- /.box -->

                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->