<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/*

/*
 * Developer : prabhath
 * Date : 30-05-2016
---------
content
---------
 * 1bill - Bill detail
 * 1bill2 - Bill summary
 * issue1 - issue note detail
 * issue2 - issue note summary
 * journal  - Journal_detail
 * write - Write_Cheque_detail
 * Diposit - Diposit detail
 * Stock -  Stock_transfer_detail
 *  
 */



class Report_model_6 extends CI_Model {

    public function __construct() {
        parent::__construct();
        }
    
    public function Diposit_to_accounts(){
        return $this->db->query("SELECT * FROM chartaccount WHERE ( accountType='Bank')")->result();
    }

    public function getAccountsList($wc_Type){
        return $this->db->query("SELECT * FROM chartaccount WHERE ( accountType='Bank' AND wc_type='$wc_Type')")->result();
    }

    public function get_cash_book_report($from,$to,$account){

        $this->load->model("Average_cost_model");
        $this->Average_cost_model->get_report();

        $sql  =   "CALL Gen_ledger_new_20211203('$from','$to','$account','Bank','Write Cheque');";
        $result = $this->db->query($sql)->result();

        $this->db->free_db_resource();
        return $result;

    }

    public function get_petty_cash_report($from,$to,$account){
        $this->load->model("Average_cost_model");
        $this->Average_cost_model->get_report();

        $sql  =   "CALL Gen_ledger_new_20211203('$from','$to','$account','Bank','Petty Cash');";
        $result = $this->db->query($sql)->result();

        $this->db->free_db_resource();
        return $result;
    }


//--------------------------------1bill------------------------------------------        
                public function billName() {

               $query = "SELECT DISTINCT VendorName AS cusName FROM billreportview ORDER BY VendorName";
               $result = $this->db->query($query)->result();
                 return $result;
               }


           public function bill_classes() {

               $query = "SELECT DISTINCT Class AS className FROM billreportview ORDER BY Class";
               $result = $this->db->query($query)->result();
          return $result;
           }

           public function bill_sites() {

               $query = "SELECT DISTINCT Site AS siteName FROM billreportview ORDER BY Site";
             //        $query = "SELECT `footer_cmb` FROM invoice4 WHERE `footer_cmb` !='' ORDER BY `footer_cmb` ";
               $result = $this->db->query($query)->result();
             return $result;
           }



                    public function get_bill_detail() {

               $from = $this->input->post('from');
               $to = $this->input->post('to');
               $customer = $this->input->post('customer');
               $class = $this->input->post('class');
               $site = $this->input->post('site');
       //        $catogary = 'Invoice';

               if ($from == "" OR $from == NULL) {
                   $from = '1900-01-01';
               }
               if ($to == "" OR $to == NULL) {
                   $to = date('Y-m-d');
               }

               $string = "SELECT * FROM  billreportview WHERE ";

                    if ($customer != "All" AND $customer!="") {
                        $string .= " VendorName = '" . $customer . "' AND ";
                    }
                    if ($class != "All" AND $class!="") {
                        $string .= " Class = '" . $class . "' AND ";
                    }
                    if ($site != "All" AND $site!="") {
                        $string .= " Site = '" . $site . "' AND ";
                    }

               $string .= " BillDate  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY `TransactionNo` ";
       //        echo '<br>'. $string;
               $result = $this->db->query($string)->result();

               return $result;
           }




             public function bill_detail_excel($table_data, $title){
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
        $this->excel->getActiveSheet()->setCellValue('A5', 'Transaction No');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Bill No');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Bill Date');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Rep');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Vendor Name');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Account');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Amount');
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
                $type = $t_data->VendorName;

//                set the id 
                if ($i == 1) {

//------------- Only For the First Row 1st result  empty cell row ---------------

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->VendorName;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

//                    $total_balance += $t_data->Amount;
//                    $total_balance = 0; for the loop calculator

//                    $total_balance += $t_data->TotalAmount;
                    $total_balance += $t_data->Amount;



                    $cell_no = $cell_no + 1;

//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->TransactionNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->BillNo);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->BillDate);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Rep);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Account);
//                      column bold     
                    $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Amount, '2','.', ','));

                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------


                    $total_amount += $total_balance;
                    $total_balance = 0;

//                    $total_balance += $t_data->TotalAmount;
                    $total_balance += $t_data->Amount;
//    -------------------------------------------------------------------                
//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                     $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->TransactionNo);
                     $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->BillNo);
                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->BillDate);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Rep);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $type);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Account);
//                      column bold     
                     $this->excel->getActiveSheet()->getStyle('I' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no,number_format( $t_data->Amount, '2','.', ','));

//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }

            } // end of for loop 



            $total_amount += $total_balance;
            $previousType = $type;


                       $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($total_amount, '2', '.', ','));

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


                  }

        $this->excel->getActiveSheet()->setTitle('Bill Detail');
        $filename = 'Bill Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }




//---------------------------- 1bill2 - Bill summary-------------------------------------------
             /*
                SELECT VendorName, SUM(Amount)As TotalAmount FROM `stock`.`billreportview`
                GROUP BY VendorName ;

             */
         public function get_bill_summary() {

               $from = $this->input->post('from');
               $to = $this->input->post('to');
               $customer = $this->input->post('customer');
//               $class = $this->input->post('class');
//               $site = $this->input->post('site');
       //        $catogary = 'Invoice';

               if ($from == "" OR $to == NULL) {
                   $from = '1900-01-01';
               }
               if ($to == "" OR $to == NULL) {
                   $to = date('Y-m-d');
               }

               $string = "SELECT VendorName, SUM(Amount)As TotalAmount,TransactionNo FROM billreportview  WHERE";

                    if ($customer != "All" AND $customer!="") {
                        $string .= " VendorName = '" . $customer . "' AND ";
                    }
//                    if ($class != "All") {
//                        $string .= " Class = '" . $class . "' AND ";
//                    }
//                    if ($site != "All") {
//                        $string .= " Site = '" . $site . "' AND ";
//                    }

               $string .= " BillDate  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY VendorName ";
       //        echo '<br>'. $string;
               $result = $this->db->query($string)->result();

               return $result;
           }




             public function bill_summary_excel($table_data, $title){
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



        $this->excel->getActiveSheet()->getStyle('A3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A3:B3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('A3:B3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);

 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);

//--------set margin for you needed for one by one FOR column----------------

        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');

//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:B7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:B5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:B5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Vendor Name');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;


        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->VendorName;

//                set the id 
                if ($i == 1) {

//------------- Only For the First Row 1st result  empty cell row ---------------

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->VendorName;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

                    $total_balance += $t_data->TotalAmount;



                    $cell_no = $cell_no + 1;

//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no,number_format( $t_data->TotalAmount, '2','.', ','));

                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------


                    $total_amount += $total_balance;
                    $total_balance = 0;

//                    $total_balance += $t_data->TotalAmount;
                    $total_balance += $t_data->TotalAmount;
//    -------------------------------------------------------------------                
//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no,number_format( $t_data->TotalAmount, '2','.', ','));

//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }

            } // end of for loop 



            $total_amount += $total_balance;
            $previousType = $type;


                       $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');
                  $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, number_format($total_amount, '2', '.', ','));

// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray6); // ALIGN LEFT

                  }

        $this->excel->getActiveSheet()->setTitle('Bill Summary');
        $filename = 'Bill Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');


            }

//----------------------------------issue1 - issue note detail---------------------------------------   

                public function IssueNote_Customer() {

               $query = "SELECT DISTINCT Customer AS cusName FROM issue_note_details_view ORDER BY Customer";
               $result = $this->db->query($query)->result();
               return $result;
               }


           public function IssueNote_classes() {

               $query = "SELECT DISTINCT Class AS className FROM issue_note_details_view ORDER BY Class";
               $result = $this->db->query($query)->result();
               return $result;
           }

           public function IssueNote_sites() {

               $query = "SELECT DISTINCT Site AS siteName FROM issue_note_details_view ORDER BY Site";
               $result = $this->db->query($query)->result();
               return $result;
           }



                    public function get_issue_note_detail() {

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

               $string = "SELECT * FROM  issue_note_details_view WHERE ";
            //    $string = "SELECT * FROM  issue_note_details_view WHERE (SerialNo <>  '0') AND "; // MHP (2021/09/29) Ja000089

                    if ($customer != "All" AND $customer!="") {
                        $string .= " Customer = '" . $customer . "' AND ";
                    }
                    if ($class != "All" AND $class!="" ) {
                        $string .= " Class = '" . $class . "' AND ";
                    }
                    if ($site != "All" AND $site!="" ) {
                        $string .= " Site = '" . $site . "' AND ";
                    }

               $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY id  "; // MHP (2021/09/29) Ja000089
            //    $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY OrderedSerial ";
               $result = $this->db->query($string)->result();

               return $result;
           }




             public function issue_note_detail_excel($table_data, $title){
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
        $this->excel->getActiveSheet()->getStyle('B3:J3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:J3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:J3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);

 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(30);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);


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
        $this->excel->getActiveSheet()->mergeCells('J5:J7');
        $this->excel->getActiveSheet()->mergeCells('K5:K7');


//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:K7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:K5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item Code');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Qnt');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Unit Price');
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

//------------- Only For the First Row 1st result  empty cell row ---------------

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->SerialNo;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

                    $NBT_balance = $t_data->FooterNBTAmount;

                     $VAT_balance = $t_data->FooterVATAmount;

                     $Descount_balance += $t_data->DiscountAmount;

                      $total_balance = $t_data->TotalAmount;


                    $cell_no = $cell_no + 1;
//                    $cell_no = $cell_no + 1;
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

                     $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                     $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no,$t_data->Customer);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->UnitPrice);
                     $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format( $t_data->DiscountAmount, '2','.', ','));
                        //column bold
                    $this->excel->getActiveSheet()->getStyle('K' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no,number_format( $t_data->SubItemAmount, '2','.', ','));

                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'NBT');
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));

//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'VAT');
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));

