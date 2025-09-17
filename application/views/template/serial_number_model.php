<div class="modal fade" id="addSerialModal" role="dialog"  data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 500px;">
        <div class="modal-content">
            <div class="modal-header" style="background: slategray;color: rgba(255,255,255,0.9);">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Serial Number</h4>
            </div>
            <div class="modal-body" style="max-height: 500px;overflow: auto"  >
                <div class="col-sm-12" id="copy_serial" style="display:none;margin-bottom: 15px;">
                    <div class="col-sm-6" style="padding:0px;padding-left:3px;">
                        <label class="label-control">Prefix</label>
                        <input class="form-control"  name="prefix_serial" id="prefix_serial" placeholder="Starting Prefix"/>
                    </div>
                    <div class="col-sm-4" style="padding:0px;padding-left:3px;">
                        <label class="label-control">Start Number</label>
                        <input class="form-control"  name="start_num" id="start_num" placeholder="Starting Number"/>
                    </div>
                    <div class="col-sm-2" style="padding:0px;padding-left:3px;">
                        <label class="label-control" style="color: transparent">Set</label>
                        <button class="btn btn-success btn-flat" type="button" onclick="copySerial();"><i class="fa fa-copy"></i> Set</button>
                    </div>
                </div><div class="col-sm-12" id="search_serial" style="display:none;margin-bottom: 15px;">
                    <div class="col-sm-10" style="padding:0px;padding-left:3px;">
                        <label class="label-control">Search : </label>
                        <input class="form-control"  name="search_word" id="search_word" placeholder="Search Text"/>
                    </div>
                    <div class="col-sm-2" style="padding:0px;padding-left:3px;">
                        <label class="label-control" style="color: transparent">Set</label>
                        <button class="btn btn-success btn-flat" type="button" onclick="searchSerial();"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
                <h5 style="padding-left: 15px;">Item Name : <span id="item_serial_header"></span></h5>
                <div style="padding-left: 15px;"  id="auto_select"><input type="checkbox" name="auto_slc" id="auto_slc" onclick="autoSelect();"/> Auto select </div><br/>
                <div class="col-sm-9" id="serial_body">

                </div>
                <div class="col-sm-3">
                    <button id="apply_btn" style="margin-bottom: 10px;width: 100%;" class="btn btn-info btn-flat" onclick="applyDateAll();"><i class="fa fa-copy"></i> Apply</button>
                    <button id="copy_btn" style="margin-bottom: 10px;width: 100%;" class="btn btn-primary btn-flat" onclick="$('#copy_serial').toggle();"><i class="fa fa-clone"></i> Copy</button>
                    <button id="search_btn" style="margin-bottom: 10px;width: 100%;" disabled class="btn bg-blue btn-flat" onclick="$('#search_serial').toggle();"><i class="fa fa-search"></i> Search</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                <button type="button" id="saveBtn" class="btn btn-success btn-flat" onclick="completeSerial();"><i class="fa fa-save"></i> Add</button>
                <input type="hidden" name="serialCount" id="serialCount" />
                <input type="hidden" name="lastSelected" id="lastSelected" />
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="loadingModal" role="dialog"  data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 500px;">
        <div class="modal-content">
            <div class="modal-header" style="background: slategray;color: rgba(255,255,255,0.9);">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Please wait</h4>
            </div>
            <div class="modal-body" style="max-height: 500px;overflow: auto"  >
                <center>
                    <i class="fa fa-circle-o-notch fa-spin" style="font-size:24px"></i>
                    <h3>Loading</h3>
                </center>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="deleteModal" role="dialog"  data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 500px;">
        <div class="modal-content">
            <div class="modal-header" style="background: slategray;color: rgba(255,255,255,0.9);">
                <h4 class="modal-title">Please wait</h4>
            </div>
            <div class="modal-body" style="max-height: 500px;overflow: auto"  >
                <center>
                    <i class="fa fa-circle-o-notch fa-spin" style="font-size:24px"></i>
                    <h3 id="validate_up_error">Validating item</h3>
                </center>
            </div>
        </div>
    </div>
    </div>


