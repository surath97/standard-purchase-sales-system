<style>
    .setselectcolor {
        background-color: #ffcccb !important;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="min-height: 110vh;">
    <section class="content-header" style="padding-top: 0px;">
        <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
                <i class="fa  fa-bars"></i>
                Customer List 
            </h1>
        </div>
        <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Customer_list_control/LoadCustomerView'); ?>" class="btn list-create-btn new-btn btn-flat pull-right" style="border-radius: 4px">Create Customer</a>
                <a data-export-url="<?php echo base_url(); ?>/Customer_list_control/get_data_to_export" data-preview-url="<?php echo base_url(); ?>/Customer_list_control/get_data_to_export_preview" class="btn excel-btn new-btn btn-flat showExportExcelPreview" style="margin-right: 0.1px;border-radius: 4px;border-radius: 4px;"><i class="fa fa-file-excel-o"></i> Excel</a>
                <a data-export-url="<?php echo base_url(); ?>/Customer_list_control/get_data_to_export" data-preview-url="<?php echo base_url(); ?>/Customer_list_control/get_data_to_export_preview" class="btn pdf-btn new-btn btn-flat showExportPdfPreview" style="margin-right: 3px;border-radius: 4px;"><i class="fa fa-file-pdf-o"></i> PDF</a>
            </span>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="">
            <?php
            $success_msg = $this->session->flashdata('success_msg');
            if (!empty($success_msg)) {
            ?>
                <h5 class=" box-title col-sm-11">
                    <div class="alert alert-info information col-sm-10" id="success_flsh" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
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
                    <div class="alert alert-warning information col-sm-10" id="error_flsh" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                        <i class="fa fa-thumbs-o-down fa-fw"></i>
                        <?php echo $this->session->flashdata('error_msg'); ?>
                    </div>
                </h5>
            <?php
                $this->session->set_flashdata("error_msg", "");
            }
            ?>

            <?php
            $foringKey_error_msg = $this->session->flashdata('foringKey_error_msg');
            if (!empty($foringKey_error_msg)) {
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

            <script>

                setInterval(function(){
                    $('#success_flsh').fadeOut('slow');
                }, 2500);

            </script>

            <div class="box-body" style="padding-top: 0px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">

                <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">

                    <!-- active only data table----------------------------------------------------------------------------------- -->
                    <div class="col-sm-12" id="table1">
                        <table id="CusListTbl" name="customer_list" class="table table-bordered table-striped table-hover table-responsive-new ">

                            <thead style="background-color: white;">
                                <tr>
                                <?php
                                 foreach($customer_list_cols as $row){?>
                              <th class="text-center"><?php echo $row->column_alias;?></th>
                             
                              <?php } ?>
                                    <th style="text-align: center;width:50px">Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($list)) {
                                    foreach ($list as $list_item) {
                                        if ($list_item->cusName == 'ItemTransfer') {
                                            continue;
                                        }
                                ?>
                                        <tr class="<?php if ($list_item->blacklisted == 1) { ?>inactive-item-dt<?php } ?>" style="<?php if ($list_item->blacklisted == 1) { ?>display:none<?php } ?>">
                                        <?php
                                 foreach($customer_list_cols as $row){?>
                              <td class="text-<?php echo $row->align;?>"><?php echo $list_item->{$row->column_tbl_name};?></td>
                              
                              <?php } ?>

                                            <td class="text-blue text-center">
                                                <a type="button" href="<?php echo base_url('Customer_list_control/selectUpdate') . '/' . $list_item->cusnum; ?>"><i class="fa fa-hand-o-up "></i></a>

                                            </td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- active only data table----------------------------------------------------------------------------------- -->

                    <!-- all data table----------------------------------------------------------------------------------- -->
                    <div class="col-sm-12" id="table2" style="display: none;">
                            <!-- <?php
                                $data = print_r($list, true);
                                echo '<pre>';
                                echo $data;
                                echo '</pre>';
                            ?> -->
                        <table id="CusListTbl2" name="customer_list" class="table table-bordered table-striped table-hover table-responsive-new ">

                            <thead style="background-color: white;">
                                <tr>
                                <?php
                                 foreach($customer_list_cols as $row){?>
                              <th class="text-center"><?php echo $row->column_alias;?></th>
                             
                              <?php } ?>
                                    <th style="text-align: center;width:50px">Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($list)) {
                                    foreach ($list as $list_item) {
                                        if ($list_item->cusName == 'ItemTransfer') {
                                            continue;
                                        }
                                ?>
                                        <tr class="<?php if($list_item->blacklisted == 1){echo "setselectcolor";} ?>">
                                        <?php
                                 foreach($customer_list_cols as $row){?>
                              <td class="text-<?php echo $row->align;?>"><?php echo $list_item->{$row->column_tbl_name};?></td>
                              
                              <?php } ?>

                                            <td class="text-blue text-center">
                                                <a type="button" href="<?php echo base_url('Customer_list_control/selectUpdate') . '/' . $list_item->cusnum; ?>"><i class="fa fa-hand-o-up "></i></a>

                                            </td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- all data table----------------------------------------------------------------------------------- -->
                    
                </div>
                <div class="col-sm-1 hide" style="margin-bottom: 15px;">
                    <button type="button" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" class="btn btn-success btn-flat"><i class="fa fa-file-excel-o"></i> Create Excel</button>
                </div>
            </div>
            <script>
                var tbl;
                $(document).ready(function() {
                    $("input, textarea, select").click(
                        function() {
                            //                                alert("hi");
                            //                               alert ($(this).siblings('.validation_errors').html());
                            $(this).siblings('.validation_errors').remove('');
                            $(this).parent().siblings('.validation_errors').remove('');
                        }
                    );

                    //**** Config the dataTable***//
                    // tbl = $('#CusListTbl').DataTable({
                    //     "oLanguage": {
                    //         "sLengthMenu": "Show _MENU_ Customers",
                    //     }
                    // });

                    // $("#CusListTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-33" type="checkbox" onclick="toggleDtShow(this)"><label for="box-33" style="color: #333;font-size: 13px">Show All</label></div></div>');

                    tbl = $('#CusListTbl').DataTable({
                            "bInfo": true,
                            "bFilter": true,
                            paging: true,
                            orderable: true,
                            "oLanguage": {
                                "sLengthMenu": "Show _MENU_ Customer"
                            }
                        });

                    tbl2 = $('#CusListTbl2').DataTable({
                        "bInfo": true,
                        "bFilter": true,
                        paging: true,
                        orderable: true,
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Customer"
                        }
                    });

                    init_customize_colum('#CusListTbl', 'Customer');
                    init_customize_colum('#CusListTbl2', 'Customer');

                    $("#CusListTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');
                    $("#CusListTbl2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');


                });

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

                function toggleDtShow(obj) {
                    var chk = false;
                    if (obj.checked) {
                        chk = true;
                    } else {
                        chk = false;
                    }

                    tbl.destroy();
                    tbl2.destroy();

                    $(".inactive-item-dt").toggle();

                    tbl = $('#CusListTbl').DataTable({
                        "bInfo": true,
                        "bFilter": true,
                        "pageLength": 10,
                        // paging: true,
                        orderable: true
                        // "oLanguage": {
                        //     "sLengthMenu": "Show _MENU_ Sites"
                        // }

                    });

                    tbl2 = $('#CusListTbl2').DataTable({
                        "bInfo": true,
                        "bFilter": true,
                        paging: true,
                        orderable: true,
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Customer"
                        }

                    });

                    init_customize_colum('#CusListTbl', 'Customer');
                    init_customize_colum('#CusListTbl2', 'Customer');

                    $("#CusListTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
                    $("#CusListTbl2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
                    $(".box-3").prop("checked", chk);

                    if (chk == true) {
                        // tbl
                        // .page.len(-1) // set the length to -1
                        // .draw()
                        $('#table2').show();
                        $('#table1').hide();
                    } else {
                        // tbl
                        // .page.len(10) // set the length to -1
                        // .draw()
                        $('#table2').hide();
                        $('#table1').show();
                    }
                }

                // function toggleDtShow(obj) {
                //     var chk = false;
                //     if (obj.checked) {
                //         chk = true;
                //     } else {
                //         chk = false;
                //     }

                //     tbl.destroy();
                //     $(".inactive-item-dt").toggle();
                //     tbl = $('#CusListTbl').DataTable({
                //         "oLanguage": {
                //             "sLengthMenu": "Show _MENU_ Customers",
                //         }
                //     });

                //     $("#CusListTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-33" type="checkbox" onclick="toggleDtShow(this)"><label for="box-33" style="color: #666;">Show All</label></div></div>');

                //     $("#box-33").prop("checked", chk);


                // }
            </script>


        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
</div><!-- /.box -->

</section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
    $(document).ready(function() {
        $('.dataTables_filter input[type="search"]').css({
            'width': '200px',
            'display': 'inline-block'
        });
    });
</script>