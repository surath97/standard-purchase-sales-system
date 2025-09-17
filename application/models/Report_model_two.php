<?php

//JE

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Kapilka Kusumsiri
 * Date : 2015-03-11  main_test
 */

class Report_model_two extends MY_Model {

    public function __construct() {
        parent::__construct();
          $this->from = $this->superFrom;
            $this->to = date('Y-m-d');
    }

//  -----------------------------------  stockOnline report ------------------------------
    //  ----------------------------------- venderBalanceSummary report ------------------------------
   
    public function loadAccountCmb() {
    //    exit('model');
        $name = '';
        $result = $this->db->query("SELECT ca.`subName`,ca.`subName2`, ce.`homecurancy`, ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountType`='Account Payable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC");
        
        $count = $result->num_rows();
        $query = $result->result();
        $arrSubItem = array();
        if (!empty($result)) {
            for ($i = 0; $i < $count; $i++) {
                $accName = $query[$i]->accountName;
                $sb2 = $query[$i]->subName2;
                $space = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                $totspaces = '&nbsp;';
                $item = str_replace(':', '', substr($sb2, strrpos($sb2, ':')));
                $NumSpace = substr_count($sb2, ':');

                while ($NumSpace > 0) {
                    $totspaces .=$space;
                    $NumSpace--;
                }
                $name = $totspaces . $item;

                $arrSubItem[$i]['value'] = $accName;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();     
        return $arrSubItem;
    }
    
    public function get_venderBalanceSummary() {
        $from = $this->input->post('from');
       // echo $from;
        $to = $this->input->post('to');
        $venderName = $this->input->post('vender');
   //     echo $venderName;
        $accountTyp = $this->input->post('cmbAccount');
        if (empty($venderName)) {
            $venderName = 'All';
            
        }
        if (empty($accountTyp)) {
            $accountTyp = 'All';
        }
        if (empty($from)) {
            $from = $this->from;
          //  echo $from; 
        }
        if (empty($to)) {
            $to = date('Y-m-d');
        }
        
        //edit
        $string = "SELECT `cusName`, SUM(`Amount`) AS `Amount`,`Site` AS `site` FROM `vendordetails2` WHERE";
        if ($venderName != 'All') {
            $string .= " `cusName`= '" . $venderName . "' AND ";
        }
        if ($accountTyp != 'All') {
            $string .= " `account_Name`= '" . $accountTyp . "' AND ";
        }
        $string .= "`date`>='$from' AND `date`<= '$to' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";
       
      //  echo $string;
        //*****************
        
        // original query.................
        
       // $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount`,`Site` AS `site` FROM vendordetails WHERE `date` BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

        // original query.................
        
        
        
        
      //  $result = $this->db->query($Query)->result();
        $result = $this->db->query($string)->result();
//        echo $result[0]->typ;
        return $result;

//        echo '<pre>';
//        print_r($result);
//        exit();
    }
    
    function create_excel_venderBalanceSummary_report($table_data, $title) {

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

        $this->excel->getActiveSheet()->getStyle('A3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('A3:B3');

//            $title = 'ProfitAndLost Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(35);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->getStyle('A5:B7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:B7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:B5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Accounts');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
        $total_amount = 0;

        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->cusName);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($t_data->Amount, '2', '.', ','));
                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                $cell_no ++;
            } // end of for loop 


            $cell_no += 2;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray6); // ALIGN LEFT
        }
        //  PANDL


        $this->excel->getActiveSheet()->setTitle('Vender Balance Summary');
        $filename = 'Vendor Balance Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

//  -----------------------------------  end of venderBalanceSummary report ------------------------------
    //--------------------------------------- CUSTOMER STATEMENT REPORT ----------------------------------------

    public function get_CustomerStatement() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $rowCount = $this->input->post('cuscount');
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
//         echo $customer;
        if ($customer == "" OR $customer == NULL) {
            $customer = 'All';
        }
//        echo $customer;
        if ($class == ("" | NULL)) {
            $class = 'All';
        }

        if ($site == ("" | NULL)) {
            $site = 'All';
        }



        $string = "SELECT * FROM customerdetails WHERE ";
//        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

        if ($customer != "All") {
            if ($customer == "multiple") {
                for ($i = 0; $i < $rowCount; $i++) {
                    if ($this->input->post("multic" . $i) != "") {
                        $multicus = $this->db->escape($this->input->post("multic" . $i));
                        $string .= " cusName= " . $multicus . " OR ";
                    }
                }
                $string .= " cusName= '' AND ";
            } else {

                $string .= " cusName= '" . $customer . "' AND ";
            }
        }
        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
        }
        if ($site != "All") {
            $string .= " Site = '" . $site . "' AND ";
        }

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `cusName`, `date`, `Order`, `serialNo` ";
        if ($site == "All") {$site="";}
        if ($class == "All") {$class="";}
        if ($customer == "All") {$customer="";}

        $string =   "CALL AR_Aging(".$this->db->escape($from).",".$this->db->escape($to).",".$this->db->escape($site).",".$this->db->escape($class).",".$this->db->escape($customer).",'');";
        $result = $this->db->query($string)->result();

        $this->db->free_db_resource();

        return $result;
    }

//  ----------------------------------- venderBalanceDetails report ------------------------------
    public function get_venderBalanceDetails() {

//        exit('sdsdf');
//        $date = $this->input->post('date');
//
//        if ($date == ("" | NULL)) {
//            $date = date('Y-m-d');
//        } 

        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $venderName = $this->input->post('vender');
   //     echo $venderName;
        $accountTyp = $this->input->post('cmbAccount');
        if (empty($venderName)) {
            $venderName = 'All';
            
        }
        if (empty($accountTyp)) {
            $accountTyp = 'All';
        }
//echo $from.'<br>'.$to;
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
//        //edit
        $string = "SELECT * FROM vendordetails2 WHERE";
        if ($venderName != 'All') {
            $string .= " `cusName`= '" . $venderName . "' AND ";
        }
        if ($accountTyp != 'All') {
            $string .= " `account_Name`= '" . $accountTyp . "' AND ";
        }
       // $string .= "`date`>='$from' AND `date`<= '$to' ORDER BY `cusName`, `date`, `Order`, `serialNo`";
        $string .= "`date`>='$from' AND `date`<= '$to' ORDER BY `cusName`, `date`, `Order`, `serialNo`";
       
//      //  echo $string;
//        //*****************
// original code************************
//        $Query = "SELECT * FROM vendordetails2 WHERE `date` BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `cusName`, `date`, `Order`, `serialNo`";
//
//        $result = $this->db->query($Query)->result();
// *************************************
//        echo $result[0]->typ;
        
        $result = $this->db->query($string)->result();
        return $result;

        echo '<pre>';
        print_r($result);
        exit();
    }

    public function get_openingbalance() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
