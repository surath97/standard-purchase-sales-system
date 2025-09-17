<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Kapilka Kusumsiri
 * Date : 2015-03-11  
 */

//class Report_model_four extends CI_Model {
class Report_model_four extends MY_Model {

    public function __construct() {
        
        parent::__construct();
//        $this->load->library('excel');
    }
    public function load_customers() {
        $query = "SELECT cusName FROM vender1 WHERE cusName !='' ORDER BY cusName ";
        $result = $this->db->query($query)->result();
        return $result;
    }
    public function load_venders() {
        $query = "SELECT `venderName` FROM customerlist1 WHERE `venderName` !='' ORDER BY `venderName` ";
        $result = $this->db->query($query)->result();
        return $result;
    }


    public function load_item_type() {
        $query = "SELECT `catName` FROM item_cat WHERE `catName` !='' ORDER BY `catName` ";
        $result = $this->db->query($query)->result();
        return $result;
    }

    public function load_classes() {
        $query = "SELECT `className` FROM classlist WHERE `className` !='' ORDER BY `className` ";
        $result = $this->db->query($query)->result();
        return $result;
    }

    public function load_sites() {
        $query = "SELECT `siteName` FROM site WHERE `siteName` !='' ORDER BY `siteName` ";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    public function load_items() {
        $query = "SELECT `subName`, `subName2` FROM edititemlist1 ORDER BY   CASE   WHEN itemType='Service' THEN 1   WHEN itemType='Inventory Part' THEN 2  WHEN itemType='Non-Inventory Part' THEN 3 WHEN itemType='Other Charge' THEN 4 WHEN itemType='Subtotal' THEN 5 WHEN itemType='Discount' THEN 6 ELSE 7 END , SUBSTRING_INDEX(subName2 ,':',0) ASC,SUBSTRING_INDEX(subName2 ,':',1) ASC, SUBSTRING_INDEX(subName2 ,':',2) ASC, SUBSTRING_INDEX(subName2 ,':',3) ASC , SUBSTRING_INDEX(subName2 ,':',4) ASC, SUBSTRING_INDEX(subName2 ,':',5) ASC, SUBSTRING_INDEX(subName2 ,':',6) ASC, SUBSTRING_INDEX(subName2 ,':',7) ASC ";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }
    public function load_Inventoryitems() {
//        $query = "SELECT `subName`, `subName2` FROM edititemlist1 ORDER BY   CASE   WHEN itemType='Service' THEN 1   WHEN itemType='Inventory Part' THEN 2  WHEN itemType='Non-Inventory Part' THEN 3 WHEN itemType='Other Charge' THEN 4 WHEN itemType='Subtotal' THEN 5 WHEN itemType='Discount' THEN 6 ELSE 7 END , SUBSTRING_INDEX(subName2 ,':',0) ASC,SUBSTRING_INDEX(subName2 ,':',1) ASC, SUBSTRING_INDEX(subName2 ,':',2) ASC, SUBSTRING_INDEX(subName2 ,':',3) ASC , SUBSTRING_INDEX(subName2 ,':',4) ASC, SUBSTRING_INDEX(subName2 ,':',5) ASC, SUBSTRING_INDEX(subName2 ,':',6) ASC, SUBSTRING_INDEX(subName2 ,':',7) ASC ";
       $query ="SELECT 
  `subName`,
  `subName2` ,itemType,itemCat
FROM
  edititemlist1  WHERE itemType = 'Inventory Part' 
ORDER BY 
  CASE
    WHEN itemType = 'Service' 
    THEN 1 
    WHEN itemType = 'Inventory Part' 
    THEN 2 
    WHEN itemType = 'Non-Inventory Part' 
    THEN 3 
    WHEN itemType = 'Other Charge' 
    THEN 4 
    WHEN itemType = 'Subtotal' 
    THEN 5 
    WHEN itemType = 'Discount' 
    THEN 6 
    ELSE 7 
  END,
  SUBSTRING_INDEX(subName2, ':', 0) ASC,
  SUBSTRING_INDEX(subName2, ':', 1) ASC,
  SUBSTRING_INDEX(subName2, ':', 2) ASC,
  SUBSTRING_INDEX(subName2, ':', 3) ASC,
  SUBSTRING_INDEX(subName2, ':', 4) ASC,
  SUBSTRING_INDEX(subName2, ':', 5) ASC,
  SUBSTRING_INDEX(subName2, ':', 6) ASC,
  SUBSTRING_INDEX(subName2, ':', 7) ASC ";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    public function load_rep() {
        $query = "SELECT `cusInitial` FROM cusref WHERE `cusInitial` !='' ORDER BY `cusInitial`";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    
    public function load_vendor() {
        $query = "SELECT `venderName` FROM customerlist1 WHERE `venderName` !='' ORDER BY `venderName`";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    
    public function load_dates() {
        $query = "SELECT DATE_FORMAT(`date`,'%Y-%m-%d') AS `date` FROM `reconcileheader`";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    
    public function load_banks() {
        $query = "SELECT `accountName`,`subName2` FROM `chartaccount` WHERE `accountType`='Bank'";
//        $query = "SELECT `accountName` FROM `chartaccount` WHERE `accountType`='Bank'";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }

    
    
    //  ----------------------------------- purchaseByVendorSummary report ------------------------------
    public function get_purchaseByVendorSummary() {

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
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }

//echo $from.'<br>'.$to.'<br>';
//echo $customer.'<br>'.$class;
//echo $customer.'<br>'.$site;
//        $string = "SELECT cusName, SUM(`Amount`) AS Amount FROM customerdetails WHERE ";
        $string = "SELECT `Customer` AS cusName, SUM(`ItemTotalAmount`) AS `Amount` FROM purchase_reports WHERE ";
//        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
            if ( $site == "Unclassified"){
                $string .= " Class = '' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
            if ( $site == "Unclassified"){
                $string .= " site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }
        

//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
        
//        echo $this->db->get_compiled_select(); $this->db->_reset_select();
//        echo $this->db->last_query();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByVendorSummary_report($table_data, $title) {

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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Vendor');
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


        $this->excel->getActiveSheet()->setTitle('Purchase by Vendor Summary');
        $filename = 'Purchase by Vendor Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }
    //  -----------------------------------  end of purchaseByVendorSummary report ------------------------------
      
    
         
    //  ----------------------------------- purchaseByVendorDetails report ------------------------------
    public function get_purchaseByVendorDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM purchase_reports WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '".$customer ."' AND ";
        }
        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
//            if ( $class == "Unclassified"){
//                $string .= " Class = '' AND ";
//            } else {
//                $string .= " Class = '" . $class . "' AND ";
//            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `Customer`, `date`, `index`,  `OrderedSerial`";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByVendorDetails_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Vendor');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        $total_qty = 0;
        $final_total_qty = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->Customer;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->Customer;
                } else {
                    $previousType = '';
                }
                    
//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){
                    
                    $total_balance += $t_data->ItemTotalAmount;
                    $total_qty += $t_data->Qty;
                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->ItemTotalAmount;
                    
                    $final_total_qty += $total_qty;
                    $total_qty = 0;
                    $total_qty += $t_data->Qty;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;
            $final_total_qty += $total_qty;


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($final_total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Purchase by Vendor Summary');
        $filename = 'Purchase by Vendor Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of purchaseByVendorDetails report ------------------------------
    
    
    
    
         
    //  ----------------------------------- purchaseByItemSummary report ------------------------------
    public function get_purchaseByItemSummary(  ) {
//    public function get_purchaseByItemSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT `Type`,
	                                `id`,
	                                `SerialNo`,
	                                `OrderedSerial`,
	                                `Customer`,
	                                `Date`,
	                                `Memo`,
	                                `Class`,
	                                `Site`,
	                                `Rep`,
	                                SUM(`TotalAmount`) AS `TotalAmount`,
	                                `Item`,
	                                `ItemType`,
	                                SUM(`Qty`) AS `Qty`,
	                                SUM(`ItemTotalAmount`) AS `ItemTotalAmount`
                                 FROM purchase_reports WHERE ";

        if ($customer != "All") {
            $string .= " Item= '" . $customer . "' AND ";
        }
        if ($class != "All") {
                $string .= " Class = '" . $class . "' AND ";
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

//        $string .= " ItemType = '" . $itemType . "'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "GROUP BY `ItemType,Item`
//        $string .= " ItemType = 'Inventory Part'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
//        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
//                                ORDER BY 
//                                ItemType, SUBSTRING_INDEX(Item ,':',0) ASC,SUBSTRING_INDEX(Item ,':',1) ASC, SUBSTRING_INDEX(Item ,':',2) ASC, SUBSTRING_INDEX(Item ,':',3) ASC , SUBSTRING_INDEX(Item ,':',4) ASC, SUBSTRING_INDEX(Item ,':',5) ASC, SUBSTRING_INDEX(Item ,':',6) ASC, SUBSTRING_INDEX(Item ,':',7) ASC, 
//                                date,Customer, OrderedSerial";
        
        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
                                ORDER BY 
                                ItemType, SUBSTRING_INDEX(Item ,':',0) ASC,SUBSTRING_INDEX(Item ,':',1) ASC, SUBSTRING_INDEX(Item ,':',2) ASC, SUBSTRING_INDEX(Item ,':',3) ASC , SUBSTRING_INDEX(Item ,':',4) ASC, SUBSTRING_INDEX(Item ,':',5) ASC, SUBSTRING_INDEX(Item ,':',6) ASC, SUBSTRING_INDEX(Item ,':',7) ASC, 
                                date,Customer, OrderedSerial";
        
        
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByItemSummary_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->getStyle('A3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('A3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(40);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');

        $this->excel->getActiveSheet()->getStyle('A5:D7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:D7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:D5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Item Category');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Item');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        $total_qty = 0;
        $final_total_qty = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->ItemType;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->ItemType;
                } else {
                    $previousType = '';
                }
                    
//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){
                    
                    $total_balance += $t_data->ItemTotalAmount;
                    $total_qty += $t_data->Qty;
                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($t_data->ItemTotalAmount,'2','.',','));
                } else { // if new type 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($total_qty, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->ItemTotalAmount;
                    
                    $final_total_qty += $total_qty;
                    $total_qty = 0;
                    $total_qty += $t_data->Qty;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($t_data->ItemTotalAmount,'2','.',','));


                    continue;
                }
            } // end of for loop 
            $total_amount += $total_balance;
            $final_total_qty += $total_qty;


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':D' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($final_total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Purchase by Item Summary');
        $filename = 'Purchase by Item Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of purchaseByItemSummary report ------------------------------
    
    
    
    
         
    //  ----------------------------------- purchaseByItemDetails report ------------------------------
    public function get_purchaseByItemDetails(  ) {
//    public function get_purchaseByItemDetails( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM purchase_reports WHERE ";

        if ($customer != "All") {
            $string .= " Item= '" . $customer . "' AND ";
        }
        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
//            if ( $class == "Unclassified"){
//                $string .= " Class = 'Unclassified' AND ";
//            } else {
//                $string .= " Class = '" . $class . "' AND ";
//            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }
//      GROUP BY `ItemType`,`Item`
//        $string .= " ItemType = '" . $itemType . "'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "GROUP BY `ItemType,Item`
//        $string .= " ItemType = 'Inventory Part'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
//        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' 
//                                ORDER BY 
//                                ItemType, SUBSTRING_INDEX(Item ,':',0) ASC,SUBSTRING_INDEX(Item ,':',1) ASC, SUBSTRING_INDEX(Item ,':',2) ASC, SUBSTRING_INDEX(Item ,':',3) ASC , SUBSTRING_INDEX(Item ,':',4) ASC, SUBSTRING_INDEX(Item ,':',5) ASC, SUBSTRING_INDEX(Item ,':',6) ASC, SUBSTRING_INDEX(Item ,':',7) ASC, 
//                                `date`,`Customer`, `OrderedSerial`";
        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' 
                                ORDER BY 
                                ItemType, SUBSTRING_INDEX(Item ,':',0) ASC,SUBSTRING_INDEX(Item ,':',1) ASC, SUBSTRING_INDEX(Item ,':',2) ASC, SUBSTRING_INDEX(Item ,':',3) ASC , SUBSTRING_INDEX(Item ,':',4) ASC, SUBSTRING_INDEX(Item ,':',5) ASC, SUBSTRING_INDEX(Item ,':',6) ASC, SUBSTRING_INDEX(Item ,':',7) ASC, 
                                `date`,`Customer`, `OrderedSerial`";
        
//        echo '<br>'. $string;        exit();
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByItemDetails_report($table_data, $title) {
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
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);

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
        $this->excel->getActiveSheet()->mergeCells('K5:K7');

        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Item Category');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Item    ');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Type    ');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Date    ');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Number  ');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Customer');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Class   ');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Site    ');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Qty     ');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Amount  ');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Balance ');

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        $total_qty = 0;
        $final_total_qty = 0;
        $pre_item = '';
        $item_total = 0;
        $item_qty = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->ItemType;

                if ($i == 1) {  // Only For the First Row  
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Item);
                    
                }// end of first row
                // for other rows
                
