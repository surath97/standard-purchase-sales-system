<?php

//MG
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : 2015-10-24
 */
/*ini_set('display_errors', 1); */

class Purches_requsisition_Model extends CI_Model {

    public $lastInsertID_ = 0;
    public $subItemName;
    public $id = 0;
    public $serialNoNew;

    public function __construct() {
        parent::__construct();
        $this->load->model("Form_serial_model");

    }
    public function getSavedAutoIncrement(){
        $id =   $this->id;
        $id2    =       $this->input->post("id");

        if(empty($id)){
            $id=$this->lastInsertID_;
        }
        if(empty($id)){
            $id=$id2;
        }
        return $id;
    }
    public function getPRSerialNo(){

        return $this->Form_serial_model->getRealSerialNumber("PR");
    }
    public function getId($serial){
        $result = $this->db->query("SELECT id FROM pr_save1 WHERE serialNo = '$serial'")->result();
        $id = $result[0]->id;
        echo $id;
     //    exit();
    }

    public function loadClass() {
        $query = $this->db->query("SELECT className FROM classlist where className!='' AND active=1 ORDER BY className");
        return $query->result();
    }

    public function loadUnitList() {
        $query = $this->db->query("SELECT * FROM unit");
        return $query->result();
    }

    public function loadUnitList2() {

        $sql = $this->db->query("SELECT * FROM preferences_unitlist");
        $result = $sql->result();


        if (isset($result[0]->unit_list)) {
            if (count($result) < 1 OR $result[0]->unit_list == "F") {
                $query = $this->db->query("SELECT * FROM unit");
                return $query->result();
            }


            if ($result[0]->unit_list == "T") {
                $query = $this->db->query("SELECT purchase_unit AS unitName FROM unit_mearsure1");
                return $query->result();
            }
        } else {
            $query = $this->db->query("SELECT * FROM unit");
            return $query->result();
        }
    }

    public function loadVender() {
        return $this->db->query("SELECT venderName FROM customerlist1 WHERE blacklisted = '0' AND  venderName!='ItemTransfer' AND venderName!='StockAdjustment'  ORDER BY venderName")->result();
    }

    ///*****This load ACTIVE and INACTIVE vendors******///
    public function loadAllVender() {
        return $this->db->query("SELECT venderName,blacklisted FROM customerlist1 WHERE venderName!='ItemTransfer' AND venderName!='StockAdjustment'  ORDER BY venderName")->result();
    }

