<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

//******all report
/*
content
 * bill1 - Bill detail
 * bill2 - Bill summary
 * issue1 - issue note detail
 * issue2 - issue note summary
 * jour  - Journal_detail
 * write - Write_Cheque_detail
 * Diposit - Diposit detail
 * Stock - Stock_transfer_detail
 *  */


defined('BASEPATH') OR exit('No direct script access allowed');

class Report_5 extends MY_Controller {


    public $from;
    public $to;

        function __construct() {
            parent::__construct();

            $this->load->model('Report_model_6');
            //    $this->from = $this->superFrom;
            $this->from = date('Y-m-d');
            $this->to = date('Y-m-d');

            ini_set('memory_limit', '2000M');
            ini_set('max_execution_time', 300);
        }

        // =================== CASH BOOK REPORT - BY MHP 2021/12/03 - Ja000207 ======================== //

        public function Cash_book_report() {
            if ($this->viewper[0]->cashbookreport == 1) {} else { $this->permissionError(); return false;}
            $view_report = $this->input->post('view_report');
            $dates = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $account = $this->input->post('account');

            if ($from == '')
                $from =$this->from;
            if ($to == '')
                $to = date("Y-m-d");
            if($account == "")
                $account = ""; 

            if($view_report == 'view_report'){
                $table_data = $this->Report_model_6->get_cash_book_report($from,$to,$account);
            }
            else{
                $table_data ="";
            }
    
            $data['accounts_list'] = $this->Report_model_6->getAccountsList("Write Cheque");
    
            $data['dates'] = $dates;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['account'] = $account;
            $data['table_data'] = $table_data;
        
            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/Cash_book_report');
            $this->load->view('template/footer');
    
        }

        // =================== PETTY CASH REPORT - BY MHP 2021/12/03 - Ja000207 ======================== //

        public function Petty_cash_report() {
            if ($this->viewper[0]->pettycashreport == 1) {} else { $this->permissionError(); return false;}
            $view_report = $this->input->post('view_report');
            $dates = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $account = $this->input->post('account');

            if ($from == '')
                $from =$this->from;
            if ($to == '')
                $to = date("Y-m-d");
            if($account == "")
                $account = ""; 
                
            if($view_report == 'view_report'){
                $table_data = $this->Report_model_6->get_petty_cash_report($from,$to,$account);
            }
            else{
                $table_data ="";
            }
    
            $data['accounts_list'] = $this->Report_model_6->getAccountsList("Petty Cash");
    
            $data['dates'] = $dates;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['account'] = $account;
            $data['table_data'] = $table_data;

            $this->load->view('template/header',$data);
            $this->load->view('template/navigation');
            $this->load->view('report/Petty_cash_report');
            $this->load->view('template/footer');
    
        }


//  --------------- bill1 - Bill detail----------------------------------------------------------------------

        public function Bill_detail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
            if($this->viewper[0]->billreport==1){}else{$this->permissionError();return false;}
        if ($from == '')
            $from =$this->from;
        if ($to == '')
            $to = date("Y-m-d");

            $viewreport = $this ->input->post("view_report");

        if($viewreport == 'view_report'){
            $table_data = $this->Report_model_6->get_bill_detail();
        }
        else{
            $table_data ="";
        }
        // if ($table_data == '') {

        //     $table_data = $this->Report_model_6->get_bill_detail();
        //    // $this->Bill_detail_view();
        // }

        $data['customers'] = $this->Report_model_6->billName();
        $data['classes'] = $this->Report_model_6->bill_classes();
        $data['sites'] = $this->Report_model_6->bill_sites();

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
        $this->load->view('report/Bill_Details_view');
        $this->load->view('template/footer');

    }


         public function submit_bill_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Bill_detail_pdf();

        } else if (!empty($view_report) && $view_report == 'view_report') {
//

            $this->Bill_detail_view();

        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
            $this->Bill_details_excel();
//
        }
    }



    public function Bill_detail_view() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_6->get_bill_detail();

            // echo '<pre>';
            // print_r($data);
            // exit();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Bill_Detail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Bill_Detail();
        }
    }



    public function Bill_detail_pdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_6->get_bill_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/Bill_detail', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Bill Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Bill Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Bill_Detail();
        }
    }

    public function Bill_details_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_6->get_bill_detail();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            $title = 'Bill Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_6->bill_detail_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Bill_Detail();
        }

    }


