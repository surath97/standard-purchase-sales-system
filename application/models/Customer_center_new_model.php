<?php

class Customer_center_new_model extends CI_Model{

    public function Get_invoice_list(){
        return $this->db->query("SELECT `invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                                  FROM invoice1
                                  INNER JOIN `invoice4` ON `invoice1`.`id`=`invoice4`.`id`  
                                  INNER JOIN `invoice2` ON `invoice1`.`id`=`invoice2`.`id` 
                                  WHERE `invoice2`.`format`='Invoice'
                                  LIMIT 0")->result();
    }

    public function get_invoice_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        
      $this->load->model("Column_customize_model");

      $cols = $this->Column_customize_model->get_columns_enabled("INVOICE");
      $select_names = '';
      foreach($cols as $row){
        $colName       =  $this->db->escape($row->column_tbl_name);
        $colName       =  str_replace("'","",$colName);

        $select_names .=  "t1.".$colName.",";
      }

      $select_names = rtrim($select_names,',');
      $select_names .=  ",t1.id AS id_new,t1.load_status AS load_status";

        if(!empty($search) ){
            $this->db->group_start();
            $first_row  =   true;

            foreach($cols as $row){
                $colName       =  $this->db->escape($row->column_tbl_name);
                $colName       =  str_replace("'","",$colName);
                
                if($first_row){
                    $this->db->like("t1.".$colName,$search);
                    $first_row  =   false;
                }else{
                    $this->db->or_like("t1.".$colName,$search);
                }
               
            }
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`t1`.`id`')
            ->from('invoice_customized_list t1')
            //->join('invoice4', 'invoice4.id = invoice1. id')
            //->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('t1.format = ','Invoice')
            ->or_where('t1.format = ','Dispatch Note')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $first_row  =   true;

            foreach($cols as $row){
                $colName       =  $this->db->escape($row->column_tbl_name);
                $colName       =  str_replace("'","",$colName);
                
                if($first_row){
                    $this->db->like("t1.".$colName,$search);
                    $first_row  =   false;
                }else{
                    $this->db->or_like("t1.".$colName,$search);
                }
               
            }
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
            $colName       =  str_replace("'","",$colName);
            $this->db->order_by("t1.".$colName, $sort_typ);
        }

        $res_all2    =  $this->db->select($select_names,true)
            ->from('invoice_customized_list t1')
            //->join('invoice4', 'invoice4.id = invoice1. id')
            //->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('t1.format = ','Invoice')
            ->or_where('t1.format = ','Dispatch Note')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }

    public function get_invoice_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("invoice1.cusName",$search);
            $this->db->or_like("invoice1.date",$search);
            $this->db->or_like("invoice1.serialNo",$search);
            $this->db->or_like("invoice4.totalAmount4",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`')
            ->from('invoice1')
            ->join('invoice4', 'invoice4.id = invoice1. id')
            ->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('invoice2.format = ','Invoice')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("invoice1.cusName",$search);
            $this->db->or_like("invoice1.date",$search);
            $this->db->or_like("invoice1.serialNo",$search);
            $this->db->or_like("invoice4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("invoice1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("invoice1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("invoice1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("invoice4.totalAmount4", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`')
            ->from('invoice1')
            ->join('invoice4', 'invoice4.id = invoice1. id')
            ->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('invoice2.format = ','Invoice')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }

    public function get_svatinvoice_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        $this->load->model("Column_customize_model");

        $cols = $this->Column_customize_model->get_columns_enabled("SVATINVOICE");
        $select_names = '';
        foreach($cols as $row){
          $colName       =  $this->db->escape($row->column_tbl_name);
          $colName       =  str_replace("'","",$colName);
  
          $select_names .=  "t1.".$colName.",";
        }
  
        $select_names = rtrim($select_names,',');
        $select_names .=  ",t1.id AS id_new,t1.load_status AS load_status";
  