//echo $from.'<br>'.$to;
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }

        $Query = "SELECT SUM(Amount) AS Total,cusName FROM vendordetails WHERE `date` > '$from' AND `date` < '$from'  GROUP BY cusName ORDER BY `cusName`, `date`, `Order`, `serialNo`";

        $result = $this->db->query($Query)->result();
//        echo $result[0]->typ;
        return $result;

//        echo '<pre>';
//        print_r($result);
//        exit();
    }
    public function get_openingbalance_test2() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $venderName = $this->input->post('vender');
        $accountTyp = $this->input->post('cmbAccount');
//echo $from.'<br>'.$to;
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (empty($venderName)) {
            $venderName = 'All';   
        }
        if (empty($accountTyp)) {
            $accountTyp = 'All';
        }
        //edit
        $string = "SELECT SUM(Amount) AS Total,cusName,account_Name FROM vendordetails2 WHERE ";
        if ($venderName != 'All') {
            $string .= " `cusName`= '" . $venderName . "' AND ";
        }
        if ($accountTyp != 'All') {
            $string .= " `account_Name`= '" . $accountTyp . "' AND ";
        }
        $string .= " `date` > '$from' AND `date` < '" . $from . "' GROUP BY cusName ORDER BY `cusName`, `date`, `Order`, `serialNo`";
       

      //  $Query = "SELECT SUM(Amount) AS Total,cusName FROM vendordetails WHERE `date` > '$from' AND `date` < '$from'  GROUP BY cusName ORDER BY `cusName`, `date`, `Order`, `serialNo`";

        $result = $this->db->query($string)->result();
//        echo $result[0]->typ;
        
        return $result;
        
//        echo '<pre>';
//        print_r($result);
//        exit();
    }
    public function get_openingbalance_test() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $venderName = $this->input->post('vender');
        $accountTyp = $this->input->post('cmbAccount');
//echo $from.'<br>'.$to;
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (empty($venderName)) {
            $venderName = 'All';   
        }
        if (empty($accountTyp)) {
            $accountTyp = 'All';
        }
        //edit
        $string = "SELECT `cusName`, SUM(`Amount`) AS `Amount`,`Site` AS `site` FROM `vendordetails2` WHERE";
        if ($venderName != 'All') {
            $string .= " `cusName`= '" . $venderName . "' AND ";
        }
        if ($accountTyp != 'All') {
            $string .= " `account_Name`= '" . $accountTyp . "' AND ";
        }
        $string .= "`date`<= '$to' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";
       
       // echo $string;
      //  $Query = "SELECT SUM(Amount) AS Total,cusName FROM vendordetails WHERE `date` > '$from' AND `date` < '$from'  GROUP BY cusName ORDER BY `cusName`, `date`, `Order`, `serialNo`";

        $result = $this->db->query($string)->result();
//        echo $result[0]->typ;
        return $result;

//        echo '<pre>';
//        print_r($result);
//        exit();
    }

    public function get_openingbalanceCustomer() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
//echo $from.'<br>'.$to;
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }

        $Query = "SELECT SUM(Amount) AS Total,cusName FROM customerdetails WHERE `date` > '$from' AND `date` < '$from'  GROUP BY cusName ORDER BY `cusName`, `date`, `Order`, `serialNo`";

        $result = $this->db->query($Query)->result();
//        echo $result[0]->typ;
        return $result;
