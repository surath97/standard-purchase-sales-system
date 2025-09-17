<style>

.panel-primary {
    border-color: #337ab7;
    margin-top: 50px;
}
.col-md-4 {
    width: 33.33333333%;
    margin-left: 11px;
    margin-top: 10px;
    background-color:white;
}
.col-sm-3 {
    width: 29%;
}
.col-sm-7 {
    width: 100%;
    margin-top: -30px;
}
.col-sm-6 {
    width: 50%;
    margin-top: 10px;
}
.panel-primary {
    border-color: #337ab7;
    margin-top: 45px;
    margin-left: 10px;
    width: 98%;
}
.btn.btn-flat {
    border-radius: 4px;
    box-shadow: none;
    border-width: 1px;
}
.col-sm-12 {
    width: 126%;
    margin-bottom:10px;

}
div.dataTables_filter {
    text-align: right;
    margin-right: -210px;
}
table.dataTable {
    clear: both;
    margin-top: 6px !important;
    margin-bottom: 6px !important;
    max-width: 96% !important;
}
.nav-tabs {
    border-bottom: 1px solid #ddd;
    width: 489% !important;
    margin-top: 10px;
    margin-left: 10px;
    margin-bottom: 10px;
}
.pagination {
    display: inline-block;
    border-radius: 4px;
    margin-right: -234px !important;
}
</style>


<!-- Content Wrapper. Contains page content -->


