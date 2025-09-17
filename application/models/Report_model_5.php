<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Prabhath
 * Date : 30-05-2016
---------
content
---------
* 01.invoice_detail
* 02.invoice  summary 
* 03.Grn_detail
* 04.grn summary 
* 05.GRN return detaile
* 06.grn return summary
* 07.cash invoice details
* 08.Sales return detail 
* 09. Sales Return Summary
*
*/

class Report_model_5 extends CI_Model {

    public function __construct() {
        parent::__construct();
        }

//----------------------------------------------invoice Model-----------------------------------------------------------------------  
            public function load_invoicecustomers() {       
        
        $query = "SELECT DISTINCT Customer AS cusName FROM invoise_details_view ORDER BY Customer";
        $result = $this->db->query($query)->result();
        return $result;      
        }
    
    
    public function load_invoiceclasses() {       
        $query = "SELECT DISTINCT Class AS className FROM invoise_details_view ORDER BY Class";
        $result = $this->db->query($query)->result();
        return $result;
    }

    public function load_invoicesites() {        
        
        $query = "SELECT DISTINCT Site AS siteName FROM invoise_details_view ORDER BY Site";
        $result = $this->db->query($query)->result();
        return $result;
    }
    
    
  
             public function get_invoice_detail() {
                 
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        
        if ($from == "" OR $to == NULL) {
            $from = '1900-01-01';
        }
        if ($to == "" OR $to == NULL) {
            $to = date('Y-m-d');
        }

        $string = "SELECT * FROM  invoise_details_view WHERE ";
        
        
        if ($customer != "All"  AND $customer!="" ) {
            $string .= " Customer = '" . $customer . "' AND ";
        }
        if ($class != "All" AND $class!="" ) {
            $string .= " Class = '" . $class . "' AND ";
        }
        if ($site != "All" AND $site!="" ) {
            $string .= " Site = '" . $site . "' AND ";
        }

        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `SerialNo` ";
        $result = $this->db->query($string)->result();

        return $result;
    }
    
    
    
    public function create_excel_customerinvoice($table_data, $title) {
        
//        $title is controler pass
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
        
 //---------------coloum width -----set the column for the you needed-------------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);

//--------set margin for you needed for one by one FOR column------------------------
        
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
        
//------------- set the style for column-------------------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:K5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);

//------------set column name value  you needed-----------------------------  
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item code');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Unit price');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Discount');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
        $NBT_balance =0;
        
        $total_VAT= 0;
        $VAT_balance =0;
                                        
        $total_Descount= 0;
        $Descount_balance =0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->SerialNo;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ------------------------------- 
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->SerialNo;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                    
                    $NBT_balance = $t_data->FooterNBTAmount;
                    $VAT_balance = $t_data->FooterVATAmount;
                    $total_Descount += $t_data->DiscountAmount;
                   $total_balance = $t_data->TotalAmount;
                    
                    $cell_no = $cell_no + 1;

//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->UnitPrice, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format( $t_data->DiscountAmount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->SubItemAmount, 2,'.', ','));
                    

               
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) -------------------------------------------------------------------
                        
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Nbt'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Vat'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
  
//------------------------------------------------------------------------------------------------------------------------
                       $cell_no = $cell_no + 1;
                        
                                        $total_NBT += $NBT_balance;
                                        $NBT_balance = 0;
                                        $NBT_balance =$t_data->FooterNBTAmount;
                                            
                                        $total_VAT += $VAT_balance;
                                        $VAT_balance = 0;
                                        $VAT_balance =$t_data->FooterVATAmount;
                                        
                                        $total_Descount += $Descount_balance;
                                        $Descount_balance = 0;
                                        $Descount_balance +=$t_data->DiscountAmount;
                        
                        
                        $total_amount += $total_balance;
                        $total_balance = 0;
                        $total_balance = $t_data->TotalAmount;

// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    
                   
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format($t_data->UnitPrice, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format($t_data->DiscountAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->SubItemAmount, '2', '.', ','));
                      
//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount += $Descount_balance;
            
            $total_amount += $total_balance;
//            $previousType = $type;
            
//
//--------------------------------this is a las row  values--------------------------------------------------------   
          $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'NBT'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F'. $cell_no, 'VAT'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
                        
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
//  new row
                           $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total---------------------------------------------
                        $cell_no = $cell_no + 1;
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ---------------------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
        }


        $this->excel->getActiveSheet()->setTitle('Invoice Detail');
        $filename = 'Invoice Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');


            }
