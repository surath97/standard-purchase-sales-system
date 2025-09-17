<?php if ($show == "list") {

    ?>


    <table aria-describedby="my_data_table_info" role="grid" id="my_data_table" name="purches_requestion"
           class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">

        <thead style="background-color: white;">
        <tr role="row">
            <th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 169px;"
                colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting_asc">Serial No
            </th>
            <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1"
                aria-controls="my_data_table" tabindex="0" class="sorting">Name
            </th>
            <th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1"
                rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Total Value
            </th>

            <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1"
                aria-controls="my_data_table" tabindex="0" class="sorting">Select
            </th>
            <th hidden></th>
        </tr>
        </thead>
        <tbody>

        <?php $i = 0;

        foreach ($result as $row) {
            $id2 = $row->id;
            $id3 = $row->serialNo;
            $id2 = $this->db->escape((int)$id2);
            $id3 = $this->db->escape($id3);
            // $show=$this->db->query("SELECT `qtyToTransfered` FROM performainv3 WHERE qtyToTransfered>0 AND id='$id2'")->result();
            $show2 = $this->db->query("SELECT SUM(`2_qty`) total2 FROM invoice3 WHERE id=$id2")->result();
            $show = $this->db->query("SELECT inID,SUM(qty) AS totalqty FROM invoice_transfer_sr WHERE inID=$id3")->result();

            if (($show2[0]->total2 - $show[0]->totalqty) > 0) {
                ?>

                <tr id="row<?php echo $i; ?>">
                    <td><?php echo $row->serialNo; ?></td>
                    <td><?php echo $row->cusName; ?></td>
                    <td style="text-align:right"><?php $realcost = 0;echo number_format($row->totalAmount4, 2); ?></td>
                    <td>
                        <button type="button" onclick="loadInvoiceData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button>
                    </td>
                    <td hidden><input type='hidden' value='<?php echo $row->serialNo; ?>' id='serialno<?php echo $row->id; ?>' name='serialno<?php echo $row->id; ?>'/></td>
                </tr>

                <?php
                $i++;
            }
        } ?>
        </tbody>
    </table>

<?php } ?>

