<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE>  Item Receipt </TITLE>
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
    document.getElementById("link").src = "<?php// echo site_url('Grn_control/updatePrintedData'); ?>";
          var x =window.document.getElementById("print").innerHTML;
          var body =document.body.innerHTML;
          document.body.innerHTML = x;
          window.print();
          document.body.innerHTML = body;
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
        <div id="print" style= "width:800px;  height:1500px;margin-left:5px">
    <div id="content" class="content" style="max-width:95%;margin:auto;width:120%;">
 
<iframe id="link" name="link" style="display:none;"></iframe>

    <!--<center><img src="<?php echo base_url();?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>-->
            <center><h1><?php echo $this->companyInfo['comName'];?></h1></center>
             <center><p><?php echo $this->companyInfo['address'];?> Tel.<?php echo $this->companyInfo['phone']." "."Fax:".$this->companyInfo['fax'];?><br/>
                 E-mail: <?php echo $this->companyInfo['email'];?></p></center>
               
        <center><h3> Item Receipt
                 </h3></center>
        <b><hr> </hr><b>
        <!--<p><b>====================================================================================<b></p>-->
<!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
        -->
       <?php  //echo $_SESSION['Item Receipt_update.$username']['res1']['serialNo'] //$d = sizeof($grid['res']);
                    //    echo $d;exit();?>
              <div class="col-md-12">
            <div class="col-md-6">
        <div style="clear:both;"></div>
               <TABLE style="border:solid white;float:left;font-size:12px "><thead>
            <tr><th style="front-size:10px">Date:</TH>
              
                  
          <td style="border:solid white;font-size:12px;width:100px"><?php echo $header[0]->date; ?></td>
</tr>
            <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px">Item Receipt No:</TH>
           <td style="border:solid white;font-size:12px;"><?php echo $header[0]->serialNo;?></td></tr>

            </thead>
               </TABLE> </div>


        <div class="col-md-8">
                <TABLE style="border:solid white;float:right;font-size:12px;"><thead>
            <tr  ><th>Ref.Bill No:</TH>
                  <!--<>-->
                  <!--<td style="border:solid white;font-size:12px;"><?php // $username = $_SESSION['session_user_data']['userName']; $array= $username.'Item Receipt_update'; echo'<pre>'; print_r($_SESSION[$array]); echo $_SESSION[$array]['res1']['id'];  ?></td></tr>-->
                  <td style="border:solid white;font-size:12px;"><?php echo  $mid[0]->serialNo;  ?></td></tr>
            <tr >
           <th style="border:solid white;font-size:12px;">Supplier:
           </th>
            <td style="border:solid white;font-size:12px;"><?php echo $header[0]->cusName; ?></td></tr>
                  <tr >
           <th style="border:solid white;font-size:12px;">
           </th>
             <td style="border:solid white;font-size:12px;"><?php $splitStr= explode(",", $header[0]->Address);
                                foreach ($splitStr as $str) {
                                    print_r( $str);
                                    echo '<br>';
                                }  if(!empty($telephone[0]->phone)){ echo $telephone[0]->phone;} ?></td>
</tr>
            </thead>
        </TABLE>
            
        </div>
        </div>
        <br>
        </br>
<div style="clear:both;"></div><br/>

 <table style="width:100%;font-size:12px;">
                        <tr > <th style="width:6%"><center>Sr.No</center></th>
                            <th style="width:20%"><center>Item</center></th>
                            <th style="width:44"><center>Description</center></th>
                            <th style="width:5%"><center>Qty</center></th>
<!--                             <th style="width:15%"><center>Unit  Price</center></th>
                            <th style="width:10%"><center>Discount</center></th>
                            <th style="width:15"><center>Net Value</center></th>-->
                           
                        </tr>
   
                        <?php
                      
                        $d = sizeof($grid['res']);
                      //echo $d;exit();
                        for ($i = 0; $i < $d; $i++) {
                            if(!empty($grid['res'][$i]->item_code_0)){
                            if($i==count($grid['res'])){
                                $style="";
                            }else{
                                $style="border-bottom:1px solid#FFF;";
                            }
                            
                            ?>
                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                <td style="<?php echo $style;?>"     ><center><?php echo $i+1; ?></center></td>
                                <td style="align:left;<?php echo $style;?>"><?php echo $grid['res'][$i]->item_code_0; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><?php echo $grid['res'][$i]->des_1; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><center><?php echo $grid['res'][$i]->qty_2; ?></center></td>
                                    <!--<td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $grid['res'][$i]->rate_3, 2);  ?></td>-->
                                        <!--<td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $grid['res'][$i]->discount_6, 2);  ?></td>-->
                                    <!--<td><center><?php //echo $mid[0]->i]['rate_txt'];   ?> </center></td>--> 
                                <!--<td style="text-align:right;<?php echo $style;?>"><?php echo number_format((double) $grid['res'][$i]->sub_tot_7, 2);  ?> </td>-->
