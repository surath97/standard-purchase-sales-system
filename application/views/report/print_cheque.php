  <?php
                                    $i = 0; $type; $total_debit = 0; $total_credit = 0; $final_debit_total = 0; $final_credit_total = 0;
                                    $count = count($table_data);

                                    if (!empty($table_data)) {
                                        echo "	Trans #	Type	Date	Num	Name	Memo	Account	Debit	Credit	Class";
                                        foreach ($table_data as $t_data) {
                                            $i++;
                                            $type = $t_data->typ;
                                            $serialNo = $t_data->serialNo;
                                            $total_debit += $t_data->Debit;
                                            $total_credit += $t_data->credit;

                                            $words = explode(" ", $t_data->date);
                                            $date = $words[0];
                                        ?>



<?php echo "".$t_data->serialNo."".$t_data->typ."".$t_data->date."".$t_data->number."".$t_data->accountType."".$t_data->desc."".$t_data->Debit."".$t_data->credit."1".""; ?>

                                        <?php
                                        if( $i == ($count) || (!empty($table_data[$i]) && (($table_data[$i]->typ != $type) || ($table_data[$i]->serialNo != $serialNo))) ){ ?>

                                        <?php
                                            $final_debit_total += $total_debit;
                                            $final_credit_total += $total_credit;
                                            $total_credit = $total_debit = 0;
                                        }
                                        
                                        if($count == $i){ ?>

                                        <?php 
//                                        echo "".$final_debit_total."".$final_credit_total.""."";
                                            break;
                                        }                                        
                                    }
                                }
                            ?>