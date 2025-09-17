<?php
/*
* Developer : Thiwanka Sandaruwan.
* Date : 2016-02-18
*/


if (!defined('BASEPATH'))
exit('No direct script access allowed!!!!!');

class Mycompany_model extends CI_Model {

  public function __construct() {
    parent::__construct();
  }

  public function listCompany() {
    $sql = $this->db->get("company");
    return $sql->result();
  }

  public function insertData() {
    $config['upload_path'] = 'assets/img/logo/';
    $config['allowed_types'] = 'jpg|jpeg';
    $config['max_size']    = '5000';
    $config['overwrite'] = TRUE;

    $new_name = 'mislogo';
    $config['file_name'] = $new_name;

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('filename'))
    {
      $upload_error = array('error' => $this->upload->display_errors());
    }
    else
    {
      // case - success
      $upload_data = $this->upload->data();
      $data['success_msg'] = '<div class="alert alert-success text-center">Your file <strong>' . $upload_data['file_name'] . '</strong> was successfully uploaded!</div>';

    }
    $company =$this->input->post('company_md_txt');

    $ses_user_data = array(
      'comName' => $company,

    );
    $this->session->set_userdata('session_user_data',$ses_user_data);

    $id = 0;
    $this->db->trans_start();
    $data = array(
      'comName' => $this->input->post('company_md_txt'),
      'legalName' => $this->input->post('legal_md_txt'),
      'address' => $this->input->post('address_md_txt'),
      'phone' => $this->input->post('phone_md_txt'),
      'fax' => $this->input->post('fax_md_txt'),
      'email' => $this->input->post('email_md_txt'),
      'web' => $this->input->post('web_md_txt'),
      'month' => $this->input->post('financial_md_txt'),
      'country' => $this->input->post('country_md_txt'),
      'currency' => $this->input->post('currency_md_txt'),
      'logo' => $this->input->post('logo'),
      'tinNo' => $this->input->post('tin_no'),
      'companyCode' => $this->input->post('txtComCode'),
      'vatNo' => $this->input->post('vat_no'),
      'svatNo' => $this->input->post('svat_no'),
      'brNo' => $this->input->post('br_no'),
      'com_vat' => $this->input->post('com_vat'),
      'com_nbt' => $this->input->post('com_nbt'),
    );


    $this->db->insert('company',$data);
    $id = $this->db->insert_id();

