<?php if ($show == "list") {?>

	<table aria-describedby="my_data_table_info" role="grid" id="my_data_table" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">
		
		<thead style="background-color: white;">
			<tr role="row"><th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 169px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting_asc">Serial No</th>
				<th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Name</th>
				<th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Total Value</th>
				<th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Select</th>
				<th hidden></th>
			</tr>
		</thead>

		<tbody>
			<?php
				$i = 0;
				foreach ($result as $row) {
					$id2 = $row->id;
					$id3 = $this->db->escape($row->serialNo);

					$show4 = $this->db->query("SELECT * FROM appgrn WHERE serialNo=$id3 AND app='T'")->result();
					if(count($show4)>0){
					$show3 = $this->db->query("SELECT itemReceipt FROM grnsave1 WHERE id=$id2")->result();
					$show2 = $this->db->query("SELECT SUM(`2_qty`) total2 FROM grnsave3 WHERE id=$id2")->result();
					$show = $this->db->query("SELECT grnID,SUM(qty) AS totalqty FROM grn_to_grn_rtn WHERE grnID=$id3")->result();
					if (($show2[0]->total2 - $show[0]->totalqty) > 0 && $show3[0]->itemReceipt!="1") {
			?>
				<tr id="row<?php echo $i; ?>">
					<td ><?php echo $row->serialNo; ?></td>
					<td><?php echo $row->cusName; ?></td>
					<td  style="text-align:right"><?php
						$realcost = 0;
						echo number_format($row->totalAmount4, 2);
					?>
					</td>
					<td><button type="button" onclick="loadGRNData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button></td>
					<td hidden><input type='hidden' value='<?php echo $row->serialNo; ?>' id='serialno<?php echo $row->id; ?>' name='serialno<?php echo $row->id; ?>' /></td>
				</tr>
			<?php
						$i++;
					}}
				}
			?>
		</tbody>

	</table>

<?php } ?>

<!--<input type="hidden" value="<?php /*echo count($tblItems); */?>"  class="form-control"  name="rowCount" id="rowCount" >-->

