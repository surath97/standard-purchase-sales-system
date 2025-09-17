<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Vendor_reports extends MY_Controller {

    public $from;
    public $to;

    function __construct() {
        parent::__construct();
        $this->load->model('Vendor_reports_model');
        $this->load->model('report_model_two');
        $this->load->model('Report_controller_model');
        $this->from = $this->superFrom;
        $this->to = date('Y-m-d');
        ini_set('memory_limit', '4000M');
        ini_set('max_execution_time', 600);
    }

    public function venderBalanceDetails() {
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');
        $view_report = $this->input->post('view_report');

        if (empty($from)) {
            $from =  '1990-01-01' ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        if($view_report == 'view_report'){
            $data['table_data'] = $this->Vendor_reports_model->vendor_balance_detail();
            $data['opening_bal'] = $this->Vendor_reports_model->get_opening_balance();
        }


        $data['customers'] = $this->Vendor_reports_model->load_vendor();
        $data['classes'] = $this->report_model_two->load_classes();
        $data['sites'] = $this->report_model_two->load_sites();


        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['custome'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;

        if (!empty($create_report) && $create_report == "create_report") {
            //echo "xxx";
            $data['header'] = $this->Report_controller_model->getHeaderData();

            $this->load->helper(array('dompdf_portrait', 'file'));
            $html = $this->load->view("pdf/venderBalanceDetails.php", $data, TRUE);
            //            echo $html;
            $footer = 'Vender Balance Details ' . $this->input->post('from') . '  To ' . $this->input->post('to');
            pdf_create_portrait($html, 'Vender Balance Details -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else if ($create_print=="create_print"){
            $this->ap_balance_details_print();

        } else {
            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AP_balance_details');
            $this->load->view('template/footer');
        }
    }

    public  function ap_balance_details_print(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');

        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->vendor_balance_detail();

        $data['opening_bal'] = $this->Vendor_reports_model->get_opening_balance();


        $data['customers'] = $this->Vendor_reports_model->load_vendor();
        $data['classes'] = $this->report_model_two->load_classes();
        $data['sites'] = $this->report_model_two->load_sites();


        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['custome'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $this->load->view('report/ap_balance_details_print',$data);
    }

    public function venderBalanceSummary() {
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');
        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->vendor_balance_summary();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;

        if (!empty($create_report) && $create_report == "create_report") {
            $data['header'] = $this->Report_controller_model->getHeaderData();
            $this->load->helper(array('dompdf_portrait', 'file'));
            $html = $this->load->view("pdf/venderBalanceSummary.php", $data, TRUE);
            $footer = 'Vender Balance Summary ' . $this->input->post('from') . '  To ' . $this->input->post('to');
            pdf_create_portrait($html, 'Vender Balance Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else if ($create_print=="create_print"){
            $this->ap_balance_summery_print();

        }else {
            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AP_balance_summary');
            $this->load->view('template/footer');
        }
    }


    public  function ap_balance_summery_print(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');
        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->vendor_balance_summary();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $this->load->view('report/ap_balance_summer_print',$data);

    }
    public function unpaid_bills() {
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->unpaid_bills2();
        $data['customers']  = $this->Vendor_reports_model->load_vendor();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $data['selcus'] = $customer;

        if (!empty($create_report) && $create_report == "create_report") {

            $data['header'] = $this->Report_controller_model->getHeaderData();

            $this->load->helper(array('dompdf_portrait', 'file'));
            $html = $this->load->view("pdf/APUnpaidBills.php", $data, TRUE);

            $footer = 'AP Unpadid Bills ' . $this->input->post('from') . '  To ' . $this->input->post('to');
            pdf_create_portrait($html, 'AP Unpadid Bills -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        } else {
            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AP_unpaid_bills');
            $this->load->view('template/footer');
        }
    }

    public function aging_details() {
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');
        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->unpaid_bills();
         $data['vendorList'] = $this->Vendor_reports_model->load_vendor();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['cus'] = $customer;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        if (!empty($create_report) && $create_report == "create_report") {

            $data['header'] = $this->Report_controller_model->getHeaderData();

            $this->load->helper(array('dompdf_portrait', 'file'));
            $html = $this->load->view("pdf/APAgingDetails.php", $data, TRUE);

            $footer = 'AP A1ging Details ' . $this->input->post('from') . '  To ' . $this->input->post('to');
            pdf_create_portrait($html, 'AP Aging Details -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        }else if ($create_print=="create_print"){
            $this->AP_aging_details_print();

        } else {
            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AP_aging_details');
            $this->load->view('template/footer');
        }
    }
    public  function AP_aging_details_print(){
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');
        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->unpaid_bills();
        $data['vendorList'] = $this->Vendor_reports_model->load_vendor();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['cus'] = $customer;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $this->load->view('report/ap_aging_details_print',$data);
    }

    public function aging_summary() {

        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');

        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->unpaid_bills();
        $data['vendorList'] = $this->Vendor_reports_model->load_vendor();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['cus'] = $customer;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;

        if (!empty($create_report) && $create_report == "create_report") {
            $data['header'] = $this->Report_controller_model->getHeaderData();

            $this->load->helper(array('dompdf_portrait', 'file'));
            $html = $this->load->view("pdf/APAgingSummary.php", $data, TRUE);
            $footer = 'AP Aging Summary ' . $this->input->post('from') . '  To ' . $this->input->post('to');
            pdf_create_portrait($html, 'AP Aging Summary -  From : ' . $this->input->post('from') . '   To : ' . $this->input->post('to'), $footer);
        }else if ($create_print=="create_print"){
            $this->AP_aging_print();

        } else {
            $this->load->view('template/header', $data);
            $this->load->view('template/navigation');
            $this->load->view('report/AP_aging_summary');
            $this->load->view('template/footer');
        }
    }

    public  function AP_aging_print()
    {
        $date = $this->input->post('dates');
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');
        $create_report = $this->input->post('create_report');
        $create_print = $this->input->post('create_print');

        if (empty($from)) {
            $from =  $this->from ;
        }
        if (empty($to)) {
            $to = date("Y-m-d");
        }

        $data['table_data'] = $this->Vendor_reports_model->unpaid_bills();
        $data['vendorList'] = $this->Vendor_reports_model->load_vendor();
        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['cus'] = $customer;
        $nopd = $this->input->post('nopd');
        $data['nopd'] = $nopd;
        $this->load->view('report/ap_aging_print',$data);


    }
}
