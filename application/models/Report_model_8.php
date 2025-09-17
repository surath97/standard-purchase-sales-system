<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

//by Lahiru Attanayaka.
// March 10, 2016

class Report_model_8 extends CI_Model {

    public function __construct() {
        
        parent::__construct();
    }
    public function get_Names(){
        $from = $this->input->post('from');
        $to = $this->input->post('to'); 
        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        } 
        $this->db->reconnect();
        $result = $this->db->query("CALL StockValuationReportSP_helper('$from','$to')")->result();
        $this->db->free_db_resource();
        return $result;
    }
    public function get_Summary(){
        $from = $this->input->post('from');
        $to = $this->input->post('to'); 
        $itemCat = $this->input->post('catName'); 

        if($itemCat=="" || $itemCat==null || $itemCat=="All"){$itemCat="";}
        
        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        } 

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);
        $itemCat=   $this->db->escape($itemCat);

        // $this->db->reconnect();
        // $result = $this->db->query("CALL StockValuationReportSP_data('$from','$to')")->result();
        $result = $this->db->query("CALL StockValuationReportSP_data_new($from,$to,'',$itemCat)")->result();
        
        $this->db->free_db_resource();
        return $result;
    }

    public function getcompanydata(){
        return $this->db->query("SELECT * FROM company")->result();
    }
    function create_excel_report($table_data,$names,$title) {

        $this->load->library('excel');
        //activate worksheet number 1
        $this->excel->setActiveSheetIndex(0);
        // Set password for readonly data
        $this->excel->getActiveSheet()->getProtection()->setSheet(true);

        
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
        $this->excel->getActiveSheet()->getStyle('A3:E3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A3:E3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('A3:E3');

         $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20); 
        
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('C5:C7');
        $this->excel->getActiveSheet()->mergeCells('D5:D7');
        $this->excel->getActiveSheet()->mergeCells('E5:E7');
        
        
        $this->excel->getActiveSheet()->getStyle('A5:E7')->applyFromArray($styleArray12);

        $this->excel->getActiveSheet()->getStyle('A5:E7')->applyFromArray($styleArray);

        $this->excel->getActiveSheet()->getStyle('A5:E5')->getFont()->setBold(true);

        $this->excel->getActiveSheet()->setCellValue('A5', 'Name'); 
        $this->excel->getActiveSheet()->setCellValue('B5', 'Description');
        $this->excel->getActiveSheet()->setCellValue('C5', 'On Hand'); 
        $this->excel->getActiveSheet()->setCellValue('D5', 'AVG.Cost');
        $this->excel->getActiveSheet()->setCellValue('E5', 'Asset Value'); 
        $cell_no = 8;
        
        if(count($table_data)==0){
            echo "<h4 style='color:red;'>No Details Found!</h4>";
        }
        else
        {
            $t_hand=0;
            $t_tot=0;
            foreach($names as $names)
            { 
                $rate=0;
                $qty=0;
                $amount=0;
                $onhand=0;
                $asset=0;
                $avg=0;
                foreach($table_data as $data) 
                {  
                    if($names->ItemName == $data->ItemName)
                    {
                         //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                        if($data->Type == 'GRN' OR $data->Type == 'WRITECHECK')
                        {
                           $rate = $data->Amount; 
                           $qty  = $data->Quantity;
                           $amount= $rate * $qty;
                           $onhand+=$qty;
                           $asset += $amount;
                           $avg = $asset / $onhand;
                           //echo "GRN____   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                        }
                        elseif($data->Type == 'ISSURT')
                        {
                           $rate = $avg; 
                           $qty  = $data->Quantity;
                           $amount= $rate * $qty;
                           $onhand+=$qty;
                           $asset += $amount;
                           //$avg = $asset / $onhand;
                           //echo "ISSURT_   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";

                        }
                        else//($data->Type == 'INVOICE')
                        {
                           $rate = $avg;//$data->Amount; 
                           $qty  = $data->Quantity;
                           $amount= $rate * $qty;
                           $onhand-=$qty;
                           $asset -= $amount;
                           //$avg = $asset / $onhand;
                           //echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                        }
                    }
                    else 
                    {
                        continue;
                    }
                    //

                }
                
                $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, $names->ItemName);
                $this->excel->getActiveSheet()->setCellValue('B' . $cell_no, $names->Description);
                $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, $onhand);
                $this->excel->getActiveSheet()->setCellValue('D' . $cell_no, number_format($avg, '2', '.', ','));
                $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($asset, '2', '.', ',')); 
                $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':B' . $cell_no. ':C' . $cell_no. ':D' . $cell_no. ':E' . $cell_no )->getFont()->setBold(true);
                $cell_no ++;
                $t_hand+=$onhand;
                $t_tot +=$asset;

            }


            $cell_no += 2;
            
            $this->excel->getActiveSheet()->mergeCells('A'.$cell_no.':B'.$cell_no);
            $this->excel->getActiveSheet()->setCellValue('A' . $cell_no, 'Total ');
            $this->excel->getActiveSheet()->setCellValue('C' . $cell_no, number_format($t_hand, '2', '.', ','));
            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, number_format($t_tot, '2', '.', ','));            
             $this->excel->getActiveSheet()->getStyle('A' . $cell_no . ':E' . $cell_no)->getFont()->setBold(true);
               
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray6);
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6);
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray6);
            
        }
       

        $this->excel->getActiveSheet()->setTitle('Stock Valuation Summary');
        $filename = 'Stock Valuation Summary.xls'; //save our workbook as this file name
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
