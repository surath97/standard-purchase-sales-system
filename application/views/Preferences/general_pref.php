<div class="content-wrapper" id="invoice2" style="min-height: 900px;">

    <section class="content-header header-no-top-padding">

        <form action="<?php echo base_url(); ?>Preference_control/saveGenaral" method="post" onsubmit="return Check_PostedDate_With_PeriodLockDate();">

        <div class="col-sm-12 no-padding header-new-parent" style="">
            <div class="col-sm-4 no-padding header-new-child">
                <h1  class='' style='margin-left: -2px;font-size:24px;margin-top:5px;'>
                <i class="fa fa-cogs"></i> General Preference
                </h1>
            </div>
            <div class="col-sm-8 header-new-child">
                <span class="pull-right">

                <button type="submit" class="btn btn-success btn-flat pull-right" style='border-radius:4px;' name="serial" value="serial"><i class="fa fa-save"></i> Save</button>
                </span>
            </div>
        </div>

    </section>

    <br /><br />

    <section class="content">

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
        <div class="col-sm-3">

            <nav class="nav-sidebar">

                <ul class="nav tabs">
                    <li class="<?php if ($serial != 'active') { echo 'active'; } ?>"><a href="#tab1" data-toggle="tab"><i class="fa fa-sliders"></i>&nbsp;&nbsp;&nbsp;Form Validations</a></li>
                    <li class="<?php if ($serial == 'active') { echo 'active';  } ?>"><a href="#tab2" data-toggle="tab"><i class="fa fa-key"></i>&nbsp;&nbsp;&nbsp;Form Serial Numbers</a></li>
                </ul>

            </nav>

        </div>

        <!-- tab content -->
        <div class="tab-content">

            <div class="tab-pane <?php if ($serial != 'active') { echo 'active';  } ?> text-style" id="tab1">

                <!--  <h2>Form Validations</h2>-->

                <div class="col-sm-9">

                    <div class="panel panel-primary " style="min-height: 255px;">
                        <div class="panel-body">



                            <div class="form-group col-sm-6">
                                <label class="label-control col-sm-12 row" style="font-weight:300;">Site Validation</label>
                                <label class="switch">
                                    <input type="checkbox" name="site_val" value="1" <?php if ($site_validation[0]->value == 1) {
                                                                                            echo "checked";
                                                                                        } ?> />
                                    <div class="slider round"></div>
                                </label>
                            </div>

                            <div class="form-group col-sm-6">
                                <label class="label-control col-sm-12 row" style="font-weight:300;">Account Number</label>
                                <label class="switch">
                                    <input type="checkbox" name="acc_val" value="1" <?php if ($acc_validation[0]->value == 1) {
                                                                                        echo "checked";
                                                                                    } ?> />
                                    <div class="slider round"></div>
                                </label>
                            </div>

                            <div class="form-group col-sm-6">
                                <label class="label-control col-sm-12 row" style="font-weight:300;">Serial Number Tracking</label>
                                <label class="switch">
                                    <input type="checkbox" name="serial_val" id="serial_val" value="1"  <?php if ($serialTracking[0]->status == 1) {echo "checked";} ?> />
                                    <div class="slider round"></div>
                                </label>
                            </div>

                            <div class="form-group col-sm-6">
                                <label class="label-control col-sm-12 row" style="font-weight:300;">Customer Code</label>
                                <label class="switch">
                                    <input type="checkbox" name="cus_code" value="1" <?php if ($cus_code[0]->value == 1) {
                                                                                            echo "checked";
                                                                                        } ?> />
                                    <div class="slider round"></div>
                                </label>
                            </div>


                            <div class="form-group col-sm-6">
                                <label class="label-control col-sm-12 row" style="font-weight:300;">Vendor Code</label>
                                <label class="switch">
                                    <input type="checkbox" name="ven_code" value="1" <?php if ($ven_code[0]->value == 1) {
                                                                                            echo "checked";
                                                                                        } ?> />
                                    <div class="slider round"></div>
                                </label>
                            </div>

                        </div>

                    </div>

                    <hr>

                </div>

                <hr>

            </div>

            <div class="tab-pane <?php if ($serial == 'active') { echo 'active'; } ?> text-style" id="tab2">

                <div class="col-sm-7">

                        <table class="table" style="width:100%">
                            <thead style="background:#FFF">
                                <tr>
                                    <th style="width: 300px;">Form Name</th>
                                    <th style="width: 150px;">Starting Index</th>
                                    <th style="width: 150px;">Serial Number</th>

                                </tr>

                            </thead>

                            <tbody>
                                <?php
                                $i  =   0;
                                foreach ($serialData as $row) { ?>

                                    <tr>
                                        <td><input type="hidden" class="form-control" name="form<?php echo $i; ?>" id="form<?php echo $i; ?>" value="<?php echo $row->form; ?>" /><?php echo $row->comment; ?></td>
                                        <td><input type="text" class="form-control" name="start<?php echo $i; ?>" id="start<?php echo $i; ?>" value="<?php echo $row->start; ?>" /></td>
                                        <td><input type="text" class="form-control" name="num<?php echo $i; ?>" id="num<?php echo $i; ?>" value="<?php echo $row->num; ?>" /></td>

                                    </tr>


                                <?php $i++;
                                } ?>

                            </tbody>
                        </table>

                        <div class="col-sm-12">


                        </div>

                        <input type="hidden" name="rowCount" id="rowCount" value="<?php echo count($serialData); ?>" />

                </div>

                <hr>

            </div>

            <div class="tab-pane <?php if ($serial != 'active') { echo 'active';  } ?> text-style" id="tab3">
                                <!--  -->
            </div>

        </div>

        <!-- <input type="hidden" name="posted_date" id="posted_date" value="<?php echo $posted_date; ?>"> -->

        </form>


        <div class="apnel-footer"></div>

    </section>

