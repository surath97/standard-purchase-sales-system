<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
//energy

defined('BASEPATH') OR exit('No direct script access allowed');

class Report_4 extends MY_Controller {

    public $from;
    public $to;

//    public $table_data;

    function __construct() {
        parent::__construct();


        $this->load->model('Report_model_5');
//        $this->load->model('Grn_summary_model');

        // $this->from = $this->superFrom;
        $this->from = date('Y-m-d');
        $this->to = date('Y-m-d');


//        echo $this->from.'<br>';
//        echo $this->to.'<br>';
//        exit();
        // to prevent memory limit exeed error  (2015.11.26)       
        ini_set('memory_limit', '2000M');
        ini_set('max_execution_time', 300);
    }

    //     ***************************** invoice report  2016/05/18 ***************************//
//------------------------------invoice deatails report------------------------------------------------------------------     



    public function submit_invoice_Report() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {
            echo "pdf";
            $this->create_cutomerinvoicepdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {
//           

            $this->viewInvoiceReport();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//            
            $this->Create_invoicedetails_excel();
//           
        }
    }

    public function createInvoiceReport($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->invoicereport==1){}else{$this->permissionError();return false;}
        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);
        $viewreport=$this->input->post("view_report");

            if($viewreport=='view_report'){
                $table_data=$this->Report_model_5->get_invoice_detail();
            }
            else{
                $table_data="";
            }


        // if ($table_data == '') {

        //     $table_data = $this->Report_model_5->get_invoice_detail();
        // }

        $data['customers'] = $this->Report_model_5->load_invoicecustomers();
        $data['classes'] = $this->Report_model_5->load_invoiceclasses();
        $data['sites'] = $this->Report_model_5->load_invoicesites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

        $data['table_data'] = $table_data;



        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/invoice_Details_report');
        $this->load->view('template/footer');
    }

    public function viewInvoiceReport() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_5->get_invoice_detail();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->createInvoiceReport($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->createInvoiceReport();
        }
    }

    public function create_cutomerinvoicepdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_invoice_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.    
            $html = $this->load->view('pdf/invoice_Details_report', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            } 
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Customer Invoice Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Customer Invoice Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->createInvoiceReport();
        }
    }

    public function Create_invoicedetails_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_5->get_invoice_detail();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            $title = 'Customer Invoice Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_5->create_excel_customerinvoice($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->createInvoiceReport();
        }
    }

// ---------------------------------------------invoice summary ----------------------------------  

    public function InvoiceSummary($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->invoicereport==1){}else{$this->permissionError();return false;}
        //
        if ($from == '')
            $from = $this->from ;
        if ($to == '')
            $to = date("Y-m-d");
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);

        $viewreport=$this->input->post("view_report");

        if($viewreport=='view_report'){
            $table_data=$this->Report_model_5->get_invoice_Summary();
        }
        else{
            $table_data="";
        }

        // if ($data == '') {
        //     $table_data = $this->Report_model_5->get_invoice_Summary();
        // }

        $data['customers'] = $this->Report_model_5->load_invoicecustomers();
        $data['classes'] = $this->Report_model_5->load_invoiceclasses();
        $data['sites'] = $this->Report_model_5->load_invoicesites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

//          $data['tbl'] = $this->Grn_report_model->get_grnSummary();

        $data['table_data'] = $table_data;
//        echo '<pre>';
//        print_r($table_data);
//        echo '<pre>';
//        print_r($data['tbl']);        exit();
//        $data['net_income'] = $this->report_model->get_netIncome();
//        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Invoice_summary_view');
        $this->load->view('template/footer');
    }

    public function submit_invoice_summary() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->invoice_summary_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->invoice_summary_view();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->Invoice_summary_excel();
        }
    }

    public function invoice_summary_view() {

        //                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //          exit('ok');
            //          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_invoice_Summary();
            //            $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->InvoiceSummary($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->InvoiceSummary();
        }
    }

    public function invoice_summary_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_invoice_Summary();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

//             echo '<pre>';
//            print_r($data);
//                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Invoice_summary', $data, TRUE);

            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
//       

            $footer = 'Invoice Summary:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Invoice Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->InvoiceSummary();
        }
    }

    public function Invoice_summary_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');

            $table_data = $this->Report_model_5->get_invoice_Summary();


            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
            }
            $title = 'Invoice Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
