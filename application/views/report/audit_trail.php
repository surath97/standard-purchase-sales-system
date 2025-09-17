<!-- 

  MHP 2022/05/23 - Taken From Hero Lanka Ja000563

 -->

<style>
.select2-container--default .select2-selection--single .select2-selection__arrow b{
  margin-top: 4px;
}
.select2-container--default .select2-selection--single
{
  border: 1px solid rgba(0,0,0,0.2);
  border-radius: 0px;
  height: 34px;
  padding-top: 6px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow{
  top: -2px
}

.select2.select2-container.select2-container--default {
  width: 100% !important;
}

.col-md-2{
  padding: 0 3px 0 0 !important;
}

</style>
<div class="content-wrapper">
  <section class="content-header">
    <div class="col-md-4">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Audit Trail
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat hide"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="11"
      data-table-export-name="Audit Trail"
      data-table-export-heading="Audit Trail<br><?php echo (!empty($this->input->post('form_type')) ? '(Filter - '.$this->input->post('form_type').')': '');?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat hide"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="11"
      data-table-export-name="Audit Trail"
      data-table-export-heading="Audit Trail<br><?php echo (!empty($this->input->post('form_type')) ? '(Filter - '.$this->input->post('form_type').')': '');?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning btn-flat hide"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content">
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
      <div class="col-sm-12 well">
        <form action="<?php echo base_url('Audit_trail');?>" method="post">
          <div class="col-md-2">
            <label class=" col-md-12 no-padding">Filter:</label>
            <div class="col-md-12 no-padding">
              <select class="form-control" name="form_type" id="form_type">
                <option value="">All</option>
                <option value="GRN">GRN</option>
                <option value="GRNRETURN">GRN Return</option>
                <option value="INVOICE">Invoice</option>
                <option value="SALESRETURN">Sales Return</option>
                <option value="Cash Sales">Cash Sales</option>
                <option value="BILL">Bill</option>
                <option value="DEPOSITE">Deposit</option>
                <option value="WRITECHECK">Write Check</option>
                <option value="CUSTOMERPAYMENT">Customer Payment</option>
                <option value="JOURNAL">Journal</option>
              </select>
            </div>
          </div>
          <div class="col-md-2 " style='padding-left: 0px;'>
                    <!-- <div class=""> -->
                      <label for="dates" class="col-sm-12  no-padding ">Date:</label>
                      <div class="col-sm-12 no-padding">
                        <select name="dates"   id='dates' class="form-control required" onchange='setdate();'>
                          <?php $i=0; foreach ($date as $value): ?>
                            <option <?php if($table_data['dates'] == $i ){ echo 'selected';}?>  value="<?php echo $i; ?>"><?php echo $value ?></option>
                          <?php  $i++; endforeach; ?>
                        </select>
                        <?php echo form_error('dates'); ?>
                      <!-- </div> -->
                    </div>
                  </div>
          <div class="col-md-2  " >
                    <div class="">
                      <label for="from" class="col-sm-12 no-padding "> From:</label>
                      <div class="col-sm-12 no-padding">
                        <div class=" input-group">
                          <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php if(!empty($table_data['from'])){ echo  $table_data['from']; } else{ echo "1990-01-01"; }?>" data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                          <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div>
                        </div>
                        <?php echo form_error('from'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-2 " >
                    <div class="">
                      <label for="from" class="col-sm-12 no-padding " style='width:25%;'> To:</label>
                      <div class="col-sm-12 no-padding ">
                        <div class=" input-group" style='width: 100%;'>
                          <input type="text" class="form-control date-picker required erpDatePickerFrom"  value="<?php if(!empty($table_data['to'])){ echo $table_data['to']; } else { echo date('Y-m-d'); }?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                          <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div>
                        </div>
                        <?php echo form_error('from'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-2 " >
                  <div class="col-sm-12 "></div>
                  <div class="col-sm-12 " style='padding-top:23px;'><button type="search" class="btn btn-info" name="search" id="search" value="search">Search</button></div>
                      
                  </div>
        </form>
      </div>
      <div class="box-body well">
        <div class="box box-primary col-sm-12 animated zoomIn">
          <div class="box-header with-border">
          </div>
          <div class="panel panel-body well">
            <div class="col-sm-12">
              <table id="table_report" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">
                <thead style="background-color: white;">
                  <tr>
                    <th>Type</th>
                    <th>Serial No</th>
                    <th>Modified</th>
                    <th>User</th>
                    <th>State</th>
                    <th>Trans. Date</th>
                    <th>Name</th>
                    <th>Memo</th>
                    <th>Account</th>
                    <th>Debit</th>
                    <th>Credit</th>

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
                  foreach($table_data['res'] as $row){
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
                        <td><?php echo htmlentities($row->maindate);?></td>
                        <td><?php if($row->upmain2==1){echo "<b>"; }?><?php echo htmlentities($row->mainname);?><?php if($row->upmain2==1){echo "</b>"; }?></td>
                        <td><?php echo htmlentities($row->mainmemo);?></td>
                        <td><?php echo htmlentities($row->mainaccount);?></td>

                        <td  style="text-align:right;"><?php if($row->upmain==1){echo "<b>"; }?><?php echo htmlentities(number_format($row->maindebit,2));?><?php if($row->upmain==1){echo "</b>"; }?></td>
                        <td  style="text-align:right;"><?php if($row->upmain==1){echo "<b>"; }?><?php echo htmlentities(number_format($row->maincredit,2));?><?php if($row->upmain==1){echo "</b>"; }?></td>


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
                  ?>


                </tbody>
              </table>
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
          function setdate(){
        var date = document.getElementById('dates').value;

        if(date == '0'){
            document.getElementById('from').value = '1990-01-01';
            document.getElementById('to').value=<?php echo json_encode(date("Y-m-d"));?>;
        }else if(date =='1'){
            document.getElementById('from').value =  document.getElementById('to').value = <?php echo json_encode(date("Y-m-d"));?>;
        }else if(date == '2'){
            document.getElementById('from').value = <?php echo json_encode(date('Y-m-d',strtotime('last Monday')));?>;
            document.getElementById('to').value=<?php echo json_encode(date('Y-m-d',strtotime('next Sunday')));?>;
        }else if(date == '3'){
            document.getElementById('from').value = <?php echo json_encode(date("Y-m-d", strtotime("last week monday")));?>;
            document.getElementById('to').value=<?php echo json_encode(date("Y-m-d", strtotime("last sunday")));?>;
        }else if(date == '4'){
            document.getElementById('from').value = <?php echo json_encode(date('Y-m-d',strtotime('first day of this month')));?>;
            document.getElementById('to').value=<?php echo json_encode(date('Y-m-d',strtotime('last day of this month')));?>;
        }else if(date == '5'){
            document.getElementById('from').value = <?php echo json_encode(date('Y-m-d',strtotime('first day of last month')));?>;
            document.getElementById('to').value=<?php echo json_encode(date('Y-m-d',strtotime('last day of last month')));?>;
        }else if(date == '6'){
            document.getElementById('from').value = <?php echo json_encode(date('Y').'-04-01');?>;
            document.getElementById('to').value=<?php echo json_encode(date('Y' ,strtotime(' +1 year')).'-03-31');?>;
        }else if(date == '7'){
            document.getElementById('from').value = <?php echo json_encode(date('Y' ,strtotime('last year')).'-04-01');?>;
            document.getElementById('to').value=<?php echo json_encode(date('Y').'-03-31');?>;
        }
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
