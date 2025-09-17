<?php

date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : ‎Monday, ‎December ‎14, ‎2015 
 */

/*
 * Recoded by : Lahiru Attanayaka.
 * March 19, 2016
 */

class Cash_invoice_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $subItemName;
	public $auditID = 0;
	public $auditAdd = 0;
    public $id = 0;
	public $serialNoNew;

    public $jurnalNo    =  0;
    public $cashSaleserialNo = 0;

    public function __construct() {
        parent::__construct();
        $this->load->model("Form_serial_model");
    }

    public function get_serial_no(){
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
        return $this->db->where('cashID',$serial)->get('invoice_transfer_ci')->result();
    }
     public function insertData() {
        
    
        $this->db->trans_start();
        $this->save1();
        $this->save2();
        $this->save3();
        $this->save4();
        $this->saveCC();
         
        if($this->input->post("invoiceid")!=""){
            $this->updatePInvoice(); 
            
        }else
         if($this->input->post("joborderid")!=""){
            $this->updateJobOrder(); 
           
        }
//        $this->save4();
        return $this->db->trans_complete();
    }
    
	 public function updateJobOrder(){
           
    $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');
       
        $prUp = '';
        for ($i = 0; $i < $numRow ; $i++) {
            $up = (int)$this->input->post('up' . $i);
            $up =   $this->db->escape($up);
            $item = $this->input->post('itemCode_se' . $i);
            
            if($item!="" OR $item!=null){
           

            $jobid=$this->db->escape($this->input->post("joborderid"));

             $unitm  =$this->input->post('unit_se' . $i);
              $qty   =   (double) str_replace(',', '', $this->input->post('qty_txt' . $i));

             $this->db->query("UPDATE joborder1 SET isTransferedToCI=1 WHERE serialNo=$jobid ");
                
		   $datas =   array("item"=>$item,
                              "jbup"=>$up, 
                               "trType"=>"JOBORDER",
                                "transferDate"=>date("Y-m-d"),
                                "jbID"=>$this->input->post("joborderid"),
                                "cashID"=>$this->serialNoNew,
                                "qty"=>$qty
								
								);
                
             $this->db->insert("invoice_transfer_ci",$datas);
            }
            
        }
        }
    
    public function updatePInvoice(){
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        for ($i = 0; $i < $numRow ; $i++) {
            $up = (int)$this->input->post('up' . $i);
            $up =   $this->db->escape($up);
            $item = $this->input->post('itemCode_se' . $i);
            
            if($item!="" OR $item!=null){
           

            $jobid=$this->db->escape($this->input->post("invoiceid"));
            $unitm  =$this->input->post('unit_se' . $i);
            $qty   =   (double) str_replace(',', '', $this->input->post('qty_txt' . $i));

             $this->db->query("UPDATE performainv1 SET isTransferedToCash=1 WHERE serialNo=$jobid ");
			 
		   $datas =   array("item"=>$item,
                              "piup"=>$up,
                               "trType"=>"PRINVOICE",
                                "transferDate"=>date("Y-m-d"),
                                "piId"=>$this->input->post("invoiceid"),
                                "cashinvoiceid"=>$this->serialNoNew,
                                "qty"=>$qty
			);
                
             $this->db->insert("pi_transfer",$datas);
            }
            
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
		$serialNo=$this->db->query("SELECT serialNo FROM cash_sale1 WHERE id=$id2")->result();
        $where['id'] = $id;
        $this->db->delete('cash_sale1', $where);
		

		$this->delAudit1($serialNo[0]->serialNo);
    }
    public function delete2($id){
        $where['id'] = $id;
        $this->db->delete('cash_sale2', $where);
    }
    public function delete3($id){
        $where['id'] = $id;
        $this->db->delete('cash_sale3', $where);
    }
    public function delete4($id){
        $where['id'] = $id;
        $this->db->delete('cash_sale4', $where);
    }
    //Send jurnal entries to jurnal tbl....
    
    public function GenarateSerialNoJ() {
        return $this->db->query("SELECT MAX(CAST(jurnelno AS UNSIGNED)) AS max_id FROM `jurnal1` ORDER BY jurnelno")->result();
    }

    public function saveCC(){
        $totaldb=(double)str_replace(",","",$this->input->post('comTot'));

//        exit($totaldb);
        if($totaldb>0 AND $this->input->post('comAcc2')!=""){
            $serialNo   =   $this->GenarateSerialNoJ();
            $this->jurnalNo =   $serialNo[0]->max_id+1;
            $this->saveJ1();
            $this->saveJ2();
        }
    }

    public function saveJ1() {
        $totaldb=(double)str_replace(",","",$this->input->post('comTot'));

        $totalcr=(double)str_replace(",","",$this->input->post('comTot'));

        $data1 = array(
            'jurnelno' => $this->jurnalNo,
            'Date' => $this->input->post('date'),
            'memo2' => 'FROM CUSTOMER PAYMENT CREDIT CARD',
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'username' => $_SESSION['session_user_data']['userName'],
            'savedatetime' => date('Y-m-d H:i:s'),
            'Currency' => 'LKR',
            'Rate' => 1,
            'HomeCurrency' => 'LKR',
            'cashSale_id'=>$this->serialNoNew
        );

        $this->db->insert('jurnal1', $data1);
    }

    public function saveJ2() {

        $totaldb=(double)str_replace(",","",$this->input->post('comTot'));

        $totalcr=(double)str_replace(",","",$this->input->post('comTot'));

        $data1 = array(
            'jurnelno' => $this->jurnalNo,
            'date' => $this->input->post('date'),
            'account' => $this->input->post('dipositTo'),
            'debit' => $totalcr,
            'credit' => 0,
            'memo' => 'FROM CUSTOMER PAYMENT CREDIT CARD '.$this->serialNoNew,
            'cusname' => NULL,
            'Customer_type' => 'Customer',
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'memo2' => '',
            'row_id' => 1,
        );
        $this->db->insert('jurnal2', $data1);

        $data2 = array(
            'jurnelno' => $this->jurnalNo,
            'date' => $this->input->post('date'),
            'account' => $this->input->post('comAcc2'),
            'debit' => 0,
            'credit' => $totalcr,
            'memo' => 'FROM CUSTOMER PAYMENT CREDIT CARD',
            'cusname' => NULL,
            'Customer_type' => 'Customer',
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'memo2' => '',
            'row_id' => 0,
        );
        $this->db->insert('jurnal2', $data2);



    }
       public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }
    public function save1() {

        $state = $this->input->post('status');
//        $close = $this->input->post('Close');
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
        
		$this->serialNoNew=$this->Form_serial_model->getRealSerialNumber("Cinvoice");
		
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

            'pmtmethod' => $this->input->post('pmt_methord'),
//            'cardno' => $this->input->post('cheque_or_card'),
            'cardType' => $this->input->post('p_card_type'),
            'cardNoNew' => $this->input->post('card_no_pop'),
            'cardExp1' => $this->input->post('card_exp1_pop'),
            'cardExp2' => $this->input->post('card_exp2_pop'),
            'com_per' => $this->input->post('com_per'),
            'comVal' => $this->input->post('comVal'),
            'comTot' => (double)str_replace(",","",$this->input->post('comTot')),
            'comAcc' => $this->input->post('comAcc2'),
        //    'cancellingStatus' => $closed,
        );
        $this->db->insert('cash_sale1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
		$this->saveAudit1();
    }

    public function save2() {
        $AccountName = $this->input->post('dipositTo');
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
//        $expectedDate =
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}

        $pdIsCheak = 0;
        $pdState = $this->input->post('pd_cheque');
        if (isset($pdState) == 'pdCheque') {
            $pdIsCheak = 1;
            $Pddate=$this->input->post('report_date');
        }else{
            $Pddate=$this->input->post('date');
        }

        $currency = $this->input->post('currency');
        if(empty($currency) || $currency==""){$currency= 'LKR';}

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
            'carancy' => $currency,
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $AccountName,
            'format' => 'Cash Invoice', // $frmName,
            'PD' => $pdIsCheak,
            'expdate1' => $Pddate,
        );
        $this->db->insert('cash_sale2', $data2);
    }

    public function save3() {
//        $this->
        
        $numRow = $this->input->post('rowCount');
        $pi_pass= $this->input->post('pi_no');
//        echo '<pre>';echo $numRow;
//        $item = $this->input->post('itemCode_se');
//        $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item; 

        for ($i = 0; $i < $numRow; $i++) {
//            $itemType= $this->input->post('itm_type_txt'.$i);
            $item = $this->input->post('itemCode_se' . $i);
   
//            $query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;          

            if(substr_count($item,':')>0)
            {
            $itemCode = substr($item, strrpos($item, ':') + 1);
            }
            else
            {
                $itemCode = $item;
            }
//            echo '<pre>'; echo $itemCode;    exit();          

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
//                '8_NBT_Rate'
//                '9_NBT_Amount'
//                '10_sub_tot2'
//                '11_tax_rate'
//                '12_tax_amo'
                    '13_class' => $this->input->post('class_se' . $i),
//                '14_tot_amo'
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
                    'type' => $this->input->post('itm_type_txt' . $i),
                    'pass_pi_no' => $pi_pass,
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
//                'jobUp'
//                'jobQty'
                );
//                echo '<pre>'; echo '<pre>';exit('SDF');                

                $this->db->insert('cash_sale3', $data);
				$trup= $this->db->insert_id();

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

        $result =   $this->Serial_add_model->save_serial_out($itemName,$serialList,$serialSite,$up,"CASHINVOICE",null,$date,$this->serialNoNew);

    }

    public function save4() {
        $tot =str_replace(',', '', $this->input->post('footer_Discount_Subtotal'));
        $sub =str_replace(',', '', $this->input->post('subTot'));
        $nbt = $sub - $tot;
        $fultot = str_replace(',', '', $this->input->post('txtTot'));
        $vat = $fultot-$sub;
        $data4 = array(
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
            'totalAmount1' => (float) str_replace(',', '', $nbt),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $vat),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),

            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),

