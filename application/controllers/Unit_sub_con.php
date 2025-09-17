<?php
//server
//exit('jjjj'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed!');

class Unit_sub_con extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Rep_list_model');
    }

    public function index() {
     
        if($this->viewper[0]->replist==1){
         $data['first_menu'] = 'master_table';
        $data['second_menu'] = 'rep_List';
//        $data['thired_menu'] = 'ledger';
        $data['list'] = $this->Rep_list_model->get_all_sub_unit();
//        echo "<pre>"; print_r($data); exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('sub_unit_list');
        $this->load->view('template/footer');
        }else{
            $this->permissionError();
        }
    }

    public function LoadRepAddView() {
if($this->saveper[0]->replist==1){
 
    $data['list']   =   $this->Rep_list_model->get_all_unit();
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Sub_list_add');
        $this->load->view('template/footer');
}else{
    $this->permissionError();
}
    }

    public function submitForm() {
        $save_new = $this->input->post('save_new');
        $submit = $this->input->post('submit');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $inactive = $this->input->post('inactive');
        $active = $this->input->post('active');

        //   $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if (!empty($submit) && $submit == 'submit') {
            if($this->saveper[0]->replist==1){
            $this->insertData();
            }else{$this->permissionError(); }
        } elseif (!empty($update) && $update == 'update') {
             if($this->editper[0]->replist==1){
            $this->updateData();
             }else{$this->permissionError(); }
        } elseif (!empty($remove) && $remove == 'remove') {
             if($this->deleteper[0]->replist==1){
            $this->removeData();
             }else{$this->permissionError(); }
        } elseif (!empty($save_new) && $save_new == 'save_new') {
            if($this->saveper[0]->replist==1){
            $this->SaveAndNew_insert();
             }else{$this->permissionError(); }
        }elseif (!empty($inactive) && $inactive == 'inactive') {
            if($this->editper[0]->replist==1){
            $this->inactiveData();
             }else{$this->permissionError(); }
        }elseif (!empty($active) && $active == 'active') {
            if($this->editper[0]->replist==1){
            $this->activeData();
             }else{$this->permissionError(); }
        }
    }

    public function SaveAndNew_insert() {
        if($this->saveper[0]->replist==1){}else{die();}
        if ($this->validate_form('insert')) {
            $result = $this->Rep_list_model->insertData_sub();

            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->LoadRepAddView();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadRepAddView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadRepAddView();
        }
    }

    public function insertData() {

        // if ($this->validate_form('insert')) {
            // exit('hit');
            $result = $this->Rep_list_model->insertData_sub();

            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->index();
            }
        // } else {
        //     $this->session->set_flashdata("error_msg", "Form submission error!.");
        //     $this->index();
        // }
    }

    public function updateData() {
        if($this->editper[0]->replist==1){}else{die();}
        $repID = $this->input->post('id');
        if ($this->validate_form('edit')) {

            $result = $this->Rep_list_model->updateData($repID);

            if ($result) {
                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Rep_list_control'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->selectUpdate($repID);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($repID);
        }
    }

    public function removeData() {
        if($this->deleteper[0]->replist==1){}else{die();}
        $repID = $this->input->post('id');
//         echo '<pre>';print_r($cusID);exit();


        if ($this->validate_form('remove')) {
            $result = $this->Rep_list_model->removeData($repID);
            if ($result) {
//                echo '<pre>';
//                print_r($result);
//                exit();

                $this->session->set_flashdata("success_msg", "Removed successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again!.");
                $this->selectUpdate($repID);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($repID);
        }
    }
    
    public function inactiveData() {
        if($this->editper[0]->replist==1){}else{die();}
        $repID = $this->input->post('id');
//         echo '<pre>';print_r($cusID);exit();

        if ($this->validate_form('edit')) {
            $result = $this->Rep_list_model->inactiveData($repID);
            if ($result) {
//                echo '<pre>';
//                print_r($result);
//                exit();

                $this->session->set_flashdata("success_msg", "Inactive successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Inactive. Please try again!.");
                $this->selectUpdate($repID);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($repID);
        }
    }
    
    public function activeData() {
        if($this->editper[0]->replist==1){}else{die();}
        $repID = $this->input->post('id');
//         echo '<pre>';print_r($cusID);exit();

        if ($this->validate_form('edit')) {
            $result = $this->Rep_list_model->activeData($repID);
            if ($result) {
//                echo '<pre>';
//                print_r($result);
//                exit();

                $this->session->set_flashdata("success_msg", "Active successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Active. Please try again!.");
                $this->selectUpdate($repID);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($repID);
        }
    }

    public function selectUpdate($id) {
        if($this->viewper[0]->replist==1){
        $this->load->model('Rep_list_model');
        $data['res'] = $this->Rep_list_model->GetselectUpdate($id);
        $data['siteList']   =   $this->Rep_list_model->get_not_assign_sites($id);
        $data['site']   =   $this->Rep_list_model->listsite();
        // $data['bankList']   =   $this->Rep_list_model->get_bank_list($id);
        $data['emplist'] = $this->Rep_list_model->listEmp();
    $data['banklist'] = $this->Rep_list_model->listbank();
//      echo "<pre>"; print_r($data);  exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Rep_list_update');
        $this->load->view('template/footer');
        }else{
            $this->permissionError();
        }
    }

    function validate_form($status) {
        $this->load->library('form_validation');
        $repName=  $this->input->post('name');
        $initials=  $this->input->post('initials');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('name', 'Rep Name', 'required|trim|is_unique[cusref.cusName]',array('is_unique' => 'Rep Name '.$repName.'Already Exist'));
            $this->form_validation->set_rules('initials', 'Initials', 'required|trim|is_unique[cusref.cusInitial]', array('is_unique' => ' * Rep Initials '.$initials.' Are Already In Database Please Enter Another Initials!.'));
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('name', 'Rep Name', 'required|trim|callback_has_repName_already');
//            $this->form_validation->set_rules('code', 'Code', 'required|trim');
            $this->form_validation->set_rules('initials', 'Initials', 'required|trim|callback_has_Initials_already');
//            $this->form_validation->set_rules('contact', 'Contact', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('name', 'Rep Name', 'required|trim', array('required' => ' * Rep Name for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
//        exit();
    }
    public function has_Initials_already(){
        $initial=   $this->input->post('initials');
        $id=   $this->input->post('id');
       $result= $this->Rep_list_model->is_initials_exist($initial,$id);
       if ($result) {
           $this->form_validation->set_message('has_Initials_already', 'initial ' . $initial . ' already exist  ');
           return FALSE;
           
       }  else {
           return TRUE;
       }
        
    }
    public function has_repName_already(){
        $name=   $this->input->post('name');
        $id=   $this->input->post('id');
       $result= $this->Rep_list_model->is_repName_exist($name,$id);
       if ($result) {
           $this->form_validation->set_message('has_repName_already', 'Rep name ' . $name . ' already exist  ');
           return FALSE;
           
       }  else {
           return TRUE;
       }
        
    }

    public function checkRepInitialsAlreda_exist() {
        $this->Rep_list_model->checkRepInitialsAlreda_exist();
    }
    public function checkRepExisist() {
        $this->Rep_list_model->checkRepExisist();
    }

    public function Get_subs() {
        $this->Rep_list_model->Get_subs();
    }

}
