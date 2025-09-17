<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Inventory_center_model extends CI_Model{

    public function __construct()
    {
        parent::__construct();
    }

    public function loadIssueNote_All()
    {
    //     return $this->db->query("SELECT 
    //     issuenotes1.*,
    //     issuenotes4.*,
    //     SUM(average_cost.avg) AS avgcost 
    //   FROM
    //     `issuenotes1` 
    //     INNER JOIN issuenotes4 
    //     INNER JOIN average_cost 
    //       ON average_cost.serialNo = issuenotes1.serialNo 
    //   WHERE issuenotes4.id = issuenotes1.`id` 
    //   GROUP BY issuenotes1.`serialNo` 
    //   ORDER BY issuenotes1.`id` ")->result();
        return $this->db->query("SELECT * FROM `issuenotes1` INNER JOIN issuenotes4  WHERE issuenotes4.id=issuenotes1.`id` ORDER BY issuenotes1.`id`")->result();
    }

    public function loadGRNAll2() {
    //        return $this->db->query("SELECT * FROM grnsave1 ORDER BY id")->result();
            return $this->db->query("SELECT 
            `grnsave1`.*,
            `grnsave4`.`totalAmount4`,
            grnsave4.qty,
            grnsave4.footer_cmb 
          FROM
            `grnsave4` 
            INNER JOIN `grnsave1` 
              ON (
                `grnsave4`.`id` = `grnsave1`.`id`
              ) 
          WHERE grnsave1.itemReceipt = 1 ")->result();
     }

     public function listItemTransferList(){
        $this->db->select("*");
        $this->db->order_by('date','desc');
        $result= $this->db->get("itemtransfer_header");
        return $result->result();

    }

    public function ListStockTransfer(){
        $this->db->select("*");
        $this->db->order_by('outDate','desc');
        $result= $this->db->get("stand_stock_tout_header");
        return $result->result();
    }

    public function get_list(){
        return $this->db->query("SELECT * FROM inv_adjustment")->result();
    }

    public function getItemNameById()
    {
       $item_id =$this->input->post('item_id');

       $sql = $this->db->query("SELECT * FROM edititemlist1 WHERE id = '$item_id'");
       return $sql->result();
    }
 
    public function loadAll_itemReceipt() {
      $item_name =$this->input->post('item_name');
     
        return $this->db->query("SELECT 
        `grnsave1`.*,
        `grnsave4`.`totalAmount4`,
        grnsave4.qty,
        grnsave4.footer_cmb,
        grnsave3.`item`
      FROM
        `grnsave4` 
        
        INNER JOIN `grnsave1` 
          ON (
            `grnsave4`.`id` = `grnsave1`.`id`
          ) 
          INNER JOIN `grnsave3` 
          ON (
            `grnsave3`.`id` = `grnsave1`.`id`
          ) 
      WHERE grnsave1.itemReceipt = 1 
      AND grnsave3.`item` = '$item_name'
      GROUP BY grnsave1.`serialNo`")->result();

    }

    public function loadAll_prdOrder()
    {
      $item_name =$this->input->post('item_name');

      return $this->db->query("SELECT 
      itemtransfer_header.*,
      itemtransfer_input.`item` 
    FROM
      itemtransfer_header 
      LEFT JOIN `itemtransfer_input` 
        ON itemtransfer_header.`serialNo` = itemtransfer_input.`serialNo` 
    WHERE itemtransfer_input.`item` = '$item_name' 
    GROUP BY itemtransfer_header.`serialNo` ")->result();
    }

    public function loadAll_invTransfer()
    {
        $item_name =$this->input->post('item_name');

        return $this->db->query("select 
        `stand_stock_tout_header`.*,
        stand_stock_tout_grid.`item` 
      from
        stand_stock_tout_header 
        left join `stand_stock_tout_grid` 
          on stand_stock_tout_header.`refNumber` = stand_stock_tout_grid.`fk_Ref_Number` 
      where stand_stock_tout_grid.`item` = '$item_name' 
      group by stand_stock_tout_header.`refNumber` ")->result();
    }

    public function loadAll_stockAdjusments()
    {
        $item_name =$this->input->post('item_name');

        return $this->db->query("select 
        `inv_adjustment`.*,
        inv_adjustment_items.`itemName`
      from
        inv_adjustment 
        left join `inv_adjustment_items` 
          on inv_adjustment.`id` = inv_adjustment_items.`H_ID` 
      where inv_adjustment_items.`itemName` = '$item_name' 
      group by inv_adjustment.`id`")->result();

    }

    public function loadAll_issueNote()
    {
      $item_name =$this->input->post('item_name');

        return $this->db->query("SELECT 
        issuenotes1.*,
        issuenotes4.*,
        SUM(average_cost.avg) AS avgcost,
        issuenotes3.`item` 
      FROM
        `issuenotes1` 
        INNER JOIN issuenotes4 
        INNER JOIN average_cost 
          ON average_cost.serialNo = issuenotes1.serialNo 
        LEFT JOIN issuenotes3 
          ON issuenotes3.`serialNo` = issuenotes1.`serialNo` 
      WHERE issuenotes4.id = issuenotes1.`id` 
        and issuenotes3.`item` = '$item_name' 
      GROUP BY issuenotes1.`serialNo` 
      ORDER BY issuenotes1.`id`")->result();
    }
}