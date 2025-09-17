<style>

  /*Checkboxes styles*/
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
      width: 17.5%;
      padding: 0px 3px 0px 0px;
      *width: 17.5%;
    } 
  }

</style>
<div class="content-wrapper">
  <section class="content-header" style="padding-top:10px;">
    <div class="col-md-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Serial Number History Report
      </h1>
    </div>
    <div class="col-sm-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="8" data-table-export-name="Serial Number History Report <?php echo !empty($serial_num) ? 'Serial - '.$serial_num: '';?>" data-table-export-heading="Serial Number History Report <?php echo !empty($serial_num) ? '| Serial - '.$serial_num: '';?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="8" data-table-export-name="Serial Number History Report <?php echo !empty($serial_num) ? 'Serial - '.$serial_num: '';?>" data-table-export-heading="Serial Number History Report <?php echo !empty($serial_num) ? '| Serial - '.$serial_num: '';?>" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <button type="reset" style="border-radius: 4px;" for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
    </div>
  </section>
  <div class="clearfix"></div>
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
    </div>
    <div class="panel panel-primary">
      <div class="">
        <div class="">
          <div class="">
            <form class="form-horizontal" action="<?php echo base_url('Serial_reports_con/serial_num_history'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2" style="width : 14%;">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Dates</label>
                    <div class="col-sm-12">
                      <select name="dates"  id="erp_date_range_category_select" class="form-control required" onchange="//change_datePickers();">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2" style="width : 8%;">
                  <div class="form-group">
                    <label for="from" class="col-sm-12"> From</label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerFrom" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2" style="width : 8%;">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> To </label>
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required erpDatePickerTo" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                        <!-- <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div> -->
                      </div>
                      <?php echo form_error('to'); ?>
                    </div>
                  </div>
                </div>

                <div class="col-sm-3 pull-right hide">
                  <div class="form-group">
                    <div class="col-sm-12">
                      <div class=" input-group">
                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-search"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="item" class="col-sm-12"> Serial</label>
                    <div class="col-sm-12">
                      <!-- <div class=" input-group"> -->
                        <input name="serial_num" value="<?php echo $serial_num;?>"  class="form-control" id="serial_num" type="text"/>
                      <!-- </div> -->
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="status" class="col-sm-12"> Status</label>
                    <div class="col-sm-12">
                      <select name="status" class="form-control">
                        <option value="">All</option>
                        <?php $stausList=array("IN","OUT"); foreach ($stausList as $value)
                        {?>
                          <option <?php if($status==$value){?> selected=""<?php } ?> value="<?php echo $value;?>"><?php echo $value;?></option>
                        <?php }?>
                      </select>
                      <?php echo form_error('from'); ?>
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

              <div class="col-sm-6 pull-right hide">
                <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                <button type="button" onclick="$('.dt-button.buttons-pdf.buttons-html5').trigger('click');" value="create_report"  name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                <button type="button" onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_report" name="create_report" class="btn bg-green pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
              </div>
            </form>
          </div>
        </div>
        <div class="clearfix"></div>
        <!-- <div class="panel-body well"> -->
          <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
            <div class="">
              <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                <thead>
                  <tr>
                    <th style="text-align: center" >Item Name</th>
                    <th style="text-align: center" >Serial Numbers</th>
                    <th style="text-align: center" >Serial Status</th>
                    <th style="text-align: center" >Transaction</th>
                    <th style="text-align: center" >Trans Ref No</th>
                    <th style="text-align: center" >Trans Date</th>
                    <th style="text-align: center" >Warranty Period</th>
                    <th style="text-align: center" >Site</th>
                    <th class="text-blue text-right" style="text-align: center"><i class="fa fa-hand-o-up "></i></th>

                  </tr>
                </thead>
                <tbody>

                  <?php
                  $prevItem   =   "";
                  $handmark_url = "";

                  foreach ($data_list as $row){

                    if($row->Item!=$prevItem){

                      

                  ?>
                      <?php
                    }

                    if($row->Tnx=="GRN"){
                      $handmark_url = base_url('Grn_control/selectUpdate/'.$row->grn_id);
                    }else if($row->Tnx=="SALESRETURN"){
                      $handmark_url = base_url('customer_controll/Sales_return_controll/selectUpdate//'.$row->salesreturn_id);
                    }else if($row->Tnx=="INVOICE"){
                      $handmark_url = base_url('Invoice_control/selectUpdate/'.$row->invoice_id);
                    }else if($row->Tnx=="STOCKTRNS"){
                      $handmark_url = base_url('Stock_transfer_con/selectItem/'.$row->serialNo);
                    }else if($row->Tnx=="ISSU"){
                      $handmark_url = base_url('Issue_note_controll/selectUpdate/'.$row->issuenote_id);
                    }else if($row->Tnx=="GRNRTN"){
                      $handmark_url = base_url('Grn_returns_control/selectUpdate/'.$row->grnreturn_id);
                    }else if($row->Tnx=="CASHINVOICE"){
                      $handmark_url = base_url('customer_controll/Cash_invoice_controll/selectUpdate/'.$row->cashinvoice_id);
                    }
                    ?>

                    <tr>
                      <td style="text-align: left" ><?php echo $row->Item;?></td>
                      <td style="text-align: left" ><?php echo $row->Serial;?></td>
                      <td style="text-align: left" ><?php echo $row->Tnx_Type;?></td>
                      <td style="text-align: left" ><?php echo $row->Tnx;?></td>
                      <td style="text-align: left" ><?php echo $row->serialNo;?></td>
                      <td style="text-align: center" ><?php echo $row->date;?></td>
                      <td style="text-align: left" ><?php echo $row->warranty;?> Months</td>
                      <td style="text-align: left" ><?php echo $row->Site;?></td>
                      <td  class="text-blue text-right"  style="text-align: center" >
                        <a type="submit" href="<?php echo $handmark_url; ?>" class="btn btn-link fa fa-hand-o-up"></a>
                      </td>
                    </tr>
                    <?php
                        $prevItem   =   $row->Item;
                      }
                    ?>
                </tbody>
              </table>
            </div>
        </div>

      </div><!-- /.box -->

    </div><!-- /.box-body -->
    <div class="apnel-footer">
      <!--Footer-->
    </div><!-- /.box-footer-->


</section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
$(document).ready(function(){
  $('#dtt').DataTable( {
    "filter":   false,
    "paging":   false,
    "ordering": false,
    "info":     false,
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excel',
        title: 'Serial Number History Report',
        exportOptions: {
          columns: [ 0, 1, 2,3,4,5]
        }
      },
      {
        extend: 'pdf',
        title: 'Serial Number History Report',
        exportOptions: {
          columns: [ 0, 1, 2,3,4,5]
        }
      }
    ]
  } );
});
</script>