//--------------------------------------invoice  summary -----------------------------------------------            
        public function get_invoice_Summary() {

            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');
            //        $catogary = 'Invoice';

            if ($from == "" OR $to == NULL) {
                $from = '1900-01-01';
            }
            if ($to == "" OR $to == NULL) {
                $to = date('Y-m-d');
            }

            $string = "SELECT * FROM  invoicesummaryreport WHERE ";
        
            if ($customer != "All"  AND  $customer!="" ) {
                $string .= " Name = '" . $customer . "' AND ";
            }
            if ($class != "All"  AND  $class!=""  ) {
                $string .= " Class = '" . $class . "' AND ";
            }
            if ($site != "All"  AND  $site!=""  ) {
                $string .= " Site = '" . $site . "' AND ";
            }
            

            // $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `OrderedSerial`";
            $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `OrderedSerial`,`SerialNo`  "; // 2022/08/10 - Ja000724
            $result = $this->db->query($string)->result();

            return $result;
        }
    
            
            
            
            
         public function excel_invoice_summary($table_data, $title) {
                    
//           $title is controler pass
            
            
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
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:H3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        
 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

//--------set margin for you needed for one by one FOR column----------------
        
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');
        
//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:I5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('G5', 'NBT');
        $this->excel->getActiveSheet()->setCellValue('H5', 'VAT');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Total');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
        $total_VAT= 0;
        $total_Amount= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->SerialNo;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ---------------
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->SerialNo;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                    $total_balance += $t_data->Total;
                    
                    $total_Amount+= $t_data->amount;
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;
                    
                    $cell_no = $cell_no + 1;
                    
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->amount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, 2,'.', ','));
//                    column bold     
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, 2,'.', ','));
            
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                        
                            $total_amount += $total_balance;
                                                    
                            $total_balance = 0;


                            $total_balance += $t_data->Total;
//                                            ----------------------------------------------------


                            $total_NBT += $t_data->NBT;
                            $total_VAT += $t_data->VAT;

                            $total_Amount+= $t_data->amount;
                                                    
  
                    
// 1 st row removig & another row 1 result set 
                    
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->amount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, 2,'.', ','));
//             column bold       
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, 2,'.', ','));
            
//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount = $Descount_balance;
                                            
            
            $total_amount += $total_balance;
            $previousType = $type;
            
                         $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_NBT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_VAT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
//           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
        }


        $this->excel->getActiveSheet()->setTitle('Invoice Summary');
        $filename = 'Invoice Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
        
            
            
            
            
            
                
            
//******************************************* Grn_detail ------------------------------------------------------------------------      
            
                   public function load_grncustomers() {
        
//        echo 'load_customers1';
                  
              $query = "SELECT DISTINCT Vender AS venderName FROM grn_details_view ORDER BY Vender";
//            $query = "SELECT venderName FROM customerlist1 WHERE venderName !='' ORDER BY venderName ";
             $result = $this->db->query($query)->result();
//               echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
            return $result;
       
                     }
    
    
            public function load_grnclasses() {
        
//        echo 'load_classes';
                   $query = "SELECT DISTINCT Class  AS className FROM grn_details_view ORDER BY Class ";
                   $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                     }

                     public function load_grnsites() {
        
//        echo 'load_sites';
                    $query = "SELECT DISTINCT Site AS siteName FROM grn_details_view ORDER BY Site";
                     $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                 }
    
                                  
          public function get_grn_detail() {
//  --------------------------------------------------------------------------               
                $from = $this->input->post('from');
                $to = $this->input->post('to');
                $customer = $this->input->post('customer');
                $class = $this->input->post('class');
                $site = $this->input->post('site');
//  --------------------------------------------------------------------------           
//              
//        echo $from.'<br>';
//          echo $to.'<br>';
//            echo $customer.'<br>';
//              echo $class.'<br>';
//                echo $site.'<br>';
//           
        if ($from == "" OR $to == NULL) {
            $from = '1900-01-01';
        }
        if ($to == "" OR $to == NULL) {
            $to = date('Y-m-d');
        }

        $string = "SELECT * FROM  grn_details_view WHERE ";
    
        if ($customer != "All"  AND  $customer!="" ) {
            $string .= " Vender = '" . $customer . "' AND ";
        }
        if ($class != "All"  AND  $class!="" ) {
            $string .= " Class = '" . $class . "' AND ";
        }
        if ($site != "All"   AND  $site!="") {
            $string .= " Site = '" . $site . "' AND ";
        }       

//        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY Vender, Date, OrderedSerial ";
        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY  OrderedSerial ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo $result[0]->typ;
//        echo '<pre>';
//        print_r($result);
//        exit();

         return $result;
    
                }
             
                
                
                public function create_excel_grn($table_data, $title) {        
//           $title is controler pass
            
            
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
        
 //---------------coloum width -----set the column for the you needed-------------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);

//--------set margin for you needed for one by one FOR column------------------------
        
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
        
//------------- set the style for column-------------------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:K5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);

//------------set column name value  you needed-----------------------------  
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item code');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Unit price');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Discount');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
         $NBT_balance =0;
                                        
         $total_VAT= 0;
         $VAT_balance =0;
          
         $total_Descount= 0;
         $Descount_balance =0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->OrderedSerial;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ------------------------------- 
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->OrderedSerial;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                  
                    $NBT_balance = $t_data->FooterNBTAmount;
                                                     
                    $VAT_balance = $t_data->FooterVATAmount;
                                                     
                    $total_Descount += $t_data->DiscountAmount;
                    
                   $total_balance = $t_data->TotalAmount;
                                                     
                    $cell_no = $cell_no + 1;