//----------------------------------------------------------------------------------------------------------------------
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));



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
//    -------------------------------------------------------------------                
//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->SerialNo);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no,$t_data->Customer);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                    $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->ItemCode);
                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->ItemDescription);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Qty);
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->UnitPrice);
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no,number_format( $t_data->DiscountAmount, '2','.', ','));
//                      column bold     
                    $this->excel->getActiveSheet()->getStyle('K' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no,number_format( $t_data->SubItemAmount, '2','.', ','));
//                    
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
         $previousType = $type;

//

                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'NBT');
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));

//---------------------new cell row with  total view removing last row total ----------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'VAT');
  /* new edit*/     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($VAT_balance, '2', '.', ','));

//----------------------------------------------------------------------------------------------------------------------
                        $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_balance, '2', '.', ','));


                    $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':K'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');

                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_amount, '2', '.', ','));

// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray5); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray_center); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT          

                  }

        $this->excel->getActiveSheet()->setTitle('Issue Note Detail');
        $filename = 'Issue Note Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }


//---------------------------------- issue2 - issue note summary -----------------------------------------

             public function get_issue_note_summary() {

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

               $string = "SELECT * FROM  issue_notes_summary WHERE ";

                    if ($customer != "All" AND $customer!="") {
                        $string .= " Name = '" . $customer . "' AND ";
                    }
                    if ($class != "All" AND $class!="" ) {
                        $string .= " Class = '" . $class . "' AND ";
                    }
                    if ($site != "All" AND $site!="" ) {
                        $string .= " Site = '" . $site . "' AND ";
                    }

               $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY OrderedSerial ";
       //        echo '<br>'. $string;
               $result = $this->db->query($string)->result();

               return $result;
           }




             public function issue_note_summary_excel($table_data, $title){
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
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(10);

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

//------------- Only For the First Row 1st result  empty cell row ---------------

                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->OrderedSerial;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

                    $Amount1_balance += $t_data->amount;
                    $NBT_balance += $t_data->NBT;

                    $VAT_balance += $t_data->VAT;

//                     $Descount_balance += $t_data->DiscountAmount;

                     $total_balance += $t_data->Total;

//                      $total_balance += $t_data->UnitPrice+$NBT_balance+$VAT_balance;


                    $cell_no = $cell_no + 1;
//                    $cell_no = $cell_no + 1;
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->amount, '2','.', ','));
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, '2','.', ','));
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, '2','.', ','));
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->Total, '2','.', ','));

                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
//                    $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':M' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
//                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($VAT_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('M' . $cell_no, number_format($total_balance, '2', '.', ','));
//                        
                      $cell_no = $cell_no + 1;

               $total_Amount1 +=$Amount1_balance;
               $Amount1_balance =0;
               $Amount1_balance += $t_data->amount;


            $total_NBT += $NBT_balance;
            $NBT_balance = 0;
            $NBT_balance +=$t_data->NBT;

            $total_VAT += $VAT_balance;
            $VAT_balance = 0;
            $VAT_balance +=$t_data->VAT;

//            $total_Descount += $Descount_balance;
//            $Descount_balance = 0;
//            $Descount_balance +=$t_data->DiscountAmount;
//                        

            $total_amount += $total_balance;
            $total_balance = 0;
            $total_balance += $t_data->Total;
//            $total_balance += $t_data->UnitPrice+$NBT_balance+$VAT_balance;
//    -------------------------------------------------------------------                
//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Type);
                     $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $t_data->OrderedSerial);
                     $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $t_data->Date);
                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($t_data->amount, '2','.', ','));
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($t_data->NBT, '2','.', ','));
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($t_data->VAT, '2','.', ','));
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->Total, '2','.', ','));

//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }

            } // end of for loop 

            $total_Amount1 += $Amount1_balance ;
            $total_NBT += $NBT_balance;
            $total_VAT += $VAT_balance;
//            $total_Descount = $Descount_balance;

            $total_amount += $total_balance;
//            $previousType = $type;

//

//                       $cell_no = $cell_no + 1;
//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':M' . $cell_no)->getFont()->setBold(true);
//                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, 'Total');
//                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($Descount_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($NBT_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($VAT_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('M' . $cell_no, number_format($total_balance, '2', '.', ','));
//                    
                    $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');
//                    
                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount1, '2', '.', ','));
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
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT

                  }

        $this->excel->getActiveSheet()->setTitle('Issue Note Summary');
        $filename = 'Issue Note Summary.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }

