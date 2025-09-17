<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Kapilka Kusumsiri
 * Date : 2015-03-11  
 */

class Report_model_three extends MY_Model {

    public function __construct() {
        
        parent::__construct();
         $this->from = $this->superFrom;
            $this->to = date('Y-m-d');
//        $this->load->library('excel');
    }
/*
//    class variables
    private $styleArray = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_TOP,
            ),
        );

//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no)->getFont()->setBold(true);
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray);
        //border
    private $styleArray1 = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        //background
    private    $styleArray12 = array(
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
    private    $styleArray13 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'startcolor' => array(
                    'rgb' => 'FFFFFF',
                ),
            ),
        );
        //font - bold
    private    $styleArray14 = array(
            "font" => array(
                "bold" => true
            ),
        );
        //style alignment - left
    private    $styleArray5 = array(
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
    private $styleArray6 = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        ),
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        )
    );
    private $styleArray_center = array(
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
    private $styleArray7 = array(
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
    private $styleArray17 = array(
        'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                'rgb' => 'FAF8F8',
            ),
        ),
    );
    //background
    private $styleArray102 = array(
        'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                'rgb' => 'E0E0E0',
            ),
        ),
    );

//    end of class variables
*/    
    public function load_customers() {
        $query = "SELECT * FROM vender1 WHERE cusName !='' ORDER BY cusName ";
        $result = $this->db->query($query)->result();
        return $result;
    }
    public function load_venders() {
        $query = "SELECT `venderName` FROM customerlist1 WHERE `venderName` !='' ORDER BY `venderName` ";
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

    public function load_rep() {
        $query = "SELECT `cusInitial` FROM cusref WHERE `cusInitial` !='' ORDER BY `cusInitial`";
        $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
        return $result;
    }


//  ----------------------------------- unpaidBills report ------------------------------
    public function get_unpaidBills() {


        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $vender = $this->input->post('vender');
//echo $vender.'<br>'.$to;
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }
        if ($vender == "" || $vender == NULL) {
            $vender = 'All';
        }
//        if ($venderName=="All") {
//            $venderName = '';   
//        }
//        if ($accountTyp=="All") {
//            $accountTyp = '';   
//        }
        
//echo $vender;
        // original query **************************************************************
        
//        $Query = "SELECT * FROM vendordetails WHERE `date` BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `cusName`, `date`, `Order`, `serialNo`";

        if( $vender == "All"){
            $Query = "CALL PHP_AP_AGING_DETAIL_order_by_VenderName('".$from."','".$to."');";
//            $Query = "CALL AP_AGING_DETAIL_3('".$from."','".$to."');";
        }
        else
        {
            $Query = "CALL AP_AGING_DETAIL_4('".$from."','".$to."','".$vender."');";
        }
        // *****************************************************************************
        $result = $this->db->query($Query)->result();
        $this->db->reconnect();
        return $result;

//        echo 'AP_AGING_DETAIL_3<pre>';
//        print_r($result);
//        exit();
    }

    function create_excel_unpaidBills_report($table_data, $title) {
//        exit('dfsf');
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

        $this->excel->getActiveSheet()->getStyle('A5:I7')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Vender');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Due Date');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Aging');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                $i++;
                $type = $t_data->VenderName;

                if ($i == 1) {  // Only For the First Row  
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                }// end of first row
                // for other rows
                $previousType = $table_data[($i - 2)]->VenderName;
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    $total_balance += $t_data->TotalAmount;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Category);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->serialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->DueDate);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Aging);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->class);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->TotalAmount, 2, '.', ','));
                } else { // if new type 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->TotalAmount;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);


                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Category);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->serialNo);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->DueDate);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Aging);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->class);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->TotalAmount, 2, '.', ','));


                    continue;
                }
            } // end of for loop 
            $total_amount += $total_balance;



            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . ($cell_no))->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ' . $previousType);
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));

            $cell_no = $cell_no + 2;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . ($cell_no + 2))->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Unpaid Bills');
        $filename = 'Unpaid Bills.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of unpaidBills report ------------------------------
      
    
    
    //  ----------------------------------- customerAgingDetails report ------------------------------
    public function get_customerAgingDetails() {

//        exit('sdsdf');
//        $date = $this->input->post('date');
//
//        if ($date == ("" | NULL)) {
//            $date = date('Y-m-d');
//        } 

        $from = $this->input->post('from');
        $to = $this->input->post('to');
         $customer = $this->input->post('customer');
//echo $from.'<br>'.$to;
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }
         if (!$customer || $customer=="All") {
            
             $Query = "CALL AR_AGING_DETAILS_NEW_2('" . $from . "','" . $to . "')";
        }else{
            $Query = "CALL phpAR_Summary_withpd_cus('" . $from . "','" . $to . "','" . $customer . "')";
        }

        

        $result = $this->db->query($Query)->result();
         $this->db->free_db_resource();
        return $result;
