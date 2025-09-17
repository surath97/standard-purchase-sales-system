<!-- Content Wrapper. Contains page content -->
<!--//By Lahiru Attanayaka.
//23-02-2016-->
<div class="content-wrapper">

    <section class="content-header" style="padding-top: 0px;">
        <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
                <i class="fa fa-bars"></i>
                Tax Code List
            </h1>
        </div>
        <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Tax_code_con/view_form'); ?>" class="btn btn-success btn-flat pull-right" style="border-radius: 4px;">Create Tax Code</a>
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
            <div class="box-body" style="padding-top: 0px;padding-left: 0px;padding-bottom: 0px;padding-right: 0px;">

                <div class="box box-primary col-sm-12" style="padding-top: 14px;padding-bottom: 10px;">

                    <div class="col-sm-12" id="table1">
                        <table id="taxCodeTbl" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">

                            <thead style="background-color: white;">
                                <tr>
                                    <th class="text-center">Code</th>
                                    <th class="text-center">Description </th>
                                    <th class="text-center">Rate</th>
                                    <th class="text-center">Tax Method</th>
                                    <th class="text-center" style="width:50px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($list)) {
                                    foreach ($list as $list_item) {

                                        if ($list_item->active == '1') {

                                            $taxMethod = '';
                                            if ($list_item->taxAble == 'true') {
                                                $taxMethod = 'Taxable';
                                            } elseif ($list_item->taxAble == 'false') {
                                                $taxMethod = 'Non-Taxable';
                                            }

                                ?>
                                            <tr>
                                                <!-- <td> <?php echo $list_item->taxCode; ?></td> -->
                                                <td> <?= ($list_item->taxCode =='NBT')? 'SSCL' : $list_item->taxCode; ?></td>
                                                <td class="text-left"> <?php echo $list_item->description; ?></td>
                                                <td class="text-right"> <?php echo $list_item->rate; ?></td>
                                                <td class="text-left"> <?php echo $taxMethod; ?></td>
                                                <td class="text-blue text-center"> <a type="button" onclick="loadConfirm(<?php echo $list_item->taxNo ?>)"><i class="fa fa-hand-o-up"></i></a></td>
                                            </tr>
                                <?php
                                        }
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- active inactive table -->
                    <div class="col-sm-12" id="table2" style="display:none;">
                        <table id="taxCodeTbl2" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">

                            <thead style="background-color: white;">
                                <tr>
                                    <th class="text-center">Code</th>
                                    <th class="text-center">Description </th>
                                    <th class="text-center">Rate</th>
                                    <th class="text-center">Tax Method</th>
                                    <th class="text-center" style="width:50px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($list)) {
                                    foreach ($list as $list_item) {


                                        $taxMethod = '';
                                        if ($list_item->taxAble == 'true') {
                                            $taxMethod = 'Taxable';
                                        } elseif ($list_item->taxAble == 'false') {
                                            $taxMethod = 'Non-Taxable';
                                        }

                                ?>
                                        <tr>
                                            <!-- <td> <?php echo $list_item->taxCode; ?></td> -->
                                            <td> <?= ($list_item->taxCode =='NBT')? 'SSCL' : $list_item->taxCode; ?></td>
                                            <td class="text-left"> <?php echo $list_item->description; ?></td>
                                            <td class="text-right"> <?php echo $list_item->rate; ?></td>
                                            <td class="text-left"> <?php echo $taxMethod; ?></td>
                                            <td class="text-blue text-center"> <a type="button" onclick="loadConfirm(<?php echo $list_item->taxNo ?>)"><i class="fa fa-hand-o-up"></i></a></td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- active inactive table -->
                    

                </div>
            </div>
            <script>
                var tbl;
                var tbl2;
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
                    tbl = $('#taxCodeTbl').DataTable({
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Tax codes"
                        }

                    });

                    tbl2 = $('#taxCodeTbl2').DataTable({
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Tax codes"
                        }
                    });

                    // init_customize_colum('#taxCodeTbl', 'Tax');
                    // init_customize_colum('#taxCodeTbl2', 'Tax');

                    // $("#taxCodeTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');
                    // $("#taxCodeTbl2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');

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

                    tbl = $('#taxCodeTbl').DataTable({
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Tax codes"
                        }

                    });

                    tbl2 = $('#taxCodeTbl2').DataTable({
                        "oLanguage": {
                            "sLengthMenu": "Show _MENU_ Tax codes"
                        }
                    });

                    init_customize_colum('#taxCodeTbl', 'Tax');
                    init_customize_colum('#taxCodeTbl2', 'Tax');

                    $("#taxCodeTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
                    $("#taxCodeTbl2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
                    $(".box-3").prop("checked", chk);

                    if (chk == true) {
                        $('#table2').show();
                        $('#table1').hide();
                    } else {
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

                function loadConfirm(id) {
                    $("#delHref").attr('href', '<?php echo base_url("Tax_code_con/delete_tax_code") ?>/' + id);
                    $("#approveModall").modal("show");
                }
            </script>


            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
</div><!-- /.box -->

</section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<div id="approveModall" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Are you sure you want to delete ?</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: center;">
                <p>Clicking YES will delete this Tax Code</p>
                <p></p>
            </div>
            <div class="modal-footer">
                <center>
                    <a id="delHref"><button type="button" class="btn btn-danger">YES</button></a>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <button type="button" class="btn btn-info" data-dismiss="modal">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function() {
        $('.dataTables_filter input[type="search"]').css({
            'width': '200px',
            'display': 'inline-block'
        });
    });
</script>