                IF($i > 1) {
                    $previousType = $table_data[($i - 2)]->ItemType; 
                    $pre_item = $table_data[($i - 2)]->Item;
                } 
                else {
                    $previousType = '';
                    $pre_item = '';
                }

//                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    $total_balance += $t_data->ItemTotalAmount;
                    $total_qty += $t_data->Qty;
                    
                    if( ($i != 1)  && ($pre_item != $t_data->Item) ){
//                       echo '<br>'. $i.' - '.$pre_item. ' - '.$t_data->Item; 
//                                                        $item_qty += $t_data->Qty;
//                                                        $item_total +=  $t_data->ItemTotalAmount; 
                        $cell_no = $cell_no + 1;
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, 'Total '.$pre_item);
                        $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($item_qty, 2, '.', ','));
                        $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($item_total, 2, '.', ','));
                        $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($item_total, 2, '.', ','));
                                                    
                                                        
                        $item_qty = 0;
                        $item_total = 0;

                        $cell_no = $cell_no + 1;
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                        $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Item);
                    }    
                                                        
                                                        $item_qty += $t_data->Qty;
                                                        $item_total +=  $t_data->ItemTotalAmount;
                                                        
                        
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, 2, '.', ','));
                    
                } 
                else { // if new type 

                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, 'Total '.$pre_item);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($item_qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($item_total, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($item_total, 2, '.', ','));
                        
                        
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_qty, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->ItemTotalAmount;
                    
                    $final_total_qty += $total_qty;
                    $total_qty = 0;
                    $total_qty += $t_data->Qty;

                    $item_qty = 0;
                    $item_total =  0; 
                    $item_qty += $t_data->Qty;
                    $item_total +=  $t_data->ItemTotalAmount; 

                    $cell_no = $cell_no + 2;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Item);
                        
                        
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, 2, '.', ','));
                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;
            $final_total_qty += $total_qty;

                $cell_no = $cell_no + 1;
                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, 'Total ' . $pre_item);
                $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($item_qty, 2, '.', ','));
                $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($item_total, 2, '.', ','));
                $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($item_total, 2, '.', ','));
                
                
            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no))->getFont()->setBold(true);
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $type);
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($final_total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Purchase by Item Detailes');
        $filename = 'Purchase by Item Detailed Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of purchaseByItemDetails report ------------------------------
    
    
    
    
        
         
    //  ----------------------------------- purchaseByRepSummary report ------------------------------
    public function get_purchaseByRepSummary(  ) {
//    public function get_purchaseByRepSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT `Rep` AS Rep, SUM(`ItemTotalAmount`) AS `Amount` FROM purchases_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Rep= '" . $customer . "' AND ";
        }
        if ($class != "All") {
                $string .= " Class = '" . $class . "' AND ";
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Rep` HAVING `Amount` <>0 ORDER BY `Rep`";
        
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByRepSummary_report($table_data, $title){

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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Rep');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
        $total_amount = 0;

        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Rep);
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


        $this->excel->getActiveSheet()->setTitle('Purchase by Rep Summary Report');
        $filename = 'Purchase by Rep Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    

    //  -----------------------------------  end of purchaseByRepSummary report ------------------------------
    
             
    //  ----------------------------------- purchaseByRepDetails report ------------------------------
    public function get_purchaseByRepDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM purchases_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Rep= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = '' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "'ORDER BY `rep`, `date`, `index`,  `OrderedSerial` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByRepDetails_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Rep');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        $total_qty = 0;
        $final_total_qty = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->Rep;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->Rep;
                } else {
                    $previousType = '';
                }
                    
//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){
                    
                    $total_balance += $t_data->ItemTotalAmount;
                    $total_qty += $t_data->Qty;
                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->ItemTotalAmount;
                    
                    $final_total_qty += $total_qty;
                    $total_qty = 0;
                    $total_qty += $t_data->Qty;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;
            $final_total_qty += $total_qty;


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($final_total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Purchase by Rep Summary');
        $filename = 'Purchase by Rep Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of purchaseByRepDetails report ------------------------------
    
    
       
    
        
         
    //  ----------------------------------- purchaseByClassSummary report ------------------------------
    public function get_purchaseByClassSummary(  ) {
//    public function get_purchaseByClassSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT `Class`, SUM(`ItemTotalAmount`) AS `Amount` FROM purchase_reports WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Class` HAVING `Amount` <>0 ORDER BY `Class`";
        
//        echo '<brcreate_excel_purchaseByClassSummary_report>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByClassSummary_report($table_data, $title){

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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Class');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
        $total_amount = 0;

        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Class);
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


        $this->excel->getActiveSheet()->setTitle('Purchase by Class Summary');
        $filename = 'Purchase by Class Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    

    //  -----------------------------------  end of purchaseByClassSummary report ------------------------------
    
             
    //  ----------------------------------- purchaseByClassDetails report ------------------------------
    public function get_purchaseByClassDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM purchase_reports WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `Class`, `date`, `index`,  `OrderedSerial` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseByClassDetails_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        $total_qty = 0;
        $final_total_qty = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->Class;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->Class;
                } else {
                    $previousType = '';
                }
                    
//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){
                    
                    $total_balance += $t_data->ItemTotalAmount;
                    $total_qty += $t_data->Qty;
                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->ItemTotalAmount;
                    
                    $final_total_qty += $total_qty;
                    $total_qty = 0;
                    $total_qty += $t_data->Qty;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;
            $final_total_qty += $total_qty;


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($final_total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Purchase by Rep Summary');
        $filename = 'Purchase by Class Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of purchaseByClassDetails report ------------------------------
    
    
 
    
    
    
    
         
    //  ----------------------------------- purchaseBySiteSummary report ------------------------------
    public function get_purchaseBySiteSummary(  ) {
//    public function get_purchaseBySiteSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT `Site`, SUM(`ItemTotalAmount`) AS `Amount` FROM purchase_reports WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Site` HAVING `Amount` <>0 ORDER BY `Site`";
        
//        echo '<brcreate_excel_purchaseBySiteSummary_report>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseBySiteSummary_report($table_data, $title){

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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Site');
//            $prestasi->setCellValue('B' . $cell_no, 'Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
        $total_amount = 0;

        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Site);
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


        $this->excel->getActiveSheet()->setTitle('Purchase by Class Summary');
        $filename = 'Purchase by Site Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    

    //  -----------------------------------  end of purchaseBySiteSummary report ------------------------------
    
             
    //  ----------------------------------- purchaseBySiteDetails report ------------------------------
    public function get_purchaseBySiteDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM purchase_reports WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `Class`, `date`, `index`,  `OrderedSerial` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_purchaseBySiteDetails_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Balance');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        $total_qty = 0;
        $final_total_qty = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->Site;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->Site;
                } else {
                    $previousType = '';
                }
                    
