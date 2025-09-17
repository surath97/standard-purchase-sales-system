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
          Onhand Serial Report
        </h1>
      </div>
      <div class="col-sm-6 pull-right no-padding" style="text-align: right">
        <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
        <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="4" data-table-export-name="Onhand Serial Report <?php echo !empty($site) ? 'Site - '.$site: '';?>" data-table-export-heading="Onhand Serial Report <?php echo !empty($site) ? '| Site - '.$site: '';?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
        <button type="button" style="border-radius: 4px;" data-table="table_report" data-table-cols="4" data-table-export-name="Onhand Serial Report <?php echo !empty($site) ? 'Site - '.$site: '';?>" data-table-export-heading="Onhand Serial Report <?php echo !empty($site) ? '| Site - '.$site: '';?>" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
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
              <form class="form-horizontal" action="<?php echo base_url('Serial_reports_con/Inventory_tracking_reports'); ?>" method="post">
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="item" class="col-sm-12"> Item </label>
                      <div class="col-sm-12">
                        <select name="item" class="form-control selectize">
                          <option value="">All</option>
                          <?php foreach ($itemList as $value)
                          {?>
                            <option <?php if($item==$value->subName2){?> selected=""<?php } ?> value="<?php echo $value->itemName;?>"><?php echo $value->itemName;?></option>
                          <?php }?>
                        </select>
                        <?php echo form_error('from'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="site" class="col-sm-12"> Site</label>
                      <div class="col-sm-12">
                        <select name="site" class="form-control selectize">
                          <option value="">All</option>
                          <?php foreach ($siteList as $value)
                          {?>
                            <option <?php if($site==$value->siteName){?> selected=""<?php } ?> value="<?php echo $value->siteName;?>"><?php echo $value->siteName;?></option>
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
          <div class="panel-body" style="width:100%; overflow:auto;background: #FFF; padding-top:0px;">
            <div class="">
              <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                <thead>
                  <tr>
                    <th style="text-align: center" >Item Name</th>
                    <th style="text-align: center" >Serial Numbers</th>
                    <th style="text-align: center" >Warranty Period</th>
                    <th style="text-align: center" >Site</th>
                    <th style="text-align: center" ></th>
                  </tr>
                </thead>
                <tbody>

                  <?php
                  $prevItem   =   "";
                  foreach ($data_list as $row){

                    if($row->Item!=$prevItem){
                      ?>
                      <tr>
                        <th style="text-align: left" ><b><?php echo $row->Item;?></b></th>
                        <th style="text-align: left" ></th>
                        <th style="text-align: left" ></th>
                        <th style="text-align: left" ></th>
                        <!-- <td  class="text-blue text-right"  style="text-align: center" ><i class="fa fa-hand-o-up "></i></td> -->
                      </tr>
                      <?php
                    }
                    ?>

                    <tr>
                      <td style="text-align: left" ></td>
                      <td style="text-align: left" ><?php echo $row->Serial;?></td>
                      <td style="text-align: left" ><?php echo $row->warranty;?> Months</td>
                      <td style="text-align: left" ><?php echo $row->Site;?></td>
                      <td  class="text-blue text-right"  style="text-align: center" ><i class="fa fa-hand-o-up "></i></td> 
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
  $(".selectize").select2();
  $('#dtt').DataTable( {
    "filter":   false,
    "paging":   false,
    "ordering": false,
    "info":     false,
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excel',
        title: 'Inventory Tracking Report ',
        exportOptions: {
          columns: [ 0, 1, 2,3]
        }
      },
      {
        extend: 'pdf',
        title: 'Inventory Tracking Report ',
        exportOptions: {
          columns: [ 0, 1, 2,3]
        }
      }
    ]
  } );
});
</script>
