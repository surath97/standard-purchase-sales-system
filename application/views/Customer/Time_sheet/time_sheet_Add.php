<!-- Content Wrapper. Contains page content -->
<style>

    #aa{
        background-color: pink;
        width: 100px;
        margin-left: 0px;
        color: black;
        text-align: left;
        font-weight: bold;
        padding: 4px;
        /*text-transform: uppercase;*/
        font-family: Verdana, Arial, Helvetica, sans-serif;
        font-size: xx-small;
    }
    #space{
        width:3px;
    }

    .box.box-primary {
        border-top-color: #fff;
    }
    .control-label{
        text-align:left!important;
        font-size: 14px!important;
        padding-top: 0px!important;
    }
    .form-control-custom{
        border-radius:4px!important;
		padding-left: 8px!important;
		height:30px!important;
		width:100%!important;
        border: 1px solid #a1a1a1;
    }
    .form-control{
        border: 1px solid #a1a1a1;
    }
    .select2-selection{
        padding-left: 1px!important; 
    }
    .select2-selection__rendered{
        padding-left: 8px!important;
        margin-top: -6px!important;
    }
    table td {
        padding: 0.5px !important;
    }
    /* .box-footer{
        border-top:none!important;
    } */
    /* .box.box-primary {
        border-top-color: #3c8dbc00;
    } */
    .select2-container .select2-selection--single{
		height:30px!important;
		width:100%!important;
	}
	.select2-container--default{
		width:100%!important;
	}
    .content-header .heading h1 {
        font-size: 24px;
        margin: 0;
        /* padding-top: 15px; */
    }
    .content-wrapper{
        min-height: 900px!important;
    }
    .form-group-sm .form-control{
        font-size:14px!important;
    }
    
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header header-no-top-padding">

        <div class="col-sm-12 no-padding header-new-parent" style="">
            <div class="col-sm-4 no-padding header-new-child">
                <h3 style="">
                    <i class="fa fa-bars"></i> Add Time Sheet
                </h3>
            </div>
            <div class="col-sm-8 header-new-child hide">
                <span class="pull-right">
                    <!-- <label for="remove"  class="btn btn-flat btn-warning pull-right "><i class="fa fa-eraser"></i>Reset</label>
                    <label for="sv_c" class="btn btn-flat btn-info pull-right "><i class="fa fa-arrow-circle-up"></i>Save & Close</label>
                    <label for="sv_nw"  class="btn btn-flat btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Save & New</label> -->
                </span>
            </div>
        </div>

    </section>


    <!-- Main content -->
    <section class="">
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
        <div class="box-body well " style="background-color: white">
            <!--***********************Start creating your amazing application!**********************-->
            
            <form class="form-horizontal validate-form" action="<?php echo base_url('customer_controll/Time_sheet_controll/submitForm'); ?>" method="post" onsubmit="/*checkEmpty()*/">
                <div class="box box-primary col-sm-12 well" style="padding:0 10px 0 10px;">
                    <div class=" with-border " >
                        <input type="hidden"   class="form-control" name="rowcount" id="rowcount"  value="1"  >
                    </div><!-- /.box-header -->
                    <div class="col-sm-12 row">
                        <div class="row">
                            <div class="col-sm-3 form-group-sm">
                                <label for="selVehicleNo" class="control-label">Customer Name &nbsp; <span style="color:red;" >*</span></label>
                                <div class="">
                                    <select name="venName" id="venName" class="form-control selectize" required="" onchange="addNewVender()">
                                        <option></option>
                                        <option value="AddNew">Add New</option>
                                        <option value="">Customer Search</option>
                                        <?php
                                        foreach ($customerList as $list) {
                                        ?>
                                            <option value="<?php echo $list->customer; ?>"><?php echo $list->customer; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('venName'); ?>
                                </div>
                            </div>
                            <div class="col-sm-3 form-group-sm">
                                <label for="selVehicleNo" class="control-label">Class &nbsp; <span style="color:red;" >*</span></label>
                                <div class="">
                                    <select name="class" id="class" class="form-control" onchange="addNewClass()">
                                        <option></option>
                                        <!--<option>Add New</option>-->
                                        <?php
                                        foreach ($classList as $clases) {
                                        ?>

                                            <option <?php if ($this->companyInfo['pref_class'] == $clases->className) {
                                                        echo "selected";
                                                    } ?> value="<?php echo $clases->className; ?>"><?php echo $clases->className; ?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>
                                <?php  ?>
                                </div>
                            </div>
                            <div class="col-sm-2 form-group-sm">
                                <label for="site"
                                class="control-label">Site&nbsp; 
                                </label>
                                <select name="site" id="site" class="form-control"
                                onchange="addNewSite();applyHeaderSiteToGridSite()" required >
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php if ($_SESSION['session_user_data']['userAssignSite'] > 0) { ?>
                                <!--<option disabled="true">Add New</option>-->
                                <?php } else { ?>
                                <!--<option>Add New</option>-->

                                <?php } ?>
                                <?php foreach ($siteList as $sites) { ?>
                                <option
                                <?php if($this->companyInfo['pref_site']==$sites->siteName){echo 'selected';}?> value="<?php echo $sites->siteName ?>"<?php if ($sites->siteName == 'Main Branch') {
                                    //echo 'selected';
                                } ?>><?php echo $sites->siteName ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                            <!--</div>-->
                            </div>
                                <div class="col-sm-2 form-group-sm">
                                    <label for="selLoad" class="control-label">Load &nbsp; </label>
                                    <div class="">
                                        <select name="selLoad" id="selLoad" class="form-control" onchange="loadJobCard()">
                                            <option></option>
                                        </select>
                                    <?php  ?>
                                    </div>
                                </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-2 pull-right">
                                <div class="form-group-sm">
                                    <label for="acc" class="control-label">Date &nbsp;</label>
                                    <input type="text" class="form-control form-control-custom date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $today; ?>" name="date"
                                    id="date" readonly>
                                </div>
                                <div class="form-group-sm" style="">
                                    <label for="acc" class="control-label">No &nbsp;</label>
                                    <input type="text" class="form-control form-control-custom" id="serialNo" name="serialNo" value="<?php echo $serialNo;?>" style="text-align:right;" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-2 form-group-sm">
                                <label for="shipVia" class="control-label">Vehicle reg &nbsp; <span style="color:red;" >*</span></label>
                                <div class="">
                                    <select name="shipVia" id="shipVia" class="form-control" onchange="addShipVia()">
                                        <option></option>
                                        <option>Add New</option>
                                        <?php
                                        foreach ($shipVia as $row) {
                                        ?>

                                            <option value="<?php echo $row->vehicle_no; ?>"><?php echo $row->vehicle_no; ?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>
                                <?php  ?>
                                </div>
                            </div>
                            <div class="col-sm-2 form-group-sm">
                                <label for="make_model" class="control-label">Make / Model &nbsp; </label>
                                <div class="">
                                    <input type="text" class="form-control form-control-custom" name="make_model" id="make_model" readonly>
                                <?php  ?>
                                </div>
                            </div>
                            <div class="col-sm-2 form-group-sm">
                                <label for="vehicle_color" class="control-label">Vehicle Color &nbsp; </label>
                                <div class="">
                                <input type="text" class="form-control form-control-custom" name="vehicle_color" id="vehicle_color" readonly>
                                <?php  ?>
                                </div>
                            </div>
                            <div class="col-sm-2 form-group-sm">
                                <label for="engine_no" class="control-label">Engine No &nbsp; </label>
                                <div class="">
                                    <input type="text" class="form-control form-control-custom" name="engine_no" id="engine_no" readonly>
                                <?php  ?>
                                </div>
                            </div>
                            <div class="col-sm-2 form-group-sm">
                                <label for="chasis_no" class="control-label">Chasis No &nbsp;</label>
                                <div class="">
                                    <input type="text" class="form-control form-control-custom" name="chasis_no" id="chasis_no" readonly>
                                <?php  ?>
                                </div>
                            </div>

                            <div class="col-sm-2 form-group-sm">
                                <label for="job_card_no" class="control-label">Job Card No &nbsp;</label>
                                <div class="">
                                    <input type="text" class="form-control form-control-custom" name="job_card_no" id="job_card_no" readonly>
                                <?php  ?>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>

                    
                    
                    
                    

                    <div class="col-sm-12" style="padding-top:10px;overflow-x: scroll;padding-left:0;">

                        <table class="table table-striped table-bordered table-responsive" id="table1" style="overflow-x: scroll;">
                            <colgroup>
                                <col width="30%"/>
                                <col width="20%"/>
                                <col width="15%"/>
                                <col width="15%"/>
                                <col width="15%"/>
                                <col width="5%"/>
                            </colgroup>
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Labour Name</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                    <th>Total Working Time</th>
                                    <th ></th>
                                    <th hidden></th>
                                </tr>

                            </thead>
                            <?php

                            $item = $itemCmbData['rowCount'];
                            $account = $accountCmbData['rowCount'];
                            for ($i = 0; $i < 1; $i++) {
                                ?>
                                <tbody>
                                    <tr>
                                        <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>"
                                        name="desc_td<?php echo $i; ?>"
                                        class="form-control-sm form-control-custom" rows="1"
                                        placeholder=""
                                        style="font-size: 9;width: 320px;"></textarea></td>

                                        <td id="labour_td<?php echo $i; ?>"><select name="labour_se<?php echo $i; ?>"
                                                class="form-control-sm ab selectize"
                                                id="labour_se<?php echo $i; ?>"
                                                style="height: 26px;width:170px;">
                                                <option>
                                                <?PHP
                                                foreach ($employeList as $row) {
                                                    ?>
                                                    <option
                                                    value="<?PHP echo $row->empName ?>"><?PHP echo $row->empName ?></option>
                                                    <?PHP
                                                }
                                                ?>
                                                </option> </select></td>
                                        
                                        <td id="timeIn_td<?php echo $i; ?>"><input type="time" class="form-control-sm form-control-custom"
                                        name="timeIn_txt<?php echo $i; ?>"
                                        id="timeIn_txt<?php echo $i; ?>"
                                        style="text-align: right;width:150px;height:26px;"
                                        onblur=""
                                        onchange="">
                                        </td>

                                        <td id="timeOut_td<?php echo $i; ?>"><input type="time" id="timeOut_txt<?php echo $i; ?>" name="timeOut_txt<?php echo $i; ?>" onchange="calTotalWorkingTime('<?php echo $i; ?>');" class="form-control-sm form-control-custom" style="width:150px;height:26px;"></td>
<!--                                        //insert hidden  field-->
                                        <td id="total_WTime_td<?php echo $i; ?>"><input type="text"
                                                                    class="form-control-sm form-control-custom"
                                                                    name="total_WTime_txt<?php echo $i; ?>"
                                                                    id="total_WTime_txt<?php echo $i; ?>"
                                                                    style="width:150px;text-align: right;">
                                                                    </td>

                                        <td hidden><input type='text'  class='form-control-sm hide' name='up_<?php echo $i; ?>'  id='up_<?php echo $i; ?>' style='text-align: right;' ><input type='text'  class='form-control-sm hide' name='serial_<?php echo $i; ?>'  id='serial_<?php echo $i; ?>' style='text-align: right;'></td>
                                        <td class="text-blue">
                                            <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class='fa fa-trash fa-lg  text-blue text-right'> </i></button><!--Row Delete button -->
                                        </td>
                                    </tr> 
                                    <?php
                                }
                                ?> 


                            </tbody>
                            <tfoot>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td><button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button></td>
                            </tfoot>
                        </table>
                        <div class="">
                            <div class=" col-sm-12" style="margin-top:-40px;margin-bottom:10px;">
                                <!-- <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label> -->
                                <!-- <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button> -->
                                <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                            </div>
                        </div>
                    </div>

                </div>


                <input type="hidden" name="rowCount" id="rowCount" value="<?php echo count($itemCmbData['rowCount']);?>">

                <div class="col-sm-6 btn-toolbar"></div>
                <div class="col-sm-6 btn-toolbar ">
                        <button type="reset" id="remove" class="btn btn-warning pull-right btn-flat" name="reset"><i class="fa fa-eraser"></i> Reset</button>
                        <button type="submit" id="sv_c"  class="btn btn-info pull-right " value="save_close" name="save_close"> <i class="fa fa-arrow-circle-up"></i>Save & Close</button>
                      <button type="submit" id="sv_nw"  class="btn btn-success pull-right " value="save_new" name="save_new" > <i class="fa fa-arrow-circle-up"></i> Save & New</button>
                </div>
        </div>


        
</div><!-- /.box-header -->
<!-- form start -->
</form>  

<!--</div>-->

<!--======================model Site============================-->
<form id="sitesModal_form" class="form-horizontal">
  <div class="modal fade sitesModal " tabindex="-1" data-backdrop="static" data-keyboard="false"
  id="sitesModal" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content center ">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Site List</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="modSite" class="col-sm-3 control-label">Site Name &nbsp;</label>
          <div class="col-sm-8">
            <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="sitename" id="sitename"
            placeholder="">
            <span id="errorMsg"></span>
          </div>
        </div>

        <div class="form-group">
          <label for="telophone" class="col-sm-3 control-label">Telephone &nbsp;

          </label>
          <div class="col-sm-8">
            <input type="text" class="form-control" name="telophone" id="telophone"
            placeholder="">

          </div>
        </div>
        <div class="form-group">
          <label for="siteadd" class="col-sm-3 control-label">
            Address
          </label>
          <div class="col-sm-8">
            <textarea id="siteadd" name="siteadd" class="form-control"
            placeholder="address"></textarea>

          </div>
        </div>
        <div class="form-group">
          <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
          <div class="col-sm-8 ">
            <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- control-label">
              &nbsp;</label>
            </div>
          </div>

        </div>

        <div class="flex-columns">
          <div class=" modal-footer">
            <!--<div class="navbar-header">-->
            <div class="col-sm-11">
              <button type="button" id="btnSavesite" name="btnSavesite"
              class="btn btn-info oredrBy " onclick="saveSitePopup('save&new')"><i
              class="fa fa-arrow-circle-up"></i> Save & New
            </button>
            <button type="button" id="btnSavesite" class="btn btn-success "
            onclick="saveSitePopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
            Save & Close
          </button>
          <!--                                </div>-->
        </div>
      </div>
    </div>
  </div>

</div>
</div>
</form>

<script>
    $(document).ready(function(){
        $("input, textarea, select").click(
            function (){
                $(this).siblings('.validation_errors').remove('');
                $(this).parent().siblings('.validation_errors').remove('');
            }
        );

        // $(function () {
        //     function calculate(start,end) {
        //         // var hours = parseInt($(".Time2").val().split(':')[0], 10) - parseInt($(".Time1").val().split(':')[0], 10);
        //         var hours = parseInt(end.split(':')[0], 10) - parseInt(start.split(':')[0], 10);
        //         if(hours < 0) hours = 24 + hours;
        //         $(".Hours").val(hours);
        //     }
        //     // $(".Time1,.Time2").change(calculate);
        //     calculate();
        // });
        
    });

    function addNewVender() {
        if ($("#venName :selected").text() == 'Add New') {
            document.getElementById('lblVenderListDetails').innerHTML = '';
            $('#venderModal').modal('show');
        }
        // getUserOtherDetails();
        // rateForDecimal();
        loadJobNo();
    }

    function addNewClass() {
        if ($("#class :selected").text() == 'Add New') {
            document.getElementById('lblClassDetails').innerHTML = '';
            $('#ClassModal').modal('show');
        }
        var tableSize = $('#my_data_table_3est tbody tr').length;
        var clz = $("#class :selected").text();
        //                            alert(tableSize);                           


        for (var i = 0; i < tableSize; i++) {
            // var items = document.getElementById('itemCode_se' + i).value;
            //                        alert(objDDl);

            if (document.getElementById('class_se' + i).value == '') {
                document.getElementById('class_se' + i).value = clz;
            } else {
                continue;
            }

        }
    }

    function addShipVia() {
        if ($("#shipVia :selected").text() == 'Add New') {
            document.getElementById('lblShipViaDetails').innerHTML = '';
            $('#shipViaModal').modal('show');
        }
        getVehicleOtherDetails();
    }

    function getVehicleOtherDetails() {
        var date = document.getElementById("date").value;
        if ($("#shipVia :selected").text() !== 'Add New' && $("#shipVia :selected").text() !== '') {
            var shipVia = document.getElementById('shipVia').value;
            // console.log(shipVia);
            //   var currncy= document.getElementById('currency').value;
            //   $currncy = $this->input->post('currncy');
            //   alert(user);
            $.ajax({
                url: '<?php echo base_url("customer_controll/Job_order_controll/getVehicleOtherDetails"); ?>',
                type: 'POST',
                data: {
                    "shipVia": shipVia,
                    //  "currncy":currncy,
                },
                success: function(data) {
                    //
                    var json_value = JSON.parse(data);
                    // console.log(json_value);
                    $('#make_model').val(json_value[0]['make_model']);
                    $('#engine_no').val(json_value[0]['engine_no']);
                    $('#chasis_no').val(json_value[0]['chasis_no']);
                    $('#vehicle_color').val(json_value[0]['vehicle_color']);
                    $('#year_of_manuf').val(json_value[0]['year_of_manuf']);
                    // document.getElementById('make_model').value = json_value[0]['make_model'];
                    // document.getElementById('engine_no').value = json_value[0]['engine_no'];

                    // $("#attent").val(json_value[0][0]['contact']);
                    // var txtNetDu = json_value[0][0]['due'];
                    // var dys = parseInt(txtNetDu);
                    // if (dys == '' || dys <= 0) {

                    // } else {
                    //     addDays(date, dys);
                    // }

                    refreshAllSelect();
                }
            });
            //                    getRate();
        }
    }

    function loadJobNo(){

        if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
            $("#selLoad").html("<option value=''></option>");
            
            var user = document.getElementById('venName').value;

            $.ajax({
                url: '<?php echo base_url("Issue_note_controll/LoadJobNoList"); ?>',
                type: 'POST',
                data: {
                    "user": user,
                },
                success: function (data) {
                    var json_value = JSON.parse(data);
                    
                    for (let x = 0; x < json_value.length; x++) {
                        // alert(json_value[x]['jobNo']);
                        $("#selLoad").append("<option value="+json_value[x]['jobNo']+">"+json_value[x]['jobNo']+"</option>");
                    }
                    
                    // refreshAllSelect();
                }

            });
        }
    }

    function loadJobCard(){
        var cusName = document.getElementById('venName').value;
        var jobNo = document.getElementById('selLoad').value;

        $.ajax({
            url: "<?php echo base_url("Ajax_load_controller/get_job_card_list_to_timeSheet"); ?>",
            type: 'POST',
            data: {
                "cusName": cusName,
                "jobNumber":jobNo
            },
                    
            success: function (data) {
                $("#joborder_List").html('');
                var json_value  =   JSON.parse(data);

                var invoice_list    =   "";
                var j=0;
                for(var i=0;i<json_value.length;i++){
                    invoice_list    +=  "<tr>";
                    invoice_list    +=  "<td style='text-align:center;'>"+json_value[i]['serialNo']+"</td>";
                    invoice_list    +=  "<td>"+json_value[i]['cusName']+"</td>";
                    invoice_list    +=  "<td style='text-align:right;'>"+accounting.formatNumber(json_value[i]['totalAmount4'],2,",")+"</td>";
                    // invoice_list    +=  '<td style="text-align:center;"><button type="button" onclick="loadInvoiceData(this.id);" class="btn bg-maroon" id="'+json_value[i]['id']+'" style="width:80%;" data-dismiss="modal">Load</button></td>';
                    invoice_list += '<td style="text-align:center;"><input onclick="" type="checkbox" id="chk' + i + '"></td>';
                    invoice_list    +=  "<td><input type='hidden' value='"+json_value[i]['serialNo']+"' id='serialno_" + i + "' name='serialno_" + i + "'/></td>";
                    invoice_list    +=  "</tr>";
                    j++;
                }
                $("#listTblLength").val(j);
                $("#jobOrder").modal('show');
                $("#joborder_List").html(invoice_list);
            }
        });
    }

    function loadInvoiceData(idd) {
        var arrSerialNo = new Array();
        var tableSize = document.getElementById('listTblLength').value;
        
        var slctd = "";
        for (var i = 0; i < tableSize; i++) {
            
            if (document.getElementById('chk' + i).checked === true) {
                
                var serial = document.getElementById('serialno_' + i).value;
                
                // alert(serial);
                if (slctd == '') {
                    get_job_order_header(i);
                //     // get_job_order_mid(i);
                }
                get_job_card_grid(i);
                arrSerialNo[i] = serial;
                slctd = "true";
            } 
            // else {
            //     continue;
            // }
        }

        // get_job_order_header();
        // get_job_order_mid(idd);
        // get_job_order_grid(idd);
    }

    function get_job_order_header(idd) {
        var serial_no = document.getElementById("serialno_" + idd).value;
        
        if (serial_no == '') {
            $("#errorMsg").modal('show');
            $("#error_msg").html('<h3>Please select again</h3>');
        } else {
            $.ajax({
                url: "<?php echo base_url("Ajax_load_controller/get_job_card_header_to_timeSheet"); ?>",
                type: 'POST',
                data: {
                    "id": idd,
                    "serial_no": serial_no,
                },
                success: function(data) {

                    var json_values = JSON.parse(data);

                    $("#shipVia").val(json_values['vehicleNo']);
                    $('#make_model').val(json_values['make_model']);
                    $('#engine_no').val(json_values['engine_no']);
                    $('#chasis_no').val(json_values['chasis_no']);
                    $('#vehicle_color').val(json_values['vehicle_color']);
                    $('#year_of_manuf').val(json_values['year_of_manuf']);

                    var jobCardNo = $('#selLoad').val();
                    $('#job_card_no').val(jobCardNo);
                    getVehicleOtherDetails();
                    // $("#vat").val(json_values['cmb1']);

                    // var jobid = serial_no+',';
                    // $("#job_order_id").append(jobid);

                    refreshAllSelect();
                }
            });
        }
    }

    function get_job_card_grid(idd) {
        //addLineNew
        var serial_no = document.getElementById("serialno_" + idd).value;
        var jobNo = $('#selLoad').val();
        if (serial_no == '') {
            $("#errorMsg").modal('show');
            $("#error_msg").html('<h3>Please select again</h3>');
        } else {
            $.ajax({
                url: "<?php echo base_url("Ajax_load_controller/get_job_card_items_to_timeSheet"); ?>",
                type: 'POST',
                data: {
                    "id": idd,
                    "serial_no": serial_no,
                },
                success: function(data) {

                    var json_values = JSON.parse(data);

                    if (json_values != '') {
                        $('#txtJobNo').val(jobNo);
                    }

                    // var tableSize = $('#my_data_table_3 tbody tr').length;
                    // for (var i = 0; i < tableSize; i++) {
                    //     $('#itemCode_se' + i).val('');
                    //     $(".selectize").select2();
                    //     $('#itemCode_se' + i).parents('tr').hide();
                    // }
                    //     for(var i =0;i<json_values.length;i++){

                    //         var item_name       =   json_values[i]['item'];
                    //         var qty             =   json_values[i]['qty'];
                    //         var descitem        =   json_values[i]['desc'];
                    //         var rate            =   json_values[i]['rate'];
                    //         var discount_rate   =   json_values[i]['discount_rate'];
                    //         var discount        =   json_values[i]['discount'];
                    //         var site_grid       =   json_values[i]['site'];
                    //         var class_grid      =   json_values[i]['class'];
                    //         var unit_grid       =   json_values[i]['unit'];
                    //         var item_type       =   json_values[i]['itemType'];
                    //         var gridID          =   json_values[i]['gridID'];

                    //         addLineNew(item_name,qty,rate,discount_rate,discount,class_grid,site_grid,unit_grid,item_type,gridID,descitem)

                    //     }
                    //     refreshAllSelect();
                    // }
                    for (var i = 0; i < json_values.length; i++) {
                        
                        // var item_name = json_values[i]['item'];
                        // var qty = json_values[i]['qty'];
                        var descitem = json_values[i]['desc'];
                        // var rate = json_values[i]['rate'];
                        // var discount_rate = json_values[i]['discount_rate'];
                        // var discount = json_values[i]['discount'];
                        // var site_grid = json_values[i]['site'];
                        // var class_grid = json_values[i]['class'];
                        // var unit_grid = json_values[i]['unit'];
                        var item_type = json_values[i]['itemType'];
                        var gridID = json_values[i]['gridID'];

                       

                        var item = $("#desc_td" + i).val();
                        if (i < 2 && item == '') {
                            // $("#itemCode_se" + i).val(item_name);
                            $("#desc_td" + i).val(descitem);
                            // $("#qty_txt" + i).val(qty);
                            // $("#qty_txt" + i).attr('max', qty);
                            // $("#rate_txt" + i).val(accounting.formatNumber(rate, 2));
                            // $("#discountRate_txt" + i).val(accounting.formatNumber(discount_rate, 2));
                            // $("#discount_td" + i).val(accounting.formatNumber(discount, 2));
                            // $("#class_se" + i).val(class_grid);
                            // $("#site_se" + i).val(site_grid);
                            // $("#unit_se" + i).val(unit_grid);
                            $("#itm_type_txt" + i).val(item_type);
                            $("#up_" + i).val(gridID);
                            $("#serial_" + i).val(serial_no);
                            // $("#loadform" + i).val(loadtype);
                            // $('#itemCode_se' + i + ' option:not(:selected)').attr('disabled', true);
                            
                            // refreshAllSelect();
                            $('.selectize').select2();
                        } else {
                            addLineNew(item_type, gridID, descitem, serial_no);
                        }
                    }
                    // refreshAllSelect();
                }
            });
        }
    }

    function addLineNew(item_type, gridID, descitem, serial_no){
        item_row++;
        var table = document.getElementById("table1");
        var row = table.insertRow(item_row);
        var cell1 = row.insertCell(0);
        cell1.id = 'desc_t' + (item_row - 1);
        var cell2 = row.insertCell(1);
        cell2.id = 'labour_td' + (item_row - 1);
        var cell3 = row.insertCell(2);
        cell3.id = 'timeIn_td' + (item_row - 1);
        var cell4 = row.insertCell(3);
        cell4.id = 'timeOut_td' + (item_row - 1);
        var cell5 = row.insertCell(4);
        cell5.id = 'total_WTime_td' + (item_row - 1);
        var cell6 = row.insertCell(5);
        var cell7 = row.insertCell(6);
        cell7.hidden = true;

        cell1.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm form-control-custom' rows='1' placeholder='' style='font-size: 9;width: 320px;'  >"+descitem+"</textarea>";
        cell2.innerHTML = "<select name='labour_se" + (item_row - 1) + "' class='form-control-sm ab selectize form-control-custom' id='labour_se" + (item_row - 1) + "'  style='height: 26px;width:170px;' > <option><?PHP foreach ($employeList as $row) { ?> <option value='<?PHP echo $row->empName ?>'><?PHP echo $row->empName ?></option><?PHP } ?> </option> </select>";
        cell3.innerHTML = "<input type='time' class='form-control-sm form-control-custom' name='timeIn_txt" + (item_row - 1) + "' id='timeIn_txt" + (item_row - 1) + "' style='text-align: right;width:150px;height:26px;' onblur='' onchange=''>";
        cell4.innerHTML = "<input type='time' id='timeOut_txt" + (item_row - 1) + "' name='timeOut_txt" + (item_row - 1) + "' class='form-control-sm form-control-custom' style='width:150px;height:26px;' onchange='calTotalWorkingTime(" + (item_row - 1) + ");'>";
        cell5.innerHTML = "<input type='text'  class='form-control-sm form-control-custom' name='total_WTime_txt" + (item_row - 1) + "' id='total_WTime_txt" + (item_row - 1) + "' style='width:150px;text-align: right;' >";
        cell6.innerHTML = "<td class='text-blue text-right'> <button type='button' onclick='deleteTableRow(" + (item_row - 1) + ")' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
        cell7.innerHTML = "<input type='text'  class='form-control-sm hide' name='up_" + (item_row - 1) + "'  id='up_" + (item_row - 1) + "' style='text-align: right;' value='"+gridID+"'><input type='text'  class='form-control-sm hide' name='serial_" + (item_row - 1) + "'  id='serial_" + (item_row - 1) + "' style='text-align: right;' value='"+serial_no+"'>";

        // $("#itemCode_se" + (item_row - 1)).val(item_name);
        $("#desc_td" + (item_row - 1)).val(descitem);
        // $("#qty_txt" + (item_row - 1)).val(qty);
        // $("#qty_txt" + (item_row - 1)).attr('max', qty);
        // $("#rate_txt" + (item_row - 1)).val(accounting.formatNumber(rate, 2));
        // $("#discountRate_txt" + (item_row - 1)).val(accounting.formatNumber(discount_rate, 2));
        // $("#discount_td" + (item_row - 1)).val(accounting.formatNumber(discount, 2));
        // $("#class_se" + (item_row - 1)).val(class_grid);
        // $("#site_se" + (item_row - 1)).val(site_grid);
        // $("#unit_se" + (item_row - 1)).val(unit_grid);
        $("#itm_type_txt" + (item_row - 1)).val(item_type);
        $("#up_" + (item_row - 1)).val(gridID);
        $("#serial_" + (item_row - 1)).val(serial_no);

        $('#rowcount').val(item_row);
        $(".selectize").select2();
    }

    function calTotalWorkingTime(no) {
        
        var timeOfCall = document.getElementById('timeIn_txt' + no).value,
            timeOfResponse = document.getElementById('timeOut_txt' + no).value,
            hours = timeOfResponse.split(':')[0] - timeOfCall.split(':')[0],
            minutes = timeOfResponse.split(':')[1] - timeOfCall.split(':')[1];
        
        minutes = minutes.toString().length<2?'0'+minutes:minutes;
        if(minutes<0){ 
            hours--;
            minutes = 60 + minutes;
        }
        hours = hours.toString().length<2?'0'+hours:hours;
        $('#total_WTime_txt'+no).val(hours + ':' + minutes);
    }

    function checkEmpty(){
        var item_row = $('#rowcount').val();
        
        for (var x = 0; x < item_row; x++) {

            var cmbSelectVal = document.getElementById('itemCode_se' + x).value;
            
            if (cmbSelectVal != '') {
                $("#account_se"+x).prop('required',true);
            }
        }
    }

    var item_row = $('#table1 tbody tr').length; //table length
    $('#addLines').click(function () {
        addNewLine();
    });

    function addNewLine() {
        item_row++;
        var table = document.getElementById("table1");
        var row = table.insertRow(item_row);
        var cell1 = row.insertCell(0);
        cell1.id = 'desc_t' + (item_row - 1);
        var cell2 = row.insertCell(1);
        cell2.id = 'labour_td' + (item_row - 1);
        var cell3 = row.insertCell(2);
        cell3.id = 'timeIn_td' + (item_row - 1);
        var cell4 = row.insertCell(3);
        cell4.id = 'timeOut_td' + (item_row - 1);
        var cell5 = row.insertCell(4);
        cell5.id = 'total_WTime_td' + (item_row - 1);
        var cell6 = row.insertCell(5);

        cell1.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm form-control-custom' rows='1' placeholder='' style='font-size: 9;width: 320px;'  ></textarea>";
        cell2.innerHTML = "<select name='labour_se" + (item_row - 1) + "' class='form-control-sm ab selectize form-control-custom' id='labour_se" + (item_row - 1) + "'  style='height: 26px;width:170px;' > <option><?PHP foreach ($employeList as $row) { ?> <option value='<?PHP echo $row->empName ?>'><?PHP echo $row->empName ?></option><?PHP } ?> </option> </select>";
        cell3.innerHTML = "<input type='time' class='form-control-sm form-control-custom' name='timeIn_txt" + (item_row - 1) + "' id='timeIn_txt" + (item_row - 1) + "' style='text-align: right;width:150px;height:26px;' onblur='' onchange=''>";
        cell4.innerHTML = "<input type='time' id='timeOut_txt" + (item_row - 1) + "' name='timeOut_txt" + (item_row - 1) + "' class='form-control-sm form-control-custom' style='width:150px;height:26px;' onchange='calTotalWorkingTime(" + (item_row - 1) + ");'>";
        cell5.innerHTML = "<input type='text'  class='form-control-sm form-control-custom' name='total_WTime_txt" + (item_row - 1) + "' id='total_WTime_txt" + (item_row - 1) + "' style='width: 75px;width:150px;text-align: right;' >";
        cell6.innerHTML = "<td class='text-blue text-right'> <button type='button' onclick='deleteTableRow(" + (item_row - 1) + ")' ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";


        $('#rowcount').val(item_row);
        $(".selectize").select2();
    }

    function refreshPage() {
        window.parent.location = window.parent.location.href;
    }

    function deleteTableRow(num) {
        document.getElementById('desc_td' + num).value = '';
        document.getElementById('labour_se' + num).value = '';
        document.getElementById('timeIn_txt' + num).value = '';
        document.getElementById('timeOut_txt' + num).value = '';
        document.getElementById('total_WTime_txt' + num).value = '';
        $(".selectize").select2();
        // $("#labour_se"+num).prop('required',false);
    }

    function datatableSetDecimalAmount(num) {
//        alert('hello');
        var amount = document.getElementById('cost' + num).value;
        amount = accounting.formatNumber(amount, 2, ",");
//        alert(num);
        
        document.getElementById('cost'+ num).value = amount;



    }

    function dataTBLsetDecimal_amount(no) {
        var amount = document.getElementById('amount_txt' + no).value;
        document.getElementById("amount_txt" + no).value = '';
        amount = accounting.formatNumber(amount, 2, ",");
        document.getElementById("amount_txt" + no).value = amount;

    }


    function getDataTblOtherDetails(no) {
        // var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
//        alert(cmbSelectVal);
          
//         $.ajax({
//             url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
//             type: 'POST',
//             data: {
//                 "cmbSelectVal": cmbSelectVal,
//             },
//             success: function (data) {
// //               alert(data);
//                 var json_value = JSON.parse(data);
//                 document.getElementById('qty_txt' + no).value = "1";
//                 document.getElementById('itm_type_txt' + no).value = json_value[0]['itemType'];
//                 document.getElementById('rate_txt' + no).value = accounting.formatNumber(json_value[0]['percost'], 2, ",");
// //                console.log(json_value);

//                 calcAmount(no);
//             }
//         });

        var item_row= $('#rowcount').val();
        if(no==item_row-1){
            addNewLine();
        }
        
        addNewSite();
        
        // return;
    }

    var qty;
      function calcAmount(no) {
        var qty = $('#qty_txt' + no).val();
        qty = parseFloat(qty.replace(/[^0-9-.]/g, ''));
        var rate = $('#rate_txt' + no).val();
        rate = parseFloat(rate.replace(/[^0-9-.]/g, ''));


        var res = qty * rate;
        //                    res = parseFloat(res).toFixed(2);
        //                    $('#amount_txt' + no).val(res);
        document.getElementById('amount_txt' + no).value = accounting.formatNumber(res, 2, ",");
        //                    dataTBLsetDecimal_amount(no);
    
      }

      function setThousondSelaratorsForGridFeild(position) {
       
        var amount = document.getElementById(position).value;
        amount = parseFloat(amount.replace(/[^0-9-.]/g, ''));
        //                    alert(position);
        amount = parseFloat(amount);
        document.getElementById(position).value = '';
        amount = accounting.formatNumber(amount, 2, ",");
        //                    alert(amount);
        document.getElementById(position).value = amount;


        }

        function addNewSite() {
            if ($("#site :selected").text() == 'Add New') {
            document.getElementById('lblsiteDetails').innerHTML = '';
            $('#sitesModal').modal('show');
            }

            var tableSize = $('#table1 tbody tr').length;
            var site = $("#site :selected").text();
            var item_row= $('#rowcount').val();
                //    alert(item_row);

            for (var i = 0; i < item_row; i++) {
            var accounts = document.getElementById('account_se' + i).value;
            //                        alert(objDDl);

            var old_site    =   document.getElementById('site_se' + i).value;
            if (accounts != "" && old_site=="") {
                document.getElementById('site_se' + i).value = site;
            } else {
                continue;
            }
            $(".selectize").select2();
            }
            //                alert(tableSize);
            //----------------------------------------------------------------------------------

        }
        function applyHeaderSiteToGridSite() {
            var site = $('#site').val();
            var tableSize = $('#table1 tbody tr').length;
            var item_row= $('#rowcount').val();
            for (var i = 0; i < item_row; i++) {
                document.getElementById('site_se' + i).value = site;
            }
            
        }

        function saveSitePopup(btnType) {
            var sitename = document.getElementById("sitename").value;// this is txtSite textbox value.
            var telophone = document.getElementById("telophone").value;//
            var siteadd = document.getElementById("siteadd").value;// .
            if (sitename != '') {
                $.ajax({
                url: "<?php echo base_url("Purches_requsisition_Control/saveSitePopup"); ?>",
                type: 'POST',
                data: {
                    "sitename": sitename,
                    "telophone": telophone,
                    "siteadd": siteadd,
                },
                success: function (data) {
                    if (data == 'exist') {
                    document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Site Name Already Exist</span>';
                    document.getElementById('lblsiteDetails').style.color = "Red";
                    $(".errorMsg").fadeOut(3000);

                    } else {
                    if (data == 'TRUE') {
                        document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                        document.getElementById('lblsiteDetails').style.color = "Green";
                        $(".errorMsg").fadeOut(3000);
                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                        var mySelect = document.getElementById('site'),
                        newOption = document.createElement('option');

                        if (typeof newOption.innerText === 'undefined') {
                        newOption.textContent = sitename;
                        }
                        else {
                        newOption.innerText = sitename;
                        }
                        mySelect.appendChild(newOption);
                        document.getElementById("sitesModal_form").reset();
                        //                                        document.getElementById("sitename").value = '';
                        //                                        document.getElementById("telophone").value = '';
                        //                                        document.getElementById("siteadd").value = '';
                        document.getElementById("site").value = sitename;
                        addNewSite();
                        if (btnType === 'save&Close') {
                        $('#sitesModal').modal('hide');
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
                document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">First Enter Name.</span>';
                document.getElementById('lblsiteDetails').style.color = "Red";
                $(".errorMsg").fadeOut(3000);
            }
            }
</script>

<!--======================model Class============================-->
<form id="ClassModal_form" class="form-horizontal">
    <div class="modal fade ClassModal " tabindex="-1" data-backdrop="static" data-keyboard="false" id="ClassModal" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content center ">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Class List</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="class_name" class="col-sm-3 control-label">Class Name
                            &nbsp;<span style="color: red">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" onkeydown="return blockSpecialCharactors(event);" class="form-control" name="class_name" id="class_name" placeholder=" class name">
                            <span id="errorMsg4"></span>
                        </div>
                    </div>

                    <!--                                <div class="form-group">
                                                                    <label for="desc" class="col-sm-3 control-label">
                                                                        Description &nbsp;
                                                                    </label>
                                                                    <div class="col-sm-8">
                                                                        <textarea id="desc" name="desc" class="form-control" placeholder="description"  ></textarea>
                                
                                                                    </div>
                                                                </div>-->
                    <div class="form-group">
                        <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                        <div class="col-sm-8 ">
                            <label for="lblClassDetails" id="lblClassDetails" class="col-sm- control-label">&nbsp;</label>
                        </div>


                    </div>

                    <div class="flex-columns">
                        <div class=" modal-footer">
                            <!--<div class="navbar-header">-->
                            <div class="col-sm-11">
                                <button type="button" id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy " onclick="saveClassPopup('save&new')"><i class="fa fa-arrow-circle-up"></i> Save & New
                                </button>
                                <button type="button" id="btnSaveClass" class="btn btn-success " onclick="saveClassPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close
                                </button>
                                <!--                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>

<!--======================model ship Via============================-->
<form id="shipViaModal_form" class="form-horizontal">
    <div class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false"
            id="shipViaModal" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content center">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Create Vehicle Register <span name="lblShipViaDetails" id="lblShipViaDetails" style="padding-left:10px;"><span></h4>
                    
                </div>
                <div class="modal-body" style="padding-left:10px;">
                <div class="row ">
                    <div class=" col-sm-12">
                        <div class="form-group ">
                            <label class="col-sm-4" for="vehicle_no">Customer Name </label>
                            <div class="col-sm-8">
                                <input type="text" id="txtcusName" class="form-control" name="" readonly>
                            </div>
                        </div>
                    </div>
                    <div class=" col-sm-12">

                        <div class="form-group ">
                            <label class="col-sm-4" for="vehicle_no">Vehicle No </label>
                            <div class="col-sm-8">
                                <input type="text"   class="form-control" name="vehicle_no" id="M_vehicle_no" value="<?php if(!empty($res[0]->vehicle_no)){echo $res[0]->vehicle_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('vehicle_no'); ?>
                            </div>
                        </div>

                    </div>
                    <div class=" col-sm-12">
                    
                        <div class="form-group ">
                            <label class="col-sm-4" for="make_model">Vehicle Model/Make </label>
                            <div class="col-sm-8">
                                <input type="text"  class="form-control" name="make_model" id="M_make_model" value="<?php if(!empty($res[0]->make_model)){echo $res[0]->make_model;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('make_model'); ?>
                            </div>
                        </div>

                    </div>
                    <div class=" col-sm-12">
                    
                        <div class="form-group ">
                            <label class="col-sm-4" for="engine_no">Engine No </label>
                            <div class="col-sm-8">
                                <input type="text"  class="form-control" name="engine_no" id="M_engine_no" value="<?php if(!empty($res[0]->engine_no)){echo $res[0]->engine_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('engine_no'); ?>
                            </div>
                        </div>

                    </div>
                    <div class=" col-sm-12">
                    
                        <div class="form-group ">
                            <label class="col-sm-4" for="chasis_no">Chasis No </label>
                            <div class="col-sm-8">
                                <input type="text"  class="form-control" name="chasis_no" id="M_chasis_no" value="<?php if(!empty($res[0]->chasis_no)){echo $res[0]->chasis_no;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('chasis_no'); ?>
                            </div>
                        </div>

                    </div>
                    <div class=" col-sm-12">
                    
                        <div class="form-group ">
                            <label class="col-sm-4" for="vehicle_color">Vehicle Color </label>
                            <div class="col-sm-8">
                                <input type="text"  class="form-control" name="vehicle_color" id="M_vehicle_color" value="<?php if(!empty($res[0]->vehicle_color)){echo $res[0]->vehicle_color;}?>" required="" placeholder="" onblur="//checkSiteAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('vehicle_color'); ?>
                            </div>
                        </div>

                    </div>
                    <div class=" col-sm-12">
                    
                        <div class="form-group ">
                            <label class="col-sm-4" for="year_of_manuf">Year Of Manufacturing </label>
                            <div class="col-sm-8">
                                <input type="text"  class="form-control" 
                                                name="year_of_manuf" id="M_year_of_manuf" value="<?php if(!empty($res[0]->year_of_manuf)){echo $res[0]->year_of_manuf;}?>" required="" placeholder="" maxlength="4" onkeypress="allowNumbersOnly(event)" onblur="//checkSiteAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('year_of_manuf'); ?>
                            </div>
                        </div>

                    </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-sm-12" style="margin-left:10px;">
                        <button type="button" id="btnSaveShipVia" class="btn btn-info oredrBy"
                                onclick="saveShipViaPopup('save&new')"><i
                                class="fa fa-arrow-circle-up"></i> Save & New
                        </button>
                        <button type="button" id="btnSaveShipVia" class="btn btn-success oredrBy"
                                onclick="saveShipViaPopup('save&Close')"><i
                                class="fa fa-arrow-circle-up"></i> Save & Close
                        </button>
                    </div>
                </div>
                
            </div>

        </div>
    </div>
</form>

<div class="modal fade" id="jobOrder" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Select Job Cards </h4>
            </div>
            <div class="modal-body" id="joborderlist11">
                <table aria-describedby="my_data_table_info" role="grid" id="my_data_table" name="purches_requestion"
                        class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">

                    <thead style="background-color: white;">
                    <tr role="row">
                        <th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 169px;"
                            colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting_asc">Serial No
                        </th>
                        <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1"
                            aria-controls="my_data_table" tabindex="0" class="sorting">Name
                        </th>
                        <th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1"
                            rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Total Value
                        </th>

                        <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1"
                            aria-controls="my_data_table" tabindex="0" class="sorting">Select
                        </th>
                        <th hidden></th>
                    </tr>
                    </thead>
                    <tbody id="joborder_List">


                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <input type="hidden" name="listTblLength" id="listTblLength" value="">
                <button type="button" onclick="loadInvoiceData();" class="btn bg-maroon" id="load_jo" data-dismiss="modal">Load Job Card</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>