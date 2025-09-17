<?php
//exit('sdf');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatof_account_controll extends MY_Controller {

  function __construct() {
    parent::__construct();
    $this->load->model('Chatof_account_model');
    $this->load->model('Column_customize_model');
  }

  public function index() {
    
    if($this->viewper[0]->chartofaccounts==1){

      $data['first_menu'] = 'master_table';
      $data['second_menu'] = 'ChatOf_Account';

      $data['list'] = $this->Chatof_account_model->loadList();
      $data['accval'] = $this->Chatof_account_model->getAccValidation();
      $data['books'] = $this->Chatof_account_model->getAvailableBooks();
      $data['acc_list_cols'] = $this->Column_customize_model->get_columns_enabled('Account');

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('ChatOf_Account_View');
      $this->load->view('template/footer');
      //        $this->load->view('addChatOf_Account');
    }else{

      $this->permissionError();
    }
  }

  public function CheckAccountExist() {
    $name = $this->input->post('AccountName');
    $lveName = strtolower($name);
    //        echo $lveName;        exit();
    $res = $this->Chatof_account_model->getAccountName($lveName);
  }

  public function addAccount() {

    if($this->saveper[0]->chartofaccounts==1){
      $data['accval']=$this->Chatof_account_model->getAccValidation();
      $data['accpay']=array('Cash','Bank');
     
     
      $this->load->view('template/header',$data);
      $this->load->view('template/navigation');
      $this->load->view('ChatOf_Account_Add');
      $this->load->view('template/footer');
      // $this->load->view('addChatOf_Account');
    }else{
      $this->permissionError();
    }
  }

  public function getSubCmbData() {
    //        echo 'hi';        exit();
    //$selected=  $this->input->post('selectText');
    $res = $this->Chatof_account_model->getSubCmbData();
  }

  public function getSubCmbData_update() {
    //        echo 'hi';        exit();
    //$selected=  $this->input->post('selectText');
    $res = $this->Chatof_account_model->getSubCmbData_update();
  }

  public function getSubName() {
    $this->Chatof_account_model->getSubNameTo();
  }

  public function submitForm() {

    $save_new = $this->input->post('save_new');
    $submit = $this->input->post('submit');
    $update = $this->input->post('update');
    $remove = $this->input->post('remove');

    $active     = $this->input->post('active');
    $inactive   = $this->input->post('inactive');
    


    if (!empty($submit) && $submit == 'submit') {
      //            echo 'submit';
      //            exit('submit');
      if($this->saveper[0]->chartofaccounts==1){
        $this->addForm();
      }else{$this->permissionError();}
    } else if (!empty($update) && $update == 'update') {
      if($this->editper[0]->chartofaccounts==1){
        $this->updateForm();
      }else{$this->permissionError();}
      //            echo 'update'.$this->input->post('id_areaList');
    } else if (!empty($remove) && $remove == 'remove') {
      if($this->deleteper[0]->chartofaccounts==1){
        $this->removeForm();
      }else{$this->permissionError();}
      //            echo 'remove';
    } elseif (!empty($save_new) && $save_new == 'save_new') {
      if($this->saveper[0]->chartofaccounts==1){
        $this->SN_insertData();
      }else{$this->permissionError();}
    }else if (!empty($active) && $active == 'active') {
        if($this->editper[0]->chartofaccounts==1){}else{$this->permissionError();return false;}
        $this->Active_data();
    } else if (!empty($inactive) && $inactive == 'inactive') {
        if($this->editper[0]->chartofaccounts==1){}else{$this->permissionError();return false;}
        $this->Inactive_data();
    }
  }


  
  public function Active_data($id) {

    if($this->editper[0]->chartofaccounts==1){}else{$this->permissionError();return false;}
   // if ($this->validate_form('edit')) {
        $result = $this->Chatof_account_model->activeData($id);
        if ($result) {
            $this->session->set_flashdata("success_msg", "Activated Chart Account successfully!.");
            redirect(base_url('Chatof_account_controll'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Chatof_account_controll'));
        }

       // }
}

public function Inactive_data($id) {

    if($this->editper[0]->chartofaccounts==1){}else{$this->permissionError();return false;}
    //if ($this->validate_form('edit')) {
        $result = $this->Chatof_account_model->inactiveData($id);
        if ($result) {
            $this->session->set_flashdata("success_msg", "In-Activated Chart Account successfully!.");
            redirect(base_url('Chatof_account_controll'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Chatof_account_controll'));
        }

       // }
}

  //-------------------------------------------------------------------------------------------

  function get_currency(){

    $type =  $this->input->post("type");

    $data=$this->Chatof_account_model->gethomeCurrency();
  
    echo json_encode($data);

  }



  function LoadAddNewAccountView() {

    if($this->saveper[0]->chartofaccounts==1){

      $data['nbr'] = $this->Chatof_account_model->GetNumber();
      $data['accval']=$this->Chatof_account_model->getAccValidation();
      $data['books']=$this->Chatof_account_model->getAvailableBooks();
      $data['accpay']=array('Cash','Bank');
      

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('ChatOf_Account_Add');
      $this->load->view('template/footer');

    }else{
      $this->permissionError();
    }
  }

  public function SN_insertData() {
    if($this->saveper[0]->chartofaccounts==1){}else{die(); }
    if ($this->validate_form('insert')) {
      $check_box = $this->input->post('chkSubItm');
      if (isset($check_box) && $check_box == 'check_box') {
        $result = $this->Chatof_account_model->saveAccodingToSub();
        if ($result) {
          $this->session->set_flashdata("success_msg", "Submitted successfully!.");
          redirect(base_url('Chatof_account_controll/LoadAddNewAccountView'));
        } else {
          $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
          redirect(base_url('Chatof_account_controll/LoadAddNewAccountView'));
        }
      } else {
        //                echo 'sfdvsdvgf else';
        //        exit('hj');
        $result = $this->Chatof_account_model->addForm();
        //            echo "<pre>"; print_r($result);  exit();
        if ($result) {

          $this->session->set_flashdata("success_msg", "Submitted successfully!.");
          redirect(base_url('Chatof_account_controll/LoadAddNewAccountView'));
          //                $this->index();
        } else {
          //send error message to view
          $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
          //                    $this->LoadAddNewAccountView();
          redirect(base_url('Chatof_account_controll/LoadAddNewAccountView'));
        }
      }
    } else {
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      //            $this->LoadAddNewAccountView();
      redirect(base_url('Chatof_account_controll/LoadAddNewAccountView'));
    }
  }

  public function addForm() {
    //        exit('simple');
    if($this->saveper[0]->chartofaccounts==1){}else{die(); }
    if ($this->validate_form('insert')) {
      //            exit('v');
      $check_box = $this->input->post('chkSubItm');
      if (isset($check_box) && $check_box == 'check_box') {
        $result = $this->Chatof_account_model->saveAccodingToSub();
        if ($result) {

          $this->session->set_flashdata("success_msg", "Submitted successfully!.");
          redirect(base_url('Chatof_account_controll'));
          //                $this->index();
        } else {
          //send error message to view
          $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
          $this->LoadAddNewAccountView();
        }

        //                exit('yes');
      } else {
        //                echo 'sfdvsdvgf else';
        //        exit('hj');
        $result = $this->Chatof_account_model->addForm();
        //            echo "<pre>"; print_r($result);  exit('now exit');
        if ($result) {

          $this->session->set_flashdata("success_msg", "Submitted successfully!.");
          redirect(base_url('Chatof_account_controll'));
          //                $this->index();
        } else {
          //send error message to view
          $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
          $this->LoadAddNewAccountView();
        }
      }
    } else {
      //            echo validation_errors();
      //            exit('fghh');
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      $this->LoadAddNewAccountView();
    }
  }

  public function updateForm() {
    if($this->editper[0]->chartofaccounts==1){}else{die(); }
    $id = $this->input->post('no1');
    if ($this->validate_form('edit')) {
      //            echo 'kjg.kj';
      //            exit('g');
      $check_box = $this->input->post('chkSubItm');
      if (isset($check_box) && $check_box == 'check_box') {
        $result = $this->Chatof_account_model->updateCheckClick();
        if ($result) {
          //  echo 'cheak';
          //            exit('g');
          $this->session->set_flashdata("success_msg", "Updated successfully!.");
          //                    $this->index();
          redirect(base_url('Chatof_account_controll'));
        } else {
          //send error message to view
          $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
          //                    $this->index();
          redirect(base_url('Chatof_account_controll'));
        }
      } else {
        //                echo 'else cheak';
        //            exit('g');
        $result = $this->Chatof_account_model->updateFormCheckUnclick();

        //            echo "<pre>"; print_r($result);  exit('print res');
        if ($result) {

          $this->session->set_flashdata("success_msg", "Updated successfully!.");
          $this->index();
          //                    redirect(base_url('Chatof_account_controll'));
        } else {
          //send error message to view
          $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
          //                    $this->index();
          $this->selectUpdate($id);
          //                    redirect(base_url('Chatof_account_controll'));
        }
      }
    } else {
      //             echo validation_errors();
      //             exit('sdf');
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      //            $this->index();
      $this->selectUpdate($id);
    }
  }

  public function selectUpdate($id) {
    if($this->viewper[0]->chartofaccounts==1){

      $this->load->model('Chatof_account_model');
      $data['res'] = $this->Chatof_account_model->GetselectUpdate($id);

      //        $data['ans'] = $this->Chatof_account_model->GetParentAccounts();
      //         $result= $this->Chatof_account_model->GetselectUpdate();
      //        echo "<pre>"; print_r($data);  exit();
      $data['accval']=$this->Chatof_account_model->getAccValidation();

      $data['subOf']=$this->Chatof_account_model->getSubAccount($id);
      $data['subAccount']=$this->Chatof_account_model->get_sub_acc($id);
      $data['books']=$this->Chatof_account_model->getAvailableBooks();
      $data['accpay']=array('Cash','Bank');
      $data['currency']=$this->Chatof_account_model->gethomeCurrency();

      $this->load->view('template/header', $data);
      $this->load->view('template/navigation');
      $this->load->view('ChartOf_Account_update');
      $this->load->view('template/footer');
    }else{
      $this->permissionError();
    }
  }

  public function removeForm() {
    if($this->deleteper[0]->chartofaccounts==1){}else{die(); }
    if ($this->validate_form('remove')) {
      $result = $this->Chatof_account_model->removeForm();
      //            echo "<pre>"; print_r($result);  exit();
      if ($result) {

        $this->session->set_flashdata("success_msg", "Removed successfully!.");
        //                $this->index();
        redirect(base_url('Chatof_account_controll'));
      } else {
        //send error message to view
        $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
        //                $this->index();
        redirect(base_url('Chatof_account_controll'));
      }
    } else {
      // return to form.
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      //            $this->index();
      redirect(base_url('Chatof_account_controll'));
    }
  }

  function validate_form($status) {
    $name = $this->input->post('name');
    $this->load->library('form_validation');

    $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

    $accnum     =   $this->Chatof_account_model->getAccValidation();


    if ($status == 'insert') {
      //            exit('inse');

      if($accnum[0]->value==1){

        $this->form_validation->set_rules('userDifineNo', 'Number', 'required|trim|is_unique[chartaccount.userDifineNo]');
      }


      $this->form_validation->set_rules('account_type', 'Account Type', 'required|trim', array('required' => '* Account Type is requird'));
      $this->form_validation->set_rules('userDifineNo', 'Number', 'required|trim|integer', array('required' => '* Number Type is requird', 'integer' => '* Number must be contains only Numbers'));
      $this->form_validation->set_rules('name', 'Name', 'required|trim|is_unique[chartaccount.accountName]', array('is_unique' => '* This account name ' . $name . ' already exist')); //callback_is_account_exist_whenInsert
      //            $this->form_validation->set_rules('account_type', 'Account Type ', 'required|trim');
    }
    if ($status == 'edit') {
      //            exit('exit');
      if($accnum[0]->value==1){
        $this->form_validation->set_rules('userDifineNo', 'Number', 'required|trim|callback_is_userDefineNumberExist');
      }
      $this->form_validation->set_rules('name', 'Name', 'required|trim|callback_is_account_exist'); //callback_is_account_exist
      $this->form_validation->set_rules('userDifineNo', 'Number', 'required|trim|integer', array('required' => '* Number Type is requird', 'integer' => '* Number must be contains only Numbers'));
      //            $this->form_validation->set_rules('account_type', 'Account Type ', 'required|trim', array('required' => ' * Account Type for the Area was not found !.'));
    }
    if ($status == 'remove') {
      $this->form_validation->set_rules('name', 'Account Name', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
    }
    return $this->form_validation->run();
  }

  public function is_account_exist() {
    $name = $this->input->post('name');
    $id = $this->input->post('no1');
    //        echo $id.'<br>';
    //        echo $name.'<br>';
    //                exit();
    $result = $this->Chatof_account_model->is_account_exist($name, $id);
    if ($result) {
      // user exists
      $this->form_validation->set_message('is_account_exist', 'This account name' . $name . ' already exist');

      return FALSE;
    } else {
      return TRUE;
    }
  }
  public function is_userDefineNumberExist() {
    $userDifineNo = $this->input->post('userDifineNo');
    $id = $this->input->post('no1');
    //        echo $id.'<br>';
    //        echo $name.'<br>';
    //                exit();
    $result = $this->Chatof_account_model->is_userDefineNumberExist( $id);
    if ($result) {
      // user exists
      $this->form_validation->set_message('is_userDefineNumberExist', 'This number' . $userDifineNo . ' already exist');

      return FALSE;
    } else {
      return TRUE;
    }
  }

  //    public function is_account_exist_whenInsert() {
  //        $name = $this->input->post('name');
  ////        $id = $this->input->post('no1');
  //        $result = $this->Chatof_account_model->is_account_exist_whenInsert($name);
  //        if ($result) {
  //            // user exists
  //            $this->form_validation->set_message('is_account_exist_whenInsert', 'This account name' . $name . ' already exist');
  //
  //            return FALSE;
  //        } else {
  //            return TRUE;
  //        }
  //    }


  public function print_chartOfAccount() {
    if($this->viewper[0]->chartofaccounts==1){
      //          $data['first_menu'] = 'master_table';
      //        $data['second_menu'] = 'ChatOf_Account';
      //        $data['thired_menu'] = 'ledger';
      //		$this->load->view('blank');
      //exit('hghfg');
      $this->load->model('ChatOf_account_Model');
      $data['list'] = $this->Chatof_account_model->loadListprint();

      //       echo '<pre>';
      //       print_r($data);
      //       exit();
      //
      $this->load->view('Chart_of_account_print',$data);


    }else{
      $this->permissionError();
    }

  }
  public function newPrint(){
    //    exit('asd');
    $data['tabledata'] = $this->Chatof_account_model->getAccountListExport();
    //  $this->Item_List_Model->createEcel();
    $this->load->view('accountExport', $data);
  }



  
  /**
  * When creating this export functions there was no much security for XSS, That is why thise aliases created;
  * @var [type]
  * aliase = array('col' => 'db_column_name', 'name' => 'display label', value => 'Is check field by default')
  */
  private $db_aliases = array(
    'accountName' => array('col' => 'ca1.accountName', 'name' => 'Account Name', 'value' => true),
    'accountType' => array('col' => 'ca1.accountType', 'name' => 'Account Type', 'value' => true),
    'Description' => array('col' => 'ca1.Description', 'name' => 'Description', 'value' => true),
    'subName2' => array('col' => 'ca1.subName2', 'name' => 'With Sub Account', 'value' => true),
    'userDifineNo' => array('col' => 'ca1.userDifineNo', 'name' => 'Account No', 'value' => true),
  );


  public function get_data_to_export_preview()
  {
    if ($this->viewper[0]->chartofaccounts != 1) {
      $response['status'] = false;
      $response['message'] = 'You don\'t have permission to export customer list';
      echo json_encode($response);
      return false;
    }else {
      $select_string = '';
      foreach ($this->db_aliases as $key => $value) {
        $select_string .= 'IFNULL('.$this->db_aliases["{$key}"]['col'].', "")'. ' as '.$this->db->escape($key). ', ';
      }

      $result = $this->Chatof_account_model->get_to_export(array('limit' => 10, 'select_string' => $select_string));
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
      $response['title'] = 'Company Accounts List';
      $response['fields'] = $this->db_aliases;
      $response['col_style'] = array(
      );
      echo json_encode($response);
      return true;
    }
  }

  public function get_data_to_export($value = '')
  {
    if ($this->viewper[0]->chartofaccounts != 1) {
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
        $select_string .= 'IFNULL('.$this->db_aliases["{$key}"]['col'].', "")'. ' as '.$this->db->escape($key). ', ';
      }

      $result = $this->Chatof_account_model->get_to_export(array('to_export' => true, 'select_string' => $select_string));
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
      $response['title'] = 'Company Accounts List';
      $response['thead'] = $thead;
      $response['col_style'] = array(
      );
      $response['export_name'] = 'company_accounts_list_'.date('Y_m_d');
      echo json_encode($response);
      return true;
    }
  }

}

// end of class
