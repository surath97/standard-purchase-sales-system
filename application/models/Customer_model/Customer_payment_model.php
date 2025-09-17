<?php
//server
//echo 'dsfsdf'; MG
//exit('sd');
if (!defined('BASEPATH')) 
    exit('No direct script access allowed!!!!!');
/*
 * Developer : Dilan Chathuranga.
 * Date : ?Tuesday, ?January ?25, ?2016
 */

class Customer_payment_model extends CI_Model {

//class Cus extends CI_Model {

    public $payBillserialNo = 0;
    public $setOffArray;
	public $auditID = 0;
	public $auditAdd = 0;
    public $jurnalNo    =  0;
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Form_serial_model');
    }

    public function loadRep() {
        return $this->db->query('SELECT `cusInitial` FROM cusref')->result();
    }

    public function getCusComp($cus){
        return $this->db->select('companyName')->where('cusName',$cus)->from('vender1')->get()->result();
    }

    public function isReconciled_CustomerPay($cuspay1_id){
        $result = $this->db->query("SELECT count(`mid`) AS `count` FROM `reconcileexpensescredits` WHERE `pmtSerial`=(SELECT `paybillno` FROM `cuspayment1` WHERE `id` =$cuspay1_id )")->result();
        return $result[0]->count;
    }

    public function insertData() {
//        exit('asdfasfasfasfasf');
        $this->db->trans_start();

        $allsetoff=rtrim($this->input->post("allsetoff"),",");
        $allsetoff=explode(",",$allsetoff);
        $this->setoffArray=$allsetoff;
        
        $this->genarateSerialNo();
        $this->save1();
        $this->save2();
        $this->saveCC();
        $this->saveSetOff1();
        //$this->saveSetOff2();
        $this->saveSetOff3();
//        $this->save3();
        return $this->db->trans_complete();
    }
    
    public function GenarateSerialNoJ() {
        return $this->db->query("SELECT MAX(CAST(jurnelno AS UNSIGNED)) AS max_id FROM `jurnal1` ORDER BY jurnelno")->result();
    }
    
    public function saveCC(){
        $totaldb=(double)str_replace(",","",$this->input->post('comcharge'));
        if($totaldb>0 AND $this->input->post('comAcc')!=""){
            $serialNo   =   $this->GenarateSerialNoJ();
            $this->jurnalNo =   $serialNo[0]->max_id+1;
            $this->saveJ1();
            $this->saveJ2();
        }
    }

    public function saveJ1() {
        $totaldb=(double)str_replace(",","",$this->input->post('comcharge'));
        
        $totalcr=(double)str_replace(",","",$this->input->post('comcharge'));

        $data1 = array(
            'jurnelno' => $this->jurnalNo,
            'Date' => date("Y-m-d"),
            'memo2' => 'FROM CUSTOMER PAYMENT CREDIT CARD',
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'username' => $_SESSION['session_user_data']['userName'],
            'savedatetime' => date('Y-m-d H:i:s'),
            'Currency' => 'LKR',
            'Rate' => 1,
            'HomeCurrency' => 'LKR',
            'cuspayid'=>$this->payBillserialNo
        );

        $this->db->insert('jurnal1', $data1);
    }

    public function saveJ2() {

            $totaldb=(double)str_replace(",","",$this->input->post('comcharge'));
        
            $totalcr=(double)str_replace(",","",$this->input->post('comcharge'));

        $data1 = array(
            'jurnelno' => $this->jurnalNo,
            'date' => date("Y-m-d"),
            'account' => $this->input->post('depositTo'),
            'debit' => $totalcr,
            'credit' => 0,
            'memo' => 'FROM CUSTOMER PAYMENT CREDIT CARD '.$this->payBillserialNo,
            'cusname' => NULL,
            'Customer_type' => 'Customer',
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'memo2' => '',
            'row_id' => 1,
        );
        $this->db->insert('jurnal2', $data1);
        
            $data2 = array(
                'jurnelno' => $this->jurnalNo,
                'date' => date("Y-m-d"),
                'account' => $this->input->post('comAcc'),
                'debit' => 0,
                'credit' => $totalcr,
                'memo' => 'FROM CUSTOMER PAYMENT CREDIT CARD',
                'cusname' => NULL,
                'Customer_type' => 'Customer',
                'totaldebit' => $totaldb,
                'totalcredit' => $totalcr,
                'memo2' => '',
                'row_id' => 0,
            );
            $this->db->insert('jurnal2', $data2);
        
        
        
    }
           public function getSerialNoNew()
    {
        return $this->payBillserialNo;
    }
    public function save1() {
        $pdIsCheak = 0;
        $pdState = $this->input->post('pd_cheque');
        if (isset($pdState) == 'pdCheque') {
            $pdIsCheak = 1;
            $Pddate=$this->input->post('report_date');
        }else{
            $Pddate=$this->input->post('date');
        }
        $discount_total =   0;

        $tebleSice = $this->input->post('tblRWcount');
        if (!empty($tebleSice)) {
            for ($i = 0; $i < $tebleSice; $i++) {

                $grid_discount  =   (float)str_replace(",","",$this->input->post("grid_discount".$i));

                $discount_total +=  $grid_discount;
            }
        }

        $cp_account =  $this->input->post('cmbAccount');
        if(empty($cp_account)){
            $cp_account = null;
        }

        $serialNo2 = $this->Form_serial_model->getRealSerialNumber("Customer Payment");

        $data = array(
            'paybillno' => $this->payBillserialNo,
            'cusname' => $this->input->post('receive_from'),
            'cusbalance' =>(float) str_replace(',', '', $this->input->post('cus_balance')),
            'amount' =>  (float) str_replace(',', '',$this->input->post('amount'))+$discount_total,
            'date' => $this->input->post('date'),
            'pmtmethod' => $this->input->post('pmt_methord'),
//            'reference' => $this->input->post('email'),
            'depositto' => $this->input->post('depositTo'),
            'cardno' => $this->input->post('cheque_or_card'),
            'expdate1' => $Pddate,
            'checkdeposit' => $this->input->post('depositTo'),
            'rep' => $this->input->post('rep'),
            'memo' => $this->input->post('memo'),
            'class' => $this->input->post('class'),
            'site' => $this->input->post('site'),
            'PD' => $pdIsCheak,
            'ex_rate' => $this->input->post('ex_rate'),
            'cus_curncy' => $this->input->post('currency'),
            'home_curncy' => $this->input->post('home_currency'),
            'pmttype' => $this->input->post('pmt_type'),
            'username' => $_SESSION['session_user_data']['userName'], // ===========19-01-16 added ============ >>>>>
            // 'serialNo' => $this->input->post('serialNo'),
            'serialNo' => $serialNo2,
            'discountAccount' => $this->input->post('discount_account'),
            'total_discount' => $discount_total,
            'reciptNum' => $this->input->post('rnumber'),
            'cardType' => $this->input->post('card_pay_pop'),
            'cardNoNew' => $this->input->post('card_no_pop'),
            'cardExp1' => $this->input->post('card_exp1_pop'),
            'cardExp2' => $this->input->post('card_exp2_pop'),
            'datetime'=>date("Y-m-d H:i:s"),
            'cp_account' =>$cp_account,
        );
        $this->db->insert('cuspayment1', $data);
		$this->saveAudit1();
		$trup=1;
		$amount=(float) str_replace(',', '',$this->input->post('amount'));
		$acc=$this->input->post('depositTo');
		$this->saveAudit2($trup,$amount,$acc,'');
    }

    public function save2() {
        $tebleSice = $this->input->post('tblRWcount');
        if (!empty($tebleSice)) {
            for ($i = 0; $i < $tebleSice; $i++) {
                $ticked = $this->input->post('chk_bx' . $i);
                if (isset($ticked)) {
                    $ticked = 1;
                } else {
                    $ticked = 0;
                }
                $type = $this->input->post('type_txt' . $i);
                if ($type == 'invoice') {
                    $data1 = array(
                        'cusno' => $this->input->post('cusID'),
                        'date' => $this->input->post('date_txt' . $i),
                        'Invoice_number' => $this->input->post('number_txt' . $i),
                        'payment_no' => $this->payBillserialNo,
                        'orig_payment' => (float)  str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
                        'due_payment' => (float) str_replace(',', '',$this->input->post('amtDue_txt' . $i)),
                        'payment' =>((float) str_replace(',', '', $this->input->post('newPayment_txt'. $i)))+(float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                        'savedate' => date('Y-m-d'),
                        'username' => $_SESSION['session_user_data']['userName'],
                        'type' => $this->input->post('type_txt' . $i),
                        'ticked' => $ticked,
//                        'credit' => $this->input->post('rep'),
                        'newpayment' =>  (float) str_replace(',', '',  $this->input->post('newPayment_txt' . $i))+(float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                        'discount' =>  (float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                    );
                    
                     
                    $this->db->insert('cuspayment2', $data1);
//                    
//                    for($i=0;$i<count($this->setoffArray);$i++ ){
//                    $field=explode("#%",$this->setoffArray[$z]);
//                    if(count($field)>2){
//                    $setAmount  =   $field[0];
//                    $setId      =   $field[1];
//                    $setType    =   $field[2];
//                    $payType    =   $field[3];
//                    $payId      =   $field[4];
//                    }
//
//                    if($payType=="invoice" AND $payId=$this->input->post('number_txt' . $i)){$this->setoffArray[$z].="#%".$this->db->insert_id();}
//                }
//                
                } elseif ($type == 'Journal') {
                    $data2 = array(
//                        'cusno' => $this->payBillserialNo,
                        'cusno' => $this->input->post('cusID'),
                        'date' => $this->input->post('date_txt' . $i),
                        'jurnal_number' => $this->input->post('number_txt' . $i),
                        'payment_no' => $this->payBillserialNo,
                        'orig_payment' => (float) str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
                        'due_payment' => (float) str_replace(',', '',$this->input->post('amtDue_txt' . $i)),
                        'payment' =>((float) str_replace(',', '', $this->input->post('newPayment_txt'. $i)))+(float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                        'savedate' => date('Y-m-d'),
                        'username' => $_SESSION['session_user_data']['userName'],
                        'type' => $this->input->post('type_txt' . $i),
                        'ticked' => $ticked,
//                        'credit' => $this->input->post('rep'),
                        'newpayment' => (float) str_replace(',', '',  $this->input->post('newPayment_txt' . $i))+(float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                        'discount' =>  (float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                    );
                    $this->db->insert('cuspayment2', $data2);
                    
//                    for($i=0;$i<count($this->setoffArray);$i++ ){
//                    $field=explode("#%",$this->setoffArray[$z]);
//
//                    $setAmount  =   $field[0];
//                    $setId      =   $field[1];
//                    $setType    =   $field[2];
//                    $payType    =   $field[3];
//                    $payId      =   $field[4];
//
//                    if($payType=="Journal" AND $payId=$this->input->post('number_txt' . $i)){$this->setoffArray[$z].="#%".$this->db->insert_id();}
//                }
                
                } else {
                    $data3 = array(
                        'cusno' => $this->input->post('cusID'),
                        'date' => $this->input->post('date_txt' . $i),
                        'wc_number' => $this->input->post('number_txt' . $i),
                        'payment_no' => $this->payBillserialNo,
                        'orig_payment' => (float) str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
                        'due_payment' => (float) str_replace(',', '',$this->input->post('amtDue_txt' . $i)),
                        'payment' =>((float) str_replace(',', '', $this->input->post('newPayment_txt'. $i)))+(float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                        'savedate' => date('Y-m-d'),
                        'username' => $_SESSION['session_user_data']['userName'],
                        'type' => $this->input->post('type_txt' . $i),
                        'ticked' => $ticked,
//                        'credit' => $this->input->post('rep'),
                        'newpayment' =>  (float) str_replace(',', '',  $this->input->post('newPayment_txt' . $i))+(float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                        'discount' =>  (float) str_replace(',', '',  $this->input->post('grid_discount' . $i)),
                    );
                    $this->db->insert('cuspayment2', $data3);
                    
//                    for($i=0;$i<count($this->setoffArray);$i++ ){
//                    $field=explode("#%",$this->setoffArray[$z]);
//
//                    $setAmount  =   $field[0];
//                    $setId      =   $field[1];
//                    $setType    =   $field[2];
//                    $payType    =   $field[3];
//                    $payId      =   $field[4];
//
//                    if($payType!="Journal" AND $payType!="invoice" AND $payId=$this->input->post('number_txt' . $i)){$this->setoffArray[$z].="#%".$this->db->insert_id();}
//                }
                
                }
            }
        }
    }

    public function save3() {
        
    }
    
    //BY NUSHKY
    
    public function saveSetOff1(){
        
        $this->genarateSerialNo();
        $pdIsCheak = 0;
        $pdState = $this->input->post('pd_cheque');
        if (isset($pdState) == 'pdCheque') {
            $pdIsCheak = 1;
        }
        $data = array(
            'paybillno' => $this->payBillserialNo,
            'cusname' => $this->input->post('receive_from'),
            'cusbalance' =>(float) str_replace(',', '', $this->input->post('cus_balance')),
            'amount' =>0,
            'date' => $this->input->post('date'),
            'pmtmethod' => $this->input->post('pmt_methord'),
//            'reference' => $this->input->post('email'),
            'depositto' => $this->input->post('depositTo'),
            'cardno' => $this->input->post('cheque_or_card'),
            'expdate1' => $this->input->post('report_date'),
            'checkdeposit' => $this->input->post('depositTo'),
            'rep' => $this->input->post('rep'),
            'class' => $this->input->post('class'),
            'site' => $this->input->post('site'),
            'PD' => $pdIsCheak,
            'ex_rate' => $this->input->post('ex_rate'),
            'cus_curncy' => $this->input->post('currency'),
            'home_curncy' => $this->input->post('home_currency'),
            'pmttype' => $this->input->post('pmt_type'),
            'serialNo' => $this->input->post('serialNo'),
            'discountAccount' => $this->input->post('discount_account'),
            'datetime'=>date("Y-m-d H:i:s")
        );
        $this->db->insert('cuspayment1', $data);

         $tebleSice = $this->input->post('tblRWcount');
        if (!empty($tebleSice)) {
            for ($i = 0; $i < $tebleSice; $i++) {
//                echo "1";
                $ticked = $this->input->post('chk_bx' . $i);
                if (isset($ticked)) {
                 
                    $ticked = 0;
                }
                 $ticked = 0;
                $type = $this->input->post('type_txt' . $i);
//                echo $this->input->post('crinuse_txt'. $i);
            if((float) str_replace(',', '', $this->input->post('crinuse_txt'. $i))>0){
                
                       
                
                if ($type == 'invoice') {
                      $overPayId=null;
                        for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];

                    if($payType=="invoice" AND $payId==$this->input->post('number_txt' . $i)){
                        if($setType=="Payment"){
                       $overPayId=$setId;
                        }
                    }
                }
//                    echo "ADADD".$this->input->post('number_txt' . $i);
                    $data1 = array(
                        'cusno' => $this->input->post('cusID'),
                        'date' => $this->input->post('date_txt' . $i),
                        'Invoice_number' => $this->input->post('number_txt' . $i),
                        'payment_no' => $this->payBillserialNo,
                        'orig_payment' => (float) str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
                        'due_payment' => (float) str_replace(',', '',$this->input->post('amtDue_txt' . $i)),
                        'payment' =>((float) str_replace(',', '', $this->input->post('crinuse_txt'. $i))),
                        'savedate' => date('Y-m-d'),
                        'username' => $_SESSION['session_user_data']['userName'],
                        'type' => $this->input->post('type_txt' . $i),
                        'ticked' => $ticked,
                        'overPayment_no'=>$overPayId,
//                        'credit' => $this->input->post('rep'),
//                        'newpayment' =>  (float) str_replace(',', '',  $this->input->post('newPayment_txt' . $i)),
                    );
//                     print_r($data1);
                     $this->db->insert('cuspayment2', $data1);
//                    print_r($data1);
                    for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];

                    if($payType=="invoice" AND $payId==$this->input->post('number_txt' . $i)){$this->setoffArray[$z].="#%".$this->db->insert_id();}
                
//                      print_r($this->setoffArray[$z]);
                    }
              
//                    die();
                    
                } elseif ($type == 'Journal') {
                    
                         $overPayId=null;
                    for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];

                     if ($payType == "Journal" AND $payId == $this->input->post('number_txt' . $i)) {
                        if($setType=="Payment"){
                       $overPayId=$setId;
                        }
                    }
                }
                    $data2 = array(
//                        'cusno' => $this->payBillserialNo,
                        'cusno' => $this->input->post('cusID'),
                        'date' => $this->input->post('date_txt' . $i),
                        'jurnal_number' => $this->input->post('number_txt' . $i),
                        'payment_no' => $this->payBillserialNo,
                        'orig_payment' => (float) str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
                        'due_payment' => (float) str_replace(',', '',$this->input->post('amtDue_txt' . $i)),
                        'payment' =>((float) str_replace(',', '', $this->input->post('crinuse_txt'. $i))),
                        'savedate' => date('Y-m-d'),
                        'username' => $_SESSION['session_user_data']['userName'],
                        'type' => $this->input->post('type_txt' . $i),
                        'ticked' => $ticked,
                        'overPayment_no'=>$overPayId,
//                        'credit' => $this->input->post('rep'),
//                        'newpayment' => (float) str_replace(',', '',  $this->input->post('newPayment_txt' . $i)),
                    );
                    $this->db->insert('cuspayment2', $data2);
                    
                    for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];

                            if ($payType == "Journal" AND $payId == $this->input->post('number_txt' . $i)) {
                                $this->setoffArray[$z].="#%" . $this->db->insert_id();
                            }
                        }
                    } else {
                        $overPayId=null;
                    for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];

                    if($payType!="Journal" AND $payType!="invoice" AND $payId==$this->input->post('number_txt' . $i)){
                        if($setType=="Payment"){
                       $overPayId=$setId;
                        }
                    }
                }
                
                    $data3 = array(
                        'cusno' => $this->input->post('cusID'),
                        'date' => $this->input->post('date_txt' . $i),
                        'wc_number' => $this->input->post('number_txt' . $i),
                        'payment_no' => $this->payBillserialNo,
                        'orig_payment' => (float) str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
                        'due_payment' => (float) str_replace(',', '',$this->input->post('amtDue_txt' . $i)),
                        'payment' =>((float) str_replace(',', '', $this->input->post('crinuse_txt'. $i))),
                        'savedate' => date('Y-m-d'),
                        'username' => $_SESSION['session_user_data']['userName'],
                        'type' => $this->input->post('type_txt' . $i),
                        'ticked' => $ticked,
                        'overPayment_no'=>$overPayId,
//                        'credit' => $this->input->post('rep'),
//                        'newpayment' =>  (float) str_replace(',', '',  $this->input->post('newPayment_txt' . $i)),
                    );
                    $this->db->insert('cuspayment2', $data3);
                    
                    for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);
                   
                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];

                    if($payType!="Journal" AND $payType!="invoice" AND $payId==$this->input->post('number_txt' . $i)){$this->setoffArray[$z].="#%".$this->db->insert_id();}
                }
                }
            }
        }

        
        }

        
        
    }


    public function saveSetOff3(){

        for ($z = 0; $z < count($this->setoffArray); $z++) {

            $field = explode("#%", $this->setoffArray[$z]);

            //  === COMMENTED MHP 2022/06/29 Ja000696 === //
            // $setAmount = $field[0];
            // $setId = $field[1];
            // $setType = $field[2];
            // $payType = $field[3];
            // $payId = $field[4];
            // $payId2 = $field[5];

            //  === ADDED MHP 2022/06/29 Ja000696 === // 
            $setAmount = isset($field[0]) ? $field[0] : null ;
            $setId = isset($field[1]) ? $field[1] : null ;
            $setType = isset($field[2]) ? $field[2] : null ;
            $payType = isset($field[3]) ? $field[3] : null ;
            $payId = isset($field[4]) ? $field[4] : null ;
            $payId2 = isset($field[5]) ? $field[5] : null ;

            if($setType=="Payment"){$type2="CusPay";}
            if($setType=="Sales Return"){$type2="SalesReturn";}
            if($setType=="Journal"){$type2="jurnal";}
            if($setType=="Deposit"){$type2="Deposite";}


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

                if ($setType == "Payment") {
                    $data = array(
                        "pay_ID" => $setId,
                        "amt_to_use" => $setAmount,
                        "setoff_Type" => $type2,
                        "current_pay_ID" => $this->payBillserialNo,
                        "cuspay2_ID" => $payId2,
                    );

                    $this->db->insert("cus_pay_setoff", $data);
                }

                if ($setType == "Sales Return") {
                    $data=array(
                        "sales_return_id"=>$setId,
                        "amt_to_use"=>$setAmount,
                        "setoff_Type"=>$type2,
                        "current_pay_ID"=>$this->payBillserialNo,
                        "cuspay2_ID"=>$payId2,
                    );

                    $this->db->insert("sales_return_setoff",$data);
                }
                if ($setType == "Journal") {
                    $data=array(
                        "jurnal_id"=>$setId,
                        "amt_to_use"=>$setAmount,
                        "setoff_Type"=>$type2,
                        "current_pay_ID"=>$this->payBillserialNo,
                        "cuspay2_ID"=>$payId2,
                    );

                    $this->db->insert("jurnal_setoff",$data);
                }
                if ($setType == "Deposit") {

                    $data=array(
                        "deposit_id"=>$setId,
                        "amt_to_use"=>$setAmount,
                        "setoff_Type"=>$type2,
                        "current_pay_ID"=>$this->payBillserialNo,
                        "cuspay2_ID"=>$payId2,
                    );

                    $this->db->insert("deposit_setoff",$data);
                }
            }

        }

    }



    public function saveSetOff2(){
        
        $numFields  =   $this->input->post("numFields");
        
        for($i=0;$i<$numFields;$i++){
            
            $type   =   $this->input->post("setoffstatus".$i);
            $balance=   (double)(str_replace(",","",$this->input->post("setofftotal".$i))-str_replace(",","",$this->input->post("setoffbalance".$i)));
            if($balance>0){
            echo $i."1".$this->input->post("setoffserial".$i);
           
            $type2="";
            if($type=="Payment"){$type2="CusPay";}
            if($type=="Sales Return"){$type2="SalesReturn";}
            if($type=="Journal"){$type2="jurnal";}
            if($type=="Deposit"){$type2="Deposite";}
                                    
            if($type=="Payment"){
                $cuspayid2="";
                for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];
                    $payId2      =   $field[5];
                    if($setType=="Payment"  AND $setId==$this->input->post('setoffserial' . $i)){
                        $cuspayid2=$payId2;
                        
                    }
                }
                
                
                
                $data=array(
                    "pay_ID"=>$this->input->post("setoffserial".$i),
                    "amt_to_use"=>$balance,
                    "setoff_Type"=>$type2,
                    "current_pay_ID"=>$this->payBillserialNo,
                    "cuspay2_ID"=>$cuspayid2,
                );
                print_r($data);
                $this->db->insert("cus_pay_setoff",$data);
            }
            
            if($type=="Sales Return"){
                
                $cuspayid2="";
                for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];
                    $payId2      =   $field[5];
                    if($setType=="Sales Return"  AND $setId==$this->input->post('setoffserial' . $i)){
                        $cuspayid2=$payId2;
                        
                    }
                }
                
                
                $data=array(
                    "sales_return_id"=>$this->input->post("setoffserial".$i),
                    "amt_to_use"=>$balance,
                    "setoff_Type"=>$type2,
                    "current_pay_ID"=>$this->payBillserialNo,
                    "cuspay2_ID"=>$cuspayid2,
                );

                $this->db->insert("sales_return_setoff",$data);
            }
            
            if($type=="Journal"){
                
                $cuspayid2="";
                for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];
                    $payId2      =   $field[5];
                    if($setType=="Journal"  AND $setId==$this->input->post('setoffserial' . $i)){
                        $cuspayid2=$payId2;
                        
                    }
                }
                
                $data=array(
                    "jurnal_id"=>$this->input->post("setoffserial".$i),
                    "amt_to_use"=>$balance,
                    "setoff_Type"=>$type2,
                    "current_pay_ID"=>$this->payBillserialNo,
                    "cuspay2_ID"=>$cuspayid2,
                );

                $this->db->insert("jurnal_setoff",$data);
            }
            
            if($type=="Deposit"){
                
                $cuspayid2="";
                for($z=0;$z<count($this->setoffArray);$z++ ){
                    $field=explode("#%",$this->setoffArray[$z]);

                    $setAmount  =   $field[0];
                    $setId      =   $field[1];
                    $setType    =   $field[2];
                    $payType    =   $field[3];
                    $payId      =   $field[4];
                    $payId2      =   $field[5];
                    if($setType=="Deposit"  AND $setId==$this->input->post('setoffserial' . $i)){
                        $cuspayid2=$payId2;
                        
                    }
                }
                
                $data=array(
                    "deposit_id"=>$this->input->post("setoffserial".$i),
                    "amt_to_use"=>$balance,
                    "setoff_Type"=>$type2,
                    "current_pay_ID"=>$this->payBillserialNo,
                    "cuspay2_ID"=>$cuspayid2,
                );

                $this->db->insert("deposit_setoff",$data);
            }
        }   }
    }
    public function genarateSerialNo() {
        $result = $this->db->query("SELECT MAX(CAST(paybillno AS UNSIGNED))  as d FROM cuspayment1 ORDER BY paybillno DESC")->result();
        $this->payBillserialNo = (int) $result[0]->d + 1;
//        echo $this->payBillserialNo;
    }
    public function genarateSerialNoNew() {
        $result = $this->db->query("SELECT MAX(CAST(serialNo AS UNSIGNED))  as d FROM cuspayment1 ORDER BY serialNo DESC")->result();
        return (int) $result[0]->d + 1;
    }

    public function GetselectUpdate($id) {

        return $this->db->query("SELECT * From cusref where id='$id'")->result();
    }

    public function updateDatas() {
        $upid   =   $this->input->post("up_id");
        
        $pdIsCheak = 0;
        $pdState = $this->input->post('pd_cheque');
        if (isset($pdState) == 'pdCheque') {
            $pdIsCheak = 1;
        }

        $cp_account =  $this->input->post('cmbAccount');
        if(empty($cp_account)){
            $cp_account = null;
        }

        if ($pdIsCheak == 1) {
             $data = array(
//            'paybillno' => $this->payBillserialNo,
//            'cusname' => $this->input->post('receive_from'),
//            'cusbalance' =>(float) str_replace(',', '', $this->input->post('cus_balance')),
//            'amount' =>  (float) str_replace(',', '',$this->input->post('amount')),
            'date' => $this->input->post('date'),
            'pmtmethod' => $this->input->post('pmt_methord'),
//            'reference' => $this->input->post('email'),
            'depositto' => $this->input->post('depositTo'),
            'cardno' => $this->input->post('cheque_or_card'),
            'expdate1' => $this->input->post('report_date'),
            'memo' => $this->input->post('memo'),
            'checkdeposit' => $this->input->post('depositTo'),
            'rep' => $this->input->post('rep'),
            'class' => $this->input->post('class'),
            'site' => $this->input->post('site'),
            'serialNo' => $this->input->post('serialNo'),
            'PD' => $pdIsCheak,
            'reciptNum' => $this->input->post('rnumber'),
                 
//            'ex_rate' => $this->input->post('ex_rate'),
//            'cus_curncy' => $this->input->post('currency'),
//            'home_curncy' => $this->input->post('home_currency'),
        );
        }  else {
             $data = array(
//            'paybillno' => $this->payBillserialNo,
//            'cusname' => $this->input->post('receive_from'),
//            'cusbalance' =>(float) str_replace(',', '', $this->input->post('cus_balance')),
//            'amount' =>  (float) str_replace(',', '',$this->input->post('amount')),
            'date' => $this->input->post('date'),
            'pmtmethod' => $this->input->post('pmt_methord'),
            'memo' => $this->input->post('memo'),
//            'reference' => $this->input->post('email'),
            'depositto' => $this->input->post('depositTo'),
            'cardno' => $this->input->post('cheque_or_card'),
            'expdate1' => $this->input->post('date'),
            'checkdeposit' => $this->input->post('depositTo'),
            'rep' => $this->input->post('rep'),
            'class' => $this->input->post('class'),
            'site' => $this->input->post('site'),
            'serialNo' => $this->input->post('serialNo'),
            'PD' => $pdIsCheak,
                  'reciptNum' => $this->input->post('rnumber'),
//            'ex_rate' => $this->input->post('ex_rate'),
//            'cus_curncy' => $this->input->post('currency'),
//            'home_curncy' => $this->input->post('home_currency'),
        );
        }
        
       

        $where['id'] = $upid;
		$this->upAudit1();
		$this->upAudit2($upid,$this->input->post('amount'),$this->input->post('depositTo'),'',0,0,0);
        return $this->db->update('cuspayment1', $data, $where);
    }
    
    public function updateData($repID) {
        $data = array(
            'repName' => $this->input->post('name'),
            'companyName' => $this->input->post('companyName'),
            'gender' => $this->input->post('gender'),
            'phone' => $this->input->post('phone'),
            'contact' => $this->input->post('contact'),
            'fax' => $this->input->post('fax'),
            'email' => $this->input->post('email'),
            'address' => $this->input->post('address'),
            'rep_code' => $this->input->post('code'),
        );
        $where['id'] = $repID;
		
        return $this->db->update('rep_list', $data, $where);
    }

    public function removeData($repID) {
        $where['id'] = $repID;

        return $this->db->delete('rep_list', $where);
    }

    public function getInvoiceAccordingToCustomer() {

        $customer = $this->input->post("user");
        $account = $this->input->post("account");
//        $customer = '80 Central Avenue, Middlefield';
//        $customer = 'Opeka (Pvt) Ltd';
        $cus_payments = array();
        $result = $this->db->query("call customerpayment_invoice_wc_jurnal('$customer')")->result();
        $this->db->free_db_resource();

        $row_count = count($result);
        
//         $cusID =$this->input->post("cusID");
//         $cusID =27;
        if ($row_count > 0) {
            for ($i = 0; $i < $row_count; $i++) {
                $invoiseID = $result[$i]->serialNo;
//                $cusID = $result[$i]->id;
                $cusID = $this->input->post("cusID");
                if(empty($cusID)){
                $cusID = $this->input->post("user");

                $cus_no =   $this->db->query("SELECT cusnum FROM vender1 WHERE cusName=".$this->db->escape($cusID))->result();

                    $cusID =   $cus_no[0]->cusnum;
                }
                if ($result[$i]->Type == 'Invoice') {
                    $invoiseID = $result[$i]->id; 
                    $cus_payments[$i]['invoice'] = $this->db->query("call customerPayment('$invoiseID','$cusID')")->result();

                    $result[$i]->Amount = $cus_payments[$i]['invoice'][0]->paymentToPay;
                    $this->db->free_db_resource();
                } elseif ($result[$i]->Type === 'WC') {
                    $invoiseID = $result[$i]->id;
                    $cus_payments[$i]['wc'] = $this->db->query("call customerPayment_wc('$invoiseID','$cusID')")->result();
                    $result[$i]->Amount = $cus_payments[$i]['wc'][0]->paymentToPay;
                    $this->db->free_db_resource();
                } else {
                    $invoiseID = $result[$i]->id;
                    $cus_payments[$i]['jurnal'] = $this->db->query("call customerPaymnet_jurnal('$invoiseID','$cusID')")->result();
                    $result[$i]->Amount = $cus_payments[$i]['jurnal'][0]->paymentToPay;
                    $this->db->free_db_resource();
                }
            }
            //Get invoice informations based on invoice numbers Table and insert payment value
//            echo '<pre>';
//            print_r($cus_payments);
////            print_r($result);
//            return;

            $numRow = count($result);
            $cus = array();
            for ($j = 0; $j < $numRow; $j++) {

                if ($result[$j]->Type == 'Invoice') {
                    if ($result[$j]->Amount == '' || $result[$j]->Amount == NULL || $result[$j]->Amount == 0 || $result[$j]->Amount =='') {
//                        continue;
//                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . 0.0000 . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo  WHERE invoice4.serialNo =" . ($this->db->escape($result[$j]->serialNo)) . " AND invoice1.`cancellingStatus` = 0 ")->result();
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . 0.0000 . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo JOIN invoice2 ON invoice2.serialNo = invoice1.serialNo  WHERE invoice4.serialNo =" . ($this->db->escape($result[$j]->serialNo)) . " AND invoice1.`cancellingStatus` = 0 AND invoice2.acc=".($this->db->escape($account))."")->result();
//                    $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . ($result[$j]->Amount) . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo WHERE invoice4.serialNo =" . ($this->db->escape($result[$j]->serialNo)) . " AND invoice1.`cancellingStatus` = 0")->result();
                    } else {
//                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . ($result[$j]->Amount) . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo WHERE invoice4.serialNo =" . ($this->db->escape($result[$j]->serialNo)) . " AND invoice1.`cancellingStatus` = 0 ")->result();
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . ($result[$j]->Amount) . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo JOIN invoice2 ON invoice2.serialNo = invoice1.serialNo WHERE invoice4.serialNo =" . ($this->db->escape($result[$j]->serialNo)) . " AND invoice1.`cancellingStatus` = 0 AND invoice2.acc=".($this->db->escape($account))."")->result();
//                        continue;
                    }
                } elseif ($result[$j]->Type === 'WC') {
                    if ($result[$j]->Amount == '' || $result[$j]->Amount == NULL || $result[$j]->Amount == 0 || $result[$j]->Amount =='') {

//                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT wch.Date as date,wch.`SerialNo` as serialNo,wce.`Amount`," . 0.0000 ." AS Due,'WC' AS Type FROM `write_cheque_header` wch INNER JOIN `write_cheque_expenses` wce ON wch.`ID`=wce.`M_ID` WHERE wce.`Acc_Name` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND wch.`SerialNo`=" . ($this->db->escape($result[$j]->serialNo)) . "")->result();
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT wch.Date as date,wch.`SerialNo` as serialNo,wce.`Amount`," . 0.0000 ." AS Due,'WC' AS Type FROM `write_cheque_header` wch INNER JOIN `write_cheque_expenses` wce ON wch.`ID`=wce.`M_ID` WHERE wce.`Acc_Name` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND wch.`SerialNo`=" . ($this->db->escape($result[$j]->serialNo)) . " AND wce.Acc_Name=".($this->db->escape($account))."")->result();
                    } else {

//                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT wch.Date as date,wch.`SerialNo` as serialNo,wce.`Amount`," . ($result[$j]->Amount) . " AS Due,'WC' AS Type FROM `write_cheque_header` wch INNER JOIN `write_cheque_expenses` wce ON wch.`ID`=wce.`M_ID` WHERE wce.`Acc_Name` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND wch.`SerialNo`=" . ($this->db->escape($result[$j]->serialNo)) . "")->result();
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT wch.Date as date,wch.`SerialNo` as serialNo,wce.`Amount`," . ($result[$j]->Amount) . " AS Due,'WC' AS Type FROM `write_cheque_header` wch INNER JOIN `write_cheque_expenses` wce ON wch.`ID`=wce.`M_ID` WHERE wce.`Acc_Name` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND wch.`SerialNo`=" . ($this->db->escape($result[$j]->serialNo)) . " AND wce.Acc_Name=".($this->db->escape($account))."")->result();
                    }
                } else {
                    if ($result[$j]->Amount == '' || $result[$j]->Amount == NULL || $result[$j]->Amount == 0 || $result[$j]->Amount =='') { //jurnal

//                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT j1.Date as date,j1.`jurnelno` as 'serialNo',j2.`debit` AS 'Amount'," . 0.0000 . " AS Due,'Journal' AS Type FROM `jurnal1` j1 INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno` WHERE j2.`account` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND j1.`jurnelno`= " . ($this->db->escape($result[$j]->serialNo)) . "")->result();
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT j1.Date as date,j1.`jurnelno` as 'serialNo',j2.`debit` AS 'Amount'," . 0.0000 . " AS Due,'Journal' AS Type FROM `jurnal1` j1 INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno` WHERE j2.`account` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND j1.`jurnelno`= " . ($this->db->escape($result[$j]->serialNo)) . " AND j2.account=".($this->db->escape($account))."")->result();
                    } else {

//                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT j1.Date as date,j1.`jurnelno` as 'serialNo',j2.`debit` AS 'Amount'," . ($result[$j]->Amount) . " AS Due,'Journal' AS Type FROM `jurnal1` j1 INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno` WHERE j2.`account` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND j1.`jurnelno`= " . ($this->db->escape($result[$j]->serialNo)) . "")->result();
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT j1.Date as date,j1.`jurnelno` as 'serialNo',j2.`debit` AS 'Amount'," . ($result[$j]->Amount) . " AS Due,'Journal' AS Type FROM `jurnal1` j1 INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno` WHERE j2.`account` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND j1.`jurnelno`= " . ($this->db->escape($result[$j]->serialNo)) . " AND j2.account=".($this->db->escape($account))."")->result();
                    }
                }
            }
            if (!empty($cus)) {
                echo json_encode($cus);
            } else {
                echo 'does_Not_Have_Data';
            }
        } else {
            echo 'does_Not_Have_Data';
        }
    }

    public function getUserOtherDetails() {
//        $customer = "namalsdf";
        $customer = $this->input->post("user");
        $result = $this->db->query("SELECT v2.`carancy`,ce.rate,ce.`id`,ce.`curanName`,v2.rep FROM `vender2` v2 
                                INNER JOIN `vender1`v1 ON v1.`cusnum`= v2.`cusnum` 
                                INNER JOIN `curancyedit`ce ON ce.`curanSymble`=v2.carancy  WHERE v1.`cusName`='$customer'")->result();
//        echo '<pre>';
//        print_r($result);

        if (!empty($result)) {
            echo json_encode($result);
        } else {
            echo 'resultEmpty';
        }
    }

    public function get_available_balance() {

        $customer = $this->input->post("user");
        $account = $this->input->post("cpaccount");
        $result = $this->db->query("call cus_overPayment('$customer','$account')")->result();
//        echo '<pre>';
//        print_r($result);

        if (!empty($result)) {
            echo json_encode($result);
        } else {
            echo 'available_balanceEmpty';
        }
    }

    public function loaHomeCurrency() {
        return $this->db->query("SELECT curanSymble FROM curancyedit WHERE homecurancy='yes'")->result();
    }

    public function loadDepositTo() {
        return $this->db->query("SELECT subName2,subName,accountType FROM chartaccount WHERE accountType='Bank' OR accountType='Other Current Asset' ORDER BY accountType,subName2")->result();
    }

    public function loadReceivedFrom() {
        return $this->db->query("SELECT cusName,cusnum FROM vender1  WHERE blacklisted ='0' ORDER BY cusName")->result();
    }
    
    //BY NUSHKY
    
    public function loadPayment1($id){
        return $this->db->query("SELECT * FROM cuspayment1 WHERE id=$id")->result();
    }
    
    public function loadPayment2($id){
        return $this->db->query("SELECT cuspayment2.* FROM cuspayment1 INNER JOIN cuspayment2 WHERE cuspayment1.`paybillno`=cuspayment2.`payment_no` AND cuspayment1.`id`=$id")->result();
    }
    
    public function loadPayment3($id){
        return $this->db->query("SELECT cuspayment2.* FROM cuspayment1 INNER JOIN cuspayment2 WHERE cuspayment1.`paybillno`=cuspayment2.`payment_no` AND cuspayment1.`id`=$id AND Invoice_number!=''")->result();
    }
    
    
    public function Delete($id){

        $res = $this->db->query("SELECT paybillno, serialNo FROM cuspayment1 WHERE paybillno = '$id' ")->result();

        $serial = $res[0]->serialNo;

        $res2 = $this->db->query("SELECT paybillno, serialNo FROM cuspayment1 WHERE serialNo = '$serial' ")->result();
        
        //   $data__ = print_r($res2, true);
        // echo '<pre>';
        // echo $data__;
        // echo '</pre>';
        // exit();

        for ($i=0; $i < 2; $i++) {

            $id2 = $res2[$i]->paybillno;

            $where['current_pay_ID']=$id2;
            $this->db->delete("cus_pay_setoff",$where);

            $this->delAudit1($id2);
            
            $this->db->delete("deposit_setoff",$where);
            $this->db->delete("jurnal_setoff",$where);
            $this->db->delete("sales_r_setoff",$where);
            $this->db->delete("write_cheque_setoff",$where);
            $this->db->delete("sales_return_setoff",$where);
            $where=null;
            
            $where['pay_ID']=$id2;
            
            $this->db->delete("cus_pay_setoff",$where);
            
            
            $where=null;
            
            $where['payment_no']=$id2;
            
            $this->db->delete("cuspayment2",$where);
            
            $where=null;
            
            $where['paybillno']=$id2;
            
            $this->db->delete("cuspayment1",$where);

            $where=null;

        }
        
        return true;
        
    }


public function delAudit1($id) {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
}
	
		
		$where=null;
		$where['audit_type']='CUSTOMERPAYMENT';
		$where['trserial']=$id;
		$data= array(
            'state' => 'Prior',
        );
		$this->db->update("audit_trail_header",$data,$where);
		$this->db->update("audit_trail_mid",$data,$where);
		
        $data1 = array(
            'trserial' => $id,
            'name' => $this->input->post('venName'),
            'credit' => (float) str_replace(',', '', $this->input->post('amount')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'CUSTOMERPAYMENT',
			'account'=>'Account Receivable',
			'up2'=>1
        );
		
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    } 
	
	public function saveAudit1() {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
		
        $data1 = array(
            'trserial' => $this->payBillserialNo,
            'name' => $this->input->post('venName'),
            'credit' => (float) str_replace(',', '', $this->input->post('amount')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'CUSTOMERPAYMENT',
			'account'=>'Account Receivable',
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }
	public function saveAudit2($trup,$amount,$account,$item) {
        $data1 = array(
            'trserial' => $this->payBillserialNo,
            'name' => $this->input->post('venName'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'CUSTOMERPAYMENT',
            'trup' => $trup,
			'account'=>$account,
			'audit_id'=>$this->auditID
        );
        $this->db->insert('audit_trail_mid', $data1);
     
    }
	
	public function upAudit1() {

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';

        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
		$where=null;
		$where['trserial']= $this->input->post('up_id');

		$serialNo=$this->db->escape($this->input->post('up_id'));
		// $itemData=$this->db->query("SELECT cuspayment1.cusname,cuspayment1.amount FROM cuspayment1  WHERE cuspayment1.paybillno=$serialNo ")->result();
		$itemData=$this->db->query("SELECT cuspayment1.cusname,cuspayment1.amount FROM cuspayment1  WHERE cuspayment1.id=$serialNo ")->result(); // Ja000673 
        $up1=0;

        // $data = print_r($itemData, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';

		if($itemData[0]->amount!=(float) str_replace(',', '', $this->input->post('amount'))){
			$this->auditAdd=1;
			$up1=1;
		}
		
		if($itemData[0]->cusname!= $this->input->post('receive_from')){
			$this->auditAdd=1;
			$up2=1;
		}
		
        $data1 = array(
            'trserial' => $this->input->post('up_id'),
            'name' => $this->input->post('receive_from'),
            'credit' => (float) str_replace(',', '', $this->input->post('amount')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'CUSTOMERPAYMENT',
			'account'=>'Account Receivable',
			'up1'=>$up1=1,
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }
	public function upAudit2($trup,$amount,$account,$item,$up1,$up2,$up3) {
		$serialNo=$this->db->escape($this->input->post('up_id'));
		// $itemData=$this->db->query("SELECT cuspayment1.cusname,cuspayment1.depositTo FROM cuspayment1  WHERE cuspayment1.paybillno=$serialNo ")->result();
		$itemData=$this->db->query("SELECT cuspayment1.cusname,cuspayment1.depositTo FROM cuspayment1  WHERE cuspayment1.id=$serialNo ")->result(); // Ja000673 

		if($account!=$itemData[0]->depositTo){
			$up2=1;
		}
				
        $data1 = array(
            'trserial' => $this->input->post('up_id'),
            //'name' => $this->input->post('receive_from'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
           // 'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'CUSTOMERPAYMENT',
            'trup' => $trup,
			'account'=>$account,
			'audit_id'=>$this->auditID,
			'up1'=>$up1,
			'up2'=>$up2,
			'up3'=>$up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
     
    }
	
	public function finalizeAudit(){
	if($this->auditAdd==1){
		$data= array(
            'state' => 'Prior',
        );
		$where=null;
		$where['audit_type']='CUSTOMERPAYMENT';
		$where['trserial']=$this->input->post('serialno');
		
		$this->db->update("audit_trail_header",$data,$where);
		$this->db->update("audit_trail_mid",$data,$where);
		
		$data= array(
            'state' => 'Latest',
        );
		$where=null;
		$where['id']=$this->auditID;
		$this->db->update("audit_trail_header",$data,$where);
		$where=null;
		$where['audit_id']=$this->auditID;
		$this->db->update("audit_trail_mid",$data,$where);
		}else{
		
		$where=null;
		$where['audit_id']=$this->auditID;
		$this->db->delete("audit_trail_mid",$where);
		$where=null;
		$where['id']=$this->auditID;
		$this->db->delete("audit_trail_header",$where);
			
		}
	}
        
        public function getHeaderData() {
            $query=$this->db->query("SELECT * FROM company LIMIT 1");
            return $query->result();
        }
    public function loadDiscountAccounts(){
        $result = $this->db->query("SELECT id, subName,subName2 FROM chartaccount
                            WHERE `accountType`='Income' OR  `accountType`='Other Income'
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

    public function loadReceivableAcc(){
        $result = $this->db->query("SELECT id, subName,subName2 FROM chartaccount
                            WHERE `accountType`='Account Receivable'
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

 public function loadcardAcc(){
        $result = $this->db->query("SELECT id, subName,subName2 FROM chartaccount
                            WHERE `accountType`='Other Current Liability'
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

    public function get_credit_amount($serialNo){

        $sql   =   "SELECT cp1.serialNo,cp1.paybillno,cp1.cusname,SUM(cp2.payment) AS `credit_amount` FROM
                 cuspayment1 cp1 
                 INNER JOIN cuspayment2 cp2 ON cp1.paybillno = cp2.payment_no
                 WHERE cp1.paybillno=(SELECT MAX(paybillno) AS paybillno FROM cuspayment1 WHERE serialNo=".$this->db->escape($serialNo).")";

        $res   =   $this->db->query($sql)->result();

        $credit_amount =   0;

        if(isset($res[0]->serialNo)){
            $credit_amount =   $res[0]->credit_amount;
        }

        return $credit_amount;

    }


}