//            'footer_txt' => $this->input->post(''),
            'footer_cmb' => $this->input->post('site'),
            'account' => $this->input->post('dipositTo'),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
        );
        $this->db->insert('cash_sale4', $data4);
    }
    
    public function updateData() 
    { 
        $this->db->trans_start();
        $this->update1();
        $this->update2();
        $this->update3();
        $this->update4();
        $this->updateCC();
        return $this->db->trans_complete();
    }

    public function updateCC(){
        $totaldb=(double)str_replace(",","",$this->input->post('comTot'));

//        exit($totaldb);
        if($totaldb>0 AND $this->input->post('comAcc2')!=""){
//            $serialNo   =   $this->GenarateSerialNoJ();
//            $this->jurnalNo =   $serialNo[0]->max_id+1;
            $this->updateJ1();
            $this->updateJ2();
        }
    }
//jurnelno
    public function updateJ1() {
        $totaldb=(double)str_replace(",","",$this->input->post('comTot'));

        $totalcr=(double)str_replace(",","",$this->input->post('comTot'));

        $junNo = $this->input->post('junNo');

        $data1 = array(
//            'jurnelno' => $this->jurnalNo,
//            'Date' => $this->input->post('date'),
//            'memo2' => 'FROM CUSTOMER PAYMENT CREDIT CARD',
            'totaldebit' => $totaldb,
            'totalcredit' => $totalcr,
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_datetime' => date('Y-m-d H:i:s'),
//            'Currency' => 'LKR',
//            'Rate' => 1,
//            'HomeCurrency' => 'LKR',
//            'cashSale_id'=>$this->serialNoNew
        );

        $this->db->where('jurnelno',$junNo)->update('jurnal1', $data1);
//        echo $this->db->last_query();
//        die();
    }

    public function updateJ2() {

        $totaldb=(double)str_replace(",","",$this->input->post('comTot'));

        $totalcr=(double)str_replace(",","",$this->input->post('comTot'));

        $junNo = $this->input->post('junNo');

        $sql =" SELECT jn2.*FROM `jurnal1`jn1 
                 INNER JOIN `jurnal2` jn2 ON jn2.`jurnelno` = jn1.`jurnelno`
                 WHERE jn1.`jurnelno` = '$junNo';";

        $results = $this->db->query($sql)->result();
//                print_r($results);
//        die();
        foreach ($results as $result){

            if($result->row_id=='1'){

                $data1 = array(
//                'jurnelno' => $this->jurnalNo,
//                'date' => $this->input->post('date'),
                    'account' => $this->input->post('dipositTo'),
                    'debit' => $totalcr,
                    'credit' => 0,
                    'memo' => 'FROM CUSTOMER PAYMENT CREDIT CARD '.$this->serialNoNew,
//                'cusname' => NULL,
//                'Customer_type' => 'Customer',
                    'totaldebit' => $totaldb,
                    'totalcredit' => $totalcr,
//                'memo2' => '',
//                'row_id' => 1,
                );
//            echo $result->id; die();
                $this->db->where('id',$result->id)->update('jurnal2', $data1);

            }
            if($result->row_id=='0'){

                $data2 = array(
//                'jurnelno' => $this->jurnalNo,
//                'date' => $this->input->post('date'),
                    'account' => $this->input->post('comAcc2'),
                    'debit' => 0,
                    'credit' => $totalcr,
//                'memo' => 'FROM CUSTOMER PAYMENT CREDIT CARD',
//                'cusname' => NULL,
//                'Customer_type' => 'Customer',
                    'totaldebit' => $totaldb,
                    'totalcredit' => $totalcr,
//                'memo2' => '',
//                'row_id' => 0,
                );
                $this->db->where('id',$result->id)->update('jurnal2', $data2);
            }
        }

    }

    public function update1() { 
        $this->id = $this->input->post('id'); 
        $state = $this->input->post('status'); 
        $close = $this->input->post('Close');
         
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
            'pmtmethod' => $this->input->post('pmt_methord'),
//            'cardno' => $this->input->post('cheque_or_card'),
            'cardType' => $this->input->post('p_card_type'),
            'cardNoNew' => $this->input->post('card_no_pop'),
            'cardExp1' => $this->input->post('card_exp1_pop'),
            'cardExp2' => $this->input->post('card_exp2_pop'),
            'com_per' => $this->input->post('com_per'),
            'comVal' => $this->input->post('comVal'),
            'comTot' => (double)str_replace(",","",$this->input->post('comTot')),
            'comAcc' => $this->input->post('comAcc2'),
             'voidStatus' => $this->input->post('voidyes'),
        );
		$this->upAudit1();
        $this->db->where('id',$this->id);
       $this->db->update('cash_sale1', $data);
    }

    public function update2() {

        $pdIsCheak = 0;
        $pdState = $this->input->post('pd_cheque');
        if (isset($pdState) == 'pdCheque') {
            $pdIsCheak = 1;
            $Pddate=$this->input->post('report_date');
        }else{
            $Pddate=$this->input->post('date');
        }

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
            'acc' => $this->input->post('dipositTo'),
            'format' => 'Cash Invoice',
            'PD' => $pdIsCheak,
            'expdate1' => $Pddate,
        );
        $this->db->where('id',$this->id);
        $this->db->update('cash_sale2', $data2);
    }

    public function update3() {
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');
        
        $prUp = '';
        for ($i = 0; $i < $numRow-1; $i++) {
            $up = $this->input->post('up'. $i);
//            echo '<pre>'; echo $up;    exit();  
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
//            echo '<pre>'; echo $itemCode;    exit();   
//(int) str_replace(',', '',   $this->input->post('totAmout_td' . $i))
            if ($prUp == 'update') {
                if (!empty($item)) {
					
					$trup=$up;
					$up2=$this->db->escape((int)$up);
					$itemdata=$this->db->query("SELECT cash_sale3.`item`,cash_sale3.`7_sub_tot` AS amount FROM cash_sale3 WHERE cash_sale3.`up`=$up2")->result();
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
						    'type' => $this->input->post('itm_type_txt' . $i),
                        'item' => $item,
                    );
//                echo '<pre>'; echo '<pre>';exit('SDF');  
                    $where['up'] = $up;

                    $this->db->update('cash_sale3', $data, $where);
					$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
				if(isset($account[0])){}else{$account[0]->inventyAccount="";}
				$this->upAudit2($trup,$account[0]->inventyAccount,$amount,$item,$up1,$up2,$up3);
                } else {
                    $this->delSerial($up,$i);
                    $this->db->delete('cash_sale3', array('up' => $up));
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
                        //                '8_NBT_Rate'
                        //                '9_NBT_Amount'
                        //                '10_sub_tot2'
                        //                '11_tax_rate'
                        //                '12_tax_amo'
                        '13_class' => $this->input->post('class_se' . $i),
                        //                '14_tot_amo'
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
						    'type' => $this->input->post('itm_type_txt' . $i),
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
                    $this->db->insert('cash_sale3', $data);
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

    public function delSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->del_serial_out($itemName,$serialList,$serialSite,$up,"CASHINVOICE");


    }

    public function update4() {
        $this->id = $this->input->post('id');
        $tot =str_replace(',', '', $this->input->post('footer_Discount_Subtotal'));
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
            'totalAmount1' => (float) str_replace(',', '', $nbt),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $vat),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),

            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),

