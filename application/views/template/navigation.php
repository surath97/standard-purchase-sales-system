<!-- =============================================== -->
<!--server mg-->
<!-- Left side column. contains the sidebar -->
<script>

	var process_next=1;

	function setLoading(){
		if(process_next!=0){
			$(".content").hide();
			document.getElementById("content-wrapper2").style.display="block";
			document.getElementById("content-wrapper2").style.height="1200px";
		}
	}

	$(document).ready(function(){

		// $("#myModal_new").modal("show");
		// $("#table_report").parent().parent('.panel-body').css('height','80vh');
		$("#table_report").parent().addClass('sticky-table sticky-headers');
		$("#table_report").parent().css('height','80vh');
		$("#table_report thead tr").addClass('sticky-row');
		//$("#table_report").parent().parent('.panel-body').css('padding','0px');
		$("button").click(function(){
			if(this.type=='submit' && (this.value.indexOf("create_excel")<0 && this.value.indexOf("excel")<0)  && this.value.indexOf("create_report")<0){
				// setLoading();
			}else{
				process_next=0;
			}
		});


		$(window).on('beforeunload', function(){
			setLoading();
		});

		$("a").click(function(){
			if(this.href!='#' && this.href.indexOf("#")<0 && this.href.indexOf("http")>-1){
				// setLoading();

			}
		});


	});

	$(window).scroll(function(){
		return;
		topPos = $('#table_report').offset().top,
		pos = $(document).scrollTop(),
		total = pos - topPos;
		if (pos > topPos) {
			$("#table_report thead tr").css("top", total).addClass('sticky-tbl-header');
		} else {
			$("#table_report thead tr").removeClass('sticky-tbl-header');
		}

	});

	/*  function RoundNum(num, length) {
	var number = Math.round(num * Math.pow(10, length)) / Math.pow(10, length);
	return number;
	}*/

	function RoundNum(value, decimals) {
		return Number(Math.round(value+'e'+decimals)+'e-'+decimals);
	}
	/* window.onbeforeunload = function(){ return;}*/
</script>


