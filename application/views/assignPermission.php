
<style>
    .btn-toolbar {
        margin-left: -5px;
        margin-right: -20px;
    }
    .box {
        position: relative;
        border-radius: 3px;
        background: #ffffff;
        border-top: 3px solid #d2d6de;
            border-top-color: rgb(210, 214, 222);
        margin-bottom: 20px;
        width: 98%;
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        margin-left: 14px;
        margin-top: 5px;

    }
    .panel {
        margin-bottom: 20px;
        background-color: #fff;
        border: 1px solid transparent;
        border-right-color: transparent;
        border-bottom-color: transparent;
        border-left-color: transparent;
        border-radius: 4px;
        -webkit-box-shadow: 0 1px 1px rgba(0,0,0,.05);
        box-shadow: 0 1px 1px rgba(0,0,0,.05);
        margin-top: 45px;
        border-color: #337ab7;
        margin-left: 10px;
        margin-right: 10px;
        height: 1000px;
    }
    .col-md-4 {
        width: 33.33333333%;
        margin-right: 23px;

    }
    .col-md-2 {
        width: 16.66666667%;
        margin-left: 23px;
        margin-bottom: 30px;
        margin-top: 5px;
    }
    .heading-h1 {
        margin: 0;

        font-size: 24px;

    }
    .main-footer {
        background: #fff;
        padding: 15px;
        color: #444;
        border-top: 1px solid #d2d6de;
        margin-top: -20px;
    }
    .btn {
        display: inline-block;
        padding: 6px 12px;
        margin-bottom: 0;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.42857143;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        -ms-touch-action: manipulation;
        touch-action: manipulation;
        cursor: pointer;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        background-image: none;
        border: 1px solid transparent;
        border-radius: 4px;
        margin-left: 2px;
    }
    .box.box-success {
        border-top-color: #00a65a;
        /* margin-top: -30px; */
    }
    .content-header {
        position: relative;
        padding: 10px 10px 0 10px;
    }

</style>

