<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-pencil"></i>
            Form Customization
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                        ?>
                        <div class="alert alert-info information col-sm-10"
                             style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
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
                        <div class="alert alert-warning information col-sm-10"
                             style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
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
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i
                            class="fa fa-minus"></i></button>
                </div>
            </div>

            <div class="box-body well">

                <div class="box box-primary col-sm-12 animated zoomIn">

                    <br>
                    <div class="panel panel-body ">
                        <div class="form-horizontal ">
                            <!--</form>-->
                            <div class="col-sm-12 table-responsive">

                                <div class="col-md-3" style="height:100%;">
                                    <ul class="nav nav-pills nav-stacked">
                                        <li class="<?php
                                        if ($activetab == "home") {
                                            echo 'active';
                                        }
                                        ?>"><a data-toggle="pill" href="#home">Header</a></li>
                                        <li class="<?php
                                        if ($activetab == "menu2") {
                                            echo 'active';
                                        }
                                        ?>"><a data-toggle="pill" href="#menu1">Grid</a></li>
                                        <li class="<?php
                                        if ($activetab == "menu3") {
                                            echo 'active';
                                        }
                                        ?>"><a data-toggle="pill" href="#menu2">Footer</a></li>

                                    </ul>
                                </div>
                                <?php
                                ?>

                                <div class="tab-content">
                                    <div id="home" class="tab-pane  <?php
                                    if ($activetab == "home") {
                                        echo 'fade in active';
                                    } else {
                                        echo 'fade';
                                    }
                                    ?>">
                                        <h4>Form Header Customization</h4>
                                        <form action="<?php echo base_url("Preference_control/form_cus_submit"); ?>"
                                              method="post">
                                            <div style="" class="col-sm-7">
                                                <select id="frm" name="frm" class="form-control"
                                                        onchange="getPrefH(this.value);">
                                                    <option value="prq" <?php
                                                    if ($typepref == "prq") {
                                                        echo "selected";
                                                    }
                                                    ?>>Purchase Requisition
                                                    </option>
                                                    <option value="pro" <?php
                                                    if ($typepref == "pro") {
                                                        echo "selected";
                                                    }
                                                    ?>>Purchase Order
                                                    </option>
                                                    <option value="grnr" <?php
                                                    if ($typepref == "grnr") {
                                                        echo "selected";
                                                    }
                                                    ?>>GRN Return
                                                    </option>
                                                    <option value="grn" <?php
                                                    if ($typepref == "grn") {
                                                        echo "selected";
                                                    }
                                                    ?>>GRN
                                                    </option>
                                                    <option value="issu" <?php
                                                    if ($typepref == "issu") {
                                                        echo "selected";
                                                    }
                                                    ?>>Issue Note
                                                    </option>
                                                    <option value="jobor" <?php
                                                    if ($typepref == "jobor") {
                                                        echo "selected";
                                                    }
                                                    ?>>Job Order
                                                    </option>
                                                    <option value="estimate" <?php
                                                    if ($typepref == "estimate") {
                                                        echo "selected";
                                                    }
                                                    ?>>Estimate
                                                    </option>
                                                    <option value="prinvoice" <?php
                                                    if ($typepref == "prinvoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Proforma Invoice
                                                    </option>
                                                    <option value="invoice" <?php
                                                    if ($typepref == "invoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Invoice
                                                    </option>
                                                    <option value="cinvoice" <?php
                                                    if ($typepref == "cinvoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Cash Invoice
                                                    </option>
                                                    <option value="sreturn" <?php
                                                    if ($typepref == "sreturn") {
                                                        echo "selected";
                                                    }
                                                    ?>>Sales Return
                                                    </option>
                                                    <option value="dnote" <?php
                                                    if ($typepref == "dnote") {
                                                        echo "selected";
                                                    }
                                                    ?>>Dispatch Note
                                                    </option>

                                                </select>

                                            </div>
                                            <br/><br/>
                                            <div id="prefsh">
                                                <table class="col-sm-7 table pull-right" style="width:76%;">
                                                    <thead>
                                                    <tr>
                                                        <th>Default</th>
                                                        <th>Value</th>
                                                        <th>Title</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Order By"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1"
                                                                           name="orderby" <?php
                                                                if ($frmCus[0]->orderBy == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   name="orderbytitle"/></td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Checked By"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="chkby" <?php
                                                                if ($frmCus[0]->checkedBy == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="chkbytitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Buyer"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="buyer" <?php
                                                                if ($frmCus[0]->buyer == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="buyertitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Ship Via"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1"
                                                                           name="shipvia" <?php
                                                                if ($frmCus[0]->shipVia == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   name="shipviatitle"/></td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="PO No"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="pono" <?php
                                                                if ($frmCus[0]->poNo == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="ponotitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Other 3"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="other3" <?php
                                                                if ($frmCus[0]->other3 == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="other3title"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Expected Date"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1"
                                                                           name="expdate" <?php
                                                                if ($frmCus[0]->expDate == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   name="expdatetitle"/></td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Job No"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="jobno" <?php
                                                                if ($frmCus[0]->jobNo == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?> /></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="jobnotitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Attent"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="attent" <?php
                                                                if ($frmCus[0]->attent == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="attenttitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Terms"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="terms" <?php
                                                                if ($frmCus[0]->terms == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="termstitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Due Date"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1"
                                                                           name="duedate" <?php
                                                                if ($frmCus[0]->dueDate == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   name="duedatetitle"/></td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Deliver To"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="delto" <?php
                                                                if ($frmCus[0]->deliverTo == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="deltotitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="FOB"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="fob" <?php
                                                                if ($frmCus[0]->fob == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="fobtitle"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Other 1"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="other1" <?php
                                                                if ($frmCus[0]->other1 == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="other1title"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-control" disabled
                                                                   value="Other 2"/></td>
                                                        <td>
                                                            <center><input type="checkbox" value="1" name="other2" <?php
                                                                if ($frmCus[0]->other2 == "1") {
                                                                    echo "checked";
                                                                }
                                                                ?>/></center>
                                                        </td>
                                                        <td><input type="text" class="form-control" name="other2title"/>
                                                        </td>
                                                    </tr>
                                                    </tbody>


                                                </table>
                                            </div>
                                            <div class="col-sm-12 ">
                                                <div class="pull-right">
                                                    <button class="btn" name="update" id="update" value="header"
                                                            style="background:#4169E1;color:white;">Set
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div id="menu1" class="tab-pane <?php
                                    if ($activetab == "menu2") {
                                        echo 'fade in active';
                                    } else {
                                        echo 'fade';
                                    }
                                    ?>">
                                        <h4>Form Grid Customization</h4>
                                        <form action="<?php echo base_url("Preference_control/form_cus_submit"); ?>"
                                              method="post">
                                            <div style="" class="col-sm-7">
                                                <select id="frm" name="frm" class="form-control"
                                                        onchange="getPrefG(this.value);">
                                                    <option value="prq" <?php
                                                    if ($typepref == "prq") {
                                                        echo "selected";
                                                    }
                                                    ?>>Purchase Requisition
                                                    </option>
                                                    <option value="pro" <?php
                                                    if ($typepref == "pro") {
                                                        echo "selected";
                                                    }
                                                    ?>>Purchase Order
                                                    </option>
                                                    <option value="grnr" <?php
                                                    if ($typepref == "grnr") {
                                                        echo "selected";
                                                    }
                                                    ?>>GRN Return
                                                    </option>
                                                    <option value="grn" <?php
                                                    if ($typepref == "grn") {
                                                        echo "selected";
                                                    }
                                                    ?>>GRN
                                                    </option>
                                                    <option value="issu" <?php
                                                    if ($typepref == "issu") {
                                                        echo "selected";
                                                    }
                                                    ?>>Issue Note
                                                    </option>
                                                    <option value="jobor" <?php
                                                    if ($typepref == "jobor") {
                                                        echo "selected";
                                                    }
                                                    ?>>Job Order
                                                    </option>
                                                    <option value="estimate" <?php
                                                    if ($typepref == "estimate") {
                                                        echo "selected";
                                                    }
                                                    ?>>Estimate
                                                    </option>
                                                    <option value="prinvoice" <?php
                                                    if ($typepref == "prinvoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Proforma Invoice
                                                    </option>
                                                    <option value="invoice" <?php
                                                    if ($typepref == "invoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Invoice
                                                    </option>
                                                    <option value="cinvoice" <?php
                                                    if ($typepref == "cinvoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Cash Invoice
                                                    </option>
                                                    <option value="sreturn" <?php
                                                    if ($typepref == "sreturn") {
                                                        echo "selected";
                                                    }
                                                    ?>>Sales Return
                                                    </option>
                                                    <option value="dnote" <?php
                                                    if ($typepref == "dnote") {
                                                        echo "selected";
                                                    }
                                                    ?>>Dispatch Note
                                                    </option>

                                                </select>

                                            </div>
                                            <br/><br/>
                                            <div id="prefsg">

                                            </div>

                                            <div class="col-sm-12 ">
                                                <div class="pull-right">
                                                    <button class="btn" name="update" id="update" value="grid"
                                                            style="background:#4169E1;color:white;">Set
                                                    </button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                    <div id="menu2" class="tab-pane  <?php
                                    if ($activetab == "menu3") {
                                        echo 'fade in active';
                                    } else {
                                        echo 'fade';
                                    }
                                    ?>">
                                        <h4>Form Footer Customization</h4>
                                        <form action="<?php echo base_url("Preference_control/form_cus_submit"); ?>"
                                              method="post">
                                            <div style="" class="col-sm-7">
                                                <select id="frm" name="frm" class="form-control"
                                                        onchange="getPrefF(this.value);">
                                                    <option value="prq" <?php
                                                    if ($typepref == "prq") {
                                                        echo "selected";
                                                    }
                                                    ?>>Purchase Requisition
                                                    </option>
                                                    <option value="pro" <?php
                                                    if ($typepref == "pro") {
                                                        echo "selected";
                                                    }
                                                    ?>>Purchase Order
                                                    </option>
                                                    <option value="grnr" <?php
                                                    if ($typepref == "grnr") {
                                                        echo "selected";
                                                    }
                                                    ?>>GRN Return
                                                    </option>
                                                    <option value="grn" <?php
                                                    if ($typepref == "grn") {
                                                        echo "selected";
                                                    }
                                                    ?>>GRN
                                                    </option>
                                                    <option value="issu" <?php
                                                    if ($typepref == "issu") {
                                                        echo "selected";
                                                    }
                                                    ?>>Issue Note
                                                    </option>
                                                    <option value="jobor" <?php
                                                    if ($typepref == "jobor") {
                                                        echo "selected";
                                                    }
                                                    ?>>Job Order
                                                    </option>
                                                    <option value="estimate" <?php
                                                    if ($typepref == "estimate") {
                                                        echo "selected";
                                                    }
                                                    ?>>Estimate
                                                    </option>
                                                    <option value="prinvoice" <?php
                                                    if ($typepref == "prinvoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Proforma Invoice
                                                    </option>
                                                    <option value="invoice" <?php
                                                    if ($typepref == "invoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Invoice
                                                    </option>
                                                    <option value="cinvoice" <?php
                                                    if ($typepref == "cinvoice") {
                                                        echo "selected";
                                                    }
                                                    ?>>Cash Invoice
                                                    </option>
                                                    <option value="sreturn" <?php
                                                    if ($typepref == "sreturn") {
                                                        echo "selected";
                                                    }
                                                    ?>>Sales Return
                                                    </option>
                                                    <option value="dnote" <?php
                                                    if ($typepref == "dnote") {
                                                        echo "selected";
                                                    }
                                                    ?>>Dispatch Note
                                                    </option>

                                                </select>

                                            </div>
                                            <br/><br/>
                                            <div id="prefsf">

                                            </div>

                                            <div class="col-sm-12 ">
                                                <div class="pull-right">
                                                    <button class="btn" name="update" id="update" value="footer"
                                                            style="background:#4169E1;color:white;">Set
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                            <input type="hidden" id="table_size" name="table_size">
                        </div>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        var tableSize = $('#my_data_table tbody tr').length;
                        document.getElementById('table_size').value = tableSize;
                        <?php
                        if ($typepref != "") {
                            echo 'getPrefH("' . $typepref . '");';
                        }
                        ?>
                        <?php
                        if ($typepref != "") {
                            echo 'getPrefG("' . $typepref . '");';
                        }
                        ?>
                        <?php
                        if ($typepref != "") {
                            echo 'getPrefF("' . $typepref . '");';
                        }
                        ?>
//                           alert(tableSize);
                    });

                    function set_Approval() {
                    }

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

                    function getPrefG(val) {
                        var imgurl = '<?php echo base_url() . "assets/img/loadings.gif"; ?>';
                        document.getElementById('prefsg').innerHTML = "<center><img src='" + imgurl + "'/></center>";
                        $.post("<?php echo base_url('Preference_control/form_grid_cus_ajax'); ?>",
                            {
                                frm: val
                            },
                            function (data, status) {
                                document.getElementById('prefsg').innerHTML = data;
                            });
                    }

                    function getPrefF(val) {
                        var imgurl = '<?php echo base_url() . "assets/img/loadings.gif"; ?>';
                        document.getElementById('prefsf').innerHTML = "<center><img src='" + imgurl + "'/></center>";
                        $.post("<?php echo base_url('Preference_control/form_footer_cus_ajax'); ?>",
                            {
                                frm: val
                            },
                            function (data, status) {
                                document.getElementById('prefsf').innerHTML = data;
                            });
                    }

                    function getPrefH(val) {
                        var imgurl = '<?php echo base_url() . "assets/img/loadings.gif"; ?>';
                        document.getElementById('prefsh').innerHTML = "<center><img src='" + imgurl + "'/></center>";
                        $.post("<?php echo base_url('Preference_control/form_customize_ajax'); ?>",
                            {
                                frm: val
                            },
                            function (data, status) {
                                document.getElementById('prefsh').innerHTML = data;
                            });
                    }
                </script>


                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->