//
//        echo '<pre>';
//        print_r($result);
//        exit();
    }

    function create_excel_venderBalanceDetails_report($table_data, $title, $opening_balance) {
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

        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');

        $this->excel->getActiveSheet()->getStyle('A5:H7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:H7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:H5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Vender');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->cusName;

                
                
                
                
                if ($i == 1) {  // Only For the First Row  
                    $currentob = 0;
                    foreach ($opening_balance as $ob) {
                        if (strtolower($type) == strtolower($ob->cusName)) {

                            $currentob = $ob->Total;
                        }
                    }
                    $total_balance+=$currentob;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
//                    $this->excel->getActiveSheet()->getStyle('H' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);

                    $cell_no++;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($currentob, 2, '.', ','));
                }// end of first row
                // for other rows
                $previousType = $table_data[($i - 2)]->cusName;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    $total_balance += $t_data->Amount;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Category);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->serialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->Amount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->Amount;

                    $cell_no = $cell_no + 2;
                    $currentob = 0;
                    foreach ($opening_balance as $ob) {
                        if (strtolower($type) == strtolower($ob->cusName)) {
                           // $ob->cusName = "";
                            $currentob = $ob->Total;
                        }
                    }
                    $total_balance+=$currentob;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($currentob, 2, '.', ','));

                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Category);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->serialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->Amount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;



            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $type);
            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Vender Balance detail');
        $filename = 'Vender Balance detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of venderBalanceDetails report ------------------------------
    //  -----------------------------------  balance sheet report ------------------------------
    public function get_balanceSheet() {

        $date = $this->input->post('date');

        if ($date == ("" | NULL)) {
            $date = date('Y-m-d');
        }


        $Query = "SELECT accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',accountName AS accountName ,(SUM(Debit) -SUM(credit)) AS other1,
                                                  CASE 
                                                    WHEN  accounttype ='Stock' THEN '1' -- non Curent Aset
                                                    WHEN  accounttype ='Fixed Asset' THEN '1' -- non Curent Aset 
                                                    WHEN  accounttype ='Other Current Asset' THEN '2'-- Curent Aset
                                                    WHEN  accounttype ='Account Receivable' THEN '2.1' -- Curent Aset
                                                    WHEN  accounttype ='Bank' THEN '2.2' -- Curent Aset
                                                    WHEN  accounttype ='Equity' THEN '3' -- Equity 
                                                    WHEN  accounttype ='Long Term Liability' THEN '4'  -- non current Liabilty 
                                                    WHEN  accounttype ='Other Current Liability' THEN '5' --  current Liabilty 
                                                    WHEN  accounttype ='Account Payable' THEN '5' --  current Liabilty 
                                                  END AS `other2`,
                                                  
                                                  
                                                  CASE 
                                                    WHEN  accounttype ='Stock' THEN 'non Curent Aset '
                                                    WHEN  accounttype ='Fixed Asset' THEN 'non Curent Aset '
                                                    WHEN  accounttype ='Other Current Asset' THEN 'Other Current Asset'
                                                    WHEN  accounttype ='Account Receivable' THEN 'Other Current Asset'
                                                    WHEN  accounttype ='Bank' THEN 'Other Current Asset'
                                                    WHEN  accounttype ='Equity' THEN 'Equity'
                                                    WHEN  accounttype ='Long Term Liability' THEN 'non current Liabilty' 
                                                    WHEN  accounttype ='Other Current Liability' THEN 'current Liabilty'
                                                    WHEN  accounttype ='Account Payable' THEN 'current Liabilty'
                                                    END AS  other3
                                                  
				                    FROM`accounttransaction` 
				                    WHERE (accountType != 'Income' AND accountType != 'Cost of Goods Sold' 
                                                                                 AND accountType != 'Other Income'                                                                                 			                    
				                                                 AND accountType != 'Other Expense'   
				                                                 AND accountType != 'Expencse' ) AND accountType !='Stock' AND ( `date` <= '" . $date . "') 
				                                                 
				                                   GROUP BY `accountType` , `accountName`
                                                    HAVING other1 != '0'
                                                   ORDER BY   other2,accountType,number ASC ";

//        $Query = "SELECT accountName AS accountName ,accountType AS accounttype,(SUM(Debit) -SUM(credit)) AS other1
//				                    FROM`accounttransaction` 
//				                    where date <='" . $date . "'
//				                    GROUP BY `accountType` , `accountName`   HAVING  other1 != 0";

        $result = $this->db->query($Query)->result();
//        echo $result[0]->typ;
        return $result;
        echo '<pre>';
        print_r($result);
        exit();
    }

    public function get_retainingEarnings() {
        $query = "(SELECT CONCAT(YEAR(CURDATE()),'-', MONTH(STR_TO_DATE(`month`,'%M')),'-01') AS `Month` FROM company)";
        $result = $this->db->query($query)->result();

        $date = $result[0]->Month;

        $query_two = "SELECT (SUM(Debit) -SUM(credit)) AS other1, CASE 
                                             WHEN  accounttype ='Income' THEN '1'
                                             WHEN  accounttype ='Cost of Goods Sold' THEN '2'
                                             WHEN  accounttype ='Other Income' THEN '1'
                                             WHEN  accounttype ='Expencse' THEN '2'
                                             WHEN  accounttype ='Other Expense' THEN '2'
                                                  END AS `other2`
                                                 
				                    FROM`accounttransaction` 
				                    WHERE  ( accountType = 'Income' OR accountType = 'Cost of Goods Sold' 
                                                                                 OR accountType = 'Expencse'
                                                                                 OR accountType = 'Other Income'                                                                                 			                    
				                                                 OR accountType = 'Other Expense') AND `date` < " . $date . "
				                                                 
				                    GROUP BY `accountType` , `accountName`";
        $result_two = $this->db->query($query_two)->result();

//        echo $result[0]->Month.'<pre>';
//        print_r($result_two);
//        exit();

        if (!empty($result_two)) {
            $profitAndLostValue = 0;
            $total_returningEarnings = 0;
            foreach ($result_two as $res) {
                $profitAndLostValue = $res->other1;
                if ($res->other2 == '1') {
                    $profitAndLostValue = $profitAndLostValue * (-1);

                    $total_returningEarnings += $profitAndLostValue;
                } else {
                    $total_returningEarnings -= $profitAndLostValue;
                }
            }
            return $total_returningEarnings;
        } else {
            return 0;
        }
    }

    public function get_netIncome() {
        $query = "(SELECT CONCAT(YEAR(CURDATE()),'-', MONTH(STR_TO_DATE(`month`,'%M')),'-01') AS `Month` FROM company)";
        $result = $this->db->query($query)->result();

        $date = $result[0]->Month;

        $query_two = "SELECT (SUM(Debit) -SUM(credit)) AS other1, CASE 
                                             WHEN  accounttype ='Income' THEN '1'
                                             WHEN  accounttype ='Cost of Goods Sold' THEN '2'
                                             WHEN  accounttype ='Other Income' THEN '1'
                                             WHEN  accounttype ='Expencse' THEN '2'
                                             WHEN  accounttype ='Other Expense' THEN '2'
                                                  END AS `other2`
                                                 
				                    FROM`accounttransaction` 
				                    WHERE  (accountType = 'Income' OR accountType = 'Cost of Goods Sold' 
                                                                                 OR accountType = 'Expencse'
                                                                                 OR accountType = 'Other Income'                                                                                 			                    
				                                                 OR accountType = 'Other Expense')    AND `date` >= " . $date . "
				                                                 
				                    GROUP BY `accountType` , `accountName`";
        $result_two = $this->db->query($query_two)->result();
//        echo $result[0]->Month.'<pre>';
//        print_r($result_two);
//        exit();

        if (!empty($result_two)) {
            $profitAndLostValue = 0;
            $total_net_income = 0;
            foreach ($result_two as $res) {
                $profitAndLostValue = $res->other1;
                if ($res->other2 == '1') {
                    $profitAndLostValue = $profitAndLostValue * (-1);

                    $total_net_income += $profitAndLostValue;
                } else {
                    $total_net_income -= $profitAndLostValue;
                }
            }
            return $total_net_income;
        } else {
            return 0;
        }
    }

    function create_excel_balanceSheet_report($table_data, $title, $net_income, $retaining_earnings) {

//        $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            } 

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


        $this->excel->getActiveSheet()->getStyle('A3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('A3:B3');

//            $title = 'ProfitAndLost Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(35);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
//        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
//        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(35);
//        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(35);
//        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
//        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
//            $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(30);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
//        $this->excel->getActiveSheet()->mergeCells('C5:C7');
//        $this->excel->getActiveSheet()->mergeCells('D5:D7');
//        $this->excel->getActiveSheet()->mergeCells('E5:E7');
//        $this->excel->getActiveSheet()->mergeCells('F5:F7');
//        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray6);
        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray1);
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray12);
        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray14);
        //        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray102);
        $this->excel->getActiveSheet()->getStyle('A5:B7')->applyFromArray($styleArray12);
