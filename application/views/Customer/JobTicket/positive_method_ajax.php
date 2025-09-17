<div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">
                            <table id="my_data_table_4" name="my_data_table_4invoice" class="table table-bordered table-striped table-hover table-responsive ">

                                <thead style="background-color: white; " class="form-group-sm">
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Description</th>
										<th>Width</th>
                                        <th>Height</th>
										<th>JOB Size</th>
                                        <th>Colour Code</th>
										<th>Colour Price</th>
                                        <th>Unit Price</th>
                                        <th>Qty</th>
                                        <th>Value</th>   
                                        <th hidden=""></th>   
                                        <th></th>   
 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $item = $itemCmbData['rowCount'];
                                    for ($i = 0; $i < 2; $i++) {
                                        ?>
                                        <tr>
                                            <td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php echo $i; ?>"  style="width: 125px" onchange="getDataTblOtherDetails('<?php echo $i; ?>');calcRate2('<?php echo $i; ?>');"><!-- </select></td> onchange="getOtherDetails('<?php // echo $i;                       ?>');"-->
                                            <!--<td id="itemCode_td<?php // echo $i;                       ?>" ><select name="itemCode_se<?php // echo $i;                       ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;                       ?>"  style="width: 125px" onfocus="setItem('<?php // echo $i;                       ?>')" onchange="getDataTblOtherDetails('<?php // echo $i;                       ?>');">  onchange="getDataTblOtherDetails-->
                                                    <option></option>

                                                    <?php for ($j = 0; $j < $item; $j++) { ?>
                                                        <option value="<?php echo $itemCmbData[$j]['value']; ?>"><?php echo $itemCmbData[$j]['text']; ?></option>
                                                    <?PHP } ?>


                                                </select></td>
                                            <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9"  ></textarea>  </td>
                                        
											<td id="width_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="width_txt<?php echo $i; ?>" id="width_txt<?php echo $i; ?>" style="width:50px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate2('<?php echo $i; ?>')"  ></td>                                                                                          
											<td id="height_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="height_txt<?php echo $i; ?>" id="height_txt<?php echo $i; ?>" style="width:50px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate2('<?php echo $i; ?>')"  ></td>                                                                                          

											<td id="jobsize_td<?php echo $i; ?>"><input type="text" class="form-control-sm" readonly="" name="jobsize_txt<?php echo $i; ?>" id="jobsize_txt<?php echo $i; ?>" style="width:50px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate2('<?php echo $i; ?>')"  ></td>                                                                                          
											
											<td id="colourcode_td<?php echo $i; ?>">
                                                                                            <select  name="colourcode_txt<?php echo $i; ?>" id="colourcode_txt<?php echo $i; ?>" style="width:70px;text-align: left;" onchange="getColourPrice(<?php echo $i;?>);">
                                                                                                <option></option> 
                                                                                               <?php 
                                                                                                foreach($colourlist as $row){
                                                                                                    ?>
                                                                                                
                                                                                                <option value="<?php echo htmlentities($row->code);?>"><?php echo htmlentities($row->code); ?></option>
                                                                                                <?php
                                                                                                }
                                                                                                ?>
                                                                                                
                                                                                                
                                                                                            </select>
                                                                                            <!--<input type="text" class="form-control-sm" name="colourcode_txt<?php echo $i; ?>" id="colourcode_txt<?php echo $i; ?>" style="width:70px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate2('<?php echo $i; ?>')"  >-->
                                                                                        </td>                                                                                          

											<td id="colourprice_td<?php echo $i; ?>"><input type="text" class="form-control-sm" readonly name="colourprice_txt<?php echo $i; ?>" id="colourprice_txt<?php echo $i; ?>" style="width:70px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate2('<?php echo $i; ?>')"  ></td>                                                                                          

											<td id="unitprice_td<?php echo $i; ?>"><input type="text" readonly class="form-control-sm" name="unitprice_txt<?php echo $i; ?>" id="unitprice_txt<?php echo $i; ?>" style="width:90px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate2('<?php echo $i; ?>')"  ></td>                                                                                          

											
											
                                            <td id="qty_td<?php echo $i; ?>"> <input type="number" min="1" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width:80px;text-align: center;" onchange="calcRate2('<?php echo $i; ?>')"></td><!--onblur="calcAmount('<?php // echo $i;                                                                         ?>')" calculations(no) -->
                                            <td id="amout_td<?php echo $i; ?>"><input type="text" readonly class="form-control-sm" name="amount_txt<?php echo $i; ?>" id="amount_txt<?php echo $i; ?>" style="width:90px;text-align: right;" onblur="dataTBLsetDecimal_amount('<?php echo $i; ?>')" onchange="calcRate2('<?php echo $i; ?>')"  ></td>         
                                            
                                            <td  hidden="" id="type_td<?php echo $i; ?>"><input type="hidden" class="form-control-sm" value="" name="type_txt<?php echo $i; ?>" id="type_txt<?php echo $i; ?>" style="text-align: right;"  ></td>  
                                            
                                            <td class="text-blue text-right">
                                                <button class="btn bg-red" type="button" onclick="deleteTableRow('<?php echo $i; ?>');CalcRate2('<?php echo $i; ?>');" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                            </td>

                                        </tr>  
                                        <?php
                                    }
                                    ?> 
                                </tbody>
                            </table>
                        </div>
                        <br><br>  <br><br>
                        <div >

                        </div>
                        <div class="col-sm-12 row">
                            <div class="col-sm-2 pull-right">
                                <div class="form-group-sm col-sm-12">
                                    <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                    <button type="button"  onclick="addline2();" value="addLines" id="addLines2" name="addLines2" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->
                                </div>
                            </div>
                        </div>