// ******************************** journal  - Journal_detail -----------------------------

            public function Journal_name() {

               $query = "SELECT DISTINCT Name AS cusName FROM journaldetailreportview ORDER BY Name";
               $result = $this->db->query($query)->result();
               return $result;
               }


           public function Journal_classes() {
               $query = "SELECT DISTINCT Class AS className FROM journaldetailreportview ORDER BY Class";
               $result = $this->db->query($query)->result();
               return $result;
           }

           public function Journal_sites() {
       //        echo 'load_sites';

               $query = "SELECT DISTINCT Site AS siteName FROM journaldetailreportview ORDER BY Site";
               $result = $this->db->query($query)->result();
               return $result;
           }



                    public function get_journal_detail() {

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

               $string = "SELECT * FROM  journaldetailreportview  WHERE ";

                    if ($customer != "All" AND $customer!="" ) {
                        $string .= " Name = '" . $customer . "' AND ";
                    }
                    if ($class != "All" AND $class!="" ) {
                        $string .= " Class = '" . $class . "' AND ";
                    }
                    if ($site != "All"  AND $site!="" ) {
                        $string .= " Site = '" . $site . "' AND ";
                    }

               $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY Number ";
       //        echo '<br>'. $string;
               $result = $this->db->query($string)->result();

               return $result;
           }




             public function journal_detail_excel($table_data, $title){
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
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(10);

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
        $this->excel->getActiveSheet()->setCellValue('D5', 'Memo');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Account');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Debit');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Credit');
//        $this->excel->getActiveSheet()->setCellValue('J5', 'Discount');
//        $this->excel->getActiveSheet()->setCellValue('K5', 'NBT');
//        $this->excel->getActiveSheet()->setCellValue('L5', 'VAT');
//        $this->excel->getActiveSheet()->setCellValue('M5', 'Amount');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;

        $Debit_balance =0;
        $total_Debit= 0;

        $Credit_balance =0;
        $total_Credit= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $type = $t_data->Number;
                $Date = $t_data->Date;

//                set the id 
                if ($i == 1) {

//------------- Only For the First Row 1st result  empty cell row ---------------

//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $Date);

                    }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->Customer;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

                    $Debit_balance += $t_data->Debit;

                    $Credit_balance += $t_data->Credit;


                    $cell_no = $cell_no + 1;
//                    $cell_no = $cell_no + 1;
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no,$t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->HeaderMemo);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Account);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no,  number_format($t_data->Debit,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->Credit,'2','.',','));

                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($Debit_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($Credit_balance, '2', '.', ','));

                      $cell_no = $cell_no + 1;

            $Debit_balance = 0;
            $Debit_balance +=$t_data->Debit;

//          $total_Credit += $Credit_balance;
            $Credit_balance = 0;
            $Credit_balance +=$t_data->Credit;

//    -------------------------------------------------------------------                
                 $cell_no = $cell_no + 1;
                   $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $Date);

//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
//                  
                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no,$t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->HeaderMemo);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Account);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no,  number_format($t_data->Debit,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->Credit,'2','.',','));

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

//

                    $cell_no = $cell_no + 1;
                     $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($Debit_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($Credit_balance, '2', '.', ','));

                    $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;

//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
//                    
//                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_NBT, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_VAT, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));

// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); //  ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); //  ALIGN RIGHT

                  }

        $this->excel->getActiveSheet()->setTitle('Journal Detail');
        $filename = 'Journal Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }


