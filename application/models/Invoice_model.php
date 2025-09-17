<?php
//MG
//energy
//$nmonth = date("m", strtotime("september"));
//echo $nmonth;exit();

date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : Friday, ‎December ‎09, ‎2015 
 */

class Invoice_model extends CI_Model {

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

    public function get_invoice_status($id){
        return $this->db->query("SELECT format,serialNo,id FROM invoice2 WHERE id=".$this->db->escape($id))->result();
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
        return $this->db->where('inID',$serial)->get('job_order_invoice')->result();
    }

    public function getSerialNoNew()
    {
        return $this->serialNoNew;
    }
    public function loadClass() {
        $query = $this->db->query("SELECT className FROM classlist where className!='' AND active=1 ORDER BY className");
        return $query->result();
    }


    public function loadPriceLevel(){
        $result =   $this->db->query("SELECT pl_Name,pl_ID FROM pricelevel_header");
        return $result->result();
    }


    public function getOnHand() {
        $item = $this->input->post('cmbSelectVal');
        $query_sp = $this->db->query("call on_hand_for_selected_item('{$item}')")->result();
        if (count($query_sp) > 0) {
            echo json_encode($query_sp);
        } else {
            echo 'ZeroOnhand';
        }
//        return $this->db->query("SELECT cusName AS customer,'Customer'AS TYPE FROM vender1 ORDER BY cusName")->result();
    }
    
