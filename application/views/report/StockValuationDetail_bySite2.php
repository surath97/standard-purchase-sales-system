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
        Stock By Site Details
      </h1>
    </div>
    <div class="col-sm-6 pull-right no-padding" style="text-align: right">
      <!-- <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label> -->
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="9" data-table-export-name="Stock By Site Details As Of <?php echo $to; echo (!empty($site_selected)? ' ('.$site_selected.')': '');?>" data-table-export-heading="Stock By Site Details As Of - <?php echo $to; echo (!empty($site_selected)? ' ('.$site_selected.')': '');?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="9" data-table-export-name="Stock By Site Details As Of <?php echo $to ?>" data-table-export-heading="Stock By Site Details As Of - <?php echo $to; echo (!empty($site_selected)? ' ('.$site_selected.')': '');?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form"  style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>
  <section class="content"  style="padding-top:10px;">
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
            <form class="form-horizontal" id="myform" name="myform" action="<?php echo base_url('Reports_con_11/submitReport'); ?>" method="post">
              <div class="panel-body" style="padding:10px 15px 0 15px;">
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="dates" class="col-sm-12 ">Dates</label>
                    <div class="col-sm-12">
                      <select name="dates" id="erp_date_range_category_select" class="form-control required">
                        <?php foreach ($this->date_range_types as $value): ?>
                          <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php echo form_error('dates'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-4 hide">
                  <div class="form-group">
                    <label for="from" class="col-sm-4 control-label"> From:</label>
                    <div class="col-sm-8">
                      <div class=" input-group">
                        <input type="text" class="form-control date-picker required" value="<?php echo $from; ?>"data-date-format="yyyy-mm-dd"  name="from" id="from" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-calendar"></i>
                        </div>
                      </div>
                      <?php echo form_error('from'); ?>
                    </div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> To</label>
                    <div class="col-sm-12 ">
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

                <div class="col-sm-2">
                  <div class="form-group">
                    <label for="to" class="col-sm-12"> Site </label>
                    <div class="col-sm-12 ">
                      <select name="site"  id="site" class="form-control required" onchange=" " >
                        <option value="All">All</option>
                        <?php if(!empty($list) ){
                          foreach($list as $site){ ?>
                            <option value="<?php echo $site->siteName ?>" <?php if($site->siteName == $site_selected ) {echo 'selected';} ?>  > <?php  echo $site->siteName; ?></option>
                          <?php } }?>
                      </select>
                      <?php echo form_error('site'); ?>
                    </div>
                  </div>
                </div>
                <!-- <div class="col-sm-3">
                  <div class="">
                    <div class="col-sm-12 no-padding">
                      <div class=" input-group">
                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                        <div class="input-group-addon">
                          <i class="fa fa-search"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->

              <!-- 2022/08/10 - Ja000703 -->
              <div class="col-sm-2">
                <div class="form-group">
                  <label for="class" class="col-sm-12"> Item </label>
                  <div class="col-sm-12 ">
                    <select name="item" id="item" class="form-control  " onchange=" ">
                      <option value="All">All</option>
                      <?php if (!empty($itemList)) {
                        foreach ($itemList as $list) { ?>
                          <option value="<?php echo $list->subName2 ?>" <?php if ($list->subName2 == $item_selected) {
                                                                          echo 'selected';
                                                                        } ?>> <?php echo $list->subName2; ?></option>
                      <?php }
                      } ?>
                    </select>
                    <?php echo form_error('class'); ?>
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
            <div class="box-footer hide">
              <div class="col-sm-4 btn-toolbar "></div>
              <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                <button type="submit" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                <button type="submit"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
              </div>
            </div><!-- /.box-footer -->
          </form>
          <!--<hr>-->
        </div>
        <div class="clearfix"></div>
        <!-- <div class="panel-body well"> -->
        <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
          <div class="">
            <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
              <thead>
                <tr>
                  <th style="text-align: center;" >Site</th>
                  <th style="text-align: center;" >Item</th>
                  <th style="text-align: center;" >Type</th>
                  <th style="text-align: center;" >Date</th>
                  <th style="text-align: center;" >Number</th>
                  <th style="text-align: center;" >Class</th>
                  <th style="text-align: center;" >QTY</th>
                  <th style="text-align: center;" >Cost</th>
                  <th style="text-align: center;" >On Hand</th>
                  <th style="text-align: center;width:3%" ></th>
                </tr>
              </thead>
              <tbody>
                <?php

                  $onhand=0;
                  $total_hand=0;
                  $sitecount=0;
                  $qty=0;
                  $it_name='';
                  foreach($names as $site)
                  {   $itemname='';
                    $it_name='';
                    $onhand=0;
                    ?>
                    <tr>
                      <td  colspan="8"><b><?php echo $site->siteName; ?></b></td>
                      <td></td>
                    </tr>
                    <?php
                    foreach($table_data as $data)
                    {


                      if($site->siteName == $data->site)
                      {
                        if($itemname ==='')
                        {
                          $onhand=0;
                          if($data->Category == 'GRN' || $data->Category == 'Sales Return'|| $data->Category == 'ISSURT' || $data->Category == 'Stock Transfer(+)' || $data->Category == 'Stock Adjustment' || $data->Category == 'WRITECHECK'|| $data->Category == 'Item Transfer (+)')
                          {
                            $qty=$data->Qty;
                          }
                          else
                          {
                            $qty0=$data->Qty;
                            // $qty=0-$qty0;
                            $qty=$qty0*-1;
                          }
                          $onhand+=$qty;
                          $dat=$data->Date;
                          $dat0 = strtotime($dat);
                          $date1=date('Y-m-d',$dat0);
                          ?>
                          <tr>
                            <td></td>
                            <td><b><?php echo $data->Item;?></b></td>
                            <td colspan="7"></td>
                          </tr>
                          <?php
                          $itemname = $data->Item;
                          ?>
                          <tr><td colspan="1">&nbsp;<td>
                            <td><?php echo $data->Category;?></td>
                            <td style="text-align: center"><?php echo $date1;?></td>
                            <td><?php echo $data->serialNo;?></td>
                            <td><?php echo $data->class;?></td>
                            <td style='text-align: right;'><?php echo $qty;?></td>
                            <td style='text-align: right;'><?php echo number_format($data->Cost,'2','.',',');?></td>
                            <td style='text-align: right;'><?php echo number_format($onhand,'2','.',',');?></td>
                            <form action="<?php echo base_url('Transaction_con/select_id'); ?>" target='_blank' method='post'>
                            <td  class="text-blue text-right"  style="text-align: center" >
                            <input type='hidden' name='serial' id='serial' value='<?php echo $data->serialNo;?>'>
                            <input type='hidden' name='type' id='type' value='<?php echo $data->Category;?>'>
                            <button class=" btn fa fa-hand-o-up "></button></td>
                            </form>
                          </tr>
                          <?php


                        }
                        elseif($itemname != $data->Item)
                        {
                          $sitecount+=$onhand;
                          ?>

                          <tr>
                            <td>&nbsp;</td>
                            <td colspan="7"><b>Total&nbsp; <?php echo $itemname;?></b></td>
                            <td style='text-align: right;'><b><?php echo $onhand;?><b></td>
                            </tr>
                            <tr>
                              <td colspan="8">&nbsp;<td>
                              </tr>
                              <?php
                              $onhand=0;
                              if($data->Category == 'GRN' || $data->Category == 'Sales Return'|| $data->Category == 'ISSURT' || $data->Category == 'Stock Transfer(+)' || $data->Category == 'Stock Adjustment' || $data->Category == 'WRITECHECK'|| $data->Category == 'Item Transfer (+)')
                              {
                                $qty=$data->Qty;
                              }
                              else
                              {
                                $qty0=$data->Qty;
                                // $qty=0-$qty0;
                                $qty=$qty0*-1;
                              }
                              $onhand+=$qty;
                              $itemname = $data->Item;
                              $dat=$data->Date;
                              $dat0 = strtotime($dat);
                              $date1=date('Y-m-d',$dat0);
                              ?>
                              <tr>
                                <td>&nbsp;</td>
                                <td><b><?php echo $data->Item;?> </b></td>
                                <td colspan="7"></td>
                              </tr>


                              <tr>
                                <td colspan="1">&nbsp;<td>
                                  <td><?php echo $data->Category;?></td>
                                  <td style="text-align: center"><?php echo $date1;?></td>
                                  <td><?php echo $data->serialNo;?></td>
                                  <td><?php echo $data->class;?></td>
                                  <td style='text-align: right;'><?php echo $qty;?></td>
                                  <td style='text-align: right;'><?php echo number_format($data->Cost,'2','.',',');?></td>
                                  <td style='text-align: right;'><?php echo number_format($onhand,'2','.',',');?></td>
                                  <form action="<?php echo base_url('Transaction_con/select_id'); ?>" target='_blank' method='post'>
                                  <td  class="text-blue text-right"  style="text-align: center" >
                                  <input type='hidden' name='serial' id='serial' value='<?php echo $data->serialNo;?>'>
                                  <input type='hidden' name='type' id='type' value='<?php echo $data->Category;?>'>
                                  <button class=" btn fa fa-hand-o-up "></button></td>
                                  </form>
                                </tr>


                                <?php
                              }
                              else
                              {

                                if($data->Category == 'GRN' || $data->Category == 'Sales Return'|| $data->Category == 'ISSURT' || $data->Category == 'Stock Transfer(+)' || $data->Category == 'Stock Adjustment' || $data->Category == 'WRITECHECK'|| $data->Category == 'Item Transfer (+)')
                                {
                                  $qty=$data->Qty;
                                }
                                else
                                {
                                  $qty0=$data->Qty;
                                  // $qty=0-$qty0;
                                  $qty=$qty0*-1;
                                }
                                $onhand+=$qty;
                                $dat=$data->Date;
                                $dat0 = strtotime($dat);
                                $date1=date('Y-m-d',$dat0);

                                ?>
                                <tr>
                                  <td colspan="1">&nbsp;<td>
                                    <td><?php echo $data->Category;?></td>
                                    <td style="text-align: center"><?php echo $date1;?></td>
                                    <td><?php echo $data->serialNo;?></td>
                                    <td><?php echo $data->class;?></td>
                                    <td style='text-align: right;'><?php echo $qty;?></td>
                                    <td style='text-align: right;'><?php echo number_format($data->Cost,'2','.',',');?></td>
                                    <td style='text-align: right;'><?php echo number_format($onhand,'2','.',',');?></td>
                                    <form action="<?php echo base_url('Transaction_con/select_id'); ?>" target='_blank' method='post'>
                                    <td  class="text-blue text-right"  style="text-align: center" >
                                    <input type='hidden' name='serial' id='serial' value='<?php echo $data->serialNo;?>'>
                                    <input type='hidden' name='type' id='type' value='<?php echo $data->Category;?>'>
                                    <button class=" btn fa fa-hand-o-up "></button></td>
                                    </form>
                                  </tr>
                                  <?php


                                }
                                $it_name=$itemname;
                              }
                              else
                              {
                                $itemname='';
                              }


                            }
                            $sitecount+=$onhand;
                            if($it_name !=''){
                              ?>
                              <tr>
                                <td>&nbsp;</td>
                                <td colspan="7"><b>Total&nbsp;<?php echo $it_name;?></b></td>
                                <td style='text-align: right;'><b><?php  echo $onhand;?><b></td>
                                </tr>
                                <tr>
                                  <td colspan="8">&nbsp;<td>
                                  </tr>
                                <?php }?>


                                <tr>
                                  <td colspan="8"><b>Total&nbsp;<?php echo $site->siteName;?></b></td>
                                  <td style='text-align: right;'><b><?php echo number_format($sitecount,'2','.',',');?><b></td>
                                  </tr>
                                  <tr>
                                    <td colspan="8">&nbsp;<td>
                                    </tr>
                                    <?php
                                    $total_hand+=$sitecount;
                                    $sitecount=0;

                                  }
                                  ?>
                                  <tr>
                                    <th >Total</th>
                                    <th colspan="7">&nbsp;</th>
                                    <th style="text-align: right;"><?php echo number_format($total_hand,'2','.',',');?></th>
                                  </tr>



              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div><!-- /.box -->
    <!-- /.box -->

              <!--*************************end of creating your amazing application!********************-->

    <div class="apnel-footer">
      <!--Footer-->
    </div><!-- /.box-footer-->

  </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
