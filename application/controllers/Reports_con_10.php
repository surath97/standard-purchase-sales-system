<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed');

class Reports_con_10 extends MY_Controller {

 public $from;
 public $to;

    function __construct() {

        parent::__construct();
        //$this->load->model('report_model_four');
        $this->load->model('Report_model_10');


        $this->from = '1900-01-01';
        $this->to = date('Y-m-d');
        // to prevent memory limit exeed error  (2015.11.26)   //by Kapila
        ini_set('memory_limit', '2000M');
        ini_set('max_execution_time', 1000);
    }

    public function index(){
        if($this->viewper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}
        $this->get_summary();
    }

    public function get_summary($table_data = '',  $from = '', $to = '',$site='All', $date='All', $item='All'){
        if($this->viewper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}

		$data['list'] = $this->Report_model_10->get_sites();

        if ($from == ''){
            $from = $this->from;
        }
        if ($to == ''){
            $to = $this->to;
        }

        if ($site == ''){
            $site='All';
        }


        if($site!='All'){
            $table_data = $this->Report_model_10->get_Summarytosite($site);
            $data['names'] = $this->Report_model_10->get_nametosite($site);

        }else{
			 
			if ($table_data == ''){
				// $table_data = $this->Report_model_10->get_Summary();
                
			}
		}

        $data['names'] = $this->Report_model_10->get_sites();
        $data['itemList'] = $this->Report_model_10->getItemList();
        $data['site_selected'] = $site;
        $data['item_selected'] = $item;
        $data['dates'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['table_data'] = $table_data;
        $data['sites'] = $this->Report_model_10->load_sites();

        // echo "<pre>";
        // print_r($data);
        // exit('Exit');
        
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('report/StockValuationDetail_bySite');
        $this->load->view('template/footer');
    }
       public function submitReport() {
        $create_report = $this->input->post('create_report');
        $create_excel = $this->input->post('create_excel');
        $view_report = $this->input->post('view_report');
        $create_print = $this->input->post('create_print');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $date = $this->input->post('dates');
        if (!empty($create_report) && $create_report == 'create_report') {
             if($this->exportper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}
            $this->createReport();
        } else if (!empty($view_report) && $view_report == 'view_report') {
             if($this->viewper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}
            $this->viewReport();
        } else if (!empty($create_excel) && $create_excel == 'create_excel') {
             if($this->exportper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}
            $this->create_excel_report();
        }else if (!empty($create_print) && $create_print == 'create_print') {
            $this->stockvaluation_by_site_summery();
        }
    }

    public  function stockvaluation_by_site_summery(){

        $data = $this->Report_model_10->get_Summary();
        $data['sites'] = $this->Report_model_10->load_sites();
        $data['itemList'] = $this->Report_model_10->getItemList();
        $this->load->view('report/stockvaluationsite_summery_print',$data);
    }
     public function viewReport() {
          if($this->viewper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}
            $data = $this->Report_model_10->get_Summary();
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $site = $this->input->post('site');
            $date = $this->input->post('dates');
            $item = $this->input->post('item');

            $this->get_summary($data, $from, $to,$site, $date, $item);

    }

     public function createReport() {
         if($this->exportper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $site = $this->input->post('site');
        $date = $this->input->post('dates');
        $data['names'] = $this->Report_model_10->get_sites();
        if ($from == ''){
            $from = $this->from;
        }
        if ($to == ''){
            $to = $this->to;
        }

        $table_data = $this->Report_model_10->get_Summary();
        if ($site == ''){
            $site='All';
        }
        if($site!='All'){
            $table_data = $this->Report_model_10->get_Summarytosite($site);
            $data['names'] = $this->Report_model_10->get_nametosite($site);
        }

        $data['site_selected'] = $site;
        $data['dates'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['table_data'] = $table_data;
		$data['itemList'] = $this->Report_model_10->getItemList();
        $data['report_date'] = date('Y-m-d');
        $html = $this->load->view('pdf/StockValuation_BySite', $data, TRUE);

        $this->load->helper(array('dompdf', 'file'));
        $footer = 'Stock by site: ' . $this->input->post('from') . '  To ' . $this->input->post('to');
        pdf_create($html, 'Stock by site -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);

     }

     public function create_excel_report() {
         if($this->exportper[0]->stockvaluationdetailbysite==1){}else{$this->permissionError();return false;}
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $site = $this->input->post('site');
        $date = $this->input->post('dates');
        $names = $this->Report_model_10->get_sites();
        if ($from == ''){
            $from = $this->from;
        }
        if ($to == ''){
            $to = $this->to;
        }

        $table_data = $this->Report_model_10->get_Summary();
        if ($site == ''){
            $site='All';
        }
        if($site!='All'){
            $table_data = $this->Report_model_10->get_Summarytosite($site);
            $names = $this->Report_model_10->get_nametosite($site);
        }

        $site_selected = $site;
        $dates = $date;
        $report_date= date('Y-m-d');

            if ($date == ("" | NULL)) {
                $date = date('Y-m-d');
            }
            $title = 'Stock by site -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to');
            $this->Report_model_10->create_excel_report($table_data,$names,$dates,$from,$to, $title);

    }
}
