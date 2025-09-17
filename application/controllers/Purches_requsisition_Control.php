<?php

defined('BASEPATH') OR exit('No direct script access allowed!');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Purches_requsisition_Control extends MY_Controller {

    public $to1;

    public function __construct() {
        parent::__construct();
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Customer_List_Model');
        $this->load->model('Preference_model');
//        $this->load->model('Customer_List_Model');
        // $this->load->model('Purchase_order_model');
          $this->load->model('Grn_model');
        $this->to1 = date('Y-m-d');
    }

    public function index() {

         $this->load->model('Suppliear_model');
        //$data['classList']=  $this->Purches_requsisition_Model->loadClass();
        $data['first_menu'] = 'master_table';
        $data['second_menu'] = 'Suppliear';
        if($this->viewper[0]->purchasereq==1){$data['loadPr'] = $this->Purches_requsisition_Model->loadPrAll();}
        if($this->viewper[0]->grnreturn==1){$data['loadGrnReturn'] = $this->Suppliear_model->loadGrnReturn_All();}
        $data['loadGrn'] = $this->Suppliear_model->loadGrn_All();
        if($this->viewper[0]->bill==1){$data['loadBill'] = $this->Suppliear_model->loadBill_All();}
        if($this->viewper[0]->purchaseordervender==1){$data['loadPurchaseOrder'] = $this->Suppliear_model->loadPurchaseOrder_All();}
        if($this->viewper[0]->issuenote==1){$data['loadIssueNote'] = $this->Suppliear_model->loadIssueNote_All();}
        if($this->viewper[0]->paybill==1){$data['loadpayBill'] = $this->Suppliear_model->loadPayBill_All();}
//        echo '<pre>';print_r($data);exit();
//                print_r($data);exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Suppliear_View');
        $this->load->view('template/footer');

    }

//    public function submitForm() {
//        $submit = $this->input->post('submit');
//        $update = $this->input->post('update');
////        $remove = $this->input->post('remove');
//        $print = $this->input->post('print');
//        if (!empty($submit) && $submit == 'submit') {
//            $this->insertData();
//        } elseif (!empty($update) && $update == 'update') {
////            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
//            $this->updateData();
//        } elseif (!empty($remove) && $remove == 'remove') {
//            $this->removeData();
//        }
//        elseif (!empty($print) && $print == 'print') {
//            $this->printDetails();
//        }
//    }

    public function submitForm() {
            $save_close = $this->input->post('save_close');
            $save_new = $this->input->post('save_new');
            $update = $this->input->post('update');
            $remove = $this->input->post('remove');
            $print_preview= $this->input->post('print_preview');
            $update_print= $this->input->post('update_print');
            $update_printview = $this->input->post('update_printview');
//        $save_print = $this->input->post('save_and_print');
//        echo$save_print;




        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if (!empty($save_close) && $save_close == 'sv_c') {
            if($this->saveper[0]->purchasereq==1){
            $this->SC_insertData();
            }else{$this->permissionError(); }
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if($this->saveper[0]->purchasereq==1){
            $this->SN_insertData();
            }else{$this->permissionError(); }
        } elseif (!empty($update) && $update == 'update') {
            if($this->editper[0]->purchasereq==1){
            $this->updateData();
             }else{$this->permissionError(); }
        } elseif (!empty($remove) && $remove == 'remove') {
           if($this->deleteper[0]->purchasereq==1){
            $this->removeData();
             }else{$this->permissionError(); }
        }
        elseif (!empty($print_preview) && $print_preview == 'print_preview') {

            if($this->saveper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}
            if($this->printper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}
            //echo 'sfsdfsf';
            $this->print_form(1);

        }
        elseif (!empty($update_print) && $update_print == 'update_print') {

            if($this->saveper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}
            if($this->printper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}
              //echo 'sfsdfsf';
               $this->print_form(2);

        }
        elseif (!empty($update_printview) && $update_printview == 'update_printview') {


            if($this->editper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}
            if($this->printper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}
            //echo 'sfsdfsf';
            $this->print_form(3);

        }
        else {
            if($this->saveper[0]->purchasereq==1){
//            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
            $this->transferPrDataTo_Po();
            }else{$this->permissionError(); }
        }
    }

    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Purches_requsisition_Model->insertData();
                if ($result) {
                    $id =   $this->Purches_requsisition_Model->getSavedAutoIncrement();
                    redirect("Purches_requsisition_Control/printView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Purches_requsisition_Model->updateData();
                if ($result) {
                    $id =   $this->Purches_requsisition_Model->getSavedAutoIncrement();
                    redirect("Purches_requsisition_Control/printView/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                    $id =   $this->Purches_requsisition_Model->getSavedAutoIncrement();
                    redirect("Purches_requsisition_Control/printView/".$id);
            }
        }

    }

    public function Delete($id){
        if($this->deleteper[0]->purchasereq==1){
            $result = $this->Purches_requsisition_Model->deleteData($id);
       $this->session->set_flashdata("success_msg", "Deleted successfully!.");
            redirect(base_url('Vendor_center_con'));

             }else{$this->permissionError(); }

    }
    public function printDetails() {
//        echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
        $this->load->view('Suppliers/print_view_PR');
    }

    public function get_id_forSerial($serial){
        $id = $this->Purches_requsisition_Model->getId($serial);
       // exit($id);
        $this->selectUpdate($id);
    }

    public function selectUpdate($id) {
    if($this->viewper[0]->purchasereq==1){

        $data['get_Save1'] = $this->Purches_requsisition_Model->GetselectUpdateSave1($id);
        $data['resultIsTransToPo'] = $this->Purchase_order_model->resultIsTransToPO($id);

        $data['get_Save2'] = $this->Purches_requsisition_Model->GetselectUpdateSave2($id);
        $data['get_Save3'] = $this->Purches_requsisition_Model->GetselectUpdateSave3($id);
        $data['get_Save4'] = $this->Purches_requsisition_Model->GetselectUpdateSave4($id);
        // echo '<pre>'; print_r($data['get_Save3']);exit();
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("prq");
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList2();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('User_Permission_model');

        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }

        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
        $data['Premision'] = $this->User_Permission_model->update_permission($userName, $formName);
//        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['to'] = $this->to1;

//        echo '<pre>'; print_r($data);exit();
        $data['serialNo'] = $this->Purches_requsisition_Model->GenarateSerialNo();
        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
//        $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
//        echo '<pre>'; print_r($data);exit();
        $data['venderList'] = $this->Purches_requsisition_Model->loadAllVender();
        $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
//        echo 'sdfdfsdfsdfsd';
        $this->load->view('Suppliers/Purches_requsisition_Update_Delete');
        $this->load->view('template/footer');



        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();


//        $this->load->view('template/header', $data);
//        $this->load->view('template/navigation');
//        $this->load->view('Suppliers/Purches_requsisition/pr_update');
//        $this->load->view('template/footer');
         }else{$this->permissionError(); }
    }

    public function LoadAddNewAccountView() {
         if($this->saveper[0]->purchasereq==1){
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("prq");
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList2();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('User_Permission_model');
        // $data['itemCmbData'] = '';//$this->Purches_requsisition_Model->loadItemCodeCmb();

        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }

        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['to'] = $this->to1;

        // echo '<pre>'; print_r($data);exit();
        $data['serialNo'] = $this->Purches_requsisition_Model->getPRSerialNo();

        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
        // $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
        // echo '<pre>'; print_r($data);exit();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        // echo "<pre>";
        // print_r($data); exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('template/styles');
        $this->load->view('Suppliers/Purches_requsisition_Add');
        $this->load->view('template/footer');
         }else{$this->permissionError(); }
    }






