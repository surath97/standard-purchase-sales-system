<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed!');

class Estimate_controll extends MY_Controller {

    public $to;

    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model/Estimate_model');
        $this->load->model('Customer_model/estimate_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Invoice_model');
        $this->load->model('Customer_list_model');
        $this->load->model('Form_serial_model');
        $this->to = date('Y-m-d');
    }

    public function index() {
        if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;} 
        // error_reporting(E_ALL);
        // ini_set('display_errors', 1);
        $this->load->model('User_Permission_model');
        // $data['currency'] = $this->Customer_List_Model->loadCurrency();

        // $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }

        $data['to'] = $this->to;
        // echo $this->to;        exit('sdfsd');
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
		$this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("estimate");
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        // echo '<pre>'; print_r($data);exit();
        // $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        // echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['siteList'] = $this->Invoice_model->loadSite();
        //echo "1";
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        // $this->load->model('User_Permission_model');
        // $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        // $data['to1'] = $this->to;
        // echo $this->to;        exit();
        // $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        // $userName = $_SESSION['session_user_data']['userName'];
        // $formName = 'invoice';
        // $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        // $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        // echo '<pre>'; print_r($data);exit();
        // $data['serialNo'] = $this->Estimate_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Estimate");
        // $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        // $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        // $data['shipVia'] = $this->Invoice_model->loadShipVia();
        // $data['terms'] = $this->Invoice_model->loadTerms();
        // $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        // $data['byer'] = $this->Invoice_model->loadByer();
        // echo '<pre>'; print_r($data);exit();
        // $data['customerList'] = $this->Invoice_model->loadCustomer();
        // $data['jobNo'] = $this->Invoice_model->loadJobNo();
        // $data['siteList'] = $this->Invoice_model->loadSite();
        // $data['classList'] = $this->Invoice_model->loadClass();
        // $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Estimate/estimate_Add');
        $this->load->view('template/footer');
    }

     public function submitForm() {
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $print_preview = $this->input->post('print_preview');
        $print_preview1 = $this->input->post('print_preview1');
        $print_preview2 = $this->input->post('print_preview2');
        $update_print= $this->input->post('update_print');
        $update_print1= $this->input->post('update_print1');
        $update_print2= $this->input->post('update_print2');

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if (!empty($save_close) && $save_close == 'sv_c') {
            if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;} 
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;} 
            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if($this->editper[0]->estimate==1){}else{$this->permissionError();return false;} 
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if($this->deleteper[0]->estimate==1){}else{$this->permissionError();return false;} 
            $this->removeData();
        } 
           elseif (!empty($print_preview) && $print_preview == 'print_preview') {
         if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;}
         if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;}
               $this->print_form(1);

        }
        elseif (!empty($print_preview1) && $print_preview1 == 'print_preview1') {
            if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;}
            if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;}
                  $this->print_form(2);
   
           }
           elseif (!empty($print_preview2) && $print_preview2 == 'print_preview2') {
            if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;}
            if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;}
                  $this->print_form(3);
   
           }
         elseif (!empty($update_print) && $update_print == 'update_print') {
             //   exit('jghj');
         //exit('jghj');
         if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;}
         if($this->editper[0]->estimate==1){}else{$this->permissionError();return false;}
            $this->print_form(4);
        }
        elseif (!empty($update_print1) && $update_print1 == 'update_print1') {
            //   exit('jghj');
        //exit('jghj');
        if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;}
        if($this->editper[0]->estimate==1){}else{$this->permissionError();return false;}
           $this->print_form(5);
       }
       elseif (!empty($update_print2) && $update_print2 == 'update_print2') {
            //   exit('jghj');
        //exit('jghj');
        if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;}
        if($this->editper[0]->estimate==1){}else{$this->permissionError();return false;}
        $this->print_form(6);
    }

        
        else {
           echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
            $this->transferPrDataTo_Po();
        }
    }


    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Estimate_model->insertData();
                if ($result) {
                    $id =   $this->Estimate_model->getSavedAutoIncrement();
                    redirect("customer_controll/Estimate_controll/printView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('insert')) {
                $result = $this->Estimate_model->insertData();
                if ($result) {
                   $id =   $this->Estimate_model->getSavedAutoIncrement();
                    redirect("customer_controll/Estimate_controll/printView1/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('insert')) {
                $result = $this->Estimate_model->insertData();
                if ($result) {
                    $id =   $this->Estimate_model->getSavedAutoIncrement();
                    redirect("customer_controll/Estimate_controll/printView2/".$id);
                }
            }
        }
        if($type==4){
            if ($this->validate_form('edit')) {
                $result = $this->Estimate_model->updateData();
                if ($result) {
                    $id =   $this->Estimate_model->getSavedAutoIncrement();
                    redirect("customer_controll/Estimate_controll/printView/".$id);
                }
            }
        }
        if($type==5){
            if ($this->validate_form('edit')) {
                $result = $this->Estimate_model->updateData();
                if ($result) {
                    $id =   $this->Estimate_model->getSavedAutoIncrement();
                    redirect("customer_controll/Estimate_controll/printView1/".$id);
                }
            }
        }
        if($type==6){
            if ($this->validate_form('edit')) {
                $result = $this->Estimate_model->updateData();
                if ($result) {
                    $id =   $this->Estimate_model->getSavedAutoIncrement();
                    redirect("customer_controll/Estimate_controll/printView2/".$id);
                }
            }
        }
        if($type==7){
            if ($this->validate_form('edit')) {
                $id =   $this->Estimate_model->getSavedAutoIncrement();
                redirect("customer_controll/Estimate_controll/printView/".$id);
            }
        }

    }
    
     public function updateData() {
         if($this->editper[0]->estimate==1){}else{$this->permissionError();return false;} 
        $id = $this->input->post('id');
//          echo '<pre>';          print_r($_POST); exit('SDF');
        if ($this->validate_form('edit')) {

            $result = $this->Estimate_model->updateData();
            // echo $result;exit();
            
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
    
     public function SC_insertData() {
         if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Estimate_model->insertData();
           
            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->index();
                redirect(base_url('Customer_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
                $this->index();
//                redirect(base_url('Estimate_controll/LoadAddInvoicetView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadAddInvoicetView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
            $this->index();
//            redirect(base_url('Invoice_control/LoadAddInvoicetView'));
        }
    }

    public function SN_insertData() {
        if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Estimate_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->LoadCustomerView();
//                $this->index();
                redirect(base_url('customer_controll/estimate_controll'));
//                redirect(base_url('Invoice_control/LoadAddInvoicetView'));
//                redirect(base_url('Invoice_control/LoadAddNewAccountView'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('customer_controll/estimate_controll'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddEstimateView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
//            redirect(base_url('Invoice_control/LoadAddInvoicetView'));
        }
    }
    public function LoadAddEstimateView(){
         if($this->viewper[0]->estimate==1){}else{$this->permissionError();return false;} 
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();  
        $data['to1']=  $this->to;
//        echo $this->to;        exit(); 
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();  
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
//        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        
//        echo '<pre>'; print_r($data);exit();
        $data['serialNo'] = $this->estimate_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
//        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header',$data);
 
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Estimate/estimate_Add');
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
//        } elseif (!empty($print) && $print == 'print') {
//            $this->printDetails();
//        }
//    }

    public function insertData() {
        if($this->saveper[0]->estimate==1){}else{$this->permissionError();return false;} 
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->validate_form('insert')) {

            $result = $this->Estimate_model->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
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

//    function validate_form($status) {
//        $this->load->library('form_validation');
//        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');
//
//        if ($status == 'insert') {
//            $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
//        }
//        if ($status == 'edit') {
//            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
//        }
//        if ($status == 'remove') {
//            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
//        }
////        echo $this->form_validation->run();
////        exit();
//        return $this->form_validation->run();
////        exit();
//    }
    public function Delete($id){
        if($this->deleteper[0]->estimate==1){
                $result = $this->Estimate_model->deleteData($id);
                $this->session->set_flashdata("success_msg", "Deleted successfully!.");
                redirect(base_url('Customer_center_con'));
             }else{$this->permissionError(); }

    }
    
    public function selectUpdate($id) {
        if($this->viewper[0]->estimate==1){}else{$this->permissionError();return false;} 
        
        $this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("estimate"); 
        $data['get_invoice1_header'] = $this->Estimate_model->GetselectUpdateSave1($id);
        $data['get_invoice2_mid'] = $this->Estimate_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Estimate_model->GetselectUpdateSave3($id);
        $data['get_invoice4_footer'] = $this->Estimate_model->GetselectUpdateSave4($id);
//     echo '<pre>'; print_r($data['get_invoice4_footer']);exit();


        $data['serialNo'] = $this->Estimate_model->GenarateSerialNo();

        
//        error_reporting(E_ALL);
//        ini_set('display_errors', 1);
        $this->load->model('User_Permission_model');
        //$data['currency'] = $this->Customer_List_Model->loadCurrency();

        // $data['itemCmbData'] = $this->Invoice_model->loadAllItemCodeCmb();
        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }

        $data['to'] = $this->to;
//        echo $this->to;        exit('sdfsd');
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
//        echo '<pre>'; print_r($data);exit();
//        $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
//        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadAllCustomer();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Estimate/estimate_Update');
        $this->load->view('template/footer');
    }
    
    
    //-------------------------------------------------------
     public function postSavePrintDataToPrintView() {
        

        if ($this->validate_form('insert')) {
            //$result = $this->Invoice_model->insertData();
          $result = $this->Estimate_model->insertData();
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
                $uu =   0;
                for ($i = 0; $i < ($numRow); $i++) {
                    $count = $this->input->post('itemCode_se' . $i);
                    if ($this->input->post('itemCode_se' . $i) != '') {
                        
                        $data['res3'][$uu] = array(
                            '0_item_code' => urldecode($this->input->post('itemCode_se' . $i)),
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
                        $uu++;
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

                $this->load->model("Estimate_model");
          $data['header'] = $this->Estimate_model->getHeaderData();

$this->load->view("Customer/Estimate/estimate_print", $data);

            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                   redirect(base_url('Invoice_control/LoadAddInvoicetView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
              $this->LoadAddInvoicetView();
        }

    }
    
    //-------------------------------------------------------------------
        public function postUpdatePrintDataToPrintView() {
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
          $data['header'] = $this->Invoice_model->getHeaderData();
  
        //------------------------------------------------get telephone no-------------
//        $tp = $this->input->post('venName');
//        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);
          
        $this->load->view('Customer/Estimate/estimate_print_update', $data);
    }


    public function printView($id){
        if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;} 
        $data['header'] = $this->Estimate_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Estimate_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Estimate_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Estimate_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        $data['loading_data'] = $this->Estimate_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Job Card Print";
        // echo '<pre>'; 
        // print_r($data);
        // echo '<pre>';
        // exit();

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid2');
 
        $this->load->view('PrintFormats/templates/estimate_print');
       
        $this->load->view('PrintFormats/footer');
    }
    public function printView1($id){
        if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;} 
        $data['header'] = $this->Estimate_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Estimate_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Estimate_model->GetselectUpdateSave3Inv($id);
        $data['footer'] = $this->Estimate_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        $data['loading_data'] = $this->Estimate_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Issue Order Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
 
            $this->load->view('PrintFormats/templates/estimate_print_issue_auto_miraj');
      
        // $this->load->view('PrintFormats/templates/estimate_print');
       
        $this->load->view('PrintFormats/footer');
    }
    public function printView2($id){
        if($this->printper[0]->estimate==1){}else{$this->permissionError();return false;} 
        $data['header'] = $this->Estimate_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Estimate_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Estimate_model->GetselectUpdateSave3Ser($id);
        $data['footer'] = $this->Estimate_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        $data['loading_data'] = $this->Estimate_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Repair Order Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
 
            $this->load->view('PrintFormats/templates/estimate_print_service_auto_miraj');
      
        // $this->load->view('PrintFormats/templates/estimate_print');
       
        $this->load->view('PrintFormats/footer');
    }


    //get estimate list to Invoice (MHP 2021/10/05 Ja000108)
    public function get_estimate_list(){
        $result =   $this->Estimate_model->get_estimate_list();
        echo json_encode($result);
    }
    public function get_estimate_data(){
        $result['grid'] =   $this->Estimate_model->get_estimate_grid();
        $result['header'] = $this->Estimate_model->get_estimate_header();
        echo json_encode($result);
    }
    //get estimate list to Invoice (MHP 2021/10/05 Ja000108)


    public function duplicateData($id) {
        if($this->viewper[0]->estimate==1){}else{$this->permissionError();return false;} 
        
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';

        $this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("estimate"); 

        $this->load->model('User_Permission_model');
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);

        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Estimate");

        $data['get_invoice1_header'] = $this->Estimate_model->GetselectUpdateSave1($id);
        $data['get_invoice2_mid'] = $this->Estimate_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Estimate_model->GetselectUpdateSave3($id);
        $data['get_invoice4_footer'] = $this->Estimate_model->GetselectUpdateSave4($id);
        $data['itemCmbData'] = $this->Invoice_model->loadAllItemCodeCmb();
        $data['to'] = $this->to;
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        // $data['area'] = $this->Customer_list_model->loadList();
        // $data['cusCategList'] = $this->Customer_category_model->loadList();
        $data['site_list'] = $this->Customer_list_model->loadsitet();
        // $data['cusTypeList'] = $this->Customer_type_model->loadList();
        $data['class_list'] = $this->Customer_list_model->loadclassList();
        $data['currencylist']=$this->Customer_list_model->gethomeCurrency();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        $data['customerList'] = $this->Invoice_model->loadAllCustomer();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();
        // $data['conditionList'] = $this->Condition_master_model->loadList();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Estimate/estimate_Duplicate');
        $this->load->view('template/footer');
    }

}
