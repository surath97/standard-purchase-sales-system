
<!-- Export customize modal pdf -->
<div id="customize_export_reports_modal" class="modal fade clearOnClose customize_export_reports_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title">Export PDF</h5>
            </div>

            <form id="customize_export_reports_modal_form">
                <div class="modal-body">
                    <div class="row col-md-12">
                        <div class="customize_exports_fields">
                            <h5>Fields</h5>
                            <div class="fields">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="control-success" checked="checked" name="demo">
                                        Demo
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <hr>
                    <div class="row col-md-2">
                        <div class="">
                            <div class="customize_exports_page_layout">
                                <h5>Layout</h5>
                                <div class="fields">
                                    <div class="">
                                        <div class="checkbox p-0">
                                            <label class="p-0 m-0">
                                                <input type="radio" class="control-success pageLayoutRadio" checked="checked" name="page_layout" value="portrait"> Portrait
                                            </label>
                                        </div>
                                        <div class="checkbox p-0 m-0">
                                            <label class="p-0">
                                                <input type="radio" class="control-success pageLayoutRadio" name="page_layout" value="landspace"> Landspace
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <h5>Page Size</h5>
                        <div class="col-sm-6 m-0">
                            <div class="checkbox p-0 mt-0">
                                <label class="p-0">
                                    <input type="radio" class="control-success pdfExportageSizeRadio" name="page_size" value="a5"> A5
                                </label>
                            </div>
                            <div class="checkbox p-0">
                                <label class="p-0">
                                    <input type="radio" class="control-success pdfExportageSizeRadio" name="page_size" value="a3"> A3
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 m-0">
                            <div class="checkbox p-0 mt-0">
                                <label class="p-0">
                                    <input type="radio" class="control-success pdfExportageSizeRadio" checked="checked" name="page_size" value="a4"> A4
                                </label>
                            </div>
                            <div class="checkbox p-0">
                                <label class="p-0">
                                    <input type="radio" class="control-success pdfExportageSizeRadio" name="page_size" value="letter"> LT
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <hr>
                    <div class="">
                        <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                        <button type="button" id="customize_export_reports_modal_form_export_pdf" value="" class="btn btn-form-export"><i class="icon-file-pdf"></i> Export PDF</button>
                     <br/>
                    </div>
                    <div class="modal-footer hide">
                    </div>
            </form>
        </div>
    </div>
</div>
</div>
<!--/ Export customize modal -->
<!-- Export customize modal excel -->
<div id="customize_excel_export_reports_modal" class="modal fade clearOnClose customize_export_reports_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title">Export Excel</h5>
            </div>

            <form id="customize_excel_export_reports_modal_form">
                <div class="modal-body">
                    <div class="row col-md-12">
                        <div class="customize_exports_fields">
                            <h5>Fields</h5>
                            <div class="fields">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="control-success" checked="checked" name="demo">
                                        Demo
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <hr>
                    <div class="">
                        <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                        <button type="button" id="customize_excel_export_reports_modal_form_export" value="" class="btn btn-form-export"><i class="icon-file-excel"></i> Export Excel</button>
                        <br/>
                    </div>
                    <div class="modal-footer hide">
                        <a href="" id="excel_download_link">Click to excel</a>
                        <br/><br/>
                    </div>
            </form>
        </div>
    </div>
</div>
</div>
<div id="alertErrorModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Alert</h4>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;">
                <p id="alert_error_modal_msg">Vendor Name already Exist!</p>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal"   class="btn btn-primary" id="ok">OK</button>

            </div>
        </div>

    </div>
</div>

<div id="modalCustomizeColumns" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Customize Columns</h4>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: left;max-height:400px;overflow:auto">
                <p>Please select required columns</p>
                <form id="customize_columns_show" >
                

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal"  class="btn btn-primary btn-flat " id="ok">Cancel</button>
                <button type="button" class="btn bg-purple btn-flat customize_columns_btn"  >Update</button>

            </div>
        </div>

    </div>
