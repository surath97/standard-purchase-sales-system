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
    <div style="height:220mm">
        <!-- header -->
        <div id="header" class="row" style="margin:15px;">
            <div class="col-sm-3" style="float:left;">
                <img src="<?php echo base_url();?>assets/img/logo/auto_miraj_original_logo_master.jpg" style="width:100%;" class="img img-thumbnail" alt="User Image">
                
            </div>
            <div class="text-right">
                <h3 class="arial">Attidiya Service [pvt] Ltd</h3>
                <div class="addres">No.47,Attidiya Road,Rathmalana.<br>
                Tel : 0115766042 <br>
                Email : <a href="fastfit@automiraj.lk"> fastfit@automiraj.lk</a> <br>
                Website : <a href="www.automiraj.lk"> www.automiraj.lk</a> </div>
            </div>
            <div><p style="font-size:16px;margin:0px"><b>SUPPLEMENTARY ESTIMATE</b></p></div>
        </div>
      
        <!-- mid -->
        <div class="row">
            <table class="table" style="width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="20%" />
                    <col width="20%" />
                    <col width="20%" />
                    <col width="20%" />
                    
                </colgroup>
                <tr>
                    <td class="show-border"  style="padding-left:15px;border-left:-1px !important;font-size:13px;" colspan="2" rowspan="3">
                        <p class="fontsizesimple"><b><?php echo $header[0]->cusName; ?>  <br>           
                        <?php echo nl2br( $header[0]->Address); ?></b></p> 
                    </td>
                    <td style="padding-left:15px;border-right:0px !important;" class="show-border">
                        <p style="font-size:13px;margin:5px 0px 0px 15px;"> DATE  </p>
                    </td>
                    <td style="padding-left:15px;border-right:-1px !important;" class="show-border">
                        <p class="fontsizesimple" style="margin:5px 0px 0px 15px;"><b><?php echo $header[0]->date;?></b></p>
                    </td>   
                </tr>
                <tr>
                    <td style="padding-left:15px;border-right:0px !important;" class="show-border">
                        <p style="font-size:13px;margin:5px 0px 0px 15px;"> ESTIMATE NO  </p>
                    </td>
                    <td style="padding-left:15px;border-right:-1px !important;" class="show-border">
                        <p class="fontsizesimple" style="margin:5px 0px 0px 15px;"><b><?php echo $header[0]->serialNo;?></b></p>
                    </td>
                </tr>
                <tr>
                    <td style="padding-left:15px;border-right:0px !important;" class="show-border">
                        <p style="font-size:13px;margin:5px 0px 0px 15px;"> RECEIVED BY  </p>
                    </td>
                    <td style="padding-left:15px;border-right:-1px !important;" class="show-border">
                        <p class="fontsizesimple" style="margin:5px 0px 0px 15px;"><b><?php echo $mid[0] ->order_by;?></b></p>
                    </td>
                </tr>
                <tr style="border-right:-1px !important;" >
                    <td class="no-show-border "> <p style="margin:0px 0px 0px 15px;font-size:10px; "> VEHICLE REG    </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->ship_via;?> </p></td>
                    <td class="no-show-border "><p style="margin:0px 0px 0px 15px;font-size:10px; "> YEAR OF MANUFACTURE  </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->year_of_manuf;?> </p></td>
                </tr>
                <tr>
                    <td class="no-show-border "> <p style="margin:0px 0px 0px 15px;font-size:10px; "> MAKE / MODEL    </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->make_model;?>  </p></td>
                    <td class="no-show-border "><p style="margin:0px 0px 0px 15px;font-size:10px; "> LAST MILAGE   </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->LastMileage;?>  </p></td>
                </tr>
                <tr>
                    <td class="no-show-border "> <p style="margin:0px 0px 0px 15px;font-size:10px; ">CHASSIS NO   </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->chasis_no;?>  </p></td>
                    <td class="no-show-border "><p style="margin:0px 0px 0px 15px;font-size:10px; "> START DATE/TIME </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->expected;?> </p></td>
                </tr>
                <tr class="last">
                    <td class="no-show-border "> <p style="margin:0px 0px 0px 15px;font-size:10px; ">ENGINE NO  </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->engine_no;?> </p></td>
                    <td class="no-show-border "><p style="margin:0px 0px 0px 15px;font-size:10px; "> LAST SERVICE DATE   </p></td>
                    <td class="no-show-border bold"> <p style="margin:0px 0px 0px 15px;font-size:13px"> : &nbsp;&nbsp;<?php echo $mid[0] ->due_date;?>  </p></td>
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
                </colgroup>
                <thead>
                    <tr style="height:28px;">
                        <th style="border-left:0px !important;font-size:14px;">Code</th>
                        <th style="font-size:13px;">Description</th>
                        <th style="font-size:13px;">Qty.</th>
                        <th style="font-size:13px;">Rate</th>
                        <th style="font-size:13px;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $z = 1;
                    $meterial = 0;
                    $labour = 0;
                    foreach ($grid['res'] as $row) {

                        $qty    =   $row->{"qty_2"};
                        $rate   =   $row->{"rate_3"};
                        $type    =   $row->{"type"};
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
                        if ($type == "Inventory Part") {
                           
                            $meterial   =   $meterial + $total ;
                           
                        }else{
                            
                            $labour   =   $labour + $total ;
                        }
                    ?>
                    <tr>
                        <td style="height: 20px;padding-right:15px;font-size:14px;" class="text-center show-border" valign="top"><?php echo $z++; ?></td>
                        <td style="height: 20px;padding-left:15px;font-size:14px;" class="show-border" valign="top"><?php echo $row->{"des_1"}; ?></td>
                        <td style="height: 20px;padding-right:15px;font-size:14px;" class="text-right show-border" valign="top" class="text-right"><?php echo number_format($qty, 2); ?></td>
                        <td style="height: 20px;padding-right:15px;font-size:14px;" class="text-right show-border" valign="top" class="text-right"><?php echo number_format($rate, 2); ?></td>
                        <td style="height: 20px;padding-right:15px;font-size:14px;" class="show-border text-right " valign="top" class="text-right"><?php echo number_format($total, 2); ?></td>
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
                </tbody>
            </table>
        </div>
    </div>

    <!--footer  -->
    <div id="footer" class="page-footer-new text-center">
        <table class="table2" style="width: 98%;margin: 0 auto;">
            <colgroup>
                <col width="40%" />
                <col width="20%" />
                <col width="20%" />
            </colgroup>
            <tbody>
            
                <tr>
                    <td class="no-show-border" rowspan="5"  colspan="2"></td>
                    <td class="text-center show-border" style="font-size:13px; padding-right:15px"><b>LABOUR TOTAL</b></td>
                    <td class="text-right show-border" style="padding-right:15px;"><b><?php echo number_format($labour,2)?></b></td>
                </tr>
                <tr>
                    <td class="text-center show-border" style="font-size:13px; padding-right:15px"><b>MATERIAL TOTAL</b></td>
                    <td class="text-right show-border" style="padding-right:15px;"><b><?php echo number_format($meterial,2)?></b></td>
                            
                </tr>
                <tr>
                    <td class="text-center show-border" style="font-size:13px; padding-right:15px"><b>SUB TOTAL</b></td>
                    <td class="text-right show-border" style="padding-right:15px;"><b><?php echo number_format($footer[0]->totalAmount,2);?></b></td>
                </tr>
                <tr>
                    <td class="text-center show-border" style="font-size:13px; padding-right:15px"><b>VAT (<?php echo $footer[0]->cmb1;?>%)</b></td>
                    <td class="text-right show-border" style="padding-right:15px;"><b><?php echo number_format($footer[0]->totalAmount3,2);?></b></td>
                </tr>
                <tr>
                    <td class="text-center show-border" style="font-size:13px; padding-right:15px"><b>Total</b></td>
                    <td class="text-right show-border" style="padding-right:15px;"><b><?php echo number_format($footer[0]->totalAmount4,2);?></b></td>
                </tr>
               
            </tbody>
        </table>

        <p>*** This is estimate prepared without dismatling components from the vehicle,if additional repairs found <br> while carry out the job,seperate
        estimate will be forwarded for the necessary approval.</p>   
        <?php
        echo $this->print_footer;
        ?>
    </div>
</div>