//        echo count($result);
        echo '<br><pre>';
        print_r($result);
        exit();
    }

    function create_excel_customerAgingDetails_report($table_data, $title) {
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
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->CustomerName);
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
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->CustomerName);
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


        $this->excel->getActiveSheet()->setTitle(' Customer Aging Details');
        $filename = 'Customer Aging Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of customerAgingDetails report ------------------------------    
    
    
    
    //  ----------------------------------- saleByCustomerSummary report ------------------------------
    public function get_saleByCustomerSummary() {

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
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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
        $string = "SELECT Customer AS cusName, SUM(`ItemTotalAmount`) AS Amount FROM sales_by_item_details WHERE ";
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
        $string .= " `date`  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY Customer HAVING Amount <> 0 ORDER BY Customer ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
        
//        echo $this->db->get_compiled_select(); $this->db->_reset_select();
//        echo $this->db->last_query();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_saleByCustomerSummary_report($table_data, $title) {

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
        $filename = 'Sales by customer summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }
    //  -----------------------------------  end of saleByCustomerSummary report ------------------------------
      
    
         
    //  ----------------------------------- saleByCustomerDetails report ------------------------------
    public function get_saleByCustomerDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT * FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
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

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "'ORDER BY `Customer`, `date`, `index`,  `OrderedSerial` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_saleByCustomerDetails_report($table_data, $title) {
       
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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Customer');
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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


        $this->excel->getActiveSheet()->setTitle('Sale by Customer Summary');
        $filename = 'Sale by Customer Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of saleByCustomerDetails report ------------------------------
    
    
    
    
         
    //  ----------------------------------- saleByItemSummary report ------------------------------
    public function get_saleByItemSummary(  ) {
//    public function get_saleByItemSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT `Type`, `id`,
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
                                 FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Item= '" . $customer . "' AND ";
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

//        $string .= " ItemType = '" . $itemType . "'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "GROUP BY `ItemType,Item`
//        $string .= " ItemType = 'Inventory Part'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
                                ORDER BY 
                                ItemType, SUBSTRING_INDEX(Item ,':',0) ASC,SUBSTRING_INDEX(Item ,':',1) ASC, SUBSTRING_INDEX(Item ,':',2) ASC, SUBSTRING_INDEX(Item ,':',3) ASC , SUBSTRING_INDEX(Item ,':',4) ASC, SUBSTRING_INDEX(Item ,':',5) ASC, SUBSTRING_INDEX(Item ,':',6) ASC, SUBSTRING_INDEX(Item ,':',7) ASC, 
                                date,Customer, OrderedSerial";
        
    //    echo '<br>'. $string;exit();
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_saleByItemSummary_report($table_data, $title) {
       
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


        $this->excel->getActiveSheet()->setTitle('Sale by Item Summary');
        $filename = 'Sale by Item Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of saleByItemSummary report ------------------------------
    
    
    
    
         
    //  ----------------------------------- saleByItemDetails report ------------------------------
    public function get_saleByItemDetails(  ) {
//    public function get_saleByItemDetails( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT * FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Item= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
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
//      GROUP BY `ItemType`,`Item`
//        $string .= " ItemType = '" . $itemType . "'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "GROUP BY `ItemType,Item`
//        $string .= " ItemType = 'Inventory Part'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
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

    function create_excel_saleByItemDetails_report($table_data, $title) {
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
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Date);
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
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Date);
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


        $this->excel->getActiveSheet()->setTitle('Sale by Item Detailed Report');
        $filename = 'Sale by Item Detailed Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of saleByItemDetails report ------------------------------
    
    
    
    
        
         
    //  ----------------------------------- saleByRepSummary report ------------------------------
    public function get_saleByRepSummary(  ) {
//    public function get_saleByRepSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT `Rep` AS Rep, SUM(`ItemTotalAmount`) AS `Amount` FROM sales_by_item_details WHERE ";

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

    function create_excel_saleByRepSummary_report($table_data, $title){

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


        $this->excel->getActiveSheet()->setTitle('Sale by Rep Summary Report');
        $filename = 'Sale by Rep Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    

    //  -----------------------------------  end of saleByRepSummary report ------------------------------
    
             
    //  ----------------------------------- saleByRepDetails report ------------------------------
    public function get_saleByRepDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT * FROM sales_by_item_details WHERE ";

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

    function create_excel_saleByRepDetails_report($table_data, $title) {
       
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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


        $this->excel->getActiveSheet()->setTitle('Sale by Rep Summary');
        $filename = 'Sale by Rep Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of saleByRepDetails report ------------------------------
    
    
       
    
        
         
    //  ----------------------------------- saleByClassSummary report ------------------------------
    public function get_saleByClassSummary(  ) {
//    public function get_saleByClassSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT `Class`, SUM(`ItemTotalAmount`) AS `Amount` FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Rep= '" . $customer . "' AND ";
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
        
//        echo '<brcreate_excel_saleByClassSummary_report>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_saleByClassSummary_report($table_data, $title){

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


        $this->excel->getActiveSheet()->setTitle('Sale by Class Summary Report');
        $filename = 'Sale by Class Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    

    //  -----------------------------------  end of saleByClassSummary report ------------------------------
    
             
    //  ----------------------------------- saleByClassDetails report ------------------------------
    public function get_saleByClassDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT * FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Rep= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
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

    function create_excel_saleByClassDetails_report($table_data, $title) {
       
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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


        $this->excel->getActiveSheet()->setTitle('Sale by Rep Summary');
        $filename = 'Sale by Class Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of saleByClassDetails report ------------------------------
    
    
 
    
    
    
    
         
    //  ----------------------------------- saleBySiteSummary report ------------------------------
    public function get_saleBySiteSummary(  ) {
//    public function get_saleBySiteSummary( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT `Site`, SUM(`ItemTotalAmount`) AS `Amount` FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Rep= '" . $customer . "' AND ";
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
        
//        echo '<brcreate_excel_saleBySiteSummary_report>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_saleBySiteSummary_report($table_data, $title){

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


        $this->excel->getActiveSheet()->setTitle('Sale by Class Summary Report');
        $filename = 'Sale by Site Summary Report.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    } 
    

    //  -----------------------------------  end of saleBySiteSummary report ------------------------------
    
             
    //  ----------------------------------- saleBySiteDetails report ------------------------------
    public function get_saleBySiteDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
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

        $string = "SELECT * FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Rep= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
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

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `Site`, `date`, `index`,  `OrderedSerial` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    function create_excel_saleBySiteDetails_report($table_data, $title) {
       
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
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


        $this->excel->getActiveSheet()->setTitle('Sale by Rep Summary');
        $filename = 'Sale by Site Details.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //  -----------------------------------  end of saleBySiteDetails report ------------------------------


    //*****************items_sold_to_customers report**************************//

    function create_excel_items_sold_to_customersReport($table_data, $title) {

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
//        $this->excel->getActiveSheet()->getStyle('H9:H25')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:D3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:D3');


//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(12);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
//        $this->excel->getActiveSheet()->getStyle('H9:H1000')->applyFromArray($styleArray);

//        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');
//        $this->excel->getActiveSheet()->mergeCells('J5:J7');

        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray);
//        $this->excel->getActiveSheet()->getStyle('H10:I10')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Customer Code');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Type');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item Code');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Amount');
//        $this->excel->getActiveSheet()->setCellValue('J5', 'Balance');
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
                $cuscc = $t_data->CustomerCode;
                $type = $t_data->Customer;

                if ($i == 1) {  // Only For the First Row
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
////                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $cuscc);
//                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $type);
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

                    $this->excel->getActiveSheet()->getStyle('H'.$cell_no.':H'.$cell_no)->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->CustomerCode);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDes);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));
                } else { // if new type

                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $previousType);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, '');
//                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, '');


                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->ItemTotalAmount;

                    $final_total_qty += $total_qty;
                    $total_qty = 0;
                    $total_qty += $t_data->Qty;

                    $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);


                    $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->getStyle('H'.$cell_no.':H'.$cell_no)->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $cuscc);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Item);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDes);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->ItemTotalAmount, 2, '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, 2, '.', ','));


                    continue;
//                                                    break;
                }
            } // end of for loop
            $total_amount += $total_balance;
            $final_total_qty += $total_qty;


            $cell_no = $cell_no + 1;
            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . ($cell_no + 2))->getFont()->setBold(true);
