<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Transaction_con extends MY_controller{
	
	function __construct(){
		
		parent::__construct();
		$this->load->model('Transaction_model');
        $this->load->helper('url'); 

	}

    public function select_id()
    {

        $data = print_r($this->input->post(), true);
        echo '<pre>';
        echo $data;
        echo '</pre>';
        // exit();

        $serial = $this->input->post('serial');
        $type = $this->input->post('type');

        // echo $type;exit(' hittt');

        if($type == 'GRN')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Grn_control/selectUpdate/{$id}#"));
        }else if($type == 'GRN Return' || $type=='GRNRETURN' || $type=='GRN-R')
        {
     
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Grn_returns_control/selectUpdate/{$id}#"));  
        }else if($type == 'Purchase Requisition')
        {
            // $serial = '0000' + $serial; <!-- REMOVED BY MHP 2021/09/29 Ja000075 -->
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Purches_requsisition_Control/selectUpdate/{$id}#"));  
        }else if($type == 'Purchase Order')
        {
         
            $id=$this->Transaction_model->select_id($serial,$type);

            // echo "<script> window.open(base_url('Purchase_order_controll/selectUpdate/{$id}#')); </script>";
     
            redirect(base_url("Purchase_order_controll/selectUpdate/{$id}#"));
        }else if($type == 'Service PO')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Service_po_controll/selectUpdate/{$id}#"));  
        }else if($type == 'Bill' || $type=='BILL')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Bill_Controll/selectUpdate/{$id}#"));  
        }else if($type == 'Pay Bill')
        {
          //  $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Pay_bill_control/selectUpdate/{$serial}#"));  
        }else if($type == 'Job Order')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("customer_controll/job_order_controll/selectUpdate/{$id}#"));  
        }else if($type == 'Proforma Invoice')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("customer_controll/proforma_invoice_controll/selectUpdate/{$id}#"));  
        }else if($type == 'Invoice' || $type=='INVOICE')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Invoice_control/selectUpdate/{$id}#"));  
        }else if($type == 'Cash Sales' || $type=='CASHINVOICE' || $type=='Cash Sale')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("customer_controll/Cash_invoice_controll/selectUpdate/{$id}#"));  
        }else if($type == 'Sales Return' || $type=='SALESRETURN')
        {
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("customer_controll/Sales_return_controll/selectUpdate/{$id}#"));  
        }else if($type == 'Issue Note' || $type=='ISSUENOTE')
        {
            
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Issue_note_controll/selectUpdate/{$id}#"));   
        }
        else if($type == 'Journal')
        {
           // $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("journal_controll/selectUpdate/{$serial}#"));   
        }
        else if($type == 'Write cheque' || $type=='WRITECHECK')
        {

            
           $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Bank_con/SelectUpdate/{$id}#"));   
        }
        else if($type == 'Stock transfer' || $type == 'Stock Transfer(+)' || $type == 'Stock Transfer(-)' )
        {

            
          // $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("Stock_transfer_con/selectItem/{$serial}#"));   
        }
        else if($type == 'Estimate')
        {

            
          $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("customer_controll/Estimate_controll/selectUpdate/{$id}#"));   
        }
        else if($type == 'Dispatch note')
        {

            $serial = '0000'+$serial;
          $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("customer_controll/dispatch_note_controll/selectUpdate/{$id}#"));   
        }
        else if($type == 'Customer payment' || $type =='CUSTOMERPAYMENT' || $type =='Customer Payment')
        {
            //$serial = '0000'+$serial;
            $id=$this->Transaction_model->select_id($serial,$type);
            redirect(base_url("customer_controll/Customer_payment_control/selectUpdate/{$id}#"));   
        }
        else if($type == 'Deposite' || $type=='DEPOSITE' || $type=='Deposit'){

            //$serial = '0000'+$serial;
            // echo $type;exit('hittt');
          $id=$this->Transaction_model->select_id($serial,$type);
         
           redirect(base_url("Bank_con/SelectUpdate3/{$id}#"));   
        }
        else if($type=='SVAT Invoice')
        {

            //$serial = '0000'+$serial;
          $id=$this->Transaction_model->select_id($serial,$type);
         
           redirect(base_url("Bank_con/SelectUpdate3/{$id}#"));   
        }
        else if($type=='Item Transfer (+)' || $type=='Item Transfer (-)')
        {

            //$serial = '0000'+$serial;
            // $id=$this->Transaction_model->select_id($serial,$type);
            $id = $serial;
         
           redirect(base_url("item_transfer_con/selectItemTransfer/{$id}#"));   
        }
        else if($type=='Stock Adjustment')
        {

            //$serial = '0000'+$serial;
            // $id=$this->Transaction_model->select_id($serial,$type);
            $id = $serial;
         
           redirect(base_url("Inv_adjustment/selectUpdate/{$id}#"));   
        }
    
    }
}