<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
//exit('sdfsf');
defined('BASEPATH') OR exit('No direct script access allowed!');

class Employee_list_control extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Employee_list_model');
        $this->load->model('Customer_List_Model');
        $this->load->model('Column_customize_model');
    }

    public function index() {

        if($this->viewper[0]->employee==1){}else{$this->permissionError();return false;} 

        $data['first_menu'] = 'master_table';
        $data['second_menu'] = 'Customer_list';
//        $data['thired_menu'] = 'ledger';
        $data['list'] = $this->Employee_list_model->listEmployee();
        $data['emp_list_cols'] = $this->Column_customize_model->get_columns_enabled('Employee');
//        echo "<pre>"; print_r($data); exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Employee_list_view');
        $this->load->view('template/footer');
    }

    public function LoadEmployeeView() {

        if($this->viewper[0]->employee==1){}else{$this->permissionError();return false;} 
        //$data['currency'] = $this->Customer_List_Model->loadCurrency();
        //  echo "<pre>"; print_r($data); exit();
        //$data['terms'] = $this->Customer_List_Model->loadTerms();
        $data['rep_list'] = $this->Customer_List_Model->loadRef();


        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Employee_list_add');
        $this->load->view('template/footer');
    }

    public function submitForm() {

        $data = print_r($this->input->post(), true);
// echo '<pre>';
// echo $data;
// echo '</pre>';
        
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $inactive = $this->input->post('inactive');
        $active = $this->input->post('active');

        if (!empty($save_close) && $save_close == 'sv_c') {
            if($this->saveper[0]->employee==1){}else{$this->permissionError();return false;} 
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if($this->saveper[0]->employee==1){}else{$this->permissionError();return false;} 
            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if($this->editper[0]->employee==1){}else{$this->permissionError();return false;} 
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if($this->deleteper[0]->employee==1){}else{$this->permissionError();return false;} 
            $this->removeData();
        }elseif (!empty($inactive) && $inactive == 'inactive') {
            $this->inactiveForm();
        }elseif (!empty($active) && $active == 'active') {
            $this->activeForm();
        }
    }

    public function isEmployeeExist() {
        $this->Employee_list_model->isEmployeeExist();
    }



    public function SC_insertData() {
        if($this->saveper[0]->employee==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Employee_list_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
                redirect(base_url('Employee_list_control/LoadEmployeeView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadEmployeeView();
        }
    }

    public function SN_insertData() {
        if($this->saveper[0]->employee==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Employee_list_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->LoadEmployeeView();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
                redirect(base_url('Employee_list_control/LoadEmployeeView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadEmployeeView();
        }
    }

    public function updateData() {
        if($this->editper[0]->employee==1){}else{$this->permissionError();return false;} 
        $empID = $this->input->post('id');
        if ($this->validate_form('edit')) {

            $result = $this->Employee_list_model->updateData($empID);

            if ($result) {
                $this->session->set_flashdata("success_msg", "Update successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->selectUpdate($empID);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($empID);
//            redirect(base_url('Customer_List_Control/selectUpdate($cusID")'));
        }
    }

    public function removeData() {
        if($this->deleteper[0]->employee==1){}else{$this->permissionError();return false;} 
//        echo 'tm remove';
//        exit('sdfsdf');
        $empID = $this->input->post('id');
//         echo '<pre>';print_r($cusID);exit();

        if ($this->validate_form('remove')) {
            //exit('end of validater');

            $result = $this->Employee_list_model->removeData($empID);

            if ($result) {

                    //$this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Customer because it is used in at least one transaction");
                    $this->session->set_flashdata("success_msg", "Removed successfully!.");
                    redirect(base_url('Employee_list_control'));

            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
//                $this->selectUpdate($cusID);
                redirect(base_url('Employee_list_control'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($empID);
        }
    }

    public function inactiveForm() {

        if ($this->validate_form('remove')) {
            try {
                $result = $this->Employee_list_model->inactiveForm();
                if ($result) {
                    $this->session->set_flashdata("success_msg", "inactive successfully!.");
                    $url = base_url('Employee_list_control');
                    redirect($url);
                } else {
                    $this->session->set_flashdata("error_msg", "Unable to inactive. Please try again.");
                    $this->index();
                }
            } catch (Exception $e) {
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission  error!.");
            $this->index();
        }
    }

    public function activeForm() {

        if ($this->validate_form('remove')) {
            try {
                $result = $this->Employee_list_model->activeForm();
                if ($result) {
                    $this->session->set_flashdata("success_msg", "Active successfully!.");
                    $url = base_url('Employee_list_control');
                    redirect($url);
                } else {
                    $this->session->set_flashdata("error_msg", "Unable to Active. Please try again.");
                    $this->index();
                }
            } catch (Exception $e) {
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission  error!.");
            $this->index();
        }
    }

    public function selectUpdate($id) {

        if($this->viewper[0]->employee==1){}else{$this->permissionError();return false;}

        $this->load->model('Employee_list_model');
        $data['up_data'] = $this->Employee_list_model->GetselectUpdate1($id);
        $data['rep_list'] = $this->Customer_List_Model->loadRef();
//        echo '<pre>'; pri
        //$data['ven2'] = $this->Customer_List_Model->GetselectUpdate2($id);
        //$data['ven3'] = $this->Customer_List_Model->GetselectUpdate3($id);

//      echo "<pre>"; print_r($data);  exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Employee_list_update');
        $this->load->view('template/footer');
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
//            exit('sdf');
            $this->form_validation->set_rules('name_mod_txt', 'Employee Name', 'required|trim|is_unique[emp_tbl.empName]');
            $this->form_validation->set_rules('emp_id_md_txt', 'Employee ID', 'required|trim|alpha_dash');
            $this->form_validation->set_rules('licenceNo', 'Licence No', 'trim|alpha_dash');
            $this->form_validation->set_rules('passportNo', 'Passport No', 'trim|alpha_dash');
            $this->form_validation->set_rules('nic_md_txt', 'NIC', 'trim|alpha_numeric');
            $this->form_validation->set_rules('phone_md_txt', 'Main Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
        }

        if ($status == 'edit') {
            $this->form_validation->set_rules('name_mod_txt', 'Employee Name', 'required|trim');
            $this->form_validation->set_rules('emp_id_md_txt', 'Employee ID', 'required|trim|alpha_dash');
            $this->form_validation->set_rules('licenceNo', 'Licence No', 'trim|alpha_dash');
            $this->form_validation->set_rules('passportNo', 'Passport No', 'trim|alpha_dash');
            $this->form_validation->set_rules('nic_md_txt', 'NIC', 'trim|alpha_numeric');
            $this->form_validation->set_rules('phone_md_txt', 'Main Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id', 'Employee ID', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
//        exit();
    }

    public function checkIdAlreda_exist() {
        $this->Employee_list_model->checkIdAlreda_exist();
      }

}
