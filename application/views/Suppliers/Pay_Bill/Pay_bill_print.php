<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE>Payment Voucher </TITLE>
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


 #noborder{
                border-top:1px solid white;
                border-bottom:1px solid white;
                border-left:1px solid white; 
                border-right:1px solid white;
            }
           #setborder{
                border-top:1px solid black;
                border-bottom:1px solid black;
                border-left:1px solid black; 
                border-right:1px solid black;
                } 
    </STYLE>
<style type="text/css">
 @page {
     
    margin: 10mm 10mm 10mm 10mm;  
    height: 14.85;
    margin-bottom: 0.05cm;

   // size: A4;
  }

  @media (max-width: 6in) {
    @page {
      size: A4;
    }
  }
</style>

       <script>
            function printdoc() {

                document.getElementById("link").src = "<?php ?>";
                var x = window.document.getElementById("print").innerHTML;
                var body = document.getElementById("printThis").innerHTML;
                document.getElementById("printThis").innerHTML = x;
          window.print();
                document.getElementById("printThis").innerHTML = body;
}


    </script>
    </HEAD>
    <BODY>

<div id="printThis">

<input type="button" style="  background-color: #4CAF50;; border: none;
    color:white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;"  value="Print" onClick="printdoc()">

<!--        <div id="print" style= "width:1000px;  height:1500px;margin-left:5px">
    <div id="content" class="content" style="max-width:595px;margin:auto;width:120%;">
 
<iframe id="link" name="link" style="display:none;"></iframe>-->
 
    <!--<div id="content" class="content" style="max-width:900px;width:1000px;">-->

     
 <div id="print"class="content" style="max-width:800px;margin-left:50px;width:100%;margin-top:0px">   
   <iframe id="link" name="link" style="display:none;"></iframe>
   
            <div id ="table" style="width:100%">
                <div class="tdd">
                                <table style="font-size:12px;width:100%;float:left">
                                    <tr id="noborder">
                                        <th id="noborder"  colspan="2">
                                            <div style="vertical-align: top; text-align: right; font-size: 10px;">
                                                <a><b>Print Date & Time<b></a>
                                            </div>
                                        </th>
                                        <th id="noborder" style=" width:17%;">
                                            <div style="vertical-align: top; text-align: left; font-size: 10px;">
                                                <a><b><?php $today = date("d/m/Y - g:i:s A");
                                                         echo $today;
                                                ?><b></a>
                                            </div>
                                        </th>
                                    </tr>
                                    <tr>