//    public function insertData() {
////        $item = $this->input->post('itemCode_se0');
////          echo '<pre>'; echo $item; exit('SDF');
//        if ($this->validate_form('insert')) {
//
//            $result = $this->Purches_requsisition_Model->insertData();
//            if ($result) {
//
//                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                redirect(base_url('Purches_requsisition_Control'));
//            } else {
//                //send error message to view
//                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadAddNewAccountView();
//            }
//        } else {
//            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadAddNewAccountView();
//        }
//    }
    public function SC_insertData() {
         if($this->saveper[0]->purchasereq==1){}else{die();}
        if ($this->validate_form('insert')) {
            $result = $this->Purches_requsisition_Model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->index();
                redirect(base_url('Vendor_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadCustomerView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
            redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
        }
    }

    public function SN_insertData() {
        if($this->saveper[0]->purchasereq==1){}else{die();}
        if ($this->validate_form('insert')) {
            $result = $this->Purches_requsisition_Model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->LoadCustomerView();
//                $this->index();
                redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadCustomerView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
            redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
        }
    }

    public function updateData() {
        if($this->editper[0]->purchasereq==1){}else{die();}
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->validate_form('edit')) {

            $result = $this->Purches_requsisition_Model->updateData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Vendor_center_con/#items'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->LoadAddNewAccountView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewAccountView();
        }
    }

    public function getItemComboWithSpace() {
        $this->load->model('Item_List_Model');
        $this->Item_List_Model->getBillItemComboWithSpace();
//        $this->Purches_requsisition_Model->getItemComboWithSpace();
    }

    public function saveTermsPopup() {
        $this->Purches_requsisition_Model->saveTermsPopup();
    }

    public function GetTermsTodue() {
        $this->Purches_requsisition_Model->GetTermsTodue();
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

    public function saveVenderPopup() {
        $this->Purches_requsisition_Model->saveVenderPopup();
    }

    public function saveClassPopup() {
        $this->Purches_requsisition_Model->saveClassPopup();
    }

    function getVenderOtherDetails() {
        $this->Purches_requsisition_Model->getVenderOtherDetails();
    }

    function getSelectedCurrencyToRate() {
        $this->Purches_requsisition_Model->getSelectedCurrencyToRate();
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
//            exit('sdf');
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
            $this->form_validation->set_rules('site', 'Site', 'required|trim');
//            $table=  $this->input->post('my_data_table_3');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
            $this->form_validation->set_rules('site', 'Site', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
//        exit();
    }

    public function transferPrDataTo_Po() {
        if($this->saveper[0]->purchasereq==1){}else{die();}
        $id =  $this->input->post('id');
//        echo $id;
        $data['get_Save1'] = $this->Purches_requsisition_Model->GetselectUpdateSave1($id);
        $data['get_Save2'] = $this->Purches_requsisition_Model->GetselectUpdateSave2($id);
        $data['get_Save3'] = $this->Purches_requsisition_Model->GetselectUpdateSave3($id);
        $data['get_Save4'] = $this->Purches_requsisition_Model->GetselectUpdateSave4($id);


        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadItemCodeCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
        $data['Premision'] = $this->User_Permission_model->update_permission($userName, $formName);
//        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['to'] = $this->to1;

//        echo '<pre>'; print_r($data);exit();
        $data['serialNo'] =$this->Purchase_order_model->GenarateSerialNo();
//        echo '<pre>'; print_r($data['serialNo']);exit();
//        $data['serialNo'] = $this->Purches_requsisition_Model->GenarateSerialNo();
        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
//        $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
//        echo '<pre>'; print_r($data);exit();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();


        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/purchase_order/Purchase_order_TransferPR_to_Po');
        $this->load->view('template/footer');
    }


    //----------------------------------------------------
     //nilmini................................................
      public function postSavePrintDataToPrintView() {
//          echo"vdfg";
                 // if($this->saveper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}

        if ($this->validate_form('insert')) {
           $result = $this->Purches_requsisition_Model->insertData();


            if ($result) {
                //save1........................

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
                $serial =   $this->Purches_requsisition_Model->getSerialNoNew();
                $data['res1'] = array(

                    'serialNo' => $serial,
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
                    'class' => $this->input->post('class'));
                   // 'cancellingStatus' => $closed,);

        //...........................save2
         $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        $data['res2']= array(
            'dueDT'=> $this->input->post('duedate'),
            'expectedDate'=>$this->input->post('expectdate'),
            'rowCount'=>$this->input->post('rowCount'),
          //  'id' => $this->lastInsertID_,
            'serialNo' => $serial,
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'expected' => $expectedDate,
            'due_date' => $dueDate,
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' =>(float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc'=>  $this->input->post('cmbAccount'),
        );

        //save3..........................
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
                           // 'type' => $this->input->post('itm_type_txt' . $i),
                        );
                    } else {
                        continue;
                    }

        }
        //save4............................................

         $data['res4'] = array(
            //'id' => $this->lastInsertID_,
            'serialNo' => $serial,
            'qty' => (float) $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'footer_cmb' => $this->input->post('site'),
            'NBT_Tot' => $this->input->post('nbtTotal'),
        );
         //.....................................................
            //  $this->session->set_userdata('purchase_order', $data);

           $data['header'] = $this->Purches_requsisition_Model->getHeaderData();
           $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));

                //if click save and print then save values and then print details

                if($this->saveper[0]->purchasereq==1){}else{die();}
                if ($this->validate_form('insert')) {
                    //$result = $this->Purches_requsisition_Model->insertData();

                    if (TRUE) {

                        $this->load->view("Suppliers/PR_print",$data);

                    } else {
                        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                        redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
                    }
                } else {
                    $this->session->set_flashdata("error_msg", "Form submission error!.");
                    redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
                }

            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadAddNewAccountView();
                redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadAddNewAccountView();
            redirect(base_url('Purches_requsisition_Control/LoadAddNewAccountView'));
        }
    }


  //update data...........................
    public function postUpdateDataToPrintView() {


        $data['res1'] = array(
            'state'=>$this->input->post('status'),
             'id'=> $this->input->post('id'),
            'serialNo' => $this->input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $this->input->post('status'),
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
        );
        //............................

        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        $data['res2'] = array(
            'rowCount'=>$this->input->post('rowCount'),
//            'id' => $this->lastInsertID_,
            'expectdate'=> $this->input->post('expectdate'),
            'duedate'=>$this->input->post('duedate'),
           'serialNo' => $this->input->post('serialno'),
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'expected' => $expectedDate,
            'due_date' => $dueDate,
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
             'acc'=>  $this->input->post('cmbAccount'),
        );
        //..........................................
    $numRow = $this->input->post('rowCount');
     //exit($numRow );
        //$data['rowCount']=>$this->input->post('rowCount');
        for ($i = 0; $i <$numRow+2; $i++) {
            $count = $this->input->post('itemCode_se' . $i);
          //  if ($this->input->post('itemCode_se' . $i) != '') {

                    $data['res3'][$i] = array(
                       // 'rowCount'=>$this->input->post('rowCount'),
                        'up'=> $this->input->post('up'. $i),
                      //  'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $this->input->post('itemCode_se' . $i),
                        '1_des' => $this->input->post('desc_td'.$i),
                        '2_qty' => (int)$this->input->post('qty_txt'.$i),
                        '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt'.$i)),
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt'.$i)),
                        '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt'.$i)),
                        '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td'.$i)),
                        '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td'.$i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        //'item' => $item,
                        'type' => $this->input->post('itm_type_txt' . $i),
                    );

                   }
