<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : 2015-11-27  
 */

class Grn_returns_model extends CI_Model {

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
        return $this->db->where('grn_rtnID',$serial)->get('grn_to_grn_rtn')->result();
    }
    public function loadClass() {
        $query = $this->db->query("SELECT className FROM classlist ORDER BY className");
        return $query->result();
    }

    public function loadVender() {
        return $this->db->query("SELECT venderName FROM customerlist1 ORDER BY venderName")->result();
    }

    public function check_credits($id){
        $res    =   $this->db->query("SELECT * FROM `grnre_setoff_with_paybill` tbl WHERE grnRe_id=".$this->db->escape($id))->result();

        return count($res);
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
                                        ON (`grnsave4`.`id` = `grnsave1`.`id`)")->result();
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
    public function get_newID(){
        $account=$this->input->post('account_name');
      //  exit($account);
        $res=  $this->db->query("SELECT ca.`subName`,ca.`id`,ca.`subName2`,ca.`startingIdx`,ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountName`= '$account' AND ca.`accountType`='Account Payable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC ")->result();
        
        $sql = $this->db->query('SELECT next_id AS `maxid` FROM `SerialType` WHERE `type`= "grn_return"')->row()->maxid;
        $data = array(
            'res'=>$res[0]->startingIdx,
            'sql'=>$sql
        );

        echo json_encode($data);
    }
    public function insertData() {


        $this->db->trans_start();
        $this->save1();
        $this->save2();
        $this->save3();
        $this->save4();
        /*
        $data_1 = array(
            'des'=>'grnReturnSerial_insert'
        );
        $this->db->insert('newID', $data_1);
        $lastID = $this->db->query("SELECT next_id FROM SerialType WHERE type = 'grn_return'")->row()->next_id;
        $nxtID = $lastID + 1;
        $whereArr=array(
            'type'=>'grn_return'
        );
        $data_2=array(
            'next_id'=>$nxtID
        );
        $this->db->update('SerialType', $data_2,$whereArr);*/


//        $this->save_percheseBycustomer();
//        $this->save_perchesebyitem();
//        $this->save_perchesebyclass();
//        $this->
        return $this->db->trans_complete();
    }

    public function updateData() {

        $this->db->trans_start();
        $this->update1();
        $this->update2();
        $this->update3();
        $this->update4();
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
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
        );
		$this->upAudit1();
        $where['id'] = $this->id;
        $this->db->update('grn_return1', $data, $where);
    }

    public function update2() {
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}

        $byer = $this->input->post('byer');

        if (empty($byer)) {
            $byer = NULL;
        } 

        $data2 = array(
//            'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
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
             'acc'=>  $this->input->post('cmbAccount'),
        );
        $where['id'] = $this->id;
        $this->db->update('grn_return2', $data2, $where);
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
           
            if ($prUp == 'update') {
                
//                exit('sdfsdfsdfsd');
                if (!empty($item)) {
					
					$trup=$up;
					$itemdata=$this->db->query("SELECT grn_return3.`item`,grn_return3.`4_amount` AS amount FROM grn_return3 WHERE grn_return3.`up`=$up")->result();
					$up1=0;
				if($itemdata[0]->amount!=(float) str_replace(',', '', $this->input->post('totAmout_td'.$i))){
					$up1=1;
					$this->auditAdd=1;
				}
				$up2=0;
				if($itemdata[0]->item!=$item){
					$up2=1;
					$this->auditAdd=1;
				}
					$up3=0;	
					
                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $item,
                        '1_des' => $this->input->post('desc_td'.$i),
                        '2_qty' => (float)$this->input->post('qty_txt'.$i),
                        '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt'.$i)),
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt'.$i)),
                        '5_dis_rate' =>  str_replace(',', '', $this->input->post('discountRate_txt'.$i)),
                        '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td'.$i)),
                        '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td'.$i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        'item' => $item,
                        'type' => $this->input->post('itm_type_txt' . $i),
                    );
