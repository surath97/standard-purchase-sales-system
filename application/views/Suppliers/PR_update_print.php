<!--<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE>Purchase Requisition </TITLE>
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
    document.getElementById("link").src = "<?php ?>";
          var x =window.document.getElementById("print").innerHTML;
          var body =document.body.innerHTML;
          document.body.innerHTML = x;
          window.print();
          document.body.innerHTML = body;
}

    </script>
</Head>

<BODY onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';} ?>">//
    <?php //if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';} ?>
  <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>//
<input type="button" style="  background-color: #4CAF50;; border: none;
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

    <center><img src="<?php echo base_url();?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>
        <center><h1><?php echo $header[0]->comName;?></h1></center>
             <center><p><?php echo $header[0]->address;?> Tel.<?php echo $header[0]->phone." "."Fax:".$header[0]->fax;?><br/>
                 E-mail: <?php echo $header[0]->email;?></p></center>
               
        <center><h3>PURCHASE REQUISITION
                 </h3></center>
        <b><hr> </hr><b>
        <p><b>====================================================================================<b></p>
       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
        
  <div class="col-md-12">
            <div class="col-md-6">
        <div style="clear:both;"></div>
               <TABLE style="border:solid white;float:left;font-size:12px "><thead>
            <tr><th style="front-size:10px">PR No:</TH>
                  
          <td style="border:solid white;font-size:12px;width:100px"><?php echo $res1['serialNo']; ?></td>
</tr>
            <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px">Date:</TH>
           <td style="border:solid white;font-size:12px;"><?php echo $res1['date'];?></td></tr>
          <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px"></TH>
           <td style="border:solid white;font-size:12px;"><?php//echo //$res1['serialno'];?></td></tr>
            </thead>
               </TABLE> </div>


        <div class="col-md-6">
                <TABLE style="border:solid white;float:right;font-size:12px;"><thead>
            <tr  ><th>Supplier:</TH>
                  
           <td style="border:solid white;font-size:12px;"><?php echo $res1['cusName']; ?></td></tr>
            <tr>
           <td style="border:solid white;font-size:12px;">
           </td>
             <td style="border:solid white;font-size:12px;"><?php $splitStr= explode(",", $res1['Address']);
                                foreach ($splitStr as $str) {
                                    print_r( $str);
                                    echo '<br>';
                                }  if(!empty($telephone[0]->phone)){ echo $telephone[0]->phone;} ?></td>
</tr>

            </thead>
        </TABLE>
            
        </div>
        </div>
        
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
                        for ($i = 0; $i < $d; $i++) {
                             if(!empty($res3[$i]['0_item_code'])){
                            if($i==count($res3)){
                                $style="";
                            }else{
                                $style="border-bottom:1px solid#FFF;";
                            }
                            
                            ?>
                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                <td style="<?php echo $style;?>"     ><center><?php echo $i+1; ?></center></td>
                                <td style="align:left;<?php echo $style;?>"><?php echo $res3[$i]['0_item_code']; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><?php echo $res3[$i]['1_des'];  ?></td>
                                <td style="align:left;<?php echo $style;?>" ><center><?php echo $res3[$i]['2_qty']; ?></center></td>
                                    <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $res3[$i]['3_rate'], 2);  ?></td>
                                        <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double)  $res3[$i]['6_discount'], 2);  ?></td>
                                    <td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td> 
                                <td style="text-align:right;<?php echo $style;?>"><?php echo number_format((double)$res3[$i]['7_sub_tot'], 2);  ?> </td>
                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>
                                    </tr> <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
                        }
                        
                           }
                            if(count($res3)<16){
                               for($i=0;$i<(16-count($res3));$i++){?>
          <tr style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" >
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"     ><center></center></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>
                                    <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                        <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                    <td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td> 
                                <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>
                                    </tr>                        
     <?php
                               } 
                            }
                            ?>
                       
     
                
     
                         <?php $nbt=$res4['totalAmount1']; 
                         if(!empty($nbt)){
         ?>
                  
                        <tr style="border:1px solid white;"> 
                            <td style="border: white"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                           
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                              <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>NBT AMOUNT</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['totalAmount1'], 2); ?></b></td>
                        </tr>
      <?php }
      else {
          
      }
     ?>
     <?php $vat=$nbt=$res4['totalAmount3']; 
     if(!empty($vat)){
         ?>
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>VAT AMOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['totalAmount3'], 2); ?></b></td>
                        </tr>
    <?php }
     ?>
        <?php // $discount=$res4['footer_discount']; 
    // if(!empty($discount)){
         ?>
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>DISCOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php //echo number_format((double)$_SESSION['pass_data']['res4']['footer_discount'], 2); ?></b></td>
                        </tr>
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
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['totalAmount4'], 2); ?></b></td>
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
               <td style="border:solid white;font-size:12px;" width="170px"><p>..........................................................</br><center> Authorized Signature</center></p></td>
            <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">...........................................................</br><center>Received By</center></p></td>

            
       </thead></table></br>
