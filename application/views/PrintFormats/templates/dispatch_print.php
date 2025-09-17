
<div id="header" class="page-header" >
            <span class="text-center">
                <h3 style="font-weight: bold"><?php echo $this->companyInfo['comName'];?></h3>
                <h4>Delivery Note</h4>
                <p style="margin: 0px"><?php echo $this->companyInfo['address'];?> Tel- <?php echo $this->companyInfo['mobile'];?> Email- <?php echo $this->companyInfo['email'];?></p>
            </span>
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
                        <td valign="top">JO No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->serialNo;?></td>
                    </tr>
                    <tr>
                        <td valign="top" rowspan="3">Customer Address</td>
                        <td valign="top" rowspan="3">:</td>
                        <td valign="top" rowspan="3"><?php echo $header[0]->Address;?></td>
                        <td valign="top"  rowspan="3"></td>
                        <td valign="top" rowspan="3">Delivery Address</td>
                        <td valign="top" rowspan="3">:</td>
                        <td valign="top" rowspan="3"><?php echo $mid[0]->del_destination;?></td>
                    </tr>

                    <tr></tr>
                    <tr></tr>

                    <tr>
                        <td valign="top">Invoice No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php if(isset($loading_data[0])){echo $loading_data[0]->inID;}?></td>
                        <td valign="top"></td>
                        <td valign="top"></td>
                        <td valign="top"></td>
                        <td valign="top"></td>
                    </tr>
                </table>
                <br/>
                <table class="table grid-table" style="width: 95%;margin: 0 auto;">
                    <colgroup>
                        <col width="10%"/>
                        <col width="40%"/>
                        <col width="15%"/>
                    </colgroup>
                    <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Description</th>
                        <th>Qty</th>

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

                        </tr>
                        <?php
                    }
                    ?>
                    <tr>

                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                        <tr class="show-border" style="height: 20px">

                            <td class="no-show-border"></td>
                            <td class="text-center "><b>Total</b></td>
                            <td class="text-right"><b><?php echo number_format($footer[0]->qty,2);?></b></td>
                        </tr>

                    <tr class="no-show-border"  style="height: 20px">
                        <td colspan="3">
                            <b>Memo</b><br/>
                            <?php echo $header[0]->memo;?>
                        </td>


                    </tr>
                    <tr class="no-show-border"  style="height: 20px">
                        <td colspan="3" class="text-right">
                           Goods Checked And Received In Good Condition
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
        Checked By
    </div>
    <div class="col-sm-4" >
       Name<br/>
       NIC<br/>

    </div>

    <div class="col-sm-4" >
        ...............................<br/>
        Received By
    </div>
    <br/>

    <?php
    echo $this->print_footer;
    ?>



</div>
</div>