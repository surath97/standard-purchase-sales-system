<?php

// main
//date_default_timezone_set("Asia/Colombo");
//if (!defined('BASEPATH'))
//    exit('No direct script access allowed');
/*
 * Developer : Dilan Chathuranga.
 * Date : ‎‎Thursday, ‎December ‎03, ‎2015
 * Time : 12:08:58 PM
 */

class Write_cheques_model extends CI_Model
{

    public $lastInsertID_ = 0;
    public $serialNo = 0;
    public $se_NO = 0;
    public $updateID = 0;
    public $auditID = 0;
    public $auditAdd = 0;
    public $serialNoNew;

    public function __construct()
    {
        parent::__construct();
    }

    public function validateRec($id)
    {
        $count1    = count($this->db->query("SELECT * FROM reconcileexpensescredits WHERE ticked='T' AND chkSerial=" . $this->db->escape($id))->result());
        $count2    = count($this->db->query("SELECT * FROM reconcileexpensescheques WHERE ticked='T' AND chkSerial=" . $this->db->escape($id))->result());
        return $count1 + $count2;
    }
    public function get_serial_no()
    {
        return $this->serialNoNew;
    }

    public function getSavedAutoIncrement()
    {
        $id =   $this->id;
        $id2    =       $this->input->post("billNo");

        if (empty($id)) {
            $id = $this->lastInsertID_;
        }
        if (empty($id)) {
            $res = $this->db->select("ID")->from("write_cheque_header")->where('SerialNo', $id2)->get()->result();

            $id = $res[0]->ID;
        }
        return $id;
    }
    public function insertData()
    {
        $this->db->trans_start();
        $this->Save_HeaderData();
        $this->save_Expences_TableData();
        $this->save_write_cheque_item();
        $this->updateSerial();

        $typ    =    $this->input->post("typ");

        if ($typ == "petty") {
            $this->updatePettySerial();
        }

        return $this->db->trans_complete();
    }

    public function updateSerial()
    {
        $bankName = $this->db->escape($this->input->post('bankAcc'));
        $startIndex = $this->db->escape($this->input->post('startIndex'));

        $this->db->query("UPDATE wc_serial SET number=number+1 WHERE bankName=$bankName");

        //$this->db->query("UPDATE wc_serial SET startIndex=$startIndex WHERE bankName=$bankName AND startIndex=''");
    }


    public function validateChequeNo($chq)
    {
        $res    =   $this->db->query("SELECT * FROM cheque_no_list WHERE cno=" . $this->db->escape($chq))->result();
        return $res;
    }

    function updatePettySerial()
    {
        $this->db->query("UPDATE wc_serial2 SET serial=serial+1 WHERE type='petty'");
    }

    function checkPayBill($id)
    {
        $id2 = $this->db->escape($id);
        $wcID = $this->db->query("SELECT * FROM write_cheque_with_paybill WHERE wc_id=$id2")->result();
        return $wcID;
    }

    public function validatesetoff($id)
    {
        $id     =   $this->db->escape($id);

        $sql    =   "SELECT * FROM `write_cheque_setoff_with_paybill` wc WHERE wc.`wc_id`=$id";

        return $this->db->query($sql)->result();
    }

    public function validatesetoff2($id)
    {
        $id     =   $this->db->escape($id);

        $sql    =   "SELECT *,SUM(wc.amount) AS 'total' FROM `write_cheque_setoff_with_paybill`  wc WHERE wc.`wc_id`=$id";

        return $this->db->query($sql)->result();
    }

    public function voidAll()
    {
        $serial_no = $this->input->post('serial_no1');

        $setoffs    =   $this->validatesetoff($serial_no);

        foreach ($setoffs as $row) {

            $id     =   $row->id;
            $wc_id  =   $row->wc_id;
            $amount =   $row->amount;
            $pbid   =   $row->pb_detail_id;
            $pbid2  =   $row->pb_id;

            $where  =   null;

            $data   =   array("amount" => 0);

            $this->db->update("write_cheque_setoff_with_paybill", $data, $where);

            $where  =   null;

            $amount =   $this->db->escape((float)str_replace(",", "", $amount));

            $pbid   =   $this->db->escape($pbid);
            $pbid2  =   $this->db->escape($pbid2);

            $sql    =   "UPDATE paybill_detail SET credit_used=credit_used-$amount,total_amt=total_amt-$amount WHERE id=$pbid";

            $pbs    =   $this->db->query("SELECT * FROM `write_cheque_with_paybill` wp WHERE pb_id=$pbid2")->result();

            foreach ($pbs as $row2) {
                $pb_wc  =   $row2->wc_id;

                $pb_wc  =   $this->db->escape($pb_wc);

                $where  =   null;

                $this->db->query("UPDATE write_cheque_header SET Amount=Amount-$amount WHERE ID=$pb_wc");
            }

            $this->db->query($sql);
        }
    }

    public function updateForm()
    {
        $this->db->trans_start();

        if ($this->input->post("voided") == 1 and (float) str_replace(',', '', $this->input->post('totalamountpaid')) == 0) {
            $this->voidAll();
        }

        $this->update_HeaderData();
        $this->update_Expences_TableData();
        $this->update_write_cheque_item();
        $this->finalizeAudit();
        return $this->db->trans_complete();
    }

