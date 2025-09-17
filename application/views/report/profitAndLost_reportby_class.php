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
                            <form class="form-horizontal" action="<?php echo base_url('Report/submitProfitAndLostReport'); ?>" method="post">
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
                                <div class="box-body">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-3 control-label"> filter: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-9 ">
                                                <select name="filter"  id="filter" required class="form-control required" onchange="loadSite_class()" >
                                                    <option value=""<?php
                                                    if ($fillter_item == 'Select') {
                                                        echo 'selected';
                                                    }
                                                    ?>></option> 
                                                   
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
                                                <select name="site_class"  id="site_class" class="form-control required selectize" onchange=" " >
                                                    <option value=""></option>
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
                                        <?php
//                                        if (!empty($fillter)) {
////                                            $totalColum = count($fillter);
//                                            foreach ($fillter as $name) {
                                        ?>
<!--                                                <tr>
                                                    <th style="text-align: center" ><?php // echo $name->name;   ?></th>
                                                        <th style="text-align: center" >Debit</th>
                                                    <th style="text-align: center" >Credit</th>
                                                </tr>-->
                                        <?php
//                                            }
//                                        }
                                        ?>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
                                        $footerSubNameLastAmount_bySite = 0;
                                        $subNameLastAmount_bySite = 0;
                                        $arr_siteTotalAmount = array();

                                        $typeSiteAmount = 0;

                                        $subSiteNameLirstAmount = 0;
                                        $subSiteNameFirstAmount = 0;

                                        $subNameLastAmount = 0;
                                        $subNameFirstAmount = 0;
                                        $typeAmount = 0;
//                                        $reportTotal = 0;

                                        $total_income = 0;
                                        $total_cogs = 0;
                                        $total_expences = 0;
                                        $total_other_income = 0;
                                        $total_other_expences = 0;

                                        $netProfit = 0;
                                        $grossProfit = 0;
                                        $otheIncomeAmount = 0;
                                        $otheExpenceAmount = 0;

                                        $type = '';
                                        $previousType = '';
                                        $SubNameFirst = '';
                                        $subNameLast = '';
                                        $count = count($table_data);
                                        $fillter_Arr_count = 0;

                                        if (!empty($fillter)) {
                                            if (isset($fillter)) {
                                                $fillter_Arr_count = count($fillter);
                                            } else {
                                                $fillter_Arr_count = 0;
                                            }
                                        } else {
                                            $fillter_Arr_count = 0;
                                        }

