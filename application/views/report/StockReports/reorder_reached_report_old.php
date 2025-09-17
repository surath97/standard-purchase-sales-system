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
</style>
<div class="content-wrapper">
  <section class="content-header">
    <div class="col-sm-6">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Reorder Level Reached Items
      </h1>
    </div>
    <div class="col-sm-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat hide"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table="table_report" data-table-cols="3" data-table-export-name="Re-Order Reached Report Site - <?php echo $site;?>" data-table-export-heading="Re-Order Reached Report | Site - <?php echo $site;?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="3" data-table-export-name="Re-Order Reached Report Site - <?php echo $site;?>" data-table-export-heading="Re-Order Reached Report | Site - <?php echo $site;?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <button type="reset" for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content">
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
          <form id="reorder" method="post" action="<?php echo base_url('Stock_reports_con/viewReoderReachedItems');?>">
            <div class="panel-body">
              <div class="col-sm-4">
              <label class="label-control">Site Name</label>
              <select class="form-control selectize" name="siteName" id="siteName" onchange="$('#reorder').submit()">
                <option value=""></option>

                <?php
                foreach ($siteList as $row){?>
                  <option <?php if($row->siteName==$site){echo "selected";}?> value="<?php echo $row->siteName;?>"><?php echo $row->siteName;?></option>
                <?php }
                ?>
              </select>
              <br/>
            </div>
            </div>
          </form>

          <div class="clearfix"></div>
          <div class="panel-body well">
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
              <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                <thead>
                  <tr>
                    <th style="text-align: center">Item Name</th>
                    <th style="text-align: center">On Hand</th>
                    <th style="text-align: center">Re Order Level</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($table as $value)
                  {?>
                    <tr>
                      <td style="text-align: center"><?php echo $value->itemName;?></td>
                      <td style="text-align: center"><?php echo number_format($value->onHandVal,0);?></td>
                      <td style="text-align: center"><?php echo number_format($value->reOrderLvl,0);?></td>
                    </tr>
                  <?php }?>
                </tbody>
              </table>
            </div><!-- /.box-body -->
          </div><!-- /.box-body -->
        </div>
      </div><!-- /.box -->

    </section><!-- /.content -->
  </div><!-- /.content-wrapper -->
