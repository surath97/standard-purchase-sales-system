
<div id="header" class="page-header" >
    <div class="col-sm-12">
        <div class="col-sm-3 pull-left">
            <img src="<?php echo base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ? $this->companyInfo['logo']: 'mislogo.jpg')); ?>" class="img-circle" alt="User Image" style="width: 80px;">
        </div>
        <div class="col-sm-9">
            <span class="text-center">
                <h3 style="font-weight: bold;margin-left: 155px;"><?php echo $this->companyInfo['comName'];?></h3>
                <h4 style="margin-left: 155px;">GOOD RECEIVE NOTE</h4>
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
                        <col width="15%"/>
                        <col width="5%"/>
                        <col width="25%"/>
                        <col width="15%"/>
                        <col width="15%"/>
                        <col width="5%"/>
                        <col width="20%"/>
                    </colgroup>
                    <tr>
                        <td valign="top">Vendor Name</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->cusName;?></td>
                        <td valign="top"></td>
                        <td valign="top">GRN No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->serialNo;?></td>
                    </tr>
                    <tr>
                        <td valign="top">Vendor Address</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->Address;?></td>
                        <td valign="top"></td>
                        <td valign="top">GRN Date</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->date;?></td>
                    </tr>
                    <tr>
                        <td valign="top"></td>
                        <td valign="top"></td>
                        <td valign="top"><?php //echo $mid[0]->checked_by;?></td>
                        <td valign="top"></td>
                        <td valign="top">Delivery Date</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $mid[0]->due_date;?></td>
                    </tr>
                    <tr>
                        <td valign="top"></td>
                        <td valign="top"></td>
                        <td valign="top"><?php //echo $header[0]->Address;?></td>
                        <td valign="top"></td>
                        <td valign="top">PO No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php if(isset($loading_data[0])){echo $loading_data[0]->poID;}?></td>
                    </tr>
                    <tr>
                        <td valign="top">Reference No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $mid[0]->po_no;?></td>
                        <td valign="top"></td>
                        <td valign="top">Location</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $footer[0]->footer_cmb;?></td>
                    </tr>
                    <tr>
                        <td valign="top">Vendor VAT No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $venderData[0]->fild1;?></td>
                        <td valign="top"></td>
                        <td valign="top">Our VAT No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $this->companyInfo['vatNo'];?></td>
                    </tr>
                </table>
                <!-- <br/> --> <!-- Ja000680  -->
                <!-- <table class="table grid-table" style="width: 95%;margin: 0 auto;"> -->
                <table class="table form_grid" style="width: 95%;margin: 0 auto;"> <!-- Ja000680  -->
                    <colgroup>
                        <col width="10%"/>
                        <col width="40%"/>
                        <col width="15%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                    </colgroup>
                    <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Discount</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $z=1;
                    foreach($grid['res'] as $row) {
                        ?>
                        <tr>
                            <td style="height: 20px;" class="text-center" valign="top"><?php echo $z++;?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"des_1"};?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"qty_2"},2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"rate_3"},2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"discount_6"},2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"sub_tot_7"},2);?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <?php
                    if($footer[0]->totalAmount4<>$footer[0]->totalAmount){
                    ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center "><b>Sub Total</b></td>
                            <td class="text-right"><b><?php echo number_format($footer[0]->totalAmount,2);?></b></td>
                        </tr>
                    <?php } ?>
                    <tr class="show-border" style="height: 20px">
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="text-center "><b>Discount</b></td>
                        <td class="text-right"><b><?php echo number_format($footer[0]->footer_discount,2);?></b></td>
                    </tr>
                    <?php
                    if($footer[0]->totalAmount1<>0){
                        ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center "><b>NBT (<?php echo $footer[0]->cmb2;?>%)</b></td>
                            <td class="text-right"><b><?php echo number_format($footer[0]->totalAmount1,2);?></b></td>
                        </tr>
                    <?php } ?>
                    <?php
                    if($footer[0]->totalAmount3<>0){
                        ?>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                            <td class="text-center "><b>VAT (<?php echo $footer[0]->cmb1;?>%)</b></td>
                            <td class="text-right"><b><?php echo number_format($footer[0]->totalAmount3,2);?></b></td>
                        </tr>
                    <?php } ?>

                    <tr class="show-border" style="height: 20px">
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="no-show-border"></td>
                        <td class="text-center "><b>Total</b></td>
                        <td class="text-right"><b><?php echo number_format($footer[0]->totalAmount4,2);?></b></td>
                    </tr>
                    <tr class="no-show-border"  style="height: 20px">
                        <td colspan="6">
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
            <div class="page-footer-space" style="height:20px"></div> <!-- Ja000680 -->
        </td>
    </tr>
    </tfoot>

</table>


<div id="footer" class="page-footer text-center" style="page-break-inside: avoid;" > <!-- Ja000680 -->   
    <br/><br/>

    <div class="page-footer-space-oil" ></div>  <!-- Ja000680 -->     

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