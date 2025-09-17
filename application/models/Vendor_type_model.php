<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vendor_type_model extends CI_Model {

    public $maxid = 0;

    public function __construct() {
        parent::__construct();
    }

    public function loadList() {
        $sql = $this->db->query("SELECT * FROM Vendor_type_list WHERE `ven_type` !='';");
        return $sql->result();
    }

    public function addForm() {

        $data = array(
            'ven_type' => $this->input->post('txtVenTypeName'),
            'username' =>$_SESSION['session_user_data']['userName'],
            'created_at' => date('Y-m-d H:i:s')
        );

        return $this->db->insert('Vendor_type_list', $data);
    }

    public function GetselectUpdate($id) {

        return $this->db->query("SELECT * FROM Vendor_type_list WHERE `id`='$id'")->result();
    }

    public function updateForm() {
       
        $id  = $this->input->post('id');
        try {

            $data = array(
                'ven_type' => $this->input->post('txtVenTypeName'),
            );
            $where['id'] = $id;

            return $this->db->update('Vendor_type_list', $data, $where);
           
        } catch (Exception $exc) {
        //    echo $exc->getCode();
        //    echo $exc->getMessage();
        //    exit();
            if ($exc->getCode() == 500) {

                $this->session->set_flashdata("error_msg", "Cannot Duplicate");
                redirect(site_url('Vendor_type_con/selectUpdate/'.$id));
            }  else {
                return FALSE;
            }
        }
      
    }

    public function removeForm() {
        $id = $this->input->post('id');
        try {
            $where['id'] = $id;
            return $this->db->delete('Vendor_type_list', $where);
        } catch (Exception $e) {
            if ($e->getLine() == 14) {

                // echo '<pre>';
                // print_r($e);
                // exit();

                $this->session->set_flashdata("error_msg", "Cannot delete this Type because it is used in at least one transaction");
                
                redirect(site_url('Vendor_type_con/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }
}