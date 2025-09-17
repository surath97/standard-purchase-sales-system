<!-- Content Wrapper. Contains page content -->
<style>
    .box.box-primary {
        border-top-color: #3c8dbc00;
    }
    .text-right {
        text-align: right;
    }
    .control-label {
        font-size: 14px !important;
    }
    .form-control{
        border-radius:4px!important;
        padding-left: 8px!important;
        height:28px!important;
    }
    .select2-selection{
        padding-left: 1px!important; 
    }
    .select2-selection__rendered{
        padding-left: 8px!important;
        margin-top: -6px!important;
    }
    .select2-container--default{
        width:100%!important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-briefcase"></i>
            Payment to Deposit
        </h1>
        <a href="#" class="pull-right hide" style="margin-top: -12px;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>

    </section>


    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <!--<div class="box">-->
        <?php
        $success_msg = $this->session->flashdata('success_msg');
        $error_msg = $this->session->flashdata('error_msg');
        if (empty($success_msg) && empty($error_msg) && false) {
            ?>
            <?php
                $success_msg = $this->session->flashdata('success_msg');
                if (!empty($success_msg)) {
                    ?>
                    <h5 class=" box-title col-sm-11">
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                    </h5>
                    <?php
                    $this->session->set_flashdata("success_msg", "");
                }
                ?>
                <?php
                $error_msg = $this->session->flashdata('error_msg');
                if (!empty($error_msg)) {
                    ?>
                    <h5 class=" box-title col-sm-11">
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    </h5>
                    <?php
                    $this->session->set_flashdata("error_msg", "");
                }
                ?>
            <?php
        }
        ?>
        <div class="">
            <?PHP
            if($this->dateControlForm[20]->form == 'Payment To Deposits'){

                $backDate = $this->dateControlForm[20]->backDate;
                $forwardDate = $this->dateControlForm[20]->forwardDate;
                $isCheckckb = $this->dateControlForm[20]->isCheckckb;
            }else{

                $backDate =0;
                $forwardDate =0;
                $isCheckckb =0;
            }
            ?>
            <!--***********************Start creating your amazing application!**********************-->
            <form class="form-horizontal " action="<?php echo base_url('Payment_to_deposit_controler/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
                
                <div class="">
                    <!-- form start -->  
                    <div class="col-sm-12" style="margin-top:4px;">
                        <div class="col-sm-3" style="padding-left: 0px;">
                            <div class="form-group-sm">
                                <label for="depositTo" class=" control-label">View Payment Method Type&nbsp;  </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="payMethordType"  id="payMethordType" class="form-control " onchange="loadPaymentToDeposit_data()" >
                                    <option value=""></option>    
                                    <!--<option value="all">All</option>-->    
                                    <option  value="ChequesinHand">Cheques in Hand</option>    
                                    <option value="CashinHand">Cash in Hand</option>    

                                </select>
                                <?php echo form_error('payMethordType'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                
                            </div>
                        </div>
                        <div class="col-sm-3">
                            
                        </div>
                        
                        <div class="col-sm-3">
                            
                        </div>
                    </div>
                    <div class="col-sm-12">
                        
                        <!--==================================================================================Table====================================-->

                    </div>
                    <!--==================================================================================Table====================================-->
                    <div class="col-sm-12" style="margin-top:15px;">
                        <div class=" panel panel-body well" style="padding-top: 15px;padding-left: 15px;padding-bottom: 15px;padding-right: 15px;">                                            
                            <div class="col-sm-12" style="max-width: 450; overflow-x: scroll;padding-left: 0px;padding-right: 0px;">    <!--max-height: 300px; overflow-y: scroll;-->      
                                <div id="mydatatable">
                                
                                </div>
                            </div>
                            <br><br>  <br><br>
                            <div >

                            </div>
                            <div class="col-sm-12" style="padding-left: 0px;padding-right: 0px;">
                                <div class="col-sm-2" style="padding-left: 0px;">
                                    <div class="form-group-sm">
                                        <label for="deposit_total" class=" control-label">Payment Selected &nbsp;</label>
                                        <input type="text" class="form-control" readonly="" name="deposit_total" id="deposit_total" style="text-align: right" >
                                        <?php echo form_error('deposit_total'); ?>
                                        <!--</div>-->
                                    </div>                                   
                                </div>

                                <div class="col-sm-4">
                                </div>

                                <div class="col-sm-4">
                                </div>

                                <div class="col-sm-2" style="padding-right: 0px;">
                                    <div class="form-group-sm">
                                        <label for="paymentTotal" class=" control-label">Payment Total&nbsp;</label>
                                        <input type="text" class="form-control" readonly="" name="paymentTotal" id="paymentTotal" style="text-align: right" >
                                        <?php echo form_error('paymentTotal'); ?>
                                        <!--</div>-->
                                    </div>                                    
                                </div>

                            </div>

                        </div>
                        <!--=========Table footer============-->
                    </div>
                    <div class="box-footer" >

                        <div class="col-sm-6 btn-toolbar" ></div>
                        <div class="col-sm-6 btn-toolbar" style="padding-right: 10px;">
                            <!--<div class="col-sm-6 btn-toolbar"></div>-->                      
                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                            <?php // if ($savePremision) { ?>
                            <!-- <button type="submit" value="save_print" id="save_print" name="save_print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i> Print</button> -->
                            <button type="button" data-table="my_data_table33" data-table-cols="11" data-table-export-name="Payment to Deposit" style="border-radius: 4px;" data-table-export-heading="Payment to Deposit" onclick="destroyTable();"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat pull-right">Create Excel</button>
                            <button type="button" data-table="my_data_table33" data-table-cols="8" data-table-export-name="Payment to Deposit" style="border-radius: 4px;" data-table-export-heading="Payment to Deposit" onclick="destroyTable();"  value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat pull-right">Create PDF</button>
                            <button type="submit" value="sv_c" name="save_close" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i> Proceed</button>
<!--                            <button type="submit"  value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Proceed</button>-->
                            <?php // } else {
                            ?>
                        </div>
                    </div>
                </div>

                <!--==================================================================================Models====================================-->
                <input type="hidden"    class="form-control"  name="rowCount" id="rowCount" >   
                <input type="hidden"   style="text-align: left"  class="form-control"  name="tblRWcount" id="tblRWcount" >   
                <!--</div>-->
            </form>  
            <!--</div>loadPaymentToDeposit_data()-->


            <script>
              $( document ).ready(function() {
//    console.log( "ready!" );
loadPaymentToDeposit_data();
});
                function loadPaymentToDeposit_data() {
                    document.getElementById("mydatatable").innerHTML='<table id="my_data_table33" name="my_data_table33" class="my_data_table33 table table-bordered table-striped table-hover table-responsive "><thead style="background-color: white; " class="form-group-sm"><tr><th style="text-align: center"><input class="magic-checkbox serviceItem" type="checkbox" onclick="selectAllCheck()"  name="checkAll" id="checkAll" value="option"></th><th style="text-align: center">Serial</th><th style="text-align: center">Date</th><th style="text-align: center">Cheque No</th> <th style="text-align: center">Cheque Date</th> <th style="text-align: center">Pay Method</th> <th style="text-align: center">From Account</th><th style="text-align: center">Received From</th><th style="text-align: center">Amount</th><th hidden  style="text-align: center"></th><th hidden  style="text-align: center"></th><th style="text-align: center" class="remove">View</th></tr> </thead><tbody></tbody></table>';
                    $("#my_data_table33 tbody tr").remove();
                    if (document.getElementById('payMethordType').value != '') {
                        $.ajax({
                            url: "<?php echo base_url("Payment_to_deposit_controler/loadPaymentToDeposit_data"); ?>",
                            type: 'POST',
                            data: {
                                "payMethord": document.getElementById('payMethordType').value,
                            },
                            success: function (data) {
//                            alert(data);
//                            return;
                                var json_value = JSON.parse(data);
//                                alert(data);
//                                var Str
                                var rowNum = 0;
                                var totalAmount = 0;
                                for (var i = 0; i < json_value.length; i++) {
                                   totalAmount += parseFloat(json_value[i]['amount']);
                                    
                                    var Str = "<tr>" +
                                            "<td style='text-align: center' id='chk_td" + rowNum + "'><input  type='checkbox' value='" + json_value[i]['type'] + "' onclick='clearSearch();calculateSelectedPayments(); /*calculateAmount(\"" + json_value[i]['amount'] + "\",this.id)*/' class='form-control-sm myCheckbox' name='chk_bx" + rowNum + "' id='chk_bx" + rowNum + "' ></td>" +
                                            "<td style='text-align: left' id='date_td" + rowNum + "'>" + json_value[i]['serialNo2'] + "</td>" +
                                            "<td style='text-align: center' id='date_td" + rowNum + "'>" + json_value[i]['date'] + "</td>" +
                                            "<td style='text-align: right' id='type_td" + rowNum + "'>" + json_value[i]['cardno'] + " </td>" +
                                            "<td style='text-align: center' id='expdate1" + rowNum + "'>" + json_value[i]['expdate1'] + "</td>" +
                                            "<td style='text-align: left' id='type_td" + rowNum + "'>" + json_value[i]['pmtmethod'] + " </td>" +
                                            "<td style='text-align: left' id='type_td" + rowNum + "'>" + json_value[i]['depositto'] + " </td>" + 
                                            "<td  style='text-align: left' id='type_td" + rowNum + "'>" + json_value[i]['cusname'] + "</td>" +
                                            "<td class='amountClass" + rowNum + "' style='text-align: right' id='type_td_amount" + rowNum + "'>" + accounting.formatNumber(json_value[i]['amount'], 2, ",") + " </td>" +
                                            "<td hidden  style='text-align: right' id='type_td" + rowNum + "'> <input hidden type='text' name='paybillno" + rowNum + "' id='paybillno" + rowNum + "'  value='" + json_value[i]['serialNo'] + "' ></td>" +
                                            "<td hidden style='text-align: right' id='amount_td_" + rowNum + "'> <input hidden type='text' name='amount" + rowNum + "' id='amount" + rowNum + "'  value='" + json_value[i]['amount'] + "' ></td>" +
                                            "<td class='remove'><form target='_blank' action='<?php echo base_url();?>Transactionbyacc/selectview' method='post'> <input type='hidden' name='id' value='" + json_value[i]['serialNo2'] + "'> <input type='hidden' name='type' value='" + json_value[i]['type'] + "'><button type='submit' class='btn btn-link fa fa-hand-o-up'></button></td>"
                                            "</tr>";
                                    $('#my_data_table33').append(Str);
                                    Str = '';
                                    rowNum++;

                                }
                                
                                $(".my_data_table33").dataTable();
                             
                                
                                document.getElementById('rowCount').value = rowNum;
                                document.getElementById('paymentTotal').value = accounting.formatNumber(totalAmount, 2, ",");
                            }
                        });

                    }
                }
                function selectAllCheck() {
                    var tableSize = $('#my_data_table33 tbody tr').length;
                    var tot = 0;
                    for (var i = 0; i < tableSize; i++) {

                        if ($("#checkAll").is(':checked')) {
                            var amountTR = $('.amountClass');
                            
                            amountTR.each(function (index) {
                                var num1 = parseFloat($(this).html());
                                if (!isNaN(num1)) {
                                    tot += num1;


                                }
                            });
                            document.getElementById('deposit_total').value = accounting.formatNumber(tot, 2, ",");

                            $('.myCheckbox').prop('checked', true);
                        } else {
                        //    document.getElementById('deposit_total').value = accounting.formatNumber(0, 2, ",");
                            $('.myCheckbox').prop('checked', false);

                        }
                    }
                    var tableSize = $('#my_data_table33 tbody tr').length;
                    var tot = 0;
                    for (var i = 0; i < tableSize; i++) {
                        if(document.getElementById("chk_bx"+i).checked==true){
                            var am  =   document.getElementById("amount"+i).value;

                            am      =   parseFloat(am);

                            if(isNaN(am)){
                                am  =   0;
                            }
                            tot     +=  am;
                        }
                    }
                    document.getElementById('deposit_total').value=accounting.formatNumber(tot, 2, ",");
                }
                function calculateAmount(val,id) {
                    
                    var tableSize = $('#my_data_table33 tbody tr').length;
                    var tot = 0;
                    for (var i = 0; i < tableSize; i++) {
                        if(document.getElementById("chk_bx"+i).checked==true){
                            var am  =   document.getElementById("amount"+i).value;

                            am      =   parseFloat(am);

                            if(isNaN(am)){
                                am  =   0;
                            }
                            tot     +=  am;
                        }
                    }
                    document.getElementById('deposit_total').value=accounting.formatNumber(tot, 2, ",");
                    return;
                    var sumAmount =0;
                    var depositTotal =  document.getElementById('deposit_total').value;
                    
                    if(isNaN(depositTotal)){depositTotal = 0;}
                    
//                    =====================================================
                    var tot = 0;
                    var amountTR = $('.amountClass');
                            amountTR.each(function (index) {
                                var num1 = parseFloat($(this).html());
                                if (!isNaN(num1)) {
                                    tot += num1;


                                }
                            });
//                    =====================================================
                    if (document.getElementById(id).checked == true) {                    
                       var calcAmount= parseFloat(sumAmount)+ parseFloat(val);
//                       alert(calcAmount);
                        document.getElementById('deposit_total').value = accounting.formatNumber(calcAmount, 2, ",");
                    }else{
                        var calcAmount= parseFloat(sumAmount) - parseFloat(val);
                       alert(calcAmount);
                        document.getElementById('deposit_total').value = accounting.formatNumber(calcAmount, 2, ",");
                    }
//                    alert(val);
                    return;
                    var amountTR = $('.amountClass');
                    var tot = 0;
                    amountTR.each(function (index) {
//                        if () {
//
//                        }
                        var num1 = parseFloat($(this).html());
                        if (!isNaN(num1)) {
                            tot += num1;


                        }
                    });
                    document.getElementById('deposit_total').value = accounting.formatNumber(tot, 2, ",");
                }
                function checkEmptyFielss() {
                    var payType = document.getElementById('payMethordType').value;
                    if (payType == '') {
                    }
                }
                function calculateSelectedPayments(){
                    
                    
                    var tableSize = document.getElementById('rowCount').value;
//                    var tableSize = $('#my_data_table33 tbody tr').length;
//                    alert(tableSize);
                    var tot = 0;
                    for (var i = 0; i < tableSize; i++) {
                        if(document.getElementById("chk_bx"+i).checked==true){
                            var am  =   document.getElementById("amount"+i).value;

                            am      =   parseFloat(am);

                            if(isNaN(am)){
                                am  =   0;
                            }
                            tot     +=  am;
                        }
                    }
                    document.getElementById('deposit_total').value=accounting.formatNumber(tot, 2, ",");
                    return;
                    
                      var tableSize = $('#my_data_table33 tbody tr').length;
                      var selectedTotal = 0;
                    for (var i = 0; i < tableSize; i++) {
                          if ($("#chk_bx"+i).is(':checked')) {
                            var amount =   document.getElementById("type_td_amount1").innerHTML;
                             amount =  parseFloat(amount.replace(/[^0-9-.]/g, ''));
                             selectedTotal +=amount;
                          }
                        
                    }
                    document.getElementById('deposit_total').value = accounting.formatNumber(selectedTotal, 2, ",");
                }

              $(function() {
                  var isOnDateCon = '<?PHP echo $isCheckckb; ?>';
                  /*Develop by Dinesh Lakmal
                   * 2017-06-22*/
                  if(isOnDateCon == '1'){
                      $('.date-picker').datepicker({
                          format: 'yyyy-mm-dd',
                          startDate: '-<?PHP echo $backDate; ?>d',
                          endDate: '+<?PHP echo $forwardDate; ?>d',
                          autoclose: true
                      });
                      $('#dateConIcon').attr('class','fa fa-circle text-success');
                      $('#dateConWord').html('Date Control is Active.');

                  }else{

                      $('#dateConIcon').attr('class','fa fa-circle text-danger');
                      $('#dateConWord').html('Date Control is Inactive.');
                  }

              });
            </script>


            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
</div> <!--/.box  comment By Dilan-->

</section><!-- /.content -->
</div> 
<!--/.content-wrapper--> 

<script>
$(document).ready(function(){
  
  $('#my_data_table33 tbody tr td:last-child').addClass('remove');
});

function destroyTable() {
    $('#my_data_table33').DataTable().destroy();
}
</script>

<script>
    function clearSearch() {
        // console.log("hit");
        // $('input[type=search]').val('');
     
    }

</script>