//            
            $this->Report_model_5->excel_invoice_summary($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->InvoiceSummary();
        }
    }

    //     ***************************** GRN report  2016/05/27 ***************************//
    public function submit_grn_report() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {
//                echo 'c_report';
//            $this->createCustomerBalanceDetailsReport();
//            $this->create_cutomerinvoicepdf();
            $this->create_grnreportepdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

//            echo 'view_report';
//            $this->viewInvoiceReport();
            $this->viewGrnreport();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->create_grndetails_excel();

//            $this->create_excel_customerBalanceDetails_report();
//            $this->Create_invoicedetails_excel();
//            echo 'create_excel';
        }
    }

    public function GRNReport($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->grnreport==1){}else{$this->permissionError();return false;}

        if ($from == '')
            $from = $this->from ;
        if ($to == '')
            $to = date("Y-m-d");
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);
        $viewreport=$this->input->post("view_report");

        if($viewreport=='view_report'){
            $table_data=$this->Report_model_5->get_grn_detail();
        }
        else{
            $table_data="";
        }

        // if ($table_data == '') {

        //     $table_data = $this->Report_model_5->get_grn_detail();
        // }

        $data['customers'] = $this->Report_model_5->load_grncustomers();
        $data['classes'] = $this->Report_model_5->load_grnclasses();
        $data['sites'] = $this->Report_model_5->load_grnsites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

//          $data['tbl'] = $this->Report_model_5->get_grnSummary();

        $data['table_data'] = $table_data;
//        echo '<pre>';
//        print_r($table_data);
//        echo '<pre>';
//        print_r($data['tbl']);        exit();
//        $data['net_income'] = $this->report_model->get_netIncome();
//        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Grn_Details_Report');
        $this->load->view('template/footer');
    }

    public function viewGrnreport() {


//                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');
//          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_grn_detail();
//            $data['customers'] = $this->Report_model_5->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->GRNReport($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GRNReport();
        }
    }

    public function create_grnreportepdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_grn_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

//             echo '<pre>';
//            print_r($data);
//                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Grn_Details_Report', $data, TRUE);

            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
//       

            $footer = 'GRN Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'GRN Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->GRNReport();
        }
    }

    public function create_grndetails_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');

            $table_data = $this->Report_model_5->get_grn_detail();




//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
            $title = 'GRN Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
//            
            $this->Report_model_5->create_excel_grn($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GRNReport();
        }
    }

// --------------------------------------------------Grn summary ----------------------------------------------------
//     
    public function GRNsummary($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->grnreport==1){}else{$this->permissionError();return false;}

        if ($from == '')
            $from = $this->from ;
        if ($to == '')
            $to = date("Y-m-d");
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);

        $viewreport=$this->input->post("view_report");
            if($viewreport=='view_report'){
                $table_data = $this->Report_model_5->get_grn_Summary();
            }
            else{
                $table_data="";
            }

        // if ($data == '') {

        //     $table_data = $this->Report_model_5->get_grn_Summary();
        // }

        $data['customers'] = $this->Report_model_5->load_grncustomers();
        $data['classes'] = $this->Report_model_5->load_grnclasses();
        $data['sites'] = $this->Report_model_5->load_grnsites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

//          $data['tbl'] = $this->Grn_report_model->get_grnSummary();

        $data['table_data'] = $table_data;
//        echo '<pre>';
//        print_r($table_data);
//        echo '<pre>';
//        print_r($data['tbl']);        exit();
//        $data['net_income'] = $this->report_model->get_netIncome();
//        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Grn_summary_view');
        $this->load->view('template/footer');
    }

    public function submit_grn_summary() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->create_grn_summary_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->viewGrnsummary();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->create_grnsummary_excel();
        }
    }

    public function viewGrnsummary() {


//                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');
//          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_grn_Summary();
//            $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->GRNsummary($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GRNsummary();
        }
    }

    public function create_grn_summary_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_grn_Summary();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

//             echo '<pre>';
//            print_r($data);
//                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Grn_summary_pdf', $data, TRUE);

            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
//       

            $footer = 'GRN Summary:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'GRN Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->GRNsummary();
        }
    }

    public function create_grnsummary_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');

            $table_data = $this->Report_model_5->get_grn_Summary();


            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
            }
            $title = 'GRN Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
