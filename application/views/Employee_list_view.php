<!-- Content Wrapper. Contains page content -->
<style>

    .table-hover thead tr:hover th,
    .table-hover tbody tr:hover td {
        background-color: #C0C0C0;
    }

    .select-color {
        background-color: #ffcccb;
    }

</style>

<div class="content-wrapper" style="min-height: 900px;">

    <section class="content-header" style="padding-top: 0px;">
        <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
                <i class="fa fa-bars"></i>
                Employee List
            </h1>
        </div>
        <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Employee_list_control/LoadEmployeeView'); ?>" class="btn list-create-btn new-btn btn-flat pull-right" style="border-radius: 4px">Create Employee</a>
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
                <h5 class=" box-title col-sm-11" id="success_flsh">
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

            <script>

                setInterval(function(){
                    $('#success_flsh').fadeOut('slow');
                }, 2500);

            </script>

            <div class="">

                <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">

                    <!-- active only data table----------------------------------------------------------------------------------- -->
                    <div class="col-sm-12" id="table1">
                        <table id="empListTbl" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                            <thead style="background-color: white;">
                                <tr>
                                <?php
                                 foreach($emp_list_cols as $row){?>
                              <th class="text-center"><?php echo $row->column_alias;?></th>
                              
                              <?php } ?>
                                    <th style="text-align: center;width:50px">Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($list)) {
                                    foreach ($list as $list_item) {
                                ?>  
                                    <?php if($list_item->active == 0){ ?>
                                        <tr  class="<?php if($list_item->active==0){?>inactive-item-dt<?php } ?>" >
                                        <?php
                                 foreach($emp_list_cols as $row){?>
                              <td class="text-<?php echo $row->align;?>"><?php echo $list_item->{$row->column_tbl_name};?></td>
                              
                              <?php } ?>

                                            <td class="text-blue text-center">
                                                <a type="button" href="<?php echo base_url('Employee_list_control/selectUpdate') . '/' . $list_item->empID; ?>"><i class="fa fa-hand-o-up "></i></a>

                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- active only data table----------------------------------------------------------------------------------- -->

                    <!-- all data table----------------------------------------------------------------------------------- -->
                    <div class="col-sm-12" id="table2" style="display:none;">
                        <table id="empListTbl2" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">

                            <thead style="background-color: white;">
                                <tr>
                                <?php
                                 foreach($emp_list_cols as $row){?>
                              <th class="text-center"><?php echo $row->column_alias;?></th>
                              
                              <?php } ?>
                                    <th style="text-align: center;width:50px">Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($list)) {
                                    foreach ($list as $list_item) {
                                ?>  
                                    <tr class="<?php if($list_item->active==1){ echo 'select-color';?><?php } ?> "<?php if($list_item->active==1){ ?> style="background-color: #ffcccb" <?php } ?>  >
                                    <?php
                                 foreach($emp_list_cols as $row){?>
                              <td class="text-<?php echo $row->align;?>"><?php echo $list_item->{$row->column_tbl_name};?></td>
                              
                              <?php } ?>

                                        <td class="text-blue text-center">
                                            <a type="button" href="<?php echo base_url('Employee_list_control/selectUpdate') . '/' . $list_item->empID; ?>"><i class="fa fa-hand-o-up "></i></a>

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
            </div>
            <script>
                $(document).ready(function() {
                    $("input, textarea, select").click(
                        function() {
                            //                                alert("hi");
                            //                               alert ($(this).siblings('.validation_errors').html());
                            $(this).siblings('.validation_errors').remove('');
                            $(this).parent().siblings('.validation_errors').remove('');
                        }
                    );

                    ////===change dataTable entries to custom name===/////
                    // $('#empListTbl').dataTable({
                    //     "oLanguage": {
                    //         "sLengthMenu": "Show _MENU_ Employees",
                    //     }
                    // });

                    tbl = $('#empListTbl').DataTable({
                            "bInfo": true,
                            "bFilter": true,
                            paging: true,
                            orderable: true,
                            "oLanguage": {
                                "sLengthMenu": "Show _MENU_ Sites"
                            }
                        });

                    tbl2 = $('#empListTbl2').DataTable({
                        "bInfo": true,
                        "bFilter": true,
                        paging: true,
                        orderable: true,
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Sites"
                        }
                    });

                    init_customize_colum('#empListTbl', 'Employee');
                    init_customize_colum('#empListTbl2', 'Employee');

                    $("#empListTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');
                    $("#empListTbl2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');

                });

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

                    tbl = $('#empListTbl').DataTable({
                        "bInfo": true,
                        "bFilter": true,
                        paging: true,
                        orderable: true,
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Employee"
                        }

                    });

                    tbl2 = $('#empListTbl2').DataTable({
                        "bInfo": true,
                        "bFilter": true,
                        paging: true,
                        orderable: true,
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Employee"
                        }

                    });

                    init_customize_colum('#empListTbl', 'Employee');
                    init_customize_colum('#empListTbl2', 'Employee');

                    $("#empListTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
                    $("#empListTbl2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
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
    $(document).ready(function() {
        $('.dataTables_filter input[type="search"]').css({
            'width': '200px',
            'display': 'inline-block'
        });
    });
</script>