//        $this->excel->getActiveSheet()->getStyle('A6:C6')->applyFromArray($styleArray12);
//        $this->excel->getActiveSheet()->getStyle('A7:C7')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->getStyle('A5:B7')->applyFromArray($styleArray);
//        $this->excel->getActiveSheet()->getStyle('A6:C6')->applyFromArray($styleArray);
//        $this->excel->getActiveSheet()->getStyle('A7:C7')->applyFromArray($styleArray);
//            $prestasi->setCellValue('A' . $cell_no, 'Employee ID');

        $this->excel->getActiveSheet()->getStyle('A5:B5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Accounts');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
//            $prestasi->setCellValue('C' . $cell_no, 'Basic Salary');
//        $this->excel->getActiveSheet()->setCellValue('C5', 'Credit');
//            $prestasi->setCellValue('D' . $cell_no, 'ETF'); 
        //  PANDL
        $i = 0;
        $subNameLastAmount = 0;
        $subNameFirstAmount = 0;
        $typeAmount = 0;

        $total_other_current_assets = 0;
        $total_accounts_receviable = 0;
        $total_bank = 0;
        $total_accounts_payable = 0;
        $total_equity = 0;
        $total_other_current_liabality = 0;
        $total_assets = 0;

//        $netProfit = 0;
//        $grossProfit = 0;
//        $otheIncomeAmount = 0;
//        $otheExpenceAmount = 0;

        $type = '';
        $previousType = '';
        $SubNameFirst = '';
        $subNameLast = '';
        $count = count($table_data);

        $cell_no = 7;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $subNameLastAmount = $t_data->other1;
                $type = $t_data->accounttype;
                $SubNameFirst = $t_data->Sub1;
                $subNameLast = $t_data->accountName;

                if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability") {
                    // to get real Value Its Mines  Making Plus Value 
                    $subNameLastAmount = $subNameLastAmount * -1;
                }
                if ($i == 1) {  // Only For the First Row 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no)->getFont()->setBold(true);
                }// end of first row
                // for other rows
                $previousType = $table_data[($i - 2)]->accounttype;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                        $cell_no += 1;
                        $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      ' . $subNameLast);
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($subNameLastAmount, '2', '.', ','));
                    } else {   //  if it has a second subname                                                    
                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                            $cell_no += 1;
                            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      ' . $SubNameFirst);
                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no)->getFont()->setBold(true);
                        }
                        $cell_no += 1;
                        $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '            ' . $subNameLast);
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($subNameLastAmount, '2', '.', ','));


                        $subNameFirstAmount += $subNameLastAmount;

                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {

                            $cell_no += 1;
                            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      ' . 'Total ' . $SubNameFirst);
                            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($subNameFirstAmount, '2', '.', ','));
                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

                            $subNameFirstAmount = 0;
                        }
                    }
                    $typeAmount += $subNameLastAmount;
                } else { // if new type 
                    if (($previousType == "Equity")) {
                        $typeAmount += $net_income - $retaining_earnings;

                        $cell_no += 1;
                        $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      ' . 'Net Income ');
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($net_income, '2', '.', ','));

                        $cell_no += 1;
                        $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      ' . 'Retaining Earnings');
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($retaining_earnings, '2', '.', ','));
                    }
                    $cell_no += 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($typeAmount, '2', '.', ','));
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

                    if ($previousType == 'Other Current Asset') {
                        $total_other_current_assets = $typeAmount;
                    }
                    if ($previousType == 'Account Receivable') {
                        $total_accounts_receviable = $typeAmount;
                    }
                    if ($previousType == 'Bank') {
                        $total_bank = $typeAmount;
                    }
                    if ($previousType == 'Equity') {
                        $total_equity = $typeAmount;
//                        $total_equity = $typeAmount + $net_income - $retaining_earnings;
                    }
                    if ($previousType == 'Account Payable') {
                        $total_accounts_payable = $typeAmount;
                    }
                    if ($previousType == 'Other Current Liability') {
                        $total_other_current_liabality = $typeAmount;
                    }
                    $typeAmount = 0;

                    if (($previousType == "Other Current Asset" && $type == "Equity") || ($previousType == "Account Receivable" && $type == "Equity") || ($previousType == "Bank" && $type == "Equity") || ($previousType == "Other Current Asset" && $type == "Account Payable") || ($previousType == "Account Receivable" && $type == "Account Payable") || ($previousType == "Bank" && $type == "Account Payable") || ($previousType == "Other Current Asset" && $type == "Other Current Liability") || ($previousType == "Account Receivable" && $type == "Other Current Liabilitye") || ($previousType == "Bank" && $type == "Other Current Liability")) {

                        $total_assets = $total_other_current_assets + $total_accounts_receviable + $total_bank;

                        $cell_no += 2;
                        $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total Assests');
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($total_assets, '2', '.', ','));
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                        $cell_no += 1;
                    }

                    $cell_no += 2;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

                    if ($SubNameFirst == $subNameLast) { // if only it has subNameOne
                        $cell_no += 1;
                        $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      ' . $subNameLast);
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($subNameLastAmount, '2', '.', ','));
                    } else {   //  if it has a second subname
                        if ($table_data[($i - 2)]->Sub1 != $SubNameFirst) {
                            $cell_no += 1;
                            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '      ' . $SubNameFirst);
                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                        }
                        $cell_no += 1;
                        $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '            ' . $subNameLast);
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($subNameLastAmount, '2', '.', ','));

                        $subNameFirstAmount += $subNameLastAmount;

                        if (($count == $i) || ($table_data[($i)]->Sub1 != $SubNameFirst)) {
                            $cell_no += 1;
                            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $SubNameFirst);
                            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($subNameFirstAmount, '2', '.', ','));
                            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

                            $subNameFirstAmount = 0;
                        }
                    }
                    $typeAmount += $subNameLastAmount;

                    continue;
                }
            } // end of for loop 

            if ($type == 'Other Current Asset') {
                $total_other_current_assets = $typeAmount;
            }
            if ($type == 'Account Receivable') {
                $total_accounts_receviable = $typeAmount;
            }
            if ($type == 'Bank') {
                $total_bank = $typeAmount;
            }
            if ($type == 'Equity') {
                $total_equity = $typeAmount;
//                $total_equity = $typeAmount + $net_income - $retaining_earnings;
            }
            if ($type == 'Account Payable') {
                $total_accounts_payable = $typeAmount;
            }
            if ($type == 'Other Current Liability') {
                $total_other_current_liabality = $typeAmount;
            }

            $total_equivity_and_liability = $total_equity + $total_accounts_payable + $total_other_current_liabality;


            $cell_no += 1;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $type);
            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($typeAmount, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

            $cell_no += 2;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total Equity and Liability');
            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($total_equivity_and_liability, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray6); // ALIGN LEFT
        }
        //  PANDL
        $filename = 'Balance Sheet .xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

