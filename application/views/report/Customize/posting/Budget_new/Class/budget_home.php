<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Class Wise Budget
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




                <div class="col-sm-3 budget_img "></div>
                <div class="col-sm-8">
                    <h3 style="font-weight: 300;">Setup Class Budget</h3>
                    <form action="<?php echo base_url('Budget_con/submitForm');?>" method="post">
                        <div class="col-sm-4">
                        <div class="form-group">
                            <label class="label-control">Year</label>
                            <br/>
                            <input type="hidden" name="budget_type" id="budget_type" class="form-control" value="class" />

                            <input type="number" name="budget_year" id="budget_year" class="form-control" value="<?php echo date("Y");?>" />
                        </div>

                            <div class="form-group">
                                <label class="label-control">Month</label>
                                <br/>

                                <select class="form-control" name="month" id="month">
                                    <option value="January">January</option>
                                    <option value="February">February</option>
                                    <option value="March">March</option>
                                    <option value="April">April</option>
                                    <option value="May">May</option>
                                    <option value="June">June</option>
                                    <option value="July">July</option>
                                    <option value="August">August</option>
                                    <option value="September">September</option>
                                    <option value="October">October</option>
                                    <option value="November">November</option>
                                    <option value="December">December</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="label-control">Class</label>
                                <br/>

                                <select class="form-control" name="class" id="class" required>
                                    <option></option>
                                    <?php
                                        foreach($classList as $row){
                                            ?>
                                        <option value="<?php echo $row->className;?>"><?php echo $row->className;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>


                            <div class="form-group">
                                <label class="label-control">Choose budget account type</label>

                                <input type="radio" name="pnl" value="1" id="pnl" checked/> Profit and Loss Report<br/>
                              <!--  <input type="radio" name="bs" value="1" id="bs"/> Balance Sheet Report-->
                            </div>

                            <div class="form-group">
                                <br/>
                                <button type="submit" class="btn btn-primary btn-flat" name="submit" value="proceed"><i class="fa fa-save"></i> Create Budget</button>
                            </div>
                        </div>
                    </form>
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