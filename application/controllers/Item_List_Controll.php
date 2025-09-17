<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
/*
 * Recoded by Lahiru Attanayaka.
 * March 15,2016
 * Main_test
 * ** */

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed!');

class Item_List_Controll extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Item_List_Model');
        $this->load->helper(array('form', 'url'));
    }

    public function index() {
        $data['all_items'] = $this->Item_List_Model->getItemList();

    //    $data__ = print_r($data, true);
    //     echo '<pre>';
    //     echo $data__;
    //     echo '</pre>';
    //     exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Item_List_View');
        $this->load->view('template/footer');
    }

    public function getData_assemble() {
        $this->Item_List_Model->getData_assemble();
    }

    public function getSubCmbData_update() {
//        echo 'hi';        exit();
        //$selected=  $this->input->post('selectText');
        $res = $this->Item_List_Model->getSubCmbData_update();
    }

    public function LoadItem_AddView($form = 'service') {
        if($this->saveper[0]->itemlist==1){
        }else{$this->permissionError();return false;}
        
        $data['form'] = $form;
        $data['subItem'] = $this->Item_List_Model->getsubItem();
        $data['service'] = $this->Item_List_Model->getService_data();
        $data['Nventory'] = $this->Item_List_Model->getNinventory_data();
        $data['Inventory'] = $this->Item_List_Model->getInventory_data();
        $data['cogs'] = $this->Item_List_Model->getcoa_cogs_data();
        $data['income'] = $this->Item_List_Model->getcoa_income_data();
        $data['assets_1'] = $this->Item_List_Model->getcoa_assets_data();
        $data['assemble'] = $this->Item_List_Model->getAssemble_data();
        // $array = explode(':',  $data);
        // echo '<pre>'; print_r($data);exit();
        $data['site'] = $this->Item_List_Model->getSiteList();
        $data['unit2'] = $this->Item_List_Model->getUnitList();
        // $data['unit'] = $this->Item_List_Model->getUnitMList();
        $data['class'] = $this->Item_List_Model->getClassList();
        $data['vender'] = $this->Item_List_Model->getVenderList();
        $data['asset'] = $this->Item_List_Model->getChartOfAccList();
        // $data['item_cat'] = $this->Item_List_Model->getItemCategories();
        // $data
        // echo '<pre>';
        // print_r($data);exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Item_List_Add1');
        $this->load->view('template/footer');
    }

    public function LoadItem_AddView2($form) {
        if($this->saveper[0]->itemlist==1){
        }else{$this->permissionError();return false;}
        
        $data['form'] = $form;
        $data['subItem'] = $this->Item_List_Model->getsubItem();
        $data['service'] = $this->Item_List_Model->getService_data();
        $data['Nventory'] = $this->Item_List_Model->getNinventory_data();
        $data['Inventory'] = $this->Item_List_Model->getInventory_data();
        $data['cogs'] = $this->Item_List_Model->getcoa_cogs_data();
        $data['income'] = $this->Item_List_Model->getcoa_income_data();
        $data['assets_1'] = $this->Item_List_Model->getcoa_assets_data();
        $data['assemble'] = $this->Item_List_Model->getAssemble_data();

        $data['site'] = $this->Item_List_Model->getSiteList();
        $data['unit2'] = $this->Item_List_Model->getUnitList();
        // $data['unit'] = $this->Item_List_Model->getUnitMList();
        $data['class'] = $this->Item_List_Model->getClassList();
        $data['vender'] = $this->Item_List_Model->getVenderList();
        $data['asset'] = $this->Item_List_Model->getChartOfAccList();
        $data['type_list'] = array('Petrol','Diesel','Kerosene') ;
        $data['item_cat'] = $this->Item_List_Model->getItemCategories();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Item_List_Add1');
        $this->load->view('template/footer');
    }

    public function selectUpdate($id,$del='') {
        if($this->viewper[0]->itemlist==1){
        }else{$this->permissionError();return false;}
          $this->load->model('Item_List_Model');
       
        $data['del']=$del;
        
   
        $data['subItem'] = $this->Item_List_Model->getsubItem();
        $data['service'] = $this->Item_List_Model->getService_data();
        $data['Nventory'] = $this->Item_List_Model->getNinventory_data();
        $data['Inventory'] = $this->Item_List_Model->getInventory_data();
        $data['cogs'] = $this->Item_List_Model->getcoa_cogs_data();
        $data['income'] = $this->Item_List_Model->getcoa_income_data();
        $data['assets_1'] = $this->Item_List_Model->getcoa_assets_data();
        $data['assemble'] = $this->Item_List_Model->getAssemble_data();
        $data['site'] = $this->Item_List_Model->getSiteList();
        // $data['unit'] = $this->Item_List_Model->getUnitMList();
        $data['unit2'] = $this->Item_List_Model->getUnitList();
        $data['class'] = $this->Item_List_Model->getClassList();
        $data['vender'] = $this->Item_List_Model->getVenderList();
        $data['asset'] = $this->Item_List_Model->getChartOfAccList();
        $data['res'] = $this->Item_List_Model->GetselectUpdate($id);
        $data['res2'] = $this->Item_List_Model->GetselectUpdateList3($id);
        $data['res2lst'] = $this->Item_List_Model->GetselectUpdateList2($id);
        $data['subs'] = $this->Item_List_Model->getsub($id);
        // $data['elements'] = $this->Item_List_Model->load_elements($id);
		$data['id']=$id;
		// $data['onhandNew']=$this->Item_List_Model->getItemOnHand($data['res'][0]->subName2);
        $data['sub_item']  = $this->Item_List_Model->item_sub_item($id);
        // $data['item_cat'] = $this->Item_List_Model->getItemCategories();
		
        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Item_List_Update');
        $this->load->view('template/footer');
    }

    public function additional_Info() {
        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('Item_List_Additional_info');
        $this->load->view('template/footer');
    }

    public function submitForm() {

        


        $insert = $this->input->post('submit');
        $update = $this->input->post('update');

        if (!empty($insert) && $insert == 'submit') {
            if($this->saveper[0]->itemlist==1){
                $this->addItem();
            }else{$this->permissionError();return false;}
        }
        if (!empty($update) && $update == 'update') {
            if($this->editper[0]->itemlist==1){
                $this->updateItem();
            }else{$this->permissionError();return false;}
        }
    }

    public function getSubCmbData() {
        $this->Item_List_Model->getSubCmbData();
    }

    public function getsetChartOfAccount() {
        $this->Item_List_Model->getsetChartOfAccount();
    }

    public function getBill_OtherDetails() {
        $this->Item_List_Model->getBill_OtherDetails();
//       echo "<pre>";       print_r($res);  exit();
    }

    public function updateItem() {
        $id = $this->input->post('id');
        if ($this->validate_form('edit')) {

            $result = $this->Item_List_Model->updateItem();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Item_list_controll'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadItem_AddView();
        }
    }

    public function addItem() {
//          echo "<pre>";  echo 'dilan mbs';  exit();
        if ($this->validate_form('insert')) {
//            echo "<pre>";  echo 'dilan mbs Validd';  exit();
            $result = $this->Item_List_Model->setItems();
//             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Item_list_controll'));
//                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadItem_AddView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadItem_AddView();
        }
    }

