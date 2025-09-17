<style>
    /*Checkboxes styles*/
    .checkb input[type="radio"] {
        display: none;
    }

    .checkb input[type="radio"]+label {
        display: block;
        position: relative;
        padding-left: 35px;
        margin-bottom: 20px;
        font: 14px/16px 'Source Sans Pro', Arial, sans-serif;
        color: #ddd;
        cursor: pointer;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    .checkb input[type="radio"]+label:last-child {
        margin-bottom: 0;
    }

    .checkb input[type="radio"]+label:before {
        content: '';
        display: block;
        width: 18px;
        height: 18px;
        border: 1px solid #021b26;
        position: absolute;
        left: 0;
        top: 0;
        opacity: .6;
        -webkit-transition: all .12s, border-color .08s;
        transition: all .12s, border-color .08s;
    }

    .checkb input[type="radio"]:checked+label:before {
        width: 10px;
        top: -5px;
        left: 5px;
        border-radius: 0;
        opacity: 1;
        border-top-color: transparent;
        border-left-color: transparent;
        -webkit-transform: rotate(45deg);
        transform: rotate(45deg);
    }

    .modal-dialog {
        overflow-y: initial !important
    }

    .modal-body {
        overflow-y: auto;
    }

    .select2-container--default {
        margin-left: 15px;
    }
    .table {
    width: 100%;
    max-width: 100%;
    margin-bottom: 20px;
    margin-top: 10px;
}
.box {
    position: relative;
    border-radius: 3px;
    background: #ffffff;
    border-top: 3px solid #d2d6de;
    margin-bottom: 20px;
    width: 98%;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    margin-top: 10px;
    margin-left: 10px;
}
/* .btn-toolbar { 
    margin-left: -5px;
    margin-top: -50px;
} */

.modal-dialog{
         overflow-y: initial !important
     }
    .modal-body{
        overflow-y: auto;
    }
    .panel{
        border-color: #337ab7;
        margin-top: 40px;
    }
    .col-sm-8{
        width: 66.3%;
    }
    .btn-flat{
        border-radius:4px !important;
    }
    .close {
    float: right;
    font-size: 21px;
    font-weight: 700;
    line-height: 1;
    color: #000;
    text-shadow: 0 1px 0 #fff;
    filter: alpha(opacity=20);
    opacity: .2;
    margin-top: 5px !important;
    margin-left: 10px;
}
.btn-toolbar {
    margin-left: -5px;
    margin-top: -50px;
}
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 28px;
    user-select: none;
    -webkit-user-select: none;
    height: 34px;
    margin-left: -15px;
    margin-right: 20px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 34px;
    position: absolute;
    top: 1px;
    right: 1px;
    width: 20px;
    left: 180px;
}
.select2-container--open .select2-dropdown--above {
    border-bottom: none;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    margin-left: -30px;
    width: 215px !important;
}
.select2-container--open .select2-dropdown--below {
    border-top: none;
    border-top-left-radius: 0;
    border-top-right-radius: 0;
    margin-left: -30px;
    width: 215px !important;
}
.form-control {
    border-radius: 4px !important;
    box-shadow: none;
    border-color: #d2d6de;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 28px;
    margin-left: -15px;
}
.modal-body {
    position: relative;
    padding: 15px;
    margin-top: -15px;
    overflow: hidden;
}
.control-label {
    text-align: left !important;
    margin-top: 10px;
    margin-bottom: 10px;
}
.col-sm-3 {
    width: 27%;
    margin-left: -76px;
}
.input-group {
    position: relative;
    display: table;
    border-collapse: separate;
    width: 46%;
}
.modal-content {
    border-radius: 0;
    border: 0;
    width: 97%;
}
.table1 {
    width: 98.%;
    margin-left: -6px;
}
.input-sm {
    height: 30px;
    padding: 5px 10px;
    font-size: 12px;
    line-height: 1.5;
    border-radius: 3px;
    margin-right: 5px;
}

</style>


