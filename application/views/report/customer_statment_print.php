
<div id="header" class="" style="width:95%;margin:auto;padding-top:10px">
  <span class="text-center"><h4>CUSTOMER STATEMENTS</h4> </span>
</div>
 
<table style="width:95%;margin:auto;">
  <thead>
    
    </thead>
    <tbody>
    <tr>
    <td>
            <div class="page" style="">
            <table style="width: 100%">
                    <colgroup>
                        <col width="100%"/>
                         
                        
                    </colgroup>
                    <tr>
                        <td valign="top"  ><h4 style="font-weight: bold"><?php echo $this->companyInfo['comName'];?></h4></td>
                        
                    </tr>
                    <tr>
                        <td valign="top"  ><p style="margin: 0px"><?php echo $this->companyInfo['address'];?></br></td>
                        
                    </tr>
                    <tr>
                        <td valign="top"  ><b>Tel-</b> <?php echo $this->companyInfo['mobile'];?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Fax-</b> <?php echo $this->companyInfo['fax'];?> </br></td>
                        
                    </tr>
                    <tr>
                        <td valign="top"  colspan="3"><b>Email-</b> <?php echo $this->companyInfo['email'];?>  </br></td>
                         
                    </tr>
                    <tr>
                        <td valign="top"  colspan="3"><b>Web-</b> <?php echo $this->companyInfo['web'];?>  </br></td>
                        
                    </tr>
            </table>
            </div>
    </td>
    </tr>
    </tbody>
</table>