//            'footer_txt' => $this->input->post(''),
            'footer_cmb' => $this->input->post('site'),
            'account' => $this->input->post('dipositTo'),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
            'void'=>$this->input->post('voidyes')
        );
//        echo '<pre>';
//        print_r($data4);
//        exit();
        try{
            $where['id'] = $this->id;
        $this->db->update('cash_sale4', $data4, $where);
		$this->finalizeAudit();
        } catch (Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
        
    }
    public function getSelectedCurrencyToRate() {
        $curr = $this->input->post('currency');
        $rate = $this->db->query("SELECT `rate` FROM `curancyedit` WHERE `curanSymble`='$curr'")->result();
        echo json_encode($rate);
    }

    

    public function GenarateSerialNo() {
        $serial = $this->db->query("Select MAX(id) AS max_id from cash_sale1")->result();
        $this->invoiceMax_serial = ($serial[0]->max_id + 1);
        return $serial;
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT cs1.*,jn1.`jurnelno` FROM cash_sale1 cs1
 LEFT JOIN `jurnal1` jn1 ON jn1.`cashSale_id` = cs1.`serialNo`
 WHERE cs1.`id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM cash_sale2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
		$mainsite   =   $this->db->query("SELECT * FROM cash_sale4 WHERE `id`='$id'")->result();
        $mainsite   =   $mainsite[0]->footer_cmb;
		
        $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type` , `pass_pi_no`, `pass_pi_up` , `transfer_NO`,`pass_grn_no`,`pass_grn_up`,`pass_job_no`,`pass_job_up`,`pass_job_qty` FROM `cash_sale3` WHERE `id`='$id'");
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
       return $this->db->query("SELECT * FROM cash_sale4 WHERE `id`='$id'")->result();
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

    ////****This load active and inactive items*****////
    public function loadAllItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2,itemType,blacklisted FROM edititemlist1                        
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
     public function getRate() {
        $currncy = $this->input->post('currncy');
        $curr = $this->db->query("SELECT rate,apacc FROM curancyedit WHERE curanSymble='$currncy'")->result();
        echo json_encode($curr);
    }

    public function loadCustomer() {
        $res= $this->db->query("SELECT cusName AS customer,'Customer'AS TYPE FROM vender1  WHERE blacklisted ='0' ORDER BY cusName")->result();
        return $res;
        
    }

    ////******This get active and inactive customers***********////
    public function loadAllCustomer() {
        $res = $this->db->query("SELECT cusName AS customer, blacklisted ,'Customer' AS TYPE FROM vender1 ORDER BY cusName")->result();
        return $res;
    }


     public function loadClass() {
        $query = $this->db->query("SELECT className FROM classlist ORDER BY className");
        return $query->result();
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
//        echo json_encode($result);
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
		$where['audit_type']='CASHINVOICE';
		$where['trserial']=$id;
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
            'audit_type' => 'CASHINVOICE',
			'account'=>$this->input->post('dipositTo'),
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
            'audit_type' => 'CASHINVOICE',
			'account'=>$this->input->post('dipositTo'),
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
            'audit_type' => 'CASHINVOICE',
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
		$itemData=$this->db->query("SELECT cash_sale1.cusName,cash_sale4.totalAmount4 FROM cash_sale1 INNER JOIN cash_sale4 ON cash_sale4.id=cash_sale1.id WHERE cash_sale1.serialNo=$serialNo ")->result();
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
            'audit_type' => 'CASHINVOICE',
			'account'=>$this->input->post('dipositTo'),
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
            'audit_type' => 'CASHINVOICE',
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
            'audit_type' => 'CASHINVOICE',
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
		$where['audit_type']='CASHINVOICE';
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
    
public function load_all_cashInvoices(){
	    $cusName    =   $this->input->post("cusName");
	    if($cusName==null){$cusName='';}
    $sql = "SELECT cash_sale1.cusName,cash_sale1.serialNo,cash_sale1.id,cash_sale4.totalAmount4
            FROM cash_sale1 INNER JOIN cash_sale4 ON cash_sale1.id = cash_sale4.id
            WHERE cash_sale1.cusName=".$this->db->escape($cusName)." OR ".$this->db->escape($cusName)."=''";
    $result = $this->db->query($sql)->result();
    return $result;
}
 public function getcashInvoice_Rows($arrSerialNo) {
        $pR3Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
                // $result = $this->db->query("SELECT up,serialNo,0_item_code AS 'item_code',1_des AS 'description',2_qty AS 'qty_2' FROM cash_sale3 WHERE serialNo ='$serial'")->result();
                $result = $this->db->query("SELECT up,serialNo,0_item_code AS 'item_code',1_des AS 'description',2_qty AS 'qty_2' ,  `16_site` AS `site`FROM cash_sale3 WHERE serialNo ='$serial'")->result();
                array_push($pR3Data, $result);
            }
        }
//        echo "<pre>"; print_r($pR3Data); exit();
        return $pR3Data;
    }
 public function getcashInvoice_Rows22($arrSerialNo) {
//     echo "<pre>"; print_r($arrSerialNo); exit();
        $pR3Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
                $result = $this->db->query("SELECT 
                                              up,
                                              serialNo,
                                              0_item_code AS 'item_code',
                                              1_des AS 'description',
                                              2_qty AS 'qty_2',
                                              3_rate AS 'rate_3',
                                              4_amount AS 'amount_4',
                                              5_dis_rate AS 'dis_rate',
                                              6_discount AS 'discount',
                                              7_sub_tot AS 'sub_tot',
                                              13_class AS 'class_13',
                                              15_unit AS 'unit_15',
                                              16_site AS 'site_15'
                                            FROM
                                              cash_sale3  WHERE serialNo ='$serial'")->result();
                array_push($pR3Data, $result);
            }
        }