</div>

<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    .switch input {
        display: none;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        -webkit-transition: .4s;
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        -webkit-transition: .4s;
        transition: .4s;
    }

    input:checked+.slider {
        background-color: #21f39a;
    }

    input:focus+.slider {
        box-shadow: 0 0 1px #21f39a;
    }

    input:checked+.slider:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>

<style>
    #invoice2 {
        /* min-height: 1123px !important; */
        min-height: 1000px !important;
    }

    .blogShort {
        border-bottom: 1px solid #ddd;
    }

    .add {
        background: #333;
        padding: 10%;
        height: 300px;
    }

    .nav-sidebar {
        width: 100%;
        padding: 30px 0;
        border-right: 1px solid #ddd;
    }

    .nav-sidebar a {
        color: #333;
        -webkit-transition: all 0.08s linear;
        -moz-transition: all 0.08s linear;
        -o-transition: all 0.08s linear;
        transition: all 0.08s linear;
    }

    .nav-sidebar .active a {
        cursor: default;
        background-color: #0b56a8;
        color: #fff;
    }

    .nav-sidebar .active a:hover {
        background-color: rgba(90, 82, 82, 0.3);
    }

    .nav-sidebar .text-overflow a,
    .nav-sidebar .text-overflow .media-body {
        white-space: nowrap;
        overflow: hidden;
        -o-text-overflow: ellipsis;
        text-overflow: ellipsis;
    }

    .btn-blog {
        color: #ffffff;
        background-color: #E50000;
        border-color: #E50000;
        border-radius: 0;
        margin-bottom: 10px
    }

    .btn-blog:hover,
    .btn-blog:focus,
    .btn-blog:active,
    .btn-blog.active,
    .open .dropdown-toggle.btn-blog {
        color: white;
        background-color: #0b56a8;
        border-color: #0b56a8;
    }

    article h2 {
        color: #333333;
    }

    h2 {
        color: #0b56a8;
    }

    .margin10 {
        margin-bottom: 10px;
        margin-right: 10px;
    }

    .container .text-style {
        text-align: justify;
        line-height: 23px;
        margin: 0 13px 0 0;
        font-size: 19px;
    }
    .table {
    width: 100%;
    max-width: 100%;
    margin-bottom: 20px;
    margin-top: 15px;
    }
    table td {
        padding:0.5px !important
    }
    .col-sm-7 {
        width: 72%;
        background-color: white;
        margin-left: 20px;
    }
    .form-control {

        box-shadow: none;
        border-color: #d2d6de;
        border-radius: 4px !important;
    }
</style>

<script>

    // MHP 2022/06/04 Ja000568
    function Check_PostedDate_With_PeriodLockDate(){

        let posted_date = $("#posted_date").val();
        posted_date = new Date(posted_date+ " 00:00:00");

        let period_lock_date = $("#lock_from").val();
        period_lock_date = new Date(period_lock_date+ " 00:00:00");

        if(posted_date > period_lock_date){
            $("#errorModal").modal("show");
            return false;
        }else{

        }

    }

</script>

<!-- MHP 2022/06/04 Ja000568 -->
<div id="errorModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: center;">
                <p> Cannot set period lock prior to the last posted date .  </p>
            </div>
            <div class="modal-footer">
                <center>
                    <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
                </center>
            </div>
        </div>
    </div>
</div>

<!-- 2023/03/27 - Ja000833 -->
<script>

    function handleBudgetControlType(){
        if(document.getElementById('budget_control').checked){
            // console.log("hit t");
            // document.g/etElementById('budget_control_type').setAttribute("disabled","");
        }else{
            // console.log("hit f");
            // document.getElementById('budget_control_type').setAttribute("disabled","disabled");
        }
    }

</script>