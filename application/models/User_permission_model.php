<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class User_Permission_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function save_permission($userName, $formName) {
        $status = FALSE;
        $res = $this->db->query("select $formName from useraccount_save where uname= '$userName'")->result();
//        echo '<pre>';
//        print_r($res);

        if (!empty($res)) {
            if ($res[0]->$formName == 'Yes') {
                $status = TRUE;
            } else {
                $status = FALSE;
            }
        } else {
            $status = FALSE;
        }
        return $status;
    }

    public function field_permission($field, $formName) {
        $status = FALSE;
        $res = $this->db->query("select  $field  from field_permissions where form='$formName'")->result();

        if (!empty($res)) {
            if ($res[0]->$formName == 'T') {
                $status = TRUE;
            } else {
                $status = FALSE;
            }
        } else {
            $status = FALSE;
        }
        return $status;
    }

    public function update_permission($userName, $formName) {
        $status = FALSE;
        $res = $this->db->query("select $formName from useraccount_edit where uname= '$userName'")->result();
//        echo '<pre>';
//        print_r($res);

        if (!empty($res)) {
            if ($res[0]->$formName == 'Yes') {
                $status = TRUE;
            } else {
                $status = FALSE;
            }
        } else {
            $status = FALSE;
        }
        return $status;
    }

}
