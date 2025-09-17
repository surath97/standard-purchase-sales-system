<?php 
	/* ***********
	*
	* created by SSD 2021/03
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
</style>

<!--<div id="processBar" class="col-sm-12"></div>-->
<div class="content-wrapper">

	<!-- content header -->
    <section class="content-header">

		<div class="col-sm-6 heading">
			<h1 style="">
				<i class="fa fa-map-marker fa-fw"></i> Payment Type
			</h1>
		</div>

		<div class="col-sm-6 master-form-buttons">
			<span class="pull-right">
				<label for="remove"  class="btn btn-warning pull-right last"><i class="fa fa-eraser"></i> Reset</label>
                <?php if($type=='update'){?>
                    <label for="delete" class="btn delete-btn  pull-right"><i class="fa fa-trash"></i> Delete</label>
				<label for="update"  class="btn update-btn pull-right"><i class="fa fa-edit"></i> Update</label>
				<?php //if($res[0]->active==1){?>
					<!-- <label for="inactive" class="btn inactive-btn pull-right"><i class="fa fa-ban"></i> Inactive</label> -->
				<?php //}else{?>
					<!-- <label for="active" class="btn active-btn pull-right"><i class="fa fa-check"></i> Active Site</label> -->
				<?php //} ?>
				<?php }else {?>
				<label for="sv_c" class="btn btn-success pull-right"><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
				<label for="sv_nw"  class="btn btn-info pull-right"><i class="fa fa-arrow-circle-up"></i> Save & New</label>
				<?php }?>
				
			</span>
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

		<form class="form-horizontal validate-form" action="<?php echo base_url('Payment_types_con/submitForm'); ?>" method="post">
			
			<div class="box box-primary col-sm-12">
            <?php if($type=='update'){?>
            <input type='hidden' value="<?php echo $res[0]->id;?>" name="id" id="id"/>
            <?php } ?>
				<div class="col-sm-6 p-0">

					<div class="row col-sm-12">
					
						<div class="form-group ">
							<label class="col-sm-3" for="typename">Type Name </label>
							<div class="col-sm-9">
								<input type="text" onkeydown="return blockSpecialChar(event)"  class="form-control" name="typename" id="typename" value="<?php if(!empty($res[0]->name)){echo $res[0]->name;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
								<span id="errorMsg"></span>
								<?php echo form_error('typename'); ?>
							</div>
						</div>

					</div>
				</div>

			<!--                            <div class="col-sm-6"></div>-->
			</div>

			<div class="box-footer hide hidden">
				<div class="col-sm-6 btn-toolbar">
					<!--<button type="submit" class="btn btn-default">Cancel</button>-->
					<button type="reset" id="remove" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
					<button type="submit" id="sv_c" value="submit" name="submit" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
					<button type="submit" id="sv_nw" value="save_new" name="save_new" class="btn btn-info pull-right "><i class="fa fa-arrow-circle-up"></i> Save & new</button>
				</div>

                <div class="col-sm-5 btn-toolbar">
					<!--<button type="submit" class="btn btn-default">Cancel</button>-->
					<button type="submit" id="delete" value="remove" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>
					<?php //if($res[0]->active==1){?>
					<!-- <button type="submit" id="inactive" value="inactive" name="inactive" class="btn btn-primary pull-right btn-flat"><i class="fa fa-ban"></i> Inactive</button> -->
					<?php //}else{?>
					<!-- <button type="submit" id="active" value="active" name="active" class="btn btn-primary pull-right btn-flat"><i class="fa fa-ban"></i> Active</button> -->
					<?php //} ?>
					<button type="submit" id="update" value="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
				</div>
			</div>

		</form>

		<script>
			$(document).ready(function () {
				$("input, textarea, select").click(
				function () {
					$(this).siblings('.validation_errors').remove('');
					$(this).parent().siblings('.validation_errors').remove('');
				}
				);
			});

			function load_this_area(this_element) {
				//                    var id_areaList = $(this_element).closest('tr').find("td:first").html();
				var id_areaList = $(this_element).closest('tr').find(':nth-child(1)').html();
				var name = $(this_element).closest('tr').find(':nth-child(2)').html();
				var description = $(this_element).closest('tr').find(':nth-child(3)').html();
				var status = $(this_element).closest('tr').find(':nth-child(4)').html();
				//                    alert (id_areaList +' - '+ name+' - '+description +' - '+status );

				$('#id_areaList').val(id_areaList);
				$('#name').val(name);
				$('#description').val(description);
			}

			function checkSiteAlreda_exist() {
				var site = document.getElementById('shipVia').value;
				if (site != '') {
				$.ajax({
					url: '<?php echo base_url("Site_list_con/checkSiteAlreda_exist"); ?>',
					type: 'POST',
					data: {
					"site": site,
					},
					success: function (data) {
					if (data == 'site Not Exist') {
						document.getElementById('errorMsg').innerHTML = '';
					} else {
						document.getElementById('errorMsg').innerHTML = 'This name already exst.';
						//                                            document.getElementById('errorMsg'). = 'This site Already Exst.';
						document.getElementById('errorMsg').style.color = "Red";
					}
					//                                        var json_value = JSON.parse(data);
					//                                        document.getElementById('address').value = json_value[0][0]['address'];
					//                                        document.getElementById('currency').value = json_value[1][0]['carancy'];
					//                                        document.getElementById('rate').value = json_value[1][0]['rate'];
					}
				});
				}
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

				//                         $('input[type=text][name=name]').tooltip({
				//                            placement: "bottom",
				//                            trigger: "hover"
				//                        });
		</script>

		<div class="apnel-footer">
		<!--Footer-->
		</div><!-- /.box-footer-->

    </section><!-- /.content -->

  </div> <!-- /.content-wrapper -->
