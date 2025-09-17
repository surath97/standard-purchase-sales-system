
<div id="header" class="page-header" >
            <span class="text-center">
                <h3 style="font-weight: bold"><?php echo $this->companyInfo['comName'];?></h3>
                <h4>ITEM TRANSFER</h4>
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

                <table style="width: 100%">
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
                        <td valign="top">Transfer From</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header['site_input'];?></td> <!-- 2022/11/25 - MASC000056 -->
                        <td valign="top"></td>
                        <td valign="top">Serial No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header['serialNo'];?></td>
                    </tr>
                    <tr>
                        <td valign="top">Transfer To</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header['site_output'];?></td> <!-- 2022/11/25 - MASC000056 -->
                        <td valign="top"></td>
                        <td valign="top">Date</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header['date'];?></td>
                    </tr>
                    
                </table>
                <br/>
                <table class="table grid-table" style="">
                    <colgroup>
                        <col width="40%"/>
                        <col width="30%"/>
                        <col width="10%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                    </colgroup>
                    <thead>
                    <tr>
                        <th>Item - Input</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit</th>
                        <th>Cost</th>
                        <th>Amount</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $z=1;
                    foreach($grid1 as $row) {
                        ?>
                        <tr class="show-border">
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"item"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"decr"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo number_format($row->{"qty"},2);?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"uni"};?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"cost"},2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"Amnt"},2);?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
                    </table>
                    <br/>

                    
                <table class="table grid-table" style="">
                    <colgroup>
                        <col width="40%"/>
                        <col width="30%"/>
                        <col width="10%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                    </colgroup>
                <thead>
                    <tr>
                        <th>Item - Output</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit</th>
                        <th>Cost</th>
                        <th>Amount</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $z=1;
                    foreach($grid2 as $row) {
                        ?>
                        <tr class="show-border">
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"item"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"decr"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"qty"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"uni"};?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"cost"},2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"Amnt"},2);?></td>
                        </tr>
                        <?php
                    }
                    ?>
                   
                   
                    <tr class="no-show-border"  style="height: 20px">
                        <td colspan="6">
                            <br/>
                            <b>Note</b><br/>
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