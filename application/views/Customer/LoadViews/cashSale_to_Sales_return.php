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

                $show2 = $this->db->query("SELECT SUM(2_qty) AS 'totalqty' FROM cash_sale3 WHERE serialNo = $id3")->result();
                $show = $this->db->query("SELECT SUM(qty) AS 'total2' FROM cash_to_sr WHERE cash_serial = $id3")->result();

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
                    <td style="text-align: center" ><input onclick="check_if_checked('<?php echo $i ?>');" type="checkbox" id="chk<?php echo $i ?>"  ></td>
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
            <button type="button" onclick="loadJobOrder_Data();" class="btn bg-maroon" id="load_pi"  data-dismiss="modal">Load Cash Invoices</button>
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

     <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                            <table id="my_data_table_3srtn" name="my_data_table_3invoice" class="table table-bordered table-striped table-hover table-responsive ">
                                 
                                 <thead style="background-color: white; " class="form-group-sm">
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Description</th>
                                        <th>Qty</th>
                                        <th>Rate</th>
                                        <th>Amount</th>
                                        <th <?php //if($cusHList[0]->discount=="1"){ ?><?php //}else{?> <?php //}?>><?php //if($cusHList[0]->discounttitle==""){ ?>Disc&nbsp;%&nbsp; <?php //}else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>
                                        <th <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> <?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?></th>     
                                        <th>Total</th>   
                                        <th <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> <?php }?>><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></th>   
                                        <th <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> <?php }?>><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?></th>   
                                        <th <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> <?php }?>><?php if($cusHList[0]->unittitle==""){ ?>Unit&nbsp; <?php }else{ echo htmlentities($cusHList[0]->unittitle); }?></th>          
                                        <th></th>   
                                        <th hidden=""></th>   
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
//                                         echo $id6;
                                        $show66 = $this->db->query("SELECT SUM(qty) AS 'total2' FROM cash_to_sr WHERE cash_up = $id6")->result();
//                                        print_R($show66);
                                        $qty22    =$jobOrders[$i]->qty_2 - $show66[0]->total2;
//                                        echo $qty22; 
                                        $totalQty += $jobOrders[$i]->qty_2;

//                            $totalAmount += $jobOrders[$i]->amount_4;
                            
