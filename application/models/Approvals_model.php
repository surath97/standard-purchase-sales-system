<?php

//echo  date("Y-m-d h:i:s");
//echo '<br>';
//echo  date("Y-m-d");
//exit();
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer : Dilan Chathuranga Somarathne
 * Date : 2016-02-25
 */

class Approvals_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }
    public function get_all_sales_return(){
        return $this->db->query("SELECT * FROM sales_return1 WHERE approval='F' OR approval IS NULL  ORDER BY id")->result();
    }
    public function app_salesReturn() {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
     //   exit($table_size);
        for ($i = 0; $i < $table_size; $i++) {
           $chk_box = $this->input->post('checkbox' . $i);
           $serialNo = $this->input->post('serial' . $i);
          // exit('fgdfgd');
           if (isset($chk_box)) {
               //exit("checked");
               $sql = $this->db->query("SELECT * FROM app_salesReturn WHERE serialNo='" . $serialNo . "'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  app_salesReturn SET app='T' WHERE serialNo='" . $serialNo . "'");
                    $sql = $this->db->query("UPDATE  sales_return1 SET approval='T' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {
                    $sql = $this->db->query("INSERT INTO app_salesReturn(serialNo,app,salesRtn_id,appBy) VALUES ('" . $serialNo . "','T','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
                    $sql = $this->db->query("UPDATE  sales_return1 SET approval='T' WHERE serialNo='" . $serialNo . "'");

                }
           }else{
              // exit("not checked");
            //    $sql = $this->db->query("SELECT * FROM app_salesReturn WHERE serialNo='" . $serialNo . "'");
                // if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    // $sql = $this->db->query("UPDATE  app_salesReturn SET app='F' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                // } else {
                    // $sql = $this->db->query("INSERT INTO app_salesReturn(serialNo,app,salesRtn_id,appBy) VALUES ('" . $serialNo . "','F','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
                // }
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
                    $sql = $this->db->query("UPDATE  appgrn SET app='T' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {
                    $sql = $this->db->query("INSERT INTO appgrn(serialNo,app,grnID,appBy) VALUES ('" . $serialNo . "','T','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
                }
            } else {

//                $sql = $this->db->query("SELECT * FROM appgrn WHERE serialNo='" . $serialNo . "'");
//                if ($sql->num_rows() > 0) {
////                    echo '<pre>';
//                    $sql = $this->db->query("UPDATE  appgrn SET app='F' WHERE serialNo='" . $serialNo . "'");
////                    print_r($sql->result());
//                } else {
//                    $sql = $this->db->query("INSERT INTO appgrn(serialNo,app,grnID,appBy) VALUES ('" . $serialNo . "','F','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
//                }
            }
        }
        return $this->db->trans_complete();
    }

    public function approve_Write_chkck() {
//        echo 'lkoihoiho';
//        exit();
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);

//            echo $serialNo;exit('f');
            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM approve_write_cheque WHERE serialNo='" . $serialNo . "'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  approve_write_cheque SET app='T' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {
//                    echo 'sdfsdfsdfs';
//                    exit();
                    try {
//                        echo 'safasf dila';
//                                                exit();
                        $sql = $this->db->query("INSERT INTO approve_write_cheque(serialNo,app,write_ckID,appBy,dateTime,date,M_ID) VALUES ('" . $serialNo . "','T','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "','" . date("Y-m-d") . "','" . $serialNo . "')");
                    } catch (Exception $exc) {
                        echo $exc->getMessage();
                        exit();
//                        echo $exc->getTraceAsString();
                    }
                }
            } else {

                $sql = $this->db->query("SELECT * FROM approve_write_cheque WHERE serialNo='" . $serialNo . "'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  approve_write_cheque SET app='F' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {
                    try {
                        $sql = $this->db->query("INSERT INTO approve_write_cheque(serialNo,app,write_ckID,appBy,dateTime,date,M_ID) VALUES ('" . $serialNo . "','F','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "','" . date("Y-m-d") . "','" . $serialNo . "')");
                    } catch (Exception $exc) {
                        echo $exc->getMessage();
                        exit();
                        echo $exc->getTraceAsString();
                    }
                }
            }
        }
        return $this->db->trans_complete();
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
                    $sql = $this->db->query("UPDATE  approve_bill SET app='T' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {
//                    echo 'l;khjio;h;ok';
//                                        exit();
                    try {
                        $sql = $this->db->query("INSERT INTO approve_bill(serialNo,app,billID,appBy,dateTime,date) VALUES ('" . $serialNo . "','T','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "','" . date("Y-m-d") . "')");
                    } catch (Exception $exc) {
                        echo $exc->getMessage();
                        exit();
                    }
                }
            } else {

//                 $sql = $this->db->query("SELECT * FROM approve_bill WHERE serialNo='" . $serialNo . "'");
//                 if ($sql->num_rows() > 0) {
// //                    echo '<pre>';
//                     $sql = $this->db->query("UPDATE  approve_bill SET app='F' WHERE serialNo='" . $serialNo . "'");
// //                    print_r($sql->result());
//                 } else {

//                     try {

//                         $sql = $this->db->query("INSERT INTO approve_bill(serialNo,app,billID,appBy,dateTime,date) VALUES ('" . $serialNo . "','F','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "','" . date("Y-m-d") . "')");
//                     } catch (Exception $exc) {
//                         echo $exc->getMessage();
//                         exit();
//                     }
//                 }
            }
        }
        // exit();
        return $this->db->trans_complete();
    }

    public function updateForm() {
        $data = array(
            'name' => $this->input->post('name'),
            'description' => $this->input->post('description'),
        );
        $where['id_areaList'] = $this->input->post('id_areaList');
//        echo '<pre>';
//        print_r($data);
//        print_r($where);
//            exit();
        return $this->db->update('areaList', $data, $where);
    }

    public function removeForm() {
        $data = array(
            'status' => 0,
        );
        $where['id_areaList'] = $this->input->post('id_areaList');
        return $this->db->update('areaList', $data, $where);
    }

    public function loadList() {
        return $res = $this->db->select('*')
                        ->from('areaList')
                        ->get()->result();
    }

