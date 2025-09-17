<?php 
	/* ***********
	*
	* redesigned by MHP 2021/03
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

<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="col-sm-6 heading" style="">
            <h1>
                <i class="fa  fa-map-marker fa-fw"></i> Create Unit
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-6 col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="reset" class="btn btn-warning pull-right last "><i class="fa fa-eraser"></i> Reset</label>
                <label for="submit" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</label>
                <label for="save_new" class="btn btn-info pull-right "><i class="fa fa-arrow-circle-up"></i> Save & New</label>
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
       
        <div class="box-header with-border hidden">
            <h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>
        </div><!-- /.box-header -->

        <!-- form start -->
        <form class="form-horizontal validate-form" action="<?php echo base_url('Unit_list_controll/submitForm'); ?>" method="post">
            
            <div class="box box-primary col-sm-12">

                <div class="row">

                    <div class="col-sm-6">
                        <div class="form-group last">
                            <label for="Name" class="col-sm-4">Unit Name &nbsp;<span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="name" id="name" placeholder=" unit name" required="" onblur="checkUnitNameAlreda_exist()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('name'); ?>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="box-footer hidden">
                    <div class="col-sm-6 btn-toolbar">
                        <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                        <button type="reset" value="reset" id="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                        <button type="submit" value="submit" id="submit" name="submit" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                        <button type="submit" value="save_new" id="save_new" name="save_new" class="btn btn-info pull-right "><i class="fa fa-arrow-circle-up"></i> Save & new</button>
                    </div>
                </div>

                <!--<div class="box-footer">
                    <div class="col-sm-6 btn-toolbar">
                        <button type="submit" class="btn btn-default">Cancel</button>
                        <button type="submit" value="remove" name="remove" class="btn btn-warning pull-right btn-flat"><i class="fa fa-eraser"></i> Reset</button>

                        <button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>
                    </div>
                </div>-->

            </div>

        </form>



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
            function checkUnitNameAlreda_exist() {
                var unitName = document.getElementById('name').value;
                if (unitName != '') {
                    $.ajax({
                        url: '<?php echo base_url("Unit_list_controll/checkUnitNameAlreda_exist"); ?>',
                        type: 'POST',
                        data: {
                            "unitName": unitName,
                        },
                        success: function (data) {
                            if (data == 'Uname Not Exist') {
                                document.getElementById('errorMsg').innerHTML = '';
                            } else {
                                document.getElementById('errorMsg').innerHTML = 'This Unit Name Already Exst.';
                                document.getElementById('errorMsg').style.color = "Red";
                        // return false;
                            }
                        }
                    });
                } else {
                    document.getElementById('errorMsg').innerHTML = '';
                }
            }

        </script>
                
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->