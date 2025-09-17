<?php
//error_reporting(E_ALL); // MAin
//ini_set('display_errors', 1);

//echo "The time is " . date("h:i:sa");
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Dilan Chathuranga.
 * Date : ‎Saturday, ‎November ‎28, ‎2015
 */

class Bill_model extends CI_Model
{

    public $serialNo = 0;
    public $lastInsertID = 0;
    public $auditAdd = 0;
    public $auditID = 0;
    public $serialNoNew;

    public function __construct()
    {
        parent::__construct();
    }

    public function getSavedAutoIncrement()
    {
        $id =   $this->id;
        $id2    =  $this->input->post("serialNo");

        // if (empty($id)) {
        //     $id = $this->lastInsertID;
        // }
        // if (empty($id)) {
        //     $id = $id2;
        // }
        // return $id;
        return $id2;
    }

    public function get_loading_data($serial)
    {
        return $this->db->where('M_ID', $serial)->where('spSerial<>', null)->get('bill_expenses')->result();
    }
    public function insertData()
    {
        $this->db->trans_start();
        $this->Save_HeaderData();
        $this->save_TableData();
        return $this->db->trans_complete();
    }

    public function validateRec($id)
    {
        $count1    = count($this->db->query("SELECT * FROM reconcileexpensescredits WHERE ticked='T' AND billSerial=" . $this->db->escape($id))->result());
        $count2    = count($this->db->query("SELECT * FROM reconcileexpensescheques WHERE ticked='T' AND billSerial=" . $this->db->escape($id))->result());
        return $count1 + $count2;
    }
    public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }


    public function Save_HeaderData()
    {
        $userName = $_SESSION['session_user_data']['userName'];
        $rows = $this->input->post('rowCount');
        $accType = $this->input->post('txtAccountType');
        $this->serialNoNew = $this->GenarateSerialNo();
        $this->serialNoNew = $this->serialNoNew[0]->max_id + 1;
        if ($this->input->post('ship_no') == "") {
            $ship_no = NULL;
        } else {
            $ship_no = $this->input->post('ship_no');
            //                                  $updata = array(
            //                                 'isUsedBill' => '1'
            //                                 );
            //            $this->db->where('shipment_no',$this->input->post('ship_no'))->update('ship_nums',$updata);
        }

        $SPO_SerialNo = $this->input->post('SPO_SerialNo');
        if(empty($SPO_SerialNo) || $SPO_SerialNo==""){$SPO_SerialNo=NULL;}

        $data = array(
            'Bill_No' => $this->input->post('billNo'),
            'Bill_No2' => $this->input->post('billNo2'),
            'serialNo2' => $this->input->post('serialNo2'),
            'Name_Vendor' => $this->input->post('venName'),
            'Name_Customer' => '',
            'Name_Type' => '',
            'Address' => $this->input->post('address'),
            'Date' => $this->input->post('Billdate'),
            'Save_Date_Time' => date("Y-m-d h:i:s"),
            'Update_Date_Time' => date("Y-m-d h:i:s"),
            'Save_User' => $userName,
            'Update_User' => '',
            'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
            'Ref' => $this->input->post('rep'),
            'Class' => $this->input->post('class'),
            'Site' => $this->input->post('site'),
            'Memo' => $this->input->post('memo'),
            'Exchange_Rate' => (float) str_replace(',', '', $this->input->post('exRate')),
            'Acc_Name' => $this->input->post('APacc'),
            'Acc_Currency' => $this->input->post('currency'),
            'Payment_Method' => '',
            'SerialNo' => $this->serialNoNew,
            'Due_Date' => $this->input->post('duedate'),
            'Type' => 'Write_Cheque',
            'foriegn_currency' => $this->input->post('currency'),
            'expected' => $this->input->post('expectdate'), //CusdecDate
            'due_datep' => $this->input->post('duedatep'), //CusdecRegDate
            'FOB' => $this->input->post('fob'), //CusdecNo
            'other1' => $this->input->post('other1'), //CusdecSerialID
            'other2' => $this->input->post('other2'), //CusdecOfficeID
            'purchase' => $this->input->post('Purchase_status'),
            'ship_no' => $ship_no,
            'SPO_SerialNo'=> $SPO_SerialNo
        );




        $this->db->insert('bill_header', $data);
        $this->lastInsertID  =       $this->db->insert_id();
        $this->saveAudit1();
    }

    public function save_TableData()
    {
        $userName = $_SESSION['session_user_data']['userName'];
        $rows = $this->input->post('rowCount');
        $vender = '';
        $customer = '';
        for ($i = 0; $i < $rows; $i++) {
            $item = $this->input->post('account_se' . $i);
            $usrType = $this->input->post('userType_txt' . $i);
            if (!empty($item)) {


                $upid   =   $this->input->post("up_grid_" . $i);
                $serialid   =   $this->input->post("serial_grid_" . $i);

                $budget_request_headerId = (int) $this->input->post('budget_request_headerId' . $i);
                $budget_request_serialNo = $this->input->post('budget_request_serialNo' . $i);
                $budget_request_gridId = (int) $this->input->post('budget_request_gridId' . $i);

                if (empty($upid)) {
                    $upid = null;
                }
                if (empty($serialid)) {
                    $serialid = null;
                }


                if ($usrType == 'Vendor') {
                    //                $vender = 'vender';
                    $data = array(
                        //                        'M_ID' => $this->lastInsertID ,
                        'M_ID' => $this->serialNoNew,
                        'Acc_Name' => $this->input->post('account_se' . $i),
                        'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        'Memo' => $this->input->post('memo_td' . $i),
                        'Class' => $this->input->post('class_se' . $i),
                        'Site' => $this->input->post('site_se' . $i),
                        'Vendor_Job' => $this->input->post('vender_cus_se' . $i),
                        'Customer_Job' => '',
                        'Customer_type' => 'Vendor',
                        'spup' => $upid,
                        'spSerial' => $serialid,
                        'budget_request_headerId' => $budget_request_headerId,
                        'budget_request_serialNo' => $budget_request_serialNo,
                        'budget_request_gridId' => $budget_request_gridId,
                    );
                    $this->db->insert('bill_expenses', $data);
                    //             $this->lastInsertID_ = $this->db->insert_id();
                } else {
                    $data = array(
                        //                        'M_ID' => $this->lastInsertID ,
                        'M_ID' => $this->serialNoNew,
                        'Acc_Name' => $this->input->post('account_se' . $i),
                        'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        'Memo' => $this->input->post('memo_td' . $i),
                        'Class' => $this->input->post('class_se' . $i),
                        'Site' => $this->input->post('site_se' . $i),
                        'Vendor_Job' => '',
                        'Customer_Job' => $this->input->post('vender_cus_se' . $i),
                        'Customer_type' => 'Customer',
                        'spup' => $upid,
                        'spSerial' => $serialid,
                        'budget_request_headerId' => $budget_request_headerId,
                        'budget_request_serialNo' => $budget_request_serialNo,
                        'budget_request_gridId' => $budget_request_gridId,
                    );
                    $this->db->insert('bill_expenses', $data);
                }
                $trup = $this->db->insert_id();
                $amount = (float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                $acc = $this->input->post('account_se' . $i);
                $vendor = $this->input->post('vender_cus_se' . $i);


                $this->saveAudit2($trup, $acc, $amount, '');
            } else {
                continue;
            }
        }
    }

    public function GenarateSerialNo()
    {
        $this->serialNo = $this->db->query("SELECT MAX(CAST(SerialNo AS UNSIGNED)) AS max_id FROM bill_header ORDER BY SerialNo  DESC")->result();
        return $this->serialNo;
    }

    public function loadBill()
    {
        $sql = $this->db->query("SELECT  `ID`,`Name_Vendor`,`Amount`,`SerialNo` FROM bill_header");
        return $sql->result();
    }

    public function loadClass()
    {
        $query = $this->db->query("SELECT className FROM classlist where className!='' ORDER BY className ");
        return $query->result();
    }

    public function loadVender()
    {
        return $this->db->query("SELECT venderName FROM customerlist1 WHERE blacklisted = '0'  ORDER BY venderName")->result();
    }

    ///*****This load ACTIVE and INACTIVE vendors******///
    public function loadAllVender()
    {
        return $this->db->query("SELECT venderName,blacklisted FROM customerlist1 WHERE venderName!='ItemTransfer' AND venderName!='StockAdjustment'  ORDER BY venderName")->result();
    }

    public function loadVender_customerList()
    {
        return $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`
                                                                                FROM `vender1`
                                                                                WHERE `cusName` != '' AND blacklisted = '0'
                                                                                UNION ALL
                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
                                                                                FROM `customerlist1`
                                                                                WHERE `venderName` != '' AND blacklisted = '0'")->result();
    }

    public function loadVender_customerListByName($name)
    {
        return $this->db->query("SELECT * FROM (SELECT
        `cusName` AS `ven_cus`,
        'Customer' AS `Type`
      FROM
        `vender1`
      WHERE `cusName` != ''
        AND blacklisted = '0'
      UNION
      ALL
      SELECT
        `venderName` AS `ven_cus`,
        'Vendor' AS `Type`
      FROM
        `customerlist1`
      WHERE `venderName` != ''
        AND blacklisted = '0') AS venCusTbl
        WHERE venCusTbl.ven_cus = '$name'")->result();
    }


    public function loadRep()
    {
        return $this->db->query("SELECT *FROM cusref")->result();
    }

    public function loadSite()
    {
        $userSite = $this->userAssignSite();
        if ($userSite->num_rows() > 0) {
            return $userSite->result();
        } else {
            return $this->db->query("SELECT siteName FROM site where siteName!='' ORDER BY siteName")->result();
        }
    }

    public function userAssignSite()
    {
        $userName = $_SESSION['session_user_data']['userName'];
        $userName2 = $this->db->escape($userName);
        return $this->db->query("SELECT siteName FROM useracc_site where userName=$userName2");
    }

    public function GetselectUpdate($id)
    {
        //        $id=$this->input->post('id_areaList');
        //        exit($id );

        return $this->db->query("SELECT * FROM site WHERE `id`='$id'")->result();
    }

    public function updateForm()
    {
        $this->db->trans_start();
        $this->update_HeaderData();
        $this->update_TableData();
        return $this->db->trans_complete();

        //        $id = $this->input->post('id');
        //        $data = array(
        //            'siteName' => $this->input->post('name'),
        //            'phone' => $this->input->post('telophone'),
        ////            'fax' => $this->input->post('fax'),
        //            'address' => $this->input->post('address'),
        ////            'Serial_Index' => $this->input->post('siteCode'),
        ////            'email' => $this->input->post('email'),
        ////            'comments' => $this->input->post('description'),
        //        );
        //        $where['id'] = $this->input->post('id');
        ////        echo '<pre>'; print_r($data); print_r($where); exit();
        ////        print_r($data);
        ////        print_r($where);
        ////            exit();
        //        return $this->db->update('site', $data, $where);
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

            $budget_request_headerId = (int) $this->input->post('budget_request_headerId' . $i);
            $budget_request_serialNo = $this->input->post('budget_request_serialNo' . $i);
            $budget_request_gridId = (int) $this->input->post('budget_request_gridId' . $i);
            $loaded_form_gridId = (int) $this->input->post('up_id' . $i);

            if (!empty($item)) {

                $up = $this->input->post('up_id' . $i);

                if ($up == '') {

                    // if  up_id hidden rata table feeld is Empty then insert the Data
                    if ($usrType == 'Vendor') {

                        $data = array(
                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '',  $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_Job' => '',
                            'Customer_type' => 'Vendor',
                        );
                        $this->db->insert('bill_expenses', $data);
                        $trup = $this->db->insert_id();
                        $amount = (float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $acc = $this->input->post('account_se' . $i);
                        $vendor = $this->input->post('vender_cus_se' . $i);

                        $this->upAudit2($trup, $acc, $amount, '', 0, 1, 0);
                        //             $this->lastInsertID_ = $this->db->insert_id();

                    } else {

                        $data = array(
                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '',  $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => '',
                            'Customer_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_type' => 'Customer',
                        );
                        $this->db->insert('bill_expenses', $data);
                        $trup = $this->db->insert_id();
                        $amount = (float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $acc = $this->input->post('account_se' . $i);
                        $vendor = $this->input->post('vender_cus_se' . $i);
                        $this->upAudit2($trup, $acc, $amount, '', 0, 1, 0);

                    }

                } else {

                    $trup = $up;
                    $itemdata = $this->db->query("SELECT bill_expenses.`Acc_Name`,bill_expenses.`Amount` AS amount FROM bill_expenses WHERE `bill_expenses`.`ID`=$up")->result();
                    $up1 = 0;

                    if ($itemdata[0]->amount != (float) str_replace(',', '', $this->input->post('amount_txt' . $i))) {
                        $up1 = 1;
                        $this->auditAdd = 1;
                    }

                    $up2 = 0;

                    if ($itemdata[0]->Acc_Name != $this->input->post('account_se' . $i)) {
                        $up2 = 1;
                        $this->auditAdd = 1;
                    }

                    $up3 = 0;

                    // if  up_id hidden data table feeld is  NOT Empty then Update the Data
                    if ($usrType == 'Vendor') {

                        $data = array(
                            //                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '',  $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_Job' => '',
                            'Customer_type' => 'Vendor',
                        );
                        $where['M_ID'] = $this->input->post('serialNo');
                        $where['ID'] = $this->input->post('up_id' . $i);
                        $this->db->update('bill_expenses', $data, $where);

                        $amount = (float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $acc = $this->input->post('account_se' . $i);
                        $vendor = $this->input->post('vender_cus_se' . $i);
                        $this->upAudit2($trup, $acc, $amount, '', $up1, $up2, $up3);

                        //                        $this->db->insert('bill_expenses', $data);
                        //             $this->lastInsertID_ = $this->db->insert_id();

                    } else {

                        $data = array(
                            //                            'M_ID' => $this->input->post('serialNo'),
                            'Acc_Name' => $this->input->post('account_se' . $i),
                            'Amount' => (float) str_replace(',', '',  $this->input->post('amount_txt' . $i)),
                            'Memo' => $this->input->post('memo_td' . $i),
                            'Class' => $this->input->post('class_se' . $i),
                            'Site' => $this->input->post('site_se' . $i),
                            'Vendor_Job' => '',
                            'Customer_Job' => $this->input->post('vender_cus_se' . $i),
                            'Customer_type' => 'Customer',
                        );
                        $where['M_ID'] = $this->input->post('serialNo');
                        $where['ID'] = $this->input->post('up_id' . $i);
                        $this->db->update('bill_expenses', $data, $where);

                        $amount = (float) str_replace(',', '', $this->input->post('amount_txt' . $i));
                        $acc = $this->input->post('account_se' . $i);
                        $vendor = $this->input->post('vender_cus_se' . $i);
                        $this->upAudit2($trup, $acc, $amount, '', $up1, $up2, $up3);

                    }

                }

            } else {

                $up = $this->input->post('up_id' . $i);

                if ($up != '') {

                    $where['M_ID'] = $this->input->post('serialNo');
                    $where['ID'] = $this->input->post('up_id' . $i);
                    $this->db->delete('bill_expenses', $where);
                    $this->upAudit3($trup, "", "", "", "", "", "");

                }

            }

        }

        $this->finalizeAudit();
    }
    public function deleteBill()

    {
        $this->db->trans_start();
        $where2['M_ID'] = $this->input->post('serialNo');
        $this->db->delete('bill_expenses', $where2);

        $where1['SerialNo'] = $this->input->post('serialNo');
        $this->db->delete('bill_header', $where1);
        return $this->db->trans_complete();
    }
    public function update_HeaderData()
    {
        $userName = $_SESSION['session_user_data']['userName'];
        $rows = $this->input->post('rowCount');
        $accType = $this->input->post('txtAccountType');
        $ship_no = $this->input->post('ship_no');
        //        $ship_noOld=$this->input->post('shipNoOld');


        //          $updata1 = array(
        //            'isUsedBill'=>'0'
        //        );
        //        $this->db->where('shipment_no',$this->input->post('shipNoOld'))->update('ship_nums',$updata1);



        if ($this->input->post('ship_no') == "") {
            $ship_no = NULL;
        } else {
            $ship_no = $this->input->post('ship_no');
            //                                  $updata = array(
            //                                 'isUsedBill' => '1'
            //                                 );
            //            $this->db->where('shipment_no',$this->input->post('ship_no'))->update('ship_nums',$updata);
        }



        $data = array(
            'Bill_No' => $this->input->post('billNo'),
            'Bill_No2' => $this->input->post('billNo2'),
            'serialNo2' => $this->input->post('serialNo2'),
            'Name_Vendor' => $this->input->post('venName'),
            'Name_Customer' => '',
            'Name_Type' => '',
            'Address' => $this->input->post('address'),
            'Date' => $this->input->post('Billdate'),
            'Save_Date_Time' => date("Y-m-d h:i:s"),
            'Update_Date_Time' => date("Y-m-d h:i:s"),
            //            'Save_User' => $userName,
            'Update_User' => $userName,
            'Amount' => (float) str_replace(',', '',  $this->input->post('totalamountpaid')),
            'Ref' => $this->input->post('rep'),
            'Class' => $this->input->post('class'),
            'Site' => $this->input->post('site'),
            'Memo' => $this->input->post('memo'),
            'Exchange_Rate' => $this->input->post('exRate'),
            'Acc_Name' => $this->input->post('APacc'),
            'Acc_Currency' => $this->input->post('currency'),
            'Payment_Method' => '',
            //            'SerialNo' => $this->input->post('serialNo'),
            'Due_Date' => $this->input->post('duedate'),
            'Type' => 'Write_Cheque',
            'foriegn_currency' => $this->input->post('currency'),
            'expected' => $this->input->post('expectdate'), //CusdecDate
            'due_datep' => $this->input->post('duedatep'), //CusdecRegDate
            'FOB' => $this->input->post('fob'), //CusdecNo
            'other1' => $this->input->post('other1'), //CusdecSerialID
            'other2' => $this->input->post('other2'), //CusdecOfficeID
            'purchase' => $this->input->post('Purchase_status'),
            'ship_no' => $ship_no,
        );



        $this->upAudit1();
        $where['SerialNo'] = $this->input->post('serialNo');
        $this->db->update('bill_header', $data, $where);
    }

    public function removeForm()
    {
        //        $id= $this->input->post('id_areaList');
        //        $table = array('chart_of_account');
        $where['id'] = $this->input->post('id');
        return $this->db->delete('site', $where);
    }

    public function loadAccountCmb()
    {
        $name = '';
        $result = $this->db->query("SELECT subName,subName2,accountType,userDifineNo FROM chartaccount WHERE accountType!='Account Payable' AND accountType!='Account Receivable' ORDER BY accountType, SUBSTRING_INDEX(subName2 ,':',2) ASC, SUBSTRING_INDEX(subName2 ,':',3) ASC");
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
                $arrSubItem[$i]['text'] = $query[$i]->userDifineNo . " - " . $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }

    public function load_AP_account()
    {
        $name = '';
        $result = $this->db->query("SELECT ca.`accountName`, ca.`subName`,ca.`subName2`, ce.`homecurancy`FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountType`='Account Payable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC");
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

                $arrSubItem[$i]['value'] = $sb2;
                //                $arrSubItem[$i]['value'] = $value;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }

    public function getVenderORcusDetails()
    {
        // this function if user select Account Payable then only load  vender otherwise load the customer
        $cmbAccSelectVal = $this->input->post('accountName');
        $cmbAccSelectVal2 = $this->db->escape($this->input->post('accountName'));
        $result = $this->db->query("Select accountType,accountName From chartaccount Where `subName2`=$cmbAccSelectVal2")->result();
        $dataArr = array();

        if ($result[0]->accountType == 'Account Payable') {

            $venders = $this->db->query("SELECT venderName AS ven_cus,'Vendor' AS `Type` FROM customerlist1 ORDER BY venderName")->result();
            $dataArr[0] = $venders;
            $dataArr[1] = 'payable';
            echo json_encode($dataArr);
        } else if ($result[0]->accountType == 'Account Receivable') {
            if ($result[0]->accountName == 'Staff Advances') {
                //                 $customers = $this->db->query("SELECT `empName` AS ven_cus,'Employee' AS `Type` FROM `emp_tbl` WHERE `empName`!='' ORDER BY `empName` ")->result();
                $customers = $this->db->query("SELECT `empName` AS ven_cus,'Customer' AS `Type` FROM `emp_tbl` WHERE `empName`!='' ORDER BY `empName` ")->result();
                $dataArr[0] = $customers;
                $dataArr[1] = 'receivable';
                //            $dataArr[2] = 'receivable';
                echo json_encode($dataArr);
            } else {
                $customers = $this->db->query("SELECT cusName AS ven_cus,'Customer' AS `Type` FROM vender1 ORDER BY cusName")->result();
                $dataArr[0] = $customers;
                $dataArr[1] = 'receivable';
                //            $dataArr[2] = 'receivable';
                echo json_encode($dataArr);
            }
        } else { // if user select other type without(Account Payable,Account Receivable). then load vender and customer both.
            $venAnd_Cus = $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`
                                                                                FROM `vender1`
                                                                                WHERE `cusName` != ''
                                                                                UNION ALL
                                                                                SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
                                                                                FROM `customerlist1`
                                                                                WHERE `venderName` != ''")->result();
            $dataArr[0] = $venAnd_Cus;
            $dataArr[1] = '';
            echo json_encode($dataArr);
            //            $dataArr[1] = 'payable';
        }
    }

    public function getVenderORcusDetails2()  {

        $venAnd_Cus = $this->db->query("SELECT `cusName` AS `ven_cus`,'Customer' AS `Type`
                                                                            FROM `vender1`
                                                                            WHERE `cusName` != ''
                                                                            UNION ALL
                                                                            SELECT `venderName` AS `ven_cus`,'Vendor' AS `Type`
                                                                            FROM `customerlist1`
                                                                            WHERE `venderName` != ''")->result();
        return $venAnd_Cus;

    }

    public function GetselectUpdateHeadder($id)
    {
        return $this->db->query("SELECT
            `bill_header`.*
            , `approve_bill`.`app`,
            landing_cost_1.ship_no as 'landedID'
        FROM
            `bill_header`
            LEFT  JOIN `approve_bill`
                ON (`approve_bill`.`serialNo` = `bill_header`.`SerialNo`)
            LEFT join landing_cost_1
            on(landing_cost_1.ship_no=bill_header.ship_no)
        WHERE bill_header.`SerialNo`='$id'")->result();
    }

    //    public function GetselectUpdateExpencess($id){
    //        return $this->db->query("SELECT * FROM bill_expenses WHERE `M_ID`='$id'")->result();
    //    }
    public function GetselectUpdateExpencess($id)
    {
        //        $id=
        $res = $this->db->query("SELECT *  FROM bill_expenses WHERE `M_ID`='$id'");
        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
        //          echo '<pre>';print_r($count);exit();
        //          echo '<pre>';print_r($res);exit();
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
        $where['audit_type'] = 'BILL';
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
            'audit_type' => 'BILL',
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
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
            'date' => $this->input->post('Billdate'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'BILL',
            'account' => $this->input->post('APacc'),
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }
    public function saveAudit2($trup, $account, $amount, $item)
    {
        $data1 = array(
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'credit' => $amount,
            'date' => $this->input->post('Billdate'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'BILL',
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
        $itemData = $this->db->query("SELECT bill_header.`Name_Vendor`,bill_header.`Amount`,bill_header.`Acc_Name`,bill_header.`Type` FROM bill_header WHERE bill_header.serialNo=$serialNo ")->result();
        $up1 = 0;
        if ($itemData[0]->Amount != (float) str_replace(',', '', $this->input->post('totalamountpaid'))) {
            $this->auditAdd = 1;
            $up1 = 1;
        }

        if ($itemData[0]->Name_Vendor != $this->input->post('venName')) {
            $this->auditAdd = 1;
            $up2 = 1;
        }

        $data1 = array(
            'trserial' => $this->input->post('serialNo'),
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
            'date' => $this->input->post('Billdate'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'BILL',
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
            'name' => $this->input->post('venName'),
            'credit' => $amount,
            'date' => $this->input->post('Billdate'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'BILL',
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
            'name' => $this->input->post('venName'),
            'credit' => 0,
            'date' => $this->input->post('Billdate'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => 'Deleted',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'BILL',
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
            $where['audit_type'] = 'BILL';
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


    public function getHeaderData()
    {
        $query = $this->db->query("SELECT * FROM company LIMIT 1");
        return $query->result();
    }

    public function getAddressData($venname)
    {

        $query = $this->db->query("SELECT * FROM customerlist1 Where `venderName`='$venname'");
        return $query->result();
    }

    public function billPaid($serialNo)
    {
        $result =   $this->db->select("bill_serial_no")->from("paybill_detail")->where("bill_serial_no", $serialNo)->get()->num_rows();

        if ($result > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function checkExistsInv($invoiceNo)
    {
        return $this->db->query("SELECT serialNo FROM invoice1 WHERE serialNo ='$invoiceNo'")->result();
    }

    public function checkExistsCashInv($invoiceNo)
    {
        return $this->db->query("SELECT serialNo FROM cash_sale1 WHERE serialNo ='$invoiceNo'")->result();
    }

    public function checkExistsBill($billNo)
    {
        return $this->db->query("SELECT SerialNo FROM bill_header WHERE SerialNo ='$billNo'")->result();
    }
}
