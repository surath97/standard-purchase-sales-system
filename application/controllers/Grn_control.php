<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed!');

//mg
class Grn_control extends MY_Controller {

    public $to1;

    public function __construct() {
        parent::__construct();
        $this->load->model('Grn_model');
        $this->load->model('Grn_returns_model');
        $this->load->model('Invoice_model');
        $this->load->model('Vender_list_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Customer_List_Model');
        $this->load->model('Preference_model');
        $this->load->model('Form_serial_model');
        $this->load->model('Shipment_model'); //for get shipment numbers
        $this->to1 = date('Y-m-d');
    }

    public function index() {
        
//        $data['classList']=  $this->Purches_requsisition_Model->loadClass();
//        echo '<pre>';print_r($data);exit();
//                print_r($data);exit();
        $data['loadGrn'] = $this->Grn_model->loadGRNAll();
//         echo '<pre>';print_r($data['loadGrn']);exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/GRN/GEN_View');
        $this->load->view('template/footer');
    }

    public function submitForm() {
//        $data1= $_POST;
//        echo "<pre>";
//        print_r($data1); exit();
//        $submit = $this->input->post('submit');
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
//        $remove = $this->input->post('remove');
        //nilmini--------------------------------------
        $print_preview = $this->input->post('print_preview');
        $update_print = $this->input->post('update_print');
        $print = $this->input->post('print');
        $update_printview = $this->input->post('update_printview');
        if (!empty($submit) && $submit == 'submit') {
            if ($this->saveper[0]->grn == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->insertData();
        } elseif (!empty($save_close) && $save_close == 'sv_c') {
//            exit('sdffsdf');
            
            if ($this->saveper[0]->grn == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $result = $this->insertData_and_close();
            if ($result) {
//                exit('OK');
                redirect(base_url('Vendor_center_con'));
            }
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if ($this->saveper[0]->grn == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $result = $this->insertData();
            if ($result) {
//                      exit('sv_nw');
                redirect(base_url('Grn_control/LoadAddNewGRNView'));
            }
        } elseif (!empty($update) && $update == 'update') {
//            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
            if ($this->editper[0]->grn == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->grn == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->removeData();
        } elseif (!empty($print) && $print == 'print') {
            if ($this->printper[0]->grn == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->printDetails();
        } elseif (!empty($print_preview) && $print_preview == 'print_preview') {
            if ($this->printper[0]->grn == 1) {} else {$this->permissionError();return false;}
            if ($this->saveper[0]->grn == 1) {} else {$this->permissionError();return false;}

            $this->print_form(1);
        } elseif (!empty($update_print) && $update_print == 'update_print') {
            if ($this->editper[0]->grn == 1) {} else {$this->permissionError();return false;}
            if ($this->printper[0]->grn == 1) {} else {$this->permissionError();return false;}

            $this->print_form(2);
        }
        elseif (!empty($update_printview) && $update_printview == 'update_printview') {

            if($this->printper[0]->purchaseordervender==1){}else{$this->permissionError();return false;}
            //echo 'sfsdfsf';
            $this->print_form(3);

        }
    }


    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Grn_model->insertData();
                if ($result) {
                    $id =   $this->Grn_model->getSavedAutoIncrement();
                    redirect("Grn_control/printView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Grn_model->updateData();
                if ($result) {
                    $id =   $this->Grn_model->getSavedAutoIncrement();
                    redirect("Grn_control/printView/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Grn_model->getSavedAutoIncrement();
                redirect("Grn_control/printView/".$id);
            }
        }

    }

    public function printDetails() {
//        echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
        $this->load->view('Suppliers/print_view_PR');
    }

    public function Delete($id) {
//        if($this->deleteper[0]->purchaseordervender==1){
        if ($this->deleteper[0]->grn == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $result = $this->Grn_model->deleteData($id);
        $this->session->set_flashdata("success_msg", "Deleted successfully!.");
        redirect(base_url('Vendor_center_con'));
//             }else{$this->permissionError(); }
    }

    public function selectUpdate($id) {
        if ($this->viewper[0]->grn == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $data['accountCmbData'] = $this->Grn_model->loadAccountCmb();
        $data['resultIsTransToGRNRTN'] = $this->Grn_model->resultIsTransToGRNTRN($id);
        $data['resultIsApprove'] = $this->Grn_model->resultIsApprove($id);
        $data['get_Save1'] = $this->Grn_model->GetselectUpdateSave1($id);
        $data['get_account'] = $this->Grn_model->GetselectAccountList($id);
        $data['itemCmbData'] = $this->Grn_model->loadAllItemCodeCmb();
        $data['get_Save2'] = $this->Grn_model->GetselectUpdateSave2($id);
        $data['get_Save3'] = $this->Grn_model->GetselectUpdateSave3($id);
        $data['get_Save4'] = $this->Grn_model->GetselectUpdateSave4($id);
        // $data['serial_out'] = $this->Grn_model->checkSerial($data['get_Save1'][0]->serialNo);
        $userName = $_SESSION['session_user_data']['userName'];
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("grn");
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();

        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
        $data['to'] = $this->to1;
        $data['shiplist'] = $this->Shipment_model->get_all_shipment_nums();

        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
        $data['venderList'] = $this->Purches_requsisition_Model->loadAllVender();
        // $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();

        $this->load->model('Customer_List_Model');
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('Purches_requsisition_Model');
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/GRN/GRN_Update_Delete');
//        $this->load->view('Suppliers/GRN/GRN_Add');
        $this->load->view('template/footer');
    }
    public function getId(){
       // exit("jghjgj");
        $this->Grn_model->get_newID();
    }
    public function LoadAddNewGRNView() {
        if ($this->viewper[0]->grn == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
//        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $data['accountCmbData'] = $this->Grn_model->loadAccountCmb();
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();

        // $data['itemCmbData'] = '';//$this->Grn_model->loadItemCodeCmb();
        
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
        // $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['to'] = $this->to1;
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("grn");
//        echo '<pre>'; print_r($data);exit();
        
        //$data['serialNo'] = $this->Grn_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("GRN");
        
        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
//        $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();

//        echo '<pre>'; print_r($data['venderList']);exit();
        // $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();

        $this->load->model('Customer_List_Model');
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('Purches_requsisition_Model');
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['shiplist'] = $this->Shipment_model->get_all_shipment_nums();

//        $this->load->model('User_Permission_model');
//         $data['itemCmbData'] = $this->Grn_model->loadItemCodeCmb();  
//        $userName = $_SESSION['session_user_data']['userName'];
//        $formName = 'pr';
//        $data['tx_nbt'] = $this->Grn_model->load_tax_Nbt();
//        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
//        $data['to'] = $this->to1;
////        echo '<pre>'; print_r($data);exit();
//        $data['serialNo'] = $this->Grn_model->GenarateSerialNo();
//        $data['tx__vat'] = $this->Grn_model->load_tax_Vat();
//        $data['orderBy'] = $this->Grn_model->loadOrderBy();
//        $data['shipVia'] = $this->Grn_model->loadShipVia();
//        $data['terms'] = $this->Grn_model->loadTerms();
//        $data['cheakBy'] = $this->Grn_model->loadCheakBy();
//        $data['byer'] = $this->Grn_model->loadByer();
////        echo '<pre>'; print_r($data);exit();
//        $data['venderList'] = $this->Grn_model->loadVender();
//        $data['jobNo'] = $this->Grn_model->loadJobNo();
//        $data['siteList'] = $this->Grn_model->loadSite();
//        $data['classList'] = $this->Grn_model->loadClass();
        

        // ========================================  MHP 2022/07/01 MGV000089 ======================================== //
        // $this->Grn_model->deleteLoadedPO($data['serialNo'],$_SESSION['session_user_data']['userName']);


        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/GRN/GRN_Add');
        $this->load->view('template/footer');
    }

    public function insertData() {
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->saveper[0]->grn == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {

            $result = $this->Grn_model->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                return true;
                redirect(base_url('Grn_control/LoadAddNewGRNView'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadAddNewGRNView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewGRNView();
        }
    }

    public function insertData_and_close() {
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->saveper[0]->grn == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {

            $result = $this->Grn_model->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Vendor_center_con'));
//                return true;
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadAddNewGRNView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewGRNView();
        }
    }

    public function updateData() {
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->editper[0]->grn == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('edit')) {

            $result = $this->Grn_model->updateData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Vendor_center_con/#items'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->LoadAddNewGRNView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewGRNView();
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

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
//            exit('sdf');
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
//            $this->form_validation->set_rules('site', 'Site', 'required|trim');
//            $table=  $this->input->post('my_data_table_3');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
//            $this->form_validation->set_rules('site', 'Site', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
//        exit();
    }

    //-----------------------------------------------------------------
    //nilmini----------------------------------------------------------
    public function postSavePrintDataToPrintView() {
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->validate_form('insert')) {
                 $result = $this->Grn_model->insertData();
                 $serial = $this->Grn_model->getSerialNoNew();
                 
            if ($result){
                // $result = $this->Grn_model->insertData();
            //post saveprint data--------------------------------------

            $data['res1'] = array(
                'id' => $this->input->post('id'),
                'rowCount' => $this->input->post('rowCount'),
                'status' => $this->input->post('status'),
                'Close' => $this->input->post('Close'),
                'serialNo' => $serial,
                'cusName' => $this->input->post('venName'),
                'Address' => $this->input->post('address'),
                'date' => $this->input->post('date'),
                // 'status' => $status,
                'username' => $_SESSION['session_user_data']['userName'],
                'datetime' => date('Y-m-d H:i:s'),
                'crate' => $this->input->post('rate'),
                'memo' => $this->input->post('memo'),
                'up_date' => date('Y-m-d H:i:s'),
                'class' => $this->input->post('class'),
//            'close' => $closed,
            );

            //savepost2-------------------------------------------

            $data['res2'] = array(
                'duedate' => $this->input->post('duedate'),
                'expectdate' => $this->input->post('expectdate'),
                // 'id' => $this->lastInsertID_,
                'serialNo' =>$serial,
                'attent' => $this->input->post('attent'),
                'deliver_to' => $this->input->post('deliverTo'),
                'job_order_no' => $this->input->post('jobOrderNo'),
                'FOB' => $this->input->post('fob'),
                'billNo' => $this->input->post('billNo'),
                'order_by' => $this->input->post('orderBy'),
                'checked_by' => $this->input->post('chackedBy'),
                'buyer' => $this->input->post('byer'),
                // 'expected' => $expectedDate,
//            'due_date' => $dueDate,
                'due_date' => date('Y-m-d'),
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
                'acc' => $this->input->post('cmbAccount'),
                    //Add 'billNo' => $this->input->post('billNo'),
            );
            //save3-----------------------------------------------
            $numRow = $this->input->post('rowCount');


            for ($i = 0; $i <= $numRow; $i++) {

                $data['res3'][$i] = array(
                    'itemCode_se' => $this->input->post('itemCode_se' . $i),
                    '0_item_code' => $this->input->post('itemCode_se' . $i),
                    'rate_txt' => $this->input->post('rate_txt' . $i),
                    //   'id' => $this->lastInsertID_,
                    'serialNo' => $serial,
                    // '0_item_code' => $itemCode,
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => (int) $this->input->post('qty_txt' . $i),
                    '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                    '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
//                '8_NBT_Rate'
//                '9_NBT_Amount'
//                '10_sub_tot2'
//                '11_tax_rate'
//                '12_tax_amo'
                    '13_class' => $this->input->post('class_se' . $i),
//                '14_tot_amo'
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
//                '17_job'
//                '18_other1'
//                '19_other2'
//                '20_other3'
//                '21_other4'
//                '22_date1'
//                '23_date2'
                    //  'item' => $item,
//                'pass_po_no'
                    'type' => $this->input->post('itm_type_txt' . $i),
//                'jobUp'
//                'jobQty'
                );
//                echo '<pre>'; echo '<pre>';exit('SDF');                
                //  $this->db->insert('grnsave3', $data);
            }

            //savepost4------------------------------------------------------------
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
                'totAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
                'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
                'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
                'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
//            'footer_txt' => $this->input->post(''),
                'footer_cmb' => $this->input->post('site'),
                'NBT_Tot' => $this->input->post('nbtTotal'),
            );
            //saveprint_header--------------------------------
            $data['trans_st'] = array(
                'rate' => $this->input->post('rate'),
                'serialno' => $this->input->post('serialno'),
                'venName' => $this->input->post('venName')
            );
            
               $this->session->set_userdata('grn', $data);

            $data['header'] = $this->Grn_model->getHeaderData();
            $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));

                $this->load->view('Suppliers/GRN/GRN_print', $data);
            }else{

                $this->session->set_flashdata("error_msg", "Form submission error!.");
                $this->LoadAddNewGRNView();
            }
            

        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewGRNView();
        }
    }

    //----------------------------------------------
//      
//      public function savePrintedData() {
//         // echo"hjfh";
//        $this->Grn_model->savePrintedData();
//    }
    //update-----------------------------------------------------------------------
    public function postUpdateDataToPrintView() {
        if ($this->validate_form('insert')) {
            //$result = $this->Grn_model->insertData();
            //update1---------------------------------------------


            $data['res1'] = array(
                'rowCount' => $this->input->post('rowCount'),
                'id' => $this->input->post('id'),
                'status' => $this->input->post('status'),
                'serialNo' => $this->input->post('serialno'),
                'cusName' => $this->input->post('venName'),
                'Address' => $this->input->post('address'),
                'date' => $this->input->post('date'),
                // 'status' => $status,
                'crate' => $this->input->post('rate'),
                'memo' => $this->input->post('memo'),
                'up_user' => $_SESSION['session_user_data']['userName'],
                'up_date' => date('Y-m-d H:i:s'),
                'class' => $this->input->post('class'),
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
            );
            //update2-----------------------------------------------
            $dueDT = $this->input->post('duedate');
            $expectedDT = $this->input->post('expectdate');
            $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
            $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
            $data['res2'] = array(
//            'id' => $this->lastInsertID_,
                'duedate' => $this->input->post('duedate'),
                'expectdate' => $this->input->post('expectdate'),
                'serialNo' => $this->input->post('serialno'),
                'attent' => $this->input->post('attent'),
                'deliver_to' => $this->input->post('deliverTo'),
                'job_order_no' => $this->input->post('jobOrderNo'),
                'FOB' => $this->input->post('fob'),
                'order_by' => $this->input->post('orderBy'),
                'checked_by' => $this->input->post('chackedBy'),
                'buyer' => $this->input->post('byer'),
                //'expected' => $expectedDate,
//            'due_date' => $dueDate,
                'due_date' => date('Y-m-d'),
                'terms' => $this->input->post('terms'),
                'job_no' => $this->input->post('jobNo'),
                'billNo' => $this->input->post('billNo'),
                'ship_via' => $this->input->post('shipVia'),
                'po_no' => $this->input->post('pono'),
                'other1' => $this->input->post('other1'),
                'other2' => $this->input->post('other2'),
                'other3' => $this->input->post('other3'),
                'carancy' => $this->input->post('currency'),
                'rate' => (float) str_replace(',', '', $this->input->post('rate')),
                'del_destination' => $this->input->post('deliverDestination'),
                'acc' => $this->input->post('cmbAccount'),
                    //Add   'billNo' => $this->input->post('billNo'),
            );

            //update3------------------------------------------
            $numRow = $this->input->post('rowCount');
            for ($i = 0; $i <= $numRow; $i++) {
                $data['res3'][$i] = array(
                    'up' => $this->input->post('up' . $i),
                    'itemCode_se' => $this->input->post('itemCode_se' . $i),
                    'serialNo' => $this->input->post('serialno'),
                    // '0_item_code' => $itemCode,
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => (int) $this->input->post('qty_txt' . $i),
                    '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                    '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                    '13_class' => $this->input->post('class_se' . $i),
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
                    'type' => $this->input->post('itm_type_txt' . $i),
                        //'item' => $item,
                );
            }
//update post4--------------------------------------------------
            $data['res4'] = array(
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
                'totAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
                'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
                'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
                'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
                'footer_cmb' => $this->input->post('site'),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
                'NBT_Tot' => $this->input->post('nbtTotal'),
            );


            //  $username= $_SESSION['session_user_data']['userName'];
            $this->session->set_userdata('grn_update', $data);

//    echo '<pre>';
//    string $_SESSION([ string $usee] );
//       print_r($_SESSION['grn_update.$username']);
//                exit('dfssssssssssssssssssssssssssssssss');
//                echo '<pre>';
//                print_r($data);
//                exit();
//        $serial = $this->input->post('serialno');
//        $data['print_status'] = $this->Grn_model->check_duplicate_print($serial);
            $data['header'] = $this->Grn_model->getHeaderData();
            $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));

            $result = $this->Grn_model->updateData();
            if($result){

            $this->load->view('Suppliers/GRN/GRN_print_update', $data);
            }else{
                $this->session->set_flashdata("error_msg", "Form submission error!.");
                $this->LoadAddNewGRNView();
            }


            //-------------------------------------------------------------    
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewGRNView();
        }
    }
    public function postUpdateDataToPrintPreView() {
    if ($this->validate_form('insert')) {
        //$result = $this->Grn_model->insertData();
        //update1---------------------------------------------


        $data['res1'] = array(
            'rowCount' => $this->input->post('rowCount'),
            'id' => $this->input->post('id'),
            'status' => $this->input->post('status'),
            'serialNo' => $this->input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            // 'status' => $status,
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
        );
        //update2-----------------------------------------------
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        $data['res2'] = array(
//            'id' => $this->lastInsertID_,
            'duedate' => $this->input->post('duedate'),
            'expectdate' => $this->input->post('expectdate'),
            'serialNo' => $this->input->post('serialno'),
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            //'expected' => $expectedDate,
//            'due_date' => $dueDate,
            'due_date' => date('Y-m-d'),
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'billNo' => $this->input->post('billNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $this->input->post('cmbAccount'),
            //Add   'billNo' => $this->input->post('billNo'),
        );

        //update3------------------------------------------
        $numRow = $this->input->post('rowCount');
        for ($i = 0; $i <= $numRow; $i++) {
            $data['res3'][$i] = array(
                'up' => $this->input->post('up' . $i),
                'itemCode_se' => $this->input->post('itemCode_se' . $i),
                'serialNo' => $this->input->post('serialno'),
                // '0_item_code' => $itemCode,
                '1_des' => $this->input->post('desc_td' . $i),
                '2_qty' => (int) $this->input->post('qty_txt' . $i),
                '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                '13_class' => $this->input->post('class_se' . $i),
                '15_unit' => $this->input->post('unit_se' . $i),
                '16_site' => $this->input->post('site_se' . $i),
                'type' => $this->input->post('itm_type_txt' . $i),
                //'item' => $item,
            );
        }
//update post4--------------------------------------------------
        $data['res4'] = array(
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
            'totAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
            'footer_cmb' => $this->input->post('site'),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => $this->input->post('nbtTotal'),
        );
        
        $this->session->set_userdata('grn_update', $data);

        $data['header'] = $this->Grn_model->getHeaderData();
        $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));
        $this->load->view('Suppliers/GRN/GRN_print_update', $data);


    } else {
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        $this->LoadAddNewGRNView();
    }
}

    public function getGrn_iist() {

        $user = $this->input->post("user");

        $datas["result"] = $this->Grn_model->getGrn_iist($user);

        $datas['show'] = "list";
        $this->load->view("Suppliers/GRN_Return/load_grn_to_grn_return", $datas);
//        $this->load->view("Suppliers/Supplire_multi_load_options/Purchase_req_load_to_purchase_order",$datas);
    }

    public function loadGRNData() {
//        $data['tblItems'] = $this->Grn_model->GetselectUpdateSave3_onlhand(27);
//        exit();
        $this->load->model('Purchase_order_model');
        $id = $this->input->post('id');
        $data['serialNo'] = $this->Grn_model->GenarateSerialNo();
        $data['serialNoRTN'] = $this->Form_serial_model->getRealSerialNumber("GRNRETURN");
        $data['accountCmbData'] = $this->Grn_model->loadAccountCmb();
        $data['tblHeader'] = $this->Grn_model->GetselectUpdateSave1($id);
////        $datas['currencydata']=$this->Grn_model->getUserCurrency($datas['tblHeader'][0]->venderName);
////        echo '<pre>';
//        print_r($datas['tblHeader']);
//                exit();
        $data['itemCmbData'] = $this->Grn_model->loadItemCodeCmb();
        $data['tblMid'] = $this->Grn_model->GetselectUpdateSave2($id);
        $data['tblItems'] = $this->Grn_model->GetselectUpdateSave3_onlhand($id);
//        echo '<pre>';
//        print_r($data['tblItems']);
        $data['tblFooter'] = $this->Grn_model->GetselectUpdateSave4($id);
        $userName = $_SESSION['session_user_data']['userName'];
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("grn");
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadItemCodeCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['to'] = $this->to1;

        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();

        $this->load->model('Customer_List_Model');
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('Purches_requsisition_Model');
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        
        


//        echo '<pre>';
//        print_r($data);
        $data['show'] = "header";
        $this->load->view("Suppliers/GRN_Return/load_grn_to_grn_return", $data);


        $data['show'] = "grn3";
        $this->load->view("Suppliers/GRN_Return/load_grn_to_grn_return", $data);
    }

    public function printView($id){
        
        if($this->printper[0]->grn==1){}else{$this->permissionError();return false;}
        $data['header'] = $this->Grn_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Grn_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Grn_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Grn_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Vender_list_model->get_vendor_data($data['header'][0]->cusName);
        $data['loading_data'] = $this->Grn_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "GRN Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/grn_print');
        $this->load->view('PrintFormats/footer');
    }

    // ========================================  2022/08/08 - Ja000599 ======================================== //
    public function deleteLoadedPO(){
        $GRN_serialNo = $this->input->post("GRN_serialNo");
        $userName = $_SESSION['session_user_data']['userName'];
        $result         =   $this->Grn_model->deleteLoadedPO($GRN_serialNo,$userName);
    }

}