    public function loadPrAll() {
        return $this->db->query("SELECT
                                  pr_save1.* , pr_save4.totalAmount4,
                                   IF(appr.`app` IS NULL OR appr.`app` = '', 'F', appr.`app`) AS approvePr,
                                   pr_save2.order_by,COALESCE(pr_transfer.prID,'') AS 'load_status'
                                FROM
                                  pr_save1
                                  INNER JOIN pr_save4 ON pr_save4.id=pr_save1.id
                                  INNER JOIN pr_save2 ON pr_save2.id=pr_save1.id
                                  LEFT JOIN pr_transfer ON pr_transfer.prID=pr_save1.serialNo
                                  LEFT JOIN `approvepr` appr ON  pr_save1.`serialNo` = appr.`serialNo`
                              GROUP BY pr_save1.id
                                ORDER BY pr_save1.`id` ")->result();
    }

    public function loadSite() {
        $userSite = $this->userAssignSite();
        if ($userSite->num_rows() > 0) {
            return $userSite->result();
        } else {
            return $this->db->query("SELECT siteName FROM site where  siteName!='' AND active=1 ORDER BY siteName")->result();
        }
    }

    public function userAssignSite() {
        $userName = $_SESSION['session_user_data']['userName'];
        $userName2 = $this->db->escape($userName);
        return $this->db->query("SELECT siteName FROM useracc_site where userName=$userName2");
    }

    public function loadJobNo() {
        return $this->db->query("SELECT jobNo FROM joblist")->result();
    }

    public function load_tax_Nbt() {
        return $this->db->query("SELECT taxCode,rate FROM taxcodelist where `taxCode`='NBT' ORDER BY taxCode, rate")->result();
    }

    public function load_tax_Vat() {
        return $this->db->query("SELECT taxCode,rate FROM taxcodelist where `taxCode`='VAT' ORDER BY taxCode, rate")->result();
    }

    public function loadOrderBy() {
        return $this->db->query("SELECT `empName` AS 'name' FROM emp_tbl ")->result();
    }

    public function loadShipVia() {
        return $this->db->query("SELECT * FROM drp_shipvia ")->result();
    }

    public function loadTerms() {
        return $this->db->query("SELECT name FROM drp_terms ")->result();
    }

    public function loadCheakBy() {
        return $this->db->query("SELECT `empName` AS 'name' FROM emp_tbl ")->result();
    }

    public function loadByer() {
        return $this->db->query("SELECT *,cusName AS `name` FROM `cusref` ")->result();
    }

    public function get_onhand($subName2)
    {
      $on_hand = $this->db->query("CALL on_hand_for_selected_item('" . $subName2 . "')")->result()[0];
      $this->db->free_db_resource();
      return $on_hand;
    }

    public function getDataTblOtherDetails() {
        $sbName2 = $this->input->post('cmbSelectVal');
        $cusName = $this->input->post('cusName');
//        $result = $this->db->query("Select * From edititemlist1 Where subName2='$sbName2'")->result();
        $result = $this->db->query("SELECT
                                        edititemlist2.*,
                                        edititemlist1.*
                                    FROM
                                        `edititemlist2`
                                        JOIN `edititemlist1`
                                            ON (`edititemlist2`.`id` = `edititemlist1`.`id`)
                                            WHERE `edititemlist1`.`subName2`='$sbName2';

                                            ")->result();

        $onHand = $this->db->query("CALL on_hand_for_selected_item('" . $sbName2 . "')");
        $onHand = $onHand->result();
        $this->db->free_db_resource();


        if (isset($onHand[0])) {
            $onHand = $onHand[0]->on_hand;
        } else {
            $onHand = 0;
        }


        $result[0]->onHand = $onHand;



        foreach ($result as $row) {
            $row->itemName = htmlentities($row->itemName);
            $row->salesDescription = htmlentities($row->salesDescription);
            if($row->itemType=='Service'){
                $row->salesPrice = htmlentities($row->percost);
            }

            $row->salesDis = htmlentities($row->salesDis);
            $row->salesTax = htmlentities($row->salesTax);
            $row->salesAccount = htmlentities($row->salesAccount);
            $row->inventyAccount = htmlentities($row->inventyAccount);
            $row->inventaryLable = htmlentities($row->inventaryLable);
            $row->onHand = htmlentities($row->onHand);
            $row->avarageCost = htmlentities($row->avarageCost);
            $row->onPO = htmlentities($row->onPO);
            $row->onSalesOder = htmlentities($row->onSalesOder);
            $row->id = htmlentities($row->id);
            $row->Reorder_Max = htmlentities($row->Reorder_Max);
            $row->itemName = htmlentities($row->itemName);
            $row->itemType = htmlentities($row->itemType);
            $row->subtimeOF = htmlentities($row->subtimeOF);
            $row->manuPatNo = htmlentities($row->manuPatNo);
            // $row->unitOfMesher = htmlentities($row->unitOfMesher);
            $row->perDescription = htmlentities($row->perDescription);
            $row->tax_rate = htmlentities($row->tax_rate);
            $row->tax_agency = htmlentities($row->tax_agency);
            $row->discount = htmlentities($row->discount);
            $row->percost = htmlentities($row->percost);
            $row->perAccount = htmlentities($row->perAccount);
            $row->perVender = htmlentities($row->perVender);
            $row->onHand = htmlentities($row->onHand);
            $row->id = htmlentities($row->id);
            $row->sub = htmlentities($row->sub);
            $row->subName = htmlentities($row->subName);
            $row->subName2 = htmlentities($row->subName2);
            $row->class = htmlentities($row->class);
            $row->site = htmlentities($row->site);
            $row->isAvailable = htmlentities($row->isAvailable);
            $row->create_user = htmlentities($row->create_user);
            $row->create_time = htmlentities($row->create_time);
            $row->up_user = htmlentities($row->up_user);
            $row->up_time = htmlentities($row->up_time);
            $row->Image = htmlentities($row->Image);
            $row->percentage = htmlentities($row->percentage);
        }
        echo json_encode($result);
    }

    public function insertData() {
        $this->load->model('User_Permission_model');
        $formName = 'pr';
        $userName = $_SESSION['session_user_data']['userName'];
        $savePermision = $this->User_Permission_model->save_permission($userName, $formName);

        $txtTaxRate = $this->input->post('rate');
        $serialNo = $this->input->post('serialno');
        $venderName = $this->input->post('venName');

        $this->db->trans_start();
        $this->save1();
        $this->save2();
        $this->save3();
        $this->save4();
        return $this->db->trans_complete();
    }

    public function deleteData($id) {
        $this->db->trans_start();
        $this->delete4($id);
        $this->delete3($id);
        $this->delete2($id);
        $this->delete1($id);
        return $this->db->trans_complete();
    }

    public function updateData() {
//        $this->load->model('User_Permission_model'); uder
//        $formName = 'pr';
//        $userName = $_SESSION['session_user_data']['userName'];
//        $savePermision = $this->User_Permission_model->save_permission($userName, $formName);

        $this->db->trans_start();
        $this->update1();
        $this->update2();
        $this->update3();
        $this->update4();
        return $this->db->trans_complete();
    }

    public function update1() {
        $this->id = $this->input->post('id');
        $state = $this->input->post('status');
        $id = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
        if (isset($close)) {
            $closed = 'true';
        } else {
            $closed = 'false';
        }

        $data = array(
            'serialNo' => $this->input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $status,
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
        );
        $where['id'] = $this->id;
        $this->db->update('pr_save1', $data, $where);
    }

    public function update2() {
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}

        $data2 = array(
//            'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $orderBy,
            'checked_by' => $chackedBy,
            'buyer' => $this->input->post('byer'),
            'expected' => $expectedDate,
            'due_date' => $dueDate,
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
//             'acc'=>  $this->input->post(''),
        );
        $where['id'] = $this->id;
        $this->db->update('pr_save2', $data2, $where);
    }

    public function update3() {

        $numRow = $this->input->post('rowCount');
        $prUp = '';
        for ($i = 0; $i <= $numRow; $i++) {
            $up = $this->input->post('up' . $i);
            if ($up == '') {
                $prUp = 'insert';
            } else {
                $prUp = 'update';
            }

            $item = $this->input->post('itemCode_se' . $i);
            $itemCode = substr($item, strrpos($item, ':') + 1);
            $item = $this->input->post('itemCode_se' . $i);
//            $query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;

            if (substr_count($item, ':') > 0) {
                $itemCode = substr($item, strrpos($item, ':') + 1);
            } else {
                $itemCode = $item;
            }
            if ($prUp == 'update') {
                if (!empty($item)) {
                    $data = array(
//                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => (float) $this->input->post('qty_txt' . $i),
                        '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                        '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                        '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        'item' => $item,
                    );
//                echo '<pre>'; echo '<pre>';exit('SDF');
                    $where['up'] = $up;
                    $where['id'] = $this->id;
                    $this->db->update('pr_save3', $data, $where);
                } else {
                    $this->db->delete('pr_save3', array('up' => $up));
                }
            } else {
                if (!empty($item)) {
                    $this->id = $this->input->post('id');
                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => (float) $this->input->post('qty_txt' . $i),
                        '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                        '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                        '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        'item' => $item,
                    );

                    $this->db->insert('pr_save3', $data);
                } else {
                    continue;
                }
            }
        }
    }

