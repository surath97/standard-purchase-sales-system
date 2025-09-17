<div class="content-wrapper">
    <section class="content-header">
        <h1 style='margin-left:10px;'>
            <i class="fa  fa-list -alt fa-fw"></i>
            Approval Home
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
                    
                    <h3 style="font-weight: 300;">Approval List</h3>
                    <br/>

                    <div class="col-sm-3 row hide">
                        <div class="small-box bg-blue">
                            <div class="inner">
                                <h3><i class="fa fa-code-fork"></i></h3>
                                <p>Purchase Requestion</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-code-fork"></i>
                            </div>
                            <a href="<?php echo base_url('Approvals_controll/Purchase_requestion_approval');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-3 hide">
                        <div class="small-box bg-blue">
                            <div class="inner">
                                <h3><i class="fa fa-code-fork"></i></h3>
                                <p>Purchase Order</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-code-fork"></i>
                            </div>
                            <a href="<?php echo base_url('Approvals_controll/Purchase_order_approval');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-3 row" style="margin-right: 1px;">
                        <div class="small-box bg-blue">
                            <div class="inner">
                                <h3><i class="fa fa-code-fork"></i></h3>
                                <p>GRN</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-code-fork"></i>
                            </div>
                            <a href="<?php echo base_url('Approvals_controll/grn_Approve_sumary');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-3 row">
                        <div class="small-box bg-blue">
                            <div class="inner">
                                <h3><i class="fa fa-code-fork"></i></h3>
                                <p>Bill</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-code-fork"></i>
                            </div>
                            <a href="<?php echo base_url('Approvals_controll/Bill_Approve_sumary');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    
                    <div class="col-sm-3 row hide" style="margin-right: 1px;">
                        <div class="small-box bg-blue">
                            <div class="inner">
                                <h3><i class="fa fa-code-fork"></i></h3>
                                <p>Proforma Invoice</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-code-fork"></i>
                            </div>
                            <a href="<?php echo base_url('Approvals_controll/pi_Approve');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-sm-3" style="margin-right: 1px;">
                        <div class="small-box bg-blue">
                            <div class="inner">
                                <h3><i class="fa fa-code-fork"></i></h3>
                                <p>Sales Return</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-code-fork"></i>
                            </div>
                            <a href="<?php echo base_url('Approvals_controll/sales_rtn_approval');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-sm-3" style="padding-left: 0px;">
                        <div class="small-box bg-blue">
                            <div class="inner">
                                <h3><i class="fa fa-code-fork"></i></h3>
                                <p>Write Cheque</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-code-fork"></i>
                            </div>
                            <a href="<?php echo base_url('Approvals_controll/WriteCheques_Approve_sumary');?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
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
    .col-sm-12{
        margin-left:10px;
    }
</style>