//  ----------------------------------  olemi---------------------------------

    public function get_list() {

        return $res = $this->db->select('*')
                        ->from('maintanance_service')
//            ->where('status = 1')
                        ->get()->result();
    }

    public function update_task_list() {
        try {
            $begining_rows = $this->input->post('begining_rows');
            $total_table_rows = $this->input->post('total_table_rows');
            $i = 1;

            $this->db->trans_start();

            for ($i; $i <= $begining_rows; $i++) {

                if ($this->input->post('status_' . $i) == '1') {
                    $status = 1;
                } else {
                    $status = 0;
                }
                $task = array(
                    'name' => $this->input->post('name_' . $i),
                    'discription' => $this->input->post('discription_' . $i),
                    'status' => $status,
                );
                $where['id_maintanance_service'] = $this->input->post('id_' . $i);
                $this->db->update('maintanance_service', $task, $where);
            }

            if ($total_table_rows > $begining_rows) {
                if ($this->input->post('status_' . $i) == '1') {
                    $status = 1;
                } else {
                    $status = 0;
                }
                for ($i; $i <= $total_table_rows; $i++) {
                    $task = array(
                        'name' => $this->input->post('name_' . $i),
                        'discription' => $this->input->post('discription_' . $i),
                        'status' => $status,
                    );
                    $this->db->insert('maintanance_service', $task);
                }
            }

            return $this->db->trans_complete();
        } catch (Exception $exc) {
//            $this->session->set_flashdata('message', 'error');
//            redirect('security');
            return FALSE;
        }
    }

    public function UpdateJob() {
        try {
            $this->db->trans_start();

            $id_job = $this->input->post('id_job');
            $repair_service = $this->input->post('repair_service');
            $maintanence_service = $this->input->post('maintanence_service');

            $repair_service_val = (!empty($repair_service) && $repair_service == 'repair_service') ? 1 : 0;
            $maintanence_service_val = (!empty($maintanence_service) && $maintanence_service == 'maintanence_service') ? 1 : 0;

            $data = array(
                'job_number' => $this->input->post('job_number'),
                'repair_service' => $repair_service_val,
                'maintanence_service' => $maintanence_service_val,
                'date_start' => $this->input->post('date_start'),
                'date_end' => $this->input->post('date_end'),
                'job_note' => $this->input->post('job_note'),
            );

            $where['id_job'] = $this->input->post('id_job');
//            echo '<pre>';            print_r($where);
//            exit();
            $this->db->update('job', $data, $where);


            $query = "SELECT * FROM init_item "
                    . " WHERE init_item.status = 1 AND"
                    . " init_item.is_used = 1 AND"
                    . " init_item.used_job_id = " . $id_job;
            $data = $this->db->query($query);
            $reult = $data->result();

            foreach ($reult as $r) {
                $id_array['ItemID'] = $r->ItemID;
                $change_array['is_used'] = '0';
                $final_reult = $this->db->update('init_item', $change_array, $id_array);
            }
//         echo '<pre>';  print_r($reult);
//         echo '<pre>';  print_r($final_reult);

            if (isset($_POST['items_used'])) {
                $items_used = $_POST['items_used'];
//                print_r($items_used);
                foreach ($items_used as $item) {
                    $id_item['ItemID'] = $item;
                    $values_array['is_used'] = '1';
                    $values_array['used_job_id'] = $id_job;
                    $values_array['used_date'] = $this->input->post('date_start');
                    $final_reult = $this->db->update('init_item', $values_array, $id_item);
//                    echo '<pre>';  print_r($values_array);
                }
            }
            /*    if (isset($_POST['items_used'])) {
              if (is_array($_POST['items_used'])) {
              foreach ($_POST['items_used'] as $value) {
              echo $value;
              }
              } else {
              $value = $_POST['items_used'];
              echo $value;
              }
              }
             */
            return $this->db->trans_complete();
        } catch (Exception $exc) {
//            $this->session->set_flashdata('message', 'error');
//            redirect('security');
            return FALSE;
        }
    }

    public function removeJob() {
        try {
            $this->db->trans_start();

            $id_job = $this->input->post('id_job');

            $query = "SELECT * FROM init_item "
                    . " WHERE init_item.status = 1 AND"
                    . " init_item.is_used = 1 AND"
                    . " init_item.used_job_id = " . $id_job;
            $data = $this->db->query($query);
            $reult = $data->result();

            foreach ($reult as $r) {
                $id_array['ItemID'] = $r->ItemID;
                $change_array['is_used'] = '0';
                $this->db->update('init_item', $change_array, $id_array);
            }

            $data = array('status' => 0);

            $where['id_job'] = $this->input->post('id_job');

            $this->db->update('job', $data, $where);

            return $this->db->trans_complete();
        } catch (Exception $exc) {
//            $this->session->set_flashdata('message', 'error');
//            redirect('security');
            return FALSE;
        }
    }

    public function save_new_job() {

        $this->db->trans_start();
//        $vehicle_id = $this->input->post('vehicle_id');
//        $job_number = $this->input->post('job_number');
        $repair_service = $this->input->post('repair_service');
        $maintanence_service = $this->input->post('maintanence_service');
//        $date_start = $this->input->post('date_start');
//        $job_note = $this->input->post('job_note');

        $repair_service_val = (!empty($repair_service) && $repair_service == 'repair_service') ? 1 : 0;
        $maintanence_service_val = (!empty($maintanence_service) && $maintanence_service == 'maintanence_service') ? 1 : 0;

        $data = array(
            'vehicle_id' => $this->input->post('vehicle_id'),
            'job_number' => $this->input->post('job_number'),
            'repair_service' => $repair_service_val,
            'maintanence_service' => $maintanence_service_val,
            'date_start' => $this->input->post('date_start'),
            'job_note' => $this->input->post('job_note'),
        );

//            echo '<pre>';            print_r($data);
//            exit();
        $this->db->insert('job', $data);
        $job_id = $this->db->insert_id();

        if (!empty($maintanence_service) && $maintanence_service == 'maintanence_service') {
            $task_list = $this->db->select('id_maintanance_service')
                            ->from('maintanance_service')
                            ->where('status = 1')
                            ->get()->result();

            foreach ($task_list as $task_list_item) {
//                    echo $task_list_item->id_maintanance_service;
                $maintanence_data = array(
                    'job_id' => $job_id,
                    'maintanence_service_id' => $task_list_item->id_maintanance_service,
                    'progress_level' => '0',
                    'status' => 1,
                );
                $this->db->insert('job_maintanence_service', $maintanence_data);
            }
//                print_r($task_list);
//                exit();
        }
        return $this->db->trans_complete();
    }

    public function load_jobs() {
        return $res = $this->db->select('*')
                        ->from('job')
                        ->join('vehicle', 'job.vehicle_id = vehicle.vehicle_id')
                        ->join('customer', 'customer.customer_id = vehicle.customer_id')
                        ->where('job.status = 1')
                        ->get()->result();
//echo '<pre>'; print_r($res);
// exit();
    }

    public function load_job_data($job) {
//        echo 'model '.$job;
        return $res = $this->db->select('*')
                        ->from('job')
                        ->join('vehicle', 'job.vehicle_id = vehicle.vehicle_id')
                        ->join('customer', 'customer.customer_id = vehicle.customer_id')
                        ->where('job.status = 1')
                        ->where('job.id_job = ', $job)
                        ->get()->result();
//echo '<pre>'; print_r($res);
// exit();
    }

    public function load_tasks($job) {
        return $res = $this->db->select('*')
                        ->from('job_maintanence_service')
                        ->join('maintanance_service', 'maintanance_service.id_maintanance_service = job_maintanence_service.maintanence_service_id')
                        ->where('job_maintanence_service.job_id =', $job)
                        ->get()->result();
//echo '<pre>'; print_r($res);
// exit();
    }

    public function loadApprovals() {
        return $this->db->query('SELECT `serialNo` , `app` , `grnID` FROM  `stock`.`appgrn`;')->result();
    }

    public function loadGRNAll_notApprovals() {
//        return $this->db->query("SELECT * FROM grnsave1 ORDER BY id")->result();
        return $this->db->query("SELECT  `grnsave1`.`serialNo`, `grnsave1`.`id`
                                    , `grnsave1`.`cusName`
                                    , `grnsave1`.`username`
                                    , `grnsave1`.`date`
                                    , `grnsave4`.`totalAmount4`
                                   ,`appgrn`.`app`
                                FROM
                                   `grnsave1`
                                    INNER JOIN `grnsave4`
                                        ON (`grnsave1`.`id` = `grnsave4`.`id`)
                                    LEFT JOIN  `appgrn`
                                        ON (`grnsave1`.`serialNo`=`appgrn`.`serialNo`)
                                        WHERE   `appgrn`.`app` !='T'  OR `appgrn`.`app`IS NULL")->result();
//        return $this->db->query("SELECT
//                                    `grnsave1`.`serialNo`
//                                    , `grnsave1`.`cusName`
//                                    , `grnsave1`.`date`
//                                    , `grnsave4`.`totalAmount4`
//                                    ,`appgrn`.`app`
//                                FROM
//                                    `stock`.`grnsave4`
//                                    INNER JOIN `stock`.`grnsave1`
//                                        ON (`grnsave4`.`id` = `grnsave1`.`id`)
//                                    INNER JOIN `stock`.`appgrn`
//                                        ON (`appgrn`.`serialNo` = `grnsave1`.`serialNo`)
//                                        WHERE   `appgrn`.`app` !='T'")->result();
    }

    public function loadBill_All_notApprovals() {
        return $this->db->query("SELECT
                                `bill_header`.`Name_Vendor`
                                ,`bill_header`.`ID`
                                 , `bill_header`.`SerialNo`
                                , `bill_header`.`Bill_No`
                                , `bill_header`.`Date`
                                , `bill_header`.`Amount`
                               , `approve_bill`.`app`
							   , bill_header.Save_user AS `username`
                            FROM
                                `bill_header`
                                LEFT JOIN  `approve_bill`
                                ON (`bill_header`.`SerialNo` = `approve_bill`.`serialNo` )
                                WHERE   `approve_bill`.`app` != 'T' OR `approve_bill`.`app`IS NULL")->result();
    }

    public function loadWriteChques_notApprovals() {
        return $this->db->query("SELECT
			    `write_cheque_header`.`ID`,
			    `write_cheque_header`.`serialNo`
				,`write_cheque_header`.`Save_user`
			    , `write_cheque_header`.`Name_Vendor`
			    , `write_cheque_header`.`Date`
			    , `write_cheque_header`.`Amount`
			   , `approve_write_cheque`.`app`
				FROM
				   `write_cheque_header`
				    LEFT JOIN  `approve_write_cheque`
					ON (`write_cheque_header`.`ID` = `approve_write_cheque`.`M_ID`)
					   WHERE   `approve_write_cheque`.`app` != 'T' OR `approve_write_cheque`.`app`IS NULL
                       AND `write_cheque_header`.`Amount`<> 0 -- MHP (2021/10/06) Ja000128
    ")->result();
    }






    //-------------------------BY NUSHKY----------------------//

        public function approve_pi() {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);
            // echo $serialNo;exit('as');
            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM approve_pi WHERE serialNo='$serialNo'");
                if ($sql->num_rows() > 0) {

                    $sql = $this->db->query("UPDATE  approve_pi SET app='T' WHERE serialNo='" . $serialNo . "'");
                } else{
                    $sql = $this->db->query("INSERT INTO approve_pi(serialNo,app,piID,appBy) VALUES ('" . $serialNo . "','T','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
                }
            }
        }
        return $this->db->trans_complete();
    }


    public function loadpi_notApprovals(){
        return $this->db->query("SELECT performainv1.`Address`,performainv1.`cusName`,performainv1.`date`,performainv1.`datetime`,performainv1.`id`,performainv1.`serialNo`,performainv1.`class`,performainv1.`memo`,performainv1.`username`,

                                    performainv4.`footer_cmb`,performainv4.`qty`,performainv4.`amount`,performainv4.`advance`,performainv4.`discount`,performainv4.`serialNo` AS prf4serial,performainv4.`totalAmount1`,performainv4.`totalAmount2`,performainv4.`totalAmount3`,performainv4.`totalAmount4`,

                                    approve_pi.app,approve_pi.appBy,approve_pi.piID,approve_pi.serialNo AS appPiSerial

                                    FROM `performainv1`

                                    INNER JOIN performainv4
                                    INNER JOIN approve_pi

                                    WHERE approve_pi.serialNo = performainv1.`serialNo`
                                    AND approve_pi.app='F'
                                    AND performainv4.id=performainv1.`id`

                                    ORDER BY  performainv1.`id` DESC ")->result();
    }


    public function approve_purchase_requestion() {
//        exit();
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);

        //    echo $serialNo;exit('testing');

            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM approvepr WHERE serialNo='$serialNo'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  approvepr SET app='T' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {
                    $sql = $this->db->query("INSERT INTO approvepr(serialNo,app,grnID,appBy) VALUES ('" . $serialNo . "','T','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
                }
            } else {

//                $sql = $this->db->query("SELECT * FROM appgrn WHERE serialNo='" . $serialNo . "'");
//                if ($sql->num_rows() > 0) {
////                    echo '<pre>';
//                    $sql = $this->db->query("UPDATE  appgrn SET app='F' WHERE serialNo='" . $serialNo . "'");
////                    print_r($sql->result());
//                } else {
//                    $sql = $this->db->query("INSERT INTO appgrn(serialNo,app,grnID,appBy) VALUES ('" . $serialNo . "','F','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
//                }
            }
        }
//        exit();
        return $this->db->trans_complete();
    }


    public function approve_purchase_order() {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');

        for ($i = 0; $i < $table_size; $i++) {

            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);

            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM approvepo WHERE serialNo='$serialNo'");
                if ($sql->num_rows() > 0) {
//                    echo '<pre>';
                    $sql = $this->db->query("UPDATE  approvepo SET app='T' WHERE serialNo='" . $serialNo . "'");
//                    print_r($sql->result());
                } else {
                    $sql = $this->db->query("INSERT INTO approvepo(serialNo,app,grnID,appBy) VALUES ('" . $serialNo . "','T','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
                }
            } else {

//                $sql = $this->db->query("SELECT * FROM appgrn WHERE serialNo='" . $serialNo . "'");
//                if ($sql->num_rows() > 0) {
////                    echo '<pre>';
//                    $sql = $this->db->query("UPDATE  appgrn SET app='F' WHERE serialNo='" . $serialNo . "'");
////                    print_r($sql->result());
//                } else {
//                    $sql = $this->db->query("INSERT INTO appgrn(serialNo,app,grnID,appBy) VALUES ('" . $serialNo . "','F','" . $serialNo . "','" . $_SESSION['session_user_data']['userName'] . "')");
//                }
            }
        }

        return $this->db->trans_complete();
    }

    public function approvenot_purchase_requestion(){

        // return $this->db->query(" SELECT p1.* FROM pr_save1 p1 LEFT JOIN approvepr apr ON p1.serialNo = apr.serialNo WHERE apr.app != 'T'  OR apr.app IS NULL")->result();
        return $this->db->query(" SELECT
                                    p1.* ,
                                    p4.qty
                                FROM pr_save1 p1
                                JOIN pr_save4 p4 ON p4.serialNo = p1.serialNo
                                LEFT JOIN approvepr apr
                                ON p1.serialNo = apr.serialNo
                                WHERE
                                    apr.app != 'T'
                                    OR apr.app IS NULL")->result();

    }

    public function approvenot_purchase_order(){
        return $this->db->query("SELECT po1.* FROM posave1 po1 LEFT JOIN approvepo appo ON po1.serialNo = appo.serialNo WHERE appo.app != 'T'  OR appo.app IS NULL")->result();


    }


    public function load_not_approve_estimates()
    {
        return $this->db->query("SELECT
        *
      FROM
        (SELECT
          `joborder2`.po_no,
          `joborder1`.`date`,
          `joborder1`.`serialNo`,
          `joborder1`.`cusName`,
          `joborder1`.`username`,
          `joborder4`.`totalAmount4`,
          `joborder1`.`id`,
          'Main' AS `type`
        FROM
          joborder1
          LEFT JOIN joborder4
            ON joborder4.id = joborder1.id
          LEFT JOIN joborder2
            ON joborder2.id = joborder1.id
          LEFT JOIN approve_estimate
            ON approve_estimate.serialNo = joborder1.`serialNo`
        WHERE approve_estimate.app = 'F'
          OR `approve_estimate`.`app` IS NULL
        UNION
        ALL
        SELECT
          `sup_estimate2`.po_no,
          `sup_estimate1`.`date`,
          `sup_estimate1`.`serialNo`,
          `sup_estimate1`.`cusName`,
          `sup_estimate1`.`username`,
          `sup_estimate4`.`totalAmount4`,
          `sup_estimate1`.`id`,
          'Sub' AS `type`
        FROM
          sup_estimate1
          LEFT JOIN sup_estimate4
            ON sup_estimate4.id = sup_estimate1.id
          LEFT JOIN sup_estimate2
            ON sup_estimate2.id = sup_estimate1.id
          LEFT JOIN approve_estimate
            ON approve_estimate.supliment_serial = sup_estimate1.`serialNo`
        WHERE approve_estimate.app = 'F'
          OR `approve_estimate`.`app` IS NULL) AS tbl
      ORDER BY tbl.serialNo ")->result();
    }

    public function load_not_approve_jobCard()
    {
        return $this->db->query("SELECT
        `estimate_2`.po_no,
        `estimate_1`.`date`,
        `estimate_1`.`serialNo`,
        `estimate_1`.`cusName`,
        `estimate_1`.`username`,
        `estimate_4`.`totalAmount4`,
        `estimate_1`.`id`
      FROM
        estimate_1
        LEFT JOIN estimate_4
          ON estimate_4.id = estimate_1.id
        LEFT JOIN estimate_2
          ON estimate_2.id = estimate_1.id
        LEFT JOIN approve_jobcard
          ON approve_jobcard.serialNo = estimate_1.`serialNo`
      WHERE approve_jobcard.app = 'F'
        OR `approve_jobcard`.`app` IS NULL
        ORDER BY `estimate_1`.`id` DESC")->result();
    }


    public function approve_estimate()
    {

        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);
            $suppEstSerialNo = $this->input->post('serial2' . $i);
            $jobId = $this->input->post('jobId' . $i);

            if (!empty($serialNo)) {
                $mainEstNo = $this->input->post('serial' . $i);
            }else{
                $mainEstNo = NULL;
            }

            if (!empty($suppEstSerialNo)) {
                $suppEstNo = $this->input->post('serial2' . $i);
            }else{
                $suppEstNo = NULL;
            }

        //    echo $serialNo;exit('f');
            if (isset($chk_box)) {
                if (!empty($mainEstNo)) {
                    $sql = $this->db->query("SELECT * FROM approve_estimate WHERE serialNo='" . $mainEstNo . "'");
                    if ($sql->num_rows() > 0) {

                        $sql = $this->db->query("UPDATE  approve_estimate SET app='T' WHERE serialNo='" . $mainEstNo . "'");

                    } else {
                        try {
                            $sql = $this->db->query("INSERT INTO approve_estimate(serialNo,app,jobId,appBy,dateTime,date) VALUES ('" . $mainEstNo . "','T','" . $jobId . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "','" . date("Y-m-d") . "')");
                        } catch (Exception $exc) {
                            echo $exc->getMessage();
                            exit();
    //                        echo $exc->getTraceAsString();
                        }
                    }
                }elseif (!empty($suppEstNo)) {
                    $sql = $this->db->query("SELECT * FROM approve_estimate WHERE supliment_serial='" . $suppEstNo . "'");
                    if ($sql->num_rows() > 0) {

                        $sql = $this->db->query("UPDATE  approve_estimate SET app='T' WHERE supliment_serial='" . $suppEstNo . "'");

                    } else {
                        try {
                            $sql = $this->db->query("INSERT INTO approve_estimate(supliment_serial,app,jobId,appBy,dateTime,date) VALUES ('" . $suppEstNo . "','T','" . $jobId . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "','" . date("Y-m-d") . "')");
                        } catch (Exception $exc) {
                            echo $exc->getMessage();
                            exit();
    //                        echo $exc->getTraceAsString();
                        }
                    }
                }

            }

        }
        return $this->db->trans_complete();
    }


    public function approve_jobCard()
    {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);
            $jobId = $this->input->post('jobId' . $i);

        //    echo $serialNo;exit('f');
            if (isset($chk_box)) {
                $sql = $this->db->query("SELECT * FROM approve_jobcard WHERE serialNo='" . $serialNo . "'");
                if ($sql->num_rows() > 0) {

                    $sql = $this->db->query("UPDATE  approve_jobcard SET app='T' WHERE serialNo='" . $serialNo . "'");

                } else {
                    try {
                        $sql = $this->db->query("INSERT INTO approve_jobcard(serialNo,app,estimateId,appBy,dateTime,date) VALUES ('" . $serialNo . "','T','" . $jobId . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "','" . date("Y-m-d") . "')");
                    } catch (Exception $exc) {
                        echo $exc->getMessage();
                        exit();
//                        echo $exc->getTraceAsString();
                    }
                }
            }

        }
        return $this->db->trans_complete();
    }


    // 2023/03/10 - Ja000746
    public function loadBudgetRequest_notApprovals() {
        return $this->db->query("SELECT
                                    `budget_request_head`.`id`,
                                    `budget_request_head`.`serialNo`,
                                    `budget_request_head`.`save_username`,
                                    `budget_request_head`.`venName`,
                                    `budget_request_head`.`date`,
                                    `approve_budget_request`.`app`,
                                    SUM(`budget_request_grid`.amount) AS amount
                                FROM `budget_request_head`
                                LEFT JOIN  `budget_request_grid`ON (`budget_request_head`.`id` = `budget_request_grid`.`header_id`)
                                LEFT JOIN  `approve_budget_request`ON (`budget_request_head`.`id` = `approve_budget_request`.`header_id`)
                                WHERE
                                    (`approve_budget_request`.`app` != 'T' OR `approve_budget_request`.`app`IS NULL)
                                GROUP BY `budget_request_head`.`id`
                                HAVING amount > 0 ")->result();
    }

    // 2023/03/10 - Ja000746
    public function approve_budget_request() {

        $this->db->trans_start();
        $table_size = $this->input->post('table_size');

        for ($i = 0; $i < $table_size; $i++) {

            $chk_box = $this->input->post('checkbox' . $i);
            $serialNo = $this->input->post('serial' . $i);
            $ID = $this->input->post('ID' . $i);

            if (isset($chk_box)) {

                $sql = $this->db->query("SELECT * FROM approve_budget_request WHERE serialNo='" . $serialNo . "'");

                if ($sql->num_rows() > 0) {

                    $sql = $this->db->query("UPDATE  approve_budget_request SET app='T' WHERE serialNo='" . $serialNo . "'");

                } else {

                    try {
                        $sql = $this->db->query("INSERT INTO approve_budget_request(serialNo, app, header_id, app_by, app_datetime) VALUES ('" . $serialNo . "','T','" . $ID . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "')");
                    } catch (Exception $exc) {
                        echo $exc->getMessage();
                        exit();
                    }

                }

            } else {

                // $sql = $this->db->query("SELECT * FROM approve_budget_request WHERE serialNo='" . $serialNo . "'");

                // if ($sql->num_rows() > 0) {

                //     $sql = $this->db->query("UPDATE  approve_budget_request SET app='F' WHERE serialNo='" . $serialNo . "'");

                // } else {

                //     try {
                //         $sql = $this->db->query("INSERT INTO approve_budget_request(serialNo, app, header_id, app_by, app_datetime) VALUES ('" . $serialNo . "','F','" . $ID . "','" . $_SESSION['session_user_data']['userName'] . "','" . date("Y-m-d h:i:s") . "')");
                //     } catch (Exception $exc) {
                //         echo $exc->getMessage();
                //         exit();
                //         echo $exc->getTraceAsString();
                //     }

                // }

            }

        }
        return $this->db->trans_complete();
    }


}
