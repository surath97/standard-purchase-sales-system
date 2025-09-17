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
    .form-group-sm .form-control, .form-group .form-control, .form-control  {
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

<div class="content-wrapper">

    <section class="content-header ">
        <div class="col-sm-6 heading" style="">
            <h1 style="">
                <i class="fa fa-map-marker fa-fw"></i> Create Other Name
            </h1>
        </div>
        <div class="col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="remove"  class="btn btn-warning new-btn pull-right last"><i class="fa fa-eraser"></i> Reset</label>
                <label for="sv_c" class="btn btn-success new-btn pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
                <label for="sv_nw"  class="btn btn-info  new-btn pull-right "><i class="fa fa-arrow-circle-up"></i> Save & New</label>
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

        <form class="form-horizontal validate-form" action="<?php echo base_url('Other_names_controll/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">

            <div class="box box-primary col-sm-12">

                <div class="row">

                    <div class="col-sm-6">

                        <div class="form-group has-feedback">
                            <label for="customer_mod_txt" class="col-sm-12">Name&nbsp;<span style="color:red;">* &nbsp; &nbsp;</span><span id="exit-alert" style="color:red;"> </span></label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="customer_mod_txt" id="customer_mod_txt" onblur="isCustomerExist()" onkeypress="iconGreen()" placeholder=" name" onchange="setCompanyName()" required>
                                <span class="glyphicon form-control-feedback" id="exist" aria-hidden="true"></span>                                            
                                <?php echo form_error('customer_mod_txt'); ?>            
                            </div>                             
                        </div>

                        <div class="form-group">
                            <label for="inputName" class="col-sm-12">Code &nbsp;  </label>
                            <div class="col-sm-12">
                                <input type="text"  class="form-control" name="code_md_txt" id="inputName" placeholder="code">
                                <?php echo form_error('code'); ?>       
                            </div>                                    
                        </div>

                        <div class="form-group">
                            <label for="companyName_md_txt" class="col-sm-12">Company Name&nbsp;</label>  
                            <div class="col-sm-12">                                          
                                <input type="text" class="form-control" name="companyName_md_txt" id="companyName_md_txt" placeholder="company name">
                                <?php echo form_error('companyName_md_txt'); ?>        
                            </div>                                    
                        </div>

                        <div class="form-group">
                            <label for="currency_md_txt" class="col-sm-12">Currency &nbsp;</label>      
                            <div class="col-sm-12">                                                                                    
                                <select name="currency_md_txt"  id="currency_md_txt" class="form-control" onchange="addCurrency()">
                                    <option value="LKR"> LKR</option>
                                    
                                    <!-- --><?php
                                    // foreach ($currency as $row) {
                                    // ?>
                                    <!-- -->
                                    <!-- <option value="--><?php //echo $row->curanSymble; ?><!--">--><?php // echo $row->curanSymble; ?><!--</option>                                            -->
                                    <!---->
                                    <!--  --><?php
                                    //                                                    }
                                    //?><!-- -->
                                </select>     
                            </div>                                      
                        </div>

                        <div class="form-group  has-feedback">
                            <label for="contact_md_txt" class="col-sm-12">Contact Person &nbsp;<span style="color:red;" >*</span> </label>                                            
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="contact_md_txt" id="contact_md_txt" required>
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                <?php echo form_error('contact'); ?>
                            </div>                                            
                        </div>

                        <div class="form-group hidden">
                            <label for="k" id="f" class="col-sm-4 ">&nbsp;</label>
                            <div class="col-sm-8 ">
                                <label for="lblVenderListDetails" id="lblVenderListDetails" class="col-sm- ">&nbsp;</label>
                            </div>
                        </div>

                        <div class="form-group last">
                            <label for="phone_md_txt" class="col-sm-12">Phone&nbsp;</label>
                            <div class="col-sm-12">                                           
                                <input type="text" class="form-control" name="phone_md_txt" pattern="[_0-9,]{1,}" id="phone_md_txt" placeholder="Phone" maxlength="10">
                                <?php echo form_error('phone_md_txt'); ?>
                            </div>
                        </div>

                    </div><!--Ene one solumn display-->

                    <div class="col-sm-6">
    
                        <div class="form-group">
                            <label for="Fac_md_txt" class="col-sm-12">Fax &nbsp;</label>       
                            <div class="col-sm-12">                                     
                                <input type="text" class="form-control" name="Fac_md_txt" pattern="[_0-9,]{1,}" id="Fac_md_txt" placeholder="fax" maxlength="10">
                                <?php echo form_error('Fac_md_txt'); ?>          
                            </div>                                 
                        </div>


                        <div class="form-group">
                            <label for="Email_md_txt" class="col-sm-12">Email&nbsp;</label>
                            <div class="col-sm-12">
                                <input type="email" class="form-control" name="Email_md_txt" id="Email_md_txt" placeholder=" email" >
                                <?php echo form_error('Email_md_txt'); ?>         
                            </div>                                   
                        </div>

                        <div class="form-group ">
                            <label for="doj_md_txt" class="col-sm-12">Date of Joined
                            &nbsp;</label>
                            <div class="col-sm-12">
                                <input type="text" name="doj_md_txt" id="doj_md_txt" class="form-control date-picker" placeholder="Date of Joined" data-date-format="yyyy-mm-dd">
                            </div>
                        </div>

                        <div class="form-group last">
                            <label for="address_mdtxt" class="col-sm-12">Address &nbsp;</label>
                            <div class="col-sm-12">
                                <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address" style="height: 160px;"></textarea>
                                <?php echo form_error('address'); ?>
                            </div>
                            
                        </div>

                    </div>

                </div>

            </div>
                              
            <div class="box-footer hide hidden ">
                <div class="col-sm-11 btn-toolbar right">
                    <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                    <button type="reset" id="remove" value="remove" name="remove" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i>     Reset     </button>
                    <button type="submit" id="sv_c" value="sv_c" name="save_close" class="btn btn-info pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                    <button type="submit" id="sv_nw" value="sv_nw" name="save_new" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                </div>
            </div>

                            
                     
            <!--//==============================================================================================Models-->
        
        
            <!--======================model Currency============================-->
            <div class="modal fade currencyModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="currencyModal" role="dialog">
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
                                    <label for="curr_" class="col-sm-4 ">Name &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="curr_name" id="curr_name" placeholder=" currency name">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="curr_Symbols" class="col-sm-4 ">Symbols &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" maxlength="3" name="curr_symbols" id="curr_Symbols" placeholder=" symbols">
                                        <?php echo form_error('curr_Symbols'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="curr_rate" class="col-sm-4 ">Rate &nbsp; <span style="color:red;" >*</span></label>
                                    <div class="col-sm-8">
                                        <input type="number"   class="form-control" name="curr_rate" id="curr_rate" placeholder=" rate">
                                        <?php echo form_error('rate'); ?>
                                    </div>
                                </div>




                                <div class="form-group">
                                    <label for="desc" class="col-sm-4 ">
                                        Description &nbsp;
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="curr_description" name="curr_description" class="form-control" placeholder="description"  ></textarea>
                                        <?php echo form_error('curr_description'); ?>
                                        <label for="currDetails" id="currDetails" class="col-sm- ">&nbsp;</label>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-columns" >
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-12">
                                        <button type="button"  id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy "  onclick="saveAddCurrencyPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button"  id="btnSaveClass" class="btn btn-success " data-dismiss="modal"  onclick="saveAddCurrencyPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!--//==============================================================================================Models-->
                    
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
            });

            var status = '';// this status variable use to checkEmptyFielss function when submit button click
            
            function isCustomerExist() {

                var customer = document.getElementById("customer_mod_txt").value;
                //alert(customer);
                if (customer != '') {
                    $.ajax({
                        url: "<?php echo base_url("Other_names_controll/isCustomerExist"); ?>",
                        type: 'POST',
                        data: {
                            "customer": customer,
                        },
                        success: function (data) {
                            if (data == 'exist') {
                                document.getElementById("exit-alert").innerHTML='(Name Already Exist)';
                                //document.getElementById("exist").innerHTML='glyphicon glyphicon-remove';
                                document.getElementById("exist").className = "glyphicon glyphicon-remove form-control-feedback";
                                document.getElementById("exist").style.color = 'red';
                                document.getElementById("customer_mod_txt").style.borderColor = 'red';
                                document.getElementById("customer_mod_txt").style.border= '';
                                                                            
                                status = 'exist';
                            } else {
                                document.getElementById("exist").className = "";
                                document.getElementById("exit-alert").innerHTML='';
                                document.getElementById("exist").style.color = 'green';
                                document.getElementById("customer_mod_txt").style.borderColor = 'green';

                            }
                            return;
                        }
                    });
                }
                // alert('please Enter Customer');
            }
            
            function iconGreen(){
                document.getElementById("exist").style.color = 'green';
            }

            function setCompanyName(){
                var customer = document.getElementById("customer_mod_txt").value;
                document.getElementById("contact_md_txt").value=customer;
            }

            function addTerms() {
                if ($("#cmb_terms :selected").text() == 'Add New') {
                    document.getElementById('termsDetails').innerHTML = '';
                    $('#termsModal').modal('show');
                }
            }
            function saveTermsPopup() {
                var terms = document.getElementById("txtterms").value;
                var txtNetDu = document.getElementById("txtNetDu").value;
                var txtDisc_prsnt = document.getElementById("txtDisc_prsnt").value;
                var txtDisc_paid = document.getElementById("txtDisc_paid").value;

                if (terms != '') {
                    $.ajax({
                        url: "<?php echo base_url("Customer_List_Control/saveTermsPopup"); ?>",
                        type: 'POST',
                        data: {
                            "terms": terms,
                            "txtNetDu": txtNetDu,
                            "txtDisc_prsnt": txtDisc_prsnt,
                            "txtDisc_paid": txtDisc_paid,
                        },
                        success: function (data) {
                            //                                alert(data);
                            if (data == 'TRUE') {
                                document.getElementById('termsDetails').innerHTML = 'Data has been submitted!';
                                document.getElementById('termsDetails').style.color = "Lime";
                                //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                var mySelect = document.getElementById('cmb_terms'),
                                        newOption = document.createElement('option');

                                if (typeof newOption.innerText === 'undefined')
                                {
                                    newOption.textContent = terms;
                                } else
                                {
                                    newOption.innerText = terms;
                                }
                                mySelect.appendChild(newOption);
                                document.getElementById("txtterms").value = '';
                                document.getElementById("cmb_terms").value = terms;

                                //                                    var a = document.getElementById("lblErr");
                                //                                    a.innerHTML = "This Account Name Allready Exist";
                            } else {

                            }
                            return;
                        }
                    });
                } else {
                    //                        alert('name Requird...');
                    document.getElementById('termsDetails').innerHTML = 'First Enter Name.';
                    document.getElementById('termsDetails').style.color = "Red";
                }
            }
            function addRep() {
                if ($("#ref :selected").text() == 'Add New') {
                    document.getElementById('repDetails').innerHTML = '';
                    $('#repModal').modal('show');
                }
            }
            function saveAddRepPopup() {
                var rep_name = document.getElementById("rep_name").value;
                var initials = document.getElementById("initials").value;
                var repType = document.getElementById("repType").value;
                if (rep_name !== '') {
                    if (initials !== '') {
                        $.ajax({
                            url: "<?php echo base_url("Customer_List_Control/saveRepPopup"); ?>",
                            type: 'POST',
                            data: {
                                "rep_name": rep_name,
                                "initials": initials,
                                "repType": repType,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('repDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('repDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('ref'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = rep_name;
                                    } else
                                    {
                                        newOption.innerText = rep_name;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("rep_name").value = '';
                                    document.getElementById("initials").value = '';
                                    document.getElementById("repType").value = '';
                                    document.getElementById("ref").value = rep_name;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });

                    } else {
                        document.getElementById('repDetails').innerHTML = 'Enter Initials.';
                        document.getElementById('repDetails').style.color = "Red";

                    }

                } else {
                    //                        alert('name Requird...');
                    document.getElementById('repDetails').innerHTML = 'Enter rep Name.';
                    document.getElementById('repDetails').style.color = "Red";
                }
            }
            function addCurrency() {
                if ($("#currency_md_txt :selected").text() == 'Add New') {
                    document.getElementById('currDetails').innerHTML = '';
                    $('#currencyModal').modal('show');
                }
            }
            function saveAddCurrencyPopup() {
                var curr_name = document.getElementById("curr_name").value;
                var curr_symbols = document.getElementById("curr_Symbols").value;
                var curr_rate = document.getElementById("curr_rate").value;
                var curr_description = document.getElementById("curr_description").value;
                if (curr_name !== '') {
                    if (curr_symbols !== '') {
                        if (curr_rate !=='') {
                            
                        $.ajax({
                            url: "<?php echo base_url("Customer_List_Control/saveAddCurrencyPopup"); ?>",
                            type: 'POST',
                            data: {
                                "curr_name": curr_name,
                                "curr_symbols": curr_symbols,
                                "curr_rate": curr_rate,
                                "curr_description": curr_description,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('currDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('currDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('currency_md_txt'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = curr_name;
                                    } else
                                    {
                                        newOption.innerText = curr_name;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("curr_name").value = '';
                                    document.getElementById("curr_Symbols").value = '';
                                    document.getElementById("curr_rate").value = '';
                                    document.getElementById("curr_description").value = '';
                                    document.getElementById("currency_md_txt").value = curr_name;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });

                        } else {
                        document.getElementById('currDetails').innerHTML = 'Please Enter Rate.';
                        document.getElementById('currDetails').style.color = "Red";

                        }

                    } else {
                        document.getElementById('currDetails').innerHTML = 'Please Enter Symbol.';
                        document.getElementById('currDetails').style.color = "Red";

                    }

                } else {
                    //                        alert('name Requird...');
                    document.getElementById('currDetails').innerHTML = 'Please Enter Currency Name.';
                    document.getElementById('currDetails').style.color = "Red";
                }
            }
            function checkEmptyFielss() {
                //                            var customer = document.getElementById("customer_mod_txt").value;
                //                            if (customer == '') {
                //                                alert('please Enter Customer');
                //                                return false;
                //                            } else {
                //                                var phone = document.getElementById("phone_md_txt").value;
                //                                if (phone == '') {
                //                                    alert('please Enter Phone');
                //                                    return false;
                //                                } else {
                //                                    var Email = document.getElementById("Email_md_txt").value;
                //                                    if (Email == '') {
                //                                        alert('please Enter Email');
                //                                        return false;
                //                                    } else {
                //                                        var contact = document.getElementById("contact_md_txt").value;
                //                                        if (contact == '') {
                //                                            alert('please Enter contact');
                //                                            return false;
                //                                        } else {
                //                                            if (status == 'exist') {
                //                                                alert('customer already Exist Plsase Enter Another Name');
                //                                                return false;
                //                                            } else {
                //                                                var curr = document.getElementById("currency_md_txt").value;
                //                                                if (curr == '') {
                //                                                    alert('customer already Exist Plsase select Currency');
                //                                                    return false;
                //                                                } else {
                //                                                    return true;
                //                                                }
                //                                            }
                //                                        }
                //                                    }
                //                                }
                //                            }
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
                //                        function convertDecimalPoint() {
                //                            var cdt = document.getElementById("crid_lim").value;
                ////                           cdt=accounting.formatMoney(cdt);
                //                            document.getElementById("crid_lim").value = '';
                //                            cdt = accounting.formatNumber(cdt, 2, ",");
                //                            document.getElementById("crid_lim").value = cdt;
                ////                            alert(cdt);
                //                        }

        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->