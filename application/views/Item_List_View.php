<style>
.excel-btn {
    background-color: #3a6c55 !important;
    border-color: #3a6c55;
    color: #FFF !important;
    font-size: 14px !important;
}
.pdf-btn {
    background-color: #6c1c5c !important;
    border-color: #6c1c5c;
    color: #FFF !important;
    font-size: 14px !important;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header" style="padding-top: 0px;">
        <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
                <i class="fa fa-bars"></i> 
                Item List
            </h1>
        </div>
        <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Item_List_Controll/LoadItem_AddView'); ?>" class="btn btn-success btn-flat pull-right " style="border-radius: 4px"> Create Item </a>
                <!-- <a class="btn excel-btn new-btn btn-flat showExportPdfPreview" data-export-url="<?php echo base_url('Item_List_Controll/get_data_to_export'); ?>" data-preview-url="<?php echo base_url('Item_List_Controll/get_data_to_export_preview'); ?>"  style="margin-right: 0.5px;border-radius: 4px;"> <i class="fa fa-file-excel-o"></i>PDF</a> -->
                <a class="btn pdf-btn new-btn btn-flat showExportExcelPreview" data-export-url="<?php echo base_url('Item_List_Controll/get_data_to_export'); ?>" data-preview-url="<?php echo base_url('Item_List_Controll/get_data_to_export_preview'); ?>" style="margin-right: 3px;border-radius: 4px;"> <i class="fa fa-file-pdf-o"></i> Excel</a>
            </span>
        </div>
    </section>
    <style>
        td{
            word-wrap: break-word;
        }
    </style>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="">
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
            <div class="">

                <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">
                    <br class="hide">
                    <div class="">
                        <div class="col-md-9">
                            <ul class="nav nav-pills" style="/*border-bottom:1px solid #AAA;*/">
                                <li class="active"><a data-toggle="pill" href="#home">Items</a></li>
                                <!-- <li><a data-toggle="pill" href="#menu1">Inactive Items</a></li> -->

                            </ul>
                        </div>
                        <br class="">

                        <div class="col-sm-12" style="padding-left: 0px;padding-right: 0px;">
                            <!-- <hr/> -->
                            <div class="col-sm-12" style="background-color:#FFF;">

                                <div class="tab-content">
                                    <div id="home" class="tab-pane fade in active">

                                        <table id="my_data_table42423" name="vender_list" style="table-layout: fixed" class="table table-bordered table-striped table-hover table-responsive ">

                                        
                                            <thead style="background-color: white;">
                                            <tr>
                                                <th style="text-align: center;width:120px">Item Name</th>
                                                <th style="text-align: center">Sales Description</th>
                                                <th style="text-align: center">Item Type</th>
                                                <th style="text-align: center">Sales Account</th>
                                                <th style="text-align: center">Inventory Account</th>
                                                <th style="text-align: center">COGS Account</th>
                                                <th style="text-align: center;width:50px">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <?php
                                                
                                                    // if (!empty($item)) {
                                                    //     foreach ($item as $list_item) {

                                                    if (!empty($all_items)) {

                                                        foreach ($all_items as $list_item) {

                                                        // echo $list_item->itemType;
                                                        
                                                        if ( $list_item->fixassID != NULL AND $list_item->fixassID != "" ) {} else {

                                                ?>

                                                    <tr class="<?php if ($list_item->blacklisted == '1') {
                                                                echo 'hidetr';
                                                            } ?>">
                                                        <!--<td><?php echo $list_item->manuPatNo; ?></td>-->
                                                        <td> <?php
                                                                if ($list_item->itemName != $list_item->subName2) {
                                                                    echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $list_item->itemName;
                                                                } else {
                                                                    echo $list_item->itemName;
                                                                }
                                                                $itemType = $list_item->itemType;
                                                            ?>
                                                        </td>

                                                        <td><?php echo $list_item->salesDescription; ?></td>

                                                        <td>
                                                            <?php if ($list_item->fixassID != NULL AND $list_item->fixassID != "") { ?>
                                                                Fixed Asset
                                                            <?php } else { ?>

                                                                <?php echo $itemType; ?>

                                                            <?php } ?>
                                                        </td>

                                                        <td><?php if($list_item->itemType=="Service" || $list_item->itemType=="Non-Inventory Part"){echo $list_item->perAccount;}else{echo $list_item->salesAccount;} ?></td>
                                                        
                                                        <td><?php echo $list_item->inventyAccount; ?></td>
                                                        
                                                        <td><?php if($list_item->itemType=="Service" || $list_item->itemType=="Non-Inventory Part"){}else{echo $list_item->perAccount; }?></td>

                                                        <td class="text-blue text-center">
                                                            <?php if ($list_item->fixassID != NULL AND $list_item->fixassID != "") { ?>

                                                                <a type="button"
                                                                   href="<?php echo base_url('Fixed_assets_controll/selectUpdate') . '/' . $list_item->fixassID; ?>"><i
                                                                            class="fa fa-hand-o-up "></i></a>
                                                            <?php } else { ?>

                                                                <a type="button"
                                                                   href="<?php echo base_url('Item_List_Controll/selectUpdate') . '/' . $list_item->id; ?>"><i
                                                                            class="fa fa-hand-o-up "></i></a>

                                                            <?php } ?>
                                                        </td>

                                                    </tr>

                                                    <?php

                                                                }
                                                            }
                                                        }
                                                        
                                                    ?>

                                            </tbody>

                                        </table>

                                    </div>

                                    <div id="menu1" class="tab-pane fade">

                                        <table id="my_data_table42423_www" name="vender_list"
                                               class="table table-bordered table-striped table-hover table-responsive ">

                                            <thead style="background-color: white;">
                                            <tr>
                                                <!--<th style="text-align: center">Barcode</th>-->
                                                <th style="text-align: center">Item Nameeee</th>
                                                <th style="text-align: center">Description</th>
                                                <th style="text-align: center">Item Type</th>
                                                <!--<th>Sales Price</th>-->
                                                <th style="text-align: center">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            if (!empty($itemInactive)) {
                                                foreach ($itemInactive as $list_item) {

                                                    // echo $list_item->itemType;
                                                    ?>
                                                    <tr class="<?php //if ($list_item->blacklisted == '1') {
                                                                //echo 'hidetr';
                                                            //} ?>"
                                                    >
                                                        <!--<td><?php echo $list_item->manuPatNo; ?></td>-->
                                                        <td> <?php
                                                            if ($list_item->Item != $list_item->subName2) {
                                                                echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $list_item->{'Item Name'};
                                                            } else {
                                                                echo $list_item->{'Item Name'};
                                                            }
                                                            $itemType = $list_item->itemType;
                                                            //                                                    if ($list_item->fixassID != NULL AND $list_item->fixassID != "") {
                                                            //                                                        $itemType = "Fixed Asset";
                                                            //                                                    }
                                                            ?></td>
                                                        <td><?php echo $list_item->Description; ?></td>
                                                        <td>
                                                            <?php if ($list_item->fixassID != NULL AND $list_item->fixassID != "") { ?>
                                                                Fixed Asset
                                                            <?php } else { ?>

                                                                <?php echo $itemType; ?>

                                                            <?php } ?></td>
                                                        <!--<td><?php // echo $list_item->Sales_Price;   ?></td>-->

                                                        <td class="text-blue text-right">
                                                            <?php if ($list_item->fixassID != NULL AND $list_item->fixassID != "") { ?>

                                                                <a type="button"
                                                                   href="<?php echo base_url('Fixed_assets_controll/selectUpdate') . '/' . $list_item->fixassID; ?>"><i
                                                                        class="fa fa-hand-o-up "></i></a>
                                                            <?php } else { ?>

                                                                <a type="button"
                                                                   href="<?php echo base_url('Item_List_Controll/selectUpdate') . '/' . $list_item->id; ?>"><i
                                                                        class="fa fa-hand-o-up "></i></a>

                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <script>

                    $(document).ready(function () {
                        $('#my_data_table42423').dataTable({
                            // "bInfo": false,
                            "bFilter": true,
                            "ordering": false,
                            paging: true,
                            orderable: false,
                            "oLanguage": {
                                "sLengthMenu": "Show _MENU_ Items"
                            }
                        });

                        $('#my_data_table42423 .hidetr').hide();

                        // $("#my_data_table42423").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" type="checkbox" onclick="toggleDtShow()"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');
                        // $("#my_data_table42423_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-33" type="checkbox" onclick="toggleDtShow(this)"><label for="box-33" style="color: #333;font-size: 13px">Show All</label></div></div>');
                        $("input, textarea, select").click(
                            function () {
//                                alert("hi");
//                               alert ($(this).siblings('.validation_errors').html());
                                $(this).siblings('.validation_errors').remove('');
                                $(this).parent().siblings('.validation_errors').remove('');
                        });

                        
                    
                   
                });

                    function toggleDtShow(obj) {
                        $(".hidetr").css('background-color', '#ffd1d1');
                        $('#my_data_table42423 .hidetr').toggle();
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

                </script>


            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
$(document).ready(function () {             
  $('.dataTables_filter input[type="search"]').css(
     {'width':'200px','display':'inline-block'}
  );
});
</script>