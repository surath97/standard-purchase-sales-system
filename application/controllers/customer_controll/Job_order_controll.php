<?php

// ini_set('display_errors', 1);

class Job_order_controll extends MY_Controller {

  public $to;

  public function __construct() {
    parent::__construct();
    $this->load->model('Job_order_model');
    $this->load->model('Purches_requsisition_Model');
    $this->load->model('Invoice_model');
    $this->load->model('Customer_list_model');
    $this->load->model('Form_serial_model');
    $this->load->model('Item_List_Model');
    $this->to = date('Y-m-d');
  }

  function getVenderOtherDetails() {
    $this->Job_order_model->getVenderOtherDetails();
  }

  public function submitForm() {
    $save_close = $this->input->post('save_close');
    $save_new = $this->input->post('save_new');
    $update = $this->input->post('update');
    $remove = $this->input->post('remove');
    $print_preview = $this->input->post('print_preview');
    $update_print = $this->input->post('update_print');
    $print_preview_new = $this->input->post('print_preview_new');
    /*     Spplimentary Estimate Buttons     */ 

    $supEst_update = $this->input->post('supEst_update');
    $supEst_update_print = $this->input->post('supEst_update_print');
    $supEst_print_preview_new = $this->input->post('supEst_print_preview_new');
    $supEst_remove = $this->input->post('supEst_remove');

    // if($_SESSION['session_user_data']['userName']!="admin"){
      // $data = print_r($this->input->post(), true);
      // echo '<pre>';
      // echo $data;
      // echo '</pre>';
      // exit();
    // }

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
    }elseif (!empty($print_preview_new) && $print_preview_new == 'print_preview_new') {
      //   exit('jghj');
      if ($this->printper[0]->joborder == 1) {} else {$this->permissionError();return false;}

      $this->print_form(3);
      //exit('jghj');
    }elseif (!empty($supEst_update) && $supEst_update == 'supEst_update') {
      //   exit('jghj');
      if ($this->editper[0]->joborder == 1) {} else {$this->permissionError();return false;}

      $this->updateData2();
      //exit('jghj');
    }elseif (!empty($supEst_update_print) && $supEst_update_print == 'supEst_update_print') {
      //   exit('jghj');
      if ($this->editper[0]->joborder == 1) {} else {$this->permissionError();return false;}
      if ($this->printper[0]->joborder == 1) {} else {$this->permissionError();return false;}

      $this->print_form2(2);
      //exit('jghj');
    }elseif (!empty($supEst_print_preview_new) && $supEst_print_preview_new == 'supEst_print_preview_new') {
      //   exit('jghj');
      if ($this->printper[0]->joborder == 1) {} else {$this->permissionError();return false;}

      $this->print_form2(3);
      //exit('jghj');
    } else {
      //            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
      // $this->transferPrDataTo_Po();
    }
  }


  public function print_form($type){
    if($type==1){
      if ($this->validate_form('insert')) {
        $result = $this->Job_order_model->insertData();
        if ($result) {
          $id =   $this->Job_order_model->getSavedAutoIncrement();
          redirect("customer_controll/job_order_controll/printView/".$id);
        }
      }
    }
    if($type==2){
      if ($this->validate_form('edit')) {
        $result = $this->Job_order_model->updateData();
        if ($result) {
          $id =   $this->Job_order_model->getSavedAutoIncrement();
          redirect("customer_controll/job_order_controll/printView/".$id);
        }
      }
    }
    if($type==3){
      if ($this->validate_form('edit')) {
        $id =   $this->Job_order_model->getSavedAutoIncrement();
        redirect("customer_controll/job_order_controll/printView/".$id);
      }
    }

  }

  public function print_form2($type){
    // if($type==1){
    //   if ($this->validate_form('insert')) {
    //     $result = $this->Job_order_model->insertData();
    //     if ($result) {
    //       $id =   $this->Job_order_model->getSavedAutoIncrement();
    //       redirect("customer_controll/job_order_controll/printView/".$id);
    //     }
    //   }
    // }
    if($type==2){
      if ($this->validate_form('edit')) {
        $this->load->model('Supplementary_estimate_model');
        $result = $this->Supplementary_estimate_model->updateData();
        if ($result) {
          // $id =   $this->Job_order_model->getSavedAutoIncrement();
          $id = $this->input->post('id');
          redirect("customer_controll/job_order_controll/printView2/".$id);
        }
      }
    }
    if($type==3){
      if ($this->validate_form('edit')) {
        // $id =   $this->Job_order_model->getSavedAutoIncrement();
        $id = $this->input->post('id');
        redirect("customer_controll/job_order_controll/printView2/".$id);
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
      $result = $this->Job_order_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        //                $this->index();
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
      $result = $this->Job_order_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        //                $this->LoadCustomerView();
        $this->index();
        //                redirect(base_url('Customer_center_con'));
        //                redirect(base_url('Invoice_control/LoadAddNewAccountView'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        //                $this->LoadCustomerView();
        //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
        $this->index();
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
    if ($this->Job_order_model->is_loaded($serial)) {
      $this->session->set_flashdata("error_msg", "Sorry you can\'t update this job order. It alredy loaded");
      $this->selectUpdate($id);
      return false;
    }
    //          echo '<pre>';          print_r($_POST); exit('SDF');
    if ($this->validate_form('edit')) {

      $result = $this->Job_order_model->updateData();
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


  public function updateData2()
  {
    $id = $this->input->post('id');

    if ($this->validate_form('edit')) {
      $this->load->model('Supplementary_estimate_model');
      $result = $this->Supplementary_estimate_model->updateData();
      if ($result) {

        $this->session->set_flashdata("success_msg", "Update successfully!.");
        redirect(base_url('Customer_center_con'));
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
        redirect(base_url('Customer_center_con/Supplementary_estimate_controll/selectUpdate/'.$id.''));
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      redirect(base_url('Customer_center_con/Supplementary_estimate_controll/selectUpdate/'.$id.''));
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
    $result = $this->Job_order_model->deleteData($id);
    $this->session->set_flashdata("success_msg", "Deleted successfully!.");
    redirect(base_url('Customer_center_con'));
    //             }else{$this->permissionError(); }
  }

  public function selectUpdate($id) {
    if ($this->viewper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    $data['unitList'] = $this->Job_order_model->loadUnitList2();
    $data['get_invoice1_header'] = $this->Job_order_model->GetselectUpdateSave1($id);
    $data['get_invoice2_mid'] = $this->Job_order_model->GetselectUpdateSave2($id);
    $data['get_invoice3_table'] = $this->Job_order_model->GetselectUpdateSave3($id);
    $data['get_invoice4_footer'] = $this->Job_order_model->GetselectUpdateSave4($id);
    $data['is_loaded'] = $this->Job_order_model->is_loaded($data['get_invoice1_header'][0]->serialNo);

    //     echo '<pre>'; print_r($data['get_invoice4_footer']);exit();
    $this->load->model('User_Permission_model');

    // $data['itemCmbData'] = $this->Job_order_model->loadAllItemCodeCmb();
    if($this->pref_item_advance_search==1){
      $data['itemCmbData'] = '';
    }else{
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
    }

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
    // $data['customerList'] = $this->Job_order_model->loadAllCustomer();
    $data['customerList'] = $this->Job_order_model->loadCustomer();
    $data['jobNo'] = $this->Job_order_model->loadJobNo();
    // $data['siteList'] = $this->Job_order_model->loadSite();
    $data['siteList'] = $this->Invoice_model->loadSite();
    // $data['classList'] = $this->Job_order_model->loadClass();
    $data['classList'] = $this->Invoice_model->loadClass();

    $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();


    // $data = print_r($data, true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';
    // exit();


    $this->load->view('template/header', $data);
    $this->load->view('template/styles');
    $this->load->view('template/navigation');
    $this->load->view('Customer/Customer_create_pop_up_model');
    $this->load->view('Customer/JobOrder/Job_order_Update');
    $this->load->view('template/footer');
  }

  // ============================ supplementry Estimate save function created by udesh =====================//
  
  // ======================================================================================================//

  function index() {
    if ($this->saveper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    $this->load->model('User_Permission_model');
    //$data['currency'] = $this->Customer_List_Model->loadCurrency();

    // $data['itemCmbData'] = $this->Job_order_model->loadItemCodeCmb();
    if($this->pref_item_advance_search==1){
      $data['itemCmbData'] = '';
    }else{
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
    }

    $data['to'] = $this->to;
    //        echo $this->to;        exit('sdfsd');
    $data['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
    $userName = $_SESSION['session_user_data']['userName'];
    $formName = 'invoice';
    $data['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
    $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
    $data['unitList'] = $this->Job_order_model->loadUnitList2();
    $this->load->model('Preference_model');
    $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("jobor");
    //        echo '<pre>'; print_r($data);exit();
    //$data['serialNo'] = $this->Job_order_model->GenarateSerialNo();
    $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Job Order");


    $data['tx__vat'] = $this->Job_order_model->load_tax_Vat();
    $data['orderBy'] = $this->Job_order_model->loadOrderBy();
    $data['shipVia'] = $this->Job_order_model->loadShipVia();
    $data['terms'] = $this->Job_order_model->loadTerms();
    $data['cheakBy'] = $this->Job_order_model->loadCheakBy();
    $data['byer'] = $this->Job_order_model->loadByer();
    //        echo '<pre>'; print_r($data);exit();
    $data['customerList'] = $this->Job_order_model->loadCustomer();
    //        echo '<pre>';
    //        print_r($data);
    //        exit();
    $data['jobNo'] = $this->Job_order_model->loadJobNo();
    // $data['siteList'] = $this->Job_order_model->loadSite();
    $data['siteList'] = $this->Invoice_model->loadSite();
    // $data['classList'] = $this->Job_order_model->loadClass();
    $data['classList'] = $this->Invoice_model->loadClass();
    $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('template/styles');
    $this->load->view('Customer/Customer_create_pop_up_model');
    $this->load->view('Customer/JobOrder/Job_order_Add');
    $this->load->view('template/footer');
  }

  public function insert_ImportExcelData() {

    if ($this->saveper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    if ($this->validate_form('insert_excell')) {
      //            echo '<pre>';
      //            echo 'sdfsdfgopIuherk,wwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwb';
      //            exit();
      $result = $this->Job_order_model->insert_ImportExcelData();
      //            echo '<pre>';
      //            echo 'asfalkshfwe98ygfsadio';
      //            print_r($result);
      if ($result) {

        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        redirect(base_url('Invoice_control/loadAddExcel_File'));
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        $this->loadAddExcel_File();
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->loadAddExcel_File();
    }
  }

  public function insertData() {
    if ($this->saveper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    //        $item = $this->input->post('itemCode_se0');
    //          echo '<pre>'; echo $item; exit('SDF');
    if ($this->validate_form('insert')) {

      $result = $this->Job_order_model->insertData();
      if ($result) {

        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        redirect(base_url('Customer_center_con'));
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        $this->LoadAddInvoicetView();
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadAddInvoicetView();
    }
  }

  public function getItemComboWithSpace() {
    $this->load->model('Item_List_Model');
    $this->Item_List_Model->getBillItemComboWithSpace();
    //        $this->Purches_requsisition_Model->getItemComboWithSpace();
  }

  public function getRate() {
    $this->Job_order_model->getRate();
  }

  public function getOnHand() {
    $this->Job_order_model->getOnHand();
  }

  public function saveTermsPopup() {
    $this->Purches_requsisition_Model->saveTermsPopup();
  }

  public function saveOrderByPopup() {
    $this->Purches_requsisition_Model->saveOrderByPopup();
  }

  public function saveShipViaPopup() {
    $this->Purches_requsisition_Model->saveShipViaPopup();
  }

  public function saveByearPopup() {
    $this->Purches_requsisition_Model->saveByearPopup();
  }

  public function saveCheakByPopup() {
    $this->Purches_requsisition_Model->saveCheakByPopup();
  }

  public function saveJobNoPopup() {
    $this->Purches_requsisition_Model->saveJobNoPopup();
  }

  public function savetaxCodePopup() {
    $this->Purches_requsisition_Model->savetaxCodePopup();
  }

  public function getDataTblOtherDetails() {
    $this->Purches_requsisition_Model->getDataTblOtherDetails();
  }

  public function saveSitePopup() {
    $this->Purches_requsisition_Model->saveSitePopup();
  }

  public function saveCustomerPopup() {
    $this->Job_order_model->saveCustomerPopup();
  }

  public function cheakCustomerExistPopup() {
    $this->Job_order_model->cheakCustomerExistPopup();
  }

  public function saveClassPopup() {
    $this->Purches_requsisition_Model->saveClassPopup();
  }

  public function getUserOtherDetails() {
    $this->Job_order_model->getUserOtherDetails();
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

  //By Nushky

  function getJobOrderList() {
    $user = $this->input->post("user");
    //        $this->db->where("cusName",$user);
    $datas["result"] = $this->Job_order_model->getJobOrderList2($user);
    $datas['show'] = "list";
    $this->load->view("job_order_list_for_invoice", $datas);
  }

  function getJobOrderRows() {
    $id = $this->input->post("id");

    //        echo $id;
    //        $this->db->where("cusName",$user);
    $datas["get_invoice3_table"] = $this->Job_order_model->getJobOrder2($id);
    $datas["get_Save1"] = $this->Job_order_model->getJobOrder3($id);
    $datas["get_Save2"] = $this->Job_order_model->getJobOrder4($id);
    $this->load->model('Preference_model');
    $datas['cusHList'] = $this->Preference_model->getPrefHeaderForm("invoice");
    $datas["get_invoice2_mid"] = $datas["get_Save2"];
    $datas["get_invoice4_footer"] = $this->Job_order_model->getJobOrder5($id);
    $datas['itemCmbData'] = $this->Job_order_model->loadItemCodeCmb();
    $datas['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
    $datas['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
    $datas['unitList'] = $this->Job_order_model->loadUnitList2();
    //        $datas['serialNo'] = $this->Invoice_model->GenarateSerialNo();
    $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Invoice");
    $datas['tx__vat'] = $this->Job_order_model->load_tax_Vat();
    $datas['orderBy'] = $this->Job_order_model->loadOrderBy();
    $datas['shipVia'] = $this->Job_order_model->loadShipVia();
    $datas['terms'] = $this->Job_order_model->loadTerms();
    $datas['cheakBy'] = $this->Job_order_model->loadCheakBy();
    $datas['byer'] = $this->Job_order_model->loadByer();
    $datas['customerList'] = $this->Job_order_model->loadCustomer();
    $datas['jobNo'] = $this->Job_order_model->loadJobNo();
    // $datas['siteList'] = $this->Job_order_model->loadSite();
    $data['siteList'] = $this->Invoice_model->loadSite();
    // $datas['classList'] = $this->Job_order_model->loadClass();
    $data['classList'] = $this->Invoice_model->loadClass();

    $datas['priceLevel'] = $this->Invoice_model->loadPriceLevel();

    //        $dataArr =array();
    //        for ($i=0; $i < count($datas["get_invoice3_table"]); $i++){
    //
    //            array_push($dataArr,$this->Item_List_Model->getItemOnHand($datas["get_invoice3_table"][$i]->subName2));
    //        }
    //        $datas['onhandNew']= $dataArr;

    $datas['show'] = "header";
    $this->load->view("job_order_list_for_invoice", $datas);


    $datas['show'] = "joborder3";
    $this->load->view("job_order_list_for_invoice", $datas);
  }

  function getJobOrderListCash () {
    $user = $this->input->post("user");
    // $this->db->where("cusName",$user);
    $datas["result"] = $this->Job_order_model->getJobOrderList2($user);
    $datas['show'] = "list";
    $this->load->view("job_order_list_for_cash", $datas);
  }

  function getJobOrderRows2() {
    $id = $this->input->post("id");
    $datas["get_invoice3_table"] = $this->Job_order_model->getJobOrder2($id);
    $datas["get_Save1"] = $this->Job_order_model->getJobOrder3($id);
    $datas["get_Save2"] = $this->Job_order_model->getJobOrder4($id);
    $this->load->model('Preference_model');
    $datas['cusHList'] = $this->Preference_model->getPrefHeaderForm("invoice");
    $datas["get_invoice2_mid"] = $datas["get_Save2"];
    $datas["get_invoice4_footer"] = $this->Job_order_model->getJobOrder5($id);
    $datas['itemCmbData'] = $this->Job_order_model->loadItemCodeCmb();
    $datas['accountCmbData'] = $this->Job_order_model->loadAccountCmb();
    $datas['tx_nbt'] = $this->Job_order_model->load_tax_Nbt();
    $datas['unitList'] = $this->Job_order_model->loadUnitList2();
    $datas['priceLevel'] = $this->Invoice_model->loadPriceLevel();
    $this->load->model('Preference_model');
    $this->load->model('Invoice_model');
    $this->load->model('User_Permission_model');
    $this->load->model('Form_serial_model');
    $this->load->model('Write_cheques_model');
    $datas['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
    $datas['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
    $userName = $_SESSION['session_user_data']['userName'];
    $formName = 'invoice';
    $datas['cusHList'] = $this->Preference_model->getPrefHeaderForm("cinvoice");
    $datas['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
    $datas['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
    //$data['serialNo'] = $this->Cash_invoice_model->GenarateSerialNo();
    $datas['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Cinvoice");
    $datas['tx__vat'] = $this->Job_order_model->load_tax_Vat();
    $datas['orderBy'] = $this->Job_order_model->loadOrderBy();
    $datas['shipVia'] = $this->Job_order_model->loadShipVia();
    $datas['terms'] = $this->Job_order_model->loadTerms();
    $datas['cheakBy'] = $this->Job_order_model->loadCheakBy();
    $datas['byer'] = $this->Job_order_model->loadByer();
    $datas['customerList'] = $this->Job_order_model->loadCustomer();
    $datas['jobNo'] = $this->Job_order_model->loadJobNo();
    // $datas['siteList'] = $this->Job_order_model->loadSite();
    $datas['siteList'] = $this->Invoice_model->loadSite();
    // $datas['classList'] = $this->Job_order_model->loadClass();
    $datas['classList'] = $this->Invoice_model->loadClass();

    // $data = print_r($datas, true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';
    // exit();

    $datas['show'] = "header";
    $this->load->view("job_order_list_for_cash", $datas);
    $datas['show'] = "joborder3";
    $this->load->view("job_order_list_for_cash", $datas);
  }

  //nilmini---------------------------------------------------
  public function postSavePrintDataToPrintView() {


    if ($this->printper[0]->joborder == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    if ($this->validate_form('insert')) {
      $result = $this->Job_order_model->insertData();
      // $result = true;
      //           echo '<pre>';echo $result;exit();
      if ($result) {

        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        // $this->session->set_flashdata("success_msg", "Submitted successfully!.");


        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
          $status = '';
        } else {
          $status = $this->input->post('status');
        }
        if (isset($close) == 'chk') {
          $closed = 1;
        } else {
          $closed = 0;
        }
        $data['res1'] = array(
          'serialNo' => $this->input->post('serialno'),
          'cusName' => $this->input->post('venName'),
          'Address' => $this->input->post('address'),
          'date' => $this->input->post('date'),
          'status' => $status,
          'close' => $close,
          'username' => $_SESSION['session_user_data']['userName'],
          'datetime' => date('Y-m-d'),
          'crate' => $this->input->post('rate'),
          'memo' => $this->input->post('memo'),
          'up_date' => date("Y-m-d h:i:s"),
          'class' => $this->input->post('class'),
          'cancellingStatus' => $closed,);




          $AccountName = $this->input->post('cmbAccount');
          $frmName = '';
          $format = $this->input->post('format');
          if ($format == 'estimate') {
            $frmName = 'estimate';
          } elseif ($format == 'profoma_invoice') {
            $frmName = 'Profoma Invoice';
          } elseif ($format == 'Invoice') {
            $frmName = 'Invoice';
          } elseif ($format == 'cash_invoice') {
            $frmName = 'Cash Invoice';
            $AccountName = $this->input->post('dipositTo');
          } elseif ($format == 'svat_invoice') {
            $frmName = 'Svat Invoice';
          } elseif ($format == 'sales_return') {
            $frmName = 'Sales Return';
          } elseif ($format == 'job_order') {
            $frmName = 'Job order';
          } else {
            $frmName = 'Dispatch Note';
          }

          $dueDT = $this->input->post('duedate');
          $expectedDT = $this->input->post('expectdate');
          //        $expectedDate =
          $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
          $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
          $data['res2'] = array(
            'dueDT' => $dueDate,
            'expectedDate' => $expectedDate,
            //'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
            'cmbAccount' => $this->input->post('cmbAccount'),
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
          );



          //  $count=$this->input->post('itemCode_se' . $i);
          $numRow = $this->input->post('rowCount');
          //exit($numRow );
          for ($i = 0; $i < ($numRow); $i++) {
            $count = $this->input->post('itemCode_se' . $i);
            if ($this->input->post('itemCode_se' . $i) != '') {

              $data['res3'][$i] = array(
                '0_item_code' => $this->input->post('itemCode_se' . $i),
                '1_des' => $this->input->post('desc_td' . $i),
                '2_qty' => $this->input->post('qty_txt' . $i),
                '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),
                '13_class' => $this->input->post('class_se' . $i),
                //                '14_tot_amo'
                '15_unit' => $this->input->post('unit_se' . $i),
                '16_site' => $this->input->post('site_se' . $i),
                //'item' => $item,
                //                'pass_po_no'
                'type' => $this->input->post('itm_type_txt' . $i),
                //  'item' => $item,
                //                'pass_po_no'
                'type' => $this->input->post('itm_type_txt' . $i),
              );
            } else {
              continue;
            }


            $tot = str_replace(',', '', $this->input->post('totAmount'));
            $sub = str_replace(',', '', $this->input->post('subTot'));

            $nbt = $sub - $tot;
            $fultot = str_replace(',', '', $this->input->post('txtTot'));
            $vat = $fultot - $sub;

            $data['res4'] = array(
              //'id' => $this->lastInsertID_,
              'txtTot' => (float) str_replace(',', '', $this->input->post('txtTot')),
              'serialNo' => $this->input->post('serialno'),
              'qty' => $this->input->post('qty'),
              'amount' => (float) str_replace(',', '', $this->input->post('amount')),
              'discount' => (float) str_replace(',', '', $this->input->post('discount')),
              'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
              'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
              'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
              'cmb1' => $this->input->post('vat'),
              'cmb2' => $this->input->post('nbt'),
              'totalAmount1' => (float) str_replace(',', '', $nbt),
              'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
              'totalAmount3' => (float) str_replace(',', '', $vat),
              'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
              //            'footer_txt' => $this->input->post(''),
              'footer_cmb' => $this->input->post('site'),
              'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
              //--------------------
            );
          }


          //
          //        $tp = $this->input->post('venName');
          //        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);
          $data['header'] = $this->Job_order_model->getHeaderData();


          $this->load->view("Customer/JobOrder/job_order_print", $data);
        } else {
          $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
          $this->index();
          //                   redirect(base_url('Invoice_control/LoadAddInvoicetView'));
        }
      } else {
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        //              $this->LoadAddInvoicetView();
        $this->index();
      }
    }

    //-------------------------------------------------------------------
    public function postUpdatePrintDataToPrintView() {

      if ($this->printper[0]->joborder == 1) {

      } else {
        $this->permissionError();
        return false;
      }
      // exit('hfgh');
      // exit('zxczxxxxxxxxxxxxxxx');
      $state = $this->input->post('status');
      $close = $this->input->post('Close');
      if ($state = '' || 'Add New') {
        $status = '';
      } else {
        $status = $this->input->post('status');
      }
      if (isset($close) == 'chk') {
        $closed = 1;
      } else {
        $closed = 0;
      }
      $data['res1'] = array(
        'id' => $this->input->post('id'),
        'duedate' => $this->input->post('duedate'),
        'expectdate' => $this->input->post('expectdate'),
        'state' => $this->input->post('status'),
        'close' => $this->input->post('close'),
        //$this->input->post('Close'),
        'serialNo' => $this->input->post('serialno'),
        'cusName' => $this->input->post('venName'),
        'Address' => $this->input->post('address'),
        'date' => $this->input->post('date'),
        'status' => $status,
        'close' => $close,
        'username' => $_SESSION['session_user_data']['userName'],
        'datetime' => date('Y-m-d'),
        'crate' => $this->input->post('rate'),
        'memo' => $this->input->post('memo'),
        'up_date' => date("Y-m-d h:i:s"),
        'class' => $this->input->post('class'),
        'cancellingStatus' => $closed,);





        $AccountName = $this->input->post('cmbAccount');
        $frmName = '';
        $format = $this->input->post('format');
        if ($format == 'estimate') {
          $frmName = 'estimate';
        } elseif ($format == 'profoma_invoice') {
          $frmName = 'Profoma Invoice';
        } elseif ($format == 'Invoice') {
          $frmName = 'Invoice';
        } elseif ($format == 'cash_invoice') {
          $frmName = 'Cash Invoice';
          $AccountName = $this->input->post('dipositTo');
        } elseif ($format == 'svat_invoice') {
          $frmName = 'Svat Invoice';
        } elseif ($format == 'sales_return') {
          $frmName = 'Sales Return';
        } elseif ($format == 'job_order') {
          $frmName = 'Job order';
        } else {
          $frmName = 'Dispatch Note';
        }

        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
        //        $expectedDate =
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        $data['res2'] = array(
          'dueDT' => $dueDate,
          'expectedDate' => $expectedDate,
          //'id' => $this->lastInsertID_,
          'cmbAccount' => $this->input->post('cmbAccount'),
          'serialNo' => $this->input->post('serialno'),
          'attent' => $this->input->post('attent'),
          'deliver_to' => $this->input->post('deliverTo'),
          'job_order_no' => $this->input->post('jobOrderNo'),
          'FOB' => $this->input->post('fob'),
          'order_by' => $this->input->post('orderBy'),
          'checked_by' => $this->input->post('chackedBy'),
          'buyer' => $this->input->post('byer'),
          'terms' => $this->input->post('terms'),
          'job_no' => $this->input->post('jobNo'),
          'ship_via' => $this->input->post('shipVia'),
          'po_no' => $this->input->post('pono'),
          'other1' => $this->input->post('other1'),
          'other2' => $this->input->post('other2'),
          'other3' => $this->input->post('other3'),
          'carancy' => $this->input->post('currency'),
          'rate' => (float) str_replace(',', '', $this->input->post('rate')),
          'del_destination' => $this->input->post('deliverDestination'),
          'rowCount' => $this->input->post('rowCount'),
        );



        //  $count=$this->input->post('itemCode_se' . $i);
        $numRow = $this->input->post('rowCount');
        //exit($numRow );
        //$data['rowCount']=>$this->input->post('rowCount');
        for ($i = 0; $i < ($numRow); $i++) {
          $count = $this->input->post('itemCode_se' . $i);
          //            if ($this->input->post('itemCode_se' . $i) != '') {
          $data['res3'][$i] = array(
            'up' => $this->input->post('up' . $i),
            '0_item_code' => $this->input->post('itemCode_se' . $i),
            '1_des' => $this->input->post('desc_td' . $i),
            '2_qty' => (int) $this->input->post('qty_txt' . $i),
            '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
            '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
            '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
            '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
            '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),
            '13_class' => $this->input->post('class_se' . $i),
            //                '14_tot_amo'
            '15_unit' => $this->input->post('unit_se' . $i),
            '16_site' => $this->input->post('site_se' . $i),
            //'item' => $item,
            //                'pass_po_no'
            'type' => $this->input->post('itm_type_txt' . $i),
            //  'item' => $item,
            //                'pass_po_no'
            'type' => $this->input->post('itm_type_txt' . $i),
          );
          //            }
          //            else {
          //                continue;
          //            }
          $tot = str_replace(',', '', $this->input->post('totAmount'));
          $sub = str_replace(',', '', $this->input->post('subTot'));

          $nbt = $sub - $tot;
          $fultot = str_replace(',', '', $this->input->post('txtTot'));
          $vat = $fultot - $sub;

          $data['res4'] = array(
            //'id' => $this->lastInsertID_,
            'txtTot' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'serialNo' => $this->input->post('serialno'),
            'qty' => (int) $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (float) str_replace(',', '', $nbt),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $vat),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
            //            'footer_txt' => $this->input->post(''),
            'footer_cmb' => $this->input->post('site'),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
            //----------------------
            //             'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            //            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
            //            'footer_cmb' => $this->input->post('site'),
            //----------------
          );
        }

        //              echo '<pre>';
        //                print_r($data);
        //                exit('ddrt');
        //         $tp = $this->input->post('venName');
        //        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);
        $data['header'] = $this->Job_order_model->getHeaderData();

        //------------------------------------------------get telephone no-------------
        //        $tp = $this->input->post('venName');
        //        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);

        $this->load->view('Customer/JobOrder/joborder_print_update', $data);
      }

      public function printView($id){

        if ($this->printper[0]->joborder == 1) { } else {  $this->permissionError();   return false; }
        $data['header'] = $this->Job_order_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Job_order_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Job_order_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Job_order_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        //$data['loading_data'] = $this->Job_order_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Estimate Print";

    //     echo '<pre>';
    // print_r($data);
    // echo '</pre>';
    // die();

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/job_order_print');
        $this->load->view('PrintFormats/footer');
      }

      public function printView2($id){
        if ($this->printper[0]->joborder == 1) { } else {  $this->permissionError();   return false; }
        $this->load->model('Supplementary_estimate_model');
        $data['header'] = $this->Supplementary_estimate_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Supplementary_estimate_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Supplementary_estimate_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Supplementary_estimate_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        //$data['loading_data'] = $this->Job_order_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Estimate Print";

    //     echo '<pre>';
    // print_r($data);
    // echo '</pre>';
    // die();

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        // $this->load->view('PrintFormats/templates/job_order_print');
        $this->load->view('PrintFormats/templates/sup_job_order_print_auto_miraj');
        $this->load->view('PrintFormats/footer');
      }

      // get vehicle other details function created by Udesh
      function getVehicleOtherDetails()
    {
        $this->Job_order_model->getVehicleOtherDetails();
    }

      public function loadLastServiceDate()
      {
        $vehicleNo = $this->input->post('vehicleNo');
        $res =  $this->Job_order_model->loadLastServiceDate($vehicleNo);
        echo json_encode($res);
      }
    
    }
