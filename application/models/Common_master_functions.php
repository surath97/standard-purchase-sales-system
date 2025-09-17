<?php

class Common_master_functions extends CI_Model{

    public function loadCurrency(){
        return $this->db->get("curancyedit")->result();
    }
    public function loadTerms(){
        return $this->db->get("termslist")->result();
    }

    public function get_accounts($accName,$accType){

        if(!empty($accName)){
            $this->db->where('subName2',$accName);
        }
        if(!empty($accType)){
            $this->db->where('accountType',$accType);
        }
        return $this->db->select("userDifineNo,subName2,accountType,accountName")->from('chartaccount')->order_by('subName2')->get()->result();

    }
    public function loadSiteList(){
        return $this->db->select("siteName")->from("site")->get()->result();
    }
    public function loadClassList(){
        return $this->db->select("className")->from("classlist")->get()->result();
    }

}