//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Vender);
//                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, 'GRN');
//                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->UnitPrice, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format( $t_data->DiscountAmount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format( $t_data->SubItemAmount, 2,'.', ','));
                    

               
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) -------------------------------------------------------------------
                        
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Nbt'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Vat ' . $previousType);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Vat'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
  
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Vat ' . $previousType);
//                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, ''); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total'); 
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  

//------------------------------------------------------------------------------------------------------------------------
//      including new line
                        $cell_no = $cell_no + 1;
                        
                       $total_NBT += $NBT_balance;
                       $NBT_balance = 0;
                       $NBT_balance =$t_data->FooterNBTAmount;
                                            
                       $total_VAT += $VAT_balance;
                       $VAT_balance = 0;
                       $VAT_balance =$t_data->FooterVATAmount;
                                        
                       $total_Descount += $Descount_balance;
                       $Descount_balance = 0;
                       $Descount_balance +=$t_data->DiscountAmount;
                         
                        
                    $total_amount += $total_balance;
                    
                    $total_balance = 0;
                     $total_balance = $t_data->TotalAmount;
// -----------------------------------------------------------------------------------------------------------------------
//  name row                   
//                    $cell_no = $cell_no + 1;
//
//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
////                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':G' . $cell_no)->applyFromArray($styleArray12);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
//-------------------------------------------------------------------------------------------------------------------------
// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Vender);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format($t_data->UnitPrice, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format($t_data->DiscountAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->SubItemAmount, '2', '.', ','));
                      
//        ---------- all looping  1row  arry 1st value   of amount 
                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount += $Descount_balance;
            
            
            $total_amount += $total_balance;
            $previousType = $type;
            
//
//--------------------------------this is a las row  values--------------------------------------------------------   
          $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'NBT'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Vat ' . $previousType);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'VAT'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
                        
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total'); 
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
//  new row
                           $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total---------------------------------------------
                        $cell_no = $cell_no + 1;
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ---------------------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
        }


        $this->excel->getActiveSheet()->setTitle('GRN detail');
        $filename = 'GRN detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
            
//------------------------------------------------grn summary -----------------------------------------------------------      
          public function get_grn_Summary() {

                $from = $this->input->post('from');
                $to = $this->input->post('to');
                $customer = $this->input->post('customer');
                $class = $this->input->post('class');
                $site = $this->input->post('site');
        //        $catogary = 'Invoice';

                if ($from == "" OR $to == NULL) {
                    $from = '1900-01-01';
                }
                if ($to == "" OR $to == NULL) {
                    $to = date('Y-m-d');
                }

                $string = "SELECT * FROM grn_report_view WHERE ";
         
                if ($customer != "All"  AND  $customer!="") {
                    $string .= " Name = '" . $customer . "' AND ";
                }
                if ($class != "All"  AND  $class!="") {
                    $string .= " Class = '" . $class . "' AND ";
                }
                if ($site != "All"  AND  $site!="") {
                    $string .= " Site = '" . $site . "' AND ";
                }
             

                $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `OrderedSerial` ";
        //        echo '<br>'. $string;
                $result = $this->db->query($string)->result();

                return $result;
            }
            
            
            
         public function create_excel_grnsummary($table_data, $title) {
                    
//           $title is controler pass
            
            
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
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:H3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        
 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

//--------set margin for you needed for one by one FOR column----------------
        
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');
        
//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:I5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('G5', 'NBT');
        $this->excel->getActiveSheet()->setCellValue('H5', 'VAT');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Total');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
        $total_VAT= 0;
        $total_Amount= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->OrderedSerial;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ---------------
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->OrderedSerial;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                    $total_balance += $t_data->Total;
                    
                    $total_Amount+= $t_data->Amount;
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;
                    
                    $cell_no = $cell_no + 1;
                    
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, 2,'.', ','));
//                    column bold     
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, 2,'.', ','));
            
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                        
                        $total_amount += $total_balance;
                                                    
                        $total_balance = 0;
                        $total_balance += $t_data->Total;
//                                            ----------------------------------------------------
                        $total_Amount+= $t_data->Amount;
                        $total_NBT += $t_data->NBT;
                        $total_VAT += $t_data->VAT;
  
                    ;
                    
// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, 2,'.', ','));
//             column bold       
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->TotalAmount, 2,'.', ','));
            
//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount = $Descount_balance;
                                            
            
            $total_amount += $total_balance;
            $previousType = $type;
           
//----------------------------------------------------------------------------------------------------------------------
//  new row
                           $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_NBT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_VAT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
