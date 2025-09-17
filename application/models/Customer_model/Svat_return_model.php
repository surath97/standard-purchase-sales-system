<?php
date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : ‎Monday, ‎December ‎14, ‎2015 
 */

class Svat_return_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $subItemName;
    public $id = 0;
	public $auditID = 0;
	public $auditAdd = 0;
    public $invoiceMax_serial = 0;
	public $serialNoNew;

    public function __construct() {
        parent::__construct();
        $this->load->library('excel');
        $this->load->model('Form_serial_model');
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
        return $this->db->where('srID',$serial)->get('invoice_transfer_sr')->result();
    }
    public function loadClass() {
        $query = $this->db->query("SELECT className FROM classlist where className!='' ORDER BY className");
        return $query->result();
    }

    public function getOnHand() {
        $item = $this->input->post('cmbSelectVal');
        $query_sp = $this->db->query("call on_hand_for_selected_item('{$item}')")->result();
        if (count($query_sp) > 0) {
            echo json_encode($query_sp);
        } else {
            echo 'ZeroOnhand';
        } 
        
    }

    public function getUserOtherDetails() {
        $currncy = $this->input->post('currncy');
//        echo $currncy ;
//                exit();
        $cus = $this->input->post('user');
        $userDetails = array();
        $customer = $this->db->query("SELECT * FROM vender1 WHERE cusName ='$cus'")->result();
        $currency = $this->db->query("SELECT carancy, v2.rep,crr.`rate`
                                                                    FROM `vender1` v1
                                                                    INNER JOIN `vender2` v2 ON v1.`cusnum`=v2.`cusnum`
                                                                    LEFT JOIN curancyedit crr ON v2.`carancy`=crr.`curanSymble`
                                                                    WHERE v1.`cusName` = '$cus'")->result(); 
        $userDetails[0] = $customer;
        $userDetails[1] = $currency; 
        echo json_encode($userDetails);
    }

    public function getRate() {
        $currncy = $this->input->post('currncy');
        $curr = $this->db->query("SELECT rate,apacc FROM curancyedit WHERE curanSymble='$currncy'")->result();
        echo json_encode($curr);
    }

    public function loadCustomer() {
        $res= $this->db->query("SELECT cusName AS customer,'Customer'AS TYPE FROM vender1 WHERE blacklisted ='0' ORDER BY cusName")->result();
        return $res;
    }

    ///***Load inactive and Active customers*****///
    public function loadAllCustomer() {
        $res= $this->db->query("SELECT cusName AS customer,'Customer'AS TYPE,blacklisted FROM vender1  ORDER BY cusName")->result();
        return $res;
    }
    
    public function loadAll_JobOrder()
    {
        return $this->db->query("SELECT * FROM joborder1 ORDER BY id")->result();
        
    }
    public function loadAll_Incoice() { 
        return $this->db->query("SELECT `invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                          FROM invoice1
                               INNER JOIN `invoice4`
                             ON `invoice1`.`id`=`invoice4`.`id`")->result();
    }

    public function loadAll_Estimate() {
        return $this->db->query("SELECT * FROM estimate_1 ORDER BY id")->result();
    }

    public function loadAll_ProformaInvoice() {
        return $this->db->query("SELECT * FROM performainv1 ORDER BY id")->result();
    }

    public function loadAll_CashInvoice() {
        return $this->db->query("SELECT * FROM cash_sale1 ORDER BY id")->result();
    }

    public function loadAll_SVATInvoice() {
        return $this->db->query("SELECT * FROM invoice1 ORDER BY id")->result();
    }

    public function loadAll_SalesReturn() {
        return $this->db->query("SELECT * FROM sales_return1 ORDER BY id")->result();
    }

    public function loadAll_DispatchNote() {
        return $this->db->query("SELECT * FROM deliverynotes_1 ORDER BY id")->result();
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
        return $this->db->query("SELECT * FROM termslist ")->result();
    }

    public function loadCheakBy() {
        return $this->db->query("SELECT name FROM drp_checkby ")->result();
    }

    public function loadByer() {
        return $this->db->query("SELECT cusName,cusInitial FROM cusref ")->result();
    }

    public function getDataTblOtherDetails() {
        $sbName2 = $this->input->post('cmbSelectVal');
        $result = $this->db->query("Select * From edititemlist1 Where subName2='$sbName2'")->result(); 
    }

    public function insert_ImportExcelData() {
        $iscustomerExist = ''; 
        $file = './assets/uploads/Invoice_' . $_SESSION['session_user_data']['userName'] . '.xlsx';

//========================== get first row only
        $objReader = PHPExcel_IOFactory::createReaderForFile($file);
        $objPHPExcel = $objReader->load($file);
//
        $headerDescription = $objPHPExcel->getActiveSheet()->getCellByColumnAndRow('A', 1)->getValue(); 
        //get only the Cell Collection
        $cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();
//        print_r(count($cell_collection));
//        exit();
        //extract to a PHP readable array format
        foreach ($cell_collection as $cell) {
            if (!is_null($cell)) {

                $column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
                $row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
                $data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();
                //header will/should be in row 1 only. of course this can be modified to suit your need.
                if ($row == 1) {
                    $header[$row][$column] = $data_value;
                } elseif ($row > 3) {
                    $arr_data[$row][$column] = $data_value;
                }
            }
        }
        
        //send the data in an array format
        $data['header'] = $header;
        $data['values'] = $arr_data;

        $headerCount=(int) count($data['header']);
        $valuecount =(int) count($data['values']);
        $arrlength =(int) ($headerCount + $valuecount) + 1;
        
        $dataArray = $data['values'];
 
        $this->db->trans_start();
        for ($i = 4; $i <= $arrlength; $i++) { 
            if (array_key_exists('A', $dataArray[$i]) && !empty($dataArray[$i]['A'])) {
                if (array_key_exists('C', $dataArray[$i]) && !empty($dataArray[$i]['C'])) {

                    $VAT = $dataArray[$i]['K'];     //VAT
                    $total = $dataArray[$i]['C'];
                    $customer = $dataArray[$i]['A']; 
                    try {
                    $count = $this->db->query("SELECT `cusName` FROM vender1 WHERE `cusName`='$customer' ORDER BY `cusName`")->num_rows();
                        
                    } catch (Exception $exc) {
                        echo $exc->getMessage();
//                        exit();
                    }

                    if ($count > 0) {
                        
                    } else {
//                        exit('main in cus');
                        $this->insertCustomer($customer);
                    }
//                    exit('main rd');
//                    $this->db->trans_start();
                    $this->GenarateSerialNo(); //genarate max serial number for invoice
                    $this->excelInvoice_save1($customer);
                    $this->excelInvoice_save2();

                    //EPF calculate
                    if (array_key_exists('E', $dataArray[$i]) && !empty($dataArray[$i]['E']) || array_key_exists('F', $dataArray[$i]) && !empty($dataArray[$i]['F'])) {
                        $E = $dataArray[$i]['E'];       //EPF
                        $F = $dataArray[$i]['F'];
                        $EPF = ($E + $F);

                        $this->excelInvoice_save3($EPF, 'EPF', 'EPF');
                    }

                    //SAL calculate
                    if (array_key_exists('D', $dataArray[$i]) && !empty($dataArray[$i]['D']) || array_key_exists('H', $dataArray[$i]) && !empty($dataArray[$i]['H']) || array_key_exists('I', $dataArray[$i]) && !empty($dataArray[$i]['I'])) {
                        $D = $dataArray[$i]['D'];       //SAL
                        $H = $dataArray[$i]['H'];
                        $I = $dataArray[$i]['I'];
                        $SAL = ($D + $H + $I);

                        $this->excelInvoice_save3($SAL, 'SAL', $headerDescription);
                    }

                    // ETF calculate
                    if (array_key_exists('G', $dataArray[$i]) && !empty($dataArray[$i]['G'])) {
                        $ETF = $dataArray[$i]['G'];     //ETF
                        $this->excelInvoice_save3($ETF, 'ETF', 'ETF');
                    }
                    $this->excelInvoice_save4($VAT, $total);
                    
                } else {
                    continue;
                }
            } else {
                continue;
            }
        }
//        exit();
            return $this->db->trans_complete();
    }

    public function excelInvoice_save1($customer) {
        $data1 = array(
            'serialNo' => $this->invoiceMax_serial,
            'cusName' => $customer,
            'Address' => '',
            'date' => date('Y-m-d'),
            'status' => '',
            'username' => $_SESSION['session_user_data']['userName'],
            'datetime' => date('Y-m-d H:i:s'),
            'crate' => $_SESSION['session_user_data']['rate'],
            'memo' => '',
            'up_date' => date("Y-m-d h:i:s"),
//            'class' => $this->input->post('class'),
//            'cancellingStatus' => $closed,
        );
        $this->db->insert('sales_return1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
    }

    public function excelInvoice_save2() {
        $data2 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->invoiceMax_serial,
            'attent' => '',
            'deliver_to' => '',
            'job_order_no' => '',
            'FOB' => '',
            'order_by' => '',
            'checked_by' => '',
            'buyer' => '',
            'expected' => date('Y-m-d'),
            'due_date' => date('Y-m-d'),
            'terms' => '',
            'job_no' => '',
            'ship_via' => '',
            'po_no' => '',
            'other1' => '',
            'other2' => '',
            'other3' => '',
            'carancy' => $_SESSION['session_user_data']['homeCurr'],
            'rate' => $_SESSION['session_user_data']['rate'],
            'del_destination' => '',
//            'acc' => $AccountName,
            'format' => 'Sales Return',
        );
        $this->db->insert('sales_return2', $data2);
    }

    public function excelInvoice_save3($rate, $item, $headerDescription) {
        $data = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->invoiceMax_serial,
            '0_item_code' => $item,
            '1_des' => $headerDescription,
            '2_qty' => 1,
            '3_rate' => $rate,
            '4_amount' => '',
            '5_dis_rate' => '',
            '6_discount' => '',
            '7_sub_tot' => '',
            '13_class' => '',
            '15_unit' => '',
            '16_site' => '',
            'item' => $item,
            'type' => '',
        );

        $this->db->insert('sales_return3', $data);
    }

    public function excelInvoice_save4($vat, $total) {
        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->invoiceMax_serial,
            'qty' => '',
            'amount' => '',
            'discount' => '',
            'subTotal' => '',
            'taxAmount' => '',
            'totalAmount' => '',
            'cmb1' => 11,
            'cmb2' => '',
            'totalAmount1' => '',
            'totalAmount2' => '',
            'totalAmount3' => $vat,
            'totalAmount4' => $total,
            'NBT_Tot' => '',
        );
        $this->db->insert('sales_return4', $data4);
    }

    public function insertCustomer($customer) {
        $id = 0; 
        $data = array(
            'cusName' => $customer,
            'companyName' => '',
            'phone' => '',
            'contact' => '',
            'fax' => '',
            'email' => '',
            'address' => '',
            'cc' => '',
        );
        $this->db->insert('vender1', $data);
        $id = $this->db->insert_id();

        $data2 = array(
            'cusnum' => $id,
            'terms' => '',
            'carancy' => $_SESSION['session_user_data']['homeCurr'],
            'rep' => '',
        );
        $this->db->insert('vender2', $data2);


        $data3 = array(
            'cusnum' => $id,
            'fild1' => '',
            'fild2' => '',
            'CreditLimit' => 0,
        );
        $this->db->insert('vender3', $data3); 
    }

    public function insertData() { 
        $this->db->trans_start();
        $this->save1();
        $this->save2();
        $this->save3();
        $this->save4();
		
		 if($this->input->post("invoiceid")!=""){
            $this->updateInvoice(); 
            
        }
		$data_1 = array(
            'des'=>'grnserial_insert'
        );
        $this->db->insert('newID', $data_1);
        $lastID = $this->db->query("SELECT next_id FROM SerialType WHERE type = 'sales_return'")->row()->next_id;
        $nxtID = $lastID + 1;
        $whereArr=array(
            'type'=>'sales_return'
        );
        $data_2=array(
            'next_id'=>$nxtID
        );
        $this->db->update('SerialType', $data_2,$whereArr);
        return $this->db->trans_complete();
    }
    
    public function get_newID(){
        $account=$this->input->post('account_name');
      //  exit($account);
        $res=  $this->db->query("SELECT ca.`subName`,ca.`id`,ca.`subName2`,ca.`startingIdx`,ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountName`= '$account' AND ca.`accountType`='Account Receivable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC ")->result();
        
        $sql = $this->db->query('SELECT next_id AS `maxid` FROM `SerialType` WHERE `type`= "sales_return" ')->row()->maxid;
        $data = array(
            'res'=>$res[0]->startingIdx,
            'sql'=>$sql
        );
//        if($accountTyp==""){
//           $serial1 = $this->serialNoNew;
//          // echo $serial1;
//        }else{
//            $serial1 = $serial2 . $mxid ;
//           // echo $serial1;
//        }//exit();
        echo json_encode($data);
    }
	
		public function updateInvoice(){
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        for ($i = 0; $i < $numRow ; $i++) {
            $up = (int)$this->input->post('up' . $i);
            $up =   $this->db->escape($up);
            $item = $this->input->post('itemCode_se' . $i);
            
            if($item!="" OR $item!=null){
           

            $jobid=$this->db->escape($this->input->post("invoiceid"));
//                print_r($jobid);
             $unitm  =$this->input->post('unit_se' . $i);
              $qty   =   (float) str_replace(',', '', $this->input->post('qty_txt' . $i));

             $this->db->query("UPDATE invoice1 SET isTransferedToInvoice=1 WHERE serialNo=$jobid");
			 
		   $datas =   array("item"=>$item,
                              "inup"=>$up,
                               "trType"=>"INVOICE",
                                "transferDate"=>date("Y-m-d"),
                                "inID"=>$this->input->post("invoiceid"),
                                "srID"=>$this->input->post("serialno"),
                                "qty"=>$qty
								
								);
                
             $this->db->insert("invoice_transfer_sr",$datas);
            }
            
        }
        
    }
	
    public function updateData() {
 
        $this->db->trans_start();
        echo $this->update1();
        echo $this->update2();
        echo $this->update3();
        echo $this->update4();
        return $this->db->trans_complete();
    }

    public function update1() { 
        try{
            $this->db->trans_start();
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
                'crate' => $this->input->post('rate'),
                'memo' => $this->input->post('memo'),
                'up_user' => $_SESSION['session_user_data']['userName'],
                'up_date' => date('Y-m-d H:i:s'),
                'class' => $this->input->post('class'), 
            );
            $this->upAudit1();
            $this->db->where('id',$this->id);
            $this->db->update('sales_return1', $data);
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            // return $e->getCode();
            return $e->getMessage();
        }
    }

    public function update2() {
        try{
            $this->db->trans_start();
            $this->id = $this->input->post('id');
            $dueDT = $this->input->post('duedate');// ($var > 2 ? true : false); 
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
                'buyer'=> $this->input->post('byer'), 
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
                'rate' => $this->input->post('rate'),
                'del_destination' => $this->input->post('deliverDestination'),
                'acc' => $this->input->post('cmbAccount'),
                //'format' => 'Sales Return',
            );
            $this->db->where('id',$this->id);
            $this->db->update('sales_return2', $data2);
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            // return $e->getCode();
            return $e->getMessage();
        }
    }

    public function update3() {
        try{
            $this->db->trans_start();
            $this->id = $this->input->post('id');
            $numRow = $this->input->post('rowCount');
            
            $prUp = '';
            for ($i = 0; $i < $numRow-1; $i++) {
                $up = $this->input->post('up'. $i); 
                if ($up == '') {
                    $prUp = 'insert';
                } else {
                    $prUp = 'update';
                }

                $item = $this->input->post('itemCode_se' . $i);
                if(substr_count($item,':')>0)
                {
                $itemCode = substr($item, strrpos($item, ':') + 1);
                }
                else
                {
                    $itemCode = $item;
                } 
                if ($prUp == 'update') {
                    $trup=$up;
                    if (!empty($item)) {
                        $itemdata=$this->db->query("SELECT sales_return3.`item`,sales_return3.`7_sub_tot` AS amount FROM sales_return3 WHERE sales_return3.`up`=$up")->result();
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
                            '16_site' => $this->input->post('site_se'.$i),
                            'item' => $item,
                        ); 
                        $where=null;
                        $where['up'] = $up;
                        $this->saveSerial($up,$i);
                        $this->db->update('sales_return3', $data, $where);
                        $item2=$this->db->escape($item);
                    $amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
                    $account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                    if(isset($account[0])){}else{$account[0]->inventyAccount="";}
                    $this->upAudit2($trup,$account[0]->inventyAccount,$amount,$item,$up1,$up2,$up3);
                    } else {
                        $this->delSerial($up,$i);
                        $where=null;
                        $where['up'] = $up;
                        $this->db->delete('sales_return3', $where);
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
                        $this->db->insert('sales_return3', $data);
                        $trup= $this->db->insert_id();
                        $this->saveSerial($trup,$i);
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
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            // return $e->getCode();
            return $e->getMessage();
        }
    }

    public function update4() {
        try{
            $this->db->trans_start();
            $this->id = $this->input->post('id');
            $tot =str_replace(',', '', $this->input->post('totAmount'));
            $sub =str_replace(',', '', $this->input->post('subTot'));
            $nbt = $sub - $tot;
            $fultot = str_replace(',', '', $this->input->post('txtTot'));
            $vat = $fultot-$sub;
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
                'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
                'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
                'totalAmount3' => (float) str_replace(',', '', $vat),
                'totalAmount4' => (float) str_replace(',', '', $this->input->post('subTot')), 
                'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
                'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
                'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
                'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
                'svatRate' => $this->input->post('vat'),
                'svatAmount' => (float) str_replace(',', '', $vat),
                'totalWithsvat' => (float) str_replace(',', '', $this->input->post('txtTot')),
            ); 
            $where['id'] = $this->id;
            $this->db->update('sales_return4', $data4, $where);
            $this->finalizeAudit();
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            // return $e->getCode();
            return $e->getMessage();
        }
            
        
    }


    public function delSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->del_serial_out($itemName,$serialList,$serialSite,$up,"SALESRETURN");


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
		$serialNo=$this->db->query("SELECT serialNo FROM sales_return1 WHERE id=$id2")->result();
        $where['id'] = $id;
        $this->db->delete('sales_return1', $where);
		$this->delAudit1($serialNo[0]->serialNo);
    }
    public function delete2($id){
        $where['id'] = $id;
        $this->db->delete('sales_return2', $where);
    }
    public function delete3($id){
        $where['id'] = $id;
        $this->db->delete('sales_return3', $where);
    }
    public function delete4($id){
        $where['id'] = $id;
        $this->db->delete('sales_return4', $where);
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
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
        if (isset($close) == 'chk') {
            $closed = 1;
        } else {
            $closed = 0;
        }
		//$this->serialNoNew=$this->GenarateSerialNo();
		//$this->serialNoNew=$this->serialNoNew[0]->max_id+1;
		
		$this->serialNoNew=$this->Form_serial_model->getRealSerialNumber("SVAT Return");
		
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
            'up_date' => date("Y-m-d h:i:s"),
            'class' => $this->input->post('class'),
            'svat' => 1,
        //    'cancellingStatus' => $closed,
        );
         
        try{
            $this->db->insert('sales_return1', $data1);
            $this->lastInsertID_ = $this->db->insert_id();
			$this->saveAudit1();
        } catch (Exception $ex) {
            echo 'T1'.$ex->getMessage();
            exit();
        }
        
    }

    public function save2() {
        $AccountName = $this->input->post('cmbAccount');
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $AccountI="";
        $frmName = '';
        $format = $this->input->post('format');
        if ($format == 'estimate') {
            $frmName = 'estimate';
        } elseif ($format == 'profoma_invoice') {
            $frmName = 'Profoma Invoice';
        } elseif ($format == 'Invoice') {
            $frmName = 'Invoice';
        } elseif ($format == 'cash_invoice') {
            $frmName = 'Cash Invoice';
            $AccountName = $this->input->post('dipositTo');
        } elseif ($format == 'svat_invoice') {
            $frmName = 'Svat Invoice';
        } elseif ($format == 'sales_return') {
            $frmName = 'Sales Return';
        } elseif($format == 'job_order'){
            $frmName = 'Job order';
        }
        else {
            $frmName = 'Dispatch Note';
        }

        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate'); 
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
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $AccountName,
            //'format' => $frmName,
        );
       
        try{
            $this->db->insert('sales_return2', $data2);
        } catch (Exception $ex) {
            echo 'T2'.$ex->getMessage();
            exit();
        }
        
    }

    public function save3() {
                
        $poLoadPr = $this->input->post('loadPR');
        $pserial = $this->input->post('serialno');
        $pserial = $this->serialNoNew;

        if (!empty($poLoadPr)) {
            $numRow = $this->input->post('rowCount22');
        } else {
            $numRow = $this->input->post('rowCount');
        }

        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $AccountI="";

        for ($i = 0; $i < $numRow; $i++) { 

            $item = $this->input->post('itemCode_se' . $i); 

            if(substr_count($item,':')>0){
                $itemCode = substr($item, strrpos($item, ':') + 1);
            }
            else{
                $itemCode = $item;
            } 

            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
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
                    'type' => $this->input->post('itm_type_txt' . $i),
                );
                
                try{

                    $this->db->insert('sales_return3', $data);
                    $trup= $this->db->insert_id();

                    $grid_up        =   $this->input->post("up_". $i);
                    $grid_serial    =   $this->input->post("loadserialNo_". $i);

                    // if(!empty($grid_up)){
                    //     $dataEst   =   [
                    //             'item'=>$item,
                    //             'transferDate'=>date("Y-m-d H:i:s"),
                    //             'qty'=>$this->input->post('qty_txt' . $i),
                    //             'srID'=>$this->serialNoNew,
                    //             'srup'=>$trup,
                    //             'inID'=>$grid_serial,
                    //             'inup'=>$grid_up,
                    //             'trType'=>'svat to svat return',
                    //     ];
                    //     $this->db->insert("invoice_transfer_sr",$dataEst);
                    // }

                    $poLoadPr = $this->input->post('up_' . $i);
                    // if (!empty($poLoadPr)) {
                        if (!empty($poLoadPr)) {//up
                            $data_po_pr = array(
                                'item' => $this->input->post('itemCode_se' . $i),
                                'date' => date("Y-m-d h:i:s"),
                                'svatinv_up' => $this->input->post('up_' . $i),
                                'svatinv_serial' => $this->input->post('loadserialNo_' . $i),
                                'svatreturn_serial' =>$this->serialNoNew,
    
                                'qty' => $this->input->post('qty_txt' . $i),
                                'amount' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),
    
                            );
                            $this->db->insert('svatinv_to_svatreturn', $data_po_pr);
                        }
                    $this->saveSerial($trup,$i);
                $item2=$this->db->escape($item);
                $amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
                $account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                if(isset($account[0])){}else{$account[0]->inventyAccount="";}
                $this->saveAudit2($trup,$account[0]->inventyAccount,$amount,$item);
                
                } catch (Exception $ex) {
                    echo 'T3'.$ex->getMessage();
                    exit();
                }
                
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

        $result =   $this->Serial_add_model->save_serial_out($itemName,$serialList,$serialSite,$up,"SALESRETURN",null,$date,$this->serialNoNew);

    }

    public function save4() {
        $tot =str_replace(',', '', $this->input->post('totAmount'));
        $sub =str_replace(',', '', $this->input->post('subTot'));
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $AccountI="";
        $nbt = $sub - $tot;
        $fultot = str_replace(',', '', $this->input->post('txtTot'));
        $vat = $fultot-$sub;
        /*$data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'qty' => $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $vat),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')), 
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
              'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
            'footer_cmb' => $this->input->post('site')
        );*/

        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'qty' => $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'svatRate' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => (float) str_replace(',', '', $nbt),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('subTot')),
            'svatAmount' => (float) str_replace(',', '', $vat),
            'totalWithsvat' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'footer_cmb'=>$this->input->post('site'),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
        );
        
        try {            
            $this->db->insert('sales_return4', $data4);
        } catch (Exception $ex)
        {
            echo 'T4'.$ex->getMessage();
            exit();
        }
    }
    public function getVenderOtherDetails() {
        $currncy = $this->input->post('currncy');
//        echo $currncy ;
//                exit();
        $usr = $this->input->post('user');
        $userDetails = array();
//        $vender = $this->db->query("SELECT * FROM customerlist1 WHERE cusName ='$usr'")->result();
        $venDetails = $this->db->query("SELECT `carancy`,  crr.`rate` AS rate,c1.`address` AS address,c2.`terms` AS terms,t.`S_NetDue` AS due
                                                                                FROM `vender1` c1		
                                                                                INNER JOIN `vender2` c2 ON c1.`cusnum`=c2.`cusnum`
                                                                                LEFT JOIN  `termslist` t ON c2.`terms`=t.`terms`  
                                                                                LEFT JOIN curancyedit crr ON c2.`carancy` =crr.`curanSymble`
                                                                                WHERE c1.`cusName`  = '$usr'")->result();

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

    

    public function GenarateSerialNo() {
        $serial = $this->db->query("Select MAX(CAST(id AS UNSIGNED)) AS max_id from sales_return1")->result();
        $this->invoiceMax_serial = ($serial[0]->max_id + 1);
        return $serial;
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT * FROM sales_return1 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM sales_return2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
        $res = $this->db->query("SELECT `up`, `id`,`item`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23      FROM `sales_return3` WHERE `id`='$id'");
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
       return $this->db->query("SELECT * FROM sales_return4 WHERE `id`='$id'")->result();
    }

    public function loadAllItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2,itemType,blacklisted,serialized FROM edititemlist1                          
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
                    $totspaces .=$space;
                    $NumSpace--;
                }
                $name = $totspaces . htmlentities($item);

                $arrSubItem[$i]['value'] = $sb2;
                $arrSubItem[$i]['text'] = $name;
                $arrSubItem[$i]['blacklisted'] = $query[$i]->blacklisted;
                $arrSubItem[$i]['serialized'] = $query[$i]->serialized;
            }
        }
        $arrSubItem['rowCount'] = $count;
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();     
        return $arrSubItem;
    }

    public function loadItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2,itemType FROM edititemlist1
                            WHERE blacklisted = '0'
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
                    $totspaces .=$space;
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

    public function loadBankAcc() {
        $name = '';
        $result = $this->db->query("SELECT subName,subName2,accountName FROM chartaccount WHERE accountType='Bank' ORDER BY SUBSTRING_INDEX(subName2, ':', 0) ASC,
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
                    $totspaces .=$space;
                    $NumSpace--;
                }
                $name = $totspaces . $item;

                $arrSubItem[$i]['value'] = $value;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }

    public function loadAccountCmb() {
        $name = '';
        $result = $this->db->query("SELECT ca.`subName`,ca.`subName2`,ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountType`='Account Receivable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC");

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

                $arrSubItem[$i]['value'] = $accName;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count; 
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

    public function cheakCustomerExistPopup() {
        $cusName = $this->input->post('cus');
        $exist = $this->db->query("SELECT cusName FROM vender1 WHERE `cusName`='$cusName'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {
            echo 'NOTexist';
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
        $data = array(
            'class_name' => $this->input->post('classname'),
            'class_des' => $this->input->post('desc'),
        );
//        return $this->db->insert('class_list', $data);

        $Result = $this->db->insert('class_list', $data);

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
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

    public function saveCustomerPopup() {
        $this->db->trans_start();
        $cuslim = 0;
        if ($cuslim == '') {
            $cuslim = 0;
        } else {
            $cuslim = $this->input->post('creadit_lim');
        }

        $data1 = array(
            'cusName' => $this->input->post('cus'),
            'companyName' => $this->input->post('companyName'),
//            'gender' => $this->input->post('gender'),
            'phone' => $this->input->post('phone'),
            'contact' => $this->input->post('contact'),
            'fax' => $this->input->post('fax'),
            'email' => $this->input->post('email'),
            'address' => $this->input->post('address'),
            'cc' => $this->input->post('code'),
        );
        $this->db->insert('vender1', $data1);
        $id = $this->db->insert_id();

        $data2 = array(
            'cusnum' => $id,
            'terms' => $this->input->post('terms'),
            'carancy' => $this->input->post('currency'),
            'rep' => $this->input->post('ref'),
        );
        $this->db->insert('vender2', $data2);


        $data3 = array(
            'cusnum' => $id,
            'fild1' => $this->input->post('vatNo'),
            'fild2' => $this->input->post('satNo'),
            'CreditLimit' => $cuslim,
        );
        $this->db->insert('vender3', $data3);




        $Result = $this->db->trans_complete();

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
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
		
		$where['audit_type']='SALESRETURN';
		$where['trserial']=$id;
		$data= array(
            'state' => 'Prior',
        );
		$this->db->update("audit_trail_header",$data,$where);
		$this->db->update("audit_trail_mid",$data,$where);
		
        $data1 = array(
            'trserial' => $id,
            'name' => $this->input->post('venName'),
            'credit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'SALESRETURN',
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
            'credit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'SALESRETURN',
			'account'=>$this->input->post('cmbAccount'),
        );
        $this->db->insert('audit_trail_header', $data1);
        $this->auditID = $this->db->insert_id();
    }
	public function saveAudit2($trup,$account,$amount,$item) {
        $data1 = array(
            'trserial' => $this->serialNoNew,
            'name' => $this->input->post('venName'),
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'SALESRETURN',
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
		$itemData=$this->db->query("SELECT sales_return1.cusName,sales_return4.totalAmount4 FROM sales_return1 INNER JOIN sales_return4 ON sales_return4.id=sales_return1.id WHERE sales_return1.serialNo=$serialNo ")->result();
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
            'credit' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => '',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'SALESRETURN',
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
            'debit' => $amount,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Latest',
            'memo' => $item,
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'SALESRETURN',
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
            'debit' => 0,
            'date' => $this->input->post('date'),
            'username' => $_SESSION['session_user_data']['userName'],
            'state' => 'Deleted',
            'memo' => 'Deleted',
            'entered_date' => date('Y-m-d H:i:s'),
            'audit_type' => 'SALESRETURN',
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
		$where=null;
		$where['audit_type']='SALESRETURN';
		$where['trserial']=$this->input->post('serialno');
		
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
        
        
       public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }  


}

