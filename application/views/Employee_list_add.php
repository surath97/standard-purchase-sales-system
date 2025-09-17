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

    <section class="content-header">
        <div class="col-sm-6 heading">
            <h1>
                <i class="fa  fa-bars fa-fw"></i> Create Employee
            </h1>
        </div>
        <div class="col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="remove"  class="btn btn-warning new-btn pull-right last"><i class="fa fa-eraser"></i> Reset</label>
                <label for="sv_c" class="btn btn-success new-btn pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
                <label for="sv_nw"  class="btn btn-info new-btn pull-right "><i class="fa fa-arrow-circle-up"></i> Save & New</label>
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

        <form class="form-horizontal validate-form" action="<?php echo base_url('Employee_list_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">

            <div class="box box-primary col-sm-12">

                <div class="row">

                    <div class="col-sm-6 ">

                        <div class="form-group">
                            <label for="name_mod_txt" class="col-sm-4 ">Name&nbsp;<span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="name_mod_txt" id="name_mod_txt" placeholder=" name">
                                <?php echo form_error('name_mod_txt'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="emp_id_md_txt" class="col-sm-4 ">Employee ID &nbsp; <span style="color:red;" >*</span> </label>
                            <div class="col-sm-8">
                                <input type="text"  class="form-control"  id="emp_id_md_txt" name="emp_id_md_txt" placeholder=" Employee ID" onblur="checkIdAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('emp_id_md_txt'); ?>
                                <!--value="<?php // echo set_value('code_md_txt');    ?>"-->
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone_md_txt" class="col-sm-4 " >Mobile Number&nbsp; </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="phone_md_txt" id="phone_md_txt" maxlength="10"  placeholder=" phone" onkeydown="validateNumber(event);">
                                <?php echo form_error('phone_md_txt'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="gender_md_txt" class="col-sm-4 ">Gender &nbsp; <span style="color:red;" >*</span></label>
                            <div class="col-sm-8">                                                
                                <select name="gender_md_txt" class="form-control" required>
                                    <option></option> 
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="mari_stat_md_txt" class="col-sm-4 ">Marital Status &nbsp;<span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <select name="mari_stat_md_txt"  class="form-control" required>
                                    <option></option>
                                    <option value="Single">Single</option>
                                    <option value="In a Relationship">In a Relationship</option>
                                    <option value="Engaged">Engaged</option>
                                    <option value="Married">Married</option>
                                    <option value="Seperated">Seperated</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group  ">
                            <label for="bday" class="col-sm-4 ">
                                D.O.B &nbsp; <span style="color:red;" >*</span>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" id="bday" name="bday" class="form-control date-picker" placeholder="Date of Birth" data-date-format="yyyy-mm-dd" required/>
                                <?php echo form_error('bday'); ?>
                            </div>
                        </div>

                        <div class="form-group  ">
                            <label for="passportNo" class="col-sm-4 ">
                               Passport No &nbsp;  
                            </label>
                            <div class="col-sm-8">
                                <input type="text" id="passportNo" name="passportNo" class="form-control" placeholder="Passport No"  />
                                <?php echo form_error('passportNo'); ?>
                            </div>
                        </div>

                        <div class="form-group last">
                            <label for="licenceNo" class="col-sm-4 ">
                                Driving Licence No &nbsp;  
                            </label>
                            <div class="col-sm-8">
                                <input type="text" id="licenceNo" name="licenceNo" class="form-control"  placeholder="Driving Licence No"/>
                                <?php echo form_error('licenceNo'); ?>
                            </div>
                        </div>

                        <div class="form-group hidden">
                            <label for="k" id="f" class="col-sm-4 ">&nbsp;</label>
                            <div class="col-sm-8 ">
                                <label for="lblVenderListDetails" id="lblVenderListDetails" class="col-sm- ">&nbsp;</label>
                            </div>
                        </div>

                    </div><!--Ene one solumn display-->

                    <div class="col-sm-6">

                        <div class="form-group">
                            <label for="nic_md_txt" class="col-sm-4 ">N.I.C &nbsp; <span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="nic_md_txt" id="nic_md_txt" placeholder=" N.I.C" required>
                                <?php echo form_error('nic_md_txt'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="Email_md_txt" class="col-sm-4 ">Email&nbsp;</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control" name="Email_md_txt" id="Email_md_txt" placeholder=" email">
                                <?php echo form_error('Email_md_txt'); ?>
                            </div>
                        </div>


                        <div class="form-group">
                            <label for="address_mdtxt" class="col-sm-4 ">
                                Address &nbsp;
                            </label>
                            <div class="col-sm-8">
                                <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address"  style="height : 132px;"></textarea>
                                <?php echo form_error('address'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="doj_md_txt" class="col-sm-4 ">Date of Joined
                            &nbsp; <span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" name="doj_md_txt" id="doj_md_txt" class="form-control date-picker" placeholder="Date of Joined" data-date-format="yyyy-mm-dd" required>
                            </div>
                        </div>

                        <div class="form-group last hide">
                            <label for="rep" class="col-sm-4 ">Rep &nbsp; </label>
                            <div class="col-sm-8">
                                <select name="rep"  class="form-control"  >
                                    <option></option>
                                    <?php foreach($rep_list AS $list) {?>
                                        <option value="<?php echo  $list->cusInitial ?>"><?php echo  $list->cusInitial ?></option>
                                        <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group hide">
                            <label for="weekly_mail" class="col-sm-4 ">Send Weekly Email&nbsp;  </label>
                            <div class="col-sm-8">
                                <input type="checkbox" name="weekly_mail" id="weekly_mail" class="" value="1"  >
                            </div>
                        </div>

                    </div>

                </div>
               
                
            </div>

            <div class="box-footer hidden hide ">
                <div class="col-sm-11 btn-toolbar right">
                    <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                    <button type="reset" id="remove" value="remove" name="remove" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i>     Reset     </button>

                    <button type="submit" id="sv_c" value="sv_c" name="save_close" class="btn btn-info pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                    <button type="submit" id="sv_nw" value="sv_nw" name="save_new" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                </div>
            </div>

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
                status = '';
                //alert(customer);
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
                                status = 'Notexist';
                            }
                            return;
                        }
                    });
                }
                // alert('please Enter Customer');
            }
            function setCompanyName() {
                var customer = document.getElementById("customer_mod_txt").value;
                document.getElementById("companyName_md_txt").value = customer;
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
                        url: "<?php echo base_url("Customer_list_control/saveTermsPopup"); ?>",
                        type: 'POST',
                        data: {
                            "terms": terms,
                            "txtNetDu": txtNetDu,
                            "txtDisc_prsnt": txtDisc_prsnt,
                            "txtDisc_paid": txtDisc_paid,
                        },
                        success: function (data) {
                            //alert(data);
                            if (data == 'TRUE') {
                                document.getElementById('termsDetails').innerHTML = 'Data has been submitted!';
                                document.getElementById('termsDetails').style.color = "Lime";
                                //    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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

                                // var a = document.getElementById("lblErr");
                                // a.innerHTML = "This Account Name Allready Exist";
                            } else {

                            }
                            return;
                        }
                    });
                } else {
                    //  alert('name Requird...');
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
                            url: "<?php echo base_url("Customer_list_control/saveRepPopup"); ?>",
                            type: 'POST',
                            data: {
                                "rep_name": rep_name,
                                "initials": initials,
                                "repType": repType,
                            },
                            success: function (data) {
                                // alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('repDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('repDetails').style.color = "Lime";
                                    //document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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

                                    //var a = document.getElementById("lblErr");
                                    // a.innerHTML = "This Account Name Allready Exist";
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
                    //alert('name Requird...');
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
                        if (curr_rate !== '') {

                            $.ajax({
                                url: "<?php echo base_url("Customer_list_control/saveAddCurrencyPopup"); ?>",
                                type: 'POST',
                                data: {
                                    "curr_name": curr_name,
                                    "curr_symbols": curr_symbols,
                                    "curr_rate": curr_rate,
                                    "curr_description": curr_description,
                                },
                                success: function (data) {
                                    //alert(data);
                                    if (data == 'TRUE') {
                                        document.getElementById('currDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('currDetails').style.color = "Lime";
                                        //    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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

                                        //    var a = document.getElementById("lblErr");
                                        //    a.innerHTML = "This Account Name Allready Exist";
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
                    //  alert('name Requird...');
                    document.getElementById('currDetails').innerHTML = 'Please Enter Currency Name.';
                    document.getElementById('currDetails').style.color = "Red";
                }
            }
            function checkEmptyFielss() {
                var customer = document.getElementById("name_mod_txt").value;
                if (customer == '') {
                    show_error_msg_modal('Please Enter Employee Name');
                    validate_errors = true;
                    return false;
                } else {
                    validate_errors = false;
                        return true;
                }
            }

            function load_this_area(this_element) {
                //          var id_areaList = $(this_element).closest('tr').find("td:first").html();
                var id_areaList = $(this_element).closest('tr').find(':nth-child(1)').html();
                var name = $(this_element).closest('tr').find(':nth-child(2)').html();
                var description = $(this_element).closest('tr').find(':nth-child(3)').html();
                var status = $(this_element).closest('tr').find(':nth-child(4)').html();
                //          alert (id_areaList +' - '+ name+' - '+description +' - '+status );

                $('#id_areaList').val(id_areaList);
                $('#name').val(name);
                $('#description').val(description);
            }
            function convertDecimalPoint() {
                var cdt = document.getElementById("crid_lim").value;
                //     cdt=accounting.formatMoney(cdt);
                document.getElementById("crid_lim").value = '';
                cdt = accounting.formatNumber(cdt, 2, ",");
                document.getElementById("crid_lim").value = cdt;
                //      alert(cdt);
            }


            //  ===================================== customer rep 

            function genarateInitials_onchange() {
                var initial = document.getElementById('initials').value;
                if (initial != '') {
                    $.ajax({
                        url: '<?php echo base_url("rep_List_Control/checkRepInitialsAlreda_exist"); ?>',
                        type: 'POST',
                        data: {
                            "initials": initial,
                            //    "rep": rep,
                        },
                        success: function (data) {
                            //    alert(data);
                            if (data == 'cusInitial Not Exist') {
                                document.getElementById('errorMsg').innerHTML = '';
                            } else {
                                document.getElementById('errorMsg').innerHTML = 'This Rep Initials ' + initial + ' Already Exst.';
                                document.getElementById('errorMsg').style.color = "Red";
                            }
                        }
                    });
                }
            }

            function genarateInitials() {
                var rep = document.getElementById('name').value;
                //--------------------------------------------- this create initials
                var abbr = '';
                if (rep != '') {
                    rep = rep.split(' ');
                    for (var i = 0; i < rep.length; i++) {
                        abbr += rep[i].substr(0, 1);
                    }
                    var initials = abbr.toUpperCase();
                    document.getElementById('initials').value = initials;
                    //---------------------------------------------
                    $.ajax({
                        url: '<?php echo base_url("rep_List_Control/checkRepInitialsAlreda_exist"); ?>',
                        type: 'POST',
                        data: {
                            "initials": initials,
                            //    "rep": rep,
                        },
                        success: function (data) {
                            //    alert(data);
                            if (data == 'cusInitial Not Exist') {
                                document.getElementById('errorMsg').innerHTML = '';
                            } else {
                                document.getElementById('errorMsg').innerHTML = 'This Rep Initials ' + initials + ' Already Exst.';
                                document.getElementById('errorMsg').style.color = "Red";
                            }
                        }
                    });
                }
            }
            function checkRepExisist() {
                var repName = document.getElementById('name').value;
                if (repName != '') {
                    $.ajax({
                        url: '<?php echo base_url("rep_List_Control/checkRepExisist"); ?>',
                        type: 'POST',
                        data: {
                            "repName": repName,
                        },
                        success: function (data) {
                            //    alert(data);
                            if (data == 'cusName Not Exist') {
                                document.getElementById('errorMsg').innerHTML = '';
                            } else {
                                document.getElementById('errorMsg_repName').innerHTML = 'This Rep Name ' + repName + ' Already Exst.';
                                document.getElementById('errorMsg_repName').style.color = "Red";
                            }
                            genarateInitials();
                        }
                    });
                } else {
                    document.getElementById('errorMsg_repName').innerHTML = '';
                }
            }


            function checkIdAlreda_exist() {
				var Employee = document.getElementById('emp_id_md_txt').value;
				if (Employee != '') {
				$.ajax({
					url: '<?php echo base_url("Employee_list_control/checkIdAlreda_exist"); ?>',
					type: 'POST',
					data: {
					"employeeid": Employee,
					},
					success: function (data) {
                        // alert(data);
					if (data == 'Employee ID Not Exist') {
						document.getElementById('errorMsg').innerHTML = '';
					} else {
                        alert('This Employee Id already exst.Use New Employee ID..');
						// document.getElementById('errorMsg').innerHTML = 'This Employee Id already exst.';
						// document.getElementById('errorMsg').style.color = "Red";
                        document.getElementById('emp_id_md_txt').value = '';
					}
					//                                        var json_value = JSON.parse(data);
					//                                        document.getElementById('address').value = json_value[0][0]['address'];
					//                                        document.getElementById('currency').value = json_value[1][0]['carancy'];
					//                                        document.getElementById('rate').value = json_value[1][0]['rate'];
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