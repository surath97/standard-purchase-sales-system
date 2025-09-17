<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Dilan Chathuranga.
 * Date : 2015-09-21 
 * re programe :‎Friday, ‎February ‎12, ‎2016
 * MODIFIED : NUSHKY - Added Sub Site
 * Date : 2016-07-28
 */

class Site_list_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function addForm() {
		
		$check		=	$this->input->post("check");
		
		$siteName	=	$this->input->post('name');
		$siteName2	=	$this->input->post('name');
		$subYN		=	"N";
		$subOf		=	NULL;
		
		if($check=="1"){
			//Sub class enabled
			
			$subOf	=	$this->input->post("sub");
			
			$siteName=$subOf.": ".$siteName;
			$subYN		=	"Y";
		}
        $data = array(
            'siteName' => $siteName,
            'phone' => $this->input->post('telophone'),
            'address' => $this->input->post('address'),
            'realSiteName' => $siteName2,
            'sub' => $subYN,
            'subOf' => $subOf,
            'fax' => $this->input->post('fax'),
            'email' => $this->input->post('email'),
            'website' => $this->input->post('web'),
            'svatno' => $this->input->post('svatNo'),
            'vatno' => $this->input->post('vatNo'),
            'comments' => $this->input->post('comment'),
            

        );
        return $this->db->insert('site', $data);
    }

    public function loadList() {
        $sql = $this->db->where('siteName<>','')->order_by('siteName', 'ASC')->get('site');
        return $sql->result();
    }

    public function GetSite() {
        $siteID = $this->input->post('id');
        $sql = $this->db->query("SELECT * FROM site WHERE `id`='$siteID' ");
//         echo '<pre>';
//        print_r($sql);
//            exit();
        return $sql->result();
    }

    public function GetselectUpdate($id) {
//        $id=$this->input->post('id_areaList');
//        exit($id );
        return $this->db->query("SELECT * FROM site WHERE `id`='$id'")->result();
    }

    public function updateForm() {
		
		$check		=	$this->input->post("check");
		
		$siteName	=	$this->input->post('name');
		$siteName2	=	$this->input->post('name');
		$subYN		=	"N";
		$subOf		=	NULL;
		
		if($check=="1"){
			//Sub class enabled
			
			$subOf	=	$this->input->post("sub");
			
			$siteName=$subOf.": ".$siteName;
			$subYN		=	"Y";
		}
		
        $nwesiteName = $siteName;
        $oldSiteName = $this->input->post('old_name');

        $this->db->trans_start();
        $this->updateSitetbl();
        // $this->updateSiteRelatedOthertbl($nwesiteName, $oldSiteName);
        return $this->db->trans_complete();
    }

    public function updateSitetbl() {
        try {
            $id = $this->input->post('id');
			
			$check		=	$this->input->post("check");
		
		$siteName	=	$this->input->post('name');
		$siteName2	=	$this->input->post('name');
		$subYN		=	"N";
		$subOf		=	NULL;
		
		if($check=="1"){
			//Sub class enabled
			
			$subOf	=	$this->input->post("sub");
			
			$siteName=$subOf.": ".$siteName;
			$subYN		=	"Y";
		}
            $data = array(
                'siteName' => $siteName,
				'phone' => $this->input->post('telophone'),
				'address' => $this->input->post('address'),
				'realSiteName' => $siteName2,
				'sub' => $subYN,
				'subOf' => $subOf,
                'fax' => $this->input->post('fax'),
                'email' => $this->input->post('email'),
                'website' => $this->input->post('web'),
                'svatno' => $this->input->post('svatNo'),
                'vatno' => $this->input->post('vatNo'),
                'comments' => $this->input->post('comment'),
            );
            $where['id'] = $this->input->post('id');
            $this->db->update('site', $data, $where);
        } catch (Exception $ex) {
            $this->db->trans_rollback();
//            echo $exc->getMessage();
            if ($ex->getCode() == 500) {
                return $ex->getCode();
            } else {
                return FALSE;
            }
        }
    }

    public function updateSiteRelatedOthertbl($nwesiteName, $oldSiteName) {
        $this->updatetables($nwesiteName, 'pr_save3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'pr_save4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'posave3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'posave4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'grnsave3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'grnsave4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'joborder3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'joborder4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'estimate_3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'estimate_4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'issuenotes3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'issuenotes4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'invoice3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'invoice4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'performainv3', '16_site', $oldSiteName);
        $this->updatetables($nwesiteName, 'performainv4', 'footer_cmb', $oldSiteName);
        $this->updatetables($nwesiteName, 'cuspayment1', 'site', $oldSiteName);
        $this->updatetables($nwesiteName, 'transfercheckin', 'tfrom', $oldSiteName);
        $this->updatetables($nwesiteName, 'transfercheckin', 'tto', $oldSiteName);
        $this->updatetables($nwesiteName, 'transfercheckin_header', 'trans_to', $oldSiteName);
        $this->updatetables($nwesiteName, 'transnote', 'tfrom', $oldSiteName);
        $this->updatetables($nwesiteName, 'transnote', 'tto', $oldSiteName);
        $this->updatetables($nwesiteName, 'transnote_header', 'trans_from', $oldSiteName);
        $this->updatetables($nwesiteName, 'transnote_header', 'trans_to', $oldSiteName);
    }

    public function updatetables($nwesiteName, $table, $coluumn, $oldSiteName) {
        if ($coluumn == '16_site') {
            $sql = "UPDATE $table SET 16_site = '" . $nwesiteName . "' WHERE 16_site = '" . $oldSiteName . "'";
            $this->db->query($sql);
        } elseif ($coluumn == 'footer_cmb') {
            $sql = "UPDATE " . $table . " SET footer_cmb = '" . $nwesiteName . "' WHERE footer_cmb = '" . $oldSiteName . "'";
            $this->db->query($sql);
        } else {
            $sql = "UPDATE " . $table . " SET " . $coluumn . " = '" . $nwesiteName . "' WHERE " . $coluumn . " = '" . $oldSiteName . "'";
            $this->db->query($sql);
        }
    }

    public function removeForm() {
//        echo "FK error";
//                exit();

        $id = $this->input->post('id');
        try {
//            echo "FK error";
//                exit();
            $where['id'] = $id;
            return $this->db->delete('site', $where);
//                echo "FK error";
//                exit();
        } catch (Exception $e) {
//            echo $e->getMessage();
//            echo $e->getLine();
//            echo "FK error occ";
//            exit();

            if ($e->getLine() == 14) {
                $this->session->set_flashdata("foringKey_error_msg", "Cannot delete this Site because it is used in at least one transaction");

                redirect(site_url('Site_list_con/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }
    public function inactiveForm($id) {
        // $id = $this->input->post('id');
        try {

            $where['id'] = $id;
            return $this->db->update('site',array('active'=>0), $where);
        } catch (Exception $e) {

            if ($e->getLine() == 14) {
                $this->session->set_flashdata("foringKey_error_msg", "Cannot inactive this Site because it is used in at least one transaction");

                redirect(site_url('Site_list_con/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }
    public function activeForm($id) {
        // $id = $this->input->post('id');
        try {
            $where['id'] = $id;
            return $this->db->update('site', array('active'=>1),$where);
        } catch (Exception $e) {

            if ($e->getLine() == 14) {
                $this->session->set_flashdata("foringKey_error_msg", "Cannot inactive this Site because it is used in at least one transaction");

                redirect(site_url('Site_list_con/selectUpdate/' . $id));
            } else {
                return FALSE;
            }
        }
    }

    public function checkSiteAlreda_exist() {
        $site = $this->input->post('site');
        $result = $this->db->query("SELECT realSiteName,siteName FROM site WHERE `realSiteName`='$site'");
        if ($result->num_rows() > 0) {
            echo 'Exist';
        } else {
            echo 'site Not Exist';
        }
    }

}
