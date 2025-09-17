<?php

//energy 
defined('BASEPATH') OR exit('No direct script access allowed');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

/*
 * Developer : Prebhath
 * Date : 2016-07-01  
 */

class Transactionbyacc extends MY_Controller {

    public $from;
    public $to;

    function __construct()
    {
        parent::__construct();

        $this->load->model('Transactionbyacc_model');
    }

// ----------------------------------------------------------------------------------------------------  

    public function ledgerReport($table_data = '', $from = '', $to = '', $filter = 'All', $dates = 'This Month')
    {

        if ($this->viewper[0]->generalledger == 1)
        {
            
        }
        else
        {
            $this->permissionError();
            return false;
        }



        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;

        $data['table_data'] = $table_data;

        $data['from'] = $from;

        $data['to'] = $to;

        $data['filter'] = $filter;

        $data['dates'] = $dates;

        //  $data['ledger_acc'] = $this->Transactionbyacc_model->loadLedgerAccounts();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/FixedAsset/Transactionbyacc_report_view');
        $this->load->view('template/footer');
    }

    public function submitLedgerReport()
    { //energy
        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report')
        {
//                echo 'c_report';
            if ($this->exportper[0]->generalledger == 1)
            {
                
            }
            else
            {
                $this->permissionError();
                return false;
            }
            $this->createLedgerReport();
        }
        else if (!empty($view_report) && $view_report == 'view_report')
        {
//            echo 'view_report';
            if ($this->viewper[0]->generalledger == 1)
            {
                
            }
            else
            {
                $this->permissionError();
                return false;
            }
            $this->viewLedgerReport();
        }
        else if (!empty($create_excel) && $create_excel == 'create_excel')
        {
            if ($this->exportper[0]->generalledger == 1)
            {
                
            }
            else
            {
                $this->permissionError();
                return false;
            }
            //$this->create_excel_ledger_report();
            $this->create_excel_ledger_report2();
//            echo 'create_excel';
        }
    }

