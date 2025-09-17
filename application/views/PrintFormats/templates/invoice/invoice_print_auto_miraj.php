<style>
.container-fluid-new
            {
                border:4px solid black;
                height:1057px;
                margin:15px;
                /* background-color:pink; */
                
            }
.arial {
  
    font-weight: bold;
    font-size: 25px !important;
}
.addres {
   
    line-height: normal;
    font-size: 14px !important;

}
.col-sm-4-new {
                width: 35.3333%;
                float: left;
                display: inline;
            }
.table .show-border-footer {
    border: 2px solid black;
}
.fontsize{
    font-size:16px;
}
.fontsizesimple{
        font-size:14px;
    }
.col-sm-7 {
                width: 57.5555%;
                float: left;
                display: inline;
            }
.col-sm-5 {
    width: 41.1111%;
    float: left;
    display: inline;
}
.page-footer-new {
                position: inherit;
                bottom: 0;
                width: 100%;
                border-top: 1px solid black;
                /* for demo */
                margin: 0 auto;
            }
            .bold{
        font-weight: bold;
    }



</style>

<div id="header" class="container-fluid-new" style="height: max-content; border: 0px;">
<?php //echo var_dump($grid['res']);?>
    <div>

    <!-------------------- Dev Tharaka -------------------------------->

    <!-------------------------  No ned a Logo and a Heading -------------------->

        <!-- <div class="row" style="margin:15px;">
            <div class="col-sm-3" style="float:left;">
                <img src="<?php echo base_url();?>assets/img/logo/auto_miraj_original_logo_master.jpg" style="width:100%;" class="img img-thumbnail" alt="User Image">
                <p style="font-size:16px;margin:0px"><b>TAX INVOICE</b></p>
            </div>
            <div class="text-right">
                <h3 class="arial">Attidiya Service [pvt] Ltd</h3>
                <div class="addres">No.47,Attidiya Road,Rathmalana.<br>
                Tel : 0115766042 <br>
                Email : <a href="fastfit@automiraj.lk"> fastfit@automiraj.lk</a><br>
                Website : <a href="www.automiraj.lk"> www.automiraj.lk</a>
                </div>
            </div>
        </div>
        <br> -->
        
        <div class="row" style="margin-top: 10px; margin-bottom: 5px;">

            <table class="no-show-border" style="width: 100%;margin: 0px; ">
                <colgroup>
                    <col width="50%" />
                    <col width="50%" />
                </colgroup>

                <tr>
                    <td class="no-show-border fontsize">
                        <img src="<?php echo base_url();?>assets/jazeera_logo.jpg" style="max-width:100%; height:150px; width:150px; "/>
                    </td>

                    <td class="no-show-border fontsize" style="padding-top: 20px;"> 
                        <p style="margin-top: 0;margin-bottom: 0;" class="fontsize"> 
                            <b> JAZEERA LOGISTIC PVT LTD (C-0332/2019) </b>   
                            <br>
                            M.FORESTA, 2ND FLOOR,
                            <br>
                            MALE',REP OF MALDIVES.
                            <br>
                            TEL:+960-9994053
                            <br>
                            TIN:1103491GST501
                        </p> 
                    </td>
                    <!-- DATE  :   <td colspan="2" style="padding-left: 95px; padding-top: 8px;" class="no-show-border fontsize "> <?php echo $header[0]->date; ?></td> -->
                </tr>
                    
            </table>

        </div>

        <hr style="margin: 0px;">
        <hr style="margin-top: 2px;">

        <div class="mid-part" style="margin-left:50px;">
            <p style="font-size:20px; margin: 0px;">
                <i> <u> TAX INVOICE </u> </i>
            </p>

            <div class="cutomer-details" style="display:flex; margin-top:20px; margin-left:5px; justify-content: space-between;">
                <div class="customer" style="width:40%;">
                    <i> <b> Customer </b> </i>
                    <br>
                    <?php echo nl2br($header[0]->Address); ?>

                </div>

                <div class="details" style="width:40%;">
                    <table class="no-show-border" style="width:100%;">
                        <colgroup>
                            <col width="25%" />
                            <col width="5%" />
                            <col width="60%" />
                        </colgroup>
                        <tr class="no-show-border">
                            <td class="no-show-border"> 
                                <b> INV No </b>
                            </td>
                            <td class="no-show-border"> 
                                :
                            </td>
                            <td class="no-show-border"> 
                                <?php echo ($header[0]->serialNo); ?>
                            </td>
                        </tr>
                        <tr class="no-show-border">
                            <td class="no-show-border"> 
                                <b> Date </b>
                            </td>
                            <td class="no-show-border"> 
                                :
                            </td>
                            <td class="no-show-border"> 
                                <?php echo ($header[0]->date); ?>
                            </td>
                        </tr>
                        <tr class="no-show-border">
                            <td class="no-show-border"> 
                                <b> Job No </b>
                            </td>
                            <td class="no-show-border"> 
                                :
                            </td>
                            <td class="no-show-border"> 
                                <?php echo ($mid[0]->FOB); ?>
                            </td>
                        </tr>
                        <tr class="no-show-border">
                            <td class="no-show-border"> 
                                <b> R No </b>
                            </td>
                            <td class="no-show-border"> 
                                :
                            </td>
                            <td class="no-show-border"> 
                                <?php echo ($mid[0]->po_no); ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>

        <!------------------------------ No Need a Table ---------------------------->


        <!-- <div class="row">
            <table class="table" style="width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="25%" />
                    <col width="25%" />
                    <col width="30%" />
                  
                </colgroup>
                <tr>
                    <td class="show-border fontsize "> <p style="margin:5px 0px 5px 15px"> VEHICLE REG   :
                    <b class="fontsizesimple"><?php echo $mid[0]->ship_via;?></b> </p></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px">  MAKE / MODEL  :
                    <b class="fontsizesimple"><?php echo $mid[0]->make_model;?></b> </p></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> YEAR OF MANUFACTURE   :
                    <b class="fontsizesimple"><?php echo $mid[0]->year_of_manuf;?></b> </p></td>
                </tr>
                <tr>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> CHASSIS NO .   :
                    <b class="fontsizesimple"><?php echo $mid[0]->chasis_no;?></p></b></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> ENGINE NO .  :
                    <b class="fontsizesimple"><?php echo $mid[0]->engine_no;?></b> </p></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> START DATE/TIME  :
                    <b class="fontsizesimple"><?php echo $mid[0]->expected;?></b> </p></td>
                </tr>
                <tr>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> RECEIVED BY  :
                    <b class="fontsizesimple"><?php echo $mid[0]->order_by;?></b> </p></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> NEXT SERVICE DATE   :
                    <b class="fontsizesimple"><?php echo $mid[0]->next_service_date;?></b> </p></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> LAST MILAGE   :
                    <b class="fontsizesimple"><?php echo $mid[0]->LastMileage;?></b></p></td>
                </tr>
            </table>
        </div> -->
        <br>
        <div class="row" style="margin-top: 20px; ">
            <table class="table" style="width: 100%; border:1px solid; border-bottom:0px !important;">
                <colgroup>
                    <!-- <col width="15%" /> -->
                    <col width="45%" />
                    <col width="20%" />
                    <col width="15%" />
                    <col width="20%" />
                    <col width="20%" />
                </colgroup>
                <!-- <thead>
                    <tr class="fontsizesimple" style="height:28px;">
                        <th>Code</th>
                        <th>Description</th>
                        <th>Unit Price</th>
                        <th>Qty.</th>
                        
                        //<th>Discount</th>
                        <th>Total</th>
                    </tr>
                </thead> -->
                <tbody>
                    <tr >
                        <th> DESCRIPTION </th>
                        <th> UOM </th>
                        <th> QTY </th>
                        <th> UNIT PRICE </th>
                        <th> AMOUNT </th>
                    </tr>
                    <?php
                    $y = 0;
                    $z = 1;
                    foreach ($grid['res'] as $row) {

                        $qty    =   $row->{"qty_2"};
                        $rate   =   $row->{"rate_3"};
                        $discount   =   $row->{"discount_6"};
                        $total      =   $row->{"sub_tot_7"};

                        if ($type_new == "Vat") {
                            $rate   =   $rate + (($rate / 100) * $footer[0]->cmb2);
                            $total  =   $rate * $qty;
                        }
                        if ($type_new == "Incl") {
                            $rate   =   $rate + (($rate / 100) * $footer[0]->cmb2);
                            $rate   =   $rate + (($rate / 100) * $footer[0]->cmb1);
                            $total  =   $rate * $qty;
                        }
                    ?>
                        <tr >
                            <!-- Removed valign="top". If want to add more gap, use This -->

                            <!-- <td style="height: 10px;text-align:left;" class="no-show-border fontsize"><?php echo $row->{"item_code_0"}; ?></td> -->
                            <td style="height: 10px;text-align:left; border-right: 1px solid;" class="no-show-border fontsize"><?php echo $row->{"des_1"}; ?></td>
                            <td class="no-show-border fontsize" style="border-right: 1px solid; text-align:center;"> <?php echo $row->{"unit_15"}; ?> </td>
                            <td style="height: 10px;border-right: 1px solid; text-align:center;" class="text-right no-show-border fontsize"><?php echo $qty; ?></td>
                            <td style="height: 10px;padding-right:5px; border-right: 1px solid;" class="text-right no-show-border fontsize"><?php echo number_format($rate, 2); ?></td>
                            
                            <!-- <td style="height: 10px;padding-right:15px" class="no-show-border text-right fontsize hide"><?php echo number_format($discount, 2); ?></td> -->
                            <td style="height: 10px;padding-right:5px; border-right: 1px solid;" class="no-show-border text-right fontsize"><?php echo number_format($total, 2); ?></td>
                        </tr>
                    <?php
                    $z++;
                    }

                    if($z!=20){
                        $y = 20-$z;
                        for($i=0; $i<$y; $i++){ ?>

                            <tr style="height:20px;"> 
                                <td style="border-right: 1px solid;" class="no-show-border fontsize"></td>
                                <td style="border-right: 1px solid;" class="no-show-border fontsize"></td>
                                <td style="border-right: 1px solid;" class="no-show-border fontsize"></td>
                                <td style="border-right: 1px solid;" class="no-show-border fontsize"></td>
                                <td style="border-right: 1px solid;" class="no-show-border fontsize"></td>
                            </tr>

                    <?php  }
                    }

                    $taxAmount = 0;
                    $totalAmount    =   $footer[0]->totalAmount;
                    $totalAmount1   =   $footer[0]->totalAmount1;
                    $totalAmount2   =   $footer[0]->totalAmount2;
                    $totalAmount3   =   $footer[0]->totalAmount3;
                    $totalAmount4   =   $footer[0]->totalAmount4;

                    $footer_discount =  $footer[0]->footer_discount;

                    if ($type_new == "Vat") {
                        $totalAmount   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb2);
                    }
                    if ($type_new == "Incl") {
                        $totalAmount   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb2);
                        $totalAmount4   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb1);
                    }
                    ?>
                    
                    <?php
                    if ($footer[0]->totalAmount4 <> $footer[0]->totalAmount && $type_new <> 'Incl') {
                    ?>
                        <!-- <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center" style="padding-right:15px"><b>Sub Total</b></td>
                            <td class="text-right" style="padding-right:15px"><b><?php echo number_format($totalAmount, 2); ?></b></td>
                        </tr> -->
                    <?php } ?>
                    <?php
                    if ($type_new == 'Invoice' ||  $type_new == 'Tax') {
                    ?>
                        <!-- <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center " style="padding-right:15px"><b>Discount</b></td>
                            <td class="text-right" style="padding-right:15px"><b><?php echo number_format($footer[0]->footer_discount, 2); ?></b></td>
                        </tr> -->
                    <?php } ?>
                    <?php
                    if ($footer[0]->totalAmount1 <> 0 && $type_new <> 'Invoice' && $type_new <> 'Vat' && $type_new <> 'Incl') {
                    ?>
                        <!-- <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center " style="padding-right:15px"><b>NBT (<?php echo $footer[0]->cmb2; ?>%)</b></td>
                            <td class="text-right" style="padding-right:15px"><b><?php echo number_format($totalAmount1, 2); ?></b></td>
                        </tr> -->
                    <?php } ?>
                    
                        <!-- <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center " style="padding-right:15px"><b>VAT (<?php echo $footer[0]->cmb1; ?>%)</b></td>
                            <td class="text-right" style="padding-right:15px"><b><?php echo number_format($totalAmount3, 2); ?></b></td>
                        </tr>
                

                    <tr class="show-border" style="height: 20px">
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="text-center " style="padding-right:15px"><b>Total</b></td>
                        <td class="text-right" style="padding-right:15px"><b><?php echo number_format($totalAmount4, 2); ?></b></td>
                    </tr> -->

                    

                    <!-- <tr class="no-show-border" style="height: 20px">
                        <td colspan="6">
                            <b>Memo</b><br />
                            <?php echo $header[0]->memo; ?>
                        </td> -->


                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div id="footer" class="text-center" >
        <table class="table" style="width: 100%; border-top:2px solid;">
            <colgroup>
                <col width="45%" />
                <col width="20%" />
                <col width="15%" />
                <col width="20%" />
                <col width="20%" />
            </colgroup>

            <tr class="no-show-border"> 
                <td colspan="4" class="text-right fontsize no-show-border"> Sub Total </td>
                <td class="text-right fontsize no-show-border" style="border-bottom:2px solid;"><?php echo number_format($totalAmount, 2); ?></td>
            </tr>

            <tr class="no-show-border"> 
                <td colspan="4" class="text-right fontsize no-show-border"> Sales tax </td>
                <td class="text-right fontsize no-show-border" style="border-bottom:1px solid;"><?php $vatValue = (($totalAmount / 100) * $footer[0]->cmb1); echo number_format($vatValue, 2); ?></td>
            </tr>

            <tr class="no-show-border"> 
                <td colspan="4" class="text-right fontsize no-show-border"> Total </td>
                <td class="text-right fontsize no-show-border" style="border-bottom:1px solid;"><?php echo number_format($totalAmount4, 2); ?></td>
            </tr>

            <tr class="no-show-border"> 
                <td colspan="4" class="text-right fontsize no-show-border"> Balance Due </td>
                <td class="text-right fontsize no-show-border" style="border-bottom:1px solid;"><?php ?></td>
            </tr>
                
        </table>

        <div class="bank-details" style="text-align: left;">
            <p> <b> <u> Bank Details </u> </b> <br>
                Account Name: JAZEERA LOGISTICS PVT LTD <br>
                Bank : Bank of Maldives <br>
                Account No: (USD): 7770 000050 743 <br>
                Account No: (USD): 7770 000050 742 <br>
            </p>
        </div>

        <div class="payment-details" style="text-align: left;">
            <p> <b> <u> Payment Terms: </u> </b> &nbsp;&nbsp;&nbsp; <?php echo ($mid[0]->terms); ?>
            </p>
        </div>

        <div class="final-details">
            <table style="width:100%;">
                <colgroup>
                    <col width="50%" />
                    <col width="50%" />
                </colgroup>
                <tr> 
                    <td style="text-align: left;"> 
                        <i> Checked By: </i> <?php echo ($mid[0]->checked_by); ?> 
                    </td>
                    
                    <td style="text-align: left;"> 
                        <i> Invoice Recieved By: </i> <br> 
                        <i> Name: </i> <br>
                        <i> Signature: </i> <br>
                        <i> Date: </i> <br>
                    </td>
                </tr>
            </table>
            <p>  </p>
        </div>
    
        <!-- <?php
        echo $this->print_footer;
        ?> -->

    </div>

</div>