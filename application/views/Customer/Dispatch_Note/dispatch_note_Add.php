<!-- Content Wrapper. Contains page content -->
<style>

  #chkAll{
    height: 13px !important;
  }

	#aa {
		background-color: pink;
		width: 100px;
		margin-left: 0px;
		color: black;
		text-align: left;
		font-weight: bold;
		padding: 4px;
		/*text-transform: uppercase;*/
		font-family: Verdana, Arial, Helvetica, sans-serif;
		font-size: xx-small;
	}

	#space {
		width: 3px;
	}

	.control-label {
		text-align: left !important;
		font-size: 14px !important;
		padding-top: 0px !important;
	}

	.box.box-primary {
		border-top-color: #fff;
	}

	.form-control-custom {
		border-radius: 4px !important;
		padding-left: 8px !important;
		height: 30px !important;
		width: 100% !important;
		border: 1px solid #a1a1a1;
	}

	.form-control {
		border: 1px solid #a1a1a1;
	}

	.select2-selection {
		padding-left: 1px !important;
	}

	.select2-selection__rendered {
		padding-left: 8px !important;
		margin-top: -6px !important;
	}

	table td {
		padding: 0.5px !important;
	}

	/* .box-footer{
		border-top:none!important;
	} */
	/* .box.box-primary {
		border-top-color: #3c8dbc00;
	} */
	.select2-container .select2-selection--single {
		height: 30px !important;
		width: 100% !important;
	}

	.select2-container--default {
		width: 100% !important;
	}

	.content-header .heading h1 {
		font-size: 24px;
		margin: 0;
		/* padding-top: 15px; */
	}

	/* .content-wrapper{
		min-height: 900px!important;
	} */
	.form-group-sm .form-control {
		font-size: 14px !important;
	}

</style>

<style>
    #my_data_table_length , #my_data_table_filter, #my_data_table_info, #my_data_table_paginate {
        padding : 0 15px;
    }
    #my_data_table_load_cashsale_length , #my_data_table_load_cashsale_filter, #my_data_table_load_cashsale_info, #my_data_table_load_cashsale_paginate {
        padding : 0 15px;
    }
</style>

