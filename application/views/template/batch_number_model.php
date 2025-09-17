<style>

    .pl-5{
        padding-left:5px !important;
    }

</style>

<div class="modal fade" id="addBatchModal" role="dialog"  data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" id="addBatchModal_ModalBox" style="width: 800px;">
        <div class="modal-content">
            <div class="modal-header" style="background: slategray;color: rgba(255,255,255,0.9);">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Batch Number</h4>
            </div>
            <div class="modal-body" style="max-height: 500px;overflow: auto"  >

                <h5 style="padding-left: 15px;">Item Name : <span id="item_batch_header"></span></h5>

                <div class="col-sm-12" id="batch_body">

                </div>
            </div>
            <div class="modal-footer">
                <span style="color:red;font-size:12px;text-align:left;" id="batchError"></span>
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                <button  id="saveBtn" class="btn btn-success btn-flat" onclick="batchnovalidate();customerMarginCalcBatch();//completebatch();"><i class="fa fa-save"></i> Add</button>
                <input type="hidden" name="batchCount" id="batchCount" />
                <input type="hidden" name="lastSelected_batch" id="lastSelected_batch" />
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

<div class="modal fade" id="deleteModalBatch" role="dialog"  data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 500px;">
        <div class="modal-content">
            <div class="modal-header" style="background: slategray;color: rgba(255,255,255,0.9);">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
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

<div class="modal fade" id="WarningModalBatch" role="dialog"  data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 500px;">
        <div class="modal-content">
            <div class="modal-header" style="background: slategray;color: rgba(255,255,255,0.9);">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" style="max-height: 500px;overflow: auto"  >
                <h4 id="WarningModalBatch_Message" class="text-center">xxx</h4>
            </div>
        </div>
    </div>
</div>


