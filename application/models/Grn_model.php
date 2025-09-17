<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : 2015-11-27  Main_test
 */

class Grn_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $auditID = 0;
    public $auditAdd = 0;
    public $subItemName;
    public $id = 0;
    public $maxid = 0;
    public $serialNoNew;

    public function __construct() {
        parent::__construct();
        $this->load->model("Form_serial_model");
    }
       public function getSerialNoNew()
    {
        return $this->serialNoNew;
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

    public function get_loading_data($serial){
        return $this->db->where('grnID',$serial)->get('po_transfer')->result();
    }
    public function loadClass() {
        $query = $this->db->query("SELECT className FROM classlist ORDER BY className");
        return $query->result();
    }

    public function loadVender() {
        return $this->db->query("SELECT venderName FROM customerlist1 WHERE venderName!='ItemTransfer' AND venderName!='StockAdjustment' ORDER BY venderName")->result();
    }
public function get_newID(){
        $account=$this->input->post('account_name');
      //  exit($account);
        $res=  $this->db->query("SELECT ca.`subName`,ca.`id`,ca.`subName2`,ca.`startingIdx`,ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountName`= '$account' AND ca.`accountType`='Account Payable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC ")->result();
        
        $sql = $this->db->query("SELECT MAX(`num`) as `num`  FROM form_serial WHERE form='GRN'")->result();
        $data = array(
            'res'=>$res[0]->startingIdx,
            'sql'=>$sql[0]->num
        );

        echo json_encode($data);
    }
    public function loadGRNAll() {
//        return $this->db->query("SELECT * FROM grnsave1 ORDER BY id")->result();
        return $this->db->query("SELECT
                                    `grnsave1`.`serialNo`
                                    ,`grnsave1`.`id`
                                    , `grnsave1`.`cusName`
                                    , `grnsave1`.`date`
                                    , `grnsave4`.`totalAmount4`
                                    FROM
                                    `grnsave4`
                                    INNER JOIN `grnsave1` 
                                        ON (`grnsave4`.`id` = `grnsave1`.`id`)
                                        WHERE grnsave1.itemReceipt!=1 OR ISNULL(grnsave1.itemReceipt)")->result();
    }

    public function loadGRNAll2() {
//        return $this->db->query("SELECT * FROM grnsave1 ORDER BY id")->result();
        return $this->db->query("SELECT
                                    `grnsave1`.`serialNo`
                                    ,`grnsave1`.`id`
                                    , `grnsave1`.`cusName`
                                    , `grnsave1`.`date`
                                    , `grnsave4`.`totalAmount4`
                                    FROM
                                    `grnsave4`
                                    INNER JOIN `grnsave1` 
                                        ON (`grnsave4`.`id` = `grnsave1`.`id`)
                                        WHERE grnsave1.itemReceipt=1")->result();
    }

    public function loadSite() {
        return $this->db->query("SELECT siteName FROM site ORDER BY siteName")->result();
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
        return $this->db->query("SELECT name FROM drp_orderby ")->result();
    }

    public function loadShipVia() {
        return $this->db->query("SELECT name FROM drp_shipvia ")->result();
    }

    public function loadTerms() {
        return $this->db->query("SELECT name FROM drp_terms ")->result();
    }

    public function loadCheakBy() {
        return $this->db->query("SELECT name FROM drp_checkby ")->result();
    }

    public function loadByer() {
        return $this->db->query("SELECT name FROM drp_buyer ")->result();
    }

    public function getDataTblOtherDetails() {
        $sbName2 = $this->input->post('cmbSelectVal');
        $result = $this->db->query("Select * From edititemlist1 Where subName2='$sbName2'")->result();
        echo json_encode($result);
    }

    public function insertData() {

        $this->db->trans_start();
        $this->save1();
        $this->save2();
        $this->save3();
        $this->save4();

        // $this->deleteLoadedPO($this->input->post('serialno'),$_SESSION['session_user_data']['userName']); // 2022/08/08 - Ja000599
        
        if ($this->input->post("poid") != "") {
            $this->updatePOid();
        }

//        $this->save_percheseBycustomer();
//        $this->save_perchesebyitem();
//        $this->save_perchesebyclass();
//        $this->
        return $this->db->trans_complete();
    }

    public function updateData() {

        $this->db->trans_start();

        //if(count($validate)>0){
        $this->update1();
        $this->update2();
        $this->update3();
        $this->update4();
        //}
//        $this->update_percheseBycustomer();
//        $this->update_perchesebyitem();
//        $this->update_perchesebyclass();
        return $this->db->trans_complete();
    }

    public function update1() {
        $this->id = $this->input->post('id');
        $state = $this->input->post('status');
        $id = $this->input->post('status');
//        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
//        if (isset($close)) {
//            $closed = 'true';
//        } else {
//            $closed = 'false';
//        }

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
			'purchase' => $this->input->post('Purchase'),
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
        );
        $this->upAudit1();
        $where['id'] = $this->id;
        $this->db->update('grnsave1', $data, $where);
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
            'acc' => $this->input->post('cmbAccount'),
        );
        $where['id'] = $this->id;
        $this->db->update('grnsave2', $data2, $where);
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

//            echo '<pre>'; echo $itemCode;    exit();   


            if ($prUp == 'update') {

//                exit('sdfsdfsdfsd');
                if (!empty($item)) {
                    $trup = $up;
                    $itemdata = $this->db->query("SELECT grnsave3.`item`,grnsave3.`4_amount` AS amount FROM grnsave3 WHERE grnsave3.`up`=$up")->result();
                    $up1 = 0;
                    if ($itemdata[0]->amount != (float) str_replace(',', '', $this->input->post('totAmout_td' . $i))) {
                        $up1 = 1;
                        $this->auditAdd = 1;
                    }
                    $up2 = 0;
                    if ($itemdata[0]->item != $item) {
                        $up2 = 1;
                        $this->auditAdd = 1;
                    }
                    $up3 = 0;
                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $item,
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
//                echo '<pre>'; 
//                print_r($data);
//                exit('SDF');  

                    $where['up'] = $up;
                    $this->db->update('grnsave3', $data, $where);

                    $item2 = $this->db->escape($item);
                    $amount = (float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
                    $account = $this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                    if (isset($account[0])) {
                        
                    } else {
                        $account[0]->inventyAccount = "";
                    }
                    $this->upAudit2($trup, $account[0]->inventyAccount, $amount, $item, $up1, $up2, $up3);
                } else {
                    $where = null;
                    // $this->delSerial($up,$i);
                    $where  =   null;
                    $where['up'] = $up;
                    $this->db->delete('grnsave3', $where);
                    $this->upAudit3($up, "", "", "", "", "", "");
                }
            } else {
                if (!empty($item)) {
                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $item,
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
                        'type' => $this->input->post('itm_type_txt' . $i),
                            //                'pass_po_no'
                            //                'type'
                            //                'jobUp'
                            //                'jobQty'
                    );
//                echo '<pre>'; echo '<pre>';exit('SDF');  
                    $this->db->insert('grnsave3', $data);
                    $trup = $this->db->insert_id();
                    // $this->saveSerial($trup,$i);
                    $item2 = $this->db->escape($item);
                    $amount = (float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
                    $account = $this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                    if (isset($account[0])) {
                        
                    } else {
                        $account[0]->inventyAccount = "";
                    }
                    $this->upAudit2($trup, $account[0]->inventyAccount, $amount, $item, 0, 1, 0);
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
//            'id' => $this->id,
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

            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),

            'footer_cmb' => $this->input->post('site'),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => $this->input->post('nbtTotal'),
            'ship_no' => $this->input->post('ship_no'),
        );
        $updata = array(
            'isUsedGRN'=>'1'
        );

        $this->db->where('id',$this->input->post('ship_id'))->update('ship_nums',$updata);

        $where['id'] = $this->id;
        $this->db->update('grnsave4', $data4, $where);
        $this->finalizeAudit();
    }

    public function update_percheseBycustomer() {
        $data4 = array(
//            'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
            'venderName' => $this->input->post('qty'),
            'date' => $this->input->post('date'),
            'amount1' => $this->input->post('totAmount'),
            'nbt' => $this->input->post('txtNbt'),
            'vat' => $this->input->post('txtVat'),
            'totammount' => $this->input->post('txtTot'),
            'stock' => 'GRN',
        );
        $where['id'] = $this->id;
        $this->db->update('purchesebycus', $data4, $where);
    }

    public function update_perchesebyitem() {
        $numRow = $this->input->post('rowCount');
        $GrnUp = '';
        for ($i = 0; $i <= $numRow; $i++) {
            $up = $this->input->post('up' . $i);
            if ($up == '') {
                $GrnUp = 'insert';
            } else {
                $GrnUp = 'update';
            }

            $item = $this->input->post('itemCode_se' . $i);
            $itemCode = substr($item, strrpos($item, ':') + 1);
//            echo '<pre>'; echo $itemCode;    exit();   

            if ($GrnUp == 'update') {
                if (!empty($item)) {
                    $data4 = array(
                        'id' => $this->id,
                        'code' => $itemCode,
                        'description' => $this->input->post('desc_td' . $i),
                        'venderName' => $this->input->post('venName'),
                        'date' => $this->input->post('date'),
                        'invoiceNo' => $this->input->post('serialno'),
                        'qty' => (float) $this->input->post('qty_txt' . $i),
                        'rate' => $this->input->post('rate_txt' . $i),
                        'amount2' => $this->input->post('amount_txt' . $i),
                        'stock' => 'GRN',
                    );
                    $where['up'] = $up;
                    $this->db->update('purchesebyitem', $data4, $where);
                } else {
                    continue;
                }
            } else {
                if (!empty($item)) {
                    $data4 = array(
                        'id' => $this->id,
                        'code' => $itemCode,
                        'description' => $this->input->post('desc_td' . $j),
                        'venderName' => $this->input->post('venName'),
                        'date' => $this->input->post('date'),
                        'invoiceNo' => $this->input->post('serialno'),
                        'qty' => (float) $this->input->post('qty_txt' . $j),
                        'rate' => $this->input->post('rate_txt' . $j),
                        'amount2' => $this->input->post('amount_txt' . $j),
                        'stock' => 'GRN',
                    );
                    $this->db->insert('purchesebyitem', $data4);
                } else {
                    continue;
                }
            }
        }
    }

    public function update_perchesebyclass() {

        $numRow = $this->input->post('rowCount');
        $GrnUp = '';
        for ($i = 0; $i <= $numRow; $i++) {
            $up = $this->input->post('up' . $i);
            if ($up == '') {
                $GrnUp = 'insert';
            } else {
                $GrnUp = 'update';
            }

            $item = $this->input->post('itemCode_se' . $i);
            $itemCode = substr($item, strrpos($item, ':') + 1);
//            echo '<pre>'; echo $itemCode;    exit();   

            if ($GrnUp == 'update') {
                if (!empty($item)) {
                    $data4 = array(
//                        'id' => $this->id,
                        'className' => $this->input->post('class_se' . $i),
                        'description' => $this->input->post('desc_td' . $i),
                        'vandorName' => $this->input->post('venName'),
                        'date' => $this->input->post('date'),
                        'invoiceNo' => $this->input->post('serialno'),
                        'qty' => (float) $this->input->post('qty_txt' . $i),
                        'rate' => $this->input->post('rate_txt' . $i),
                        'amount2' => $this->input->post('amount_txt' . $i),
                        'stock' => 'GRN',
                    );
                    $where['id'] = $this->id;
                    $this->db->update('purchesebyclass', $data4, $where);
                } else {
                    continue;
                }
            } else {
                if (!empty($item)) {
                    $data4 = array(
                        'id' => $this->id,
                        'className' => $this->input->post('class_se' . $i),
                        'description' => $this->input->post('desc_td' . $i),
                        'vandorName' => $this->input->post('venName'),
                        'date' => $this->input->post('date'),
                        'invoiceNo' => $this->input->post('serialno'),
                        'qty' => (float) $this->input->post('qty_txt' . $i),
                        'rate' => $this->input->post('rate_txt' . $i),
                        'amount2' => $this->input->post('amount_txt' . $i),
                        'stock' => 'GRN',
                    );
                    $this->db->insert('purchesebyclass', $data4);
                } else {
                    continue;
                }
            }
        }
    }

    public function save1() {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $AccountI="";

        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }


        $itemRec = "0";
        if ($this->router->fetch_class() == "Item_receipt") {
            $itemRec = "1";
            $this->serialNoNew = $this->Form_serial_model->getRealSerialNumber("Item Receipt");     
        }else{
            $this->serialNoNew = $this->Form_serial_model->getRealSerialNumber("GRN");
        }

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
            'itemReceipt' => $itemRec,
        );

        $this->db->insert('grnsave1', $data1);
      
        $this->lastInsertID_ = $this->db->insert_id();
          if($itemRec=="1"){
            $this->db->query("INSERT INTO appgrn(serialNo,app,grnID,appBy) VALUES ('" . $this->serialNoNew . "','T','" . $this->serialNoNew . "','" . $_SESSION['session_user_data']['userName'] . "')");

        }
        $this->saveAudit1();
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
        $where['trserial'] = $id;
        $data = array(
            'state' => 'Prior',
        );
        $this->db->update("audit_trail_header", $data, $where);
        $this->db->update("audit_trail_mid", $data, $where);

        $data1 = array(
            'trserial' => $id,
            'name' => $this->input->post('venName'),
            'credit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRN',
            'account' => $this->input->post('cmbAccount'),
            'up2' => 1
        );

        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function saveAudit1() {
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
            'credit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRN',
            'account' => $this->input->post('cmbAccount'),
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function saveAudit2($trup, $account, $amount, $item) {
        $data1 = array(
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRN',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID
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
            'audit_type' => 'GRN',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID,
            'up1' => $up1,
            'up2' => $up2,
            'up3' => $up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function upAudit1() {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }

        $serialNo = $this->db->escape($this->input->post('serialno'));
        $itemData = $this->db->query("SELECT grnsave1.cusName,grnsave4.totalAmount4 FROM grnsave1 INNER JOIN grnsave4 ON grnsave4.id=grnsave1.id WHERE grnsave1.serialNo=$serialNo ")->result();
        $up1 = 0;
        if ($itemData[0]->totalAmount4 != (float) str_replace(',', '', $this->input->post('txtTot'))) {
            $up1 = 1;
            $this->auditAdd = 1;
        }

        if ($itemData[0]->cusName != $this->input->post('venName')) {
            $this->auditAdd = 1;
            $up2 = 1;
        }

        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'credit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRN',
            'account' => $this->input->post('cmbAccount'),
            'up1' => $up1 = 1,
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }

    public function upAudit2($trup, $account, $amount, $item, $up1, $up2, $up3) {
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRN',
            'trup' => $trup,
            'account' => $account,
            'audit_id' => $this->auditID,
            'up1' => $up1,
            'up2' => $up2,
            'up3' => $up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
    }

    public function save2() {
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
       // $accountTyp = $this->input->post('cmbAccount');
        $AccountI="";
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');

        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        
        // ******* function to check the Account ********
        if($accountTyp==""){
           $AccountI = 'Account Payable';
        }else{
            $AccountI = $accountTyp;
        }

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}

        $byer = $this->input->post('byer');

        if (empty($byer)) {
            $byer = NULL;
        }

        $data2 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $orderBy,
            'checked_by' => $chackedBy,
            'buyer' => $byer,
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
            'acc' => $AccountI,
            'poid' => $this->input->post('poid'),
        );

        $this->db->insert('grnsave2', $data2);
    }

    public function save3() {
        $poLoadGRN = $this->input->post('loadPR');
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        if (!empty($poLoadGRN)) {
            $numRow = $this->input->post('rowCount_loadGRN');
        } else {
            $numRow = $this->input->post('rowCount');
        }

        $numRow = $this->input->post('rowCount');

        $item = $this->input->post('itemCode_se0');

        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('itemCode_se' . $i);

            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    '0_item_code' => $item,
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
                    'type' => $this->input->post('itm_type_txt' . $i),
                    'pass_trns_no'=>0
                );

                $this->db->insert('grnsave3', $data);
                $trup = $this->db->insert_id();

                
                if (!empty($poLoadGRN)) {
                    if ($poLoadGRN == 'loadGRN') {//up
                        $data_po_pr = array(
                            'grn_rtnID' => $this->input->post('pr_id' . $i),
                            'grnID' => $this->input->post('grnID' . $i),
                            'grnup' => $this->input->post('grnUp' . $i),
                            'qty' => (float) $this->input->post('qty_txt' . $i),
                            'transferDate' => date('Y-m-d'),
                            'item' => $item,
                            'grn_rtnID' => $this->serialNoNew,
                        );
                        $this->db->insert('grn_to_grn_rtn', $data_po_pr);
                    }
                }

                

                // $this->saveSerial($trup,$i);
                $item2 = $this->db->escape($item);
                $amount = (float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
                $account = $this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                if (isset($account[0])) {
                    
                } else {
                    $account[0]->inventyAccount = "";
                }
                $this->saveAudit2($trup, $account[0]->inventyAccount, $amount, $item);
            } else {
//                break;
                continue;
            }
        }
    }

    public function saveSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);
        $date           =   $this->input->post('date');

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->save_serial_in($itemName,$serialList,$serialSite,$up,"GRN",$date,$this->serialNoNew);

    }

    public function delSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->del_serial_in($itemName,$serialList,$serialSite,$up,"GRN");


    }

    public function save4() {
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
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

            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),

            'footer_cmb' => $this->input->post('site'),
            'NBT_Tot' => $this->input->post('nbtTotal'),
            'ship_no' => $this->input->post('ship_no'),
        );
        $updata = array(
            'isUsedGRN'=>'1'
        );

        $this->db->where('id',$this->input->post('ship_id'))->update('ship_nums',$updata);
        
        $this->db->insert('grnsave4', $data4);
    }

    public function save_percheseBycustomer() {
        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
            'venderName' => $this->input->post('qty'),
            'date' => $this->input->post('date'),
            'amount1' => $this->input->post('totAmount'),
            'nbt' => $this->input->post('txtNbt'),
            'vat' => $this->input->post('txtVat'),
            'totammount' => $this->input->post('txtTot'),
            'stock' => 'GRN',
        );
        $this->db->insert('purchesebycus', $data4);
    }

    public function save_perchesebyitem() {
        $numRow = $this->input->post('rowCount');
        for ($j = 0; $j < $numRow; $j++) {
            $item = $this->input->post('itemCode_se' . $j);
            $itemCode = substr($item, strrpos($item, ':') + 1);
            $description = $this->input->post('desc_td' . $j);
//             echo '<pre>'; echo $description ;exit('SDF');         
//             echo '<pre>'; echo $description ;     
            $data4 = array(
                'id' => $this->lastInsertID_,
                'code' => $itemCode,
//            'description' => $this->input->post('desc_td0'),
                'description' => $this->input->post('desc_td' . $j),
                'venderName' => $this->input->post('venName'),
                'date' => $this->input->post('date'),
                'invoiceNo' => $this->input->post('serialno'),
                'qty' => (float) $this->input->post('qty_txt' . $j),
                'rate' => $this->input->post('rate_txt' . $j),
                'amount2' => $this->input->post('amount_txt' . $j),
                'stock' => 'GRN',
            );
            $this->db->insert('purchesebyitem', $data4);
        }
    }

    public function save_perchesebyclass() {
        $numRow = $this->input->post('rowCount');
        for ($j = 0; $j < $numRow; $j++) {

            $data4 = array(
                'id' => $this->lastInsertID_,
                'className' => $this->input->post('class_se' . $j),
                'description' => $this->input->post('desc_td' . $j),
                'vandorName' => $this->input->post('venName'),
                'date' => $this->input->post('date'),
                'invoiceNo' => $this->input->post('serialno'),
                'qty' => (float) $this->input->post('qty_txt' . $j),
                'rate' => $this->input->post('rate_txt' . $j),
                'amount2' => $this->input->post('amount_txt' . $j),
                'stock' => 'GRN',
            );
            $this->db->insert('purchesebyclass', $data4);
        }
    }

    public function GenarateSerialNo() {
        return $this->db->query("Select MAX(id) AS max_id from grnsave1")->result();
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT * FROM grnsave1 WHERE `id`='$id'")->result();
    }
    public function GetselectAccountList($id) {
        return $this->db->query("SELECT * FROM grnsave2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM grnsave2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
        $res = $this->db->query("SELECT `up`,`id`,`serialNo`,`0_item_code`AS item_code_0,`1_des`AS des_1, `2_qty`AS qty_2, `3_rate` AS rate_3,`4_amount` AS amount_4,`5_dis_rate` AS dis_rate_5,`6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8,`9_NBT_Amount` AS NBT_Amount_9 ,`10_sub_tot2` AS sub_tot2_10,`11_tax_rate` AS tax_rate_11, `12_tax_amo` AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit`AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18,`19_other2` AS other2_19 ,`20_other3` AS other3_20,`21_other4` AS other4_21, `22_date1` AS date1_22, `23_date2` AS date2_23 ,`item`, `pass_po_no`,`type`,`po_up`        FROM grnsave3 WHERE `id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();
        /*
        foreach ($res as $row){

        }
        */
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
    }

    public function GetselectUpdateSave3_onlhand($id) {
        $res = $this->db->query("SELECT `up`,`id`,`serialNo`,`0_item_code`AS item_code_0,`1_des`AS des_1, `2_qty`AS qty_2, `3_rate` AS rate_3,`4_amount` AS amount_4,`5_dis_rate` AS dis_rate_5,`6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8,`9_NBT_Amount` AS NBT_Amount_9 ,`10_sub_tot2` AS sub_tot2_10,`11_tax_rate` AS tax_rate_11, `12_tax_amo` AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit`AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18,`19_other2` AS other2_19 ,`20_other3` AS other3_20,`21_other4` AS other4_21, `22_date1` AS date1_22, `23_date2` AS date2_23 ,`item`, `pass_po_no`,`type`,`po_up`        FROM grnsave3 WHERE `id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();

        // foreach ($q as $data) {
        //     $data->item;
        //     // $onhand = $this->db->query("CALL `on_hand_for_selected_item`('$data->item')")->result();
        //     $data->onhand = $onhand[0]->on_hand;
        //     $this->db->free_db_resource();
        // }

        foreach ($q as $data) {
            $onHand  = 0;
            $site = $this->db->escape($data->site_16);
            $onHand =  $this->db->query("CALL on_hand_for_site('".$data->item."',$site)")->result();
            $onHand = (double)$onHand[0]->on_hand;
            $this->db->free_db_resource();

            $data->onhand = $onHand;
        }

        return $arr = array(
            'res' => $q,
            'numRow' => $count,
            // 'onHand'=> $onhand
        );
    }

    public function GetselectUpdateSave4($id) {
        return $this->db->query("SELECT * FROM grnsave4 WHERE `id`='$id'")->result();
    }

    public function loadItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2,itemType,serialized FROM edititemlist1
                            WHERE blacklisted = '0'
                            ORDER BY itemType, 
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC");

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
        //print_r( $arrSubItem);
        $arrSubItem['rowCount'] = $count;
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();     
        return $arrSubItem;
    }

    ///*****load inactive and active Items******////
    public function loadAllItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2,itemType,serialized,blacklisted FROM edititemlist1
                            ORDER BY itemType, 
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC");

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
        //print_r( $arrSubItem);
        $arrSubItem['rowCount'] = $count;
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();
        return $arrSubItem;
    }


    public function saveTermsPopup() {
        $terms = $this->input->post('terms');
//         echo '<pre>';echo $terms;exit(); 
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
//         echo '<pre>';echo $terms;exit(); 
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

    public function saveShipViaPopup() {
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

    public function saveByearPopup() {
        $data = array(
            'name' => $this->input->post('txByer'),
        );

        $Result = $this->db->insert('drp_buyer', $data);

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }

    public function saveCheakByPopup() {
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
        $data = array(
            'siteName' => $this->input->post('sitename'),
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

    public function saveClassPopup() {
//        $this->getmaxID();
        $sql = $this->db->query("SELECT MAX(classNo) as mx FROM classlist")->result();
        $this->maxid = $sql[0]->mx;
        $number = $this->maxid + 1;
//         echo $number; exit();
        $data = array(
            'classNo' => $number,
            'className' => $this->input->post('classname'),
        );
        $Result = $this->db->insert('classlist', $data);

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }

    public function getmaxID() {
        $sql = $this->db->query("SELECT MAX(classNo) as mx FROM classlist")->result();
        $this->maxid = $sql[0]->mx;
    }

    public function savetaxCodePopup() {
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
    }

    public function saveVenderPopup() {
        $data = array(
            'venderName' => $this->input->post('Venname'),
            'companyName' => $this->input->post('companyName'),
            'gender' => $this->input->post('gender'),
            'phone' => $this->input->post('phone'),
            'contact' => $this->input->post('contact'),
            'fax' => $this->input->post('fax'),
            'email' => $this->input->post('email'),
            'address' => $this->input->post('address'),
            'cc' => $this->input->post('code'),
        );

        $Result = $this->db->insert('customerlist1', $data);

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }

    public function loadAccountCmb() {
        $name = '';
        $result = $this->db->query("SELECT ca.`subName`,ca.`subName2`, ce.`homecurancy`, ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountType`='Account Payable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC");

        $count = $result->num_rows();
        $query = $result->result();
        $arrSubItem = array();
        if (!empty($result)) {
            for ($i = 0; $i < $count; $i++) {
                $accName = $query[$i]->accountName;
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
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();     
        return $arrSubItem;
    }

    //BY NUSHKY

    public function deleteData($id) {
        $this->db->trans_start();
        //$user = $this->db->escape($_SESSION['session_user_data']['userName']);
        $id33 = $this->db->escape($id);
        //$validate = $this->db->query("SELECT * FROM grnsave1 WHERE username=$user AND id=$id33")->result();
        $validate = $this->db->query("SELECT * FROM grnsave1 WHERE id=$id33")->result();


        if (count($validate) > 0) {
            $this->delete4($id);
            $this->delete3($id);
            $this->delete2($id);
            $this->delete1($id);
        }
        return $this->db->trans_complete();
    }

    public function delete1($id) {
        $id2 = $this->db->escape((int) $id);
        $serialNo = $this->db->query("SELECT serialNo FROM grnsave1 WHERE id=$id2")->result();
        $where['id'] = $id;

        $this->db->delete('grnsave1', $where);
        $this->delAudit1($serialNo[0]->serialNo);
    }

    public function delete2($id) {
        $where['id'] = $id;
        $this->db->delete('grnsave2', $where);
    }

    public function delete3($id) {
        $where['id'] = $id;
        $this->db->delete('grnsave3', $where);
    }

    public function delete4($id) {

        $poids = $this->db->query("SELECT * FROM grnsave2 WHERE id=$id")->result();
        $poid = $poids[0]->poid;
        if($poid != ''){
            $sqlup = "UPDATE posave1 SET isTransferedToGRN =0 WHERE serialNo = ".$this->db->escape($poid);
            $this->db->query($sqlup);
        }

        $where['id'] = $id;
        $this->db->delete('grnsave4', $where);
    }

    public function updatePOid() {


        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        for ($i = 0; $i < $numRow; $i++) {
            $up = (int) $this->input->post('up' . $i);
            $up = $this->db->escape($up);
            $item = $this->input->post('itemCode_se' . $i);

            if ($item != "" OR $item != null) {


                $jobid = $this->db->escape($this->input->post("poid"));
                $unitm = $this->input->post('unit_se' . $i);
                $qty = (float) str_replace(',', '', $this->input->post('qty_txt' . $i));

                $this->db->query("UPDATE posave1 SET isTransferedToGRN=1 WHERE id=$jobid");


                $datas = array("item" => $item,
                    "poup" => $up,
                    "trType" => "GRN",
                    "transferDate" => date("Y-m-d"),
                    "poID" => $this->input->post("poid"),
                    "grnID" => $this->serialNoNew,
                    "qty" => $qty
                );

                $this->db->insert("po_transfer", $datas);
            }
        }
    }



    public function finalizeAudit() {
        if ($this->auditAdd == 1) {
            $where = null;
            $where['trserial'] = $this->input->post('serialno');
            $data = array(
                'state' => 'Prior',
            );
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

    public function getHeaderData() {
        $query = $this->db->query("SELECT * FROM company LIMIT 1");
        return $query->result();
    }

    public function getGrn_iist($user) {
        return $this->db->query("SELECT   grn1.`id`, grn1.`serialNo`, grn1.`cusName`, grn4.`totalAmount4`  FROM `grnsave1` grn1  INNER JOIN `grnsave4` grn4  ON grn1.`id` = grn4.`id`  WHERE grn1.`cusName` = '$user'")->result();
//         return $this->db->query("SELECT pr1.`id`, pr1.`serialNo`, pr1.`cusName`, pr4.`totalAmount4`  FROM pr_save1 pr1  INNER JOIN pr_save4 pr4 ON pr1.`id` = pr4.`id` WHERE pr1.`cusName`='$user'")->result(); 
    }

    public function getUserCurrency($user) {
        $query = $this->db->query("SELECT cu.`curanSymble`,cu.`rate`,c1.`venderName` FROM `customerlist1` c1 JOIN `customerlist2` c2 ON c1.`vendernum` = c2.`vendernum` JOIN `curancyedit` cu ON c2.`carancy` = cu.`curanSymble`
        WHERE c1.`venderName` ='$user'")->result();
    }
    
    public function getcusVAT($venName){
		$venName	=	$this->db->escape($venName);
		
		$query		=	$this->db->query("SELECT fild1  FROM customerlist1 c1 
										INNER JOIN customerlist3 c3 ON c3.`vendernum` = c1.`vendernum`
										WHERE venderName=$venName")->result();
		return $query;								
	}

    public function resultIsTransToGRNTRN($id){

        /* Develop By Lakmal*/
        $sql = "SELECT *,COALESCE(pr3Qty,0)-COALESCE(prtQty,0) AS remainQty
                FROM( SELECT 
                  pr1.`id`,
                  pr1.`serialNo`,
                  pr1.`cusName`,
                  pr4.`totalAmount4`,
                  SUM(IF(pr3.`2_qty` = '',0,pr3.`2_qty`)) pr3Qty,
                  SUM(IF(ISNULL(prt.`qty`),0,prt.`qty`)) prtQty
                FROM
                  `grnsave1` pr1 
                  INNER JOIN `grnsave4` pr4 ON pr1.`id` = pr4.`id`
                  INNER JOIN `grnsave3` pr3 ON pr1.`id` = pr3.`id`
                  LEFT JOIN `grn_to_grn_rtn` prt ON prt.grnID = pr1.`serialNo`
                WHERE pr1.`id` = $id
                GROUP BY pr1.id) AS tblNew";

        return $this->db->query($sql)->result();

    }

    public function resultIsApprove($id){
        /* Develop By Lakmal*/
        $sql ="SELECT apgrn.* FROM `grnsave1` grn1
                LEFT JOIN `appgrn` apgrn ON grn1.`serialNo` = apgrn.`serialNo`
                WHERE grn1.`id` =$id";

        $result = $this->db->query($sql)->result();
        return $result[0]->app;
    }

    public function checkSerial($serial){
        $sql    =   'SELECT tbl.*,COUNT(t2.ID) AS "out" FROM (SELECT t1.`Serial`,t1.`GRN_UP`,COUNT(IF(Tnx_Type="OUT",1,0)) AS "out2",g3.`serialNo`
                    FROM `serial_detail` t1 
                    
                    INNER JOIN grnsave3 g3 ON g3.up=t1.`GRN_UP` AND g3.`serialNo`='.$this->db->escape($serial).'
                    
                    WHERE !ISNULL(t1.`GRN_UP`)
                    GROUP BY t1.`Serial`) AS tbl
                    LEFT JOIN `serial_detail` t2 ON t2.`Serial`=tbl.Serial AND t2.`Tnx_Type`="OUT"';

        $res    =   $this->db->query($sql)->result();

        if(isset($res[0])){

            if($res[0]->out>0){
                return false;
            }else{
                return true;
            }

        }
        return true;

    }

    // ========================================  2022/08/08 - Ja000599 - start ======================================== //
    function deleteLoadedPO($GRN_serialNo, $userName){
        $this->db->where('grn_serialNo', $GRN_serialNo);
        $this->db->where('loaded_user', $userName);
        $this->db->delete('ready_po_to_grn');
    }
    // function deleteLoadedPO2($userName){
    //     $this->db->where('loaded_user', $userName);
    //     $this->db->delete('ready_po_to_grn');
    // }
    // ========================================  2022/08/08 - Ja000599 - end ======================================== //
    
}
