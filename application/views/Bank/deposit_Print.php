<?php
//kasun lalendra 
//2017-10-03
?>
<html xmlns="http://www.w3.org/1999/xhtml"  moznomarginboxes mozdisallowselectionprint>
<head>
    
    <TITLE> Deposit </TITLE>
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

         

           <center><h1><?php echo $header[0]->comName;?></h1></center>
             <center><p><?php echo $header[0]->address;?> Tel.<?php echo $header[0]->phone." "."Fax:".$header[0]->fax;?><br/>
                 E-mail: <?php echo $header[0]->email;?></p></center>   
        <center><h3> DEPOSIT
                            </h3></center>

        <b><hr> </hr><b>


        <div style="clear:both;"></div>
               <TABLE style="border:solid white;float:left;text-align:left ">
                   <tr><th style="border:solid white;font-size:12px;align:left;margin-left:0px"><p style="text-align:left">Receipt Number :<?php echo $save1['serialno'];?> <br>Deposit To : <?php echo $save1['depositTo'];?></p></th>
               
                
           <td style="border:solid white;font-size:12px;"><?php //echo $save1['up_id'];  ?></td></tr>

            
        </TABLE>

        
        
                <TABLE style="border:solid white;float:right "><thead>
         <tr style="border:solid white;font-size:12px;">
                <th><b>Date:</b></th>
           <td style="border:solid white;font-size:12px;"><?php echo  $save1['date']; ?></td></tr>
           <td style="border:solid white;font-size:12px;">
           </td>


            </thead>
                </TABLE></br>
        <br></br>
        <p style="font-size:12px">Deposit
 
     
         <?php echo strtoupper($number); ?>
             

            
            <?php // print_r($table);?>
            <br><br>
            
        <table style="font-size: 12px;width: 100%;">
            <thead><tr>
                    <th style="text-align: center">Account</th>
                <th style="text-align: center">From</th>
                <th style="text-align: center">Method</th>
                <th style="text-align: center">ChequeNo</th>
                <th style="text-align: center">Amout</th>
                </tr></thead>
            <tbody>
<?php foreach ($table as $value)
                {?>
                <?php if($value['account']!=""){?>
                <tr>
                    <td><?php echo $value['account'];?></td>
                    <td><?php echo $value['name'];?></td>
                    <td><?php echo $value['payMethod_se'];?></td>
                    <td><?php echo $value['checkNo_txt'];?></td>
                    <td style="text-align: right"><?php echo $value['amount'];?></td>
                </tr>
                <?php }
                
                } ?>
                <tr>
                    <td colspan="4">Total</td>
                    <td style="text-align: right"><u><?php echo $save1['deposit_total'];?></u></td>
                </tr>
            </tbody>
        </table>
           
   
         
             
<div style="clear:both;"></div>




<div style="clear:both;"></div><br/><br/>

   <table class="fixed" id="itemlist"   style="align:right"><thead>
           <tr >
               <td style="border:solid white;font-size:12px;" width="140px"><p><?php echo "O/P".""; ?><?php echo  $_SESSION['session_user_data']['userName'];?></td>
                 <td style="border:solid white;" width="20px"><p style="font-color:white"></td>
               <td style="border:solid white;font-size:12px;" width="160px"><p>......................................</br>Signature of Cashier</p></td>
               <td style="border:solid white;" width="20px"><p style="font-color:white"></td>
            <td style="border:solid white;font-size:12px;" width="160px"><p>.....................................</br>Signature of Manager</p></td>
            <td style="border:solid white;font-size:12px; align:right" width="20px"></td>
            <div style="align:right"><td style="align:right;border:solid white;font-size:12px; " width="160px"><p style="align:right"><span style="float:right;font-weight:normal;font-size:12px;">......................................<span></br><span style="float:center;font-weight:normal;font-size:12px;">Signature of Customer<span></p></td>

            
       </thead></table></br>

<br/>

</div>
</BODY>
    <script>
        function printIt(){
//            alert(document.getElementById('itemlist').offsetHeight);
            window.print();
        }
        </script>
    </html>
