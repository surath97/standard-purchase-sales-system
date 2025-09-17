<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed!');

class Vender_list_control extends MY_Controller {

  function __construct() {
    parent::__construct();
    $this->load->model('Customer_list_model');
    $this->load->model('Vender_list_model');
    $this->load->model('Vendor_category_model');
    $this->load->model('Vendor_type_model');
    $this->load->model('Column_customize_model');
  }

  public function index() {

    if($this->viewper[0]->vendorlist==1){

      $data['first_menu'] = 'master_table';
      $data['second_menu'] = 'Vender_list';
      //        $data['thired_menu'] = 'ledger';
      $data['list'] = $this->Vender_list_model->loadVenderData();
      $data['Vendor_list_cols'] = $this->Column_customize_model->get_columns_enabled('Vendor');
      //echo "<pre>"; print_r($data); exit();

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Vender_list_view');
      $this->load->view('template/footer');

    }else{
      $this->permissionError();
    }
  }

  public function LoadVenderAddView() {

    if($this->saveper[0]->vendorlist==1){

      $data['currency'] = $this->Customer_list_model->loadCurrency();
      //          echo "<pre>"; print_r($data); exit();
      $data['terms'] = $this->Customer_list_model->loadTerms();
      //        $data['ref'] = $this->Customer_list_model->loadRef();

      $this->load->model("Preference_model");
      $this->load->model("Form_serial_model");
      $data['st'] =   $this->Preference_model->getVenCodeStatus();
      $data['serialNo']   =   $this->Form_serial_model->getRealSerialNumber("VendorNew");
      $data['site_list'] = $this->Customer_list_model->loadsitet();
      $data['class_list'] = $this->Customer_list_model->loadclassList();
      $data['vencat_list'] = $this->Vendor_category_model->loadList();
      $data['ventype_list'] = $this->Vendor_type_model->loadList();
      $data['currencylist']=$this->Customer_list_model->gethomeCurrency();
      $data['price_level'] = $this->Vender_list_model->loadPriceLevel();
      //print_r($data['st']);

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Vender_list_add');
      $this->load->view('template/footer');

    }else{
      $this->permissionError();

    }
  }

  public function get_vendor_serial(){
    $this->load->model("Form_serial_model");
    $serial =   $this->Form_serial_model->getRealSerialNumber("VendorNew");

    echo json_encode(array('serial'=>$serial));
  }

  public function submitForm() {
    $save_close = $this->input->post('save_close');
    $save_new = $this->input->post('save_new');
    $update = $this->input->post('update');
    $remove = $this->input->post('remove');
    $save_model_vender = $this->input->post('save');

    if (!empty($save_close) && $save_close == 'sv_c') {
      if($this->saveper[0]->vendorlist==1){
        $this->SC_insertData();
      }else{
        $this->permissionError();
      }

    } elseif (!empty($save_new) && $save_new == 'sv_nw') {
      if($this->saveper[0]->vendorlist==1){
        $this->SN_insertData();
      }else{
        $this->permissionError();
      }
    } elseif (!empty($update) && $update == 'update') {
      if($this->editper[0]->vendorlist==1){
        $this->updateData();
      }else{
        $this->permissionError();
      }
    } elseif (!empty($remove) && $remove == 'remove') {
      if($this->deleteper[0]->vendorlist==1){
        $this->removeData();
      }else{
        $this->permissionError();

      }
    }
    elseif (!empty($save_model_vender) && $save_model_vender == 'save_vender_model_de') {

      $this->save_model_vender();
    }
  }

  public function isVenderExist() {
    $this->Vender_list_model->isVenderExist();
  }
  public function isVenderCodeExist() {
    $this->Vender_list_model->isVenderCodeExist();
  }

  public function saveTermsPopup() {
    $this->Customer_list_model->saveTermsPopup();
  }

  //    public function saveRepPopup() {
  //        $this->Customer_list_model->saveRepPopup();
  //    }

  public function saveAddCurrencyPopup() {
    $this->Customer_list_model->saveAddCurrencyPopup();
  }

