<?php

/* JOB TICKET CONTROLL
 * BY NUSHKY 
 * 2016-05-25
 */
//error_reporting(E_ALL);
//ini_set('display_errors', 1); 

class Job_ticket_controll extends MY_Controller{
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model/Estimate_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Invoice_model');
        $this->load->model('Customer_model/Job_ticket_model');
        $this->load->model('Job_order_model');
        $this->load->model('Customer_model/Proforma_invoice_model');
    }
    
    public function getSerialNoFormat(){
        $serialNo= $this->Job_ticket_model->GenarateSerialNoFormat();
        echo $serialNo[0]->SerialNo."/".$serialNo[0]->branchCode;
    }
    
    function index(){
        
       $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $data['to'] = date("Y-m-d");
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();

        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['colourlist']=$this->Job_ticket_model->getColourList();
        $data['serialNo'] = $this->Job_ticket_model->GenarateSerialNo();
        
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/JobTicket/jobticket_Add');
        $this->load->view('template/footer');
    }
    
    public function loadCTP(){
        $this->load->model('Preference_model');
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $data['to'] = date("Y-m-d");

        $this->load->view('Customer/JobTicket/ctp_method_ajax',$data);
    }
    
    public function loadPostive(){
        $this->load->model('Preference_model');
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $data['to'] = date("Y-m-d");
        $data['colourlist']=$this->Job_ticket_model->getColourList();

        $this->load->view('Customer/JobTicket/positive_method_ajax',$data);  
    }

    public function submitForm(){
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('delete');

        if (!empty($save_close) && $save_close == 'sv_c') {

            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {

            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
 
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'delete') {

            $this->removeData();
        } else {
            $this->transferPrDataTo_Po();
        }
        
    }
    
    public function Delete(){
        
        $id=$this->input->get("id");
        $confirm=$this->input->get("confirm");
        
        if(sha1($id."type0")==$confirm){
            
            $this->Job_ticket_model->removeData();
            $this->session->set_flashdata("success_msg", "Deleted successfully!.");
            redirect(base_url('Invoice_control'));
        }else{
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Invoice_control'));
        }
    } 
    
    public function SC_insertData() {
        if ($this->validate_form('insert')) {
            $result = $this->Job_ticket_model->insertData();

            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Invoice_control'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }
    public function SN_insertData() {
        if ($this->validate_form('insert')) {
            $result = $this->Job_ticket_model->insertData();

            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }
    
    public function updateData(){
                if ($this->validate_form('insert')) {
            $result = $this->Job_ticket_model->updateData();

            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Invoice_control'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }
    
    public function selectUpdate($id){
        
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $data['to'] = date("Y-m-d");
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();

        $data['unitList'] = $this->Invoice_model->loadUnitList2();

        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['colourlist']=$this->Job_ticket_model->getColourList();
        $data['serialNo'] = $this->Job_ticket_model->GenarateSerialNo();
        
        $data['tblHeader']=$this->Job_ticket_model->getTicketHeader($id);
        $data['tblItems']=$this->Job_ticket_model->getTicketItems($id);
        $data['tblFooter']=$this->Job_ticket_model->getTicketFooter($id);

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation'); 
        $this->load->view('Customer/JobTicket/jobticket_Update');
        $this->load->view('template/footer');
        
    }
    
    function getJobTicketList(){
        $user   =   $this->input->post("user");
        
        $datas["result"] =   $this->Job_ticket_model->getJobTicketList2($user);
        $datas['show']   =   "list";
        $this->load->view("Customer/JobTicket/job_ticket_list_for_invoice",$datas);
        
        
    }
    function getPIList(){
        $user   =   $this->input->post("user");
    
        $datas["result"] =   $this->Proforma_invoice_model->getProformaInvoiceList($user);
        $datas['show']   =   "list";
        $this->load->view("Customer/JobTicket/pi_to_invoice",$datas);
        
        
    }
    
    function getJobTicketRows(){
        $id   =   $this->input->post("id");
        
        $datas['tblHeader']=$this->Job_ticket_model->getTicketHeader($id);
        $datas['tblItems']=$this->Job_ticket_model->getTicketItems2($id);
        $datas['tblFooter']=$this->Job_ticket_model->getTicketFooter($id);
        $datas['currencydata']=$this->Job_ticket_model->getUserCurrency($datas['tblHeader'][0]->cusName);
        $this->load->model('Preference_model');
        $datas['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $datas['itemCmbData'] = $this->Job_order_model->loadItemCodeCmb();
        $datas['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
        $datas['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
        $datas['unitList'] = $this->Job_order_model->loadUnitList2();
        $datas['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $datas['tx__vat'] = $this->Job_order_model->load_tax_Vat();
        $datas['orderBy'] = $this->Job_order_model->loadOrderBy();
        $datas['shipVia'] = $this->Job_order_model->loadShipVia();
        $datas['terms'] = $this->Job_order_model->loadTerms();
        $datas['cheakBy'] = $this->Job_order_model->loadCheakBy();
        $datas['byer'] = $this->Job_order_model->loadByer();
        $datas['customerList'] = $this->Job_order_model->loadCustomer();
        $datas['jobNo'] = $this->Job_order_model->loadJobNo();
        $datas['siteList'] = $this->Job_order_model->loadSite();
        $datas['classList'] = $this->Job_order_model->loadClass();
        
        $datas['show']   =   "header";
        $this->load->view("Customer/JobTicket/job_ticket_list_for_invoice",$datas);
        
        
        $datas['show']   =   "joborder3";
        $this->load->view("Customer/JobTicket/job_ticket_list_for_invoice",$datas);
        
    }
    
    function getJobTicketRows2(){
        $id   =   $this->input->post("id");
        $this->load->model('Write_cheques_model');
        $datas['tblHeader']=$this->Job_ticket_model->getTicketHeader($id);
        $datas['tblItems']=$this->Job_ticket_model->getTicketItems2($id);
        $datas['tblFooter']=$this->Job_ticket_model->getTicketFooter($id);
        $datas['currencydata']=$this->Job_ticket_model->getUserCurrency($datas['tblHeader'][0]->cusName);
        $datas['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
        $datas['itemCmbData'] = $this->Job_order_model->loadItemCodeCmb();
        $datas['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
        $datas['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
        $datas['unitList'] = $this->Job_order_model->loadUnitList2();
        $datas['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $this->load->model('Preference_model');
        $datas['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $datas['tx__vat'] = $this->Job_order_model->load_tax_Vat();
        $datas['orderBy'] = $this->Job_order_model->loadOrderBy();
        $datas['shipVia'] = $this->Job_order_model->loadShipVia();
        $datas['terms'] = $this->Job_order_model->loadTerms();
        $datas['cheakBy'] = $this->Job_order_model->loadCheakBy();
        $datas['byer'] = $this->Job_order_model->loadByer();
        $datas['customerList'] = $this->Job_order_model->loadCustomer();
        $datas['jobNo'] = $this->Job_order_model->loadJobNo();
        $datas['siteList'] = $this->Job_order_model->loadSite();
        $datas['classList'] = $this->Job_order_model->loadClass();
        
        $datas['show']   =   "header";
        $this->load->view("Customer/JobTicket/job_ticket_list_for_cinvoice",$datas);
        
        
        $datas['show']   =   "joborder3";
        $this->load->view("Customer/JobTicket/job_ticket_list_for_cinvoice",$datas);
        
    }
    function getJobTicketRows3(){
        $id   =   $this->input->post("id");
        $this->load->model('Write_cheques_model');
        $this->load->model('Customer_model/Proforma_invoice_model');
    
        $datas['tblHeader']=$this->Job_ticket_model->getTicketHeader($id);
        $datas['tblItems']=$this->Job_ticket_model->getTicketItems2($id);
        $datas['tblFooter']=$this->Job_ticket_model->getTicketFooter($id);
        $datas['currencydata']=$this->Job_ticket_model->getUserCurrency($datas['tblHeader'][0]->cusName);
        $datas['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
        $datas['itemCmbData'] = $this->Job_order_model->loadItemCodeCmb();
        $datas['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
        $datas['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
        $datas['unitList'] = $this->Job_order_model->loadUnitList2();
        $datas['serialNo'] = $this->Proforma_invoice_model->GenarateSerialNo();
        $this->load->model('Preference_model');
        $datas['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $datas['tx__vat'] = $this->Job_order_model->load_tax_Vat();
        $datas['orderBy'] = $this->Job_order_model->loadOrderBy();
        $datas['shipVia'] = $this->Job_order_model->loadShipVia();
        $datas['terms'] = $this->Job_order_model->loadTerms();
        $datas['cheakBy'] = $this->Job_order_model->loadCheakBy();
        $datas['byer'] = $this->Job_order_model->loadByer();
        $datas['customerList'] = $this->Job_order_model->loadCustomer();
        $datas['jobNo'] = $this->Job_order_model->loadJobNo();
        $datas['siteList'] = $this->Job_order_model->loadSite();
        $datas['classList'] = $this->Job_order_model->loadClass();
        
        $datas['show']   =   "header";
        $this->load->view("Customer/JobTicket/job_ticket_list_for_pi",$datas);
        
        
        $datas['show']   =   "joborder3";
        $this->load->view("Customer/JobTicket/job_ticket_list_for_pi",$datas);
        
    }
    
    function getJobTicketRows4(){
        $id   =   $this->input->post("id");
        $this->load->model('Write_cheques_model');
        $this->load->model('Customer_model/Proforma_invoice_model');
        
//        $datas['tblHeader']=$this->Job_ticket_model->getTicketHeader($id);
//        $datas['tblItems']=$this->Job_ticket_model->getTicketItems2($id);
//        $datas['tblFooter']=$this->Job_ticket_model->getTicketFooter($id);
//        
        $this->load->model('Preference_model');
        $datas['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $datas['tblHeader'] = $this->Proforma_invoice_model->GetselectUpdateSave1($id);
        $datas['tblMid'] = $this->Proforma_invoice_model->GetselectUpdateSave2($id);
        $datas['tblItems'] = $this->Proforma_invoice_model->GetselectUpdateSave3New($id);
        $datas['tblFooter'] = $this->Proforma_invoice_model->GetselectUpdateSave4($id);
        
        $datas['currencydata']=$this->Job_ticket_model->getUserCurrency($datas['tblHeader'][0]->cusName);
        $datas['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
        $datas['itemCmbData'] = $this->Job_order_model->loadItemCodeCmb();
        $datas['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
        $datas['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
        $datas['unitList'] = $this->Job_order_model->loadUnitList2();
        $datas['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $this->load->model('Preference_model');
        $datas['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $datas['tx__vat'] = $this->Job_order_model->load_tax_Vat();
        $datas['orderBy'] = $this->Job_order_model->loadOrderBy();
        $datas['shipVia'] = $this->Job_order_model->loadShipVia();
        $datas['terms'] = $this->Job_order_model->loadTerms();
        $datas['cheakBy'] = $this->Job_order_model->loadCheakBy();
        $datas['byer'] = $this->Job_order_model->loadByer();
        $datas['customerList'] = $this->Job_order_model->loadCustomer();
        $datas['jobNo'] = $this->Job_order_model->loadJobNo();
        $datas['siteList'] = $this->Job_order_model->loadSite();
        $datas['classList'] = $this->Job_order_model->loadClass();
        
        $datas['show']   =   "header";
        $this->load->view("Customer/JobTicket/pi_to_invoice",$datas);
        
        
        $datas['show']   =   "joborder3";
        $this->load->view("Customer/JobTicket/pi_to_invoice",$datas);
        
    }
    
    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
              $this->form_validation->set_rules('serialno', 'Serial No', 'required|trim');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
             $this->form_validation->set_rules('serialno', 'Serial No', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id', 'Invalid Process', 'required|trim');
        }
        return $this->form_validation->run();
    }
    
}