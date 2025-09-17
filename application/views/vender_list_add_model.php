<?php 
	/* ***********
	*
	* redesigned by MHP 2021/03
	*
	************* */
?>

<style>
    .control-label {

        text-align: left !important;
    }
</style>

<!-- MHP -->
<style>
    . {

        text-align: left !important;
    }
    .billedfrom{ flex:1 1 auto; }
    .copybtn{ flex:0 0 100px; }
    .shippedfrom{ flex:1 1 auto; }

    #additionalInfo .form-group-sm , #testTab .form-group-sm {
        margin-bottom : 10px;
    }

</style>



<label id="lblVenderListDetails" class="hide" style="display: none;"></label>

<?php
$st =   $this->db->query("SELECT * FROM `ven_code` LIMIT 1")->result();

?>

<!-- MHP -->
<form id="vendormod" class="form-horizontal">

    <div class="modal fade venderModal" tabindex="-1" data-backdrop="static" data-keyboard="false" id="venderModalNew"
         role="dialog">

        <!--<form id="vendormodWWW">-->
        <div class="modal-dialog modal-lg" style="width: 75%;">

            <!-- Modal content-->
            <div class="modal-content center ">

                <div class="modal-header">
                    <button type="button" class="close" onclick="clearAddNewText('venName')"
                            data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Create Vendor.</h4>
                </div>

                <?php // echo validation_errors();?>

                <div class="modal-body" style="padding-bottom : 0;">

                    <!-- Start=============================  -->
                    <ul class="nav nav-tabs"  style="margin:0 10px;">
                        <li class="active"><a aria-controls="testTab" role="tab" data-toggle="tab" href="#testTab" >Address Info</a></li>
                        <li><a aria-controls="additionalInfo" role="tab" data-toggle="tab" href="#additionalInfo">Additional Info</a></li>
                    </ul>

                    <div class="box-body tab-content" style="padding:15px 15px 0 15px!important;">

                        <div id="testTab" class="col-sm-12 tab-pane fade in active">

                            <div class="col-sm-6" style="padding-right:15px;">

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="code_md_txt" class="col-sm-4 ">Code <?php if($st[0]->value=="1"){?><span
                                                style="color:red;">*</span><?php } ?>
                                        &nbsp;  </label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors2(event);" class="form-control" name="code_md_txt" onblur="isVenderCodeExist1()"
                                            id="code_md_txt" placeholder=" code" readonly>
                                        <span id="errorMsg1"></span>
                                        <?php echo form_error('code'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="customer_mod_txt"
                                        class="col-sm-4 ">Vendor&nbsp;<span
                                            style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors3(event);" class="form-control" name="customer_mod_txt"
                                            id="customer_mod_txt" onblur="isVenderExist1()"
                                            onchange="setCompanyName()" placeholder=" name">
                                        <span id="errorMsg3"></span>
                                        <?php echo form_error('customer_mod_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="companyName_md_txt" class="col-sm-4 ">Company
                                        Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="companyName_md_txt"
                                            id="companyName_md_txt" placeholder=" company name">
                                        <?php echo form_error('companyName_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="mPhone" class="col-sm-4 "
                                        style="font-weight:10px;font-size: 14px;padding: 0;">
                                                <span class="">
                                                    Main Phone
                                                </span>
                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" maxlength="10" onblur="" onkeydown="validateNumber(event)"
                                            id="mPhone" name="mPhone" class="form-control"
                                            placeholder=""/>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="wPhone" class="col-sm-4 "
                                        style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                                <span class="">
                                                    Work Phone
                                                </span>
                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" maxlength="10" onblur="" onkeydown="validateNumber(event)"
                                            id="wPhone" name="wPhone" class="form-control"
                                            placeholder=""/>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="mobile" class="col-sm-4 "
                                        style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                                <span class="">
                                                    Mobile
                                                </span>
                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" maxlength="10" onblur="" onkeydown="validateNumber(event);"
                                            id="mobile" name="mobile" class="form-control"
                                            placeholder=""/>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="Fac_md_txt" class="col-sm-4 ">Fax &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="Fac_md_txt"
                                            id="Fac_md_txt" placeholder=" fax">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>

                            </div><!--Ene one solumn display-->

                            <div class="col-sm-6">

                                <table class="" id="bill_refs" style="margin-bottom:0 !important;width:100%">

                                    <tbody id="model_tbody" style="margin-bottom : 0 !important;">

                                        <tr>
                                            <td>

                                                <div class="form-group-sm col-sm-12 p-0" style="">

                                                    <label for="customer_mod_txt"
                                                        class="col-sm-4 ">Contact&nbsp;<span
                                                            style="color:red;"></span>
                                                    </label>

                                                    <div class="col-sm-2">
                                                        <select class="form-control" name="name_title0" id="name_title0"
                                                                style="">
                                                            <option value="Mr">Mr</option>
                                                            <option value="Mrs">Mrs</option>
                                                            <option value="Miss">Miss</option>
                                                            <option value="Dr">Dr</option>
                                                        </select>
                                                        <?php echo form_error('customer_mod_txt'); ?>
                                                    </div>

                                                    <div class="col-sm-6" style="display:flex;">
                                                        <input type="text" class="form-control" name="name_txt0"
                                                            id="name_txt0"
                                                            style="float: left; margin-right: 5px"
                                                            placeholder="FullName">

                                                        <div style="width:40px;">
                                                            <button onclick="addlinesvenAdd();" type="button" class="btn btn-success w-100" style="padding : 4px 10px !important;"
                                                                id="addContact"><i class="fa fa-plus"></i></button>
                                                        </div>
                                                        <?php echo form_error('fullName_txt'); ?>
                                                    </div>

                                                    

                                                </div>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                                <input type="hidden" value="" class="form-control" name="tblRWcount_bill_ref"
                                    id="tblRWcount_bill_refs">


                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="Email_md_txt" class="col-sm-4 ">Main Email&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="email" class="form-control" name="mEmail"
                                            id="mEmail" placeholder=" ">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="Email_md_txt" class="col-sm-4 ">CC Email&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="email" class="form-control" name="ccEmail"
                                            id="ccEmail" placeholder=" ">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="Email_md_txt" class="col-sm-4 ">Website&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" value="http://www." class="form-control" name="web" id="web"
                                            placeholder=" website">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="printName" class="col-sm-4 "
                                        style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                            
                                                    Print Name On Cheque

                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" id="printName" name="printName" class="form-control"
                                            placeholder="Print Name"/>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="currency_md_txt" class="col-sm-4 ">Currency
                                        &nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="currency_md_txt" id="currency_md_txt" class="form-control"
                                                onchange="addCurrency()">
                                            
                                            <?php
                                            foreach ($currency as $row) {
                                                ?>

                                                <option value="<?php echo $row->curanSymble; ?>" <?PHP if($row->curanSymble == $this->myCompanyData->currency) echo 'selected';?>><?php echo $row->curanSymble; ?></option>

                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-12 p-0" style="">

                                <fieldset class=" well the-fieldset form-group-sm">

                                    <legend class="the-legend" style="font-size: 14px;margin-bottom:0px;"><b>Address Details</b></legend>
                                    
                                    <div class="row" style="margin:0 15px !important;;display:flex;">
                                    
                                        <div class="billedfrom" style="">
                                            <div class="form-group">
                                                <div class="col-sm-12">
                                                    <label class="" style="font-size: 13px;"> Billed From
                                                        &nbsp;</label>
                                                            <textarea id="billed_mdtxt" name="billed_mdtxt"
                                                                    class="form-control"
                                                                    placeholder="address"
                                                                    style="height: 83px;"></textarea>
                                                    <?php echo form_error('address'); ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="copybtn" style="text-align:center;">
                                            <button type="button" class="btn btn-primary" id="copyAdd"
                                                    onclick="copyAddData();">Copy >>
                                            </button>
                                        </div>

                                        <div class="shippedfrom" style="/*margin-top: -25px*/; /*margin-left: 37px;*/">
                                            <div class="form-group">
                                                <div class="col-sm-12">
                                                    <label class="" style="font-size: 13px;">Shipped From
                                                        &nbsp;</label>
                                                            <textarea id="shipped_mdtxt" name="shipped_mdtxt"
                                                                    class="form-control"
                                                                    placeholder="address"
                                                                    style="height: 83px;"></textarea>
                                                    <?php echo form_error('address'); ?>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </fieldset>

                            </div>

                        </div>
                        
                        <div id="additionalInfo" class="tab-pane fade  ">

                            <div class="col-sm-6 " style="padding-right:15px;">

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="terms" class="col-sm-4 ">Terms&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="cmb_terms" id="cmb_terms" class="form-control"
                                                onchange="addTerms()">
                                            <option></option>

                                            <option></option>
                                            <option>Add New</option>
                                            <?php
                                            foreach ($terms as $row) {
                                                ?>

                                                <option
                                                    value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

                                                <?php
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-6 ">

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="vat_no" class="col-sm-4 ">VAT No &nbsp;  </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right"
                                                name="vat_no" id="vat_no" placeholder=" vat no">
                                        <?php echo form_error('code'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="sat_no" class="col-sm-4 ">SVAT No&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right"
                                                name="sat_no" id="sat_no" placeholder=" sat no">
                                        <?php echo form_error('sat_no'); ?>
                                    </div>
                                </div>

                                <div class="form-group-sm col-sm-12 p-0">
                                    <label for="crid_lim" class="col-sm-4 ">Credit Limit &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right"
                                                name="crid_lim" id="crid_lim" placeholder=""
                                                onblur="convertDecimalPoint()">
                                        <?php echo form_error('crid_lim'); ?>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="box-footer ">
                    <div class="col-sm-12 btn-toolbar right" style="margin-right:">
                        <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                        <button type="reset" value="remove" name="remove" class="btn btn-warning pull-right " style="width: 75px;"><i
                                class="fa fa-eraser"></i> Reset
                        </button>

                        <button type="button" value="sv_c" name="save_close" class="btn btn-info pull-right "
                                data-dismiss="modal" style="width: 75px;"><i class="fa fa-arrow-circle-up"></i>Close
                        </button>
                        <button type="button" id="save_vender_model" onclick="addVendorModelData();" value="sv_nw"
                                name="save_new" class="btn btn-success pull-right " style="width: 75px;"><i
                                class="fa fa-arrow-circle-up"></i> Save
                        </button>
                    </div>
                </div>
                <!--//==============================================================================================Models-->
                <!--======================model Terms============================-->
                <div class="modal fade termsModal " tabindex="-1" style="z-index: 100000" data-backdrop="static"
                     data-keyboard="false" id="termsModal" role="dialog">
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
                                    <div class="col-sm-7">
                                        <input type="text" class="form-control" name="txtterms" id="txtterms">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtNetDu" class="col-sm-3 control-label">Net Due In&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtNetDu" id="txtNetDu">
                                    </div>
                                    <label class="col-sm-3">days</label>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_prsnt" class="col-sm-3 control-label">Discount Percentage is&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtDisc_prsnt" id="txtDisc_prsnt">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_paid" class="col-sm-3 control-label">Discount if paid within&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control col-sm-8" name="txtDisc_paid"
                                               id="txtDisc_paid">
                                        <label for="termsDetails" id="termsDetails" class="col-sm- control-label">
                                            &nbsp;</label>
                                    </div>
                                    <label class="col-sm-3">days</label>

                                </div>
                            </div>

                            <div class="flex-columns">
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button" id="btnSaveterms" name="btnSaveterms"
                                                class="btn btn-info oredrBy " onclick="saveTermsPopup()"><i
                                                class="fa fa-arrow-circle-up"></i> Save & New
                                        </button>
                                        <button type="button" id="btnSaveterms" name="btnSaveterms"
                                                class="btn btn-success " data-dismiss="modal"
                                                onclick="saveTermsPopup()"><i class="fa fa-arrow-circle-up"></i> Save &
                                            Close
                                        </button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Rep============================-->

                <!--======================model Currency============================-->
                <div class="modal fade currencyModal " tabindex="-1" data-backdrop="static" data-keyboard="false"
                     id="currencyModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Currency List</h4>
                            </div>
                            <div class="modal-body">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="curr_" class="col-sm-4 control-label">Name &nbsp; <span
                                                style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="curr_name" id="curr_name"
                                                   placeholder=" currency name">
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="curr_Symbols" class="col-sm-4 control-label">Symbols &nbsp; <span
                                                style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" maxlength="3" name="curr_symbols"
                                                   id="curr_Symbols" placeholder=" symbols">
                                            <?php echo form_error('curr_Symbols'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="curr_rate" class="col-sm-4 control-label">Rate &nbsp; <span
                                                style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="number" class="form-control" name="curr_rate" id="curr_rate"
                                                   placeholder=" rate">
                                            <?php echo form_error('rate'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="desc" class="col-sm-4 control-label">
                                            Description &nbsp;
                                        </label>
                                        <div class="col-sm-8">
                                            <textarea id="curr_description" name="curr_description" class="form-control"
                                                      placeholder="description"></textarea>
                                            <?php echo form_error('curr_description'); ?>
                                            <label for="currDetails" id="currDetails" class="col-sm- control-label">
                                                &nbsp;</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-columns">
                                    <div class=" modal-footer">
                                        <!--<div class="navbar-header">-->
                                        <div class="col-sm-12">
                                            <button type="button" id="btnSaveClass" name="btnSaveClass"
                                                    class="btn btn-info oredrBy " onclick="saveAddCurrencyPopup()"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & New
                                            </button>
                                            <button type="button" id="btnSaveClass" class="btn btn-success "
                                                    data-dismiss="modal" onclick="saveAddCurrencyPopup()"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & Close
                                            </button>
                                            <!--                                </div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </div>
        <!--</form>-->
    </div>
</form>
<!-- MHP -->

<form id="vendormod" class="form-horizontal">
    <div class="modal fade venderModal  " tabindex="-1" data-backdrop="static" data-keyboard="false" id="venderModalNew_Old"
         role="dialog">
        <!--<form id="vendormodWWW">-->
        <div class="modal-dialog modal-lg" style="width: 75%;">

            <!-- Modal content-->
            <div class="modal-content center ">

                <div class="modal-header">
                    <button type="button" class="close" onclick="clearAddNewText('venName')"
                            data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Create Vendor</h4>
                </div>
                <?php // echo validation_errors();?>
                <div class="modal-body">
                    <!-- Start=============================  -->
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#testTab">Address Info</a></li>
                        <li><a data-toggle="tab" href="#additionalInfo">Additional Info</a></li>

                    </ul>
                    <br>
                    <div class="box-body tab-content">

                        <div id="additionalInfo_1" class="tab-pane fade ">
                            <div class="col-sm-12">
                                <div class="col-sm-6 ">
                                    <div class="form-group">
                                        <label for="terms" class="col-sm-4 control-label">Terms&nbsp;</label>
                                        <div class="col-sm-8">
                                            <select name="cmb_terms" id="cmb_terms" class="form-control"
                                                    onchange="addTerms()">
                                                <option></option>

                                                <option></option>
                                                <option>Add New</option>
                                                <?php
                                                foreach ($terms as $row) {
                                                    ?>

                                                    <option
                                                        value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

                                                    <?php
                                                }
                                                ?>
                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 ">

                                    <div class="form-group">
                                        <label for="vat_no" class="col-sm-3 control-label">VAT No &nbsp;  </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" style="text-align: right"
                                                   name="vat_no" id="vat_no" placeholder=" vat no">
                                            <?php echo form_error('code'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="sat_no" class="col-sm-3 control-label">SVAT No&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" style="text-align: right"
                                                   name="sat_no" id="sat_no" placeholder=" sat no">
                                            <?php echo form_error('sat_no'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="crid_lim" class="col-sm-3 control-label">Credit Limit &nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" style="text-align: right"
                                                   name="crid_lim" id="crid_lim" placeholder=""
                                                   onblur="convertDecimalPoint()">
                                            <?php echo form_error('crid_lim'); ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div id="testTab_1" class="col-sm-12 tab-pane fade in active">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="code_md_txt" class="col-sm-4 control-label">Code <?php if($st[0]->value=="1"){?><span
                                                style="color:red;">*</span><?php } ?>
                                        &nbsp;  </label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors2(event);" class="form-control" name="code_md_txt" onblur="isVenderCodeExist1()"
                                               id="code_md_txt" placeholder=" code" readonly>
                                        <span id="errorMsg1"></span>
                                        <?php echo form_error('code'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="customer_mod_txt"
                                           class="col-sm-4 control-label">Vendor&nbsp;<span
                                            style="color:red;">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors3(event);" class="form-control" name="customer_mod_txt"
                                               id="customer_mod_txt" onblur="isVenderExist1()"
                                               onchange="setCompanyName()" placeholder=" name">
                                        <span id="errorMsg3"></span>
                                        <?php echo form_error('customer_mod_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="companyName_md_txt" class="col-sm-4 control-label">Company
                                        Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="companyName_md_txt"
                                               id="companyName_md_txt" placeholder=" company name">
                                        <?php echo form_error('companyName_md_txt'); ?>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="mPhone" class="col-sm-4 control-label"
                                           style="font-weight:10px;font-size: 14px;padding: 0;">
                                                <span class="col-sm-12">
                                                    Main Phone
                                                </span>
                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" maxlength="10" onblur="" onkeydown="validateNumber(event)"
                                               id="mPhone" name="mPhone" class="form-control"
                                               placeholder=""/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="wPhone" class="col-sm-4 control-label"
                                           style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                                <span class="col-sm-12">
                                                    Work Phone
                                                </span>

                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" maxlength="10" onblur="" onkeydown="validateNumber(event)"
                                               id="wPhone" name="wPhone" class="form-control"
                                               placeholder=""/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="mobile" class="col-sm-4 control-label"
                                           style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                                <span class="col-sm-12">
                                                    Mobile
                                                </span>
                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" maxlength="10" onblur="" onkeydown="validateNumber(event);"
                                               id="mobile" name="mobile" class="form-control"
                                               placeholder=""/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="Fac_md_txt" class="col-sm-4 control-label">Fax &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="Fac_md_txt"
                                               id="Fac_md_txt" placeholder=" fax">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>

                            </div><!--Ene one solumn display-->

                            <div class="col-sm-6">

                                <table class="" id="bill_refs">
                                    <tbody id="model_tbody">
                                    <tr>
                                        <td>
                                            <div class="form-group" style="margin-left: -16px;">
                                                <label for="customer_mod_txt"
                                                       class="col-sm-3 control-label">Contact&nbsp;<span
                                                        style="color:red;"></span></label>
                                                <div class="col-sm-3">
                                                    <select class="form-control" name="name_title0" id="name_title0"
                                                            style="width: 72px;margin-left: 8px;">
                                                        <option value="Mr">Mr</option>
                                                        <option value="Mrs">Mrs</option>
                                                        <option value="Miss">Miss</option>
                                                        <option value="Dr">Dr</option>
                                                    </select>
                                                    <?php echo form_error('customer_mod_txt'); ?>
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -11px;">
                                                    <input type="text" class="form-control" name="name_txt0"
                                                           id="name_txt0"
                                                           style="width: 180px; float: left; margin-right: 12px"
                                                           placeholder="FullName">
                                                    <?php echo form_error('fullName_txt'); ?>
                                                </div>
                                                <div style="position: absolute;margin-left: 411px;">
                                                    <button onclick="addlinesvenAdd();" type="button" class="btn btn-success"
                                                            id="addContact"><i class="fa fa-plus"></i></button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <input type="hidden" value="" class="form-control" name="tblRWcount_bill_ref"
                                       id="tblRWcount_bill_refs">


                                <div class="form-group">
                                    <label for="Email_md_txt" class="col-sm-3 control-label">Main Email&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="email" class="form-control" name="mEmail"
                                               id="mEmail" placeholder=" ">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="Email_md_txt" class="col-sm-3 control-label">CC Email&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="email" class="form-control" name="ccEmail"
                                               id="ccEmail" placeholder=" ">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="Email_md_txt" class="col-sm-3 control-label">Website&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" value="http://www." class="form-control" name="web" id="web"
                                               placeholder=" website">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="printName" class="col-sm-3 control-label"
                                           style="font-weight:10px; font-weight: 0;font-size: 14px;padding: 0;">
                                                <span class="col-sm-12">
                                                    Print Name
                                                </span>
                                                <span class="col-sm-12">
                                                    On Cheque
                                                </span>

                                    </label>
                                    <div class="col-sm-8 ">
                                        <input type="text" id="printName" name="printName" class="form-control"
                                               placeholder="Print Name"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="currency_md_txt" class="col-sm-3 control-label">Currency
                                        &nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="currency_md_txt" id="currency_md_txt" class="form-control"
                                                onchange="addCurrency()">
                                            
                                            <?php
                                            foreach ($currency as $row) {
                                                ?>

                                                <option value="<?php echo $row->curanSymble; ?>" <?PHP if($row->curanSymble == $this->myCompanyData->currency) echo 'selected';?>><?php echo $row->curanSymble; ?></option>

                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-12" style="">
                                <fieldset class=" well the-fieldset form-group-sm">
                                    <legend class="the-legend" style="font-size: 14px;"><b>Address Details</b></legend>
                                    <div class="col-sm-5" style="margin-top: -25px;">
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <label class="control-label" style="font-size: 13px;"> Billed From
                                                    &nbsp;</label>
                                                        <textarea id="billed_mdtxt" name="billed_mdtxt"
                                                                  class="form-control"
                                                                  placeholder="address"
                                                                  style="height: 83px;"></textarea>
                                                <?php echo form_error('address'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-1">
                                        <button type="button" class="btn btn-primary" id="copyAdd"
                                                onclick="copyAddData();">Copy >>
                                        </button>
                                    </div>

                                    <div class="col-sm-5" style="margin-top: -25px; margin-left: 37px;">
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <label class="control-label" style="font-size: 13px;">Shipped From
                                                    &nbsp;</label>
                                                        <textarea id="shipped_mdtxt" name="shipped_mdtxt"
                                                                  class="form-control"
                                                                  placeholder="address"
                                                                  style="height: 83px;"></textarea>
                                                <?php echo form_error('address'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                        </div>
                    </div>

                </div>
                <div class="box-footer ">
                    <div class="col-sm-11 btn-toolbar right">
                        <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                        <button type="reset" value="remove" name="remove" class="btn btn-warning pull-right " style="width: 75px;"><i
                                class="fa fa-eraser"></i> Reset
                        </button>

                        <button type="button" value="sv_c" name="save_close" class="btn btn-info pull-right "
                                data-dismiss="modal" style="width: 75px;"><i class="fa fa-arrow-circle-up"></i>Close
                        </button>
                        <button type="button" id="save_vender_model" onclick="addVendorModelData();" value="sv_nw"
                                name="save_new" class="btn btn-success pull-right " style="width: 75px;"><i
                                class="fa fa-arrow-circle-up"></i> Save
                        </button>
                    </div>
                </div>
                <!--//==============================================================================================Models-->
                <!--======================model Terms============================-->
                <div class="modal fade termsModal " tabindex="-1" style="z-index: 100000" data-backdrop="static"
                     data-keyboard="false" id="termsModal" role="dialog">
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
                                    <div class="col-sm-7">
                                        <input type="text" class="form-control" name="txtterms" id="txtterms">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtNetDu" class="col-sm-3 control-label">Net Due In&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtNetDu" id="txtNetDu">
                                    </div>
                                    <label class="col-sm-3">days</label>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_prsnt" class="col-sm-3 control-label">Discount Percentage is&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtDisc_prsnt" id="txtDisc_prsnt">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtDisc_paid" class="col-sm-3 control-label">Discount if paid within&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control col-sm-8" name="txtDisc_paid"
                                               id="txtDisc_paid">
                                        <label for="termsDetails" id="termsDetails" class="col-sm- control-label">
                                            &nbsp;</label>
                                    </div>
                                    <label class="col-sm-3">days</label>

                                </div>
                            </div>

                            <div class="flex-columns">
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button" id="btnSaveterms" name="btnSaveterms"
                                                class="btn btn-info oredrBy " onclick="saveTermsPopup()"><i
                                                class="fa fa-arrow-circle-up"></i> Save & New
                                        </button>
                                        <button type="button" id="btnSaveterms" name="btnSaveterms"
                                                class="btn btn-success " data-dismiss="modal"
                                                onclick="saveTermsPopup()"><i class="fa fa-arrow-circle-up"></i> Save &
                                            Close
                                        </button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Rep============================-->

                <!--======================model Currency============================-->
                <div class="modal fade currencyModal " tabindex="-1" data-backdrop="static" data-keyboard="false"
                     id="currencyModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Currency List</h4>
                            </div>
                            <div class="modal-body">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="curr_" class="col-sm-4 control-label">Name &nbsp; <span
                                                style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name="curr_name" id="curr_name"
                                                   placeholder=" currency name">
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="curr_Symbols" class="col-sm-4 control-label">Symbols &nbsp; <span
                                                style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" maxlength="3" name="curr_symbols"
                                                   id="curr_Symbols" placeholder=" symbols">
                                            <?php echo form_error('curr_Symbols'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="curr_rate" class="col-sm-4 control-label">Rate &nbsp; <span
                                                style="color:red;">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="number" class="form-control" name="curr_rate" id="curr_rate"
                                                   placeholder=" rate">
                                            <?php echo form_error('rate'); ?>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="desc" class="col-sm-4 control-label">
                                            Description &nbsp;
                                        </label>
                                        <div class="col-sm-8">
                                            <textarea id="curr_description" name="curr_description" class="form-control"
                                                      placeholder="description"></textarea>
                                            <?php echo form_error('curr_description'); ?>
                                            <label for="currDetails" id="currDetails" class="col-sm- control-label">
                                                &nbsp;</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-columns">
                                    <div class=" modal-footer">
                                        <!--<div class="navbar-header">-->
                                        <div class="col-sm-12">
                                            <button type="button" id="btnSaveClass" name="btnSaveClass"
                                                    class="btn btn-info oredrBy " onclick="saveAddCurrencyPopup()"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & New
                                            </button>
                                            <button type="button" id="btnSaveClass" class="btn btn-success "
                                                    data-dismiss="modal" onclick="saveAddCurrencyPopup()"><i
                                                    class="fa fa-arrow-circle-up"></i> Save & Close
                                            </button>
                                            <!--                                </div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </div>
        <!--</form>-->
    </div>
</form>
<!--//==============================================================================================Models-->
<script>    
    //below functions are used for insert add new vendor trough model

    function isVenderExist1() {

        var customer = document.getElementById("customer_mod_txt").value;
    //                            alert(customer);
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
                        //alert('Vender already Exist Plsase Enter Another Name');
                        status = 'exist';
                        statusVen = 'exist';
                    } else {
                        statusVen = '';
                    }
                    return;
                }
            });
        }
    //                            alert('please Enter Customer');
    }

    function isVenderCodeExist1() {

        var customer = document.getElementById("code_md_txt").value;
    //                            alert(customer);
        if (customer != '') {
            $.ajax({
                url: "<?php echo base_url("Vender_list_control/isVenderCodeExist1"); ?>",
                type: 'POST',
                data: {
                    "cc": customer,
                },
                success: function (data) {
                    if (data == 'exist') {
                        $('#errorModal5').modal('show');
                        //alert('Vender already Exist Plsase Enter Another Name');
                        statusCC = 'exist';
                        statusVenCC = 'exist';
                    } else {
                        statusVenCC = '';
                    }
                    return;
                }
            });
        }
    //                            alert('please Enter Customer');
    }

    function setCompanyName() {
        var customer = document.getElementById("customer_mod_txt").value;
        document.getElementById("companyName_md_txt").value = customer;
    }
    function addlinesvenAdd() {

        var bill_ref_row = $('#bill_refs tbody tr').length - 1;

        var bill_ref_row2 = bill_ref_row + 1;
        if (bill_ref_row2 <= 2) {
            var table = document.getElementById("bill_refs");
            var row = table.insertRow(bill_ref_row2);

            var cell0 = row.insertCell(0);
            var cell1 = row.insertCell(1);

            var cell2 = row.insertCell(2);

            var contact = '<div class="form-group" style="margin-left: -16px;">' +
                '<label for="customer_mod_txt"class="col-sm-3 control-label">Contact&nbsp;<span style="color:red;"></span></label>' +
                '<div class="col-sm-3">' +
                '<select class="form-control" name="name_title' + (bill_ref_row2) + '" id="name_title' + (bill_ref_row2) + '" style="width: 72px;margin-left: 8px;">' +
                '<option value="mr">Mr</option>' +
                '<option value="mrs">Mrs</option>' +
                '<option value="miss">Miss</option>' +
                '<option value="dr">Dr</option>' +
                '</select>' +
                '</div>' +
                '<div class="col-sm-5" style="margin-left: -11px;">' +
                '<input type="text" class="form-control" name="name_txt' + (bill_ref_row2) + '"id="name_txt' + (bill_ref_row2) + '"style="width: 180px; float: left; margin-right: 12px"placeholder="FullName">' +
                '</div>' +
                '<div style="position: absolute;margin-left: 411px;">' +
                '<button onclick="$(this).parent().closest(\'tr\').fadeOut();$(this).closest(\'tr\').find(\'input\').val(\'\');" type="button" class="btn btn-danger" id="addContact"><i class="fa fa-minus"></i> </button>' +
                '</div>' +
                '</div>';

            cell0.innerHTML = contact;

            document.getElementById("tblRWcount_bill_refs").value = bill_ref_row;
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
    //                                alert('only can use numbers here.');
        }
    }
    var statusVen;
    var statusVenCC;
    function addVendorModelData() {

        var code_md_txt = document.getElementById('code_md_txt').value;
        var customer_mod_txt = document.getElementById('customer_mod_txt').value;
        var companyName_md_txt = document.getElementById('companyName_md_txt').value;
        var mPhone = document.getElementById('mPhone').value;
        var wPhone = document.getElementById('wPhone').value;
        var mobile = document.getElementById('mobile').value;
        var Fac_md_txt = document.getElementById('Fac_md_txt').value;
        var name_title0 = document.getElementById('name_title0').value;
        var name_txt0 = document.getElementById('name_txt0').value;

        <?php if($st[0]->value=="1"){?>

        if(code_md_txt==""){

            $('#errorModal44').modal('show');
            return false;
        }

        <?php } ?>

        if (document.getElementById('name_title1'))
            var name_title1 = document.getElementById('name_title1').value;
        else
            var name_title1 = '';

        if (document.getElementById('name_txt1'))
            var name_txt1 = document.getElementById('name_txt1').value;
        else
            var name_txt1 = 0;

        if (document.getElementById('name_title2'))
            var name_title2 = document.getElementById('name_title2').value;
        else
            var name_title2 = '';

        if (document.getElementById('name_txt2'))
            var name_txt2 = document.getElementById('name_txt2').value;
        else
            var name_txt2 = '';

        var mEmail = document.getElementById('mEmail').value;
        var ccEmail = document.getElementById('ccEmail').value;
        var web = document.getElementById('web').value;
        var printName = document.getElementById('printName').value;
        var currency_md_txt = document.getElementById('currency_md_txt').value;
        var billed_mdtxt = document.getElementById('billed_mdtxt').value;
        var shipped_mdtxt = document.getElementById('shipped_mdtxt').value;

        var cmb_terms = document.getElementById('cmb_terms').value;
        var vat_no = document.getElementById('vat_no').value;
        var sat_no = document.getElementById('sat_no').value;
        var crid_lim = document.getElementById('crid_lim').value;

     //   isVenderExist1();
      //  isVenderCodeExist1();
    //        alert(statusVen);
        if (statusVen == 'exist') {
    //            statusVen ='';
            $('#errorModal3').modal('show');
        }else if(statusVenCC == 'exist'){

            $('#errorModal5').modal('show');
        }
        else if (customer_mod_txt != '' && statusVen != 'exist' && statusVenCC != 'exist') {

            $.ajax({
                url: "<?php echo base_url("Vender_list_control/save_model_vender"); ?>",
                type: 'POST',
                data: {
                    "customer_mod_txt": customer_mod_txt,
                    "companyName_md_txt": companyName_md_txt,
                    "mPhone": mPhone,
                    "wPhone": wPhone,
                    "mobile": mobile,
                    "name_txt0": name_txt0,
                    "name_title0": name_title0,
                    "contact1": name_txt1,
                    "nameTitle1": name_title1,
                    "contact2": name_txt2,
                    "nameTitle2": name_title2,
                    "mEmail": mEmail,
                    "web": web,
                    "ccEmail": ccEmail,
                    "Fac_md_txt": Fac_md_txt,
                    "billed_mdtxt": billed_mdtxt,
                    "shipped_mdtxt": shipped_mdtxt,
                    "code_md_txt": code_md_txt,
                    "printName": printName,
    //                    "cc"			: code_md_txt,
                    "cmb_terms": cmb_terms,
                    "currency_md_txt": currency_md_txt,
                    "crid_lim": crid_lim,
                    "vat_no": vat_no,
                    "sat_no": sat_no,
                    "save": 'save_vender_model_de'
                },
                success: function (data) {

                    $('#venderModalNew').modal('hide');
                    var select = document.getElementById("venName"),
                        opt = document.createElement("option");
                    opt.value = customer_mod_txt;
                    opt.textContent = customer_mod_txt;
                    select.appendChild(opt);
                    $('select[id="venName"] option[value="' + customer_mod_txt + '"]').attr("selected", "selected");
                    $(".selectize").select2();
                    getUserOtherDetails();
                    get_vendor_serial();
                    refreshAllSelect();
                }
            });
        } else {
            $('#errorModal4').modal('show');
            get_vendor_serial();
        }
    }

    function clearAddNewText(inputName) {
        document.getElementById(inputName).value = '';
        document.getElementById(inputName).text = '';
    }
    
    function blockSpecialCharactors2(e){
                        var k;
                        document.all ? k = e.keyCode : k = e.which;
                        var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
    //                        var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
                        
                        if(test==false){
                            $('#errorMsg1').show();
                             document.getElementById('errorMsg1').innerHTML = 'Special Characters Not Allowed.';
                                            document.getElementById('errorMsg1').style.color = "Red";
                                           $('#errorMsg1').delay(1000).fadeOut();
                        }
                        return test;
                        
                        }
    function blockSpecialCharactors3(e){
                        var k;
                        document.all ? k = e.keyCode : k = e.which;
                        var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
    //                        var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
                        
                        if(test==false){
                            $('#errorMsg3').show();
                             document.getElementById('errorMsg3').innerHTML = 'Special Characters Not Allowed.';
                                            document.getElementById('errorMsg3').style.color = "Red";
                                           $('#errorMsg3').delay(1000).fadeOut();
                        }
                        return test;
                        
                        }
                        
                        $("#venName").on('change',function () {
                            if ($(this).find(':selected').text() == 'Add New') {

                                if (typeof get_customer_serial === "function")
                                {
                                    get_customer_serial();
                                    // Do something
                                }
                                if (typeof get_vendor_serial === "function")
                                {
                                    get_vendor_serial();
                                    // Do something
                                }
                            }
                        });


    function get_vendor_serial() {
            $.ajax({
                url: "<?php echo base_url("Vender_list_control/get_vendor_serial"); ?>",
                type: 'POST',
                data: {
                },
                success: function (data) {
                    var json_data   =   JSON.parse(data);

                    $("#vendormod #code_md_txt").val(json_data['serial']);
                }
            });
    }
</script>

<div id="errorModal3" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <center><h4 class="modal-title">Invalid Vendor</h4></center>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <center><p>Vendor Name already Exist!</p></center>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal"  class="btn btn-primary" id="ok">OK</button>

            </div>
        </div>

    </div>
</div>
<div id="errorModal4" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <center><h4 class="modal-title">Invalid Vendor</h4></center>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <center><p>Vendor Name Cannot be Empty.</p></center>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal"  class="btn btn-primary" id="ok">OK</button>
            </div>
        </div>

    </div>
</div>
<div id="errorModal44" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <center><h4 class="modal-title">Invalid Vendor</h4></center>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <center><p>Vendor code Cannot be Empty.</p></center>
            </div>
            <div class="modal-footer">
                <button type="button"   data-dismiss="modal"  class="btn btn-primary" id="ok">OK</button>
            </div>
        </div>

    </div>
</div>

<div id="errorModal5" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <center><h4 class="modal-title">Invalid Vendor Code</h4></center>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <center><p>Vendor Code already Exist!</p></center>
            </div>
            <div class="modal-footer">
                <button type="button"  data-dismiss="modal"  class="btn btn-primary" id="ok">OK</button>

            </div>
        </div>

    </div>
</div>

<script>

    function selectTab() {
        // var additionalInfo_tab = document.getElementById('additionalInfo_ListItem');
        // var test_Tab = document.getElementById('TestTab_ListItem');

        // console.log(additionalInfo_tab);
        // console.log(test_Tab);
        console.log('hit');
    }

</script>