  public function SC_insertData() {
    if($this->saveper[0]->vendorlist==1){}else{die();}
    if ($this->validate_form('insert')) {
      $result = $this->Vender_list_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        redirect(base_url('Vender_list_control'));
        //                $this->index();
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        redirect(base_url('Vender_list_control/LoadVenderAddView'));
      }
    } else {
      //            echo validation_errors();
      //                        exit();
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadVenderAddView();
      //            redirect(base_url('Vender_list_control/LoadVenderAddView'));
    }
  }

  public function SN_insertData() {
    if($this->saveper[0]->vendorlist==1){}else{die();}
    if ($this->validate_form('insert')) {
      //             echo validation_errors();
      //                        exit();
      $result = $this->Vender_list_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->LoadVenderAddView();
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        //                $this->LoadCustomerView();
        redirect(base_url('Vender_list_control/LoadVenderAddView'));
      }
    } else {
      //            echo validation_errors();
      //                        exit();
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadVenderAddView();
      //            redirect(base_url('Vender_list_control/LoadVenderAddView'));
    }
  }

  public function updateData() {
    if($this->editper[0]->vendorlist==1){}else{die();}
    $cusID = $this->input->post('id');
    if ($this->validate_form('edit')) {

      $result = $this->Vender_list_model->updateData($cusID);

      if ($result) {
        $this->session->set_flashdata("success_msg", "Update successfully!.");
        redirect(base_url('Vender_list_control'));
        //                $this->index();
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        $this->selectUpdate($cusID);
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->selectUpdate($cusID);
      //            redirect(base_url('Customer_List_Control/selectUpdate($cusID")'));
    }
  }

  public function removeData() {
    if($this->deleteper[0]->vendorlist==1){}else{die();}
    $cusID = $this->input->post('id');
    //         echo '<pre>';print_r($cusID);exit();


    if ($this->validate_form('remove')) {
      $result = $this->Vender_list_model->removeData($cusID);
      //            print_r($result);
      //            exit('ff');
      if ($result) {

        $this->session->set_flashdata("success_msg", "Removed successfully!.");
        redirect(base_url('Vender_list_control'));
        //                    $this->index();

      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
        $this->selectUpdate($cusID);
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->selectUpdate($cusID);
    }
  }

  public function selectUpdate($id) {

    if(!isset($id)){
      $id1='';
    }else
    $id1=$id;

    if($this->viewper[0]->vendorlist==1){

      $this->load->model('Customer_list_model');

      $data['currency'] = $this->Customer_list_model->loadCurrency();
      $data['terms'] = $this->Customer_list_model->loadTerms();
      //        $data['ref'] = $this->Customer_list_model->loadRef();
      $data['ven1'] = $this->Vender_list_model->GetselectUpdate1($id1);
      $data['ven2'] = $this->Vender_list_model->GetselectUpdate2($id1);
      $data['ven3'] = $this->Vender_list_model->GetselectUpdate3($id1);
      $data['vencat_list'] = $this->Vendor_category_model->loadList();
      $data['ventype_list'] = $this->Vendor_type_model->loadList();

      $this->load->model("Preference_model");
      $data['st'] =   $this->Preference_model->getVenCodeStatus();

      $data['name_titles'] = array('Mr','Mrs','Miss','Dr');

    }else{
      $this->permissionError();
    }
    // print_r( $data['ven2']);

    $data['site_list'] = $this->Customer_list_model->loadsitet();
    $data['class_list'] = $this->Customer_list_model->loadclassList();

    //      echo "<pre>"; print_r($data);  exit();
    $data['currencylist']=$this->Customer_list_model->gethomeCurrency();
    $data['price_level'] = $this->Vender_list_model->loadPriceLevel();

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('Vender_list_update');
    $this->load->view('template/footer');
  }

  function validate_form($status) {
    $name =   $this->input->post('customer_mod_txt');
    $this->load->library('form_validation');

    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    //        if ($status == 'insert' || $status == 'edit') {
    //        echo $status;
    //                exit();
    if ($status == 'insert') {
      //            exit('sdf');
      $this->form_validation->set_rules('customer_mod_txt', 'Vendor Name', 'required|trim|is_unique[customerlist1.venderName]', array('is_unique' => 'This Vendor Name ' .$name. ' Already Exist .'));

      $this->load->model("Preference_model");
      $st =   $this->Preference_model->getVenCodeStatus();
      if($st[0]->value=="1"){
        $this->form_validation->set_rules('code_md_txt', 'code', 'required|trim|is_unique[customerlist1.cc]');
      }

      $this->form_validation->set_rules('venTypelist', 'Type', 'required|trim');
      $this->form_validation->set_rules('mPhone', 'Main Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('wPhone', 'Work Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('mobile', 'Mobile', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('Fac_md_txt', 'Fax', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      // $this->form_validation->set_rules('crid_lim', 'Credit Limit', 'trim|is_natural', array('is_natural' => 'Must contain positive numbers only'));
      //            $this->form_validation->set_rules('Email_md_txt', 'Email', 'required|trim');
      //            $this->form_validation->set_rules('phone_md_txt', 'Phone', 'required|trim');
    }
    if ($status == 'edit') {
      $this->form_validation->set_rules('customer_mod_txt', 'Vendor Name', 'required|trim|callback_has_name_already');
      $this->form_validation->set_rules('venType', 'Type', 'required|trim');
      $this->form_validation->set_rules('mPhone', 'Main Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('wPhone', 'Work Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('mobile', 'Mobile', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('Fac_md_txt', 'Fax', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      // $this->form_validation->set_rules('crid_lim', 'Credit Limit', 'trim|is_natural', array('is_natural' => 'Must contain positive numbers only'));
      //            $this->form_validation->set_rules('code', 'Code', 'required|trim');
      //            $this->form_validation->set_rules('email', 'Email', 'required|trim');
      //            $this->form_validation->set_rules('contact', 'Contact', 'required|trim');
      
    }
    if ($status == 'remove') {
      $this->form_validation->set_rules('customer_mod_txt', 'Vendor Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
    }
          //  echo $this->form_validation->run();
          //  exit();
    return $this->form_validation->run();
    //        exit();
  }
  public function has_name_already(){
    $name=   $this->input->post('customer_mod_txt');
    $id=   $this->input->post('id');
    $result= $this->Vender_list_model->is_Name_exist($name,$id);
    if ($result) {
      $this->form_validation->set_message('has_name_already', 'vendor name ' . $name . ' already exist  ');
      return FALSE;

    }  else {
      return TRUE;
    }

  }
  public function BlackList($id) {
    $data['heading'] = "This Vendor Has Been Successfully Black Listed";
    $data['content'] = "This Vendor cannot be in part of any transaction here after untill added back to safe list.";
    $data['id'] = $id;
    $data['logo'] = "ban";
    $this->Vender_list_model->blackListUser($id);
    redirect(base_url('Vender_list_control'));

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('success_msg');
    $this->load->view('template/footer');
  }

  public function SafeList($id) {
    $data['heading'] = "This Vendor Has Been Successfully Safe Listed";
    $data['content'] = "";
    $data['logo'] = "check-circle";
    $data['id'] = $id;
    $this->Vender_list_model->safeListUser($id);

    redirect(base_url('Vender_list_control'));

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('success_msg');
    $this->load->view('template/footer');
  }
  function loadInactiveVendorsView() {
    //        exit('sdffdfsd');
    $data['Vendor_list_cols'] = $this->Column_customize_model->get_columns_enabled('Vendor');
    $data['list'] = $this->Vender_list_model->listInactiveVendors();
    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('Vender_list_view2');
    $this->load->view('template/footer');
  }

  public function save_model_vender(){

    //this function use for insert vendors trough model
    //Develop by Lakmal
    //February, 23, 2017
    $result = $this->Vender_list_model->insertData();
  }

  public function isVenderCodeExist1() {
    $this->Vender_list_model->isVenderCodeExist1();
  }

  /**
  * When creating this export functions there was no much security for XSS, That is why thise aliases created;
  * @var [type]
  * aliase = array('col' => 'db_column_name', 'name' => 'display label', value => 'Is check field by default')
  */
  private $db_aliases = array(
    'code' => array('col' => 'customerlist1.cc', 'name' => 'Vendor Code', 'value' => true),
    'vendor_name' => array('col' => 'customerlist1.venderName', 'name' => 'Vendor Name', 'value' => true),
    'company_name' => array('col' => 'customerlist1.companyName', 'name' => 'Company name', 'value' => true),
    'main_phone' => array('col' => 'customerlist1.phone', 'name' => 'Main phone', 'value' => true),
    'work_phone' => array('col' => 'customerlist1.workPhone', 'name' => 'Work Phone', 'value' => true),
    'mobile' => array('col' => 'customerlist1.mobile', 'name' => 'Mobile Number', 'value' => true),
    'address' => array('col' => 'customerlist1.address', 'name' => 'Address', 'value' => true),
    // 'control_account' => array('col' => 'customerlist1.control_account', 'name' => 'Control Account', 'value' => true),
    'term' => array('col' => 'customerlist2.terms', 'name' => 'Term', 'value' => true),
    'vat_no' => array('col' => 'customerlist3.fild1', 'name' => 'VAT NO.', 'value' => true),
    'svat_no' => array('col' => 'customerlist3.fild2', 'name' => 'SVAT NO.', 'value' => true),
    'credit_limit' => array('col' => 'customerlist2.creditLimit', 'name' => 'Credit Limit', 'value' => true),
  );

  public function get_data_to_export_preview()
  {
    if ($this->viewper[0]->vendorlist != 1) {
      $response['status'] = false;
      $response['message'] = 'You don\'t have permission to export vendor list';
      echo json_encode($response);
      return false;
    }else {
      $select_string = '';
      foreach ($this->db_aliases as $key => $value) {
        $select_string .= 'IFNULL('.$this->db_aliases["{$key}"]['col'].', "")'. ' as '.$this->db->escape($key). ', ';
      }

      $result = $this->Vender_list_model->get_to_export(array('limit' => 10, 'select_string' => $select_string));
      if ($result['status'] == true) {
        $response['data'] = $result['data'];
      }else {
        $response['status'] = false;
        $response['message'] = $result['message'];
        echo json_encode($response);
        return false;
      }

      $response['status'] = true;
      $response['company'] = $this->companyInfo;
      $response['title'] = 'Company Vendor List';
      $response['fields'] = $this->db_aliases;
      $response['col_style'] = array(
        'main_phone' => array('halign' => 'center', ),
        'code' => array('halign' => 'center', ),
        'work_phone' => array('halign' => 'center'),
        'mobile' => array('halign' => 'center'),
        'credit_limit' => array('halign' => 'right'),
      );
      echo json_encode($response);
      return true;
    }
  }

  public function get_data_to_export($value = '')
  {
    if ($this->viewper[0]->vendorlist != 1) {
      $response['status'] = false;
      $response['message'] = 'You don\'t have permission to export vendor list';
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
        if ($key == 'credit_limit') {
          $select_string .= 'FORMAT(IFNULL('.$this->db_aliases["{$key}"]['col'].', "0"), 2)'. ' as '.$this->db->escape($key). ', ';
          continue;
        }
        $select_string .= 'IFNULL('.$this->db_aliases["{$key}"]['col'].', "")'. ' as '.$this->db->escape($key). ', ';
      }

      $result = $this->Vender_list_model->get_to_export(array('to_export' => true, 'select_string' => $select_string));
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
      $response['title'] = 'Company Vendor List';
      $response['thead'] = $thead;
      $response['col_style'] = array(
        'main_phone' => array('halign' => 'center', ),
        'code' => array('halign' => 'center', ),
        'work_phone' => array('halign' => 'center'),
        'mobile' => array('halign' => 'center'),
        'credit_limit' => array('halign' => 'right'),
      );
      $response['export_name'] = 'company_vendor_list_'.date('Y_m_d');
      echo json_encode($response);
      return true;
    }
  }

  public function get_currency_acc_customer(){
    $cur_name    =   $this->input->post("cur_name");
    $result      =   $this->Vender_list_model->get_currency_acc_customer($cur_name);

    // echo "<option></option>";

    foreach($result as $row){
        echo "<option value='".$row->subName2."'>".$row->subName2."</option>";
    }
}

public function get_currency_acc(){
  $cur_name    =   $this->input->post("cur_name");
  $result      =   $this->Vender_list_model->get_currency_acc($cur_name);

  // echo "<option></option>";

  foreach($result as $row){
      echo "<option value='".$row->subName2."'>".$row->subName2."</option>";
  }
}
}
