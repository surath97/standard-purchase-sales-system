<?php
if($count == $i){ //If Last Row Then Show Data And Break  
    $balance = $accTypeAmnt;  // $t_data->other2;
    $balance += $debit;  // $t_data->Debit;
    $balance -= $credit; // $t_data->credit;

    $nameDebitAmount += $debit;
    $nameCreditAmount += $credit;
    ?>
    <tr>
        <td ><?php echo '&nbsp;&nbsp; &nbsp; &nbsp;Total '.$accName; ?></td>
        <td ></td>
        <td style="text-align: right" ></td>
        <td ></td>
        <!--<td ><?php // echo $t_data->accountName; ?></td>-->
        <td style="text-align: right"><?php echo number_format($nameDebitAmount,'2','.',' '); ?></td>
        <td style="text-align: right"><?php echo number_format($nameCreditAmount,'2','.',' '); ?></td>
        <td style="text-align: right"><?php // echo number_format($balance,'2','.',' '); ?></td>
    </tr>
    <?php 
    $balance = 0;
    $typeDebitAmount += $nameDebitAmount;
    $typeCreditAmount += $nameCreditAmount;

    $nameDebitAmount = $nameCreditAmount = 0;
    ?>
    <tr>
        <!--<td style="text-align: center" colspan="4"><b><?php // echo 'Total '.$accType; ?></b></td>-->
        <td style="text-align: center" ><b><?php echo 'Total '.$accType; ?></b></td>
        <td style="text-align: center" ><b></b></td>
        <td style="text-align: center" ><b></b></td>
        <td style="text-align: center" ><b></b></td>
        <td style="text-align: right"><b><?php echo number_format($typeDebitAmount,'2','.',' '); ?></b></td>
        <td style="text-align: right"><b><?php echo number_format($typeCreditAmount,'2','.',' '); ?></b></td>
        <td style="text-align: right"><b><?php echo number_format($balance,'2','.',' '); ?></b></td>
    </tr>

<!--                                            <tr>
        <td style="text-align: center" colspan="4"><b><?php echo 'Total '.$accType; ?></b></td>
        <td style="text-align: right"><b><?php echo number_format($mainDebitAmount,'2','.',' '); ?></b></td>
        <td style="text-align: right"><b><?php echo number_format($mainCreditAmount,'2','.',' '); ?></b></td>
        <td style="text-align: right"><b><?php echo number_format($balance,'2','.',' '); ?></b></td>
    </tr>-->
<?php 
    break;
}            







//                                        if( ($table_data[$i]->typ != $type) || ($table_data[$i]->serialNo != $serialNo) ){ 
//                                        if( $i == ($count) || (!empty($table_data[$i]) && (($table_data[$i]->typ != $type) || ($table_data[$i]->serialNo != $serialNo))) ){ ?>
<!--                                            <tr>
                                                <td style="text-align: center" colspan="5"><b>Total</b></td>
                                                <td style="text-align: right"><b><?php // echo number_format($total_debit,'2','.',' '); ?></b></td>
                                                <td style="text-align: right"><b><?php // echo number_format($total_credit,'2','.',' '); ?></b></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center" colspan="7"></td>
                                            </tr>-->
                                        <?php
//                                            $final_debit_total += $total_debit;
//                                            $final_credit_total += $total_credit;
//                                            $total_credit = $total_debit = 0;
//                                        }
                                        