//           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
        }


        $this->excel->getActiveSheet()->setTitle('GRN Summary');
        $filename = 'GRN Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
        
 // **************************************GRN return detaile model -------------------------------------------------- 
        
        public function grn_return_customers() {
        
//        echo 'load_customers1';
                  
              $query = "SELECT DISTINCT Vender AS venderName FROM grn_returns_details_view ORDER BY Vender";
//            $query = "SELECT venderName FROM customerlist1 WHERE venderName !='' ORDER BY venderName ";
             $result = $this->db->query($query)->result();
//               echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
            return $result;      
                     }    
    
            public function grn_return_classes() {     
//        echo 'load_classes';
                   $query = "SELECT DISTINCT Class  AS className FROM grn_returns_details_view ORDER BY Class ";
                   $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                     }

                     public function grn_return_sites() {        
//        echo 'load_sites';
                    $query = "SELECT DISTINCT Site AS siteName FROM grn_returns_details_view ORDER BY Site";
                     $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                 }
                 
                        public function get_grnreturn() {
                //  --------------------------------------------------------------------------               
                                $from = $this->input->post('from');
                                $to = $this->input->post('to');
                                $customer = $this->input->post('customer');
                                $class = $this->input->post('class');
                                $site = $this->input->post('site');
                //  --------------------------------------------------------------------------           
                //              
                //        echo $from.'<br>';
                //          echo $to.'<br>';
                //            echo $customer.'<br>';
                //              echo $class.'<br>';
                //                echo $site.'<br>';
                //           
                        if ($from == "" OR $to == NULL) {
                            $from = '1900-01-01';
                        }
                        if ($to == "" OR $to == NULL) {
                            $to = date('Y-m-d');
                        }

                        $string = "SELECT * FROM  grn_returns_details_view WHERE ";
                //        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

                //        $string .= " Category= '" . $catogary . "' AND ";

                        if ($customer != "All" AND $customer !="") {
                            $string .= " Vender = '" . $customer . "' AND ";
                        }
                        if ($class != "All"  AND $class !="") {
                            $string .= " Class = '" . $class . "' AND ";
                        }
                        if ($site != "All" AND $site !="") {
                            $string .= " Site = '" . $site . "' AND ";
                        }
                //        if($catogary = 'Invoice'){
                //            $string .="Category'" . $catogary. "'AND";
                //        }

                        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY Vender, Date, OrderedSerial ";
             
                        $result = $this->db->query($string)->result();
                
                         return $result;

                                }
                 
                        
                public function grn_return_detail_excel($table_data, $title){        
//           $title is controler pass            
            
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
        
 //---------------coloum width -----set the column for the you needed-------------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);

//--------set margin for you needed for one by one FOR column------------------------
        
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
        
//------------- set the style for column-------------------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:K5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);

//------------set column name value  you needed-----------------------------  
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item code');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Unit price');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Discount');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
        $NBT_balance =0;
        
        $total_VAT= 0;
        $VAT_balance =0;
                                        
        $total_Descount= 0;
        $Descount_balance =0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->OrderedSerial;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ------------------------------- 
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->OrderedSerial;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                    
                    $NBT_balance = $t_data->FooterNBTAmount;
                    $VAT_balance = $t_data->FooterVATAmount;
                    $Descount_balance += $t_data->DiscountAmount;
                   $total_balance = $t_data->TotalAmount;
                    
                    $cell_no = $cell_no + 1;

//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Vender);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->UnitPrice, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format( $t_data->DiscountAmount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, $t_data->SubItemAmount);
                    

               
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) -------------------------------------------------------------------
                        
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Nbt'); 
//                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->FooterNBTAmount, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Vat ' . $previousType);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Vat'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
  
//------------------------------------------------------------------------------------------------------------------------
                       $cell_no = $cell_no + 1;
                        
                                        $total_NBT += $NBT_balance;
                                        $NBT_balance = 0;
                                        $NBT_balance =$t_data->FooterNBTAmount;
                                            
                                        $total_VAT += $VAT_balance;
                                        $VAT_balance = 0;
                                        $VAT_balance =$t_data->FooterVATAmount;
                                        
                                        $total_Descount += $Descount_balance;
                                        $Descount_balance = 0;
                                        $Descount_balance +=$t_data->DiscountAmount;
                        
                        
                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance = $t_data->TotalAmount;

// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Vender);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format($t_data->UnitPrice, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format($t_data->DiscountAmount, 2, '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->SubItemAmount, '2', '.', ','));
                      
//        ---------- all looping  1row  arry 1st value   of amount 
                    //$previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount += $Descount_balance;
            
            $total_amount += $total_balance;
            //$previousType = $type;
            
//
//--------------------------------this is a las row  values--------------------------------------------------------   
          $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'NBT'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'VAT'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
                        
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
//  new row
                           $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total---------------------------------------------
                        $cell_no = $cell_no + 1;
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ---------------------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
        }


        $this->excel->getActiveSheet()->setTitle('GRN Return Detail');
        $filename = 'GRN Return Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
            
