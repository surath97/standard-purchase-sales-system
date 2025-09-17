<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>

  <TITLE>SVAT invoice </TITLE>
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
<?php  $username = $_SESSION['session_user_data']['userName'];//if($this->input->get("print")==""){echo '*Once clicked print this Report choose A4 size from printer paper size <b>From Properties >> Advance >> Paper Size</b>  <br/><a  href="'.current_url().'?print=yes"><button class="button">Print This Report</button></a>';} ?>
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
    <!--<h3><u>Supplier's Details</u></h3>-->
    <table style="float:right;border:1px solid white">
      <tr style="border:1px solid white"><td  style="border:1px solid white;font-size:13px"><b>Form:<b/><?php echo $res1['serialno']; ?></td></tr>
      </table>
      <br/><br/>
      <center><h2><?php echo $header[0]->comName;?></h2></center>
      <center><p><?php echo $header[0]->address;?>

        <!--<center><img src="<?php echo base_url();?>assets/QB Lanka Logo.png" style="max-width:100%; "/></center>-->
        <!--         <center><h1>Jayasekara Enterprises</h1></center>
        <center><p>No:26,Hakmana Road, Matara Tel.041-2222082 <br/>Fax-041-2234432</p></center>-->

        <!--        <center><h3> SUSPENDED TAX INVOICE
      </h3></center>-->
      <!--        <b><hr> </hr><b>-->
      <!--<p><b>====================================================================================<b></p>-->
      <!--       <SPAN STYLE="FLOAT:RIGHT;position:relative;top:-50px;"><b>Company Reg No -  </b></SPAN>
    -->
    <?php  //$d = sizeof($res3);
    //    echo $d;exit();?>
    <div class="col-md-12">
      <div class="col-md-6">
        <div style="clear:both;"></div>
        <TABLE style="border:solid white;float:left;font-size:12px "><thead>
          <tr><th style="font-size:12px;border:solid white;">SVAT No.</TH></tr>

            <tr><th style="font-size:12px">VAT No.</TH>
            </tr>

          </thead>
        </TABLE>
        <TABLE style="float:left;font-size:12px "><thead>
          <tr><td style="font-size:12px;width:100px;height:25px"><center><?php echo $header[0]->svatNo?></center></td></tr>

          <tr><td style="font-size:12px;width:100px;height:25px"><center><?php echo $header[0]->vatNo?></center></td>
          </tr>

        </thead></TABLE>


        <TABLE style="float:right;font-size:12px "><thead>
          <tr><td style="font-size:12px;width:100px;height:25px"><center><?php echo $res1['date']?></center></td></tr>

          <tr><td style="font-size:12px;width:100px;height:25px"><center><?php echo $header[0]->svatNo?></center></td></td>
          </tr>

        </thead>
      </TABLE>

      <TABLE style="border:solid white;float:right;font-size:12px "><thead>
        <tr><th style="font-size:12px;border:solid white;">Date of Invoice.</TH></tr>

          <tr><th style="font-size:12px">Invoice No.</TH>
          </tr>

        </thead>
      </TABLE>
      <br/></div>
    </br>                       </br>
  </br>
  <div class="tax">
  </br>
  <h2>SUSPENDED TAX INVOICE </h2>
  <p>
  </div>
  <!--           <h2><u>Supplies To</u></h2></p>-->

</div>
<br>

<TABLE style="float:left;font-size:12px "><thead>
  <tr><td style="border:1px solid white;font-size:12px;width:100px;height:30px;text-align: left">
    <?php echo" ".$supplier_data[0]->cusName?></br><br/><b></b><?php echo "  "."  ".$supplier_data[0]->address?>
  </td></tr>

</thead>
</TABLE>


<TABLE style="float:right;font-size:12px "><thead>
  <tr>
    <th style="border:1px solid white;font-size:12px;width:100px;height:30px;border-right:1px solid black">SVAT No.</th><td style="font-size:12px;width:100px;height:30px"><center><?php echo $supplier_data[0]->fild2?></center></td></tr>
    </tr>
  </thead>
</TABLE>
<br/><br/>
<!--                   <br/><br/>
<p>Name:</br>Address:</p>
-->

<div style="clear:both;"></div>
<br/>

