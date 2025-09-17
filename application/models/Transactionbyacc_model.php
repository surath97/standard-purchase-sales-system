<?php
//error_reporting(E_ALL); //main
 //       ini_set('display_errors', 1); 
//if (!defined('BASEPATH'))
//    exit('No direct script access allowed');
/*
 * Developer : Prebhath
 * Date : 2016-07-01  
 */

class Transactionbyacc_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }
    
    public function get_ledgerAcc($AccName){
     
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $class_selected = $this->input->post('class_selected');

       $filter = $AccName ;
       // echo $filter ;
        if($from==""){
            
//            $from = date("Y-m")."-".'01';
    $from = 2014-12-17 ;
        }
        if($to==""){
            
            //$to = date("Y-m")."-".'31';
    $to= 2016-06-17;
        }

        if(!empty($class_selected)){
            $Query = "SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                             FROM `AccountTransaction_site` t1

                                            LEFT OUTER JOIN   
                                            (   
                                                SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                                FROM (
				                    SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
				                    FROM`AccountTransaction` 
				                    WHERE `date` < '" . $this->db->escape($from) . "'
				                    GROUP BY `accountType` , `accountName`
				                    ) g1
				                  INNER JOIN 
				                  (  
				                    SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
				                    FROM`AccountTransaction` 
				                    WHERE `date` < '" . $this->db->escape($from) . "'
				                    GROUP BY `accountType` 
				                  ) g2
				    
				                  ON g1.accountType =g2.accountType 
				    
				    
                                            ) t2    

                                             ON t1.`accountName` = t2.accountName
                                             WHERE  (t1.`date` BETWEEN '" .$this->db->escape($from) . "' AND '" . $this->db->escape($to) . "')  AND ( debit !=0 OR credit !=0) AND `class`=".$this->db->escape($class_selected)."
                                             AND (t1.`subName2`= '".$this->db->escape($filter)."')
                                             ORDER BY accountType,date,accountName ASC";
        }else{
            $Query = "SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                             FROM `AccountTransaction` t1

                                            LEFT OUTER JOIN   
                                            (   
                                                SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                                FROM (
				                    SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
				                    FROM`AccountTransaction` 
				                    WHERE `date` < '" . $this->db->escape($from) . "'
				                    GROUP BY `accountType` , `accountName`
				                    ) g1
				                  INNER JOIN 
				                  (  
				                    SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
				                    FROM`AccountTransaction` 
				                    WHERE `date` < '" . $this->db->escape($from) . "'
				                    GROUP BY `accountType` 
				                  ) g2
				    
				                  ON g1.accountType =g2.accountType 
				    
				    
                                            ) t2    

                                             ON t1.`accountName` = t2.accountName
                                             WHERE  (t1.`date` BETWEEN '" . $this->db->escape($from) . "' AND '" . $this->db->escape($to) . "')  AND ( debit !=0 OR credit !=0)
                                             AND (t1.`subName2`= '".$this->db->escape($filter)."')
                                             ORDER BY accountType,date,accountName ASC";
        }
         

       

        $result = $this->db->query($Query)->result();
            //        echo $result[0]->typ;
        print_r($result);
        
        return $result;
            //  echo '<pre>';
        
        exit();
    }
    
    
    public function loadLedgerAccounts() {
        return $res = $this->db->query("SELECT ca.`subName`,ca.`subName2` FROM `chartaccount` ca ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC")
                ->result();
        
       echo '<pre>';
        print_r($res);
            exit();
    }