//  -----------------------------------  end of Balance Sheet report ------------------------------
    //  ----------------------------------- openInvoice report ------------------------------
    public function get_openInvoice() {

//        exit('sdsdf');
//        $date = $this->input->post('date');
//
//        if ($date == ("" | NULL)) {
//            $date = date('Y-m-d');
//        } 

        $from = $this->input->post('from');
        $to = $this->input->post('to');
//echo $from.'<br>'.$to;
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }

//        $Query =  "SELECT * FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' ORDER BY `cusName`, `date`, `Order`, `serialNo`";
//        $Query = "CALL AR_AGING_DETAILS_NEW_2('" . $from . "','" . $to . "')";
        $Query = "CALL AR_AGING_DETAILS_NEW_2_orderby_Customer('" . $from . "','" . $to . "')"; // order bu customer coment by dilan 2016-04-06

        $result = $this->db->query($Query)->result();
        $this->db->free_db_resource();
//        echo $result[0]->typ;
        return $result;

        echo '<pre>';
        print_r($result);
        exit();
    }

    function get_invoice_ob() {
//         $from = $this->input->post('from');
        $to = $this->input->post('from');
//echo $from.'<br>'.$to;

        $from = $this->from;

        if ($to == "" OR $to == NULL) {
            $to = date('Y-m-d');
        }

        $Query = "CALL OPEN_INVOICE_OPEN_BALANCE('" . $from . "','" . $to . "')";

        $result = $this->db->query($Query)->result();
        $this->db->free_db_resource();
//        
//        $newOptions = array();
//        foreach ($result as $option) {
//          $brand = $option['brand'];
//          $code = $option['code'];
//          $name = $option['name'];
//
//          $newOptions[$brand][$code] = $name;
//        }
    }

    function create_excel_openInvoice_report($table_data, $title) {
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

        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');

        $this->excel->getActiveSheet()->getStyle('A5:H7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:H7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:H5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Customer');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->CustomerName;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                $previousType = $table_data[($i - 2)]->CustomerName;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    $total_balance += $t_data->TotalAmount;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->TotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->TotalAmount;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->TotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;



            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Open Invoices');
        $filename = 'Open Invoices.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

//  -----------------------------------  end of openInvoice report ------------------------------
    //  ----------------------------------- customerBalanceSummary report ------------------------------

    public function load_customers() {
        $query = "SELECT cusName FROM vender1 WHERE cusName !='' ORDER BY cusName ";
        $result = $this->db->query($query)->result();
//        echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
        return $result;
    }

    public function load_classes() {
        $query = "SELECT `className` FROM classlist WHERE `className` !='' ORDER BY `className` ";
        $result = $this->db->query($query)->result();
        //        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    public function load_sites() {
        $query = "SELECT `siteName` FROM site WHERE `siteName` !='' ORDER BY `siteName` ";
        $result = $this->db->query($query)->result();
        //        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    public function get_customerBalanceSummary() {

//        exit('sdsdf');
//        $date = $this->input->post('date');
//
//        if ($date == ("" | NULL)) {
//            $date = date('Y-m-d');
//        } 

        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $pd = $this->input->post("pd");
//echo $from.'<br>'.$to;
//echo $customer.'<br>'.$class;
//echo $customer.'<br>'.$site;
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }

        if ($customer == "" OR $customer == NULL) {
            $customer = 'All';
        }
        if ($class == ("" || NULL)) {
            $class = 'All';
        }

        if ($site == ("" || NULL)) {
            $site = 'All';
        }

        if ($pd == 1) {
            $string = "SELECT cusName, SUM(`Amount`) AS Amount FROM customerdetails_withPD WHERE ";
//        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

            if ($customer != "All") {
                $string .= " cusName= '" . $customer . "' AND ";
            }
            if ($class != "All") {
                $string .= " Class = '" . $class . "' AND ";
            }
            if ($site != "All") {
                $string .= " Site = '" . $site . "' AND ";
            }

            $string .= " id!='' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
        } else {
            $string = "SELECT cusName, SUM(`Amount`) AS Amount FROM customerdetails_withoutPD WHERE ";
//        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

            if ($customer != "All") {
                $string .= " cusName= '" . $customer . "' AND ";
            }
            if ($class != "All") {
                $string .= " Class = '" . $class . "' AND ";
            }
            if ($site != "All") {
                $string .= " Site = '" . $site . "' AND ";
            }

            $string .= "id!='' AND date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
        }

//        echo $string;
        $result = $this->db->query($string)->result();

        return $result;
    }

    function create_excel_customerBalanceSummary_report($table_data, $title) {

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

        $this->excel->getActiveSheet()->getStyle('A3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('A3:B3');

//            $title = 'ProfitAndLost Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(35);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->getStyle('A5:B7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:B7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:B5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Accounts');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
        $total_amount = 0;

        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->cusName);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($t_data->Amount, '2', '.', ','));
                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                $cell_no ++;
            } // end of for loop 


            $cell_no += 2;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray6); // ALIGN LEFT
        }
        //  PANDL


        $this->excel->getActiveSheet()->setTitle('Customer Balance Summary');
        $filename = 'Customer Balance Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of customerBalanceSummary report ------------------------------
    //  ----------------------------------- customerBalanceDetails report ------------------------------
    public function get_customerBalanceDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $pd = $this->input->post('pd');


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
//         echo $customer;
        if ($customer == "" OR $customer == NULL) {
            $customer = 'All';
        }
