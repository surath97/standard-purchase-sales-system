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

<style>
    #bill_ref td{
        padding-bottom:9px !important;
    }
</style>

<div class="content-wrapper">

    <section class="content-header">

        <div class="col-sm-6 heading" style="">
            <h1 style="">
                <i class="fa fa-bars fa-fw"></i> Update Vendor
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

        <form class="form-horizontal validate-form" action="<?php echo base_url('Vender_list_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
                
            <input type="hidden" value="<?php echo $ven1[0]->vendernum; ?>" class="form-control"  name="id" id="id" placeholder="">
            
            <div class="box box-primary col-sm-12">

                <!-- Start=============================  -->
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#testTab">Address Info</a></li>
                    <li><a data-toggle="tab" href="#additionalInfo">Additional Info</a></li>
                    <li><a data-toggle="tab" href="#bankdetails">Bank Details</a></li>

                </ul>

                <div class="tab-content">

                    <div id="testTab" class="col-sm-12 tab-pane fade in active" style="padding-top:15px;"> 
                        
                        <div class="col-sm-6">
                            
                            <div class="form-group">
                                <label for="code_md_txt" class="col-sm-4 ">Code <?php if($st[0]->value=="1"){?><span
                                            style="color:red;">*</span><?php } ?>
                                    &nbsp;  </label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->cc; ?>" class="form-control" name="code_md_txt"
                                            id="code_md_txt" placeholder=" code"  <?php if($st[0]->value=="1"){?>required<?php } ?> <?php if (!empty($ven1[0]->cc)){?>readonly<?php } ?>>
                                    <?php echo form_error('code'); ?>
                                    <!--value="<?php // echo set_value('code_md_txt');             ?>"-->
                                </div>
                            </div>
                                        
                            <div class="form-group">
                                <label for="customer_mod_txt"
                                        class="col-sm-4 ">Vendor&nbsp;<span
                                        style="color:red;">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" onkeydown="return blockSpecialChar(event);" value="<?php echo $ven1[0]->venderName; ?>" class="form-control" name="customer_mod_txt"
                                            id="customer_mod_txt" onblur="isVenderExist()"
                                            onchange="setCompanyName()" placeholder=" name" required/>
                                    <span id="errorMsg"></span>
                                    <?php echo form_error('customer_mod_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="companyName_md_txt" class="col-sm-4 ">Company Name&nbsp;</label>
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
                                    <?php echo form_error('mPhone'); ?>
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
                                    <?php echo form_error('wPhone'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="mobile" class="col-sm-4 "style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                    <span class="col-sm-12">
                                        Mobile
                                    </span>
                                </label>
                                <div class="col-sm-8 ">
                                    <input type="text" value="<?php echo $ven1[0]->mobile; ?>" maxlength="10" onblur="checkEmptyFielss2();" onkeydown="validateNumber(event);" id="mobile" name="mobile" class="form-control"
                                            placeholder=""/>
                                    <?php echo form_error('mobile'); ?>
                                </div>
                            </div>

                            <div class="form-group last">
                                <label for="Fac_md_txt" class="col-sm-4 ">Fax &nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->fax; ?>" class="form-control" name="Fac_md_txt" onkeydown="validateNumber(event);"
                                            id="Fac_md_txt" placeholder=" fax">
                                    <?php echo form_error('name'); ?>
                                </div>
                            </div>

                            <div class="form-group hidden">
                                <label for="k" id="f" class="col-sm-4 ">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lblVenderListDetails" id="lblVenderListDetails"
                                            class="col-sm- ">&nbsp;</label>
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
                                                class="col-sm-4 ">Contact&nbsp;<span style="color:red;padding-right:108px;"></span></label>
                                                
                                            </div>
                                        </td>

                                        <td style="padding:0 5px 0 10px;width:110px;">
                                            <select class="form-control selectize" name="name_title0" id="name_title_0">
                                                <?PHP foreach ($name_titles as $name_title){?>

                                                    <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                <?PHP }?>
                                            </select>
                                            <?php //echo form_error('customer_mod_txt'); ?>
                                        </td>

                                        <td> 
                                            <div class="col-sm-10 input-group" style="width:100%;" >
                                                <input type="text" value="<?php echo $ven1[0]->contact; ?>" class="form-control" name="name_txt0"id="name_txt0"style=""
                                                                placeholder="FullName" style="float: left; margin-right: 12px">
                                                <?php echo form_error('fullName_txt'); ?>
                                                <span class="input-group-addon" style="padding:0 0 0 5px;"><button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger btn-sm" id="addContact" disabled><i class="fa fa-minus"></i> </button></span>
                                            </div>
                                        </td>
                                        <!-- <td>
                                        
                                        <button onclick="addlines2('add');" type="button" class="btn btn-success" id="addContact"><i class="fa fa-plus"></i> </button>
                                        </td> -->
                                    </tr>

                                    <tr>

                                        <td class="col-sm-4 p-0">
                                            <div class="form-group" style="">
                                                <label for="customer_mod_txt"
                                                class="col-sm-4 ">Contact&nbsp;<span style="color:red;padding-right:108px;"></span></label>
                                            </div>
                                        </td>

                                        <td style="padding:0 5px 0 10px;width:110px;">
                                                <select class="form-control" name="name_title1"id="name_title_1">
                                                        <?PHP foreach ($name_titles as $name_title){?>

                                                            <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle1==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                        <?PHP }?>
                                                </select>
                                            <?php //echo form_error('customer_mod_txt'); ?>
                                        </td>
                                        
                                        <td style=""> 
                                            <div class="col-sm-10 input-group" style="width:100%;">
                                                <input type="text" value="<?php echo $ven1[0]->contact1; ?>" class="form-control" name="name_txt1"id="name_txt1"style=""
                                                                placeholder="FullName" style="float: left; margin-right: 12px">
                                                <?php echo form_error('fullName_txt'); ?>
                                                <span class="input-group-addon" style="padding:0 0 0 5px;"><button onclick="addlines2('remove');$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger btn-sm" id="addContact"><i class="fa fa-minus"></i> </button></span>
                                            </div>
                                        </td>

                                    </tr>

                                    <tr>
                                        <td class="col-sm-4 p-0">
                                            <div class="form-group" style="">
                                                <label for="customer_mod_txt"
                                                class="col-sm-4 ">Contact&nbsp;<span style="color:red;padding-right:108px;"></span></label>
                                                
                                            </div>
                                        </td>

                                        <td style="padding:0 5px 0 10px;width:110px;">
                                                <select class="form-control" name="name_title2"id="name_title_2">
                                                        <?PHP foreach ($name_titles as $name_title){?>

                                                            <option value="<?PHP echo $name_title;?>" <?PHP if($ven1[0]->nameTitle2==$name_title) echo 'selected'; ?>><?PHP echo $name_title;?></option>

                                                        <?PHP }?>
                                                </select>
                                            <?php //echo form_error('customer_mod_txt'); ?>
                                        </td>
                                        
                                        <td> 
                                            <div class="col-sm-10 input-group" style="width:100%;">
                                                <input type="text" value="<?php echo $ven1[0]->contact2; ?>" class="form-control" name="name_txt2"id="name_txt2"style=""
                                                                placeholder="FullName" style="float: left; margin-right: 12px">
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
                                                        class="col-sm-3 ">Contact&nbsp;<span style="color:red;"></span></label>
                                                <div class="col-sm-3">
                                                    <select class="form-control" name="name_title0"id="name_title_0" style="width: 72px;margin-left: 8px;">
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
                                                        class="col-sm-3 ">Contact&nbsp;<span style="color:red;"></span></label>
                                                <div class="col-sm-3">
                                                    <select class="form-control" name="name_title1"id="name_title1" style="width: 72px;margin-left: 8px;">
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
                                                    <button onclick="$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-group" style="margin-left: -16px;">
                                                <label for="customer_mod_txt"
                                                        class="col-sm-3 ">Contact&nbsp;<span style="color:red;"></span></label>
                                                <div class="col-sm-3">
                                                    <select class="form-control" name="name_title2"id="name_title2" style="width: 72px;margin-left: 8px;">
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
                                                    <button onclick="$(this).parent().closest('tr').fadeOut();$(this).closest('tr').find('input').val('');" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>
                                                </div>
                                            </div>
                                        </td>

                                    </tr> -->

                                </tbody>

                            </table>

                            <input type="hidden" value="" class="form-control"name="tblRWcount_bill_ref" id="tblRWcount_bill_ref">

                            <div class="form-group">
                                <label for="Email_md_txt" class="col-sm-4 ">Main Email&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="email" value="<?php echo $ven1[0]->email; ?>" class="form-control" name="mEmail"
                                            id="Email_md_txt" placeholder=" ">
                                    <?php echo form_error('Email_md_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="Email_md_txt" class="col-sm-4 ">CC Email&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="email" value="<?php echo $ven1[0]->ccEmail; ?>" class="form-control" name="ccEmail"
                                            id="Email_md_txt" placeholder=" ">
                                    <?php echo form_error('Email_md_txt'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="Email_md_txt" class="col-sm-4 ">Website&nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="text" value="<?php echo $ven1[0]->webSite; ?>" class="form-control" name="web"id="web" placeholder=" website">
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
                                    &nbsp;</label>
                                <div class="col-sm-8">
                                    <select name="currency_md_txt" id="currency_md_txt" class="form-control"
                                            onchange="addCurrency()">
                                             
                                            <?php //foreach ($currencylist as $row) { ?>
                                                   <option value="<?php echo $ven2[0]->carancy; ?> "><?php echo $ven2[0]->carancy; ?></option>
                                                    
                                                   <?php //} ?>
                                    </select>
                                </div>
                            </div>
<div class="form-group">
                                            <label for="account_md_txtt" class="col-sm-4">Account
                                                &nbsp;</label>
                                            <div class="col-sm-8">
                                                <select name="account_md_txt" id="account_md_txtt" class="form-control">
                                                <option value="<?php echo $ven1[0]->acc?>" selected><?php echo $ven1[0]->acc?></option> 
                                                </select>
                                            </div>
                                        </div>
                            <div class="form-group">
                                <label for="doj_md_txt" class="col-sm-4 ">Date of Joined
                                    &nbsp;</label>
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
                                        <div class="col-sm-12">
                                            <label class="" style="font-size: 13px;"> Billed From &nbsp;</label>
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
                                        <div class="col-sm-12">
                                            <label class="" style="font-size: 13px;">Shipped From &nbsp;</label>
                                            <textarea id="shipped_mdtxt" name="shipped_mdtxt" class="form-control"
                                                        placeholder="address" style="height: 83px;"><?php echo $ven1[0]->shippedFrom; ?></textarea>
                                            <?php echo form_error('address'); ?>
                                        </div>
                                    </div>
                                </div>

                            </fieldset>

                        </div>

                    </div>

                    <div id="additionalInfo" class="tab-pane fade in" style="padding-top:20px;">

                        <div class="col-sm-12">

                            <div class="col-sm-6 ">

                                <div class="form-group">
                                    <label for="terms" class="col-sm-4 ">Terms&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="cmb_terms"  id="cmb_terms" class="form-control selectize" onchange="addTerms()" style="width: 100%">
                                            <!-- <option></option>  -->

                                            <option > </option >
                                            <option >Add New</option>  
                                            <?php
                                            foreach ($terms as $row) {
                                                ?>

                                                <option value="<?php echo $row->terms; ?>" <?php
                                                if($ven2[0]->terms == $row->terms) {
                                                    echo 'selected';
                                                }
                                                ?> ><?php echo $row->terms; ?></option>                                            

                                                <?php
                                            }
                                            ?> 
                                        </select>

                                    </div>
                                </div>
                                <!-- <?php  //print_r($ven2);?> -->
                                <div class="form-group">
									<label for="site" class="col-sm-4">Site &nbsp;</label>
									<div class="col-sm-8">
										<select name="site"  id="site" class="form-control selectize"  style="width: 100%">
											<option></option> 
											<?php
											foreach($site_list AS $list) {
												?>
													<option value="<?php echo  $list->siteName; ?>" <?php if($ven2[0]->site == $list->siteName){ echo 'selected';}?>><?php echo $list->siteName; ?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>

                                <div class="form-group hide">
									<label for="class" class="col-sm-4">Class&nbsp;</label>
									<div class="col-sm-8">
										<select name="class"  id="class" class="form-control selectize"  style="width: 100%">
											<option></option> 
											<?php
											foreach($class_list AS $list) {
												?>
													<option value="<?php echo $list->className; ?>" <?php if($ven2[0]->class == $list->className){echo 'selected';}?>><?php echo $list->className; ?></option>
												<?php
											}
											?> 
										</select>
									</div>
								</div>

                                <div class="form-group">
									<label for="venType" class="col-sm-4">Type&nbsp;<span style="color: red">*</span></label>
									<div class="col-sm-8">
										<select name="venType"  id="venType" class="form-control selectize"  style="width: 100%" required>
											<option value=""></option> 
											<?php
											foreach($ventype_list AS $list) {
												?>
													<option value="<?php echo $list->ven_type; ?>" <?php if($ven2[0]->venType == $list->ven_type){echo 'selected';}?>><?php echo $list->ven_type; ?></option>
												<?php
											}
											?> 
										</select>
									</div>
								</div>

                                <div class="form-group last">
                                    <label for="crid_lim" class="col-sm-4">Credit Limit &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" value="<?php echo $ven2[0]->creditLimit; ?>" name="crid_lim" id="crid_lim" onblur="convertDecimalPoint()" placeholder="">
                                        <?php echo form_error('crid_lim'); ?>
                                    </div>
                                </div>
                                


                                <!-- <div class="form-group">
                                        <label for="ref" class="col-sm-4 ">Rep&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="ref"  id="ref" class="form-control" onchange="addRep()">
                                        <option></option> 
                                        <option>Add New</option>  
                                <?php
                                //  foreach ($ref as $row) {
                                ?>
                                <?php
                                //  }
                                ?> 
                                    </select>
                                    </div>
                                    </div>-->
                            </div>

                            <div class="col-sm-6 ">

                                <div class="form-group">
                                    <label for="vat_no" class="col-sm-3 ">VAT No &nbsp;  </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" value="<?php echo $ven3[0]->fild1; ?>" name="vat_no" id="vat_no" placeholder=" vat no">
                                        <?php echo form_error('code'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="sat_no" class="col-sm-3 ">SVAT No&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" value="<?php echo $ven3[0]->fild2; ?>" name="sat_no" id="sat_no" placeholder=" sat no">
                                        <?php echo form_error('sat_no'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="tin_no" class="col-sm-3 ">TIN</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" value="<?php echo $ven3[0]->fild3; ?>" name="tin_no" id="tin_no" placeholder="TIN">
                                        <?php echo form_error('tin_no'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="crid_lim" class="col-sm-3 ">Registration No </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" name="reg_no" id="reg_no" value="<?php echo $ven3[0]->reg_no; ?>" placeholder="Registration No" >
                                        <?php echo form_error('reg_no'); ?>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div id="bankdetails" class="tab-pane fade in" style="padding-top:20px;">

<div class="col-sm-6 ">

    <div class="form-group">
        <label for="terms" class="col-sm-4 ">Bank Name</label>
        <div class="col-sm-8">
        <input type="text" class="form-control" style="text-align: left" name="bank_name" id="bank_name" placeholder="Bank Name" value="<?php echo $ven3[0]->bank_name; ?>">
        </div>
    </div>

    <div class="form-group">
            <label for="selCusDistrict" class="col-sm-4">Branch Name &nbsp;</label>
            <div class="col-sm-8">
            <input type="text" class="form-control" style="text-align: left" name="branch_name" id="branch_name" placeholder="Branch Name" value="<?php echo $ven3[0]->branch_name; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="selCusProvince" class="col-sm-4">Bank No&nbsp;</label>
            <div class="col-sm-8">
            <input type="text" class="form-control" style="text-align: left" name="bank_no" id="bank_no" placeholder="Bank No" value="<?php echo $ven3[0]->bank_no; ?>">
            </div>
        </div>

 </div>

</div>

                    <!-- <div id="bankInfo" class="tab-pane fade in" style="padding-top:15px;">

                        <div class="col-sm-12">

                            <div class="col-sm-6 ">

                                <div class="form-group">
                                    <label for="terms" class="col-sm-4 ">Bank Name</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id='bank_name' name="bank_name" value="<?php echo $ven3[0]->bankName; ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="ref" class="col-sm-4 ">Bank Address</label>
                                    <div class="col-sm-8">
                                            <input type="text" class="form-control" id='bank_address' name="bank_address" value="<?php echo $ven3[0]->bankAddress; ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="pl" class="col-sm-4 ">Branch Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id='branch' name="branch" value="<?php echo $ven3[0]->branch; ?>">
                                    </div>
                                </div>

                            </div>-->
                            <!-- <div class="col-sm-6 ">-->
                            <!---->
                            <!-- <div class="form-group">-->
                            <!-- <label for="vat_no" class="col-sm-4 ">Account No</label>-->
                            <!-- <div class="col-sm-7">-->
                            <!--     <input type="text" class="form-control" style="text-align: right" name="acc_no" id="acc_no" placeholder="Account No" value="--><?php //echo $ven3[0]->accNo; ?><!--">-->
                            <!--     --><?php //echo form_error('code'); ?>
                            <!-- </div>-->
                            <!-- </div>-->
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                            <!--  </div>-->

                        </div>

                    </div> 

                </div>

            </div>

            <div class="box-footer hide hidden">
                <!--<div class="col-sm-6 btn-toolbar"></div>-->
                <div class="col-sm-11 btn-toolbar right">
                    <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                    <button type="reset" value="reset" id="remove" name="reset" class="btn btn-warning pull-right btn-flat" ><i class="fa fa-refresh"></i> Reset </button>
                    <button type="submit" value="remove" id="delete" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>
                    <button type="submit" value="update" id="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
                    <!--<button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Submit</button>-->
                </div>
            </div><!-- /.box-footer -->
            
        </form>

        <script>

            $(document).ready(function () {
                $(".selectize").select2();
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
                //alert(customer);
                if (customer != '') {
                    $.ajax({
                        url: "<?php echo base_url("Vender_list_control/isVenderExist"); ?>",
                        type: 'POST',
                        data: {
                            "customer": customer,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                alert('Vendor already Exist Plsase Enter Another Name');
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
                    return false;
                } else {
                //                if (status == 'exist') {
                //                    alert('customer already Exist Plsase Enter Another Name');
                //                    return false;
                //                } else {
                    var curr = document.getElementById("currency_md_txt").value;
                    if (curr == '') {
                        alert('Vendor already Exist Please select Currency');
                        return false;
                    } else {
                        return true;
                    }
                //                }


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
                // cdt=accounting.formatMoney(cdt);
                document.getElementById("crid_lim").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("crid_lim").value = cdt;
                //alert(cdt);
            }

            // function setCompanyName() {
                //var customer = document.getElementById("customer_mod_txt").value;
                //document.getElementById("companyName_md_txt").value = customer;
            //}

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

            function addlines2() {

                var bill_ref_row = $('#bill_ref tbody tr').length-1;
                //alert(bill_ref_row);

                var bill_ref_row2 = bill_ref_row + 1;
                if (bill_ref_row2 <=2) {
                    var table = document.getElementById("bill_ref");
                    var row = table.insertRow(bill_ref_row2);

                    var cell0 = row.insertCell(0);
                    var cell1 = row.insertCell(1);

                    var cell2 = row.insertCell(2);

                    var contact = '<div class="form-group" style="margin-left: -34px;">' +
                        '<label for="customer_mod_txt"class="col-sm-4 ">Contact&nbsp;<span style="color:red;"></span></label>' +
                        '<div class="col-sm-3">' +
                        '<select class="form-control" name="name_title'+(bill_ref_row2)+'" id="name_title'+(bill_ref_row2)+'" style="width: 72px;">' +
                        '<option value="Mr">Mr</option>' +
                        '<option value="Mrs">Mrs</option>' +
                        '<option value="Miss">Miss</option>' +
                        '<option value="Dr">Dr</option>' +
                        '</select>' +
                        '</div>' +
                        '<div class="col-sm-5" style="margin-left: -18px;">' +
                        '<input type="text" class="form-control" name="name_txt'+(bill_ref_row2)+'"id="name_txt'+(bill_ref_row2)+'"style="width: 180px; float: left; margin-right: 12px"placeholder="FullName">' +
                        '</div>' +
                        '<div style="position: absolute;margin-left: 411px;">' +
                        '<button onclick="$(this).parent().closest(\'tr\').fadeOut();$(this).closest(\'tr\').find(\'input\').val();" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>' +
                        '</div>' +
                        '</div>';

                    cell0.innerHTML = contact;
                    //    cell1.innerHTML = "<input type='text' onblur='calcLak(); numFormat(" + bill_ref_row + ")' name='amount_model_txt" + (bill_ref_row) + "' id='amount_model_txt" + (bill_ref_row) + "' class='form-control' style='text-align: right;'> <span id='err_msg" + (bill_ref_row) + "' class='text-danger'></span>";
                    //
                    //    cell2.innerHTML = "<input type='text' name='remark_model_txt" + (bill_ref_row) + "' onblur='addlines2(" + bill_ref_row + ")' id='remark_model_txt" + (bill_ref_row) + "' class='form-control' readonly>";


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
                //    alert('only can use numbers here.');
                }
            }
            function isVenderExist() {

                var customer = document.getElementById("customer_mod_txt").value;
                //alert(customer);
                if (customer != '') {
                    $.ajax({
                        url: "<?php echo base_url("Vender_list_control/isVenderExist"); ?>",
                        type: 'POST',
                        data: {
                            "customer": customer,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                $('#errorModal3').modal('show');
                                //alert('Vendor already Exist Plsase Enter Another Name');
                                status = 'exist';
                            } else {

                            }
                            return;
                        }
                    });
                }
                //alert('please Enter Customer');
            }
            
            function blockSpecialChar(e){
                var k;
                document.all ? k = e.keyCode : k = e.which;
                var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
                // var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
                
                if(test==false){
                    $('#errorMsg').show();
                    document.getElementById('errorMsg').innerHTML = 'Special Characters Not Allowed.';
                                    document.getElementById('errorMsg').style.color = "Red";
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

<div id="errorModal3" class="modal fade" role="dialog" >

    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <center><h4 class="modal-title">Invalid Vendor</h4></center>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <center><p>Vendor Name already Exist!</p></center>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                <!--                <a href="--><?php //echo base_url();?><!--Customer_list_control/BlackList/--><?php //echo $ven1[0]->cusnum; ?><!--"><button type="button" class="btn btn-info">OK</button></a>-->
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
                <h4 class="modal-title">Inactive Vendor</h4>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <p>Once the vendor Inactive would not able to place any order. Are you sure you want to proceed.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
                <a href="<?php echo base_url(); ?>Vender_list_control/BlackList/<?php echo $ven1[0]->vendernum; ?>"><button type="button" class="btn btn-info">OK</button></a>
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
                <h4 class="modal-title">Safe List Vendor</h4>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <p>Are you sure you want to move this vendor to safe list?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button> 
                <a href="<?php echo base_url(); ?>Vender_list_control/SafeList/<?php echo $ven1[0]->vendernum; ?>"><button type="button" class="btn btn-info">OK</button></a>
            </div>
        </div>

    </div>
</div>