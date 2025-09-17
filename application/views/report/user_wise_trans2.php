<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            User Wise Transactions
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) { ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                    <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    <?php $this->session->set_flashdata("error_msg", "");
                    } ?>
                    <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h4->Filter Panel</h4->
                </div>
                <div class="panel-body">
                    <?php echo form_open(); ?>
                    <div class="box-body">
                        <div class="col-sm-6">

                            <div class="form-group">
                                <label for="dates" class="col-sm-3 control-label ">Username:
                                    <span style="color:red;">*</span>
                                </label>
                                <div class="col-sm-9">
                                    <select name="user" id="user" class="form-control required">
                                        <option>All</option>
                                        <?php
                                        foreach ($users as $row) { ?>

                                            <option <?php if ($username == $row->users) { ?> selected="" <?php } ?> value="<?php echo htmlentities($row->users); ?>"><?php echo htmlentities($row->users); ?></option>

                                        <?php } ?>

                                    </select>
                                </div>
                            </div>
                        </div>


                    </div>



                    <div class="box-footer">
                        <div class="col-sm-4 btn-toolbar "></div>
                        <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                            <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                        </div>
                    </div>
                    <?php form_close(); ?>
                    <hr>
                </div>
            </div>
            <div class="box-body well">

                <div class="box box-primary col-sm-12 animated zoomIn">
                    <div class="box-header with-border">

                    </div><!-- /.box-header -->


                    <div class="panel panel-body well">

                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                        <div class="col-sm-12">

                            <table id="datatbl2" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">


                                <thead style="background-color: white;">

                                    <tr>

                                        <th>Type</th>
                                        <?php
                                        foreach ($users as $row) {
                                            echo '<th>' . htmlentities($row->users) . '</th>';
                                        } ?>



                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // echo '<pre>';
                                    // print_r($data);
                                    if (isset($data[0])) {
                                        $i = 0;
                                        $z = 0;
                                        $previous = "";
                                        $previousType = "";
                                        $previous2 = "";
                                        $lastId = 0;
                                        $i = 0;
                                        foreach ($transaction as $row) {
                                            $i++;
                                    ?>
                                            <tr>
                                                <td><?php echo htmlentities($row); ?></td>
                                                <?php
                                                foreach ($users as $row2) {
                                                    foreach ($data as $row3) {
                                                        if ($row2->users == $row3->username) {
                                                            if (htmlentities($row) == htmlentities($row3->Type)) {
                                                                echo '<td>' . htmlentities($row3->num_of_records) . '</td>';
                                                            }
                                                        } else {
                                                            continue;
                                                        }
                                                    }
                                                } ?>
                                                <td></td>
                                            </tr>
                                        <?php

                                        }
                                        ?>

                                        
                                    <?php

                                    }
                                    ?>


                                </tbody>
                            </table>
                        </div>

                    </div>


                    <script>
                        $(document).ready(function() {

                            $('#datatbl2_').dataTable({
                                //        paging: true,
                                "bFilter": true,
                                "ordering": false,
                                paging: false,
                                orderable: false,
                            });

                            $("input, textarea, select").click(
                                function() {
                                    //                                alert("hi");
                                    //                               alert ($(this).siblings('.validation_errors').html());
                                    $(this).siblings('.validation_errors').remove('');
                                    $(this).parent().siblings('.validation_errors').remove('');
                                }
                            );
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
                    </script>


                    <!--*************************end of creating your amazing application!********************-->
                </div><!-- /.box-body -->
                <div class="apnel-footer">
                    <!--Footer-->
                </div><!-- /.box-footer-->
            </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->