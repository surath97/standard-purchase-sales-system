<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed!!!!!');
/*
 * Developer : Dilan Chathuranga.
 * Date : 2015-09-22  
 */

class Rep_list_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function listRep() {
        $sql = $this->db->query("SELECT * FROM cusref WHERE `cusName` !=''");
        return $sql->result();
    } 

    public function Get_subs() {

        $unit = $this->input->post('unit');

        $sql = $this->db->query("SELECT * FROM sub_unit WHERE `unitName` = '$unit' ")->result();

        echo json_encode($sql);
    } 

    public function get_all_sub_unit() {
        $sql = $this->db->query("SELECT * FROM sub_unit");
        return $sql->result();
    } 

    public function get_all_unit() {
        $sql = $this->db->query("SELECT * FROM unit ");
        return $sql->result();
    } 
    
    public function listEmp() {
        $sql = $this->db->query("SELECT empName FROM emp_tbl WHERE `empName` !=''");
        return $sql->result();
    } 
    
    public function listbank() {
        $sql = $this->db->query("SELECT subName2,accountName FROM chartaccount WHERE `accountType` ='Bank'");
        return $sql->result();
    }

    public function listsite() {
        $sql = $this->db->query("SELECT siteName FROM site WHERE `siteName` !=''");
        return $sql->result();
    }

    public function get_not_assign_sites($id) {
        $sql = $this->db->query("SELECT * FROM site WHERE `siteName` NOT IN(SELECT COALESCE(repSite,'') as repSite FROM cusref WHERE id!=".$this->db->escape($id).")");
        return $sql->result();
    }
    public function get_bank_list($id) {
        $res=$this->db->select("subName2,accountName,accountType")->from("chartaccount")->where("accountType","Bank")->get()->result();

        return $res;
    }

    public function insertData() {
// print_r($_POST);
        $emp = $this->input->post('empName');
        if(empty($emp)){
            $empname = '';
        }else{
            $empname = $emp;
        }

      
        $data = array(
            'cusName' => $this->input->post('name'),
            'cusInitial' => ($this->input->post('name')),
            'cusInitial2' => strtoupper($this->input->post('initials')),
            'cusType' => $this->input->post('repType'),
            'empName' => $empname,
            'repCode' => $this->input->post('code'),
            'repSite' => $this->input->post('sitelist'),
            'repBank' => $this->input->post('bankAcc'),
        );
        return $this->db->insert('cusref', $data);
    }

    public function insertData_sub() {

        //   $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $data = array(
            'unitName' => $this->input->post('unit_m'),
            'sub_unit_name' => $this->input->post('sub_unit')
        );
        return $this->db->insert('sub_unit', $data);
    }

    public function GetselectUpdate($id) {

        return $this->db->query("SELECT * From cusref where id='$id'")->result();
    }

    public function checkRepInitialsAlreda_exist() {
        $initial = $this->input->post('initials');
//        $rep = $this->input->post('rep');
        $result = $this->db->query("SELECT cusInitial FROM cusref WHERE `cusInitial`='$initial'");
        if ($result->num_rows() > 0) {
            echo 'Exist';
        } else {
            echo 'cusInitial_Not_Exist';
        }
    }

    public function checkRepExisist() {
        $rep = $this->input->post('repName');
        $result = $this->db->query("SELECT cusName FROM cusref WHERE  `cusName` ='$rep'");
        if ($result->num_rows() > 0) {
            echo 'Exist';
        } else {
            echo 'cusName_Not_Exist';
        }
    }

    public function updateData($repID) {
        $nweRepName = $this->input->post('repName');
        $oldRepName = $this->input->post('old_name');
        $this->db->trans_start();
        $this->updateReptbl($repID);
//        $this->updateRepRelatedOthertbl($nweRepName, $oldRepName);
        return $this->db->trans_complete();
    }

    public function updateReptbl($repID) {
        $repCode    =   $this->input->post('repCode');

        $rep_code_v =   $this->db->select("*")->from("cusref")->where("repCode",$repCode)->where("id<>",$repID)->get()->num_rows();
        if($rep_code_v>0){

            $this->session->set_flashdata("error_msg", "Cannot update this repcode is already users");

            redirect(site_url('Rep_list_control/selectUpdate/' . $repID));
            return;
        }

        $emp = $this->input->post('empName');
        if(empty($emp)){
            $empname = '';
        }else{
            $empname = $emp;
        }
        $data = array(
            'cusName' => $this->input->post('name'),
            'cusInitial' => ($this->input->post('name')),
            'cusInitial2' => strtoupper($this->input->post('initials')),
            'cusType' => $this->input->post('repType'),
            'empName' => $empname,
            'repCode' => $this->input->post('code'),
            'repSite' => $this->input->post('sitelist'),
            'repBank' => $this->input->post('bankAcc'),
        );

        if($this->uses_app){
            $data['repCode']    =   $this->input->post('repCode');
            $data['repSite']    =   $this->input->post('repSite');
            $data['repBank']    =   $this->input->post('repBank');

        }
        $where['id'] = $repID;
        $this->db->update('cusref', $data, $where);
    }

    public function updateRepRelatedOthertbl($nweRepName, $oldRepName) {
        try {
              $this->updatetables($nweRepName, 'pr_save2', 'buyer', $$oldRepName);
//        $this->updatetables($nweRepName, 'pr_save4', 'footer_cmb', $$oldRepName);
        $this->updatetables($nweRepName, 'posave2', 'buyer', $$oldRepName);
//        $this->updatetables($nweRepName, 'posave4', 'footer_cmb', $$oldRepName);
        $this->updatetables($nweRepName, 'grnsave2', 'buyer', $$oldRepName);
        $this->updatetables($nweRepName, 'grn_return2', 'buyer', $$oldRepName);
        $this->updatetables($nweRepName, 'joborder2', 'buyer', $$oldRepName);
        $this->updatetables($nweRepName, 'bill_header', 'Ref', $$oldRepName);
        $this->updatetables($nweRepName, 'estimate_2', 'buyer', $$oldRepName);
        $this->updatetables($nweRepName, 'issuenotes2', 'buyer', $$oldRepName);
        } catch (Exception $exc) {
            echo $exc->getMessage();
            exit("ER");
        }

      
//        exit();
//        $this->updatetables($nweRepName, 'joborder2', 'footer_cmb', $$oldRepName);// joborder2 set the foreign kes there for not impliment this methord
//        $this->updatetables($nweRepName, 'estimate_2', 'footer_cmb', $$oldRepName);//estimate_2 set the foreign kes there for not impliment this methord
//        $this->updatetables($nweRepName, 'invoice2', '16_site', $$oldRepName);//invoice2 set the foreign kes there for not impliment this methord
//        $this->updatetables($nweRepName, 'sales_return2', 'footer_cmb', $$oldRepName);//sales_return2 set the foreign kes there for not impliment this methord
//        $this->updatetables($nweRepName, 'performainv2', '16_site', $$oldRepName);//performainv2 set the foreign kes there for not impliment this methord
//        $this->updatetables($nweRepName, 'performainv4', 'footer_cmb', $$oldRepName);
//        $this->updatetables($nweRepName, 'cuspayment1', 'site', $$oldRepName);// cuspayment1 set the foreign kes there for not impliment this methord
    }

    public function updatetables($nweRepName, $table, $coluumn, $oldRepName) {
        try {
        $sql = "UPDATE " . $table . " SET " . $coluumn . " = '" . $nweRepName . "' WHERE " . $coluumn . " = '" . $oldRepName . "'";
        $this->db->query($sql);
            
        } catch (Exception $exc) {
            echo $exc->getMessage();
            exit();
        }

    }

    public function inactiveData($repID){
        $this->db->trans_start();
        try {
            $data = array('active'=>'0');
            $where['id'] = $repID;
            $this->db->update('cusref',$data, $where);
        } catch (Exception $e) {
            $this->session->set_flashdata("foringKey_error_msg", "Cannot Inactive this Rep because it is used in at least one transaction");
            redirect(site_url('Rep_list_control/selectUpdate/' . $repID));
        }
        return $this->db->trans_complete();
    }
    
    public function activeData($repID){
        $this->db->trans_start();
        try {
            $data = array('active'=>'1');
            $where['id'] = $repID;
            $this->db->update('cusref',$data, $where);
        } catch (Exception $e) {
            $this->session->set_flashdata("foringKey_error_msg", "Cannot Inactive this Rep because it is used in at least one transaction");
            redirect(site_url('Rep_list_control/selectUpdate/' . $repID));
        }
        return $this->db->trans_complete();
    }

    public function removeData($repID) {
//        echo '<pre>';
//        echo $repID;
        $this->db->trans_start();
//        $where['id'] = $repID;
//        $this->db->delete('cusref', $where);
//        $this->db->delete('cusref', $where);
        try {
            $where['id'] = $repID;
            $this->db->delete('cusref', $where);
        } catch (Exception $e) {
            $this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Rep because it is used in at least one transaction");

            redirect(site_url('Rep_list_control/selectUpdate/' . $repID));
//                $this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Rep because it is used in at least one transaction");
//            echo '<pre>';
//            $e->getMessage();
//
//            $e->getLine();
//            $e->getCode();
//            exit('dfhdhfdfh');
//            if ($e->getLine() == 14) {
//
//                $this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Rep because it is used in at least one transaction");
//
//                redirect(site_url('Rep_list_control/selectUpdate/' . $repID));
//            } else {
//                return FALSE;
//            }
        }
        return $this->db->trans_complete();
    }

    public function is_initials_exist($initial,$id) {
        
         $result = $this->db->query("SELECT cusInitial FROM cusref WHERE `cusInitial` ='$initial' AND `id` !='$id'");
         
        if ($result->num_rows() > 0) {
            return TRUE;
        } else {
            FALSE;
        }
    }
    public function is_repName_exist($name,$id) {
        
         $result = $this->db->query("SELECT cusName FROM cusref WHERE `cusName` ='$name' AND `id` != '$id'");
         
        if ($result->num_rows() > 0) {
            return TRUE;
        } else {
            FALSE;
        }
    }

}
