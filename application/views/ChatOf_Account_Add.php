<?php 
	/* ***********
	*
	* redesigned by MHP 2021/02
	*
	************* */
?>

<style>
	.hidden{
		display:none;
	}
	.show{
		visibility: visible;
	}
    .right-align{
        text-align: right;
    }
    .content-header{
        padding : 0 15px;
    }

    .content-header .heading , .content-header .master-list-buttons{
        margin : 0px;
        padding: 0px;
    }
    .content-header .heading h1{
        font-size : 24px;
        margin : 0;
        padding-top: 15px;
    }
    .content-header .master-form-buttons{
        padding-right : 0px;
    }

    .content-header .master-form-buttons label{
        height : auto;
        margin : 10px 3px 10px 0;
    }
    .content-header .master-form-buttons label.last{
        height : auto;
        margin : 10px 0px 10px 0;
    }

    .content .box{
        padding : 20px 20px;
        margin : 0;
    }
    .card-left{padding-right:10px;}
    .card-right{padding-left:10px;}
    .content table thead{
        background-color: white;
    }
    .panel .panel-heading{
        font-weight: bold;
    }
    .form-group-sm{
        margin-bottom : 5px;
    }
    .form-group{
        margin-bottom : 5px;
    }
    textarea.form-control{
		font-size: 14px !important;
        padding : 5px 8px !important;
        border-radius : 4px !important;
	}
    .form-group-sm .form-control, .form-group .form-control, .form-control {
        font-size: 14px !important;
        padding : 5px 8px !important;
        border-radius : 4px !important;
    }
    .form-group.last{
        margin-bottom : 6px;
    }
    label {
        display: inline-block;
        max-width: 100%;
        margin: 0;
        font-weight: 700;
    }
    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single{
        padding:5px 8px;
        border: 1px solid #d2d6de;
        border-radius : 4px;
        height:34px;
    }
    .select2-selection__arrow{
        height:34px !important; 
    }
    .select2-container .select2-selection--single .select2-selection__rendered{
        padding-left : 0;
    }
	.select2-container--default .select2-selection--single .select2-selection__rendered{
		line-height: 34px;
	}
    .select2-container{
        width : 100%!important;
    }
    .has-feedback label ~ .form-control-feedback {
        top: 20px;
    }
    .p-0{padding:0 !important;}
    .m-0{margin:0 !important;}
	.margin-right{
		margin-right:5px !important;
	}
    label{margin-top : 5px;}

    .btn{
        border-radius : 4px;
    }
    .master-form-buttons::after {
        content: "";
        display: block;
        clear: both;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

	<!-- content header -->
	<section class="content-header">
		<div class="col-sm-6 heading">
			<h1 style="">
				<i class="fa fa-map-marker fa-fw"></i> Create Account
			</h1>
		</div>
		<div class="col-sm-6 master-form-buttons">
			<span class="pull-right">
				<label  for="remove" class="btn btn-warning pull-right last"><i class="fa fa-eraser"></i> Reset</label>
				<label  for="sv_c"  class="btn pull-right btn-success"><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
                <label  for="sv_nw"  class="btn pull-right btn-info"><i class="fa fa-arrow-circle-up"></i> Save & New</label>
			</span>
		</div>
	</section>
	<!-- /content header -->
  

	<!-- Main content -->
	<section class="content">

		<!-- message -->
		<?php
			$success_msg = $this->session->flashdata('success_msg');
			if (!empty($success_msg)) {
				?>
				<h5 class=" box-title col-sm-11">
					<div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
						<i class="fa fa-thumbs-o-up fa-fw"></i>
						<?php echo $this->session->flashdata('success_msg'); ?>
					</div>
				</h5>
				<?php
				$this->session->set_flashdata("success_msg", "");
			}
		?>
		<?php
			$error_msg = $this->session->flashdata('error_msg');
			if (!empty($error_msg)) {
				?>
				<h5 class=" box-title col-sm-11">
					<div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
						<i class="fa fa-thumbs-o-down fa-fw"></i>
						<?php echo $this->session->flashdata('error_msg'); ?>
					</div>
				</h5>
				<?php
				$this->session->set_flashdata("error_msg", "");
			}
		?>
		<!-- /message -->
		
		<form class="form-horizontal validate-form" action="<?php echo base_url('Chatof_account_controll/submitForm'); ?>" method="post">

			<div class="box box-primary col-sm-12">

				<div class="col-sm-4 p-0">

					<div class="form-group col-sm-12">
						<!--<div class="_50" id="account_type">-->
						<label for="AccountType">Account Type&nbsp;<span style="color:red;" >*</span></label>
						<select name="account_type" class="form-control" name="account_type" class="required" required="" id="account_type" onchange="changeAccCode(this.value);setCurrency(this.value);">
							<option></option>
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
							<option value="Other Asset">Other Asset</option>
						</select>
						<?php echo form_error('account_type'); ?>
					</div>

					<div class="form-group col-sm-12 <?php if($accval[0]->value!=1){echo "hide";}?>">
						<label for="no">Number &nbsp;<span style="color:red;" >*</span></label>
						<input type="hidden" class="form-control" readonly="true"  name="no1" id="no1"  placeholder="no"  value="<?php echo $nbr[0]->max_id + 1; ?>" >
						<input type="text" class="form-control"  name="userDifineNo" id="userDifineNo"  placeholder="number" required>
						<?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');    ?>
						<?php echo form_error('userDifineNo'); ?>
					</div>

					<div class="form-group col-sm-12">
						<label for="name">Account Name&nbsp;<span style="color:red;" >*</span></label>
						<input type="text" onkeydown="return blockSpecialChar(event)" class="form-control" required name="name" id="name" placeholder="Account Name" onblur="checkExist()" ><label class="col-sm-12"  id="lblErr" style="font-family:Segoe UI Light; font-weight: lighter; color:red ;"></label>
						<!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
						<?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');    ?>
						<span id="errorMsg"></span>
						<?php echo form_error('name'); ?>
					</div>

					<div class="form-group col-sm-12 last hide">
						<label for="subItemOf"><input class="margin-right" type="checkbox" id="chkSubItm" name="chkSubItm" value="check_box" name="chkSubItm" onclick="cheak()"  /> Sub Account of</label>
						<select name="subItemOf" class="form-control" class="required" id="subItemOf" disabled="true"  onblur="getSub2Fell()" onfocus="setDataSubCombo()">
							<option></option>
						</select>
						<?php echo form_error('subItem', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>
					
				</div>

				<div class="col-sm-4 p-0">

					
<!-- <?php //echo $currency;?> -->
					<div class="form-group col-sm-12">
						<!--<div class="_50" id="subItem">-->
						<label for="currency">Currency</label>
						<select name="currency" class="form-control" class="" id="currency" >
							<!--<option>LKR</option>-->
							<?php echo $currency;?>
							<?php foreach ($currency as $list) {?>
								<?php echo $list;?>
								<option value="<?php echo $list; ?>"><?php echo $list; ?></option>
								 <?php } ?>
							
						</select>
						<?php echo form_error('currency', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
						<!--</div>-->
					</div>

					<div  class="form-group col-sm-12 last">
						<label for="description">Description</label>
						<?php echo form_error('description'); ?>
						<textarea id="description" name="description" style="height:170px !important;" class="form-control" placeholder="Description" ></textarea>
					</div>
								<!--                                <div class="form-group">
								<label for="note" class="col-sm-4  ">Note&nbsp;</label>
								<div class="col-sm-8">
								<input type="text" class="form-control" name="note" id="note" placeholder="Account Note">
								<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>
								<?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');    ?>
								<?php // echo form_error('note'); ?>
							</div>
							</div>-->

							<!--                                <div class="form-group">
							<div class="_50" id="subItem">
							<label for="tax" class="col-sm-4 ">Tax-Line Mapping</label>

							<div class="col-sm-4">
							<select name="tax" class="form-control" class="required" id="tax" >
							<option></option>

							</select>
							</div>
							<?php echo form_error('tax', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
							</div>
							</div>-->
				</div>

				<div class="col-sm-4 p-0">
					
					<div class="form-group col-sm-12" style="display: block; padding-right: 0px;" id="account_num">
						<label for="accountNum">Account Number&nbsp;<span style="color:red;" ></span></label>
						<input type="text" class="form-control" style="width: 100%" name="accountNum" id="accountNum" placeholder="Account Number" onblur="" ><label class="col-sm-12"  id="lblErr" style="font-family:Segoe UI Light; font-weight: lighter; color:red ;"></label>
						<?php echo form_error('accountNum'); ?>
					</div>

					<div class="form-group col-sm-12" style="display: block; padding-right: 0px;" id="account_code">
						<label for="accCode">Account Code&nbsp;<span style="color:red;" ></span></label>
						<input type="text" class="form-control" style="width: 100%" name="accCode" id="accCode" placeholder="Account Code" onblur="" >
						<?php echo form_error('accCode'); ?>
					</div>

					<div class="form-group col-sm-12 " style="display: block; padding-right: 0px;" id="accCode_div">
						<label for="wc_type">WC Type <font color="red">*</font></label>
						<!--    <input type="text" name="accCode" class="form-control" id="accCode" style="width: 100%"  />
					-->	<?php $wcTypes =   ['Write Cheque','Petty Cash']; ?>

						<select id="wc_type" name="wc_type" class="form-control" style="width: 100%" >
							<?php
								foreach ($wcTypes as $rw){
									?>
									<option value="<?php echo $rw;?>"><?php echo $rw;?></option>
							<?php
								}
							?>
						</select>
						<?php echo form_error('accCode', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>

					<div class="form-group col-sm-12 hide" style="display: block; padding-right: 0px;" id="accCode_div2">
						<label for="bookName">Cheque Book</label>
						<select name="bookName" class="form-control" id="bookName" style="width: 100%" >
						<option></option>
						<?php
						foreach ($books as $row){
							?>
							<option value="<?php echo $row->bookName;?>"><?php echo $row->bookName;?></option>

						<?php } ?>
						</select>
						<?php echo form_error('bookName', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>

					<div class="form-group col-sm-12" style="display: none; padding-right: 0px;" id="accpay_div">
						<label for="bookName">Account Pay Type</label>
						<select name="accpayName" class="form-control" id="accpayName" style="width: 100%" >
						<option></option>
						<?php
						foreach ($accpay as $row){
							?>
							<option value="<?php echo $row;?>"><?php echo $row;?></option>

						<?php } ?>
						</select>
						<?php echo form_error('bookName', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>


				</div>

				<div class="box-footer hide hidden">
					<div class="col-sm-12 btn-toolbar">
						<!--<button type="submit" class="btn btn-default">Cancel</button>-->
						<button type="reset" id="remove" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

						<button type="submit" id="sv_c" value="submit" name="submit" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
						<button type="submit" id="sv_nw" value="save_new" name="save_new" class="btn btn-info pull-right "><i class="fa fa-arrow-circle-up"></i> Save & new</button>
					</div>
				</div>

				<input type="text"hidden="true" id="test1" name="test1"  value="test1">

			</div><!-- /.box -->
		
		</form>

		<script>
			$(document).ready(function () {
			$("input, textarea, select").click(
				function () {
				//                                alert("hi");
				//                               alert ($(this).siblings('.validation_errors').html());
				$(this).siblings('.validation_errors').remove('');
				$(this).parent().siblings('.validation_errors').remove('');
				}
			);
			$('#account_type').on('change', function () {
				// alert('oj');
				setDataSubCombo();
				refreshAllSelect();
			})
			});

			function changeAccCode(val){
			  
			if(val=='Bank'){
				document.getElementById("accCode_div").style.display    =   'block';
				document.getElementById("accCode_div2").style.display    =   'block';
				document.getElementById("account_num").style.display    =   'block';
				document.getElementById("account_code").style.display    =   'block';
				document.getElementById("accpay_div").style.display    =   'block';
				// document.getElementById("accCode").required         =   true;
			}else{
				document.getElementById("accCode_div").style.display    =   'none';
				document.getElementById("accCode_div2").style.display    =   'none';
				document.getElementById("account_num").style.display    =   'none';
				document.getElementById("account_code").style.display    =   'none';
				document.getElementById("accpay_div").style.display    =   'none';
				// document.getElementById("accCode").required         =   false;
			}
			}



			function setCurrency(val){

				// alert(val);
				document.getElementById('currency').innerHTML = '';
 
				$.ajax({
                    url: '<?php echo base_url("Chatof_account_controll/get_currency"); ?>',
                    type: 'POST',
                    data: {
                        "type": val,
                    },
                    success: function (data) {
                        // alert(data);
                        var json_value = JSON.parse(data);

                        currency_list    =   "";
                      
						for(var i=0 ; i <json_value.length;i++){
							currency_list    +=  "<option value='"+json_value[i]["curanSymble"]+"' >"+json_value[i]["curanSymble"]+"</option>";
						}

						document.getElementById('currency').innerHTML  =  currency_list;
						document.getElementById("currency").required   =  true;


                        $(".selectize").select2();

                    }
                });

			}

			function checkExist() {
			var AccName = document.getElementById("name").value;
			if (AccName != '') {
				$.ajax({
				url: "<?php echo base_url("Chatof_account_controll/CheckAccountExist"); ?>",
				type: 'POST',
				data: {
					"AccountName": AccName,
				},
				success: function (data) {
					//
					// alert(data);

					if (data == 'TRUE') {

					var a = document.getElementById("lblErr");
					a.innerHTML = "This Account Name Allready Exist";
					} else {
					var a = document.getElementById("lblErr");
					a.innerHTML = "";
					}




					return;
					var json_value
					$("#nic").val(json_value[0]['nic']);
					$("#contact_no").val(json_value[0]['contact_no']);
					$("#gender").val(json_value[0]['gender']);
					$("#address").val(json_value[0]['address']);
					$("#id_areaList").val(json_value[0]['area_name']);
					$("#id_marketing_officer").val(json_value[0]['marketing_officer_name']);
					$("#communication_address").val(json_value[0]['communication_address']);
					$("#job").val(json_value[0]['job']);
				}
				});
			}

			}

			function cheak() {

			var cheak = document.getElementById("chkSubItm").checked;
			var subItem = document.getElementById("subItemOf");
			if (cheak === true) {

				subItem.disabled = false;
				setDataSubCombo();
			} else {
				subItem.disabled = true;
			}

			}
			window.onload = function () {
			cheak();
			}


			function setDataSubCombo() {
			var selectOne = document.getElementById("account_type");
			var cheak = document.getElementById("chkSubItm").checked;
			var AcName = document.getElementById("name").value;
			var Curr = document.getElementById("currency").value;
			//                alert(AcName + " " + Curr);
			var str = selectOne.options[selectOne.selectedIndex].text;
			//alert(cheak);
			if (str != '') {

				//                    if (cheak == true) {
				$.ajax({
				url: '<?php echo base_url("Chatof_account_controll/getSubCmbData"); ?>',
				type: 'POST',
				data: {
					"selectText": str,
					"AcName": AcName,
					"Curr": Curr,
				},
				success: function (data) {

					var words = 0;
					var json_value = JSON.parse(data);
					var option = document.getElementById("subItemOf");
					var str = "<option value=''>Select</option>";
					for (var i = 0; i < json_value.length; i++) {

					var value = json_value[i].subName2;
					//                                alert(value);
					words = value.split(":").length;
					//                                alert(words);
					//
					var count = parseFloat(words) - 1;

					switch (count) {
						case 0:
						str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].userDifineNo + " - "+ json_value[i].subName + "</option> ";
						break;
						case 1:
						str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;' + json_value[i].userDifineNo + " - "+  json_value[i].subName + "</option> ";
						break;
						case 2:
						str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].userDifineNo + " - "+ json_value[i].subName + "</option> ";
						break;

						case 3:
						str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].userDifineNo + " - "+ json_value[i].subName + "</option> ";
						break;

						case 4:
						str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].userDifineNo + " - "+ json_value[i].subName + "</option> ";
						break;

						//                            default :
					}

					//                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
					//                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
					}
					$("#subItemOf").html(str);
				}

				});
				//                    }
			}
			}
			;
			function getSub2Fell() {
			var option = document.getElementById("subItemOf").value;
			str = "<option value='" + option + "'>" + option + "</option> ";
			$("#subItemOf").html(str);
			//
			return;
			}
			;

			function blockSpecialChar(e){
			var k;
			document.all ? k = e.keyCode : k = e.which;
			var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
			//                        var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));

			if(test==false){
				$('#errorMsg').show();
				document.getElementById('errorMsg').innerHTML = 'Special Characters Not Allowed.';
				//                                            document.getElementById('errorMsg'). = 'This site Already Exst.';
				document.getElementById('errorMsg').style.color = "Red";
				//                                           $('#errorMsg').fadeOut('300000');
				$('#errorMsg').delay(1000).fadeOut();
			}
			return test;

			}

		</script>


		<!--*************************end of creating your amazing application!********************-->

		<div class="apnel-footer">
		<!--Footer-->
		</div><!-- /.box-footer-->

	</section><!-- /.content -->

</div> <!-- /.content-wrapper -->
