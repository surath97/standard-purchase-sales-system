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
<div class="content-wrapper" style="min-height: 800px;">

    <section class="content-header">
        <div class="col-sm-6 heading" style="">
            <h1 style="">
                <i class="fa fa-bars fa-fw"></i> Update Employee
            </h1>
        </div>
        <div class="col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="remove"  class="btn btn-warning new-btn pull-right last"><i class="fa fa-eraser"></i> Reset</label>
                <label for="delete" class="btn delete-btn new-btn pull-right "><i class="fa fa-trash"></i> Delete</label>
                <?php if($up_data[0]->active==0){?>
					<label for="inactive" class="btn inactive-btn pull-right"><i class="fa fa-ban"></i> Inactive</label>
				<?php }else{?>
					<label for="active" class="btn active-btn pull-right"><i class="fa fa-check"></i> Active Employee</label>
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
            $error_msg = $this->session->flashdata('foringKey_error_msg');
            if (!empty($error_msg)) {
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

        <form class="form-horizontal validate-form" action="<?php echo base_url('Employee_list_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
                    
            <input type="hidden" value="<?php echo $up_data[0]->empID; ?>" class="form-control"  name="id" id="id" placeholder="">
                
            <div class="box box-primary col-sm-12">

                <div class="row">

                    <div class="col-sm-6">

                        <div class="form-group">
                            <label for="name_mod_txt" class="col-sm-4 ">Name&nbsp;<span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" value="<?php echo $up_data[0]->empName; ?>" name="name_mod_txt" id="name_mod_txt" placeholder="name">
                                <?php echo form_error('name_mod_txt'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="emp_id_md_txt" class="col-sm-4 ">Employee ID &nbsp;  <span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text"  class="form-control" value="<?php echo $up_data[0]->empNum; ?>" name="emp_id_md_txt" placeholder=" Employee ID">
                                <?php echo form_error('emp_id_md_txt'); ?>
                                <!--value="<?php // echo set_value('code_md_txt');    ?>"-->
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone_md_txt" class="col-sm-4 " >Mobile Number&nbsp; </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" onkeydown="validateNumber(event);" maxlength="10" value="<?php echo $up_data[0]->phone; ?>" name="phone_md_txt" id="phone_md_txt" placeholder=" phone">
                                <?php echo form_error('phone_md_txt'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="gender_md_txt" class="col-sm-4 ">Gender &nbsp;<span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <select name="gender_md_txt"  class="form-control" required>
                                    <option></option>
                                    <option value="Male"<?PHP if ($up_data[0]->gender == 'Male'){echo 'selected';}?> >Male</option>
                                    <option value="Female"<?PHP if ($up_data[0]->gender == 'Female'){echo 'selected';}?> >Female</option>
                                    <option value="Other"<?PHP if ($up_data[0]->gender == 'Other'){echo 'selected';}?> >Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="mari_stat_md_txt" class="col-sm-4 ">Marital Status &nbsp;<span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <select name="mari_stat_md_txt"  class="form-control" required>
                                    <option></option>
                                    <option value="Single"<?PHP if ($up_data[0]->mariStat == 'Single'){echo 'selected';}?> >Single</option>
                                    <option value="Married" <?PHP if ($up_data[0]->mariStat == 'Married'){echo 'selected';}?> >Married</option>
                                    <option value="In a Relationship" <?PHP if ($up_data[0]->mariStat == 'In a Relationship'){echo 'selected';}?> >In a Relationship</option>
                                    <option value="Engaged" <?PHP if ($up_data[0]->mariStat == 'Engaged'){echo 'selected';}?> >Engaged</option>
                                    <option value="Seperated" <?PHP if ($up_data[0]->mariStat == 'Seperated'){echo 'selected';}?> >Seperated</option>
                                    <option value="Other" <?PHP if ($up_data[0]->mariStat == 'Other'){echo 'selected';}?> >Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group  ">
                            <label for="bday" class="col-sm-4 ">
                                D.O.B &nbsp;<span style="color:red;" >*</span>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" id="bday" name="bday" class="form-control date-picker" value="<?php echo $up_data[0]->bday; ?>" placeholder="Date of Birth" data-date-format="yyyy-mm-dd" required/>
                                <?php echo form_error('bday'); ?>
                            </div>
                        </div>

                        <div class="form-group  ">
                            <label for="passportNo" class="col-sm-4 ">
                               Passport No &nbsp;  
                            </label>
                            <div class="col-sm-8">
                                <input type="text" id="passportNo" name="passportNo" class="form-control" value="<?php echo $up_data[0]->passportNo; ?>" placeholder="Passport No"  />
                                <?php echo form_error('passportNo'); ?>
                            </div>
                        </div>

                        <div class="form-group last">
                            <label for="licenceNo" class="col-sm-4 ">
                                Driving Licence No &nbsp;  
                            </label>
                            <div class="col-sm-8">
                                <input type="text" id="licenceNo" name="licenceNo" class="form-control" value="<?php echo $up_data[0]->licenceNo; ?>"  placeholder="Driving Licence No"/>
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
                            <label for="nic_md_txt" class="col-sm-4 ">N.I.C &nbsp;<span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" value="<?php echo $up_data[0]->nic; ?>" name="nic_md_txt" id="nic_md_txt" placeholder=" N.I.C" required>
                                <?php echo form_error('nic_md_txt'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="Email_md_txt" class="col-sm-4 ">Email&nbsp;</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control" value="<?php echo $up_data[0]->email; ?>" name="Email_md_txt" id="Email_md_txt" placeholder=" email">
                                <?php echo form_error('Email_md_txt'); ?>
                            </div>
                        </div>


                        <div class="form-group">
                            <label for="address_mdtxt" class="col-sm-4 ">
                                Address &nbsp;
                            </label>
                            <div class="col-sm-8">
                                <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address" style="height : 132px;" ><?php echo $up_data[0]->address; ?></textarea>
                                <?php echo form_error('address'); ?>
                            </div>
                        </div>

                        
                        <div class="form-group last">
                            <label for="doj_md_txt" class="col-sm-4 ">Date of Joined
                                &nbsp; <span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" name="doj_md_txt" id="doj_md_txt" class="form-control date-picker" value="<?php echo $up_data[0]->dateOfJoined; ?>" placeholder="Date of Joined" data-date-format="yyyy-mm-dd" required>
                            </div>
                        </div>

                        <div class="form-group last hide">
                            <label for="rep" class="col-sm-4 ">Rep &nbsp; </label>
                            <div class="col-sm-8">
                                <select name="rep"  class="form-control"  >
                                    <option></option>
                                    <?php foreach($rep_list AS $list) {?>
                                        <option value="<?php echo  $list->cusInitial ?>" <?php if($up_data[0]->rep == $list->cusInitial){echo 'selected';}?> ><?php echo  $list->cusInitial ?></option>
                                        <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group hide">
                            <label for="weekly_mail" class="col-sm-4 ">Send Weekly Email&nbsp;  </label>
                            <div class="col-sm-8">
                                <input type="checkbox" name="weekly_mail" id="weekly_mail" class="" value="1" <?php if($up_data[0]->weekly_mail=='1'){echo 'checked';}?>>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="box-footer hide hidden">
                <!--<div class="col-sm-6 btn-toolbar"></div>-->
                <div class="col-sm-11 btn-toolbar right">
                    <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                    <button type="reset" id="remove" value="reset" name="reset" class="btn btn-warning pull-right btn-flat" ><i class="fa fa-refresh"></i> Reset </button>
                    <button type="submit" id="delete" value="remove" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>
                    <?php if($up_data[0]->active==0){?>
                        <button type="submit" id="inactive" value="inactive" name="inactive" class="btn btn-primary pull-right btn-flat"><i class="fa fa-ban"></i> Inactive</button>
                    <?php }else{?>
                        <button type="submit" id="active"  value="active" name="active" class="btn btn-primary pull-right btn-flat"><i class="fa fa-ban"></i> Active</button>
                    <?php } ?>
                    <button type="submit" id="update" value="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
                    <!--<button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Submit</button>-->
                </div>
            </div><!-- /.box-footer -->
        </form>

        <script>

            $(document).ready(function () {
                convertDecimalPoint();
                $("input, textarea, select").click(
                    function () {
                        //    alert("hi");
                        //   alert ($(this).siblings('.validation_errors').html());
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
                        url: "<?php echo base_url("Customer_List_Control/isCustomerExist"); ?>",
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
                            //    alert(data);
                            if (data == 'TRUE') {
                                document.getElementById('termsDetails').innerHTML = 'Data has been submitted!';
                                document.getElementById('termsDetails').style.color = "Lime";
                                //        document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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

                                //        var a = document.getElementById("lblErr");
                                //        a.innerHTML = "This Account Name Allready Exist";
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
                                //    alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('repDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('repDetails').style.color = "Lime";
                                    //        document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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

                                    //        var a = document.getElementById("lblErr");
                                    //        a.innerHTML = "This Account Name Allready Exist";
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
                        if (curr_rate !== '') {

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
                                    //    alert(data);
                                    if (data == 'TRUE') {
                                        document.getElementById('currDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('currDetails').style.color = "Lime";
                                        //        document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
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

                                        //        var a = document.getElementById("lblErr");
                                        //        a.innerHTML = "This Account Name Allready Exist";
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
                var customer = document.getElementById("name_mod_txt").value;
                if (customer == '') {
                    show_error_msg_modal('Please Enter Employee Name');
                    validate_errors = true;
                    return false;
                } else {
                    validate_errors = false;
                    return true;
                //
                //    var phone = document.getElementById("phone_md_txt").value;
                //    if (phone == '') {
                //        alert('please Enter Phone');
                //        return false;
                //    } else {
                //        var Email = document.getElementById("Email_md_txt").value;
                //        if (Email == '') {
                //            alert('please Enter Email');
                //            return false;
                //        } else {
                //            var contact = document.getElementById("contact_md_txt").value;
                //            if (contact == '') {
                //                alert('please Enter contact');
                //                return false;
                //            } else {
                //                if (status == 'exist') {
                //                    alert('customer already Exist Plsase Enter Another Name');
                //                    return false;
                //                } else {
                //                    var curr = document.getElementById("currency_md_txt").value;
                //                    if (curr == '') {
                //                        alert(' Plsase select Currency');
                //                        return false;
                //                    } else {
                //                        return true;
                //                    }
                //                }
                //            }
                //        }
                //    }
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

        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->