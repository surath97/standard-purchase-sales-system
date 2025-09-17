<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

class Payment_method_con extends MY_Controller{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Payment_terms_model');
    }

    public function index(){
      if($this->viewper[0]->paymentMethod==1){ 
        $data['list'] =$this->Payment_terms_model->get_all_methods();

        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Payment_method_list_view');
        $this->load->view('template/footer');
      }else{$this->permissionError();}
    }

    
    public function AddNewView(){
      if($this->viewper[0]->paymentMethod==1){ }else{$this->permissionError();}
        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('Payment_method_saveupdate');
        $this->load->view('template/footer');
    }
    public function selectUpdate($id) {
      if($this->viewper[0]->paymentMethod==1){ }else{$this->permissionError();}
        $data['res'] = $this->Payment_terms_model->get_selected_method($id);
        $data['type']='update';

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Payment_method_saveupdate');
        $this->load->view('template/footer');
      }

    public function submitForm() {
        $save_close = $this->input->post('submit');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
    $remove = $this->input->post('remove');

        if (!empty($save_close) && $save_close == 'submit') {
          if($this->saveper[0]->paymentMethod==1){ }else{$this->permissionError();}
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'save_new') {
          if($this->saveper[0]->paymentMethod==1){ }else{$this->permissionError();}
            $this->SN_insertData();
        } else if (!empty($update) && $update == 'update') {
          if($this->editper[0]->paymentMethod==1){ }else{$this->permissionError();}
            $this->updateForm();
          } else if (!empty($remove) && $remove == 'remove') {
            if($this->deleteper[0]->paymentMethod==1){ }else{$this->permissionError();}
            $this->removeForm();
          }
    }


    public function SC_insertData() {
      if($this->saveper[0]->paymentMethod==1){ }else{$this->permissionError();}
        // if($this->saveper[0]->purchasereq==1){}else{die();}
       if ($this->validate_form('insert')) {
           
           $result = $this->Payment_terms_model->insert_method();

           if ($result) {
               $this->session->set_flashdata("success_msg", "Submitted successfully!.");
               redirect(base_url('Payment_method_con'));
           } else {
               $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
               redirect(base_url('Payment_method_con/AddNewView'));
           }
       } else {
           $this->session->set_flashdata("error_msg", "Form submission error!.");
           redirect(base_url('Payment_method_con/AddNewView'));
       }
   }

   public function SN_insertData() {
    if($this->saveper[0]->paymentMethod==1){ }else{$this->permissionError();}
    //    if($this->saveper[0]->purchasereq==1){}else{die();}
       if ($this->validate_form('insert')) {
           
           $result = $this->Payment_terms_model->insert_method();

           if ($result) {
            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            redirect(base_url('Payment_method_con/AddNewView'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Payment_method_con/AddNewView'));
        }
    } else {
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        redirect(base_url('Payment_method_con/AddNewView'));
    }
       // echo json_encode($output);
   }

   public function updateForm() {
    if($this->editper[0]->paymentMethod==1){ }else{$this->permissionError();}
    if ($this->validate_form('edit')) {
      $result = $this->Payment_terms_model->update_method();
      //            echo "<pre>"; print_r($result);  exit();
      if ($result) {
        if ($result == '500') {
          $this->session->set_flashdata("foringKey_error_msg", "Can not duplicate Entry");
          $url = base_url('Payment_method_con');
          //                exit ($url);
          redirect($url);
        } else {
          $this->session->set_flashdata("success_msg", "Updated successfully!.");
          $url = base_url('Payment_method_con');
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
      $this->index();
    }
  }

  public function removeForm() {
    if($this->deleteper[0]->paymentMethod==1){ }else{$this->permissionError();}
      try {
        $result = $this->Payment_terms_model->remove_method();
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
        log_message('error', $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        // on error
      }
    
  }




   function validate_form($status) {
    $this->load->library('form_validation');

    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    if ($status == 'insert') {
//            exit('sdf');
        $this->form_validation->set_rules('method', 'Name', 'required|trim');

    }
    if ($status == 'edit') {
        $this->form_validation->set_rules('method', 'Name', 'required|trim');
    }
    if ($status == 'remove') {
    }

    return $this->form_validation->run();
//        exit();
}

}