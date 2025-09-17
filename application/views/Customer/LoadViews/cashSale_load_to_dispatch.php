<?php if ($show == "list") { ?>


    <table aria-describedby="my_data_table_load_cashsale_info" role="grid" id="my_data_table_load_cashsale" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive  dataTable no-footer">

        <thead style="background-color: white;">
            <tr role="row"><th aria-label="Serial No: activate to sort column descending" aria-sort="ascending" style="width: 169px;" colspan="1" rowspan="1" aria-controls="my_data_table_load_cashsale" tabindex="0" class="sorting_asc">Serial No</th>
                <th aria-label="User Name: activate to sort column ascending" style="width: 191px;" colspan="1" rowspan="1" aria-controls="my_data_table_load_cashsale" tabindex="0" class="sorting">Name</th>
                <th aria-label="Vendor Name: activate to sort column ascending" style="width: 228px;" colspan="1" rowspan="1" aria-controls="my_data_table_load_cashsale" tabindex="0" class="sorting">Total Value</th>

                <th  aria-label="User Name: activate to sort column ascending" style="width: 191px;text-align: center" colspan="1" rowspan="1" aria-controls="my_data_table_load_cashsale" tabindex="0" class="sorting">Select  <input id="chkAll" type="checkbox" onclick="checkAll()"></th>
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
                $show2 = $this->db->query("SELECT SUM(2_qty) AS 'totalqty' FROM cash_sale3 WHERE serialNo = $id3")->result();
                //                $show2 = $this->db->query("SELECT SUM(`qtyToTransfered`) total2 FROM performainv3 WHERE id=$id2")->result();
                $show = $this->db->query("SELECT SUM(qty) AS 'total2' FROM cash_to_dispatch WHERE cash_serial = $id3")->result();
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
                    <td style="text-align: center" ><input onclick="" type="checkbox" id="chk<?php echo $i ?>"  ></td>
                    <!--                        <td><button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button></td>-->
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
    <div class="modal-footer" style="padding:0;padding-top:15px;">
        <?php if (count($result) > 0) { ?>
            <button type="button" onclick="loadJobOrder_Data();" class="btn bg-maroon" id="load_pi"  data-dismiss="modal">Load Cash Invoice</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <?php } ?>
        <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> -->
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
    <div class="" style="margin-top: 5px;">
        <div class="col-sm-12 well" style=" max-width: 450; overflow-x: scroll;">    <!--max-height: 300px; overflow-y: scroll;-->
            
            <table id="my_data_table_3invoice" name="my_data_table_3invoice" class="table table-bordered table-striped table-hover table-responsive ">
                    
                <thead style="background-color: white; " class="form-group-sm">
                    <tr>
                        <th style="text-align: center;width: 20%;">Item Code</th>
                        <th style="text-align: center;width: 25%;">Description</th>
                        <th style="text-align: center;width: 10%;">Onhand</th>
                        <th style="text-align: center;width: 10%;">Qty</th>
                        <th style="text-align: center" class="hide">Rate</th>
                        <th style="text-align: center" class="hide">Amount</th>
                        <th <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount%&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>   
                        <th <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?></th>     
                        <th class="hide">Total</th>
                        <th <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> <?php }?>><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></th>   
                        <th <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> <?php }?>><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?></th>   
                        <th <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->unittitle==""){ ?>Unit&nbsp; <?php }else{ echo htmlentities($cusHList[0]->unittitle); }?></th>      
                        <th style="text-align: center;width: 3%;"></th>   
                        <th class="hide">item_Type</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        $qty22 = 0;
                        $item = $itemCmbData['rowCount'];
                        $GridLength = $jobOrders_gridLecgth;
                        for ($i = 0; $i < $GridLength; $i++) {
                            
                            $id6 = $this->db->escape($jobOrders[$i]->up);
                            //  echo $id6;
                            $show66 = $this->db->query("SELECT SUM(qty) AS 'total2' FROM cash_to_dispatch WHERE cash_up = $id6")->result();
                            // print_R($show66);
                            $qty22    =$jobOrders[$i]->qty_2 - $show66[0]->total2;
                            // echo $qty22; 
                            $totalQty += $jobOrders[$i]->qty_2;
                            // $totalAmount += $jobOrders[$i]->amount_4;
                            // $totalDiscount += $jobOrders[$i]->discount_6;
                            // $totalTotal += $jobOrders[$i]->sub_tot_7;

                            // $data = print_r($jobOrders, true);
                            // echo '<pre>';
                            // echo $data;
                            // echo '</pre>';

                            $onHand  = 0;
                            // $item=$this->db->escape($jobOrders[$i]->item_code);
                            $site=$this->db->escape($jobOrders[$i]->site);
                            $onHand =  $this->db->query("CALL on_hand_for_site('".$jobOrders[$i]->item_code."',$site)")->result();
                            $onHand = (double)$onHand[0]->on_hand;
                            $this->db->free_db_resource();
                            

                    ?>
                        <tr>
                            <td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items selectize" id="itemCode_se<?php echo $i; ?>"  style="width: 100%;height:30px;" onclick="//setItem('<?php echo $i; ?>')" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"> <!-- onchange="getDataTblOtherDetails-->
                                    <option></option>
                                    <?php  for ($j = 0; $j < $item; $j++) { ?>
                                    <option value="<?php  echo $itemCmbData[$j]['value']?>"<?php if($jobOrders[$i]->item_code == $itemCmbData[$j]['value']){echo 'selected';} ?>><?php  echo $itemCmbData[$j]['text']; ?></option>
                                    <?PHP  } ?>
                                </select>
                            </td>
                            <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="width: 100%;height:30px;"  ><?php echo $jobOrders[$i]->description ?></textarea>  </td>
                            <td id="onHand_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="onHand_txt<?php echo $i; ?>" id="onHand_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" value="<?php echo $onHand; ?>" max="<?php echo $onHand; ?>" ></td>
                            <td id="qty_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01" class="form-control-sm" name="qty_txt<?php echo $i; ?>"  max="<?php echo $qty22; ?>" value="<?php echo $qty22; ?>" id="qty_txt<?php echo $i; ?>" style="width: 100%;text-align: center;" onchange="calcAmount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                              ?>')" calculations(no) -->
                                <td class="hide" id="rate_td<?php echo $i; ?>"><input type="number" min="0" step="0.01" class="form-control-sm" name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calcAmount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                                                                       ?>')" -->
                                <td class="hide" id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calcRate('<?php echo $i; ?>')"  ></td><!--onblur="calcRate('<?php // echo $i;                                                                                      ?>')"-->
                                <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?> id="disRate_td<?php echo $i; ?>"> <input type="number" min="0" step="0.01" class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width: 100%;text-align: right;" onchange="calculateDiscount('<?php echo $i; ?>')"  ></td><!-- onchange="calculateDiscount('<?php echo $i; ?>')"-->
                            <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?>hidden <?php }?>  id="discount_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width: 100%;text-align: right;"  ></td>
                            <td class="hide" id="totAmout_t<?php echo $i; ?>"><input type="text" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" style="width: 100%;text-align: right;"  ></td>
                            <td  <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> <?php }?>  id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100%;height:30px;" >
                                    <?PHP
                                    foreach ($classList as $row) {
                                        ?>
                                        <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                        <?PHP
                                    }
                                    ?>
                                </select></td>
                            <td  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> <?php }?>  id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100%;height:30px;" ><option>
                                        <?PHP
                                        foreach ($siteList as $row) {
                                            ?>
                                        <option value="<?PHP echo $row->siteName ?>" <?php if($jobOrders[$i]->site == $row->siteName){echo 'selected';} ?> ><?PHP echo $row->siteName ?></option>
                                        <?PHP
                                    }
                                    ?>
                                    </option> </select></td>
                            <td  <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>  id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 100%;height:30px;" >
                                    <option></option>    
                                <?PHP
                                    foreach ($unitList as $row) {
                                        ?>
                                        <option value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
                                        <?PHP
                                    }
                                    ?>
                                </select></td>
                            <td class="text-blue text-center">
                                <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                            </td>
                            <td class="hide" id="itm_type_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="itm_type_txt<?php echo $i; ?>" id="itm_type_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>


                        </tr>

                        <td class="hide"> <input type="text" id="pr_up<?php echo $i; ?>" name="pr_up<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->up; ?>"/></td>
                        <!--<td class="hide"> <input type="text" id="pr_qty<?php echo $i; ?>" name="pr_qty<?php echo $i; ?>" value=""/></td>-->
                        <td class="hide"> <input type="text" id="job_serials<?php echo $i; ?>" name="job_serials<?php echo $i; ?>" value="<?php echo $jobOrders[$i]->serialNo; ?>"/></td>
                    
                    <?php
                        }
                    ?> 

                </tbody>

            </table>

            <p id="tblRowCounting">Showing 1 to <span id="tblRowCounting1">2</span> of <span id="tblRowCounting2">2</span> entries</p>
                                
            <button type="button" value="addLines" id="addLines" name="addLines" class=" hide tbn btn-sm btn-success pull-right" style="margin-top: -30px;"><i class="fa fa-eraser"></i> Add Lines</button>
            
            
            <div class="col-sm-2 hidden">
                <div class="form-group-sm col-sm-12">
                    <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                    <!--<div class="col-sm-8">-->
                    <input type="text" class="form-control" readonly="" value="<?php echo  number_format($totalQty, '2', '.', ',');?>" style="text-align:center" name="qty" id="qty" >
                    <?php echo form_error('qty'); ?>
                    <!--</div>-->
                </div>
            </div>

        </div>

    </div>      

    <input type="hidden" value="<?php  echo $GridLength;   ?>"  class="form-control"  name="rowCount22" id="rowCount" >
    <input hidden="" type="text" id="PerfomaInvoiceLoaded" name="loadPR" value="loadPRR">

