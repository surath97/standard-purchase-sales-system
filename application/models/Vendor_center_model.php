<?php
/**
 * Created by PhpStorm.
 * User/Developer: Dinesh Lakmal
 * Date: 12/3/2016
 * Time: 11:10 AM
 */
class Vendor_center_model extends CI_Model {


    public function loadAll_JobOrder() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT * FROM pr_save1 INNER JOIN pr_save4  WHERE pr_save4.id=pr_save1.`id` AND cusName='$cus_name' ORDER BY pr_save1.`id`")->result();
    }

    public function loadAll_Estimate() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT * FROM `grn_return1` INNER JOIN grn_return4  WHERE grn_return4.id=grn_return1.`id` AND cusName='$cus_name' ORDER BY grn_return1.`id`")->result();
    }

    public function loadAll_ProformaInvoice() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT * FROM `grnsave1` INNER JOIN grnsave4  WHERE grnsave4.id=grnsave1.`id` AND cusName='$cus_name' AND (grnsave1.itemReceipt!=1 OR ISNULL(grnsave1.itemReceipt)) ORDER BY grnsave1.`id`")->result();
    }

    public function loadAll_Incoice() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT
                                    SUM(`paybill_detail`.`total_amt`) AS `total_amt`
                                    , `paybill_header`.`id`
                                    , `paybill_detail`.`due_date`,
                                    `paybill_header`.`date`
                                    , `paybill_detail`.`vender`
                                FROM
                                    `paybill_detail`
                                    INNER JOIN `paybill_header` 
                                        ON (`paybill_detail`.`M_id` = `paybill_header`.`id` AND`paybill_detail`.vender='$cus_name')  GROUP BY id;")->result();

        /*return $this->db->query("SELECT
                                        `paybill_detail`.`total_amt`
                                        , `paybill_header`.`id`
                                        , `paybill_detail`.`due_date`,
                                        `paybill_header`.`date`
                                        , `paybill_detail`.`vender`
                                    FROM
                                        `paybill_detail`
                                        INNER JOIN `paybill_header`
                                            ON (`paybill_detail`.`M_id` = `paybill_header`.`id`);")->result();*/
    }

    public function loadAll_CashInvoice() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT  `ID`,`Name_Vendor`,`Amount`,`SerialNo`,`Due_Date`,`Date` FROM bill_header WHERE Name_Vendor='$cus_name'")->result();
    }

    public function loadAll_svatIncoice() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT * FROM `posave1` INNER JOIN posave4  WHERE posave4.id=posave1.`id` AND cusName='$cus_name' ORDER BY posave1.`id`")->result();
    }

    public function loadAll_SalesReturn() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT * FROM `issuenotes1` INNER JOIN issuenotes4  WHERE issuenotes4.id=issuenotes1.`id` AND cusName='$cus_name' ORDER BY issuenotes1.`id`")->result();
    }

    public function loadAll_ServicePO() {
        $cus_name =$this->input->post('cus_name');

        return $this->db->query("SELECT * FROM `service_po_header` INNER JOIN service_po_expenses  WHERE service_po_expenses.M_ID=service_po_header.`id` AND Name_Vendor='$cus_name' ORDER BY service_po_header.`id`")->result();
    }


    public function get_vendor_data($name){

        $header =   $this->db->select("*")->from("customerlist1")->where("venderName",$name)->get()->result();

        $balance    =   $this->db->query("CALL AP_Summary('0000-00-00',DATE(NOW()),'','',".$this->db->escape($name).",'')")->result();

        if(isset($balance[0])){
            $balance    =   $balance[0]->total_cr-$balance[0]->total_dbt;
        }else{
            $balance    =   0;
        }

        return [
            "header"=>$header[0],
            "balance"=>$balance
        ];

    }


    public function get_vendor_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("customerlist1.venderName",$search);
            $this->db->or_like("customerlist1.cc",$search);
            $this->db->or_like("customerlist1.phone",$search);
            $this->db->or_like("customerlist1.address",$search);
            $this->db->or_like("customerlist1.email",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('COUNT(vendernum) AS count')
            ->from('customerlist1')
            ->where('venderName!=""')
            ->get()->result();
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   10;
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("customerlist1.venderName",$search);
            $this->db->or_like("customerlist1.cc",$search);
            $this->db->or_like("customerlist1.phone",$search);
            $this->db->or_like("customerlist1.address",$search);
            $this->db->or_like("customerlist1.email",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("customerlist1.cc", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("customerlist1.venderName", $sort_typ);}
        }

        $res_all2    =  $this->db->select('*')
            ->from('customerlist1')
            ->where('venderName!=""')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   ($res_all[0]->count);
        $data[1]    =   $res_all2;

        return $data;

    }
    public function get_item_list_ajax(){
        $search     =   $this->input->get("sSearch");
        $sort_col   =   $this->input->get("iSortCol_0");

        $sort_typ   =   $this->input->get("sSortDir_0");
        $type       =   $this->input->get("type");

        if(!empty($search) ){
            $this->db->group_start();
            $this->db->like("e1.subName2",$search);
            $this->db->or_like("e1.perDescription",$search);
            $this->db->or_like("e2.salesDescription",$search);
            $this->db->or_like("e1.percost",$search);
            $this->db->or_like("e2.salesPrice",$search);
            $this->db->or_like("e1.itemType",$search);
            $this->db->group_end();
        }


        $res_all    = $this->db->select('COUNT(e1.id) AS count')
            ->from('edititemlist1 e1')
            ->join('edititemlist2 e2','e1.id=e2.id')
            ->where('e1.itemType',$type)
            ->where('subName2!=""')
            ->get()->result();
        $start      =   (int)($_GET["iDisplayStart"]);
        $limit      =   10;
        $start2     =   $start;
        if(!empty($search)){
            $this->db->group_start();
            $this->db->like("e1.subName2",$search);
            $this->db->or_like("e1.perDescription",$search);
            $this->db->or_like("e2.salesDescription",$search);
            $this->db->or_like("e1.percost",$search);
            $this->db->or_like("e2.salesPrice",$search);
            $this->db->or_like("e1.itemType",$search);
            $this->db->group_end();
        }

        if($sort_typ=="asc" OR $sort_typ=="desc"){
            if($sort_col=="0"){$this->db->order_by("e1.itemName", $sort_typ);}
            if($sort_col=="1"){$this->db->order_by("e1.perDescription", $sort_typ);}
            if($sort_col=="2"){$this->db->order_by("e2.salesDescription", $sort_typ);}
            if($sort_col=="3"){$this->db->order_by("e1.percost", $sort_typ);}
            if($sort_col=="4"){$this->db->order_by("e2.salesPrice", $sort_typ);}
            if($sort_col=="5"){$this->db->order_by("e1.itemType", $sort_typ);}
        }

        $res_all2    =  $this->db->select('e1.itemName,e1.subName2,e1.perDescription,e1.percost,e1.itemType,e2.salesDescription
                                            ,e2.salesPrice')
            ->from('edititemlist1 e1')
            ->join('edititemlist2 e2','e1.id=e2.id')
            ->where('e1.itemType',$type)
            ->where('subName2!=""')
            ->limit($limit,$start)
            ->get()->result();

        $data   =   array();
        $data[0]    =   ($res_all[0]->count);
        $data[1]    =   $res_all2;

        return $data;

    }
}