//****************************************** write - Write_Cheque_detaile ----------------------------------------------------
        
    public function get_all_customers_vendors_otherNames(){
        $sql ="SELECT 
                    vendernum AS `Number`,
                    venderName AS Name 
                FROM `customerlist1` 
                WHERE venderName IS NOT NULL
                
                UNION ALL 
                
                SELECT 
                    cusnum AS `Number`,
                    cusName AS Name 
                FROM `vender1` 
                WHERE cusName IS NOT NULL
                
                UNION ALL 
                
                SELECT 
                    id AS `Number`,
                    NAME AS Name 
                FROM `other_names` 
                WHERE NAME IS NOT NULL";
        return $this->db->query($sql)->result();
    }

    public function get_all_vendors(){

        $sql ="SELECT vendernum,venderName AS Name FROM `customerlist1` WHERE venderName IS NOT NULL";
        return $this->db->query($sql)->result();
    }

    public function get_all_customers(){

        $sql ="SELECT cusnum,cusName AS Name FROM vender1 WHERE cusName IS NOT NULL";
        return $this->db->query($sql)->result();
    }

    public function get_all_otherNames(){

        $sql ="SELECT id,NAME as Name FROM `other_names` WHERE NAME IS NOT NULL";
        return $this->db->query($sql)->result();
    }
             public function WriteCheque_name() {

               $query = "SELECT DISTINCT ExpenseName AS cusName FROM writechequeview ORDER BY ExpenseName";
               $result = $this->db->query($query)->result();
       //        echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
               return $result;
               }


           public function WriteCheque_classes() {
       //        echo 'load_classes';
               $query = "SELECT DISTINCT ExpenseClass AS className FROM writechequeview ORDER BY ExpenseClass";
               $result = $this->db->query($query)->result();
       //        echo '<pre>';  print_r($result); exit();
               return $result;
           }

           public function WriteCheque_sites() {
       //        echo 'load_sites';

               $query = "SELECT DISTINCT ExpenseSite AS siteName FROM writechequeview ORDER BY ExpenseSite";
       //        $query = "SELECT `footer_cmb` FROM invoice4 WHERE `footer_cmb` !='' ORDER BY `footer_cmb` ";
               $result = $this->db->query($query)->result();
       //        echo '<pre>';  print_r($result); exit();
               return $result;
           }



        public function get_WriteCheque_detail() {
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $category = $this->input->post('category');
            $names = $this->input->post('names');
            // $class = $this->input->post('class');
            // $site = $this->input->post('site');
            // $catogary = 'Invoice';
            if ($from == "" OR $to == NULL) {
                $from = '1900-01-01';
            }
            if ($to == "" OR $to == NULL) {
                $to = date('Y-m-d');
            }
            $string = "SELECT * FROM  writechequeview  WHERE ";
            if ($category != "All" AND $category!=""  ) {
                $string .= " Type = '" . $category . "' AND ";
            }
            if ($names != "Select" AND $names!="" AND $names!="All") {
                $string .= " VenCus = '" . $names . "' AND ";
            }
            $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY Number ";
            $result = $this->db->query($string)->result();
            return $result;
        }




             public function writeCheque_detail_excel($table_data, $title){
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
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(20);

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
        $this->excel->getActiveSheet()->mergeCells('J5:J7');
        $this->excel->getActiveSheet()->mergeCells('K5:K7');
        $this->excel->getActiveSheet()->mergeCells('L5:L7');
        $this->excel->getActiveSheet()->mergeCells('M5:M7');
        $this->excel->getActiveSheet()->mergeCells('N5:N7');
        $this->excel->getActiveSheet()->mergeCells('O5:O7');

//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:O7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:O5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:O5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Number');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Cheque No');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Cheque Date');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Memo');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Item');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Item Description');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Account');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('L5', 'Rep');
        $this->excel->getActiveSheet()->setCellValue('M5', 'Sales Price');
        $this->excel->getActiveSheet()->setCellValue('N5', 'Debit');
        $this->excel->getActiveSheet()->setCellValue('O5', 'Credit');
//        $total_amount = 0;

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;

        $Debit_balance =0;
        $total_Debit= 0;

        $Credit_balance =0;
        $total_Credit= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $Date = $t_data->Date;
                $type = $t_data->Number;
                $name = $t_data->Name;

//                set the id 
                if ($i == 1) {

//------------- Only For the First Row 1st result  empty cell row ---------------

//                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $Date);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $name);

                    }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->Number;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

                    $Debit_balance += $t_data->ExpenseDebitAmount;

                    $Credit_balance += $t_data->HeaderCreditAmount;


                    $cell_no = $cell_no + 1;
//                    $cell_no = $cell_no + 1;
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

//                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no,$t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->ChequeNO);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->ChequeDate);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->HeaderMemo);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Description);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->ItemAccount);
                     $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, $t_data->HeaderClass);
                     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, $t_data->HeaderSite);
                     $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, $t_data->HeaderRep);
                     $this->excel->getActiveSheet()->setCellValue('M' . $cell_no, number_format($t_data->ItemDebitAmount,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('N' . $cell_no, number_format($t_data->ExpenseDebitAmount,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('O' . $cell_no, number_format($t_data->HeaderCreditAmount,'2','.',','));
//                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($t_data->Credit,'2','.',','));

                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':O'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':O' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('N' . $cell_no, number_format($Debit_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('O' . $cell_no, number_format($Credit_balance, '2', '.', ','));

                      $cell_no = $cell_no + 1;

            $Debit_balance = 0;
            $Debit_balance +=$t_data->ExpenseDebitAmount;

//          $total_Credit += $Credit_balance;
            $Credit_balance = 0;
            $Credit_balance +=$t_data->HeaderCreditAmount;

//    -------------------------------------------------------------------                
                 $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $Date);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $name);

//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
//                  
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->ChequeNO);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->ChequeDate);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->HeaderMemo);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Item);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Description);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->ItemAccount);
                     $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, $t_data->HeaderClass);
                     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, $t_data->HeaderSite);
                     $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, $t_data->HeaderRep);
                     $this->excel->getActiveSheet()->setCellValue('M' . $cell_no, number_format($t_data->ItemDebitAmount,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('N' . $cell_no, number_format($t_data->ExpenseDebitAmount,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('O' . $cell_no, number_format($t_data->HeaderCreditAmount,'2','.',','));
//                   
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

//

                    $cell_no = $cell_no + 1;
//                     $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':O'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':O' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('N' . $cell_no, number_format($Debit_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('O' . $cell_no, number_format($Credit_balance, '2', '.', ','));

                    $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;

//                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total'); 
//                    
//                    $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($total_Amount, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, number_format($total_NBT, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, number_format($total_VAT, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, number_format($total_amount, '2', '.', ','));

// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); //  ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray_center); //  ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray_center); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray_center); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('L8:L' . $cell_no)->applyFromArray($styleArray_center); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('M8:M' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('N8:N' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('O8:O' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//           
                  }

        $this->excel->getActiveSheet()->setTitle('Write Cheque Detail');
        $filename = 'Write Cheque Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }


// ***************************** Diposit - Diposit detail------------------------------------------------------  

             public function Diposit_name() {

               $query = "SELECT DISTINCT Name AS cusName FROM depositreportview ORDER BY Name";
               $result = $this->db->query($query)->result();
       //        echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
               return $result;
               }


           public function Diposit_classes() {
               $query = "SELECT DISTINCT Class AS className FROM depositreportview ORDER BY Class";
               $result = $this->db->query($query)->result();
               return $result;
           }

           public function Diposit_sites() {

               $query = "SELECT DISTINCT Site AS siteName FROM depositreportview ORDER BY Site";
               $result = $this->db->query($query)->result();
               return $result;
           }



        public function get_Diposit_detail() {

            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');
            $dipositAccount = $this->input->post('dipositAccount');
            $form_type = $this->input->post('form_type');
            //        $catogary = 'Invoice';

            if ($from == "" OR $to == NULL) {
                $from = date('Y-m-01');
            }
            if ($to == "" OR $to == NULL) {
                $lastday = date('t',strtotime(date('Y-m-d')));
                $to = date('Y-m-'.$lastday);
            }

            $string = "SELECT * FROM  depositreportview_new  WHERE ";

                 if ($customer != "All" AND $customer!="") {
                     $string .= " Name = '" . $customer . "' AND ";
                 }
                 if ($class != "All" AND $class!=""   ) {
                     $string .= " Class = '" . $class . "' AND ";
                 }
                 if ($site != "All" AND $site!=""   ) {
                     $string .= " Site = '" . $site . "' AND ";
                 }
                 if ($dipositAccount != "All" AND $dipositAccount!=""   ) {
                     $string .= " DepositTo = '" . $dipositAccount . "' AND ";
                 }
                 if ($form_type != "All" AND $form_type!=""   ) {
                     $string .= " Type1 = '" . $form_type . "' AND ";
                 }
            $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY date,serialNo ";
            //        echo '<br>'. $string;
            $result = $this->db->query($string)->result();

            return $result;
        }




             public function diposit_detail_excel($table_data, $title){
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
        $this->excel->getActiveSheet()->getStyle('B3:K3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:K3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:K3');

//            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
        $this->excel->getActiveSheet()->setCellValue('B' . 3, $title);

 //---------------coloum width -----set the column for the you needed--------

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
//        $this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);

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
        $this->excel->getActiveSheet()->mergeCells('J5:J7');
        $this->excel->getActiveSheet()->mergeCells('K5:K7');
        $this->excel->getActiveSheet()->mergeCells('L5:L7');
//        $this->excel->getActiveSheet()->mergeCells('M5:M7');

//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:L7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Deposit No');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Payment Method');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Cheque No');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Name');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Memo');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('H5', 'Site');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Rep');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Account');
        $this->excel->getActiveSheet()->setCellValue('K5', 'Debit');
        $this->excel->getActiveSheet()->setCellValue('L5', 'Credit');
//        $this->excel->getActiveSheet()->setCellValue('M5', 'Sales Price');

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_amount = 0;
        $total_balance = 0;

        $Debit_balance =0;
        $total_Debit= 0;

        $Credit_balance =0;
        $total_Credit= 0;

        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
                $Date = $t_data->date;
                $type = $t_data->serialNo;

//                set the id
                if ($i == 1) {

//------------- Only For the First Row 1st result  empty cell row ---------------

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $Date);
//
                    }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->serialNo;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

                    $Debit_balance += $t_data->Debit;

                    $Credit_balance += $t_data->Credit;


                    $cell_no = $cell_no + 1;
//                    $cell_no = $cell_no + 1;
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

//                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no,$t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->payMethod);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->ChequeNo);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->memo);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->Rep);
                     $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, $t_data->fromAccount);
                     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->Debit,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($t_data->Credit,'2','.',','));
//
                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':L'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':L' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($Debit_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($Credit_balance, '2', '.', ','));

                      $cell_no = $cell_no + 1;

            $total_Debit += $Debit_balance;
            $Debit_balance = 0;
            $Debit_balance +=$t_data->Debit;

            $total_Credit += $Credit_balance;
            $Credit_balance = 0;
            $Credit_balance +=$t_data->Credit;

//    -------------------------------------------------------------------
                 $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $Date);