</br>
<table style="width:95%;margin:auto;padding-bottom:10px">
    

    <tbody>
    <tr>
        <td>
            <div class="page" style="">

                <table style="width: 100%">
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
                        <td valign="top"><b>Statement Date</b></td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $statmentdate;?></td>
                        <td valign="top"></td>
                        <td valign="top"> </td>
                        <td valign="top"></td>
                        <td valign="top"> </td>
                    </tr>
                    <tr>
                        <td valign="top"><b>Customer Name</b></td>
                        <td valign="top">:</td>
                        <td valign="top"><?php echo $venderData[0]->cusName;?></td>
                        <td valign="top"></td>
                        <td valign="top"></td>
                        <td valign="top"></td>
                        <td valign="top"> </td>
                    </tr>
                    <tr>
                        <td valign="top" rowspan="3"><b>Customer Address</b></td>
                        <td valign="top" rowspan="3">:</td>
                        <td valign="top" rowspan="3"><?php echo $venderData[0]->address;?></td>
                        <td valign="top"></td>
                        <td valign="top"> </td>
                        <td valign="top"></td>
                        <td valign="top"> </td>
                    </tr>
                   
                    
                     
                </table>

                <br/>
                <br/>
               
                <!-- <table class="table grid-table" style=""> -->
                <table class="table" style="">
                    <colgroup>
                        <col width="18%"/>
                        <col width="20%"/>
                        <col width="15%"/>
                        <col width="15%"/>
                        <col width="15%"/>
                        <col width="15%"/>
                        <col width="10%"/>
                          
                    </colgroup>
                    <thead>
                    <tr>
                     
                    <th style="height: 23px;text-align: center" >Type</th>
                    <th style="height: 23px;text-align: center" >Serial No</th>
                    <th style="height: 23px;text-align: center" >Date</th>
                    <th style="height: 23px;text-align: center" >Original Amount</th>
                    <th style="height: 23px;text-align: center" >Received Amount</th>
                    <th style="height: 23px;text-align: center" >Total Amount</th>
                    <th style="height: 23px;text-align: center" >Age</th>
                    </tr>
                    
                    </thead>
                    <tbody>
                    <?php
                  $prev   =   "";
                  $final_total    =   0;
                  $final_original    =   0;
                  $final_received =   0;
                  $sub_total      =   0;
                  $sub_original      =   0;
                  $sub_received      =   0;
                  $i              =   0;
                  $openingBal     =   0;
                  $v              =   0;
                  $v=0;
                  $prev   =   "";
                  $prev   =   "";
                  $today          =   date("Y-m-d");

                  foreach($table_data as $row){
                    $openingBal    =   0;
                    $openingBal_foreign    =   0;

                    if($row->debit!=0){
                      $base_amount    =   $row->debit;
                      $foreign_base_amount    =   $row->foreign_amount_debit;
                    }else{
                      $base_amount    =   $row->credit* -1;
                      $foreign_base_amount    =   $row->foreign_amount_credit* -1;
                    }

                    $original = $row->originalAmount;
                    $received = $row->payment;
                    if((float)$base_amount!=0){
                      if($row->cusName!=$prev){
                        if($i!=0){
                          ?>
                          <tr>
                            <td style="text-align: left; text-decoration: unset;" colspan="3"><b>Total <?php echo $prev;?></b></td>
                            <td style="text-align: right; text-decoration: unset;"><b><?php echo number_format($sub_original,2);?></b></td>
                            <td style="text-align: right; text-decoration: unset;"><b><?php echo number_format($sub_received,2);?></b></td>
                            <td style="text-align: right; text-decoration: unset;"><b><?php echo number_format($sub_total,2);?></b></td>
                            <td style="text-align: right; text-decoration: unset;"></td>
                            
                          <?php
                          $sub_total=0;
                          $sub_original=0;
                          $sub_received=0;
                          $foreign_sub_total=0;
                        }
                        ?>
                        <tr>
                          <td style="text-align: center" colspan="7"><b></b></td>
                          
                        </tr>
                        
                        <?php
                        $prev=$row->cusName;
                        $sub_total          +=$openingBal;
                        $foreign_sub_total          +=$openingBal_foreign;
                        $final_total         +=$openingBal;
                        $foreign_final_total         +=$openingBal_foreign;
                        ?>
                        <?php
                      }
                      if(empty($row->due_date)){
                        $due_date   =   $row->date;
                      }else{
                        $due_date   =   $row->due_date;
                      }
                      $date1=date_create($due_date);
                      $date2=date_create($to);
                      $diff=date_diff($date1,$date2);
                      $aging= $diff->format("%a");

                      if($due_date>$to){
                        $aging = 0;
                      }
                      $sub_total          +=$base_amount;
                      $sub_original          +=$original;
                      $sub_received          +=$received;
                      $foreign_sub_total          +=$foreign_base_amount;
                      $final_total         +=$base_amount;
                      $final_original         +=$original;
                      $final_received         +=$original;
                      $foreign_final_total         +=$foreign_base_amount;
                      if(!empty($row->type)) {
                        ?>

                        <tr>
                           
                          <td style="text-align: left"><?php echo $row->type; ?></td>
                          <td style="text-align: left"><?php echo $row->serialNo; ?></td>
                          <td style="text-align: center;background-color: <?php if ($row->date > $today) {echo $this->highlightedColor;} ?>"><?php echo $row->date; ?></td>
                          
                          <td style="text-align: right"><?php echo number_format($original, 2); ?></td>
                          <td style="text-align: right"><?php echo number_format($received, 2); ?></td>
                          <td style="text-align: right"><?php echo number_format($base_amount, 2); ?></td>
                          <td style="text-align: right"><?php echo $aging; ?></td>
                          
                         
                          
                      </tr>


                      <?php
                    }
                    $i++;
                  }

                }
                ?>

                <tr>
                  <td style="text-align: left;border-top: 1px solid black;border-bottom: 1px solid black" colspan="3" ><b>Total <?php echo $prev;?></b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"><b><?php echo number_format($sub_original,2);?></b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"><b><?php echo number_format($sub_received,2);?></b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"><b><?php echo number_format($sub_total,2);?></b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"></td>
                  
                </tr>

                

                <tr>
                  <td style="text-align: left;border-top: 1px solid black;border-bottom: 1px solid black" colspan="3" ><b> Total</b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"><b><?php echo number_format($final_original,2);?></b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"><b><?php echo number_format($final_received,2);?></b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"><b><?php echo number_format($final_total,2);?></b></td>
                  <td style="text-align: right;border-top: 1px solid black;border-bottom: 1px solid black"></td>
                   
                </tr>
                    </tbody>
                </table>


              </br>
              <br/>
              <br/>



              <!-- <table class="table grid-table" style=""> -->
              <table class="table" style="">
                    <colgroup>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        <col width="20%"/>
                        
                          
                    </colgroup>
                    <thead>
                    <th style="text-align: center" > < 30 </th>
                    <th style="text-align: center" >1-30</th>
                    <th style="text-align: center" >31-60</th>
                    <th style="text-align: center" >61-90</th>
                    <th style="text-align: center" >>90</th>
                    <th style="text-align: center" >Total</th>
                    </thead>
                    <tbody>
                    <?php
                  $prev   =   "";
                  $final_total    =   0;
                  $sub_total      =   0;
                  $i              =   0;
                  $openingBal     =   0;
                  $v              =   0;

                  $data_1         =   array();
                  $data_2         =   array();
                  $data_3         =   array();
                  $data_4         =   array();
                  $data_5         =   array();

                  $inc_1          =   0;
                  $inc_2          =   0;
                  $inc_3          =   0;
                  $inc_4          =   0;
                  $inc_5          =   0;

                  $all_total      =   0;
                  $all_total1      =   0;
                  $all_total2      =   0;
                  $all_total3      =   0;
                  $all_total4      =   0;
                  $all_total5      =   0;

                  foreach($table_data as $row){

                    if($row->debit!=0){
                      $base_amount    =   $row->debit ;
                      $foreign_base_amount    =   $row->foreign_amount_debit ;
                    }else{
                      $base_amount    =   $row->credit* -1;
                      $foreign_base_amount    =   $row->foreign_amount_credit* -1;
                    }

                    if($base_amount<>0){
                      $all_total+=$base_amount;
                      $foreign_all_total+=$foreign_base_amount;
                      if(empty($row->due_date)){
                        $due_date   =   $row->date;
                      }else{
                        $due_date   =   $row->due_date;
                      }
                      $date1          =   date_create($due_date);
                      $date2          =   date_create($to);
                      $diff           =   date_diff($date1,$date2);
                      $aging          =   $diff->format("%a");

                      if(!isset($data_1[$row->cusName]['o_7'])){
                        $data_1[$row->cusName]['o_7']=0;
                      }


                      if($to<$due_date){
                        $aging  =  "";
                      }

                      if($aging<1){
                        $data_1[$row->cusName]['cusName']=$row->cusName;
                        $data_1[$row->cusName]['currency']=$row->currency;
                        if(!isset($data_1[$row->cusName]['o_1'])){
                          $data_1[$row->cusName]['o_1']=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }else{
                          $data_1[$row->cusName]['o_1']+=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }
                        $all_total1+=$base_amount;
                      }else if($aging<31){
                        $data_1[$row->cusName]['cusName']=$row->cusName;
                        $data_1[$row->cusName]['currency']=$row->currency;
                        if(!isset($data_1[$row->cusName]['o_2'])){
                          $data_1[$row->cusName]['o_2']=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }else{
                          $data_1[$row->cusName]['o_2']+=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }
                        $all_total2+=$base_amount;
                      }else if($aging<61){
                        $data_1[$row->cusName]['cusName']=$row->cusName;
                        $data_1[$row->cusName]['currency']=$row->currency;
                        if(!isset($data_1[$row->cusName]['o_3'])){
                          $data_1[$row->cusName]['o_3']=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }else{
                          $data_1[$row->cusName]['o_3']+=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }
                        $all_total3+=$base_amount;
                      }else if($aging<91){
                        $data_1[$row->cusName]['cusName']=$row->cusName;
                        $data_1[$row->cusName]['currency']=$row->currency;
                        if(!isset($data_1[$row->cusName]['o_4'])){
                          $data_1[$row->cusName]['o_4']=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }else{
                          $data_1[$row->cusName]['o_4']+=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }
                        $all_total4+=$base_amount;
                      }else{
                        $data_1[$row->cusName]['cusName']=$row->cusName;
                        $data_1[$row->cusName]['currency']=$row->currency;
                        if(!isset($data_1[$row->cusName]['o_5'])){
                          $data_1[$row->cusName]['o_5']=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }else{
                          $data_1[$row->cusName]['o_5']+=$base_amount;
                          $data_1[$row->cusName]['o_7']+=$base_amount;
                          $data_1[$row->cusName]['o_8']+=$foreign_base_amount;
                        }
                        $all_total5+=$base_amount;
                      }
                    }
                  }

                  $v=0;
                  $prev   =   "";
                  $prev   =   "";
                  ?>

                  <?php
                  foreach($data_1 as $row){?>
                    <tr>
                       
                      <td style="text-align: right; text-decoration:inherit;border-bottom:1px solid black" ><?php echo number_format($row['o_1'],2);?></td>
                      <td style="text-align: right; text-decoration:inherit;border-bottom:1px solid black" ><?php echo number_format($row['o_2'],2);?></td>
                      <td style="text-align: right; text-decoration:inherit;border-bottom:1px solid black" ><?php echo number_format($row['o_3'],2);?></td>
                      <td style="text-align: right; text-decoration:inherit;border-bottom:1px solid black" ><?php echo number_format($row['o_4'],2);?></td>
                      <td style="text-align: right; text-decoration:inherit;border-bottom:1px solid black" ><?php echo number_format($row['o_5'],2);?></td>
                      <td style="text-align: right; text-decoration:inherit;border-bottom:1px solid black" ><?php echo number_format($row['o_7'],2);?></td>
                      
                    </tr>
                    <?php
                  }
                  ?>
                  <!-- <tr>
                    
                    <th style="text-align: right; text-decoration:inherit;" ><b><?php //echo number_format($all_total1,2);?></b></th>
                    <th style="text-align: right; text-decoration:inherit;" ><b><?php //echo number_format($all_total2,2);?></b></th>
                    <th style="text-align: right; text-decoration:inherit;" ><b><?php //echo number_format($all_total3,2);?></b></th>
                    <th style="text-align: right; text-decoration:inherit;" ><b><?php //echo number_format($all_total4,2);?></b></th>
                    <th style="text-align: right; text-decoration:inherit;" ><b><?php //echo number_format($all_total5,2);?></b></th>
                    <th style="text-align: right; text-decoration:inherit;" ><b><?php //echo number_format($all_total,2);?></b></th>
                   
                     
                  </tr> -->
                    </tbody>

              </table>

                </br>

                <div>
                  <p>Note:<?php echo $memo;?></p>
                </div>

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

 
</div>