<!--                                        <th style="border:1px solid white; width: 240px; vertical-align: top;">
                                            <img src="<?php echo base_url('assets/img/logo/logo.jpg'); ?>" style="width:150px; height: auto;vertical-align:top;" align="left"/> 
                                        </th>-->
                                        <td id="noborder" style="vertical-align:top;text-align: center;" colspan="3">
                                            <div>
                                                <!--<a style="font-size: 19px;"><b>F R P TECHNOLOGIES (PVT) LTD</b></a><br>-->
                                                <a style="font-size: 19px;"><b><?php echo strtoupper($header[0]->comName);?></b></a>
                                            </div>
                                            <div>
                                                <!--<a style="font-size: 19px;"><b>F R P TECHNOLOGIES (PVT) LTD</b></a><br>-->
                                                <a style="font-size: 18px;"><b> <?php echo strtoupper($head['Site']); ?> </b></a>
                                            </div>
                                            <div style="font-size: 14px; text-align: center;">
                                            <!--<a><b>134, Batagama North, Ja-Ela, Sri Lanka</b></a><br>-->
                                            <a><b><?php echo ucwords($header[0]->address);?></b></a><br>
                                            <!--<a><b>Tel:  +94 11 4833532</b></a><br>-->
                                            <a><b>Tel:&nbsp;<?php echo $header[0]->phone;?></b></a>,
                                            <!--<a><b>Fax: +94 11 4832388</b></a><br>-->
                                            <a><b>&nbsp;Fax:&nbsp; <?php echo$header[0]->fax;?></b></a>,
                                            <!--<a><b>web: www.frptechnologies.com</b></a><br>-->
                                            <a><b>&nbsp;Email:&nbsp; <?php echo$header[0]->email;?></b></a>
                                            <!--<a><b>&nbsp;web:&nbsp; <?php echo$header[0]->web;?></b></a>-->
                                            </div>
                                        </td> 
                                    </tr>
                                    <tr id="noborder">
                                        <td id="noborder" style="padding-left: 0px; padding-right: 0px; vertical-align: bottom;" colspan="3">
                                            ..........................................................................................................................................................................................................................................................................
                                        </td>  
                                    </tr>
                                    <tr style= "padding: 5px 0px 5px 10px; height: 20px;">
                                        <td  id="noborder" style="text-align:center;padding:0; font-size:16px;" colspan="3"><b>Cheque Payment Voucher </b></td>
                                    </tr>
                                    <tr id="noborder" style= "">
                                       <td id="noborder" style="padding-left: 0px; padding-right: 0px;vertical-align: top;" colspan="3">
                                            ..........................................................................................................................................................................................................................................................................
                                        </td> 
                                    </tr>
                                </table>
                                <br>
                                     <br>
                                    <table style="font-size:12px;width:100%; border:solid white;">
                                    <tr style=" c">
                                        <td id="noborder" style="text-align:left;vertical-align:top;font-size:13px; width: 20%;" >
                                            <div style="float: left;"><a><b>Amount Paid To </b></a></div>
                                            <div style="float: right;"><a><b>:</b></a></div>
                                       </td>
                                       <td id="noborder" style="text-align:left;vertical-align:top;"colspan="3"  >
                                           <a> <?php echo $allData[0]->vender; ?></a>
                                       </td>
                                        <td id="noborder" style="vertical-align:bottom;font-size:13px; border-left: 1px solid black; width: 15%;" >
                                            <div style="float: left;"><a><b>Date </b></a></div>
                                           <div style="float: right;"><a><b>:</b></a></div>
                                       </td>
                                        <td id="noborder" style="vertical-align:bottom;font-size:13px; width: 15%;" >
                                         <?php echo $allData[0]->date; ?>   
                                       </td>
                                    </tr>
                                        
                                        <?php
                                        /*
                                            $address    =   "";
                                            
                                            $nameE       =   $this->db->escape($head['payTo']);
                                            
                                            $resAddress  =   $this->db->query("SELECT address FROM vender1 WHERE cusName = $nameE")->result();
                                            
                                            if(count($resAddress)>0){
                                                $address    =   $resAddress[0]->address;
                                            }
                                            
                                             
                                            $resAddress  =   $this->db->query("SELECT address FROM customerlist1 WHERE venderName = $nameE")->result();
                                            
                                            if(count($resAddress)>0){
                                                $address    =   $resAddress[0]->address;
                                            }
                                            */
                                             ?>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder"  style="text-align:left;vertical-align:top; border-left: 1px solid black;">
                                            <div style="float: left;"><a><b>Address</b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;" colspan="3">
                                            <?php echo $address; ?>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;">
                                            <div style="float: left;"><a><b>Voucher No</b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;">
                                            <?php echo $allData[0]->id; ?>  
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;">
                                            <div style="float: left;"><a><b>Amount</b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;" colspan="3">
                                            <a>Rs: &nbsp;<?php echo number_format((double) $allData[0]->totalPayment, 2) ;  ?> </a> 
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;">
                                            <!--<a><b>Voucher No.</b></a>-->
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;">
                                            <?php //echo $head['billNo']; ?>  
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;">
                                             <div style="float: left;"><a><b>Amount In Word</b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;" colspan="5">
                                            <a><?php echo ucfirst($number)."&nbsp;Only";  ?> </a> 
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;">
                                            <div style="float: left;"><a><b>Descripction </b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;" colspan="5">
                                            <a><?php// echo ucfirst( $head['Memo']);  ?> </a> 
                                            <a> Supplier Payments.</a> 
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top;">
                                            <div style="float: left;"><a><b>Cheque Details </b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;">
                                            <div style="float: left;"><a><b>Cheque No </b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;border-left: 1px solid black;">
                                            <a><?php echo $allData[0]->Cheque_No; ?> </a>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;">
                                            <div style="float: left;"><a><b>Bank </b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder"  style="text-align:left;vertical-align:top;" colspan="2">
                                            <a><?php echo $allData[0]->bank_account; ?></a> 
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top;">
                                            <!--<a><b>Cheque Details :</b></a>-->
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top; width: 15%;">
                                            <div style="float: left;"><a><b>Due Date </b></a></div> 
                                            <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;border-left: 1px solid black;width: 23%;">
                                            <a><?php echo $allData[0]->due_date; ?> </a>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;width: 12%;">
                                            <div style="float: left;"><a><b>Branch </b></a></div>
                                             <div style="float: right;"><a><b>:</b></a></div>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top;" colspan="2">
                                             <a><?php// echo $head['Acc_Name']; ?></a> 
                                        </td>
                                    </tr>
                                     
                                </table> 
                                         
                    <!-- <table style="width:100%;font-size:12px;">
                        <tr>
                            <th style="width:10%"><center>#</center></th>
                            <th style="width:50%"><center>Description</center></th>
                            <th style="width:20%"><center>Account Name</center></th>
                            <th style="width:20%"><center>Amount Rs</center></th>
                        </tr>
                        <?php
                        $d = sizeof($ex);
                        
                        for ($i = 0; $i < $d; $i++) {
                            if (!empty($ex[$i]['Acc_Name'])) {
                                if ($i == count($ex)) {
                                    $style = "";
                                } else {
                                    $style = "border-bottom:1px solid#FFF;";
                            }
                            
                            $no = $i+1;
                            ?>
                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                <td style="text-align: center;<?php echo $style;?>"><?php echo $no; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><?php echo $ex[$i]['Memo']; ?></td>
                                <td style="align:left;<?php echo $style;?>" ><center><?php echo $ex[$i]['Acc_Name']; ?></center></td>
                                <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $ex[$i]['Amount'], 2);  ?></td>
                            </tr> <?php
                            }
                        }
                            if(count($ex)<10){
                               for($i=0;$i<(10-count($ex));$i++){?>
                                <tr style="<?php if($i!=(9-count($ex))){echo 'border-bottom:1px solid#FFF;';}?>" >
                                    <td style="<?php if($i!=(9-count($ex))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                    <td style="<?php if($i!=(9-count($exp))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>
                                    <td style="text-align:right;<?php if($i!=(9-count($ex))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                    <td style="text-align:right;<?php if($i!=(9-count($ex))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                                    <td style="text-align:right;<?php if($i!=(9-count($ex))){echo 'border-bottom:1px solid#FFF;';}?>"></td>
                                </tr>                        
     <?php
                               } 
                            }
                            ?>
                         
                       <tr>
                       </tr>
                       <tr>
                       <td style="font-size: 12px; padding: 0px 0px 0px 50px; text-align: left; border-right:  1px solid black;"></td>
                       <td  style="font-size: 12px; padding: 0px 0px 0px 50px; text-align: left; border-right:  1px solid black;"></td>
                       <td  style="font-size: 12px; padding: 0px 0px 0px 50px; text-align: left; border-right:  1px solid black;"></td>
                       <td id="setborder" style="font-size: 12px; text-align:right;border-top:  1px solid black;"><b><?php echo number_format((double)$head['Amount'], 2); ?></b></td>
                        </tr>

              </table>-->
                                     
       </br>
    <table classborder="0" style="font-size:12px;width:100%;">
         <tr id="noborder">
             <!--<td id="noborder" colspan="9" style="border-bottom: medium dotted;"></td>-->
             <td id="noborder" colspan="9" style="padding-left: 0px; padding-right: 0px;vertical-align: top;">
                ..........................................................................................................................................................................................................................................................................
            </td>
         </tr>
        <tr>
             <td id="noborder" colspan="9" style="height: 30px;"></td>
         </tr>
         <tr>
             <td id="noborder" style="width: 5%;"></td>
             <td  id="noborder" style="text-align: center; width: 10%;"><a><?php echo $_SESSION['session_user_data']['userName'];?></a></td>
             <td id="noborder" style="width:5%;"></td>
             <td id="noborder" style="width: 15%;text-align: center;"><a>.....................................................</a></td>
             <td id="noborder" style="width:5%;"></td>
             <td id="noborder" style="width: 15%;text-align: center;"><a>.....................................................</a></td>
             <td id="noborder" style="width:5%;"></td>
             <td id="noborder" style="width: 15%;text-align: center;"><a>.....................................................</a></td>
             <td id="noborder" style="width:5%;"></td>
         </tr>
         <tr>
             <td id="noborder" style=""></td>
             <td  id="noborder" style="text-align: center;padding-left: 0px; padding-right: 0px;"><b>Prepared By </b></td>
             <td id="noborder" style=""></td>
             <td id="noborder" style="text-align: center;"><b>Authorized Signature By </b></td>
             <td id="noborder" style=""></td>
             <td id="noborder" style="text-align: center;"><b>Approved By </b></td>
             <td id="noborder" style=""></td>
             <td id="noborder" style="text-align: center;"><b>Signature By</b></td>
             <td id="noborder" style=""></td>
         </tr>
        
    </table> 

</div>
</div>
</div>
</div>

</BODY>
    <script>
        function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
        </script>
    </html>