//                echo '<pre>'; 
//                print_r($data);
//                exit('SDF');  
                    
                    $where['up'] = $up;
                    $this->db->update('grn_return3', $data, $where);
                    // $this->saveSerial($up,$i);
					$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
				if(isset($account[0])){}else{$account[0]->inventyAccount="";}
				$this->upAudit2($trup,$account[0]->inventyAccount,$amount,$item,$up1,$up2,$up3);
				
                } else {
                    // $this->delSerial($up,$i);
                    $this->db->delete('grn_return3', array('up' => $up));
					$this->upAudit3($up,"","","","","","");
                }
            } else {
                if (!empty($item)) {
                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $item,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => (float)$this->input->post('qty_txt' . $i),
                        '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        '5_dis_rate' =>  str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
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
                        'type' => $this->input->post('itm_type_txt' . $i),
                    );
//                echo '<pre>';print_r($data); echo '<pre>';exit('SDF');  
                    $this->db->insert('grn_return3', $data);
					$trup= $this->db->insert_id();
                    // $this->saveSerial($trup,$i);
				$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
				if(isset($account[0])){}else{$account[0]->inventyAccount="";}
				$this->upAudit2($trup,$account[0]->inventyAccount,$amount,$item,0,1,0);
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
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => $this->input->post('nbtTotal'),
            'footer_cmb' => $this->input->post('site'),
        );
        $where['id'] = $this->id;
        $this->db->update('grn_return4', $data4, $where);
		$this->finalizeAudit();
    }


    public function delSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->del_serial_out($itemName,$serialList,$serialSite,$up,"GRNRTN");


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
                        'qty' => (float)$this->input->post('qty_txt' . $i),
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
                        'qty' => (float)$this->input->post('qty_txt' . $j),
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
                        'qty' => (float)$this->input->post('qty_txt' . $i),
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
                        'qty' => (float)$this->input->post('qty_txt' . $i),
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
    public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }
    public function save1() {
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $AccountI="";
        $grnId = $this->input->post('grnid');

        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }

		$this->serialNoNew=$this->Form_serial_model->getRealSerialNumber("GRNRETURN");
		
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
//            'close' => $closed,
        );

        if($grnId != ''){

            $sql ="UPDATE grnsave1 SET isTransferedToGRNRTN =1 WHERE serialNo = '$grnId'";
            $this->db->query($sql);
        }

        $this->db->insert('grn_return1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
//        echo($this->lastInsertID_);

		$this->saveAudit1();
    }

    public function save2() {
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
        $AccountI="";
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        
        if($accountTyp==""){
           $AccountI = 'Account Payable';
          // echo $serial1;
        }else{
            $AccountI = $accountTyp;
         //   echo $serial1;
        }

        $byer = $this->input->post('byer');

        if (empty($byer)) {
            $byer = NULL;
        } 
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
            'rate' =>(float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc'=>  $this->input->post('cmbAccount'),
            'grnNo'=>  $this->input->post('grnid'),
        );

//        print_r($data2);
        $this->db->insert('grn_return2', $data2);
    }

    public function save3() { 
        $loadGRN = $this->input->post('loadGRN');
        $AccountI="";
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
            if (!empty($loadGRN)) {
                $numRow = $this->input->post('rowCount_loadGRN');
            } else {
                $numRow = $this->input->post('rowCount');
            }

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
                    '5_dis_rate' =>  str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                    '13_class' => $this->input->post('class_se' . $i),
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
                    'item' => $item,
                    'type' => $this->input->post('itm_type_txt' . $i),
                );
                $this->db->insert('grn_return3', $data);
                $trup= $this->db->insert_id();
                // $this->saveSerial($trup,$i);
                if (!empty($loadGRN)) {
                        if ($loadGRN == 'loadGRN') {//up
                            $data_po_pr = array(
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

				$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
				if(isset($account[0])){}else{$account[0]->inventyAccount="";}
				$this->saveAudit2($trup,$account[0]->inventyAccount,$amount,$item);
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

        $result =   $this->Serial_add_model->save_serial_out($itemName,$serialList,$serialSite,$up,"GRNRTN",null,$date,$this->serialNoNew);

    }

    public function save4() {
        $AccountI="";
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $vat = $this->input->post('vat');
            $nbt = $this->input->post('nbt');
            if(empty($vat)){$vat=0;}
            if(empty($nbt)){$nbt=0;}

        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' =>$this->serialNoNew,
            'qty' => (double) $this->input->post('qty'),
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
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => $this->input->post('nbtTotal'),
            'footer_cmb' => $this->input->post('site'),
        );
        $this->db->insert('grn_return4', $data4);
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
                'qty' => (float)$this->input->post('qty_txt' . $j),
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
                'qty' => (float)$this->input->post('qty_txt' . $j),
                'rate' => $this->input->post('rate_txt' . $j),
                'amount2' => $this->input->post('amount_txt' . $j),
                'stock' => 'GRN',
            );
            $this->db->insert('purchesebyclass', $data4);
        }
    }

    public function GenarateSerialNo() {
        return $this->db->query("Select MAX(id) AS max_id from grn_return1")->result();
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT * FROM grn_return1 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM grn_return2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
		 $mainsite   =   $this->db->query("SELECT * FROM grn_return4 WHERE `id`='$id'")->result();
        $mainsite   =   $mainsite[0]->footer_cmb;
        $res = $this->db->query("SELECT    `up`,
                                            `id`,
                                            `serialNo`,
                                            `0_item_code`AS item_code_0,
                                            `1_des` AS des_1,
                                            `2_qty`AS qty_2,
                                            `3_rate`AS rate_3,
                                            `4_amount`AS amount_4,
                                            `5_dis_rate`AS dis_rate_5,
                                            `6_discount`AS discount_6,
                                            `7_sub_tot`AS sub_tot_7,
                                            `8_NBT_Rate`AS NBT_Rate_8,
                                            `9_NBT_Amount`AS NBT_Amount_9,
                                            `10_sub_tot2`AS sub_tot2_10,
                                            `11_tax_rate`AS tax_rate_11,
                                            `12_tax_amo`AS tax_amo_12,
                                            `13_class`AS class_13,
                                            `14_tot_amo`AS tot_amo_14,
                                            `15_unit`AS unit_15,
                                            `16_site`AS site_16,
                                            `17_job`AS job_17,
                                            `18_other1`AS other1_18,
                                            `19_other2`AS other2_19,
                                            `20_other3`AS other3_20,
                                            `21_other4`AS other4_21,
                                            `22_date1`AS date1_22,
                                            `23_date2`AS date2_23,
                                            `item`,
                                            `pass_po_no`,
                                            `type`,
                                            `companylist`   FROM grn_return3 WHERE `id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();
		
		 for($i=0;$i<count($q);$i++){
            $onHand=$this->db->query("CALL on_hand_for_site('".$q[$i]->item."','".$mainsite."')")->result();
            if(isset($onHand[0])){
            $q[$i]->on_hand_max=$onHand[0]->on_hand;
            }else{
                
                $q[$i]->on_hand_max="";
            }
            
               if($q[$i]->type=="Service"){$q[$i]->on_hand_max="";}
             $this->db->free_db_resource();
            
        }  
		
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
//          echo '<pre>';print_r($count);exit();       
//          echo '<pre>';print_r($res);exit();       
    }

    public function GetselectUpdateSave4($id) {
        return $this->db->query("SELECT * FROM grn_return4 WHERE `id`='$id'")->result();
    }

    public function loadItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2,itemType,serialized FROM edititemlist1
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
                $arrSubItem[$i]['serialized'] = $query[$i]->serialized;
            }
        }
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
    
    
    	
	
	    //BY NUSHKY
    
    public function deleteData($id){
        $this->db->trans_start();
        $this->delete4($id);
        $this->delete3($id);
        $this->delete2($id);
        $this->delete1($id);
        return $this->db->trans_complete();
    }
    
    public function delete1($id){

        $id2=$this->db->escape((int)$id);

        $grnids = $this->db->query("SELECT * FROM grn_return2 WHERE id =$id2")->result();
//        print_r($grnids);
        $grnId = $grnids[0]->grnNo;
        if($grnId != ''){

            $sql ="UPDATE grnsave1 SET isTransferedToGRNRTN =0 WHERE serialNo = '$grnId'";
            $this->db->query($sql);
        }

		$serialNo=$this->db->query("SELECT serialNo FROM grn_return1 WHERE id=$id2")->result();
        $where['id'] = $id;
        $this->db->delete('grn_return1', $where);
		$this->delAudit1($serialNo[0]->serialNo);
    }
    public function delete2($id){
        $where['id'] = $id;
        $this->db->delete('grn_return2', $where);
    }
    public function delete3($id){
        $where['id'] = $id;
        $this->db->delete('grn_return3', $where);
    }
    public function delete4($id){
        $where['id'] = $id;
        $this->db->delete('grn_return4', $where);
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
		$where['trserial']= $id;
		$data= array(
            'state' => 'Prior',
        );
		$this->db->update("audit_trail_header",$data,$where);
		$this->db->update("audit_trail_mid",$data,$where);
		
        $data1 = array(
            'trserial' => $id,
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRNRETURN',
			'account'=>$this->input->post('cmbAccount'),
			'up2'=>1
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
            'trserial' =>$this->serialNoNew,
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRNRETURN',
			'account'=>$this->input->post('cmbAccount'),
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }
	public function saveAudit2($trup,$account,$amount,$item) {
        $data1 = array(
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'credit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRNRETURN',
            'trup' => $trup,
			'account'=>$account,
			'audit_id'=>$this->auditID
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
		$where=null;
		$where['trserial']= $this->input->post('serialno');

		$serialNo=$this->db->escape($this->input->post('serialno'));
		$itemData=$this->db->query("SELECT grn_return1.cusName,grn_return4.totalAmount4 FROM grn_return1 INNER JOIN grn_return4 ON grn_return4.id=grn_return1.id WHERE grn_return1.serialNo=$serialNo ")->result();
			$up1=0;
		if($itemData[0]->totalAmount4!=(float) str_replace(',', '', $this->input->post('txtTot'))){
			$this->auditAdd=1;
			$up1=1;
		}
		
		if($itemData[0]->cusName!= $this->input->post('venName')){
			$this->auditAdd=1;
			$up2=1;
		}
		
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRNRETURN',
			'account'=>$this->input->post('cmbAccount'),
			'up1'=>$up1=1,
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }
	public function upAudit2($trup,$account,$amount,$item,$up1,$up2,$up3) {
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'credit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRNRETURN',
            'trup' => $trup,
			'account'=>$account,
			'audit_id'=>$this->auditID,
			'up1'=>$up1,
			'up2'=>$up2,
			'up3'=>$up3,
        );
        $this->db->insert('audit_trail_mid', $data1);
     
    }
	
	public function upAudit3($trup,$account,$amount,$item,$up1,$up2,$up3) {
        $data1 = array(
            'trserial' => $this->input->post('serialno'),
            'name' => $this->input->post('venName'),
            'credit' => 0,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => 'Deleted',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'GRNRETURN',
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
        //---------------------------------------------
        public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }



}
