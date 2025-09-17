<?php

date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * ‎Wednesday, ‎December ‎30, ‎2015
 */

class Deposits_model extends CI_Model {

    public $depositlNo = 0;
    public $auditID = 0;
    public $auditAdd = 0;
    public $serialNoNew;

    public function __construct() {
        parent::__construct();
    }

    public function GenarateSerialNo() {
        return $this->db->query("SELECT MAX(`ID`) AS max_id FROM `deposit_header`")->result();
    }


    public function getSavedAutoIncrement(){
        $id =   $this->id;
        $id2    =       $this->input->post("id");

        if(empty($id)){
            $id=$this->depositlNo;
        }
        if(empty($id)){
            $id=$id2;
        }
        return $id;
    }
    public function validateRec($id) {
        $count1 = count($this->db->query("SELECT * FROM reconcileexpensescredits WHERE ticked='T' AND depSerial=" . $this->db->escape($id))->result());
        $count2 = count($this->db->query("SELECT * FROM reconcileexpensescheques WHERE ticked='T' AND depSerial=" . $this->db->escape($id))->result());
        return $count1 + $count2;
    }

    public function insertData() {
        $this->db->trans_start();
        $this->depositNo = $this->input->post('serialno');
        $this->header_save1();
        $this->expences_save2();
        return $this->db->trans_complete();
    }

    public function header_save1() {
        $this->serialNoNew = $this->GenarateSerialNo();
        $this->serialNoNew = $this->serialNoNew[0]->max_id + 1;

        $paymentDepodsitToProceed   =   $this->input->post("paymentDepodsitToProceed");

        $wcNo   =   null;
        $wc_serial = NULL;
        $paybillserial2 = NULL;

        if(!empty($this->input->post("writeChkId1"))){
            $wcNo   =   $this->input->post("writeChkId1");
        }
        if(!empty($this->input->post("wc_serial"))){
            $wc_serial   =   $this->input->post("wc_serial");
        }
        if(!empty($this->input->post("paybillserial2"))){
            $paybillserial2   =   $this->input->post("paybillserial2");
        }

            $payDep =   "0";
        if($paymentDepodsitToProceed=="paymentDepodsitToProceed"){
            $payDep =   "1";
        }

        $returnCheq = $this->input->post("return_cheque");
        if(!empty($returnCheq) && $returnCheq == 'RC'){
            $RCStatus = '1';
        }else{
            $RCStatus = '0';
        }
        $rebanking = $this->input->post("rebank");
        if(!empty($rebanking) && $rebanking == '1'){
            $rebankStatus = '1';
        }else{
            $rebankStatus = '0';
        }

        $data1 = array(
            'serialNo' => $this->serialNoNew,
            'depositTo' => $this->input->post('depositTo'),
            'Date' => $this->input->post('date'),
            'memo' => $this->input->post('memo_hed'),
            'user' => $_SESSION['session_user_data']['userName'],
            'depositCurrency' => $this->input->post('currency_mainTxt'),
            'exchangeRate' => (float) str_replace(',', '', $this->input->post('ex_rate')),
            'exchangeCurrency' => $this->input->post('currency_mainTxt'),
            'total' => (float) str_replace(',', '', $this->input->post('deposit_total')),
            'datetime'=>date("Y-m-d H:i:s"),
            'payDep'=>$payDep,
            'WC_PB_SerialNo'=>$wcNo
//            'savedatetime' => date('Y-m-d H:i:s'),,
        );
         $this->db->insert('deposit_header', $data1);
        $this->depositlNo = $this->db->insert_id();
//        print_r($this->db->insert_id());exit(); 

        if(!empty($returnCheq) && $returnCheq == 'RC'){
            if (!empty($this->input->post("wc_serial"))) {
                $rcData = array(
                    'Dp_id'=>$this->depositlNo,
                    'Dep_WCSerialNo'=>$this->serialNoNew,
                    'old_WCSerialNo'=>$wc_serial,
                    'type'=>$this->input->post('return_cheque_type'),
                    'status'=>$RCStatus,
                    'rebank'=>$rebankStatus
                );
                
            }

            if (!empty($this->input->post("paybillserial2"))) {
                $rcData = array(
                    'Dp_id'=>$this->depositlNo,
                    'Dep_PBSerialNo'=>$this->serialNoNew,
                    'old_PBSerialNo'=>$paybillserial2,
                    'type'=>$this->input->post('return_cheque_type'),
                    'status'=>$RCStatus,
                    'rebank'=>$rebankStatus
                );
            
            }
            $this->db->insert('return_cheque', $rcData);
            if(!empty($rebankStatus) && $rebankStatus=='1'){
                $rbData = array('rebank' => '1');
                $this->db->where('Dep_WCSerialNo',$this->serialNoNew);
                $this->db->or_where('old_WCSerialNo',$wc_serial);
                $this->db->or_where('WC_cuspaySerialNo',$wc_serial);
                $this->db->or_where('WC_DPSerialNo',$wc_serial);
                $this->db->update('return_cheque',$rbData);
            }
        }
        

        $totAm = 0;
        $numRow = $this->input->post('tblRWcount');
        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('account_se' . $i);
            $userType = $this->input->post('venCus_txt' . $i);
            if (!empty($item)) {
                $totAm+=(float) str_replace(',', '', $this->input->post('amount_txt' . $i));
            }
        }


