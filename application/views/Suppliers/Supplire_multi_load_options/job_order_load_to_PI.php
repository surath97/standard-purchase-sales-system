<!-- USED FOR LOAD JO TO PI -->

<?php if ($show == "list") {?>


    <table aria-describedby="my_data_table_info" role="grid" id="my_data_table" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">

        <thead style="background-color: white;">
            <tr role="row">
                <th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 169px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting_asc">Serial No</th>
                <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Name</th>
                <th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Total Value</th>

                <th  aria-label="User Name: activate to sort column ascending" style="width: 191px;text-align: center" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting">Select  <input id="chkAll" type="checkbox" onclick="checkAll()"></th>
                <th hidden></th>
            </tr>
        </thead>

        <tbody>

            <?php
                $i = 0;
                $id3 = '';
                foreach ($result as $row) {
                    $id2 = $row->id;
                    $id3 = $row->serialNo;
                    $id2 = $this->db->escape((int) $id2);
                    $id3 = $this->db->escape($id3);
                    // echo $id3;
                    // echo "SELECT SUM(pr_qty) AS 'total2' FROM job_load_pr WHERE pr_serial = $id3";
                    
                    // $show=$this->db->query("SELECT `qtyToTransfered` FROM performainv3 WHERE qtyToTransfered>0 AND id='$id2'")->result();
                    $show2 = $this->db->query("SELECT SUM(2_qty) AS 'totalqty' FROM joborder3 WHERE serialNo = $id3")->result();
                    // $show2 = $this->db->query("SELECT SUM(`qtyToTransfered`) total2 FROM performainv3 WHERE id=$id2")->result();
                    $show = $this->db->query("SELECT SUM(qty) AS 'total2' FROM loaded_by_jo WHERE jbID = $id3")->result();
                    // $show = $this->db->query("SELECT piId,SUM(qty) AS totalqty FROM pi_transfer WHERE piId=$id3")->result();
                    //  echo '<pre>';
                    // print_r($show2); 
                    //  print_r($show); 
                    if (($show2[0]->totalqty - $show[0]->total2) > 0) {

            ?>

                <tr id="row<?php echo $i; ?>">
                    <td ><?php echo $row->serialNo; ?></td>
                    <td><?php echo $row->cusName; ?></td>
                    <td  style="text-align:right">
                        <?php 
                            $realcost = 0;
                            // if($row->real_cost>$row->real_cost2){
                            //     $realcost=$row->real_cost;
                            // 
                            // }else{
                            //     $realcost=$row->real_cost2;
                            // }
                            // echo $row->real_cost."<BR>";
                            // echo $row->real_cost2."<BR>";
                            echo number_format($row->totalAmount4, 2);
                        ?>
                    </td>
                    <td style="text-align: center" ><input onclick="check_if_checked(<?php echo $i ?>);" type="checkbox" id="chk<?php echo $i ?>"  ></td>
                    <!-- <td><button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button></td>-->
                    <td hidden><input hidden type='text' value='<?php echo $row->serialNo; ?>' id='serialno<?php echo $i; ?>' name='serialno<?php echo $i; ?>' /></td>
                </tr>                                      

            <?php
                        $i++;
                    }
                }
                
            ?>
        </tbody>

    </table>

    <input hidden="" type="text" name="listTblLength" id="listTblLength" value="<?php echo $i; ?>">
    <input hidden="" type="text" name="jobSerial" id="jobSerial" value="<?php echo $id3; ?>">

    <div class="modal-footer" style="padding-bottom: 0;padding-right: 0;">
        <?php if (count($result) > 0) { ?>
            <button type="button" onclick="loadJobOrder_Data();" class="btn bg-maroon" id="load_pi"  data-dismiss="modal">Load Job Orders</button>
        <?php } ?>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    </div>
    <input hidden="" type="text" name="listTblLength" id="listTblLength" value="<?php echo $i; ?>">

    <!--<div>
        <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                           <button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button>
                </div>
    </div>-->

<?php } ?>