//            $this->excel->getActiveSheet()->getStyle('H' . $cell_no . ':I' . ($cell_no + 2))->applyFromArray($styleArray);
//                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $previousType);
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_balance, '2', '.', ','));
//            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_balance, '2', '.', ','));
//            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, '');
//            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, '');

            $cell_no = $cell_no + 2;
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . ($cell_no + 2))->getFont()->setBold(true);
//            $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($final_total_qty, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
//            $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_amount, '2', '.', ','));

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
        }


        $this->excel->getActiveSheet()->setTitle('Items Sold to Customers');
        $filename = 'Items Sold to Customers.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    //*****************end of items_sold_to_customers report**************************//
    
     public function get_collectionDetails() {

        $from = $this->input->post('from');
        $to = $this->input->post('to');
//echo $from.'<br>'.$to;
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }

//        $Query = "CALL AR_AGING_DETAILS_NEW_2('" . $from . "','" . $to . "')";
        $Query = "CALL Collection_details('" . $from . "','" . $to . "')";

        $result = $this->db->query($Query)->result();
         $this->db->free_db_resource();
        return $result;
//        echo count($result);
        echo '<br><pre>';
        print_r($result);
        exit();
    }
     public function get_collectionSummary() {

        $from = $this->input->post('from');
        $to = $this->input->post('to');
//echo $from.'<br>'.$to;
        if ($from == ("" || NULL)) {
            $from = $this->from;
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }

//        $Query = "CALL AR_AGING_DETAILS_NEW_2('" . $from . "','" . $to . "')";
        $Query = "CALL Collection_summary('" . $from . "','" . $to . "')";

        $result = $this->db->query($Query)->result();
         $this->db->free_db_resource();
        return $result;
//        echo count($result);
        echo '<br><pre>';
        print_r($result);
        exit();
    }
    
}
// end of class

