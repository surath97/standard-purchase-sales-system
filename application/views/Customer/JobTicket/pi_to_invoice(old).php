<?php if($show=="list"){
    
    ?>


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
                                        
                                        <?php $i=0;
                                        
                                        foreach($result as $row){
                                            $id2    =   $row->id;
                                            $id3    =   $row->serialNo;
											$id2	=	$this->db->escape((int)$id2);
											$id3	=	$this->db->escape($id3);
                                           // $show=$this->db->query("SELECT `qtyToTransfered` FROM performainv3 WHERE qtyToTransfered>0 AND id='$id2'")->result();
                                        $show2=$this->db->query("SELECT SUM(`qtyToTransfered`) total2 FROM performainv3 WHERE id=$id2")->result();
                                            $show=$this->db->query("SELECT piId,SUM(qty) AS totalqty FROM pi_transfer WHERE piId=$id3")->result();
                                       
										if(($show2[0]->total2-$show[0]->totalqty)>0){
                                            ?>
                                        
                                                  <tr id="row<?php echo $i;?>">
<td ><?php echo $row->serialNo; ?></td>
<td><?php echo $row->cusName; ?></td>
<td  style="text-align:right"><?php $realcost=0;
//                                            if($row->real_cost>$row->real_cost2){
//                                                $realcost=$row->real_cost;
//                                            
//                                            }else{
//                                                $realcost=$row->real_cost2;
//                                            }
//                   
//                                            echo $row->real_cost."<BR>";
//                                            echo $row->real_cost2."<BR>";

                                            
                                            echo number_format($row->totalAmount4,2); ?></td>
<td><button type="button" onclick="LoadPIData(this.id);" class="btn bg-maroon" id="<?php echo $row->id; ?>" style="width:100%;" data-dismiss="modal">Load</button></td>
<td hidden><input type='hidden' value='<?php echo $row->serialNo;?>' id='serialno<?php echo $row->id;?>' name='serialno<?php echo $row->id;?>' /></td>
</tr>                                      
                   
<?php
$i++;
                                        } }?>
        </tbody></table>

<?php } ?>
<input type="hidden" value="<?php echo count($tblItems);?>"  class="form-control"  name="rowCount" id="rowCount" >   
<?php if($show=="joborder3"){



//echo print_r($get_invoice3_table[0]);?>
 <div class="box-body col-sm-12">
                    <!--                    <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-table fa-fw"></i> Table</h3>
                                        </div> -->
                    <div class=" panel panel-body well ">                       
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                        <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                            <table id="my_data_table_3" name="my_data_table_3invoice" class="table table-bordered table-striped table-hover table-responsive ">

                                <thead style="background-color: white; " class="form-group-sm">
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Description</th>
                                         <th>OnHand</th>
                                        <th>Qty</th>
                                        <th>Rate</th>
                                        <th>Amount</th>   
										<th <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount%&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>   
                                        <th <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?></th>     
                                        <th>Total</th>   
                                        <th <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></th>   
                                        <th <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?></th>   
                                        <th <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->unittitle==""){ ?>Unit&nbsp; <?php }else{ echo htmlentities($cusHList[0]->unittitle); }?></th>      
                                        <th></th>   
                                        <th hidden=""></th>   
<!--<th>Action </th>--><th hidden=""></th> 
                                    </tr>
                                </thead>
                                <tbody >
  <?php
                                    $numInvoice = count($tblItems);
//    print_r($tblItems);
//    echo "AAAAAAAAAA";
                                    $item = $itemCmbData['rowCount'];