<center><b>"This is a computer generated invoice and does not require any stamp or signature"</b></center>
<br/><br/>
<center>Cheque should be drawn in favour of "QB LANKA (PVT) LTD" & Crossed A/C Payee Only. Any disputed on the contents of the invoice should be communicated.</center>


</div>
</BODY>
    <script>
        function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
        </script>
    </html>-->
   
<!--<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE>Purchase order </TITLE>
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
    document.getElementById("link").src = "<?php?>";
          var x =window.document.getElementById("print").innerHTML;
          var body =document.body.innerHTML;
          document.body.innerHTML = x;
          window.print();
          document.body.innerHTML = body;
}

    </script>
</Head>

<BODY onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';} ?>">//
    <?php //if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';} ?>
  <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>//
<input type="button" style="  background-color: #4CAF50;; border: none;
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

    <center><img src="<?php echo base_url();?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>
         <center><h1><?php echo $header[0]->comName;?></h1></center>
             <center><p><?php echo $header[0]->address;?> Tel.<?php echo $header[0]->phone." "."Fax:".$header[0]->fax;?><br/>
                 E-mail: <?php echo $header[0]->email;?></p></center>
               
        <center><h3> PURCHASE
                 </h3></center>
        <b><hr> </hr><b>
        <p><b>====================================================================================<b></p>
       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
        
  <div class="col-md-12">
            <div class="col-md-6">
        <div style="clear:both;"></div>
               <TABLE style="border:solid white;float:left;font-size:12px "><thead>
            <tr><th style="front-size:10px">GRN No:</TH>
                  
          <td style="border:solid white;font-size:12px;width:100px"><?php echo  $_SESSION['purchase_order']['res2']['serialNo']; ?></td>
</tr>
            <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px">Date:</TH>
           <td style="border:solid white;font-size:12px;"><?php echo $_SESSION['purchase_order']['res1']['date']; ?></td></tr>
          <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px"></TH>
           <td style="border:solid white;font-size:12px;"><?php //echo ?></td></tr>
            </thead>
               </TABLE> </div>


        <div class="col-md-8">
                <TABLE style="border:solid white;float:right;font-size:12px;"><thead>
            <tr  ><th>Supplier:</TH>
                   
                <td style="border:solid white;font-size:12px;"><?php echo $_SESSION['purchase_order']['res1']['cusName'];?></br><?php $_SESSION['purchase_order']['res1']['Address'];  ?></td></tr>
            <tr >
           <th style="border:solid white;font-size:12px;">
           </th>
              <td style="border:solid white;font-size:12px;"><?php $splitStr= explode(",", $res1['Address']);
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
                            <th style="width:25%"><center>Item ID</center></th>
                            <th style="width:39"><center>Item Name</center></th>
                            <th style="width:5%"><center>Qty</center></th>
                             <th style="width:15%"><center>Unit  Price</center></th>
                            <th style="width:10%"><center>Discount</center></th>
                            <th style="width:15"><center>Net Value</center></th>
                           
                        </tr>
   
                        <?php
                        $d = sizeof($res3);
                        for ($i = 0; $i < $d; $i++) {
                                if(!empty($_SESSION['purchase_order']['res3'][$i]['0_item_code'])){
                            if($i==count($res3)){
                                $style="";
                            }else{
                                $style="border-bottom:1px solid#FFF;";
                            }
                            
                            ?>
                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                <td style="<?php echo $style;?>"     ><center><?php echo $i+1; ?></center></td>
                                <td style="align:left;<?php echo $style;?>"><?php echo $_SESSION['purchase_order']['res3'][$i]['0_item_code']; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><?php echo $_SESSION['purchase_order']['res3'][$i]['1_des'];  ?></td>
                                <td style="align:left;<?php echo $style;?>" ><center><?php echo $_SESSION['purchase_order']['res3'][$i]['2_qty']; ?></center></td>
                                    <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $_SESSION['purchase_order']['res3'][$i]['3_rate'], 2);  ?></td>
                                        <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double)  $_SESSION['purchase_order']['res3'][$i]['6_discount'], 2);  ?></td>
                                    <td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td> 
                                <td style="text-align:right;<?php echo $style;?>"><?php echo number_format((double) $_SESSION['purchase_order']['res3'][$i]['7_sub_tot'], 2);  ?> </td>
                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>
                                    </tr> <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
                        }}
                            if(count($res3)<16){
                               for($i=0;$i<(16-count($res3));$i++){?>
          <tr style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" >
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"     ><center></center></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>
                                    <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                        <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                    <td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td> 
                                <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>
                                    </tr>                        
     <?php
                               } 
                            }
                            ?>
                       
                     
   
     
                         <?php $nbt=$res4['totalAmount1']; 
                         if(!empty($nbt)){
         ?>
                  
                        <tr style="border:1px solid white;"> 
                            <td style="border: white"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                           
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                              <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>NBT AMOUNT</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['purchase_order']['res4']['totalAmount1'], 2); ?></b></td>
                        </tr>
      <?php }
      else {
          
      }
     ?>
     <?php $vat=$nbt=$res4['totalAmount3']; 
     if(!empty($vat)){
         ?>
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>VAT AMOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['purchase_order']['res4']['totalAmount3'], 2); ?></b></td>
                        </tr>
    <?php }
     ?>
        <?php // $discount=$res4['footer_discount']; 
    // if(!empty($discount)){
         ?>
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>DISCOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php //echo number_format((double)$_SESSION['pass_data']['res4']['footer_discount'], 2); ?></b></td>
                        </tr>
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
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['purchase_order']['res4']['totalAmount4'], 2); ?></b></td>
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
               <td style="border:solid white;font-size:12px;" width="170px"><p>..........................................................</br><center> Authorized Signature</center></p></td>
            <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">...........................................................</br><center>Received By</center></p></td>

            
       </thead></table></br>
