<?php

if (!defined('BASEPATH'))
exit('No direct script access allowed!!!!!');
/*
* Developer : Dilan Chathuranga.
* Date : 2015-09-22
* Re Develop :Tuesday, ‎December ‎15, ‎2015
*/

class Customer_list_model extends CI_Model {

  public function __construct() {
    parent::__construct();
  }

  public function listCustomer() {
    // $sql = $this->db->query("SELECT * FROM vender1 WHERE `cusName` !='' AND blacklisted = '0'");
    // $sql = $this->db->query("SELECT * FROM vender1 WHERE `cusName` !='' ");
    $sql = $this->db->query("SELECT vender1.*,
                                    vender3.CreditLimit,
                                    vender2.site,
                                    vender3.creditAging,
                                    vender3.cus_category,
                                    vender3.cus_type,
                                    vender2.carancy 
                                    FROM vender1 
                                    LEFT JOIN vender3 ON vender1.cusnum =vender3.cusnum 
                                    LEFT JOIN vender2 ON vender1.cusnum =vender2.cusnum  
                                    WHERE vender1.`cusName` !=''  ");
    return $sql->result();
  }
  public function listInactiveCustomer() {
    $sql = $this->db->query("SELECT * FROM vender1 WHERE `cusName` !='' AND blacklisted != '0'");
    return $sql->result();
  }

  public function loadRef(){
    $result =   $this->db->query("SELECT cusInitial FROM cusref WHERE cusInitial!='' AND active != 0");
    return $result->result();
  }
  
  public function loadsitet(){
    $result =   $this->db->query("SELECT siteName FROM site WHERE siteName!='' AND active != 0");
    return $result->result();
  }
  public function loadclassList(){
    $result =   $this->db->query("SELECT className FROM classlist WHERE className!='' AND active != 0");
    return $result->result();
  }

  public function loadPriceLevel(){
    $result =   $this->db->query("SELECT pl_Name,pl_ID FROM pricelevel_header");
    return $result->result();
  }

  public function gethomeCurrency(){
    $res    =    $this->db->query("SELECT curanSymble FROM `curancyedit` WHERE homecurancy='yes'")->result();
    return $res;
  }

  public function getCurrency(){
    $res    =    $this->db->query("SELECT curanSymble FROM `curancyedit`   order by homecurancy DESC")->result();
    return $res;
  }

  public function GetPriceLevel($id){
    $id     =   $this->db->escape($id);
    $result =   $this->db->query("SELECT pl_Name,pl_ID FROM pricelevel_header WHERE pl_ID=$id");
    return $result->result();
  }

  public function get_customer_data($ven){

    return $this->db->select("c1.*,c3.fild1,c3.fild2,c3.cus_type")
    ->from('vender1 c1')
    ->join('vender3 c3','c3.cusnum=c1.cusnum')
    ->where('c1.cusName',$ven)
    ->get()->result();

  }

  public function insertData() {

    $id = 0;
    $this->db->trans_start();
    $this->load->model("Form_serial_model");
    $serial =    $this->Form_serial_model->getRealSerialNumber("CustomerNew");

    if (!empty($this->input->post('pl'))) {
      $priceLevel = $this->input->post('pl');
    } else {
      $priceLevel = 0;
    }

    $data = array(
      'cusName' =>  $this->input->post('customer_mod_txt'),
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
      'priceLevel'=>$priceLevel,
      'printOnCheck' => $this->input->post('printName'),
      //            'pmt_method' => $this->input->post('pmt_methord'),
      'dateOfJoined'=>$this->input->post('doj_md_txt'),
      'site'=>$this->input->post('sitelist'),
      'class'=>$this->input->post('classlist'),
      'acc' => $this->input->post('account_md'),
      'ruleStatus' => $this->input->post('ruleStatus'),
    );
    
    $this->db->insert('vender1', $data);
    $id = $this->db->insert_id();

    $data2 = array(
      'cusnum' => $id,
      'terms' => $this->input->post('terms'),
      'carancy' => $this->input->post('currency_md_txt'),
      'rep' => $this->input->post('ref'),
    );
    $this->db->insert('vender2', $data2);
    $cditLim = $this->input->post('crid_lim');
    $crdNull = '';
    if ($cditLim == '') {
      $crdNull = '0';
    } else {
      $crdNull = $cditLim;
    }

    if (!empty($this->input->post('selArea'))) {
      $area = $this->input->post('selArea');
    } else {
      $area = NULL;
    }

    if (!empty($this->input->post('selCusCateg'))) {
      $cusCateg = $this->input->post('selCusCateg');
    } else {
      $cusCateg = NULL;
    }

    $checkCreditAging = $this->input->post('txtCreditAging');
    $creditAging = '';
    $creditAgingDate = '';
    if (!empty($checkCreditAging)) {
        $creditAging =  $this->input->post('txtCreditAging');
        $creditAgingDate = date('Y-m-d');
    } else {
        $creditAging =  '0';
        $creditAgingDate = NULL;
    }

    $uploadFile = $this->input->post('filepath');//===19-02-11==========>>>

    for($i=0;$i<=5;$i++){
        $filepath   =   str_replace("#","",$this->input->post("filepath".$i));
        $filepath   =   str_replace(",","",$filepath);

        $filename   =   str_replace("#","",$this->input->post("filepathname".$i));
        $filename   =   str_replace(",","",$filename);

        $uploadFile .=   $filepath."#".$filename.",";
    }
    $uploadFile =   rtrim($uploadFile,",");

    $data3 = array(
      'cusnum' => $id,
      'fild1' => $this->input->post('vat_no'),
      'fild2' => $this->input->post('sat_no'),
      'CreditLimit' => $crdNull,
      'cus_type'=>$this->input->post('selCusType'),
      'cus_area'=> $area,
      'cus_category'=> $cusCateg,
      'cus_province'=>$this->input->post('selCusProvince'),
      'cus_district'=>$this->input->post('selCusDistrict'),
      'creditAging'=>$creditAging,
      'creditAgingDate'=>$creditAgingDate,
      'filepath' => $uploadFile,
    );
    $this->db->insert('vender3', $data3);
    return $this->db->trans_complete();
  }

  public function saveCustomeradnew(){
    $customer = $this->input->post('customer_mod_txt');
    
    // $res = $this->db->query("SELECT `cusName` FROM vender1 WHERE `cusName`='$customer' ORDER BY `cusName`");
    // $count = $res->num_rows();
    // if ($count > 0) {
    //   $res = 'exist';
    //   return $res;
    // } else {
    $id = 0;
    $this->db->trans_start();
    $this->load->model("Form_serial_model");
    $serial =    $this->Form_serial_model->getRealSerialNumber("CustomerNew");

    if (!empty($this->input->post('pl'))) {
      $priceLevel = $this->input->post('pl');
    } else {
      $priceLevel = 0;
    }
   
    $data = array(
      'cusName' =>  $this->input->post('customer_mod_txt'),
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
      'priceLevel'=>$priceLevel,
      'printOnCheck' => $this->input->post('printName'),
      //            'pmt_method' => $this->input->post('pmt_methord'),
      'dateOfJoined'=>$this->input->post('doj_md_txt'),
      'site'=>$this->input->post('sitelist'),
      'class'=>$this->input->post('classlist'),
      'acc' => $this->input->post('account_md'),
      'ruleStatus' => $this->input->post('ruleStatus'),
    );
    $this->db->insert('vender1', $data);
    $id = $this->db->insert_id();
   
    $data2 = array(
      'cusnum' => $id,
      'terms' => $this->input->post('cmb_terms'),
      'carancy' => $this->input->post('currency_md_txt'),
      'rep' => $this->input->post('ref'),
    );
    $this->db->insert('vender2', $data2);

     
    $cditLim = $this->input->post('crid_lim');
    $crdNull = '';
    if ($cditLim == '') {
      $crdNull = '0';
    } else {
      $crdNull = $cditLim;
    }

    if (!empty($this->input->post('selArea'))) {
      $area = $this->input->post('selArea');
    } else {
      $area = NULL;
    }

    if (!empty($this->input->post('selCusCateg'))) {
      $cusCateg = $this->input->post('selCusCateg');
    } else {
      $cusCateg = NULL;
    }

    $checkCreditAging = $this->input->post('txtCreditAging');
    $creditAging = '';
    $creditAgingDate = '';
    if (!empty($checkCreditAging)) {
        $creditAging =  $this->input->post('txtCreditAging');
        $creditAgingDate = date('Y-m-d');
    } else {
        $creditAging =  '0';
        $creditAgingDate = NULL;
    }
   
    $uploadFile = $this->input->post('filepath');//===19-02-11==========>>>

    for($i=0;$i<=5;$i++){
        $filepath   =   str_replace("#","",$this->input->post("filepath".$i));
        $filepath   =   str_replace(",","",$filepath);

        $filename   =   str_replace("#","",$this->input->post("filepathname".$i));
        $filename   =   str_replace(",","",$filename);

        $uploadFile .=   $filepath."#".$filename.",";
    }
    $uploadFile =   rtrim($uploadFile,",");
   
    $data3 = array(
      'cusnum' => $id,
      'fild1' => $this->input->post('vat_no'),
      'fild2' => $this->input->post('sat_no'),
      'CreditLimit' => $crdNull,
      'cus_type'=>$this->input->post('selCusType'),
      'cus_area'=> $area,
      'cus_category'=> $cusCateg,
      'cus_province'=>$this->input->post('selCusProvince'),
      'cus_district'=>$this->input->post('selCusDistrict'),
      'creditAging'=>$creditAging,
      'creditAgingDate'=>$creditAgingDate,
      'filepath' => $uploadFile,
    );
    $this->db->insert('vender3', $data3);
    return $this->db->trans_complete();

  

  //   if ($Result) {
  //     $res = 'T';
  //     return  $res;
  //   } else {
  //     $res = 'F';
  //     return  $res;
  //   }
  // }
  }

  ///******** Check the customer code duplication********///
  public function checkCusCode(){
    $cusCode = $this->input->post("code_md_txt");
    $sql = "SELECT cc FROM vender1 WHERE cc = '$cusCode'";
    return $this->db->query($sql)->result();
  }
  ///********End of Check the customer code duplication********///


  public function GetselectUpdate1($id) {

    return $this->db->query("SELECT * From vender1 where cusnum ='$id'")->result();
  }

  public function GetselectUpdate2($id) {

    return $this->db->query("SELECT * From vender2 where cusnum ='$id'")->result();
  }

  public function GetselectUpdate3($id) {

    return $this->db->query("SELECT * From vender3 where cusnum ='$id'")->result();
  }

  public function updateData($cusID) {
    $this->db->trans_start();

    if (!empty($this->input->post('pl'))) {
      $priceLevel = $this->input->post('pl');
    } else {
      $priceLevel = 0;
    }

    $data1 = array(
      'cusName' => $this->input->post('customer_mod_txt'),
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
      'priceLevel'=>$priceLevel,
      'printOnCheck' => $this->input->post('printName'),
      'dateOfJoined'=>$this->input->post('doj_md_txt'),
      'site'=>$this->input->post('sitelist'),
      'class'=>$this->input->post('classlist'),
      'acc' => $this->input->post('account_md'),
      'ruleStatus' => $this->input->post('ruleStatus'),
    );
    $where['cusnum'] = $cusID;
    $this->db->update('vender1', $data1, $where);

    $data2 = array(
      //            'cusnum' => $id,
      'terms' => $this->input->post('terms'),
      'carancy' => $this->input->post('currency_md_txt'),
      'rep' => $this->input->post('ref'),
    );
    $where['cusnum'] = $cusID;
    $this->db->update('vender2', $data2, $where);

    $cditLim = $this->input->post('crid_lim');
    $crdNull = '';
    if ($cditLim == '') {
      $crdNull = '0';
    } else {
      $crdNull = $cditLim;
    }

    if (!empty($this->input->post('selArea'))) {
      $area = $this->input->post('selArea');
    } else {
      $area = NULL;
    }

    if (!empty($this->input->post('selCusCateg'))) {
      $cusCateg = $this->input->post('selCusCateg');
    } else {
      $cusCateg = NULL;
    }
    $checkCreditAging = $this->input->post('txtCreditAging');
    $creditAging = '';
    $creditAgingDate = '';
    if (!empty($checkCreditAging)) {
        $creditAging =  $this->input->post('txtCreditAging');
        $creditAgingDate = date('Y-m-d');
    } else {
        $creditAging =  '0';
        $creditAgingDate = NULL;
    }

    $uploadFile = $this->input->post('filepath');//===19-02-11==========>>>

    for($i=0;$i<=5;$i++){
        $filepath   =   str_replace("#","",$this->input->post("filepath".$i));
        $filepath   =   str_replace(",","",$filepath);

        $filename   =   str_replace("#","",$this->input->post("filepathname".$i));
        $filename   =   str_replace(",","",$filename);

        $uploadFile .=   $filepath."#".$filename.",";
    }
    $uploadFile =   rtrim($uploadFile,",");
    $data3 = array(
      //            'cusnum' => $id,
      'fild1' => $this->input->post('vat_no'),
      'fild2' => $this->input->post('sat_no'),
      'CreditLimit' => $crdNull,
      'cus_type'=>$this->input->post('selCusType'),
      'cus_area'=> $area,
      'cus_category'=> $cusCateg,
      'cus_province'=>$this->input->post('selCusProvince'),
      'cus_district'=>$this->input->post('selCusDistrict'),
      'creditAging'=>$creditAging,
       'creditAgingDate'=>$creditAgingDate,
       'filepath' => $uploadFile,
    );
    //        echo '<pre>';
    //        printf($data3);
    //        exit();
    $where['cusnum'] = $cusID;
    $this->db->update('vender3', $data3, $where);

    return $this->db->trans_complete();
  }

  public function removeData($cusID) {
    try {
      $where['cusnum'] = $cusID;

      $this->db->delete('vender1', $where);
    } catch (Exception $exc) {
      if ($exc->getCode() == 500) {
        return $exc->getCode();
      } else {
        return FALSE;
      }

      //            echo $exc->getMessage();
      //            echo $exc->getCode();
      //            exit();
      //            echo $exc->getTraceAsString();
    }
  }

  public function isCustomerExist() {
    $customer = $this->input->post('customer');
    $res = $this->db->query("SELECT `cusName` FROM vender1 WHERE `cusName`='$customer' ORDER BY `cusName`");
    $count = $res->num_rows();
    //          echo '<pre>';echo $count;exit('sdgsdgsdgsdgd');
    if ($count > 0) {
      echo 'exist';
    } else {
      echo 'Notexist';
    }
  }

  public function saveTermsPopup() {
    $terms = $this->input->post('terms');
    $exist = $this->db->query("SELECT `terms` FROM `termslist` WHERE `terms`='$terms'");
    $count = $exist->num_rows();
    if ($count > 0) {
      echo 'exist';
    } else {
      $data = array(
        'terms' => $this->input->post('terms'),
        //            'type' => $this->input->post('terms'),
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
    if ($Result == TRUE) {
      echo 'TRUE';
    } else {
      echo 'FALSE';
    }
  }

  public function loadCurrency() {
    return $this->db->query("SELECT curanSymble,homecurancy FROM curancyedit ")->result();
  }

  public function loadTerms() {
    return $this->db->query("SELECT * FROM termslist WHERE blacklisted !=1 and terms !=''")->result();
  }

  public function is_customer_exist($name, $id) {

    $res = $this->db->query("SELECT `cusName` FROM vender1 WHERE `cusName`='$name' AND `cusnum`!='$id' ORDER BY `cusName`");
    if ($res->num_rows() > 0) {
      return TRUE;
    } else {
      return FALSE;
    }
  }
  public function is_customer_exist_whenInsert($name) {

    $res = $this->db->query("SELECT `cusName` FROM vender1 WHERE `cusName`='$name' ORDER BY `cusName`");
    if ($res->num_rows() > 0) {
      return TRUE;
    } else {
      return FALSE;
    }
  }

  public function blackListUser($cusnum){

    $data=array("blacklisted"=>"1");

    $where['cusnum']=$cusnum;

    $this->db->update("vender1",$data,$where);
  }
  public function safeListUser($cusnum){

    $data=array("blacklisted"=>"0");

    $where['cusnum']=$cusnum;

    $this->db->update("vender1",$data,$where);
  }


  public function load_customer_Data(){
    $res= $this->db->query("SELECT
      vender1.`cusnum`, vender1.`cusName`,vender1.`cc`,
      vender1.`companyName`,vender1.`contact`,
      vender1.`phone`,vender1.`fax`, vender1.`email`,
      vender1.`address`, vender1.`priceLevel`,vender1.`site`,

      vender2.`carancy`,vender2.`terms`,vender2.`rep`,
      vender3.`fild1`,vender3.`CreditLimit`
      FROM  vender1
      JOIN vender2 ON ( vender1.cusnum = vender2.cusnum )
      JOIN vender3 ON ( vender1.cusnum = vender3.cusnum )
      ORDER BY vender1.cusnum;")->result();

      //$this->db->free_db_resource();
      return $res;

    }

    public function get_to_export($data = '')
    {
      if (!empty($data)) {
        $this->db->where('cusName !=', '');
        if (!empty($data['select_string'])) {
          $this->db->select($data['select_string']);
        }else {
          $this->db->select('*');
        }

        if (!empty($data['limit'])) {
          $this->db->limit($data['limit']);
        }

        $this->db->join('vender2 as customer_2', 'customer_1.cusnum = customer_2.cusnum', 'right');
        $this->db->join('vender3 as customer_3', 'customer_1.cusnum = customer_3.cusnum', 'right');
        $this->db->from('vender1 as customer_1');
      }

      try {
        $response['data'] = $this->db->get()->result();
        $response['status'] = true;
      } catch (Exception $e) {
        // $this->set_error_message($e);
        $response['message'] = $e->getMessage();
        $response['status'] = false;
      }

      return $response;
    }

    public function loadList() {
        $sql = $this->db->query("SELECT * FROM area_list WHERE `area_name` !='';");
        return $sql->result();
    }

    public function get_currency_acc_customer($currency){

      $currency =  $this->db->escape($currency);
      $sql    =   "SELECT * FROM `chartaccount` ca WHERE accountType='Account Receivable' AND active = '1' AND currency= $currency";

      return $this->db->query($sql)->result();
    }

  }