//        echo $customer;
        if ($class == ("" | NULL)) {
            $class = 'All';
        }

        if ($site == ("" | NULL)) {
            $site = 'All';
        }
        if ($pd == 1) {
            $string = "SELECT * FROM customerdetails_withPD WHERE ";

            if ($customer != "All") {
                $string .= " cusName= '" . $customer . "' AND ";
            }
            if ($class != "All") {
                $string .= " Class = '" . $class . "' AND ";
            }
            if ($site != "All") {
                $string .= " Site = '" . $site . "' AND ";
            }

            $string .= " id!='' ORDER BY `date` ASC ";
        } else {
            $string = "SELECT * FROM customerdetails_withoutPD WHERE";


//        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

            if ($customer != "All") {
                $string .= " cusName= '" . $customer . "' AND ";
            }
            if ($class != "All") {
                $string .= " Class = '" . $class . "' AND ";
            }
            if ($site != "All") {
                $string .= " Site = '" . $site . "' AND "; //wen select the class get if select  the class this search the item
            }

            $string .= " id!='' AND date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `date` ASC ";
     // echo '<br>'. $string;
//        echo $string;
        }
        $result = $this->db->query($string)->result();
//        echo $result[0]->typ;
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_customerBalanceDetails_report($table_data, $title, $opening_balance) {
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

        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');

        $this->excel->getActiveSheet()->getStyle('A5:H7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:H7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:H5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Customer');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->cusName;

                if ($i == 1) {  // Only For the First Row  
                    $currentob = 0;
                    foreach ($opening_balance as $ob) {
                        if (strtolower($type) == strtolower($ob->cusName)) {
                            $ob->cusName = "";
                            $currentob = $ob->Total;
                        }
                    }
                    $total_balance+=$currentob;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $cell_no++;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($currentob, 2, '.', ','));
                }// end of first row
                // for other rows

                $previousType = $table_data[($i - 2)]->cusName;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    $total_balance += $t_data->Amount;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Category);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->serialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->Amount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->Amount;

                    $cell_no = $cell_no + 2;
                    $currentob = 0;
                    foreach ($opening_balance as $ob) {
                        if (strtolower($type) == strtolower($ob->cusName)) {
                            $ob->cusName = "";
                            $currentob = $ob->Total;
                        }
                    }
                    $total_balance+=$currentob;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($currentob, 2, '.', ','));
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Category);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->serialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->Amount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;



            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $type);
            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));

            foreach ($opening_balance as $ob) {
                $currentob = 0;
                if (!empty(strtolower($ob->cusName))) {
//                                                            $ob->cusName="";
                    $currentob = $ob->Total;
                    $total_amount +=$currentob;


                    $cell_no = $cell_no + 2;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $ob->cusName);
//            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($currentob, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($currentob, '2', '.', ','));
                }
            }
            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
