<?php

// Develop BY Dinesh Lakmal
// 2017-March-08

error_reporting(E_ALL);
ini_set('display_errors', 1);
 
class Payment_terms_con extends MY_Controller{

    function __construct(){
        parent::__construct();
        $this->load->model('Payment_terms_model');
    }

    public function index(){

        if($this->viewper[0]->payment_terms==1){}else{$this->permissionError();return false;}

        $data['list'] =$this->Payment_terms_model->get_all_terms();
        
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Payment_terms_list_view');
        $this->load->view('template/footer');
    }

    public function LoadPTermsAddView(){
        if($this->saveper[0]->payment_terms==1){}else{$this->permissionError();return false;}
        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('Payment_terms_add_view');
        $this->load->view('template/footer');
    }
    
    public function selectUpdatePTerms($id){
        if($this->viewper[0]->payment_terms==1){}else{$this->permissionError();return false;}
        $data['list'] =$this->Payment_terms_model->get_selected_term($id);
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Payment_terms_update_view');
        $this->load->view('template/footer');
    }

    public function submitForm(){

        $save_new = $this->input->post('s_n');
        $save_close = $this->input->post('s_c');
        $update = $this->input->post('update');
        $delete = $this->input->post('delete');
        if(!empty($save_new) && $save_new == 's_n'){
            if($this->saveper[0]->payment_terms==1){}else{$this->permissionError();return false;}
            $result = $this->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Approved successfully!.");
                redirect(base_url('Payment_terms_con/LoadPTermsAddView'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Payment_terms_con/LoadPTermsAddView'));
            }

        }
        else if(!empty($save_close) && $save_close == 's_c'){
            if($this->saveper[0]->payment_terms==1){}else{$this->permissionError();return false;}

            $result = $this->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Payment_terms_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Payment_terms_con/LoadPTermsAddView'));
            }
        }
        else if(!empty($update) && $update == 'update'){

            if($this->editper[0]->payment_terms==1){}else{$this->permissionError();return false;}

            $result = $this->updateData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Updated successfully!.");
                redirect(base_url('Payment_terms_con'));
            } else {
                //send error message to view
                $id = $this->input->post('termID');
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->selectUpdatePTerms($id);
            }
        }

        else if(!empty($delete) && $delete == 'delete') {
            if($this->deleteper[0]->payment_terms==1){}else{$this->permissionError();return false;}
            $result = $this->Payment_terms_model->deleteData();
            // echo $result;exit();
            if ($result==1) {
                $this->session->set_flashdata("success_msg", "Deleted successfully!.");
                redirect(base_url('Payment_terms_con'));
            } else if ($result==500) {
                $this->session->set_flashdata("foringKey_error_msg", "This is already use for another master/transaction. Please delete main master/ transaction first.");
                redirect(base_url('Payment_terms_con'));
            } else {
                $id = $this->input->post('termID');
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->selectUpdatePTerms($id);
            }
        }

    }

    public function insertData(){
        if($this->saveper[0]->payment_terms==1){}else{$this->permissionError();return false;}
        $result = $this->Payment_terms_model->insertData();
        if ($result) {
            return true;
        } else {
            //send error message to view
            return false;
        }
    }

    public function updateData(){
        if($this->editper[0]->payment_terms==1){}else{$this->permissionError();return false;}
        $result = $this->Payment_terms_model->updateData();
        if ($result) {

            return true;
        } else {
            //send error message to view
            return false;
        }
    }
    public function deleteData(){
        if($this->deleteper[0]->payment_terms==1){}else{$this->permissionError();return false;}
        $result = $this->Payment_terms_model->deleteData();
        if ($result==1) {
            return true;
        } else if ($result==500) {
            return true;
        } else {
            return false;
        }
    }
}