//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){
                    
                    $total_balance += $t_data->ItemTotalAmount;
                    $total_qty += $t_data->Qty;
                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->ItemTotalAmount;
                    
                    $final_total_qty += $total_qty;
                    $total_qty = 0;
                    $total_qty += $t_data->Qty;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->Qty, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            $total_amount += $total_balance;
            $final_total_qty += $total_qty;


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($final_total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Purchase by Rep Summary');
        $filename = 'Purchase by Site Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of purchaseBySiteDetails report ------------------------------
    
    
    
         
    //  ----------------------------------- openPurchaseOrder report ------------------------------
    public function get_openPurchaseOrder(  ) {
//    public function get_openPurchaseOrder( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $vendor = $this->input->post('vendorName');
      //  echo $vendor . ' --';
        $status = $this->input->post('status');
      //  exit($vendor) ;
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
         if ($vendor == ('')) {
            $vendor = 'All';
         //   echo $vendor . '// ';
            
        }
         if ($status == ('')) {
            $status = 'All';
          //   echo $status . '// ';
            
        }
       
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

//        $string = " SELECT 'Purchase Order' AS TYPE ,p1.date AS 'Date', p1.cusName AS 'Name' ,p1.serialNo AS 'Number', (p4.totalAmount4 - COALESCE(t2.OpnTot,0) ) AS Amount -- Virtual Table Po value and real po valu defrent >> making open PO  
//                              FROM `posave1` p1
//                              INNER JOIN `posave4` p4  ON   p1.serialNo=p4.serialNo
//  
//                              LEFT OUTER JOIN 
//    
//    
//                               (   SELECT     t1.PO_NO,SUM(t1.amnt) AS OpnTot  -- getting Grn Qnty and get value multiply by  purchase order rate 
//    
//                                   FROM (
//                                        SELECT p.PO_NO,SUM(p.`grnqty`* p3.3_rate) AS amnt  ,p3.`item`
//                                        FROM  potransetogrn p 
//                                        INNER JOIN `posave3` p3  ON p.`PO_NO` = p3.serialNo AND p.item = p3.item
//                                        GROUP BY  p.PO_NO ,p.item -- geting Grn values  
//            
//                                        UNION ALL
//            
//                                        SELECT p4.serialNo ,p4.`totalAmount1` ,'NBT'
//                                        FROM `posave4` p4
//                                         WHERE  p4.`totalAmount1` != 0 -- geting 
//            
//                                        UNION ALL 
//            
//                                        SELECT p4.serialNo ,p4.`totalAmount3` ,'VAT'
//                                        FROM `posave4` p4
//                                        WHERE  p4.`totalAmount3` != 0
//             
//                                         ) AS t1
//       
//                                   GROUP BY t1.PO_NO     
//             
//                                 ) AS t2
//     
//                                 ON p1.serialNo =t2.PO_NO  
//                                  WHERE p1.date BETWEEN '" . $from . "' AND '" . $to . "'      HAVING Amount != '0'   ";
//       if($vendor==('' | NULL)){
//            $vendor="All";
//        //    echo $vendor;
//        }
        $string = " SELECT * FROM(SELECT 
                      'Purchase Order' AS TYPE,
                      p1.date AS 'Date',
                      p1.cusName AS 'Name',
                      p1.serialNo AS 'Number',
                      p4.totalAmount4,
                      t2.OpnTot AS 'openTotal',
                      (
                        p4.totalAmount4 - COALESCE(t2.OpnTot, 0)
                      ) AS 'Amount', -- Virtual Table Po value and real po valu defrent >> making open PO  
                      IF(t2.OpnTot >= p4.totalAmount4 ,'closed',
                     IF(p4.totalAmount4 > t2.OpnTot,'open','')) AS 'status'
                    FROM
                      `posave1` p1 
                      INNER JOIN `posave4` p4 
                        ON p1.serialNo = p4.serialNo 
                      LEFT OUTER JOIN 
                        (SELECT 
                          t1.poID,
                          SUM(t1.amnt) AS 'OpnTot' -- getting Grn Qnty and get value multiply by  purchase order rate 
                        FROM
                          (SELECT 
                            p.poID,
                            SUM(p.`qty` * p3 .`3_rate`) AS 'amnt',
                            p3.`item` 
                          FROM
                            po_transfer p 
                            INNER JOIN `posave3` p3 
                              ON p.`poID` = p3.serialNo 
                              AND p.item = p3.item 
                          GROUP BY p.poID,
                            p.item -- geting Grn values  
                          UNION
                          ALL 
                          SELECT 
                            p4.serialNo,
                            p4.`totalAmount1`,
                            'NBT' 
                          FROM
                            `posave4` p4 
                          WHERE p4.`totalAmount1` != 0 -- geting 
                          UNION
                          ALL 
                          SELECT 
                            p4.serialNo,
                            p4.`totalAmount3`,
                            'VAT' 
                          FROM
                            `posave4` p4 
                          WHERE p4.`totalAmount3` != 0) AS t1 
                        GROUP BY t1.poID) AS t2 
                        ON p1.serialNo = t2.poID 
                 ) AS tblNew1 WHERE "; 
                 if ($vendor != 'All') {
                    $string .= " `Name` = '" . $vendor . "' AND";
                }
                if ($status != 'All') {
                   // exit($vendor);
                    $string .= "  `status` = '" . $status . "' AND ";
                }
                
                $string .="  Date BETWEEN '" . $from . "' AND '" . $to . "' ";
                
//                $string .= " HAVING Amount != '0' ";

            //    echo $string;exit();
//        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Site` HAVING `Amount` <>0 ORDER BY `Site`";
        
//        echo '<brcreate_excel_openPurchaseOrder_report>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }
    
        public function get_openProfomaInvoice(  ) {
//    public function get_openPurchaseOrder( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $vendor = $this->input->post('vendorName');
      //  echo $vendor . ' --';
        $status = $this->input->post('status');
      //  exit($vendor) ;
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
         if ($vendor == ('')) {
            $vendor = 'All';
         //   echo $vendor . '// ';
            
        }
         if ($status == ('')) {
            $status = 'All';
          //   echo $status . '// ';
            
        }
 
        $string = " SELECT * FROM(SELECT 
                      'profoma Invoice' AS TYPE,
                      p1.date AS 'Date',
                      p1.cusName AS 'Name',
                      p1.serialNo AS 'Number',
                      p4.totalAmount4,
                      COALESCE(t2.OpnTot,0) AS 'openTotal',
                      (
                        p4.totalAmount4 - COALESCE(t2.OpnTot, 0)
                      ) AS 'Amount', -- Virtual Table Po value and real po valu defrent >> making open PO  
                      IF(t2.OpnTot >= p4.totalAmount4 ,'closed',
                     IF(p4.totalAmount4 > t2.OpnTot,'open','')) AS 'status'
                    FROM
                      `performainv1` p1 
                      INNER JOIN `performainv4` p4 
                        ON p1.serialNo = p4.serialNo 
                      LEFT OUTER JOIN 
                        (SELECT 
                          t1.piId,
                          SUM(COALESCE(t1.amnt,0)) AS 'OpnTot' -- getting Grn Qnty and get value multiply by  purchase order rate 
                        FROM
                          (SELECT 
                            p.piId,
                            SUM(COALESCE(p.`qty` * p3 .`3_rate`,0)) AS 'amnt',
                            p3.`item`
                             
                          FROM
                            pi_transfer p 
                            INNER JOIN `performainv3` p3 
                              ON p.`piId` = p3.serialNo 
                              AND p.item = p3.item 
                          GROUP BY p.piId,
                            p.item -- geting Grn values  
                          UNION
                          ALL 
                          SELECT 
                            p4.serialNo,
                            p4.`totalAmount1`,
                            'NBT' 
                          FROM
                            `performainv4` p4 
                          WHERE p4.`totalAmount1` != 0 -- geting 
                          UNION
                          ALL 
                          SELECT 
                            p4.serialNo,
                            p4.`totalAmount3`,
                            'VAT' 
                          FROM
                            `performainv4` p4 
                          WHERE p4.`totalAmount3` != 0) AS t1 
                        GROUP BY t1.piId) AS t2 
                        ON p1.serialNo = t2.piId 
                 ) AS tblNew1 WHERE "; 
                 if ($vendor != 'All') {
                    $string .= " `Name` = '" . $vendor . "' AND";
                }
                if ($status != 'All') {
                   // exit($vendor);
                    $string .= "  `status` = '" . $status . "' AND ";
                }
                
                $string .="  Date BETWEEN '" . $from . "' AND '" . $to . "' ";
                
//                $string .= " HAVING Amount != '0' ";

//                echo $string;exit();
//        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Site` HAVING `Amount` <>0 ORDER BY `Site`";
        
//        echo '<brcreate_excel_openPurchaseOrder_report>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }
    
        public function get_openJobOrder(  ) {
//    public function get_openPurchaseOrder( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $vendor = $this->input->post('vendorName');
      //  echo $vendor . ' --';
        $status = $this->input->post('status');
      //  exit($vendor) ;
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
         if ($vendor == ('')) {
            $vendor = 'All';
         //   echo $vendor . '// ';
            
        }
         if ($status == ('')) {
            $status = 'All';
          //   echo $status . '// ';
            
        }
 
        $string = "SELECT `type`,`Date`,`Number`,`Name`,SUM(`totQty`) AS 'totQty',`item`,SUM(`openQty`) AS 'OpenQty',(SUM(`totQty`)-SUM(`openQty`)) AS 'Amount',IF(SUM(`openQty`)>=SUM(`totQty`),'closed','open') AS 'status' FROM (
SELECT 
  'Job Order' AS `type`,
  jb1.date AS 'Date',
  jb1.serialNo AS 'Number',
  jb1.cusName AS 'Name',
  jb3.`2_qty` AS 'totQty',
  jb3.`item`,
  SUM(COALESCE(tbl1.`qty`, 0)) AS 'openQty',
  (
    jb3.`2_qty` - SUM(COALESCE(tbl1.`qty`, 0))
  ) AS 'Amount',
  IF(
    SUM(tbl1.`qty`) >= jb3.`2_qty`,
    'closed',
    'open'
  ) AS 'status' 
FROM
  `joborder1` jb1 
  LEFT JOIN `joborder3` jb3 
    ON jb1.`id` = jb3.`id` 
  LEFT JOIN open_jo tbl1 
    ON jb3.`up` = tbl1.`job_up` 
GROUP BY jb3.`up` -- group by jb1.serialNo
) AS tblNew
 WHERE"; 
                 if ($vendor != 'All') {
                    $string .= " `Name` = '" . $vendor . "' AND";
                }
                if ($status != 'All') {
                   // exit($vendor);
                    $string .= "  `status` = '" . $status . "' AND ";
                }
                
                $string .="  Date BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY tblNew.Number ";
                
//                $string .= " HAVING Amount != '0' ";

//                echo $string;exit();
//        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Site` HAVING `Amount` <>0 ORDER BY `Site`";
        
//        echo '<brcreate_excel_openPurchaseOrder_report>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }
 function create_excel_profomaInvoice_report($table_data, $title){
        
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
        //style alignment - CENTER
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

//            $title = 'ProfitAndLost Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->getStyle('A5:F7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:F7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:F5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'PI Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Customer Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Total Value');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Received Value');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Balance');
        $total_amount = 0;
        $total_received = 0;
                                        $total_balanced = 0;
        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->totalAmount4;
              
                                                $total_received+=$t_data->openTotal;
                                                $total_balanced+=$t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Number);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->totalAmount4);
                $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($t_data->openTotal, '2', '.', ','));
                $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, '2', '.', ','));
//                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                $cell_no ++;
            } // end of for loop 


            $cell_no += 2;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($total_received, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_balanced, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':F' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:F' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }
        //  PANDL


        $this->excel->getActiveSheet()->setTitle('Open Profoma Invoice Report');
        $filename = 'Open Profoma Invoice Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }
     function create_excel_openJoborderReport($table_data, $title){
        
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
        //style alignment - CENTER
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

//            $title = 'ProfitAndLost Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->getStyle('A5:F7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:F7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:F5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'JO Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Customer Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Total Qty');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Received Qty');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Net Qty');
        $total_amount = 0;
        $total_received = 0;
                                        $total_balanced = 0;
        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->totQty;
              
                                                $total_received+=$t_data->OpenQty;
                                                $total_balanced+=$t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Number);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->totQty);
                $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($t_data->OpenQty, '2', '.', ','));
                $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, '2', '.', ','));
//                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                $cell_no ++;
            } // end of for loop 


            $cell_no += 2;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($total_received, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_balanced, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':F' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:F' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }
        //  PANDL


        $this->excel->getActiveSheet()->setTitle('Open JobOrder Report');
        $filename = 'Open JobOrder Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }
    function create_excel_openPurchaseOrder_report($table_data, $title){
        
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
        //style alignment - CENTER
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

//            $title = 'ProfitAndLost Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->getStyle('A5:F7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:F7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:F5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'PO Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Vendor Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Total Value');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Received Value');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Balance');
        $total_amount = 0;
        $total_received = 0;
                                        $total_balanced = 0;
        $cell_no = 8;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $total_amount += $t_data->totalAmount4;
              
                                                $total_received+=$t_data->openTotal;
                                                $total_balanced+=$t_data->Amount;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->Number);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->totalAmount4);
                $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($t_data->openTotal, '2', '.', ','));
                $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, '2', '.', ','));
//                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                $cell_no ++;
            } // end of for loop 


            $cell_no += 2;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($total_received, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_balanced, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':F' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:F' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }
        //  PANDL


        $this->excel->getActiveSheet()->setTitle('Open Purchase Order Report');
        $filename = 'Open Purchase Order Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    
    
    //  -----------------------------------  end of openPurchaseOrder report ------------------------------
    
    
    
          
    //  ----------------------------------- openPurchaseRequest report ------------------------------
    public function get_openPurchaseRequest(  ) {
//    public function get_openPurchaseOrder( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
//        echo $from .' -- '. $to; exit('gdf');
        $vendor = $this->input->post('vendeorName');
        $status = $this->input->post('status');
       // $site = $this->input->post('site');
    //    echo $from .' -- '. $to . ' -- ' .$vendor. ' -- '. $status;// exit('gdf');
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if ($vendor == 'All') {
            $vendor = '';
        }
        
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

      //  $string = " SELECT pr3.type AS 'Type',pr1.date AS 'Date',pr1.cusName AS 'Name',pr1.serialNo AS 'Number',pr4.totalAmount4 AS 'Amount' FROM pr_save1 pr1 INNER JOIN pr_save3 pr3 ON pr1.id = pr3.id INNER JOIN pr_save4 pr4 ON pr1.id = pr4.id WHERE pr1.serialNo NOT IN(SELECT pr1.serialNo FROM posave3 po INNER JOIN pr_save3 pr3 ON pr3.up = po.pr_up INNER JOIN pr_save1 pr1 ON pr1.id = pr3.id GROUP BY pr1.serialNo) AND pr1.date BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY pr1.serialNo ";
//        if()
        $sql = "SELECT  pr_save1.id,pr_save1.serialNo,pr_save1.cusName,pr_save1.date,pr_save4.totalAmount4
                    FROM pr_save1 INNER JOIN pr_save4 ON pr_save1.serialNo = pr_save4.serialNo WHERE pr_save1.date BETWEEN '$from' AND '$to'" ;
     //    echo $sql;
         if($vendor==("All" || ''))
         {
             $sql .="AND pr_save1.cusName = '$vendor'";
         }
         
         
//         echo $sql; 
//        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Site` HAVING `Amount` <>0 ORDER BY `Site`";
        
//        echo '<brcreate_excel_openPurchaseOrder_report>'. $string;
        $result = $this->db->query($sql)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }
    
    public function getVendorList(){
        $serult = $this->db->query('SELECT venderName FROM customerlist1')->result();
        return $serult;
    }
    
    public function getcustomerList(){
        $serult = $this->db->query('SELECT cusName FROM vender1')->result();
       //echo "<pre>"; print_r($serult); exit();
        return $serult;
    }
    
    public function gettotalPO(){
        $sql = "SELECT DISTINCT pr_transfer.prID,pr_transfer.poID,posave4.totalAmount4 AS 'total' FROM pr_transfer INNER JOIN posave4 ON pr_transfer.poID = posave4.serialNo";
        $result = $this->db->query($sql)->result();
        return $result;
    }
    
    function create_excel_openPurchaseRequest_report($table_data, $title,$total){
//        $t = $_POST;
//        echo "<pre>";
//        print_r($total); exit();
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
        //style alignment - CENTER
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

        $this->excel->getActiveSheet()->getStyle('B3:D3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'ProfitAndLost Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->mergeCells('B3:D3');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
//        $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
      

        $this->excel->getActiveSheet()->mergeCells('A7:A7');
        $this->excel->getActiveSheet()->mergeCells('B7:B7');
        $this->excel->getActiveSheet()->mergeCells('C7:C7');
        $this->excel->getActiveSheet()->mergeCells('D7:D7');
        $this->excel->getActiveSheet()->mergeCells('E7:E7');
        $this->excel->getActiveSheet()->mergeCells('F7:F7');
        
        $this->excel->getActiveSheet()->getStyle('A7:F7')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->getStyle('A3:F3')->applyFromArray($styleArray7);

        $this->excel->getActiveSheet()->getStyle('A5:F7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:F7')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A7', 'PR NO');
        $this->excel->getActiveSheet()->setCellValue('B7', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C7', 'Vendor Name');
        $this->excel->getActiveSheet()->setCellValue('D7', 'Total Value');
        $this->excel->getActiveSheet()->setCellValue('E7', 'Received Value');
        $this->excel->getActiveSheet()->setCellValue('F7', 'Balance');
        $total_amount = 0;
         $total_po = 0;
         $balance = 0;
         $status2 = '';
         $cell_no = 8;
         $totalReceived = 0;
         $totalValue = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                 $total_po = 0;
                 $balance = 0;
                 $status2 = '';


                foreach($total as $tdata){
                    if($t_data->serialNo == $tdata->prID){
                   //     echo 't';
                        $total_po = $total_po + $tdata->total;
                        $balance = $t_data->totalAmount4 - $total_po;

                        if($balance == 0){
                            $status2 = 'closed';
                        }else{
                            $status2 = 'open';
                        }



                }else{
    //                                                    $total_po = 0;
    //                                                    $balance=0;
                }

                    }
//                                                echo '$previousType='.($i-1).' '.$previousType;
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->serialNo);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->cusName);
                $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($t_data->totalAmount4, '2', '.', ','));
                $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($total_po, '2', '.', ','));
                $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($balance, '2', '.', ','));
                