<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-map-marker fa-fw"></i>
        Update User  
      </h1>
    </div>
  
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
    <form class="form-horizontal"  action="<?php echo base_url('Setup_user_control/submitForm') ?>" method="POST">
        <button style="margin-right: 1px;" type="button" onclick="pwModel();" value="changePw" id="changePw" name="changePw" class="btn bg-yellow pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Change Password</button>
        <button style="margin-left:5px;margin-right:5px;" type="submit" value="edit" name="edit" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>

         <!-- Ja000705 -->
        <?php if($list[0]->active==1){?>
            <button style="" type="submit" value="Remove" name="Remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Inactive</button>
        <?php } else if($list[0]->active==0) { ?>
            <button style="" type="submit" value="active" name="active" class="btn btn-danger pull-right btn-flat"><i class="fa fa-pencil"></i> Active</button>
        <?php } ?>

    </div>
  </section>
    <!-- Main content -->
    <section   >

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


                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div> -->
            <div class="panel panel-primary">
            <input type="hidden" value="<?php // echo $res[0]->id; ?>" class="form-control" name="id" id="id" placeholder=" ">

                  


                        <div class="col-md-12" style='background-color:white;'>
                            <div   style=" width: 250px; " name="div1" id="hhh" >
                                
                                    <ul  class="nav nav-tabs">
                                        <li class="active"><a data-toggle="tab" href="#updateUser">Update User</a></li>
                                        <li ><a data-toggle="tab" href="#siteList">Site List</a></li>

                                    </ul>

                                    <div class="tab-content" style='width: 1000px;'>
                                        <div id="updateUser" class="col-sm-12 tab-pane fade in active" style='margin-left: 10px;margin-bottom: 10px;'>


                                            <input class="form-control" type="hidden" class="text box" style="width:250px" name="id" required value="<?php echo $list[0]->id; ?>"  id="n1" /><br><br>
                                            <!--                                        
                                                                                    <lable>Name</lable>
                                                                                    <input class="form-control" type="text" class="text box" style="width:250px" name="name1" required value="<?php echo $list[0]->name; ?>"  id="n1" /><br><br>-->
                                                <div class="row">
                                                    <div class="col-sm-3" style='width:100px;'>
                                                        <lable class="control-label form-inline">User Name</lable></div>
                                                    <div class="col-sm-4">
                                                        <input class="form-control" type="text" disabled="" readonly="" class="text box" style="width:250px;margin-top: -10px;border-radius: 4px !important;" name="username1" required value="<?php echo $list[0]->userName; ?>" id="un" /><br></div>
                                                </div>
                                                        <input class="form-control" type="hidden" readonly="" class="text box" style="width:250px" name="uname" required value="<?php echo $list[0]->userName; ?>" id="uname" />
                                                
                                                
                                                <div class="row">
                                                    <div class="col-sm-3" style='width: 100px;' >
                                                        <lable class="control-label form-inline" >User Type</lable>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <select class="text box form-control apprDiv"  style="width:250px;margin-top: -10px;border-radius: 4px !important;margin-left: -40px;" name="usertype1" required>
                                                                <!--  <option value="--><?php //echo $list[0]->status; ?><!--">--><?php //echo $list[0]->status; ?><!--</option>-->
                                                                <option value="admin" <?php if($list[0]->status=='admin'){echo 'selected';}?> >Admin</option>
                                                                <option value="user" <?php if($list[0]->status=='user'){echo 'selected';}?> >User</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                

                                                <br>
                                            
                                            
                                        </div>



                                        <div id="siteList" class="col-md-12  tab-pane fade in "  style='margin-left: 10px;margin-bottom: 10px;'>
                                        
                                        <table id="datatbl2"  name="site_list" class="table table-bordered table-striped table-hover table-responsive  ">
                                            <thead>
                                                <tr>
                                                    <th class='text-center' style='width: 1%;'>select</th>
                                                    <th class='text-center' style='width:100% !important'>site</th>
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
                                    <!-- <div class="row" style="margin-top: 20px;">
                                        <div class="col-sm-12">
                                        <br/>
                                        
                                            < <button style="margin: 0px 5px;" type="button" onclick="pwModel();" value="changePw" id="changePw" name="changePw" class="btn bg-yellow pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Change Password</button>
                                        <button style="margin: 0px 5px;" type="submit" value="edit" name="edit" class="btn bg-purple pull-right btn-flat"><i class="fa fa-pencil-square-o"></i> Update</button>
                                        <button style="margin: 0px 5px;" type="submit" value="Remove" name="Remove" class="btn btn-danger pull-right btn-flat"><i class="fa fa-eraser"></i> Inactive</button> 
                                        </div>
                                        </div> -->
                                </form>
                        </div>
                        <div class="col-md-8"></div>
            </div>
                        <script>
                         
                            function pwModel(){
                                $('#changePwModel').modal('show');
                            }    

                            $(document).ready(function(){
                                $('#datatbl2').dataTable({
                                    // "info": false,
                                    // "searching" : false,
                                        "oLanguage": {
                                            "sLengthMenu": "Show _MENU_sites"
                                            
                                        }
                                    });
                            });

                            function savePwPopup(btnType) {
                            
                                var username = document.getElementById("un").value;// this is txtSite textbox value. 
                                var prepassword1 = document.getElementById("prepassword1").value;// this is txtSite textbox value. 
                                var password1 = document.getElementById("password1").value;//  
                                var cpassword1 = document.getElementById("cpassword1").value;// . 
                            
                                $.ajax({
                                    url: "<?php echo base_url("Setup_user_control/savePwPopup"); ?>",
                                    type: 'POST',
                                    data: {
                                        "username": username,
                                        "prepassword1": prepassword1,
                                        "password1": password1,
                                        "cpassword1": cpassword1,
                                    },
                                    success: function (data) {
                                        if (data == 'notexist') {
                                            document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Previous Password Not Mached!</span>';
                                            document.getElementById('lblsiteDetails').style.color = "Red";
                                            $(".errorMsg").fadeOut(3000);

                                        }else if(data == 'notexist'){
                                            document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg"> Password Not Mached!</span>';
                                            document.getElementById('lblsiteDetails').style.color = "Red";
                                            $(".errorMsg").fadeOut(3000);
                                        }
                                        else {
                                            if (data == 'TRUE') {
                                                document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Password Updated Successfully!</span>';
                                                document.getElementById('lblsiteDetails').style.color = "Green";
                                                $(".errorMsg").fadeOut(7000);
                                                document.getElementById("pwModal_form").reset();
                                                if (btnType === 'save&Close') {
                                                    setTimeout(function(){ $('#changePwModel').modal('hide'); }, 1000);
                                                    
                                                }
                                                
                                                //                                    var a = document.getElementById("lblErr");
                                                //                                    a.innerHTML = "This Account Name Allready Exist";
                                            } else {

                                            }

                                        }
                                        return;
                                    }
                                });
                                
                            }

                        </script>
                        
                        
                                            
                                    
                        
                        
                        
                        
                        
                        
                        
                        
                        
                                       
                                        <div class="apnel-footer">
                                            <!--Footer-->
                                        </div><!-- /.box-footer-->
                                    </div><!-- /.box -->
                        
                            </section><!-- /.content -->
                        </div> <!-- /.content-wrapper -->
                        <!--======================model Change Password============================-->
                                <form id="pwModal_form" class="form-horizontal">
                                    <div class="modal fade changePwModel " tabindex="-1" data-backdrop="static" data-keyboard="false"
                                         id="changePwModel" role="dialog">
                                        <div class="modal-dialog">
                        
                                            <!-- Modal content-->
                                            <div class="modal-content center ">
                        
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    <button type="button" id="btnSavesite" style='margin-top:-5px;margin-right:10px;' class="btn btn-success pull-right"
                                                                    onclick="savePwPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                                                Save & Close
                                                            </button>
                                                    <h4 class="modal-title">Change Password</h4>
                                                    <p style="color:red" id="errorvalidate"></p>
                                                           
                                                            <!--                                </div>-->
                                                        
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="modSite" class="col-sm-3 control-label">Previous Password &nbsp;</label>
                                                        <div class="col-sm-8">
                                                            <input type="password"  style='border-radius:4px !important;' class="form-control" name="prepassword1" id="prepassword1"
                                                                   placeholder="Previous Password">
                                                            <span id="errorMsg"></span>
                                                        </div>
                                                    </div>
                        
                                                    <!-- <div class="form-group">
                                                        <label for="telophone" class="col-sm-3 control-label">New Password &nbsp;
                        
                                                        </label>
                                                        <div class="col-sm-8">
                                                            <input type="password" style='border-radius:4px !important;' class="form-control" name="password1" id="password1"
                                                                   placeholder="New Password">
                        
                                                        </div>
                                                    </div>
                        
                                                    <div class="form-group">
                                                        <label for="telophone" class="col-sm-3 control-label">Confirm Password &nbsp;
                        
                                                        </label>
                                                        <div class="col-sm-8">
                                                            <input type="password" style='border-radius:4px !important;' class="form-control" name="cpassword1" id="cpassword1"
                                                                   placeholder="Confirm Password">
                        
                                                        </div>
                                                    </div> -->

                                                    <div class="form-group">
                                                        <label for="telophone" class="col-sm-3 control-label">New Password &nbsp;</label>
                                                        <div class="col-sm-8">
                                                            <div class="input-group input-group-sm">
                                                                <input type="password" style='border-radius:4px !important;' class="form-control" name="password1" id="password1" placeholder="New Password">
                                                                <span class="input-group-btn">
                                                                    <button type="button" class="btn btn-flat" style="background:#80808017;" id="pw_visibility_toggle_1"><i class="fa fa-eye-slash" id="pw_visibility_toggle_icon_2" ></i></button>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="telophone" class="col-sm-3 control-label">Confirm Password &nbsp;</label>
                                                        <div class="col-sm-8">
                                                            <div class="input-group input-group-sm">
                                                                <input type="password" style='border-radius:4px !important;' class="form-control" name="cpassword1" id="cpassword1" placeholder="Confirm Password">
                                                                <span class="input-group-btn">
                                                                    <button type="button" class="btn btn-flat" style="background:#80808017;" id="pw_visibility_toggle_2"><i class="fa fa-eye-slash" id="pw_visibility_toggle_icon_2" ></i></button>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    
                                                    
                                                    <div class="form-group">
                                                        <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                                                        <div class="col-sm-8 ">
                                                            <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- control-label">
                                                                &nbsp;</label>
                                                        </div>
                                                    </div>
                        
                                                </div>
                        
                                                <!-- <div class="flex-columns">
                                                    <div class=" modal-footer">
                                                        <div class="navbar-header">
                                                        <div class="col-sm-11">
                                                        <p style="color:red" id="errorvalidate"></p>
                                                            <button type="button" id="btnSavesite" class="btn btn-success "
                                                                    onclick="savePwPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                                                Save & Close
                                                            </button>
                                                                                           </div>
                                                        </div>
                                                    </div>
                                                </div> -->
                                            </div>
                        
                                        </div>
                                    </div>
                                </form>
                        
                                <script>
                        
                        function validateForm(){
                            var password1   =   $("#password1").val();
                            var password2   =   $("#cpassword1").val();
                            
                            if(password1!=password2){
                                $("#errorvalidate").html('Confirm password not match for the password');
                                return false;
                            }
                        
                            var lowerCaseLetters = /[a-z]/g;
                            if(!$("#password1").val().match(lowerCaseLetters)) {  
                                $("#errorvalidate").html('One lower case letter required for the password');
                                return false;
                            }
                            
                            // Validate capital letters
                            var upperCaseLetters = /[A-Z]/g;
                            if(!$("#password1").val().match(upperCaseLetters)) {  
                                $("#errorvalidate").html('One upper case letter required for the password');
                                return false;
                            }
                        
                            // Validate numbers
                            var numbers = /[0-9]/g;
                            if(!$("#password1").val().match(numbers)) {  
                                $("#errorvalidate").html('One numeric letter required for the password');
                                return false;
                            }
                            
                            // Validate numbers
                            var numbers = /[!@#\$%\^\&*\)\(+=._-]/g;
                            if(!$("#password1").val().match(numbers)) {  
                                $("#errorvalidate").html('One special letter required for the password');
                                return false;
                            }
                            
                            // Validate length
                            if($("#password1").val().length < 8) {
                                $("#errorvalidate").html('Minimum 8 letters required for the password');
                                return false;
                            }
                            return true;
                        }
                        
                        </script>


    </section>
</div>

<script>

    const pw_visibility_toggle_1 = document.querySelector('#pw_visibility_toggle_1');
    const pw_visibility_toggle_2 = document.querySelector('#pw_visibility_toggle_2');

    const password1 = document.querySelector('#password1');
    const cpassword1 = document.querySelector('#cpassword1');

    pw_visibility_toggle_1.addEventListener('click', function (e) {
        // toggle the type attribute
        const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
        password1.setAttribute('type', type);
        // toggle the eye / eye slash icon
        document.querySelector('#pw_visibility_toggle_icon_1').classList.toggle('fa-eye');
    });

    pw_visibility_toggle_2.addEventListener('click', function (e) {
        // toggle the type attribute
        const type = cpassword1.getAttribute('type') === 'password' ? 'text' : 'password';
        cpassword1.setAttribute('type', type);
        // toggle the eye / eye slash icon
        document.querySelector('#pw_visibility_toggle_icon_2').classList.toggle('fa-eye');
    });

</script>