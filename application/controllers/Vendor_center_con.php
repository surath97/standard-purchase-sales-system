<?php
/**
 * Created by PhpStorm.
 * User/Developer: Dinesh Lakmal
 * Date: 12/3/2016
 * Time: 11:08 AM
 */

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Vendor_center_con extends MY_Controller {


    function __construct()
    {
        parent::__construct();
        $this->load->model('Vendor_center_model');
        $this->load->model('Vender_list_model');

        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Suppliear_model');
        $this->load->model('Report_model_two');
    }

    public function index(){

        $data['list'] = $this->Vender_list_model->loadVenderData();

        if($this->viewper[0]->purchasereq==1){$data['loadPr'] = $this->Purches_requsisition_Model->loadPrAll();}
        if($this->viewper[0]->grnreturn==1){$data['loadGrnReturn'] = $this->Suppliear_model->loadGrnReturn_All();}
        if($this->viewper[0]->grn==1){$data['loadGrn'] = $this->Suppliear_model->loadGrn_All();}
        if($this->viewper[0]->paybill==1){$data['loadpayBill'] = $this->Suppliear_model->loadPayBill_All();}
        if($this->viewper[0]->bill==1){$data['loadBill'] = $this->Suppliear_model->loadBill_All();}
        // if($this->viewper[0]->servicepo==1){$data['loadSPO'] = $this->Suppliear_model->loadSPO_All();}
        if($this->viewper[0]->purchaseordervender==1){$data['loadPurchaseOrder'] = $this->Suppliear_model->loadPurchaseOrder_All();}
        if($this->viewper[0]->issuenote==1){$data['loadIssueNote'] = $this->Suppliear_model->loadIssueNote_All();}


        // $data['table_data'] = $this->report_model_two->get_venderBalanceDetails();


        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();


        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Vendor_center_view');
        $this->load->view('template/footer');
    }


    public function get_vendor_data(){
        $name   =   $this->input->post("name");

        $res    =   $this->Vendor_center_model->get_vendor_data($name);

        echo json_encode($res);
    }
    //belows are created for get ajax data

    public function loadAll_JobOrder() {

        /*Purchase requisition table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_JobOrder();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }

    public function loadAll_ProformaInvoice() {

        /*GRN Return table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_Estimate();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }

    public function loadAll_Incoice() {

        /*GRN table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_ProformaInvoice();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }

    public function loadAll_SalesReturn() {

        /*Pay Bill table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_Incoice();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }

    public function loadAll_svatIncoice() {

        /*Bill table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_CashInvoice();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }

    public function loadAll_Estimate() {

        /*Purchase Order table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_svatIncoice();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }

    public function loadAll_CashInvoice() {

        /*Issue Note table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_SalesReturn();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }

    public function loadAll_ServicePO() {

        /*Issue Note table when click vendorName display transactions*/
        $result =$this->Vendor_center_model->loadAll_ServicePO();

        if ($result!=null){

            echo json_encode($result);
        }else{

            echo 'NV';
        }
    }


    public function get_vendor_list_ajax(){
        $res    =   $this->Vendor_center_model->get_vendor_list_ajax();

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
                "1"=> $row->venderName."<input type='hidden' id='".($uniqId)."' value='".$row->venderName."'/>",
                "2"=> $row->address,
                "3"=> $row->phone,
                "4"=> $row->email,
                "5"=> '<a type="button" class="btn btn-flat bg-olive" onclick="setVendorName(\''.($uniqId).'\');" ><i class="fa fa-hand-o-up "></i></a>',
            );
        }
        echo json_encode( $output );
    }
    public function get_item_list_ajax(){
        $res    =   $this->Vendor_center_model->get_item_list_ajax();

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
                "0"=> $row->itemName."<input type='hidden' id='".($uniqId)."' value='".$row->subName2."'/>",
                "1"=> $row->perDescription,
                "2"=> $row->salesDescription,
                "3"=> $row->itemType,
                "4"=> number_format((float)$row->percost,2),
                "5"=> number_format((float)$row->salesPrice,2),
                "6"=> '<a type="button" class="btn btn-flat bg-olive" onclick="setItemName(\''.($uniqId).'\');" ><i class="fa fa-hand-o-up "></i></a>',
            );
        }
        echo json_encode( $output );
    }
}