//            
            $this->Report_model_5->create_excel_grnsummary($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GRNsummary();
        }
    }

// **************************************GRN return detaile report --------------------------------------------------   

    public function GrnReturnDeatail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->grnreturnreport==1){}else{$this->permissionError();return false;}

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = date("Y-m-d");
        //        if ($date == '')
        //            $date = date('Y-m-d');
        //        exit($date);

        $viewreport=$this->input->post("view_report");
        if($viewreport=='view_report'){
            $table_data = $this->Report_model_5->get_grnreturn();
        }
        else{
            $table_data="";
        }

        // if ($data == '') {

        //     $table_data = $this->Report_model_5->get_grnreturn();
        // }

        $data['customers'] = $this->Report_model_5->grn_return_customers();
        $data['classes'] = $this->Report_model_5->grn_return_classes();
        $data['sites'] = $this->Report_model_5->grn_return_sites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

        $data['table_data'] = $table_data;

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Grn_return_detail_view');
        $this->load->view('template/footer');
    }

    public function submit_grn_return_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->grn_return_detail_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->viewGrn_return_detail();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->Grn_return_detail_excel();
        }
    }

    public function viewGrn_return_detail() {

        //                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //          exit('ok');
            //          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_grnreturn();
            //            $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->GrnReturnDeatail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GrnReturnDeatail();
        }
    }

    public function grn_return_detail_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_grnreturn();
            //            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

            //             echo '<pre>';
            //            print_r($data);
            //                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Grn_return_Detail', $data, TRUE);

            // Keep spaces for preserve the format of footer.
            //            $originalDate = $data['report_date'];
            //            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            //       

            $footer = 'GRN Return:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'GRN Return -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->GrnReturnDeatail();
        }
    }

    public function Grn_return_detail_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {

            $table_data = $this->Report_model_5->get_grnreturn();
            //            if ($date == ("" | NULL)) {
            //                $date = date('Y-m-d');
            //            }
            $title = 'GRN Return Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            //            
            $this->Report_model_5->grn_return_detail_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GRNReport();
        }
    }

//  --------------------------------------Grn return summary----------------------------------------------------------     


    public function GrnReturnSummary($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->grnreturnreport==1){}else{$this->permissionError();return false;}
//         
        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = date("Y-m-d");
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);

        $viewreport=$this->input->post("view_report");
        if($viewreport=='view_report'){
            $table_data=$this->Report_model_5->get_grnReturn_summary();
        }
        else{
            $table_data="";
        }

        // if ($data == '') {

        //     $table_data = $this->Report_model_5->get_grnReturn_summary();
        // }

        $data['customers'] = $this->Report_model_5->grn_return_customers();
        $data['classes'] = $this->Report_model_5->grn_return_classes();
        $data['sites'] = $this->Report_model_5->grn_return_sites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

//          $data['tbl'] = $this->Grn_report_model->get_grnSummary();

        $data['table_data'] = $table_data;
//        echo '<pre>';
//        print_r($table_data);
//        echo '<pre>';
//        print_r($data['tbl']);        exit();
//        $data['net_income'] = $this->report_model->get_netIncome();
//        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Grn_return_summary_view');
        $this->load->view('template/footer');
    }

    public function submit_grn_return_summary() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->grn_return_summary_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->viewGrn_return_summary();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->Grn_return_summary_excel();
        }
    }

    public function viewGrn_return_summary() {

        //                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //          exit('ok');
            //          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_grnReturn_summary();
            //            $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->GrnReturnSummary($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GrnReturnSummary();
        }
    }

    public function grn_return_summary_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_grnReturn_summary();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

//             echo '<pre>';
//            print_r($data);
//                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Grn_return_summary', $data, TRUE);

            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
//       

            $footer = 'GRN Return Summary:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'GRN Return Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->GrnReturnSummary();
        }
    }

    public function Grn_return_summary_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');

            $table_data = $this->Report_model_5->get_grnReturn_summary();


            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
            }
            $title = 'GRN Return Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
//            
            $this->Report_model_5->grn_return_summary_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->GrnReturnSummary();
        }
    }