<script>
    var serial_select   =   "";
    var serial_select2   =   "";
    var select_typ      =   "";
    var ajax_end        =   0;
    function addSerial(id) {
        var itemName;

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }
        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }
        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }
        if(itemName==""){
            showError("Please select an item");
            return false;
        }
        $("#item_serial_header").html(itemName);
        $("#apply_btn").removeAttr("disabled");
        $("#copy_btn").removeAttr("disabled");
        $("#search_btn").attr("disabled",true);
        $("#copy_serial").hide();
        $("#search_serial").hide();
        $("#auto_select").hide();

        $("#loadingModal").modal("show");
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Serial_add_con/find_serialized"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                $("#loadingModal").modal("hide");
                if(json_value["result"]=="1"){
                    addSerial2(id);
                }else{
                    showError("This item not serialized item, Cannot add serial Numbers");
                }

            }
        });
    }

    function addSerial2(id) {
        if(old_serial==1){
            var already_hv  =   $("#old_serial_"+id).val();
        }else if(new_serial==1){
            var already_hv  =   $("#new_serial_"+id).val();
        }else{
            var already_hv  =   $("#serial_list"+id).val();
        }


        if(already_hv==""){
            var result  =   addRowsSerialIN(id);
            $("#apply_btn").removeAttr("disabled");
            $("#copy_btn").removeAttr("disabled");
            $("#search_btn").removeAttr("disabled");
        }else{
            var result  =   viewRowsSerialIN(id);
            $("#apply_btn").attr("disabled",true);
            $("#copy_btn").attr("disabled",true);
            $("#search_btn").attr("disabled",true);
        }
        $("#lastSelected").val(id);


        if(result!=false){$("#addSerialModal").modal("show");}
    }

    function initSerial(id) {

        var itemName;

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }

        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }

        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }
        if(itemName==""){
            showError("Please select an item");
            return false;
        }
        $("#item_serial_header").html(itemName);
        if(ajax_end==1){showError("Already request on process try again");return false;}
        $("#loadingModal").modal("show");
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Serial_add_con/find_serialized"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                $("#loadingModal").modal("hide");
                if(json_value["result"]=="1"){
                    initSerial2(id);
                }else{
                    showError("This item not serialized item, Cannot add serial Numbers");
                }

            }
        });
    }


    function searchSerial() {

        var id  =   $("#lastSelected").val();
        var itemName;
        var itemSite;
        var txt =   $("#search_word").val();
        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }

        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }

        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }

        if($("#site_se"+id).length){
            itemSite  =   $("#site_se"+id).val();
        }

        if($("#from_site").length){
            itemSite  =   $("#from_site").val();
        }

        if($("#site_select").length){
            itemSite  =   $("#site_select").val();
        }

        serial_select   =   "<option></option>";
        serial_select2   =   "";
        if(ajax_end==1){showError("Already request on process try again");return false;}
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Serial_add_con/get_available_serial_search"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
                "itemSite": itemSite,
                "txt": txt,
                "typ": select_typ,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);


                for(var i =0;i<json_value.length;i++){
                    serial_select   +=  "<option value='"+json_value[i]['Serial']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['Serial']+"</option>";
                    serial_select2   +=  "<option value='"+json_value[i]['Serial']+"#"+json_value[i]['warranty']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['Serial']+ " - ("+json_value[i]['warranty']+" Months)</option>";

                }
                selectSerial2(id);
            }
        });
    }


    function initSerial2(id) {
        var itemName;
        var itemSite;

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }

        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }

        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }

        if($("#site_se"+id).length){
            itemSite  =   $("#site_se"+id).val();
        }

        if($("#from_site").length){
            itemSite  =   $("#from_site").val();
        }

        if($("#site_select").length){
            itemSite  =   $("#site_select").val();
        }
        $("#item_serial_header").html(itemName);
        serial_select   =   "<option></option>";
        serial_select2   =   "";
        if(ajax_end==1){showError("Already request on process try again");return false;}
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Serial_add_con/get_available_serial"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
                "itemSite": itemSite,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);


                for(var i =0;i<json_value.length;i++){
                    serial_select   +=  "<option value='"+json_value[i]['Serial']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['Serial']+"</option>";
                    serial_select2   +=  "<option value='"+json_value[i]['Serial']+"#"+json_value[i]['warranty']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['Serial']+ " - ("+json_value[i]['warranty']+" Months)</option>";

                }
                selectSerial2(id);
            }
        });
    }


    function initSoldSerial(id) {

        var itemName;

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }

        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }

        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }
        $("#item_serial_header").html(itemName);
        $("#loadingModal").modal("show");
        if(ajax_end==1){showError("Already request on process try again");return false;}
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Serial_add_con/find_serialized"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                $("#loadingModal").modal("hide");
                if(json_value["result"]=="1"){
                    initSoldSerial2(id);
                }else{
                    showError("This item not serialized item, Cannot add serial Numbers");
                }

            }
        });
    }


    function checkDuplicate(id) {

        var serialNum;

        if($("#serial_input"+id).length){
            serialNum  =   $("#serial_input"+id).val();
        }
$("#saveBtn").attr("disabled",true);

        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Serial_add_con/check_serial"); ?>',
            type: 'POST',
            data: {
                "serialNum": serialNum,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                if(json_value["result"]=="0"){
                    $("#saveBtn").removeAttr("disabled");
                }else{
                    showError("Serial number duplicate");
                    $("#serial_input"+id).val('');
                    $("#saveBtn").removeAttr("disabled");
                }

            }
        });
    }


    function initSoldSerial2(id) {
        var itemName;
        var itemSite;

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }

        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }


        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }

        if($("#site_se"+id).length){
            itemSite  =   $("#site_se"+id).val();
        }

        if($("#from_site").length){
            itemSite  =   $("#from_site").val();
        }

        if($("#site_select").length){
            itemSite  =   $("#site_select").val();
        }

        serial_select   =   "<option></option>";
        serial_select2   =   "";
        if(ajax_end==1){showError("Already request on process try again");return false;}
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Serial_add_con/get_available_sold_serial"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
                "itemSite": itemSite,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);


                for(var i =0;i<json_value.length;i++){
                    serial_select   +=  "<option value='"+json_value[i]['Serial']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['Serial']+"</option>";
                    serial_select2   +=  "<option value='"+json_value[i]['Serial']+"#"+json_value[i]['warranty']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['Serial']+ " - ("+json_value[i]['warranty']+" Months)</option>";
                }
                selectSerial2(id);
            }
        });
    }

    function selectSerial(id) {
        if(old_serial==1){
            var already_hv  =   $("#old_serial_"+id).val();
        }else if(new_serial==1){
            var already_hv  =   $("#new_serial_"+id).val();
        }else{
            var already_hv  =   $("#serial_list"+id).val();
        }

        select_typ  =   "1";
        initSerial(id);
    }

    function selectSerial2(id) {
        if(old_serial==1){
            var already_hv  =   $("#old_serial_"+id).val();
        }else if(new_serial==1){
            var already_hv  =   $("#new_serial_"+id).val();
        }else{
            var already_hv  =   $("#serial_list"+id).val();
        }

        if(already_hv==""){
            var result  =   addRowsSerialOUT(id);
            $("#apply_btn").removeAttr("disabled");
            $("#copy_btn").removeAttr("disabled");
            $("#search_btn").removeAttr("disabled");
        }else{
            var result  =   viewRowsSerialIN(id);
            $("#apply_btn").attr("disabled",true);
            $("#copy_btn").attr("disabled",true);
            $("#search_btn").attr("disabled",true);
        }
        $("#lastSelected").val(id);


        $("#apply_btn").attr("disabled",true);
        $("#copy_btn").attr("disabled",true);
        $("#search_btn").removeAttr("disabled");

        $("#copy_serial").hide();
        $("#search_serial").hide();
        $("#auto_select").show();

        if(result!=false){$("#addSerialModal").modal("show");}
    }


    function selectSoldSerial(id) {
        var already_hv  =   $("#serial_list"+id).val();
        select_typ  =   "2";
        initSoldSerial(id);
    }

    function selectSoldSerial2(id) {
        var already_hv  =   $("#serial_list"+id).val();

        if(already_hv==""){
            var result  =   addRowsSerialOUT(id);
            $("#apply_btn").removeAttr("disabled");
            $("#copy_btn").removeAttr("disabled");
            $("#search_btn").removeAttr("disabled");
        }else{
            var result  =   viewRowsSerialIN(id);
            $("#apply_btn").attr("disabled",true);
            $("#copy_btn").attr("disabled",true);
            $("#search_btn").attr("disabled",true);
        }
        $("#lastSelected").val(id);


        $("#apply_btn").attr("disabled",true);
        $("#copy_btn").attr("disabled",true);
        $("#search_btn").removeAttr("disabled");

        $("#copy_serial").hide();
        $("#search_serial").hide();

        if(result!=false){$("#addSerialModal").modal("show");}
    }

    function addRowsSerialIN(id) {

        var numQty      =   0;
        var itemName    =   "";
        var siteName    =   "";

        if($("#qty_txt"+id).length){
            numQty  =   $("#qty_txt"+id).val();
        }

        if($("#qty_diff_view_"+id).length){
            numQty  =   $("#qty_diff_view_"+id).val();
            if(numQty<0){numQty=numQty*-1;}
        }

        if($("#qty_trns"+id).length){
            numQty  =   $("#qty_trns"+id).val();
        }

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }

        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }


        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }

        if($("#site_se"+id).length){
            siteName  =   $("#site_se"+id).val();
        }
        if($("#from_site").length){
            siteName  =   $("#from_site").val();
        }
        if($("#site_select").length){
            siteName  =   $("#site_select").val();
        }


        if(itemName==""){
            showError("Please select item name to add serial number");
            return false;
        }
        if(siteName==""){
            showError("Please select site name to add serial number");
            return false;
        }

        var serial_body_html =   "";

        for(var n=1;n<=numQty;n++){
            serial_body_html    +=  "<input onchange='validateSerial("+ n +");checkDuplicate("+ n +");' style='margin-bottom: 10px;width:60%;float:left' placeholder='Serial Number "+ n +"' type='text' class='form-control' name='serial_input"+n+"' id='serial_input"+n+"' />";
            serial_body_html    +=  "<select style='margin-bottom: 10px;width:35%;float:right'  class='form-control' name='expiry_"+ n +"' id='expiry_"+ n +"'><option></option><option value='3'>3 Months</option><option value='6'>6 Months</option><option value='12'>12 Months</option> </select>";
        }
        $("#serialCount").val(numQty);
        $("#serial_body").html(serial_body_html);
    }

    function addRowsSerialOUT(id) {

        var numQty      =   0;
        var itemName    =   "";
        var siteName    =   "";

        if($("#qty_txt"+id).length){
            numQty  =   $("#qty_txt"+id).val();
        }
        if($("#qty_trns"+id).length){
            numQty  =   $("#qty_trns"+id).val();
        }

        if($("#qty_diff_view_"+id).length){
            numQty  =   $("#qty_diff_view_"+id).val();
            if(numQty<0){numQty=numQty*-1;}
        }

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }

        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }


        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }

        if(itemName==""){
            showError("Please select item name to add serial number");
            return false;
        }

        if($("#site_se"+id).length){
            siteName  =   $("#site_se"+id).val();
        }

        if($("#from_site").length){
            siteName  =   $("#from_site").val();
        }

        if($("#site_select").length){
            siteName  =   $("#site_select").val();
        }

        if(siteName==""){
            showError("Please select site name to add serial number");
            return false;
        }


        var serial_body_html =   "<select multiple name='serial_select_new' id='serial_select_new' style='width: 100%;height: 400px'>";


        /*for(var n=1;n<=numQty;n++){
           // serial_body_html    +=  "<div class='col-sm-12'><select onchange='validateSerial("+ n +");get_serial_exp("+ n +");' style='margin-bottom: 10px;width:60%;float:left' class='form-control selectize' name='serial_input"+n+"' id='serial_input"+n+"' >"+serial_select+"</select>";
         //   serial_body_html    +=  "<option value='"+serial_select+"'>"+serial_select+"</option>";
           // serial_body_html    +=  "<select style='margin-bottom: 10px;width:35%;float:right'  class='form-control' name='expiry_"+ n +"' id='expiry_"+ n +"'><option></option><option value='3'>3 Months</option><option value='6'>6 Months</option><option value='12'>12 Months</option> </select></div>";
        }*/
        serial_body_html        += serial_select2 + "</select>";
        $("#serialCount").val(numQty);
        $("#serial_body").html(serial_body_html);
        $(".selectize").select2();
    }

    function get_serial_exp(id) {

        var warnty  =   $("#serial_input"+id).find(':selected').data('exp');

        $("#expiry_"+id).val(warnty);
        //$('#expiry_'+id+' option').removeAttr('selected');
        $('#expiry_'+id +' option').removeAttr('disabled');
        $('#expiry_'+ id + ' option[value=\''+warnty+'\']').attr('selected','selected');
        $('#expiry_'+ id + ' option').not(':selected').attr("disabled",true);

    }

    function viewRowsSerialIN(id) {
        var numQty      =   0;
        var serial_body_html =   "";
        var serial_list  =   $("#serial_list"+id).val();
        var list1        =  serial_list.split("`");

        for(var n=0;n<(list1.length);n++){
            var list2        =  list1[n].split("#");

            if(list2[1]!=""){
                var month_exp   =   list2[1]+" Months";
            }else{
                var month_exp   =   "";
            }

            var nn=n+1;

            if(list2[0]!=""){
                serial_body_html    +=  "<input readonly onchange='validateSerial("+ nn +");' value='"+list2[0]+"' style='margin-bottom: 10px;width:60%;float:left' placeholder='Serial Number "+ nn +"' type='text' class='form-control' name='serial_input"+nn+"' id='serial_input"+nn+"' />";
                serial_body_html    +=  "<select style='margin-bottom: 10px;width:35%;float:right'  class='form-control' name='expiry_"+ nn +"' id='expiry_"+ nn +"'><option value='"+list2[1]+"'>"+month_exp+"</option></select>";
            }
        }
        $("#serialCount").val((list1.length));
        $("#serial_body").html(serial_body_html);
    }

    function validateSerial(id) {
        var qty_rows    =   $("#serialCount").val();
        if( $("#serial_input"+id).length){

            var old_serial  =   $("#serial_input"+id).val().toString().toLowerCase();

            for(var k=1;k<=qty_rows;k++){
                if( $("#serial_input"+k).length) {
                    var curr_serial = $("#serial_input" + k).val().toString().toLowerCase();

                    if (k != id && old_serial == curr_serial && old_serial!="" && curr_serial!="") {
                        $("#serial_input" + id).val('');
                        showError("Serial number duplicated");
                        return false;
                    }
                }

            }
        }
    }
    function applyDateAll() {
        var qty_rows    =   $("#serialCount").val();
        var old_expiry  =   $("#expiry_1").val();

        for(var k=1;k<=qty_rows;k++){
            $("#expiry_"+k).val(old_expiry);
        }
    }
    var old_serial  =   0;
    var new_serial  =   0;

    function completeSerial() {
        var qty_rows    =   $("#serialCount").val();
        var all_serial  =   "";

        if($("#serial_select_new").length){
            var new_array   =   $('#serial_select_new').val();

            if(new_array.length!=qty_rows){
                alert("Please select "+qty_rows+ " Serial numbers");
                return false;
            }else{
                for(var z=0;z<new_array.length;z++){
                    all_serial+=    new_array[z]+"`";
                }
            }
        }else{
            for(var k=1;k<=qty_rows;k++){
                var res1    =   validateSerial(k);
                var res1    =   true;
                if(res1==false){return false;}

                if( $("#serial_input"+k).length){
                    var serialVal   =   $("#serial_input"+k).val();
                    var expVal      =   $("#expiry_"+k).val();
                    serialVal       =   serialVal.replace("#","");
                    serialVal       =   serialVal.replace("`","");

                    expVal          =   expVal.replace("#","");
                    expVal          =   expVal.replace("`","");

                    if(serialVal==""){showError("Please fill all the serial numbers");return false;}
                    if(expVal==""){showError("Please fill all the warranty fields");return false;}

                    all_serial      +=  serialVal+"#"+expVal+"`";
                }
            }
        }


        var lastSelected    =   $("#lastSelected").val();

        if($("#site_se"+lastSelected).length) {
            $('#site_se' + lastSelected + ' option').not(':selected').attr("disabled", true);
        }

        if($("#from_site").length) {
            $('#from_site' + ' option').not(':selected').attr("disabled", true);
        }

        if($("#site_select").length) {
            $('#site_select' + ' option').not(':selected').attr("disabled", true);
        }

        if($("#itemCode_se"+lastSelected).length) {
            $('#itemCode_se' + lastSelected + ' option').not(':selected').attr("disabled", true);
        }

        if($("#item_code_"+lastSelected).length) {
            $('#item_code_' + lastSelected + ' option').not(':selected').attr("disabled", true);
        }


        if($("#item_trns"+lastSelected).length){
            $('#item_trns' + lastSelected + ' option').not(':selected').attr("disabled", true);
        }

        if($("#qty_txt"+lastSelected).length) {
            $('#qty_txt' + lastSelected).attr("readonly", true);
        }
        if($("#qty_diff_view_"+lastSelected).length) {
            $('#qty_diff_view_' + lastSelected).attr("readonly", true);
        }
        if($("#qty_trns"+lastSelected).length) {
            $('#qty_trns' + lastSelected).attr("readonly", true);
        }

        if(old_serial==1){
            $("#old_serial_"+lastSelected).val(all_serial);
            old_serial=0;
        }else if (new_serial==1){
            $("#new_serial_"+lastSelected).val(all_serial);

            new_serial=0;
        }else{
            $("#serial_list"+lastSelected).val(all_serial);

        }


        $("#addSerialModal").modal("hide");
    }
    function showError(error) {
        alert(error);
    }

    function copySerial() {
        var qty_rows    =   $("#serialCount").val();
        var start_prx   =   $("#prefix_serial").val();
        var start_num   =   $("#start_num").val();
        start_num       =   parseFloat(start_num.replace(/[^0-9-.]/g, ''));
        var all_serial  =   "";

        for(var k=1;k<=qty_rows;k++){
            var res1    =   validateSerial(k);
            var res1    =   true;
            if(res1==false){return false;}

            if( $("#serial_input"+k).length){
                $("#serial_input"+k).val(start_prx+(start_num.toString()));
                start_num++;
                checkDuplicate(k);
            }
        }
    }
    
    function autoSelect() {
        var qty_rows    =   $("#serialCount").val();

        if(document.getElementById("auto_slc").checked){


        if($("#serial_select_new").length) {
            var new_array = $('#serial_select_new').val();

            $("#serial_select_new option:selected").removeAttr("selected");

            var sizeRow =   $('#serial_select_new option').size();

            for(var i =1;i<=qty_rows;i++){
                $('#serial_select_new :nth-child('+i+')').prop('selected', true);

            }

        }
        }else{
            $("#serial_select_new option:selected").removeAttr("selected");
        }

    }

    function validate_up(typ,up,num) {
        $("#deleteModal").modal('show');

        $.ajax({
            url: '<?php echo base_url("Serial_add_con/validate_delete"); ?>',
            type: 'POST',
            data: {
                "typ": typ,
                "up": up,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                $("#deleteModal").modal('hide');
                if(json_value['result']){

                    if(json_value['result']=="1"){
                        deleteTableNew(num);
                        return true;
                    }else{
                        showError("One of serial number already issued, Cannot delete the transaction");
                        return false;
                    }
                    showError("Connection error, Try again");

                    return false;

                }
            }
        });

    }
</script>