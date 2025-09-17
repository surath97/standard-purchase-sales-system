<?php 
	/* ***********
	*
	* redesigned by MHP 2021/02
	*
	************* */
?>
<script type="text/javascript" src="https://www.dropbox.com/static/api/2/dropins.js" id="dropboxjs" data-app-key="0772uo5dhk3aymq"></script>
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
    
	.switch {
		position: relative;
		display: inline-block;
		width: 60px;
		height: 34px;
	}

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
    #bill_ref td{
        padding-bottom:9px !important;
    }
</style>

<div class="content-wrapper">

    <section class="content-header">

        <div class="col-sm-6 heading" style="">
            <h1 style="">
                <i class="fa  fa-building fa-fw"></i> Update Customer
            </h1>
        </div>
        <div class="col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="remove"  class="btn btn-warning new-btn pull-right last"><i class="fa fa-eraser"></i> Reset</label>
                <label for="delete" class="btn delete-btn new-btn pull-right "><i class="fa fa-trash"></i> Delete</label>
                <?php if($ven1[0]->blacklisted==0){?>
					<label for="inactiveSetBtn" class="btn inactive-btn pull-right"><i class="fa fa-ban"></i> Inactive</label>
				<?php }else{?>
					<label for="activeSetBtn" class="btn active-btn pull-right"><i class="fa fa-check"></i> Active</label>
				<?php } ?>
                <label for="update"  class="btn update-btn new-btn  pull-right "><i class="fa fa-edit"></i> Update</label>
            </span>
        </div>

    </section>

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
                <?php
                $this->session->set_flashdata("foringKey_error_msg", "");
            }
        ?>

        <form class="form-horizontal validate-form" action="<?php echo base_url('Customer_list_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
            
            <input type="hidden" value="<?php echo $ven1[0]->cusnum; ?>" class="form-control"  name="id" id="id" placeholder="">
            
            <div class="box box-primary col-sm-12">

                <!-- Start=============================  -->
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#testTab">Address Info</a></li>
                    <li><a data-toggle="tab" href="#additionalInfo">Additional Info</a></li>
                    <!-- <li><a data-toggle="tab" href="#documentupload">Documents Upload</a></li> -->
                </ul>

                <div class="tab-content">

                    <div id="testTab" class="col-sm-12 tab-pane fade in active" style="padding:15px 0">
                        
                        <div class="col-sm-6">

                            <div class="form-group">
                                <label for="code_md_txt" class="col-sm-4 ">Code<?php if($st[0]->value=="1"){?><span
                                            style="color:red;">*</span><?php } ?>
                                      </label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->cc; ?>" class="form-control no-special" name="code_md_txt"
                                            id="code_md_txt" placeholder=" code"  <?php if($st[0]->value=="1"){?>required<?php } ?> <?php if (!empty($ven1[0]->cc)){?>readonly<?php } ?>>
                                            <span id="errorMsg"></span>
                                                <?php echo form_error('code_md_txt'); ?>
                                    <!--value="<?php // echo set_value('code_md_txt');             ?>"-->
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="customer_mod_txt"
                                        class="col-sm-4 ">Customer<span
                                        style="color:red;">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->cusName; ?>" class="form-control no-special" name="customer_mod_txt"
                                            id="customer_mod_txt" onblur=""
                                            onchange="isCustomerExist();setCompanyName()" placeholder=" name" >
                                    <?php echo form_error('customer_mod_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="companyName_md_txt" class="col-sm-4 ">Company Name</label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->companyName; ?>" class="form-control" name="companyName_md_txt"
                                            id="companyName_md_txt" placeholder=" company name">
                                    <?php echo form_error('companyName_md_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="mPhone" class="col-sm-4 "
                                        style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                    <span class="col-sm-12">
                                        Main Phone
                                    </span>
                                </label>
                                <div class="col-sm-8 ">
                                    <input type="text" value="<?php echo $ven1[0]->phone; ?>" maxlength="10" onblur="checkEmptyFielss2();" onkeydown="validateNumber(event)" id="mPhone" name="mPhone" class="form-control"
                                            placeholder=""/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="wPhone" class="col-sm-4 "
                                        style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                    <span class="col-sm-12">
                                        Work Phone
                                    </span>

                                </label>
                                <div class="col-sm-8 ">
                                    <input type="text" value="<?php echo $ven1[0]->workPhone; ?>" maxlength="10" onblur="checkEmptyFielss2();" onkeydown="validateNumber(event)" id="wPhone" name="wPhone" class="form-control"
                                            placeholder=""/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="mobile" class="col-sm-4 ">Mobile</label>
                                <div class="col-sm-8 ">
                                    <input type="text" value="<?php echo $ven1[0]->mobile; ?>" maxlength="10" onblur="checkEmptyFielss2();" onkeydown="validateNumber(event);" id="mobile" name="mobile" class="form-control"
                                            placeholder=""/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="Fac_md_txt" class="col-sm-4 ">Fax </label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->fax; ?>" class="form-control" name="Fac_md_txt" onkeydown="validateNumber(event)"
                                            id="Fac_md_txt" placeholder=" fax">
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="k" id="f" class="col-sm-4 "></label>
                                <div class="col-sm-8 ">
                                    <label for="lblVenderListDetails" id="lblVenderListDetails"
                                            class="col-sm- "></label>
                                </div>
                            </div>

                        </div><!--Ene one solumn display-->

                        <div class="col-sm-6">

                            <table class="" id="bill_ref" style="width:100%;margin-bottom:2px;">
                                <tbody id="model_tbody">
                                <tr>
                                    <td class="col-sm-4 p-0">
                                    <div class="form-group" style="">
                                        <label for="customer_mod_txt"
                                        class="col-sm-3 ">Contact<span style="color:red;padding-right:53px;"></span></label>
                                        
                                    </div>
                                    </td>
                                    <td style="padding:0 5px 0 10px;width:110px;">
                                            <select class="form-control selectize" name="name_title0" id="name_title_0" style="width: 72px;">
                                                    <?PHP foreach ($name_titles as $name_title){?>

                                                        <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                    <?PHP }?>
                                            </select>
                                        <?php //echo form_error('customer_mod_txt'); ?></td>
                                    <td> 
                                        <div class="col-sm-12 input-group" >
                                        <input type="text" value="<?php echo $ven1[0]->contact; ?>" class="form-control" name="name_txt0"id="name_txt0"style=""
                                                        placeholder="FullName">
                                        <?php echo form_error('fullName_txt'); ?>
                                        <span class="input-group-addon" style="padding:0 0 0 5px;"><button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger btn-sm" id="addContact" disabled><i class="fa fa-minus"></i> </button></span>
                                        </div>
                                    </td>
                                    <!-- <td>
                                    <button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger" id="addContact" disabled><i class="fa fa-minus"></i> </button>
                                    </td> -->
                                </tr>

                                <tr>
                                    <td class="col-sm-4 p-0">
                                    <div class="form-group" style="">
                                        <label for="customer_mod_txt"
                                        class="col-sm-3 ">Contact<span style="color:red;padding-right:53px;"></span></label>
                                        
                                    </div>
                                    </td>
                                    <td style="padding:0 5px 0 10px;width:110px;">
                                            <select class="form-control" name="name_title1"id="name_title_1" style="width: 72px;">
                                                    <?PHP foreach ($name_titles as $name_title){?>

                                                        <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle1==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                    <?PHP }?>
                                            </select>
                                        <?php //echo form_error('customer_mod_txt'); ?></td>
                                    <td> 
                                        <div class="col-sm-12 input-group" >
                                        <input type="text" value="<?php echo $ven1[0]->contact1; ?>" class="form-control" name="name_txt1"id="name_txt1"style=""
                                                        placeholder="FullName">
                                        <?php echo form_error('fullName_txt'); ?>
                                        <span class="input-group-addon" style="padding:0 0 0 5px;"><button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger btn-sm" id="addContact"><i class="fa fa-minus"></i> </button></span>
                                        </div>
                                    </td>
                                    <!-- <td>
                                        <button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>
                                    </td> -->
                                </tr>

                                <tr>
                                    <td class="col-sm-4 p-0">
                                    <div class="form-group" style="">
                                        <label for="customer_mod_txt"
                                        class="col-sm-3 ">Contact<span style="color:red;padding-right:53px;"></span></label>
                                        
                                    </div>
                                    </td>
                                    <td style="padding:0 5px 0 10px;width:110px;">
                                            <select class="form-control" name="name_title2"id="name_title_2" style="width: 72px;">
                                                    <?PHP foreach ($name_titles as $name_title){?>

                                                        <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle2==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                    <?PHP }?>
                                            </select>
                                        <?php //echo form_error('customer_mod_txt'); ?></td>
                                    <td> 
                                        <div class="col-sm-12 input-group" >
                                        <input type="text" value="<?php echo $ven1[0]->contact2; ?>" class="form-control" name="name_txt2"id="name_txt2"style=""
                                                        placeholder="FullName">
                                        <?php echo form_error('fullName_txt'); ?>
                                        <span class="input-group-addon" style="padding:0 0 0 5px;"><button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger btn-sm" id="addContact"><i class="fa fa-minus"></i> </button></span>
                                        </div>
                                    </td>
                                    <!-- <td>
                                    
                                    </td> -->
                                </tr>


                                
                                <!-- <tr>
                                    <td>
                                        <div class="form-group" style="margin-left: -16px;">
                                            <label for="customer_mod_txt"
                                                    class="col-sm-3 ">Contact<span style="color:red;"></span></label>
                                            <div class="col-sm-3">
                                                <select class="form-control selectize" name="name_title0" id="name_title_0" style="width: 72px;margin-left: 8px;">
                                                    <?PHP foreach ($name_titles as $name_title){?>

                                                        <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                    <?PHP }?>
                                                </select>
                                                <?php echo form_error('customer_mod_txt'); ?>
                                            </div>
                                            <div class="col-sm-5" style="margin-left: -11px;">
                                                <input type="text" value="<?php echo $ven1[0]->contact; ?>" class="form-control" name="name_txt0"id="name_txt0"style="width: 180px; float: left; margin-right: 12px"
                                                        placeholder="FullName">
                                                <?php echo form_error('fullName_txt'); ?>
                                            </div> -->
                                            <!--                                                        <div style="position: absolute;margin-left: 411px;">-->
                                            <!--                                                            <button onclick="addlines2();" type="button" class="btn btn-success" id="addContact"><i class="fa fa-plus"></i> </button>-->
                                            <!--                                                        </div>-->
                                        <!-- </div>
                                    </td>
                                </tr> -->
                                <!-- <tr>
                                    <td>
                                        <div class="form-group" style="margin-left: -16px;">
                                            <label for="customer_mod_txt"
                                                    class="col-sm-3 ">Contact<span style="color:red;"></span></label>
                                            <div class="col-sm-3">
                                                <select class="form-control" name="name_title1"id="name_title_1" style="width: 72px;margin-left: 8px;">
                                                    <?PHP foreach ($name_titles as $name_title){?>

                                                        <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle1==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                    <?PHP }?>
                                                </select>
                                                <?php echo form_error('customer_mod_txt'); ?>
                                            </div>
                                            <div class="col-sm-5" style="margin-left: -11px;">
                                                <input type="text" value="<?php echo $ven1[0]->contact1; ?>" class="form-control" name="name_txt1"id="name_txt1"style="width: 180px; float: left; margin-right: 12px"
                                                        placeholder="FullName">
                                                <?php echo form_error('fullName_txt'); ?>
                                            </div>
                                            <div style="position: absolute;margin-left: 411px;">
                                                <button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-group" style="margin-left: -16px;">
                                            <label for="customer_mod_txt"
                                                    class="col-sm-3 ">Contact<span style="color:red;"></span></label>
                                            <div class="col-sm-3">
                                                <select class="form-control" name="name_title2"id="name_title_2" style="width: 72px;margin-left: 8px;">
                                                    <?PHP foreach ($name_titles as $name_title){?>

                                                        <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle2==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                    <?PHP }?>
                                                </select>
                                                <?php echo form_error('customer_mod_txt'); ?>
                                            </div>
                                            <div class="col-sm-5" style="margin-left: -11px;">
                                                <input type="text" value="<?php echo $ven1[0]->contact2; ?>" class="form-control" name="name_txt2"id="name_txt2"style="width: 180px; float: left; margin-right: 12px"
                                                        placeholder="FullName">
                                                <?php echo form_error('fullName_txt'); ?>
                                            </div>
                                            <div style="position: absolute;margin-left: 411px;">
                                                <button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr> -->
                                
                                </tbody>
                            </table>

                            <input type="hidden" value="" class="form-control"name="tblRWcount_bill_ref" id="tblRWcount_bill_ref">

                            <div class="form-group">
                                <label for="Email_md_txt" class="col-sm-4 ">Main Email</label>
                                <div class="col-sm-8">
                                    <input type="email" value="<?php echo $ven1[0]->email; ?>" class="form-control isEmail" name="mEmail"
                                            id="Email_md_txt" placeholder=" ">
                                    <?php echo form_error('Email_md_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="Email_md_txt" class="col-sm-4 ">CC Email</label>
                                <div class="col-sm-8">
                                    <input type="email" value="<?php echo $ven1[0]->ccEmail; ?>" class="form-control isEmail" name="ccEmail"
                                            id="Email_md_txt" placeholder=" ">
                                    <?php echo form_error('Email_md_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="Email_md_txt" class="col-sm-4 ">Website</label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->webSite; ?>" class="form-control isWebURL" name="web"id="web" placeholder=" website">
                                    <?php echo form_error('Email_md_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="printName" class="col-sm-4 "
                                        style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                    <span class="col-sm-12">
                                        Print Name On Cheque
                                    </span>

                                </label>
                                <div class="col-sm-8 ">
                                    <input type="text" value="<?php echo $ven1[0]->printOnCheck; ?>" id="printName" name="printName" class="form-control"
                                            placeholder="Print Name"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="currency_md_txt" class="col-sm-4 ">Currency
                                    </label>
                                <div class="col-sm-8">
                                    <select name="currency_md_txt" id="currency_md_txt" class="form-control"
                                            onchange="addCurrency()">
                                            <!-- <option></option> -->
                                            <?php //foreach ($currencylist as $row) { ?>
                                                   <option value="<?php echo $ven2[0]->carancy; ?>">
                                                    <?php echo $ven2[0]->carancy; ?>
                                                    </option>
                                                    
                                                   <?php //} ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                            <label for="account_md" class="col-sm-4">Account
                                                &nbsp;</label>
                                            <div class="col-sm-8">
                                                <select name="account_md" id="account_md" class="form-control">
                                                <option value="<?php echo $ven1[0]->acc?>"><?php echo $ven1[0]->acc?></option> 
                                                </select>
                                            </div>
                                        </div>

                            <div class="form-group">
                                <label for="doj_md_txt" class="col-sm-4 ">Date of Joined
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" name="doj_md_txt" id="doj_md_txt" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $ven1[0]->dateOfJoined; ?>">
                                    </div>
                            </div>

                            <?php if($this->usertypemain=="admin"){?>
                            <?php if($ven1[0]->blacklisted=="0"){?>
                                <div class="form-group" style="display: none;">
                                    <div class="col-sm-12">
                                        <button id="inactiveSetBtn" type="button" onclick="$('#errorModal').modal('show');" value="Add To Black List" name="blacklist" style="width: 268px;" class="btn bg-white pull-right btn-flat"><i class="fa fa-ban"></i>  Make Inactive</button>
                                    </div>
                                </div>
                            <?php } else{ ?>

                                <div class="form-group" style="display: none;">
                                    <div class="col-sm-12">
                                        <button id="activeSetBtn" type="button" onclick="$('#errorModal2').modal('show');" value="Add To Safe List" name="safelist" style="width: 268px;"  class="btn bg-white pull-right btn-flat"><i class="fa fa-check"></i> Safe List</button>
                                    </div>
                                </div>

                            <?php }} ?>

                        </div>

                        <div class="col-sm-12" style="">

                            <fieldset class=" well the-fieldset form-group-sm">

                                <legend class="the-legend" style="font-size: 14px;"><b>Address Details</b></legend>

                                <div class="col-sm-5" style="margin-top: -25px;">
                                    <div class="form-group last">
                                        <!--                                                    <label for="address_mdtxt" class="col-sm-4 ">-->
                                        <!--                                                        -->
                                        <!--                                                    </label>-->
                                        <div class="col-sm-12 p-0">
                                            <label class="" style="font-size: 13px;"> Billed From </label>
                                            <textarea id="billed_mdtxt" name="billed_mdtxt" class="form-control"
                                                        placeholder="address" style="height: 83px;"><?php echo $ven1[0]->address; ?></textarea>
                                            <?php echo form_error('address'); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-2 text-center">
                                    <button type="button" class="btn btn-primary" id="copyAdd" onclick="copyAddData();">Copy >> </button>
                                </div>

                                <div class="col-sm-5" style="margin-top: -25px;">
                                    <div class="form-group last">
                                        <!--                                                    <label for="address_mdtxt" class="col-sm-4 ">-->
                                        <!--                                                        -->
                                        <!--                                                    </label>-->
                                        <div class="col-sm-12 p-0">
                                            <label class="" style="font-size: 13px;">Shipped To </label>
                                            <textarea id="shipped_mdtxt" name="shipped_mdtxt" class="form-control"
                                                        placeholder="address" style="height: 83px;"><?php echo $ven1[0]->shippedFrom; ?></textarea>
                                            <?php echo form_error('address'); ?>
                                        </div>
                                    </div>
                                </div>

                            </fieldset>

                        </div>

                    </div>

                    <div id="additionalInfo" class="tab-pane fade in" style="padding:15px 0">

                        <div class="col-sm-12">

                            <div class="col-sm-6 ">

                                <div class="form-group">
                                    <label for="terms" class="col-sm-4 ">Terms</label>
                                    <div class="col-sm-8">
                                        <select name="terms"  id="terms" class="form-control" onchange="addTerms()" style="width: 100%">
                                            <option></option> 

                                            <option > </option >
                                            <option >Add New</option>  

                                            <?php foreach ($terms as $row) {?>

                                                <option value="<?php echo $row->terms; ?>" <?php if ($ven2[0]->terms == $row->terms) {
                                                echo 'selected';
                                            
                                            } 
                                            ?> >
                                            <?php echo $row->terms; ?>
                                                </option>                                            
                                            <?php
                                                }
                                            ?> 
                                        </select>

                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="ref" class="col-sm-4 ">Rep</label>
                                    <div class="col-sm-8">
                                        <select name="ref"  id="ref" class="form-control" onchange="addRep()"  style="width: 100%">
                                            <option></option> 
                                            <option>Add New</option>  
                                            <?php foreach ($ref as $row) { ?>
                                                <option value="<?php echo $row->cusInitial; ?>"<?php if ($ven2[0]->rep == $row->cusInitial) {
                                                echo 'selected';
                                                } ?>>
                                            <?php echo $row->cusInitial; ?></option>                                            

                                            <?php
                                                }
                                            ?> 
                                        </select>
                                    </div>
                                </div>

                                <?php 
									$districtArr = array("Jaffna","Kilinochchi","Mannar","Mullaitivu","Vavuniya","Puttalam","Kurunegala","Gampaha","Colombo","Kalutara","Anuradhapura","Polonnaruwa","Matale","Kandy","Nuwara Eliya","Kegalle","Ratnapura","Trincomalee","Batticaloa","Ampara","Badulla","Monaragala","Hambantota","Matara","Galle",);
								?>

								<div class="form-group">
									<label for="selCusDistrict" class="col-sm-4">District &nbsp;</label>
									<div class="col-sm-8">
										<select name="selCusDistrict"  id="selCusDistrict" class="form-control"  style="width: 100%">
											<option></option> 
											<?php
											for ($i = 0; $i < count($districtArr); $i++) {
												?>
													<option value="<?php echo $districtArr[$i]; ?>" <?php if( $districtArr[$i]==$ven3[0]->cus_district){echo "selected";} ?>><?php echo $districtArr[$i]; ?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>

                                <div class="form-group">
									<label for="selCusDistrict" class="col-sm-4">Site &nbsp;</label>
									<div class="col-sm-8">
										<select name="sitelist"  id="sitelist" class="form-control"  style="width: 100%">
											<option></option> 
											<?php
											foreach($site_list AS $list) {
												?>
													<option value="<?php echo  $list->siteName; ?>" <?php if($list->siteName==$ven1[0]->site){echo "selected";} ?>><?php echo $list->siteName; ?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>

                                <?php 
									$provinceArr = array("Northern","North Western","Western","North Central","Central","Sabaragamuwa","Eastern","Uva","Southern");
								?>

								<div class="form-group">
									<label for="selCusProvince" class="col-sm-4">Province&nbsp;</label>
									<div class="col-sm-8">
										<select name="selCusProvince"  id="selCusProvince" class="form-control"  style="width: 100%">
											<option></option> 
											<?php
											for ($i = 0; $i < count($provinceArr); $i++) {
												?>
													<option value="<?php echo $provinceArr[$i]; ?>" <?php if( $provinceArr[$i]==$ven3[0]->cus_province){echo "selected";} ?>><?php echo $provinceArr[$i]; ?></option>
												<?php
											}
											?> 
										</select>
									</div>
								</div>

                                
                                <div class="form-group last hide">
									<label for="selCusProvince" class="col-sm-4">Class&nbsp;</label>
									<div class="col-sm-8">
										<select name="classlist"  id="classlist" class="form-control"  style="width: 100%">
											<option></option> 
											<?php
											foreach($class_list AS $list) {
												?>
													<option value="<?php echo $list->className; ?>" <?php if($list->className==$ven1[0]->class){echo "selected";} ?>><?php echo $list->className; ?></option>
												<?php
											}
											?> 
										</select>
									</div>
								</div>


                                            
                            </div>

                            <div class="col-sm-6 ">

                                <div class="form-group">
                                    <label for="vat_no" class="col-sm-4 ">VAT No   </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" value="<?php echo $ven3[0]->fild1; ?>" name="vat_no" id="vat_no" placeholder=" vat no">
                                        <?php echo form_error('code'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="sat_no" class="col-sm-4 ">SVAT No</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" value="<?php echo $ven3[0]->fild2; ?>" name="sat_no" id="sat_no" placeholder=" sat no">
                                        <?php echo form_error('sat_no'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="crid_lim" class="col-sm-4 ">Credit Limit </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" value="<?php echo $ven3[0]->CreditLimit; ?>" name="crid_lim" id="crid_lim" onblur="convertDecimalPoint()" placeholder="">
                                        <?php echo form_error('crid_lim'); ?>
                                    </div>
                                </div>

                                <div class="form-group hide">
									<label for="txtCreditAging" class="col-sm-4 ">Credit Aging </label>
									<div class="col-sm-8">
										<input type="text" class="form-control" style="text-align: right" value="<?php echo $ven3[0]->creditAging; ?>" name="txtCreditAging" id="txtCreditAging" placeholder="Enter number of days">
										<?php echo form_error('txtCreditAging'); ?>
									</div>
								</div>

                                <div class="form-group">
                                    <label for="selCusType" class="col-sm-4">Customer Type&nbsp;<span style="color: red">*</span></label>
                                    <div class="col-sm-8">
                                        <select name="selCusType"  id="selCusType" class="form-control"  style="width: 100%" required>
                                            <option value=""></option> 
                                            <?php
                                                foreach ($cusTypeList as $row) {
                                                    ?>
                                                        <option value="<?php echo $row->cus_type; ?>"<?php if( $row->cus_type==$ven3[0]->cus_type){echo "selected";} ?>><?php echo $row->cus_type; ?></option>
                                                    <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                              

                                
								<div class="form-group last hide">
									<label class="col-sm-4 ">Active Price Rule </label>
									<div class="col-sm-8">
									<label class="switch " >
										<input type="checkbox" name="ruleStatus" value="1" <?php if($ven1[0]->ruleStatus=='1'){echo 'checked';}?>/>
										<div class="slider round"></div>
									</label>
									</div>
								</div>

                            </div>

                        </div>

                    </div>

                    <div id="documentupload" class="tab-pane fade in" style="padding:15px 0;"> 
					
						<div class="">

 

                        <?php
                                        //                                        print_r($filepath);

                                        $file_array   =   explode(",",$ven3[0]->filepath);


                                        for($z=0;$z<=5;$z++){
                                            if(isset($file_array[$z])) {

                                                $file_array2 = explode("#", $file_array[$z]);

                                                $fileName = "";
                                                $filePName = "";

                                                if (isset($file_array2[0])) {
                                                    $fileName = $file_array2[0];
                                                }
                                                if (isset($file_array2[1])) {
                                                    $filePName = $file_array2[1];
                                                }
                                            }else {
                                                $fileName = "";
                                                $filePName = "";

                                            }
                                            ?>
                                            <div class="col-sm-8">
                                                <div class="col-sm-2" style="padding-right: 0px !important;">
                                                    <button id="upload_btn" class="btn btn-default  btn-sm" type="button" onclick="uploadDropBox('filepath_s<?php echo $z;?>','filepathname_s<?php echo $z;?>');">Upload..</button>
                                                </div>
                                                <div class="col-sm-7"  style="padding-left: 0px !important;padding-right: 0px !important;">
                                                    <input type="text" class="form-control hide" name="filepath<?php echo $z;?>" value="<?php echo $fileName;?>" id="filepath_s<?php echo $z;?>" placeholder="File Path" readonly="">
                                                    <input type="text" class="form-control" name="filepathname<?php echo $z;?>" value="<?php echo $filePName;?>" id="filepathname_s<?php echo $z;?>" placeholder="File Path Name" >
                                                </div>
                                                <div class="col-sm-3">
                                                    <a href="<?php echo $fileName; ?>" target="_blank"><button class="btspann-default no-disable btn-sm" type="button" onclick="//clearfilePath('filepath_s<?php echo $z;?>');">View</button></a>
                                                    <button class="btspann-default  btn-sm" id="btn_clr"  name="btn_clr" type="button" onclick="clearfilePath('<?php echo $z;?>');"><i class="fa fa-eraser"></i></button>

                                                </div>


                                            </div>
                                        <?php }  ?>
							</div>
					
					    </div>

                </div>

                <div class="box-footer hide hidden">
                    <!--<div class="col-sm-6 btn-toolbar"></div>-->
                    <div class="col-sm-11 btn-toolbar right">
                        <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                        <button type="reset" id="remove" value="reset" name="reset" class="btn btn-warning pull-right btn-flat" ><i class="fa fa-refresh"></i> Reset </button>
                        <button type="submit" id="delete" value="remove" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>
                        <button type="submit" id="update" value="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
                        <!--<button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Submit</button>-->
                    </div>
                </div><!-- /.box-footer -->

                        <!--//==============================================================================================Models-->
                        <!--======================model Terms============================-->
            </form>
        
            <script>

                $(document).ready(function () {
                    convertDecimalPoint();
                    $("input, textarea, select").click(
                            function () {
                                //                                alert("hi");
                                //                               alert ($(this).siblings('.validation_errors').html());
                                $(this).siblings('.validation_errors').remove('');
                                $(this).parent().siblings('.validation_errors').remove('');
                            }
                    );
                });

                var status = '';// this status variable use to checkEmptyFielss function when submit button click
                
                function isCustomerExist() {

                    var customer = document.getElementById("customer_mod_txt").value;
                    // alert(customer);
                    if (customer != '') {
                        $.ajax({
                            url: "<?php echo base_url("Customer_list_control/isCustomerExist"); ?>",
                            type: 'POST',
                            data: {
                                "customer": customer,
                            },
                            success: function (data) {
                                if (data == 'exist') {
                                    alert('customer already Exist Plsase Enter Another Name');
                                    status = 'exist';
                                } else {

                                }
                                return;
                            }
                        });
                    }
                    //alert('please Enter Customer');
                }

                function checkEmptyFielss() {
                    var customer = document.getElementById("customer_mod_txt").value;
                        if (customer == '') {
                            alert('please Enter Customer');
                            validate_errors = true;
                            return false;
                        } else {
                            var curr = document.getElementById("currency_md_txt").value;
                            if (curr == '') {
                                alert('customer already Exist Plsase select Currency');
                                validate_errors = true;
                                return false;
                            } else {
                                validate_errors = false;
                                return true;
                            }

                        } 
                }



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

                function convertDecimalPoint() {
                    var cdt = document.getElementById("crid_lim").value;
                    //cdt=accounting.formatMoney(cdt);
                    document.getElementById("crid_lim").value = '';
                    cdt = accounting.formatNumber(cdt, 2, ",");
                    document.getElementById("crid_lim").value = cdt;
                    // alert(cdt);
                }

                function setCompanyName() {
                    var customer = document.getElementById("customer_mod_txt").value;
                    document.getElementById("companyName_md_txt").value = customer;
                }

                function checkEmptyFielss() {
                    var customer = document.getElementById("customer_mod_txt").value;   
                    //alert(customer);
                    if (customer == '') {
                        alert('please Enter Vendor');
                        return false;
                    }
                    else {
                        return true;
                    }
                }

                function addlines2(status) {

                    var bill_ref_row = $('#bill_ref tbody tr').length-1;
                    //  alert(bill_ref_row);
                    var bill_ref_row2=bill_ref_row+1;
                    //  if(status == 'remove'){
                    //  bill_ref_row2 = bill_ref_row - 1;

                    //  }else{
                    //      bill_ref_row2 = bill_ref_row + 1;
                    //  }
                    if (bill_ref_row2 <=2) {
                        var table = document.getElementById("bill_ref");
                        var row = table.insertRow(bill_ref_row2);

                        var cell0 = row.insertCell(0);
                        var cell1 = row.insertCell(1);

                        var cell2 = row.insertCell(2);

                        var contact = '<div class="form-group" style="margin-left: -16px;">' +
                            '<label for="customer_mod_txt"class="col-sm-3 ">Contact<span style="color:red;"></span></label>' +
                            '<div class="col-sm-3">' +
                            '<select class="form-control" name="name_title'+(bill_ref_row2)+'" id="name_title_'+(bill_ref_row2)+'" style="width: 72px;margin-left: 8px;">' +
                            '<option value="Mr">Mr</option>' +
                            '<option value="Mrs">Mrs</option>' +
                            '<option value="Miss">Miss</option>' +
                            '<option value="Dr">Dr</option>' +
                            '</select>' +
                            '</div>' +
                            '<div class="col-sm-5" style="margin-left: -11px;">' +
                            '<input type="text" class="form-control" name="name_txt'+(bill_ref_row2)+'"id="name_txt'+(bill_ref_row2)+'"style="width: 180px; float: left; margin-right: 12px"placeholder="FullName">' +
                            '</div>' +
                            '<div style="position: absolute;margin-left: 411px;">' +
                            '<button onclick="$(this).parent().closest(\'tr\').fadeOut();$(this).closest(\'tr\').find(\'input\').val();" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>' +
                            '</div>' +
                            '</div>';

                        cell0.innerHTML = contact;
                        // cell1.innerHTML = "<input type='text' onblur='calcLak(); numFormat(" + bill_ref_row + ")' name='amount_model_txt" + (bill_ref_row) + "' id='amount_model_txt" + (bill_ref_row) + "' class='form-control' style='text-align: right;'> <span id='err_msg" + (bill_ref_row) + "' class='text-danger'></span>";
                        // cell2.innerHTML = "<input type='text' name='remark_model_txt" + (bill_ref_row) + "' onblur='addlines2(" + bill_ref_row + ")' id='remark_model_txt" + (bill_ref_row) + "' class='form-control' readonly>";

                        document.getElementById("tblRWcount_bill_ref").value = bill_ref_row;
                    }
                }

                function copyAddData() {

                    var billed_val = document.getElementById('billed_mdtxt').value;
                    document.getElementById('shipped_mdtxt').value = billed_val;
                }

                function validateNumber(evt) {
                    var e = evt || window.event;
                    var key = e.keyCode || e.which;

                    if (!e.shiftKey && !e.altKey && !e.ctrlKey &&
                        // numbers
                        key >= 48 && key <= 57 ||
                        // Numeric keypad
                        key >= 96 && key <= 105 ||
                        // Backspace and Tab and Enter
                        key == 8 || key == 9 || key == 13 ||
                        // Home and End
                        key == 35 || key == 36 ||
                        // left and right arrows
                        key == 37 || key == 39 ||
                        // Del and Ins
                        key == 46 || key == 45) {
                        // input is VALID
                    }
                    else {
                        // input is INVALID
                        e.returnValue = false;
                        if (e.preventDefault) e.preventDefault();
                        // alert('only can use numbers here.');
                    }
                }
                
                function uploadDropBox(id,id2){
        file = {
            // Unique ID for the file, compatible with Dropbox API v2.
            id: "GRN",

            // Name of the file.
            name: "GRN_ITEMS.txt",

            // URL to access the file, which varies depending on the linkType specified when the
            // Chooser was triggered.
            link: "http://...",

            // Size of the file in bytes.
            bytes: 464,

            // URL to a 64x64px icon for the file based on the file's extension.
            icon: "http://...",

            // A thumbnail URL generated when the user selects images and videos.
            // If the user didn't select an image or video, no thumbnail will be included.
            thumbnailLink: "http://...?bounding_box=75&mode=fit",

            // Boolean, whether or not the file is actually a directory
            isDir: false,
        };

        options = {

            // Required. Called when a user selects an item in the Chooser.
            success: function(files) {

                if( $('#'+id).val()==''){
                    $('#'+id).val( files[0].link);
                    var file_link   =   files[0].link;
                    file_link       =   file_link.split('/');


                    $('#'+id2).val(file_link[file_link.length-1].replace("?dl=0",""));
                }else{
                    var existPath =   $('#'+id);
                    var addPath =   files[0].link;

                    existPath.val(existPath.val() + ','+ addPath);
                }

                // alert("Here's the file link: " + files[0].link)
            },

            // Optional. Called when the user closes the dialog without selecting a file
            // and does not include any parameters.
            cancel: function() {

            },

            // Optional. "preview" (default) is a preview link to the document for sharing,
            // "direct" is an expiring link to download the contents of the file. For more
            // information about link types, see Link types below.
            linkType: "preview", // or "direct"

            // Optional. A value of false (default) limits selection to a single file, while
            // true enables multiple file selection.
            multiselect: false, // or true

            // Optional. This is a list of file extensions. If specified, the user will
            // only be able to select files with these extensions. You may also specify
            // file types, such as "video" or "images" in the list. For more information,
            // see File types below. By default, all extensions are allowed.
            extensions: ['.jpg', '.png', '.jpeg','.docx','.pdf', '.xlsx'],

            // Optional. A value of false (default) limits selection to files,
            // while true allows the user to select both folders and files.
            // You cannot specify `linkType: "direct"` when using `folderselect: true`.
            folderselect: false, // or true
        };

        Dropbox.choose(options);
        Dropbox.createChooseButton(options);
    }

	function clearfilePath(id){
        $('#filepath_s'+id).val('');
        $('#filepathname_s'+id).val('');
    }
            </script>



        </div><!-- /.box-body -->

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </div><!-- /.box -->

</section><!-- /.content -->


<div id="errorModal3" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <center><h4 class="modal-title">Invalid Customer</h4></center>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <center><p>Customer Name already Exist!</p></center>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
            <!--<a href="--><?php //echo base_url();?><!--Customer_list_control/BlackList/--><?php //echo $ven1[0]->cusnum; ?><!--"><button type="button" class="btn btn-info">OK</button></a>-->
            </div>
        </div>

    </div>
</div>

<div id="errorModal" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">
    <!-- Modal content--> 
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Inactive Customer</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: left;">
        <p>Once the customer Inactive would not able to place any order. Are you sure you want to proceed.</p>
      </div>
      <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
		  <a href="<?php echo base_url();?>Customer_list_control/BlackList/<?php echo $ven1[0]->cusnum; ?>"><button type="button" class="btn btn-info">OK</button></a>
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
        <h4 class="modal-title">Safe List Customer</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: left;">
        <p>Are you sure you want to move this customer to safe list?</p>
      </div>
      <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
		  <a href="<?php echo base_url();?>Customer_list_control/SafeList/<?php echo $ven1[0]->cusnum; ?>"><button type="button" class="btn btn-info">OK</button></a>
      </div>
    </div>

  </div>
</div>