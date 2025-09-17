<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed!');

class Other_names_controll extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Other_names_model');
    }

    public function index() {

        if($this->viewper[0]->othernames==1){}else{$this->permissionError();return false;} 

        $data['list'] = $this->Other_names_model->listCustomer();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Other_Names_List_View');
        $this->load->view('template/footer');
    }

    public function LoadOtherNamesView() {
        if($this->saveper[0]->othernames==1){}else{$this->permissionError();return false;} 

        $data['currency'] = $this->Other_names_model->loadCurrency();
// \        echo "<pre>"; print_r($data); exit();
        //$data['terms'] = $this->Other_names_model->loadTerms();
       // $data['ref'] = $this->Other_names_model->loadRef();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Other_Names_Add_View');
        $this->load->view('template/footer');
    }

    public function submitForm() {
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');

        if (!empty($save_close) && $save_close == 'sv_c') {
            if($this->saveper[0]->othernames==1){}else{$this->permissionError();return false;} 

            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if($this->saveper[0]->othernames==1){}else{$this->permissionError();return false;} 

            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if($this->editper[0]->othernames==1){}else{$this->permissionError();return false;} 

            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if($this->deleteper[0]->othernames==1){}else{$this->permissionError();return false;} 

            $this->removeData();
        }
    }

    public function isCustomerExist() {
        $this->Other_names_model->isCustomerExist();
    }

    public function saveTermsPopup() {
        $this->Other_names_model->saveTermsPopup();
    }

    public function saveRepPopup() {
        $this->Other_names_model->saveRepPopup();
    }

    public function saveAddCurrencyPopup() {
        $this->Other_names_model->saveAddCurrencyPopup();
    }

    public function SC_insertData() {
        if($this->saveper[0]->othernames==1){}else{$this->permissionError();return false;} 

        if ($this->validate_form('insert')) {
            $result = $this->Other_names_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
                redirect(base_url('Other_Names_Controll/LoadOtherNamesView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadOtherNamesView();
        }
    }

    public function SN_insertData() {
        if($this->saveper[0]->othernames==1){}else{$this->permissionError();return false;} 

        if ($this->validate_form('insert')) {
            $result = $this->Other_names_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Other_names_controll/LoadOtherNamesView'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
                redirect(base_url('Other_names_controll/LoadOtherNamesView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadOtherNamesView();
        }
    }

    public function updateData() {
        if($this->editper[0]->othernames==1){}else{$this->permissionError();return false;} 

        $cusID = $this->input->post('id');
        if ($this->validate_form('edit')) {

            $result = $this->Other_names_model->updateData($cusID);

            if ($result) {
                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Other_names_controll'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->selectUpdate($cusID);
            }
        } else {
           $this->session->set_flashdata("error_msg", "Form submission error!.");
           $this->selectUpdate($cusID);
        }
    }

    public function removeData() {
        if($this->deleteper[0]->othernames==1){}else{$this->permissionError();return false;} 

        $cusID = $this->input->post('id');
     //  echo $cusID; exit('ID is OK');


//        if ($this->validate_form('remove')) {
          
            $result = $this->Other_names_model->removeData($cusID);
            if ($result) {

                $this->session->set_flashdata("success_msg", "Removed successfully!.");
                redirect(base_url('Other_names_controll'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
                $this->selectUpdate($cusID);
            }
//        } else {
//            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->selectUpdate($cusID);
//        }
    }

    public function selectUpdate($id) {
        
        if($this->viewper[0]->othernames==1){}else{$this->permissionError();return false;} 
        $this->load->model('Other_names_model');

        $data['currency'] = $this->Other_names_model->loadCurrency();
        $data['Onames'] = $this->Other_names_model->GetselectUpdate($id);

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Other_Names_Update_View');
        $this->load->view('template/footer');
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' ) {
//            exit('sdf');
            $this->form_validation->set_rules('customer_mod_txt', 'Customer Name', 'required|trim');
            $this->form_validation->set_rules('customer_mod_txt', 'Customer Name', 'is_unique[other_names.name]');
            $this->form_validation->set_rules('code_md_txt', 'Code', 'trim|alpha_dash');
            $this->form_validation->set_rules('contact_md_txt', 'Code', 'trim|alpha_numeric_spaces');
            $this->form_validation->set_rules('phone_md_txt', 'Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
            $this->form_validation->set_rules('Fac_md_txt', 'Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
//            $this->form_validation->set_rules('Email_md_txt', 'Email', 'required|trim');
//            $this->form_validation->set_rules('phone_md_txt', 'Phone', 'required|trim');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('customer_mod_txt', 'Customer Name', 'required|trim');
            $this->form_validation->set_rules('code_md_txt', 'Code', 'trim|alpha_dash');
            $this->form_validation->set_rules('contact_md_txt', 'Code', 'trim|alpha_numeric_spaces');
            $this->form_validation->set_rules('phone_md_txt', 'Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
            $this->form_validation->set_rules('Fac_md_txt', 'Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));

        }
        if ($status == 'remove') {
//            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
            $this->form_validation->set_rules('name', 'Customer Name', 'required|trim');
        }
        return $this->form_validation->run();
//        exit();
    }

}
