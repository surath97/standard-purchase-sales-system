<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
//exit('sdfsf');
defined('BASEPATH') OR exit('No direct script access allowed!');

class Customer_list_control extends MY_Controller {

  function __construct() {
    parent::__construct();
    $this->load->model('Customer_list_model');
    $this->load->model('Customer_type_model');
    $this->load->model('Customer_category_model'); 
    $this->load->model('Column_customize_model'); 
  }

  public function index() {
    if ($this->viewper[0]->customerlist == 1) {
      $data['first_menu'] = 'master_table';
      $data['second_menu'] = 'Customer_list';
      //        $data['thired_menu'] = 'ledger';
      $data['list'] = $this->Customer_list_model->listCustomer();
      $data['customer_list_cols'] = $this->Column_customize_model->get_columns_enabled('Customer');
      //echo "<pre>"; print_r($data); exit();
      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Customer_list_view');
      $this->load->view('template/footer');
    } else {
      $this->permissionError();
    }
  }

  public function LoadCustomerView() {

    if ($this->saveper[0]->customerlist == 1) {
      $data['currency'] = $this->Customer_list_model->loadCurrency();
      //          echo "<pre>"; print_r($data); exit();
      $data['terms'] = $this->Customer_list_model->loadTerms();
      $data['pl'] = $this->Customer_list_model->loadPriceLevel();
      $data['ref'] = $this->Customer_list_model->loadRef();
      $this->load->model("Preference_model");
      $data['st'] =   $this->Preference_model->getCusCodeStatus();

      $data['cusTypeList'] = $this->Customer_type_model->loadList();
      $data['area'] = $this->Customer_list_model->loadList();
      $data['site_list'] = $this->Customer_list_model->loadsitet();
      $data['class_list'] = $this->Customer_list_model->loadclassList();
      $data['cusCategList'] = $this->Customer_category_model->loadList();
      $data['currencylist']=$this->Customer_list_model->gethomeCurrency();
      $this->load->model("Form_serial_model");

      $data['serialNo']   =   $this->Form_serial_model->getRealSerialNumber("CustomerNew");

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Customer_list_add');
      $this->load->view('template/footer');
    } else {
      $this->permissionError();
    }
    
  }

  public function get_customer_serial(){
    $this->load->model("Form_serial_model");
    $serial =   $this->Form_serial_model->getRealSerialNumber("CustomerNew");

    echo json_encode(array('serial'=>$serial));
  }
  public function submitForm() {
    $save_close = $this->input->post('save_close');
    $save_new = $this->input->post('save_new');
    $update = $this->input->post('update');
    $remove = $this->input->post('remove');

    if (!empty($save_close) && $save_close == 'sv_c') {
      if ($this->saveper[0]->customerlist == 1) {
        $this->SC_insertData();
      } else {
        $this->permissionError();
      }
    } elseif (!empty($save_new) && $save_new == 'sv_nw') {
      if ($this->saveper[0]->customerlist == 1) {
        $this->SN_insertData();
      } else {
        $this->permissionError();
      }
    } elseif (!empty($update) && $update == 'update') {
      if ($this->editper[0]->customerlist == 1) {
        $this->updateData();
      } else {
        $this->permissionError();
      }
    } elseif (!empty($remove) && $remove == 'remove') {
      if ($this->deleteper[0]->customerlist == 1) {
        $this->removeData();
      } else {
        $this->permissionError();
      }
    }
  }

  public function isCustomerExist() {
    $this->Customer_list_model->isCustomerExist();
  }

  public function saveTermsPopup() {
    $this->Customer_list_model->saveTermsPopup();
  }

  public function saveRepPopup() {
    $this->Customer_list_model->saveRepPopup();
  }

  public function saveAddCurrencyPopup() {
    $this->Customer_list_model->saveAddCurrencyPopup();
  }

  public function saveCustomeradnew(){
      $this->Customer_list_model->saveCustomeradnew();
    //  echo json_encode($result);
  }