<div class="content-wrapper">

    <section class="content-header" style="padding-top:10px;">
        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
        <h1 class="heading-h1">
            <i class="fa  fa-list -alt fa-fw"></i>
            Assign Permissions for user
        </h1>
        </div>

        <div class="col-sm-6 btn-toolbar pull-right "  >
            <form id="myform" action="<?php echo base_url("Setup_user_control/ConfirmPermission"); ?>" method="post" onsubmit="makeSubmit();">
                <input type="hidden"   class="form-control"  name="rowCount" id="rowCount" >
                <input type="hidden" value=""  class="form-control"  name="tblRWcount" id="tblRWcount" >
                <button type="reset" value="reset" name="reset" onclick="delrow();" class="btn btn-warning  pull-right " style='margin-right: 5px;'><i class="fa fa-eraser"></i> Reset</button>&nbsp;
                <button type="submit" value="save_new" name="save_new" class="btn btn-info  pull-right "><i class="fa fa-arrow-circle-up"></i> Save & new</button>&nbsp;
                <button type="submit" value="submit" name="submit" class="btn btn-success pull-right"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>&nbsp;
        </div>
    </section>

    <!-- Main content -->

    <section >

        <!-- Default box -->
        <div class="box box-primary col-sm-12">

            <div class='row'>
                <div class="col-md-2 col-sm-6 price ">
                    <label for="dates"  style='margin: 10px 0px -10px 2px;'>Username :-</label>
                    <!-- <input class="form-control input"   name="itemName <?php echo $list->userName; $usernamenw=$list->userName;?>"  id="itemName <?php echo $list->userName; $usernamenw=$list->userName;?>"  value=" <?php echo $list->userName; $usernamenw=$list->userName;?>" readonly type="text"> -->
                    <?php
                        $usernamenw   =   "";
                        if (!empty($list)) {
                            foreach ($list as $list_item) {
                                ?>
                                    <?php echo $list_item->userName; $usernamenw=$list_item->userName;?>



                                <?php
                            }
                        }
                    ?>
                </div>
                <div class="col-md-7"></div>
                <div class="col-md-4 col-sm-6 price pull-right ">
                    <button onclick="AllPer();" class="btn btn-primary pull-right" style='margin: 10px -14px 0px 2px;'><i class="fa fa-add"></i> All Permissions</button>&nbsp;&nbsp; <button onclick="NoPer();" class="btn btn-primary pull-right " style='margin: 10px 0px 10px 0px;'><i class="fa fa-add"></i> No Permission</button>&nbsp;&nbsp; <br/> <br/>
                    <input type="hidden" name="userid" id="userid" value="<?php echo $usernamenw; ?>"/>
                    <input type="hidden" name="user" id="user" value="<?php echo $id; ?>"/>
                </div>
            </div>

            <div class="box box-success col-sm-12 collapsed-box">
                <div class="box-header with-border">
                    <span><i class="icon-folder-open fa fa-th "></i>
                        <h3 class="box-title">&nbsp;Master Tables / Other</h3>
                    </span>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse" type="button">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body well">
                    <table class="table table-bordered table-responsive" id="mtable" style="background-color: white;">
                        <thead>
                            <th style="width: 300px;">Master Tables / Other</th>
                            <th><input type="checkbox" name="mtall" id="mtall" value="1" onchange="checkmtall();" />&nbsp;All</th>
                            <th><input type="checkbox" name="mtadd" id="mtadd" value="1" onchange="checkmtadd();" />&nbsp;Add</th>
                            <th><input type="checkbox" name="mtedit" id="mtedit" value="1" onchange="checkmtedit();" />&nbsp;Edit</th>
                            <th><input type="checkbox" name="mtdel" id="mtdel" value="1" onchange="checkmtdel();" />&nbsp;Delete</th>
                            <th><input type="checkbox" name="mtvw" id="mtvw" value="1" onchange="checkmtvw();" />&nbsp;View</th>
                        </thead>

                        <tbody>

                            <tr>
                                <td>Site List</td>
                                <td> <input type="checkbox" name="All0" id="All0" value="All0" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add0" id="Add0" value="1" onchange="checkmt_add();" <?php if (isset($saveper[0]->sitelist)) {
                                                                                                                            if ($saveper[0]->sitelist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit0" id="Edit0" value="1" onchange="checkmt_edit();" <?php if (isset($editper[0]->sitelist)) {
                                                                                                                                if ($editper[0]->sitelist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete0" id="Delete0" value="1" onchange="checkmt_del();" <?php if (isset($deleteper[0]->sitelist)) {
                                                                                                                                if ($deleteper[0]->sitelist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View0" id="View0" value="1" onchange="checkmt_vw();" <?php if (isset($viewper[0]->sitelist)) {
                                                                                                                            if ($viewper[0]->sitelist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                            </tr>

                            <!-- <tr>
                                <td> Class List</td>
                                <td> <input type="checkbox" name="All1" id="All1" value="All1" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add1" id="Add1" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->classlist)) {
                                                                                                                            if ($saveper[0]->classlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit1" id="Edit1" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->classlist)) {
                                                                                                                                if ($editper[0]->classlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete1" id="Delete1" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->classlist)) {
                                                                                                                                if ($deleteper[0]->classlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View1" id="View1" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->classlist)) {
                                                                                                                            if ($viewper[0]->classlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>


                            </tr> -->
                            <tr>
                                <td> Vendor List</td>
                                <td> <input type="checkbox" name="All2" id="All2" value="All2" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add2" id="Add2" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->vendorlist)) {
                                                                                                                            if ($saveper[0]->vendorlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit2" id="Edit2" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->vendorlist)) {
                                                                                                                                if ($editper[0]->vendorlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete2" id="Delete2" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->vendorlist)) {
                                                                                                                                if ($deleteper[0]->vendorlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View2" id="View2" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->vendorlist)) {
                                                                                                                            if ($viewper[0]->vendorlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                            </tr>
                            <tr>
                                <td> Customer List</td>
                                <td> <input type="checkbox" name="All3" id="All3" value="All3" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add3" id="Add3" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->customerlist)) {
                                                                                                                            if ($saveper[0]->customerlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit3" id="Edit3" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->customerlist)) {
                                                                                                                                if ($editper[0]->customerlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete3" id="Delete3" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->customerlist)) {
                                                                                                                                if ($deleteper[0]->customerlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View3" id="View3" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->customerlist)) {
                                                                                                                            if ($viewper[0]->customerlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>

                            </tr>
                            <tr>
                                <td> Currency List</td>
                                <td> <input type="checkbox" name="All4" id="All4" value="All4" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add4" id="Add4" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->currencylist)) {
                                                                                                                            if ($saveper[0]->currencylist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit4" id="Edit4" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->currencylist)) {
                                                                                                                                if ($editper[0]->currencylist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete4" id="Delete4" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->currencylist)) {
                                                                                                                                if ($deleteper[0]->currencylist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View4" id="View4" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->currencylist)) {
                                                                                                                            if ($viewper[0]->currencylist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                            </tr>
                            <tr>
                                <td> Rep List</td>
                                <td> <input type="checkbox" name="All5" id="All5" value="All5" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add5" id="Add5" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->replist)) {
                                                                                                                            if ($saveper[0]->replist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit5" id="Edit5" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->replist)) {
                                                                                                                                if ($editper[0]->replist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete5" id="Delete5" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->replist)) {
                                                                                                                                if ($deleteper[0]->replist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View5" id="View5" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->replist)) {
                                                                                                                            if ($viewper[0]->replist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                            </tr>
                            <tr>
                                <td> Chart of Accounts</td>
                                <td> <input type="checkbox" name="All6" id="All6" value="All6" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add6" id="Add6" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->chartofaccounts)) {
                                                                                                                            if ($saveper[0]->chartofaccounts > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit6" id="Edit6" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->chartofaccounts)) {
                                                                                                                                if ($editper[0]->chartofaccounts > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete6" id="Delete6" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->chartofaccounts)) {
                                                                                                                                if ($deleteper[0]->chartofaccounts > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View6" id="View6" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->chartofaccounts)) {
                                                                                                                            if ($viewper[0]->chartofaccounts > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                            </tr>
                            <tr style="display:none;">
                                <td> Setup User</td>
                                <td> <input type="checkbox" name="All7" id="All7" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add7" id="Add7" onchange="checkmt_add();" /></td>
                                <td> <input type="checkbox" name="Edit7" id="Edit7" onchange="checkmt_edit();" /></td>
                                <td> <input type="checkbox" name="Delete7" id="Delete7" onchange="checkmt_del();" /></td>
                                <td> <input type="checkbox" name="View7" id="View7" onchange="checkmt_vw();" /></td>
                            </tr>
                            <tr>
                                <td> Item List</td>
                                <td> <input type="checkbox" name="All8" id="All8" value="All8" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add8" id="Add8" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->itemlist)) {
                                                                                                                            if ($saveper[0]->itemlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit8" id="Edit8" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->itemlist)) {
                                                                                                                                if ($editper[0]->itemlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete8" id="Delete8" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->itemlist)) {
                                                                                                                                if ($deleteper[0]->itemlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View8" id="View8" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->itemlist)) {
                                                                                                                            if ($viewper[0]->itemlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                            </tr>
                            <tr>
                                <td> Unit List</td>
                                <td> <input type="checkbox" name="All9" id="All9" value="All9" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add9" id="Add9" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->unitlist)) {
                                                                                                                            if ($saveper[0]->unitlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit9" id="Edit9" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->unitlist)) {
                                                                                                                                if ($editper[0]->unitlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete9" id="Delete9" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->unitlist)) {
                                                                                                                                if ($deleteper[0]->unitlist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="View9" id="View9" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->unitlist)) {
                                                                                                                            if ($viewper[0]->unitlist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>

                            </tr>
                            <tr>
                                <td> Unit Of Measure</td>
                                <td> <input type="checkbox" name="All10" id="All10" value="All10" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add10" id="Add10" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->unitofmeasure)) {
                                                                                                                            if ($saveper[0]->unitofmeasure > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit10" id="Edit10" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->unitofmeasure)) {
                                                                                                                                if ($editper[0]->unitofmeasure > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete10" id="Delete10" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->unitofmeasure)) {
                                                                                                                                    if ($deleteper[0]->unitofmeasure > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View10" id="View10" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->unitofmeasure)) {
                                                                                                                                if ($viewper[0]->unitofmeasure > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr>

                            <!-- <tr>
                                <td> Group Items</td>
                                <td> <input type="checkbox" name="All11" id="All11" value="All11" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add11" id="Add11" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->gritems)) {
                                                                                                                            if ($saveper[0]->gritems > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit11" id="Edit11" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->gritems)) {
                                                                                                                                if ($editper[0]->gritems > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete11" id="Delete11" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->gritems)) {
                                                                                                                                    if ($deleteper[0]->gritems > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View11" id="View11" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->gritems)) {
                                                                                                                                if ($viewper[0]->gritems > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->

                            <!-- <tr>
                                <td> Price Level</td>
                                <td> <input type="checkbox" name="All12" id="All12" value="All12" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add12" id="Add12" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->pricelevel)) {
                                                                                                                            if ($saveper[0]->pricelevel > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit12" id="Edit12" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->pricelevel)) {
                                                                                                                                if ($editper[0]->pricelevel > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete12" id="Delete12" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->pricelevel)) {
                                                                                                                                    if ($deleteper[0]->pricelevel > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View12" id="View12" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->pricelevel)) {
                                                                                                                                if ($viewper[0]->pricelevel > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->

                            <!-- <tr>
                                <td> Find</td>
                                <td> <input type="checkbox" name="All13" id="All13" value="All13" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add13" id="Add13" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->find)) {
                                                                                                                            if ($saveper[0]->find > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit13" id="Edit13" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->find)) {
                                                                                                                                if ($editper[0]->find > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete13" id="Delete13" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->find)) {
                                                                                                                                    if ($deleteper[0]->find > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View13" id="View13" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->find)) {
                                                                                                                                if ($viewper[0]->find > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->

                            <tr>
                                <td> Other Names</td>
                                <td> <input type="checkbox" name="All14" id="All14" value="All14" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add14" id="Add14" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->othernames)) {
                                                                                                                            if ($saveper[0]->othernames > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit14" id="Edit14" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->othernames)) {
                                                                                                                                if ($editper[0]->othernames > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete14" id="Delete14" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->othernames)) {
                                                                                                                                    if ($deleteper[0]->othernames > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View14" id="View14" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->othernames)) {
                                                                                                                                if ($viewper[0]->othernames > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr>

                            <tr>
                                <td> Tax Codes</td>
                                <td> <input type="checkbox" name="All15" id="All15" value="All15" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add15" id="Add15" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->taxcodes)) {
                                                                                                                            if ($saveper[0]->taxcodes > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit15" id="Edit15" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->taxcodes)) {
                                                                                                                                if ($editper[0]->taxcodes > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete15" id="Delete15" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->taxcodes)) {
                                                                                                                                    if ($deleteper[0]->taxcodes > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View15" id="View15" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->taxcodes)) {
                                                                                                                                if ($viewper[0]->taxcodes > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr>


                            <!-- <tr>
                                <td> Job List</td>
                                <td> <input type="checkbox" name="All17" id="All17" value="All17" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add17" id="Add17" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->joblist)) {
                                                                                                                            if ($saveper[0]->joblist > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit17" id="Edit17" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->joblist)) {
                                                                                                                                if ($editper[0]->joblist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete17" id="Delete17" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->joblist)) {
                                                                                                                                    if ($deleteper[0]->joblist > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View17" id="View17" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->joblist)) {
                                                                                                                                if ($viewper[0]->joblist > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->

                            <tr>
                                <td> Company</td>
                                <td> <input type="checkbox" name="All18" id="All18" value="All18" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add18" id="Add18" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->company)) {
                                                                                                                            if ($saveper[0]->company > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit18" id="Edit18" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->company)) {
                                                                                                                                if ($editper[0]->company > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete18" id="Delete18" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->company)) {
                                                                                                                                    if ($deleteper[0]->company > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View18" id="View18" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->company)) {
                                                                                                                                if ($viewper[0]->company > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr>

                            <tr>
                                <td> Employee</td>
                                <td> <input type="checkbox" name="All19" id="All19" value="All19" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add19" id="Add19" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->employee)) {
                                                                                                                            if ($saveper[0]->employee > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit19" id="Edit19" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->employee)) {
                                                                                                                                if ($editper[0]->employee > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete19" id="Delete19" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->employee)) {
                                                                                                                                    if ($deleteper[0]->employee > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View19" id="View19" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->employee)) {
                                                                                                                                if ($viewper[0]->employee > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr>
                        

                            <tr <?php if($this->usertypemain=="admin"){}else{echo "hidden";} ?> >
                                <td> User Diagnosis</td>
                                <td> <input type="checkbox" name="All21" id="All21" value="All21" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add21" id="Add21" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->userDiagnosis)) {
                                                                                                                            if ($saveper[0]->userDiagnosis > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit21" id="Edit21" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->userDiagnosis)) {
                                                                                                                                if ($editper[0]->userDiagnosis > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete21" id="Delete21" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->userDiagnosis)) {
                                                                                                                                    if ($deleteper[0]->userDiagnosis > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View21" id="View21" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->userDiagnosis)) {
                                                                                                                                if ($viewper[0]->userDiagnosis > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr>

                           
                            <tr <?php if($this->usertypemain=="admin"){}else{echo "hidden";} ?> >
                                <td> Payment Term</td>
                                <td> <input type="checkbox" name="All23" id="All23" value="All23" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add23" id="Add23" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->mf_payment_terms)) {
                                                                                                                            if ($saveper[0]->mf_payment_terms > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit23" id="Edit23" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->mf_payment_terms)) {
                                                                                                                                if ($editper[0]->mf_payment_terms > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete23" id="Delete23" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->mf_payment_terms)) {
                                                                                                                                    if ($deleteper[0]->mf_payment_terms > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View23" id="View23" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->mf_payment_terms)) {
                                                                                                                                if ($viewper[0]->mf_payment_terms > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr>
                            <!-- <tr <?php if($this->usertypemain=="admin"){}else{echo "hidden";} ?> >
                                <td> Cheque Book</td>
                                <td> <input type="checkbox" name="All24" id="All24" value="All24" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add24" id="Add24" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->mf_cheque_book)) {
                                                                                                                            if ($saveper[0]->mf_cheque_book > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit24" id="Edit24" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->mf_cheque_book)) {
                                                                                                                                if ($editper[0]->mf_cheque_book > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete24" id="Delete24" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->mf_cheque_book)) {
                                                                                                                                    if ($deleteper[0]->mf_cheque_book > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View24" id="View24" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->mf_cheque_book)) {
                                                                                                                                if ($viewper[0]->mf_cheque_book > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->
                            <!-- <tr <?php if($this->usertypemain=="admin"){}else{echo "hidden";} ?> >
                                <td> Shipment</td>
                                <td> <input type="checkbox" name="All25" id="All25" value="All25" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add25" id="Add25" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->mf_shipment)) {
                                                                                                                            if ($saveper[0]->mf_shipment > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit25" id="Edit25" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->mf_shipment)) {
                                                                                                                                if ($editper[0]->mf_shipment > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete25" id="Delete25" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->mf_shipment)) {
                                                                                                                                    if ($deleteper[0]->mf_shipment > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View25" id="View25" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->mf_shipment)) {
                                                                                                                                if ($viewper[0]->mf_shipment > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->
                            <!-- <tr <?php if($this->usertypemain=="admin"){}else{echo "hidden";} ?> >
                                <td> Ship Via</td>
                                <td> <input type="checkbox" name="All26" id="All26" value="All26" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add26" id="Add26" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->mf_ship_via)) {
                                                                                                                            if ($saveper[0]->mf_ship_via > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit26" id="Edit26" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->mf_ship_via)) {
                                                                                                                                if ($editper[0]->mf_ship_via > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete26" id="Delete26" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->mf_ship_via)) {
                                                                                                                                    if ($deleteper[0]->mf_ship_via > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View26" id="View26" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->mf_ship_via)) {
                                                                                                                                if ($viewper[0]->mf_ship_via > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->
                         
                            <!-- <tr <?php if($this->usertypemain=="admin"){}else{echo "hidden";} ?> >
                                <td> Fixed Assets</td>
                                <td> <input type="checkbox" name="All28" id="All28" value="All28" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add28" id="Add28" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->mf_fixed_assets)) {
                                                                                                                            if ($saveper[0]->mf_fixed_assets > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit28" id="Edit28" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->mf_fixed_assets)) {
                                                                                                                                if ($editper[0]->mf_fixed_assets > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete28" id="Delete28" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->mf_fixed_assets)) {
                                                                                                                                    if ($deleteper[0]->mf_fixed_assets > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View28" id="View28" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->mf_fixed_assets)) {
                                                                                                                                if ($viewper[0]->mf_fixed_assets > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->
                            <!-- MHP 2022/02/20 -->

                            <!-- <tr>
                                <td> Notes </td>
                                <td> <input type="checkbox" name="All30" id="All30" value="All30" onchange="checkmt_all(this);" /></td>
                                <td> <input type="checkbox" name="Add30" id="Add30" onchange="checkmt_add();" value="1" <?php if (isset($saveper[0]->mf_notes)) {
                                                                                                                            if ($saveper[0]->mf_notes > 0) {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                        } ?> /></td>
                                <td> <input type="checkbox" name="Edit30" id="Edit30" onchange="checkmt_edit();" value="1" <?php if (isset($editper[0]->mf_notes)) {
                                                                                                                                if ($editper[0]->mf_notes > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>
                                <td> <input type="checkbox" name="Delete30" id="Delete30" onchange="checkmt_del();" value="1" <?php if (isset($deleteper[0]->mf_notes)) {
                                                                                                                                    if ($deleteper[0]->mf_notes > 0) {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                } ?> /></td>
                                <td> <input type="checkbox" name="View30" id="View30" onchange="checkmt_vw();" value="1" <?php if (isset($viewper[0]->mf_notes)) {
                                                                                                                                if ($viewper[0]->mf_notes > 0) {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } ?> /></td>

                            </tr> -->

                        </tbody>
                    </table>
                </div>
            </div>


            <?php //print_r($saveper);
            ?>

            <!--transaction Start-->
            <div class="box box-danger col-sm-12 collapsed-box ">
                <div class="box-header with-border ">
                    <span><i class="icon-folder-open fa fa-th "></i>
                        <h3 class="box-title">Transactions</h3>
                    </span>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse" type="button">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body well">
                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Vendor Centre</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="tvtable" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Vender Centre</th>
                                    <th><input type="checkbox" name="tvtableall" id="tvtableall" value="1" onchange="checkall('tvtable')" />&nbsp;All</th>
                                    <th><input type="checkbox" name="tvtableadd" id="tvtableadd" value="1" onchange="checkadd('tvtable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" name="tvtableedit" id="tvtableedit" value="1" onchange="checkedit('tvtable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" name="tvtabledel" id="tvtabledel" value="1" onchange="checkdel('tvtable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="tvtablevw" id="tvtablevw" value="1" onchange="checkvw('tvtable')" />&nbsp;View</th>
                                    <th><input type="checkbox" name="tvtablepr" id="tvtablepr" value="1" onchange="checkpr('tvtable')" />&nbsp;Print</th>
                                </thead>
                                <tr>
                                    <td>GRN Return</td>
                                    <td> <input type="checkbox" name="tvtableAll2" id="tvtableAll2" onchange="check_all('tvtable',this);" value="tvtableAll2" /></td>
                                    <td> <input type="checkbox" name="tvtableAdd2" id="tvtableAdd2" onchange="check_add('tvtable');" value="grnreturn#1" <?php if (isset($saveper[0]->grnreturn)) {
                                                                                                                                                                if ($saveper[0]->grnreturn > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableEdit2" id="tvtableEdit2" onchange="check_edit('tvtable');" value="grnreturn#1" <?php if (isset($editper[0]->grnreturn)) {
                                                                                                                                                                if ($editper[0]->grnreturn > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableDelete2" id="tvtableDelete2" onchange="check_del('tvtable');" value="grnreturn#1" <?php if (isset($deleteper[0]->grnreturn)) {
                                                                                                                                                                    if ($deleteper[0]->grnreturn > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableView2" id="tvtableView2" onchange="check_vw('tvtable');" value="grnreturn#1" <?php if (isset($viewper[0]->grnreturn)) {
                                                                                                                                                                if ($viewper[0]->grnreturn > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tvtablePrint2" id="tvtablePrint2" onchange="check_pr('tvtable');" value="grnreturn#1" <?php if (isset($printper[0]->grnreturn)) {
                                                                                                                                                                if ($printper[0]->grnreturn > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                </tr>

                                <tr>
                                    <td>Bill</td>
                                    <td> <input type="checkbox" name="tvtableAll3" id="tvtableAll3" onchange="check_all('tvtable',this);" value="tvtableAll3" /></td>
                                    <td> <input type="checkbox" name="tvtableAdd3" id="tvtableAdd3" onchange="check_add('tvtable');" value="bill#1" <?php if (isset($saveper[0]->bill)) {
                                                                                                                                                        if ($saveper[0]->bill > 0) {
                                                                                                                                                            echo "checked";
                                                                                                                                                        }
                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableEdit3" id="tvtableEdit3" onchange="check_edit('tvtable');" value="bill#1" <?php if (isset($editper[0]->bill)) {
                                                                                                                                                            if ($editper[0]->bill > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableDelete3" id="tvtableDelete3" onchange="check_del('tvtable');" value="bill#1" <?php if (isset($deleteper[0]->bill)) {
                                                                                                                                                                if ($deleteper[0]->bill > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableView3" id="tvtableView3" onchange="check_vw('tvtable');" value="bill#1" <?php if (isset($viewper[0]->bill)) {
                                                                                                                                                            if ($viewper[0]->bill > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tvtablePrint3" id="tvtablePrint3" onchange="check_pr('tvtable');" value="bill#1" <?php if (isset($printper[0]->bill)) {
                                                                                                                                                            if ($printper[0]->bill > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Pay Bill</td>
                                    <td> <input type="checkbox" name="tvtableAll4" id="tvtableAll4" onchange="check_all('tvtable',this);" value="tvtableAll4" /></td>
                                    <td> <input type="checkbox" name="tvtableAdd4" id="tvtableAdd4" onchange="check_add('tvtable');" value="paybill#1" <?php if (isset($saveper[0]->paybill)) {
                                                                                                                                                            if ($saveper[0]->paybill > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableEdit4" id="tvtableEdit4" onchange="check_edit('tvtable');" value="paybill#1" <?php if (isset($editper[0]->paybill)) {
                                                                                                                                                                if ($editper[0]->paybill > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableDelete4" id="tvtableDelete4" onchange="check_del('tvtable');" value="paybill#1" <?php if (isset($deleteper[0]->paybill)) {
                                                                                                                                                                    if ($deleteper[0]->paybill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableView4" id="tvtableView4" onchange="check_vw('tvtable');" value="paybill#1" <?php if (isset($viewper[0]->paybill)) {
                                                                                                                                                            if ($viewper[0]->paybill > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tvtablePrint4" id="tvtablePrint4" onchange="check_pr('tvtable');" value="paybill#1" <?php if (isset($printper[0]->paybill)) {
                                                                                                                                                                if ($printper[0]->paybill > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>GRN</td>
                                    <td> <input type="checkbox" name="tvtableAll5" id="tvtableAll5" onchange="check_all('tvtable',this);" value="tvtableAll5" /></td>
                                    <td> <input type="checkbox" name="tvtableAdd5" id="tvtableAdd5" onchange="check_add('tvtable');" value="grn#1" <?php if (isset($saveper[0]->grn)) {
                                                                                                                                                        if ($saveper[0]->grn > 0) {
                                                                                                                                                            echo "checked";
                                                                                                                                                        }
                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableEdit5" id="tvtableEdit5" onchange="check_edit('tvtable');" value="grn#1" <?php if (isset($editper[0]->grn)) {
                                                                                                                                                            if ($editper[0]->grn > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableDelete5" id="tvtableDelete5" onchange="check_del('tvtable');" value="grn#1" <?php if (isset($deleteper[0]->grn)) {
                                                                                                                                                                if ($deleteper[0]->grn > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tvtableView5" id="tvtableView5" onchange="check_vw('tvtable');" value="grn#1" <?php if (isset($viewper[0]->grn)) {
                                                                                                                                                        if ($viewper[0]->grn > 0) {
                                                                                                                                                            echo "checked";
                                                                                                                                                        }
                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tvtablePrint5" id="tvtablePrint5" onchange="check_pr('tvtable');" value="grn#1" <?php if (isset($printper[0]->grn)) {
                                                                                                                                                            if ($printper[0]->grn > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Customer Centre</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="tcustable" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Customer Centre</th>
                                    <th><input type="checkbox" name="tcustableall" id="tcustableall" value="1" onchange="checkall('tcustable')" />&nbsp;All</th>
                                    <th><input type="checkbox" name="tcustableadd" id="tcustableadd" value="1" onchange="checkadd('tcustable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" name="tcustableedit" id="tcustableedit" value="1" onchange="checkedit('tcustable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" name="tcustabledel" id="tcustabledel" value="1" onchange="checkdel('tcustable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="tcustablevw" id="tcustablevw" value="1" onchange="checkvw('tcustable')" />&nbsp;View</th>
                                    <th><input type="checkbox" name="tcustablepr" id="tcustablepr" value="1" onchange="checkpr('tcustable')" />&nbsp;Print</th>
                                </thead>
                                <tr>
                                    <td>Invoice</td>
                                    <td> <input type="checkbox" name="tcustableAll2" id="tcustableAll2" onchange="check_all('tcustable',this);" value="tcustableAll2" /></td>
                                    <td> <input type="checkbox" name="tcustableAdd2" id="tcustableAdd2" onchange="check_add('tcustable');" value="invoice#1" <?php if (isset($saveper[0]->invoice)) {
                                                                                                                                                                    if ($saveper[0]->invoice > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableEdit2" id="tcustableEdit2" onchange="check_edit('tcustable');" value="invoice#1" <?php if (isset($editper[0]->invoice)) {
                                                                                                                                                                    if ($editper[0]->invoice > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableDelete2" id="tcustableDelete2" onchange="check_del('tcustable');" value="invoice#1" <?php if (isset($deleteper[0]->invoice)) {
                                                                                                                                                                        if ($deleteper[0]->invoice > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableView2" id="tcustableView2" onchange="check_vw('tcustable');" value="invoice#1" <?php if (isset($viewper[0]->invoice)) {
                                                                                                                                                                    if ($viewper[0]->invoice > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcustablePrint2" id="tcustablePrint2" onchange="check_pr('tcustable');" value="invoice#1" <?php if (isset($printper[0]->invoice)) {
                                                                                                                                                                    if ($printper[0]->invoice > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Sales Return</td>
                                    <td> <input type="checkbox" name="tcustableAll3" id="tcustableAll3" onchange="check_all('tcustable',this);" value="tcustableAll3" /></td>
                                    <td> <input type="checkbox" name="tcustableAdd3" id="tcustableAdd3" onchange="check_add('tcustable');" value="salesreturn#1" <?php if (isset($saveper[0]->salesreturn)) {
                                                                                                                                                                        if ($saveper[0]->salesreturn > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableEdit3" id="tcustableEdit3" onchange="check_edit('tcustable');" value="salesreturn#1" <?php if (isset($editper[0]->salesreturn)) {
                                                                                                                                                                        if ($editper[0]->salesreturn > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableDelete3" id="tcustableDelete3" onchange="check_del('tcustable');" value="salesreturn#1" <?php if (isset($deleteper[0]->salesreturn)) {
                                                                                                                                                                            if ($deleteper[0]->salesreturn > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableView3" id="tcustableView3" onchange="check_vw('tcustable');" value="salesreturn#1" <?php if (isset($viewper[0]->salesreturn)) {
                                                                                                                                                                        if ($viewper[0]->salesreturn > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustablePrint3" id="tcustablePrint3" onchange="check_pr('tcustable');" value="salesreturn#1" <?php if (isset($printper[0]->salesreturn)) {
                                                                                                                                                                        if ($printper[0]->salesreturn > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Cash Invoice</td>
                                    <td> <input type="checkbox" name="tcustableAll4" id="tcustableAll4" onchange="check_all('tcustable',this);" value="tcustableAll4" /></td>
                                    <td> <input type="checkbox" name="tcustableAdd4" id="tcustableAdd4" onchange="check_add('tcustable');" value="cashinvoice#1" <?php if (isset($saveper[0]->cashinvoice)) {
                                                                                                                                                                        if ($saveper[0]->cashinvoice > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableEdit4" id="tcustableEdit4" onchange="check_edit('tcustable');" value="cashinvoice#1" <?php if (isset($editper[0]->cashinvoice)) {
                                                                                                                                                                        if ($editper[0]->cashinvoice > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableDelete4" id="tcustableDelete4" onchange="check_del('tcustable');" value="cashinvoice#1" <?php if (isset($deleteper[0]->cashinvoice)) {
                                                                                                                                                                            if ($deleteper[0]->cashinvoice > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableView4" id="tcustableView4" onchange="check_vw('tcustable');" value="cashinvoice#1" <?php if (isset($viewper[0]->cashinvoice)) {
                                                                                                                                                                        if ($viewper[0]->cashinvoice > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustablePrint4" id="tcustablePrint4" onchange="check_pr('tcustable');" value="cashinvoice#1" <?php if (isset($printper[0]->cashinvoice)) {
                                                                                                                                                                        if ($printper[0]->cashinvoice > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Customer Payment</td>
                                    <td> <input type="checkbox" name="tcustableAll7" id="tcustableAll7" onchange="check_all('tcustable',this);" value="tcustableAll7" /></td>
                                    <td> <input type="checkbox" name="tcustableAdd7" id="tcustableAdd7" onchange="check_add('tcustable');" value="cuspay#1" <?php if (isset($saveper[0]->cuspay)) {
                                                                                                                                                                if ($saveper[0]->cuspay > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableEdit7" id="tcustableEdit7" onchange="check_edit('tcustable');" value="cuspay#1" <?php if (isset($editper[0]->cuspay)) {
                                                                                                                                                                    if ($editper[0]->cuspay > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableDelete7" id="tcustableDelete7" onchange="check_del('tcustable');" value="cuspay#1" <?php if (isset($deleteper[0]->cuspay)) {
                                                                                                                                                                        if ($deleteper[0]->cuspay > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcustableView7" id="tcustableView7" onchange="check_vw('tcustable');" value="cuspay#1" <?php if (isset($viewper[0]->cuspay)) {
                                                                                                                                                                    if ($viewper[0]->cuspay > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcustablePrint7" id="tcustablePrint7" onchange="check_pr('tcustable');" value="cuspay#1" <?php if (isset($printper[0]->cuspay)) {
                                                                                                                                                                    if ($printper[0]->cuspay > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                </tr>

                            </table>
                        </div>
                    </div>


                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Banking Centre</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="tbtable" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Bank Centre</th>
                                    <th><input type="checkbox" name="tbtableall" id="tbtableall" value="1" onchange="checkall('tbtable')" />&nbsp;All</th>
                                    <th><input type="checkbox" name="tbtableadd" id="tbtableadd" value="1" onchange="checkadd('tbtable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" name="tbtableedit" id="tbtableedit" value="1" onchange="checkedit('tbtable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" name="tbtabledel" id="tbtabledel" value="1" onchange="checkdel('tbtable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="tbtablevw" id="tbtablevw" value="1" onchange="checkvw('tbtable')" />&nbsp;View</th>
                                    <th><input type="checkbox" name="tbtablepr" id="tbtablepr" value="1" onchange="checkpr('tbtable')" />&nbsp;Print</th>
                                </thead>
                                <tr>
                                    <td>Write Cheques</td>
                                    <td> <input type="checkbox" name="tbtableAll0" id="tbtableAll0" onchange="check_all('tbtable',this);" value="tbtableAll0" /></td>
                                    <td> <input type="checkbox" name="tbtableAdd0" id="tbtableAdd0" onchange="check_add('tbtable');" value="writecheques#1" <?php if (isset($saveper[0]->writecheques)) {
                                                                                                                                                                if ($saveper[0]->writecheques > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableEdit0" id="tbtableEdit0" onchange="check_edit('tbtable');" value="writecheques#1" <?php if (isset($editper[0]->writecheques)) {
                                                                                                                                                                    if ($editper[0]->writecheques > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableDelete0" id="tbtableDelete0" onchange="check_del('tbtable');" value="writecheques#1" <?php if (isset($deleteper[0]->writecheques)) {
                                                                                                                                                                        if ($deleteper[0]->writecheques > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableView0" id="tbtableView0" onchange="check_vw('tbtable');" value="writecheques#1" <?php if (isset($viewper[0]->writecheques)) {
                                                                                                                                                                    if ($viewper[0]->writecheques > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tbtablePrint0" id="tbtablePrint0" onchange="check_pr('tbtable');" value="writecheques#1" <?php if (isset($printper[0]->writecheques)) {
                                                                                                                                                                    if ($printper[0]->writecheques > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Deposits</td>
                                    <td> <input type="checkbox" name="tbtableAll1" id="tbtableAll1" onchange="check_all('tbtable',this);" value="tbtableAll1" /></td>
                                    <td> <input type="checkbox" name="tbtableAdd1" id="tbtableAdd1" onchange="check_add('tbtable');" value="deposits#1" <?php if (isset($saveper[0]->deposits)) {
                                                                                                                                                            if ($saveper[0]->deposits > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableEdit1" id="tbtableEdit1" onchange="check_edit('tbtable');" value="deposits#1" <?php if (isset($editper[0]->deposits)) {
                                                                                                                                                                if ($editper[0]->deposits > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableDelete1" id="tbtableDelete1" onchange="check_del('tbtable');" value="deposits#1" <?php if (isset($deleteper[0]->deposits)) {
                                                                                                                                                                    if ($deleteper[0]->deposits > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableView1" id="tbtableView1" onchange="check_vw('tbtable');" value="deposits#1" <?php if (isset($viewper[0]->deposits)) {
                                                                                                                                                                if ($viewper[0]->deposits > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtablePrint1" id="tbtablePrint1" onchange="check_pr('tbtable');" value="deposits#1" <?php if (isset($printper[0]->deposits)) {
                                                                                                                                                                if ($printper[0]->deposits > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Petty Cash</td>
                                    <td> <input type="checkbox" name="tbtableAll3" id="tbtableAll3" onchange="check_all('tbtable',this);" value="tbtableAll3" /></td>
                                    <td> <input type="checkbox" name="tbtableAdd3" id="tbtableAdd3" onchange="check_add('tbtable');" value="pettycash#1" <?php if (isset($saveper[0]->pettycash)) {
                                                                                                                                                                if ($saveper[0]->pettycash > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableEdit3" id="tbtableEdit3" onchange="check_edit('tbtable');" value="pettycash#1" <?php if (isset($editper[0]->pettycash)) {
                                                                                                                                                                if ($editper[0]->pettycash > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableDelete3" id="tbtableDelete3" onchange="check_del('tbtable');" value="pettycash#1" <?php if (isset($deleteper[0]->pettycash)) {
                                                                                                                                                                    if ($deleteper[0]->pettycash > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableView3" id="tbtableView3" onchange="check_vw('tbtable');" value="pettycash#1" <?php if (isset($viewper[0]->pettycash)) {
                                                                                                                                                                if ($viewper[0]->pettycash > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtablePrint3" id="tbtablePrint3" onchange="check_pr('tbtable');" value="pettycash#1" <?php if (isset($printper[0]->pettycash)) {
                                                                                                                                                                if ($printper[0]->pettycash > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                </tr>


                                <!-- <tr>
                                    <td>Re Banking</td>
                                    <td> <input type="checkbox" name="tbtableAll5" id="tbtableAll5" onchange="check_all('tbtable',this);" value="tbtableAll5" /></td>
                                    <td> <input type="checkbox" name="tbtableAdd5" id="tbtableAdd5" onchange="check_add('tbtable');" value="rebanking#1" <?php if (isset($saveper[0]->rebanking)) {
                                                                                                                                                                if ($saveper[0]->rebanking > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableEdit5" id="tbtableEdit5" onchange="check_edit('tbtable');" value="rebanking#1" <?php if (isset($editper[0]->rebanking)) {
                                                                                                                                                                if ($editper[0]->rebanking > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableDelete5" id="tbtableDelete5" onchange="check_del('tbtable');" value="rebanking#1" <?php if (isset($deleteper[0]->rebanking)) {
                                                                                                                                                                    if ($deleteper[0]->rebanking > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableView5" id="tbtableView5" onchange="check_vw('tbtable');" value="rebanking#1" <?php if (isset($viewper[0]->rebanking)) {
                                                                                                                                                                if ($viewper[0]->rebanking > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtablePrint5" id="tbtablePrint5" onchange="check_pr('tbtable');" value="rebanking#1" <?php if (isset($printper[0]->rebanking)) {
                                                                                                                                                                if ($printper[0]->rebanking > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableExport5" id="tbtableExport5" onchange="check_ex('tbtable');" value="rebanking#1" <?php if (isset($exportper[0]->rebanking)) {
                                                                                                                                                                    if ($exportper[0]->rebanking > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tbtableEmail5" id="tbtableEmail5" onchange="check_ml('tbtable');" value="rebanking#1" <?php if (isset($emailper[0]->rebanking)) {
                                                                                                                                                                if ($emailper[0]->rebanking > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                </tr> -->

                            </table>
                        </div>
                    </div>

                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Company &amp; Inventory Centre</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="tcomtable" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Company &amp; Inventory Centre</th>
                                    <th><input type="checkbox" name="tcomtableall" id="tcomtableall" value="1" onchange="checkall('tcomtable')" />&nbsp;All</th>
                                    <th><input type="checkbox" name="tcomtableadd" id="tcomtableadd" value="1" onchange="checkadd('tcomtable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" name="tcomtableedit" id="tcomtableedit" value="1" onchange="checkedit('tcomtable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" name="tcomtabledel" id="tcomtabledel" value="1" onchange="checkdel('tcomtable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="tcomtablevw" id="tcomtablevw" value="1" ` onchange="checkvw('tcomtable')" />&nbsp;View</th>
                                    <th><input type="checkbox" name="tcomtablepr" id="tcomtablepr" value="1" onchange="checkpr('tcomtable')" />&nbsp;Print</th>
                                </thead>
                              
                                <tr>
                                    <td>Stock Transfer</td>
                                    <td> <input type="checkbox" name="tcomtableAll2" id="tcomtableAll2" onchange="check_all('tcomtable',this);" value="tcomtableAll2" /></td>
                                    <td> <input type="checkbox" name="tcomtableAdd2" id="tcomtableAdd2" onchange="check_add('tcomtable');" value="stocktransfer#1" <?php if (isset($saveper[0]->stocktransfer)) {
                                                                                                                                                                        if ($saveper[0]->stocktransfer > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableEdit2" id="tcomtableEdit2" onchange="check_edit('tcomtable');" value="stocktransfer#1" <?php if (isset($editper[0]->stocktransfer)) {
                                                                                                                                                                            if ($editper[0]->stocktransfer > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableDelete2" id="tcomtableDelete2" onchange="check_del('tcomtable');" value="stocktransfer#1" <?php if (isset($deleteper[0]->stocktransfer)) {
                                                                                                                                                                                if ($deleteper[0]->stocktransfer > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableView2" id="tcomtableView2" onchange="check_vw('tcomtable');" value="stocktransfer#1" <?php if (isset($viewper[0]->stocktransfer)) {
                                                                                                                                                                        if ($viewper[0]->stocktransfer > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtablePrint2" id="tcomtablePrint2" onchange="check_pr('tcomtable');" value="stocktransfer#1" <?php if (isset($printper[0]->stocktransfer)) {
                                                                                                                                                                            if ($printper[0]->stocktransfer > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                </tr>

                                <tr>
                                    <td>Item Transfer</td>
                                    <td> <input type="checkbox" name="tcomtableAll4" id="tcomtableAll4" onchange="check_all('tcomtable',this);" value="tcomtableAll4" /></td>
                                    <td> <input type="checkbox" name="tcomtableAdd4" id="tcomtableAdd4" onchange="check_add('tcomtable');" value="itransfer#1" <?php if (isset($saveper[0]->itransfer)) {
                                                                                                                                                                    if ($saveper[0]->itransfer > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableEdit4" id="tcomtableEdit4" onchange="check_edit('tcomtable');" value="itransfer#1" <?php if (isset($editper[0]->itransfer)) {
                                                                                                                                                                        if ($editper[0]->itransfer > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableDelete4" id="tcomtableDelete4" onchange="check_del('tcomtable');" value="itransfer#1" <?php if (isset($deleteper[0]->itransfer)) {
                                                                                                                                                                            if ($deleteper[0]->itransfer > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableView4" id="tcomtableView4" onchange="check_vw('tcomtable');" value="itransfer#1" <?php if (isset($viewper[0]->itransfer)) {
                                                                                                                                                                    if ($viewper[0]->itransfer > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtablePrint4" id="tcomtablePrint4" onchange="check_pr('tcomtable');" value="itransfer#1" <?php if (isset($printper[0]->itransfer)) {
                                                                                                                                                                        if ($printper[0]->itransfer > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                </tr>

                                <tr>
                                    <td>Issue Note</td>
                                    <td> <input type="checkbox" name="tcomtableAll7" id="tcomtableAll7" onchange="check_all('tcomtable',this);" value="tcomtableAll7" /></td>
                                    <td> <input type="checkbox" name="tcomtableAdd7" id="tcomtableAdd7" onchange="check_add('tcomtable');" value="issuenote#1" <?php if (isset($saveper[0]->issuenote)) {
                                                                                                                                                                if ($saveper[0]->issuenote > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableEdit7" id="tcomtableEdit7" onchange="check_edit('tcomtable');" value="issuenote#1" <?php if (isset($editper[0]->issuenote)) {
                                                                                                                                                                if ($editper[0]->issuenote > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableDelete7" id="tcomtableDelete7" onchange="check_del('tcomtable');" value="issuenote#1" <?php if (isset($deleteper[0]->issuenote)) {
                                                                                                                                                                    if ($deleteper[0]->issuenote > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtableView7" id="tcomtableView7" onchange="check_vw('tcomtable');" value="issuenote#1" <?php if (isset($viewper[0]->issuenote)) {
                                                                                                                                                                if ($viewper[0]->issuenote > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="tcomtablePrint7" id="tcomtablePrint7" onchange="check_pr('tcomtable');" value="issuenote#1" <?php if (isset($printper[0]->issuenote)) {
                                                                                                                                                                if ($printper[0]->issuenote > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                </tr>


                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box box-primary col-sm-12 collapsed-box">
                <div class="box-header with-border">
                    <span><i class="icon-folder-open fa fa-th "></i>
                        <h3 class="box-title">&nbsp;Main Report's</h3>
                    </span>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse" type="button">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body well">
                    <table id="mrtable" class="table table-responsive table-bordered" style="background-color: white;">
                        <thead>
                            <th style="width: 300px;">All Report's</th>
                            <th><input type="checkbox" name="mrtableall" id="mrtableall" value="1" onchange="checkall('mrtable')" />&nbsp;All</th>
                            <th><input type="checkbox" name="mrtablevw" id="mrtablevw" value="1" onchange="checkvw('mrtable')" />&nbsp;View</th>
                            <th><input type="checkbox" disabled name="mrtableadd" id="mrtableadd" value="1" onchange="checkadd('mrtable')" />&nbsp;Add</th>
                            <th><input type="checkbox" disabled name="mrtableedit" id="mrtableedit" value="1" onchange="checkedit('mrtable')" />&nbsp;Edit</th>
                            <th><input type="checkbox" disabled name="mrtabledel" id="mrtabledel" value="1" onchange="checkdel('mrtable')" />&nbsp;Delete</th>

                            <th style="display: none;"><input type="checkbox" name="mrtablepr" id="mrtablepr" value="1" onchange="checkpr('mrtable')" />&nbsp;Print</th>
                            <th style="display: none;"><input type="checkbox" name="mrtableex" id="mrtableex" value="1" onchange="checkex('mrtable')" />&nbsp;Export</th>
                            <th style="display: none;"><input type="checkbox" name="mrtableml" id="mrtableml" value="1" onchange="checkml('mrtable')" />&nbsp;Email</th>
                        </thead>
                        <tr>
                            <td>Vendors and Payable</td>
                            <td> <input type="checkbox" name="mrtableAll4" id="mrtableAll4" onchange="check_all('mrtable',this);" value="mrtableAll4" /></td>
                            <td> <input type="checkbox" name="mrtableView4" id="mrtableView4" onchange="check_vw('mrtable');" value="vendorspayable#1" <?php if (isset($viewper[0]->vendorspayable)) {
                                                                                                                                                            if ($viewper[0]->vendorspayable > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableAdd4" id="mrtableAdd4" onchange="check_add('mrtable');" value="vendorspayable#1" <?php if (isset($saveper[0]->vendorspayable)) {
                                                                                                                                                                    if ($saveper[0]->vendorspayable > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableEdit4" id="mrtableEdit4" onchange="check_edit('mrtable');" value="vendorspayable#1" <?php if (isset($editper[0]->vendorspayable)) {
                                                                                                                                                                        if ($editper[0]->vendorspayable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableDelete4" id="mrtableDelete4" onchange="check_del('mrtable');" value="vendorspayable#1" <?php if (isset($deleteper[0]->vendorspayable)) {
                                                                                                                                                                            if ($deleteper[0]->vendorspayable > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>

                            <td style="display: none;"> <input type="checkbox" name="mrtablePrint4" id="mrtablePrint4" onchange="check_pr('mrtable');" value="1" <?php if (isset($printper[0]->vendorspayable)) {
                                                                                                                                                                        if ($printper[0]->vendorspayable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableExport4" id="mrtableExport4" onchange="check_ex('mrtable');" value="1" <?php if (isset($exportper[0]->vendorspayable)) {
                                                                                                                                                                        if ($exportper[0]->vendorspayable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableEmail4" id="mrtableEmail4" onchange="check_ml('mrtable');" value="1" <?php if (isset($emailper[0]->vendorspayable)) {
                                                                                                                                                                        if ($emailper[0]->vendorspayable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                        </tr>
                        <tr>
                            <td>Customers and Receivable</td>
                            <td> <input type="checkbox" name="mrtableAll5" id="mrtableAll5" onchange="check_all('mrtable',this);" value="mrtableAll5" /></td>
                            <td> <input type="checkbox" name="mrtableView5" id="mrtableView5" onchange="check_vw('mrtable');" value="customerreceivable#1" <?php if (isset($viewper[0]->customerreceivable)) {
                                                                                                                                                                if ($viewper[0]->customerreceivable > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableAdd5" id="mrtableAdd5" onchange="check_add('mrtable');" value="customerreceivable#1" <?php if (isset($saveper[0]->customerreceivable)) {
                                                                                                                                                                        if ($saveper[0]->customerreceivable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableEdit5" id="mrtableEdit5" onchange="check_edit('mrtable');" value="customerreceivable#1" <?php if (isset($editper[0]->customerreceivable)) {
                                                                                                                                                                            if ($editper[0]->customerreceivable > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableDelete5" id="mrtableDelete5" onchange="check_del('mrtable');" value="customerreceivable#1" <?php if (isset($deleteper[0]->customerreceivable)) {
                                                                                                                                                                                if ($deleteper[0]->customerreceivable > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>

                            <td style="display: none;"> <input type="checkbox" name="mrtablePrint5" id="mrtablePrint5" onchange="check_pr('mrtable');" value="1" <?php if (isset($printper[0]->customerreceivable)) {
                                                                                                                                                                        if ($printper[0]->customerreceivable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableExport5" id="mrtableExport5" onchange="check_ex('mrtable');" value="1" <?php if (isset($exportper[0]->customerreceivable)) {
                                                                                                                                                                        if ($exportper[0]->customerreceivable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableEmail5" id="mrtableEmail5" onchange="check_ml('mrtable');" value="1" <?php if (isset($emailper[0]->customerreceivable)) {
                                                                                                                                                                        if ($emailper[0]->customerreceivable > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                        </tr>
                        <tr>
                            <td> Sales</td>
                            <td> <input type="checkbox" name="mrtableAll7" id="mrtableAll7" onchange="check_all('mrtable',this);" value="mrtableAll7" /></td>
                            <td> <input type="checkbox" name="mrtableView7" id="mrtableView7" onchange="check_vw('mrtable');" value="sales_reports#1" <?php if (isset($viewper[0]->sales_reports)) {
                                                                                                                                                            if ($viewper[0]->sales_reports > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableAdd7" id="mrtableAdd7" onchange="check_add('mrtable');" value="sales_reports#1" <?php if (isset($saveper[0]->sales_reports)) {
                                                                                                                                                                    if ($saveper[0]->sales_reports > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableEdit7" id="mrtableEdit7" onchange="check_edit('mrtable');" value="sales_reports#1" <?php if (isset($editper[0]->sales_reports)) {
                                                                                                                                                                        if ($editper[0]->sales_reports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableDelete7" id="mrtableDelete7" onchange="check_del('mrtable');" value="sales_reports#1" <?php if (isset($deleteper[0]->sales_reports)) {
                                                                                                                                                                        if ($deleteper[0]->sales_reports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>

                            <td style="display: none;"> <input type="checkbox" name="mrtablePrint7" id="mrtablePrint7" onchange="check_pr('mrtable');" value="1" <?php if (isset($printper[0]->sales_reports)) {
                                                                                                                                                                        if ($printper[0]->sales_reports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableExport7" id="mrtableExport7" onchange="check_ex('mrtable');" value="1" <?php if (isset($exportper[0]->sales_reports)) {
                                                                                                                                                                        if ($exportper[0]->sales_reports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableEmail7" id="mrtableEmail7" onchange="check_ml('mrtable');" value="1" <?php if (isset($emailper[0]->sales_reports)) {
                                                                                                                                                                        if ($emailper[0]->sales_reports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                        </tr>
                        <tr>
                            <td> Inventory</td>
                            <td> <input type="checkbox" name="mrtableAll8" id="mrtableAll8" onchange="check_all('mrtable',this);" value="mrtableAll8" /></td>
                            <td> <input type="checkbox" name="mrtableView8" id="mrtableView8" onchange="check_vw('mrtable');" value="inventoryreports#1" <?php if (isset($viewper[0]->inventoryreports)) {
                                                                                                                                                                if ($viewper[0]->inventoryreports > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableAdd8" id="mrtableAdd8" onchange="check_add('mrtable');" value="inventoryreports#1" <?php if (isset($saveper[0]->inventoryreports)) {
                                                                                                                                                                        if ($saveper[0]->inventoryreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableEdit8" id="mrtableEdit8" onchange="check_edit('mrtable');" value="inventoryreports#1" <?php if (isset($editper[0]->inventoryreports)) {
                                                                                                                                                                        if ($editper[0]->inventoryreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableDelete8" id="mrtableDelete8" onchange="check_del('mrtable');" value="inventoryreports#1" <?php if (isset($deleteper[0]->inventoryreports)) {
                                                                                                                                                                            if ($deleteper[0]->inventoryreports > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>

                            <td style="display: none;"> <input type="checkbox" name="mrtablePrint8" id="mrtablePrint8" onchange="check_pr('mrtable');" value="1" <?php if (isset($printper[0]->inventoryreports)) {
                                                                                                                                                                        if ($printper[0]->inventoryreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableExport8" id="mrtableExport8" onchange="check_ex('mrtable');" value="1" <?php if (isset($exportper[0]->inventoryreports)) {
                                                                                                                                                                        if ($exportper[0]->inventoryreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableEmail8" id="mrtableEmail8" onchange="check_ml('mrtable');" value="1" <?php if (isset($emailper[0]->inventoryreports)) {
                                                                                                                                                                        if ($emailper[0]->inventoryreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                        </tr>
                     
                        
                        <tr>
                            <td> Posting Reports</td>
                            <td> <input type="checkbox" name="mrtableAll16" id="mrtableAll16" onchange="check_all('mrtable',this);" value="mrtableAll16" /></td>
                            <td> <input type="checkbox" name="mrtableView16" id="mrtableView16" onchange="check_vw('mrtable');" value="postingreports#1" <?php if (isset($viewper[0]->postingreports)) {
                                                                                                                                                                if ($viewper[0]->postingreports > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableAdd16" id="mrtableAdd16" onchange="check_add('mrtable');" value="postingreports#1" <?php if (isset($saveper[0]->postingreports)) {
                                                                                                                                                                        if ($saveper[0]->postingreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableEdit16" id="mrtableEdit16" onchange="check_edit('mrtable');" value="postingreports#1" <?php if (isset($editper[0]->postingreports)) {
                                                                                                                                                                        if ($editper[0]->postingreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" disabled name="mrtableDelete16" id="mrtableDelete16" onchange="check_del('mrtable');" value="postingreports#1" <?php if (isset($deleteper[0]->postingreports)) {
                                                                                                                                                                            if ($deleteper[0]->postingreports > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>

                            <td style="display: none;"> <input type="checkbox" name="mrtablePrint16" id="mrtablePrint16" onchange="check_pr('mrtable');" value="1" <?php if (isset($printper[0]->postingreports)) {
                                                                                                                                                                        if ($printper[0]->postingreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableExport16" id="mrtableExport16" onchange="check_ex('mrtable');" value="1" <?php if (isset($exportper[0]->postingreports)) {
                                                                                                                                                                            if ($exportper[0]->postingreports > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                            <td style="display: none;"> <input type="checkbox" name="mrtableEmail16" id="mrtableEmail16" onchange="check_ml('mrtable');" value="1" <?php if (isset($emailper[0]->postingreports)) {
                                                                                                                                                                        if ($emailper[0]->postingreports > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                        </tr>
                   

                    </table>
                </div>
            </div>

            <div class="box box-info col-sm-12 collapsed-box ">
                <div class="box-header with-border ">
                    <span><i class="icon-folder-open fa fa-th "></i>
                        <h3 class="box-title">&nbsp;Reports</h3>
                    </span>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse" type="button">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="box-body well">

                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Vendors list</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="rvtable" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Vendors Table</th>
                                    <th><input type="checkbox" name="rvtableall" id="rvtableall" value="1" onchange="checkall('rvtable')" />&nbsp;All</th>
                                    <th><input type="checkbox" disabled name="rvtableadd" id="rvtableadd" value="1" onchange="checkadd('rvtable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" disabled name="rvtableedit" id="rvtableedit" value="1" onchange="checkedit('rvtable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" disabled name="rvtabledel" id="rvtabledel" value="1" onchange="checkdel('rvtable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="rvtablevw" id="rvtablevw" value="1" onchange="checkvw('rvtable')" />&nbsp;View</th>
                                    <th><input type="checkbox" disabled name="rvtablepr" id="rvtablepr" value="1" onchange="checkpr('rvtable')" />&nbsp;Print</th>
                                    <th><input type="checkbox" name="rvtableex" id="rvtableex" value="1" onchange="checkex('rvtable')" />&nbsp;Export</th>
                                    <th><input type="checkbox" disabled name="rvtableml" id="rvtableml" value="1" onchange="checkml('rvtable')" />&nbsp;Email</th>
                                </thead>
                                <tr>
                                    <td>Vendor Balance Summary</td>
                                    <td> <input type="checkbox" name="rvtableAll0" id="rvtableAll0" onchange="check_all('rvtable',this);" value="rvtableAll0" /></td>
                                    <td> <input type="checkbox" disabled name="rvtableAdd0" id="rvtableAdd0" onchange="check_add('rvtable');" value="vendorbalancesummary#1" <?php if (isset($saveper[0]->vendorbalancesummary)) {
                                                                                                                                                                        if ($saveper[0]->vendorbalancesummary > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEdit0" id="rvtableEdit0" onchange="check_edit('rvtable');" value="vendorbalancesummary#1" <?php if (isset($editper[0]->vendorbalancesummary)) {
                                                                                                                                                                            if ($editper[0]->vendorbalancesummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableDelete0" id="rvtableDelete0" onchange="check_del('rvtable');" value="vendorbalancesummary#1" <?php if (isset($deleteper[0]->vendorbalancesummary)) {
                                                                                                                                                                                if ($deleteper[0]->vendorbalancesummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableView0" id="rvtableView0" onchange="check_vw('rvtable');" value="vendorbalancesummary#1" <?php if (isset($viewper[0]->vendorbalancesummary)) {
                                                                                                                                                                            if ($viewper[0]->vendorbalancesummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtablePrint0" id="rvtablePrint0" onchange="check_pr('rvtable');" value="vendorbalancesummary#1" <?php if (isset($printper[0]->vendorbalancesummary)) {
                                                                                                                                                                            if ($printper[0]->vendorbalancesummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableExport0" id="rvtableExport0" onchange="check_ex('rvtable');" value="vendorbalancesummary#1" <?php if (isset($exportper[0]->vendorbalancesummary)) {
                                                                                                                                                                                if ($exportper[0]->vendorbalancesummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEmail0" id="rvtableEmail0" onchange="check_ml('rvtable');" value="vendorbalancesummary#1" <?php if (isset($emailper[0]->vendorbalancesummary)) {
                                                                                                                                                                            if ($emailper[0]->vendorbalancesummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Vendor Balance Detail</td>
                                    <td> <input type="checkbox" name="rvtableAll1" id="rvtableAll1" onchange="check_all('rvtable',this);" value="rvtableAll1" /></td>
                                    <td> <input type="checkbox" disabled name="rvtableAdd1" id="rvtableAdd1" onchange="check_add('rvtable');" value="vendorbalancedetails#1" <?php if (isset($saveper[0]->vendorbalancedetails)) {
                                                                                                                                                                        if ($saveper[0]->vendorbalancedetails > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEdit1" id="rvtableEdit1" onchange="check_edit('rvtable');" value="vendorbalancedetails#1" <?php if (isset($editper[0]->vendorbalancedetails)) {
                                                                                                                                                                            if ($editper[0]->vendorbalancedetails > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableDelete1" id="rvtableDelete1" onchange="check_del('rvtable');" value="vendorbalancedetails#1" <?php if (isset($deleteper[0]->vendorbalancedetails)) {
                                                                                                                                                                                if ($deleteper[0]->vendorbalancedetails > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableView1" id="rvtableView1" onchange="check_vw('rvtable');" value="vendorbalancedetails#1" <?php if (isset($viewper[0]->vendorbalancedetails)) {
                                                                                                                                                                            if ($viewper[0]->vendorbalancedetails > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtablePrint1" id="rvtablePrint1" onchange="check_pr('rvtable');" value="vendorbalancedetails#1" <?php if (isset($printper[0]->vendorbalancedetails)) {
                                                                                                                                                                            if ($printper[0]->vendorbalancedetails > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableExport1" id="rvtableExport1" onchange="check_ex('rvtable');" value="vendorbalancedetails#1" <?php if (isset($exportper[0]->vendorbalancedetails)) {
                                                                                                                                                                                if ($exportper[0]->vendorbalancedetails > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEmail1" id="rvtableEmail1" onchange="check_ml('rvtable');" value="vendorbalancedetails#1" <?php if (isset($emailper[0]->vendorbalancedetails)) {
                                                                                                                                                                            if ($emailper[0]->vendorbalancedetails > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Vendor Aging Summary</td>
                                    <td> <input type="checkbox" name="rvtableAll2" id="rvtableAll2" onchange="check_all('rvtable',this);" value="rvtableAll2" /></td>
                                    <td> <input type="checkbox" disabled name="rvtableAdd2" id="rvtableAdd2" onchange="check_add('rvtable');" value="vendoragingsummary#1" <?php if (isset($saveper[0]->vendoragingsummary)) {
                                                                                                                                                                        if ($saveper[0]->vendoragingsummary > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEdit2" id="rvtableEdit2" onchange="check_edit('rvtable');" value="vendoragingsummary#1" <?php if (isset($editper[0]->vendoragingsummary)) {
                                                                                                                                                                            if ($editper[0]->vendoragingsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableDelete2" id="rvtableDelete2" onchange="check_del('rvtable');" value="vendoragingsummary#1" <?php if (isset($deleteper[0]->vendoragingsummary)) {
                                                                                                                                                                            if ($deleteper[0]->vendoragingsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableView2" id="rvtableView2" onchange="check_vw('rvtable');" value="vendoragingsummary#1" <?php if (isset($viewper[0]->vendoragingsummary)) {
                                                                                                                                                                        if ($viewper[0]->vendoragingsummary > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtablePrint2" id="rvtablePrint2" onchange="check_pr('rvtable');" value="vendoragingsummary#1" <?php if (isset($printper[0]->vendoragingsummary)) {
                                                                                                                                                                            if ($printper[0]->vendoragingsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableExport2" id="rvtableExport2" onchange="check_ex('rvtable');" value="vendoragingsummary#1" <?php if (isset($exportper[0]->vendoragingsummary)) {
                                                                                                                                                                            if ($exportper[0]->vendoragingsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEmail2" id="rvtableEmail2" onchange="check_ml('rvtable');" value="vendoragingsummary#1" <?php if (isset($emailper[0]->vendoragingsummary)) {
                                                                                                                                                                            if ($emailper[0]->vendoragingsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Vendor Aging Detail</td>
                                    <td> <input type="checkbox" name="rvtableAll3" id="rvtableAll3" onchange="check_all('rvtable',this);" value="rvtableAll3" /></td>
                                    <td> <input type="checkbox" disabled name="rvtableAdd3" id="rvtableAdd3" onchange="check_add('rvtable');" value="vendoragingdetail#1" <?php if (isset($saveper[0]->vendoragingdetail)) {
                                                                                                                                                                        if ($saveper[0]->vendoragingdetail > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEdit3" id="rvtableEdit3" onchange="check_edit('rvtable');" value="vendoragingdetail#1" <?php if (isset($editper[0]->vendoragingdetail)) {
                                                                                                                                                                        if ($editper[0]->vendoragingdetail > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableDelete3" id="rvtableDelete3" onchange="check_del('rvtable');" value="vendoragingdetail#1" <?php if (isset($deleteper[0]->vendoragingdetail)) {
                                                                                                                                                                            if ($deleteper[0]->vendoragingdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableView3" id="rvtableView3" onchange="check_vw('rvtable');" value="vendoragingdetail#1" <?php if (isset($viewper[0]->vendoragingdetail)) {
                                                                                                                                                                        if ($viewper[0]->vendoragingdetail > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtablePrint3" id="rvtablePrint3" onchange="check_pr('rvtable');" value="vendoragingdetail#1" <?php if (isset($printper[0]->vendoragingdetail)) {
                                                                                                                                                                        if ($printper[0]->vendoragingdetail > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableExport3" id="rvtableExport3" onchange="check_ex('rvtable');" value="vendoragingdetail#1" <?php if (isset($exportper[0]->vendoragingdetail)) {
                                                                                                                                                                            if ($exportper[0]->vendoragingdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEmail3" id="rvtableEmail3" onchange="check_ml('rvtable');" value="vendoragingdetail#1" <?php if (isset($emailper[0]->vendoragingdetail)) {
                                                                                                                                                                        if ($emailper[0]->vendoragingdetail > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Unpaid Bill </td>
                                    <td> <input type="checkbox" name="rvtableAll4" id="rvtableAll4" onchange="check_all('rvtable',this);" value="rvtableAll4" /></td>
                                    <td> <input type="checkbox" disabled name="rvtableAdd4" id="rvtableAdd4" onchange="check_add('rvtable');" value="vendoragingdetail#1" <?php if (isset($saveper[0]->unpaidbill)) {
                                                                                                                                                                        if ($saveper[0]->unpaidbill > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEdit4" id="rvtableEdit4" onchange="check_edit('rvtable');" value="unpaidbill#1" <?php if (isset($editper[0]->unpaidbill)) {
                                                                                                                                                                    if ($editper[0]->unpaidbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableDelete4" id="rvtableDelete4" onchange="check_del('rvtable');" value="unpaidbill#1" <?php if (isset($deleteper[0]->unpaidbill)) {
                                                                                                                                                                    if ($deleteper[0]->unpaidbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableView4" id="rvtableView4" onchange="check_vw('rvtable');" value="unpaidbill#1" <?php if (isset($viewper[0]->unpaidbill)) {
                                                                                                                                                                if ($viewper[0]->unpaidbill > 0) {
                                                                                                                                                                    echo "checked";
                                                                                                                                                                }
                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtablePrint4" id="rvtablePrint4" onchange="check_pr('rvtable');" value="unpaidbill#1" <?php if (isset($printper[0]->unpaidbill)) {
                                                                                                                                                                    if ($printper[0]->unpaidbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rvtableExport4" id="rvtableExport4" onchange="check_ex('rvtable');" value="unpaidbill#1" <?php if (isset($exportper[0]->unpaidbill)) {
                                                                                                                                                                    if ($exportper[0]->unpaidbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rvtableEmail4" id="rvtableEmail4" onchange="check_ml('rvtable');" value="unpaidbill#1" <?php if (isset($emailper[0]->unpaidbill)) {
                                                                                                                                                                    if ($emailper[0]->unpaidbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                                </tr>

                            </table>


                        </div>


                    </div>

                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Customers list</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="rcustable" class="table    table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Customers Table</th>
                                    <th><input type="checkbox" name="rcustableall" id="rcustableall" value="1" onchange="checkall('rcustable')" />&nbsp;All</th>
                                    <th><input type="checkbox" disabled name="rcustableadd" id="rcustableadd" value="1" onchange="checkadd('rcustable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" disabled name="rcustableedit" id="rcustableedit" value="1" onchange="checkedit('rcustable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" disabled name="rcustabledel" id="rcustabledel" value="1" onchange="checkdel('rcustable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="rcustablevw" id="rcustablevw" value="1" onchange="checkvw('rcustable')" />&nbsp;View</th>
                                    <th><input type="checkbox" disabled name="rcustablepr" id="rcustablepr" value="1" onchange="checkpr('rcustable')" />&nbsp;Print</th>
                                    <th><input type="checkbox" name="rcustableex" id="rcustableex" value="1" onchange="checkex('rcustable')" />&nbsp;Export</th>
                                    <th><input type="checkbox" disabled name="rcustableml" id="rcustableml" value="1" onchange="checkml('rcustable')" />&nbsp;Email</th>
                                </thead>
                                <tr>
                                    <td>Customer Balance Summary</td>
                                    <td> <input type="checkbox" name="rcustableAll0" id="rcustableAll0" onchange="check_all('rcustable',this);" value="rcustableAll0" /></td>
                                    <td> <input type="checkbox" disabled name="rcustableAdd0" id="rcustableAdd0" onchange="check_add('rcustable');" value="customerbalancesummary#1" <?php if (isset($saveper[0]->customerbalancesummary)) {
                                                                                                                                                                                if ($saveper[0]->customerbalancesummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEdit0" id="rcustableEdit0" onchange="check_edit('rcustable');" value="customerbalancesummary#1" <?php if (isset($editper[0]->customerbalancesummary)) {
                                                                                                                                                                                    if ($editper[0]->customerbalancesummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableDelete0" id="rcustableDelete0" onchange="check_del('rcustable');" value="customerbalancesummary#1" <?php if (isset($deleteper[0]->customerbalancesummary)) {
                                                                                                                                                                                        if ($deleteper[0]->customerbalancesummary > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableView0" id="rcustableView0" onchange="check_vw('rcustable');" value="customerbalancesummary#1" <?php if (isset($viewper[0]->customerbalancesummary)) {
                                                                                                                                                                                    if ($viewper[0]->customerbalancesummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustablePrint0" id="rcustablePrint0" onchange="check_pr('rcustable');" value="customerbalancesummary#1" <?php if (isset($printper[0]->customerbalancesummary)) {
                                                                                                                                                                                    if ($printper[0]->customerbalancesummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableExport0" id="rcustableExport0" onchange="check_ex('rcustable');" value="customerbalancesummary#1" <?php if (isset($exportper[0]->customerbalancesummary)) {
                                                                                                                                                                                        if ($exportper[0]->customerbalancesummary > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEmail0" id="rcustableEmail0" onchange="check_ml('rcustable');" value="customerbalancesummary#1" <?php if (isset($emailper[0]->customerbalancesummary)) {
                                                                                                                                                                                    if ($emailper[0]->customerbalancesummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Customer Balance Detail</td>
                                    <td> <input type="checkbox" name="rcustableAll1" id="rcustableAll1" onchange="check_all('rcustable',this);" value="rcustableAll1" /></td>

                                    <td> <input type="checkbox" disabled name="rcustableAdd1" id="rcustableAdd1" onchange="check_add('rcustable');" value="customerbalancedetail#1" <?php if (isset($saveper[0]->customerbalancedetail)) {
                                                                                                                                                                                if ($saveper[0]->customerbalancedetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEdit1" id="rcustableEdit1" onchange="check_edit('rcustable');" value="customerbalancedetail#1" <?php if (isset($editper[0]->customerbalancedetail)) {
                                                                                                                                                                                    if ($editper[0]->customerbalancedetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableDelete1" id="rcustableDelete1" onchange="check_del('rcustable');" value="customerbalancedetail#1" <?php if (isset($deleteper[0]->customerbalancedetail)) {
                                                                                                                                                                                        if ($deleteper[0]->customerbalancedetail > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableView1" id="rcustableView1" onchange="check_vw('rcustable');" value="customerbalancedetail#1" <?php if (isset($viewper[0]->customerbalancedetail)) {
                                                                                                                                                                                if ($viewper[0]->customerbalancedetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustablePrint1" id="rcustablePrint1" onchange="check_pr('rcustable');" value="customerbalancedetail#1" <?php if (isset($printper[0]->customerbalancedetail)) {
                                                                                                                                                                                    if ($printper[0]->customerbalancedetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableExport1" id="rcustableExport1" onchange="check_ex('rcustable');" value="customerbalancedetail#1" <?php if (isset($exportper[0]->customerbalancedetail)) {
                                                                                                                                                                                    if ($exportper[0]->customerbalancedetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEmail1" id="rcustableEmail1" onchange="check_ml('rcustable');" value="customerbalancedetail#1" <?php if (isset($emailper[0]->customerbalancedetail)) {
                                                                                                                                                                                    if ($emailper[0]->customerbalancedetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Customer Aging Summary</td>
                                    <td> <input type="checkbox" name="rcustableAll3" id="rcustableAll3" onchange="check_all('rcustable',this);" value="rcustableAll3" /></td>

                                    <td> <input type="checkbox" disabled name="rcustableAdd3" id="rcustableAdd3" onchange="check_add('rcustable');" value="customeragingsummary#1" <?php if (isset($saveper[0]->customeragingsummary)) {
                                                                                                                                                                                if ($saveper[0]->customeragingsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEdit3" id="rcustableEdit3" onchange="check_edit('rcustable');" value="customeragingsummary#1" <?php if (isset($editper[0]->customeragingsummary)) {
                                                                                                                                                                                    if ($editper[0]->customeragingsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableDelete3" id="rcustableDelete3" onchange="check_del('rcustable');" value="customeragingsummary#1" <?php if (isset($deleteper[0]->customeragingsummary)) {
                                                                                                                                                                                    if ($deleteper[0]->customeragingsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableView3" id="rcustableView3" onchange="check_vw('rcustable');" value="customeragingsummary#1" <?php if (isset($viewper[0]->customeragingsummary)) {
                                                                                                                                                                                if ($viewper[0]->customeragingsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustablePrint3" id="rcustablePrint3" onchange="check_pr('rcustable');" value="customeragingsummary#1" <?php if (isset($printper[0]->customeragingsummary)) {
                                                                                                                                                                                    if ($printper[0]->customeragingsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableExport3" id="rcustableExport3" onchange="check_ex('rcustable');" value="customeragingsummary#1" <?php if (isset($exportper[0]->customeragingsummary)) {
                                                                                                                                                                                    if ($exportper[0]->customeragingsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEmail3" id="rcustableEmail3" onchange="check_ml('rcustable');" value="customeragingsummary#1" <?php if (isset($emailper[0]->customeragingsummary)) {
                                                                                                                                                                                    if ($emailper[0]->customeragingsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Customer Aging Detail</td>
                                    <td> <input type="checkbox" name="rcustableAll4" id="rcustableAll4" onchange="check_all('rcustable',this);" value="rcustableAll4" /></td>

                                    <td> <input type="checkbox" disabled name="rcustableAdd4" id="rcustableAdd4" onchange="check_add('rcustable');" value="customeragingdetail#1" <?php if (isset($saveper[0]->customeragingdetail)) {
                                                                                                                                                                                if ($saveper[0]->customeragingdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEdit4" id="rcustableEdit4" onchange="check_edit('rcustable');" value="customeragingdetail#1" <?php if (isset($editper[0]->customeragingdetail)) {
                                                                                                                                                                                if ($editper[0]->customeragingdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableDelete4" id="rcustableDelete4" onchange="check_del('rcustable');" value="customeragingdetail#1" <?php if (isset($deleteper[0]->customeragingdetail)) {
                                                                                                                                                                                    if ($deleteper[0]->customeragingdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableView4" id="rcustableView4" onchange="check_vw('rcustable');" value="customeragingdetail#1" <?php if (isset($viewper[0]->customeragingdetail)) {
                                                                                                                                                                                if ($viewper[0]->customeragingdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustablePrint4" id="rcustablePrint4" onchange="check_pr('rcustable');" value="customeragingdetail#1" <?php if (isset($printper[0]->customeragingdetail)) {
                                                                                                                                                                                if ($printper[0]->customeragingdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rcustableExport4" id="rcustableExport4" onchange="check_ex('rcustable');" value="customeragingdetail#1" <?php if (isset($exportper[0]->customeragingdetail)) {
                                                                                                                                                                                    if ($exportper[0]->customeragingdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rcustableEmail4" id="rcustableEmail4" onchange="check_ml('rcustable');" value="customeragingdetail#1" <?php if (isset($emailper[0]->customeragingdetail)) {
                                                                                                                                                                                if ($emailper[0]->customeragingdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>

                            </table>
                        </div>
                    </div>

                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Sales list</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="rsaltable" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Sales Table</th>
                                    <th><input type="checkbox" name="rsaltableall" id="rsaltableall" value="1" onchange="checkall('rsaltable')" />&nbsp;All</th>
                                    <th><input type="checkbox" disabled  name="rsaltableadd" id="rsaltableadd" value="1" onchange="checkadd('rsaltable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" disabled name="rsaltableedit" id="rsaltableedit" value="1" onchange="checkedit('rsaltable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" disabled name="rsaltabledel" id="rsaltabledel" value="1" onchange="checkdel('rsaltable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="rsaltablevw" id="rsaltablevw" value="1" onchange="checkvw('rsaltable')" />&nbsp;View</th>
                                    <th><input type="checkbox" disabled name="rsaltablepr" id="rsaltablepr" value="1" onchange="checkpr('rsaltable')" />&nbsp;Print</th>
                                    <th><input type="checkbox" name="rsaltableex" id="rsaltableex" value="1" onchange="checkex('rsaltable')" />&nbsp;Export</th>
                                    <th><input type="checkbox" disabled name="rsaltableml" id="rsaltableml" value="1" onchange="checkml('rsaltable')" />&nbsp;Email</th>
                                </thead>
                                <tr>
                                    <td>Sales by Customer Summary</td>
                                    <td> <input type="checkbox" name="rsaltableAll0" id="rsaltableAll0" onchange="check_all('rsaltable',this);" value="rsaltableAll0" /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableAdd0" id="rsaltableAdd0" onchange="check_add('rsaltable');" value="salesbycustomersummary#1" <?php if (isset($saveper[0]->salesbycustomersummary)) {
                                                                                                                                                                                if ($saveper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit0" id="rsaltableEdit0" onchange="check_edit('rsaltable');" value="salesbycustomersummary#1" <?php if (isset($editper[0]->salesbycustomersummary)) {
                                                                                                                                                                                    if ($editper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete0" id="rsaltableDelete0" onchange="check_del('rsaltable');" value="salesbycustomersummary#1" <?php if (isset($deleteper[0]->salesbycustomersummary)) {
                                                                                                                                                                                        if ($deleteper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView0" id="rsaltableView0" onchange="check_vw('rsaltable');" value="salesbycustomersummary#1" <?php if (isset($viewper[0]->salesbycustomersummary)) {
                                                                                                                                                                                    if ($viewper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint0" id="rsaltablePrint0" onchange="check_pr('rsaltable');" value="salesbycustomersummary#1" <?php if (isset($printper[0]->salesbycustomersummary)) {
                                                                                                                                                                                    if ($printper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport0" id="rsaltableExport0" onchange="check_ex('rsaltable');" value="salesbycustomersummary#1" <?php if (isset($exportper[0]->salesbycustomersummary)) {
                                                                                                                                                                                        if ($exportper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail0" id="rsaltableEmail0" onchange="check_ml('rsaltable');" value="salesbycustomersummary#1" <?php if (isset($emailper[0]->salesbycustomersummary)) {
                                                                                                                                                                                    if ($emailper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Sales by Customer Detail</td>
                                    <td> <input type="checkbox" name="rsaltableAll1" id="rsaltableAll1" onchange="check_all('rsaltable',this);" value="rsaltableAll1" /></td>

                                    <td> <input type="checkbox" disabled name="rsaltableAdd1" id="rsaltableAdd1" onchange="check_add('rsaltable');" value="salesbycustomerdetail#1" <?php if (isset($saveper[0]->salesbycustomerdetail)) {
                                                                                                                                                                                if ($saveper[0]->salesbycustomerdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit1" id="rsaltableEdit1" onchange="check_edit('rsaltable');" value="salesbycustomerdetail#1" <?php if (isset($editper[0]->salesbycustomerdetail)) {
                                                                                                                                                                                    if ($editper[0]->salesbycustomerdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete1" id="rsaltableDelete1" onchange="check_del('rsaltable');" value="salesbycustomerdetail#1" <?php if (isset($deleteper[0]->salesbycustomerdetail)) {
                                                                                                                                                                                        if ($deleteper[0]->salesbycustomersummary > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView1" id="rsaltableView1" onchange="check_vw('rsaltable');" value="salesbycustomerdetail#1" <?php if (isset($viewper[0]->salesbycustomerdetail)) {
                                                                                                                                                                                if ($viewper[0]->salesbycustomerdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint1" id="rsaltablePrint1" onchange="check_pr('rsaltable');" value="salesbycustomerdetail#1" <?php if (isset($printper[0]->salesbycustomerdetail)) {
                                                                                                                                                                                    if ($printper[0]->salesbycustomerdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport1" id="rsaltableExport1" onchange="check_ex('rsaltable');" value="salesbycustomerdetail#1" <?php if (isset($exportper[0]->salesbycustomerdetail)) {
                                                                                                                                                                                    if ($exportper[0]->salesbycustomerdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail1" id="rsaltableEmail1" onchange="check_ml('rsaltable');" value="salesbycustomerdetail#1" <?php if (isset($emailper[0]->salesbycustomerdetail)) {
                                                                                                                                                                                    if ($emailper[0]->salesbycustomerdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Sales by Item Summary</td>
                                    <td> <input type="checkbox" name="rsaltableAll2" id="rsaltableAll2" onchange="check_all('rsaltable',this);" value="rsaltableAll2" /></td>

                                    <td> <input type="checkbox" disabled name="rsaltableAdd2" id="rsaltableAdd2" onchange="check_add('rsaltable');" value="salesbyitemsummary#1" <?php if (isset($saveper[0]->salesbyitemsummary)) {
                                                                                                                                                                            if ($saveper[0]->salesbyitemsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit2" id="rsaltableEdit2" onchange="check_edit('rsaltable');" value="salesbyitemsummary#1" <?php if (isset($editper[0]->salesbyitemsummary)) {
                                                                                                                                                                                if ($editper[0]->salesbyitemsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete2" id="rsaltableDelete2" onchange="check_del('rsaltable');" value="salesbyitemsummary#1" <?php if (isset($deleteper[0]->salesbyitemsummary)) {
                                                                                                                                                                                    if ($deleteper[0]->salesbyitemsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView2" id="rsaltableView2" onchange="check_vw('rsaltable');" value="salesbyitemsummary#1" <?php if (isset($viewper[0]->salesbyitemsummary)) {
                                                                                                                                                                                if ($viewper[0]->salesbyitemsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint2" id="rsaltablePrint2" onchange="check_pr('rsaltable');" value="salesbyitemsummary#1" <?php if (isset($printper[0]->salesbyitemsummary)) {
                                                                                                                                                                                if ($printper[0]->salesbyitemsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport2" id="rsaltableExport2" onchange="check_ex('rsaltable');" value="salesbyitemsummary#1" <?php if (isset($exportper[0]->salesbyitemsummary)) {
                                                                                                                                                                                    if ($exportper[0]->salesbyitemsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail2" id="rsaltableEmail2" onchange="check_ml('rsaltable');" value="salesbyitemsummary#1" <?php if (isset($emailper[0]->salesbyitemsummary)) {
                                                                                                                                                                                if ($emailper[0]->salesbyitemsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Sales by Item Detail</td>
                                    <td> <input type="checkbox" name="rsaltableAll3" id="rsaltableAll3" onchange="check_all('rsaltable',this);" value="rsaltableAll3" /></td>

                                    <td> <input type="checkbox" disabled name="rsaltableAdd3" id="rsaltableAdd3" onchange="check_add('rsaltable');" value="salesbyitemdetail#1" <?php if (isset($saveper[0]->salesbyitemdetail)) {
                                                                                                                                                                            if ($saveper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit3" id="rsaltableEdit3" onchange="check_edit('rsaltable');" value="salesbyitemdetail#1" <?php if (isset($editper[0]->salesbyitemdetail)) {
                                                                                                                                                                                if ($editper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete3" id="rsaltableDelete3" onchange="check_del('rsaltable');" value="salesbyitemdetail#1" <?php if (isset($deleteper[0]->salesbyitemdetail)) {
                                                                                                                                                                                    if ($deleteper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView3" id="rsaltableView3" onchange="check_vw('rsaltable');" value="salesbyitemdetail#1" <?php if (isset($viewper[0]->salesbyitemdetail)) {
                                                                                                                                                                            if ($viewper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint3" id="rsaltablePrint3" onchange="check_pr('rsaltable');" value="salesbyitemdetail#1" <?php if (isset($printper[0]->salesbyitemdetail)) {
                                                                                                                                                                                if ($printper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport3" id="rsaltableExport3" onchange="check_ex('rsaltable');" value="salesbyitemdetail#1" <?php if (isset($exportper[0]->salesbyitemdetail)) {
                                                                                                                                                                                if ($exportper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail3" id="rsaltableEmail3" onchange="check_ml('rsaltable');" value="salesbyitemdetail#1" <?php if (isset($emailper[0]->salesbyitemdetail)) {
                                                                                                                                                                                if ($emailper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Sales by Rep Summary</td>
                                    <td> <input type="checkbox" name="rsaltableAll4" id="rsaltableAll4" onchange="check_all('rsaltable',this);" value="rsaltableAll4" /></td>

                                    <td> <input type="checkbox" disabled name="rsaltableAdd4" id="rsaltableAdd4" onchange="check_add('rsaltable');" value="salesbyrepsummary#1" <?php if (isset($saveper[0]->salesbyrepsummary)) {
                                                                                                                                                                            if ($saveper[0]->salesbyrepsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit4" id="rsaltableEdit4" onchange="check_edit('rsaltable');" value="salesbyrepsummary#1" <?php if (isset($editper[0]->salesbyrepsummary)) {
                                                                                                                                                                                if ($editper[0]->salesbyrepsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete4" id="rsaltableDelete4" onchange="check_del('rsaltable');" value="salesbyrepsummary#1" <?php if (isset($deleteper[0]->salesbyrepsummary)) {
                                                                                                                                                                                    if ($deleteper[0]->salesbyrepsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView4" id="rsaltableView4" onchange="check_vw('rsaltable');" value="salesbyrepsummary#1" <?php if (isset($viewper[0]->salesbyrepsummary)) {
                                                                                                                                                                            if ($viewper[0]->salesbyitemdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint4" id="rsaltablePrint4" onchange="check_pr('rsaltable');" value="salesbyrepsummary#1" <?php if (isset($printper[0]->salesbyrepsummary)) {
                                                                                                                                                                                if ($printper[0]->salesbyrepsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport4" id="rsaltableExport4" onchange="check_ex('rsaltable');" value="salesbyrepsummary#1" <?php if (isset($exportper[0]->salesbyrepsummary)) {
                                                                                                                                                                                if ($exportper[0]->salesbyrepsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail4" id="rsaltableEmail4" onchange="check_ml('rsaltable');" value="salesbyrepsummary#1" <?php if (isset($emailper[0]->salesbyrepsummary)) {
                                                                                                                                                                                if ($emailper[0]->salesbyrepsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Sales by Rep Detail</td>
                                    <td> <input type="checkbox" name="rsaltableAll5" id="rsaltableAll5" onchange="check_all('rsaltable',this);" value="rsaltableAll5" /></td>

                                    <td> <input type="checkbox" disabled name="rsaltableAdd5" id="rsaltableAdd5" onchange="check_add('rsaltable');" value="salesbyrepdetail#1" <?php if (isset($saveper[0]->salesbyrepdetail)) {
                                                                                                                                                                            if ($saveper[0]->salesbyrepdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit5" id="rsaltableEdit5" onchange="check_edit('rsaltable');" value="salesbyrepdetail#1" <?php if (isset($editper[0]->salesbyrepdetail)) {
                                                                                                                                                                                if ($editper[0]->salesbyrepdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete5" id="rsaltableDelete5" onchange="check_del('rsaltable');" value="salesbyrepdetail#1" <?php if (isset($deleteper[0]->salesbyrepdetail)) {
                                                                                                                                                                                if ($deleteper[0]->salesbyrepdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView5" id="rsaltableView5" onchange="check_vw('rsaltable');" value="salesbyrepdetail#1" <?php if (isset($viewper[0]->salesbyrepdetail)) {
                                                                                                                                                                            if ($viewper[0]->salesbyrepdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint5" id="rsaltablePrint5" onchange="check_pr('rsaltable');" value="salesbyrepdetail#1" <?php if (isset($printper[0]->salesbyrepdetail)) {
                                                                                                                                                                                if ($printper[0]->salesbyrepdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport5" id="rsaltableExport5" onchange="check_ex('rsaltable');" value="salesbyrepdetail#1" <?php if (isset($exportper[0]->salesbyrepdetail)) {
                                                                                                                                                                                if ($exportper[0]->salesbyrepdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail5" id="rsaltableEmail5" onchange="check_ml('rsaltable');" value="salesbyrepdetail#1" <?php if (isset($emailper[0]->salesbyrepdetail)) {
                                                                                                                                                                                if ($emailper[0]->salesbyrepdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                             
                                <tr>
                                    <td>Sales by Site Summary</td>
                                    <td> <input type="checkbox" name="rsaltableAll8" id="rsaltableAll8" onchange="check_all('rsaltable',this);" value="rsaltableAll8" /></td>


                                    <td> <input type="checkbox" disabled name="rsaltableAdd8" id="rsaltableAdd8" onchange="check_add('rsaltable');" value="salesbysitesummary#1" <?php if (isset($saveper[0]->salesbysitesummary)) {
                                                                                                                                                                            if ($saveper[0]->salesbysitesummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit8" id="rsaltableEdit8" onchange="check_edit('rsaltable');" value="salesbysitesummary#1" <?php if (isset($editper[0]->salesbysitesummary)) {
                                                                                                                                                                                if ($editper[0]->salesbysitesummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete8" id="rsaltableDelete8" onchange="check_del('rsaltable');" value="salesbysitesummary#1" <?php if (isset($deleteper[0]->salesbysitesummary)) {
                                                                                                                                                                                    if ($deleteper[0]->salesbysitesummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView8" id="rsaltableView8" onchange="check_vw('rsaltable');" value="salesbysitesummary#1" <?php if (isset($viewper[0]->salesbysitesummary)) {
                                                                                                                                                                                if ($viewper[0]->salesbysitesummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint8" id="rsaltablePrint8" onchange="check_pr('rsaltable');" value="salesbysitesummary#1" <?php if (isset($printper[0]->salesbysitesummary)) {
                                                                                                                                                                                if ($printper[0]->salesbysitesummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport8" id="rsaltableExport8" onchange="check_ex('rsaltable');" value="salesbysitesummary#1" <?php if (isset($exportper[0]->salesbysitesummary)) {
                                                                                                                                                                                    if ($exportper[0]->salesbysitesummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail8" id="rsaltableEmail8" onchange="check_ml('rsaltable');" value="salesbysitesummary#1" <?php if (isset($emailper[0]->salesbysitesummary)) {
                                                                                                                                                                                if ($emailper[0]->salesbysitesummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Sales by Site Detail</td>
                                    <td> <input type="checkbox" name="rsaltableAll9" id="rsaltableAll9" onchange="check_all('rsaltable',this);" value="rsaltableAll9" /></td>

                                    <td> <input type="checkbox" disabled name="rsaltableAdd9" id="rsaltableAdd9" onchange="check_add('rsaltable');" value="salesbysitedetail#1" <?php if (isset($saveper[0]->salesbysitedetail)) {
                                                                                                                                                                            if ($saveper[0]->salesbysitedetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEdit9" id="rsaltableEdit9" onchange="check_edit('rsaltable');" value="salesbysitedetail#1" <?php if (isset($editper[0]->salesbysitedetail)) {
                                                                                                                                                                                if ($editper[0]->salesbysitedetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableDelete9" id="rsaltableDelete9" onchange="check_del('rsaltable');" value="salesbysitedetail#1" <?php if (isset($deleteper[0]->salesbysitedetail)) {
                                                                                                                                                                                    if ($deleteper[0]->salesbysitedetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableView9" id="rsaltableView9" onchange="check_vw('rsaltable');" value="salesbysitedetail#1" <?php if (isset($viewper[0]->salesbysitedetail)) {
                                                                                                                                                                            if ($viewper[0]->salesbysitedetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltablePrint9" id="rsaltablePrint9" onchange="check_pr('rsaltable');" value="salesbysitedetail#1" <?php if (isset($printper[0]->salesbysitedetail)) {
                                                                                                                                                                                if ($printper[0]->salesbysitedetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rsaltableExport9" id="rsaltableExport9" onchange="check_ex('rsaltable');" value="salesbysitedetail#1" <?php if (isset($exportper[0]->salesbysitedetail)) {
                                                                                                                                                                                if ($exportper[0]->salesbysitedetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rsaltableEmail9" id="rsaltableEmail9" onchange="check_ml('rsaltable');" value="salesbysitedetail#1" <?php if (isset($emailper[0]->salesbysitedetail)) {
                                                                                                                                                                                if ($emailper[0]->salesbysitedetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Inventory list</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="rintable" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Inventory Table</th>
                                    <th><input type="checkbox" name="rintableall" id="rintableall" value="1" onchange="checkall('rintable')" />&nbsp;All</th>
                                    <th><input type="checkbox" disabled name="rintableadd" id="rintableadd" value="1" onchange="checkadd('rintable')" />&nbsp;Add</th>
                                    <th><input type="checkbox" disabled name="rintableedit" id="rintableedit" value="1" onchange="checkedit('rintable')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" disabled name="rintabledel" id="rintabledel" value="1" onchange="checkdel('rintable')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="rintablevw" id="rintablevw" value="1" onchange="checkvw('rintable')" />&nbsp;View</th>
                                    <th><input type="checkbox" disabled name="rintablepr" id="rintablepr" value="1" onchange="checkpr('rintable')" />&nbsp;Print</th>
                                    <th><input type="checkbox" name="rintableex" id="rintableex" value="1" onchange="checkex('rintable')" />&nbsp;Export</th>
                                    <th><input type="checkbox" disabled name="rintableml" id="rintableml" value="1" onchange="checkml('rintable')" />&nbsp;Email</th>
                                </thead>
                                <tr>
                                    <td>Stock Valuation Summary</td>
                                    <td> <input type="checkbox" name="rintableAll0" id="rintableAll0" onchange="check_all('rintable',this);" value="rintableAll0" /></td>
                                    <td> <input type="checkbox" disabled name="rintableAdd0" id="rintableAdd0" onchange="check_add('rintable');" value="stockvaluationsummary#1" <?php if (isset($saveper[0]->stockvaluationsummary)) {
                                                                                                                                                                            if ($saveper[0]->stockvaluationsummary > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEdit0" id="rintableEdit0" onchange="check_edit('rintable');" value="stockvaluationsummary#1" <?php if (isset($editper[0]->stockvaluationsummary)) {
                                                                                                                                                                                if ($editper[0]->stockvaluationsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableDelete0" id="rintableDelete0" onchange="check_del('rintable');" value="stockvaluationsummary#1" <?php if (isset($deleteper[0]->stockvaluationsummary)) {
                                                                                                                                                                                    if ($deleteper[0]->stockvaluationsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rintableView0" id="rintableView0" onchange="check_vw('rintable');" value="stockvaluationsummary#1" <?php if (isset($viewper[0]->stockvaluationsummary)) {
                                                                                                                                                                                if ($viewper[0]->stockvaluationsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintablePrint0" id="rintablePrint0" onchange="check_pr('rintable');" value="stockvaluationsummary#1" <?php if (isset($printper[0]->stockvaluationsummary)) {
                                                                                                                                                                                if ($printper[0]->stockvaluationsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rintableExport0" id="rintableExport0" onchange="check_ex('rintable');" value="stockvaluationsummary#1" <?php if (isset($exportper[0]->stockvaluationsummary)) {
                                                                                                                                                                                    if ($exportper[0]->stockvaluationsummary > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEmail0" id="rintableEmail0" onchange="check_ml('rintable');" value="stockvaluationsummary#1" <?php if (isset($emailper[0]->stockvaluationsummary)) {
                                                                                                                                                                                if ($emailper[0]->stockvaluationsummary > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Stock Valuation Detail</td>
                                    <td> <input type="checkbox" name="rintableAll1" id="rintableAll1" onchange="check_all('rintable',this);" value="rintableAll1" /></td>


                                    <td> <input type="checkbox" disabled name="rintableAdd1" id="rintableAdd1" onchange="check_add('rintable');" value="stockvaluationdetail#1" <?php if (isset($saveper[0]->stockvaluationdetail)) {
                                                                                                                                                                            if ($saveper[0]->stockvaluationdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEdit1" id="rintableEdit1" onchange="check_edit('rintable');" value="stockvaluationdetail#1" <?php if (isset($editper[0]->stockvaluationdetail)) {
                                                                                                                                                                                if ($editper[0]->stockvaluationdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableDelete1" id="rintableDelete1" onchange="check_del('rintable');" value="stockvaluationdetail#1" <?php if (isset($deleteper[0]->stockvaluationdetail)) {
                                                                                                                                                                                    if ($deleteper[0]->stockvaluationdetail > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rintableView1" id="rintableView1" onchange="check_vw('rintable');" value="stockvaluationdetail#1" <?php if (isset($viewper[0]->stockvaluationdetail)) {
                                                                                                                                                                            if ($viewper[0]->stockvaluationdetail > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintablePrint1" id="rintablePrint1" onchange="check_pr('rintable');" value="stockvaluationdetail#1" <?php if (isset($printper[0]->stockvaluationdetail)) {
                                                                                                                                                                                if ($printper[0]->stockvaluationdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" name="rintableExport1" id="rintableExport1" onchange="check_ex('rintable');" value="stockvaluationdetail#1" <?php if (isset($exportper[0]->stockvaluationdetail)) {
                                                                                                                                                                                if ($exportper[0]->stockvaluationdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEmail1" id="rintableEmail1" onchange="check_ml('rintable');" value="stockvaluationdetail#1" <?php if (isset($emailper[0]->stockvaluationdetail)) {
                                                                                                                                                                                if ($emailper[0]->stockvaluationdetail > 0) {
                                                                                                                                                                                    echo "checked";
                                                                                                                                                                                }
                                                                                                                                                                            } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Stock Valuation Detail by Site</td>
                                    <td> <input type="checkbox" name="rintableAll2" id="rintableAll2" onchange="check_all('rintable',this);" value="rintableAll2" /></td>

                                    <td> <input type="checkbox" disabled name="rintableAdd2" id="rintableAdd2" onchange="check_add('rintable');" value="stockvaluationdetailbysite#1" <?php if (isset($saveper[0]->stockvaluationdetailbysite)) {
                                                                                                                                                                                    if ($saveper[0]->stockvaluationdetailbysite > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEdit2" id="rintableEdit2" onchange="check_edit('rintable');" value="stockvaluationdetailbysite#1" <?php if (isset($editper[0]->stockvaluationdetailbysite)) {
                                                                                                                                                                                    if ($editper[0]->stockvaluationdetailbysite > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableDelete2" id="rintableDelete2" onchange="check_del('rintable');" value="stockvaluationdetailbysite#1" <?php if (isset($deleteper[0]->stockvaluationdetailbysite)) {
                                                                                                                                                                                        if ($deleteper[0]->stockvaluationdetailbysite > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rintableView2" id="rintableView2" onchange="check_vw('rintable');" value="stockvaluationdetailbysite#1" <?php if (isset($viewper[0]->stockvaluationdetailbysite)) {
                                                                                                                                                                                    if ($viewper[0]->stockvaluationdetailbysite > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintablePrint2" id="rintablePrint2" onchange="check_pr('rintable');" value="stockvaluationdetailbysite#1" <?php if (isset($printper[0]->stockvaluationdetailbysite)) {
                                                                                                                                                                                    if ($printper[0]->stockvaluationdetailbysite > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" name="rintableExport2" id="rintableExport2" onchange="check_ex('rintable');" value="stockvaluationdetailbysite#1" <?php if (isset($exportper[0]->stockvaluationdetailbysite)) {
                                                                                                                                                                                        if ($exportper[0]->stockvaluationdetailbysite > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEmail2" id="rintableEmail2" onchange="check_ml('rintable');" value="stockvaluationdetailbysite#1" <?php if (isset($emailper[0]->stockvaluationdetailbysite)) {
                                                                                                                                                                                    if ($emailper[0]->stockvaluationdetailbysite > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                </tr>
                                <tr>
                                    <td>Stock Valuation Summary by Site</td>
                                    <td> <input type="checkbox" name="rintableAll3" id="rintableAll3" onchange="check_all('rintable',this);" value="rintableAll3" /></td>

                                    <td> <input type="checkbox" disabled name="rintableAdd3" id="rintableAdd3" onchange="check_add('rintable');" value="stockvaluationsummarybysite#1" <?php if (isset($saveper[0]->stockvaluationsummarybysite)) {
                                                                                                                                                                                    if ($saveper[0]->stockvaluationsummarybysite > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEdit3" id="rintableEdit3" onchange="check_edit('rintable');" value="stockvaluationsummarybysite#1" <?php if (isset($editper[0]->stockvaluationsummarybysite)) {
                                                                                                                                                                                        if ($editper[0]->stockvaluationsummarybysite > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableDelete3" id="rintableDelete3" onchange="check_del('rintable');" value="stockvaluationsummarybysite#1" <?php if (isset($deleteper[0]->stockvaluationsummarybysite)) {
                                                                                                                                                                                        if ($deleteper[0]->stockvaluationsummarybysite > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rintableView3" id="rintableView3" onchange="check_vw('rintable');" value="stockvaluationsummarybysite#1" <?php if (isset($viewper[0]->stockvaluationsummarybysite)) {
                                                                                                                                                                                    if ($viewper[0]->stockvaluationsummarybysite > 0) {
                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                    }
                                                                                                                                                                                } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintablePrint3" id="rintablePrint3" onchange="check_pr('rintable');" value="stockvaluationsummarybysite#1" <?php if (isset($printper[0]->stockvaluationsummarybysite)) {
                                                                                                                                                                                        if ($printper[0]->stockvaluationsummarybysite > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" name="rintableExport3" id="rintableExport3" onchange="check_ex('rintable');" value="stockvaluationsummarybysite#1" <?php if (isset($exportper[0]->stockvaluationsummarybysite)) {
                                                                                                                                                                                        if ($exportper[0]->stockvaluationsummarybysite > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                    <td> <input type="checkbox" disabled name="rintableEmail3" id="rintableEmail3" onchange="check_ml('rintable');" value="stockvaluationsummarybysite#1" <?php if (isset($emailper[0]->stockvaluationsummarybysite)) {
                                                                                                                                                                                        if ($emailper[0]->stockvaluationsummarybysite > 0) {
                                                                                                                                                                                            echo "checked";
                                                                                                                                                                                        }
                                                                                                                                                                                    } ?> /></td>
                                </tr>
                                
                            </table>
                        </div>
                    </div>


                    <!-- NEW TABLE FOR REPORTS -->

                    <div class="box box-primary col-sm-12 collapsed-box">
                        <div class="box-header with-border">
                            <span><i class="icon-folder-open fa fa-th "></i>
                                <h3 class="box-title">&nbsp;Posting Reports</h3>
                            </span>
                            <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="box-body well">
                            <table id="postingreports" class="table table-responsive table-bordered" style="background-color: white;">
                                <thead>
                                    <th style="width: 300px;">Posting Reports Table</th>
                                    <th><input type="checkbox" name="postingreportsall" id="postingreportsall" value="1" onchange="checkall('postingreports')" />&nbsp;All</th>
                                    <th><input type="checkbox" disabled name="postingreportsadd" id="postingreportsadd" value="1" onchange="checkadd('postingreports')" />&nbsp;Add</th>
                                    <th><input type="checkbox" disabled name="postingreportsedit" id="postingreportsedit" value="1" onchange="checkedit('postingreports')" />&nbsp;Edit</th>
                                    <th><input type="checkbox" disabled name="postingreportsdel" id="postingreportsdel" value="1" onchange="checkdel('postingreports')" />&nbsp;Delete</th>
                                    <th><input type="checkbox" name="postingreportsvw" id="postingreportsvw" value="1" onchange="checkvw('postingreports')" />&nbsp;View</th>
                                    <th><input type="checkbox" disabled name="postingreportspr" id="postingreportspr" value="1" onchange="checkpr('postingreports')" />&nbsp;Print</th>
                                    <th><input type="checkbox" name="postingreportsex" id="postingreportsex" value="1" onchange="checkex('postingreports')" />&nbsp;Export</th>
                                    <th><input type="checkbox" disabled name="postingreportsml" id="postingreportsml" value="1" onchange="checkml('postingreports')" />&nbsp;Email</th>
                                </thead>

                                <tr>
                                    <td> GRN</td>
                                    <td> <input type="checkbox" name="postingreportsAll0"    id="postingreportsAll0"     onchange="check_all('postingreports',this);"   value="postingreportsAll0"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd0"    id="postingreportsAdd0"     onchange="check_add('postingreports');"   value="grnreport#1" <?php if(isset($saveper[0]->grnreport)){if($saveper[0]->grnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit0"   id="postingreportsEdit0"    onchange="check_edit('postingreports');"  value="grnreport#1" <?php if(isset($editper[0]->grnreport)){if($editper[0]->grnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete0" id="postingreportsDelete0"  onchange="check_del('postingreports');"   value="grnreport#1" <?php if(isset($deleteper[0]->grnreport)){if($deleteper[0]->grnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView0"   id="postingreportsView0"    onchange="check_vw('postingreports');"    value="grnreport#1" <?php if(isset($viewper[0]->grnreport)){if($viewper[0]->grnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint0"  id="postingreportsPrint0"   onchange="check_pr('postingreports');"    value="grnreport#1" <?php if(isset($printper[0]->grnreport)){if($printper[0]->grnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport0" id="postingreportsExport0"  onchange="check_ex('postingreports');"    value="grnreport#1" <?php if(isset($exportper[0]->grnreport)){if($exportper[0]->grnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail0"  id="postingreportsEmail0"   onchange="check_ml('postingreports');"    value="grnreport#1" <?php if(isset($emailper[0]->grnreport)){if($emailper[0]->grnreport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr hidden>
                                    <td> GRN Return</td>
                                    <td> <input type="checkbox" name="postingreportsAll1"    id="postingreportsAll1"     onchange="check_all('postingreports',this);"   value="postingreportsAll1"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd1"    id="postingreportsAdd1"     onchange="check_add('postingreports');"   value="grnreturnreport#1" <?php if(isset($saveper[0]->grnreturnreport)){if($saveper[0]->grnreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit1"   id="postingreportsEdit1"    onchange="check_edit('postingreports');"  value="grnreturnreport#1" <?php if(isset($editper[0]->grnreturnreport)){if($editper[0]->grnreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete1" id="postingreportsDelete1"  onchange="check_del('postingreports');"   value="grnreturnreport#1" <?php if(isset($deleteper[0]->grnreturnreport)){if($deleteper[0]->grnreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView1"   id="postingreportsView1"    onchange="check_vw('postingreports');"    value="grnreturnreport#1" <?php if(isset($viewper[0]->grnreturnreport)){if($viewper[0]->grnreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint1"  id="postingreportsPrint1"   onchange="check_pr('postingreports');"    value="grnreturnreport#1" <?php if(isset($printper[0]->grnreturnreport)){if($printper[0]->grnreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport1" id="postingreportsExport1"  onchange="check_ex('postingreports');"    value="grnreturnreport#1" <?php if(isset($exportper[0]->grnreturnreport)){if($exportper[0]->grnreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail1"  id="postingreportsEmail1"   onchange="check_ml('postingreports');"    value="grnreturnreport#1" <?php if(isset($emailper[0]->grnreturnreport)){if($emailper[0]->grnreturnreport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr hidden>
                                    <td> Cash Invoice</td>
                                    <td> <input type="checkbox" name="postingreportsAll2"    id="postingreportsAll2"     onchange="check_all('postingreports',this);"   value="postingreportsAll2"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd2"    id="postingreportsAdd2"     onchange="check_add('postingreports');"   value="cashinvoicereport#1" <?php if(isset($saveper[0]->cashinvoicereport)){if($saveper[0]->cashinvoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit2"   id="postingreportsEdit2"    onchange="check_edit('postingreports');"  value="cashinvoicereport#1" <?php if(isset($editper[0]->cashinvoicereport)){if($editper[0]->cashinvoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete2" id="postingreportsDelete2"  onchange="check_del('postingreports');"   value="cashinvoicereport#1" <?php if(isset($deleteper[0]->cashinvoicereport)){if($deleteper[0]->cashinvoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView2"   id="postingreportsView2"    onchange="check_vw('postingreports');"    value="cashinvoicereport#1" <?php if(isset($viewper[0]->cashinvoicereport)){if($viewper[0]->cashinvoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint2"  id="postingreportsPrint2"   onchange="check_pr('postingreports');"    value="cashinvoicereport#1" <?php if(isset($printper[0]->cashinvoicereport)){if($printper[0]->cashinvoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport2" id="postingreportsExport2"  onchange="check_ex('postingreports');"    value="cashinvoicereport#1" <?php if(isset($exportper[0]->cashinvoicereport)){if($exportper[0]->cashinvoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail2"  id="postingreportsEmail2"   onchange="check_ml('postingreports');"    value="cashinvoicereport#1" <?php if(isset($emailper[0]->cashinvoicereport)){if($emailper[0]->cashinvoicereport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr hidden>
                                    <td> Sales Return</td>
                                    <td> <input type="checkbox" name="postingreportsAll3"    id="postingreportsAll3"     onchange="check_all('postingreports',this);"   value="postingreportsAll3"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd3"    id="postingreportsAdd3"     onchange="check_add('postingreports');"   value="salesreturnreport#1" <?php if(isset($saveper[0]->salesreturnreport)){if($saveper[0]->salesreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit3"   id="postingreportsEdit3"    onchange="check_edit('postingreports');"  value="salesreturnreport#1" <?php if(isset($editper[0]->salesreturnreport)){if($editper[0]->salesreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete3" id="postingreportsDelete3"  onchange="check_del('postingreports');"   value="salesreturnreport#1" <?php if(isset($deleteper[0]->salesreturnreport)){if($deleteper[0]->salesreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView3"   id="postingreportsView3"    onchange="check_vw('postingreports');"    value="salesreturnreport#1" <?php if(isset($viewper[0]->salesreturnreport)){if($viewper[0]->salesreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint3"  id="postingreportsPrint3"   onchange="check_pr('postingreports');"    value="salesreturnreport#1" <?php if(isset($printper[0]->salesreturnreport)){if($printper[0]->salesreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport3" id="postingreportsExport3"  onchange="check_ex('postingreports');"    value="salesreturnreport#1" <?php if(isset($exportper[0]->salesreturnreport)){if($exportper[0]->salesreturnreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail3"  id="postingreportsEmail3"   onchange="check_ml('postingreports');"    value="salesreturnreport#1" <?php if(isset($emailper[0]->salesreturnreport)){if($emailper[0]->salesreturnreport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr>
                                    <td> Bill Report</td>
                                    <td> <input type="checkbox" name="postingreportsAll4"    id="postingreportsAll4"     onchange="check_all('postingreports',this);"   value="postingreportsAll4"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd4"    id="postingreportsAdd4"     onchange="check_add('postingreports');"   value="billreport#1" <?php if(isset($saveper[0]->billreport)){if($saveper[0]->billreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit4"   id="postingreportsEdit4"    onchange="check_edit('postingreports');"  value="billreport#1" <?php if(isset($editper[0]->billreport)){if($editper[0]->billreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete4" id="postingreportsDelete4"  onchange="check_del('postingreports');"   value="billreport#1" <?php if(isset($deleteper[0]->billreport)){if($deleteper[0]->billreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView4"   id="postingreportsView4"    onchange="check_vw('postingreports');"    value="billreport#1" <?php if(isset($viewper[0]->billreport)){if($viewper[0]->billreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint4"  id="postingreportsPrint4"   onchange="check_pr('postingreports');"    value="billreport#1" <?php if(isset($printper[0]->billreport)){if($printper[0]->billreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport4" id="postingreportsExport4"  onchange="check_ex('postingreports');"    value="billreport#1" <?php if(isset($exportper[0]->billreport)){if($exportper[0]->billreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail4"  id="postingreportsEmail4"   onchange="check_ml('postingreports');"    value="billreport#1" <?php if(isset($emailper[0]->billreport)){if($emailper[0]->billreport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr hidden>
                                    <td> Customer Payment</td>
                                    <td> <input type="checkbox" name="postingreportsAll5"    id="postingreportsAll5"     onchange="check_all('postingreports',this);"   value="postingreportsAll5"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd5"    id="postingreportsAdd5"     onchange="check_add('postingreports');"   value="cuspayreport#1" <?php if(isset($saveper[0]->cuspayreport)){if($saveper[0]->cuspayreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit5"   id="postingreportsEdit5"    onchange="check_edit('postingreports');"  value="cuspayreport#1" <?php if(isset($editper[0]->cuspayreport)){if($editper[0]->cuspayreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete5" id="postingreportsDelete5"  onchange="check_del('postingreports');"   value="cuspayreport#1" <?php if(isset($deleteper[0]->cuspayreport)){if($deleteper[0]->cuspayreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView5"   id="postingreportsView5"    onchange="check_vw('postingreports');"    value="cuspayreport#1" <?php if(isset($viewper[0]->cuspayreport)){if($viewper[0]->cuspayreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint5"  id="postingreportsPrint5"   onchange="check_pr('postingreports');"    value="cuspayreport#1" <?php if(isset($printper[0]->cuspayreport)){if($printper[0]->cuspayreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport5" id="postingreportsExport5"  onchange="check_ex('postingreports');"    value="cuspayreport#1" <?php if(isset($exportper[0]->cuspayreport)){if($exportper[0]->cuspayreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail5"  id="postingreportsEmail5"   onchange="check_ml('postingreports');"    value="cuspayreport#1" <?php if(isset($emailper[0]->cuspayreport)){if($emailper[0]->cuspayreport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr hidden>
                                    <td> Paybill</td>
                                    <td> <input type="checkbox" name="postingreportsAll6"    id="postingreportsAll6"     onchange="check_all('postingreports',this);"   value="postingreportsAll6"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd6"    id="postingreportsAdd6"     onchange="check_add('postingreports');"   value="paybillreport#1" <?php if(isset($saveper[0]->paybillreport)){if($saveper[0]->paybillreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit6"   id="postingreportsEdit6"    onchange="check_edit('postingreports');"  value="paybillreport#1" <?php if(isset($editper[0]->paybillreport)){if($editper[0]->paybillreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete6" id="postingreportsDelete6"  onchange="check_del('postingreports');"   value="paybillreport#1" <?php if(isset($deleteper[0]->paybillreport)){if($deleteper[0]->paybillreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView6"   id="postingreportsView6"    onchange="check_vw('postingreports');"    value="paybillreport#1" <?php if(isset($viewper[0]->paybillreport)){if($viewper[0]->paybillreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint6"  id="postingreportsPrint6"   onchange="check_pr('postingreports');"    value="paybillreport#1" <?php if(isset($printper[0]->paybillreport)){if($printper[0]->paybillreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport6" id="postingreportsExport6"  onchange="check_ex('postingreports');"    value="paybillreport#1" <?php if(isset($exportper[0]->paybillreport)){if($exportper[0]->paybillreport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail6"  id="postingreportsEmail6"   onchange="check_ml('postingreports');"    value="paybillreport#1" <?php if(isset($emailper[0]->paybillreport)){if($emailper[0]->paybillreport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr>
                                    <td> Invoice</td>
                                    <td> <input type="checkbox" name="postingreportsAll9"    id="postingreportsAll9"     onchange="check_all('postingreports',this);"   value="postingreportsAll9"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd9"    id="postingreportsAdd9"     onchange="check_add('postingreports');"   value="invoicereport#1" <?php if(isset($saveper[0]->invoicereport)){if($saveper[0]->invoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit9"   id="postingreportsEdit9"    onchange="check_edit('postingreports');"  value="invoicereport#1" <?php if(isset($editper[0]->invoicereport)){if($editper[0]->invoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete9" id="postingreportsDelete9"  onchange="check_del('postingreports');"   value="invoicereport#1" <?php if(isset($deleteper[0]->invoicereport)){if($deleteper[0]->invoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView9"   id="postingreportsView9"    onchange="check_vw('postingreports');"    value="invoicereport#1" <?php if(isset($viewper[0]->invoicereport)){if($viewper[0]->invoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint9"  id="postingreportsPrint9"   onchange="check_pr('postingreports');"    value="invoicereport#1" <?php if(isset($printper[0]->invoicereport)){if($printper[0]->invoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport9" id="postingreportsExport9"  onchange="check_ex('postingreports');"    value="invoicereport#1" <?php if(isset($exportper[0]->invoicereport)){if($exportper[0]->invoicereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail9"  id="postingreportsEmail9"   onchange="check_ml('postingreports');"    value="invoicereport#1" <?php if(isset($emailper[0]->invoicereport)){if($emailper[0]->invoicereport>0){echo "checked"; }} ?>/></td>
                                </tr>

                                <tr>
                                    <td> Issue Note</td>
                                    <td> <input type="checkbox" name="postingreportsAll10"    id="postingreportsAll10"     onchange="check_all('postingreports',this);"   value="postingreportsAll10"/></td>

                                    <td> <input type="checkbox" disabled name="postingreportsAdd10"    id="postingreportsAdd10"     onchange="check_add('postingreports');"   value="issuenotereport#1" <?php if(isset($saveper[0]->issuenotereport)){if($saveper[0]->issuenotereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEdit10"   id="postingreportsEdit10"    onchange="check_edit('postingreports');"  value="issuenotereport#1" <?php if(isset($editper[0]->issuenotereport)){if($editper[0]->issuenotereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsDelete10" id="postingreportsDelete10"  onchange="check_del('postingreports');"   value="issuenotereport#1" <?php if(isset($deleteper[0]->issuenotereport)){if($deleteper[0]->issuenotereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsView10"   id="postingreportsView10"    onchange="check_vw('postingreports');"    value="issuenotereport#1" <?php if(isset($viewper[0]->issuenotereport)){if($viewper[0]->issuenotereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsPrint10"  id="postingreportsPrint10"   onchange="check_pr('postingreports');"    value="issuenotereport#1" <?php if(isset($printper[0]->issuenotereport)){if($printper[0]->issuenotereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" name="postingreportsExport10" id="postingreportsExport10"  onchange="check_ex('postingreports');"    value="issuenotereport#1" <?php if(isset($exportper[0]->issuenotereport)){if($exportper[0]->issuenotereport>0){echo "checked"; }} ?>/></td>
                                    <td> <input type="checkbox" disabled name="postingreportsEmail10"  id="postingreportsEmail10"   onchange="check_ml('postingreports');"    value="issuenotereport#1" <?php if(isset($emailper[0]->issuenotereport)){if($emailper[0]->issuenotereport>0){echo "checked"; }} ?>/></td>
                                </tr>

                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <div class="box box-success col-sm-12 collapsed-box">
                <div class="box-header with-border">
                    <span><i class="icon-folder-open fa fa-th "></i>
                        <h3 class="box-title">&nbsp;Approval list</h3>
                    </span>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse" type="button">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body well">
                    <table id="apptable" class="table table-responsive table-bordered" style="background-color: white;">
                        <thead>
                            <th style="width: 300px;">Approval Table</th>
                            <th style="color:#ccc;"><input type="checkbox" name="apptableall" id="apptableall" value="1" onchange="checkall('apptable')" disabled style="color:#ccc;" />&nbsp;All</th>
                            <th><input type="checkbox" name="apptableadd" id="apptableadd" value="1" onchange="checkadd('apptable')" />&nbsp;Add</th>
                            <th style="color:#ccc;"><input type="checkbox" name="apptableedit" id="apptableedit" value="1" onchange="checkedit('apptable')" disabled style="color:#ccc;" />&nbsp;Edit</th>
                            <th style="color:#ccc;"><input type="checkbox" name="apptabledel" id="apptabledel" value="1" onchange="checkdel('apptable')" disabled style="color:#ccc;" />&nbsp;Delete</th>
                            <th><input type="checkbox" name="apptablevw" id="apptablevw" value="1" onchange="checkvw('apptable')" />&nbsp;View</th>
                            <th style="color:#ccc;"><input type="checkbox" name="apptablepr" id="apptablepr" value="1" onchange="checkpr('apptable')" disabled style="color:#ccc;" />&nbsp;Print</th>
                            <th style="color:#ccc;"><input type="checkbox" name="apptableex" id="apptableex" value="1" onchange="checkex('apptable')" disabled style="color:#ccc;" />&nbsp;Export</th>
                            <th style="color:#ccc;"><input type="checkbox" name="apptableml" id="apptableml" value="1" onchange="checkml('apptable')" disabled style="color:#ccc;" />&nbsp;Email</th>
                        </thead>
                        <tr>
                            <td>GRN</td>
                            <td> <input type="checkbox" name="apptableAll2" id="apptableAll2" disabled onchange="check_all('apptable',this);" value="apptableAll2" /></td>
                            <td> <input type="checkbox" name="apptableAdd2" id="apptableAdd2" onchange="check_add('apptable');" value="appgrn#1" <?php if (isset($saveper[0]->appgrn)) {
                                                                                                                                                        if ($saveper[0]->appgrn > 0) {
                                                                                                                                                            echo "checked";
                                                                                                                                                        }
                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableEdit2" id="apptableEdit2" disabled onchange="check_edit('apptable');" value="appgrn#1" <?php if (isset($editper[0]->appgrn)) {
                                                                                                                                                                    if ($editper[0]->appgrn > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" name="apptableDelete2" id="apptableDelete2" disabled onchange="check_del('apptable');" value="appgrn#1" <?php if (isset($deleteper[0]->appgrn)) {
                                                                                                                                                                    if ($deleteper[0]->appgrn > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" name="apptableView2" id="apptableView2" onchange="check_vw('apptable');" value="appgrn#1" <?php if (isset($viewper[0]->appgrn)) {
                                                                                                                                                        if ($viewper[0]->appgrn > 0) {
                                                                                                                                                            echo "checked";
                                                                                                                                                        }
                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptablePrint2" id="apptablePrint2" disabled onchange="check_pr('apptable');" value="appgrn#1" <?php if (isset($printper[0]->appgrn)) {
                                                                                                                                                                    if ($printper[0]->appgrn > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" name="apptableExport2" id="apptableExport2" disabled onchange="check_ex('apptable');" value="appgrn#1" <?php if (isset($exportper[0]->appgrn)) {
                                                                                                                                                                    if ($exportper[0]->appgrn > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" name="apptableEmail2" id="apptableEmail2" disabled onchange="check_ml('apptable');" value="appgrn#1" <?php if (isset($emailper[0]->appgrn)) {
                                                                                                                                                                    if ($emailper[0]->appgrn > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                        </tr>
                        <tr>
                            <td>Bill</td>
                            <td> <input type="checkbox" name="apptableAll3" id="apptableAll3" disabled onchange="check_all('apptable',this);" value="apptableAll3" /></td>
                            <td> <input type="checkbox" name="apptableAdd3" id="apptableAdd3" onchange="check_add('apptable');" value="appbill#1" <?php if (isset($saveper[0]->appbill)) {
                                                                                                                                                        if ($saveper[0]->appbill > 0) {
                                                                                                                                                            echo "checked";
                                                                                                                                                        }
                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableEdit3" id="apptableEdit3" disabled onchange="check_edit('apptable');" value="appbill#1" <?php if (isset($editper[0]->appbill)) {
                                                                                                                                                                    if ($editper[0]->appbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" name="apptableDelete3" id="apptableDelete3" disabled onchange="check_del('apptable');" value="appbill#1" <?php if (isset($deleteper[0]->appbill)) {
                                                                                                                                                                        if ($deleteper[0]->appbill > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableView3" id="apptableView3" onchange="check_vw('apptable');" value="appbill#1" <?php if (isset($viewper[0]->appbill)) {
                                                                                                                                                        if ($viewper[0]->appbill > 0) {
                                                                                                                                                            echo "checked";
                                                                                                                                                        }
                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptablePrint3" id="apptablePrint3" disabled onchange="check_pr('apptable');" value="appbill#1" <?php if (isset($printper[0]->appbill)) {
                                                                                                                                                                    if ($printper[0]->appbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" name="apptableExport3" id="apptableExport3" disabled onchange="check_ex('apptable');" value="appbill#1" <?php if (isset($exportper[0]->appbill)) {
                                                                                                                                                                    if ($exportper[0]->appbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                            <td> <input type="checkbox" name="apptableEmail3" id="apptableEmail3" disabled onchange="check_ml('apptable');" value="appbill#1" <?php if (isset($emailper[0]->appbill)) {
                                                                                                                                                                    if ($emailper[0]->appbill > 0) {
                                                                                                                                                                        echo "checked";
                                                                                                                                                                    }
                                                                                                                                                                } ?> /></td>
                        </tr>
                        <tr>
                            <td>Sales Return</td>
                            <td> <input type="checkbox" name="apptableAll5" id="apptableAll5" disabled onchange="check_all('apptable',this);" value="apptableAll5" /></td>
                            <td> <input type="checkbox" name="apptableAdd5" id="apptableAdd5" onchange="check_add('apptable');" value="appsalesret#1" <?php if (isset($saveper[0]->appsalesret)) {
                                                                                                                                                            if ($saveper[0]->appsalesret > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" name="apptableEdit5" id="apptableEdit5" disabled onchange="check_edit('apptable');" value="appsalesret#1" <?php if (isset($editper[0]->appsalesret)) {
                                                                                                                                                                        if ($editper[0]->appsalesret > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableDelete5" id="apptableDelete5" disabled onchange="check_del('apptable');" value="appsalesret#1" <?php if (isset($deleteper[0]->appsalesret)) {
                                                                                                                                                                            if ($deleteper[0]->appsalesret > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" name="apptableView5" id="apptableView5" onchange="check_vw('apptable');" value="appsalesret#1" <?php if (isset($viewper[0]->appsalesret)) {
                                                                                                                                                            if ($viewper[0]->appsalesret > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" name="apptablePrint5" id="apptablePrint5" disabled onchange="check_pr('apptable');" value="appsalesret#1" <?php if (isset($printper[0]->appsalesret)) {
                                                                                                                                                                        if ($printper[0]->appsalesret > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableExport5" id="apptableExport5" disabled onchange="check_ex('apptable');" value="appsalesret#1" <?php if (isset($exportper[0]->appsalesret)) {
                                                                                                                                                                        if ($exportper[0]->appsalesret > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableEmail5" id="apptableEmail5" disabled onchange="check_ml('apptable');" value="appsalesret#1" <?php if (isset($emailper[0]->appsalesret)) {
                                                                                                                                                                        if ($emailper[0]->appsalesret > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                        </tr>
                        <tr>
                            <td>Write Cheques</td>
                            <td> <input type="checkbox" name="apptableAll6" id="apptableAll6" disabled onchange="check_all('apptable',this);" value="apptableAll6" /></td>
                            <td> <input type="checkbox" name="apptableAdd6" id="apptableAdd6" onchange="check_add('apptable');" value="appwritechq#1" <?php if (isset($saveper[0]->appwritechq)) {
                                                                                                                                                            if ($saveper[0]->appwritechq > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" name="apptableEdit6" id="apptableEdit6" disabled onchange="check_edit('apptable');" value="appwritechq#1" <?php if (isset($editper[0]->appwritechq)) {
                                                                                                                                                                        if ($editper[0]->appwritechq > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableDelete6" id="apptableDelete6" disabled onchange="check_del('apptable');" value="appwritechq#1" <?php if (isset($deleteper[0]->appwritechq)) {
                                                                                                                                                                            if ($deleteper[0]->appwritechq > 0) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            }
                                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" name="apptableView6" id="apptableView6" onchange="check_vw('apptable');" value="appwritechq#1" <?php if (isset($viewper[0]->appwritechq)) {
                                                                                                                                                            if ($viewper[0]->appwritechq > 0) {
                                                                                                                                                                echo "checked";
                                                                                                                                                            }
                                                                                                                                                        } ?> /></td>
                            <td> <input type="checkbox" name="apptablePrint6" id="apptablePrint6" disabled onchange="check_pr('apptable');" value="appwritechq#1" <?php if (isset($printper[0]->appwritechq)) {
                                                                                                                                                                        if ($printper[0]->appwritechq > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableExport6" id="apptableExport6" disabled onchange="check_ex('apptable');" value="appwritechq#1" <?php if (isset($exportper[0]->appwritechq)) {
                                                                                                                                                                        if ($exportper[0]->appwritechq > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                            <td> <input type="checkbox" name="apptableEmail6" id="apptableEmail6" disabled onchange="check_ml('apptable');" value="appwritechq#1" <?php if (isset($emailper[0]->appwritechq)) {
                                                                                                                                                                        if ($emailper[0]->appwritechq > 0) {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        }
                                                                                                                                                                    } ?> /></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="box box-danger col-sm-12 collapsed-box">
                <div class="box-header with-border">
                    <span><i class="icon-folder-open fa fa-th " ></i><h3 class="box-title">&nbsp;Un Approval list</h3></span>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse" type="button">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body well" >
                    <table id="unapptable" class="table table-responsive table-bordered" style="background-color: white;">
                        <thead>
                            <th style="width: 300px;">Un approval Table</th>
                            <th style="color:#ccc;"><input type="checkbox" name="unapptableall"   id="unapptableall"   value="1" onchange="checkall('unapptable')" disabled style="color:#ccc;"/>&nbsp;All</th>
                            <th><input type="checkbox" name="unapptableadd"   id="unapptableadd"   value="1" onchange="checkadd('unapptable')"/>&nbsp;Add</th>
                            <th style="color:#ccc;"><input type="checkbox" name="unapptableedit"  id="unapptableedit"  value="1" onchange="checkedit('unapptable')" disabled  style="color:#ccc;"/>&nbsp;Edit</th>
                            <th style="color:#ccc;"><input type="checkbox" name="unapptabledel"   id="unapptabledel"   value="1" onchange="checkdel('unapptable')" disabled  style="color:#ccc;"/>&nbsp;Delete</th>
                            <th><input type="checkbox" name="unapptablevw"    id="unapptablevw"    value="1" onchange="checkvw('unapptable')"/>&nbsp;View</th>
                            <th style="color:#ccc;"><input type="checkbox" name="unapptablepr"    id="unapptablepr"    value="1" onchange="checkpr('unapptable')" disabled  style="color:#ccc;"/>&nbsp;Print</th>
                            <th style="color:#ccc;"><input type="checkbox" name="unapptableex"    id="unapptableex"    value="1" onchange="checkex('unapptable')" disabled  style="color:#ccc;"/>&nbsp;Export</th>
                            <th style="color:#ccc;"><input type="checkbox" name="unapptableml"    id="unapptableml"    value="1" onchange="checkml('unapptable')" disabled  style="color:#ccc;"/>&nbsp;Email</th>
                        </thead>
                     
                        <tr>
                            <td>GRN</td>
                            <td> <input type="checkbox" name="unapptableAll2"    id="unapptableAll2"     disabled onchange="check_all('unapptable',this);"   value="unapptableAll2"/></td>
                            <td> <input type="checkbox" name="unapptableAdd2"    id="unapptableAdd2"     onchange="check_add('unapptable');"   value="unappgrn#1" <?php if(isset($saveper[0]->unappgrn)){if($saveper[0]->unappgrn>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEdit2"   id="unapptableEdit2"    disabled onchange="check_edit('unapptable');"  value="unappgrn#1" <?php //if(isset($editper[0]->unappgrn)){if($editper[0]->unappgrn>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableDelete2" id="unapptableDelete2"  disabled onchange="check_del('unapptable');"   value="unappgrn#1" <?php //if(isset($deleteper[0]->unappgrn)){if($deleteper[0]->unappgrn>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableView2"   id="unapptableView2"    onchange="check_vw('unapptable');"    value="unappgrn#1" <?php if(isset($viewper[0]->unappgrn)){if($viewper[0]->unappgrn>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptablePrint2"  id="unapptablePrint2"   disabled onchange="check_pr('unapptable');"    value="unappgrn#1" <?php //if(isset($printper[0]->unappgrn)){if($printper[0]->unappgrn>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableExport2" id="unapptableExport2"  disabled onchange="check_ex('unapptable');"    value="unappgrn#1" <?php //if(isset($exportper[0]->unappgrn)){if($exportper[0]->unappgrn>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEmail2"  id="unapptableEmail2"   disabled onchange="check_ml('unapptable');"    value="unappgrn#1" <?php //if(isset($emailper[0]->unappgrn)){if($emailper[0]->unappgrn>0){echo "checked"; }} ?>/></td>
                        </tr>
                        <tr>
                            <td>Bill</td>
                            <td> <input type="checkbox" name="unapptableAll3"    id="unapptableAll3"    disabled  onchange="check_all('unapptable',this);"  value="unapptableAll3"/></td>
                            <td> <input type="checkbox" name="unapptableAdd3"    id="unapptableAdd3"     onchange="check_add('unapptable');"   value="unappbill#1"  <?php if(isset($saveper[0]->unappbill)){if($saveper[0]->unappbill>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEdit3"   id="unapptableEdit3"   disabled  onchange="check_edit('unapptable');"  value="unappbill#1"  <?php //if(isset($editper[0]->unappbill)){if($editper[0]->unappbill>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableDelete3" id="unapptableDelete3"  disabled onchange="check_del('unapptable');"   value="unappbill#1"  <?php //if(isset($deleteper[0]->unappbill)){if($deleteper[0]->unappbill>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableView3"   id="unapptableView3"    onchange="check_vw('unapptable');"    value="unappbill#1"  <?php if(isset($viewper[0]->unappbill)){if($viewper[0]->unappbill>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptablePrint3"  id="unapptablePrint3"   disabled onchange="check_pr('unapptable');"    value="unappbill#1"  <?php //if(isset($printper[0]->unappbill)){if($printper[0]->unappbill>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableExport3" id="unapptableExport3"  disabled onchange="check_ex('unapptable');"    value="unappbill#1"  <?php //if(isset($exportper[0]->unappbill)){if($exportper[0]->unappbill>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEmail3"  id="unapptableEmail3"   disabled onchange="check_ml('unapptable');"    value="unappbill#1" <?php //if(isset($emailper[0]->unappbill)){if($emailper[0]->unappbill>0){echo "checked"; }} ?>/></td>
                        </tr>
                        <tr>
                            <td>Proforma Invoice</td>
                            <td> <input type="checkbox" name="unapptableAll4"    id="unapptableAll4"     disabled onchange="check_all('unapptable',this);"   value="unapptableAll4"/></td>
                            <td> <input type="checkbox" name="unapptableAdd4"    id="unapptableAdd4"      onchange="check_add('unapptable');"   value="unappprinvoice#1"  <?php if(isset($saveper[0]->unappprinvoice)){if($saveper[0]->unappprinvoice>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEdit4"   id="unapptableEdit4"    disabled onchange="check_edit('unapptable');"  value="unappprinvoice#1"  <?php //if(isset($editper[0]->unappprinvoice)){if($editper[0]->unappprinvoice>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableDelete4" id="unapptableDelete4"  disabled onchange="check_del('unapptable');"   value="unappprinvoice#1"  <?php //if(isset($deleteper[0]->unappprinvoice)){if($deleteper[0]->unappprinvoice>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableView4"   id="unapptableView4"     onchange="check_vw('unapptable');"    value="unappprinvoice#1"  <?php if(isset($viewper[0]->unappprinvoice)){if($viewper[0]->unappprinvoice>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptablePrint4"  id="unapptablePrint4"   disabled onchange="check_pr('unapptable');"    value="unappprinvoice#1"  <?php //if(isset($printper[0]->unappprinvoice)){if($printper[0]->unappprinvoice>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableExport4" id="unapptableExport4"  disabled onchange="check_ex('unapptable');"    value="unappprinvoice#1"  <?php //if(isset($exportper[0]->unappprinvoice)){if($exportper[0]->unappprinvoice>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEmail4"  id="unapptableEmail4"   disabled onchange="check_ml('unapptable');"    value="unappprinvoice#1"  <?php //if(isset($emailper[0]->unappprinvoice)){if($emailper[0]->unappprinvoice>0){echo "checked"; }} ?>/></td>
                        </tr>
                        <tr>
                            <td>Sales Return</td>
                            <td> <input type="checkbox" name="unapptableAll5"    id="unapptableAll5"     disabled onchange="check_all('unapptable',this);"  value="unapptableAll5"/></td>
                            <td> <input type="checkbox" name="unapptableAdd5"    id="unapptableAdd5"      onchange="check_add('unapptable');"   value="unappsalesret#1"  <?php if(isset($saveper[0]->unappsalesret)){if($saveper[0]->unappsalesret>0){echo "checked"; }} ?> /></td>
                            <td> <input type="checkbox" name="unapptableEdit5"   id="unapptableEdit5"    disabled onchange="check_edit('unapptable');"  value="unappsalesret#1"  <?php //if(isset($editper[0]->unappsalesret)){if($editper[0]->unappsalesret>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableDelete5" id="unapptableDelete5"  disabled onchange="check_del('unapptable');"   value="unappsalesret#1"  <?php //if(isset($deleteper[0]->unappsalesret)){if($deleteper[0]->unappsalesret>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableView5"   id="unapptableView5"     onchange="check_vw('unapptable');"    value="unappsalesret#1"  <?php if(isset($viewper[0]->unappsalesret)){if($viewper[0]->unappsalesret>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptablePrint5"  id="unapptablePrint5"   disabled onchange="check_pr('unapptable');"    value="unappsalesret#1"  <?php //if(isset($printper[0]->unappsalesret)){if($printper[0]->unappsalesret>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableExport5" id="unapptableExport5"  disabled onchange="check_ex('unapptable');"    value="unappsalesret#1"  <?php //if(isset($exportper[0]->unappsalesret)){if($exportper[0]->unappsalesret>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEmail5"  id="unapptableEmail5"   disabled onchange="check_ml('unapptable');"    value="unappsalesret#1"  <?php //if(isset($emailper[0]->unappsalesret)){if($emailper[0]->unappsalesret>0){echo "checked"; }} ?>/></td>
                        </tr>
                        <tr>
                            <td>Write Cheques</td>
                            <td> <input type="checkbox" name="unapptableAll6"    id="unapptableAll6"     disabled onchange="check_all('unapptable',this);"  value="unapptableAll6"/></td>
                            <td> <input type="checkbox" name="unapptableAdd6"    id="unapptableAdd6"      onchange="check_add('unapptable');"   value="unappwritechq#1"  <?php if(isset($saveper[0]->unappwritechq)){if($saveper[0]->unappwritechq>0){echo "checked"; }} ?> /></td>
                            <td> <input type="checkbox" name="unapptableEdit6"   id="unapptableEdit6"    disabled onchange="check_edit('unapptable');"  value="unappwritechq#1"  <?php //if(isset($editper[0]->unappwritechq)){if($editper[0]->unappwritechq>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableDelete6" id="unapptableDelete6"  disabled onchange="check_del('unapptable');"   value="unappwritechq#1"  <?php //if(isset($deleteper[0]->unappwritechq)){if($deleteper[0]->unappwritechq>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableView6"   id="unapptableView6"     onchange="check_vw('unapptable');"    value="unappwritechq#1"  <?php if(isset($viewper[0]->unappwritechq)){if($viewper[0]->unappwritechq>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptablePrint6"  id="unapptablePrint6"   disabled onchange="check_pr('unapptable');"    value="unappwritechq#1"  <?php //if(isset($printper[0]->unappwritechq)){if($printper[0]->unappwritechq>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableExport6" id="unapptableExport6"  disabled onchange="check_ex('unapptable');"    value="unappwritechq#1"  <?php //if(isset($exportper[0]->unappwritechq)){if($exportper[0]->unappwritechq>0){echo "checked"; }} ?>/></td>
                            <td> <input type="checkbox" name="unapptableEmail6"  id="unapptableEmail6"   disabled onchange="check_ml('unapptable');"    value="unappwritechq#1"  <?php //if(isset($emailper[0]->unappwritechq)){if($emailper[0]->unappwritechq>0){echo "checked"; }} ?>/></td>
                        </tr>
                    </table>
                </div>
            </div>


            <!-- <div class="col-sm-6 btn-toolbar pull-right ">
                <input type="hidden" class="form-control" name="rowCount" id="rowCount">
                <input type="hidden" value="" class="form-control" name="tblRWcount" id="tblRWcount">
                <button type="reset" value="reset" name="reset" onclick="delrow();" class="btn btn-warning  pull-right "><i class="fa fa-eraser"></i> Reset</button>&nbsp;
                <button type="submit" value="save_new" name="save_new" class="btn btn-info  pull-right "><i class="fa fa-arrow-circle-up"></i> Save & new</button>&nbsp;
                <button type="submit" value="submit" name="submit" class="btn btn-success pull-right"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>&nbsp;
            </div> -->

            </form>

        </div>

        <div class="apnel-footer">

        </div>

    </section>

</div>

<script>
    //  START - Script for Master Tables
    function checkmtall() {
        if (document.getElementById("mtall").checked === true) {
            checkmtall_checked();
        } else {
            uncheckmtall();
        }

    }

    function checkmtall_checked() {
        document.getElementById("mtadd").checked = true;
        document.getElementById("mtedit").checked = true;
        document.getElementById("mtdel").checked = true;
        document.getElementById("mtvw").checked = true;
        checkmt_all_col();
        checkmt_add_col();
        checkmt_edit_col();
        checkmt_del_col();
        checkmt_vw_col();
    }

    function uncheckmtall() {
        document.getElementById("mtadd").checked = false;
        document.getElementById("mtedit").checked = false;
        document.getElementById("mtdel").checked = false;
        document.getElementById("mtvw").checked = false;
        uncheckmt_all_col();
        uncheckmt_add_col();
        uncheckmt_edit_col();
        uncheckmt_del_col();
        uncheckmt_vw_col();

    }

    function checkmtadd() {
        if (document.getElementById("mtadd").checked === true) {
            checkmt_add_col();
        } else {
            uncheckmt_add_col();
        }
        checkmt_add();
    }

    function checkmtedit() {
        if (document.getElementById("mtedit").checked === true) {
            checkmt_edit_col();
        } else {
            uncheckmt_edit_col();
        }
        checkmt_edit();
    }

    function checkmtdel() {
        if (document.getElementById("mtdel").checked === true) {
            checkmt_del_col();
        } else {
            uncheckmt_del_col();
        }
        checkmt_del();
    }

    function checkmtvw() {
        if (document.getElementById("mtvw").checked === true) {
            checkmt_vw_col();
        } else {
            uncheckmt_vw_col();
        }
        checkmt_vw();
    }

    function checkmt_all(this_element) {

        var id = document.getElementById(this_element.id).value;
        var len = id.length;
        //            alert(id);
        if (id == "All10") {
            var no = 10;
        } else if (id == "All11") {
            var no = 11;
        } else if (id == "All12") {
            var no = 12;
        } else if (id == "All13") {
            var no = 13;
        } else if (id == "All14") {
            var no = 14;
        } else if (id == "All15") {
            var no = 15;
        } else if (id == "All16") {
            var no = 16;
        } else if (id == "All17") {
            var no = 17;
        } else if (id == "All18") {
            var no = 18;
        } else if (id == "All19") {
            var no = 19;
        } else if (id == "All20") {
            var no = 20;
        } else if (id == "All21") {
            var no = 21;
        } else if (id == "All22") {
            var no = 22;
        } else if (id == "All23") {
            var no = 23;
        } else if (id == "All24") {
            var no = 24;
        } else if (id == "All25") {
            var no = 25;
        } else if (id == "All26") {
            var no = 26;
        } else if (id == "All27") {
            var no = 27;
        } else if (id == "All28") {
            var no = 28;
        } else if (id == "All29") {
            var no = 29;
        } else if (id == "All30") {
            var no = 30;
        }else {
            var no = id.substring(len - 1, len);
        }

        if (document.getElementById("All" + no).checked === true) {
            document.getElementById("Add" + no).checked = true;
            document.getElementById("Edit" + no).checked = true;
            document.getElementById("Delete" + no).checked = true;
            document.getElementById("View" + no).checked = true;
            document.getElementById("Print" + no).checked = true;
            document.getElementById("Export" + no).checked = true;
            document.getElementById("Email" + no).checked = true;
        } else {
            document.getElementById("Add" + no).checked = false;
            document.getElementById("Edit" + no).checked = false;
            document.getElementById("Delete" + no).checked = false;
            document.getElementById("View" + no).checked = false;
            document.getElementById("Print" + no).checked = false;
            document.getElementById("Export" + no).checked = false;
            document.getElementById("Email" + no).checked = false;
            document.getElementById("all").checked = false;
            document.getElementById("add").checked = false;
            document.getElementById("edit").checked = false;
            document.getElementById("del").checked = false;
            document.getElementById("vw").checked = false;
            document.getElementById("pr").checked = false;
            document.getElementById("ex").checked = false;
            document.getElementById("ml").checked = false;
        }

        $x = 0;
        for ($i = 0; $i < 31; $i++) {
            if (document.getElementById("All" + $i).checked === true) {
                $x++;
            } else {
                $x = 0;
            }
        }
        if ($x === 30) {
            document.getElementById("all").checked = true;
            checkmtall();
        }
    }

    function checkmt_add() {
        $x = 0;
        for ($i = 0; $i < 31; $i++) {
            if (document.getElementById("Add" + $i).checked === true) {
                $x++;
            } else {
                $x = 0;
                document.getElementById("mtall").checked = false;
            }
            checkmt_row($i);

        }
        if ($x === 30) {
            document.getElementById("mtadd").checked = true;
        } else {
            document.getElementById("mtadd").checked = false;
        }
        checkmt_row_hdr();

    }

    function checkmt_edit() {

        $x = 0;
        for ($i = 0; $i < 31; $i++) {
            if (document.getElementById("Edit" + $i).checked === true) {
                $x++;
            } else {
                $x = 0;
                document.getElementById("mtall").checked = false;
            }
            checkmt_row($i);

        }
        if ($x === 30) {
            document.getElementById("mtedit").checked = true;
        } else {
            document.getElementById("mtedit").checked = false;
        }
        checkmt_row_hdr();

    }

    function checkmt_del() {
        $x = 0;
        for ($i = 0; $i < 31; $i++) {
            if (document.getElementById("Delete" + $i).checked === true) {
                $x++;
            } else {
                document.getElementById("mtall").checked = false;
                $x = 0;
            }
            checkmt_row($i);
        }
        if ($x === 30) {
            document.getElementById("mtdel").checked = true;
        } else {
            document.getElementById("mtdel").checked = false;
        }
        checkmt_row_hdr();
    }


    function checkmt_vw() {
        $x = 0;
        for ($i = 0; $i < 31; $i++) {
            if (document.getElementById("View" + $i).checked === true) {
                $x++;
            } else {
                document.getElementById("mtall").checked = false;
                $x = 0;
            }
            checkmt_row($i);
        }
        if ($x === 30) {
            document.getElementById("mtvw").checked = true;
        } else {
            document.getElementById("mtvw").checked = false;
        }
        checkmt_row_hdr();

    }

    function checkmt_row(no) {
        if ((document.getElementById("Add" + no).checked === true) && (document.getElementById("View" + no).checked === true) && (document.getElementById("Edit" + no).checked === true) && (document.getElementById("Delete" + no).checked === true)) {
            document.getElementById("All" + no).checked = true;
        } else {
            document.getElementById("All" + no).checked = false;

        }
    }


    function checkmt_row_hdr() {
        if ((document.getElementById("mtadd").checked === true) && (document.getElementById("mtedit").checked === true) && (document.getElementById("mtdel").checked === true) && (document.getElementById("mtvw").checked === true)) {
            document.getElementById("mtall").checked = true;
            checkmt_all_col();
        } else {
            document.getElementById("mtall").checked = false;
        }

    }

    function checkmt_all_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("All" + $i).checked = true;
        }
    }

    function uncheckmt_all_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("All" + $i).checked = false;
        }
    }

    function checkmt_add_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("Add" + $i).checked = true;
        }
    }

    function uncheckmt_add_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("Add" + $i).checked = false;
        }
    }

    function checkmt_edit_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("Edit" + $i).checked = true;
        }
    }

    function uncheckmt_edit_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("Edit" + $i).checked = false;
        }
    }

    function checkmt_del_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("Delete" + $i).checked = true;
        }
    }

    function uncheckmt_del_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("Delete" + $i).checked = false;
        }
    }

    function checkmt_vw_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("View" + $i).checked = true;
        }
    }

    function uncheckmt_vw_col() {
        for ($i = 0; $i < 31; $i++) {
            document.getElementById("View" + $i).checked = false;
        }
    }
    // END - Script for Master Tables


    //  START - Script for Other Tables
    var table_length = 0;

    function checkall(table) {
        table_length = $('#' + table + ' tbody tr').length;
        if (document.getElementById(table + "all").checked === true) {
            checkall_checked(table);
        } else {
            uncheckall(table);
        }

    }

    function checkall_checked(table) {
        document.getElementById(table + "add").checked = true;
        document.getElementById(table + "edit").checked = true;
        document.getElementById(table + "del").checked = true;
        document.getElementById(table + "vw").checked = true;
        document.getElementById(table + "pr").checked = true;
        document.getElementById(table + "ex").checked = true;
        document.getElementById(table + "ml").checked = true;
        check_all_col(table);
        check_add_col(table);
        check_edit_col(table);
        check_del_col(table);
        check_vw_col(table);
        check_pr_col(table);
        check_ex_col(table);
        check_ml_col(table);
    }

    function uncheckall(table) {

        document.getElementById(table + "add").checked = false;
        document.getElementById(table + "edit").checked = false;
        document.getElementById(table + "del").checked = false;
        document.getElementById(table + "vw").checked = false;
        document.getElementById(table + "pr").checked = false;
        document.getElementById(table + "ex").checked = false;
        document.getElementById(table + "ml").checked = false;
        uncheck_all_col(table);
        uncheck_add_col(table);
        uncheck_edit_col(table);
        uncheck_del_col(table);
        uncheck_vw_col(table);
        uncheck_pr_col(table);
        uncheck_ex_col(table);
        uncheck_ml_col(table);

    }

    function checkadd(table) {
        if (document.getElementById(table + "add").checked === true) {
            check_add_col(table);
        } else {
            uncheck_add_col(table);
        }
        check_add(table);
    }

    function checkedit(table) {
        if (document.getElementById(table + "edit").checked === true) {
            check_edit_col(table);
        } else {
            uncheck_edit_col(table);
        }
        check_edit(table);
    }

    function checkdel(table) {
        if (document.getElementById(table + "del").checked === true) {
            check_del_col(table);
        } else {
            uncheck_del_col(table);
        }
        check_del(table);
    }

    function checkvw(table) {
        if (document.getElementById(table + "vw").checked === true) {
            check_vw_col(table);
        } else {
            uncheck_vw_col(table);
        }
        check_vw(table);
    }

    function checkpr(table) {
        if (document.getElementById(table + "pr").checked === true) {
            check_pr_col(table);
        } else {
            uncheck_pr_col(table);
        }
        check_pr(table);
    }

    function checkex(table) {
        if (document.getElementById(table + "ex").checked === true) {
            check_ex_col(table);
        } else {
            uncheck_ex_col(table);
        }
        check_ex(table);
    }

    function checkml(table) {
        if (document.getElementById(table + "ml").checked === true) {
            check_ml_col(table);
        } else {
            uncheck_ml_col(table);
        }
        check_ml(table);
    }

    function NoPer() {

        var x = document.getElementsByTagName("input");
        //        alert(x.length);

        for (i = 0; i < x.length; i++) {
            if (x[i].type == "checkbox") {
                if (x[i].checked == true) {
                    x[i].checked = false;
                } else {
                    x[i].checked = false;
                }
            }
        }
    }


    function AllPer() {

        var x = document.getElementsByTagName("input");
        //        alert(x.length);

        for (i = 0; i < x.length; i++) {
            if (x[i].type == "checkbox") {
                if (x[i].checked == true) {
                    x[i].checked = true;
                } else {
                    x[i].checked = true;
                }
            }
        }
    }

    function makeSubmit() {

        var x = document.getElementsByTagName("input");
        //        alert(x.length);

        for (i = 0; i < x.length; i++) {
            if (x[i].type == "checkbox") {
                if (x[i].checked == true) {
                    //    x[i].checked=false;
                } else {
                    x[i].value = x[i].value.replace("1", "0");
                    x[i].checked = true;
                }
            }
        }
    }

    function check_all(table, this_element) {
        table_length = $('#' + table + ' tbody tr').length;
        var id = document.getElementById(this_element.id).value;
        var len = id.length;
        var no = id.substring(len - 1, len);
        if (document.getElementById(table + "All" + no).checked === true) {
            document.getElementById(table + "Add" + no).checked = true;
            document.getElementById(table + "Edit" + no).checked = true;
            document.getElementById(table + "Delete" + no).checked = true;
            document.getElementById(table + "View" + no).checked = true;
            document.getElementById(table + "Print" + no).checked = true;
            document.getElementById(table + "Export" + no).checked = true;
            document.getElementById(table + "Email" + no).checked = true;
        } else {
            document.getElementById(table + "Add" + no).checked = false;
            document.getElementById(table + "Edit" + no).checked = false;
            document.getElementById(table + "Delete" + no).checked = false;
            document.getElementById(table + "View" + no).checked = false;
            document.getElementById(table + "Print" + no).checked = false;
            document.getElementById(table + "Export" + no).checked = false;
            document.getElementById(table + "Email" + no).checked = false;
            document.getElementById(table + "all").checked = false;
            document.getElementById(table + "add").checked = false;
            document.getElementById(table + "edit").checked = false;
            document.getElementById(table + "del").checked = false;
            document.getElementById(table + "vw").checked = false;
            document.getElementById(table + "pr").checked = false;
            document.getElementById(table + "ex").checked = false;
            document.getElementById(table + "ml").checked = false;
        }

        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "All" + $i).checked === true) {
                $x++;
            } else {
                $x = 0;
            }
        }
        if ($x === table_length) {
            document.getElementById(table + "all").checked = true;
            checkall(table);
        }
    }

    function check_add(table) {
        table_length = $('#' + table + ' tbody tr').length;
        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "Add" + $i).checked === true) {
                $x++;
            } else {
                $x = 0;
                document.getElementById(table + "all").checked = false;
            }
            check_row(table, $i);

        }
        if ($x === table_length) {
            document.getElementById(table + "add").checked = true;
        } else {
            document.getElementById(table + "add").checked = false;
        }
        check_row_hdr(table);

    }

    function check_edit(table) {
        table_length = $('#' + table + ' tbody tr').length;
        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "Edit" + $i).checked === true) {
                $x++;
            } else {
                $x = 0;
                document.getElementById(table + "all").checked = false;
            }
            check_row(table, $i);
        }
        if ($x === table_length) {
            document.getElementById(table + "edit").checked = true;
        } else {
            document.getElementById(table + "edit").checked = false;
        }
        check_row_hdr(table);
    }

    function check_del(table) {
        table_length = $('#' + table + ' tbody tr').length;
        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "Delete" + $i).checked === true) {
                $x++;
            } else {
                document.getElementById(table + "all").checked = false;
                $x = 0;
            }
            check_row(table, $i);
        }
        if ($x === table_length) {
            document.getElementById(table + "del").checked = true;
        } else {
            document.getElementById(table + "del").checked = false;
        }
        check_row_hdr(table);
    }


    function check_vw(table) {
        table_length = $('#' + table + ' tbody tr').length;
        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "View" + $i).checked === true) {
                $x++;
            } else {
                document.getElementById(table + "all").checked = false;
                $x = 0;
            }
            check_row(table, $i);
        }
        if ($x === table_length) {
            document.getElementById(table + "vw").checked = true;
        } else {
            document.getElementById(table + "vw").checked = false;
        }
        check_row_hdr(table);

    }

    function check_pr(table) {
        table_length = $('#' + table + ' tbody tr').length;
        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "Print" + $i).checked === true) {
                $x++;
            } else {
                document.getElementById(table + "all").checked = false;
                $x = 0;
            }
            check_row(table, $i);
        }
        if ($x === table_length) {
            document.getElementById(table + "pr").checked = true;
        } else {
            document.getElementById(table + "pr").checked = false;
        }
        check_row_hdr(table);

    }

    function check_ex(table) {
        table_length = $('#' + table + ' tbody tr').length;
        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "Export" + $i).checked === true) {
                $x++;
            } else {
                document.getElementById(table + "all").checked = false;
                $x = 0;
            }
            check_row(table, $i);
        }
        if ($x === table_length) {
            document.getElementById(table + "ex").checked = true;
        } else {
            document.getElementById(table + "ex").checked = false;
        }
        check_row_hdr(table);

    }

    function check_ml(table) {
        table_length = $('#' + table + ' tbody tr').length;
        $x = 0;
        for ($i = 0; $i < table_length; $i++) {
            if (document.getElementById(table + "Email" + $i).checked === true) {
                $x++;
            } else {
                document.getElementById(table + "all").checked = false;
                $x = 0;
            }
            check_row(table, $i);
        }
        if ($x === table_length) {
            document.getElementById(table + "ml").checked = true;
        } else {
            document.getElementById(table + "ml").checked = false;
        }
        check_row_hdr(table);

    }

    function check_row(table, no) {
        if ((document.getElementById(table + "Add" + no).checked === true) && (document.getElementById(table + "View" + no).checked === true) && (document.getElementById(table + "Edit" + no).checked === true) && (document.getElementById(table + "Delete" + no).checked === true) && (document.getElementById(table + "Print" + no).checked === true) && (document.getElementById(table + "Export" + no).checked === true) && (document.getElementById(table + "Email" + no).checked === true)) {
            document.getElementById(table + "All" + no).checked = true;
        } else {
            document.getElementById(table + "All" + no).checked = false;

        }
    }


    function check_row_hdr(table) {
        if ((document.getElementById(table + "add").checked === true) && (document.getElementById(table + "edit").checked === true) && (document.getElementById(table + "del").checked === true) && (document.getElementById(table + "vw").checked === true) && (document.getElementById(table + "pr").checked === true) && (document.getElementById(table + "ex").checked === true) && (document.getElementById(table + "ml").checked === true)) {
            document.getElementById(table + "all").checked = true;
            //check_all_col(table);
        } else {
            document.getElementById(table + "all").checked = false;
        }

    }

    function check_all_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "All" + $i).checked = true;
        }
    }

    function uncheck_all_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++)

        {
            document.getElementById(table + "All" + $i).checked = false;
        }
    }

    function check_add_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Add" + $i).checked = true;
        }
    }

    function uncheck_add_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Add" + $i).checked = false;
        }
    }

    function check_edit_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Edit" + $i).checked = true;
        }
    }

    function uncheck_edit_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Edit" + $i).checked = false;
        }
    }

    function check_del_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Delete" + $i).checked = true;
        }
    }

    function uncheck_del_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Delete" + $i).checked = false;
        }
    }

    function check_vw_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "View" + $i).checked = true;
        }
    }

    function uncheck_vw_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "View" + $i).checked = false;
        }
    }

    function check_pr_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Print" + $i).checked = true;
        }
    }

    function uncheck_pr_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Print" + $i).checked = false;
        }
    }

    function check_ex_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Export" + $i).checked = true;
        }
    }

    function uncheck_ex_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Export" + $i).checked = false;
        }
    }

    function check_ml_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Email" + $i).checked = true;
        }
    }

    function uncheck_ml_col(table) {
        table_length = $('#' + table + ' tbody tr').length;
        for ($i = 0; $i < table_length; $i++) {
            document.getElementById(table + "Email" + $i).checked = false;
        }
    }

    // END - Script for Other Tables
</script>