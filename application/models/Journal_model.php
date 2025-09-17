<?php

date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date :‎Tuesday, ‎December ‎22, ‎2015
 */

class Journal_model extends CI_Model
{

    public $jurnalNo = 0;

    public function IsUsedInCuspay($num){
        $count =  $this->db->query("SELECT SUM(rowcount) AS `total_count` FROM 
                                        (
                                            SELECT 
                                                count(jurnal_number) AS `rowcount` ,
                                                cuspayment2.jurnal_number AS j_no
                                            FROM cuspayment2 
                                            WHERE jurnal_number='$num'
                                            -- WHERE jurnal_number=(SELECT jurnelno FROM jurnal1 WHERE id ='$num')
                                            
                                            UNION ALL
                                            
                                            SELECT 
                                                count(jurnal_id) AS `rowcount`,
                                                jurnal_setoff.jurnal_id AS j_no
                                            FROM jurnal_setoff 
                                            WHERE jurnal_id='$num'
                                            -- WHERE jurnal_id=(SELECT jurnelno FROM jurnal1 WHERE id ='$num')
                                            
                                        ) 
                                    AS tbl ")->result();
        $count = $count[0]->total_count;
        if($count>0){
            return "USED";
        }else{
            return "NOT_USED";
        }
    }

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Form_serial_model");
    }

    public function get_acc_id($acc_name)
    {

        $sql = "SELECT userDifineNo AS acc_id FROM chartaccount WHERE subName2 = '$acc_name'";
        return $this->db->query($sql)->result();
    }

    public function get_all_shipment_nums(){
        return $this->db->get('ship_nums')->result();
    }

    public function GenarateSerialNo()
    {
        return $this->db->query("SELECT MAX(CAST(jurnelno AS UNSIGNED)) AS max_id FROM `jurnal1` ORDER BY jurnelno")->result();
        //        return $this->db->query("SELECT MAX(`jurnelno`) AS max_id FROM `jurnal1`")->result();
    }

    public function validateRec($id)
    {
        $count1    = count($this->db->query("SELECT * FROM reconcileexpensescredits WHERE ticked='T' AND jrnlSerial=" . $this->db->escape($id))->result());
        $count2    = count($this->db->query("SELECT * FROM reconcileexpensescheques WHERE ticked='T' AND jrnlSerial=" . $this->db->escape($id))->result());
        return $count1 + $count2;
    }

