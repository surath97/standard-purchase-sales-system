<?php
/**
 * Created by PhpStorm.
 * User: Php
 * Date: 11/25/2016
 * Time: 9:36 AM
 */

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Snapshot_con extends MY_Controller {


    function __construct() {

        parent::__construct();
        $this->load->model('report_model_three');
        $this->load->model('Snapshot_model');

        $this->from = '1900-01-01';
        $this->to = date('Y-m-d');

        // to prevent memory limit exeed error  (2015.11.26)
        ini_set('memory_limit', '2000M');
        ini_set('max_execution_time', 300);
    }
    public function iframe_snap_1(){

            $table_data2 = $this->Snapshot_model->get_saleByCusItemDetails_ajax();



            $table_data = $this->Snapshot_model->get_saleByCustomerDetails();

        $data['items'] = $this->report_model_three->load_items();
        $data['customers'] = $this->report_model_three->load_customers();
        $data['classes'] = $this->report_model_three->load_classes();
        $data['sites'] = $this->report_model_three->load_sites();

//print_r($table_data2);
//        exit();

        $data['table_data'] = $table_data;
        $data['table_data2'] = $table_data2;


        $this->load->view("iframe_snap_1",$data);
    }
//    public function index(){
//
//        $this->load->view('template/header');
//        $this->load->view('template/navigation');
//        $this->load->view('Snapshot_view');
//        $this->load->view('template/footer');
//    }

    public function index($table_data2 = '',$table_data = '',  $from = '', $to = '', $date='All', $customer='All', $class='All', $site='All') {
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

        if ($table_data2 == ''){
            $table_data2 = $this->Snapshot_model->get_saleByCusItemDetails();
        }

        if ($table_data == ''){
            $table_data = $this->Snapshot_model->get_saleByCustomerDetails();
        }

        $data['items'] = $this->report_model_three->load_items();
        $data['customers'] = $this->report_model_three->load_customers();
        $data['classes'] = $this->report_model_three->load_classes();
        $data['sites'] = $this->report_model_three->load_sites();

        $data['date'] = $date;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = $date;
        $data['customer1'] = $customer;
        $data['class'] = $class;
        $data['site_selected'] = $site;

        $data['table_data'] = $table_data;
        $data['table_data2'] = $table_data2;
//        $data['net_income'] = $this->report_model->get_netIncome();
//        $data['retaining_earnings'] = $this->report_model->get_retainingEarnings();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Snapshot_view');
        $this->load->view('template/footer');
    }

    public function viewsaleByCustomerDetailsReport() {
//        exit('ok');
        if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

//        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
//        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('customer', 'Customer', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data2 = $this->Snapshot_model->get_saleByCusItemDetails();
            $data = $this->Snapshot_model->get_saleByCustomerDetails();
            $date = '';
            $from = '1900-01-01';
            $to = date('Y-m-d');
            $customer = $this->input->post('customer');
            $class = '';
            $site = '';

            $this->index($data2,$data, $from, $to, $date, $customer, $class, $site );
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    public function viewsaleByItemDetailsReport() {
//        exit('ok');
        if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

//        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
//        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('customer2', 'Customer', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
            $data2 = $this->Snapshot_model->get_saleByCusItemDetails();
            $data = $this->Snapshot_model->get_saleByCustomerDetails();
            $date = $this->input->post('dates');
            $from = '1900-01-01';
            $to = date('Y-m-d');
            $customer = $this->input->post('customer2');
            $class = '';
            $site = '';

            $this->index($data2,$data, $from, $to, $date, $customer, $class, $site );
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    public function viewsaleByItemDetailsReport_via_ajax() {
//        exit('ok');
        if($this->viewper[0]->salesbycustomerdetail==1){}else{$this->permissionError();return false;}
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

//        $this->form_validation->set_rules('from', 'From', 'required|trim', array('required' => 'This is Required.'));
//        $this->form_validation->set_rules('to', 'To', 'required|trim', array('required' => 'This is Required.'));
        $this->form_validation->set_rules('customer2', 'Customer', 'required|trim', array('required' => 'This is Required.'));
        if ($this->form_validation->run()) {
//            exit('ok');
//            $data['data2'] = $this->Snapshot_model->get_saleByCusItemDetails();
            $table_data2 =$this->Snapshot_model->get_saleByCusItemDetails_ajax();
//            $data['data'] = $this->Snapshot_model->get_saleByCustomerDetails();
//            $data['date'] = $this->input->post('dates');
//            $data['from'] = $this->input->post('from_date');
//            $data['to'] = $this->input->post('to_date');
//            $data['customer'] = $this->input->post('customer2');
//            $data['class'] = '';
//            $data['site'] = '';


//            foreach ($item_data as $item_dat){
                if ($table_data2!=null){
                    echo json_encode($table_data2);
                }else{

                }
//            }

//            $this->index($data2,$data, $from, $to, $date, $customer, $class, $site );
        } else {
            echo validation_errors();
            //send error message to view
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }
}