<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed');

class Approvals_controll extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('GRN_Model');
        $this->load->model('Approvals_model');
        $this->load->model('Write_cheques_model');
        $this->load->model('Suppliear_model');
    }
//
//    public function index() {
//        $data['list'] = $this->assets_model->loadList();
//        $this->load->view('template/header', $data);
//        $this->load->view('template/navigation');
//        $this->load->view('assets_type_list');
//        $this->load->view('template/footer');
//    }
    public function sales_rtn_approval(){
      //  echo "called";
        if($this->viewper[0]->appsalesret==1){ }else{$this->permissionError();return false;}

        $data['sales_returns'] = $this->Approvals_model->get_all_sales_return();
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Approvals/salesReturn/sales_return_approval');
        $this->load->view('template/footer');

    }
    public function grn_Approve_sumary() {
//        exit('asfasfasf');
        if($this->viewper[0]->appgrn==1){ }else{$this->permissionError();return false;}

          $data['first_menu'] = 'master_table'; // first_menu, second_menu CHANGE THE NAVIGATION BAR COLOUR
        $data['second_menu'] = 'Grn_approve';
//        $data['thired_menu'] = 'ledger';

        $data['loadGrn'] = $this->Approvals_model->loadGRNAll_notApprovals();
//         echo '<pre>'; print_r($data);exit();
        $this->load->view('template/header',$data);
//        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Approvals/GRN_Approve/Grn_approve_summary_view');
        $this->load->view('template/footer');

    }

    public function pi_Approve() {
        if($this->viewper[0]->appprinvoice==1){ }else{$this->permissionError();return false;}

        $data['first_menu'] = 'master_table';
        $data['second_menu'] = 'proforma_Invoice_Approve';

        $data['loadPi'] = $this->Approvals_model->loadpi_notApprovals();

        $this->load->view('template/header',$data);

        $this->load->view('template/navigation');
         $this->load->view('Approvals/PI_Approve/pi_approve');
        $this->load->view('template/footer');
    }

    public function WriteCheques_Approve_sumary() {
        if($this->viewper[0]->appwritechq==1){ }else{$this->permissionError();return false;}

         $data['first_menu'] = 'master_table'; // first_menu, second_menu CHANGE THE NAVIGATION BAR COLOUR
        $data['second_menu'] = 'WriteCheques_approve';
//        $data['thired_menu'] = 'ledger';

//        $data['approve'] = $this->Approvals_model->loadApprovals();
//         echo '<pre>'; print_r($data);exit();
        $data['writeChk'] = $this->Approvals_model->loadWriteChques_notApprovals();
//         $data['loadGrn'] = $this->GRN_Model->loadGRNAll();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Approvals/WriteCheques_Approve/WriteCheques_approve_summary_view');
        $this->load->view('template/footer');
    }

    public function Bill_Approve_sumary() {
        if($this->viewper[0]->appbill==1){ }else{$this->permissionError();return false;}

        $data['first_menu'] = 'master_table'; // first_menu, second_menu CHANGE THE NAVIGATION BAR COLOUR
        $data['second_menu'] = 'Bill_approve_';
//        $data['thired_menu'] = 'ledger';

//        $data['approve'] = $this->Approvals_model->loadApprovals();
//        $data['loadBill'] = $this->Suppliear_model->loadBill_All();
        $data['loadBill'] = $this->Approvals_model->loadBill_All_notApprovals();
//         echo '<pre>'; print_r($data);exit();
//         $data['loadGrn'] = $this->GRN_Model->loadGRNAll();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Approvals/Bill_Approve/Bill_approve_summary_view');
        $this->load->view('template/footer');
    }

    public function estimate_Approval()
    {
        $data['loadEst'] = $this->Approvals_model->load_not_approve_estimates();

        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Approvals/Estimate_Approve/estimate_approve_summary_view');
        $this->load->view('template/footer');
    }

    public function jobCard_Approval()
    {
        $data['loadEst'] = $this->Approvals_model->load_not_approve_jobCard();

        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Approvals/Jobcard_Approve/jobcard_approve_summary_view');
        $this->load->view('template/footer');
    }

    public function submitForm() {


        $submit = $this->input->post('submit');
        $bill_submit = $this->input->post('bill');
        $write_chk_submit = $this->input->post('write_cheak');
        $sales_return_approve = $this->input->post('sales_return');
        $purchase_requestion_approve = $this->input->post('purchase_requestion');
        $purchase_order_approve = $this->input->post('purchase_order');
        $pi = $this->input->post('pi');
        $approve_est = $this->input->post('approve_est');
        $approve_jobcard = $this->input->post('approve_jobcard');
        $budget_request = $this->input->post('budget_request'); // 2023/03/10 - Ja000746

      //  exit($sales_return_approve);
        if (!empty($submit) && $submit == 'grn') {
            if($this->saveper[0]->appgrn==1){ }else{$this->permissionError();return false;}
//                echo 'submit';
            $this->approve_Grn();
        } else if (!empty($bill_submit) && $bill_submit == 'bill') {
            if($this->saveper[0]->appbill==1){ }else{$this->permissionError();return false;}
            $this->approve_Bill();
//            echo 'update'.$this->input->post('id_assetsList');
        } else if (!empty($write_chk_submit) && $write_chk_submit == 'write_cheak') {
            if($this->saveper[0]->appwritechq==1){ }else{$this->permissionError();return false;}
            $this->approve_Write_chkck();
//            echo 'remove';
        } else if (!empty($pi) && $pi == 'pi') {
            if($this->saveper[0]->appprinvoice==1){ }else{$this->permissionError();return false;}
            $this->approve_PI();
//            echo 'remove';
        }
        else if (!empty($sales_return_approve) && $sales_return_approve == 'sales_return') {
            if($this->saveper[0]->appsalesret==1){ }else{$this->permissionError();return false;}
         //   exit('good');
            $this->approve_salesReturn();
//            echo 'remove';
        } else if (!empty($purchase_requestion_approve) && $purchase_requestion_approve == 'purchase_requestion') {
            if($this->saveper[0]->apppurchasereq==1){ }else{$this->permissionError();return false;}
         //   exit('good');
            $this->approve_purchase_requestion();
//            echo 'remove';
        } else if (!empty($purchase_order_approve) && $purchase_order_approve == 'purchase_order') {
            if($this->saveper[0]->apppurchaseordervender==1){ }else{$this->permissionError();return false;}
         //   exit('good');
            $this->approve_purchase_order();
//            echo 'remove';
        }else if (!empty($approve_est) && $approve_est == 'approve_est') {
            // if($this->saveper[0]->apppurchaseordervender==1){ }else{$this->permissionError();return false;}
         //   exit('good');
            $this->approve_estimate();
//            echo 'remove';
        }else if (!empty($approve_jobcard) && $approve_jobcard == 'approve_jobcard') {
            // if($this->saveper[0]->apppurchaseordervender==1){ }else{$this->permissionError();return false;}
         //   exit('good');
            $this->approve_jobCard();
//            echo 'remove';
        }

        // 2023/03/10 - Ja000746
        else if (!empty($budget_request) && $budget_request == 'budget_request') {
            // if($this->saveper[0]->appwritechq==1){ }else{$this->permissionError();return false;}
            $this->approve_budget_request();
        }

    }

    public function approve_salesReturn(){
      //  exit('from ctrl');
        $result = $this->Approvals_model->app_salesReturn();
        redirect(base_url('Approvals_controll/sales_rtn_approval'));
//        if ($result) {
//
//            $this->session->set_flashdata("success_msg", "Approved successfully!.");
////                $this->grn_Approve_sumary();
//            redirect(base_url('Approvals_controll/salseReturn_Approve_sumary'));
//        } else {
//            //send error message to view
//            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
////                $this->grn_Approve_sumary();
//            redirect(base_url('Approvals_controll/salseReturn_Approve_sumary'));
//        }
    }

    public function approve_purchase_requestion(){
        //  exit('from ctrl');
        $result = $this->Approvals_model->approve_purchase_requestion();
        if($result){
            $this->session->set_flashdata("success_msg", "Approved successfully!.");
            redirect(base_url('Approvals_controll/Purchase_requestion_approval'));
        }

       }

    public function approve_purchase_order(){
        //  exit('from ctrl');
        $result = $this->Approvals_model->approve_purchase_order();
         if($result){

             $this->session->set_flashdata("success_msg", "Approved successfully!.");
             redirect(base_url('Approvals_controll/Purchase_order_approval'));

         }

    }





    public function approve_Grn() {
//        if ($this->validate_form('insert')) {
        $result = $this->Approvals_model->addForm();
//            echo "<pre>"; print_r($result);  exit();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Approved successfully!.");
//                $this->grn_Approve_sumary();
            redirect(base_url('Approvals_controll/grn_Approve_sumary'));
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->grn_Approve_sumary();
            redirect(base_url('Approvals_controll/grn_Approve_sumary'));
        }
