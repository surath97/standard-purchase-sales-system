<?php

if (!defined('BASEPATH'))
exit('No direct script access allowed!!!!!');



class Vender_list_model extends CI_Model
{

  public function __construct()
  {
    parent::__construct();
  }

  public function loadVenderData()
  {
  
    return $this->db->query("SELECT customerlist1.*,customerlist2.creditLimit,customerlist2.venType,customerlist2.carancy 
                              FROM customerlist1 
                              LEFT JOIN customerlist2 ON customerlist2.vendernum = customerlist1.vendernum 
                              WHERE venderName!='' 
                              ORDER BY venderName")->result();
  }

  public function get_vendor_data($ven){

    return $this->db->select("c1.*,c3.fild1,c3.fild2")
    ->from('customerlist1 c1')
    ->join('customerlist3 c3','c3.vendernum=c1.vendernum')
    ->where('c1.venderName',$ven)
    ->get()->result();

  }

  public function loadPriceLevel(){
    return $this->db->select("*")->from("pricelevel_header")->where("active","1")->where("pl_Name <>","")->get()->result();
  }

  /*
  * Get method for vender list; Updated ERP Main v7 by chamara Do not delete this comment
  * With parameter (array)
  *   - black_list(boolean) -> true : with black list, false(default) : without black list
  *   - limit -> all(default) , default : SELECT_LISTS_LOAD_LIMIT(system default),
  *   - page(int) -> return a page under limitaion, 1(default);
  *   - search_string(string) -> Search vendor list
  *   * select string -> select string
  *   - combo(boolean) -> true : retrun only vendor name as id and text, false(default) : all fields
  */
  public function get($data)
  {
    if (!empty($data['vendor_name'])) {
      $this->db->where('venderName', $data['vendor_name']);
    }

    $data['page'] = isset($data['page']) ? $data['page'] : 1;
    if (!empty($data['search_string'])) {
      $this->db->like('venderName', $data['search_string']);
    }

    if (isset($data['black_list']) && $data['black_list'] != true) {
      $this->db->where('blacklisted = ',0);
    }

    if (isset($data['limit']) && $data['limit'] != 'all') {
      $limit = $data['limit'] == 'default' ? SELECT_LISTS_LOAD_LIMIT : $data['limit'];
      $start = (($limit * ($data['page']-1)));
      $this->db->limit($limit, $start);
    }

    $this->db->where('venderName !=', 'ItemTransfer');
    $this->db->where('venderName !=', 'StockAdjustment');
    $this->db->where('venderName !=', '');
    $this->db->join('customerlist2', 'customerlist1.vendernum = customerlist2.vendernum', 'left');
    $this->db->join('customerlist3', 'customerlist1.vendernum = customerlist3.vendernum', 'left');
    $this->db->from('customerlist1')->order_by('venderName');

    if (isset($data['combo']) && $data['combo'] == true) {
      $this->db->select('venderName AS id, venderName AS text, "Vendor" as type');
      if (!isset($data['limit'])) {
        $start = ((SELECT_LISTS_LOAD_LIMIT * ($data['page']-1)));
        $this->db->limit(SELECT_LISTS_LOAD_LIMIT, $start);
      }
    }elseif (!empty($data['select_string'])) {
      $this->db->select($data['select_string']);
    }else {
      $this->db->select('*');
    }

    if (!empty($data['vendor_name'])) {
      $result = $this->db->get()->row();
    }else {
      $result = $this->db->get()->result();
    }
    return $result;
  }

  public function insertData()
  {
    $id = 0;
    $this->db->trans_start();
    $this->load->model('Form_serial_model');
    $serial =   $this->Form_serial_model->getRealSerialNumber("VendorNew");
    $data = array(
      'venderName' => $this->input->post('customer_mod_txt'),
      'companyName' => $this->input->post('companyName_md_txt'),
      //            'gender' => $this->input->post('gender'),
      'phone' => $this->input->post('mPhone'),
      'workPhone' => $this->input->post('wPhone'),
      'mobile' => $this->input->post('mobile'),
      'contact' => $this->input->post('name_txt0'),
      'contact1' => $this->input->post('name_txt1'),
      'contact2' => $this->input->post('name_txt2'),
      'nameTitle' => $this->input->post('name_title0'),
      'nameTitle1' => $this->input->post('name_title1'),
      'nameTitle2' => $this->input->post('name_title2'),
      'email' => $this->input->post('mEmail'),
      'webSite' => $this->input->post('web'),
      'ccEmail' => $this->input->post('ccEmail'),
      'fax' => $this->input->post('Fac_md_txt'),
      //            'email' => $this->input->post('Email_md_txt'),
      //            'address' => $this->input->post('address_mdtxt'),
      'address' => $this->input->post('billed_mdtxt'),
      'shippedFrom' => $this->input->post('shipped_mdtxt'),
      'cc' => $serial,
      'printOnCheck' => $this->input->post('printName'),
      'dateOfJoined'=>$this->input->post('doj_md_txt'),
      'acc' => $this->input->post('account_md_txt'),
      'priceLevel' => $this->input->post('priceLevel'),
    );
    $this->db->insert('customerlist1', $data);
    $id = $this->db->insert_id();

    $cditLim = $this->input->post('crid_lim');
    $crdNull = '';
    if ($cditLim == '') {
      $crdNull = '0';
    } else {
      $crdNull = $cditLim;
    }

    $site = $this->input->post('sitelist');
    if($site == ''){
      $site =NULL;
    }else{
      $site = $site;
    }
    $class = $this->input->post('classlist');
  
    if($class == ''){
      $class = NULL;
    }else{
      $class = $class;
    }

    $category = $this->input->post('categorylist');
    if($category == ''){
      $category = NULL;
    }else{
      $category = $category;
    }

    $venType = $this->input->post('venTypelist');
    if($venType == ''){
      $venType = NULL;
    }else{
      $venType = $venType;
    }


    $data2 = array(
      'vendernum' => $id,
      'terms' => $this->input->post('terms'),
      'carancy' => $this->input->post('currency_md_txt'),
      'creditLimit' => $crdNull,
      'site'=>$site,
      'class'=>$class,
      'category'=>$category,
      'venType'=>$venType,
      //            'rep' => $this->input->post('ref'),
    );
    $this->db->insert('customerlist2', $data2);

    $data3 = array(
      'vendernum' => $id,
      'fild1' => $this->input->post('vat_no'),
      'fild2' => $this->input->post('sat_no'),
      'fild3' => $this->input->post('tin_no'),
      'reg_no' => $this->input->post('reg_no'),
      'bank_name' => $this->input->post('bank_name'),
      'branch_name' => $this->input->post('branch_name'),
      'bank_no' => $this->input->post('bank_no'),
      //            'CreditLimit' => $crdNull,
    );
    $this->db->insert('customerlist3', $data3);
    return $this->db->trans_complete();
  }

  public function GetselectUpdate1($id)
  {
    return $this->db->query("SELECT * FROM customerlist1 WHERE `vendernum`='$id'")->result();
    //        return $this->db->query("SELECT * From vender1 where cusnum ='$id'")->result();
  }

  public function GetselectUpdate2($id)
  {

    return $this->db->query("SELECT * FROM customerlist2 WHERE `vendernum`='$id'")->result();
  }

  public function GetselectUpdate3($id)
  {

    return $this->db->query("SELECT * FROM customerlist3 WHERE `vendernum`='$id'")->result();
  }

  public function updateData($cusID)
  {

    $this->db->trans_start();
    $data1 = array(
      'venderName' => $this->input->post('customer_mod_txt'),
      'companyName' => $this->input->post('companyName_md_txt'),
      //            'gender' => $this->input->post('gender'),
      'phone' => $this->input->post('mPhone'),
      'workPhone' => $this->input->post('wPhone'),
      'mobile' => $this->input->post('mobile'),
      'contact' => $this->input->post('name_txt0'),
      'contact1' => $this->input->post('name_txt1'),
      'contact2' => $this->input->post('name_txt2'),
      'nameTitle' => $this->input->post('name_title0'),
      'nameTitle1' => $this->input->post('name_title1'),
      'nameTitle2' => $this->input->post('name_title2'),
      'email' => $this->input->post('mEmail'),
      'webSite' => $this->input->post('web'),
      'ccEmail' => $this->input->post('ccEmail'),
      'fax' => $this->input->post('Fac_md_txt'),
      //            'email' => $this->input->post('Email_md_txt'),
      //            'address' => $this->input->post('address_mdtxt'),
      'address' => $this->input->post('billed_mdtxt'),
      'shippedFrom' => $this->input->post('shipped_mdtxt'),
      'cc' => $this->input->post('code_md_txt'),
      'printOnCheck' => $this->input->post('printName'),
      'dateOfJoined'=>$this->input->post('doj_md_txt'),
      'acc' => $this->input->post('account_md_txt'),
      'priceLevel' => $this->input->post('priceLevel'),
    );


    $where['vendernum'] = $cusID;
    $this->db->update('customerlist1', $data1, $where);

    $cditLim = $this->input->post('crid_lim');
    $crdNull = '';
    if ($cditLim == '') {
      $crdNull = '0';
    } else {
      $crdNull = $cditLim;
    }

    $site = $this->input->post('site');
    if($site == ''){
      $site = NULL;
    }else{
      $site = $site;
    }
    $class = $this->input->post('class');
    if($class == ''){
      $class = NULL;
    }else{
      $class = $class;
    }

    $category = $this->input->post('category');
    if($category == ''){
      $category = NULL;
    }else{
      $category = $category;
    }

    $venType = $this->input->post('venType');
    if($venType == ''){
      $venType = NULL;
    }else{
      $venType = $venType;
    }

    $data2 = array(
      //            'vendernum' => $id,
      'terms' => $this->input->post('cmb_terms'),
      'carancy' => $this->input->post('currency_md_txt'),
      'creditLimit' => $crdNull,
      'site'=>$site,
      'class'=>$class,
      'category'=>$category,
      'venType'=>$venType,
      //            'rep' => $this->input->post('ref'),
    );
    $where['vendernum'] = $cusID;
    $this->db->update('customerlist2', $data2, $where);


    $data3 = array(
      //            'vendernum' => $id,
      'fild1' => $this->input->post('vat_no'),
      'fild2' => $this->input->post('sat_no'),
      'fild3' => $this->input->post('tin_no'),
      'reg_no' => $this->input->post('reg_no'),
      'bank_name' => $this->input->post('bank_name'),
      'branch_name' => $this->input->post('branch_name'),
      'bank_no' => $this->input->post('bank_no'),
    );
    //        echo '<pre>';
    //        printf($data3);
    //        exit();
    $where['vendernum'] = $cusID;
    $this->db->update('customerlist3', $data3, $where);

    return $this->db->trans_complete();
  }

  public function removeData($cusID)
  {

    $this->db->trans_start();
    $rr = $this->deleteVendor($cusID);
    //        $where['vendernum'] = $cusID;
    //        ech
    //
    //        $this->db->delete('customerlist1', $where);
    //
    //        $where['vendernum'] = $cusID;
    //        $this->db->delete('customerlist2', $where);
    //
    //        $where['vendernum'] = $cusID;
    //        $this->db->delete('customerlist3', $where);
    //        echo 'asc';
    //        echo '<br>';
    //        echo $rr;
    //        exit();
    return $this->db->trans_complete();
  }

  public function deleteVendor($cusID)
  {

    try {

      $where['vendernum'] = $cusID;
      $this->db->delete('customerlist3', $where);
      $this->db->delete('customerlist2', $where);

      //            $where['vendernum'] = $cusID;
      //            $where['vendernum'] = $cusID;
      $this->db->delete('customerlist1', $where);
    } catch (Exception $exc) {
      if ($exc->getCode() == 500) {
        $this->session->set_flashdata("foringKey_error_msg", "Unable to remove. Please First delete Transactions");
        redirect(site_url('Vender_list_control/selectUpdate/' . $cusID));
        return $exc->getCode();
        //                redirect(site_url());
      } else {
        return FALSE;
        //                return $exc->getCode();
      }

      //            echo $exc->getMessage();
      //            echo $exc->getCode();
      //            exit();
      //            echo $exc->getTraceAsString();
    }
  }

  public function isVenderExist()
  {
    $vender = $this->input->post('customer');
    $res = $this->db->query("SELECT `venderName` FROM customerlist1 WHERE `venderName`='$vender' ORDER BY `venderName`");
    $count = $res->num_rows();
    //          echo '<pre>';echo $count;exit('sdgsdgsdgsdgd');
    if ($count > 0) {
      echo 'exist';
    } else {
      echo 'Notexist';
    }
  }
  public function isVenderCodeExist()
  {
    $vender = $this->input->post('customer');
    $res = $this->db->query("SELECT `cc` FROM customerlist1 WHERE `cc`='$vender' ORDER BY `cc`");
    $count = $res->num_rows();
    //          echo '<pre>';echo $count;exit('sdgsdgsdgsdgd');
    if ($count > 0) {
      echo 'exist';
    } else {
      echo 'Notexist';
    }
  }

  public function isVenderCodeExist1()
  {
    $vender = $this->input->post('cc');
    $res = $this->db->query("SELECT `cc` FROM customerlist1 WHERE `cc`='$vender' ORDER BY `cc`");
    $count = $res->num_rows();
    //          echo '<pre>';echo $count;exit('sdgsdgsdgsdgd');
    if ($count > 0) {
      echo 'exist';
    } else {
      echo 'Notexist';
    }
  }

  public function saveTermsPopup()
  {
    //            $terms = $this->input->post('terms');
    //         echo '<pre>';echo $terms;
    $data = array(
      'terms' => $this->input->post('terms'),
      //            'type' => $this->input->post('terms'),
      'S_NetDue' => $this->input->post('txtNetDu'),
      'S_Discount' => $this->input->post('txtDisc_prsnt'),
      'S_Paid_Days' => $this->input->post('txtDisc_paid'),
    );
    //        echo json_encode($data);
    $Result = $this->db->insert('termslist', $data);
    // echo $Result; exit();
    if ($Result == TRUE) {
      echo 'TRUE';
    } else {
      echo 'FALSE';
    }
  }

  //    public function saveRepPopup() {
  //        $data = array(
  //            'venderName' => $this->input->post('rep_name'),
  //            'cusInitial' => $this->input->post('initials'),
  //            'cusType' => $this->input->post('repType'),
  //        );
  //        $Result = $this->db->insert('cusref', $data);
  //        if ($Result == TRUE) {
  //            echo 'TRUE';
  //        } else {
  //            echo 'FALSE';
  //        }
  //    }

  public function saveAddCurrencyPopup()
  {
    $data = array(
      'curanName' => $this->input->post('curr_name'),
      'curanSymble' => $this->input->post('curr_symbols'),
      'rate' => $this->input->post('curr_rate'),
      'discription' => $this->input->post('curr_description'),
    );
    $Result = $this->db->insert('curancyedit', $data);
    if ($Result == TRUE) {
      echo 'TRUE';
    } else {
      echo 'FALSE';
    }
  }

  public function loadCurrency()
  {
    return $this->db->query("SELECT curanSymble,homecurancy FROM curancyedit ")->result();
  }

  public function loadTerms()
  {
    return $this->db->query("SELECT * FROM termslist WHERE blacklisted !=1 and terms !=''")->result();
  }

  public function is_Name_exist($name, $id)
  {

    $result = $this->db->query("SELECT venderName FROM customerlist1 WHERE `venderName` ='$name' AND `vendernum` !='$id'");

    if ($result->num_rows() > 0) {
      return TRUE;
    } else {
      FALSE;
    }
  }

  public function blackListUser($cusnum)
  {

    $data = array("blacklisted" => "1");

    $where['vendernum'] = $cusnum;

    $this->db->update("customerlist1", $data, $where);
  }

  public function safeListUser($cusnum)
  {

    $data = array("blacklisted" => "0");

    $where['vendernum'] = $cusnum;

    $this->db->update("customerlist1", $data, $where);
  }

  public function listInactiveVendors()
  {
    return $this->db->query("SELECT * FROM customerlist1 WHERE `venderName` !='' AND blacklisted = 1 ORDER BY venderName")->result();
  }

  public function get_to_export($data)
  {
    try {
      $response['data'] = $this->get($data);
      $response['status'] = true;
    } catch (Exception $e) {
      $response['status'] = false;
      $this->set_error_message($e);
      $response['message'] = $this->get_error_message();
      return $response;
    }
    return $response;

  }

  public function get_currency_acc_customer($currency)
  {
      $sql    =   "SELECT * FROM `chartaccount` ca WHERE accountType='Account Payable'  AND active = '1' AND currency=" . $this->db->escape($currency);

      return $this->db->query($sql)->result();
  }


  public function get_currency_acc(){
    $home_currency  =   $_SESSION['session_user_data']['homeCurr'];
     $user_currency     =   $this->input->post("cur_name");
    if($home_currency == $user_currency){
        $user_currency = $this->db->escape($user_currency);
        $home_currency = $this->db->escape($home_currency);

        

        $res    =   $this->db->query("SELECT ca.currency,ca.subName2 as accountName,accountType FROM chartaccount ca")->result();

    }else{
        $user_currency = $this->db->escape($user_currency);
        $home_currency = $this->db->escape($home_currency);

        

        $res    =   $this->db->query("SELECT ca.currency,ca.subName2 as accountName,accountType FROM chartaccount ca WHERE ( ca.currency = $user_currency OR ca.currency = $home_currency)")->result();

    }
  
    return $res;




}
}