<center><b>"This is a computer generated invoice and does not require any stamp or signature"</b></center>
<br/><br/>
<center>Cheque should be drawn in favour of "QB LANKA (PVT) LTD" & Crossed A/C Payee Only. Any disputed on the contents of the invoice should be communicated.</center>


</div>
</BODY>
    <script>
        function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
        </script>
    </html>-->
                                
 <!--<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE>Purchase order update print </TITLE>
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
    document.getElementById("link").src = "<?php ?>";
          var x =window.document.getElementById("print").innerHTML;
          var body =document.body.innerHTML;
          document.body.innerHTML = x;
          window.print();
          document.body.innerHTML = body;
}

    </script>
</Head>

<BODY onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';} ?>">//
    <?php //if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';} ?>
  <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>//
<input type="button" style="  background-color: #4CAF50;; border: none;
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

    <center><img src="<?php echo base_url();?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>
        <center><h1><?php echo $header[0]->comName;?></h1></center>
             <center><p><?php echo $header[0]->address;?> Tel.<?php echo $header[0]->phone." "."Fax:".$header[0]->fax;?><br/>
                 E-mail: <?php echo $header[0]->email;?></p></center>
               
        <center><h3> PURCHASE
                 </h3></center>
        <b><hr> </hr><b>
        <p><b>====================================================================================<b></p>
       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
        
  <div class="col-md-12">
            <div class="col-md-6">
        <div style="clear:both;"></div>
               <TABLE style="border:solid white;float:left;font-size:12px "><thead>
            <tr><th style="front-size:10px">GRN No:</TH>
                  
          <td style="border:solid white;font-size:12px;width:100px"><?php echo $res1['serialNo']; ?></td>
