<!-- Content Wrapper. Contains page content
Main_test-->
<style>
    .the-legend {
        border-style: none;
        border-width: 0;
        font-size: 14px;
        line-height: 20px; 
        margin-bottom: 0;
    }
    .the-fieldset {
        border: 2px groove threedface #444;
        -webkit-box-shadow:  0px 0px 0px 0px #000;
        box-shadow:  0px 0px 0px 0px #000;
    }
    .control-label{
        font-size: 14px !important;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-briefcase"></i>
            Pay Bill
            <!--<small>it all starts here</small>-->
        </h1>
        <!--        <h1>
                    <i class="fa fa-plus"></i>
                    Purchase Requisition.
                    <small>it all starts here</small>
                </h1>-->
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
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) {
                        ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("success_msg", "");
                    }
                    ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) {
                        ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php
                        $this->session->set_flashdata("error_msg", "");
                    }
                    ?>

                    <br>
                </h5>
            </div>
            <?php
        }
        ?>
        <div class="box-body well " style="background-color: white">
            <!--***********************Start creating your amazing application!**********************-->
            <form  id="wc" class="form-horizontal " action="<?php echo base_url('Pay_bill_control/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss(); return checkEmptyFielss1();">
                <div class="box box-primary col-sm-10 well">
                    <div class=" with-border " >
                        <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                        <div class="">
                            <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->

                        </div>
                        <!--====================-->
                    </div><!-- /.box-header -->
                    <!-- form start -->  

                    <input type="hidden" name="allsetoff" id="allsetoff" />

                    <div class="col-sm-12">
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="paymentAcc" class=" control-label">Payment Account&nbsp;<span style="color:red;" >*</span> </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="paymentAcc"  id="paymentAcc" class="form-control " required="" onchange="get_paymetAccountBalance();getSerialNew(this.value);">
                                    
                                    <?php
                                    $Bankaccounts = $bankAcc['rowCount'];
                                    for ($j = 0; $j < $Bankaccounts; $j++) {
                                        ?>
                                        <option data="" value="<?php echo $bankAcc[$j]['value']; ?>"><?php echo $bankAcc[$j]['text']; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('paymentAcc'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <script>
                            function get_paymetAccountBalance() {
                                var account = document.getElementById('paymentAcc').value;
                                if (account != '') {
                                    $.ajax({
                                        url: '<?php echo base_url("Pay_bill_control/get_paymetAccountBalance"); ?>',
                                        type: 'POST',
                                        data: {
                                            "account": account,
                                        },
                                        success: function (data) {
                                            var json_value = JSON.parse(data);
                                            var balaceAmo = json_value[0]['other1'];
                                            if (balaceAmo > 0) {

                                                balaceAmo = accounting.formatNumber(balaceAmo, 2);
                                                document.getElementById('balance').value = balaceAmo;
                                                $('#balance').css({ 'color': 'black'});
                                            } else {

                                                balaceAmo = accounting.formatNumber(balaceAmo, 2);
                                                document.getElementById('balance').value = balaceAmo;
                                                $('#balance').css({ 'color': 'red'});
                                            }

                                        }

                                    });
                                } else {
                                    document.getElementById('balance').value = '0.00';
                                    $('#balance').css({ 'color': 'black'});
                                }

                            }

                        </script>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="balance"  class=" control-label ">Balance&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align:right" name="balance" id="balance" >
                                <?php echo form_error('balance'); ?>
                                <!--</div>-->
                            </div> 
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="report_date" class=" control-label"> Date &nbsp;<span style="color:red;" >*</span></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group">
                                    <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd" readonly="" value="<?php echo date('Y-m-d'); ?>"  name="report_date" id="report_date" placeholder="">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                                <?php echo form_error('report_date'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="A_P_acc" class=" control-label">A/P Account&nbsp;<span style="color:red;" >*</span> </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="A_P_acc"  id="A_P_acc" class="form-control " onchange="loadAll_PayBill_toGrid();
                                        getCreditBalance();" required="" >
                                    <option></option>    
                                    <?php
                                    $APaccounts = $a_pAccount['rowCount'];
                                    for ($j = 0; $j < $APaccounts; $j++) {
                                        ?>
                                        <option data="" value="<?php echo $a_pAccount[$j]['value']; ?>"><?php echo $a_pAccount[$j]['text']; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('A_P_acc'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="ex_rate" id="lbl_ex_rate" class=" control-label">Ex.Rate&nbsp;  </label>
                                <!--<div class="col-sm-8  ">-->
                                <div class="input-group">
                                    <input type="text" class="form-control" readonly="" value="<?php echo number_format($_SESSION['session_user_data']['rate'], '2', '.', ','); ?>"  style="text-align:right" name="ex_rate" id="ex_rate"  aria-describedby="sizing-addon1">
                                    <span class="input-group-addon" id="ex_rate_currency"><?php echo $homeCurrency[0]->curanSymble; ?></span>
                                    <?php echo form_error('ex_rate'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="reportrange" class=" control-label"> Date Filter&nbsp;</label>
                                <!--<div class="col-sm-8 ">-->
                                <div id="reportrange" class="pull-right" style=" background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                    <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                                    <span></span> <b class="caret"></b>
                                </div>
                                <?php echo form_error('reportrange'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                        <!--                        <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="reportrange" class=" control-label"> Date Filter&nbsp;</label>
                                                        <label>Date range </label>
                                                        <div class="input-group">
                                                            <button class="btn btn-default pull-right" id="daterange-btn">
                                                                <i class="fa fa-calendar"></i> Date Filter
                                                                <i class="glyphicon glyphicon-calendar fa fa-caret-down"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>-->
                        <div class="col-sm-3">
                            <!--<div class="col-sm-6"></div>-->
                            <!--<div class="col-sm-3"></div>-->                           
                            <!--<div class="col-sm-6">-->
                            <div class="form-group-sm col-sm-12 ">
                                <label for="filterBy" class=" control-label">Vendor Name&nbsp;  </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="filterBy"  id="filterBy" class="form-control selectize"  required="" onchange="loadAll_PayBill_toGrid();
                                        getCreditBalance();" >
                                    <!--<option></option>-->    
                                    <!--<option value="All_Venders">All Venders</option>-->    
                                    <option value=""></option>    
                                    <?php
                                    foreach ($venderList as $venders) {
                                        ?>
                                        <option  value="<?php echo $venders->ven; ?>"><?php echo $venders->ven; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('filterBy'); ?>
                                <!--</div>-->
                            </div> 
                            <!--</div>-->
                        </div>

                    </div>
                    <div class="col-sm-12">
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="method_pay" class=" control-label">Method&nbsp; <span style="color:red;" >*</span>  </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="method_pay"  id="method_pay" class="form-control " required="">
                                   
                                    <option value="Cheque">Cheque</option>
                                  <!--  <option>Credit Card</option>    
                                    <option>Direct Debit</option>    
                                    <option>Cash</option>    -->

                                </select>
                                <?php echo form_error('method_pay'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="balance"  class=" control-label ">Cheque No&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control"  style="text-align:right" name="chequeno" id="chequeno" required>
                                <?php echo form_error('chequeno'); ?>
                                <!--</div>-->
                            </div> 
                        </div>
						<div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
<!--                                <label for="chqserial"  class=" control-label ">Cheque Serial No&nbsp;</label>
                                <div class="col-sm-8">
                                <input type="text" class="form-control" readonly  style="text-align:right" name="chqserial" id="chqserial" >-->
                                <?php // echo form_error('chqserial'); ?>
                                <!--</div>-->
                            </div> 
                        </div>
                        <!--<div class="col-sm-3"></div>-->
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="report_date" class=" control-label">PD Cheque Date &nbsp;</label>
                                <!--<span style="color:red;" >*</span>-->
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group">
                                    <input type="text" class="form-control date-picker required" disabled=""  data-date-format="yyyy-mm-dd" value="<?php echo date('Y-m-d'); ?>"  name="pd_cheque_date" id="pd_cheque_date" placeholder="">
                                    <div class="input-group-addon">
                                        <input id="pd_cheque" value="chk" name="pd_cheque" type="checkbox" onclick="enablePdChequeDate()" class="form-group-sm "  />
                                    </div>
                                </div>
                                <?php echo form_error('report_date'); ?>
                                <script>
                                    function enablePdChequeDate() {
                                        if (document.getElementById('pd_cheque').checked) {
                                            $("#pd_cheque_date").removeAttr("disabled");
                                        } else {
                                            $('#pd_cheque_date').prop('disabled', true);
                                        }
                                    }

                                </script>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-3"></div>

                    </div>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>


                    <!--==================================================================================Table====================================-->

                    <!--</div>-->
                    <!--==================================================================================Table====================================-->
                    <!--                    <div>
                                        <div>
                                        <div>-->
                    <div>
                        <div class=" col-sm-12">
                            <br>
                            <!--<div>-->
                            <!--<div>-->
                            <div class="panel panel-body well ">                       
                                <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                                <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;max-height: 400px; overflow-y: scroll;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                                    <table id="my_data_table_payBill" name="my_data_table_payBill" class="table table-bordered table-striped table-hover table-responsive ">

                                        <thead style="background-color: white; " class="form-group-sm">
                                            <tr>
                                                <th style="text-align: center"></th>

                                                <th style="text-align: center">Date Due</th>   
                                                <th style="text-align: center;">Vender</th>   

                                                <th style="text-align: center">Ref No</th>  
                                                <th style="text-align: center;">Type</th>  
                                                <th style="text-align: center">Amt.Due</th>
                                                <th style="text-align: center">Credit Used</th>   
                                                <th style="text-align: center">Amt.To Pay</th>   
                                                <th style="text-align: center">Total Payment</th> 
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <br><br>  <br><br>
                                <div>
                                </div>
                            </div>
                            <!--                            </div>
                                                        </div>-->
                            <!--=========Table footer============-->
                        </div>
                    </div>
                    <!--                    </div>
                                        </div>
                                        </div>-->
                    <div class="col-sm-12">
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12 ">
                                <br>
                                <fieldset class=" well the-fieldset form-group-sm">
                                    <legend class="the-legend">Available Credits</legend>
                                    Number of credit available         
                                    <span style="font-size: small;font-family: sans-serif" id="numberOfCrdt">         </span><br>
                                    This vendor has credit available
                                    <br>
                                    <br>
                                    <label for="" id="lblavailableBlance" style="font-size: x-large;font-family: sans-serif"  class=" control-label ">0.00</label>
                                    <button type="button" value="setCredit" name="setCredit" class="btn btn-bitbucket pull-right " onclick='$("#setcrtable2").toggle();'><i class="fa fa-credit-card"></i> View</button>
                                    <!--<button> Creadit</button>-->
                                </fieldset>
                            </div>
                        </div>  
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12 ">
                                <br>
                                <fieldset class=" well the-fieldset form-group-sm">
                                    <legend class="the-legend">Total Payments</legend>
                                    <b>Amount Due</b>
                                    <span style="font-size: small;font-family: sans-serif" id="lblamountDue">:</span><br><br>
                                    <!--                                    <b>Credit Used</b>
                                                                        <span style="font-size: small;font-family: sans-serif" id="lblcreaditUse">:</span><br><br>-->
                                    <b>Total Payment</b>
                                    <span style="font-size: small;font-family: sans-serif" id="lbltotalPayment">:</span><br>
                                    <input type="hidden" name="total_Amount" id="lbltotalPayment"/>
                                    <!--                                    This vendor has credit available-->
                                    <!--<br>-->
                                    <!--<label for="" id="lblavailableBlance" style="font-size: x-large;font-family: sans-serif"  class=" control-label ">0.00</label>-->
                                    <!--<button type="button" value="setCredit" name="setCredit" class="btn btn-bitbucket pull-right "><i class="fa fa-credit-card"></i> Set Credit</button>-->
                                    <!--<button> Creadit</button>-->
                                </fieldset>
                            </div>
                        </div> 

                        <div id="setcrtable2" style="" class="col-sm-12">
                            <table  id="setcrtable" name="my_data_table_Setoff" class="table table-bordered table-striped table-hover table-responsive ">

                                <thead style="background-color: white; " class="form-group-sm">
                                    <tr>
                                        <th style="text-align: center"></th>
                                        <th style="text-align: center">Date</th>

                                        <th style="text-align: center">Serial No</th>   
                                        <th style="text-align: center">Type</th>   

                                        <th style="text-align: center">Credit Amount</th>  
                                        <th style="text-align: center">Credit Balance</th>  
                                        <th style="text-align: center;width: 160px;">Amount To Use</th>

                                    </tr>
                                </thead>
                                <tbody id="setcredittable">



                                </tbody>


                            </table>
                            <button type="button"  id="btnSetOff" name="btnSetOff" class="btn btn-bitbucket oredrBy pull-right "  onclick="setOff()" ><i class="fa fa-arrow-circle-up"></i> Set Credit</button>

                        </div>
                    </div>
                    <div class="box-footer" >

                        <div class="col-sm-4 btn-toolbar" ></div>
                        <div class="col-sm-8 btn-toolbar" >
                            <br>
                            <!--<hr>-->
                            <!--<div class="col-sm-6 btn-toolbar"></div>-->                      
                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                            <?php // if ($savePremision) {  ?>
                         <!--<button type="button" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>-->
                            <button class="btn btn-default pull-right  " name="print_preview" id="print_preview" onclick="//document.getElementById('wc').target = '_blank'" value="print_preview" type="submit"><i style="position: static" class="fa fa-print"></i>Save And Print</button>
                            <button type="submit" value="paySelectBill" name="paySelectBill"  onclick="//document.getElementById('wc').target = ''" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Pay Selected Bill</button>
                            <button type="submit" value="paySelectBillNew" name="paySelectBillNew"  onclick="//document.getElementById('wc').target = ''" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Pay And New</button>
                                    <!--<button type="submit"  value="sv_nw" name="save_new"  onclick="document.getElementById('wc').target = ''"class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>-->

        <!--<button type="submit"  value="paySelectBill" name="paySelectBill" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Pay Selected Bill</button>-->
                            <?php // } else {
                            ?>
        <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                            <?php // }
                            ?>
                            <!--</div>-->
                        </div>
                    </div>
                </div>
                <!--=========End Table footer============-->
                <!--                <div class="" >
                                    <div class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">
                                        <div class="col-sm-8 btn-toolbar  " >                            
                                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                
                <?php // if ($savePremision) { ?>
                                            <button type="button" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>
                
                                            <button type="submit"  value="paySelectBill" name="paySelectBill" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Pay Selected Bill</button>
                <?php // } else {
                ?>
                                            <button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>
                <?php // }
                ?>
                                        </div>
                                    </div>
                                </div>-->

                <input type="hidden"   class="form-control"  name="rowCount" id="rowCount" >   
                <input type="hidden" value=""  class="form-control"  name="tblRWcount" id="tblRWcount" >  
                <input type="hidden" value=""  class="form-control"  name="curanSymble" id="curanSymble" >  
                <input type="hidden" value="<?php echo $_SESSION['session_user_data']['homeCurr']; ?>"  class="form-control"  name="homeCurrency" id="homeCurrency" >  
            </form>  
            <script >
                window.onload = function () {
					getSerialNew(document.getElementById("paymentAcc").value);
                    var lastclickedcheckbox = -1;
                    loadEmptyDatatable();
//                    addCurrency();
//                    var tableSize = $('#my_data_table_payBill tbody tr').length;
//                    $('#rowCount').hide();
//                    $('#tblRWcount').val(tableSize);
                }
                function loadEmptyDatatable() {
                    for (var p = 0; p < 8; p++) {
                        var str = "<tr>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "<td></td>" +
                                "</tr>";
                        $('#my_data_table_payBill').append(str);
                    }
                }
                //---------------------------filter date time picker required---------------------------------------------------------------------
                $(function () {

                    function cb(start, end) {
                        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
                    }
                    cb(moment().subtract(29, 'days'), moment());
                    $('#reportrange').daterangepicker({
                        ranges: {
                            'Today': [moment(), moment()],
                            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                            'This Month': [moment().startOf('month'), moment().endOf('month')],
                            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                        }
                    }, cb);
                });
                //------------------------------------------------------------------------------------------------
                function addCurrency() {
                    var currency = document.getElementById("currency_mainTxt").value;
                    if (currency !== '') {
                        $.ajax({
                            url: "<?php echo base_url("journal_controll/getCurrencyRate"); ?>",
                            type: 'POST',
                            data: {
                                "currency": currency,
                            },
                            success: function (data) {
                                //                                    alert(data);
                                var json_value = JSON.parse(data);
                                var rate = json_value[0]['rate'];
                                rate = accounting.formatNumber(rate, 2);
                                document.getElementById("ex_rate").value = rate;
                            }
                        });
                    }
                    //}
                }
                function saveAddCurrencyPopup() {
                    var curr_name = document.getElementById("curr_name").value;
                    var curr_symbols = document.getElementById("curr_Symbols").value;
                    var curr_rate = document.getElementById("curr_rate").value;
                    var curr_description = document.getElementById("curr_description").value;
                    if (curr_name !== '') {
                        if (curr_symbols !== '') {
                            if (curr_rate !== '') {

                                $.ajax({
                                    url: "<?php echo base_url("Customer_List_Control/saveAddCurrencyPopup"); ?>",
                                    type: 'POST',
                                    data: {
                                        "curr_name": curr_name,
                                        "curr_symbols": curr_symbols,
                                        "curr_rate": curr_rate,
                                        "curr_description": curr_description,
                                    },
                                    success: function (data) {
                                        //                                alert(data);
                                        if (data == 'TRUE') {
                                            document.getElementById('currDetails').innerHTML = 'Data has been submitted!';
                                            document.getElementById('currDetails').style.color = "Lime";
                                            //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                            var mySelect = document.getElementById('currency_md_txt'),
                                                    newOption = document.createElement('option');
                                            if (typeof newOption.innerText === 'undefined')
                                            {
                                                newOption.textContent = curr_symbols;
                                            } else
                                            {
                                                newOption.innerText = curr_symbols;
                                            }
                                            mySelect.appendChild(newOption);
                                            document.getElementById("curr_name").value = '';
                                            document.getElementById("curr_Symbols").value = '';
                                            document.getElementById("curr_rate").value = '';
                                            document.getElementById("curr_description").value = '';
                                            document.getElementById("currency_md_txt").value = curr_symbols;
                                            //                                    var a = document.getElementById("lblErr");
                                            //                                    a.innerHTML = "This Account Name Allready Exist";
                                        } else {

                                        }
                                        return;
                                    }
                                });
                            } else {
                                document.getElementById('currDetails').innerHTML = 'Please Enter Rate.';
                                document.getElementById('currDetails').style.color = "Red";
                            }

                        } else {
                            document.getElementById('currDetails').innerHTML = 'Please Enter Symbol.';
                            document.getElementById('currDetails').style.color = "Red";
                        }

                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('currDetails').innerHTML = 'Please Enter Currency Name.';
                        document.getElementById('currDetails').style.color = "Red";
                    }
                }



                function checkEmptyFielss1() {

                    if(document.getElementById("method_pay").value == 'Cheque' && isEmpty(document.getElementById("chequeno").value)){
                        alert("Cheque No is Empty");
                        return false;
                    }
                }
//alert(document.getElementById("chequeno").value);
                function checkEmptyFielss() {
                    return  true;
                    var status = 'false';

                    if (validateDate()) {

                    } else {
                        return false;
                    }
					
					if(document.getElementById("chqserial").value==""){
							 alert("Serial number empty");
							 return false;
						}

						
                    var tot_dr = document.getElementById('tot_dr').value;
                    var tot_cr = document.getElementById('tot_cr').value;
                    var tableSize = $('#my_data_table_journal tbody tr').length;
                    for (var i = 0; i < tableSize; i++) {
                        var objDDl = document.getElementById('account_se' + i);
                        var site = document.getElementById('site_se' + i);
                        var name = document.getElementById('name_se' + i);
                        if (objDDl.options[objDDl.selectedIndex].value != "")
                        {
                            if (site.options[site.selectedIndex].value == "") {
                                alert('Please Select Site');
                                return false;
                                status = 'false';
                            } else {
                                if (tot_dr === tot_cr) {
                                    if (name.options[name.selectedIndex].value === "") {
                                        alert('Please Select Name');
                                        return false;
                                        status = 'false';
                                    } else {
                                        status = 'true';
                                    }

                                } else {
                                    alert('Debit & Credit Amount Not Balabce');
                                    return false;
                                    status = 'false';
                                }


                            }
                        } else {
                            continue;
                        }
                    }
                    if (status == 'true') {
                        alert('insert data');
                    } else {
                        alert('Add at least one item to save');
                        return false;
                    }
                }
                function getUserOtherDetails() {
                    var date = document.getElementById("date").value;
                    if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                        var user = document.getElementById('venName').value;
                        $.ajax({
                            url: '<?php echo base_url("Purches_requsisition_Control/getVenderOtherDetails"); ?>',
                            type: 'POST',
                            data: {
                                "user": user,
                            },
                            success: function (data) {
                                var json_value = JSON.parse(data);
                                //                            alert(json_value[2][0]);
                                document.getElementById('address').value = json_value[0][0]['address'];
                                document.getElementById('deliverDestination').value = json_value[0][0]['shipAddress'];
                                document.getElementById('currency').value = json_value[0][0]['carancy'];
                                //                            var rate=;
                                document.getElementById('rate').value = json_value[0][0]['rate'];
                                document.getElementById('terms').value = json_value[0][0]['terms'];
                                var txtNetDu = json_value[0][0]['due'];
                                var dys = parseInt(txtNetDu);
                                if (dys == '' || dys <= 0) {

                                } else {
                                    addDays(date, dys);
                                }

                            }
                        });
                        //                    getRate();
                    }
                }
                function addNewClass() {
                    if ($("#class :selected").text() == 'Add New') {
                        document.getElementById('lblClassDetails').innerHTML = '';
                        $('#ClassModal').modal('show');
                    }
                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    var clz = $("#class :selected").text();
                    for (var i = 0; i < tableSize; i++) {
                        var items = document.getElementById('itemCode_se' + i).value;
                        if (items != "")
                        {
                            document.getElementById('class_se' + i).value = clz;
                        } else {
                            continue;
                        }

                    }
                }



                function getDataTblOtherDetails(no) {
                    var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                    $.ajax({
                        url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "cmbSelectVal": cmbSelectVal,
                        },
                        success: function (data) {
                            var json_value = JSON.parse(data);
                            document.getElementById('rate_txt' + no).value = json_value[0]['tax_rate'];
                            document.getElementById('class_se' + no).value = json_value[0]['class'];
                            document.getElementById('site_se' + no).value = json_value[0]['site'];
                            document.getElementById('qty_txt' + no).value = 1;
                            document.getElementById('desc_td' + no).value = json_value[0]['perDescription'];
                            document.getElementById('discount_td' + no).value = json_value[0]['discount'];
                            tblFooterDetails();
                            calcAmount(no);
                            addNewClass();
                            addNewSite();
                        }
                    });
                    return;
                }
                var qty;
                function calcAmount(no) {
                    var qty = $('#qty_txt' + no).val();
                    var rate = $('#rate_txt' + no).val();
                    var res = qty * rate;
                    document.getElementById('amount_txt' + no).value = res.toLocaleString('en-US', {minimumFractionDigits: 2});
                    tblFooterDetails();
                    calcTotol(no);
                    footerTotAmount();
                    footerDiscount();
                }

                function calculateTotCredit() {

                    var totCrdt = 0;
                    var tableSize = $('#my_data_table_journal tbody tr').length;
                    //                    alert(tableSize);
                    for (var i = 0; i < tableSize; i++) {
                        var account = document.getElementById('account_se' + i).value;
                        if (account !== '') {
                            var crdt = document.getElementById('creadit_txt' + i).value;
                            if (crdt !== '') {
                                totCrdt += parseFloat(crdt.replace(/[^0-9-.]/g, ''));
                            } else {
                                continue;
                            }
                        } else {
                            continue;
                        }
                    }
                    $('#tot_cr').val(totCrdt.toLocaleString('en-US', {minimumFractionDigits: 2}));
                }
                function calculateTotDebit() {

                    var totDebit = 0;
                    var tableSize = $('#my_data_table_journal tbody tr').length;
                    for (var i = 0; i < tableSize; i++) {
                        var account = document.getElementById('account_se' + i).value;
                        if (account !== '') {
                            var debit = document.getElementById('debit_txt' + i).value;
                            if (debit !== '') {
                                totDebit += parseFloat(debit.replace(/[^0-9-.]/g, ''));
                            } else {
                                continue;
                            }
                        } else {
                            continue;
                        }
                    }
                    $('#tot_dr').val(totDebit.toLocaleString('en-US', {minimumFractionDigits: 2}));
                }


                function footerTotAmount() {
                    var total = 0;
                    var tableSize = $('#my_data_table_3 tbody tr').length;
                    for ($i = 0; $i < tableSize; $i++) {
                        var totAmout = document.getElementById('totAmout_td' + $i).value;
                        if (totAmout != '') {
                            total += parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                        } else {
                            continue;
                        }
                    }
                    $('#totAmount').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    $('#subTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    $('#txtTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    $('#txtVat').val('0.00');
                    $('#txtNbt').val('0.00');
                }




                function dataTBLsetDecimal_debit(no) {
                    var dr = document.getElementById('debit_txt' + no).value;
                    document.getElementById("debit_txt" + no).value = '';
                    dr = accounting.formatNumber(dr, 2, ",");
                    document.getElementById("debit_txt" + no).value = dr;
                }
                function dataTBLsetDecimal_credit(no) {
                    var cr = document.getElementById('creadit_txt' + no).value
                    document.getElementById("creadit_txt" + no).value = '';
                    cr = accounting.formatNumber(cr, 2, ",");
                    document.getElementById("creadit_txt" + no).value = cr;
                }

                function rateForDecimal() {
                    var cdt = document.getElementById("rate").value;
                    document.getElementById("rate").value = '';
                    cdt = accounting.formatNumber(cdt, 2, ",");
                    document.getElementById("rate").value = cdt;
                }

                function convertDecimalPoint() {
                    var cdt = document.getElementById("crid_lim").value;
                    //                           cdt=accounting.formatMoney(cdt);
                    document.getElementById("crid_lim").value = '';
                    cdt = accounting.formatNumber(cdt, 2, ",");
                    document.getElementById("crid_lim").value = cdt;
                    //                            alert(cdt);
                }
                function loadAll_PayBill_toGrid() {
                    var APaccount = document.getElementById("A_P_acc").value;
                    var fillBy_vendor = document.getElementById("filterBy").value;
                    if (APaccount !== '') {
                        $.ajax({
                            url: '<?php echo base_url("Pay_bill_control/loadAll_PayBill_toGrid"); ?>',
                            type: 'POST',
                            data: {
                                "APaccount": APaccount,
                                "fillBy_vendor": fillBy_vendor,
                            },
                            success: function (data) {
                                $("#my_data_table_payBill tbody tr").remove();
                                if (data == 'emptyArray') {
                                    for (var p = 0; p < 8; p++) {
                                        var str = "<tr>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "<td></td>" +
                                                "</tr>";
                                        $('#my_data_table_payBill').append(str);
                                    }

                                } else {
                                    var json_value = JSON.parse(data);
                                    var arrLength = json_value['rows'];
                                    document.getElementById('tblRWcount').value = arrLength;
                                    var pp = 0;
                                    for (var p = 0; p < arrLength; p++) {

                                        if (json_value[p] > 0) {
                                            var str = "<tr>" +
                                                    "<td id='chk_td" + pp + "'><input type='checkbox' class='form-control-sm' name='chk_bx" + pp + "' id='chk_bx" + pp + "' onclick='is_checkStartCalculation(" + pp + ")' ></td>" +
                                                    "<td  id='dateDue_td" + pp + "'> <input type='text' readonly='true' value='" + json_value['sql'][p]['date'] + "' class='form-control-sm' name='dateDue_txt" + pp + "' id='dateDue_txt" + pp + "' style='width: 85px;text-align: center;'  ></td>" +
                                                    "<td id='vender_td" + pp + "'> <input type='text' readonly='' value='" + json_value['sql'][p]['cusName'] + "' class='form-control-sm' name='vender_txt" + pp + "' id='vender_txt" + pp + "' style='width: 100px;'  ></td>" +
                                                    "<td id='refNo_td" + pp + "'> <input type='text' readonly='' value='" + json_value['sql'][p]['serialNo'] + "' class='form-control-sm' name='refNo_txt" + pp + "' id='refNo_txt" + pp + "' style='width: 50px;text-align: center;'  ></td>" +
                                                    "<td id='type_td" + pp + "'> <input type='text' readonly='' value='" + json_value['sql'][p]['comeFrom'] + "' class='form-control-sm' name='type_txt" + pp + "' id='type_txt" + pp + "' style='width: 50px;text-align: center;'  ></td>" +
                                                    "<td id='amtDue_td" + pp + "'> <input type='text' readonly='' value='" + accounting.formatNumber(json_value[p], 2, ",") + "' class='form-control-sm' name='amtDue_txt" + pp + "' id='amtDue_txt" + pp + "' style='width: 90px;text-align: right;'  ></td>" +
                                                    "<td id='creditUse_td" + pp + "'> <input type='text' readonly=''  class='form-control-sm' name='creditUse_txt" + pp + "' id='creditUse_txt" + pp + "' style='width: 90px;text-align: right;' ></td>" +
                                                    "<td id='amtTopay_td" + pp + "'> <input type='text' class='form-control-sm' name='amtTopay_txt" + pp + "' id='amtTopay_txt" + pp + "' style='width: 90px;text-align: right;' onblur='setAmtTopayTototal2(" + pp + ");calculateFooter2();' ></td>" +
                                                    "<td id='totPayment_td" + pp + "'> <input type='text' readonly='' class='form-control-sm' name='totPayment_txt" + pp + "' id='totPayment_txt" + pp + "' style='width: 90px;text-align: right;'  ></td>" +
                                                    "</tr>";
                                            $('#my_data_table_payBill').append(str);
                                            pp++;
                                        }

                                    }
                                }
                                getselectedcurrncy(APaccount);
                            }
                        });
                    } else {
                        $("#my_data_table_payBill tbody tr").remove();
                        for (var p = 0; p < 8; p++) {
                            var str = "<tr>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "<td></td>" +
                                    "</tr>";
                            $('#my_data_table_payBill').append(str);
                        }
                    }
                }
                function setAmtTopayTototal(no) {
                    var amtTopay = document.getElementById('amtTopay_txt' + no).value;
//                    alert(no);
//                    var amtTouse = document.getElementById('newpaysc' + no).value;
                    amtTopay = parseFloat(amtTopay.replace(/[^0-9-.]/g, ''));
//                    amtTouse = parseFloat(amtTouse.replace(/[^0-9-.]/g, ''));
                    if (isNaN(amtTopay)) {
                        amtTopay = 0;
                    }

                    var amtDue = document.getElementById('amtDue_txt' + no).value;
                    amtDue = parseFloat(amtDue.replace(/[^0-9-.]/g, ''));
                    if (isNaN(amtDue)) {
                        amtDue = 0;
                    }

                    var crUse = document.getElementById('creditUse_txt' + no).value;
                    crUse = parseFloat(crUse.replace(/[^0-9-.]/g, ''));
                    if (isNaN(crUse)) {
                        crUse = 0;
                    }

                    if (amtDue < amtTopay) {

                        amtTopay = amtDue;
                        $("#errorModal3").modal("show");
                        document.getElementById("errormodal3").innerHTML = "The total amount of all the selected credits & amount to pay is greater thean the amount due.<br/>Check the credits & amt to pay you selected and the amount you applied.";
                    }
                    if (amtDue < (amtTopay + crUse)) {

                        amtTopay = 0;
                    }

                    if (amtTopay > 0) {
                        document.getElementById('chk_bx' + no).checked = true;
                    }
                    var amtTopay2 = accounting.formatNumber((amtTopay + crUse), 2, ",");
                    amtTopay = accounting.formatNumber(amtTopay, 2, ",");
//                alert(amtTopay2);
                    document.getElementById('amtTopay_txt' + no).value = amtTopay;
                    document.getElementById('totPayment_txt' + no).value = amtTopay2;
                    calculateFooter();
//               alert(amtTopay);
                }

                function setAmtTopayTototal2(no) {
                    var amtTopay = document.getElementById('amtTopay_txt' + no).value;
                    amtTopay = parseFloat(amtTopay.replace(/[^0-9-.]/g, ''));
                    if (isNaN(amtTopay)) {
                        amtTopay = 0;
                    }

                    var amtDue = document.getElementById('amtDue_txt' + no).value;
                    amtDue = parseFloat(amtDue.replace(/[^0-9-.]/g, ''));
                    if (isNaN(amtDue)) {
                        amtDue = 0;
                    }

                    var crUse = document.getElementById('creditUse_txt' + no).value;
                    crUse = parseFloat(crUse.replace(/[^0-9-.]/g, ''));
                    if (isNaN(crUse)) {
                        crUse = 0;
                    }

                    if (amtDue < amtTopay) {

                        amtTopay = amtDue;
                        $("#errorModal3").modal("show");
                        document.getElementById("errormodal3").innerHTML = "The total amount of all the selected credits & amount to pay is greater thean the amount due.<br/>Check the credits & amt to pay you selected and the amount you applied.";
                    }
                    if (amtDue < (amtTopay + crUse)) {

                        amtTopay = 0;
                    }

                    if (amtTopay > 0) {
                        document.getElementById('chk_bx' + no).checked = true;
                    }
                    var amtTopay2 = accounting.formatNumber((amtTopay + crUse), 2, ",");
                    amtTopay = accounting.formatNumber(amtTopay, 2, ",");
//                alert(amtTopay2);
                    document.getElementById('amtTopay_txt' + no).value = amtTopay;
                    document.getElementById('totPayment_txt' + no).value = amtTopay2;
                    calculateFooter2();
//               alert(amtTopay);
                }

                function getselectedcurrncy(APaccount) {
                    $.ajax({
                        url: '<?php echo base_url("Pay_bill_control/getselectedcurrncy"); ?>',
                        type: 'POST',
                        data: {
                            "APaccount": APaccount,
                        },
                        success: function (data) {
                            if (data == 'Apacc do not have currency') {

                            } else {
                                var json_value = JSON.parse(data);
//                                document.getElementById('lbl_ex_rate').innerHTML = 'Ex.Rate 1 ' + json_value[0]['curanSymble'] + '&nbsp;&nbsp;&nbsp;&nbsp; =';
                                document.getElementById('ex_rate').value = accounting.formatNumber(json_value[0]['rate'], 2, ",");
                                document.getElementById('curanSymble').value = json_value[0]['curanSymble'];
                            }
                            return;
                        }
                    });
                }
                var amountDue = 0;
                var crdtUse = 0;
                var totPayment = 0;
//                var totalPayment = 0;


                function getCreditBalance() {
                    var vendor = document.getElementById('filterBy').value;
                    $.ajax({
                        url: '<?php echo base_url("Pay_bill_control/getCreadits"); ?>',
                        type: 'POST',
                        data: {
                            "vendor": vendor,
                        },
                        success: function (data) {

                            if (data == 'vender Do not have creadit') {
//                                        document.getElementById('creditUse_txt' + num).value = '0.00';
                                document.getElementById('lblavailableBlance').innerHTML = '0.00';
                                document.getElementById('numberOfCrdt').innerHTML = '';
                                getCreditToGrid();
                            } else {
                                var json_value = JSON.parse(data);
                                document.getElementById('lblavailableBlance').innerHTML = accounting.formatNumber(json_value['amount'], 2, ",");
                                document.getElementById('numberOfCrdt').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b> ' + json_value['noOfcreadit'] + '</b>';
                                getCreditToGrid();
                            }

                        }
                    });
                }


                function getCreditToGrid() {
                    document.getElementById("setcredittable").innerHTML = "";
                    var vendor = document.getElementById('filterBy').value;
                    $.ajax({
                        url: '<?php echo base_url("Pay_bill_control/getCreaditsToGrid"); ?>',
                        type: 'POST',
                        data: {
                            "vendor": vendor,
                        },
                        success: function (data) {
//
//                                    if (data == 'vender Do not have creadit') {
////                                        document.getElementById('creditUse_txt' + num).value = '0.00';
//                                        document.getElementById('lblavailableBlance').innerHTML = '0.00';
//                                        document.getElementById('numberOfCrdt').innerHTML = '';
//                                    } else {
                            var json_value = JSON.parse(data);
                            var totalAmount = 0;
                            for (var j = 0; j < json_value.length; j++) {
                                totalAmount += parseFloat(json_value[j]['Total_Amount']);
                                if (json_value[j]['Type'] == "WC") {
                                    json_value[j]['Type'] = "Write Check";
                                }
                                if (json_value[j]['Type'] == "grnRe") {
                                    json_value[j]['Type'] = "GRN Return";
                                }
                                if (json_value[j]['Type'] == "Jurnal") {
                                    json_value[j]['Type'] = "Journal";
                                }
//                                    if(json_value[j]['Type']=="Deposite"){json_value[j]['Type']="Deposit";}
//                                    if(json_value[j]['status']=="CusPay"){json_value[j]['status']="Payment";}

                                document.getElementById("setcredittable").innerHTML += "<tr><td><input type='checkbox' name='chk_st" + j + "' id='chk_st" + j + "' onclick='setoffcr(" + j + ");' /></td><td style='text-align:center;'><input type='hidden' name='setoffdate" + j + "' value='" + json_value[j]['date'] + "'/>" + json_value[j]['date'] + "</td><td style='text-align:center;'><input type='hidden' name='setoffserial" + j + "' id='setoffserial" + j + "' value='" + json_value[j]['ID'] + "'/>" + json_value[j]['ID'] + "</td><td style='text-align:center;'><input type='hidden' id='setoffstatus" + j + "' name='setoffstatus" + j + "' value='" + json_value[j]['Type'] + "'/>" + json_value[j]['Type'] + "</td><td style='text-align:right;'><input type='hidden' name='setofftotal" + j + "' value='" + json_value[j]['Amount'] + "'/>" + accounting.formatNumber(json_value[j]['Total_Amount'], 2, ",") + "</td><td  style='text-align:right;'  ><input type='hidden' name='setoffbalance" + j + "'  id='setoffbalance" + j + "' value='" + json_value[j]['Amount'] + "'/><span id='newpaysclbl" + j + "'>" + accounting.formatNumber(json_value[j]['Amount'], 2, ",") + "</span></td><td><input type='text' max='" + json_value[j]['Amount'] + "' class='form-control' id='newpaysc" + j + "' style='text-align:right;' onblur='toNumberFormat(this,this.value);' /></td></tr>";
//                                     alert(table_data);
                            }
                            document.getElementById("setcredittable").innerHTML += "<input type='hidden' name='numFields' id='numFields' value='" + json_value.length + "'/>";
//                                        for (i in json_value)
//{
//  alert(json_value[i].Amount );
//  document.getElementById("setcredittable").innerHTML+="<tr><td><input type='checkbox' name='chk_st"+j+"' id='chk_st"+j+"' onclick='setoffcr("+j+");' /></td><td style='text-align:center;'><input type='hidden' name='setoffdate"+j+"' value='"+json_value[j]['Date']+"'/>"+json_value[j]['Date']+"</td><td style='text-align:center;'><input type='hidden' name='setoffserial"+j+"' id='setoffserial"+j+"' value='"+json_value[j]['SerialNo']+"'/>"+json_value[j]['SerialNo']+"</td><td style='text-align:center;'><input type='hidden' id='setoffstatus"+j+"' name='setoffstatus"+j+"' value='"+json_value[j]['status']+"'/>"+json_value[j]['status']+"</td><td style='text-align:right;'><input type='hidden' name='setofftotal"+j+"' value='"+json_value[j]['Total_Amount']+"'/>"+accounting.formatNumber(json_value[j]['Full_Amount'], 2, ",")+"</td><td  style='text-align:right;'  ><input type='hidden' name='setoffbalance"+j+"'  id='setoffbalance"+j+"' value='"+json_value[j]['Total_Amount']+"'/><span id='newpaysclbl"+j+"'>"+accounting.formatNumber(json_value[j]['Total_Amount'], 2, ",")+"</span></td><td><input type='text' max='"+ json_value[j]['Total_Amount'] +"' class='form-control' id='newpaysc"+j+"' style='text-align:right;' onblur='toNumberFormat(this,this.value);' /></td></tr>";
//
//}
//                                        document.getElementById('lblavailableBlance').innerHTML = accounting.formatNumber(json_value['amount'], 2, ",");
//                                        document.getElementById('numberOfCrdt').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b> ' + json_value['noOfcreadit'] + '</b>';
//                                        
//                                        
//                                        
//        }

                        }
                    });
                }
                function is_checkStartCalculation(num) {
                    lastclickedcheckbox = num;
                    var amt_due = document.getElementById('amtDue_txt' + num).value;
                    amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
//                    document.getElementById('amtTopay_txt' + num).value = accounting.formatNumber(amt_due, 2, ",");
//                    document.getElementById('totPayment_txt' + num).value = accounting.formatNumber(amt_due, 2, ",");
                    var vendor = document.getElementById('vender_txt' + num).value;
                    if (document.getElementById('chk_bx' + num).checked) { //if checkse get the available credit
                        if (vendor != '' && vendor != 'null') {

//                                            var amt_due = document.getElementById('amtDue_txt' + num).value;
//                                            amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
//
//                                            amt_due = amt_due ;
//
//                                            document.getElementById('amtTopay_txt' + num).value = accounting.formatNumber(amt_due, 2, ",");
//                                            var amtTopay = document.getElementById('amtTopay_txt' + num).value;
//                                            amtTopay = parseFloat(amtTopay.replace(/[^0-9-.]/g, ''));
//                                            var totalPay = amtTopay ;
//                                            totPayment += totalPay;
//                                            document.getElementById('totPayment_txt' + num).value = accounting.formatNumber(totalPay, 2, ",");
                        }
//                                    document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(totPayment, 2, ",");
                    }

                    calculateFooter();
//                    document.getElementById('lblamountDue').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(amountDue, 2, ",");
//                    document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(crdtUse, 2, ",");
//                    document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(totPayment, 2, ",");
                }

                function calculateFooter() {

                    var numRows = document.getElementById('tblRWcount').value;
                    var dueAmt = 0;
                    var totPay = 0;
                    var i = 0;
                    var TotalDue = 0;
                    var TotalPay = 0;
                    var TotalPay2 = 0;
                    for (i = 0; i < numRows; i++) {
                        if (document.getElementById('chk_bx' + i)) {
                            if (document.getElementById('chk_bx' + i).checked) {

                                var dueAmt2 = 0;
                                var totPay2 = 0;
                                var crinUse = 0;
                                dueAmt2 = document.getElementById('amtDue_txt' + i).value;
                                dueAmt2 = parseFloat(dueAmt2.replace(/[^0-9-.]/g, ''));
                                if (isNaN(dueAmt2)) {
                                    dueAmt2 = 0;
                                }

                                crinUse = document.getElementById('creditUse_txt' + i).value;
                                crinUse = parseFloat(crinUse.replace(/[^0-9-.]/g, ''));
                                if (isNaN(crinUse)) {
                                    crinUse = 0;
                                }

                                if(crinUse<=0){

                                    document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(dueAmt2, 2, ",");
                                }else{
                                    document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(dueAmt2 - crinUse, 2, ",");
                                }
                                dueAmt += dueAmt2;
                                TotalDue += dueAmt;
                                if(crinUse<=0){

                                    document.getElementById('amtTopay_txt' + i).value = accounting.formatNumber(dueAmt2, 2, ",");
                                }else{
                                    document.getElementById('amtTopay_txt' + i).value = accounting.formatNumber(dueAmt2 - crinUse, 2, ",");
                                }
                                totPay2 = document.getElementById('amtTopay_txt' + i).value;
                                totPay2 = parseFloat(totPay2.replace(/[^0-9-.]/g, ''));
                                var totPayActual = document.getElementById('totPayment_txt' + i).value;
                                totPayActual = parseFloat(totPayActual.replace(/[^0-9-.]/g, ''));

                                if (isNaN(totPay2)) {
                                    totPay2 = 0;
                                }
                                if (isNaN(totPayActual)) {
                                    totPayActual = 0;
                                }

                                totPay += totPay2;
                                totPay += crinUse;
                                TotalPay += totPay;
                                TotalPay2 += totPayActual;

//                                document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(dueAmt2, 2, ",");
                            }else{

                                document.getElementById('amtTopay_txt' + i).value = accounting.formatNumber(0, 2, ",");
                                document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(0, 2, ",");
                            }

                        }

                    }
//                    alert(TotalPay2);

                    document.getElementById('lblamountDue').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(dueAmt, 2, ",");
//                    document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(crdtUse, 2, ",");
                    document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(TotalPay2, 2, ",");
                }

                function calculateFooter2() {

                    var numRows = document.getElementById('tblRWcount').value;
                    var dueAmt = 0;
                    var totPay = 0;
                    var i = 0;
                    var TotalDue = 0;
                    var TotalPay = 0;
                    var TotalPay2 = 0;
                    for (i = 0; i < numRows; i++) {
                        if (document.getElementById('chk_bx' + i)) {
                            if (document.getElementById('chk_bx' + i).checked) {

                                var dueAmt2 = 0;
                                var totPay2 = 0;
                                var crinUse = 0;
                                var cr_use_txt =0;
                                var amtTopay = 0;
                                dueAmt2 = document.getElementById('amtDue_txt' + i).value;
                                dueAmt2 = parseFloat(dueAmt2.replace(/[^0-9-.]/g, ''));
                                if (isNaN(dueAmt2)) {
                                    dueAmt2 = 0;
                                }

                                crinUse = document.getElementById('creditUse_txt' + i).value;
                                crinUse = parseFloat(crinUse.replace(/[^0-9-.]/g, ''));
                                if (isNaN(crinUse)) {
                                    crinUse = 0;
                                }

//                                if(crinUse<=0){

//                                    document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(dueAmt2, 2, ",");
//                                }else{
//                                    document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(dueAmt2 - crinUse, 2, ",");
//                                }
                                dueAmt += dueAmt2;
                                TotalDue += dueAmt;
                                amtTopay = document.getElementById('amtTopay_txt' + i).value;
                                amtTopay = parseFloat(amtTopay.replace(/[^0-9-.]/g, ''));
                                if(isNaN(amtTopay))
                                    amtTopay =0;
                                cr_use_txt = document.getElementById('creditUse_txt' + i).value;
                                cr_use_txt = parseFloat(cr_use_txt.replace(/[^0-9-.]/g, ''));
                                if(isNaN(cr_use_txt))
                                    cr_use_txt =0;
                                totPay2 = amtTopay + cr_use_txt;
//                                alert(totPay2);


//                                if(crinUse<=0){

                                    document.getElementById('amtTopay_txt' + i).value = accounting.formatNumber(amtTopay, 2, ",");
                                    document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(totPay2, 2, ",");
//                                }else{
//                                    document.getElementById('amtTopay_txt' + i).value = accounting.formatNumber(dueAmt2 - crinUse, 2, ",");
//                                }

                                var totPayActual = document.getElementById('totPayment_txt' + i).value;
                                totPayActual = parseFloat(totPayActual.replace(/[^0-9-.]/g, ''));

                                if (isNaN(totPay2)) {
                                    totPay2 = 0;
                                }
                                if (isNaN(totPayActual)) {
                                    totPayActual = 0;
                                }

                                totPay += totPay2;
                                totPay += crinUse;
                                TotalPay += totPay;
                                TotalPay2 += totPayActual;

//                                document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(dueAmt2, 2, ",");
                            }else{

                                document.getElementById('amtTopay_txt' + i).value = accounting.formatNumber(0, 2, ",");
                                document.getElementById('totPayment_txt' + i).value = accounting.formatNumber(0, 2, ",");
                            }

                        }

                    }
//                    alert(TotalPay2);

                    document.getElementById('lblamountDue').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(dueAmt, 2, ",");
//                    document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(crdtUse, 2, ",");
                    document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(TotalPay2, 2, ",");
                }


                function calcutate_TotPayment(no) {
                    var amt_due = document.getElementById('amtDue_txt' + no).value;
                    amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
//                    alert(amt_due);

//                    var creditUse = document.getElementById('creditUse_txt' + no).value;// temparary coment
                    creditUse = parseFloat(creditUse.replace(/[^0-9-.]/g, ''));
//                    alert(creditUse);

                    var result = amt_due + creditUse;
//                    alert(result);
                    document.getElementById('totPayment_txt' + no).value = accounting.formatNumber(result, 2, ",");
                }
                var amt_due = 0;
                var creditUse = 0;
                var totalPayment = 0;
                function calculateTotalPayments(no) {
                    amt_due = document.getElementById('amtDue_txt' + no).value;
                    amt_due = parseFloat(amt_due.replace(/[^0-9-.]/g, ''));
                    creditUse = document.getElementById('creditUse_txt' + no).value;
                    creditUse = parseFloat(creditUse.replace(/[^0-9-.]/g, ''));
                    totalPayment = document.getElementById('creditUse_txt' + no).value;
                    totalPayment = parseFloat(totalPayment.replace(/[^0-9-.]/g, ''));
                    amt_due += amt_due;
                    creditUse += creditUse;
                    totalPayment += totalPayment;
                    document.getElementById('lblamountDue').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(amt_due, 2, ",");
                    document.getElementById('lblcreaditUse').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(creditUse, 2, ",");
                    document.getElementById('lbltotalPayment').innerHTML = '&nbsp;&nbsp;&nbsp;&nbsp;' + accounting.formatNumber(totalPayment, 2, ",");
//                    }
                }



// P-A-Y--B-I-L-L------------SET OFF 


                function setOff() {
                    if (lastclickedcheckbox > -1) {
                        var tblSize = $('#setcrtable tbody tr').length;
                        var val2 = document.getElementById("creditUse_txt" + lastclickedcheckbox).value;
                        val2 = parseFloat(val2.replace(/[^0-9-.]/g, ''));
                        if (isNaN(val2)) {
                            val2 = 0;
                        }
                        var totalam = 0;
                        var amtToPay = 0;
                        totalam = totalam + val2;
                        var dueAmt = document.getElementById("amtDue_txt" + lastclickedcheckbox).value;
                        dueAmt = parseFloat(dueAmt.replace(/[^0-9-.]/g, ''));
                        for (var i = 0; i < tblSize; i++) {
                            if (document.getElementById('chk_st' + i).checked) {

                                var val1 = document.getElementById("newpaysc" + i).value;
                                val1 = parseFloat(val1.replace(/[^0-9-.]/g, ''));
//                   

                                var val3 = document.getElementById("newpaysclbl" + i).innerHTML;
                                val3 = parseFloat(val3.replace(/[^0-9-.]/g, ''));
                                if (isNaN(val1)) {
                                    val1 = 0;
                                }

                                if (isNaN(val3)) {
                                    val3 = 0;
                                }

                                if (val1 > val3) {

                                    val1 = val3;
                                    document.getElementById("newpaysc" + i).value = accounting.formatNumber((val1), 2, ",");
                                    document.getElementById("setoffbalance" + i).value = accounting.formatNumber((val1), 2, ",");
                                }
                                totalam = totalam + val1;
                                if (totalam > dueAmt) {
                                    var dif = totalam - dueAmt;
                                    val1 = val1 - dif;
                                    totalam = totalam - dif;
                                } else {

                                }
//                                document.getElementById("amtTopay_txt" + lastclickedcheckbox).value = accounting.formatNumber((dueAmt - val1), 2, ",");
                                document.getElementById("newpaysclbl" + i).innerHTML = accounting.formatNumber((val3 - val1), 2, ",");
                                document.getElementById("setoffbalance" + i).value = accounting.formatNumber((val3 - val1), 2, ",");
                                document.getElementById("allsetoff").value += val1 + "#%" + document.getElementById("setoffserial" + i).value + "#%" + document.getElementById("setoffstatus" + i).value + "#%" + document.getElementById("type_txt" + lastclickedcheckbox).value + "#%" + document.getElementById("refNo_txt" + lastclickedcheckbox).value + ",";
                            }

                            document.getElementById("newpaysc" + i).value = accounting.formatNumber((0), 2, ",");
                        }
                        document.getElementById("creditUse_txt" + lastclickedcheckbox).value = accounting.formatNumber((totalam), 2, ",");

                        setAmtTopayTototal(lastclickedcheckbox);
                        lastclickedcheckbox = -1;
                    } else {

                    }
//                    calculateFooter();
                    calculateFooter2();

                }
//                var preval  =Create2DArray(10);
                var prevcost = [];
                function setoffcr(id) {
                    if (lastclickedcheckbox > -1) {
                        if (document.getElementById('chk_st' + id).checked) {
                            document.getElementById("newpaysc" + id).value = accounting.formatNumber(document.getElementById("newpaysclbl" + id).innerHTML.replace(",", ""), 2, ",");
                        } else {
                            document.getElementById("newpaysc" + id).value = accounting.formatNumber((0), 2, ",");
                        }
                    } else {
                    }
                    return;
                    if (lastclickedcheckbox > -1) {
                        if (document.getElementById('chk_st' + id).checked) {

                            document.getElementById("newpaysc" + id).value = accounting.formatNumber(document.getElementById("newpaysclbl" + id).innerHTML.replace(",", ""), 2, ",");
                            if (lastclickedcheckbox > -1) {
                                var val1 = parseFloat(document.getElementById("newpaysc" + id).value.replace(",", ""));
                                var val2 = parseFloat(document.getElementById("creditUse_txt" + lastclickedcheckbox).value.replace(",", ""));
                                var val3 = parseFloat(document.getElementById("newpaysclbl" + id).innerHTML.replace(",", ""));
                                if (isNaN(val1)) {
                                    val1 = 0;
                                }
                                if (isNaN(val2)) {
                                    val2 = 0;
                                }
                                if (isNaN(val3)) {
                                    val3 = 0;
                                }
                                if (val1 > val3) {

                                    val1 = val3;
                                    document.getElementById("newpaysc" + id).value = accounting.formatNumber((val1), 2, ",");
                                }
                            }

                        } else {
                            document.getElementById("newpaysc" + id).value = accounting.formatNumber((0), 2, ",");
                        }
                    }
                }


                //
            </script>


            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
    </section><!-- /.content -->
</div> <!--/.box  comment By Dilan-->

<!--</div>--> 
<!--/.content-wrapper--> 

<script>
    var lockdate = "";
    var locked = "";
<?php
if (isset($this->lockeddate[0])) {
    echo "lockdate='" . $this->lockeddate[0]->lockdate . "';";
    echo "locked='" . $this->lockeddate[0]->status . "';";
}
?>


				function getSerialNew(val){
							$.ajax({
                                url: '<?php echo base_url("Write_cheques_controll/generateSerial"); ?>',
                                type: 'POST',
                                data: {
                                    "bankAcc": val,
                                },
                                success: function (data) {
                                    var json_value = JSON.parse(data);
									
									if(json_value[0]['startIndex']=='' || json_value[0]['startIndex']==null){
										
									 $("#errorModal2").modal("show");
									document.getElementById("errormodal2").innerHTML     ="This account does not have a account code please update the account from chart of accounts master table to generate the serial number.<br/><br/><a href='<?php echo base_url();?>/Chatof_account_controll/selectUpdate/"+json_value[0]['accid']+"' target='_blank'><button class='btn btn-primary' type='button'>Open Account</button>";
									json_value[0]['startIndex']='';
									document.getElementById("chqserial").value	='';
									}else{
										
									document.getElementById("chqserial").value	=	json_value[0]['startIndex']+"-"+json_value[0]['max_id'];
									}
									
                                }
                            });
					}

    function validateDate() {
        var date = document.getElementById("report_date").value;
        if (date < lockdate && locked == 1) {
            $("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "Period Locked. Changes prior to and including " + lockdate + " are not permitted";
            return false;
        } else {
            return true;
        }

    }


    $('.selectize').select2();
</script>
<div id="errorModal2" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Validation Error</h4>
            </div>
            <div class="modal-body" id="errormodal2" style="">
                <p></p>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
            </div>
        </div>

    </div>
</div>



<div id="errorModal3" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="errormodal3" style="text-align: left;">
                <p></p>
            </div>
            <div class="modal-footer">
                <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
            </div>
        </div>

    </div>
</div>