    public function loadAccounts() {
        $name = '';
        $result = $this->db->query("SELECT subName,accountType,subName2 FROM chartaccount ORDER BY accountType, SUBSTRING_INDEX(subName2, ':', 0) ASC, SUBSTRING_INDEX(subName2, ':', 1) ASC,SUBSTRING_INDEX(subName2, ':', 2) ASC,SUBSTRING_INDEX(subName2, ':', 3) ASC, SUBSTRING_INDEX(subName2, ':', 4) ASC,SUBSTRING_INDEX(subName2, ':', 5) ASC,SUBSTRING_INDEX(subName2, ':', 6) ASC ");
        $count = $result->num_rows();
        $query = $result->result();
        $arrSubItem = array();
        if (!empty($result)) {
            for ($i = 0; $i < $count; $i++) {
                $sb2 = $query[$i]->subName2;
                $accType = $query[$i]->accountType;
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
                $arrSubItem[$i]['accType'] = $accType;

            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }

    public function loadAccounts_OLD()
    {
        $name = '';
        $result = $this->db->query("SELECT subName,accountType,subName2 FROM chartaccount ORDER BY accountType, SUBSTRING_INDEX(subName2, ':', 0) ASC, SUBSTRING_INDEX(subName2, ':', 1) ASC,SUBSTRING_INDEX(subName2, ':', 2) ASC,SUBSTRING_INDEX(subName2, ':', 3) ASC, SUBSTRING_INDEX(subName2, ':', 4) ASC,SUBSTRING_INDEX(subName2, ':', 5) ASC,SUBSTRING_INDEX(subName2, ':', 6) ASC ");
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

    public function loadVatPercent()
    {

        return $this->db->query("SELECT taxCode,rate FROM taxcodelist where `taxCode`='VAT' ORDER BY taxCode, rate")->result();
    }
    public function getCurrencyRate()
    {
        $symbol = $this->input->post('currency');
        $rate = $this->db->query("SELECT curanSymble,rate FROM curancyedit WHERE curanSymble='$symbol'")->result();
        echo json_encode($rate);
    }

    public function insertData()
    {
        $this->db->trans_start();
        // $this->jurnalNo = $this->input->post('serialno');
        $this->save1();
        $this->save2();
        return $this->db->trans_complete();
    }

    public function save1()
    {
        // echo '<pre>';
        // print_r($_POST);

        $this->jurnalNo = $this->Form_serial_model->getRealSerialNumber("Journal");
        
        $totaldb = (float)str_replace(",", "", $this->input->post('tot_dr'));

        $totalcr = (float)str_replace(",", "", $this->input->post('tot_cr'));

        $returnCheq = $this->input->post("return_cheque");
        if(!empty($returnCheq) && $returnCheq == 'RC'){
            $RCStatus = '1';
        }else{
            $RCStatus = '0';
        }
        $rebanking = $this->input->post("rebank");
        if(!empty($rebanking) && $rebanking == 'rebank'){
            $rebankStatus = '1';
        }else{
            $rebankStatus = '0';
        }
        $oldSerial   =   null;
        if(!empty($this->input->post("oldJournalNo"))){
            $oldSerial   =   $this->input->post("oldJournalNo");
        }

        $shipment_number = $this->input->post('shipment_number');
        if(!$shipment_number) {
            $shipment_number = null;    
        }

        $is_reversed = $this->input->post('is_reversed');
        if(empty($is_reversed) || $is_reversed==""){
            $is_reversed = 0;
            $reversed_parent_SerialNo = NULL;
            $reversed_time = NULL;
            $reversed_by = NULL;
        }else{
            $is_reversed = 1;
            $reversed_parent_SerialNo = $this->input->post('jno');
            $reversed_time = date('Y-m-d H:i:s');
            $reversed_by = $_SESSION['session_user_data']['userName'];
        }

        $data1 = array(
            'jurnelno' => $this->jurnalNo,
            'Date' => $this->input->post('date'),
            'memo2' => $this->input->post('memo_hed'),
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'username' => $_SESSION['session_user_data']['userName'],
            'savedatetime' => date('Y-m-d H:i:s'),
            'Currency' => $this->input->post('currency_mainTxt'),
            'Rate' => $this->input->post('ex_rate'),
            'HomeCurrency' => $this->input->post('currency_mainTxt'),
            'shipment_number' => $shipment_number,
            'reverse_from' => $reversed_parent_SerialNo,
        );

        $data1_update = array(
            'reverse_serial' => $this->jurnalNo,
            'reverse' => $is_reversed,
            'reverse_time' => $reversed_time,
            'reverse_by' => $reversed_by,
            'memo2' => '' , // $this->input->post('memo_hed')." ( Revised To - ".$this->jurnalNo.")",  
        );
        $where['jurnelno'] = $reversed_parent_SerialNo;
        $this->db->update('jurnal1', $data1_update, $where);

        $this->db->insert('jurnal1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();

        if(!empty($returnCheq) && $returnCheq == 'RC'){
            $rcData = array(
                'JnlSerialNo'=>$this->jurnalNo,
                'old_JnlSerialNo'=>$oldSerial,
                'type'=>$this->input->post('return_cheque_type'),
                'status'=>$RCStatus,
                'rebank'=>$rebankStatus
            );
            $this->db->insert('return_cheque', $rcData);
            if(!empty($rebankStatus) && $rebankStatus=='1'){
                $rbData = array('rebank' => '1');
                $this->db->where('JnlSerialNo',$this->jurnalNo);
                $this->db->or_where('old_JnlSerialNo',$oldSerial);
                $this->db->update('return_cheque',$rbData);
            }
        }
    }

    public function save2()
    {

        $numRow = $this->input->post('tblRWcount');
        for ($i = 0; $i <= $numRow; $i++) {
            $totaldb = (float)str_replace(",", "", $this->input->post('tot_dr'));

            $totalcr = (float)str_replace(",", "", $this->input->post('tot_cr'));
            //  echo (double)$this->input->post('debit_txt' . $i);
            //  echo (double)str_replace(",","",$this->input->post('debit_txt' . $i));
            // die();
            $credit = (float)str_replace(",", "", $this->input->post('creadit_txt' . $i));
            $debit = (float)str_replace(",", "", $this->input->post('debit_txt' . $i));


            $item = $this->input->post('account_se' . $i);
            $userType = $this->input->post('venCus_txt' . $i);
            if (!empty($item)) {
                if ($userType == 'Vendor') {
                    $data1 = array(
                        'jurnelno' => $this->jurnalNo,
                        'date' => $this->input->post('date'),
                        'account' => $this->input->post('account_se' . $i),
                        'debit' => $debit,
                        'credit' => $credit,
                        'memo' => $this->input->post('memo_txt' . $i),
                        'className' => $this->input->post('class_se' . $i),
                        //                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                        'Site' => $this->input->post('site_se' . $i),
                        'venname' => $this->input->post('name_se' . $i),
                        //                        'cusname' => '',
                        'Customer_type' => 'Vendor',
                        'totaldebit' => $totaldb,
                        'totalcredit' => $totalcr,
                        'memo2' => $this->input->post('memo_hed'),
                        ////                        'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                        //                      'vat' => $this->input->post('vat_txt' . $i),
                        'row_id' => $i,
                        //                      'close' => $closed,
                    );
                    $this->db->insert('jurnal2', $data1);
                } else {
                    $data1 = array(
                        'jurnelno' => $this->jurnalNo,
                        'date' => $this->input->post('date'),
                        'account' => $this->input->post('account_se' . $i),
                        'debit' => $debit,
                        'credit' => $credit,
                        'memo' => $this->input->post('memo_txt' . $i),
                        'className' => $this->input->post('class_se' . $i),
                        //                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                        'Site' => $this->input->post('site_se' . $i),
                        //                        'venname' => '',
                        'cusname' => $this->input->post('name_se' . $i),
                        'Customer_type' => 'Customer',
                        'totaldebit' => $totaldb,
                        'totalcredit' => $totalcr,
                        'memo2' => $this->input->post('memo_hed'),
                        //                        'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                        //                        'vat' => $this->input->post('vat_txt' . $i),
                        'row_id' => $i,
                        //                      'close' => $closed,
                    );
                    $this->db->insert('jurnal2', $data1);
                    //print_r($data1);

                }
            } else {
                continue;
            }
        }
    }

    public function reverseData($jno){
        // $this->db->trans_start();
       
        // if(!empty($jno)){
        //     $data = array(
                    
        //             'reverse' => 1,
        //             'reverse_time' => date('Y-m-d H:i:s'),
        //             'reverse_by' => $_SESSION['session_user_data']['userName'],
        //          );
        //     $where['jurnelno'] = $jno;
        //     $this->db->update('jurnal1', $data, $where);
        // }
        
        
        // return $this->db->trans_complete();
    }

    public function loadAllJournals()
    {
        return $this->db->query("SELECT * FROM jurnal1")->result();
    }

    public function selectJournalUpdate_1($num)
    {
        return $this->db->query("SELECT * FROM jurnal1 WHERE `jurnelno`='$num'")->result();
    }

    public function selectJournalUpdate_2($num)
    {
        $res = $this->db->query("SELECT j2.`id`,j2.`jurnelno`,j2.`date`,j2.`account`,j2.`debit`,j2.`credit`,j2.`memo`,j2.`vat`,j2.`vat_prsent`,j2.`className`,j2.`Site`,j2.`venname`,j2.`cusname`,j2.`Customer_type`,j2.`totaldebit`,j2.`totalcredit`,j2.`memo2`,j2.`row_id` ,`cha`.`accountType`
                                        FROM jurnal2 j2
                                        INNER JOIN chartaccount cha
                                        ON j2.`account` = cha.subName2
                                        WHERE j2.`jurnelno`='$num'");
        

        //        $venAnd_Cus = $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`
        //                                                                                FROM `vender1`
        //                                                                                WHERE `cusName` != ''
        //                                                                                UNION ALL
        //                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
        //                                                                                FROM `customerlist1`
        //                                                                                WHERE `venderName` != ''")->result();

        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
            //            'vendor_cust' => $venAnd_Cus,
        );
    }

    public function loadCustomerOnly()
    {
        return $this->db->query("SELECT `cusName` AS `cus`,'Customer' AS `Type` FROM `vender1` WHERE `cusName` != ''")->result();
    }

    public function loadVendorOnly()
    {
        // return $this->db->query("SELECT `venderName` AS `ven`,'Vendor' AS `Type` FROM `customerlist1`")->result();
        return $this->db->query("SELECT `venderName` AS `ven`,'Vendor' AS `Type` FROM `customerlist1` WHERE `venderName` != ''")->result();
    }

    public function updateData()
    {
        $this->db->trans_start();
        $this->jurnalNo = $this->input->post('serialno');
        $this->update1();
        $this->update2();
        return $this->db->trans_complete();
    }

    public function update1()
    {

        $totaldb = (float)str_replace(",", "", $this->input->post('tot_dr'));

        $totalcr = (float)str_replace(",", "", $this->input->post('tot_cr'));

        $shipment_number = $this->input->post('shipment_number');

        if(!$shipment_number) {
            $shipment_number = null;    
        }


        $data1 = array(
            //            'jurnelno' => $this->jurnalNo,
            'Date' => $this->input->post('date'),
            'memo2' => $this->input->post('memo_hed'),
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_datetime' => date('Y-m-d H:i:s'),
            //            'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
            'Currency' => $this->input->post('currency_mainTxt'),
            'Rate' => $this->input->post('ex_rate'),
            'HomeCurrency' => $this->input->post('currency_mainTxt'),
            'shipment_number' => $shipment_number,
            //            'close' => $closed,
        );
        //        $this->db->insert('jurnal1', $data1);
        $where['jurnelno'] = $this->jurnalNo;
        $this->db->update('jurnal1', $data1, $where);
    }

    public function update2()
    {
        $joUp = '';
        $numRow = $this->input->post('tblRWcount');
        //        echo $numRow;
        for ($i = 0; $i < $numRow; $i++) {
            $totaldb = (float)str_replace(",", "", $this->input->post('tot_dr'));

            $totalcr = (float)str_replace(",", "", $this->input->post('tot_cr'));

            $credit = (float)str_replace(",", "", $this->input->post('creadit_txt' . $i));
            $debit = (float)str_replace(",", "", $this->input->post('debit_txt' . $i));
            //            echo $credit;
            //            echo '<< Cr <br/> Db>> '.$debit."<br/>";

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
                            'debit' => $debit,
                            'credit' => $credit,
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
                            //                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
                            'venname' => $this->input->post('name_se' . $i),
                            //                        'cusname' => '',
                            'Customer_type' => 'Vendor',
                            'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                            'vat' => (float)str_replace(",", "", $this->input->post('vat_txt' . $i)),
                            'totaldebit' => $totaldb,
                            'totalcredit' => $totalcr,
                            'memo2' => $this->input->post('memo_hed'),
                            //                            'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                            //                            'vat' => $this->input->post('vat_txt' . $i),
                            'row_id' => $i,
                            //                      'close' => $closed,
                        );
                        //                        $this->db->insert('jurnal2', $data1);
                        //                        $where['jurnelno'] = $this->jurnalNo;
                        $where['id'] = $up_id;
                        $this->db->where('id', $up_id);
                        $this->db->update('jurnal2', $data3, $where);
                    } else {
                        $data1 = array(
                            //                            'jurnelno' => $this->jurnalNo,
                            'date' => $this->input->post('date'),
                            'account' => $this->input->post('account_se' . $i),
                            'debit' => $debit,
                            'credit' => $credit,
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
                            'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                            'vat' => $this->input->post('vat_txt' . $i),
                            //                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
                            //                        'venname' => '',
                            'cusname' => $this->input->post('name_se' . $i),
                            'Customer_type' => 'Customer',
                            'totaldebit' => $totaldb,
                            'totalcredit' => $totalcr,
                            'memo2' => $this->input->post('memo_hed'),
                            'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                            'vat' => (float)str_replace(",", "", $this->input->post('vat_txt' . $i)),
                            'row_id' => $i,
                            //                      'close' => $closed,
                        );
                        //                        $this->db->insert('jurnal2', $data1);

                        //                        $where['jurnelno'] = $this->jurnalNo;
                        $where['id'] = $up_id;
                        $this->db->where('id', $up_id);
                        $this->db->update('jurnal2', $data1, $where);
                    }
                } else {
                    $this->db->delete('jurnal2', array('id' => $up_id));
                }
            } else { //if user add new item in update form this insert methord will run
                if (!empty($item)) {
                    if ($userType == 'Vendor') {
                        $data1 = array(
                            'jurnelno' => $this->jurnalNo,
                            'date' => $this->input->post('date'),
                            'account' => $this->input->post('account_se' . $i),
                            'debit' => $debit,
                            'credit' => $credit,
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
                            //                      'crate' => $this->input->post('rate'),// Becouse of jOurnl tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
                            'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                            'vat' => (float)str_replace(",", "", $this->input->post('vat_txt' . $i)),
                            'venname' => $this->input->post('name_se' . $i),
                            //                        'cusname' => '',
                            'Customer_type' => 'Vendor',
                            'totaldebit' => $totaldb,
                            'totalcredit' => $totalcr,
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
                            'debit' => $debit,
                            'credit' => $credit,
                            'memo' => $this->input->post('memo_txt' . $i),
                            'className' => $this->input->post('class_se' . $i),
                            //                      'crate' => $this->input->post('rate'),// Becouse of PO tabale dont have rate Colum 
                            'Site' => $this->input->post('site_se' . $i),
                            //                        'venname' => '',
                            'cusname' => $this->input->post('name_se' . $i),
                            'Customer_type' => 'Customer',
                            'vat_prsent' => $this->input->post('vat_prsnt_se' . $i),
                            'vat' => (float)str_replace(",", "", $this->input->post('vat_txt' . $i)),
                            'totaldebit' => $totaldb,
                            'totalcredit' => $totalcr,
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

    public function loadTaxCodeList()
    {
        return $this->db->query("SELECT * FROM  `taxcodelist`")->result();
    }


    public function getHeaderData()
    {
        $query = $this->db->query("SELECT * FROM company LIMIT 1");
        return $query->result();
    }

    // MHP 2021/09/28
    public function loadVender_customerList() {
        return $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`
                                FROM `vender1`
                                WHERE `cusName` != '' AND blacklisted = '0'
                                UNION ALL
                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
                                FROM `customerlist1`
                                WHERE `venderName` != '' AND blacklisted = '0'
                                UNION ALL
                                SELECT `name` AS `ven_cus`,'Other' AS `Type`
                                FROM `other_names`
                                WHERE `name` != ''")->result();
    }


    public function revise_journalSerial($journalnum) {
        // $res =  $this->db->query("SELECT jurnelno FROM jurnal1 WHERE `reverse_serial`='$journalnum'")->result();
        $res =  $this->db->query("SELECT reverse_serial  FROM jurnal1 WHERE `jurnelno`='$journalnum'")->result();
        return $res[0]->reverse_serial;
    } 

    public function loadshipNo(){
        return $this->db->query("SELECT * FROM ship_nums WHERE shipment_no != ''")->result();
    }

    public function checkReurnCheque($serial){
        $serial = $this->db->escape($serial);
        return $this->db->query("SELECT * FROM return_cheque WHERE old_JnlSerialNo = $serial")->num_rows();
    } 

    public function checkimportcostjurnal($serial){
        $serial = $this->db->escape($serial);
        return $this->db->query("SELECT jurnelno FROM jurnal1 WHERE jurnelno = $serial AND (landedID != '' OR landedID != NULL)")->num_rows();
    }

    public function selectJournalUpdate_1_New ($num)
    {
        return $this->db->query("SELECT * FROM jurnal1 WHERE `id`='$num'")->result();
    }

    public function selectJournalUpdate_2_New ($num)
    {
        $res = $this->db->query("SELECT j2.`id`,j2.`jurnelno`,j2.`date`,j2.`account`,j2.`debit`,j2.`credit`,j2.`memo`,j2.`vat`,j2.`vat_prsent`,j2.`className`,j2.`Site`,j2.`venname`,j2.`cusname`,j2.`Customer_type`,j2.`totaldebit`,j2.`totalcredit`,j2.`memo2`,j2.`row_id` ,`cha`.`accountType`
                                        FROM jurnal2 j2
                                        INNER JOIN chartaccount cha
                                        ON j2.`account` = cha.subName2
                                        WHERE j2.`jurnelno`=(SELECT jurnelno FROM jurnal1 WHERE id='$num')");

        //        $venAnd_Cus = $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`
        //                                                                                FROM `vender1`
        //                                                                                WHERE `cusName` != ''
        //                                                                                UNION ALL
        //                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
        //                                                                                FROM `customerlist1`
        //                                                                                WHERE `venderName` != ''")->result();

        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
            //            'vendor_cust' => $venAnd_Cus,
        );
    }

}
