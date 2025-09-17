<?php if ($show == "list") { ?>


    <table aria-describedby="my_data_table_load_pi_info" role="grid" id="my_data_table_load_pi" name="purches_requestion"
           class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">

        <thead style="background-color: white;">
            <tr role="row">
                <th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 120px;"
                    colspan="1" rowspan="1" aria-controls="my_data_table_load_pi" tabindex="0" class="sorting_asc">Serial No
                </th>
                <th aria-label="User Name: activate to sort column ascending" style="width: 270px;" colspan="1" rowspan="1"
                    aria-controls="my_data_table_load_pi" tabindex="0" class="sorting">Name
                </th>
                <th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1"
                    rowspan="1" aria-controls="my_data_table_load_pi" tabindex="0" class="sorting">Total Value
                </th>

                <th aria-label="User Name: activate to sort column ascending" style="width: 191px;text-align: center"
                    colspan="1" rowspan="1" aria-controls="my_data_table_load_pi" tabindex="0" class="sorting">Select
                    <!--                <input id="chkAll" type="checkbox" onclick="checkAll()">-->
                </th>
                <th hidden></th>
            </tr>
        </thead>
        <tbody>

            <?php
                $i = 0;
                //        print_r($result);
                foreach ($result as $row) {
                    $id2 = $row->id;
                    $id3 = $row->serialNo;
                    $id2 = $this->db->escape((int)$id2);
                    $id3 = $this->db->escape($id3);
                    // $show=$this->db->query("SELECT `qtyToTransfered` FROM performainv3 WHERE qtyToTransfered>0 AND id='$id2'")->result();
                    $show2 = $this->db->query("SELECT SUM(`qtyToTransfered`) total2, SUM(7_sub_tot) AS totalAmount FROM performainv3 WHERE id=$id2")->result();
                    $show = $this->db->query("SELECT piId,SUM(qty) AS totalqty, SUM(amount) AS totalAmountTrf  FROM pi_transfer WHERE piId=$id3")->result();
                    

                    if ((($show2[0]->total2 - $show[0]->totalqty)  < 1 && ($show2[0]->totalAmount - $show[0]->totalAmountTrf) > 0) || ($show2[0]->total2 - $show[0]->totalqty)  > 0) {
                        
                        if (($show2[0]->totalAmount - $show[0]->totalAmountTrf) > 0) {
                        $actualAmount = $show2[0]->totalAmount - $show[0]->totalAmountTrf;
                        } else {
                            $actualAmount = $row->totalAmount4;
                        }
                
            ?>

                    <tr id="row<?php echo $i; ?>">
                        <td><?php echo $row->serialNo; ?></td>
                        <td><?php echo $row->cusName; ?></td>
                        <td style="text-align:right">
                            <?php
                                $realcost = 0;
                                // if($row->real_cost>$row->real_cost2){
                                //     $realcost=$row->real_cost;

                                // }else{
                                //     $realcost=$row->real_cost2;
                                // }

                                // echo $row->real_cost."<BR>";
                                // echo $row->real_cost2."<BR>";

                                // echo number_format($actualAmount, 2); //OLD
                                echo number_format($row->gride_totold, 2); // MHP 2021/10/01 Ja000111

                            ?>
                        </td>   
                        <!-- <td style="text-align: center"><input type="checkbox" id="chk--><?php //echo $i ?><!--"></td>-->
                        <td>
                            <button type="button" onclick="loadProforma_InvoiceDataSingle(this.id);" class="btn bg-maroon"
                                    id="<?PHP echo $row->id;//echo $row->serialNo.",".$row->class.",".$row->footer_cmb; ?>" style="width:100%;" data-dismiss="modal">Load
                            </button>
                        </td>
                        <!-- <td><button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button></td>-->
                        <td hidden><input hidden type='text' value='<?php echo $row->serialNo; ?>'
                                        id='serialno<?php echo $i; ?>' name='serialno<?php echo $i; ?>'/></td>
                    </tr>

            <?php
                        $i++;
                    }
                }
            ?>

        </tbody>
    </table>

    <input type="hidden" value="<?php echo count($perfomaInvoice3); ?>" class="form-control" name="rowCount_load" id="rowCount_load">

    <input hidden="" type="text" name="listTblLength" id="listTblLength" value="<?php echo $i; ?>">

    <?php if (count($result) > 0) { ?>
        <!--            <button type="button" onclick="loadProforma_InvoiceData();" class="btn bg-maroon" id="load_pi"-->
        <!--                    data-dismiss="modal">Load Perfoma Invoices-->
        <!--            </button>-->
    <?php } ?>
        <!--        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
            <input hidden="" type="text" name="listTblLength" id="listTblLength" value="<?php echo $i; ?>">
            <!--<div>
                <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button>
                        </div>
            </div>-->

<?php } ?>