        $this->saveAudit1($totAm);
    }

//              (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i))
    public function expences_save2() {

        $numRow = $this->input->post('tblRWcount');
        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('account_se' . $i);
            $userType = $this->input->post('venCus_txt' . $i);
            $transaction = $this->input->post('transaction' . $i); // this feeld payment to deposit Input feelds
            $numberSerial = $this->input->post('transactionNo' . $i); // this feeld payment to deposit Input feelds



            if (!empty($item)) {
                if ($userType == 'Vendor') {
                    $data1 = array(
                        'depositID' => $this->depositlNo,
                        'receveVender' => $this->input->post('name_se' . $i),
                        'receveType' => 'Vendor',
                        'fromAccount' => $this->input->post('account_se' . $i),
                        'amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        'memo' => $this->input->post('memo_txt' . $i),
                        'chkNo' => $this->input->post('checkNo_txt' . $i),
                        'payMethod' => $this->input->post('payMethod_se' . $i),
                        'class' => $this->input->post('class_se' . $i),
                        'rep' => $this->input->post('rep_se' . $i),
                        'Site' => $this->input->post('site_se' . $i),
                    );
//                    echo '<pre>';print_r($data1);exit();
                    $res = $this->db->insert('deposit_expenses', $data1);
                    
                    if (!empty($transaction)) {// this feeld payment to deposit 
                        if ($transaction == 'PMT') {
                            $dataProceed = array(
                                'isProceedStatus' => '1',
                                "depositNo" => $this->depositlNo);

                            $where3['paybillno'] = $numberSerial;
                            $this->db->update('cuspayment1', $dataProceed, $where3);
                        } elseif ($transaction == 'CashSales') {
                            $dataProceed = array(
                                'isProceedStatus' => '1',
                                "depositNo" => $this->depositlNo);

                            $where3['serialNo'] = $numberSerial;
                            $this->db->update('cash_sale1', $dataProceed, $where3);

                        }
                        else if($transaction=="Jurnal"){
                            $where = null;

                            $where['id'] = $numberSerial;

                            $data = array("isProceedStatus" => 1,
                                "depositNo" => $this->depositlNo);

                            $this->db->update("jurnal2", $data, $where);
                        }else {
                            $dataProceed = array(
                                'isProceedStatus' => '1',
                                "depositNo" => $this->depositlNo);

                            $where3['ID'] = $numberSerial;
                            $this->db->update('deposit_header', $dataProceed, $where3);
                        }
                    }
                } else {
                    $data2 = array(
                        'depositID' => $this->depositlNo,
                        'receveCustomer' => $this->input->post('name_se' . $i),
                        'receveType' => 'Customer',
                        'fromAccount' => $this->input->post('account_se' . $i),
                        'amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        'memo' => $this->input->post('memo_txt' . $i),
                        'chkNo' => $this->input->post('checkNo_txt' . $i),
                        'payMethod' => $this->input->post('payMethod_se' . $i),
                        'class' => $this->input->post('class_se' . $i),
                        'rep' => $this->input->post('rep_se' . $i),
                        'Site' => $this->input->post('site_se' . $i),
                    );
                    
                    $this->db->insert('deposit_expenses', $data2);
                    
                      if (!empty($transaction)) {// this feeld payment to deposit 
                          if ($transaction == 'PMT') {
                              $dataProceed = array(
                                  'isProceedStatus' => '1',
                                  "depositNo" => $this->depositlNo);

                              $where3['paybillno'] = $numberSerial;
                              $this->db->update('cuspayment1', $dataProceed, $where3);
                          } elseif ($transaction == 'CashSales') {
                              $dataProceed = array(
                                  'isProceedStatus' => '1',
                                  "depositNo" => $this->depositlNo);

                              $where3['serialNo'] = $numberSerial;
                              $this->db->update('cash_sale1', $dataProceed, $where3);

                          }
                          else if($transaction=="Jurnal"){
                              $where = null;

                              $where['id'] = $numberSerial;

                              $data = array("isProceedStatus" => 1,
                                  "depositNo" => $this->depositlNo);

                              $this->db->update("jurnal2", $data, $where);
                          }else {
                              $dataProceed = array(
                                  'isProceedStatus' => '1',
                                  "depositNo" => $this->depositlNo);

                              $where3['ID'] = $numberSerial;
                              $this->db->update('deposit_header', $dataProceed, $where3);
                          }
                    }
                }
                $trup = $this->db->insert_id();
//                print_r($trup);exit();

                $this->saveAudit2($trup, $this->input->post('account_se' . $i), (float) str_replace(',', '', $this->input->post('amount_txt' . $i)), '');
            } else {
                continue;
            }
        }
    }

    public function loadAllDeposits() {
        return $this->db->query("SELECT * FROM deposit_header")->result();
    }

    public function selectDepositeUpdate_1($num) {
        return $this->db->query("SELECT * FROM deposit_header WHERE `ID`='$num'")->result();
    }

    public function selectDepositeUpdate_2($num) {
        $res = $this->db->query("SELECT  cha.accountType,j2.* FROM deposit_expenses j2 
INNER JOIN chartaccount cha ON j2.`fromAccount` = cha.subName2
WHERE j2.`depositID`='$num'");
        $count = $res->num_rows();
        $q = $res->result();
        return $q;
    }

    public function updateData() {
        $this->db->trans_start();
        $this->depositlNo = $this->input->post('id');
        $this->update1();
        $this->update2();
        return $this->db->trans_complete();
    }

    public function update1() {
        $data1 = array(
            'serialNo' => $this->input->post('serialno'),
            'depositTo' => $this->input->post('depositTo'),
            'Date' => $this->input->post('date'),
            'memo' => $this->input->post('memo_hed'),
            'user' => $_SESSION['session_user_data']['userName'],
            'depositCurrency' => $this->input->post('currency_mainTxt'),
            'exchangeRate' => (float) str_replace(',', '', $this->input->post('ex_rate')),
            'exchangeCurrency' => $this->input->post('currency_mainTxt'),
            'total' => (float) str_replace(',', '', $this->input->post('deposit_total')),
//            'savedatetime' => date('Y-m-d H:i:s'),,
        );
//        $this->db->insert('deposit_header', $data1);
//        $this->db->insert('jurnal1', $data1);
        $where['ID'] = $this->depositlNo;
        $this->db->update('deposit_header', $data1, $where);
    }

    public function update2() {
        $joUp = '';
        $totAm = 0;
        $numRow = $this->input->post('tblRWcount');
        $totAm = 0;
        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('account_se' . $i);
            $userType = $this->input->post('venCus_txt' . $i);
            if (!empty($item)) {
                $totAm+=(float) str_replace(',', '', $this->input->post('amount_txt' . $i));
            }
        }
        $this->upAudit1($totAm);
        $totAm = 0;
        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('account_se' . $i);
            $userType = $this->input->post('venCus_txt' . $i);
            $up_id = $this->input->post('up' . $i);
            if ($up_id == '') {
                $joUp = 'insert';
            } else {
                $joUp = 'update';
            }
            if ($joUp == 'update') {
                if (!empty($item)) {

                    $trup = $up_id;
                    $up2 = $this->db->escape((int) $up_id);
                    $itemdata = $this->db->query("SELECT deposit_expenses.`receveCustomer`,deposit_expenses.`receveVender`,deposit_expenses.`fromAccount`,deposit_expenses.`amount` FROM deposit_expenses WHERE deposit_expenses.ID=$up2")->result();
                    $up1 = 0;
                    if ($itemdata[0]->amount != (float) str_replace(',', '', $this->input->post('amount_txt' . $i))) {
                        $up1 = 1;
                        $this->auditAdd = 1;
                    }
                    $up2 = 0;
                    if ($itemdata[0]->fromAccount != $this->input->post('account_se' . $i)) {
                        $up2 = 1;
                        $this->auditAdd = 1;
                    }
                    $up3 = 0;

                    if ($userType == 'Vendor') {
                        $data3 = array(
                            'depositID' => $this->depositlNo,
                            'receveVender' => $this->input->post('name_se' . $i),
                            'receveType' => 'Vendor',
                            'fromAccount' => $this->input->post('account_se' . $i),
                            'amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'chkNo' => $this->input->post('checkNo_txt' . $i),
                            'payMethod' => $this->input->post('payMethod_se' . $i),
                            'class' => $this->input->post('class_se' . $i),
                            'rep' => $this->input->post('rep_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                        );

//                    $this->db->insert('deposit_expenses', $data1);
                        $totAm+=(float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $where['depositID'] = $this->depositlNo;
                        $where['ID'] = $up_id;
                        $this->db->update('deposit_expenses', $data3, $where);
                        $this->upAudit2($trup, $this->input->post('account_se' . $i), (float) str_replace(',', '', $this->input->post('amount_txt' . $i)), '', $up1, $up2, $up3);
                    } else {
                        $data2 = array(
                            'depositID' => $this->depositlNo,
                            'receveCustomer' => $this->input->post('name_se' . $i),
                            'receveType' => 'Customer',
                            'fromAccount' => $this->input->post('account_se' . $i),
                            'amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'chkNo' => $this->input->post('checkNo_txt' . $i),
                            'payMethod' => $this->input->post('payMethod_se' . $i),
                            'class' => $this->input->post('class_se' . $i),
                            'rep' => $this->input->post('rep_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                        );
                        $totAm+=(float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $where['depositID'] = $this->depositlNo;
                        $where['ID'] = $up_id;
                        $this->db->update('deposit_expenses', $data2, $where);

                        $this->upAudit2($trup, $this->input->post('account_se' . $i), (float) str_replace(',', '', $this->input->post('amount_txt' . $i)), '', $up1, $up2, $up3);
                    }
                } else {
                    $where['depositID'] = $this->depositlNo;
                    $where['ID'] = $up_id;
                    $this->db->delete('deposit_expenses', $where);
                    $this->upAudit3($up_id, "", "", "", "", "", "");
                }
            } else { //if user add new item in update form this insert methord will run
                if (!empty($item)) {
                    if ($userType == 'Vendor') {
                        $data3 = array(
                            'depositID' => $this->depositlNo,
                            'receveVender' => $this->input->post('name_se' . $i),
                            'receveType' => 'Vendor',
                            'fromAccount' => $this->input->post('account_se' . $i),
                            'amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'chkNo' => $this->input->post('checkNo_txt' . $i),
                            'payMethod' => $this->input->post('payMethod_se' . $i),
                            'class' => $this->input->post('class_se' . $i),
                            'rep' => $this->input->post('rep_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                        );
                        $totAm+=(float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $this->db->insert('deposit_expenses', $data3);
                    } else {
                        $data2 = array(
                            'depositID' => $this->depositlNo,
                            'receveCustomer' => $this->input->post('name_se' . $i),
                            'receveType' => 'Customer',
                            'fromAccount' => $this->input->post('account_se' . $i),
                            'amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'memo' => $this->input->post('memo_txt' . $i),
                            'chkNo' => $this->input->post('checkNo_txt' . $i),
                            'payMethod' => $this->input->post('payMethod_se' . $i),
                            'class' => $this->input->post('class_se' . $i),
                            'rep' => $this->input->post('rep_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                        );
                        $totAm+=(float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $this->db->insert('deposit_expenses', $data2);
                    }
                    $trup = $this->db->insert_id();

                    $this->upAudit2($trup, $this->input->post('account_se' . $i), (float) str_replace(',', '', $this->input->post('amount_txt' . $i)), '', 0, 1, 0);
                } else {
                    continue;
                }
            }
        }
    }

    public function loadRep() {
        return $this->db->query("SELECT MAX(`serialNo`) AS max_id FROM `deposit_header`")->result();
    }

    public function deleteData($id) {
        $this->db->trans_start();
        $this->delete2($id);
        $this->delete1($id);
        return $this->db->trans_complete();
    }

    public function delete2($id) {
        $id2 = $this->db->escape((int) $id);
        $serialNo = $this->db->query("SELECT serialNo FROM deposit_header WHERE id=$id2")->result();
        $where['depositID'] = $id;
        $this->db->delete('deposit_expenses', $where);

        $this->delAudit1($serialNo[0]->serialNo);
    }

    public function delete1($id) {
        $where['ID'] = $id;
        $this->db->delete('deposit_header', $where);

        $where = null;
        $where['Dp_id'] = $id;
        $this->db->delete('return_cheque', $where);
    }

    public function delAudit1($id) {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }


        $where = null;
        $where['audit_type'] = 'DEPOSITE';
        $where['trserial'] = $id;
        $data = array(
            'state' => 'Prior',
        );
        $this->db->update("audit_trail_header", $data, $where);
        $this->db->update("audit_trail_mid", $data, $where);

        $data1 = array(
            'trserial' => $id,
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'DEPOSITE',
            'account' => $this->input->post('dipositTo'),
            'up2' => 1
        );

        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function saveAudit1($totAm) {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }

        $data1 = array(
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $totAm),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'DEPOSITE',
            'account' => $this->input->post('depositTo'),
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function saveAudit2($trup, $account, $amount, $item) {
        $data1 = array(
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'credit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'DEPOSITE',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function upAudit1($totAm) {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
        $where = null;
        $where['trserial'] = $this->input->post('serialno');

        $serialNo = $this->db->escape($this->input->post('serialno'));
        $itemData = $this->db->query("SELECT deposit_expenses.`receveCustomer`,deposit_expenses.`receveVender`,deposit_expenses.`fromAccount`,SUM(deposit_expenses.`amount`) AS total FROM deposit_header INNER JOIN deposit_expenses ON deposit_expenses.`depositID`=deposit_header.`ID` WHERE deposit_header.`serialNo`=$serialNo ")->result();
        $up1 = 0;
        if ($itemData[0]->total != $totAm) {
            $this->auditAdd = 1;
            $up1 = 1;
        }

        //if($itemData[0]->cusName!= $this->input->post('venName')){
        //	$this->auditAdd=1;
        //	$up2=1;
        //}

        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $totAm),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'DEPOSITE',
            'account' => $this->input->post('dipositTo'),
            'up1' => $up1 = 1,
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function upAudit2($trup, $account, $amount, $item, $up1, $up2, $up3) {
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'credit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'DEPOSITE',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID,
            'up1' => $up1,
            'up2' => $up2,
            'up3' => $up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function upAudit3($trup, $account, $amount, $item, $up1, $up2, $up3) {
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'credit' => 0,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => 'Deleted',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'DEPOSITE',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID,
            'up1' => $up1,
            'up2' => $up2,
            'up3' => $up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function finalizeAudit() {
        if ($this->auditAdd == 1) {
            $data = array(
                'state' => 'Prior',
            );
            $where = null;
            $where['audit_type'] = 'DEPOSITE';
            $where['trserial'] = $this->input->post('serialno');

            $this->db->update("audit_trail_header", $data, $where);
            $this->db->update("audit_trail_mid", $data, $where);

            $data = array(
                'state' => 'Latest',
            );
            $where = null;
            $where['id'] = $this->auditID;
            $this->db->update("audit_trail_header", $data, $where);
            $where = null;
            $where['audit_id'] = $this->auditID;
            $this->db->update("audit_trail_mid", $data, $where);
        } else {

            $where = null;
            $where['audit_id'] = $this->auditID;
            $this->db->delete("audit_trail_mid", $where);
            $where = null;
            $where['id'] = $this->auditID;
            $this->db->delete("audit_trail_header", $where);
        }
    }

    public function get_paid($id){
        $res1   =   $this->db->query("SELECT id FROM `paybill_detail` WHERE `amount_pay`<>0 AND `deposite_No`=".$this->db->escape($id))->result();
        $res2   =   $this->db->query("SELECT `deposit_id` FROM `deposit_setoff` WHERE `amt_to_use`<>0 AND `deposit_id`= ".$this->db->escape($id))->result();

        return count($res1)+count($res2);
    }
}