// ---------------------------------------------grn return summary-------------------------------------------
            
             public function get_grnReturn_summary() {
                           
                                $from = $this->input->post('from');
                                $to = $this->input->post('to');
                                $customer = $this->input->post('customer');
                                $class = $this->input->post('class');
                                $site = $this->input->post('site');
                           
                        if ($from == "" OR $to == NULL) {
                            $from = '1900-01-01';
                        }
                        if ($to == "" OR $to == NULL) {
                            $to = date('Y-m-d');
                        }

                        $string = "SELECT * FROM  grn_return_view WHERE ";
             
                        if ($customer != "All" AND $customer !="" ) {
                            $string .= " Name = '" . $customer . "' AND ";
                        }
                        if ($class != "All" AND  $class !="") {
                            $string .= " Class = '" . $class . "' AND ";
                        }
                        if ($site != "All" AND  $site !="") {
                            $string .= " Site = '" . $site . "' AND ";
                        }
               

                        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY OrderedSerial ";
             
                        $result = $this->db->query($string)->result();
                
                         return $result;

                                }
            
            
            
             public function grn_return_summary_excel($table_data, $title){        
//           $title is controler pass            
            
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
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:H3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        
 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

//--------set margin for you needed for one by one FOR column----------------
        
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');
        
//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:I5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('G5', 'NBT');
        $this->excel->getActiveSheet()->setCellValue('H5', 'VAT');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Total');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
        $total_VAT= 0;
        $total_Amount= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->OrderedSerial;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ---------------
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->OrderedSerial;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                    $total_balance += $t_data->Total;
                    
                    $total_Amount+= $t_data->Amount;
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;
                    
                    $cell_no = $cell_no + 1;
                    
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, 2,'.', ','));
//                    column bold     
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, 2,'.', ','));
            
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                        
                 $total_amount += $total_balance;

                $total_balance = 0;


                $total_balance += $t_data->Total;
  
                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_balance += $t_data->TotalAmount;
                    
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;

                    $total_Amount+= $t_data->Amount;
/// 1 st row removig & another row 1 result set 
                    
                    $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, 2,'.', ','));
//             column bold       
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, 2,'.', ','));
            
//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount = $Descount_balance;
                                            
            
            $total_amount += $total_balance;
            
//            $previousType = $type;
            
            
                       $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_NBT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_VAT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
//           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
                  }

        $this->excel->getActiveSheet()->setTitle('GRN Return Summary');
        $filename = 'GRN Return Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
            
// **************************************** cash invoice details---------------------------------------------------        
            
            public function cash_invoice_customers() {
        
//        echo 'load_customers1';
                  
              $query = "SELECT DISTINCT Customer AS cusName FROM cash_sale_details_view ORDER BY Customer";
//            $query = "SELECT venderName FROM customerlist1 WHERE venderName !='' ORDER BY venderName ";
             $result = $this->db->query($query)->result();
//               echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
            return $result;      
                     }    
    
            public function cash_invoice_classes() {     
//        echo 'load_classes';
                   $query = "SELECT DISTINCT Class  AS className FROM cash_sale_details_view ORDER BY Class ";
                   $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                     }

                     public function cash_invoice_sites() {        
//        echo 'load_sites';
                    $query = "SELECT DISTINCT Site AS siteName FROM cash_sale_details_view ORDER BY Site";
                     $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                 }
                 
                        public function get_cash_invoice() {
                //  --------------------------------------------------------------------------               
                        $from = $this->input->post('from');
                        $to = $this->input->post('to');
                        $customer = $this->input->post('customer');
                        $class = $this->input->post('class');
                        $site = $this->input->post('site');
                           
                        if ($from == "" OR $to == NULL) {
                            $from = '1900-01-01';
                        }
                        if ($to == "" OR $to == NULL) {
                            $to = date('Y-m-d');
                        }

                        $string = "SELECT * FROM  cash_sale_details_view WHERE ";
           

                        if ($customer != "All" AND $customer != ""  ) {
                            $string .= " Customer = '" . $customer . "' AND ";
                        }
                        if ($class != "All" AND $class != "") {
                            $string .= " Class = '" . $class . "' AND ";
                        }
                        if ($site != "All" AND $site != "") {
                            $string .= " Site = '" . $site . "' AND ";
                        }
                        
                        // $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY OrderedSerial ";
                        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY SerialNo "; // MHP 2021-09-29 Ja000077
             
                        $result = $this->db->query($string)->result();
                
                         return $result;

                                }
                 
                        
        public function cash_invoice_detail_excel($table_data, $title){        
//           $title is controler pass            
            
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
        
 //---------------coloum width -----set the column for the you needed-------------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);

//--------set margin for you needed for one by one FOR column------------------------
        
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
        
//------------- set the style for column-------------------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:K5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);

//------------set column name value  you needed-----------------------------  
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item code');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Unit price');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Discount');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
        $NBT_balance =0;
        
        $total_VAT= 0;
        $VAT_balance =0;
                                        
        $total_Descount= 0;
        $Descount_balance =0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->SerialNo;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ------------------------------- 
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->SerialNo;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                    
                    $NBT_balance = $t_data->FooterNBTAmount;
                    $VAT_balance = $t_data->FooterVATAmount;
                    $total_Descount = $t_data->DiscountAmount;
                    
                   $total_balance = $t_data->TotalAmount;
                    
                    $cell_no = $cell_no + 1;