//
//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
//                  
                     $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $t_data->payMethod);
                     $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $t_data->ChequeNo);
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Name);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->memo);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->Site);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->Rep);
                     $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, $t_data->fromAccount);
                     $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($t_data->Debit,'2','.',','));
                     $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($t_data->Credit,'2','.',','));
//                   
//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }

            } // end of for loop 



          $total_Debit += $Debit_balance;

          $total_Credit += $Credit_balance;


                    $cell_no = $cell_no + 1;
//                     $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':L'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':L' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($Debit_balance, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($Credit_balance, '2', '.', ','));

                    $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':L'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':L' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('K' . $cell_no, number_format($total_Debit, '2', '.', ','));
                    $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($total_Credit, '2', '.', ','));
//  
// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); //  AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('K8:K' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
            $this->excel->getActiveSheet()->getStyle('L8:L' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT
//            $this->excel->getActiveSheet()->getStyle('M8:M' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGHT

                  }

        $this->excel->getActiveSheet()->setTitle('Diposit Detail');
        $filename = 'Diposit Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }

//******************************* Stock -  Stock_transfer_detail-------------------------------------------
//          public function Stocktransfer_name() {       
//
////               $query = "SELECT DISTINCT Name AS cusName FROM stock_transfer_report_view ORDER BY Name";
////               $result = $this->db->query($query)->result();
////       //        echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
////               return $result;      
////               }


           public function Stocktransfer_classes() {
       //        echo 'load_classes';
               $query = "SELECT DISTINCT Class AS className FROM stock_transfer_report_view ORDER BY Class";
               $result = $this->db->query($query)->result();
       //        echo '<pre>';  print_r($result); exit();
               return $result;
           }