<?php if ($show == "grn3") {


    //echo print_r($get_invoice3_table[0]);?>
    <input type="hidden" value="<?php echo count($get_invoice3_table["res"]); ?>" class="form-control" name="rowCount"
           id="rowCount">
    
    <!-- grid card -->
    <div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">
        
        <div class=" panel panel-body well m-0">

            <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">
                <!--max-height: 300px; overflow-y: scroll;-->
                <table id="my_data_table_3srtn" name="my_data_table_3invoice"
                       class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;margin-bottom:10px;">
                    <thead style="background-color: white; " class="form-group-sm">
                        <tr>
                            <th style="width:225px !important">Item Code</th>
                            <th style="width:225px !important">Description</th>
                            <th hidden style="width:75px !important">OnHand</th>
                            <th style="width:75px !important">Qty</th>
                            <th style="width:125px !important">Rate</th>
                            <th style="width:125px !important">Amount</th>
                            <th style="width:60px !important" <?php //if($cusHList[0]->discount=="1"){ ?><?php //}else{?> <?php //}?>><?php //if($cusHList[0]->discounttitle==""){ ?>
                                Disc&nbsp;%&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>
                            <th style="width:70px !important" <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->discounttitle);
                                } ?></th>
                            <th style="width:125px !important">Total</th>
                            <th style="width:125px !important" <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->classtitle);
                                } ?></th>
                            <th style="width:125px !important"<?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->sitetitle);
                                } ?></th>
                            <th style="width:85px !important" <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->unittitle);
                                } ?></th>
                            <th  style="width:38px !important"></th>
                            <th hidden=""></th>
                            <!--<th>Action </th>-->
                            <th hidden=""></th>
                            <?php
                            if($this->serialTracking){?>
                                <th  style="width:38px !important">SN</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php
                        
                            $numInvoice = $get_invoice3_table['numRow'];
                            $item = $itemCmbData['rowCount'];
                            $site_sel = '';
                            $qtyy = 0;
                            $amount0 = 0;
                            $tot0 = 0;
                            $disc0 = 0;
                            $disc0All = 0;
                            $discrate = 0;

                            $amount2 = 0;
                            $z = 0;
                            $tot = 0;
                            //                    $nbt2=0;


                            for ($i = 0; $i < $numInvoice; $i++) {
                                $subTot = 0;
                                $totAm = 0;
                                $total = 0;
                                $vat2 = 0;
                                $nbt2 = 0;

                                $id3 = $this->db->escape($get_invoice3_table["res"][$i]->up);
                                $show = $this->db->query("SELECT SUM(`qty`) total2 FROM invoice_transfer_sr WHERE inup=$id3")->result();


                                $rate = $get_invoice3_table["res"][$i]->rate_3;
                                $qty = (double)$get_invoice3_table["res"][$i]->qty_2 - $show[0]->total2;
                                //print_r($qty);
                                $realamount1 = $rate * $qty;
                                $amount = $rate * $qty;
                                $amount0 += $get_invoice3_table["res"][$i]->amount_4;
                                $amount2 += $amount;
                                $qtyy += $qty;

                                $disc0 += ($get_invoice3_table["res"][$i]->dis_rate_5 * $realamount1) / 100;
                                $item_discount = ($get_invoice3_table["res"][$i]->dis_rate_5 * $realamount1) / 100 ;
                                //$totAm = $tot;
                                $total = $amount2 - $disc0;

                                $footer_discount = $get_invoice4_footer[0]->footer_discount_prsent;
                                $footer_discount_amount =   ($footer_discount*$total)/100;
                                $nbt = $get_invoice4_footer[0]->cmb2;
                                $nbt2 = (($total-$footer_discount_amount) * $nbt) / 100;

                                $subTot = $total + $nbt2;

                                $vat = $get_invoice4_footer[0]->cmb1;
                                $vat2 = ($vat * ($subTot-$footer_discount_amount)) / 100;

                                $total2 = $subTot + $vat2;
                                // echo $get_invoice3_table["res"][$i]->qtyToTransfered;
                                // echo $i;
                                // print_r($get_invoice3_table);
                                if ((double)$qty > 0) {
                                //             echo "IN";
                        ?>
                            <tr>

                                <!--  <input type="hidden" name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php echo $i; ?>"  style="width: 125px" value="<?php echo $get_invoice3_table["res"][$i]->item; ?>" />-->

                                <td id="itemCode2_td<?php echo $i; ?>"><select disabled
                                                                               name="itemCode2_se<?php echo $i; ?>"
                                                                               class="form-control-sm items"
                                                                               id="itemCode2_se<?php echo $i; ?>"
                                                                               style="width:100%;height:30px;"
                                                                               onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                        <!--onchange="getDataTblOtherDetails-->
                                        <option></option>

                                        <?php for ($j = 0; $j < $item; $j++) { ?>

                                            <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php
                                            if ($get_invoice3_table["res"][$i]->item == $itemCmbData[$j]['value']) {
                                                echo 'selected';
                                            }
                                            ?>><?php echo $itemCmbData[$j]['text']; ?></option>

                                        <?PHP } ?>

                                        <!--<option></option>-->


                                    </select>
                                </td>
                                <td hidden="" id="itemCode_td<?php echo $i; ?>"><select
                                        name="itemCode_se<?php echo $i; ?>" class="form-control-sm items"
                                        id="itemCode_se<?php echo $i; ?>" style="width:100%;height:30px;display:none;"
                                        onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                        <!--onchange="getDataTblOtherDetails-->
                                        <option></option>

                                        <?php $serialized=""; for ($j = 0; $j < $item; $j++) { ?>

                                            <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php
                                            if ($get_invoice3_table["res"][$i]->item == $itemCmbData[$j]['value']) {
                                                echo 'selected';
                                                $serialized=$itemCmbData[$j]['serialized'];
                                            }
                                            ?>><?php echo $itemCmbData[$j]['text']; ?></option>

                                        <?PHP } ?>

                                        <!--<option></option>-->


                                    </select>
                                </td>
                                <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>"
                                                                           name="desc_td<?php echo $i; ?>"
                                                                           class="form-control-sm" rows="1"
                                                                           placeholder=""
                                                                           style="width:100%;height:30px;font-size: 9"><?php echo $get_invoice3_table["res"][$i]->des_1; ?></textarea>
                                </td>
                                <td hidden id="onHand_td<?php echo $i; ?>">
                                    <input id="onHand_input<?php echo $i; ?>" readonly=""
                                           name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1"
                                           placeholder="" style="font-size: 9;width:100%;height:30px;text-align:center" type="text">
                                </td>
                                <td id="qty_td<?php echo $i; ?>"><input type="number" max="s"
                                                                        value="<?php echo (double)$qty; ?>" min="0.01" step="0.01"
                                                                        class="form-control-sm"
                                                                        name="qty_txt<?php echo $i; ?>"
                                                                        id="qty_txt<?php echo $i; ?>"
                                                                        style="width:100%;height:30px;text-align: center;"
                                                                        onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')">
                                </td>
                                <!--onblur="calcAmount('<?php // echo $i;
                                ?>')" calculations(no) -->
                                <td id="rate_td<?php echo $i; ?>"><input type="text"
                                                                         value="<?php echo number_format($rate, '2', '.', ','); ?>"
                                                                         min="0" step="0.01" class="form-control-sm"
                                                                         name="rate_txt<?php echo $i; ?>"
                                                                         id="rate_txt<?php echo $i; ?>"
                                                                         style="width:100%;height:30px;text-align: right;"
                                                                         onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"
                                                                         onblur="gridFieldFor_decimalPoint('rate_txt<?php echo $i; ?>')">
                                </td>
                                <!--onblur="calcAmount('<?php // echo $i;
                                ?>')" -->
                                <td id="amout_td<?php echo $i; ?>"><input type="text"
                                                                          value="<?php echo number_format($realamount1, '2', '.', ','); ?>"
                                                                          class="form-control-sm"
                                                                          name="amount_txt<?php echo $i; ?>"
                                                                          id="amount_txt<?php echo $i; ?>"
                                                                          style="width:100%;height:30px;text-align: right;"
                                                                          onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"
                                                                          onblur="gridFieldFor_decimalPoint('amount_txt<?php echo $i; ?>')">
                                </td>
                                <td <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="disRate_td<?php echo $i; ?>"><input type="text"
                                                                            value="<?php echo number_format($get_invoice3_table["res"][$i]->dis_rate_5, '2', '.', ','); ?>"
                                                                            min="0" step="0.01" class="form-control-sm"
                                                                            name="discountRate_txt<?php echo $i; ?>"
                                                                            id="discountRate_txt<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;text-align: right;"
                                                                            onchange="calculateDiscount('<?php echo $i; ?>')"
                                                                            onblur="gridFieldFor_decimalPoint('discountRate_txt<?php echo $i; ?>')">
                                </td>
                                <td <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="discount_t<?php echo $i; ?>"><input type="text"
                                                                            value="<?php echo number_format($item_discount, '2', '.', ','); ?>"
                                                                            class="form-control-sm"
                                                                            name="discount_td<?php echo $i; ?>"
                                                                            id="discount_td<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;text-align: right;"
                                                                            onblur="gridFieldFor_decimalPoint('discount_td<?php echo $i; ?>')">
                                </td>
                                <td id="totAmout_t<?php echo $i; ?>"><input type="text"
                                                                            value="<?php echo number_format($realamount1 - $item_discount, '2', '.', ','); ?>"
                                                                            class="form-control-sm"
                                                                            name="totAmout_td<?php echo $i; ?>"
                                                                            id="totAmout_td<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;text-align: right;"
                                                                            onblur="gridFieldFor_decimalPoint('totAmout_td<?php echo $i; ?>')">
                                </td>
                                <td <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>"
                                                                           class="form-control-sm ab"
                                                                           id="class_se<?php echo $i; ?>"
                                                                           style="width:100%;height:30px;">

                                        <option
                                            value="<?php echo htmlentities($get_invoice3_table["res"][$i]->class_13); ?>"><?php echo htmlentities($get_invoice3_table["res"][$i]->class_13); ?></option>
                                        <?PHP
                                        foreach ($classList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select></td>
                                <td <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>"
                                                                          class="form-control-sm ab"
                                                                          id="site_se<?php echo $i; ?>"
                                                                          style="width:100%;height:30px;">
                                        <option
                                            value="<?php echo htmlentities($get_invoice3_table["res"][$i]->site_16); ?>"><?php echo htmlentities($get_invoice3_table["res"][$i]->site_16); ?></option>
                                        <?PHP
                                        foreach ($siteList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select></td>
                                <td <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>"
                                                                          class="form-control-sm ab"
                                                                          id="unit_se<?php echo $i; ?>"
                                                                          style="width:100%;height:30px;">
                                        <option></option>
                                        <?PHP
                                        foreach ($unitList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->unitName ?>" <?php  if($get_invoice3_table["res"][$i]->unit_15==$row->unitName){echo 'selected';} ?>><?PHP echo $row->unitName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select></td>
                                <td class="text-blue text-right">
                                    <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')"><i
                                            class="fa fa-trash fa-lg"> </i></button><!--Row Delete button -->
                                </td>
                                <td hidden="" id="itm_type_td<?php echo $i; ?>"><input type="text"
                                                                                       value="<?php echo $get_invoice3_table["res"][$i]->type; ?>"
                                                                                       class="form-control-sm"
                                                                                       name="itm_type_txt<?php echo $i; ?>"
                                                                                       id="itm_type_txt<?php echo $i; ?>"
                                                                                       style="width:100%;height:30px;text-align: right;">
                                </td>
                                <td hidden="" id="up_td<?php echo $i; ?>"><input type="hidden"
                                                                                 value="<?php echo $get_invoice3_table["res"][$i]->up; ?>"
                                                                                 class="form-control-sm"
                                                                                 name="up<?php echo $i; ?>"
                                                                                 id="up<?php echo $i; ?>"
                                                                                 style="width:100%;height:30px;text-align: right;">
                                </td>


                                <?php
                                if($this->serialTracking){?>
                                    <td>
                                        <button onclick="selectSoldSerial('<?php echo $i; ?>');" type="button" name="serial_add<?php echo $i;?>"  id="serial_add<?php echo $i;?>" class="btn btn-info btn-flat"><i class="fa fa-plus"></i></button>
                                        <input type="hidden" name="serial_list<?php echo $i;?>" id="serial_list<?php echo $i;?>" value="<?php // echo $serialList;?>"/>
                                        <input type="hidden" name="serialized_<?php echo $i;?>" id="serialized_<?php echo $i;?>" value="<?php echo $serialized;?>"/>
                                    </td>
                                <?php } ?>


                            </tr>
                        <?php
                                }
                            }
                            $footer_discount_amount =   ($footer_discount*$total)/100;

                            $subTot1                    =  $total-$footer_discount_amount;
                            $subTot2                    =  $subTot-$footer_discount_amount;
                            $total2                     =  $total2-$footer_discount_amount;

                        ?> 
                    </tbody>
                    <tfoot class="no-padding">

                        <tr style="">

                            <td colspan="2" style="padding-top : 25px !important;">
                                <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                            </td>

                            <td hidden></td>

                            <td  class="text-center" style="padding-top : 7px !important;">
                                <label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align:center" name="qty" id="qty" value="<?php echo number_format($qtyy, '2', '.', ','); ?>">
                                <?php echo form_error('qty'); ?>
                                <!--</div>-->
                            </td>

                            <td></td>

                            <td class="text-center" style="padding-top : 7px !important;">
                                <label for="amount" class=" ">Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" style="text-align: right" readonly="" class="form-control" name="amount" id="amount" value="<?php echo number_format($amount2, '2', '.', ','); ?>">
                                <?php echo form_error('amount'); ?>
                                <!--</div>-->
                            </td>

                            <td></td>

                            <td class="text-center <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>" style="padding-top : 7px !important;">
                                <label for="discount" class=" "><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" name="discount" id="discount" style="text-align: right" value="<?php echo number_format($disc0, '2', '.', ','); ?>">
                                <?php echo form_error('discount'); ?>
                                <!--</div>-->
                            </td>

                            <td class="text-center" style="padding-top : 7px !important;">
                                <label for="totAmount" class="">Total Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align: right;" value="<?php echo number_format($total, 2);//echo $get_invoice4_footer[0]->totalAmount4; ?>" name="totAmount" id="totAmount" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </td>

                            <td colspan="4" class="text-right hidden" style="padding-top : 7px !important;">
                                <button type="button" value="addLines" id="addLines" name="addLines" style="margin-top:20px"
                                        class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add
                                    Lines
                                </button>
                            </td>

                        </tr>

                    </tfoot>
                </table>
            </div>

            <div class="col-sm-12 row hidden">
                <!-- <div class="col-sm-2 ">
                    <div class="form-group-sm col-sm-12">
                        <label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty
                            &nbsp;</label>
                        <input type="text" class="form-control" readonly=""
                               value="<?php echo number_format($qtyy, '2', '.', ','); ?>" style="text-align:center"
                               name="qty" id="qty">
                        <?php echo form_error('qty'); ?>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="amount" class=" ">Amount&nbsp;</label>
                        <input type="text" style="text-align: right" readonly=""
                               value="<?php echo number_format($amount2, '2', '.', ','); ?>" class="form-control"
                               name="amount" id="amount">
                        <?php echo form_error('amount'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12">
                        <label for="discount"
                               class=" "><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php } else {
                                echo htmlentities($cusHList[0]->discounttitle);
                            } ?> </label>
                        <input type="text" class="form-control" readonly="" name="discount"
                               value="<?php echo number_format($disc0, '2', '.', ','); ?>" id="discount"
                               style="text-align: right">
                        <?php echo form_error('discount'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12">
                        <label for="nbtTotal"
                               class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php } else {
                                echo htmlentities($cusHList[0]->nbttitle);
                            } ?> Total&nbsp;</label>
                        <input type="text" class="form-control" readonly="" style="text-align: right"
                               value="<?php echo number_format($nbt2, 2);// echo  number_format($get_invoice4_footer[0]->totalAmount1, '2', '.', ',');?>"
                               name="nbtTotal" id="nbtTotal" style="text-align: right">
                        <?php echo form_error('nbtTotal'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12 ">
                        <label for="vatAmount"
                               class=""><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php } else {
                                echo htmlentities($cusHList[0]->vattitle);
                            } ?> Amount&nbsp;</label>
                        <input type="text" class="form-control" readonly=""
                               value="<?php echo number_format($vat2, 2);//echo  number_format($get_invoice4_footer[0]->totalAmount3, '2', '.', ',');?>"
                               name="vatAmount" id="vatAmount" style="text-align: right">
                        <?php echo form_error('vatAmount'); ?>
                    </div>
                </div> -->
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="addLines" class="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>-->
                        <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- footer card -->
    <div class="box col-sm-12" style="border:none;padding: 0;" >

        <!-- footer input fields -->
        <div class="row " style="padding: 10px 55px;">
            
            <div class="col-sm-6">
            
                <div class="row">
            
                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="currency2" id="currency2" class=" ">Ex.Rate&nbsp;  </label>
                            <div class="input-group">
                                <input type="text" class="form-control" readonly="" style="text-align:right" name="rate" id="rate"  aria-describedby="sizing-addon1" value="<?php echo number_format($currencydata[0]->rate, '2', '.', ','); ?>">
                                <span class="input-group-addon" id="currency1"><?php echo $currencydata[0]->curanName; ?></span>
                                <input type="hidden" name="currency" id="currency" value="<?php echo $currencydata[0]->curanName; ?>">
                                <?php echo form_error('ex_rate'); ?>
                            </div>
                        </div>
                    </div>
                    <!--<div class="col-sm-2 ">

                        <div class="form-group-sm col-sm-12">
                            <label for="currency" class=" ">Currency &nbsp;</label>
                            <!--<div class="col-sm-8">--
                            <input type="text" class="form-control" readonly="" value="<?php echo $currencydata[0]->curanName; ?>"
                                name="currency" id="currency">
                            <?php echo form_error('currency'); ?>
                            <!--</div>--
                        </div>
                    </div>
                    <div class="col-sm-1">
                        <!--<div class="col-sm-2">--

                        <div class="form-group-sm col-sm-">
                            <label for="rate" class="">Rate&nbsp;</label>
                            <!--<div class="col-sm-8">--
                            <input type="text" class="form-control"
                                value="<?php echo number_format($currencydata[0]->rate, '2', '.', ','); ?>" name="rate"
                                id="rate">
                            <?php echo form_error('rate'); ?>
                            <!--</div>--
                        </div>
                    </div>-->
                    <div class="col-sm-6">
                        <div class="form-group-sm">
                            <label for="cmbAccount" class="">Account &nbsp; </label>
                            <!--<div class="col-sm-8">-->
                            <select name="cmbAccount" id="cmbAccount" class="form-control">
                                <?php
                                $item = $accountCmbData['rowCount'];
                                for ($j = 0; $j < $item; $j++) {
                                    ?>
                                    <option
                                        value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('nbt'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    <div class="col-sm-2 hidden">
                        <!--
                                        <div class="form-group-sm col-sm-12 <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                            <label for="site" class=""><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php } else {
                            echo htmlentities($cusHList[0]->sitetitle);
                        } ?><span style="color:red;" >*</span>  </label>

                                            <select name="site"  id="site" class="form-control" onchange="addNewSite();updateAllonHand();" >
                                                <option></option>  ;
                                                <option>Add New</option>
                                                <?php foreach ($siteList as $sites) { ?>
                                                    <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                                    <?php
                        }
                        ?>
                                            </select>
                                            <?php echo form_error('site'); ?>

                                        </div>
                        -->
                    </div>

                </div>

                <!-- <div class="col-sm-offset-1 col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="totAmount" class="">Total Amount&nbsp;</label>
                        <input readonly type="text" class="form-control" style="text-align: right;"
                            value="<?php echo number_format($total, 2);//echo $get_invoice4_footer[0]->totalAmount4; ?>"
                            name="totAmount" id="totAmount">
                        <?php echo form_error('other1'); ?>
                    </div>
                </div> -->

                <div class="row ">
                    <div class="col-sm-9">
                        <div class="form-group-sm ">
                            <label for="memo" class="">Memo&nbsp;</label>
                            <textarea class="form-control" name="memo" id="memo"
                                    style="width: 100%; height: 88px;" ><?php echo $get_invoice1_header[0]->memo; ?></textarea>
                            <?php echo form_error('memo'); ?>
                        </div>
                    </div>
                </div>

            </div>
                
            <div class="col-sm-6">

                <div class="row"> 

                    <div class="col-sm-2 col-sm-offset-3 noPadd">
                        <div class="form-group-sm">
                            <label for="discount_Prsent" class="">Discount %&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input class="form-control" value="<?php echo number_format($footer_discount,2);?>" name="discount_Prsent" id="discount_Prsent" onblur="calculate_footer_Discount_underPercentage()" style="text-align: right" type="text">
                            <!--</div>-->
                        </div>
                        <div
                            class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                            <label for="nbt"
                                class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->nbttitle);
                                } ?> % &nbsp; </label>
                            <!--<div class="col-sm-8">-->
                            <select name="nbt" id="nbt" class="form-control" onchange="calculateNbt()">
                                <option></option>
                                <!-- <option>Add New</option> -->

                                <?php
                                foreach ($tx_nbt as $nbt) {
                                    ?>
                                    <option value="<?php echo $nbt->rate; ?>" <?php if ($nbt->rate === $get_invoice4_footer[0]->cmb2) {
                                        echo 'selected';
                                    } ?>><?php echo $nbt->rate; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('nbt'); ?>
                            <!--</div>-->
                        </div>
                        <div
                            class="form-group-sm  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                            <label for="vat"
                                class=""><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->vattitle);
                                } ?> % </label>
                            <!--<div class="col-sm-8">-->
                            <select name="vat" id="vat" class="form-control" onchange="calculateVat()">
                                <option></option>
                                <!-- <option>Add New</option> -->
                                <?php
                                foreach ($tx__vat as $vat) {
                                    ?>
                                    <option value="<?php echo $vat->rate; ?>" <?php
                                    if ($get_invoice4_footer[0]->cmb1 == $vat->rate) {
                                        echo 'selected';
                                    }
                                    ?>><?php echo $vat->rate; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('vat'); ?>
                            <!--</div>-->
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="form-group-sm">
                            <label for="footer_Discount" class="">Discount&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input class="form-control" readonly="" value="<?php echo number_format($footer_discount_amount,2);?>" name="footer_Discount" id="footer_Discount" onchange="totalNBT()" style="text-align: right" type="text">
                            <!--</div>-->
                        </div>
                        <div
                            class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                            <label for="txtNbt"
                                class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->nbttitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" readonly name="txtNbt" id="txtNbt"
                                value="<?php echo number_format($nbt2,2);//echo $get_invoice4_footer[0]->taxAmount; ?>" onchange="totalNBT()"
                                style="text-align: right">
                            <?php echo form_error('txtNbt'); ?>
                            <!--</div>-->
                        </div>

                        <?php // echo '<pre>'; echo $get_invoice4_footer[0]->totalAmount3; exit();   ?>
                        <div
                            class="form-group-sm <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                            <label for="txtVat"
                                class=" "><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php } else {
                                    echo htmlentities($cusHList[0]->vattitle);
                                } ?></label>
                            <!--<div class="col-sm-8">-->
                            <input type="text" class="form-control" readonly
                                value="<?php echo number_format($vat2,2);//echo $get_invoice4_footer[0]->taxAmount; ?>" name="txtVat" id="txtVat"
                                style="text-align: right">
                            <?php echo form_error('txtVat'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="form-group-sm">
                            <label for="footer_Discount_Subtotal" class=" ">Sub Total&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input class="form-control" readonly="" value="<?php echo number_format($subTot1, 2);//echo $get_invoice4_footer[0]->subTotal; ?>" style="text-align: right" name="footer_Discount_Subtotal" id="footer_Discount_Subtotal" type="text">
                            <!--</div>-->
                        </div>
                        <div class="form-group-sm">
                            <label for="subTot" class=" ">Sub Total&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input readonly type="text" class="form-control"
                                value="<?php echo number_format($subTot2, 2);//echo $get_invoice4_footer[0]->subTotal; ?>"
                                style="text-align: right" name="subTot" id="subTot">
                            <?php echo form_error('subTot'); ?>
                            <!--</div>-->
                        </div>
                        <div class="form-group-sm">
                            <label for="txtTot" class="-sm">Total&nbsp;</label>
                            <!--<div class="col-sm-8">-->
                            <input readonly type="text" class="form-control" readonly=""
                                value="<?php echo number_format($total2, 2);//echo $get_invoice4_footer[0]->totalAmount; ?>"
                                style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot">
                            <?php echo form_error('txtTot'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                </div>

            </div>

        </div>


        <!-- footer buttons -->
        <div class="box-footer" style="padding-top:0;padding-right:15px;">

            <div class="col-sm-12 btn-toolbar" >
                <!--<div class="col-sm-6 btn-toolbar"></div>-->
                <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i
                        class="fa fa-eraser"></i> Reset
                </button>

                <?php // if ($savePremision) { ?>
                <button type="submit" value="sv_c" name="save_close" id="sv_c" class="btn btn-success pull-right  "><i
                        class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close
                </button>
                <button type="submit" value="sv_nw" name="save_new" id="sv_nw" class="btn btn-info pull-right  "><i
                        class="fa fa-arrow-circle-up" style="position: static"></i>Save & New
                </button>
                <button type="submit" value="print_preview" id="print_preview" name="print_preview" class="btn btn-default pull-right  "><i
                        class="fa fa-print" style="position: static"></i>Save & Print
                </button>
                <?php // } else {
                ?>
                <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                <?php // }
                ?>
                <!--</div>-->
            </div>

        </div>

    <div>


<?php } ?>

<?php if ($show == "header") { ?>

    <div class="">

        <input type="hidden" value="sales_return"  name="format" id="format" >
        <!-- header card -->
        <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">
                
            <!-- row 1 -->
            <div class="row" style="padding: 0 15px 0 15px;">

                <div class="col-sm-4">
                    <div class="form-group-sm">
                        <label for="venName" class=" ">Customer Name&nbsp;<span style="color:red;" >*</span>  </label>
                        <!--<div class="col-sm-8  ">-->
                        <select name="venName"  id="venName" required="" class="form-control selectize"  onchange="addNewVender()" >
                            <option></option>
                            <option value="AddNew">Add New</option>
                            <?php
                            foreach ($customerList as $list) {
                                ?>
                                <option  value="<?php echo $list->customer; ?>"<?php
                                if ($get_invoice1_header[0]->cusName == $list->customer) {
                                    echo 'selected';
                                }
                                ?>><?php echo $list->customer; ?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('venName'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="<?php if($cusHList[0]->class=="1"){ ?>form-group-sm <?php }else{?> hidden<?php }?>">
                        <label for="clz" class=" "><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
                        <!--<div class="col-sm-8">-->
                        <select name="class"  id="class" class="form-control" onchange="addNewClass()">
                            <option></option>
                            <option>Add New</option>
                            <?php
                            foreach ($classList as $clases) {
                                ?>

                                <option value="<?php echo $clases->className; ?>"<?php
                                if ($get_invoice1_header[0]->class == $clases->className) {
                                    echo 'selected';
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
                    <div class="form-group-sm <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>">

                        <label for="site" class=""><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><font color="red"><?php if($this->siteValidate==1){echo "*";}?></font></label>
                        <!--<div class="col-sm-8">-->
                        <select name="site"  id="site" class="form-control" onchange="addNewSite()" <?php if($this->siteValidate==1){echo " required";}?>>
                            <option></option>
                            <!--<option>Add New</option>-->
                            <?php if($_SESSION['session_user_data']['userAssignSite']>0){?>

                                <option disabled="true">Add New</option>
                            <?php }else{?>
                                <option>Add New</option>

                            <?php }?>
                            <?php foreach ($siteList as $sites) { ?>
                                <option value="<?php echo $sites->siteName ?>"<?php
                                if ($get_invoice4_footer[0]->footer_cmb == $sites->siteName) {
                                    echo 'selected';
                                }
                                ?>><?php echo $sites->siteName ?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('site'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <!--<div class="col-sm-3">-->
                <div class="col-sm-2 hide">

                    <!--									<button data-toggle="modal" data-target="#invoiceLoad" type="button" onclick="loadInvoice();" id="loadINV" name="loadINV" class="btn btn-sm bg-gray"><i class="fa fa-plus"></i> Load Invoice</button>-->
                    <div class="form-group-sm">
                        <label for="loadSelect" class=""> Load&nbsp;</label>
                        <div class="">
                            <select id="loadINV" class="form-control" name="loadINV" >
                                <option></option>
                                <option data-toggle="modal" data-target="#invoiceLoad" onclick="loadInvoice();">Invoice</option>
                                <!--                                               <option onclick="loadPI();">Proforma Invoice</option>-->
                                <!--                                                <option data-toggle="modal" data-target="#jobOrder" onclick="loadJobOrders();">Job Orders</option>
                                                                                <option data-toggle="modal" data-target="#piInvoice" onclick="loadPI();">Proforma Invoice</option> -->
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 row hide">
                    <div class="form-group-sm row">
                        <label for="Fac" class="col-sm-6 ">Cancel &nbsp;</label>

                        <div class="col-sm-6">
                            <input type="checkbox"  name="Close" id="Close" >
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 row pull-right hide">
                    <div class="form-group-sm">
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

            <!-- row 2 -->
            <div class="row" style="padding: 0 15px 0 15px;">

                <div class="col-sm-4">
                    <div class="form-group-sm">
                        <label for="add" class="">
                            Address &nbsp;
                        </label>
                        <!--<div class="col-sm-8">-->
                        <textarea id="address" name="address" class="form-control" placeholder="address" style="width:100%; height: 84px;" ><?php echo $get_invoice1_header[0]->Address; ?></textarea>
                        <?php // echo form_error('address'); ?>
                        <!--</div>-->
                    </div>
                </div>
                
                <div class="col-sm-3  ">
                    <div class="form-group-sm">
                        <label for="deliverDestination" class="">
                            Delivery Destination
                        </label>
                        <!--<div class="col-sm-8">-->
                        <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width:100%; height: 84px;" ><?php echo $get_invoice2_mid[0]->del_destination; ?></textarea>
                    </div>
                </div>

                <div class="col-sm-2 col-sm-offset-3">

                    <div class="">

                        <div class="form-group-sm ">
                            <label for="serialno" class=" " style="text-align: left;"> SRTN No&nbsp;<span style="color:red;" ></span></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class="">
                                <input type="text" readonly class="form-control " style="text-align: right;margin-bottom: 12px;" value="<?php echo $serialNo;?>"  name="serialno" id="serialno" placeholder="">
                            </div>
                            <?php echo form_error('serialno'); ?>
                            <!--</div>-->
                        </div>
                        <div class="form-group-sm ">
                            <label for="date" class=" " style="text-align: left;"> Date &nbsp;<span style="color:red;" ></span></label>
                            <!--<div class="col-sm-8 ">-->
                            <div class="">
                                <input type="date" class="form-control date-picker" data-date-format="yyyy-mm-dd" readonly value="<?php  echo date("Y-m-d"); //echo $get_invoice1_header[0]->date; ?>"  name="date" id="date" placeholder="" style="background-color: #FFFFFF;">
                            </div>
                            <?php echo form_error('date'); ?>
                        </div>

                    </div>

                </div>

            </div>

            <div class="box-header with-border hidden">
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Add Header"><i class="fa fa-minus"></i></button>
                </div>
            </div>

            <div class="box-body p-0">

                <?php //print_r($get_invoice2_mid);?>

                <div class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="orderBy" class=" "><?php if($cusHList[0]->orderBytitle==""){ ?>Order By <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
                    <!--<div class="col-sm-8">-->
                    <select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
                        <option></option>
                        <option>Add New</option>
                        <?php
                        foreach ($orderBy as $row) {
                            ?>

                            <option <?php if( $row->name==$get_invoice2_mid[0]->order_by){ ?> selected="" <?php }?>  value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                            <?php
                        }
                        ?>
                    </select>

                    <?php echo form_error('orderBy'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->checkedBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="chackedBy" class=" "><?php if($cusHList[0]->checkedBytitle==""){ ?>Checked By <?php }else{ echo htmlentities($cusHList[0]->checkedBytitle); }?> </label>
                    <br>
                    <select name="chackedBy"  id="chackedBy" class="form-control" onchange="addNewCheckBy()">
                        <option></option>
                        <option>Add New</option>
                        <?php
                        foreach ($cheakBy as $row) {
                            ?>

                            <option <?php if( $row->name==$get_invoice2_mid[0]->checked_by){ ?> selected="" <?php }?> value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                            <?php
                        }
                        ?>
                    </select>
                    <?php echo form_error('chackedBy'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->buyer=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="byer" class=" "><?php if($cusHList[0]->buyertitle==""){ ?>Buyer<?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
                    <!--<div class="col-sm-8">-->
                    <select name="byer"  id="byer" class="form-control" onchange="addNewByear()">
                        <option></option>
                        <option>Add New</option>
                        <?php
                        foreach ($byer as $row) {
                            ?>

                            <option <?php if( $row->cusInitial==$get_invoice2_mid[0]->buyer){ ?> selected="" <?php }?> value="<?php echo $row->cusInitial; ?>"><?php echo $row->cusName; ?></option>

                            <?php
                        }
                        ?>
                    </select>
                    <?php echo form_error('byer'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->shipVia=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="shipVia" class=" "><?php if($cusHList[0]->shipViatitle==""){ ?>Ship Via&nbsp; <?php }else{ echo htmlentities($cusHList[0]->shipViatitle); }?> </label>
                    <!--<div class="col-sm-8">-->
                    <select name="shipVia"  id="shipVia" class="form-control" onchange="addShipVia()">
                        <option></option>
                        <option>Add New</option>
                        <?php
                        foreach ($shipVia as $row) {
                            ?>

                            <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                            <?php
                        }
                        ?>
                    </select>
                    <?php echo form_error('shipVia'); ?>
                    <!--</div>-->
                </div>
                <!--</div>-->
                <div class="<?php if($cusHList[0]->poNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="_pono" class=""><?php if($cusHList[0]->poNotitle==""){ ?>PO No&nbsp; <?php }else{ echo htmlentities($cusHList[0]->poNotitle); }?></label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" name="pono" id="pono" value="<?php echo $get_invoice2_mid[0]->po_no;?>">
                    <?php echo form_error('pono'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="other3" class=" "><?php if($cusHList[0]->other3title==""){ ?>Other 3&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" name="other3" id="other3" value="<?php echo $get_invoice2_mid[0]->other3;?>">
                    <?php echo form_error('other3'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="_Expectdate" class=" "><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                    <!--<div class="col-sm-8 ">-->
                    <div class=" input-group w-100">
                        <input type="text" class="form-control date-picker" value="<?php echo $get_invoice2_mid[0]->expected; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                    </div>
                    <?php echo form_error('expectdate'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="jobNo" class=" "><?php if($cusHList[0]->jobNotitle==""){ ?>Job No&nbsp; <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>
                    <!--<div class="col-sm-8">-->
                    <select name="jobNo"  id="jobNo" class="form-control" onchange="addJobNo()">
                        <option></option>
                        <option>Add New</option>
                        <?php foreach ($jobNo as $jobs) { ?>
                            <option value="<?php echo $jobs->jobNo ?>"><?php echo $jobs->jobNo ?></option>
                            <?php
                        }
                        ?>
                    </select>
                    <?php echo form_error('jobNo'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->attent=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="attent" class=" "><?php if($cusHList[0]->attenttitle==""){ ?>Attent&nbsp; <?php }else{ echo htmlentities($cusHList[0]->attenttitle); }?></label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->attent;?>" name="attent" id="attent">
                    <?php echo form_error('attent'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="terms" class=" "><?php if($cusHList[0]->termstitle==""){ ?>Terms&nbsp; <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>
                    <!--<div class="col-sm-8">-->
                    <select name="terms"  id="terms" class="form-control" onchange="addTerms_mod_frm()">
                        <option></option>
                        <option>Add New</option>
                        <?php
                        foreach ($terms as $row) {
                            ?>

                            <option <?php if( $row->terms==$get_invoice2_mid[0]->terms){ ?> selected="" <?php }?>  value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

                            <?php
                        }
                        ?>
                    </select>
                    <?php echo form_error('terms'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="_duedate" class=""><?php if($cusHList[0]->dueDatetitle==""){ ?>Due Date<?php }else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                    <!--<div class="col-sm-8 ">-->
                    <div class=" input-group w-100">
                        <input type="text" class="form-control date-picker" value="<?php echo $get_invoice2_mid[0]->due_date; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                    </div>
                    <?php echo form_error('duedate'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="deliverTo" class=""><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To&nbsp; <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" name="deliverTo" id="deliverTo" >
                    <?php echo form_error('deliverTo'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="fob" class=" "><?php if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" name="fob" id="fob" >
                    <?php echo form_error('fob'); ?>
                </div>
                <!--                            <div class="form-group-sm row col-sm-12">
                                    <label for="jobOrderNo" class="">Job Order No&nbsp;</label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
                                    <?php echo form_error('jobOrderNo'); ?>
                                    </div>
                                </div>-->


                <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="other1" class=" "><?php if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" name="other1" id="other1" >
                    <?php echo form_error('other1'); ?>
                    <!--</div>-->
                </div>
                <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                    <label for="_other2" class=" "><?php if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" name="other2" id="other2" >
                    <?php echo form_error('other2'); ?>
                    <!--</div>-->
                </div>
                <!--            --><?PHP //print_r($get_invoice1_header);?>
                <div class="col-sm-2 form-group-sm">
                    <label class="">INV No</label>
                    <input type="text" class="form-control" name="invoiceid" id="invoiceid" value="<?PHP echo $get_invoice1_header[0]->serialNo;?>" readonly>
                </div>
            </div>

        </div>
        <!--==================================================================================Table====================================-->

    </div>

<?php } ?>

<?php if ($show == "footer") { ?>


<?php } ?>
