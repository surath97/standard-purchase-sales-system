<!--develop by yeshika 2017/08/29 -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css"/>
    <script src="//code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.flash.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
    <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/vfs_fonts.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.print.min.js"></script>
    <!-- Content Header (Page header) MG -->
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Profit and Loss By Site <?php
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
                            <form class="form-horizontal" action="<?php echo base_url('Report/profitAndLostReportBySite'); ?>" method="post">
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

                                                    if(mm>4){
                                                        from = yyyy + '-04-01';
                                                        to = (yyyy + 1) + '-03-31';
                                                    }else{
                                                        from = (yyyy - 1) + '-04-01';
                                                        to = (yyyy ) + '-03-31';
                                                    }

                                                }
                                                if (value == "Last Financial Year") {
                                                    from = (yyyy - 1) + '-04-01';
                                                    to = (yyyy) + '-03-31';

                                                    if(mm>4){
                                                        from = (yyyy - 1) + '-04-01';
                                                        to = (yyyy) + '-03-31';
                                                    }else{
                                                        from = (yyyy - 2) + '-04-01';
                                                        to = (yyyy-1 ) + '-03-31';
                                                    }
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
                                                    <option  value="This Financial Year" <?php if ($dates == 'This Financial Year') echo 'selected'; ?> >This Financial Year</option>
                                                    <option value="All" <?php if ($dates == 'All') echo 'selected'; ?> >All</option>
                                                    <option value="Today" <?php if ($dates == 'Today') echo 'selected'; ?> >Today</option>
                                                    <option value="This Week" <?php if ($dates == 'This Week') echo 'selected'; ?> >This Week</option>
                                                    <option value="This Month" <?php if ($dates == 'This Month') echo 'selected'; ?> >This Month</option>
                                                    <option value="Last Week" <?php if ($dates == 'Last Week') echo 'selected'; ?> >Last Week</option>
                                                    <option value="Last Month" <?php if ($dates == 'Last Month') echo 'selected'; ?> >Last Month</option>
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

                                <!--develop by yeshika 2017/08/29 -->
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="to" class="col-sm-4 control-label"> Site: &nbsp;
                                            <!--<span style="color:red;" >*</span>-->
                                        </label>
                                        <div class="col-sm-8 ">
                                            <select name="site"  id="site" class="form-control required" style="width: 194px;margin-left: -16px;" >
                                                <option value="All" <?php if($site_selected == 'All' )echo 'selected'; ?> >All</option>
                                                <option value="Unclassified" <?php if($site_selected == 'Unclassified' )echo 'selected'; ?> >Unclassified</option>
                                                <?php if(!empty($sites) ){
                                                    foreach($sites as $site){ ?>
                                                        <option value="<?php  echo $site->siteName; ?>" <?php if($site->siteName == $site_selected ) {echo 'selected';} ?>  > <?php  echo $site->siteName; ?></option>
                                                    <?php } }?>
                                            </select>
                                            <?php echo form_error('site'); ?>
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

                                </div>

                                <!-- /.box-body -->

                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" formtarget="_blank" name="submit" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit" value="view_report" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body">

<?PHP //print_r($report);?>
                                <table id="example1" class=" change_order_items table table-striped table-condensed- table-bordered">

                                    <thead>
                                    <tr>
                                        <td></td>
                                        <?PHP $ij=0; foreach ($sites as $site){ if($ij < 2){?>

                                            <td><?PHP echo $site->siteName;?></td>
                                        <?PHP } $ij++; } ?>
                                        <td>Total</td>
                                        <td></td>
                                    </tr>
                                    </thead>

                                    <tbody>

                                    <?php

                                    $space          =   "&nbsp;";
                                    $space2          =   "&nbsp;&nbsp;";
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
                                    $za = 0;

                                    foreach ($reportAccNames as $row){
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
                                            if($subs!=$row->accountName){
                                                $last_space.=$space;
                                                if(!showdSub($subs,$sub_show)){
                                                    echo "<tr><td><b>".$last_space.$subs."</b></td>";
                                                    for ($rh=0; $rh<count($sites); $rh++) {
                                                        $sitesName = $sites[$rh]->siteName;
                                                        if($rh<2){
                                                            $siteValll = $reportAccVals[$sitesName]->other4;
                                                            echo "<td>".$siteValll."</td>";
                                                        }
                                                    }
                                                    echo "<td></td>";
                                                    echo "<td></td></tr>";
                                                    $id_array = $k;
                                                    $k++;
                                                    $sub_show[$id_array]['name']=$subs;
                                                    $sub_show[$id_array]['showd']=0;
                                                    $sub_show[$id_array]['space']=$last_space;
                                                }
                                            }
                                        }
                                        foreach ($numofsub as $subs){
                                            $last_space.=$space;
                                            foreach($sub_show as $key=>$rowz){
                                                if($sub_show[$key]['name']==$subs){
                                                    if(isset($sub_show[$key]['total'])){
                                                        $sub_show[$key]['total']+=$row->other4;
                                                    }else{
                                                        $sub_show[$key]['total']=$row->other4;
                                                    }
                                                }
                                            }
                                        }
                                        if($row->accountType!=$last_type){
                                            if($last_type_am!="FSADA"){
                                                echo "<tr><td><b>Total ".$last_type."</b></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                                echo "<td></td>";

                                                echo "</tr>";

                                                echo "<tr><td></td><td></td><td></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo "</tr> ";
                                            }
                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $gross_profit!="" ){
                                                echo "<tr><td><b>"."Gross Profit</b></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit,2)."</b></td>";
                                                echo "<td></td>";

                                                echo "</tr>";
                                                echo "<tr><td></td><td></td><td></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo "</tr> ";
                                                echo "<tr><td></td><td></td><td></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo "</tr> ";
                                                $gross_profit2=$gross_profit;
                                                $gross_profit="";
                                            }

                                            if($row->accountType!="Income" AND $row->accountType!="Cost of Goods Sold" AND $row->accountType!="Expense" AND $total_expense!="" ){
                                                echo "<tr><td><b>"."Net Ordinary Income</b></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo "<td style='text-align: right;'><b>".number_format($gross_profit2-$total_expense,2)."</b></td>";
                                                echo "<td></td>";
                                                echo "</tr>";
                                                echo "<tr><td></td><td></td><td></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo "</tr> <tr><td></td><td></td><td></td>";
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
                                                }
                                                echo"</tr> ";

                                                $total_expense2=$total_expense;
                                                $total_expense="";
                                            }
                                            echo "<tr><td><b>".$row->accountType."</b></td>";

                                            for ($rh=0; $rh<count($sites); $rh++) {
                                                if($rh<2){

                                                    echo "<td></td>";
                                                }
                                            }
                                            echo "<td></td>";
                                            echo "<td></td>";
                                            echo "</tr>";
                                            $last_type      =   $row->accountType;
                                            $last_type_am   =   0;
                                        }
                                        ?>

                                        <?php
                                        if($row->accountType=="Income" OR $row->accountType=="Cost of Goods Sold" ){
                                            if($row->accountType=="Income"){$gross_profit+= $row->other4;$net_income+= $row->other4;}
                                            if($row->accountType=="Cost of Goods Sold"){$gross_profit-= $row->other4;$net_income-= $row->other4;}

                                        }
                                        if($row->accountType=="Expense"){
                                            $total_expense+= $row->other4;
                                            $net_income-= $row->other4;
                                        }
                                        if($row->accountType=="Other Income"){
                                            $net_income+= $row->other4;
                                        }
                                        if($row->accountType=="Other Expense"){
                                            $net_income-= $row->other4;
                                        }
                                        $last_type_am+=$row->other4;
                                        if($row->subof!=null AND $row->subof!=""){
                                            ?>
                                            <tr>
                                                <td><b><?php echo $spaces.$row->accountName;?></b></td>
                                                <?PHP
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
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
                                                <?PHP
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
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
                                                for ($rh=0; $rh<count($sites); $rh++) {
                                                    if($rh<2){

                                                        echo "<td></td>";
                                                    }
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
                                        for ($rh=0; $rh<count($sites); $rh++) {
                                            if($rh<2){

                                                echo "<td></td>";
                                            }
                                        }
                                        echo "<td style='text-align: right;'><b>".number_format($last_type_am,2)."</b></td>";
                                        echo "<td></td></tr>";
                                        echo "<tr><td></td><td></td><td></td>";
                                        for ($rh=0; $rh<count($sites); $rh++) {
                                            if($rh<2){

                                                echo "<td></td>";
                                            }
                                        }
                                        echo "</tr> ";
                                    }
                                    ?>
                                    <?php
                                    echo "<tr><td></td><td></td><td></td></tr> ";
                                    echo "<tr><td><b>Total Profit / Loss</b></td>";
                                    for ($rh=0; $rh<count($sites); $rh++) {
                                        if($rh<2){

                                            echo "<td></td>";
                                        }
                                    }
                                    echo "<td style='text-align: right;'><b>".number_format($net_income,2)."</b></td>";
                                    echo "<td></td></tr>";
                                    echo "<tr><td></td><td></td><td></td>";
                                    for ($rh=0; $rh<count($sites); $rh++) {
                                        if($rh<2){

                                            echo "<td></td>";
                                        }
                                    }
                                    echo "</tr> ";
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php ?>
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
<script>
    $(document).ready(function() {
        change_datePickers();



//        $('#example1').DataTable( {
//            ordering: false,
//
//            scrollCollapse: true,
//            paging: false,
//            dom: 'Bfrtip',
//            buttons: [
//                {
//                    extend: 'excelHtml5',
//                    title: 'QB Lanka (Pvt) Ltd- Profit and Loss Report'
//                }, 'print'
//
//            ]
//        } );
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