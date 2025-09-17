<?php
date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : ‎Monday, ‎December ‎14, ‎2015 
 */

class Estimate_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $subItemName;
    public $id = 0;
	public $serialNoNew;
	
    public function __construct() {
        parent::__construct();
        $this->load->model("Form_serial_model");
    }
     public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }
     public function insertData() {
        $this->db->trans_start();
        $this->save1();
        $this->save2();
        $this->save3();
        $this->save4();
        return $this->db->trans_complete();
    }
    public function GenarateSerialNo() {
        return $this->db->query("Select MAX(id) AS max_id from estimate_1")->result();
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
        return $this->db->where('inID',$serial)->get('job_order_estimate')->result();
    }
    public function save1() {
        $state = $this->input->post('status');
//        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
//        if (isset($close) == 'chk') {
//            $closed = 1;
//        } else {
//            $closed = 0;
//        }

		//$this->serialNoNew=$this->GenarateSerialNo();
		//$this->serialNoNew=$this->serialNoNew[0]->max_id+1;
        
		$this->serialNoNew=$this->Form_serial_model->getRealSerialNumber("Estimate");;
		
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
            'jobId' => $this->input->post('job_order_id'),
//            'cancellingStatus' => $closed,
        );
        $this->db->insert('estimate_1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
    }

    public function save2() {
        $AccountName=$this->input->post('cmbAccount');
        $frmName='';
        $format=$this->input->post('format');
        if ($format=='estimate') {
            $frmName='estimate';
        }elseif ($format=='profoma_invoice') {
            $frmName='Profoma Invoice';
        }elseif ($format=='invoice') {
            $frmName='Invoice';
        }elseif ($format=='cash_invoice') {
            $frmName='Cash Invoice';
            $AccountName= $this->input->post('dipositTo');
        }elseif ($format=='svat_invoice') {
            $frmName='Svat Invoice';
        }elseif ($format=='sales_return') {
            $frmName='Sales Return';
        }  else {
            $frmName='Dispatch Note';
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
            'job_order_no' => $this->input->post('job_order_id'),
            'FOB' => $this->input->post('fob'),
            // 'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
             // vehicle reg fields save created by Udesh
             'ship_via' => $this->input->post('shipVia'),
             'make_model' => $this->input->post('make_model'),
             'chasis_no' => $this->input->post('chasis_no'),
             'engine_no' => $this->input->post('engine_no'),
             'year_of_manuf' => $this->input->post('year_of_manuf'),
            //  'order_by' => $this->input->post('orderBy'),
            'order_by' => $orderBy,
            'checked_by' => $chackedBy,
             'LastMileage' => $this->input->post('LastMileage'),
             'expected' => $expectedDate,
             'due_date' => $dueDate,
             'job_no2' => $this ->input->post('job_no2'),
         // End Vehicle 
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $_SESSION['session_user_data']['homeCurr'],
            'rate' => (double)str_replace(",","",$_SESSION['session_user_data']['rate']),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' =>$AccountName ,
            'vehicle_color'=>$this->input->post('vehicle_color'),
            'prev_Mileage'=>$this->input->post('prev_Mileage'),
//            'format' => $frmName,
        );
        $this->db->insert('estimate_2', $data2);
    }

    public function save3() {
        $numRow = $this->input->post('rowCount');
        //echo '<pre>';echo $numRow;
        //$item = $this->input->post('itemCode_se');
        //$item = $this->input->post('itemCode_se0');
        //echo '<pre>'; echo $item; 
        for ($i = 0; $i < $numRow; $i++) {
        //$itemType= $this->input->post('itm_type_txt'.$i);
            $item = $this->input->post('itemCode_se' . $i);
            //$query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
            //$item = $this->input->post('itemCode_se0');
            //echo '<pre>'; echo $item;          
            $itemCode = substr($item, strrpos($item, ':') + 1);
            //echo '<pre>'; echo $itemCode;    exit();          
            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    '0_item_code' => $itemCode,
                    '1_des' => str_replace(",","",$this->input->post('desc_td' . $i)),
                    '2_qty' => (float)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    '3_rate' => (float)str_replace(",","",$this->input->post('rate_txt' . $i)),
                    '4_amount' => (float)str_replace(",","",$this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => (float)str_replace(",","",$this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (float)str_replace(",","",$this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (float)str_replace(",","",$this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                    '13_class' => $this->input->post('class_se' . $i),
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
                    'item' => $item,
                    'type' => $this->input->post('itm_type_txt' . $i),
                );
        

                $this->db->insert('estimate_3', $data);
                $estup          =   $this->db->insert_id();
                $up_grid        =   $this->input->post("up_".$i);
                $serial_grid    =   $this->input->post("job_order_id");

                if(!empty($up_grid)){
                    $data_insert    =   [
                        "item"=>$item,
                        "jbup"=>$up_grid, 
                            "trType"=>"JOBORDER",
                            "transferDate"=>date("Y-m-d"),
                            "jbID"=>$serial_grid,
                            "estID"=>$this->serialNoNew,
                            "estup"=>$estup,
                            "qty"=>(float)str_replace(",","",$this->input->post('qty_txt' . $i))
                    ];

                    $this->db->insert('job_order_estimate',$data_insert);
                }

                $poLoadPr = $this->input->post('jb_up' . $i);
                    // if (!empty($poLoadPr)) {
                        if (!empty($poLoadPr)) {//up
                            $data_po_pr = array(
                                'item' => $this->input->post('itemCode_se' . $i),
                                'date' => date("Y-m-d h:i:s"),
                                'jb_up' => $this->input->post('jb_up' . $i),
                                'jb_serial' => $this->input->post('jb_serial' . $i),
                                'esti_serial' =>$this->serialNoNew,
                                'qty' => $this->input->post('qty_txt' . $i),
                                'amount' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),

                            );
                            $this->db->insert('jb_to_estimat', $data_po_pr);
                        }
            } else {
                //    break;
                continue;
            }
        }
    }

    public function save3_old() {
        $numRow = $this->input->post('rowCount');
        $jobno2='';
        // echo '<pre>';echo $numRow.'<br>';
        // $item = $this->input->post('itemCode_se');
        // $item = $this->input->post('itemCode_se0');
        // echo '<pre>'; echo $item; 
        // print_r($_POST);
        for ($i = 0; $i < $numRow; $i++) {
        //  $itemType= $this->input->post('itm_type_txt'.$i);
            $item = $this->input->post('itemCode_se' . $i);
        //  $query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
        //  $item = $this->input->post('itemCode_se0');
        //  echo '<pre>'; echo $item;          

            $itemCode = substr($item, strrpos($item, ':') + 1);
        // echo $i; 
        // echo $itemCode.'<br>';           

            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    '0_item_code' => $itemCode,
                    '1_des' => str_replace(",","",$this->input->post('desc_td' . $i)),
                    '2_qty' => (float)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    '3_rate' => (float)str_replace(",","",$this->input->post('rate_txt' . $i)),
                    '4_amount' => (float)str_replace(",","",$this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => (float)str_replace(",","",$this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (float)str_replace(",","",$this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (float)str_replace(",","",$this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                    '13_class' => $this->input->post('class_se' . $i),
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
                    'item' => $item,
                    'type' => $this->input->post('itm_type_txt' . $i),
                );
        
                $this->db->insert('estimate_3', $data);

                $estup          =   $this->db->insert_id();
                $up_grid        =   $this->input->post("up_".$i);
                $serial_grid    =   $this->input->post("serial_".$i);
                $formload    =   $this->input->post("loadform".$i);
                // echo $up_grid.$formload.'<br>';
                if(!empty($up_grid) && $formload=='Mestimate'){
                    $data_insert    =   [
                        "item"=>$item,
                        "jb_up"=>$up_grid, 
                        "date"=>date("Y-m-d"),
                        "jb_serial"=>$serial_grid,
                        "esti_serial"=>$this->serialNoNew,
                        "estup"=>$estup,
                        "qty"=>(float)str_replace(",","",$this->input->post('qty_txt' . $i))
                    ];

                    $this->db->insert('jb_to_estimate',$data_insert);
                    $jb2 = $this->db->select("jobcard_jNo")->from("joborder1")->where("serialNo",$serial_grid)->get()->result();
                    $jobno2 = $jb2[0]->jobcard_jNo;
                    // print_r($jb2);
                    if(empty($jobno2)){
                        $jobno = $this->Form_serial_model->getRealSerialNumber("job no");
                        $jobno2 = date("y/m/").$jobno;
                        // echo $jobno2.'<br>';
                        $data4 = array("jobcard_jNo" => $jobno2);
                        $where['serialNo'] = $serial_grid;
                        $this->db->update("joborder1",$data4,$where);
                    }
                    $data5 = array("job_no2" => $jobno2);
                    $where2['id'] = $this->lastInsertID_;
                    $this->db->update("estimate_2",$data5,$where2);  
                }

                if(!empty($up_grid) && $formload=='suplimentary'){
                    $data_insert    =   [
                        "item"=>$item,
                        "est_up"=>$up_grid, 
                        "date"=>date("Y-m-d"),
                        "est_serial"=>$serial_grid,
                        "jobc_serial"=>$this->serialNoNew,
                        "jobcup"=>$estup,
                        "qty"=>(float)str_replace(",","",$this->input->post('qty_txt' . $i))
                    ];
                    $this->db->insert('supest_to_jobcard',$data_insert);
                    $data4 = array("jobcard_jNo" => $this->input->post("job_no2"));
                    $where['serialNo'] = $serial_grid;
                    $this->db->update("sup_estimate1",$data4,$where);
                }

            } else {
                continue;
            }
        }
    }

    public function save4() {
        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' =>$this->serialNoNew,
            'qty' => (double)str_replace(",","",$this->input->post('qty')),
            'amount' => (double)str_replace(",","",$this->input->post('amount')),
            'discount' => (double)str_replace(",","",$this->input->post('discount')),
            'subTotal' => (double)str_replace(",","",$this->input->post('subTot')),
            'taxAmount' => (double)str_replace(",","",$this->input->post('vatAmount')),
            'totalAmount' => (double)str_replace(",","",$this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (double)str_replace(",","",$this->input->post('txtNbt')),
            'totalAmount2' => (double)str_replace(",","",$this->input->post('subTot')),
            'totalAmount3' => (double)str_replace(",","",$this->input->post('txtVat')),
            'totalAmount4' => (double)str_replace(",","",$this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => (double)str_replace(",","",$this->input->post('nbtTotal')),
                'footer_cmb'=>$this->input->post('site'),
        );
        $this->db->insert('estimate_4', $data4);
    }

     public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT * FROM estimate_1 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM estimate_2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {

        $mainsite   =   $this->db->query("SELECT * FROM invoice4 WHERE `id`='$id'")->result();
        $mainsite   =   $mainsite[0]->footer_cmb;

        $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type`        FROM `estimate_3` WHERE `id`='$id'");
        $count = $res->num_rows();
        $q = $res->result();

        for($i=0;$i<count($q);$i++){
            // $onHand=$this->db->query("CALL on_hand_for_site('".$q[$i]->item."','".$mainsite."')")->result();
            $onHand=$this->db->query("CALL on_hand_for_site('".$q[$i]->item."','".$q[$i]->site_16."')")->result();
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

    public function GetselectUpdateSave3Inv($id) {
        $res = $this->db->query("SELECT 
        `up`,
        `id`,
        `serialNo`,
        `0_item_code` AS item_code_0,
        `1_des` AS des_1,
        `2_qty` AS qty_2,
        `3_rate` AS rate_3,
        `4_amount` AS amount_4,
        `5_dis_rate` AS dis_rate_5,
        `6_discount` AS discount_6,
        `7_sub_tot` AS sub_tot_7,
        `8_NBT_Rate` AS NBT_Rate_8,
        `9_NBT_Amount` AS NBT_Amount_9,
        `10_sub_tot2` AS sub_tot2_10,
        `11_tax_rate` AS tax_rate_11,
        `12_tax_amo` AS tax_amo_12,
        `13_class` AS class_13,
        `14_tot_amo` AS tot_amo_14,
        `15_unit` AS unit_15,
        `16_site` AS site_16,
        `17_job` AS job_17,
        `18_other1` AS other1_18,
        `19_other2` AS other2_19,
        `20_other3` AS other3_20,
        `21_other4` AS other4_21,
        `22_date1` AS date1_22,
        `23_date2` AS date2_23,
        `item`,
        `pass_po_no`,
        `type` 
      FROM
        `estimate_3` 
      WHERE `type` = 'Inventory Part' AND `id` = '$id'  ");
        $count = $res->num_rows();
        $q = $res->result();
        return $arr = array(
            'res' => $q,
            'numRow' => $count,
        );
//          echo '<pre>';print_r($count);exit();       
//          echo '<pre>';print_r($res);exit();       
    }
    public function GetselectUpdateSave3Ser($id) {
        $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type`        FROM `estimate_3` WHERE `id`='$id' AND
        `type`= 'Service'");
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
        return $this->db->query("SELECT * FROM estimate_4 WHERE `id`='$id'")->result();
    }

        public function updateData() {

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
        $this->db->update('estimate_1', $data);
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
            'rate' => (double)str_replace(",","",$this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $this->input->post('cmbAccount'),
            'vehicle_color'=>$this->input->post('vehicle_color'),
            'prev_Mileage'=>$this->input->post('prev_Mileage'),
//            'format' => 'Invoice',
        );
        $this->db->where('id', $this->id);
        $this->db->update('estimate_2', $data2);
    }

    public function update3() {
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        


        
        // === DELETE all from jb_to_estimat (MHP 2021/09/29) === //
            // $data777 = array(
            //     'qty' => (float) str_replace(',', '', 0),
            //     'amount' => (float) str_replace(',', '', 0),
            // );
            // $where777['esti_serial'] = $this->input->post('serialno');
            // $this->db->update('jb_to_estimat', $data777,$where777);
        // === DELETE all from jb_to_estimat (MHP 2021/09/29) === //
        




        // for ($i = 0; $i < $numRow - 1; $i++) {
        for ($i = 0; $i < $numRow; $i++) { // MHP (2021/09/23) Ja000043

            $up = $this->input->post('up' . $i);
            //echo '<pre>'; echo $up;    exit();  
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
                        '2_qty' => (float)$this->input->post('qty_txt' . $i),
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
                    $where['up'] = $up;
                    $this->db->update('estimate_3', $data, $where);






                    // === UPDATE jb_to_estimat (MHP 2021/09/29) === //
                        // $data_jb_to_estimat = array(
                        //     'qty' => $this->input->post('qty_txt' . $i),
                        //     'amount' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),
                        // );
                        // $where_jb_to_estimat['esti_serial'] = $this->input->post('serialno');
                        // $where_jb_to_estimat['item'] = $item;
                        // $this->db->update('jb_to_estimat', $data_jb_to_estimat,$where_jb_to_estimat);
                        // echo $this->db->last_query();
                    // === UPDATE jb_to_estimat (MHP 2021/09/29) === //






                } else {
                    $this->db->delete('estimate_3', array('up' => $up)); 
                }
            } else {
                if (!empty($item)) {
                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => (float)$this->input->post('qty_txt' . $i),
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

                    $this->db->insert('estimate_3', $data);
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
            'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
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
                'footer_cmb'=>$this->input->post('site'),
        );
//        echo '<pre>';
//        print_r($data4);
//        exit();
        try {
            $where['id'] = $this->id;
            $this->db->update('estimate_4', $data4, $where);
        } catch (Exception $ex) {
            echo $ex->getMessage();
            exit();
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
        $where['id'] = $id;
        $this->db->delete('estimate_1', $where);
    }
    public function delete2($id){
        $where['id'] = $id;
        $this->db->delete('estimate_2', $where);
    }
    public function delete3($id){
        $where['id'] = $id;
        $this->db->delete('estimate_3', $where);
    }
    public function delete4($id){
        $where['id'] = $id;
        $this->db->delete('estimate_4', $where);
    }
    
    
    public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }


    //get estimate list to Invoice (MHP 2021/10/05 Ja000108)
    public function get_estimate_list(){
        $cus    =   $this->input->post("customer");

        $sql    =   "SELECT tb1.*,SUM(tb1.free_qty) AS 'remain_qty' FROM (SELECT  
                            t1.id,
                            t1.serialNo,
                            t1.cusName AS 'customerName',
                            t1.date,
                            t4.totalAmount4 AS 'Amount',
                            (t3.`2_qty`) AS 'est_qty',
                            t3.`2_qty`-COALESCE(SUM(tt.qty),0) AS 'free_qty'
                     FROM

                        `estimate_1` `t1`

                        INNER JOIN `estimate_3` `t3` ON `t3`.id=`t1`.id 
                        INNER JOIN `estimate_4` `t4` ON `t4`.id=`t1`.id 
                        LEFT JOIN `estimate_transfer` `tt` ON `tt`.estup=t3.up

                        WHERE t1.cusName=".$this->db->escape($cus)."
                        GROUP BY t3.up
                        )as tb1
                        GROUP BY tb1.id
                        HAVING remain_qty>0";



        $query  =   $this->db->query($sql);

        return $query->result();
    }

    public function get_estimate_grid(){
        $list       =   $this->input->post("list");
        $est_list   =   explode("$$",$list);
        $cus        =   $this->input->post("customer");
        if(count($est_list)>0){
            $whr        =   "AND ( ";

            foreach ($est_list as $row){
                if(empty($row)){continue;}
                $whr    .=  " t1.id=".$this->db->escape($row)." OR";
            }

            $whr        =   rtrim($whr,"OR");

            $whr        .=  ")";

            $sql    =    "SELECT  
                            t1.id,
                            t1.serialNo,
                            t1.cusName AS 'customerName',
                            t1.date,
                            t4.totalAmount4 AS 'Amount',
                            t3.item,
                            t3.1_des as 'description',
                            t3.2_qty as 'est_qty',
                            t3.3_rate as 'est_rate',
                            t3.5_dis_rate as 'est_discount_percentage',
                            t3.13_class as 'est_class',
                            t3.16_site as 'est_site',
                            t3.15_unit as 'est_unit',
                            t3.up,
                            e1.itemType as `type`,
                            t3.`2_qty`-COALESCE(SUM(tt.qty),0) AS 'free_qty',
                            COALESCE(e1.serialized ,0) AS serialized
                    FROM

                        `estimate_1` `t1`

                        INNER JOIN `estimate_3` `t3` ON `t3`.id=`t1`.id 
                        INNER JOIN `estimate_4` `t4` ON `t4`.id=`t1`.id 
                        LEFT JOIN `estimate_transfer` `tt` ON `tt`.estup=t3.up
                        INNER JOIN edititemlist1 e1 ON e1.subName2=t3.item
                        WHERE t1.cusName=".$this->db->escape($cus)." $whr
                        GROUP BY t3.up
                        HAVING free_qty>0
                        ";



            $query  =   $this->db->query($sql);

            return $query->result();
        }
    }
    
    public function get_estimate_header(){
        $list       =   $this->input->post("list");
        $est_list   =   explode("$$",$list);
        $cus        =   $this->input->post("customer");
        if(count($est_list)>0){
            $id   =   $est_list[0];

            $sql    =   "SELECT 
            t1.`id`,
          t1.cusName as 'customerName',
          t1.`Address`,
          t1.class,
          t1.memo,
          t4.cmb1 as 'vat_p',
          t4.cmb2 as 'nbt_p',
          t4.footer_cmb as 'footer_site', 
          t2.*
        FROM
          `estimate_1` `t1` 
          INNER JOIN estimate_4 `t4` 
            ON t4.id = t1.id 
            left join estimate_2 t2 on t2.`id` = t1.`id`
        WHERE t1.id =".$this->db->escape($id)."
                        ";



            $query  =   $this->db->query($sql);

            return $query->result();
        }
    }

    //get estimate list to Invoice (MHP 2021/10/05 Ja000108)

}
