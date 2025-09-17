<?php
//kasun lalendra 
//2017-09-03
?>
<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE> Payment Receipt </TITLE>
    <STYLE>
        BODY{
            FONT-FAMILY:cambria ;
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
}

    </script>
</Head>

<!--<BODY //onload="<?php //if($this->input->get("print")!=""){echo 'printIt();';} ?>">-->
    <?php // if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';} ?>
<!-- <button class="button" id="print" value="Print" onClick="printdoc()">Print This Report</button>-->
<input type="submit" style="  background-color: #4CAF50;; border: none;
    color:white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;"  value="Print" onClick="printdoc()">
        <div id="print" style= "width:1000px;  height:1500px">
    <div id="content" class="content" style="max-width:595px;margin:auto;width:100%;">
        
         <iframe id="link" name="link" style="display:none;"></iframe>
         <?php
//         if(!isset($get_invoice1_header[0])){
//             
//             echo '<h3>This report not available please try again</h3>';
//             die();
//         }
         ?>
         
<!--    <center><img src="<?php echo base_url();?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>-->

        <div class="col-sm-12" style="width:100%;display:flex;">
            <div class="col-sm-3 pull-left" style="width:25%;float:left;">
                <img src="<?php echo base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ? $this->companyInfo['logo']: 'mislogo.jpg')); ?>"  class="img-circle" alt="User Image" style="width: 80px;"/>
            </div>
            <div class="col-sm-9" style="width:75%;">
                <center><h3 style="font-weight: bold;"><?php echo $header[0]->comName;?></h3></center>
                <center><p style="margin: 0px;"><?php echo $header[0]->address;?> Tel.<?php echo $header[0]->phone." "."Fax:".$header[0]->fax;?><br/>
                 E-mail: <?php echo $header[0]->email;?></p></center>   
                <center><h4 style=""> PAYMENT RECEIPT
                </h4></center>
                <!--        <p><b>================================================================================<b></p>-->
            
            <!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
            -->
            </div>
        </div>

        <b><hr> </hr><b>

        <?php // print_r($_SESSION['cus_pay_update']['save1']);?>
        <div style="clear:both;"></div>
               <TABLE style="border:solid white;float:left;text-align:left ">
                   <tr><th style="border:solid white;font-size:12px;align:left;margin-left:0px"><p style="text-align:left">Receipt Number :<?php echo $jour1[0]->serialNo;?> <br>From : <?php echo $jour1[0]->cusname;?></p></th>
               
                
           <td style="border:solid white;font-size:12px;"><?php //echo $save1['up_id'];  ?></td></tr>
<!--            <tr style="border:solid white;font-size:12px;">
                <th><b>Date:</b></th>
           <td style="border:solid white;font-size:12px;"><?php //echo $get_invoice1_header[0]->date; ?></td></tr>-->

            
        </TABLE>
<!--        <TABLE style="border:1px solid;width:60%;float:left;"><thead>
            <tr ><th style="font-weight:bold;border-bottom:1px solid;text-align:left;">Customer Name & Address</TH></tr>
            
            </thead>
            <TBODY style="height:120px;font-size:12px;">
                <tr>
                <td style="border-bottom:1px solid white;">
                   <?php// echo "".$get_invoice1_header[0]->cusName; ?>
                    <?php echo "<br/>"; ?>
                
                   <?php //echo "".$get_invoice1_header[0]->Address; ?>      
                </td>
                </tr>
                
                <tr>
                <td style="border-bottom:1px solid white;">
                   
                </td>
                </tr>
                 <tr>
                <td style="border-bottom:1px solid white;">
                   
                </td>
                </tr>
                 <tr>
                <td style="border-bottom:1px solid white;">
                   
                </td>
                </tr>
                  <tr>
                <td>
                 
                </td>
                </tr>
            </TBODY>
            
        </TABLE>-->
<!--                --><?php //print_r($save1);?>
        
        
                <TABLE style="border:solid white;float:right "><thead>
         <tr style="border:solid white;font-size:12px;">
                <th><b>Date:</b></th>
           <td style="border:solid white;font-size:12px;"><?php echo  $jour1[0]->date; ?></td></tr>
           <td style="border:solid white;font-size:12px;">
           </td>