          if(!empty($search) ){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
  
          $res_all    = $this->db->select('`t1`.`id`')
              ->from('invoice_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->where('t1.format = ','SVAT')
              ->get()->result();
          // print_r($res_all);
          $start      =   (int)($_GET["iDisplayStart"]);
          $limit      =   (int)($_GET["iDisplayLength"]);
          $start2     =   $start;
          if(!empty($search)){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
          if($sort_typ=="asc" OR $sort_typ=="desc"){
              $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
              $colName       =  str_replace("'","",$colName);
              $this->db->order_by("t1.".$colName, $sort_typ);
          }
  
          $res_all2    =  $this->db->select($select_names,true)
              ->from('invoice_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->where('t1.format = ','SVAT')
              ->limit($limit,$start)
              ->get()->result();
  
          $data   =   array();
          $data[0]    =   count($res_all);
          $data[1]    =   $res_all2;
  
          return $data;

    }

    public function get_svatinvoice_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("invoice1.cusName",$search);
            $this->db->or_like("invoice1.date",$search);
            $this->db->or_like("invoice1.serialNo",$search);
            $this->db->or_like("invoice4.totalAmount4",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`')
            ->from('invoice1')
            ->join('invoice4', 'invoice4.id = invoice1. id')
            ->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('invoice2.format = ','SVAT')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("invoice1.cusName",$search);
            $this->db->or_like("invoice1.date",$search);
            $this->db->or_like("invoice1.serialNo",$search);
            $this->db->or_like("invoice4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("invoice1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("invoice1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("invoice1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("invoice4.totalAmount4", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`')
            ->from('invoice1')
            ->join('invoice4', 'invoice4.id = invoice1. id')
            ->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('invoice2.format = ','SVAT')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }
    
    public function get_nonvatinvoice_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("invoice1.cusName",$search);
            $this->db->or_like("invoice1.date",$search);
            $this->db->or_like("invoice1.serialNo",$search);
            $this->db->or_like("invoice4.totalAmount4",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`')
            ->from('invoice1')
            ->join('invoice4', 'invoice4.id = invoice1. id')
            ->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('invoice2.format = ','Invoice2')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("invoice1.cusName",$search);
            $this->db->or_like("invoice1.date",$search);
            $this->db->or_like("invoice1.serialNo",$search);
            $this->db->or_like("invoice4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("invoice1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("invoice1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("invoice1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("invoice4.totalAmount4", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`')
            ->from('invoice1')
            ->join('invoice4', 'invoice4.id = invoice1. id')
            ->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('invoice2.format = ','Invoice2')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }


    /* CASH INVOICE */


    public function get_cashinvoice_list_ajax(){
        
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        $this->load->model("Column_customize_model");

        $cols = $this->Column_customize_model->get_columns_enabled("CASHINVOICE");

        $select_names = '';
        foreach($cols as $row){
          $colName       =  $this->db->escape($row->column_tbl_name);
          $colName       =  str_replace("'","",$colName);
  
          $select_names .=  "t1.".$colName.",";
        }
  
        $select_names = rtrim($select_names,',');
        $select_names .=  ",t1.id AS id_new,t1.load_status AS load_status";
        $select_names .=  ",t1.reject AS reject";
  
          if(!empty($search) ){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
  
          $res_all    = $this->db->select('`t1`.`id`')
              ->from('cashinv_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
            //   ->where('t1.format = ','Invoice')
              ->get()->result();
          // print_r($res_all);
          $start      =   (int)($_GET["iDisplayStart"]);
          $limit      =   (int)($_GET["iDisplayLength"]);
          $start2     =   $start;
          if(!empty($search)){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
          if($sort_typ=="asc" OR $sort_typ=="desc"){
              $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
              $colName       =  str_replace("'","",$colName);
              $this->db->order_by("t1.".$colName, $sort_typ);
          }
  
          $res_all2    =  $this->db->select($select_names.",'F' AS app",true)
              ->from('cashinv_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
            //   ->join('approve_cash_inv', 't1.serialNo = approve_cash_inv.SerialNo', 'left')
            //   ->where('t1.format = ','Invoice')
              ->limit($limit,$start)
              ->get()->result();
  
          $data   =   array();
          $data[0]    =   count($res_all);
          $data[1]    =   $res_all2;
  
          return $data;

    }

    public function get_cashinvoice_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("cash_sale1.cusName",$search);
            $this->db->or_like("cash_sale1.date",$search);
            $this->db->or_like("cash_sale1.serialNo",$search);
            $this->db->or_like("cash_sale4.totalAmount4",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`cash_sale1`.`date`,`cash_sale1`.`serialNo`,`cash_sale1`.`cusName`,`cash_sale1`.`username`,`cash_sale4`.`totalAmount4`,`cash_sale1`.`id`')
            ->from('cash_sale1')
            ->join('cash_sale4', 'cash_sale4.id = cash_sale1. id')
            ->join('cash_sale2', 'cash_sale2.id = cash_sale1. id')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("cash_sale1.cusName",$search);
            $this->db->or_like("cash_sale1.date",$search);
            $this->db->or_like("cash_sale1.serialNo",$search);
            $this->db->or_like("cash_sale4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("cash_sale1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("cash_sale1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("cash_sale1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("cash_sale4.totalAmount4", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`cash_sale1`.`date`,`cash_sale1`.`serialNo`,`cash_sale1`.`cusName`,`cash_sale1`.`username`,`cash_sale4`.`totalAmount4`,`cash_sale1`.`id`')
            ->from('cash_sale1')
            ->join('cash_sale4', 'cash_sale4.id = cash_sale1. id')
            ->join('cash_sale2', 'cash_sale2.id = cash_sale1. id')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }

    /* PERFORMA INVOICE */

    public function get_performainvoice_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");


        
      $this->load->model("Column_customize_model");

      $cols = $this->Column_customize_model->get_columns_enabled("PERFORMAINV");
      $select_names = '';
      foreach($cols as $row){
        $colName       =  $this->db->escape($row->column_tbl_name);
        $colName       =  str_replace("'","",$colName);

        $select_names .=  "t1.".$colName.",";
      }

      $select_names = rtrim($select_names,',');
      $select_names .=  ",t1.id AS id_new,t1.load_status AS load_status";
      $select_names .=  ",t1.reject AS reject";

        if(!empty($search) ){
            $this->db->group_start();
            $first_row  =   true;

            foreach($cols as $row){
                $colName       =  $this->db->escape($row->column_tbl_name);
                $colName       =  str_replace("'","",$colName);
                
                if($first_row){
                    $this->db->like("t1.".$colName,$search);
                    $first_row  =   false;
                }else{
                    $this->db->or_like("t1.".$colName,$search);
                }
               
            }
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`t1`.`id`')
            ->from('pi_customized_list t1')
            //->join('invoice4', 'invoice4.id = invoice1. id')
            //->join('invoice2', 'invoice2.id = invoice1. id')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $first_row  =   true;

            foreach($cols as $row){
                $colName       =  $this->db->escape($row->column_tbl_name);
                $colName       =  str_replace("'","",$colName);
                
                if($first_row){
                    $this->db->like("t1.".$colName,$search);
                    $first_row  =   false;
                }else{
                    $this->db->or_like("t1.".$colName,$search);
                }
               
            }
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
            $colName       =  str_replace("'","",$colName);
            $this->db->order_by("t1.".$colName, $sort_typ);
        }

        $res_all2    =  $this->db->select($select_names.",approve_pi.app",true)
            ->from('pi_customized_list t1')
            //->join('invoice4', 'invoice4.id = invoice1. id')
            //->join('invoice2', 'invoice2.id = invoice1. id')
            ->join('approve_pi', 't1.serialNo = approve_pi. serialNo', 'left')

            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;
    }

    public function get_performainvoice_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("performainv1.cusName",$search);
            $this->db->or_like("performainv1.date",$search);
            $this->db->or_like("performainv1.serialNo",$search);
            $this->db->or_like("performainv4.totalAmount4",$search);
            $this->db->or_like("performainv2.ship_via",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`performainv2`.ship_via,`performainv1`.`date`,`performainv1`.`serialNo`,`performainv1`.`cusName`,`performainv1`.`username`,`performainv4`.`totalAmount4`,`performainv1`.`id`')
            ->from('performainv1')
            ->join('performainv4', 'performainv4.id = performainv1. id')
            ->join('performainv2', 'performainv2.id = performainv1. id')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("performainv1.cusName",$search);
            $this->db->or_like("performainv1.date",$search);
            $this->db->or_like("performainv1.serialNo",$search);
            $this->db->or_like("performainv4.totalAmount4",$search);
            $this->db->or_like("performainv2.ship_via",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("performainv1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("performainv1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("performainv1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("performainv4.totalAmount4", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`performainv2`.ship_via,`performainv1`.`date`,`performainv1`.`serialNo`,`performainv1`.`cusName`,`performainv1`.`username`,`performainv4`.`totalAmount4`,`performainv1`.`id`,approve_pi.app')
            ->from('performainv1')
            ->join('performainv4', 'performainv4.id = performainv1. id')
            ->join('performainv2', 'performainv2.id = performainv1. id')
            ->join('approve_pi', 'performainv1.serialNo = approve_pi. serialNo', 'left')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }

    /* PERFORMA INVOICE */

    public function get_sales_return_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");


        
      $this->load->model("Column_customize_model");

      $cols = $this->Column_customize_model->get_columns_enabled("SALESRETURN");
      $select_names = '';
      foreach($cols as $row){
        $colName       =  $this->db->escape($row->column_tbl_name);
        $colName       =  str_replace("'","",$colName);

        $select_names .=  "t1.".$colName.",";
      }

      $select_names = rtrim($select_names,',');
      $select_names .=  ",t1.id AS id_new";
      $select_names .=  ",t1.reject AS reject";

        if(!empty($search) ){
            $this->db->group_start();
            $first_row  =   true;

            foreach($cols as $row){
                $colName       =  $this->db->escape($row->column_tbl_name);
                $colName       =  str_replace("'","",$colName);
                
                if($first_row){
                    $this->db->like("t1.".$colName,$search);
                    $first_row  =   false;
                }else{
                    $this->db->or_like("t1.".$colName,$search);
                }
               
            }
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`t1`.`id`')
            ->from('sr_customized_list t1')
            //->join('invoice4', 'invoice4.id = invoice1. id')
            //->join('invoice2', 'invoice2.id = invoice1. id')
            ->where('svat=0')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $first_row  =   true;

            foreach($cols as $row){
                $colName       =  $this->db->escape($row->column_tbl_name);
                $colName       =  str_replace("'","",$colName);
                
                if($first_row){
                    $this->db->like("t1.".$colName,$search);
                    $first_row  =   false;
                }else{
                    $this->db->or_like("t1.".$colName,$search);
                }
               
            }
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
            $colName       =  str_replace("'","",$colName);
            $this->db->order_by("t1.".$colName, $sort_typ);
        }

        $res_all2    =  $this->db->select($select_names.",IF(
            `app_salesReturn`.`app` IS NULL 
            OR `app_salesReturn`.`app` = '',
            'F',
            `app_salesReturn`.`app`
          ) AS approveSr",false)
            ->from('sr_customized_list t1')
            //->join('invoice4', 'invoice4.id = invoice1. id')
            //->join('invoice2', 'invoice2.id = invoice1. id')
            ->join('app_salesReturn', 't1.serialNo = app_salesReturn. serialNo','left')
            ->where('svat=0')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }

    public function get_sales_return_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("sales_return1.cusName",$search);
            $this->db->or_like("sales_return1.date",$search);
            $this->db->or_like("sales_return1.serialNo",$search);
            $this->db->or_like("sales_return4.totalAmount4",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`sales_return1`.`date`,`sales_return1`.`serialNo`,`sales_return1`.`cusName`,`sales_return1`.`username`,`sales_return4`.`totalAmount4`,`sales_return1`.`id`')
            ->from('sales_return1')
            ->join('sales_return4', 'sales_return4.id = sales_return1. id')
            ->join('sales_return2', 'sales_return2.id = sales_return1. id')
            ->where('svat=0')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("sales_return1.cusName",$search);
            $this->db->or_like("sales_return1.date",$search);
            $this->db->or_like("sales_return1.serialNo",$search);
            $this->db->or_like("sales_return4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("sales_return1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("sales_return1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("sales_return1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("sales_return4.totalAmount4", $sort_typ);}
        }

        // ======  OLD QUERY ========= //
        // $res_all2    =  $this->db->query("SELECT 
        //                       `sales_return1`.`date`,
        //                       `sales_return1`.`serialNo`,
        //                       `sales_return1`.`cusName`,
        //                       `sales_return1`.`username`,
        //                       `sales_return4`.`totalAmount4`,
        //                       `sales_return1`.`id`,
        //                       IF(
        //                         `app_salesReturn`.`app` IS NULL 
        //                         OR `app_salesReturn`.`app` = '',
        //                         'F',
        //                         `app_salesReturn`.`app`
        //                       ) AS approveSr 
        //                     FROM
        //                       sales_return1 
        //                       INNER JOIN sales_return4 
        //                         ON sales_return4.id = sales_return1.id 
        //                       INNER JOIN sales_return2 
        //                         ON sales_return2.id = sales_return1.id 
        //                   LEFT JOIN app_salesReturn ON sales_return1.serialNo = app_salesReturn. serialNo WHERE svat='0' ORDER BY sales_return1.serialNo DESC")->result();
        
        // ======  NEW QUERY (MHP 2022/02/26) ========= //
        $query = "SELECT * FROM customer_center_salesreturn_datatables ";
                      
        if(!empty($search) ){
            $query .= " WHERE  ( `customer_center_salesreturn_datatables`.`cusname` LIKE '%$search%' escape '!'
                        OR `customer_center_salesreturn_datatables`.`date` LIKE '%$search%' escape '!'
                        OR `customer_center_salesreturn_datatables`.`serialno` LIKE '%$search%' escape '!'
                        OR `customer_center_salesreturn_datatables`.`totalamount4` LIKE '%$search%' escape '!' )";
        }   

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$query .= " ORDER  BY `customer_center_salesreturn_datatables`.`serialNo` $sort_typ"; }
            if($sort_col=="1"){$query .= " ORDER  BY `customer_center_salesreturn_datatables`.`date` $sort_typ"; }
            if($sort_col=="2"){$query .= " ORDER  BY `customer_center_salesreturn_datatables`.`cusname` $sort_typ"; }
            if($sort_col=="3"){$query .= " ORDER  BY `customer_center_salesreturn_datatables`.`totalAmount4` $sort_typ"; }
        }

        $query .= " LIMIT $start,$limit";
        
        $res_all2 = $this->db->query($query)->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;
        // $data[2]    =   $query;

        return $data;

    }

    /* PERFORMA INVOICE */

    public function get_svatsales_return_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        $this->load->model("Column_customize_model");

        $cols = $this->Column_customize_model->get_columns_enabled("SVATSALESRETURN");
        $select_names = '';
        foreach($cols as $row){
          $colName       =  $this->db->escape($row->column_tbl_name);
          $colName       =  str_replace("'","",$colName);
  
          $select_names .=  "t1.".$colName.",";
        }
  
        $select_names = rtrim($select_names,',');
        $select_names .=  ",t1.id AS id_new";
  
          if(!empty($search) ){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
  
          $res_all    = $this->db->select('`t1`.`id`')
              ->from('sr_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->where('svat=1')
              ->get()->result();
          // print_r($res_all);
          $start      =   (int)($_GET["iDisplayStart"]);
          $limit      =   (int)($_GET["iDisplayLength"]);
          $start2     =   $start;
          if(!empty($search)){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
          if($sort_typ=="asc" OR $sort_typ=="desc"){
              $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
              $colName       =  str_replace("'","",$colName);
              $this->db->order_by("t1.".$colName, $sort_typ);
          }
  
          $res_all2    =  $this->db->select($select_names.",IF(
              `app_salesReturn`.`app` IS NULL 
              OR `app_salesReturn`.`app` = '',
              'F',
              `app_salesReturn`.`app`
            ) AS approveSr",false)
              ->from('sr_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->join('app_salesReturn', 't1.serialNo = app_salesReturn. serialNo','left')
              ->where('svat=1')
              ->limit($limit,$start)
              ->get()->result();
  
          $data   =   array();
          $data[0]    =   count($res_all);
          $data[1]    =   $res_all2;
  
          return $data;
  

    }

    public function get_svatsales_return_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("sales_return1.cusName",$search);
            $this->db->or_like("sales_return1.date",$search);
            $this->db->or_like("sales_return1.serialNo",$search);
            $this->db->or_like("sales_return4.totalAmount4",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`sales_return1`.`date`,`sales_return1`.`serialNo`,`sales_return1`.`cusName`,`sales_return1`.`username`,`sales_return4`.`totalAmount4`,`sales_return1`.`id`')
            ->from('sales_return1')
            ->join('sales_return4', 'sales_return4.id = sales_return1. id')
            ->join('sales_return2', 'sales_return2.id = sales_return1. id')
            ->where('svat=1')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("sales_return1.cusName",$search);
            $this->db->or_like("sales_return1.date",$search);
            $this->db->or_like("sales_return1.serialNo",$search);
            $this->db->or_like("sales_return4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("sales_return1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("sales_return1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("sales_return1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("sales_return4.totalAmount4", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`sales_return1`.`date`,`sales_return1`.`serialNo`,`sales_return1`.`cusName`,`sales_return1`.`username`,`sales_return4`.`totalAmount4`,`sales_return1`.`id`')
            ->from('sales_return1')
            ->join('sales_return4', 'sales_return4.id = sales_return1. id')
            ->join('sales_return2', 'sales_return2.id = sales_return1. id')
            ->where('svat=1')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }


    /* PERFORMA INVOICE */

    public function get_dispatch_note_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        $this->load->model("Column_customize_model");

        $cols = $this->Column_customize_model->get_columns_enabled("DELIVERYNOTE");
        $select_names = '';
        foreach($cols as $row){
          $colName       =  $this->db->escape($row->column_tbl_name);
          $colName       =  str_replace("'","",$colName);
  
          $select_names .=  "t1.".$colName.",";
        }
  
        $select_names = rtrim($select_names,',');
        $select_names .=  ",t1.id AS id_new";
  
          if(!empty($search) ){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
  
          $res_all    = $this->db->select('`t1`.`id`')
              ->from('dn_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->get()->result();
          // print_r($res_all);
          $start      =   (int)($_GET["iDisplayStart"]);
          $limit      =   (int)($_GET["iDisplayLength"]);
          $start2     =   $start;
          if(!empty($search)){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
          if($sort_typ=="asc" OR $sort_typ=="desc"){
              $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
              $colName       =  str_replace("'","",$colName);
              $this->db->order_by("t1.".$colName, $sort_typ);
          }
  
          $res_all2    =  $this->db->select($select_names,true)
              ->from('dn_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              //->join('approve_pi', 't1.serialNo = approve_pi. serialNo', 'left')
  
              ->limit($limit,$start)
              ->get()->result();
  
          $data   =   array();
          $data[0]    =   count($res_all);
          $data[1]    =   $res_all2;
  
          return $data;

    }

    public function get_dispatch_note_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("deliverynotes_1.cusName",$search);
            $this->db->or_like("deliverynotes_1.date",$search);
            $this->db->or_like("deliverynotes_1.serialNo",$search);
            $this->db->or_like("deliverynotes_4.qty",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`deliverynotes_1`.`date`,`deliverynotes_1`.`serialNo`,`deliverynotes_1`.`cusName`,`deliverynotes_1`.`username`,`deliverynotes_4`.`qty`,`deliverynotes_1`.`id`')
            ->from('deliverynotes_1')
            ->join('deliverynotes_4', 'deliverynotes_4.id = deliverynotes_1. id')
            ->join('deliverynotes_2', 'deliverynotes_2.id = deliverynotes_1. id')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("deliverynotes_1.cusName",$search);
            $this->db->or_like("deliverynotes_1.date",$search);
            $this->db->or_like("deliverynotes_1.serialNo",$search);
            $this->db->or_like("deliverynotes_4.qty",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("deliverynotes_1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("deliverynotes_1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("deliverynotes_1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("deliverynotes_4.qty", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`deliverynotes_1`.`date`,`deliverynotes_1`.`serialNo`,`deliverynotes_1`.`cusName`,`deliverynotes_1`.`username`,`deliverynotes_4`.`qty`,`deliverynotes_1`.`id`')
            ->from('deliverynotes_1')
            ->join('deliverynotes_4', 'deliverynotes_4.id = deliverynotes_1. id')
            ->join('deliverynotes_2', 'deliverynotes_2.id = deliverynotes_1. id')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }


    /* ESTIMATE */

    public function get_estimate_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        $this->load->model("Column_customize_model");

        $cols = $this->Column_customize_model->get_columns_enabled("ESTIMATE");
        $select_names = '';
        foreach($cols as $row){
          $colName       =  $this->db->escape($row->column_tbl_name);
          $colName       =  str_replace("'","",$colName);
  
          $select_names .=  "t1.".$colName.",";
        }
  
        $select_names = rtrim($select_names,',');
        $select_names .=  ",t1.id AS id_new,t1.load_status AS load_status, 'F' AS app ";
  
          if(!empty($search) ){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
  
          $res_all    = $this->db->select('`t1`.`id`')
              ->from('est_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->get()->result();
          // print_r($res_all);
          $start      =   (int)($_GET["iDisplayStart"]);
          $limit      =   (int)($_GET["iDisplayLength"]);
          $start2     =   $start;
          if(!empty($search)){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
          if($sort_typ=="asc" OR $sort_typ=="desc"){
              $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
              $colName       =  str_replace("'","",$colName);
              $this->db->order_by("t1.".$colName, $sort_typ);
          }
  
          $res_all2    =  $this->db->select($select_names,true)
              ->from('est_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->limit($limit,$start)
              ->get()->result();
  
          $data   =   array();
          $data[0]    =   count($res_all);
          $data[1]    =   $res_all2;
  
          return $data;

    }

    public function get_estimate_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("estimate_1.cusName",$search);
            $this->db->or_like("estimate_1.date",$search);
            $this->db->or_like("estimate_1.serialNo",$search);
            $this->db->or_like("estimate_4.totalAmount4",$search);
            $this->db->group_end();
        }


        // $res_all    = $this->db->select('`estimate_2`.po_no,`estimate_1`.`date`,`estimate_1`.`serialNo`,`estimate_1`.`cusName`,`estimate_1`.`username`,`estimate_4`.`totalAmount4`,`estimate_1`.`id`')
        //     ->from('estimate_1')
        //     ->join('estimate_4', 'estimate_4.id = estimate_1. id')
        //     ->join('estimate_2', 'estimate_2.id = estimate_1. id')
        //     ->get()->result();
        // print_r($res_all);

        $res_all = $this->db->query("SELECT * FROM (
            SELECT
                `estimate_2`.po_no,
                `estimate_1`.`date`,
                `estimate_1`.`serialNo`,
                `estimate_1`.`cusName`,
                `estimate_1`.`username`,
                `estimate_4`.`totalAmount4`,
                `estimate_1`.`id`,
                approve_estimate.app AS app,
                'main' AS `type` 
            FROM estimate_1
            JOIN estimate_4 ON estimate_4.id = estimate_1. id
            JOIN estimate_2 ON estimate_2.id = estimate_1. id
            LEFT JOIN approve_estimate ON approve_estimate.serialNo = estimate_1.`serialNo`
        
            UNION ALL
            
            SELECT
                `sup_estimate2`.po_no,
                `sup_estimate1`.`date`,
                `sup_estimate1`.`serialNo`,
                `sup_estimate1`.`cusName`,
                `sup_estimate1`.`username`,
                `sup_estimate4`.`totalAmount4`,
                `sup_estimate1`.`id`,
                approve_estimate.app,
                'sub' AS `type` 
            FROM sup_estimate1
            INNER JOIN sup_estimate4 ON sup_estimate4.id = sup_estimate1. id
            INNER JOIN sup_estimate2 ON sup_estimate2.id = sup_estimate1. id
            LEFT JOIN approve_estimate ON approve_estimate.supliment_serial = sup_estimate1.`serialNo`
        
        ) AS tbl
        ORDER BY tbl.serialNo  ")->result();

        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;

        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("estimate_1.cusName",$search);
            $this->db->or_like("estimate_1.date",$search);
            $this->db->or_like("estimate_1.serialNo",$search);
            $this->db->or_like("estimate_4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("estimate_1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("estimate_1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("estimate_1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("estimate_4.totalAmount4", $sort_typ);}
        }

        // $res_all2    =  $this->db->select('`estimate_2`.po_no,`estimate_1`.`date`,`estimate_1`.`serialNo`,`estimate_1`.`cusName`,`estimate_1`.`username`,`estimate_4`.`totalAmount4`,`estimate_1`.`id`,approve_jobcard.app')
        //     ->from('estimate_1')
        //     ->join('estimate_4', 'estimate_4.id = estimate_1. id')
        //     ->join('estimate_2', 'estimate_2.id = estimate_1. id')
        //     ->join('approve_jobcard', 'approve_jobcard.serialNo = estimate_1. serialNo','left')
        //     ->limit($limit,$start)
        //     ->get()->result();

        $query = "SELECT 
                        tbl.*,
                        COALESCE( loaded_est_serial.loaded_status,'Pending')  AS Loaded_status
                    FROM (
                        SELECT 
                            `estimate_2`.po_no,
                            `estimate_1`.`date`,
                            `estimate_1`.`serialNo`,
                            `estimate_1`.`cusName`,
                            `estimate_1`.`username`,
                            `estimate_4`.`totalAmount4`,
                            `estimate_1`.`id`,
                            approve_estimate.app,
                            'main' AS `type`
                        FROM estimate_1
                        JOIN estimate_4 ON estimate_4.id = estimate_1. id
                        JOIN estimate_2 ON estimate_2.id = estimate_1. id
                        LEFT JOIN approve_estimate ON approve_estimate.serialNo = estimate_1. serialNo
                        
                        UNION ALL
                        
                        SELECT
                            `sup_estimate2`.po_no,
                            `sup_estimate1`.`date`,
                            `sup_estimate1`.`serialNo`,
                            `sup_estimate1`.`cusName`,
                            `sup_estimate1`.`username`,
                            `sup_estimate4`.`totalAmount4`,
                            `sup_estimate1`.`id`,
                            approve_estimate.app,
                            -- 	    NULL AS qty ,
                            -- 	    NULL AS Loaded_Qty,
                            -- 	    NULL AS Loaded_status ,
                            'sub' AS `type` 
                        FROM sup_estimate1
                        INNER JOIN sup_estimate4 ON sup_estimate4.id = sup_estimate1. id
                        INNER JOIN sup_estimate2 ON sup_estimate2.id = sup_estimate1. id
                        LEFT JOIN approve_estimate ON approve_estimate.supliment_serial = sup_estimate1.`serialNo`
                        GROUP BY sup_estimate1.`serialNo`
                    ) AS tbl
                    LEFT JOIN (
                        SELECT 
                            est_serial , 
                            'Loaded' AS loaded_status
                        FROM (
                            -- SELECT esti_serial AS est_serial FROM estimat_to_jobcard GROUP BY esti_serial
                            -- UNION ALL 
                            SELECT est_serial AS est_serial FROM supest_to_jobcard GROUP BY est_serial
                            UNION ALL
                            SELECT estId AS est_serial FROM estimate_transfer GROUP BY estId
                        ) AS tbl
                        GROUP BY est_serial
                        
                    ) AS loaded_est_serial ON loaded_est_serial.est_serial = tbl.serialNo";

        if(!empty($search) ){
            $query .= " WHERE  ( `tbl`.`cusname` LIKE '%$search%' escape '!'
                        OR `tbl`.`date` LIKE '%$search%' escape '!'
                        OR `tbl`.`serialno` LIKE '%$search%' escape '!'
                        OR `tbl`.`totalamount4` LIKE '%$search%' escape '!' )";
        }   

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$query .= " ORDER  BY tbl.`serialNo` $sort_typ";}
            if($sort_col=="1"){$query .= " ORDER  BY tbl.`date` $sort_typ";}
            if($sort_col=="2"){$query .= " ORDER  BY tbl.`cusName` $sort_typ";}
            if($sort_col=="4"){$query .= " ORDER  BY tbl.`totalAmount4` $sort_typ";}
        }

        $query .= " LIMIT $start,$limit";

        $res_all2 = $this->db->query($query)->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;
        $data[2]    =   $query;

        return $data;

    }

    /* Supplimentary Estimate */
    public function get_supp_estimate_list_ajax()
    {
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("sup_estimate1.cusName",$search);
            $this->db->or_like("sup_estimate1.date",$search);
            $this->db->or_like("sup_estimate1.serialNo",$search);
            $this->db->or_like("sup_estimate4.totalAmount4",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('`sup_estimate2`.po_no,`sup_estimate1`.`date`,`sup_estimate1`.`serialNo`,`sup_estimate1`.`cusName`,`sup_estimate1`.`username`,`sup_estimate4`.`totalAmount4`,`sup_estimate1`.`id`')
            ->from('sup_estimate1')
            ->join('sup_estimate4', 'sup_estimate4.id = sup_estimate1. id')
            ->join('sup_estimate2', 'sup_estimate2.id = sup_estimate1. id')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("sup_estimate1.cusName",$search);
            $this->db->or_like("sup_estimate1.date",$search);
            $this->db->or_like("sup_estimate1.serialNo",$search);
            $this->db->or_like("sup_estimate4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("sup_estimate1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("sup_estimate1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("sup_estimate1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("sup_estimate4.totalAmount4", $sort_typ);}
        }

        $res_all2    =  $this->db->select('`sup_estimate2`.po_no,`sup_estimate1`.`date`,`sup_estimate1`.`serialNo`,`sup_estimate1`.`cusName`,`sup_estimate1`.`username`,`sup_estimate4`.`totalAmount4`,`sup_estimate1`.`id`')
            ->from('sup_estimate1')
            ->join('sup_estimate4', 'sup_estimate4.id = sup_estimate1. id')
            ->join('sup_estimate2', 'sup_estimate2.id = sup_estimate1. id')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;
    }


    /* Supplimentary Estimate */
    public function get_timesheet_list_ajax()
    {
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("time_sheet_header.cusName",$search);
            $this->db->or_like("time_sheet_header.date",$search);
            $this->db->or_like("time_sheet_header.SerialNo",$search);
            $this->db->or_like("time_sheet_header.ship_via",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('time_sheet_header.id as id,
        time_sheet_header.SerialNo as SerialNo,
        time_sheet_header.date as `date`,
        time_sheet_header.cusName as cusName,
        time_sheet_header.ship_via as vehicleNo')
            ->from('time_sheet_header')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("time_sheet_header.cusName",$search);
            $this->db->or_like("time_sheet_header.date",$search);
            $this->db->or_like("time_sheet_header.SerialNo",$search);
            $this->db->or_like("time_sheet_header.ship_via",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("time_sheet_header.SerialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("time_sheet_header.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("time_sheet_header.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("time_sheet_header.ship_via", $sort_typ);}
        }

        $res_all2    =  $this->db->select('time_sheet_header.id as id,
        time_sheet_header.SerialNo as SerialNo,
        time_sheet_header.date as `date`,
        time_sheet_header.cusName as cusName,
        time_sheet_header.ship_via as vehicleNo')
            ->from('time_sheet_header')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;
    }

    /* JOBORDER */

    public function get_joborder_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");
    
        $sort_typ   =   $this->input->get("sSortDir_0");
    
        $this->load->model("Column_customize_model");
    
        $cols = $this->Column_customize_model->get_columns_enabled("JOBORDER");
        $select_names = '';
        foreach($cols as $row){
          $colName       =  $this->db->escape($row->column_tbl_name);
          $colName       =  str_replace("'","",$colName);
    
          $select_names .=  "t1.".$colName.",";
        }
    
        $select_names = rtrim($select_names,',');
        $select_names .=  ",t1.id AS id_new,t1.load_status AS load_status, 'F' AS app";
    
          if(!empty($search) ){
              $this->db->group_start();
              $first_row  =   true;
    
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
    
    
          $res_all    = $this->db->select('`t1`.`id`')
              ->from('jo_customized_list t1')
             
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->get()->result();
          // print_r($res_all);
          $start      =   (int)($_GET["iDisplayStart"]);
          $limit      =   (int)($_GET["iDisplayLength"]);
          $start2     =   $start;
          if(!empty($search)){
              $this->db->group_start();
              $first_row  =   true;
    
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
    
          if($sort_typ=="asc" OR $sort_typ=="desc"){
              $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
              $colName       =  str_replace("'","",$colName);
              $this->db->order_by("t1.".$colName, $sort_typ);
          }
    
          $res_all2    =  $this->db->select($select_names,true)
              ->from('jo_customized_list t1')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->limit($limit,$start)
              ->get()->result();
    
          $data   =   array();
          $data[0]    =   count($res_all);
          $data[1]    =   $res_all2;
    
          return $data;
    
    
    }

    public function get_joborder_list_ajax_OLD(){

        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");
        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("joborder1.cusName",$search);
            $this->db->or_like("joborder1.date",$search);
            $this->db->or_like("joborder1.serialNo",$search);
            $this->db->or_like("joborder4.totalAmount4",$search);
            $this->db->group_end();
        }

        // $res_all    = $this->db->select('`joborder2`.po_no,`joborder1`.`date`,`joborder1`.`serialNo`,`joborder1`.`cusName`,`joborder1`.`username`,`joborder4`.`totalAmount4`,`joborder1`.`id`')
        //     ->from('joborder1')
        //     ->join('joborder4', 'joborder4.id = joborder1. id')
        //     ->join('joborder2', 'joborder2.id = joborder1. id')
        //     ->get()->result();

        $res_all = $this->db->query("SELECT * FROM ( SELECT 
            `joborder2`.po_no,
            `joborder1`.`date`,
            `joborder1`.`serialNo`,
            `joborder1`.`cusName`,
            `joborder1`.`username`,
            `joborder4`.`totalAmount4`,
            `joborder1`.`id`,
            approve_estimate.app,
            'main' AS `type` 
            FROM
            joborder1
            INNER JOIN joborder4 ON joborder4.id = joborder1. id
            INNER JOIN joborder2 ON joborder2.id = joborder1. id
            LEFT JOIN approve_estimate ON approve_estimate.serialNo = joborder1.`serialNo`
            UNION ALL
          SELECT
          `sup_estimate2`.po_no,
          `sup_estimate1`.`date`,
          `sup_estimate1`.`serialNo`,
          `sup_estimate1`.`cusName`,
          `sup_estimate1`.`username`,
          `sup_estimate4`.`totalAmount4`,
          `sup_estimate1`.`id`,
          approve_estimate.app,
          'sub' AS `type` 
          FROM sup_estimate1
          INNER JOIN sup_estimate4 ON sup_estimate4.id = sup_estimate1. id
          INNER JOIN sup_estimate2 ON sup_estimate2.id = sup_estimate1. id
          LEFT JOIN approve_estimate ON approve_estimate.supliment_serial = sup_estimate1.`serialNo`
          ) AS tbl
          ORDER BY tbl.serialNo DESC")->result();

        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;

        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("joborder1.cusName",$search);
            $this->db->or_like("joborder1.date",$search);
            $this->db->or_like("joborder1.serialNo",$search);
            $this->db->or_like("joborder4.totalAmount4",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("joborder1.serialNo", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("joborder1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("joborder1.cusName", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("joborder4.totalAmount4", $sort_typ);}
        }

        // $res_all2    =  $this->db->select('`joborder2`.po_no,`joborder1`.`date`,`joborder1`.`serialNo`,`joborder1`.`cusName`,`joborder1`.`username`,`joborder4`.`totalAmount4`,`joborder1`.`id`,approve_estimate.app')
        //     ->from('joborder1')
        //     ->join('joborder4', 'joborder4.id = joborder1. id')
        //     ->join('joborder2', 'joborder2.id = joborder1. id')
        //     ->join('approve_estimate', 'approve_estimate.serialNo = joborder1.`serialNo`', 'left')
        //     ->limit($limit,$start)
        //     ->get()->result();

        // $res_all2 = $this->db->query("SELECT * FROM (SELECT 
        //         `joborder2`.po_no,
        //         `joborder1`.`date`,
        //         `joborder1`.`serialNo`,
        //         `joborder1`.`cusName`,
        //         `joborder1`.`username`,
        //         `joborder4`.`totalAmount4`,
        //         `joborder1`.`id`,
        //         approve_estimate.app,
        //         'main' AS `type` 
        //         FROM
        //         joborder1
        //         INNER JOIN joborder4 ON joborder4.id = joborder1. id
        //         INNER JOIN joborder2 ON joborder2.id = joborder1. id
        //         LEFT JOIN approve_estimate ON approve_estimate.serialNo = joborder1.`serialNo`
        //         UNION ALL
        //       SELECT
        //       `sup_estimate2`.po_no,
        //       `sup_estimate1`.`date`,
        //       `sup_estimate1`.`serialNo`,
        //       `sup_estimate1`.`cusName`,
        //       `sup_estimate1`.`username`,
        //       `sup_estimate4`.`totalAmount4`,
        //       `sup_estimate1`.`id`,
        //       approve_estimate.app,
        //       'sub' AS `type` 
        //       FROM sup_estimate1
        //       INNER JOIN sup_estimate4 ON sup_estimate4.id = sup_estimate1. id
        //       INNER JOIN sup_estimate2 ON sup_estimate2.id = sup_estimate1. id
        //       LEFT JOIN approve_estimate ON approve_estimate.supliment_serial = sup_estimate1.`serialNo`
        //       ) AS tbl
        //   ORDER BY tbl.serialNo DESC LIMIT $start,$limit")->result();

        // ======  NEW QUERY (MHP 2022/03/15) ========= //
        $query = "SELECT * FROM customer_center_joborder_datatables";

        if(!empty($search) ){
            $query .= " WHERE  ( `customer_center_joborder_datatables`.`cusname` LIKE '%$search%' escape '!'
                        OR `customer_center_joborder_datatables`.`date` LIKE '%$search%' escape '!'
                        OR `customer_center_joborder_datatables`.`serialno` LIKE '%$search%' escape '!'
                        OR `customer_center_joborder_datatables`.`totalamount4` LIKE '%$search%' escape '!' )";
        }   

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$query .= " ORDER  BY `customer_center_joborder_datatables`.`serialNo` $sort_typ"; }
            if($sort_col=="1"){$query .= " ORDER  BY `customer_center_joborder_datatables`.`date` $sort_typ"; }
            if($sort_col=="2"){$query .= " ORDER  BY `customer_center_joborder_datatables`.`cusname` $sort_typ"; }
            if($sort_col=="4"){$query .= " ORDER  BY `customer_center_joborder_datatables`.`totalAmount4` $sort_typ"; }
        }

        $query .= " LIMIT $start,$limit";
        
        $res_all2 = $this->db->query($query)->result();


        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;
        $data[2]    =   $query;
        return $data;

    }

    /* PERFORMA INVOICE */

    public function get_cus_pay_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        
        $cols = $this->Column_customize_model->get_columns_enabled("CUSTOMERPAYMENT");
        $select_names = '';
        foreach($cols as $row){
          $colName       =  $this->db->escape($row->column_tbl_name);
          $colName       =  str_replace("'","",$colName);
  
          $select_names .=  "t1.".$colName.",";
        }
  
        $select_names = rtrim($select_names,',');
        $select_names .=  ",t1.id AS id_new";
  
          if(!empty($search) ){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
  
          $res_all    = $this->db->select('`t1`.`id`')
              ->from('cp_customized_list t1')
              ->where('amount>0')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              ->get()->result();
          // print_r($res_all);
          $start      =   (int)($_GET["iDisplayStart"]);
          $limit      =   (int)($_GET["iDisplayLength"]);
          $start2     =   $start;
          if(!empty($search)){
              $this->db->group_start();
              $first_row  =   true;
  
              foreach($cols as $row){
                  $colName       =  $this->db->escape($row->column_tbl_name);
                  $colName       =  str_replace("'","",$colName);
                  
                  if($first_row){
                      $this->db->like("t1.".$colName,$search);
                      $first_row  =   false;
                  }else{
                      $this->db->or_like("t1.".$colName,$search);
                  }
                 
              }
              $this->db->group_end();
          }
  
          if($sort_typ=="asc" OR $sort_typ=="desc"){
              $colName       =  $this->db->escape($cols[(int)$sort_col]->column_tbl_name);
              $colName       =  str_replace("'","",$colName);
              $this->db->order_by("t1.".$colName, $sort_typ);
          }
  
          $res_all2    =  $this->db->select($select_names,true)
              ->from('cp_customized_list t1')
              ->where('amount>0')
              //->join('invoice4', 'invoice4.id = invoice1. id')
              //->join('invoice2', 'invoice2.id = invoice1. id')
              //->join('approve_pi', 't1.serialNo = approve_pi. serialNo', 'left')
  
              ->limit($limit,$start)
              ->get()->result();
  
          $data   =   array();
          $data[0]    =   count($res_all);
          $data[1]    =   $res_all2;
  
          return $data;
          
    }

    public function get_cus_pay_list_ajax_OLD(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("cuspayment1.cusname",$search);
            $this->db->or_like("cuspayment1.date",$search);
            $this->db->or_like("cuspayment1.serialNo",$search);
            $this->db->or_like("cuspayment1.amount",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('*')
            ->from('cuspayment1')
            ->where('amount>0')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   (int)($_GET["iDisplayLength"]);
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("cuspayment1.cusname",$search);
            $this->db->or_like("cuspayment1.date",$search);
            $this->db->or_like("cuspayment1.serialNo",$search);
            $this->db->or_like("cuspayment1.amount",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("CAST(`cuspayment1`.`serialNo` AS UNSIGNED)", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("cuspayment1.date", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("cuspayment1.cusname", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("cuspayment1.amount", $sort_typ);}
        }else if($sort_col=="0"){

            $this->db->order_by("CAST(`cuspayment1`.`serialNo` AS UNSIGNED)", "asc");
        }

        $res_all2    =  $this->db->select('*')
            ->from('cuspayment1')
            ->where('amount>0')
            ->limit($limit,$start)
            ->get()->result();


        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }

    /* PERFORMA INVOICE */

    public function get_customer_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->like("vender1.cusname",$search);
        }


        $res_all    = $this->db->select('*')
            ->from('vender1')
            ->where('cusName!=""')
            ->get()->result();
        // print_r($res_all);
        $start      =   (int)($_GET["iDisplayStart"]);
       // $limit      =   (int)($_GET["iDisplayLength"]);
        $limit      =   100;
        $start2     =   $start;
        if(!empty($search)){
            $this->db->like("vender1.cusName",$search);
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("vender1.cusName", $sort_typ);}
        }

        $res_all2    =  $this->db->select('*')
            ->from('vender1')
            ->where('cusName!=""')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }


    public function get_customer_list2_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("vender1.cusName",$search);
            $this->db->or_like("vender1.cc",$search);
            $this->db->or_like("vender1.phone",$search);
            $this->db->or_like("vender1.address",$search);
            $this->db->or_like("vender1.email",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('COUNT(cusnum) AS count')
            ->from('vender1')
            ->where('cusName!=""')
            ->get()->result();
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   10;
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("vender1.cusName",$search);
            $this->db->or_like("vender1.cc",$search);
            $this->db->or_like("vender1.phone",$search);
            $this->db->or_like("vender1.address",$search);
            $this->db->or_like("vender1.email",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("vender1.cc", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("vender1.cusName", $sort_typ);}
        }

        $res_all2    =  $this->db->select('*')
            ->from('vender1')
            ->where('cusName!=""')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   ($res_all[0]->count);
        $data[1]    =   $res_all2;

        return $data;

    }



}