<?php if ($show == "jobOrder3") {

    $totalQty = 0;
    $totalAmount = 0;
    $totalDiscount = 0;
    $totalTotal = 0;
   
?>

    <div class=" ">
    <div class=" panel panel-body well " style="padding-right: 0px;padding-bottom: 10px;margin-bottom: 5px;padding-top: 10px;padding-left: 0px;">                      
            <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
            <div class="col-sm-12" style="max-width: 450; overflow-x: scroll;padding-right: 10px;padding-left: 0px;">    <!--max-height: 300px; overflow-y: scroll;-->
                <table id="my_data_table_3pinv" name="my_data_table_3" class="table table-bordered table-striped table-hover table-responsive " style="table-layout: fixed;">

                    <colgroup>
                        <col width="225px">
                        <col width="225px">
                        <col width="100px">
                        <col width="75px">
                        <col width="100px">
                        <col width="125px">
                        <col width="70px">
                        <col width="70px">
                        <col width="125px">
                        <col width="125px">
                        <col width="125px">
                        <col width="85px">
                        <col width="40px">
                    </colgroup>

                    <thead style="background-color: white; " class="form-group-sm">
                        <tr>
                            <th class="text-center">Item Code</th>
                            <th class="text-center">Description</th>
                            <th class="text-center">OnHand</th>
                            <th class="text-center">Qty</th>
                            <th class="text-center">Rate</th>
                            <th class="text-center">Amount</th>   
                            <th class="text-center" ><?php if ($cusHList[0]->discounttitle == "") { ?>Disc%&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->discounttitle) . "%";
                                }
                                ?></th>   
                            <th class="text-center"  ><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->discounttitle);
                                }
                                ?></th>   
                            <th class="text-center">Total</th>   
                            <th class="text-center" ><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->classtitle);
                                }
                                ?></th>   
                            <th class="text-center" ><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->sitetitle);
                                }
                                ?></th>   
                            <th class="text-center" ><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->unittitle);
                                }
                                ?></th>   
                            <th></th>   
                            <!--<th>Action </th>-->
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                            $qty22 = 0;
                            $item = $itemCmbData['rowCount'];
                            $GridLength = $get_invoice3_table['numRow'];

                        for ($i = 0; $i < $GridLength; $i++) {
                            
                            $id6 = $this->db->escape($get_invoice3_table['res'][$i]->up);
                            $show66 = $this->db->query("SELECT SUM(qty) AS 'total2' FROM loaded_by_jo WHERE jbup = $id6")->result();
                            $qty22    =$get_invoice3_table['res'][$i]->qty_2 - $show66[0]->total2;



                            // $totalQty += $get_invoice3_table['res'][$i]->qty_2;
                            // $totalAmount += $get_invoice3_table['res'][$i]->amount_4;
                            // $totalDiscount += $get_invoice3_table['res'][$i]->discount_6;
                            // $totalTotal += $get_invoice3_table['res'][$i]->sub_tot_7;

                             
                            $totalQty += $qty22;
                            $itemRate = $get_invoice3_table['res'][$i]->rate_3;
                            $itemDisRate = $get_invoice3_table['res'][$i]->dis_rate_5;
                            $totalAmount += ( $qty22 * $itemRate );
                            $totalDiscount += ( $qty22 * $itemRate ) * $itemDisRate / 100 ;
                            $totalTotal += ( $qty22 * $itemRate ) - (( $qty22 * $itemRate ) * $itemDisRate / 100 );
                            $itemDiscountAmount = ( $qty22 * $itemRate ) * $itemDisRate / 100 ;
                            $itemTotalAmount = ( $qty22 * $itemRate ) - $itemDiscountAmount ;

                            $nbt_cmb = $get_invoice4_footer[0]->cmb2 /100;
                            $vat_cmb = $get_invoice4_footer[0]->cmb1 /100;

                            $nbt_amount = $totalTotal*$nbt_cmb;
                            $subtotal_1 = $totalTotal+$nbt_amount;
                            $vat_amount = $subtotal_1*$vat_cmb;
                            $grand_total = $subtotal_1+$vat_amount;

                            // echo " qty22 : ".$qty22."<br>";
                            // echo " totalQty : ".$totalQty."<br>";
                            // echo " totalAmount : ".$totalAmount."<br>";
                            // echo " totalDiscount : ".$totalDiscount."<br>";
                            // echo " totalTotal : ".$totalTotal."<br>";
                            // echo " nbt_amount : ".$nbt_amount."<br>";
                            // echo " subtotal_1 : ".$subtotal_1."<br>";
                            // echo " vat_amount : ".$vat_amount."<br>";
                            // echo " grand_total : ".$grand_total."<br><br>";

                            if($qty22>0){
                            ?>
                            <tr>
                                <td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>"  style="width:100%;height:30px;" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"><!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                         ?>');"-->
                                <!--<td id="itemCode_td<?php // echo $i;                         ?>" ><select name="itemCode_se<?php // echo $i;                         ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                         ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                         ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                         ?>');">  onchange="getDataTblOtherDetails-->
                                        <option></option>

                                        <?php for ($j = 0; $j < $item; $j++) { ?>
                                            <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php if ($get_invoice3_table['res'][$i]->item == $itemCmbData[$j]['value']) { echo 'selected';  } ?>><?php echo $itemCmbData[$j]['text']; ?></option>
                                        <?PHP } ?>


                                    </select></td>
                                <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="width:100%;height:30px;font-size: 9"  ><?php echo $get_invoice3_table['res'][$i]->des_1; ?></textarea>  </td>
                                <td id="onHand_td<?php echo $i; ?>" >
                                    <?php if ($i == 0) { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;height:30px;text-align:center" type="text" />
                                    <?php } else { ?>
                                        <input id="onHand_input<?php echo $i; ?>" readonly='' name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:100%;height:30px;text-align:center" type="text"/>

                                    <?php } ?>
                                </td>

                                <td id="qty_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" value="<?php echo ($qty22); ?>" style="width:100%;height:30px;text-align: center;" onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"></td><!--onblur="calcAmount('<?php // echo $i;                                                                         ?>')" calculations(no) -->
                                <td id="rate_td<?php echo $i; ?>"><input type="text" min="0" step="0.01" class="form-control-sm" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" value="<?php echo number_format($get_invoice3_table['res'][$i]->rate_3,2); ?>" onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"  onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                                                                    ?>')" -->
                                <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" value="<?php echo number_format($get_invoice3_table['res'][$i]->rate_3*$qty22,2); ?>" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"  ></td><!--onblur="calcRate('<?php // echo $i;                                                                                   ?>')"-->
                                <td   id="disRate_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01"  class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" value="<?php echo $get_invoice3_table['res'][$i]->dis_rate_5; ?>" style="width:100%;height:30px;text-align: right;" onchange="calculateDiscount('<?php echo $i; ?>')"  ></td><!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->
                                <td  id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm" value="<?php echo number_format($itemDiscountAmount,2); ?>"  name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onblur="discountTo_calcTotal('<?php echo $i; ?>')" onkeypress="return AllowNumericOnly(event)" ></td>
                                <!-- <td  id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm" value="<?php //echo $get_invoice3_table['res'][$i]->discount_6; ?>"  name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" onblur="discountTo_calcTotal('<?php echo $i; ?>')" onkeypress="return AllowNumericOnly(event)" ></td> -->
                                <!-- <td id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>"  id="totAmout_td<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" value="<?php echo number_format($get_invoice3_table['res'][$i]->sub_tot_7,2); ?>"  ></td> -->
                                <td id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>"  id="totAmout_td<?php echo $i; ?>" style="width:100%;height:30px;text-align: right;" value="<?php echo number_format($itemTotalAmount,2); ?>"  ></td>
                                <td   id="class_td<?php echo $i; ?>" ><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width:100%;height:30px;" > 
                                        <option></option>
                                        <?PHP
                                        foreach ($classList as $row) {
                                            ?>
                                            <option value="<?PHP echo $row->className ?>" <?php if ($get_invoice3_table['res'][$i]->class_13 == $row->className) { echo 'selected';  } ?>><?PHP echo $row->className ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select></td>
                                <td   id="site_td<?php echo $i; ?>" ><select name="site_se<?php echo $i; ?>"  class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width:100%;height:30px;" ><option>
                                            <?PHP
                                            foreach ($siteList as $row) {
                                                ?>
                                            <option value="<?PHP echo $row->siteName ?>" <?php if ($get_invoice3_table['res'][$i]->site_16 == $row->siteName) { echo 'selected';  } ?>><?PHP echo $row->siteName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                        </option> </select></td>
                                <td   id="unit_td<?php echo $i; ?>" ><select name="unit_se<?php echo $i; ?>"  class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width:100%;height:30px;" >
                                        <option></option> 
                                        <?PHP
                                        foreach ($unitList as $row) {
                                            ?>
                                            <option value="<?PHP echo $row->unitName ?>" <?php if ($get_invoice3_table['res'][$i]->unit_15 == $row->unitName) { echo 'selected';  } ?>><?PHP echo $row->unitName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select></td>
                                    <td class="hide"> <input type="text" id="pr_up<?php echo $i; ?>" name="pr_up<?php echo $i; ?>" value="<?php echo $get_invoice3_table['res'][$i]->up; ?>"/><input type="text" id="itm_type_txt<?php echo $i; ?>" name="itm_type_txt<?php echo $i; ?>" value="<?php echo $get_invoice3_table['res'][$i]->type; ?>"/></td>
                                    <td class="hide"> <input type="text" id="pr_qty<?php echo $i; ?>" name="pr_qty<?php echo $i; ?>" value="<?php echo $get_invoice3_table['res'][$i]->qty_2; ?>"/></td>
                                    <td class="hide"> <input type="text" id="job_serials<?php echo $i; ?>" name="job_serials<?php echo $i; ?>" value="<?php echo $get_invoice3_table['res'][$i]->serialNo; ?>"/></td>
                                <td class="text-blue text-center">
                                    <button type="button"  onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                </td>


                            </tr>  
                            <?php
                        }}
                        ?> 
                    </tbody>

                    <tfoot class="no-padding">

                        <td colspan="2" style="padding-top : 25px !important;" >
                            <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                        </td>
                        <td></td>
                        <td class="text-center" style="padding-top : 7px !important;">
                            <label for="qty" class=" control-label ">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Qty</label>
                            <input type="text" class="form-control form-control-custom" readonly="" style="text-align:center" name="qty" id="qty" value="<?php echo $totalQty; ?>">
                            <?php echo form_error('qty'); ?>
                        </td>
                        <td></td>
                        <td class="text-center" style="padding-top : 7px !important;">
                            <label for="amount" class=" control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Amount</label>
                            <input type="text" style="text-align: right" readonly="" class="form-control form-control-custom" name="amount" id="amount" value="<?php echo number_format($totalAmount,2); ?>">
                            <?php echo form_error('amount'); ?>
                        </td>
                        <td></td>
                        <td class="text-center" style="padding-top : 7px !important;">
                            <label for="discount" class=" control-label"><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
                            <input type="text" class="form-control form-control-custom" readonly="" name="discount" id="discount" style="text-align: right" value="<?php echo number_format($totalDiscount,2); ?>">
                            <?php echo form_error('discount'); ?>
                        </td>
                        <td class="text-center" style="padding-top : 7px !important;">
                            <label for="totAmount" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total&nbsp;</label>
                            <input type="text" class="form-control form-control-custom" readonly="" style="text-align: right;" name="totAmount" id="totAmount" value="<?php echo number_format($totalTotal,2); ?>">
                            <?php echo form_error('other1'); ?>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>

                    </tfoot>
                    
                </table>
                <input type="hidden" value="<?php echo $GridLength; ?>"  class="form-control"  name="rowCount" id="rowCount" >
                <input type="hidden" id="pr_qty" name="pr_qty" value=""/>
                
            </div>

            <br><br><br><br>

            <div></div>

            <div class="col-sm-12 row hidden">

                <!-- <div class="col-sm-2 ">
                        <div class="form-group-sm col-sm-12">
                            <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                            <input type="text" class="form-control" readonly="" style="text-align:center" value="<?php echo $totalQty; ?>" name="qty" id="qty" >
                            <?php echo form_error('qty'); ?>
                        </div>  
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group-sm col-sm-12">
                            <label for="amount" class=" control-label">Amount&nbsp;</label>
                            <input type="text" style="text-align: right" value="<?php echo number_format($totalAmount,2); ?>" readonly="" class="form-control" name="amount" id="amount" >
                            <?php echo form_error('amount'); ?>
                        </div>
                    </div>
                    <div class="col-sm-2  ">
                        <div class="form-group-sm col-sm-12">
                            <label for="discount" class=" control-label"><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
                            <input type="text" class="form-control" value="<?php echo number_format($totalDiscount,2); ?>" readonly="" name="discount" id="discount" style="text-align: right" >
                            <?php echo form_error('discount'); ?>
                        </div>
                    </div>
                    <div class="col-sm-2  ">
                        <div class="form-group-sm col-sm-12">
                            <label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> Total&nbsp;</label>
                            <input type="text" class="form-control" readonly="" value="<?php echo number_format($nbt_amount,2); ?>" style="text-align: right" value=""  name="nbtTotal" id="nbtTotal"  style="text-align: right">
                            <?php echo form_error('nbtTotal'); ?>
                        </div>
                    </div>
                    <div class="col-sm-2  ">
                        <div class="form-group-sm col-sm-12 ">
                            <label for="vatAmount" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> Amount&nbsp;</label>
                            <input type="text" class="form-control" readonly="" name="vatAmount" value="<?php echo number_format($vat_amount ,2); ?>" id="vatAmount" style="text-align: right" >
                            <?php echo form_error('vatAmount'); ?>
                        </div>
                </div> -->

                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12 hide">
                        <label for="addLines" class="control-label ">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                        <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->
                    </div>
                </div>

            </div>

            <!-- <div class="col-sm-12 row hide">
                <div class="col-sm-2 ">
                    <div class="form-group-sm col-sm-12">
                        <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>

                        <input type="text" class="form-control" readonly="" value="<?php echo $totalQty; ?>"  style="text-align:center" name="qty" id="qty" >
                        <?php echo form_error('qty'); ?>

                    </div>  
                </div>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="amount" class=" control-label">Amount&nbsp;</label>
                        <input type="text" style="text-align: right" readonly="" value="<?php echo number_format($totalAmount, '2', '.', ','); ?>" class="form-control" name="amount" id="amount" >
                        <?php echo form_error('amount'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12">
                        <label for="discount" class=" control-label"><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->discounttitle);
                            }
                            ?> </label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" readonly="" value="<?php echo number_format($totalDiscount, '2', '.', ','); ?>"  name="discount" id="discount" style="text-align: right" >
                        <?php echo form_error('discount'); ?>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12" >
                        <label for="nbtTotal" class="control-label"><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->nbttitle);
                            }
                            ?> Total&nbsp;</label>
                        <input type="text" class="form-control" readonly="" style="text-align: right" value=""  name="nbtTotal" id="nbtTotal"  style="text-align: right">
                        <?php echo form_error('nbtTotal'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                    <div class="form-group-sm col-sm-12">
                        <label for="vatAmount" class="control-label"><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->vattitle);
                            }
                            ?> Amount&nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" readonly="" name="vatAmount" id="vatAmount" style="text-align: right" >
                        <?php echo form_error('vatAmount'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>

                    </div>
                </div>
            </div>-->

        </div>

        <!--=========Table footer============-->

        <!-- <div class="box-primary hide">

            <div class="col-sm-12 row bo">
                <div class="col-sm-2 ">

                    <div class="form-group-sm col-sm-12">
                        <label for="currency" class=" control-label">Currency &nbsp;</label>
                        <input type="text" readonly="" class="form-control" value="<?php echo $home_curancy[0]->curanSymble; ?>"  name="currency" id="currency" >
                        <?php echo form_error('currency'); ?>
                    </div>



                </div>
                <div class="col-sm-2">                                

                    <div class="form-group-sm col-sm-12">
                        <label for="rate" class="control-label">Rate&nbsp;</label>
                        <input type="text" readonly="" class="form-control" value="<?php echo number_format($home_curancy[0]->rate, '2', '.', ','); ?>"  style="text-align: right" name="rate" id="rate" onchange="rateForDecimal()" >
                        <?php echo form_error('rate'); ?>
                    </div>
                </div>

                <div class="col-sm-2">                                

                </div>

                <div class="col-sm-2">                               

                </div>
                <div class="col-sm-2  <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?> ">
                    <div class="form-group-sm col-sm-12">
                        <label for="site" class="control-label"><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->sitetitle);
                            }
                            ?></label>
                        <select name="site"  id="site" class="form-control" onchange="addNewSite()" >
                            <option></option>  
                            <option>Add New</option> 
                            <?php if ($_SESSION['session_user_data']['userAssignSite'] > 0) { ?>
                                <option disabled="true">Add New</option> 
                            <?php } else { ?>
                                <option>Add New</option>  

                            <?php } ?>
                            <?php foreach ($siteList as $sites) { ?>
                                <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <?php echo form_error('site'); ?>
                        </div>
                    </div>

                </div>

                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" readonly="" style="text-align: right;" value="<?php echo number_format($totalTotal, '2', '.', ','); ?>"name="totAmount" id="totAmount" >
                        <?php echo form_error('other1'); ?>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="col-sm-12 row ">
                <div class="col-sm-4">
                    <div class="form-group-sm col-sm-12">
                        <label for="memo" class="control-label">Memo&nbsp;</label>
                        <textarea  class="form-control" name="memo" id="memo" style="width: max-content" ></textarea>
                        <?php echo form_error('memo'); ?>
                    </div>
                </div>
                <div class="col-sm-2"></div>

                <fieldset>
                <div class="col-sm-2 ">
                    <div class="form-group-sm col-sm-12  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                        <label for="nbt" class="control-label"><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->nbttitle);
                            }
                            ?> % &nbsp; </label>
                        <select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
                            <option></option>
                            <option>Add New</option> 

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
                    </div>
                    <div class="form-group-sm col-sm-12  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                        <label for="vat" class="control-label"><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->vattitle);
                            }
                            ?> %&nbsp;  </label>
                        <select name="vat"  id="vat" class="form-control" onchange="calculateVat()">
                            <option></option>  
                            <option>Add New</option> 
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
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12  <?php if ($cusHList[0]->nbt == "1") { ?><?php } else { ?> hidden<?php } ?>">
                        <label for="txtNbt" class="control-label"><?php if ($cusHList[0]->nbttitle == "") { ?>NBT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->nbttitle);
                            }
                            ?></label>
                        <input type="text" class="form-control" readonly="" value="" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right" >
                        <?php echo form_error('txtNbt'); ?>
                        </div>
                    </div>
                    <div class="form-group-sm col-sm-12  <?php if ($cusHList[0]->vat == "1") { ?><?php } else { ?> hidden<?php } ?>">
                        <label for="txtVat" class=" control-label"><?php if ($cusHList[0]->vattitle == "") { ?>VAT&nbsp; <?php
                            } else {
                                echo htmlentities($cusHList[0]->vattitle);
                            }
                            ?></label>
                        <input type="text" class="form-control" readonly="" value="" name="txtVat" id="txtVat"  style="text-align: right">
                        <?php echo form_error('txtVat'); ?>
                        </div>
                    </div>
                </div>
                                        </fieldset>
                <div class="col-sm-2">
                    <div class="form-group-sm col-sm-12">
                        <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" readonly="" value="<?php echo number_format($totalTotal, '2', '.', ','); ?>" style="text-align: right" name="subTot" id="subTot" >
                        <?php echo form_error('subTot'); ?>
                        </div>
                    </div>
                    <div class="form-group-sm col-sm-12">
                        <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                        <div class="col-sm-8">
                        <input type="text" class="form-control" readonly="" value="<?php echo number_format($totalTotal, '2', '.', ','); ?>" style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                        <?php echo form_error('txtTot'); ?>
                        </div>
                    </div>  
                </div>
            </div>


        </div>-->

    </div>

    <!-- ===========================================================================================================================  -->
    <!-- ========================================================= TAKEN FROM FOOTER ===============================================  -->
    <!-- ===========================================================================================================================  -->

    <div class="col-sm-6">

        <div class="col-sm-3" style="padding-left:15px;">
            <div class="form-group-sm">
                <label for="currency2" id="currency2" class=" control-label">Ex.Rate&nbsp;  </label>
                <div class="input-group">
                    <input type="text" class="form-control" readonly="" style="text-align:right" value="<?php echo $get_invoice2_mid[0]->rate;?>" name="rate" id="rate"  aria-describedby="sizing-addon1">
                    <span class="input-group-addon" id="currency1"><?php echo $get_invoice2_mid[0]->carancy;?></span>
                    <input type="hidden" name="currency" id="currency" value="<?php echo $get_invoice2_mid[0]->carancy;?>">
                    <?php echo form_error('ex_rate'); ?>
                </div>
            </div>
        </div>

        <div class="col-sm-9">
            <div class="form-group-sm">
                <label for="memo" class="control-label">Memo&nbsp;</label>
                <!--<div class="col-sm-8">-->
                <textarea  class="form-control" name="memo" id="memo" style="width: 100%; height: 88px;" ><?php echo $get_invoice1_header[0]->memo;?></textarea>
                <?php echo form_error('memo'); ?>
                <!--</div>-->
            </div>
        </div>

        <!--<div class="col-sm-2 ">
                <div class="form-group-sm col-sm-12">
                    <label for="currency" class=" control-label">Currency &nbsp;</label>
                    <!--<div class="col-sm-8">--
                    <input type="text" readonly="" class="form-control" name="currency" id="currency" >
                    <?php echo form_error('currency'); ?>
                    <!--</div>--
                </div>
            </div>
            <div class="col-sm-2">                                
                <div class="form-group-sm col-sm-12">
                    <label for="rate" class="control-label">Rate&nbsp;</label>
                    <!--<div class="col-sm-8">--
                    <input type="text" class="form-control" readonly="" name="rate" id="rate" >
                    <?php echo form_error('rate'); ?>
                    <!--</div>--
                </div>
        </div>-->

        <div class="col-sm-4 hidden">
            <div class="form-group-sm col-sm-12 hide">
                <label for="cmbAccount" class="control-label">Account &nbsp; </label>
                <select name="cmbAccount"  id="cmbAccount" class="form-control" >
                    <?php
                    $item = $accountCmbData['rowCount'];
                    for ($j = 0; $j < $item; $j++) {
                        ?>
                        <option value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('nbt'); ?>
            </div>
        </div>

        <div class="col-sm-2 hidden"></div>

        <div class="col-sm-2 hidden">
            <!-- <div class="form-group-sm col-sm-12">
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


                <!-- <div class="form-group-sm col-sm-12">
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

        <div class="col-sm-2 hidden">

            <!-- <div class="form-group-sm col-sm-12">
                <label for="totAmount" class="control-label">Total Amount&nbsp;</label>

                <input type="text" class="form-control" readonly="" style="text-align: right;" value="<?php //echo number_format($totalTotal,2); ?>" name="totAmount" id="totAmount" >
                <?php echo form_error('other1'); ?>

            </div> -->

            <!-- <div class="form-group-sm col-sm-12">
                    <label for="txtNbt" class="control-label">NBT&nbsp;</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" name="txtNbt" id="txtNbt" >
                    <?php echo form_error('txtNbt'); ?>
                    </div>
                </div>-->
                <!-- <div class="form-group-sm col-sm-12">
                    <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" name="subTot" id="subTot" >
                    <?php echo form_error('subTot'); ?>
                        </div>
                    </div>-->
                <!-- <div class="form-group-sm col-sm-12">
                    <label for="txtVat" class=" control-label">VAT&nbsp;</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" name="txtVat" id="txtVat" >
                    <?php echo form_error('txtVat'); ?>
                        </div>
                    </div>-->
                <!-- <div class="form-group-sm col-sm-12">
                    <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" name="txtTot" id="txtVat" >
                    <?php echo form_error('txtTot'); ?>
                        </div>
            </div>-->

        </div>

    </div>

    <div class="col-sm-6" style="padding-right:15px">

        <!--<fieldset>-->
        <div class="col-sm-2 col-sm-offset-3 noPadd">
            <div class="form-group-sm " style="">
                <label for="nbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> % &nbsp; </label>
                <!--<div class="col-sm-8">-->
                <select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
                    <option></option>
                    <!-- <option>Add New</option>  -->

                    <?php
                    foreach ($tx_nbt as $nbt) {
                        ?>
                        <option value="<?php echo $nbt->rate; ?>" <?php if($get_invoice4_footer[0]->cmb2 == $nbt->rate){echo 'selected';} ?>><?php echo $nbt->rate; ?></option>
                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('nbt'); ?>
                <!--</div>-->
            </div>
            <div class="form-group-sm " style="">
                <label for="vat" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> % </label>
                <!--<div class="col-sm-8">-->
                <select name="vat"  id="vat" class="form-control" onchange="calculateVat()">
                    <option></option>  
                    <!-- <option>Add New</option>  -->
                    <?php
                    foreach ($tx__vat as $vat) {
                        ?>
                        <option value="<?php echo $vat->rate; ?>"<?php if($get_invoice4_footer[0]->cmb1 == $vat->rate){echo 'selected';} ?>><?php echo $vat->rate; ?></option>
                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('vat'); ?>
                <!--</div>-->
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group-sm " style="">
                <label for="txtNbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" readonly="" value="<?php echo number_format($nbt_amount,2) ?>" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right" >
                <?php echo form_error('txtNbt'); ?>
                <!--</div>-->
            </div>
            <div class="form-group-sm " style="">
                <label for="txtVat"  class=" control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" readonly="" class="form-control" value="<?php echo number_format($vat_amount,2) ?>" name="txtVat" id="txtVat"  style="text-align: right">
                <?php echo form_error('txtVat'); ?>
                <!--</div>-->
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group-sm">
                <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                <!--<div class="col-sm-8">-->
                <input type="text" readonly="" class="form-control" value="<?php echo number_format($subtotal_1,2); ?>" style="text-align: right" name="subTot" id="subTot" >
                <?php echo form_error('subTot'); ?>
                <!--</div>-->
            </div>
            <div class="form-group-sm">
                <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" readonly="" value="<?php echo number_format($grand_total,2); ?>"  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                <?php echo form_error('txtTot'); ?>
                <!--</div>-->
            </div>
        </div>

    </div>


    <!-- ===========================================================================================================================  -->
    <!-- ========================================================= TAKEN FROM FOOTER ===============================================  -->
    <!-- ===========================================================================================================================  -->

    <input hidden="" type="text" id="PerfomaInvoiceLoaded" name="loadPR" value="loadPRR">

<?php } ?>

<?php if ($show == "header") { ?>

    <div class="">
                    
        <input type="hidden" value="Invoice"  name="format" id="format" >

        <div class="col-sm-12" style="padding-left: 10px;padding-right: 10px;">

            <div class="">

                <div class="" style="">

                    <div class="col-sm-4" >
                        <div class="form-group-sm ">
                            <label for="venName" class=" control-label">Customer Name<span style="color:red;" >*</span>  </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="venName"  id="venName" class="form-control selectize" required="" oninvalid="this.setCustomValidity('Please Select Customer Name')" onchange="addNewVender()" >
                                <option></option>
                                <option value="AddNew">Add New</option>
                                <?php
                                foreach ($customerList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->customer; ?>"<?php if($get_invoice1_header[0]->cusName == $list->customer){echo 'selected';} ?>><?php echo $list->customer; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('venName'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="">
                            <label for="clz" class=" control-label"><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
                            <!--<div class="col-sm-8">-->
                            <select name="class"  id="class" class="form-control" onchange="addNewClass()">
                                <option></option>
                                <option>Add New</option>
                                <?php
                                foreach ($classList as $clases) {
                                    ?>

                                    <option value="<?php echo $clases->className; ?>" <?php if($get_invoice1_header[0]->class == $clases->className){echo 'selected';} ?>><?php echo $clases->className; ?></option>

                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('class'); ?>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group-sm ">

                            <label for="site" class="control-label"><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><font color="red"><?php //if($this->siteValidate==1){echo "*";}?></font> </label>
                            <!--<div class="col-sm-8">-->
                            <select name="site"  id="site" class="form-control" onchange="addNewSite();updateAllonHand();" <?php //if($this->siteValidate==1){echo " required";}?> >
                                <option value="<?php echo $get_invoice4_footer[0]->footer_cmb;?>"><?php echo $get_invoice4_footer[0]->footer_cmb;?></option>
                                <!--<option>Add New</option>-->
                                <?php if($_SESSION['session_user_data']['userAssignSite']>0){?>
                                    <option disabled="true">Add New</option>
                                <?php }else{?>
                                    <option>Add New</option>

                                <?php }?>
                                <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-2" style="padding-left: 0px;padding-right: 0px;">
                        <div class="form-group-sm">
                            <label for="loadSelect"  class="control-label"> Load&nbsp;</label>
                            <div class="">
                                <select id="loadSelect" onchange="loadJobOrders();" class="form-control">
                                    <option></option>
                                    <option>Job Orders</option>
                                    <!--<option data-toggle="modal" data-target="#piInvoice" onclick="loadPI();">Performa Invoice</option>-->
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
        <div class="col-sm-12" style="padding: 0 10px;">
            <div class="col-sm-4">

                <div class="form-group-sm col-sm-12 p-0">
                    <label for="add" class="control-label">
                        Address &nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="address" name="address" class="form-control" placeholder="address" style="width: 100%; height: 84px;" ><?php echo $get_invoice1_header[0]->Address; ?></textarea>
                    <?php // echo form_error('address'); ?>
                    <!--</div>-->
                </div> 

            </div>
            <div class="col-sm-3  ">

                <div class="form-group-sm row col-sm-12">
                    <label for="deliverDestination" class="control-label">
                        Delivery Destination
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 100%; height: 84px;" ><?php echo $get_invoice2_mid[0]->del_destination; ?></textarea>

                </div> 
            </div>
            <div class="col-sm-4 ">
            </div>
            <div class="col-sm-2 pull-right ">
                <div class="col-sm-12 pull-right p-0" style="">
                    <div class="form-group-sm ">
                        <label for="serialno" class=" control-label" style="text-align: left;"> PI No&nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="">
                            <input type="text" readonly class="form-control " style="text-align: right;margin-bottom: 12px;" value="<?php echo $serialNo33; ?>"  name="serialno" id="serialno" placeholder="">

                        </div>
                        <?php echo form_error('serialno'); ?>
                        <!--</div>-->
                    </div>
                    <div class="form-group-sm ">
                        <label for="date" class=" control-label " style="text-align: left;"> Date &nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="">
                            <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd" readonly value="<?php  echo date("Y-m-d"); //echo $get_invoice1_header[0]->date; ?>"  name="date" id="date" placeholder="" style="background-color: #FFFFFF;">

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
 
        <div class="box-header with-border hidden">
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Add Header"><i class="fa fa-minus"></i></button>
            </div> 
        </div> 

        <div class="box-body ">

            <div class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="orderBy" class=" control-label"><?php if($cusHList[0]->orderBytitle==""){ ?>Order By <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
                <!--<div class="col-sm-8">-->
                <select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
                    <option></option>

                    <?php
                    foreach ($orderBy as $row) {
                        ?>

                        <option value="<?php echo $row->name; ?>"<?php
                        if ($get_invoice2_mid[0]->order_by == $row->name) {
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
                <label for="chackedBy" class=" control-label"><?php if($cusHList[0]->checkedBytitle==""){ ?>Checked By <?php }else{ echo htmlentities($cusHList[0]->checkedBytitle); }?> </label>
                <br>
                <select name="chackedBy"  id="chackedBy" class="form-control" onchange="addNewCheckBy()">
                    <option></option>

                    <?php
                    foreach ($cheakBy as $row) {
                        ?>

                        <option value="<?php echo $row->name; ?>"<?php
                        if ($get_invoice2_mid[0]->checked_by == $row->name) {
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
                <label for="byer" class=" control-label"><?php if($cusHList[0]->buyertitle==""){ ?>Buyer <?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
                <!--<div class="col-sm-8">-->
                <select name="byer"  id="byer" class="form-control" onchange="addNewByearNew()">
                    <option></option>
                    <option>Add New</option>
                    <?php

                    foreach ($byer as $row) {
                        ?>

                        <option value="<?php echo $row->cusInitial; ?>"<?php
                        if ($get_invoice2_mid[0]->buyer == $row->cusInitial) {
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
                <label for="shipVia" class=" control-label"><?php if($cusHList[0]->shipViatitle==""){ ?>Ship Via <?php }else{ echo htmlentities($cusHList[0]->shipViatitle); }?> </label>
                <!--<div class="col-sm-8">-->
                <select name="shipVia"  id="shipVia" class="form-control" onchange="addShipVia()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($shipVia as $row) {
                        ?>

                        <option value="<?php echo $row->name; ?>"<?php
                        if ($get_invoice2_mid[0]->ship_via == $row->name) {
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
                <label for="_pono" class="control-label"><?php if($cusHList[0]->poNotitle==""){ ?>PO No <?php }else{ echo htmlentities($cusHList[0]->poNotitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="pono" id="pono" placeholder=" po no" value="<?php echo $get_invoice2_mid[0]->po_no; ?>">
                <?php echo form_error('pono'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="other3" class=" control-label"><?php if($cusHList[0]->other3title==""){ ?>Other 3 <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="other3" id="other3" placeholder=" other 3" value="<?php echo $get_invoice2_mid[0]->other3; ?>">
                <?php echo form_error('other3'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_Expectdate" class=" control-label"><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group w-100">
                    <input type="text" class="form-control date-picker" value="<?php echo date('Y-m-d',strtotime($get_invoice2_mid[0]->expected)); ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                </div>
                <?php echo form_error('expectdate'); ?>
                <!--</div>-->
            </div>
            <!--<div class="form-group-sm row col-sm-12">
                <label for="_duedate" class="control-label"> Due Date &nbsp;</label>
                <div class="col-sm-8 ">
                <div class=" input-group">
                    <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                </div>
                <?php echo form_error('duedate'); ?>
                </div>
            </div>-->
            <div class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="jobNo" class=" control-label"><?php if($cusHList[0]->jobNotitle==""){ ?>Job No <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>
                <!--<div class="col-sm-8">-->
                <select name="jobNo"  id="jobNo" class="form-control" onchange="addJobNo()">
                    <option></option>
                    <option>Add New</option>
                    <?php foreach ($jobNo as $jobs) { ?>
                        <option value="<?php echo $jobs->jobNo ?>"<?php
                        if ($get_invoice2_mid[0]->job_no == $jobs->jobNo) {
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
                <label for="attent" class=" control-label"><?php if($cusHList[0]->attenttitle==""){ ?>Attent <?php }else{ echo htmlentities($cusHList[0]->attenttitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="attent" id="attent" placeholder=" attent" value="<?php echo $get_invoice2_mid[0]->attent; ?>">
                <?php echo form_error('attent'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="terms" class=" control-label"><?php if($cusHList[0]->termstitle==""){ ?>Terms <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>
                <!--<div class="col-sm-8">-->
                <select name="terms"  id="terms" class="form-control" onchange="addTerms_mod_frm()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($terms as $row) {
                        ?>

                        <option value="<?php echo $row->terms; ?>"<?php
                        if ($get_invoice2_mid[0]->terms == $row->terms) {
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
                <label for="_duedate" class="control-label"><?php if($cusHList[0]->dueDatetitle==""){ ?>Due Date <?php }else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group w-100">
                    <input type="text" class="form-control date-picker"  value="<?php echo $get_invoice2_mid[0]->due_date; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                </div>
                <?php echo form_error('duedate'); ?>
                <!--</div>-->
            </div>
            <!-- <div class="form-group-sm row col-sm-12">
                    <label for="fob" class=" control-label">FOB&nbsp;</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" name="fob" id="fob" placeholder=" fob">
                    <?php echo form_error('fob'); ?>
                </div>
            </div>-->
            <!--  <div class="form-group-sm col-sm-2">
                    <label for="joborderid" class="control-label"> Job Order Id &nbsp;</label>
                    <div class="col-sm-8 ">
                    <div class=" input-group">
                        <input type="text" class="form-control"  readonly   value="<?php /*echo $get_Save1[0]->serialNo; */?>" data-date-format="yyyy-mm-dd"  name="joborderid" id="joborderid" placeholder="">

                    </div>
                </div>
            </div>-->
            <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="deliverTo" class="control-label"><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->deliver_to; ?>" name="deliverTo" id="deliverTo" placeholder="deliverTo">
                <?php echo form_error('deliverTo'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="fob" class=" control-label"><?php if($cusHList[0]->fobtitle==""){ ?>FOB <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->FOB; ?>" name="fob" id="fob" placeholder=" fob">
                <?php echo form_error('fob'); ?>
                <!--</div>-->
            </div>
            <!--  <div class="form-group-sm row col-sm-12">
                    <label for="jobOrderNo" class="control-label">Job Order No&nbsp;</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
                    <?php echo form_error('jobOrderNo'); ?>
                </div>
            </div>-->
            <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="other1" class=" control-label"><?php if($cusHList[0]->other1title==""){ ?>Other 1 <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                <input type="text" class="form-control" name="other1" id="other1"  value="<?php echo $get_invoice2_mid[0]->other1; ?>">
                <?php echo form_error('other1'); ?>
                <!--</div>-->
            </div>
            <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_other2" class=" control-label"><?php if($cusHList[0]->other2title==""){ ?>Other 2; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                <input type="text" class="form-control" name="other2" id="other2"  value="<?php echo $get_invoice2_mid[0]->other2; ?>">
                <?php echo form_error('other2'); ?>
                <!--</div>-->
            </div>
            <div class="form-group-sm  col-sm-2">
                <label for="job_order_id" class=" control-label">JOB ID</label>
                <input type="text" class="form-control" readonly name="job_order_id" id="job_order_id"  value="<?php foreach ($this->input->post("arrSerialNo") as $rowd){echo $rowd;}; ?>">
                <?php echo form_error('job_order_id'); ?>
                <!--</div>-->
            </div>

        </div>

    </div><!--==================================================================================Table====================================-->

</div>

<?php } ?>

<?php if ($show == "footer") { ?>
                    

    <!-- ============================================================================================================================  -->
    <!-- ========================================================= TAKEN TO JOBORDER3 ===============================================  -->
    <!-- ============================================================================================================================  -->


<?php } ?>
