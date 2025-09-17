<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Budget
        </h1>
    </section>

    <section class="content">
        <div class="box col-sm-12 row"  style="padding: 0px">


                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) { ?>
                        <h5 class=" box-title col-sm-11">
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        </h5>
                        <br>
                        <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                            <h5 class=" box-title col-sm-11">
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                            </h5>
                        <br>
                        <?php $this->session->set_flashdata("error_msg", "");
                    } ?>



                <div class="col-sm-12">
                    <h3 style="font-weight: 300;">Setup Budget Type</h3>
                    <br/>
                    <div class="col-sm-3 row">
                            <div class="small-box bg-blue">
                                <div class="inner">
                                    <h3><i class="fa fa-tasks"></i></h3>
                                    <p>Standard</p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-tasks"></i>
                                </div>
                                <a href="<?php echo base_url('Budget_con/standard_budget');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                    </div>
                    <div class="col-sm-3">
                            <div class="small-box bg-blue">
                                <div class="inner">
                                    <h3><i class="fa fa-filter"></i></h3>
                                    <p>Class Wise</p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-filter"></i>
                                </div>
                                <a href="<?php echo base_url('Budget_con/class_budget');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                    </div>
                    <div class="col-sm-3 row">
                            <div class="small-box bg-blue">
                                <div class="inner">
                                    <h3><i class="fa fa-code-fork"></i></h3>
                                    <p>Site Wise</p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-code-fork"></i>
                                </div>
                                <a href="<?php echo base_url('Budget_con/site_budget');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                    </div>
                </div>

            <div class="apnel-footer"></div>
        </div>
    </section>
</div>

<script>

    window.onload=function () {
        $("#month").val("<?php echo $financial_month;?>");
    }
</script>

<style>
    .budget_img{
        background: url('<?php echo base_url('assets/img/budget_home_1.jpg');?>');
        background-position-x: 0%;
        background-size: auto auto;
        width: 284px;
        height: 360px;
        background-size: cover;
        background-position-x: -20px;
    }
</style>