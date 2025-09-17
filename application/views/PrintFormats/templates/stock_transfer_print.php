<style>
    page {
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
                 
                
                 <h4>STOCK TRANSFER NOTE(DUPLICATED) </h4> 

                <p style="margin: 0px"><?php echo $this->companyInfo['address'];?> Tel- <?php echo $this->companyInfo['mobile'];?> Email- <?php echo $this->companyInfo['email'];?></p>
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
                        <td valign="top">Dispatch Note no</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header['refNumber'];?></td>
                        <td valign="top"></td>
                        <td valign="top">From Stores</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header['from'] ;?></td>
                    </tr>
                    <tr>
                        <td valign="top" rowspan="3">Date</td>
                        <td valign="top" rowspan="3">:</td>
                        <td valign="top" rowspan="3"><?php echo $header['outDate'] ;?></td>
                        <td valign="top"></td>
                        <td valign="top">To Stores</td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $header['to'] ;?></td>
                    </tr>
                    
                </table>
                <br/>
                <table class="table grid-table" style="">
                    <colgroup>
                        <col width="10%"/>
                        <col width="30%"/>
                        <col width="40%"/>
                        <col width="20%"/>
                        
                    </colgroup>
                    <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Item Name</th>
                        <th>Description</th>
                        <th>Qty</th>
                       
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $z=1;
                    foreach($grid as $row) {

                        
                        ?>
                        <tr>
                            <td style="height: 20px;" class="text-center" valign="top"><?php echo $z++;?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"item"};?></td>
                            <td style="height: 20px;" valign="top" ><?php echo $row->{"description"};?></td>
                            <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($row->{"transferqty"},2);?></td>
                           
                        </tr>
                        <?php
                    }

                  
                    ?>
                    <tr>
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