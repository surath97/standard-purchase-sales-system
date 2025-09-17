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
    
    .table .show-border-footer {
        border: 2px solid black;
    }
    .fontsize{
        font-size:12px;
    }
    .fontsizesimple{
            font-size:14px;
    }
    .col-sm-4-new {
        width: 35.3333%;
        float: left;
        display: inline;
    }
    .col-sm-5 {
        width: 41.1111%;
        float: left;
        display: inline;
    }
    .col-sm-7 {
        width: 57.5555%;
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

<div id="header" class="container-fluid-new">
    <!-- header mid and grid  -->
    <div style="height:240mm">
        <!-- header -->
        <div class="row" style="margin:15px;">
            <div class="col-sm-3" style="float:left;">
                <img src="<?php echo base_url();?>assets/img/logo/auto_miraj_original_logo_master.jpg" style="width:100%;" class="img img-thumbnail" alt="User Image">
                <p style="font-size:16px;margin:0px"><b>PROFORMA INVOICE</b></p>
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
        <br>
        <!-- mid -->
        <div class="row">
            <table class="table2" style="width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="35%" />
                    <col width="25%" />
                    <col width="15%" />
                    <col width="25%" />
                </colgroup>
                <tr>
                    <td class="show-border fontsize bold" rowspan="4" style="padding-left:15px;height:50px"> 
                        <p class="fontsizesimple"><b><?php echo $header[0]->cusName; ?> <br>
                        <?php echo nl2br( $header[0]->Address); ?></b></p> 
                    </td>
                    <td rowspan="4" style="height:50px" class="no-show-border"></td>
                    <td colspan="2" rowspan="2" style="height:25px;border-right:0px !important;" class="no-show-border"></td>
                    
                </tr>
                <tr>
                    <!-- <td></td> -->
                    <!-- <td></td> -->
                    <!-- <td colspan="2"></td> -->
                    <!-- <td></td> -->
                </tr>
                <tr>
                    <!-- <td></td> -->
                    <!-- <td></td> -->
                    <td class="show-border fontsize "> DATE  : <b><?php echo $header[0]->date; ?></b></td>
                    <td class="show-border fontsize "> INVOICE NO</b>  : <b><?php echo $header[0]->serialNo; ?></b></td>
                </tr>
                <tr>
                    <!-- <td></td> -->
                    <!-- <td></td> -->
                    <td class="show-border"></td>
                    <td class="show-border fontsize "> CUSTOMER ID</b>: <b>A00004</b></td>
                </tr>
            </table> 
        </div>
        <br>
        <div class="row">
            <table class="table" style="width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="25%" />
                    <col width="25%" />
                    <col width="30%" />
                  
                </colgroup>
                <tr>
                    <td class="show-border fontsize "> <p style="margin:5px 0px 5px 15px"> VEHICLE REG   :
                    <b class="fontsizesimple"><?php echo $mid[0]->ship_via;?></b></p></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px">  MAKE / MODEL  :
                    <b class="fontsizesimple"><?php echo $mid[0]->make_model;?></b></p></td>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> YEAR OF MANUFACTURE   :
                    <b class="fontsizesimple"><?php echo $mid[0]->year_of_manuf;?></b> </p></td>
                </tr>
                <tr>
                    <td class="show-border fontsize "><p style="margin:5px 0px 5px 15px"> CHASSIS NO .   :
                    <b class="fontsizesimple"><?php echo $mid[0]->chasis_no;?></p></b></p></td>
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
                    <b class="fontsizesimple"><?php echo $mid[0]->LastMileage;?></b> </p></td>
                </tr>
            </table>
        </div>
        <br>
        <!-- grid -->
        <div class="row">
            <table class="table" style="width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="10%" />
                    <col width="40%" />
                    <col width="15%" />
                    <col width="20%" />
                    <col width="20%" />
                    <col width="20%" />
                </colgroup>
                <thead>
                    <tr class="fontsizesimple" style="height:28px;">
                        <th>Code</th>
                        <th>Description</th>
                        <th>Unit Price</th>
                        <th>Qty.</th>
                        
                        <th>Discount</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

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
                        <tr class="fontsizesimple">
                            <td style="height: 20px;padding-right:15px;text-align:left" class="show-border" valign="top"><?php echo $z++; ?></td>
                            <td style="height: 20px;padding-left:15px" class="show-border" valign="top"><?php echo $row->{"des_1"}; ?></td>
                            <td style="height: 20px;padding-right:15px" class="text-right show-border" valign="top" class="text-right"><?php echo number_format($rate, 2); ?></td>
                            <td style="height: 20px;padding-right:15px" class="text-right show-border" valign="top" class="text-right"><?php echo number_format($qty, 2); ?></td>
                            
                            <td style="height: 20px;padding-right:15px" class="show-border text-right" valign="top" class="text-right"><?php echo number_format($discount, 2); ?></td>
                            <td style="height: 20px;padding-right:15px" class="show-border text-right" valign="top" class="text-right"><?php echo number_format($total, 2); ?></td>
                        </tr>
                    <?php
                    }

                    $totalAmount    =   $footer[0]->totalAmount;
                    $totalAmount1   =   $footer[0]->totalAmount1;
                    $totalAmount2   =   $footer[0]->totalAmount2;
                    $totalAmount3   =   $footer[0]->totalAmount3;
                    $totalAmount4   =   $footer[0]->totalAmount4;

                    if ($type_new == "Vat") {
                        $totalAmount   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb2);
                    }
                    if ($type_new == "Incl") {
                        $totalAmount   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb2);
                        $totalAmount4   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb1);
                    }
                    ?>
                    <!-- <tr style="height:50px">
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                    </tr> -->
                    <?php
                    if ($footer[0]->totalAmount4 <> $footer[0]->totalAmount && $type_new <> 'Incl') {
                    ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center" style="padding-right:15px"><b>Sub Total</b></td>
                            <td class="text-right" style="padding-right:15px"><b><?php echo number_format($totalAmount, 2); ?></b></td>
                        </tr>
                    <?php } ?>
                    <?php
                    if ($type_new == 'Invoice' ||  $type_new == 'Tax') {
                    ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center " style="padding-right:15px"><b>Discount</b></td>
                            <td class="text-right" style="padding-right:15px"><b><?php echo number_format($footer[0]->footer_discount, 2); ?></b></td>
                        </tr>
                    <?php } ?>
                    <?php
                    if ($footer[0]->totalAmount1 <> 0 && $type_new <> 'Invoice' && $type_new <> 'Vat' && $type_new <> 'Incl') {
                    ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center " style="padding-right:15px"><b>NBT (<?php echo $footer[0]->cmb2; ?>%)</b></td>
                            <td class="text-right" style="padding-right:15px"><b><?php echo number_format($totalAmount1, 2); ?></b></td>
                        </tr>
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
    <!-- footer -->
    <div id="footer" class="page-footer-new text-center">
        <table class="table" style="width: 98%;margin: 0 auto;">
            <colgroup>
                <col width="10%" />
                <col width="40%" />
                <col width="15%" />
                <col width="20%" />
                <col width="20%" />
                <col width="20%" />
            </colgroup>

            <tr>
                <td class="show-border-footer" rowspan="2"  colspan="4"><p><center> * Cheques should be drawn in favour of <br>
                    <b>" Attidiya Service [pvt] Ltd."</b> <br>
                    ** This is computer generated document. Signature not required .</center</p></td>
                    <td class="text-center show-border-footer" style="padding-right:15px"><b>VAT (<?php echo $footer[0]->cmb1; ?>%)</b></td>
                    <td class="text-right show-border-footer" style="padding-right:15px"><b><?php echo number_format($totalAmount3, 2); ?></b></td>
                <tr>
                    <td class="text-center show-border-footer" style="padding-right:15px"><b>Total</b></td>
                    <td class="text-right show-border-footer" style="padding-right:15px"><b><?php echo number_format($totalAmount4, 2); ?></b></td>
                </tr>
                <!-- <tr>
                    <td class="text-center show-border-footer" style="padding-right:15px"><b>Total</b></td>
                    <td class="text-right show-border-footer" style="padding-right:15px"><b><?php echo number_format($totalAmount4, 2); ?></b></td>
                </tr> -->
                
            </tr>
        </table>
    
        <?php
        echo $this->print_footer;
        ?>

    </div>

</div>