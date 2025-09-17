<!-- Content Wrapper. Contains page content -->
<script src="https://cdn.datatables.net/buttons/1.3.1/js/dataTables.buttons.min.js"></script>

<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://cdn.datatables.net/1.10.15/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.3.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.27/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.27/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.print.min.js"></script>
<link type="text/css" rel="stylesheet" href="https://cdn.datatables.net/buttons/1.3.1/css/buttons.dataTables.min.css"/>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) MG -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Profit and Loss Report <?php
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
                            <form class="form-horizontal" action="<?php echo base_url('Report_controller/profitAndLostReportBySiteColumn'); ?>" method="post">
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <script>
                                            function change_datePickers() {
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
                                                    from = "2000-01-01";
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
                                                    from = yyyy + '-04-01';
                                                    to = (yyyy + 1) + '-03-31';
                                                }
                                                if (value == "Last Financial Year") {
                                                    from = (yyyy - 1) + '-04-01';
                                                    to = (yyyy) + '-03-31';
                                                }
                                                console.log(from);
                                                console.log(to);
                                                $('#from').val(from);
                                                $('#to').val(to);
                                            }
                                        </script>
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
                                        <div class="form-group" >
                                            <label for="to" class="col-sm-3 control-label"> filter: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
                                                <select name="filter"  id="filter" class="form-control " onchange="loadSite_class()" >
                                                    <!--<option selected>Select</option>-->
                                                    <option value=""<?php
                                                    if ($fillter_item == 'Select') {
                                                        echo 'selected';
                                                    }
                                                    ?>></option>

                                                    <option value="Site"<?php
                                                    if ($fillter_item == 'Site') {
                                                        echo 'selected';
                                                    }
                                                    ?>>Site</option>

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
                                            <label for="to" class="col-sm-3 control-label"> Site:&nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
                                                <select name="site_class"  id="site_class" class="form-control required" onchange=" " >
                                                    <option value=""></option>
                                                    <?php
                                                    foreach ($sites as $list) {
                                                        ?>
                                                        <option  value="<?php echo $list->name; ?>"<?php
                                                        if ($sites == $list->siteName) {
                                                            echo 'selected';
                                                        }
                                                        ?>><?php echo $list->siteName; ?></option>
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
<!--                                        <button type="submit" value="create_report" name="submit" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>-->
<!--                                        <button type="submit" value="create_excel" name="submit" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit" value="view_report" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-body" style=" overflow:scroll; position:relative;">
                            <div class="box-body">

                                <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered" id="example1">
                                    <thead>
                                        <tr>
                                            <th></th>
                                        <?PHP
                                        foreach ($sites AS $siteVals){

                                            echo "<th style='text-align: right;'>".$siteVals->siteName."</th>";
                                        }

                                        ?>
                                            <th style="text-align: center;">Total</th>
                                            <th style="text-align: center;">Action</th></tr>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php

        $space          =   "&nbsp;";
        $space2          =   "&nbsp;&nbsp;&nbsp;";
        $last_space          =   "";
        $gross_profit   =   0;
        $gross_profit2   =   0;
        $total_expense   =   0;
        $total_expense2   =   0;
        $last_type      =   "";
        $last_type_am   =   "FSADA";

                                    $net_income     =   0;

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
//                                        foreach ($numofsub as $subs){
//                                            if($subs!=$row->accountName){
//                                                $last_space.=$space;
//                                                if(!showdSub($subs,$sub_show)){
//                                                    echo "<tr><td><b>".$last_space.$subs."</b></td>";
//                                                    echo "<td></td>";
//                                                    echo "<td></td></tr>";
//                                                    $id_array = $k;
//                                                    $k++;
//                                                    $sub_show[$id_array]['name']=$subs;
//                                                    $sub_show[$id_array]['showd']=0;
//                                                    $sub_show[$id_array]['space']=$last_space;
//                                                }
//                                            }
//                                        }
                                        foreach ($numofsub as $subs){
                                            $last_space.=$space;
                                            foreach($sub_show as $key=>$rowz){
                                                if($sub_show[$key]['name']==$subs){
                                                    if(isset($sub_show[$key]['total'])){
                                                        $sub_show[$key]['total']+=$row->other4;
                                                        foreach ($sites AS $siteVals) {
                                                            $sub_show[$key]['total'][$siteVals->siteName] += $row->{$siteVals->siteName};
                                                        }

                                                    }else{
                                                        $sub_show[$key]['total']=$row->other4;

                                                        foreach ($sites AS $siteVals) {
                                                            $sub_show[$key]['total'][$siteVals->siteName] = $row->{$siteVals->siteName};
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                        if($row->accountType!=$last_type){
                                            if($last_type_am!="FSADA"){
//                                                echo '<pre>';
//                                                print_r($last_type_amBySite);
//                                                echo '</pre>';
                                                echo "<tr><td><b>Total ".$last_type."</b></td>";
                                                foreach ($sites AS $siteVals){

                                                    echo "<td style='text-align: right;'><b>".number_format($last_type_amBySite[$siteVals->siteName],2)."</b></td>";
//                                                    echo "<td style='text-align: right;'></td>";
                                                }
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td>";
                                                foreach ($sites AS $siteVals){

                                                    echo "<td style='text-align: right;'></td>";
                                                }
                                                echo "<td></td><td></td></tr> ";
                                            }
                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){

                                                foreach ($sites AS $siteVals){
//                                                    if ($siteVals->siteName == $row->site) {
                                                    $gross_profit2BySite[$siteVals->siteName] = $gross_profitBySite[$siteVals->siteName];


                                                }

                                                echo "<tr><td><b>"."Gross Profit</b></td>";
                                                foreach ($sites AS $siteVals){

                                                    echo "<td style='text-align: right;'><b>".number_format($gross_profit2BySite[$siteVals->siteName],2)."</b></td>";
//                                                    echo "<td style='text-align: right;'></td>";
                                                }
//                                                echo '<pre>';
//                                                print_r($gross_profit2BySite);
//                                                echo '</pre>';
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit,2)."</b></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td>";
                                                foreach ($sites AS $siteVals){

                                                    echo "<td style='text-align: right;'></td>";
                                                }
                                                echo "<td></td><td></td></tr> ";

                                                echo "<tr><td></td>";
                                                foreach ($sites AS $siteVals){

                                                    echo "<td style='text-align: right;'></td>";
                                                }
                                                echo "<td></td><td></td></tr> ";


                                                foreach ($sites AS $siteVals){
//                                                    if ($siteVals->siteName == $row->site) {
//                                                    $gross_profit2BySite[$siteVals->siteName] = $gross_profitBySite[$siteVals->siteName];

                                                    $gross_profitBySite[$siteVals->siteName] =0;
//                                                    }
//                                                    echo "<td style='text-align: right;'></td>";
//                                                    echo $siteVals->siteName;
                                                }
//                                                $gross_profitBySite[$row->site]="";
                                                $gross_profit2=$gross_profit;
                                                $gross_profit="";
                                            }

                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND $total_expense!="" ){
                                                echo "<tr><td><b>"."Net Ordinary Income</b></td>";
                                                foreach ($sites AS $siteVals){
//                                                    if ($siteVals->siteName == $row->site) {
                                                        echo "<td style='text-align: right;'><b>" . number_format($gross_profit2BySite[$siteVals->siteName] - $total_expenseBySite[$siteVals->siteName], 2) . "</b></td>";
//                                                    echo "<td style='text-align: right;'></td>";
//                                                    }
                                                }
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                                echo "<td></td></tr>";
                                                echo "<tr><td></td>";
                                                foreach ($sites AS $siteVals){

                                                    echo "<td style='text-align: right;'></td>";
                                                }
                                                echo "<td></td><td></td></tr> ";

                                                echo "<tr><td></td>";
                                                foreach ($sites AS $siteVals){

                                                    echo "<td style='text-align: right;'></td>";
                                                }
                                                echo "<td></td><td></td></tr> ";

                                                foreach ($sites AS $siteVals){
//                                                    if ($siteVals->siteName == $row->site) {
                                                        $total_expense2BySite[$siteVals->siteName] =$total_expenseBySite[$siteVals->siteName];
//                                                    }
//                                                    echo "<td style='text-align: right;'></td>";
//                                                    echo $siteVals->siteName;
                                                }
//                                                echo '<pre>';
//                                            print_r($sites);
//                                            echo '</pre>';

                                                $total_expense2=$total_expense;
                                                $total_expense="";
                                            }

                                            echo "<tr><td><b>".$row->accountType."</b></td>";
                                            foreach ($sites AS $siteVals){

                                                echo "<td style='text-align: right;'></td>";
                                            }
                                            echo "<td></td><td></td></tr> ";
                                            $last_type      =   $row->accountType;
                                            $last_type_am   =   0;
                                            foreach ($sites AS $siteVals){

                                                $last_type_amBySite[$siteVals->siteName] = 0;
                                            }
                                        }

                                        ?>

                                        <?php
                                        if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                            if($row->accountType=="Income"){
                                                $gross_profit+= $row->other4;
                                                $net_income+= $row->other4;
                                                foreach ($sites AS $siteVals){

//                                                    if ($siteVals->siteName == $row->site){

                                                        $gross_profitBySite[$siteVals->siteName] += $row->{$siteVals->siteName};
                                                        $net_incomeBySite[$siteVals->siteName]+= $row->{$siteVals->siteName};
//                                                        echo $row->{$siteVals->siteName};
//                                                    }
                                                }
                                            }
                                            if($row->accountType=="Cost of Goods Sold"){
                                                $gross_profit-= $row->other4;
                                                $net_income-= $row->other4;

                                                foreach ($sites AS $siteVals){

//                                                    if ($siteVals->siteName == $row->site){

                                                        $gross_profitBySite[$siteVals->siteName] -= $row->{$siteVals->siteName};
                                                        $net_incomeBySite[$siteVals->siteName] -= $row->{$siteVals->siteName};
//                                                    }
                                                }
                                            }

                                        }
                                        if($row->accountType=="Expense"){
                                            $total_expense+= $row->other4;
                                            $net_income-= $row->other4;
                                            foreach ($sites AS $siteVals){

//                                                if ($siteVals->siteName == $row->site){

                                                    $total_expenseBySite[$siteVals->siteName] += $row->{$siteVals->siteName};
                                                    $net_incomeBySite[$siteVals->siteName]-= $row->{$siteVals->siteName};

//                                                    echo $total_expenseBySite[$siteVals->siteName]."-----";
//                                                }
                                            }

                                        }
//                                            echo '<pre>';
//                                            print_r($total_expenseBySite);
//                                            echo '</pre>';
                                        if($row->accountType=="Other Income"){
                                            $net_income+= $row->other4;

                                            foreach ($sites AS $siteVals){

//                                                if ($siteVals->siteName == $row->site){

                                                    $net_incomeBySite[$siteVals->siteName] += $row->{$siteVals->siteName};

//                                                }
                                            }
                                        }
                                        if($row->accountType=="Other Expense"){
                                            $net_income-= $row->other4;

                                            foreach ($sites AS $siteVals){

//                                                if ($siteVals->siteName == $row->site){

                                                    $net_incomeBySite[$siteVals->siteName] -= $row->{$siteVals->siteName};

//                                                }
                                            }
                                        }
                                        $last_type_am+=$row->other4;
                                        foreach ($sites AS $siteVals){

//                                            if ($siteVals->siteName == $row->site){
//echo $row->site;
                                        $last_type_amBySite[$siteVals->siteName]+=$row->{$siteVals->siteName};

//                                            }
                                        }


                                        if($row->subof!=null AND $row->subof!=""){
                                            ?>
                                            <tr>
                                                <td><b><?php echo $spaces.$row->accountName;?></b></td>
                                                <?php
                                                foreach ($sites AS $siteVals){
                                                    echo "<td style='text-align: right;'>".number_format($row->{$siteVals->siteName},2)."</td>";
                                                }
                                                ?>
                                                <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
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
                                                foreach ($sites AS $siteVals){
                                                    echo "<td style='text-align: right;'>".number_format($row->{$siteVals->siteName},2)."</td>";
                                                }
                                                ?>
                                                <td style='text-align: right;'><?php echo number_format($row->other4,2);?></td>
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
                                                foreach ($sites AS $siteVals){
//                                                    echo "<td style='text-align: right;'></td>";
                                                    echo "<td style='text-align: right;'>".number_format($sub_show[$s]['total'][$row->site],2)."</td>";
                                                }
                                                echo "<td style='text-align: right;'>".number_format($sub_show[$s]['total'],2)."</td>";
                                                echo "<td></td></tr>";
                                                $sub_show[$s]['showd'] = 1;
                                            }
                                            $pp++;
                                        }
                                    }
                                    ?>
                                    <?php
                                    if($last_type_am!="FSADA"){
                                        echo "<tr><td><b>Total ".$last_type."</b></td>";
                                        foreach ($sites AS $siteVals){

//                                            echo "<td style='text-align: right;'></td>";
                                            echo "<td style='text-align: right;'><b>".number_format($last_type_amBySite[$siteVals->siteName],2)."</b></td>";
                                        }
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                        echo "<td></td></tr>";
                                        echo "<tr><td></td>";
                                        foreach ($sites AS $siteVals){

                                            echo "<td style='text-align: right;'></td>";
                                        }
                                        echo "<td></td><td></td></tr> ";
                                    }
                                    ?>
                                    <?php
                                    echo "<tr><td></td>";
                                    foreach ($sites AS $siteVals){

                                        echo "<td style='text-align: right;'></td>";
                                    }
                                    echo "<td></td><td></td></tr> ";
                                    echo "<tr><td><b>Total Profit / Loss</b></td>";
                                    foreach ($sites AS $siteVals){

//                                        echo "<td style='text-align: right;'></td>";
                                        echo "<td style='text-align: right;'><b>".number_format($net_incomeBySite[$siteVals->siteName],2)."</b></td>";
                                    }
                                    echo "<td style='text-align: right;'><b>".number_format($net_income,2)."</b></td>";
                                    echo "<td></td></tr>";
                                    echo "<tr><td></td>";
                                    foreach ($sites AS $siteVals){

                                        echo "<td style='text-align: right;'></td>";
                                    }
                                    echo "<td></td><td></td></tr> ";
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php ?>
                </div>
                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
    $(document).ready(function() {

        var from = $('#from').val();
        var to = $('#to').val();
        var siteCount = '<?PHP echo count($sites);?>';

        $('#example1').dataTable({
            destroy: true,
            "ordering": false,
            "paging": false,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [ 0, <?php $i=1;$show="";foreach($sites as $row){ $show.= $i.",";$i++;} $show=rtrim($show,","); echo $show.",".$i;?> ]
                   },
                    messageTop:'',
                    title: '',
                    filename: 'Site Wise PNL'

                },{
                    extend: 'pdf',
                    exportOptions: {
                        columns: [ 0, <?php $i=1;$show="";foreach($sites as $row){ $show.= $i.",";$i++;} $show=rtrim($show,","); echo $show.",".$i;?> ]
                    },
                    messageTop:'',
                    title: '',
                    filename: 'Site Wise PNL'

                }
            ]
        });
    } );
</script>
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

?>