<?php

if (!defined('BASEPATH'))
    exit('No Derect Script Access Allowed!.');

/*
 * Developer : Dilan Chathuranga
 * Date : 2015-09-26 
 */

class Unit_List_Model extends CI_Model {

    public $delete = TRUE;

    public function __construct() {
        parent::__construct();
    }

    public function getUnitListView() {
        return $this->db->query("SELECT * FROM unit")->result();
    }

    public function InsertUnitListData() {
        $data = array(
            'unitName' => $this->input->post('name'),
        );
        return $this->db->insert('unit', $data);
    }

    public function getSelectUpdateData($id) {

        return $this->db->query("SELECT * FROM unit WHERE `id`='$id'")->result();
    }

    public function updateUnitListData($id) {
        $new_uniteName = $this->input->post('name');
        $old_unitName = $this->input->post('old_name');

        $this->db->trans_start();
        $res = $this->db->query("SELECT id FROM unit WHERE id != $id AND unitName = '$new_uniteName'")->result();
        if(count($res) > 0){
            return 'duplicated';
        }else{
            $data = array(
                'unitName' => $this->input->post('name'),
            );
            $where['id'] = $id;
            $this->db->update("unit", $data, $where);
        }
        $this->updateUnitRelatedOthertbl($new_uniteName, $old_unitName);
        return $this->db->trans_complete();
    }

    public function updateUnitetbl($id) {
        $new_uniteName = $this->input->post('name');
        $res = $this->db->query("SELECT id FROM unit WHERE unitName = '$new_uniteName'")->result();
        // exit(print_r($res));
        if(count($res) > 0){
            return 'duplicated';
        }else{
            $data = array(
                'unitName' => $this->input->post('name'),
            );
            $where['id'] = $id;
            $this->db->update("unit", $data, $where);
        }
    }

    public function updateUnitRelatedOthertbl($new_uniteName, $old_unitName) {
        $this->updatetables($new_uniteName, 'pr_save3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'posave3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'grnsave3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'grn_return3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'joborder3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'estimate_3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'issuenotes3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'invoice3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'performainv3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'cash_sale3', '15_unit', $old_unitName);
        $this->updatetables($new_uniteName, 'sales_return3', '15_unit', $old_unitName);
//        $this->updatetables($new_uniteName, 'invoice4', 'footer_cmb', $oldSiteName); //dispatch nore unit colun not update please enter this
    }

    public function updatetables($new_uniteName, $table, $coluumn, $old_unitName) {
        if ($coluumn == '15_unit') {
            $sql = "UPDATE $table SET 15_unit = '" . $new_uniteName . "' WHERE 15_unit = '" . $old_unitName . "'";
            $this->db->query($sql);
        } else {
            $sql = "UPDATE " . $table . " SET " . $coluumn . " = '" . $new_uniteName . "' WHERE " . $coluumn . " = '" . $old_unitName . "'";
            $this->db->query($sql);
        }
    }

    public function deleteUnitListData($id) {
        $this->db->trans_start();
        $item = $this->input->post('name');
        $this->check_unitList_is_used($item,$id);
//        $this->deleteUnitList();

        return $this->db->trans_complete();
    }

    public function deleteUnitList($id) {
        
//        echo 'asdasdas';
//                exit();
        try {
            $where['id'] = $id;
            $this->db->delete('unit', $where);
        } catch (Exception $e) {
            if ($e->getLine() == 14) {
                $this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Unit because it is used in at least one transaction");

                redirect(site_url('Unit_list_controll/selectUpdate/' . $id));
            } else {
                
                return FALSE;
            }
        }
    }

    public function check_unitList_is_used($itemname,$id) {

        for ($i = 0; $i < 10; $i++) {
            if ($i == 0) {
                if (!$this->executequery($itemname, "pr_save3", "15_unit"))
                    break;
            }
            if ($i == 1) {
                if (!$this->executequery($itemname, "posave3", "15_unit"))
                    break;
            }
            if ($i == 2) {
                if (!$this->executequery($itemname, "grnsave3", "15_unit"))
                    break;
            }
            if ($i == 3) {
                if (!$this->executequery($itemname, "grn_return3", "15_unit"))
                    break;
            }
            if ($i == 4) {
                if (!$this->executequery($itemname, "joborder3", "15_unit"))
                    break;
            }
            if ($i == 5) {
                if (!$this->executequery($itemname, "estimate_3", "15_unit"))
                    break;
            }
            if ($i == 6) {
                if (!$this->executequery($itemname, "issuenotes3", "15_unit"))
                    break;
            }
            if ($i == 7) {
                if (!$this->executequery($itemname, "invoice3", "15_unit"))
                    break;
            }
            if ($i == 8) {
                if (!$this->executequery($itemname, "performainv3", "15_unit"))
                    break;
            }
            if ($i == 9) {
                if (!$this->executequery($itemname, "cash_sale3", "15_unit"))
                    break;
            }
            if ($i == 10) {
                if (!$this->executequery($itemname, "sales_return3", "15_unit"))
                    break;
            }
        }
        if ($this->delete == FALSE) {
            $this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Unit because it is used in at least one transaction");
             redirect(site_url('Unit_list_controll/selectUpdate/' . $id));
            return FALSE; 
        }  else {
            $this->deleteUnitList($id);
        }
    }

    public function executequery($itemname, $table, $column) {
        $this->delete = TRUE;
        try {
            if ($column == '15_unit') {

                $sql = $this->db->query("SELECT id FROM " . $table . " WHERE " . $column . " = '" . $itemname . "'");
                if ($sql->num_rows() > 0) {
                    $this->delete = FALSE;
                }
                return $this->delete;
            }
        } catch (Exception $exc) {
            $this->delete = FALSE;
        }
    }

    public function checkUnitNameAlreda_exist() {
        $unitName = $this->input->post('unitName');
        $result = $this->db->query("SELECT unitName FROM unit WHERE `unitName`='$unitName'");
        if ($result->num_rows() > 0) {
            echo 'Exist';
        } else {
            echo 'Uname Not Exist';
        }
    }

}
