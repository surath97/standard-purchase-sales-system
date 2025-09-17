


<?php
	/*
	* Recoded by Lahiru Attanayaka.
	* March 08,2016
	*
	****/
?>

<style>
	.switch {
	position: relative;
	display: inline-block;
	width: 60px;
	height: 34px;
	}

	.switch input {display:none;}

	.slider {
	position: absolute;
	cursor: pointer;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background-color: #ccc;
	-webkit-transition: .4s;
	transition: .4s;
	}

	.slider:before {
	position: absolute;
	content: "";
	height: 26px;
	width: 26px;
	left: 4px;
	bottom: 4px;
	background-color: white;
	-webkit-transition: .4s;
	transition: .4s;
	}

	input:checked + .slider {
	background-color: #21f39a;
	}

	input:focus + .slider {
	box-shadow: 0 0 1px #21f39a;
	}

	input:checked + .slider:before {
	-webkit-transform: translateX(26px);
	-ms-transform: translateX(26px);
	transform: translateX(26px);
	}

	/* Rounded sliders */
	.slider.round {
	border-radius: 34px;
	}

	.slider.round:before {
	border-radius: 50%;
	}
</style>
<style>
	.nav-pills{
		/* border-top:1px solid #337ab7; */
		border-top:none;
	}
	.nav-pills li a:hover{
		background-color:#337ab7;
		color:#FFF;
	}
	.nav-pills2{
		border-top:1px solid #337ab7;
		border-bottom:1px solid #337ab7;
	}
</style>