//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->UnitPrice, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format( $t_data->DiscountAmount, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format( $t_data->ItemAmount,'2','.', ','));
                    

               
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) -------------------------------------------------------------------
                        
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Nbt'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Vat'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
                     $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
  
//------------------------------------------------------------------------------------------------------------------------
                       $cell_no = $cell_no + 1;
                        
                                        $total_NBT += $NBT_balance;
                                        $NBT_balance = 0;
                                        $NBT_balance =$t_data->FooterNBTAmount;
                                            
                                        $total_VAT += $VAT_balance;
                                        $VAT_balance = 0;
                                        $VAT_balance =$t_data->FooterVATAmount;
                                        
                                        $total_Descount += $Descount_balance;
                                        $Descount_balance = 0;
                                        $Descount_balance =$t_data->DiscountAmount;
                        
                        
                        $total_amount += $total_balance;
                        $total_balance = 0;
                        $total_balance = $t_data->TotalAmount;

// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format($t_data->UnitPrice, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format($t_data->DiscountAmount, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->ItemAmount, '2', '.', ','));
                      
//        ---------- all looping  1row  arry 1st value   of amount 
                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount = $Descount_balance;
            
            $total_amount += $total_balance;
            $previousType = $type;
            
//
//--------------------------------this is a las row  values--------------------------------------------------------   
          $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2) )->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'NBT'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'VAT'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
                        
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
//  new row
                           $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total---------------------------------------------
                        $cell_no = $cell_no + 1;
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ---------------------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
        }


        $this->excel->getActiveSheet()->setTitle('Cash Invoice Detail');
        $filename = 'Cash Invoice Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
            
// ---------------------------------------------cash invoice summary-------------------------------------------
            
             public function get_cash_invoice_summary() {
                           
                                $from = $this->input->post('from');
                                $to = $this->input->post('to');
                                $customer = $this->input->post('customer');
                                $class = $this->input->post('class');
                                $site = $this->input->post('site');
                           
                        if ($from == "" OR $to == NULL) {
                            $from = '1900-01-01';
                        }
                        if ($to == "" OR $to == NULL) {
                            $to = date('Y-m-d');
                        }

                        $string = "SELECT * FROM  cash_sale_view  WHERE ";
              

                

                        if ($customer != "All" AND $customer != ""  ) {
                            $string .= " Name = '" . $customer . "' AND ";
                        }
                        if ($class != "All" AND $class != ""  ) {
                            $string .= " Class = '" . $class . "' AND ";
                        }
                        if ($site != "All" AND $site != "") {
                            $string .= " Site = '" . $site . "' AND ";
                        }
               
                        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY OrderedSerial ";
             
                        $result = $this->db->query($string)->result();
                
                         return $result;

                        }
            
            
            
            
             public function Cash_invoice_summary_excel($table_data, $title){        
//           $title is controler pass            
            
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
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:H3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        
 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

//--------set margin for you needed for one by one FOR column----------------
        
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');
        
//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:I5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('G5', 'NBT');
        $this->excel->getActiveSheet()->setCellValue('H5', 'VAT');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Total');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $previousType = '';
        
        $total_NBT= 0;
        $total_VAT= 0;
        $total_Amount= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->No;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ---------------
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->No;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
//                    $total_balance += $t_data->TotalAmount;
                    $total_balance += $t_data->Total;
                    
                    $total_Amount+= $t_data->Amount;
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;
                    
                    $cell_no = $cell_no + 1;
                    
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->NBT, '2','.', ','));
//                    column bold     
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, '2','.', ','));
            
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                        
  
                    $total_amount += $total_balance;
                    $total_balance = 0;
                    
//                    $total_balance += $t_data->TotalAmount;
                    $total_balance += $t_data->Total;
//    -------------------------------------------------------------------                
//                   
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;
                    $total_Amount+= $t_data->Amount;
                    
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->No);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, '2','.', ','));
//             column bold       
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, '2','.', ','));
            
//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount = $Descount_balance;
                                            
            
            $total_amount += $total_balance;
            $previousType = $type;
            
            
                       $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_NBT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_VAT, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));
  
// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
//           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
                  }

        $this->excel->getActiveSheet()->setTitle('Cash Invoice Summary');
        $filename = 'Cash Invoice Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
                                
