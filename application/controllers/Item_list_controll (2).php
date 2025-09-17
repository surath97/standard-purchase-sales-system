<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


defined('BASEPATH') OR exit('No direct script access allowed!');

class Item_list_controll extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Item_List_Model');
    }

    public function index() {
         if($this->viewper[0]->itemlist==1){
        $data['first_menu'] = 'master_table';
        $data['second_menu'] = 'Item_List';
//        $data['thired_menu'] = 'ledger';
        $data['item'] = $this->Item_List_Model->getItemList();
        $data['itemInactive'] = $this->Item_List_Model->getItemList_blocked();
        $data['all_items'] = $this->Item_List_Model->getAllItemsList();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Item_List_View');
        $this->load->view('template/footer');
         }else{
             $this->permissionError();
         }
    }

    public function getSubCmbData_update() {
//        echo 'hi';        exit();
        //$selected=  $this->input->post('selectText');
        $res = $this->Item_List_Model->getSubCmbData_update();
    }

    public function LoadItem_AddView() {
 if($this->saveper[0]->itemlist==1){
        $data['subItem'] = $this->Item_List_Model->getsubItem();
//        $data['billItem'] = $this->Item_List_Model->getBillItemComboWithSpace();
//       $array = explode(':',  $data);
//        echo '<pre>'; print_r($data);exit();

        $data['site'] = $this->Item_List_Model->getSiteList();
        $data['unit'] = $this->Item_List_Model->getUnitList();
        $data['class'] = $this->Item_List_Model->getClassList();
        $data['vender'] = $this->Item_List_Model->getVenderList();
        $data['asset'] = $this->Item_List_Model->getChartOfAccList();
//        $data
//        echo '<pre>';
//                print_r($data);exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Item_List_Add1');
        $this->load->view('template/footer');
 }else{
     $this->permissionError();
 }
    }

    public function selectUpdate($id) {
         if($this->viewper[0]->itemlist==1){
        $this->load->model('Item_List_Model');
        $data['site'] = $this->Item_List_Model->getSiteList();
        $data['unit'] = $this->Item_List_Model->getUnitList();
        $data['class'] = $this->Item_List_Model->getClassList();
        $data['vender'] = $this->Item_List_Model->getVenderList();
        $data['asset'] = $this->Item_List_Model->getChartOfAccList();
        $data['res'] = $this->Item_List_Model->GetselectUpdate($id);
        $data['res2'] = $this->Item_List_Model->GetselectUpdateList3($id);
        $data['res2lst'] = $this->Item_List_Model->GetselectUpdateList2($id);
		$data['onhandNew']=$this->Item_List_Model->getItemOnHand($res[0]->subName2);
             $data['sub_item']  = $this->Item_List_Model->item_sub_item($id);
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Item_List_Update'); 
        $this->load->view('template/footer');
         }else{
             $this->permissionError();
         }
    }

    public function additional_Info() {
         if($this->viewper[0]->itemlist==1){}else{die();}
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
             }else{$this->permissionError();}
        }
        if (!empty($update) && $update == 'update') {
            if($this->editper[0]->itemlist==1){
            $this->updateItem();
            }else{$this->permissionError();}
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
        if($this->editper[0]->itemlist==1){}else{die();}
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
         if($this->saveper[0]->itemlist==1){}else{die();}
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

    public function getSubCmbDataWithSpace() {
        $this->Item_List_Model->getSubCmbDataWithSpace();
    }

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
    
        public function print_itemlist() {
            if($this->viewper[0]->itemlist==1){
//          $data['first_menu'] = 'master_table';
//        $data['second_menu'] = 'ChatOf_Account';
//        $data['thired_menu'] = 'ledger';
//		$this->load->view('blank');
       //exit('hghfg');
       $this->load->model('Item_List_Model');
     $data['list'] = $this->Item_List_Model->loadItemListprint();
       
//       echo '<pre>';
//       print_r($data);
//       exit();
//        
$this->load->view('Item_list_print',$data);


          }else{
            $this->permissionError();
        }
        
//
//    [0] => stdClass Object
//        (
//            [Item Name] => Opening Balance
//            [Description] => 
//            [itemType] => Service
//            [on_hand] => 0
//            [Item] => Opening Balance
//            [subName2] => Opening Balance
//            [id] => 3
//            [Sales Price] => 0
//        )
 //CALL on_hand_for_list ORDER BY FIELD(itemType,'Service','Inventory Part','Non-Inventory Part','Assemble')
        
    }
    
    public function BlackList($id) {
        $this->Item_List_Model->blackListItem($id);
         redirect(base_url('Item_list_controll'));
    }

    public function SafeList($id) {
        $this->Item_List_Model->safeListItem($id);
         redirect(base_url('Item_list_controll'));
    }

    public function newPrint(){
//    exit('asd');
        $data['tabledata'] = $this->Item_List_Model->getItemListForExcel();
      //  $this->Item_List_Model->createEcel();
        $this->load->view('report/itemListReport', $data);
    }
}