</tr>
            <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px">Date:</TH>
           <td style="border:solid white;font-size:12px;"><?php echo $res1['date'];?></td></tr>
          <tr style="border:solid white;font-size:12px;">
               <th style="front-size:10px"></TH>
           <td style="border:solid white;font-size:12px;"><?php//echo //$res1['serialno'];?></td></tr>
            </thead>
               </TABLE> </div>


        <div class="col-md-6">
                <TABLE style="border:solid white;float:right;font-size:12px;"><thead>
            <tr  ><th>Supplier:</TH>
                  
           <td style="border:solid white;font-size:12px;"><?php echo $res1['cusName']; ?></td></tr>
            <tr>
           <td style="border:solid white;font-size:12px;">
           </td>
             <td style="border:solid white;font-size:12px;"><?php $splitStr= explode(",", $res1['Address']);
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
                            <th style="width:25%"><center>Item ID</center></th>
                            <th style="width:39"><center>Item Name</center></th>
                            <th style="width:5%"><center>Qty</center></th>
                             <th style="width:15%"><center>Unit  Price</center></th>
                            <th style="width:10%"><center>Discount</center></th>
                            <th style="width:15"><center>Net Value</center></th>
                           
                        </tr>
   
                        <?php
                        $d = sizeof($res3);
                        for ($i = 0; $i < $d; $i++) {
                                if(!empty($_SESSION['Purchase_order_update']['res3'][$i]['0_item_code'])){
                            if($i==count($res3)){
                                $style="";
                            }else{
                                $style="border-bottom:1px solid#FFF;";
                            }
                            
                            ?>
                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                <td style="<?php echo $style;?>"     ><center><?php echo $i+1; ?></center></td>
                                <td style="align:left;<?php echo $style;?>"><?php echo $_SESSION['Purchase_order_update']['res3'][$i]['0_item_code']; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><?php echo $_SESSION['Purchase_order_update']['res3'][$i]['1_des'];  ?></td>
                                <td style="align:left;<?php echo $style;?>" ><center><?php echo $_SESSION['Purchase_order_update']['res3'][$i]['2_qty']; ?></center></td>
                                    <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $_SESSION['Purchase_order_update']['res3'][$i]['3_rate'], 2);  ?></td>
                                        <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double)  $_SESSION['Purchase_order_update']['res3'][$i]['6_discount'], 2);  ?></td>
                                    <td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td> 
                                <td style="text-align:right;<?php echo $style;?>"><?php echo number_format((double) $_SESSION['Purchase_order_update']['res3'][$i]['7_sub_tot'], 2);  ?> </td>
                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>
                                    </tr> <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
                        }}
                            if(count($res3)<16){
                               for($i=0;$i<(16-count($res3));$i++){?>
          <tr style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" >
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"     ><center></center></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>
                                    <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                        <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                    <td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td> 
                                <td style="text-align:right;<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>
                                    </tr>                        
     <?php
                               } 
                            }
                            ?>
                       
     
                
     
                         <?php $nbt=$res4['totalAmount1']; 
                         if(!empty($nbt)){
         ?>
                  
                        <tr style="border:1px solid white;"> 
                            <td style="border: white"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                           
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                              <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>NBT AMOUNT</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['Purchase_order_update']['res4']['totalAmount1'], 2); ?></b></td>
                        </tr>
      <?php }
      else {
          
      }
     ?>
     <?php $vat=$nbt=$res4['totalAmount3']; 
     if(!empty($vat)){
         ?>
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>VAT AMOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['Purchase_order_update']['res4']['totalAmount3'], 2); ?></b></td>
                        </tr>
    <?php }
     ?>
        <?php // $discount=$res4['footer_discount']; 
    // if(!empty($discount)){
         ?>
       <tr style="border:1px solid white;"> 
                            <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                        
                            <td style="border: none"><?php //$res2[$i]['date_txt'];   ?> </td>
                             <td style="border: none"><?php //$res2[$i]['number_txt'];   ?></td>
                                 <td style="border: none;text-align:left;font-size:10px;border-left:1px solid black;border-bottom:1px solid black"><b><i>DISCOUNT</i></b><?php; //$res2[$i]['number_txt'];   ?></td>
                            <td style="border: none;border-bottom:1px solid black"><?php //$res2[$i]['date_txt'];   ?> </td>
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php //echo number_format((double)$_SESSION['pass_data']['res4']['footer_discount'], 2); ?></b></td>
                        </tr>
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
                            
                          
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$_SESSION['Purchase_order_update']['res4']['totalAmount4'], 2); ?></b></td>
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
               <td style="border:solid white;font-size:12px;" width="170px"><p>..........................................................</br><center> Authorized Signature</center></p></td>
            <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">...........................................................</br><center>Received By</center></p></td>

            
       </thead></table></br>
<center><b>"This is a computer generated invoice and does not require any stamp or signature"</b></center>
<br/><br/>
<center>Cheque should be drawn in favour of "QB LANKA (PVT) LTD" & Crossed A/C Payee Only. Any disputed on the contents of the invoice should be communicated.</center>


</div>
</BODY>
    <script>
        function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
        </script>
    </html>-->
                                
 <html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE>Purchase Requisition </TITLE>  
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
    document.getElementById("link").src = "<?php ?>";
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
<input type="button" style="  background-color: #4CAF50;; border: none;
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
      
                <div id ="table" style="width:100%">
                    <div class="tdd">
                        <table style="border:solid white;font-size:12px;width:100%;float:left">
                          
                                  <td style="border:1px solid white; width:36%"> 
                                      
                                      <!--<img src="<?php echo base_url('assets/img/Asriel_Logo.jpg'); ?>" style="width:100px; height:auto">-->
                                  </td> 
                             <td style="border:1px solid white;width:3%;height:20px;">  </td>
                                  
                                  <td style="border:1px solid white;text-align:right; width:55%"> <h1>Purchase Requisition </h1> </td> 
                    <!--        <td style="border:1px solid white;width:200px"><br/><p style="line-height: 1.45;font-size: 12px">
                            <b>Sales Order No </b>:<?php echo $res1['serialNo']; ?></br>
                                    <b> Date</b> :<?php echo $res1['date']; ?> </br>
                                    <b> Time</b>:<?php //echo $header[0]->phone." "."Fax:".$header[0]->fax; ?></br>
                           <b>Vehicle No </b>:<?php // echo $res2['other1']; /
