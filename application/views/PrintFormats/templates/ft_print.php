
<div id="header" class="page-header" >
    <div class="col-sm-12">
        <div class="col-sm-3 pull-left">
            <img src="<?php echo base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ? $this->companyInfo['logo']: 'mislogo.jpg')); ?>"  class="img-circle" alt="User Image" style="width: 80px;"/>
        </div>
        <div class="col-sm-9">
            <span class="text-center">
                <h3 style="font-weight: bold;margin-left: 155px;"><?php echo $this->companyInfo['comName'];?></h3>
                <h4 style="margin-left: 153px;">Fund Transfer</h4>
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

                <table  class="table" border="1" style="width: 95%;margin: 0 auto;">
                    <colgroup>
                        <col width="20%"/>
                        <col width="80%"/>
                    </colgroup>
                    <tr>
                        <td>Date</td>
                        <td><?php echo $header[0]->date;?></td>
                    </tr>
                    <tr>
                        <td>FT No</td>
                        <td><?php echo $header[0]->serialNo;?></td>
                    </tr>
                    <tr>
                        <td>Transfer From Account</td>
                        <td><?php echo $header[0]->transFrom;?></td>
                    </tr>

                    <tr>
                        <td>Transfer To Account</td>
                        <td><?php echo $header[0]->transTo;?></td>
                    </tr>
                    <tr>
                        <td>Amount</td>
                        <td><?php echo number_format($header[0]->transAmount,2);?></td>
                    </tr>

                    <tr>
                        <td>Memo</td>
                        <td><?php echo $header[0]->memo;?></td>
                    </tr>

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