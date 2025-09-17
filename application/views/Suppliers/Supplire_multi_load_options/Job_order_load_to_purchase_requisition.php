<?php if ($show == "list") {
    ?>


    <table aria-describedby="my_data_table_info" role="grid" id="my_data_table" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">

        <thead style="background-color: white;">
            <tr role="row"><th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 169px;" colspan="1" rowspan="1" aria-controls="my_data_table" tabindex="0" class="sorting_asc">Serial No</th>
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
//                echo $id3;
//                echo "SELECT SUM(pr_qty) AS 'total2' FROM job_load_pr WHERE pr_serial = $id3";
                
                // $show=$this->db->query("SELECT `qtyToTransfered` FROM performainv3 WHERE qtyToTransfered>0 AND id='$id2'")->result();
                $show2 = $this->db->query("SELECT SUM(2_qty) AS 'totalqty' FROM joborder3 WHERE serialNo = $id3")->result();
//                $show2 = $this->db->query("SELECT SUM(`qtyToTransfered`) total2 FROM performainv3 WHERE id=$id2")->result();
                $show = $this->db->query("SELECT SUM(pr_qty) AS 'total2' FROM job_load_pr WHERE jobSer = $id3")->result();
//                $show = $this->db->query("SELECT piId,SUM(qty) AS totalqty FROM pi_transfer WHERE piId=$id3")->result();
//                 echo '<pre>';
//                print_r($show2); 
//                 print_r($show); 
                if (($show2[0]->totalqty - $show[0]->total2) > 0) {
                ?>

                <tr id="row<?php echo $i; ?>">
                    <td ><?php echo $row->serialNo; ?></td>
                    <td><?php echo $row->cusName; ?></td>
                    <td  style="text-align:right"><?php 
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
                    <td style="text-align: center" ><input type="checkbox" id="chk<?php echo $i ?>"  ></td>
        <!--                        <td><button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button></td>-->
                    <td hidden><input hidden type='text' value='<?php echo $row->serialNo; ?>' id='serialno<?php echo $i; ?>' name='serialno<?php echo $i; ?>' /></td>
                </tr>                                      

                <?php
                $i++;
                }
            }
            
            ?>
        </tbody></table>
    <input hidden="" type="text" name="listTblLength" id="listTblLength" value="<?php echo $i; ?>">
    <input hidden="" type="text" name="jobSerial" id="jobSerial" value="<?php echo $id3; ?>">
    <div class="modal-footer">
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