//    public function getSubCmbDataWithSpace() {
//        $this->Item_List_Model->getSubCmbDataWithSpace();
//    }

    public function getAccountCmbDataWithSpace() {
        $this->Item_List_Model->getAccountCmbDataWithSpace();
    }

    public function getBillItemComboWithSpace() {
        $this->Item_List_Model->getBillItemComboWithSpace();
    }

    function validate_form($status) {

        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
//            $this->form_validation->set_rules('no1', 'Number', 'required|trim|is_unique[chartaccount.number]');
            $this->form_validation->set_rules('name', 'Name', 'required|trim|is_unique[edititemlist1.itemName]');
//            $this->form_validation->set_rules('account_type', 'Account Type ', 'required|trim');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('name', 'Name', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id_areaList', 'Id AreaList', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
        return $this->form_validation->run();
    }

    /*
     * Updated By Lahiru Attanayaka.
     * March 09 ,2016
     *  
     * ** */

    public function submitForm_Assembly() {

        $result = $this->Item_List_Model->submitForm_Assembly();
//             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            redirect(base_url('Item_list_controll'));
//                $this->index();
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            $this->LoadItem_AddView();
        }
    }

    public function submitForm_service() {
        if($this->saveper[0]->itemlist==1){
        }else{$this->permissionError();return false;}

        if ($this->validate_form_service('insert')) {
            $result = $this->Item_List_Model->submitForm_service();
//             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $sv_new=$this->input->post("sv_new");
                if($sv_new=="sv_new"){
                    $this->LoadItem_AddView2('service');
                }else {
                    redirect(base_url('Item_list_controll'));
                }
//                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadItem_AddView2('service');
            }
        } else {
//            echo validation_errors();
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadItem_AddView2('service');
        }
    }

    function validate_form_service($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' ) {
//            exit('sdf');
            $this->form_validation->set_rules('name', 'Item Name / Number', 'trim|required|is_unique[edititemlist1.itemName]', array('is_unique' => 'This  Item Already Exist .'));
            $this->form_validation->set_rules('acc', 'Account', 'required|trim');
//            $this->form_validation->set_rules('assetAccount', 'Asset Account', 'required|trim');
//            $this->form_validation->set_rules('costAccount', 'COGS Account', 'required|trim');
//            $this->form_validation->set_rules('incomeAccount', 'Income Account', 'required|trim');
        }
        if ( $status == 'edit' || $status == 'remove') {
//            exit('sdf');
            $this->form_validation->set_rules('name', 'Item Name / Number', 'trim|required|callback_is_serviceName_exist');
            $this->form_validation->set_rules('acc', 'Account', 'required|trim');
//            $this->form_validation->set_rules('assetAccount', 'Asset Account', 'required|trim');
//            $this->form_validation->set_rules('costAccount', 'COGS Account', 'required|trim');
//            $this->form_validation->set_rules('incomeAccount', 'Income Account', 'required|trim');
        }
        return $this->form_validation->run();
    }

    public function is_serviceName_exist() {
         
        $name = $this->input->post('name');
        $id = $this->input->post('id_edit');
        $result = $this->Item_List_Model->is_itemName_exist($name,$id);
        if ($result) {
            // user exists
            $this->form_validation->set_message('is_serviceName_exist', 'This service name ' . $name . ' already exist');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function submitForm_NVentory() {

//===============checked the NON IN. item number or name is duplicated or not==========
        $checkNonInName = $this->Item_List_Model-> checkNonInNum();
        if($checkNonInName){
            $this->session->set_flashdata("error_msg", "Item Name is Duplicated!.");
            $this->LoadItem_AddView();
        }
//===============checked the NON IN. item number or name is duplicated or not==========

        $result = $this->Item_List_Model->submitForm_NVentory();
//             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            $sv_new=$this->input->post("sv_new");
            if($sv_new=="sv_new"){
                $this->LoadItem_AddView2('non_inventory');
            }else {
                redirect(base_url('Item_list_controll'));
            }
//                $this->index();
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            $this->LoadItem_AddView();
        }
    }

    public function submitForm_Inventory() {

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if($this->saveper[0]->itemlist==1){
        }else{$this->permissionError();return false;}

        if (!empty($_FILES['filePhoto']['name'])) {
            $name = $this->input->post('name');
            $imgname = date('Y-m-d') . preg_replace('/\s+/', '_', $name) . preg_replace('/\s+/', '_', $_FILES['filePhoto']['name']);
            $config['upload_path'] = './assets/img/item_images/';
            $config['allowed_types'] = 'bmp|jpeg|jpg|png';
            $config['file_name'] = $imgname;
            $config['overwrite'] = TRUE;
            $config['max_size'] = 0;
            $field = 'filePhoto';
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('filePhoto')) {
                $error = array('error' => $this->upload->display_errors());
            //    $result = $this->Item_List_Model->submitForm_Inventory();
            } else {
                $data = array('upload_data' => $this->upload->data());
            }
        }
		$submit=$this->input->post("submit");
		$sv_new=$this->input->post("sv_new");
		
        if ($this->validate_form_Inventory('insert')) {
            $result = $this->Item_List_Model->submitForm_Inventory();
            //             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
            if ($result) {
	
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
				if($sv_new=="sv_new"){
					$this->LoadItem_AddView2('inventory');
				}else{
                redirect(base_url('Item_list_controll'));
					
				}
                //                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadItem_AddView2('inventory');
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadItem_AddView2('inventory');
        }
    }

    function validate_form_Inventory($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' || $status == 'remove') {
//            exit('sdf');
            $this->form_validation->set_rules('name', 'Item Name / Number', 'required|trim|callback_is_itemName_exist');
            $this->form_validation->set_rules('percost', 'Cost', 'required|trim');
            $this->form_validation->set_rules('assetAccount', 'Asset Account', 'required|trim');
            $this->form_validation->set_rules('costAccount', 'COGS Account', 'required|trim');
            $this->form_validation->set_rules('incomeAccount', 'Income Account', 'required|trim');
        }
//       
        if ($status == 'edit') {
//            exit('sdf');
            $this->form_validation->set_rules('name', 'Item Name / Number', 'required|trim|callback_is_itemName_exist');
            $this->form_validation->set_rules('percost', 'Cost', 'required|trim');
            $this->form_validation->set_rules('assetAccount', 'Asset Account', 'required|trim');
            $this->form_validation->set_rules('costAccount', 'COGS Account', 'required|trim');
            $this->form_validation->set_rules('incomeAccount', 'Income Account', 'required|trim');
        }
//       
        return $this->form_validation->run();
//       
    }
     public function is_itemName_exist() {
         
        $name = $this->input->post('name');
        $id = $this->input->post('id_edit');
        $result = $this->Item_List_Model->is_itemName_exist($name,$id);
        if ($result) {
            // user exists
            $this->form_validation->set_message('is_itemName_exist', 'This item name ' . $name . ' already exist');

            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function updateForm_service() {
        if($this->editper[0]->itemlist==1){
        }else{$this->permissionError();return false;}
        $id = $this->input->post('id_edit');
        if ($this->validate_form_service('edit')) {
            $result = $this->Item_List_Model->updateForm_service($id);
//                             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Item_list_controll'));
                //                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($id);
        }
    }
     public function updateForm_discount() {
        $id = $this->input->post('id_edit');
        if ($this->validate_form_service('edit')) {
            $result = $this->Item_List_Model->updateForm_discount($id);
//                             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Item_list_controll'));
                //                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($id);
        }
    }
    public function updateForm_Inventory() {
        if($this->editper[0]->itemlist==1){
        }else{$this->permissionError();return false;}
        $name = $this->input->post('name');
        if (!empty($_FILES['filePhoto']['name'])) {
            $imgname = date('Y-m-d') . preg_replace('/\s+/', '_', $name) . preg_replace('/\s+/', '_', $_FILES['filePhoto']['name']);
            $config['upload_path'] = './assets/img/item_images/';
            $config['allowed_types'] = 'bmp|jpeg|jpg|png';
            $config['file_name'] = $imgname;
            $config['overwrite'] = TRUE;
            $config['max_size'] = 0;
            $field = 'filePhoto';
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('filePhoto')) {
                $error = array('error' => $this->upload->display_errors());
                $result = $this->Item_List_Model->updateForm_Inventory();
            } else {
                $data = array('upload_data' => $this->upload->data());
            }
        }
        $id = $this->input->post('id_edit');
        
//                     echo "<pre>";             print_r($_POST); echo 'dilan mbs'; exit();
        if ($this->validate_form_Inventory('edit')) {
            $result = $this->Item_List_Model->updateForm_Inventory($id);
            if ($result===true) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Item_list_controll'));
                //                $this->index();
            } elseif ($result=="Foreign key error") {
                //send error message to view
                $this->session->set_flashdata("error_msg", "This item already used for transactions. Cannot change item name.");
                $this->selectUpdate($id);
            }else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($id);
        }    
    }

    public function updateForm_NVentory() {
        if($this->editper[0]->itemlist==1){
        }else{$this->permissionError();return false;}
        $id = $this->input->post('id_edit');
        $result = $this->Item_List_Model->updateForm_NVentory($id);
        //             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            redirect(base_url('Item_list_controll'));
            //                $this->index();
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            $this->LoadItem_AddView();
        }
    }

    public function updateForm_Assembly() {
        $id = $this->input->post('id_edit');
        $result = $this->Item_List_Model->updateForm_Assembly($id);
        //             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
        if ($result) {

            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            redirect(base_url('Item_list_controll'));
            //                $this->index();
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            $this->LoadItem_AddView();
        }
    }
    // =========================================================================================================================
    
    public function submitForm_discount() {
        if ($this->validate_form_service('insert')) {
            $result = $this->Item_List_Model->submitForm_discount();
//             echo "<pre>";             print_r($result); echo 'dilan mbs'; exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Item_list_controll'));
//                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadItem_AddView('discount');
            }
        } else {
//            echo validation_errors();
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadItem_AddView('discount');
        }
    }

    function validate_form_discount($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' ) {
//            exit('sdf');
            $this->form_validation->set_rules('name', 'Item Name / Number', 'trim|required|is_unique[edititemlist1.itemName]', array('is_unique' => 'This  Item Already Exist .'));
            $this->form_validation->set_rules('acc', 'Account', 'required|trim');
//            $this->form_validation->set_rules('assetAccount', 'Asset Account', 'required|trim');
//            $this->form_validation->set_rules('costAccount', 'COGS Account', 'required|trim');
//            $this->form_validation->set_rules('incomeAccount', 'Income Account', 'required|trim');
        }
        if ( $status == 'edit' || $status == 'remove') {
//            exit('sdf');
            $this->form_validation->set_rules('name', 'Item Name / Number', 'trim|required|callback_is_discountName_exist');
            $this->form_validation->set_rules('acc', 'Account', 'required|trim');
//            $this->form_validation->set_rules('assetAccount', 'Asset Account', 'required|trim');
//            $this->form_validation->set_rules('costAccount', 'COGS Account', 'required|trim');
//            $this->form_validation->set_rules('incomeAccount', 'Income Account', 'required|trim');
        }
        return $this->form_validation->run();
    }

    public function is_discountName_exist() {
         
        $name = $this->input->post('name');
        $id = $this->input->post('id_edit');
        $result = $this->Item_List_Model->is_itemName_exist($name,$id);
        if ($result) {
            // user exists
            $this->form_validation->set_message('is_discountName_exist', 'This service name ' . $name . ' already exist');
            return FALSE;
        } else {
            return TRUE;
        }
    }
    public function checkItemCode() {
        $name=$_POST['name'];
         $this->Item_List_Model->checkItemCode($name);
    }
     public function Delete($id) {
        if($this->deleteper[0]->itemlist==1){
        }else{$this->permissionError();return false;}
             $this->load->model('Item_List_Model');
               $rs=  $this->Item_List_Model->deleteData($id);
               if($rs){
                $this->session->set_flashdata("success_msg", "Deleted successfully!.");
               $this->index();
               }else{
                   //selectUpdate 
                   $del='cannot';
                   $this->selectUpdate($id,$del);
               }
       
    }

    //============Check the Non Inventary item Name is duplicated or no==========this using ajax in Item_list_Add1 view
    public function checkNonInNameDup(){
        $checkItemName = $this->Item_List_Model->checkNonInNum();
        if($checkItemName){
            echo 'exist';
        }else{
            echo 'ok';
        }
    }

    private $db_aliases = array(
        'item_code' => array('col' => 'item_1.itemName', 'name' => 'Item Code', 'value' => true),
        'per_description' => array('col' => 'item_1.perDescription', 'name' => 'Purchase Discription', 'value' => true),
        'sales_description' => array('col' => 'item_2.salesDescription', 'name' => 'Sales Discription', 'value' => true),
        'income_account' => array('col' => 'item_2.salesAccount', 'name' => 'Income Account', 'value' => true),
        'asset_account' => array('col' => 'item_2.inventyAccount', 'name' => 'Asset Account', 'value' => true),
        'cogs_account' => array('col' => 'item_1.perAccount', 'name' => 'COGS Account', 'value' => true),
        'unit' => array('col' => 'item_1.unitOfMesher', 'name' => 'Unit', 'value' => true),
        'cost' => array('col' => 'item_1.percost', 'name' => 'Purchase Price', 'value' => true),
        'price' => array('col' => 'item_2.salesPrice', 'name' => 'Sales Price', 'value' => true),
        'reorder_level' => array('col' => 'item_2.inventaryLable', 'name' => 'Reorder Level', 'value' => true),
        'vendor' => array('col' => 'item_1.perVender', 'name' => 'Vendor', 'value' => true),
        'man_part_number' => array('col' => 'item_1.manuPatNo', 'name' => 'Manufacture Part Number', 'value' => true),
        'item_catergory' => array('col' => 'item_1.itemCat', 'name' => 'Item Catergory', 'value' => true),

        'item_code' => array('col' => 'item_1.itemName', 'name' => 'Item Code', 'value' => true),
        'per_description' => array('col' => 'item_1.perDescription', 'name' => 'Purchase Discription', 'value' => true),
        'sales_description' => array('col' => 'item_2.salesDescription', 'name' => 'Sales Discription', 'value' => true),
        'income_account' => array('col' => 'item_2.salesAccount', 'name' => 'Income Account', 'value' => true),
        'asset_account' => array('col' => 'item_2.inventyAccount', 'name' => 'Asset Account', 'value' => true),
        'cogs_account' => array('col' => 'item_1.perAccount', 'name' => 'COGS Account', 'value' => true),
        'unit' => array('col' => 'item_1.unitOfMesher', 'name' => 'Unit', 'value' => true),
        'cost' => array('col' => 'item_1.percost', 'name' => 'Purchase Price', 'value' => true),
        'price' => array('col' => 'item_2.salesPrice', 'name' => 'Sales Price', 'value' => true),
        'reorder_level' => array('col' => 'item_2.inventaryLable', 'name' => 'Reorder Level', 'value' => true),
        'vendor' => array('col' => 'item_1.perVender', 'name' => 'Vendor', 'value' => true),
        // 'Barcode' => array('col' => 'item_1.manuPatNo', 'name' => 'Barcode / Manufacture Part Number', 'value' => true),
        'item_catergory' => array('col' => 'item_1.itemCat', 'name' => 'Item Catergory', 'value' => true),

        'sub_item_of' => array('col' => '(SELECT itemName FROM edititemlist1 WHERE id = item_1.subtimeOF)', 'name' => 'Sub Item Of', 'value' => true),
        'site' => array('col' => 'item_1.site', 'name' => 'Site', 'value' => true),
        'class' => array('col' => 'item_1.class', 'name' => 'Class', 'value' => true),
        'serialized' => array('col' => 'item_1.serialized', 'name' => 'Serialized', 'value' => true),
        'reorder_min' => array('col' => 'item_2.inventaryLable', 'name' => 'ReOrder Point(Min)', 'value' => true),
        'reorder_max' => array('col' => 'item_2.Reorder_Max', 'name' => 'ReOrder Point(Max)', 'value' => true),
        'active' => array('col' => 'item_1.blacklisted', 'name' => 'Active Status', 'value' => true),

    );
    public function get_data_to_export_preview()
    {
        if ($this->exportper[0]->itemlist != 1  && 1==2) {
            $response['status'] = false;
            $response['message'] = 'You don\'t have permission to export item list';
            echo json_encode($response);
            return false;
        } else {
            $select_string = '';
            foreach ($this->db_aliases as $key => $value) {
                if ($key == 'cost' || $key == 'price' || $key == 'reorder_level') {
                    $select_string .= 'FORMAT(IFNULL(' . $this->db_aliases["{$key}"]['col'] . ', "0.00"), 2)' . ' as ' . $this->db->escape($key) . ', ';
                    continue;
                }
                $select_string .= 'IFNULL(' . $this->db_aliases["{$key}"]['col'] . ', "")' . ' as ' . $this->db->escape($key) . ', ';
            }

            $result = $this->Item_List_Model->get_to_export(array('limit' => 10, 'select_string' => $select_string));
            if ($result['status'] == true) {
                $response['data'] = $result['data'];
            } else {
                $response['status'] = false;
                $response['message'] = $result['message'];
                echo json_encode($response);
                return false;
            }

            $response['status'] = true;
            $response['company'] = $this->companyInfo;
            $response['title'] = 'Company Item List';
            $response['fields'] = $this->db_aliases;
            $response['col_style'] = array(
                'item_code' => array('halign' => 'left',),
                'cost' => array('halign' => 'right'),
                'price' => array('halign' => 'right'),
                'reorder_level' => array('halign' => 'right'),
            );
            echo json_encode($response);
            return true;
        }
    }

        public function get_data_to_export($value = '')
    {
        if ($this->exportper[0]->itemlist != 1 && 1==2) {
            $response['status'] = false;
            $response['message'] = 'You don\'t have permission to export item list';
            echo json_encode($response);
            return false;
        }else {
            $input_data = json_decode($this->input->post('data'));
            if (empty($input_data->fields)) {
                $response['status'] = false;
                $response['message'] = 'Please select at least one field to export data.!';
                echo json_encode($response);
                return false;
            }
            $select_string = '';
            $thead = array();

            foreach ($input_data->fields as $key => $value) {
                array_push($thead, array('header' => $this->db_aliases["{$key}"]['name'], 'dataKey'=> $key));
                if ($key == 'cost' || $key == 'price' || $key == 'reorder_level') {
                    $select_string .= 'FORMAT(IFNULL('.$this->db_aliases["{$key}"]['col'].', "0.00"), 2)'. ' as '.$this->db->escape($key). ', ';
                    continue;
                }
                $select_string .= 'IFNULL('.$this->db_aliases["{$key}"]['col'].', "")'. ' as '.$this->db->escape($key). ', ';
            }

            $result = $this->Item_List_Model->get_to_export(array('select_string' => $select_string));
            if ($result['status']) {
                $response['tbody'] = $result['data'];
            }else {
                $response['status'] = $result['status'];
                $response['message'] = $result['message'];
                echo json_encode($response);
                return false;
            }

            $response['status'] = true;
            $response['company'] = $this->companyInfo;
            $response['title'] = 'Company Item List';
            $response['thead'] = $thead;
            $response['col_style'] = array(
                'item_code' => array('halign' => 'left', ),
                'cost' => array('halign' => 'right'),
                'price' => array('halign' => 'right'),
                'reorder_level' => array('halign' => 'right'),
            );
            $response['export_name'] = 'company_item_list_'.date('Y_m_d');
            echo json_encode($response);
            return true;
        }
    }

    public function BlackList($id) {
        $this->Item_List_Model->blackListItem($id);
         redirect(base_url('Item_list_controll'));
    }

    //============End Check the Non Inventary item Name is duplicated or no==

}
