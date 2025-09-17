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
				<i class="fa fa-map-marker fa-fw"></i> Update Account
			</h1>
		</div>

		<div class="col-sm-6 master-form-buttons">
			<span class="pull-right">
				<?php
					if(count($subOf)<1){
					?>	
						<label for="remove"  class="btn btn-warning pull-right last"><i class="fa fa-eraser"></i> Reset</label>

						<?php if($res[0]->active==1){?>
							<label for="inactive" class="btn pull-right inactive-btn"><i class="fa fa-ban"></i> Inactive</label>
						<?php }else{?>
							<label for="active" class="btn pull-right active-btn"><i class="fa fa-check"></i> Active Item</label>
						<?php } ?>

						<label for="delete" class="btn pull-right btn-danger"><i class="fa fa-trash"></i> Delete</label>
						<label for="update"  class="btn pull-right update-btn"><i class="fa fa-edit"></i> Update</label>
						
					<?php }else{ ?>
					This account used for sub accounts
					<?php } 
				?>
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
		<?php
          $error_msg = $this->session->flashdata('foringKey_error_msg');
          if (!empty($error_msg)) {
            ?>
            <h5 class=" box-title col-sm-11">
            <div class="alert alert-danger information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
              <i class="fa fa-thumbs-o-down fa-fw"></i>
              <?php echo $this->session->flashdata('foringKey_error_msg'); ?>
            </div>
            </h5>
            <?php
            $this->session->set_flashdata("foringKey_error_msg", "");
		}
		?>
        <!-- /message -->

		<form class="form-horizontal validate-form" action="<?php echo base_url('Chatof_account_controll/submitForm'); ?>" method="post">
         
        	<div class="box box-primary col-sm-10">
          
				<div class="col-sm-4 p-0">

					<div class="form-group col-sm-12">
						<!--<div class="_50" id="account_type">-->
						<label for="AccountType">Account Type <span style="color:red;" >*</span></label>
						<select  name="account_type" class="form-control" style="width: 100%"  required="" id="account_type" disabled=""  >
							<option></option>
							<option value="Income"<?php if($res[0]->accountType =='Income' ){
							echo 'selected';}?>>Income</option>
							<option value="Bank"<?php if( $res[0]->accountType =='Bank'){
							echo 'selected';}?>>Bank</option>
							<option value="Account Receivable"<?php if( $res[0]->accountType =='Account Receivable'){echo 'selected';} ?>>Account Receivable</option>
							<option value="Other Current Asset"<?php if( $res[0]->accountType =='Other Current Asset'){echo 'selected';} ?>>Other Current Asset</option>
							<option value="Fixed Asset"<?php if( $res[0]->accountType =='Fixed Asset'){echo 'selected';} ?>>Fixed Asset</option>
							<option value="Account Payable"<?php if( $res[0]->accountType =='Account Payable'){echo 'selected';} ?>>Account Payable</option>
							<option value="Other Current Liability"<?php if( $res[0]->accountType =='Other Current Liability'){echo 'selected';} ?>>Other Current Liability</option>
							<option value="Long Term Liability"<?php if( $res[0]->accountType =='Long Term Liability'){echo 'selected';} ?>>Long Term Liability</option>
							<option value="Equity"<?php if( $res[0]->accountType =='Equity'){echo 'selected';} ?>>Equity</option>
							<option value="Cost of Goods Sold"<?php if( $res[0]->accountType =='Cost of Goods Sold'){echo 'selected';} ?>>Cost Of Good Sold</option>
							<option value="Expense"<?php if( $res[0]->accountType =='Expense'){echo 'selected';} ?>>Expense</option>
							<option value="Other Expense"<?php if( $res[0]->accountType =='Other Expense'){echo 'selected';} ?>>Other Expense</option>
							<option value="Other Income"<?php if( $res[0]->accountType =='Other Income'){echo 'selected';} ?>>Other Income</option>
							<option value="Other Asset" <?php if( $res[0]->accountType =='Other Asset'){echo 'selected';} ?>>Other Asset</option>
						</select>
						<?php echo form_error('account_type'); ?>
					</div>
					
					<div class="form-group col-sm-12 <?php if($accval[0]->value!=1){echo "hide";}?>">
						<label for="no">Number &nbsp;<span style="color:red;" >*</span></label>
						<input type="text" class="form-control"  name="userDifineNo" value="<?php echo $res[0]->userDifineNo ; ?>" id="userDifineNo"  placeholder="number"    >
						<input type="hidden" class="form-control" name="no1" id="no1"  readonly="true" placeholder="no"  value="<?php echo $res[0]->id ; ?>"  <?php if($accval[0]->value==1){echo "required";}?>>
						<?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');    ?>
						<?php echo form_error('userDifineNo'); ?>
					</div>

					<div class="form-group col-sm-12">
						<label for="name">Account Name&nbsp;<span style="color:red;" >*</span></label>
						<input type="text" onkeydown="return blockSpecialChar(event)" class="form-control" value="<?php echo $res[0]->accountName;?>" name="name" id="name" placeholder="Account Name" onblur="checkExist()" readonly >
						<label class="col-sm-12"  id="lblErr" style="font-family:Segoe UI Light; font-weight: lighter; color:red ;"></label>
						<!--<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i>  sdff sd fsd fs dfgd</div>-->
						<?php // echo form_error('user_name', '<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');    ?>
						<span id="errorMsg"></span>
						<?php echo form_error('name'); ?>
					</div>

					<div class="form-group col-sm-12 last">
						<label for="subItemOf"><input type="checkbox" class="margin-right" id="chkSubItm" name="chkSubItm" value="check_box" <?php if ($res[0]->sub =='Y') echo 'checked="checked"'; ?> name="chkSubItm" onclick="cheak();setDataSubCombo_update()"  /> Sub Account Of</label>
						<select name="subItemOf" class="form-control" id="subItemOf" onblur="getSub2Fell()" onfocus="setDataSubCombo_update()" style="width: 100%" >
							<option></option>
							<option selected="true" value="<?php if (!empty($subAccount )){ echo $subAccount;}?>"><?php if (!empty($subAccount )){ echo $subAccount;}?></option>
						</select>
						<?php echo form_error('subItem', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>

				</div>

				<div class="col-sm-4 p-0">
					
					

					<div class="form-group col-sm-12">
						<!--<div class="_50" id="subItem">-->
						<label for="currency">Currency</label>
						<select name="currency" class="form-control" class="" id="currency" >
							<option></option>
							<?php foreach($currency as $list) {?>
								<option value="<?php echo $list->curanSymble; ?>" <?php if($res[0]->currency == $list->curanSymble) {echo 'selected';}?>><?php echo $list->curanSymble; ?></option>
								 <?php } ?>
							
						</select>
						<?php echo form_error('currency', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
						<!--</div>-->
					</div>

					<div  class="form-group col-sm-12 last">
						<label for="description">Description</label>
						<?php echo form_error('description'); ?>
						<textarea id="description" name="description" style="height:170px !important;" class="form-control" placeholder="Description" ><?php echo $res[0]->Description;?></textarea>
					</div>

				</div>

				<div class="col-sm-4 p-0">

					<div class="form-group col-sm-12" style="<?php if( $res[0]->accountType !='Bank'){ echo 'display:none';}?>" id="account_num">
						<label for="accountNum">Account Number&nbsp;<span style="color:red;" ></span></label>
						<input type="text" class="form-control" name="accountNum" id="accountNum" placeholder="Account Number" onblur="" value="<?php echo $res[0]->accountNum;?>" ><label class="col-sm-12"  id="lblErr" style="font-family:Segoe UI Light; font-weight: lighter; color:red ;"></label>
						<?php echo form_error('accountNum'); ?>
					</div>

					<div class="form-group col-sm-12" style="<?php if( $res[0]->accountType !='Bank'){ echo 'display:none';}?>" id="account_code">
						<label for="accCode">Account Code&nbsp;<span style="color:red;" ></span></label>
						<input type="text" class="form-control" style="width: 100%" name="accCode" id="accCode" placeholder="Account Code" value="<?php echo $res[0]->startingIdx;?>"  >
						<?php echo form_error('accCode'); ?>
					</div>

					<div class="form-group col-sm-12" style="<?php if( $res[0]->accountType !='Bank'){ echo 'display:none';}?>" id="accCode_div" >
						<label for="wcType">WC Type&nbsp;<span style="color:red;" ></span></label>
						<?php
						$wcTypes =   ['Write Cheque','Petty Cash'];
						?>

						<select id="wc_type" name="wc_type" class="form-control" style="width: 100%" <?php if( $res[0]->accountType =='Bank'){ echo 'required';}?> >

							<?php
								if(empty($res[0]->wc_type)){?>
								<option value=""></option>
									<?php
									foreach ($wcTypes as $rw){
										?>
									<option value="<?php echo $rw;?>"><?php echo $rw;?></option>
										<?php
									}
									?>

									<?php

								}else{
							?>
							<option value="<?php echo $res[0]->wc_type;?>"><?php echo $res[0]->wc_type;?></option>
							<?php } ?>
						</select>
						<?php echo form_error('accCode', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>

					<div class="form-group col-sm-12"  style="<?php if( $res[0]->accountType !='Bank'){ echo 'display:none';}?>"  id="accCode_div2">	
						<label for="bookName">Cheque Book</label>
						<select name="bookName" class="form-control" id="bookName" >
							<option value="<?php echo $res[0]->bookName;?>"><?php echo $res[0]->bookName;?></option>
							<?php
							foreach ($books as $row){
								?>
								<option value="<?php echo $row->bookName;?>" <?php if($res[0]->bookName==$row->bookName){echo "selected";}?>><?php echo $row->bookName;?></option>

							<?php } ?>
						</select>
						<?php echo form_error('bookName', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>

					<div class="form-group col-sm-12" style="<?php if( $res[0]->accountType !='Bank'){ echo 'display:none';}?>" id="accpay_div">
						<label for="bookName">Account Pay Type</label>
						<select name="accpayName" class="form-control" id="accpayName" style="width: 100%" >
						<option></option>
						<?php
						foreach ($accpay as $row){
							?>
							<option value="<?php echo $row;?>" <?php if($row == $res[0]->accpayName){echo 'selected';}?>><?php echo $row;?></option>

						<?php } ?>
						</select>
						<?php echo form_error('bookName', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
					</div>

				</div>

			</div><!-- /.box-body -->

			<div class="box-footer hidden hide">
				<div class="col-sm-1 btn-toolbar"></div>
				<div class="col-sm-7 btn-toolbar">
					<!--<button type="submit" class="btn btn-default">Cancel</button>-->
					<?php
					if(count($subOf)<1){
					?>

					<button type="reset" id="remove" value="remove" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no();"><i class="fa fa-refresh"></i> Reset </button>
					<button type="submit" id="delete" value="remove" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>
					<button type="submit" id="update" value="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
					<button class="btn btn-danger pull-left btn-flat" id="active" name="active" value="active" type="button" onclick="$('#errorModal2').modal('show');">
					<i class="fa fa-eraser"></i>
					Active
					</button>
					</button>
					<button class="btn btn-danger pull-left btn-flat" id="inactive" name="inactive" value="inactive" type="button" onclick="$('#errorModal').modal('show');">
					<i class="fa fa-eraser"></i>
					InActive
					</button>
					
					<!--<button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Submit</button>-->
					<?php }else{ ?>
					This account used for sub accounts
					<?php } ?>
				</div>
			</div>

		</form>

		<input type="text"hidden="true" id="test1" name="test1"  value="test1">

		<script>
$('#currency option:not(:selected)').attr('disabled', true);
window.onload = function () {
	
	setCurrency();

            }

			function setCurrency(){
				// alert(val);
				var val = document.getElementById('account_type').value;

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
                            currency_list    +=  "<option value='"+json_value[i]["curanSymble"]+"'>"+json_value[i]["curanSymble"]+"</option>";
                        }

                       document.getElementById('currency').innerHTML =   currency_list;
					   document.getElementById("currency").required         =   true

                       
                       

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
					//                    subItem.readOnly = false;
				} else {
					subItem.disabled = true;
					//                    subItem.readOnly = true;
				}

				}
				window.onload = function () {
				cheak();
			}


			function setDataSubCombo_update() {
				var sub = document.getElementById("subItemOf");
				var selectOne = document.getElementById("account_type");
				var cheak = document.getElementById("chkSubItm").checked;
				var AcName = document.getElementById("name").value;
				var Curr = document.getElementById("currency").value;
				//                alert(AcName + " " + Curr);
				var str = selectOne.options[selectOne.selectedIndex].text;
				//alert(cheak);
				if (str != '') {

					//                    if (sub !='') {
					$.ajax({
					url: '<?php echo base_url("Chatof_account_controll/getSubCmbData_update"); ?>',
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
						//                            alert('first ' +json_value.length);
						for (var i = 0; i < json_value.length; i++) {

						var value = json_value[i].subName2;
						//                                alert(value);
						words = value.split(":").length;
						//                                alert(words);
						//
						var count = parseFloat(words) - 1;
						var stri = '';
						//                                alert(count);
						//                                for (var i = 0; i < count; i++) {
						//                                    stri = stri +'n';
						////                                    stri = stri +'&nbsp; &nbsp; &nbsp; &nbsp;';
						//
						//                                }
						//                                alert(stri);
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
					//                    }// ends sub Combo Active
				}
			}
			
			function getSub2Fell() {
				var option = document.getElementById("subItemOf").value;
				str = "<option value='" + option + "'>" + option + "</option> ";
				$("#subItemOf").html(str);
				//
				return;
				}
			;

			function ss(){
				var s = '<option selected="true" value="<?php if (!empty($res[0]->subName2 )){ echo $res[0]->subName2;}?>"><?php if (!empty($res[0]->subName2 )){ echo $res[0]->subName2;}?></option>';
			}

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


<div id="errorModal" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">
    <!-- Modal content--> 
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Inactive Account</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: left;">
        <p>Once the Account Inactive would not able to place any order. Are you sure you want to proceed.</p>
      </div>
      <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
		  <a href="<?php echo base_url();?>Chatof_account_controll/Inactive_data/<?php echo $res[0]->id; ?>"><button type="button" class="btn btn-info">OK</button></a>
      </div>
    </div>

  </div>
</div> 

<div id="errorModal2" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Active Account</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: left;">
        <p>Are you sure you want to move this Account to Active list?</p>
      </div>
      <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
		  <a href="<?php echo base_url();?>Chatof_account_controll/Active_data/<?php echo $res[0]->id; ?>"><button type="button" class="btn btn-info">OK</button></a>
      </div>
    </div>

  </div>
</div>