//                            $totalDiscount += $jobOrders[$i]->discount_6;
//                            $totalTotal += $jobOrders[$i]->sub_tot_7;
                                        ?>
                                       <tr>
                                            <td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>"  style="width: 125px" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"><!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                      ?>');"-->
                                            <!--<td id="itemCode_td<?php // echo $i;                      ?>" ><select name="itemCode_se<?php // echo $i;                      ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                      ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                      ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                      ?>');">  onchange="getDataTblOtherDetails-->
                                                    <option></option>
                                                    
                                                    <?php for ($j = 0; $j < $item; $j++) { ?>
                                                        <option value="<?php echo $itemCmbData[$j]['value']; ?>" <?php if($jobOrders[$i]->item_code == $itemCmbData[$j]['value']){echo 'selected';} ?>><?php echo $itemCmbData[$j]['text']; ?></option>
                                                    <?PHP } ?>
                                                    
                                                    
                                                </select></td>
                                            <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" value="<?php echo $jobOrders[$i]->description; ?>" placeholder="" style="font<?php echo $jobOrders[$i]->description; ?>" p-size: 9"  ><?php echo $jobOrders[$i]->description; ?></textarea>  </td>
                                            <td id="qty_td<?php echo $i; ?>"> <input type="number" min="0.01" value="<?php echo $qty22; ?>" step="0.01" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width: 65px;text-align: center;" onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>') " onkeydown=''></td><!--onblur="calcAmount('<?php // echo $i;                                                                        ?>')" calculations(no) -->
                                            <td id="rate_td<?php echo $i; ?>"><input  <?php if($this->usertypemain!="admin"){ echo "readonly title='Only admins can edit selling price' ";}?>  type="text" min="0" value="<?php echo $jobOrders[$i]->rate_3; ?>" step="0.01" class="form-control-sm" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"  onchange="calcAmount('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                                                                 ?>')" -->
                                               <td id="amout_td<?php echo $i; ?>"><input  <?php if($this->usertypemain!="admin"){ echo "readonly title='Only admins can edit selling price' ";}?> value="<?php echo $jobOrders[$i]->amount_4; ?>"  type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate('<?php echo $i; ?>');calculateDiscount('<?php echo $i; ?>')"  ></td><!--onblur="calcRate('<?php // echo $i;                                                                                ?>')"-->
                                            <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> <?php }?> id="disRate_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01" class="form-control-sm" value="<?php echo $jobOrders[$i]->dis_rate; ?>" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width: 85px;text-align: center;" onchange="calculateDiscount('<?php echo $i; ?>')"  ></td><!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->
                                            <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> <?php }?>  id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="discount_td<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->discount; ?>" id="discount_td<?php echo $i; ?>" style="width: 75px;text-align: right;" onblur="discountTo_calcTotal('<?php echo $i; ?>')" onkeypress="return AllowNumericOnly(event)" readonly></td>
                                            <td id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->sub_tot; ?>" id="totAmout_td<?php echo $i; ?>" style="width: 100px;text-align: right;"  readonly></td>
                                            <td  <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> <?php }?>  id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100px;height: 26px;" >
                                                    <?PHP
                                                    foreach ($classList as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->className ?>" <?php if($jobOrders[$i]->class_13 == $row->className){echo 'selected';} ?>><?PHP echo $row->className ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>
                                            <td  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> <?php }?>  id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100px;height: 26px;" ><option>
                                                        <?PHP
                                                        foreach ($siteList as $row) {
                                                            ?>
                                                        <option value="<?PHP echo $row->siteName ?>" <?php if($jobOrders[$i]->site_15 == $row->siteName){echo 'selected';} ?>><?PHP echo $row->siteName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                    </option> </select></td>
                                            <td  <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> <?php }?>  id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 50px;height: 26px;" >
                                                    <option></option> 
                                                    <?PHP
                                                    foreach ($unitList as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->unitName ?>" <?php if($jobOrders[$i]->unit_15 == $row->unitName){echo 'selected';} ?>><?PHP echo $row->unitName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>
                                            <td class="text-blue text-right">
                                                <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                            </td>
                                            <td hidden="" id="itm_type_td<?php echo $i; ?>"><input hidden="" type="text" class="form-control-sm" name="itm_type_txt<?php echo $i; ?>" id="itm_type_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>
                                            <td class="hide"> <input type="text" id="pr_up<?php echo $i; ?>" name="pr_up<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->up; ?>"/></td>
                                                <!--<td class="hide"> <input type="text" id="pr_qty<?php echo $i; ?>" name="pr_qty<?php echo $i; ?>" value=""/></td>-->
                                                <td class="hide"> <input type="text" id="job_serials<?php echo $i; ?>" name="job_serials<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->serialNo; ?>"/></td>

                                        </tr>
                                         <?php
                                    }
                                    ?> 
                                </tbody>
                            </table>
                            <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                            <button type="button" value="addLines" id="addLines" name="addLines" class=" hide tbn btn-sm btn-success pull-right" style="margin-top: -30px;"><i class="fa fa-eraser"></i> Add Lines</button>
                        </div>
    <input type="hidden" value="<?php  echo $GridLength;   ?>"  class="form-control"  name="rowCount22" id="rowCount" >
    <input hidden="" type="text" id="PerfomaInvoiceLoaded" name="loadPR" value="loadPRR">
