<?php
//JE
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed');

class Report_two extends MY_Controller {

  /**
  * Index Page for this controller.
  *
  * Maps to the following URL
  * 		http://example.com/index.php/welcome
  * 	- or -
  * 		http://example.com/index.php/welcome/index
  * 	- or -
  * Since this controller is set as the default controller in
  * config/routes.php, it's displayed at http://example.com/
  *
  * So any other public methods not prefixed with an underscore will
  * map to /index.php/welcome/<method_name>
  * @see http://codeigniter.com/user_guide/general/urls.html
  *
  */
  public $from;
  public $to;

  function __construct() {

    parent::__construct();
    $this->load->model('report_model_three');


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

  public function index() {
    $this->saleByCustomerSummaryReport();
  }


  //*****************saleByCustomerSummary report**************************//

  public function saleByCustomerSummaryReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    //echo $date;
    //exit('serfsfs');
    //$data$data = array();
    if($this->viewper[0]->salesbycustomersummary==1){}else{$this->permissionError();return false;}
    if ($from == '')
    $from = $this->from;
    if ($to == '')
    $to = $this->to;
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //          exit('dfsfd');
    $viewreport = $this->input->post("view_report");

       if ($viewreport == 'view_report') {
         $table_data = $this->report_model_three->get_saleByCustomerSummary();
        }else{
            $table_data="";
        }

    // if ($table_data == ''){
    //   //            $table_data = $this->report_model_three->get_saleByCustomerSummary();
    // }
    $data['dates'] = $date;
    $data['from'] = $from; $data['to'] = $to;
    $data['customer'] = $customer;
    //        print_r($data);
    $data['class_selected'] = $class;
    $data['site_selected'] = $site;

    $data['table_data'] = $table_data;
    $data['customers'] = $this->report_model_three->load_customers();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('report/saleByCustomerSummary_report');
    $this->load->view('template/footer');
  }

  public function submitSaleByCustomerSummaryReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      if($this->exportper[0]->salesbycustomersummary==1){}else{$this->permissionError();return false;}
      $this->createSaleByCustomerSummaryReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      if($this->viewper[0]->salesbycustomersummary==1){}else{$this->permissionError();return false;}
      $this->viewSaleByCustomerSummaryReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbycustomersummary==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByCustomerSummary_report();
    } else if (!empty($create_print) && $create_print == 'create_print') {
      $this->SalebyCustomersummery_print();
    }

  }

  public  function SalebyCustomersummery_print(){
    $data['table_data'] = $this->report_model_three->get_saleByCustomerSummary();
    $data['report_date'] = date('Y-m-d');
    $this->load->view('report/SalebyCustomersummery_print',$data);
  }

  public function viewSaleByCustomerSummaryReport() {
    if($this->viewper[0]->salesbycustomersummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');
    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('date', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $data = $this->report_model_three->get_saleByCustomerSummary();
      $date = $this->input->post('date');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');
      $this->saleByCustomerSummaryReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByCustomerSummaryReport();
    }
  }

  public function create_excel_saleByCustomerSummary_report() {
    if($this->exportper[0]->salesbycustomersummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('date', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $table_data = $this->report_model_three->get_saleByCustomerSummary();

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sales By Customer Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByCustomerSummary_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByCustomerSummaryReport();
    }
  }

  public function createSaleByCustomerSummaryReport() {
    //exit('ok');
    if($this->exportper[0]->salesbycustomersummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('date', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByCustomerSummary();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf_portrait', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByCustomerSummary_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      //            $footer = 'Balance Sheet                  for : ' . $date ;
      $footer = 'Sale by Customer Summary: ' . $this->input->post('from') . '  To ' . $this->input->post('to');
      pdf_create_portrait($html, 'Sale by Customer Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByCustomerSummaryReport();
    }
  }

  //*****************end of saleByCustomerSummary report**************************//



  //*****************saleByCustomerDetails report**************************//

  public function saleByCustomerDetailsReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);
    $viewreport = $this->input->post("view_report");

            if($viewreport == 'view_report') {
            $table_data = $this->report_model_three->get_saleByCustomerDetails();
            }else{
                $table_data="";
            }

    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByCustomerDetails();
    // }

    $data['customers'] = $this->report_model_three->load_customers();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

    $data['date'] = $date;
    $data['from'] = $from;
    $data['to'] = $to;
    $data['dates'] = $date;
    $data['customer'] = $customer;
    $data['class'] = $class;
    $data['site_selected'] = $site;

    $data['table_data'] = $table_data;
    //        $data['net_income'] = $this->report_model->get_netIncome();
    //        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();
    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('report/saleByCustomerDetails_report');
    $this->load->view('template/footer');
  }

  public function submitsaleByCustomerDetailsReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
      $this->createsaleByCustomerDetailsReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
      $this->viewsaleByCustomerDetailsReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByCustomerDetails_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->SalebyCustomerdetails_print();
      //            echo 'create_excel';
    }
  }

  public  function SalebyCustomerdetails_print(){
    $data = $this->report_model_three->get_saleByCustomerDetails();
    $table_data = $this->report_model_three->get_saleByCustomerDetails();
    $data['table_data'] = $table_data;
    $date = $this->input->post('dates');
    $from = $this->input->post('from');
    $to = $this->input->post('to');
    $customer = $this->input->post('customer');
    $class = $this->input->post('class');
    $site = $this->input->post('site');
    $data['customers'] = $this->report_model_three->load_customers();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $this->load->view('report/SalebyCustomerdetails_print',$data);

  }

  public function viewsaleByCustomerDetailsReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByCustomerDetails();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleByCustomerDetailsReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByCustomerDetailsReport();
    }
  }

  public function create_excel_saleByCustomerDetails_report() {
    if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByCustomerDetails();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sales By Customer Details -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByCustomerDetails_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByCustomerDetailsReport();
    }
  }

  public function createsaleByCustomerDetailsReport() {
    //exit('ok');
    if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByCustomerDetails();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByCustomerDetails_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      //            $footer = 'Balance Sheet                  for : ' . $date ;
      $footer = 'Sale by Customer Detail:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
      pdf_create($html, 'Sale by Customer Detail -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByCustomerDetailsReport();
    }
  }

  //*****************end of saleByCustomerDetails report**************************//






  //*****************saleByItemSummary report**************************//

  public function saleByItemSummaryReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbyitemsummary==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);
    $viewreport = $this->input->post("view_report");

            if($viewreport == 'view_report') {
            $table_data = $this->report_model_three->get_saleByItemSummary();
            }else{
                $table_data="";
            }

    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByItemSummary();
    // }

    $data['items'] = $this->report_model_three->load_items();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleByItemSummary_report');
    $this->load->view('template/footer');
  }

  public function submitSaleByItemSummaryReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');



    if (!empty($create_report) && $create_report == 'create_report') {
      if($this->exportper[0]->salesbyitemsummary==1){}else{$this->permissionError();return false;}
      //                echo 'c_report';
      $this->createSaleByItemSummaryReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbyitemsummary==1){}else{$this->permissionError();return false;}
      $this->viewSaleByItemSummaryReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbyitemsummary==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByItemSummary_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->SalebyitemSummery_print();
      //            echo 'create_excel';
    }
  }

  public  function SalebyitemSummery_print(){
    $table_data = $this->report_model_three->get_saleByItemSummary();
    $data['items'] = $this->report_model_three->load_items();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/Salebyitemsummer_print',$data);
  }

  public function viewSaleByItemSummaryReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbyitemsummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByItemSummary();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleByItemSummaryReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      //            echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByItemSummaryReport();
    }
  }

  public function create_excel_saleByItemSummary_report() {
    if($this->exportper[0]->salesbyitemsummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByItemSummary();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Item Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByItemSummary_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByItemSummaryReport();
    }
  }

  public function createSaleByItemSummaryReport() {
    //exit('ok');
    if($this->exportper[0]->salesbyitemsummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByItemSummary();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByItemSummary_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Item Summary Report:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
      pdf_create($html, 'Sale by Item Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByItemSummaryReport();
    }
  }

  //*****************end of saleByItemSummary report**************************//



  //*****************saleByItemDetails report**************************//

  public function saleByItemDetailsReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbyitemdetail==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);

    $viewreport = $this->input->post("view_report");

       if ($viewreport == 'view_report') {
         $table_data = $this->report_model_three->get_saleByItemDetails();
        }else{
            $table_data="";
        }
    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByItemDetails();
    // }

    $data['items'] = $this->report_model_three->load_items();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleByItemDetails_report');
    $this->load->view('template/footer');
  }

  public function submitSaleByItemDetailsReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbyitemdetail==1){}else{$this->permissionError();return false;}
      $this->createSaleByItemDetailsReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbyitemdetail==1){}else{$this->permissionError();return false;}
      $this->viewSaleByItemDetailsReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbyitemdetail==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByItemDetails_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->Salebyitemdetails_print();
      //            echo 'create_excel';
    }
  }
  public  function Salebyitemdetails_print(){
    $table_data = $this->report_model_three->get_saleByItemDetails();
    $data['items'] = $this->report_model_three->load_items();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/Salebyitemdetails_print',$data);
  }
  public function viewSaleByItemDetailsReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbyitemdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByItemDetails();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleByItemDetailsReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByItemDetailsReport();
    }
  }

  public function create_excel_saleByItemDetails_report() {
    if($this->exportper[0]->salesbyitemdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByItemDetails();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Item Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByItemDetails_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByItemDetailsReport();
    }
  }

  public function createSaleByItemDetailsReport() {
    //exit('ok');
    if($this->exportper[0]->salesbyitemdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByItemDetails();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByItemDetails_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Item Detailed Report:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
      pdf_create($html, 'Sale by Item Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByItemDetailsReport();
    }
  }

  //*****************end of saleByItemDetails report**************************//





  //*****************saleByRepSummary report**************************//

  public function saleByRepSummaryReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbyrepsummary==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);

    $viewreport = $this->input->post("view_report");

            if($viewreport == 'view_report') {
            $table_data = $this->report_model_three->get_saleByRepSummary();
            }else{
                $table_data="";
            }
    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByRepSummary();
    // }

    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleByRepSummary_report');
    $this->load->view('template/footer');
  }

  public function submitSaleByRepSummaryReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbyrepsummary==1){}else{$this->permissionError();return false;}
      $this->createSaleByRepSummaryReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbyrepsummary==1){}else{$this->permissionError();return false;}
      $this->viewSaleByRepSummaryReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbyrepsummary==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByRepSummary_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->SalebyRepSummery_print();
      //            echo 'create_excel';
    }
  }


  public  function SalebyRepSummery_print(){
    $table_data = $this->report_model_three->get_saleByRepSummary();
    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/SalebyRepSummery_print',$data);
  }

  public function viewSaleByRepSummaryReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbyrepsummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByRepSummary();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleByRepSummaryReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      //            echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByRepSummaryReport();
    }
  }

  public function create_excel_saleByRepSummary_report() {
    if($this->exportper[0]->salesbyrepsummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByRepSummary();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Rep Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByRepSummary_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByRepSummaryReport();
    }
  }

  public function createSaleByRepSummaryReport() {
    //exit('ok');
    if($this->exportper[0]->salesbyrepsummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByRepSummary();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf_portrait', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByRepSummary_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Rep Summary Report:   ' . $this->input->post('from') . ' To ' . $this->input->post('to');
      pdf_create_portrait($html, 'Sale by Rep Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByRepSummaryReport();
    }
  }

  //*****************end of saleByRepSummary report**************************//



  //*****************saleByRepDetails report**************************//

  public function saleByRepDetailsReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbyrepdetail==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);

    $viewreport = $this->input->post("view_report");

       if ($viewreport == 'view_report') {
         $table_data = $this->report_model_three->get_saleByRepDetails();
        }else{
            $table_data="";
        }
    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByRepDetails();
    // }

    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleByRepDetails_report');
    $this->load->view('template/footer');
  }

  public function submitSaleByRepDetailsReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbyrepdetail==1){}else{$this->permissionError();return false;}
      $this->createSaleByRepDetailsReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbyrepdetail==1){}else{$this->permissionError();return false;}
      $this->viewSaleByRepDetailsReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbyrepdetail==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByRepDetails_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->SalebyRepdetails_print();
      //            echo 'create_excel';
    }
  }

  public  function SalebyRepdetails_print(){
    $table_data = $this->report_model_three->get_saleByRepDetails();
    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/SalebyRepdetails_print',$data);
  }

  public function viewSaleByRepDetailsReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbyrepdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByRepDetails();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleByRepDetailsReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByRepDetailsReport();
    }
  }

  public function create_excel_saleByRepDetails_report() {
    if($this->exportper[0]->salesbyrepdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByRepDetails();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Rep Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByRepDetails_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByRepDetailsReport();
    }
  }

  public function createSaleByRepDetailsReport() {
    //exit('ok');
    if($this->exportper[0]->salesbyrepdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByRepDetails();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByRepDetails_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Rep Detailed Report:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
      pdf_create($html, 'Sale by Rep Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByRepDetailsReport();
    }
  }

  //*****************end of saleByRepDetails report**************************//






  //*****************saleByClassSummary report**************************//

  public function saleByClassSummaryReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbyclasssummary==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);
    $viewreport = $this->input->post("view_report");

            if($viewreport == 'view_report') {
            $table_data = $this->report_model_three->get_saleByClassSummary();
            }else{
                $table_data="";
            }

    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByClassSummary();
    // }

    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleByClassSummary_report');
    $this->load->view('template/footer');
  }

  public function submitSaleByClassSummaryReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbyclasssummary==1){}else{$this->permissionError();return false;}
      $this->createSaleByClassSummaryReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbyclasssummary==1){}else{$this->permissionError();return false;}
      $this->viewSaleByClassSummaryReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbyclasssummary==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByClassSummary_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->SalebyclassSummery_print();
      //            echo 'create_excel';
    }
  }

  public  function SalebyclassSummery_print(){
    $table_data = $this->report_model_three->get_saleByClassSummary();
    $data['table_data'] = $table_data;
    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $this->load->view('report/Salebyclasssummery_print',$data);
  }

  public function viewSaleByClassSummaryReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbyclasssummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByClassSummary();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleByClassSummaryReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      //            echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByClassSummaryReport();
    }
  }

  public function create_excel_saleByClassSummary_report() {
    if($this->exportper[0]->salesbyclasssummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByClassSummary();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Class Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByClassSummary_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByClassSummaryReport();
    }
  }

  public function createSaleByClassSummaryReport() {
    //exit('ok');
    if($this->exportper[0]->salesbyclasssummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByClassSummary();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf_portrait', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByClassSummary_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Class Summary Report:   ' . $this->input->post('from') . ' To ' . $this->input->post('to');
      pdf_create_portrait($html, 'Sale by Class Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByClassSummaryReport();
    }
  }

  //*****************end of saleByClassSummary report**************************//



  //*****************saleByClassDetails report**************************//

  public function saleByClassDetailsReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbyclassdetail==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);

    $viewreport = $this->input->post("view_report");

            if($viewreport == 'view_report') {
            $table_data = $this->report_model_three->get_saleByClassDetails();
            }else{
                $table_data="";
            }

    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByClassDetails();
    // }

    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleByClassDetails_report');
    $this->load->view('template/footer');
  }

  public function submitSaleByClassDetailsReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbyclassdetail==1){}else{$this->permissionError();return false;}
      $this->createSaleByClassDetailsReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbyclassdetail==1){}else{$this->permissionError();return false;}
      $this->viewSaleByClassDetailsReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbyclassdetail==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleByClassDetails_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->Salebyclassdetails_print();
      //            echo 'create_print';
    }
  }

  public  function Salebyclassdetails_print(){
    //        echo 'create_print';
    $table_data = $this->report_model_three->get_saleByClassDetails();
    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/Salebyclassdetails_print',$data);
  }

  public function viewSaleByClassDetailsReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbyclassdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByClassDetails();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleByClassDetailsReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByClassDetailsReport();
    }
  }

  public function create_excel_saleByClassDetails_report() {
    if($this->exportper[0]->salesbyclassdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByClassDetails();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Class Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleByClassDetails_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByClassDetailsReport();
    }
  }

  public function createSaleByClassDetailsReport() {
    //exit('ok');
    if($this->exportper[0]->salesbyclassdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByClassDetails();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleByClassDetails_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Class Detailed Report:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
      pdf_create($html, 'Sale by Class Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleByClassDetailsReport();
    }
  }

  //*****************end of saleByClassDetails report**************************//
  //    **********************************************************************************
  //    **********************************************************************************
  //    **********************************************************************************
  //    **********************************************************************************
  //     **********************************************************************************
  //
  //*****************saleBySiteSummary report**************************//

  public function saleBySiteSummaryReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbysitesummary==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);
    $viewreport = $this->input->post("view_report");

      if($viewreport == 'view_report') {
      $table_data = $this->report_model_three->get_saleBySiteSummary();
      }else{
          $table_data="";
      }

    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleBySiteSummary();
    // }

    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleBySiteSummary_report');
    $this->load->view('template/footer');
  }

  public function submitSaleBySiteSummaryReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbysitesummary==1){}else{$this->permissionError();return false;}
      $this->createSaleBySiteSummaryReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      if($this->viewper[0]->salesbysitesummary==1){}else{$this->permissionError();return false;}
      //            echo 'view_report';
      $this->viewSaleBySiteSummaryReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbysitesummary==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleBySiteSummary_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->Salebysitesummery_print();
      //            echo 'create_print';
    }
  }

  public  function Salebysitesummery_print(){
    $table_data = $this->report_model_three->get_saleBySiteSummary();
    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/Salebysitesummery_print',$data);
  }

  public function viewSaleBySiteSummaryReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbysitesummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleBySiteSummary();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleBySiteSummaryReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      //            echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleBySiteSummaryReport();
    }
  }

  public function create_excel_saleBySiteSummary_report() {
    if($this->exportper[0]->salesbysitesummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleBySiteSummary();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Site Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleBySiteSummary_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleBySiteSummaryReport();
    }
  }

  public function createSaleBySiteSummaryReport() {
    //exit('ok');
    if($this->exportper[0]->salesbysitesummary==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleBySiteSummary();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf_portrait', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleBySiteSummary_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Site Summary Report:   ' . $this->input->post('from') . ' To ' . $this->input->post('to');
      pdf_create_portrait($html, 'Sale by Site Summary Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleBySiteSummaryReport();
    }
  }

  //*****************end of saleBySiteSummary report**************************//



  //*****************saleBySiteDetails report**************************//

  public function saleBySiteDetailsReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbysitedetail==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);
    $viewreport = $this->input->post("view_report");

            if($viewreport == 'view_report') {
            $table_data = $this->report_model_three->get_saleBySiteDetails();
            }else{
                $table_data="";
            }

    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleBySiteDetails();
    // }

    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/saleBySiteDetails_report');
    $this->load->view('template/footer');
  }

  public function submitSaleBySiteDetailsReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbysitedetail==1){}else{$this->permissionError();return false;}
      $this->createSaleBySiteDetailsReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      if($this->viewper[0]->salesbysitedetail==1){}else{$this->permissionError();return false;}
      //            echo 'view_report';
      $this->viewSaleBySiteDetailsReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbysitedetail==1){}else{$this->permissionError();return false;}
      $this->create_excel_saleBySiteDetails_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->Salebysitedetails_print();
      //            echo 'create_print';
    }
  }

  public  function Salebysitedetails_print(){
    $table_data = $this->report_model_three->get_saleBySiteDetails();
    $data['customers'] = $this->report_model_three->load_rep();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/Salebysitedetails_print',$data);
  }
  public function viewSaleBySiteDetailsReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbysitedetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleBySiteDetails();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->saleBySiteDetailsReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleBySiteDetailsReport();
    }
  }

  public function create_excel_saleBySiteDetails_report() {
    if($this->exportper[0]->salesbysitedetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleBySiteDetails();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Sale by Site Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_saleBySiteDetails_report($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleBySiteDetailsReport();
    }
  }

  public function createSaleBySiteDetailsReport() {
    //exit('ok');
    if($this->exportper[0]->salesbysitedetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleBySiteDetails();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/saleBySiteDetails_report', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      $footer = 'Sale by Site Detailed Report:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
      pdf_create($html, 'Sale by Site Detailed Report -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->saleBySiteDetailsReport();
    }
  }

  //*****************end of saleBySiteDetails report**************************//

  //*****************items_sold_to_customers report**************************//

  public function items_sold_to_customersReport($table_data = '',  $from = '', $to = '', $date='Today', $customer='All', $class='All', $site='All') {
    if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    if ($from == '') {
      // $from = $this->from;
      $from=date('Y-m-d');
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
              //  $date = date('Y-m-d');
    //        exit($date);

    $viewreport = $this->input->post("view_report");

    if($viewreport == 'view_report') {
    $table_data = $this->report_model_three->get_saleByCustomerDetails();
    }else{
        $table_data="";
    }
    // if ($table_data == ''){
    //   $table_data = $this->report_model_three->get_saleByCustomerDetails();
    // }

    $data['customers'] = $this->report_model_three->load_customers();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

    $data['date'] = $date;
    $data['from'] = $from;
    $data['to'] = $to;
    $data['dates'] = $date;
    $data['customer'] = $customer;
    $data['class'] = $class;
    $data['site_selected'] = $site;

    $data['table_data'] = $table_data;
    //        $data['net_income'] = $this->report_model->get_netIncome();
    //        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();
    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('report/Items_sold_to_customers_report');
    $this->load->view('template/footer');
  }

  public function submititems_sold_to_customersReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
      $this->createitems_sold_to_customersReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
      $this->viewitems_sold_to_customersReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
      $this->create_excel_items_sold_to_customersReport();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->Itemsoldtocustomer_print();
      //            echo 'create_print';
    }
  }

  public  function Itemsoldtocustomer_print(){
    $table_data = $this->report_model_three->get_saleByCustomerDetails();
    $data['customers'] = $this->report_model_three->load_customers();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();
    $data['table_data'] = $table_data;
    $this->load->view('report/itemsoldtocustomer_print',$data);
  }

  public function viewitems_sold_to_customersReport() {
    //        exit('ok');
    if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data = $this->report_model_three->get_saleByCustomerDetails();
      $date = $this->input->post('dates');
      $from = $this->input->post('from');
      $to = $this->input->post('to');
      $customer = $this->input->post('customer');
      $class = $this->input->post('class');
      $site = $this->input->post('site');

      $this->items_sold_to_customersReport($data, $from, $to, $date, $customer, $class, $site );
    } else {
      echo validation_errors();
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->items_sold_to_customersReport();
    }
  }

  public function create_excel_items_sold_to_customersReport() {
    if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      $table_data = $this->report_model_three->get_saleByCustomerDetails();
      //            exit('ok');

      $date = $this->input->post('date');
      if ($date == ("" | NULL)) {
        $date = date('Y-m-d');
      }
      $title = 'Items Sold to Customers -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
      $this->report_model_three->create_excel_items_sold_to_customersReport($table_data, $title );

      //***************************End of Excel Report*****************************//
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->items_sold_to_customersReport();
    }
  }

  public function createitems_sold_to_customersReport() {
    //exit('ok');
    if($this->exportper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
    $this->load->library('form_validation');
    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
    $this->form_validation->set_rules('dates', 'date', 'required|trim', array('required' => 'This is Required.'));
    if ($this->form_validation->run()) {
      //            exit('ok');
      $data['table_data'] = $this->report_model_three->get_saleByCustomerDetails();
      //            $data['table_data'] = '';
      $data['report_date'] = date('Y-m-d');
      //            echo '<pre>';            print_r($data['data']);            exit();
      $this->load->helper(array('dompdf', 'file'));
      // page info here, db calls, etc.
      $html = $this->load->view('pdf/items_sold_to_customersReport_pdf', $data, TRUE);
      // Keep spaces for preserve the format of footer.
      //            $originalDate = $data['report_date'];
      //            $newDate = date("Y/m/d", strtotime($originalDate));

      $date = $this->input->post('date');
      //            if ($date == ("" | NULL)) {
      //                $date = date('Y-m-d');
      //            }
      //            $footer = 'Balance Sheet                  for : ' . $date ;
      $footer = 'Items Sold to Customers:            From ' . $this->input->post('from') . '   To  ' . $this->input->post('to');
      browser_open_pdf_without_comName($html, 'Items Sold to Customers -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
    } else {
      //send error message to view
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->items_sold_to_customersReport();
    }
  }

  //*****************end of items_sold_to_customers report**************************//
  public function itemRevenueDetails($table_data = '', $from = '', $to = '', $date = 'All', $customer = 'All', $class = 'All', $site = 'All') {
    if ($this->viewper[0]->salesbyitemdetail == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    if ($from == '') {
      $from = $this->from;
    }
    if ($to == '') {
      $to = $this->to;
    }
    //        if ($date == '')
    //            $date = date('Y-m-d');
    //        exit($date);


    if ($table_data == '') {
      $table_data = $this->report_model_three->get_saleByItemDetails();
    }

    $data['items'] = $this->report_model_three->load_items();
    $data['classes'] = $this->report_model_three->load_classes();
    $data['sites'] = $this->report_model_three->load_sites();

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
    $this->load->view('report/Item_revenue_details');
    $this->load->view('template/footer');
  }


}

// end of class