    public function update4() {
        $vat = $this->input->post('vat');
            $nbt = $this->input->post('nbt');
            if(empty($vat)){$vat=0;}
            if(empty($nbt)){$nbt=0;}

        $data4 = array(
            'serialNo' => $this->input->post('serialno'),
            'qty' => $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $vat,
            'cmb2' => $nbt,
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'footer_cmb' => $this->input->post('site'),
            'NBT_Tot' => $this->input->post('nbtTotal'),
        );
        $where['id'] = $this->id;
        $this->db->update('pr_save4', $data4, $where);
    }

    public function delete1($id) {
        $where['id'] = $id;
        $this->db->delete('pr_save1', $where);
    }

    public function delete2($id) {
        $where['id'] = $id;
        $this->db->delete('pr_save2', $where);
    }

    public function delete3($id) {
        $where['id'] = $id;
        $this->db->delete('pr_save3', $where);
    }

    public function delete4($id) {
        $where['id'] = $id;
        $this->db->delete('pr_save4', $where);
    }
     public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }

    public function save1() {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
        if (isset($close)) {
            $closed = 'true';
        } else {
            $closed = 'false';
        }
        //$this->serialNoNew = $this->GenarateSerialNo();
        //$this->serialNoNew = $this->serialNoNew[0]->max_id + 1;

        $this->serialNoNew =  $this->Form_serial_model->getRealSerialNumber("PR");

        $data1 = array(
            'serialNo' => $this->serialNoNew,
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $status,
            'username' => $_SESSION['session_user_data']['userName'],
            'datetime' => date('Y-m-d H:i:s'),
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
            'close' => $closed,
        );
        $this->db->insert('pr_save1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
    }

    public function save2() {
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}

        $data2 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $orderBy,
            'checked_by' => $chackedBy,
            'buyer' => $this->input->post('byer'),
            'expected' => $expectedDate,
            'due_date' => $dueDate,
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
        );
        $this->db->insert('pr_save2', $data2);
    }

    public function save3() {
//$t = $_POST; echo "<pre>"; print_r($t); exit();
        $poLoadPr = $this->input->post('loadPR');
        $pserial = $this->input->post('pr_serial');
//        exit($poLoadPr);
//        if (!empty($poLoadPr)) {
//            $numRow = $this->input->post('rowCount22');
//        } else {
            $numRow = $this->input->post('rowCount');
//        }

        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('itemCode_se' . $i);
            $item = $this->input->post('itemCode_se' . $i);
//            $query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;

            if (substr_count($item, ':') > 0) {
                $itemCode = substr($item, strrpos($item, ':') + 1);
            } else {
                $itemCode = $item;
            }

            $itemCode = substr($item, strrpos($item, ':') + 1);
//            echo '<pre>'; echo $itemCode;    exit();

            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    '0_item_code' => $itemCode,
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => (float) $this->input->post('qty_txt' . $i),
                    '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                    '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
//                '8_NBT_Rate'
//                '9_NBT_Amount'
//                '10_sub_tot2'
//                '11_tax_rate'
//                '12_tax_amo'
                    '13_class' => $this->input->post('class_se' . $i),
//                '14_tot_amo'
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
//                '17_job'
//                '18_other1'
//                '19_other2'
//                '20_other3'
//                '21_other4'
//                '22_date1'
//                '23_date2'
                    'item' => $item,
//                'pass_po_no'
//                'type'
//                'jobUp'
//                'jobQty'
                );

