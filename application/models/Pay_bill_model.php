<?php

date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {  
    exit('No direct script access allowed');
}
/* JE
 * Software Engineer : Dilan Chathuranga
 * Date :‎‎Thursday, ‎December ‎31, ‎2015
 * This part code start on :-‎Tuesday, ‎February ‎02, ‎2016
 */

class Pay_bill_model extends MY_Model { 

    public $paybill_header_lastInsertedID = 0;
    public $paybill_detail_lastInsertedID = 0;
    public $write_cheque_lastInsertedID = 0;
    public $write_cheque_MaxSerial = 0;
    public $vendorAddress = '';
    public $setOffArray;

    public function __construct() {
        parent::__construct();
    }

    public function GenarateSerialNo() {
        return $this->db->query("SELECT MAX(`jurnelno`) AS max_id FROM `jurnal1`")->result();
    }


    public function getSavedAutoIncrement(){
        $id =   "";
        $id2    =       $this->input->post("serialNo");

        if(empty($id)){
            $id=$this->paybill_header_lastInsertedID;
        }
        if(empty($id)){
           // $res=$this->db->select("id")->from("paybill_header")->where('id',$id2)->get()->result();

            $id=$id2;
        }
        return $id;
    }
    public function loadDiscountAccounts(){
        $result = $this->db->query("SELECT id, subName,subName2 FROM chartaccount
                            WHERE `accountType`='Other Income'
                            ORDER BY accountType, 
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC ")->result();
        return $result;

    }


    public function GenarateSerialNo2() {
        $res = $this->db->query("SELECT MAX(`id`) AS max_id FROM `paybill_header`")->result();
        return $res[0]->max_id + 1;
    }
	
	public function validateRec($id){
		$count1	= count($this->db->query("SELECT * FROM reconcileexpensescredits WHERE ticked='T' AND billSerial=".$this->db->escape($id))->result());
		$count2	= count($this->db->query("SELECT * FROM reconcileexpensescheques WHERE ticked='T' AND billSerial=".$this->db->escape($id))->result());
		return $count1+$count2;
	}

	public function get_vender_cr_limit($venName){
	    $sql    =   "SELECT creditLimit,c1.`venderName` FROM
                     customerlist1 c1 
                     INNER JOIN customerlist2 c2 ON c2.`vendernum` = c1.`vendernum`
                     WHERE c1.`venderName`=".$this->db->escape($venName);
        $res    =   $this->db->query($sql)->result();
        return $res[0]->creditLimit;
    }

	public function get_vender_balance($venName,$accountTyp){
        
        $string = "SELECT `cusName`, SUM(`Amount`) AS `Amount`,`Site` AS `site` FROM `vendordetails2` WHERE";
        if ($venName != 'All') {
            $string .= " `cusName`= '" . $venName . "' AND ";
        }
        if ($accountTyp != 'All') {
            $string .= " `account_Name`= '" . $accountTyp . "' AND ";
        }
        $string .= " cusName!='' GROUP BY `cusName` HAVING SUM(`Amount`)<>0 ORDER BY `cusName`";

        $res     =  $this->db->query($string)->result();

        if (empty($res)) {
            return 0;

        } else {
            return $res[0]->Amount;
        }

        
    }
    public function loadAccounts() {
        $name = '';
        $result = $this->db->query("SELECT subName,accountType,subName2 FROM chartaccount ORDER BY accountType, SUBSTRING_INDEX(subName2, ':', 0) ASC, SUBSTRING_INDEX(subName2, ':', 1) ASC,SUBSTRING_INDEX(subName2, ':', 2) ASC,SUBSTRING_INDEX(subName2, ':', 3) ASC, SUBSTRING_INDEX(subName2, ':', 4) ASC,SUBSTRING_INDEX(subName2, ':', 5) ASC,SUBSTRING_INDEX(subName2, ':', 6) ASC ");
        $count = $result->num_rows();
        $query = $result->result();
        $arrSubItem = array();
        if (!empty($result)) {
            for ($i = 0; $i < $count; $i++) {
                $sb2 = htmlentities($query[$i]->subName2);
                $space = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                $totspaces = '&nbsp;';
                $item = str_replace(':', '', substr($sb2, strrpos($sb2, ':')));
                $NumSpace = substr_count($sb2, ':');

                while ($NumSpace > 0) {
                    $totspaces .=$space;
                    $NumSpace--;
                }
                $name = $totspaces . htmlentities($item);

                $arrSubItem[$i]['value'] = $sb2;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }

    public function getCurrencyRate() {
        $symbol = $this->input->post('currency');
        $symbol = $this->db->escape($symbol);
        $rate = $this->db->query("SELECT curanSymble,rate FROM curancyedit WHERE curanSymble=$symbol")->result();
        echo json_encode($rate);
    }

 
    public function insertData() {
        if(!empty($this->input->post("allsetoff"))){
                $allsetoff = rtrim($this->input->post("allsetoff"), ",");
                $allsetoff = explode(",", $allsetoff);

                $this->setoffArray = $allsetoff;
        }else{
            $this->setoffArray  =   array();
        }
        $this->db->trans_start();
        $this->save1();
        $this->save2();
        //$this->saveSetOff2();
        $this->saveSetOff3();
		$this->updateSerial();


        return $this->db->trans_complete();
    }

    public function deleteData($id) {
        $this->db->trans_start();
        $id2 = $this->db->escape($id);
        $wcID = $this->db->query("SELECT * FROM write_cheque_with_paybill WHERE pb_id=$id2")->result();

        $wcID = $wcID[0]->wc_id;

        $this->delete3($wcID);
        $this->delete2($id);
        $this->delete1($id);
        return $this->db->trans_complete();
    }

    public function delete3($id) {
        $where = null;
        $where['id'] = $id;
        $this->db->delete('write_cheque_header', $where);
    }

    public function delete2($id) {
        $where = null;
        $where['id'] = $id;
        $this->db->delete('paybill_header', $where);
    }

    public function delete1($id) {
        $where = null;
        $where['M_id'] = $id;
        $this->db->delete('paybill_detail', $where);
    }

    public function save1() {
        $PDchk = 0;
        $rrr = $this->input->post('pd_cheque');
        if (isset($rrr) == 'chk') {
            $PDchk = 1;
        } else {
            $PDchk = 0;
        }
//        echo '<pre>';
//        echo $this->input->post('A_P_acc');
//        exit('tyy');

        $data1 = array(
            'currency' => $this->input->post('curanSymble'),
            'exchange_rate' => (float) str_replace(',', '', $this->input->post('ex_rate')),
          
            'payment_method' => $this->input->post('method_pay'),
            'save_datetime' => date('Y-m-d H:i:s'),
            'date' => $this->input->post('report_date'),
            'save_user' => $_SESSION['session_user_data']['userName'],
            'Cheque_No' => $this->input->post('chequeno'),
            'memo' => $this->input->post('memo'),
            'site' => $this->input->post('siteName'),
            'class' => $this->input->post('className'),
//            'class' => $this->input->post('method_pay'),
//            'site' => date('Y-m-d H:i:s'),
//            'rep' => $this->input->post('currency_mainTxt'),
            'currency' => $this->input->post('homeCurrency'),
            'vender' => $this->input->post('filterBy'),
            'bank_account' => $this->input->post('paymentAcc'),
//            'ap_account' =>'Account Payable',
            'ap_account' => $this->input->post('A_P_acc'),
            'PD' => $PDchk,
            'PD_date' => $this->input->post('pd_cheque_date'),
            'chqserial' => $this->input->post('chqserial'),
            'discount_account' => $this->input->post('discount_account'),
            'discount_date' => $this->input->post('discount_date'),
            'discount' => (float) str_replace(',', '', $this->input->post('total_discount')),

            'total'=> (float) str_replace(',', '', $this->input->post('lbltotalPayment2')),
            'amount_due'=> (float) str_replace(',', '', $this->input->post('lblamountDue2')),
            'payment_am'=> (float) str_replace(',', '', $this->input->post('lbltotalPayment3')),
            'total_discount'=> (float) str_replace(',', '', $this->input->post('total_discount')),
            'total_payment'=> (float) str_replace(',', '', $this->input->post('lbltotalPayment2')),
            'credit_am'=> (float) str_replace(',', '', $this->input->post('lbltotalPayment3cr')),

        );
        $this->db->insert('paybill_header', $data1);
        $this->paybill_header_lastInsertedID = $this->db->insert_id();
    }


    public function newSerialNo($bankAcc) {
        $this->db->trans_start();

        $bankName = $bankAcc;

        $words = preg_split("/\s+/", $bankName);

        $startIndex = "";
        foreach ($words as $row) {
            $startIndex.=strtoupper($row[0]);
        }

        $res = $this->db->query("SELECT * FROM wc_serial WHERE bankName=" . $this->db->escape($bankName))->result();

        if (count($res) < 1) {
            $data = array("bankName" => $bankName,
                //"startIndex"=>$startIndex,
                "number" => 1);
            $this->db->insert("wc_serial", $data);
        }

        $res = $this->db->query("SELECT (CAST(wc_serial.number AS UNSIGNED))AS max_id,ca.`startingIdx` AS 'startIndex',wc_serial.number,wc_serial.bankName,ca.id AS 'accid' FROM wc_serial INNER JOIN chartaccount ca ON ca.`subName2` = wc_serial.bankName WHERE wc_serial.bankName=" . $this->db->escape($bankName))->result();

        $this->db->trans_complete();

        return $res;
    }


    public function save2() {
        try {

            $grn_refNo = NULL;
            $bill_refNo = NULL;
            $deposite_refNo = NULL;
            $wc_refNo = NULL;
            $jurnal_refNo = NULL;
            $wc_saved   =   FALSE;


            $numRow = $this->input->post('tblRWcount');

            $temp_storeArray = array();
            for ($i = 0; $i < $numRow; $i++) {
                $grn_refNo = NULL;
                $bill_refNo = NULL;
                $deposite_refNo = NULL;
                $wc_refNo = NULL;
                $jurnal_refNo = NULL;
//                $vendorName=
                $has_generate_writeCheque = TRUE;
                $vendor = $this->input->post('vender_txt' . $i);
                $amountToPay = (float) str_replace(',', '', $this->input->post('amtTopay_txt' . $i));
                $checked = $this->input->post('chk_bx' . $i);
                $type = $this->input->post('type_txt' . $i);
                if (isset($checked)) {
                    $grn_refNo = NULL;
                    $bill_refNo = NULL;
                    $deposite_refNo = NULL;
                    $wc_refNo = NULL;
                    $jurnal_refNo = NULL;
                    $setAmount = NULL;
                    $setId = NULL;
                    $setType = NULL;
                    $payType = NULL;
                    $payId = NULL;
                    if ($type == 'GRN') {
                        $grn_refNo = $this->input->post('refNo_txt' . $i);
                    } else if ($type == 'Bill') {
                        $bill_refNo = $this->input->post('refNo_txt' . $i);
                    } else if ($type == 'Deposite') {
                        $deposite_refNo = $this->input->post('refNo_txt' . $i);
                    } else if ($type == 'WC') {
                        $wc_refNo = $this->input->post('refNo_txt' . $i);
                    } else if ($type == 'Journal') {
                        $jurnal_refNo = $this->input->post('refNo_txt' . $i);
                    }
//                    echo $type;




                    $data1 = array(
                        'M_id' => $this->paybill_header_lastInsertedID,
                        'tick' => $this->input->post('0'),
                        'due_date' => $this->input->post('dateDue_txt' . $i),
                        'vender' => $this->input->post('vender_txt' . $i),
                        'manualno' => $this->input->post('billNo_txt' . $i),
                        'serial_No' => $grn_refNo, // $this->input->post('creadit_txt' . $i),
                        'bill_serial_No' => $bill_refNo, //$this->input->post('memo_txt' . $i),
                        'credit_used' => (float) str_replace(',', '', $this->input->post('creditUse_txt' . $i)),
                        'amount_pay' => (float) str_replace(',', '', $this->input->post('amtTopay_txt' . $i)) +  (float) str_replace(',', '', $this->input->post('discount_txt' . $i)), // (int) $this->input->post('amtTopay_txt' . $i),
                        'total_amt' => (float) str_replace(',', '', $this->input->post('totPayment_txt' . $i)) +  (float) str_replace(',', '', $this->input->post('discount_txt' . $i)), //(int) $this->input->post('totPayment_txt' . $i),
                        'due_amount' => (float) str_replace(',', '', $this->input->post('amtDue_txt' . $i)), // (int) $this->input->post('amtDue_txt' . $i),
                        'discount' => (float) str_replace(',', '', $this->input->post('discount_txt' . $i)),
                        'deposite_No' => $deposite_refNo, //$this->input->post('tot_dr'),
                        'jurnal_No' => $jurnal_refNo, //$this->input->post('tot_cr'),
                    );
                    if(!empty($bill_refNo)){

                        $sql = "UPDATE bill_header SET isPaid = 1 WHERE ID = '$bill_refNo'";
                        $this->db->query($sql);
                    }
                    $this->db->insert('paybill_detail', $data1);
                    $this->paybill_detail_lastInsertedID = $this->db->insert_id();

                    for ($c = 0; $c < count($this->setoffArray); $c++) {
                        $field = explode("#%", $this->setoffArray[$c]);
                        if (count($field) > 2) {
                            $setAmount = $field[0];
                            $setId = $field[1];
                            $setType = $field[2];
                            $payType = $field[3];
                            $payId = $field[4];
                        }
//                    echo $payType;
//                    echo "<br/>";
//                    echo $type;
//                    die(); 

                        if ($payType == $type AND $payId = $this->input->post('refNo_txt' . $i)) {
                            $this->setoffArray[$c].="#%" . $this->paybill_detail_lastInsertedID;
//                        echo "ASDADAASD";
//                        die();
                        }
                    }
//                      die();

                    if ($type == 'GRN') {
                        
                    } elseif ($type == 'Bill') {
                        
                    } elseif ($type == 'Deposite') {
                        
                    } elseif ($type == 'WC') {
                        
                    } elseif ($type == 'Journal') {
                        
                    }


//                    if ($amountToPay != 0) {
                    $this->loadWritechequeMaxserial();
                    $this->getVendorAddress($vendor);




//                    if ($has_generate_writeCheque == TRUE) {
                    if (in_array($this->input->post('vender_txt' . $i), $temp_storeArray)) {
                        continue;
                    } else {
                        $amtTopay = 0;
                        for ($j = 0; $j < $numRow; $j++) {
                            $chk = $this->input->post('chk_bx' . $j);
                            if (isset($chk)) {
                                $gridVendor = $this->input->post('vender_txt' . $j);
                                if ($vendor == $gridVendor) {
                                    $amtTopay += (float) str_replace(',', '', $this->input->post('amtTopay_txt' . $j));
                                }
                            } else {
                                continue;
                            }
                        }
//                        echo '------------------------------------------------------------';
                        array_push($temp_storeArray, $vendor);
//                        echo $amtTopay;
//                        
//                        echo '<br>';
//                        print_r($temp_storeArray);
//                        echo '<br>';
//                        echo $vendor;
                        $rrr = $this->input->post('pd_cheque');

                        if (isset($rrr) == 'chk') {
                            $PDchk = 1;
                        } else {
                            $PDchk = 0;
                        }

						$chqDate	=	$this->input->post("pd_cheque_date");
						if($chqDate==""){
							$chqDate	=	$this->input->post('report_date');
						}


                        $this->load->model("Form_serial_model");
                        $serial_wc = $this->Form_serial_model->getRealSerialNumber("WC");

                        $data2 = array(
                            'SerialNo' => $serial_wc,
                            //'SerialNo' => $this->input->post('chqserial'),
                            'Name_Vendor' => $vendor, // $this->input->post('vender_txt' . $i),
                            'Name_Type' => 'Vendor',

                            'Site' => $this->input->post('siteName'),
                            'Class' => $this->input->post('className'),
                            'Address' => $this->vendorAddress,
                            'Date' => $this->input->post('report_date'), // $this->input->post('creadit_txt' . $i),
                            'Memo' => $this->input->post('memo'), // $this->input->post('creadit_txt' . $i),
                            'Save_Date_Time' => date('Y-m-d H:i:s'), //$this->input->post('memo_txt' . $i),
                            'Save_User' => $_SESSION['session_user_data']['userName'],
                            'Amount' => (float) $amtTopay, //str_replace(',', '', $this->input->post('amtTopay_txt' . $i)), // (int) $this->input->post('amtTopay_txt' . $i),
                            'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('ex_rate')), //(int) $this->input->post('totPayment_txt' . $i),
                            'Acc_Name' => $this->input->post('paymentAcc'), // (int) $this->input->post('amtDue_txt' . $i),
                            'Acc_Currency' => $this->input->post('homeCurrency'), //$this->input->post('homeCurrency'),
                            'Payment_Method' => $this->input->post('method_pay'),
                            'Cheque_No' => $this->input->post("chequeno"), //$this->input->post('tot_cr'),
                            'Cheque_Date' => $chqDate, //$this->input->post('tot_cr'),
                            'PD' => $PDchk,
                            'Type' => 'PayBill', //$this->input->post('tot_cr'),
                            'foriegn_currency' => $this->input->post('homeCurrency'),
                        );


                        $this->db->insert('write_cheque_header', $data2);
                        $this->write_cheque_lastInsertedID = $this->db->insert_id();
                        $wc_saved   =   TRUE;

                        $data3 = array(
                            'M_ID' => $serial_wc,
                            'Vendor_Job' => $vendor, // $this->input->post('vender_txt' . $i),
                            'Customer_type' => 'Vendor',
                            'Amount' => (float) $amtTopay, //str_replace(',', '', $this->input->post('amtTopay_txt' . $i)), // (int) $this->input->post('amtTopay_txt' . $i),
                            'Acc_Name' => $this->input->post('paymentAcc'),
                        );
//                        $this->db->insert('write_cheque_expenses', $data3);
                    }



//                        $has_generate_writeCheque = FALSE;
//                    }
                    $data3 = array(
                        'wc_id' => $this->write_cheque_lastInsertedID,
                        'pb_id' => $this->paybill_header_lastInsertedID,
                        'pb_detail_id' => $this->paybill_detail_lastInsertedID,
                        'gain_lost_amount' => 0,
                    ); 
                    $this->db->insert('write_cheque_with_paybill', $data3);
					
					
					
                } else {
                    continue;
                }
            }

            if($wc_saved==FALSE){

                $rrr = $this->input->post('pd_cheque');

                if (isset($rrr) == 'chk') {
                    $PDchk = 1;
                } else {
                    $PDchk = 0;
                }

                $chqDate	=	$this->input->post("pd_cheque_date");
                if($chqDate==""){
                    $chqDate	=	$this->input->post('report_date');
                }
                $this->load->model("Form_serial_model");
                $serial_wc = $this->Form_serial_model->getRealSerialNumber("WC");

                $data2 = array(
                    'SerialNo' => $serial_wc,
                    'Name_Vendor' => $vendor,
                    'Name_Type' => 'Vendor',
                    'Site' => $this->input->post('siteName'),
                    'Class' => $this->input->post('className'),
                    'Address' => $this->vendorAddress,
                    'Date' => $this->input->post('report_date'),
                    'Memo' => $this->input->post('memo'),
                    'Save_Date_Time' => date('Y-m-d H:i:s'),
                    'Save_User' => $_SESSION['session_user_data']['userName'],
                    'Amount' => (float) $amtTopay,
                    'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('ex_rate')),
                    'Acc_Name' => $this->input->post('paymentAcc'),
                    'Acc_Currency' => $this->input->post('homeCurrency'),
                    'Payment_Method' => $this->input->post('method_pay'),
                    'Cheque_No' => $this->input->post("chequeno"),
                    'Cheque_Date' => $chqDate,
                    'PD' => $PDchk,
                    'Type' => 'PayBill',
                    'foriegn_currency' => $this->input->post('homeCurrency'),
                );

                $this->db->insert('write_cheque_header', $data2);
                $this->write_cheque_lastInsertedID = $this->db->insert_id();

            }
//            exit('call exit');
        } catch (Exception $ex) {
            echo $ex->getMessage();
//          exit('asdasdasd');
            return FALSE;
        }
    } 

    public function isapproved($id){
	    $wcId   =   $this->db->select("*")->from('write_cheque_with_paybill')->where("pb_id",$id)->get()->result();

	    if(isset($wcId[0])){

	        $app    =   $this->db->select("*")->from("approve_write_cheque")
                        ->where("write_ckID",$wcId[0]->wc_id)
                        ->where("app","T")
                        ->get()->result();
          
	        if(isset($app[0])){
	            return true;
            }else{
	            return false;
            }
        }


    }
	public function updateSerial(){
		$bankName	= $this->db->escape($this->input->post('paymentAcc'));
		$startIndex	= $this->db->escape($this->input->post('startIndex'));
		
		$this->db->query("UPDATE wc_serial SET number=number+1 WHERE bankName=$bankName");
		//$this->db->query("UPDATE wc_serial SET startIndex=$startIndex WHERE bankName=$bankName AND startIndex=''");
		
	}

    // BY NUSHKY


    public function saveSetOff3(){



        for ($z = 0; $z < count($this->setoffArray); $z++) {
            $field = explode("#%", $this->setoffArray[$z]);

            $setAmount = $field[0];
            $setId = $field[1];
            $setType = $field[2];
            $payType = $field[3];
            $payId = $field[4];
            $payId2 = $field[5];

            if($setAmount!=0){
                if ($setType == "GRN Return") {
                    $data = array(
                        "grnRe_id" => $setId,
                        "amount" => $setAmount,
                        "pb_id" => $this->paybill_header_lastInsertedID,
                        "pb_detail_id" => $payId2,
                    );
                    $this->db->insert("grnre_setoff_with_paybill", $data);
                }
                if ($setType == "Write Check") {
                    $data = array(
                        "wc_id" => $setId,
                        "amount" => $setAmount,
                        "pb_id" => $this->paybill_header_lastInsertedID,
                        "pb_detail_id" => $payId2,
                    );

                    $this->db->insert("write_cheque_setoff_with_paybill", $data);


                }

                if ($setType == "Journal") {
                    $data = array(
                        "jurnal_id" => $setId,
                        "amount" => $setAmount,
                        "pb_id" => $this->paybill_header_lastInsertedID,
                        "pb_detail_id" => $payId2,
                    );
                    $this->db->insert("jurnal_setoff_with_paybill", $data);
                }

            }

        }

    }





    public function saveSetOff2() {

        $numFields = $this->input->post("numFields");

        for ($i = 0; $i < $numFields; $i++) {

            $type = $this->input->post("setoffstatus" . $i);
            $balance = (double) (str_replace(",", "", $this->input->post("setofftotal" . $i)) - str_replace(",", "", $this->input->post("setoffbalance" . $i)));
            if ($balance > 0) {
                echo $i . "1" . $this->input->post("setoffserial" . $i);

                $type2 = "";
                if ($type == "GRN Return") {
                    $type2 = "grnRe";
                }
                if ($type == "Write Check") {
                    $type2 = "WC";
                }
                if ($type == "Journal") {
                    $type2 = "Jurnal";
                }
//            if($type=="Deposit"){$type2="Deposite";}

                if ($type == "GRN Return") {
                    $cuspayid2 = "";

                    for ($z = 0; $z < count($this->setoffArray); $z++) {
                        $field = explode("#%", $this->setoffArray[$z]);

                        $setAmount = $field[0];
                        $setId = $field[1];
                        $setType = $field[2];
                        $payType = $field[3];
                        $payId = $field[4];
                        $payId2 = $field[5];
                        if ($setType == "GRN Return" AND $setId == $this->input->post('setoffserial' . $i)) {
                            $cuspayid2 = $payId2;
                        }
                    }
                    $data = array(
                        "grnRe_id" => $this->input->post("setoffserial" . $i),
                        "amount" => $balance,
//                    "setoff_Type"=>$type2,
                        "pb_id" => $this->paybill_header_lastInsertedID,
                        "pb_detail_id" => $cuspayid2,
                    );
//                print_r($data);
                    $this->db->insert("grnre_setoff_with_paybill", $data);
                }

                if ($type == "Write Check") {
                    $cuspayid2 = "";
                    for ($z = 0; $z < count($this->setoffArray); $z++) {
                        $field = explode("#%", $this->setoffArray[$z]);

                        $setAmount = $field[0];
                        $setId = $field[1];
                        $setType = $field[2];
                        $payType = $field[3];
                        $payId = $field[4];
                        $payId2 = $field[5];
                        if ($setType == "Write Check" AND $setId == $this->input->post('setoffserial' . $i)) {
                            $cuspayid2 = $payId2;
                        }
                    }
                    $data = array(
                        "wc_id" => $this->input->post("setoffserial" . $i),
                        "amount" => $balance,
//                    "setoff_Type"=>$type2,
                        "pb_id" => $this->paybill_header_lastInsertedID,
                        "pb_detail_id" => $cuspayid2,
                    );
                    
//                print_r($data);
                    $this->db->insert("write_cheque_setoff_with_paybill", $data);
                }


                if ($type == "Journal") {
                    $cuspayid2 = "";
                    for ($z = 0; $z < count($this->setoffArray); $z++) {
                        $field = explode("#%", $this->setoffArray[$z]);

                        $setAmount = $field[0];
                        $setId = $field[1];
                        $setType = $field[2];
                        $payType = $field[3];
                        $payId = $field[4];
                        $payId2 = $field[5];
                        if ($setType == "Journal" AND $setId == $this->input->post('setoffserial' . $i)) {
                            $cuspayid2 = $payId2;
                        }
                    }
                    $data = array(
                        "jurnal_id" => $this->input->post("setoffserial" . $i),
                        "amount" => $balance,
//                    "setoff_Type"=>$type2,
                        "pb_id" => $this->paybill_header_lastInsertedID,
                        "pb_detail_id" => $cuspayid2,
                    );
//                print_r($data);
                    $this->db->insert("jurnal_setoff_with_paybill", $data);
                }
            }
        }
    }

    public function update() {

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->db->trans_start();
        $this->updateDatas();
        //$this->updateDatas2();
        return $this->db->trans_complete();
    }

    public function updateDatas() {

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $PDchk = 0;
        $rrr = $this->input->post('pd_cheque');
        if (isset($rrr) == 'chk') {
            $PDchk = 1;
        } else {
            $PDchk = 0;
        }
        $data1 = array(
            'payment_method' => $this->input->post('method_pay'),
            'update_datetime' => date('Y-m-d H:i:s'),
            'site' => $this->input->post('siteName'),
            'class' => $this->input->post('className'),
            'memo' => $this->input->post('memo'),
            //    'date' => $this->input->post('report_date'),
            'update_user' => $_SESSION['session_user_data']['userName'],
            'bank_account' => $this->input->post('paymentAcc'),
            // 'ap_account' => $this->input->post('A_P_acc'),
            'Cheque_No' => $this->input->post('chequeno'),
            'PD' => $PDchk,
            'PD_date' => $this->input->post('pd_cheque_date'),
        );
        $serialNo = $this->input->post("serialNo");

        $where = null;
        $where['id'] = $serialNo;
        $this->db->update('paybill_header', $data1, $where);

        $wcId   =   $this->db->select("*")->from("write_cheque_with_paybill")->where('pb_id',$serialNo)->get()->result();

        if(isset($wcId[0])){

            $pd_date    =   $this->input->post('pd_cheque_date');

            if(empty($pd_date)){
                $pd_date    =   $this->input->post("report_date");
            }
            $dataUpdateWc   =   array(
                "PD"=>$PDchk,
                'Site' => $this->input->post('siteName'),
                'Class' => $this->input->post('className'),
                'Memo' => $this->input->post('memo'),
                "Cheque_Date"=>$pd_date
            );

            $this->db->update("write_cheque_header",$dataUpdateWc,array("ID"=>$wcId[0]->wc_id));
        }else{
            die("Unexpected error contact help desk with error code : PB-4041");
        }
    }

    public function updateDatas2() {
        try {

            $grn_refNo = NULL;
            $bill_refNo = NULL;
            $deposite_refNo = NULL;
            $wc_refNo = NULL;
            $jurnal_refNo = NULL;
            $totAm = 0;
            $numRow = $this->input->post('tblRWcount');
//            $temp_storeArray = array();
            for ($i = 0; $i < $numRow; $i++) {
//                $vendorName=
//                $has_generate_writeCheque = TRUE;
                $vendor = $this->input->post('vender_txt' . $i);
//                $amountToPay = (float) str_replace(',', '', $this->input->post('amtTopay_txt' . $i));
//                $checked = $this->input->post('chk_bx' . $i);
                $type = $this->input->post('type_txt' . $i);


                $data1 = array(
//                        'M_id' => $this->paybill_header_lastInsertedID,
//                        'tick' => $this->input->post('0'),
                    'due_date' => $this->input->post('dateDue_txt' . $i),
                    'vender' => $this->input->post('vender_txt' . $i),
//                        'serial_No' => $grn_refNo, // $this->input->post('creadit_txt' . $i),
//                        'bill_serial_No' => $bill_refNo, //$this->input->post('memo_txt' . $i),
//                        'credit_used' => (float) str_replace(',', '', $this->input->post('creditUse_txt' . $i)),
//                        'amount_pay' => (float) str_replace(',', '', $this->input->post('amtTopay_txt' . $i)), // (int) $this->input->post('amtTopay_txt' . $i),
                    'amount_pay' => (float) str_replace(',', '', $this->input->post('totPayment_txt' . $i)), //(int) $this->input->post('totPayment_txt' . $i),
                    'total_amt' => (float) str_replace(',', '', $this->input->post('totPayment_txt' . $i)), //(int) $this->input->post('totPayment_txt' . $i),
//                        'due_amount' => (float) str_replace(',', '', $this->input->post('amtDue_txt' . $i)), // (int) $this->input->post('amtDue_txt' . $i),
//                        'deposite_No' => $deposite_refNo, //$this->input->post('tot_dr'),
//                        'jurnal_No' => $jurnal_refNo, //$this->input->post('tot_cr'),
                );
                $upid = $this->input->post('upID' . $i);
                $serialNo = $this->input->post("serialNo");
//                    print_r($data1);
//                    echo "<br/><br/>".$upid;
//                    die();
                $where = null;
                $where['id'] = $upid;
                $where['M_id'] = $serialNo;
                $this->db->update('paybill_detail', $data1, $where);
                $totAm+=(float) str_replace(',', '', $this->input->post('totPayment_txt' . $i));
            }

            $data2 = array(
                'Amount' => (float) $totAm,
                'Date' => $this->input->post('report_date'),
                'Save_Date_Time' => date('Y-m-d H:i:s'),
                'Save_User' => $_SESSION['session_user_data']['userName'],
                'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('ex_rate')),
                'Acc_Name' => $this->input->post('paymentAcc'),
            );

            $serialNo2 = $this->db->escape($this->input->post("serialNo"));
            $wcID = $this->db->query("SELECT * FROM write_cheque_with_paybill WHERE pb_id=$serialNo2")->result();

            $wcID = $wcID[0]->wc_id;
            $where = null;
            $where['id'] = $wcID;
            $this->db->update('write_cheque_header', $data2, $where);


//            exit('call exit');
        } catch (Exception $ex) {
            echo $ex->getMessage();
            exit('asdasdasd');
            return FALSE;
        }
    }

    public function getVendorAddress($vendor) {//$vendor
//        $vendor = 'American Premium Water';
        $vendor = $this->db->escape($vendor);
        $address = $this->db->query("SELECT address FROM customerlist1 WHERE venderName=$vendor")->result();
        $this->vendorAddress = $address[0]->address;
//        $id = $id[0]->maxId + 1;
//        echo '<pre>';
//        print_r($this->vendorAddress);
    }

    public function loadWritechequeMaxserial() {
        $id = $this->db->query("SELECT MAX(CAST(serialNo AS UNSIGNED))AS maxId FROM write_cheque_header ORDER BY serialNo DESC")->result();
        $id = $id[0]->maxId + 1;
        $this->write_cheque_MaxSerial = str_pad((int) $id, 4, "0", STR_PAD_LEFT);
    }

    public function loadAllJournals() {
        return $this->db->query("SELECT * FROM jurnal1")->result();
    }

    public function get_hederder($num) {
        $num = $this->db->escape($num);
        return $this->db->query("SELECT * FROM paybill_header  WHERE `id`=$num")->result();
    }

    public function get_details($num) {
        $num = $this->db->escape($num);
        return $this->db->query("SELECT * FROM paybill_detail  WHERE `M_id`=$num")->result();
    }

    public function selectJournalUpdate_2($num) {
        $num = $this->db->escape($num);
        $res = $this->db->query("SELECT j2.`id`,j2.`jurnelno`,j2.`date`,j2.`account`,j2.`debit`,j2.`credit`,j2.`memo`,j2.`className`,j2.`Site`,j2.`venname`,j2.`cusname`,j2.`Customer_type`,j2.`totaldebit`,j2.`totalcredit`,j2.`memo2`,j2.`row_id` ,`cha`.`accountType`
                                        FROM jurnal2 j2
                                        INNER JOIN chartaccount cha
                                        ON j2.`account` = cha.subName2
                                        WHERE j2.`jurnelno`=$num");


        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
//            'vendor_cust' => $venAnd_Cus,
        );
    }

    public function loadCustomerOnly() {
        return $this->db->query("SELECT `cusName` AS `cus`,'Customer' AS `Type` FROM `vender1` WHERE `cusName` != '' AND blacklisted = '0' ORDER BY ven ASC")->result();
    }

    public function loadVendorOnly() {
        return $this->db->query("SELECT `venderName` AS `ven`,'Vendor' AS `Type` FROM `customerlist1` WHERE blacklisted = '0' ORDER BY ven ASC")->result();
    }

    public function updateData() {
        $this->db->trans_start();
        $this->jurnalNo = $this->input->post('serialno');
        $this->update1();
        $this->update2();
        return $this->db->trans_complete();
    }

    public function update1() {

        $data1 = array(
//            'jurnelno' => $this->jurnalNo,
            'Date' => $this->input->post('date'),
            'memo2' => $this->input->post('memo_hed'),
            'memo' => $this->input->post('memo'),
            'totaldebit' => $this->input->post('tot_dr'),
            'totalcredit' => $this->input->post('tot_cr'),
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_datetime' => date('Y-m-d H:i:s'),
//            'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
            'Currency' => $this->input->post('currency_mainTxt'),
            'Rate' => $this->input->post('ex_rate'),
            'HomeCurrency' => $this->input->post('currency_mainTxt'),
//            'PD' => $PDchk,
//            'close' => $closed,
        );
//        $this->db->insert('jurnal1', $data1);
        $where['jurnelno'] = $this->jurnalNo;
        $this->db->update('jurnal1', $data1, $where);
    }

    public function update2() {
        $joUp = '';
        $numRow = $this->input->post('tblRWcount');
        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('account_se' . $i);
            $userType = $this->input->post('venCus_txt' . $i);
            $up_id = $this->input->post('jou_id' . $i);
            if ($up_id == '') {
                $joUp = 'insert';
            } else {
                $joUp = 'update';
            }
            if ($joUp == 'update') {
                if (!empty($item)) {
                    if ($userType == 'Vendor') {
                        $data3 = array(
                            'jurnelno' => $this->jurnalNo,
                            'date' => $this->input->post('date'),
                            'account' => $this->input->post('account_se' . $i),
                            'debit' => $this->input->post('debit_txt' . $i),
                            'credit' => $this->input->post('creadit_txt' . $i),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
//                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
                            'venname' => $this->input->post('name_se' . $i),
//                        'cusname' => '',
                            'Customer_type' => 'Vendor',
                            'totaldebit' => $this->input->post('tot_dr'),
                            'totalcredit' => $this->input->post('tot_cr'),
                            'memo2' => $this->input->post('memo_hed'),
                            'row_id' => $i,
//                      'close' => $closed,
                        );
//                        $this->db->insert('jurnal2', $data1);
                        $where['jurnelno'] = $this->jurnalNo;
                        $this->db->update('jurnal2', $data3, $where);
                    } else {
                        $data1 = array(
//                            'jurnelno' => $this->jurnalNo,
                            'date' => $this->input->post('date'),
                            'account' => $this->input->post('account_se' . $i),
                            'debit' => $this->input->post('debit_txt' . $i),
                            'credit' => $this->input->post('creadit_txt' . $i),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
//                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
//                        'venname' => '',
                            'cusname' => $this->input->post('name_se' . $i),
                            'Customer_type' => 'Customer',
                            'totaldebit' => $this->input->post('tot_dr'),
                            'totalcredit' => $this->input->post('tot_cr'),
                            'memo2' => $this->input->post('memo_hed'),
                            'row_id' => $i,
//                      'close' => $closed,
                        );
//                        $this->db->insert('jurnal2', $data1);
                        $where['jurnelno'] = $this->jurnalNo;
                        $this->db->update('jurnal2', $data1, $where);
                    }
                } else {
                    continue;
                }
            } else { //if user add new item in update form this insert methord will run
                if (!empty($item)) {
                    if ($userType == 'Vendor') {
                        $data1 = array(
                            'jurnelno' => $this->jurnalNo,
                            'date' => $this->input->post('date'),
                            'account' => $this->input->post('account_se' . $i),
                            'debit' => $this->input->post('debit_txt' . $i),
                            'credit' => $this->input->post('creadit_txt' . $i),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
//                      'crate' => $this->input->post('rate'),// Becouse of jOurnl tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
                            'venname' => $this->input->post('name_se' . $i),
//                        'cusname' => '',
                            'Customer_type' => 'Vendor',
                            'totaldebit' => $this->input->post('tot_dr'),
                            'totalcredit' => $this->input->post('tot_cr'),
                            'memo2' => $this->input->post('memo_hed'),
                            'row_id' => $i,
//                      'close' => $closed,
                        );
                        $this->db->insert('jurnal2', $data1);
                    } else {
                        $data1 = array(
                            'jurnelno' => $this->jurnalNo,
                            'date' => $this->input->post('date'),
                            'account' => $this->input->post('account_se' . $i),
                            'debit' => $this->input->post('debit_txt' . $i),
                            'credit' => $this->input->post('creadit_txt' . $i),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
//                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
//                        'venname' => '',
                            'cusname' => $this->input->post('name_se' . $i),
                            'Customer_type' => 'Customer',
                            'totaldebit' => $this->input->post('tot_dr'),
                            'totalcredit' => $this->input->post('tot_cr'),
                            'memo2' => $this->input->post('memo_hed'),
                            'row_id' => $i,
//                      'close' => $closed,
                        );
                        $this->db->insert('jurnal2', $data1);
                    }
                } else {
                    continue;
                }
            }
        }
    }

    public function loadAll_PayBill_toGrid() {

        $APaccount = $this->input->post('APaccount');
        $fillBy_vendor = $this->input->post('fillBy_vendor');

        $grn_sql = array();
        $grn_sql = '';
        $row_count = 0;

        if ($fillBy_vendor == 'All_Venders') {

            $grn_sql = $this->db->query("SELECT  
                                            g1.`serialNo`,
                                            g2.po_no AS 'manualno',
                                            g1.`cusName`,
                                            g1.`date`,
                                            g4.`totalAmount`,
                                            g2.`carancy`,
                                            'GRN' AS comeFrom,
                                            CONCAT('/Grn_control/selectUpdate/', g1.`id`) AS 'url'
                                        FROM `grnsave1` g1
                                        INNER JOIN `grnsave2` g2 ON g1.`id`=g2.`id`
                                        INNER JOIN `grnsave4` g4 ON g1.`id`=g4.`id`
                                        INNER JOIN `curancyedit` C1 ON C1.curanSymble = g2.carancy
                                        LEFT JOIN `appgrn` 
                                        ON (g1.`serialNo`=`appgrn`.`serialNo`)
                                        WHERE g2.`acc`=" . $this->db->escape($APaccount) . " AND `appgrn`.`app` ='T'
                                        
                                        UNION ALL
                                        
                                        SELECT 	
                                            b1.`SerialNo`,
                                            b1.Bill_No2 AS 'manualno',
                                            b1.`Name_Vendor`,
                                            b1.`Date`,
                                            b1.`Amount` AS `totalAmount`,
                                            b1.`Acc_Currency` AS `carancy`,
                                            'Bill' AS comeFrom,
                                            CONCAT('/Bill_Controll/selectUpdate/', b1.`id`) AS 'url'
                                        FROM `bill_header` b1
                                        LEFT JOIN  `approve_bill`
                                        ON (b1.`SerialNo` = `approve_bill`.`serialNo` )  
                                        WHERE  b1.`Acc_Name`=" . $this->db->escape($APaccount) . " AND  `approve_bill`.`app` = 'T'  
                                        
                                        UNION ALL
                                        
                                        SELECT 
                                                dh.`SerialNo`,
                                                '' AS 'manualno',
                                            de.`receveVender`,
                                            dh.`Date`,
                                            de.`Amount` AS `totalAmount`,
                                            dh.`depositCurrency` AS `carancy`,
                                            'Deposite' AS comeFrom,
                                                CONCAT('/Bank_con/SelectUpdate3/', dh.`id`) AS 'url'
                                        FROM `deposit_header` dh
                                        INNER JOIN `deposit_expenses` de ON dh.`ID`=de.`depositID`
                                        WHERE de.`fromAccount`=" . $this->db->escape($APaccount) . " 
                                        
                                        UNION ALL
                                        
                                        SELECT 
                                                j1.`jurnelno`,
                                                '' AS 'manualno',
                                            j2.`venname`,
                                            j1.`Date`,
                                            j2.`credit` AS `totalAmount`,
                                            cl2.`carancy` AS `carancy`,
                                            'Journal' AS comeFrom,
                                                CONCAT('/journal_controll/selectUpdate/', j1.`jurnelno`) AS 'url'
                                        FROM `jurnal1` j1
                                        INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno`
                                        LEFT JOIN `customerlist1` cl1 ON j2.`venname`=cl1.`venderName`
                                        LEFT JOIN `customerlist2` cl2 ON cl1.`vendernum`=cl2.`vendernum`
                                        WHERE j2.`account`=" . $this->db->escape($APaccount) . " AND j2.`credit`!=0
            ")->result();

            $row_count = count($grn_sql);

        } else {

            $grn_sql = $this->db->query("SELECT  
                                            g1.`serialNo`,
                                            g2.po_no AS 'manualno',
                                            g1.`cusName`,
                                            g1.`date`,
                                            g4.`totalAmount`,
                                            g2.`carancy`,
                                            'GRN' AS comeFrom,
                                            CONCAT('/Grn_control/selectUpdate/', g1.`id`) AS 'url'
                                        FROM `grnsave1` g1
                                        INNER JOIN `grnsave2` g2 ON g1.`id`=g2.`id`
                                        INNER JOIN `grnsave4` g4 ON g1.`id`=g4.`id`
                                        INNER JOIN `curancyedit` C1 ON C1.curanSymble = g2.carancy
                                        LEFT JOIN `appgrn` 
                                        ON (g1.`serialNo`=`appgrn`.`serialNo`)
                                        WHERE g2.`acc`=" . $this->db->escape($APaccount) . " && g1.`cusName`= " . $this->db->escape($fillBy_vendor) . " AND `appgrn`.`app` ='T'
                                        
                                        UNION ALL
                                        
                                        SELECT 	
                                            b1.`SerialNo`,
                                            b1.Bill_No2 AS 'manualno',
                                            b1.`Name_Vendor`,
                                            b1.`Date`,
                                            b1.`Amount` AS `totalAmount`,
                                            b1.`Acc_Currency` AS `carancy`,
                                            'Bill' AS comeFrom,
                                            CONCAT('/Bill_Controll/selectUpdate/', b1.`id`) AS 'url'
                                        FROM `bill_header` b1
                                        LEFT JOIN  `approve_bill`
                                        ON (b1.`SerialNo` = `approve_bill`.`serialNo` )  
                                        WHERE b1.`Name_Vendor`=" . $this->db->escape($fillBy_vendor) . " AND b1.`Acc_Name`=" . $this->db->escape($APaccount) . " AND  `approve_bill`.`app` = 'T'  
                                        
                                        UNION ALL
                                        
                                        SELECT 
                                                dh.`SerialNo`,
                                                '' AS 'manualno',
                                            de.`receveVender`,
                                            dh.`Date`,
                                            de.`Amount` AS `totalAmount`,
                                            dh.`depositCurrency` AS `carancy`,
                                            'Deposite' AS comeFrom,
                                                CONCAT('/Bank_con/SelectUpdate3/', dh.`id`) AS 'url'
                                        FROM `deposit_header` dh
                                        INNER JOIN `deposit_expenses` de ON dh.`ID`=de.`depositID`
                                        WHERE de.`fromAccount`=" . $this->db->escape($APaccount) . " AND de.`receveVender`=" . $this->db->escape($fillBy_vendor) . "
                                        
                                        UNION ALL
                                        
                                        SELECT 
                                                j1.`jurnelno`,
                                                '' AS 'manualno',
                                            j2.`venname`,
                                            j1.`Date`,
                                            j2.`credit` AS `totalAmount`,
                                            cl2.`carancy` AS `carancy`,
                                            'Journal' AS comeFrom,
                                                CONCAT('/journal_controll/selectUpdate/', j1.`jurnelno`) AS 'url'
                                        FROM `jurnal1` j1
                                        INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno`
                                        LEFT JOIN `customerlist1` cl1 ON j2.`venname`=cl1.`venderName`
                                        LEFT JOIN `customerlist2` cl2 ON cl1.`vendernum`=cl2.`vendernum`
                                        WHERE j2.`account`=" . $this->db->escape($APaccount) . " AND j2.`venname`= " . $this->db->escape($fillBy_vendor) . " AND j2.`credit`!=0
            ")->result();

            $row_count = count($grn_sql);

        }

        $rowCount = 0;
        $bindArray = array();

        if ($row_count > 0) {

            foreach ($grn_sql as $data) {

                $serialNo = $data->serialNo;
                $vendorName = $data->cusName;
                $comeFrom = $data->comeFrom;

                if ($comeFrom === 'GRN') {
                    $query_due = $this->db->query("call GRN_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->result_array();
                    $this->db->free_db_resource();
                    $bindArray[$rowCount] = $query_due[0]['dueAmount'];
                } elseif ($comeFrom === 'Bill') {
                    $query_due = $this->db->query("call Bill_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->result();
                    $this->db->free_db_resource();
                    $bindArray[$rowCount] = $query_due[0]->dueAmount;
                  //  $bindArray[$rowCount]=600;
                } elseif ($comeFrom === 'Deposite') {
                    $query_due = $this->db->query("call Deposit_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->result();
                    $this->db->free_db_resource();
                    $bindArray[$rowCount] = $query_due[0]->dueAmount;
                } else {
                    $query_due = $this->db->query("call Jurnal_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->result();
                    $bindArray[$rowCount] = $query_due[0]->dueAmount;
                    $this->db->free_db_resource();
                }

                $rowCount++;

            }

            $bindArray['sql'] = $grn_sql; //
            $bindArray['rows'] = $row_count;

            echo json_encode($bindArray);

        } else {
            echo 'emptyArray';
        }

    }

    public function PayBill($acc, $cus) {
        $APaccount = $acc;
        $fillBy_vendor = $cus;
        $payBillDetails = array();
        $grn_sql = '';
        $row_count = 0;

        if ($fillBy_vendor == 'All_Venders') {
//             echo 'All veccccccccccc';
//             return;
            $grn_sql = $this->db->query("SELECT  g1.`serialNo`,
                                                    g1.`cusName`,
                                                    g1.`date`,
                                                    g4.`totalAmount`,
                                                    g2.`carancy`,
                                                    'GRN' AS comeFrom
                                            FROM `grnsave1` g1
                                            INNER JOIN `grnsave2` g2 ON g1.`id`=g2.`id`
                                            INNER JOIN `grnsave4` g4 ON g1.`id`=g4.`id`
                                            INNER JOIN `curancyedit` C1 ON C1.curanSymble = g2.carancy
                                            WHERE g2.`acc`=" . $this->db->escape($APaccount) . "

                                            UNION ALL
                            
                                            SELECT 	b1.`SerialNo`,
	                                            b1.`Name_Vendor`,
	                                            b1.`Date`,
	                                            b1.`Amount` AS `totalAmount`,
	                                            b1.`Acc_Currency` AS `carancy`,
                                                'Bill' AS comeFrom
                                            FROM `bill_header` b1
                                            WHERE b1.`Acc_Name`=" . $this->db->escape($APaccount) . "

                                            UNION ALL

                                            SELECT dh.`SerialNo`,
                                                   de.`receveVender`,
                                                   dh.`Date`,
                                                   de.`Amount` AS `totalAmount`,
                                                   dh.`depositCurrency` AS `carancy`,
                                                   'Deposite' AS comeFrom
                                            FROM `deposit_header` dh
                                            INNER JOIN `deposit_expenses` de ON dh.`ID`=de.`depositID`
                                            WHERE de.`fromAccount`=" . $this->db->escape($APaccount) . "

                                            UNION ALL

                                            SELECT j1.`jurnelno`,
                                                   j2.`venname`,
                                                   j1.`Date`,
                                                   j2.`credit` AS `totalAmount`,
                                                   cl2.`carancy` AS `carancy`,
                                                   'Jurnal' AS comeFrom
                                            FROM `jurnal1` j1
                                            INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno`
                                            LEFT JOIN `customerlist1` cl1 ON j2.`venname`=cl1.`venderName`
                                            LEFT JOIN `customerlist2` cl2 ON cl1.`vendernum`=cl2.`vendernum`
                                            WHERE j2.`account`=" . $this->db->escape($APaccount) . " AND j2.`credit`!= 0");
            $row_count = $grn_sql->num_rows();
//            echo 'xzccccccccccccaAll veccccccccccc';
        } else {
//             echo 'xzcccccc else OUT cccccca veccccccccccc';
//             return;
            $grn_sql = $this->db->query("SELECT  g1.`serialNo`,
                                                    g1.`cusName`,
                                                    g1.`date`,
                                                    g4.`totalAmount`,
                                                    g2.`carancy`,
                                                    'GRN' AS comeFrom
                                            FROM `grnsave1` g1
                                            INNER JOIN `grnsave2` g2 ON g1.`id`=g2.`id`
                                            INNER JOIN `grnsave4` g4 ON g1.`id`=g4.`id`
                                            INNER JOIN `curancyedit` C1 ON C1.curanSymble = g2.carancy
                                            WHERE g2.`acc`=" . $this->db->escape($APaccount) . " && g1.`cusName`=" . $this->db->escape($fillBy_vendor) . "

                                            UNION ALL
                            
                                            SELECT 	b1.`SerialNo`,
	                                            b1.`Name_Vendor`,
	                                            b1.`Date`,
	                                            b1.`Amount` AS `totalAmount`,
	                                            b1.`Acc_Currency` AS `carancy`,
                                                'Bill' AS comeFrom
                                            FROM `bill_header` b1
                                            WHERE b1.`Name_Vendor`=" . $this->db->escape($fillBy_vendor) . " AND b1.`Acc_Name`=" . $this->db->escape($APaccount) . "

                                            UNION ALL

                                            SELECT dh.`SerialNo`,
                                                   de.`receveVender`,
                                                   dh.`Date`,
                                                   de.`Amount` AS `totalAmount`,
                                                   dh.`depositCurrency` AS `carancy`,
                                                   'Deposite' AS comeFrom
                                            FROM `deposit_header` dh
                                            INNER JOIN `deposit_expenses` de ON dh.`ID`=de.`depositID`
                                            WHERE de.`fromAccount`=" . $this->db->escape($APaccount) . " AND de.`receveVender`=" . $this->db->escape($fillBy_vendor) . "

                                            UNION ALL

                                            SELECT j1.`jurnelno`,
                                                   j2.`venname`,
                                                   j1.`Date`,
                                                   j2.`credit` AS `totalAmount`,
                                                   cl2.`carancy` AS `carancy`,
                                                   'Jurnal' AS comeFrom
                                            FROM `jurnal1` j1
                                            INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno`
                                            LEFT JOIN `customerlist1` cl1 ON j2.`venname`=cl1.`venderName`
                                            LEFT JOIN `customerlist2` cl2 ON cl1.`vendernum`=cl2.`vendernum`
                                            WHERE j2.`account`=" . $this->db->escape($APaccount) . " AND j2.`venname`= " . $this->db->escape($fillBy_vendor) . " AND j2.`credit`!=0");
            $row_count = $grn_sql->num_rows();
        }
//        echo $row_count;
//        return;

        if ($row_count > 0) {
            $query_due = array();
            $res = $grn_sql->result();
//                    echo json_encode($res);
//            return;
            for ($i = 0; i < $row_count; $i++) {
                $serialNo = $res[$i]->serialNo;
                $vendorName = $res[$i]->cusName;
//                echo json_encode($serialNo);
//                    return;
                $date = $res[$i]->date;

                echo $i;
//$query_due[$i] = $this->db->query(" CALL GRN_Due_amount('$serialNo','$vendorName')")->result();
                if ($res[$i]->comeFrom === 'GRN') {
                    $query_due[$i] = $this->db->query("call GRN_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->result();
//                    $query_due[$i] = $this->db->query("CALL GRN_Due_amount('$serialNo','$vendorName')")->result();
//                    echo json_encode($query_due);
//                    return;
//                    echo $i;
//                    echo json_encode($query_due);
//                    return;
                    print_r($query_due);
                } elseif ($res[$i]->comeFrom === 'Bill') {

                    $query_due[$i] = $this->db->query("call Bill_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->next_result();
//                    echo json_encode($query_due);
//                    return;
                    print_r($query_due);
                } elseif ($res[$i]->comeFrom === 'Deposite') {
                    $query_due[$i] = $this->db->query("call Deposit_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->next_result();
//                    echo json_encode($query_due[$i]);
//                    return;
                    print_r($query_due);
                } else {
                    $query_due[$i] = $this->db->query("call Jurnal_Due_amount(" . $this->db->escape($serialNo) . "," . $this->db->escape($vendorName) . ")")->next_result();
//                    echo json_encode($query_due);
//                    return;
                    print_r($query_due);
                }
                $AAAA = $query_due[$i];
            }

//            print_r($query_due);
//            echo json_encode($query_due);
//            return;
//            $payBillDetails[0] = $res;
//            $payBillDetails[1] = $query_due;
//            $payBillDetails[2] = $row_count;
//            echo json_encode($payBillDetails);
        }
    }

    public function getCreadits() {
        $creadit = array();
        $vendor = $this->input->post('vendor');
        $amount = 0;
        $noOfCreadit = 0;
//        $vendor = 'CSN Network';
        $sql = $this->db->query("call paybill_setoff(" . $this->db->escape($vendor) . ")")->result();
        $arrSize = count($sql);
        for ($i = 0; $i < $arrSize; $i++) {
            $amount += $sql[$i]->Amount;
            $noOfCreadit++;
        }
        if (!empty($sql)) {
            $creadit['amount'] = $amount;
            $creadit['noOfcreadit'] = $noOfCreadit;

            echo json_encode($creadit);
        } else {
            echo 'vender Do not have creadit';
        }
    }

    public function getCreaditsToGrid() {
        $creadit = array();
        $vendor = $this->input->post('vendor');
        $amount = 0;
        $noOfCreadit = 0;
//        $vendor = 'CSN Network';
        $sql = $this->db->query("call paybill_setoff2(" . $this->db->escape($vendor) . ")")->result();
        echo json_encode($sql);


//        $arrSize = count($sql);
//        for ($i = 0; $i < $arrSize; $i++) {
//            $amount += $sql[$i]->Amount;
//            $noOfCreadit++;
//        }
//        if (!empty($sql)) {
//            $creadit['amount'] = $amount;
//            $creadit['noOfcreadit'] = $noOfCreadit;
//
//            echo json_encode($creadit);
//        } else {
//            echo 'vender Do not have creadit';
//        }
//        echo '<pre>';
//        print_r($noOfCreadit);
//        echo '<br>';
//        print_r($amount);
    }

    public function load_HomeCurrency() {
        return $this->db->query("SELECT curanSymble FROM curancyedit WHERE homecurancy='yes' ")->result();
    }

    public function getselectedcurrncy() {
        $apAccount = 'Account Payable';
//        $apAccount = $this->input->post('APaccount');
        $result = $this->db->query("SELECT cu.`curanSymble`, cu.`rate`, cu.`id` FROM curancyedit cu INNER JOIN chartaccount ca ON ca.currency=cu.curanSymble  WHERE ca.subName2=" . $this->db->escape($apAccount))->result();
//        echo '<pre>';
//        print_r($result);

        if (!empty($result)) {
            echo json_encode($result);
        } else {
            echo 'Apacc do not have currency';
        }
    } 

    public function get_paymetAccountBalance() {

        $account = $this->db->escape($this->input->post('account'));
       $date1= date('Y-m-d');

        $sql = $this->db->query("SELECT accountName AS accountName,`SubName2` AS accountSubName,`accountType` ,accountType AS accounttype,(SUM(Debit) -SUM(credit)) AS other1
				                    FROM`AccountTransaction` 
				                    WHERE DATE <= '$date1'  AND accountName = $account
				                    GROUP BY `accountType` , `accountName` ,`accountSubName`  HAVING  other1 != 0
				                    ORDER BY `accountType`")->result();

        if(count($sql) > 0){

            echo json_encode($sql);
        }else{
            $sql1 = array('0'=>'0.00');
            echo json_encode($sql1);
        }
        
    }
	
	
	   public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }

}
