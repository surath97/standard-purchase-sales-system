<?php $accType_selected   =   $this->input->post("account_type"); ?>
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
       Customize General Ledger
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
    
      <!-- <label for="view_report"  class="btn btn-info"><i class="fa fa-list "></i> View Report</label> -->
      <button onclick="$('#notificationModal_2').modal('show');"  class="btn btn-info "><i class="fa fa-list "></i> View Report</button>

      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="8"
      data-table-export-name="Customize General Ledger From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="Customize General Ledger | From - <?php echo $from ?> To - <?php echo $to ?>
      <br><?php echo (!empty($filter) ? '(Filter - '.$filter: ''); echo (!empty($filter)&&!empty($accType_selected) ? ' | ': ''); echo (!empty($accType_selected) ? 'Account - '.$accType_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="8"
      data-table-export-name="Customize General Ledger From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading="General Ledger | From - <?php echo $from ?> To - <?php echo $to ?>
      <br><?php echo (!empty($filter) ? '(Filter - '.$filter: ''); echo (!empty($filter)&&!empty($accType_selected) ? ' | ': ''); echo (!empty($accType_selected) ? 'Account - '.$accType_selected.')': ''); ?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning"><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
            <form class="form-horizontal" action="<?php echo base_url('customize/General_ledger/submitLedgerReport'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">

                <input type="hidden" name="show_given_date_data" id="show_given_date_data" value="F">
                <input type="hidden" name="last_posted_date" id="last_posted_date" value="<?php  echo $this->lastpostingDate[0]->date;?>">

                <div class="col-sm-2">
                  <div class="form-sm-group">
                    <label for="dates" class="col-md-12 no-padding">Dates:</label>
                    <div class="col-md-12 no-padding">
                      <select name="dates" autocomplete="off"  id="erp_date_range_category_select" class="form-control required">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'All': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-sm-group">
                    <label for="from" class="col-md-12 no-padding"> From:</label>
                    <div class="col-md-12 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                        <div class="input-group-addon hidden">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-sm-group">
                    <label for="to" class="col-md-12 no-padding"> To:</label>
                    <div class="col-md-12 no-padding">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                        <div class="input-group-addon hidden">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>
                
                <div class="col-sm-2">
                  <div class="form-sm-group">
                    <label for="branch" class="col-md-12 no-padding"> Type:
                    </label>
                    <div class="col-md-12 no-padding">
                      <select name="account_type"  id="account_type" class="form-control required " onchange="set_accounts(this.value);">
                        <?php

                        if(!empty($accType_selected)){
                          echo "<option value='".$accType_selected."'>".$accType_selected."</option>";
                        }
                        ?>
                        <option value="All">All</option>
                        <option value="Income">Income</option>
                        <option value="Bank">Bank</option>
                        <option value="Account Receivable">Account Receivable</option>
                        <option value="Other Current Asset">Other Current Asset</option>
                        <option value="Fixed Asset">Fixed Asset</option>
                        <option value="Account Payable">Account Payable</option>
                        <option value="Other Current Liability">Other Current Liability</option>
                        <option value="Long Term Liability">Long Term Liability</option>
                        <option value="Equity">Equity</option>
                        <option value="Cost of Goods Sold">Cost of Goods Sold</option>
                        <option value="Expense">Expense</option>
                        <option value="Other Expense">Other Expense</option>
                        <option value="Other Income">Other Income</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-md-2 no-padding">
                  <div class="form-sm-group">
                    <label for="branch" class="col-md-12 no-padding">Filter: </label>
                    <div class="col-md-12 no-padding">
                      <select name="filter"  id="filter" class="form-control required selectize">
                        <option  data-typ="always_show" value="All" <?php if($filter == 'All') echo 'selected'; ?> >All</option>
                        <?php if(!empty($ledger_acc)){
                          foreach ($ledger_acc as $ledg){
                            ?>
                            <option style="display: block;" value="<?php echo $ledg->subName2; ?>" data-typ="<?php echo $ledg->accountType; ?>" <?php if($filter == $ledg->subName2 )echo 'selected'; ?> ><?php echo $ledg->subName; ?></option>

                          <?php }} ?>
                        </select>
                        <?php echo form_error('filter'); ?>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-2 pull-right">
                    <div class="form-sm-group"> 
                      <label for="branch" class="col-md-12 ">Search </label>
                      <div class="col-sm-12">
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

                

                <script>
                function set_accounts(val) {
                  if(val!=''){
                    $("#filter").html();
                    var list_acc    =   "";
                    for(var z=0;z<acc_list.length;z++){
                      if(acc_list[z][0]==val || val =="always_show"|| val =="All"){
                        if(acc_list[z][1]=="<?php echo $filter;?>" ){
                          list_acc    +=  "<option value='"+acc_list[z][1]+"' selected>"+acc_list[z][2]+"</option>";
                        }else{
                          list_acc    +=  "<option value='"+acc_list[z][1]+"'>"+acc_list[z][2]+"</option>";
                        }
                      }
                    }
                    $("#filter").html(list_acc);
                    $(".selectize").select2();
                  }
                }
                var acc_list    =   [];

                var k   =   0;

                acc_list[k] =   [];

                acc_list[k][0]  =   "All";
                acc_list[k][1]  =   "All";
                acc_list[k][2]  =   "All";
                k++;
                <?php if(!empty($ledger_acc)){
                  foreach ($ledger_acc as $ledg){
                    ?>

                    acc_list[k] =   [];

                    acc_list[k][0]  =   "<?php echo $ledg->accountType; ?>";
                    acc_list[k][1]  =   "<?php echo $ledg->subName2; ?>";
                    acc_list[k][2]  =   "<?php echo $ledg->subName; ?>";
                    k++;
                    <?php }} ?>



                    window.onload=function () {
                      set_accounts('<?php echo $accType_selected;?>');


                      $(".selectize").select2();
                      //                                        change_datePickers();
                    }
                    </script>
                    <!-- /.box-body -->

                    <div class="box-footer hide">
                      <div class="col-md-4 btn-toolbar "></div>
                      <div class="col-md-8 btn-toolbar col-md-offset-6">
                        <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                        <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                        <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                        <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                      </div>
                    </div><!-- /.box-footer -->
                  </form>
                  <!--<hr>-->
                </div>
              </div>
              <div class="clearfix"></div>
              <div class="" >
                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
                  <div class="">
                    <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                      <thead>
                        <tr>
                          <th class="text-center">Type</th>
                          <th class="text-center">Date</th>
                          <th class="text-center">Number</th>
                          <th class="text-center">Cheque No</th>
                          <th class="text-center">Description</th>
                          <!--<th>Account</th>-->
                          <th class="text-center">Debit</th>
                          <th class="text-center">Credit</th>
                          <th class="text-center">Balance</th>
                          <th class="text-center remove">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 0;
                        $thisType;
                        $thisName;
                        $type ;
                        $date;
                        $serialNo;
                        $name;
                        $accType;
                        $accName;
                        $debit;
                        $credit;
                        $accTypeAmnt;
                        $accNameAmnt;

                        // For name total
                        $nameDebitAmount = 0;
                        $nameCreditAmount = 0;

                        // For Type Total
                        $typeDebitAmount = 0;
                        $typeCreditAmount = 0;

                        //For main total
                        $mainDebitAmount = 0;
                        $mainCreditAmount = 0;

                        //                                    $total_debit = 0; $total_credit = 0; $final_debit_total = 0; $final_credit_total = 0;
                        $balance = 0 ; // calculate the debit and credit
                        $count = count($table_data);

                        if (!empty($table_data)) {
                          foreach ($table_data as $t_data) {
                            $type = $t_data->type;
                            $date = $t_data->date;
                            $serialNo = $t_data->serialNo;
                            $chequeNo = $t_data->chqno;
                            $name = $t_data->desc;
                            $accType = $t_data->accountType;
                            $accName = $t_data->accountName;
                            $debit = $t_data->Debit;
                            $credit = $t_data->credit;
                            $i++;

                            $accTypeAmnt = $t_data->other2;
                            $accNameAmnt = $t_data->other1;

                            $words = explode(" ", $t_data->date);
                            $date = $words[0];

                            //                                            $mainDebitAmount += $t_data->Debit;
                            //                                            $mainCreditAmount += $t_data->credit;


                            if( ($i == 1) ){  // if and only for first row
                              $thisType = $accType;
                              $thisName = $accName;
                              ?>


                              <tr>
                                <td ><b><?php echo $accType; ?></b></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td style="text-align: right"><b><?php ///echo number_format($accTypeAmnt, '2', '.', ','); ?></b></td>
                                <td></td>
                              </tr>
                              <tr>
                                <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;'.$accName; ?></b></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td style="text-align: right"><b><?php echo number_format($accNameAmnt, '2', '.', ','); ?></b></td>
                                <td></td>
                              </tr>
                              <?php
                              $accNameAmnt    =   0;
                              $balance = $accNameAmnt;  // $t_data->other2;
                              $balance += $debit;  // $t_data->Debit;
                              $balance -= $credit; // $t_data->credit;
                              if($accNameAmnt<0){$nameCreditAmount+=($accNameAmnt*-1);}
                              if($accNameAmnt>0){$nameDebitAmount+=($accNameAmnt);}

                              $nameDebitAmount += $debit;
                              $nameCreditAmount += $credit;
                              ?>
                              <tr  style="">
                                <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;' . $type; ?></td>
                                <td ><?php echo $date; ?></td>
                                <td style="text-align: right" ><?php echo $serialNo; ?></td>
                                <td style="text-align: right" ><?php echo $chequeNo; ?></td>
                                <td ><?php echo $name; ?></td>
                                <!--<td ><?php // echo $t_data->accountName;                                       ?></td>-->
                                <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                                <td class="text-blue text-right">
                                  <?php if($name!="Opening Balance") { ?>
                                    <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                      <!--<form action="<?php // echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">-->
                                      <input type="hidden" name="view_report" value="view_report">
                                      <input type="hidden" name="dates" value="All" >
                                      <input type="hidden" name="from" value="1900-01-01" >
                                      <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                      <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                      <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                      <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                      <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                      <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                    </form>
                                  <?php } ?>
                                </td>
                              </tr>

                              <?php
                            } else {         // if not first row
                              if ($thisType == $accType) {
                                if ($thisName == $accName) {

                                  //                                                    $balance = $accTypeAmnt;
                                  $balance += $debit;
                                  $balance -= $credit;

                                  $nameDebitAmount += $debit;
                                  $nameCreditAmount += $credit;
                                  ?>
                                  <tr  style="">
                                    <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;' . $type; ?></td>
                                    <td ><?php echo $date; ?></td>
                                    <td style="text-align: right" ><?php echo $serialNo; ?></td>
                                    <td style="text-align: right" ><?php echo $chequeNo; ?></td>
                                    <td ><?php echo $name; ?></td>
                                    <!--<td ><?php // echo $t_data->accountName;   ?></td>-->
                                    <td style="text-align: right"><?php echo number_format($debit, '2', '.', ','); ?></td>
                                    <td style="text-align: right"><?php echo number_format($credit, '2', '.', ','); ?></td>
                                    <td style="text-align: right"><?php echo number_format($balance, '2', '.', ','); ?></td>
                                    <td class="text-blue text-right">
                                      <?php if($name!="Opening Balance") { ?>
                                        <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                          <input type="hidden" name="view_report" value="view_report" >
                                          <input type="hidden" name="dates" value="All" >
                                          <input type="hidden" name="from" value="1900-01-01" >
                                          <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                          <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                          <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                          <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                          <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                          <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                        </form>
                                      <?php } ?>
                                    </td>
                                  </tr>
                                  <?php
                                } else { // if new account name
                                  //                                                    $nameDebitAmount = 0;
                                  //                                                    $nameCreditAmount = 0;
                                  //                                                    $nameDebitAmount += $debit;
                                  //                                                    $nameCreditAmount += $credit;

                                  ?>
                                  <tr class="pdf-header-2">
                                    <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total '.$thisName; ?></b></td>
                                    <td ></td>
                                    <td ></td>
                                    <td ></td>
                                    <td ></td>
                                    <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                    <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                    <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                    <!--<td style="text-align: right"><b><?php // echo number_format(($balance) ,'2','.',','); ?></b></td>-->
                                    <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',' '); ?></b></td>
                                    <td></td>
                                  </tr>
                                  <tr>
                                    <td colspan="8" ></td>
                                  </tr>
                                  <?php
                                  $typeDebitAmount += $nameDebitAmount;
                                  $typeCreditAmount += $nameCreditAmount;

                                  $nameDebitAmount = $nameCreditAmount = 0;
                                  $thisName = $accName;

                                  $balance = 0;
                                  $balance += $debit;
                                  $balance -= $credit;

                                  $nameDebitAmount += $debit;
                                  $nameCreditAmount += $credit;


                                  ?>

                                  <tr>
                                    <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;'.$accName; ?></b></td>
                                    <td ></td>
                                    <td ></td>
                                    <td ></td>
                                    <td ></td>
                                    <td ></td>
                                    <td ></td>
                                    <td style="text-align: right"><b><?php  echo number_format($accNameAmnt,'2','.',','); ?></b></td>
                                    <td></td>
                                  </tr>

                                  <?php
                                  $accNameAmnt=0;

                                  if($accNameAmnt<0){$nameCreditAmount+=($accNameAmnt*-1);}
                                  if($accNameAmnt>0){$nameDebitAmount+=($accNameAmnt);}
                                  ?>
                                  <tr  style="">
                                    <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;'.$type; ?></td>
                                    <td ><?php echo $date; ?></td>
                                    <td style="text-align: right" ><?php echo $serialNo ; ?></td>
                                    <td style="text-align: right" ><?php echo $chequeNo ; ?></td>
                                    <td ><?php echo $name; ?></td>
                                    <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                    <td style="text-align: right"><?php echo number_format($debit,'2','.',','); ?></td>
                                    <td style="text-align: right"><?php echo number_format($credit,'2','.',','); ?></td>
                                    <td style="text-align: right"><?php echo number_format($balance,'2','.',','); ?></td>
                                    <td class="text-blue text-right">
                                      <?php if($name!="Opening Balance") { ?>
                                        <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                          <input type="hidden" name="view_report" value="view_report" >
                                          <input type="hidden" name="dates" value="All" >
                                          <input type="hidden" name="from" value="1900-01-01" >
                                          <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                          <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                          <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                          <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                          <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                          <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                        </form>
                                      <?php } ?>
                                    </td>
                                  </tr>

                                  <?php
                                }
                              } else { // if new accountType

                                $typeDebitAmount += $nameDebitAmount;
                                $typeCreditAmount += $nameCreditAmount;

                                $mainDebitAmount += $typeDebitAmount;
                                $mainCreditAmount += $typeCreditAmount;

                                ?>
                                <tr class="pdf-header-2">
                                  <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total '.$thisName; ?></b></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                  <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',','); ?></b></td>
                                  <td></td>
                                </tr>
                                <tr>
                                  <td colspan="9" ></td>
                                </tr>
                                <tr class="pdf-header-2">
                                  <td ><b><?php echo 'Total '.$thisType; ?></b></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td style="text-align: right"><b><?php echo number_format($typeDebitAmount,'2','.',','); ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format($typeCreditAmount,'2','.',','); ?></b></td>
                                  <td style="text-align: right"><b><?php echo number_format(($typeDebitAmount - $typeCreditAmount),'2','.',','); ?></b></td>
                                  <td></td>
                                </tr>
                                <tr>
                                  <td colspan="9" ></td>
                                </tr>
                                <?php

                                //                                                    $mainDebitAmount += $typeDebitAmount;
                                //                                                    $mainCreditAmount += $typeCreditAmount;
                                //                                                    $typeDebitAmount += $nameDebitAmount;
                                //                                                    $typeCreditAmount += $nameCreditAmount;
                                //
                                $nameDebitAmount = $nameCreditAmount = 0;
                                $typeDebitAmount = $typeCreditAmount = 0;
                                //                                                    $thisName = $accName;

                                // for new type

                                //                                                    $nameDebitAmount += $debit;
                                //                                                    $nameCreditAmount += $credit;

                                $thisType = $accType;
                                $thisName = $accName;
                                ?>


                                <tr>
                                  <td ><b><?php echo $accType; ?></b></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td style="text-align: right"><b><?php //echo number_format($accTypeAmnt,'2','.',','); ?></b></td>
                                  <td></td>
                                </tr>
                                <tr>
                                  <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;'.$accName; ?></b></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td ></td>
                                  <td style="text-align: right"><b><?php echo number_format($accNameAmnt,'2','.',','); ?></b></td>
                                  <td></td>
                                </tr>
                                <?php
                                $accNameAmnt    =   0;
                                $balance = $accNameAmnt;
                                $balance += $debit;
                                $balance -= $credit;


                                if($accNameAmnt<0){$nameCreditAmount+=($accNameAmnt*-1);}
                                if($accNameAmnt>0){$nameDebitAmount+=($accNameAmnt);}


                                $balance = $accNameAmnt;  // $t_data->other2;
                                $balance += $debit;  // $t_data->Debit;
                                $balance -= $credit; // $t_data->credit;

                                $nameDebitAmount += $debit;
                                $nameCreditAmount += $credit;
                                ?>
                                <tr  style="">
                                  <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;'.$type; ?></td>
                                  <td ><?php echo $date; ?></td>
                                  <td style="text-align: right" ><?php echo $serialNo ; ?></td>
                                  <td style="text-align: right" ><?php echo $chequeNo ; ?></td>
                                  <td ><?php echo $name; ?></td>
                                  <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                  <td style="text-align: right"><?php echo number_format($debit,'2','.',','); ?></td>
                                  <td style="text-align: right"><?php echo number_format($credit,'2','.',','); ?></td>
                                  <td style="text-align: right"><?php echo number_format($balance,'2','.',','); ?></td>
                                  <td class="text-blue text-right">
                                    <?php if($name!="Opening Balance") { ?>
                                      <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                        <input type="hidden" name="view_report" value="view_report" >
                                        <input type="hidden" name="dates" value="All" >
                                        <input type="hidden" name="from" value="1900-01-01" >
                                        <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                        <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                        <input type="hidden" name="id" value="<?php echo $serialNo; ?>" >
                                        <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                        <input type="hidden" name="filter" value="<?php // echo $t_data->accountSubName;   ?>" >
                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                      </form>
                                    <?php } ?>
                                  </td>
                                </tr>
                                <?php
                              }
                            }

                            if($i == $count){ // if last row

                              $typeDebitAmount += $nameDebitAmount;
                              $typeCreditAmount += $nameCreditAmount;

                              $mainDebitAmount += $typeDebitAmount;
                              $mainCreditAmount += $typeCreditAmount;
                              ?>
                              <tr class="pdf-header-2">
                                <td ><b><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total '.$thisName; ?></b></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <!--<td ><?php // echo $t_data->accountName; ?></td>-->
                                <td style="text-align: right"><b><?php echo number_format($nameDebitAmount,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($nameCreditAmount,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format(($nameDebitAmount - $nameCreditAmount) ,'2','.',','); ?></b></td>
                                <td></td>
                              </tr>
                              <tr>
                                <td colspan="9" ></td>
                              </tr>
                              <tr class="pdf-header-2">
                                <td ><b><?php echo 'Total '.$thisType; ?></b></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                <td style="text-align: right"><b><?php echo number_format($typeDebitAmount,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($typeCreditAmount,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format(($typeDebitAmount - $typeCreditAmount),'2','.',','); ?></b></td>
                                <td></td>
                              </tr>
                              <tr>
                                <td colspan="9" ></td>
                              </tr>
                              <tr class="pdf-header-1">
                                <td colspan="5" ><b>Final Total </b></td>
                                <td style="text-align: right"><b><?php echo number_format($mainDebitAmount,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format($mainCreditAmount,'2','.',','); ?></b></td>
                                <td style="text-align: right"><b><?php echo number_format(($mainDebitAmount - $mainCreditAmount),'2','.',','); ?></b></td>
                                <td></td>
                              </tr>
                              <?php
                            }
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

            </div><!-- /.box -->
            <!-- /.box -->

            <!--*************************end of creating your amazing application!********************-->
          </div><
        </div><!-- /.box -->

      </section><!-- /.content -->
    </div> <!-- /.content-wrapper -->
    <script>
    $(document).ready(function () {
      $('#table_report tbody tr td:last-child').addClass('remove');
    });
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
