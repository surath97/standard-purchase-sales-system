<?php

/* DEVELOPER - NUSHKY */

class Vendor_reports_model extends CI_Model{

    public function load_vendor() {
        $query = "SELECT venderName AS cusName FROM customerlist1 WHERE venderName !='' ORDER BY venderName ";
        $result = $this->db->query($query)->result();
        //        echo 'gg<pre> ';  print_r($result); exit('sdfsdfsf');
        return $result;
    }
    public function vendor_balance_detail(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site) || $site == 'All'){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus) || $cus == 'All'){$cus='';}


        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}
        $pd     =   $this->db->escape($pd);

        $sql    =   "CALL AP_Details($from,$to,$site,$class,$cus,$pd);";
       
        $res=  $this->db->query($sql)->result();
        $this->db->free_db_resource();
        return $res;
    }

    public function get_opening_balance(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class) || $class == 'All'){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site) || $site == 'All'){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus) || $cus == 'All'){$cus='';}


        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", strtotime("-1 days", strtotime($from)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}
        $pd     =   $this->db->escape($pd);


        $sql    =   "CALL AP_Summary('0000-00-00',$from,$site,$class,$cus,$pd);";
        //  echo $sql;
        $res=  $this->db->query($sql)->result();
        $this->db->free_db_resource();
        return $res;
    }

    public function vendor_balance_summary(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}


        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}
        $pd     =   $this->db->escape($pd);

        $sql    =   "CALL AP_Summary('0000-00-00',$to,$site,$class,$cus,$pd);";

        $res=  $this->db->query($sql)->result();
        $this->db->free_db_resource();
        return $res;
    }

    public function unpaid_bills(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}


        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}
        $pd     =   $this->db->escape($pd);

        $sql    =   "CALL AP_Unpaid($from,$to,$site,$class,$cus,$pd);";

        // echo $sql;exit();

        $res=  $this->db->query($sql)->result();

        // $data = print_r($res, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->db->free_db_resource();
        return $res;
    }

    //  unpaid_bills2 - MHP ( 2022/02/14 Ja000295 )
    public function unpaid_bills2(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}


        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}
        $pd     =   $this->db->escape($pd);

        // $sql    =   "CALL AP_Unpaid($from,$to,$site,$class,$cus,$pd);";
        $sql    =   "CALL AP_Unpaid2($from,$to,$site,$class,$cus,$pd);"; //  AP_Unpaid2 - MHP ( 2022/02/14 Ja000295 )

        // echo $sql;exit();

        $res=  $this->db->query($sql)->result();

        // $data = print_r($res, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->db->free_db_resource();
        return $res;
    }


}





?>