//            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Customer Balance detail');
        $filename = 'Customer Balance detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of customerBalanceDetails report ------------------------------
    //  ----------------------------------- customerBalanceSummary report ------------------------------


    public function get_customerAgingSummary() {


        $from = $this->input->post('from');
        $customer = $this->input->post('customer');
        $to = $this->input->post('to');
//echo $customer.'<br>'.$to;
//exit();
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (!$customer || $customer=="All") {
            
             $string = "CALL phpAR_Summary('" . $from . "', '" . $to . "') ";
        }else{
             $string = "CALL phpAR_Summary_withcustomer('" . $from . "', '" . $to . "','" . $customer . "') ";
        }

       
//        $string = "CALL AR_AGING_SUMMARY_NEW_2('". $from."', '".$to."') ";
//        echo '<br>' ;
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
        $this->db->free_db_resource();

        /* echo "<pre>";
          print_r($result);
          echo "</pre>"; */
//        echo $result[0]->typ;
//        echo count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_customerAgingSummary_report($table_data, $title) {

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

        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');

        $this->excel->getActiveSheet()->getStyle('A5:G7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:G7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:G5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Current');
        $this->excel->getActiveSheet()->setCellValue('C5', '1-30');
        $this->excel->getActiveSheet()->setCellValue('D5', '31-60');
        $this->excel->getActiveSheet()->setCellValue('E5', '61-90');
        $this->excel->getActiveSheet()->setCellValue('F5', '>90');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Total');



        $this->excel->getActiveSheet()->setCellValue('A5', 'Accounts');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
        $total_amount = 0;

        $cell_no = 8;
        /*
          if (!empty($table_data)) {
          foreach ($table_data as $t_data) {
          $total_amount += $t_data->Amount;
          //                                                echo '$previousType='.($i-1).' '.$previousType;
          $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->cusName);
          $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($t_data->Amount, '2', '.', ','));
          $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
          $cell_no ++;
          } // end of for loop


          $cell_no += 2;
          $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
          $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($total_amount, '2', '.', ','));
          $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);

          $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN RIGHT
          $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray6); // ALIGN LEFT
          }
          //  PANDL

         */

        $i = 0;

        $tot_current = 0;
        $tot__1To30 = 0;
        $tot__31To60 = 0;
        $tot__61To90 = 0;
        $tot__gt90 = 0;
        $tot_total = 0;

        $count = count($table_data);

        if (!empty($table_data)) {


            for ($i = 0; $i < $count; $i++) {
                $current = 0;
                $_1To30 = 0;
                $_31To60 = 0;
                $_61To90 = 0;
                $_gt90 = 0;
                $total = 0;
                $customerName = $table_data[$i]->CustomerName;

//                                                echo $i .' - '.($i - 1) .' - '.$customerName.' - '.$table_data[($i - 1)]->CustomerName.'<br>';
                if ($i == 0 || $table_data[($i - 1)]->CustomerName != $table_data[$i]->CustomerName) {

//                                                    echo $i .' - '.($i - 1) .' - '.$customerName.' - '.$table_data[($i - 1)]->CustomerName.'<br>';
                    foreach ($table_data as $t_data) {
//                                                        echo $t_data->CustomerName;
                        if ($t_data->CustomerName == $customerName) {
//                                                          echo 'sdfsf '.$table_data[$i]->period.'<br>';
//                                                            $period = $table_data[$i]->period;
                            $period = $t_data->period;
//                                                            $finalTotalAmount = $t_data->finalTotalAmount;
//                                                            echo $finalTotalAmount;
//                                                            echo $period;

                            switch ($period) {

                                case 'Current':
                                    $current += $t_data->finalTotalAmount;
                                    break;
                                case '1 - 30':
                                    $_1To30 += $t_data->finalTotalAmount;
                                    break;
                                case '31 - 60':
                                    $_31To60 += $t_data->finalTotalAmount;
                                    break;
                                case '61 - 90':
//                                                                    print_r($t_data);
//                                                                    echo $period.' - '.$t_data->finalTotalAmount.'<br>';
                                    $_61To90 += $t_data->finalTotalAmount;
                                    break;
                                case '> 90':
                                    $_gt90 += $t_data->finalTotalAmount;
                                    break;
                            }
                        }
                    }
                    $total = $current + $_1To30 + $_31To60 + $_61To90 + $_gt90;

                    $tot_current += $current;
                    $tot__1To30 += $_1To30;
                    $tot__31To60 += $_31To60;
                    $tot__61To90 += $_61To90;
                    $tot__gt90 += $_gt90;
                    $tot_total += $total;


                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $customerName);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($current, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($_1To30, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($_31To60, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($_61To90, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($_gt90, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total, 2, '.', ','));
                    $cell_no ++;
                }
//                                                $i++;
            }

            $cell_no ++;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');
            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($tot_current, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($tot__1To30, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($tot__31To60, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($tot__61To90, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($tot__gt90, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($tot_total, 2, '.', ','));

            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Customer Aging Summary');
        $filename = 'Customer Aging Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of customerAgingSummary report ------------------------------
    //  ----------------------------------- AP Aging Summary report ------------------------------


    public function get_APAgingSummary() {


        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $venderName = $this->input->post('vender');
        $accountTyp = $this->input->post('cmbAccount');
//echo $from.'<br>'.$to;
//exit();
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if ($venderName=="All") {
            $venderName = '';   
        }
        if ($accountTyp=="All") {
            $accountTyp = '';   
        }
//        if (empty($venderName)) {
//            $venderName = '';   
//        }
//        if (empty($accountTyp)) {
//            $accountTyp = '';
//        }
        
        // *******************************
        // original Query ********************************************************
        $string = "CALL AP_AGING_SUMMARY2('" . $from . "', '" . $to . "','" . $venderName . "', '" . $accountTyp . "') ";
        // ***********************************************************************
     //    $string = "CALL PHP_AP_AGING_SUMMARY('" . $from . "', '" . $to ."') ";
//        $string = "CALL AP_AGING_SUMMARY_3('". $from."', '".$to."') ";
//        echo '<br>' ;
//        echo '<br>'. $string;

        $result = $this->db->query($string)->result();
        $this->db->free_db_resource();
//        echo $result[0]->typ;
//        echo count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_APAgingSummary_report($table_data, $title) {
//        exit('sdf');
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

        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');

        $this->excel->getActiveSheet()->getStyle('A5:G7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:G7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:G5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Current');
        $this->excel->getActiveSheet()->setCellValue('C5', '1-30');
        $this->excel->getActiveSheet()->setCellValue('D5', '31-60');
        $this->excel->getActiveSheet()->setCellValue('E5', '61-90');
        $this->excel->getActiveSheet()->setCellValue('F5', '>90');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Total');



        $this->excel->getActiveSheet()->setCellValue('A5', 'Accounts');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
        $total_amount = 0;

        $cell_no = 8;

        $i = 0;

        $tot_current = 0;
        $tot__1To30 = 0;
        $tot__31To60 = 0;
        $tot__61To90 = 0;
        $tot__gt90 = 0;
        $tot_total = 0;

        $count = count($table_data);

        if (!empty($table_data)) {


            for ($i = 0; $i < $count; $i++) {
                $current = 0;
                $_1To30 = 0;
                $_31To60 = 0;
                $_61To90 = 0;
                $_gt90 = 0;
                $total = 0;
                $VenderName = $table_data[$i]->VenderName;

//                                                echo $i .' - '.($i - 1) .' - '.$VenderName.' - '.$table_data[($i - 1)]->VenderName.'<br>';
                if ($i == 0 || $table_data[($i - 1)]->VenderName != $table_data[$i]->VenderName) {

//                                                    echo $i .' - '.($i - 1) .' - '.$VenderName.' - '.$table_data[($i - 1)]->VenderName.'<br>';
                    foreach ($table_data as $t_data) {
//                                                        echo $t_data->VenderName;
                        if ($t_data->VenderName == $VenderName) {
//                                                          echo 'sdfsf '.$table_data[$i]->period.'<br>';
//                                                            $period = $table_data[$i]->period;
                            $period = $t_data->period;
//                                                            $TotalAmount = $t_data->TotalAmount;
//                                                            echo $TotalAmount;
//                                                            echo $period;

                            switch ($period) {

                                case 'Current':
                                    $current += $t_data->TotalAmount;
                                    break;
                                case '1 - 30':
                                    $_1To30 += $t_data->TotalAmount;
                                    break;
                                case '31 - 60':
                                    $_31To60 += $t_data->TotalAmount;
                                    break;
                                case '61 - 90':
//                                                                    print_r($t_data);
//                                                                    echo $period.' - '.$t_data->TotalAmount.'<br>';
                                    $_61To90 += $t_data->TotalAmount;
                                    break;
                                case '> 90':
                                    $_gt90 += $t_data->TotalAmount;
                                    break;
                            }
                        }
                    }
                    $total = $current + $_1To30 + $_31To60 + $_61To90 + $_gt90;

                    $tot_current += $current;
                    $tot__1To30 += $_1To30;
                    $tot__31To60 += $_31To60;
                    $tot__61To90 += $_61To90;
                    $tot__gt90 += $_gt90;
                    $tot_total += $total;


                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $VenderName);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($current, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($_1To30, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($_31To60, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($_61To90, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($_gt90, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total, 2, '.', ','));
                    $cell_no ++;
                }
//                                                $i++;
            }

            $cell_no ++;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');
            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($tot_current, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($tot__1To30, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($tot__31To60, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($tot__61To90, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($tot__gt90, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($tot_total, 2, '.', ','));

            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('AP Aging Summary');
        $filename = 'AP Aging Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

//  -----------------------------------  end of AP Aging Summary report ------------------------------
//  ----------------------------------- APAgingDetails report ------------------------------
    public function get_APAgingDetails() {

//        exit('sdsdf');
//        $date = $this->input->post('date');
//
//        if ($date == ("" | NULL)) {
//            $date = date('Y-m-d');
//        } 

        $from = $this->input->post('from');
        $to = $this->input->post('to');
      //  $vendorName = $this->input->post('venName');
        $venderName = $this->input->post('vender');
        $accountTyp = $this->input->post('cmbAccount');
//echo $from.'<br>'.$to."<br>".$vendorName;
//exit();
        if ($from == ("" | NULL)) {
            $from = $this->from;
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if ($venderName=="All") {
            $venderName = '';   
        }
        if ($accountTyp=="All") {
            $accountTyp = '';   
        }

        $to2 = $to;

        $pd = 0;
        if ($from == "") {
            $from = $this->from;
        }

        if ($pd == '1') {
            $from = '0000-00-00';
        }

        if ($pd == '1') {
            $to = "2100-12-31";
        } else if ($to == "") {
            $to2 = date('Y-m-d');
            $to = date('Y-m-d');
        }

        $data['pd'] = $pd;
//        echo $from.'<br>'.$to."<br>".$to2."<br>".$vendorName;
//        exit();
//        original one***************************
//        if ($vendorName == NULL || $vendorName == " ") {
//            $Query = "CALL PHP_AP_AGING_DETAIL_PD('" . $from . "','" . $to . "','" . $to2 . "')";
////            echo 'here';
//        } else {
////            echo 'here2';
//            $Query = "CALL PHP_AP_AGING_DETAIL_PD_BY_VENDOR('" . $from . "','" . $to . "','" . $to2 . "','" . $vendorName . "')";
//        }
//        ****************************************
//        $Query = "CALL PHP_AP_AGING_DETAIL('" . $from . "','" . $to . "')";
//        $Query = "CALL AP_AGING_DETAIL_2('" . $from . "','" . $to . "')";
//        $Query = "SELECT * FROM vendordetails WHERE `date` BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `cusName`, `date`, `Order`, `serialNo`";
//        print_r($Query);
//        exit();
        
//        edited*************
        $string = "CALL AP_AGING_DETAIL_PD2('" . $from . "','" . $to . "','" . $to2 . "', '".$venderName . "', '" . $accountTyp . "') ";
//        *******************
       // echo $string;
        $result = $this->db->query($string)->result();
        $this->db->free_db_resource();
//        echo $result[0]->typ;
        return $result;
//        echo count($result);
//        echo '<br><pre>';
    }

    function create_excel_APAgingDetails_report($table_data, $title) {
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

        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');
        $this->excel->getActiveSheet()->mergeCells('J5:J7');

        $this->excel->getActiveSheet()->getStyle('A5:J7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:J7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:J5')->getFont()->setBold(true);
//        <th style="text-align: center" >Type</th>
//                                            <th style="text-align: center" >Date</th>
//                                            <th style="text-align: center" >Number</th>
//                                            <th style="text-align: center" >Site</th>
//                                            <th style="text-align: center" >Class</th>
//                                            <th style="text-align: center" >Name</th>
//                                            <th style="text-align: center" >Terms</th>
//                                            <th style="text-align: center" >Due Date</th>
//                                            <th style="text-align: center" >Aging</th>
//                                            <th style="text-align: center" >Open Balance</th>

        $this->excel->getActiveSheet()->setCellValue('A5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Terms');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Due Date');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Aging');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Open Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $period = '';
        $total_amount = 0;
        $total_balance = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $period = $t_data->period;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $period);
                }// end of first row
                // for other rows
                $previousPeriod = $table_data[($i - 2)]->period;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousPeriod == $period) || ($i == 1)) {
                    $total_balance += $t_data->TotalAmount;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->VenderName);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Terms);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->DueDate);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->Aging);
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($t_data->TotalAmount, 2, '.', ','));
                } else { // if new period 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousPeriod);
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->TotalAmount;

                    $cell_no = $cell_no + 2;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $period);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->VenderName);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Terms);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->DueDate);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->Aging);
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($t_data->TotalAmount, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;



            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $period);
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle(' AP Aging Details');
        $filename = 'AP Aging Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of APAgingDetails report ------------------------------    
}

// end of class

