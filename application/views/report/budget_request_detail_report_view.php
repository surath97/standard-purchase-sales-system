
<!-- 2023/03/20 - Ja000756 -->

<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow b{
        margin-top: 4px;
    }
    .select2-container--default .select2-selection--single{
        border: 1px solid rgba(0,0,0,0.2);
        border-radius: 4px;
        height: 34px;
        padding-top: 6px;
        padding-left: 1px;
    }
    span.select2.select2-container.select2-container--default {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{
        top: -2px
    }
    .form-group-sm .form-control, .form-group .form-control, .form-control {
        padding: 6px !important;
        border-radius: 4px !important;
        height: 34px;
    }
    @media (min-width: 992px) {
        .col-sm-3 {
        width: 17.5%;
        padding: 0px 3px 0px 0px;
        *width: 17.5%;
        }
    }
    @media (min-width: 992px) {
        .col-sm-2 {
        width: 14%;
        padding: 0px 3px 0px 0px;
        *width: 14%;
        }
    }
    @media (min-width: 992px) {
        .col-sm-1{
            width: 8%;
            padding: 0px 3px 0px 0px;
            *width: 8%;
        }
    }

    .table tbody>tr.primary td{
        background-color: #f7f7f9 !important;
    }

</style>

<div class="content-wrapper">

    <section class="content-header" style="padding-top:10px;">

        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Budget Request Detail Report
            </h1>
        </div>

        <div class="col-sm-6 pull-right" style="text-align: right">

            <label
                for="view_report"
                style="border-radius: 4px;"
                class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report
            </label>

            <?php //if($this->exportper[0]->vendoragingdetail==1){ ?>

                <button
                    type="button"
                    style="border-radius: 4px;"
                    data-table-landspace="0"
                    data-table="table_report"
                    data-table-width="0,0,0,0,0,0,30"
                    data-table-cols="8"
                    data-table-export-name="Budget Request Detail Report As Of - <?php echo $to ?> "
                    data-table-export-heading="Budget Request Detail Report As Of - <?php echo $to ?> "
                    value="create_report"
                    name="create_report"
                    class="pdf-export btn bg-purple btn-flat">
                        <i class="fa fa-file-pdf-o"></i> Create PDF
                </button>

                <button
                    type="button"
                    style="border-radius: 4px;"
                    data-table="table_report"
                    data-table-cols="8"
                    data-table-export-name="Budget Request Detail Report As Of - <?php echo $to ?> "
                    data-table-export-heading="Budget Request Detail Report As Of - <?php echo $to ?> "
                    value="create_excel"
                    name="create_excel"
                    class="excel-export btn bg-olive btn-flat">
                        <i class="fa fa-file-pdf-o"></i> Create Excel
                </button>

            <?php  //}   ?>

            <label
                for="reset_form"
                style="border-radius: 4px;"
                class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset
            </label>

        </div>

    </section>

    <div class="clearfix"></div>

    <!-- Main content -->
    <section class="content" style="padding-top:10px;">

        <div class="sys-notifications">

            <?php
                $success_msg = $this->session->flashdata('success_msg');
                if (!empty($success_msg)) { ?>
                    <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                    <i class="fa fa-thumbs-o-up fa-fw"></i>
                    <?php echo $this->session->flashdata('success_msg'); ?>
                    </div>
                    <?php $this->session->set_flashdata("success_msg", "");
                }
            ?>
            <?php
                $error_msg = $this->session->flashdata('error_msg');
                if (!empty($error_msg)) { ?>
                    <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                    <i class="fa fa-thumbs-o-down fa-fw"></i>
                    <?php echo $this->session->flashdata('error_msg'); ?>
                    </div>
                    <?php $this->session->set_flashdata("error_msg", "");
                }
            ?>

        </div>

        <div class="panel panel-primary">

            <div class="">

                <div class="">

                    <div class="">

                        <div class="">

                            <form class="form-horizontal" action="<?php echo base_url('Budget_request/detail'); ?>" method="post">

                                <div class="panel-body" style="padding:10px 15px 0 15px;">

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-12"> Dates:</label>
                                            <div class="col-sm-12">
                                                <select name="dates"  id="erp_date_range_category_select" class="form-control required" >
                                                    <?php foreach ($this->date_range_types as $value): ?>
                                                        <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-1">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-12"> From:</label>
                                            <div class="col-sm-12">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-1">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12"> To</label>
                                            <div class="col-sm-12 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-3 pull-right">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12"> Search</label>
                                            <div class="col-sm-12">
                                                <input type="text"  data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                                            </div>
                                        </div>
                                    </div>

                                    <style>

                                        .checkb input[type="checkbox"] { display: none; }

                                        .checkb input[type="checkbox"] + label {
                                            display: block;
                                            position: relative;
                                            padding-left: 35px;
                                            margin-bottom: 20px;
                                            font: 14px/20px 'Open Sans', Arial, sans-serif;
                                            color: #ddd;
                                            cursor: pointer;
                                            -webkit-user-select: none;
                                            -moz-user-select: none;
                                            -ms-user-select: none;
                                        }

                                        .checkb input[type="checkbox"] + label:last-child { margin-bottom: 0; }

                                        .checkb input[type="checkbox"] + label:before {
                                            content: '';
                                            display: block;
                                            width: 20px;
                                            height: 20px;
                                            border: 1px solid #6cc0e5;
                                            position: absolute;
                                            left: 0;
                                            top: 0;
                                            opacity: .6;
                                            -webkit-transition: all .12s, border-color .08s;
                                            transition: all .12s, border-color .08s;
                                        }

                                        .checkb input[type="checkbox"]:checked + label:before {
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
                                        .dt-button{
                                            display:none !important;
                                        }

                                    </style>



                                    <div class="col-sm-6 pull-right hide"  style="width: 595px">
                                        <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="button" onclick="$('.dt-button.buttons-pdf.buttons-html5').trigger('click');" value="create_report"  name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="button" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                        <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                                        <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                    <div class="clearfix"></div>


                    <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">

                        <div class="" style="overflow-x:scroll;">

                            <table style="font-size: 10pt;background-color: #fff;max-width:2250px;width:2250px;" class="table-responsive-new change_order_items table table-condensed- table-bordered" id="table_report">

                                <colgroup>
                                    <col width="100px"/>
                                    <col width="100px"/>
                                    <col width="250px"/>
                                    <col width="150px"/>
                                    <col width="200px"/>
                                    <col width="150px"/>
                                    <col width="150px"/>
                                    <col width="150px"/>
                                    <col width="150px"/>
                                    <col width="150px"/>
                                    <col width="150px"/>
                                    <col width="250px"/>
                                    <col width="100px"/>
                                    <col width="100px"/>
                                    <col width="50px"/>
                                </colgroup>

                                <thead>
                                    <tr>
                                        <th style="text-align: center" >BR No</th>
                                        <th style="text-align: center" >Date</th>
                                        <th style="text-align: center" >Vendor</th>
                                        <th style="text-align: center" >Budget Period</th>
                                        <th style="text-align: center" >Account</th>
                                        <th style="text-align: center" >Budgeted Amount</th>
                                        <th style="text-align: center" >Utilized Amount</th>
                                        <th style="text-align: center" >Balance Amount</th>
                                        <th style="text-align: center" >Amount</th>
                                        <th style="text-align: center" >Site</th>
                                        <th style="text-align: center" >Class</th>
                                        <th style="text-align: center" >Memo</th>
                                        <th style="text-align: center" >Due Date</th>
                                        <th style="text-align: center" >Shipment No</th>
                                        <th style="text-align: center" class="remove"></th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php

                                        $prev   =   "";
                                        $i              =   0;

                                        foreach($table_data as $row){

                                            if($row->serialNo!=$prev){

                                                if($i!=0){

                                    ?>
                                                    <tr>
                                                       <td colspan="8"></td>
                                                    </tr>

                                    <?php

                                                }
                                    ?>

                                                <tr class="primary">
                                                    <td class="text-left"><b><?php echo $row->serialNo;?></b></td>
                                                    <td class="text-left"><b><?php echo $row->date;?></b></td>
                                                    <td class="text-left"><b><?php echo $row->venName;?></b></td>
                                                    <td class="text-left"><b><?php echo $row->budget_period;?></b></td>
                                                    <td class="text-left"><b></b></td>
                                                    <td class="text-left"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center"><b></b></td>
                                                    <td class="text-center remove">
                                                        <a href="<?php echo base_url('Budget_request/selectUpdate/'.$row->id); ?>" target="_blank">
                                                            <span class="btn btn-link fa fa-hand-o-up"></span>
                                                        </a>
                                                    </td>
                                                </tr>
                                    <?php

                                                $prev = $row->serialNo;

                                    ?>


                                    <?php
                                            }



                                            if(!empty($row->serialNo)) {
                                    ?>

                                                <tr>
                                                    <td class="text-left"><?php echo $row->serialNo;?></td>
                                                    <td class="text-left"><?php echo $row->date;?></td>
                                                    <td class="text-left"><?php echo $row->venName;?></td>
                                                    <td class="text-left"><?php echo $row->budget_period;?></td>
                                                    <td class="text-left"><?php echo $row->account_name;?></td>
                                                    <td class="text-right"><?php echo number_format($row->budgeted_amount,2);?></td>
                                                    <td class="text-right"><?php echo number_format($row->utilized_amount,2);?></td>
                                                    <td class="text-right"><?php echo number_format($row->balance_amount,2);?></td>
                                                    <td class="text-right"><?php echo number_format($row->amount ,2);?></td>
                                                    <td class="text-left"><?php echo $row->site;?></td>
                                                    <td class="text-left"><?php echo $row->class;?></td>
                                                    <td class="text-left"><?php echo $row->memo;?></td>
                                                    <td class="text-left"><?php echo $row->due_date;?></td>
                                                    <td class="text-left"><?php echo $row->vendor_shipmentno;?></td>
                                                    <td class="text-center remove"></td>
                                                </tr>


                                    <?php
                                            }

                                            $i++;
                                        }
                                    ?>


                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div><!-- /.box -->

        </div><!-- /.box-body -->

        <div class="apnel-footer">
        <!--Footer-->
        </div><!-- /.box-footer-->

        </div><!-- /.box -->

    </section><!-- /.content -->

</div> <!-- /.content-wrapper -->

<script>
    $(document).ready(function(){
        $('.selectize').select2();
        // $('#table_report tbody tr td:last-child').addClass('remove');
    });

    function getDoctorDetails(doctor) {

        $.ajax({
            url: "<?php echo base_url(); ?>Channel_setup/getDoctorDetails",
            sync: false,
            type: 'POST',
            data: {
                'doctor' : doctor
            },
            success: function (data) {

                if(data!=''){

                    var json_value      =   JSON.parse(data);
                    $('#doctor_catergory').val(json_value[0]['doctor_catergory']);
                    $('select').select2();

                }

            },
            complete: function(){
                $('select').select2();
            }
        });

        $('select').select2();

    }

    function getDoctors(doctor_catergory){

        $('#doctor').html('');

        let doctors_str = "<option value=''></option>";

        $.ajax({
            url: "<?php echo base_url(); ?>Channel_setup/getDoctors",
            sync: false,
            type: 'POST',
            data: {
                'doctor_catergory' : doctor_catergory
            },
            success: function (data) {

                if(data!=''){

                    var json_value      =   JSON.parse(data);

                    for( var i=0; i<json_value.length; i++ ){
                        doctors_str += '<option value="'+json_value[i]['name']+'">'+json_value[i]['code']+"-"+json_value[i]['name']+'</option>';
                    }

                    $('select').select2();

                }

            },
            complete: function(){
                $('#doctor').html(doctors_str);
                $('select').select2();
            }
        });

        $('select').select2();

    }

</script>

<script>
    window.onload= $('.sidebar-mini').addClass('hold-transition skin-blue sidebar-collapse sidebar-mini');
</script>