<!--                                <td style="text-align:right"><?php //echo number_format((double) $mid[0]->i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $mid[0]->i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $mid[0]->i]['amount_txt'], 2); ?></td>-->
                                    </tr> <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
                        }}
                            if(count($grid['res'])<15){
                               for($i=0;$i<(15-count($grid['res']));$i++){?>
          <tr style="<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>" >
                                <td style="<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>"     ><center></center></td>
                                <td style="<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                <td style="<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>
                                    <!--<td style="text-align:right;<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                                        <!--<td style="text-align:right;<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                                    <!--<td><center><?php //echo $mid[0]->i]['rate_txt'];   ?> </center></td>--> 
                                <!--<td style="text-align:right;<?php if($i!=(14-count($grid['res']))){echo 'border-bottom:1px solid#FFF;';}?>"></td>-->
<!--                                <td style="text-align:right"><?php //echo number_format((double) $mid[0]->i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $mid[0]->i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $mid[0]->i]['amount_txt'], 2); ?></td>-->
                                    </tr>                        
     <?php
                               } 
                            }
                            ?>
                       
                  
                          
<!--                              <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                          
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                               <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black "><b><i>SUB TOTAL</i></b><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black;"><b><?php //echo number_format((double)$_SESSION['Item Receipt_update']['res4']['totalAmount'], 2); ?></b></td>
                        </tr>-->
     
                         <?php 
                         $nbt=$footer[0]->totalAmount1; 
                         if( $nbt != 0){
         ?>
                  
<!--                        <tr style="border:1px solid white;"> 
                            <td style="border: white"><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                           
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                              <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>NBT AMOUNT</i></b><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['Item Receipt_update']['res4']['totalAmount1'], 2); ?></b></td>
                        </tr>-->
      <?php }
      else {
          
      }
     ?>
     <?php 
    //  $vat=$res4['totalAmount3']; 
    //  if(!empty($vat)){

        $vat=$nbt=$footer[0]->totalAmount3; 
        if( $vat != 0){

         ?>
<!--       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>VAT AMOUNT</i></b><?php; //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['Item Receipt_update']['res4']['totalAmount3'], 2); ?></b></td>
                        </tr>-->
    <?php }
     ?>
     
     <?php 
     
    //  $discount=$res4['footer_discount']; 
    //  if(!empty($discount)){

        $footer_discount=$footer_discount=$footer[0]->footer_discount; 
            if( $footer_discount != 0){

         ?>
<!--       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>DISCOUNT</i></b><?php; //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['Item Receipt_update']['res4']['footer_discount'], 2); ?></b></td>
                        </tr>-->
    <?php }
     ?>
   
     

 
      
<!--       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                           
                            <td style="border: none"><?php //$mid[0]->i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$mid[0]->i]['number_txt'];   ?></td>
                              <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black;border-top:1px solid black; "><b><i>TOTAL</i></b><?php //$mid[0]->i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black;border-top:1px solid black; "><?php //$mid[0]->i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['Item Receipt_update' ]['res4']['totalAmount4'], 2); ?></b></td>
                        </tr>-->
              </table>
		








<div style="clear:both;"></div><br><br>
 <div class="col-lg-12">

    </div>
        <br/>
   <table class="fixed" id="itemlist"   style="align:right"><thead>
                       <tr >    <td style="border:solid white;font-size:12px;" width="140px"><p><?php //echo "O/C"." "; ?><?php //echo  $_SESSION['session_user_data']['userName'];?></td>
                           <td style="border:solid white;" width="60px"><p style="font-color:white"></td>
          <td style="border:solid white;font-size:12px;" width="140px"></td>
               <td style="border:solid white;" width="50px"><p style="font-color:white"></td>
               <td style="border:solid white;font-size:12px;" width="170px"><p>..........................................................</br><center> Authorized Signature</center></p></td>
            <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">...........................................................</br><center>Received By</center></p></td>

            
       </thead></table>

                <table style="width: 100%;">
                    <tr style="border:solid white;">
                        <td style="border:solid white;font-size:12px;padding: 0;"> <p style="text-align: left;">Printed By (<?php echo $_SESSION['session_user_data']['userName'];?>)</p>
                        </td>
                        <td style="border:solid white;font-size:12px;padding: 0;"><p style="text-align: left;">Print Date & Time <?php echo date("Y-m-d h:i:s");?></p>
                        </td>
                        <td style="border:solid white;font-size:12px;padding: 0;"><?php if($isosts[0]->status == '1'){?><p style="text-align: center"><?php echo $this->isoFormName.' '.$isodata[0]->iso_formnum;?></p><?php }?>
                        </td>
                        <td style="border:solid white;font-size:12px;padding: 0;"><?php if($isosts[0]->status == '1'){?><p style="text-align: center"><?php echo $this->isoNoName.' '.$isodata[0]->isonum;?></p><?php }?>
                        </td>

                    </tr>
                </table>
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
    </html>
