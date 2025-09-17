<style>
  .select2-container--default .select2-selection--single .select2-selection__arrow b{
    margin-top: 4px;
  }
  .select2-container--default .select2-selection--single
  {
    border: 1px solid rgba(0,0,0,0.2);
    border-radius:4px;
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
        Stock by Site Summary
      </h1>
    </div>
    <div class="col-sm-6 pull-right no-padding" style="text-align: right">
      <label for="view_report" style="border-radius: 4px;"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="3" data-table-export-name="Stock by Site Summary As Of <?php echo $to; echo (!empty($site_selected)? ' ('.$site_selected.')': '');?>" data-table-export-heading="Stock by Site Summary As Of - <?php echo $to; echo (!empty($site_selected)? ' ('.$site_selected.')': '');?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;" data-table-landspace="0" data-table="table_report" data-table-cols="3" data-table-export-name="Stock by Site Summary As Of <?php echo $to; echo (!empty($site_selected)? ' ('.$site_selected.')': '');?>" data-table-export-heading="Stock by Site Summary As Of - <?php echo $to; echo (!empty($site_selected)? ' ('.$site_selected.')': '');?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
            <div class="">
              <form class="form-horizontal" id="myform" name="myform" action="<?php echo base_url('Reports_con_10/submitReport'); ?>" method="post">
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="dates" class="col-sm-12 ">Dates</label>
                      <div class="col-sm-12">
                        <select name="dates"  id="erp_date_range_category_select" class="form-control required" onchange="//change_datePickers();">
                          <?php foreach ($this->date_range_types as $value): ?>
                            <option value="<?php echo $value ?>" <?php echo ($dates == $value ? 'selected': '') ?>><?php echo $value ?></option>
                          <?php endforeach; ?>
                        </select>
                        <?php echo form_error('dates'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2 hide">
                    <div class="form-group">
                      <label for="from" class="col-sm-12"> From</label>
                      <div class="col-sm-8 ">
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

                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="site" class="col-sm-12"> Site </label>
                      <div class="col-sm-12 ">
                        <select name="site"  id="site" class="form-control required" onchange="">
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

                    <!-- <div class="col-sm-2">
                      <div class="form-group">
                        <div class="col-sm-2">
                          <div class=" input-group">
                            <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                            <div class="input-group-addon">
                              <i class="fa fa-search"></i>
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

                    <div class="col-sm-2">
                      <div class="">
                        <label for="nozero" class="col-sm-6"> No Zero </label>
                        <div class="col-sm-6 ">
                          <input type="checkbox" id="nozero" name="nozero" value="1" <?php if($this->input->post("nozero")=="1"){echo "checked";}?>/>
                          <?php echo form_error('nozero'); ?>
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
                      <button type="submit" id="view_report" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                    </div>
                  </div><!-- /.box-footer -->
                </form>
                <!--<hr>-->
              </div>
            </div>
            <div class="clearfix"></div>
            <!-- <div class="panel-body well"> -->
            <div class="panel-body" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;">
              <div class="">
                <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                  <thead>
                    <tr>
                      <th style="text-align: center;" >Item</th>
                      <?php
                        foreach($names as $row){?>
                        <th style="text-align: center;" ><?php echo $row->siteName; ?></th>
                      <?php } ?>
                      <th style="text-align: center;" >Total Qty</th>
                      <!-- <th style="text-align: center;" >Amount</th>-->
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $last_item="";
                    $i=0;
                    $z=0;
                    $siteQty	=	0;
                    $amount	=	0;
                    $t_tot=0;
                    $nozr   =   $this->input->post("nozero");
                    
                    foreach($itemList as $roww){

                      if($item_selected==$roww->subName2 || $item_selected=='All'){
                      
                        if($nozr==1){
                          $no_zero    =   false;
                        }else{
                          $no_zero    =   true;
                        }
                        $siteQty	=	0;
                        $amount	=	0;
                        echo '<tr  class="'.sha1($roww->subName2).'_item" style="">
                        <td><b>'.$roww->subName2.'</b></td>';
                        foreach($names as $sites){


                          foreach($table_data as $row){
                            $newItem	=	"";
                            $qty		=	0;
                            $site		=	"";
                            if($row->site==$sites->siteName AND $row->Item==$roww->subName2){
                              $newItem	=	$row->Item;
                              $qty		=	$row->Qty;
                              $site		=	$row->site;
                              $amount		=	$row->Cost;
                              break;
                            }
                          }
                          if($qty<>0){
                            $no_zero    =   true;
                          }
                          $siteQty+=$qty;
                          ?>
                          <?php ?>
                          <td style="text-align: right;" ><?php echo $qty; ?></td>
                        <?php }
                        $t_tot += $siteQty;
                        ?>

                        <td style="text-align: right;" ><?php echo $siteQty; ?></td>
                        <!-- <td style="text-align: center;" ><?php echo $amount; ?></td>-->
                        <?php echo "</tr>";
                        if($no_zero==false){
                          //echo "<style>.".sha1($roww->subName2)."_item{display:none;}</style>";
                          echo "<script>$('.".sha1($roww->subName2)."_item').hide();</script>";

                            }
                          }
                        }  ?>

                    <!-- </tr> -->

                    <tr style="">
                      <th colspan="<?php echo count($names)+2;?>"></th>
                    </tr>

                    <tr style="">          
                      <th >Total</th>
                      <th <?php if(count($names)==1){echo 'style="display:none;"';}?>colspan="<?php echo count($names);?>"></th>
                      <th style="text-align: right;"><?php echo number_format($t_tot   ,'2','.',',');?></th>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
            </div>

          </div><!-- /.box -->
          <!-- /.box -->

          <!--*************************end of creating your amazing application!********************-->
        </div>
        <!-- /.box-body -->

        <div class="apnel-footer">
          <!--Footer-->
        </div><!-- /.box-footer-->
      </div><!-- /.box -->

    </section><!-- /.content -->
  </div> <!-- /.content-wrapper -->