// ****************************************** cash invoice   detail --------------------------------------------------  

    public function Cash_invoice_Deatail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->cashinvoicereport==1){}else{$this->permissionError();return false;}

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = date("Y-m-d");

            $viewreport=$this->input->post("view_report");

            if($viewreport=='view_report'){
                $table_data=$this->Report_model_5->get_cash_invoice();
            }
            else{
                $table_data="";
            }

        // if ($data == '') {

        //     $table_data = $this->Report_model_5->get_cash_invoice();
        // }

        $data['customers'] = $this->Report_model_5->cash_invoice_customers();
        $data['classes'] = $this->Report_model_5->cash_invoice_classes();
        $data['sites'] = $this->Report_model_5->cash_invoice_sites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

        $data['table_data'] = $table_data;
        
        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();


        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Cash_invoice_detail_view');
        $this->load->view('template/footer');
    }

    public function submit_cash_invoice_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Cash_invoice_Deatail_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->Cash_invoice_detail_view();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->Cash_invoice_Deatail_excel();
        }
    }

    public function Cash_invoice_detail_view() {

        //                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //          exit('ok');
            //          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_cash_invoice();
            //            $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Cash_invoice_Deatail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Cash_invoice_Deatail();
        }
    }

    public function Cash_invoice_Deatail_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_cash_invoice();
            //            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

            //             echo '<pre>';
            //            print_r($data);
            //                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Cash_invoice_detail', $data, TRUE);

            // Keep spaces for preserve the format of footer.
            //            $originalDate = $data['report_date'];
            //            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            //       

            $footer = 'Cash Invoice Deatail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Cash Invoice Deatail-  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->Cash_invoice_Deatail();
        }
    }

    public function Cash_invoice_Deatail_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {

            $table_data = $this->Report_model_5->get_cash_invoice();
            //            if ($date == ("" | NULL)) {
            //                $date = date('Y-m-d');
            //            }
            $title = 'Cash Invoice Deatail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            //            
            $this->Report_model_5->cash_invoice_detail_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Cash_invoice_Deatail();
        }
    }

//  ---------------------------------------- cash invoice summary--------------------------------------                  

    public function Cash_invoice_Summary($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->cashinvoicereport==1){}else{$this->permissionError();return false;}
//        

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = date("Y-m-d");
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);
        $viewreport=$this->input->post("view_report");

        if($viewreport=='view_report'){
            $table_data=$this->Report_model_5->get_cash_invoice_summary();
        }
        else{
            $table_data="";
        }


        // if ($data == '') {

        //     $table_data = $this->Report_model_5->get_cash_invoice_summary();
        // }

        $data['customers'] = $this->Report_model_5->cash_invoice_customers();
        $data['classes'] = $this->Report_model_5->cash_invoice_classes();
        $data['sites'] = $this->Report_model_5->cash_invoice_sites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

//          $data['tbl'] = $this->Grn_report_model->get_grnSummary();

        $data['table_data'] = $table_data;
//        echo '<pre>';
//        print_r($table_data);
//        echo '<pre>';
//        print_r($data['tbl']);        exit();
//        $data['net_income'] = $this->report_model->get_netIncome();
//        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();


        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Cash_invoice_summary_view');
        $this->load->view('template/footer');
    }

    public function submit_Cash_invoice_Summary() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->cash_invoice_summary_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->cash_invoice_Summary_view();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->cash_invoice_summary_excel();
        }
    }

    public function cash_invoice_Summary_view() {

        //                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //          exit('ok');
            //          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_cash_invoice_summary();
            //            $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Cash_invoice_Summary($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Cash_invoice_Summary();
        }
    }

    public function cash_invoice_summary_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_cash_invoice_summary();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

//             echo '<pre>';
//            print_r($data);
//                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Cash_incoice_summary', $data, TRUE);

            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
//       

            $footer = 'Cash Invoice Summary:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Cash Invoice Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->Cash_invoice_Summary();
        }
    }

    public function cash_invoice_summary_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');

            $table_data = $this->Report_model_5->get_cash_invoice_summary();


            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
            }
            $title = 'Cash Invoice Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
//            
            $this->Report_model_5->Cash_invoice_summary_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Cash_invoice_Summary();
        }
    }

