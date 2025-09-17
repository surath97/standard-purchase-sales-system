<style>
.select2-container--default .select2-selection--single .select2-selection__arrow b{
  margin-top: 4px;
}
.select2-container--default .select2-selection--single
{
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
  .col-md-2,
  .col-sm-2,
  .col-lg-2 {
    width: 14.28571428571429%;
    padding: 0px 3px 0px 0px;
    *width: 14.28571428571429%;
  }
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header" style="padding-top:10px;">
        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                Fixed Asset Listing
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-md-6 pull-right no-padding" style="text-align: right">
            <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
            
            <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="9"
                data-table-export-name="Fxed Asset Listing From - <?php echo $from ?> To - <?php echo $to ?>"
                data-table-export-heading="Fxed Asset Listing<br>From - <?php echo $from ?> To - <?php echo $to ?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
                value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF
            </button>
            
            <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="9"
                data-table-export-name="Fxed Asset Listing From - <?php echo $from ?> To - <?php echo $to ?>"
                data-table-export-heading="Fxed Asset Listing<br>From - <?php echo $from ?> To - <?php echo $to ?>
                <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
                value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel
            </button>

            <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
    </section>
    <div class="clearfix"></div>
    <!-- Main content -->
    <section class="content" style="padding-top:10px;">

        <!-- Default box -->
        <div class="sys-notifications">
            
            <?php 
            $success_msg = $this->session->flashdata('success_msg');
            if (!empty($success_msg)) { ?>
                <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                    <i class="fa fa-thumbs-o-up fa-fw"></i>
                    <?php echo $this->session->flashdata('success_msg'); ?>
                </div>
                <?php $this->session->set_flashdata("success_msg", "");
            } ?>
            <?php 
            $error_msg = $this->session->flashdata('error_msg');
            if (!empty($error_msg)) { ?>
                <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                    <i class="fa fa-thumbs-o-down fa-fw"></i>
                <?php echo $this->session->flashdata('error_msg'); ?>
                </div>
                <?php $this->session->set_flashdata("error_msg", "");
            } ?>
            <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->

               
        </div>
        <div class="panel panel-primary">
            <div class="">
                <div class="">
                    <div class="">
                        <form class="form-horizontal" action="<?php echo base_url('Report_con_fixedasset/submit_fixedasset_listing'); ?>" method="post">
                            <div class="panel-body" style="padding:10px 15px 0 15px;">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="dates" class="col-sm-12 ">Dates
                                            <!--<span style="color:red;" >*</span>-->
                                        </label>
                                        <div class="col-sm-12">
                                            <select name="dates"  id="erp_date_range_category_select" class="form-control required select2">
                                                <?php foreach ($this->date_range_types as $value): ?>
                                                <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'Today': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php echo form_error('dates'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="from" class="col-sm-12"> From
                                            <!--<span style="color:red;" >*</span>-->
                                        </label>
                                        <div class="col-sm-12 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker erpDatePickerFrom required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                                <!-- <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div> -->
                                            </div>
                                            <?php echo form_error('from'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="to" class="col-sm-12"> To 
                                            <!--<span style="color:red;" >*</span>-->
                                        </label>
                                        <div class="col-sm-12 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker erpDatePickerTo required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                                <!-- <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div> -->
                                            </div>
                                            <?php echo form_error('to'); ?>
                                        </div>
                                    </div>
                                </div>
                                    <!-- search bar -->
                                <div class="col-sm-2 pull-right">
                                    <div class="form-group">
                                        <label for="to" class="col-sm-12"> Search</label>
                                        <div class="col-sm-12">
                                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                                        <!-- <div class="input-group-addon">
                                            <i class="fa fa-search"></i>
                                        </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>                                
                                 
                            <div class="box-footer hide">
                                <div class="col-sm-4 btn-toolbar "></div>
                                <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                    <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                    <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                    <!--<button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>-->
                                    <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                </div>
                            </div><!-- /.box-footer -->
                        </form>
                    <!--<hr>-->
                    </div>                        
                </div> 
                <div class="clearfix"></div>
                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
                    <div class="">
                        <table style=" font-size: 10pt;background-color: #fff;" class=" change_order_items table table-striped table-condensed- table-bordered">
                            <thead>
                                <tr>
                                    <th style="text-align: center " >Item</th>
                                        <th style="text-align: center" >FAM Number</th>
                                        <th style="text-align: center" >Purchase Date</th>
                                        <th style="text-align: center" >Purchase Description</th>
                                        <th style="text-align: center" >Account</th>
                                        <th style="text-align: center" >Cost</th>
                                        <th style="text-align: center" ></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;                                        
                                
                                $type = '';
                                $total_amount = 0;
                                $total_balance = 0;
                                
                                $previousType = '';
                                
                                $total_NBT= 0;
                                $total_VAT= 0;
                                $total_Amount= 0;
                                

                                if (!empty($table_data)) {
                                    foreach ($table_data as $t_data) {
                                        
                                        $i++;
                                        $type = $t_data->FAMNumber;
                                        
                                        if ($i == 1){  // Only For the First row 
                                            ?>
                                                <tr>
                                                    <td colspan="6"></td> 
                                                <!--    <td colspan="2"></td>  
                                                    <td><b><?php // echo $type; ?></b></td>
                                                    <td colspan="2"></td>-->
                                                </tr>
                                            <?php
//                                                    continue;
                                        }// end of first column
                                        
                                        
                                        // for other rows
                                        IF($i>1){ // new add ------**
                                            
                                            $previousType = $table_data[($i - 2)]->FAMNumber;
                                        }
//                                                echo '$previousType='.($i-1).' '.$previousType;
                                        if( ($previousType == $type) || ($i == 1) ){
                                            
//                                                   only 1st row total balance
                                            $total_balance += $t_data->Cost;
                                            
//                                                    $total_Amount += $t_data->amount;
//                                                    $total_NBT += $t_data->NBT;
//                                                    $total_VAT += $t_data->VAT;
                                            
                                            
                                        if($type!=""){
                                                ?>
                                        <!--all rows data view row reject one data set // allowed another data set-->            
                                                    <tr>
                                                        <td  style="text-align: left" > <?php echo $t_data->Item; ?></td>
                                                        <td  style="text-align: left" > <?php echo $t_data->FAMNumber; ?></td>
                                                        <td  style="text-align: center" ><?php echo $t_data->PurchaseDate; ?> </td>
                                                        <td  style="text-align: left" > <?php echo $t_data->PurchaseDescription; ?></td>
                                                        <td  style="text-align: left" > <?php echo $t_data->Account; ?></td>
                                                        <td style="text-align: right"><b><?php echo number_format($t_data->Cost,'2','.',','); ?></b></td>
                                                        <td  class="text-blue text-right"  style="text-align: center" ><i class="fa fa-hand-o-up "></i></td>
                                                    </tr>
                                                <?php
                                                }
                                        }
                                        else { // if new type 
                                            if($previousType!=""){ 
//                                 --------- over one recode end type total 
                                        ?>
                                                    <?php
//                                                            echo "<pre>";
//                                                            print_r($t_data);
//                                                            ?>
                                            <?php 
                                            
                                            $total_amount += $total_balance;
                                            
                                            $total_balance = 0;
                                            
                                            
                                            $total_balance += $t_data->Cost;
//                                            ----------------------------------------------------
                                            
                                            
//                                                    $total_NBT += $t_data->NBT;
//                                                    $total_VAT += $t_data->VAT;
                                            
//                                                    $total_Amount+= $t_data->amount;
                                            
                                            }
                                            ?>
                                                <tr>
                                                    <td colspan="6"></td>
                                                </tr>
                                                
                                            <?php
                                            if($type!=""){ //add new line
                                                    ?>
                                    <!--  1< reult set frist row result set-->
                                                        <tr>
                                                        <td  style="text-align: left" > <?php echo $t_data->Item; ?></td>
                                                        <td  style="text-align: left" > <?php echo $t_data->FAMNumber; ?></td>
                                                        <td  style="text-align: center" ><?php echo $t_data->PurchaseDate; ?> </td>
                                                        <td  style="text-align: left" > <?php echo $t_data->PurchaseDescription; ?></td>
                                                        <td  style="text-align: left" > <?php echo $t_data->Account; ?></td>
                                                        <td style="text-align: right"><b><?php echo number_format($t_data->Cost,'2','.',','); ?></b></td>
                                                        <td  class="text-blue text-right"  style="text-align: center" ><i class="fa fa-hand-o-up "></i></td>
                                                    </tr>
                                                    <?php                                                        
                                                continue;
                                                // break;
                                            }
                                        }
                                        
                                    ?>

                                    <?php


                                } // end of for loop 
                                
//                 ***************************only 1st row**********************
                                
                                    $total_amount += $total_balance;
                                    
                                    
                                    
                                ?>
                            <!--last data set last row  total amount-->  
                                                            
                                <!-- external row -->
                                        <tr>
                                            <td style="text-align: center" colspan="6"></td>
                                        </tr>
                                <!--all  recode totals-----> 
                                        <tr>
                                            
                                            <td styles="text-align: center"><b>Total </b></td>
                                            <td style="text-align: center" colspan="4"></td>
                                            <!--<td style="text-align: right" ><b><u><?php echo number_format($total_Amount,'2','.',','); ?></u></b></td>-->
                                            <!--<td style="text-align: right" ><b><u><?php echo number_format($total_NBT,'2','.',','); ?></u></b></td>-->
                                            <!--<td style="text-align: right" ><b><u><?php echo number_format($total_VAT,'2','.',','); ?></u></b></td>-->
                                            <td style="text-align: right" ><b><u><?php echo number_format($total_amount,'2','.',','); ?></u></b></td>
                                        </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
  

                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
