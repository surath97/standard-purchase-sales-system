<?php
defined('BASEPATH') OR exit('No direct script access allowed!');
/*
 * Developer : Dilan Chathuranga
 * Date : 2015-09-13 
 */

class Chatof_account_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function getSubAccount($id){
        return $this->db->query("SELECT * FROM `chartaccount` WHERE subAccount=".$this->db->escape($id))->result();
    }

    public function getAvailableBooks(){
        $sql    =   "SELECT bookName FROM chque_book_header WHERE bookName NOT IN (SELECT bookName FROM `chartaccount` WHERE !ISNULL(bookName))";

        return $this->db->query($sql)->result();
    }

    public function get_sub_acc($id){
        $res    =    $this->db->query("SELECT * FROM `chartaccount` WHERE id=".$this->db->escape($id))->result();

        return $res[0]->subName2;
    }
    
    public function gethomeCurrency(){
        $res    =    $this->db->query("SELECT curanSymble FROM `curancyedit` WHERE homecurancy='yes'")->result();
        return $res;
    }

    public function getCurrency(){
        $res    =    $this->db->query("SELECT curanSymble FROM `curancyedit`  order by homecurancy DESC ")->result();
        return $res;
    }

    public function check_account_no($id,$no){
        $res    =   $this->db->select('number,id')->from('chartaccount')->where('userDifineNo',$no);

        if(!empty($id)){
            $this->db->where('id<>',$id);
        }

        return $this->db->get()->num_rows();
    }

    public function addForm() {
//        echo 'sdafhilug';
//                echo '<br>';
        $this->db->trans_start();
        $bookName   =   $this->input->post('bookName');
        if(empty($bookName)){$bookName=null;}

        if($this->check_account_no('',$this->input->post('userDifineNo'))>0){
            $this->session->set_flashdata("error_msg", "Account no is already used for another account");
            redirect(base_url('account_controll/LoadAddNewAccountView'));
            return false;
        }
        $data = array(
            'number' => $this->input->post('no1'),
            'accountType' => $this->input->post('account_type'),
            'accountName' => $this->input->post('name'),
            'Description' => $this->input->post('description'),
//            'Note' => $this->input->post('note'),
//            'Tax_Line' => $this->input->post('tax'),
            'currency' => $this->input->post('currency'),
            'subName' => $this->input->post('name'),
            'subName2' => $this->input->post('name'),
            'userDifineNo' => $this->input->post('userDifineNo'),
            'startingIdx' => $this->input->post('accCode'),
            'accountNum' => $this->input->post('accountNum'),
            'wc_type' => $this->input->post('wc_type'),
            'accpayName' => $this->input->post('accpayName'),
            'bookName' => $bookName,
        );
        $this->db->insert('chartaccount', $data);
        return $this->db->trans_complete();
    }

    function getSubCmbData() {

        $selectedType = $this->input->post('selectText');
        //$accType=$this->input->post('AcName');
        $accName = $this->input->post('AcName');
        $currency = $this->input->post('Curr');

        $res = $this->db->query("SELECT 
                                        subName, 
                                        subName2, 
                                        userDifineNo,
                                        LENGTH(subName2) - LENGTH(REPLACE(subName2, ':', '')) AS `number`,
                                        currency 
                                        FROM chartaccount WHERE accountType='$selectedType' 
                                       -- HAVING `number`<7 
                                       and `currency` ='$currency'
                                        ORDER BY SUBSTRING_INDEX(subName2 ,':',0) ASC,
                                        SUBSTRING_INDEX(subName2 ,':',1) ASC, 
                                        SUBSTRING_INDEX(subName2 ,':',2) ASC, 
                                        SUBSTRING_INDEX(subName2 ,':',3) ASC , 
                                        SUBSTRING_INDEX(subName2 ,':',4) ASC , 
                                        SUBSTRING_INDEX(subName2 ,':',5) ASC , 
                                        SUBSTRING_INDEX(subName2 ,':',6) ASC")->result();


        echo json_encode($res);
//         echo '<PRE>';        print_r( $res->result());        exit();
    }

    function getSubCmbData_update() {

        $selectedType = $this->input->post('selectText');
        //$accType=$this->input->post('AcName');
        $accName = $this->input->post('AcName');
        $currency = $this->input->post('Curr');

//        echo $selected;        exit();
        // $res=  $this->db->query("SELECT  subName,  subName2,   LENGTH(subName2) - LENGTH(REPLACE(subName2, ":", "")) AS `number`,  currency FROM chartaccount WHERE accountType= ".$accType.' AND NOT accountName='.$accName.' HAVING `number`<4 AND `currency` ='. $currency ." ORDER BY SUBSTRING_INDEX(subName2 ,":",0) ASC, SUBSTRING_INDEX(subName2 ,":",1) ASC,  SUBSTRING_INDEX(subName2 ,":",2) ASC,    SUBSTRING_INDEX(subName2 ,":",3) ASC ,  SUBSTRING_INDEX(subName2 ,":",4) ASC")->result();
//        $res=  $this->db->query('SELECT  subName,  subName2,   LENGTH(subName2) - LENGTH(REPLACE(subName2, ":", "")) AS `number`,  currency FROM chartaccount WHERE accountType= '.$accType.'  HAVING `number`<4 ORDER BY SUBSTRING_INDEX(subName2 ,":",0) ASC, SUBSTRING_INDEX(subName2 ,":",1) ASC,  SUBSTRING_INDEX(subName2 ,":",2) ASC,    SUBSTRING_INDEX(subName2 ,":",3) ASC ,  SUBSTRING_INDEX(subName2 ,":",4) ASC')->result();
//        $res=  $this->db->query("SELECT  subName,  subName2,    currency FROM chartaccount WHERE accountType = '$accType'")->result();

        $res = $this->db->query("SELECT 
                                        subName, 
                                        subName2, 
                                        userDifineNo,
                                        LENGTH(subName2) - LENGTH(REPLACE(subName2, ':', '')) AS `number`,
                                        currency 
                                        FROM chartaccount WHERE accountType='$selectedType' AND NOT accountName='$accName' 
                                        HAVING `number`<4 and `currency` ='$currency'
                                        ORDER BY SUBSTRING_INDEX(subName2 ,':',0) ASC,
                                        SUBSTRING_INDEX(subName2 ,':',1) ASC, 
                                        SUBSTRING_INDEX(subName2 ,':',2) ASC, 
                                        SUBSTRING_INDEX(subName2 ,':',3) ASC , 
                                        SUBSTRING_INDEX(subName2 ,':',4) ASC")->result();


        echo json_encode($res);
//         echo '<PRE>';        print_r( $res->result());        exit();
    }

    function GetNumber() {
        return $this->db->query("Select MAX(id) AS max_id from chartaccount")->result();
    }

    function getAccountName($lveName) {
        $Result = $this->db->query("select * FROM chartaccount WHERE lower(accountName)='$lveName'")->result();

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }
    function getAccountBankName() {
        $Result = $this->db->query("select * FROM chartaccount WHERE accountType='Bank'")->result();
    
        return $Result;
    }

    public function saveAccodingToSub() {
        $LongSubAccName = $this->input->post('subItemOf');
        $res = $this->db->query("SELECT id FROM chartaccount where subName2 ='$LongSubAccName'")->result();
        $subAccount = $res[0]->id;

        $AccName = $this->input->post('name');

        if (strlen($LongSubAccName) > 0) {
            $NOColuns = substr_count($LongSubAccName, ':');
//            $noOfColum = $count;
            $LongAccNameWithSpace = $AccName;



            for ($a = 0; $NOColuns >= $a; $a++) {
                if ($a < 6) {
                    $LongAccNameWithSpace = "      " . $LongAccNameWithSpace;
                } else {

                }
            }

            $LongAccName = $LongSubAccName . ":" . $AccName;


            $sub = 'N';    
            if(!empty($this->input->post('chkSubItm'))){
                $sub = 'Y';
            }
            $bookName   =   $this->input->post('bookName');
            if(empty($bookName)){$bookName=null;}

            if($this->check_account_no('',$this->input->post('userDifineNo'))>0){
                $this->session->set_flashdata("error_msg", "Account no is already used for another account");
                redirect(base_url('account_controll/LoadAddNewAccountView'));
                return false;
            }

            $data = array(
                'number' => $this->input->post('no1'),
                'accountName' => $this->input->post('name'),
                'subAccount' => $subAccount,
                'accountType' => $this->input->post('account_type'),
                'Description' => $this->input->post('description'),
//                'Note' => $this->input->post('note'),
//                'Tax_Line' => $this->input->post('tax'),
                'sub' => $sub,
                'subName' => $LongAccNameWithSpace,
                'subName2' => $LongAccName,
                'currency' => $this->input->post('currency'),
                'userDifineNo' => $this->input->post('userDifineNo'),
                'startingIdx' => $this->input->post('accCode'),
                'accountNum' => $this->input->post('accountNum'),
                'wc_type' => $this->input->post('wc_type'),
                'accpayName' => $this->input->post('accpayName'),

                'bookName' => $bookName,
                
            );

            return $this->db->insert('chartaccount', $data);
        }
//          echo '<pre>';
//        echo($LongAccNameWithSpace);
//        exit();        
    }

    var $id;
//    var $i=0;
    var $accName;
    var $accSubName2;
    var $accSubName;
    var $MainAccID;
    var $dataArr = array();

//    public $arr = array();

    public function updateFormCheckUnclick() {
        $this->db->trans_start();
        $AccountName = $this->input->post('name');
        $id = $this->input->post('no1');
        $bookName   =   $this->input->post('bookName');
        if(empty($bookName)){$bookName=null;}
        if($this->check_account_no($id,$this->input->post('userDifineNo'))>0){
            $this->session->set_flashdata("error_msg", "Account no is already used for another account");
            redirect(base_url('Chatof_account_controll/selectUpdate/' . $id));
            return false;
        }
        $sub = 'N';    
        $data = array(
            'number' => $this->input->post('no1'),
//            $this->db->set('accountType', 'NULL', false),
//            'accountType' => $this->input->post('account_type'),
            'accountName' => $this->input->post('name'),
//            $this->db->set('subAccount', 'NULL', false),
            'subAccount' => NULL,
            'Description' => $this->input->post('description'),
//            'Note' => $this->input->post('note'),
            'Tax_Line' => $this->input->post('tax'),
            'subName' => $this->input->post('name'),
            'subName2' => $this->input->post('name'),
            'sub' => $sub,
            'currency' => $this->input->post('currency'),
            'userDifineNo' => $this->input->post('userDifineNo'),
            'startingIdx' => $this->input->post('accCode'),
            'accountNum' => $this->input->post('accountNum'),
            'wc_type' => $this->input->post('wc_type'),
            'accpayName' => $this->input->post('accpayName'),
            'bookName' => $bookName,
        );
        $where['id'] = $id;

        $up = $this->db->update('chartaccount', $data, $where);

//                  echo '<pre>';
//        echo($up);
//        exit();  
        $this->updateSubs($AccountName, $AccountName, $id, $AccountName);
        return $this->db->trans_complete();
//        exit('llllll nw');
//        return $up;
    }

    private static $i = 0;
    private static $arr = array();

    public function updateSubs($mainAccName, $fullMainAccName, $mainAccID, $mainSubSpace) {
//        try {            
        $spaces = substr_count($fullMainAccName, ":");
        if ($spaces == 0) {
            $mainSubSpace = "   ";
        } else {
            for ($b = 0; $spaces > $b; $b++) {
                if ($b < 6) {
                    $mainSubSpace = "      ";
                } else {
                    
                }
            }
        }
        $resultSet = $this->db->query("SELECT id,accountName FROM chartaccount WHERE subAccount='$mainAccID'")->result();

        self::$i;

        if (!empty($resultSet)) {

            foreach ($resultSet as $value) {

                $id = $value->id;
                $accName = $value->accountName;
                $accSubName2 = $fullMainAccName . ":" . $accName;
                $accSubName = $mainSubSpace . $accName;

                $data = array(
                    'subName' => $accSubName,
                    'subName2' => $accSubName2,
                );
                $where['id'] = $id;
                $this->db->update('chartaccount', $data, $where);

                $this->updateSubs($accName, $accSubName2, $id, $accSubName); // recursion call
            }
            echo '<PRE>';
            print_r(self::$arr);

//            exit();
        }
    }

    public function updateCheckClick() {

        $LongSubAccName = $this->input->post('subItemOf');
        $id = $this->input->post('no1');

        $res = $this->db->query("SELECT id FROM chartaccount where subName2 ='$LongSubAccName'")->result();

        $subAccount = $res[0]->id;

        $AccName = $this->input->post('name');

        if (strlen($LongSubAccName) > 0) {
            $NOColuns = substr_count($LongSubAccName, ':');
//            $noOfColum = $count;
            $LongAccNameWithSpace = $AccName;

            for ($a = 0; $NOColuns >= $a; $a++) {
                if ($a < 6) {
                    $LongAccNameWithSpace = "      " . $LongAccNameWithSpace;
                } else {
                    
                }
            }
            $LongAccName = $LongSubAccName . ":" . $AccName;

//                  echo '<pre>';
//        echo($LongAccNameWithSpace);
//        exit();
            $bookName   =   $this->input->post('bookName');
            if(empty($bookName)){$bookName=null;}
            if($this->check_account_no($id,$this->input->post('userDifineNo'))>0){
                $this->session->set_flashdata("error_msg", "Account no is already used for another account");
                redirect(base_url('Chatof_account_controll/selectUpdate/' . $id));
                return false;
            }
            $data = array(
                'number' => $this->input->post('no1'),
                'accountName' => $this->input->post('name'),
                'subAccount' => $subAccount,
//                'accountType' => $this->input->post('account_type'),
                'Description' => $this->input->post('description'),
//                'Note' => $this->input->post('note'),
                'Tax_Line' => $this->input->post('tax'),
                'subName' => $LongAccNameWithSpace,
                'subName2' => $LongAccName,
                'sub' => 'Y',
                'currency' => $this->input->post('currency'),
                'userDifineNo' => $this->input->post('userDifineNo'),
                'startingIdx' => $this->input->post('accCode'),
                'accountNum' => $this->input->post('accountNum'),
                'wc_type' => $this->input->post('wc_type'),
                'accpayName' => $this->input->post('accpayName'),
                'bookName' => $bookName,
            );
            $where['id'] = $id;

            $success = $this->db->update('chartaccount', $data, $where);
            $this->updateSubs($AccName, $LongAccName, $id, $LongAccNameWithSpace);
            return $success;
        }
    }

    public function getSubNameTo() {
        $sbName = $this->input->post("OpName");
        $result = $this->db->query("select subName2 WHERE `accountName`='$sbName'")->result();
        echo json_decode($result);
    }

    function GetAccount() {
        return $this->db->query("SELECT * FROM chart_of_account WHERE account_id > '6'");
        //  $r = $this->db->query("SELECT * FROM chart_of_account WHERE account_id > '6'");
        //   echo '<PRE>';        print_r( $r->result());        exit();
//       $r = $this->db->query("SELECT * FROM chart_of_account WHERE account_id > '6'");
//        echo '<PRE>';        print_r( $r->result());        exit();
    }

    public function GetParentAccounts() {
        $quey = $this->db->query('SELECT * FROM chart_of_account');
        return $quey->result();
    }

    function GetSite() {
        $quey = $this->db->query('SELECT * FROM site_list');
        return $quey->result();
    }

    public function GetselectUpdate($id) {
//        $id=$this->input->post('id_areaList');
//        exit($id );
        return $this->db->query("SELECT * FROM chartaccount WHERE `id`='$id'")->result();
    }

    public function updateForm() {

        $id = $this->input->post('id_areaList');

        $bookName   =   $this->input->post('bookName');
        if(empty($bookName)){$bookName=null;}

        if($this->check_account_no($id,$this->input->post('userDifineNo'))>0){
            $this->session->set_flashdata("error_msg", "Account no is already used for another account");
            redirect(base_url('Chatof_account_controll/selectUpdate/' . $id));
            return false;
        }
        $data = array(
            'name' => $this->input->post('name'),
            'Parent_account' => $this->input->post('parent_account'),
            'open_balance' => $this->input->post('opening_balance'),
//            'type' => $this->input->post('account_type'),
//              'as_of' => $this->input->post('as_of'),
            'description' => $this->input->post('description'),
            'userDifineNo' => $this->input->post('userDifineNo'),
            'startingIdx' => $this->input->post('accCode'),
            'accountNum' => $this->input->post('accountNum'),
            'wc_type' => $this->input->post('wc_type'),
            'accpayName' => $this->input->post('accpayName'),
            'bookName' => $bookName,
        );
        $where['account_id'] = $this->input->post('id_areaList');
  
        return $this->db->update('chartaccount', $data, $where);
    }

    public function removeForm() {

        $this->db->trans_start();
        try {
            $id = $this->input->post('no1');
//        $table = array('chart_of_account');
            $where['id'] = $this->input->post('no1');
            $this->db->delete('chartaccount', $where);
        } catch (Exception $exc) {
//            echo $exc->getMessage();
//            echo '<br>';
//            echo $exc->getCode();
            if ($exc->getCode() == 500) {
                $this->session->set_flashdata("foringKey_error_msg", "Unable to remove. Used for Transactions");
                redirect(base_url('Chatof_account_controll/selectUpdate/' . $id));
//                echo 'cnt delete this';
            } else {
                echo $exc->getMessage();
//                echo '<br>';
//                exit();
                return FALSE;
            }
//            exit('s');
        }


        return $this->db->trans_complete();
    }

    public function loadList() {

        return $this->db->query("SELECT * 
            FROM
            chartaccount 
            ORDER BY accountType,
            subName2")->result();
//      return  $this->db->query("SELECT `subName2`,accountType,`accountName`,SUM(`Debit`)-SUM(`credit`) AS amount
//                                FROM `acc_view`
//
//
//                                WHERE `accountType` = 'Bank' OR  `accountType` = 'Account Receivable' OR  `accountType` = 'Other Current Asset'
//                                OR  `accountType` = 'Fixed Asset' OR  `accountType` = 'Account Payable' 
//                                OR  `accountType` = 'Other Current Liability' OR  `accountType` = 'Equity' 
//                                GROUP BY accountType,`accountName`
//
//
//                                UNION ALL
//
//                                SELECT `subName2`,accountType,`accountName`,0.00 AS amount
//                                FROM `acc_view`
//
//
//                                WHERE `accountType` != 'Bank' AND  `accountType` != 'Account Receivable' AND  `accountType` != 'Other Current Asset'
//                                AND  `accountType` != 'Fixed Asset' AND  `accountType` != 'Account Payable' 
//                                AND  `accountType` != 'Other Current Liability' AND  `accountType` != 'Equity' 
//                                GROUP BY accountType,`accountName`
//
//                                ")->result();
    }
      public function is_account_exist($name,$id) {

        $res = $this->db->query("SELECT * FROM `chartaccount` WHERE  `accountName` ='$name' AND `id`!='$id';");
        if ($res->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
//      public function is_account_exist_whenInsert($name,$id) {
//
//        $res = $this->db->query("SELECT * FROM `chartaccount` WHERE  `accountName` ='$name'");
//        if ($res->num_rows() > 0) {
//            return TRUE;
//        } else {
//            return FALSE;
//        }
//    }
    
        public function loadListprint() {
          return $this->db->query("SELECT *
                                        FROM   chartaccount
                                ORDER BY FIELD(accountType,'Bank','Account Receivable','Other Current Asset','Fixed Asset','Account Payable','Other Current Liability','Long Term Liability'
                             ,'Equity','Income','Cost of Goods Sold','Expense','Other Income','Other Expense'
   ) ASC,subName2")->result();
    }
    
     public function is_userDefineNumberExist($id) { 
//          echo $id;

        $res = $this->db->query("SELECT * FROM `chartaccount` WHERE   `userDifineNo`<=>'$id';");
        if ($res->num_rows() > 0) {
//            exit('have');
            return TRUE;
        } else {
//             exit('not');
            return FALSE;
        }
    }
    
    
    public function getAccValidation(){
        
        return $this->db->query("SELECT * FROM acc_num LIMIT 1")->result();
    }

    public function getAccountListExport()
    {
         return $this->db->query("SELECT `subName`,`Description`,`accountType`,`accountNum`,`userDifineNo` FROM `chartaccount` ORDER BY subName2")->result();
    }


    
    public function get_to_export($data = '')
    {
      if (!empty($data)) {
        $this->db->where('accountName !=', '');
        if (!empty($data['select_string'])) {
          $this->db->select($data['select_string']);
        }else {
          $this->db->select('*');
        }

        if (!empty($data['limit'])) {
          $this->db->limit($data['limit']);
        }

        $this->db->from('chartaccount as ca1');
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
    
public function activeData($id){
    $this->db->trans_start();
        $data = array(
            'active' => 1,
        );
        // $where['id'] = $this->input->post('no1');
        $where['id'] = $id;
        $this->db->update('chartaccount', $data, $where);
    return $this->db->trans_complete();
}

public function inactiveData($id){
    $this->db->trans_start();
        $data = array(
            'active' => 0,
        );
        // $where['id'] = $this->input->post('no1');
        $where['id'] = $id;
        $this->db->update('chartaccount', $data, $where);
    return $this->db->trans_complete();
}

}


// end of class

