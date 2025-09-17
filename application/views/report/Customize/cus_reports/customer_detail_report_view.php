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
    <div class="col-sm-4">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Customer Detail Report
      </h1>
    </div>
    <div class="col-sm-6 pull-right" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="9" data-table-export-name="Customer Detail As Of <?php echo $to;?>" data-table-export-heading="Customer Detail As Of - <?php echo $to; ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="9" data-table-export-name="Customer Detail As Of <?php echo $to ?>" data-table-export-heading="Customer Detail As Of - <?php echo $to; ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
          <div class="">
            <div class="">
              <form class="form-horizontal" action="<?php echo base_url('Customer_reports_con/submitReport'); ?>" method="post">
                <div class="panel-body">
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

                  <div class="col-sm-3">
                    <div class="">
                      <label for="to" class="col-sm-4 control-label"> To:</label>
                      <div class="col-sm-8 no-padding">
                        <div class=" input-group">
                          <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                          <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div>
                        </div>
                        <?php echo form_error('to'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-3">
                    <div class="">
                      <label for="selCustomer" class="col-sm-4 control-label ">Customer: </label>
                      <div class="col-sm-8">
                        <select name="selCustomer"  id="selCustomer" class="form-control required selectize"  >
                          <!-- <option value="All">All</option> -->
                          <option value=""></option>
                          <?php if(!empty($customerList)){
                            foreach($customerList as $cus){ ?>
                              <option value="<?php  echo $cus->customer; ?>" data-cat="<?php  echo $cus->customer; ?>"  <?php if($cus->customer == $customers ) {echo 'selected'; }?>  > <?php  echo $cus->customer; ?></option>
                            <?php } } ?>
                          </select>
                          <?php echo form_error('selCustomer'); ?>
                        </div>
                      </div>
                    </div>

                    <div class="col-sm-3 ">
                      <div class="form-group">
                        <label for="selbuyer" class="col-sm-3 control-label ">Rep:</label>
                        <div class="col-sm-9">
                          <select name="selbuyer"  id="selbuyer" class="form-control selectize" >
                            <!-- <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option> -->
                            <option value=""></option>
                            <?php if(!empty($byer)){
                              foreach($byer as $row){ ?>
                                <option value="<?php  echo $row->cusInitial; ?>"  <?php if($row->cusInitial == $buyers ) {echo 'selected'; }?>  > <?php  echo $row->cusName; ?></option>
                              <?php } } ?>
                            </select>
                            <?php echo form_error('selbuyer'); ?>
                          </div>
                        </div>
                      </div>

                      <div class="col-sm-3 hide">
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
                    </div>

                    <script>
                    function setItems(val) {
                      if(val!="All"){
                        $("#item option ").prop("disabled",true);
                        $("#item option[data-cat='"+val+"']").prop("disabled",false);
                      }else{
                        $("#item option").prop("disabled",false);
                      }
                      $(".selectize").select2();
                    }
                    </script>

                    <div class="box-footer hide">
                      <div class="col-sm-4 btn-toolbar"></div>
                      <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                        <button type="reset" id="reset_form" class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                        <button type="submit" value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                        <button type="button" onclick="tableToExcel('stockreport', 'stockreport', 'Customer Detail.xls');" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                        <button type="button" onclick="PrintReport();"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                        <button type="submit" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                      </div>
                    </div><!-- /.box-footer -->
                  </form>
                  <!--<hr>-->
                </div>
              </div>
              <div class="clearfix"></div>
              <div class="panel-body well">
                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;">
                  <div class="">
                    <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                          <thead>
                            <th style="text-align: center;" >Type</th>
                            <th style="width:100px;text-align: center;" >Date</th>
                            <th style="text-align: center;" >Item Name</th>
                            <th style="text-align: center;" >Description</th>
                            <th style="text-align: center;" >Rep</th>
                            <th style="text-align: center;" >QTY</th>
                            <th style="text-align: center;" >Rate</th>
                            <th style="text-align: center;" >Amount</th>
                            <th style="text-align: center;" >Value</th>
                            
                            <th style="text-align: center;" class="remove" >Action</th>
                          </thead>
                          <tbody>
                            <?php

                            if(count($table_data)==0){
                              //echo "<h4 style='color:red;'>No Details Found!</h4>";
                            }
                            else
                            {
                                $i=0;
                              $t_hand=0;
                              $t_tot=0;
                                $prevItem = "";
                                $date=0;
                                $no=0;
                                $i_name='';
                                $desc = '';
                                $rep ='';
                                $rate=0;
                                $type='';
                                $qty=0;
                                $amount=0;
                                $onhand=0;
                                $asset=0;
                                $avg=0;
                                $filled = 0;
                                $available=0;
                                $av_total = 0;
                                $totalValue = 0;
                                $t_netValue=0;
                                $netValue = 0;
                                $prevVal = 0;
                                $srQty=0;
                                $totalQty=0;
                                $first_row=true;

                                
                                ?>
                                
                                    <?php
                                    foreach($table_data as $data)
                                    {
                                        $i++;
                                      if($prevItem != $data->ItemName)
                                      {

                                        if(!$first_row){

                                    
                                              
                                    ?>
                                      <tr>
                                        <td><?php echo "<b>Total<b>";?></td>
                                        <td colspan="4"><?php echo "<b>".$prevItem."<b>";?></td>
                                        <td><?php echo "<b>".$totalQty."<b>";?></td>
                                        <td colspan="3" class="text-right"><?php echo "<b>".number_format($netValue,'2','.',',')."<b>";?></td>
                                         <td></td>
                                       <!-- <td class="text-right"><?php echo "<b>".number_format($asset,'2','.',',')."<b>";?></td>
                                        <td></td> -->
                                      </tr>
                                      <tr>
                                        <td colspan="9">&nbsp;</td>
                                      </tr>
                                    <?php
                                    
                                        $t_hand+=$onhand;
                                        $t_tot +=$asset;
                                        $t_netValue+=$netValue;
                                        $asset  = 0;
                                        $rate=0;
                                        $type='';
                                        $qty=0;
                                        $srQty=0;
                                        $amount=0;
                                        $onhand=0;
                                        $asset=0;
                                        $avg=0;
                                        $totalValue = 0;
                                        $prevVal = 0;
                                        $netValue=0;
                                        $totalQty=0;
                                        }

                                        ?>

                                          <tr>
                                            <td colspan="8"><?php echo "<b>".$data->ItemName."<b>";?></td>
                                            <td class="text-right"><?php echo "<b>".number_format($netValue,'2','.',',')."<b>";?></td>
                                             <td></td>
                                           <!-- <td></td>
                                            <td></td> -->
                                          </tr>

                                        <?php

                                      }

                                        //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                                        if($data->Type == 'GRN' OR $data->Type == 'WRITECHECK' OR $data->Type == 'Stock Adjustment')
                                        {
                                          $i_name=$data->ItemName;
                                          $date=$data->date;
                                          $type= $data->Type;
                                          $rate = $data->rate;
                                          $qty  = $data->qty;
                                          $amount= $data->amount;
                                          $totalValue = $data->totalVal;
                                          $desc = $data->descrip;
                                          $rep = $data->rep;
                                        //   if($data->Type == 'Stock Adjustment'){
                                        //     $amount= $rate;
                                        //   }else{
                                        //     $amount= $rate * $qty;
                                        //   }
                                          $onhand+=$qty;
                                          $asset += $amount;
                                          $avg = $asset / $onhand;

                                          $available += $qty;
                                          //echo "GRN____   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                        }
                                        elseif($data->Type == 'ISSURT')
                                        {
                                          $i_name=$data->ItemName;
                                          $no=$data->Number;
                                          $date=$data->date;
                                          $type= $data->Type;
                                          $rate = $data->rate;
                                          $qty  = $data->qty;
                                          $amount= $data->amount;
                                          $totalValue = $data->totalVal;
                                          $desc = $data->descrip;
                                          $rep = $data->rep;

                                          $onhand+=$qty;
                                          $asset += $amount;

                                          $available = $qty-$filled;
                                          //$avg = $asset / $onhand;
                                          //echo "ISSURT_   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";

                                        }
                                        else//($data->Type == 'INVOICE')
                                        {
                                          $id = $data->id;
                                          $serialNo = $data->serialNo;
                                          $i_name=$data->ItemName;
                                          $no=$data->Number;
                                          $date=$data->date;
                                          $type= $data->Type;
                                          $rate = $data->rate;
                                          
                                          $amount= $data->amount;
                                          
                                          $desc = $data->descrip;
                                          $rep = $data->rep;

                                          if ($data->Type == 'SR') {
                                            $qty  = $data->qty*(-1);
                                            $prevVal = $table_data[($i - 2)]->totalVal;
                                            $prevVal = $totalValue;
                                            $totalValue = $prevVal - $amount;
                                            $netValue = $totalValue;
                                          } else {
                                            $qty  = $data->qty;
                                            $prevVal = $totalValue;
                                            $totalValue += $amount;
                                            $netValue = $totalValue;
                                          }
                                          
                                          $totalQty +=$qty;

                                          $onhand-=$qty;
                                          $asset -= $amount;

                                          $available -= $qty;
                                          //$avg = $asset / $onhand;
                                          //echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                        }
                                     
                                        ?>
                                        <tr>
                                          <td><?php echo $type;?></td>
                                          <td><?php echo date('Y-m-d', strtotime($date));?></td>
                                          <td><?php echo $i_name;?></td>
                                          <td><?php echo $desc;?></td>
                                          <td><?php echo $rep;?></td>
                                          <td><?php echo $qty;  //if ($data->Type == 'SR') {echo $srQty;}else{echo $qty;} ?></td>
                                          <td class="text-right"><?php echo number_format($rate,'2','.',',');?></td>
                                          <td class="text-right"><?php echo number_format($amount,'2','.',',');?></td>
                                        <td class="text-right"><?php echo number_format($totalValue,'2','.',',');?></td>
                                         
                                          <td class="text-blue text-right">
                                            <form action="<?php echo base_url('Transactionbyacc/selectview'); ?>" method="post" target="_blank">
                                              <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                              <input type="hidden" name="id" value="<?php echo $id; ?>" >
                                              <input type="hidden" name="serialNo" value="<?php echo $serialNo; ?>" >
                                              <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                            </form>
                                          </td>

                                        </tr>

                                        <?php
                                        $prevItem = $data->ItemName;
                                        $first_row  = false;
                                      }
                                      if($prevItem!=''){
                                    ?>

                                          <tr >
                                            <td><?php echo "<b>Total<b>";?></td>
                                            <td colspan="4"><?php echo "<b>".$prevItem."<b>";?></td>
                                            <td><?php echo "<b>".$totalQty."<b>";?></td>
                                            <td colspan="3" class="text-right"><?php echo "<b>".number_format($netValue,'2','.',',')."<b>";?></td>
                                             <td></td>
                                          <!--  <td class="text-right"><?php echo "<b>".number_format($asset,'2','.',',')."<b>";?></td>
                                            <td></td> -->
                                            </tr>
                                            <tr>
                                            <td colspan="9">&nbsp;</td>
                                          </tr>


                                            <?php
                                              $t_hand+=$onhand;
                                              $t_tot +=$asset;
                                              $t_netValue+=$netValue;
                                            }
                                           ?>
                                          <tr >
                                            <th colspan="7">&nbsp;</th>
                                            <th >Total</th>
                                            <th style="text-align: right;"><?php echo number_format($t_netValue,'2','.',',');?></th>
                                            <!--<th style="text-align: right;"><?php // echo $t_hand;?></th>-->
                                            <!-- <th style="text-align: right;"> </th>
                                            <th style="text-align: right;"><?php echo number_format($t_tot   ,'2','.',',');?></th> -->
                                            <td></td> 
                                          </tr>

                                          <?php
                                        }?>

                                      </tbody>
                                    </table>
                                  </div>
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
                  function PrintReport()
                  {
                    var mywindow = window.open('', 'PRINT', 'height=400,width=600');

                    mywindow.document.write('<html><head><title>' + document.title  + '</title>');
                    mywindow.document.write('<link href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css');?>" rel="stylesheet" type="text/css" />');
                    mywindow.document.write('<style>tr td:last-child{display:none;}tr th:last-child{display:none;}</style>');
                    mywindow.document.write('</head><body >');
                    mywindow.document.write(document.getElementById("print_header").innerHTML);
                    mywindow.document.write(document.getElementById("print_view").innerHTML);
                    mywindow.document.write("<script>window.print();<\/script><\/body><\/html>");

                    mywindow.document.close(); // necessary for IE >= 10
                    mywindow.focus(); // necessary for IE >= 10*/



                    return true;
                  }

                  window.onload=function () {
                    $(".selectize").select2();

                    
                  }

                  var tableToExcel = (function () {
                    var uri = 'data:application/vnd.ms-excel;base64,'
                    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
                    , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
                    , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
                    return function (table, name, filename) {
                      if (!table.nodeType) table = document.getElementById(table)
                      var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }

                      document.getElementById("dlink").href = uri + base64(format(template, ctx));
                      document.getElementById("dlink").download = filename;
                      document.getElementById("dlink").click();

                    }
                  })();
                  $(document).ready(function () {
                    $('#table_report tbody tr td:last-child').addClass('remove');
                  });
                </script>
