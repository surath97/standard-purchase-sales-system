<style>
    .page {
        page-break-after: avoid !important;
    }

    @media print{
        .page {
            page-break-after: auto;
        }
    }
</style>
<div id="header" class="page-header" >
    <div class="col-sm-12">
        <div class="col-sm-3 pull-left">
            <img src="<?php echo base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ? $this->companyInfo['logo']: 'mislogo.jpg')); ?>"  class="img-circle" alt="User Image" style="width: 100px;height: 100px;"/>
        </div>
        <div class="col-sm-9">
            <span class="text-center">
                <h3 style="font-weight: bold"><?php echo $this->companyInfo['comName'];?></h3>
                <h4>Item Receipt</h4> 
                <p style="margin: 0px"><?php echo $this->companyInfo['address'];?> Tel- <?php echo $this->companyInfo['mobile'];?> Email- <?php echo $this->companyInfo['email'];?></p>
            </span>
        </div>
    </div>
</div>

<table style="display: unsetc;">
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
                        <col width="20%"/>
                        <col width="5%"/>
                        <col width="20%"/>
                        <col width="10%"/>
                        <col width="15%"/>
                        <col width="5%"/>
                        <col width="20%"/>
                    </colgroup>
                    <tr>
                        <td valign="top">Date</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->date;?></td>
                        <td valign="top"></td>
                        <td valign="top">Ref.Bill No</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->po_no;?></td>
                    </tr>
                    <tr>
                        <td valign="top" rowspan="3">Item Receipt No</td>
                        <td valign="top" rowspan="3">:</td>
                        <td valign="top" rowspan="3"><?php echo $header[0]->serialNo;?></td>
                        <td valign="top"></td>
                        <td valign="top">Supplier</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header[0]->cusName;?></td>
                    </tr>
                     
                </table>
                <br/>
                <table class="table grid-table" style="">
                    <colgroup>
                        <col width="8%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="10%"/>
                        <col width="12%"/>
                        <col width="10%"/>
                        <col width="20%"/>
                        
                    </colgroup>
                    <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Item ID</th>
                        <th>Item Name</th>
                        <th>Qty</th>
                        <th>Rate(<?php echo $mid[0]->carancy;?>)</th>
                        <th>Amount</th>
                        <th>Total</th>
                       
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $z=1;
                    foreach($grid['res'] as $row) {

                        $qty    =   $row->{"qty_2"};
                        
 
                        ?>
                        <tr>
                            <td style="height: 20px;" class="text-center" valign="top"><?php echo $z++;?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"item"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"des_1"};?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($qty,2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"rate_3"},2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"amount_4"},2);?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"sub_tot_7"},2);?></td>
                            
                        </tr>
                        <?php
                    }

                   
                    ?>
                    <tr>
                        <td style="border-bottom: 1px solid black"></td>
                        <td style="border-bottom: 1px solid black"></td>
                        <td style="border-bottom: 1px solid black"></td>
                        <td style="border-bottom: 1px solid black"></td>
                        <td style="border-bottom: 1px solid black"></td>
                        <td style="border-bottom: 1px solid black"></td>
                        <td style="border-bottom: 1px solid black"></td>
                       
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