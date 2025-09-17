<?php

date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : ‎Monday, ‎December ‎14, ‎2015 
 */

class Proforma_invoice_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $subItemName;
    public $id = 0;
    public $serialNoNew;

    public function __construct() {
        parent::__construct();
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
        return $this->db->where('pi_serial',$serial)->get('jobOrder_to_pi')->result();
    }
    public function get_serial_no(){
        return $this->serialNoNew;
    }
    public function insertData() {
        $this->db->trans_start();
        $this->save1();
        $this->setApproval();
        $this->save2();
        $this->save3();
        $this->save4();
        return $this->db->trans_complete();
    }

    public function updateData() {
        $this->db->trans_start();
        $this->update1();
        $this->update2();
        $this->update3();
        $this->update4();
        return $this->db->trans_complete();
    }

    public function GenarateSerialNo() {
        return $this->db->query("Select MAX(id) AS max_id from performainv1")->result();
    }
      public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }
    public function save1() {

        $state = $this->input->post('status');
        // $close = $this->input->post('Close');
        
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
        // if (isset($close) == 'chk') {
        //     $closed = 1;
        // } else {
        //     $closed = 0;
        // }

        //$this->serialNoNew = $this->GenarateSerialNo();
        //$this->serialNoNew = $this->serialNoNew[0]->max_id + 1;
        
        $this->serialNoNew = $this->Form_serial_model->getRealSerialNumber("Performa Invoice");

        $data1 = array(
            'serialNo' => $this->serialNoNew,
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $status,
            'username' => $_SESSION['session_user_data']['userName'],
            'datetime' => date("Y-m-d h:i:s"),
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_date' => date("Y-m-d h:i:s"),
            'class' => $this->input->post('class'),
            //            'cancellingStatus' => $closed,
        );
        //        echo '<pre>'; print_r($data1);    
        $this->db->insert('performainv1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
    }

    public function save2() {
        $AccountName = $this->input->post('cmbAccount');
        $frmName = '';
        $format = $this->input->post('format');
        if ($format == 'estimate') {
            $frmName = 'estimate';
        } elseif ($format == 'profoma_invoice') {
            $frmName = 'Profoma Invoice';
        } elseif ($format == 'invoice') {
            $frmName = 'Invoice';
        } elseif ($format == 'cash_invoice') {
            $frmName = 'Cash Invoice';
            $AccountName = $this->input->post('dipositTo');
        } elseif ($format == 'svat_invoice') {
            $frmName = 'Svat Invoice';
        } elseif ($format == 'sales_return') {
            $frmName = 'Sales Return';
        } else {
            $frmName = 'Dispatch Note';
        }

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
            // 'order_by' => $this->input->post('orderBy'),
            // 'checked_by' => $this->input->post('chackedBy'),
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
            'rate' => (double) str_replace(",", "", $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $AccountName,
//            'format' => $frmName,
        );
//        echo '<pre>'; print_r($data2);  
        $this->db->insert('performainv2', $data2);
    }

    public function save3() {
//        $this->
//        $t = $_POST; echo '<pre>'; print_r($t); exit();
        $numRow = $this->input->post('rowCount');
        $poLoadPr = $this->input->post('loadPR');
//$pserial = $this->input->post('pr_serial');
//        echo '<pre>';echo $numRow;
//        $item = $this->input->post('itemCode_se');
//        $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;  

        for ($i = 0; $i <= $numRow; $i++) {
//            $itemType= $this->input->post('itm_type_txt'.$i);
            $item = $this->input->post('itemCode_se' . $i);
//            $query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;          

            $itemCode = substr($item, strrpos($item, ':') + 1);
//            echo '<pre>'; echo $itemCode;    exit();          

            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    '0_item_code' => $itemCode,
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => (float) str_replace(",", "", $this->input->post('qty_txt' . $i)),
                    '3_rate' => (double) str_replace(",", "", $this->input->post('rate_txt' . $i)),
                    '4_amount' => (double) str_replace(",", "", $this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => (double) str_replace(",", "", $this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (double) str_replace(",", "", $this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (double) str_replace(",", "", $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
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
                    'type' => $this->input->post('itm_type_txt' . $i),
                    'qtyToTransfered' => (float) $this->input->post('qty_txt' . $i),
//                'jobUp'
//                'jobQty'
                );
//                echo '<pre>'; echo '<pre>';exit('SDF');                
//echo '<pre>'; print_r($data); 
                $this->db->insert('performainv3', $data);
                 if (!empty($poLoadPr)) {
                        if ($poLoadPr == 'loadPRR') {//up
                            $data_po_pr = array(
                                'job_up' => $this->input->post('pr_up' . $i),
                                'job_serial' => $this->input->post('job_serials' . $i),
                                'pi_serial' => $this->serialNoNew,
//                                'qty' => ((float) $this->input->post('qty_txt' . $i)),
                                'date' => date('Y-m-d'),
                                'qty' => $this->input->post('qty_txt' . $i),
//                                'pr_id' => $this->serialNoNew,
//                                'jobSer' => $this->input->post('job_serials' . $i),
                            );
                            $this->db->insert('jobOrder_to_pi', $data_po_pr);
                        }
                    }
            } else {
//                break;
                continue;
            }
        }
    }

    public function save4() {
        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'qty' => (double) str_replace(",", "", $this->input->post('qty')),
            'amount' => $this->input->post('amount'),
            'discount' => (double) str_replace(",", "", $this->input->post('discount')),
            'subTotal' => (double) str_replace(",", "", $this->input->post('subTot')),
            // 'taxAmount' => (double) str_replace(",", "", $this->input->post('vatAmount')),
            'taxAmount' => (double) str_replace(",", "", $this->input->post('txtVat')),
            'totalAmount' => (double) str_replace(",", "", $this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (double) str_replace(",", "", $this->input->post('txtNbt')),
            'totalAmount2' => (double) str_replace(",", "", $this->input->post('subTot')),
            'totalAmount3' => (double) str_replace(",", "", $this->input->post('txtVat')),
            'totalAmount4' => (double) str_replace(",", "", $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => (double) str_replace(",", "", $this->input->post('nbtTotal')),
            'footer_cmb' => $this->input->post('site'),
        );
//        echo '<pre>'; print_r($data4);  
        $this->db->insert('performainv4', $data4);
    }

    //BY NUSHKY

    public function deleteData($id) {
        $this->db->trans_start();
        $this->delete4($id);
        $this->delete3($id);
        $this->delete2($id);
        $this->delete1($id);
        return $this->db->trans_complete();
    }

    public function delete1($id) {
        $where['id'] = $id;
        $this->db->delete('performainv1', $where);
    }

    public function delete2($id) {
        $where['id'] = $id;
        $this->db->delete('performainv2', $where);
    }

    public function delete3($id) {
        $where['id'] = $id;
        $this->db->delete('performainv3', $where);
    }

    public function delete4($id) {
        $where['id'] = $id;
        $this->db->delete('performainv4', $where);
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT * FROM performainv1 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM performainv2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
        $mainsite = $this->db->query("SELECT * FROM performainv4 WHERE `id`='$id'")->result();

        $mainsite = $mainsite[0]->site;

        $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type`        FROM `performainv3` WHERE `id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();

        for ($i = 0; $i < count($q); $i++) {
            $onHand = $this->db->query("CALL on_hand_for_site('" . $q[$i]->item . "','" . $mainsite . "')")->result();
//            print_r($q[$i]->item."   >>".$mainsite);
            if (isset($onHand[0])) {
                $q[$i]->on_hand_max = $onHand[0]->on_hand;
            } else {

                $q[$i]->on_hand_max = "";
            }
            if ($q[$i]->type == "Service") {
                $q[$i]->on_hand_max = "";
            }
            $this->db->free_db_resource();
        }

        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
    }

    public function GetselectUpdateSave3New($id) {
        $mainsite = $this->db->query("SELECT * FROM performainv4 WHERE `id`='$id'")->result();

        $mainsite = $mainsite[0]->site;

        $res = $this->db->query("SELECT 
                                    performainv3.`up`, 
                                    performainv3.`id`, 
                                    performainv3.`serialNo`, 
                                    performainv3.`0_item_code` AS item_code_0, 
                                    performainv3.`1_des` AS des_1, 
                                    performainv3.`2_qty` AS qty_2, 
                                    performainv3.`3_rate` AS rate_3, 
                                    performainv3.`4_amount` AS amount_4, 
                                    performainv3.`5_dis_rate` AS dis_rate_5, 
                                    performainv3.`6_discount` AS discount_6, 
                                    performainv3.`7_sub_tot` AS sub_tot_7,
                                    performainv3.`8_NBT_Rate` AS NBT_Rate_8, 
                                    performainv3.`9_NBT_Amount` AS NBT_Amount_9 , 
                                    performainv3.`10_sub_tot2` AS sub_tot2_10, 
                                    performainv3.`11_tax_rate`  AS tax_rate_11, 
                                    performainv3.`12_tax_amo`  AS tax_amo_12, 
                                    performainv3.`13_class` AS class_13, 
                                    performainv3.`14_tot_amo` AS tot_amo_14, 
                                    performainv3.`15_unit` AS unit_15 , 
                                    performainv3.`16_site` AS site_16, 
                                    performainv3.`17_job` AS job_17, 
                                    performainv3.`18_other1` AS other1_18, 
                                    performainv3.`19_other2` AS other2_19 , 
                                    performainv3.`20_other3` AS other3_20, 
                                    performainv3.`21_other4` AS other4_21,  
                                    performainv3.`22_date1` AS date1_22, 
                                    performainv3.`23_date2` AS date2_23 , 
                                    performainv3.`item`, 
                                    performainv3.`pass_po_no` , 
                                    performainv3.`type` ,
                                    performainv3.`qtyToTransfered`,
                                    COALESCE(edititemlist1.serialized ,0) AS serialized 
                                FROM `performainv3`
                                LEFT JOIN edititemlist1 ON edititemlist1.subName2 = performainv3.item 
                                WHERE performainv3.`id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();

        for ($i = 0; $i < count($q); $i++) {
            $onHand = $this->db->query("CALL on_hand_for_site('" . $q[$i]->item . "','" . $mainsite . "')")->result();
//            print_r($q[$i]->item."   >>".$mainsite);
            if (isset($onHand[0])) {
                $q[$i]->on_hand_max = $onHand[0]->on_hand;
            } else {

                $q[$i]->on_hand_max = "";
            }
            if ($q[$i]->type == "Service") {
                $q[$i]->on_hand_max = "";
            }
            $this->db->free_db_resource();
        }

        return $q;
    }

    public function GetselectUpdateSave4($id) {
        return $this->db->query("SELECT * FROM performainv4 WHERE `id`='$id'")->result();
    }

    public function update1() {

        $this->id = $this->input->post('id');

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
        $data = array(
            'serialNo' => $this->input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
//            'status' => $status,//Status not Use in online system
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
        );
        $this->db->where('id', $this->id);
        $this->db->update('performainv1', $data);
    }

    public function update2() {
        $this->id = $this->input->post('id');
        $dueDT = $this->input->post('duedate'); // ($var > 2 ? true : false); 
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = '' ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}
        
        $data2 = array(
            'serialNo' => $this->input->post('serialno'),
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            // 'order_by' => $this->input->post('orderBy'),
            // 'checked_by' => $this->input->post('chackedBy'),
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
            'rate' => (double) str_replace(",", "", $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $this->input->post('cmbAccount'),
//            'format' => 'Invoice',
        );
        $this->db->where('id', $this->id);
        $this->db->update('performainv2', $data2);
    }

    public function update3() {
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        for ($i = 0; $i < $numRow - 1; $i++) {
            $up = $this->input->post('up' . $i);
//            echo '<pre>'; echo $up;    exit();  
            if ($up == '') {
                $prUp = 'insert';
            } else {
                $prUp = 'update';
            }

            $item = $this->input->post('itemCode_se' . $i);
            if (substr_count($item, ':') > 0) {
                $itemCode = substr($item, strrpos($item, ':') + 1);
            } else {
                $itemCode = $item;
            }

            if ($prUp == 'update') {
                if (!empty($item)) {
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
                        'type' => $this->input->post('itm_type_txt' . $i),
                        'qtyToTransfered' => (float) $this->input->post('qty_txt' . $i),
                    );

                    $where['up'] = $up;
                    $this->db->update('performainv3', $data, $where);
                } else {
                    $this->db->delete('performainv3', array('up' => $up));
                }
            } else {
                if (!empty($item)) {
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
                        'type' => $this->input->post('itm_type_txt' . $i),
                        'item' => $item,
                        'qtyToTransfered' => (float) $this->input->post('qty_txt' . $i),
                    );

                    $this->db->insert('performainv3', $data);
                } else {
                    continue;
                }
            }
        }
    }

    public function update4() {
        $this->id = $this->input->post('id');
        $tot = str_replace(',', '', $this->input->post('totAmount'));
        $sub = str_replace(',', '', $this->input->post('subTot'));
        $nbt = $sub - $tot;
        $fultot = str_replace(',', '', $this->input->post('txtTot'));
        $vat = $fultot - $sub;
        $data4 = array(
            'id' => $this->id,
            'serialNo' => $this->input->post('serialno'),
            'qty' => $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            // 'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'taxAmount' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (float) str_replace(',', '', $nbt),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $vat),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
            'footer_cmb' => $this->input->post('site'),
        );
//        echo '<pre>';
//        print_r($data4);
//        exit();
        try {
            $where['id'] = $this->id;
            $this->db->update('performainv4', $data4, $where);
        } catch (Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function getPrfomaInvList() {
        return $this->db->query("SELECT
                                `performainv1`.`id`
                                , `performainv1`.`cusName`
                                , `performainv4`.`subTotal`
                            FROM
                                `performainv1`
                                INNER JOIN `performainv4` 
                                    ON (`performainv1`.`id` = `performainv4`.`id`);")->result();
    }

    public function GetselectUpdateSave4_2($id) {
        return $this->db->query("SELECT * FROM performainv4 WHERE `id`='$id'")->result();
    }

    public function setApproval() {
        $data1 = array(
            "serialNo" => $this->serialNoNew,
            "app" => "F",
            "piID" => $this->lastInsertID_,
            "appBy" => $_SESSION['session_user_data']['userName'],
            "dateTime" => date("Y-m-d h:i:s"),
            "date" => date('Y-m-d'),
            "M_ID" => $this->lastInsertID_,
        );
        $this->db->insert('approve_pi', $data1);
    }

    public function isTransferdToInvoice($serialNo) {
        $serialNo = $this->db->escape((int) $serialNo);
        $serialNo2 = $this->db->query("SELECT performainv1.`serialNo` FROM performainv1 WHERE performainv1.`id`=$serialNo")->result();
        if (isset($serialNo2[0])) {
            $serialNo2 = $serialNo2[0]->serialNo;

            return $this->db->query("SELECT pi_transfer.invoiceid,pi_transfer.piId FROM pi_transfer WHERE pi_transfer.piId='$serialNo2'")->result();
        }
    }

    public function getHeaderData() {
        $query = $this->db->query("SELECT * FROM company LIMIT 1");
        return $query->result();
    }

    public function getProforma_invoice1($arrSerialNo) {
   $serial=$arrSerialNo[0];
        
          $query = $this->db->query("SELECT * FROM performainv1 WHERE `serialNo`='$serial'");
        return $query->result();
//        echo json_encode($pi3Data);
    }
    public function getProforma_invoice3($arrSerialNo) {
        $pi3Data = array();
//        print_r($arrSerialNo);
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
               $pInv3 = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type`, qtyToTransfered  FROM performainv3 WHERE `serialNo`='$serial'")->result();
                array_push($pi3Data,$pInv3);
            }
        }
        
        return $pi3Data;
//        echo json_encode($pi3Data);
    }
    public function getProforma_invoice4($arrSerialNo) {
        $pi4Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
               $pInv4 = $this->db->query("SELECT *  FROM performainv4 WHERE `serialNo`='$serial'")->result();
                array_push($pi4Data,$pInv4);
            }
        }
        return $pi4Data;
//        echo json_encode($pi4Data);
    }
    public function getHome_curancy(){
        return  $this->db->query("SELECT curanSymble,rate FROM curancyedit WHERE homecurancy='yes' ")->result();
    }

 public function getProformaInvoiceList($user){

        // MHP 2021/09/30 Ja000093
        return $this->db->query("SELECT 
                                    tbl.`serialNo`,
                                    SUM(`inqQty`) - SUM(`transQty`) AS 'balance',
                                    `customerName` AS cusName,
                                    `id`,
                                    gride_totold
                                    FROM
                                    ( SELECT 
                                            i3.serialNo,
                                            i3.`2_qty` AS 'inqQty',
                                            SUM(COALESCE((it.`qty`), 0)) AS 'transQty',
                                            i3.`up`,
                                            i3.`item`,
                                            i4.totalAmount4 AS 'totalamount',
                                            i1.`cusName` AS 'customerName',
                                            i1.`id` AS 'id',
                                            SUM(COALESCE((it.`amount`), 0)) AS 'gride_tot',
                                            i4.totalAmount4 AS 'gride_totold',
                                            approve_pi.app AS appoval_status
                                        FROM `performainv3` i3 
                                        INNER JOIN `performainv4` i4 ON i4.id = i3.id 
                                        INNER JOIN `performainv1` i1 ON i1.id = i3.id AND i1.cusName='$user'
                                        INNER JOIN `approve_pi` ON approve_pi.serialNo = i1.serialNo  -- MHP (2021/10/09) Ja000144
                                        LEFT JOIN pi_transfer it ON it.piup = i3.up 
                                        WHERE approve_pi.app='T'
                                        GROUP BY i3.up)
                                    AS tbl 
                                    GROUP BY tbl.serialNo 
                                    HAVING `balance` > 0 
                                    ORDER BY tbl.serialNo")->result();
        // return $this->db->query("SELECT pih.`id`, pih.`serialNo`, pih.`cusName`, pif.`totalAmount4`,pih.class,pif.footer_cmb FROM performainv1 pih, performainv4 pif, approve_pi appi WHERE pif.`id` = pih.`id` AND appi.`app`='T' AND appi.`serialNo`=pih.`serialNo`  AND `pih`.`cusName`='$user'")->result();
    }
 public function getProformaInvoiceList2($id){
         return $this->db->query("SELECT pih.`id`, pih.`serialNo`, pih.`cusName`, pif.`totalAmount4` FROM performainv1 pih, performainv4 pif, approve_pi appi WHERE pif.`id` = pih.`id` AND appi.`app`='T' AND appi.`serialNo`=pih.`serialNo`  AND `appi`.`M_ID`='$id'")->result();
    }
      public function getJobOrder2($id){
         return $this->db->query("SELECT  `qtyToTransfered`,`up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type`       FROM performainv3 WHERE id='$id'")->result();
    }
}

