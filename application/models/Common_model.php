<?php

if (!defined('BASEPATH'))
exit('No direct script access allowed');


class Common_model extends CI_Model {

    public function validate_user($username){

        $user_data	=	$this->db->query("SELECT * FROM useracc WHERE userName=".$this->db->escape($username))->result();

        $last_act	=	$user_data[0]->last_activity;

        $date1 = $last_act;

        $date2 = date("Y-m-d H:i:s");

        $diff = abs(strtotime($date2) - strtotime($date1));

        //$minuts = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);

        $to_time = strtotime($date2);
        $from_time = strtotime($date1);

        $minuts = round(abs($to_time - $from_time) / 60,2);

        if($user_data[0]->logged==1 && $minuts<20){
            return false;
        }else{
            return true;
        }
    }

    public function get_financial_year(){
        $res    =   $this->db->query("SELECT * FROM `company`")->result();

        $mon    =   $res[0]->month;

        if(strtolower($mon)=="january"){
            return 1;
        }else if(strtolower($mon)=="february"){
            return 2;
        }else if(strtolower($mon)=="march"){
            return 3;
        }else if(strtolower($mon)=="april"){
            return 4;
        }else if(strtolower($mon)=="may"){
            return 5;
        }else if(strtolower($mon)=="june"){
            return 6;
        }else if(strtolower($mon)=="july"){
            return 7;
        }else if(strtolower($mon)=="august"){
            return 8;
        }else if(strtolower($mon)=="september"){
            return 9;
        }else if(strtolower($mon)=="october"){
            return 10;
        }else if(strtolower($mon)=="november"){
            return 11;
        }else if(strtolower($mon)=="december"){
            return 12;
        }
    }

    public function check_user($user_name, $password) {

        try {

            $res	=	$this->validate_user($user_name);


            $this->db->select('id,userName,active,status');
            $this->db->from('useracc');

            $this->db->where('userName', $user_name);
            $this->db->where('password', md5($password));

            $query = $this->db->get();

            if ($query->num_rows() == 1) {
            
                $result = $query->result();

                if($result[0]->active=="0"){
                    $this->session->set_flashdata('inactive', 'inactive');
                    redirect(base_url("Welcome/login"));
                }else{

                    $homeCurrency = $this->db->query("SELECT curanSymble,rate FROM curancyedit WHERE homecurancy='yes' ")->result();
                    $user=$result[0]->userName;
                    // $noOfSites = $this->db->query("SELECT count(siteName) as site_count FROM useracc_site where userName = '$user'")->result();

                    $ses_user_data = array(
                        'homeCurr' => $homeCurrency[0]->curanSymble,
                        'rate' => $homeCurrency[0]->rate,
                        'userName' => $result[0]->userName,
                        // 'userAssignSite' => $noOfSites[0]->site_count,
                        'status' => $result[0]->status,
                        'id' => $result[0]->id,
                    );
                    // if($res OR $user_name=='super admin' OR $user_name=='admin'){
                    if($res){
                        $this->session->set_userdata('session_user_data', $ses_user_data);
                    }


                    return TRUE;

                }

            } else {
                return FALSE;
            }
        } catch (Exception $exc) {
            $this->session->set_flashdata('message', 'error');
            redirect('security');
        }
    }

    public function check_user2($user_name, $password) {
        try {
            $this->db->select('id,userName');
            $this->db->from('useracc');
            $this->db->where('status', 'user');
            $this->db->where('userName', $user_name);
            $this->db->where('password', md5($password));
            $query = $this->db->get();

            if ($query->num_rows() == 1) {
                $result = $query->result();

                $homeCurrency = $this->db->query("SELECT curanSymble,rate FROM curancyedit WHERE homecurancy='yes' ")->result();
                $user=$result[0]->userName;
                $noOfSites = $this->db->query("SELECT count(siteName) as site_count FROM useracc_site where userName = '$user'")->result();

                $ses_user_data = array(
                    'homeCurr' => $homeCurrency[0]->curanSymble,
                    'rate' => $homeCurrency[0]->rate,
                    'userName' => $result[0]->userName,
                    'userAssignSite' => $noOfSites[0]->site_count,
                    'id' => $result[0]->id,
                );

                $this->session->set_userdata('session_user_data', $ses_user_data);

                return TRUE;
            } else {
                return FALSE;
            }
        } catch (Exception $exc) {
            $this->session->set_flashdata('message', 'error');
            redirect('security');
        }
    }

    function getDashData1($year,$year2){
        $date=date("Y-m-d");
        $query="SELECT accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',accountName AS accountName,(SUM(Debit) -SUM(credit)) AS other1 FROM`accounttransaction` WHERE   ( `date` BETWEEN '$year' AND '$year2') GROUP BY `accountType` ORDER BY accounttype ASC";
        return $this->db->query($query)->result();
        
    }

    function getMonthlyIncome($year,$year2){


        $query="SELECT  `date`, accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',accountName AS accountName,(SUM(Debit) -SUM(credit)) AS other1 FROM`accounttransaction` WHERE    ( `date` BETWEEN '$year' AND '$year2') AND (accountType='Income' OR accountType='Other Income')  GROUP BY `accountType`,YEAR(`date`), MONTH(`date`) ORDER BY `date` ASC";

        return $this->db->query($query)->result();
    }

    function getMonthlyExpenses($year,$year2){


        $query="SELECT  `date`, accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',accountName AS accountName,(SUM(Debit) -SUM(credit)) AS other1 FROM`accounttransaction` WHERE    ( `date` BETWEEN '$year' AND '$year2') AND (accountType='Expense' OR accountType='Other Expense' OR accountType='Cost Of Goods Sold') GROUP BY `accountType`,YEAR(`date`), MONTH(`date`) ORDER BY `date` ASC";
        return $this->db->query($query)->result();
    }

    function getMonthlyExpence($year,$year2){


        $query="SELECT  `date`, accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',accountName AS accountName,(SUM(Debit) -SUM(credit)) AS other1 FROM`accounttransaction` WHERE    ( `date` BETWEEN '$year' AND '$year2') AND (accountType='Expense') GROUP BY accountName,YEAR(`date`) ORDER BY `other1` DESC";
        return $this->db->query($query)->result();
    }
    public function login_log($username){
        $username	=	htmlentities($username);
        $time		=	htmlentities(date("Y-m-d H:i:s"));
        $ip			=	htmlentities($_SERVER['REMOTE_ADDR']);
        $browser	=	htmlentities($_SERVER['HTTP_USER_AGENT']);

        $data		=	array("user"=>$username,
            "time"=>$time,
            "ip"=>$ip,
            "user_agent"=>$browser);

        $this->db->insert("login_log",$data);
    }

    public function check_user_admin($admin_username, $admin_password) {
        try {

            $res	=	$this->validate_user($admin_username);
            $this->db->select('id,userName,active');
            $this->db->from('useracc');
            $this->db->where('userName', $admin_username);
            $this->db->where('status', 'admin');
            $this->db->where('password', md5($admin_password));
            $query = $this->db->get();

            if ($query->num_rows() == 1) {
                return TRUE;
            } else {
                return FALSE;
            }
        } catch (Exception $exc) {
            $this->session->set_flashdata('message', 'error');
            redirect('security');
        }
    }

}