//                           /echo $header[0]->email; ?></br>
                           <b>Location</b> :<?php echo $res4['footer_cmb']; //echo $header[0]->email; ?></br>
                           <b> Invoice No</b> :<?php //echo $header[0]->email; ?></br>
                         <b>Outlet </b>:<?php echo $res4['class']; //echo $header[0]->email; ?></br> 
                         <b> Sales Manager</b>: <?php $res2['buyer']; //echo $header[0]->email; ?></br>
                           </p>
                       </td>-->
                            
  <table classborder="0" style="border:none;font-size:12px;width:35%;float:right">

      <tr style="border:none;font-size:12px;height:5px"><td style="border:none;"><?php //echo $header[0]->phone ?></td></tr>
<!--        <tr style="border:1px solid white;font-size:12px;height:5px"><td style="border:none;">Tel-<?php //echo $header[0]->phone ?></td></tr>
          <tr style="border:1px solid white;font-size:12px;height:5px"><td style="border:none;">Tel-<?php //echo $header[0]->phone ?></td></tr>
  <tr style="border:1px solid white;font-size:12px;height:5px"><td style="border:none;">Tel-<?php //echo $header[0]->phone ?></td></tr>                          <tr style="border:1px solid white;width:35%;height:5px"><td style="border:1px solid white;width:500px;height:5px"> <b></b></td><td style="border:1px solid white;width:250px;height:5px;text-align: left">:<?php //echo $res1['serialNo']; ?><?php //echo number_format((double) $res4['amount'],2); ?></td></tr>-->
                          <!--<tr style="border:1px solid white;width:35%;height:5px"><td style="border:1px solid white;width:500px;height:5px"> <b></b></td><td style="border:1px solid white;width:250px;height:5px;text-align: left">:<?php //echo $res1['serialNo']; ?><?php //echo number_format((double) $res4['amount'],2); ?></td></tr>-->
    <tr style="border:none;font-size:12px;height:5px"><td style="border:none;"><?php //echo $header[0]->phone ?></td></tr>
<tr style="border:none;font-size:12px;height:5px"><td style="border:none;"><?php //echo $header[0]->phone ?></td></tr>
<tr style="border:none;font-size:12px;height:5px"><td style="border:none;"><?php //echo $header[0]->phone ?></td></tr>
<tr style="border:none;font-size:12px;height:5px"><td style="border:none;"><?php //echo $header[0]->phone ?></td></tr>
    <!--   
                                     <tr style="border:1px solid white;font-size:12px;height:5px"><td style="border:none;"><?php //echo $header[0]->phone ?></td></tr>
<!--              <tr style="border:1px solid white;width:35%;height: 2vh;"><td style="border-bottom:1px solid black;border-left:1px solid white;border-right:1px solid white;width:250px;height:5px;padding:1px; margin:0px;height: 0vh;"><b></b></td><td style="border-bottom:1px solid black;border-left:1px solid white;border-right:1px solid white;width:520px;text-align: left;padding:1px; margin:0px;"><?php //echo" " . $res4['class']; //echo $header[0]->email; ?></td></tr>
                           <!--<tr style="border:1px solid white;width:35%;height: 2vh;"><td style="width:250px;padding:0px; margin:1px;height:5px;height: 1vh;"><b>MRN</b></td><td style="border:1px solid black;width:480px;text-align: left; margin:0px;font-size:12px"><?php //echo date('H:i:s'); ?></td></tr>-->
                                                    <tr style="border:none;width:35%;height: 2vh;"><th style="border:none;width:600px;height:5px;text-align:left">P.R.No</th><td style="height: 1vh;width:480px;height:5px;text-align:left;border:none"> <?php echo ":"." ".$res2['serialNo']; ?></td></tr>
                             <tr style="border:none;width:35%;height: 2vh;"><th style="border:none;width:600px;height:5px;text-align:left"> Date</th><td style="height: 1vh;width:480px;height:5px;text-align:left;border:none"> <?php echo ":"." ".$res1['date']; ?></td></tr>
                        


<!-- <tr style="border:none;width:35%;height: 2vh;">
     <th style="border:none;width:600px;height:5px;text-align:left">Delivery Date</th>
     <td style="height: 1vh;width:480px;height:5px;text-align:left;border:none"> <?php echo ":"." ".$res2['expectdate']; ?></td>
 </tr>-->


