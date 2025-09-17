<?php
 

if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class User_diagnosis_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function loaduserList(){
        return $this->db->select("*")->from("useracc")->where("logged","1")->get()->result();
    }

    public function processUser(){
       
        $username = $this->input->post('username');

        $this->db->trans_start();
        try {
            $data = array("logged" => '0');
            $where['username'] = $username;
            $this->db->update("useracc",$data,$where);
        } catch (Exception $ex) {
            // $this->db->trans_rollback();
            if ($ex->getCode() == 500) {
                return $ex->getCode();
            } else {
                echo $ex->getMessage();
            }
        }
        return $this->db->trans_complete();
    }

    public function processUser_New(){
       
        $username = $this->input->post('diagnosis_user');

        $this->db->trans_start();
        try {
            $data = array("logged" => '0');
            $where['username'] = $username;
            $this->db->update("useracc",$data,$where);
        } catch (Exception $ex) {
            // $this->db->trans_rollback();
            if ($ex->getCode() == 500) {
                return $ex->getCode();
            } else {
                echo $ex->getMessage();
            }
        }
        return $this->db->trans_complete();
    }

}