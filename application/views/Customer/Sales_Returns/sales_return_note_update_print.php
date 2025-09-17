<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE> Sales return note </TITLE>
    <STYLE>
        BODY{
            FONT-FAMILY:Arial, Helvetica, sans-serif;
            font-size: 12px;
        }
        
        table {
    border-collapse: collapse;
}

table, th, td,tr {
    border: 1px solid black;
    text-align:left;
    padding:5px;
}
.button {
    background-color: #4CAF50; /* Green */
    border: none;
    color: white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
}

.button2 {background-color: #008CBA;} /* Blue */
.button3 {background-color: #f44336;} /* Red */ 
.button4 {background-color: #e7e7e7; color: black;} /* Gray */ 
.button5 {background-color: #555555;} /* Black */
.button:hover{
opacity:0.6;
}
.button:active{
position:relative;
top:-2px;
left:2px;
}
    </STYLE>
<style type="text/css">
 @page {
     

    size: A4;
  }

  @media (max-width: 6in) {
    @page {
      size: A4;
    }
  }
</style>
       <script>
    function printdoc(){
     
                 document.getElementById("link").src = "<?php  ?>";
                var x = window.document.getElementById("print").innerHTML;
                var body = document.body.innerHTML;
                document.body.innerHTML = x;
                              window.print();
//                if (window.print()) {
////                    alert('zxc');
//                    
//                }
                document.body.innerHTML = body;
   // x.print();
}

    </script>
</Head>

<!--<BODY onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';} ?>">//-->
    <?php //if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';} ?>
<!--  <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>//-->
<input type="submit" style="  background-color: #4CAF50;; border: none;
    color:white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;"  value="Print" onClick="printdoc()">
        <div id="print" style= "width:1000px;  height:1500px;margin-left:5px">
    <div id="content" class="content" style="max-width:595px;margin:auto;width:120%;">
 
   <iframe id="link" name="link" style="display:none;"></iframe>

    <!--<center><img src="<?php echo base_url();?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>-->
           <center><h1><?php echo $header[0]->comName;?></h1></center>
             <center><p><?php echo $header[0]->address;?> Tel.<?php echo $header[0]->phone." "."Fax:".$header[0]->fax;?><br/>
                 E-mail: <?php echo $header[0]->email;?></p></center>
               
        <center><h3> SALES RETURN NOTE
                 </h3></center>
        <b><hr> </hr><b>
        <!--<p><b>====================================================================================<b></p>-->
<!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
        -->
            
        <div class="col-md-12">
            <div class="col-md-6">
        <div style="clear:both;"></div>
               <TABLE style="border:solid white;float:left;font-size:12px "><thead>
            <tr><th style="front-size:10px">Date:</TH>
                
                  
          <td style="border:solid white;font-size:12px;width:100px"><?php echo $res1['date']; ?></td>
</tr>
            <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px">CN No:</TH>
           <td style="border:solid white;font-size:12px;"><?php echo  $_SESSION['sales_return_update']['res1']['serialNo'];?></td></tr>

            </thead>
               </TABLE> </div>


        <div class="col-md-8">
                <TABLE style="border:solid white;float:right;font-size:12px;"><thead>
            <tr  ><th>Ref.Bill No:</TH>
                  
           <td style="border:solid white;font-size:12px;"><?php //echo $res1['cusName']; ?></td></tr>
            <tr >
           <th style="border:solid white;font-size:12px;">Customer:
           </th>
            <td style="border:solid white;font-size:12px;"><?php echo  $_SESSION['sales_return_update']['res1']['cusName']; ?></td></tr>

            </thead>
        </TABLE>
            
        </div>
        </div>
        <br>
        </br>
<div style="clear:both;"></div><br/>

 <table style="width:100%;font-size:12px;">
                        <tr > <th style="width:6%"><center>Sr.No</center></th>
                            <th style="width:25%"><center>Item ID</center></th>
                            <th style="width:39"><center>Item Name</center></th>
                            <th style="width:5%"><center>Qty</center></th>
                             <th style="width:15%"><center>Unit  Price</center></th>
                            <th style="width:10%"><center>Discount</center></th>
                            <th style="width:15"><center>Net Value</center></th>
                           
                        </tr>
   
                        <?php
                        $d = sizeof($res3);
                       // echo $d;
                        for ($i = 0; $i < $d; $i++) {
                              if(!empty($_SESSION['sales_return_update']['res3'][$i]['0_item_code'])){
                            if($i==count($res3)){
                                $style="";
                            }else{
                                $style="border-bottom:1px solid#FFF;";
                            }
                            
                            ?>
                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                <td style="<?php echo $style;?>"     ><center><?php echo $i+1; ?></center></td>
                                <td style="align:left;<?php echo $style;?>"><?php echo  $_SESSION['sales_return_update']['res3'][$i]['0_item_code']; ?></td>
                                <td style="align:left;<?php echo $style;?>"><?php echo  $_SESSION['sales_return_update']['res3'][$i]['1_des']; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><center><?php echo  $_SESSION['sales_return_update']['res3'][$i]['2_qty']; ?></center></td>
                                    <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double)  $_SESSION['sales_return_update']['res3'][$i]['3_rate'], 2);  ?></td>
                                        <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double)  $_SESSION['sales_return_update']['res3'][$i]['6_discount'], 2);  ?></td>
                                    <!--<td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td>--> 
                                <td style="text-align:right;<?php echo $style;?>"><?php echo number_format((double) $_SESSION['sales_return_update']['res3'][$i]['7_sub_tot'], 2);  ?> </td>
<!--                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>-->
                                    </tr> <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
                        }}
                            if(count($res3)<15){
                               for($i=0;$i<(15-count($res3));$i++){?>
          <tr style="<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" >
                                <td style="<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"     ><center></center></td>
                                <td style="<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                <td style="<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>
                                    <td style="text-align:right;<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                        <td style="text-align:right;<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                    <!--<td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td>--> 
                                <td style="text-align:right;<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
<!--                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>-->
                                    </tr>                        
     <?php
                               } 
                            }
                            ?>
                       
                                  