<!--<tr style="border:1px solid white;width:35%;height: 4vh;"><td style="border:1px solid white;border-bottom:1px solid black;width:180px;height:5px;padding:1px; margin:0px;height: 0vh;"><b> </b></td><td style="border:1px solid white;width:520px;text-align: left;padding:1px; margin:0px;"><?php //echo " " . $res2['buyer']; //echo $header[0]->email; ?></td></tr>-->
<!--                         <tr style="border:1px solid white;border-top:1px solid black;width:20%;height: 2vh;">  <td style="width:250px;height:5px;padding:1px; margin:0px;border-top:1px solid black;height: 1vh;"><b></b></td><th style="border:1px solid white;width:480px;text-align: left;margin:0px;font-size:12px"><?php //echo$res2['expectdate'];//echo " " . $res4['footer_cmb']; //echo $header[0]->email; ?></th></tr>
                          <tr style="border:1px solid white;border-bottom:1px solid black;width:20%;height: 2vh;">  <td style="width:250px;height:5px;padding:1px;height: 1vh; margin:0px;border-bottom:1px solid black"><b></b></td><th style="border:1px solid white;width:480px;text-align: left;margin:0px;font-size:12px"><?php //echo$res2['expectdate'];//echo " " . $res4['footer_cmb']; //echo $header[0]->email; ?></th></tr>
                                            <tr style="border:1px solid white;width:35%;height: 2vh;"><td style="border:1px solid white;width:250px;height:5px;padding:1px; margin:0px;height: 0vh;"><b></b></td><td style="border:1px solid white;width:520px;text-align: left;padding:1px; margin:0px;"><?php //echo" " . $res4['class']; //echo $header[0]->email; ?></td></tr>-->

 <!--<tr style="border:1px solid white;width:35%;height:5px"><td style="border:1px solid black;width:150px;height:5px;padding:1px; margin:0px;"><b> Sales Mgr</b></td><td style="border:1px solid black;width:480px;text-align: left;padding:1px; margin:0px;">:<?php //echo " " . $res2['buyer'];//echo number_format((double)0, 2);  ?></td></tr>-->
                  
  
  </table> 
                                 
                     
                           
<!--                       <table style="width: 35%; clear: both; position: absolute; top: 300px; right: 570px;">   
                               <tr style="border:1px solid white;font-size:12px;height:3px"><td style="border:none;"></td><td style="border:1px solid white;width:180%;border-right: 1px solid black;color:white;">------------------</td><td style="text-hide:white;width:20%;border-left:1px solid black;color:white;">------------------</td><th style="border:1px solid white;font-size:12px">Organic</th></tr>
                    <tr style="height:3px"><td style="border:1px solid white;font-size:12px;height:5px"></td><td style="border:1px solid white; width:120%;border-right: 1px solid black;color:white;">------------------</td><td style="font-color:white;width:100%;border-left:1px solid black;color:white;">-----------------</td><th style="border:1px solid white;font-size:12px">conventional</th></tr></tr>
                    

<tr  style="border:1px solid white;height:3px "><td style="border:1px solid white;font-size:12px;height:5px"></b></td></tr>
</table>
                      </table> -->
                  
                    </br><br>

                <table>     <tr style="border:1px solid white;height:10px;width:600px">
                        <td style="border:1px solid white;font-size:12px;vertical-align:top left">   <p>   <h2><?php echo $header[0]->comName ?></h2></p> <?php  $address= $header[0]->address;
                       $addressl = explode(",",$address );

                            foreach ($addressl as $str) {                                    print_r( $str);
                                    echo '<br>';
                                    } ?>Tel-<?php echo $header[0]->phone ?></br><u><?php echo $header[0]->email ?></u></br>VAT No : <?php echo $header[0]->vatNo ?>
                                    
                                        
                                    </p>             
                
<!--                   <tr  style="border:1px solid white;height:3px "><td style="border:1px solid white;font-size:12px;height:5px"><b><?php //echo $header[0]->vatNo ?></b></td></tr>
                   <tr style="border:1px solid white;height:3px "><td style="border:1px solid white;font-size:12px;height:5px"><b>Contact:<?php //echo $header[0]->vatNo ?></b></td></tr>-->

                   </table>
<!--                            <table style="float:right">
                                <tr><td></td><th style="border:1px solid black;font-size:12px">Organic</th></tr>
                                <tr><td></td><th style="border:1px solid black;font-size:12px">conventional</th></tr>
                            </table>  -->
                     
             
         
               