//                echo '<pre>'; echo '<pre>';exit('SDF');

                $this->db->insert('pr_save3', $data);
                 if (!empty($poLoadPr)) {
                        if ($poLoadPr == 'loadPRR') {//up
                            $data_po_pr = array(
                                'job_up' => $this->input->post('pr_up' . $i),
                                'pr_serial' => $pserial,
                                'pr_qty' => $this->input->post('qty_txt' . $i),
//                                'qty' => ((float) $this->input->post('qty_txt' . $i)),
                                'transferDate' => date('Y-m-d'),
                                'item' => $item,
                                'pr_id' => $this->serialNoNew,
                                'jobSer' => $this->input->post('job_serials' . $i),
                            );
                            $this->db->insert('job_load_pr', $data_po_pr);
                        }
                    }
            } else {
//                break;
                continue;
            }
        }
    }

    public function save4() {
        $poLoadPr = $this->input->post('loadPR');
            if (!empty($poLoadPr)) {
                $numRow = $this->input->post('rowCount_loadPR');
            } else {
                $numRow = $this->input->post('rowCount');
            }
            $vat = $this->input->post('vat');
            $nbt = $this->input->post('nbt');
            if(empty($vat)){$vat=0;}
            if(empty($nbt)){$nbt=0;}

        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'qty' => (float) $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $vat,
            'cmb2' => $nbt,
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
            'footer_cmb' => $this->input->post('site'),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
        );
        $this->db->insert('pr_save4', $data4);
    }

    public function GenarateSerialNo() {
        return $this->db->query("Select MAX(id) AS max_id from pr_save1")->result();
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT
  pr_save1.*,
  approvepr.`app`
FROM
  pr_save1
  LEFT JOIN `approvepr`
    ON approvepr.`serialNo` = pr_save1.`serialNo`
WHERE pr_save1.`id` = '$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM pr_save2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
        $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5,`6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8,`9_NBT_Amount` AS NBT_Amount_9 ,`10_sub_tot2` AS sub_tot2_10,`11_tax_rate` AS tax_rate_11, `12_tax_amo` AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit`AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18,`19_other2` AS other2_19 ,`20_other3` AS other3_20,`21_other4` AS other4_21, `22_date1` AS date1_22, `23_date2` AS date2_23 ,`item`, `pass_po_no`,`type`,`po_up`,`jobUp`,`jobQty`        FROM pr_save3 WHERE `id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
//          echo '<pre>';print_r($count);exit();
//          echo '<pre>';print_r($res);exit();
    }

    public function GetselectUpdateSave4($id) {
        return $this->db->query("SELECT * FROM pr_save4 WHERE `id`='$id'")->result();
    }

    public function loadItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT e1.`id`, e1.`subName`,e1.`subName2`,serialized FROM edititemlist1 e1
                            LEFT JOIN `fixass` fa ON fa.`id` = e1.`fixassID`
                            --  WHERE e1.`blacklisted` = '0' AND (ISNULL(e1.`fixassID`) OR fa.puinfo!='Used')
                             WHERE (ISNULL(e1.`fixassID`) OR fa.puinfo!='Used')
                            ORDER BY e1.`itemType`,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 0) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 1) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 2) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 3) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 4) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 5) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 6) ASC ");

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
                $arrSubItem[$i]['serialized'] = $query[$i]->serialized;
            }
        }
        $arrSubItem['rowCount'] = $count;
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();
        return $arrSubItem;
    }

    ////***This get all inactive and active items*****////
    public function loadAllItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT e1.`id`, e1.`subName`,e1.`subName2`,serialized,e1.`blacklisted` AS blacklisted FROM edititemlist1 e1
                             WHERE (ISNULL(e1.`fixassID`))
                            ORDER BY e1.`itemType`,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 0) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 1) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 2) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 3) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 4) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 5) ASC,
                            SUBSTRING_INDEX(e1.`subName2`, ':', 6) ASC ");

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
                $arrSubItem[$i]['serialized'] = $query[$i]->serialized;
                $arrSubItem[$i]['blacklisted'] = $query[$i]->blacklisted;
            }
        }
        $arrSubItem['rowCount'] = $count;
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();
        return $arrSubItem;
    }

    public function saveTermsPopup() {
        $terms = $this->input->post('terms');


        $data = array(
            'name' => $this->input->post('terms'),
        );

        $Result = $this->db->insert('drp_terms', $data);

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }

    public function saveOrderByPopup() {
        $orderBy = $this->input->post('orderBy');

        $exist = $this->db->query("SELECT `vehicle_no` FROM `drp_orderby` WHERE `name`='$orderBy'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {
            $data = array(
                'name' => $this->input->post('orderBy'),
            );

            $Result = $this->db->insert('drp_orderby', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }
// vehicle register add new function in job order(Estimate) change function by Udesh
    public function saveShipViaPopup_OLD() {
        $shipName = $this->input->post('shipVia');
        $exist = $this->db->query("SELECT `vehicle_no` FROM `drp_shipvia` WHERE `vehicle_no`='$shipName'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {

            // $data = array(
            //     'vehivle_no' => $this->input->post('shipVia'),
            // );

            // $Result = $this->db->insert('drp_shipvia', $data);

            $data = array(
                'vehicle_no' => $this->input->post('vehicle_no'),
                'make_model' => $this->input->post('make_model'),
                'engine_no' => $this->input->post('engine_no'),
                'chasis_no' => $this->input->post('chasis_no'),
                'vehicle_color' => $this->input->post('vehicle_color'),
                'year_of_manuf' => $this->input->post('year_of_manuf'),
                'cusName' => $this->input->post('cusName'),
            );

            $Result = $this->db->insert('drp_shipvia', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }


    public function saveShipViaPopup() {
        $shipName = $this->input->post('shipVia');
        $exist = $this->db->query("SELECT `name` FROM `drp_shipvia` WHERE `name`='$shipName'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {
            $data = array(
                'name' => $this->input->post('shipVia'),
            );
            $Result = $this->db->insert('drp_shipvia', $data);
            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }


    public function saveByearPopup_old() {
        $name = $this->input->post('txByer');
        $initials = $this->input->post('txtByerInitials');
        $type = $this->input->post('txtByerType');

        $exist = $this->db->select('cusName')->from('cusref')->where('name',$name)->get();
        $count = $exist->num_rows();

        $exist = $this->db->select('cusInitial')->from('cusref')->where('cusInitial',$initials)->get();
        $count2 = $exist->num_rows();

        if ($count > 0 || $count2 > 0) {
            echo 'exist';
        } else {
            $data = array(
                'cusName' => $name,
                'cusInitial' => $initials,
                'cusType' => $type,
            );

            $Result = $this->db->insert('cusref', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }

    public function saveByearPopup() {
        $name = $this->input->post('txByer');
        $exist = $this->db->query("SELECT `cusName` FROM `cusref` WHERE `cusName`='$name'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {
            $data = array(
                'cusName' => $this->input->post('txByer'),
                'cusInitial' => $this->input->post('txByer'),
                'cusCode' => $this->input->post('cdByer'),
            );

            $Result = $this->db->insert('cusref', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }

    public function saveCheakByPopup() {
        $name = $this->input->post('txtCheckBy');
        $exist = $this->db->query("SELECT `name` FROM `drp_checkby` WHERE `name`='$name'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {
            $data = array(
                'name' => $this->input->post('txtCheckBy'),
            );

            $Result = $this->db->insert('drp_checkby', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }

    public function saveJobNoPopup() {
        $jbno = $this->input->post('jobno');
        $exist = $this->db->query("SELECT jobNo FROM joblist WHERE `jobNo`='$jbno'");
        $count = $exist->num_rows();
//          echo '<pre>';echo $count;exit();
        if ($count > 0) {
            echo 'exist';
        } else {
            $data = array(
                'jobNo' => $this->input->post('jobno'),
                'Customer' => $this->input->post('customer'),
                'site_name' => $this->input->post('site'),
                'statDate' => $this->input->post('startDT'),
                'endDate' => $this->input->post('endDT'),
                'details' => $this->input->post('details'),
            );

            $Result = $this->db->insert('joblist', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }

    public function saveSitePopup() {
        $siteName = $this->input->post('sitename');
        $exist = $this->db->query("SELECT `siteName` FROM `site` WHERE `siteName`='$siteName'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {
            $data = array(
                'siteName' => $this->input->post('sitename'),
                'sub' => 'N',
                'realSiteName' => $this->input->post('sitename'),
                'phone' => $this->input->post('telophone'),
                'address' => $this->input->post('siteadd'),
            );

            $Result = $this->db->insert('site', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }

    public function saveClassPopup() {
        $maxId = $this->db->query("SELECT MAX(`classNo`)+1 AS id  FROM `classlist` ORDER BY `classNo`")->result();
//         echo json_encode($maxId);

        $clzName = $this->input->post('classname');
        $res = $this->db->query("SELECT `className` FROM `classlist` WHERE `className`='$clzName'");
        $rowCount = $res->num_rows();
        if ($rowCount > 0) {
            echo 'exist';
        } else {
            $data = array(
                'classNo' => $maxId[0]->id,
                'className' => $this->input->post('classname'),
//            'class_des' => $this->input->post('desc'),
            );
//        return $this->db->insert('class_list', $data);

            $Result = $this->db->insert('classlist', $data);

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }

    public function savetaxCodePopup() {
        $rate = $this->input->post('txtrate');
//        $exist = $this->db->query("SELECT `rate` FROM `taxcodelist` WHERE `rate`='$rate'");
//        $count = $exist->num_rows();
//        if ($count > 0) {
//            echo 'exist';
//        } else {
        $data = array(
            'taxCode' => $this->input->post('txCode'),
            'rate' => $this->input->post('txtrate'),
            'description' => $this->input->post('taxDesc'),
        );

        $Result = $this->db->insert('taxcodelist', $data);

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
//        }
    }

//        public function saveVenderPopup() {
//         $data=array(
//            'venderName'=>  $this->input->post('Venname'),
//            'companyName'=>  $this->input->post('companyName'),
//            'gender'=>  $this->input->post('gender'),
//            'phone'=>  $this->input->post('phone'),
//            'contact'=>  $this->input->post('contact'),
//            'fax'=>  $this->input->post('fax'),
//            'email'=>  $this->input->post('email'),
//            'address'=>  $this->input->post('address'),
//            'cc'=>  $this->input->post('code'),
//        );
//
//        $Result = $this->db->insert('customerlist1', $data);
//
//        if (!empty($Result)) {
//            echo 'TRUE';
//        } else {
//            echo 'FALSE';
//        }
//    }
    public function saveVenderPopup() {
        $id = 0;
        $this->db->trans_start();
        $data = array(
            'venderName' => $this->input->post('cus'),
            'companyName' => $this->input->post('companyName'),
//            'gender' => $this->input->post('gender'),
            'phone' => $this->input->post('phone'),
            'contact' => $this->input->post('contact'),
            'fax' => $this->input->post('fax'),
            'email' => $this->input->post('email'),
            'address' => $this->input->post('address'),
            'cc' => $this->input->post('code'),
        );
        $this->db->insert('customerlist1', $data);
        $id = $this->db->insert_id();

        $cditLim = $this->input->post('creadit_lim');
        $crdNull = '';
        if ($cditLim == '') {
            $crdNull = '0';
        } else {
            $crdNull = $cditLim;
        }

        $data2 = array(
            'vendernum' => $id,
            'terms' => $this->input->post('terms'),
            'carancy' => $this->input->post('currency'),
            'creditLimit' => $crdNull,
//            'rep' => $this->input->post('ref'),
        );
        $this->db->insert('customerlist2', $data2);



        $data3 = array(
            'vendernum' => $id,
            'fild1' => $this->input->post('vatNo'),
            'fild2' => $this->input->post('satNo'),
//            'CreditLimit' => $crdNull,
        );
        $this->db->insert('customerlist3', $data3);

        $Result = $this->db->trans_complete();

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }

    public function getVenderOtherDetails() {
        $currncy = $this->input->post('currncy');
//        echo $currncy ;
//                exit();
        $usr = $this->input->post('user');
        $userDetails = array();
//        $vender = $this->db->query("SELECT * FROM customerlist1 WHERE cusName ='$usr'")->result();
        $venDetails = $this->db->query("SELECT `carancy`,c1.`contact`, crr.`rate` AS rate,c1.`address` AS address,c1.shippedFrom AS shipAddress,c2.`terms` AS terms,t.`S_NetDue` AS due
                                                                                FROM `customerlist1` c1
                                                                                INNER JOIN `customerlist2` c2 ON c1.`vendernum`=c2.`vendernum`
                                                                                LEFT JOIN  `termslist` t ON c2.`terms`=t.`terms`
                                                                                LEFT JOIN curancyedit crr ON c2.`carancy` =crr.`curanSymble`
                                                                                WHERE c1.`venderName`  = '$usr'")->result();

        $userDetails[0] = $venDetails;
//        $userDetails[1] = $currency;
//        $userDetails[2]=$rate;
        echo json_encode($userDetails);
    }

    public function getSelectedCurrencyToRate() {
        $curr = $this->input->post('currency');
        $rate = $this->db->query("SELECT `rate` FROM `curancyedit` WHERE `curanSymble`='$curr'")->result();
        echo json_encode($rate);
    }

    function GetTermsTodue() {
        $termsText = $this->input->post('termsText');
        $dueDate = $this->db->query("SELECT `S_NetDue` FROM `termslist` WHERE `terms`='$termsText'")->result();
        echo json_encode($dueDate);
    }

    public function getHeaderData() {
        $query = $this->db->query("SELECT * FROM company LIMIT 1");
        return $query->result();
    }

    public function getJobOrderList_Multi() {
        // return $this->db->query("SELECT `joborder1`.`serialNo`,joborder1.`id`,joborder1.`cusName` ,joborder4.`totalAmount4` FROM joborder1,joborder4 WHERE joborder4.`id`=joborder1.`id` ;")->result();
        //         return $query->result();

        $cus = $this->input->post("user");
        $cus = $this->db->escape($cus);
        return $this->db->query("SELECT
                                    tbl.`cusName`,
                                    tbl.`serialNo`,
                                    SUM(`inqQty`) - SUM(`transQty`) AS 'balance',
                                    `gride_totold`  AS 'totalAmount4', -- MHP 2021/09/30
                                    -- (`gride_totold` - SUM(`gride_tot`))  AS 'totalamount',
                                    `cusName`,
                                    `id`
                                FROM (
                                    SELECT
                                        jo3.serialNo,
                                        jo3.`2_qty` AS 'inqQty',
                                        SUM(COALESCE((load_jo.`qty`), 0)) AS 'transQty',
                                        jo3.`up`,
                                        jo3.`item`,
                                        jo4.totalAmount4 AS 'totalamount',
                                        jo1.`cusName` ,
                                        jo1.`id` AS 'id',
                                        SUM(COALESCE((load_jo.`amount`), 0)) AS 'gride_tot',
                                        jo4.totalAmount4 AS 'gride_totold',
                                        (SELECT form FROM loaded_job_orders WHERE joborder_up = jo3.up LIMIT 1) AS form
                                    FROM `joborder3` jo3
                                    INNER JOIN `joborder4` jo4 ON jo4.id = jo3.id
                                    INNER JOIN `joborder1` jo1 ON jo1.id = jo3.id
                                    -- AND jo1.cusName= $cus
                                    LEFT JOIN loaded_job_orders load_jo ON  load_jo.joborder_up = jo3.up -- AND load_jo.joborder_serial = jo3.serialNo
                                -- 	WHERE load_jo.form = 'estimate'
                                    -- 	GROUP BY jo3.up
                                    GROUP BY load_jo.form , jo3.up
                                ) AS tbl
                                WHERE
                                    tbl.form = 'pi'
                                    OR tbl.form IS NULL
                                GROUP BY tbl.serialNo
                                HAVING `balance` > 0
                                ORDER BY tbl.serialNo")->result();


    }

    public function getHome_curancy() {
        return $this->db->query("SELECT curanSymble,rate FROM curancyedit WHERE homecurancy='yes' ")->result();
    }

    public function getJobOrders_Rows($arrSerialNo) {
        $pR3Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
                // $result = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type` FROM `joborder3` WHERE `serialNo`='$serial'")->result();
                $result = $this->db->query("SELECT
                                                `up`, joborder3.`id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type`
                                                ,edititemlist1.percost
                                            FROM `joborder3`
                                            JOIN edititemlist1 ON edititemlist1.subName2 = joborder3.item
                                            WHERE `serialNo`='$serial'")->result(); // MHP (2021/09/17 Ja000021 )
                array_push($pR3Data, $result);
            }
        }
        return $pR3Data;
    }
    public function getJoborderID($arrSerialNo) {
//        $i =0;
        $pR3Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
                $result = $this->db->query("SELECT id FROM joborder1 WHERE serialNo = '$serial'")->result();
                array_push($pR3Data, $result);
            }