//                                        echo "<pre>";
//                                        print_r($table_data);
//                                        exit();
                                        //echo "</pre>";
										
										$subVal	=	0;
                                        if (!empty($table_data)) {
                                            foreach ($table_data as $t_data) {
                                                $i++;
                                                $one_tab = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                                $subNameLastAmount = $t_data->other1;
                                                $type = $t_data->accounttype;
                                                $SubNameFirst = $t_data->Sub1;
                                                $subNameLast = $t_data->accountName;
//                                                $subName = $t_data->Sub1;
                                                $subName = $t_data->subName;

                                                $site = $t_data->class;

                                                if ($type == "Income" || $type == "Other Income") {
                                                    // to get real Value Its Mines  Making Plus Value 
                                                    $subNameLastAmount = $subNameLastAmount * -1;
                                                }
                                                if ($i == 1) {  // Only For the First Row  
                                                    ?>

                                                    <?php
                                                    if (!empty($fillter)) {
                                                        if (isset($fillter)) {
                                                            ?>
                                                        <td></td>
                                                        <?php
                                                        foreach ($fillter as $name) {
                                                                $subNameLastAmount_bySite2[$rpw->class]   =   0;
                                                                $subNameLastAmount_bySite22[$rpw->class]   =   0;
                                                            foreach ($table_data as $row) {
                                                                if ($row->accounttype == "Income" AND $row->class == $name->name) {
                                                                    $totalIncome[$name->name]+=($row->other1 * -1);
                                                                }

                                                                if ($row->accounttype == "Cost of Goods Sold" AND $row->class == $name->name) {
                                                                    $totalCOG[$name->name]+=($row->other1);
                                                                }

                                                                if ($row->accounttype == "Expense" AND $row->class == $name->name) {
                                                                    $totalExpenses[$name->name]+=($row->other1);
																	
                                                                }
                                                                if ($row->accounttype == "Other Expense" AND $row->class == $name->name) {
                                                                    $totalOExpenses[$name->name]+=($row->other1);
                                                                }if ($row->accounttype == "Other Income" AND $row->class == $name->name) {
                                                                    $totalOIncome[$name->name]+=($row->other1 * -1);
                                                                }
                                                                $net_incomes[$name->name] = ($totalIncome[$name->name] - $totalCOG[$name->name] - $totalExpenses[$name->name]) + $totalOIncome[$name->name] - $totalOExpenses[$name->name];
                                                            }
                                                            ?>
                                                            <td><b><?php echo $name->name; ?></b></td>
                                                        <?php }
                                                        ?>
                                                        <td></td>
                                                        <?php
                                                    }
                                                }
                                                ?> 
                                                <tr>
                                                    <td><b><?php echo $type; ?></b></td>
                                                    <?php if($siteorclass!=""){?>
                                                    <td colspan="<?php if(count($fillter)>0){echo count($fillter);}?>"></td>
                                                    <?php } ?>
                                                    <td class=" " style="text-align: center"><b>Action</b></td>
                                                </tr>
                                                <?php
                                            }// end of first row
                                            // for other rows
                                            if ($i > 0) {
                                                $previousType = $table_data[($i - 2)]->accounttype;
                                            }
                                            if (($previousType == $type) || ($i == 1)) {
                                                if ($SubNameFirst == $subNameLast) { // if only it has subNameOne   //it dont have sub accounts
                                                    if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
														$subNameLastAmount2		  = 0;
                                                        ?> 
                                                    <tr>
                                                        <td> <?php echo $one_tab . $subNameLast; ?></td>
													<?php } ?>
													
													
                                                        <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
																$subVal2	=	1;
                                                                foreach ($fillter as $name) {
																	
																	if($subVal2>$subVal){
																		
                                                                    ?>
                                                                    <td style="text-align: right"><?php 
																	
                                                                        if ($name->name == $site) {
                                                                            $subNameLastAmount_bySite +=$subNameLastAmount;
																			$subNameLastAmount2		   += $subNameLastAmount;
                                                                            echo number_format($subNameLastAmount, '2', '.', ',');break;  } else { echo '0.00';  }
                                                                        ?></td>
                                                                    <?php
                                                                }
																	$subVal2++;
																}
																$subVal=$subVal2;
                                                            }
                                                        }
                                                        ?>
                                                         
													<?php
													if ($table_data[($i )]->Sub1 != $SubNameFirst) {
														?>
														
														<?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
																$subVal2	=	1;
                                                                foreach ($fillter as $name) {
																	
																	if($subVal2>$subVal){
																	
																		
                                                                    ?>
                                                                    <td style="text-align: right"><?php 
																	
                                                                      echo '0.00';  
                                                                        ?></td>
                                                                    <?php
                                                                }
																	$subVal2++;
																}
																$subVal=$subVal2;
                                                            }
                                                        }
                                                        
														$subVal	=	0;
                                                        ?> 
                                                    <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right"><?php echo number_format($subNameLastAmount2, '2', '.', ','); ?></td>
                                                          <?php }?>
														  
														  
                                                        <td class="text-blue text-center">     
                                                            <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report" >
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value=<?php echo $from; ?>>
                                                                <input type="hidden" name="to" value="<?php echo $to; ?>" >
                                                                <input type="hidden" name="filter" value="<?php echo $subName; ?>" >
                                                                <input type="hidden" name="fill_class_site" value="<?php echo $fillter_item; ?>" >
                                                                <input type="hidden" name="ClassSiteName" value="<?php echo $selectedSite_class; ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>  
                                                        </td>
                                                    </tr>
													
													<?php } ?>
                                                    <?php
                                                } else {   //  if it has a second subname                                                    
                                                    if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
														$subNameLastAmount2		   = 0;
                                                        ?> 
                                                        <tr>
                                                            <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                            <td></td>
                                                        </tr>
                                                    <?php }
													
													if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                        ?> 
                                                    <tr>
                                                        <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>
													<?php } ?>
													
                                                        
                                                        <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
																$subVal2	=	1;
                                                                foreach ($fillter as $name) {
																	
																	if($subVal2>$subVal){
																		
                                                                    ?>
                                                                    <td style="text-align: right"><?php 
																	
                                                                        if ($name->name == $site) {
                                                                            $subNameLastAmount_bySite +=$subNameLastAmount;
																			$subNameLastAmount2		   += $subNameLastAmount;
                                                                            echo number_format($subNameLastAmount, '2', '.', ',');break;  } else { echo '0.00';  }
                                                                        ?></td>
                                                                    <?php
                                                                }
																	$subVal2++;
																}
																$subVal=$subVal2;
                                                            }
                                                        }
                                                        ?>
                                                      <?php
													if ($table_data[($i )]->Sub1 != $SubNameFirst) {
														?>
														
														<?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
																$subVal2	=	1;
                                                                foreach ($fillter as $name) {
																	
																	if($subVal2>$subVal){
																	
																		
                                                                    ?>
                                                                    <td style="text-align: right"><?php 
																	
                                                                      echo '0.00';  
                                                                        ?></td>
                                                                    <?php
                                                                }
																	$subVal2++;
																}
																$subVal=$subVal2;
                                                            }
                                                        }
                                                        
														$subVal	=	0;
                                                        ?> 
                                                    <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right"><?php echo number_format($subNameLastAmount2, '2', '.', ','); ?></td>
                                                          <?php }?>
														   
														  
                                                        <td class="text-blue text-center">     
                                                            <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report" >
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value=<?php echo $from; ?>>
                                                                <input type="hidden" name="to" value="<?php echo $to; ?>" >
                                                                <input type="hidden" name="filter" value="<?php echo $subName; ?>" >
                                                                <input type="hidden" name="fill_class_site" value="<?php echo $fillter_item; ?>" >
                                                                <input type="hidden" name="ClassSiteName" value="<?php echo $selectedSite_class; ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>  
                                                        </td>
                                                    </tr>
													
													<?php } ?>
													
                                                    <?php
                                                    $subNameFirstAmount += $subNameLastAmount;

                                                    if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                        ?> 
                                                        <tr>
                                                            <td><b><?php echo $one_tab . 'Total ' . $SubNameFirst; ?></b></td>

                                                            <?php
                                                            if (!empty($fillter)) { // 
                                                                if (isset($fillter)) {
                                                                    foreach ($fillter as $name) {
                                                                        ?>
                                                                        <td style="text-align: right"><b><?php
                                                                                $arr_siteTotalAmount[$i]['amount'] = $totalIncome[$name->name];

                                                                                if ($SubNameFirst == "Income") {
                                                                                    echo number_format($subNameLastAmount_bySite2[$name->name], '2', '.', ',');
                                                                                }
                                                                                if ($SubNameFirst == "Cost of Goods Sold") {
                                                                                    echo number_format($subNameLastAmount_bySite2[$name->name], '2', '.', ',');
                                                                                }
                                                                                if ($previousType == "Expense") {
                                                                                    echo number_format($subNameLastAmount_bySite2[$name->name], '2', '.', ',');
                                                                                }
                                                                                ?></b></td>                                                          
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                            ?>
                                                               <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right" ><b><?php echo number_format($subNameFirstAmount, '2', '.', ','); ?></b></td>
                                                          <?php }?>         
                                                            
                                                        </tr>
                                                        <?php
                                                        $subNameFirstAmount = 0;
                                                    }
                                                }
                                                $typeAmount += $subNameLastAmount;    // get sit wise total amount   
                                            } else { // if new type 
                                                ?>
                                                <tr>
                                                    <td><b><?php echo 'Total ' . $previousType; ?></b></td>

                                                    <?php
                                                    if (!empty($fillter)) {
                                                        if (isset($fillter)) {


                                                            foreach ($fillter as $name) {
                                                                ?>
                                                            

                                                                <td style="text-align: right"><b><?php
                                                                        if ($previousType == "Income") {
                                                                            echo number_format($totalIncome[$name->name], '2', '.', ',');
                                                                        }
                                                                        if ($previousType == "Cost of Goods Sold") {
                                                                            echo number_format($totalCOG[$name->name], '2', '.', ',');
                                                                        }
                                                                        if ($previousType == "Expense") {
                                                                            echo number_format($totalExpenses[$name->name], '2', '.', ',');
                                                                        }
                                                                        if ($previousType == "Other Income") {
                                                                            echo number_format($totalOIncome[$name->name], '2', '.', ',');
                                                                        }
                                                                        ?></b></td>
                                                                <?php
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ','); ?></b></td>
                                                          <?php }?>            
                                                    
                                                </tr>
                                                <?php
                                                // new site
                                                if ($previousType == 'Income') {
                                                    $total_income = $typeAmount;
                                                }
                                                if ($previousType == 'Cost of Goods Sold') {
                                                    $total_cogs = $typeAmount;
                                                }
                                                if ($previousType == 'Expense') {

                                                    $total_expences = $typeAmount;
                                                }
                                                if ($previousType == 'Other Income') {
                                                    $total_other_income = $typeAmount;
                                                }
                                                $typeAmount = 0;

                                                if (($previousType == "Cost of Goods Sold" && $type == "Expense") || ($previousType == "Income" && $type == "Expense") || ($previousType == "Income" && $type == "Other Income") || ($previousType == "Income" && $type == "Other Expense") || ($previousType == "Cost of Goods Sold" && $type == "Other Income") || ($previousType == "Cost of Goods Sold" && $type == "Other Expense")) {
                                                    ?> 
                                                    <tr>
                                                        <td <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
                                                                ?> colspan="<?php echo $fillter_Arr_count + 1 ?>" <?php } else { ?> colspan="3" <?php
                                                                }
                                                            }
                                                            ?> ></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b><?php echo 'Gross Profit '; ?></b></td>
                                                        <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {

                                                                foreach ($fillter as $name) {
                                                                    ?>
                                                                    <td style="text-align: right"><b><?php
                                                                            $subNameLastAmount_bySite +=$subNameLastAmount;
                                                                            echo number_format($totalIncome[$name->name] - $totalCOG[$name->name], '2', '.', ',');
                                                                            ?></b></td>
                                                                    <?php
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                                    <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right" ><b><?php echo number_format(($total_income - $total_cogs), '2', '.', ',').''; ?></b></td>
                                                          <?php }?>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
                                                                ?> colspan="<?php echo $fillter_Arr_count + 1 ?>" <?php } else { ?> colspan="3" <?php
                                                                }
                                                            }
                                                            ?> ></td>
                                                    </tr>
                                                    <?php
                                                }
                                                if (($previousType == "Expense" && $type == "Other Income") || ($previousType == "Income" && $type == "Other Income") || ($previousType == "Income" && $type == "Other Expense") || ($previousType == "Cost of Goods Sold" && $type == "Other Income") || ($previousType == "Cost of Goods Sold" && $type == "Other Expense") || ($previousType == "Expense" && $type == "Other Expense")) {
//                                                         
                                                    ?> 
                                                    <tr>
                                                        <td <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
                                                                ?> colspan="<?php echo $fillter_Arr_count + 1 ?>" <?php } else { ?> colspan="3" <?php
                                                                }
                                                            }
                                                            ?> ></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b><?php echo 'Net Ordinary Income '; ?></b></td>

                                                        <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
                                                                foreach ($fillter as $name) {
                                                                    ?>
                                                                    <td style="text-align: right"><b><?php
                                                                            $arr_siteTotalAmount[$i]['site'] = $name->name;
                                                                            $subNameLastAmount_bySite +=$subNameLastAmount;

                                                                            $netord = 0;
                                                                            $netord = ($totalIncome[$name->name] - $totalCOG[$name->name]) - ($totalExpenses[$name->name]);

                                                                            echo number_format($netord, '2', '.', ',');

                                                                            $arr_siteTotalAmount[$i]['amount'] = $subNameLastAmount_bySite;
                                                                            ?></b></td>
                                                                    <?php
                                                                }
                                                            }
                                                        }
                                                        ?>

                                                        <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right" ><b><?php  echo number_format(($total_income - $total_cogs - $total_expences), '2', '.', ','); ?></b></td>
                                                          <?php }?> 
                                                        
                                                        <!--<td style="text-align: right" ><b><?php // echo number_format(($total_income - $total_cogs - $total_expences), '2', '.', ','); ?></b></td>-->
                                                    </tr>
                                                    <tr>
                                                        <td <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
                                                                ?> colspan="<?php echo $fillter_Arr_count + 1 ?>" <?php } else { ?> colspan="3" <?php
                                                                }
                                                            }
                                                            ?> ></td>
                                                    </tr>
                                                    <?php
                                                }
                                                ?>
                                                <tr> 
                                                    <td <?php
                                                    if (!empty($fillter)) {
                                                        if (isset($fillter)) {
                                                            ?> colspan="<?php echo $fillter_Arr_count + 1 ?>" <?php } else { ?> colspan="3" <?php
                                                            }
                                                        }
                                                        ?> ></td>
                                                </tr>
                                                <tr>
                                                    <td><b><?php echo $type; ?></b></td>
                                                    <td></td>
                                                </tr>
                                                <?php
                                                if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                                                     if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
														 $subNameLastAmount2=0;
                                                        ?> 
                                                    <tr>
                                                        <td> <?php echo $one_tab . $subNameLast; ?></td>
													<?php } ?>
													
														
                                                        <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
																$subVal2	=	1;
                                                                foreach ($fillter as $name) {
																	
																	if($subVal2>$subVal){
																		
                                                                    ?>
                                                                    <td style="text-align: right"><?php 
																	
                                                                        if ($name->name == $site) {
                                                                            $subNameLastAmount_bySite +=$subNameLastAmount;
																			$subNameLastAmount2		   += $subNameLastAmount;
                                                                            echo number_format($subNameLastAmount, '2', '.', ',');break;  } else { echo '0.00';  }
                                                                        ?></td>
                                                                    <?php
                                                                }
																	$subVal2++;
																}
																$subVal=$subVal2;
                                                            }
                                                        }
                                                        ?>
                                                         
													<?php
													if ($table_data[($i )]->Sub1 != $SubNameFirst) {
														?>
														
														<?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
																$subVal2	=	1;
                                                                foreach ($fillter as $name) {
																	
																	if($subVal2>$subVal){
																	
																		
                                                                    ?>
                                                                    <td style="text-align: right"><?php 
																	
                                                                      echo '0.00';  
                                                                        ?></td>
                                                                    <?php
                                                                }
																	$subVal2++;
																}
																$subVal=$subVal2;
                                                            }
                                                        }
                                                        
														$subVal	=	0;
                                                        ?> 
                                                    <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right"><?php echo number_format($subNameLastAmount2, '2', '.', ','); ?></td>
                                                          <?php }?>
														  
														  
                                                        <td class="text-blue text-center">     
                                                            <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report" >
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value=<?php echo $from; ?>>
                                                                <input type="hidden" name="to" value="<?php echo $to; ?>" >
                                                                <input type="hidden" name="filter" value="<?php echo $subName; ?>" >
                                                                <input type="hidden" name="fill_class_site" value="<?php echo $fillter_item; ?>" >
                                                                <input type="hidden" name="ClassSiteName" value="<?php echo $selectedSite_class; ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>  
                                                        </td>
                                                    </tr>
													
													<?php } ?>
                                                    <?php
                                                } else {   //  if it has a second subname
                                                    if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                                                        ?> 
                                                        <tr>
                                                            <td><b><?php echo $one_tab . $SubNameFirst; ?></b></td>
                                                            <td></td>
                                                        </tr>
                                                    <?php }
                                                    ?>
                                                    <tr>
                                                        <td> <?php echo $one_tab . $one_tab . $subNameLast; ?></td>

                                                        <?php
                                                        if (!empty($fillter)) {
                                                            if (isset($fillter)) {
                                                                foreach ($fillter as $name) {
                                                                    ?>
                                                                    <td style="text-align: right"><?php
                                                                        if ($name->name == $site) {
                                                                            $subNameLastAmount_bySite +=$subNameLastAmount;
                                                                            echo number_format($subNameLastAmount, '2', '.', ',');
                                                                        } else {
                                                                            echo '0.00';
                                                                        }
                                                                        ?></td>
                                                                    <?php
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                       <?php if(empty($selectedSite_class)){ ?>  
                                                       <td style="text-align: right" ><?php echo number_format($subNameLastAmount, '2', '.', ','); ?></td>
                                                          <?php }?>

                                                        
                                                        <td class="text-blue text-center ">     
                                                            <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                                <input type="hidden" name="view_report" value="view_report" >
                                                                <input type="hidden" name="dates" value="All" >
                                                                <input type="hidden" name="from" value="<?php echo $from; ?>" >
                                                                <input type="hidden" name="to" value="<?php echo $to; ?>" >
                                                                <input type="hidden" name="filter" value="<?php echo $subName; ?>" >
                                                                <input type="hidden" name="fill_class_site" value="<?php echo $fillter_item; ?>" >
                                                                <input type="hidden" name="ClassSiteName" value="<?php echo $selectedSite_class; ?>" >
                                                                <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                            </form>  
                                                        </td>
                                                    </tr> 
                                                    <?php
                                                    $subNameFirstAmount += $subNameLastAmount;
                                                    $subNameLastAmount_bySite22[$site] += $subNameLastAmount;

                                                    if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                                                        ?> 
                                                        <tr>
                                                            <td><b><?php echo $one_tab . 'Total ' . $SubNameFirst; ?></b></td>
                                                            <?php
                                                            if (!empty($fillter)) { // 
                                                                if (isset($fillter)) {
                                                                    foreach ($fillter as $name) {
                                                                        ?>
                                                                        <td style="text-align: right"><b><?php
                                                                                echo "" . number_format($subNameLastAmount_bySite22[$name->name], '2', '.', ',');

                                                                                ?></b></td>
                                                                    <?php }
                                                                    ?>
                                                                        <?php
                                                                    if ('Unclassified' == $site) {
                                                                        echo number_format($subNameLastAmount_UnclassifiedSite, '2', '.', ',');
                                                                    } else {
                                                                        echo '0.00';
                                                                    }
                                                                    ?>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                            <td style="text-align: right" ><b><?php echo "" . number_format($subNameFirstAmount, '2', '.', ',').''; ?></b></td>
                                                        </tr>
                                                        <?php
                                                        $subNameFirstAmount = 0;
                                                    }
                                                }
                                                $typeAmount += $subNameLastAmount;

                                                continue;
                                            }
                                            ?>

                                            <?php
                                        } // end of for each  loop -------------------------------------------------------------------------------------------------------------
                                        
                                        if ($type == 'Other Income') {
                                            $total_other_income = $typeAmount;
                                        }
                                        if ($type == 'Other Expense') {
                                            $total_other_expences = $typeAmount;
                                        }

                                        if ($type == 'Expense') {
                                            $total_expences = $typeAmount;
                                        }
                                        if ($type == 'Income') {
                                            $total_income = $typeAmount;
                                        }
                                        if ($type == 'Cost of Goods Sold') {
                                            $total_cogs = $typeAmount;
                                        }

                                        $net_income = ($total_income - $total_cogs - $total_expences) + $total_other_income - $total_other_expences;
                                        ?>
                                        <tr>
                                            <td><b><?php echo 'Total ' . $type; ?></b></td>
                                            <?php
                                            if (!empty($fillter)) {
                                                if (isset($fillter)) {
                                                    foreach ($fillter as $name) {
                                                        ?>
                                                        <td style="text-align: right"><b>

                                                                <?php
													if($type=="Expense"){
														
                                                                echo number_format($totalExpenses[$name->name], '2', '.', ',');
													}
													if($type=="Other Expense"){
														
                                                                echo number_format($totalOExpenses[$name->name], '2', '.', ',');
													}

                                                                ?>
                                                            
                                                            <?php
                                                                        if ($type == "Income") {
                                                                            echo number_format($totalIncome[$name->name], '2', '.', ',');
                                                                        }
                                                                        if ($type == "Cost of Goods Sold") {
                                                                            echo number_format($totalCOG[$name->name], '2', '.', ',');
                                                                        }
                                                                       
                                                                        if ($type == "Other Income") {
                                                                            echo number_format($totalOIncome[$name->name], '2', '.', ',');
                                                                        }
                                                                        ?>
                                                            </b></td>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>
                                            <?php if(empty($selectedSite_class)){ ?>  
                                                        <td style="text-align: right"><b><?php echo number_format($typeAmount, '2', '.', ',').''; ?></b></td>
                                                          <?php }?>            
                                            
                                        </tr>
                                        <tr>
                                            <td style="text-align: center" <?php
                                            if (!empty($fillter)) {
                                                if (isset($fillter)) {
                                                    ?> colspan="<?php echo $fillter_Arr_count + 1 ?>" <?php } else { ?> colspan="3" <?php
                                                    }
                                                }
                                                ?> ></td>

                                        </tr>
                                        <tr>
                                            <td styles="text-align: center"><b>Total  Profit / Loss</b></td>
                                            <?php
                                            if (!empty($fillter)) { // 
                                                if (isset($fillter)) {
                                                    foreach ($fillter as $name) {
                                                        ?>
                                                        <td style="text-align: right"><b><?php
                                                                echo number_format($net_incomes[$name->name], '2', '.', ',');
                                                                ?></b></td>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>
                                           <?php if(empty($selectedSite_class)){ ?>  
                                                       
                                            <td style="text-align: right" ><b><?php echo number_format($net_income, '2', '.', ',').''; ?></b></td>        
                                                          <?php }?>             
                                        </tr>
                                    <?php }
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
    window.onload=function () {
        $(".selectize").select2();
    }
</script>