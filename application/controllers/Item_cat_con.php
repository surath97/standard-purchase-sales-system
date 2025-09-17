<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Item_cat_con extends MY_Controller{
    
    function __construct() {
        parent::__construct();
        $this->load->model('Item_cat_model');
    }


    public function index() {

        // if($this->viewper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
        
        $data['list'] = $this->Item_cat_model->loadList();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('ItemCat/list_view');
        $this->load->view('template/footer');
    }


    public function submitForm() {
        $save_new = $this->input->post('save_new');
        $submit = $this->input->post('submit');
        $update = $this->input->post('update');
        $remove = $this->input->post('delete');

        if (!empty($submit) && $submit == 'submit') {
            // if($this->saveper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
            $this->addForm();
        } else if (!empty($update) && $update == 'update') {
            if($this->editper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
            $this->updateForm();
        } else if (!empty($remove) && $remove == 'delete') {
            if($this->deleteper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
            $this->removeForm();
        } else if (!empty($save_new) && $save_new == 'save_new') {
            if($this->saveper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
            $this->addFormNew();
        }
    }


    public function addForm() {
        // if($this->saveper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
        if ($this->validate_form('insert')) {
            $result = $this->Item_cat_model->addForm();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect("Item_cat_con");
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect("Item_cat_con/LoadListView");
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect("Item_cat_con/LoadListView");
        }
    }

    public function addFormNew() {
        // if($this->saveper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
        if ($this->validate_form('insert')) {
            $result = $this->Item_cat_model->addForm();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect("Item_cat_con/LoadListView");
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect("Item_cat_con/LoadListView");
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect("Item_cat_con/LoadListView");
        }
    }

    function LoadListView() {

        // if($this->saveper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}

        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('ItemCat/add');
        $this->load->view('template/footer');
    }

    public function selectUpdate($id) {

        // if($this->viewper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}

        $this->load->model('Item_cat_model');
        $data['res']  = $this->Item_cat_model->GetselectUpdate($id);

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('ItemCat/update');
        $this->load->view('template/footer');
    }

    public function updateForm() {
        if($this->editper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
        $id = $this->input->post('id');

        if ($this->validate_form('edit')) {
            try {
                $result = $this->Item_cat_model->updateForm();

                if ($result) {

                    if ($result === '500') {
                        $this->session->set_flashdata("foringKey_error_msg", "Can not duplicate Entry");
                        $this->selectUpdate($id);
                    } else {
                        $this->session->set_flashdata("success_msg", "Updated successfully!.");
                        $url = base_url('Item_cat_con');
                        redirect($url);
                    }
                } else {
                    $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                }
            } catch (Exception $exc) {
                echo $exc->getMessage();
                exit('cont');
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($id);
        }
    }

    public function removeForm() {
        if($this->deleteper[0]->mf_payment_terms==1){}else{$this->permissionError();return false;}
        if ($this->validate_form('remove')) {
            try {
                $result = $this->Item_cat_model->removeForm();
                if ($result) {
                    $this->session->set_flashdata("success_msg", "Removed successfully!.");
                    $url = base_url('Item_cat_con');
                    redirect($url);
                } else {
                    $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
                    $this->index();
                }
            } catch (Exception $e) {
                echo $e->getMessage();

                echo $e->getMessage();
                log_message('error', $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission  error!.");
            $this->index();
        }
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('catName', 'Category Name', 'required|trim|is_unique[item_cat.catName]');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('catName', 'Category Name', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('catName', 'Category Name', 'required|trim', array('required' => ' * Category Name for not found !.'));
        }

        return $this->form_validation->run();
    }
}