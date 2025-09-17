<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date :‎Saturday, ‎December ‎19, ‎2015
 */

class Issue_note_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $auditID = 0;
    public $subItemName;
    public $id = 0;
	public $serialNoNew;

    public function __construct() {
        parent::__construct();
        $this->load->model("Form_serial_model");
        
    }

    public function insertData() {

        $formName = 'pr';
        $userName = $_SESSION['session_user_data']['userName'];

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

    public function updateData() {
        $this->load->model(
                'User_Permission_model');
        $formName = 'pr';
        $userName = $_SESSION['session_user_data']['userName'];
        $savePermision = $this->User_Permission_model->
                save_permission($userName, $formName);

        $this->db->trans_start();
        $this->update1();
        $this->update2();
        $this->update3();
        $this->update4();

        return $this->db->trans_complete();
    }

    public function update1() {
        $this->id = $this->input->
                post('id');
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
            'serialNo' => $this->
            input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $status,
            'crate' => $this
            ->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
        );
		$this->upAudit1();
        $where['id'] = $this->id;
        $this->db->update('issuenotes1', $data, $where);
    }

    public function update2() {
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 :
                $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $checkshipvia = $this->input->post('shipVia');
        if (!empty($checkshipvia)) {
            $shipVia = $this->input->post('shipVia');
        } else {
            $shipVia = NULL;
        }
        
        $data2 = array(
//            'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
            'attent' => $this->input->post('attent'), 'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->
            input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'expected' => $expectedDate,
            'due_date' => $dueDate,
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $shipVia,
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => $this->input->post('rate'),
            'del_destination' => $this->input->post('deliverDestination'),
            'job_number'=> $this->input->post('txtJobNo'),
            'repair_order_date'=> $this->input->post('txtRepairOrderDate'),
            'request_datetime'=> $this->input->post('txtRequestDateTime'),
            'repair_order_type'=> $this->input->post('selRepairOrderType'),
            'odoMeter_read'=> $this->input->post('txtOdoMeterRead'),
            'dop'=> $this->input->post('selDop'), 
//             'acc'=>  $this->input->post(''),
        );
        $where['id'] = $this->id;
        $this->db->update('issuenotes2', $data2, $where);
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
//            echo '<pre>'; echo $itemCode;    exit();   

            if ($prUp == 'update') {
                if (!empty($item)) {
					
					$trup=$up;
					$itemdata=$this->db->query("SELECT issuenotes3.`item`,issuenotes3.`4_amount` AS amount FROM issuenotes3 WHERE issuenotes3.`up`=$up")->result();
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
//                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => (float)$this->input->post('qty_txt' . $i),
                        '3_rate' => $this->input->post('rate_txt' . $i),
                        '4_amount' => str_replace(",","",$this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => str_replace(",","",$this->input->post('discountRate_txt' . $i)),
                        '6_discount' => str_replace(",","",$this->input->post('discount_td' . $i)),
                        '7_sub_tot' => str_replace(",","",$this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        'item' => $item,
                    );
//                echo '<pre>'; echo '<pre>';exit('SDF');  
                    $where['up'] = $up;
                    $where['id'] = $this->id;

                    $this->db->update('issuenotes3', $data, $where);

					$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
				if(isset($account[0])){}else{$account[0]->inventyAccount="";}
				$this->upAudit2($trup,$account[0]->inventyAccount,$amount,$item,$up1,$up2,$up3);
				
                } else {
                    $this->delSerial($up,$i);
                    $this->db->delete('issuenotes3', array('up' => $up));
					$this->upAudit3($up,"","","","","","");
                }
            } else {
                if (!empty($item)) {
                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => (float)$this->input->post('qty_txt' . $i),
                        '3_rate' => str_replace(",","",$this->input->post('rate_txt' . $i)),
                        '4_amount' => str_replace(",","",$this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => str_replace(",","",$this->input->post('discountRate_txt' . $i)),
                        '6_discount' => str_replace(",","",$this->input->post('discount_td' . $i)),
                        '7_sub_tot' => str_replace(",","",$this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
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
                    $this->db->insert('issuenotes3', $data);
					
					$trup= $this->db->insert_id();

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
        $data4 = array(
//            'id' => $this->id,
            'serialNo' => $this->input->post('serialno'),
            'qty' => $this->input->post('qty'),
            'amount' => str_replace(",","",$this->input->post('amount')),
            'discount' => str_replace(",","",$this->input->post('discount')),
            'subTotal' => str_replace(",","",$this->input->post('subTot')),
            'taxAmount' => str_replace(",","",$this->input->post('vatAmount')),
            'totalAmount' => str_replace(",","",$this->input->post('totAmount')),
            'cmb1' => str_replace(",","",$this->input->post('vat')),
            'cmb2' => str_replace(",","",$this->input->post('nbt')),
            'totalAmount1' => str_replace(",","",$this->input->post('txtNbt')),
            'totalAmount2' => str_replace(",","",$this->input->post('subTot')),
            'totalAmount3' => str_replace(",","",$this->input->post('txtVat')),
            'totalAmount4' => str_replace(",","",$this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
            'footer_cmb' => $this->input->post('site'),
            'NBT_Tot' => str_replace(",","",$this->input->post('nbtTotal')),
            'site'=>$this->input->post('site'),
        );
        $where['id'] = $this->id;
        $this->db->update('issuenotes4', $data4, $where);
		$this->finalizeAudit();
    }
    public function delSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->del_serial_out($itemName,$serialList,$serialSite,$up,"ISSUE");


    }
    
        public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }

    public function save1() {
        $state = $this->input->post('status');
        if ($state == '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }

        
        
		//$this->serialNoNew=$this->GenarateSerialNo();
		//$this->serialNoNew=$this->serialNoNew[0]->max_id+1;
		
		$this->serialNoNew=$this->Form_serial_model->getRealSerialNumber("Issue Note");
		
        $data1 = array(
            'serialNo' => $this->serialNoNew,
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $status,
            'username' => $_SESSION['session_user_data']['userName'],
            'datetime' => date('Y-m-d H:i:s'),
            'crate' => $this->input->post('rate'), // Becouse of PO tabale dont have rate Colum 
            'memo' => $this->input->post('memo'),
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
//            'close' => $closed,
        );
        $this->db->insert('issuenotes1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
		$this->saveAudit1();

        
    }

    public function save2() {
        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $checkshipvia = $this->input->post('shipVia');
        if (!empty($checkshipvia)) {
            $shipVia = $this->input->post('shipVia');
        } else {
            $shipVia = NULL;
        }

        $data2 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'expected' => $expectedDate,
            'due_date' => $dueDate,
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $shipVia,
            'po_no' => $this->input->post('pono'), //  Becouse of PO tabale dont have po_no Colum 
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => str_replace(",","",$this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'job_number'=> $this->input->post('txtJobNo'),
            'repair_order_date'=> $this->input->post('txtRepairOrderDate'),
            'request_datetime'=> $this->input->post('txtRequestDateTime'),
            'repair_order_type'=> $this->input->post('selRepairOrderType'),
            'odoMeter_read'=> $this->input->post('txtOdoMeterRead'),
            'dop'=> $this->input->post('selDop'), 
        );
        $this->db->insert('issuenotes2', $data2);
    }

    public function save3() {
        $numRow = $this->input->post('rowCount');
        for ($i = 0; $i <= $numRow; $i++) {
            $item = $this->input->post('itemCode_se' . $i);
            $itemCode = substr($item, strrpos($item, ':') + 1);

            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    '0_item_code' => $itemCode,
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => (float)$this->input->post('qty_txt' . $i),
                    '3_rate' => str_replace(",","",$this->input->post('rate_txt' . $i)),
                    '4_amount' => str_replace(",","",$this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => str_replace(",","",$this->input->post('discountRate_txt' . $i)),
                    '6_discount' => str_replace(",","",$this->input->post('discount_td' . $i)),
                    '7_sub_tot' => str_replace(",","",$this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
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

                $this->db->insert('issuenotes3', $data);
				$trup= $this->db->insert_id();

				$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
				if(isset($account[0])){}else{$account[0]->inventyAccount="";}

                $uptest = $this->input->post('up_' . $i);
                if($uptest != ''){

                    $loadedData = array(
                        'item'=>$item,
                        'qty'=>(float)$this->input->post('qty_txt' . $i),
                        'date'=>$this->input->post('date'),
                        'serialNo'=>$this->serialNoNew,
                        'jobcard_serialNo'=>$this->input->post('serial_' . $i),
                        'issn_up'=>$trup,
                        'jbcard_up'=>$uptest,
                    );
                    $this->db->insert('jobCard_to_issueNote', $loadedData);
                    
                }

                $jobCardSerial = $this->input->post('serial_' . $i);
                if (!empty($jobCardSerial)) {
                $loadedStat = array(
                    'isLoadIssn'=>1
                );
                $where['serialNo'] = $jobCardSerial;
                $this->db->update('estimate_1', $loadedStat, $where);
                }
                    
				$this->saveAudit2($trup,$account[0]->inventyAccount,$amount,$item);
            } else {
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

        $result =   $this->Serial_add_model->save_serial_out($itemName,$serialList,$serialSite,$up,"ISSU",null,$date,$this->serialNoNew);

    }

    public function save4() {
        $data4 = array(
            'id'
            => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'qty' => $this->input->post('qty'),
            'amount' => str_replace(",","",$this->input->post('amount')),
            'discount' => str_replace(",","",$this->input->post('discount')),
            'subTotal' => str_replace(",","",$this->input->post('subTot')),
            'taxAmount' => str_replace(",","",$this->input->post('vatAmount')),
            'totalAmount' => str_replace(",","",$this->input->post('totAmount')),
            'cmb1' => str_replace(",","",$this->input->post('vat')),
            'cmb2' => str_replace(",","",$this->input->post('nbt')),
            'totalAmount1' => str_replace(",","",$this->input->post('txtNbt')),
            'totalAmount2' => str_replace(",","",$this->input->post('subTot')),
            'totalAmount3' => str_replace(",","",$this->input->post('txtVat')),
            'totalAmount4' => str_replace(",","",$this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
			'footer_cmb' => $this->input->post('site'),
            'NBT_Tot' => str_replace(",","",$this->input->post('nbtTotal')),
            'site'=>$this->input->post('site'),
        );
        $this->db->insert('issuenotes4', $data4);
    }

    public function GenarateSerialNo() {
        return $this->db->query("Select MAX(id) AS max_id from issuenotes1")->result();
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT * FROM issuenotes1 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM issuenotes2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
		 $mainsite   =   $this->db->query("SELECT * FROM issuenotes4 WHERE `id`='$id'")->result();
        $mainsite   =   $mainsite[0]->footer_cmb;
        $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5,`6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8,`9_NBT_Amount` AS NBT_Amount_9 ,`10_sub_tot2` AS sub_tot2_10,`11_tax_rate` AS tax_rate_11, `12_tax_amo` AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit`AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18,`19_other2` AS other2_19 ,`20_other3` AS other3_20,`21_other4` AS other4_21, `22_date1` AS date1_22, `23_date2` AS date2_23 ,`item`, `pass_po_no`,`type`        FROM issuenotes3 WHERE `id`='$id'");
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
    }

    public function GetselectUpdateSave4($id) {
        return $this->db->query("SELECT * FROM issuenotes4 WHERE `id`='$id'")->result();
    }

    public function getCustomerDetails() {
        $currncy = $this->input->post('currncy');
//        echo $currncy ;
//                exit();
        $usr = $this->input->post('user');
        $userDetails = array();
//        $vender = $this->db->query("SELECT * FROM customerlist1 WHERE cusName ='$usr'")->result();
        $cusDetails = $this->db->query("SELECT `carancy`,  crr.`rate` AS rate,v1.`address` AS address,v2.`terms` AS terms,t.`S_NetDue` AS due
                                                                                FROM `vender1` v1		
                                                                                INNER JOIN `vender2` v2 ON v1.`cusnum`=v2.`cusnum`
                                                                                LEFT JOIN  `termslist` t ON v2.`terms`=t.`terms`  
                                                                                LEFT JOIN curancyedit crr ON v2.`carancy` =crr.`curanSymble`
                                                                                 WHERE v1.`cusName` = '$usr'")->result();

        $userDetails[0] = $cusDetails;
        echo json_encode($userDetails);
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
		$serialNo=$this->db->query("SELECT serialNo FROM issuenotes1 WHERE id=$id2")->result();
        $where['id'] = $id;
        $this->db->delete('issuenotes1', $where);
		$this->delAudit1($serialNo[0]->serialNo);
    }
    public function delete2($id){
        $where['id'] = $id;
        $this->db->delete('issuenotes2', $where);
    }
    public function delete3($id){
        $where['id'] = $id;
        $this->db->delete('issuenotes3', $where);
    }
    public function delete4($id){
        $where['id'] = $id;
        $this->db->delete('issuenotes4', $where);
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
            'audit_type' => 'ISSUENOTE',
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
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'debit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'ISSUENOTE',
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
            'audit_type' => 'ISSUENOTE',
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
		$itemData=$this->db->query("SELECT issuenotes1.cusName,issuenotes4.totalAmount4 FROM issuenotes1 INNER JOIN issuenotes4 ON issuenotes4.id=issuenotes1.id WHERE issuenotes1.serialNo=$serialNo ")->result();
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
            'audit_type' => 'ISSUENOTE',
			'account'=>$this->input->post('cmbAccount'),
			'up1'=>$up1,
			'up2'=>$up2,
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
            'audit_type' => 'ISSUENOTE',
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
            'audit_type' => 'ISSUENOTE',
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

//--------------------------------------------------------
        
  public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }

    public function LoadJobNoList($cusName)
    {
        return $this->db->query("SELECT 
        estimate_1.`cusName`,
        estimate_2.job_no2 AS jobNo 
      FROM
        estimate_1 
        LEFT JOIN estimate_2 
          ON estimate_2.`serialNo` = estimate_1.`serialNo` 
      WHERE estimate_2.job_no2 <> '' 
        AND estimate_1.`cusName` = '$cusName'
        GROUP BY estimate_2.job_no2")->result();
    }
}