    public function get_newID(){
        $account=$this->input->post('account_name');
      //  exit($account);
        $res=  $this->db->query("SELECT ca.`subName`,ca.`id`,ca.`subName2`,ca.`startingIdx`,ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountName`= '$account' AND ca.`accountType`='Account Receivable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC ")->result();
        
        $sql = $this->db->query('SELECT next_id AS `maxid` FROM `SerialType` WHERE `type`= "invoice"')->row()->maxid;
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
    
        public function get_TotalOpenInvoices() {

            $from = '1900-01-01';
 
            $to = date('Y-m-d');
        

        $Query = "CALL AR_AGING_DETAILS_NEW_2_orderby_Customer('" . $from . "','" . $to . "')"; // order bu customer coment by dilan 2016-04-06

        $result = $this->db->query($Query)->result();
        $this->db->free_db_resource();
        $totalOpenInvoice=0;
        foreach($result as $rows){
            $totalOpenInvoice+=(double)$rows->ForeignBalance;
            
        }
        return $totalOpenInvoice;
    }
    
        public function loadUnitList() {
            
         $sql   =   $this->db->query("SELECT * FROM preferences_unitlist");
         $result    =   $sql->result();

 
         if(isset($result[0]->unit_list)){
         if(count($result)<1 OR $result[0]->unit_list=="F"){
             $query = $this->db->query("SELECT * FROM unit");
            return $query->result();
         }
            
            
         if($result[0]->unit_list=="T"){
             $query = $this->db->query("SELECT unit_name AS unitName FROM unit_mearsure1");
            return $query->result();
         }
         
         }else{
               $query = $this->db->query("SELECT * FROM unit");
                return $query->result();    
         }   
    }

    public function loadUnitList2() {
            
         $sql   =   $this->db->query("SELECT * FROM preferences_unitlist");
         $result    =   $sql->result();

 
         if(isset($result[0]->unit_list)){
         if(count($result)<1 OR $result[0]->unit_list=="F"){
             $query = $this->db->query("SELECT * FROM unit");
            return $query->result();
         }
            
            
         if($result[0]->unit_list=="T"){
             $query = $this->db->query("SELECT sales_unit AS unitName FROM unit_mearsure1");
            return $query->result();
         }
         
         }else{
               $query = $this->db->query("SELECT * FROM unit");
                return $query->result();    
         }   
    }
    
    public function getUserOtherDetails() {
        $currncy = $this->input->post('currncy');
//        echo $currncy ;
//                exit();
        $cus = $this->input->post('user');
        $userDetails = array(); 
        $customer = $this->db->query("SELECT * FROM vender1 WHERE cusName ='$cus'")->result();
        $currency = $this->db->query("SELECT carancy, v2.rep,crr.`rate`,v2.rep
                                                                    FROM `vender1` v1
                                                                    INNER JOIN `vender2` v2 ON v1.`cusnum`=v2.`cusnum`
                                                                    LEFT JOIN curancyedit crr ON v2.`carancy`=crr.`curanSymble`
                                                                    WHERE v1.`cusName` = '$cus'")->result();
//        $rate = $this->db->query("SELECT rate,apacc FROM curancyedit WHERE curanSymble='LKR'")->result();
//        echo json_encode($rate);
////        echo $rate ;
////                exit();
        $userDetails[0] = $customer;
        $userDetails[1] = $currency;
//        $userDetails[2]=$rate;
        echo json_encode($userDetails);
    }

    public function getRate() {
        $currncy = $this->input->post('currncy');
        $curr = $this->db->query("SELECT rate,apacc FROM curancyedit WHERE curanSymble='$currncy'")->result();
        echo json_encode($curr);
    }

    public function loadCustomer() {
        $res = $this->db->query("SELECT cusName AS customer,'Customer'AS TYPE FROM vender1  WHERE blacklisted ='0' ORDER BY cusName")->result();
        return $res;
    }

    ////******This get active and inactive customers***********////
    public function loadAllCustomer() {
        $res = $this->db->query("SELECT cusName AS customer, blacklisted ,'Customer' AS TYPE FROM vender1 ORDER BY cusName")->result();
        return $res;
    }

    public function loadCustomerOnlyCredit() {
        $res = $this->db->query("SELECT cusName AS customer,'Customer'AS TYPE FROM vender1 WHERE blacklisted ='0' AND  cusType=0 OR  cusType=2 ORDER BY cusName")->result();
        return $res;
    }

    public function loadAll_JobOrder() {
        return $this->db->query("SELECT * FROM `joborder1` INNER JOIN joborder4  WHERE joborder4.id=joborder1.`id` ORDER BY joborder1.`id`")->result();
    }
    public function loadAll_JobTicket() {
        return $this->db->query("SELECT jobticket_header.* ,jobticket_footer.`jobTicketID`,jobticket_footer.`totalAmount`  FROM `jobticket_header`INNER JOIN jobticket_footer  WHERE jobticket_header.id=jobticket_footer.`jobTicketID` ORDER BY jobticket_header.`id`")->result();
    }
    public function loadAll_customerPayment() {
//        return $this->db->query("SELECT * FROM cuspayment1 ORDER BY id")->result();
//        return $this->db->query("SELECT * FROM cuspayment1 INNER JOIN cuspayment2 WHERE cuspayment2.`payment_no`=cuspayment1.`paybillno` AND cuspayment2.`ticked`=1 GROUP BY cuspayment1.`id`;")->result();
        return $this->db->query("SELECT * FROM cuspayment1 WHERE cuspayment1.`amount`>0")->result();
    }
  public function loadAll_Incoice() {
        return $this->db->query("SELECT `invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                          FROM invoice1
                               INNER JOIN `invoice4` 
                             ON `invoice1`.`id`=`invoice4`.`id`  INNER JOIN `invoice2`
                             ON `invoice1`.`id`=`invoice2`.`id` WHERE `invoice2`.`format`='Invoice'")->result();
    }
   public function loadAll_svatIncoice() { 
//        return $this->db->query("SELECT * FROM `invoice1` ORDER BY id")->result();
        return $this->db->query("SELECT `invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                          FROM invoice1
                               INNER JOIN `invoice4`
                             ON `invoice1`.`id`=`invoice4`.`id`  
INNER JOIN `invoice2`
                             ON `invoice1`.`id`=`invoice2`.`id` WHERE 
							 `invoice2`.`format`='SVAT'")->result();
    }
	
    public function loadAll_Estimate() {
        return $this->db->query("SELECT * FROM `estimate_1` INNER JOIN estimate_4  WHERE estimate_4.id=estimate_1.`id` ORDER BY estimate_1.`id`")->result();
    }

//    public function loadAll_ProformaInvoice() {
//        return $this->db->query("SELECT * FROM `performainv1` INNER JOIN performainv4  WHERE performainv4.id=performainv1.`id` ORDER BY performainv1.`id`")->result();
//    }

    public function loadAll_CashInvoice() {
        return $this->db->query("SELECT * FROM `cash_sale1` INNER JOIN cash_sale4  WHERE cash_sale4.id=cash_sale1.`id` ORDER BY cash_sale1.`id`")->result();
    }

    public function loadAll_SVATInvoice() {
        return $this->db->query("SELECT `invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                          FROM invoice1
                               INNER JOIN `invoice4`
                             ON `invoice1`.`id`=`invoice4`.`id`")->result();
    }

    public function loadAll_SalesReturn() {
        return $this->db->query("SELECT * FROM `sales_return1` INNER JOIN sales_return4  WHERE sales_return4.id=sales_return1.`id` ORDER BY sales_return1.`id`")->result();
    }

    public function loadAll_DispatchNote() {
        return $this->db->query("SELECT * FROM `deliverynotes_1` INNER JOIN deliverynotes_4  WHERE deliverynotes_4.id=deliverynotes_1.`id` ORDER BY deliverynotes_1.`id`")->result();
    }

    public function loadSite() {
        $userSite = $this->userAssignSite();
        if ($userSite->num_rows() > 0) {
            return $userSite->result();
        } else {
            return $this->db->query("SELECT siteName FROM site where siteName!='' AND active=1 ORDER BY siteName")->result();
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
        return $this->db->query("SELECT name FROM drp_shipvia ")->result();
    }

    public function loadTerms() {
        return $this->db->query("SELECT * FROM termslist ")->result();
    }

    public function loadCheakBy() {
        return $this->db->query("SELECT `empName` AS 'name' FROM emp_tbl ")->result();
    }

    public function loadByer() {
        return $this->db->query("SELECT cusName,cusInitial FROM cusref ")->result();
    }

    public function getDataTblOtherDetails() {
        $sbName2 = $this->input->post('cmbSelectVal');
//        $result = $this->db->query("Select * From edititemlist1 Where subName2='$sbName2'")->result();
        $result = $this->db->query("SELECT
                                edititemlist2.*,
                                edititemlist1.*
                            FROM
                                `edititemlist2`
                                JOIN `edititemlist1` 
                                    ON (`edititemlist2`.`id` = `edititemlist1`.`id`)
                                    WHERE `edititemlist1`.`subName2`='$sbName2';")->result();
//        echo json_encode($result);
    }

    public function insert_ImportExcelData() {
        
        $iscustomerExist = '';

        //        $file = './files/test.xlsx';
        $file = './assets/uploads/Invoice_' . $_SESSION['session_user_data']['userName'] . '.xlsx';

//========================== get first row only
        $objReader = PHPExcel_IOFactory::createReaderForFile($file);
        $objPHPExcel = $objReader->load($file);
//
        $headerDescription = $objPHPExcel->getActiveSheet()->getCellByColumnAndRow('A', 1)->getValue();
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




        $headerCount = (int) count($data['header']);
        $valuecount = (int) count($data['values']);
        $arrlength = (int) ($headerCount + $valuecount) + 2;

        $dataArray = $data['values'];

//        echo '<pre>';
//         echo 'header';echo '<br>'; 
//        echo $headerCount;
//        echo '<br>';
//        echo $valuecount;
//        echo 'zxczxc';
//        
//        print_r($data['values']);
//        echo $arrlength;
//        exit();
//        echo 'name';
//                        echo '<br>';
//                exit('safa'); 

        $this->db->trans_start();
        
        for ($i = 4; $i <= $arrlength; $i++) {
//            echo 'name';
//                        echo '<br>';

            if ((array_key_exists('A', $dataArray[$i]) && !empty($dataArray[$i]['A'])) &&
                    (array_key_exists('C', $dataArray[$i]) && !empty($dataArray[$i]['C'])) &&
                    (array_key_exists('D', $dataArray[$i]) && !empty($dataArray[$i]['D'])) &&
                    (array_key_exists('E', $dataArray[$i]) && !empty($dataArray[$i]['E'])) &&
                    (array_key_exists('F', $dataArray[$i]) && !empty($dataArray[$i]['F'])) &&
                    (array_key_exists('G', $dataArray[$i]) && !empty($dataArray[$i]['G'])) &&
                    (array_key_exists('H', $dataArray[$i]) && !empty($dataArray[$i]['H'])) &&
                    (array_key_exists('I', $dataArray[$i]) && !empty($dataArray[$i]['I'])) &&
                    (array_key_exists('K', $dataArray[$i]) && !empty($dataArray[$i]['K']))
            ) {
//                if (array_key_exists('C', $dataArray[$i]) && !empty($dataArray[$i]['C'])) {


                $VAT = $dataArray[$i]['K'];     //VAT
                $total = $dataArray[$i]['C'];
                $customer = rtrim($dataArray[$i]['A']);
//                    echo $customer;
//                    echo '<br>';
//                    exit('dvfs');
//     echo '<pre>';
//        print_r($dataArray);
//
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

                  
                $EPF = 0;
                $SAL = 0;
                $ETF = 0;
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
                $totalAmount = $EPF + $SAL + $ETF;
                $this->excelInvoice_save4($VAT, $totalAmount);

//                } else {
//                    continue;
//                }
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
            'date' => date('Y-m-d H:i:s'),
            'status' => '',
            'username' => $_SESSION['session_user_data']['userName'],
            'datetime' => date('Y-m-d H:i:s'),
            'crate' => $_SESSION['session_user_data']['rate'],
            'memo' => '',
            'up_date' => date("Y-m-d h:i:s"),
//            'class' => $this->input->post('class'),
//            'cancellingStatus' => $closed,
        );
        $this->db->insert('invoice1', $data1);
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
            'acc'=>'A/ R',//Account Receivable
            'format' => 'Invoice',
        );
        $this->db->insert('invoice2', $data2);
    }

    public function excelInvoice_save3($rate, $item, $headerDescription) {
        $data = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->invoiceMax_serial,
            '0_item_code' => $item,
            '1_des' => $headerDescription,
            '2_qty' => 1,
            '3_rate' => $rate,
            '4_amount' => $rate, //2_qty  *  4_amount = 4_amount -- theire for i 
            '5_dis_rate' => '',
            '6_discount' => '',
            '7_sub_tot' => $rate,
            '13_class' => '',
            '15_unit' => '',
            '16_site' => '',
            'item' => $item,
            'type' => '',
        );

        $this->db->insert('invoice3', $data);
    }

    public function excelInvoice_save4($vat, $total) {
//        $vatprsent_amount = (0.11 * $total);
        $total_with_presnt = ($total * 0.11 );
        $total_with_presnt = $total_with_presnt + $total;

        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->invoiceMax_serial,
            'qty' => '',
            'amount' => (float) $total,
            'discount' => '',
            'subTotal' => (float) $total,
            'taxAmount' => (float) $total,
            'totalAmount' => (float) $total,
            'cmb1' => 11,
            'cmb2' => '',
            'totalAmount1' => (float) 0.00,
            'totalAmount2' => (float) $total,
            'totalAmount3' => (float) $vat,
            'totalAmount4' => (float) $total_with_presnt,
            'NBT_Tot' => '',
        );
        $this->db->insert('invoice4', $data4);
    }

    public function insertCustomer($customer) {
        $id = 0;
//        $this->db->trans_start();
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
//        $this->db->trans_complete();
    }

    public function insertData() {
//        $this->load->model('User_Permission_model');
//        $formName = 'invoice';
//        $userName = $_SESSION['session_user_data']['userName'];
//        $savePermision = $this->User_Permission_model->save_permission($userName, $formName);
//        $txtTaxRate = $this->input->post('rate');
//        $serialNo = $this->input->post('serialno');
//        $venderName = $this->input->post('venName');
/*
        $date1=date_create(date("Y-m-d"));
        $date2=date_create($this->input->post("date"));
        $diff=date_diff($date1,$date2);
        $diff    =    (float)($diff->format("%R%a"));
        if($diff<0){
            die("You cannot backdate the date");
        }*/

        $this->db->trans_start();

        $this->load->model("Form_calc_validate");
        $validate   =   $this->Form_calc_validate->validate_invoice_save();

        $this->save1();
        $this->save2();
        $this->save3();
        $this->save4();

        // $this->deleteLoadedPI($this->input->post('serialno'),$_SESSION['session_user_data']['userName']);

     // $p=$this->input->post("piinvoiceid");
        
        if($this->input->post("piinvoiceid")!=""){
        
            $this->updatePIInvoice(); 
            
        }else
        if($this->input->post("joborderid")!=""){
            $this->updateJobOrder();  
        }else if($this->input->post("jobticketid")!=""){
            $this->updateJobTicket(); 
            
        }
        

        // $lastID = $this->db->query("SELECT next_id FROM SerialType WHERE type = 'invoice'")->row()->next_id;
        // $nxtID = $lastID + 1;
        // $whereArr=array(
        //     'type'=>'invoice'
        // );
        // $data_2=array(
        //     'next_id'=>$nxtID
        // );
        // $this->db->update('SerialType', $data_2,$whereArr);
       

        return $this->db->trans_complete();
    }

   /* public function updateJobOrder(){
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        for ($i = 0; $i < $numRow ; $i++) {
            $up = $this->input->post('up' . $i);

            $item = $this->input->post('itemCode_se' . $i);
            
            if($item!="" OR $item!=null){
           

            
             $unitm  =$this->input->post('unit_se' . $i);
              $qty   =   (double) str_replace(',', '', $this->input->post('qty_txt' . $i));
//             echo "UPDATE joborder3 SET isTranferredToInvoice=(isTranferredToInvoice+$qty) WHERE up=$up";
             echo $this->db->query("UPDATE joborder3 SET isTranferredToInvoice=isTranferredToInvoice-$qty WHERE up=$up");
             $datas =   array("item"=>$item,
                              "itemup"=>$up,
                               "grntype"=>"JOBORDER",
                                "date"=>date("Y-m-d"),
                                "joborderid"=>$this->input->post("joborderid"));
             $this->db->insert("jobordertoinvoice",$datas);
            }
            
        }
        
    }*/
	
	 public function updateJobOrder(){
    $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');
         $serial2 = $this->input->post('serialno');
         $serial2 = $this->serialNoNew;

        $prUp = '';
        for ($i = 0; $i < $numRow ; $i++) {
            $up = (int)$this->input->post('up' . $i);
            $up =   $this->db->escape($up);
            $item = $this->input->post('itemCode_se' . $i);
            
            if($item!="" OR $item!=null){
           

            $jobid=$this->db->escape($this->input->post("joborderid"));
             $unitm  =$this->input->post('unit_se' . $i);
              $qty   =   (double) str_replace(',', '', $this->input->post('qty_txt' . $i));

             $this->db->query("UPDATE joborder1 SET isTransferedToInvoice=1 WHERE serialNo=$jobid");
                
		   $datas =   array("item"=>$item,
                              "jbup"=>$up, 
                               "trType"=>"JOBORDER",
                                "transferDate"=>date("Y-m-d"),
                                "jbID"=>$this->input->post("joborderid"),
                                "inID"=>$serial2,
                                "qty"=>$qty
								
								);
                
             $this->db->insert("job_order_invoice",$datas);
            }
            
        }
        }
	
	public function updateJobTicket(){
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        for ($i = 0; $i < $numRow ; $i++) {
            $up = (int)$this->input->post('up' . $i);
            $up =   $this->db->escape($up);
            $item = $this->input->post('itemCode_se' . $i);
            
            if($item!="" OR $item!=null){
           

            $jobid=$this->db->escape($this->input->post("jobticketid"));
             $unitm  =$this->input->post('unit_se' . $i);
              $qty   =   (double) str_replace(',', '', $this->input->post('qty_txt' . $i));
//             echo "UPDATE joborder3 SET isTranferredToInvoice=(isTranferredToInvoice+$qty) WHERE up=$up";
            $this->db->query("UPDATE jobticket_items SET qtyToTransfered=qtyToTransfered-$qty WHERE id=$up");
                
             $this->db->query("UPDATE jobticket_header SET isTransferedToInvoice=1 WHERE id=$jobid");
                
             $datas =   array("item"=>$item,
                              "itemup"=>$up,
                               "grntype"=>"JOBTICKET",
                                "date"=>date("Y-m-d"),
                                "jobticketid"=>$this->input->post("jobticketid"));
                
             $this->db->insert("jobtickettoinvoice",$datas);
            }
            
        }
        
    }
	
	public function updatePIInvoice(){
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');
        $serial2 = $this->input->post('serialno');

        $prUp = '';
        for ($i = 0; $i < $numRow ; $i++) {
            $up = $this->input->post('up_' . $i);
            // $up =   $this->db->escape($up);
            $item = $this->input->post('itemCode_se' . $i);
            
            if($item!="" OR $item!=null){
           

            $jobid=$this->db->escape($this->input->post("fob"));
             $unitm  =$this->input->post('unit_se' . $i);
              $qty   =   (double) str_replace(',', '', $this->input->post('qty_txt' . $i));
                $amount = (float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
//             echo "UPDATE joborder3 SET isTranferredToInvoice=(isTranferredToInvoice+$qty) WHERE up=$up";
            //$this->db->query("UPDATE performainv3 SET qtyToTransfered=qtyToTransfered-$qty WHERE up=$up");
              //  echo "UPDATE performainv3 SET qtyToTransfered=qtyToTransfered-$qty WHERE id=$up";
				
				
             $this->db->query("UPDATE performainv1 SET isTransferedToInvoice=1 WHERE serialNo=$jobid ");
                
            // $datas =   array("item"=>$item,
             //                 "itemup"=>$up,
               //                "grntype"=>"PERFORMAINVOICE",
                 //               "date"=>date("Y-m-d"),
                   //             "piserial"=>$this->input->post("piinvoiceid"));
                
           //  $this->db->insert("pitoinvoice",$datas);
           echo $up.'<br>';
		   $datas =   array("item"=>$item,
                              "piup"=>$up,
                               "trType"=>"PERFORMAINVOICE",
                                "transferDate"=>date("Y-m-d"),
                                "piId"=>$this->input->post("fob"),
                                "invoiceid"=>$this->serialNoNew,
                                "qty"=>$qty,
								"amount"=>$amount,
								);
                print_r($datas);
             $this->db->insert("pi_transfer",$datas);
            }
            
        }
        // exit();
    }
    
    
    public function deleteData($id) {
        $this->db->trans_start();
        $this->delete6($id);
        $this->delete6_memorize_schedule($id); // 2023/01/25 - MASC000067
        $this->delete4($id);
        $this->delete3($id);
        $this->delete2($id);
        $this->delete1($id);
        return $this->db->trans_complete();
    }
    
    public function delete4($id){
		$id2=$this->db->escape((int)$id);
		$serialNo=$this->db->query("SELECT serialNo FROM invoice1 WHERE id=$id2")->result();
            $where['id'] = $id;
            $this->db->delete('invoice4', $where);
		$this->delAudit1($serialNo[0]->serialNo);
    }
    
    public function delete3($id){
            $where['id'] = $id;
            $this->db->delete('invoice3', $where);
    }
    
    public function delete2($id){
            $where['id'] = $id;
            $this->db->delete('invoice2', $where);
    }
    
    public function delete1($id){
            $where['id'] = $id;
            $this->db->delete('invoice1', $where);
    }

    // 2023/01/25 - MASC000067
    public function delete6($id){
        $where['mid'] = $id;
        $this->db->delete('invoice6', $where);
    }

    // 2023/01/25 - MASC000067
    public function delete6_memorize_schedule($id){

        $serialNo = $this->db->query("SELECT serialNo FROM invoice1 WHERE id = $id")->result();
        $serialNo = $serialNo[0]->serialNo;

        $where['serialNo'] = $serialNo;
        $where['status'] = 0;
        $this->db->delete('memorized_invoice_list', $where);
    }
    
    public function updateData() {

//        $this->load->model('User_Permission_model');
//        $formName = 'pr';
//        $userName = $_SESSION['session_user_data']['userName'];
//        echo 'zsdgdgsdgsdgsdgsdddddddddddddddd';
//        exit();
//        $savePermision = $this->User_Permission_model->save_permission($userName, $formName);

/*
        $date1=date_create(date("Y-m-d"));
        $date2=date_create($this->input->post("date"));
        $diff=date_diff($date1,$date2);
        $diff    =    (float)($diff->format("%R%a"));
        if($diff<0){
            die("You cannot backdate the date");
        }
*/

        $this->db->trans_start();
        $this->update1();
        $this->update2();
        $this->update3();
        $this->update4();
        return $this->db->trans_complete();
    }

    public function update1() {
//         echo 'zsdgdgsdgsdgsdgsdddddddddddddddd';
//        exit();
        $this->id = $this->input->post('id');
//        $ggg =$this->input->post('venName');
//        echo $ggg ;
//        echo 'jkvgli,bnnkuy';
//        exit();

        $state = $this->input->post('status');
//        $id = $this->input->post('status');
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
            'voidStatus' => $this->input->post('voidStatus'),
//            'cancellingStatus' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
        );
		$this->upAudit1();
        $this->db->where('id', $this->id);
        $this->db->update('invoice1', $data);
    }

    public function update2() {
        $this->id = $this->input->post('id');
        $dueDT = $this->input->post('duedate'); // ($var > 2 ? true : false); 
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = '' ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}
        $byer = $this->input->post('byer');if(empty($byer) || $byer==""){$byer=NULL;}

        $data2 = array(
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
            'rate' => $this->input->post('rate'),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $this->input->post('cmbAccount'),
            'make_model' => $this->input->post('make_model'),
            'chasis_no' => $this->input->post('chasis_no'),
            'engine_no' => $this->input->post('engine_no'),
            'year_of_manuf' => $this->input->post('year_of_manuf'),
            'next_service_date' => $this->input->post('txtNextServDate'),
            'LastMileage' => $this->input->post('LastMileage'),
            'vehicle_color'=>$this->input->post('vehicle_color'),
            'prev_Mileage'=>$this->input->post('prev_Mileage'),
//            'format' => 'Invoice',
        );
        $this->db->where('id', $this->id);
        $this->db->update('invoice2', $data2);
    }

    public function update3() {
        $this->id = $this->input->post('id');
        $numRow = $this->input->post('rowCount');

        $prUp = '';
        for ($i = 0; $i < $numRow-1 ; $i++) {
            $up = $this->input->post('up' . $i);
//            echo '<pre>'; echo $up;    exit();  
            if ($up == '') {
                $prUp = 'insert';
            } else {
                $prUp = 'update';
            }

            $item = $this->input->post('itemCode_se' . $i);
            
//            if($item!="" OR $item!=null){
           

            
             $unitm  =$this->input->post('unit_se' . $i);
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;          
             $numQty     =   (double) $this->input->post('qty_txt' . $i);
             $unitQty   =   $numQty;
            $result = $this->db->query("SELECT
                                        edititemlist2.*,
                                        edititemlist1.*
                                    FROM
                                        `edititemlist2`
                                        JOIN `edititemlist1` 
                                            ON (`edititemlist2`.`id` = `edititemlist1`.`id`)
                                            WHERE `edititemlist1`.`subName2`='$item';

                                            ")->result();

            $realRate   =   (float) str_replace(',', '', $this->input->post('rate_txt' . $i));
            if(isset($result[0])){
            $unitOfMeasure    =   $result[0]->unitOfMesher;
            if($unitOfMeasure!="" AND $unitOfMeasure!= null){
            $realUM           =   $this->db->query("SELECT * FROM `unit_mearsure2` WHERE NAME='$unitOfMeasure' AND abbreviation='$unitm'")->result();
            if(isset($realUM[0])){
            if($realUM[0]->rate!=""){
            $numQty=     $numQty*$realUM[0]->rate;
            $realRate   =   (float) str_replace(',', '', $this->input->post('rate_txt' . $i))/(float)$realUM[0]->rate;
            }
            }
            }
            }
            
            if (substr_count($item, ':') > 0) {
                $itemCode = substr($item, strrpos($item, ':') + 1);
            } else {
                $itemCode = $item;
            }
//            echo '<pre>'; echo $itemCode;    exit();   
//(int) str_replace(',', '',   $this->input->post('totAmout_td' . $i))
            if ($prUp == 'update') {
				if (!empty($item)) {


                    $itemDataNew   =   $this->db->select("*")->from("edititemlist1")->where("subName2",$item)->get()->result();
                    $type       =   $itemDataNew[0]->itemType;

                    $trup=$up;
					$itemdata=$this->db->query("SELECT invoice3.`item`,invoice3.`7_sub_tot` AS amount FROM invoice3 WHERE invoice3.`up`=$up")->result();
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
                        '2_qty' => $numQty,
                        '3_rate' => $realRate,
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                        '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                        '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        'qtyToTransfered' => (float) str_replace(',', '', $this->input->post('qty_txt' . $i)),
                        'item' => $item,
                        'type' => $type,
                          'unitMqty'=>$unitQty,
                        'unitMrate'=>(float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                    );
//                echo '<pre>'; echo '<pre>';exit('SDF');  
                    $where['up'] = $up;

                    $this->db->update('invoice3', $data, $where);
					$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
                               // echo "SELECT edititemlist2.`inventyAccount` FROM edititemlist2 WHERE edititemlist2.`itemName`=$item2";
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
                                if(isset($account[0])){}else{$account[0]->inventyAccount="";}
				$this->upAudit2($trup,$account[0]->inventyAccount,$amount,$item,$up1,$up2,$up3);
                } else {
                    $this->delSerial($up,$i);
                     $this->db->delete('invoice3', array('up' => $up));

					 $this->upAudit3($up,"","","","","","");
                }
            } else {
                if (!empty($item)) {
                    $itemDataNew   =   $this->db->select("*")->from("edititemlist1")->where("subName2",$item)->get()->result();
                    $type       =   $itemDataNew[0]->itemType;

                    $data = array(
                        'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => $numQty,
                        '3_rate' => $realRate,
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
                        'qtyToTransfered' => (float) str_replace(',', '', $this->input->post('qty_txt' . $i)),
                        '16_site' => $this->input->post('site_se' . $i),
                        //                '17_job'
                        //                '18_other1'
                        //                '19_other2'
                        //                '20_other3'
                        //                '21_other4'
                        //                '22_date1'
                        //                '23_date2'
                        'type' => $type,
                        'item' => $item,
                        'unitMqty'=>$unitQty,
                        'unitMrate'=>(float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                        
                            //                'pass_po_no'
                            //                'type'
                            //                'jobUp'
                            //                'jobQty'
                    );
//                echo '<pre>'; echo '<pre>';exit('SDF');  
                    $this->db->insert('invoice3', $data);
					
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

//        }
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
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
             'footer_cmb'=>$this->input->post('site'),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
        );
//        echo '<pre>';
//        print_r($data4);
//        exit();
        try {
            $where['id'] = $this->id;
            $this->db->update('invoice4', $data4, $where);
			$this->finalizeAudit();
        } catch (Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }


    public function delSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->del_serial_out($itemName,$serialList,$serialSite,$up,"INVOICE");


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
		//$this->serialNoNew="INVOICE/".($this->serialNoNew[0]->max_id+1);

		$this->serialNoNew=$this->Form_serial_model->getRealSerialNumber("Invoice");
		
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
            'cancellingStatus' => $closed,
            'voidStatus' => $this->input->post('voidStatus'),
        );
        $this->db->insert('invoice1', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
		$this->saveAudit1();
    }

    public function save2() {

        $AccountName = $this->input->post('cmbAccount');
       // $accountTyp = $this->input->post('cmbAccount');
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
        } elseif ($format == 'job_order') {
            $frmName = 'Job order';
        } else {
            $frmName = 'Dispatch Note';
        }
        $pino   =   $this->input->post('pi_no');
        if(empty($pino)){
            $pino   =   null;
        }

        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);

        $orderBy = $this->input->post('orderBy');if(empty($orderBy) || $orderBy==""){$orderBy=NULL;}
        $chackedBy = $this->input->post('chackedBy');if(empty($chackedBy) || $chackedBy==""){$chackedBy=NULL;}
        $byer = $this->input->post('byer');if(empty($byer) || $byer==""){$byer=NULL;}

        $data2 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->serialNoNew,
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('joborderid'),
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
            'acc' => $AccountName,
            'format' => $frmName,
            'pi_no' => $pino,
            'make_model' => $this->input->post('make_model'),
            'chasis_no' => $this->input->post('chasis_no'),
            'engine_no' => $this->input->post('engine_no'),
            'year_of_manuf' => $this->input->post('year_of_manuf'),
            'next_service_date' => $this->input->post('txtNextServDate'),
            'LastMileage' => $this->input->post('LastMileage'),
            'jobCard_no' => $this->input->post('job_no2'),
            'vehicle_color'=>$this->input->post('vehicle_color'),
            'prev_Mileage'=>$this->input->post('prev_Mileage'),
        );

        try {
            $this->db->insert('invoice2', $data2);
        } catch (Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function save3() {
//        $this->
        $numRow = $this->input->post('rowCount');
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $AccountI="";
        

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

            if($item!="" OR $item!=null){
           

            
             $unitm  =$this->input->post('unit_se' . $i);
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;          
             $numQty     =   (float) $this->input->post('qty_txt' . $i);
             $unitQty   =   $numQty;
            $result = $this->db->query("SELECT
                                        edititemlist2.*,
                                        edititemlist1.*
                                    FROM
                                        `edititemlist2`
                                        JOIN `edititemlist1` 
                                            ON (`edititemlist2`.`id` = `edititemlist1`.`id`)
                                            WHERE `edititemlist1`.`subName2`='$item';

                                            ")->result();
            $realRate   =   (float) str_replace(',', '', $this->input->post('rate_txt' . $i));
             if(isset($result[0])){
            $unitOfMeasure    =   $result[0]->unitOfMesher;
            if($unitOfMeasure!="" OR $unitOfMeasure!= null){
            $realUM           =   $this->db->query("SELECT * FROM `unit_mearsure2` WHERE NAME='$unitOfMeasure' AND abbreviation='$unitm'")->result();
            if(isset($realUM[0])){
            if($realUM[0]->rate!=""){
            $numQty=     $numQty*$realUM[0]->rate;
            $realRate   =   (float) str_replace(',', '', $this->input->post('rate_txt' . $i))/(float)$realUM[0]->rate;
            }
            }
            }
             }
            
            if (substr_count($item, ':') > 0) {
                $itemCode = substr($item, strrpos($item, ':') + 1);
            } else {
                $itemCode = $item;
            }
//            echo '<pre>'; echo $itemCode;    exit();          

                $itemData   =   $this->db->select("*")->from("edititemlist1")->where("subName2",$item)->get()->result();
                $type       =   $itemData[0]->itemType;

            if (!empty($item)) {
                $data = array(
                    'id' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    '0_item_code' => $itemCode,
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => $numQty,
                    '3_rate' => $realRate,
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
                    'pass_pi_up' => $this->input->post('up' . $i),
//                '17_job'
//                '18_other1'
//                '19_other2'
//                '20_other3'
//                '21_other4'
//                '22_date1'
//                '23_date2'
                    'item' => $item,
//                'pass_po_no'
                    'type' => $type,
                        'qtyToTransfered' => (float) str_replace(',', '', $this->input->post('qty_txt' . $i)),
                     'unitMqty'=>$unitQty,
                    'unitMrate'=>(float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
//                'jobUp'
//                'jobQty'
                );
//                echo '<pre>'; echo '<pre>';exit('SDF');                
                try {
                    $this->db->insert('invoice3', $data);
					$trup= $this->db->insert_id();

                    $loadtype = $this->input->post("loadSelect");
                    $grid_up        =   $this->input->post("up_grid". $i);
                    $grid_serial    =   $this->input->post("up_serial". $i);

                    if($loadtype=='Estimate'){
                        if(!empty($grid_up)){
                            $dataEst   =   [
                                    'item'=>$item,
                                    'transferDate'=>date("Y-m-d H:i:s"),
                                    'qty'=>$this->input->post('qty_txt' . $i),
                                    'invoiceid'=>$this->serialNoNew,
                                    'invup'=>$trup,
                                    'estId'=>$grid_serial,
                                    'estup'=>$grid_up,
                                    'trType'=>'Estimate to Invoice',
                            ];
                            $this->db->insert("estimate_transfer",$dataEst);
                        }
                    }

                    $poLoadPr = $this->input->post('jb_up' . $i);
                    if (!empty($poLoadPr)) {//up
                        $data_po_pr = array(
                            'item' => $this->input->post('itemCode_se' . $i),
                            'date' => date("Y-m-d h:i:s"),
                            'jb_up' => $this->input->post('jb_up' . $i),
                            'jb_serial' => $this->input->post('jb_serial' . $i),
                            'inv_serial' =>$this->serialNoNew,

                            'qty' => $this->input->post('qty_txt' . $i),
                            'amount' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),

                        );
                        $this->db->insert('jb_to_inv', $data_po_pr);
                    }

                    
				$item2=$this->db->escape($item);
				$amount=(float) str_replace(',', '', $this->input->post('totAmout_td' . $i));
				$account=$this->db->query("SELECT edititemlist2.`inventyAccount` FROM edititemlist1 INNER JOIN edititemlist2 ON edititemlist1.`id`=edititemlist2.`id` WHERE edititemlist1.`subName2`=$item2")->result();
				if(isset($account[0])){}else{$account[0]->inventyAccount="";}
				$this->saveAudit2($trup,$account[0]->inventyAccount,$amount,$item);
                } catch (Exception $ex) {
                    echo $ex->getMessage();
                    exit();
                }
                
                
                
                
                
            } else {
//                break;
                continue;
            }
        }
    }
    }


    public function saveSerial($up,$i){
        $itemName       =   $this->input->post('itemCode_se' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post('site_se' . $i);
        $date           =   $this->input->post('date');

        $this->load->model("Serial_add_model");
        $result =   $this->Serial_add_model->save_serial_out($itemName,$serialList,$serialSite,$up,"INVOICE",null,$date,$this->serialNoNew);

    }

    public function save4() {
        $accountTyp = $this->input->post('cmbAccount');
        $serial1="";
        $serial2 = $this->input->post('serialno');
        $AccountI="";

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
//            'totalAmount1' => (float) str_replace(',', '', $nbt),
//            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
//            'totalAmount3' => (float) str_replace(',', '', $vat),
//            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
                'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'footer_cmb'=>$this->input->post('site'),
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
        );
        try {
            $this->db->insert('invoice4', $data4);
        } catch (Exception $ex) {
            echo $ex->getMessage();
            exit();
        }
    }

    public function getVenderOtherDetails() {
        $currncy = $this->input->post('currncy');
//        echo $currncy ;
//                exit();
        $usr =$this->db->escape($this->input->post('user'));
        $userDetails = array();
//        $vender = $this->db->query("SELECT * FROM customerlist1 WHERE cusName ='$usr'")->result();
        $venDetails = $this->db->query("SELECT c1.contact,`carancy`,  crr.`rate` AS rate,c1.`address` AS address,c1.shippedFrom AS shipAddress,c2.`terms` AS terms,t.`S_NetDue` AS due, vender3.`CreditLimit`,c2.rep
                                                                                FROM `vender1` c1		
                                                                                INNER JOIN vender3
                                                                                INNER JOIN `vender2` c2 ON c1.`cusnum`=c2.`cusnum`
                                                                                LEFT JOIN  `termslist` t ON c2.`terms`=t.`terms`  
                                                                                LEFT JOIN curancyedit crr ON c2.`carancy` =crr.`curanSymble`
                                                                                WHERE vender3.`cusnum`=c1.`cusnum` AND c1.`cusName`  = $usr")->result();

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

    public function GenarateSerialNo4() {
        $serial = $this->db->query("SELECT * FROM svatinvoice_serialNo WHERE `type`='SVAT';")->result();
        //$this->invoiceMax_serial = ($serial[0]->serialNo + 1);
        return $serial;
    }
    
    public function GenarateSerialNo() {
        $serial = $this->db->query("Select MAX(id) AS max_id from invoice1")->result();
        $this->invoiceMax_serial = ($serial[0]->max_id + 1);
        return $serial;
    }
    
     public function GenarateSerialNo2() {
        return $this->db->query("Select MAX(id) AS max_id from deliverynotes_1")->result();
    }

    public function GetselectUpdateSave1($id) {
        return $this->db->query("SELECT * FROM invoice1 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave2($id) {
        return $this->db->query("SELECT * FROM invoice2 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateSave3($id) {
        $mainsite   =   $this->db->query("SELECT * FROM invoice4 WHERE `id`='$id'")->result();
        $mainsite   =   $mainsite[0]->footer_cmb;
        // $res = $this->db->query("SELECT `up`, `id`, `serialNo`, `unitMqty`,`unitMrate`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type` , `pass_pi_no`, `pass_pi_up` , `transfer_NO`,`pass_grn_no`,`pass_grn_up`,`pass_job_no`,`pass_job_up`,`pass_job_qty`,`companylist`,`lenth`,`weight`,`AREA`,`re_qty`,`qty_for_display`,`grid_index`, `qtyToTransfered`        FROM `invoice3` WHERE `id`='$id'");
        $res = $this->db->query("SELECT `up`, invoice3.`id`, `serialNo`, `unitMqty`,`unitMrate`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type` , `pass_pi_no`, `pass_pi_up` , `transfer_NO`,`pass_grn_no`,`pass_grn_up`,`pass_job_no`,`pass_job_up`,`pass_job_qty`,`companylist`,`lenth`,`weight`,`AREA`,`re_qty`,`qty_for_display`,`grid_index`, `qtyToTransfered`    ,edititemlist1.serialized    
                                FROM `invoice3`
                                LEFT JOIN edititemlist1 ON edititemlist1.itemName = invoice3.item 
                                WHERE invoice3.`id`='$id'");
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
        return $this->db->query("SELECT * FROM invoice4 WHERE `id`='$id'")->result();
    }

    public function loadItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT e1.id, e1.subName,e1.subName2,e1.itemType,e1.serialized FROM edititemlist1 e1
                           
                            --  WHERE e1.`blacklisted` = '0' AND (ISNULL(e1.`fixassID`) OR fa.puinfo!='Used') 
                            WHERE ISNULL(e1.`fixassID`)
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
                $arrSubItem[$i]['serialized'] = $query[$i]->serialized;
            }
        }
        $arrSubItem['rowCount'] = $count;
//        echo '<pre>';print_r($arrSubItem['rowCount']);exit();     
        return $arrSubItem;
    }

    ///******Get all inactive and  active Items*******//
    public function loadAllItemCodeCmb() {
        $name = '';
        $result = $this->db->query("SELECT e1.id, e1.subName,e1.subName2,e1.itemType,e1.`blacklisted` AS blacklisted,e1.serialized FROM edititemlist1 e1
                             LEFT JOIN `fixass` fa ON fa.`id` = e1.`fixassID`
                             WHERE (ISNULL(e1.`fixassID`) OR fa.puinfo!='Used') 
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
//    public function get_newID(){
//        $account=$this->input->post('account_name');
////        exit($account);
//        $result=  $this->db->query("SELECT ca.`subName`,ca.`id`,ca.`subName2`,ca.`startingIdx`,ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountName`= '$account' AND ca.`accountType`='Account Receivable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC ")->result();
//        
//        echo json_encode($result);
//    }
    public function loadAccountCmb() {
        $name = '';
        $result = $this->db->query("SELECT ca.`subName`,ca.`subName2`,ca.`startingIdx`,ca.`accountName` FROM `chartaccount` ca INNER JOIN `curancyedit` ce ON ce.`curanSymble`=ca.`currency` WHERE ca.`accountType`='Account Receivable' ORDER BY SUBSTRING_INDEX(ca.subName2 ,':',0) ASC,SUBSTRING_INDEX(ca.subName2 ,':',1) ASC, SUBSTRING_INDEX(ca.subName2 ,':',2) ASC, SUBSTRING_INDEX(ca.subName2 ,':',3) ASC , SUBSTRING_INDEX(ca.subName2 ,':',4) ASC");
       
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

//    public function saveByearPopup() {
//        $name = $this->input->post('txtByer');
//        $exist = $this->db->query("SELECT `cusName` FROM `cusref` WHERE `name`='$name'");
//        $count = $exist->num_rows();
//        if ($count > 0) {
//            echo 'exist';
//        } else {
//            $data = array(
//                'cusName' => $this->input->post('txtByer'),
//                'cusInitial'=>$this->input->post('cdByer'),
//            );
//
//            try {
//                $Result = $this->db->insert('cusref', $data);
//            } catch (Exception $ex){
//                echo $ex->getMessage();
//                exit();
//            }
//            if (!empty($Result)) {
//                echo 'TRUE';
//            } else {
//                echo 'FALSE';
//            }
//        }
//    }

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

        $cuslim = '';
        if ($cuslim == '') {
            $cuslim = '0';
        } else {
            $cuslim = $this->input->post('creadit_lim');
        }

        // $cuslim = 0;
        // if ($cuslim == '') {
        //     $cuslim = 0;
        // } else {
        //     $cuslim = $this->input->post('creadit_lim');
        // }

        $dup_code   =   $this->db->query("SELECT cc FROM vender1 WHERE cc=".$this->db->escape($this->input->post('code')))->result();

        if(count($dup_code)>0){
            die("CC DUPLICATE");
        }

        $customer_type = $this->input->post('customer_type');
        if(empty($customer_type) || $customer_type==""){$customer_type=NULL;}

        $data1 = array(
            'cusName' => $this->input->post('cus'),
            'companyName' => $this->input->post('companyName'),
//            'gender' => $this->input->post('gender'),
            'phone' => $this->input->post('phone'),
            'workPhone' => $this->input->post('wPhone'),
            'mobile' => $this->input->post('mobile'),
            'contact' => $this->input->post('contact'),
            'webSite' => $this->input->post('web'),
            'fax' => $this->input->post('fax'),
            'email' => $this->input->post('email'),
            'ccEmail' => $this->input->post('ccEmail'),
            'address' => $this->input->post('address'),
            'shippedFrom' => $this->input->post('shipped_mdtxt'),
            'cc' => $this->input->post('code'),
            'priceLevel' => $this->input->post('price_level'),
//            'br_no' => $this->input->post('br_no'),
            'printOnCheck' => $this->input->post('printName'),
            'customer_type' => $customer_type,
        );
        $this->db->insert('vender1', $data1);
        $id = $this->db->insert_id();

        $data2 = array(
            'cusnum' => $id,
            'terms' => $this->input->post('terms'),
            'carancy' => $this->input->post('currency'),
            'rep' => $this->input->post('repName'),
        );
        $this->db->insert('vender2', $data2);

        $checkCreditAging = $this->input->post('txtCreditAging');
        $creditAging = '';
        $creditAgingDate = '';
        if (!empty($checkCreditAging)) {
            $creditAging =  $this->input->post('txtCreditAging');
            $creditAgingDate = date('Y-m-d');
        } else {
            $creditAging =  '0';
            $creditAgingDate = NULL;
        }

        $data3 = array(
            'cusnum' => $id,
            'fild1' => $this->input->post('vatNo'),
            'fild2' => $this->input->post('satNo'),
            'CreditLimit' => $cuslim,
            'creditAging'=>$creditAging,
            'creditAgingDate'=>$creditAgingDate,
        );
        $this->db->insert('vender3', $data3);




        $Result = $this->db->trans_complete();

        if (!empty($Result)) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }
    
    //BY NUSHKY
    
    public function getInvoiceList2($user){
         return $this->db->query("SELECT invoice1.`serialNo`,invoice1.`id`,invoice1.`cusName` ,invoice4.`subTotal` FROM invoice1,invoice4 WHERE invoice4.`id`=invoice1.`id` AND invoice1.`cusName`='$user';")->result();
    }
    
     public function getJobOrder2($id){
         return $this->db->query("SELECT  `qtyToTransfered`,`up`, `id`, `serialNo`, `0_item_code` AS item_code_0, `1_des` AS des_1, `2_qty` AS qty_2, `3_rate` AS rate_3, `4_amount` AS amount_4, `5_dis_rate` AS dis_rate_5, `6_discount` AS discount_6, `7_sub_tot` AS sub_tot_7, `8_NBT_Rate` AS NBT_Rate_8, `9_NBT_Amount` AS NBT_Amount_9 , `10_sub_tot2` AS sub_tot2_10, `11_tax_rate`  AS tax_rate_11, `12_tax_amo`  AS tax_amo_12, `13_class` AS class_13, `14_tot_amo` AS tot_amo_14, `15_unit` AS unit_15 , `16_site` AS site_16, `17_job` AS job_17, `18_other1` AS other1_18, `19_other2` AS other2_19 , `20_other3` AS other3_20, `21_other4` AS other4_21,  `22_date1` AS date1_22, `23_date2` AS date2_23 , `item`, `pass_po_no` , `type`       FROM invoice3 WHERE id='$id'")->result();
    }
    public function getJobOrder3($id){
         return $this->db->query("SELECT  *    FROM invoice1 WHERE id='$id'")->result();
    }
    
     public function getJobOrder4($id){
         return $this->db->query("SELECT  *    FROM invoice2 WHERE id='$id'")->result();
    }
    
     public function getJobOrder5($id){
         return $this->db->query("SELECT  *    FROM invoice4 WHERE id='$id'")->result();
    }

    public function customerPaymentHave($id){
        $result=$this->db->query("SELECT id FROM cuspayment2 WHERE Invoice_number='$id' AND payment<>0")->result();
        return count($result);
    }
    
    public function loadAll_ProformaInvoice() {
			return $this->db->query("SELECT performainv4.*,performainv1.* FROM `performainv1` INNER JOIN performainv4 WHERE performainv4.id=performainv1.`id`  ORDER BY performainv1.`id`")->result();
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
		$where['audit_type']='INVOICE';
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
            'audit_type' => 'INVOICE',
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
            'audit_type' => 'INVOICE',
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
            'audit_type' => 'INVOICE',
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
		$itemData=$this->db->query("SELECT invoice1.cusName,invoice4.totalAmount4 FROM invoice1 INNER JOIN invoice4 ON invoice4.id=invoice1.id WHERE invoice1.serialNo=$serialNo ")->result();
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
            'audit_type' => 'INVOICE',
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
            'audit_type' => 'INVOICE',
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
            'audit_type' => 'INVOICE',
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
		$where['audit_type']='INVOICE';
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
  
        public function getTelephoneno($tp) {

        
        $query=$this->db->query("SELECT phone FROM vender1 WHERE `cusName` = '$tp'");
         return $query->result();
    }
    
    public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }

    public function checkIsTransToDP_SRTN($id){


        $sql ="SELECT *,SUM(tblNew.trans_totQty) AS allTrns,SUM(tblNew.inv3_totQty) AS allInvQty FROM (
                SELECT SUM(IF(ISNULL(its.`qty`),0,its.`qty`)) AS trans_totQty, SUM(inv3.`2_qty`) AS inv3_totQty FROM `invoice1` inv1
                INNER JOIN `invoice3` inv3 ON inv3.`id` = inv1.`id`
                LEFT JOIN `invoice_transfer_sr` its ON its.inID = inv1.`serialNo` AND its.inup =inv3.`up`
                WHERE inv1.`id` ='$id'
                ) AS tblNew";

        return $this->db->query($sql)->result();
    }

    // ========================================  2022/08/08 - Ja000589 ======================================== //

    function deleteLoadedPI($Invoice_serialNo, $userName){
        $this->db->where('invoice_serialNo', $Invoice_serialNo);
        $this->db->where('loaded_user', $userName);
        $this->db->delete('ready_pi_to_invoice');
    }
    
    // function deleteLoadedPI2($userName){
    //     $this->db->where('loaded_user', $userName);
    //     $this->db->delete('ready_pi_to_invoice');
    // }
    
    // ========================================  2022/08/08 - Ja000589 ======================================== //

    // ========================================  2022/08/08 - Ja000589 ======================================== //


    // ======================================== 2023/01/25 - MASC000067 ======================================== //
        public function save6(){

            $how_often_word = $this->input->post('memorize_how_often_word');
            if( $how_often_word=="Daily" ){ $how_often_number = 1; }
            else if( $how_often_word=="Weekly" ){ $how_often_number = 7; }
            else if( $how_often_word=="Monthly" ){ $how_often_number = 30; }
            else if( $how_often_word=="Yearly" ){ $how_often_number = 365; }

            $data6 = array(
                'mid' => $this->lastInsertID_,
                'serialNo' => $this->serialNoNew,
                'name' => NULL,
                'type' => NULL,
                'how_often_word' => NULL,
                'username' => NULL,
                'datetime' => NULL,
                'how_often_number' => NULL,
                'start_date' => NULL,
                'end_date' => NULL
            );

            try{
                $this->db->insert('invoice6', $data6);
            }catch(Exception $e){
                return $e->getMessage();
                exit();
            }
    
        }

    public function Memorize(){

        // try{

        //     $this->db->trans_start();

            $form_id = $this->input->post('form_id');
            $serialNo = $this->input->post('serialNo');

            $how_often_word = $this->input->post('memorize_how_often_word');
            if( $how_often_word=="Daily" ){ $how_often_number = 1; }
            else if( $how_often_word=="Weekly" ){ $how_often_number = 7; }
            else if( $how_often_word=="Monthly" ){ $how_often_number = 30; }
            else if( $how_often_word=="Yearly" ){ $how_often_number = 365; }
            else if( $how_often_word=="Never" ){ $how_often_number = 0; }

            $data6 = array(
                // 'mid' => (int) $this->input->post('form_id'),
                // 'serialNo' => $this->input->post('serialNo'),
                'name' => $this->input->post('memorize_name'),
                'type' => $this->input->post('memorize_type'),
                'how_often_word' => $how_often_word,
                'username' => $_SESSION['session_user_data']['userName'],
                'datetime' => date('Y-m-d H:i:s'),
                'how_often_number' => $how_often_number,
                'start_date' => $this->input->post('memorize_start_date'),
                'end_date' => $this->input->post('memorize_end_date')
            );

            $this->db->where('mid', $form_id);
            $this->db->where('serialNo', $serialNo);
            $this->db->update('invoice6', $data6);

            // $this->db->query("CALL Memorize_Invoice('$serialNo','$current_date');")->result();
            $this->UpdateMemorizeData($serialNo);

        //     return $this->db->trans_complete();
        // }catch(Exception $e){
        //     $this->db->trans_rollback();
        //     // return $e->getCode();
        //     return $e->getMessage();
        // }
    
    }

    public function UpdateMemorizeData($serialNo){

        $how_often_word = $this->input->post('memorize_how_often_word');

        if($how_often_word != "Never"){

            $current_date = date('Y-m-d');
            $dont_insert = $this->db->query("SELECT `date` FROM memorized_invoice_list WHERE serialNo = '$serialNo' AND ( `status` = 1 OR `date` <= '$current_date') ORDER BY `date` ")->result();

            $dont_insert_arr = array();
            foreach($dont_insert as $row){
                array_push($dont_insert_arr,strval($row->date));
            }

            $parent_invoice_serialNos = $this->db->query("SELECT DISTINCT
                                                            `invoice1`.`id`,
                                                            `invoice1`.`serialNo`,
                                                            `invoice1`.`cusName`,
                                                            `invoice1`.`Date`,
                                                            `invoice4`.`totalAmount4`,
                                                            `invoice6`.`how_often_word`,
                                                            `invoice6`.`how_often_number`,
                                                            `invoice6`.`start_date`, 
                                                            `invoice6`.`end_date`
                                                        FROM `invoice1`
                                                        LEFT JOIN invoice4 ON invoice4.`id` = invoice1.id
                                                        LEFT JOIN invoice6 ON invoice6.`mid` = invoice1.id 
                                                        WHERE `invoice1`.`serialNo` = '$serialNo'")->result();
        
            $this->db->query("DELETE FROM memorized_invoice_list WHERE ( serialNo = '$serialNo' AND `status`!=1 AND `date` > '$current_date')");

            foreach($parent_invoice_serialNos as $row){

                $invoice_id = $row->id ;
                $invoice_serialNo = $row->serialNo ;
                $invoice_cusName = $row->cusName ;
                $invoice_Date = $row->Date ;
                $invoice_totalAmount4 = $row->totalAmount4 ;
                $invoice_how_often_word = $row->how_often_word ;
                $invoice_how_often_number = $row->how_often_number ;
                $invoice_start_date = $row->start_date ;
                $invoice_end_date = $row->end_date ;
                $memorize_date = $invoice_start_date;

                while($invoice_end_date >= $memorize_date){

                    echo $current_date." / ".$memorize_date." 1 <br>";

                    if(!in_array($memorize_date, $dont_insert_arr) ){
                        
                        $data = array(
                            'serialNo' => $invoice_serialNo,
                            'cusName' => $invoice_cusName,
                            'date' => $memorize_date,
                            'amount' => $invoice_totalAmount4,
                            'status' => 0,
                            'memorized_invoice_serialNo' => NULL,
                        );
            
                        $this->db->insert('memorized_invoice_list', $data);

                    }else{
                        
                    }

                    $memorize_date = date('Y-m-d', strtotime($memorize_date. ' + ' . $invoice_how_often_number . ' days'));

                }

            }

        } else {

            $current_date = date('Y-m-d');
            $this->db->query("DELETE FROM memorized_invoice_list WHERE ( serialNo = '$serialNo' AND `date` > '$current_date')");

        }
        
    }

    // 2023/01/25 - MASC000067
    public function GetselectUpdateSave6($id){
        return $this->db->query("SELECT * FROM invoice6 WHERE `mid`='$id'")->result();
    }

    // ======================================== 2023/01/25 - MASC000067 ======================================== //


}