//------------------------------------- bill2 ----- Bill summary-----------------------------

        public function Bill_Summary($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
            if($this->viewper[0]->billreport==1){}else{$this->permissionError();return false;}
        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;

            $viewreport = $this ->input->post("view_report");

            if($viewreport == 'view_report'){
                $table_data = $this->Report_model_6->get_bill_summary();
            }
            else{
                $table_data ="";
            }

        // if ($table_data == '') {

        //     $table_data = $this->Report_model_6->get_bill_summary();
        // }

        $data['customers'] = $this->Report_model_6->billName();
//        $data['classes'] = $this->Report_model_6->bill_classes();
//        $data['sites'] = $this->Report_model_6->bill_sites();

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
        $this->load->view('report/Bill_Summary_view');
        $this->load->view('template/footer');

    }


         public function submit_bill_Summary() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Bill_Summary_pdf();

        } else if (!empty($view_report) && $view_report == 'view_report') {
//

            $this->Bill_Summary_view();

        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
            $this->Bill_Summary_excel();
//
        }
    }



    public function Bill_Summary_view() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_6->get_bill_summary();

//            echo "<pre>";
//            print_r($data);

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Bill_Summary($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Bill_Summary();
        }
    }



    public function Bill_Summary_pdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_6->get_bill_summary();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/Bill_Summary', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Bill Summary:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Bill Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Bill_Summary();
        }
    }

    public function Bill_Summary_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_6->get_bill_summary();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            $title = 'Bill Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
          $this->Report_model_6->bill_summary_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Bill_Summary();
        }

    }


//-------------------------------issue1 - issue note detail----------------------------------------------

    public function Issue_note_detail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->issuenotereport==1){}else{$this->permissionError();return false;}
        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;

            $viewreport = $this ->input->post("view_report");

            if($viewreport == 'view_report'){
                $table_data = $this->Report_model_6->get_issue_note_detail();
            }
            else{
                $table_data ="";
            }

        // if ($table_data == '') {

        //     $table_data = $this->Report_model_6->get_issue_note_detail();
        // }

        $data['customers'] = $this->Report_model_6->IssueNote_Customer();
        $data['classes'] = $this->Report_model_6->IssueNote_classes();
        $data['sites'] = $this->Report_model_6->IssueNote_sites();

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
        $this->load->view('report/Issue_note_detail_view');
        $this->load->view('template/footer');

    }


         public function submit_issue_note_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Issue_note_detail_pdf();

        } else if (!empty($view_report) && $view_report == 'view_report') {
//

            $this->Issue_note_detail_view();

        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
            $this->Issue_note_detail_excel();
//
        }
    }



    public function Issue_note_detail_view() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_6->get_issue_note_detail();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Issue_note_detail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Issue_note_detail();
        }
    }



    public function Issue_note_detail_pdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_6->get_issue_note_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/Issue_note_detail', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Issue Note Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Issue Note Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Issue_note_detail();
        }
    }

    public function Issue_note_detail_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_6->get_issue_note_detail();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
                }
            $title = 'Issue Note Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_6->issue_note_detail_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Issue_note_detail();
        }

    }

//----------------------------------issue2 - issue note summary----------------------------------------------------



    public function Issue_note_summary($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->issuenotereport==1){}else{$this->permissionError();return false;}
        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;

            $viewreport = $this ->input->post("view_report");

            if($viewreport == 'view_report'){
                $table_data = $this->Report_model_6->get_issue_note_summary();
            }
            else{
                $table_data ="";
            }

        // if ($table_data == '') {

        //     $table_data = $this->Report_model_6->get_issue_note_summary();

        // }

        $data['customers'] = $this->Report_model_6->IssueNote_Customer();
        $data['classes'] = $this->Report_model_6->IssueNote_classes();
        $data['sites'] = $this->Report_model_6->IssueNote_sites();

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
        $this->load->view('report/Issue_note_summary_view');
        $this->load->view('template/footer');

    }


         public function submit_issue_note_summary() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Issue_note_summary_pdf();

        } else if (!empty($view_report) && $view_report == 'view_report') {
//

            $this->Issue_note_summary_view();

        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
            $this->Issue_note_summary_excel();
//
        }
    }



    public function Issue_note_summary_view() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_6->get_issue_note_summary();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Issue_note_summary($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Issue_note_summary();
        }
    }



    public function Issue_note_summary_pdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_6->get_issue_note_summary();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/Issue_note_summary', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Issue Note Summary:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Issue Note Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Issue_note_summary();
        }
    }

    public function Issue_note_summary_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_6->get_issue_note_summary();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
                }
            $title = 'Issue Note Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_6->issue_note_summary_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Issue_note_summary();
        }

    }