//            $i++;
        }
        return $pR3Data;
    }

    public function GetselectUpdateSave3New($id) {
        $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5,`6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8,`9_NBT_Amount` AS NBT_Amount_9 ,`10_sub_tot2` AS sub_tot2_10,`11_tax_rate` AS tax_rate_11, `12_tax_amo` AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit`AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18,`19_other2` AS other2_19 ,`20_other3` AS other3_20,`21_other4` AS other4_21, `22_date1` AS date1_22, `23_date2` AS date2_23 ,`item`, `pass_po_no`,`type`,`po_up`,`jobUp`,`jobQty` FROM pr_save3 WHERE `id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();
        foreach ($q as $row) {
          $q->on_hand = self::get_onhand($q->item);
        }
        return $q;
    }

    public function getVenData($user){
        $user	=	$this->db->escape($user);

        $res	=	$this->db->query("SELECT * FROM customerlist1 WHERE venderName=$user")->result();

        if(count($res)<1){
            $res	=	$this->db->query("SELECT * FROM vender1 WHERE cusName=$user")->result();
        }

        return $res;
    }

    public function get_all_shipvia(){
        return $this->db->select("*")->from("drp_shipvia")->get()->result();
    }

     public function get_all_customers(){
        return $this->db->select("*")->from("vender1")->where("blacklisted",'0')->get()->result();
    }





    public function insert_shipvia_new(){
        try{
            $this->db->trans_start();
            $data = array(
                'name' => $this->input->post('shipVia')
            );

            $this->db->insert('drp_shipvia', $data);
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            return $e->getMessage();
        }
    }

    public function update_shipvia_new(){
        try{
            $this->db->trans_start();
            $id=$this->input->post('id');
            $data = array(
                'name' => $this->input->post('shipVia')
            );
            $this->db->where("ID",$id);
            $this->db->update('drp_shipvia', $data);
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            return $e->getMessage();
        }
    }
    public function remove_shipvia_new(){

        try{
            $this->db->trans_start();
            $id=$this->input->post('id');
            $where['ID'] = $id;
            $this->db->delete('drp_shipvia', $where);
            return $this->db->trans_complete();
          } catch (Exception $exc) {
            //   return $exc->getMessage();
            if ($exc->getCode() == 500) {
                $this->session->set_flashdata("error_msg", "This is already use for another master / transaction.Please delete main master / transaction first");
                redirect(base_url('Ship_via_con'));
                //   return $exc->getCode();
            } else {
              return FALSE;
            }
        }
    }






    public function insert_shipvia(){
        try{
            $this->db->trans_start();
            $data = array(
                'vehicle_no' => $this->input->post('vehicle_no'),
                'make_model' => $this->input->post('make_model'),
                'engine_no' => $this->input->post('engine_no'),
                'chasis_no' => $this->input->post('chasis_no'),
                'vehicle_color' => $this->input->post('vehicle_color'),
                'year_of_manuf' => $this->input->post('year_of_manuf'),
                'cusName' => $this->input->post('cus_name'),
            );

            $this->db->insert('drp_shipvia', $data);
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            return $e->getMessage();
        }
    }

    public function update_shipvia(){
        $id=$this->input->post('id');
        $data = array(
            'vehicle_no' => $this->input->post('vehicle_no'),
            'make_model' => $this->input->post('make_model'),
            'engine_no' => $this->input->post('engine_no'),
            'chasis_no' => $this->input->post('chasis_no'),
            'vehicle_color' => $this->input->post('vehicle_color'),
            'year_of_manuf' => $this->input->post('year_of_manuf'),
            'cusName' => $this->input->post('cus_name'),
        );
        $this->db->where("ID",$id);
        return $this->db->update('drp_shipvia', $data);
    }

    public function GetselectUpdate($id){
        return $this->db->select("*")->from("drp_shipvia")->where("id",$id)->get()->result();
    }
    public function remove_shipvia(){

        try {
            $id=$this->input->post('id');
            $where['ID'] = $id;

            $this->db->delete('drp_shipvia', $where);
          } catch (Exception $exc) {
            if ($exc->getCode() == 500) {
                $this->session->set_flashdata("error_msg", "This is already use for another master / transaction.Please delete main master / transaction first");
                redirect(base_url('Vehicle_reg_con'));
            //   return $exc->getCode();
            } else {
              return FALSE;
            }
            // $id=$this->input->post('id');
            // $this->db->where("ID",$id);
            // return $this->db->delete('drp_shipvia');
        }
    }

    // 2023/03/17 - Ja000752 - Budget Request Loading
    public function checkAccountType ($accountName){
        $accountData = $this->db->query("SELECT accountType FROM chartaccount WHERE subName2 = '$accountName' ")->result();
        return $accountData;
    }

}