//  *****************************************Sales return Detail -----------------------------------------------------  

    public function Sales_return_Detail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->salesreturnreport==1){}else{$this->permissionError();return false;}

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = date("Y-m-d");
            
            $viewreport=$this->input->post("view_report");

            if($viewreport=='view_report'){
                $table_data=$this->Report_model_5->get_sales_return();
            }
            else{
                $table_data="";
            }

        // if ($data == '') {

        //     $table_data = $this->Report_model_5->get_sales_return();
        // }

        $data['customers'] = $this->Report_model_5->sales_return_customers();
        $data['classes'] = $this->Report_model_5->sales_return_classes();
        $data['sites'] = $this->Report_model_5->sales_return_sites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

        $data['table_data'] = $table_data;

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Sales_return_Detail_view');
        $this->load->view('template/footer');
    }

    public function submit_sales_return_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Sales_return_detail_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->Sales_return_detail_view();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->Sales_return_detail_excel();
        }
    }

    public function Sales_return_detail_view() {

        //                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //          exit('ok');
            //          $data['collections'] = $this->report_model->calculate_collections();

            $data = $this->Report_model_5->get_sales_return();
            //            $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Sales_return_Detail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Sales_return_Detail();
        }
    }

    public function Sales_return_detail_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
            //            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_sales_return();
            //            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Sales_return_detail', $data, TRUE);

            // Keep spaces for preserve the format of footer.
            //            $originalDate = $data['report_date'];
            //            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            //       

            $footer = 'Sales Return Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Sales Return Detail-  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->Sales_return_Detail();
        }
    }

    public function Sales_return_detail_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {

            $table_data = $this->Report_model_5->get_sales_return();
            //            if ($date == ("" | NULL)) {
            //                $date = date('Y-m-d');
            //            }
            $title = 'Sales Return Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            //            
            $this->Report_model_5->sales_return_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Sales_return_Detail();
        }
    }

//***************************************Sales return summary--------------------------------------------------      

    public function Sales_return_Summary($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->salesreturnreport==1){}else{$this->permissionError();return false;}
//          

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = date("Y-m-d");
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);
            $viewreport=$this->input->post("view_report");

            if($viewreport=='view_report'){
                $table_data=$this->Report_model_5->get_sales_return_summary();
            }
            else{
                $table_data="";
            }


        // if ($data == '') {

        //     $table_data = $this->Report_model_5->get_sales_return_summary();
        // }

        $data['customers'] = $this->Report_model_5->sales_return_customers();
        $data['classes'] = $this->Report_model_5->sales_return_classes();
        $data['sites'] = $this->Report_model_5->sales_return_sites();


        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

//          $data['tbl'] = $this->Grn_report_model->get_grnSummary();

        $data['table_data'] = $table_data;
//        echo '<pre>';
//        print_r($table_data);
//        echo '<pre>';
//        print_r($data['tbl']);        exit();
//        $data['net_income'] = $this->report_model->get_netIncome();
//        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Sales_return_summary_view');
        $this->load->view('template/footer');
    }

    public function submit_Sales_return_Summary() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Sales_return_Summary_pdf();
        } else if (!empty($view_report) && $view_report == 'view_report') {

            $this->Sales_return_Summary_view();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {

            $this->Sales_return_Summary_excel();
        }
    }

    public function Sales_return_Summary_view() {

        //                    echo "viewgrn";
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {

            $data = $this->Report_model_5->get_sales_return_summary();

            //          $data['customers'] = $this->Grn_report_model->load_grncustomers();

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Sales_return_Summary($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Sales_return_Summary();
        }
    }

    public function Sales_return_Summary_pdf() {


        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_5->get_sales_return_summary();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');

//             echo '<pre>';
//            print_r($data);
//                       print_r($data['data']);            exit();


            $this->load->helper(array('dompdf', 'file'));

            // page info here, db calls, etc.    

            $html = $this->load->view('pdf/Sales_return_summary', $data, TRUE);

            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
//       

            $footer = 'Sales Return Summary:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Sales Return Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");

            $this->Sales_return_Summary();
        }
    }

    public function Sales_return_Summary_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');

            $table_data = $this->Report_model_5->get_sales_return_summary();


            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
            }
            $title = 'Sales Return Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
//            
            $this->Report_model_5->sales_return_summary_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Sales_return_Summary();
        }
    }

}