//    ---------------------------------------------------------------------------------
    
    public function get_ledger() { 
        
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $filter = $this->input->post('filter');
        $accountType = $this->input->post('accounttype');
        $class_selected = $this->input->post('class_selected');

        if($from==""){
            $from = date("Y-m")."-".'01';
        }
        if($to==""){
            $to = date("Y-m")."-".'31';
        }

        if ($filter == "All" OR $filter ==  "" OR $filter ==  null) {

            if (!empty($accountType)) {
                // echo " hit 1 ";
                $Query = "SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                                FROM `AccountTransaction` t1

                                                LEFT OUTER JOIN   
                                                (   
                                                    SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                                    FROM (
                                        SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                        FROM`AccountTransaction` 
                                        WHERE `date` < " . $this->db->escape($from) . "
                                        GROUP BY `accountType` , `accountName`
                                        ) g1
                                    INNER JOIN 
                                    (  
                                        SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                        FROM`AccountTransaction` 
                                        WHERE `date` < " . $this->db->escape($from) . "
                                        GROUP BY `accountType` 
                                    ) g2
                        
                                    ON g1.accountType =g2.accountType 
                        
                        
                                                ) t2    

                                                ON t1.`accountName` = t2.accountName
                                                WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                                -- AND (t1.`accountType`= ".$this->db->escape($accountType).")
                                                AND (t1.`subName2`= ".$this->db->escape($filter).")
                                                ORDER BY accountType,date,accountName ASC";
                // exit($Query);
                $result = $this->db->query($Query)->result(); 
                return $result;
            
            
            }  else if($class_selected!="") {
                // echo " hit 2 ";
                $Query = " SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                             FROM `AccountTransaction_site` t1

                                            LEFT OUTER JOIN   
                                            (   
                                                SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                                FROM (
				                    SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
				                    FROM`AccountTransaction_site` 
				                    WHERE `date` < " . $this->db->escape($from) . "  AND `class`=".$this->db->escape($class_selected)."
				                    GROUP BY `accountType` , `accountName`
				                    ) g1
				                  INNER JOIN 
				                  (  
				                    SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
				                    FROM`AccountTransaction_site` 
				                    WHERE `date` < " . $this->db->escape($from) . " AND `class`=".$this->db->escape($class_selected)."
				                    GROUP BY `accountType` 
				                  ) g2				    
				                  ON g1.accountType =g2.accountType 
                                            ) t2 
                                             ON t1.`accountName` = t2.accountName
                                             WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " .$this->db->escape($to) . ")  AND t1.`class`=".$this->db->escape($class_selected)."  AND ( debit !=0 OR credit !=0)
                                             AND (t1.`subName2`= ".$this->db->escape($filter).")
                                             ORDER BY accountType,date,accountName ASC";
                // exit($Query);
                $result = $this->db->query($Query)->result();
                return $result;
    
            }else {
                // echo " hit 3 ";
                $Query = " SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                                FROM `AccountTransaction` t1

                                                LEFT OUTER JOIN   
                                                (   
                                                    SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                                    FROM (
                                        SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                        FROM`AccountTransaction` 
                                        WHERE `date` < " . $this->db->escape($from) . "
                                        GROUP BY `accountType` , `accountName`
                                        ) g1
                                    INNER JOIN 
                                    (  
                                        SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                        FROM`AccountTransaction` 
                                        WHERE `date` < " . $this->db->escape($from) . "
                                        GROUP BY `accountType` 
                                    ) g2				    
                                    ON g1.accountType =g2.accountType 
                                                ) t2 
                                                ON t1.`accountName` = t2.accountName
                                                WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " .$this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                                AND (t1.`subName2`= ".$this->db->escape($filter).")
                                                ORDER BY accountType,date,accountName ASC";
                // exit($Query);
                $result = $this->db->query($Query)->result();
                return $result;

            }
      
           
        } else {
            if (!empty($accountType)) {
                // echo " hit 4 ";
                $Query = "SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                            FROM `AccountTransaction` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`AccountTransaction` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` , `accountName`
                                ) g1
                                INNER JOIN 
                                (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`AccountTransaction` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` 
                                ) g2
                
                                ON g1.accountType =g2.accountType 
                
                
                                        ) t2    

                                            ON t1.`accountName` = t2.accountName
                                            WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                            -- AND (t1.`accountType`= ".$this->db->escape($accountType).")
                                            AND (t1.`subName2`= ".$this->db->escape($filter).")
                                            ORDER BY accountType,date,accountName ASC";
                // exit($Query);
                $result = $this->db->query($Query)->result();
                return $result;
            
            }  else if($class_selected!="") {
                // echo " hit 5 ";
                $Query = "SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                            FROM `AccountTransaction_site` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`AccountTransaction_site` 
                                WHERE `date` < " . $this->db->escape($from) . " AND `class`=".$this->db->escape($class_selected)."
                                GROUP BY `accountType` , `accountName`
                                ) g1
                                INNER JOIN 
                                (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`AccountTransaction_site` 
                                WHERE `date` < " . $this->db->escape($from) . " AND `class`=".$this->db->escape($class_selected)."
                                GROUP BY `accountType` 
                                ) g2
                
                                ON g1.accountType =g2.accountType 
                
                
                                        ) t2    

                                            ON t1.`accountName` = t2.accountName
                                            WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                            AND (t1.`subName2`= ".$this->db->escape($filter).") AND t1.`class`=".$this->db->escape($class_selected)."
                                            ORDER BY accountType,date,accountName ASC";
                // exit($Query);
                $result = $this->db->query($Query)->result();
                return $result;

            }else {
                // echo " hit 6 ";
                $Query = "SELECT t1.`typ`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                            FROM `AccountTransaction` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`AccountTransaction` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` , `accountName`
                                ) g1
                                INNER JOIN 
                                (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`AccountTransaction` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` 
                                ) g2
                
                                ON g1.accountType =g2.accountType 
                
                
                                        ) t2    

                                            ON t1.`accountName` = t2.accountName
                                            WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                            AND (t1.`subName2`= ".$this->db->escape($filter).")
                                            ORDER BY accountType,date,accountName ASC";
                // exit($Query);
                $result = $this->db->query($Query)->result();
                return $result;
            }
        
        }

        return $result;
    }

    function create_excel_ledger_report($table_data, $title) {

        $this->load->library('excel');
        //activate worksheet number 1
        $this->excel->setActiveSheetIndex(0);
        // Set password for readonly data
        $this->excel->getActiveSheet()->getProtection()->setSheet(true);

        //merger
//            $this->excel->getActiveSheet()->mergeCells('A1:A1');
        //manage row hight
        $this->excel->getActiveSheet()->getRowDimension(10)->setRowHeight(20);
        //style alignment

        $styleArray = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_TOP,
            ),
        );

//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no)->getFont()->setBold(true);
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray);
        //border
        $styleArray1 = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        //background
        $styleArray12 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => 'E0E0E0',
                ),
            ),
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        //background-in table
        $styleArray13 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => 'FFFFFF',
                ),
            ),
        );
        //font - bold
        $styleArray14 = array(
            "font" => array(
                "bold" => true
            ),
        );
        //style alignment - left
        $styleArray5 = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            ),
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        
        $styleArray_center = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            ),
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        //style alignment - right
        $styleArray6 = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            ),
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        //style alignment - right
        $styleArray7 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => 'E0E0E0',
                ),
            ),
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            ),
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        //background-in table - Total
        $styleArray17 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => 'FAF8F8',
                ),
            ),
        );

        //background
        $styleArray102 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => 'E0E0E0',
                ),
            ),
        );
        //freeepane
//            $this->excel->getActiveSheet()->freezePane('B3');


        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(40);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(35);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
//            $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(30);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');

        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray6);
        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray1);
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray12);
        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray14);
        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray102);
        $this->excel->getActiveSheet()->getStyle('A5:G5')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->getStyle('A7:G7')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->getStyle('A5:P5')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A6:P6')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A7:P7')->applyFromArray($styleArray);
//            $prestasi->setCellValue('A' . $cell_no, 'Employee ID');

        $this->excel->getActiveSheet()->getStyle('A5:G5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Type');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
//            $prestasi->setCellValue('C' . $cell_no, 'Basic Salary');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Number');
//            $prestasi->setCellValue('D' . $cell_no, 'ETF'); 
        $this->excel->getActiveSheet()->setCellValue('D5', 'Description');

//            $prestasi->setCellValue('D' . 2, $print);
        $this->excel->getActiveSheet()->setCellValue('E5', 'Debit');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Credit');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Balance');
        
        // ******************************* from pdf *****************************************
//        if(TRUE){
                                    $cell_no = 7;
                                    $i = 0; 
                                    $thisType;
                                    $thisName;
                                    $type ;
                                    $date;
                                    $serialNo;
                                    $name;
                                    $accType;
                                    $accName;
                                    $debit;
                                    $credit;
                                    $accTypeAmnt;
                                    $accNameAmnt;
                                    
                                    // For name total
                                    $nameDebitAmount = 0;
                                    $nameCreditAmount = 0;
                                    
                                    // For Type Total
                                    $typeDebitAmount = 0;
                                    $typeCreditAmount = 0;
                                    
                                    //For main total
                                    $mainDebitAmount = 0;
                                    $mainCreditAmount = 0;
                                    
                                    $balance = 0 ; // calculate the debit and credit
                                    $count = count($table_data);
                                    
                                    if (!empty($table_data)) {
                                        foreach ($table_data as $t_data) {
                                            $type = $t_data->typ;
                                            $date = $t_data->date;
                                            $serialNo = $t_data->serialNo;
                                            $name = $t_data->desc;
                                            $accType = $t_data->accountType;
                                            $accName = $t_data->accountName;
                                            $debit = $t_data->Debit;
                                            $credit = $t_data->credit;
                                            $i++;
                                            
                                            $accTypeAmnt = $t_data->other2;
                                            $accNameAmnt = $t_data->other1;
                                            
                                            $words = explode(" ", $t_data->date);
                                            $date = $words[0];
                                            
//                                            $mainDebitAmount += $t_data->Debit;
//                                            $mainCreditAmount += $t_data->credit;
                                            
                                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':A' . ( $cell_no+$count) )->applyFromArray($styleArray5);
                                            $this->excel->getActiveSheet()->getStyle('B' . $cell_no . ':C' . ( $cell_no+$count) )->applyFromArray($styleArray_center);
                                            $this->excel->getActiveSheet()->getStyle('D' . $cell_no . ':D' . ( $cell_no+$count) )->applyFromArray($styleArray5);
                                            $this->excel->getActiveSheet()->getStyle('E' . $cell_no . ':G' . ( $cell_no+$count) )->applyFromArray($styleArray6);

                                            
                                            
                                        if( ($i == 1) ){  // if and only for first row 
                                            $thisType = $accType;
                                            $thisName = $accName;
                                            
                                            
                                            //*************************** for excel****************************
//                                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray5);
//                                            $this->excel->getActiveSheet()->getStyle('E' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray6);
                                            
//                                            $this->excel->getActiveSheet()->getStyle('G' . $cell_no)->getFont()->setBold(true);
                                            
                                            $cell_no = $cell_no + 1;
                                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . ($cell_no + 2) )->getFont()->setBold(true);
                                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no )->applyFromArray($styleArray12);
                                            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $accType);

//                                            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->serialNo);
//
//                                            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->accountType);
//
//                                            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->accountName);
//
//                                            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Debit, 2, '.', ','));

                                            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($accTypeAmnt, 2, '.', ','));
                                            
                                            $cell_no += 2;
                                            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      '.$accName);

//                                            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->serialNo);
//
//                                            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->accountType);
//
//                                            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->accountName);
//
//                                            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Debit, 2, '.', ','));

                                            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($accTypeAmnt, 2, '.', ','));
                                            
                                            
                                            
                                            $balance = $accTypeAmnt;  // $t_data->other2;
                                            $balance += $debit;  // $t_data->Debit;
                                            $balance -= $credit; // $t_data->credit;
                                            
                                            $nameDebitAmount += $debit;
                                            $nameCreditAmount += $credit;
                                            
                                            // ****************for excel*************
                                            $cell_no += 1;
                                            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '            '.$type);

                                            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);

                                            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);

                                            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($debit,'2','.',','));

                                            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($credit, 2, '.', ','));

                                            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($balance, 2, '.', ','));
                                        
                                            
                                            
                                        }
                                        else{         // if not first row
                                            if($thisType == $accType){
                                                if($thisName == $accName){ 
                                                    
//                                                    $balance = $accTypeAmnt;  
                                                    $balance += $debit;  
                                                    $balance -= $credit; 
                                                    
                                                    $nameDebitAmount += $debit;
                                                    $nameCreditAmount += $credit;
                                                    
                                                    
                                                    ///********** FOR EXCEL *************
                                                    $cell_no += 1;
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '            '.$type);

                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);

                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);

                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($debit,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($credit, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($balance, 2, '.', ','));
                                                    
                                                    
                                                } else { // if new account name
//                                                    $nameDebitAmount = 0;
//                                                    $nameCreditAmount = 0;
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit; 
                                                    
                                                    // ************* FOR EXCEL***************
                                                    $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . $cell_no )->getFont()->setBold(true);                                            
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      Total '.$thisName);

//                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($nameDebitAmount,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($nameCreditAmount, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format(($nameDebitAmount - $nameCreditAmount), 2, '.', ','));
                                                    $cell_no += 1;
                                                    
                                                    
                                                    
                                                    $typeDebitAmount += $nameDebitAmount;
                                                    $typeCreditAmount += $nameCreditAmount;

                                                    $nameDebitAmount = $nameCreditAmount = 0;
                                                    $thisName = $accName;
                                                    
                                                    $balance = 0;
                                                    $balance += $debit;  
                                                    $balance -= $credit; 
                                                    
                                                    $nameDebitAmount += $debit;
                                                    $nameCreditAmount += $credit; 
                                                    
                                                    // ****************for excel*******************
                                                    $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . $cell_no )->getFont()->setBold(true);
                                            
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      '.$accName);

//                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

//                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($nameDebitAmount,'2','.',' '));
//
//                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($nameCreditAmount, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($accTypeAmnt, 2, '.', ','));
                                                    
                                                    
                                                    $cell_no += 1;
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '            '.$type);

                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);

                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);

                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($debit,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($credit, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($balance, 2, '.', ','));

                                                   
                                                    
                                                }
                                            } else { // if new accountType
                                                
                                                $typeDebitAmount += $nameDebitAmount;
                                                $typeCreditAmount += $nameCreditAmount;
                                                
                                                $mainDebitAmount += $typeDebitAmount;
                                                $mainCreditAmount += $typeCreditAmount;
                                                
                                                
                                                // **********for excel **************************
                                                $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . $cell_no )->getFont()->setBold(true);
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      Total '.$thisName);

//                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($nameDebitAmount,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($nameCreditAmount, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format(($nameDebitAmount - $nameCreditAmount), 2, '.', ','));
                                                $cell_no += 1;
                                                
                                                
                                                $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . $cell_no )->getFont()->setBold(true);
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no )->applyFromArray($styleArray12);
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total '.$thisType);

//                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($typeDebitAmount,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($typeCreditAmount, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format(($typeDebitAmount - $typeCreditAmount), 2, '.', ','));
                                                $cell_no += 1;
                                                
                                                
//                                                    $mainDebitAmount += $typeDebitAmount;
//                                                    $mainCreditAmount += $typeCreditAmount;
//                                                    $typeDebitAmount += $nameDebitAmount;
//                                                    $typeCreditAmount += $nameCreditAmount;
//
                                                    $nameDebitAmount = $nameCreditAmount = 0;
                                                    $typeDebitAmount = $typeCreditAmount = 0;
//                                                    $thisName = $accName;
                                                    
                                                    // for new type
                                                    $balance = $accTypeAmnt;
                                                    $balance += $debit;  
                                                    $balance -= $credit; 
                                                    
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit; 
                                                    
                                                    $thisType = $accType;
                                                    $thisName = $accName;
                                                    
                                                    
                                                    //  ***** for excel****************
                                                    
                                                    $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . ($cell_no + 2) )->getFont()->setBold(true);
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no )->applyFromArray($styleArray12);
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $accType);

        //                                            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->serialNo);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->accountType);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->accountName);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Debit, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($accTypeAmnt, 2, '.', ','));

                                                    $cell_no += 2;
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      '.$accName);

        //                                            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->serialNo);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->accountType);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->accountName);
        //
        //                                            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Debit, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($accTypeAmnt, 2, '.', ','));
                                                    
                                                    
                                                    
                                                    $balance = $accTypeAmnt;  // $t_data->other2;
                                                    $balance += $debit;  // $t_data->Debit;
                                                    $balance -= $credit; // $t_data->credit;

                                                    $nameDebitAmount += $debit;
                                                    $nameCreditAmount += $credit;
                                                    
                                                    
                                                    $cell_no += 1;
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '            '.$type);

                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);

                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);

                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($debit,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($credit, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($balance, 2, '.', ','));

                                                    
//                                                    $balance = $accTypeAmnt;  // $t_data->other2;
//                                                    $balance += $debit;  // $t_data->Debit;
//                                                    $balance -= $credit; // $t_data->credit;
//
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;
                                            }
                                        } 
                                        
                                        if($i == $count){ // if last row
                                            
                                            $typeDebitAmount += $nameDebitAmount;
                                            $typeCreditAmount += $nameCreditAmount;
                                            
                                            $mainDebitAmount += $typeDebitAmount;
                                            $mainCreditAmount += $typeCreditAmount;
                                            
                                            $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . $cell_no )->getFont()->setBold(true);
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      Total '.$thisName);

//                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($nameDebitAmount,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($nameCreditAmount, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format(($nameDebitAmount - $nameCreditAmount), 2, '.', ','));
                                                $cell_no += 1;
                                                
                                                $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . $cell_no )->getFont()->setBold(true);
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no )->applyFromArray($styleArray12);
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total '.$thisType);

//                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($typeDebitAmount,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($typeCreditAmount, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format(($typeDebitAmount - $typeCreditAmount), 2, '.', ','));
                                                $cell_no += 1;
                                                
                                                
                                                $cell_no += 1;
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no. ':G' . $cell_no )->getFont()->setBold(true);
                                                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no )->applyFromArray($styleArray12);
                                                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Final Total  ');

//                                                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $serialNo);
//
//                                                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $name);

                                                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($mainDebitAmount,'2','.',','));

                                                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($mainCreditAmount, 2, '.', ','));

                                                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format(($mainDebitAmount - $mainCreditAmount), 2, '.', ','));
                                            

                                        }

                                                                    
                                    } // end of foreach
                                } // end of not empty
                            
//        }
        // ******************************* end of from pdf *****************************************
/*
        $total_basic = 0.00;
        $total_etf = 0.00;

        $cell_no = 7;
        $count = count($table_data);
        $i = 0;
        $type;
        $total_debit = 0;
        $total_credit = 0;
        $final_debit_total = 0;
        $final_credit_total = 0;
        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {

                $i++;
                $type = $t_data->typ;
                $serialNo = $t_data->serialNo;
                $total_debit += $t_data->Debit;
                $total_credit += $t_data->credit;

                $words = explode(" ", $t_data->date);
                $date = $words[0];

                $cell_no = $cell_no + 1;
                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray5);
                $this->excel->getActiveSheet()->getStyle('E' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray6);

                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->typ);

                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $date);

                $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->serialNo);

                $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->accountType);

                $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->accountName);

                $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Debit, 2, '.', ','));

                $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->credit, 2, '.', ','));


                if ($i == ($count) || (!empty($table_data[$i]) && (($table_data[$i]->typ != $type) || ($table_data[$i]->serialNo != $serialNo)))) {

                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->mergeCells('A' . $cell_no . ':E' . $cell_no);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getStyle('F' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray7);

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, "Total");
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_debit, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_credit, 2, '.', ','));

                    $cell_no = $cell_no + 1;

                    $final_debit_total += $total_debit;
                    $final_credit_total += $total_credit;
                    $total_credit = $total_debit = 0;
                }
                //GHJGJGHJGJ
                if ($count == $i) {
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->mergeCells('A' . $cell_no . ':E' . $cell_no);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('F' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray7);  


                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->getStyle('F' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->getStyle('G' . $cell_no)->getFont()->setBold(true);

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, "Final Total");
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($final_debit_total, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($final_credit_total, 2, '.', ','));
                    break;
                }
            }
        }
 */       
        $this->excel->getActiveSheet()->setTitle('Ledger Report');
        $filename = 'Ledger report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

	public function getRealSerial($id,$type){
		$id	=	$this->db->escape($id);
		
		if($type=="CashSales"){
			$res 	=	$this->db->query("SELECT id,serialNo FROM cash_sale1 WHERE serialNo = $id")->result();
			return $res[0]->id;
		}
        if($type=="Deposit"){
			$res 	=	$this->db->query("SELECT ID,serialNo FROM deposit_header WHERE serialNo = $id")->result();
			return $res[0]->ID;
		}
		if($type=="Invoice"){
			$res 	=	$this->db->query("SELECT id,serialNo FROM invoice1 WHERE serialNo = $id")->result();
			return $res[0]->id;
		}
		if($type=="WriteCheck"){
			$res 	=	$this->db->query("SELECT ID,SerialNo FROM write_cheque_header WHERE SerialNo = $id")->result();
			return $res[0]->ID;
		}
		if($type=="GRN"){
			$res 	=	$this->db->query("SELECT id,serialNo FROM grnsave1 WHERE serialNo = $id")->result();
			return $res[0]->id;
		}
		if($type=="GRNRETURN"){
			$res 	=	$this->db->query("SELECT id,serialNo FROM grn_return1 WHERE serialNo = $id")->result();
			return $res[0]->id;
		}
		if($type=="FUNDTRANSFER"){
			$res 	=	$this->db->query("SELECT id,serialNo FROM fund_transfer WHERE serialNo = $id")->result();
			return $res[0]->id;
		}
		if($type=="SALERETURN"){
			$res 	=	$this->db->query("SELECT id,serialNo,svat FROM sales_return1 WHERE serialNo = $id")->result();
			return $res;
		}
		if($type=="ISSU"){
			$res 	=	$this->db->query("SELECT id,serialNo FROM issuenotes1 WHERE serialNo = $id")->result();
			return $res[0]->id;
		}
		if($type=="ISSU2"){
			$res 	=	$this->db->query("SELECT id,serialNo FROM issuenotes_two_1 WHERE serialNo = $id")->result();
			return $res[0]->id;
		}
		if($type=="Stock Transfer (-)"){
			return (int)str_replace("'","",$id);
		}
		if($type=="Stock Transfer (+)"){
			return (int)str_replace("'","",$id);
		}
		if($type=="Item Transfer (-)"){
			return (int)str_replace("'","",$id);
		}
		if($type=="Item Transfer (+)"){
			return (int)str_replace("'","",$id);
		}
        if($type=="CustomerPayment"){
            $res=$this->db->query("SELECT id FROM `cuspayment1` WHERE amount>0 AND serialNo=$id")->result();
            return $res[0]->id;
        }if($type=="Stock Adjustment"){
                $res=$this->db->query("SELECT id FROM `inv_adjustment` WHERE serialNo=$id")->result();
            return $res[0]->id;
        }

        // MHP 2021/10/04 Ja000119
        if($type=="Item Transfer"){
            $res=$this->db->query("SELECT serialNo FROM `itemtransfer_header` WHERE serialNo=$id")->result();
            return $res[0]->id;
        }

        // MHP 2021/10/06 Ja000134
        if($type=="PMT"){
            $res=$this->db->query("SELECT id FROM `cuspayment1` WHERE amount>0 AND serialNo=$id")->result();
            return $res[0]->id;
        } 

        // MHP 2022/06/08 Ja000571
        if($type=="PayBill"){
            $res=$this->db->query("SELECT id FROM `paybill_header` WHERE  chqserial=$id")->result();
            return $res[0]->id;
        }


	}

    public function create_excel(){

        $table_data= $this->get_ledger();
        $i = 0;
        $thisType;
        $thisName;
        $type;
        $date;
        $serialNo;
        $name;
        $accType;
        $accName;
        $debit;
        $credit;
        $accTypeAmnt;
        $accNameAmnt;

        $nameDebitAmount = 0;
        $nameCreditAmount = 0;

        $typeDebitAmount = 0;
        $typeCreditAmount = 0;


        $mainDebitAmount = 0;
        $mainCreditAmount = 0;

        $balance = 0;
        $count = count($table_data);

        $fileName   =   "transaction_by_acc_".date("Y_m_d_h_i_s");

        echo "Type\tDate\tNumber\tDescription\tDebit\tCredit\tBalance";

        header("Content-Type: application/octet-stream");
        header("Content-Transfer-Encoding: Binary");
        header("Content-disposition: attachment; filename=".$fileName.".xls");


        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $type = $t_data->typ;
                $date = $t_data->date;
                $serialNo = $t_data->serialNo;
                $name = $t_data->desc;
                $accType = $t_data->accountType;
                $accName = $t_data->accountName;
                $debit = $t_data->Debit;
                $credit = $t_data->credit;
                $i++;

                $accTypeAmnt = $t_data->other2;
                $accNameAmnt = $t_data->other1;

                $words = explode(" ", $t_data->date);
                $date = $words[0];

                if (($i == 1)) {  // if and only for first row
                    $thisType = $accType;
                    $thisName = $accName;

                    echo $accType."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t\n";

                    echo '  ' . $accName."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t\n";

                    $balance = $accTypeAmnt;
                    $balance += $debit;  // $t_data->Debit;
                    $balance -= $credit; // $t_data->credit;

                    $nameDebitAmount += $debit;
                    $nameCreditAmount += $credit;

                    echo '    ' . $type."\t";
                    echo $date."\t";
                    echo $serialNo."\t";
                    echo $name."\t";
                    echo number_format($debit, '2', '.', ',')."\t";
                    echo number_format($credit, '2', '.', ',')."\t";
                    echo number_format($balance, '2', '.', ',')."\t";
                    echo "\t\n";

                } else {         // if not first row
                    if ($thisType == $accType) {
                        if ($thisName == $accName) {

//                                                    $balance = $accTypeAmnt;
                            $balance += $debit;
                            $balance -= $credit;

                            $nameDebitAmount += $debit;
                            $nameCreditAmount += $credit;


                            echo  '    ' . $type."\t";
                            echo $date."\t";
                            echo $serialNo."\t";
                            echo $name."\t";
                            echo number_format($debit, '2', '.', ',')."\t";
                            echo number_format($credit, '2', '.', ',')."\t";
                            echo number_format($balance, '2', '.', ',')."\t";
                            echo "\t\n";

                        } else { // if new account name
//                                                    $nameDebitAmount = 0;
//                                                    $nameCreditAmount = 0;
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;

                            echo  '  Total ' . $thisName."\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo number_format($nameDebitAmount, '2', '.', ',')."\t";
                            echo number_format($nameCreditAmount, '2', '.', ',')."\t";
                            echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ',')."\t";
                            echo "\t\n";


                            $typeDebitAmount += $nameDebitAmount;
                            $typeCreditAmount += $nameCreditAmount;

                            $nameDebitAmount = $nameCreditAmount = 0;
                            $thisName = $accName;

                            $balance = 0;
                            $balance += $debit;
                            $balance -= $credit;

                            $nameDebitAmount += $debit;
                            $nameCreditAmount += $credit;

                            echo '  ' . $accName."\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo number_format($accTypeAmnt, '2', '.', ',')."\t";
                            echo "\t\n";

                            echo '    ' . $type."\t";
                            echo $date."\t";
                            echo $serialNo."\t";
                            echo $name."\t";
                            echo number_format($debit, '2', '.', ',')."\t";
                            echo number_format($credit, '2', '.', ',')."\t";
                            echo number_format($balance, '2', '.', ',')."\t";
                            echo "\t\n";


                        }
                    } else { // if new accountType
                        $typeDebitAmount += $nameDebitAmount;
                        $typeCreditAmount += $nameCreditAmount;

                        $mainDebitAmount += $typeDebitAmount;
                        $mainCreditAmount += $typeCreditAmount;

                        echo  '  Total ' . $thisName."\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo number_format($nameDebitAmount, '2', '.', ',')."\t";
                        echo number_format($nameCreditAmount, '2', '.', ',')."\t";
                        echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ',')."\t";
                        echo "\t\n";

                        echo  'Total ' . $thisType."\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo number_format($typeDebitAmount, '2', '.', ',')."\t";
                        echo number_format($typeCreditAmount, '2', '.', ',')."\t";
                        echo number_format(($typeDebitAmount - $typeCreditAmount), '2', '.', ',')."\t";
                        echo "\t\n";


//                                                    $mainDebitAmount += $typeDebitAmount;
//                                                    $mainCreditAmount += $typeCreditAmount;
//                                                    $typeDebitAmount += $nameDebitAmount;
//                                                    $typeCreditAmount += $nameCreditAmount;
//
                        $nameDebitAmount = $nameCreditAmount = 0;
                        $typeDebitAmount = $typeCreditAmount = 0;
//                                                    $thisName = $accName;
                        // for new type
                        $balance = $accTypeAmnt;
                        $balance += $debit;
                        $balance -= $credit;

//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;

                        $thisType = $accType;
                        $thisName = $accName;

                        echo  '  ' . $accName."\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo number_format(($accTypeAmnt), '2', '.', ',')."\t";
                        echo "\t\n";


                        $balance = $accTypeAmnt;  // $t_data->other2;
                        $balance += $debit;  // $t_data->Debit;
                        $balance -= $credit; // $t_data->credit;

                        $nameDebitAmount += $debit;
                        $nameCreditAmount += $credit;


                        echo '    ' . $type."\t";
                        echo $date."\t";
                        echo $serialNo."\t";
                        echo $name."\t";
                        echo number_format($debit, '2', '.', ',')."\t";
                        echo number_format($credit, '2', '.', ',')."\t";
                        echo number_format(($balance), '2', '.', ',')."\t";
                        echo "\t\n";


//                                                    $balance = $accTypeAmnt;  // $t_data->other2;
//                                                    $balance += $debit;  // $t_data->Debit;
//                                                    $balance -= $credit; // $t_data->credit;
//
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;
                    }
                }

                if ($i == $count) { // if last row
                    $typeDebitAmount += $nameDebitAmount;
                    $typeCreditAmount += $nameCreditAmount;

                    $mainDebitAmount += $typeDebitAmount;
                    $mainCreditAmount += $typeCreditAmount;


                    echo '  Total ' . $thisName."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo number_format($nameDebitAmount, '2', '.', ',')."\t";
                    echo number_format($nameCreditAmount, '2', '.', ',')."\t";
                    echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ',')."\t";
                    echo "\t\n";

                    echo 'Total ' . $thisType."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo number_format($typeDebitAmount, '2', '.', ',')."\t";
                    echo number_format($typeCreditAmount, '2', '.', ',')."\t";
                    echo number_format(($typeDebitAmount - $typeCreditAmount), '2', '.', ',')."\t";
                    echo "\t\n";


                    echo 'Final Total ' ."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo number_format($mainDebitAmount, '2', '.', ',')."\t";
                    echo number_format($mainCreditAmount, '2', '.', ',')."\t";
                    echo number_format(($mainDebitAmount - $mainCreditAmount), '2', '.', ',')."\t";
                    echo "\t\n";


                }
            } // end of foreach
        }
    }

    public function getInvoiceType($serialNo){
        $sql = "SELECT `format` FROM invoice2 WHERE serialNo ='$serialNo'";
        return $this->db->query($sql)->result();
    }



//  -----------------------------------  end of Ledger report ------------------------------
    
    public function get_ledger_new() { 
        
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $filter = $this->input->post('filter');
        $accountType = $this->input->post('accounttype');
        $class_selected = $this->input->post('class_selected');


        if($from==""){
                $from = date("Y-m")."-".'01';
        }
        if($to==""){
            $to = date("Y-m")."-".'31';
        }
  
        if ($filter == "All" OR $filter ==  "" OR $filter ==  null) {

            if (!empty($accountType)) {

                $Query = "SELECT t1.`type`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                         FROM `accountTransaction_temp` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` , `accountName`
                                ) g1
                              INNER JOIN 
                              (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` 
                              ) g2
                
                              ON g1.accountType =g2.accountType 
                
                
                                        ) t2    

                                         ON t1.`accountName` = t2.accountName
                                         WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                         AND (t1.`accountType`= ".$this->db->escape($accountType).")
                                         ORDER BY accountType,date,accountName ASC";
            
                $result = $this->db->query($Query)->result(); 
                return $result;
        
        
            }  else if($class_selected!="") {

                $Query = " SELECT t1.`type`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                         FROM `accountTransaction_temp` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . "  AND `class`=".$this->db->escape($class_selected)."
                                GROUP BY `accountType` , `accountName`
                                ) g1
                              INNER JOIN 
                              (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . " AND `class`=".$this->db->escape($class_selected)."
                                GROUP BY `accountType` 
                              ) g2				    
                              ON g1.accountType =g2.accountType 
                                        ) t2 
                                         ON t1.`accountName` = t2.accountName
                                         WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " .$this->db->escape($to) . ")  AND t1.`class`=".$this->db->escape($class_selected)."  AND ( debit !=0 OR credit !=0)
                                         ORDER BY accountType,date,accountName ASC";
                    
                $result = $this->db->query($Query)->result();
                //        echo $result[0]->typ;
                return $result;

            }else {

                $Query = " SELECT t1.`type`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                         FROM `accountTransaction_temp` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` , `accountName`
                                ) g1
                              INNER JOIN 
                              (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` 
                              ) g2				    
                              ON g1.accountType =g2.accountType 
                                        ) t2 
                                         ON t1.`accountName` = t2.accountName
                                         WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " .$this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                         ORDER BY accountType,date,accountName ASC";

                $result = $this->db->query($Query)->result();

                //        echo $result[0]->typ;
                return $result;

            }
  
       
        } else {

            if (!empty($accountType)) {
                exit('asadasdasdasdfh');

                $Query = "SELECT t1.`type`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                         FROM `accountTransaction_temp` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` , `accountName`
                                ) g1
                              INNER JOIN 
                              (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . "
                                GROUP BY `accountType` 
                              ) g2
                
                              ON g1.accountType =g2.accountType 
                
                
                                        ) t2    

                                         ON t1.`accountName` = t2.accountName
                                         WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                         AND (t1.`accountType`= ".$this->db->escape($accountType).")
                                         ORDER BY accountType,date,accountName ASC";
            
                $result = $this->db->query($Query)->result();
                //        echo $result[0]->typ;
                return $result;
            
            }  else if($class_selected!="") {

                $Query = "SELECT t1.`type`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                         FROM `accountTransaction_temp` t1

                                        LEFT OUTER JOIN   
                                        (   
                                            SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                            FROM (
                                SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . " AND `class`=".$this->db->escape($class_selected)."
                                GROUP BY `accountType` , `accountName`
                                ) g1
                              INNER JOIN 
                              (  
                                SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                FROM`accountTransaction_temp` 
                                WHERE `date` < " . $this->db->escape($from) . " AND `class`=".$this->db->escape($class_selected)."
                                GROUP BY `accountType` 
                              ) g2
                
                              ON g1.accountType =g2.accountType 
                
                
                                        ) t2    

                                         ON t1.`accountName` = t2.accountName
                                         WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                         AND (t1.`subName2`= ".$this->db->escape($filter).") AND t1.`class`=".$this->db->escape($class_selected)."
                                         ORDER BY accountType,date,accountName ASC";
                
                                         $result = $this->db->query($Query)->result();
                //        echo $result[0]->typ;
                return $result;

            }else {

                $Query = "SELECT t1.`type`,t1.`date`,t1.serialNo,t1.`desc`,t1.accountType,t1.accountName,t1.Debit,t1.credit,COALESCE(t2.AmntNm,0) AS other1,COALESCE(t2.AmntTp,0) AS other2
                                            FROM `accountTransaction_temp` t1

                                            LEFT OUTER JOIN   
                                            (   
                                                SELECT g1.accountName,g1.AmntNm,g2.AmntTp
                                                FROM (
                                    SELECT accountName,accountType,(SUM(Debit) -SUM(credit)) AS AmntNm
                                    FROM`accountTransaction_temp` 
                                    WHERE `date` < " . $this->db->escape($from) . "
                                    GROUP BY `accountType` , `accountName`
                                    ) g1
                                INNER JOIN 
                                (  
                                    SELECT accountType,(SUM(Debit) -SUM(credit)) AS AmntTp
                                    FROM`accountTransaction_temp` 
                                    WHERE `date` < " . $this->db->escape($from) . "
                                    GROUP BY `accountType` 
                                ) g2
                    
                                ON g1.accountType =g2.accountType 
                    
                    
                                            ) t2    

                                            ON t1.`accountName` = t2.accountName
                                            WHERE  (t1.`date` BETWEEN " . $this->db->escape($from) . " AND " . $this->db->escape($to) . ")  AND ( debit !=0 OR credit !=0)
                                            AND (t1.`subName2`= ".$this->db->escape($filter).")
                                            ORDER BY accountType,date,accountName ASC";
                $result = $this->db->query($Query)->result();
                // $result = $this->db->query("CALL Gen_ledger_new(" . $this->db->escape($from) . "," .$this->db->escape($to) . ",".$this->db->escape($filter).",'')")->result();

                return $result;
                
            }

            
        }

    }


    public function create_excel_new(){

        $table_data= $this->get_ledger_new();
        $i = 0;
        $thisType;
        $thisName;
        $type;
        $date;
        $serialNo;
        $name;
        $accType;
        $accName;
        $debit;
        $credit;
        $accTypeAmnt;
        $accNameAmnt;

        $nameDebitAmount = 0;
        $nameCreditAmount = 0;

        $typeDebitAmount = 0;
        $typeCreditAmount = 0;


        $mainDebitAmount = 0;
        $mainCreditAmount = 0;

        $balance = 0;
        $count = count($table_data);

        $fileName   =   "transaction_by_acc_".date("Y_m_d_h_i_s");

        echo "Type\tDate\tNumber\tDescription\tDebit\tCredit\tBalance";

        header("Content-Type: application/octet-stream");
        header("Content-Transfer-Encoding: Binary");
        header("Content-disposition: attachment; filename=".$fileName.".xls");


        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $type = $t_data->typ;
                $date = $t_data->date;
                $serialNo = $t_data->serialNo;
                $name = $t_data->desc;
                $accType = $t_data->accountType;
                $accName = $t_data->accountName;
                $debit = $t_data->Debit;
                $credit = $t_data->credit;
                $i++;

                $accTypeAmnt = $t_data->other2;
                $accNameAmnt = $t_data->other1;

                $words = explode(" ", $t_data->date);
                $date = $words[0];

                if (($i == 1)) {  // if and only for first row
                    $thisType = $accType;
                    $thisName = $accName;

                    echo $accType."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t\n";

                    echo '  ' . $accName."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo "\t\n";

                    $balance = $accTypeAmnt;
                    $balance += $debit;  // $t_data->Debit;
                    $balance -= $credit; // $t_data->credit;

                    $nameDebitAmount += $debit;
                    $nameCreditAmount += $credit;

                    echo '    ' . $type."\t";
                    echo $date."\t";
                    echo $serialNo."\t";
                    echo $name."\t";
                    echo number_format($debit, '2', '.', ',')."\t";
                    echo number_format($credit, '2', '.', ',')."\t";
                    echo number_format($balance, '2', '.', ',')."\t";
                    echo "\t\n";

                } else {         // if not first row
                    if ($thisType == $accType) {
                        if ($thisName == $accName) {

//                                                    $balance = $accTypeAmnt;
                            $balance += $debit;
                            $balance -= $credit;

                            $nameDebitAmount += $debit;
                            $nameCreditAmount += $credit;


                            echo  '    ' . $type."\t";
                            echo $date."\t";
                            echo $serialNo."\t";
                            echo $name."\t";
                            echo number_format($debit, '2', '.', ',')."\t";
                            echo number_format($credit, '2', '.', ',')."\t";
                            echo number_format($balance, '2', '.', ',')."\t";
                            echo "\t\n";

                        } else { // if new account name
//                                                    $nameDebitAmount = 0;
//                                                    $nameCreditAmount = 0;
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;

                            echo  '  Total ' . $thisName."\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo number_format($nameDebitAmount, '2', '.', ',')."\t";
                            echo number_format($nameCreditAmount, '2', '.', ',')."\t";
                            echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ',')."\t";
                            echo "\t\n";


                            $typeDebitAmount += $nameDebitAmount;
                            $typeCreditAmount += $nameCreditAmount;

                            $nameDebitAmount = $nameCreditAmount = 0;
                            $thisName = $accName;

                            $balance = 0;
                            $balance += $debit;
                            $balance -= $credit;

                            $nameDebitAmount += $debit;
                            $nameCreditAmount += $credit;

                            echo '  ' . $accName."\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo "\t";
                            echo number_format($accTypeAmnt, '2', '.', ',')."\t";
                            echo "\t\n";

                            echo '    ' . $type."\t";
                            echo $date."\t";
                            echo $serialNo."\t";
                            echo $name."\t";
                            echo number_format($debit, '2', '.', ',')."\t";
                            echo number_format($credit, '2', '.', ',')."\t";
                            echo number_format($balance, '2', '.', ',')."\t";
                            echo "\t\n";


                        }
                    } else { // if new accountType
                        $typeDebitAmount += $nameDebitAmount;
                        $typeCreditAmount += $nameCreditAmount;

                        $mainDebitAmount += $typeDebitAmount;
                        $mainCreditAmount += $typeCreditAmount;

                        echo  '  Total ' . $thisName."\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo number_format($nameDebitAmount, '2', '.', ',')."\t";
                        echo number_format($nameCreditAmount, '2', '.', ',')."\t";
                        echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ',')."\t";
                        echo "\t\n";

                        echo  'Total ' . $thisType."\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo number_format($typeDebitAmount, '2', '.', ',')."\t";
                        echo number_format($typeCreditAmount, '2', '.', ',')."\t";
                        echo number_format(($typeDebitAmount - $typeCreditAmount), '2', '.', ',')."\t";
                        echo "\t\n";


//                                                    $mainDebitAmount += $typeDebitAmount;
//                                                    $mainCreditAmount += $typeCreditAmount;
//                                                    $typeDebitAmount += $nameDebitAmount;
//                                                    $typeCreditAmount += $nameCreditAmount;
//
                        $nameDebitAmount = $nameCreditAmount = 0;
                        $typeDebitAmount = $typeCreditAmount = 0;
//                                                    $thisName = $accName;
                        // for new type
                        $balance = $accTypeAmnt;
                        $balance += $debit;
                        $balance -= $credit;

//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;

                        $thisType = $accType;
                        $thisName = $accName;

                        echo  '  ' . $accName."\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo "\t";
                        echo number_format(($accTypeAmnt), '2', '.', ',')."\t";
                        echo "\t\n";


                        $balance = $accTypeAmnt;  // $t_data->other2;
                        $balance += $debit;  // $t_data->Debit;
                        $balance -= $credit; // $t_data->credit;

                        $nameDebitAmount += $debit;
                        $nameCreditAmount += $credit;


                        echo '    ' . $type."\t";
                        echo $date."\t";
                        echo $serialNo."\t";
                        echo $name."\t";
                        echo number_format($debit, '2', '.', ',')."\t";
                        echo number_format($credit, '2', '.', ',')."\t";
                        echo number_format(($balance), '2', '.', ',')."\t";
                        echo "\t\n";


//                                                    $balance = $accTypeAmnt;  // $t_data->other2;
//                                                    $balance += $debit;  // $t_data->Debit;
//                                                    $balance -= $credit; // $t_data->credit;
//
//                                                    $nameDebitAmount += $debit;
//                                                    $nameCreditAmount += $credit;
                    }
                }

                if ($i == $count) { // if last row
                    $typeDebitAmount += $nameDebitAmount;
                    $typeCreditAmount += $nameCreditAmount;

                    $mainDebitAmount += $typeDebitAmount;
                    $mainCreditAmount += $typeCreditAmount;


                    echo '  Total ' . $thisName."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo number_format($nameDebitAmount, '2', '.', ',')."\t";
                    echo number_format($nameCreditAmount, '2', '.', ',')."\t";
                    echo number_format(($nameDebitAmount - $nameCreditAmount), '2', '.', ',')."\t";
                    echo "\t\n";

                    echo 'Total ' . $thisType."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo number_format($typeDebitAmount, '2', '.', ',')."\t";
                    echo number_format($typeCreditAmount, '2', '.', ',')."\t";
                    echo number_format(($typeDebitAmount - $typeCreditAmount), '2', '.', ',')."\t";
                    echo "\t\n";


                    echo 'Final Total ' ."\t";
                    echo "\t";
                    echo "\t";
                    echo "\t";
                    echo number_format($mainDebitAmount, '2', '.', ',')."\t";
                    echo number_format($mainCreditAmount, '2', '.', ',')."\t";
                    echo number_format(($mainDebitAmount - $mainCreditAmount), '2', '.', ',')."\t";
                    echo "\t\n";


                }
            } // end of foreach
        }
    }
    
}