<div class="content-wrapper">

    <section class="content-header" style="padding-top:10px;">
        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Setup User
            </h1>
        </div>

        <div class="col-md-6 pull-right no-padding" style="text-align: right">
        <form action="<?php echo base_url('Setup_user_control/assignPermission'); ?>" method="POST">
            <input type="button" style="float: right;border-radius:4px;" onclick="addNewUser()" value="Create user" id="hide" class="btn btn-success btn-flat">
            <label for="permbtn" style="margin: 0px 5px 2px 1px;float: right;border-radius:4px;" class="btn btn-success btn-flat"> Assign Permission</label>
        </div>
    </section>



    <section>


                <div class="box box-primary col-sm-12">
                <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                    ?>
                        <div class="alert alert-info information col-sm-12" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px;margin:10px 0;">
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
                        <div class="alert alert-warning information col-sm-12" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px;margin:10px 0;">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>


                            <div class="col-sm-1 pull-left hide">
                                <input type="submit" style="margin: 0px 5px 2px 1px;float: right;" value="Assign Permission" id='permbtn' class="btn btn-success btn-flat" />
                                <!--  <input type="button" onclick="addNewUser()" value="Create user" id="hide" class="btn btn-success pull-left btn-flat">
                                <input type="submit" style="margin: -54px 5px 2px 115px;" value="Assign Permission" class="btn btn-success  btn-flat" />-->
                            </div>

                            <div class="col-sm-12">
                                <table class="table table-bordered table-striped table-hover table-responsive ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th class='text-center' style='width:2%;'>Select</th>
                                            <th class='text-center'>Name</th>
                                            <th class='text-center'>User Type</th>
                                            <th class='text-center' style='width:2%;'>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($list)) {
                                            foreach ($list as $list_item) {
                                        ?>
                                                <tr>

                                                    <td class='text-center'> <input type="checkbox" name="user" value="<?php echo $list_item->id; ?>" /></td>
                                                    <td> <?php echo $list_item->userName; ?></td>
                                                    <td><?php echo $list_item->status; ?></td>
                                                    <td class="text-blue text-center">
                                                        <?php if ($list_item->active == "1") { ?>
                                                            <a type="button" href="<?php echo base_url('Setup_user_control/update_view') . '/' . $list_item->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                        <?php } else { ?>
                                                            <a type="button" href="<?php echo base_url('Setup_user_control/update_view') . '/' . $list_item->id; ?>">INACTIVE</a>
                                                        <?php } ?>

                                                    </td>


                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                        <!-- </div> -->
                    </form>
                </div>



                <!--*************************end of creating your amazing application!********************-->
            <!-- </div> -->
            <div class="apnel-footer">

            </div>
        <!-- </div> -->

    </section>



</div>
<script>
    function showstuff() {
        $('#hhh').removeClass('hide');
    }

    function getName() {
        var val = document.getElementById("n1");
        var val1 = document.getElementById("un");
        val1.value = val.value;
    }


    function addNewUser_OLD() {
        $('#userModal').modal('show');
    }

    // Ja000705
    function addNewUser(){
        $.ajax({
            url: "<?php echo base_url(); ?>Setup_user_control/checkMaxUserLimit",
            sync: false,
            type: 'POST',
            data: {},
            success: function (data) {

                if(data){
                    var data      =   JSON.parse(data);
                    if(data=="T"){
                        $('#userModal').modal('show');
                    }else if(data=="N"){
                        $('#WarningModal').modal('show');
                    }
                }

            }
        });

    }   

</script>

<div class="modal fade userModal  " tabindex="-1" data-backdrop="static" data-keyboard="false" id="userModal" role="dialog">
    <div class="modal-dialog modal-md">

        <div class="modal-content center ">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Create a User</h4>
                <div class="btn-toolbar">
                <form class="form-horizontal" action="<?php echo base_url("Setup_user_control/CreateUser"); ?>" method="POST">
                        <p style="color:red" id="errorvalidate"></p>
                        <input type="submit" value="Save & Close" name="Save&Close" class="btn btn-success pull-right" style="margin-left: 5px;
"/>
                        <input type="submit" value="Save & New" name="Save&New" class="btn btn-primary pull-right" onclick=" " style="margin: 0px 0px 0px 0px;" />
                    </div>
            </div>
            <div class="modal-body">
                
                    <!-- <div class="row" style="margin-left:40px;">  
                            <div class="form-group">
                                <div class="col-sm-3">
                                    <label for="name" class="control-label form-inline">Name</label>
                                </div>
                                <div class="input-group">
                                    <input class="form-control" style="margin-left:15px; width: 350px;" type="text" class="text box"   name="name" required  id="name"/>
                                </div>
                            </div>
                        </div>
                    -->

                    <!-- <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#createUser">Create User</a></li>
                            <li><a data-toggle="tab" href="#siteList">Site List</a></li>
                        </ul>
                        
                        <div class="box-body tab-content">
                            <div id="createUser" class="col-sm-12 tab-pane fade in active">
                                <div class="row" style="margin-left:40px;">
                                    <div class="form-group">
                                        <div class="col-sm-3">
                                            <label for="name" class="control-label form-inline">User Name</label>
                                        </div>
                                        <div class="input-group">
                                            <input class="form-control" style="margin-left:15px; width: 350px;" type="text" class="text box" name="uname" required id="uname" />
                                        </div>
                                    </div>
                                </div>

                                <div class="row" style="margin-left:40px;">
                                    <div class="form-group">
                                        <div class="col-sm-3">
                                            <label for="type" class="control-label form-inline">User Type</label>
                                        </div>
                                        <div class="input-group">
                                            <select class="form-control apprDiv" style="margin-left:15px;width:350px" name="usertype" required>
                                                <option value="admin">Admin</option>
                                                <option value="user">User</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="row" style="margin-left:40px;">
                                    <div class="form-group">
                                        <div class="col-sm-3">
                                            <label for="password" class="control-label form-inline">Password</label>
                                        </div>
                                        <div class="input-group">
                                            <input class="form-control" style="margin-left:15px; width: 350px;" type="password" class="text box" style="width:250px" name="npassword" required id="npassword" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-left:40px;">
                                    <div class="form-group">
                                        <div class="col-sm-3">
                                            <label for="cpassword" class="control-label form-inline">Password</label>
                                        </div>
                                        <div class="input-group">
                                            <input class="form-control" style="margin-left:15px; width: 350px;" type="password" class="text box" style="width:250px" name="cpassword" required id="cpassword" /><br><br>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="siteList" class="col-sm-12 tab-pane fade in ">
                                <div class="row" style="margin-left:40px;">
                                    <div class="form-group">
                                        <div class="col-sm-3">
                                            <label for="cpassword" class="control-label form-inline">sites</label>
                                        </div>
                                        <div class="input-group">

                                            <?php $i = 0;
                                            foreach ($sites as $site) { ?>

                                                <input type="checkbox" name="chk_sites<?php echo $i; ?>" value="chk_sites<?php echo $i; ?>"> <?php echo $site->siteName; ?><input type="hidden" name="checkSite<?php echo $i; ?>" value="<?php echo $site->siteName; ?>"><br>

                                            <?php $i++;
                                            } ?>
                                            <input class="form-control" type="hidden" value="<?php echo $i; ?>" class="text box" style="width:250px" name="checkBoxTblLength" required id="checkBoxTblLength" /><br><br>
                                        </div>
                                    </div>
                                </div>

                            </div>
                    </div> -->

                    <ul  class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#createUser">Create User</a></li>
                        <li ><a data-toggle="tab" href="#siteList">Site List</a></li>
                    </ul>

                    <div class="box-body tab-content">
                        <div id="createUser" class="col-sm-12 tab-pane fade in active">
                            <div class="row" style="margin-left:40px;">  
                                <div class="form-group" >
                                    <div class="col-sm-3" >
                                        <label for="name" class="control-label form-inline">User Name</label>
                                    </div>
                                    <div class="input-group">
                                        <input class="form-control" type="text" class="text box"  name="uname" required  id="uname"/> 
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="margin-left:40px;">  
                                <div class="form-group">
                                    <div class="col-sm-3">
                                        <label for="type" class="control-label form-inline">User Type</label>
                                    </div>
                                    <div class="input-group">
                                        <select class="text box form-control apprDiv" style="width: 100%;" name="usertype" required>
                                            <option value="admin">Admin</option>
                                            <option value="user">User</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="row" style="margin-left:40px;">  
                                <div class="form-group">
                                    <div class="col-sm-3">
                                        <label for="password" class="control-label form-inline">Password</label>
                                    </div>
                                    <div class="input-group">
                                        <input class="form-control"  type="password" class="text box"  name="npassword" required  id="npassword"/> 
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-left:40px;">  
                                <div class="form-group">
                                    <div class="col-sm-3">
                                        <label for="cpassword" class="control-label form-inline">Password</label>
                                    </div>
                                    <div class="input-group">
                                        <input class="form-control"  type="password" class="text box"  name="cpassword" required  id="cpassword"/><br><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="siteList" class="col-sm-12 tab-pane fade in ">
                            <div class="row" >  
                            <table id="datatbl2"  name="site_list" class="table table-bordered table-striped table-hover table-responsive table1 ">
                            <thead style="background-color: white; ">
                                <tr>
                                    <th class='text-center' style='width:5px !important'>select</th>
                                    <th class='text-center' style='width: 100%;'>site</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                            $i=0;
                                            foreach($sites as $site){
                                                $i++;?>
                                                <tr>
                                                <td class='text-center'> <input type="checkbox" name="chk_sites<?php echo $i; ?>" value="chk_sites<?php echo $i; ?>"> </td>
                                                <td  class='text-left' ><?php echo $site->siteName;?><input type="hidden" name="checkSite<?php echo $i;?>" value="<?php echo $site->siteName;?>"></td>
                                                <?php $i++; }?>
                                                    <input class="form-control"  type="hidden" value="<?php echo $i;?>" class="text box" style="width:250px" name="checkBoxTblLength" required  id="checkBoxTblLength"/>
                                            </tr>
                                            
                                </tbody>
                            </table>
                            </div>
                            
                        </div>
                    </div>

                    <!-- <div class="btn-toolbar">
                        <button type="submit" value="Save&Close" name="Save&Close" class="btn btn-warning pull-right" style="padding: 2x;">Save & Close</button>
                        <button type="submit" value="Save&New" name="Save&New" class="btn btn-success pull-right" onclick=" " style="margin: 0px 0px 0px 0px;">Save & New</button>
                    </div> -->

                </form>

            </div>

        </div>

    </div>

</div>

<script>
     $(document).ready(function(){
        $('#datatbl2').dataTable({
                    "oLanguage": {
                "sLengthMenu": "Show _MENU_sites"
            }
        });
    });
</script>

<div id="WarningModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">
        <!-- Modal content-->
        <div class="modal-content" style="width: 100%;">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <h4>Your Maximum user limit is exceeded</h4>
            </div>
            <div class="modal-footer">
                <center><button onclick="" data-dismiss="modal" class="btn btn-success">OK</button></center>
            </div>
        </div>
    </div>
</div>