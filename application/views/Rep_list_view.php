<style>
.iniwidth{
    width: 90px!important;
}
.actwidth{
    width: 10px!important;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header" style="padding-top: 0px;">
        <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
                <i class="fa fa-bars"></i> 
                Rep List
            </h1>
        </div>
        <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Rep_list_control/LoadRepAddView'); ?>" class="btn list-create-btn new-btn btn-flat pull-right" style="border-radius: 4px">Create Rep</a>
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
            <div class="">

                <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">
                
                        <div class="col-sm-12">                            
                            <table id="repListTbl" name="rep_list" class="table table-bordered table-striped table-hover table-responsive ">

                                <thead style="background-color:white;">
                                    <tr>
                                        <th class="text-center iniwidth">Initials</th>
                                        <th class="text-center">Rep Name</th>
                                        <th class="text-center">Rep Type</th>
                                        <th class="text-center actwidth">Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($list)) {
                                        foreach ($list as $list_item) {
                                            ?>
                                            <tr class="<?php if ($list_item->active == '0') {
                                                            echo 'hidetr';
                                                        } ?>">
                                                <td> <?php echo $list_item->cusInitial2; ?></td>
                                                <td><?php echo $list_item->cusName; ?></td>
                                                <td><?php echo $list_item->cusType; ?></td>
                                                <td class="text-blue text-center">                                        
                                                    <a type="button" href="<?php echo base_url('Rep_list_control/selectUpdate') . '/' . $list_item->id; ?>"><i class="fa fa-hand-o-up "></i></a>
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
                    $(document).ready(function () {
                        $("input, textarea, select").click(
                                function () {
//                                alert("hi");
//                               alert ($(this).siblings('.validation_errors').html());
                                    $(this).siblings('.validation_errors').remove('');
                                    $(this).parent().siblings('.validation_errors').remove('');
                                }
                        );

                        ////===change dataTable entries to custom name===/////
                        $('#repListTbl').dataTable({
                            "oLanguage": {
                                "sLengthMenu": "Show _MENU_ Reps",
                            }
                        });
                        $('#repListTbl .hidetr').hide();
                         $("#repListTbl_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"> <label for="box-3" style="color: #666;">&nbsp; Show All</label></div></div>');

                         $(".paginate_button").click(
                            function () {
                                $('#repListTbl .hidetr').hide();
                            }
                         );
                    });

                    function toggleDtShow(obj) {
                        if (obj.checked == true){
                        $(".hidetr").css('background-color', '#ffd1d1');
                        // $('#repListTbl .hidetr').toggle();
                        $('#repListTbl .hidetr').show();
                        }else{
                            $('#repListTbl .hidetr').hide();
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
$(document).ready(function () {             
  $('.dataTables_filter input[type="search"]').css(
     {'width':'200px','display':'inline-block'}
  );
});
</script>