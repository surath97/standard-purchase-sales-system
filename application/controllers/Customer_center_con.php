<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);

class Customer_center_con extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Customer_center_model');
        $this->load->model('Customer_list_model');
        $this->load->model('Customer_center_new_model');

        $this->load->model('Invoice_model');
        $this->load->model('Purches_requsisition_Model');
        $this->to = date('Y-m-d');
        $this->load->model('Preference_model');

        $this->load->model('report_model_two');

        /* below use for get chart data */
        $this->load->model('report_model_three');
        $this->load->model('Snapshot_model');

        $this->from = '1900-01-01';
        $this->to = date('Y-m-d');
        $this->load->model('Column_customize_model');
    }

    public function iframe_snap_sales() {

        $table_data2 = $this->Snapshot_model->get_saleByCusItemDetails_ajax();



        $table_data = $this->Snapshot_model->get_saleByCustomerDetails_for_center();

        $data['items'] = $this->report_model_three->load_items();
        $data['customers'] = $this->report_model_three->load_customers();
        $data['classes'] = $this->report_model_three->load_classes();
        $data['sites'] = $this->report_model_three->load_sites();
//echo '<pre>';
//print_r($table_data);
//        echo '</pre>';
//        exit();

        $data['table_data'] = $table_data;
        $data['table_data2'] = $table_data2;


        $this->load->view("iframe_snap_sales", $data);
    }

    function loadInactiveCustomerView() {
//        exit('sdffdfsd');
        $data['list'] = $this->Customer_list_model->listInactiveCustomer();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer_list_view');
        $this->load->view('template/footer');
    }

    public function index() {

//        if ($table_data == '') {
        ///  $table_data0 = $this->report_model_two->get_customerBalanceSummary();
//        }
        //$opening_bal = $this->report_model_two->get_openingbalanceCustomer();

        $data['list'] = $this->Customer_list_model->listCustomer();
        $data['cusinfo_list_cols']      =   $this->Column_customize_model->get_columns_enabled('CUSTOMER_CENTER');

        if ($this->viewper[0]->cuspay == 1) {
            //$data['customerPay'] = $this->Invoice_model->loadAll_customerPayment();
            //$data['customerPay'] = $this->Invoice_model->loadAll_customerPayment();
            $data['customerPay'] = array();
        }
        $data['cp_list_cols']      =   $this->Column_customize_model->get_columns_enabled('CUSTOMERPAYMENT');

        if ($this->viewper[0]->invoice == 1) {
            //$data['loadInvoice'] = $this->Invoice_model->loadAll_Incoice();
            //$data['loadInvoice'] = $this->Customer_center_new_model->Get_invoice_list();
            $data['loadInvoice'] = array();
        }
        $data['inv_list_cols']      =   $this->Column_customize_model->get_columns_enabled('INVOICE');

        $data['dn_list_cols']      =   $this->Column_customize_model->get_columns_enabled('DELIVERYNOTE');

        if ($this->viewper[0]->cashinvoice == 1) {
           // $data['loadCashInvoice'] = $this->Invoice_model->loadAll_CashInvoice();
            $data['loadCashInvoice'] = array();
        }
        $data['cashinv_list_cols']      =   $this->Column_customize_model->get_columns_enabled('CASHINVOICE');

        if ($this->viewper[0]->salesreturn == 1) {
            //$data['loadSalesReturn'] = $this->Invoice_model->loadAll_SalesReturn();
            $data['loadSalesReturn'] = array();
        }

        $data['sr_list_cols']      =   $this->Column_customize_model->get_columns_enabled('SALESRETURN');
        $data['svatsr_list_cols']      =   $this->Column_customize_model->get_columns_enabled('SVATSALESRETURN');

        if ($this->viewper[0]->joborder == 1) {
            //$data['loadJoborder'] = $this->Invoice_model->loadAll_JobOrder();
            $data['loadJoborder'] = array();
        }
        $data['jo_list_cols']      =   $this->Column_customize_model->get_columns_enabled('JOBORDER');

        //----------- $data['totalopeninvoice'] = $this->Invoice_model->get_TotalOpenInvoices(); // by Nushky
        if ($this->viewper[0]->svatinvoice == 1) {
            //$data['loadsvatInvoice'] = $this->Invoice_model->loadAll_svatIncoice();
            $data['loadsvatInvoice'] = array();
        }
        $data['svatinv_list_cols']      =   $this->Column_customize_model->get_columns_enabled('SVATINVOICE');
        
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("invoice");
        if ($this->viewper[0]->estimate == 1) {
            //$data['loadEstimate'] = $this->Invoice_model->loadAll_Estimate();
            $data['loadEstimate'] = array();
        }
        $data['est_list_cols']      =   $this->Column_customize_model->get_columns_enabled('ESTIMATE');

        if ($this->viewper[0]->proformainvoice == 1) {
           // $data['loadProformaInvoice'] = $this->Invoice_model->loadAll_ProformaInvoice();
            $data['loadProformaInvoice'] = array();
        }
        $data['pi_list_cols']      =   $this->Column_customize_model->get_columns_enabled('PERFORMAINV');
        
        /* below use for chart */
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

        $data['table_data'] = $table_data;
        $data['table_data2'] = $table_data2;
        $data['items'] = $this->report_model_three->load_items();
        //$data['customers'] = $this->report_model_three->load_customers();
        $data['customers'] = array();
        $data['classes'] = $this->report_model_three->load_classes();
        $data['sites'] = $this->report_model_three->load_sites();

        // $data['table_data0'] = $table_data0;
        //$data['opening_balance'] = $opening_bal;

        
        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer_center_view');
        $this->load->view('template/footer');
    }

    //belows are created for get ajax data

    public function loadAll_customerPayment() {

        $result = $this->Customer_center_model->loadAll_customerPayment();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_JobOrder() {

        $result = $this->Customer_center_model->loadAll_JobOrder();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_Estimate() {

        $result = $this->Customer_center_model->loadAll_Estimate();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_ProformaInvoice() {

        $result = $this->Customer_center_model->loadAll_ProformaInvoice();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_Incoice() {

        $result = $this->Customer_center_model->loadAll_Incoice();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_CashInvoice() {

        $result = $this->Customer_center_model->loadAll_CashInvoice();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_svatIncoice() {

        $result = $this->Customer_center_model->loadAll_svatIncoice();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_SalesReturn() {

        $result = $this->Customer_center_model->loadAll_SalesReturn();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_SvatReturn() {

        $result = $this->Customer_center_model->loadAll_SvatReturn();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }

    public function loadAll_DispatchNote() {

        $result = $this->Customer_center_model->loadAll_DispatchNote();

        if ($result != null) {

            echo json_encode($result);
        } else {

            echo 'NV';
        }
    }


    public function get_invoice_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_invoice_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $this->load->model("Column_customize_model");

        $cols = $this->Column_customize_model->get_columns_enabled("INVOICE");
        $select_names = '';


        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            } 
            if($rowz->load_status =='T'){
                $loadStatus = '<span class="label label-info" style="font-size: 12px;">Loaded...</span>';
            }else{
                $loadStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }
            
            $arr=array_merge($arr,[$i=>$loadStatus]);
            $i++;
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('Invoice_control/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('Invoice_control/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;

            // $output["aaData"][]   =   array(
            //     "0"=> $rowz->serialNo,
            //     "1"=> $rowz->date,
            //     "2"=> $rowz->cusName,
            //     "3"=> number_format((float)$rowz->totalAmount4,2),
            //     "4"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('Invoice_control/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('Invoice_control/PrintView') . "/". $rowz->id."?type=".sha1('invoice'. $rowz->id).'"><i class="fa fa-print "></i></a>',
            // );
        }
        echo json_encode( $output );
    }
    public function get_cashinvoice_list_ajax(){
        
        $res    =   $this->Customer_center_new_model->get_cashinvoice_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("CASHINVOICE");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            }

            if($rowz->app =='T'){
                $approvedStatus = '<span class="label label-info" style="font-size: 12px;">Approved</span>';
            }else{
                if($rowz->reject == 0){
                    $approvedStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
                }else{
                    $approvedStatus =  '<span class="label label-danger" style="font-size: 12px;">Reject..</span>';
                }
               
            }

            if($rowz->load_status =='T'){
                $loadStatus = '<span class="label label-info" style="font-size: 12px;">Loaded...</span>';
            }else{
                $loadStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }
            $arr=array_merge($arr,[$i=>$approvedStatus]);
            $arr=array_merge($arr,[$i=>$loadStatus]);
            $i++;
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Cash_invoice_controll/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Cash_invoice_controll/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;
            
            // $output["aaData"][]   =   array(
            //     "0"=> $rowz->serialNo,
            //     "1"=> $rowz->date,
            //     "2"=> $rowz->cusName,
            //     "3"=> number_format((float)$rowz->totalAmount4,2),
            //     "4"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Cash_invoice_controll/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Cash_invoice_controll/PrintView') . "/". $rowz->id."?type=".sha1('invoice'. $rowz->id).'"><i class="fa fa-print "></i></a>',
            // );
        }
        echo json_encode( $output );
    }
    public function get_svatinvoice_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_svatinvoice_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("SVATINVOICE");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            } 
            if($rowz->load_status =='T'){
                $loadStatus = '<span class="label label-info" style="font-size: 12px;">Loaded...</span>';
            }else{
                $loadStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }
        
            $arr=array_merge($arr,[$i=>$loadStatus]);
            $i++;
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('Svat_invoice/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('Svat_invoice/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;
            
            // $output["aaData"][]   =   array(
            //     "0"=> $rowz->serialNo,
            //     "1"=> $rowz->date,
            //     "2"=> $rowz->cusName,
            //     "3"=> number_format((float)$rowz->totalAmount4,2),
            //     "4"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('Svat_invoice/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('Svat_invoice/PrintView') . "/". $rowz->id.'"><i class="fa fa-print "></i></a>',
            // );
        }
        echo json_encode( $output );
    }
    
    public function get_nonvatinvoice_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_nonvatinvoice_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );


        foreach($res[1] as $row){
            $output["aaData"][]   =   array(
                "0"=> $row->serialNo,
                "1"=> $row->date,
                "2"=> $row->cusName,
                "3"=> number_format((float)$row->totalAmount4,2),
                "4"=> '<a type="button" href="'.base_url('Invoice_Cuscontrol/selectUpdate') . "/". $row->id.'"><i class="fa fa-hand-o-up "></i></a>',
            );
        }
        echo json_encode( $output );
    }
    public function get_perfomrmainvoice_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_perfomrmainvoice_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );


        foreach($res[1] as $row){
            $output["aaData"][]   =   array(
                "0"=> $row->serialNo,
                "1"=> $row->date,
                "2"=> $row->cusName,
                "3"=> number_format((float)$row->totalAmount4,2),

                "4"=> '<a type="button" href="'.base_url('customer_controll/proforma_invoice_controll/selectUpdate') . "/". $row->id.'"><i class="fa fa-hand-o-up "></i></a>',
            );
        }
        echo json_encode( $output );
    }
    public function get_performainvoice_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_performainvoice_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("PERFORMAINV");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            } 
            
            if($rowz->app =='T'){
                $approvedStatus = '<span class="label label-info" style="font-size: 12px;">Approved</span>';
            }else{
                $approvedStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }

            if($rowz->load_status =='T'){
                $loadStatus = '<span class="label label-info" style="font-size: 12px;">Loaded...</span>';
            }else{
                $loadStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }

            $arr=array_merge($arr,[$i=>$approvedStatus]);
            $arr=array_merge($arr,[$i=>$loadStatus]);
            $i++;
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/proforma_invoice_controll/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/proforma_invoice_controll/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;

            // $output["aaData"][]   =   array(
            //     "0"=> $rowz->serialNo,
            //     "1"=> $rowz->date,
            //     "2"=> $rowz->cusName,
            //     "3"=> number_format((float)$rowz->totalAmount4,2),
            //     "4"=> $approvedStatus,
            //     "5"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/proforma_invoice_controll/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/proforma_invoice_controll/PrintView') . "/". $rowz->id.'"><i class="fa fa-print "></i></a>',
            // );
        }


        echo json_encode( $output );
    }
    public function get_sales_return_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_sales_return_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("SALESRETURN");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            } 

            if($rowz->approveSr == 'T'){
                $approvedStatus = '<span class="label label-info" style="font-size: 12px;">Approved</span>';
            }else{
                $approvedStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }

            $arr=array_merge($arr,[$i=>$approvedStatus]);
            $i++;
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/sales_return_controll/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/sales_return_controll/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;

            // $output["aaData"][]   =   array(
            //     "0"=> $rowz->serialNo,
            //     "1"=> $rowz->date,
            //     "2"=> $rowz->cusName,
            //     "3"=> number_format((float)$rowz->totalAmount4,2),
            //     "4"=> $approvedStatus,
            //     "5"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Sales_return_controll/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Sales_return_controll/PrintView') . "/". $rowz->id.'"><i class="fa fa-print "></i></a>',
            // );
        }
        echo json_encode( $output );
    }

    public function get_svatsales_return_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_svatsales_return_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("SVATSALESRETURN");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            }

            if($rowz->approveSr =='T'){
                $approvedStatus = '<span class="label label-info" style="font-size: 12px;">Approved</span>';
            }else{
                $approvedStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }

            $arr=array_merge($arr,[$i=>$approvedStatus]);
            $i++;
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Svat_return_controll/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Svat_return_controll/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;

            // $output["aaData"][]   =   array(
            //     "0"=> $rowz->serialNo,
            //     "1"=> $rowz->date,
            //     "2"=> $rowz->cusName,
            //     "3"=> number_format((float)$rowz->totalAmount4,2),
            //     "4"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Svat_return_controll/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Svat_return_controll/PrintView') . "/". $rowz->id.'"><i class="fa fa-print "></i></a>',
            // );
        }
        echo json_encode( $output );
    }

    public function get_dispatch_note_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_dispatch_note_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("DELIVERYNOTE");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            } 

            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/dispatch_note_controll/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/proforma_invoice_controll/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;
            
            // $output["aaData"][]   =   array(
            //     "0"=> $row->serialNo,
            //     "1"=> $row->date,
            //     "2"=> $row->cusName,
            //     "3"=> $row->qty,
            //     "4"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/dispatch_note_controll/selectUpdate') . "/". $row->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/dispatch_note_controll/PrintView') . "/". $row->id.'"><i class="fa fa-print "></i></a>',
            // );
        }
        echo json_encode( $output );
    }

    public function get_joborder_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_joborder_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("JOBORDER");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            }

            $loaded_column_class = '';
            $app_column_class = '';
            $app_status ='';

            if($rowz->load_status=="T"){
                $loaded_column_class = "label-success";
                $rowz->load_status = 'Loaded';
            }else{
                $loaded_column_class = "label-default";
                $rowz->load_status = 'Pending';
            }

            if($rowz->app=="T"){
                $app_column_class = "label-info";
                $app_status = "Approved";
            }else if($rowz->app=="R"){
                $app_column_class = "label-danger";
                $app_status = "Rejected";
            }else{
                $app_column_class = "label-default";
                $app_status = "Pending";
            }

            $loadStatus = '<span class="label '.$loaded_column_class.'" style="font-size: 12px;">'.$rowz->load_status.'</span>';
            $approvedStatus = '<span class="label '.$app_column_class.'" style="font-size: 12px;">'.$app_status.'</span>';

            $arr=array_merge($arr,[$i=>$loadStatus]);
            $i++;
            $arr=array_merge($arr,[$i=>$approvedStatus]);
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/job_order_controll/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/job_order_controll/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;

            // if($rowz->filepath=="#,#,#,#"){
            //     $serialNo = '<span class="" style="">'.$rowz->serialNo.'</span>';
            //     $date = '<span class="" style="">'.$rowz->date.'</span>';
            //     $cusName = '<span class="" style="">'.$rowz->cusName.'</span>';
            //     $po_no = '<span class="" style="">'.$rowz->po_no.'</span>';
            //     $totalAmount = '<span class="" style="">'.number_format((float)$rowz->totalAmount4,2).'</span>';
            //     $controller = 'job_order_controll';
            //     $printview = 'PrintView';
            //     $SavedUsername = '<span class="" style="font-size: 12px;">'.$rowz->username.'</span>';
            // }else{
            //     $serialNo = '<span class="" style="">'.$rowz->serialNo.'</span>';
            //     $date = '<span class="" style="">'.$rowz->date.'</span>';
            //     $cusName = '<span class="" style="">'.$rowz->cusName.'</span>';
            //     $po_no = '<span class="" style="">'.$rowz->po_no.'</span>';
            //     $totalAmount = '<span class="" style="">'.number_format((float)$rowz->totalAmount4,2).'</span>';
            //     $controller = 'job_order_controll';
            //     $printview = 'PrintView';
            //     $SavedUsername = '<span class="" style="font-size: 12px;">'.$rowz->username.'</span>';
            // }
            
            // $output["aaData"][]   =   array(
            //     "0"=> $serialNo,
            //     "1"=> $date,
            //     "2"=> $cusName,
            //     "3"=> $po_no,
            //     "4"=> $totalAmount,
            //     "5"=> $loadedStatus,
            //     // "6"=> $approvedStatus,
            //     // "7"=> $SavedUsername,
            //     "6"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/'.$controller.'/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/job_order_controll/'.$printview.'') . "/". $rowz->id.'"><i class="fa fa-print "></i></a>'
            //     // "8"=> $res[2]
            // );
        }
        echo json_encode( $output );
    }

    public function get_estimate_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_estimate_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("ESTIMATE");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            } 
            
            $loaded_column_class = '';
            if($rowz->load_status=="T"){
                $loaded_column_class = "label-success";
                $rowz->load_status = "Loaded";
            }else{
                $loaded_column_class = "label-default";
                $rowz->load_status = "Pending";
            }

            $loadedStatus = '<span class="label '.$loaded_column_class.'" style="font-size: 12px;">'.$rowz->load_status.'</span>';

            if($rowz->app == 'T'){
                $approvedStatus = '<span class="label label-info" style="font-size: 12px;">Approved</span>';
            }else{
                $approvedStatus =  '<span class="label label-default" style="font-size: 12px;">Pending..</span>';
            }

            $arr=array_merge($arr,[$i=>$loadedStatus]);
            $i++;
            $arr=array_merge($arr,[$i=>$approvedStatus]);
           
            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/estimate_controll/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/estimate_controll/PrintView') . "/". $rowz->id_new."?type=".sha1('invoice'. $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;


            // if ($rowz->type == 'main') {

            //     $serialNo = '<span class="" style="font-weight:bolddd">'.$rowz->serialNo.'</span>';
            //     $date = '<span class="" style="font-weight:bolddd">'.$rowz->date.'</span>';
            //     $cusName = '<span class="" style="font-weight:bolddd">'.$rowz->cusName.'</span>';
            //     $po_no = '<span class="" style="font-weight:bolddd">'.$rowz->po_no.'</span>';
            //     $totalAmount = '<span class="" style="font-weight:bolddd">'.number_format((float)$rowz->totalAmount4,2).'</span>';
            //     // $approvedStatus = '<span class="label label-info" style="font-size: 12px;">Approved</span>';
            //     $controller = 'job_order_controll';
            //     $printview = 'PrintView';
            //     $actionLink = '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Estimate_controll/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Estimate_controll/PrintView') . "/". $rowz->id.'"><i class="fa fa-print "></i></a>';

            // } else if($rowz->type == 'sub') {

            //     $serialNo = '<span class="" style="">'.$rowz->serialNo.'</span>';
            //     $date = '<span class="" style="">'.$rowz->date.'</span>';
            //     $cusName = '<span class="" style="">'.$rowz->cusName.'</span>';
            //     $po_no = '<span class="" style="">'.$rowz->po_no.'</span>';
            //     $totalAmount = '<span class="" style="">'.number_format((float)$rowz->totalAmount4,2).'</span>';
            //     // $approvedStatus = '<span class="label label-info" style="font-size: 12px;">Approved</span>';
            //     $controller = 'Supplementary_estimate_controll';
            //     $printview = 'PrintView2';
            //     $actionLink = '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Supplementary_estimate_controll/selectUpdate') . "/". $rowz->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Estimate_controll/PrintView') . "/". $rowz->id.'"><i class="fa fa-print "></i></a>';

            // }

            // $output["aaData"][]   =   array(
            //     "0"=> $serialNo,
            //     "1"=> $date,
            //     "2"=> $cusName,
            //     "3"=> $po_no,
            //     "4"=> $totalAmount,
            //     "5"=> $loadedStatus,
            //     // "6"=> $approvedStatus,
            //     "6"=> $actionLink,
            //     // "6"=> $res[2],
            // );

        }
        echo json_encode( $output );
    }

    public function get_supp_estimate_list_ajax()
    {
        $res    =   $this->Customer_center_new_model->get_supp_estimate_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        foreach($res[1] as $row){
            $output["aaData"][]   =   array(
                "0"=> $row->serialNo,
                "1"=> $row->date,
                "2"=> $row->cusName,
                "3"=> $row->po_no,
                "4"=> number_format((float)$row->totalAmount4,2),
                "5"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href=""><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href=""><i class="fa fa-print "></i></a>',
                // "5"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Estimate_controll/selectUpdate') . "/". $row->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Estimate_controll/PrintView') . "/". $row->id.'"><i class="fa fa-print "></i></a>',
            );
        }
        echo json_encode( $output );
    }

    public function get_timesheet_list_ajax()
    {
        $res    =   $this->Customer_center_new_model->get_timesheet_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        foreach($res[1] as $row){
            $output["aaData"][]   =   array(
                "0"=> $row->SerialNo,
                "1"=> $row->date,
                "2"=> $row->cusName,
                "3"=> $row->vehicleNo,
                // "4"=> number_format((float)$row->totalAmount4,2),
                "4"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Time_sheet_controll/selectUpdate') . "/". $row->id.'"><i class="fa fa-hand-o-up "></i></a>',
                // "5"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Estimate_controll/selectUpdate') . "/". $row->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Estimate_controll/PrintView') . "/". $row->id.'"><i class="fa fa-print "></i></a>',
            );
        }
        // print_r($output);
        echo json_encode( $output );
    }

    public function get_cus_pay_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_cus_pay_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $cols = $this->Column_customize_model->get_columns_enabled("CUSTOMERPAYMENT");
        $select_names = '';

        foreach($res[1] as $rowz){

            $i=0;
            $arr    =   array();
            foreach($cols as $row){
                if($row->dataType=="number_money"){
                    $arr=array_merge($arr,[$i=>number_format($rowz->{$row->column_tbl_name},2)]);
                }else{
                    $arr=array_merge($arr,[$i=>$rowz->{$row->column_tbl_name}]);
                }
                
                $i++;
            } 

            $arr=array_merge($arr,[$i=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Customer_payment_control/selectUpdate') . "/". $rowz->id_new.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Customer_payment_control/PrintView') . "/". $rowz->id_new."?type=".sha1( $rowz->id_new).'"><i class="fa fa-print "></i></a>']);
            $output["aaData"][]   =   $arr;

            // $output["aaData"][]   =   array(
            //     "0"=> $row->serialNo,
            //     "1"=> $row->date,
            //     "2"=> $row->cusname,
            //     "3"=> number_format((float)$row->amount,2),
            //     "4"=> '<a type="button" style="margin-right: 10px;" class="btn bg-olive btn-sm" href="'.base_url('customer_controll/Customer_payment_control/selectUpdate') . "/". $row->id.'"><i class="fa fa-hand-o-up "></i></a><a type="button"  target="_blank" class="hide btn bg-olive btn-sm" href="'.base_url('customer_controll/Customer_payment_control/PrintView') . "/". $row->id.'"><i class="fa fa-print "></i></a>',
            // );
        }
        echo json_encode( $output );
    }


    public function get_customer_list2_ajax(){
        $res    =   $this->Customer_center_new_model->get_customer_list2_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );


        foreach($res[1] as $row){
            $uniqId =uniqid();
            $output["aaData"][]   =   array(
                "0"=> $row->cc,
                "1"=> $row->cusName."<input type='hidden' id='".($uniqId)."' value='".$row->cusName."'/>",
                "2"=> $row->address,
                "3"=> $row->phone,
                "4"=> $row->email,
                "5"=> '<a type="button" class="btn btn-flat bg-olive" onclick="setCustomerName(\''.($uniqId).'\');" ><i class="fa fa-hand-o-up "></i></a>',
            );
        }
        echo json_encode( $output );
    }

    public function get_customer_list_ajax(){
        $res    =   $this->Customer_center_new_model->get_customer_list_ajax();

        $data_ar    =   array();

        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $res[0],
            "iTotalDisplayRecords" => $res[0],
            "aaData" => array()
        );

        $i  =   0;
        foreach($res[1] as $row){
            $output["aaData"][]   =   array(
                "0"=> $row->cusName.'<input type="hidden" class="cus_id_sq" value="'.$i.'"/><input type="hidden" name="cus_name'.$i.'" id="cus_name'.$i.'" value="'.$row->cusName.'">',
                "1"=> 0,
                "2"=> $row->cc."<span type='hidden' id='cus_code".$i."'>".$row->cc."</span>",
                "3"=> $row->companyName."<span type='hidden' id='com_name".$i."' >".$row->companyName."</span>",
                "4"=> $row->address."<span type='hidden' id='cus_add".$i."' >".$row->address."</span>",
                "5"=> $row->contact."<span type='hidden' id='con_person".$i."' >".$row->contact."</span>",
                "6"=> $row->phone."<span type='hidden' id='cus_phone".$i."'>".$row->phone."</span>",
                "7"=> $row->fax."<span type='hidden' id='cus_fax".$i."' >".$row->fax."</span>",
                "8"=> $row->email."<spanspan type='hidden' id='cus_email".$i."' >".$row->email."</span>",
                "9"=> $row->cusnum."<span type='hidden' id='cus_id".$i."' >".$row->cusnum."</span>",
            );
            $i++;
        }
        echo json_encode( $output );
    }

    /* Ending of get ajax data functions */
}
