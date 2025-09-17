<?php

// ini_set('display_errors', 1);

class Supplementary_estimate_controll extends MY_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Supplementary_estimate_model');
    $this->load->model('Job_order_model');
    $this->to = date('Y-m-d');
  
  }
public function supest() {  
  
  $this->load->model('Supplementary_estimate_model');
  $getEstimateDetails=$this->Supplementary_estimate_model->getEstimateDetails();
  // echo '<pre>';
  // print_r($getEstimateDetails);
  // echo '<pre>';
  // exit();
 
    $this->load->view('template/header');
    $this->load->view('template/navigation');
    $this->load->view('Customer/JobOrder/Supplementary_Add',['getEstimateDetails'=>$getEstimateDetails]);
    $this->load->view('template/footer');
  }
  public function SEsubmitForm() {
    $save_close = $this->input->post('save_close');
   

    // echo '<pre>';
    // print_r($_REQUEST);
    // echo '</pre>';
    // die();
       
// echo $splitSupNo;
// die();
// echo '<pre>';
//         print_r($_REQUEST);
//         echo '</pre>';
//         die();

    if (!empty($save_close) && $save_close == 'sv_c') {
      
      $this->SESC_insertData();
      
    }
  }
  public function SESC_insertData() {
   
    
      $result = $this->Supplementary_estimate_model->SEinsertData();
    //    echo '<pre>';
    // print_r($result);
    // echo '<pre>';
    // exit();


      if ($result) {
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        
        //                $this->LoadCustomerView();
        //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
        //                $this->index();
        $this ->SupEstimate();
        // redirect(base_url('customer_controll/supplementary_estimate_controll/SupEstimate'));
        
      } else {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                       $this->supest();
        // redirect(base_url('Customer_center_con'));
      }
    
  }
  public function SupEstimate() {  
  
    $this->load->model('Supplementary_estimate_model');
    $getAll=$this->Supplementary_estimate_model->getAll();
    $getEstimateDetails=$this->Supplementary_estimate_model->getEstimateDetails();
    // echo '<pre>';
    // print_r($getAll);
    // echo '<pre>';
    // exit();

    $data['unitList'] = $this->Job_order_model->loadUnitList2();
    // $data['get_invoice1_header'] = $this->Job_order_model->GetselectUpdateSave1($id);
    // $data['get_invoice2_mid'] = $this->Job_order_model->GetselectUpdateSave2($id);
    // $data['get_invoice3_table'] = $this->Job_order_model->GetselectUpdateSave3($id);
    // $data['get_invoice4_footer'] = $this->Job_order_model->GetselectUpdateSave4($id);
    // $data['is_loaded'] = $this->Job_order_model->is_loaded($data['get_invoice1_header'][0]->serialNo);

    //     echo '<pre>'; print_r($data['get_invoice4_footer']);exit();
    $this->load->model('User_Permission_model');
    $data['itemCmbData'] = '';//$this->Job_order_model->loadAllItemCodeCmb();
    $this->load->model('Preference_model');
    $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("jobor");
    $data['to1'] = $this->to;
    //        echo $this->to;        exit();
    $data['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
    $userName = $_SESSION['session_user_data']['userName'];
    $formName = 'invoice';
    $data['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
    $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);

    //        echo '<pre>'; print_r($data);exit();
    // $data['serialNo'] = $this->Job_order_model->GenarateSerialNo();
    $data['tx__vat'] = $this->Job_order_model->load_tax_Vat();
    $data['orderBy'] = $this->Job_order_model->loadOrderBy();
    $data['shipVia'] = $this->Job_order_model->loadShipVia();
    $data['terms'] = $this->Job_order_model->loadTerms();
    $data['cheakBy'] = $this->Job_order_model->loadCheakBy();
    $data['byer'] = $this->Job_order_model->loadByer();

    //        echo '<pre>'; print_r($data);exit();
    // $data['customerList'] = $this->Job_order_model->loadAllCustomer();
    $data['jobNo'] = $this->Job_order_model->loadJobNo();
    $data['siteList'] = $this->Job_order_model->loadSite();
    $data['classList'] = $this->Job_order_model->loadClass();

    // $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();
   
      $this->load->view('template/header',$data);
      $this->load->view('template/navigation');
      $this->load->view('Customer/JobOrder/Supplementary_Estimate',['getAll'=>$getAll,'getEstimateDetails'=>$getEstimateDetails]);
      $this->load->view('template/footer');
    }

   function getCustomerOtherDetails() {
    
    $this->Supplementary_estimate_model->getCustomerOtherDetails();
  }

  function createSupEstNo() {
    // echo 'serialNo';
    $this->Supplementary_estimate_model->createSupEstNo();
  }

  public function submitForm() {
    $save_close = $this->input->post('save_close');
    $save_new = $this->input->post('save_new');
    $update = $this->input->post('update');
    $remove = $this->input->post('remove');
    $print_preview = $this->input->post('print_preview');
    $update_print = $this->input->post('update_print');

    // echo '<pre>';
    // print_r($_REQUEST);
    // echo '</pre>';
    // die();

    if (!empty($save_close) && $save_close == 'sv_c') {
      if ($this->saveper[0]->joborder == 1) {

      } else {
        $this->permissionError();
        return false;
      }
      $this->SC_insertData();
    } elseif (!empty($save_new) && $save_new == 'sv_nw') {
      if ($this->saveper[0]->joborder == 1) {

      } else {
        $this->permissionError();
        return false;
      }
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
    } elseif (!empty($print_preview) && $print_preview == 'print_preview') {
      if ($this->saveper[0]->joborder == 1) {} else {$this->permissionError();return false;}
      if ($this->printper[0]->joborder == 1) {} else {$this->permissionError();return false;}

      $this->print_form(1);
      //exit('jghj');
    } elseif (!empty($update_print) && $update_print == 'update_print') {
      //   exit('jghj');
      if ($this->editper[0]->joborder == 1) {} else {$this->permissionError();return false;}
      if ($this->printper[0]->joborder == 1) {} else {$this->permissionError();return false;}

      $this->print_form(2);
      //exit('jghj');
    } else {
      //            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
      // $this->transferPrDataTo_Po();
    }
  }


  public function selectUpdate($id) {
    // if ($this->viewper[0]->joborder == 1) {

    // } else {
    //   $this->permissionError();
    //   return false;
    // }
    $data['unitList'] = $this->Job_order_model->loadUnitList2();
    $data['get_invoice1_header'] = $this->Supplementary_estimate_model->GetselectUpdateSave1($id);
    $data['get_invoice2_mid'] = $this->Supplementary_estimate_model->GetselectUpdateSave2($id);
    $data['get_invoice3_table'] = $this->Supplementary_estimate_model->GetselectUpdateSave3($id);
    $data['get_invoice4_footer'] = $this->Supplementary_estimate_model->GetselectUpdateSave4($id);
    $data['is_loaded'] = $this->Job_order_model->is_loaded($data['get_invoice1_header'][0]->serialNo);

    //     echo '<pre>'; print_r($data['get_invoice4_footer']);exit();
    $this->load->model('User_Permission_model');
    $data['itemCmbData'] = $this->Job_order_model->loadAllItemCodeCmb();
    $this->load->model('Preference_model');
    $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("jobor");
    $data['to1'] = $this->to;
    //        echo $this->to;        exit();
    $data['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
    $userName = $_SESSION['session_user_data']['userName'];
    $formName = 'invoice';
    $data['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
    $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);

    //        echo '<pre>'; print_r($data);exit();
    $data['serialNo'] = $this->Job_order_model->GenarateSerialNo();
    $data['tx__vat'] = $this->Job_order_model->load_tax_Vat();
    $data['orderBy'] = $this->Job_order_model->loadOrderBy();
    $data['shipVia'] = $this->Job_order_model->loadShipVia();
    $data['terms'] = $this->Job_order_model->loadTerms();
    $data['cheakBy'] = $this->Job_order_model->loadCheakBy();
    $data['byer'] = $this->Job_order_model->loadByer();

    //        echo '<pre>'; print_r($data);exit();
    $data['customerList'] = $this->Job_order_model->loadAllCustomer();
    $data['jobNo'] = $this->Job_order_model->loadJobNo();
    $data['siteList'] = $this->Job_order_model->loadSite();
    $data['classList'] = $this->Job_order_model->loadClass();

    // $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

    $data['isSuppEst'] = 'SuppEst';

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('Customer/Customer_create_pop_up_model');
    $this->load->view('Customer/JobOrder/Job_order_Update');
    $this->load->view('template/footer');
  }


  public function print_form($type){
    if($type==1){
      if ($this->validate_form('insert')) {
        $result = $this->Supplementary_estimate_model->insertData();
        if ($result) {
          $id =   $this->Supplementary_estimate_model->getSavedAutoIncrement();
          redirect("customer_controll/job_order_controll/printView/".$id);
        }
      }
    }
    if($type==2){
      if ($this->validate_form('edit')) {
        $result = $this->Supplementary_estimate_model->updateData();
        if ($result) {
          $id =   $this->Supplementary_estimate_model->getSavedAutoIncrement();
          redirect("customer_controll/job_order_controll/printView/".$id);
        }
      }
    }
    if($type==3){
      if ($this->validate_form('edit')) {
        $id =   $this->Supplementary_estimate_model->getSavedAutoIncrement();
        redirect("customer_controll/job_order_controll/printView/".$id);
      }
    }

  }
  public function SC_insertData() {
    if ($this->saveper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    if ($this->validate_form('insert')) {
      $result = $this->Supplementary_estimate_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        //                $this->supest();
        redirect(base_url('Customer_center_con'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        //                $this->LoadCustomerView();
        //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
        //                $this->index();
        redirect(base_url('Customer_center_con'));
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadAddInvoicetView();
      //            redirect(base_url('Customer_List_Control/LoadCustomerView'));
      //            $this->index();
      //            redirect(base_url('customer_controll/job_order_controll'));
    }
  }

  public function SN_insertData() {
    if ($this->saveper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    if ($this->validate_form('insert')) {
      $result = $this->Supplementary_estimate_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        //                $this->LoadCustomerView();
        $this->supest();
        //                redirect(base_url('Customer_center_con'));
        //                redirect(base_url('Invoice_control/LoadAddNewAccountView'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        //                $this->LoadCustomerView();
        //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
        // $this->index();
        //                redirect(base_url('Customer_center_con'));
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadAddInvoicetView();
      //            redirect(base_url('Customer_List_Control/LoadCustomerView'));
      $this->index();
      //            redirect(base_url('customer_controll/job_order_controll'));
    }
  }

  public function updateData() {
    if ($this->editper[0]->joborder != 1) {
      $this->permissionError();
      return false;

    }
    $id = $this->input->post('id');
    $serial = $this->input->post('serialno');
    if ($this->Supplementary_estimate_model->is_loaded($serial)) {
      $this->session->set_flashdata("error_msg", "Sorry you can\'t update this job order. It alredy loaded");
      $this->selectUpdate($id);
      return false;
    }
    //          echo '<pre>';          print_r($_POST); exit('SDF');
    if ($this->validate_form('edit')) {

      $result = $this->Supplementary_estimate_model->updateData();
      if ($result) {

        $this->session->set_flashdata("success_msg", "Update successfully!.");
        redirect(base_url('Customer_center_con'));
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
        $this->selectUpdate($id);
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->selectUpdate($id);
    }
  }

  public function printDetails() {
    //        echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
    $this->load->view('Suppliers/print_view_PR');
  }

  public function Delete($id) {
    if ($this->deleteper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    //        if($this->deleteper[0]->purchaseordervender==1){
    $result = $this->Supplementary_estimate_model->deleteData($id);
    $this->session->set_flashdata("success_msg", "Deleted successfully!.");
    redirect(base_url('Customer_center_con'));
    //             }else{$this->permissionError(); }
  }

  function validate_form($status) {
    $this->load->library('form_validation');

    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    if ($status == 'insert_excell') {
      //            exit('sdf');
      $this->form_validation->set_rules('import_excell', 'Import Excell File', 'required|trim');
      //            $table=  $this->input->post('my_data_table_3');
    }
    if ($status == 'insert') {
      //            exit('sdf');
      $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
      //            $table=  $this->input->post('my_data_table_3');
    }
    if ($status == 'edit') {
      $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
    }
    if ($status == 'remove') {
      $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
    }
    //        echo $this->form_validation->run();
    //        exit();
    return $this->form_validation->run();
    //        exit();
  }

 }