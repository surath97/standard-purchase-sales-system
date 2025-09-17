<?php

//echo  date("Y-m-d h:i:s");
//echo '<br>';
//echo  date("Y-m-d");
//exit();
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Yeshika Amarasena
 * Date : 2021-06-07
 */

class Un_approvals_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function loadBill_All_Approvals() {
        return $this->db->query(" SELECT `bill_header`.`Name_Vendor`
        ,`bill_header`.`ID`
         , `bill_header`.`SerialNo`
        , `bill_header`.`Bill_No`
        , `bill_header`.`Bill_No2`
        , `bill_header`.`Date`
        , `bill_header`.`Amount`
       , `approve_bill`.`app`
       , bill_header.`Save_user` AS `username`
    FROM
        `bill_header`
        LEFT JOIN  `approve_bill`
        ON (`bill_header`.`SerialNo` = `approve_bill`.`serialNo` )
        WHERE   `approve_bill`.`app` = 'T' AND  `bill_header`.`SerialNo` NOT IN
       (SELECT bill_serial_No FROM  paybill_detail WHERE bill_serial_No !='') ")->result();
    }

    public function loadGRNAll_Approvals() {
        //        return $this->db->query("SELECT * FROM grnsave1 ORDER BY id")->result();
                return $this->db->query("SELECT
                `grnsave1`.`serialNo`,
                `grnsave1`.`id`,
                `grnsave1`.`cusName`,
                `grnsave1`.`username`,
                `grnsave1`.`date`,
                `grnsave4`.`totalAmount4`,
                `grnsave2`.`other2`,
                `appgrn`.`app`
              FROM
                `grnsave1`
                INNER JOIN `grnsave4`
                  ON (
                    `grnsave1`.`id` = `grnsave4`.`id`
                  )
                INNER JOIN `grnsave2`
                  ON (
                    `grnsave1`.`id` = `grnsave2`.`id`
                  )
                LEFT JOIN `appgrn`
                  ON (
                    `grnsave1`.`serialNo` = `appgrn`.`serialNo`
                  )
              WHERE (`appgrn`.`app` = 'T')
                AND (
                  grnsave1.itemReceipt IS NULL
                  OR grnsave1.itemReceipt = '0'
                )
                AND `grnsave1`.`serialNo` NOT IN
                (SELECT
                  *
                FROM
                  (SELECT
                    serial_No
                  FROM
                    paybill_detail
                  WHERE serial_No != ''
                  UNION
                  ALL
                  SELECT
                    grnNo
                  FROM
                    `grn_return2`
                  WHERE grnNo != ''
                  GROUP BY grnNo) AS tbl1
                GROUP BY tbl1.serial_No)")->result();

            }

            public function unapprove_porder(){
                return $this->db->query("SELECT
                po1.*
              FROM
                posave1 po1
                LEFT JOIN posave4 po4
                  ON po1.id = po4.id
                LEFT JOIN approvepo appo
                  ON po1.serialNo = appo.serialNo
              WHERE appo.app = 'T'
                AND `po4`.`totalAmount4` != 0
                AND po1.`serialNo` NOT IN
                (SELECT
                  poid
                FROM
                  `grnsave2`
                WHERE poid != ''
                GROUP BY poid)")->result();


            }

            public function approve_purchase_requestion(){
                return $this->db->query("SELECT
                p1.*,
                p4.`qty`
              FROM
                pr_save1 p1
                LEFT JOIN approvepr apr
                  ON p1.serialNo = apr.serialNo
                LEFT JOIN pr_save4 p4
                  ON p4.serialNo = p1.serialNo
              WHERE apr.app = 'T'
                AND `p4`.`totalAmount4` != 0
                AND p1.`serialNo` NOT IN
                (SELECT
                  prid
                FROM
                  `posave2`
                WHERE prid != ''
                GROUP BY prid)")->result();


            }

            public function loadpi_Approvals(){
                return $this->db->query("SELECT performainv1.`Address`,performainv1.`cusName`,performainv1.`date`,performainv1.`datetime`,performainv1.`id`,performainv1.`serialNo`,performainv1.`class`,performainv1.`memo`,performainv1.`username`,

            performainv4.`footer_cmb`,performainv4.`qty`,performainv4.`amount`,performainv4.`advance`,performainv4.`discount`,performainv4.`serialNo` AS prf4serial,performainv4.`totalAmount1`,performainv4.`totalAmount2`,performainv4.`totalAmount3`,performainv4.`totalAmount4`,

            approve_pi.app,approve_pi.appBy,approve_pi.piID,approve_pi.serialNo AS appPiSerial

            FROM `performainv1`

            INNER JOIN performainv4
            INNER JOIN approve_pi

            WHERE approve_pi.serialNo = performainv1.`serialNo`
            AND approve_pi.app='T'
            AND performainv4.id=performainv1.`id`  AND  `performainv1`.`serialNo` NOT IN
(SELECT piId FROM  pi_transfer WHERE piId !='')

            ORDER BY performainv1.`id` ")->result();
            }

            public function loadInvoice_Approvals()
            {
                return $this->db->query("SELECT
                `invoice1`.`date`,
                `invoice1`.`serialNo`,
                `invoice1`.`cusName`,
                `invoice1`.`username`,
                `invoice4`.`totalAmount4`,
                `invoice1`.`id`,
                approveInvoice.app
              FROM
                invoice1
                LEFT JOIN approveInvoice
                  ON approveInvoice.serialNo = invoice1.`serialNo`
                INNER JOIN `invoice4`
                  ON `invoice1`.`id` = `invoice4`.`id`
                INNER JOIN `invoice2`
                  ON `invoice1`.`id` = `invoice2`.`id`
              WHERE `invoice2`.`format` != 'SVAT'
                AND (
                  approveInvoice.app = 'T'

                )")->result();
            }


            public function loadIssueNote_Approvals()
            {
                return $this->db->query("SELECT
                issuenotes1.id,
                issuenotes1.serialNo,
                issuenotes1.date,
                issuenotes1.cusName,
                issuenotes1.username,
                issuenotes4.`totalAmount4`,
                approveIssueNote.app
              FROM
                issuenotes1
                LEFT JOIN approveIssueNote
                  ON issuenotes1.serialNo = approveIssueNote.serialNo
                LEFT JOIN issuenotes4
                  ON issuenotes4.serialNo = issuenotes1.serialNo
                  WHERE approveIssueNote.app  = 'T'
              GROUP BY issuenotes1.serialNo ")->result();
            }



            public function get_all_app_sales_return(){
                return $this->db->query("SELECT `sales_return1`.* FROM sales_return1 WHERE approval ='T' AND   `sales_return1`.`serialNo` NOT IN
                (SELECT sales_return_id FROM  sales_return_setoff WHERE sales_return_id !='')  ORDER BY `sales_return1`.`id`")->result();
            }


            public function loadWriteChques_Approvals() {
                return $this->db->query("SELECT
                `write_cheque_header`.`ID`,
                `write_cheque_header`.`serialNo`,
                `write_cheque_header`.`Save_user`,
                CASE
                  WHEN `write_cheque_header`.`Name_Vendor` <> ''
                  THEN `write_cheque_header`.`Name_Vendor`
                  WHEN write_cheque_header.`Name_Customer` <> ''
                  THEN `write_cheque_header`.`Name_Customer`
                  WHEN write_cheque_header.`Name_Employee` <> ''
                  THEN `write_cheque_header`.`Name_Employee`
                  ELSE write_cheque_header.`Name_Other_Name`
                END AS ownerName,
                `write_cheque_header`.`Date`,
                `write_cheque_header`.`Amount`,
                `approve_write_cheque`.`app`
              FROM
                `write_cheque_header`
                LEFT JOIN `approve_write_cheque`
                  ON (
                    `write_cheque_header`.`ID` = `approve_write_cheque`.`M_ID`
                  )
              WHERE `approve_write_cheque`.`app` = 'T'
                AND `write_cheque_header`.`ID` NOT IN
                (SELECT
                  wc_id
                FROM
                  `write_cheque_setoff_with_paybill`
                WHERE wc_id != '')
                AND `write_cheque_header`.`serialNo` NOT IN
                (SELECT
                  wc_number
                FROM
                  `cuspayment2`
                WHERE wc_number != ''
                GROUP BY wc_number)")->result();
            }

    public function approve_Bill() {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
//       echo $table_size;exit();
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);
//         echo $serialNo;
//		 exit('good');
            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM approve_bill WHERE serialNo='" . $serialNo . "'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  approve_bill SET app='F', appBy = '' WHERE serialNo='" . $serialNo . "'");
                    $sql = $this->db->query("UPDATE  approve_bill SET unappby='" . $_SESSION['session_user_data']['userName'] . "' WHERE serialNo='" . $serialNo . "'");
                    $sql = $this->db->query("UPDATE  approve_bill SET undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {

                }
            }
        }
        return $this->db->trans_complete();
    }



    public function addForm() {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);
//            echo $serialNo;

            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM appgrn WHERE serialNo='" . $serialNo . "'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  appgrn SET app='F', appBy = '' WHERE serialNo='" . $serialNo . "'");
                    $sql = $this->db->query("UPDATE  appgrn SET unappby='" . $_SESSION['session_user_data']['userName'] . "' WHERE serialNo='" . $serialNo . "'");
                    $sql = $this->db->query("UPDATE  appgrn SET undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {

                }
            }
        }
        return $this->db->trans_complete();
    }

    public function unapprove_purchase_order() {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);
//            echo $serialNo;

            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM approvepo WHERE serialNo='$serialNo'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  approvepo SET app='F' WHERE serialNo='" . $serialNo . "'");
                    $sql = $this->db->query("UPDATE  approvepo SET unappby='" . $_SESSION['session_user_data']['userName'] . "' WHERE serialNo='" . $serialNo . "'");
                    $sql = $this->db->query("UPDATE  approvepo SET undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {

                }
            }

        }
        return $this->db->trans_complete();
    }


    public function unapprove_purchase_requestion() {
        //        exit();
                $this->db->trans_start();
                $table_size = $this->input->post('table_size');
                for ($i = 0; $i < $table_size; $i++) {
                    $chk_box = $this->input->post('checkbox' . $i);
                    $serialNo = $this->input->post('serial' . $i);

        //            echo $serialNo;

                    if (isset($chk_box)) {
                        $sql = $this->db->query("SELECT * FROM approvepr WHERE serialNo='$serialNo'");
                        if ($sql->num_rows() > 0) {
        //                    echo '<pre>';
                            $sql = $this->db->query("UPDATE  approvepr SET app='F' WHERE serialNo='" . $serialNo . "'");
                            $sql = $this->db->query("UPDATE  approvepr SET unappby='" . $_SESSION['session_user_data']['userName'] . "' WHERE serialNo='" . $serialNo . "'");
                            $sql = $this->db->query("UPDATE  approvepr SET undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
        //                    print_r($sql->result());
                        }
                    }
                }
        //        exit();
                return $this->db->trans_complete();
            }

            public function unapp_salesReturn() {

                $this->db->trans_start();
                 $table_size = $this->input->post('table_size');
              //   exit($table_size);
                 for ($i = 0; $i < $table_size; $i++) {

                    $chk_box = $this->input->post('checkbox' . $i);
                    $serialNo = $this->input->post('serial' . $i);
                   // exit('fgdfgd');
                    if (isset($chk_box)) {
                        // exit("checked");
                        $sql = $this->db->query("SELECT * FROM app_salesreturn WHERE serialNo='" . $serialNo . "'");
                         if ($sql->num_rows() > 0) {
                            // exit("hit");
                             $sql = $this->db->query("UPDATE  app_salesreturn SET app='F' WHERE serialNo='" . $serialNo . "'");
                             $sql = $this->db->query("UPDATE  sales_return1 SET approval='F' WHERE serialNo='" . $serialNo . "'");
                             $sql = $this->db->query("UPDATE  app_salesreturn SET unappby='" . $_SESSION['session_user_data']['userName'] . "' WHERE serialNo='" . $serialNo . "'");
                             $sql = $this->db->query("UPDATE  app_salesreturn SET undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
         //                    print_r($sql->result());
                         }
                    }
                 }
                  return $this->db->trans_complete();
               //  return true;
             }

             public function unapprove_pi() {
                $this->db->trans_start();
                $table_size = $this->input->post('table_size');
                for ($i = 0; $i < $table_size; $i++) {
                    $chk_box = $this->input->post('checkbox' . $i);
                    $serialNo = $this->input->post('serial' . $i);

                    if (isset($chk_box)) {
                        $sql = $this->db->query("SELECT * FROM approve_pi WHERE serialNo='$serialNo'");
                        if ($sql->num_rows() > 0) {

                            $sql = $this->db->query("UPDATE  approve_pi SET app='F' WHERE serialNo='" . $serialNo . "'");
                            $sql = $this->db->query("UPDATE  approve_pi SET unappby='" . $_SESSION['session_user_data']['userName'] . "' WHERE serialNo='" . $serialNo . "'");
                            $sql = $this->db->query("UPDATE  approve_pi SET undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
                        }
                    }
                }
                return $this->db->trans_complete();
            }

            public function unapprove_Write_chkck() {

                        $this->db->trans_start();
                        $table_size = $this->input->post('table_size');
                        for ($i = 0; $i < $table_size; $i++) {
                            $chk_box = $this->input->post('checkbox' . $i);
                            $serialNo = $this->input->post('serial' . $i);


                            if (isset($chk_box)) {
                                $sql = $this->db->query("SELECT * FROM approve_write_cheque WHERE serialNo='" . $serialNo . "'");
                                if ($sql->num_rows() > 0) {

                                    $sql = $this->db->query("UPDATE  approve_write_cheque SET app='F' WHERE serialNo='" . $serialNo . "'");
                                    $sql = $this->db->query("UPDATE  approve_write_cheque SET unappby='" . $_SESSION['session_user_data']['userName'] . "' WHERE serialNo='" . $serialNo . "'");
                                    $sql = $this->db->query("UPDATE  approve_write_cheque SET undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");

                                }
                            }
                        }
                        return $this->db->trans_complete();
                    }

                public function unapprove_Invoice()
                {
                    $this->db->trans_start();
                    $table_size = $this->input->post('table_size');
                    for ($i = 0; $i < $table_size; $i++) {
                        $chk_box = $this->input->post('checkbox' . $i);
                        $serialNo = $this->input->post('serial' . $i);


                        if (isset($chk_box)) {
                            $sql = $this->db->query("SELECT * FROM approveInvoice WHERE serialNo='$serialNo'");
                            if ($sql->num_rows() > 0) {
                                $sql = $this->db->query("UPDATE  approveInvoice SET app='F',unappby='" . $_SESSION['session_user_data']['userName'] . "',undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
                            }
                        }
                    }
                    return $this->db->trans_complete();
                }

                public function unapprove_issueNote()
                {
                    $this->db->trans_start();
                    $table_size = $this->input->post('table_size');
                    for ($i = 0; $i < $table_size; $i++) {
                        $chk_box = $this->input->post('checkbox' . $i);
                        $serialNo = $this->input->post('serial' . $i);

                        if (isset($chk_box)) {
                            $sql = $this->db->query("SELECT * FROM approveIssueNote WHERE serialNo='$serialNo'");
                            if ($sql->num_rows() > 0) {
                                $sql = $this->db->query("UPDATE  approveIssueNote SET app='F',unappby='" . $_SESSION['session_user_data']['userName'] . "',undate='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
                            }
                        }
                    }

                    return $this->db->trans_complete();
                }

    // 2023/03/10 - Ja000746
    public function loadBudgetRequest_Approvals(){
      return $this->db->query(" SELECT
                                  `budget_request_head`.`id`,
                                  `budget_request_head`.`serialNo`,
                                  `budget_request_head`.`save_username`,
                                  `budget_request_head`.`venName`,
                                  `budget_request_head`.`date`,
                                  `approve_budget_request`.`app_by`,
                                  SUM(`budget_request_grid`.amount) AS amount
                                FROM `budget_request_head`
                                LEFT JOIN  `budget_request_grid`ON (`budget_request_head`.`id` = `budget_request_grid`.`header_id`)
                                LEFT JOIN  `approve_budget_request`ON (`budget_request_head`.`id` = `approve_budget_request`.`header_id`)
                                WHERE
                                    (`approve_budget_request`.`app` != 'F')
                                GROUP BY `budget_request_head`.`id`
                                HAVING amount > 0 ")->result();
    }

    // 2023/03/10 - Ja000746
    public function Unapprove_budget_request(){
      $this->db->trans_start();
      $table_size = $this->input->post('table_size');

      for ($i = 0; $i < $table_size; $i++) {

          $chk_box = $this->input->post('checkbox' . $i);
          $serialNo = $this->input->post('serial' . $i);
          $ID = $this->input->post('ID' . $i);

          if (isset($chk_box)) {

              $loaded_forms = $this->db->query("SELECT
                                                  budget_request_serialNo,
                                                  GROUP_CONCAT( CONCAT( '<br>', loaded_form_name,' serial -',loaded_form_serialNo)  SEPARATOR ' ') AS loaded_form_serialNo_list
                                              FROM budget_request_load
                                              WHERE  budget_request_serialNo = '$serialNo'
                                              GROUP BY budget_request_serialNo")->result();

              $str = "";
              $loaded_form_list = "";

              if(count($loaded_forms)>0){
                $loaded_form_list = $loaded_forms[0]->loaded_form_serialNo_list;
                $str = 'This Budget Request loaded to <br>'.$loaded_form_list.' <br><br>Please delete those transactions to continue.';
                $this->db->trans_rollback();
                return $str;
              }else{
                  $sql = $this->db->query("SELECT * FROM approve_budget_request WHERE serialNo='$serialNo'");
                  if ($sql->num_rows() > 0) {
                      $sql = $this->db->query("UPDATE  approve_budget_request SET app='F',unapp_by='" . $_SESSION['session_user_data']['userName'] . "',unapp_datetime='" . date("Y-m-d h:i:s") . "' WHERE serialNo='" . $serialNo . "'");
                  }
              }

          } else {

          }

      }
      $this->db->trans_complete();
      return "OK";
    }
}