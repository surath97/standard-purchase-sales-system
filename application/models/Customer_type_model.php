<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Customer_type_model extends CI_Model {

    public $maxid = 0;

    public function __construct() {
        parent::__construct();
    }

    public function loadList() {
        $sql = $this->db->query("SELECT * FROM Customer_type_list WHERE `cus_type` !='';");
        return $sql->result();
    }

    public function addForm() {

        $data = array(
            'cus_type' => $this->input->post('txtCusTypeName'),
            'username' =>$_SESSION['session_user_data']['userName'],
            'created_at' => date('Y-m-d H:i:s')
        );

        return $this->db->insert('Customer_type_list', $data);
    }

    public function GetselectUpdate($id) {

        return $this->db->query("SELECT * FROM Customer_type_list WHERE `id`='$id'")->result();
    }

    public function updateForm() {
       
        $id  = $this->input->post('id');
        try {

            $data = array(
                'cus_type' => $this->input->post('txtCusTypeName'),
            );
            $where['id'] = $id;

            return $this->db->update('Customer_type_list', $data, $where);
           
        } catch (Exception $exc) {
        //    echo $exc->getCode();
        //    echo $exc->getMessage();
        //    exit();
            if ($exc->getCode() == 500) {

                $this->session->set_flashdata("error_msg", "Cannot Duplicate");
                redirect(site_url('Customer_type_con/selectUpdate/'.$id));
            }  else {
                return FALSE;
            }
        }
      
    }

    public function removeForm() {
        $id = $this->input->post('id');
        try {
            $where['id'] = $id;
            return $this->db->delete('Customer_type_list', $where);
        } catch (Exception $e) {
            if ($e->getLine() == 14) {

                // echo '<pre>';
                // print_r($e);
                // exit();

                $this->session->set_flashdata("error_msg", "Cannot delete this Area because it is used in at least one transaction");
                
                redirect(site_url('Customer_type_con/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }
}