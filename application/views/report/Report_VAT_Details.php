<?php

//error_reporting(E_ALL);
//ini_set('display_errors', 1);

/*
 * Developer : Niranga Lakshan
 * Date :  05-05-18
 * comment : these codes copy from Report_4
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Report_VAT_Details extends MY_Controller {

    public $from;
    public $to;

    function __construct() {
        parent::__construct();

        $this->load->model('Report_vat_model');

        // $this->from = $this->superFrom;
        $this->from = date('Y-m-d');
        $this->to = date('Y-m-d');

        ini_set('memory_limit', '2000M');
        ini_set('max_execution_time', 300);
    }


    public function submit_invoice_Report() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {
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

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;
//        if ($date == '')
//            $date = date('Y-m-d');
//        exit($date);

            $viewreport = $this->input->post("view_report");

            if ($viewreport == 'view_report') {
                $table_data = $this->Report_vat_model->get_invoice_detail();
                }else{
                    $table_data="";
                }



        // if ($table_data == '') {

        //     $table_data = $this->Report_vat_model->get_invoice_detail();
        // }

        $data['customers'] = $this->Report_vat_model->load_invoicecustomers();
        $data['classes'] = $this->Report_vat_model->load_invoiceclasses();
        $data['sites'] = $this->Report_vat_model->load_invoicesites();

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
        $this->load->view('report/vat_invoice_details');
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

            $data = $this->Report_vat_model->get_invoice_detail();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->createInvoiceReport($data, $from, $to, $date, $customer, $class, $site);
        } else {
            //  echo validation_errors();
            //send error message to view
            // $this->session->set_flashdata("error_msg", "Form submission error!.");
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
            $data['table_data'] = $this->Report_vat_model->get_invoice_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/vat_invoice_details', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Customer TAX Invoice Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Customer TAX Invoice Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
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
            $table_data = $this->Report_vat_model->get_invoice_detail();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            $title = 'Customer TAX Invoice Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_vat_model->create_excel_customerinvoice($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->createInvoiceReport();
        }
    }



}

