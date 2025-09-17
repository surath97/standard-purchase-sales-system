<?php

defined('BASEPATH') OR exit('No Detrct Script Access Allowed!.');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Unit_list_controll extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Unit_list_model');
    }

    public function index() {

        if($this->viewper[0]->unitlist==1){
        $data['first_menu'] = 'master_table';
        $data['second_menu'] = 'Unit_List';
//        $data['thired_menu'] = 'ledger';
        $data['list'] = $this->Unit_list_model->getUnitListView();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Unit_List_View');
        $this->load->view('template/footer');
        }else{
            $this->permissionError();
        }
    }

    public function submitForm() {
        $save_new = $this->input->post('save_new');
        $insert = $this->input->post('submit');
        $update = $this->input->post('update');
        $delete = $this->input->post('remove');
        if (!empty($insert) && $insert == 'submit') {
            if($this->saveper[0]->unitlist==1){
            $this->insertData();
            }else{$this->permissionError();}
        }
        if (!empty($update) && $update == 'update') {
            if($this->editper[0]->unitlist==1){
            $this->updatetData();
             }else{$this->permissionError();}
        }
        
        if (!empty($delete) && $delete == 'remove') {
            if($this->deleteper[0]->unitlist==1){
            $this->deletData();
             }else{$this->permissionError();}
        } elseif (!empty($save_new) && $save_new == 'save_new') {
            if($this->saveper[0]->unitlist==1){
            $this->SaveAndNew_insert();
             }else{$this->permissionError();}
        }
    }

    public function SaveAndNew_insert() {
        if($this->saveper[0]->unitlist==1){}else{die();}
        if ($this->validate_form('insert')) {
            $result = $this->Unit_list_model->InsertUnitListData();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Insert Successfully!.");
                $this->LoadUnitListAddView();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Insert. Please Try Aggain!.");
                $this->LoadUnitListAddView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submition Error!.");
            $this->LoadUnitListAddView();
        }
    }

    public function insertData() {
        if($this->saveper[0]->unitlist==1){}else{die();}
        if ($this->validate_form('insert')) {
            $result = $this->Unit_list_model->InsertUnitListData();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Insert Successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Insert. Please Try Aggain!.");
                $this->LoadUnitListAddView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submition Error!.");
            $this->LoadUnitListAddView();
        }
    }

    public function updatetData() {
        if($this->editper[0]->unitlist==1){}else{die();}
        $id = $this->input->post('id');
        if ($this->validate_form('edit')) {
            $result = $this->Unit_list_model->updateUnitListData($id);
            // exit($result);
            if ($result==1) {
                $this->session->set_flashdata("success_msg", "Update Successfully!.");
                $this->index();
            } else if($result=="duplicated"){
                $this->session->set_flashdata("error_msg", "Duplicate Entry. Please Try Again!.");
                $this->selectUpdate($id);
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Update. Please Try Again!.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submision Error!.");
            $this->selectUpdate($id);
        }
    }

    public function deletData() {
        if($this->deleteper[0]->unitlist==1){}else{die();}
        $id = $this->input->post('id');
        if ($this->validate_form('remove')) {
            $result = $this->Unit_list_model->deleteUnitListData($id);
            if ($result) {
                $this->session->set_flashdata("success_msg", "Delete Successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Delete to Update. Please Try Aggain!.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submision Error!.");
            $this->selectUpdate($id);
        }
    }

    public function LoadUnitListAddView() {

        if($this->saveper[0]->unitlist==1){
        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('Unit_List_Add');
        $this->load->view('template/footer');
        }else{
            $this->permissionError();
        }
    }

    public function selectUpdate($id) {
if($this->viewper[0]->unitlist==1){
        $data['res'] = $this->Unit_list_model->getSelectUpdateData($id);
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Unit_List_Update');
        $this->load->view('template/footer');
    }else{
     $this->permissionError();   
    }
        
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('name', 'Name', 'required|trim|is_unique[unit.unitName]');
//            $this->form_validation->set_rules('code', 'Code', 'required|trim');
        }
        if ($status == 'edit') {
            $new_uniteName = $this->input->post('name');
            $res = $this->db->query("SELECT id FROM unit WHERE unitName = '$new_uniteName'")->result();
            if(count($res) > 0){
                $this->form_validation->set_rules('name', 'Unit Name', 'required|trim');
            }else{
                $this->form_validation->set_rules('name', 'Unit Name', 'required|trim|is_unique[unit.unitName]');
            }
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id', 'Id', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
    }

    public function checkUnitNameAlreda_exist() {
        $this->Unit_list_model->checkUnitNameAlreda_exist();
    }

}