    return $this->db->trans_complete();
  }

  public function GetselectUpdate($id) {
    return $this->db->where('id',$id)->get("company")->result();
  }


  public function updateData($cusID) {
    $config['upload_path'] = 'assets/img/logo/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']    = '5000';
    $config['overwrite'] = TRUE;

    $logo_name = '';
    if (!empty($_FILES['filename']['name'])) {

      $name = $_FILES['filename']['name'];
      $ext = end((explode(".", $name)));

      $logo_name = uniqid().'_'.str_replace(' ', '_', strtolower($this->input->post('company_md_txt'))).'.'.$ext;
      $config['file_name'] = $logo_name;

      $this->load->library('upload', $config);

      if (!$this->upload->do_upload('filename'))
      {
        $upload_error = array('error' => $this->upload->display_errors());
      }
      else
      {
        $upload_data = $this->upload->data();
        $data['success_msg'] = '<div class="alert alert-success text-center">Your file <strong>' . $upload_data['file_name'] . '</strong> was successfully uploaded!</div>';
      }
    }

    $this->db->trans_start();

    $nbt_acc    =   $this->input->post("nbt_account");
    if(empty($nbt_acc)){$nbt_acc=null;}

    $vat_acc    =   $this->input->post("vat_account");
    if(empty($vat_acc)){$vat_acc=null;}

    $sales_discount_acc    =   $this->input->post("sales_discount_account");
    if(empty($sales_discount_acc)){$sales_discount_acc=null;}

    $purchase_discount_acc    =   $this->input->post("purchase_discount_account");
    if(empty($purchase_discount_acc)){$purchase_discount_acc=null;}

    $sales_item_acc    =   $this->input->post("sales_item_account");
    if(empty($sales_item_acc)){$sales_item_acc=null;}

    $inventory_item_acc    =   $this->input->post("inventory_item_account");
    if(empty($inventory_item_acc)){$inventory_item_acc=null;}

    $cogs_item_acc    =   $this->input->post("cogs_item_account");
    if(empty($cogs_item_acc)){$cogs_item_acc=null;}

    $pref_site    =   $this->input->post("pref_site");
    if(empty($pref_site)){$pref_site=null;}

    $pref_class    =   $this->input->post("pref_class");
    if(empty($pref_class)){$pref_class=null;}

    $data = array(
      'comName' => $this->input->post('company_md_txt'),
      'legalName' => $this->input->post('legal_md_txt'),
      'address' => $this->input->post('address_md_txt'),
      'phone' => $this->input->post('phone_md_txt'),
      'fax' => $this->input->post('fax_md_txt'),
      'email' => $this->input->post('email_md_txt'),
      'web' => $this->input->post('web_md_txt'),
      'month' => $this->input->post('financial_md_txt'),
      'country' => $this->input->post('country_md_txt'),
      'currency' => $this->input->post('currency_md_txt'),
      'tinNo' => $this->input->post('tin_no'),
      'companyCode' => $this->input->post('txtComCode'),
      'vatNo' => $this->input->post('vat_no'),
      'svatNo' => $this->input->post('svat_no'),
      'brNo' => $this->input->post('br_no'),
      'com_vat' => $this->input->post('com_vat'),
      'com_nbt' => $this->input->post('com_nbt'),
      'vat_account'=>$vat_acc,
      'nbt_account'=>$nbt_acc,
      'sales_discount'=>$sales_discount_acc,
      'purchase_discount'=>$purchase_discount_acc,
      'sales_item'=>$sales_item_acc,
      'inventory_item'=>$inventory_item_acc,
      'cogs_item'=>$cogs_item_acc,
      'pref_site'=>$pref_site,
      'pref_class'=>$pref_class
    );
    if (!empty($logo_name)) {
      $data['logo'] = $logo_name;
    }
    $where['id'] = $cusID;
    $this->db->update('company', $data, $where);

    $company =$this->input->post('company_md_txt');

    $ses_user_data = array(
      'comName' => $company,

    );
    $this->session->set_userdata('session_user_data',$ses_user_data);


    $data=[
      'VAT'=>$vat_acc,
      'NBT'=>$nbt_acc,
      'Discount'=>$sales_discount_acc,
      'Discount2'=>$purchase_discount_acc
    ];

    $this->db->update('curancyedit',$data,array('homecurancy'=>'yes'));

    return $this->db->trans_complete();
  }


  public function isCustomerExist() {
    $customer = $this->input->post('customer');
    $res    =   $this->db->select('cusName')->from('vender1')->where('cusName',$customer)->order_by('cusName')
    ->get();
    $count = $res->num_rows();

    if ($count > 0) {
      echo 'exist';
    } else {
      echo 'Notexist';
    }
  }

  public function saveTermsPopup() {
    $terms = $this->input->post('terms');
    $exist  =   $this->db->select('terms')->from('termslist')->where('terms',$terms)->get();
    $count = $exist->num_rows();
    if ($count > 0) {
      echo 'exist';
    } else {
      $data = array(
        'terms' => $this->input->post('terms'),
        'S_NetDue' => $this->input->post('txtNetDu'),
        'S_Discount' => $this->input->post('txtDisc_prsnt'),
        'S_Paid_Days' => $this->input->post('txtDisc_paid'),
      );
      $Result = $this->db->insert('termslist', $data);
      if ($Result == TRUE) {
        echo 'TRUE';
      } else {
        echo 'FALSE';
      }
    }
  }

  public function saveRepPopup() {
    $data = array(
      'cusName' => $this->input->post('rep_name'),
      'cusInitial' => $this->input->post('initials'),
      'cusType' => $this->input->post('repType'),
    );
    $Result = $this->db->insert('cusref', $data);
    if ($Result == TRUE) {
      echo 'TRUE';
    } else {
      echo 'FALSE';
    }
  }

  public function saveAddCurrencyPopup() {
    $data = array(
      'curanName' => $this->input->post('curr_name'),
      'curanSymble' => $this->input->post('curr_symbols'),
      'rate' => $this->input->post('curr_rate'),
      'discription' => $this->input->post('curr_description'),
    );

    $Result = $this->db->insert('curancyedit', $data);
    if ($Result) {
      echo 'TRUE';
    } else {
      echo 'FALSE';
    }
  }

  public function loadCurrency() {
    return $this->db->select('curanSymble,homecurancy')->from('curancyedit')->get()->result();
  }

  public function loadTerms() {
    return $this->db->get('termslist')->result();
  }

  public function loadRef() {
    return $this->db->select('cusInitial')->from('cusref')->order_by('cusInitial')->get()->result();
  }



}
