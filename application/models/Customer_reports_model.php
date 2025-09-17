<?php

class Customer_reports_model extends CI_Model{


    public function customer_balance_detail(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site) || $site == 'All'){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}

        $rep    =   $this->input->post("rep");
        if(empty($rep)){$rep='';}

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}


        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);
        $rep    =   $this->db->escape($rep);
        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}
        $pd     =   $this->db->escape($pd);

        // $sql    =   "CALL AR_Details($from,$to,$site,$class,$cus,$pd);"; // GET `SYSTEM_ID` OF `CUSTOMER PAYMENTS` FOR THE `NUMBER` COLUMN
        $sql    =   "CALL AR_Details_2($from,$to,$site,$class,$cus,$pd,$rep);"; // GET `SERIAL` OF `CUSTOMER PAYMENTS` FOR THE `NUMBER` COLUMN

        $res=  $this->db->query($sql)->result();
        $this->db->free_db_resource();
        return $res;
    }

    public function get_opening_balance(){
        $from   =   $this->input->post("from");
        if(empty($from)){$from='1900-01-01';}

        $to     =   $this->input->post("to");
        if(empty($to)){$to=date("Y-m-d");}

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));


        $from   =   date("Y-m-d", strtotime("-1 days", strtotime($from)));

        $from   =   $this->db->escape($from);
        $pd   =   $this->db->escape($pd);

        $sql    =   "CALL AR_Summary('0000-00-00',$from,'','','',$pd);";

        $res=  $this->db->query($sql)->result();
        $this->db->free_db_resource();
        return $res;
    }


    public function customer_balance_summary(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}

        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}

        $rep    =   $this->input->post("rep");
        if(empty($rep)){$rep='';}

        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);
        $rep    =   $this->db->escape($rep);

        $pd     =   $this->db->escape($pd);

        // $sql    =   "CALL AR_Summary('0000-00-00',$to,$site,$class,$cus,$pd);";
        $sql    =   "CALL AR_Summary2('0000-00-00',$to,$site,$class,$cus,$pd,$rep);";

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
        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}
        $rep    =   $this->input->post("rep");
        if(empty($rep)){$rep='';}

        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);
        $rep    =   $this->db->escape($rep);
        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);
        $cus    =   $this->db->escape($cus);
        $pd     =   $this->db->escape($pd);

        // $sql    =   "CALL AR_Aging($from,$to,$site,$class,$cus,$pd);";
        $sql    =   "CALL AR_Aging2($from,$to,$site,$class,$cus,$pd,$rep);";

        

        $res=  $this->db->query($sql)->result();
        $this->db->free_db_resource();
        return $res;
    }

    public function unpaid_bills2(){

        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}
        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}

        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd     =   $this->db->escape($pd);

        $sql    =   "CALL AR_Aging($from,$to,$site,$class,$cus,$pd);";

        // echo $sql; exit();

        $res=  $this->db->query($sql)->result();
        $this->db->free_db_resource();
        return $res;
    }
    
    public function getAll_customers(){
        $result = $this->db->query('SELECT cusnum,cusName FROM vender1 WHERE cusName !="" ')->result();
//        echo "<pre>";
//        print_r($result); exit();
        return $result;
    }

    public function getAll_sites(){
        $result = $this->db->query('SELECT * FROM site WHERE siteName !="" ')->result();
//        echo "<pre>";
//        print_r($result); exit();
        return $result;
    }

    public function getAll_class(){
        $result = $this->db->query('SELECT * FROM classlist WHERE className !="" ')->result();
//        echo "<pre>";
//        print_r($result); exit();
        return $result;
    }

    public function getAll_reps(){
        $result = $this->db->query('SELECT * FROM cusref ')->result();
        return $result;
    }

    public function void_invoice(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}
        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}

        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd     =   $this->db->escape($pd);

//        $sql    =   "CALL AR_Aging($from,$to,$site,$class,$cus,$pd);";
        $sql    =   "SELECT cash_sale1.`serialNo`,cash_sale1.`cusName`,cash_sale1.`date` FROM `cash_sale1` INNER JOIN `cash_sale4` ON  `cash_sale4`.`serialNo`= `cash_sale1`.`serialNo` WHERE `cash_sale4`.`void` = '1'
                     UNION ALL
                     SELECT  invoice1.`serialNo`,invoice1.`cusName`,invoice1.`date` FROM `invoice1` WHERE `invoice1`.`voidStatus` = '1'";

//        $sql = "SELECT cash_sale1.`serialNo`,cash_sale1.`cusName`,cash_sale1.`date` FROM `cash_sale1` INNER JOIN `cash_sale4` ON  `cash_sale4`.`serialNo`= `cash_sale1`.`serialNo` WHERE `cash_sale4`.`void` = '1'";


        $res=  $this->db->query($sql)->result();
//        $this->db->free_db_resource();
        return $res;
    }

    public function void_invoice_only(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}
        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}

        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd     =   $this->db->escape($pd);

//        $sql    =   "CALL AR_Aging($from,$to,$site,$class,$cus,$pd);";
        $sql    =   "SELECT  invoice1.`serialNo`,invoice1.`cusName`,invoice1.`date` FROM `invoice1` WHERE `invoice1`.`voidStatus` = '1'";

//        $sql = "SELECT cash_sale1.`serialNo`,cash_sale1.`cusName`,cash_sale1.`date` FROM `cash_sale1` INNER JOIN `cash_sale4` ON  `cash_sale4`.`serialNo`= `cash_sale1`.`serialNo` WHERE `cash_sale4`.`void` = '1'";


        $res=  $this->db->query($sql)->result();
//        $this->db->free_db_resource();
        return $res;
    }
    public function void_cash_only(){
        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        $class  =   $this->input->post("class");
        if(empty($class)){$class='';}
        $site   =   $this->input->post("site");
        if(empty($site)){$site='';}
        $cus    =   $this->input->post("customer");
        if(empty($cus)){$cus='';}
        $pd    =   $this->input->post("nopd");
        if(empty($pd)){$pd='';}

        if(empty($from)){$from='1900-01-01';}
        if(empty($to)){$to=date("Y-m-d");}

        $from   =   date("Y-m-d", (strtotime($from)));
        $to     =   date("Y-m-d", (strtotime($to)));

        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);

        $class  =   $this->db->escape($class);
        $site   =   $this->db->escape($site);

        $cus    =   $this->db->escape($cus);

        $pd     =   $this->db->escape($pd);

//        $sql    =   "CALL AR_Aging($from,$to,$site,$class,$cus,$pd);";
//        $sql    =   "SELECT  invoice1.`serialNo`,invoice1.`cusName`,invoice1.`date` FROM `invoice1` WHERE `invoice1`.`voidStatus` = '1'";

        $sql = "SELECT cash_sale1.`serialNo`,cash_sale1.`cusName`,cash_sale1.`date` FROM `cash_sale1` INNER JOIN `cash_sale4` ON  `cash_sale4`.`serialNo`= `cash_sale1`.`serialNo` WHERE `cash_sale4`.`void` = '1'";


        $res=  $this->db->query($sql)->result();
//        $this->db->free_db_resource();
        return $res;
    }



}