//***********************************journal  - Journal_detail---------------------------------------

    public function Journal_detail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {

        if($this->viewper[0]->journalreport==1){}else{$this->permissionError();return false;}

        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;

            $viewreport = $this ->input->post("view_report");

            if($viewreport == 'view_report'){
                $table_data = $this->Report_model_6->get_journal_detail();
            }
            else{
                $table_data ="";
            }

        // if ($table_data == '') {

        //     $table_data = $this->Report_model_6->get_journal_detail();
        // }

        $data['customers'] = $this->Report_model_6->Journal_name();
        $data['classes'] = $this->Report_model_6->Journal_classes();
        $data['sites'] = $this->Report_model_6->Journal_sites();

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
        $this->load->view('report/Journal_detail_view');
        $this->load->view('template/footer');

    }


         public function submit_journal_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Journal_detail_pdf();

        } else if (!empty($view_report) && $view_report == 'view_report') {
//

            $this->Journal_detail_view();

        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
            $this->Journal_detail_excel();
//
        }
    }



    public function Journal_detail_view() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_6->get_journal_detail();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Journal_detail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Journal_detail();
        }
    }



    public function Journal_detail_pdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_6->get_journal_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/Journal_detail', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Journal Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Journal Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Journal_detail();
        }
    }

    public function Journal_detail_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_6->get_journal_detail();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
                }
            $title = 'Journal Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_6->journal_detail_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Journal_detail();
        }

    }

  //******************************************** write Cheque----------------------------------------------------

    public function Write_Cheque_detail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {
        if($this->viewper[0]->writecheqreport==1){}else{$this->permissionError();return false;}
        if ($from == '')
            $from = $this->from;
        if ($to == '')
            $to = $this->to;
        $viewreport = $this ->input->post("view_report");

        if($viewreport == 'view_report'){
            $table_data = $this->Report_model_6->get_WriteCheque_detail();
        }
        else{
            $table_data ="";
        }
        $names_list ='';
        if($customer == 'Customer'){
            $names_list = $this->Report_model_6->get_all_customers();
        }else if($customer == 'Vendor'){
            $names_list = $this->Report_model_6->get_all_vendors();
        }else if($customer == 'OtherName'){
            $names_list = $this->Report_model_6->get_all_otherNames();
        }else{
            $names_list='';
        }
        $data['customers'] = $this->Report_model_6->WriteCheque_name();
        $data['classes'] = $this->Report_model_6->WriteCheque_classes();
        $data['sites'] = $this->Report_model_6->WriteCheque_sites();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['names_list'] = $names_list;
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
        $this->load->view('report/Write_Cheque_detail_view');
        $this->load->view('template/footer');

    }

    public function get_names(){
        $name=$this->input->post('category');
        if($name == 'Customer'){

            $result = $this->Report_model_6->get_all_customers();
            echo json_encode($result);

        }else if($name == 'Vendor'){

            $result = $this->Report_model_6->get_all_vendors();
            echo json_encode($result);
        }else if($name == 'OtherName'){

            $result = $this->Report_model_6->get_all_otherNames();
            echo json_encode($result);
        }
    }

         public function submit_Write_Cheque_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Write_Cheque_detail_pdf();

        } else if (!empty($view_report) && $view_report == 'view_report') {
//

            $this->Write_Cheque_detail_view();

        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
            $this->Write_Cheque_detail_excel();
//
        }
    }



    public function Write_Cheque_detail_view() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_6->get_WriteCheque_detail();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('category');
            $class = $this->input->post('names');
            $site = $this->input->post('site');

            $this->Write_Cheque_detail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Journal_detail();
        }
    }



    public function Write_Cheque_detail_pdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_6->get_WriteCheque_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/Write_Cheque_detail', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Journal Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Journal Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Write_Cheque_detail();
        }
    }

    public function Write_Cheque_detail_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_6->get_WriteCheque_detail();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
                }
            $title = 'Write Cheque detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_6->writeCheque_detail_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Write_Cheque_detail();
        }

    }

