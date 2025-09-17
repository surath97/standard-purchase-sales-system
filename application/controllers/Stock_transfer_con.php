<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Stock_transfer_con extends MY_Controller{

    public $refNo;
    
    function __construct() {
        parent::__construct();
        $this->load->model("Stock_transfer_model");
    }
    
    function index(){
        if($this->viewper[0]->stocktransfer==1){}else{$this->permissionError();return false;} 
        $data['stockheaders'] = $this->Stock_transfer_model->ListStockTransfer();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('stocktransfer_list_view');
        $this->load->view('template/footer');
    }
    
    function Delete($id){
        if($this->deleteper[0]->stocktransfer==1){}else{$this->permissionError();return false;} 
        if($id!=""){
            
            $this->Stock_transfer_model->Delete($id);
            
            $this->session->set_flashdata("success_msg", "Stock Transfered deleted!."); 
            Header("Location: ".base_url()."Inventory_center_con");

        }
    }
    
    function selectItem($id){  
        if($this->viewper[0]->stocktransfer==1){}else{$this->permissionError();return false;} 
        $data['idmain']    =   $id;
        $data['stockheader'] = $this->Stock_transfer_model->listStockTransferHeader($id);
        $data['listItemInput']= $this->Stock_transfer_model->listStockList($id);

        // $data['itemCodes'] = $this->Stock_transfer_model->getItemCode();
        
        $data['itemCodes'] = $this->Stock_transfer_model->getItemCode();

        $data['sitesList'] = $this->Stock_transfer_model->getSites();
//        $data['serial']=$this->Stock_transfer_model->GenarateSerialNo();
        $data['classlist']=$this->Stock_transfer_model->getClass();
        
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('stock_transfer_single');
        $this->load->view('template/footer');
    }
    
    
    function UpdateTransfer(){
        if($this->editper[0]->stocktransfer==1){}else{$this->permissionError();return false;} 
        $result=$this->Stock_transfer_model->UpdateAll();
        
        if ($result) { 
            $this->session->set_flashdata("success_msg", "Stock Transfered updated!."); 
            redirect(base_url('Inventory_center_con'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again."); 
            redirect(base_url('Inventory_center_con'));
        }
    }
    
    //nilmini-------------------------------------------
     public function submitForm() {
          $update = $this->input->post('update');
        $printpreview = $this->input->post('print_preview');
              //-------------------------------------------------
        if (!empty($update) && $update == 'update') {
            //exit('hghfg');
            $this->UpdateTransfer();
}
        else if(!empty($printpreview) && $printpreview == 'print_preview'){

             $this->postupdatePrintDatatoPrint();
        }
      
        
    }
    
    public function postupdatePrintDatatoPrint() {
        $data['res1']=array(
            
              'transfer_date'=> $this->input->post('transfer_date'),
              'class' => $this->input->post("input_qty"),
            'fromsite' => $this->input->post("from_site"),
            'tosite' => $this->input->post("to_site"),
            'memo' => $this->input->post("memo"),
            'tblRWcount'=>$this->input->post('tblRWcount'),
            'serial_no'=>$this->input->post("serial_no"),
            'ref_no'=>$this->input->post("ref_no"),
//            'memo' => $this->input->post("memo"),
//            'class' => $this->input->post("class")
//            
        );
        
        //---------------------------------------------
        $numRow = $this->input->post('tblRWcount');
         for ($i = 0; $i <= $numRow ; $i++) {
                  $data['res3'][$i]=array(
            
              'id'=> $this->input->post("id".$i),
              'description_trns' => $this->input->post("description_trns".$i),
            'unit_trns' => $this->input->post("unit_trns".$i),
            'qty_trns' =>  $this->input->post("qty_trns".$i),
            'class' => $this->input->post("class".$i),
            'tblRWcount'=>$this->input->post('tblRWcount'),
                      'item_trns'=> $this->input->post("item_trns".$i),
//            'memo' => $this->input->post("memo"),
//            'class' => $this->input->post("class")
//            
        );
         }

        if($this->editper[0]->stocktransfer==1){}else{$this->permissionError();return false;}
        $result=$this->Stock_transfer_model->UpdateAll();

        if ($result) {
            $this->session->set_userdata('stock_update', $data);
            $data['header'] = $this->Stock_transfer_model->getHeaderData();

//    echo '<pre>';
//       print_r($data);
//                exit('dfssssssssssssssssssssssssssssssss');

////

            $this->load->view('stocktransfer_update_print', $data);
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Inventory_center_con'));
        }
         
         }
         
         //-=-------------------------------------------------
        
   
         public function printView($id){

            $serial = $this->Stock_transfer_model->get_serial($id);
            $data['header'] = $this->Stock_transfer_model->listStockTransferHeader($serial);
            $data['grid'] = $this->Stock_transfer_model->listStockList($serial);
            $data['title']      =   "STOCK TRANSFER NOTE";
            $this->load->view('PrintFormats/header',$data);
            $this->load->view('PrintFormats/mid');
            $this->load->view('PrintFormats/templates/stock_transfer_print');
            //$this->load->view('PrintFormats/templates/invoice/invoice_print_new'); // Developed By MHP (2021/04/20) 
            $this->load->view('PrintFormats/footer');
        }
}

