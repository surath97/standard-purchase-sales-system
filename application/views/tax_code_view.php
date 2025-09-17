<?php 
	/* ***********
	*
	* redesigned by MHP 2021/02
	*
	************* */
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
    .form-group-sm .form-control, .form-group .form-control, .form-control {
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
<!--//By Lahiru Attanayaka.
//23-02-2016 -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- content header -->
    <section class="content-header">

        <div class="col-sm-6 heading">
            <h1 style="">
                <i class="fa  fa-bars fa-fw"></i>Create Tax Code
            </h1>
        </div>

        <div class="col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="remove"  class="btn btn-warning pull-right last"><i class="fa fa-eraser"></i> Reset</label>
                <label for="sv_c" class="btn btn-success pull-right"><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
                <label for="sv_nw"  class="btn btn-info pull-right"><i class="fa fa-arrow-circle-up"></i> Save & New</label>
            </span>
        </div>

    </section>
    <!-- /content header -->

    <!-- Main content -->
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
        <form class="form-horizontal validate-form" action="<?php echo base_url('Tax_code_con/addnewTaxcode'); ?>" method="post">
        <? /* php echo form_open('Tax_code_con/addnewTaxcode');  */?> 

            <div class="box box-primary col-sm-12">

                <div class="col-sm-6 p-0">

                    <div class="row col-sm-12">

                        <div class="form-group">
                            <label for="code" class="col-sm-4">Sales Tax Code&nbsp;<span style="color: red;">*</span></label>
                            <div class="col-sm-8">
                                <select class="form-control" required="" name="code">
                                    <option ></option>
                                    <option value="VAT">VAT</option>
                                    <option value="NBT">SSCL</option>
                                </select>
                            </div>

                                <!--                                        <input type="text" name="code" list="codelist" class="form-control" required> 
                                    <datalist id="codelist">
                                        <option value="VAT">
                                        <option value="NBT">
                                    </datalist>-->
                        </div>
                        
                        <div class="form-group">
                            <label for="rate" class="col-sm-4 ">Rate&nbsp;<span style="color: red;">*</span></label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <input type="text" onkeydown="return numberOnly();" name="rate" id="rate" class="form-control" required>
                                    <div class="input-group-addon">%</div>
                                </div>
                                <?php echo form_error('rate'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description" class="col-sm-4">Description&nbsp;<span style="color: red;">*</span></label>
                            <div class="col-sm-8">
                                <textarea  name="desc" class="form-control" placeholder="Description" required ></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description" class="col-sm-4">Tax Method</label>
                            <div class="col-sm-8 ">
                                <input type="radio" name="taxable" class="radio-inline" value="true" checked="checked">   Taxable   
                                <input type="radio" name="taxable" class="radio-inline" value="false">   Non-Taxable
                            </div>
                        </div>

                        <div class="flex-columns hide hidden" >
                            <div class=" modal-footer">
                                <div class="col-sm-11">

                                    <button type="submit" id="sv_c" value="submit" name="submit" class="btn btn-success  "><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                    <button type="reset" id="remove" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                                    <button type="submit" id="sv_nw" value="save_new" name="save_new" class="btn btn-info pull-right "><i class="fa fa-arrow-circle-up"></i> Save & new</button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>


                    </div>

                </div>

            </div>

        </form>

        <script>

            // Numeric only control handler
            $("#rate").keydown(function (e) {
                var key = e.charCode || e.keyCode || 0;
                // allow backspace, tab, delete, enter, arrows, numbers and keypad numbers ONLY
                // home, end, period, and numpad decimal
                return (
                    key == 8 ||
                    key == 9 ||
                    key == 13 ||
                    key == 46 ||
                    key == 110 ||
                    key == 190 ||
                    (key >= 35 && key <= 40) ||
                    (key >= 48 && key <= 57) ||
                    (key >= 96 && key <= 105));
            });

        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->