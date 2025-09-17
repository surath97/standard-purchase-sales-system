
<div id="header" class="page-header" >
    <div class="col-sm-12">
        <div class="col-sm-3 pull-left">
            <img src="<?php echo base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ? $this->companyInfo['logo']: 'mislogo.jpg')); ?>"  class="img-circle" alt="User Image" style="width: 80px;"/>
        </div>
        <div class="col-sm-9">
            <span class="text-center">
                <h3 style="font-weight: bold;margin-left: 155px;"><?php echo $this->companyInfo['comName'];?></h3>

                <h4 style="margin-left: 153px;">DEPOSIT</h4>

                <p style="margin: 0px;margin-left: 155px;"><?php echo $this->companyInfo['address'];?> Tel- <?php echo $this->companyInfo['phone'];?> Email- <?php echo $this->companyInfo['email'];?></p>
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
                        <col width="20%"/>
                        <col width="10%"/>
                        <col width="15%"/>
                        <col width="5%"/>
                        <col width="20%"/>
                    </colgroup>
                    <tr>
                        <td valign="top">Deposited Account</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->depositTo;?></td>
                        <td valign="top"></td>
                        <td valign="top">DE No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->serialNo;?></td>
                    </tr>
                    <tr>

                        <td valign="top">Amount</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo number_format($header[0]->total,2);?></td>
                        <td valign="top"></td>
                        <td valign="top">Date</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->date;?></td>
                    </tr>


                </table>
                <br/>
                <table class="table grid-table" style="width: 95%;margin: 0 auto;">
                    <colgroup>
                        <col width="20%"/>
                        <col width="30%"/>
                        <col width="15%"/>
                        <col width="10%"/>
                        <col width="10%"/>
                    </colgroup>
                    <thead>
                    <tr>
                        <th>From Account</th>
                        <th>Received From</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Cheque No</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $z=1;
                    foreach($grid as $row) {
                        ?>
                        <tr>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"fromAccount"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"receveVender"}; echo $row->{"receveCustomer"};?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"amount"},2);?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"payMethod"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"chkNo"};?></td>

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

                    </tr>
                        <tr class="show-border" style="height: 20px">
                            <td class="no-show-border"></td>
                            <td class="text-center "><b> Total</b></td>
                            <td class="text-right"><b><?php echo number_format($header[0]->total,2);?></b></td>
                            <td class="no-show-border"></td>
                            <td class="no-show-border"></td>
                        </tr>


                    <tr class="no-show-border"  style="height: 20px">
                        <td colspan="5">
                            <?php echo ucwords($number);?>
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