$site_sel='';
                                    $qtyy=0;
                                    $amount0=0;
                                    $tot0=0;
                                    $disc0=0;
                                    $amount2=0;
                                    $z=0;
                                    for ($i = 0; $i < $numInvoice; $i++) {
                                                $subTot =   0;
                                                $totAm  =   0;
                                                $total  =   0;
                                                $vat2    =   0;
                                                $nbt2    =   0;
                                                
                                                $id3=$this->db->escape($tblItems[$i]->serialNo);
												 $show=$this->db->query("SELECT SUM(`qty`) total2 FROM pi_transfer WHERE piId=$id3")->result();
                                       
									   
                                                $rate   =$tblItems[$i]->rate_3;
                                        
                                                 $qty    =(int)$tblItems[$i]->qtyToTransfered-$show[0]->total2;
                                        
                                                $realamount1=$rate*$qty;
                                        
                                                $amount = $rate * $qty;
                                        
                                                $amount0+=$tblItems[$i]->amount_4;
                                                $amount2+=$amount;
                                                $qtyy   +=$qty;
                                        

                                                $totAm  =   $tot;

                                                $subTot = $tot+$nbt2;
                                                $total = $amount2;
//                                        echo $tblItems[$i]->qtyToTransfered;
//                                        echo $i;
//                                        print_r($tblItems);
                                                if((int)$qty>0){
//                                                    echo "IN";
                                        ?>
                                    
                                        <tr>
                                            
<!--                                            <input type="hidden" name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php echo $i; ?>"  style="width: 125px" value="<?php echo $tblItems[$i]->item; ?>" />-->
                                                
                                            <td id="itemCode2_td<?php echo $i; ?>" ><select disabled name="itemCode2_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode2_se<?php echo $i; ?>"  style="width: 125px" onchange="getDataTblOtherDetails('<?php echo $i; ?>');">  <!--onchange="getDataTblOtherDetails-->
                                                    <option></option>

                                                    <?php for ($j = 0; $j < $item; $j++) { ?>

                                                        <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php
                                                        if ($tblItems[$i]->item == $itemCmbData[$j]['value']) {
                                                            echo 'selected';
                                                        }
                                                        ?>><?php echo $itemCmbData[$j]['text']; ?></option>

                                                    <?PHP } ?>

                                                    <!--<option></option>-->


                                                </select></td><td hidden="" id="itemCode_td<?php echo $i; ?>" ><select  name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php echo $i; ?>"  style="width: 125px;display:none;" onchange="getDataTblOtherDetails('<?php echo $i; ?>');">  <!--onchange="getDataTblOtherDetails-->
                                                    <option></option>

                                                    <?php for ($j = 0; $j < $item; $j++) { ?>

                                                        <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php
                                                        if ($tblItems[$i]->item == $itemCmbData[$j]['value']) {
                                                            echo 'selected';
                                                        }
                                                        ?>><?php echo $itemCmbData[$j]['text']; ?></option>

                                                    <?PHP } ?>

                                                    <!--<option></option>-->


                                                </select></td>
                                            <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9"  ><?php echo $tblItems[$i]->des_1; ?></textarea>  </td>
                                            
                                           <td id="onHand_td<?php echo $i; ?>">
                                            <input id="onHand_input<?php echo $i; ?>" readonly="" name="onHand_input<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:80px;text-align:center" type="text"> 
                                            </td>                                                                                                                                     
                                            <td id="qty_td<?php echo $i; ?>"> <input type="number" max="<?php echo (double)$qty; ?>" value="<?php echo (double)$qty; ?>" min="1" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width: 65px;text-align: center;" onchange="calcAmount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                                        ?>')" calculations(no) -->
                                            <td id="rate_td<?php echo $i; ?>"><input type="text"  value="<?php echo number_format($rate, '2', '.', ','); ?>" min="0" step="0.01" class="form-control-sm"  name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onchange="calcAmount('<?php echo $i; ?>')" onblur="gridFieldFor_decimalPoint('rate_txt<?php echo $i; ?>')"></td><!--onblur="calcAmount('<?php // echo $i;       ?>')" -->
                                            <td id="amout_td<?php echo $i; ?>"><input type="text"  value="<?php echo number_format($realamount1, '2', '.', ','); ?>" class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onchange="calcRate('<?php echo $i; ?>')" onblur="gridFieldFor_decimalPoint('amount_txt<?php echo $i; ?>')" ></td>
                                            <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?> id="disRate_td<?php echo $i; ?>"> <input type="text" value="<?php echo number_format(0, '2', '.', ','); ?>" min="0" step="0.01" class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onchange="calculateDiscount('<?php echo $i; ?>')"  onblur="gridFieldFor_decimalPoint('discountRate_txt<?php echo $i; ?>')"></td>
                                            <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>  id="discount_t<?php echo $i; ?>"><input type="text" value="<?php echo number_format(0, '2', '.', ','); ?>" class="form-control-sm" name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width: 75px;text-align: right;"  onblur="gridFieldFor_decimalPoint('discount_td<?php echo $i; ?>')" ></td>
                                            <td id="totAmout_t<?php echo $i; ?>"><input type="text" value="<?php echo number_format($realamount1, '2', '.', ','); ?>" class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" style="width: 100px;text-align: right;" onblur="gridFieldFor_decimalPoint('totAmout_td<?php echo $i; ?>')"  ></td>
                                            <td  <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?>  id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100px" > 
                                                    <?PHP
                                                    foreach ($classList as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->className ?>"><?PHP echo $row->className ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>
                                            <td  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>  id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100px" ><option value="<?php echo $getFooter[0]->footer_cmb; ?>"><?php echo htmlentities($tblItems[$i]->site_16); ?></option>  
                                                        <?PHP
                                                        foreach ($siteList as $row) {
                                                            ?>
                                                        <option value="<?PHP echo $row->siteName ?>"><?PHP echo $row->siteName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                    </select></td>
                                            <td  <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>  id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 50px" >
                                                    <option></option> 
                                                    <?PHP
                                                    foreach ($unitList as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->unitName ?>"><?PHP echo $row->unitName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>
                                            <td class="text-blue text-right">
                                                <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                            </td>
                                            <td hidden="" id="itm_type_td<?php echo $i; ?>"><input type="text" value="<?php echo $tblItems[$i]->type; ?>"  class="form-control-sm" name="itm_type_txt<?php echo $i; ?>" id="itm_type_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>
                                            <td hidden="" id="up_td<?php echo $i; ?>"><input type="hidden" value="<?php echo $tblItems[$i]->up; ?>" class="form-control-sm" name="up<?php echo $i; ?>" id="up<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>
                                            

                                        </tr> 
                                        <?php
                                    }}
                                    ?> </tbody> </table></div>
                    
                    
                    <div class="col-sm-12 row">
                            <div class="col-sm-2 ">
                                <div class="form-group-sm col-sm-12">
                                    <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" value="<?php echo  number_format($qtyy, '2', '.', ',');?>" style="text-align:center" name="qty" id="qty" >
                                    <?php echo form_error('qty'); ?>
                                    <!--</div>-->
                                </div>  
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="amount" class=" control-label">Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" style="text-align: right" readonly="" value="<?php echo  number_format($tot, '2', '.', ',');?>"class="form-control" name="amount" id="amount" >
                                    <?php echo form_error('amount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="discount" class=" control-label"><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" name="discount" value="<?php echo  number_format($disc0, '2', '.', ',');?>" id="discount" style="text-align: right" >
                                    <?php echo form_error('discount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" style="text-align: right" value="<?php echo $nbt2;// echo  number_format($get_invoice4_footer[0]->totalAmount1, '2', '.', ',');?>"  name="nbtTotal" id="nbtTotal"  style="text-align: right">
                                    <?php echo form_error('nbtTotal'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12 ">
                                    <label for="vatAmount" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" readonly="" value="<?php echo $vat2;//echo  number_format($get_invoice4_footer[0]->totalAmount3, '2', '.', ',');?>" name="vatAmount" id="vatAmount" style="text-align: right" >
                                    <?php echo form_error('vatAmount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>-->
                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                                </div>
                            </div>
                        </div>
                    
                    </div></div>

<div class="col-sm-12 row">
                        <div class="col-sm-2 ">

                            <div class="form-group-sm col-sm-12">
                                <label for="currency" class=" control-label">Currency &nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control"  readonly="" value="<?php echo $currencydata[0]->curanName; ?>" name="currency" id="currency"  >
                                <?php echo form_error('currency'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-1">   
                            <!--<div class="col-sm-2">-->

                            <div class="form-group-sm col-sm-">
                                <label for="rate" class="control-label">Rate&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo number_format($currencydata[0]->rate, '2', '.', ','); ?>"  name="rate" id="rate" >
                                <?php echo form_error('rate'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-3">     
                            <div class="form-group-sm col-sm-12">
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
<!--
                            <div class="form-group-sm col-sm-12 <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <label for="site" class="control-label"><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><span style="color:red;" >*</span>  </label>
                                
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

                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input readonly type="text" class="form-control" style="text-align: right;" value="<?php echo number_format($total,2);//echo $get_invoice4_footer[0]->totalAmount4; ?>"  name="totAmount" id="totAmount" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                    </div>
                    <!--</div>-->
                    <div class="col-sm-12 row ">
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12">
                                <label for="memo" class="control-label">Memo&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <textarea  class="form-control" name="memo" id="memo" style="width: max-content" ><?php echo $tblHeader[0]->memo; ?></textarea>
                                <?php echo form_error('memo'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <!--<div class="col-sm-2"></div>-->
                        <!--<div class="col-sm-2"></div>-->

                        <!--<fieldset>-->
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <label for="nbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> % &nbsp; </label>
                                <!--<div class="col-sm-8">-->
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
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <label for="vat" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> %&nbsp; </label>
                                <!--<div class="col-sm-8">-->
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
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <label for="txtNbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control"  name="txtNbt" id="txtNbt" value="<?php  echo $nbt2;//echo $get_invoice4_footer[0]->taxAmount; ?>" onchange="totalNBT()" style="text-align: right" >
                                <?php echo form_error('txtNbt'); ?>
                                <!--</div>-->
                            </div>
                            
                            <?php // echo '<pre>'; echo $get_invoice4_footer[0]->totalAmount3; exit();   ?>
                            <div class="form-group-sm col-sm-12 <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <label for="txtVat" class=" control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php  echo $vat2;//echo $get_invoice4_footer[0]->taxAmount; ?>" name="txtVat" id="txtVat"  style="text-align: right">
                                <?php echo form_error('txtVat'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <!--                        </fieldset>-->
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input readonly type="text" class="form-control" value="<?php echo number_format($total,2);//echo $get_invoice4_footer[0]->subTotal; ?>" style="text-align: right" name="subTot" id="subTot" >
                                <?php echo form_error('subTot'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12">
                                <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input readonly type="text" class="form-control" readonly="" value="<?php echo number_format($total,2);//echo $get_invoice4_footer[0]->totalAmount; ?>"  style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                                <?php echo form_error('txtTot'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                    </div>


                </div>
                <!--=========End Table footer============-->
                <div class="box-footer" >
                       <div class="col-sm-6 btn-toolbar" ></div>
                        <div class="col-sm-6 btn-toolbar" >
                            <br>
                            <hr>
                            <!--<div class="col-sm-6 btn-toolbar"></div>-->                      
                            <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>

                            <?php // if ($savePremision) { ?>
                            <button type="submit" value="print" id="print" name="print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>
                            <button type="submit" value="sv_c" name="save_close" class="btn btn-success pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & Close</button>
                            <button type="submit"  value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save & New</button>
                            <?php // } else {
                            ?>
                            <!--<button type="submit" value="submit" disabled name="submit" class="btn btn-info pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Save</button>-->
                            <?php // }
                            ?>
                            <!--</div>-->
                        </div>
                </div>

                                        
<?php } ?><?php if($show=="header"){?>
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
                                        <option data-toggle="modal" data-target="#jobTicket" onclick="loadJobTickets();">Job Ticket</option>
                                        <option data-toggle="modal" data-target="#piInvoice" onclick="loadPI();">PI</option>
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
                                <?php // echo form_error('address'); ?>
                                <!--</div>-->
                            </div> 

                        </div>
                        <div class="col-sm-3  ">
                            <div class="<?php if($cusHList[0]->class=="1"){ ?>form-group-sm col-sm-12 row <?php }else{?> hidden<?php }?>">
                                <label for="clz" class=" control-label"><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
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
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>">
                             
                                <label for="site" class="control-label"><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><font color="red"><?php if($this->siteValidate==1){echo "*";}?></font>  </label>
                                <!--<div class="col-sm-8">-->
                                <select name="site"  id="site" class="form-control" onchange="addNewSite();
                                        updateAllonHand();" <?php if($this->siteValidate==1){echo " required";}?>>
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

                                                                            <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>                                            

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
                        
                     
                            <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="deliverTo" class="control-label"><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To&nbsp; <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                                <input type="text" class="form-control" name="deliverTo" id="deliverTo" >
                                <?php echo form_error('deliverTo'); ?>
                                <!--</div>-->
                            </div>
                            <div class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="fob" class=" control-label"><?php if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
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
                    
                
                            <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="other1" class=" control-label"><?php if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                                <input type="text" class="form-control" name="other1" id="other1" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </div>
                            <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_other2" class=" control-label"><?php if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                                <input type="text" class="form-control" name="other2" id="other2" >
                                <?php echo form_error('other2'); ?>
                                <!--</div>-->
                            </div>

                        

                    </div>
           
           
           
           
           </div>
                                        
<?php } ?>

<?php if($show=="footer"){?>




<?php } ?>
