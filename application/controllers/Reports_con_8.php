<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed');

class Reports_con_8 extends MY_Controller {

  public $from;
  public $to;
  function __construct() {

    parent::__construct();
    $this->load->model('report_model_four');
    $this->load->model('Report_model_8');


    $this->from = '1900-01-01';
    $this->to = date('Y-m-d');
    // to prevent memory limit exeed error  (2015.11.26)   //by Kapila
    ini_set('memory_limit', '2000M');
    ini_set('max_execution_time', 300);
  }

  public function index(){
    if($this->viewper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
    $this->get_summary();
  }

  public function get_summary($table_data = '',  $from = '', $to = ''){
    if($this->viewper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
    if ($from == '')
    $from = $this->from;
    if ($to == '')
    $to = $this->to;
    if ($table_data == ''){
      // $table_data = $this->Report_model_8->get_Summary();
    }
    $names =$this->Report_model_8->get_Names();
    $data['itemCat']    =   $this->report_model_four->load_item_type();
    $data['from'] = $from;
    $data['to'] = $to;
    $data['table_data'] = $table_data;
    $data['names'] = $names;
    $data['cat']        =   $this->input->post('catName');

    $this->load->view('template/header',$data);
    $this->load->view('template/navigation');
    $this->load->view('report/Stockvaluation_summary');
    $this->load->view('template/footer');
  }
  public function submitReport() {
    $create_report = $this->input->post('create_report');
    $create_excel = $this->input->post('create_excel');
    $view_report = $this->input->post('view_report');
    $create_print = $this->input->post('create_print');

    if (!empty($create_report) && $create_report == 'create_report') {
      //                echo 'c_report';
      if($this->exportper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
      $this->createReport();
    } else if (!empty($view_report) && $view_report == 'view_report') {
      //            echo 'view_report';
      if($this->viewper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
      $this->viewReport();
    } else if (!empty($create_excel) && $create_excel == 'create_excel') {
      if($this->exportper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
      $this->create_excel_report();
      //            echo 'create_excel';
    }else if (!empty($create_print) && $create_print == 'create_print') {
      $this->Stockvaluation_summary_print();
      //            echo 'create_excel';
    }
  }


  public  function Stockvaluation_summary_print(){

    $table_data = $this->Report_model_8->get_Summary();
    $data['companydata'] = $this->Report_model_8->getcompanydata();

    $names =$this->Report_model_8->get_Names();
    $data['table_data'] = $table_data;
    $data['names'] = $names;
    $this->load->view('report/stockvaluation_summery_print',$data);

  }
  public function viewReport() {
    if($this->viewper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
    $data = $this->Report_model_8->get_Summary();
    $from = $this->input->post('from');
    $to = $this->input->post('to');
    $this->get_summary($data, $from, $to);
  }

  public function createReport() {
    if($this->exportper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
    $data['table_data'] = $this->Report_model_8->get_Summary();
    $data['names'] =$this->Report_model_8->get_Names();
    $data['report_date'] = date('Y-m-d');
    $html = $this->load->view('pdf/StockValuation_Summary', $data, TRUE);
    $this->load->helper(array('dompdf', 'file'));
    $date = $this->input->post('date');
    $footer = 'Stock Valuation Summary : ' . $this->input->post('from') . '  To ' . $this->input->post('to');
    pdf_create($html, 'Stock Valuation Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);

  }

  public function create_excel_report() {
    if($this->exportper[0]->stockvaluationsummary==1){}else{$this->permissionError();return false;}
    $table_data= $this->Report_model_8->get_Summary();
    $names = $this->Report_model_8->get_Names();

    $date = $this->input->post('date');
    if ($date == ("" | NULL)) {
      $date = date('Y-m-d');
    }
    $title = 'Stock Valuation Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
    $this->Report_model_8->create_excel_report($table_data,$names, $title);

  }
}