<!--                    <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                          
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                               <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black "><b><i>SUB TOTAL</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black;"><b><?php //echo number_format((double)$_SESSION['sales_return_update']['res4']['totalAmount'], 2); ?></b></td>
                        </tr>-->

                         <?php $discount_footer=$this->input->post("footer_Discount");
                         if(!empty($discount_footer)){
                             ?>

                             <tr style="border:1px solid white;">
                                 <td style="border: white"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>

                                 <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                                 <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>Discount</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>


                                 <td style="text-align:right;border:1px solid black"><b>-<?php echo number_format((double)$discount_footer, 2); ?></b></td>
                             </tr>
                         <?php }
                         ?>
     
                         <?php $nbt=$res4['nbtTotal']; 
                         if(!empty($nbt)){
         ?>
                  
                        <tr style="border:1px solid white;"> 
                            <td style="border: white"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                           
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                              <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>NBT AMOUNT</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['nbtTotal'], 2); ?></b></td>
                        </tr>
      <?php }
      else {
          
      }
     ?>
     <?php $vat=$res4['vatAmount']; 
     if(!empty($vat)){
         ?>
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>VAT AMOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['vatAmount'], 2); ?></b></td>
                        </tr>
    <?php }
     ?>
        <?php // $discount=$res4['footer_discount']; 
    // if(!empty($discount)){
         ?>
<!--       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>DISCOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php //echo number_format((double)$_SESSION['pass_data']['res4']['footer_discount'], 2); ?></b></td>
                        </tr>-->
    <?php
    //}
     ?>
   
     

 
      
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                           
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                              <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black;border-top:1px solid black; "><b><i>TOTAL</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black;border-top:1px solid black; "><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['sales_return_update']['res4']['totalAmount4'], 2); ?></b></td>
                        </tr>
              </table>
		









<div style="clear:both;"></div><br><br>
 <div class="col-lg-12">

    </div>
        <br/>
   <table class="fixed" id="itemlist"   style="align:right"><thead>
                       <tr >    <td style="border:solid white;font-size:12px;" width="140px"><p><?php echo "O/C"." "; ?><?php echo  $_SESSION['session_user_data']['userName'];?></td>
                           <td style="border:solid white;" width="60px"><p style="font-color:white"></td>
          <td style="border:solid white;font-size:12px;" width="140px"></td>
               <td style="border:solid white;" width="50px"><p style="font-color:white"></td>
               <td style="border:solid white;font-size:12px;" width="170px"><p>..........................................................</br><center> Manager</center></p></td>
            <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">...........................................................</br><center>Received By</center></p></td>

            
       </thead></table></br>
<!--<center><b>"This is a computer generated invoice and does not require any stamp or signature"</b></center>
<br/><br/>
<center>Cheque should be drawn in favour of "QB LANKA (PVT) LTD" & Crossed A/C Payee Only. Any disputed on the contents of the invoice should be communicated.</center>-->


</div>
</BODY>
    <script>
        function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
        </script>
    </html><?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

