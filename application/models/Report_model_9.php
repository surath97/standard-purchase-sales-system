<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

//by Lahiru Attanayaka.
// March 11, 2016

class Report_model_9 extends CI_Model {

    public function __construct() {
        
        parent::__construct();
    }
    public function get_Names() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $item = $this->input->post('item');

        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }
        $this->db->reconnect();
        if ($item != "All" AND $item != "") {
            $result = $this->db->query("CALL StockValuationReportSP__item_helper('$from','$to','$item')")->result();
            $this->db->free_db_resource();
            return $result;
        } else {

            $result = $this->db->query("CALL StockValuationReportSP_helper('$from','$to')")->result();
            $this->db->free_db_resource();
            return $result;
        }
    }
    public function get_Summary_old(){
        $from = $this->input->post('from');
        $to = $this->input->post('to'); 
        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        } 
        $this->db->reconnect();
        $result = $this->db->query("CALL StockValuationReportSP_data('$from','$to')")->result();


        $this->db->free_db_resource();
        return $result;
    }

    public function get_Summary(){
        $from = $this->input->post('from');
        $to = $this->input->post('to'); 
        $item = $this->input->post('item'); 
        
        $itemCat = $this->input->post('catName'); 

        if($item=="" || $item==null || $item=="All"){$item="";}
        if($itemCat=="" || $itemCat==null || $itemCat=="All"){$itemCat="";}
      
        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        } 

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);
        $item   =   $this->db->escape($item);
        $itemCat=   $this->db->escape($itemCat);
        //$this->db->reconnect();
        //$result = $this->db->query("CALL StockValuationReportSP_data('$from','$to')")->result();
        $result = $this->db->query("CALL StockValuationReportSP_data_new($from,$to,$item,$itemCat)")->result();
        

        $this->db->free_db_resource();
        return $result;
    }
    
    public function get_Summarytodate(){
        $from = $this->input->post('from');
        $to = $this->input->post('to'); 
        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        } 
        $this->db->reconnect();
        $result = $this->db->query("CALL StockValuationReportSP_data('1990-01-01','$from')")->result();
        $this->db->free_db_resource();
        return $result;
    }
     
      function create_excel_report($table_data,$names,$bydate,$from,$to,$title) {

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
        $this->excel->getActiveSheet()->getStyle('A3:I3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A3:I3')->applyFromArray($styleArray12);
        $this->excel->getActiveSheet()->mergeCells('A3:I3');

         $this->excel->getActiveSheet()->setCellValue('A' . 3, $title);
        //coloum width
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
        $this->excel->getActiveSheet()->mergeCells('B5:B7');
        $this->excel->getActiveSheet()->mergeCells('A5:A7');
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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Type'); 
        $this->excel->getActiveSheet()->setCellValue('B5', 'Date');
        $this->excel->getActiveSheet()->setCellValue('C5', 'Name'); 
        $this->excel->getActiveSheet()->setCellValue('D5', 'No.');
        $this->excel->getActiveSheet()->setCellValue('E5', 'QTY');
        $this->excel->getActiveSheet()->setCellValue('F5', 'Cost');
        $this->excel->getActiveSheet()->setCellValue('G5', 'On Hand'); 
        $this->excel->getActiveSheet()->setCellValue('H5', 'AVG. Cost');
        $this->excel->getActiveSheet()->setCellValue('I5', 'Asset Value');  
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
                    $date=0;
                    $no=0;
                    $c_name='';
                    $rate=0;
                    $type='';
                    $qty=0;
                    $amount=0;
                    $onhand=0;
                    $asset=0;
                    $avg=0;

                    foreach($bydate as $data0) 
                    {  
                        if($names->ItemName === $data0->ItemName && $from>=$data0->Date)
                                                    {
                                                         //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                                                        if($data0->Type == 'GRN' OR $data->Type == 'WRITECHECK' OR $data->Type == 'Stock Adjustment')
                                                        {
                                                            $c_name=$data0->Name;
                                                            $no=$data0->Number;
                                                            $date=$data0->Date;
                                                            $type= $data0->Type;
                                                            $rate = $data0->Amount; 
                                                            $qty  = $data0->Quantity;
                                                            if($data->Type == 'Stock Adjustment'){
                                                                $amount= $rate;
                                                            }else{
                                                                $amount= $rate * $qty;
                                                            }
                                                            $onhand+=$qty;
                                                            $asset += $amount;
                                                            $avg = $asset / $onhand;
                                                            //echo "GRN____   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                                        }
                                                        elseif($data0->Type == 'ISSURT')
                                                        {
                                                            $c_name=$data0->Name;
                                                            $no=$data0->Number;
                                                            $date=$data0->Date;
                                                            $type= $data0->Type;
                                                            $rate = $avg; 
                                                            $qty  = $data0->Quantity;
                                                            $amount= $rate * $qty;
                                                            $onhand+=$qty;
                                                            $asset += $amount;
                                                            //$avg = $asset / $onhand;
                                                            //echo "ISSURT_   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                                        
                                                        }
                                                        else//($data->Type == 'INVOICE')
                                                        {
                                                            $c_name=$data0->Name;
                                                            $no=$data0->Number;
                                                            $date=$data0->Date;
                                                            $type= $data0->Type;
                                                            $rate = $avg;//$data->Amount; 
                                                            $qty  = $data0->Quantity;
                                                            $amount= $rate * $qty;
                                                            $onhand-=$qty;
                                                            $asset -= $amount;
                                                            //$avg = $asset / $onhand;
                                                            //echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                                        }
                                                    }
                    }
                    $this->excel->getActiveSheet()->mergeCells('A'.$cell_no.':F'.$cell_no);
                    $this->excel->getActiveSheet()->setCellValue('A'.$cell_no, $names->ItemName);
                    $this->excel->getActiveSheet()->setCellValue('G'.$cell_no, $onhand);
                    $this->excel->getActiveSheet()->getStyle('A'.$cell_no.':I'.$cell_no)->getFont()->setBold(true);
                    $cell_no++;                                         
                    foreach($table_data as $data) 
                                                {  
                                                    if($names->ItemName === $data->ItemName && $from<=$data->Date)
                                                    {
                                                        
                                                        
                                                        //echo "TYPE  -  RATE    -   QTY  -  Amount  - OnHand - Asset - AVG<br>";
                                                        if($data->Type == 'GRN' OR $data->Type == 'WRITECHECK' OR $data->Type == 'Stock Adjustment')
                                                        {
                                                            $c_name=$data->Name;
                                                            $no=$data->Number;
                                                            $date=$data->Date;
                                                            $type= $data->Type;
                                                            $rate = $data->Amount; 
                                                            $qty  = $data->Quantity;
                                                            if($data->Type == 'Stock Adjustment'){
                                                            $amount= $rate;
                                                            }else{
                                                                $amount= $rate * $qty;
                                                            }
                                                            $onhand+=$qty;
                                                            $asset += $amount;
                                                            $avg = $asset / $onhand;
                                                            //echo "GRN____   -&nbsp;".$rate."&nbsp; - ".$qty."&nbsp; - ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                                        }
                                                        elseif($data->Type == 'ISSURT')
                                                        {
                                                            $c_name=$data->Name;
                                                            $no=$data->Number;
                                                            $date=$data->Date;
                                                            $type= $data->Type;
                                                            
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
                                                            $c_name=$data->Name;
                                                            $no=$data->Number;
                                                            $date=$data->Date;
                                                            $type= $data->Type;
                                                            $rate = $avg;//$data->Amount; 
                                                            $qty  = $data->Quantity;
                                                            $amount= $rate * $qty;
                                                            $onhand-=$qty;
                                                            $asset -= $amount; 
                                                            //$avg = $asset / $onhand;
                                                            //echo "CashSale-&nbsp;".$rate." - ".$qty." &nbsp;- ".$amount."&nbsp; - ".$onhand."&nbsp; - ".$asset."&nbsp; - ".$avg."<br>";
                                                        }
                            $this->excel->getActiveSheet()->setCellValue('A'.$cell_no, $type);
                            $this->excel->getActiveSheet()->setCellValue('B'.$cell_no, $date);
                            $this->excel->getActiveSheet()->setCellValue('C'.$cell_no, $c_name);
                            $this->excel->getActiveSheet()->setCellValue('D'.$cell_no, $no);
                            if($type!='GRN' && $type!='ISSURT' && $type!= 'WRITECHECK' && $type!= 'Stock Adjustment'){
                               $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, "-".$qty);
                            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, "-".number_format($amount, '2', '.', ','));
                        }
                        else
                        {
                            $this->excel->getActiveSheet()->setCellValue('E' . $cell_no, $qty);
                            $this->excel->getActiveSheet()->setCellValue('F' . $cell_no, number_format($amount, '2', '.', ','));
                        }

                        $this->excel->getActiveSheet()->setCellValue('G'.$cell_no, $onhand);
                            $this->excel->getActiveSheet()->setCellValue('H'.$cell_no, number_format($avg,'2','.',',')); 
                            $this->excel->getActiveSheet()->setCellValue('I'.$cell_no, number_format($asset,'2','.',','));
                            $cell_no++;                                                         
                        }
                    }
                    $t_hand+=$onhand;
                    $t_tot +=$asset;


                    $this->excel->getActiveSheet()->setCellValue('A'.$cell_no, 'Total');
                    $this->excel->getActiveSheet()->mergeCells('B'.$cell_no.':F'.$cell_no);
                    $this->excel->getActiveSheet()->setCellValue('B'.$cell_no,$names->ItemName);
                    $this->excel->getActiveSheet()->setCellValue('G'.$cell_no,$onhand);
                    $this->excel->getActiveSheet()->setCellValue('I'.$cell_no,number_format($asset,'2','.',','));
                    $this->excel->getActiveSheet()->getStyle('A'.$cell_no.':I'.$cell_no)->getFont()->setBold(true);
                    $this->excel->getActiveSheet()->getStyle('A'.$cell_no.':I'.$cell_no)->applyFromArray($styleArray12);
                    $this->excel->getActiveSheet()->getStyle('A'.$cell_no.':I'.$cell_no)->applyFromArray($styleArray);
                    $cell_no++;$cell_no++;





                }
            }
            $this->excel->getActiveSheet()->mergeCells('A'.$cell_no.':E'.$cell_no);
            $this->excel->getActiveSheet()->setCellValue('F'.$cell_no, 'Total');
            $this->excel->getActiveSheet()->setCellValue('G'.$cell_no, $t_hand);
            $this->excel->getActiveSheet()->setCellValue('I'.$cell_no, number_format($t_tot   ,'2','.',','));
            $this->excel->getActiveSheet()->getStyle('A'.$cell_no.':I'.$cell_no)->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A'.$cell_no.':I'.$cell_no)->applyFromArray($styleArray12);
            $this->excel->getActiveSheet()->getStyle('A'.$cell_no.':I'.$cell_no)->applyFromArray($styleArray);
                   
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray6);
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray6);
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray6);
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6);
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); 
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); 
            
        
       

        $this->excel->getActiveSheet()->setTitle('Stock Valuation Details');
        $filename = 'Stock Valuation Details.xls'; //save our workbook as this file name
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
