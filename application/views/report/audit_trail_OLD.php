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
      .col-sm-2
      {
        width: 14.28571428571429%;
        padding: 0px 3px 0px 0px;
        *width: 14.28571428571429%;
      } 
    }
</style>
<div class="content-wrapper">
  <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Audit Trail
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="11"
      data-table-export-name="Audit Trail"
      data-table-export-heading="Audit Trail<br><?php echo (!empty($this->input->post('form_type')) ? '(Filter - '.$this->input->post('form_type').')': '');?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat hide"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  style="border-radius: 4px;" data-table="table_report" data-table-cols="11"
      data-table-export-name="Audit Trail"
      data-table-export-heading="Audit Trail<br><?php echo (!empty($this->input->post('form_type')) ? '(Filter - '.$this->input->post('form_type').')': '');?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat hide"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content" style="padding-top:10px;">
    <div class="sys-notifications">
      <?php
      $success_msg = $this->session->flashdata('success_msg');
      if (!empty($success_msg)) { ?>
        <div class="alert alert-info information col-md-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
          <i class="fa fa-thumbs-o-up fa-fw"></i>
          <?php echo $this->session->flashdata('success_msg'); ?>
        </div>
        <?php $this->session->set_flashdata("success_msg", "");
      } ?>
      <?php
      $error_msg = $this->session->flashdata('error_msg');
      if (!empty($error_msg)) { ?>
        <div class="alert alert-warning information col-md-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
          <i class="fa fa-thumbs-o-down fa-fw"></i>
          <?php echo $this->session->flashdata('error_msg'); ?>
        </div>
        <?php $this->session->set_flashdata("error_msg", "");
      } ?>
    </div>
    <div class="panel panel-primary">
      <form  class="form-horizontal" action="<?php echo base_url('Audit_trail/index_OLD');?>" method="post">
        <div class="panel-body" style="padding:10px 15px 0 15px;">
          <div class="col-sm-2">
            <div class="form-group"> 
              <label for="dates" class="col-sm-12">Dates</label>
              <div class="col-sm-12">
                <select name="dates"  id="erp_date_range_category_select" class="form-control required">
                  <?php foreach ($this->date_range_types as $value): ?>
                    <option value="<?php echo $value ?>" <?php $dates = empty($dates)? 'All': $dates; echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                  <?php endforeach; ?>
                </select>
                <?php echo form_error('dates'); ?>
              </div>
            </div>
          </div>
          <div class="col-sm-2">
            <div class="form-group">
              <label for="from" class="col-sm-12">From</label>
              <div class="col-sm-12">
                <div class="input-group">
                  <input type="text" class="form-control date-picker erpDatePickerFrom  required" data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="" value="<?php echo $from; ?>">
                  <!-- <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div> -->
                </div>
      
              </div>
            </div>
          </div>
          <div class="col-sm-2">
            <div class="form-group">
              <label for="to" class="col-sm-12">To</label>
              <div class="col-sm-12">
                <div class="input-group">
                  <input type="text" class="form-control date-picker erpDatePickerTo required"  data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="" value="<?php echo $to; ?>">
                  <!-- <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div> -->
                </div>
                <?php echo form_error('to'); ?>
              </div>
            </div>
          </div>
      
          <div class="col-sm-2">
            <div class="form-group"> 
              <label class="control-label col-sm-12">Filter</label>
              <div class="col-sm-12">
                <select class="form-control" name="form_type" id="form_type">
                  <option></option>
                  <option value="GRN" <?php if($form_type=='GRN'){ echo 'selected'; }?>>GRN</option>
                  <option value="GRNRETURN" <?php if($form_type=='GRNRETURN'){ echo 'selected'; }?>>GRN Return</option>
                  <option value="INVOICE" <?php if($form_type=='INVOICE'){ echo 'selected'; }?>>Invoice</option>
                  <option value="SALESRETURN" <?php if($form_type=='SALESRETURN'){ echo 'selected'; }?>>Sales Return</option>
                  <option value="Cash Sales" <?php if($form_type=='Cash Sales'){ echo 'selected'; }?>>Cash Sales</option>
                  <option value="BILL" <?php if($form_type=='BILL'){ echo 'selected'; }?>>Bill</option>
                  <option value="DEPOSITE" <?php if($form_type=='DEPOSITE'){ echo 'selected'; }?>>Deposit</option>
                  <option value="WRITECHECK" <?php if($form_type=='WRITECHECK'){ echo 'selected'; }?>>Write Check</option>
                </select>
              </div>
            </div>
          </div>
          <!-- Search bar -->
          <div class="col-sm-2 pull-right">
            <div class="form-group">
              <label for="to" class="col-sm-12"> Search</label>
              <div class="col-sm-12">
                <!-- <div class="input-group"> -->
                  <input type="text"  data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                  <!-- <div class="input-group-addon">
                    <i class="fa fa-search"></i>
                  </div> -->
                <!-- </div> -->
              </div>
            </div>
          </div>
        </div>

        <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat hidden"><i class="fa fa-list "></i> View Report</button>

      </form>
    
    <div class="clearfix"></div>
      <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
        <div class="">
              <table id="table_report" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">
                <thead style="background-color: white;">
                  <tr>
                    <th style="text-align: center">Type</th>
                    <th style="text-align: center">Serial No</th>
                    <th style="text-align: center">Modified</th>
                    <th style="text-align: center">User</th>
                    <th style="text-align: center">State</th>
                    <th style="text-align: center">Trans. Date</th>
                    <th style="text-align: center">Name</th>
                    <th style="text-align: center">Memo</th>
                    <th style="text-align: center">Account</th>
                    <th style="text-align: center">Debit</th>
                    <th style="text-align: center">Credit</th>
                    <th style="text-align: center"></th>

                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i=0;
                  $z=0;
                  $previous="";
                  $previousType="";
                  $previous2="";
                  $lastId=0;

                  if($table_data!=''){

                  
                  foreach($table_data as $row){
                    if($previous=="" OR $previous!=$row->trserial OR $previousType!=$row->maintype ){
                      $previous=$row->trserial;
                      $previousType=$row->maintype;
                      $link="";
                      if($row->maintype=="INVOICE"){$link="Invoice_control/SelectUpdate/".$row->trserial;}
                      if($row->maintype=="CASHINVOICE"){$link="customer_controll/Cash_invoice_controll/selectUpdate/".$row->trserial;}
                      if($row->maintype=="SALESRETURN"){$link="customer_controll/Sales_return_controll/selectUpdate/".$row->trserial;}
                      if($row->maintype=="GRN"){$link="Grn_control/selectUpdate/".$row->trserial;}
                      if($row->maintype=="GRNRETURN"){$link="Grn_returns_control/selectUpdate/".$row->trserial;}
                      if($row->maintype=="ISSUENOTE"){$link="Grn_returns_control/selectUpdate/".$row->trserial;}
                      if($row->maintype=="SALESRETURN"){$link="Sales_return_controll/selectUpdate/".$row->trserial;}
                      if($row->maintype=="CUSTOMERPAYMENT"){$link="customer_controll/Customer_payment_control/selectUpdate/".$row->trserial;}
                      ?>
                      <tr>

                        <td  style="border-right:0px;background-color:#AAA;color:#FFF;">
                          <?php if($link!=""){
                            echo "<a href='#' target='_blank' style='color:inherit;'>";
                          }
                          ?>
                          <b><?php echo htmlentities($row->maintype);?></b>
                          <?php if($link!=""){
                            echo "</a>";
                          }
                          ?>
                        </td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                        <td style="border-right:0px;background-color:#AAA;color:#FFF;"></td>
                      </tr>

                      <?php
                    }
                    if($previous2=="" OR $previous2!=$row->mainid){
                      $previous2=$row->mainid;
                      ?>
                      <tr>

                        <td></td>
                        <td><?php echo htmlentities($row->trserial);?></td>
                        <td><?php echo htmlentities($row->mainenterdate);?></td>
                        <td><?php echo htmlentities($row->mainuser);?></td>
                        <td><?php echo htmlentities($row->mainstate);?></td>
                        <td  style="text-align: center"><?php echo htmlentities($row->maindate);?></td>
                        <td><?php if($row->upmain2==1){echo "<b>"; }?><?php echo htmlentities($row->mainname);?><?php if($row->upmain2==1){echo "</b>"; }?></td>
                        <td><?php echo htmlentities($row->mainmemo);?></td>
                        <td><?php echo htmlentities($row->mainaccount);?></td>

                        <td  style="text-align:right;"><?php if($row->upmain==1){echo "<b>"; }?><?php echo htmlentities(number_format($row->maindebit,2));?><?php if($row->upmain==1){echo "</b>"; }?></td>
                        <td  style="text-align:right;"><?php if($row->upmain==1){echo "<b>"; }?><?php echo htmlentities(number_format($row->maincredit,2));?><?php if($row->upmain==1){echo "</b>"; }?></td>
                        <form target='_blank' action='<?php echo base_url("Transaction_con/select_id");?>' method='post'>
                                  <td  class="text-blue text-right"  style="text-align: center" ><button class="btn btn-link fa fa-hand-o-up "></button>
                                  <input type='hidden' name='serial' id='serial' value='<?php echo $row->trserial;?>'>
                                  <input type='hidden' name='type' id='type' value='<?php echo $row->maintype;?>'>
                                  </td>
                                  </form>


                      </tr>


                    <?php } if($row->trserial!=""){?>
                      <tr>

                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><?php if($row->up2==1){echo "<b>"; }?><?php echo htmlentities($row->memo);?><?php if($row->up2==1){echo "</b>"; }?></td>
                        <td><?php if($row->up2==1){echo "<b>"; }?><?php echo htmlentities($row->account);?><?php if($row->up2==1){echo "</b>"; }?></td>

                        <td style="text-align:right;"><?php if($row->up1==1){echo "<b>"; }?><?php echo htmlentities(number_format($row->debit,2));?><?php if($row->up1==1){echo "</b>"; }?></td>
                        <td style="text-align:right;"><?php if($row->up1==1){echo "<b>"; }?><?php echo htmlentities(number_format($row->credit,2));?><?php if($row->up1==1){echo "</b>"; }?></td>


                      </tr>

                      <?php
                    }
                    $lastId=$row->mainid;
                    }
                  }
                  ?>


                </tbody>
              </table>
            </div>
          </div>
          </div>


          <script>
          $(document).ready(function(){
            $("body").addClass('sidebar-collapse');
          });

          function load_this_area(this_element){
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

          </script>


          <!--*************************end of creating your amazing application!********************-->
        <div class="apnel-footer">
          
        </div><!-- /.box-footer-->

    </section><!-- /.content -->
  </div> <!-- /.content-wrapper -->
