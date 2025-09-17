<?php
date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*MG
 * Developer : Dilan Chathuranga
 * Date : ‎Monday, ‎December ‎14, ‎2015 
 */

class dispatch_note_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $subItemName;
    public $id = 0;

    public function __construct() {
        parent::__construct();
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
        return $this->db->query("Select MAX(id) AS max_id from deliverynotes_1")->result();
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
        $data1 = array(
            'serialNo' => $this->input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $status,
            'username' => $_SESSION['session_user_data']['userName'],
            'datetime' => date('Y-m-d'),
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_date' => date("Y-m-d h:i:s"),
            'class' => $this->input->post('class'),
//            'cancellingStatus' => $closed,
        );
        $this->db->insert('deliverynotes_1', $data1);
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
        $data2 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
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
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => $this->input->post('rate'),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' =>$AccountName ,
//            'format' => $frmName,
        );
        $this->db->insert('deliverynotes_2', $data2);
    }

    public function save3() {
//        $this->
       
        $numRow = $this->input->post('rowCount');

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
                    'serialNo' => $this->input->post('serialno'),
                    '0_item_code' => $itemCode,
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => $this->input->post('qty_txt' . $i),
                    '3_rate' => $this->input->post('rate_txt' . $i),
                    '4_amount' => $this->input->post('amount_txt' . $i),
                    '5_dis_rate' => $this->input->post('discountRate_txt' . $i),
                    '6_discount' => $this->input->post('discount_td' . $i),
                    '7_sub_tot' => $this->input->post('totAmout_td' . $i), //sub total html tabla total field.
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
//                'jobUp'
//                'jobQty'
                );
//                echo '<pre>'; echo '<pre>';exit('SDF');                

                $this->db->insert('deliverynotes_3', $data);
            } else {
//                break;
                continue;
            }
        }
    }

    public function save4() {
        $data4 = array(
            'id' => $this->lastInsertID_,
            'serialNo' => $this->input->post('serialno'),
            'qty' => $this->input->post('qty'),
            'amount' => $this->input->post('amount'),
            'discount' => $this->input->post('discount'),
            'subTotal' => $this->input->post('subTot'),
            'taxAmount' => $this->input->post('vatAmount'),
            'totalAmount' => $this->input->post('totAmount'),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            'totalAmount1' => $this->input->post('txtNbt'),
            'totalAmount2' => $this->input->post('subTot'),
            'totalAmount3' => $this->input->post('txtVat'),
            'totalAmount4' => $this->input->post('txtTot'),
//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
            'NBT_Tot' => $this->input->post('nbtTotal'),
        );
        $this->db->insert('deliverynotes_4', $data4);
    }
    
    
 public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }
}