//            else {
//                continue;
//            }


      //  }
        //...................................


        $data['res4']= array(
//            'id' => $this->id,
            'serialNo' => $this->input->post('serialno'),
            'qty' => $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'footer_cmb' => $this->input->post('site'),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => $this->input->post('nbtTotal'),

        );
//        echo '<pre>'; print_r($data);    exit();
       // }
//                    echo'<pre>';
//                    print_r($data);
//                    exit();

      //  $this->session->set_userdata('Purchase_order_update', $data);

           $data['header'] = $this->Purches_requsisition_Model->getHeaderData();
            $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));

        if($this->editper[0]->purchasereq==1){}else{die();}

        if ($this->validate_form('edit')) {

            $result = $this->Purches_requsisition_Model->updateData();
            if ($result) {

                $this->load->view('Suppliers/PR_update_print', $data);
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->LoadAddNewAccountView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewAccountView();
        }

    }
    public function postUpdateDataToPrintPreView() {


    $data['res1'] = array(
        'state'=>$this->input->post('status'),
        'id'=> $this->input->post('id'),
        'serialNo' => $this->input->post('serialno'),
        'cusName' => $this->input->post('venName'),
        'Address' => $this->input->post('address'),
        'date' => $this->input->post('date'),
        'status' => $this->input->post('status'),
        'crate' => $this->input->post('rate'),
        'memo' => $this->input->post('memo'),
        'up_user' => $_SESSION['session_user_data']['userName'],
        'up_date' => date('Y-m-d H:i:s'),
        'class' => $this->input->post('class'),
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
    );
    //............................

    $dueDT = $this->input->post('duedate');
    $expectedDT = $this->input->post('expectdate');
    $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
    $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
    $data['res2'] = array(
        'rowCount'=>$this->input->post('rowCount'),
//            'id' => $this->lastInsertID_,
        'expectdate'=> $this->input->post('expectdate'),
        'duedate'=>$this->input->post('duedate'),
        'serialNo' => $this->input->post('serialno'),
        'attent' => $this->input->post('attent'),
        'deliver_to' => $this->input->post('deliverTo'),
        'job_order_no' => $this->input->post('jobOrderNo'),
        'FOB' => $this->input->post('fob'),
        'order_by' => $this->input->post('orderBy'),
        'checked_by' => $this->input->post('chackedBy'),
        'buyer' => $this->input->post('byer'),
        'expected' => $expectedDate,
        'due_date' => $dueDate,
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
        'acc'=>  $this->input->post('cmbAccount'),
    );
    //..........................................
    $numRow = $this->input->post('rowCount');
    //exit($numRow );
    //$data['rowCount']=>$this->input->post('rowCount');
    for ($i = 0; $i <$numRow+2; $i++) {
        $count = $this->input->post('itemCode_se' . $i);
        //  if ($this->input->post('itemCode_se' . $i) != '') {

        $data['res3'][$i] = array(
            // 'rowCount'=>$this->input->post('rowCount'),
            'up'=> $this->input->post('up'. $i),
            //  'id' => $this->id,
            'serialNo' => $this->input->post('serialno'),
            '0_item_code' => $this->input->post('itemCode_se' . $i),
            '1_des' => $this->input->post('desc_td'.$i),
            '2_qty' => (int)$this->input->post('qty_txt'.$i),
            '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt'.$i)),
            '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt'.$i)),
            '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt'.$i)),
            '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td'.$i)),
            '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td'.$i)), //sub total html tabla total field.
            '13_class' => $this->input->post('class_se' . $i),
            '15_unit' => $this->input->post('unit_se' . $i),
            '16_site' => $this->input->post('site_se' . $i),
            //'item' => $item,
            'type' => $this->input->post('itm_type_txt' . $i),
        );

    }