<div class="content-wrapper">
  	<!-- Content Header (Page header) -->
	<section class="content-header" style="padding-top: 10px;">
		<h1>
			<i class="fa fa-briefcase"></i>
			Dispatch Note
			<!--<small>it all starts here</small>-->
		</h1>
		<a href="#" class="pull-right" style="margin-top: -20px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
	</section>


  <!-- Main content -->
  <section class="content">

	<!-- Default box -->
	<!--<div class="box">-->
	<div class="">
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

		</h5>
		<!--                <div class="box-tools pull-right">
		<button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
		</div>-->
	</div>

	<?PHP
		if($this->dateControlForm[14]->form == 'Dispatch Note'){

			$backDate = $this->dateControlForm[14]->backDate;
			$forwardDate = $this->dateControlForm[14]->forwardDate;
			$isCheckckb = $this->dateControlForm[14]->isCheckckb;
			}else{

			$backDate =0;
			$forwardDate =0;
			$isCheckckb =0;
		}
	?>

		<!--***********************Start creating your amazing application!**********************-->
		<form autocomplete="off" id="invoice"  class="form-horizontal" action="<?php echo base_url('customer_controll/Dispatch_note_controll/submitForm'); ?>" method="post" onsubmit="document.getElementById('venName').disabled=false;return checkEmptyFielss();" onkeypress="return event.keyCode != 13;">

			
			<div class="box-body " style="background-color:#FFF;">
				<div class="row" style="padding:0 15px">

					<input type="hidden" value="dispatch_note"  name="format" id="format" >
					
					<div class="col-sm-12" style="padding-left: 10px;padding-right: 10px;">

						<div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
							<div class="form-group-sm">
								<label for="venName" class=" control-label">Customer Name&nbsp; <span style="color:red;" >*</span> </label>
								<select name="venName"  id="venName" class="form-control selectize" required=""    onchange="addNewVender()" >
									<option></option>
									<?php if ($this->saveper[0]->customerlist==1) { ?> <option >Add New</option> <?php } ?>
									<option value=''>Customer Search</option>
									<?php
										foreach ($customerList as $list) {
									?>
											<option  value="<?php echo $list->customer; ?>"><?php echo $list->customer; ?></option>
									<?php
										}
									?>
								</select>
								<?php echo form_error('venName'); ?>
							</div>
						</div>

						<div class="<?php if($cusHList[0]->class=="1"){ ?>form-group-sm col-sm-3<?php }else{?> hidden<?php }?>" style="padding-left: 0px;padding-right: 3px;">
							<label for="clz" class=" control-label"><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
							<select name="class"  id="class" class="form-control" onchange="addNewClass()">
								<option></option>
								<!--<option>Add New</option>-->
								<?php
								foreach ($classList as $clases) {
									?>

									<option <?php if($this->companyInfo['pref_class']==$clases->className){echo "selected";}?> value="<?php echo $clases->className; ?>"><?php echo $clases->className; ?></option>

									<?php
								}
								?>
							</select>
							<?php echo form_error('class'); ?>

						</div>   

						<div class="form-group-sm col-sm-3 <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>" style="padding-left: 0px;padding-right: 3px;">
							<label for="site" class="control-label"><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><span style="color:red;" >*</span>  </label>
							<!--<div class="col-sm-8">-->
							<select name="site"  id="site" class="form-control" onchange="addNewSite();updateAllonHand();" required>
								<option></option>
								<!--<option>Add New</option>-->
								<?php if($_SESSION['session_user_data']['userAssignSite']>0){?>
								<!--<option disabled="true">Add New</option>-->
								<?php }else{?>
								<!--<option>Add New</option>-->

								<?php }?>
								<?php foreach ($siteList as $sites) { ?>
								<option <?php if($this->companyInfo['pref_site']==$sites->siteName){echo "selected";}?> value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
								<?php
								}
								?>
							</select>
							<?php echo form_error('site'); ?>
							<!--</div>-->
						</div>

						<div class="form-group-sm col-sm-2" style="padding-left: 0px;padding-right: 0px;">
							<label for="loadSelect" class="control-label"> Load&nbsp;</label>
							<div class="">
								<select id="loadInvoice" class="form-control" onchange="selectLoad(this.value);" name="loadInvoice" >
									<option></option>
									<option data-toggle="modal" value="invoice" >Invoice</option>
									<option data-toggle="modal" value="cash" >Cash Invoice</option>

								</select>
							</div>
						</div> 

						<div class="col-sm-3 row pull-right hide">
							<div class="form-group-sm">
							<label for="transFerTo" class="col-sm-6 control-label">Transfer To&nbsp;</label>
								<div class="col-sm-6">
									<select name="transFerTo"  id="transFerTo" class="form-control pull-right">
									<option ></option>
									<option value="po">Sales Return</option>
									</select>
								</div>
							</div>
						</div>

					</div>      

					<div class="col-sm-12" style="padding-left: 10px;padding-right: 10px;">
					
						<div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
							<div class="form-group-sm" >
								<label for="add" class="control-label">
										Address &nbsp;
									</label>
									<textarea id="address" name="address" class="form-control" placeholder="address" style="width: 100%; height: 84px;border-radius: 4px !important"></textarea>
								<?php // echo form_error('address'); ?>
							</div>
						</div>

						<div class="col-sm-3" style="padding-left: 0px;padding-right: 3px;">
							<div class="form-group-sm">
								<label for="deliverDestination" class="control-label">
									Delivery Destination
								</label>
								<textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 100%; height: 84px;border-radius: 4px !important"></textarea>
							</div>                
						</div>        

						<div class="col-sm-3"></div>

						<div class="col-sm-2 pull-right" style="padding-left: 0px;padding-right: 0px;">
						
							<div class="form-group-sm  ">
								<label for="serialno" class=" control-label " style="text-align: left;"> DPN No&nbsp;<span style="color:red;" ></span></label>
								<div class="">
									<input type="text" readonly="" class="form-control form-control-custom" style="text-align: right;margin-bottom: 12px;" value="<?php echo $serialNo; ?>"  name="serialno" id="serialno" placeholder="">
								</div>
								<?php echo form_error('serialno'); ?>
							</div>

							<div class="form-group-sm " style="margin-top: -12px;">
								<label for="date" class=" control-label" style="text-align: left;"> Date &nbsp;<span style="color:red;" ></span></label>
								<div class="">
									<input type="text" class="form-control form-control-custom date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $to1; ?>"  name="date" id="date" placeholder="" readonly style="background-color: #FFFFFF;" onchange="validateDate();validatepostingDate();">
								</div>
								<?php echo form_error('date'); ?>
							</div>

						</div>

					</div>

					<div class="col-sm-12" style="padding-left: 10px;padding-right: 10px;">
							
						<div class=" ">

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="orderBy" class=" control-label"><?php if($cusHList[0]->orderBytitle==""){ ?>Order By <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
								<select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
									<option></option>
									<?php
									foreach ($orderBy as $row) {
									?>

									<option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

									<?php
									}
									?>
								</select>
								<?php echo form_error('orderBy'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;"class="<?php if($cusHList[0]->checkedBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="chackedBy" class=" control-label"><?php if($cusHList[0]->checkedBytitle==""){ ?>Checked By <?php }else{ echo htmlentities($cusHList[0]->checkedBytitle); }?> </label>
								<br>
								<select name="chackedBy"  id="chackedBy" class="form-control" onchange="addNewCheckBy()">
									<option></option>
									<?php
									foreach ($cheakBy as $row) {
									?>

									<option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

									<?php
									}
									?>
								</select>
								<?php echo form_error('chackedBy'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->buyer=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="byer" class=" control-label"><?php if($cusHList[0]->buyertitle==""){ ?>Buyer <?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
								<select name="byer"  id="byer" class="form-control" onchange="addNewByearNewNew()">
									<option></option>
									<?php if ($this->saveper[0]->replist==1) { ?> <option >Add New</option> <?php } ?>
									<?php
									foreach ($byer as $row) {
									?>

									<option value="<?php echo $row->cusInitial; ?>"><?php echo $row->cusName; ?></option>

									<?php
									}
									?>
								</select>
								<?php echo form_error('byer'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->shipVia=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="shipVia" class=" control-label"><?php if($cusHList[0]->shipViatitle==""){ ?>Ship Via <?php }else{ echo htmlentities($cusHList[0]->shipViatitle); }?> </label>
								<select name="shipVia"  id="shipVia" class="form-control" onchange="addShipVia()">
									<option></option>
									<option>Add New</option>
									<?php
									foreach ($shipVia as $row) {
									?>

									<option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

									<?php
									}
									?>
								</select>
								<?php echo form_error('shipVia'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->poNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="_pono" class="control-label"><?php if($cusHList[0]->poNotitle==""){ ?>PO No <?php }else{ echo htmlentities($cusHList[0]->poNotitle); }?></label>
								<input type="text" class="form-control form-control-custom" name="pono" id="pono">
								<?php echo form_error('pono'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="other3" class=" control-label"><?php if($cusHList[0]->other3title==""){ ?>Other 3 <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
								<input type="text" class="form-control form-control-custom" name="other3" id="other3">
								<?php echo form_error('other3'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="_Expectdate" class=" control-label"><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>

								<div class="">
									<input type="text" class="form-control form-control-custom date-picker" value="<?php echo $to1;?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">
								</div>
								<?php echo form_error('expectdate'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="jobNo" class=" control-label"><?php if($cusHList[0]->jobNotitle==""){ ?>Job No <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>

								<select name="jobNo"  id="jobNo" class="form-control form-control-custom" onchange="addJobNo()">
									<option></option>
									<option>Add New</option>
									<?php foreach ($jobNo as $jobs) { ?>
									<option value="<?php echo $jobs->jobNo ?>"><?php echo $jobs->jobNo ?></option>
									<?php
									}
									?>
								</select>
								<?php echo form_error('jobNo'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 0px;" class="<?php if($cusHList[0]->attent=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="attent" class=" control-label"><?php if($cusHList[0]->attenttitle==""){ ?>Attent <?php }else{ echo htmlentities($cusHList[0]->attenttitle); }?></label>

								<input type="text" class="form-control form-control-custom" name="attent" id="attent">
								<?php echo form_error('attent'); ?>

							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="terms" class=" control-label"><?php if($cusHList[0]->termstitle==""){ ?>Terms <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>

								<select name="terms"  id="terms" class="form-control" onchange="addTerms_mod_frm()">
									<option></option>
									<option>Add New</option>
									<?php
									foreach ($terms as $row) {
									?>

									<option value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

									<?php
									}
									?>
								</select>
								<?php echo form_error('terms'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" style="clear:both;" class="<?php if($cusHList[0]->dueDate=="1"){ ?>form-group-sm clearfix  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="_duedate" class="control-label"><?php if($cusHList[0]->dueDatetitle==""){ ?>Due Date <?php }else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>

								<div class=" input-group">
									<input type="text" class="form-control form-control-custom date-picker" value="<?php echo $to1;?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">
								</div>
								<?php echo form_error('duedate'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="fob" class=" control-label"><?php if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>

								<input type="text" class="form-control form-control-custom" name="fob" id="fob" >
								<?php echo form_error('fob'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="deliverTo" class="control-label"><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To&nbsp; <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>

								<input type="text" class="form-control form-control-custom" name="deliverTo" id="deliverTo" >
								<?php echo form_error('deliverTo'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="form-group-sm col-sm-2">
								<label for="jobOrderNo" class="control-label">Job Order No&nbsp;</label>
								<input type="text" class="form-control form-control-custom" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
								<?php echo form_error('jobOrderNo'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="other1" class=" control-label"><?php if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
								<input type="text" class="form-control form-control-custom" name="other1" id="other1" >
								<?php echo form_error('other1'); ?>
							</div>

							<div style="padding-left: 0px;padding-right: 3px;" class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
								<label for="_other2" class=" control-label"><?php if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
								<input type="text" class="form-control form-control-custom" name="other2" id="other2" >
								<?php echo form_error('other2'); ?>
							</div>

						</div>

						<!--==================================================================================Table====================================-->

					</div>

				</div>

			</div>

			<!--==================================================================================Table====================================-->

			<div class="" style="margin-top: 5px;">
				
				<div class=" panel panel-body well " style="padding-top: 10px;padding-right: 10px;padding-bottom: 10px;padding-left: 10px;margin-bottom: 5px;">
				
					<div id="cashinvLoadArea">

						<div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;padding-left: 0px;padding-right: 0px;">    <!--max-height: 300px; overflow-y: scroll;-->
							
							<table id="my_data_table_3invoice" name="my_data_table_3invoice" class="table table-bordered table-striped table-hover table-responsive ">
								
								<colgroup>
									<col width="20%">
									<col width="20%">
									<col width="20%">
									<col width="10%">
									<col width="15%">
									<col width="15%">
								</colgroup>

								<thead style="background-color: white; " class="form-group-sm">
									<tr>
										<th style="text-align: center;">Item Code</th>
										<th style="text-align: center;">Description</th>
										<th style="text-align: center;">Onhand</th>
										<th style="text-align: center;">Qty</th>
										<th style="text-align: center" class="hide">Rate</th>
										<th style="text-align: center" class="hide">Amount</th>
										<th style="text-align: center;" <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount%&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>
										<th style="text-align: center;" <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?></th>
										<th style="text-align: center;" class="hide">Total</th>
										<th style="text-align: center;" <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></th>
										<th style="text-align: center;" <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?></th>
										<th style="text-align: center;" <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->unittitle==""){ ?>Unit&nbsp; <?php }else{ echo htmlentities($cusHList[0]->unittitle); }?></th>
										<th></th>
										<th class="hide">item_Type</th>

										<!--<th>Action </th>-->
									</tr>
								</thead>

								<tbody>
									<?php
										$item = $itemCmbData['rowCount'];
										for ($i = 0; $i < 2; $i++) {
									?>
										<tr>
											<td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>"  style="width: 100%" onclick="//setItem('<?php echo $i; ?>')" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"> <!-- onchange="getDataTblOtherDetails-->
												<option></option>
												<option value=''>Advance Search</option>
												<?php  for ($j = 0; $j < $item; $j++) { ?>
												<option value="<?php  echo $itemCmbData[$j]['value']?>"><?php  echo $itemCmbData[$j]['text']; ?></option>
												<?PHP  } ?>
												</select>
											</td>
											<td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control form-control-custom" rows="1" placeholder="" style="font-size: 9;width: 100%"  ></textarea>  </td>
											<td id="onHand_td<?php echo $i; ?>"><input type="text" class="form-control form-control-custom" name="onHand_txt<?php echo $i; ?>" id="onHand_txt<?php echo $i; ?>" style="width: 100%;text-align: right;"></td>
											<td id="qty_td<?php echo $i; ?>"> <input type="number" min="0.01" step="0.01" class="form-control form-control-custom" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width: 100%;text-align: center;" onchange="calcAmount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                              ?>')" calculations(no) -->
											<td class="hide" id="rate_td<?php echo $i; ?>"><input type="number" min="0" step="0.01" class="form-control form-control-custom" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calcAmount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                                                                       ?>')" -->
											<td class="hide" id="amout_td<?php echo $i; ?>"><input type="text" class="form-control form-control-custom" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calcRate('<?php echo $i; ?>')"  ></td><!--onblur="calcRate('<?php // echo $i;                                                                                      ?>')"-->
											<td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?> id="disRate_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01" class="form-control form-control-custom" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calculateDiscount('<?php echo $i; ?>')"  ></td><!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->
											<td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>  id="discount_t<?php echo $i; ?>"><input type="text" class="form-control form-control-custom" name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width: 100%;text-align: right;"  ></td>
											<td class="hide" id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control form-control-custom" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" style="width: 100%;text-align: right;"  ></td>
											<td  <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?>  id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control form-control-custom ab" id="class_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" ><option> </option>
													<?PHP
													foreach ($classList as $row) {
													?>
													<option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
													<?PHP
													}
													?>
												</select>
											</td>
											<td  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>  id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control form-control-custom ab" id="site_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" ><option>
													<?PHP
													foreach ($siteList as $row) {
													?>
													<option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
													<?PHP
													}
													?>
												</option> </select>
											</td>
											<td  <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>  id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>" class="form-control form-control-custom ab" id="unit_se<?php echo $i; ?>"  style="width: 100%;height: 26px;" >
													<option></option>
													<?PHP
													foreach ($unitList as $row) {
													?>
													<option value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
													<?PHP
													}
													?>
												</select>
											</td>
											<td class="text-blue text-center">
												<button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
											</td>
											<td class="hide" id="itm_type_td<?php echo $i; ?>"><input type="text" class="form-control form-control-custom" name="itm_type_txt<?php echo $i; ?>" id="itm_type_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>
										</tr>
									<?php
										}
									?>
								</tbody>
							</table>
							
							<p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
							<!-- <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right" style="margin-top: -30px;"><i class="fa fa-eraser"></i> Add Lines</button> -->
						</div>
					
					</div>

					<br><br><br><br>

				</div>

				<div class="col-sm-12 row hide">
						<div class="col-sm-2 ">
						<div class="form-group-sm col-sm-12">
							<label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
							<input readonly type="text" class="form-control" style="text-align:center" name="qty" id="qty" >
							<?php echo form_error('qty'); ?>
						</div>
						</div>
						<div class="col-sm-2">
						<div class="form-group-sm col-sm-12">
							<label for="amount" class=" control-label">Amount&nbsp;</label>
							<input readonly type="text" style="text-align: right" class="form-control" name="amount" id="amount" >
							<?php echo form_error('amount'); ?>
						</div>
						</div>
						<div class="col-sm-2  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>">
						<div class="form-group-sm col-sm-12">
							<label for="discount" class=" control-label"><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
							<input readonly type="text" class="form-control" name="discount" id="discount" style="text-align: right" >
							<?php echo form_error('discount'); ?>
						</div>
						</div>
						<div class="col-sm-2  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
						<div class="form-group-sm col-sm-12">
							<label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> Total&nbsp;</label>
							<input readonly type="text" class="form-control" style="text-align: right" value=""  name="nbtTotal" id="nbtTotal"  style="text-align: right">
							<?php echo form_error('nbtTotal'); ?>
						</div>
						</div>
						<div class="col-sm-2  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
						<div class="form-group-sm col-sm-12 ">
							<label for="vatAmount" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> Amount&nbsp;</label>
							<input readonly type="text" class="form-control" name="vatAmount" id="vatAmount" style="text-align: right" >
							<?php echo form_error('vatAmount'); ?>
						</div>
						</div>
						<div class="col-sm-2">
						<div class="form-group-sm col-sm-12 hide">
							<label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
							<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
						</div>
						</div>
					</div>

					</div>

					<div class="col-sm-12 row hide">
					<div class="col-sm-2 ">

						<div class="form-group-sm col-sm-12">
						<label for="currency" class=" control-label">Currency &nbsp;</label>
						<input type="text" class="form-control" readonly="" value="" name="currency" id="currency"  >
						<?php echo form_error('currency'); ?>
						</div>
					</div>
					<div class="col-sm-1">

						<div class="form-group-sm col-sm-">
						<label for="rate" class="control-label">Rate&nbsp;</label>
						<input readonly type="text" class="form-control" name="rate" id="rate" >
						<?php echo form_error('rate'); ?>
						</div>
					</div>

					<div class="col-sm-3">
						<div class="form-group-sm col-sm-12">
						<label for="cmbAccount" class="control-label">Account &nbsp; </label>
						<select name="cmbAccount"  id="cmbAccount" class="form-control" >
							<?php
							$item = $accountCmbData['rowCount'];
							for ($j = 0; $j < $item; $j++) {
							?>
							<option value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
							<?php
							}
							?>
						</select>
						<?php echo form_error('nbt'); ?>
						</div>

					</div>

					<div class="col-sm-2">

					</div>
					<div class="col-sm-2 ">




					</div>

					<div class="col-sm-2">
						<div class="form-group-sm col-sm-12">
						<label for="totAmount" class="control-label">Total Amount&nbsp;</label>

						<input type="text" class="form-control" style="text-align: right;" value="" name="totAmount" id="totAmount" >
						<?php echo form_error('other1'); ?>

						</div>

					</div>
					</div>

					<div class="col-sm-12 row ">



					<div class="col-sm-2 hide">
						<div class="col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
						<div class="form-group-sm col-sm-12">
							<label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> &nbsp;</label>

							<select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
							<option></option>
							<option>Add New</option>

							<?php
							foreach ($tx_nbt as $nbt) {
								?>
								<option value="<?php echo $nbt->rate; ?>"><?php echo $nbt->rate; ?></option>
								<?php
							}
							?>
							</select>
							<?php echo form_error('nbt'); ?>

						</div>
						</div>
						<div class="col-sm-12  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
						<div class="form-group-sm col-sm-12 ">
							<label for="vatAmount" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> &nbsp;</label>
							<select name="vat"  id="vat" class="form-control" onchange="calculateVat()">
							<option></option>
							<option>Add New</option>
							<?php
							foreach ($tx__vat as $vat) {
								?>
								<option value="<?php echo $vat->rate; ?>"><?php echo $vat->rate; ?></option>
								<?php
							}
							?>
							</select>
							<?php echo form_error('vat'); ?>

						</div>
						</div>
					</div>
					<div class="col-sm-2 hide">
						<div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
						<label for="nbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> % &nbsp; </label>
						<input readonly type="text" class="form-control" value="" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right" >
						<?php echo form_error('txtNbt'); ?>

						</div>
						<div class="form-group-sm col-sm-12  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
						<label for="vat" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> %&nbsp; </label>
						<input readonly type="text" class="form-control" value="" name="txtVat" id="txtVat"  style="text-align: right">
						<?php echo form_error('txtVat'); ?>

						</div>
					</div>

					<div class="col-sm-2 hide">
						<div class="form-group-sm col-sm-12">
						<label for="subTot" class=" control-label">Sub Total&nbsp;</label>
						<input type="text" class="form-control" value="" style="text-align: right" name="subTot" id="subTot" >
						<?php echo form_error('subTot'); ?>

						</div>
						<div class="form-group-sm col-sm-12">
						<label for="txtTot" class="control-label-sm">Total&nbsp;</label>
						<input type="text" class="form-control" readonly=""  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
						<?php echo form_error('txtTot'); ?>

						</div>
					</div>
				</div>

				<div style="clear:both;"></div>

				<div class="box-footer" >
					
					<br/><br/>

					<div class="col-sm-12 row " style="margin-top: -45px;">
						<div class="col-sm-6" style="padding-left: 0px;">
							<div class="form-group-sm col-sm-12">
								<label for="memo" class="control-label">Memo&nbsp;</label>

								<textarea  class="form-control" name="memo" id="memo"  style="width: 507px; height: 88px;border-radius:4px!important" ></textarea>
								<?php echo form_error('memo'); ?>

							</div>
						</div>
					</div>  

					<div class="col-sm-12 btn-toolbar" style="padding-right: 0px;">
						<button type="submit" value="remove" name="remove" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
						<button class="btn btn-default pull-right  " onclick="document.getElementById('invoice').target=''" name="print_preview" id="print_preview" value="print_preview" type="submit"><i style="position: static" class="fa fa-print"></i> Save & Print</button>
						<button type="submit" onclick="document.getElementById('invoice').target=''" value="submit" name="submit" class="btn btn-info  pull-right "><i class="fa fa-arrow-circle-up" style="position: static"></i> Save</button>
					</div>

				</div>

			</div>
				
			<!--==================================================================================Models====================================-->

			<!--======================model Order By============================-->
				<div  class="modal fade"  tabindex="-1"   data-backdrop="static" data-keyboard="false" id="orderByModal">
					<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content center">
						<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Order By</h4>
						</div>
						<div class="modal-body">
						<div class="form-group">
							<label for="txtoderByName" class="col-sm-3 control-label">Enter Name&nbsp;</label>
							<div class="col-sm-8">
							<input type="text" class="form-control" name="txtoderByName" id="txtoderByName" >
							<label for="lblorderDetails" id="lblorderDetails" class="col-sm- control-label">&nbsp;</label>
							</div>
						</div>
						</div>
						<div class="modal-footer">
						<div class="col-sm-8">
							<button type="button"  id="btnSaveOrder" class="btn btn-info oredrBy"  onclick="saveOrderByPopup()"><i class="fa fa-arrow-circle-up"></i> Save</button>
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
						</div>
					</div>

					</div>
				</div>
				<!--======================model Check By============================-->
				<div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="checkByModal" role="dialog">
					<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content center">
						<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Check By</h4>
						</div>
						<div class="modal-body">
						<div class="form-group">
							<label for="txtCheckBy" class="col-sm-3 control-label">Enter Name&nbsp;</label>
							<div class="col-sm-8">
							<input type="text" class="form-control" name="txtCheckBy" id="txtCheckBy" >
							<label for="lblCheckByDetails" id="lblCheckByDetails" class="col-sm- control-label">&nbsp;</label>
							</div>
						</div>
						</div>
						<div class="modal-footer">
						<div class="col-sm-11">
							<button type="button"  id="btnSaveCheakBy" class="btn btn-info oredrBy"  onclick="saveCheakByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
							<button type="button"  id="btnSaveCheakBy" class="btn btn-success oredrBy" data-dismiss="modal"  onclick="saveCheakByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
							<!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
						</div>
						</div>
					</div>

					</div>
				</div>
				<!--======================model Byear============================-->
				<div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="ByerModal" role="dialog">
					<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content center">
						<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Byer</h4>
						</div>
						<div class="modal-body">
						<div class="form-group">
							<label for="txtoderByName" class="col-sm-3 control-label">Enter Name&nbsp;</label>
							<div class="col-sm-8">
							<input type="text" class="form-control" name="txtByer" id="txtByer" >
							<label for="lblByerDetails1" id="lblByerDetails" class="col-sm- control-label">&nbsp;</label>
							</div>
						</div>
						</div>
						<div class="modal-footer">
						<div class="col-sm-11">
							<button type="button"  id="btnSaveByer" class="btn btn-info "  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
							<button type="button"  id="btnSaveByer" class="btn btn-success " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save & Close</button>
							<!--<button type="button"  id="btnSaveByer" class="btn btn-info " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save</button>-->
						</div>
						</div>
					</div>

					</div>
				</div>
				<!--======================model ship Via============================-->
				<div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="shipViaModal" role="dialog">
					<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content center">
						<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">ship Via</h4>
						</div>
						<div class="modal-body">
						<div class="form-group">
							<label for="txtShipVia" class="col-sm-3 control-label">Enter Name&nbsp;</label>
							<div class="col-sm-8">
							<input type="text" class="form-control" name="txtShipVia" id="txtShipVia" >
							<label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- control-label">&nbsp;</label>
							</div>
						</div>
						</div>
						<div class="modal-footer">
						<div class="col-sm-11">
							<button type="button"  id="btnSaveShipVia" class="btn btn-info oredrBy"  onclick="saveShipViaPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
							<button type="button"  id="btnSaveShipVia" class="btn btn-success oredrBy" data-dismiss="modal"  onclick="saveShipViaPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
						</div>
						</div>
					</div>

					</div>
				</div>
				<!--======================model job No ============================-->
				<div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="jobNoModal" role="dialog">
					<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content center">
						<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Job Number</h4>
						</div>
						<div class="modal-body">
						<!--                                <div class="form-group">
						<label for="txtjobNo" class="col-sm-3 control-label">Enter Name&nbsp;</label>
						<div class="col-sm-8">
						<input type="text" class="form-control" name="txtjobNo" id="txtjobNo" >
						<label for="lblobNo" id="lblobNo" class="col-sm- control-label">&nbsp;</label>
						</div>
					</div>-->
					<div class="form-group">
						<label for="jobNum" class="col-sm-3 control-label">Job No&nbsp;</label>
						<div class="col-sm-8">
						<input type="text" class="form-control" name="jobNum" id="jobNum" placeholder=" job No">
						<?php echo form_error('name'); ?>
						</div>
					</div>
					<div class="form-group">
						<label for="details" class="col-sm-3 control-label">Details&nbsp;</label>
						<div class="col-sm-8">
						<input type="text" class="form-control" name="details" id="details" placeholder=" details">
						<?php echo form_error('name'); ?>
						</div>
					</div>
					<div class="form-group">
						<label for="modVenName" class="col-sm-3 control-label">Customer&nbsp;</label>
						<div class="col-sm-8">
						<select name="modVenName"  id="modVenName" class="form-control  "onclick="addNewvender()"  >
							<option></option>
							<?php
							foreach ($venderList as $venders) {
							?>
							<option  value="<?php echo $venders->cusName; ?>"><?php echo $venders->cusName; ?></option>
							<?php
							}
							?>
						</select>

						</div>
					</div>
					<div class="form-group">
						<label for="modsite" class="col-sm-3 control-label">Site&nbsp;</label>
						<div class="col-sm-8">
						<select name="modsite"  id="modsite" class="form-control" >
							<option></option>
							<?php foreach ($siteList as $sites) { ?>
							<option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
							<?php
							}
							?>
						</select>

						</div>
					</div>

					<div class="form-group">
						<label for="start_dt" class="col-sm-3 control-label">Start Date &nbsp;</label>

						<div class="col-sm-8 ">
						<div class=" input-group">
							<input type="text" class="form-control  date-picker required" data-date-format="yyyy-mm-dd" value="<?php echo $to1; ?>"  name="start_dt" id="start_dt" placeholder="">
							<div class="input-group-addon">
							<i class="fa fa-calendar"></i>
							</div>
						</div>
						</div>
					</div>
					<div class="form-group">
						<label for="end_dt" class="col-sm-3 control-label">End Date&nbsp;</label>
						<div class="col-sm-8 ">
						<div class=" input-group">
							<input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd"  name="end_dt" id="end_dt" placeholder="">
							<div class="input-group-addon">
							<i class="fa fa-calendar"></i>
							</div>
						</div>
						</div>
						<!--<label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- control-label">zc&nbsp;</label>-->
					</div>
					<div class="form-group">
						<label for="k" id="lblShipViaDetails" class="col-sm-3 control-label">&nbsp;</label>
						<div class="col-sm-8 ">
						<label for="lbljobNoDetails" id="lbljobNoDetails" class="col-sm- control-label">&nbsp;</label>
						</div>
					</div>
					</div>
					<div class="modal-footer">
					<div class="col-sm-11">
						<button type="button"  id="btnSaveShipVia" class="btn btn-info oredrBy"  onclick="savejobNoPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
						<button type="button"  id="btnSaveShipVia" class="btn btn-success " data-dismiss="modal"  onclick="savejobNoPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
					</div>
					</div>
				</div>

				</div>
			</div>
      <!--======================model Terms============================-->
      <div class="modal fade termsModal " tabindex="-1"  style="z-index: 100000"  data-backdrop="static" data-keyboard="false" id="termsModal" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content center ">

            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Terms</h4>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="txtterms" class="col-sm-3 control-label">Terms&nbsp;</label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" name="txtterms" id="txtterms" >
                  <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                </div>

              </div>
              <div class="form-group">
                <label for="txtterms" class="col-sm-3 control-label">Net Due In&nbsp;</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control" name="txtterms" id="txtterms" >
                  <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                </div>
                <label  class="col-sm-3">days</label>

              </div>
              <div class="form-group">
                <label for="txtterms" class="col-sm-3 control-label">Discount Percentage is&nbsp;</label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" name="txtterms" id="txtterms" >
                  <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                </div>

              </div>
              <div class="form-group">
                <label for="txtterms" class="col-sm-3 control-label">Discount if paid within&nbsp;</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control col-sm-8" name="txtterms" id="txtterms" >
                  <label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>
                </div>
                <label  class="col-sm-3">days</label>

              </div>
            </div>

            <div class="flex-columns" >
              <div class=" modal-footer">
                <!--<div class="navbar-header">-->
                <div class="col-sm-11">
                  <button type="button"  id="btnSaveterms" name="btnSaveterms" class="btn btn-info oredrBy "  onclick="saveTermsPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                  <button type="button"  id="btnSaveterms" class="btn btn-success " data-dismiss="modal"  onclick="saveTermsPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                  <!--                                </div>-->
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <!--======================model NBT tax Code Popup============================-->
      <div class="modal fade taxCodeModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="taxCodeModal" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content center ">

            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Tax Code</h4>
            </div>
            <div class="modal-body">

              <div class="form-group">
                <label for="modtxCode" class="col-sm-3 control-label">Select Tax Code&nbsp;</label>
                <div class="col-sm-8">
                  <select name="modtxCode"  id="modtxCode" class="form-control" >
                    <option></option>
                    <option value="NBT">NBT</option>
                    <option value="VAT">VAT</option>

                  </select>

                </div>
              </div>
              <div class="form-group">
                <label for="txtrate" class="col-sm-3 control-label">Rate %&nbsp;</label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" name="txtrate" id="txtrate"  style="text-align: right">
                  <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                </div>

              </div>
              <div class="form-group">
                <label for="taxDesc" class="col-sm-3 control-label">
                  Description
                </label>
                <div class="col-sm-8">
                  <textarea id="taxDesc" name="taxDesc" class="form-control" placeholder="description"  ></textarea>

                </div>
              </div>
              <div class="form-group">
                <label for="k" id="g" class="col-sm-3 control-label">&nbsp;</label>
                <div class="col-sm-8 ">
                  <label for="lblTaxCodeDetails" id="lblTaxCodeDetails" class="col-sm- control-label">&nbsp;</label>
                </div>
              </div>

            </div>

            <div class="flex-columns" >
              <div class=" modal-footer">
                <!--<div class="navbar-header">-->
                <div class="col-sm-11">
                  <button type="button"  id="btnSavetaxCode" name="btnSavetaxCode" class="btn btn-info oredrBy "  onclick="savetaxCodePopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                  <button type="button"  id="btnSavetaxCode" class="btn btn-success " data-dismiss="modal"  onclick="savetaxCodePopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                  <!--                                </div>-->
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <!--======================model Site============================-->
      <div class="modal fade sitesModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="sitesModal" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content center ">

            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Site List</h4>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="modSite" class="col-sm-3 control-label">Site Name &nbsp;</label>
                <div class="col-sm-8">
                  <input type="text" onkeydown="return blockSpecialCharactors(event);"  class="form-control" name="sitename" id="sitename" placeholder="">
                  <span id="errorMsg4"></span>
                </div>
              </div>

              <div class="form-group">
                <label for="telophone" class="col-sm-3 control-label">Telephone &nbsp;

                </label>
                <div class="col-sm-8">
                  <input type="text"  class="form-control" name="telophone" id="telophone" placeholder="" >
                  <!--<input class="form-control" type="text" data-mask="" data-inputmask=""mask>-->
                  <!--<input class="form-control" type="text" data-mask="" data-inputmask=""mask:>-->

                </div>
              </div>
              <div class="form-group">
                <label for="siteadd" class="col-sm-3 control-label">
                  Address
                </label>
                <div class="col-sm-8">
                  <textarea id="siteadd" name="siteadd" class="form-control" placeholder="address"  ></textarea>

                </div>
              </div>
              <div class="form-group">
                <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                <div class="col-sm-8 ">
                  <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- control-label">&nbsp;</label>
                </div>
              </div>

            </div>

            <div class="flex-columns" >
              <div class=" modal-footer">
                <!--<div class="navbar-header">-->
                <div class="col-sm-11">
                  <button type="button"  id="btnSavesite" name="btnSavesite" class="btn btn-info oredrBy "  onclick="saveSitePopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                  <button type="button"  id="btnSavesite" class="btn btn-success " data-dismiss="modal"  onclick="saveSitePopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                  <!--                                </div>-->
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <!--======================model Class============================-->
      <div class="modal fade ClassModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="ClassModal" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content center ">

            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Class List</h4>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="class_name" class="col-sm-3 control-label">Class Name &nbsp;<span style="color: red">*</span></label>
                <div class="col-sm-8">
                  <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="class_name" id="class_name" placeholder=" class name">
                  <span id="errorMsg"></span>
                </div>
              </div>

              <div class="form-group">
                <label for="desc" class="col-sm-3 control-label">
                  Description &nbsp;
                </label>
                <div class="col-sm-8">
                  <textarea id="desc" name="desc" class="form-control" placeholder="description"  ></textarea>

                </div>
              </div>
              <div class="form-group">
                <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                <div class="col-sm-8 ">
                  <label for="lblClassDetails" id="lblClassDetails" class="col-sm- control-label">&nbsp;</label>
                </div>


              </div>

              <div class="flex-columns" >
                <div class=" modal-footer">
                  <!--<div class="navbar-header">-->
                  <div class="col-sm-11">
                    <button type="button"  id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy "  onclick="saveClassPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                    <button type="button"  id="btnSaveClass" class="btn btn-success " data-dismiss="modal"  onclick="saveClassPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                    <!--                                </div>-->
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
      <!--======================model Vender List============================-->


      <!--</div>-->
      <!--==================================================================================Models====================================-->
      <input type="text" value="3"  class="form-control hide"  name="rowCount" id="rowCount" >
      <!--</div>-->
    </form>
    <!--</div>-->


    <script>
    window.onload = function () {
      //                    setItemComboWithSpace();
      $('#rowCount').hide();
      //                    dasableciescape();
      footerTxtZero();
    }
    //                function getRate() {
    //                    var currncy = document.getElementById("currency").value;
    //                    $.ajax({
    //                        url: "<?php // echo base_url("Invoice_control/getRate");                 ?>",
    //                        type: 'POST',
    //                        data: {
    //                            "currncy": currncy,
    //                        },
    //                        success: function (data) {
    //                            var json_value = JSON.parse(data);
    //                            document.getElementById('rate').value = json_value[0]['rate'];
    //
    //                        }
    //                    });
    //                }


    function saveTermsPopup() {
      var terms = document.getElementById("txtterms").value;
      //                    document.getElementById('termsDetails').innerHTML = '';
      if (terms != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveTermsPopup"); ?>",
          type: 'POST',
          data: {
            "terms": terms,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {
              document.getElementById('termsDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('termsDetails').style.color = "Lime";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              var mySelect = document.getElementById('terms'),
              newOption = document.createElement('option');

              if (typeof newOption.innerText === 'undefined')
              {
                newOption.textContent = terms;
              }
              else
              {
                newOption.innerText = terms;
              }
              mySelect.appendChild(newOption);
              document.getElementById("txtterms").value = '';
              document.getElementById("terms").value = terms;

              //                                    var a = document.getElementById("lblErr");
              //                                    a.innerHTML = "This Account Name Allready Exist";
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('termsDetails').innerHTML = 'First Enter Name.';
        document.getElementById('termsDetails').style.color = "Red";
      }
    }
    function savejobNoPopup() {
      var jobno = document.getElementById("jobNum").value;
      var details = document.getElementById("details").value;
      var customer = document.getElementById("modVenName").value;
      var site = document.getElementById("modsite").value;
      var startDT = document.getElementById("start_dt").value;
      var endDT = document.getElementById("end_dt").value;
      //                    document.getElementById('termsDetails').innerHTML = '';
      if (jobno != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveJobNoPopup"); ?>",
          type: 'POST',
          data: {
            "jobno": jobno,
            "details": details,
            "customer": customer,
            "site": site,
            "startDT": startDT,
            "endDT": endDT,
          },
          success: function (data) {
            if (data == 'exist') {
              document.getElementById('lbljobNoDetails').innerHTML = 'Job Number Already Exist.';
              document.getElementById('lbljobNoDetails').style.color = "Red";

            } else {
              if (data == 'TRUE') {
                document.getElementById('lbljobNoDetails').innerHTML = 'Data has been submitted!';
                document.getElementById('lbljobNoDetails').style.color = "Green";
                //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                var mySelect = document.getElementById('jobNo'),
                newOption = document.createElement('option');

                if (typeof newOption.innerText === 'undefined')
                {
                  newOption.textContent = jobno;
                }
                else
                {
                  newOption.innerText = jobno;
                }
                mySelect.appendChild(newOption);
                document.getElementById("jobNum").value = '';
                document.getElementById("details").value = '';
                document.getElementById("modVenName").value = '';
                document.getElementById("start_dt").value = '';
                document.getElementById("end_dt").value = '';
                document.getElementById("modsite").value = '';
                document.getElementById("jobNo").value = jobno;
              } else {

              }

            }


            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lbljobNoDetails').innerHTML = 'First Enter Job Number.';
        document.getElementById('lbljobNoDetails').style.color = "Red";
      }
    }
    function saveOrderByPopup() {
      var orderBy = document.getElementById("txtoderByName").value;// this is order by textbox value.
      //                    document.getElementById('termsDetails').innerHTML = '';
      if (orderBy != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveOrderByPopup"); ?>",
          type: 'POST',
          data: {
            "orderBy": orderBy,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {
              document.getElementById('lblorderDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('lblorderDetails').style.color = "Lime";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              var mySelect = document.getElementById('orderBy'),
              newOption = document.createElement('option');

              if (typeof newOption.innerText === 'undefined')
              {
                newOption.textContent = orderBy;
              }
              else
              {
                newOption.innerText = orderBy;
              }
              mySelect.appendChild(newOption);
              document.getElementById("txtoderByName").value = '';
              document.getElementById("orderBy").value = orderBy;

              //                                    var a = document.getElementById("lblErr");
              //                                    a.innerHTML = "This Account Name Allready Exist";
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lblorderDetails').innerHTML = 'First Enter Name.';
        document.getElementById('lblorderDetails').style.color = "Red";
      }
    }
    function saveShipViaPopup() {
      var shipVia = document.getElementById("txtShipVia").value;// this is order by textbox value.
      //                    document.getElementById('termsDetails').innerHTML = '';
      if (shipVia != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveShipViaPopup"); ?>",
          type: 'POST',
          data: {
            "shipVia": shipVia,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {
              document.getElementById('lblShipViaDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('lblShipViaDetails').style.color = "Lime";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              var mySelect = document.getElementById('shipVia'),
              newOption = document.createElement('option');

              if (typeof newOption.innerText === 'undefined')
              {
                newOption.textContent = shipVia;
              }
              else
              {
                newOption.innerText = shipVia;
              }
              mySelect.appendChild(newOption);
              document.getElementById("txtShipVia").value = '';
              document.getElementById("shipVia").value = shipVia;

              //                                    var a = document.getElementById("lblErr");
              //                                    a.innerHTML = "This Account Name Allready Exist";
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lblShipViaDetails').innerHTML = 'First Enter Name.';
        document.getElementById('lblShipViaDetails').style.color = "Red";
      }
    }
    function saveByearPopup() {
      var txByer = document.getElementById("txtByer").value;// this is txtByer textbox value.
      //                    document.getElementById('termsDetails').innerHTML = '';
      if (txByer != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveByearPopup"); ?>",
          type: 'POST',
          data: {
            "txByer": txByer,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {
              document.getElementById('lblByerDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('lblByerDetails').style.color = "Lime";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              var mySelect = document.getElementById('byer'),
              newOption = document.createElement('option');

              if (typeof newOption.innerText === 'undefined')
              {
                newOption.textContent = txByer;
              }
              else
              {
                newOption.innerText = txByer;
              }
              mySelect.appendChild(newOption);
              document.getElementById("txtByer").value = '';
              document.getElementById("byer").value = txByer;

              //                                    var a = document.getElementById("lblErr");
              //                                    a.innerHTML = "This Account Name Allready Exist";
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lblByerDetails').innerHTML = 'First Enter Name.';
        document.getElementById('lblByerDetails').style.color = "Red";
      }
    }
    function savetaxCodePopup() {
      var txCode = document.getElementById("modtxCode").value;
      var txtrate = document.getElementById("txtrate").value;
      var taxDesc = document.getElementById("taxDesc").value;
      if (txtrate != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/savetaxCodePopup"); ?>",
          type: 'POST',
          data: {
            "txCode": txCode,
            "txtrate": txtrate,
            "taxDesc": taxDesc,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {

              document.getElementById('lblTaxCodeDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('lblTaxCodeDetails').style.color = "Lime";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              if (txCode == 'NBT') {
                var mySelect = document.getElementById('nbt'),
                newOption = document.createElement('option');

                if (typeof newOption.innerText === 'undefined')
                {
                  newOption.textContent = txtrate;
                }
                else
                {
                  newOption.innerText = txtrate;
                }
                mySelect.appendChild(newOption);
                document.getElementById("modtxCode").value = '';
                document.getElementById("txtrate").value = '';
                document.getElementById("taxDesc").value = '';
                document.getElementById("nbt").value = txtrate;
                document.getElementById("vat").value = '';
              } else {
                var mySelect = document.getElementById('vat'),
                newOption = document.createElement('option');

                if (typeof newOption.innerText === 'undefined')
                {
                  newOption.textContent = txtrate;
                }
                else
                {
                  newOption.innerText = txtrate;
                }
                mySelect.appendChild(newOption);
                document.getElementById("modtxCode").value = '';
                document.getElementById("txtrate").value = '';
                document.getElementById("taxDesc").value = '';
                document.getElementById("vat").value = txtrate;
                document.getElementById("nbt").value = '';
              }


              //                                    var a = document.getElementById("lblErr");
              //                                    a.innerHTML = "This Account Name Allready Exist";
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lblTaxCodeDetails').innerHTML = 'First Define rate.';
        document.getElementById('lblTaxCodeDetails').style.color = "Red";
      }
    }
    function saveSitePopup() {
      var sitename = document.getElementById("sitename").value;// this is txtSite textbox value.
      var telophone = document.getElementById("telophone").value;//
      var siteadd = document.getElementById("siteadd").value;// .
      if (sitename != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveSitePopup"); ?>",
          type: 'POST',
          data: {
            "sitename": sitename,
            "telophone": telophone,
            "siteadd": siteadd,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {
              document.getElementById('lblsiteDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('lblsiteDetails').style.color = "Green";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              var mySelect = document.getElementById('site'),
              newOption = document.createElement('option');

              if (typeof newOption.innerText === 'undefined')
              {
                newOption.textContent = sitename;
              }
              else
              {
                newOption.innerText = sitename;
              }
              mySelect.appendChild(newOption);
              document.getElementById("sitename").value = '';
              document.getElementById("telophone").value = '';
              document.getElementById("siteadd").value = '';
              document.getElementById("site").value = sitename;

              //                                    var a = document.getElementById("lblErr");
              //                                    a.innerHTML = "This Account Name Allready Exist";
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lblsiteDetails').innerHTML = 'First Enter Name.';
        document.getElementById('lblsiteDetails').style.color = "Red";
      }
    }
    function saveClassPopup() {
      var classname = document.getElementById("class_name").value;
      var desc = document.getElementById("desc").value;//
      if (classname != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveClassPopup"); ?>",
          type: 'POST',
          data: {
            "classname": classname,
            "desc": desc,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {
              document.getElementById('lblClassDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('lblClassDetails').style.color = "Green";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              var mySelect = document.getElementById('class'),
              newOption = document.createElement('option');

              if (typeof newOption.innerText === 'undefined')
              {
                newOption.textContent = classname;
              }
              else
              {
                newOption.innerText = classname;
              }
              mySelect.appendChild(newOption);
              document.getElementById("class_name").value = '';
              document.getElementById("desc").value = '';
              document.getElementById("class").value = classname;
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lblClassDetails').innerHTML = 'First Enter Name.';
        document.getElementById('lblClassDetails').style.color = "Red";
      }
    }
    function saveCheakByPopup() {
      var txtCheckBy = document.getElementById("txtCheckBy").value;// this is txtByer textbox value.
      //                    document.getElementById('termsDetails').innerHTML = '';
      if (txtCheckBy != '') {
        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/saveCheakByPopup"); ?>",
          type: 'POST',
          data: {
            "txtCheckBy": txtCheckBy,
          },
          success: function (data) {
            //                                alert(data);
            if (data == 'TRUE') {
              document.getElementById('lblCheckByDetails').innerHTML = 'Data has been submitted!';
              document.getElementById('lblCheckByDetails').style.color = "Lime";
              //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
              var mySelect = document.getElementById('chackedBy'),
              newOption = document.createElement('option');

              if (typeof newOption.innerText === 'undefined')
              {
                newOption.textContent = txtCheckBy;
              }
              else
              {
                newOption.innerText = txtCheckBy;
              }
              mySelect.appendChild(newOption);
              document.getElementById("txtCheckBy").value = '';
              document.getElementById("chackedBy").value = txtCheckBy;

              //                                    var a = document.getElementById("lblErr");
              //                                    a.innerHTML = "This Account Name Allready Exist";
            } else {

            }
            return;
          }
        });
      } else {
        //                        alert('name Requird...');
        document.getElementById('lblCheckByDetails').innerHTML = 'First Enter Name.';
        document.getElementById('lblCheckByDetails').style.color = "Red";
      }
    }
    //                var status1 ='true';
    function isCustomerExist() {
      var cus = document.getElementById("customer_mod_txt").value;
      $.ajax({
        url: "<?php echo base_url("Invoice_model/cheakCustomerExistPopup"); ?>",
        type: 'POST',
        data: {
          "cus": cus,
        },
        success: function (data) {
          alert(data);
          if (data == 'exist') {

            document.getElementById('lblVenderListDetails').innerHTML = 'Customer name allready Exist';
            document.getElementById('lblVenderListDetails').style.color = "Red";
            return 'false';

          } else {
            return 'true';
          }
          return;
        }
      });
    }
    function dasableciescape() {
      $(".cols").collapsible({
        disabled: true
      });
    }
    function checkEmptyFielss() {
      var status = 'false';
      if(validateDate()){

      }else{
        return false;
      }

      // MHP 2022/05/24
      if (validatepostingDate()) {

      } else {
          return false;
      }

      var tableSize = $('#my_data_table_3invoice tbody tr').length;

      for (var i = 0; i < tableSize; i++) {

        var qty = $('#qty_txt' + i).val();
        var onHand = Math.floor($('#onHand_txt' + i).val());
        if (document.getElementById('venName').value == "") {
          alert('Please Select Customer');
          return false;

        } else {
          if (document.getElementById('cmbAccount').value == "") {
            alert('Please Select Account');
            return false;

          } else {

            if (document.getElementById('itemCode_se' + i).value != "")
            {

              var qtyy    =   $("#qty_txt"+i).val();

              if(qtyy==""){
                alert("Quantity empty for item " +document.getElementById('itemCode_se' + i).value);
                return false;
              }

              var itm_typ = $('#itm_type_txt' + i).val();
              if (itm_typ === 'Inventory Part' || itm_typ === 'Assemble') {

                if (document.getElementById('site_se' + i).value == "") {
                  //                                                alert('Please Select Site');
                  //                                                return false;
                  status = 'true';
                } else {
                  status = 'true';
                }


              } else {

                if (document.getElementById('site_se' + i).value == "") {
                  //                                            alert('Please Select Site');
                  //                                            return false;
                  status = 'true';
                } else {
                  status = 'true';
                }

              }


            } else {
              continue;
            }


          }
        }

      }
      if (status == 'true') {
        //                        alert('insert data');
      } else {
        alert('Add at least one item to save');
        return false;
      }
    }

    function addTerms_mod_frm() {
      var termsText = document.getElementById("terms").value;
      if ($("#terms :selected").text() == 'Add New') {
        document.getElementById('termsDetails_frm').innerHTML = '';
        $('#FrmtermsModal').modal('show');
      } else {
        var date = document.getElementById("date").value;

        $.ajax({
          url: "<?php echo base_url("Purches_requsisition_Control/GetTermsTodue"); ?>",
          type: 'POST',
          data: {
            "termsText": termsText,
          },
          success: function (data) {
            //                                alert(data);
            var json_value = JSON.parse(data);
            var Du_date = json_value[0]['S_NetDue'];
            var dys = parseInt(Du_date);// cact number to int
            addDays(date, dys);

          }
        });
      }
    }
    function addDays(date, days) {
      if(isNaN(days)){days=0;}
      //                    alert(date);
      //                    alert(days+'days');

      var result = new Date(date);
      //                    alert(result);
      result.setDate(result.getDate() + days);
      //                    alert(result);


      var month = result.getMonth();
      month = month + 1;
      var day = result.getDate();
      var year = result.getFullYear();
      //                    alert( year+'-'+month+'-'+day );

      //                    var dueDate = year+'-'+month+'-'+day;
      document.getElementById('duedate').value = '';
      document.getElementById('duedate').value = year + '-' + month + '-' + day;
    }
    function addNewOredrBy() {
      if ($("#orderBy :selected").text() == 'Add New') {
        document.getElementById('lblorderDetails').innerHTML = '';
        $('#orderByModal').modal('show');
      }
    }
    function addNewCheckBy() {
      if ($("#chackedBy :selected").text() == 'Add New') {
        document.getElementById('lblCheckByDetails').innerHTML = '';
        $('#checkByModal').modal('show');
      }
    }
    function addNewByear() {
      if ($("#byer :selected").text() == 'Add New') {
        document.getElementById('lblByerDetails').innerHTML = '';
        $('#ByerModal').modal('show');
      }
    }
    function addNewSite() {
      if ($("#site :selected").text() == 'Add New') {
        document.getElementById('lblsiteDetails').innerHTML = '';
        $('#sitesModal').modal('show');
      }
      var tableSize = $('#my_data_table_3invoice tbody tr').length;
      var site = $("#site :selected").text();
      //                            alert(tableSize);


      for (var i = 0; i < tableSize; i++) {
        var items = document.getElementById('itemCode_se' + i).value;
        //                        alert(objDDl);

        if (items != "" && document.getElementById('site_se' + i).value=='')
        {
          document.getElementById('site_se' + i).value = site;
        } else {
          continue;
        }

      }
      //----------------------------------------------------------------------------------

    }
    function addShipVia() {
      if ($("#shipVia :selected").text() == 'Add New') {
        document.getElementById('lblShipViaDetails').innerHTML = '';
        $('#shipViaModal').modal('show');
      }
    }
    function addTerms() {
      if ($("#terms :selected").text() == 'Add New') {
        document.getElementById('termsDetails').innerHTML = '';
        $('#termsModal').modal('show');
      }
    }
    function addTerms_mod() {
      if ($("#mod_terms :selected").text() == 'Add New') {
        document.getElementById('termsDetails').innerHTML = '';
        $('#termsModal').modal('show');
      }
    }
    function addJobNo() {
      if ($("#jobNo :selected").text() == 'Add New') {
        document.getElementById('lbljobNoDetails').innerHTML = '';
        $('#jobNoModal').modal('show');
      }
    }
    function addNewNBT() {
      if ($("#nbt :selected").text() == 'Add New') {
        document.getElementById('lblTaxCodeDetails').innerHTML = '';
        $('#taxCodeModal').modal('show');
      }
    }
    function addNewVAT() {
      if ($("#vat :selected").text() == 'Add New') {
        document.getElementById('lblTaxCodeDetails').innerHTML = '';
        $('#taxCodeModal').modal('show');
      }
    }
    function addNewVender() {
      if ($("#venName :selected").text() == 'Add New') {
        document.getElementById('lblVenderListDetails').innerHTML = '';
        $('#venderModal').modal('show');
      }
      getUserOtherDetails();
      //                    getRate();
    }
    function addNewClass() {
      if ($("#class :selected").text() == 'Add New') {
        document.getElementById('lblClassDetails').innerHTML = '';
        $('#ClassModal').modal('show');
      }

      var tableSize = $('#my_data_table_3invoice tbody tr').length;
      var clz = $("#class :selected").text();
      //                            alert(tableSize);


      for (var i = 0; i < tableSize; i++) {
        var items = document.getElementById('itemCode_se' + i).value;
        //                        alert(objDDl);

        if (items != "" && document.getElementById('class_se' + i).value=='')
        {
          document.getElementById('class_se' + i).value = clz;
        } else {
          continue;
        }

      }
    }


    function setItem(no) {
      $.ajax({
        url: '<?php echo base_url("Purches_requsisition_Control/getItemComboWithSpace"); ?>',
        type: 'POST',
        data: {
        },
        success: function (data) {
          var words = 0;
          var json_value = JSON.parse(data);
          var str = "<option value=''></option>";
          for (var i = 0; i < json_value.length; i++) {
            var value = json_value[i].subName2;
            words = value.split(":").length;
            var count = parseFloat(words) - 1;
            switch (count) {
              case 0:
              str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
              break;
              case 1:
              str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;' + json_value[i].subName + "</option> ";
              break;
              case 2:
              str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
              break;
              case 3:
              str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
              break;
              case 4:
              str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
              break;
              case 5:
              str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
              break;
              case 6:
              str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
              break;
              case 7:
              str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
              break;
            }
          }
          $("#itemCode_se" + no).html(str);
          $('.selectize').select2();
          //                                    $(".items" + no).html(str);
        }
      });
    }
    function getUserOtherDetails() {
      if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
        var user = document.getElementById('venName').value;
        //                    var currncy= document.getElementById('currency').value;
        //                    $currncy = $this->input->post('currncy');
        //                    alert(user);
        $.ajax({
          url: '<?php echo base_url("Invoice_control/getUserOtherDetails"); ?>',
          type: 'POST',
          data: {
            "user": user,
            //                            "currncy":currncy,
          },
          success: function (data) {
            var json_value = JSON.parse(data);
            //                            alert(json_value[2][0]);
            document.getElementById('address').value = json_value[0][0]['address'];
            document.getElementById('currency').value = json_value[1][0]['carancy'];
            document.getElementById('deliverDestination').value = json_value[0][0]['shippedFrom'];

            //                            var rate=;
            document.getElementById('rate').value = json_value[1][0]['rate'];
            document.getElementById('byer').value = json_value[1][0]['rep'];
            $("#attent").val(json_value[0][0]['contact']);
            refreshAllSelect();
          }
        });
        //                    getRate();
      }
    }
    function getDataTblOtherDetails(no) {
      var tableSize = $('#my_data_table_3invoice tbody tr').length;
      if(no==tableSize-1){
        addNewLine();
      }
      var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
      //                    getOnHandValue(cmbSelectVal, no);
      $.ajax({
        url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
        type: 'POST',
        data: {
          "cmbSelectVal": cmbSelectVal,
        },
        success: function (data) {
          var json_value = JSON.parse(data);
          document.getElementById('rate_txt' + no).value = json_value[0]['tax_rate'];
          document.getElementById('class_se' + no).value = json_value[0]['class'];
          document.getElementById('site_se' + no).value = json_value[0]['site'];
          document.getElementById('qty_txt' + no).value = 1;
          document.getElementById('amount_txt' + no).value = json_value[0]['tax_rate'];

          //                            document.getElementById('onHand_txt' + no).value = parseFloat(json_value[0]['onHand']).toFixed(2);
          //                            document.getElementById('onHand_txt' + no).value = json_value[0]['onHand'];
          document.getElementById('desc_td' + no).value = json_value[0]['salesDescription'];
          document.getElementById('discount_td' + no).value = json_value[0]['discount'];
          document.getElementById('itm_type_txt' + no).value = json_value[0]['itemType'];
          getOnHand(no);
          tblFooterDetails();
          calcAmount(no);
          addNewClass();
          addNewSite();
          refreshAllSelect();
        }
      });
      return;
    }


    function updateAllonHand2() {

      var tableSize = $('#my_data_table_3invoice tbody tr').length;
      //                    alert(tableSize);
      for ($i = 0; $i < tableSize; $i++) {


        getOnHand2($i);
      }

    }

    function getOnHand2(no) {


      var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
      var site = document.getElementById('site').value;
      $.ajax({
        url: '<?php echo base_url("Get_item_data/getOnHandSite"); ?>?id=' + cmbSelectVal + '&site=' + site,
        type: 'GET',
        success: function (data) {
          var onhand_now  =   parseFloat(document.getElementById('qty_txt' + no).value);

          document.getElementById('onHand_txt' + no).value = data;
          if (document.getElementById('itm_type_txt' + no).value == "Service" || document.getElementById('itm_type_txt' + no).value == "Non-Inventory Part") {
            document.getElementById('qty_txt' + no).max = false;
          } else {

            document.getElementById('qty_txt' + no).max = false;
            // if(onhand_now>data){
            //   document.getElementById('qty_txt' + no).max = data;
            // }else{
            //   document.getElementById('qty_txt' + no).max = onhand_now;
            // }

          }


        }
      });
    }

    function updateAllonHand() {

      var tableSize = $('#my_data_table_3invoice tbody tr').length;
      //                    alert(tableSize);
      for ($i = 0; $i < tableSize; $i++) {


        getOnHand($i);
      }

    }

    function getOnHand(no) {


      var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
      var site = document.getElementById('site').value;
      $.ajax({
        url: '<?php echo base_url("Get_item_data/getOnHandSite"); ?>?id=' + cmbSelectVal + '&site=' + site,
        type: 'GET',
        success: function (data) {
          document.getElementById('onHand_txt' + no).value = parseFloat(data).toFixed(2);
          document.getElementById('qty_txt' + no).max = false;
          // if (document.getElementById('itm_type_txt' + no).value == "Service" || document.getElementById('itm_type_txt' + no).value == "Non-Inventory Part") {
          //   document.getElementById('qty_txt' + no).max = false;
          // } else {
          //   document.getElementById('qty_txt' + no).max = data;
          // }


        }
      });
    }
    function  getOnHandValue(cmbSelectVal, no) {
      $.ajax({
        url: '<?php echo base_url("Invoice_control/getOnHand"); ?>',
        type: 'POST',
        data: {
          "cmbSelectVal": cmbSelectVal,
        },
        success: function (data) {
          //                            alert(data);
          var json_value = JSON.parse(data);
          document.getElementById('onHand_txt' + no).value = parseFloat(json_value[0]['on_hand']).toFixed(2);
        }
      });

    }
    var qty;
    function calcAmount(no) {
      var qty = $('#qty_txt' + no).val();
      var rate = $('#rate_txt' + no).val();
      var onHand = Math.floor($('#onHand_txt' + no).val());//Math.floor remove the TWO Decimal point.
      //                    alert(onHand);
      var itm_typ = $('#itm_type_txt' + no).val();

      qty=parseFloat(qty.replace(/[^0-9-.]/g, ''));

      rate=parseFloat(rate.replace(/[^0-9-.]/g, ''));

      if (itm_typ === 'Inventory Part' || itm_typ === 'Assemble') {

        var res = qty * rate;
        res = parseFloat(res).toFixed(2);
        $('#amount_txt' + no).val(res);
        tblFooterDetails();
        calcTotol(no);
        footerTotAmount();
        footerDiscount();


      } else {
        var res = qty * rate;
        res = parseFloat(res).toFixed(2);
        $('#amount_txt' + no).val(res);
        tblFooterDetails();
        calcTotol(no);
        footerTotAmount();
        footerDiscount();
      }
    }
    //                function calcAmount(no) {
    //                    var qty = $('#qty_txt' + no).val();
    //                    var onHand = $('#onHand_txt' + no).val();
    //                    if (qty <= onHand) {
    //
    //                    } else {
    //                        alert('You don\'t have sufficient QTY on hand to sell item(s)')
    //                    }
    ////                    res = parseFloat(res).toFixed(2);
    ////                    $('#amount_txt' + no).val(res);
    ////                    tblFooterDetails();
    ////                    calcTotol(no);
    ////                    footerTotAmount();
    ////                    footerDiscount();
    //                }
    var qty;
    var amo;
    var totqty;
    var rate;
    function calcRate(no) {
      amo = $('#amount_txt' + no).val();
      qty = $('#qty_txt' + no).val();
      rate = amo / qty;
      var ratedesiml = parseFloat(rate).toFixed(2);
      //                  va
      $('#rate_txt' + no).val(ratedesiml);

      tblFooterDetails();
      calcTotol(no);
      footerTotAmount();
      footerDiscount();
    }
    function footerDiscount() {
      var discount = 0;
      var tableSize = $('#my_data_table_3invoice tbody tr').length;
      //                    alert(tableSize);
      for ($i = 0; $i < tableSize; $i++) {
        var totDidc = document.getElementById('discount_td' + $i).value;
        if (totDidc != '') {
          discount += parseFloat(totDidc.replace(/[^0-9-.]/g, ''));
        } else {
          continue;
        }
      }
      $('#discount').val(discount.toLocaleString('en-US', {minimumFractionDigits: 2}));
    }

    function calculateDiscount(no) {
      var amount = $('#amount_txt' + no).val();
      var disRate = $('#discountRate_txt' + no).val();
      var prsentage = disRate / 100;
      var res = amount * prsentage;
      document.getElementById('discount_td' + no).value = res;
      calcTotol(no);
      footerTotAmount();
      footerDiscount();
    }
    function calcTotol(no) {
      var amount = $('#amount_txt' + no).val();
      var discount = document.getElementById('discount_td' + no).value;
      var res = amount - discount;
      document.getElementById('totAmout_td' + no).value = res.toLocaleString('en-US', {minimumFractionDigits: 2});
    }
    function footerTotAmount() {
      var total = 0;
      var tableSize = $('#my_data_table_3invoice tbody tr').length;
      //                    alert(tableSize);
      for ($i = 0; $i < tableSize; $i++) {
        var totAmout = document.getElementById('totAmout_td' + $i).value;

		console.log(totAmout);

        if (totAmout != '') {
          total += parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
		  
        } else {
          continue;
        }
      }
      $('#totAmount').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
      $('#subTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
      $('#txtTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
      $('#txtVat').val('0.00');
      $('#txtNbt').val('0.00');
      calculateNbt();
      calculateVat();
    }

    //                var totAmo=$('#totAmount').text();
    function calculateNbt() {
      var totAmo = document.getElementById('totAmount').value;
      //                    alert(totAmo);
      var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));
      var nbtPrsent = $('#nbt').val();
      var prsrntage = nbtPrsent / 100;
      var nbt = tot * prsrntage;
      nbt     =   RoundNum(nbt,2);
      $('#txtNbt').val(nbt.toFixed(2));
      $('#nbtTotal').val(nbt.toFixed(2));
      var subTot = nbt + tot;
      $('#subTot').val(subTot.toFixed(2));
      calculateVat();
      addNewNBT();
    }
    function calculateVat() {
      var subtot = document.getElementById('subTot').value;
      var tot = parseFloat(subtot.replace(/[^0-9-.]/g, ''));
      //                    alert(tot);
      var vatPrsent = $('#vat').val();
      var prsrntage = vatPrsent / 100;
      var vat = tot * prsrntage;
      vat     =   RoundNum(vat,2);
      $('#txtVat').val(vat.toFixed(2));
      $('#vatAmount').val(vat.toFixed(2));
      var vatTot = vat + tot;
      $('#txtTot').val(vatTot.toFixed(2));
      addNewVAT();
    }




    var item_row = 2;
    $('#addLines').click(function () {
      addNewLine();
    });
    
    function addNewLine() {

      item_row++;

      $('#tblRowCounting1').html(item_row);
      $('#tblRowCounting2').html(item_row);

      var table = document.getElementById("my_data_table_3invoice");
      var row = table.insertRow(item_row);
      // $("#my_data_table_3invoice tbody").append(row);
      //                    row.setAttribute("class", "gradeX", 0);
      var cell1 = row.insertCell(0);
      var cell2 = row.insertCell(1);
      cell2.id = 'desc_t' + (item_row - 1);
      var cell3 = row.insertCell(2);
      var cell4 = row.insertCell(3);
      var cell5 = row.insertCell(4);
      var cell6 = row.insertCell(5);
      var cell7 = row.insertCell(6);
      var cell8 = row.insertCell(7);
      cell8.id = 'discount_t' + (item_row - 1);
      var cell9 = row.insertCell(8);
      cell9.id = 'totAmout_t' + (item_row - 1);
      var cell10 = row.insertCell(9);
      var cell11 = row.insertCell(10);
      var cell12 = row.insertCell(11);
      var cell13 = row.insertCell(12);
      var cell14 = row.insertCell(13);
      cell14.id = 'itm_type_td' + (item_row - 1);

      <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
      cell7.hidden=true;
      <?php }?>
      <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>
      cell8.hidden=true;
      <?php }?>
      <?php if($cusHList[0]->class=="1"){ ?><?php }else{?>
      cell10.hidden=true;
      <?php }?>
      <?php if($cusHList[0]->site=="1"){ ?><?php }else{?>
      cell11.hidden=true;
      <?php }?>
      <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?>
      cell12.hidden=true;
      <?php }?>

      cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items selectize' id='itemCode_se" + (item_row - 1) + "'   style='width: 100%' onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><option value=''>Advance Search</option><?php
      $item = $itemCmbData['rowCount'];
      for ($j = 0; $j < $item; $j++) {
        ?><option value='<?php  echo $itemCmbData[$j]['value'];?>'><?php  echo $itemCmbData[$j]['text'];?></option><?PHP  } ?> </select>";
        cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control form-control-custom' rows='1' placeholder='' style='font-size: 9;width: 100%'  ></textarea>";
        cell4.innerHTML = "<input type='number' min='0'  step='0.01' class='form-control form-control-custom' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width: 100%;text-align: center;' onchange='calcAmount(" + (item_row - 1) + ")' >";
        cell3.innerHTML = "<input type='text' class='form-control form-control-custom' name='onHand_txt" + (item_row - 1) + "' id='onHand_txt" + (item_row - 1) + "' style='width: 100%;text-align: right;' >";
        cell5.innerHTML = "<input type='number' min='0' step='0.01' class='form-control form-control-custom' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width: 100%;text-align: right;'  onblur='setThousondSelaratorsForGridFeild(\"rate_txt" + (item_row - 1) + "\")' onchange='calcAmount(" + (item_row - 1) + ")'>";
        cell6.innerHTML = "<input type='text' class='form-control form-control-custom' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 100%;text-align: right;' onchange='calcRate(" + (item_row - 1) + ")'>";
        cell7.innerHTML = "<input type='number' min='0' step='0.01'  class='form-control form-control-custom' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width: 100%;text-align: right;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
        cell8.innerHTML = "<input type='text' class='form-control form-control-custom' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width: 100%;text-align: right;' > ";
        cell9.innerHTML = "<input type='text' class='form-control form-control-custom' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width: 100%;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' >";
        cell10.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control form-control-custom ab' id='class_se" + (item_row - 1) + "'  style='width: 100%;height:26px;' ><option> </option> <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
        cell11.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control form-control-custom ab' id='site_se" + (item_row - 1) + "'  style='width: 100%;height:26px;' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
        cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control form-control-custom ab' id='unit_se" + (item_row - 1) + "'  style='width: 100%;height:26px;' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
        cell13.innerHTML = "<td class='text-blue text-center'> <button type='button'onclick='deleteTableRow(" + (item_row - 1) + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
        cell14.innerHTML = "<input type='text' class='form-control form-control-custom' name='itm_type_txt" + (item_row - 1) + "' id='itm_type_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' >";

        cell14.hidden = true;
        cell5.hidden = true;
        cell6.hidden = true;
        cell9.hidden = true;

        $('#rowCount').val(item_row);
        //                    setItem(item_row);
        $('.selectize').select2();
        refreshAllSelect();
    };

    $('.selectize').select2();
    function refreshPage() {
      window.parent.location = window.parent.location.href;
    }
                function deleteTableRow(num) {
                  //                            alert(num);
                  //                    if (num < 3) {
                  document.getElementById('itemCode_se' + num).value = '';
                  document.getElementById('desc_td' + num).value = '';
                  document.getElementById('qty_txt' + num).value = '';
                  document.getElementById('rate_txt' + num).value = '';
                  document.getElementById('amount_txt' + num).value = '';
                  document.getElementById('discountRate_txt' + num).value = '';
                  document.getElementById('discount_td' + num).value = '';
                  document.getElementById('totAmout_td' + num).value = '';
                  document.getElementById('class_se' + num).value = '';
                  document.getElementById('site_se' + num).value = '';
                  document.getElementById('unit_se' + num).value = '';
                  $('.selectize').select2();
                  refreshAllSelect();
                  tblFooterDetails();

                  //                    } else {
                  //                        document.getElementById("my_data_table_3invoice").deleteRow(+num);
                  //                        item_row--;
                  //                        $('#rowCount').val(item_row);
                  //                    }
                }
                function tblFooterDetails() {
                  var qty = 0;
                  var amount = 0;
                  var v2 = 0;
                  var tableSize = $('#my_data_table_3invoice tbody tr').length;
                  for ($i = 0; $i < tableSize; $i++) {
                    if ($('#itemCode_se' + $i).val() != '') {
                      var val1 = $('#qty_txt' + $i).val();
                      var amount1 = $('#amount_txt' + $i).val();
                      if(amount1!=""){


                        amount += parseFloat(amount1.replace(/[^0-9-.]/g, ''));
                      }
                      if(val1!=""){


                        qty += parseFloat(val1.replace(/[^0-9-.]/g, ''));
                      }
                    } else {
                      continue;
                    }
                  }
                  $('#qty').val(qty);
                  $('#amount').val(amount);
                }
                function footerTxtZero() {
                  $('#txtVat').val('0.00');
                  $('#txtNbt').val('0.00');
                  $('#subTot').val('0.00');
                  $('#txtTot').val('0.00');
                  $('#totAmount').val('0.00');
                }
                function totalNBT() {

                  var nbtTot = document.getElementById('txtNbt').value;
                  alert(nbtTot);
                  $('#nbtTotal').val(nbtTot);
                }
                </script>


                <!--*************************end of creating your amazing application!********************-->
              
              <div class="apnel-footer">
                <!--Footer-->
              </div><!-- /.box-footer-->

          </section><!-- /.content -->
        </div>
        <!--/.content-wrapper-->
        <div class="modal fade" id="cashinvoiceModal" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Select Cash Invoice</h4>
              </div>
              <div class="modal-body" id="cashinvoiceModallist">invoicelist


              </div>
              <div class="modal-footer hidden" style="padding:0;">
                <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
              </div>
            </div>
          </div>
        </div>
        <div class="modal fade" id="invoiceModal" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Load Invoice</h4>
              </div>
              <div class="modal-body" id="invoicelist">


              </div>
              <div class="modal-footer hidden" style="padding-top:0;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>

        <script>
        function selectLoad(val){
          if(val == 'invoice'){
            loadInvoiceList();
          }
          else if(val == 'cash'){
            loadCashInvoiceList();
          }
        }
        function loadCashInvoiceList(){
          //        alert('cash');
          document.getElementById("cashinvoiceModallist").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
          $("#cashinvoiceModal").modal("show");
          $.ajax({
            url: "<?php echo base_url("customer_controll/Cash_invoice_controll/getcashinvoiceList_Multi22"); ?>",
            //                            url: "<?php // echo base_url("customer_controll/Job_order_controll/getJobOrderList_Multi");   ?>",
            type: 'POST',
            data: {
              "cusName": document.getElementById("venName").value,
            },
            success: function (data) {

              document.getElementById("cashinvoiceModallist").innerHTML = data;
              $("#my_data_table_load_cashsale").dataTable();
            }
          });
        }

        function loadJobOrder_Data() {
          var arrSerialNo = new Array();
          var tableSize = document.getElementById('listTblLength').value;

          for (var i = 0; i < tableSize; i++) {
            if (document.getElementById('chk' + i).checked === true) {
              arrSerialNo[i] = document.getElementById('serialno' + i).value;
              //                            alert(arrSerialNo[i]);
            } else {
              continue;
            }
          }
          if(arrSerialNo==''){
            $("#invoiceModal").modal("show");
            document.getElementById("invoicelist").innerHTML="<h3>Please select atleast one cash sale to load</h3>";
            return;
          }

          //console.log(arrSerialNo);
          document.getElementById("invoice").innerHTML = '<center><img src="<?php echo base_url(); ?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
          $.ajax({
            url: "<?php echo base_url("customer_controll/Cash_invoice_controll/getcashinvoice_Rows"); ?>",
            type: 'POST',
            data: {
              //                "user": document.getElementById("venName").value,
              "arrSerialNo": arrSerialNo,
            },
            success: function (data) {

              //document.getElementById("cashinvLoadArea").innerHTML = data;
              document.getElementById("invoice").innerHTML = data;
              //                            updateAllonHand2();
              $(".dissableTemp").prop("disabled", true);
              $(".date-picker").datepicker( );
              $(".selectize").select2();
              refreshAllSelect();
            }
          });

        }


        function loadInvoiceList(){
          //        alert(document.getElementById("venName").value);
          $("#invoiceModal").modal("show");
          if(document.getElementById("venName").value==""){
            document.getElementById("invoicelist").innerHTML="<h3>Please select a customer name to load Invoice</h3>";
          }else{
            document.getElementById("invoicelist").innerHTML='<center><img src="<?php echo base_url();?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
            $.ajax({
              url: "<?php echo base_url("Invoice_control/LoadInvoiceList"); ?>",
              type: 'POST',
              data: {
                "user": document.getElementById("venName").value,
              },
              success: function (data) {
                //
                document.getElementById("invoicelist").innerHTML=data;
                $('#my_data_table').DataTable();

              }
            });

          }
        }


        function loadJobOrderData(id){

          document.getElementById("invoice").innerHTML='<center><img src="<?php echo base_url();?>assets/img/sl_energy/LoaderIcon.gif" alt="" /></center>';
          $.ajax({
            url: "<?php echo base_url("Invoice_control/getJobOrderRows"); ?>",
            type: 'POST',
            data: {
              "id": id,
            },
            success: function (data) {
              //
              document.getElementById("invoice").innerHTML=data;
              $( ".date-picker" ).datepicker( );
              calculateNbt();
              var tableSize = $('#my_data_table_3invoice tbody tr').length;

              $('#rowCount').val(tableSize);
              refreshAllSelect();
            }
          });

        }
        </script>


        <script>
        var lockdate="";
        var locked="";
        var postingdate = ""; // MHP 2022/05/24

        <?php if(isset($this->lockeddate[0])){
          echo "lockdate='".$this->lockeddate[0]->lockdate."';";
          echo "locked='".$this->lockeddate[0]->status."';";
        }
        ?>

        // MHP 2022/05/24
        <?php if(isset($this->lastpostingDate[0])){
            echo "postingdate='" . $this->lastpostingDate[0]->date . "';";
        }?>

        function setItems(){

          var tableSize = $('#my_data_table_3invoice tbody tr').length;
          for(var i=0; i<=tableSize; i++){

            setItem(i);
          }
        }
        //    window.onload = setItems();
        function validateDate(){
          var date=document.getElementById("date").value;
          if(date<lockdate && locked==1){
            $("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML     ="Period Locked. Changes prior to and including "+lockdate+" are not permitted";

            return false;
          }else{
            return true;
          }

        }
        $(function() {
          var isOnDateCon = '<?PHP echo $isCheckckb; ?>';
          /*Develop by Dinesh Lakmal
          * 2017-06-22*/
          if(isOnDateCon == '1'){
            $('.date-picker').datepicker({
              format: 'yyyy-mm-dd',
              startDate: '-<?PHP echo $backDate; ?>d',
              endDate: '+<?PHP echo $forwardDate; ?>d',
              autoclose: true
            });
            $('#dateConIcon').attr('class','fa fa-circle text-success');
            $('#dateConWord').html('Date Control is Active.');

          }else{

            $('#dateConIcon').attr('class','fa fa-circle text-danger');
            $('#dateConWord').html('Date Control is Inactive.');
          }

        });
        </script>
        <div id="errorModal2" class="modal fade" role="dialog" >
          <div class="modal-dialog" style="border:8px solid #222d32;">

            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Validation Error</h4>
              </div>
              <div class="modal-body" id="errormodal2" style="text-align: center;">
                <p></p>
              </div>
              <div class="modal-footer">
                <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
              </div>
            </div>

          </div>
        </div>

<script>

    // MHP 2022/05/24
    function validatepostingDate() {
        var date = document.getElementById("date").value;
        if (date < postingdate) {
            $("#errorModal3").modal("show");
            document.getElementById("errormodal3").innerHTML = "Posting Date Locked. Changes prior to and including " + postingdate + " are not permitted";
            var date = (new Date()).toISOString().split('T')[0];
            document.getElementById("date").value = date;
            return false;
        } else {
            return true;
        }
    }

</script>
