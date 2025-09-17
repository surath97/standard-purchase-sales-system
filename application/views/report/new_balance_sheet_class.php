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
.report-header-2{
  background: #CCC;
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
        Balance Sheet By Class
      </h1>
    </div>
    <div class="col-md-6 pull-right no-padding" style="text-align: right">
      <label for="view_report"  style="border-radius: 4px;" class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" style="border-radius: 4px;" data-table-landspace="1" data-table="table_report" data-table-cols="9"
      data-table-export-name="Balance Sheet By Class As of <?php echo $date?>"
      data-table-export-heading="Balance Sheet By Class<br>As of <?php echo $date?> <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" style="border-radius: 4px;"  data-table="table_report" data-table-cols="9"
      data-table-export-name="Balance Sheet By Class As of <?php echo $date?>"
      data-table-export-heading="Balance Sheet By Class<br>As of <?php echo $date?>
      <?php echo (!empty($class) ? '(Class - '.$class: ''); echo (!empty($class)&&!empty($site_selected) ? ' | ': ''); echo (!empty($site_selected) ? 'Site - '.$site_selected.')': ''); ?>"
      value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" style="border-radius: 4px;" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
      <div class="">
        <div class="">
          <div class="">
            <div class="">
              <form class="form-horizontal" action="<?php echo base_url('New_reports_con/balanceSheet_class'); ?>" method="post">
                <div class="panel-body" style="padding:10px 15px 0 15px;">
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="from" class="col-sm-12"> Date </label>
                      <div class="col-sm-12">
                        <div class=" input-group">
                          <input type="text" class="form-control date-picker required" value="<?php echo $date; ?>"data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                          <!-- <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                          </div> -->
                        </div>
                        <?php echo form_error('date'); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="from" class="col-sm-12"> Class </label>
                      <div class="col-sm-12">
                        <select class="form-control" name="class" id="class">
                          <option value="">All</option>
                          <?php
                          $class_selected =   $this->input->post("class");
                          foreach($classListAll as $row){
                            ?>
                            <option value="<?php echo $row->className;?>" <?php if($class_selected==$row->className){echo 'selected';}?>><?php echo $row->className;?></option>
                          <?php } ?>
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
                    <button type="reset" id="reset_form"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                    <button type="button"  onclick="$('.dt-button.buttons-pdf.buttons-html5').trigger('click');"  value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                    <button type="button" onclick="$('#hiddenTable').html($('#reportTable').html());$('#hiddenTable .balancesheet tr td:last-child').remove();$('#hiddenTable .balancesheet tr th:last-child').remove();tableToExcel('balancesheet', 'balancesheet', 'Balance Sheet By Class.xls')" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                    <button type="button"  onclick="PrintReport();"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                    <button type="submit" value="view_report" id="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="panel panel-primary">
            <!-- <div class="panel-body well"> -->
              <div class="panel-body" id="div_pnl" style="width:100%;overflow:auto;background: #FFF; padding-top:0px;" id="print_view">
                <div id="reportTable">
                  <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                    <thead>
                      <tr>
                        <th style="text-align: center">Account</th>
                        <?php
                        foreach ($classList as $row){
                          echo "<th style='text-align: center'><b>".$row->className."</b></th>";
                        }
                        ?>
                        <th style="text-align: center">Total</th>
                        <th class="text-blue text-right remove" style="text-align: center;width:3%;"><i class="fa fa-hand-o-up "></i></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $space              =   "";
                      $sub_name           =   "";
                      $last_sub           =   "";
                      $last_group         =   "";
                      $last_group_am      =   0;
                      $last_group_am_cl   =   array();
                      $last_type          =   "";
                      $last_mtype         =   "";
                      $last_type_am       =   "";
                      $final_total        =   "";
                      $last_mtype_amount  =   0;
                      $last_atype_amount  =   0;
                      $last_mtype_amount_cl=   array();
                      $last_atype_amount_cl=   array();
                      $last_type_spaces   =   "";


                      foreach ($classList as $cl){
                        $last_atype_amount_cl[sha1($cl->className)] =  0;
                        $last_mtype_amount_cl[sha1($cl->className)] =  0;
                        $last_group_am_cl[sha1($cl->className)] =  0;
                      }

                      $empty_tr       =   "<tr><td></td><td></td>";

                      foreach ($classList as $row){
                        $empty_tr.= "<td></td>";
                      }

                      $empty_tr       .=  "<td></td></tr>";

                      $styles         =   array();
                      $styles_id      =   0;
                      $styles_list    =   "";

                      $showed_sub_id  =   0;
                      $showed_sub     =   array();
                      $sub_tot        =   array();
                      $type_tot       =   array();

                      foreach ($report_data as $t_data){

                        $sub_name   =   $t_data->subName2;

                        $sub_list   =   explode(":",$sub_name);
                        $accName    =   $sub_list[count($sub_list)-1];
                        $y          =   0;
                        $z          =   count($sub_list);

                        $spaces     =   "";

                        $balance    =   $t_data->total;
                        $type       =   $t_data->accounttype;

                        if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability" || $type == "Long Term Liability") {
                          $balance = $balance * -1;

                          foreach ($classList as $cl){
                            $t_data->{$cl->className} = ($t_data->{$cl->className})*-1;

                          }
                        }

                        if(!empty($last_sub)){

                          for($n=(count($last_sub)-2);$n>=0;$n--){
                            $tot_show   =   true;
                            $ll         =   0;

                            foreach ($sub_list as $sl){
                              if($sl==$last_sub[$n]){
                                $tot_show   =   false;
                              }
                              $ll++;
                            }

                            if($tot_show==true){
                              $acc    =   $showed_sub[sha1($last_sub[$n])];
                              $tot    =   $showed_sub[sha1($last_sub[$n]."#Total")];
                              $spc    =   $showed_sub[sha1($last_sub[$n]."#Space")];
                              ?>
                              <tr>
                                <td><b><?php echo $spc;?>Total <?php echo  $acc; ?></b></td>

                                <?php
                                foreach ($classList as $cl){
                                  $cl_val     =   $showed_sub[sha1($last_sub[$n]."#".$cl->className."#Total")];
                                  ?>
                                  <td><b><?php echo number_format($cl_val,2);?></b></td>

                                  <?php
                                }
                                ?>

                                <td><b><?php echo number_format($tot,2);?></b></td>
                                <td></td>
                              </tr>

                              <?php
                            }
                          }
                        }

                        if($last_type!=$type){ // If new type then print the name

                          if(!empty($last_type)){
                            ?>
                            <tr>
                              <td><b><?php echo $last_type_spaces."Total ".$last_type;?></b></td>

                              <?php
                              foreach ($classList as $cl){
                                $cl_val     =   $last_atype_amount_cl[sha1($cl->className)];
                                $last_atype_amount_cl[sha1($cl->className)] =   0;
                                ?>
                                <td><b><?php echo number_format($cl_val,2);?></b></td>

                                <?php
                              }
                              ?>
                              <td><b><?php echo number_format($last_atype_amount,2);?></b></td>
                              <td></td>
                            </tr>
                          <?php }
                          $last_atype_amount  =   0;

                          foreach ($classList as $cl){
                            $last_atype_amount_cl[sha1($cl->className)] =  0;
                          }
                        }

                        if($last_mtype!=$t_data->mainType) {
                          if (!empty($last_mtype)) {
                            ?>
                            <tr>
                              <td><b>Total <?php echo $last_mtype; ?></b></td>

                              <?php
                              foreach ($classList as $cl){
                                $cl_val     =   $last_mtype_amount_cl[sha1($cl->className)];
                                $last_mtype_amount_cl[sha1($cl->className)] =   0;
                                ?>
                                <td><b><?php echo number_format($cl_val,2);?></b></td>

                                <?php
                              }
                              ?>
                              <td><b><?php echo number_format($last_mtype_amount, 2); ?></b>
                              </td>
                              <td></td>
                            </tr>
                            <?php
                            $last_mtype_amount = 0; //Reset the Amount to 0

                            foreach ($classList as $cl){
                              $last_mtype_amount_cl[sha1($cl->className)] =  0;
                            }
                            echo $empty_tr;
                          }
                        }

                        if(!empty($last_group)){

                          if($last_group!=$t_data->typ_group){?>


                            <tr class="pdf-header-2 report-header-2">
                              <td><b>Total <?php echo $last_group; ?></b></td>

                              <?php
                              foreach ($classList as $cl){
                                $cl_val     =   $last_group_am_cl[sha1($cl->className)];
                                $last_group_am_cl[sha1($cl->className)] =   0;
                                ?>
                                <td><b><u><?php echo number_format($cl_val,2);?></u></b></td>

                                <?php
                              }
                              ?>
                              <td><b><u><?php echo number_format($last_group_am, 2); ?></u></b>
                              </td>
                              <td></td>
                            </tr>

                            <?php
                            $last_group_am =   0;

                            foreach ($classList as $cl){
                              $last_group_am_cl[sha1($cl->className)] =  0;
                            }
                            echo $empty_tr;
                          }

                        }

                        $last_group_am +=  $balance;
                        $last_group     =  $t_data->typ_group;

                        $spaces.=   $space;
                        if($last_mtype!=$t_data->mainType){
                          if(!empty($t_data->mainType)){ //If new Main Type


                            ?>
                            <tr>
                              <td><b><?php echo $t_data->mainType;?></b></td>
                              <td></td>
                              <td></td>

                              <?php
                              foreach ($classList as $row){
                                echo "<td></td>";
                              }
                              ?>
                            </tr>

                            <?php
                            $last_mtype_amount  =   0; //Reset the Amount to 0

                            foreach ($classList as $cl){
                              $last_mtype_amount_cl[sha1($cl->className)] =  0;
                            }
                          }
                        }

                        if($last_type!=$type){ // If new type then print the name
                          ?>
                          <tr>
                            <td><b><?php echo $spaces.$type;?></b></td>
                            <td></td>
                            <td></td>

                            <?php
                            foreach ($classList as $row){
                              echo "<td></td>";
                            }
                            ?>
                          </tr>
                          <?php
                          $last_type_spaces   =   $spaces;
                          $last_atype_amount  =   0;

                          foreach ($classList as $cl){
                            $last_atype_amount_cl[sha1($cl->className)] =  0;
                          }
                        }

                        $last_type          =   $type;
                        $last_mtype         =   $t_data->mainType; // Set last Main Type as current Main Type

                        $last_mtype_amount  +=  $balance; // Add to total Last Type Amount

                        $last_atype_amount  +=  $balance; // Add to total Last Acc Type Amount


                        foreach ($classList as $cl){
                          $last_atype_amount_cl[sha1($cl->className)] +=  ($t_data->{$cl->className});
                          $last_mtype_amount_cl[sha1($cl->className)] +=  ($t_data->{$cl->className});
                          $last_group_am_cl[sha1($cl->className)] +=  ($t_data->{$cl->className});
                        }



                        $last_sub   =   "";

                        foreach ($sub_list as $subs) {
                          $spaces .= $space;
                          if ($y != ($z - 1)) {
                            if (isset($showed_sub[sha1($subs)])) {
                              // Ad to the last sub
                              $showed_sub[sha1($subs."#Total")] += $balance;

                              foreach ($classList as $cl){
                                $showed_sub[sha1($subs."#".$cl->className."#Total")] +=   ($t_data->{$cl->className});
                              }
                            }
                            if (!isset($showed_sub[sha1($subs)])) { // If the account not printed before
                              ?>
                              <tr>
                                <td><b><?php echo $spaces . $subs; ?></b></td>
                                <td></td>
                                <td></td>

                                <?php
                                foreach ($classList as $row){
                                  echo "<td></td>";
                                }
                                ?>
                              </tr>
                              <?php
                              $showed_sub[sha1($subs)]                = ($subs);
                              $showed_sub[sha1($subs."#Total")]   = $balance;

                              foreach ($classList as $cl){
                                $showed_sub[sha1($subs."#".$cl->className."#Total")] =   ($t_data->{$cl->className});
                              }

                              $showed_sub[sha1($subs."#Space")]   = $spaces;
                              //$showed_sub_id++;
                            } else if (!in_array(sha1($subs), $styles)) {
                              $styles_list .= ".a" . sha1($subs) . "{font-weight:700;}"; //If sub account is then make bold

                              $styles[$styles_id] = sha1($subs); //Maintaining styles array to not duplicate
                              $styles_id++;
                            }


                            $y++;

                          }
                        }

                        $last_sub   =   $sub_list; // Keeping last sub list to check whether its available on next time
                        //Print each rows with spaces
                        ?>

                        <tr class="a<?php echo sha1($accName);?>">
                          <td><?php echo $spaces.$accName;?></td>

                          <?php
                          foreach ($classList as $cl){
                            echo "<td>".number_format($t_data->{$cl->className},2)."</td>";
                          }
                          ?>
                          <td><?php echo number_format($balance,2);?></td>
                          <td class="text-blue text-center">
                            <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                              <input type="hidden" name="view_report" value="view_report" >
                              <input type="hidden" name="dates" value="All" >
                              <input type="hidden" name="from" value="1900-01-01" >
                              <input type="hidden" name="to" value="<?php echo $date; ?>" >
                              <input type="hidden" name="filter" value="<?php echo $sub_name; ?>" >
                              <input type="hidden" name="class_selected" value="<?php echo $class_selected; ?>" >
                              <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                            </form>
                          </td>
                        </tr>

                        <?php
                        // Add account to showed to not duplicate
                        $showed_sub[sha1($accName)] =   ($accName);
                        if(!isset($showed_sub[sha1($accName."#Total")])){
                          $showed_sub[sha1($accName."#Total")] =   ($balance);

                          foreach ($classList as $cl){
                            $showed_sub[sha1($accName."#".$cl->className."#Total")] =   ($t_data->{$cl->className});
                          }

                          $showed_sub[sha1($accName."#Space")] =   $spaces;
                        }

                        // $showed_sub_id++;

                      }

                      if(!empty($last_type)){
                        ?>
                        <tr>
                          <td><b><?php echo $last_type_spaces."Total ".$last_type;?></b></td>

                          <?php
                          foreach ($classList as $cl){
                            $cl_val     =   $last_atype_amount_cl[sha1($cl->className)];
                            $last_atype_amount_cl[sha1($cl->className)] =   0;
                            ?>
                            <td><b><?php echo number_format($cl_val,2);?></b></td>

                            <?php
                          }
                          ?>
                          <td><b><?php echo number_format($last_atype_amount,2);?></b></td>
                          <td></td>
                        </tr>
                      <?php }

                      if (!empty($last_mtype)) {
                        ?>
                        <tr class="">
                          <td><b>Total <?php echo $last_mtype; ?></b></td>

                          <?php
                          foreach ($classList as $cl){
                            $cl_val     =   $last_mtype_amount_cl[sha1($cl->className)];
                            $last_mtype_amount_cl[sha1($cl->className)] =   0;
                            ?>
                            <td><b><?php echo number_format($cl_val,2);?></b></td>

                            <?php
                          }
                          ?>
                          <td><b><?php echo number_format($last_mtype_amount, 2); ?></b>
                          </td>
                          <td></td>
                        </tr>
                        <?php
                        $last_mtype_amount = 0; //Reset the Amount to 0
                        echo $empty_tr;
                      }

                      if(!empty($last_group)){

                        if($last_group_am<>0){?>


                          <tr class="pdf-header-2 report-header-2">
                            <td><b>Total <?php echo $last_group; ?></b></td>

                            <?php
                            foreach ($classList as $cl){
                              $cl_val     =   $last_group_am_cl[sha1($cl->className)];
                              $last_group_am_cl[sha1($cl->className)] =   0;
                              ?>
                              <td><b><u><?php echo number_format($cl_val,2);?></u></b></td>

                              <?php
                            }
                            ?>
                            <td><b><u><?php echo number_format($last_group_am, 2); ?></u></b>
                            </td>
                            <td></td>
                          </tr>

                          <?php
                          $last_group =   0;
                          echo $empty_tr;
                        }

                      }
                      ?>
                    </tbody>
                  </table>
                </div>
                <?php echo "<style>".$styles_list."</style>";?>
              </div>
            </div>
          </div>
      </div>
      <div class="apnel-footer">
      </div>
  </section>