<?php
if ($show == "jobOrder3") {

    $totalQty = 0;
    $totalAmount = 0;
    $totalDiscount = 0;
    $totalTotal = 0;
   
    ?>

   <div class="">
        <div class="">                       
            <div class="col-sm-12" style="padding:0;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                <table id="my_data_table_33" name="my_data_table_3" class="table table-bordered table-striped table-hover table-responsive ">

                    <thead style="background-color: white; " class="form-group-sm">

                        <tr>

                            <th style="width:22% !important">Item Code</th>
                            <th style="width:22% !important">Description</th>
                            <th style="width:6% !important">Qty</th>
                            <th style="width:8% !important">Rate</th>
                            <th  style="width:10% !important">Amount</th> 
                            <th  hidden style="width:10 !important" <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->discounttitle == "") { ?>Disc%&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->discounttitle) . "%";
                                }
                                ?></th>   
                            <th hidden style="width:10 !important" <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?> ><?php if ($cusHList[0]->discounttitle == "") { ?>Discount&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->discounttitle);
                                }
                                ?></th>   
                            <th hidden style="width:10% !important">Total</th>   
                            <th style="width:10% !important" <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->classtitle == "") { ?>Class&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->classtitle);
                                }
                                ?></th>   
                            <th style="width:10% !important" <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->sitetitle == "") { ?>Site&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->sitetitle);
                                }
                                ?></th>   
                            <th style="width:7% !important"  <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?>><?php if ($cusHList[0]->unittitle == "") { ?>Unit&nbsp; <?php
                                } else {
                                    echo htmlentities($cusHList[0]->unittitle);
                                }
                                ?></th>   
                            <th style="width:3% !important" ></th>   
                            <!--<th>Action </th>-->
                        </tr>

                    </thead>

                    <tbody>

                        <?php

                            $qty22 = 0;
                            $item = $itemCmbData['rowCount'];
                            $GridLength = $jobOrders_gridLecgth;
                            for ($i = 0; $i < $GridLength; $i++) {
                                
                                $id6 = $this->db->escape($jobOrders[$i]->up);
                                $show66 = $this->db->query("SELECT SUM(pr_qty) AS 'total2' FROM job_load_pr WHERE job_up = $id6")->result();
                                $qty22    = $jobOrders[$i]->qty_2 - $show66[0]->total2;
                                $totalQty += $jobOrders[$i]->qty_2;

                                // MHP (2021/09/17 Ja000021 )
                                $ItemRate = number_format((float)$jobOrders[$i]->percost,2);  
                                $itemAmount = number_format((float)$jobOrders[$i]->percost*$qty22,2);

                                
                                $itemTotalAmount = number_format($jobOrders[$i]->amount_4 - $jobOrders[$i]->discount_6,2);
                                $DiscountRate = number_format($jobOrders[$i]->dis_rate_5,2);
                                $ItemDiscount = number_format($jobOrders[$i]->discount_6,2);
                                // $TotalAmount += number_format($jobOrders[$i]->amount_4 - $jobOrders[$i]->discount_6,2);
                                $TotalAmount += $jobOrders[$i]->amount_4 - $jobOrders[$i]->discount_6;
                                $totalDiscount += number_format($jobOrders[$i]->discount_6,2);
                                $totalTotal += number_format($jobOrders[$i]->sub_tot_7,2);

                        ?>

                            <tr>

                                <td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php echo $i; ?>"  style="width: 100%;" onchange="getDataTblOtherDetails('<?php echo $i; ?>');">
                                    <option></option>
                                        <?php for ($j = 0; $j < $item; $j++) { ?>
                                            <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php if ($jobOrders[$i]->item == $itemCmbData[$j]['value']) { echo 'selected';  } ?>><?php echo $itemCmbData[$j]['text']; ?></option>
                                        <?PHP } ?>
                                    </select>
                                </td>

                                <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;height:30px;width: 100%;"  ><?php echo $jobOrders[$i]->des_1; ?></textarea>  </td>
                                
                                <td id="qty_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" value="<?php echo $qty22; ?>" style="width: 100%;text-align: center;" onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"></td>
                                
                                <td id="rate_td<?php echo $i; ?>"><input type="text" min="0" step="0.01" class="form-control-sm" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" value="<?php echo  $ItemRate; ?>" style="width: 100%;text-align: right;" onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"  onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')" ></td>
                                
                                <td  id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" value="<?php echo  $itemAmount; ?>" style="width: 100%;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"  ></td>
                                
                                <td hidden <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?> id="disRate_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01" value="<?php //echo  $DiscountRate; ?>" class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calculateDiscount('<?php echo $i; ?>')"  ></td>
                                
                                <td hidden <?php if ($cusHList[0]->discount == "1") { ?><?php } else { ?> hidden<?php } ?> id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm" value="<?php// echo $ItemDiscount; ?>"  name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width: 100%;text-align: right;" onblur="discountTo_calcTotal('<?php echo $i; ?>')" onkeypress="return AllowNumericOnly(event)" ></td>
                                
                                <!-- <td hidden id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" value="<?php //echo  $itemTotalAmount; ?>" style="width: 100%;text-align: right;"  ></td> -->
                                <td hidden id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" value="<?php echo  $itemAmount; ?>" style="width: 100%;text-align: right;"  ></td>
                                
                                <td  <?php if ($cusHList[0]->class == "1") { ?><?php } else { ?> hidden<?php } ?>  id="class_td<?php echo $i; ?>" ><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100%;height:30px;" >
                                        <option value="<?php echo $jobOrders[$i]->class_13; ?>"><?php echo $jobOrders[$i]->class_13; ?></option>
                                        <?PHP
                                        foreach ($classList as $row) {
                                            ?>
                                            <option value="<?PHP echo $row->className ?>" <?php //if ($jobOrders[$i]->class_13 == $row->className) { echo 'selected';  } ?> ><?PHP echo $row->className ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select>
                                </td>

                                <td  <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>  id="site_td<?php echo $i; ?>" ><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100%;height:30px;" >
                                        <option value="<?php echo $jobOrders[$i]->site_16; ?>"><?php echo $jobOrders[$i]->site_16; ?></option>
                                            <?PHP
                                            foreach ($siteList as $row) {
                                                ?>
                                            <option value="<?PHP echo $row->siteName ?>" <?php //if ($jobOrders[$i]->site_16 == $row->siteName) { echo 'selected';  } ?> ><?PHP echo $row->siteName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                        </select>
                                </td>

                                <td   <?php if ($cusHList[0]->unit == "1") { ?><?php } else { ?> hidden<?php } ?> id="unit_td<?php echo $i; ?>" ><select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 100%;height:30px;" >
                                        <option></option> 
                                        <?PHP
                                        foreach ($unitList as $row) {
                                            ?>
                                            <option value="<?PHP echo $row->unitName ?>" <?php //if ($jobOrders[$i]->unit_15 == $row->unitName) { echo 'selected';  } ?> ><?PHP echo $row->unitName ?></option>
                                            <?PHP
                                        }
                                        ?>
                                    </select>
                                </td>

                                <td class="hide"> <input type="text" id="pr_up<?php echo $i; ?>" name="pr_up<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->up; ?>"/></td>
                                
                                <td class="hide"> <input type="text" id="pr_qty<?php echo $i; ?>" name="pr_qty<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->qty_2; ?>"/></td>
                                
                                <td class="hide"> <input type="text" id="job_serials<?php echo $i; ?>" name="job_serials<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->serialNo; ?>"/></td>
                                
                                <td class="text-blue text-center">
                                    <button type="button"  onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                </td>


                            </tr>  

                        <?php

                            }

                        ?> 

                    </tbody>

                    <tfoot class="no-padding">

                        <tr style="">

                            <td colspan="2" style="padding-top : 25px !important;">
                                <p id="tblRowCounting">Showing 1 to 
                                    <span id="tblRowCounting1">2</span> of 
                                    <span id="tblRowCounting2">2</span> entries
                                </p>
                            </td>

                            <td  class="text-center" style="padding-top : 7px !important;">
                                <label for="qty" style="text-align: center" class="  ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                <input type="text" class="form-control" readonly="" style="text-align:center" name="qty" id="qty" value="<?php echo $totalQty; ?>">
                                <?php echo form_error('qty'); ?>
                            </td>

                            <td></td>

                            <td class="text-center" style="padding-top : 7px !important;" hidden>
                                <label for="amount" class=" ">Amount&nbsp;</label>
                                <input type="text" style="text-align: right" readonly="" class="form-control" name="amount" id="amount" value="<?php //echo $totalQty; ?>" >
                                <?php echo form_error('amount'); ?>
                            </td>

                            <td class="text-center" style="padding-top : 7px !important;">
                                <label for="totAmount" class="">Total Amount</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align: right;" name="totAmount" id="totAmount" value="<?php echo number_format($TotalAmount,2); ?>" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </td>

                            <td class="text-center" style="padding-top : 7px !important;">
                                
                            </td>

                        </tr>

                    </tfoot>
                    
                </table>
                           
                            <input type="hidden" id="pr_qty" name="pr_qty" value=""/>
                            <input type="hidden" value="<?php  echo $GridLength;   ?>"  class="form-control"  name="rowCount" id="rowCount" >   
                        </div>
                        <br><br>  <br><br>
                        <div >

                        <div class="text-center hidden" style="padding-top : 7px !important;">
                            <label for="totAmount" class="">Total Amount</label>
                            <!--<div class="col-sm-8">-->
                            <!-- <input type="text" class="form-control" readonly="" style="text-align: right;" value="" name="totAmount" id="totAmount" > -->
                            <?php echo form_error('other1'); ?>
                            <!--</div>-->
                        </div>

                        </div>
<!--                        <div class="col-sm-12 row hide">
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
<!--                    <div class="box-primary hide">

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
                                    <input type="text" class="form-control" readonly="" style="text-align: right;" value="<?php echo number_format($totalTotal, '2', '.', ','); ?>"name="totAmount1" id="totAmount1" >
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
    <input hidden="" type="text" id="PerfomaInvoiceLoaded" name="loadPR" value="loadPRR">

<?php } ?><?php if ($show == "header") { ?>
    <div class="box  col-sm-10 well">
        <input type="hidden" value="Invoice"  name="format" id="format" >
        <div class="box-header with-border well" >
            <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
            <div class="">
                <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->
                <div class="col-sm-12 row">
                    <!--<div class="col-sm-4">-->
                    <div class="col-sm-2">
    <!--                                    <i class="fa fa-search fa-2x-"></i> <a href="url">&nbsp; Find</a>-->
                        <button  style="width:140px;" type="button" id="find" name="find" class="btn btn-sm bg-gray"><i class="fa fa-search"></i> Find</button>
                    </div>

                    <!--<div class="col-sm-3">-->
                    <!--
                                                    <div class="col-sm-2">
                                                        <i class="fa fa-briefcase fa-2x-btn-primary"></i><a href="url">&nbsp;Load Job Order</a>
                                                        <button data-toggle="modal" data-target="#jobOrder" type="button" onclick="loadJobOrders();" id="loadJobOrder" name="loadJobOrder" class="btn btn-sm bg-gray" onclick="return false;"><i class="fa fa-briefcase"></i> Load Job Order</button>
                    
                                                    </div>
                    -->
                    <div class="col-sm-3">
    <!--                                    <i class="fa fa-briefcase fa-2x-btn-primary"></i><a href="url">&nbsp;Load Job Order</a>-->
                        <!--
                                                            <button data-toggle="modal" data-target="#jobTicket" type="button" onclick="loadJobTickets();" id="loadJobTicket" name="loadJobOrder" class="btn btn-sm bg-gray" onclick="return false;"><i class="fa fa-plus"></i> Load Job Ticket</button>-->
                        <div class="form-group-sm">
                            <label for="loadSelect" class="col-sm-4 control-label"> Load&nbsp;</label>
                            <div class="col-sm-8">

                                <select id="loadSelect" class="form-control">


                                    <option></option>
                                    <option data-toggle="modal" data-target="#jobOrder" onclick="loadJobOrders();">Job Orders</option>
                                    <option data-toggle="modal" data-target="#piInvoice" onclick="loadPI();">Performa Invoice</option>
                                </select>
                            </div>    </div>   
                    </div>



                    <!--                            </div>
                                                <div class="col-sm-6  row">-->

                    <!--<div class="col-sm-3 row ">-->  
                    <!--
                                                    <div class="col-sm-2 row ">  
                                                        <div class="form-group-sm row">
                                                            <label style="padding:0px;" for="Fac" class="control-label">Cancel &nbsp;</label>  
                    
                                                            <div class="col-sm-2">
                                                                <input type="checkbox"  name="Close" id="Close" >  
                                                            </div>
                                                        </div>
                                                    </div>
                    -->

                    <!--<div class="col-sm-3 row" >-->
                    <!--                                <div class="col-sm-2 row" >
                                                        <div class="form-group-sm row">
                                                            <label for="Fac" class="col-sm-6 control-label">Go To &nbsp;</label>
                                                            <div class="col-sm-6 row">
                                                                <input type="text" class="form-control " name="fax" id="name" >    
                                                            </div>
                                                        </div>
                                                    </div>-->

                    <div class="col-sm-1">

                    </div>
                    <div class="col-sm-3 row pull-right">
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
        </div>
        <input name="venName" type="hidden" id="venName" class="form-control " value="<?php echo $tblHeader[0]->cusName; ?>" />
        <div class="col-sm-12">
            <div class="col-sm-3 row">
                <div class="form-group-sm col-sm-12 ">
                    <label for="venName" class=" control-label">Customer Name&nbsp; <span style="color:red;" >*</span>  </label>
                    <!--<div class="col-sm-8  ">-->

                    <select name=""  id="" class="form-control "  >
                        <option></option>    
                        <option>Add New</option> 
                        <?php
                                 foreach ($customerList as $venders) {
                                     ?>
                            <option  value="<?php echo $venders->customer; ?>"<?php
                                     if ($tblHeader[0]->cusName == $venders->customer) {
                                         echo 'selected';
                                     }
                                     ?>><?php echo $venders->customer; ?></option>
        <?php
    }
    ?>
                    </select>
    <?php echo form_error('venName'); ?>
                    <!--</div>-->
                </div>
                <div class="form-group-sm col-sm-12">
                    <label for="add" class="control-label">
                        Address &nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="address" name="address" class="form-control" placeholder="address"  ><?php echo $tblHeader[0]->cusAddress; ?></textarea>
    <?php // echo form_error('address');     ?>
                    <!--</div>-->
                </div> 

            </div>
            <div class="col-sm-3  ">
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

                            <option value="<?php echo $clases->className; ?>"><?php echo $clases->className; ?></option>                                            

        <?php
    }
    ?>
                    </select>
    <?php echo form_error('class'); ?>

                </div>
                <div class="form-group-sm row col-sm-12">
                    <label for="deliverDestination" class="control-label">
                        Delivery Destination&nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination"  ></textarea>

                </div> 
            </div>
            <div class="col-sm-4 " style="max-width:19%;">    
                <div class="form-group-sm col-sm-12  <?php if ($cusHList[0]->site == "1") { ?><?php } else { ?> hidden<?php } ?>">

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
                        <option value="<?php echo $tblFooter[0]->footer_cmb; ?>"><?php echo htmlentities($tblFooter[0]->footer_cmb); ?></option>  
                        <!--                                    <option>Add New</option>  -->
                    <?php foreach ($siteList as $sites) { ?>
                            <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
        <?php
    }
    ?>
                    </select>
    <?php echo form_error('site'); ?>
                    <!--</div>-->

                </div>
                <div class="form-group-sm col-sm-12 ">


                </div>

            </div>
            <div class="col-sm-4 pull-right ">   

                <div class="col-sm-9 pull-right "> 
                    <div class="form-group-sm col-sm-12   ">
                        <label for="serialno" class=" control-label"> Serial No&nbsp;<span style="color:red;" >*</span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group">
                            <input type="text" class="form-control "style="text-align: right" readonly=""  required value="INVOICE/<?php echo $serialNo[0]->max_id + 1; ?>"  name="serialno" id="serialno" placeholder="">

                        </div>
    <?php echo form_error('serialno'); ?>
                        <!--</div>-->
                    </div>
                    <div class="form-group-sm col-sm-12  ">
                        <label for="date" class=" control-label"> Date &nbsp;<span style="color:red;" >*</span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class=" input-group">
                            <input type="text" class="form-control" data-date-format="yyyy-mm-dd" value="<?php echo date("Y-m-d"); ?>"  name="date" id="date" placeholder="">

                        </div>
    <?php echo form_error('date'); ?>                               
                    </div>  

                </div> 

            </div>

        </div>
        <!--                    ==========================-->
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <div class="box-header with-border">
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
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

                        <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>                                            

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
                <!--<div class="col-sm-8">-->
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
                    <input type="text" class="form-control date-picker" value="<?php echo date("Y-m-d"); ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                </div>
    <?php echo form_error('expectdate'); ?>
                <!--</div>-->
            </div>
            <!--                            <div class="form-group-sm row col-sm-12">
                                            <label for="_duedate" class="control-label"> Due Date &nbsp;</label>
                                            <div class="col-sm-8 ">
                                            <div class=" input-group">
                                                <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">
            
                                            </div>
                    <?php echo form_error('duedate'); ?>
                                            </div>
                                        </div>-->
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
                    <input type="text" class="form-control date-picker" value="<?php echo date("Y-m-d"); ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                </div>
    <?php echo form_error('duedate'); ?>
                <!--</div>-->
            </div>

            <!--                            <div class="form-group-sm row col-sm-12">
                                            <label for="fob" class=" control-label">FOB&nbsp;</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" name="fob" id="fob" >
    <?php echo form_error('fob'); ?>
                                            </div>
                                        </div>-->
            <div class="form-group-sm col-sm-2">
                <label for="piinvoiceid" class="control-label"> Performa Invoice No &nbsp;</label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group">


                    <input type="text" class="form-control"  readonly   value="<?php echo $this->input->post('serialNo'); ?>" data-date-format="yyyy-mm-dd"  name="piinvoiceid" id="piinvoiceid" placeholder="">

                </div>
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
                <!--</div>-->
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



        </div>




    </div>

<?php } ?>

<?php if ($show == "footer") { ?>




<?php } ?>