<?php// } ?> 

            <!--       <table style="border:solid white;font-size:12px;width:20%;float:right" >
                       
                   
                   </table>
                   <table style="border:solid white;font-size:12px;width:5%"><td></td></table>
                   <table style="border:solid white;font-size:12px;width:40%"><td></td></table>-->
            </div>   
        </div>




<!--<p><b>====================================================================================<b></p>-->
        <!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
        -->

            </br>       

        <div style="clear:both;"></div>



 
<div>
<table style="border:none;width:35%;float:left;font-size:12px;">
 
      
  
    <tr style="height:auto;border:none">  <th style=" height: 2vh;border:none;vertical-align: top;">To:</th>
        <td style=" vertical-align: top;border:none " ><p style="line-height: 1.4">
                <?php echo $res1['cusName'].'</br>'?><?php $splitStr= explode(",", $res1['Address']);
                                foreach ($splitStr as $str) {
                                    print_r( $str);
                                    echo '<br>';
                                } ?>
                
                
                
            <!-- <?php echo $res1['cusName'].'</br>'; $address= $res1['address'];
                       $addressl = explode(",",$address );

                                foreach ($addressl as $str) {
                                    print_r( $str);
                                    echo '<br>';
                                    }?> -->
            </p></td></tr>
		<tr style="height:20px;border:none"> <th style=" height: 2vh;border:none;vertical-align: top;">VAT NO:</th>
        
		
		
		<td style=" vertical-align: top;border:none " ><p style="line-height: 1.4"><?php echo $cusVat[0]->fild1; ?></p></td>
		
		</tr>							
</table>

<table style="width:35%;float:right;font-size:12px;border:none">
   
       
   
    <tr style="height:80px;border:none">
        <th  style=" vertical-align: top;height: 2vh;border:none">Ship To :</th>
         <td  style=" vertical-align: top;height: 2vh;border:none"><?php echo $res2['del_destination']; ?></td>

        <td style=" vertical-align: top;border:none " ><p style="line-height: 1.4"><?php $address= $res2['deliverDestination'];
                       $addressl = explode(",",$address );

                                foreach ($addressl as $str) {
                                    //print_r( $str);
                                   // echo '<br>';
                                    } ?></p></td></tr>
   
</table>
</div>
    </br>
                             
        <div class="para">
            <p></br></p></br>

        </div>

 <table style="width:100%;font-size:12px;">
                        <tr > <th style="width:20%"><center>Item</center></th>
                            <th style="width:40%"><center>DESCRIPTION</center></th>
                            <th style="width:20%"><center>QTY</center></th>
                            <th style="width:20%"><center>UNIT PRICE</center></th>
                            <th style="width:20%"><center>TOTAL</center></th>
