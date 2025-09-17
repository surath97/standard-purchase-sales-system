<?php

//echo 'dsfsdf';
//exit('sd');
if (!defined('BASEPATH'))
    exit('No direct script access allowed!!!!!');
/*
 * Developer : Dilan Chathuranga.
 * Date : ‎Tuesday, ‎January ‎25, ‎2016
 */

class cus_pay_mod extends CI_Model {

//class Cus extends CI_Model {

    public $payBillserialNo = 0;

    public function __construct() {
        parent::__construct();
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    }

    public function loadRep() {
        return $this->db->query('SELECT `cusInitial` FROM cusref')->result();
    }

    public function insertData() {
//        $this->genarateSerialNo();
//        $this->save1();
//        $this->save2();
//        $this->save3();
    }

    public function save1() {
        $pdIsCheak = 0;
//        $pdState = this->input->post('receive_from');
//        if (isset($this->input->post('pd_cheque')) == 'pdCheque') {
//            $pdIsCheak = 1;
//        }
        $data = array(
            'paybillno' => $this->payBillserialNo,
            'cusname' => $this->input->post('receive_from'),
            'cusbalance' => $this->input->post('cus_balance'),
            'amount' => $this->input->post('amount'),
            'date' => $this->input->post('date'),
            'pmtmethod' => $this->input->post('pmt_methord'),
//            'reference' => $this->input->post('email'),
            'depositto' => $this->input->post('depositTo'),
            'cardno' => $this->input->post('cheque_or_card'),
            'expdate1' => $this->input->post('date'),
            'checkdeposit' => $this->input->post('depositTo'),
            'rep' => $this->input->post('rep'),
            'class' => $this->input->post('class'),
            'site' => $this->input->post('site'),
            'PD' => $pdIsCheak,
            'ex_rate' => $this->input->post('ex_rate'),
            'cus_curncy' => $this->input->post('currency'),
            'home_curncy' => $this->input->post('home_currency'),
        );
    }

    public function save2() {
        $type = $this->input->post('home_currency');
//        if
    }

    public function genarateSerialNo() {
        $result = $this->db->query("SELECT MAX(CAST(paybillno AS UNSIGNED))  as d FROM cuspayment1 ORDER BY paybillno DESC")->result();
        $this->payBillserialNo = (int) $result[0]->d;
    }

    public function GetselectUpdate($id) {

        return $this->db->query("SELECT * From cusref where id='$id'")->result();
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
//        $customer = '80 Central Avenue, Middlefield';
//        $customer = 'Opeka (Pvt) Ltd';
        $cus_payments = array();
        $result = $this->db->query("call customerpayment_invoice_wc_jurnal('$customer')")->result();
        $this->db->reconnect();

        $row_count = count($result);
        if ($row_count > 0) {
            for ($i = 0; $i < $row_count; $i++) {
                $invoiseID = $result[$i]->serialNo;
                $cusID = $result[$i]->id;
                if ($result[$i]->Type == 'Invoice') {

                    $cus_payments[$i]['invoice'] = $this->db->query("call customerPayment('$invoiseID','$cusID')")->result();

                    $result[$i]->Amount = $cus_payments[$i]['invoice'][0]->paymentToPay;
                    $this->db->reconnect();
                } elseif ($result[$i]->Type === 'WC') {
                    $cus_payments[$i]['wc'] = $this->db->query("call customerPayment_wc('$invoiseID','$cusID')")->result();
                    $result[$i]->Amount = $cus_payments[$i]['wc'][0]->paymentToPay;
                    $this->db->reconnect();
                } else {
                    $cus_payments[$i]['jurnal'] = $this->db->query("call customerPaymnet_jurnal('$invoiseID','$cusID')")->result();
                    $result[$i]->Amount = $cus_payments[$i]['jurnal'][0]->paymentToPay;
                    $this->db->reconnect();
                }
            }
            //Get invoice informations based on invoice numbers Table and insert payment value
//            echo '<pre>';
//            print_r($result[$i]->Amount);
//            print_r($result);
//            return;

            $numRow = count($result);
            $cus = array();
            for ($j = 0; $j < $numRow; $j++) {

                if ($result[$j]->Type == 'Invoice') {
                    if ($result[$j]->Amount == '' || $result[$j]->Amount == NULL || $result[$j]->Amount == 0) {
//                        continue;
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . 0.0000 . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo WHERE invoice4.serialNo =" . ($result[$j]->serialNo) . " AND invoice1.`cancellingStatus` = 0")->result();
//                    $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . ($result[$j]->Amount) . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo WHERE invoice4.serialNo =" . ($result[$j]->serialNo) . " AND invoice1.`cancellingStatus` = 0")->result();
                    } else {
                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT invoice1.date,invoice1.serialNo,invoice4.totalAmount4 AS 'Amount'," . ($result[$j]->Amount) . " as Due,'invoice' as Type FROM invoice1 JOIN invoice4  ON invoice1.serialNo = invoice4.serialNo WHERE invoice4.serialNo =" . ($result[$j]->serialNo) . " AND invoice1.`cancellingStatus` = 0")->result();
//                        continue;
                    }
                } elseif ($result[$j]->Type === 'WC') {
                    if ($result[$j]->Amount == '' || $result[$j]->Amount == NULL || $result[$j]->Amount == 0) {

                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT wch.Date,wch.`SerialNo`,wce.`Amount`," . 0.0000 . " AS Due,'WC' AS TYPE FROM `write_cheque_header` wch INNER JOIN `write_cheque_expenses` wce ON wch.`ID`=wce.`M_ID` WHERE wce.`Acc_Name` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND wch.`SerialNo`=" . ($result[$j]->serialNo) . "")->result();
                    } else {

                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT wch.Date,wch.`SerialNo`,wce.`Amount`," . ($result[$j]->Amount) . " AS Due,'WC' AS TYPE FROM `write_cheque_header` wch INNER JOIN `write_cheque_expenses` wce ON wch.`ID`=wce.`M_ID` WHERE wce.`Acc_Name` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND wch.`SerialNo`=" . ($result[$j]->serialNo) . "")->result();
                    }
                } else {
                    if ($result[$j]->Amount == '' || $result[$j]->Amount == NULL || $result[$j]->Amount == 0) {

                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT j1.Date,j1.`jurnelno` as 'SerialNo',j2.`debit` AS 'Amount'," . 0.0000 . " AS Due,'Jurnal' AS TYPE FROM `jurnal1` j1 INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno` WHERE j2.`account` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND j1.`jurnelno`= " . ($result[$j]->serialNo) . "")->result();
                    } else {

                        $cus[$j]['customer_Payment'] = $this->db->query("SELECT j1.Date,j1.`jurnelno` as 'SerialNo',j2.`debit` AS 'Amount'," . ($result[$j]->Amount) . " AS Due,'Jurnal' AS TYPE FROM `jurnal1` j1 INNER JOIN `jurnal2` j2 ON j1.`jurnelno`=j2.`jurnelno` WHERE j2.`account` IN (SELECT acc.`subName2` FROM `chartaccount` AS `acc` WHERE `acc`.`accountType`='Account Receivable')  AND j1.`jurnelno`= " . ($result[$j]->serialNo) . "")->result();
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
//        $customer = 'British Stationery';
        $customer = $this->input->post("user");
        $result = $this->db->query("call cus_overPayment('$customer')")->result();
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

}
