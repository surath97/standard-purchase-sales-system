<style>
.select2-container--default .select2-selection--single .select2-selection__arrow b{
  margin-top: 4px;
}
.select2-container--default .select2-selection--single
{
  border: 1px solid rgba(0,0,0,0.2);
  border-radius: 0px;
  height: 34px;
  padding-top: 6px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow{
  top: -2px
}
</style>
<div class="content-wrapper">
  <section class="content-header">
    <div class="col-md-6">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Profitability Analysis - Invoice By Customer
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="7"
      data-table-export-name="Profitability Analysis - Invoice By Customer From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Profitability Analysis - Invoice By Customer<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="7"
      data-table-export-name="Profitability Analysis - Invoice By Customer From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Profitability Analysis - Invoice By Customer<br>From - <?php echo $from ?> To - <?php echo $to ?>
      <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content">
    <div class="sys-notifications">
      <?php
      $success_msg = $this->session->flashdata('success_msg');
      if (!empty($success_msg)) { ?>
        <div class="alert alert-info information col-md-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
          <i class="fa fa-thumbs-o-up fa-fw"></i>
          <?php echo $this->session->flashdata('success_msg'); ?>
        </div>
        <?php $this->session->set_flashdata("success_msg", "");
      } ?>
      <?php
      $error_msg = $this->session->flashdata('error_msg');
      if (!empty($error_msg)) { ?>
        <div class="alert alert-warning information col-md-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
          <i class="fa fa-thumbs-o-down fa-fw"></i>
          <?php echo $this->session->flashdata('error_msg'); ?>
        </div>
        <?php $this->session->set_flashdata("error_msg", "");
      } ?>
    </div>
    <div class="panel panel-primary">
      <div class="">
        <div class="">
          <div class="">
            <form class="form-horizontal" action="<?php echo base_url('Profitability_analisis_con/submit_invoice_Report'); ?>" method="post">
              <div class="panel-body">
                <div class="col-sm-3">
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
                      //get no of the day of this week
                      var day = today.getDay();
                      //                                                    console.log('day= '+ day);
                      //                                                    alert(day);
                      //                                                    var diff = d.getDate() - day + (day == 0 ? -7:0); // adjust when day is mondat to (day == 0 ? -6:1)
                      var diff = today.getDate() - day;
                      //                                                    alert(today.getDate());
                      //                                                    console.log('diff= '+ diff);
                      //                                                    alert(diff);
                      //alert(d.setDate(diff));
                      var x = new Date(today.setDate(diff));
                      //                                                    alert(diff);
                      //                                                    alert(x);
                      //                                                    console.log(x);
                      //                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                      from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                      to = today_date;
                    }
                    if (value == "Last Week") {

                      var day = today.getDay();
                      var day2 = day + 7;
                      day += 1;
                      //                                                   console.log('day= '+ day);
                      //                                                   console.log('day2= '+ day2);
                      //                                                    alert(day);

                      var diff = today.getDate() - day;
                      var diff2 = today.getDate() - day2;
                      //alert(d.setDate(diff));
                      //                                                    console.log('today= '+ today);
                      //                                                    console.log( '');
                      //                                                    console.log('diff = '+ diff );
                      var x = new Date(today.setDate(diff));
                      //                                                    console.log('new Date(today.setDate(diff)) ' );
                      //                                                    console.log('today1= '+ today);
                      //                                                    console.log('new Date x '+x);
                      today = new Date();
                      var x2 = new Date(today.setDate(diff2));
                      //                                                    console.log( '');
                      //                                                    console.log('new Date(today.setDate(diff2)) ' );
                      //                                                    console.log('diff2= '+ diff2);
                      //                                                    console.log('today2= '+ today);
                      //                                                    console.log('new Date x2 '+x2);
                      //                                                    alert(diff);
                      //                                                    alert(x);
                      //                                                    console.log('-----------------------------------');
                      //                                                    console.log('today= '+ today);
                      //                                                    console.log(new Date(today.setDate(-8)));
                      //                                                    alert((x.getMonth() + 1) + '/' + x.getDate() + '/' +  x.getFullYear());
                      from = x2.getFullYear() + '-' + (x2.getMonth() + 1) + '-' + x2.getDate();
                      to = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
                    }
                    if (value == "Last Month") {
                      //                                                    alert(mm);
                      if (mm == 1) {
                        var temp_mm = 12;
                        var temp_yy = yyyy - 1;
                      } else {
                        var temp_mm = mm - 1;
                        var temp_yy = yyyy;
                      }
                      from = temp_yy + '-' + temp_mm + '-01';
                      var last_day = new Date(temp_yy, temp_mm, 0).getDate();
                      to = temp_yy + '-' + temp_mm + '-' + last_day;
                    }

                    if (value == "This Financial Year") {
                      //                                                    var d1 = new Date();
                      var d2 = new Date(yyyy + '-04-01');
                      if (today.getTime() <= d2.getTime()) {
                        from = (yyyy - 1) + '-04-01';
                        to = yyyy + '-03-31';
                        //                                                        console.log('today lt');
                      } else {
                        from = yyyy + '-04-01';
                        to = (yyyy + 1) + '-03-31';
                        //                                                        console.log('today gt');
                      }

                    }

                    if (value == "Last Financial Year") {
                      var d2 = new Date(yyyy + '-04-01');
                      if (today.getTime() <= d2.getTime()) {
                        from = (yyyy - 2) + '-04-01';
                        to = (yyyy - 1) + '-03-31';
                      } else {
                        from = (yyyy - 1) + '-04-01';
                        to = (yyyy) + '-03-31';
                      }
                      //                                                    from = (yyyy-1)+'-04-01';
                      //                                                    to = (yyyy)+'-03-31';
                    }
                    //                                                console.log(from);
                    //                                                console.log(to);
                    $('#from').val(from);
                    $('#to').val(to);
                    $('#from').datepicker('setDate', $('#from').val());
                    $('#to').datepicker('setDate', $('#to').val());
                  }
                  </script>
                  <div class="form-group">
                    <label for="dates" class="col-sm-4 control-label ">Dates</label>
                    <div class="col-sm-8 no-padding">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required select2" >
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="from" class="col-sm-4 control-label"> From</label>
                    <div class="col-sm-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerFrom  required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd" onkeyup="$('#dates option').eq(8).prop('selected', true);"  name="from" id="from" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="to" class="col-sm-4 control-label"> To</label>
                    <div class="col-sm-8 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker erpDatePickerTo required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd" onkeyup="$('#dates option').eq(8).prop('selected', true);" name="to" id="to" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <div class="col-md-12">
                      <div class=" input-group">
                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-search"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="customer" class="col-sm-4 control-label ">Customer</label>
                    <div class="col-sm-8 no-padding">
                      <select name="customer"  id="customer" class="form-control required select2">
                        <option value="All" <?php if ($dates == 'All') echo 'selected'; ?> >All</option>
                        <?PHP foreach ($customers as $cus){?>
                          <option value="<?PHP echo $cus->cusName;?>"><?PHP echo $cus->cusName;?></option>
                          <?PHP }?>
                        </select>
                        <?php echo form_error('customer'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-3"></div>
                  <div class="col-sm-3"></div>

                </div>

                <!-- /.box-body -->

                <div class="box-footer hide">
                  <div class="col-sm-4 btn-toolbar "></div>
                  <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                    <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                    <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                  </div>
                </div><!-- /.box-footer -->
              </form>
              <!--<hr>-->
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="panel-body well">
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
              <div class="">
                <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                  <thead>
                    <tr>
                      <th style="text-align: center" >Customer</th>
                      <th style="text-align: center" >Date</th>
                      <th style="text-align: center" >Amount</th>
                      <th style="text-align: center" >Gross Revenue</th>
                      <th style="text-align: center" >Cost</th>
                      <th style="text-align: center" >Gross Profit</th>
                      <th style="text-align: center" >%</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    function cmp($a, $b) {
                      if ($a->Name == $b->Name) {
                        return strcmp($a->Date, $b->Date);
                      }
                      return strcmp($a->Name, $b->Name);
                    }

                    function cmp2($a, $b) {

                      return strcmp($a->Date, $b->Date);
                    }

                    $i = 0;
                    $type = '';
                    $total_amount = 0;
                    $total_balance = 0;

                    $total_GrossRevenue = 0;
                    $GrossRevenue = 0;

                    $total_grossProfit = 0;
                    $grossProfit = 0;

                    if (!empty($table_data)) {

                      $i = 0;

                      $type = '';
                      $total_amount = 0;
                      $total_balance = 0;
                      $previousType = '';



                      usort($table_data, "cmp");

                      foreach ($table_data as $t_data) {
                        $i++;
                        $type = $t_data->Name;
                        if ($type != "") {
                          if ($i == 1) {  // Only For the First Row
                            ?>
                            <tr>
                              <td colspan="7"><b><?php echo $type; ?></b></td>
                            </tr>
                            <?php
                            //                                                    continue;
                          }
                          $previousType = $table_data[($i - 2)]->Name;
                          if (($previousType == $type) || ($i == 1)) {
                            $total_balance += $t_data->Total;
                            $GrossRevenue += $t_data->subTotal;
                            $grossProfit += $t_data->grossProfit;

                            ?>
                            <tr>
                              <td>  </td>
                              <td> <?php echo $t_data->Date; ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->Total,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->subTotal,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->ActualCost,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->grossProfit,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->presentage,'2','.',',').'%'; ?></td>

                            </tr>
                            <?php
                          } else { // if new type
                            ?>
                            <?php if ($previousType != "") { ?>
                              <tr class="pdf-header-2">
                                <td><b><?php echo 'Total ' . $previousType; ?></b></td>
                                <td></td>
                                <td style="text-align: right"><b><?php echo number_format($total_balance, '2', '.', ','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($GrossRevenue, '2', '.', ','); ?></b></td>
                                <td></td>
                                <td style="text-align: right"><b><?php echo number_format($grossProfit, '2', '.', ','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format(($grossProfit /$GrossRevenue ) *100 , '2', '.', ','); ?></b></td>
                              </tr>
                            <?php } ?>
                            <?php
                            $total_amount += $total_balance;
                            $total_balance = 0;
                            $total_GrossRevenue += $GrossRevenue;
                            $GrossRevenue = 0;

                            $total_grossProfit+= $grossProfit;
                            $grossProfit = 0;


                            $total_balance += $t_data->Total;
                            $GrossRevenue += $t_data->subTotal;
                            $grossProfit += $t_data->grossProfit;
                            ?>
                            <tr>
                              <td colspan="7"></td>
                            </tr>
                            <tr>
                              <td colspan="7"><b><?php echo $type; ?></b></td>
                            </tr>
                            <?php ?>
                            <tr>
                              <td>  </td>
                              <td> <?php echo $t_data->Date; ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->Total,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->subTotal,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->ActualCost,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->grossProfit,'2','.',','); ?></td>
                              <td  style="text-align: right" > <?php echo number_format($t_data->presentage,'2','.',',').'%'; ?></td>

                            </tr>
                            <?php
                            continue;
                          }
                          ?>
                          <?php
                        }
                      }  // end of for loop
                      $total_amount += $total_balance;
                      $total_GrossRevenue += $GrossRevenue;
                      $total_grossProfit += $grossProfit;
                      ?>
                      <tr class="pdf-header-2">
                        <td><b><?php echo 'Total ' . $type; ?></b></td>
                        <td style="text-align: center" ></td>
                        <td style="text-align: right"><b><?php echo number_format($total_balance, '2', '.', ','); ?></b></td>
                        <td style="text-align: right"><b><?php echo number_format($total_GrossRevenue, '2', '.', ','); ?></b></td>
                        <td></td>
                        <td style="text-align: right"><b><?php echo number_format($grossProfit, '2', '.', ','); ?></b></td>
                        <td style="text-align: right"><b><?php echo number_format(($grossProfit /$GrossRevenue ) *100 , '2', '.', ','); ?></b></td>
                      </tr>

                    <?php }
                    ?>
                    <tr>
                      <td colspan="7"></td>
                    </tr>
                    <tr class="pdf-header-1">
                      <td styles="text-align: center"><b>Total </b></td>
                      <td style="text-align: center" ></td>
                      <td style="text-align: right" ><b><u><?php echo number_format($total_amount, '2', '.', ','); ?></u></b></td>
                      <td style="text-align: right" ><b><u><?php echo number_format($total_GrossRevenue, '2', '.', ','); ?></u></b></td>
                      <td></td>
                      <td style="text-align: right" ><b><u><?php echo number_format($grossProfit, '2', '.', ','); ?></u></b></td>
                      <td style="text-align: right"><b><u><?php echo number_format(($grossProfit /$GrossRevenue ) *100 , '2', '.', ','); ?></u></b></td>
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
<script>
$(document).ready(function() {
  $('#example1').DataTable( {
    ordering: false,

    scrollCollapse: true,
    paging: false,
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        title: 'Profitability Analysis - Invoice By Customer'
      }, 'print'

    ]
  } );
} );
</script>
