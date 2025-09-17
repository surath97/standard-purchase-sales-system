<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Customer_reports extends MY_Controller{
    public $from;
    public $to;

    function __construct() {
        parent::__construct();
        $this->load->model('Customer_reports_model');
        $this->load->model('report_model_two');
        $this->from = '2016-01-01';
        $this->to = date('Y-m-d');
        ini_set('memory_limit', '4000M');
        ini_set('max_execution_time', 600);
    }


    public function customerBalanceDetails() {
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $submit = $this->input->post('submit');
        $selected_rep = $this->input->post('rep');

        if($submit=="view_report" || $submit==""){
        if (empty($from)) {
            $from = '2016-01-01';
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Customer_reports_model->customer_balance_detail();
        $data['rep_list'] = $this->Customer_reports_model->getAll_reps();
        $data['opening_bal'] = $this->Customer_reports_model->get_opening_balance();
        $data['customer_list'] = $this->Customer_reports_model->getAll_customers();

        $data['customers'] = $this->report_model_two->load_customers();
        $data['classes'] = $this->report_model_two->load_classes();
        $data['sites'] = $this->report_model_two->load_sites();
        $data['rep'] = $selected_rep;
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['customer1'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/AR_balance_details');
        $this->load->view('template/footer');
        }elseif ($submit="create_report") {
     $this->createCustomerBalanceDetailsPDF();
        }else if ($submit=="create_print"){
            $this->AR_balance_details_print();
        }
    }

    public  function AR_balance_details_print(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $submit = $this->input->post('submit');

        if (empty($from)) {
                $from = '2016-01-01';
            }
            if (empty($to)) {
                $to = date("Y-m-d");
            }

            $data['table_data'] = $this->Customer_reports_model->customer_balance_detail();

            $data['opening_bal'] = $this->Customer_reports_model->get_opening_balance();
            $data['customer_list'] = $this->Customer_reports_model->getAll_customers();

            $data['customers'] = $this->report_model_two->load_customers();
            $data['classes'] = $this->report_model_two->load_classes();
            $data['sites'] = $this->report_model_two->load_sites();

            $data['date'] = $date;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['dates'] = $date;
            $data['customer'] = $customer;
            $data['customer1'] = $customer;
            $data['class'] = $class;
            $data['site_selected'] = $site;
            $nopd = $this->input->post('nopd');
            $data['nopd'] = $nopd;
        $this->load->view('report/AR_balance_details_print',$data);
    }

      public function createCustomerBalanceDetailsPDF()
    {
               $this->load->helper(array('dompdf_portrait_helper', 'file'));
        $data['report_date'] = date('Y-m-d');
       $data['table_data'] = $this->Customer_reports_model->customer_balance_detail();
        $data['opening_bal'] = $this->Customer_reports_model->get_opening_balance();
        $html = $this->load->view('pdf/customerBalanceDetails_report', $data, TRUE);
//        echo $html;
//        exit();
        $footer = 'Customer Balance Details';
        $date = $this->input->post('date');
        pdf_create_portrait($html, 'Customer Balance Details -  From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to') . $date, $footer);
    }


    public function customerBalanceSummary() {
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $selected_rep = $this->input->post('rep');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
         $submit = $this->input->post('submit');

        if($submit=="view_report" || $submit==""){
        if (empty($from)) {
            $from = '2016-01-01';
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }
        $data['customer_list'] = $this->Customer_reports_model->getAll_customers();
        $data['rep_list'] = $this->Customer_reports_model->getAll_reps();
        $data['table_data'] = $this->Customer_reports_model->customer_balance_summary();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer'] = $customer;
        $data['rep'] = $selected_rep;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/AR_balance_summary');
        $this->load->view('template/footer');
        }elseif ($submit="create_report") {

            $this->createCustomerBalanceSummaryPDF();
        }else if ($submit=="create_print"){
            $this->customerBalanceSummary_print();

        }

    }

    public  function  customerBalanceSummary_print(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $submit = $this->input->post('submit');


            if (empty($from)) {
                $from = '2016-01-01';
            }
            if (empty($to)) {
                $to = date("Y-m-d");
            }
            $data['customer_list'] = $this->Customer_reports_model->getAll_customers();
            $data['table_data'] = $this->Customer_reports_model->customer_balance_summary();

            $data['date'] = $date;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['dates'] = $date;
            $nopd = $this->input->post('nopd');
            $data['nopd'] = $nopd;
        $this->load->view('report/customer_balance_summery_print',$data);
    }

     public function createCustomerBalanceSummaryPDF()
    {

               $this->load->helper(array('dompdf_portrait_helper', 'file'));
        $data['report_date'] = date('Y-m-d');
      $data['table_data'] = $this->Customer_reports_model->customer_balance_summary();
        $html = $this->load->view('pdf/customerBalanceSummary_report', $data, TRUE);

        $footer = ' Customer Balance Summary ';
        $date = $this->input->post('date');
        pdf_create_portrait($html, ' Customer Balance Summary  -  From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to') . $date, $footer);
    }



    public function aging_details() {

        $submit =   $this->input->post("submit");

        if($submit=="view" OR $submit=="") {
            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');
            $create_report = $this->input->post('create_report');
            $selected_rep = $this->input->post('rep');

            if (empty($from)) {
                $from = '2016-01-01';
            }
            if (empty($to)) {
                $to = date("Y-m-d");
            }

            $data['rep_list'] = $this->Customer_reports_model->getAll_reps();
            $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
            $data['vendorList'] = $this->Customer_reports_model->getAll_customers();
            $data['date'] = $date;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['dates'] = $date;
            $nopd = $this->input->post('nopd');
            $data['nopd'] = $nopd;
            $data['cus'] = $customer;
            $data['rep'] = $selected_rep;

            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AR_aging_details');
            $this->load->view('template/footer');
        }else if($submit=="excel"){
            $this->create_excel_aging_detail();

        }else if($submit=="create_report"){
            $this->createAging_detailsPDF();
        }else if ($submit=="create_print"){
            $this->AR_aging_details_print();

        }
    }
    public  function AR_aging_details_print(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        if (empty($from)) {
            $from = '2016-01-01';
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
        $data['vendorList'] = $this->Customer_reports_model->getAll_customers();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $data['cus'] = $customer;
        $this->load->view('report/AR_aging_details_print',$data);
    }


     public function createAging_detailsPDF()
    {
        $this->load->helper(array('dompdf_portrait_helper', 'file'));
        $data['report_date'] = date('Y-m-d');
        $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
        $html = $this->load->view('pdf/AR_details', $data, TRUE);
        $footer = 'AR Aging Detail';
        $date = $this->input->post('date');
        pdf_create_portrait($html, 'AR Aging Details -  From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to') . $date, $footer);
    }

    public function create_excel_aging_detail(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        if (empty($from)) {
            $from = '2016-01-01';
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Customer_reports_model->unpaid_bills();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;

        $this->load->view('report/AR_aging_details_excel',$data);
    }

    public function aging_summary() {

        $submit =   $this->input->post("submit");

        if($submit=="view" OR $submit=="") {
            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');
            $create_report = $this->input->post('create_report');
            $selected_rep = $this->input->post('rep');

            if (empty($from)) {
                $from = '2016-01-01';
            }
            if (empty($to)) {
                $to = date("Y-m-d");
            }

            $data['rep_list'] = $this->Customer_reports_model->getAll_reps();
            $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
            $data['vendorList'] = $this->Customer_reports_model->getAll_customers();

            $data['date'] = $date;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['dates'] = $date;
            $nopd = $this->input->post('nopd');
            $data['nopd'] = $nopd;
            $data['cus'] = $customer;
            $data['rep'] = $selected_rep;

            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AR_aging_summary');
            $this->load->view('template/footer');

        }else if($submit=="excel"){
            $this->create_excel_aging_summary();
        }elseif ($submit=="create_report") {
            $this->createaging_summaryPDF();
        }else if ($submit=="create_print"){
            $this->AR_aging_summary_print();

        }
    }

    public  function AR_aging_summary_print(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');

        if (empty($from)) {
            $from = '2016-01-01';
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
        $data['vendorList'] = $this->Customer_reports_model->getAll_customers();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $data['cus'] = $customer;
        $this->load->view('report/AR_aging_summary_print',$data);
    }

    public function createaging_summaryPDF()
    {

           //  $this->load->helper(array('dompdf', 'file'));
               $this->load->helper(array('dompdf_portrait_helper', 'file'));
        $data['report_date'] = date('Y-m-d');
        $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
        $html = $this->load->view('pdf/AR_summary', $data, TRUE);
//           echo $html ;
//           exit();
//        $originalDate = $data['report_date'];
//
//        $newDate = date("Y/m/d", strtotime($originalDate));

        $footer = 'AR Aging Summary';
        $date = $this->input->post('date');
        pdf_create_portrait($html, 'AR Summary Report -  From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to') . $date, $footer);
    }

    public function create_excel_aging_summary(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');

        if (empty($from)) {
            $from = '2016-01-01';
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;

        $this->load->view('report/AR_aging_summary_excel',$data);
    }

    public function open_invoice() {

        $submit =   $this->input->post("submit");

        if($submit=="view_report" OR $submit=="") {

            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');
            $selected_rep = $this->input->post('rep');

            if (empty($from)) {
                $from = '2016-01-01';
            }
            if (empty($to)) {
                $to = date("Y-m-d");
            }

            $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
            $data['rep_list'] = $this->Customer_reports_model->getAll_reps();

            $data['date'] = $date;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['dates'] = $date;
            $nopd = $this->input->post('nopd');
            $data['nopd'] = $nopd;
            $data['customer'] = $customer;
            $data['customers'] = $this->report_model_two->load_customers();
            $data['rep'] = $selected_rep;
            
            // $data = print_r($data, true);
            // echo '<pre>';
            // echo $data;
            // echo '</pre>';
            // exit();


            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AR_unpaid_bills');
            $this->load->view('template/footer');
        }else if ($submit=="create_report") {

            $this->createOpen_invoicePDF();

        }
    }
     public function createOpen_invoicePDF()
    {

           //  $this->load->helper(array('dompdf', 'file'));
               $this->load->helper(array('dompdf_portrait_helper', 'file'));
        $data['report_date'] = date('Y-m-d');
          $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
        $html = $this->load->view('pdf/openInvoice', $data, TRUE);
//           echo $html ;
//           exit();
//        $originalDate = $data['report_date'];
//
//        $newDate = date("Y/m/d", strtotime($originalDate));

        $footer = 'AR Aging Summary';
        $date = $this->input->post('date');
        pdf_create_portrait($html, 'AR Summary Report -  From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to') . $date, $footer);
    }

    //**************************start of void invoice report***************//
    public function void_invoice_view($table_data = '',  $from = '', $to = '', $date='All', $void='All') {

        $submit =   $this->input->post("submit");

        if($submit=="view" OR $submit=="") {
            $date = $this->input->post('dates');
            $from = $this->input->post('from');
            $to = $this->input->post('to');
            $customer = $this->input->post('customer');
            $class = $this->input->post('class');
            $site = $this->input->post('site');
            $create_report = $this->input->post('create_report');

            if (empty($from)) {
                $from = '2016-01-01';
            }
            if (empty($to)) {
                $to = date("Y-m-d");
            }

//            if ($table_data == ''){
//                $table_data = $this->report_model_three->get_saleByCustomerDetails();
//            }

            $data['table_data'] = $this->Customer_reports_model->void_invoice();
            $data['void_invoice'] = $this->Customer_reports_model->void_invoice_only();
            $data['void_cash'] = $this->Customer_reports_model->void_cash_only();
            $data['date'] = $date;
            $data['from'] = $from;
            $data['to'] = $to;
            $data['dates'] = $date;
            $data['void_selected'] = $void;
//            $nopd = $this->input->post('nopd');
//            $data['nopd'] = $nopd;

            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/voidInvoice_report');
            $this->load->view('template/footer');
        }else if($submit=="create_report"){
           // exit('pdf');
            $this->createVoid_invoicePDF();
        }
    }


  public function createVoid_invoicePDF()
    {
               $this->load->helper(array('dompdf_portrait_helper', 'file'));
        $data['report_date'] = date('Y-m-d');
            $data['table_data'] = $this->Customer_reports_model->void_invoice();

        $html = $this->load->view('pdf/VoidInvoice', $data, TRUE);
//           echo $html ;
//           exit();
        $footer = 'Void Summary Report';
        $date = $this->input->post('date');
        pdf_create_portrait($html, 'Void Summary Report -  From : ' . $this->input->post('from') . ' - To : ' . $this->input->post('to') . $date, $footer);
    }




    public function collection_report() {

        $submit =   $this->input->post("submit");

        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('classname');
        $site = $this->input->post('sitename');
        $type = $this->input->post('type');
        $data['table_data'] ='';
        if (empty($from)) {
            $from = '2000-01-01';
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }
        if($submit=="view_report" ) {
            $data['table_data'] = $this->Customer_reports_model->unpaid_bills();
        }
        $data['sites'] = $this->Customer_reports_model->getAll_sites();
        $data['classes'] = $this->Customer_reports_model->getAll_class();
        $data['cusType'] = '';//$this->Customer_reports_model->getAll_type();
        $data['vendorList'] = $this->Customer_reports_model->getAll_customers();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['class'] = $class;
        $data['type'] = $type;
        $data['site_selected'] = $site;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $data['cus'] = $customer;

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('report/Collection_unpaid_details_report');
        $this->load->view('template/footer');
        //     }elseif ($submit=="create_report") {

        //  $this->createOpen_invoicePDF();

        //     }
    }  


}