// ********************************************* Sales return detail--------------------------------------------------------                               
                
            public function sales_return_customers() {
        
//        echo 'load_customers1';
                  
              $query = "SELECT DISTINCT Customer AS cusName FROM sales_returns_details_view ORDER BY Customer";
//            $query = "SELECT venderName FROM customerlist1 WHERE venderName !='' ORDER BY venderName ";
             $result = $this->db->query($query)->result();
//               echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
            return $result;      
                     }    
    
            public function sales_return_classes() {     
//        echo 'load_classes';
                   $query = "SELECT DISTINCT Class  AS className FROM sales_returns_details_view ORDER BY Class ";
                   $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                     }

                     public function sales_return_sites() {        
//        echo 'load_sites';
                    $query = "SELECT DISTINCT Site AS siteName FROM sales_returns_details_view ORDER BY Site";
                     $result = $this->db->query($query)->result();
//        echo '<pre>';  print_r($result); exit();
                     return $result;
                 }
                 
                        public function get_sales_return() {
                //  --------------------------------------------------------------------------               
                                $from = $this->input->post('from');
                                $to = $this->input->post('to');
                                $customer = $this->input->post('customer');
                                $class = $this->input->post('class');
                                $site = $this->input->post('site');
                           
                        if ($from == "" OR $to == NULL) {
                            $from = '1900-01-01';
                        }
                        if ($to == "" OR $to == NULL) {
                            $to = date('Y-m-d');
                        }

                        $string = "SELECT * FROM  sales_returns_details_view WHERE ";
                //        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

                //        $string .= " Category= '" . $catogary . "' AND ";

                        if ($customer != "All" AND $customer != "") {
                            $string .= " Customer = '" . $customer . "' AND ";
                        }
                        if ($class != "All" AND $class != "") {
                            $string .= " Class = '" . $class . "' AND ";
                        }
                        if ($site != "All" AND $site != "") {
                            $string .= " Site = '" . $site . "' AND ";
                        }
                //        if($catogary = 'Invoice'){
                //            $string .="Category'" . $catogary. "'AND";
                //        }

                        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY OrderedSerial ";
             
                        $result = $this->db->query($string)->result();
                
                         return $result;

                                }
                 
                        
        public function sales_return_excel($table_data, $title){        
//           $title is controler pass            
            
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
        
 //---------------coloum width -----set the column for the you needed-------------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);

//--------set margin for you needed for one by one FOR column------------------------
        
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
        
//------------- set the style for column-------------------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:K5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);

//------------set column name value  you needed-----------------------------  
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item code');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qty');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Unit price');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Discount');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;
        
        $total_NBT= 0;
        $NBT_balance =0;
        
        $total_VAT= 0;
        $VAT_balance =0;
                                        
        $total_Descount= 0;
        $Descount_balance =0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->SerialNo;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ------------------------------- 
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->SerialNo;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
                    
                    $NBT_balance = $t_data->FooterNBTAmount;
                    $VAT_balance = $t_data->FooterVATAmount;
                    $Descount_balance += $t_data->DiscountAmount;
                    
                   $total_balance = $t_data->TotalAmount;
                    
                    $cell_no = $cell_no + 1;

//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->UnitPrice, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format( $t_data->DiscountAmount, '2','.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format( $t_data->SubItemAmount,'2','.', ','));
                    

               
                    } else { // if new type 
                    //
//-------------all(looping row removing last row) -------------------------------------------------------------------
                        
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Nbt'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Vat'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
                     $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
  
//------------------------------------------------------------------------------------------------------------------------
                       $cell_no = $cell_no + 1;
                        
                                        $total_NBT += $NBT_balance;
                                        $NBT_balance = 0;
                                        $NBT_balance =$t_data->FooterNBTAmount;
                                            
                                        $total_VAT += $VAT_balance;
                                        $VAT_balance = 0;
                                        $VAT_balance =$t_data->FooterVATAmount;
                                        
                                        $total_Descount += $Descount_balance;
                                        $Descount_balance = 0;
                                        $Descount_balance +=$t_data->DiscountAmount;
                        
                        
                        $total_amount += $total_balance;
                        $total_balance = 0;
                        $total_balance += $t_data->TotalAmount;

// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format($t_data->UnitPrice, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format($t_data->DiscountAmount, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->SubItemAmount, '2', '.', ','));
                      
//        ---------- all looping  1row  arry 1st value   of amount 
                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT = $NBT_balance;
            $total_VAT = $VAT_balance;
            $total_Descount = $Descount_balance;
            
            $total_amount += $total_balance;
            $previousType = $type;
            
//
//--------------------------------this is a las row  values--------------------------------------------------------   
          $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2) )->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'NBT'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
  
//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . ($cell_no + 2))->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'VAT'); 
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));
                        
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));
  
//----------------------------------------------------------------------------------------------------------------------
//  new row
                           $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total---------------------------------------------
                        $cell_no = $cell_no + 1;
                        $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_amount, 2, '.', ','));
  
// ---------------------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
           $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
        }


        $this->excel->getActiveSheet()->setTitle('Sales Return Detail');
        $filename = 'Sales Return Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
            