// **************************************Diposit - Diposit detail-----------------------------------------------

public function Diposit_detail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All', $dipositAccount = 'All', $form_type='') {
    if ($this->viewper[0]->depositdetailreport == 1) {} else { $this->permissionError(); return false;}
    if ($from == '')
        $from = $this->from;
    if ($to == '')
        $to = $this->to;

        $viewreport = $this->input->post("view_report");

        if ($viewreport == 'view_report') {
            $table_data = $this->Report_model_6->get_Diposit_detail();
         }else{
             $table_data="";
         }


    // if ($table_data == '') {

    //     $table_data = $this->Report_model_6->get_Diposit_detail();
    // }

    $data['customers'] = $this->Report_model_6->Diposit_name();
    $data['classes'] = $this->Report_model_6->Diposit_classes();
    $data['sites'] = $this->Report_model_6->Diposit_sites();
    $data['dipositAccounts'] = $this->Report_model_6->dipositAccounts();

    $data['date'] = $date;
    $data['from'] = $from;
    $data['to'] = $to;
    $data['dates'] = $date;
    $data['customer'] = $customer;
    $data['class'] = $class;
    $data['site_selected'] = $site;
    $data['dipositAccount_selected'] = $dipositAccount;
    $data["form_type"]=$form_type;

    $data['table_data'] = $table_data;
//        echo "<pre>";
//        print_r($data);

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('report/Diposit_detail_view');
    $this->load->view('template/footer');

}


     public function submit_diposit_detail() {

    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');

    if (!empty($create_report) && $create_report == 'create_report') {

        $this->Diposit_detail_pdf();

    } else if (!empty($view_report) && $view_report == 'view_report') {
//

        $this->Diposit_detail_view();

    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
        $this->Diposit_detail_excel();
//
    }
}



public function Diposit_detail_view() {
    //exit('ok');
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
//          exit('ok');

        $data = $this->Report_model_6->get_Diposit_detail();


        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $dipositAccount = $this->input->post('dipositAccount');
        $form_type = $this->input->post('form_type');

        $this->Diposit_detail($data, $from, $to, $date, $customer, $class, $site, $dipositAccount,$form_type);
    } else {
        echo validation_errors();
        //send error message to view
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        $this->Diposit_detail();
    }
}



public function Diposit_detail_pdf() {

    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
//            exit('ok');
        $data['table_data'] = $this->Report_model_6->get_Diposit_detail();
//            $data['table_data'] = '';
        $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
        $this->load->helper(array('dompdf', 'file'));
        // page info here, db calls, etc.
        $html = $this->load->view('pdf/Diposit_detail', $data, TRUE);
        // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

        $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
        $footer = 'Diposit Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
        pdf_create($html, 'Diposit Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        $this->Diposit_detail();
    }
}

public function Diposit_detail_excel() {

    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
//            exit('ok');
        $table_data = $this->Report_model_6->get_Diposit_detail();

        $date = $this->input->post('date');
        if ($date == ("" | NULL)) {
            $date = date('Y-m-d');
            }
        $title = 'Diposit Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
        $this->Report_model_6->diposit_detail_excel($table_data, $title);

        //***************************End of Excel Report*****************************//
    } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        $this->Diposit_detail();
                }

            }

