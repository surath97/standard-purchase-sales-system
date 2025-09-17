<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Customer_category_model extends CI_Model {

    public $maxid = 0;

    public function __construct() {
        parent::__construct();
    }

    public function loadList() {
        $sql = $this->db->query("SELECT * FROM customerCate WHERE `customerCate_name` !='';");
        return $sql->result();
    }

    public function addForm() {

        $data = array(
            'customerCate_name' => $this->input->post('txtCustomerCateName'),
            'username' =>$_SESSION['session_user_data']['userName'],
            'created_at' => date('Y-m-d H:i:s')
        );

        return $this->db->insert('customerCate', $data);
    }

    public function GetselectUpdate($id) {

        return $this->db->query("SELECT * FROM customerCate WHERE `id`='$id'")->result();
    }

    public function updateForm() {
       
        $id  = $this->input->post('id');
        try {

            $data = array(
                'customerCate_name' => $this->input->post('txtCustomerCateName'),
            );
            $where['id'] = $id;

            return $this->db->update('customerCate', $data, $where);
           
        } catch (Exception $exc) {
        //    echo $exc->getCode();
        //    echo $exc->getMessage();
        //    exit();
            if ($exc->getCode() == 500) {

                $this->session->set_flashdata("error_msg", "Cannot Duplicate");
                redirect(site_url('CustomerCate_controller/selectUpdate/'.$id));
            }  else {
                return FALSE;
            }
        }
      
    }

    public function removeForm() {
        $id = $this->input->post('id');
        try {
            $where['id'] = $id;
            return $this->db->delete('area_list', $where);
        } catch (Exception $e) {
            if ($e->getLine() == 14) {

                // echo '<pre>';
                // print_r($e);
                // exit();

                $this->session->set_flashdata("error_msg", "Cannot delete this Area because it is used in at least one transaction");
                
                redirect(site_url('Area_controller/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }
}