<?php if ($show == "grn3") { ?>

	<div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">

		<div class=" panel panel-body well m-0">

			<div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">

				<table id="my_data_table_33" name="my_data_table_3invoice" class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;margin-bottom:10px;">
				
					<thead style="background-color: white; " class="form-group-sm">

						<tr>

							<th style="width:225px !important">Item Code</th>
							<th style="width:225px !important">Description</th>
							<th style="width:75px !important">OnHand</th>
							<th style="width:75px !important">Qty</th>
							<th style="width:100px !important">Rate</th>
							<th style="width:125px !important">Amount</th>

							<th style="width:60px !important" <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Dis %&nbsp; <?php
									} else {
										echo htmlentities($cusHList[0]->discounttitle) . " %";
									}
								?>
							</th>

							<th style="width:70px !important"  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
								} else {
									echo htmlentities($cusHList[0]->discounttitle);
								}
								?>
							</th>
							
							<th style="width:125px !important">Total</th>

							<th style="width:125px !important" <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
								} else {
									echo htmlentities($cusHList[0]->classtitle);
								}
								?>
							</th>

							<th style="width:125px !important" <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
								} else {
									echo htmlentities($cusHList[0]->sitetitle);
								}
								?>
							</th>

							<th style="width:85px !important" <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php
								} else {
									echo htmlentities($cusHList[0]->unittitle);
								}
								?>
							</th>

							<th style="width:38px !important"></th>

							<th style="width:225px !important" hidden=""></th>
							<th style="width:225px !important" hidden=""></th>
							<th style="width:225px !important" hidden=""></th>
							<th style="width:225px !important" hidden=""></th>

						<?php if($this->serialTracking){?>

							<th style="width:38px !important">SN</th>

						<?php } ?>

						</tr>

					</thead>

					<tbody >

						<?php
							//                    print_r($tblItems);
							$numInvoice = $tblItems['numRow'];
							$item = $itemCmbData['rowCount'];
							$site_sel = '';
							$qtyy = 0;
							$amount0 = 0;
							$tot0 = 0;
							$disc0 = 0;
							$vat0 = 0;
							$amount2 = 0;
							$z = 0;
							$v = 0;
							for ($i = 0; $i < $numInvoice; $i++) {
								//                            echo $tblItems[$i]->up;
								$subTot = 0;
								$totAm = 0;
								$total = 0;
								$vat2 = 0;
								$nbt2 = 0;
								$id3 = $this->db->escape($tblItems['res'][$i]->up);
								$show = $this->db->query("SELECT SUM(`qty`) total2 FROM grn_to_grn_rtn WHERE grnup = $id3")->result();
								$rate = $tblItems['res'][$i]->rate_3;
								$qty = (float) $tblItems['res'][$i]->qty_2 - $show[0]->total2;
								$realamount1 = $rate * $qty;
								$amount = $rate * $qty;
								$amount0+=$tblItems['res'][$i]->amount_4;
								$amount2+=$amount;
								$qtyy += $qty;
								$disc0+=($tblItems['res'][$i]->dis_rate_5 * $realamount1) / 100;
								$totAm = $tot;
								$total = $amount2 - $disc0;
								$nbt2 = $tblFooter[0]->cmb2;
								$nbt2 = ($total * $nbt2 ) / 100;
								$subTot = $total + $nbt2;
								$vat2 = $tblFooter[0]->cmb1;
								$vat2 = ($vat2 * $subTot ) / 100;
								$total2 = $subTot + $vat2;
								$serialized =   "";
								if($qty<>0){
						?>

							<tr>

								<td id="itemCode_td<?php echo $i; ?>" >
									<select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>"  style="width:100%;height:30px;" onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
										<option></option>
										<?php for ($j = 0; $j < $item; $j++) { ?>
										<option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php
										if ($tblItems['res'][$i]->item == $itemCmbData[$j]['value']) {
											$serialized =   $itemCmbData[$j]['serialized'];
											echo'selected';
										}else{echo 'disabled';}
										?>><?php echo $itemCmbData[$j]['text']; ?></option>
										<?PHP } ?>
									</select>
								</td>
								
								<td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="width:100%;height:30px;"  ><?PHP echo $tblItems['res'][$i]->des_1 ?></textarea>  </td>
								
								<td id="onHand_td<?php echo $i; ?>" >
									<?php if ($i == 0) { ?>
										<input id="onHand_input<?php echo $i; ?>" value="<?PHP echo number_format($tblItems['res'][$i]->onhand, '0', '.', ','); ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="width:100%;height:30px;" type="text" />
									<?php } else { ?>
										<input id="onHand_input<?php echo $i; ?>" value="<?PHP echo number_format($tblItems['res'][$i]->onhand, '0', '.', ','); ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="width:100%;height:30px;" type="text"/>
									<?php } ?>
								</td>
								
								<td id="qty_td<?php echo $i; ?>"> <input value="<?PHP echo $qty; ?>" max="<?PHP echo $qty; ?>" min="0" type="number" step="any" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width:100%;height:30px;" onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"></td>
								
								<td id="rate_td<?php echo $i; ?>"><input value="<?PHP echo number_format($rate, '2', '.', ','); ?>" type="text" step="any" class="form-control-sm" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width:100%;height:30px;" onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"  onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')" ></td>
								
								<td id="amout_td<?php echo $i; ?>"><input value="<?PHP echo number_format($realamount1, '2', '.', ','); ?>" type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width:100%;height:30px;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate('<?php echo $i; ?>')"  ></td>
								
								<td  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?> id="disRate_td<?php echo $i; ?>"> <input value="<?PHP echo $tblItems['res'][$i]->dis_rate_5; ?>" type="number" step="any" class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width:100%;height:30px;" onchange="calculateDiscount('<?php echo $i; ?>')"  ></td>
								
								<td  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?> id="discount_t<?php echo $i; ?>"><input value="<?PHP echo number_format(($tblItems['res'][$i]->dis_rate_5 * $realamount1) / 100, '2', '.', ','); ?>" type="text" class="form-control-sm" name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width:100%;height:30px;" onblur="discountTo_calcTotal('<?php echo $i; ?>')" onkeypress="return AllowNumericOnly(event)" readonly></td>
								
								<td id="totAmout_t<?php echo $i; ?>"><input value="<?PHP echo number_format($realamount1 - (($tblItems['res'][$i]->dis_rate_5 * $realamount1) / 100), '2', '.', ','); ?>" type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" style="width:100%;height:30px;"  readonly></td>
								
								<td  <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?> id="class_td<?php echo $i; ?>" >
									<select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width:100%;height:30px;" >
										<option></option>
										<?PHP
										foreach ($classList as $row) {
											?>
											<option value="<?PHP echo $row->className ?>"<?PHP
											if ($tblItems['res'][$i]->class_13 == $row->className) {
											echo 'SELECTED';
											}
											?>><?PHP echo $row->className ?></option>
											<?PHP
										}
										?>
									</select>
								</td>
									
								<td  <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?> id="site_td<?php echo $i; ?>" >
									<select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width:100%;height:30px;" ><option>
										<?PHP
										foreach ($siteList as $row) {
											?>
											<option value="<?PHP echo $row->siteName ?>"<?PHP
											if ($tblItems['res'][$i]->site_16 == $row->siteName) {
											echo 'SELECTED';
											}
											?>><?PHP echo $row->siteName ?></option>
											<?PHP
										}
										?>
										</option> 
									</select>
								</td>
									
								<td  <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?> id="unit_td<?php echo $i; ?>" >
									<select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width:100%;height:30px;" >
										<option></option>
										<?PHP
										foreach ($unitList as $row) {
											?>
											<option value="<?PHP echo $row->unitName ?>" <?PHP
											if ($tblItems['res'][$i]->unit_15 == $row->unitName) {
											echo 'SELECTED';
											}
											?>><?PHP echo $row->unitName ?></option>
											<?PHP
										}
										?>
									</select>
								</td>
									
								<td class="text-blue text-center">
									<button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button>
								</td>
									
								<td hidden="" id="itm_type_td<?php echo $i; ?>"><input value="<?php echo $tblItems['res'][$i]->type; ?>"  hidden="" type="text" class="form-control-sm" name="itm_type_txt<?php echo $i; ?>" id="itm_type_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>
									
								<td hidden="" id="itm_orderpoint_td<?php echo $i; ?>"><input hidden="" type="text" class="form-control-sm" name="itm_orderpoint_txt<?php echo $i; ?>" id="itm_orderpoint_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>
								
								<input type="hidden" name="grnUp<?php echo $i; ?>" value="<?php echo $tblItems['res'][$i]->up; ?>">
								<input type="hidden" name="grnID<?php echo $i; ?>" value="<?php echo $tblItems['res'][$i]->serialNo; ?>">
								<input type="hidden" name="grnSerial<?php echo $i; ?>" value="<?php echo $tblItems['res'][$i]->serialNo; ?>">

								<?php if($this->serialTracking){?>
									<td>
										<button onclick="selectSerial('<?php echo $i; ?>');" type="button" name="serial_add<?php echo $i;?>"  id="serial_add<?php echo $i;?>" class="btn btn-info btn-flat"><i class="fa fa-plus"></i></button>
										<input type="hidden" name="serial_list<?php echo $i;?>" id="serial_list<?php echo $i;?>" />
										<input type="hidden" name="serialized_<?php echo $i;?>" id="serialized_<?php echo $i;?>" value="<?php echo $serialized;?>"/>
									</td>
								<?php } ?>

							</tr>
								
						<?php
									$v++;
								}
							}
						?> 
							
					</tbody> 

					<tfoot class="no-padding">

						<tr style="">

							<td colspan="3" style="padding-top : 25px !important;">
								<p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
							</td>

							<td  class="text-center" style="padding-top : 7px !important;">
								<label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty
								&nbsp;</label>

								<input type="text" class="form-control" readonly="" style="text-align:center"
									name="qty" id="qty" value="<?php echo $qtyy;?>">
								<?php echo form_error('qty'); ?>
							</td>

							<td></td>

							<td class="text-center" style="padding-top : 7px !important;">
								<label for="amount" class=" ">Amount&nbsp;</label>
								<input type="text" style="text-align: right" readonly="" class="form-control"
									name="amount" id="amount" value="<?php echo number_format($amount2, '2', '.', ',');?>">
								<?php echo form_error('amount'); ?>
							</td>

							<td></td>

							<td class="text-center" style="padding-top : 7px !important;">
								<label for="discount" class=" ">Discount&nbsp;</label>
								<!--<div class="col-sm-8">-->
								<input type="text" class="form-control" readonly="" name="discount"
									id="discount" style="text-align: right" value="<?php echo number_format($disc0, '2', '.', ',');?>">
								<?php echo form_error('discount'); ?>
								<!--</div>-->
							</td>

							<td class="text-center" style="padding-top : 7px !important;">
								<label for="totAmount" class="">Total Amount&nbsp;</label>
								<!--<div class="col-sm-8">-->
								<input type="text" class="form-control" readonly="" style="text-align: right;"
								value="<?php echo number_format($total, 2);?>" name="totAmount" id="totAmount">
								<?php echo form_error('other1'); ?>
								<!--</div>-->
							</td>

						</tr>

					</tfoot>
				
				</table>
				
			</div>

			<input type="hidden" name="rowCount_loadGRN" value="<?php echo ($numInvoice ); ?>">
			<input type="hidden" name="loadGRN" value="loadGRN">

		</div>

	</div>

	<!-- footer card -->
	<div class="box col-sm-12" style="border:none;padding: 0;" >

		<!-- footer input fields -->
		<div class="row " style="padding: 10px 55px;">
			
			<div class="col-sm-6">
			
				<div class="row">

					<div class="col-sm-3 ">
						<div class="form-group-sm">
							<label for="currency2" id="currency2" class=" ">Ex.Rate&nbsp;  </label>
							<div class="input-group">
								<input type="text" class="form-control" readonly="" style="text-align:right" name="rate" id="rate"  aria-describedby="sizing-addon1" value="<?php echo number_format(1, '2', '.', ','); ?>">
								<span class="input-group-addon" id="currency1"><?php echo 'LKR' ?></span>
								<input type="hidden" name="currency" id="currency" value="<?php echo 'LKR' ?>">
								<?php echo form_error('ex_rate'); ?>
							</div>
						</div>
					</div>

					<div class="col-sm-6">
						<div class="form-group-sm">
							<label for="cmbAccount" class="">Account &nbsp; </label>
							<select name="cmbAccount"  id="cmbAccount" class="form-control" >
								<?php
								$item = $accountCmbData['rowCount'];
								for ($j = 0; $j < $item; $j++) {
								?>
								<option value="<?php echo $accountCmbData[$j]['value']; ?>"<?PHP if($accountCmbData[$j]['value'] == $tblMid[0]->acc){
									echo 'selected';}?>><?php echo $accountCmbData[$j]['text']; ?></option>
									<?php
								}
								?>
							</select>
							<?php echo form_error('nbt'); ?>
						</div>
					</div>

				</div>

				<div class="row">

					<div class="col-sm-9">
						<div class="form-group-sm">
							<label for="memo" class="">Memo&nbsp;</label>
							<textarea  class="form-control" name="memo" id="memo"><?php echo $tblHeader[0]->memo; ?></textarea>
							<?php echo form_error('memo'); ?>
						</div>
					</div>

				</div>

			</div>
			
			<div class="col-sm-6">

				<div class="row">

					<!--<fieldset>-->
					<div class="col-sm-2 col-sm-offset-4 noPadd">

						<div class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>" style="">
							<label for="nbt" class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
								} else {
								echo htmlentities($cusHList[0]->nbttitle);
								}
								?> % &nbsp; </label>
							<select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
								<option></option>
								<!-- <option>Add New</option> -->
								<?php
								foreach ($tx_nbt as $nbt) {
									?>
									<option value="<?php echo $nbt->rate; ?>"<?php
									if ($tblFooter[0]->cmb2 == $nbt->rate) {
									echo 'selected';
									}
									?>><?php echo $nbt->rate; ?></option>
									<?php
								}
								?>
							</select>
							<?php echo form_error('nbt'); ?>
						</div>

						<div class="form-group-sm  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>" style="">
							<label for="vat" class=""><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
								} else {
								echo htmlentities($cusHList[0]->vattitle);
								}
								?> %&nbsp; </label>

							<select name="vat" id="vat" class="form-control" onchange="calculateVat()">
								<option></option>
								<!-- <option>Add New</option> -->
								<?php
								foreach ($tx__vat as $vat) {
									?>
									<option value="<?php echo $vat->rate; ?>"<?php
									if ($tblFooter[0]->cmb1 == $vat->rate) {
									echo 'selected';
									}
									?>><?php echo $vat->rate; ?></option>
									<?php
								}
								?>
							</select>
							<?php echo form_error('vat'); ?>
						</div>

					</div>

					<div class="col-sm-2 noPadd">

						<div class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>" style=";">
							<label for="txtNbt" class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
							} else {
							echo htmlentities($cusHList[0]->nbttitle);
							}
							?></label>

							<input type="text" class="form-control"  name="txtNbt" id="txtNbt" value="<?php echo number_format($nbt2, '2', '.', ',');?>" onchange="totalNBT()" style="text-align: right" >
							<?php echo form_error('txtNbt'); ?>

						</div>

						<div class="form-group-sm <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>" style="">
							<label for="txtVat" class=" "><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
							} else {
							echo htmlentities($cusHList[0]->vattitle);
							}
							?></label>

							<input type="text" class="form-control" value="<?php echo number_format($vat2, '2', '.', ','); //echo $get_invoice4_footer[0]->taxAmount;                     ?>" name="txtVat" id="txtVat"  style="text-align: right">
							<?php echo form_error('txtVat'); ?>

						</div>
						
					</div>

					<div class="col-sm-4 noPadd p-0 ">
						<div class="form-group-sm">
							<label for="subTot" class=" ">Sub Total&nbsp;</label>

							<input readonly type="text" class="form-control" value="<?php echo number_format($subTot, 2); //echo $get_invoice4_footer[0]->subTotal;                     ?>" style="text-align: right" name="subTot" id="subTot" >
							<?php echo form_error('subTot'); ?>

						</div>
						<div class="form-group-sm">
							<label for="txtTot" class="-sm">Total&nbsp;</label>

							<input readonly type="text" class="form-control" readonly="" value="<?php echo number_format($total2, 2); //echo $get_invoice4_footer[0]->totalAmount;                      ?>"  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
							<?php echo form_error('txtTot'); ?>

						</div>
					</div>
				
				</div>
				
			</div>
							
		</div>
		
	</div>

	<div class="box-footer col-sm-12" style="padding-top:0;padding-right:15px;" >

		<input type='hidden' id='cmp_Name' name='cmp_Name' value=''>

		<div class="col-sm-6 btn-toolbar" ></div>

		<div class="col-sm-6 btn-toolbar" >
			<!-- <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button> -->
			<button type="reset" onclick="refreshPage();" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
			<button type="submit" value="print_preview" name="print_preview" class="btn btn-default pull-right dropdown-toggle " style="margin-left: 23px;"><i class="fa fa-print" style="position: static"></i>Save & Print</button>
			<button type="submit" value="sv_c" name="save_close" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close</button>
			<button type="submit"  value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>
		</div>

	</div>