//        } else {
//            // return to form.
//            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->index();
//        }
    }

    public function approve_PI() {

        $result = $this->Approvals_model->approve_pi();

        if ($result) {

            $this->session->set_flashdata("success_msg", "Approved successfully!.");

            redirect(base_url('Approvals_controll/pi_Approve'));
        } else {

            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Approvals_controll/pi_Approve'));
        }
    }
    public function approve_Bill() {
//        echo 'sadfsdfsd';
//                exit();
//        if ($this->validate_form('insert')) {
        $result = $this->Approvals_model->approve_Bill();
//            echo "<pre>"; print_r($result);  exit();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Approved successfully!.");
//                $this->grn_Approve_sumary();
            redirect(base_url('Approvals_controll/Bill_Approve_sumary'));
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->grn_Approve_sumary();
            redirect(base_url('Approvals_controll/Bill_Approve_sumary'));
        }
//        } else {
//            // return to form.
//            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->index();
//        }
    }
    public function approve_Write_chkck() {
//        echo 'sadfsdfsd';
//                exit();
//        if ($this->validate_form('insert')) {
// echo "<pre>"; print_r($_REQUEST);  exit();
        $result = $this->Approvals_model->approve_Write_chkck();
//            echo "<pre>"; print_r($result);  exit();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Approved successfully!.");
//                $this->grn_Approve_sumary();
            redirect(base_url('Approvals_controll/WriteCheques_Approve_sumary'));
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->grn_Approve_sumary();
            redirect(base_url('Approvals_controll/WriteCheques_Approve_sumary'));
        }
