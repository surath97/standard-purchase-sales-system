<?php

if (!defined('BASEPATH'))
    exit(' Derectly  Script Access Not Allowed!.');

class Notification_center_model extends CI_Model{


    public function getNotificationList(){

        $res = $this->db->query('SELECT 
                              `t2`.`inventaryLable` AS minreorder,
                              `t2`.`Reorder_Max` AS maxreorder,
                              `t2`.`itemName` ,
                              `t1`.`on_hand` AS onhand,
                              -((`t1`.`on_hand`) - (`t2`.`inventaryLable`)) AS balance
                            FROM
                              `onhand_for_all` AS `t1` 
                              LEFT JOIN `edititemlist2` AS `t2` 
                                ON `t1`.`subName2` = `t2`.`itemName` ')->result();

        return $res;
    }


    public function get_app(){
        $app1   =   array();
        $app2   =   array();
        $app3   =   array();
        $app4   =   array();
        $app5   =   array();
        $app6   =   array();
        $app7   =   array();

        if($this->viewper[0]->apppurchaseordervender==1){
            $app1   =   $this->db->query("SELECT 
  COUNT(serialNo) AS nums,
  'po' AS form
FROM
  posave1 
WHERE serialNo NOT IN 
  (SELECT 
    serialNo 
  FROM
    approvepo 
  WHERE app = 'T') ")->result();
        }


        if($this->viewper[0]->apppurchasereq==1){
            $app2   =   $this->db->query("
SELECT 
  COUNT(serialNo) AS nums,
  'pr' AS form
FROM
  pr_save1 
WHERE serialNo NOT IN 
  (SELECT 
    serialNo 
  FROM
    approvepr 
  WHERE app = 'T') ")->result();
        }


        if($this->viewper[0]->appgrn==1){
            $app3   =   $this->db->query("
SELECT 
  COUNT(serialNo) AS nums,
  'grn' AS form
FROM
  grnsave1 
WHERE serialNo NOT IN 
  (SELECT 
    serialNo 
  FROM
    appgrn 
  WHERE app = 'T') AND serialNo <> '0' ")->result();
        }


        if($this->viewper[0]->appbill==1){
            $app4   =   $this->db->query("
SELECT 
  COUNT(serialNo) AS nums,
  'bill' AS form
FROM
  bill_header 
WHERE serialNo NOT IN 
  (SELECT 
    serialNo 
  FROM
    approve_bill 
  WHERE app = 'T') ")->result();
        }


        if($this->viewper[0]->appprinvoice==1){
            $app5   =   $this->db->query("SELECT 
  COUNT(serialNo) AS nums,
  'pi' AS form
FROM
  performainv1 
WHERE serialNo NOT IN 
  (SELECT 
    serialNo 
  FROM
    approve_pi 
  WHERE app = 'T') ")->result();
        }


        if($this->viewper[0]->appsalesret==1){
            $app6   =   $this->db->query("SELECT 
  COUNT(serialNo) AS nums,
  'sr' AS form
FROM
  sales_return1 
WHERE serialNo NOT IN 
  (SELECT 
    serialNo 
  FROM
    `app_salesReturn` 
  WHERE app = 'T') ")->result();
        }


        if($this->viewper[0]->appwritechq==1){
            $app7   =   $this->db->query("SELECT 
  COUNT(serialNo) AS nums,
  'wc' AS form
FROM
  write_cheque_header 
WHERE serialNo NOT IN 
  (SELECT 
    serialNo 
  FROM
    `approve_write_cheque` 
  WHERE app = 'T') ")->result();
        }


    $final_array    =   array_merge($app1,$app2,$app3,$app4,$app5,$app6,$app7);

        return $final_array;


    }
}
