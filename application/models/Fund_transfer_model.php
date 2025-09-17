<?php
/*
 * Developer : Thiwanka Sandaruwan.
 * Date : 2016-02-18  
 */


if (!defined('BASEPATH'))
    exit('No direct script access allowed!!!!!');

class Fund_transfer_model extends CI_Model {

    public $last_id;
    public $serialNoNew;

    public function getSavedAutoIncrement(){
        $id =   $this->id;
        $id2    =       $this->input->post("id");

        if(empty($id)){
            $id=$this->last_id;
        }
        if(empty($id)){
            $id=$id2;
        }
        return $id;
    }
  
    public function __construct() {
        parent::__construct();
        $this->load->model('Form_serial_model');
    }
	
	public function getBalance($bank){
		$bank	=	$this->db->escape($bank);
		$date	=	$this->db->escape(date("Y-m-d"));
		
		return $this->db->query("CALL Bank_balance($bank,$date)")->result();
	}

    public function listCompany() {
        $sql = $this->db->query('SELECT *FROM fund_transfer ORDER BY id DESC');
        return $sql->result();
    }

    public function insertData() {

        $this->serialNoNew = $this->Form_serial_model->getRealSerialNumber("Fund Transfer");

        $id = 0;
        $amount1 = $this->input->post('amount_md_txt');
        $amount = (float)str_replace(',', '', $amount1);
        
        $this->db->trans_start();
		$cur	=	$this->db->escape($this->input->post('currency_md_txt'));
        $rate = $this->db->query("SELECT rate FROM curancyedit WHERE curancyedit.`curanName`=$cur")->result();
		
		$rate2=$rate[0]->rate;
        $userName = $_SESSION['session_user_data']['userName'];
        $balance_1 = $this->input->post('balance1_for_db');
        $balance_2 = $this->input->post('balance2_for_db');

        $balance1 = $balance_1 - $amount;
        $balance2 = $balance_2 + $amount;

        $data = array(
            'date' => $this->input->post('date_md_txt'),
            // 'serialNo' => $this->input->post('number_md_txt'),
            'serialNo' => $this->serialNoNew,
            'transFrom' => $this->input->post('from_md_txt'),
            'transTo' => $this->input->post('to_md_txt'),
            'currency' => $this->input->post('currency_md_txt'),
            'transAmount' =>$amount,
            //'bank' => $this->input->post('thi'),
            'memo' => $this->input->post('memo_md_txt'),
            'rate' => $rate2,
            'Save_User' => $userName,
            'balance1' =>$balance1,
            'balance2' =>$balance2, 
            'save_datetime'=>date("Y-m-d H:i:s")
        );


        $this->db->insert('fund_transfer',$data);
        $id = $this->db->insert_id();
        $this->last_id  =   $id;
     
        return $this->db->trans_complete();
    }

    public function fundSummery($id){
        //echo $id; exit();
        $sql = $this->db->query("SELECT * FROM fund_transfer WHERE id=".$this->db->escape($id));
        return $sql->result();
    }
    
    
    
//    public function GetselectUpdate($id) {
//      
//        return $this->db->query("SELECT * From company where id ='$id'")->result();
//
//    }

//  
//    public function updateData($cusID) {
//     
//
//     
//
//
//        $this->db->trans_start();
//        //echo $cusID; exit('cus id ok');
//        $data = array(
//            'comName' => $this->input->post('company_md_txt'),
//            'legalName' => $this->input->post('legal_md_txt'),
//            'address' => $this->input->post('address_md_txt'),
//            'phone' => $this->input->post('phone_md_txt'),
//            'fax' => $this->input->post('fax_md_txt'),
//            'email' => $this->input->post('email_md_txt'),
//            'web' => $this->input->post('web_md_txt'),
//            'month' => $this->input->post('financial_md_txt'),
//            'country' => $this->input->post('country_md_txt'),
//            'currency' => $this->input->post('currency_md_txt'),
//            'logo' => $this->input->post('logo'),
//            'tinNo' => $this->input->post('tin_no'),
//            'vatNo' => $this->input->post('vat_no'),
//            'svatNo' => $this->input->post('svat_no'),
//            'brNo' => $this->input->post('br_no'),
//        );
//        $where['id'] = $cusID;
//        $this->db->update('company', $data, $where);
//
//    
//        return $this->db->trans_complete();
//    }
 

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

       public function loadBankAcc() {
        $name = '';
        $result = $this->db->query("SELECT subName,subName2,accountName FROM chartaccount WHERE accountType='Bank' ORDER BY SUBSTRING_INDEX(subName2, ':', 0) ASC,
                  SUBSTRING_INDEX(subName2, ':', 1) ASC,
                  SUBSTRING_INDEX(subName2, ':', 2) ASC,
                  SUBSTRING_INDEX(subName2, ':', 3) ASC,
                  SUBSTRING_INDEX(subName2, ':', 4) ASC,
                  SUBSTRING_INDEX(subName2, ':', 5) ASC,
                  SUBSTRING_INDEX(subName2, ':', 6) ASC ;");
        $count = $result->num_rows();
        $query = $result->result();
        $arrSubItem = array();
        if (!empty($result)) {
            for ($i = 0; $i < $count; $i++) {
                $value = $query[$i]->accountName;
                $sb2 = $query[$i]->subName2;
                $space = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                $totspaces = '&nbsp;';
                $item = str_replace(':', '', substr($sb2, strrpos($sb2, ':')));
                $NumSpace = substr_count($sb2, ':');

                while ($NumSpace > 0) {
                    $totspaces .=$space;
                    $NumSpace--;
                }
                $name = $totspaces . $item;

                $arrSubItem[$i]['value'] = $sb2;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }
    public function balanceFrom() {
          $data = array(
               'balance' => $this->input->post('balance'),
            );
           $bank = $data['balance'];
           
          //return $this->db->query("SELECT total FROM deposit_header WHERE depositTo= '$bank'")->result();
    }
    
    public function loadCurrency() {
        return $this->db->query("SELECT curanSymble,homecurancy FROM curancyedit ")->result();
    }

     public function GenarateSerialNo() {
        $this->serialNo = $this->db->query("SELECT MAX(CAST(serialNo AS UNSIGNED))AS max_id FROM fund_transfer ORDER BY serialNo DESC")->result();
        return $this->serialNo;
    }



}

