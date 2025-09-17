<style>
    .container-fluid-new
        {
            border:4px solid black;
            height:1040px;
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
    /* font bold */
    .bold{
        font-weight: bold;
    }

    /* font size simple and capital  */
    .fontsize{
        font-size:12px;
    }
    .fontsizesimple{
        font-size:14px;
    }
    /* table */
    .table2 .show-border-footer {
        border: 2px solid black;
    }
    .last{
        border-bottom: 1px solid black;
    }
    /* column sizes */
    .col-sm-4-new {
        width: 35.3333%;
        float: left;
        display: inline;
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
    /* footer */
    .page-footer-new {
        position: inherit;
        bottom: 0;
        width: 100%;
        /* border-top: 1px solid black; */
        /* for demo */
        margin: 0 auto;
                }
    .page-footer-new2 {
        position: none;
        bottom: 15px;
        /* top: 360px; */
        width: 95%;
        margin: 0 auto;
        border-top: 1px solid black;
    }

</style>

<div class="container-fluid-new" >
    <!-- header and grid -->
    <div style="height:240mm">
        <!-- header -->
        <div id="header" class="row" style="margin:15px;">
            <div class="col-sm-3" style="float:left;">
                <img src="http://qblapps.com/GR01/AMKF/ATS/assets/img/logo/auto_miraj_original_logo_master.jpg" style="width:100%;" class="img img-thumbnail" alt="User Image">
                <p style="font-size:16px;margin:0px"><b>ISSUE ORDER</b></p>
            </div>
            <div class="text-right">
                <h3 class="arial">Attidiya Service [pvt] Ltd</h3>
                <div class="addres">No.47,Attidiya Road,Rathmalana.<br>
                Tel : 0115766042 <br>
                Email : <a href="fastfit@automiraj.lk"> fastfit@automiraj.lk</a> <br>
                Website : <a href="www.automiraj.lk"> www.automiraj.lk</a> </div>
            </div>
        </div>
        <br>
        <!-- mid -->
        <div class="row">
            <table class="table" style="width: 100%;width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="20%"/>
                    <col width="25%"/>
                    <col width="20%"/>
                    <col width="25%"/>
                </colgroup>
                <tr>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Customer Name</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $header[0]->cusName;?></td>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Job No</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $header[0]->serialNo;?></td>
                </tr>
                <tr>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top" rowspan="3">Address</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top" rowspan="3"><?php echo nl2br($header[0]->Address);?></td>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Job Date</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $header[0]->date;?></td>
                </tr>
                <tr>

                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Job Card No</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->job_no2;?></td>

                </tr>
                <tr>

                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Received By</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->order_by;?></td>
                </tr>
                <tr>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Vehicle Reg</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->ship_via;?></td>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Last Mileage</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->LastMileage;?></td>
                </tr>
                <tr>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Make/Model</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->make_model;?></td>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Start Date</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->due_date;?></td>
                </tr>
                <tr>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Chasis No</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->chasis_no;?></td>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Last Service Date</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->expected;?></td>
                </tr>
                <tr>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Engine No</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->engine_no;?></td>
                    <td class="show-border fontsizesimple" style="padding-left:15px;" valign="top">Year of Manuf</td>
                    <td class="show-border fontsizesimple bold" style="padding-left:15px;" valign="top"><?php echo $mid[0]->year_of_manuf;?></td>
                </tr>
                
            </table>
        </div>
        <br>
        <!-- grid -->
        <div class="row">
      
            <table class="table" style="width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="20%"/>
                    <col width="40%"/>
                    <col width="15%"/>
                    <col width="20%"/>
                    <col width="20%"/>
                </colgroup>
                <thead>
                <tr class="fontsizesimple">
                    <th>Code</th>
                    <th>Description</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody>
                <?php

                $z=1;
                $total1=0;
                foreach($grid['res'] as $row) {
                    $total      =   $row->{"sub_tot_7"};
                    $total1 = $total1 + $total;
                    ?>
                    <tr class="fontsizesimple">
                        <td style="height: 20px;padding-left:15px;text-align:left"  valign="top"><?php echo $row->{"item_code_0"};?></td>
                        <td style="height: 20px;padding-left:15px;" valign="top" ><?php echo $row->{"des_1"};?></td>
                        <td style="height: 20px;padding-right:15px;" valign="top" class="text-right"><?php echo number_format($row->{"qty_2"},2);?></td>
                        <td style="height: 20px;padding-right:15px;" valign="top" class="text-right"><?php echo number_format($row->{"rate_3"},2);?></td>
                        <td style="height: 20px;padding-right:15px;" valign="top" class="text-right"><?php echo number_format($row->{"sub_tot_7"},2);?></td>
                    </tr>
                    <?php
                }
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
                if($footer[0]->totalAmount4<>$footer[0]->totalAmount){
                    ?>
                <tr class="show-border fontsizesimple" style="height: 20px">
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                    <td class="text-center "><b>Sub Total</b></td>
                    <td class="text-right"><b><?php echo number_format($footer[0]->totalAmount,2);?></b></td>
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
                    if($footer[0]->totalAmount1<>0){
                ?>
                <tr class="show-border fontsizesimple" style="height: 20px">
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                    <td class="text-center "><b>NBT (<?php echo $footer[0]->cmb2;?>%)</b></td>
                    <td class="text-right"><b><?php echo number_format($footer[0]->totalAmount1,2);?></b></td>
                </tr>
                <?php } ?>
                <?php
                if($footer[0]->totalAmount3<>0){
                ?>
                <tr class="show-border fontsizesimple" style="height: 20px">
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                    <td class="text-center "><b>VAT (<?php echo $footer[0]->cmb1;?>%)</b></td>
                    <td class="text-right"><b><?php echo number_format($footer[0]->totalAmount3,2);?></b></td>
                </tr>
                <?php } ?>

                <tr class="show-border fontsizesimple" style="height: 20px">
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <td class="no-show-border"></td>
                    <?php if($discount_available){?><td class="no-show-border"></td><?php }?>
                    <td class="text-center "><b>Total</b></td>
                    <td class="text-right"><b><?php echo number_format($total1,2);?></b></td>
                </tr>

                <tr class="no-show-border fontsizesimple"  style="height: 20px">
                    <td colspan=" <?php if($discount_available){?>6<?php }else{?>5<?php }?>">
                        <b>Memo</b><br/>
                        <?php echo $header[0]->memo;?>
                    </td>


                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!--footer  -->
    <div id="footer" class="page-footer-new text-center">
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
</div>

