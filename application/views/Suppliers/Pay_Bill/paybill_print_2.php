<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<?php

//echo "<pre>";

//print_r($setoffreal);


//echo "</pre>";
//die();
?>

<head>
    
    <TITLE>Customer payment print</TITLE>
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

 <div id="print"class="content" style="max-width:800px;margin-left:50px;width:100%;margin-top:0px">   
     <iframe id="link" name="link" style="display:none;"></iframe>
   
            <div id ="table" style="width:100%">
                <div class="tdd">
                                <table style="font-size:12px;width:100%;float:left">  
                                    
                                    <tr id="noborder">
                                        <td id="noborder" style="padding-top: 0px; padding-bottom: 0px; vertical-align: bottom;" colspan="3">
                                            ..........................................................................................................................................................................................................................................................................
                                        </td>  
                                    </tr>
                                    <tr style= "padding: 0px; height: 10px;">
                                        <td  id="noborder" style="text-align:center;padding:0; font-size:13px;" colspan="3"><center><b>Remittance Statement</b></center></td>
                                    </tr>
                                    <tr id="noborder" style= "">
                                       <td id="noborder" style="padding-top: 0px; padding-bottom: 0px;vertical-align: top;" colspan="3">
                                            ..........................................................................................................................................................................................................................................................................
                                        </td> 
                                    </tr>
                                </table>
                                <br>
                                     <br>
                                     <br>
                                     <br>
                                    <table style="font-size:12px;width:100%; border:solid white;">
                                    <tr style="">
                                        <td id="noborder" style="text-align:left;vertical-align:top;font-size:13px; width: 20%;"  colspan="3">
                                            <div style="float: left;">
                                                <a>Date&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo $save1['date']; ?></a>
                                            </div> 
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder"  style="text-align:left;vertical-align:top; border-left: 1px solid black;" colspan="3">
                                            <div style="float: left;">
                                                <a>The Accountant</a><br> <br>
                                                 <!--<a><?php echo ucwords($header[0]->address);?></a>-->
                                                <a><?php $splitStr= explode(",", $save1['Address']);
                                                    foreach ($splitStr as $str) {
                                                        print_r( $str);
                                                        echo '<br>';
                                                    } ?>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;" colspan="3">
                                            <div style="float: left;">
                                                <a>Dear Sir/Madam</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;" colspan="3">
                                             <div style="float: left;">
                                                 <a>I Do here by acknowledge the following invoices have been settle by cheque.</a>
                                             </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black; width: 45%; ">
                                                <table style="width: 100%; font-size: 10px;">
                                                    <tr>
                                                        <th style="width: 23%; text-align: center;"><b>Date</b></th>
                                                        <th style="width: 23%; text-align: center;"><b>Invoice No</b></th>
                                                        <th style="width: 23%; text-align: center;"><b>Credit note No</b></th>
                                                        <th style="width: 31%; text-align: center;"><b>Value</b></th> 
                                                    </tr>
                                                    <?php
                                                        $d = sizeof($save2);
														$totalAmount	=	0;
                                                        for ($i = 0; $i < $d; $i++) {
                                                            if (!empty($save2[$i]['number_txt']) && $save2[$i]['chk_bx']=="on" && !empty($save2[$i]['due_payment']) ) {
                                                                if ($i == count($save2)) {
                                                                    //$style = "";
                                                                   $style = "border-bottom:1px solid black;";
                                                                } else {
                                                                     // $style = "border-bottom:1px solid#FFF;";
                                                                    $style = "border-bottom:1px solid black;";
                                                            }

                                                            $no = $i+1;
                                                            
                                                            $allsetoff=rtrim($save1['allsetoff'],",");
                                                            $allsetoff=explode(",",$allsetoff);
															$totalAmount+=$save2[$i]['payment'];
														
                                                                ?>
                                                           
                                                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                                                <td style="text-align: left; padding: 1px;<?php echo $style;?>"><?php echo $save2[$i]['date_txt']; ?></td>
                                                                <td style="text-align: center; padding: 1px;<?php echo $style;?>" ><?php echo $save2[$i]['number_txt']; ?></td>
                                                                <td style="text-align: left; padding:1px;<?php echo $style;?>" ><?php //echo $payId .$payType ; ?></td>
                                                                <td style="text-align:right; padding: 1px;<?php echo $style;?>" ><?php echo number_format((double) $save2[$i]['payment'], 2);  ?></td>
                                                            </tr> 
                                                    
                                                        <?php 
                                                        } }
                                                        
                                                        ?>
                                                             <tr>
                                                                <td id="setborder" style=" padding: 1px;"></td>
                                                                <td id="setborder" style="text-align: center; padding: 1px;"><?php// echo $payId ; ?></td>
                                                                <td id="setborder" style=" padding: 1px;"><?php// echo  $DATE ; ?></td>
                                                                <td style= "text-align: right; padding: 1px;"><?php // echo number_format((double) $save1['due_Amount'], 2);  ?></td>
                                                            </tr> 
                                                                <?php
                                                        $setoffFullAmount=0;
                                                            for($z=0;$z<count($allsetoff);$z++ ){
                                                                $field=explode("#%",$allsetoff[$z]);

                                                                $setAmount  =   $field[0];
                                                                $setId      =   $field[1];
                                                                $setType    =   $field[2];
                                                                $payType    =   $field[3];
                                                                $payId      =   $field[4];
                                                                
                                                        $setoffFullAmount+=$setAmount;
                                                          $numFields = $this->input->post("numFields");
                                                                
                                                          $numFields = $setoff2['numFields'];
							
                                                        for($x=0;$x<$numFields;$x++){
                                                               
                                                           if($setType==$this->input->post('setoffstatus' . $x) AND $setId==$this->input->post('setoffserial' . $x)){
															
                                                        $DATE = $this->input->post("setoffdate".$x);
                                                                         
                                              
                                                                    }
                                                                }
                                                                
                                                            ?>
														
                                                      <?php
                                                            
                                                        ?>
                                                    
                                                    
                                                    <tr>
                                                        <td id="setborder" style="text-align: left; padding: 1px;">Return<?php // echo  $DATE ; ?></td>
                                                        <td id="setborder" style=" padding: 1px; text-align: center;"><?php echo $setId ; ?></td>
                                                        <td id="setborder" style=" padding: 1px;"></td>
                                                        <td style= "text-align: right; padding: 1px;">(<?php echo number_format((double) $setAmount, 2);  ?>)</td>
                                                    <?php
                                                    
                                                    //    $due_Amount =  $save1['due_Amount'];
                                                      //  $return_Amount = $setAmount;
                                                        $return_Amount = $setoffFullAmount;
                                                          
                                                        $totalAmount = $totalAmount - $return_Amount;
//                                                         for($z=0;$z<($allsetoff);$z++ ){   
//                                                    
//                                                         }
                                                        //}}}
                                                        }
														
													
                                                        ?>
                                                    </tr> 
                                                    <tr>
                                                        <td id="setborder" style=" padding: 1px;">Total</td>
                                                        <td id="setborder" style="text-align: center; padding: 1px;"></td>
                                                        <td id="setborder" style=" padding: 1px; text-align: center;"></td>
                                                        <td style= "text-align: right; padding: 1px;"><?php echo number_format((double) $setoffFullAmount, 2);  ?></td>
                                                    </tr> 
                                                        <?php
                                                             if(count($save2)<8){
                                                               for($i=0;$i<(8-count($save2));$i++){?>
                                                                <tr style="height: 14px;<?php if($i!=(7-count($save2))){echo 'border-bottom:1px solid black; ';}?>" >
                                                                    <!--<td style="<?php if($i!=(7-count($save2))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                                                                    <td style="<?php if($i!=(7-count($save2))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                    <td style="<?php if($i!=(7-count($save2))){echo 'border-bottom:1px solid black;';}?>" ><center></center></td>
                                                                    <td style="text-align:right;<?php if($i!=(7-count($save2))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                    <td style="text-align:right;<?php if($i!=(7-count($save2))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                </tr>                       
                                                             <?php
                                                               } 
                                                            }
                                                            ?>
                                                    <tr>
                                                        <td id="noborder" style=" padding: 1px;"></td>
                                                        <td id="noborder" style="text-align: center; padding: 1px;">Total</td>
                                                        <td id="noborder" style="border-right:1px solid black; padding: 1px;"></td>
                                                        <td style="border-bottom: medium double; text-align: right; padding: 1px;"><?php echo number_format((double) $totalAmount, 2);  ?></td>
                                                    </tr>
                                                </table>
                                        </td>
                                        <td id="noborder" style="text-align:left;vertical-align:top; width: 5%;"></td>
                                        <td id="noborder" style="text-align:left;vertical-align:top; width: 50%; ">
                                                 <table style="width: 100% ;font-size: 10px;">
                                                     <tr>
                                                         <td colspan="4"><center><b>Cheque information</b></center></td>
                                                     </tr>
                                                    <tr>
                                                        <th style="width: 20%; text-align: center;"><b>Cheque No</b></th>
                                                        <th style="width: 30%; text-align: center;"><b>Value</b></th>
                                                        <th style="width: 20%; text-align: center;"><b>Due Date</b></th>
                                                        <th style="width: 30%; text-align: center;"><b>Bank</b></th>
                                                    </tr>
                                                    <?php
                                                    /*
                                                        $d = sizeof($save1);

                                                        for ($i = 0; $i < $d; $i++) {
                                                            if (!empty($save1['cardno'])) {
                                                                if ($i == count($ex)) {
                                                                    //$style = "";
                                                                    $style = "border-bottom:1px solid black;";
                                                                } else {
                                                                     // $style = "border-bottom:1px solid#FFF;";
                                                                    $style = "border-bottom:1px solid black;";
                                                            }

                                                            $no = $i+1;
                                                            
                                                     */?>
                                                            <tr style="border-bottom:white;<?php echo $style;?>" >
                                                                <td style="text-align: left;  padding: 1px;<?php echo $style;?>"><?php echo $save1['Cheque_No']; ?></td>
                                                                <td style="text-align: right; padding: 1px;<?php echo $style;?>" ><?php echo number_format((double)$totalAmount, 2); ?></td>
                                                                <td style="align:left; padding: 1px;<?php echo $style;?>" ><?php echo $save1['pddate']; ?></td>
                                                                <td style="text-align:left; padding: 1px;<?php echo $style;?>" ><?php echo $save1['Acc_Name']; ?></td>
                                                            </tr> 
                                                      <?php
                                                        /*    }
                                                        }
                                                        */
                                                           if(count($ex)<8){
                                                               for($i=0;$i<(8-count($ex));$i++){?>
                                                                <tr style="height: 14px;<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black; ';}?>" >
                                                                    <!--<td style="<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                                                                    <td style="<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                    <td style="<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                    <td style="text-align:right;<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                    <td style="text-align:right;<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                </tr>                        
                                                             <?php
                                                               } 
                                                            }
                                                            ?>
                                                    <tr>
                                                        <td id="noborder" style="border-right:1px solid black; padding: 1px;"></td>
                                                        <td style="border-bottom: medium double; text-align: right; padding: 1px;"><?php echo number_format((double)$totalAmount, 2); ?></td>
                                                        <td id="noborder" style=" padding: 1px;"></td>
                                                        <td id="noborder" style=" padding: 1px;"></td>
                                                    </tr>
                                                </table>

                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;" colspan="3">
                                             <div style="float: left;">
                                                 <a>Thank You.</a><br><br>
                                                 <a>Yours Faithfully</a><br><br><br>
                                                 <a>........................................</a><br><br>
                                                 <a>Accountant</a><br>
                                             </div>
                                        </td>
                                    </tr>
                                     <tr id="noborder" style= "">
                                       <td id="noborder" style="padding-left: 0px; padding-right: 0px;vertical-align: top; border-bottom: 1px solid black;" colspan="3">
                                            ..........................................................................................................................................................................................................................................................................
                                        </td> 
                                    </tr>
                                </table> 
                             <br>
                                <table style="font-size:12px;width:100%; border:solid white;">
                                    <tr style="">
                                        <td id="noborder" style="text-align:left;vertical-align:top;font-size:13px; border-top: 1px solid black;width: 20%;" colspan="2">
                                            <div style="float: left;">
                                                <a>Date&nbsp;&nbsp;:&nbsp;&nbsp;</a>
                                                <a>........................................</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder"  style="text-align:left;vertical-align:top; border-left: 1px solid black;"colspan="2">
                                            <div style="float: left;">
                                                <a>The Accountant</a><br>
                                                <!--<a><?php echo ucwords($header[0]->address);?></a>-->
                                                <a><?php $splitStr= explode(",", $save1['Address']);
                                                    foreach ($splitStr as $str) {
                                                        print_r( $str);
                                                        echo '<br>';
                                                    } ?>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder"  style="text-align:left;vertical-align:top; border-left: 1px solid black;"colspan="2">
                                            <div style="float: left;">
                                                 <br><a>The Accountant</a><br>
                                                <!--<a><?php echo ucwords($header[0]->address);?></a>-->
                                                <a><?php $splitStr= explode(",", $header[0]->address);
                                                    foreach ($splitStr as $str) {
                                                        print_r( $str."<br>");
                                                        
                                                    }?>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;" colspan="2" >
                                            <div style="float: left;">
                                                <a>Dear Sir</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;" colspan="2">
                                             <div style="float: left;">
                                                 <a>This is to bring to Your Kind attention that we received bellow mention cheque.</a>
                                             </div>
                                        </td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; width: 50%; ">
                                                 <table style="width: 100% ;font-size: 10px;">
                                                     <tr>
                                                         <td colspan="4"><center><b>Cheque information</b></center></td>
                                                     </tr>
                                                    <tr>
                                                        <th style="width: 20%; text-align: center;"><b>Cheque No</b></th>
                                                        <th style="width: 20%; text-align: center;"><b>Due Date</b></th>
                                                        <th style="width: 30%; text-align: center;"><b>Bank</b></th>
                                                        <th style="width: 30%; text-align: center;"><b>Value</b></th>
                                                    </tr>
                                                  <?php 
                                                  /*
                                                        $d = sizeof($ex);

                                                        for ($i = 0; $i < $d; $i++) {
                                                            if (!empty($ex[$i]['cardno'])) {
                                                                if ($i == count($ex)) {
                                                                    $style = "border-bottom:1px solid black;";
                                                                } else {
                                                                   // $style = "border-bottom:1px solid#FFF;";
                                                                    $style = "border-bottom:1px solid black;";
                                                            }

                                                            $no = $i+1;
                                                          */ 
                                                         ?>
                                                            <!--<tr style="border-bottom:white;<?php echo $style;?>" >-->
                                                     
                                                             <tr style="border-bottom:white;<?php echo $style;?>" >
                                                                <td style="text-align: left;  padding: 1px;<?php echo $style;?>"><?php echo $save1['Cheque_No']; ?></td>
                                                                <td style="text-align: right; padding: 1px;<?php echo $style;?>" ><?php echo number_format((double)$totalAmount, 2); ?></td>
                                                                <td style="align:left; padding: 1px;<?php echo $style;?>" ><?php echo $save1['pddate']; ?></td>
                                                                <td style="text-align:left; padding: 1px;<?php echo $style;?>" ><?php echo $save1['Acc_Name']; ?></td>
                                                            </tr> 
                                                      <?php
                                                       /*  }
                                                        }*/
                                                            if(count($ex)<8){
                                                               for($i=0;$i<8;$i++){?>
                                                                <tr style="height: 14px;<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black; ';}?>" >
                                                                    <!--<td style="<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                                                                    <td style="<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                    <td style="<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ><center></center></td>
                                                                    <td style="text-align:right;<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                    <td style="text-align:right;<?php if($i!=(7-count($ex))){echo 'border-bottom:1px solid black;';}?>" ></td>
                                                                </tr>                        
                                                             <?php
                                                               } 
                                                            }
                                                            ?>

                                                        <tr>
                                                            <td id="noborder" style=" padding: 1px;"></td>
                                                            <td id="noborder" style=" padding: 1px;"></td>
                                                            <td id="noborder" style="border-right:1px solid black;  padding: 1px; "></td>
                                                            <td style="border-bottom: medium double; text-align: right;  padding: 1px;"><?php echo number_format((double)$totalAmount, 2);  ?></td>
                                                        </tr>
                                                </table>
                                        </td>
                                    <td id="noborder" style="text-align:left;vertical-align:top; width: 50%; "></td>
                                    </tr>
                                    <tr style=" padding: 5px 0px 5px 10px;">
                                        <td id="noborder" style="text-align:left;vertical-align:top; border-left: 1px solid black;" colspan="2">
                                             <div style="float: left;">
                                                 <a>Thank You.</a><br><br>
                                                 <a>Yours Faithfully</a><br><br><br>
                                                 <a>........................................</a><br><br>
                                                 <a>Supplier Signature</a><br><br>
                                                 <a>(Rubber Stamp)</a>
                                             </div>
                                        </td>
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