<?php if ($show == "perfomaInv3") {

    $totalQty = 0;
    $totalAmount = 0;
    $totalDiscount = 0;
    $totalTotal = 0;

?>
    <input type="hidden" value="<?php echo count($perfomaInvoice3); ?>" class="form-control" name="rowCount_load" id="rowCount_load">

    <div class="box-body col-sm-12">
        <!--                    <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-table fa-fw"></i> Table</h3>
                            </div> -->
        <div class=" panel panel-body well ">

            <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->

            <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">

                <!--max-height: 300px; overflow-y: scroll;-->

                <table id="my_data_table_3inv" name="my_data_table_3invoice"
                       class="table table-bordered table-striped table-hover table-responsive ">

                    <thead style="background-color: white; " class="form-group-sm">

                        <tr>
                            <th style="width : 225px !important;">Item Code<input type="hidden" class="form-control" readonly name="piinvoiceid"
                                                id="piinvoiceid" value="<?php echo $perfomaInvoice4[0]->serialNo ?>"
                                                placeholder=""></th>
                            <th style="width : 225px !important;">Description</th>
                            <th style="width : 75px !important;">OnHand</th>
                            <th style="width : 75px !important;">Qty</th>
                            <th style="width : 100px !important;">Rate</th>
                            <th hidden>Amount</th>
                            <th hidden <?php //if ($cusHList[0]->discount == "1") { ?><?php //} else { ?> <?php //} ?>><?php //if ($cusHList[0]->discounttitle == "") { ?>Disc&nbsp;%&nbsp; <?php
                                //                                            } else {
                                //                                                echo htmlentities($cusHList[0]->discounttitle) . "%";
                                //                                            }
                                ?></th>
                            <th hidden <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->discounttitle);
                                }
                                ?></th>
                            <th style="width : 125px !important;">Total</th>
                            <th style="width : 125px !important;" <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->classtitle);
                                }
                                ?></th>
                            <th style="width : 125px !important;" <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->sitetitle);
                                }
                                ?></th>
                            <th style="width : 85px !important;" <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->unittitle);
                                }
                                ?></th>
                            <th></th>
                            <th hidden=""></th>
                            <th hidden=""></th>
                            <!--<th>Action </th>-->
                        </tr>
                    
                    </thead>

                    <tbody>

                        <?php

                            $pi3_length = count($perfomaInvoice3);
                            $site_sel = '';
                            $qtyy = 0;
                            $amount0 = 0;
                            $tot0 = 0;
                            $disc0 = 0;
                            $vat0 = 0;
                            $amount2 = 0;
                            $z = 0;
                            $v = 0;

                            $disc0All =0;
                            $totalAmountGrid =0;
                            $totalAmount=0;
                            $totalDiscount=0;
                            $item = $itemCmbData['rowCount'];
                            for ($i = 0; $i < $pi3_length; $i++) {

                                $id3 = $this->db->escape($perfomaInvoice3[$i]->up);

                                $show = $this->db->query("SELECT SUM(`qty`) AS total2, SUM(amount) AS totalAmountTrf FROM pi_transfer WHERE piup=$id3")->result();

                                // $rate = $perfomaInvoice3[$i]->rate_3;
                                // $rate = $get_invoice3_table[$i]->rate_3;
                                // $disc0 = $perfomaInvoice3[$i]->discount_6;
                                $disc0All +=$perfomaInvoice3[$i]->discount_6;
                                $discrate =$perfomaInvoice3[$i]->dis_rate_5;


                                // $qty = (int)$perfomaInvoice3[$i]->qty_2 - $show[0]->total2;

                                // $totalQty += $qty;
                                // $totalAmountGrid += ($qty * $rate);
                                // $totalAmount += $totalAmountGrid;
                                // $totalDiscount += $perfomaInvoice3[$i]->discount_6;
                                // $totalTotal += $perfomaInvoice3[$i]->sub_tot_7;

                                //
                                $rate = $perfomaInvoice3[$i]->rate_3;
                                $qty = (int)$perfomaInvoice3[$i]->qtyToTransfered - $show[0]->total2;
                                // print_r($qty);
                                $realamount1 = $rate * $qty;
                                $amount = $rate * $qty;
                                $amount0 += $perfomaInvoice3[$i]->amount_4;
                                $amount2 += $amount;
                                $qtyy += $qty;

                                $disc0 += ($perfomaInvoice3[$i]->dis_rate_5 * $realamount1) / 100;

                                // $totAm = $tot;
                                $total = $amount2 - $disc0;

                                $nbt2 = $perfomaInvoice4[0]->cmb2;
                                $nbt2 = ($total * $nbt2) / 100;

                                $subTot = $total + $nbt2;

                                $vat2 = $perfomaInvoice4[0]->cmb1;
                                $vat2 = ($vat2 * $subTot) / 100;

                                $total2 = $subTot + $vat2;

                                //                 $totalAmount = 0;
                                //                 $totalDiscount = 0;
                                //                 $totalTotal = 0;
                        ?>
                            <tr>
                                <td id="itemCode_td<?php echo $i; ?>"><select name="itemCode_se<?php echo $i; ?>"
                                                                            class="form-control-sm items "
                                                                            id="itemCode_se<?php echo $i; ?>"
                                                                            style="width:100%;;height: 26px;"
                                                                            onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                        <!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                         ?>');"-->
                                        <!--<td id="itemCode_td<?php // echo $i;                           ?>" ><select name="itemCode_se<?php // echo $i;                           ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                           ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                           ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                           ?>');">  onchange="getDataTblOtherDetails-->
                                        <option></option>

                                        <?php for ($j = 0; $j < $item; $j++) { ?>
                                            <option
                                                value="<?php echo $itemCmbData[$j]['value']; ?>"<?php 
                                                if ($perfomaInvoice3[$i]->type == 'Service') {
                                                    if ('Material' == htmlentities($itemCmbData[$j]['value'])) {
                                                        echo 'selected';
                                                    }
                                                } else {
                                                    if (htmlentities($perfomaInvoice3[$i]->item) == htmlentities($itemCmbData[$j]['value'])) {
                                                        echo 'selected';
                                                    }
                                                }
                                                
                                            ?>><?php echo $itemCmbData[$j]['text']; ?></option>
                                        <?PHP } ?>


                                    </select>
                                </td>
                                <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>"
                                                                        name="desc_td<?php echo $i; ?>"
                                                                        class="form-control-sm" rows="1" placeholder=""
                                                                        style="font-size: 9;width:100%;"><?php
                                                                        if ($perfomaInvoice3[$i]->type == 'Service') {
                                                                            echo $perfomaInvoice3[$i]->item; 
                                                                        }else{
                                                                            echo $perfomaInvoice3[$i]->des_1; 
                                                                        } ?></textarea>
                                </td>
                                <td id="onHand_td<?php echo $i; ?>">
                                    <?php if ($i == 0) { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly=''
                                            name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1"
                                            placeholder="" style="font-size: 9;width:100%;text-align:center"
                                            type="text"/>
                                    <?php } else { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly=''
                                            name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1"
                                            placeholder="" style="font-size: 9;width:100%;text-align:center"
                                            type="text"/>

                                    <?php } ?>
                                </td>
                                <td id="qty_td<?php echo $i; ?>"><input type="number" min="0" step="0.01"
                                                                        class="form-control-sm" value="<?php echo $qty ?>"
                                                                        max="<?php echo $qty ?>"
                                                                        name="qty_txt<?php echo $i; ?>"
                                                                        id="qty_txt<?php echo $i; ?>"
                                                                        oninvalid="set_custom_validation('<?php echo $i; ?>');"   onchange="set_custom_validation('<?php echo $i; ?>');"
                                                                        style="width:100%;text-align: center;" onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>');"
                                                                        onblur="validateRO('<?php echo $i; ?>')">
                                </td>
                                <!--onblur="calcAmount('<?php // echo $i;                                                                           ?>')" calculations(no) -->
                                <td id="rate_td<?php echo $i; ?>"><input type="text" min="0" step="0.1"
                                                                        value="<?php echo number_format($perfomaInvoice3[$i]->rate_3, '2', '.', ','); ?>"
                                                                        class="form-control-sm"
                                                                        name="rate_txt<?php echo $i; ?>"
                                                                        id="rate_txt<?php echo $i; ?>"
                                                                        style="width:100%;text-align: right;"
                                                                        onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"
                                                                        onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')">
                                </td>
                                <!--onblur="calcAmount('<?php // echo $i;                                                                                                                       ?>')" -->
                                <td hidden id="amout_td<?php echo $i; ?>"><input type="text"
                                                                        value="<?php echo number_format($realamount1, '2', '.', ','); ?>"
                                                                        class="form-control-sm"
                                                                        name="amount_txt<?php echo $i; ?>"
                                                                        id="amount_txt<?php echo $i; ?>"
                                                                        style="width: 75px;text-align: right;"
                                                                        onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')"
                                                                        onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')">
                                </td>
                                <!--onblur="calcRate('<?php // echo $i;                                                                                     ?>')"-->
                                <td hidden <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="disRate_td<?php echo $i; ?>"><input type="number" min="0" step="0.1"
                                                                            class="form-control-sm"
                                                                            value="<?php echo number_format($perfomaInvoice3[$i]->dis_rate_5, 2); ?>"
                                                                            name="discountRate_txt<?php echo $i; ?>"
                                                                            id="discountRate_txt<?php echo $i; ?>"
                                                                            style="width: 85px;text-align: right;"
                                                                            onchange="calculateDiscount('<?php echo $i; ?>')">
                                </td><!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->
                                <td hidden <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                            name="discount_td<?php echo $i; ?>"
                                                                            value="<?php echo number_format(($perfomaInvoice3[$i]->dis_rate_5 * $realamount1) / 100, '2', '.', ','); ?>"
                                                                            id="discount_td<?php echo $i; ?>"
                                                                            style="width: 75px;text-align: right;"
                                                                            onblur="discountTo_calcTotal('<?php echo $i; ?>')"
                                                                            onkeypress="return AllowNumericOnly(event)" readonly>
                                </td>
                                <td id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                            value="<?php echo number_format($realamount1 - (($perfomaInvoice3[$i]->dis_rate_5 * $realamount1) / 100), '2', '.', ','); ?>"
                                                                            name="totAmout_td<?php echo $i; ?>"
                                                                            id="totAmout_td<?php echo $i; ?>"
                                                                            style="width:100%;text-align: right;" readonly>
                                </td>
                                <td <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>"
                                                                        class="form-control-sm ab"
                                                                        id="class_se<?php echo $i; ?>"
                                                                        style="width:100%;height: 26px;">
                                        <option></option>
                                        <?PHP
                                        foreach ($classList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->className ?>"<?php if ($row->className == $perfomaInvoice3[$i]->class_13) {
                                                echo 'selected';
                                            } ?>><?PHP echo $row->className ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>"
                                                                        class="form-control-sm ab"
                                                                        id="site_se<?php echo $i; ?>"
                                                                        style="width:100%;height: 26px;">
                                        <option>
                                            <?PHP
                                            foreach ($siteList as $row) {
                                            ?>
                                        <option
                                            value="<?PHP echo $row->siteName ?>"<?php if ($row->siteName == $perfomaInvoice3[$i]->site_16) {
                                            echo 'selected';
                                        } ?>><?PHP echo $row->siteName ?></option>
                                        <?PHP
                                        }
                                        ?>
                                        </option> </select>
                                </td>
                                <!--                                <td   -->
                                <?php //if ($cusHList[0]->unit == "1") { ?><!----><?php //} else { ?><!-- hidden-->
                                <?php //} ?><!--  id="unit_td-->
                                <?php //echo $i; ?><!--" ><input type="text" readonly="" name="unit_se-->
                                <?php //echo $i; ?><!--" class="form-control-sm ab" id="unit_se-->
                                <?php //echo $i; ?><!--"  style="width: 50px" /> -->
                                <!--                                </td>-->
                                <td <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="unit_td<?php echo $i; ?>">
                                    <select name="unit_se<?php echo $i; ?>" class="form-control-sm ab"
                                            id="unit_se<?php echo $i; ?>" style="width:100%;height: 26px;">
                                        <option></option>
                                        <?PHP
                                        foreach ($unitList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->unitName ?>" <?php if ($row->unitName == $perfomaInvoice3[$i]->unit_15) {
                                                echo 'selected';
                                            } ?>><?PHP echo $row->unitName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td class="text-blue text-right">
                                    <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')"><i
                                            class="fa fa-trash fa-lg"> </i></button><!--Row Delete button -->
                                </td>
                                <td hidden="" id="itm_type_td<?php echo $i; ?>"><input hidden="" type="text"
                                                                                    class="form-control-sm"
                                                                                    name="itm_type_txt<?php echo $i; ?>"
                                                                                    id="itm_type_txt<?php echo $i; ?>"
                                                                                    style="width: 75px;text-align: right;" value="<?php echo $perfomaInvoice3[$i]->type;?>">
                                    <button id="setAmountBtn"
                                            onclick=calcAmount('<?php echo $i; ?>');validateRO('<?php echo $i; ?>')"></button>
                                </td>
                                <td class="hide" id="up_td<?php echo $i; ?>"><input type="text"
                                                                                    value="<?php echo $perfomaInvoice3[$i]->up; ?>"
                                                                                    class="form-control-sm"
                                                                                    name="up<?php echo $i; ?>"
                                                                                    id="up<?php echo $i; ?>"
                                                                                    style="width: 75px;text-align: right;">
                                </td>

                            </tr>
                        <?php
                            }
                        ?>

                    </tbody>

                </table>

            </div>

            <br>

            <div class="col-sm-12 row">
                <div class="col-sm-2 ">
                    <div class="form-group-sm col-sm-12">
                        <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty
                            &nbsp;</label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" readonly="" value="<?php echo number_format($qtyy, '2', '.', ','); ?>"
                               style="text-align:center" name="qty" id="qty">
                        <?php echo form_error('qty'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="amount" class=" control-label">Amount&nbsp;</label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" style="text-align: right"
                               value="<?php echo number_format($amount2, '2', '.', ','); ?>" readonly=""
                               class="form-control" name="amount" id="amount">
                        <?php echo form_error('amount'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12">
                        <label for="discount"
                               class=" control-label"><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->discounttitle);
                            }
                            ?> </label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" readonly=""
                               value="<?php echo number_format($disc0, '2', '.', ','); ?>" name="discount"
                               id="discount" style="text-align: right">
                        <?php echo form_error('discount'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">

                    <div class="form-group-sm col-sm-12">
                        <label for="nbtTotal"
                               class="control-label"><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->nbttitle);
                            }
                            ?> Total&nbsp;</label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" readonly="" style="text-align: right"
                               value="<?php echo number_format($nbt2, '2', '.', ','); ?>"
                               name="nbtTotal" id="nbtTotal" style="text-align: right">
                        <?php echo form_error('nbtTotal'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12 ">
                        <label for="vatAmount"
                               class="control-label"><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->vattitle);
                            }
                            ?> Amount&nbsp;</label>
                        <!--<div class="col-sm-8">-->
                        <input type="text" class="form-control" readonly="" name="vatAmount" id="vatAmount"
                               style="text-align: right"
                               value="<?php echo number_format($vat2, '2', '.', ','); ?>">
                        <?php echo form_error('vatAmount'); ?>
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>-->


                    </div>
                </div>
            </div>

        </div>

        <!--=========Table footer============-->

        <div class="col-sm-12 row">
            <div class="col-sm-2 ">

                <div class="form-group-sm col-sm-12 hide">
                    <label for="currency" class=" control-label">Currency &nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" readonly="" value="<?php echo $home_curancy[0]->curanSymble; ?>"
                           class="form-control" name="currency" id="currency">
                    <?php echo form_error('currency'); ?>
                    <!--</div>-->
                </div>

                <div class="form-group-sm col-sm-12 hide">
                    <label for="currency2" id="currency2" class=" control-label">Ex.Rate&nbsp;  </label>
                    <div class="input-group">
                        <!-- <input type="text" class="form-control" readonly="" style="text-align:right" name="rate" id="rate"  aria-describedby="sizing-addon1" value="<?php echo number_format($home_curancy[0]->rate, '2', '.', ','); ?>"> -->
                        <!-- <span class="input-group-addon" id="currency1"><?php echo $home_curancy[0]->curanSymble; ?></span> -->
                        <!-- <input type="hidden" name="currency" id="currency" value="<?php echo $home_curancy[0]->curanSymble; ?>"> -->
                        <?php echo form_error('ex_rate'); ?>
                    </div>
                </div>

            </div>
            <div class="col-sm-2 ">

                <div class="form-group-sm col-sm-12 hide">
                    <label for="rate" class="control-label">Rate&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" readonly="" style="text-align: right"
                           value="<?php echo number_format($home_curancy[0]->rate, '2', '.', ','); ?>"
                           class="form-control" name="rate" id="rate"> -->
                    <?php echo form_error('rate'); ?>
                    <!--</div>-->
                </div>
            </div>
            <div class="col-sm-2">

                <div class="form-group-sm col-sm-12 hide">
                    <label for="cmbAccount" class="control-label">Account &nbsp; </label>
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
            <div class="col-sm-2">
            </div>
            <div class="col-sm-2 <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">

                <!--                            <div class="form-group-sm col-sm-12">
                                                <label for="nbt" class="control-label">NBT % &nbsp; </label>
                                                <div class="col-sm-8">
                                                <select name="nbt"  id="nbt" class="form-control" >
                                                    <option></option>
                <?php
                foreach ($tx_nbt as $nbt) {
                    ?>
                                                                                                                                                                                                                <option value="<?php echo $nbt->rate; ?>"><?php echo $nbt->rate; ?></option>
                    <?php
                }
                ?>
                                                </select>
                <?php echo form_error('nbt'); ?>
                                                </div>
                                            </div>-->


                <!--                            <div class="form-group-sm col-sm-12">
                                                <label for="vat" class="control-label">VAT&nbsp;  </label>
                                                <div class="col-sm-8">
                                                <select name="vat"  id="vat" class="form-control">
                                                    <option></option>
                <?php
                foreach ($tx__vat as $vat) {
                    ?>
                                                                                                                                                                                                                <option value="<?php echo $vat->rate; ?>"><?php echo $vat->rate; ?></option>
                    <?php
                }
                ?>
                                                </select>
                <?php echo form_error('vat'); ?>
                                                </div>
                                            </div>-->

            </div>

            <div class="col-sm-2">
                <div class="form-group-sm col-sm-12 hide">
                    <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" style="text-align: right;"
                           value="<?php echo number_format($total, '2', '.', ','); ?>"
                           name="totAmount" readonly id="totAmount">
                    <?php echo form_error('other1'); ?>
                    <!--</div>-->
                </div>
                <!--                            <div class="form-group-sm col-sm-12">
                                                <label for="txtNbt" class="control-label">NBT&nbsp;</label>
                                                <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtNbt" id="txtNbt" >
                <?php echo form_error('txtNbt'); ?>
                                                </div>
                                            </div>-->
                <!--                            <div class="form-group-sm col-sm-12">
                                                <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                                                <div class="col-sm-8">
                                                <input type="text" class="form-control" name="subTot" id="subTot" >
                <?php echo form_error('subTot'); ?>
                                                </div>
                                            </div>-->
                <!--                            <div class="form-group-sm col-sm-12">
                                                <label for="txtVat" class=" control-label">VAT&nbsp;</label>
                                                <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtVat" id="txtVat" >
                <?php echo form_error('txtVat'); ?>
                                                </div>
                                            </div>-->
                <!--                            <div class="form-group-sm col-sm-12">
                                                <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                                                <div class="col-sm-8">
                                                <input type="text" class="form-control" name="txtTot" id="txtVat" >
                <?php echo form_error('txtTot'); ?>
                                                </div>
                                            </div>-->
            </div>
        </div>
        <!--</div>-->
        <div class="col-sm-12 row hide">
            <div class="col-sm-6">
                <div class="form-group-sm col-sm-12">
                    <label for="memo" class="control-label">Memo&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <!-- <textarea class="form-control" name="memo" id="memo" style="width: 507px; height: 88px;"> <?php print_r($perfomaInvoice1[0]->memo); ?></textarea> -->
                    <?php echo form_error('memo'); ?>
                    <!--</div>-->
                </div>
            </div>
            <!--<div class="col-sm-2"></div>-->
            <!--<div class="col-sm-2"></div>-->

            <!--<fieldset>-->
            <div class="col-sm-2">
                <div class="form-group-sm col-sm-12" style="margin-left: 70px;">
                    <label for="discount_Prsent" class="control-label">Discount %&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" class="form-control" value="" name="discount_Prsent" id="discount_Prsent"
                           onblur="calculate_footer_Discount_underPercentage()" style="text-align: right"> -->
                    <?php echo form_error('discount_Prsent'); ?>
                    <!--</div>-->
                </div>
                <div
                    class="form-group-sm col-sm-12  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>" style="margin-left: 70px;">

                    <label for="nbt" class="control-label"><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                        } else {
                            echo htmlentities($cusHList[0]->nbttitle);
                        }
                        ?> % &nbsp; </label>
                    <!--<div class="col-sm-8">-->
                    <!-- <select name="nbt" id="nbt" class="form-control" onchange="calculateNbt()">
                        <option><?php echo $perfomaInvoice4[0]->cmb2; ?></option>
                        <option>Add New</option>

                        <?php
                        foreach ($tx_nbt as $nbt) {
                            ?>
                            <option value="<?php echo $nbt->rate; ?>"><?php echo $nbt->rate; ?></option>
                            <?php
                        }
                        ?>
                    </select> -->
                    <?php echo form_error('nbt'); ?>
                    <!--</div>-->
                </div>
                <div
                    class="form-group-sm col-sm-12  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>" style="margin-left: 70px;">
                    <label for="vat" class="control-label"><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                        } else {
                            echo htmlentities($cusHList[0]->vattitle);
                        }
                        ?> % </label>
                    <!--<div class="col-sm-8">-->
                    <!-- <select name="vat" id="vat" class="form-control" onchange="calculateVat()">
                        <option><?php echo $perfomaInvoice4[0]->cmb1; ?></option>
                        <option>Add New</option>
                        <?php
                        foreach ($tx__vat as $vat) {
                            ?>
                            <option value="<?php echo $vat->rate; ?>"><?php echo $vat->rate; ?></option>
                            <?php
                        }
                        ?>
                    </select> -->
                    <?php echo form_error('vat'); ?>
                    <!--</div>-->
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group-sm col-sm-12" style="margin-left: 35px;">
                    <label for="footer_Discount" class="control-label">Discount&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" class="form-control" readonly="" value="0.00" name="footer_Discount"
                           id="footer_Discount" onchange="totalNBT()" style="text-align: right"> -->
                    <?php echo form_error('txtNbt'); ?>
                    <!--</div>-->
                </div>
                <div
                    class="form-group-sm col-sm-12  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>" style="margin-left: 35px;">
                    <label for="txtNbt"
                           class="control-label"><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                        } else {
                            echo htmlentities($cusHList[0]->nbttitle);
                        }
                        ?></label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" class="form-control" readonly=""
                           value="<?php echo number_format($nbt2, '2', '.', ','); ?>"
                           name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right"> -->
                    <?php echo form_error('txtNbt'); ?>
                    <!--</div>-->
                </div>
                <div
                    class="form-group-sm col-sm-12 <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>" style="margin-left: 35px;">
                    <label for="txtVat"
                           class=" control-label"><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                        } else {
                            echo htmlentities($cusHList[0]->vattitle);
                        }
                        ?></label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" class="form-control" readonly=""
                           value="<?php echo number_format($vat2, '2', '.', ','); ?>"
                           name="txtVat" id="txtVat" onchange="" style="text-align: right"> -->
                    <?php echo form_error('txtVat'); ?>
                    <!--</div>-->
                </div>
            </div>
            <!--                        </fieldset>-->
            <div class="col-sm-2">
                <div class="form-group-sm col-sm-12">
                    <label for="footer_Discount_Subtotal" class=" control-label">Sub Total&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" class="form-control" readonly=""
                           value="<?php //echo number_format($subTot, '2', '.', ','); ?>"
                           style="text-align: right" name="footer_Discount_Subtotal" id="footer_Discount_Subtotal"> -->
                    <?php echo form_error('footer_Discount_Subtotal'); ?>
                    <!--</div>-->
                </div>
                <div class="form-group-sm col-sm-12">
                    <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" class="form-control"
                           value="<?php //echo number_format($subTot, '2', '.', ','); ?>"
                           style="text-align: right" name="subTot" readonly id="subTot"> -->
                    <?php echo form_error('subTot'); ?>
                    <!--</div>-->
                </div>
                <div class="form-group-sm col-sm-12">
                    <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <!-- <input type="text" class="form-control"
                           value="<?php //echo number_format($total2, '2', '.', ','); ?>"
                           style="text-align: right;font-weight: bold;" name="txtTot" readonly id="txtTot"> -->
                    <?php echo form_error('txtTot'); ?>
                    <!--</div>-->
                </div>
            </div>
        </div>
    </div>


    <input hidden="" type="text" id="PerfomaInvoiceLoaded" name="PerfomaInvoiceLoaded" value="PerfomaInvoiceLoaded">