  public function SC_insertData() {
    if ($this->saveper[0]->customerlist == 1) {

    } else {
      die();
    }

    ///******** Check the customer code duplication********///
    $cusCodeValidate = $this->Customer_list_model->checkCusCode();
    if(count($cusCodeValidate)>0){
      $this->session->set_flashdata("error_msg", "Customer Code Duplicated. Please try again.");
      redirect(base_url('Customer_list_control/LoadCustomerView'));
      exit();
    }
    ///********End of Check the customer code duplication********///


    if ($this->validate_form('insert')) {
      $result = $this->Customer_list_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        //                $this->index();
        redirect(base_url('Customer_list_control'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        redirect(base_url('Customer_list_control'));
        //                redirect(base_url('Customer_list_control/LoadCustomerView'));
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadCustomerView();
      //            redirect(base_url('Customer_list_control/LoadCustomerView'));
    }
  }

  public function SN_insertData() {
    if ($this->saveper[0]->customerlist == 1) {

    } else {
      die();
    }

    ///******** Check the customer code duplication********///
    $cusCodeValidate = $this->Customer_list_model->checkCusCode();
    if(count($cusCodeValidate)>0){
      $this->session->set_flashdata("error_msg", "Customer Code Duplicated. Please try again.");
      redirect(base_url('Customer_list_control/LoadCustomerView'));
      exit();
    }
    ///********End of Check the customer code duplication********///

    if ($this->validate_form('insert')) {
      $result = $this->Customer_list_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        //                $this->LoadCustomerView();
        redirect(base_url('Customer_list_control/LoadCustomerView'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        redirect(base_url('Customer_list_control/LoadCustomerView'));
        //                redirect(base_url('Customer_list_control/LoadCustomerView'));
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadCustomerView();
    }
  }

  public function updateData() {
    if ($this->editper[0]->customerlist == 1) {

    } else {
      die();
    }
    $cusID = $this->input->post('id');
    if ($this->validate_form('edit')) {

      $result = $this->Customer_list_model->updateData($cusID);

      if ($result) {
        $this->session->set_flashdata("success_msg", "Updated successfully!.");
        //                $this->index();
        redirect(base_url('Customer_list_control'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        $this->selectUpdate($cusID);
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->selectUpdate($cusID);
      //            redirect(base_url('Customer_list_control/selectUpdate($cusID")'));
    }
  }

  public function removeData() {
    if ($this->deleteper[0]->customerlist == 1) {

    } else {
      die();
    }
    $cusID = $this->input->post('id');
    //         echo '<pre>';print_r($cusID);exit();


    if ($this->validate_form('remove')) {
      $result = $this->Customer_list_model->removeData($cusID);
      if ($result) {
        if ($result == '500') {
          $this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Customer because it is used in at least one transaction");
          $this->selectUpdate($cusID);
        } else {
          $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
          //                    $this->index();
          $this->selectUpdate($cusID);
        }
      } else {
        //send error message to view
        $this->session->set_flashdata("success_msg", "Removed successfully!.");
        //                 redirect(base_url('Customer_list_control'));
        $this->index();
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->selectUpdate($cusID);
    }
  }

  public function selectUpdate($id) {

    if ($this->viewper[0]->customerlist == 1) {

      $this->load->model('Customer_list_model');
      $data['currency'] = $this->Customer_list_model->loadCurrency();
      $data['terms'] = $this->Customer_list_model->loadTerms();
      $data['ref'] = $this->Customer_list_model->loadRef();
      $data['ven1'] = $this->Customer_list_model->GetselectUpdate1($id);
      $data['ven2'] = $this->Customer_list_model->GetselectUpdate2($id);
      $data['ven3'] = $this->Customer_list_model->GetselectUpdate3($id);
      $data['pl'] = $this->Customer_list_model->loadPriceLevel();
      $data['name_titles'] = array('Mr','Mrs','Miss','Dr');
      $data['site_list'] = $this->Customer_list_model->loadsitet();
      $data['class_list'] = $this->Customer_list_model->loadclassList();

      $data['cusTypeList'] = $this->Customer_type_model->loadList();
      $data['area'] = $this->Customer_list_model->loadList();
      $data['cusCategList'] = $this->Customer_category_model->loadList();
      
      $this->load->model("Preference_model");
      $data['st'] =   $this->Preference_model->getCusCodeStatus();

      $data['pl2'] = $this->Customer_list_model->GetPriceLevel($data['ven1'][0]->priceLevel);
      //      echo "<pre>"; print_r($data);  exit();
      
      $data['currencylist']=$this->Customer_list_model->gethomeCurrency();
      
      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('Customer_list_update');
      $this->load->view('template/footer');

    } else {
      $this->permissionError();
    }
  }

  function validate_form($status) {
    $this->load->library('form_validation');

    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    if ($status == 'insert') {
      //            exit('sdf');
      $this->form_validation->set_rules('customer_mod_txt', 'Customer Name', 'required|trim|callback_is_customer_exist_whenInsert');
      $this->load->model("Preference_model");
      $st =   $this->Preference_model->getCusCodeStatus();
      if($st[0]->value=="1"){
        $this->form_validation->set_rules('code_md_txt', 'code', 'required|trim|is_unique[vender1.cc]');
      }
      $this->form_validation->set_rules('selCusType', 'Customer Type', 'required|trim');
      $this->form_validation->set_rules('mPhone', 'Main Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('wPhone', 'Work Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('mobile', 'Mobile', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('Fac_md_txt', 'Fax', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      // $this->form_validation->set_rules('crid_lim', 'Credit Limit', 'trim|is_natural', array('is_natural' => 'Must contain positive numbers only'));
                //  $this->form_validation->set_rules('Email_md_txt', 'Email', 'required|trim');
                //  $this->form_validation->set_rules('phone_md_txt', 'Phone', 'required|trim');
    }
    if ($status == 'edit') {
      $this->form_validation->set_rules('customer_mod_txt', 'Customer Name', 'required|trim|callback_is_customer_exist|alpha_dash');
      $this->form_validation->set_rules('selCusType', 'Customer Type', 'required|trim');
      $this->form_validation->set_rules('mPhone', 'Main Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('wPhone', 'Work Phone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('mobile', 'Mobile', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      $this->form_validation->set_rules('Fac_md_txt', 'Fax', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
      // $this->form_validation->set_rules('crid_lim', 'Credit Limit', 'trim|is_natural', array('is_natural' => 'Must contain positive numbers only'));
      //            $this->form_validation->set_rules('contact_md_txt', 'contact', 'required|trim');
      //            $this->form_validation->set_rules('Email_md_txt', 'Email', 'required|trim');
      //            $this->form_validation->set_rules('phone_md_txt', 'Phone', 'required|trim');
    }
    if ($status == 'remove') {
      $this->form_validation->set_rules('customer_mod_txt', 'Customer Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
    }
    //        echo $this->form_validation->run();
    //        exit();
    return $this->form_validation->run();
    //        exit();
  }

  public function is_customer_exist() {
    $name = $this->input->post('customer_mod_txt');
    $id = $this->input->post('id');
    $result = $this->Customer_list_model->is_customer_exist($name, $id);
    if ($result) {
      // user exists
      $this->form_validation->set_message('is_customer_exist', 'This name' . $name . ' already exist');

      return FALSE;
    } else {
      return TRUE;

      //            $password = $this->input->post('password');
      //            $username = $this->input->post('username');
      //
      //            $this->form_validation->set_message('has_match', 'Invalid Username/password entered ' . $password . ' ' . $username);
      //            return false;
    }
  }

  public function is_customer_exist_whenInsert() {
    $name = $this->input->post('customer_mod_txt');
    //        $id = $this->input->post('id');
    $result = $this->Customer_list_model->is_customer_exist_whenInsert($name);
    if ($result) {
      // user exists
      $this->form_validation->set_message('is_customer_exist', 'This name' . $name . ' already exist');

      return FALSE;
    } else {
      return TRUE;

      //            $password = $this->input->post('password');
      //            $username = $this->input->post('username');
      //
      //            $this->form_validation->set_message('has_match', 'Invalid Username/password entered ' . $password . ' ' . $username);
      //            return false;
    }
  }

  public function BlackList($id) {
    $data['heading'] = "This Customer Has Been Successfully Black Listed";
    $data['content'] = "This Customer cannot be in part of any transaction here after untill added back to safe list.";
    $data['id'] = $id;
    $data['logo'] = "ban";
    $this->Customer_list_model->blackListUser($id);

    redirect(base_url('Customer_list_control'));
  }

  public function SafeList($id) {
    $data['heading'] = "This Customer Has Been Successfully Safe Listed";
    $data['content'] = "";
    $data['logo'] = "check-circle";
    $data['id'] = $id;
    $this->Customer_list_model->safeListUser($id);

    redirect(base_url('Customer_list_control'));
  }

  public function print_customerlist() {
    // if($this->viewper[0]->itemlist==1){

    if ($this->saveper[0]->customerlist == 1) {

      $data['list'] = $this->Customer_list_model->load_customer_Data();
      //    echo '<pre>';
      //     print_r($data);
      //     exit();

      $this->load->view('Customer_list_print', $data);
    }
  }

  ///*****Check cus code from ajax******//
  public function checkCodeAjax(){
    $cusCodeVali =  $this->Customer_list_model->checkCusCode();
    if(count($cusCodeVali)> 0 ){
      echo "exist";
    }else{
      echo "ok";
    }
  }

  /**
  * When creating this export functions there was no much security for XSS, That is why thise aliases created;
  * @var [type]
  * aliase = array('col' => 'db_column_name', 'name' => 'display label', value => 'Is check field by default')
  */
  private $db_aliases = array(
    'customer_code' => array('col' => 'customer_1.cc', 'name' => 'Customer Code', 'value' => true),
    'customer_name' => array('col' => 'customer_1.cusName', 'name' => 'Customer Name', 'value' => true),
    'company_name' => array('col' => 'customer_1.companyName', 'name' => 'Company name', 'value' => true),
    'main_phone' => array('col' => 'customer_1.phone', 'name' => 'Main phone', 'value' => true),
    'work_phone' => array('col' => 'customer_1.workPhone', 'name' => 'Work Phone', 'value' => true),
    'mobile' => array('col' => 'customer_1.mobile', 'name' => 'Mobile Number', 'value' => true),
    'address' => array('col' => 'customer_1.address', 'name' => 'Address', 'value' => true),
    // 'control_account' => array('col' => 'customer_1.control_account', 'name' => 'Control Account', 'value' => true),
    'term' => array('col' => 'customer_2.terms', 'name' => 'Term', 'value' => true),
    'rep' => array('col' => 'customer_2.rep', 'name' => 'Rep', 'value' => true),
    'price_level' => array('col' => 'priceLevel', 'name' => 'Price Level', 'value' => true),
    'vat_no' => array('col' => 'customer_3.fild1', 'name' => 'VAT NO.', 'value' => true),
    'svat_no' => array('col' => 'customer_3.fild2', 'name' => 'SVAT NO.', 'value' => true),
    'credit_limit' => array('col' => 'customer_3.creditLimit', 'name' => 'Credit Limit', 'value' => true),
  );

  public function get_data_to_export_preview()
  {
    if ($this->viewper[0]->customerlist != 1) {
      $response['status'] = false;
      $response['message'] = 'You don\'t have permission to export customer list';
      echo json_encode($response);
      return false;
    }else {
      $select_string = '';
      foreach ($this->db_aliases as $key => $value) {
        $select_string .= 'IFNULL('.$this->db_aliases["{$key}"]['col'].', "")'. ' as '.$this->db->escape($key). ', ';
      }

      $result = $this->Customer_list_model->get_to_export(array('limit' => 10, 'select_string' => $select_string));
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
      $response['title'] = 'Company Customer List';
      $response['fields'] = $this->db_aliases;
      $response['col_style'] = array(
        'customer_code' => array('halign' => 'center', ),
        'main_phone' => array('halign' => 'center', ),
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
    if ($this->viewper[0]->customerlist != 1) {
      $response['status'] = false;
      $response['message'] = 'You don\'t have permission to export customer list';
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

      $result = $this->Customer_list_model->get_to_export(array('to_export' => true, 'select_string' => $select_string));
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
      $response['title'] = 'Company Customer List';
      $response['thead'] = $thead;
      $response['col_style'] = array(
        'customer_code ' => array('halign' => 'center', ),
        'main_phone' => array('halign' => 'center', ),
        'work_phone' => array('halign' => 'center'),
        'mobile' => array('halign' => 'center'),
        'credit_limit' => array('halign' => 'right'),
      );
      $response['export_name'] = 'company_customer_list_'.date('Y_m_d');
      echo json_encode($response);
      return true;
    }
  }

   public function get_currency_acc_customer(){
        $cur_name    =   $this->input->post("cur_name");
        $result      =   $this->Customer_list_model->get_currency_acc_customer($cur_name);

        // echo "<option></option>";

        foreach($result as $row){
          echo "<option value='".$row->subName2."'>".$row->subName2."</option>";
        }
    }

}