<script>

    var batch_select   =   "";
    var batch_select2   =   "";
    var select_typ      =   "";
    var ajax_end        =   0;
    var form_name = $("#form_name").val();
    var production_order_output = 'F';
    var stock_adjustment_qty_increase = 'F';
    var batch_enabled = 0;

    function addBatch(id) {

        var itemName;

        if($("#itemCode_se"+id).length){
            itemName  =   $("#itemCode_se"+id).val();
        }
        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }
        if($("#item_output"+id).length){
            itemName  =   $("#item_output"+id).val();
        }
        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }
        if(itemName==""){
            showError("Please select an item");
            return false;
        }

        production_order_output = 'T';

        // batch_enabled = $('#batch_enabled_'+id).val();
        if(form_name == "production_order"){
            if(production_order_output=="T"){
                batch_enabled = $('#batch_enabled_output'+id).val();
                // console.log("1 : "+form_name+" / "+batch_enabled);
            }else{
                batch_enabled = $('#batch_enabled_input'+id).val();
                // console.log("2 : "+form_name+" / "+batch_enabled);
            }
        }else{
            batch_enabled = $('#batch_enabled_'+id).val();
            // console.log("3 : "+form_name+" / "+batch_enabled);
        }

        if(batch_enabled==0){
            $("#WarningModalBatch_Message").html(itemName+" is not Batch number enabled item.");
            $("#WarningModalBatch").modal('show');
            return false;
        }

        $("#item_batch_header").html(itemName);
        $("#apply_btn_batch").removeAttr("disabled");
        $("#copy_btn_batch").removeAttr("disabled");
        $("#search_btn_batch").attr("disabled",true);
        $("#copy_batch").hide();
        $("#search_batch").hide();
        $("#auto_select").hide();


        addbatch2(id);
        return;
        $("#loadingModal").modal("show");
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Batch_add_con/find_batchized"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                $("#loadingModal").modal("hide");
                if(json_value["result"]=="1"){
                    addbatch2(id);
                }else{
                    showError("This item not batchized item, Cannot add batch Numbers");
                }

            }
        });
    }

    function addbatch2(id) {


        if(old_batch==1){

            var already_hv  =   $("#old_batch_"+id).val();

        }else if(new_batch==1){

            var already_hv  =   $("#new_batch_"+id).val();

        }else{

            if(form_name=="production_order"){

                var already_hv  =   $("#batch_list_output"+id).val();

                production_order_output = 'T';

            }else{

                var already_hv  =   $("#batch_list"+id).val();

                // production_order_output = 'F';
            }


        }


        if(already_hv==""){
            var result  =   addRowsbatchIN(id);
            $("#apply_btn_batch").removeAttr("disabled");
            $("#copy_btn_batch").removeAttr("disabled");
            $("#search_btn_batch").removeAttr("disabled");
        }else{
            var result  =   viewRowsbatchIN(id);
            $("#apply_btn_batch").attr("disabled",true);
            $("#copy_btn_batch").attr("disabled",true);
            $("#search_btn_batch").attr("disabled",true);
        }
        $("#lastSelected_batch").val(id);


        if(result!=false){$("#addBatchModal").modal("show");}
    }

    function initbatch(id) {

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
        if($("#item_input"+id).length){
            itemName  =   $("#item_input"+id).val();
        }

        if(itemName==""){
            showError("Please select an item");
            return false;
        }

        // batch_enabled = $('#batch_enabled_'+id).val();
        if(form_name == "production_order"){
            if(production_order_output=="T"){
                batch_enabled = $('#batch_enabled_output'+id).val();
            }else{
                batch_enabled = $('#batch_enabled_input'+id).val();
            }
        }else{
            batch_enabled = $('#batch_enabled_'+id).val();
        }


        if(batch_enabled==0){
            $("#WarningModalBatch_Message").html(itemName+" is not Batch number enabled item.");
            $("#WarningModalBatch").modal('show');
            return false;
        }

        $("#item_batch_header").html(itemName);
        if(ajax_end==1){showError("Already request on process try again");return false;}
        initbatch2(id);

        return;
        $("#loadingModal").modal("show");
        ajax_end=1;

        $.ajax({
            url: '<?php echo base_url("Batch_add_con/find_batchized"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                $("#loadingModal").modal("hide");
                if(json_value["result"]=="1"){
                    initbatch2(id);
                }else{
                    showError("This item not batchized item, Cannot add batch Numbers");
                }

            }
        });
    }


    function searchbatch() {

        var id  =   $("#lastSelected_batch").val();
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

        $("#addBatchModal_ModalBox").css("width", "500px");
        batch_select   =   "<option></option>";
        batch_select2   =   "";
        if(ajax_end==1){showError("Already request on process try again");return false;}
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Batch_add_con/get_available_batch_search"); ?>',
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
                    batch_select   +=  "<option value='"+json_value[i]['batch']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['batch']+"</option>";
                    // batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"'>"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+")" +  "- ("+accounting.formatNumber(json_value[i]['costPrice'],2)+")"+ " - ("+accounting.formatNumber(json_value[i]['salesPrice'],2)+")</option>";
                    batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"'>"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+")" +  "</option>";
                }
                selectBatch2(id);
            }
        });
    }


    function initbatch2(id) {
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
        if($("#item_input"+id).length){
            itemName  =   $("#item_input"+id).val();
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
        if($("#site1").length){
            itemSite  =   $("#site1").val();
        }

        $("#item_batch_header").html(itemName);

        $("#addBatchModal_ModalBox").css("width", "500px");
        batch_select   =   "<option></option>";
        batch_select2   =   "";
        if(ajax_end==1){showError("Already request on process try again");return false;}
        ajax_end=1;

        $router = "<?php echo $this->router->class;?>"; // ================= MHP 2022/05/24 MISP000074 ================ //

        var tableSize = $('#my_data_table_3inv tbody tr').length;

        if(stock_adjustment_qty_increase == 'T'){
            $.ajax({
                url: '<?php echo base_url("Batch_add_con/get_all_batch"); ?>',
                type: 'POST',
                data: {
                    "itemName": itemName,
                    "itemSite": itemSite,
                    "router" : $router // ================= MHP 2022/05/24 MISP000074 ================ //
                },
                success: function (data) {
                    ajax_end=0;
                    var json_value = JSON.parse(data);
                    for(var i =0;i<json_value.length;i++){
                        batch_select   +=  "<option value='"+json_value[i]['batch']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['batch']+"</option>";
                        // batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"'>"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+")" +  "- ("+accounting.formatNumber(json_value[i]['costPrice'],2)+")"+ " - ("+accounting.formatNumber(json_value[i]['salesPrice'],2)+")</option>";
                        batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"'>"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+")" +  "</option>";
                    }
                    selectBatch2(id);
                }
            });
        }else{

            $.ajax({
                url: '<?php echo base_url("Batch_add_con/get_available_batch"); ?>',
                type: 'POST',
                data: {
                    "itemName": itemName,
                    "itemSite": itemSite,
                    "router" : $router // ================= MHP 2022/05/24 MISP000074 ================ //
                },
                success: function (data) {
                    ajax_end=0;
                    var json_value = JSON.parse(data);

                    var logType='<?php echo $this->usertypemain;?>';
                    var x=0;
                    for(var i =0;i<json_value.length;i++){
                        batch_select   +=  "<option value='"+json_value[i]['batch']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['batch']+"</option>";
                        var addedbatch='false';
                        for(var z=0;z<tableSize; z++){
                            if(z != id){
                                var addbatch = $("#batch_list"+z).val();
                                var onebatch = addbatch.split("#")[0];
                                // console.log(onebatch+' '+json_value[i]['batchNumber']);
                                if(onebatch==json_value[i]['batchNumber']){
                                    addedbatch='true';
                                    break;
                                }else{
                                    addedbatch='false';
                                }
                            }
                        }
                        if(addedbatch=='false'){
                            var selects='';
                            if(x==0){selects='selected';}else if(logType!='admin'){selects='disabled';}
                            // batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"'>"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+")" +  "- ("+accounting.formatNumber(json_value[i]['costPrice'],2)+")"+ " - ("+accounting.formatNumber(json_value[i]['salesPrice'],2)+")</option>";
                            batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"' "+selects+">"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+") - ("+json_value[i]['salesPrice']+")" +  "</option>";
                        x++;
                        }
                    }
                    selectBatch2(id);
                }
            });
        }


    }


    function initSoldbatch(id) {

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

        batch_enabled = $('#batch_enabled_'+id).val();
        if(batch_enabled==0){
            $("#WarningModalBatch_Message").html(itemName+" is not Batch number enabled item.");
            $("#WarningModalBatch").modal('show');
            return false;
        }else{

            // alert("hit");
            initSoldbatch2(id);
            return false;

        }


        // $("#item_batch_header").html(itemName);
        // $("#loadingModal").modal("show");
        // if(ajax_end==1){showError("Already request on process try again");return false;}
        // ajax_end=1;
        // $.ajax({
        //     url: '<?php echo base_url("Batch_add_con/find_batchized"); ?>',
        //     type: 'POST',
        //     data: {
        //         "itemName": itemName,
        //     },
        //     success: function (data) {
        //         ajax_end=0;
        //         var json_value = JSON.parse(data);
        //         $("#loadingModal").modal("hide");
        //         if(json_value["result"]=="1"){
        //             initSoldbatch2(id);
        //         }else{
        //             showError("This item not batchized item, Cannot add batch Numbers");
        //         }

        //     }
        // });
    }


    function checkDuplicate(id) {

        var batchNum;
        var ItemName;

        if($("#batch_input"+id).length){
            batchNum  =   $("#batch_input"+id).val();
            // ItemName  =   $("#itemCode_se"+id).val();
            ItemName  =   $("#item_batch_header"+id).html();
        }
        $("#saveBtn").attr("disabled",true);

        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Batch_add_con/check_batch"); ?>',
            type: 'POST',
            data: {
                "ItemName": ItemName,
                "batchNum": batchNum,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                if(json_value=="0"){
                    $("#saveBtn").removeAttr("disabled");
                }else{
                    showError("batch number duplicate");
                    $("#batch_input"+id).val('');
                    $("#saveBtn").removeAttr("disabled");           }

            }
        });
    }


    function initSoldbatch2(id) {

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

        $("#addBatchModal_ModalBox").css("width", "500px");
        $("#item_batch_header").html(itemName);
        batch_select   =   "<option></option>";
        batch_select2   =   "";
        if(ajax_end==1){showError("Already request on process try again");return false;}
        ajax_end=1;
        $.ajax({
            url: '<?php echo base_url("Batch_add_con/get_available_sold_batch"); ?>',
            type: 'POST',
            data: {
                "itemName": itemName,
                "itemSite": itemSite,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);


                for(var i =0;i<json_value.length;i++){
                    batch_select   +=  "<option value='"+json_value[i]['batch']+"' data-exp='"+json_value[i]['warranty']+"'>"+json_value[i]['batch']+"</option>";
                    // batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"'>"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+")" +  "- ("+accounting.formatNumber(json_value[i]['costPrice'],2)+")"+ " - ("+accounting.formatNumber(json_value[i]['salesPrice'],2)+")</option>";
                    batch_select2   +=  "<option value='"+json_value[i]['batchNumber']+"#"+json_value[i]['expiry']+"#"+json_value[i]['costPrice']+"#"+json_value[i]['salesPrice']+"#"+json_value[i]['batchSize']+"#"+json_value[i]['batchMfgDate']+"' data-cost='"+json_value[i]['costPrice']+"'   data-qty='"+json_value[i]['available_qty']+"'  data-sales='"+json_value[i]['salesPrice']+"' data-exp='"+json_value[i]['expiry']+"'>"+json_value[i]['batchNumber']+ " - ("+json_value[i]['expiry']+")" + "("+json_value[i]['costPrice']+")"+  "</option>";
                }
                selectBatch2(id);
            }
        });
    }

    function selectBatch(id) {


        if(old_batch==1){

            var already_hv  =   $("#old_batch_"+id).val();

        }else if(new_batch==1){

            var already_hv  =   $("#new_batch_"+id).val();

        }else{

            if(form_name == "production_order"){

                var already_hv  =   $("#batch_list_input"+id).val();

                production_order_output = 'F';

            }else{

                var already_hv  =   $("#batch_list"+id).val();
               // production_order_output = 'F';

            }


        }


        select_typ  =   "1";
        initbatch(id);
    }



    function selectBatch_2(id) {

        stock_adjustment_qty_increase = 'T';

        if(old_batch==1){
            var already_hv  =   $("#old_batch_"+id).val();
        }else if(new_batch==1){
            var already_hv  =   $("#new_batch_"+id).val();
        }else{
            if(form_name == "production_order"){
                var already_hv  =   $("#batch_list_input"+id).val();
            }else{
                var already_hv  =   $("#batch_list"+id).val();
            }

        }

        select_typ  =   "1";
        initbatch(id);
    }

    function selectBatch2(id) {
        if(old_batch==1){
            var already_hv  =   $("#old_batch_"+id).val();
        }else if(new_batch==1){
            var already_hv  =   $("#new_batch_"+id).val();
        }else{
            if(form_name=="production_order"){
                var already_hv  =   $("#batch_list_input"+id).val();
            }else{
                var already_hv  =   $("#batch_list"+id).val();
            }

        }

        if(already_hv==""){
            var result  =   addRowsbatchOUT(id);
            $("#apply_btn_batch").removeAttr("disabled");
            $("#copy_btn_batch").removeAttr("disabled");
            $("#search_btn_batch").removeAttr("disabled");
        }else{
            var result  =   viewRowsbatchIN(id);
            $("#apply_btn_batch").attr("disabled",true);
            $("#copy_btn_batch").attr("disabled",true);
            $("#search_btn_batch").attr("disabled",true);
        }
        $("#lastSelected_batch").val(id);


        $("#apply_btn_batch").attr("disabled",true);
        $("#copy_btn_batch").attr("disabled",true);
        $("#search_btn_batch").removeAttr("disabled");

        $("#copy_batch").hide();
        $("#search_batch").hide();
        $("#auto_select").show();

        if(result!=false){$("#addBatchModal").modal("show");}
    }


    function selectSoldbatch(id) {
        var already_hv  =   $("#batch_list"+id).val();
        select_typ  =   "2";
        initSoldbatch(id);
    }

    function selectSoldbatch2(id) {
        var already_hv  =   $("#batch_list"+id).val();

        if(already_hv==""){
            var result  =   addRowsbatchOUT(id);
            $("#apply_btn_batch").removeAttr("disabled");
            $("#copy_btn_batch").removeAttr("disabled");
            $("#search_btn_batch").removeAttr("disabled");
        }else{
            var result  =   viewRowsbatchIN(id);
            $("#apply_btn_batch").attr("disabled",true);
            $("#copy_btn_batch").attr("disabled",true);
            $("#search_btn_batch").attr("disabled",true);
        }
        $("#lastSelected_batch").val(id);


        $("#apply_btn_batch").attr("disabled",true);
        $("#copy_btn_batch").attr("disabled",true);
        $("#search_btn_batch").removeAttr("disabled");

        $("#copy_batch").hide();
        $("#search_batch").hide();

        if(result!=false){$("#addBatchModal").modal("show");}
    }

    function addRowsbatchIN(id) {

        var numQty      =   0;
        var itemName    =   "";
        var siteName    =   "";
        var venName    =   "";
        var newbatchNo    =   "";
        var rowCost     =   0;
        var addno = '';
        var date = '1900-01-01';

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
        if($("#qty_output"+id).length){
            numQty  =   $("#qty_output"+id).val();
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
        if($("#item_output"+id).length){
            itemName  =   $("#item_output"+id).val();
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
        if($("#site_itm_se"+id).length){
            siteName  =   $("#site_itm_se"+id).val();
        }
        if($("#site2").length){
            siteName  =   $("#site2").val();
        }

        if($("#rate_txt"+id).length){
            rowCost  =   $("#rate_txt"+id).val();
        }

        if($("#cost_output"+id).length){
            rowCost  =   $("#cost_output"+id).val();
        }

        if(itemName==""){
            showError("Please select item name to add batch number 1");
            return false;
        }
        if(siteName==""){
            showError("Please select site name to add batch number 1");
            return false;
        }

        //------------- auto generate batch no start---------------------
         

        if($("#date").length){
            date  =   $("#date").val();
        }

        if($("#transfer_date").length){
            date  =   $("#transfer_date").val();
        }

        if($("#venName").length){
            venName  =   $("#venName").val();
        }
        // alert(venName+'-'+date);

        if (id == 0) {
            addno = parseInt(1);
        }else{
            addno = parseInt(id)+parseInt(1);
        }


        if(venName==""){
            // showError("Please select Vendor name to add batch number 1");
            // return false;
            $.ajax({
                url: '<?php echo base_url("Batch_add_con/get_max_batch_no_by_item"); ?>',
                type: 'POST',
                async:false,
                data: {
                    "itemName": itemName,
                    "date": date,
                },
                success: function (data) {
                    var no = JSON.parse(data);

                    console.log(no);
                    // if (no == '') {
                    //     no = addno;
                    // }

                    var matches = itemName.match(/\b(\w)/g); 
                    var newven = matches.join('');

                    console.log(addno);

                    var new_num = parseInt(no)+parseInt(addno);

                    newbatchNo = date+'/'+newven+'/'+new_num;

                    // return newbatchNo;

                    console.log(newbatchNo);
                    
                }
            });
        }else{
            $.ajax({
                url: '<?php echo base_url("Batch_add_con/get_max_batch_no"); ?>',
                type: 'POST',
                async:false,
                data: {
                    "venName": venName,
                    "date": date,
                },
                success: function (data) {
                    var no = JSON.parse(data);

                    console.log(no);
                    // if (no == '') {
                    //     no = addno;
                    // }

                    var matches = venName.match(/\b(\w)/g); 
                    var newven = matches.join('');

                    console.log(addno);

                    var new_num = parseInt(no)+parseInt(addno);

                    newbatchNo = date+'/'+newven+'/'+new_num;

                    // return newbatchNo;

                    console.log(newbatchNo);
                    
                }
            });
        }

        

        
       //------------- auto generate batch no end---------------------

        

       


        $("#addBatchModal_ModalBox").css("width", "1000px");
        var batch_body_html =   "";
        batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'><b>Code</b></div>";
        batch_body_html    +=  "<div class='col-sm-3' style='padding: 2px;'><b>Batch Number</b></div>";
        batch_body_html    +=  "<div class='col-sm-1' style='padding: 2px;'><b>Expiry Date</b></div>";
        batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'><b>Manufacture Date</b></div>";
        batch_body_html    +=  "<div class='col-sm-2 hide' style='padding: 2px;'><b>Cost Price</b></div>";
        batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'><b>Sales Price</b></div>";
        batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'><b>Remark</b></div>";
        numQty  =   1;
        for(var n=1;n<=numQty;n++){
            batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'> <input onchange='' style='margin-bottom: 10px;float:left' placeholder='Code' type='text' class='form-control  col-sm-4 pl-5' name='batch_size"+n+"' id='batch_size"+n+"' /></div>";
            batch_body_html    +=  "<div class='col-sm-3' style='padding: 2px;'> <input onchange='validatebatch("+ n +");checkDuplicate("+ n +");' style='margin-bottom: 10px;float:left' placeholder='batch Number "+ n +"' type='text' class='form-control  col-sm-4 pl-5' value='"+newbatchNo+"' name='batch_input"+n+"' id='batch_input"+n+"' /></div>";
            batch_body_html    +=  "<div class='col-sm-1' style='padding: 2px;'> <input style='margin-bottom: 10px;'  class='form-control date-picker-batch col-sm-3 pl-5' data-date-format='yyyy-mm-dd' value='<?php //echo date("Y-m-d");?>' name='expiry_batch"+ n +"' id='expiry_batch"+ n +"'/></div>";
            batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'> <input style='margin-bottom: 10px;'  class='form-control date-picker-batch col-sm-3 pl-5' data-date-format='yyyy-mm-dd' value='<?php echo date("Y-m-d");?>' name='mfg_batch"+ n +"' id='mfg_batch"+ n +"'/></div>";
            batch_body_html    +=  "<div class='col-sm-2 hide' style='padding: 2px;'> <input style='margin-bottom: 10px;text-align: right' onchange='setDecimalPoints(this,2);' class='form-control pl-5 col-sm-2' value='"+rowCost+"' name='batch_cost_"+ n +"' id='batch_cost_"+ n +"'/></div>";
            batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'> <input style='margin-bottom: 10px;text-align: right' onchange='setDecimalPoints(this,2);' class='form-control pl-5 col-sm-2' readonly value='"+rowCost+"' name='batch_sales_"+ n +"' id='batch_sales_"+ n +"'/></div>";
            batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'> <input style='margin-bottom: 10px;text-align: left' class='form-control pl-5 col-sm-3' value='' name='batch_remark_"+ n +"' id='batch_remark_"+ n +"'/></div>";
        }
        $("#item_batch_header").html(itemName);
        $("#batchCount").val(numQty);
        $("#batch_body").html(batch_body_html);
        $(".date-picker-batch").datepicker();
    }

    function setDecimalPoints(obj,num) {
        var am  =   obj.value;

        am  =   parseFloat(am.replace(/[^0-9-.]/g, ''));
        if(isNaN(am)){am=0;}

        obj.value=accounting.formatNumber(am,num);
    }
    function addRowsbatchOUT(id) {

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
        if($("#item_input"+id).length){
            itemName  =   $("#item_input"+id).val();
        }
        if($("#item_code_"+id).length){
            itemName  =   $("#item_code_"+id).val();
        }
        if($("#item_trns"+id).length){
            itemName  =   $("#item_trns"+id).val();
        }

        if(itemName==""){
            showError("Please select item name to add batch number 2.");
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
        if($("#site1").length){
            siteName  =   $("#site1").val();
        }

        if(siteName==""){
            showError("Please select site name to add batch number 2");
            return false;
        }


        var batch_body_html =   "<select class='form-control selectize' name='batch_select_new' id='batch_select_new' style='width: 100%;/*height: 400px*/'>";


        /*for(var n=1;n<=numQty;n++){
           // batch_body_html    +=  "<div class='col-sm-12'><select onchange='validatebatch("+ n +");get_batch_exp("+ n +");' style='margin-bottom: 10px;width:60%;float:left' class='form-control selectize' name='batch_input"+n+"' id='batch_input"+n+"' >"+batch_select+"</select>";
         //   batch_body_html    +=  "<option value='"+batch_select+"'>"+batch_select+"</option>";
           // batch_body_html    +=  "<select style='margin-bottom: 10px;width:35%;float:right'  class='form-control' name='expiry_batch"+ n +"' id='expiry_batch"+ n +"'><option></option><option value='3'>3 Months</option><option value='6'>6 Months</option><option value='12'>12 Months</option> </select></div>";
        }*/
        batch_body_html        += batch_select2 + "</select>";
        $("#batchCount").val(numQty);
        $("#batch_body").html(batch_body_html);
        // $("select").select2();
        refreshAllSelect();
    }

    function get_batch_exp(id) {

        var warnty  =   $("#batch_input"+id).find(':selected').data('exp');

        $("#expiry_batch"+id).val(warnty);
        //$('#expiry_batch'+id+' option').removeAttr('selected');
        $('#expiry_batch'+id +' option').removeAttr('disabled');
        $('#expiry_batch'+ id + ' option[value=\''+warnty+'\']').attr('selected','selected');
        $('#expiry_batch'+ id + ' option').not(':selected').attr("disabled",true);

    }

    function viewRowsbatchIN(id) {
        var numQty      =   0;
        var batch_body_html =   "";
        // var batch_list  =   $("#batch_list"+id).val();

        var batch_list  =  '';

        if(form_name=="production_order"){

            if(production_order_output=="T"){

                batch_list  =   $("#batch_list_output"+id).val();

            }else{

                batch_list  =   $("#batch_list_input"+id).val();

            }

        }else{

            batch_list  =   $("#batch_list"+id).val();

        }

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
        if($("#item_output"+id).length){
            itemName  =   $("#item_output"+id).val();
        }
        if($("#item_input"+id).length){
            itemName  =   $("#item_input"+id).val();
        }

        $("#addBatchModal_ModalBox").css("width", "1000px");
        var list1        =  batch_list.split("`");
        batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'><b>Code</b></div>";
        batch_body_html    +=  "<div class='col-sm-3' style='padding: 2px;'><b>Batch Number</b></div>";
        batch_body_html    +=  "<div class='col-sm-1' style='padding: 2px;'><b>Expiry Date</b></div>";
        batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'><b>MFG Date</b></div>";
        batch_body_html    +=  "<div class='col-sm-2 hide' style='padding: 2px;'><b>Cost Price</b></div>";
        batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'><b>Sales Price</b></div>";
        batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'><b>Remark</b></div>";
        for(var n=0;n<(list1.length);n++){
            var list2        =  list1[n].split("#");

            if(list2[1]!=""){
                var month_exp   =   list2[1]+" Months";
            }else{
                var month_exp   =   "";
            }

            var nn=n+1;

            if(list2[0]!=""){

                batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'> <input readonly value='"+list2[4]+"' onchange='' style='margin-bottom: 10px;float:left' placeholder='Code' type='text' class='form-control pl-5 col-sm-4' name='batch_size"+ nn +"' id='batch_size"+ nn +"' /></div>";
                batch_body_html    +=  "<div class='col-sm-3' style='padding: 2px;'> <input readonly value='"+list2[0]+"' onchange='validatebatch("+ nn +");checkDuplicate("+ nn +");' style='margin-bottom: 10px;float:left' placeholder='batch Number "+ nn +"' type='text' class='form-control pl-5 col-sm-4' name='batch_input"+ nn +"' id='batch_input"+ nn +"' /></div>";
                batch_body_html    +=  "<div class='col-sm-1' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;'  class='form-control pl-5 date-picker-batch col-sm-3' data-date-format='yyyy-mm-dd' value='"+list2[1]+"' name='expiry_batch"+ nn +"' id='expiry_batch"+ nn +"'/></div>";
                batch_body_html    +=  "<div class='col-sm-2' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;'  class='form-control pl-5 date-picker-batch col-sm-3' data-date-format='yyyy-mm-dd' value='"+list2[5]+"' name='mfg_batch"+ nn +"' id='mfg_batch"+ nn +"'/></div>";
                batch_body_html    +=  "<div class='col-sm-2 hide' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;text-align: right' onchange='setDecimalPoints(this,2);' class='form-control pl-5 col-sm-2' value='"+accounting.formatNumber(list2[2],2)+"' name='batch_cost_"+ nn +"' id='batch_cost_"+ nn +"'/></div>";
                batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;text-align: right' onchange='setDecimalPoints(this,2);' class='form-control pl-5 col-sm-2' value='"+accounting.formatNumber(list2[3],2)+"' name='batch_sales_"+ nn +"' id='batch_sales_"+ nn +"'/></div>";
                batch_body_html    +=  "<div class='col-sm-2 ' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;text-align: left' class='form-control pl-5 col-sm-3' value='' name='batch_remark_"+ nn +"' id='batch_remark_"+ nn +"'/></div>";

                // batch_body_html    +=  "<div class='col-sm-4' style='padding: 2px;'> <input readonly onchange='validatebatch("+ nn +");checkDuplicate("+ nn +");' value='"+list2[0]+"' style='margin-bottom: 10px;float:left' placeholder='batch Number "+ nn +"' type='text' class='form-control  col-sm-4' name='batch_input"+nn+"' id='batch_input"+nn+"' /></div>";
                // batch_body_html    +=  "<div class='col-sm-4' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;'  class='form-control date-picker-batch col-sm-3' data-date-format='yyyy-mm-dd' value='"+list2[1]+"' name='expiry_batch"+ nn +"' id='expiry_batch"+ nn +"'/></div>";
                // batch_body_html    +=  "<div class='col-sm-3 hide' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;text-align: right' onchange='setDecimalPoints(this,2);' class='form-control  col-sm-2' value='"+accounting.formatNumber(list2[2],2)+"' name='batch_cost_"+ nn +"' id='batch_cost_"+ nn +"'/></div>";
                // batch_body_html    +=  "<div class='col-sm-4' style='padding: 2px;'> <input readonly style='margin-bottom: 10px;text-align: right' onchange='setDecimalPoints(this,2);' class='form-control  col-sm-2' value='"+accounting.formatNumber(list2[3],2)+"' name='batch_sales_"+ nn +"' id='batch_sales_"+ nn +"'/></div>";
            }
        }
        $("#item_batch_header").html(itemName);
        $("#batchCount").val((list1.length));
        $("#batch_body").html(batch_body_html);
    }

    function validatebatch(id) {
        var qty_rows    =   $("#batchCount").val();
        if( $("#batch_input"+id).length){

            var old_batch  =   $("#batch_input"+id).val().toString().toLowerCase();

            for(var k=1;k<=qty_rows;k++){
                if( $("#batch_input"+k).length) {
                    var curr_batch = $("#batch_input" + k).val().toString().toLowerCase();

                    if (k != id && old_batch == curr_batch && old_batch!="" && curr_batch!="") {
                        $("#batch_input" + id).val('');
                        showError("batch number duplicated");
                        return false;
                    }
                }

            }
        }
    }
    function issetNew(obj) {

        if(typeof(obj) != "undefined" && obj !== null && obj !== undefined) {
            return true;
        }else{
            return false;
        }
    }
    function applyDateAll() {
        var qty_rows    =   $("#batchCount").val();
        var old_expiry  =   $("#expiry_batch1").val();

        for(var k=1;k<=qty_rows;k++){
            $("#expiry_batch"+k).val(old_expiry);
        }
    }

    function batchnovalidate(){
        var selectedid = $("#lastSelected_batch").val();
        var batchno = $("#batch_input1").val();
        var itemname = $("#itemCode_se"+selectedid).val();

        var tableSize = $('#my_data_table_33 tbody tr').length;
        var btnExist = false;
        var item='';
        for (var i = 0; i < tableSize; i++) {
            item = $("#itemCode_se"+i).val();

            if(i != selectedid && item != ''){
                var objDDl = $('#batch_list' + i).val();

                if(objDDl != ''){
                    var btnno = objDDl.split('#');
                    if(btnno[0] ==batchno && i != selectedid){
                        btnExist = true;
                        break;
                    }
                }
            }
        }
        if(btnExist){
            $("#WarningModalBatch_Message").html("'"+batchno+"' already added to "+item);
            $("#WarningModalBatch").modal('show');
            $("#batch_input1").val('');

        }else{
            $.ajax({
                url: '<?php echo base_url("Batch_add_con/batchnovalidate"); ?>',
                type: 'POST',
                data: {
                    "batchno": batchno,
                    "itemname": itemname,
                },
                success: function (data) {
                    ajax_end=0;
                    var json_value = JSON.parse(data);

                    if(json_value=='available'){
                        completebatch();
                    }else{
                        $("#WarningModalBatch_Message").html("'"+batchno+"' already added to "+itemname);
                        $("#WarningModalBatch").modal('show');
                        $("#batch_input1").val('')
                    }
                }
            });
        }


    }

    var old_batch  =   0;
    var new_batch  =   0;

    function completebatch() {


        var lastSelected_batch    =   $("#lastSelected_batch").val(); // 2023/02/28 - log000269
        var batch_list_input  =   $("#batch_list_input"+lastSelected_batch).val(); // 2023/02/28 - log000269

        var qty_rows    =   $("#batchCount").val();
        var all_batch  =   "";
        var batchQty  =   -1;
        var batchCost  =   -1;
        var grnn       =    false;

        if(issetNew($("#batch_select_new").val())) {
            all_batch           =   $("#batch_select_new").val();
            var sel_item        =   $("#batch_select_new").val();
            if(sel_item!='') {
                batchQty        =   $('#batch_select_new').find(':selected').attr('data-qty');
                batchCost       =   $('#batch_select_new').find(':selected').attr('data-sales');
            }
        } else {
            grnn =   true;

            // 2023/02/28 - log000269

            if(form_name=="production_order"){
                if(batch_list_input!=''){
                    batchQty        =   parseFloat($('#onHand_input'+lastSelected_batch).val().replace(",",""));
                    batchCost       =   parseFloat($('#cost_input'+lastSelected_batch).val().replace(",",""));
                }
            }

        }

        // for(var k=1;k<=qty_rows;k++){
        for(var k=0;k<=qty_rows;k++){

            var res1    =   validatebatch(k);
            var res1    =   true;
            if(res1==false){return false;}

            if( $("#batch_input"+k).length){

                var batchVal   =   $("#batch_input"+k).val();
                var expVal      =   $("#expiry_batch"+k).val();
                var batchC      =   $("#batch_cost_"+k).val();
                var batchS      =   $("#batch_sales_"+k).val();
                var batchSize      =   $("#batch_size"+k).val();
                var batchMfgDate      =   $("#mfg_batch"+k).val();
                var batchRemark      =   $("#batch_remark_"+k).val();

                batchVal       =   batchVal.replace("#","");
                batchVal       =   batchVal.replace("`","");

                if(expVal==''){

                    // $("#batchError").html("Expiry Date is Mandatory. Please select a date..!"); // COMMENTED ON 2023/07/17
                    // return false;
                }else{
                    $("#batchError").html("");
                }
                expVal          =   expVal.replace("#","");
                expVal          =   expVal.replace("`","");

                batchS          =   batchS.replace("#","");
                batchS          =   batchS.replace("`","");
                batchS          =   batchS.replace(",","");

                batchC          =   batchC.replace("#","");
                batchC          =   batchC.replace("`","");
                batchC          =   batchC.replace(",","");

                batchSize          =   batchSize.replace("#","");
                batchSize          =   batchSize.replace("`","");
                batchSize          =   batchSize.replace(",","");

                batchMfgDate          =   batchMfgDate.replace("#","");
                batchMfgDate          =   batchMfgDate.replace("`","");

                batchRemark          =   batchRemark.replace("#","");
                batchRemark          =   batchRemark.replace("`","");

                // if(batchS<=0 && grnn===true){
                    // showError("Cannot add batch no with sales price of 0 or lesser");
                    // console.log('hit e '+k);
                //     return false;
                // }

                if(batchVal==""){showError("Please fill all the batch numbers");return false;}
                // if(expVal==""){showError("Please fill all the warranty fields");return false;} // COMMEMTED ON 2023/07/17
                // if(batchSize==""){showError("Please fill all the size fields");return false;}    Job No log000030
                if(batchMfgDate==""){showError("Please fill all the mfg date fields");return false;}

                all_batch      +=  batchVal+"#"+expVal+"#"+batchC+"#"+batchS+"#"+batchSize+"#"+batchMfgDate+"#"+batchRemark+"`";


            }

        }

        var lastSelected_batch    =   $("#lastSelected_batch").val();
        <?php if($this->router->class!="Grn_returns_control"){?>
            if(batchCost>=0){

                // if($("#rate_txt"+lastSelected_batch).length) {
                //     $("#rate_txt"+lastSelected_batch).val(accounting.formatNumber(batchCost,2));
                //     if(typeof calcAmount=="function"){
                //         calcAmount(lastSelected_batch);
                //         calculateDiscount(lastSelected_batch);
                //     }
                // }

                // if($("#cost_txt"+lastSelected_batch).length) {
                //     $("#cost_txt"+lastSelected_batch).val(accounting.formatNumber(batchCost,2));
                //     if(typeof calcAmount=="function"){
                //         calcAmount(lastSelected_batch);
                //         calculateDiscount(lastSelected_batch);
                //     }
                // }

                // $("#rate_txt"+lastSelected_batch).val(accounting.formatNumber(batchCost,2));
                // if(typeof calcAmount=="function"){
                //     calcAmount(lastSelected_batch);
                //     calculateDiscount(lastSelected_batch);
                // }

            }
        <?php } ?>

        if($("#site_se"+lastSelected_batch).length) {
            $('#site_se' + lastSelected_batch + ' option').not(':selected').attr("disabled", true);
        }
        if($("#site_itm_se"+lastSelected_batch).length) {
            $('#site_itm_se' + lastSelected_batch + ' option').not(':selected').attr("disabled", true);
        }
        if($("#from_site").length) {
            $('#from_site' + ' option').not(':selected').attr("disabled", true);
        }
        if($("#site_select").length) {
            $('#site_select' + ' option').not(':selected').attr("disabled", true);
        }
        if($("#site1").length) {
            $('#site1' + ' option').not(':selected').attr("disabled", true);
        }
        if(production_order_output=="T"){
            if($("#site2").length) {
                $('#site2' + ' option').not(':selected').attr("disabled", true);
            }
        }

        if($("#itemCode_se"+lastSelected_batch).length) {
            $('#itemCode_se' + lastSelected_batch + ' option').not(':selected').attr("disabled", true);
        }
        if($("#item_code_"+lastSelected_batch).length) {
            $('#item_code_' + lastSelected_batch + ' option').not(':selected').attr("disabled", true);
        }
        if($("#item_trns"+lastSelected_batch).length){
            $('#item_trns' + lastSelected_batch + ' option').not(':selected').attr("disabled", true);
        }
        if($("#item_input"+lastSelected_batch).length){
            $('#item_input' + lastSelected_batch + ' option').not(':selected').attr("disabled", true);
        }
        if(production_order_output=="T"){
            if($("#item_output"+lastSelected_batch).length){
                $('#item_output' + lastSelected_batch + ' option').not(':selected').attr("disabled", true);
            }
        }

        if($("#qty_txt"+lastSelected_batch).length) {
            if(batchQty>=0){
                $('#qty_txt' + lastSelected_batch).attr("max", batchQty);
            }else{
                $('#qty_txt' + lastSelected_batch).attr("readonly", true);
            }
        }
        if($("#qty_diff_view_"+lastSelected_batch).length) {
            if(batchQty>=0){
                $('#qty_diff_view_' + lastSelected_batch).attr("max", batchQty);
            }else{
                $('#qty_diff_view_' + lastSelected_batch).attr("readonly", true);
            }
        }
        if($("#qty_trns"+lastSelected_batch).length) {
            if(batchQty>=0){
                $('#qty_trns' + lastSelected_batch).attr("max", batchQty);
            }else{
                $('#qty_trns' + lastSelected_batch).attr("readonly", true);
            }
        }
        if($("#qty_input"+lastSelected_batch).length) {
            if(batchQty>=0){
                $('#qty_input' + lastSelected_batch).attr("max", batchQty);
            }else{
                $('#qty_input' + lastSelected_batch).attr("readonly", true);
            }
        }
        if(production_order_output=="T"){
            if($("#qty_output"+lastSelected_batch).length) {
                if(batchQty>=0){
                    // $('#qty_output' + lastSelected_batch).attr("max", batchQty); // 2023/02/28 - log000269
                }else{
                    $('#qty_output' + lastSelected_batch).attr("readonly", true);
                }
            }
        }


        if($("#onHand_input"+lastSelected_batch).length) {
            if(batchQty>=0){

                var tableSize = $('#my_data_table_3inv tbody tr').length;
                var ctableSize = $('#my_data_table_3cinv tbody tr').length;
                var cmbSelectVal = $("#itemCode_se"+lastSelected_batch).val();
                if(tableSize){
                    for (var i = 0; i < tableSize; i++) {
                        var itemVal = document.getElementById('itemCode_se' + i).value;
                        var qtyVal = document.getElementById('qty_txt' + i).value;
                        var batchnow = document.getElementById('batch_list' + i).value;

                        if(itemVal==cmbSelectVal && i != lastSelected_batch && all_batch==batchnow){
                            batchQty -= qtyVal;
                        }
                    }
                }
                if(ctableSize){
                    for (var i = 0; i < ctableSize; i++) {
                        var itemVal = document.getElementById('itemCode_se' + i).value;
                        var qtyVal = document.getElementById('qty_txt' + i).value;
                        var batchnow = document.getElementById('batch_list' + i).value;

                        if(itemVal==cmbSelectVal && i != lastSelected_batch  && all_batch==batchnow){
                            batchQty -= qtyVal;
                        }
                    }
                }
                $('#onHand_input' + lastSelected_batch).val(batchQty);
            }else{
                $('#onHand_input' + lastSelected_batch).val(0);
            }
        }
        if($("#onHand_trns"+lastSelected_batch).length) {

            if(batchQty>=0){
                $('#onHand_trns' + lastSelected_batch).val(batchQty);
            }else{
                $('#onHand_trns' + lastSelected_batch).val(0);
            }
        }
        // if($("#onHand_input"+lastSelected_batch).length) {
        //     if(batchQty>=0){
        //         $('#onHand_input' + lastSelected_batch).val(batchQty);
        //     }else{
        //         //$('#onHand_input' + lastSelected_batch).val(0);
        //     }
        // }
        if(production_order_output=="T"){
            if($("#onHand_output"+lastSelected_batch).length) {
                if(batchQty>=0){
                    $('#onHand_output' + lastSelected_batch).val(batchQty);
                }else{
                    //$('#onHand_input' + lastSelected_batch).val(0);
                }
            }
        }
        if($("#onhand_"+lastSelected_batch).length) {
            if(batchQty>=0){
                $('#onhand_' + lastSelected_batch).val(batchQty);
                $('#new_qty_' + lastSelected_batch).val(batchQty);
                $('#avg_view_' + lastSelected_batch).val(accounting.formatNumber(batchCost,2));
                $('#avg_' + lastSelected_batch).val(accounting.formatNumber(batchCost,2));
                var value = parseFloat(batchQty)*parseFloat(batchCost);
                $('#value_view_' + lastSelected_batch).val(accounting.formatNumber(value,2));
                $('#new_value_' + lastSelected_batch).val(accounting.formatNumber(value,2));

            }else{
                //$('#onHand_input' + lastSelected_batch).val(0);
            }
        }
        if(old_batch==1){
            $("#old_batch_"+lastSelected_batch).val(all_batch);
            old_batch=0;
        }else if (new_batch==1){
            $("#new_batch_"+lastSelected_batch).val(all_batch);
            new_batch=0;
        }else{
            if(form_name=="production_order"){
                if(production_order_output=="T"){
                    $("#batch_list_output"+lastSelected_batch).val(all_batch);
                    $("#cost_output"+lastSelected_batch).val(accounting.formatNumber(batchCost,2));
                    setQtyAndAmount2(lastSelected_batch);
                }else{
                    $("#batch_list_input"+lastSelected_batch).val(all_batch);
                    $("#cost_input"+lastSelected_batch).val(accounting.formatNumber(batchCost,2));
                    setQtyAndAmount(lastSelected_batch);
                }
            }else{
                $("#batch_list"+lastSelected_batch).val(all_batch);
            }

        }


        $("#addBatchModal").modal("hide");
        // $("select").select2();
        refreshAllSelect();
    }

    function showError(error) {
        alert(error);
    }

    function copybatch() {
        var qty_rows    =   $("#batchCount").val();
        var start_prx   =   $("#prefix_batch").val();
        var start_num   =   $("#start_num").val();
        start_num       =   parseFloat(start_num.replace(/[^0-9-.]/g, ''));
        var all_batch  =   "";

        for(var k=1;k<=qty_rows;k++){
            var res1    =   validatebatch(k);
            var res1    =   true;
            if(res1==false){return false;}

            if( $("#batch_input"+k).length){
                $("#batch_input"+k).val(start_prx+(start_num.toString()));
                start_num++;
                checkDuplicate(k);
            }
        }
    }

    function autoSelect() {
        var qty_rows    =   $("#batchCount").val();


        if($("#batch_select_new").length) {
            var new_array = $('#batch_select_new').val();

            $("#batch_select_new option:selected").removeAttr("selected");

            var sizeRow =   $('#batch_select_new option').size();

            for(var i =1;i<=qty_rows;i++){
                $('#batch_select_new :nth-child('+i+')').prop('selected', true);

            }

        }

    }

    function validate_up(typ,up,num) {
        $("#deleteModalBatch").modal('show');

        $.ajax({
            url: '<?php echo base_url("Batch_add_con/validate_delete"); ?>',
            type: 'POST',
            data: {
                "typ": typ,
                "up": up,
            },
            success: function (data) {
                ajax_end=0;
                var json_value = JSON.parse(data);
                $("#deleteModalBatch").modal('hide');
                if(json_value['result']){

                    if(json_value['result']=="1"){
                        deleteTableNew(num);
                        return true;
                    }else{
                        showError("One of batch number already issued, Cannot delete the transaction");
                        return false;
                    }
                    showError("Connection error, Try again");

                    return false;

                }
            }
        });

    }
</script>