//        } else {
//            // return to form.
//            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->index();
//        }
    }

    public function approve_estimate()
    {
        $result = $this->Approvals_model->approve_estimate();

        if ($result) {
            $this->session->set_flashdata("success_msg", "Approved successfully!.");
            redirect(base_url('Approvals_controll/estimate_Approval'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Approvals_controll/estimate_Approval'));
        }
    }

    public function approve_jobCard()
    {
        $result = $this->Approvals_model->approve_jobCard();

        if ($result) {
            $this->session->set_flashdata("success_msg", "Approved successfully!.");
            redirect(base_url('Approvals_controll/jobCard_Approval'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Approvals_controll/jobCard_Approval'));
        }
    }

    public function updateForm() {
        if ($this->validate_form('edit')) {
            $result = $this->assets_model->updateForm();
//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Updated successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->index();
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    public function removeForm() {
        if ($this->validate_form('remove')) {
            $result = $this->assets_model->removeForm();
//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Removed successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
                $this->index();
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('name', 'Name', 'required|trim|is_unique[assetslist.name]');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('name', 'Name', 'required|trim');
            $this->form_validation->set_rules('id_assetsList', 'Id AreaList', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and update again.'));
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id_assetsList', 'Id AreaList', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
        return $this->form_validation->run();
    }

    // ******************************** assest details******************************************

    public function assest_detail() {
//        echo 'sdfsf';
//        $data='';
//		$this->load->view('blank');
        $data = '';
        $data['asset_details'] = $this->assets_model->loadAssetDetail();
        $data['assetTypes'] = $this->assets_model->loadAssetTypes();
        $data['loanTypes'] = $this->assets_model->loadLoanTypes();
//         echo "<pre>"; print_r($data['asset_details']);  exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('asset_detail');
        $this->load->view('template/footer');
    }

    public function submitAssetDetail() {
        $submit = $this->input->post('submit');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');

        if (!empty($submit) && $submit == 'submit') {
//                echo 'submit';
            $this->addAssetDetail();
        } else if (!empty($update) && $update == 'update') {
            $this->updateAssetDetail();
//            echo 'update';
            $this->input->post('id_assetsList');
        } else if (!empty($remove) && $remove == 'remove') {
            $this->removeAssetDetail();
//            echo 'remove';
        }
    }

    public function addAssetDetail() {
        if ($this->validate_AssetDetail('insert')) {
            $result = $this->assets_model->addAssetDetail();
//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->assest_detail();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->assest_detail();
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->assest_detail();
        }
    }

    public function updateAssetDetail() {
        if ($this->validate_AssetDetail('edit')) {
            $result = $this->assets_model->updateAssetDetail();
//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Updated successfully!.");
                $this->assest_detail();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->assest_detail();
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->assest_detail();
        }
    }

    public function removeAssetDetail() {
        if ($this->validate_AssetDetail('remove')) {
            $result = $this->assets_model->removeAssetDetail();
//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Removed successfully!.");
                $this->assest_detail();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
                $this->assest_detail();
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->assest_detail();
        }
    }

    function validate_AssetDetail($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');


        if ($status == 'insert' || $status == 'edit') {
            $this->form_validation->set_rules('type', 'Type', 'required|trim');
            $this->form_validation->set_rules('id_assetsTypelist', 'Asset Type', 'required|trim');
            $this->form_validation->set_rules('loan', 'Loan', 'required|trim');
            $this->form_validation->set_rules('assest_no', 'Asset No', 'required|trim');
            $this->form_validation->set_rules('worth', 'Worth', 'required|trim');
        }

        if ($status == 'insert') {
            $this->form_validation->set_rules('assest_no', 'Asset No', 'required|trim|is_unique[asset.assest_no]');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('id_asset', 'Asset Id', 'required|trim', array('required' => ' * Id for this Asset was not found ! &nbsp; Please Select an Asset and update again.'));
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id_asset', 'Asset Id', 'required|trim', array('required' => ' * Id for this Asset was not found ! &nbsp; Please Select an Asset and remove again.'));
        }
        return $this->form_validation->run();
    }


    public function Purchase_requestion_approval(){
        //  echo "called";
        if($this->viewper[0]->apppurchasereq==1){ }else{$this->permissionError();return false;}

        $data['purchase_requestion'] = $this->Approvals_model->approvenot_purchase_requestion();
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('purchase_requestion_approval');
        $this->load->view('template/footer');

    }

    public function Purchase_order_approval(){
        //  echo "called";
        if($this->viewper[0]->apppurchaseordervender==1){ }else{$this->permissionError();return false;}

        // echo "<pre>"; print_r($_REQUEST);  exit();

        $data['purchase_order'] = $this->Approvals_model->approvenot_purchase_order();
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('purchase_order_approval');
        $this->load->view('template/footer');

    }

    // 2023/03/10 - Ja000746
    public function BudgetRequest_Approval() {
        // if($this->viewper[0]->appwritechq==1){ }else{$this->permissionError();return false;}
        $data['BudgetRequest'] = $this->Approvals_model->loadBudgetRequest_notApprovals();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Approvals/BudgetRequest/Budget_request_approve_view');
        $this->load->view('template/footer');
    }

    // 2023/03/10 - Ja000746
    public function approve_budget_request(){
        $result = $this->Approvals_model->approve_budget_request();
        if ($result) {
            $this->session->set_flashdata("success_msg", "Approved successfully!.");
            redirect(base_url('Approvals_controll/BudgetRequest_Approval'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Approvals_controll/BudgetRequest_Approval'));
        }
    }

}

// end of class
