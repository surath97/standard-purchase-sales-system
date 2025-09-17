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
        padding: 15px 0px 15px 0px;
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
        margin-bottom : 15px;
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
	.update-btn {
    background-color: #605ca8 !important;
    font-size: 14px !important;
    color: #FFF !important;
	}
	.delete-btn {
		background-color: #dd4b39;
		border-color: #d73925;
		color: #FFF !important;
		font-size: 14px !important;
	}
</style>

<!--<div id="processBar" class="col-sm-12"></div>-->
<div class="content-wrapper">

	<!-- content header -->
    <section class="content-header">

		<div class="col-sm-6 heading">
			<h1 style="">
				<i class="fa fa-map-marker fa-fw"></i> Supplementary Estimate
			</h1>
		</div>

		
		
    </section>
	<!-- /content header -->

	<!-- Main content -->
	<section class="content">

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

        <form id="invoice" class="form-horizontal " autocomplete="off" action="<?php echo base_url('customer_controll/Supplementary_estimate_controll/SEsubmitForm'); ?>" method="post">
			
			<div class="box box-primary col-sm-12">
            <?php if($type=='update'){?>
            <input type='hidden' value="<?php echo $res[0]->ID;?>" name="id" id="id"/>
            <?php } ?>
				<div class="col-sm-6 p-0">

					<div class="row col-sm-12">
					
						<div class="form-group ">
                        <label for="cusName" class="col-sm-4 ">Customer Name&nbsp;<span
                                        style="color:red;">*</span> </label>
							<div class="col-sm-8">
                            <select name="cusName" id="cusName" required="" class="form-control selectize"
                            onchange="getCustomerOtherDetails()">
                                    <option></option>
                                    <?php
                                    foreach ($getEstimateDetails as $list) {
                                        ?>
                                        <option
                                            value="<?php echo $list->cusName; ?>"><?php echo $list->cusName; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('venName'); ?>
							</div>
						</div>

					</div>
					<div class="row col-sm-12">
					
						<div class="form-group ">
							<label class="col-sm-4" for="serialNo">Estimate No</label>
							<div class="col-sm-8">
                            <select name="serialNo" id="serialNo" required="" class="form-control selectize"
                            onchange="createSupEstNo()">
                                    <option></option>
                                    
                                    <option value="">create new</option>
                                        
                                </select>
                                <?php echo form_error('serialNo'); ?>
                            <!-- <input type="text" class="form-control form-control-custom" name="serialNo" id="serialNo" >
								<span id="errorMsg"></span> -->
								<?php //echo form_error('serialNo'); ?>
							</div>
						</div>

					</div>
					<div class="row col-sm-12">
					
						<div class="form-group ">
							<label class="col-sm-4" for="sup_est_no">Supplementary Estimate No </label>
							<div class="col-sm-8">
                            <input type="text" class="form-control form-control-custom" name="sup_est_no" id="sup_est_no">
								<span id="errorMsg"></span>
								<?php echo form_error('sup_est_no'); ?>
							</div>
						</div>

					</div>

                    <div class="col-sm-12 master-form-buttons">
			            <span class="pull-right">
				
                            <button type="submit" value="sv_c" name="save_close"
                                        onclick="document.getElementById('invoice').target = ''"
                                        class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up"
                                                                                style="position: static"></i> Process
                                </button>
			
				
			</span>
		</div>
					
				</div>

			<!--                            <div class="col-sm-6"></div>-->
			</div>
            


            </form>
            <script>
            //=============== customer serial number get function created by Udesh ================//
            function getCustomerOtherDetails() {
                    // var date = document.getElementById("date").value;
                    if ( $("#cusName :selected").text() !== '') {
                        var cusName = document.getElementById('cusName').value;
                        console.log(cusName);
                        //   var currncy= document.getElementById('currency').value;
                        //   $currncy = $this->input->post('currncy');
                        //   alert(user);
                        
                        $.ajax({
                            url: '<?php echo base_url("customer_controll/Supplementary_estimate_controll/getCustomerOtherDetails"); ?>',
                            type: 'POST',
                            data: {
                                "cusName": cusName,
                            //  "currncy":currncy,
                            },
                            success: function (data) {
                                $('#serialNo').empty();
                                var json_value = JSON.parse(data);
                                    console.log(json_value);
                                    for(var i=0; i<json_value.length; i++) {
                                        serialNo.innerHTML = serialNo.innerHTML +
                                       
                                    '<option value="' + json_value[i]['serialNo'] + '">' + json_value[i]['serialNo'] + '</option>';

                                        // $('#serialNo').val(json_value[i]['serialNo']);
                                    }
                                    $('#serialNo').trigger('change');

                                refreshAllSelect();
                            }
                        });
//                    getRate();
                    }
                }
                //=============== supplimentary estimate auto generate number get function created by Udesh ================//
                function createSupEstNo(){

                    if( $("#serialNo :selected").text() !== '') {
                        var serialNo = document.getElementById('serialNo').value;
                        // console.log(serialNo);
                        $.ajax({
                            url: '<?php echo base_url("customer_controll/Supplementary_estimate_controll/createSupEstNo"); ?>',
                            type: 'POST',
                            data: {
                                "serialNo": serialNo,
                            //  "currncy":currncy,
                            },
                        success: function (data) {
                            // alert(data);
                            var json_value = JSON.parse(data);
                             console.log(json_value);
                            // var int_json_value_main = parseInt(json_value[0].est_no);
                            if ($(json_value).length > 0) {
                                var int_json_value_sup = parseInt(json_value[0].sup_est_no);
                                var sup_no_new= int_json_value_sup + 1;                                
                                // console.log(json_value[0].est_no,int_json_value_sup + 1);
                                $('#sup_est_no').val(json_value[0].est_no+'.'+sup_no_new );
                            }
                            else {
                                // console.log('json_value');
                                var int_json_value_sup = 0
                                var sup_no_new= int_json_value_sup + 1;
                                $('#sup_est_no').val($('#serialNo').val()+'.'+sup_no_new );
                            }
                            
                                // console.log(json_value);
                               
                               

                            // refreshAllSelect();
                        }
                        });
                    }
                }
            </script>

		

		<div class="apnel-footer">
		<!--Footer-->
		</div><!-- /.box-footer-->

    </section><!-- /.content -->

  </div> <!-- /.content-wrapper -->