//    ***************************** Stock - Stock_transfer_detail----------------------------

        public function Stock_transfer_detail($table_data = '', $from = '', $to = '', $date = 'Today', $customer = 'All', $class = 'All', $site = 'All') {

            if($this->viewper[0]->stocktransferreport==1){}else{$this->permissionError();return false;}

            if ($from == '')
                $from = $this->from;
            if ($to == '')
                $to = $this->to;
            $viewreport = $this ->input->post("view_report");
            if($viewreport == 'view_report'){
                $table_data = $this->Report_model_6->get_Stocktransfer_detail();
            }
            else{
                $table_data ="";
            }
            // if ($table_data == '') {
            //     $table_data = $this->Report_model_6->get_Stocktransfer_detail();
            // }
            // $data['customers'] = $this->Report_model_6->Stocktransfer_name();
            $data['classes'] = $this->Report_model_6->Stocktransfer_classes();
            // $data['sites'] = $this->Report_model_6->Stocktransfer_sites();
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
            $this->load->view('report/Stock_transfer_detail_view');
            $this->load->view('template/footer');

        }


         public function submit_stock_transfer_detail() {

        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');

        if (!empty($create_report) && $create_report == 'create_report') {

            $this->Stock_transfer_pdf();

        } else if (!empty($view_report) && $view_report == 'view_report') {
//

            $this->Stock_transfer_detail_view();

        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
//
            $this->Stock_transfer_excel();
//
        }
    }



    public function Stock_transfer_detail_view() {
        //exit('ok');
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//          exit('ok');

            $data = $this->Report_model_6->get_Stocktransfer_detail();


            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');

            $this->Stock_transfer_detail($data, $from, $to, $date, $customer, $class, $site);
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Stock_transfer_detail();
        }
    }



    public function Stock_transfer_pdf() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data['table_data'] = $this->Report_model_6->get_Stocktransfer_detail();
//            $data['table_data'] = '';
            $data['report_date'] = date('Y-m-d');
//            echo '<pre>';            print_r($data['data']);            exit();
            $this->load->helper(array('dompdf', 'file'));
            // page info here, db calls, etc.
            $html = $this->load->view('pdf/Stock_transfer_detail', $data, TRUE);
            // Keep spaces for preserve the format of footer.
//            $originalDate = $data['report_date'];
//            $newDate = date("Y/m/d", strtotime($originalDate));

            $date = $this->input->post('date');
//            if ($date == ("" | NULL)) {
//                $date = date('Y-m-d');
//            }
//            $footer = 'Balance Sheet                  for : ' . $date ;
            $footer = 'Stock Transfer Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
            pdf_create($html, 'Stock Transfer Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Stock_transfer_detail();
        }
    }

    public function Stock_transfer_excel() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $table_data = $this->Report_model_6->get_Stocktransfer_detail();

            $date = $this->input->post('date');
            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
                }
            $title = 'Stock Transfer Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_6->stocktransfer_detail_excel($table_data, $title);

            //***************************End of Excel Report*****************************//
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->Stock_transfer_detail();
                    }

                }

    // MHP ( 2022/03/23 )
    public function Onhand_pd_cheque_report(){
        if ($this->viewper[0]->onhandpdchequereport == 1) {} else { $this->permissionError(); return false;}
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $date = $this->input->post('dates');
        if ($from == '')
                $from = $this->from;
        if ($to == '')
            $to = $this->to;
        $viewreport = $this ->input->post("view_report");
        if($viewreport == 'view_report'){
            $table_data = $this->Report_model_6->get_Onhand_pd_cheque();
        }
        else{
            $table_data ="";
        }
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['table_data'] = $table_data;

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Onhand_pd_cheque_report');
        $this->load->view('template/footer');
    }

    public function Write_Cheque_summary() {
        if($this->viewper[0]->writecheqreport==1){}else{$this->permissionError();return false;}
        $viewreport = $this ->input->post("view_report");
        $names = $this ->input->post("names");
        $category = $this ->input->post("category");
        $dates = $this ->input->post("dates");
        $from = $this ->input->post("from");
        $to = $this ->input->post("to");

        if ($from == '')
            $from = $this->from;

        if ($to == '')
            $to = $this->to;
        
        if($viewreport == 'view_report'){
            $table_data = $this->Report_model_6->get_WriteCheque_summary();
        }
        else{
            $table_data ="";
        }

        $names_list ='';
        if($category == 'Customer'){
            $names_list = $this->Report_model_6->get_all_customers();
        }else if($category == 'Vendor'){
            $names_list = $this->Report_model_6->get_all_vendors();
        }else if($category == 'OtherName'){
            $names_list = $this->Report_model_6->get_all_otherNames();
        }else{
            // $names_list='';
            $names_list=$this->Report_model_6->get_all_customers_vendors_otherNames();
        }

        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $dates;
        $data['category'] = $category;
        $data['name'] = $names;
        $data['names_list'] = $names_list;
        $data['table_data'] = $table_data;

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Write_Cheque_summary_view');
        $this->load->view('template/footer');

    }


}