    //          (float) str_replace(',', '',  $this->input->post('ex_rate')),
    public function save_write_cheque_item()
    {
        // $rows = $this->input->post('rowCount');
        $rows = $this->input->post('rowCoun_item');
        for ($i = 0; $i < $rows; $i++) {
            $itemCode = $this->input->post('itemCode_se' . $i);
            $amount_itm = $this->input->post('amount_itm_txt' . $i);
            //            $item = $this->input->post('itemCode_se' . $i);
        
            if (!empty($itemCode)) {
                if (!empty($amount_itm)) {
                    $data = array(
                        'M_ID' => $this->lastInsertID_,
                        'Item_name' => $itemCode,
                        'Item' => $itemCode,
                        'Description' => $this->input->post('desc_td' . $i),
                        'Qty' => (float) $this->input->post('qty_txt' . $i),
                        'Rate' => (float) str_replace(',', '', $this->input->post('cost_txt' . $i)),
                        'Amount' => (float) str_replace(',', '', $this->input->post('amount_itm_txt' . $i)),
                        'Class' => $this->input->post('class_itm_se' . $i),
                        'Site' => $this->input->post('site_itm_se' . $i),
                    );
                    print_r($data);
                    $this->db->insert('write_cheque_item', $data);
                    $trup = $this->db->insert_id();

                    $item2 = $this->db->escape($itemCode);
                    $amount = (float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
                    $account = $this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                    if (isset($account[0])) {
                    } else {
                        $account[0]->inventyAccount = "";
                    }
                    if (isset($account[0])) {
                    } else {
                        $account[0]->inventyAccount = "";
                    }
                    $this->saveAudit2($trup, $account[0]->inventyAccount, (float) str_replace(',', '', $this->input->post('amount_itm_txt' . $i)), $itemCode);
                } else {
                    continue;
                }
            } else {
                continue;
            }
        }
    }

    public function save_Expences_TableData()
    {
        // $data__ = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data__;
        // echo '</pre>';
        // exit();

        $serial_no = $this->input->post('serial_no1');
        //        echo '<pre>';  echo $serial_no ;exit('cont mod');

        $rows = $this->input->post('rowCount');
        for ($i = 0; $i < $rows; $i++) {
            $account = $this->input->post('account_se' . $i);
            $usrType = $this->input->post('userType_txt' . $i);

            if (!empty($account)) {

                $vender_cus_se = $this->input->post('vender_cus_se'. $i);
                if(empty($vender_cus_se) || $vender_cus_se==""){$vender_cus_se=NULL;}

                $budget_request_headerId = (int) $this->input->post('budget_request_headerId' . $i);
                $budget_request_serialNo = $this->input->post('budget_request_serialNo' . $i);
                $budget_request_gridId = (int) $this->input->post('budget_request_gridId' . $i);

                if ($usrType == 'Vendor') {
                    $data = array(
                        'M_ID' => $this->lastInsertID_,
                        'Acc_Name' => $this->input->post('account_se' . $i),
                        'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        'Memo' => $this->input->post('memo_td' . $i),
                        'Class' => $this->input->post('class_se' . $i),
                        'Site' => $this->input->post('site_se' . $i),
                        'Vendor_Job' => $vender_cus_se,
                        'Customer_Job' => NULL,
                        'Customer_type' => 'Vendor',
                        'budget_request_headerId' => $budget_request_headerId,
                        'budget_request_serialNo' => $budget_request_serialNo,
                        'budget_request_gridId' => $budget_request_gridId,
                    );
                    $this->db->insert('write_cheque_expenses', $data);
                } else {
                    $data = array(
                        'M_ID' => $this->lastInsertID_,
                        'Acc_Name' => $this->input->post('account_se' . $i),
                        'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        'Memo' => $this->input->post('memo_td' . $i),
                        'Class' => $this->input->post('class_se' . $i),
                        'Site' => $this->input->post('site_se' . $i),
                        'Vendor_Job' => NULL,
                        'Customer_Job' => $vender_cus_se,
                        'Customer_type' => 'Customer',
                        'budget_request_headerId' => $budget_request_headerId,
                        'budget_request_serialNo' => $budget_request_serialNo,
                        'budget_request_gridId' => $budget_request_gridId,
                    );
                    $this->db->insert('write_cheque_expenses', $data);
                }

                $trup = $this->db->insert_id();
                $this->saveAudit2($trup, $this->input->post('account_se' . $i), (float) str_replace(',', '', $this->input->post('amount_txt' . $i)), '');

                // ================================= 2023/03/17 - Ja000750 =================================== //

                if($budget_request_gridId){

                    if ($this->input->post("typ") == "petty") {
                        $loading_data = array(
                            'budget_request_serialNo' => $budget_request_serialNo,
                            'budget_request_headerId'  => $budget_request_headerId,
                            'budget_request_gridId' => $budget_request_gridId,
                            'loaded_form_name' => 'PC',
                            'loaded_form_serialNo' => $this->serialNoNew,
                            'SPO_serialNo' => NULL,
                            'Bill_serialNo' => NULL,
                            'WC_serialNo' => NULL,
                            'PC_serialNo' => $this->serialNoNew,
                            'loaded_form_headerId' => $this->lastInsertID_,
                            'loaded_form_gridId' => $trup,
                            'loaded_form_accountName' => $this->input->post('account_se' . $i),
                            'loaded_form_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'loaded_datetime' => date("Y-m-d h:i:s"),
                            'loaded_username' => $_SESSION['session_user_data']['userName']
                        );
                    } else {
                        $loading_data = array(
                            'budget_request_serialNo' => $budget_request_serialNo,
                            'budget_request_headerId'  => $budget_request_headerId,
                            'budget_request_gridId' => $budget_request_gridId,
                            'loaded_form_name' => 'WC',
                            'loaded_form_serialNo' => $this->serialNoNew,
                            'SPO_serialNo' => NULL,
                            'Bill_serialNo' => NULL,
                            'WC_serialNo' => $this->serialNoNew,
                            'PC_serialNo' => NULL,
                            'loaded_form_headerId' => $this->lastInsertID_,
                            'loaded_form_gridId' => $trup,
                            'loaded_form_accountName' => $this->input->post('account_se' . $i),
                            'loaded_form_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'loaded_datetime' => date("Y-m-d h:i:s"),
                            'loaded_username' => $_SESSION['session_user_data']['userName']
                        );
                    }

                    $this->db->insert('budget_request_load', $loading_data);

                }

                // ================================= 2023/03/17 - Ja000750 =================================== //

            } else {
                continue;
            }
        }
    }

    public function Save_HeaderData()
    {
       
        $PDchk = 0;
        //        $rrr = $this->input->post('pd_cheque');
        if ((int)$this->input->post('c_date')) {
            $pd_date = $this->input->post('chqueDate');
            $PDchk = 1;
        } else {
            $pd_date = $this->input->post('date');
            $PDchk = 0;
        }
        $payto = $this->input->post('payTo');
        $payto2 = $this->db->escape($payto);
        $type_user = $this->db->query("SELECT `Type` FROM(SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`                                                                              FROM `vender1`
                                                                                WHERE `cusName` != ''
                                                                                UNION ALL
                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
                                                                                FROM `customerlist1`
                                                                                WHERE `venderName` != '')AS r
                                                                                WHERE ven_cus =$payto2;")->result();

        if (empty($type_user)) {
            $res3   =   $this->db->query("SELECT * FROM `other_names` WHERE `name`=$payto2")->result();
            if (isset($res3[0])) {
                $type_user  =   'Other Name';
            }
        }

        $type_user  =   $this->input->post("txtPayto_vencus");

        if ($this->input->post("typ") == "petty") {
            $this->serialNoNew = $this->Form_serial_model->getRealSerialNumber("PettyCash");
        } else {
            $this->serialNoNew = $this->Form_serial_model->getRealSerialNumber("WC");
        }



        $cuspaybillno   =   NULL;
        $depositeserial =   NULL;
        $shipid =   NULL;

        if (!empty($this->input->post("paybillserial"))) {
            $cuspaybillno   =   $this->input->post("paybillserial");
        }
        if (!empty($this->input->post("depositeserial"))) {
            $depositeserial   =   $this->input->post("depositeserial");
        }
        if (!empty($this->input->post("ship_id"))) {
            $shipid   =   $this->input->post("ship_id");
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


        if (!empty($type_user)) {



            if ($type_user == 'Employee') {
                //                exit('Vendor');
                $userName = $_SESSION['session_user_data']['userName'];
                $rows = $this->input->post('rowCount');
                $accType = $this->input->post('txtAccountType');
                $data = array(
                    'SerialNo' => $this->serialNoNew,
                    'Name_Vendor' => NULL,
                    'Name_Customer' => NULL,
                    'Name_Other_Name' => NULL,
                    'Name_Employee' => $payto,
                    'Name_Type' => 'Employee',
                    'Address' => '',
                    'Date' => $this->input->post('date'),
                    'Save_Date_Time' => date("Y-m-d h:i:s"),
                    'Update_Date_Time' => date("Y-m-d h:i:s"),
                    'Save_User' => $userName,
                    'Update_User' => $userName,
                    'cuspaybillno' => $cuspaybillno,
                    'depositSerialNo' => $depositeserial,
                    'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                    'Site' => $this->input->post('site'),
                    'Class' => $this->input->post('className'),
                    'Memo' => $this->input->post('memo'),
                    'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('exRate')),
                    'Acc_Name' => $this->input->post('bankAcc'),
                    'Acc_Currency' => $this->input->post('currency'),
                    'Payment_Method' => '',
                    'Cheque_No' => $this->input->post('chequNo'),
                    'Cheque_Date' => $pd_date,
                    'Type' => 'Write_Cheque',
                    'foriegn_currency' => $this->input->post('currency'),
                    'PD' => (int)$this->input->post('c_date'),
                    'ship_id' => (int)$this->input->post('ship_id'),
                    'ship_no' => $this->input->post('ship_no'),
                    'pettyc' => $this->input->post("typ")
                );
                $updata = array(
                    'isUsedWchek' => '1'
                );

                $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

                $this->db->insert('write_cheque_header', $data);
                $this->lastInsertID_ = $this->db->insert_id();

                if(!empty($returnCheq) && $returnCheq == 'RC'){
                    if(!empty($cuspaybillno)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_cuspaySerialNo'=>$this->serialNoNew,
                            'old_cuspaySerialNo'=>$cuspaybillno,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }

                    if(!empty($depositeserial)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_DPSerialNo'=>$this->serialNoNew,
                            'old_depositeserial'=>$depositeserial,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }
                    $this->db->insert('return_cheque', $rcData);
                    if(!empty($rebankStatus) && $rebankStatus=='1'){
                        $rbData = array('rebank' => '1');
                        $this->db->where('WC_DPSerialNo',$this->serialNoNew);
                        $this->db->or_where('old_depositeserial',$depositeserial);
                        $this->db->or_where('Dep_WCSerialNo',$depositeserial);
                        $this->db->or_where('Dep_PBSerialNo',$depositeserial);
                        $this->db->update('return_cheque',$rbData);
                    }
                }

            } else if ($type_user == 'Other Name') {
                //                exit('Vendor');
                $userName = $_SESSION['session_user_data']['userName'];
                $rows = $this->input->post('rowCount');
                $accType = $this->input->post('txtAccountType');
                $data = array(
                    'SerialNo' => $this->serialNoNew,
                    'Name_Vendor' => NULL,
                    'Name_Customer' => NULL,
                    'Name_Other_Name' => $payto,
                    'Name_Type' => 'Other Name',
                    'Address' => '',
                    'Date' => $this->input->post('date'),
                    'Save_Date_Time' => date("Y-m-d h:i:s"),
                    'Update_Date_Time' => date("Y-m-d h:i:s"),
                    'Save_User' => $userName,
                    'Update_User' => $userName,
                    'cuspaybillno' => $cuspaybillno,
                    'depositSerialNo' => $depositeserial,
                    'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                    //                'Ref' => $this->input->post('rep'),
                    //                'Class' => $this->input->post('class'),
                    'Site' => $this->input->post('site'),
                    'Class' => $this->input->post('className'),
                    'Memo' => $this->input->post('memo'),
                    'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('exRate')),
                    'Acc_Name' => $this->input->post('bankAcc'),
                    'Acc_Currency' => $this->input->post('currency'),
                    'Payment_Method' => '',
                    'Cheque_No' => $this->input->post('chequNo'),
                    'Cheque_Date' => $pd_date,
                    'Type' => 'Write_Cheque',
                    'foriegn_currency' => $this->input->post('currency'),
                    'PD' => (int)$this->input->post('c_date'),
                    'ship_id' => (int) $this->input->post('ship_id'),
                    'ship_no' => $this->input->post('ship_no'),
                    'pettyc' => $this->input->post("typ")
                );
                $updata = array(
                    'isUsedWchek' => '1'
                );

                $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

                $this->db->insert('write_cheque_header', $data);
                $this->lastInsertID_ = $this->db->insert_id();

                if(!empty($returnCheq) && $returnCheq == 'RC'){
                    if(!empty($cuspaybillno)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_cuspaySerialNo'=>$this->serialNoNew,
                            'old_cuspaySerialNo'=>$cuspaybillno,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }

                    if(!empty($depositeserial)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_DPSerialNo'=>$this->serialNoNew,
                            'old_depositeserial'=>$depositeserial,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }
                    $this->db->insert('return_cheque', $rcData);
                    if(!empty($rebankStatus) && $rebankStatus=='1'){
                        $rbData = array('rebank' => '1');
                        $this->db->where('WC_DPSerialNo',$this->serialNoNew);
                        $this->db->or_where('old_depositeserial',$depositeserial);
                        $this->db->or_where('Dep_WCSerialNo',$depositeserial);
                        $this->db->or_where('Dep_PBSerialNo',$depositeserial);
                        $this->db->update('return_cheque',$rbData);
                    }
                }

            } else if ($type_user == 'Vendor') {
                //                exit('Vendor');
                $userName = $_SESSION['session_user_data']['userName'];
                $rows = $this->input->post('rowCount');
                $accType = $this->input->post('txtAccountType');
                $data = array(
                    'SerialNo' => $this->serialNoNew,
                    'Name_Vendor' => $payto,
                    'Name_Customer' => NULL,
                    'Name_Type' => 'Vendor',
                    'Address' => '',
                    'Date' => $this->input->post('date'),
                    'Save_Date_Time' => date("Y-m-d h:i:s"),
                    'Update_Date_Time' => date("Y-m-d h:i:s"),
                    'Save_User' => $userName,
                    'Update_User' => $userName,
                    'cuspaybillno' => $cuspaybillno,
                    'depositSerialNo' => $depositeserial,
                    'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                    //                'Ref' => $this->input->post('rep'),
                    //                'Class' => $this->input->post('class'),
                    'Site' => $this->input->post('site'),
                    'Class' => $this->input->post('className'),
                    'Memo' => $this->input->post('memo'),
                    'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('exRate')),
                    'Acc_Name' => $this->input->post('bankAcc'),
                    'Acc_Currency' => $this->input->post('currency'),
                    'Payment_Method' => '',
                    'Cheque_No' => $this->input->post('chequNo'),
                    'Cheque_Date' => $pd_date,
                    'Type' => 'Write_Cheque',
                    'foriegn_currency' => $this->input->post('currency'),
                    'PD' => (int)$this->input->post('c_date'),
                    'ship_id' => (int) $this->input->post('ship_id'),
                    'ship_no' => $this->input->post('ship_no'),
                    'pettyc' => $this->input->post("typ")
                );
                $updata = array(
                    'isUsedWchek' => '1'
                );

                $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

                $this->db->insert('write_cheque_header', $data);
                $this->lastInsertID_ = $this->db->insert_id();

                if(!empty($returnCheq) && $returnCheq == 'RC'){
                    if(!empty($cuspaybillno)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_cuspaySerialNo'=>$this->serialNoNew,
                            'old_cuspaySerialNo'=>$cuspaybillno,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }

                    if(!empty($depositeserial)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_DPSerialNo'=>$this->serialNoNew,
                            'old_depositeserial'=>$depositeserial,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }
                    $this->db->insert('return_cheque', $rcData);
                    if(!empty($rebankStatus) && $rebankStatus=='1'){
                        $rbData = array('rebank' => '1');
                        $this->db->where('WC_DPSerialNo',$this->serialNoNew);
                        $this->db->or_where('old_depositeserial',$depositeserial);
                        $this->db->or_where('Dep_WCSerialNo',$depositeserial);
                        $this->db->or_where('Dep_PBSerialNo',$depositeserial);
                        $this->db->update('return_cheque',$rbData);
                    }
                }

            } else {
                //            exit('cus');
                $userName = $_SESSION['session_user_data']['userName'];
                $rows = $this->input->post('rowCount');
                $accType = $this->input->post('txtAccountType');
                $data = array(
                    'SerialNo' => $this->serialNoNew,
                    'Name_Vendor' => NULL,
                    'Name_Customer' => $payto,
                    'Name_Type' => 'Customer',
                    'Address' => '',
                    'Date' => $this->input->post('date'),
                    'Save_Date_Time' => date("Y-m-d h:i:s"),
                    'Update_Date_Time' => date("Y-m-d h:i:s"),
                    'Save_User' => $userName,
                    'Update_User' => $userName,
                    'cuspaybillno' => $cuspaybillno,
                    'depositSerialNo' => $depositeserial,
                    'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                    //                'Ref' => $this->input->post('rep'),
                    //                'Class' => $this->input->post('class'),
                    'Site' => $this->input->post('site'),
                    'Class' => $this->input->post('className'),
                    'Memo' => $this->input->post('memo'),
                    'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('exRate')),
                    'Acc_Name' => $this->input->post('bankAcc'),
                    'Acc_Currency' => $this->input->post('currency'),
                    'Payment_Method' => '',
                    'Cheque_No' => $this->input->post('chequNo'),
                    'Cheque_Date' => $pd_date,
                    'Type' => 'Write_Cheque',
                    'foriegn_currency' => $this->input->post('currency'),
                    'PD' => (int)$this->input->post('c_date'),
                    'ship_id' => (int) $this->input->post('ship_id'),
                    'ship_no' => $this->input->post('ship_no'),
                    'pettyc' => $this->input->post("typ")
                );
                $updata = array(
                    'isUsedWchek' => '1'
                );

                $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

                $this->db->insert('write_cheque_header', $data);
                $this->lastInsertID_ = $this->db->insert_id();

                if(!empty($returnCheq) && $returnCheq == 'RC'){
                    if(!empty($cuspaybillno)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_cuspaySerialNo'=>$this->serialNoNew,
                            'old_cuspaySerialNo'=>$cuspaybillno,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }

                    if(!empty($depositeserial)){
                        $rcData = array(
                            'WC_ID' => $this->lastInsertID_,
                            'WC_DPSerialNo'=>$this->serialNoNew,
                            'old_depositeserial'=>$depositeserial,
                            'type'=>$this->input->post('return_cheque_type'),
                            'status'=>$RCStatus,
                            'rebank'=>$rebankStatus
                        );

                    }
                    $this->db->insert('return_cheque', $rcData);
                    if(!empty($rebankStatus) && $rebankStatus=='1'){
                        $rbData = array('rebank' => '1');
                        $this->db->where('WC_DPSerialNo',$this->serialNoNew);
                        $this->db->or_where('old_depositeserial',$depositeserial);
                        $this->db->or_where('Dep_WCSerialNo',$depositeserial);
                        $this->db->or_where('Dep_PBSerialNo',$depositeserial);
                        $this->db->update('return_cheque',$rbData);
                    }
                }

            }

            $this->saveAudit1();
        }
    }

    public function update_Expences_TableData()
    {

        $serial_no = $this->input->post('serial_no1');
        //        $fggg=$this->$this->input->post('serial_no1');
        //        echo '<pre>';  echo $serial_no ;exit('cont mod');

        $rows = $this->input->post('rowCount');

        for ($i = 0; $i < $rows; $i++) {

            $account = $this->input->post('account_se' . $i);
            $usrType = $this->input->post('userType_txt' . $i);
            $upID = $this->input->post('id_txt' . $i);

            $budget_request_headerId = (int) $this->input->post('budget_request_headerId' . $i);
            $budget_request_serialNo = $this->input->post('budget_request_serialNo' . $i);
            $budget_request_gridId = (int) $this->input->post('budget_request_gridId' . $i);
            $loaded_form_gridId = (int) $this->input->post('id_txt' . $i);

            if (!empty($account)) {

                $vender_cus_se = $this->input->post('vender_cus_se' . $i);
                if(empty($vender_cus_se) || $vender_cus_se==""){$vender_cus_se=NULL;}

                if ($upID == '') { //Insert data in write_cheque_expenses Table
                    if ($usrType == 'Vendor') {
                        $data = array(
                            'M_ID' => $serial_no,
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => $vender_cus_se,
                            'Customer_Job' => NULL,
                            'Customer_type' => 'Vendor',
                        );
                        $this->db->insert('write_cheque_expenses', $data);
                    } else {
                        $data = array(
                            'M_ID' => $serial_no,
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => NULL,
                            'Customer_Job' => $vender_cus_se,
                            'Customer_type' => 'Customer',
                        );

                        $this->db->insert('write_cheque_expenses', $data);
                    }
                    $trup = $this->db->insert_id();
                    $this->upAudit2($trup, $this->input->post('account_se' . $i), (float) str_replace(',', '', $this->input->post('amount_txt' . $i)), '', 0, 0, 0);
                } else { //Update write_cheque_expenses Table
                    $trup = $this->input->post('id_txt' . $i);
                    $upid = $this->db->escape((int) $this->input->post('id_txt' . $i));
                    $itemdata = $this->db->query("SELECT write_cheque_expenses.`ID`,write_cheque_expenses.`Acc_Name`,write_cheque_expenses.`Amount`,write_cheque_expenses.`Customer_Job`,write_cheque_expenses.`Vendor_Job` FROM write_cheque_expenses WHERE write_cheque_expenses.`ID`=$upid")->result();

                    $up1 = 0;
                    $up1 = 0;
                    $up2 = 0;
                    $up3 = 0;

                    if (isset($itemdata[0])) {
                        if ($itemdata[0]->Amount != (float) str_replace(',', '', $this->input->post('amount_txt' . $i))) {
                            $up1 = 1;
                            $this->auditAdd = 1;
                        }
                        $up2 = 0;
                        if ($itemdata[0]->Acc_Name != $this->input->post('account_se' . $i)) {
                            $up2 = 1;
                            $this->auditAdd = 1;
                        }
                    }
                    if ($usrType == 'Vendor') {
                        $data = array(
                            //                            'M_ID' => $this->lastInsertID_,
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => $vender_cus_se,
                            'Customer_Job' => NULL,
                            'Customer_type' => 'Vendor',
                        );
                        $where['M_ID'] = $serial_no;
                        $where['ID'] = $this->input->post('id_txt' . $i);
                        $this->db->update('write_cheque_expenses', $data, $where);
                    } else {
                        $data = array(
                            //                            'M_ID' => $this->lastInsertID_,
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => NULL,
                            'Customer_Job' => $vender_cus_se,
                            'Customer_type' => 'Customer',
                        );
                        $where['M_ID'] = $serial_no;
                        $where['ID'] = $this->input->post('id_txt' . $i);
                        $this->db->update('write_cheque_expenses', $data, $where);
                    }

                    $this->upAudit2($trup, $this->input->post('account_se' . $i), (float) str_replace(',', '', $this->input->post('amount_txt' . $i)), '', $up1, $up2, $up3);


                }
            } else {
                if ($upID != '') {
                    $trup = $this->input->post('id_txt' . $i);
                    $where = null;
                    $where['M_ID'] = $serial_no;
                    $where['ID'] = $this->input->post('id_txt' . $i);
                    $this->db->delete('write_cheque_expenses', $where);

                    $this->upAudit3($trup, "", "", "", "", "", "");


                    // ================================= 2023/03/17 - Ja000750 =================================== //
                    $where_load['loaded_form_name'] = ($this->input->post("typ") == "petty") ? 'PC' :'WC';
                    $where_load['loaded_form_gridId'] = $loaded_form_gridId;
                    $where_load['budget_request_headerId'] = $budget_request_headerId;
                    $where_load['budget_request_serialNo'] = $budget_request_serialNo;
                    $where_load['budget_request_gridId'] = $budget_request_gridId;
                    $this->db->delete('budget_request_load', $where_load);
                    // ================================= 2023/03/17 - Ja000750 =================================== //

                }
            }
        }
    }

    public function deleteWC($id)
    {
        $this->db->trans_start();
        $id2 = $this->db->escape((int) $id);
        $serialNo = $this->db->query("SELECT serialNo FROM write_cheque_header WHERE id=$id2")->result();
        $this->delAudit1($serialNo[0]->serialNo);


        $where['M_ID'] = $id;
        $this->db->delete('write_cheque_item', $where);
        $where = null;
        $where['M_ID'] = $id;
        $this->db->delete('write_cheque_expenses', $where);
        $where = null;
        $where['ID'] = $id;
        $this->db->delete('write_cheque_header', $where);

        $where = null;
        $where['WC_ID'] = $id;
        $this->db->delete('return_cheque', $where);
        $this->db->trans_complete();
        return true;
    }

    public function update_write_cheque_item()
    {
        $serial_no = $this->input->post('serial_no1');
        $rows = $this->input->post('rowCoun_item');
        for ($i = 0; $i < $rows; $i++) {
            $itemCode = $this->input->post('itemCode_se' . $i);
            $amount_itm = $this->input->post('amount_itm_txt' . $i);
            $itmUPID = $this->input->post('itemID_txt' . $i);
            //            $item = $this->input->post('itemCode_se' . $i);

            if (!empty($itemCode)) {
                if (!empty($amount_itm)) {
                    if ($itmUPID == '') { //insert the data in to write_cheque_item table
                        $data = array(
                            'M_ID' => $this->input->post('serial_no1'),
                            'Item_name' => $itemCode,
                            'Item' => $itemCode,
                            'Description' => $this->input->post('desc_td' . $i),
                            'Qty' => (float) $this->input->post('qty_txt' . $i),
                            'Rate' => (float) str_replace(',', '', $this->input->post('cost_txt' . $i)),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_itm_txt' . $i)),
                            'Class' => $this->input->post('class_itm_se' . $i),
                            'Site' => $this->input->post('site_itm_se' . $i),
                        );
                        $this->db->insert('write_cheque_item', $data);

                        $item2 = $this->db->escape($item);
                        $amount = (float) str_replace(',', '', $this->input->post('amount_itm_txt' . $i));
                        $account = $this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                        if (isset($account[0])) {
                        } else {
                            $account[0]->inventyAccount = "";
                        }
                        $this->upAudit2($trup, $account[0]->inventyAccount, $amount, $itemCode, 0, 1, 0);
                    } else { //Update the data into write_cheque_item table.
                        $trup = $this->input->post('itemID_txt');
                        $up1 = 0;
                        $up2 = 0;
                        $up3 = 0;
                        $up2 = $this->db->escape((int) $trup);

                        $itemdata = $this->db->query("SELECT write_cheque_item.`ID`,write_cheque_item.`Item`,write_cheque_item.`Item_name`,write_cheque_item.`Amount`,write_cheque_item.`Qty` FROM write_cheque_item WHERE write_cheque_item.`ID`=$up2")->result();

                        if (isset($itemdata[0])) {
                            $up1 = 0;
                            if ($itemdata[0]->Amount != (float) str_replace(',', '', $this->input->post('amount_itm_txt' . $i))) {
                                $up1 = 1;
                                $this->auditAdd = 1;
                            }
                            $up2 = 0;
                            if ($itemdata[0]->Item_name != $itemCode) {
                                $up2 = 1;
                                $this->auditAdd = 1;
                            }
                            $up3 = 0;
                        }

                        $data = array(
                            //                            'M_ID' => $this->lastInsertID_,
                            'Item_name' => $itemCode,
                            'Item' => $itemCode,
                            'Description' => $this->input->post('desc_td' . $i),
                            'Qty' => (float) $this->input->post('qty_txt' . $i),
                            'Rate' => (float) str_replace(',', '', $this->input->post('cost_txt' . $i)),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_itm_txt' . $i)),
                            'Class' => $this->input->post('class_itm_se' . $i),
                            'Site' => $this->input->post('site_itm_se' . $i),
                        );
                        $where['M_ID'] = $serial_no;
                        $where['ID'] = $this->input->post('itemID_txt' . $i);
                        $this->db->update('write_cheque_item', $data, $where);

                        $item2 = $this->db->escape($itemCode);
                        $amount = (float) str_replace(',', '', $this->input->post('amount_itm_txt' . $i));
                        $account = $this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                        if (isset($account[0])) {
                        } else {
                            $account[0]->inventyAccount = "";
                        }
                        $this->upAudit2($trup, $account[0]->inventyAccount, $amount, $itemCode, $up1, $up2, $up3);
                    }
                } else {
                    continue;
                }
            } else {
                if ($itmUPID != '') {
                    $where = null;
                    $where['M_ID'] = $serial_no;
                    $where['ID'] = $this->input->post('itemID_txt' . $i);
                    $this->db->delete('write_cheque_item', $where);

                    $this->upAudit3($itmUPID, "", "", "", "", "", "");
                }
            }
        }
    }

    public function GenarateSerialNo()
    {
        $this->serialNo = $this->db->query("SELECT MAX(CAST(serialNo AS UNSIGNED))AS max_id FROM write_cheque_header ORDER BY serialNo DESC")->result();
        return $this->serialNo;
    }

    public function GenarateSerialNo2()
    {
        $this->serialNo = $this->db->query("SELECT MAX(CAST(serial AS UNSIGNED))AS max_id FROM wc_serial2 WHERE type='petty'")->result();
        return $this->serialNo;
    }

    public function loadWriteChques()
    {
        $sql = $this->db->query("SELECT
                                  wch.`ID`,
                                  wch.`Name_Vendor` AS payTo,
                                  wch.`Amount`,
                                  wch.`SerialNo`,
                                  wch.date,
                                  wch.Acc_Name,
                                  wch.Cheque_No,
                                  wch.Name_Customer AS payTo1,
                                  wch.Name_Other_Name AS otherName,
                                  wch.Name_Employee AS Employee,
                                  IF(awc.`app` IS NULL OR awc.`app` = '', 'F', awc.`app`) AS approveWc
                                FROM
                                  write_cheque_header wch
                                  LEFT JOIN `approve_write_cheque` awc
                                    ON wch.`ID` = awc.`serialNo`
                                WHERE
                                    -- wch.Type='Write_Cheque' AND
                                    COALESCE(pettyc, '') != 'petty'");
        return $sql->result();
    }
    public function loadPettyCash()
    {
        $sql = $this->db->query("SELECT  `ID`,`Name_Vendor` As payTo,`Amount`,`SerialNo`, date, Acc_Name,Cheque_No, Name_Customer As payTo1, Name_Other_Name AS otherName  FROM write_cheque_header WHERE pettyc ='petty'");
        return $sql->result();
    }

    public function loadP_to_deposit()
    {
        $sqlQuery = "SELECT 'cusPmt' AS `type`,cus1.`cardno`,cus1.`expdate1`,cus1.`date`,cus1.`pmtmethod`,cus1.`paybillno`,cus1.`depositto`,cus1.`cusname`, cus1.amount AS amount,cus1.`pmttype`
                    FROM `cuspayment1` cus1
                    WHERE cus1.amount >0 AND isProceedStatus =1
                    UNION ALL
                    SELECT  'deposit' AS `type`,'' AS cardno, cus1.`date` AS expdate1,  cus1.`date`, '' AS `pmtmethod`, cus1.`serialNo`, cus1.`depositTo`, '' AS cusname,
                    SUM(de.amount) AS amount, '' AS pmttype
                    FROM `deposit_header` cus1
                    LEFT JOIN `deposit_expenses` de ON cus1.`ID` = de.`depositID`
                    WHERE de.amount > 0  AND cus1.isProceedStatus = 1
                    GROUP BY cus1.`serialNo`";

        $sql = $this->db->query($sqlQuery);
        return $sql->result();
    }


    public function loadClass()
    {
        $query = $this->db->query("SELECT className FROM classlist WHERE active=1 ORDER BY className");
        return $query->result();
    }

    public function loadVender()
    {
        return $this->db->query("SELECT venderName FROM customerlist1 ORDER BY venderName")->result();
    }

    public function loadVender_customerList()
    {
        return $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`, vender1.blacklisted AS blist
                                                                                FROM `vender1`
                                                                                WHERE `cusName` != ''
                                                                                UNION ALL
                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`, customerlist1.blacklisted AS blist
                                                                                FROM `customerlist1`
                                                                                WHERE `venderName` != ''
                                                                                UNION ALL
                                                                                SELECT `name` as `ven_cus`,'Other Name' AS `Type`, 0 AS blist
                                                                                FROM other_names
                                                                                WHERE `name`!=''
                                                                                UNION ALL
                                                                                SELECT `empName` as `ven_cus`,'Employee' AS `Type`, 0 AS blist
                                                                                FROM emp_tbl
                                                                                WHERE `empName`!=''

                                                                                ")->result();
    }

    public function loadVender_customerList_by_name($venCus)
    {
        return $this->db->query("select * from (SELECT
        `cusName` AS `ven_cus`,
        'Customer' AS `Type`,
        vender1.blacklisted AS blist
      FROM
        `vender1`
      WHERE `cusName` != ''
      UNION
      ALL
      SELECT
        `venderName` AS `ven_cus`,
        'Vendor' AS `Type`,
        customerlist1.blacklisted AS blist
      FROM
        `customerlist1`
      WHERE `venderName` != ''
      UNION
      ALL
      SELECT
        `name` AS `ven_cus`,
        'Other Name' AS `Type`,
        0 AS blist
      FROM
        other_names
      WHERE `name` != ''
      UNION
      ALL
      SELECT
        `empName` AS `ven_cus`,
        'Employee' AS `Type`,
        0 AS blist
      FROM
        emp_tbl
      WHERE `empName` != '' ) as tblVenCus
      where ven_cus = '$venCus'")->result();
    }


    public function loadRep()
    {
        return $this->db->query("SELECT *FROM cusref")->result();
    }

    public function loadSite()
    {
        return $this->db->query("SELECT siteName FROM site ORDER BY siteName")->result();
    }

    public function update_TableData()
    {
        $userName = $_SESSION['session_user_data']['userName'];
        $rows = $this->input->post('rowCount');
        $vender = '';
        $customer = '';
        for ($i = 0; $i < $rows; $i++) {
            $item = $this->input->post('account_se' . $i);
            $usrType = $this->input->post('userType_txt' . $i);
            if (!empty($item)) {
                $up = $this->input->post('up_id' . $i);
                if ($up == '') {
                    // if  up_id hidden rata table feeld is Empty then insert the Data
                    if ($usrType == 'Vendor') {
                        $data = array(
                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Vendor_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_Job' => '',
                            'Customer_type' => 'Vendor',
                        );
                        $this->db->insert('bill_expenses', $data);
                    } else {
                        $data = array(
                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Vendor_Job' => '',
                            'Customer_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_type' => 'Customer',
                        );
                        $this->db->insert('bill_expenses', $data);
                    }
                } else {

                    // if  up_id hidden data table feeld is  NOT Empty then Update the Data
                    if ($usrType == 'Vendor') {
                        $data = array(
                            //                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Vendor_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_Job' => '',
                            'Customer_type' => 'Vendor',
                        );
                        $where['M_ID'] = $this->input->post('serialNo');
                        $where['ID'] = $this->input->post('up_id');
                        $this->db->update('bill_expenses', $data, $where);
                        //                        $this->db->insert('bill_expenses', $data);
                    } else {
                        $data = array(
                            //                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Vendor_Job' => '',
                            'Customer_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_type' => 'Customer',
                        );
                        $where['M_ID'] = $this->input->post('serialNo');
                        $where['ID'] = $this->input->post('up_id');
                        $this->db->update('bill_expenses', $data, $where);
                    }
                }
            } else {
                continue;
            }
        }
    }

    public function update_HeaderData()
    {
        $void = 0;
        $rrr_void = $this->input->post('switch1');
        if (isset($rrr_void) == '1') {
            $void = 1;
        } else {
            $void = 0;
        }
        //        echo $void;
        //        echo '<br>';
        //        exit('dfd');

        $PDchk = 0;
        $rrr = $this->input->post('pd_cheque');
        if ((int)$this->input->post('c_date')) {
            $pd_date = $this->input->post('chqueDate');
            $PDchk = 1;
        } else {
            $pd_date = $this->input->post('date');
            $PDchk = 0;
        }
        $payto = $this->input->post('payTo');
        $type_user = $this->db->query("SELECT `Type` FROM(SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`                                                                              FROM `vender1`
                                                                                WHERE `cusName` != ''
                                                                                UNION ALL
                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
                                                                                FROM `customerlist1`
                                                                                WHERE `venderName` != '')AS r
                                                                                WHERE ven_cus ='$payto';")->result();


        if (empty($type_user)) {
            $res3   =   $this->db->query("SELECT * FROM `other_names` WHERE `name`='$payto'")->result();
            if (isset($res3[0])) {
                $type_user  =   'Other Name';
            }
        }

        $this->se_NO = $this->input->post('billNo');

        $type_user  =   $this->input->post("txtPayto_vencus");


        if ($type_user == 'Employee') {
            //                exit('Vendor');
            $userName = $_SESSION['session_user_data']['userName'];
            $rows = $this->input->post('rowCount');
            $accType = $this->input->post('txtAccountType');

            $data = array(
                'Name_Other_Name' => null,
                'Name_Vendor' => NULL,
                'Name_Customer' => NULL,
                'Name_Employee' => $payto,
                'Name_Type' => 'Employee',
                'Address' => '',
                'Date' => $this->input->post('date'),
                'Update_Date_Time' => date("Y-m-d h:i:s"),
                'Update_User' => $userName,
                'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                'Site' => $this->input->post('site'),
                'Memo' => $this->input->post('memo'),
                'Exchange_Rate' => $this->input->post('exRate'),
                'Acc_Name' => $this->input->post('bankAcc'),
                'Acc_Currency' => $this->input->post('currency'),
                'Payment_Method' => '',
                'voucher_no' => $this->input->post('billNo'),
                'Cheque_No' => $this->input->post('chequNo'),
                'Cheque_Date' => $pd_date,
                'Type' => 'Write_Cheque',
                'foriegn_currency' => $this->input->post('currency'),
                'PD' => (int)$this->input->post('c_date'),
                'void' => $void,
                'ship_id' => (int)$this->input->post('ship_id'),
                'ship_no' => $this->input->post('ship_no'),
            );
            $updata = array(
                'isUsedWchek' => '1'
            );

            $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

            $where['SerialNo'] = $this->se_NO;
            $this->db->update('write_cheque_header', $data, $where);
        } else if ($type_user == 'Other Name') {
            //                exit('Vendor');
            $userName = $_SESSION['session_user_data']['userName'];
            $rows = $this->input->post('rowCount');
            $accType = $this->input->post('txtAccountType');

            $data = array(
                'Name_Other_Name' => $payto,
                'Name_Vendor' => NULL,
                'Name_Customer' => NULL,
                'Name_Type' => 'Other Name',
                'Address' => '',
                'Date' => $this->input->post('date'),
                //                'Save_Date_Time' => date("Y-m-d h:i:s"),
                'Update_Date_Time' => date("Y-m-d h:i:s"),
                //                'Save_User' => $userName,
                'Update_User' => $userName,
                'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                //                'Ref' => $this->input->post('rep'),
                //                'Class' => $this->input->post('class'),
                'Site' => $this->input->post('site'),
                'Memo' => $this->input->post('memo'),
                'Exchange_Rate' => $this->input->post('exRate'),
                'Acc_Name' => $this->input->post('bankAcc'),
                'Acc_Currency' => $this->input->post('currency'),
                'Payment_Method' => '',
                'voucher_no' => $this->input->post('billNo'),
                'Cheque_No' => $this->input->post('chequNo'),
                'Cheque_Date' => $pd_date,
                'Type' => 'Write_Cheque',
                'foriegn_currency' => $this->input->post('currency'),
                'PD' => (int)$this->input->post('c_date'),
                'void' => $void,
                'ship_id' => (int)$this->input->post('ship_id'),
                'ship_no' => $this->input->post('ship_no'),
            );
            $updata = array(
                'isUsedWchek' => '1'
            );

            $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

            $where['SerialNo'] = $this->se_NO;
            $this->db->update('write_cheque_header', $data, $where);
        } else if ($type_user == 'Vendor') {
            $userName = $_SESSION['session_user_data']['userName'];
            $rows = $this->input->post('rowCount');
            $accType = $this->input->post('txtAccountType');
            $se_NO = $this->input->post('billNo');
            $data = array(
                'Name_Vendor' => $payto,
                'Name_Customer' => NULL,
                'Name_Type' => 'Vendor',
                'Address' => '',
                'Date' => $this->input->post('date'),
                //                'Save_Date_Time' => date("Y-m-d h:i:s"),
                'Update_Date_Time' => date("Y-m-d h:i:s"),
                //                'Save_User' => $userName,
                'Update_User' => $userName,
                'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                //                'Ref' => $this->input->post('rep'),
                //                'Class' => $this->input->post('class'),
                'Site' => $this->input->post('site'),
                'Memo' => $this->input->post('memo'),
                'Exchange_Rate' => $this->input->post('exRate'),
                'Acc_Name' => $this->input->post('bankAcc'),
                'Acc_Currency' => $this->input->post('currency'),
                'Payment_Method' => '',
                'voucher_no' => $this->input->post('billNo'),
                'Cheque_No' => $this->input->post('chequNo'),
                'Cheque_Date' => $pd_date,
                'Type' => 'Write_Cheque',
                'foriegn_currency' => $this->input->post('currency'),
                'PD' => (int)$this->input->post('c_date'),
                'void' => $void,
                'ship_id' => (int)$this->input->post('ship_id'),
                'ship_no' => $this->input->post('ship_no'),
            );
            $updata = array(
                'isUsedWchek' => '1'
            );

            $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

            $where['SerialNo'] = $this->se_NO;
            $this->db->update('write_cheque_header', $data, $where);
            //            $this->lastInsertID_ = $this->db->insert_id();
        } else {
            $userName = $_SESSION['session_user_data']['userName'];
            $rows = $this->input->post('rowCount');
            $accType = $this->input->post('txtAccountType');
            $data = array(
                //                'SerialNo' => $this->input->post('serialNo'),
                'Name_Vendor' => NULL,
                'Name_Customer' => $payto,
                'Name_Type' => 'Customer',
                'Address' => '',
                'Date' => $this->input->post('date'),
                //                'Save_Date_Time' => date("Y-m-d h:i:s"),
                'Update_Date_Time' => date("Y-m-d h:i:s"),
                //                'Save_User' => $userName,
                'Update_User' => $userName,
                'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                //                'Ref' => $this->input->post('rep'),
                //                'Class' => $this->input->post('class'),
                'Site' => $this->input->post('site'),
                'Memo' => $this->input->post('memo'),
                'Exchange_Rate' => $this->input->post('exRate'),
                'Acc_Name' => $this->input->post('bankAcc'),
                'Acc_Currency' => $this->input->post('currency'),
                'Payment_Method' => '',
                'voucher_no' => $this->input->post('billNo'),
                'Cheque_No' => $this->input->post('chequNo'),
                'Cheque_Date' => $pd_date,
                'Type' => 'Write_Cheque',
                'foriegn_currency' => $this->input->post('currency'),
                'PD' => (int)$this->input->post('c_date'),
                'void' => $void,
                'ship_id' => (int)$this->input->post('ship_id'),
                'ship_no' => $this->input->post('ship_no'),
            );
            $updata = array(
                'isUsedWchek' => '1'
            );

            $this->db->where('id', $this->input->post('ship_id'))->update('ship_nums', $updata);

            $where['SerialNo'] = $this->se_NO;
            $this->db->update('write_cheque_header', $data, $where);
        }
        $this->upAudit1();
    }

    public function removeForm()
    {
        $where['id'] = $this->input->post('id');
        return $this->db->delete('site', $where);
    }

    public function loadAccountCmb()
    { // this methord fill the Account combo box in data table.
        $name = '';
        //        $result = $this->db->query("SELECT subName,subName2,accountType FROM chartaccount WHERE accountType!='Account Payable' AND accountType!='Account Receivable' ORDER BY accountType, SUBSTRING_INDEX(subName2 ,':',2) ASC, SUBSTRING_INDEX(subName2 ,':',3) ASC");
        $result = $this->db->query("SELECT subName,subName2,accountType FROM chartaccount  ORDER BY accountType, SUBSTRING_INDEX(subName2 ,':',2) ASC, SUBSTRING_INDEX(subName2 ,':',3) ASC");
        $count = $result->num_rows();
        $query = $result->result();
        $arrSubItem = array();
        if (!empty($result)) {
            for ($i = 0; $i < $count; $i++) {
                $sb2 = $query[$i]->subName2;
                $space = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                $totspaces = '&nbsp;';
                $item = str_replace(':', '', substr($sb2, strrpos($sb2, ':')));
                $NumSpace = substr_count($sb2, ':');

                while ($NumSpace > 0) {
                    $totspaces .= $space;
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

    public function getHeaderWriteChk($id)
    {
        //        $this->serialNo=  $this->input->post('serial_no1');
        return $this->db->query("SELECT * FROM write_cheque_header WHERE `SerialNo`='$id'")->result();
    }

    public function loadBankAcc()
    {
        $name = '';
        $result = $this->db->query("SELECT subName,subName2,accountName,wc_type FROM chartaccount WHERE accountType='Bank' ORDER BY SUBSTRING_INDEX(subName2, ':', 0) ASC,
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
                    $totspaces .= $space;
                    $NumSpace--;
                }
                $name = $totspaces . $item;

                //                $arrSubItem[$i]['value'] = $value;
                $arrSubItem[$i]['value'] = $sb2; // when we use payBill save paybill_header required subName2
                $arrSubItem[$i]['text'] = $name;
                $arrSubItem[$i]['wc_type'] = $query[$i]->wc_type;
            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }

    public function getVenderORcusDetails()
    { // this function if user select Account Payable then only load  vender otherwise load the customer
        $cmbAccSelectVal = $this->input->post('accountName');
        $result = $this->db->query("Select accountType From chartaccount Where `accountName`='$cmbAccSelectVal'")->result();
        $dataArr = array();

        if ($result[0]->accountType == 'Account Payable') {

            $venders = $this->db->query("SELECT venderName AS ven_cus,'Vendor' AS `Type` FROM customerlist1 ORDER BY venderName")->result();
            $dataArr[0] = $venders;
            $dataArr[1] = 'payable';
            echo json_encode($dataArr);
        } else if ($result[0]->accountType == 'Account Receivable') {
            $customers = $this->db->query("SELECT cusName AS ven_cus,'Customer' AS `Type` FROM vender1 ORDER BY cusName")->result();
            $dataArr[0] = $customers;
            $dataArr[1] = 'receivable';
            //            $dataArr[2] = 'receivable';
            echo json_encode($dataArr);
        } else { // if user select other type without(Account Payable,Account Receivable). then load vender and customer both.
            $venAnd_Cus = $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`
                                                                                FROM `vender1`
                                                                                WHERE `cusName` != ''
                                                                                UNION ALL
                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
                                                                                FROM `customerlist1`
                                                                                WHERE `venderName` != ''")->result();
            $dataArr[0] = $venAnd_Cus;
            echo json_encode($dataArr);
            //            $dataArr[1] = 'payable';
        }
    }

    public function GetselectUpdateHeadder($id)
    {
        //        $this->serialNo=  $this->input->post('serial_no1');
        return $this->db->query("SELECT
                                 wch.*,
                                 COALESCE(appwc.`app`,'F') AS app
                                FROM
                                  write_cheque_header wch
                                  LEFT JOIN approve_write_cheque appwc ON wch.`ID` = appwc.`serialNo`
                                WHERE wch.`ID` ='$id'")->result();
    }

    public function GetselectUpdateExpencess($id)
    {
        // $res = $this->db->query("SELECT *  FROM write_cheque_expenses WHERE `M_ID`='$id'");
        $res = $this->db->query("SELECT
                                    write_cheque_expenses.*,
                                    chartaccount.accountType
                                FROM write_cheque_expenses
                                LEFT JOIN chartaccount ON chartaccount.subName2 = write_cheque_expenses.Acc_Name
                                WHERE `M_ID`='$id'");
        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
        //          echo '<pre>';print_r($count);exit();
        //          echo '<pre>';print_r($res);exit();
    }

    public function GetselectUpdateItem($id)
    {
        $res = $this->db->query("SELECT *  FROM write_cheque_item WHERE `M_ID`='$id'");
        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
                //  echo '<pre>';print_r($count);exit();
                //  echo '<pre>';print_r($res);exit();
    }

    //    public function GetSerialNo(){
    //        $updateID=  $this->input->post('serial_no1');
    //        $this->db->query("SELECT serialNo FROM write_cheque_header WHERE `ID`=$updateID ORDER BY serialNo DESC")->result();
    ////        return $this->serialNo;
    //    }

    public function loadItemCodeCmb()
    {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2 FROM edititemlist1
                            ORDER BY itemType,
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC ");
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
                    $totspaces .= $space;
                    $NumSpace--;
                }
                $name = $totspaces . htmlentities($item);
                $arrSubItem[$i]['value'] = $sb2;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
        //        echo '<pre>';print_r($arrSubItem['rowCount']);exit();
        return $arrSubItem;
    }

    public function get_account_details($account_name)
    {
        $query = "SELECT `number`, `accountName` FROM `chartaccount` WHERE `accountName` = '" . $account_name . "'";
        $result = $this->db->query($query)->result();
        return $result;
        //        echo '<pre>';print_r($result); exit();
    }

    public function delAudit1($id)
    {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }


        $where = null;
        $where['audit_type'] = 'WRITECHECK';
        $where['trserial'] = $id;
        $data = array(
            'state' => 'Prior',
        );
        $this->db->update("audit_trail_header", $data, $where);
        $this->db->update("audit_trail_mid", $data, $where);

        $data1 = array(
            'trserial' => $id,
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
            'date' => $this->input->post('Billdate'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'account' => $this->input->post('APacc'),
            'up2' => 1
        );

        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function saveAudit1()
    {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }

        $data1 = array(
            'trserial' => $this->input->post('serialNo'),
            'name' => $this->input->post('payTo'),
            'credit' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'account' => $this->input->post('bankAcc'),
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function saveAudit2($trup, $account, $amount, $item)
    {
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('payTo'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function saveAudit3($trup, $account, $amount, $item)
    {
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('payTo'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function upAudit1()
    {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
        $where = null;
        $where['trserial'] = $this->input->post('serialNo');

        $serialNo = $this->db->escape($this->input->post('serialNo'));
        $itemData = $this->db->query("SELECT write_cheque_header.ID,write_cheque_header.`SerialNo`,write_cheque_header.`Acc_Name`,write_cheque_header.`Name_Vendor`,write_cheque_header.`Name_Customer`,write_cheque_header.`Name_Type`,write_cheque_header.`Date` FROM write_cheque_header WHERE write_cheque_header.`SerialNo`=$serialNo ")->result();
        $up1 = 0;
        $up2 = 0;
        $up3 = 0;

        if (isset($itemData[0])) {
            if ($itemData[0]->Name_Vendor != $this->input->post('payTo') and $itemData[0]->Name_Customer != $this->input->post('payTo')) {
                $this->auditAdd = 1;
                $up2 = 1;
            }
            if ($itemData[0]->Acc_Name != $this->input->post('bankAcc')) {
                $this->auditAdd = 1;
                $up2 = 1;
            }
        }
        $itemData = $this->db->query("SELECT write_cheque_item.`ID`,SUM(write_cheque_item.`Amount`) AS amount FROM write_cheque_header INNER JOIN write_cheque_item ON write_cheque_header.`ID`=write_cheque_item.`M_ID` WHERE write_cheque_header.`SerialNo`=$serialNo ")->result();
        $itemData2 = $this->db->query("SELECT write_cheque_expenses.`ID`,SUM(write_cheque_expenses.`Amount`) AS amount FROM write_cheque_header INNER JOIN write_cheque_expenses ON write_cheque_header.`ID`=write_cheque_expenses.`M_ID` WHERE write_cheque_header.`SerialNo`=$serialNo ")->result();
        $am1 = 0;
        $am2 = 0;

        if (isset($itemData[0]->amount)) {
            $am1 = $itemData[0]->amount;
        }
        if (isset($itemData2[0]->amount)) {
            $am2 = $itemData2[0]->amount;
        }

        if (($am1 + $am2) != (float) str_replace(',', '', $this->input->post('totalamountpaid'))) {
            $this->auditAdd = 1;
            $up1 = 1;
        }

        $data1 = array(
            'trserial' => $this->input->post('serialNo'),
            'name' => $this->input->post('payTo'),
            'credit' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'account' => $this->input->post('APacc'),
            'up1' => $up1,
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function upAudit2($trup, $account, $amount, $item, $up1, $up2, $up3)
    {
        $data1 = array(
            'trserial' => $this->input->post('serialNo'),
            'name' => $this->input->post('payTo'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID,
            'up1' => $up1,
            'up2' => $up2,
            'up3' => $up3,
        );

        $this->db->insert('audit_trail_mid', $data1);
    }

    public function upAudit4($trup, $account, $amount, $item, $up1, $up2, $up3)
    {
        $data1 = array(
            'trserial' => $this->input->post('serialNo'),
            'name' => $this->input->post('payTo'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID,
            'up1' => $up1,
            'up2' => $up2,
            'up3' => $up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function upAudit3($trup, $account, $amount, $item, $up1, $up2, $up3)
    {
        $data1 = array(
            'trserial' => $this->input->post('serialNo'),
            'name' => $this->input->post('payTo'),
            'debit' => 0,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => 'Deleted',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'WRITECHECK',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID,
            'up1' => $up1,
            'up2' => $up2,
            'up3' => $up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function finalizeAudit()
    {
        if ($this->auditAdd == 1) {
            $data = array(
                'state' => 'Prior',
            );
            $where = null;
            $where['audit_type'] = 'WRITECHECK';
            $where['trserial'] = $this->input->post('serialNo');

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

    public function getHeaderData()
    {
        $query = $this->db->query("SELECT * FROM company LIMIT 1");
        return $query->result();
    }
    public function getAccountCode($name)
    {
        $query = $this->db->query("SELECT * FROM chartaccount where subName2='$name' ");
        return $query->result();
    }

    public function getAccountCodes($accs_name)
    {
        $query = $this->db->query("SELECT * FROM chartaccount where accountName='$accs_name' ");
        return $query->result();
    }

    public function getAccountseno($serial)
    {
        $query = $this->db->query("SELECT * FROM paybill_detail WHERE vender='$serial' ");
        return $query->result();
    }

    public function newSerialNo($bankAcc)
    {
        $this->db->trans_start();

        $bankName = $bankAcc;

        $words = preg_split("/\s+/", $bankName);

        $startIndex = "";
        foreach ($words as $row) {
            $startIndex .= strtoupper($row[0]);
        }

        $res = $this->db->query("SELECT * FROM wc_serial WHERE bankName=" . $this->db->escape($bankName))->result();

        if (count($res) < 1) {
            $data = array(
                "bankName" => $bankName,
                //"startIndex"=>$startIndex,
                "number" => 1
            );
            $this->db->insert("wc_serial", $data);
        }

        $res = $this->db->query("SELECT (CAST(wc_serial.number AS UNSIGNED))AS max_id,ca.`startingIdx` AS 'startIndex',wc_serial.number,wc_serial.bankName,ca.id AS 'accid' FROM wc_serial INNER JOIN chartaccount ca ON ca.`subName2` = wc_serial.bankName WHERE wc_serial.bankName=" . $this->db->escape($bankName))->result();

        $this->db->trans_complete();

        return $res;
    }

    public function getChequeBookLast($bankAcc)
    {
        $res    =   $this->db->select("*")
            ->from('next_cheq_no')
            ->where('account', $bankAcc)
            ->limit(1)
            ->get()->result();

        if (isset($res[0])) {
            return  $res[0]->num;
        } else {
            return "";
        }
    }

    public function checkWCNo($wcNo)
    {
        return $this->db->query("SELECT SerialNo FROM write_cheque_header WHERE SerialNo='$wcNo'")->result();
    }

    public function GetselectUpdateExpencessbySerail($serial) {

        $header = $this->db->query("SELECT *  FROM write_cheque_header WHERE `SerialNo`='$serial'")->result();
        if (!empty($header)) {
            $id = $header[0]->ID;

            $res = $this->db->query("SELECT *  FROM write_cheque_expenses WHERE `M_ID`='$id'")->result();
            // $count = $res->num_rows();
            // $q = $res->result();
            //  $arr = array(
            //     'res' => $q,
            //     'numRow' => $count,
            // );
            return $res;
        }
//          echo '<pre>';print_r($count);exit();
        //  echo '<pre>';print_r($res);exit();
    }
}
