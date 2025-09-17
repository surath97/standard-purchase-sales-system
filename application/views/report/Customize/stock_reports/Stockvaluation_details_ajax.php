
<style>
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
    <div class="col-sm-6" style="padding:5px 0px 5px 0px;">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Stock Valuation Details
      </h1>
    </div>
    <div class="col-sm-6 pull-right no-padding" style="text-align: right">
      <label for="post"  class="btn btn-primary"><i class="fa fa-list "></i> Post Report</label>

      <!-- <label for="view_report"  class="btn btn-info"><i class="fa fa-list "></i> View Report</label> -->
      <button onclick="$('#notificationModal_2').modal('show');"  class="btn btn-info "><i class="fa fa-list "></i> View Report</button>

      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="9" data-table-export-name="Stock Valuation Details As Of <?php echo $to; echo (!empty($item)? ' ('.$item.')': '');?>" data-table-export-heading="Stock Valuation Details As Of - <?php echo $to; echo (!empty($item)? ' ('.$item.')': '');?>" value="create_report" name="create_report" class="pdf-export btn bg-purple"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="9" data-table-export-name="Stock Valuation Details As Of <?php echo $to ?>" data-table-export-heading="Stock Valuation Details As Of - <?php echo $to; echo (!empty($item)? ' ('.$item.')': '');?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning"><i class="fa fa-arrow-circle-up"></i> Reset</label>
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
            <div class="">
              <form class="form-horizontal" action="<?php echo base_url('customize/Stock_valuation_con/submitReport'); ?>" method="post">
                <div class="panel-body" style="padding-bottom:0;padding-top:10px;">


                	<input type="hidden" name="show_given_date_data" id="show_given_date_data" value="F">
					<input type="hidden" name="last_posted_date" id="last_posted_date" value="<?php  echo $this->lastpostingDate[0]->date;?>">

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
                      <label for="to" class="col-sm-12"> To:</label>
                      <div class="col-sm-12">
                        <div class=" input-group">
                          <input type="text" class="form-control date-picker required" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="to" id="to" placeholder="">
                          <div class="input-group-addon hidden">
                            <i class="fa fa-calendar"></i>
                          </div>
                        </div>
                        <?php echo form_error('to'); ?>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-2">
                    <div class="form-group">
                      <label for="dates" class="col-sm-12 ">Item: </label>
                      <div class="col-sm-12">
                        <select name="item"  id="item" class="form-control required selectize"  >
                          <option value="All">All</option>
                          <?php if(!empty($items)){
                            foreach($items as $cus){ ?>
                              <option value="<?php  echo $cus->subName2; ?>" data-cat="<?php  echo $cus->itemCat; ?>"  <?php if($cus->subName2 == $item ) {echo 'selected'; }?>  > <?php  echo $cus->subName; ?></option>
                            <?php } } ?>
                          </select>
                          <?php echo form_error('item'); ?>
                        </div>
                      </div>
                    </div>

                    <div class="col-sm-2">
                      <div class="form-group">
                        <label for="cat" class="col-sm-12 ">Category:</label>
                        <div class="col-sm-12">
                          <select name="catName"  id="catName" class="form-control selectize" >
                            <option value="All" <?php // if($dates == 'All' )echo 'selected'; ?> >All</option>
                            <?php if(!empty($itemCat)){
                              foreach($itemCat as $cus){ ?>
                                <option value="<?php  echo $cus->catName; ?>"  <?php if($cus->catName == $cat ) {echo 'selected'; }?>  > <?php  echo $cus->catName; ?></option>
                              <?php } } ?>
                            </select>
                            <?php echo form_error('catName'); ?>
                          </div>
                        </div>
                      </div>

                      <div class="col-sm-2 pull-right">
                        <div class="form-group">
                          <label for="cat" class="col-sm-12 ">Search</label>
                          <div class="col-sm-12 ">
                            <div class=" input-group">
                              <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" name="searchText" id="searchText" placeholder="">
                              <div class="input-group-addon hidden">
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
                        <button type="button" onclick="tableToExcel('stockreport', 'stockreport', 'Stock Valuation Details.xls');" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                        <button type="button" onclick="PrintReport();"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                        <button type="button" onclick="loadstockData();" id="view_report" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                        <button type="submit" id="post" value="post" name="post" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> Post Report</button>
                      </div>
                    </div><!-- /.box-footer -->
                  </form>
                  <!--<hr>-->
                </div>
              </div>
              <!-- <?php //print_r($table_data);?> -->
              <div class="clearfix"></div>
              <div class="">
                <div class="panel-body" style="width:100%;overflow:auto;background: #FFF;padding-top:0px;">
                  <div class="">
                    <table style="font-size: 10pt;background-color: #fff;" class="change_order_items table table-striped table-condensed- table-bordered" id="table_report">
                          <thead>
                            <th style="text-align: center;" >Type</th>
                            <th style="width:100px;text-align: center;" >Date</th>
                            <th style="text-align: center;" >Name</th>
                            <th style="text-align: center;" >No.</th>
                            <th style="text-align: center;" >QTY</th>
                            <th style="text-align: center;" >Cost</th>
                            <th style="text-align: center;" >On Hand</th>
                            <th style="text-align: center;" >AVG. Cost</th>
                            <th style="text-align: center;" >Asset Value</th>
                            <th style="text-align: center;" class="remove" >Action</th>
                          </thead>
                          <tbody>
                             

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


                  function loadstockData(){
						// alert('ok');
						$("#table_report tbody tr").remove();

						var show_given_date_data = $("#show_given_date_data").val();

						var dateto = $('#to').val();
						var item = $('#item').val();
						var catName = $('#catName').val();
						var show_given_date_data = $('#show_given_date_data').val();
						var last_posted_date = $('#last_posted_date').val();

						var   baseurl = "<?php echo base_url('Transactionbyacc/selectview'); ?>";
						$.ajax({
							url: '<?php echo base_url("customize/Stock_valuation_con/getstockData"); ?>',
							type: 'POST',
							data: {
								"to": dateto, 
								"item": item, 
								"show_given_date_data": show_given_date_data, 
								"last_posted_date": last_posted_date, 
							},
							success: function (data) {

								var Str = "";

								if(show_given_date_data=="T"){

									var json_value = JSON.parse(data);
									var arrLength = json_value.length;

									if(arrLength==0){
										Str = "<h4 style='color:red;'>No Details Found!</h4>";
									}

									else {

										let t_hand = 0;
										let t_tot = 0;
										let prevItem  =  "";
										let date = 0;
										let no = 0;
										let c_name = '';
										let rate = 0;
										let type = '';
										let qty = 0;
										let amount = 0;
										let onhand = 0;
										let asset = 0;
										let avg = 0;
										let first_row = true;

							
										for (var i=0; i<arrLength ; i++) {

											if( prevItem != json_value[i]['ItemName']) {

												if(!first_row){

													Str += "<tr style='background:'>";
													Str += "<td><b>Total<b></td>";
													Str += "<td colspan='5'><b>"+prevItem+"<b></td>";
													Str += "<td class='text-right'><b>"+onhand+"</b></td>";
													Str += "<td></td>";
													Str += "<td class='text-right'><b>"+accounting.formatNumber(asset, 2, ",")+"</b></td>";
													Str += "<td></td>";
													Str += "</tr>";
													Str += "<tr>";
													Str += "<td colspan='9'>&nbsp;</td>";
													Str += "</tr>";

													t_hand += onhand;
													t_tot += asset;
													asset  = 0;
													rate = 0;
													type = '';
													qty = 0;
													amount = 0;
													onhand = 0;
													asset = 0;
													avg = 0;

												}

												Str += "<tr style='background:'>";
												Str += "<td colspan='6'><b>"+json_value[i]['ItemName']+"<b></td>";
												Str += "<td class='text-right'><b>"+onhand+"<b></td>";
												Str += "<td></td>";
												Str += "<td></td>";
												Str += "<td></td>";
												Str += "</tr>";

											}
									
											if ( json_value[i]['Type'] == 'GRN' || json_value[i]['Type'] == 'WRITECHECK' || json_value[i]['Type'] == 'Stock Adjustment') {
												
												c_name = json_value[i]['Name'];
												no = json_value[i]['Number'];
												date = json_value[i]['Date'];
												type = json_value[i]['Type'];
												rate = json_value[i]['Amount'];
												qty  = json_value[i]['Quantity'];
												qty = parseFloat(qty.replace(/[^0-9-.]/g, ''));

												if(json_value[i]['Type'] == 'Stock Adjustment'){
													amount= rate;
												}else{
													amount= rate * qty;
												}

												onhand+=qty;
												asset += amount;
												avg = asset / onhand;
											
											}

											else if(json_value[i]['Type'] == 'ISSURT') {

												c_name = json_value[i]['Name'];
												no = json_value[i]['Number'];
												date = json_value[i]['Date'];
												type =  json_value[i]['Type'];

												rate  =  avg;
												qty   =  json_value[i]['Quantity'];
												amount =  rate * qty;
												onhand += qty;
												asset += amount;
										
											}

											else /*(json_value[i]['Type']Type == 'INVOICE')*/ {

												c_name =  json_value[i]['Name'];
												no =  json_value[i]['Number'];
												date =  json_value[i]['Date'];
												type =   json_value[i]['Type'];
												rate  =   avg;//json_value[i]['Amount'];
												qty   =   json_value[i]['Quantity'];
												amount =   rate * qty;
												onhand -= qty;
												asset -= amount;
												//$avg = $asset / $onhand;
												//echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
											}

											Str += "<tr style='background:' >";
											Str += "<td>"+type+"</td>";
											Str += "<td>"+date+"</td>";
											Str += "<td>"+c_name+"</td>";
											Str += "<td>"+no+"</td>";
											Str += "<td class='text-right'>"+ ( (type!='GRN' && type!='ISSURT' && type!= 'WRITECHECK' && type!= 'Stock Adjustment') ? "-"+qty : qty ) +"</td>";
											Str += "<td class='text-right'>"+ ( (type!='GRN' && type!='ISSURT' && type!= 'WRITECHECK' && type!= 'Stock Adjustment') ? "-"+accounting.formatNumber(amount, 2, ",") : accounting.formatNumber(amount, 2, ",") ) +"</td>";
											Str += "<td class='text-right'>"+onhand+"</td>";
											Str += "<td class='text-right'>"+ accounting.formatNumber(avg, 2, ",") +"</td>";
											Str += "<td class='text-right'>"+ accounting.formatNumber(asset, 2, ",") +"</td>";
											Str += "<td class='text-blue text-center'>";
											Str += "<form action='<?php echo base_url('Transactionbyacc/selectview'); ?>' method='post' target='_blank'>";
											Str += "<input type='hidden' name='view_report' value='view_report'>";
											Str += "<input type='hidden' name='dates' value='All' >";
											Str += "<input type='hidden' name='from' value='1900-01-01' >";
											Str += "<input type='hidden' name='to' value='"+date+"' >";
											Str += "<input type='hidden' name='type' value='"+type+"' >";
											Str += "<input type='hidden' name='id' value='"+no+"' >";
											Str += "<input type='hidden' name='serialNo' value='"+no+"' >";
											Str += "<input type='hidden' name='filter' value='<?php // echo t_data->accountSubName;   ?>' >";
											Str += "<button  type='submit' class='btn btn-link fa fa-hand-o-up'></button>";
											Str += "</form>";
											Str += "</td>";

											Str += "</tr>";

								
											prevItem = json_value[i]['ItemName'];
											first_row  = false;

										}
										
										if(prevItem!=''){

											Str += "<tr style='background:'>";
											Str += "<td><b>Total</b></td>";
											Str += "<td colspan='5'><b>"+prevItem+"</b></td>";
											Str += "<td class='text-right'><b>"+onhand+"</b></td>";
											Str += "<td></td>";
											Str += "<td class='text-right'><b>"+accounting.formatNumber(asset, 2, ",")+"</b></td>";
											Str += "<td></td>";
											Str += "</tr>";
											Str += "<tr>";
											Str += "<td colspan='9'>&nbsp;</td>";
											Str += "</tr>";

											t_hand += onhand;
											t_tot += asset;

										}

										Str += "<trstyle='background:'>";
										Str += "<th colspan='5'>&nbsp;</th>";
										Str += "<th >Total</th>";
										Str += "<th style='text-align: right;'>"+accounting.formatNumber(t_hand   , 2, ",") +"</th>";
										Str += "<!--<th style='text-align: right;'></th>-->"
										Str += "<th style='text-align: right;'> </th>";
										Str += "<th style='text-align: right;'>"+accounting.formatNumber(t_tot   , 2, ",")+"</th>";
										Str += "<td></td>";
										Str += "</tr>";

									}

								}

								else 
								
								if(show_given_date_data=="F"){

									// alert(data);
									var json_value = JSON.parse(data);
									var arrLength = json_value.length;

									var t_hand=0;
									var t_tot=0;
									var prevItem = "";
									var date=0;
									var no=0;
									var c_name='';
									var rate=0;
									var type='';
									var qty=0;
									var amount=0;
									var onhand=0;
									var asset=0;
									var avg=0;
									var first_row=true;

									var g_t_amount = 0;
									var g_t_onhand = 0;
								

									for(var p = 0; p < json_value.length; p++){
										
									
										if(prevItem != json_value[p]['ItemName']){

											if(!first_row){

												Str += "<tr style='background-color:'>" +
													"<td><b>Total<b></td>" +
													"<td colspan='5'><b>"+ prevItem  +"</b></td>" +
													"<td style='text-align: right' ><b>"+ onhand +"</b></td>" +
													"<td></td>" +
													"<td  style='text-align: right'><b>"+ accounting.formatNumber(asset, 2, ",")  +"</b></td>" +
													"<td></td>" +
													"</tr>";

												g_t_amount	+= parseFloat(asset);
												g_t_onhand	+= parseFloat(onhand);

												Str += "<tr style='background-color:'>" +
													"<td style='text-align: center' colspan='10'></td>" +
													"</tr>";   
													
													t_hand += json_value[p]['OnHand'];
													t_tot += json_value[p]['AssetsValue'];
														
										
											}

											Str += "<tr style='background-color:'>" +
												"<td colspan='5'><b>"+json_value[p]['ItemName']+"</b></td>" +
												"<td style='text-align: right' ><b>"+ onhand +"</b></td>" +
												"<td></td>" +
												"<td></td>" +
												"<td></td>" +
												"</tr>";

										}


										
											
										Str += "<tr style='background-color:'>" +
											"<td>"+ json_value[p]['Type']  +"</td>" +
											"<td>"+ json_value[p]['Date'] +"</td>" +
											"<td>"+ json_value[p]['Name']  +"</td>" +
											"<td>"+ json_value[p]['Number']  +"</td>" +
											"<td>"+ json_value[p]['ConvertedQty'] +"</td>" +
											"<td  style='text-align: right'>"+ accounting.formatNumber(json_value[p]['ForeignTotal'], 2, ",")  +"</td>" +
											"<td style='text-align: right'>"+ json_value[p]['OnHand']  +"</td>" +
											"<td  style='text-align: right'>"+  accounting.formatNumber(json_value[p]['AvgCost'], 2, ",")  +"</td>" +
											"<td  style='text-align: right'>"+  accounting.formatNumber(json_value[p]['AssetsValue'], 2, ",")  +"</td>" +
											"<td> <form action="+baseurl+" method='post' target='_blank'><input type='hidden' name='view_report' value='view_report'><input type='hidden' name='dates' value='All' ><input type='hidden' name='from' value='1900-01-01' ><input type='hidden' name='to' value="+ dateto +" ><input type='hidden' name='type' value="+ json_value[p]['Type']  +" ><input type='hidden' name='id' value="+ json_value[p]['Number']  +" ><input type='hidden' name='serialNo' value="+ json_value[p]['Number']  +" ><button  type='submit' class='btn btn-link fa fa-hand-o-up'></button></form></td>" +
											"</tr>";

										prevItem = json_value[p]['ItemName'];
										first_row  = false;
										onhand = json_value[p]['OnHand'];
										asset = json_value[p]['AssetsValue'];
											
									}

									if(prevItem!=''){

										Str += "<tr style='background-color:'>" +
										"<td><b>Total<b></td>" +
										"<td colspan='5'><b>"+ prevItem  +"</b></td>" +
										"<td style='text-align: right' ><b>"+ onhand +"</b></td>" +
										"<td></td>" +
										"<td  style='text-align: right'><b>"+ accounting.formatNumber(asset, 2, ",")  +"</b></td>" +
										"<td></td>" +
										"</tr>";

										g_t_amount	+= parseFloat(asset);
										g_t_onhand	+= parseFloat(onhand);

										Str += "<tr style='background-color:'>" +
											"<td style='text-align: center' colspan='10'></td>" +
											"</tr>";  
																		
										t_hand += onhand;
										t_tot += asset;
														
									}

									Str += "<tr style='background-color:'>" +
										"<td colspan='5'></td>" +
										"<th >Total</th>" +
										"<th style='text-align: right;'><b>"+ accounting.formatNumber(g_t_onhand, 2, ",")  +"</b></th>" +
										"<th style='text-align: right;'> </th>" +
										"<th style='text-align: right;'><b>"+ accounting.formatNumber(g_t_amount, 2, ",")  +"</b> </th>" +
										"<td></td>" +
										"</tr>";
												

									

								}

								$('#table_report').append(Str);

							}

						});
                      
                  	}
                  
                </script>

<div id="notificationModal_2" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Notification</h4>
            </div>
            <div class="modal-body" id="" style="text-align: center;">
                <p>Your last postion date is <?php   echo $this->lastpostingDate[0]->date;?>. Therefore your Report Generate to till <?php echo $this->lastpostingDate[0]->date;?>. Do you want consider after posting date transactions? </p>
            </div>
            <div class="modal-footer">
                <center>
                    <button onclick="$('#show_given_date_data').val('T');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-success">OK</button>
                    <button onclick="$('#show_given_date_data').val('F');$('#view_report').trigger('click');" data-dismiss="modal" class="btn btn-danger">NO</button>
                </center>
            </div>
        </div>

    </div>
</div>
