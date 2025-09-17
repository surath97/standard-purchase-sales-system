<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed!');

class Mycompany_controll extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Mycompany_model');
        $this->load->model('Common_master_functions');
    }

    public function index() {
        if($this->viewper[0]->company==1){}else{$this->permissionError();return false;}
        $data['list'] = $this->Mycompany_model->listCompany();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Mycompany_List_View');
        $this->load->view('template/footer');
    }
 
    public function LoadMycompanyView() {
        if($this->viewper[0]->company==1){}else{$this->permissionError();return false;}

        $data['currency'] = $this->Common_master_functions->loadCurrency();
        $data['terms'] = $this->Common_master_functions->loadTerms();
        $data['ref'] = $this->Common_master_functions->loadRef();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Mycompany_Add_View');
        $this->load->view('template/footer');
    }

    public function submitForm() {        
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');

        if (!empty($save_close) && $save_close == 'sv_c') {
            if($this->saveper[0]->company==1){}else{$this->permissionError();return false;} 
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if($this->saveper[0]->company==1){}else{$this->permissionError();return false;} 
            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if($this->editper[0]->company==1){}else{$this->permissionError();return false;} 
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if($this->deleteper[0]->company==1){}else{$this->permissionError();return false;} 
            $this->removeData();
        }
    }

   
    public function saveAddCurrencyPopup() {
        $this->Mycompany_model->saveAddCurrencyPopup();
    }

    public function SC_insertData() {
        if($this->saveper[0]->company==1){}else{$this->permissionError();return false;} 

        if ($this->validate_form('insert')) {
            $result = $this->Mycompany_model->insertData();

            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Mycompany_Controll/LoadMycompanyView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('Mycompany_Controll/LoadMycompanyView'));
        }
    }

    public function SN_insertData() {
        if($this->saveper[0]->company==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Mycompany_model->insertData();

            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->LoadMycompanyView();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Mycompany_Controll/LoadMycompanyView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('Mycompany_Controll/LoadMycompanyView'));
        }
    }

    public function updateData() {
        if($this->editper[0]->company==1){}else{$this->permissionError();return false;} 
        $cusID = $this->input->post('comID');

        if ($this->validate_form('edit')) {
            $username	=	$_SESSION['session_user_data']['userName'];

            $result = $this->Mycompany_model->updateData($cusID);

            if ($result) {
                $this->session->set_flashdata("success_msg", "Update successfully!.");
                $sess_array = $this->session->userdata('session_user_data');

                $this->load->model("Security_model");
                $this->Security_model->remove_login_time($username);

                if (isset($sess_array)){
                    $this->session->unset_userdata('session_user_data');
                }
                redirect("Welcome");
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            }

        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($cusID);
        }
    }

  
    public function selectUpdate($id) {
        
        if($this->viewper[0]->company==1){}else{$this->permissionError();return false;} 
        $this->load->model('Mycompany_model');
        $data['currency'] = $this->Common_master_functions->loadCurrency();
        $data['site_list'] = $this->Common_master_functions->loadSiteList();
        $data['class_list'] = $this->Common_master_functions->loadClassList();
        $data['acc_other_current'] = $this->Common_master_functions->get_accounts('','Other Current Liability');
        $data['acc_income'] = $this->Common_master_functions->get_accounts('','Income');
        $data['acc_other_income'] = $this->Common_master_functions->get_accounts('','Other Income');
        $data['inventory_acc'] = $this->Common_master_functions->get_accounts('','Other Current Asset');
        $data['cogs_acc'] = $this->Common_master_functions->get_accounts('','Cost of Goods Sold');
        $data['company'] = $this->Mycompany_model->GetselectUpdate($id);

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Mycompany_Update_View');
        $this->load->view('template/footer');
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' || $status == 'edit') {
            $this->form_validation->set_rules('company_md_txt', 'Company Name', 'required|trim');
            $this->form_validation->set_rules('vat_account', 'Vat Account', 'required|trim');
            $this->form_validation->set_rules('nbt_account', 'NBT Account', 'required|trim');
            $this->form_validation->set_rules('sales_discount_account', 'Sales Discount Account', 'required|trim');
            $this->form_validation->set_rules('purchase_discount_account', 'Purchase Discount Account', 'required|trim');

        }

        return $this->form_validation->run();
    }

    public function get_company_default_logo_b64()
    {
        try {

            $path = 'assets/img/logo/mislogo.jpg';
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } catch (Exception $e) {
            $this->set_error_msg();
            $response['status'] = false;
            $response['message'] = 'Company logo is not found.';
            echo json_encode($response);
            return false;
        }
        $response['status'] = true;
        $response['image'] = $base64;
        $response['image_type'] = strtoupper($type);
        echo json_encode($response);
        return true;
    }

}

