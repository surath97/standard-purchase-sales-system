<?php if ($show == "list") {?>


    <table aria-describedby="my_data_table_info" role="grid" id="my_data_table" name="purches_requestion"
           class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">
        <thead style="background-color: white;">
            <tr role="row">
                <th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 120px;"
                    colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting_asc">Serial No
                </th>
                <th aria-label="User Name: activate to sort column ascending" style="width: 270px;" colspan="1" rowspan="1"
                    aria-controls="my_data_table" tabindex="0" class="sorting">Name
                </th>
                <th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1"
                    rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Total Value
                </th>

                <th aria-label="User Name: activate to sort column ascending" style="width: 191px;text-align: center"
                    colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Select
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
                        $show2 = $this->db->query("SELECT SUM(`qtyToTransfered`) total2 FROM performainv3 WHERE id=$id2")->result();
                        $show = $this->db->query("SELECT piId,SUM(qty) AS totalqty FROM pi_transfer WHERE piId=$id3")->result();

                        if (($show2[0]->total2 - $show[0]->totalqty) > 0) {
            ?>

                <tr id="row<?php echo $i; ?>">
                    <td><?php echo $row->serialNo; ?></td>
                    <td><?php echo $row->cusName; ?></td>
                    <td style="text-align:right"><?php
                        $realcost = 0;
                        //                                            if($row->real_cost>$row->real_cost2){
                        //                                                $realcost=$row->real_cost;
                        //
                        //                                            }else{
                        //                                                $realcost=$row->real_cost2;
                        //                                            }
                        //
                        //                                            echo $row->real_cost."<BR>";
                        //                                            echo $row->real_cost2."<BR>";


                        echo number_format($row->totalAmount4, 2);
                        ?></td>
                        <!--                    <td style="text-align: center"><input type="checkbox" id="chk--><?php //echo $i ?><!--"></td>-->
                    <td>
                        <button type="button" onclick="loadProforma_InvoiceDataSingle(this.id);" class="btn bg-green"
                                id="<?PHP echo $row->serialNo.",".$row->class.",".$row->footer_cmb; ?>" style="width:100%;" data-dismiss="modal">Load
                        </button>
                    </td>
                    <!--                        <td><button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button></td>-->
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

    <input type="hidden" value="<?php echo count($tblItems); ?>" class="form-control" name="rowCount_load" id="rowCount_load">
    <input hidden="" type="text" name="listTblLength" id="listTblLength" value="<?php echo $i; ?>">
    <div class="modal-footer">
        <?php if (count($result) > 0) { ?>
            <!--            <button type="button" onclick="loadProforma_InvoiceData();" class="btn bg-maroon" id="load_pi"-->
            <!--                    data-dismiss="modal">Load Perfoma Invoices-->
            <!--            </button>-->
        <?php } ?>
    </div>
    <input hidden="" type="text" name="listTblLength" id="listTblLength" value="<?php echo $i; ?>">
    <!--<div>
        <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                           <button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button>
                </div>
    </div>-->

<?php } ?>

<?php if ($show == "perfomaInv3") {

    // echo $id;

    // $data = print_r($tblHeader, true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';

    // $data = print_r($tblMid, true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';

    // $data = print_r($tblItems, true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';

    // $data = print_r($tblFooter, true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';

    $totalQty = 0;
    $totalAmount = 0;
    $totalDiscount = 0;
    $totalTotal = 0;
?>
    <input type="hidden" value="<?php echo count($tblItems); ?>" class="form-control" name="rowCount_load" id="rowCount_load">
    <input type="hidden" value="<?php echo count($tblItems); ?>" class="form-control" name="rowCount" id="rowCount">

    <div class="box-body col-sm-12 p-0" style="margin-bottom:5px;">

        <div class=" panel panel-body well m-0">

            <div class="col-sm-12 p-0" style=" max-width: 450; overflow-x: scroll;padding:0 10px">
                <!--max-height: 300px; overflow-y: scroll;-->
                <table id="my_data_table_3svat" name="my_data_table_3svatoice"
                       class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;margin-bottom:10px;">

                    <thead style="background-color: white; " class="form-group-sm">
                        <tr>
                            <th style="width:225px !important">Item Code<input type="hidden" class="form-control" readonly name="piinvoiceid"
                                                id="piinvoiceid" value="<?php echo $tblHeader[0]->serialNo ?>"
                                                placeholder=""></th>
                            <th style="width:225px !important">Description</th>
                            <th style="width:75px !important">OnHand</th>
                            <th style="width:75px !important">Qty</th>
                            <th style="width:100px !important">Rate</th>
                            <th style="width:125px !important">Amount</th>
                            <th style="width:60px !important"<?php //if ($cusHList[0]->discount == "1") { ?><?php //} else { ?> <?php //} ?>><?php //if ($cusHList[0]->discounttitle == "") { ?>Disc&nbsp;%&nbsp; <?php
                                //                                            } else {
                                //                                                echo htmlentities($cusHList[0]->discounttitle) . "%";
                                //                                            }
                                ?></th>
                            <th style="width:70px !important"<?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->discounttitle);
                                }
                                ?></th>
                            <th style="width:125px !important">Total</th>
                            <th style="width:125px !important" <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->classtitle);
                                }
                                ?></th>
                            <th style="width:125px !important"<?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->sitetitle);
                                }
                                ?></th>
                            <th style="width:85px !important"<?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->unittitle);
                                }
                                ?></th>
                            <th style="width:38px !important"></th>
                            <th hidden=""></th>
                            <th hidden=""></th>
                            <th style="width:40px !important">SN </th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php

                            $pi3_length = count($tblItems);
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

                                $id3 = $this->db->escape($tblItems[$i]->up);

                                $show = $this->db->query("SELECT SUM(`qty`) AS total2 FROM pi_transfer WHERE piup=$id3")->result();

                                //$rate = $tblItems[$i]->rate_3;
                                //$rate = $get_invoice3_table[$i]->rate_3;
                                //$disc0 = $tblItems[$i]->discount_6;
                                $disc0All +=$tblItems[$i]->discount_6;
                                $discrate =$tblItems[$i]->dis_rate_5;


                                //$qty = (int)$tblItems[$i]->qty_2 - $show[0]->total2;

                                //$totalQty += $qty;
                                //$totalAmountGrid += ($qty * $rate);
                                //$totalAmount += $totalAmountGrid;
                                //$totalDiscount += $tblItems[$i]->discount_6;
                                //$totalTotal += $tblItems[$i]->sub_tot_7;

                                //
                                $rate = $tblItems[$i]->rate_3;
                                $qty = (int)$tblItems[$i]->qtyToTransfered - $show[0]->total2;
                                //print_r($qty);
                                $realamount1 = $rate * $qty;
                                $amount = $rate * $qty;
                                $amount0 += $tblItems[$i]->amount_4;
                                $amount2 += $amount;
                                $qtyy += $qty;

                                $disc0 += ($tblItems[$i]->dis_rate_5 * $realamount1) / 100;

                                //$totAm = $tot;
                                $total = $amount2 - $disc0;

                                // $nbt2 = $perfomaInvoice4[0]->cmb2;
                                // $nbt2 = ($total * $nbt2) / 100;
                                // $subTot = $total + $nbt2;
                                // $vat2 = $perfomaInvoice4[0]->cmb1;
                                // $vat2 = ($vat2 * $subTot) / 100;
                                // $total2 = $subTot + $vat2;

                                // MHP 2021/09/30 Ja000092
                                $nbt2 = $tblFooter[0]->cmb2;
                                $nbt2 = ($total * $nbt2) / 100;
                                $subTot = $total + $nbt2;
                                $vat2 = $tblFooter[0]->cmb1;
                                $vat2 = ($vat2 * $subTot) / 100;
                                $total2 = $subTot + $vat2;


                                //                $totalAmount = 0;
                                //                $totalDiscount = 0;
                                //                $totalTotal = 0;
                        ?>
                            <tr>
                                <td id="itemCode_td<?php echo $i; ?>"><select name="itemCode_se<?php echo $i; ?>"
                                                                            class="form-control-sm items "
                                                                            id="itemCode_se<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;"
                                                                            onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                        <!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                         ?>');"-->
                                        <!--<td id="itemCode_td<?php // echo $i;                           ?>" ><select name="itemCode_se<?php // echo $i;                           ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                           ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                           ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                           ?>');">  onchange="getDataTblOtherDetails-->


                                        <?php for ($j = 0; $j < $item; $j++) { ?>
                                            <option
                                                value="<?php echo $itemCmbData[$j]['value']; ?>"<?php if (htmlentities($tblItems[$i]->item) == htmlentities($itemCmbData[$j]['value'])) {
                                                echo 'selected';
                                            }else{echo "disabled";} ?>><?php echo $itemCmbData[$j]['text']; ?></option>
                                        <?PHP } ?>


                                    </select></td>
                                <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>"
                                                                        name="desc_td<?php echo $i; ?>"
                                                                        class="form-control-sm" rows="1" placeholder=""
                                                                        style="width:100%;height:30px;font-size: 9"><?php echo $tblItems[$i]->des_1; ?></textarea>
                                </td>
                                <td id="onHand_td<?php echo $i; ?>">
                                    <?php if ($i == 0) { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly=''
                                            name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1"
                                            placeholder="" style="font-size: 9;width:100%;height:30px;text-align:center"
                                            type="text"/>
                                    <?php } else { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly=''
                                            name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1"
                                            placeholder="" style="font-size: 9;width:100%;height:30px;text-align:center"
                                            type="text"/>

                                    <?php } ?>
                                </td>


                                <td id="qty_td<?php echo $i; ?>"><input type="number" min="0" step="0.01"
                                                                        class="form-control-sm" value="<?php echo $qty ?>"
                                                                        max="<?php echo $qty ?>"
                                                                        name="qty_txt<?php echo $i; ?>"
                                                                        id="qty_txt<?php echo $i; ?>"
                                                                        style="width:100%;height:30px;text-align: center;" onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>');"
                                                                        onblur="validateRO('<?php echo $i; ?>')"></td>
                                <!--onblur="calcAmount('<?php // echo $i;                                                                           ?>')" calculations(no) -->
                                <td id="rate_td<?php echo $i; ?>"><input type="text" min="0" step="0.1"
                                                                        value="<?php echo number_format($tblItems[$i]->rate_3, '2', '.', ','); ?>"
                                                                        class="form-control-sm"
                                                                        name="rate_txt<?php echo $i; ?>"
                                                                        id="rate_txt<?php echo $i; ?>"
                                                                        style="width:100%;height:30px;text-align: right;"
                                                                        onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"
                                                                        onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"></td>
                                <!--onblur="calcAmount('<?php // echo $i;                                                                                                                       ?>')" -->
                                <td id="amout_td<?php echo $i; ?>"><input type="text"
                                                                        value="<?php echo number_format($realamount1, '2', '.', ','); ?>"
                                                                        class="form-control-sm"
                                                                        name="amount_txt<?php echo $i; ?>"
                                                                        id="amount_txt<?php echo $i; ?>"
                                                                        style="width:100%;height:30px;text-align: right;"
                                                                        onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')"
                                                                        onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"></td>
                                <!--onblur="calcRate('<?php // echo $i;                                                                                     ?>')"-->
                                <td <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="disRate_td<?php echo $i; ?>"><input type="number" min="0" step="0.1"
                                                                            class="form-control-sm"
                                                                            value="<?php echo number_format($tblItems[$i]->dis_rate_5, 2); ?>"
                                                                            name="discountRate_txt<?php echo $i; ?>"
                                                                            id="discountRate_txt<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;text-align: right;"
                                                                            onchange="calculateDiscount('<?php echo $i; ?>')">
                                </td><!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->
                                <td <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                            name="discount_td<?php echo $i; ?>"
                                                                            value="<?php echo number_format(($tblItems[$i]->dis_rate_5 * $realamount1) / 100, '2', '.', ','); ?>"
                                                                            id="discount_td<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;text-align: right;"
                                                                            onblur="discountTo_calcTotal('<?php echo $i; ?>')"
                                                                            onkeypress="return AllowNumericOnly(event)" readonly>
                                </td>
                                <td id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm"
                                                                            value="<?php echo number_format($realamount1 - (($tblItems[$i]->dis_rate_5 * $realamount1) / 100), '2', '.', ','); ?>"
                                                                            name="totAmout_td<?php echo $i; ?>"
                                                                            id="totAmout_td<?php echo $i; ?>"
                                                                            style="width:100%;height:30px;text-align: right;" readonly></td>
                                <td <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>"
                                                                        class="form-control-sm ab"
                                                                        id="class_se<?php echo $i; ?>"
                                                                        style="width:100%;height:30px;">
                                        <option></option>
                                        <?PHP
                                        foreach ($classList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->className ?>"<?php if ($row->className == $tblItems[$i]->class_13) {
                                                echo 'selected';
                                            } ?>><?PHP echo $row->className ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select></td>
                                <td <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>
                                    id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>"
                                                                        class="form-control-sm ab"
                                                                        id="site_se<?php echo $i; ?>"
                                                                        style="width:100%;height:30px;">
                                        <option>
                                            <?PHP
                                            foreach ($siteList as $row) {
                                            ?>
                                        <option
                                            value="<?PHP echo $row->siteName ?>"<?php if ($row->siteName == $tblItems[$i]->site_16) {
                                            echo 'selected';
                                        } ?>><?PHP echo $row->siteName ?></option>
                                        <?PHP
                                        }
                                        ?>
                                        </option> </select></td>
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
                                            id="unit_se<?php echo $i; ?>" style="width:100%;height:30px;">
                                        <option></option>
                                        <?PHP
                                        foreach ($unitList as $row) {
                                            ?>
                                            <option
                                                value="<?PHP echo $row->unitName ?>" <?php if ($row->unitName == $tblItems[$i]->unit_15) {
                                                echo 'selected';
                                            } ?>><?PHP echo $row->unitName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select></td>
                                <td class="text-blue text-right">
                                    <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')"><i
                                            class="fa fa-trash fa-lg"> </i></button><!--Row Delete button -->
                                </td>
                                <td hidden="" id="itm_type_td<?php echo $i; ?>"><input hidden="" type="text"
                                                                                    class="form-control-sm"
                                                                                    name="itm_type_txt<?php echo $i; ?>"
                                                                                    id="itm_type_txt<?php echo $i; ?>"
                                                                                    style="width: 75px;text-align: right;" value="<?php echo $tblItems[$i]->type;?>">
                                    <button id="setAmountBtn"
                                            onclick=calcAmount('<?php echo $i; ?>');validateRO('<?php echo $i; ?>')"></button>
                                </td>

                                <td class="hide" id="up_td<?php echo $i; ?>"><input type="text"
                                                                                    value="<?php echo $tblItems[$i]->up; ?>"
                                                                                    class="form-control-sm"
                                                                                    name="up<?php echo $i; ?>"
                                                                                    id="up<?php echo $i; ?>"
                                                                                    style="width: 75px;text-align: right;">
                                    <input hidden="" type="text" class="form-control-sm" name="itm_orderpoint_txt<?php echo $i; ?>" id="itm_orderpoint_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;">
                                </td>

                                <?php if ($this->serialTracking) { ?>
                                    <td>
                                        <button onclick="selectSerial('<?php echo $i; ?>');" type="button" name="serial_add<?php echo $i; ?>" id="serial_add<?php echo $i; ?>" class="btn btn-info btn-flat btn-sm"><i class="fa fa-plus"></i></button>
                                        <input type="hidden" name="serial_list<?php echo $i; ?>" id="serial_list<?php echo $i; ?>" value="<?php echo ''; ?>" />
                                        <input type="hidden" name="serialized_<?php echo $i; ?>" id="serialized_<?php echo $i; ?>" value="<?php echo $tblItems[$i]->serialized; ?>" />
                                    </td>
                                <?php } ?>


                            </tr>
                        <?php
                            }
                        ?>
                    </tbody>

                    <tfoot class="no-padding">

                        <tr style="">

                            <td colspan="3" style="padding-top : 25px !important;">
                                <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                            </td>

                            <td  class="text-center" style="padding-top : 7px !important;">
                                <label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align:center" name="qty" id="qty" value="<?php echo number_format($qtyy, '2', '.', ','); ?>" >
                                <?php echo form_error('qty'); ?>
                                <!--</div>-->

                            <td></td>

                            <td class="text-center" style="padding-top : 7px !important;">
                                <label for="amount" class=" ">Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" style="text-align: right" readonly="" class="form-control" name="amount" id="amount" value="<?php echo number_format($amount2, '2', '.', ','); ?>">
                                <?php echo form_error('amount'); ?>
                                <!--</div>-->
                            </td>

                            <td></td>

                            <td class="text-center" style="padding-top : 7px !important;">
                                <label for="discount" class=" "><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" name="discount" id="discount" style="text-align: right" value="<?php echo number_format($disc0, '2', '.', ','); ?>" >
                                <?php echo form_error('discount'); ?>
                                <!--</div>-->
                            </td>

                            <td class="text-center" style="padding-top : 7px !important;">
                                <label for="totAmount" class="">Total Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align: right;" value="<?php echo number_format($total, '2', '.', ','); ?>" name="totAmount" id="totAmount" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </td>
                            <td colspan="5" class="text-right hidden" style="padding-top : 7px !important;">
                                <label for="addLines" class="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <button type="button" value="addLines" id="addLines" name="addLines" style="margin-top: 20px;"
                                        class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add
                                    Lines
                                </button>
                            </td>

                        </tr>

                    </tfoot>
                    
                </table>
            </div>

            <br>

            <div class="col-sm-12 row hidden">
                <!-- <div class="col-sm-2 ">
                    <div class="form-group-sm col-sm-12">
                        <label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty
                            &nbsp;</label>
                        <input type="text" class="form-control" readonly="" value="<?php echo number_format($qtyy, '2', '.', ','); ?>"
                               style="text-align:center" name="qty" id="qty">
                        <?php echo form_error('qty'); ?>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="amount" class=" ">Amount&nbsp;</label>
                        <input type="text" style="text-align: right"
                               value="<?php echo number_format($amount2, '2', '.', ','); ?>" readonly=""
                               class="form-control" name="amount" id="amount">
                        <?php echo form_error('amount'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12">
                        <label for="discount"
                               class=" "><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->discounttitle);
                            }
                            ?> </label>
                        <input type="text" class="form-control" readonly=""
                               value="<?php echo number_format($disc0, '2', '.', ','); ?>" name="discount"
                               id="discount" style="text-align: right">
                        <?php echo form_error('discount'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">

                    <div class="form-group-sm col-sm-12">
                        <label for="nbtTotal"
                               class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->nbttitle);
                            }
                            ?> Total&nbsp;</label>
                        <input type="text" class="form-control" readonly="" style="text-align: right"
                               value="<?php echo number_format($nbt2, '2', '.', ','); ?>"
                               name="nbtTotal" id="nbtTotal" style="text-align: right">
                        <?php echo form_error('nbtTotal'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12 ">
                        <label for="vatAmount"
                               class=""><?php if ($cusHList[0]->vattitle == "") { ?>Suspen Tax&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->vattitle);
                            }
                            ?> Amount&nbsp;</label>
                        <input type="text" class="form-control" readonly="" name="vatAmount" id="vatAmount"
                               style="text-align: right"
                               value="<?php echo number_format($vat2, '2', '.', ','); ?>">
                        <?php echo form_error('vatAmount'); ?>
                    </div>
                </div> -->
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="addLines" class="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>-->
                    </div>
                </div>
            </div>

        </div>
        <!--=========Table footer============-->
        <!-- footer card -->
        <div class="box col-sm-12" style="border:none;padding: 0;" >

            <!-- footer input fields -->
            <div class="row " style="padding: 10px 55px;">
                
                <div class="col-sm-6">
                
                    <div class="row">

                        <div class="col-sm-3">

                            <div class="form-group-sm col-sm-12 hide">
                                <label for="currency" class=" ">Currency &nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" readonly="" value="<?php echo $tblMid[0]->carancy; ?>"
                                    class="form-control" name="currency" id="currency">
                                <?php echo form_error('currency'); ?>
                                <!--</div>-->
                            </div>

                            <div class="form-group-sm">
                                <label for="currency2" id="currency2" class=" ">Ex.Rate&nbsp;  </label>
                                <div class="input-group">
                                    <input type="text" class="form-control" readonly="" style="text-align:right" name="rate" id="rate"  aria-describedby="sizing-addon1" value="<?php echo number_format($tblMid[0]->rate, '2', '.', ','); ?>">
                                    <span class="input-group-addon" id="currency1"><?php echo $tblMid[0]->carancy; ?></span>
                                    <input type="hidden" name="currency" id="currency" value="<?php echo $tblMid[0]->carancy; ?>">
                                    <?php echo form_error('ex_rate'); ?>
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-2 hidden">

                            <div class="form-group-sm col-sm-12 hide">
                                <label for="rate" class="">Rate&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" readonly="" style="text-align: right"
                                    value="<?php echo number_format($tblMid[0]->rate, '2', '.', ','); ?>"
                                    class="form-control" name="rate" id="rate">
                                <?php echo form_error('rate'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-2 hidden">

                            <div class="form-group-sm col-sm-12 hide">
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

                        <div class="col-sm-2 hidden<?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">


                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="nbt" class="">NBT % &nbsp; </label>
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
                                                            <label for="vat" class="">VAT&nbsp;  </label>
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

                    </div>

                    <div class="row">
                        <div class="col-sm-9">
                            <div class="form-group-sm">
                                <label for="memo" class="">Memo&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <textarea class="form-control" name="memo" id="memo" style="width:100%; height: 88px;"> <?php print_r($perfomaInvoice1[0]->memo); ?></textarea>
                                <?php echo form_error('memo'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-sm-6">

                    <div class="row">

                        <div class="col-sm-2 col-sm-offset-3 noPadd hidden">
                            <!-- <div class="form-group-sm col-sm-12">
                                <label for="totAmount" class="">Total Amount&nbsp;</label>
                                <input type="text" class="form-control" style="text-align: right;"
                                    value="<?php echo number_format($total, '2', '.', ','); ?>"
                                    name="totAmount" readonly id="totAmount">
                                <?php echo form_error('other1'); ?>
                            </div> -->
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="txtNbt" class="">NBT&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="txtNbt" id="txtNbt" >
                            <?php echo form_error('txtNbt'); ?>
                                                            </div>
                                                        </div>-->
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="subTot" class=" ">Sub Total&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="subTot" id="subTot" >
                            <?php echo form_error('subTot'); ?>
                                                            </div>
                                                        </div>-->
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="txtVat" class=" ">VAT&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="txtVat" id="txtVat" >
                            <?php echo form_error('txtVat'); ?>
                                                            </div>
                                                        </div>-->
                            <!--                            <div class="form-group-sm col-sm-12">
                                                            <label for="txtTot" class="-sm">Total&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="txtTot" id="txtVat" >
                            <?php echo form_error('txtTot'); ?>
                                                            </div>
                                                        </div>-->
                        </div>
        
                        <div class="col-sm-2 col-sm-offset-3 noPadd">
                            <div class="form-group-sm hidden">
                                <label for="discount_Prsent" class="">Discount %&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="" name="discount_Prsent" id="discount_Prsent"
                                    onblur="calculate_footer_Discount_underPercentage()" style="text-align: right">
                                <?php echo form_error('discount_Prsent'); ?>
                                <!--</div>-->
                            </div>
                            <div
                                class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">

                                <label for="nbt" class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                                    } else {
                                        echo htmlentities($cusHList[0]->nbttitle);
                                    }
                                    ?> % &nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <select name="nbt" id="nbt" class="form-control" onchange="calculateNbt()">
                                    <option><?php echo $tblFooter[0]->cmb2; ?></option>
                                    <!-- <option>Add New</option> -->

                                    <?php
                                    foreach ($tx_nbt as $nbt) {
                                        ?>
                                        <option value="<?php echo $nbt->rate; ?>"><?php echo $nbt->rate; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('nbt'); ?>
                                <!--</div>-->
                            </div>
                            <div
                                class="form-group-sm <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                <label for="vat" class=""><?php if ($cusHList[0]->vattitle == "") { ?>Suspen Tax&nbsp; <?php
                                    } else {
                                        echo htmlentities($cusHList[0]->vattitle);
                                    }
                                    ?> % </label>
                                <!--<div class="col-sm-8">-->
                                <select name="vat" id="vat" class="form-control selectize" onchange="calculateVat()">
                                    <option><?php echo $tblFooter[0]->cmb1; ?></option>
                                    <!-- <option>Add New</option> -->
                                    <?php
                                    foreach ($tx__vat as $vat) {
                                        ?>
                                        <option value="<?php echo $vat->rate; ?>"><?php echo $vat->rate; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('vat'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group-sm hidden">
                                <label for="footer_Discount" class="">Discount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="0.00" name="footer_Discount"
                                    id="footer_Discount" onchange="totalNBT()" style="text-align: right">
                                <?php echo form_error('txtNbt'); ?>
                                <!--</div>-->
                            </div>
                            <div
                                class="form-group-sm  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                <label for="txtNbt"
                                    class=""><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                                    } else {
                                        echo htmlentities($cusHList[0]->nbttitle);
                                    }
                                    ?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly=""
                                    value="<?php echo number_format($nbt2, '2', '.', ','); ?>"
                                    name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right">
                                <?php echo form_error('txtNbt'); ?>
                                <!--</div>-->
                            </div>
                            <div
                                class="form-group-sm <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                                <label for="txtVat"
                                    class=" "><?php if ($cusHList[0]->vattitle == "") { ?>Suspen Tax&nbsp; <?php
                                    } else {
                                        echo htmlentities($cusHList[0]->vattitle);
                                    }
                                    ?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly=""
                                    value="<?php echo number_format($vat2, '2', '.', ','); ?>"
                                    name="txtVat" id="txtVat" onchange="" style="text-align: right">
                                <?php echo form_error('txtVat'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group-sm hidden">
                                <label for="footer_Discount_Subtotal" class=" ">Sub Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly=""
                                    value="<?php echo number_format($subTot, '2', '.', ','); ?>"
                                    style="text-align: right" name="footer_Discount_Subtotal" id="footer_Discount_Subtotal">
                                <?php echo form_error('footer_Discount_Subtotal'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm">
                                <label for="subTot" class=" ">Sub Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control"
                                    value="<?php echo number_format($subTot, '2', '.', ','); ?>"
                                    style="text-align: right" name="subTot" readonly id="subTot">
                                <?php echo form_error('subTot'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm">
                                <label for="txtTot" class="-sm">Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control"
                                    value="<?php echo number_format($total2, '2', '.', ','); ?>"
                                    style="text-align: right;font-weight: bold;" name="txtTot" readonly id="txtTot">
                                <?php echo form_error('txtTot'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="box-footer" style="padding-top:0;padding-right:0px;">
                <div class="col-sm-12 btn-toolbar" style="padding-right:0px;">
                    <!--<div class="col-sm-6 btn-toolbar"></div>-->
                    <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i
                                class="fa fa-eraser"></i> Reset
                    </button>

                    <?php // if ($savePremision) { ?>
                    <button type="submit" value="sv_c" name="save_close" class="btn btn-success pull-right  "><i
                                class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close
                    </button>
                    <button type="submit" value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i
                                class="fa fa-arrow-circle-up" style="position: static"></i>Save & New
                    </button>
                    <button type="submit" value="print_preview" id="print_preview" name="print_preview"  onclick="document.getElementById('invoice').target = ''" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Save & Print
                    </button>
                    <?php // } else {
                    ?>
                    <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                    <?php // }
                    ?>
                    <!--</div>-->
                </div>
            </div>

        </div>

    </div>

    <input hidden="" type="text" id="PerfomaInvoiceLoaded" name="PerfomaInvoiceLoaded" value="PerfomaInvoiceLoaded">

<?php } ?>

<?php if ($show == "header") { ?>

    <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">
        
        <input type="hidden" value="Invoice"  name="format" id="format" >
        
        <div class="" >
            <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
            <div class="">
                <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->
                <div class="row" style="padding: 0 15px 0 15px">
                    <!--<div class="col-sm-4">-->

                    <div class="col-sm-4">
                        <div  class="form-group-sm ">
                            <label for="venName" class=" ">Customer Name&nbsp;<span style="color:red;" >*</span>  </label>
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
                        <div class="<?php if ($cusHList[0]->class == "1") { ?>form-group-sm <?php } else { ?> hidden<?php } ?>">
                            <label for="clz" class=" "><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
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
                                    if ($tblHeader[0]->class == $clases->className) {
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
                        <div class="form-group-sm <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">

                            <label for="site" class=""><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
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
                                    if ($tblItems[0]->site_16 == $sites->siteName) {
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
                            <label for="loadSelect" class=""> Load&nbsp;</label>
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
            <!--====================-->
        </div><!-- /.box-header -->

        <!-- form start -->
        <div class="row" style="padding: 0 15px 0 15px">
            <div class="col-sm-4">
                <div class="form-group-sm">
                    <label for="add" class="">
                        Address &nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="address" name="address" class="form-control" placeholder="address" style="width: 100%; height: 84px;" ><?php echo $tblHeader[0]->Address; ?></textarea>
                    <?php // echo form_error('address'); ?>
                    <!--</div>-->
                </div>
            </div>
            <div class="col-sm-3  ">
                <div class="form-group-sm">
                    <label for="deliverDestination" class="">
                        Delivery Destination&nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 100%; height: 84px;" ><?php echo $tblHeader[0]->del_destination; ?></textarea>
                </div>
            </div>
            <div class="col-sm-2 col-sm-offset-3" >
                <div class="">
                    <div class="form-group-sm " >
                        <label for="serialno" class="  " style="text-align: left;"> SVAT No&nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="">
                            <input type="text" readonly class="form-control " style="text-align: right;margin-bottom: 12px;" value="<?php echo $serialNo;?>"  name="serialno" id="serialno" placeholder="">

                        </div>
                        <?php echo form_error('serialno'); ?>
                        <!--</div>-->
                    </div>
                    <div class="form-group-sm   ">
                        <label for="date" class="  " style="text-align: left;"> Date &nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="">
                            <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd" readonly value="<?php echo date("Y-m-d"); //echo $tblHeader[0]->date; ?>"  name="date" id="date" placeholder="" onchange="validateDate();" style="background-color: #FFFFFF;">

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

            <div class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="orderBy" class=" "><?php if($cusHList[0]->orderBytitle==""){ ?>Order By <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
                <!--<div class="col-sm-8">-->
                <select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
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
                <!--</div>-->
            </div>
            <?php
            //print_r($byer);
            ?>
            <div class="<?php  if($cusHList[0]->buyer=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="byer" class=" "><?php if($cusHList[0]->buyertitle==""){ ?>Buyer <?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
                <!--<div class="col-sm-8">-->
                <select name="byer"  id="byer" class="form-control" onchange="addNewByear()">
                    <option></option>
                    <option>Add New</option>
                    <?php

                    foreach ($byer as $row) {
                        ?>

                        <option value="<?php echo $row->cusInitial; ?>"<?php
                        if ($tblMid[0]->buyer == $row->cusInitial) {
                            echo 'selected';
                        }
                        ?>><?php echo $row->cusName; ?></option>

                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('byer'); ?>
                <!--</div>-->
            </div>



            <div class="<?php if($cusHList[0]->shipVia=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="shipVia" class=" "><?php if($cusHList[0]->shipViatitle==""){ ?>Ship Via <?php }else{ echo htmlentities($cusHList[0]->shipViatitle); }?> </label>
                <!--<div class="col-sm-8">-->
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
                <!--</div>-->
            </div>
            <!--</div>-->
            <div class="<?php if($cusHList[0]->poNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_pono" class=""><?php if($cusHList[0]->poNotitle==""){ ?>PO No <?php }else{ echo htmlentities($cusHList[0]->poNotitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="pono" id="pono" placeholder=" po no" value="<?php echo $tblMid[0]->po_no; ?>">
                <?php echo form_error('pono'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="other3" class=" "><?php if($cusHList[0]->other3title==""){ ?>Other 3 <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="other3" id="other3" placeholder=" other 3" value="<?php echo $tblMid[0]->other3; ?>">
                <?php echo form_error('other3'); ?>
                <!--</div>-->
            </div>



            <div class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_Expectdate" class=" "><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group w-100">
                    <input type="text" class="form-control date-picker" value="<?php echo $tblMid[0]->expected; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                </div>
                <?php echo form_error('expectdate'); ?>
                <!--</div>-->
            </div>
            <!--                            <div class="form-group-sm row col-sm-12">
                                                            <label for="_duedate" class=""> Due Date &nbsp;</label>
                                                            <div class="col-sm-8 ">
                                                            <div class=" input-group w-100">
                                                                <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                                                            </div>
                            <?php echo form_error('duedate'); ?>
                                                            </div>
                                                        </div>-->
            <div class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="jobNo" class=" "><?php if($cusHList[0]->jobNotitle==""){ ?>Job No <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>
                <!--<div class="col-sm-8">-->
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
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->attent=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="attent" class=" "><?php if($cusHList[0]->attenttitle==""){ ?>Attent <?php }else{ echo htmlentities($cusHList[0]->attenttitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="attent" id="attent" placeholder=" attent" value="<?php echo $tblMid[0]->attent; ?>">
                <?php echo form_error('attent'); ?>
                <!--</div>-->
            </div>




            <div class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="terms" class=" "><?php if($cusHList[0]->termstitle==""){ ?>Terms <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>
                <!--<div class="col-sm-8">-->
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
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_duedate" class=""><?php if($cusHList[0]->dueDatetitle==""){ ?>Due Date <?php }else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group w-100">
                    <input type="text" class="form-control date-picker"  value="<?php echo $tblMid[0]->due_date; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                </div>
                <?php echo form_error('duedate'); ?>
                <!--</div>-->
            </div>

            <!--                            <div class="form-group-sm row col-sm-12">
                                                            <label for="fob" class=" ">FOB&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="fob" id="fob" placeholder=" fob">
                            <?php echo form_error('fob'); ?>
                                                            </div>
                                                        </div>-->
            <!--       <div class="form-group-sm col-sm-2">
                            <label for="joborderid" class=""> Job Order Id &nbsp;</label>
                            <!--<div class="col-sm-8 ">
                            <div class=" input-group w-100">
                                <input type="text" class="form-control"  readonly   value="<?php /*echo $get_Save1[0]->serialNo; */?>" data-date-format="yyyy-mm-dd"  name="joborderid" id="joborderid" placeholder="">

                            </div>
                           </div>
                        </div>
            -->

            <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="deliverTo" class=""><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" value="<?php echo $tblMid[0]->deliver_to; ?>" name="deliverTo" id="deliverTo" placeholder="deliverTo">
                <?php echo form_error('deliverTo'); ?>
                <!--</div>-->
            </div>


            <div class="hidden <?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="fob" class=" "><?php if($cusHList[0]->fobtitle==""){ ?>FOB <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" value="<?php echo $tblMid[0]->FOB; ?>" name="fob" id="fob" placeholder=" fob">
                <?php echo form_error('fob'); ?>
                <!--</div>-->
            </div>
            
            <!--                            <div class="form-group-sm row col-sm-12">
                                                            <label for="jobOrderNo" class="">Job Order No&nbsp;</label>
                                                            <div class="col-sm-8">
                                                            <input type="text" class="form-control" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
                            <?php echo form_error('jobOrderNo'); ?>
                                                            </div>
                                                        </div>-->


            <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="other1" class=" "><?php if($cusHList[0]->other1title==""){ ?>Other 1 <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                <input type="text" class="form-control" name="other1" id="other1"  value="<?php echo $tblMid[0]->other1; ?>">
                <?php echo form_error('other1'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_other2" class=" "><?php if($cusHList[0]->other2title==""){ ?>Other 2; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                <input type="text" class="form-control" name="other2" id="other2"  value="<?php echo $tblMid[0]->other2; ?>">
                <?php echo form_error('other2'); ?>
                <!--</div>-->
            </div>
            <div class="col-sm-2 form-group-sm">
                <label class="">PI No</label>
                <input type="text" class="form-control" name="pi_no" id="pi_no" readonly value="<?php echo $tblHeader[0]->serialNo; ?>">
            </div>



        </div>

        <!--==================================================================================Table====================================-->

    </div>

<?php } ?>

<?php if ($show == "footer") { ?>


<?php } ?>