//        echo "<pre>"; print_r($pR3Data); exit();
        return $pR3Data;
    }
    
     public function getcashInvoice_header22($arrSerialNo) {
//     echo "<pre>"; print_r($arrSerialNo); exit();
        $pR3Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
                $result = $this->db->query("SELECT cs1.*,jn1.`jurnelno` FROM cash_sale1 cs1
                                             LEFT JOIN `jurnal1` jn1 ON jn1.`cashSale_id` = cs1.`serialNo`
                                             WHERE cs1.serialNo ='$serial'")->result();
                array_push($pR3Data, $result);
            }
        }
//        echo "<pre>"; print_r($pR3Data); exit();
        return $pR3Data;
    }
     public function getcashInvoice_mid22($arrSerialNo) {
//     echo "<pre>"; print_r($arrSerialNo); exit();
        $pR3Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
                $result = $this->db->query("SELECT * FROM cash_sale2
                                             WHERE serialNo ='$serial'")->result();
                array_push($pR3Data, $result);
            }
        }
//        echo "<pre>"; print_r($pR3Data); exit();
        return $pR3Data;
    }
     public function getcashInvoice_Footer22($arrSerialNo) {
//     echo "<pre>"; print_r($arrSerialNo); exit();
        $pR3Data = array();
        foreach ($arrSerialNo as $serial) {
            if (!empty($serial)) {
                $result = $this->db->query("SELECT * FROM cash_sale4
                                             WHERE serialNo ='$serial'")->result();
                array_push($pR3Data, $result);
            }
        }
//        echo "<pre>"; print_r($pR3Data); exit();
        return $pR3Data;
    }

    public function validateCashInvoice($serialNo){
//        $res1   =   $this->db->query("SELECT * FROM `invoice_transfer_sr` WHERE inID=".$this->db->escape($serialNo))->result();
        $res2   =   $this->db->query("SELECT * FROM `cashinvoice_transfer_sr` WHERE srID=".$this->db->escape($serialNo))->result();

        if(count($res2)>0){
            return false;
        } else{
            return true;
        }
    }
    
//     public function getcashinvoice_Rows($arrSerialNo) {
//         echo "<pre>"; print_r($arrSerialNo); exit();
//        $pR3Data = array();
//        foreach ($arrSerialNo as $serial) {
//            if (!empty($serial)) {
//                $result = $this->db->query("SELECT `up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type` FROM `joborder3` WHERE `serialNo`='$serial'")->result();
//                array_push($pR3Data, $result);
//            }
//        }
//        return $pR3Data;
//    }
    


}
