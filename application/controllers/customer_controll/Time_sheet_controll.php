<?php  
 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed!');

class Time_sheet_controll extends MY_Controller  {
     
        
    public $to;

    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model/Time_sheet_model');
        $this->load->model('Job_order_model');
        $this->load->model('Invoice_model');
        $this->load->model('Form_serial_model');
        $this->to = date('Y-m-d');
    }

    public function index() {

        $data['shipVia'] = $this->Job_order_model->loadShipVia();
        $data['customerList'] = $this->Job_order_model->loadCustomer();
        $data['siteList'] = $this->Job_order_model->loadSite();
        $data['classList'] = $this->Job_order_model->loadClass();
        $data['employeList'] = $this->Time_sheet_model->loadEmployees();
        $data['today'] = $this->to;
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Time Sheet");

        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Time_sheet/time_sheet_Add');
        $this->load->view('template/footer');
    }

    public function selectUpdate($id)
    {
      $data['shipVia'] = $this->Job_order_model->loadShipVia();
      $data['customerList'] = $this->Job_order_model->loadCustomer();
      $data['siteList'] = $this->Job_order_model->loadSite();
      $data['classList'] = $this->Job_order_model->loadClass();
      $data['employeList'] = $this->Time_sheet_model->loadEmployees();
      $data['today'] = $this->to;
      $data['header'] = $this->Time_sheet_model->selectUpdate_1($id);
      $data['grid'] = $this->Time_sheet_model->selectUpdate_2($id);

      $this->load->view('template/header',$data);
      $this->load->view('template/navigation');
      $this->load->view('Customer/Time_sheet/time_sheet_update_delete');
      $this->load->view('template/footer');
    }

    public function submitForm()
    {
      
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');

        // echo $save_close;

        if (!empty($save_close) && $save_close == 'save_close') {
            // if ($this->saveper[0]->joborder == 1) {
      
            // } else {
            //   $this->permissionError();
            //   return false;
            // }
            $this->SC_insertData();
          } elseif (!empty($save_new) && $save_new == 'save_new') {
            // if ($this->saveper[0]->joborder == 1) {
      
            // } else {
            //   $this->permissionError();
            //   return false;
            // }
            $this->SN_insertData();
          } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->joborder == 1) {
      
            } else {
              $this->permissionError();
              return false;
            }
            $this->updateData();
          } elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->joborder == 1) {
      
            } else {
              $this->permissionError();
              return false;
            }
            $this->removeData();
          }
    }

    public function SC_insertData() {
        // if ($this->saveper[0]->joborder == 1) {
    
        // } else {
        //   $this->permissionError();
        //   return false;
        // }
        
          $result = $this->Time_sheet_model->insertData();
    
          if ($result) {
            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            redirect(base_url('Customer_center_con'));
          } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            
            redirect(base_url('Customer_center_con'));
          }
        
      }
    
      public function SN_insertData() {
        // if ($this->saveper[0]->joborder == 1) {
    
        // } else {
        //   $this->permissionError();
        //   return false;
        // }
        
          $result = $this->Time_sheet_model->insertData();
    
          if ($result) {
            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            $this->index();
          } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            $this->index();
          }
       
      }

      public function updateData() {
        // if($this->editper[0]->journal==1){}else{$this->permissionError();return false;} 
        $id = $this->input->post('formId');
        $result = $this->Time_sheet_model->updateData();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Update successfully!.");
            redirect(base_url('Customer_center_con'));
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
            $this->selectUpdate($id);
        }
   }

   public function Delete($id)
   { 
      $result = $this->Time_sheet_model->deleteData($id);
      if ($result) {
        $this->session->set_flashdata("success_msg", "Deleted successfully!.");
        redirect(base_url('Customer_center_con'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Remove. Please try again.");
        $this->selectUpdate($id);
      }
   }
}