</div>

<div id="print_header" hidden>
  <center><h3>Balance Sheet By Site For <?php echo $date;?></h3></center>
</div>
<script>
function PrintReport()
{
  var mywindow = window.open('', 'PRINT', 'height=400,width=600');

  mywindow.document.write('<html><head><title>' + document.title  + '</title>');
  mywindow.document.write('<link href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css');?>" rel="stylesheet" type="text/css" />');
  mywindow.document.write('<style>.balancesheet td{text-align: right;}.balancesheet td:first-child{text-align: left;}tr th:last-child{display:none;}.dt-button{display:none !important;}.balancesheet td:nth-child(2){text-align: right;}</style>');
  mywindow.document.write('</head><body >');
  mywindow.document.write(document.getElementById("print_header").innerHTML);
  mywindow.document.write(document.getElementById("print_view").innerHTML);
  mywindow.document.write("<script>window.onload=function(){window.print();}<\/script><\/body><\/html>");

  mywindow.document.close(); // necessary for IE >= 10
  mywindow.focus(); // necessary for IE >= 10*/





  return true;
}
</script>
<script>

window.onload=function () {

  /*  $(".pnltable tbody").css('height',($(window).height()-100)+"px");*/
}

var leftOffset = parseInt($(".balancesheet tbody tr td:first-child").css('left'))-10;
/*    var topOffset = parseInt($(".pnltable headerTop").css('top'))-10;*/
$('#div_pnl').scroll(function(){

  var ll = $(this).scrollLeft() + leftOffset;

  $('tr td:first-child').attr("style","left : "+ll+ "px !important");

});



</script>
<script>
$(document).ready(function(){
  $('#table_report tbody tr td:last-child').addClass('remove');
});
</script>
