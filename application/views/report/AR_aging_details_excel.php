<?php
$fileName = "AR_Aging_details_".date("Y_m_d_h_i_s");
header("Content-Type: application/octet-stream");
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=".$fileName.".xls");
?>
<?php echo "\t";?>
<?php echo "Type\t";?>
<?php echo "Date\t";?>
<?php echo "Number\t";?>
<?php echo "Site\t";?>
<?php echo "Class\t";?>
<?php echo "Name\t";?>
<?php echo "Terms\t";?>
<?php echo "Due Date\t";?>
<?php echo "Aging\t";?>
<?php echo "Open Balance\t\n";?>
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
if($aging<1){
$data_1[$inc_1]['type']=$row->type;
$data_1[$inc_1]['date']=$row->date;
$data_1[$inc_1]['serialNo']=$row->serialNo;
$data_1[$inc_1]['cusName']=$row->cusName;
$data_1[$inc_1]['class']=$row->class;
$data_1[$inc_1]['site']=$row->site;
$data_1[$inc_1]['aging']=$aging;
$data_1[$inc_1]['due_date']=$due_date;
$data_1[$inc_1]['terms']="";
$data_1[$inc_1]['base_amount']=$base_amount;
$inc_1++;
}else if($aging<31){
$data_2[$inc_2]['type']=$row->type;
$data_2[$inc_2]['date']=$row->date;
$data_2[$inc_2]['serialNo']=$row->serialNo;
$data_2[$inc_2]['cusName']=$row->cusName;
$data_2[$inc_2]['class']=$row->class;
$data_2[$inc_2]['site']=$row->site;
$data_2[$inc_2]['aging']=$aging;
$data_2[$inc_2]['due_date']=$due_date;
$data_2[$inc_2]['terms']="";
$data_2[$inc_2]['base_amount']=$base_amount;
$inc_2++;
}else if($aging<61){
$data_3[$inc_3]['type']=$row->type;
$data_3[$inc_3]['date']=$row->date;
$data_3[$inc_3]['serialNo']=$row->serialNo;
$data_3[$inc_3]['cusName']=$row->cusName;
$data_3[$inc_3]['class']=$row->class;
$data_3[$inc_3]['site']=$row->site;
$data_3[$inc_3]['aging']=$aging;
$data_3[$inc_3]['due_date']=$due_date;
$data_3[$inc_3]['terms']="";
$data_3[$inc_3]['base_amount']=$base_amount;
$inc_3++;
}else if($aging<91){
$data_4[$inc_4]['type']=$row->type;
$data_4[$inc_4]['date']=$row->date;
$data_4[$inc_4]['serialNo']=$row->serialNo;
$data_4[$inc_4]['cusName']=$row->cusName;
$data_4[$inc_4]['class']=$row->class;
$data_4[$inc_4]['site']=$row->site;
$data_4[$inc_4]['aging']=$aging;
$data_4[$inc_4]['due_date']=$due_date;
$data_4[$inc_4]['terms']="";
$data_4[$inc_4]['base_amount']=$base_amount;
$inc_1++;
}else{
$data_5[$inc_5]['type']=$row->type;
$data_5[$inc_5]['date']=$row->date;
$data_5[$inc_5]['serialNo']=$row->serialNo;
$data_5[$inc_5]['cusName']=$row->cusName;
$data_5[$inc_5]['class']=$row->class;
$data_5[$inc_5]['site']=$row->site;
$data_5[$inc_5]['aging']=$aging;
$data_5[$inc_5]['due_date']=$due_date;
$data_5[$inc_5]['terms']="";
$data_5[$inc_5]['base_amount']=$base_amount;
$inc_5++;
}
}
}
$v=0;
$prev   =   "";
$prev   =   "";
?>
<?php if(count($data_1)>0){?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\n";?>
<?php
$sub_total  =   0;
foreach($data_1 as $row){?>
<?php echo "\t";?>
<?php echo $row['type']."\t";?>
<?php echo $row['date']."\t";?>
<?php echo  $row['serialNo']."\t";?>
<?php echo $row['site']."\t";?>
<?php echo  $row['class']."\t";?>
<?php echo $row['cusName']."\t";?>
<?php echo $row['terms']."\t";?>
<?php echo  $row['due_date']."\t";?>
<?php echo $row['aging']."\t";?>
<?php echo number_format($row['base_amount'],2)."\t\n";?>
<?php
$sub_total+=$row['base_amount'];
}
?>
<?php echo "Total Current\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo number_format($sub_total,2)."\t\n";?>
<?php } ?>
<?php if(count($data_2)>0){?>
<?php echo "1 - 30\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t\n";?>
<?php
$sub_total  =   0;
foreach($data_2 as $row){?>
<?php echo "\t";?>
<?php echo $row['type']."\t";?>
<?php echo $row['date']."\t";?>
<?php echo $row['serialNo']."\t";?>
<?php echo $row['site']."\t";?>
<?php echo $row['class']."\t";?>
<?php echo $row['cusName']."\t";?>
<?php echo $row['terms']."\t";?>
<?php echo $row['due_date']."\t";?>
<?php echo $row['aging']."\t";?>
<?php echo number_format($row['base_amount'],2)."\t\n";?>
<?php
$sub_total+=$row['base_amount'];
}
?>
<?php echo "Total 1 - 30\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo number_format($sub_total,2)."\t\n";?>
<?php } ?>
<?php if(count($data_3)>0){?>
<?php echo "31 - 60\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t\n";?>
<?php
$sub_total  =   0;
foreach($data_3 as $row){?>
<?php echo "\t";?>
<?php echo  $row['type']."\t";?>
<?php echo  $row['date']."\t";?>
<?php echo  $row['serialNo']."\t";?>
<?php echo $row['site']."\t";?>
<?php echo  $row['class']."\t";?>
<?php echo  $row['cusName']."\t";?>
<?php echo  $row['terms']."\t";?>
<?php echo  $row['due_date']."\t";?>
<?php echo  $row['aging']."\t";?>
<?php echo number_format($row['base_amount'],2)."\t\n";?>
<?php
$sub_total+=$row['base_amount'];
}
?>
<?php echo "Total 31 - 60\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo number_format($sub_total,2)."\t\n";?>
<?php } ?>
<?php if(count($data_4)>0){?>
<?php echo "61 - 90\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t\n";?>
<?php
$sub_total  =   0;
foreach($data_3 as $row){?>
<?php echo "\t";?>
<?php echo  $row['type']."\t";?>
<?php echo  $row['date']."\t";?>
<?php echo $row['serialNo']."\t";?>
<?php echo  $row['site']."\t";?>
<?php echo  $row['class']."\t";?>
<?php echo  $row['cusName']."\t";?>
<?php echo  $row['terms']."\t";?>
<?php echo  $row['due_date']."\t";?>
<?php echo  $row['aging']."\t";?>
<?php echo number_format($row['base_amount'],2)."\t\n";?>
<?php
$sub_total+=$row['base_amount'];
}
?>
<?php echo "Total 61 - 90\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo number_format($sub_total,2)."\t\n";?>
<?php } ?>
<?php if(count($data_5)>0){?>
<?php echo "90 > \t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t\n";?>
<?php
$sub_total  =   0;
foreach($data_3 as $row){?>
<?php echo "\t";?>
<?php echo $row['type']."\t";?>
<?php echo $row['date']."\t";?>
<?php echo $row['serialNo']."\t";?>
<?php echo $row['site']."\t";?>
<?php echo $row['class']."\t";?>
<?php echo $row['cusName']."\t";?>
<?php echo $row['terms']."\t";?>
<?php echo $row['due_date']."\t";?>
<?php echo $row['aging']."\t";?>
<?php echo number_format($row['base_amount'],2)."\t\n";?>
<?php
$sub_total+=$row['base_amount'];
}
?>
<?php echo "Total 90 > \t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo number_format($sub_total,2)."\t\n";?>
<?php } ?>
<?php echo "Final Total \t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo "\t";?>
<?php echo number_format($all_total,2)."\t\n";?>