<!--                             <th style="width:15%"><center>Unit  Price</center></th>
                            <th style="width:10%"><center>Discount</center></th>
                            <th style="width:15"><center>Net Value</center></th>-->
                           
                        </tr>
   
                        <?php
                        $d = sizeof($res3);
                        for ($i = 0; $i < $d; $i++) {
                                if(!empty($res3[$i]['0_item_code'])){
                            if($i==count($res3)){
                                $style="";
                            }else{
                                $style="border-bottom:1px solid#FFF;";
                            }
                            
                            ?>
                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                <td style="text-align:center;<?php echo $style;?>"     ><?php echo $res3[$i]['0_item_code']; ?></td>
                                <td style="align:left;<?php echo $style;?>"><?php echo $res3[$i]['1_des']; ?></td>
                                <td style="text-align:center;<?php echo $style;?>"     ><?php echo $res3[$i]['2_qty']; ?></td>
                                <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format($res3[$i]['3_rate'],2); ?></td>
                                <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format($res3[$i]['4_amount'],2); ?></td>
                                    <!--<td style="text-align:right;<?php //echo $style;?>" ><?php// echo number_format((double) $_SESSION['Purchase_order_update']['res3'][$i]['3_rate'], 2);  ?></td>-->
                                        <!--<td style="text-align:right;<?php// echo $style;?>" ><?php //echo number_format((double)  $_SESSION['Purchase_order_update']['res3'][$i]['6_discount'], 2);  ?></td>-->
                                    <!--<td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td>--> 
                                <!--<td style="text-align:right;<?php// echo $style;?>"><?php //echo number_format((double) $_SESSION['Purchase_order_update']['res3'][$i]['7_sub_tot'], 2);  ?> </td>-->
<!--                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>-->
                                    </tr> <?php
//                             echo ($tbl_amount[$i]->amount_txt;//['amount_txt']);
                                //$raw = explode('.', $tbl_amount[$i]['amount_txt']);
                        }}
                            if(count($res3)<16){
                               for($i=0;$i<(16-count($res3));$i++){?>
          <tr style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" >
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"     ><center></center></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"     ><center></center></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                <td style="<?php if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                <!--<td style="<?php // if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>-->
                                    <!--<td style="text-align:right;<?php // if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                                        <!--<td style="text-align:right;<?php // if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                                    <!--<td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td>--> 
                                <!--<td style="text-align:right;<?php // if($i!=(15-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>-->
<!--                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                                <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                                   <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>-->
                                    </tr>                        
     <?php
                               } 
                            }
                            ?>
     
          <td id="" style="border:1px solid white;font-size:10px; text-align: left;"  colspan="3" rowspan="5">
                          <b>Note</b></br>1.Please send two copies of your invoice.
                </br>2.Enter this order in accordance with the prices,and specifications listed </br>above.</br>
                3.Please notify us immediately if you are unable to ship as specified.
                
                        </td>
                        <td id="" style="font-size:10px; text-align: right;border-right: 1px solid black;border-bottom:1px solid white"><b><i><?php if(($res4['totalAmount'])==($res4['totalAmount4'])){?>TOTAL<?php }else{ ?> SUB TOTAL <?php }?></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                       <td style="text-align:right;border-left: 1px solid black;"><b><?php echo number_format((double)$res4['amount'], 2); ?></b></td>
                        </tr>
                            
                          
  
   
     
                         <?php $discount=$res4['discount']; 
                         if(!empty($discount)){
                             ?>
                       <!--<td id="noborder" style="font-size:10px; text-align: left;" colspan="2"></td>-->
                       <td id="noborder" style="border:none;font-size:10px; text-align: right;border-right: 1px solid black;border-bottom:1px solid white" ><b><i>DISCOUNT</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['discount'], 2); ?></b></td>
                        </tr>
                            
                          
                              <?php }
                              else {

                              }
                              
                              
                             ?>
                          <?php $nbt=$res4['totalAmount1']; 
                         if(!empty($nbt)){
                             ?>
                       <!--<td id="noborder" style="font-size:10px; text-align: left;" colspan="2"></td>-->
                       <td id="noborder" style="border:none;font-size:10px; text-align: right;border-right: 1px solid black;border-bottom:1px solid white" ><b><i>NBT (<?php echo $res4['cmb2']; ?>%)</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['totalAmount1'], 2); ?></b></td>
                        </tr>
                            
                          
                              <?php }
                              else {

                              }
                              
                              
                             ?>
                        
                             <?php $vat=$res4['totalAmount3']; 
                             if(!empty($vat)){
                                 ?>
                       <!--<td id="noborder" style="font-size:10px; text-align: left;" colspan="2"></td>-->
                       <td id="noborder" style="border:none;font-size:10px; text-align: right;border-right: 1px solid black;border-bottom:1px solid white" ><b><i>VAT (<?php echo $res4['cmb1']; ?>%)</i></b></td>
                       <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['totalAmount3'], 2); ?></b></td>
                        </tr>
                            

                                <?php }
                                 ?>


     
                                    <?php if ($res4['totalAmount'] != $res4['totalAmount4']) { ?>
 
                          <!--<td id="noborder" style="font-size:10px; text-align: left;" colspan="2"></td>-->           
                        <td id="noborder" style="font-size:10px;border:none; text-align: right;border-right: 1px solid black;border-bottom:1px solid white" ><b><i>TOTAL</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                        <td style="text-align:right;border:1px solid black"><b><?php echo number_format((double)$res4['totalAmount4'], 2); ?></b></td>
                        </tr>
                                    <?php }
                                 else{
                                 }
                                ?>
                        <tr style="height: 100px;border:1px solid white;">
                            <td id="" style="border:1px solid white;" colspan="5" >
                            </td>
                        </tr>
                       

              </table>
    

		



  <br/>




<div style="clear:both;"></div>
 <div class="col-lg-12">

    </div>
        <br/>
   <table class="fixed" id="itemlist"   style="align:right"><thead>
           <tr >    <td style="border:solid white;font-size:12px;" width="140px"><p>...........................................</br><center>Prepared By</center></td>
                           <td style="border:solid white;" width="60px"><p style="font-color:white"></td>
          <td style="border:solid white;font-size:12px;" width="140px"></td>
               <td style="border:solid white;" width="50px"><p style="font-color:white"></td>
               <td style="border:solid white;font-size:12px;" width="170px"><p>..........................................................</br><center> Checked By</center></p></td>
            <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">...........................................................</br><center>Authorized By</center></p></td>

            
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
    </html>                                                                                              
                                