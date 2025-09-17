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

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

	<!-- content header -->
	<section class="content-header">

		<div class="col-sm-6 heading">
			<h1 style="">
				<i class="fa fa-map-marker fa-fw"></i> Update Site
			</h1>
		</div>
		<div class="col-sm-6 master-form-buttons">
			<span class="pull-right">
				<label for="remove"  class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</label>
				<label for="delete" class="btn delete-btn  pull-right"><i class="fa fa-trash"></i> Delete</label>
				<?php if($res[0]->active==1){?>
					<label for="inactive" class="btn inactive-btn pull-right"><i class="fa fa-ban"></i> Inactive</label>
				<?php }else{?>
					<label for="active" class="btn active-btn pull-right"><i class="fa fa-check"></i> Active Site</label>
				<?php } ?>
				<label for="update"  class="btn update-btn pull-right"><i class="fa fa-edit"></i> Update</label>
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
		<?php
			$foringKey_error_msg = $this->session->flashdata('foringKey_error_msg');
			if (!empty($foringKey_error_msg)) {
				?>
				<h5 class=" box-title col-sm-11">
				<div class="alert alert-danger information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
				<i class="fa fa-thumbs-o-down fa-fw"></i>
				<?php echo $this->session->flashdata('foringKey_error_msg'); ?>
				</div>
				</h5>
				<?php $this->session->set_flashdata("foringKey_error_msg", "");
			}
		?>

		<form class="validate-form form-horizontal" action="<?php echo base_url('Site_list_con/submitForm'); ?>" method="post">

			<input type="hidden"  value="<?php echo $res[0]->id; ?>" name="id" id="id">
			<input type="hidden" value="<?php echo $res[0]->siteName; ?>" name="old_name" id="old_name" >

			<div class="box box-primary col-sm-12">

				<div class="col-sm-6 p-0">

					<div class="row col-sm-12">

						<div class="form-group">
							<label for="Site" class="col-sm-3">Site Name <span style="color: red;">*</span></label>
							<div class="col-sm-9">
								<input type="text" onkeydown="return blockSpecialChar(event)" value="<?php echo $res[0]->realSiteName; ?>"  class="form-control" required="" name="name" id="name" placeholder="">
								<span id="errorMsg"></span>
								<?php echo form_error('name'); ?>
							</div>
						</div>


						<div class="form-group hide">
							<label for="Site" class="col-sm-3"><input type="checkbox" name="check" id="check" value="1" class="margin-right" onclick="if(this.checked==true){document.getElementById('sub').disabled=false;}else{document.getElementById('sub').disabled=true;}" <?php if($res[0]->sub=="N"){ }else{echo "checked";}?> /> Sub Site  </label>
							<div class="col-sm-9">
								<select id="sub" name="sub" class="form-control" <?php if($res[0]->sub=="N"){ echo "disabled";}?>   >
									<option value=""></option>
									<?php foreach($list as $row){ if($row->sub=="N"){?>
									<option value="<?php echo htmlentities($row->siteName,ENT_QUOTES); ?>"  <?php if(htmlentities($row->siteName,ENT_QUOTES)==htmlentities($res[0]->subOf,ENT_QUOTES)){echo "selected";} ?>><?php echo htmlentities($row->siteName,ENT_QUOTES); ?></option>
									<?php }} ?>
								</select>
								<span id="errorMsg"></span>
								<?php echo form_error('Sub name'); ?>
							</div>
						</div>

						<div class="form-group  ">
							<label for="telophone" class="col-sm-3">Telephone 
							</label>
							<div class="col-sm-9">
								<input type="tel" value="<?php echo $res[0]->phone; ?>"  class="form-control last" name="telophone" id="telophone" placeholder="" maxlength="10">
								<?php echo form_error('telophone'); ?>
							</div>
						</div>
						<div class="form-group  ">
							<label class="col-sm-3" for="fax">Fax No 
							</label>
							<div class="col-sm-9">
								<input type="text" class="form-control" name="fax" id="fax" placeholder="" value="<?php echo $res[0]->fax; ?>" maxlength="10">
							</div>
						</div>

						<div class="form-group  ">
							<label class="col-sm-3" for="email">Email 
							</label>
							<div class="col-sm-9">
								<input type="email" class="form-control" name="email" id="email" placeholder="" value="<?php echo $res[0]->email; ?>">
								<?php echo form_error('email'); ?>
							</div>
						</div>

						<div class="form-group last">
							<label class="col-sm-3" for="web">Web Site 
							</label>
							<div class="col-sm-9">
								<input type="text" class="form-control" name="web" id="web" placeholder="" value="<?php echo $res[0]->website; ?>">
								<?php echo form_error('web'); ?>
							</div>
						</div>
						
					</div>

				</div>

				<div class="col-sm-6 p-0">
					
					<div class="row">
					
						<div class="col-sm-12">

							<div class="form-group ">
								<label for="address" class="col-sm-3">
									Address
								</label>
								<div class="col-sm-9">
									<textarea id="address" name="address" class="form-control" placeholder="address" style="height:83px !important;"  ><?php echo $res[0]->address; ?></textarea>
									<?php echo form_error('address'); ?>
								</div>
							</div>
							<div class="form-group ">
							<label class="col-sm-3" for="svatNo">SVAT No 
							</label>
							<div class="col-sm-9">
								<input type="text" class="form-control" name="svatNo" id="svatNo" placeholder="" value="<?php echo $res[0]->svatno; ?>">
							</div>
						</div>

						<div class="form-group ">
							<label class="col-sm-3" for="vatNo">VAT No 
							</label>
							<div class="col-sm-9">
								<input type="text" class="form-control" name="vatNo" id="vatNo" placeholder="" value="<?php echo $res[0]->vatno; ?>">
							</div>
						</div>


						<div class="form-group last">
							<label class="col-sm-3" for="comment">Comment 
							</label>
							<div class="col-sm-9">
							<textarea id="comment" name="comment" class="form-control" placeholder="comment" style="height:83px !important;" ><?php echo $res[0]->comments; ?></textarea>
							</div>
						</div>

						</div>

					</div>

				</div>

			</div><!-- /.box-body -->

			<div class="box-footer hide hidden">

				<div class="col-sm-1 btn-toolbar"></div>

				<div class="col-sm-5 btn-toolbar">
					<!--<button type="submit" class="btn btn-default">Cancel</button>-->
					<button type="reset" id="remove" value="reset" name="reset" class="btn btn-warning pull-right btn-flat" ><i class="fa fa-refresh"></i> Reset </button>
					<button type="submit" id="delete" value="remove" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>
					<?php if($res[0]->active==1){?>
					<button type="button" id="inactive" value="inactive" name="inactive" class="btn btn-primary pull-right btn-flat" onclick="$('#errorModal').modal('show');"><i class="fa fa-ban"></i> Inactive</button>
					<?php }else{?>
					<button type="button" id="active" value="active" name="active" class="btn btn-primary pull-right btn-flat"  onclick="$('#errorModal2').modal('show');"><i class="fa fa-ban"></i> Active</button>
					<?php } ?>
					<button type="submit" id="update" value="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
				</div>

			</div><!-- /.box-footer -->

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
        <h4 class="modal-title">Inactive Site</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: left;">
        <p>Once the Site Inactive would not able to place any order. Are you sure you want to proceed.</p>
      </div>
      <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
		  <a href="<?php echo base_url();?>Site_list_con/inactiveForm/<?php echo $res[0]->id; ?>"><button type="button" class="btn btn-info">OK</button></a>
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
        <h4 class="modal-title">Active Site</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: left;">
        <p>Are you sure you want to move this Site to Active list?</p>
      </div>
      <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
		  <a href="<?php echo base_url();?>Site_list_con/activeForm/<?php echo $res[0]->id; ?>"><button type="button" class="btn btn-info">OK</button></a>
      </div>
    </div>

  </div>
</div>