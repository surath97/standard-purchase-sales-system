<?php

class Itemtransfer_view_model extends CI_Model{

    function listItemTransferList(){
        $this->db->select("*");
        $this->db->order_by('date','desc');
        $result= $this->db->get("itemtransfer_header");
        return $result->result();

    }

    function listItemTransferListSingle($serial_code){
        $this->db->select("*");
        $this->db->where("serialNo",$serial_code);
        $this->db->order_by('date','desc');
        $result= $this->db->get("itemtransfer_header");
        return $result->row_array();

    }

    function listItemInput($serial_code){
        $this->db->select("*");
        $this->db->where("serialNo",$serial_code);
        //$this->db->order_by('date','desc');
        $result= $this->db->get("itemtransfer_input");
        return $result->result();
    }

    function listItemOutput($serial_code){
        $this->db->select("*");
        $this->db->where("serialNo",$serial_code);
        //$this->db->order_by('date','desc');
        $result= $this->db->get("itemtransfer_output");
        return $result->result();
    }

    function getLastRecord($serial_code){

        $result= $this->db->query("SELECT MAX(serialNo) AS id FROM itemtransfer_header")->result();
        return $result;
    }
}