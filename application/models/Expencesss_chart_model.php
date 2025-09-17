<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Yeshika Amarasena
 * Date : 2022-03-21  
 */

class Expencesss_chart_model extends CI_Model {
    function getMonthlyExpence($year,$year2){


        $query="SELECT  `date`, accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',accountName AS accountName,(SUM(Debit) -SUM(credit)) AS other1 FROM`AccountTransaction` WHERE    ( `date` BETWEEN '$year' AND '$year2') AND (accountType='Expense') GROUP BY accountName,YEAR(`date`) ORDER BY `other1` DESC limit 15";
        return $this->db->query($query)->result();
    }
    
    function getchartdata(){

        $year = $this->input->post("from");
        $year2 = $this->input->post("to");
        $dates = $this->input->post("drange");

        if (empty($year)) {
            $year = '2016-01-01';
        }
        if (empty($year2)) {
            $year2 = date("Y-m-d");
        }

 

        $query="SELECT  `date`, accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',accountName AS accountName,(SUM(Debit) -SUM(credit)) AS other1 FROM`AccountTransaction` WHERE    ( `date` BETWEEN '$year' AND '$year2') AND (accountType='Expense') GROUP BY accountName,YEAR(`date`) ORDER BY `other1` DESC limit 15";
        return $this->db->query($query)->result();
    } 
    
    function get_customer_expencess_total(){

        $year = $this->input->post("from");
        $year2 = $this->input->post("to");

        if (empty($year)) {
            $year = '2016-01-01';
        }
        if (empty($year2)) {
            $year2 = date("Y-m-d");
        }
        $query="SELECT  `date`, accountType AS accounttype,
        CusName AS CusName,(SUM(Debit) -SUM(credit)) AS other1 FROM `AccountTransaction_for_expencetype` 
        WHERE    ( `date` BETWEEN '$year' AND '$year2') AND (accountType='Expense') AND CusName !='' 
        GROUP BY CusName,YEAR(`date`) ORDER BY `other1` DESC limit 15";
        // echo $query;
        return $this->db->query($query)->result();
    }
    function get_shipment_expencess_total(){

        $year = $this->input->post("from");
        $year2 = $this->input->post("to");

        if (empty($year)) {
            $year = '2016-01-01';
        }
        if (empty($year2)) {
            $year2 = date("Y-m-d");
        }
        $query="SELECT  `date`, accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',
        accountName AS accountName,(SUM(Debit) -SUM(credit)) AS other1,shipno 
        FROM `AccountTransaction_for_expencess_shipment` WHERE    ( `date` BETWEEN '$year' AND '$year2') AND (accountType='Expense') 
        AND shipno !=''
        GROUP BY accountName,YEAR(`date`),shipno ORDER BY `other1` DESC limit 15";
        return $this->db->query($query)->result();
    }
    function get_rep_expencess_total(){

        $year = $this->input->post("from");
        $year2 = $this->input->post("to");

        if (empty($year)) {
            $year = '2016-01-01';
        }
        if (empty($year2)) {
            $year2 = date("Y-m-d");
        }
        $query="SELECT  `date`, accountType AS accounttype,SUBSTRING_INDEX(subName2, ':', 1) AS 'Sub1',
        rep AS repName,(SUM(Debit) -SUM(credit)) AS other1 
        FROM`Acc_expencess` WHERE    ( `date` BETWEEN '$year' AND '$year2')  AND rep != ''
        AND (accountType='Expense') 
        GROUP BY rep,YEAR(`date`)  ORDER BY `other1` DESC limit 15";
        return $this->db->query($query)->result();
    }

    function get_class_expencess_total(){

        $year = $this->input->post("from");
        $year2 = $this->input->post("to");

        if (empty($year)) {
            $year = '2016-01-01';
        }
        if (empty($year2)) {
            $year2 = date("Y-m-d");
        }
        $query="SELECT  `date`, accountType AS accounttype, 
        class AS classpName,(SUM(Debit) -SUM(credit)) AS other1 
        FROM`Acc_expencess` WHERE    ( `date` BETWEEN '$year' AND '$year2')  AND class != ''
        AND (accountType='Expense') 
        GROUP BY class   ORDER BY `other1` DESC limit 15";
        return $this->db->query($query)->result();
    } 
    
    function get_site_expencess_total(){

        $year = $this->input->post("from");
        $year2 = $this->input->post("to");

        if (empty($year)) {
            $year = '2016-01-01';
        }
        if (empty($year2)) {
            $year2 = date("Y-m-d");
        }
        $query="SELECT  `date`, accountType AS accounttype, 
        site AS siteName,(SUM(Debit) -SUM(credit)) AS other1 
        FROM`Acc_expencess` WHERE    ( `date` BETWEEN '$year' AND '$year2')  AND site != ''
        AND (accountType='Expense') 
        GROUP BY site   ORDER BY `other1` DESC limit 15";
        return $this->db->query($query)->result();
    }
}