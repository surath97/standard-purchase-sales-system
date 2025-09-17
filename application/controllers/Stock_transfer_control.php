<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Stock_transfer_control extends MY_Controller{
    
    function __construct() {
        parent::__construct();
        $this->load->model("Stock_transfer_model");
        $this->load->model("Form_serial_model");
    }
    
    function index(){
        $this->viewPage();
    }
    
    function viewPage(){
        if($this->saveper[0]->stocktransfer==1){}else{$this->permissionError();return false;} 

        // $data['itemCodes'] = $this->Stock_transfer_model->getItemCode();
        
        $data['itemCodes'] = $this->Stock_transfer_model->getItemCode();

        $data['sitesList'] = $this->Stock_transfer_model->getSites();
        $data['sitesToList'] = $this->Stock_transfer_model->get_TOSites();
        //$data['serial']=$this->Stock_transfer_model->GenarateSerialNo();
        $data['serial']=$this->Form_serial_model->getRealSerialNumber("Stock Transfer");
        $data['classlist']=$this->Stock_transfer_model->getClass();
        $data['title']  =   "Stock Transfer";

        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('stock_transfer');
        $this->load->view('template/footer');
    }
    
    function stock_transfer(){
        if($this->saveper[0]->stocktransfer==1){}else{$this->permissionError();return false;} 
        $result=$this->Stock_transfer_model->AddStockTransfer();
        if ($result) { 
            $this->session->set_flashdata("success_msg", "Stock Transfered successfully!."); 
            redirect(base_url('Inventory_center_con'));
        } else {
            
        }
    }
    
    public function submitForm() {
        //exit('hgfh');
        $transfer = $this->input->post('save_close');
        $printpreview = $this->input->post('print_preview');
        //-------------------------------------------------
        if (!empty($transfer) && $transfer == 'sv_c') {
            $this->stock_transfer();
        }
        else if(!empty($printpreview) && $printpreview == 'print_preview'){
             $result=$this->Stock_transfer_model->AddStockTransfer();
             if ($result) { 
            $this->postSavePrintDatatoPrint();
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Inventory_center_con'));
        }
            
        }
    }
    
    public function postSavePrintDatatoPrint() {
        $data['res1']=array(
            'tblRWcount'=> $this->input->post('tblRWcount'),
              'dateOutput' => $this->input->post("transfer_date"),
            'refNo' => $this->input->post("serial_no"),
            'fromSite' => $this->input->post("from_site"),
            'to_site' => $this->input->post("to_site"),
            'memo' => $this->input->post("memo"),
            'class' => $this->input->post("class"),
            'productName' => $this->input->post("productName"),
            'Client' => $this->input->post('Client'),
            'shipmentQty' => $this->input->post('shipmentQty'),
                //echo "jgh";
        );
        $numinputs = $this->input->post('tblRWcount');
         for ($i = 0; $i <= $numinputs; $i++) {
            if ($this->input->post('item_trns' . $i)) {

                $itemcode = $this->input->post('item_trns' . $i);
               
                if (!empty($itemcode)) {
            $data['res3'][$i]=array(
                'item_trns'=>$this->input->post('item_trns' . $i),
                   'qty_trns'  => (double) $this->input->post('qty_trns' . $i),
                   'description_trns' =>$this->input->post('description_trns' . $i),
//                    $onhand = $this->input->post('onHand_input' . $i);
                    'unit_trns'=> $this->input->post('unit_trns' . $i),
                   'serial_no'=>   $this->input->post("serial_no"),
                    'class_row'=>   $this->input->post("class_row". $i),
            
                    );
                }
            }
         }
         
         //-----------------------------------------------------------
           $this->session->set_userdata('stock', $data); 
//               echo '<pre>';
//       print_r($_SESSION['stock']);
//                exit('dfssssssssssssssssssssssssssssssss');
           $data['header'] = $this->Stock_transfer_model->getHeaderData();
   
//
//        echo'<pre>';
//        print_r($data);
//        exit();
        if($this->saveper[0]->stocktransfer==1){}else{$this->permissionError();return false;}
//        $result=$this->Stock_transfer_model->AddStockTransfer();

        if (TRUE) {
            $this->load->view('stocktransfer_print', $data);
        } else {

        }
    }
    
   
    
    
    
}