<br><br>  <br><br>
                        <div >

                        </div>
                        <div class="col-sm-12 row">
                            <div class="col-sm-2 ">
                                <div class="form-group-sm col-sm-12">
                                    <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" style="text-align:center" name="qty" id="qty" >
                                    <?php echo form_error('qty'); ?>
                                    <!--</div>-->
                                </div>  
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="amount" class=" control-label">Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" style="text-align: right" readonly="" class="form-control" name="amount" id="amount" >
                                    <?php echo form_error('amount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> <?php }?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="discount" class=" control-label"><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" name="discount" id="discount" style="text-align: right" >
                                    <?php echo form_error('discount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> <?php }?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" style="text-align: right" value=""  name="nbtTotal" id="nbtTotal"  style="text-align: right">
                                    <?php echo form_error('nbtTotal'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> <?php }?>">
                                <div class="form-group-sm col-sm-12 ">
                                    <label for="vatAmount" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" name="vatAmount" id="vatAmount" style="text-align: right" >
                                    <?php echo form_error('vatAmount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                    <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                                </div>
                            </div>
                        </div>
<?php } ?><?php if ($show == "header") { ?>
   <div class="box  col-sm-10 well">
                    <input type="hidden" value="sales_return"  name="format" id="format" >
                    <div class="box-header with-border well" >
                        <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                        <div class="">
                            <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->
                            <div class="col-sm-12 row" style="margin-top: -10px;">
                                <!--<div class="col-sm-4">-->

                                <div class="col-sm-4" style="margin-left: -10px;">
                                    <div class="form-group-sm col-sm-12 ">
                                        <label for="venName" class=" control-label">Customer Name&nbsp;<span style="color:red;" >*</span>  </label>
                                        <!--<div class="col-sm-8  ">-->
                                        <select name="venName"  id="venName" required="" class="form-control selectize"  onchange="addNewVender()" >
                                            <option></option>
                                            <option value="AddNew">Add New</option>
                                            <?php
                                            foreach ($customerList as $list) {
                                                ?>
                                                <option  value="<?php echo $list->customer; ?>"<?php if($list->customer == $headerData[0]->cusName){echo 'selected';} ?>><?php echo $list->customer; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <?php echo form_error('venName'); ?>
                                        <!--</div>-->
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="<?php if($cusHList[0]->class=="1"){ ?>form-group-sm col-sm-12 row <?php }else{?> <?php }?>">
                                        <label for="clz" class=" control-label"><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
                                        <!--<div class="col-sm-8">-->
                                        <select name="class"  id="class" class="form-control" onchange="addNewClass()">
                                            <option></option>
                                            <option>Add New</option>
                                            <?php
                                            foreach ($classList as $clases) {
                                                ?>

                                                <option value="<?php echo $clases->className; ?>"<?php if($headerData[0]->class == $clases->className){echo 'selected';} ?>><?php echo $clases->className; ?></option>

                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <?php echo form_error('class'); ?>

                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> <?php }?>">

                                        <label for="site" class="control-label"><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><font color="red"><?php if($this->siteValidate==1){echo "*";}?></font></label>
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
                                                <option value="<?php echo $sites->siteName ?>"<?php if($footerData[0]->footer_cmb == $sites->siteName){echo 'selected';} ?>><?php echo $sites->siteName ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <?php echo form_error('site'); ?>
                                        <!--</div>-->
                                    </div>
                                </div>
                                <!--<div class="col-sm-3">-->
                               <div class="col-sm-2">
                                
<!--									<button data-toggle="modal" data-target="#invoiceLoad" type="button" onclick="loadInvoice();" id="loadINV" name="loadINV" class="btn btn-sm bg-gray"><i class="fa fa-plus"></i> Load Invoice</button>-->
                                   <div class="form-group-sm">
                                       <label for="loadSelect" class="control-label"> Load&nbsp;</label>
                                       <div class="">
                                           <select id="loadINV" class="form-control" name="loadINV" >
                                               <option></option>
                                               <option data-toggle="modal" value="invoice" data-target="#invoiceLoad" onclick="selectLoad('invoice');">Invoice</option>
                                               <option data-toggle="modal" value="cash_invoice" data-target="#cash_invoicelist11" onclick="selectLoad('cash_invoice');">Cash Invoice</option>
<!--                                               <option onclick="loadPI();">Proforma Invoice</option>-->
                                               <!--                                                <option data-toggle="modal" data-target="#jobOrder" onclick="loadJobOrders();">Job Orders</option>
                                                                                               <option data-toggle="modal" data-target="#piInvoice" onclick="loadPI();">Proforma Invoice</option> -->
                                           </select>
                                       </div>
                                   </div>
                                </div>


                                <!--                            </div>
                                                            <div class="col-sm-6  row">-->

                                <!--<div class="col-sm-3 row ">-->  
                                <div class="col-sm-2 row hide">  
                                    <div class="form-group-sm row">
                                        <label for="Fac" class="col-sm-6 control-label">Cancel &nbsp;</label>  

                                        <div class="col-sm-6">
                                            <input type="checkbox"  name="Close" id="Close" >  
                                        </div>
                                    </div>
                                </div>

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
                                <textarea id="address" name="address" class="form-control" placeholder="address" style="width: 171px; height: 84px;" ></textarea>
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
                                <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 171px; height: 84px;" ></textarea>

                            </div> 
                        </div>
                        <div class="col-sm-2 ">                                
                        </div>
                        <div class="col-sm-4 pull-right ">   

                            <div class="col-sm-12 pull-right ">
                                <div class="form-group-sm col-sm-12   ">
                                    <label for="serialno" class=" control-label col-sm-5" style="text-align: left;"> SRTN No&nbsp;<span style="color:red;" ></span></label>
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
                                        <input type="date" class="form-control date-picker" data-date-format="yyyy-mm-dd" readonly value="<?php  echo date("Y-m-d"); //echo $to; ?>"  name="date" id="date" placeholder="" style="background-color: #FFFFFF;">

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
                    <div class="box-header with-border">
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Add Header"><i class="fa fa-minus"></i></button>
                        </div> 
                    </div> 

                    <div class="box-body collapse">
                        
                            <div class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="orderBy" class=" control-label"><?php if($cusHList[0]->orderBytitle==""){ ?>Order By&nbsp; <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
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
                            <div class="<?php if($cusHList[0]->checkedBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="chackedBy" class=" control-label"><?php if($cusHList[0]->checkedBytitle==""){ ?>Checked By&nbsp; <?php }else{ echo htmlentities($cusHList[0]->checkedBytitle); }?> </label>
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

                            <div class="<?php if($cusHList[0]->buyer=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="byer" class=" control-label"><?php if($cusHList[0]->buyertitle==""){ ?>Buyer&nbsp; <?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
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
                        
                        
                            <div class="<?php if($cusHList[0]->shipVia=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="shipVia" class=" control-label"><?php if($cusHList[0]->shipViatitle==""){ ?>Ship Via&nbsp; <?php }else{ echo htmlentities($cusHList[0]->shipViatitle); }?> </label>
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
                                <label for="_pono" class="control-label"><?php if($cusHList[0]->poNotitle==""){ ?>PO No&nbsp; <?php }else{ echo htmlentities($cusHList[0]->poNotitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" name="pono" id="pono">
                                <?php echo form_error('pono'); ?>
                                <!--</div>-->
                            </div>
                            <div class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="other3" class=" control-label"><?php if($cusHList[0]->other3title==""){ ?>Other 3&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" name="other3" id="other3">
                                <?php echo form_error('other3'); ?>
                                <!--</div>-->
                            </div>


                       
                        
                            <div class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_Expectdate" class=" control-label"><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date&nbsp; <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group">
                                    <input type="text" class="form-control date-picker" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                                </div>
                                <?php echo form_error('expectdate'); ?>
                                <!--</div>-->
                            </div>
                           
                            <div class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="jobNo" class=" control-label"><?php if($cusHList[0]->jobNotitle==""){ ?>Job No&nbsp; <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>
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
                                <label for="attent" class=" control-label"><?php if($cusHList[0]->attenttitle==""){ ?>Attent&nbsp; <?php }else{ echo htmlentities($cusHList[0]->attenttitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" name="attent" id="attent">
                                <?php echo form_error('attent'); ?>
                                <!--</div>-->
                            </div>


                       
                        
                            <div class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="terms" class=" control-label"><?php if($cusHList[0]->termstitle==""){ ?>Terms&nbsp; <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>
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
                            <div class="<?php if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_duedate" class="control-label"><?php if($cusHList[0]->dueDatetitle==""){ ?>Due Date&nbsp; <?php }else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group">
                                    <input type="text" class="form-control date-picker" value="<?php echo $to; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                                </div>
                                <?php echo form_error('duedate'); ?>
                                <!--</div>-->
                            </div> 
                        
                        
                            <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="deliverTo" class="control-label"><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To&nbsp; <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" name="deliverTo" id="deliverTo" >
                                <?php echo form_error('deliverTo'); ?>
                                <!--</div>-->
                            </div>
                             <div class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="fob" class=" control-label"><?php if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                                <!--<div class="col-sm-8">-->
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
                        
                        
                            <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="other1" class=" control-label"><?php if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" name="other1" id="other1" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </div>
                             <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_other2" class=" control-label"><?php if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" name="other2" id="other2" >
                                <?php echo form_error('other2'); ?>
                                <!--</div>-->
                            </div>

                        


                    </div>

                    <!--==================================================================================Table====================================-->

                </div>

<?php } ?>

<?php if ($show == "footer") { ?>
 <div class="box-primary">

                        <div class="col-sm-12 row bo">
                            <div class="col-sm-2 ">
                                <div class="form-group-sm col-sm-12">
                                    <label for="currency2" id="currency2" class=" control-label">Ex.Rate&nbsp;  </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" readonly="" style="text-align:right" name="rate" id="rate"  aria-describedby="sizing-addon1">
                                        <span class="input-group-addon" id="currency1"></span>
                                        <input type="hidden" name="currency" id="currency">
                                        <?php echo form_error('ex_rate'); ?>
                                    </div>
                                </div>
                            </div>
                        <!--<div class="col-sm-2 ">

                            <div class="form-group-sm col-sm-12">
                                <label for="currency" class=" control-label">Currency &nbsp;</label>
                                <!--<div class="col-sm-8">--
                                <input type="text" readonly="" class="form-control" value="" name="currency" id="currency" >
                                <?php echo form_error('currency'); ?>
                                <!--</div>--
                            </div>



                        </div>
                            <div class="col-sm-1">                               

                        </div>
                            <div class="col-sm-2">                                

                                <div class="form-group-sm col-sm-12">
                                <label for="rate" class="control-label">Rate&nbsp;</label>
                                <!--<div class="col-sm-8">--
                                <input type="text" class="form-control" style="text-align: right" readonly name="rate" id="rate" onchange="rateForDecimal()" >
                                <?php echo form_error('rate'); ?>
                                <!--</div>--
                            </div>
                        </div>-->

                        
<!--                        <div class="col-sm-3">-->

                            <div class="col-sm-3 row">
                                <label for="cmbAccount" class="control-label">Account &nbsp; </label>
                                <div class="">
                                    <select name="cmbAccount"  id="cmbAccount" class="form-control" style="width: 200px" onchange="get_ID_accordingToSIndex()">
                                        <?php
                                        $item = $accountCmbData['rowCount'];
                                        for ($j = 0; $j < $item; $j++) {
                                            ?>
                                            <option value="<?php echo $accountCmbData[$j]['value']; ?>"<?php if($footerData[0]->account == $accountCmbData[$j]['value']){echo 'selected';} ?>><?php echo $accountCmbData[$j]['text']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
<!--                        </div>-->
                        <div class="col-sm-2 ">
                        </div>

                        <div class="col-sm-offset-3 col-sm-2">
                            <div class="form-group-sm col-sm-12" style="margin-left: 30px;">
                                <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" style="text-align: right;" value="<?php echo  $footerData[0]->amount ?>" name="totAmount" id="totAmount" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                    </div>
                    <!--</div>-->
                    <div class="col-sm-12 row ">
                        <div class="col-sm-3">
                            <div class="form-group-sm col-sm-12">
                                <label for="memo" class="control-label">Memo&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <textarea  class="form-control" name="memo" id="memo" style="width: 507px; height: 88px;" ></textarea>
                                <?php echo form_error('memo'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-3"></div>
                        
                        <!--<div class="col-sm-2"></div>-->

                        <!--<fieldset>-->
                        <div class="col-sm-2">
                             <div class="form-group-sm col-sm-12" style="margin-left: 70px;">
                                <label for="discount_Prsent" class="control-label">Discount %&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input class="form-control" value="<?php echo  $footerData[0]->footer_discount_prsent ?>" name="discount_Prsent" id="discount_Prsent" onblur="calculate_footer_Discount_underPercentage()" style="text-align: right" type="text">
                                                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> <?php }?>" style="margin-left: 70px;">
                                <label for="nbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> % &nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
                                    <option></option>
                                    <option>Add New</option> 

                                    <?php
                                    foreach ($tx_nbt as $nbt) {
                                        ?>
                                        <option value="<?php echo $nbt->rate; ?>"<?php if($footerData[0]->cmb2 == $nbt->rate){echo 'selected';} ?>><?php echo $nbt->rate; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('nbt'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> <?php }?>" style="margin-left: 70px;">
                                <label for="vat" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> %&nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <select name="vat"  id="vat" class="form-control" onchange="calculateVat()">
                                    <option></option>  
                                    <option>Add New</option> 
                                    <?php
                                    foreach ($tx__vat as $vat) {
                                        ?>
                                        <option value="<?php echo $vat->rate; ?>"<?php if($footerData[0]->cmb1 == $vat->rate){echo 'selected';} ?>><?php echo $vat->rate; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('vat'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2">
                             <div class="form-group-sm col-sm-12" style="margin-left: 35px;">
                                <label for="footer_Discount" class="control-label">Discount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input class="form-control" readonly="" value="<?php echo $footerData[0]->footer_discount_prsent; ?>" name="footer_Discount" id="footer_Discount" onchange="totalNBT()" style="text-align: right" type="text">
                                                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> <?php }?>" style="margin-left: 35px;">
                                <label for="txtNbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" readonly="" class="form-control" value="" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right" >
                                <?php echo form_error('txtNbt'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12 <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> <?php }?>" style="margin-left: 35px;">
                                <label for="txtVat" class=" control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" readonly="" class="form-control" value="" name="txtVat" id="txtVat"  style="text-align: right">
                                <?php echo form_error('txtVat'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                         
                        <!--                        </fieldset>-->
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="footer_Discount_Subtotal" class=" control-label">Sub Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input class="form-control" readonly="" value="<?php echo $footerData[0]->footer_discount_subTot; ?>" style="text-align: right" name="footer_Discount_Subtotal" id="footer_Discount_Subtotal" type="text">
                                                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12">
                                
                                <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="<?php echo $footerData[0]->totalAmount2; ?>" style="text-align: right" name="subTot" id="subTot" >
                                <?php echo form_error('subTot'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12">
                                <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="<?php echo $footerData[0]->totalAmount4; ?>"  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                                <?php echo form_error('txtTot'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                    </div>


                </div>



<?php } ?>
