<?php
$fileName = "AR_Aging_summary_".date("Y_m_d_h_i_s");
header("Content-Type: application/octet-stream");
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=".$fileName.".xls");
?>
<?php echo "Name\t";?>
<?php echo "Current\t";?>
<?php echo "1 - 30\t";?>
<?php echo "31 - 60\t";?>
<?php echo "61 - 90\t";?>
<?php echo ">90 \t";?>
<?php echo "Total\t";?>
<?php echo "\n";?>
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

foreach($table_data as $row){
if($row->debit!=0){
$base_amount    =   $row->debit ;
}else{
$base_amount    =   $row->credit* -1;
}
if($base_amount<>0){
$all_total+=$base_amount;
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
if($aging<1){
$data_1[$row->cusName]['cusName']=$row->cusName;
if(!isset($data_1[$row->cusName]['o_1'])){
$data_1[$row->cusName]['o_1']=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}else{
$data_1[$row->cusName]['o_1']+=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}
}else if($aging<31){
$data_1[$row->cusName]['cusName']=$row->cusName;
if(!isset($data_1[$row->cusName]['o_2'])){
$data_1[$row->cusName]['o_2']=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}else{
$data_1[$row->cusName]['o_2']+=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}
}else if($aging<61){
$data_1[$row->cusName]['cusName']=$row->cusName;
if(!isset($data_1[$row->cusName]['o_3'])){
$data_1[$row->cusName]['o_3']=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}else{
$data_1[$row->cusName]['o_3']+=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}
}else if($aging<91){
$data_1[$row->cusName]['cusName']=$row->cusName;
if(!isset($data_1[$row->cusName]['o_4'])){
$data_1[$row->cusName]['o_4']=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}else{
$data_1[$row->cusName]['o_4']+=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}
}else{
$data_1[$row->cusName]['cusName']=$row->cusName;
if(!isset($data_1[$row->cusName]['o_5'])){
$data_1[$row->cusName]['o_5']=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}else{
$data_1[$row->cusName]['o_5']+=$base_amount;
$data_1[$row->cusName]['o_7']+=$base_amount;
}
}
}
}
$v=0;
$prev   =   "";
$prev   =   "";
?>
<?php
foreach($data_1 as $row){?>
<?php echo $row['cusName']."\t";?>
<?php echo number_format($row['o_1'],2)."\t";?>
<?php echo number_format($row['o_2'],2)."\t";?>
<?php echo number_format($row['o_3'],2)."\t";?>
<?php echo number_format($row['o_4'],2)."\t";?>
<?php echo number_format($row['o_5'],2)."\t";?>
<?php echo number_format($row['o_7'],2)."\t\n";?>
<?php
}
?>
<?php echo "\t";?>
<?php echo "Final Total\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo number_format($all_total,2)."\t\n";?>