//           public function Stocktransfer_sites() {        
//       //        echo 'load_sites';
//
//               $query = "SELECT DISTINCT Site AS siteName FROM stock_transfer_report_view ORDER BY Site";
//       //        $query = "SELECT `footer_cmb` FROM invoice4 WHERE `footer_cmb` !='' ORDER BY `footer_cmb` ";
//               $result = $this->db->query($query)->result();
//       //        echo '<pre>';  print_r($result); exit();
//               return $result;
//           }



    public function get_Stocktransfer_detail() {

        $from = $this->input->post('from');
        $to = $this->input->post('to');
        //  $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        // $site = $this->input->post('site');
        if ($from == "" OR $to == NULL) {
            $from = '1900-01-01';
        }
        if ($to == "" OR $to == NULL) {
            $to = date('Y-m-d');
        }
        $string = "SELECT * , CAST(TransferDate AS DATE )`Date` FROM  stock_transfer_view  WHERE ";
        // if ($customer != "All") {
        //     $string .= " Name = '" . $customer . "' AND ";
        // }
        if ($class != "All" AND  $class!="" ) {
            $string .= " Class = '" . $class . "' AND ";
        }
        // if ($site != "All") {
        //     $string .= " Site = '" . $site . "' AND ";
        // }
        $string .= " CAST(TransferDate AS DATE ) BETWEEN '" . $from . "' AND '" . $to . "' ORDER BY ReferenceNumber ";
        $result = $this->db->query($string)->result();
        return $result;
        
    }



             public function stocktransfer_detail_excel($table_data, $title){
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
        $this->excel->getActiveSheet()->getStyle('B3:I3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('B3:I3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('B3:I3');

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
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);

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
        $this->excel->getActiveSheet()->mergeCells('J5:J7');

//------------- set the style for column--------------------------------------
//                    COLOUR and border set
        $this->excel->getActiveSheet()->getStyle('A5:J7')->applyFromArray($styleArray12);
//             set font on cell top
        $this->excel->getActiveSheet()->getStyle('A5:J5')->applyFromArray($styleArray);
//         font bold
        $this->excel->getActiveSheet()->getStyle('A5:J5')->getFont()->setBold(true);

//------------set column name value  you needed-------------------------------
        $this->excel->getActiveSheet()->setCellValue('A5', 'Transfer Date');
        $this->excel->getActiveSheet()->setCellValue('B5', 'Reference Number');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Transfer From');
        $this->excel->getActiveSheet()->setCellValue('D5', 'Transfer To');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Remark');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Item');
        $this->excel->getActiveSheet()->setCellValue('G5', 'Description');
        $this->excel->getActiveSheet()->setCellValue('H5', 'U/M');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Class');
        $this->excel->getActiveSheet()->setCellValue('J5', 'Transfer Qty');

        $cell_no = 8;

        $i = 0;
        $type = '';
        $total_TransferQTY = 0;
        $TransferQTY_balance = 0;



        if (!empty($table_data)) {
            foreach ($table_data as $t_data) {
                   $i++;
            $Date = $t_data->Date;
            $type = $t_data->ReferenceNumber;
            $TFrom = $t_data->TransferFrom;
            $Tto = $t_data->TransferTo;

//                set the id 
                if ($i == 1) {

//------------- Only For the First Row 1st result  empty cell row ---------------

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $Date);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $TFrom);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $Tto);
//                  
                    }

//----------------- end of first row reult set ----------------------------------

                // for other rows (data assing row)
                $previousType = $table_data[($i - 2)]->serialNo;

//                                                echo '$previousType='.($i-1).' '.$previousType;
                if (($previousType == $type) || ($i == 1)) {

                    $TransferQTY_balance += $t_data->transferqty;



                    $cell_no = $cell_no + 1;
//                    $cell_no = $cell_no + 1;
//---------------all result-set 1 row removing and another rows  view ( 1row all view & other rows 1st resul not view )-----------------------------------------

                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Remark);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->item);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->description);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->um);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($t_data->transferqty,'2','.',','));
//                   
                    } else { // if new type
                    //
//-------------all(looping row removing last row) ----------------------------------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($TransferQTY_balance, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($Credit_balance, '2', '.', ','));

                      $cell_no = $cell_no + 1;

             $total_TransferQTY += $TransferQTY_balance;
            $TransferQTY_balance = 0;
            $TransferQTY_balance +=$t_data->transferqty;



//    -------------------------------------------------------------------                
                 $cell_no = $cell_no + 1;

                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $Date);
                    $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $type);
                    $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $TFrom);
                    $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, $Tto);
