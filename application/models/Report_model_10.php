<?php

if (!defined('BASEPATH'))
{ exit('No direct script access allowed');}

//by Lahiru Attanayaka.
// March 11, 2016

class Report_model_10 extends CI_Model {

    public function __construct() {
        
        parent::__construct();
    }
	
	public function getItemList(){
        $result1 = $this->db->query("SELECT * FROM edititemlist1")->result();
        $this->db->reconnect();

        return $result1;
	}
     
   
    public function get_Summary(){
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $item = $this->input->post('item');

        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }

        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }  

        if(empty($item) ||  $item == 'All') {
            $item ='';
        }else{
            $item =$item;
        }

        //$result1 = $this->db->query("CALL StockValuationReportBySiteSP('$from','$to')")->result();
        $result1 = $this->db->query("CALL StockValuationReportBySiteSP_NEW('$from','$to','$item')")->result();
        $this->db->reconnect();
        return $result1;
    }

    public function get_Summarytosite($site){
        
        $from = $this->input->post('from');
        $to = $this->input->post('to'); 
        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        } 
        if($site == 'Unclassified') {
            $site ='';
        } 
             
        $this->db->reconnect();
        $result = $this->db->query("CALL StockValuationReportBySiteSP_NEW2('$from','$to','$site')")->result();
        $this->db->reconnect();
        return $result;
    }

    public function get_sites(){
        //$from = $this->input->post('from');
        $to = $this->input->post('to'); 
        $from = '1900-01-01';         
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }  
        $result1 = $this->db->query("CALL StockValuationReportBySiteSP_helper('$from','$to')")->result();
        $this->db->reconnect();
        return $result1;
    }
    
    public function get_nametosite($site){
        $from = $this->input->post('from');
        $to = $this->input->post('to'); 
        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        } 
        if($site == 'Unclassified')
            {
                $site ='';
            } 
        $this->db->reconnect();
        $result = $this->db->query("CALL StockValuationReportByOneSiteSP_helper('$from','$to','$site')")->result();
        $this->db->reconnect();
        return $result;
    }
    
    public function load_sites() {
        $query = "SELECT `siteName` FROM site WHERE `siteName` !='' ORDER BY `siteName` ";
       try 
        {
           $result = $this->db->query($query)->result(); 
       } catch (Exception $ex) {
           echo $ex->getMessage();
           exit();
       }
        return $result;
    }
     
    function create_excel_report($table_data,$names,$dates,$from,$to,$title) {
		$itemList = $this->getItemList();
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
        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);
        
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

        $this->excel->getActiveSheet()->setCellValue('A5', 'Item'); 

		
		$name_list	=	array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
		$cn			=	1;
		foreach($names as $row){
			
			 $this->excel->getActiveSheet()->setCellValue($name_list[$cn].'5', $row->siteName);
			  $this->excel->getActiveSheet()->getStyle($name_list[$cn].'5')->getFont()->setBold(true);
			 $cn++;
		}
											
        $cell_no = 8;
        
        $last_item="";
		$i=0;
		$z=0;
									
		foreach($itemList as $roww){
		$cn=1;
		$this->excel->getActiveSheet()->setCellValue('A'.$cell_no, $roww->subName2);
		
		foreach($names as $sites){
											
		foreach($table_data as $row){
		$newItem	=	"";
		$qty		=	0;
		$site		=	"";
		if($row->site==$sites->siteName AND $row->Item==$roww->subName2){
		$newItem	=	$row->Item;
		$qty		=	$row->Qty;
		$site		=	$row->site;
		break;
		}	
		
		}
			 $this->excel->getActiveSheet()->setCellValue($name_list[$cn].$cell_no, $qty);
			 $cn++;
		}		
			$cell_no++;
		}		
                         
                  
                   
            $this->excel->getActiveSheet()->getStyle('A8:A' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('B8:B' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('C8:C' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('D8:D' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('E8:E' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('F8:F' . $cell_no)->applyFromArray($styleArray5);
            $this->excel->getActiveSheet()->getStyle('G8:G' . $cell_no)->applyFromArray($styleArray6);
            $this->excel->getActiveSheet()->getStyle('H8:H' . $cell_no)->applyFromArray($styleArray6); 
            $this->excel->getActiveSheet()->getStyle('I8:I' . $cell_no)->applyFromArray($styleArray6); 
            
        
       

        $this->excel->getActiveSheet()->setTitle('Stock By Site Summary');
        $filename = 'Stock By Site Summary.xls'; //save our workbook as this file name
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
