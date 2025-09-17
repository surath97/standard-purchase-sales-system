<?php

// LoadAddNewAccountView
error_reporting(E_ALL);
ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed!');

class Grn_returns_control extends MY_Controller {

    public $to1;

    public function __construct() {
        parent::__construct();
        $this->load->model('Grn_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Customer_List_Model');
        $this->load->model('Invoice_model');
        $this->load->model('Vender_list_model');
        $this->load->model('Preference_model');
        $this->load->model('Grn_returns_model');
        $this->load->model('Form_serial_model');
        $this->to1 = date('Y-m-d');
    }
    public function getId(){
       // exit("jghjgj");
        $this->Grn_returns_model->get_newID();
    }
    public function submitForm() {
//        exit('update click');

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        
        $print = $this->input->post('print');
        $print_preview = $this->input->post('print_preview'); // MHP (2021/10/05) Ja000124
         
        $update_print = $this->input->post('update_print');
        $print_preview_new = $this->input->post('print_preview_new');

        if (!empty($save_close) && $save_close == 'sv_c') {
             if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if($this->editper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if($this->deleteper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
            $this->removeData();
        } 
        elseif( (!empty($print) && $print == 'print') || (!empty($print_preview) && $print_preview == 'print_preview') ){
            if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;}
            if($this->printper[0]->grnreturn==1){}else{$this->permissionError();return false;}
            $this->print_form(1);
        }
            //n..........................
        elseif (!empty($update_print) && $update_print == 'update_print') {

            if($this->editper[0]->grnreturn==1){}else{$this->permissionError();return false;}
            if($this->printper[0]->grnreturn==1){}else{$this->permissionError();return false;}

//        echo "huhfu"; exit();
//            echo "<form id='invoice' class='form-horizontal ' target='_blank'>";
            $this->print_form(2);
        } elseif (!empty($print_preview_new) && $print_preview_new == 'print_preview_new') {
            if($this->printper[0]->grnreturn==1){}else{$this->permissionError();return false;}

//        echo "huhfu"; exit();
//            echo "<form id='invoice' class='form-horizontal ' target='_blank'>";
            $this->print_form(3);
        }
        else {
//            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
            $this->transferPrDataTo_Po();
            
        }
    }

    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Grn_returns_model->insertData();
                if ($result) {
                    $id =   $this->Grn_returns_model->getSavedAutoIncrement();
                    // echo $id;exit();
                    redirect("Grn_returns_control/printView/".$id);
                }
            }else{
                echo 'else';exit();
            }
        }else if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Grn_returns_model->updateData();
                if ($result) {
                    $id =   $this->Grn_returns_model->getSavedAutoIncrement();
                    redirect("Grn_returns_control/printView/".$id);
                }
            }
        }else if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Grn_returns_model->getSavedAutoIncrement();
                redirect("Grn_returns_control/printView/".$id);
            }
        }
        else{
            
        }
    }

    public function Delete($id){
        if($this->deleteper[0]->grnreturn==1){
                $result = $this->Grn_returns_model->deleteData($id);
                $this->session->set_flashdata("success_msg", "Deleted successfully!.");
            redirect(base_url('Vendor_center_con'));
             }else{$this->permissionError(); }

    }
    
    public function SC_insertData() {
        if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Grn_returns_model->insertData();

            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Vendor_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Grn_returns_control/LoadAddNewAccountView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            redirect(base_url('Grn_returns_control/LoadAddNewAccountView'));
            $this->LoadAddNewAccountView();
        }
    }

    public function SN_insertData() {
        if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Grn_returns_model->insertData();

            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Grn_returns_control/LoadAddNewAccountView'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Grn_returns_control/LoadAddNewAccountView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            redirect(base_url('Grn_returns_control/LoadAddNewAccountView'));
             $this->LoadAddNewAccountView();
        }
    }

    public function printDetails() {
        if($this->printper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
        $this->load->view('Suppliers/print_view_PR');
    }

    public function selectUpdate($id) {
        if($this->viewper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
        $data['get_Save1'] = $this->Grn_returns_model->GetselectUpdateSave1($id);
//        echo '<pre>';        print_r($data);        exit();
        $data['get_Save2'] = $this->Grn_returns_model->GetselectUpdateSave2($id);
//        echo '<pre>';        print_r($data['get_Save2']);
        $data['get_Save3'] = $this->Grn_returns_model->GetselectUpdateSave3($id);
//        echo '<pre>';        print_r($data['get_Save3']);        exit();
        $data['get_Save4'] = $this->Grn_returns_model->GetselectUpdateSave4($id);
//   echo '<pre>';        print_r($data['get_Save4']);        exit();
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("grnr");
         $data['accountCmbData'] = $this->Grn_model->loadAccountCmb(); 
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();

        // $data['itemCmbData'] = '';//$this->Purches_requsisition_Model->loadAllItemCodeCmb();
        
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $userName = $_SESSION['session_user_data']['userName'];
		 $this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("grnr");
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
       
        $data['to'] = $this->to1;

        $data['paymentsDone']   =   $this->Grn_returns_model->check_credits($data['get_Save1'][0]->id);
//        echo '<pre>'; print_r($data);exit();
//        $data['serialNo'] = $this->Grn_returns_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
//        $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
//        echo '<pre>'; print_r($data);exit();
        $data['venderList'] = $this->Purches_requsisition_Model->loadAllVender();
        // $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList2();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/GRN_Return/Grn_return_update_delete');
        $this->load->view('template/footer');
    }

    public function LoadAddNewAccountView() {

        if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
         $data['accountCmbData'] = $this->Grn_model->loadAccountCmb(); 
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList2();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();

        // $data['itemCmbData'] = '';//$this->Purches_requsisition_Model->loadItemCodeCmb();
       
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
     
        $data['to'] = $this->to1;
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("grnr");
//        echo '<pre>'; print_r($data);exit();
        
        //$data['serialNo'] = $this->Grn_returns_model->GenarateSerialNo();
//        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("GRNRETURN");
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("GRNRETURN");
        
        $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
        $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
        $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
//        $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
        $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
		 $this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("grnr");
        $data['byer'] = $this->Purches_requsisition_Model->loadByer();
//        echo '<pre>'; print_r($data);exit();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        // $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/GRN_Return/GRN_Return_Add');
        $this->load->view('template/footer');
    }

    public function insertData() {
        if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->validate_form('insert')) {

            $result = $this->Purches_requsisition_Model->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Vendor_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadAddNewAccountView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewAccountView();
        }
    }

    public function updateData() {
//        exit('update click');
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if($this->editper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('edit')) {

            $result = $this->Grn_returns_model->updateData();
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

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
//            exit('sdf');
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
//            $table=  $this->input->post('my_data_table_3');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
//        exit();
    }

    
     public function postSavePrintDataToPrintView() {
              if($this->saveper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = true;
            $result = $this->Grn_returns_model->insertData();
            $serial = $this->Grn_returns_model->getSerialNoNew();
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
            'rate' =>(float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc'=>  $this->input->post('cmbAccount'),
            //Add  'billNo' => $this->input->post('billNo'),
            
        );
        
        //save3..........................
     //  $count=$this->input->post('itemCode_se' . $i);
                $numRow = $this->input->post('rowCount');
                //exit($numRow );
                $z=0;
                for ($i = 0; $i < ($numRow); $i++) {
                    $count = $this->input->post('itemCode_se' . $i);
                    if ($this->input->post('itemCode_se' . $i) != '') {
                        
                        $data['res3'][$z] = array(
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
                        $z++;
                    } else {
                        continue;
                    }


                 
        }
        //save4............................................
        
         $data['res4'] = array(
            //'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
            'qty' => (int) $this->input->post('qty'),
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
//             echo '<pre>';
//       print_r($data);
//                exit('dfssssssssssssssssssssssssssssssss');
              $this->session->set_userdata('grn_return', $data);
              
        $data['header'] = $this->Grn_returns_model->getHeaderData();
          $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));


                $this->load->view("Suppliers/GRN_Return/purchase_return_note_print",$data);   
                
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Grn_returns_control/LoadAddNewAccountView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            redirect(base_url('Grn_returns_control/LoadAddNewAccountView'));
            $this->LoadAddNewAccountView();
        }
         
     }
     
       public function savePrintedData() {
          
        $this->Grn_returns_model->savePrintedData();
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
            //Add  'billNo' => $this->input->post('billNo'),
        );
        //..........................................
    $numRow = $this->input->post('rowCount');
       //exit($numRow );
        //$data['rowCount']=>$this->input->post('rowCount');
        $z=0;
        for ($i = 0; $i <$numRow; $i++) {
            $count = $this->input->post('itemCode_se' . $i);
          //  if ($this->input->post('itemCode_se' . $i) != '') {
       
                    $data['res3'][$z] = array(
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
                   
                 //2   } 
//            else {
//                continue;
//            }
                    
        $z++;
        }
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


        if($this->editper[0]->grnreturn==1){}else{$this->permissionError();return false;}
        if ($this->validate_form('edit')) {

            $result = $this->Grn_returns_model->updateData();
            if ($result) {

                $this->session->set_userdata('grn_return_update', $data);
                $data['header'] = $this->Grn_returns_model->getHeaderData();
                $data['cusVat'] = $this->Grn_model->getcusVAT($this->input->post('venName'));
                $this->load->view('Suppliers/GRN_Return/purchase_return_note_update_print', $data);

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

    public function printView($id){
        if($this->printper[0]->grnreturn==1){}else{$this->permissionError();return false;}
        $data['header'] = $this->Grn_returns_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Grn_returns_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Grn_returns_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Grn_returns_model->GetselectUpdateSave4($id);
        $data['loading_data'] = $this->Grn_returns_model->get_loading_data($data['header'][0]->serialNo);
        $data['venderData'] = $this->Vender_list_model->get_vendor_data($data['header'][0]->cusName);

        $data['title']      =   "GRN Return Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/grnrt_print');
        $this->load->view('PrintFormats/footer');
    }





    public function MHP() {
        $id = '1';
        if($this->viewper[0]->grnreturn==1){}else{$this->permissionError();return false;} 
        $data['get_Save1'] = $this->Grn_returns_model->GetselectUpdateSave1($id);
//        echo '<pre>';        print_r($data);        exit();
        $data['get_Save2'] = $this->Grn_returns_model->GetselectUpdateSave2($id);
//        echo '<pre>';        print_r($data['get_Save2']);
        $data['get_Save3'] = $this->Grn_returns_model->GetselectUpdateSave3($id);
//        echo '<pre>';        print_r($data['get_Save3']);        exit();
        $data['get_Save4'] = $this->Grn_returns_model->GetselectUpdateSave4($id);
//   echo '<pre>';        print_r($data['get_Save4']);        exit();
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("grnr");
         $data['accountCmbData'] = $this->Grn_model->loadAccountCmb(); 
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['terms'] = $this->Customer_List_Model->loadTerms();
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        $userName = $_SESSION['session_user_data']['userName'];
		 $this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("grnr");
        $formName = 'pr';
        $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['to'] = $this->to1;

        $data['paymentsDone']   =   $this->Grn_returns_model->check_credits($data['get_Save1'][0]->id);
//        echo '<pre>'; print_r($data);exit();
//        $data['serialNo'] = $this->Grn_returns_model->GenarateSerialNo();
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
//        echo '<pre>'; print_r($data);exit();
//        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
//        $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
//        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
 //       $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList2();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('_MHP');
        $this->load->view('template/footer');
    }
}
