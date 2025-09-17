<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed!!!!!');
/*
 * Developer : Dilan Chathuranga.
 * Date : 2015-09-22  
 * Re Develop :Tuesday, ‎December ‎15, ‎2015
 */

class Other_names_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function listCustomer() {
        $sql = $this->db->query('SELECT *FROM other_names');
        return $sql->result();
    }

    public function insertData() {
        $id = 0;
        $this->db->trans_start();
        $data = array(
            'name' => $this->input->post('customer_mod_txt'),
            'companyName' => $this->input->post('companyName_md_txt'),
            'code' => $this->input->post('code_md_txt'),
            'phone' => $this->input->post('phone_md_txt'),
            'contact' => $this->input->post('contact_md_txt'),
            'fax' => $this->input->post('Fac_md_txt'),
            'email' => $this->input->post('Email_md_txt'),
            'address' => $this->input->post('address_mdtxt'),
            'currency' => $this->input->post('currency_md_txt'),
            'dateOfJoined' => $this->input->post('doj_md_txt'),
            
        );
        $this->db->insert('other_names', $data);
        $id = $this->db->insert_id();

            
        return $this->db->trans_complete();
    }

    public function GetselectUpdate($id) {
          // echo $id; exit('ID is OK');
        return $this->db->query("SELECT * From other_names where id ='$id'")->result();
    }

   // public function GetselectUpdate2($id) {

   //     return $this->db->query("SELECT * From vender2 where cusnum ='$id'")->result();
   // }

   // public function GetselectUpdate3($id) {

   //     return $this->db->query("SELECT * From vender3 where cusnum ='$id'")->result();
   // }

    public function updateData($cusID) {
        $this->db->trans_start();
        
        $data = array(
            'name' => $this->input->post('customer_mod_txt'),
            'companyName' => $this->input->post('companyName_md_txt'),
            'code' => $this->input->post('code_md_txt'),
            'phone' => $this->input->post('phone_md_txt'),
            'contact' => $this->input->post('contact_md_txt'),
            'fax' => $this->input->post('Fac_md_txt'),
            'email' => $this->input->post('Email_md_txt'),
            'address' => $this->input->post('address_mdtxt'),
            'currency' => $this->input->post('currency_md_txt'),
            'dateOfJoined' => $this->input->post('doj_md_txt'),
        );
        $where['id'] = $cusID;
        $this->db->update('other_names', $data, $where);

      

     return $this->db->trans_complete();
    }

    public function removeData($cusID) {
        $where['id'] = $cusID;

        return $this->db->delete('other_names', $where);
    }

    public function isCustomerExist() {
        $customer = $this->input->post('customer');
        $res = $this->db->query("SELECT `name` FROM other_names WHERE `name`='$customer' ORDER BY `name`");
        $count = $res->num_rows();
//          echo '<pre>';echo $count;exit('sdgsdgsdgsdgd'); 
        if ($count > 0) {
            echo 'exist';
        } else {
            echo 'Notexist';
        }
    }

    public function saveTermsPopup() {
        $terms = $this->input->post('terms');
        $exist = $this->db->query("SELECT `terms` FROM `termslist` WHERE `terms`='$terms'");
        $count = $exist->num_rows();
        if ($count > 0) {
            echo 'exist';
        } else {
            $data = array(
                'terms' => $this->input->post('terms'),
//            'type' => $this->input->post('terms'),
                'S_NetDue' => $this->input->post('txtNetDu'),
                'S_Discount' => $this->input->post('txtDisc_prsnt'),
                'S_Paid_Days' => $this->input->post('txtDisc_paid'),
            );
            $Result = $this->db->insert('termslist', $data);
            if ($Result == TRUE) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }

    public function saveRepPopup() {
        $data = array(
            'cusName' => $this->input->post('rep_name'),
            'cusInitial' => $this->input->post('initials'),
            'cusType' => $this->input->post('repType'),
        );
        $Result = $this->db->insert('cusref', $data);
        if ($Result == TRUE) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }

    public function saveAddCurrencyPopup() {
        $data = array(
            'curanName' => $this->input->post('curr_name'),
            'curanSymble' => $this->input->post('curr_symbols'),
            'rate' => $this->input->post('curr_rate'),
            'discription' => $this->input->post('curr_description'),
        );
        $Result = $this->db->insert('curancyedit', $data);
        if ($Result == TRUE) {
            echo 'TRUE';
        } else {
            echo 'FALSE';
        }
    }

    public function loadCurrency() {
        return $this->db->query("SELECT curanSymble,homecurancy FROM curancyedit ")->result();
    }

   // public function loadTerms() {
   //     return $this->db->query("SELECT * FROM termslist ")->result();
   // }

   // public function loadRef() {
   //     return $this->db->query("SELECT `cusInitial` FROM cusref ORDER BY `cusInitial`")->result();
   // }

}
