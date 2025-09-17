<?php

defined('BASEPATH') OR exit('No direct script access allowed');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Inventory_center_con extends MY_Controller
{


    function __construct()
    {
        parent::__construct();

        ini_set('memory_limit', '2000M'); //add to constructor
        ini_set('max_execution_time', 300);//add to constructor

        $this->load->model('Item_List_Model');

        $this->load->model('Customer_center_model');
        $this->load->model('Customer_list_model');

        $this->load->model('Invoice_model');
        $this->load->model('Purches_requsisition_Model');
        $this->to = date('Y-m-d');
        $this->load->model('Preference_model');

        $this->load->model('report_model_two');
        $this->load->model('Inventory_center_model');

        /*below use for get chart data*/
        $this->load->model('report_model_three');
        $this->load->model('Snapshot_model');

        $this->from = '1900-01-01';
        $this->to = date('Y-m-d');
    }

    public function index(){


        $data['item'] = $this->Item_List_Model->getItemList();
        $data['itemInactive'] = $this->Item_List_Model->getItemList_blocked();
        $data['itemInven'] = $this->Item_List_Model->get_inven_items();
        $data['itemService'] = $this->Item_List_Model->get_service_items();
        $data['itemNInven'] = $this->Item_List_Model->get_Ninven_items();
        $data['itemAssemble'] = $this->Item_List_Model->get_assemble_items();
        $data['itemInvenBlocked'] = $this->Item_List_Model->get_inven_items_blockd();
        
//        $data['getAVGItem'] = $this->Item_List_Model->getAVGItem();
//        if ($table_data == '') {
        $table_data0 = $this->report_model_two->get_customerBalanceSummary();
//        }
        $opening_bal = $this->report_model_two->get_openingbalanceCustomer();

        $data['list'] = $this->Customer_list_model->listCustomer();

        if($this->viewper[0]->cuspay==1){$data['customerPay'] =$this->Invoice_model->loadAll_customerPayment();}
        if($this->viewper[0]->invoice==1){$data['loadInvoice'] = $this->Invoice_model->loadAll_Incoice();}
        // if($this->viewper[0]->dispatchinvoice==1){$data['loadDispatchNote'] = $this->Invoice_model->loadAll_DispatchNote();}
        if($this->viewper[0]->cashinvoice==1){$data['loadCashInvoice'] = $this->Invoice_model->loadAll_CashInvoice();}
        if($this->viewper[0]->salesreturn==1){$data['loadSalesReturn'] = $this->Invoice_model->loadAll_SalesReturn();}

        // if($this->viewper[0]->joborder==1){$data['loadJoborder'] =$this->Invoice_model->loadAll_JobOrder();}
        // $data['totalopeninvoice']=$this->Invoice_model->get_TotalOpenInvoices();// by Nushky
        if($this->viewper[0]->svatinvoice==1){$data['loadsvatInvoice'] = $this->Invoice_model->loadAll_svatIncoice();}
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        // if($this->viewper[0]->estimate==1){$data['loadEstimate'] = $this->Invoice_model->loadAll_Estimate();}
        // if($this->viewper[0]->proformainvoice==1){$data['loadProformaInvoice'] = $this->Invoice_model->loadAll_ProformaInvoice();}

        if($this->viewper[0]->issuenote==1){
                $data['loadIssueNote'] = $this->Inventory_center_model->loadIssueNote_All();
                // $data['issu_list_cols']      =   $this->Column_customize_model->get_columns_enabled('ISSUENOTE');
        }

        $data['loadGrn'] = $this->Inventory_center_model->loadGRNAll2();
        $data['itemheaders'] = $this->Inventory_center_model->listItemTransferList();
        $data['stockheaders'] = $this->Inventory_center_model->ListStockTransfer();
        $data['invAdjList']   =  $this->Inventory_center_model->get_list();
        
        /*below use for chart*/
//        if ($table_data2 == ''){
        $table_data2 = $this->Snapshot_model->get_saleByCusItemDetails();
//        }

//        if ($table_data == ''){
        $table_data = $this->Snapshot_model->get_saleByCustomerDetails();
//        }
        $from = '1900-01-01';
        $to = date('Y-m-d');

//        $data['date'] = 'All';
        $data['from'] = $from;
        $data['to'] = $to;
        $data['dates'] = 'All';
//        $data['customer1'] = $customer;
//        $data['class'] = $class;
//        $data['site_selected'] = $site;

        $data['table_data']=$this->Inventory_center_model->loadAll_issueNote();

        $data['table_data'] = $table_data;
        $data['table_data2'] = $table_data2;
        $data['items'] = $this->report_model_three->load_items();
        $data['customers'] = $this->report_model_three->load_customers();
        $data['classes'] = $this->report_model_three->load_classes();
        $data['sites'] = $this->report_model_three->load_sites();

        $data['table_data0'] = $table_data0;
        $data['opening_balance'] = $opening_bal;


        

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Inventory_center_view');
        $this->load->view('template/footer');
    }

    public function getAvgCost(){

        $this->Item_List_Model->getAvgCost();
    }

    public function getItemNameById()
    {
        $result = $this->Inventory_center_model->getItemNameById();
      
        if ($result != null) {

          echo json_encode($result);

        } else {

            echo 'NV';
        }
    }

    public function loadAll_itemReceipt() {

        $result = $this->Inventory_center_model->loadAll_itemReceipt();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_prdOrder()
    {
        $result = $this->Inventory_center_model->loadAll_prdOrder();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_invTransfer()
    {
        $result = $this->Inventory_center_model->loadAll_invTransfer();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_stockAdjusments()
    {
        $result = $this->Inventory_center_model->loadAll_stockAdjusments();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_issueNote()
    {
        $result = $this->Inventory_center_model->loadAll_issueNote();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }    

}