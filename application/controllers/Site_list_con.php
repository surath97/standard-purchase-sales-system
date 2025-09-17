<?php

defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(E_ALL);
ini_set('display_errors', 1);
//     echo 'submit';
class Site_list_con extends MY_Controller {

  function __construct() {
    parent::__construct();
    $this->load->model('Site_list_model');
    $this->load->model('Column_customize_model');
  }

  public function index() {

    if($this->viewper[0]->sitelist==1){
      $data['first_menu'] = 'master_table';
      $data['second_menu'] = 'Site_list';
      $data['list'] = $this->Site_list_model->loadList();
      $data['site_list_cols'] = $this->Column_customize_model->get_columns_enabled('Site');
      

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Site_list_view');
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
    //        exit('sdfsd');

    if (!empty($submit) && $submit == 'submit') {
      //                echo 'gfdgdfdfgd';exit();
      if($this->saveper[0]->sitelist==1){
        $this->addForm();
      }else{
        $this->permissionError();
      }
    } else if (!empty($update) && $update == 'update') {
      if($this->editper[0]->sitelist==1){
        $this->updateForm();
      }else{
        $this->permissionError();
      }
      //            echo 'update' . $this->input->post('id_areaList');
    } else if (!empty($remove) && $remove == 'remove') {
      if($this->deleteper[0]->sitelist==1){
        $this->removeForm();
      }else{
        $this->permissionError();
      }
      //            echo 'remove';
    } else if (!empty($inactive) && $inactive == 'inactive') {
      if($this->deleteper[0]->sitelist==1){
        $this->inactiveForm();
      }else{
        $this->permissionError();
      }
      //            echo 'remove';
    } else if (!empty($active) && $active == 'active') {
      if($this->deleteper[0]->sitelist==1){
        $this->activeForm();
      }else{
        $this->permissionError();
      }
      //            echo 'remove';
    } elseif (!empty($save_new) && $save_new == 'save_new') {
      if($this->saveper[0]->sitelist==1){
        $this->SaveAndNew_insert();
      }else{
        $this->permissionError();
      }
    }
  }

  public function checkSiteAlreda_exist() {
    $this->Site_list_model->checkSiteAlreda_exist();
  }

  public function addForm() {
    if($this->saveper[0]->sitelist==1){}else{die(); }
    //        exit('sdfsd');
    if ($this->validate_form('insert')) {
      //            exit('cvc');
      $result = $this->Site_list_model->addForm();
      //            echo "<pre>"; print_r($result);  exit();
      if ($result) {

        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->index();
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        $this->LoadSiteView();
      }
    } else {
      //            exit('sdfsd');
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadSiteView();
    }
  }

  public function SaveAndNew_insert() {
    if($this->saveper[0]->sitelist==1){}else{die(); }
    //        exit('sdfsd');
    if ($this->validate_form('insert')) {
      //            exit('cvc');
      $result = $this->Site_list_model->addForm();
      //            echo "<pre>"; print_r($result);  exit();
      if ($result) {

        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->LoadSiteView();
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        $this->LoadSiteView();
      }
    } else {
      //            exit('sdfsd');
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadSiteView();
    }
  }

  function LoadSiteView() {
    if($this->saveper[0]->sitelist==1){
      $this->load->model('Site_list_model');
      $data['res'] = $this->Site_list_model->GetSite();
      $data['list'] = $this->Site_list_model->loadList();

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Site_list');
      $this->load->view('template/footer');
    }else{
      $this->permissionError();
    }
  }

  public function selectUpdate($id) {
    if($this->viewper[0]->sitelist==1){
      $this->load->model('Site_list_model');
      $data['res'] = $this->Site_list_model->GetselectUpdate($id);
      $data['list'] = $this->Site_list_model->loadList();
      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Edit_site_list');
      $this->load->view('template/footer');
    }else{
      $this->permissionError();
    }
  }

  public function updateForm() {

    $id = $this->input->post('id');
    if ($this->validate_form('edit')) {
      $result = $this->Site_list_model->updateForm();
      //            echo "<pre>"; print_r($result);  exit();
      if ($result) {
        if ($result == '500') {
          $this->session->set_flashdata("foringKey_error_msg", "Can not duplicate Entry");
          $url = base_url('Site_list_con');
          //                exit ($url);
          redirect($url);
        } else {
          $this->session->set_flashdata("success_msg", "Updated successfully!.");
          $url = base_url('Site_list_con');
          //                exit ($url);
          redirect($url);
          //                $this->index();
        }
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
        $this->index();
      }
    } else {
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->selectUpdate($id);
    }
  }

  public function removeForm() {
    //         echo 'sdvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvv';
    //         exit();
    if ($this->validate_form('remove')) {

      try {
        $result = $this->Site_list_model->removeForm();
        if ($result) {

          $this->session->set_flashdata("success_msg", "Removed successfully!.");
          $this->index();
        } else {
          //send error message to view
          $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
          $this->index();
        }

        // normal flow
      } catch (Exception $e) {
        echo $e->getMessage();

        echo $e->getMessage();
        log_message('error', $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        // on error
      }
    } else {
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission rem error!.");
      $this->index();
    }
  }
  public function inactiveForm($id) {
    //if ($this->validate_form('remove')) {
      try {
        $result = $this->Site_list_model->inactiveForm($id);
        if ($result) {

          $this->session->set_flashdata("success_msg", "Inactive successfully!.");
          $this->index();
        } else {
          $this->session->set_flashdata("error_msg", "Unable to Inactive. Please try again.");
          $this->index();
        }
      } catch (Exception $e) {

      }
    // } else {
    //   $this->session->set_flashdata("error_msg", "Form submission rem error!.");
    //   $this->index();
    // }
  }
  public function activeForm($id) {
   // if ($this->validate_form('remove')) {
      try {
        $result = $this->Site_list_model->activeForm();
        if ($result) {

          $this->session->set_flashdata("success_msg", "Active successfully!.");
          $this->index();
        } else {
          $this->session->set_flashdata("error_msg", "Unable to Active. Please try again.");
          $this->index();
        }
      } catch (Exception $e) {

      }
    // } else {
    //   $this->session->set_flashdata("error_msg", "Form submission rem error!.");
    //   $this->index();
    // }
  }

  function validate_form($status) {
    $this->load->library('form_validation');

    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    if ($status == 'insert') {
      $this->form_validation->set_rules('name', 'Name', 'required|trim|is_unique[site.realSiteName]', array('is_unique' => 'Site already exist..!'));
      $this->form_validation->set_rules('telophone', 'Telophone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('email', 'Email', 'valid_email');
    }
    if ($status == 'edit') {
      $this->form_validation->set_rules('name', 'Site Name', 'required|trim');
      $this->form_validation->set_rules('telophone', 'Telophone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('email', 'Email', 'valid_email');
      //            $this->form_validation->set_rules('id', 'Id ', 'required|trim', array('required'=> ' * Id for the Area was not found ! &nbsp; Please Select area and update again.'));
    }
    if ($status == 'remove') {
      $this->form_validation->set_rules('id', 'Id', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
    }
    //        echo $this->form_validation->run();
    //        exit();
    return $this->form_validation->run();
  }

}

// end of class