<table style="width:100%;font-size:12px;">
  <tr > <th style="width:5%"><center></center></th>
    <th style="width:50%"><center>Item</center></th>
    <th style="width:15"><center>Unit</center></th>
    <th style="width:5%"><center>Quantity</center></th>
    <th style="width:10%"><center>Unit Price</center></th>
    <th style="width:10%"><center>Discount</center></th>
    <th style="width:15%"><center>Amount</center></th>


  </tr>

  <?php
  $d = sizeof($res3);
  //echo $d;eit();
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
        <td style="align:left;<?php echo $style;?>" ><?php echo $res3[$i]['15_unit']; ?></td>
        <td style="align:left;<?php echo $style;?>" ><center><?php echo $res3[$i]['2_qty']; ?></center></td>
        <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $res3[$i]['3_rate'], 2);  ?></td>
        <td style="text-align:right;<?php echo $style;?>" ><?php echo number_format((double) $res3[$i]['6_discount'], 2);  ?></td>
        <!--<td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td>-->
        <td style="text-align:right;<?php echo $style;?>"><?php echo number_format((double) $res3[$i]['7_sub_tot'], 2);  ?> </td>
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
                <td style="<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                  <td style="<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ><center></center></td>
                    <td style="text-align:right;<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                      <td style="text-align:right;<?php if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>
                        <!--<td style="text-align:right;<?php //if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>" ></td>-->
                        <!--<td><center><?php //echo $res2[$i]['rate_txt'];   ?> </center></td>-->
                        <!--<td style="text-align:right;<?php //if($i!=(14-count($res3))){echo 'border-bottom:1px solid#FFF;';}?>"></td>-->
                        <!--                                <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['totAmout_td'], 2); ?></td>
                        <td style="align:left" ><center><?php //echo $res2[$i]['qty_txt']; ?></center></td>
                        <td style="text-align:right"><?php //echo number_format((double) $res2[$i]['amount_txt'], 2); ?></td>-->
                      </tr>
                      <?php
                    }
                  }
                  ?>


                  <tr style="border:1px solid white;">
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:12px;border-right:1px solid white;border-left:1px solid black;border-bottom:1px solid black;border-top:1px solid black;padding-left: 120px  "><b><i>Value of the supply</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>

                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //echo $res1['txtVat'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid black;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid white;"><b><i></i></b><?php //echo $res1['txtVat'];   ?></td>
                    <td style="text-align:right;"><b><?php echo  number_format((double)$res1['totAmount'],2);  ?></b></td>
                  </tr>
                  <tr style="border:1px solid white;">
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:12px;border-right:1px solid white;border-left:1px solid black;border-bottom:1px solid black;border-top:1px solid black;padding-left: 120px "><b><i>NBT @ <?php echo $res1['nbt']?>%</i></b></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>

                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid black;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid white;"><b><i></i></b></td>
                    <td style="text-align:right;"><b><?php echo  number_format((double)$res1['txtNbt'],2);  ?></b></td>
                  </tr>
                  <tr style="border:1px solid white;">
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:12px;border-right:1px solid white;border-left:1px solid black;border-bottom:1px solid black;border-top:1px solid black;padding-left: 120px "><b><i>Suspended VAT @ <?php echo $res1['vat']?>%</i></b></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>

                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid black;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid white;"><b><i></i></b></td>
                    <td style="text-align:right;"><b><?php echo  number_format((double)$res1['txtVat'],2);  ?></b></td>
                  </tr>
                  <tr style="border:1px solid white;">
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:12px;border-right: 1px solid white; border-left:1px solid black;border-bottom:1px solid black;border-top:1px solid black;padding-left: 120px  "><b><i>Total Value of the Supply</i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>

                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid white;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid black;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="border: none;text-align:left;font-size:10px;border-right:1px solid black;border-bottom:1px solid black;border-top:1px solid black;border-left: 1px solid white;"><b><i></i></b><?php //$res2[$i]['number_txt'];   ?></td>
                    <td style="text-align:right;"><b><?php echo  number_format((double)$res1['totAmount'] + (double)$res1['txtNbt'],2);  ?></b></td>
                  </tr>





                </table>









                <div style="clear:both;"></div><br><br>
                <div class="col-lg-12">

                </div>
                <br/><br/>
                <table class="fixed" id="itemlist"   style="align:right"><thead>
                  <tr >    <td style="border:solid white;font-size:12px;" width="140px"><p><?php //echo "O/C"." "; ?><?php //echo  $_SESSION['session_user_data']['userName'];?></td>
                    <td style="border:solid white;" width="60px"><p style="font-color:white"></td>
                      <td style="border:solid white;font-size:12px;" width="140px"></td>
                      <td style="border:solid white;" width="50px"><p style="font-color:white"></td>
                        <td style="border:solid white;font-size:12px;" width="170px"><p></br><center> </center></p></td>
                        <td style="border:solid white;font-size:12px; align:right" width="50px"></td>
                        <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="170px"><p style="align:right">...........................................................</br><center>Authorized Signature</center></p></td>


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