</div>
<script>

    var last_selected_obj;


    function init_customize_colum(tbl,formType,margin=false){
        var marginLeft  =   '20px';

        if(margin){
            marginLeft  =   '0px';
        }
        $(tbl+"_length").append('<button type="button" data-tbl="'+tbl+'" data-form="'+formType+'" class="btn btn-sm btn-flat bg-blue cutomize_cols" style="margin-left: '+marginLeft+';"><i class="fa fa-cogs"></i> Column Customize</button>');
    }

    $(".customize_columns_btn").on('click',function(){
        $.ajax({
            url: "<?php echo base_url("Column_customize_con/save_columns"); ?>",
            type: 'POST',
            data: $("#customize_columns_show").serialize(),
            success: function (data) {
                var data_json   =   JSON.parse(data);
                $("#modalCustomizeColumns").modal('hide');

                show_error_msg_modal("Successfully update, Please refresh the page for changes.");
                // location.reload();
                
            }
        });
    })
    $('body').on('click','.cutomize_cols',function(){
        var formName    =   $(this).attr('data-form');
        var tblName     =   $(this).attr('data-tbl');

        $.ajax({
                url: "<?php echo base_url("Column_customize_con/get_columns_active"); ?>",
                type: 'POST',
                data: {
                    "formName": formName,
                },
                success: function (data) {
                    var data_json   =   JSON.parse(data);
                    $("#customize_columns_show").html('<input type="hidden" name="formName" value="'+formName+'"/>');
                    $("#customize_columns_show").append('<input type="hidden" name="tblName" value="'+tblName+'"/>');

                    $("#customize_columns_show").append('<table class="table" style="width:100%"><thead><tr><th>Column</th><th>Width</th></tr></thead><tbody>');
                    for(var i=0;i<data_json.length;i++){
                        var check_col   =   "";
                        var disable_col   =   "";
                        if(data_json[i]['enable']==1){check_col="checked";}
                        if(data_json[i]['locked']==1){disable_col="disabled title='Locked Column Cannot Untick'";}

                        var table_data  =   '<tr>';
                        table_data      +=   '<td>';
                        table_data      +=   '<input type="checkbox" name="check_column_cus_'+data_json[i]['id']+'" value="1"'+check_col+' '+disable_col+'/> ';
                        if (data_json[i]['column_alias'] == 'Serial No') {
                            table_data      +=   '<span> Number </span>';
                        } else if(data_json[i]['column_alias'] == 'Vendor Name'){
                            table_data      +=   '<span> Vendor </span>';
                        } else {
                            table_data      +=   '<span>'+data_json[i]['column_alias']+'</span>';
                        }
                        
                        table_data      +=   '<input type="hidden" name="column_cus_id[]" value="'+data_json[i]['id']+'"/> ';
                        table_data      +=   '</td>';
                        table_data      +=   '<td>';
                        table_data      +=   '<input type="text" name="check_width_cus_'+data_json[i]['id']+'" value="'+data_json[i]['width']+'"'+check_col+'/> ';
                        table_data      +=   '</td>';
                        table_data      +=   '</tr>';
                        $("#customize_columns_show table").append(table_data);

                        // $("#customize_columns_show").append('<input type="checkbox" name="check_column_cus_'+data_json[i]['id']+'" value="1"'+check_col+'/> ');
                        // $("#customize_columns_show").append('<span>'+data_json[i]['column_alias']+'</span>');
                        // $("#customize_columns_show").append('<input type="hidden" name="column_cus_id[]" value="'+data_json[i]['id']+'"/> ');
                        // $("#customize_columns_show").append('<br/>');
                    }
                    $("#customize_columns_show").append('</tbody></table>');


                    $("#modalCustomizeColumns").modal('show');
                    
                }
            });
    });
    function show_error_msg_modal(msg){
        // $("#alertErrorModal").modal('show');
        // $("#alert_error_modal_msg").html(msg);
        $("#colCustomizeErrorModal").modal('show');
        $("#col_alert_error_modal_msg").html(msg);
    }
    function addTerms() {

    }
    $("#cmb_terms").on('change',function () {
        if ($("#cmb_terms :selected").text() == 'Add New') {
            last_selected_obj   =   this;
            $("#termsDetails").html('');
            $('#termsModal').modal('show');
        }
    });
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
                    //                                alert(data);
                    if (data == 'TRUE') {
                        $("#termsDetails").html('Data has been submitted!');
                        $("#termsDetails").css('color','lime');
                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                        var mySelect =last_selected_obj,
                            newOption = document.createElement('option');

                        if (typeof newOption.innerText === 'undefined')
                        {
                            newOption.textContent = terms;
                        } else
                        {
                            newOption.innerText = terms;
                        }
                        mySelect.appendChild(newOption);

                        $("#txtterms").val('');
                        $(last_selected_obj).val(terms);
                        refreshAllSelect();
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
    }

    $("#ref").on('change',function () {
        if ($("#ref :selected").text() == 'Add New') {
            last_selected_obj   =   this;
            $('#repModal').modal('show');
        }
    });
    function saveAddRepPopup() {
        var rep_name = document.getElementById("rep_name").value;
        var initials = document.getElementById("initials").value;
        var repType = document.getElementById("repType").value;
        if (rep_name !== '') {
            //if (initials !== '') {
            $.ajax({
                url: "<?php echo base_url("Customer_list_control/saveRepPopup"); ?>",
                type: 'POST',
                data: {
                    "rep_name": rep_name,
                    //"initials": initials,
                    "initials": rep_name,
                    "repType": repType,
                },
                success: function (data) {
                    //                                alert(data);
                    if (data == 'TRUE') {

                        $("#repDetails").html('Data has been submitted!');
                        $("#repDetails").css('color','lime');
                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                        var mySelect =last_selected_obj,
                            newOption = document.createElement('option');

                        if (typeof newOption.innerText === 'undefined')
                        {
                            newOption.textContent = rep_name;
                        } else
                        {
                            newOption.innerText = rep_name;
                        }
                        mySelect.appendChild(newOption);

                        $("#rep_name").val('');
                        $("#initials").val('');
                        $("#repType").val('');
                        $(last_selected_obj).val(terms);
                        refreshAllSelect();

                        //                                    var a = document.getElementById("lblErr");
                        //                                    a.innerHTML = "This Account Name Allready Exist";
                    } else {

                    }
                    return;
                }
            });

            /* } else {
             document.getElementById('repDetails').innerHTML = 'Enter Initials.';
             document.getElementById('repDetails').style.color = "Red";

             }*/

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

    $("#currency_md_txt").on('change',function () {
        if ($("#currency_md_txt :selected").text() == 'Add New') {
            last_selected_obj   =   this;
            $('#currDetails').html('');
            $('#currencyModal').modal('show');
        }
    });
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
                            //                                alert(data);
                            if (data == 'TRUE') {
                                $("#currDetails").html('Data has been submitted!');
                                $("#currDetails").css('color','lime');
                                //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                var mySelect =last_selected_obj,
                                    newOption = document.createElement('option');

                                if (typeof newOption.innerText === 'undefined')
                                {
                                    newOption.textContent = curr_name;
                                } else
                                {
                                    newOption.innerText = curr_name;
                                }
                                mySelect.appendChild(newOption);

                                $("#rep_name").val('');
                                $("#initials").val('');
                                $("#repType").val('');
                                $(last_selected_obj).val(terms);
                                refreshAllSelect();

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
</script>

<div class="modal fade termsModal " tabindex="-1"  style="z-index: 100000"  data-backdrop="static" data-keyboard="false" id="termsModal" role="dialog">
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
                        <input type="text" class="form-control" name="txtterms" id="txtterms" >
                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                    </div>

                </div>
                <div class="form-group">
                    <label for="txtNetDu" class="col-sm-3 control-label">Net Due In&nbsp;</label>
                    <div class="col-sm-5">
                        <input type="text" class="form-control" name="txtNetDu" id="txtNetDu" >
                    </div>
                    <label  class="col-sm-3">days</label>

                </div>
                <div class="form-group">
                    <label for="txtDisc_prsnt" class="col-sm-3 control-label">Discount Percentage is&nbsp;</label>
                    <div class="col-sm-5">
                        <input type="text" class="form-control" name="txtDisc_prsnt" id="txtDisc_prsnt" >
                    </div>

                </div>
                <div class="form-group">
                    <label for="txtDisc_paid" class="col-sm-3 control-label">Discount if paid within&nbsp;</label>
                    <div class="col-sm-5">
                        <input type="text" class="form-control col-sm-8" name="txtDisc_paid" id="txtDisc_paid" >
                        <label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>
                    </div>
                    <label  class="col-sm-3">days</label>

                </div>
            </div>

            <div class="flex-columns" >
                <div class=" modal-footer">
                    <!--<div class="navbar-header">-->
                    <div class="col-sm-11">
                        <button type="button"  id="btnSaveterms" name="btnSaveterms" class="btn btn-info oredrBy "  onclick="saveTermsPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                        <button type="button"  id="btnSaveterms" class="btn btn-success " data-dismiss="modal"  onclick="saveTermsPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                        <!--                                </div>-->
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!--======================model Rep============================-->
<div class="modal fade repModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="repModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content center ">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Rep List</h4>
            </div>
            <div class="modal-body">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="rep_name" class="col-sm-4 control-label">Rep Name &nbsp; <span style="color:red;" >*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="rep_name" id="rep_name" onblur="checkRepExisist()" placeholder=" customer rep name" >
                            <?php echo form_error('rep_name'); ?>
                        </div>
                    </div>

                    <div class="form-group hide">
                        <label for="initials" class="col-sm-4 control-label">Rep Initials &nbsp; <span style="color:red;" >*</span> </label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="initials" id="initials"  onblur="genarateInitials_onchange()" placeholder=" customer rep initials ">
                            <?php echo form_error('initials'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="repType" class="col-sm-4 control-label">Rep Type &nbsp;</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="repType" id="repType" placeholder=" customer rep type">
                            <?php echo form_error('repType'); ?>
                            <label for="repDetails" id="repDetails" class="col-sm- control-label">&nbsp;</label>
                        </div>
                    </div>


                </div>

                <div class="flex-columns" >
                    <div class=" modal-footer">
                        <!--<div class="navbar-header">-->
                        <div class="col-sm-12">
                            <button type="button"  id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy "  onclick="saveAddRepPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                            <button type="button"  id="btnSaveClass" class="btn btn-success " data-dismiss="modal"  onclick="saveAddRepPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                            <!--                                </div>-->
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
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
                        <label for="curr_" class="col-sm-4 control-label">Name &nbsp; <span style="color:red;" >*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="curr_name" id="curr_name" placeholder=" currency name">
                            <?php echo form_error('name'); ?>
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="curr_Symbols" class="col-sm-4 control-label">Symbols &nbsp; <span style="color:red;" >*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" maxlength="3" name="curr_symbols" id="curr_Symbols" placeholder=" symbols">
                            <?php echo form_error('curr_Symbols'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="curr_rate" class="col-sm-4 control-label">Rate &nbsp; <span style="color:red;" >*</span></label>
                        <div class="col-sm-8">
                            <input type="number"   class="form-control" name="curr_rate" id="curr_rate" placeholder=" rate">
                            <?php echo form_error('rate'); ?>
                        </div>
                    </div>




                    <div class="form-group">
                        <label for="desc" class="col-sm-4 control-label">
                            Description &nbsp;
                        </label>
                        <div class="col-sm-8">
                            <textarea id="curr_description" name="curr_description" class="form-control" placeholder="description"  ></textarea>
                            <?php echo form_error('curr_description'); ?>
                            <label for="currDetails" id="currDetails" class="col-sm- control-label">&nbsp;</label>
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


<!--Vendor ADVANCE SEARCH -->

<div id="advanceVenSearch" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width: 69vw;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #676767;color: #FFF;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Vendor Advance Search</h4>
            </div>
            <div class="modal-body">
                <table style="width:100%;" class="table" id="advancevendorsearch">
                    <thead style="background: #57579e;color:#FFF">
                        <tr>
                            <td>Code</td>
                            <td>Name</td>
                            <td>Address</td>
                            <td>Mobile</td>
                            <td>E-Mail</td>
                            <td>Action</td>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>


<!--END OF Vendor ADVANCE SEARCH -->
<!--Customer ADVANCE SEARCH -->

<div id="advanceCusSearch" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width: 69vw;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #676767;color: #FFF;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Customer Advance Search</h4>
            </div>
            <div class="modal-body">
                <table style="width:100%;" class="table" id="advancecustomersearch">
                    <thead style="background: #57579e;color:#FFF">
                        <tr>
                            <td>Code</td>
                            <td>Name</td>
                            <td>Address</td>
                            <td>Mobile</td>
                            <td>E-Mail</td>
                            <td>Action</td>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>


<!--END OF Customer ADVANCE SEARCH -->

<!--ITEMS ADVANCE SEARCH -->

<div id="advanceItemSearch" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width: 69vw;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #676767;color: #FFF;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Item Advance Search</h4>
            </div>
            <div class="col-sm-12" style="padding-left: 16px;padding-right: 16px;">
            <div class="modal-body">
            <div class="col-sm-12" style="padding-left: 1px;padding-right: 1px;">
                <table style="width:103%;table-layout: fixed;margin-left: -14px;" class="table-bordered table-striped table-hover table-responsive-new" id="advanceitmsearch"  >
                    <thead style="background: #57579e;color:#FFF;height: 31px;">
                        <tr>
                            <td style="text-align: center">Item Name</td>
                            <td style="text-align: center">Purchase Des.</td>
                            <td style="text-align: center">Sales Des.</td>
                            <td style="text-align: center">Item Type</td>
                            <td style="text-align: center">Sales Price</td>
                            <td style="text-align: center">Purchase Price</td>
                            <td style="text-align: center">Action</td>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
            </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>


<!--END OF ITEMS ADVANCE SEARCH -->


<!--ITEMS ADVANCE SEARCH -->

<div id="authAdminModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width: 300px;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #676767;color: #FFF;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Admin Authentication Required</h4>
            </div>
            <div class="modal-body">
                <form action="" method="post">
                    <div class="form-group">
                        <label class="control-label">Username</label>
                        <input type="text" name="admin_auth_username" id="admin_auth_username" class="form-control"/>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Password</label>
                        <input type="password" name="admin_auth_password" id="admin_auth_password" class="form-control"/>
                    </div>
                    <div class="form-group">
                        <button type="button" name="admin_auth_submit" id="admin_auth_submit" class="btn btn-flat bg-blue pull-right"><i class="fa fa-lock"></i> Authenticate</button>
                    </div>
                    <div class="clearfix" style="clear: both"></div>
                </form>
            </div>
        </div>

    </div>
</div>


<!--END OF ITEMS ADVANCE SEARCH -->


<script>
    var advanceVenSearchTbl;
    var advanceItemSearchTbl;
    var advanceCusSearchTbl;
    var lastSelectedObj;

    $("body").on('change','#venName',function () {
        lastSelectedObj =   this;
        if($(this).find('option:selected').text()=='Advance Search'){
            $(this).val('');
            refreshAllSelect();
            createadvanceVenSearchAjax();
        }
        if($(this).find('option:selected').text()=='Customer Search'){
            $(this).val('');
            refreshAllSelect();
            createadvanceCusSearchAjax();
        }
    });
    $("body").on('change',"[id^='itemCode_se']",function () {
        lastSelectedObj =   this;

        if($(this).find('option:selected').text()=='Advance Search'){
            $(this).val('');
            refreshAllSelect();
            createadvanceItemSearchAjax();
        }
    });
    var admin_authenticated =   false;
    var admin_auth_last_obj;
    var admin_auth_last_btn;
    $('body').on('click','.auth_admin',function () {

        if(admin_authenticated){

        }else{
            $("#authAdminModal").modal('show');
            admin_auth_last_obj =   this;
            event.preventDefault();
        }
    });

    $('body').on('click','#admin_auth_submit',function () {
       $(this).html('<i class="fa fa-spinner fa-spin"></i> Authenticating...');
       $(this).prop('disabled',true);
       admin_auth_last_btn =   this;
       var admin_username   =   $("#admin_auth_username").val();
       var admin_password   =   $("#admin_auth_password").val();

        $.ajax({
            url: '<?php echo base_url("Admin_auth_con/auth_admin"); ?>',
            type: 'POST',
            data: {
                "username": admin_username,
                "password": admin_password,
            },
            success: function (data) {
                var json_value = JSON.parse(data);

                if(json_value['result']==true){
                    admin_authenticated =   true;
                    $(admin_auth_last_obj)[0].click();
                }else{
                    $(admin_auth_last_btn).html('<i class="fa fa-lock"></i> Authenticate');
                    $(admin_auth_last_btn).prop('disabled',false);
                    alert("Authentication error, Password not match or username is not an admin");
                }
 

            }
        });
    });

    function createadvanceVenSearchAjax() {
        $("#advanceVenSearch").modal('show');

        if(advanceVenSearchTbl){advanceVenSearchTbl.fnDestroy();}

        advanceVenSearchTbl   =   $('#advancevendorsearch').dataTable( {
            "order":[[0,'desc']],
            "bProcessing": true,
            "bServerSide": true,
            "sAjaxSource": "<?php echo base_url('Vendor_center_con/get_vendor_list_ajax');?>",
            "searchDelay": 450,
            "aoColumns": [
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-center"}
            ]
        } );

        $('#advancevendorsearch_filter input').unbind();
        $('#advancevendorsearch_filter input').bind('keyup', function(e) {

            if(e.keyCode == 13) {
                advanceVenSearchTbl.fnFilter(this.value);
            }
        });
    }
    function createadvanceCusSearchAjax() {
        $("#advanceCusSearch").modal('show');

        if(advanceCusSearchTbl){advanceCusSearchTbl.fnDestroy();}

        advanceCusSearchTbl   =   $('#advancecustomersearch').dataTable( {
            "order":[[0,'desc']],
            "bProcessing": true,
            "bServerSide": true,
            "sAjaxSource": "<?php echo base_url('Customer_center_con/get_customer_list2_ajax');?>",
            "searchDelay": 450,
            "aoColumns": [
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-center"}
            ]
        } );

        // $('#advancecustomersearch_filter input').unbind();
        // $('#advancecustomersearch_filter input').bind('keyup', function(e) {

        //     if(e.keyCode == 13) {
        //         advanceCusSearchTbl.fnFilter(this.value);
        //     }
        // });
    }

    function createadvanceItemSearchAjax() {
        $("#advanceItemSearch").modal('show');

        if(advanceItemSearchTbl){advanceItemSearchTbl.fnDestroy();}

        advanceItemSearchTbl   =   $('#advanceitmsearch').dataTable( {
            "order":[[0,'desc']],
            "bProcessing": true,
            "bServerSide": true,
            "sAjaxSource": "<?php echo base_url('Vendor_center_con/get_item_list_ajax');?>",
            "searchDelay": 450,
            "aoColumns": [
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-left"},
                {"sClass": "text-right"},
                {"sClass": "text-right"},
                {"sClass": "text-center"}
            ]
        } );

        $('#advanceitmsearch_filter input').unbind();
        $('#advanceitmsearch_filter input').bind('keyup', function(e) {

            if(e.keyCode == 13) {
                advanceItemSearchTbl.fnFilter(this.value);
            }
        });
    }

    function setItemName(hash) {
       $(lastSelectedObj).val($("#"+hash).val());
       $(lastSelectedObj).trigger('change');
        $("#advanceItemSearch").modal('hide');
    }
    function setVendorName(hash) {
       $(lastSelectedObj).val($("#"+hash).val());
       $(lastSelectedObj).trigger('change');
        $("#advanceVenSearch").modal('hide');
    }

    function setCustomerName(hash) {
       $(lastSelectedObj).val($("#"+hash).val());
       $(lastSelectedObj).trigger('change');
        $("#advanceCusSearch").modal('hide');
    }


    function saveByearPopupNew(btnType) {
        var txByer = document.getElementById("txtByerNew").value;// this is txtByer textbox value.
        var txByer2 = document.getElementById("txtByerInitialsNew").value;// this is txtByer textbox value.
        var txByer3 = document.getElementById("txtByerTypeNew").value;// this is txtByer textbox value.
        //                    document.getElementById('termsDetails').innerHTML = '';
        if (txByer2 == '') {
            document.getElementById('lblByerInitialsDetailsNew').innerHTML = '<span class="errorMsg">Rep Initial Required</span>';
            document.getElementById('lblByerInitialsDetailsNew').style.color = "Red";
            $(".errorMsg").fadeOut(3000);
            return;
        }
        if (txByer != '') {
            $.ajax({
                url: "<?php echo base_url("Purches_requsisition_Control/saveByearPopup"); ?>",
                type: 'POST',
                data: {
                    "txByer": txByer,
                    "txtByerInitials": txByer2,
                    "txtByerType": txByer3,
                },
                success: function (data) {
                    if (data == 'exist') {
                        document.getElementById('lblByerDetailsNew').innerHTML = '<span class="errorMsg">Name / Initial Already Exist</span>';
                        document.getElementById('lblByerDetailsNew').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);

                    } else {
                        if (data == 'TRUE') {
                            document.getElementById('lblByerDetailsNew').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                            document.getElementById('lblByerDetailsNew').style.color = "Lime";
                            $(".errorMsg").fadeOut(3000);
                            //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                            var mySelect = document.getElementById('byer'),
                                newOption = document.createElement('option');

                            if (typeof newOption.innerText === 'undefined')
                            {
                                newOption.textContent = txByer;
                            } else
                            {
                                newOption.innerText = txByer;
                            }
                            mySelect.appendChild(newOption);
                            document.getElementById("ByerModal_formNew").reset();
//                                        document.getElementById("txtByer").value = '';
                            document.getElementById("byer").value = txByer;
                            refreshAllSelect();
                            if (btnType === 'save&Close') {
                                $('#ByerModalNew').modal('hide');
                            }

                            //                                    var a = document.getElementById("lblErr");
                            //                                    a.innerHTML = "This Account Name Allready Exist";
                        } else {

                        }

                    }
                    return;
                }
            });
        } else {
            //                        alert('name Requird...');
            document.getElementById('lblByerDetailsNew').innerHTML = '<span class="errorMsg">First Enter Name</span>';
            document.getElementById('lblByerDetailsNew').style.color = "Red";
            $(".errorMsg").fadeOut(3000);
        }
    }

    function addNewByearNew() {
        if ($("#byer :selected").text() == 'Add New') {
            document.getElementById('lblByerDetailsNew').innerHTML = '';
            $('#ByerModalNew').modal('show');
        }
    }
</script>

<form id="ByerModal_formNew" class="form-horizontal">
    <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="ByerModalNew" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content center">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Rep</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group-sm col-sm-12 p-0">
                        <label for="txtoderByName" class="col-sm-3 ">Enter Name&nbsp;</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="txtByerNew" id="txtByerNew" >
                            <label for="lblByerDetails1" id="lblByerDetailsNew" class="col-sm- ">&nbsp;</label>
                        </div>
                    </div>
                    <div class="form-group-sm col-sm-12 p-0">
                        <label for="txtoderByName" class="col-sm-3 ">Enter Initials&nbsp;</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="txtByerInitialsNew" id="txtByerInitialsNew" >
                            <label for="lblByerDetails1" id="lblByerInitialsDetailsNew" class="col-sm- ">&nbsp;</label>
                        </div>
                    </div>
                    <div class="form-group-sm col-sm-12 p-0">
                        <label for="txtoderByName" class="col-sm-3 ">Enter Type&nbsp;</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="txtByerTypeNew" id="txtByerTypeNew" >
                            <label for="lblByerDetails1" id="lblByerTypeDetailsNew" class="col-sm- ">&nbsp;</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-sm-12 p-0" style="padding-right: 30px;">
                        <button type="button"  id="btnSaveByerNew" class="btn btn-info "  onclick="saveByearPopupNew('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                        <button type="button"  id="btnSaveByerNew" class="btn btn-success "  onclick="saveByearPopupNew('save&Close')"><i class="fa fa-arrow-circle-up"></i>Save & Close</button>
                        <!--<button type="button"  id="btnSaveByer" class="btn btn-info " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save</button>-->
                    </div>
                </div>
            </div>

        </div>
    </div>
</form>

<div id="colCustomizeErrorModal" class="modal fade" role="dialog" style="z-index: 2050;">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="colerrormodal2" style="text-align: left;">
                <p id="col_alert_error_modal_msg"></p>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-primary" id="ok" onclick="location.reload();">OK</button>

            </div>
        </div>

    </div>
</div>