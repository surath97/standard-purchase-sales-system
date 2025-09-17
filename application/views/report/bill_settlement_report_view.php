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
    .col-sm-3
    {
      width: 17.5%;
      padding: 0px 3px 0px 0px;
      *width: 17.5%;
    } 
  }
  @media (min-width: 992px) {
    .col-sm-2
    {
      width: 14%;
      padding: 0px 3px 0px 0px;
      *width: 14%;
    } 
  }
  @media (min-width: 992px) {
    .col-sm-1
    {
      width: 8%;
      padding: 0px 3px 0px 0px;
      *width: 8%;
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
        Bill Settlement Detail Report
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="11"
      data-table-export-name=" Bill Settlement Detail Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading=" Bill Settlement Detail Report<br>From - <?php echo $from ?> To - <?php echo $to ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="11"
      data-table-export-name=" Bill Settlement Detail Report From - <?php echo $from ?> To - <?php echo $to ?>"
      data-table-export-heading=" Bill Settlement Detail Report<br>From - <?php echo $from ?> To - <?php echo $to ?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class=" ">
             
            <div class=" ">
                <!--***********************Start creating your amazing application!**********************-->
                <div class="box  col-sm-10">
                    <div class="">
                        <!--<h3 class="box-title"><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <div class="">
                        
                        <div class="">
                            <form class="form-horizontal" action="<?php echo base_url('Bill_settlement_report'); ?>" method="post">
                                <div class="">
                                    <div class="col-sm-3">
                                         
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-12 control-label ">Dates:
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-12">
                                            <select name="dates"  id="erp_date_range_category_select" class="form-control required select2" >
                                                <?php foreach ($this->date_range_types as $value): ?>
                                                <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'This Month': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                                                 <?php endforeach; ?>
                                                </select>
                                                <?php echo form_error('dates'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-12 control-label"> From: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-12 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker erpDatePickerFrom required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('from'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-12 control-label"> To: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-12 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-12 control-label">Filter: &nbsp;

                                            </label>
                                            <div class="col-sm-12 ">
                                                <select name="billno"  id="billno" class="form-control required selectize"  >
                                                    <option value="All" >All</option>
                                                    <?php if(!empty($bills) ){
                                                        foreach($bills as $bill){ ?>
                                                            <option value="<?php  echo $bill->billNo; ?>"  <?php if($bill->billNo == $billNo )echo 'selected'; ?>> <?php  echo $bill->billNo; ?></option>
                                                        <?php } }?>
                                                </select>
                                                <?php echo form_error('billno'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--/.box-body-->

                                <div class="box-body">
                                    <div class="col-sm-4 hide">
                                        <div class="form-group">
                                            <label for="to" class="col-sm-4 control-label"> Cheque Date: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $chdate; ?>" data-date-format="yyyy-mm-dd"  name="chdate" id="chdate" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('to'); ?>
                                            </div>
                                        </div>
                                    
                                    </div>
                                    <!--</div>-->
                                    <!--</div>-->
                                    <!--</div>-->
                                    
                                    
                                </div>

                                <!--/.box-body-->


                                <div class="box-footer hide">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6 ">
                                        <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div><!-- /.box-footer -->
                            </form>
                            <!--<hr>-->
                        </div>
                    </div>
                    <div class="">
                        <div class="">
                            <div class="">
                                <table style=" font-size: 10pt;" class=" change_order_items table table-striped table-condensed- table-bordered"  id="table_report">
                                    <thead>
                                    <tr>
                                        <th style="border-bottom: 1px solid #000; text-align: center" >Vendor Name</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center" >Bill No / GRN No</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center " >Type</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center" >Serial No</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center" >Date</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center">Class</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center">Site</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center">Rep</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center" >Memo</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center" >Amount</th>
                                        <th style="border-bottom: 1px solid #000; text-align: center" >Total</th>
                                        <th style="text-align: center" class="text-blue text-right remove"><i class="fa fa-hand-o-up "></i></th>

                                    </tr>
                                    </thead>
                                    <tbody>

                                    <?php
                                        $i = 0;

                                        $type = '';
                                        $total_amount = 0;
                                        $total_balance = 0;
                                        $previousType = '';
                                        // $previousType = $table_data[0]->billNo;
                                        // echo $previousType;
                                        
                                        $sub_balance=0;
                                        $baltotoat=0;
                                        

                                        if (!empty($table_data)) {
                                            foreach($table_data as $t_data){
                                                $type = $t_data->billNo;

                                                if($type!=$previousType){

                                                    if($i!=0){
                                    ?>
                                                        <tr style="//background-color:red;">
                                                            <td style="text-align: left; text-decoration:unset;" colspan="8"><b> Balance <?php echo $previousType;?></b></td>
                                                            <td style="text-align: right; text-decoration:unset;"><b><?php ?></b></td>
                                                            <td style="text-align: center; text-decoration:unset;"></td>
                                                            <td style="text-align: right; text-decoration:unset;"><b><?php echo number_format($sub_balance,2);?></b></td>
                                                            <td></td>
                                                        </tr>
                          
                                    <?php
                                                        $baltotoat = $baltotoat+$sub_balance;
                                                        $sub_balance=0;
                                                    }
                                    ?>
                                                  
                                                <tr style="//background-color:yellow;">
                                                    <td style="text-align: center" colspan="12"></td>
                                                </tr>
                                                <tr style="//background-color:green;">
                                                    <td style="text-align: left;font-size:15px;"><?php echo $t_data->billvenName;?></td>
                                                    <td style="text-align: left;font-size:15px;"><?php echo $t_data->billNo;?></td>
                                                    <td style="text-align: left"> <?php echo $t_data->billtype; ?></td>
                                                    <td style="text-align: center"><?php echo ''; ?></td>
                                                    <td style="text-align: center"> <?php echo $t_data->billdate; ?></td>
                                                    <td style="text-align: center"> <?php echo $t_data->billclass; ?></td>
                                                    <td style="text-align: center"> <?php echo $t_data->billsite; ?></td>
                                                    <td style="text-align: center"> <?php echo $t_data->billrep; ?></td>
                                                    <td style="text-align: center"> <?php echo $t_data->billmemo; ?></td>
                                                    <td style="text-align: right"> <?php echo number_format($t_data->billtotal, '2', '.', ','); ?></td>
                                                    <td style="text-align: right"> <?php echo number_format($t_data->billtotal, '2', '.', ','); ?></td>
                                                    <td style="text-align: center">

                                                        <form
                                                            action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                                                            method="post" target="_blank">
                                                            <input type="hidden" name="view_report" value="view_report">
                                                            <input type="hidden" name="dates" value="All">
                                                            <input type="hidden" name="from" value="<?php echo $from; ?>">
                                                            <input type="hidden" name="to" value="<?php echo $to; ?>">
                                                            <input type="hidden" name="type"
                                                            value="<?php echo $t_data->billtype; ?>">
                                                            <input type="hidden" name="serialNo"
                                                            value="<?php echo $t_data->id1; ?>">
                                                            <input type="hidden" name="filter"
                                                            value="<?php // echo $t_data->accountSubName;
                                                            ?>">
                                                            <button type="submit"
                                                            class="btn btn-link fa fa-hand-o-up"></button>
                                                        </form>

                                                    </td>
                                                </tr>
                                                   
                                    <?php
                                                  
                                                    $previousType=$type;
                                                    $sub_balance = $t_data->billtotal;
                                                }

                                                $sub_balance = $sub_balance-$t_data->formTotal;
                                            
                                    ?>
                                            
                                            <tr style="//background-color:orange;">
                                                <td style="text-align: center"> <?php //echo $t_data->cusName; ?></td>
                                                <td style="text-align: center"> <?php //echo $t_data->invoiceNo; ?></td>
                                                <td style="text-align: left"> <?php echo $t_data->formtype; ?></td>
                                                <td style="text-align: center"><?php echo $t_data->formNo; ?></td>
                                                <td style="text-align: center"> <?php echo $t_data->date; ?></td>
                                                <td style="text-align: center"> <?php echo $t_data->class; ?></td>
                                                <td style="text-align: center"> <?php echo $t_data->site; ?></td>
                                                <td style="text-align: center"> <?php echo $t_data->rep; ?></td>
                                                <td style="text-align: center"> <?php echo $t_data->memo; ?></td>
                                                <td style="text-align: right"> <?php echo number_format($t_data->formTotal, '2', '.', ','); ?></td>
                                                <td style="text-align: right"> <?php echo number_format($sub_balance, '2', '.', ','); ?></td>
                                                <td style="text-align: center">

                                                    <form
                                                        action="<?php echo base_url('Transactionbyacc/selectview'); ?>"
                                                        method="post" target="_blank">
                                                        <input type="hidden" name="view_report" value="view_report">
                                                        <input type="hidden" name="dates" value="All">
                                                        <input type="hidden" name="from" value="<?php echo $from; ?>">
                                                        <input type="hidden" name="to" value="<?php echo $to; ?>">
                                                        <input type="hidden" name="type"
                                                        value="<?php echo $t_data->formtype; ?>">
                                                        <input type="hidden" name="serialNo"
                                                        value="<?php echo $t_data->id2; ?>">
                                                        <input type="hidden" name="filter"
                                                        value="<?php // echo $t_data->accountSubName;
                                                        ?>">
                                                        <button type="submit"
                                                        class="btn btn-link fa fa-hand-o-up"></button>
                                                    </form>

                                                </td>
                                            </tr>
                                            
                                            
                                            
                                    <?php
                                                $total_balance = $total_balance+$sub_balance;
                                                $i++;
                                            }
                                    ?>
                                            <tr style="//background-color:brown;">
                                                <td style="text-align: left; text-decoration:unset;" colspan="8"><b>Balance <?php echo $previousType;?></b></td>
                                                <td style="text-align: right; text-decoration:unset;"><b><?php ?></b></td>
                                                <td style="text-align: center; text-decoration:unset;"></td>
                                                <td style="text-align: right; text-decoration:unset;"><b><?php echo number_format($sub_balance,2);?></b></td>
                                                <td></td>
                                            </tr>
                                            <tr style="//background-color:blue;">
                                                <td colspan="12"></td>
                                            </tr>
                                            <!--all  recode totals----->
                                            <tr style="//background-color:pink;">
                                                <td style="text-align: center"><b>Total Balance</b></td>
                                                <td  colspan="9"></td>
                                                <td style="border-top:2px solid #000; border-bottom:2px solid #000; text-align: right" ><b><?php echo number_format($baltotoat,'2','.',','); ?></b></td>
                                                <td></td>
                                            </tr>
                                    <?php
                                        } 
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div><!-- /.box -->
                <!-- /.box -->

                <!--*************************end of creating your amazing application!********************-->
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
  $('#table_report tbody tr td:last-child').addClass('remove');
});
</script>