<!--            <td style="border:solid white;font-size:12px;"><?php //echo "ugudfg"//$get_invoice1_header[0]->Address; ?></td></tr>-->

            </thead>
                </TABLE></br>
        <br></br>
        <p style="font-size:12px">Received with thanks sum of
 
     
         <?php echo strtoupper($number); ?>
             
           <?php echo"rupees from";?>
            
             <?php  $cname= $jour1[0]->cusname; echo strtoupper($cname)?> </p>
        <!--<p>Received with thanks sum of-->
            
        <table style="font-size: 12px;width: 100%;">
            <thead><tr>
                <th>Che. No</th>
                <th>Account</th>
                <th>Amount</th>
                </tr></thead>
            <tbody>
                <tr style="height: 75px">
                    <td style="vertical-align: top"><?php echo $jour1[0]->cardno;?></td>
                <td style="vertical-align: top"><?php echo$jour1[0]->depositto;?></td>
                <td style="text-align: right;vertical-align: top"><?php echo number_format($jour1[0]->amount, 2, '.', ' ');?></td>
            </tr>
                <tr>
                    <td colspan="2">Total</td>
                    <td style="text-align: right"><u><?php echo number_format($jour1[0]->amount, 2, '.', ' ');?></u></td>
                </tr>
            </tbody>
        </table>
           
                 <!--
                 <b>Advance</b><?php echo"   0.00" //$get_invoice1_header[0]->date;?>
                 <?php echo "Amount"; ?>
                <?php echo number_format($jour1[0]->amount, 2, '.', ' ');?>
                   <?php if(($jour1[0]->pmtmethod)=="Credit_card"){
                       echo "Credit Card"." ";
                   }
                       else {
                           echo $jour1[0]->pmtmethod." "; 
                       }
                       
                       ?>
                 -->
         
             
<div style="clear:both;"></div>



   
<!--<div style="float:left;width:60%"><br/>
<b>Remarks</b>
        <TABLE style="border:1px solid;width:72%;margin-top:20px;"><thead>
         
            <TBODY style="height:110px;font-size:12px;">
                <tr>
                <td>
                   <?php// echo $get_invoice1_header[0]->memo; ?>
                </td>
                </tr>
                
                
            </TBODY>
            
        </TABLE>
</div>-->
<!-- <table  id="itemlist"   style="align:right"><thead>
<td style="border:1px solid black;width:160px;text-align:right"><?php echo "Rs.".number_format($jour1[0]->amount, 2, '.', ' '); ?></td>
     </thead>
 </table>-->

<div style="clear:both;"></div><br/><br/>
<!-- <div class="col-lg-12">
        <TABLE style="border:solid white;float:right "><tr><p>..................</br>Salesman  ..................</br>Salesman</p>  </tr></table>
    </div>-->

   <table class="fixed" id="itemlist"   style="align:right"><thead>
           <tr >
               <td style="border:solid white;font-size:12px;" width="140px"><p><?php echo "O/P".""; ?><?php echo  $_SESSION['session_user_data']['userName'];?></td>
                 <td style="border:solid white;" width="20px"><p style="font-color:white"></td>
               <td style="border:solid white;font-size:12px;" width="160px"><p>......................................</br>Signature of Cashier</p></td>
               <td style="border:solid white;" width="20px"><p style="font-color:white"></td>
            <td style="border:solid white;font-size:12px;" width="160px"><p>.....................................</br>Signature of Manager</p></td>
            <td style="border:solid white;font-size:12px; align:right" width="20px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="160px"><p style="align:right"><span style="float:right;font-weight:normal;font-size:12px;">......................................<span></br><span style="float:center;font-weight:normal;font-size:12px;">Signature of Customer<span></p></td>
<!--               <tr >
            <td style="border:solid white;font-size:12px;"><p>..................</br>Salesman</p></td>
            <th style="font-weight:bold;text-align:center;width:6%;text-align:center;">Item Name</TH>
            <th style="font-weight:bold;text-align:center;width:15%;text-align:center;">Qty</TH>
            <th style="font-weight:bold;text-align:center;width:20%;text-align:center;">Unit Price</TH>
             <th style="font-weight:bold;text-align:center;width:6%;text-align:center;">Discount</TH>
            <th style="font-weight:bold;text-align:center;width:15%;text-align:center;">Net Value</TH>
          
           </tr>-->
            
       </thead></table></br>
<!--               <tr >-->
<!--            <td style="border:solid white;font-size:12px;"><p>..................</br>Salesman</p></td>-->
<!--            <th style="font-weight:bold;text-align:center;width:6%;text-align:center;">Item Name</TH>
            <th style="font-weight:bold;text-align:center;width:15%;text-align:center;">Qty</TH>
            <th style="font-weight:bold;text-align:center;width:20%;text-align:center;">Unit Price</TH>
             <th style="font-weight:bold;text-align:center;width:6%;text-align:center;">Discount</TH>
            <th style="font-weight:bold;text-align:center;width:15%;text-align:center;">Net Value</TH>-->
          
<!--           </tr>-->
            
<!--<center><b>"This is a computer generated invoice and does not require any stamp or signature"</b></center>
<br/><br/>
<center>Cheque should be drawn in favour of "QB LANKA (PVT) LTD" & Crossed A/C Payee Only. Any disputed on the contents of the invoice should be communicated.</center>-->

<br/>
<!--<div style="float:right;font-size:10px;"><b>Page <?php //echo $pagenum; ?></b></div>
    </div>-->
</div>
</BODY>
    <script>
        function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
        </script>
    </html>
