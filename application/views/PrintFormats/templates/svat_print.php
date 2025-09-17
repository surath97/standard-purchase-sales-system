
<div id="header" class="page-header" >
    <div class="col-sm-12">
        <div class="col-sm-3 pull-left">
            <img src="<?php echo base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ? $this->companyInfo['logo']: 'mislogo.jpg')); ?>"  class="img-circle" alt="User Image" style="width: 80px;"/>
        </div>
        <div class="col-sm-9">
            <span class="text-center">
                <h3 style="font-weight: bold;margin-left: 155px;"><?php echo $this->companyInfo['comName'];?></h3>
                <?php

                ?>
                <h4 style="margin-left: 153px;">SVAT INVOICE</h4>


                <p style="margin: 0px;margin-left: 155px;"><?php echo $this->companyInfo['address'];?> Tel- <?php echo $this->companyInfo['mobile'];?> Email- <?php echo $this->companyInfo['email'];?></p>
            </span>
        </div>
    </div>
</div>

<table>
    <thead>
    <tr>
        <td >
            <div class="page-header-space"></div>
        </td>
    </tr>
    </thead>

    <tbody>
    <tr>
        <td>
            <div class="page" style="">

                <table style="width: 100%;width: 95%;margin: 0 auto;">
                    <colgroup>
                        <col width="20%"/>
                        <col width="5%"/>
                        <col width="25%"/>
                        <col width="5%"/>
                        <col width="15%"/>
                        <col width="5%"/>
                        <col width="20%"/>
                    </colgroup>
                    <tr>
                        <td valign="top">Customer Name</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->cusName;?></td>
                        <td valign="top"></td>
                        <td valign="top">INV No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->serialNo;?></td>
                    </tr>
                    <tr>
                        <td valign="top" rowspan="3">Customer Address</td>
                        <td valign="top" rowspan="3">:</td>
                        <td valign="top" rowspan="3"><?php echo $header[0]->Address;?></td>
                        <td valign="top"></td>
                        <td valign="top">INV Date</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->date;?></td>
                    </tr>
                    <tr>

                        <td valign="top"></td>
                        <td valign="top">Expected Date</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $mid[0]->expected;?></td>
                    </tr>
                    <tr>

                        <td valign="top"></td>
                        <td valign="top">Order No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $mid[0]->attent;?></td>
                    </tr>
                    <tr>
                        <td valign="top">Reference No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $mid[0]->po_no;?></td>
                        <td valign="top"></td>
                        <td valign="top">Attent</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $mid[0]->attent;?></td>
                    </tr>
                    <tr>
                        <td valign="top">Customer VAT No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $venderData[0]->fild1;?></td>
                        <td valign="top"></td>
                        <td valign="top">Our VAT No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $this->companyInfo['vatNo'];?></td>
                    </tr>

                    <tr>
                        <td valign="top">Customer SVAT No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $venderData[0]->fild2;?></td>
                        <td valign="top"></td>
                        <td valign="top">Our SVAT No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $this->companyInfo['svatNo'];?></td>
                    </tr>
                </table>
                <br/>
                <?php
                $discount_available =   false;
                foreach($grid['res'] as $row) {
                    if((float)$row->{"discount_6"}<>0){
                        $discount_available =   true;
                    }
                }
                ?>
                <table class="table grid-table" style="width: 95%;margin: 0 auto;">
                    <colgroup>
                        <col width="10%"/>
                        <col width="40%"/>
                        <col width="15%"/>
                        <col width="20%"/>
                        <?php if($discount_available){?><col width="20%"/><?php }?>
                        <col width="20%"/>
                    </colgroup>
                    <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <?php if($discount_available){?><th>Discount</th><?php } ?>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $z=1;
                    foreach($grid['res'] as $row) {

                        $qty    =   $row->{"qty_2"};
                        $rate   =   $row->{"rate_3"};
                        $discount   =   $row->{"discount_6"};
                        $total      =   $row->{"sub_tot_7"};

                        ?>
                        <tr>
                            <td style="height: 20px;" class="text-center" valign="top"><?php echo $z++;?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"des_1"};?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($qty,2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($rate,2);?></td>
                            <?php if($discount_available){?><td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($discount,2);?></td><?php } ?>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($total,2);?></td>
                        </tr>
                        <?php
                    }

                    $totalAmount   =   $footer[0]->totalAmount;
                    $totalAmount1   =   $footer[0]->totalAmount1;
                    $totalAmount2   =   $footer[0]->totalAmount2;
                    $totalAmount3   =   $footer[0]->totalAmount3;
                    $totalAmount4   =   $footer[0]->totalAmount4;
                    $totalAmount5   =   $footer[0]->totalWithsvat;

                    ?>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <?php if($discount_available){?><td></td><?php } ?>
                        <td></td>
                    </tr>
                    <?php
                        if($footer[0]->totalAmount4<>$footer[0]->totalAmount ){
                    ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                            <td class="text-center "><b>Sub Total</b></td>
                            <td class="text-right"><b><?php echo number_format($totalAmount,2);?></b></td>
                        </tr>
                    <?php } ?><!--
                    <tr class="show-border" style="height: 20px">
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="text-center "><b>Discount</b></td>
                        <td class="text-right"><b><?php /*echo number_format($footer[0]->footer_discount,2);*/?></b></td>
                    </tr>-->
                    <?php
                    if($footer[0]->totalAmount1<>0 && $type_new<>'Invoice' && $type_new<>'Vat' && $type_new<>'Incl'){
                        ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                            <td class="text-center "><b>NBT (<?php echo $footer[0]->cmb2;?>)</b></td>
                            <td class="text-right"><b><?php echo number_format($totalAmount1,2);?></b></td>
                        </tr>
                    <?php } ?>

                    <tr class="show-border" style="height: 20px">
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                        <td class="text-center "><b>Total</b></td>
                        <td class="text-right"><b><?php echo number_format($totalAmount4,2);?></b></td>
                    </tr>

                    <tr class="show-border" style="height: 20px">
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                        <td class="text-center "><b>SVAT Amount</b></td>
                        <!-- <td class="text-right"><b><?php // echo number_format($totalAmount5,2);?></b></td> -->
                        <td class="text-right"><b><?php echo number_format($footer[0]->svatAmount,2);?></b></td>
                    </tr>

                    <tr class="no-show-border"  style="height: 20px">
                        <td colspan=" <?php if($discount_available){?>6<?php }else{?>5<?php }?>">
                            <b>Memo</b><br/>
                            <?php echo $header[0]->memo;?>
                        </td>


                    </tr>
                    </tbody>
                </table>

            </div>
        </td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
        <td >
            <div class="page-footer-space"></div>
        </td>
    </tr>
    </tfoot>

</table>


<div id="footer" class="page-footer text-center" >
    <br/><br/>

    <div class="col-sm-4" >
        ...............................<br/>
        Prepared By
    </div>
    <div class="col-sm-4" >
        ...............................<br/>
        Checked By
    </div>

    <div class="col-sm-4" >
        ...............................<br/>
        Authorized By
    </div>
    <br/>

    <?php
    echo $this->print_footer;
    ?>



</div>
</div>