//---------------------------------------------Sales Return Summary------------------------------------            
            
           public function get_sales_return_summary() {
                           
                                $from = $this->input->post('from');
                                $to = $this->input->post('to');
                                $customer = $this->input->post('customer');
                                $class = $this->input->post('class');
                                $site = $this->input->post('site');
                           
                        if ($from == "" OR $to == NULL) {
                            $from = '1900-01-01';
                        }
                        if ($to == "" OR $to == NULL) {
                            $to = date('Y-m-d');
                        }

                        $string = "SELECT * FROM  sales_return_view WHERE ";
                //        $Query = "SELECT `cusName`, SUM(`Amount`) AS `Amount` FROM vendordetails WHERE `date` BETWEEN '" .$from. "' AND '" .$to."' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

                //        $string .= " Category= '" . $catogary . "' AND ";

                        if ($customer != "All") {
                            $string .= " Name = '" . $customer . "' AND ";
                        }
                        if ($class != "All") {
                            $string .= " Class = '" . $class . "' AND ";
                        }
                        if ($site != "All") {
                            $string .= " Site = '" . $site . "' AND ";
                        }
                //        if($catogary = 'Invoice'){
                //            $string .="Category'" . $catogary. "'AND";
                //        }

                        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY OrderedSerial ";
             
                        $result = $this->db->query($string)->result();
                
                         return $result;

                                }
            
            
            
            
             public function sales_return_summary_excel($table_data, $title){        
//           $title is controler pass            
            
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
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:H3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:H3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);
        
 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);

//--------set margin for you needed for one by one FOR column----------------
        
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        $this->excel->getActiveSheet()->mergeCells('F5:F7');
        $this->excel->getActiveSheet()->mergeCells('G5:G7');
        $this->excel->getActiveSheet()->mergeCells('H5:H7');
        $this->excel->getActiveSheet()->mergeCells('I5:I7');
        
//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:I7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:I5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:I5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Amount');
        $this->excel->getActiveSheet()->setCellValue('G5', 'NBT');
        $this->excel->getActiveSheet()->setCellValue('H5', 'VAT');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Total');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_amount2 = 0;
        $total_balance = 0;
        $total_balance2 = 0;

        $total_NBT= 0;
        $total_VAT= 0;
        $total_Amount= 0;
        $total_Amount2= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->Name;
                   
//                set the id 
                if ($i == 1) {  
                    
//------------- Only For the First Row 1st result  empty cell row ---------------
                    
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }
                
//----------------- end of first row reult set ----------------------------------
                
                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->Name;
                
//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {
                    
//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator
                    
//                    $total_balance += $t_data->TotalAmount;
                    $total_balance += $t_data->Amount;
                    $total_balance2 += $t_data->Total;

                    $total_Amount+= $t_data->Amount;
                    $total_Amount2+= $t_data->Total;
//                    $total_Amount+= $t_data->UnitPrice;
//                    $total_NBT += $t_data->FooterNBTAmount;
//                    $total_VAT += $t_data->FooterVATAmount;
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;
                    
                    $cell_no = $cell_no + 1;
                    
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------
                    
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
//                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->UnitPrice, 2,'.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->FooterNBTAmount, 2,'.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->FooterVATAmount, 2,'.', ','));
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('F' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('G' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('H' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');
//                    column bold     
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

                    } else { // if new type 
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                        
  
                    $total_amount += $total_balance;
                    $total_balance = 0;
                    $total_amount2 += $total_balance2;
                    $total_balance2 = 0;

//                    $total_balance += $t_data->TotalAmount;
                    $total_balance += $t_data->Amount;
                    $total_balance2 += $t_data->Total;
//    -------------------------------------------------------------------
//                    $total_Amount+= $t_data->UnitPrice;
//                    $total_NBT += $t_data->FooterNBTAmount;
//                    $total_VAT += $t_data->FooterVATAmount;
                    $total_Amount+= $t_data->Amount;
                    $total_Amount2+= $t_data->Total;
                    $total_NBT += $t_data->NBT;
                    $total_VAT += $t_data->VAT;
                    
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->Amount, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('F' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('G' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('H' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

//             column bold
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Total, '2','.', ','));
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');


//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }
             
            } // end of for loop 
            
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
            $total_Descount = $Descount_balance;
                                            
            
            $total_amount += $total_balance;
            $total_amount2 += $total_balance2;
            $previousType = $type;
            
            
                       $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
                    
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount,'2','.',','));
                    $this->excel->getActiveSheet()->getStyle('F' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_NBT,'2','.',','));
                    $this->excel->getActiveSheet()->getStyle('G' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_VAT,'2','.',','));
                    $this->excel->getActiveSheet()->getStyle('H' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount2,'2','.',','));
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no)->getNumberFormat()->setFormatCode('#,##0.00');

  
// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder
                    
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
//           $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//           $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            
                  }

        $this->excel->getActiveSheet()->setTitle('Sales Return Summary');
        $filename = 'Sales Return Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }
            
            

    }