<?php } ?>

<?php if ($show == "header") { ?>

	<div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">

		<input type="hidden" value="Invoice"  name="format" id="format" >

		<div class="" >

			<div class="">

				<div class="row" style="padding: 0 15px 0 15px;">
						
					<div class="col-sm-4">
						<div class="form-group-sm ">
							<label for="venName" class=" ">Vendor Name&nbsp; <span style="color:red;" >*</span>  </label>

							<select  name="venName"   id="venName" class="form-control selectize" onchange="addNewVender()" >
								<option></option>
								<option>Add New</option>
								<option>Advance Search</option>
								<?php
								foreach ($venderList as $venders) {
									?>
									<option  value="<?php echo $venders->venderName; ?>"<?php
									if ($tblHeader[0]->cusName == $venders->venderName) {
									echo 'selected';
									}
									?>><?php echo $venders->venderName; ?></option>
									<?php
								}
								?>
							</select>
							<?php echo form_error('venName'); ?>

						</div>

					</div>

					<div class="col-sm-3">
						<div  class="<?php if ($cusHList[0]->class == "1") { ?>form-group-sm <?php } else { ?> hidden<?php } ?>">
							<label for="clz"
							class=" "><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
							} else {
							echo htmlentities($cusHList[0]->classtitle);
							}
							?></label>
							<select name="class" id="class" class="form-control"
								onchange="addNewClass()">
								<option></option>
								<option>Add New</option>
								<?php
								foreach ($classList as $clases) {
								?>

								<option
								value="<?php echo $clases->className; ?>" <?PHP
								if ($tblItems['res'][$i]->class_13 == $row->className) {
									echo 'SELECTED';
								}
								?>><?php echo $clases->className; ?></option>

								<?php
								}
								?>
							</select>
							<?php echo form_error('class'); ?>
						</div>
					</div>

					<div class="col-sm-3">
						<div class="form-group-sm  <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">
							<label for="site" class=""><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
							} else {
								echo htmlentities($cusHList[0]->sitetitle);
							}
							?><span style="color:red;" >*</span>  </label>

							<select name="site"  id="site" class="form-control" onchange="addNewSite();" >
								<option value="<?php echo $tblFooter[0]->footer_cmb; ?>"><?php echo htmlentities($tblFooter[0]->footer_cmb); ?></option>

								<?php foreach ($siteList as $sites) { ?>
								<option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
								<?php
								}
								?>
							</select>
							<?php echo form_error('site'); ?>

						</div>
					</div>

					<div class="col-sm-2 ">
						<div class="form-group-sm hide">
							<label for="loadSelect" class="col-sm-4 "> Load&nbsp;</label>
							<div class="col-sm-8">
								<select id="loadSelect" class="form-control">
									<option></option>
									<option data-toggle="modal" data-target="#Grn_popup" onclick="loadGRN();"> GRN</option>
								</select>
							</div>
						</div>
					</div>

					<div class="col-sm-1">
					</div>

					<div class="col-sm-3 row pull-right hide">
						<div class="form-group-sm hide">
							<label for="transFerTo" class="col-sm-6 ">Transfer To&nbsp;</label>
							<div class="col-sm-6">
								<select name="transFerTo"  id="transFerTo" class="form-control pull-right" onchange="transferPurchaseRequisition()">
								<option ></option>
								<option value="po">Sales Return</option>
								</select>
							</div>
						</div>
					</div>

				</div>

			</div>

		</div>

		<div class="row" style="padding: 0 15px 0 15px;">

			<div class="col-sm-4" >
				<div class="form-group-sm">
					<label for="add" class="">
					Address &nbsp;
					</label>
					<textarea id="address" name="address" class="form-control" placeholder="address" style="width: 100%; height: 84px;" ><?php echo $tblHeader[0]->Address; ?></textarea>
					<?php // echo form_error('address');        ?>
				</div>
			</div>

			<div class="col-sm-3  " >
				<div class="form-group-sm">
					<label for="deliverDestination" class="">
					Delivery Destination&nbsp;
					</label>

					<textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 100%; height: 84px;" ><?php echo $tblHeader[0]->Address; ?></textarea>
				</div>
			</div>

			<div class="col-sm-3" style="max-width:19%;">
				<div class="form-group-sm col-sm-12 ">
				</div>
			</div>

			<div class="col-sm-2 pull-right">

				<div class="pull-right">

					<div class="form-group-sm">
						<label for="serialno" class=" " style="text-align: left;"> RTN No&nbsp;<span style="color:red;" ></span></label>
						<div class="">
							<input type="text" class="form-control "style="text-align: right;;margin-bottom: 12px;" readonly=""  required value="<?php echo $serialNoRTN; ?>"  name="serialno" id="serialno" placeholder="">
						</div>
						<?php echo form_error('serialno'); ?>
					</div>

					<div class="form-group-sm">
						<label for="date" class=" "> Date &nbsp;<span style="color:red;" ></span></label>
						<div class="">
							<input type="text" class="form-control date-picker" readonly=""  data-date-format="yyyy-mm-dd" value="<?php echo date("Y-m-d"); ?>"  name="date" id="date" placeholder="">
						</div>
						<?php echo form_error('date'); ?>
					</div>

				</div>

			</div>
			
		</div>

		<div class="box-header with-border hidden">
			<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Add Header"><i class="fa fa-plus"></i></button>
			</div>
		</div>

		<div class="box-body p-0">

			<div class="<?php if ($cusHList[0]->orderBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="orderBy" class=" "><?php if ($cusHList[0]->orderBytitle == "") { ?>Order By&nbsp; <?php
				} else {
					echo htmlentities($cusHList[0]->orderBytitle);
				}
				?> </label>
				<select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy();
				checkPrintFormat()">
				<option></option>
				<option>Add New</option>
				<?php
				foreach ($orderBy as $row) {
					?>
					<option value="<?php echo $row->name; ?>"<?php
					if ($tblMid[0]->order_by == $row->name) {
					echo 'selected';
					}
					?>><?php echo $row->name; ?></option>
					<?php
				}
				?>
				</select>
				<?php echo form_error('orderBy'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->checkedBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="chackedBy" class=" "><?php if ($cusHList[0]->checkedBytitle == "") { ?>Checked By&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->checkedBytitle);
				}
				?> </label>
				<br>
				<select name="chackedBy"  id="chackedBy" class="form-control" onchange="addNewCheckBy()">
				<option></option>
				<option>Add New</option>
				<?php
				foreach ($cheakBy as $row) {
					?>
					<option value="<?php echo $row->name; ?>"<?php
					if ($tblMid[0]->checked_by == $row->name) {
					echo 'selected';
					}
					?>><?php echo $row->name; ?></option>
					<?php
				}
				?>
				</select>
				<?php echo form_error('chackedBy'); ?>

			</div>
			
			<div class="<?php if ($cusHList[0]->buyer == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="byer" class=" "><?php if ($cusHList[0]->buyertitle == "") { ?>Buyer&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->buyertitle);
				}
				?> </label>
				<select name="byer"  id="byer" class="form-control" onchange="addNewByear()">
				<option></option>
				<option>Add New</option>
				<?php
				foreach ($byer as $row) {
					?>
					<option value="<?php echo $row->name; ?>"<?php
					if ($tblMid[0]->buyer == $row->name) {
					echo 'selected';
					}
					?>><?php echo $row->name; ?></option>
					<?php
				}
				?>
				</select>
				<?php echo form_error('byer'); ?>
			</div>
			
			<div class="<?php if ($cusHList[0]->shipVia == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="shipVia" class=" "><?php if ($cusHList[0]->shipViatitle == "") { ?>Ship Via&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->shipViatitle);
				}
				?> </label>
				<select name="shipVia"  id="shipVia" class="form-control" onchange="addShipVia()">
				<option></option>
				<option>Add New</option>
				<?php
				foreach ($shipVia as $row) {
					?>
					<option value="<?php echo $row->name; ?>"<?php
					if ($tblMid[0]->ship_via == $row->name) {
					echo 'selected';
					}
					?>><?php echo $row->name; ?></option>
					<?php
				}
				?>
				</select>
				<?php echo form_error('shipVia'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->poNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="_pono" class=""><?php if ($cusHList[0]->poNotitle == "") { ?>PO No&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->poNotitle);
				}
				?></label>

				<input type="text" class="form-control" name="pono" id="pono" value="<?php echo $tblMid[0]->po_no ?>">
				<?php echo form_error('pono'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->other3 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="other3" class=" "><?php if ($cusHList[0]->other3title == "") { ?>Other 3&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->other3title);
				}
				?></label>
				<input type="text" class="form-control" name="other3" id="other3">
				<?php echo form_error('other3'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->expDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="_Expectdate" class=" "><?php if ($cusHList[0]->expDatetitle == "") { ?>Expected Date&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->expDatetitle);
				}
				?></label>
				<div class=" input-group w-100">
				<input type="text" class="form-control date-picker" value="<?php echo $tblMid[0]->expected; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">
				</div>
				<?php echo form_error('expectdate'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->jobNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="jobNo" class=" "><?php if ($cusHList[0]->jobNotitle == "") { ?>Job No&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->jobNotitle);
				}
				?></label>
				<select name="jobNo"  id="jobNo" class="form-control" onchange="addJobNo()">
				<option></option>
				<option>Add New</option>
				<?php foreach ($jobNo as $jobs) { ?>
					<option value="<?php echo $jobs->jobNo ?>"<?php
					if ($tblMid[0]->job_no == $jobs->jobNo) {
					echo 'selected';
					}
					?>><?php echo $jobs->jobNo ?></option>
					<?php
				}
				?>
				</select>
				<?php echo form_error('jobNo'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->attent == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="attent" class=" "><?php if ($cusHList[0]->attenttitle == "") { ?>Attent&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->attenttitle);
				}
				?></label>
				<input type="text" class="form-control" name="attent" id="attent" value="<?php echo $tblMid[0]->attent ?>">
				<?php echo form_error('attent'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->terms == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="terms" class=" "><?php if ($cusHList[0]->termstitle == "") { ?>Terms&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->termstitle);
				}
				?></label>
				<select name="terms"  id="terms" class="form-control" onchange="addTerms_mod_frm()">
				<option></option>
				<option>Add New</option>
				<?php
				foreach ($terms as $row) {
					?>
					<option value="<?php echo $row->terms; ?>"<?php
					if ($tblMid[0]->terms == $row->terms) {
					echo 'selected';
					}
					?>><?php echo $row->terms; ?></option>
					<?php
				}
				?>
				</select>
				<?php echo form_error('terms'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->dueDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="_duedate" class=""><?php if ($cusHList[0]->dueDatetitle == "") { ?>Due Date&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->dueDatetitle);
				}
				?></label>
				<div class=" input-group w-100">
				<input type="text" class="form-control date-picker" value="<?php echo $tblMid[0]->due_date; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">
				</div>
				<?php echo form_error('duedate'); ?>
			</div>

			<div class="form-group-sm col-sm-2">
				<label for="piinvoiceid" class=""> GRN No &nbsp;</label>
				<div class=" input-group w-100">
					<input type="text" class="form-control"  readonly   value="<?php echo $tblHeader[0]->serialNo; ?>" name="grnid" id="grnid" placeholder="">
				</div>
			</div>

			<div class="<?php if ($cusHList[0]->deliverTo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="deliverTo" class=""><?php if ($cusHList[0]->deliverTotitle == "") { ?>Deliver To&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->deliverTotitle);
				}
				?></label>
				<input type="text" class="form-control" name="deliverTo" id="deliverTo" >
				<?php echo form_error('deliverTo'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->fob == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="fob" class=" "><?php if ($cusHList[0]->fobtitle == "") { ?>FOB&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->fobtitle);
				}
				?></label>
				<input type="text" class="form-control" name="fob" id="fob" >
				<?php echo form_error('fob'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->other1 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="other1" class=" "><?php if ($cusHList[0]->other1title == "") { ?>Other 1&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->other1title);
				}
				?></label>
				<input type="text" class="form-control" name="other1" id="other1" value="<?php echo $tblMid[0]->other1 ?>">
				<?php echo form_error('other1'); ?>
			</div>

			<div class="<?php if ($cusHList[0]->other2 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
				<label for="_other2" class=" "><?php if ($cusHList[0]->other2title == "") { ?>Other 2&nbsp; <?php
				} else {
				echo htmlentities($cusHList[0]->other2title);
				}
				?></label>
				<input type="text" class="form-control" name="other2" id="other2" >
				<?php echo form_error('other2'); ?>
			</div>

		</div>

	</div>

<?php } ?>
              
<?php if ($show == "footer") { ?>

<?php } ?>
