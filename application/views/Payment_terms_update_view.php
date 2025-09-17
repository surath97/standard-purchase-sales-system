<?php
    /*
    *
    * Redesigned by : MHP (2021/03)
    *
    */
?>

<style>
	.hidden{
		display:none;
	}
	.show{
		visibility: visible;
	}
    .right-align{
        text-align: right;
    }
    .content-header{
        padding : 0 15px;
    }

    .content-header .heading , .content-header .master-list-buttons{
        margin : 0px;
        padding: 0px;
    }
    .content-header .heading h1{
        font-size : 24px;
        margin : 0;
        padding-top: 15px;
    }
    .content-header .master-form-buttons{
        padding-right : 0px;
    }

    .content-header .master-form-buttons label{
        height : auto;
        margin : 10px 3px 10px 0;
    }
    .content-header .master-form-buttons label.last{
        height : auto;
        margin : 10px 0px 10px 0;
    }

    .content .box{
        padding : 20px 20px;
        margin : 0;
    }
    .card-left{padding-right:10px;}
    .card-right{padding-left:10px;}
    .content table thead{
        background-color: white;
    }
    .panel .panel-heading{
        font-weight: bold;
    }
    .form-group-sm{
        margin-bottom : 5px;
    }
    .form-group{
        margin-bottom : 15px;
    }
    textarea.form-control{
		font-size: 14px !important;
        padding : 5px 8px !important;
        border-radius : 4px !important;
	}
    .form-group-sm .form-control, .form-group .form-control, .form-control  {
        font-size: 14px !important;
        padding : 5px 8px !important;
        border-radius : 4px !important;
    }
    .form-group.last{
        margin-bottom : 6px;
    }
    label {
        display: inline-block;
        max-width: 100%;
        margin: 0;
        font-weight: 700;
    }
    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single{
        padding:5px 8px;
        border: 1px solid #d2d6de;
        border-radius : 4px;
        height:34px;
    }
    .select2-selection__arrow{
        height:34px !important; 
    }
    .select2-container .select2-selection--single .select2-selection__rendered{
        padding-left : 0;
    }
	.select2-container--default .select2-selection--single .select2-selection__rendered{
		line-height: 34px;
	}
    .select2-container{
        width : 100%!important;
    }
    .has-feedback label ~ .form-control-feedback {
        top: 20px;
    }
    .p-0{padding:0 !important;}
    .m-0{margin:0 !important;}
	.margin-right{
		margin-right:5px !important;
	}
    label{margin-top : 5px;}

    .btn{
        border-radius : 4px;
    }
    .master-form-buttons::after {
        content: "";
        display: block;
        clear: both;
    }
</style>

<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="col-sm-6 heading" style="">
            <h1>
                <i class="fa  fa-map-marker fa-fw"></i> Update Payment Term
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="reset"
                    class="btn pull-right btn-warning last" ><i class="fa fa-arrow-circle-up"></i> Reset
                </label>
                <label for="btnSaveterms_frm_delete" 
                        class="btn btn-danger pull-right " ><i class="fa fa-eraser"></i> Delete
                </label>
                <label for="btnSaveterms_frm" 
                        class="btn bg-purple pull-right" ><i class="fa fa-edit"></i> Update
                </label>
            </span>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">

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

        <form class="form-horizontal validate-form" action="<?php echo base_url('Payment_terms_con/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">

            <input type="hidden" name="termID" id="" value="<?PHP echo $list[0]->id;?>">
                        
            <div class="box box-primary col-sm-12">

                <div class="row">

                    <div class="col-sm-6">

                        <div class="form-group">
                            <label for="txtterms_frm" class="col-sm-3">Terms&nbsp;</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control" name="txtterms_frm" id="txtterms_frm" value="<?PHP echo $list[0]->terms;?>">
                                <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                            </div>
                        </div>

                        <div class="form-group last">
                            <label for="txtNetDu_frm" class="col-sm-3">Net Due In&nbsp;</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control" name="txtNetDu_frm" id="txtNetDu_frm" value="<?PHP echo $list[0]->S_NetDue;?>">
                            </div>
                            <label class="col-sm-2">days</label>
                        </div>

                        <div class="form-group hide">
                            <label for="txtDisc_prsnt_frm" class="col-sm-3">Discount Percentage is&nbsp;</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control" name="txtDisc_prsnt_frm"
                                        id="txtDisc_prsnt_frm" value="<?PHP echo $list[0]->S_Discount;?>">
                            </div>
                        </div>

                        <div class="form-group hide">
                            <label for="txtDisc_paid_frm" class="col-sm-3">Discount if paid within&nbsp;</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control col-sm-8" name="txtDisc_paid_frm"
                                        id="txtDisc_paid_frm" value="<?PHP echo $list[0]->S_Paid_Days;?>">
                                <label for="termsDetails_frm" id="termsDetails_frm" class="col-sm- control-label">
                                    &nbsp;</label>
                            </div>
                            <label class="col-sm-3">days</label>
                        </div>

                    </div>

                    <div class="flex-columns hidden">
                        <div class=" modal-footer">
                            <!--<div class="navbar-header">-->
                            <div class="col-sm-11">
                                <button type="submit" id="btnSaveterms_frm" name="update" value="update"
                                        class="btn bg-purple" ><i class="fa fa-edit"></i> Update
                                </button>
                                <button type="submit" id="btnSaveterms_frm_delete" name="delete" value="delete"
                                        class="btn btn-danger" ><i class="fa fa-eraser"></i> Delete
                                </button>
                                <button type="reset" id="reset" class="btn btn-warning " ><i class="fa fa-arrow-circle-up"></i> Reset </button>
                                <!--                                </div>-->
                            </div>
                        </div>
                    </div>

                </div>

            </div> 

        </form>
                
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->