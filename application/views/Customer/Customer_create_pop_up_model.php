<style>
    .form-control {
        border-radius: 4px !important;
    }
</style>

<!--======================model customer List============================-->
<form id="customermod" class="form-horizontal  center ">
    <div class="modal fade venderModal  " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="venderModal" role="dialog"> 
        <!--<form id="vendormodWWW">-->
        <div class=" modal-lg modal-dialog center ">

            <!-- Modal content-->
            <div class="  modal-content  center ">

                <div class="modal-header">
                    <button type="button" class="close" onclick="clearAddNewText('venName');" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Customer List</h4>
                </div>
                <div class="modal-body" style="padding-bottom: 0px;">
                    <!-- Start=============================  -->
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#addressInfo">Address Info</a></li>
                        <li><a data-toggle="tab" href="#additionalInfo">Additional Info</a></li>

                    </ul>
                    <br>
                    <div class="box-body tab-content" style="">
                        <div id="addressInfo" class="col-sm-12 tab-pane fade in active" style="padding-left: 0px;padding-right: 0px;">
                            <div class="col-sm-6" style="padding:0 20px;">
                                
                                <div class="form-group">
                                    <label for="code_md_txt" class="col-sm-4 control-label">Code &nbsp; &nbsp;<span style="color:red;" >*</span> </label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors5(event);"  class="form-control" name="code_md_txt" id="code_md_txt" placeholder=" code" readonly />
                                        <?php echo form_error('code'); ?>
                                        <span id="errorMsg5"></span>
                                        <!--value="<?php // echo set_value('code_md_txt');                                                                                   ?>"-->
                                    </div>
                                </div>
                                
                            
                                <div class="form-group">
                                    <label for="customer_mod_txt" class="col-sm-4 control-label">Customer&nbsp;<span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" onkeydown="return blockSpecialCharactors3(event);" class="form-control" name="customer_mod_txt" id="customer_mod_txt" onblur="isVenderExist()"  placeholder=" name">
                                        <span id="errorMsg1"></span>
                                            <?php echo form_error('customer_mod_txt'); ?>
                                            <input type="hidden" id="txtcusName" class="form-control" name="" readonly>
                                    </div>
                                </div>

                                

                                <div class="form-group">
                                    <label for="companyName_md_txt" class="col-sm-4 control-label">Company Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="companyName_md_txt" id="companyName_md_txt" placeholder=" company name">
                                        <?php echo form_error('companyName_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="phone_md_txt" class="col-sm-4 control-label">Main Phone&nbsp; </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="phone_md_txt" id="phone_md_txt" placeholder=" phone">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="workphone_md_txt" class="col-sm-4 control-label">Work Phone&nbsp; </label>
                                    <div class="col-sm-8">
                                    <input type="text" maxlength="10"  id="wPhone" name="wPhone" class="form-control" placeholder=""/>
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="mobile_md_txt" class="col-sm-4 control-label">Mobile&nbsp; </label>
                                    <div class="col-sm-8">
                                    <input type="text" maxlength="10"  id="mobile" name="mobile" class="form-control" placeholder=""/>
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="Fac_md_txt" class="col-sm-4 control-label">Fax &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="Fac_md_txt" id="Fac_md_txt" placeholder=" fax">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>

                                

                                



                            </div><!--Ene one solumn display-->

                            <div class="col-sm-6" style="padding:0 20px;">


                                <!--                                            <div class="form-group">
                                                                                <label for="br_no" class="col-sm-3 control-label">Br.No&nbsp; </label>
                                                                                <div class="col-sm-8">
                                                                                    <input type="text" class="form-control" name="br_no" id="br_no" placeholder=" Br.No">
                                <?php echo form_error('br_no'); ?>
                                                                                </div>
                                                                            </div>-->
                                

                                

                                

                                <div class="form-group">
                                    <label for="contact_md_txt" class="col-sm-4 control-label">Contact Person&nbsp; </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="contact_md_txt" id="contact_md_txt" >
                                        <?php echo form_error('contact'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="Email_md_txt" class="col-sm-4 control-label">Main Email&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="email" class="form-control" name="Email_md_txt" id="Email_md_txt" placeholder=" email" onblur="checkEmail()">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="Email_md_txt" class="col-sm-4 control-label">CC Email&nbsp;</label>
                                    <div class="col-sm-8">
                                    <input type="email" class="form-control" name="ccEmail" id="ccEmail" placeholder=" ">
                                        <?php echo form_error('Email_md_txt'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="web" class="col-sm-4 control-label">Website&nbsp;</label>
                                    <div class="col-sm-8">
                                    <input type="text" value="http://www." class="form-control" name="web"id="web" placeholder=" website">
                                        <?php echo form_error('web'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="web" class="col-sm-4 control-label">Print Name On Cheque&nbsp;</label>
                                    <div class="col-sm-8">
                                    <input type="text" id="printName" name="printName" class="form-control" placeholder="Print Name"/>
                                        <?php echo form_error('web'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="currency_md_txt" class="col-sm-4 control-label">Currency&nbsp;<span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">                                                
                                        <select name="currency_md_txt" readonly="" id="currency_md_txt" class="form-control" onchange="/*addCurrency()*/" style="width: 100%">
                                            <option></option> 
                                            <!--<option>Add New</option>-->  
                                            <?php
                                                // foreach ($currency as $row) {
                                            ?>

                                            <option value="<?php echo 'LKR'; ?>"<?php echo 'selected'; ?>><?php echo 'LKR'; ?></option>                                            
                                                <!--<option value="<?php // echo  LKR;          ?>"><?php // echo  $_SESSION['session_user_data']['homeCurr'];          ?></option>-->                                            
                                                <!--<option value="<?php // echo $row->curanSymble;          ?>"><?php // echo $row->curanSymble;          ?></option>-->                                            

                                            <?php
                                                // }
                                            ?> 
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="currency_md_txt" class="col-sm-4 control-label">Customer Type&nbsp;<span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">                                                
                                        <select name="customer_type"  id="customer_type" class="form-control" onchange="//addRep()"  style="width: 100%">
                                            <option value=""></option>
                                            <!-- <option>Add New</option> -->
                                            <?php
                                                foreach ($this->customer_types as $row) {
                                                    ?>

                                                    <option value="<?php echo $row->id; ?>"><?php echo $row->customer_type; ?></option>

                                                    <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="form-group hidden">
                                    <label for="address_mdtxt" class="col-sm-4 control-label">
                                        Address &nbsp;
                                    </label>
                                    <div class="col-sm-8">
                                        <!-- <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address"  style="width: 270px; height: 82px;"></textarea> -->
                                        <?php echo form_error('address'); ?>
                                    </div>
                                </div>

                                

                            </div>

                            <div class="col-sm-12" style="">

                                <fieldset class=" well the-fieldset form-group-sm">

                                    <legend class="the-legend" style="font-size: 14px;"><b>Address Details</b></legend>
                                    
                                    <div class="col-sm-5" style="margin-top: -25px;">
                                        <div class="form-group last">

                                            <div class="col-sm-12">
                                                <label class="col-sm-4 " style="font-size: 13px;"> Billed To &nbsp;</label>
                                                <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address"  style="height: 82px;"></textarea>
                                                <?php echo form_error('address'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2 text-center">
                                        <button type="button" class="btn btn-primary" id="copyAdd" onclick="copyAddData();">Copy >> </button>
                                    </div>

                                    <script>
                                        function copyAddData() {
                                            var billed_val = document.getElementById('address_mdtxt').value;
                                            document.getElementById('shipped_mdtxt').value = billed_val;
                                        }
                                    </script>

                                    <div class="col-sm-5" style="margin-top: -25px">
                                        <div class="form-group last">
                                            <!--                                                    <label for="address_mdtxt" class="col-sm-4 ">-->
                                            <!--                                                        -->
                                            <!--                                                    </label>-->
                                            <div class="col-sm-12">
                                                <label class="col-sm-4 " style="font-size: 13px;">Shipped To &nbsp;</label>
                                                <textarea id="shipped_mdtxt" name="shipped_mdtxt" class="form-control"
                                                placeholder="address" style="height: 83px;"></textarea>
                                                <?php echo form_error('address'); ?>
                                            </div>
                                        </div>
                                    </div>

                                </fieldset>

                            </div>
                            
                            <div class="col-sm-12"> 
                                <div class="form-group">
                                    <!--<label for="k" id="f" class="col-sm- control-label">&nbsp;</label>-->
                                    <div class="col-sm-12 ">
                                        <label for="lblVenderListDetails" id="lblVenderListDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="additionalInfo" class="tab-pane fade in" style="padding-left: 0px;padding-right: 0px;">
                            <div class="col-sm-12" style="padding-left: 0px;padding-right: 0px;">
                                <div class="col-sm-6 " style="padding:0 20px;">
                                    <div class="form-group">
                                        <label for="mod_terms" class="col-sm-4 control-label">Terms&nbsp;</label>
                                        <div class="col-sm-8">
                                            <select name="mod_terms"  id="mod_terms" class="form-control" onchange="addTerms_mod()" style="width: 100%">
                                                <option></option> 

                                                <option > </option >
                                                <option >Add New</option>  
                                                <?php
                                                foreach ($terms as $row) {
                                                    ?>

                                                    <option value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>                                            

                                                    <?php
                                                }
                                                ?> 
                                            </select>

                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <label for="mod_terms" class="col-sm-4 control-label">Rep&nbsp;</label>
                                        <div class="col-sm-8">
                                            <select name="mod_rep"  id="mod_rep" class="form-control" style="width: 100%">
                                                <option></option>
                                                <?php
                                                foreach ($byer as $row) {
                                                    ?>

                                                    <option value="<?php echo $row->cusInitial; ?>"><?php echo $row->cusName; ?></option>

                                                    <?php
                                                }
                                                ?>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="mod_terms" class="col-sm-4 control-label">Price Level&nbsp;</label>
                                        <div class="col-sm-8">
                                            <select name="mod_pricelevel"  id="mod_pricelevel" class="form-control" style="width: 100%">
                                                <option></option>
                                                <?php
                                                foreach ($priceLevel as $row) {
                                                    ?>

                                                    <option value="<?php echo $row->pl_ID; ?>"><?php echo $row->pl_Name; ?></option>

                                                    <?php
                                                }
                                                ?>
                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 " style="padding:0 20px;">

                                    <div class="form-group">
                                        <label for="vat_no" class="col-sm-4 control-label">VAT No &nbsp;  </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" style="text-align: right" name="vat_no" id="vat_no" placeholder=" vat no">
                                            <?php echo form_error('code'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="sat_no" class="col-sm-4 control-label">SVAT No&nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" style="text-align: right" name="sat_no" id="sat_no" placeholder=" sat no">
                                            <?php echo form_error('sat_no'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="crid_lim" class="col-sm-4 control-label">Credit Limit &nbsp;</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" style="text-align: right" name="crid_lim" id="crid_lim" placeholder="" onblur="convertDecimalPoint()">
                                            <?php echo form_error('crid_lim'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="crid_lim" class="col-sm-4 control-label">Credit Aging &nbsp;</label>
                                        <div class="col-sm-8">
                                        <input type="text" class="form-control" style="text-align: right" name="txtCreditAging" id="txtCreditAging" placeholder="Enter number of days">
                                            <?php echo form_error('crid_lim'); ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="flex-columns" >
                    <div class=" modal-footer" style="padding-top: 0px;">
                        <!--<div class="navbar-header">-->
                        <div class="col-sm-12" style="padding-right: 20px;">
                            <button type="button"  id="btnSaveVender" name="btnSaveVender" class="btn btn-info oredrBy hidden"  onclick="saveVenderPopup('save&new')" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                            <button type="button"  id="btnSaveVender" class="btn btn-success "   onclick="saveVenderPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                            <!--                                </div>-->
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <!--</form>-->
    </div>
</form>


<script>

    var status = '';
    function isVenderExist() {

        var customer = document.getElementById("customer_mod_txt").value;
//                            alert(customer);
        if (customer != '') {
            $.ajax({
                url: "<?php echo base_url("Customer_List_Control/isCustomerExist"); ?>",
                type: 'POST',
                data: {
                    "customer": customer,
                },
                success: function (data) {
                    if (data == 'exist') {
                        document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">CustomerSave already Exist Plsase Enter Another Name</span>';
                        document.getElementById('lblVenderListDetails').style.color = "Red";
//                                    alert('Vender already Exist Plsase Enter Another Name');
                        $(".errorMsg").fadeOut(3000);
                        status = 'exist';
                    } else {
                        setCompanyName();
                    }
                    return;
                }
            });
        }
//                            alert('please Enter Customer');
    }
    function setCompanyName() {
        var name = document.getElementById('customer_mod_txt').value;
        document.getElementById('companyName_md_txt').value = '';
        document.getElementById('companyName_md_txt').value = name;
    }
    var emailValid = '';
    function checkEmail() {

        var email = document.getElementById('Email_md_txt').value;
//                    alert(email.value);

        var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;

        if (!filter.test(email)) {
            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter valid email</span>';
            document.getElementById('lblVenderListDetails').style.color = "Red";
            $(".errorMsg").fadeOut(3000);

//                        alert('Please provide a valid email address');
            email.focus;
            emailValid = 'not_valid';
        } else {
            emailValid = 'valid';
        }
    }

    function saveVenderPopup(btnType) {

        var code = document.getElementById("code_md_txt").value;
        var cus = document.getElementById("customer_mod_txt").value;
        var companyName = document.getElementById("companyName_md_txt").value;
        var phone = document.getElementById("phone_md_txt").value;
        var wPhone = document.getElementById("wPhone").value;
        var mobile = document.getElementById("mobile").value;
        var fax = document.getElementById("Fac_md_txt").value;
        var contact = document.getElementById("contact_md_txt").value;
        var email = document.getElementById("Email_md_txt").value;
        var ccEmail = document.getElementById("ccEmail").value;
        var web = document.getElementById("web").value;
        var printName = document.getElementById("printName").value;
        var currency = document.getElementById("currency_md_txt").value;
        var customer_type = document.getElementById("customer_type").value;
        var address = document.getElementById("address_mdtxt").value;
        var shipped_mdtxt = document.getElementById("shipped_mdtxt").value;

        var terms = document.getElementById("mod_terms").value;
        var repName = document.getElementById("mod_rep").value;
        var price_level = document.getElementById("mod_pricelevel").value;
        var vatNo = document.getElementById("vat_no").value;
        var satNo = document.getElementById("sat_no").value;
        var creadit_lim = document.getElementById("crid_lim").value;
        var txtCreditAging = document.getElementById("txtCreditAging").value;
        
        
//                    var br_no = document.getElementById("br_no").value;
        document.getElementById("txtcusName").value = cus;

        if (cus != '' && code!='' ) {
//                        if (email != '') {
            if (currency != '') {
                if (status == 'exist') {
                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Customer already Exist Plsase Enter Another Name</span>';
                    document.getElementById('lblVenderListDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);
                } else {
                    if (emailValid == 'not_valid') {
                        document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter valid email</span>';
                        document.getElementById('lblVenderListDetails').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);

                    } else {
                        $.ajax({
                            url: "<?php echo base_url("Invoice_control/saveCustomerPopup"); ?>",
                            type: 'POST',
                            data: {
                                "code": code,
                                "cus": cus,
                                "companyName": companyName,
                                "phone": phone,
                                "wPhone": wPhone,
                                "mobile": mobile,
                                "fax": fax,
                                "contact": contact,
                                "email": email,
                                "ccEmail": ccEmail,
                                "web": web,
                                "printName": printName,
                                "currency": currency,
                                "customer_type": customer_type,
                                "address": address,
                                "shipped_mdtxt": shipped_mdtxt,

                                "terms": terms,
                                "repName": repName,
                                "price_level": price_level,
                                // "ref": ref,
                                "vatNo": vatNo,
                                "satNo": satNo,
                                "creadit_lim": creadit_lim,
                                "txtCreditAging": txtCreditAging,
                                // "br_no": br_no,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                    document.getElementById('lblVenderListDetails').style.color = "Green";
                                    $(".errorMsg").fadeOut(3000);
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('venName'); // form Customer Combo box
                                    var adrs = document.getElementById('address'); // form Customer Combo box
                                    newOption = document.createElement('option');
                                    AddressnewOption = document.createElement('option');
//                                                            AddressnewOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = cus;
                                    }
                                    else
                                    {
                                        newOption.innerText = cus;
                                    }
                                    if (typeof AddressnewOption.innerText === 'undefined')
                                    {
                                        AddressnewOption.textContent = address;
                                    }
                                    else
                                    {
                                        AddressnewOption.innerText = address;
                                    }

                                    mySelect.appendChild(newOption);
                                    adrs.appendChild(AddressnewOption);
                                    document.getElementById("vendormod").reset();
                                    document.getElementById('venName').value = cus;
                                    document.getElementById('address').value = address;
                                    document.getElementById('currency').value = currency;
                                    $("#byer").val(repName);

                                    getCurrencyRate(currency);

                                    if (btnType === 'save&Close') {
                                        $('#venderModal').modal('hide');
                                    }


                                }else if (data == 'CC DUPLICATE') {
                                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Customer Code Duplicate!</span>';
                                    document.getElementById('lblVenderListDetails').style.color = "Red";
                                    $(".errorMsg").fadeOut(3000);

                                } else {
                                    document.getElementById("vendormod").reset();

                                }

                                $(".selectize").select2();
                                refreshAllSelect();
                                return;
                            }
                        });
                    }
                }
            } else {
                document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Select Currency</span>';
                document.getElementById('lblVenderListDetails').style.color = "Red";
                $(".errorMsg").fadeOut(3000);

            }
//                        } else {
//                            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Email</span>';
//                            document.getElementById('lblVenderListDetails').style.color = "Red";
//                            $(".errorMsg").fadeOut(3000);
//                        }
        } else {
            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Customer name / code</span>';
            document.getElementById('lblVenderListDetails').style.color = "Red";
            $(".errorMsg").fadeOut(3000);
        }
    }
       function clearAddNewText(feild) {
        if (document.getElementById(feild).value =='AddNew') {
            document.getElementById(feild).value = '';
            document.getElementById(feild).text = '';
            
        }
    } 
    
    function blockSpecialCharactors3(e){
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
    function blockSpecialCharactors5(e){
                        var k;
                        document.all ? k = e.keyCode : k = e.which;
                        var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
//                        var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
                        
                        if(test==false){
                            $('#errorMsg5').show();
                             document.getElementById('errorMsg5').innerHTML = 'Special Characters Not Allowed.';
                                            document.getElementById('errorMsg5').style.color = "Red";
                                           $('#errorMsg5').delay(1000).fadeOut();
                        }
                        return test;
                        
                        }

    function get_customer_serial() {
        $.ajax({
            url: "<?php echo base_url("Customer_list_control/get_customer_serial"); ?>",
            type: 'POST',
            data: {
            },
            success: function (data) {
                var json_data   =   JSON.parse(data);

                $("#customermod #code_md_txt").val(json_data['serial']);
            }
        });
    }
</script>