//                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
                $cell_no ++;
             // end of for loop   
            $total_amount += $t_data->Amount;
                                            //    $totalReceived+=$total_po;
                                                $totalReceived+=$total_po;
                                                $totalValue+=$t_data->totalAmount4;
                                                if($status == 'closed'){
                                                            $total_amount = 0;
                                                        }else{
                                                               $total_amount+=$balance;
                                                        }
            }
            }
                                                

            $cell_no += 2;
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($totalValue+=$t_data->totalAmount4, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($totalReceived, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_amount, '2', '.', ','));
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':F' . $cell_no)->getFont()->setBold(true);

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        
            
                                             
            
              
        //  PANDL


        $this->excel->getActiveSheet()->setTitle('Open Purchase Request Report');
        $filename = 'Open Purchase Request Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name 
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    
    
  
// *************************bank Reconciliation Summary**********************

    public function get_bankReconciliationSummary() {

        $bank = $this->input->post('bank_list');
        $date = $this->input->post('date_list');

//        $result[] = array();
//echo $bank.'<br>'.$date.'<br>';
        $string = "SELECT RH.accName,RH.date,RH.beginingBal,(RCH.CPamount * -1) AS CPamount,RCH.CPitems,REC.DCamount,REC.DCitems,
                                               (RCH_not_chk.CPamount_Not_Chk * -1) AS CPamount_Not_Chk,RCH_not_chk.CPitems_Not_Chk,REC_not_chk.DCamount_Not_Chk,REC_not_chk.DCitems_Not_Chk
                                        FROM (
                                              SELECT id,`accName`,`date`,`beginingBal`
                                              FROM `reconcileheader` 
                                              WHERE `date`= " . $this->realescapeString($date) . "  AND `accName`= " . $this->realescapeString($bank) . "
                                             ) AS RH
                                        LEFT JOIN 
                                             (
                                              SELECT rech.`mid`,rech.`date`,SUM(rech.`amount`) AS 'CPamount',COUNT(*) AS 'CPitems'
                                              FROM `reconcileheader` rh
                                              INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.`mid`
                                              WHERE rech.`date`= " . $this->realescapeString($date) . "  AND rech.`ticked`='T' AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS RCH ON RH.id=RCH.mid
                                        LEFT JOIN 
                                              (
                                               SELECT rec.`mid`,rec.`date`,SUM(rec.`amount`) AS 'DCamount',COUNT(*) AS 'DCitems'
                                               FROM `reconcileheader` rh
                                               INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.mid 
                                               WHERE rec.`date`= " . $this->realescapeString($date) . "  AND rec.`ticked`='T' AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS  REC  ON RH.id=REC.mid
                                        LEFT JOIN
                                              (
                                              SELECT rech.`mid`,rech.`date`,SUM(rech.`amount`) AS 'CPamount_Not_Chk',COUNT(*) AS 'CPitems_Not_Chk'
                                              FROM `reconcileheader` rh
                                              INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.`mid`
                                              WHERE rech.`date`= " . $this->realescapeString($date) . "  AND rech.`ticked`='F' AND  rech.`grid_date` < '2016-09-30'  AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS RCH_not_chk ON RH.id=RCH_not_chk.mid 
                                        LEFT JOIN 
                                              (
                                               SELECT rec.`mid`,rec.`date`,SUM(rec.`amount`) AS 'DCamount_Not_Chk',COUNT(*) AS 'DCitems_Not_Chk'
                                               FROM `reconcileheader` rh
                                               INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.mid 
                                               WHERE rec.`date`= " . $this->realescapeString($date) . "  AND rec.`ticked`='F' AND  rec.`grid_date` < " . $this->realescapeString($date) . "  AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS REC_not_chk ON RH.id=REC_not_chk.mid";
//        $string = "SELECT RH.accName,RH.date,RH.beginingBal,RH.endingBal,RH.totalDeposit,RH.totalCredits,(RCH.CPamount * -1) AS CPamount,RCH.CPitems,REC.DCamount,REC.DCitems,
//            
//                                               (RCH_not_chk.CPamount_Not_Chk * -1) AS CPamount_Not_Chk, 
//                                               RCH_not_chk.CPitems_Not_Chk, 
//                                               REC_not_chk.DCamount_Not_Chk, 
//                                               REC_not_chk.DCitems_Not_Chk
//                                        FROM (
//                                              SELECT id,`accName`,`date`,`beginingBal`,`endingBal`,`totalDeposit`,`totalCredits`
//                                              FROM `reconcileheader` 
//                                              WHERE `date`=  " . $this->realescapeString($date) . "  AND `accName`= " . $this->realescapeString($bank) . "
//                                             ) AS RH
//                                        LEFT JOIN 
//                                             (
//                                              SELECT rech.`mid`,rech.`date`,SUM(rech.`amount`) AS 'CPamount',COUNT(*) AS 'CPitems'
//                                              FROM `reconcileheader` rh
//                                              INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.`mid`
//                                              WHERE rech.`date`=  " . $this->realescapeString($date) . "   AND rech.`ticked`='T' AND rh.`accName`=" . $this->realescapeString($bank) . "
//                                              )AS RCH ON RH.id=RCH.mid
//                                        LEFT JOIN 
//                                              (
//                                               SELECT rec.`mid`,rec.`date`,SUM(rec.`amount`) AS 'DCamount',COUNT(*) AS 'DCitems'
//                                               FROM `reconcileheader` rh
//                                               INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.mid 
//                                               WHERE rec.`date`= " . $this->realescapeString($date) . "   AND rec.`ticked`='T' AND rh.`accName`=" . $this->realescapeString($bank) . "
//                                              )AS  REC  ON RH.id=REC.mid
//                                        LEFT JOIN
//                                              (
//                                              SELECT rech.`mid`,rech.`date`,SUM(rech.`amount`) AS 'CPamount_Not_Chk',COUNT(*) AS 'CPitems_Not_Chk'
//                                              FROM `reconcileheader` rh
//                                              INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.`mid`
//                                              WHERE rech.`date`>  " . $this->realescapeString($date) . "  AND rech.`ticked`='F' AND rh.`accName`=" . $this->realescapeString($bank) . "
//                                              )AS RCH_not_chk ON RH.id=RCH_not_chk.mid 
//                                        LEFT JOIN 
//                                              (
//                                               SELECT rec.`mid`,rec.`date`,SUM(rec.`amount`) AS 'DCamount_Not_Chk',COUNT(*) AS 'DCitems_Not_Chk'
//                                               FROM `reconcileheader` rh
//                                               INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.mid 
//                                               WHERE rec.`date`> " . $this->realescapeString($date) . "  AND rec.`ticked`='F' AND rh.`accName`=" . $this->realescapeString($bank) . "
//                                              )AS REC_not_chk ON RH.id=REC_not_chk.mid";

//==================================================================================================================================================

//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
//        echo 'cleared_balance  :-  '.$string;
        $result['cleared_balance'] = $this->db->query($string)->result();

        $reconcil_date = $result['cleared_balance'][0]->date;
//        echo $reconcil_date.'date'.'<br>';
//        exit();
//        echo '<pre>';
//        print_r($result);

        $string2 = "SELECT (RCH_this_not_chk.CPamount_This_Not_Chk * -1) AS CPamount_This_Not_Chk,RCH_this_not_chk.CPitems_This_Not_Chk,
                                                REC_this_not_chk.DCamount_This_Not_Chk,REC_this_not_chk.DCitems_This_Not_Chk
                                        FROM (
                                              SELECT rech.`mid`,rech.`date`,SUM(rech.`amount`) AS 'CPamount_This_Not_Chk',COUNT(*) AS 'CPitems_This_Not_Chk'
                                              FROM `reconcileheader` rh
                                              INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.`mid`
                                              WHERE rech.`ticked`='F' AND rh.`accName`= " . $this->realescapeString($bank) . " AND rech.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= " . $this->realescapeString($date) . "  )
                                             )AS RCH_this_not_chk 
                                        LEFT JOIN
                                             ( 
                                              SELECT rec.`mid`,rec.`date`,SUM(rec.`amount`) AS 'DCamount_This_Not_Chk',COUNT(*) AS 'DCitems_This_Not_Chk'
                                              FROM `reconcileheader` rh
                                              INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.mid 
                                              WHERE rec.`ticked`='F' AND rh.`accName`=" . $this->realescapeString($bank) . " AND rec.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= " . $this->realescapeString($date) . "  )
                                             )AS REC_this_not_chk ON RCH_this_not_chk.mid=REC_this_not_chk.mid";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
//        echo '<br>';
//        echo '<br>';
//        echo 'begining_balance  :-  ' . $string2;
        $result['begining_balance'] = $this->db->query($string2)->result();
//        ===================================new transaction===================================================
        $string_new_transactions = "SELECT (RCH_not_chk.CPamount_Not_Chk * -1) AS CPamount_Not_Chk,RCH_not_chk.CPitems_Not_Chk,REC_not_chk.DCamount_Not_Chk,REC_not_chk.DCitems_Not_Chk FROM
					(
                                              SELECT rech.`mid`,rech.`date`,SUM(rech.`amount`) AS 'CPamount_Not_Chk',COUNT(*) AS 'CPitems_Not_Chk'
                                              FROM `reconcileheader` rh
                                              INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.`mid`
                                              WHERE rech.`date`= " . $this->realescapeString($date) . " AND rech.`ticked`='F' AND  rech.`grid_date` > " . $this->realescapeString($date) . "  AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS RCH_not_chk 
                                        LEFT JOIN 
                                              (
                                               SELECT rec.`mid`,rec.`date`,SUM(rec.`amount`) AS 'DCamount_Not_Chk',COUNT(*) AS 'DCitems_Not_Chk'
                                               FROM `reconcileheader` rh
                                               INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.mid 
                                               WHERE rec.`date`= " . $this->realescapeString($date) . " AND rec.`ticked`='F' AND rec.`amount` <>0   AND  rec.`grid_date` > " . $this->realescapeString($date) . "  AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS REC_not_chk ON RCH_not_chk.mid=REC_not_chk.mid";
//        echo $string_new_transactions;
        
        $result['new_transactions'] = $this->db->query($string_new_transactions)->result();
//        ======================================================================================
//        ===================================Uncleared transaction===================================================
        $string_Uncleared_transactions = "SELECT (RCH_not_chk.CPamount_Not_Chk * -1) AS CPamount_Not_Chk,RCH_not_chk.CPitems_Not_Chk,REC_not_chk.DCamount_Not_Chk,REC_not_chk.DCitems_Not_Chk FROM
					(
                                              SELECT rech.`mid`,rech.`date`,SUM(rech.`amount`) AS 'CPamount_Not_Chk',COUNT(*) AS 'CPitems_Not_Chk'
                                              FROM `reconcileheader` rh
                                              INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.`mid`
                                              WHERE rech.`date`= " . $this->realescapeString($date) . " AND rech.`ticked`='F' AND  rech.`grid_date` <= " . $this->realescapeString($date) . "  AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS RCH_not_chk 
                                        LEFT JOIN 
                                              (
                                               SELECT rec.`mid`,rec.`date`,SUM(rec.`amount`) AS 'DCamount_Not_Chk',COUNT(*) AS 'DCitems_Not_Chk'
                                               FROM `reconcileheader` rh
                                               INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.mid 
                                               WHERE rec.`date`= " . $this->realescapeString($date) . " AND rec.`ticked`='F' AND rec.`amount` <>0   AND  rec.`grid_date` <= " . $this->realescapeString($date) . " AND rh.`accName`=" . $this->realescapeString($bank) . "
                                              )AS REC_not_chk ON RCH_not_chk.mid=REC_not_chk.mid";
//        echo $string_Uncleared_transactions;
        
        $result['Uncleared_transactions'] = $this->db->query($string_Uncleared_transactions)->result();
//        ======================================================================================

        $string3 = "SELECT `comName` FROM `company`";

        $result['Comname'] = $this->db->query($string3)->result();

//        echo $this->db->get_compiled_select(); $this->db->_reset_select();
//        echo $this->db->last_query();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }
    
// *************************bank Reconciliation Detail**********************


    public function get_bankReconciliationDetail() {

        $bank = $this->input->post('bank_list');
        $date = $this->input->post('date_list');

    //        $result[] = array();
    //echo $bank.'<br>'.$date.'<br>';
        $string = "SELECT `id`,`accName`,`date`,`beginingBal` FROM `reconcileheader` WHERE `date`= '" . $date . "' AND `accName`='" . $bank . "'";



    //        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
    //        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['basic_data'] = $this->db->query($string)->result();

        $string2_ = "SELECT RCH.mid,RH.accName,RH.date,RH.beginingBal,RCH.CPitems,RCH.type,RCH.CPdate,RCH.payee,RCH.CPamount,RCH.chequeNo,RCH.serial
        FROM (
            SELECT id,`accName`,`date`,`beginingBal`
            FROM `reconcileheader` 
            WHERE `date`=  '" . $date . "'  AND `accName`='" . $bank . "'
            ) AS RH

        LEFT JOIN (
                SELECT rch.mid,rch1.CPitems,rch.type,rch.CPdate,rch.payee,rch.CPamount,rch.chequeNo,rch.serial
                FROM (
                        SELECT rech.`mid`,COUNT(*) AS 'CPitems',CASE
                        WHEN rech.`type` = 'BILLPMT' THEN rech.`billSerial`
                        WHEN rech.`type` = 'DEP' THEN rech.`depSerial`
                        WHEN rech.`type` = 'CHK' THEN rech.`chkSerial`
                        WHEN rech.`type` = 'GENJRNL' THEN rech.`jrnlSerial`
                        ELSE rech.`fundTserial`
                    END AS 'serial'
                        FROM `reconcileheader` rh
                        INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                        WHERE rech.`date`=  '" . $date . "'  AND rech.`ticked`='T' AND rh.`accName`='" . $bank . "'
                        )rch1
            LEFT JOIN
                (
                SELECT rech.`mid`,rech.`type`,rech.`grid_date` AS CPdate,rech.`payee`,(rech.`amount`* -1) AS 'CPamount',rech.`chequeNo`,CASE
                WHEN rech.`type` = 'BILLPMT' THEN rech.`billSerial`
                WHEN rech.`type` = 'DEP' THEN rech.`depSerial`
                WHEN rech.`type` = 'CHK' THEN rech.`chkSerial`
                WHEN rech.`type` = 'GENJRNL' THEN rech.`jrnlSerial`
                ELSE rech.`fundTserial`
            END AS 'serial'
                        FROM `reconcileheader` rh
                        INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                        WHERE rech.`date`=  '" . $date . "'  AND rech.`ticked`='T' AND rh.`accName`='" . $bank . "'
                )rch ON rch1.mid=rch.mid
                )AS RCH ON RH.id=RCH.mid";


                $bank = $this->db->escape($bank);
                $date = $this->db->escape($date);

                $string2 = "SELECT RCH.mid,RH.accName,RH.date,RH.beginingBal,RCH.CPitems,RCH.type,RCH.CPdate,RCH.payee,RCH.CPamount,RCH.chequeNo,RCH.serial FROM ( SELECT id,`accName`,`date`,`beginingBal` FROM `reconcileheader` WHERE `date`= $date AND `accName`=$bank ) AS RH 
                LEFT JOIN ( SELECT rch.mid,rch1.CPitems,rch.type,rch.CPdate,rch.payee,rch.CPamount,rch.chequeNo,rch.serial 
                FROM 
                ( SELECT rech.`mid`,COUNT(*) AS 'CPitems',CASE WHEN rech.`type` = 'BILLPMT' THEN bh.`id` WHEN rech.`type` = 'DEP' THEN dh.`serialNo` WHEN rech.`type` = 'CHK' THEN wh.`SerialNo` WHEN rech.`type` = 'GENJRNL' THEN jh.`jurnelno` ELSE fh.`serialNo` END AS 'serial' FROM `reconcileheader` rh 
                INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid 
                LEFT JOIN paybill_header bh ON  bh.id = rech.`billSerial`
                LEFT JOIN deposit_header dh ON  dh.ID = rech.`depSerial`
                LEFT JOIN write_cheque_header wh ON  wh.ID = rech.`chkSerial`
                LEFT JOIN jurnal1 jh ON  jh.id = rech.`jrnlId`
                LEFT JOIN fund_transfer fh ON  fh.id = rech.`fundTserial`
                WHERE rech.`date`= $date AND rech.`ticked`='T' AND rh.`accName`=$bank )rch1 
                LEFT JOIN 
                ( SELECT rech.`mid`,rech.`type`,rech.`grid_date` AS CPdate,rech.`payee`,(rech.`amount`* -1) AS 'CPamount',rech.`chequeNo`,CASE WHEN rech.`type` = 'BILLPMT' THEN bh.`id` WHEN rech.`type` = 'DEP' THEN dh.`serialNo` WHEN rech.`type` = 'CHK' THEN wh.`SerialNo` WHEN rech.`type` = 'GENJRNL' THEN jh.`jurnelno` ELSE fh.`serialNo` END AS 'serial' FROM `reconcileheader` rh 
                INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid 
                LEFT JOIN paybill_header bh ON  bh.id = rech.`billSerial`
                LEFT JOIN deposit_header dh ON  dh.ID = rech.`depSerial`
                LEFT JOIN write_cheque_header wh ON  wh.ID = rech.`chkSerial`
                LEFT JOIN jurnal1 jh ON  jh.id = rech.`jrnlId`
                LEFT JOIN fund_transfer fh ON  fh.id = rech.`fundTserial`
                WHERE rech.`date`= $date AND rech.`ticked`='T' AND rh.`accName`=$bank )rch ON rch1.mid=rch.mid )AS RCH ON RH.id=RCH.mid ";

    //        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
    //        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
    // echo $string2;
        $result['b_b_cheque_and_payments'] = $this->db->query($string2)->result();



        $string3 = "SELECT rec1.mid,rec1.DCitems,rec.type,rec.DCdate,rec.payee,rec.DCamount,rec.chequeNo,rec.serial
        FROM (
            SELECT rec.`mid`,COUNT(*) AS 'DCitems',CASE
            WHEN rec.`type` = 'CASH' THEN rec.`cashInvSerial`
            WHEN rec.`type` = 'PMT' THEN rec.`pmtSerial`
            WHEN rec.`type` = 'DEP' THEN rec.`depSerial`
            WHEN rec.`type` = 'GENJRNL' THEN rec.`jrnlSerial`
            WHEN rec.`type` = 'CHK' THEN rec.`chkSerial`
            ELSE rec.`fundTserial`
        END AS 'serial'
            FROM `reconcileheader` rh
            INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
            WHERE rec.`date`=  $date  AND rec.`ticked`='T' AND rh.`accName`=$bank 
            )rec1
        LEFT JOIN
            (
            SELECT rec.`mid`,rec.`type`,rec.`grid_date` AS DCdate,rec.`payee`,rec.`amount` AS 'DCamount',rec.`chequeNo`,CASE
            WHEN rec.`type` = 'CASH' THEN rec.`cashInvSerial`
            WHEN rec.`type` = 'PMT' THEN rec.`pmtSerial`
            WHEN rec.`type` = 'DEP' THEN rec.`depSerial`
            WHEN rec.`type` = 'GENJRNL' THEN rec.`jrnlSerial`
            WHEN rec.`type` = 'CHK' THEN rec.`chkSerial`
            ELSE rec.`fundTserial`
        END AS 'serial'
            FROM `reconcileheader` rh
            INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
            WHERE rec.`date`=  $date AND rec.`ticked`='T' AND rh.`accName`=$bank 
            )AS rec ON rec1.mid=rec.mid";

            $string3 ="SELECT rec1.mid,rec1.DCitems,rec.type,rec.DCdate,rec.payee,rec.DCamount,rec.chequeNo,rec.serial 
            FROM ( 
            SELECT rec.`mid`,COUNT(*) AS 'DCitems',CASE WHEN rec.`type` = 'CASH' THEN rec.`cashInvSerial` WHEN rec.`type` = 'PMT' THEN rec.`pmtSerial` WHEN rec.`type` = 'DEP' THEN rec.`depSerial` WHEN rec.`type` = 'GENJRNL' THEN rec.`jrnlSerial` WHEN rec.`type` = 'CHK' THEN rec.`chkSerial` ELSE rec.`fundTserial` END AS 'serial' FROM `reconcileheader` rh INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
            LEFT JOIN paybill_header bh ON  bh.id = rec.`billSerial`
            LEFT JOIN deposit_header dh ON  dh.ID = rec.`depSerial`
            LEFT JOIN write_cheque_header wh ON  wh.ID = rec.`chkSerial`
            LEFT JOIN jurnal1 jh ON  jh.id = rec.`jrnlId`
            LEFT JOIN fund_transfer fh ON  fh.id = rec.`fundTserial`
            LEFT JOIN cuspayment1 ch ON  ch.paybillno = rec.`pmtSerial`
            WHERE rec.`date`= $date AND rec.`ticked`='T' AND rh.`accName`=$bank )rec1 
            LEFT JOIN ( 
            SELECT rec.`mid`,rec.`type`,rec.`grid_date` AS DCdate,rec.`payee`,rec.`amount` AS 'DCamount',rec.`chequeNo`,CASE WHEN rec.`type` = 'CASH' THEN rec.`cashInvSerial` WHEN rec.`type` = 'PMT' THEN rec.`pmtSerial` WHEN rec.`type` = 'DEP' THEN rec.`depSerial` WHEN rec.`type` = 'GENJRNL' THEN rec.`jrnlSerial` WHEN rec.`type` = 'CHK' THEN rec.`chkSerial` ELSE rec.`fundTserial` END AS 'serial' FROM `reconcileheader` rh 
            INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
            LEFT JOIN paybill_header bh ON  bh.id = rec.`billSerial`
            LEFT JOIN deposit_header dh ON  dh.ID = rec.`depSerial`
            LEFT JOIN write_cheque_header wh ON  wh.ID = rec.`chkSerial`
            LEFT JOIN jurnal1 jh ON  jh.id = rec.`jrnlId`
            LEFT JOIN fund_transfer fh ON  fh.id = rec.`fundTserial`
            LEFT JOIN cuspayment1 ch ON  ch.paybillno = rec.`pmtSerial`
            WHERE rec.`date`= $date AND rec.`ticked`='T' AND rh.`accName`=$bank )AS rec ON rec1.mid=rec.mid ";



    //        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
    //        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
    // echo $string3;
        $result['b_b_deposits_and_credits'] = $this->db->query($string3)->result();




        $string4 = "SELECT rch1.mid,rch1.CPitems,rch.type,rch.CPdate,rch.payee,rch.CPamount,rch.chequeNo
                                            FROM ( 
                                                SELECT rech.`mid`,COUNT(*) AS 'CPitems'
                                                FROM `reconcileheader` rh
                                                INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                WHERE rech.`date`>  $date  AND rech.`ticked`='F' AND rh.`accName`=$bank 
                                                )rch1
                                            LEFT JOIN
                                                (
                                                SELECT rech.`mid`,rech.`type`,rech.`grid_date` AS CPdate,rech.`payee`,(rech.`amount`* -1) AS 'CPamount',rech.`chequeNo`
                                                FROM `reconcileheader` rh
                                                INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                WHERE rech.`date`>  $date  AND rech.`ticked`='F' AND rh.`accName`=$bank 
                                                )rch ON rch1.mid=rch.mid";



    //        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
    //        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['new_ch_and_pay'] = $this->db->query($string4)->result();



        $string5 = "SELECT rec1.mid,rec1.DCitems,rec.type,rec.DCdate,rec.payee,rec.DCamount,rec.chequeNo
                                            FROM (
                                                SELECT `mid`,COUNT(*) AS 'DCitems'
                                                FROM `reconcileheader` rh
                                                INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                WHERE rec.`date`>  $date  AND rec.`ticked`='F' AND rh.`accName`=$bank 
                                                )rec1
                                            LEFT JOIN
                                                (
                                                SELECT `mid`,`type`,`grid_date` AS DCdate,`payee`,`amount` AS 'DCamount',`chequeNo`
                                                FROM `reconcileheader` rh
                                                INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                WHERE rec.`date`>  $date  AND rec.`ticked`='F' AND rh.`accName`=  $bank 
                                                )AS rec ON rec1.mid=rec.mid";



    //        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
    //        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['new_dep_and_cre'] = $this->db->query($string5)->result();





        $string6 = "SELECT rch1.mid,rch1.CPitems,rch.type,rch.CPdate,rch.payee,rch.CPamount,rch.chequeNo
                                                FROM ( 
                                                    SELECT rech.`mid`,COUNT(*) AS 'CPitems'
                                                    FROM `reconcileheader` rh
                                                    INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                    WHERE rech.`ticked`='F' AND rh.`accName`=$bank  AND rech.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= $date   )
                                                    )rch1,
                                                    (
                                                    SELECT rech.`mid`,rech.`type`,rech.`grid_date` AS CPdate,rech.`payee`,(rech.`amount`* -1) AS 'CPamount',rech.`chequeNo`
                                                    FROM `reconcileheader` rh
                                                    INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                    WHERE rech.`ticked`='F' AND rh.`accName`=$bank AND rech.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`=  $date  )
                                                    )rch";



    //        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
    //        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['c_b_cheque_and_payments'] = $this->db->query($string6)->result();



        $string7 = "SELECT rec1.mid,rec1.DCitems,rec.type,rec.DCdate,rec.payee,rec.DCamount,rec.chequeNo
                                                FROM (
                                                    SELECT `mid`,COUNT(*) AS 'DCitems'
                                                    FROM `reconcileheader` rh
                                                    INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                    WHERE rec.`ticked`='F' AND rh.`accName`= $bank  AND rec.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= $date  )
                                                    )rec1,
                                                    (
                                                    SELECT `mid`,`type`,`grid_date` AS DCdate,`payee`,`amount` AS 'DCamount',`chequeNo`
                                                    FROM `reconcileheader` rh
                                                    INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                    WHERE rec.`ticked`='F' AND rh.`accName`= $bank  AND rec.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= $date  )
                                                    )rec";



    //        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
    //        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['c_b_deposits_and_credits'] = $this->db->query($string7)->result();





        $string8 = "SELECT `comName` FROM `company`";

        $result['Comname'] = $this->db->query($string8)->result();


    //        echo $this->db->get_compiled_select(); $this->db->_reset_select();
    //        echo $this->db->last_query();
    //        echo '<pre>';
    //        print_r($result);
    //        exit();

        return $result;
    }

    public function get_bankReconciliationDetail_OLD() {

        $bank = $this->input->post('bank_list');
        $date = $this->input->post('date_list');

//        $result[] = array();
//echo $bank.'<br>'.$date.'<br>';
        $string = "SELECT `id`,`accName`,`date`,`beginingBal` FROM `reconcileheader` WHERE `date`= '" . $date . "' AND `accName`='" . $bank . "'";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['basic_data'] = $this->db->query($string)->result();

        $string2 = "SELECT RCH.mid,RH.accName,RH.date,RH.beginingBal,RCH.CPitems,RCH.type,RCH.CPdate,RCH.payee,RCH.CPamount,RCH.chequeNo
                                            FROM (
                                                  SELECT id,`accName`,`date`,`beginingBal`
                                                  FROM `reconcileheader` 
                                                  WHERE `date`=  '" . $date . "'  AND `accName`='" . $bank . "'
                                                 ) AS RH
     
                                            LEFT JOIN (
                                                       SELECT rch.mid,rch1.CPitems,rch.type,rch.CPdate,rch.payee,rch.CPamount,rch.chequeNo
                                                       FROM (
                                                             SELECT rech.`mid`,COUNT(*) AS 'CPitems'
                                                             FROM `reconcileheader` rh
                                                             INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                             WHERE rech.`date`=  '" . $date . "'  AND rech.`ticked`='T' AND rh.`accName`='" . $bank . "'
                                                            )rch1
	                                               LEFT JOIN
		                                            (
		                                             SELECT rech.`mid`,rech.`type`,rech.`grid_date` AS CPdate,rech.`payee`,(rech.`amount`* -1) AS 'CPamount',rech.`chequeNo`
                                                             FROM `reconcileheader` rh
                                                             INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                             WHERE rech.`date`=  '" . $date . "'  AND rech.`ticked`='T' AND rh.`accName`='" . $bank . "'
		                                            )rch ON rch1.mid=rch.mid
                                                     )AS RCH ON RH.id=RCH.mid";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['b_b_cheque_and_payments'] = $this->db->query($string2)->result();



        $string3 = "SELECT rec1.mid,rec1.DCitems,rec.type,rec.DCdate,rec.payee,rec.DCamount,rec.chequeNo
                                            FROM (
                                                  SELECT rec.`mid`,COUNT(*) AS 'DCitems'
                                                  FROM `reconcileheader` rh
                                                  INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                  WHERE rec.`date`=  '" . $date . "'  AND rec.`ticked`='T' AND rh.`accName`='" . $bank . "'
                                                 )rec1
                                            LEFT JOIN
                                                 (
                                                  SELECT rec.`mid`,rec.`type`,rec.`grid_date` AS DCdate,rec.`payee`,rec.`amount` AS 'DCamount',rec.`chequeNo`
                                                  FROM `reconcileheader` rh
                                                  INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                  WHERE rec.`date`=  '" . $date . "'  AND rec.`ticked`='T' AND rh.`accName`='" . $bank . "'
                                                 )AS rec ON rec1.mid=rec.mid";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['b_b_deposits_and_credits'] = $this->db->query($string3)->result();




        $string4 = "SELECT rch1.mid,rch1.CPitems,rch.type,rch.CPdate,rch.payee,rch.CPamount,rch.chequeNo
                                            FROM ( 
                                                  SELECT rech.`mid`,COUNT(*) AS 'CPitems'
                                                  FROM `reconcileheader` rh
                                                  INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                  WHERE rech.`date`>  '" . $date . "'  AND rech.`ticked`='F' AND rh.`accName`='" . $bank . "'
                                                 )rch1
                                            LEFT JOIN
                                                 (
                                                  SELECT rech.`mid`,rech.`type`,rech.`grid_date` AS CPdate,rech.`payee`,(rech.`amount`* -1) AS 'CPamount',rech.`chequeNo`
                                                  FROM `reconcileheader` rh
                                                  INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                  WHERE rech.`date`>  '" . $date . "'  AND rech.`ticked`='F' AND rh.`accName`='" . $bank . "'
                                                 )rch ON rch1.mid=rch.mid";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['new_ch_and_pay'] = $this->db->query($string4)->result();



        $string5 = "SELECT rec1.mid,rec1.DCitems,rec.type,rec.DCdate,rec.payee,rec.DCamount,rec.chequeNo
                                            FROM (
                                                  SELECT `mid`,COUNT(*) AS 'DCitems'
                                                  FROM `reconcileheader` rh
                                                  INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                  WHERE rec.`date`>  '" . $date . "'  AND rec.`ticked`='F' AND rh.`accName`='" . $bank . "'
                                                 )rec1
                                            LEFT JOIN
                                                 (
                                                  SELECT `mid`,`type`,`grid_date` AS DCdate,`payee`,`amount` AS 'DCamount',`chequeNo`
                                                  FROM `reconcileheader` rh
                                                  INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                  WHERE rec.`date`>  '" . $date . "'  AND rec.`ticked`='F' AND rh.`accName`='" . $bank . "'
                                                 )AS rec ON rec1.mid=rec.mid";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['new_dep_and_cre'] = $this->db->query($string5)->result();





        $string6 = "SELECT rch1.mid,rch1.CPitems,rch.type,rch.CPdate,rch.payee,rch.CPamount,rch.chequeNo
                                                FROM ( 
                                                      SELECT rech.`mid`,COUNT(*) AS 'CPitems'
                                                      FROM `reconcileheader` rh
                                                      INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                      WHERE rech.`ticked`='F' AND rh.`accName`='" . $bank . "' AND rech.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= '" . $date . "' )
                                                     )rch1,
                                                     (
                                                      SELECT rech.`mid`,rech.`type`,rech.`grid_date` AS CPdate,rech.`payee`,(rech.`amount`* -1) AS 'CPamount',rech.`chequeNo`
                                                      FROM `reconcileheader` rh
                                                      INNER JOIN `reconcileexpensescheques` rech ON rh.`id`=rech.mid
                                                      WHERE rech.`ticked`='F' AND rh.`accName`='" . $bank . "' AND rech.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= '" . $date . "' )
                                                     )rch";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['c_b_cheque_and_payments'] = $this->db->query($string6)->result();



        $string7 = "SELECT rec1.mid,rec1.DCitems,rec.type,rec.DCdate,rec.payee,rec.DCamount,rec.chequeNo
                                                FROM (
                                                      SELECT `mid`,COUNT(*) AS 'DCitems'
                                                      FROM `reconcileheader` rh
                                                      INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                      WHERE rec.`ticked`='F' AND rh.`accName`='" . $bank . "' AND rec.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= '" . $date . "' )
                                                     )rec1,
                                                     (
                                                      SELECT `mid`,`type`,`grid_date` AS DCdate,`payee`,`amount` AS 'DCamount',`chequeNo`
                                                      FROM `reconcileheader` rh
                                                      INNER JOIN `reconcileexpensescredits` rec ON rh.id=rec.`mid`
                                                      WHERE rec.`ticked`='F' AND rh.`accName`='" . $bank . "' AND rec.`mid` = (SELECT MAX(id) FROM `reconcileheader` WHERE `date`= '" . $date . "' )
                                                     )rec";



//        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY  cusName  HAVING SUM( Amount )<>0 ORDER BY  cusName ";
//        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `Customer` HAVING `Amount` <>0 ORDER BY `Customer` ";
        $result['c_b_deposits_and_credits'] = $this->db->query($string7)->result();





        $string8 = "SELECT `comName` FROM `company`";

        $result['Comname'] = $this->db->query($string8)->result();


//        echo $this->db->get_compiled_select(); $this->db->_reset_select();
//        echo $this->db->last_query();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }
    //  ----------------------------------- VATDetails report ------------------------------
    public function get_VATDetails() {
        
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = date('Y-m-01');
//            print_r($from);
//            exit();
}
        if ($to == ("" | NULL)) {

            $lastday = date('t',strtotime(date('Y-m-d')));
            $to = date('Y-m-'.$lastday);
//            print_r($to);
//            exit();
        }
        if (($class == "" ) || ($class == NULL)) {
            $class = "All";
        }
        if (($site == "" ) || ($site == NULL)) {
            $site = "All";
        }


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $site;

        $string = "SELECT distinct  * FROM `vat_report_view` WHERE ";

        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " Date BETWEEN'" . $from . "' AND '" . $to . "' ORDER BY `TaxType`,`Date`, `No`";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_VATDetails_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');

        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Tax Type');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Net Amount');
        $this->excel->getActiveSheet()->setCellValue('I5', 'VAT Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $total_balance = 0;
        $total_tax_amount = 0;
        $total_InPut_net_amount = 0;
        $total_InPut_tax_amount = 0;
        $total_OutPut_net_amount = 0;
        $total_OutPut_tax_amount = 0;


        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->TaxType;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->TaxType;
                } else {
                    $previousType = '';
                }
                    
//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){
                    
                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'VAT Amount'};
                    
                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->{'VAT Amount'}, 2, '.', ','));
                } else { // if new type 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_tax_amount, '2', '.', ','));


                    if ($previousType == 'InPut') {

//                                                    echo $previousType.'<br>';
                        $total_InPut_net_amount = $total_balance;
                        $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
                    } else if ($previousType == 'OutPut') {
//                                                    exit('opdfgfdgfggd');
                        $total_OutPut_net_amount = $total_balance;
                        $total_OutPut_tax_amount = $total_tax_amount;
//                                                    echo $previousType.'<br>';
//                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
                    }

                    $total_balance = 0;
                    $total_tax_amount = 0;
                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'VAT Amount'};

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->{'VAT Amount'}, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            if ($previousType == 'InPut'|| $table_data[$i-1]->TaxType == 'InPut') {

//                                                    echo $previousType.'<br>';
                $total_InPut_net_amount = $total_balance;
                $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
            } else if ($previousType == 'OutPut') {
                $total_OutPut_net_amount = $total_balance;
                $total_OutPut_tax_amount = $total_tax_amount;
//                                                    echo $previousType.'<br>';
//                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
            }


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_tax_amount, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format(($total_OutPut_net_amount - $total_InPut_net_amount), '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format(($total_OutPut_tax_amount - $total_InPut_tax_amount), '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('VAT Details');
        $filename = 'VAT Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of VATDetails report ------------------------------
    
    
    
    
     
             
    //  ----------------------------------- NBTDetails report ------------------------------
    public function get_NBTDetails() {
        
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" | NULL)) {
            $from = date('Y-m-01');
        }
        if ($to == ("" | NULL)) {
            $lastday = date('t',strtotime(date('Y-m-d')));
            $to = date('Y-m-'.$lastday);
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        
        
//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM `nbt_report_view` WHERE ";

        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " Date BETWEEN'" . $from . "' AND '" . $to . "' ORDER BY `TaxType`,`Date`, `No`";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_NBTDetails_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');

        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Tax Type');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Net Amount');
        $this->excel->getActiveSheet()->setCellValue('I5', 'NBT Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $total_balance = 0;
        $total_tax_amount = 0;
        $total_InPut_net_amount = 0;
        $total_InPut_tax_amount = 0;
        $total_OutPut_net_amount = 0;
        $total_OutPut_tax_amount = 0;


        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->TaxType;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->TaxType;
                } else {
                    $previousType = '';
                }
                    
//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){
                    
                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'NBT Amount'};
                    
                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->{'NBT Amount'}, 2, '.', ','));
                } else { // if new type 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_tax_amount, '2', '.', ','));


                    if ($previousType == 'InPut') {

//                                                    echo $previousType.'<br>';
                        $total_InPut_net_amount = $total_balance;
                        $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
                    } else if ($previousType == 'OutPut') {
//                                                    exit('opdfgfdgfggd');
                        $total_OutPut_net_amount = $total_balance;
                        $total_OutPut_tax_amount = $total_tax_amount;
//                                                    echo $previousType.'<br>';
//                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
                    }

                    $total_balance = 0;
                    $total_tax_amount = 0;
                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'NBT Amount'};

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->{'NBT Amount'}, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop 
            if ($previousType == 'InPut'|| $table_data[$i-1]->TaxType == 'InPut') {

//                                                    echo $previousType.'<br>';
                $total_InPut_net_amount = $total_balance;
                $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
            } else if ($previousType == 'OutPut') {
                $total_OutPut_net_amount = $total_balance;
                $total_OutPut_tax_amount = $total_tax_amount;
//                                                    echo $previousType.'<br>';
//                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
            }


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . ($cell_no + 2))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_tax_amount, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format(($total_OutPut_net_amount - $total_InPut_net_amount), '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format(($total_OutPut_tax_amount - $total_InPut_tax_amount), '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('NBT Details');
        $filename = 'NBT Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of NBTDetails report ------------------------------



    //  ----------------------------------- OutputScheduleReport ------------------------------
    public function get_OutputScheduleReport() {

        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $class = $this->input->post('class');
        $site = $this->input->post('site');

        if ($from == ("" | NULL)) {
            $from = date('Y-m-01');
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM `vat_report_view` ";
       /* $string = "SELECT * FROM `vat_report_view` WHERE ";

        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= "TaxType!='Input' AND Date BETWEEN'" . $from . "' AND '" . $to . "' GROUP BY NO ORDER BY `TaxType`,`Date`, `No`"; */
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_OutputScheduleReport($table_data, $title) {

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
        $styleArray_blue = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => '428bca',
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

//        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
//        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
//        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
//        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
//        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
//        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

//        $this->excel->getActiveSheet()->mergeCells('A5:A7');
//        $this->excel->getActiveSheet()->mergeCells('B5:B7');
//        $this->excel->getActiveSheet()->mergeCells('C5:C7');
//        $this->excel->getActiveSheet()->mergeCells('D5:D7');
//        $this->excel->getActiveSheet()->mergeCells('E5:E7');
//        $this->excel->getActiveSheet()->mergeCells('F5:F7');
//        $this->excel->getActiveSheet()->mergeCells('G5:G7');
//        $this->excel->getActiveSheet()->mergeCells('H5:H7');
//        $this->excel->getActiveSheet()->mergeCells('I5:I7');

        $this->excel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray_blue);

        $this->excel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A1', 'Serial No');
        $this->excel->getActiveSheet()->setCellValue('B1', 'Invoice Date');
        $this->excel->getActiveSheet()->setCellValue('C1', 'Tax Invoice No');
        $this->excel->getActiveSheet()->setCellValue('D1', 'Purchaser\'s TIN');
        $this->excel->getActiveSheet()->setCellValue('E1', 'Name of the Purchaser');
        $this->excel->getActiveSheet()->setCellValue('F1', 'Description');
        $this->excel->getActiveSheet()->setCellValue('G1', 'Value of supply');
        $this->excel->getActiveSheet()->setCellValue('H1', 'VAT Amount');
//        $this->excel->getActiveSheet()->setCellValue('I5', 'VAT Amount');
//        $total_amount = 0;

        $cell_no = 1;

        $i = 0;
        $total_balance = 0;
        $total_tax_amount = 0;
        $total_InPut_net_amount = 0;
        $total_InPut_tax_amount = 0;
        $total_OutPut_net_amount = 0;
        $total_OutPut_tax_amount = 0;
        $all_output_total=0;


        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->TaxType;

                if ($i == 1) {  // Only For the First Row
//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
////                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->TaxType;
                } else {
                    $previousType = '';
                }

//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){

                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'VAT Amount'};

                    $cell_no = $cell_no + 1;

                    $all_output_total+=$t_data->NetAmount;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $i);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->TinNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemDes);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->{'VAT Amount'}, 2, '.', ','));

                    //set data validations to the cell
                    $objValidation = $this->excel->getActiveSheet()->getCell('A'.$cell_no)->getDataValidation();
                    $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                    $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
                    $objValidation->setAllowBlank(true);
                    $objValidation->setShowInputMessage(true);
                    $objValidation->setShowErrorMessage(true);
                    $objValidation->setErrorTitle('Invalid Serial No');
                    $objValidation->setError('Please enter a numeris value of 10 digits or less');
                    $objValidation->setPromptTitle('Enter Serial No');
                    $objValidation->setPrompt('Please enter a numeris value of 10 digits or less');
                    $objValidation->setFormula1(1111111111);
                    $objValidation->setFormula2(9999999999);

                    $objValidation = $this->excel->getActiveSheet()->getCell('B'.$cell_no)->getDataValidation();
                    $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                    $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
                    $objValidation->setAllowBlank(true);
                    $objValidation->setShowInputMessage(true);
                    $objValidation->setPromptTitle('Invoice Date');
                    $objValidation->setPrompt('Date format:"MM/DD/YYYY"');

                    $objValidation = $this->excel->getActiveSheet()->getCell('C'.$cell_no)->getDataValidation();
                    $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                    $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
                    $objValidation->setAllowBlank(true);
                    $objValidation->setShowInputMessage(true);
                    $objValidation->setShowErrorMessage(true);
                    $objValidation->setErrorTitle('Invalid Invoice No');
                    $objValidation->setError('Invalid value entered. Please remove the space. Maximum 13 characters.');
                    $objValidation->setPromptTitle('Tax Invoice No');
                    $objValidation->setPrompt('Maximum 13 characters.Spaces not allowed.');
                    $objValidation->setFormula1(1111111111111);

                } else { // if new type

                    if ($previousType == 'InPut') {

//                                                    echo $previousType.'<br>';
                        $total_InPut_net_amount = $total_balance;
                        $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
                    } else if ($previousType == 'OutPut') {
//                                                    exit('opdfgfdgfggd');
                        $total_OutPut_net_amount = $total_balance;
                        $total_OutPut_tax_amount = $total_tax_amount;

                    }

                    $total_balance = 0;
                    $total_tax_amount = 0;
                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'VAT Amount'};

                    $cell_no = $cell_no + 1;
                    $all_output_total+=$t_data->NetAmount;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $i);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->TinNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemDes);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->{'VAT Amount'}, 2, '.', ','));

                    //set data validations to the cell
                    $objValidation = $this->excel->getActiveSheet()->getCell('A'.$cell_no)->getDataValidation();
                    $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                    $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
                    $objValidation->setAllowBlank(true);
                    $objValidation->setShowInputMessage(true);
                    $objValidation->setShowErrorMessage(true);
                    $objValidation->setErrorTitle('Invalid Serial No');
                    $objValidation->setError('Please enter a numeris value of 10 digits or less');
                    $objValidation->setPromptTitle('Enter Serial No');
                    $objValidation->setPrompt('Please enter a numeris value of 10 digits or less');
                    $objValidation->setFormula1(111111111);
                    $objValidation->setFormula2(999999999);

                    $objValidation = $this->excel->getActiveSheet()->getCell('B'.$cell_no)->getDataValidation();
                    $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                    $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
                    $objValidation->setAllowBlank(true);
                    $objValidation->setShowInputMessage(true);
                    $objValidation->setPromptTitle('Invoice Date');
                    $objValidation->setPrompt('Date format:"MM/DD/YYYY"');

                    $objValidation = $this->excel->getActiveSheet()->getCell('C'.$cell_no)->getDataValidation();
                    $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                    $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
                    $objValidation->setAllowBlank(true);
                    $objValidation->setShowInputMessage(true);
                    $objValidation->setShowErrorMessage(true);
                    $objValidation->setErrorTitle('Invalid Invoice No');
                    $objValidation->setError('Invalid value entered. Please remove the space. Maximum 13 characters.');
                    $objValidation->setPromptTitle('Tax Invoice No');
                    $objValidation->setPrompt('Maximum 13 characters.Spaces not allowed.');
                    $objValidation->setFormula1(1111111111111);

                    continue;
//                                                    break;
                }
            } // end of for loop
            if ($previousType == 'InPut') {

                $total_InPut_net_amount = $total_balance;
                $total_InPut_tax_amount = $total_tax_amount;
            } else if ($previousType == 'OutPut') {
                $total_OutPut_net_amount = $total_balance;
                $total_OutPut_tax_amount = $total_tax_amount;
            }


            $this->excel->getActiveSheet()->getStyle('A2:A' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('B2:B' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('C2:C' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('D2:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E2:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F2:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
//            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G2:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('H2:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT

//            $objValidation->setFormula1(111111111);
//            $objValidation->setFormula2(999999999);

        }

        //get Company details
        $resultCom = $this->db->get('company')->result();

        //here get the financial quarter and related to that month no
        $monthNum = date('n');
        $ts=date('y');
        $fullDate = date('Ymd');
        $quater = ceil(date('n', $ts)/3);

        if ($quater == 1){
            $quaterFinacial=4;
        }elseif ($quater == 2)
            $quaterFinacial=1;

        elseif ($quater == 3)
            $quaterFinacial=2;

        elseif ($quater == 4)
            $quaterFinacial=3;


        if($monthNum == 1  && $quaterFinacial==4)
            $quaterMonth = 1;

        elseif ($monthNum == 2 && $quaterFinacial==4)
            $quaterMonth = 2;

        elseif ($monthNum == 3 && $quaterFinacial==4)
            $quaterMonth = 3;

        elseif ($monthNum == 4 && $quaterFinacial==1)
            $quaterMonth = 1;

        elseif ($monthNum == 5 && $quaterFinacial==1)
            $quaterMonth = 2;

        elseif ($monthNum == 6 && $quaterFinacial==1)
            $quaterMonth = 3;

        elseif ($monthNum == 7 && $quaterFinacial==2)
            $quaterMonth = 1;

        elseif ($monthNum == 8 && $quaterFinacial==2)
            $quaterMonth = 2;

        elseif ($monthNum == 9 && $quaterFinacial==2)
            $quaterMonth = 3;

        elseif ($monthNum == 10 && $quaterFinacial==3)
            $quaterMonth = 1;

        elseif ($monthNum == 11 && $quaterFinacial==3)
            $quaterMonth = 2;

        elseif ($monthNum == 12 && $quaterFinacial==3)
            $quaterMonth = 3;

        $period_code = $ts."".$quaterFinacial."".$quaterMonth."_".$fullDate."_ORIGINAL_V1";

        $this->excel->getActiveSheet()->setTitle('Sheet01');
        $filename = $resultCom[0]->tinNo.'_VAT_SCHEDULE01_'.$period_code.'.csv'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
        ?>
        <!--        <meta http-equiv="refresh" content="5;url=--><?PHP //echo base_url('Report_three/OutputScheduleReport');?><!--">-->
        <?PHP
//        return $result;


    }

    //  -----------------------------------  end of Output Schedule report ------------------------------

    //  ----------------------------------- InputScheduleReport ------------------------------
    public function get_InputScheduleReport() {

        // ================================================================================================== //
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        if ($from == ("" | NULL)) {
            $from = date('Y-m-01');
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }
        // echo $from . '<br>' . $to;
        // echo $customer . '<br>' . $site;
        $string = "SELECT * FROM `vat_report_view` WHERE ";
        if ($class != "All") {
            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
            // $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }
        $string .= "TaxType='Input'AND (PurchaseStatus='Local' OR PurchaseStatus='')  AND Date BETWEEN'" . $from . "' AND '" . $to . "' GROUP BY NO ORDER BY `TaxType`,`Date`, `No`";
        // echo '<br>'. $string;
        $result = $this->db->query($string)->result();
        // echo count($result);
        // echo '<pre>';
        // print_r($result);
        // exit();
        return $result;
        

        // =============================================== 2022/03/10 MHP Ja000404 =================================================== //
        // $from = $this->input->post('from');
        // $to = $this->input->post('to');
        // $class = $this->input->post('class');
        // $site = $this->input->post('site');
        // if ($from == ("" | NULL)) {
        //     $from = date('Y-m-01');
        // }
        // if ($to == ("" | NULL)) {
        //     $to = date('Y-m-d');
        // }
        // if (($class == "" )|| ($class ==  NULL)) {
        //     $class = "All";
        // }
        // if (($site == "" )|| ($site ==  NULL)) {
        //     $site = "All";
        // }
        // $string = "SELECT * FROM `vat_report_view` WHERE ";
        // if ($class != "All") {
        //     $string .= " Class = '" . $class . "' AND ";
        //     if ( $class == "Unclassified"){
        //         $string .= " Class = 'Unclassified' AND ";
        //     } else {
        //         $string .= " Class = '" . $class . "' AND ";
        //     }
        // }
        // if ($site != "All") {
        //     if ( $site == "Unclassified"){
        //         $string .= " Site = 'Unclassified' AND ";
        //     } else {
        //         $string .= " Site = '" . $site . "' AND ";
        //     }
        // }
        // $string .= "TaxType='Input'AND (PurchaseStatus='Local' OR PurchaseStatus='')  AND Date BETWEEN'" . $from . "' AND '" . $to . "' GROUP BY NO ORDER BY `TaxType`,`Date`, `No`";
        // $result = $this->db->query($string)->result();
        // return $result;

    }

    function create_excel_InputScheduleReport($table_data, $title) {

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
        $styleArray_blue = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => '428bca',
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

//        $this->excel->getActiveSheet()->getStyle('B3')->getFont()->setBold(true);
//        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray);
//        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
//        $this->excel->getActiveSheet()->mergeCells('B3:D3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
//        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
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

//        $this->excel->getActiveSheet()->mergeCells('A5:A7');
//        $this->excel->getActiveSheet()->mergeCells('B5:B7');
//        $this->excel->getActiveSheet()->mergeCells('C5:C7');
//        $this->excel->getActiveSheet()->mergeCells('D5:D7');
//        $this->excel->getActiveSheet()->mergeCells('E5:E7');
//        $this->excel->getActiveSheet()->mergeCells('F5:F7');
//        $this->excel->getActiveSheet()->mergeCells('G5:G7');
//        $this->excel->getActiveSheet()->mergeCells('H5:H7');
//        $this->excel->getActiveSheet()->mergeCells('I5:I7');

        $this->excel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray_blue);

        $this->excel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A1', 'Serial No');
        $this->excel->getActiveSheet()->setCellValue('B1', 'Invoice Date');
        $this->excel->getActiveSheet()->setCellValue('C1', 'Tax Invoice No');
        $this->excel->getActiveSheet()->setCellValue('D1', 'Supplier\'s TIN');
        $this->excel->getActiveSheet()->setCellValue('E1', 'Name of the Supplier');
        $this->excel->getActiveSheet()->setCellValue('F1', 'Description');
        $this->excel->getActiveSheet()->setCellValue('G1', 'Value of purchase');
        $this->excel->getActiveSheet()->setCellValue('H1', 'VAT Amount');
        $this->excel->getActiveSheet()->setCellValue('I1', 'Disallowed VAT Amount');
//        $total_amount = 0;

        $cell_no = 1;

        $i = 0;
        $total_balance = 0;
        $total_tax_amount = 0;
        $total_InPut_net_amount = 0;
        $total_InPut_tax_amount = 0;
        $total_OutPut_net_amount = 0;
        $total_OutPut_tax_amount = 0;
        $all_output_total=0;


        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->TaxType;

                if ($i == 1) {  // Only For the First Row
//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
////                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                if($i>1){
                    $previousType = $table_data[($i - 2)]->TaxType;
                } else {
                    $previousType = '';
                }

//                 echo '$previousType='.($i-1).' '.$previousType;
                if ( ($previousType == $type) || ($i == 1) ){

                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'VAT Amount'};

                    $cell_no = $cell_no + 1;

                    $all_output_total+=$t_data->NetAmount;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $i);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->TinNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemDes);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->{'VAT Amount'}, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, '');
                } else { // if new type

//                    $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->getFont()->setBold(true);
////                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
//                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_tax_amount, '2', '.', ','));


                    if ($previousType == 'InPut') {

//                                                    echo $previousType.'<br>';
                        $total_InPut_net_amount = $total_balance;
                        $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
                    } else if ($previousType == 'OutPut') {
//                                                    exit('opdfgfdgfggd');
                        $total_OutPut_net_amount = $total_balance;
                        $total_OutPut_tax_amount = $total_tax_amount;
//                                                    echo $previousType.'<br>';
//                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
                    }

                    $total_balance = 0;
                    $total_tax_amount = 0;
                    $total_balance += $t_data->NetAmount;
                    $total_tax_amount += $t_data->{'VAT Amount'};

//                    $cell_no = $cell_no + 1;
//
//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
////                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $all_output_total+=$t_data->NetAmount;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $i);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, date('m/d/Y', strtotime($t_data->Date)));
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->TinNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SourceName);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemDes);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NetAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->{'VAT Amount'}, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, '');

                    continue;
//                                                    break;
                }
            } // end of for loop
            if ($previousType == 'InPut') {

//                                                    echo $previousType.'<br>';
                $total_InPut_net_amount = $total_balance;
                $total_InPut_tax_amount = $total_tax_amount;
//                                                    echo '$total_InPut_net_amount/$total_InPut_tax_amount= '.$total_InPut_net_amount.' - '.$total_InPut_tax_amount.'<br>';
            } else if ($previousType == 'OutPut') {
                $total_OutPut_net_amount = $total_balance;
                $total_OutPut_tax_amount = $total_tax_amount;
//                                                    echo $previousType.'<br>';
//                                                    echo '$total_OutPut_net_amount/$total_OutPut_tax_amount= '.$total_OutPut_net_amount.' - '.$total_OutPut_tax_amount.'<br>';
            }


//            $cell_no = $cell_no + 1;
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
////                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
//            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_balance, '2', '.', ','));
//            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_tax_amount, '2', '.', ','));

//            $cell_no = $cell_no + 2;
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . ($cell_no + 2))->getFont()->setBold(true);
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':H' . $cell_no)->applyFromArray($styleArray12);
//            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
//            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format(($total_OutPut_net_amount - $total_InPut_net_amount), '2', '.', ','));
//            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format(($total_OutPut_tax_amount - $total_InPut_tax_amount), '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A2:A' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('B2:B' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('C2:C' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('D2:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E2:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F2:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G2:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('H2:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I2:I' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
        }


        //get Company details
        $resultCom = $this->db->get('company')->result();

        //here get the financial quarter and related to that month no
        $monthNum = date('n');
        $ts=date('y');
        $fullDate = date('Ymd');
        $quater = ceil(date('n', $ts)/3);

        if ($quater == 1){
            $quaterFinacial=4;
        }elseif ($quater == 2)
            $quaterFinacial=1;

        elseif ($quater == 3)
            $quaterFinacial=2;

        elseif ($quater == 4)
            $quaterFinacial=3;


        if($monthNum == 1  && $quaterFinacial==4)
            $quaterMonth = 1;

        elseif ($monthNum == 2 && $quaterFinacial==4)
            $quaterMonth = 2;

        elseif ($monthNum == 3 && $quaterFinacial==4)
            $quaterMonth = 3;

        elseif ($monthNum == 4 && $quaterFinacial==1)
            $quaterMonth = 1;

        elseif ($monthNum == 5 && $quaterFinacial==1)
            $quaterMonth = 2;

        elseif ($monthNum == 6 && $quaterFinacial==1)
            $quaterMonth = 3;

        elseif ($monthNum == 7 && $quaterFinacial==2)
            $quaterMonth = 1;

        elseif ($monthNum == 8 && $quaterFinacial==2)
            $quaterMonth = 2;

        elseif ($monthNum == 9 && $quaterFinacial==2)
            $quaterMonth = 3;

        elseif ($monthNum == 10 && $quaterFinacial==3)
            $quaterMonth = 1;

        elseif ($monthNum == 11 && $quaterFinacial==3)
            $quaterMonth = 2;

        elseif ($monthNum == 12 && $quaterFinacial==3)
            $quaterMonth = 3;

        $period_code = $ts."".$quaterFinacial."".$quaterMonth."_".$fullDate."_ORIGINAL_V1";


        $this->excel->getActiveSheet()->setTitle('Sheet01');
        $filename = $resultCom[0]->tinNo.'_VAT_SCHEDULE02_'.$period_code.'.csv'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
        ?>
        <!--        <meta http-equiv="refresh" content="5;url=--><?PHP //echo base_url('Report_three/OutputScheduleReport');?><!--">-->
        <?PHP
//        return $result;


    }

    //  -----------------------------------  end of Input Schedule report ------------------------------

    public function unclear_balance_cheques($bank,$date){

        $res	=	$this->db->query("CALL Uncleared_cheques(".$this->db->escape($bank).",".$this->db->escape($date).")")->result();

        $this->db->free_db_resource();

        return $res;

    }

    public function unclear_balance_deposits($bank,$date){

        $res	=	$this->db->query("CALL Uncleared_deposits(".$this->db->escape($bank).",".$this->db->escape($date).")")->result();

        $this->db->free_db_resource();

        return $res;

    }

    public function future_balance_cheques($bank,$date){

        $res	=	$this->db->query("CALL Future_cheques(".$this->db->escape($bank).",".$this->db->escape($date).")")->result();

        $this->db->free_db_resource();

        return $res;

    }

    public function future_balance_deposits($bank,$date){

        $res	=	$this->db->query("CALL Future_deposits(".$this->db->escape($bank).",".$this->db->escape($date).")")->result();

        $this->db->free_db_resource();

        return $res;

    }


}
// end of class