<?php } ?><?php if ($show == "header") { ?>

    <div class="box-body " style="background-color:#FFF;">

        <input type="hidden" value="Invoice"  name="format" id="format" >

        <div class="" >
            <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
            <div class="">
                <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->
                <div class="col-sm-12" style="padding-left: 10px;padding-right: 10px;">
                    <!--<div class="col-sm-4">-->

                    <div class="col-sm-4" style="padding-left: 0px;padding-right: 3px;">
                        <div class="form-group-sm ">
                            <label for="venName" class=" control-label">Customer Name&nbsp;<span style="color:red;" >*</span>  </label>
                            <!--<div class="col-sm-8  ">-->
                            <select name="venName"  id="venName" class="form-control selectize" required="" oninvalid="this.setCustomValidity('Please Select Customer Name')" onchange="addNewVender()" >
                                <option></option>
                                <option value="AddNew">Add New</option>
                                <?php
                                foreach ($customerList as $list) {
                                    ?>
                                    <option  value="<?php echo $list->customer; ?>"<?php if($headerData[0]->cusName == $list->customer){echo 'selected';} ?>><?php echo $list->customer; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('venName'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="form-group-sm col-sm-3">
                        <div class="">
                            <label for="clz" class=" control-label"><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
                            <!--<div class="col-sm-8">-->
                            <select name="class"  id="class" class="form-control" onchange="addNewClass()">
                                <option></option>
                                <option>Add New</option>
                                <?php
                                foreach ($classList as $clases) {
                                    ?>

                                    <option value="<?php echo $clases->className; ?>" <?php if($headerData[0]->class == $clases->className){echo 'selected';} ?>><?php echo $clases->className; ?></option>

                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('class'); ?>
                        </div>
                    </div>

                    <div class="form-group-sm col-sm-3">
                        <div class="">

                            <label for="site" class="control-label"><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><font color="red"><?php //if($this->siteValidate==1){echo "*";}?></font> </label>
                            <!--<div class="col-sm-8">-->
                            <select name="site"  id="site" class="form-control" onchange="addNewSite();updateAllonHand();" <?php //if($this->siteValidate==1){echo " required";}?> >
                                <option></option>
                                <!--<option>Add New</option>-->
                                <?php if($_SESSION['session_user_data']['userAssignSite']>0){?>
                                    <option disabled="true">Add New</option>
                                <?php }else{?>
                                    <option>Add New</option>

                                <?php }?>
                                <?php foreach ($siteList as $sites) { ?>
                                    <option value="<?php echo $sites->siteName ?>" <?php if($footerData[0]->footer_cmb == $sites->siteName){echo 'selected';} ?> ><?php echo $sites->siteName ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php echo form_error('site'); ?>
                            <!--</div>-->
                        </div>
                    </div>

                    <div class="col-sm-2 pull-right">
                        <div class="form-group-sm">
                            <label for="loadSelect" class="control-label"> Load&nbsp;</label>
                            <div class="">
                                <select id="loadInvoice" class="form-control" onchange="selectLoad(this.value);" name="loadInvoice" >
                                    <option></option>
                                    <option data-toggle="modal" value="invoice" >Invoice</option>
                                    <option data-toggle="modal" value="cash" >Cash Invoice</option>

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

            <div class="col-sm-4">
                <div class="form-group-sm">
                    <label for="add" class="control-label">
                        Address &nbsp;
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="address" name="address" class="form-control" placeholder="address" style="width: 100%; height: 84px;" ><?php echo $headerData[0]->Address; ?></textarea>
                    <?php // echo form_error('address'); ?>
                    <!--</div>-->
                </div> 
            </div>

            <div class="col-sm-3  ">
                <div class="form-group-sm">
                    <label for="deliverDestination" class="control-label">
                        Delivery Destination
                    </label>
                    <!--<div class="col-sm-8">-->
                    <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination" style="width: 100%; height: 84px;" ><?php echo $midData[0]->del_destination; ?></textarea>
                </div> 
            </div>

            <div class="col-sm-3">                                
            </div>

            <div class="col-sm-2 pull-right ">
                
                <div class="">
                    <div class="form-group-sm    ">
                        <label for="serialno" class=" control-label " style="text-align: left;"> DN No&nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="">
                            <input type="text" readonly class="form-control " style="text-align: right;margin-bottom: 12px;" value="<?php echo $serialNo; ?>"  name="serialno" id="serialno" placeholder="">

                        </div>
                        <?php echo form_error('serialno'); ?>
                        <!--</div>-->
                    </div>
                    <div class="form-group-sm   ">
                        <label for="date" class=" control-label " style="text-align: left;"> Date &nbsp;<span style="color:red;" ></span></label>
                        <!--<div class="col-sm-8 ">-->
                        <div class="">
                            <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd" readonly value="<?php  echo date("Y-m-d"); //echo $headerData[0]->date; ?>"  name="date" id="date" placeholder="" style="background-color: #FFFFFF;">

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

        <div class="box-body">

            <div class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="orderBy" class=" control-label"><?php if($cusHList[0]->orderBytitle==""){ ?>Order By <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
                <!--<div class="col-sm-8">-->
                <select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($orderBy as $row) {
                        ?>

                        <option <?php if( $row->name==$midData[0]->order_by){ ?> selected="" <?php }?>  value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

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
                    <option>Add New</option>
                    <?php
                    foreach ($cheakBy as $row) {
                        ?>

                        <option <?php if( $row->name==$midData[0]->checked_by){ ?> selected="" <?php }?>  value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('chackedBy'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->buyer=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="byer" class=" control-label"><?php if($cusHList[0]->buyertitle==""){ ?>Buyer <?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
                <!--<div class="col-sm-8">-->
                <select name="byer"  id="byer" class="form-control" onchange="addNewByear()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($byer as $row) {
                        ?>

                        <option <?php if( $row->cusInitial==$midData[0]->buyer){ ?> selected="" <?php }?>
                            value="<?php echo $row->cusInitial; ?>"><?php echo $row->cusName; ?></option>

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

                        <option <?php
                        if ($midData[0]->ship_via == $row->name) {
                            echo 'selected';
                        }
                        ?> value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>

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
                <input type="text" class="form-control" name="pono" id="pono" value="<?php echo $midData[0]->po_no;?>">
                <?php echo form_error('pono'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="other3" class=" control-label"><?php if($cusHList[0]->other3title==""){ ?>Other 3&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="other3" id="other3" value="<?php echo $midData[0]->other3;?>">
                <?php echo form_error('other3'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_Expectdate" class=" control-label"><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                <!--<div class="col-sm-8 ">-->
                <div class=" input-group w-100">
                    <input type="text" class="form-control date-picker" value="<?php echo $midData[0]->expected; ?>" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                </div>
                <?php echo form_error('expectdate'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="jobNo" class=" control-label"><?php if($cusHList[0]->jobNotitle==""){ ?>Job No <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>
                <!--<div class="col-sm-8">-->
                <select name="jobNo"  id="jobNo" class="form-control" onchange="addJobNo()">
                    <option></option>
                    <option>Add New</option>
                    <?php foreach ($jobNo as $jobs) { ?>
                        <option <?php
                        if ($midData[0]->job_no == $jobs->jobNo) {
                            echo 'selected';
                        }
                        ?> value="<?php echo $jobs->jobNo ?>"><?php echo $jobs->jobNo ?></option>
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
                <input type="text" class="form-control" name="attent" id="attent" value="<?php echo $midData[0]->expected; ?>">
                <?php echo form_error('attent'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="terms" class=" control-label"><?php if($cusHList[0]->termstitle==""){ ?>Terms&nbsp; <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>
                <!--<div class="col-sm-8">-->
                <select name="terms"  id="terms" class="form-control" onchange="addTerms()">
                    <option></option>
                    <option>Add New</option>
                    <?php
                    foreach ($terms as $row) {
                        ?>

                        <option <?php
                        if ($midData[0]->terms == $row->terms) {
                            echo 'selected';
                        }
                        ?> value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>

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
                <div class=" input-group">
                    <input type="text" class="form-control date-picker"  value="<?php echo $midData[0]->due_date; ?>" data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                </div>
                <?php echo form_error('duedate'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="fob" class=" control-label"><?php if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="fob" id="fob" value="<?php echo $midData[0]->FOB; ?>">
                <?php echo form_error('fob'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="deliverTo" class="control-label"><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To&nbsp; <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="deliverTo" id="deliverTo" value="<?php echo $midData[0]->deliver_to; ?>">
                <?php echo form_error('deliverTo'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="other1" class=" control-label"><?php if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="other1" id="other1" value="<?php echo $midData[0]->other1; ?>">
                <?php echo form_error('other1'); ?>
                <!--</div>-->
            </div>

            <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                <label for="_other2" class=" control-label"><?php if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" name="other2" id="other2" value="<?php echo $midData[0]->other2; ?>">
                <?php echo form_error('other2'); ?>
                <!--</div>-->
            </div>
        
        </div>
           
    </div>

    <!--==================================================================================Table====================================-->

    <!-- </div> -->

<?php } ?>

<?php if ($show == "footer") { ?>

    <div class="col-sm-12 row hide">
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

        <div class="col-sm-4">
            <div class="form-group-sm col-sm-12 hide">
                <label for="cmbAccount" class="control-label">Account &nbsp; </label>
                <!--<div class="col-sm-8">-->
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
                <!--</div>-->
            </div>

        </div>

        <div class="col-sm-2">                               

        </div>

        <div class="col-sm-2 ">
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

            <div class="form-group-sm col-sm-12">
                <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" readonly="" style="text-align: right;" value="<?php echo $footerData[0]->totalAmount ?>" name="totAmount" id="totAmount" >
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

    <!-- </div> -->

    <div class="col-sm-12 row " style="margin-top: 10px;">

        <div class="col-sm-6">
            <div class="form-group-sm col-sm-12">
                <label for="memo" class="control-label">Memo&nbsp;</label>
                <!--<div class="col-sm-8">-->
                <textarea  class="form-control" name="memo" id="memo" style="width: 100%; height: 88px;" ><?php echo $headerData[0]->memo ?></textarea>
                <?php echo form_error('memo'); ?>
                <!--</div>-->
            </div>
        </div>

        <!--<div class="col-sm-2"></div>-->
        <!--<div class="col-sm-2"></div>-->

        <!--<fieldset>-->
        <div class="col-sm-2 hide">
            <div class="form-group-sm col-sm-12  " style="margin-left: 70px;">
                <label for="nbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> % &nbsp; </label>
                <!--<div class="col-sm-8">-->
                <select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
                    <option></option>
                    <option>Add New</option> 

                    <?php
                    foreach ($tx_nbt as $nbt) {
                        ?>
                        <option value="<?php echo $nbt->rate; ?>" <?php if($footerData[0]->cmb2 == $nbt->rate){echo 'selected';} ?>><?php echo $nbt->rate; ?></option>
                        <?php
                    }
                    ?>
                </select>
                <?php echo form_error('nbt'); ?>
                <!--</div>-->
            </div>
            <div class="form-group-sm col-sm-12  " style="margin-left: 70px;">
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
        <div class="col-sm-2 hide">
            <div class="form-group-sm col-sm-12  " style="margin-left: 35px;">
                <label for="txtNbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" readonly="" value="<?php echo $footerData[0]->NBT_Tot ?>" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right" >
                <?php echo form_error('txtNbt'); ?>
                <!--</div>-->
            </div>
            <div class="form-group-sm col-sm-12 " style="margin-left: 35px;">
                <label for="txtVat"  class=" control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?></label>
                <!--<div class="col-sm-8">-->
                <input type="text" readonly="" class="form-control" value="<?php echo $footerData[0]->taxAmount ?>" name="txtVat" id="txtVat"  style="text-align: right">
                <?php echo form_error('txtVat'); ?>
                <!--</div>-->
            </div>
        </div>
        <!--                        </fieldset>-->
        <div class="col-sm-2 hide">
            <div class="form-group-sm col-sm-12">
                <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                <!--<div class="col-sm-8">-->
                <input type="text" readonly="" class="form-control" value="<?php echo $footerData[0]->totalAmount2 ?>" style="text-align: right" name="subTot" id="subTot" >
                <?php echo form_error('subTot'); ?>
                <!--</div>-->
            </div>
            <div class="form-group-sm col-sm-12">
                <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                <!--<div class="col-sm-8">-->
                <input type="text" class="form-control" readonly="" value="<?php echo $footerData[0]->totalAmount4 ?>"  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                <?php echo form_error('txtTot'); ?>
                <!--</div>-->
            </div>
        </div>

    </div>

    </div>

    <div class="box-footer" >
        <!--                    <div class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">-->
        <div class="col-sm-12 btn-toolbar  " style="margin-top: 0px;">
            <button type="submit" value="remove" name="remove" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
            <button type="submit" onclick="document.getElementById('invoice').target=''" value="submit" name="submit" class="btn btn-info  pull-right "><i class="fa fa-arrow-circle-up" style="position: static"></i> Save</button>
            <button class="btn btn-default pull-right  " onclick="document.getElementById('invoice').target=''" name="print_preview" id="print_preview" value="print_preview" type="submit"><i style="position: static" class="fa fa-print"></i> Save & Print</button>
            <!--                        </div>-->
        </div>
    </div>

<?php } ?>