<?php 
	/* ***********
	*
	* redesigned by MHP 2021/03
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


<script>
	$( document ).ready(function() {
        
        <?php if( $form == 'service'){ ?>
            document.getElementById('btn-group-1').style='display: block;';
		    var tabID = "1";
        <?php } ?>

        <?php if( $form == 'inventory'){  ?>
            document.getElementById('btn-group-2').style='display: block;';
		    var tabID = "2";
        <?php } ?>

        <?php if( $form == 'non_inventory'){  ?>
            document.getElementById('btn-group-3').style='display: block;';
		    var tabID = "3";
        <?php } ?>

        $('.itemCodeError').hide();
        $('#rate1,#rate2,#rate3,#reOrder_pointMin1,#reOrder_pointMin2,#reOrder_pointMax1,#reOrder_pointMax2').keypress(function (key) {
            //alert(key.charCode);
            if (key.charCode == 46 || key.charCode == 0) {
            return true;
            } else if (key.charCode < 48 || key.charCode > 57)
            return false;

        });
	});
</script>

<div class="content-wrapper">

	<!-- Content Header (Page header) -->
	<section class="content-header">
		<div class="col-sm-6 heading">
			<h1>
			<i class="fa   fa-pencil-square  fa-fw"></i> Create Item..
			<!--<small>it all starts here</small>-->
			</h1>
		</div>

        <div class="col-sm-6 master-form-buttons">
            <span id="btn-group-1" class="pull-right" style="display: <?php if( $form == 'service'){ echo "block";}else{echo "none";}?>;">
				<label  for="remove1" class="btn btn-warning pull-right last"><i class="fa fa-eraser"></i> Reset</label>
				<label  for="sv_c1"  class="btn pull-right btn-success"><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
				<label  for="sv_nw1"  class="btn pull-right btn-info"><i class="fa fa-arrow-circle-up"></i> Save & New</label>
			</span>
			<span id="btn-group-2" class="pull-right" style="display: <?php if( $form == 'inventory'){ echo "block";}else{echo "none";}?>;">
				<label  for="remove2" class="btn btn-warning pull-right last"><i class="fa fa-eraser"></i> Reset</label>
				<label  for="sv_c2"  class="btn pull-right btn-success"><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
				<label  for="sv_nw2"  class="btn pull-right btn-info"><i class="fa fa-arrow-circle-up"></i> Save & New</label>
			</span>
			<span id="btn-group-3" class="pull-right" style="display: <?php if( $form == 'non_inventory'){ echo "block";}else{echo "none";}?>;">
				<label  for="remove3" class="btn btn-warning pull-right last"><i class="fa fa-eraser"></i> Reset</label>
				<label  for="sv_c3"  class="btn pull-right btn-success"><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
				<label  for="sv_nw3"  class="btn pull-right btn-info"><i class="fa fa-arrow-circle-up"></i> Save & New</label>
			</span>
        </div>
	</section>

	<!-- Main content -->
	<section class="content">

		<div class="box box-primary col-sm-12">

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

      
          	

			<ul style=" width: 102%; margin-left: 0px;" class="nav nav-pills">

				<li style="background: rgb(248, 248, 248) none repeat scroll 0% 0%;"
					class="<?php if( $form== 'service'){ echo "active";}?>"
                    onclick="this.tabID='1';changeTab(this.tabID);" >
					<a data-toggle="tab" href="#service">Service</a>
				</li>

				<li style="background: rgb(248, 248, 248) none repeat scroll 0% 0%;"
					class="<?php if( $form== 'inventory'){ echo "active";}?>" 
                    onclick="this.tabID='2';changeTab(this.tabID);">
					<a data-toggle="tab" href="#itemInfo">Inventory </a>
				</li>

				<li style="background: rgb(248, 248, 248) none repeat scroll 0% 0%;"
					class="<?php if( $form== 'non_inventory'){ echo "active";}?> hidden" 
                    onclick="this.tabID='3';changeTab(this.tabID);">
					<a data-toggle="tab" href="#non_inventory ">Non-Inventory</a>
				</li>
				
				<li style="background: rgb(248, 248, 248) none repeat scroll 0% 0%;"
					class="<?php if( $form== 'assemble'){ echo "active";}?> hidden" >
					<a data-toggle="tab" href="#assemble">Assemble</a>
				</li>
				
				<li style="background: rgb(248, 248, 248) none repeat scroll 0% 0%;"
					class="<?php if( $form== 'discount'){ echo "active";}?> hidden" >
					<a data-toggle="tab" href="#discount">Discount</a>
				</li>
			
			</ul>

            <div class="tab-content">

                <div id="service" class="tab-pane fade in <?php if( $form== 'service'){ echo "active";}?>">

                    <div class="box col-sm-10 well" style="border:none;box-shadow:none;padding-bottom:0px;">
                    
                        <h5 style="margin-bottom:20px;margin-top:0px;">Use for services you charge for or purchase, like specialized labor, consulting hours or professional fees  </h5>

                        <!-- form start -->
                        <form class="form-horizontal validate-form row" action="<?php echo base_url('Item_List_Controll/submitForm_service'); ?>" method="post" onsubmit="return checkItemValidations()">

                            <div class="col-sm-6">

                                <div class="form-group">
                                    <label for="name" class="col-sm-4 ">Item Name / Number &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialChar(event)" class="form-control" name="name" id="name1" placeholder="Service name" required onblur="checkItemName(this.id)">
                                        <?php if($form == 'service'){ echo form_error('name');} ?>
                                        <span id="errorMsg"></span>
                                        <span class='itemCodeError' id="itemCodeError_name1" style="color:red; font-weight: bold" >Item Name / Number  already exist</span>
                                    </div>
                                </div>

                                <div class="form-group hide">
                                    <label for="subItemOf" class="col-sm-4 "><input type="checkbox" id="check_box1" name="check_box1" value="check"  class="margin-right" onchange="checkSubItem(1)" onblur="//enableSubItem()" /> Sub Item Of </label>
                                    <div class="col-sm-8">
                                        <select name="subItemOf1" class="form-control selectize" class="required" id="subItemOf1" disabled="true"  onblur="//getSub2Fell()" onfocus="//setDataSubComboWithSpace('Service')" style="width:100%">
                                            <option value="">-- Select --</option>
                                            <?php foreach($service as $data) {?>
                                            <option value="<?php echo $data->id;?>"><?php echo htmlentities($data->itemName);?></option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <?php echo form_error('subItem', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group last">
                                    <label for="desc" class="col-sm-4 ">Description </label>

                                    <div class=" col-sm-8">
                                    <textarea class="form-control col-sm-8" style="//width:300px;" id="desc" name="desc" placeholder="Description"></textarea>
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-6">

                                <div class="form-group">
                                    <label for="rate" class="col-sm-4 ">Rate &nbsp; </label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" name="rate" id="rate1" placeholder="Rate" style="text-align: right" min="0">
                                    <?php echo form_error('rate'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="acc" class="col-sm-4 ">Account &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">

                                        <select class="form-control" name="acc" id="account1" style="width:100%">
                                            <?php $l=0;  foreach($asset as $acc) {?>
                                            <option value="<?php echo $acc->subName2;?>" <?php if($acc->subName2==$this->companyInfo['sales_item']) {echo "selected";$l=1;}?>><?php echo  $acc->userDifineNo." - ".$acc->subName2;?></option>
                                            <?php }?>
                                        </select>
                                        <?php if($form == 'service'){echo form_error('acc');} ?>
                                    </div>
                                </div>

                            </div>
                        
                            <div class="col-sm-6- btn-toolbar hidden">

                                <button type="reset" value="remove" id="remove1" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no(1);"><i class="fa fa-refresh"></i> Reset </button>
                                <button type="submit" value="submit" id="sv_c1" name="submit" class="btn btn-success pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <button type="submit" value="sv_new" id="sv_nw1" name="sv_new" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & New</button>

                            </div>
                            
                        </form>

                    </div>

                </div>

                <div id="itemInfo" class="tab-pane fade in <?php if( $form== 'inventory'){ echo "active";}?>">
                
                    <div class="box col-sm-10 well" style="border:none;box-shadow:none;padding-bottom:0px;">

                        <form class="form-horizontal validate-form" enctype="multipart/form-data" action="<?php echo base_url('Item_List_Controll/submitForm_Inventory'); ?>" method="post" onsubmit="return checkItemValidations()">
                            
                            <input type="hidden" class="form-control" name="id_loan_application_form" id="id_loan_application_form" >
                            <?php echo form_error('id_loan_application_form', '<div class="alert alert-warning validation_errors col-sm-12" style="border: 1px solid #CC0033; padding: 10px 20px; border-radius: 10px;font-size:14px">', '</div>'); ?>
                            
                            <div class="row">


                                <div class="col-sm-6 card-left">

                                    <div class="form-group">
                                        <label for="name" class="col-sm-4 ">Item Name / Number &nbsp; <span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" onkeydown="return blockSpecialChar(event)" class="form-control"  name="name" id="name2" placeholder="item name"  onblur="checkItemName(this.id)" required >
                                            <?php if($form == 'inventory'){ echo form_error('name');} ?>
                                            <span id="errorMsg1"></span>
                                            <span class='itemCodeError' id="itemCodeError_name2" style="color:red; font-weight: bold" >Item Name / Number  already exist</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <!-- <label for="Code" class="col-sm-4 ">Manufacture's part Number &nbsp; -->
                                        <label for="Code" class="col-sm-4 ">Barcode &nbsp;
                                        <!--<span style="color:red;" >*</span>-->
                                        </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="code" id="code" placeholder="item code">
                                            <?php if($form == 'inventory'){ echo form_error('code'); } ?>
                                        </div>
                                    </div>

                                    <div class="form-group hide">
                                        <!--<div class="_50" id="subItem">-->
                                        <label for="subItemOf" class="col-sm-4 "><input type="checkbox" id="check_box2" name="check_box2" value="check"  onchange="checkSubItem(2)" onblur="//enableSubItem()" /> Sub Item Of </label>
                                        <div class="col-sm-8">
                                            <select name="subItemOf2" class="form-control" class="required" id="subItemOf2" disabled="true"  onblur="//getSub2Fell()" onfocus="//setDataSubComboWithSpace()" style="width:100%">
                                                <option value="">-- Select --</option>
                                                <?php foreach($Inventory as $data) {?>
                                                <option value="<?php echo $data->id;?>"><?php echo htmlentities($data->itemName);?></option>
                                                <?php } ?>

                                            </select>
                                        </div>
                                        <?php if($form == 'inventory'){ echo form_error('subItem', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); } ?>
                                        <!--</div>-->
                                    </div>

                                    <?php
                                        $sql = $this->db->query("SELECT * FROM preferences_unitlist");
                                        $result = $sql->result();
                                        if (isset($result[0]->unit_list)) {
                                            if (count($result) < 1 OR $result[0]->unit_list == "F") {
                                    ?>

                                    <div  class="form-group" id="uniOfMesur">
                                        <label for="unitOf_Messure" id="Unit_Of_Measure" class="col-sm-4 ">Unit</label>
                                        <div class="col-sm-8">
                                            <select name="Unit_Of_Measure" class="form-control" id="Unit_Of_Measure" style="width:100%">
                                                <option></option>
                                                <?PHP
                                                foreach ($unit2 as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
                                                <?PHP
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>

                                    <?php }else{?>

                                    <div  class="form-group" id="uniOfMesur">
                                        <label for="unitOf_Messure" id="Unit_Of_Measure" class="col-sm-4 ">Unit Of Measure</label>
                                        <div class="col-sm-8">
                                            <select name="Unit_Of_Measure" class="form-control" id="Unit_Of_Measure" style="width:100%">
                                                <option></option>
                                                <?PHP
                                                foreach ($unit as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->unit_name ?>"><?PHP echo $row->unit_name ?></option>
                                                <?PHP
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>

                                    <?php }   }   ?>

                                    <div  class="form-group" id="dvSite">
                                        <label for="site1" id="site1" class="col-sm-4 ">Site</label>
                                        <div class="col-sm-8">
                                            <select name="site" class="form-control" id="site" style="width:100%">
                                            <option></option>
                                            <?PHP
                                            foreach ($site as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                <?PHP
                                            }
                                            ?>


                                            </select>
                                        </div>
                                    </div>

                                    <div  class="form-group hide" id="dvClass">
                                        <label for="class11" id="class11" class="col-sm-4 ">Class</label>
                                        <div class="col-sm-8">
                                            <select name="class1" class="form-control" id="class1" style="width:100%">
                                            <option></option>
                                            <?PHP
                                            foreach ($class as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                <?PHP
                                            }
                                            ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div  class="form-group hide" id="">
                                        <label for="itemCat" id="itemCatDiv" class="col-sm-4 ">Item Category</label>
                                        <div class="col-sm-8">
                                            <select name="catName" class="form-control" id="catName" style="width:100%">
                                            <option></option>
                                            <?PHP
                                            foreach ($item_cat as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->catName ?>"><?PHP echo $row->catName ?></option>
                                                <?PHP
                                            }
                                            ?>
                                            </select>
                                        </div>
                                    </div>

                                    <?php if($this->serialTracking){?>

                                    <div class="form-group">
                                        <label class="col-sm-4 ">Serialized</label>
                                        <div class="col-sm-8">
                                            <label class="switch " >
                                                <input type="checkbox" name="serialized" value="1"/>
                                                <div class="slider round"></div>
                                            </label>
                                        </div>
                                    </div>

                                    <?php } ?>

                                </div>

                                <div class="col-sm-6 card-right">

                                    <div class="panel panel-primary ">
                                        <!--<div class="col-sm-6">-->

                                        <div class="panel-heading " id="purInfo"><h4->Item Image</h4-></div>

                                        <div class="panel-body">

                                            <div class="row">

                                                <div class="box  pull-left p-0" style="margin-left: 15px;width: 150px;height: 150px;">
                                                    <img id="previewHolder" src="<?php //echo base_url('assets/img/items_img_default.png')?>" alt=" " width="150px" height="150px"/>
                                                </div>

                                                <div class="col-sm-7">
                                                    Note:
                                                    <ul>
                                                        <li>You can upload- images only (jpeg,jpg).</li>
                                                        <li>Image should be less than 5MB in size.</li>
                                                    </ul>
                                                </div>

                                            </div>

                                            <div class="form-group " style="margin-left: 0;margin-bottom:40px;">
                                                <input type="file" style="padding: 0; margin-top:15px;" name="filePhoto" value="" id="filePhoto" class=" btn required borrowerImageFile" data-errormsg="PhotoUploadErrorMsg" />
                                                <a style="padding: 0; margin-top:15px;color: red;"class="btn"onclick="clearimg()">Remove</a>
                                            </div>

                                        </div>
                                            <!--</div>-->
                                    </div>

                                </div>

                            </div>
                            
                            <div class="row">

                                <div class="col-sm-6 card-left">

                                    <div class="panel panel-primary ">
                                            
                                        <!--<div class="col-sm-6">-->
                                        <div class="panel-heading " id="purInfo"><h4->Purchases Informations</h4-></div>

                                        <div class="panel-body">

                                            <div  class="form-group">
                                                <label for="description" class="col-sm-4 ">Description</label>
                                                <div class="col-sm-8">
                                                    <textarea id="PurDescription" name="PurDescription" class="form-control" placeholder="Description" onblur="copyDescription()"></textarea>
                                                </div>
                                            </div>


                                            <div class="form-group" id="dvCost">
                                                <label for="cost" class="col-sm-4 ">Cost &nbsp; <span style="color:red;" >*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="number" class="text-right form-control" onblur="accounts(this);" name="percost" id="percost" placeholder="" required min="0">
                                                    <?php if($form == 'inventory'){ echo form_error('cost');} ?>
                                                </div>
                                            </div>

                                            <div  class="form-group last" id="prefVen">
                                                <label for="purVendr" id="parentAccount" class="col-sm-4 ">Preferred Vendor</label>
                                                <div class="col-sm-8">
                                                    <select name="purVendr" class="form-control" id="purVendr" style="width:100%">
                                                        <option></option>
                                                        <?PHP
                                                        foreach ($vender as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->venderName ?>"><?PHP echo $row->venderName ?></option>
                                                        <?PHP
                                                        }
                                                        ?>

                                                    </select>
                                                </div>
                                            </div>


                                        </div>

                                    </div>

                                </div>

                                <div class="col-sm-6 card-right" >

                                    <div class="panel panel-primary ">

                                        <div class="panel-heading" id="sales_info"><h4->Sales Informations</h4-></div>

                                        <div class="panel-body" >

                                            <div  class="form-group">
                                                <label for="description" class="col-sm-4 ">Description</label>
                                                <div class="col-sm-8">
                                                    <textarea id="saledescription" name="saledescription" class="form-control" placeholder="Description" ></textarea>
                                                </div>
                                            </div>


                                            <!--                                                    <div class="form-group">
                                                <label for="a" class="col-sm-4 "> &nbsp; <span </label>
                                                <div class="col-sm-8">

                                            </div>
                                            </div>End Space-->

                                            <div class="form-group" style="margin-bottom:55px;">
                                                <label for="salePrice" class="col-sm-4 ">Sale Price
                                                    <!--&nbsp; <span style="color:reSale Price;" >*</span>-->
                                                </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="text-right form-control" name="SalePrice" onblur="accounts(this);" id="SalePrice" placeholder="sale price" min="0">
                                                    <?php if($form == 'inventory'){ echo form_error('SalePrice'); } ?>
                                                </div>
                                            </div>

                                            <!--                                                    <div  class="form-group">
                                                <label for="discountCode" id="discountco" class="col-sm-4 ">Discount Code</label>
                                                <div class="col-sm-8">
                                                <select name="saledescountCODE" class="form-control" id="saledescountCODE">
                                                <option></option>


                                                    </select>
                                                    </div>
                                                </div>

                                                    <div  class="form-group">
                                                    <label for="taxCode" id="taxCode" class="col-sm-4 ">Tax Code</label>
                                                    <div class="col-sm-8">
                                                    <select name="taxCode" class="form-control" id="taxCode">
                                                    <option></option>


                                                    </select>
                                                </div>
                                                </div> -->



                                                    <!--                                                    <div  class="form-group">
                                                    <label for="description" class="col-sm-4 ">Description</label>
                                                    <div class="col-sm-8">
                                                    <textarea id="description" name="description" class="form-control" placeholder="Description" ></textarea>
                                                </div>
                                            </div>-->




                                        </div>
                                        <!--</div>-->

                                    </div>

                                </div>

                                        
                            </div>

                            <div class="row">

								<div class="col-sm-6 card-left hide">

									<div class="panel panel-primary " >

                                        <div class="panel-heading" id="inventory"><h4->Inventory Informations</h4-></div>

                                        <div class="panel-body">

                                            <div class="form-group">
                                                <label for="onhand" class="col-sm-5 ">On Hand
                                                    <!--&nbsp; <span style="color:red;" >*</span>-->
                                                </label>
                                                <div class="col-sm-7 pull-right">
                                                    <input type="text" style="text-align: right" class="form-control" name="onhand" id="onhand" placeholder="Items on hand " readonly>
                                                    <?php if($form == 'inventory'){ echo form_error('onhand');} ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="reOrderMin" class="col-sm-5 ">ReOrder Point(Min) </label>
                                                <div class="col-sm-7 pull-right">
                                                    <input type="text" style="text-align: right" class="form-control" name="reOrder_pointMin" id="reOrder_pointMin1" placeholder="reOrder point" onblur="checkReOrder();">
                                                    <?php if($form == 'inventory'){ echo form_error('reOrder_pointMin');} ?>
                                                </div>
                                            </div>

                                            <div class="form-group last">
                                                <label for="reOrderMax" class="col-sm-5 ">ReOrder Point(Max)</label>
                                                <div class="col-sm-7 pull-right">
                                                    <input type="text" style="text-align: right" class="form-control" name="reOrder_pointMax" id="reOrder_pointMax1" placeholder="reOrder point"  onblur="checkReOrder();">
                                                    <?php if($form == 'inventory'){ echo form_error('reOrder_pointMax');} ?>
                                                </div>
                                            </div>

                                        </div>
                                        <!--</div>-->

                                    </div>

                                </div>

                                <script>
                                    function checkReOrder() {
                                        // alert('asdas');
                                        var r1  =   $("#reOrder_pointMin1").val();
                                        var r2  =   $("#reOrder_pointMax1").val();

                                        r1      =    parseFloat(r1.replace(/[^0-9-.]/g, ''));
                                        r2      =    parseFloat(r2.replace(/[^0-9-.]/g, ''));
                                        if(r1==0 && r2==0){
                                        //                                                    alert('ok')
                                        return true;
                                        }
                                        else if(r1>r2){
                                        alert("Minimum reorder level need to be lower than maximum reorder level");
                                        document.getElementById('reOrder_pointMax1').value='';
                                        document.getElementById('reOrder_pointMin1').value='';
                                        return false;
                                        }else{
                                        return true;
                                        }
                                        //                                                if((r1>r2) && r2!=0 && r1!=0){
                                        //                                                    alert("Minimum reorder level need to be lower than maximum reorder level");
                                        //
                                        //                                                }
                                    }
                                </script>

                                <div class="col-sm-6 card-right ">

                                    <div class="panel panel-primary "  >

                                        <!--<div class="col-sm-6">-->
                                        <div id="Account"  class="panel-heading"><h4->Account Informations</h4-></div>

                                        <div class="panel-body">

                                            <div  class="form-group">
                                                <label for="AssetAccount" id="parentAccount" class="col-sm-4 ">Asset Account
                                                    &nbsp; <span style="color:red;" >*</span>
                                                </label>
                                                <div class="col-sm-8">
                                                    <select name="assetAccount" required="" class="form-control selectize" id="assetAccount" onfocus="//setChartOfAccount()"  style="width:100%">

                                                    <?php foreach($assets_1 as $data){?>
                                                        <option   <?php if($data->subName2==$this->companyInfo['inventory_item']) {echo "selected";}?>  value="<?php echo $data->subName2;?>"><?php echo $data->userDifineNo." - ".$data->subName2;?></option>
                                                    <?php }?>
                                                    </select>
                                                    <?php if($form == 'inventory'){ echo form_error('assetAccount');} ?>
                                                </div>
                                            </div>

                                            <div  class="form-group" id="costAcc">
                                                <label for="costAcc" id="parentAccount" class="col-sm-4 ">COGS Account
                                                    &nbsp; <span style="color:red;" >*</span>
                                                </label>
                                                <div class="col-sm-8">
                                                    <select name="costAccount" class="form-control selectize" required="" id="costAccount" onfocus="//setChartOfAccountCogs()" style="width:100%">

                                                    <?php foreach($cogs as $data){?>
                                                        <option <?php if($data->subName2==$this->companyInfo['cogs_item']) {echo "selected";}?> value="<?php echo $data->subName2;?>"><?php echo $data->userDifineNo." - ".$data->subName2;?></option>
                                                    <?php }?>
                                                    </select>
                                                    <?php if($form == 'inventory'){ echo form_error('costAccount');} ?>
                                                </div>
                                            </div>

                                            <div  class="form-group last">
                                                <label for="incomeAcc" id="incomeAcc" class="col-sm-4 ">Income Account
                                                    &nbsp; <span style="color:red;" >*</span>
                                                </label>
                                                <div class="col-sm-8">
                                                    <select name="incomeAccount" required="" class="form-control selectize" id="incomeAccount" onfocus="//setChartOfAccount1()" style="width:100%">
                                                    <option value="">-- Select --</option>
                                                    <?php foreach($income as $data){?>
                                                        <option <?php if($data->subName2==$this->companyInfo['sales_item']) {echo "selected";}?> value="<?php echo $data->subName2;?>"><?php echo $data->userDifineNo." - ".$data->subName2;?></option>
                                                    <?php }?>
                                                    </select>
                                                    <?php if($form == 'inventory'){ echo form_error('incomeAccount');} ?>
                                                </div>
                                            </div>

                                        </div>
                                        
                                    </div>

                                </div>

                            </div>

                            <div class="col-sm-6- btn-toolbar hidden">
                                <button type="reset" value="remove" id="remove2" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no(2);"><i class="fa fa-refresh"></i> Reset </button>
                                <button type="submit" value="submit" id="sv_c2" name="submit" class="btn btn-success pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <button type="submit" value="sv_new" id="sv_nw2" name="sv_new" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                            </div>
                                
                        </form>

                    </div>

                </div>

                <!--End Item Info Div Tag -->
                <div id="non_inventory" class="tab-pane fade in <?php if( $form== 'non_inventory'){ echo "active";}?>">
                    
                    <div class="box col-sm-10 well" style="border:none;box-shadow:none;padding-bottom:0px;">

                        <h5 style="margin-bottom:20px;margin-top:0px;">Use for goods you buy, but don't track, like office supplies, or materials for specific job that you charged back to the customer.   </h5>

                        <!-- form start -->
                        <form class="form-horizontal validate-form row" action="<?php echo base_url('Item_List_Controll/submitForm_NVentory'); ?>" method="post" onsubmit="return checkItemValidations()">

                            <div class="col-sm-6">

                                <div class="form-group">
                                    <label for="name" class="col-sm-5 ">Item Name / Number &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-7">
                                        <input type="text" onkeydown="return blockSpecialChar(event)" class="form-control" onblur="checkItemName(this.id);" name="name" id="name3" placeholder="New Item name" required>
                                        <?php if($form == 'non_inventory'){ echo form_error('name');} ?>
                                        <span id="errorMsg3"></span>
                                        <span class='itemCodeError' id="itemCodeError_name3" style="color:red; font-weight: bold" >Item Name / Number  already exist</span>
                                    </div>
                                </div>

                                <div class="form-group hide">
                                    <label for="subItemOf" class="col-sm-5 "><input type="checkbox" class="margin-right" id="check_box3" name="check_box3" value="check"  onchange="checkSubItem(3)" onblur="//enableSubItem()" /> Sub Item Of </label>
                                    <div class="col-sm-7">
                                        <select name="subItemOf3" class="form-control" class="required" id="subItemOf3" disabled="true"  onblur="getSub2Fell()" onfocus="setDataSubComboWithSpace()" style="width:100%">
                                            <option value="">-- Select --</option>
                                            <?php foreach($Nventory as $data) {?>
                                            <option value="<?php echo $data->id;?>"><?php echo htmlentities($data->itemName);?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <?php if($form == 'non_inventory'){ echo form_error('subItem', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>');} ?>
                                    <!--</div>-->
                                </div>

                                <div class="form-group">
                                    <!-- <label for="part" class="col-sm-5 ">Manufacturer's part Number &nbsp; <span style="color:red;" >*</span></label> -->
                                    <label for="part" class="col-sm-5 ">Barcode &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-7">
                                        <input type="text" class="form-control" name="part" id="part" placeholder="New Item No">
                                        <?php if($form == 'non_inventory'){ echo form_error('name');} ?>
                                    </div>
                                </div>

                                <div class="form-group last">
                                    <label for="desc" class="col-sm-5 ">Description </label>
                                    <div class=" col-sm-7">
                                        <textarea class="form-control col-sm-8" style="//width:300px;" id="desc" name="desc" placeholder="Description"></textarea>
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-6">

                                <div class="form-group">
                                    <label for="rate" class="col-sm-5">Rate &nbsp; </label>
                                    <div class="col-sm-7">
                                        <input type="text" class="form-control" name="rate" id="rate2" placeholder="Rate" style="text-align: right">
                                        <?php if($form == 'non_inventory'){ echo form_error('rate');} ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="acc" class="col-sm-5">Account &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-7">
                                        <select class="form-control selectize" name="acc" id="account2" style="width:100%">
                                            <?php $l=0;  foreach($asset as $acc) {?>
                                            <option value="<?php echo $acc->subName2;?>"  <?php if($acc->subName2==$this->companyInfo['sales_item']) {echo "selected";$l=1;}?> ><?php echo $acc->userDifineNo." - ".$acc->subName2;?></option>
                                            <?php }?>
                                        </select>
                                        <?php if($form == 'non_inventory'){ echo form_error('acc');} ?>
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-6- btn-toolbar hidden">
                                <button type="reset" value="remove" id="remove3" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no(3);"><i class="fa fa-refresh"></i> Reset </button>
                                <button type="submit" value="submit" id="sv_c3" name="submit" class="btn btn-success pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <button type="submit" value="sv_new" id="sv_nw3" name="sv_new" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                            </div>
                        
                        </form>

                    </div>

                </div>


                <div id="assemble" class="tab-pane fade in <?php if( $form== 'assemble'){ echo "active";}?>">
                    
                    <div class="box col-sm-10 well" style="border:none;box-shadow:none;">

                        <h5 style="margin-bottom:20px;">Use for inventory items that you assemble from other inventory items and then sell.  </h5>
                        
                        <form class="form-horizontal" action="<?php echo base_url('Item_List_Controll/submitForm_Assembly'); ?>" method="post" onsubmit="return checkItemValidations()">
                            
                            <div class="row">

                                <div class="col-sm-6">

                                    <div class="form-group">
                                        <label for="name" class="col-sm-4 ">Item Name / Number<span style="color:red;" >*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" onkeydown="return blockSpecialChar(event)" class="form-control" name="name" id="name4" placeholder="New Item name" required>
                                            <?php if($form == 'assemble'){ echo form_error('name');} ?>
                                            <span id="errorMsg3"></span>
                                        </div>
                                    </div>

                                    <div class="form-group hide">
                                        <label for="subItemOf5" class="col-sm-4 ">Sub Item Of </label>

                                        <div class="col-sm-1">
                                            <input type="checkbox" id="check_box5" name="check_box5" value="check"  onchange="checkSubItem(5)" onblur="//enableSubItem()" />
                                        </div>
                                        <div class="col-sm-7">
                                            <select name="subItemOf5" class="form-control" class="required" id="subItemOf5" disabled="true"  onblur="//getSub2Fell()" onfocus="//setDataSubComboWithSpace('Service')" style="width:100%">
                                            <option value="">-- Select --</option>
                                            <?php foreach($assemble as $data) {?>
                                                <option value="<?php echo $data->id;?>"><?php echo htmlentities($data->itemName);?></option>
                                            <?php } ?>
                                            </select>
                                        </div>

                                        <?php echo form_error('subItem', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
                                        <!--</div>-->
                                    </div>

                                    <div class="form-group">
                                        <label for="desc" class="col-sm-4 ">Description </label>

                                        <div class=" col-sm-8">
                                            <textarea class="form-control col-sm-8" style="//width:300px;" id="desc" name="desc" placeholder="Description"></textarea>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-sm-6">

                                    <?php
                                        $sql = $this->db->query("SELECT * FROM preferences_unitlist");
                                        $result = $sql->result();
                                        if (isset($result[0]->unit_list)) {
                                        if (count($result) < 1 OR $result[0]->unit_list == "F") {
                                    ?>

                                    <div  class="form-group" id="uniOfMesur">
                                        <label for="unitOf_Messure" id="Unit_Of_Measure" class="col-sm-4 ">Unit</label>
                                        <div class="col-sm-8">
                                            <select name="Unit_Of_Measure" class="form-control" id="Unit_Of_Measure">
                                            <option></option>
                                            <?PHP
                                            foreach ($unit2 as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
                                                <?PHP
                                            }
                                            ?>

                                            </select>
                                        </div>
                                    </div>

                                    <?php }else{ ?>

                                    <div  class="form-group" id="uniOfMesur">
                                        <label for="unitOf_Messure" id="Unit_Of_Measure" class="col-sm-4 ">Unit Of Measure</label>
                                        <div class="col-sm-8">
                                            <select name="Unit_Of_Measure" class="form-control" id="Unit_Of_Measure">
                                            <option></option>
                                            <?PHP
                                            foreach ($unit as $row) {
                                                ?>
                                                <option value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
                                                <?PHP
                                            }
                                            ?>

                                            </select>
                                        </div>
                                    </div>

                                    <?php }} ?>

                                    <div  class="form-group" id="costs">
                                        <label for="cost" id="costlbl" class="col-sm-4 ">Cost</label>
                                        <div class="col-sm-8">
                                            <input type="text" id="cost" name="cost" class="text-right form-control" onblur="accounts(this);">
                                            <?php if($form == 'assemble'){ echo form_error('cost');} ?>
                                        </div>
                                    </div>

                                    <div  class="form-group" id="sales">
                                        <label for="sale" id="salelbl" class="col-sm-4 ">Sale Price</label>
                                        <div class="col-sm-8">
                                            <input type="text" id="sale" name="sale" class=" text-right form-control" onblur="accounts(this);">
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="row">
                                <h3><b>Bill of Materials</b></h3>

                                <table class="table table-responsive table-striped" id="assemble_table">
                                <thead>
                                    <tr>
                                    <th>Item</th>
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th>Cost</th>
                                    <th>QTY</th>
                                    <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    <td><select id="item0" name="item0" class="select" onchange="updatedata(0);">
                                        <option value="">-- Select --</option>
                                        <?php foreach($Inventory as $data){?>
                                        <option value="<?php echo $data->id;?>"><?php echo htmlentities($data->itemName);?></option>
                                        <?php } ?>
                                    </select></td>
                                    <td><input type="text" name="desc0" id="desc0" readonly></td>
                                    <td><input type="text" name="type0" id="type0" readonly></td>
                                    <td ><input type="text" class="text-right" name="cost0" id="cost0" readonly></td>
                                    <td><input type="text"  class="text-right" id="qtyy0" name="qtyy0" onblur="caltot(0);"></td>
                                    <td  ><input type="text" class="text-right" id="tots0" name="tots0" readonly></td>

                                    </tr>
                                </tbody>
                                </table>
                                <input type="hidden" id="rows" name="rows">
                                <button type="button" class="btn btn-success" style="margin-left: 15px;" onclick="addrow();">Add New Line</button>

                                <div class="form-group pull-right" style="margin-right: 55px;">
                                <label for="total_all" class="col-sm-5 ">Total </label>
                                <div class="col-sm-7 pull-right">
                                    <input type="text" style="width:200px;" class="form-control text-right" name="total_all" id="total_all" placeholder="" readonly>
                                </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                <div id="inventory">
                                    <div class="panel panel-primary " style="min-height: 220px;"   >
                                    <!--<div class="col-sm-6">-->
                                    <div class="panel-heading"><h4->Inventory Informations</h4-></div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                        <label for="onhand" class="col-sm-5 ">On Hand &nbsp; <span style="color:red;" >*</span>  </label>
                                        <div class="col-sm-7 pull-right">
                                            <input type="text" style="text-align: right" class="form-control" name="onhand" id="onhand" placeholder="Items on hand " readonly>
                                            <?php if($form == 'assemble'){ echo form_error('onhand');} ?>
                                        </div>
                                        </div>
                                        <div class="form-group">
                                        <label for="reOrderMin" class="col-sm-5 ">ReOrder Point(Min) &nbsp; </label>
                                        <div class="col-sm-7 pull-right">
                                            <input type="text" style="//width:200px;" class="form-control" name="reOrder_pointMin" id="reOrder_pointMin2" placeholder="reOrder point">
                                            <?php if($form == 'assemble'){ echo form_error('reOrder_pointMin');} ?>
                                        </div>
                                        </div>
                                        <div class="form-group">
                                        <label for="reOrderMax" class="col-sm-5 ">ReOrder Point(Max) &nbsp; </label>
                                        <div class="col-sm-7 pull-right">
                                            <input type="text" style="//width:200px;" class="form-control" name="reOrder_pointMax" id="reOrder_pointMax2" placeholder="reOrder point">
                                            <?php if($form == 'assemble'){ echo form_error('reOrder_pointMax');} ?>
                                        </div>
                                        </div>

                                    </div>
                                    <!--</div>-->
                                    </div>
                                </div>
                                </div>
                                <div class="col-sm-6 " style="margin-bottom: 10px;">
                                <div id="Account">
                                    <div class="panel panel-primary "  style="min-height: 220px;"  >
                                    <!--<div class="col-sm-6">-->
                                    <div class="panel-heading"><h4->Account Informations</h4-></div>
                                    <div class="panel-body">
                                        <div  class="form-group">
                                        <label for="AssetAccount" id="parentAccount" class="col-sm-4 ">Asset Account </label>
                                        <div class="col-sm-8">
                                            <select name="assetAccount" class="form-control" id="assetAccount" onfocus="//setChartOfAccount()">

                                            <?php foreach($assets_1 as $data){?>
                                                <option value="<?php echo $data->subName2;?>"><?php echo $data->subName2;?></option>
                                            <?php }?>
                                            </select>
                                            <?php echo form_error('assetAccount'); ?>
                                        </div>
                                        </div>

                                        <div  class="form-group" id="costAcc">
                                        <label for="costAcc" id="parentAccount" class="col-sm-4 ">COGS Account</label>
                                        <div class="col-sm-8">
                                            <select name="costAccount" class="form-control" id="costAccount" onfocus="//setChartOfAccountCogs()">

                                            <?php foreach($cogs as $data){?>
                                                <option value="<?php echo $data->subName2;?>"><?php echo $data->subName2;?></option>
                                            <?php }?>
                                            </select>
                                            <?php echo form_error('costAccount'); ?>
                                        </div>
                                        </div>
                                        <div  class="form-group">
                                        <label for="incomeAcc" id="incomeAcc" class="col-sm-4 ">Income Account </label>
                                        <div class="col-sm-8">
                                            <select name="incomeAccount" class="form-control" id="incomeAccount" onfocus="//setChartOfAccount1()" required>
                                            <option value=""></option>
                                            <?php foreach($income as $data){?>
                                                <option value="<?php echo $data->subName2;?>"><?php echo $data->subName2;?></option>
                                            <?php }?>
                                            </select>
                                            <?php echo form_error('incomeAccount'); ?>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <div class="box-footer">
                                <br>
                                <div class="col-sm-7 btn-toolbar"></div>
                                <div class="col-sm-6- btn-toolbar">
                                <button type="reset" value="remove" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no(1);"><i class="fa fa-refresh"></i> Reset </button>

                                <button type="submit" value="submit" name="submit" class="btn btn-success pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                <button type="submit" value="sv_new" name="sv_new" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                </div>
                            </div><!-- /.box-footer -->

                        </form>

                    </div>
                
                </div>


                <div id="aditionalInfo" class="tab-pane fade in col-sm-6 ">

                    <div class="form-group">
                    <label for="item_Category" class="col-sm-4 ">Item Category &nbsp; <span style="color:red;" >*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="itemCategory" id="itemCategory" placeholder="item category">
                        <?php echo form_error('itemCategory'); ?>
                    </div>
                    </div>


                    <div class="form-group">
                    <label for="main_type" class="col-sm-4 ">Main Type &nbsp; <span style="color:red;" >*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="maintype" id="maintype" placeholder="main type">
                        <?php echo form_error('maintype'); ?>
                    </div>
                    </div>


                    <div class="form-group">
                    <label for="batch" class="col-sm-4 ">Batch &nbsp; <span style="color:red;" >*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="batch" id="batch" placeholder="batch">
                        <?php echo form_error('batch'); ?>
                    </div>
                    </div>


                    <div class="col-sm-12">
                    <hr>
                    </div>



                    <div  class="form-group">
                    <label for="saleseAcc" id="incomeAcc" class="col-sm-4 ">Sales Account</label>
                    <div class="col-sm-8">
                        <select name="saleseAccount" class="form-control" id="saleseAccount" onfocus="setChartOfAccountSaleseAccount()">
                        <option></option>



                        </select>
                    </div>
                    </div>
                    <div  class="form-group">
                    <label for="returnAcc" id="incomeAcc" class="col-sm-4 ">Return Account</label>
                    <div class="col-sm-8">
                        <select name="returnAccount" class="form-control" id="returnAccount" onfocus="setChartOfAccountreturnAccount()">
                        <option></option>




                        </select>
                    </div>
                    </div>

                    <div class="form-group">
                    <label for="hs_code" class="col-sm-4 ">HS Code &nbsp; <span style="color:red;" >*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="hs_code" id="hs_code" placeholder="hs code">
                        <?php echo form_error('hs_code'); ?>
                    </div>
                    </div>


                    <div class="form-group">
                    <label for="valuation" class="col-sm-4 ">Valuation  &nbsp; <span style="color:red;" >*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="valuation" id="valuation" placeholder="valuation">
                        <?php echo form_error('valuation'); ?>
                    </div>
                    </div>


                    <div class="form-group">
                    <label for="packing" class="col-sm-4 ">Packing &nbsp; <span style="color:red;" >*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="packing" id="packing" placeholder="packing">
                        <?php echo form_error('packing'); ?>
                    </div>
                    </div>

                    <div class="box-footer">
                    <br>

                    <div class="col-sm-7 btn-toolbar"></div>
                    <div class="col-sm-6- btn-toolbar">
                        <!--                                <br>
                        <br>
                        <br>
                        <br>
                        <br>-->
                        <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                        <button type="reset" value="remove" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no(1);"><i class="fa fa-refresh"></i> Reset </button>
                        <!--<button type="submit" value="remove" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>-->
                        <button type="submit" value="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
                        <button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>
                    </div>
                    </div><!-- /.box-footer -->



                </div>

                <div id="discount" class="tab-pane fade in <?php if( $form== 'discount'){ echo "active";}?>">
                    <h5>Use a subtract or fixed amount from a total or subtotal. Do not use this item type for an early payment discount. </h5>

                    <br>
                    <!-- form start -->
                    <form class="form-horizontal" action="<?php echo base_url('Item_List_Controll/submitForm_discount'); ?>" method="post" onsubmit="return checkItemValidations()">

                    <div class="col-sm-6">

                        <div class="form-group">
                        <label for="name" class="col-sm-4 ">Item Name / Number &nbsp; <span style="color:red;" >*</span></label>
                        <div class="col-sm-8">
                            <input type="text" onkeydown="return blockSpecialChar(event)" class="form-control" name="name" id="name5" placeholder="Discount name" required>
                            <?php if($form == 'discount'){ echo form_error('name');} ?>
                            <span id="errorMsg4"></span>

                        </div>
                        </div>
                        <div class="form-group hide">
                        <label for="subItemOf" class="col-sm-4 ">Sub Item Of </label>

                        <div class="col-sm-1">
                            <input type="checkbox" id="check_box1" name="check_box1" value="check"  onchange="checkSubItem(1)" onblur="//enableSubItem()" />
                        </div>
                        <div class="col-sm-7">
                            <select name="subItemOf1" class="form-control" class="required" id="subItemOf1" disabled="true"  onblur="//getSub2Fell()" onfocus="//setDataSubComboWithSpace('Service')" style="width:100%">
                            <option value="">-- Select --</option>
                            <?php foreach($discount as $data) {?>
                                <option value="<?php echo $data->id;?>"><?php echo htmlentities($data->itemName);?></option>
                            <?php } ?>
                            </select>
                        </div>

                        <?php echo form_error('subItem', '<div class="alert warning"><span class="icon"></span><strong>Required</strong>', '</div>'); ?>
                        <!--</div>-->
                        </div>
                        <div class="form-group">
                        <label for="desc" class="col-sm-4 ">Description </label>

                        <div class=" col-sm-8">
                            <textarea class="form-control col-sm-8" style="//width:300px;" id="desc" name="desc" placeholder="Description"></textarea>
                        </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                        <label for="rate" class="col-sm-4 ">Rate &nbsp; </label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="rate" id="rate3" placeholder="Rate" style="text-align: right">
                            <?php echo form_error('rate'); ?>
                        </div>
                        </div>
                        <div class="form-group">
                        <label for="acc" class="col-sm-4 ">Account &nbsp; <span style="color:red;" >*</span></label>
                        <div class="col-sm-8">
                            <select class="form-control" name="acc" id="acc">
                            <?php foreach($asset as $acc) {?>
                                <option value="<?php echo $acc->subName2;?>"><?php echo $acc->userDifineNo." - ".$acc->subName2;?></option>
                            <?php }?>
                            </select>
                            <?php if($form == 'discount'){echo form_error('acc');} ?>
                        </div>
                        </div>
                    </div>



                    <div class="box-footer">
                        <br>
                        <div class="col-sm-7 btn-toolbar"></div>
                        <div class="col-sm-6- btn-toolbar">
                        <button type="reset" value="remove" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no(1);"><i class="fa fa-refresh"></i> Reset </button>
                        <button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Submit</button>
                        </div>
                    </div><!-- /.box-footer -->
                    </form>
                </div>


            </div>

            <!--Table Data-->
                <!--//=====================================================================================bill Of Materials======================================================================//-->

                <!--Table Data-->
                <!--                        <div class=" col-sm-12 " id="billOfMaterials_tbl " >

                <div class=" col-sm-12" >
                <div class=" col-sm-12" >
                <div class=" col-sm-12" >
                <div class="container">
                <div class="row" >
                <div class="panel panel-default">
                <div class="panel-heading">
                <h4>
                Bill of Materials
                </h4>
                </div>
                <div class="col-sm-12">
                <table class="table table-striped" style=" height: 600px; overflow-y:scroll; "  >
                <thead>
                <tr>
                <th >Item</th>
                <th>Description</th>
                <th >Type</th>
                <th >U/M</th>
                <th >Qty</th>
                <th >Cost</th>
                <th >Total</th>
                <th class="col-xs-2">Points</th>

                </tr>
                </thead>
                <tbody style="height: 500px;overflow-style: scrollbar">
                <?php
                for ($i = 0; $i < 100; $i++) {
                ?>
                <tr>
                <td id="billoIt<?php echo $i; ?>" ><select name="billoItem1" class="form-control ab" id="billoItem1<?php echo $i; ?>"  style="width: 150px" onchange="getOtherDetails('<?php echo $i; ?>');"> </select></td>
                <td id="desc<?php // echo $i;    ?>" ><input type="text" id="ds<?php // echo $i;    ?>" ></td>
                <td id="desc<?php echo $i; ?>" ><textarea id="ds<?php echo $i; ?>"  class="form-control " readonly="true" ></textarea></td>
                <td id="type<?php echo $i; ?>" >  <input type="text"  id="ty<?php echo $i; ?>"  style="width:120%; text-align: right" class="form-control qtyTxt" readonly="true"></td>

                <td id="um<?php echo $i; ?>" ><input type="text" id="um1<?php echo $i; ?>" class="form-control "  style="width:50%; text-align: right" readonly="true"></td>
                <td id="qt<?php echo $i; ?>" ><input type="text" id="qty<?php echo $i; ?>" class="form-control qtyTxt"  style="width:50%; text-align: right" onchange="calcTotal('<?php echo $i; ?>')"></td>
                <td id="cost<?php echo $i; ?>" ><input type="text" id="co<?php echo $i; ?>" class="form-control"  style="width:70%; text-align: right" readonly="true"></td>
                <td id="tot<?php echo $i; ?>" ><input type="text" id="to<?php echo $i; ?>" class="form-control"  style="width:105%; text-align: right" readonly="true"></td>

                </tr>

                <?php
                }
                ?>


                </tbody>
                </table>
                </div>
                </div>
                </div>
                </div>
                </div>
                </div>
                </div>
                </div>-->
            <!--//=====================================================================================bill Of Materials======================================================================//-->


        <div><!-------------------------------- oiy u8y98--------------- ----->

        <div class="apnel-footer">
        <!--Footer-->
        </div><!-- /.box-footer-->

        <!--        <script src="assets\js\script.js"></script>-->
            <!--        <style>


            .table-fixed thead {
            width: 97%;
            }
            .table-fixed tbody {
            height: 230px;
            overflow-y: auto;
            width: 100%;
            }
            .table-fixed thead, .table-fixed tbody, .table-fixed tr, .table-fixed td, .table-fixed th {
            display: block;
            }
            .table-fixed tbody td, .table-fixed thead > tr> th {
            float: left;
            border-bottom-width: 0;
            }
        </style>-->

        <script>
            //             window.onerror = function (msg, url, line) {
            //               alert("Message : " + msg );
            //               alert("url : " + url );
            //               alert("Line number : " + line );
            //            }
            function accounts(this_element)
            {
            var val = document.getElementById(this_element.id).value;
            document.getElementById(this_element.id).value='';
            document.getElementById(this_element.id).value= accounting.formatNumber(val, 2, ",");
            }

            function caltot(no)
            {
            var cost = document.getElementById('cost'+no).value;
            var qty = document.getElementById('qtyy'+no).value;
            var tot = parseFloat(cost.replace(/[^0-9-.]/g, '')) * parseFloat(qty.replace(/[^0-9-.]/g, ''));
            document.getElementById('tots'+no).value = accounting.formatNumber(tot, 2, ",");
            totall();
            }

            function totall()
            {
            var total=0;
            var item_row = $('#assemble_table tbody tr').length;
            //alert(item_row);
            for($i=0;$i<item_row;$i++)
            {
                var cost = document.getElementById('cost'+$i).value;
                var qty = document.getElementById('qtyy'+$i).value;
                var tot = parseFloat(cost.replace(/[^0-9-.]/g, '')) * parseFloat(qty.replace(/[^0-9-.]/g, ''));
                total += tot;
                //alert(total);
            }
            document.getElementById('total_all').value = accounting.formatNumber(total, 2, ",");
            }

            function updatedata(no){
            var id='';
            //alert( document.getElementById('item'+no).value);
            id = document.getElementById('item'+no).value;

            //alert(id);
            if(id !== null && typeof  id !== 'undefined')
            {

                $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getData_assemble"); ?>',
                type: 'POST',
                data: {
                    "id": id,
                },
                success: function (data) {
                    var json_value = JSON.parse(data);
                    document.getElementById('desc' + no).value = json_value[0]['perDescription'];
                    document.getElementById('type' + no).value = json_value[0]['itemType'];
                    document.getElementById('cost' + no).value = accounting.formatNumber( json_value[0]['percost'], 2, ",");
                }

                });
                document.getElementById('qtyy'+no).value=0;
                document.getElementById('tots'+no).value=0;
                totall();
            }
            else
            {
                //alert("Failed!");
            }
            }
            function addrow(){
            var item_row = $('#assemble_table tbody tr').length;
            var table = document.getElementById("assemble_table");

            var row = table.insertRow(item_row+1);
            var cell1 = row.insertCell(0);
            var cell2 = row.insertCell(1);
            var cell3 = row.insertCell(2);
            var cell4 = row.insertCell(3);
            var cell5 = row.insertCell(4);
            var cell6 = row.insertCell(5);
            var php0="<?php $string = ''; foreach ($Inventory as $data): $string.= "<option value='".$data->id."'>".htmlentities($data->itemName)."</option>";endforeach; echo $string; ?>";
            cell1.innerHTML="<select class='select' name='item" + (item_row) + "' id='item" + (item_row) + "' onchange='updatedata(" + (item_row) + ");' ><option value='' >--Select--</option>"+ php0 +"</select>";
            cell2.innerHTML = "<input type='text' class='form-control-sm' name='desc" + (item_row ) + "' id='desc" + (item_row ) + "' >";
            cell3.innerHTML = "<input type='text' class='form-control-sm' name='type" + (item_row ) + "' id='type" + (item_row ) + "' >";
            cell4.innerHTML = "<input type='text' class='form-control-sm text-right' name='cost" + (item_row ) + "' id='cost" + (item_row ) + "' >";
            cell5.innerHTML = "<input type='text' class='form-control-sm text-right' name='qtyy" + (item_row ) + "' onblur='caltot(" + (item_row) + ");' id='qtyy" + (item_row ) + "' >";
            cell6.innerHTML = "<input type='text' class='form-control-sm text-right' name='tots" + (item_row ) + "' id='tots" + (item_row ) + "' >";


            document.getElementById("rows").value = item_row;
            //                alert(item_row);
            }


            function clearimg(){
            document.getElementById('filePhoto').value='';
            document.getElementById('previewHolder').src='';
            }
            function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                $('#previewHolder').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
            }

            $("#filePhoto").change(function() {
            readURL(this);
            });

            function checkSubItem(no)
            {
            if(document.getElementById('check_box'+no).checked===true)
            {
                document.getElementById('subItemOf'+no).disabled = false;
            }
            else
            {
                document.getElementById('subItemOf'+no).disabled = true;
                document.getElementById('subItemOf'+no).value='';
            }
            }

            function calcTotal(no) {
            var qty = document.getElementById('qty' + no).value;
            var cost = document.getElementById('co' + no).value;
            var total = qty * cost;
            //                total = parseFloat(total);
            ////                total.toFixed(2);
            document.getElementById('to' + no).value = total;
            }



            function getOtherDetails(no) {
            //                 alert( no +'  = billoItem1' + no );
            var cmbSelectVal = document.getElementById('billoItem1' + no).value;
            //                alert(cmbSelectVal);

            //                if (cmbSelectVal != '') {

            $.ajax({
                //                        url: "Item_List_Controll/getBill_OtherDetails",
                url: '<?php echo base_url("Item_List_Controll/getBill_OtherDetails"); ?>',
                type: 'POST',
                data: {
                "cmbSelectVal": cmbSelectVal,
                },
                success: function (data) {
                //                        alert(data);

                var json_value = JSON.parse(data);
                //                         alert(json_value);
                //                        alert(no + '  = ty' + no);
                //                        var a = document.getElementById('ty' + no).InnerHTML = json_value[0]['itemType'];
                document.getElementById('ty' + no).value = json_value[0]['itemType'];
                document.getElementById('ds' + no).value = json_value[0]['perDescription'];
                document.getElementById('um1' + no).value = json_value[0]['unitOfMesher'];
                document.getElementById('co' + no).value = json_value[0]['percost'];
                //                        document.getElementById('to' + no).value = json_value[0]['percost'];
                //                         alert(a);

                //                        alert(no + '  = ty' + no);
                //                        $('ty' + no).val(json_value[0]['itemType']);

                }
            });

            //                }
            return;
            }




            function setDataSubComboWithSpace(type) {
            var itemType = type;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getSubCmbDataWithSpace"); ?>',
                type: 'POST',
                data: {
                "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)
                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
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

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                $("#subItemOf").html(str);
                }

            });
            //                    }
            //                }
            }


            function getSub2Fell() {
            var option = document.getElementById("subItemOf").value;
            str = "<option value='" + option + "'>" + option + "</option> ";
            $("#subItemOf").html(str);
            //
            return;
            }
            ;

            function setAccountComboWithSpace() {
            //                var itemType = document.getElementById('Item_type').value;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getAccountCmbDataWithSpace"); ?>',
                type: 'POST',
                data: {
                //                        "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)

                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
                    var count = parseFloat(words) - 1;

                    switch (count) {
                    case 0:
                    str += "<option value='" + json_value[i].subName + "'>" + json_value[i].subName + "</option> ";
                    break;
                    case 1:
                    str += "<option value='" + json_value[i].subName + "'>" + '&nbsp;' + json_value[i].subName + "</option> ";
                    break;
                    case 2:
                    str += "<option value='" + json_value[i].subName + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                    break;

                    case 3:
                    str += "<option value='" + json_value[i].subName + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                    break;

                    case 4:
                    str += "<option value='" + json_value[i].subName + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                    break;

                    case 5:
                    str += "<option value='" + json_value[i].subName + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                    break;

                    case 6:
                    str += "<option value='" + json_value[i].subName + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                    break;

                    case 7:
                    str += "<option value='" + json_value[i].subName + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                    break;

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                $("#peraccount").html(str);
                }

            });
            //                    }
            //                }
            }


            function setBillItemComboWithSpace() {
            //                var itemType = document.getElementById('Item_type').value;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getBillItemComboWithSpace"); ?>',
                type: 'POST',
                data: {
                //                        "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)

                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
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

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                $(".ab").html(str);
                }

            });
            //                    }
            //                }
            }
            //            function getBillItemSub2Fell() {
            //                var option = document.getElementById("billoItem1").value;
            //                str = "<option value='" + option + "'>" + option + "</option> ";
            //                $(".ab").html(str);
            //                //
            //                return;
            //            }

            function setChartOfAccount() {
            //                var itemType = document.getElementById('Item_type').value;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getsetChartOfAccount"); ?>',
                type: 'POST',
                data: {
                //                        "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)

                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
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

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                var id = document.getElementById('assetAccount');
                //                        if (id == 'assetAccount') {
                $('#assetAccount').html(str);
                //                        }
                //                        $('#assetAccount').html(str);
                //                        $('#incomeAccount').html(str);
                }

            });
            //                    }
            //                }
            }
            function setChartOfAccount1() {
            //                var itemType = document.getElementById('Item_type').value;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getsetChartOfAccount"); ?>',
                type: 'POST',
                data: {
                //                        "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)

                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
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

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                var id = document.getElementById('assetAccount');
                //                        if (id == 'assetAccount') {
                //                            $('#assetAccount').html(str);
                //                        }
                //                        $('#assetAccount').html(str);
                $('#incomeAccount').html(str);
                }

            });
            //                    }
            //                }
            }
            function setChartOfAccountCogs() {
            //                var itemType = document.getElementById('Item_type').value;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getsetChartOfAccount"); ?>',
                type: 'POST',
                data: {
                //                        "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)

                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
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

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                var id = document.getElementById('assetAccount');
                //                        if (id == 'assetAccount') {
                //                            $('#assetAccount').html(str);
                //                        }
                //                        $('#assetAccount').html(str);
                $('#costAccount').html(str);
                }

            });
            //                    }
            //                }
            }
            function setChartOfAccountSaleseAccount() {
            //                var itemType = document.getElementById('Item_type').value;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getsetChartOfAccount"); ?>',
                type: 'POST',
                data: {
                //                        "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)

                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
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

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                var id = document.getElementById('assetAccount');
                //                        if (id == 'assetAccount') {
                //                            $('#assetAccount').html(str);
                //                        }
                //                        $('#assetAccount').html(str);
                $('#saleseAccount').html(str);
                }

            });
            //                    }
            //                }
            }
            function setChartOfAccountreturnAccount() {
            //                var itemType = document.getElementById('Item_type').value;

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/getsetChartOfAccount"); ?>',
                type: 'POST',
                data: {
                //                        "itemType": itemType,
                },
                success: function (data) {
                //                            alert(data)

                var words = 0;
                var json_value = JSON.parse(data);
                //                            var option = document.getElementById("subItemOf");
                var str = "<option value=''></option>";
                //                            alert('first ' +json_value.length);
                for (var i = 0; i < json_value.length; i++) {

                    var value = json_value[i].subName2;
                    //                                alert(value);
                    words = value.split(":").length;
                    //                                alert(words);
                    //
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

                    //                            default :
                    }

                    //                                  alert(json_value[i].subName +' - '+ json_value[i].subName2);
                    //                    str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                }
                var id = document.getElementById('assetAccount');
                //                        if (id == 'assetAccount') {
                //                            $('#assetAccount').html(str);
                //                        }
                //                        $('#assetAccount').html(str);
                $('#returnAccount').html(str);
                }

            });
            //                    }
            //                }
            }

            function copyDescription(){
            //saledescription
            //PurDescription

            var des= $('#PurDescription').val();

            if(des){
                $('#saledescription').val(des);

            }
            }
            function checkItemName(id){

            var name=$('#'+id).val();
            // var name=$('#name2').val();

            $('.itemCodeError').hide();

            $.ajax({
                url: '<?php echo base_url("Item_List_Controll/checkItemCode"); ?>',
                type: 'POST',
                data: {
                "name": name,
                },
                success: function (data) {

                //  $('#itemCodeError').hide();
                var json_value = JSON.parse(data);

                var itmcode= json_value[0]['itemName'];
                if(itmcode){
                    //  alert(itmcode+'already exist');
                    $('#itemCodeError_'+id).show();
                }else{
                    $('#itemCodeError_'+id).hide();
                }

                // document.getElementById('desc' + no).value = json_value[0]['perDescription'];
                // document.getElementById('type' + no).value = json_value[0]['itemType'];
                // document.getElementById('cost' + no).value = accounting.formatNumber(json_value[0]['percost'], 2, ",");
                }

            });
            }

            function blockSpecialChar(e){
            var k;
            document.all ? k = e.keyCode : k = e.which;
            var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
            //                        var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));

            if(test==false){
                $('#errorMsg').show();
                $('#errorMsg1').show();
                $('#errorMsg2').show();
                $('#errorMsg3').show();
                $('#errorMsg4').show();
                document.getElementById('errorMsg').innerHTML = 'Special Characters Not Allowed.';
                document.getElementById('errorMsg').style.color = "Red";
                document.getElementById('errorMsg1').innerHTML = 'Special Characters Not Allowed.';
                document.getElementById('errorMsg1').style.color = "Red";
                document.getElementById('errorMsg2').innerHTML = 'Special Characters Not Allowed.';
                document.getElementById('errorMsg2').style.color = "Red";
                document.getElementById('errorMsg3').innerHTML = 'Special Characters Not Allowed.';
                document.getElementById('errorMsg3').style.color = "Red";
                document.getElementById('errorMsg4').innerHTML = 'Special Characters Not Allowed.';
                document.getElementById('errorMsg4').style.color = "Red";
                //                                           $('#errorMsg').fadeOut('300000');
                $('#errorMsg').delay(1000).fadeOut();
                $('#errorMsg1').delay(1000).fadeOut();
                $('#errorMsg2').delay(1000).fadeOut();
                $('#errorMsg3').delay(1000).fadeOut();
                $('#errorMsg4').delay(1000).fadeOut();
            }
            return test;

            }

            $(document).ready(function () {
            setTimeout(function () {
                $('#acc').select2();
                $('.selectize').select2();
            }, 250);
            });

        </script>
        <script>

            function change_MF_no(no){
                console.log(no);
            }
            $(document).ready(function(){
                var tab_id = $('.txtTabId').val();
                // alert(tab_id);
                // changeTab(tab_id);
            });

            function changeTab(tab_id){
                if(tab_id=='1'){
                    document.getElementById('btn-group-1').style='display: block;';
                    document.getElementById('btn-group-2').style='display:none;';
                    document.getElementById('btn-group-3').style='display:none;';
                };
                if(tab_id=='2'){
                    document.getElementById('btn-group-1').style='display:none;';
                    document.getElementById('btn-group-2').style='display: block;';
                    document.getElementById('btn-group-3').style='display:none;';
                };
                if(tab_id=='3'){
                    document.getElementById('btn-group-1').style='display:none;';
                    document.getElementById('btn-group-2').style='display:none;';
                    document.getElementById('btn-group-3').style='display: block;';
                };
            }
            
        </script>
        
    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->