//                  
//                   
/// 1 st row removig & another row 1 result set 
                    $cell_no = $cell_no + 1;
//                  
                     $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $t_data->Remark);
                     $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, $t_data->item);
                     $this->excel->getActiveSheet()->setCellValue('G' . $cell_no, $t_data->description);
                     $this->excel->getActiveSheet()->setCellValue('H' . $cell_no, $t_data->um);
                     $this->excel->getActiveSheet()->setCellValue('I' . $cell_no, $t_data->Class);
                     $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($t_data->transferqty,'2','.',','));
//                   
//        ---------- all looping  1row  arry 1st value   of amount 
//                    $previousType = $type;
                    continue;
//               break;
                }

            } // end of for loop 



         $total_TransferQTY += $TransferQTY_balance;




                    $cell_no = $cell_no + 1;
//                     $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':I'. $cell_no)->applyFromArray($styleArray12);
//                 row bold   
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($TransferQTY_balance, '2', '.', ','));
//                    
                    $cell_no = $cell_no + 1;
//  ------------------------------------------------------- all result total--------------------------------------------
                    $cell_no = $cell_no + 1;
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J'. $cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':J' . $cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total');
                    $this->excel->getActiveSheet()->setCellValue('J' . $cell_no, number_format($total_TransferQTY, '2', '.', ','));
//                    $this->excel->getActiveSheet()->setCellValue('L' . $cell_no, number_format($total_Credit, '2', '.', ','));
//  
// ----------------------------------------------------------------------------------------------------------------------        
//             ailgn type and set the boder

            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5); // ALIGN LEFT
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray_center); // ALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray_center); //  AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray_center); // AALIGN CENTER
            $this->excel->getActiveSheet()->getStyle('J8:J' . $cell_no)->applyFromArray($styleArray6); // ALIGN RIGH

                  }

        $this->excel->getActiveSheet()->setTitle('Stock Tranfer Detail');
        $filename = 'Stock Tranfer Detail.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');

            }


    public function dipositAccounts() {

        return $this->db->query("SELECT chartaccount.subName2 FROM chartaccount WHERE chartaccount.accountType = 'Bank'")->result();

    }

    public function get_Onhand_pd_cheque(){
        $from = $this->input->post('from');
        $to = $this->input->post('to');

        if ($from == "" OR $to == NULL) {
            $from = '1900-01-01';
        }
        if ($to == "" OR $to == NULL) {
            $to = date('Y-m-d');
        }

        // ================================ Cheques in Hand ================================= //
        $string_cheques_in_hand =   "SELECT 
                                        'cusPmt' AS `type`,
                                        cus1.`cardno`,
                                        cus1.`expdate1`,
                                        cus1.`date`,
                                        cus1.`pmtmethod`,
                                        cus1.`paybillno` AS serialNo,
                                        cus1.`serialNo` AS serialNo2,
                                        cus1.`depositto`,
                                        cus1.`cusname`, 
                                        cus1.amount AS amount,
                                        cus1.`pmttype` ,
                                        cus1.expdate1 AS 'pd_date',
                                        cus1.id
                                    FROM `cuspayment1` cus1 
                                    WHERE depositto = 'Cheques in Hand'  AND cus1.amount >0 AND isProceedStatus !=1 AND PD=1
                                    -- AND ( expdate1 BETWEEN '$from' AND '$to' )
                                    AND ( `date` BETWEEN '$from' AND '$to' )
                                    -- WHERE depositto = 'Cheques in Hand'  AND cus1.amount >0 AND isProceedStatus !=1
                                    ";

        
        $result = $this->db->query($string_cheques_in_hand)->result();
        return $result;
    }

    public function get_WriteCheque_summary() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $category = $this->input->post('category');
        $names = $this->input->post('names');
        // $class = $this->input->post('class');
        // $site = $this->input->post('site');
        // $catogary = 'Invoice';
        if ($from == "" OR $to == NULL) {
            $from = '1900-01-01';
        }
        if ($to == "" OR $to == NULL) {
            $to = date('Y-m-d');
        }
        $string = "SELECT 
                        ID , 
                        `Date`, 
                        `Number`,
                        `Name` ,  
                        ChequeNO, 
                        ChequeDate, 
                        HeaderAccount,
                        HeaderClass, 
                        HeaderSite, 
                        IF(HeaderRep='Unclassified', '',HeaderRep) AS HeaderRep,
                        HeaderCreditAmount
                    FROM  writechequeview  
                    WHERE  ";
        if ($category != "All" AND $category!=""  ) {
            $string .= " Name_Type = '" . $category . "' AND ";
        }
        if ($names != "Select" AND $names!="" AND $names!="All") {
            $string .= " Name = '" . $names . "' AND ";
        }
        $string .= " Date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY ID ORDER BY Number ";

        // exit($string);
        $result = $this->db->query($string)->result();
        return $result;
    }

}