<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
 * Developer : Dilan Chathuranga
 * Date : Saturday, ‎December ‎19, ‎2015
 */

class Suppliear_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function loadGrnReturn_All() {
        return $this->db->query("SELECT grn_return1.*,
                                        grn_return4.totalAmount4,
                                        grn_return2.po_no 
                                        FROM `grn_return1` 
                                        INNER JOIN grn_return2 ON grn_return2.id=grn_return1.id 
                                        INNER JOIN grn_return4  ON grn_return4.id=grn_return1.`id` 
                                        ORDER BY grn_return1.`id`")->result();
    }

    public function loadBudgetRequest() {
      return $this->db->query("SELECT budget_request_head.* FROM `budget_request_head`")->result();
    }
    
    public function loadGrn_All() {
        return $this->db->query("SELECT
                                  grnsave1.*,
                                  grnsave4.`totalAmount4`,
                                  grnsave2.po_no,
                                   IF(appr.`app` IS NULL OR appr.`app` = '', 'F', appr.`app`) AS approveGrn,
                                   IF(appr.`appBy` IS NULL OR appr.`appBy` = '', '', appr.`appBy`) AS appBy
                                FROM
                                  `grnsave1`
                                  INNER JOIN `grnsave2`
                                    ON `grnsave2`.`id` = `grnsave1`.`id`
                                  INNER JOIN grnsave4
                                  LEFT JOIN `appgrn` appr ON grnsave1.`serialNo` = appr.`serialNo`
                                WHERE grnsave4.id = grnsave1.`id`
                                  AND (
                                    grnsave1.itemReceipt != 1
                                    OR ISNULL(grnsave1.itemReceipt)
                                  )
                                  GROUP BY grnsave1.id
                                ORDER BY grnsave1.`id` ")->result();
    }

    public function loadBill_All() {
        return $this->db->query("SELECT
                                  bh.`ID`,
                                  bh.`Name_Vendor`,
                                  bh.`Amount`,
                                  bh.`SerialNo`,
                                  bh.`Bill_No2`,
                                  bh.`Due_Date`,
                                  bh.`Date`,
                                  IF(appr.`app` IS NULL OR appr.`app` = '', 'F', appr.`app`) AS approveBill,
                                  IF(appr.`appBy` IS NULL OR appr.`appBy` = '', '', appr.`appBy`) AS appBy
                                FROM
                                  bill_header bh
                                  LEFT JOIN `approve_bill` appr ON  bh.`serialNo` = appr.`SerialNo` AND appr.app='T'")->result();
    }
    public function loadSPO_All() {
        return $this->db->query("SELECT
                                  bh.`ID`,
                                  bh.`Name_Vendor`,
                                  bh.`Amount`,
                                  bh.`SerialNo`,
                                  bh.`Bill_No2`,
                                  bh.`Due_Date`,
                                  bh.`Date`,
                                  COALESCE(be.ID,'') AS 'load_status'

                                FROM
                                  service_po_header bh
                                  LEFT JOIN bill_expenses be ON be.spSerial=bh.SerialNo
                                  GROUP BY bh.SerialNO
                               ")->result();
    }
    public function loadPurchaseOrder_All() {
        return $this->db->query("SELECT
                                  posave1.*, posave4.totalAmount4,
                                   IF(appr.`app` IS NULL OR appr.`app` = '', 'F', appr.`app`) AS approvePo,
                                   IF(appr.`appBy` IS NULL OR appr.`appBy` = '', '', appr.`appBy`) AS appBy,
                                   COALESCE(po_transfer.poID,'') AS 'load_status'
                                FROM
                                  `posave1`
                                  INNER JOIN posave4 ON posave4.id=posave1.id
                                  LEFT JOIN po_transfer ON po_transfer.poID=posave1.serialNo
                                  LEFT JOIN `approvepo` appr ON  posave1.`serialNo` = appr.`serialNo`
                              GROUP BY posave1.id
                                ORDER BY posave1.`id` ")->result();
    }
    public function loadIssueNote_All() {
        return $this->db->query("SELECT * FROM `issuenotes1` INNER JOIN issuenotes4  WHERE issuenotes4.id=issuenotes1.`id` ORDER BY issuenotes1.`id`")->result();
    }
    public function loadPayBill_All() {
        return $this->db->query("SELECT
                                    SUM(`paybill_detail`.`total_amt`) AS `total_amt`
                                    , `paybill_header`.`id`
                                    , `paybill_detail`.`due_date`
                                    , `paybill_header`.`Cheque_No`,
                                    `paybill_header`.`date`,
                                    `paybill_header`.`save_user`
                                    , `paybill_detail`.`vender`
                                FROM
                                    `paybill_detail`
                                    INNER JOIN `paybill_header`
                                        ON (`paybill_detail`.`M_id` = `paybill_header`.`id`)
                                GROUP BY id
                                ORDER BY`id` DESC")->result();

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

}