    public function viewLedgerReport() {

        if ($this->viewper[0]->generalledger == 1){  }else{$this->permissionError();return false;}

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');
        // $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        // $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'dates', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            $this->load->model('report_model');
            // $data['collections'] = $this->Transactionbyacc_model->calculate_collections();
            $data = $this->Transactionbyacc_model->get_ledger();
            // $data = $this->report_model->get_ledger();
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $filter = $this->input->post('filter');
            $dates = $this->input->post('dates');
            $this->ledgerReport($data, $from, $to, $filter, $dates); //
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->ledgerReport();
        }

    }

    public function create_excel_ledger_report2()
    {
        $this->Transactionbyacc_model->create_excel();
    }

    public function create_excel_ledger_report()
    {

        if ($this->exportper[0]->generalledger == 1)
        {
            
        }
        else
        {
            $this->permissionError();
            return false;
        }
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'dates', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run())
        {
//            exit('ok');
            $table_data = $this->Transactionbyacc_model->get_ledger();
            $title = 'Ledger Report         From : ' . $this->input->post('from') . '       To : ' . $this->input->post('to');
            $this->Transactionbyacc_model->create_excel_ledger_report($table_data, $title);


//***************************************End of Excel Report****************************************//
        }
        else
        {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->ledgerReport();
        }
    }

    public function createLedgerReport()
    {

        if ($this->exportper[0]->generalledger == 1)
        {
            
        }
        else
        {
            $this->permissionError();
            return false;
        }
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'dates', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run())
        {

//            exit('ok');
            $data['table_data'] = $this->Transactionbyacc_model->get_ledger();

//            $data['table_data'] = '';

            $data['report_date'] = date('Y-m-d');
            //  echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.     

            $html = $this->load->view('pdf/FixedAsset/Transactionbyacc_report_pdf', $data, TRUE);
//            $html = $this->load->view('pdf/blackList_report', $data, TRUE);
//            $this->load->view('pdf/ledger_report', $data);
//            exit();
            // Keep spaces for preserve the format of footer.
            $originalDate = $data['report_date'];
            $newDate = date("Y/m/d", strtotime($originalDate));
            $footer = 'ledger Report                  From : ' . $this->input->post('from') . '                  To : ' . $this->input->post('to');
            pdf_create($html, 'Ledger report - From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to'), $footer);
        }
        else
        {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->ledgerReport();
        }
    }

    public function selectview()
    {

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $type = $this->input->post('type');
        //        print_r($type);exit();
        $serialNo = $this->input->post('serialNo');
        $id = $this->input->post('id');
        if ($type == '')
        {
            $type = $this->input->get('type');
            $serialNo = $this->input->get('serialNo');
            $id = $this->input->get('id');
        }
        if ($serialNo == "")
        {
            $serialNo = $id;
        }
        if ($type == 'CASH')
        {
            //GETING CASH Sales id

            // $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'CashSales');

            redirect(base_url("customer_controll/Cash_invoice_controll/selectUpdate/{$serialNo}#"));
            //           redirect(base_url('customer_controll/Cash_invoice_controll/selectUpdate') . '/' . $serialNo);
        }
        if ($type == 'CashSales' OR $type == 'Cash Sales' OR $type == 'Cash')
        {
            //GETING CASH Sales id

            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'CashSales');

            redirect(base_url("customer_controll/Cash_invoice_controll/selectUpdate/{$newSerial}#"));
            //           redirect(base_url('customer_controll/Cash_invoice_controll/selectUpdate') . '/' . $serialNo);
        }
        elseif ($type == 'Write Checks' || $type == 'Write Check' || $type == 'Write Cheque'|| $type == 'WRITECHECK' || $type=='WriteCheque' || $type=='CHK' || $type=='Write_Cheque')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'WriteCheck');
            redirect(base_url("Write_cheques_controll/SelectUpdate/{$newSerial}#"));
        }
        elseif ($type == 'Journal' || $type=='GENJRNL' )
        {

            redirect(base_url("journal_controll/selectUpdate/{$serialNo}#"));
        }
        elseif ($type == 'deposit' || $type =='DEP')
        {

            redirect(base_url("Deposits_controll/SelectUpdate/{$serialNo}#"));
            // redirect(base_url("Bank_con/SelectUpdate3/{$serialNo}#"));
        }
        elseif ($type == 'Deposit')
        {
            $deposit_id = $this->Transactionbyacc_model->getRealSerial($serialNo, 'Deposit');
            redirect(base_url("Bank_con/SelectUpdate3/{$deposit_id}#"));
        }
        elseif ($type == 'Invoice' OR $type == 'INVOICE')
        {
            $invoiceType = $this->Transactionbyacc_model->getInvoiceType($serialNo);

            if( $invoiceType[0]->format=='Invoice2') {
                $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'Invoice');
                redirect(base_url("Invoice_Cuscontrol/selectUpdate/{$newSerial}#"));
            }else{
                $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'Invoice');
                redirect(base_url("Invoice_control/selectUpdate/{$newSerial}#"));
            }

        }
        elseif ($type == 'GRN' OR $type == 'grn')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'GRN');
            redirect(base_url("Grn_control/selectUpdate/" . $newSerial));
        }
        elseif ($type == 'GRN Return' OR $type == 'GRNRETURN' OR $type == "GRNRT" or $type == "GRN RETURN")
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'GRNRETURN');

            redirect(base_url("Grn_returns_control/selectUpdate/{$newSerial}#"));
        }
        elseif ($type == 'CustomerPayment' OR $type == 'cusPmt' OR $type == 'Customer_Payment')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'CustomerPayment');
            redirect(base_url("customer_controll/Customer_payment_control/selectUpdate/{$newSerial}#"));
        }
        elseif ($type == 'Customer Payment (OP)' OR $type == 'Customer Payment' OR $type == 'Payment')
        {//Payment
            redirect(base_url("customer_controll/Customer_payment_control/selectUpdate/{$serialNo}#"));
        }
        elseif ($type == 'Bill' || $type == 'bill')
        {

            redirect(base_url("Bill_Controll/selectUpdate/{$serialNo}#"));
        }
        elseif ($type=="PMT")
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'PMT');
            redirect(base_url("customer_controll/Customer_payment_control/selectUpdate/{$newSerial}#"));
        }
        elseif ($type == 'Fund Transfer' || $type == 'Fund Transfer' || $type == 'FUNDTRANSFER')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'FUNDTRANSFER');

            redirect(base_url("Bank_con/fundSummery/{$newSerial}#"));
        }
        elseif ($type == 'sales Retrun' OR $type == 'Sales Return' OR $type == "SALES RETURN" OR $type == "ISSURT" OR $type == "Credit Memo")
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'SALERETURN');
            $svat = $newSerial[0]->svat;
            if($svat == 1){
            redirect(base_url("customer_controll/Svat_return_controll/selectUpdate/{$newSerial[0]->id}#"));
            }else{
            redirect(base_url("customer_controll/Sales_return_controll/selectUpdate/{$newSerial[0]->id}#"));
            }     
        }
        elseif ($type == 'PayBill')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'PayBill');
            // $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'WriteCheck');
            // redirect(base_url("Write_cheques_controll/selectUpdate/{$newSerial}#"));
            redirect(base_url("Pay_bill_control/selectUpdate/{$newSerial}#"));
        }
        elseif ($type == 'paybill')
        {
            redirect(base_url("Pay_bill_control/selectUpdate/{$serialNo}#"));
        }
        elseif ($type == 'ISSU' || $type == 'IssueNote')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'ISSU');
            redirect(base_url("Issue_note_controll/selectUpdate/{$newSerial}#"));
        }
        elseif ($type == 'ISSU2')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'ISSU2');
            redirect(base_url("Issue_note_controll_two/selectUpdate/{$newSerial}#"));
        }
        elseif ($type == 'Stock Transfer (-)')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'Stock Transfer (-)');
            redirect(base_url("Stock_transfer_con/selectItem/{$newSerial}#"));
        }
        elseif ($type == 'Stock Transfer (+)')
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'Stock Transfer (+)');
            redirect(base_url("Stock_transfer_con/selectItem/{$newSerial}#"));
        }
        elseif ($type == "Stock Adjustment")
        {
            $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'Stock Adjustment');
            redirect(base_url("Inv_adjustment/selectUpdate/{$newSerial}"));
        }



        // MHP 2021/10/04 Ja000119
        elseif ($type == "Item Transfer"){
            // $newSerial = $this->Transactionbyacc_model->getRealSerial($serialNo, 'Item Transfer');
            // redirect(base_url("Iitem_transfer_con/selectItemTransfer/{$newSerial}"));
            redirect(base_url("item_transfer_con/selectItemTransfer/{$serialNo}"));
        }



    }

    public function submitLedgerReport_new()
    { 
        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if (!empty($create_report) && $create_report == 'create_report')
        {
            if ($this->exportper[0]->generalledger == 1)
            {
                
            }
            else
            {
                $this->permissionError();
                return false;
            }
            $this->createLedgerReport_new();
        }
        else if (!empty($view_report) && $view_report == 'view_report')
        {
            if ($this->viewper[0]->generalledger == 1)
            {
                
            }
            else
            {
                $this->permissionError();
                return false;
            }
            $this->viewLedgerReport_new();
        }
        else if (!empty($create_excel) && $create_excel == 'create_excel')
        {
            if ($this->exportper[0]->generalledger == 1)
            {
                
            }
            else
            {
                $this->permissionError();
                return false;
            }
            //$this->create_excel_ledger_report();
            $this->create_excel_ledger_report2_new();

        }
    }

    public function createLedgerReport_new()
    {

        if ($this->exportper[0]->generalledger == 1)
        {
            
        }
        else
        {
            $this->permissionError();
            return false;
        }
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'dates', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run())
        {

            $data['table_data'] = $this->Transactionbyacc_model->get_ledger_new();

            $data['report_date'] = date('Y-m-d');

            $this->load->helper(array('dompdf', 'file'));
 

            $html = $this->load->view('pdf/FixedAsset/Transactionbyacc_report_pdf_new', $data, TRUE);

            // Keep spaces for preserve the format of footer.
            $originalDate = $data['report_date'];
            $newDate = date("Y/m/d", strtotime($originalDate));
            $footer = 'ledger Report                  From : ' . $this->input->post('from') . '                  To : ' . $this->input->post('to');
            pdf_create($html, 'Ledger report - From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to'), $footer);
        }
        else
        {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->ledgerReport();
        }
    }

    public function viewLedgerReport_new()
    {

        if ($this->viewper[0]->generalledger == 1)
        {
            
        }
        else
        {
            $this->permissionError();
            return false;
        }
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'dates', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run())
        {
            $this->load->model('report_model');

            // $data['collections'] = $this->Transactionbyacc_model->calculate_collections();
            $data = $this->Transactionbyacc_model->get_ledger_new();
            // $data = $this->report_model->get_ledger();
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $filter = $this->input->post('filter');
            $dates = $this->input->post('dates');
            $this->ledgerReport_new($data, $from, $to, $filter, $dates); //
        }
        else
        {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->ledgerReport_new();
        }
    }

    public function create_excel_ledger_report2_new()
    {
        $this->Transactionbyacc_model->create_excel_new();
    }

    public function ledgerReport_new($table_data = '', $from = '', $to = '', $filter = 'All', $dates = 'This Month')
    {

        if ($this->viewper[0]->generalledger == 1)
        {
            
        }
        else
        {
            $this->permissionError();
            return false;
        }

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;

        $data['table_data'] = $table_data;

        $data['from'] = $from;

        $data['to'] = $to;

        $data['filter'] = $filter;

        $data['dates'] = $dates;

        //  $data['ledger_acc'] = $this->Transactionbyacc_model->loadLedgerAccounts();

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/FixedAsset/Transactionbyacc_report_view_new');
        $this->load->view('template/footer');
    }

}
