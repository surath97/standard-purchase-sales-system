<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header header-no-top-padding">

        <div class="col-sm-12 no-padding header-new-parent" style="">
            <div class="col-sm-4 no-padding header-new-child">
                <h1 style="">
                    <i class="fa fa-bars"></i> Payment Types
                </h1>
            </div>
            <div class="col-sm-8 header-new-child">
                <span class="pull-right">
                    <a href="<?php echo base_url('Payment_types_con/AddNewView'); ?>" class="btn btn-success btn-flat pull-right" >Create a Payment Type</a>
                </span>
            </div>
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
            <div class="">

                <div class="box box-primary col-sm-12 animated zoomIn">
                    <div class="">
                        <br>
                        <div class="col-sm-12">
                            <table id="peymListTbl" name="customer_list" class="table table-bordered table-striped table-hover table-responsive " >

                                <thead style="background-color: white;">
                                <tr>
                                    <th style="text-align:center;">ID</th>
                                    <th style="text-align:center;">Payment Type</th>
                                    <th style="text-align:center;">Action </th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
//                                print_r($list);
                                if (!empty($list)) {
                                    foreach ($list as $list_item) {
                                        if(empty($list_item->name)){continue;}
                                        ?>
                                        <tr>
                                            <td class=""> <?php echo $list_item->id; ?></td>
                                            <td> <?php echo $list_item->name; ?></td>
                                            <td class="text-blue text-center">
                                                <a type="button" href="<?php echo base_url('Payment_types_con/selectUpdate').'/'.$list_item->id; ?>"><i class="fa fa-hand-o-up "></i></a>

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
                <script>
                    $(document).ready(function(){
                        $("input, textarea, select").click(
                            function (){
//                                alert("hi");
//                               alert ($(this).siblings('.validation_errors').html());
                                $(this).siblings('.validation_errors').remove('');
                                $(this).parent().siblings('.validation_errors').remove('');
                            }
                        );
                        ////===change dataTable entries to custom name===/////
                        $('#peymListTbl').dataTable({
                            "oLanguage": {
                                "sLengthMenu": "Show _MENU_ Payment Terms",
                            }
                        });
                    });

                    function load_this_area(this_element){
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