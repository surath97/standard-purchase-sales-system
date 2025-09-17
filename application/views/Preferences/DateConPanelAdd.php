<style>
table td {
    padding:0.5px !important
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 28px;
    text-align: right;
}
.box {
    position: relative;
    border-radius: 3px;
    background: #ffffff;
    border-top: 3px solid #d2d6de;
    margin-bottom: 20px;
    width: 98%;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    margin-left: 10px;
}
</style>
<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!-- <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            Date Control Panel
            <small>it all starts here</small>
        </h1>
    </section> -->
    <section class="content-header header-no-top-padding">

<div class="col-sm-12 no-padding header-new-parent" style="">
    <div class="col-sm-4 no-padding header-new-child">
        <h1  class='' style='margin-left: -2px;font-size:24px;margin-top:5px;'>
        <i class="fa fa-bars"></i>
            Date Control Panel
            <small>it all starts here</small>
        </h1>
    </div>
    <div class="col-sm-8 header-new-child">
        <span class="pull-right">
        <form action="<?php echo base_url('Preference_control/submitForm'); ?>" method="POST">
        <button type="submit" value="DateControl" name="submit" class="btn btn-success pull-right " style='margin-right: -13px;'><i class="fa fa-arrow-circle-up"></i> Submit</button>
        </span>
    </div>
</div>

</section>

    <!-- Main content -->
    <section >

        <!-- Default box -->
        <!-- <div class="box"> -->
            <!-- <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                    ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                    <?php
                        $this->session->set_flashdata("success_msg", "");
                    }
                    ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) {
                    ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>
                    <i class="fa  fa-map-marker fa-fw"></i> Area List
                    <br>
                </h5>

            </div> -->
            <div class="box-body1 well1">

                <div class="box box-primary col-sm-12">

                 
                        <div class="panel panel-body well1">
                            <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->
                            <div class="col-sm-12">
                                <table class="table table-bordered table-striped table-hover table-responsive " id="DateContbl">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th style="width: 10px;text-align: center;"><input id="allcheckok" name="allcheckok" onclick="AllCheck();" type="checkbox"></th>
                                            <th style="width:300px;text-align:center;">Forms</th>
                                            <th style="width:200px;text-align:center;">Back Date</th>
                                            <th style="width:200px;text-align:center;">Forward Date</th>
                                          

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($form_names) && empty($DCDetails)) {
                                            $rowID = 0;
                                            foreach ($form_names as $list_item) {
                                        ?>
                                            <tr>
                                                <td style="text-align: center;">
                                                    <input type="checkbox" style="width: 100%;" name=" ckbx<?php echo $rowID ?>" id="ckbx<?php echo $rowID ?>">
                                                    <input type="hidden" name="serial<?php echo $rowID ?>" id="serial<?php echo $rowID ?><?php echo $rowID ?>" value="<?php echo '-1'; ?>">
                                                </td>

                                                <td>
                                                    <input type="hidden" name="formN<?php echo $rowID ?>" id="formN<?php echo $rowID ?>" value="<?php echo $list_item; ?>">
                                                    <?php echo $list_item; ?>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="backDate<?php echo $rowID ?>" id="backDate<?php echo $rowID ?>" style="width: 100%;">
                                                        <?PHP foreach ($numbers as $number) { ?>
                                                            <option value="<?PHP echo $number ?>"><?PHP echo $number ?></option>
                                                        <?PHP } ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="forwardDate<?php echo $rowID ?>" id="forwardDate<?php echo $rowID ?>">
                                                        <?PHP foreach ($numbers as $number) { ?>
                                                            <option value="<?PHP echo $number ?>"><?PHP echo $number ?></option>
                                                        <?PHP } ?>
                                                    </select>
                                                </td>
                                            </tr>
                                            <?php
                                                $rowID++;
                                            }
                                        } else if (!empty($DCDetails)) {
                                            $rowID = 0;
                                            foreach ($DCDetails as $list_item) {
                                            ?>
                                                <tr>
                                                <td style="text-align: center;">
                                                        <input type="checkbox" name="ckbx<?php echo $rowID ?>" id="ckbx<?php echo $rowID ?>" <?PHP if ($list_item->isCheckckb == '1') echo 'checked'; ?>>
                                                        <input type="hidden" name="serial<?php echo $rowID ?>" id="serial<?php echo $rowID ?><?php echo $rowID ?>" value="<?php echo $list_item->id; ?>">
                                                    </td>

                                                    <td>
                                                        <input type="hidden" name="formN<?php echo $rowID ?>" id="formN<?php echo $rowID ?>" value="<?php echo $list_item->form; ?>">
                                                        <?php echo $list_item->form; ?>
                                                    </td>
                                                    <td>
                                                        <select class="form-control" style="width: 100%;" name=" backDate<?php echo $rowID ?>" id="backDate<?php echo $rowID ?>">
                                                            <?PHP foreach ($numbers as $number) { ?>
                                                                <option value="<?PHP echo $number ?>" <?PHP if ($number == $list_item->backDate) echo 'selected'; ?>><?PHP echo $number ?></option>
                                                            <?PHP } ?>
                                                        </select>
                                                        <!--                                                    <div class=" input-group">-->
                                                        <!--                                                        <input type="number" class="form-control" name="backDate--><?php //echo $rowID 
                                                                                                                                                                                ?>
                                                        <!--" id="backDate--><?php //echo $rowID 
                                                                                ?>
                                                        <!--">-->
                                                        <!--                                                    </div>-->
                                                    </td>
                                                    <td>
                                                        <select class="form-control" style="width: 100%;" name=" forwardDate<?php echo $rowID ?>" id="forwardDate<?php echo $rowID ?>">
                                                            <?PHP foreach ($numbers as $number) { ?>
                                                                <option value="<?PHP echo $number ?>" <?PHP if ($number == $list_item->forwardDate) echo 'selected'; ?>><?PHP echo $number ?></option>
                                                            <?PHP } ?>
                                                        </select>
                                                        <!--                                                    <input type="number" class="form-control" name="forwardDate--><?php //echo $rowID 
                                                                                                                                                                                ?>
                                                        <!--" id="forwardDate--><?php //echo $rowID 
                                                                                ?>
                                                        <!--">-->
                                                    </td>
                                                  

                                                </tr>
                                        <?php
                                                $rowID++;
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                               
                            </div>
                            <input type="hidden" value="<?php echo count($DCDetails); ?>" id="table_size" name="table_size">

                        </div>
                    </form>
                </div>



                <!--*************************end of creating your amazing application!********************-->
            </div>
            <div class="apnel-footer">

            </div>
        <!-- </div> -->

    </section>



</div>
<!--</form>-->
<script>
    function AllCheck() {
        var tableSize = $('#DateContbl tbody tr').length;
        if (document.getElementById("allcheckok").checked == true) {
            for (var i = 0; i < tableSize; i++) {
                document.getElementById("ckbx" + i).checked = true;
            }

        } else {
            for (i = 0; i < tableSize; i++) {
                document.getElementById("ckbx" + i).checked = false;
            }


        }

    }
</script>