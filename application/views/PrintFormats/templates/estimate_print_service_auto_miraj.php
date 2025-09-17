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
        font-size: 13px !important;

    }
    .col-sm-4-new {
                    width: 35.3333%;
                    float: left;
                    display: inline;
                }
    .table .show-border-footer {
        border: 2px solid black;
    }
    .last{
        border-bottom: 1px solid black;
    }
    .fontsize{
        font-size:12px;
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
    .page-footer-new {
                    position: inherit;
                    bottom: 0;
                    width: 100%;
                    /* border-top: 1px solid black; */
                    /* for demo */
                    margin: 0 auto;
                }
    .page-footer-new2 {
        position: relative;
        bottom: 15px;
        top: 360px;
        width: 95%;
        margin: 0 auto;
        border-top: 1px solid black;
    }
    .no-show-border-new{
        border:0px; 
    }
    .bold{
        font-weight: bold;
    }



</style>

<div id="header" class="container-fluid-new">
    <div style="height:240mm">
        <div class="row" style="margin:15px;">
            <div class="col-sm-7" style="float:left;">
                <img src="<?php echo base_url();?>assets/img/logo/auto_miraj_original_logo_master.jpg" style="width:40%;" class="img img-thumbnail" alt="User Image">
                <p style="font-size:16px;margin:0px"><b>REPAIR ORDER</b></p>
            </div>
            <div class="">
                <h3 class="arial text-right">Attidiya Service [pvt] Ltd</h3>
                <div class="addres text-right">No.47,Attidiya Road,Rathmalana.<br>
                    Tel : 0115766042  <br>
                    Email : <a href="fastfit@automiraj.lk"> fastfit@automiraj.lk</a><br>
                    Website :<a href="www.automiraj.lk"> www.automiraj.lk</a>  
                </div>
            </div>
        </div>
        <br>
        <?php //var_dump($mid[0])?>
        <div class="row">
            

            <table class="table" style="width: 98%;margin: 0 auto;">
                <colgroup>
                    <col width="20%" />
                    <col width="25%" />
                    <col width="20%" />
                    <col width="25%" />
                    
                </colgroup>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Customer's Name </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:-1px !important;"><?php echo $header[0]->cusName;?> </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Job Number </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"> <?php echo $header[0]->serialNo;?> </td> 
                </tr>
                <tr>
                <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Customer Code </td>
                    <td class="show-borboldder " style="padding-left:15px;border-right:-1px !important;">A00003 </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Vehicle No  </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"> <?php echo $mid[0] ->ship_via;?> </td> 
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;" rowspan="3"> Address </td>
                    <td class="show-border bold"  style="padding-left:15px;border-left:0px !important;" rowspan="3"><?php echo nl2br($header[0]->Address);?> </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Vehicle Make/Model  </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;">  <?php echo $mid[0] ->make_model;?> </td> 
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Engine No  </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"> <?php echo $mid[0] ->engine_no;?> </td>
                    
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Chassis No </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"><?php echo $mid[0] ->chasis_no;?> </td>
                    
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Telephone No </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:-1px !important;"> </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Vehicle Color </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"> <?php echo $mid[0] ->vehicle_color;?> </td> 
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Fax </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:-1px !important;"></td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Repair Order Date </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"> <?php echo $mid[0] ->expected;?> </td> 
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Contact Person </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:-1px !important;"> </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Requested Date Time </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"> <?php echo $mid[0] ->expected;?>  </td> 
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Service Advisor </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:-1px !important;"> </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Repair Order Type </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;">  </td> 
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Team Leader </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:-1px !important;"> </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> Odometer Reading (km) </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;">  </td> 
                </tr>
                <tr>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> CQMS No </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:-1px !important;"> </td>
                    <td class="show-border "  style="padding-left:15px;border-left:0px !important;"> DOP </td>
                    <td class="show-border bold" style="padding-left:15px;border-right:0px !important;"> </td> 
                </tr> 
                
            </table>

        </div>
    
        <br>
        <div class="row">
            <table class="table" style="width: 98%;margin: 0 auto;">
                <colgroup>
                   
                    <col width="80%"/>
                    <col width="20%"/>
                </colgroup>
                <thead>
                    <tr class="fontsizesimple" style="height:28px;">
                        <th>Work Guid</th>
                        <th>Standad Hours</th>
                        
                    </tr>
                    
                </thead>
                <tbody>
                <?php

                    $totalhour=0;
                    foreach($grid['res'] as $row) {
                        $hour      =   $row->{"qty_2"};
                        $totalhour = $totalhour + $hour;
                        ?>
                        <tr class="fontsizesimple">
                            <td class="show-border" style="height: 20px;padding-left:15px;" valign="top" ><?php echo $row->{"des_1"};?></td>
                            <td style="height: 20px;padding-right:15px;" valign="top" class="show-border text-right"><?php echo number_format($row->{"qty_2"});?></td>
                           
                        </tr>
                        <?php
                    }
                    ?>
                     <tr class="show-border fontsizesimple" style="height: 20px">
                        
                        <td class="text-right " style="padding-right:15px"><b>Total Hours</b></td>
                        <td class="text-right" style="padding-right:15px;"><b><?php echo number_format($totalhour);?></b></td>
                    </tr>
                      
                        </tbody>
            </table>
        </div>
    </div>
    <div id="footer" class="page-footer-new text-center" >
        <br/><br/>

        <div class="col-sm-4" >
            ...............................<br/>
            Customer's Signature
        </div>
        <div class="col-sm-4" >
            ...............................<br/>
            Foreman/Superviser.<br>
            Order Accepted
        </div>

        <div class="col-sm-4" >
            ...............................<br/>
            Approve to Invoice By <br>
            Workshop Manger
        </div>
        <br/>

        <?php
        echo $this->print_footer;
        ?>



    </div>
   

</div>
