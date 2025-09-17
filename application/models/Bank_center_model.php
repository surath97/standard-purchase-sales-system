<?php
class Bank_center_model extends CI_Model{

    public function BankList() {
        $sql = $this->db->query("SELECT 
        *
      FROM
        chartaccount 
      WHERE accountType = 'Bank' 
      ORDER BY SUBSTRING_INDEX(subName2, ':', 0) ASC,
        SUBSTRING_INDEX(subName2, ':', 1) ASC,
        SUBSTRING_INDEX(subName2, ':', 2) ASC,
        SUBSTRING_INDEX(subName2, ':', 3) ASC,
        SUBSTRING_INDEX(subName2, ':', 4) ASC,
        SUBSTRING_INDEX(subName2, ':', 5) ASC,
        SUBSTRING_INDEX(subName2, ':', 6) ASC ;");
        return $sql->result();
    }

    public function get_bank_list_ajax(){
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

        // $res_all2    =  $this->db->select('*')
        //     ->from('vender1')
        //     ->where('cusName!=""')
        //     ->limit($limit,$start)
        //     ->get()->result();

        $res_all2 = $this->db->query("SELECT 
        *
      FROM
        chartaccount 
      WHERE accountType = 'Bank' 
      ORDER BY SUBSTRING_INDEX(subName2, ':', 0) ASC,
        SUBSTRING_INDEX(subName2, ':', 1) ASC,
        SUBSTRING_INDEX(subName2, ':', 2) ASC,
        SUBSTRING_INDEX(subName2, ':', 3) ASC,
        SUBSTRING_INDEX(subName2, ':', 4) ASC,
        SUBSTRING_INDEX(subName2, ':', 5) ASC,
        SUBSTRING_INDEX(subName2, ':', 6) ASC ;")->result();

        $data   =   array();
        $data[0]    =   count($res_all);
        $data[1]    =   $res_all2;

        return $data;

    }

    public function loadAll_WC() {
      $bank_name =$this->input->post('bank_name');

        $sql    =   $this->db->select("*")
                    ->from("write_cheque_header wch")
                    ->join("approve_write_cheque awc",'wch.ID=awc.serialNo','left')
                    ->where('COALESCE(pettyc, "")<>',"petty")
                    ->where('Acc_name',$bank_name)
                    ->get();
     
        return $sql->result();
    }

    public function loadAll_Petty()
    {
      $bank_name =$this->input->post('bank_name');

      $sql    =   $this->db->select("*")
                    ->from("write_cheque_header wch")
                    //->join("approve_write_cheque awc",'wch.ID=awc.serialNo','left')
                    ->where('COALESCE(pettyc, "")=',"petty")
                    ->where('Acc_name',$bank_name)
                    ->get();

        return $sql->result();
    }

    public function loadAll_FundTransfer()
    {
      $bank_name =$this->input->post('bank_name');

      $sql = $this->db->query("SELECT 
      ID,
      serialNo,
      `date`,
      memo,
      transAmount,
      IF(
        (COALESCE(username, '') = ''),
        '',
        username
      ) AS `username` 
    FROM
      `fund_transfer` where transFrom = '$bank_name'");
      return $sql->result();
    }

    public function get_subname2()
    {
      $bank_name =$this->input->post('bank_name');

      $sql = $this->db->query("SELECT subName2 FROM chartaccount where accountName = '$bank_name'");
      return $sql->result();
    }

    public function loadAll_deposit()
    {
      $bank_name =$this->input->post('bank_name');
      return $this->db->query("SELECT * FROM deposit_header where depositTo ='$bank_name'")->result();
    }

}