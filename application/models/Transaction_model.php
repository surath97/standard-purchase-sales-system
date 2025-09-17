<?php

class Transaction_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function select_id($serial,$type)
    {
        $serial = $this->db->escape($serial);
        if($type == 'GRN')
        {
            $select = $this->db->query("SELECT id FROM `grnsave1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }

        if($type == 'GRN Return' || $type=='GRNRETURN' || $type=='GRN-R')
        {
            $select = $this->db->query("SELECT id FROM `grn_return1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Purchase Requisition' || $type == 'pr_1')
        {
            $select = $this->db->query("SELECT id FROM `pr_save1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Purchase Order' || $type == 'purchase_order')
        {
            $select = $this->db->query("SELECT id FROM `posave1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Service PO')
        {
            $select = $this->db->query("SELECT id FROM `service_po_header` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Bill' || $type=='BILL')
        {
            $select = $this->db->query("SELECT id FROM `bill_header` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Pay Bill')
        {
            $select = $this->db->query("SELECT id FROM `paybill1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Job Order')
        {
            $select = $this->db->query("SELECT id FROM `joborder1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Proforma Invoice' || $type == 'performa_invoice')
        {
            $select = $this->db->query("SELECT id FROM `performainv2` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Invoice' || $type=='INVOICE')
        {
            $select = $this->db->query("SELECT id FROM `invoice1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Cash Sales' || $type=='CASHINVOICE' || $type=='Cash Sale')
        {
            $select = $this->db->query("SELECT id FROM `cash_sale1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Sales Return' || $type=='SALESRETURN')
        {
            $select = $this->db->query("SELECT id FROM `sales_return1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Issue Note' || $type=='ISSUENOTE')
        {
            $select = $this->db->query("SELECT id FROM `issuenotes3` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Journal')
        {
            $select = $this->db->query("SELECT id FROM `issuenotes3` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Write cheque' || $type=='WRITECHECK')
        {

            $select = $this->db->query("SELECT id FROM `write_cheque_header` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Stock transfer')
        {
            
            $select = $this->db->query("SELECT id FROM `stand_stock_tout_header` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Estimate')
        {
            
            $select = $this->db->query("SELECT id FROM `estimate_1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Dispatch note')
        {
            
            
            $select = $this->db->query("SELECT id FROM `deliverynotes_1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Customer payment' || $type =='CUSTOMERPAYMENT' || $type =='Customer Payment')
        {
            
            
            $select = $this->db->query("SELECT id FROM `cuspayment1` WHERE serialNo = $serial")->result();

            return $select[0]->id;
        }
        if($type == 'Deposite' || $type=='DEPOSITE' || $type=='Deposit')
        {
            
            
            $select = $this->db->query("SELECT ID FROM `deposit_header` WHERE serialNo = $serial")->result();

            return $select[0]->ID;
        }
        // if($type =='SVAT Invoice')
        // {
            
            
        //     $select = $this->db->query("SELECT ID FROM `deposit_header` WHERE serialNo = $serial")->result();

        //     return $select[0]->ID;
        // }
      
    }
}