
<style>
	.checkb input[type="checkbox"] { display: none; }

	.checkb input[type="checkbox"] + label {
		display: block;
		position: relative;
		padding-left: 35px;
		margin-bottom: 20px;
		font: 14px/20px 'Open Sans', Arial, sans-serif;
		color: #ddd;
		cursor: pointer;
		-webkit-user-select: none;
		-moz-user-select: none;
		-ms-user-select: none;
	}

	.checkb input[type="checkbox"] + label:last-child { margin-bottom: 0; }

	.checkb input[type="checkbox"] + label:before {
		content: '';
		display: block;
		width: 20px;
		height: 20px;
		border: 1px solid #6cc0e5;
		position: absolute;
		left: 0;
		top: 0;
		opacity: .6;
		-webkit-transition: all .12s, border-color .08s;
		transition: all .12s, border-color .08s;
	}

	.checkb input[type="checkbox"]:checked + label:before {
		width: 10px;
		top: -5px;
		left: 5px;
		border-radius: 0;
		opacity: 1;
		border-top-color: transparent;
		border-left-color: transparent;
		-webkit-transform: rotate(45deg);
		transform: rotate(45deg);
	}

	.dt-button{
		display:none !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__arrow b{
		margin-top: 4px;
	}
	.select2-container--default .select2-selection--single
	{
		border: 1px solid rgba(0,0,0,0.2);
		border-radius: 4px;
		height: 34px;
		padding-top: 6px;
		padding-left: 1px;

	}
	span.select2.select2-container.select2-container--default {
		width: 100% !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__arrow{
		top: -2px
	}
	.form-group-sm .form-control, .form-group .form-control, .form-control {
		padding: 6px !important;
		border-radius: 4px !important;
		height: 34px;
	}
	@media (min-width: 992px) {
		.col-sm-2
		{
			width: 14.28571428571429%;
			padding: 0px 3px 0px 0px;
			*width: 14.28571428571429%;
		} 
	}	
</style>
<div class="content-wrapper">
  <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Statement of Cash Flows<?php $siteorclass = $this->input->post("filter"); if ($siteorclass == "Site") { echo "By Site"; } if ($siteorclass == "Class") {echo "By Class";}?>
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">

      <!-- <label for="view_report"  class="btn btn-info "><i class="fa fa-list "></i> View Report</label> -->
      <button onclick="$('#notificationModal_2').modal('show');"  class="btn btn-info "><i class="fa fa-list "></i> View Report</button>

      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="2"
      data-table-export-name="Statement of Cash Flows<?php $siteorclass = $this->input->post("filter"); if ($siteorclass == "Site") { echo "By Site"; } if ($siteorclass == "Class") {echo "By Class";}?> From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Statement of Cash Flows<?php $siteorclass = $this->input->post("filter"); if ($siteorclass == "Site") { echo "By Site"; } if ($siteorclass == "Class") {echo "By Class";}?><br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
        value="create_report" name="create_report" class="hide pdf-export btn bg-purple "><i class="fa fa-file-pdf-o"></i> Create PDF</button>
        <button type="button"  data-table="table_report" data-table-cols="2"
        data-table-export-name="Statement of Cash Flows<?php $siteorclass = $this->input->post("filter"); if ($siteorclass == "Site") { echo "By Site"; } if ($siteorclass == "Class") {echo "By Class";}?> From - <?php echo $from ?> To - <?php echo $to ?>"
        data-table-export-heading="Statement of Cash Flows<?php $siteorclass = $this->input->post("filter"); if ($siteorclass == "Site") { echo "By Site"; } if ($siteorclass == "Class") {echo "By Class";}?><br>From - <?php echo $from ?> To - <?php echo $to ?>
        <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
        value="create_excel" name="create_excel" class="excel-export btn bg-olive "><i class="fa fa-file-pdf-o"></i> Create Excel</button>
        <label for="reset_form" class="btn btn-warning "><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
              <form class="form-horizontal" action="<?php echo base_url('customize/Statement_of_cash_flows_con/submit_socf_Report'); ?>" method="post">

                <input type="hidden" name="show_given_date_data" id="show_given_date_data" value="F">
                <input type="hidden" name="last_posted_date" id="last_posted_date" value="<?php  echo $this->lastpostingDate[0]->date;?>">
              
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="dates" class="col-sm-12 ">Dates</label>
                      <div class="col-sm-12">
                        <select name="dates"  id="erp_date_range_category_select" class="form-control">
                          <?php foreach ($this->date_range_types as $value): ?>
                            <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                          <?php endforeach; ?>
                        </select>
                        <?php echo form_error('dates'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="from" class="col-sm-12"> From</label>
                      <div class="col-sm-12">
                        <div class="input-group">
                          <input type="text" class="form-control date-picker erpDatePickerFrom  required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                          <div class="input-group-addon hidden">
                            <i class="fa fa-calendar"></i>
                          </div>
                        </div>
                        <?php echo form_error('from'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="to" class="col-sm-12"> To</label>
                      <div class="col-sm-12">
                        <div class=" input-group">
                          <input type="text" class="form-control date-picker erpDatePickerTo required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                          <div class="input-group-addon hidden">
                            <i class="fa fa-calendar"></i>
                          </div>
                        </div>
                        <?php echo form_error('to'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2 pull-right">
                    <div class="form-group">
                      <label for="to" class="col-sm-12"> Search</label>
                      <div class="col-md-12">
                        <div class=" input-group">
                          <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                          <div class="input-group-addon hidden">
                            <i class="fa fa-search"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="box-body hide">
                  <div class="col-sm-4">
                    <div class="form-group">
                      <label for="to" class="col-sm-3 control-label"> filter</label>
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
                      <label for="to" class="col-sm-3 control-label"> Site/Class</label>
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

                        </select>
                        <?php echo form_error('site'); ?>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="box-footer hide">
                  <div class="col-sm-4 btn-toolbar "></div>
                  <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                    <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <!--                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                    <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                  </div>
                </div><!-- /.box-footer -->
              </form>

            </div>
          </div>
          <div class="clearfix"></div>
          <div class="" style="">
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
              <div class="">
                <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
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
                          if ($row->accountType == "Other Expense" ) {
                            $totalOExpenses+=($row->other4);

                          }if ($row->accountType == "Other Income" ) {
                            $totalOIncome+=($row->other4 * 1);
                          }
                          $net_incomes = ($totalIncome - $totalCOG - $totalExpenses) + $totalOIncome - $totalOExpenses;

                        }
                      }
                    }else{
                      $net_incomes =0.00;
                    }
                    if (!empty($table_data)) {

                      foreach ($table_data as $row) {
                        $totalBankIncome;
                        if ($row->accounttype == "Bank" ) {
                          $totalBankIncome+=($row->other1 * -1);
                        }
                      }
                    }else{
                      $totalBankIncome =0.00;
                    }
                    $tree_tab = "";
                    $two_tab = "";
                    $one_tab = "";
                    $style_one ="style='font-weight: bold;'";

                    ?>
                    <tr class="pdf-header-2">
                      <td <?PHP echo $style_one;?>><?PHP echo $one_tab;?>
                        OPERATING ACTIVITIES
                      </td>
                      <td></td>
                    </tr>
                    <tr>
                      <td><?PHP echo $two_tab;?>
                        Net Income
                      </td>
                      <td style="text-align: right;" >
                        <b><?php echo number_format($net_incomes, '2', '.', ','); ?></b>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <b><?PHP echo $two_tab;?>
                          Adjustments to reconcile Net Income to net cash provided by operations:
                        </b>
                      </td>
                      <td></td>
                    </tr>
                    <?PHP
                    foreach ($table_data as $t_data) {
                      foreach ($acc_names1 as $acc_name1) {
                        ?>
                        <?php
                        if ($t_data->accountName == $acc_name1->accountName) {
                          ?>
                          <tr>
                            <td>
                              <?PHP echo $tree_tab . $acc_name1->accountName; ?>
                            </td>
                            <td style="text-align: right;">
                              <?PHP echo number_format($t_data->other1 * -1, '2', '.', ','); ?>
                            </td>
                          </tr>
                          <?php
                        }
                        ?>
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
                      <td></td>
                    </tr>
                    <?PHP
                    foreach ($table_data as $t_data) {
                      foreach ($acc_names2 as $acc_name2) {
                        ?>
                        <?php
                        if ($t_data->accountName == $acc_name2->accountName) {
                          ?>
                          <tr>
                            <td>
                              <?PHP echo $tree_tab . $acc_name2->accountName; ?>
                            </td>
                            <td style="text-align: right;">
                              <?PHP echo number_format($t_data->other1 * -1, '2', '.', ','); ?>
                            </td>
                          </tr>
                          <?php
                        }
                        ?>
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
                      <td></td>
                    </tr>
                    <?PHP
                    foreach ($table_data as $t_data) {
                      foreach ($acc_names3 as $acc_name3) {
                        ?>

                        <?php
                        if ($t_data->accountName == $acc_name3->accountName) {
                          ?>
                          <tr>
                            <td>
                              <?PHP echo $tree_tab . $acc_name3->accountName; ?>
                            </td>
                            <td style="text-align: right;">
                              <?PHP echo number_format($t_data->other1 * -1, '2', '.', ','); ?>
                            </td>
                          </tr>

                          <?php
                        }
                        ?>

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
                      <td><b><?PHP echo $one_tab;?>Cash at beginning of period</b></td>
                      <td style="text-align: right;">
                        <?PHP

                        $cash_end_of_pe = $n_cash_inc_for_pe+$totalBankIncome;
                        if($table_data3){
                          $cash_begi = $table_data3[0]->other1;
                        }
                        else{
                          $cash_begi = 0.00;
                        }
                        echo "<b>".number_format($cash_begi, '2', '.', ',')."</b>";
                        ?>
                      </td>
                    </tr>
                    <tr><td><b>Cash at end of period</b></td>
                      <td style="text-align: right;">

                        <?PHP
                        $end_bal = $n_cash_inc_for_pe + ($cash_begi);
                        echo "<b>".number_format($end_bal, '2', '.', ',')."</b>";
                        ?>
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
        title: 'QB Lanka (Pvt) Ltd- Profit and Loss Report'
      }, 'print','pdf'

    ]
  } );
} );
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
                    <button onclick="$('#show_given_date_data').val('T');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-success">OK</button>
                    <button onclick="$('#show_given_date_data').val('F');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-danger">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>
