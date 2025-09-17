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

    <section class="content-header">
        <div class="col-sm-6 heading" style="">
            <h1 style="">
                <i class="fa fa-bars fa-fw"></i> Update Rep
            </h1>
        </div>
        <div class="col-sm-6 master-form-buttons">
            <span class="pull-right">
                <label for="reset"  class="btn reset-btn new-btn pull-right last"><i class="fa fa-eraser"></i> Reset</label>
                <label for="delete" class="btn delete-btn new-btn pull-right "><i class="fa fa-trash"></i> Delete</label>
                <?php if($res[0]->active==1){?>
                <label for="inactive" class="btn inactive-btn pull-right"><i class="fa fa-ban"></i> Inactive</label>
                <?php } else {?>
                <label for="active" class="btn inactive-btn pull-right"><i class="fa fa-ban"></i> Active</label>
                <?php } ?>
                <label for="update"  class="btn update-btn new-btn  pull-right "><i class="fa fa-edit"></i> Update</label>
            </span>
        </div>
    </section>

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
        <?php
            $foringKey_error_msg = $this->session->flashdata('foringKey_error_msg');
            if (!empty($foringKey_error_msg)) {
                ?>
                <h5 class=" box-title col-sm-11">
                <div class="alert alert-danger information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                    <i class="fa fa-thumbs-o-down fa-fw"></i>
                    <?php echo $this->session->flashdata('foringKey_error_msg'); ?>
                </div>
                </h5>
                <?php
                $this->session->set_flashdata("foringKey_error_msg", "");
            }
        ?>
            
        <form class="form-horizontal validate-form" action="<?php echo base_url('Rep_list_control/submitForm'); ?>" method="post">
            
            <input type="hidden" value="<?php echo $res[0]->id; ?>" class="form-control"  name="id" id="id" placeholder="">
            <input type="hidden" value="<?php echo $res[0]->cusInitial;?>"  name="old_name" id="old_name">

            <div class="box box-primary col-sm-12">

                <div class="row">

                    <div class="col-sm-6">

                        <div class="form-group">
                            <label for="Site" class="col-sm-4">Rep Name &nbsp; <span style="color:red;" >*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" value="<?php echo $res[0]->cusName;?>" name="name" id="name" placeholder=" customer rep name"  onblur="genarateInitials();/*checkRepExisist()*/"  required="">
                                <span id="errorMsg_repName"></span>
                                    <?php echo form_error('name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="initials" class="col-sm-4">Rep Initials &nbsp; <span style="color:red;" >*</span> </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" value="<?php echo $res[0]->cusInitial2;?>" name="initials" id="initials" placeholder=" customer rep initials "  onblur="genarateInitials_onchange()">
                                <span id="errorMsg"></span>
                                <?php echo form_error('initials'); ?>
                            </div>
                        </div>
                        
                      

                        <?php
                            //if($this->uses_app){
                                ?>
                                <div class="form-group">
                                    <label for="repCode" class="col-sm-4">Rep Code &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="repCode"   id="repCode" value="<?php echo $res[0]->repCode;?>" placeholder=" Rep code" title="You cannot duplicate this code" />
                                        <?php echo form_error('repCode'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="repSite" class="col-sm-4">Rep Site &nbsp;</label>
                                    <div class="col-sm-8">
                                        <select class="form-control" name="sitelist" id="sitelist" >
                                           
                                            <?php
                                                foreach ($site as $row){
                                                    ?>
                                                    <option value="<?php echo $row->siteName;?>" <?php if($row->siteName==$res[0]->repSite){echo "selected";}?>><?php echo $row->siteName;?></option>

                                            <?php
                                                }
                                            ?>
                                        </select>
                                        <?php echo form_error('repSite'); ?>
                                    </div>
                                </div>
                                
                                <?php
                            //}
                        ?>

                    </div>

                    <div class="col-sm-6">
                    <div class="form-group">
                                    <label for="repSite" class="col-sm-4">Bank Account &nbsp;</label>
                                    <div class="col-sm-8">
                                        <select class="form-control" name="bankAcc" id="bankAcc" >
                                           
                                            <?php
                                                foreach ($banklist as $row){
                                                    ?>
                                                    <option value="<?php echo $row->subName2;?>" <?php if($row->subName2==$res[0]->repBank){echo "selected";}?>><?php echo $row->subName2;?></option>

                                            <?php
                                                }
                                            ?>
                                        </select>
                                        <?php echo form_error('repSite'); ?>
                                    </div>
                                </div>
                    <div class="form-group">
                            <label for="repType" class="col-sm-4">Rep Type &nbsp;</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" value="<?php echo $res[0]->cusType;?>" name="repType" id="repType" placeholder=" customer rep type">
                                <?php echo form_error('repType'); ?>
                            </div>
                        </div>

                        <div class="form-group last">
                            <label for="repType" class="col-sm-4">Employee Name &nbsp;</label>
                            <div class="col-sm-8">
                            <select name="empName"  class="form-control"  >
                                    <option></option> 
                                   <?php foreach($emplist as $list) {?>
                                    <option value="<?php echo $list->empName;?>" <?php if($res[0]->empName ==  $list->empName) {echo 'selected';}?>><?php echo $list->empName;?></option>
                                    <?php } ?>
                                </select>
                                <?php echo form_error('empName'); ?>
                            </div>
                        </div>

                    </div>

                </div><!-- /.box-body -->


                <div class="box-footer hidden hide">
                    <div class="col-sm-0 btn-toolbar"></div>
                    <div class="col-sm-6 btn-toolbar">
                        <!--<button type="submit" class="btn btn-default">Cancel</button>-->
                        <button type="reset" id="reset" value="reset" name="refresh" class="btn btn-warning pull-right btn-flat" onclick="change_MF_no();"><i class="fa fa-refresh"></i> Reset </button>
                        <button type="submit" id="inactive" value="inactive" name="inactive" class="btn btn-warning pull-right btn-flat" onclick=""><i class="fa fa-refresh"></i> Inactive </button>
                        <button type="submit" id="active" value="active" name="active" class="btn btn-warning pull-right btn-flat" onclick=""><i class="fa fa-refresh"></i> Active </button>
                        <button type="submit" id="delete" value="remove" name="remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Remove</button>
                        <button type="submit" id="update" value="update" name="update" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
                        <!--<button type="submit" value="submit" name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Submit</button>-->
                    </div>
                </div>

            </div><!-- /.box-footer -->

        </form>

        <script>
            $(document).ready(function () {
                $("input, textarea, select").click(
                        function () {
                            $(this).siblings('.validation_errors').remove('');
                            $(this).parent().siblings('.validation_errors').remove('');
                        }
                );
            });

            //                    function load_this_area(this_element) {
            //                        //                    var id_areaList = $(this_element).closest('tr').find("td:first").html();
            //                        var id_areaList = $(this_element).closest('tr').find(':nth-child(1)').html();
            //                        var name = $(this_element).closest('tr').find(':nth-child(2)').html();
            //                        var description = $(this_element).closest('tr').find(':nth-child(3)').html();
            //                        var status = $(this_element).closest('tr').find(':nth-child(4)').html();
            //                        //                    alert (id_areaList +' - '+ name+' - '+description +' - '+status );
            //
            //                        $('#id_areaList').val(id_areaList);
            //                        $('#name').val(name);
            //                        $('#description').val(description);
            //                    }
            function genarateInitials_onchange() {
                var initial = document.getElementById('initials').value;
                if (initial != '') {
                    $.ajax({
                        url: '<?php echo base_url("Rep_list_control/checkRepInitialsAlreda_exist"); ?>',
                        type: 'POST',
                        data: {
                            "initials": initial,
                    //                                    "rep": rep,
                        },
                        success: function (data) {
                    //                                    alert(data);
                            if (data == 'cusInitial_Not_Exist') {
                                document.getElementById('errorMsg').innerHTML = '';
                            } else {
                    //                                        document.getElementById('errorMsg').innerHTML = 'This Rep Initials ' + initial + ' Already Exst.';
                    //                                        document.getElementById('errorMsg').style.color = "Red";
                    //                                        document.getElementById("save_new").disabled = true;
                    //                                        document.getElementById("submit").disabled = true;
                            }
                        }
                    });
                }
            }

            function genarateInitials() {
                var rep = document.getElementById('name').value;
                //--------------------------------------------- this create initials
                var abbr = '';
                if (rep != '') {
                    rep = rep.split(' ');
                    for (var i = 0; i < rep.length; i++) {
                        abbr += rep[i].substr(0, 1);
                }
                    var initials = abbr.toUpperCase();
                    document.getElementById('initials').value = initials;
                    //---------------------------------------------
                    $.ajax({
                        url: '<?php echo base_url("Rep_list_control/checkRepInitialsAlreda_exist"); ?>',
                        type: 'POST',
                        data: {
                            "initials": initials,
                        //                                    "rep": rep,
                        },
                        success: function (data) {
                        //                                    alert(data);
                            if (data == 'cusInitial_Not_Exist') {
                                document.getElementById('errorMsg').innerHTML = '';
                            } else {
                        //                                        document.getElementById('errorMsg').innerHTML = 'This Rep Initials ' + initials + ' Already Exst.';
                        //                                        document.getElementById('errorMsg').style.color = "Red";
                        //                                         document.getElementById("save_new").disabled = true;
                        //                                        document.getElementById("submit").disabled = true;
                            }
                        }
                    });
                }
            }
                //                    function checkRepExisist() {
                //                        var repName = document.getElementById('name').value;
                //                        if (repName != '') {
                //                            $.ajax({
                //                                url: '<?php // echo base_url("Rep_list_control/checkRepExisist"); ?>',
                //                                type: 'POST',
                //                                data: {
                //                                    "repName": repName,
                //                                },
                //                                success: function (data) {
                ////                                     var json_value = JSON.parse(data);
                ////                                    alert(data);
                ////                                    return ;
                //                                    if (data == 'cusName_Not_Exist') {
                //                                        document.getElementById('errorMsg').innerHTML = '';
                //                                    } else {
                ////                                        alert('run else part');
                //
                //                                        document.getElementById('errorMsg_repName').innerHTML = 'This Rep Name ' + repName + ' Already Exst.';
                //                                        document.getElementById('errorMsg_repName').style.color = "Red";
                //                                         document.getElementById("save_new").disabled = true;
                //                                        document.getElementById("submit").disabled = true;
                //                                    }
                                                    // genarateInitials();
                //                                }
                //                            });
                //                        } else {
                //                            document.getElementById('errorMsg_repName').innerHTML = '';
                //                        }
                //                    }
        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->