<div id="content-wrapper2" style='display:none;padding-top: 20%; padding-left: 40%; position: fixed; right: 36%; top: 20px; z-index: 1000;'><img src='<?php echo base_url();?>assets/img/loading4.gif'/></div>
	<aside class="main-sidebar">
	<!-- sidebar: style can be found in sidebar.less -->
	<section class="sidebar">
		<!-- Sidebar user panel -->
		<div class="user-panel">
			<div class="pull-left image">
				<!--<img src="<?php // echo base_url('assets/img/user2-1/user260x160.jpg');     ?>" class="img-circle" alt="User Image" />-->
				<img src="<?php echo base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ? $this->companyInfo['logo']: 'mislogo.jpg')); ?>"  class="img-circle" alt="User Image" />

			</div>
			<div class="pull-left info">
				<p><?php
				if($_SESSION['session_user_data']['userName']==''){
					echo "Unknown User";
				}
				else{
					echo $_SESSION['session_user_data']['userName'];
				}?>
				</p>
				<a href="#"><i class="fa fa-circle text-success"></i> Online</a>
			</div>
		</div>

	<!-- search form -->
	<!-- /.search form -->
	<!-- sidebar menu: : style can be found in sidebar.less -->
	<ul class="sidebar-menu">
		<li class="header">MAIN NAVIGATION</li>
		<li class="treeview">
		<a  href="<?php echo base_url('welcome/dashbord'); ?>">
			<i class="fa fa-home"></i> <span>Home Page</span>
			<!--<i class="fa fa-angle-left pull-right"></i>-->
		</a>
	</li>
	<li class="treeview">
		<a href="<?php echo base_url('New_master'); ?>">
		<i class="fa fa-th"></i> <span>Master Files</span>
		</a>
	</li>

	<li class="treeview ">
	<a href="<?PHP echo base_url('Vendor_center_con');?>" >
		<!--                        <a href="#" data-layout="sidebar-collapse"></a>-->
		<i class="fa fa-users"></i> <span>Vendor Center</span>
	</a>
	</li>

	<li class="treeview ">
	<a href="<?PHP echo base_url('Bank_con');?>">
		<i class="fa fa-university"></i> <span>Banking Center</span>
	</a>
	</li>

	<script>
		function addNewSite() {
			$('#sitesModal').modal('show');
		}
	</script>

	
	<li class="treeview ">
	<a href="<?PHP echo base_url('Customer_center_con');?>" >
		<!--                        <a href="#" data-layout="sidebar-collapse"></a>-->
		<i class="fa fa-user-plus"></i> <span>Customer Center</span>
	</a>
	</li>

	<li class="treeview ">
	<a href="<?PHP echo base_url('Inventory_center_con');?>" >
		<i class="fa fa-shopping-basket"></i> <span>Stock Center</span>
	</a>
	</li>

	<li class="treeview hide">
		<a href="#"><i class="fa fa-industry"></i><span> Company</span> <i class="fa fa-angle-left pull-right"></i>
		</a>
		<ul class="treeview-menu">
		<!-- <li class="<?php /*if($this->viewper[0]->bill==1){}else{echo 'hide';} */?>"><a href="<?php /*echo base_url('Service_po_controll'); */?>"><i class="fa fa-circle-o"></i>Service PO</a></li> -->
		<li class="<?php if($this->viewper[0]->journal==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('journal_controll'); ?>"> <i class="fa fa-circle-o"></i>Journal</a></li>
		<li class="<?php if($this->viewper[0]->find==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Find_Option_Controll'); ?>"> <i class="fa fa-circle-o"></i>Find</a></li>

	<!--  <li class="<?php /*if($this->viewper[0]->obalance==1){}else{echo 'hide';} */?>"><a href="<?php /*echo base_url('Opening_balance_con'); */?>"> <i class="fa fa-circle-o"></i>Opening Balance</a></li> --></ul>
	</li>

	<li class="treeview hide">
		<a href="#">
		<i class="fa fa-tasks"></i> <span>Activities</span>
		<i class="fa fa-angle-left pull-right"></i>
		</a>
		<ul class="treeview-menu">
		<li class="<?php if(!empty($second_menu) && $second_menu == 'Bank_reconcilation' ){ echo 'active';}?> <?php if($this->viewper[0]->bankreconciliation==1){}else{echo 'hide';} ?>" ><a class="<?php if(!empty($second_menu) && $second_menu == 'Bank_reconcilation' ){ echo 'selected';}?>"  href="<?php echo base_url('Bank_rec_con'); ?>"><i class="fa fa-circle-o" ></i>Bank Reconciliation</a></li>
		<li class="<?php if(!empty($second_menu) && $second_menu == 'UWiseTrans' ){ echo 'active';}?>" ><a class="<?php if(!empty($second_menu) && $second_menu == 'UWiseTrans' ){ echo 'selected';}?>" href="<?php echo base_url('Report_user'); ?>"><i class="fa fa-circle-o"></i> User Wise Transactions</a></li>
		<li class="<?php if($this->viewper[0]->pricelevel==1){}else{echo 'hide';} ?>" ><a class="" href="<?php echo base_url('Price_level_control'); ?>"><i class="fa fa-circle-o"></i> Price Levels</a></li>
		<li class="<?php if($this->viewper[0]->sbudget==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Budget_con'); ?>"><i class="fa fa-circle-o"></i>Setup Budget</a></li>
		<!-- <li class="<?php if($this->viewper[0]->obalance==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Customer_ob_con'); ?>"> <i class="fa fa-circle-o"></i>Customer Opening Balance</a></li>
		<li class="<?php if($this->viewper[0]->obalance==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Vendor_ob_con'); ?>"> <i class="fa fa-circle-o"></i>Vendor Opening Balance</a></li>
		<li class="<?php if($this->viewper[0]->obalance==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Opening_balance_con'); ?>"> <i class="fa fa-circle-o"></i>Opening Balance</a></li> -->
		<li class=""><a href="<?php echo base_url('Customer_statment_con'); ?>"><i class="fa fa-circle-o"></i>Customer Statement</a></li>

		<li class=" hidden <?php if ($this->viewper[0]->pricechangeofbn == 1) {
					} else {
						echo 'hide';
					} ?>"><a href="<?php echo base_url('Price_change_bn'); ?>"><i class="fa fa-circle-o"></i>Price Change of BN</a>
		</li>

		<li><a href="<?php echo base_url('Import_control'); ?>"><i class="fa fa-circle-o"></i>Import</a></li>

		<!-- 2023/06/29 -->
		<li class="<?php if($this->viewper[0]->pre_costing==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Pre_costing'); ?>"><i class="fa fa-circle-o"></i>Pre Costing Form</a></li>

		<!-- 2023/07/07 -->
		<li class="<?php if($this->viewper[0]->post_costing==1){}else{echo 'hide';} ?>"><a href="<?php echo base_url('Post_costing'); ?>"><i class="fa fa-circle-o"></i>Post Costing Form</a></li>

		</ul>
	</li>

	<?php // if($this->usertypemain=="admin"){
	?>
	<li class="treeview">

		<a href="#">
		<i class="fa fa-thumbs-up"></i> <span>Approval</span>
		<i class="fa fa-angle-left pull-right"></i>
		</a>
		<ul class="treeview-menu">

		<?php if($this->viewper[0]->appgrn==1){ ?>
			<li><a href="<?php echo base_url('Approvals_controll/grn_Approve_sumary'); ?>"><i class="fa fa-circle-o"></i> GRN</a></li>
		<?php } ?>
		<?php if($this->viewper[0]->appbill==1){ ?>
			<li><a href="<?php echo base_url('Approvals_controll/Bill_Approve_sumary'); ?>"><i class="fa fa-circle-o"></i>  Bill</a></li>
		<?php } ?>
		<?php if($this->viewper[0]->appsalesret==1){ ?>
			<li><a href="<?php echo base_url('Approvals_controll/sales_rtn_approval'); ?>"><i class="fa fa-circle-o"></i>  Sales Returns</a></li>
		<?php } ?>
		<?php if($this->viewper[0]->appwritechq==1){ ?>
			<li><a href="<?php echo base_url('Approvals_controll/WriteCheques_Approve_sumary'); ?>"><i class="fa fa-circle-o"></i>  Write Cheques </a></li>
		<?php } ?>

		</ul>
	</li>
	<?php //} ?>

	<li class="treeview">
		<a href="#" class=" ">
		<i class="fa fa-thumbs-up"></i> <span>Un Approval</span>
		<i class="fa fa-angle-left pull-right"></i>
		</a>
		<ul class="treeview-menu">

			<?php if($this->viewper[0]->unappgrn==1){ ?> <li><a href="<?php echo base_url('Un_approvals_controll/grn_un_approve_sumary'); ?>"><i class="fa fa-circle-o"></i> GRN</a></li><?php } ?>
			<?php if($this->viewper[0]->unappbill==1){ ?> <li><a href="<?php echo base_url('Un_approvals_controll/Bill_Un_approve_sumary'); ?>"><i class="fa fa-circle-o"></i>  Bill</a></li><?php } ?>
			<?php if($this->viewper[0]->unappsalesret==1){ ?> <li><a href="<?php echo base_url('Un_approvals_controll/sales_rtn_unapproval'); ?>"><i class="fa fa-circle-o"></i>  Sales Returns</a></li><?php } ?>
			<?php if($this->viewper[0]->unappwritechq==1){ ?>  <li><a href="<?php echo base_url('Un_approvals_controll/WriteCheques_unApprove_sumary'); ?>"><i class="fa fa-circle-o"></i>  Write Cheques </a></li><?php } ?>
	
		</ul>
	</li>



	<li class="treeview <?php if(!empty($first_menu) && $first_menu == 'Report' ){ echo 'active';}?>">
	<a href="#">
		<i class="fa fa-th"></i> <span>Reports</span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>

	<ul class="treeview-menu ">
		<li class="<?php if(!empty($second_menu) && $second_menu == 'Acc_&_fin' ){ echo 'active';} ?> hide">
		<a href="#" ><i class="fa fa-line-chart"></i> Company and Financial <i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<?php if($this->viewper[0]->profitandloss==1){ ?>
			<li class="<?php if(!empty($second_menu) && $second_menu == 'Acc_&_fin' ){ echo 'active';}?>">
				<a href="#" ><i class="fa fa-line-chart"></i> Profit & Loss<i class="fa fa-angle-left pull-right"></i></a>
				<ul class="treeview-menu">

				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Report_controller/profitAndLostReport'); ?>"><i class="fa fa-file-text-o "></i> Profit & Loss </a></li>
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Report/profitAndLostReport_summary'); ?>"><i class="fa fa-file-text-o ">                </i> Summary</a></li>
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Report_pnl_by_class/get_class_wise'); ?>"><i class="fa fa-file-text-o ">                </i> Class Wise</a></li>
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Report_pnl_by_class/get_site_wise'); ?>"><i class="fa fa-file-text-o ">                 </i> Site Wise</a></li>
				<!--                                    <li class="--><?php //if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?><!--"><a  onclick="" class="--><?php //if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?><!--" href="--><?php //echo base_url('Report_con_new/prevYearPNL'); ?><!--"><i class="fa fa-file-text-o "></i> Prev Year Comparision</a></li>-->
				<!-- <li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Monthly_pnl_report'); ?>"><i class="fa fa-file-text-o ">                                </i> Month Wise</a></li>            -->
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Monthly_pnl_report/pnl_by_month'); ?>"><i class="fa fa-file-text-o "></i> By Month</a></li>
					<!--<li class="<?php /*if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}*/?>"><a  onclick="" class="<?php /*if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}*/?>" href="<?php /*echo base_url('Report_pnl_by_class/get_class_wise'); */?>"><i class="fa fa-file-text-o "></i> By Class</a></li>
				<li class="<?php /*if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}*/?>"><a  onclick="" class="<?php /*if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}*/?>" href="<?php /*echo base_url('Report_pnl_by_class/get_site_wise'); */?>"><i class="fa fa-file-text-o "></i> By Site</a></li>   -->
				<!-- <li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Report/profitAndLostReport_yearComparison'); ?>"><i class="fa fa-file-text-o ">           </i>YTD Comparison</a></li> -->
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'active';}?>"><a  onclick="" class="<?php if(!empty($thired_menu) && $thired_menu == 'p_&_l' ){ echo 'selected';}?>" href="<?php echo base_url('Pnl_ytd_comparison_con/profitAndLostReport_yearComparison'); ?>"><i class="fa fa-file-text-o ">           </i> YTD Comparison </a></li>
				<li class=""><a  onclick="" class="" href="<?php echo base_url('Unrealize_gain_lost_con'); ?>"><i class="fa fa-file-text-o ">           </i>Unrealize Gain and Loss Report </a></li>
			</ul>
			</li>
		<?php }?>
		<li>
			<a href="#" ><i class="fa fa-line-chart"></i> Balance Sheet<i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
				<?php if($this->viewper[0]->balancesheet==1){ ?>
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'selected';}?>" href="<?php echo base_url('Report/balanceSheetReport'); ?>"><i class="fa fa-file-text-o "></i> Balance Sheet</a></li>
				<?php }?>
				<?php if($this->viewper[0]->balancesheetsummary==1){ ?>
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'selected';}?>" href="<?php echo base_url('Report_con_new/balanceSheetSummary'); ?>"><i class="fa fa-file-text-o "></i>Summary</a></li>
				<?php }?>
				<?php if($this->viewper[0]->balancesheetprevyear==1){ ?>
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'active';}?> hide"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'selected';}?>" href="<?php echo base_url('Report_con_new/prevYearBS'); ?>"><i class="fa fa-file-text-o "></i> Balance Sheet Prev Year</a></li>
				<?php }?>
				<?php if($this->viewper[0]->balancesheetclasswise==1){ ?>
				<li class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'selected';}?>" href="<?php echo base_url('New_reports_con/balanceSheet_class'); ?>"><i class="fa fa-file-text-o "></i>Class Wise</a></li>
				<?php }?>
			</ul>
		</li>
		<?php if($this->viewper[0]->statementofcashflows==1){ ?>
			<li class="<?php if(!empty($thired_menu) && $thired_menu == 'cash_flow' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'balance_sheet' ){ echo 'selected';}?>" href="<?php echo base_url('Statement_of_cash_flows_con'); ?>"><i class="fa fa-file-text-o "></i> Statement of Cash Flows</a></li>
		<?php }?>
		</ul>
	</li>
	<li   class="<?php if($this->viewper[0]->vendorspayable==1){ } else {echo 'hide';}?>">
		<a href="#"><i class="fa fa-credit-card"></i> Vendors and Payable<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
		<!--<li><a  onclick="" href="<?php echo base_url('Vendor_statement/ledgerReport'); ?>"><i class="fa fa-file-text-o "></i> Vender Statement</a></li>-->
		<li>
			<a href="#"><i class="fa fa-user"></i>AP Aging <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<?php if($this->viewper[0]->vendoragingsummary==1){?>
				<li><a  onclick="" href="<?php echo base_url('Vendor_reports/aging_summary'); ?>"><i class="fa fa-file-text-o "></i>  Summary</a></li>
			<?php } ?>
			<?php if($this->viewper[0]->vendoragingdetail==1){?>
				<li><a  onclick="" href="<?php echo base_url('Vendor_reports/aging_details'); ?>"><i class="fa fa-file-text-o "></i>  Details</a></li>
			<?php } ?>
			</ul>
		</li>
		<li>
			<a href="#"><i class="fa fa-indent"></i>Vendor Balance  <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<?php if($this->viewper[0]->vendorbalancesummary==1){?>
				<li><a  onclick="" href="<?php echo base_url('Vendor_reports/venderBalanceSummary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<?php } ?>
			<?php if($this->viewper[0]->vendorbalancedetails==1){?>
				<li><a  onclick="" href="<?php echo base_url('Vendor_reports/venderBalanceDetails'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
			<?php } ?>
			</ul>
		</li>
		<?php if($this->viewper[0]->unpaidbill==1){?>
			<li><a  onclick="" href="<?php echo base_url('Vendor_reports/unpaid_bills'); ?>"><i class="fa fa-file-text-o "></i> Unpaid Bills</a></li>
		<?php } ?>
		
		</ul>
	</li>
	<li class="<?php if($this->viewper[0]->customerreceivable==1){ } else {echo 'hide';}?>">
		<a href="#"><i class="fa fa-users"></i> Customers and Receivable<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
		<li>
			<a href="#"><i class="fa fa-user"></i>Customer Aging <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<?php if($this->viewper[0]->customeragingsummary==1){?>
				<li><a  onclick="" href="<?php echo base_url('Customer_reports/aging_summary'); ?>"><i class="fa fa-file-text-o "></i>  Summary</a></li>
			<?php } ?>
			<?php if($this->viewper[0]->customeragingdetail==1){?>
				<li><a  onclick="" href="<?php echo base_url('Customer_reports/aging_details'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
			<?php } ?>
			</ul>
		</li>

		<li>
			<a href="#"><i class="fa fa-indent"></i>Customer Balance  <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<?php if($this->viewper[0]->customerbalancesummary==1){?>
				<li><a  onclick="" href="<?php echo base_url('Customer_reports/customerBalanceSummary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<?php } ?>
			<?php if($this->viewper[0]->customerbalancedetail==1){?>
				<li><a  onclick="" href="<?php echo base_url('Customer_reports/customerBalanceDetails'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
			<?php } ?>

			</ul>
		</li>
		
		</ul>
	</li>
	<li class="<?php if($this->viewper[0]->sales_reports==1){ } else {echo 'hide';}?>">
		<a href="#"><i class="fa fa-money"></i> Sales <i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">

		<li>
			<a href="#"><i class="fa fa-user-plus"></i>Sale by Customer <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByCustomerSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByCustomerDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
			</ul>
		</li>
		<li>
			<a href="#"><i class="fa fa-user"></i>Sale by Rep <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByRepSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByRepDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
			</ul>
		</li>
		<li>
			<a href="#"><i class="fa fa-cube"></i>Sale by Item <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByItemSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleByItemDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
			</ul>
		</li>
		<li>
			<a href="#"><i class="fa fa-code-fork"></i>Sale by Site <i class="fa fa-angle-left pull-right"></i></a>
			<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleBySiteSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_two/saleBySiteDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
			</ul>
		</li>

	</ul>
	</li>

	<li class="<?php if($this->viewper[0]->inventoryreports==1){ } else {echo 'hide';}?>">
	<a href="#"><i class="fa fa-money"></i> Inventory<i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
	<li>
		<a href="#"><i class="fa fa-retweet"></i> Stock Valuation <i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
		<?php if($this->viewper[0]->stockvaluationsummary==1){?>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Reports_con_8'); ?>"><i class="fa fa-file-text-o "></i>Summary</a></li>
		<?php } ?>
		<?php if($this->viewper[0]->stockvaluationdetail==1){?>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Reports_con_9'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		<?php } ?>
		</ul>
	</li>
	<li>
		<a href="#"><i class="fa fa-calendar-minus-o"></i> Stock by Site  <i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
		<?php if($this->viewper[0]->stockvaluationsummarybysite==1){?>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Reports_con_10'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
		<?php } ?>
		<?php if($this->viewper[0]->stockvaluationdetailbysite==1){?>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Reports_con_11'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		<?php } ?>
		</ul>
	</li>
	
		</ul>
	</li>
	<li class="hide">
	<a href="#"><i class="fa fa-product-hunt"></i>MIS Reports<i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li>
		<a href="#"><i class="fa fa-retweet"></i> Profitability Analisis<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Profitability_analisis_con/InvoiceSummary'); ?>"><i class="fa fa-file-text-o "></i>By Invoice</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Profitability_analisis_con/createInvoiceReport'); ?>"><i class="fa fa-file-text-o "></i> By Customer</a></li>

			<li><a  onclick="setLoading();" href="<?php echo base_url('Item_profitability'); ?>"><i class="fa fa-file-text-o "></i>Item Profitability</a></li>



			<!--<li><a href="<?php // echo base_url('Reports_con_7');         ?>"><i class="fa fa-file-text-o "></i> Stock Aging Report</a></li>-->
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-calendar-minus-o"></i> Collection Aging<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Collection_report_con/collectionAgingSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Collection_report_con/collectionDetailsReport');      ?>"><i class="fa fa-file-text-o "></i> Detail</a></li>
			<!--<li><a href="<?php // echo base_url('Reports_con_7');         ?>"><i class="fa fa-file-text-o "></i> Stock Aging Report</a></li>-->
		</ul>
		</li>
		<li>
									<a href="#"><i class="fa fa-calendar-minus-o"></i> Collection <i class="fa fa-angle-left pull-right"></i></a>
									<ul class="treeview-menu">
										<li><a onclick="setLoading();" href="<?php echo base_url('Customer_reports/collection_report'); ?>"><i class="fa fa-file-text-o "></i> Collection Detail</a></li>
									</ul>
								</li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Cash_status_con'); ?>"><i class="fa fa-file-text-o "></i>Cash Status </a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Bank_status_con'); ?>"><i class="fa fa-file-text-o "></i>Bank Status </a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Daily_sales_report_con'); ?>"><i class="fa fa-file-text-o "></i>Daily Sales Report </a></li>
	</ul>
	</li>
	<li class="hide">
	<a href="#"><i class="fa fa-shopping-cart"></i> Purchase Reports <i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li>
		<a href="#"><i class="fa fa-users"></i>Purchase by Vendor<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByVendorSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByVendorDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-cube"></i>Purchase by Item<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByItemSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByItemDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-filter"></i>Purchase by Class<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByClassSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseByClassDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-code-fork"></i>Purchase by Site<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseBySiteSummaryReport'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/purchaseBySiteDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		</ul>
		</li>
		<li class="hide hidden"><a  onclick="setLoading();" href="<?php echo base_url('Report_three/openPurchaseOrderReport'); ?>"><i class="fa fa-file-text-o "></i> Open Purchase Order Report</a></li>
		<li class="hide hidden"><a  onclick="setLoading();" href="<?php echo base_url('Report_three/openPurchaseRequestReport'); ?>"><i class="fa fa-file-text-o "></i> Open Purchase Requests </a></li>

		<!--<li><a  onclick="setLoading();" href="<?php echo base_url('OpenDpReport_con/OpenDpReport'); ?>"><i class="fa fa-file-text-o "></i> Open Dispatch Report </a></li>-->
	</ul>
	</li>
	<li class="hide">
	<a href="#"><i class="fa fa-file"></i> Budget Reports<i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li><a  onclick="setLoading();" href="<?php echo base_url('Budget_con/Budgetvsactual'); ?>"><i class="fa fa-file-text-o "></i> Budget Vs Actual</a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Budget_con/budgetOverview'); ?>"><i class="fa fa-file-text-o "></i> Budget Overview</a></li>

	</ul>
	</li>
	<li class="hide">
	<a href="#"><i class="fa fa-university"></i> Banking <i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li class="hide"><a  onclick="setLoading();" href="<?php echo base_url('Report/Chequereport'); ?>"><i class="fa fa-file-text-o "></i>Cheque & Voucher Printing</a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Customized_reports/wcandpaybills'); ?>"><i class="fa fa-file-text-o "></i>Cheque Details           </a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Customized_reports/returnCheckDetails'); ?>"><i class="fa fa-file-text-o "></i>Return Cheque Details           </a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Report_5/Diposit_detail');          ?>"><i class="fa fa-file-text-o "></i>Deposit Details          </a></li>
		<li>
		<a href="#"><i class="fa fa-money"></i>Bank Reconciliation<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/bankReconciliationSummary'); ?>"><i class="fa fa-file-text-o "></i>Summary</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/bankReconciliationDetail');  ?>"><i class="fa fa-file-text-o "></i>Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-indent"></i>PD Cheque<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_con_6/PD_cheque_receviedReport'); ?>"><i class="fa fa-file-text-o "></i>Recevied Report</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_con_6/PD_cheque_issuedReport');   ?>"><i class="fa fa-file-text-o "></i>Issued Report  </a></li>
		</ul>
		</li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Cash_movement_con/cashMovementReport'); ?>"><i class="fa fa-file-text-o "></i>Cash Movement</a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Report_5/Onhand_pd_cheque_report'); ?>"><i class="fa fa-file-text-o "></i>Onhand PD cheque</a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Report_5/Cash_book_report'); ?>"><i class="fa fa-file-text-o "></i>Cash Book Report</a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Report_5/Petty_cash_report'); ?>"><i class="fa fa-file-text-o "></i>Petty Cash Report</a></li>


	</ul>
	</li>
	<li class="hide">
	<a href="#"><i class="fa fa-university"></i> Accountant & Taxes <i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li class="<?php if(!empty($thired_menu) && $thired_menu == 'trial_balance' ){ echo 'active';}?>"><a class="<?php if(!empty($thired_menu) && $thired_menu == 'trial_balance' ){ echo 'selected';}?>" href="<?php echo base_url('Report/trialBalanceReportDate'); ?>"><i class="fa fa-file-text-o "></i> Trial Balance</a></li>
		<li class="<?php if(!empty($thired_menu) && $thired_menu == 'trial_balance_working' ){ echo 'active';}?>"><a class="<?php if(!empty($thired_menu) && $thired_menu == 'trial_balance_working' ){ echo 'selected';}?>" href="<?php echo base_url('Report/trialBalanceReportWorking'); ?>"><i class="fa fa-file-text-o "></i> Working Trial Balance</a></li>

		<li class="<?php if(!empty($thired_menu) && $thired_menu == 'ledger' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'ledger' ){ echo 'selected';}?>" href="<?php echo base_url('Report/ledgerReport'); ?>"><i class="fa fa-file-text-o "></i> General Ledger</a></li>
		<li class="<?php if(!empty($thired_menu) && $thired_menu == 'journal' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'journal' ){ echo 'selected';}?>" href="<?php echo base_url('Report/journalReport'); ?>"><i class="fa fa-file-text-o "></i> Journal</a></li>
		<li class="<?php if(!empty($thired_menu) && $thired_menu == 'journal' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'journal' ){ echo 'selected';}?>" href="<?php echo base_url('Report/journalReport_Defference'); ?>"><i class="fa fa-file-text-o "></i> Journal different</a></li>
		<li class="<?php if(!empty($thired_menu) && $thired_menu == 'audit_trail' ){ echo 'active';}?>"><a  onclick="setLoading();" class="<?php if(!empty($thired_menu) && $thired_menu == 'audit_trail' ){ echo 'selected';}?>" href="<?php echo base_url('Audit_trail'); ?>"><i class="fa fa-search "></i> Audit Trail</a></li>
		<!--                               <li><a  onclick="setLoading();" href="--><?php //echo base_url('Report_three/VATDetailsReport'); ?><!--"><i class="fa fa-file-text-o "></i> VAT Details</a></li>-->
		<!--                          <li><a  onclick="setLoading();"href="--><?php //echo base_url('Report_three/NBTDetailsReport'); ?><!--"><i class="fa fa-file-text-o "></i> NBT Details</a></li>-->
		<li hidden><a  onclick="setLoading();" href="<?php echo base_url('Report_con_tax/SvatInvoiceSummary'); ?>"><i class="fa fa-file-text-o "></i> SVAT Invoice Summary</a></li>
	</ul>
	</li>

	<li class="hide">
	<a href="#"><i class="fa fa-university"></i> Tax Reports <i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li><a href="<?php echo base_url('Report_three/VATDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> VAT Details</a></li>
		<li><a href="<?php echo base_url('Report_three/NBTDetailsReport'); ?>"><i class="fa fa-file-text-o "></i> SSCL Details</a></li>
		<li>
		<a href="#"><i class="fa fa-indent"></i> SVAT Invoice<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="" href="<?php echo base_url('Report_SVAT_Summary/svat_invoice_view'); ?>"><i class="fa fa-file-text-o "></i>Summary</a></li>
			<li><a  onclick="" href="<?php echo base_url('Report_SVAT_Details/viewInvoiceReport'); ?>"><i class="fa fa-file-text-o "></i>Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-money"></i>Tax Invoice<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="" href="<?php echo base_url('Report_VAT_Summary/vat_invoice_view');  ?>"><i class="fa fa-file-text-o "></i>Summary </a></li>
			<li><a  onclick="" href="<?php echo base_url('Report_VAT_Details/viewInvoiceReport'); ?>"><i class="fa fa-file-text-o "></i>Details </a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-retweet"></i>Input Schedule<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/InputScheduleReport'); ?>"><i class="fa fa-file-text-o "></i>For Local Purchases</a></li>
			<li><a  onclick="setLoading();" href="<?php echo base_url('Tax_report_con'); ?>"><i class="fa fa-file-text-o ">                  </i>For Imports        </a></li>
		</ul>
		</li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Report_three/OutputScheduleReport'); ?>"><i class="fa fa-file-text-o "></i>Output schedule Report</a></li>
		<li><a  onclick="setLoading();" href="<?php echo base_url('Tax_report_con/cr_dbNotesSchedule'); ?>"><i class="fa fa-file-text-o "></i>Credit & Debit notes Schedule </a></li>
	</ul>
	</li>
	<li class="hide">
	<a href="#"><i class="fa fa-fonticons"></i> Fixed Asset  <i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li><a  onclick="setLoading();" href="<?php echo base_url('Report_con_fixedasset/fixedasset_listing'); ?>"><i class="fa fa-file-text-o "></i> Fixed Asset Listing</a></li>
	</ul>
	</li>
	<li class="<?php if($this->viewper[0]->postingreports==1){ } else {echo 'hide';}?>">
	<a href="#"><i class="fa fa-paper-plane"></i> Posting Reports <i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li>
		<a href="#"><i class="fa fa-retweet"></i> GRN<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_4/GRNsummary'); ?>"><i class="fa fa-file-text-o "></i>  Summary</a></li>
			<li><a href="<?php echo base_url('Report_4/GRNReport'); ?>"><i class="fa fa-file-text-o "></i>  Details</a></li>

			<!--<li><a href="<?php // echo base_url('Reports_con_7');         ?>"><i class="fa fa-file-text-o "></i> Stock Aging Report</a></li>-->
		</ul>
		</li>
		<li hidden>
		<a href="#"><i class="fa fa-repeat"></i> GRN Return<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_4/GrnReturnSummary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_4/GrnReturnDeatail'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		</ul>
		</li>

		<li>
		<a href="#"><i class="fa fa-indent"></i>Invoice<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_4/InvoiceSummary'); ?>"><i class="fa fa-file-text-o "></i>  Summary</a></li>
			<li><a href="<?php echo base_url('Report_4/createInvoiceReport'); ?>"><i class="fa fa-file-text-o "></i>  Details</a></li>
		</ul>
		</li>
		<li hidden>
		<a href="#"><i class="fa fa-money"></i>Cash Invoice<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_4/Cash_invoice_Summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_4/Cash_invoice_Deatail'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		</ul>
		</li>
		<li hidden>
		<a href="#"><i class="fa fa-frown-o"></i>Sales return<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_4/Sales_return_Summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_4/Sales_return_Detail'); ?>"><i class="fa fa-file-text-o "></i> Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-btc"></i>Bill<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_5/Bill_Summary'); ?>"><i class="fa fa-file-text-o "></i>  Summary</a></li>
			<li><a href="<?php echo base_url('Report_5/Bill_detail'); ?>"><i class="fa fa-file-text-o "></i>  Detail</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-exclamation-triangle"></i>Issue Note<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_5/Issue_note_summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_5/Issue_note_detail'); ?>"><i class="fa fa-file-text-o "></i> Detail</a></li>
		</ul>
		</li>

		<li hidden>
		<a href="#"><i class="fa fa-cc-mastercard"></i>Customer Payment<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_con_6/Customer_Payment_Summary'); ?>"><i class="fa fa-file-text-o "></i>Summary</a></li>
			<li><a href="<?php echo base_url('Report_con_6/Customer_Payment_Detail'); ?>"><i class="fa fa-file-text-o "></i>Detail</a></li>
		</ul>
		</li>
		<li hidden>
		<a href="#"><i class="fa fa-balance-scale"></i>Pay Bill<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_con_6/Pay_Bill_Summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_con_6/Pay_Bill_Detail'); ?>"><i class="fa fa-file-text-o "></i> Detail</a></li>
		</ul>
		</li>
		
	</ul>
	</li>
	<li class="hide">
	<a href="#"><i class="fa fa-paper-plane-o"></i>Non Posting Reports <i class="fa fa-angle-left pull-right"></i></a>
	<ul class="treeview-menu">
		<li>
		<a href="#"><i class="fa fa-pinterest-p"></i>Proforma Invoise<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_noncon_1/PI_summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_noncon_1/PI_detail');?>"><i class="fa fa-file-text-o "></i>Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-shopping-cart"></i>Purchase Order<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_noncon_1/POrder_summary'); ?>"><i class="fa fa-file-text-o "></i>Summary</a></li>
			<li><a href="<?php echo base_url('Report_noncon_1/POrder_detail'); ?>"><i class="fa fa-file-text-o "></i>Details</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-registered"></i>Purchase Requisition<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_noncon_1/PRequisition_summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_noncon_1/PRequisition_detail'); ?>"><i class="fa fa-file-text-o "></i> Detail</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-shopping-basket"></i>Sales Order<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_noncon_2/JobOrder_summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_noncon_2/JobOrder_detail'); ?>"><i class="fa fa-file-text-o "></i> Detail</a></li>
		</ul>
		</li>
		<li>
		<a href="#"><i class="fa fa-edge"></i>Estimate<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_noncon_2/Estimate_summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_noncon_2/Estimate_detail'); ?>"><i class="fa fa-file-text-o "></i> Detail</a></li>
		</ul>
		</li>
		<li><a href="<?php echo base_url('Report_noncon_2/DeliverNote_detail'); ?>"><i class="fa fa-file-text-o "></i>Deliver Note Detail</a></li>
		<li>
		<a href="#"><i class="fa fa-exclamation-triangle"></i>Service PO<i class="fa fa-angle-left pull-right"></i></a>
		<ul class="treeview-menu">
			<li><a href="<?php echo base_url('Report_noncon_2/Spo_summary'); ?>"><i class="fa fa-file-text-o "></i> Summary</a></li>
			<li><a href="<?php echo base_url('Report_noncon_2/Spo_detail'); ?>"><i class="fa fa-file-text-o "></i> Detail</a></li>
		</ul>
		</li>

	</ul>
	</li>

	</ul>

	</li>





	<?php if($this->usertypemain=="admin"){
		?>
		<li class="treeview">
		<a href="#">
			<i class="fa fa-thumbs-up"></i> <span>Preferences</span>
			<i class="fa fa-angle-left pull-right"></i>
		</a>
		<ul class="treeview-menu">

			<?php if($this->viewper[0]->company==1){?>

				<li class="<?php if(!empty($second_menu) && $second_menu == 'My Company' ){ echo 'active';}?>"><a class="<?php if(!empty($second_menu) && $second_menu == 'My Company' ){ echo 'selected';}?>" href="<?php echo base_url('Mycompany_controll'); ?>"><i class="fa fa-circle-o"></i> Company Setup</a></li>

			<?php } ?>

			<li class="<?php if(!empty($second_menu) && $second_menu == 'Setup User' ){ echo 'active';}?>"><a class="<?php if(!empty($second_menu) && $second_menu == 'Setup User' ){ echo 'selected';}?>" href="<?php echo base_url('Setup_user_control'); ?>"><i class="fa fa-circle-o"></i> Setup User</a></li>
			<!--

			<li class="<?php if(!empty($second_menu) && $second_menu == 'Period Lock' ){ echo 'active';}?>"><a class="<?php if(!empty($second_menu) && $second_menu == 'Period Lock' ){ echo 'selected';}?>" href="<?php echo base_url('Period_lock_control'); ?>"><i class="fa fa-circle-o"></i>Period Lock</a></li>
		-->
		<!--                        <li><a href="--><?php //echo base_url('Preference_control/load_item_and_inventory'); ?><!--"><i class="fa fa-circle-o"></i>Item & Inventory</a></li>-->
		<!--
		<li><a href="<?php echo base_url('Form_serial_con'); ?>"><i class="fa fa-circle-o"></i>Form Serial Numbers</a></li>

		<li><a href="<?php echo base_url('Preference_control/load_site_validation'); ?>"><i class="fa fa-circle-o"></i>Site Validation</a></li>-->


		<li><a href="<?php echo base_url('Preference_control/general_preference'); ?>"><i class="fa fa-circle-o"></i>General Preference</a></li>

		<!--                        <li><a href="--><?php //echo base_url('Preference_control/form_customize'); ?><!--"><i class="fa fa-circle-o"></i>Form Customize</a></li>-->
		<li><a href="<?php echo base_url('Preference_control/dateConPanel'); ?>"><i class="fa fa-circle-o"></i>Date Control Panel</a></li>

	</ul>
	</li>

	<?php }?>

	</ul>

	</section>
	<!-- /.sidebar -->
	</aside>

	<!-- =============================================== -->

	<!-- =============================================== -->
	<div id="myModal_new" class="modal fade" role="dialog" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog">

			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header" style="background: #777474;color: #FFF;">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Alert</h4>
				</div>
				<div class="modal-body">
					<b>
						<p>Dear Valued Customer</p>
						<p>Your Cloud Hosting Payment is due from the month of April 2023. Please be kind enough to settle your cloud hosting fee. </p>
						<p>Please contact our help desk team for more information</p>
						<!-- <p>Please be kind enough to settle your cloud hosting fee.</p> -->
						<p>Thanks.</p>
					</b>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>