<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed!!!!!');
/*
 * Developer : Dilan Chathuranga.
 * Date : 2015-09-22  
 * Re Develop :Tuesday, â€ŽDecember â€Ž15, â€Ž2015
 */

class Employee_list_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function listEmployee() {
        $sql = $this->db->query("SELECT * FROM emp_tbl WHERE `empName` !='' ");
        return $sql->result();
    }
    /* dont
    public function loadRef(){
        $result =   $this->db->query("SELECT cusInitial FROM cusref WHERE cusInitial!=''");
        return $result->result();
    }
    
    public function loadPriceLevel(){
        $result =   $this->db->query("SELECT pl_Name,pl_ID FROM pricelevel_header");
        return $result->result();
    }
    
    public function GetPriceLevel($id){
        $id     =   $this->db->escape($id);
        $result =   $this->db->query("SELECT pl_Name,pl_ID FROM pricelevel_header WHERE pl_ID=$id");
        return $result->result();
    }*/

    public function insertData() {
        $id = 0;
        $this->db->trans_start();
        $data = array(
            'empName' => $this->input->post('name_mod_txt'),
            'empNum' => $this->input->post('emp_id_md_txt'),
//            'gender' => $this->input->post('gender'),
            'gender' => $this->input->post('gender_md_txt'),
            'mariStat' => $this->input->post('mari_stat_md_txt'),
            'nic' => $this->input->post('nic_md_txt'),
            'phone' => $this->input->post('phone_md_txt'),
            'email' => $this->input->post('Email_md_txt'),
            'address' => $this->input->post('address_mdtxt'),
            'bday' => $this->input->post('bday'),
            'dateOfJoined' => $this->input->post('doj_md_txt'),
            'passportNo' => $this->input->post('passportNo'),
            'licenceNo' => $this->input->post('licenceNo'),
            'wedd_anniversary_date' => $this->input->post('wedd_anniversary_date'),
            'rep' => $this->input->post('rep'),
            'weekly_mail' => $this->input->post('weekly_mail'),
        );
        $this->db->insert('emp_tbl', $data);
        $id = $this->db->insert_id();

        return $this->db->trans_complete();
    }

    public function GetselectUpdate1($id) {

        return $this->db->query("SELECT * From emp_tbl where empID =".$this->db->escape($id))->result();
    }
    public function updateData($empID) {
        $this->db->trans_start();
        $data1 = array(
            'empName' => $this->input->post('name_mod_txt'),
            'empNum' => $this->input->post('emp_id_md_txt'),
//            'gender' => $this->input->post('gender'),
            'gender' => $this->input->post('gender_md_txt'),
            'mariStat' => $this->input->post('mari_stat_md_txt'),
            'nic' => $this->input->post('nic_md_txt'),
            'phone' => $this->input->post('phone_md_txt'),
            'email' => $this->input->post('Email_md_txt'),
            'address' => $this->input->post('address_mdtxt'),
            'bday' => $this->input->post('bday'),
            'dateOfJoined' => $this->input->post('doj_md_txt'),
            'passportNo' => $this->input->post('passportNo'),
            'licenceNo' => $this->input->post('licenceNo'),
            'wedd_anniversary_date' => $this->input->post('wedd_anniversary_date'),
            'rep' => $this->input->post('rep'),
            'weekly_mail' => $this->input->post('weekly_mail'),
        );
        $where['empID'] = $empID;
        $this->db->update('emp_tbl', $data1, $where);

        return $this->db->trans_complete();
    }

    public function removeData($empID) {

        $this->db->trans_start();
        try {
            $where['empID'] = $empID;
            $this->db->delete('emp_tbl', $where);
        } catch (Exception $exc) {
            if ($exc->getCode() == 500) {
                $this->session->set_flashdata("foringKey_error_msg", "Unable to remove. Please First delete Transactions");
                redirect(base_url('Employee_list_control/selectUpdate/' . $empID));
            } else {
                echo $exc->getMessage();
                return FALSE;
            }
        }
        return $this->db->trans_complete();

    }

    public function isEmployeeExist() {
        $employee = $this->input->post('name_mod_txt');
        $res = $this->db->query("SELECT `empName` FROM emp_tbl WHERE `empName`=".$this->db->escape($employee)." ORDER BY `empName`");
        $count = $res->num_rows();
//          echo '<pre>';echo $count;exit('sdgsdgsdgsdgd'); 
        if ($count > 0) {
            echo 'exist';
        } else {
            echo 'Notexist';
        }
    }



    public function is_employee_exist($name, $id) {

        $res = $this->db->query("SELECT `cusName` FROM vender1 WHERE `cusName`=".$this->db->escape($name)." AND `cusnum`!=".$this->db->escape($id)." ORDER BY `cusName`");
        if ($res->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
    public function is_employee_exist_whenInsert($name) {

        $res = $this->db->query("SELECT `cusName` FROM vender1 WHERE `cusName`=".$this->db->escape($name)." ORDER BY `cusName`");
        if ($res->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function inactiveForm() {
        $id = $this->input->post('id');
        try {
            $where['empID'] = $id;
            return $this->db->update('emp_tbl',array('active'=>1), $where);
        } catch (Exception $e) {
            echo $e->getMessage(); exit();
            if ($e->getLine() == 14) {
                $this->session->set_flashdata("foringKey_error_msg", "Cannot inactive this Employee because it is used in at least one transaction");

                redirect(site_url('Employee_list_control/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }

    public function activeForm() {
        $id = $this->input->post('id');
        try {
            $where['empID'] = $id;
            return $this->db->update('emp_tbl', array('active'=>0),$where);
        } catch (Exception $e) {
            // echo $e->getMessage(); exit();
            if ($e->getLine() == 14) {
                $this->session->set_flashdata("foringKey_error_msg", "Cannot inactive this Employee because it is used in at least one transaction");

                redirect(site_url('Employee_list_control/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }

    public function checkIdAlreda_exist() {
        $empid = $this->input->post('employeeid');
        $result = $this->db->query("SELECT empNum  FROM emp_tbl WHERE `empNum`='$empid'");
        if ($result->num_rows() > 0) {
            echo 'Exist';
        } else {
            echo 'Employee ID Not Exist';
        }
    }


}