//            else {
//                continue;
//            }


    //  }
    //...................................


    $data['res4']= array(
//            'id' => $this->id,
        'serialNo' => $this->input->post('serialno'),
        'qty' => $this->input->post('qty'),
        'amount' => (float) str_replace(',', '', $this->input->post('amount')),
        'discount' => (float) str_replace(',', '', $this->input->post('discount')),
        'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
        'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
        'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
        'cmb1' => $this->input->post('vat'),
        'cmb2' => $this->input->post('nbt'),
        'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
        'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
        'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
        'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
        'footer_cmb' => $this->input->post('site'),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
        'NBT_Tot' => $this->input->post('nbtTotal'),

    );


    $data['header'] = $this->Purches_requsisition_Model->getHeaderData();
    $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));
    $this->load->view('Suppliers/PR_update_print', $data);


}


    public function printView($id){
        if($this->printper[0]->purchasereq==1){}else{$this->permissionError();return false;}
        $data['header'] = $this->Purches_requsisition_Model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Purches_requsisition_Model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Purches_requsisition_Model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Purches_requsisition_Model->GetselectUpdateSave4($id);
        $data['title']      =   "PR Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/pr_print');
        $this->load->view('PrintFormats/footer');
    }

    public function getVenData(){
        $user	=	$this->input->post("user");

        $res	=	$this->Purches_requsisition_Model->getVenData($user);

        echo json_encode($res);

    }

    // 2023/03/17 - Ja000752 - Budget Request Loading
    public function checkAccountType (){
        $accountName	=	$this->input->post("accountName");
        $data	=	$this->Purches_requsisition_Model->checkAccountType($accountName);
        echo json_encode($data);
    }
    
}