<?php } ?><?php if ($show == "header") { ?>

    <div class="box  col-sm-10 well">
        <input type="hidden" value="Invoice"  name="format" id="format" >
        <div class="box-header with-border well" >
            <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
            <div class="">
                <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->
                <div class="col-sm-12 row" style="margin-top: -10px;">
                    <!--<div class="col-sm-4">-->

                    <div class="col-sm-4" style="margin-left: -10px;">
                        <div  class="form-group-sm col-sm-12 ">
                            <label for="venName" class=" control-label">Customer Name&nbsp;<span style="color:red;" >*</span>  </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="venName"   id="venName" required="" class="form-control dissableTemp selectize"  onchange="addNewVender()" >
                                <option></option>
                                <option value="AddNew">Add New</option>
                                <?php
                                foreach ($customerList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->customer; ?>"<?php
                                    if ($tblHeader[0]->cusName == $list->customer) {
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
                        <div class="<?php if ($cusHList[0]->class == "1") { ?>form-group-sm col-sm-12 row <?php } else { ?> hidden<?php } ?>">
                            <label for="clz" class=" control-label"><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->classtitle);
                                }
                                ?></label>
                            <!--<div class="col-sm-8">-->
                            <select name="class"  id="class" class="form-control" onchange="addNewClass()">
                                <option></option>
                                <option>Add New</option>
                                <?php
                                foreach ($classList as $clases) {
                                    ?>

                                    <option value="<?php echo $clases->className; ?>" <?php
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
                        <div class="form-group-sm col-sm-12 row <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">

                            <label for="site" class="control-label"><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->sitetitle);
                                }
                                ?><font color="red"><?php
                                    if ($this->siteValidate == 1) {
                                        echo "*";
                                    }
                                    ?></font>  </label>
                            <!--<div class="col-sm-8">-->
                            <select name="site"  id="site" class="form-control" onchange="addNewSite();
                                        updateAllonHand();" <?php
                            if ($this->siteValidate == 1) {
                                echo " required";
                            }
                            ?>>
                                <option></option>
                                <!--                                    <option>Add New</option>  -->
                                <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>"<?php
                                    if ($perfomaInvoice4[0]->footer_cmb == $sites->siteName) {
                                        echo 'selected';
                                    }
                                    ?>><?php echo $sites->siteName ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                        </div>
                    </div>
                    <div class="col-sm-2 hide">
                        <div class="form-group-sm">
                            <label for="loadSelect" class="control-label"> Load&nbsp;</label>
                            <div class="">
                                <select id="loadSelect" class="form-control">
                                    <option></option>
                                    <option onclick="loadJobOrders();">Job Orders</option>
                                    <option onclick="loadPI();">Proforma Invoice</option>
                                    <!--                                                <option data-toggle="modal" data-target="#jobOrder" onclick="loadJobOrders();">Job Orders</option>
                                                                                    <option data-toggle="modal" data-target="#piInvoice" onclick="loadPI();">Proforma Invoice</option> -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 row pull-right hide">
                        <div class="form-group-sm">
                            <label for="transFerTo" class="col-sm-6 control-label">Transfer To&nbsp;</label>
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
            <!--====================-->
        </div><!-- /.box-header -->
        <!-- form start -->
        <div class="col-sm-12">
            <div class="col-sm-3 row">

                <div class="form-group-sm col-sm-12">
                    <label for="add" class="control-label">
                        Address &nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="address" name="address" class="form-control" placeholder="address" style="width: 171px; height: 84px;" ><?php echo $get_invoice1_header[0]->Address; ?></textarea>
                    <?php // echo form_error('address'); ?>
                    <!--</div>-->
                </div>

            </div>
            <div class="col-sm-3  ">

                <div class="form-group-sm row col-sm-12">
                    <label for="deliverDestination" class="control-label">
                        Delivery Destination&nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 171px; height: 84px;" ><?php echo $get_invoice1_header[0]->del_destination; ?></textarea>

                </div>
            </div>
            <div class="col-sm-4 " style="max-width:19%;">

            </div>
            <div class="col-sm-4 pull-right " >
                <div class="col-sm-12 pull-right ">
                    <div class="form-group-sm col-sm-12" style="margin-right: -69px;">
                        <label for="serialno" class=" control-label col-sm-5" style="text-align: left;"> INV No&nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="col-sm-7">
                            <input type="text" readonly class="form-control " style="text-align: right;margin-bottom: 12px;" value=""  name="serialno" id="serialno" placeholder="">

                        </div>
                        <?php echo form_error('serialno'); ?>
                        <!--</div>-->
                    </div>
                    <div class="form-group-sm col-sm-12  ">
                        <label for="date" class=" control-label col-sm-5" style="text-align: left;"> Date &nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="col-sm-7">
                            <input type="date" class="form-control date-picker" data-date-format="yyyy-mm-dd" readonly value="<?php echo date("Y-m-d"); //echo $get_invoice1_header[0]->date; ?>"  name="date" id="date" placeholder="" onchange="validateDate();" style="background-color: #FFFFFF;">

                        </div>
                        <?php echo form_error('date'); ?>
                    </div>

                </div>

            </div>

        </div>
        <br>
        <br>
        <br>
        <br>
        <div class="box-header with-border">
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Add Header"><i class="fa fa-minus"></i></button>
            </div>
        </div>

        <div class="box-body">

            <div class="<?php if ($cusHList[0]->orderBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="orderBy" class=" control-label"><?php if ($cusHList[0]->orderBytitle == "") { ?>Order By&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->orderBytitle);
                    }
                    ?> </label>
                <!--<div class="col-sm-8">-->
                <select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($orderBy as $row) {
                        ?>

                        <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                        <?php
                    }
                    ?>
                </select>

                <?php echo form_error('orderBy'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if ($cusHList[0]->checkedBy == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="chackedBy" class=" control-label"><?php if ($cusHList[0]->checkedBytitle == "") { ?>Checked By&nbsp; <?php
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

                        <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('chackedBy'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if ($cusHList[0]->buyer == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="byer" class=" control-label"><?php if ($cusHList[0]->buyertitle == "") { ?>Buyer&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->buyertitle);
                    }
                    ?> </label>
                <!--<div class="col-sm-8">-->
                <select name="byer"  id="byer" class="form-control" onchange="addNewByear()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($byer as $row) {
                        ?>

                        <option value="<?php echo $row->cusInitial; ?>"><?php echo $row->cusName; ?></option>

                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('byer'); ?>
                <!--</div>-->
            </div>



            <div class="<?php if ($cusHList[0]->shipVia == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="shipVia" class=" control-label"><?php if ($cusHList[0]->shipViatitle == "") { ?>Ship Via&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->shipViatitle);
                    }
                    ?> </label>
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
            <div class="<?php if ($cusHList[0]->poNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="_pono" class="control-label"><?php if ($cusHList[0]->poNotitle == "") { ?>PO No&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->poNotitle);
                    }
                    ?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="pono" id="pono">
                <?php echo form_error('pono'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if ($cusHList[0]->other3 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="other3" class=" control-label"><?php if ($cusHList[0]->other3title == "") { ?>Other 3&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->other3title);
                    }
                    ?></label>
                <input type="text" class="form-control" name="other3" id="other3">
                <?php echo form_error('other3'); ?>
                <!--</div>-->
            </div>




            <div class="<?php if ($cusHList[0]->expDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="_Expectdate" class=" control-label"><?php if ($cusHList[0]->expDatetitle == "") { ?>Expected Date&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->expDatetitle);
                    }
                    ?></label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group">
                    <input type="text" class="form-control date-picker" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                </div>
                <?php echo form_error('expectdate'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if ($cusHList[0]->jobNo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="jobNo" class=" control-label"><?php if ($cusHList[0]->jobNotitle == "") { ?>Job No&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->jobNotitle);
                    }
                    ?></label>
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
            <div class="<?php if ($cusHList[0]->attent == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="attent" class=" control-label"><?php if ($cusHList[0]->attenttitle == "") { ?>Attent&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->attenttitle);
                    }
                    ?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="attent" id="attent">
                <?php echo form_error('attent'); ?>
                <!--</div>-->
            </div>




            <div class="<?php if ($cusHList[0]->terms == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="terms" class=" control-label"><?php if ($cusHList[0]->termstitle == "") { ?>Terms&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->termstitle);
                    }
                    ?></label>
                <!--<div class="col-sm-8">-->
                <select name="terms"  id="terms" class="form-control" onchange="addTerms_mod_frm()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($terms as $row) {
                        ?>

                        <option value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('terms'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if ($cusHList[0]->dueDate == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="_duedate" class="control-label"><?php if ($cusHList[0]->dueDatetitle == "") { ?>Due Date&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->dueDatetitle);
                    }
                    ?></label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group">
                    <input type="text" class="form-control date-picker" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                </div>
                <?php echo form_error('duedate'); ?>
                <!--</div>-->
            </div>


            <div class="<?php if ($cusHList[0]->deliverTo == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="deliverTo" class="control-label"><?php if ($cusHList[0]->deliverTotitle == "") { ?>Deliver To&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->deliverTotitle);
                    }
                    ?></label>
                <input type="text" class="form-control" name="deliverTo" id="deliverTo" >
                <?php echo form_error('deliverTo'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if ($cusHList[0]->fob == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="fob" class=" control-label"><?php if ($cusHList[0]->fobtitle == "") { ?>FOB&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->fobtitle);
                    }
                    ?></label>
                <input type="text" class="form-control" name="fob" id="fob" >
                <?php echo form_error('fob'); ?>
            </div>
            <!--                            <div class="form-group-sm row col-sm-12">
                                                        <label for="jobOrderNo" class="control-label">Job Order No&nbsp;</label>
                                                        <div class="col-sm-8">
                                                        <input type="text" class="form-control" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
                        <?php echo form_error('jobOrderNo'); ?>
                                                        </div>
                                                    </div>-->


            <div class="<?php if ($cusHList[0]->other1 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="other1" class=" control-label"><?php if ($cusHList[0]->other1title == "") { ?>Other 1&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->other1title);
                    }
                    ?></label>
                <input type="text" class="form-control" name="other1" id="other1" >
                <?php echo form_error('other1'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if ($cusHList[0]->other2 == "1") { ?>form-group-sm  col-sm-2<?php } else { ?> hidden<?php } ?>">
                <label for="_other2" class=" control-label"><?php if ($cusHList[0]->other2title == "") { ?>Other 2&nbsp; <?php
                    } else {
                        echo htmlentities($cusHList[0]->other2title);
                    }
                    ?></label>
                <input type="text" class="form-control" name="other2" id="other2" >
                <?php echo form_error('other2'); ?>
                <!--</div>-->
            </div>
            <div class="col-sm-2">
                <label class="control-label">PI No</label>
                <input type="text" class="form-control" name="pi_no" id="pi_no" value="<?php echo $get_invoice1_header[0]->serialNo; ?>">
            </div>
<!--            <pre>-->
<?PHP //print_r($get_invoice1_header);?>
<!--                </pre>-->



        </div>

        <!--==================================================================================Table====================================-->

    </div>

<?php } ?>

<?php if ($show == "footer") { ?>


<?php } ?>
