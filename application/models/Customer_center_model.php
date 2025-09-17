<?php
/**
 * Created by PhpStorm.
 * User/Developer: Dinesh Lakmal 
 * Date: 11/29/2016
 * Time: 2:55 PM
 */
class Customer_center_model extends CI_Model {

    public function loadAll_customerPayment() {
        $cus_name =$this->input->post('cus_name');
//        echo $cus_name;
//        return $this->db->query("SELECT * FROM cuspayment1 ORDER BY id")->result();
//        return $this->db->query("SELECT * FROM cuspayment1 INNER JOIN cuspayment2 WHERE cuspayment2.`payment_no`=cuspayment1.`paybillno` AND cuspayment2.`ticked`=1 GROUP BY cuspayment1.`id`;")->result();
        $sql="SELECT * FROM cuspayment1 WHERE cuspayment1.`amount`>0 AND cusname='$cus_name'";
        $result = $this->db->query($sql)->result();
        return $result;
    }

    public function loadAll_Incoice() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT `invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                          FROM invoice1
                               INNER JOIN `invoice4` 
                             ON `invoice1`.`id`=`invoice4`.`id`  INNER JOIN `invoice2`
                             ON `invoice1`.`id`=`invoice2`.`id` WHERE `invoice2`.`format`!='SVAT' AND cusName='$cus_name'")->result();
    }
    public function loadAll_Invoice() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT `invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                          FROM invoice1
                               INNER JOIN `invoice4` 
                             ON `invoice1`.`id`=`invoice4`.`id`  INNER JOIN `invoice2`
                             ON `invoice1`.`id`=`invoice2`.`id` WHERE `invoice2`.`format`!='SVAT' AND cusName='$cus_name'")->result();
    }

    public function loadAll_DispatchNote() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT * FROM `deliverynotes_1` INNER JOIN deliverynotes_4  WHERE deliverynotes_4.id=deliverynotes_1.`id` AND cusName='$cus_name' ORDER BY deliverynotes_1.`id`")->result();
    }

    public function loadAll_CashInvoice() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT * FROM `cash_sale1` INNER JOIN cash_sale4  WHERE cash_sale4.id=cash_sale1.`id` AND cusName='$cus_name' ORDER BY cash_sale1.`id`")->result();
    }

    public function loadAll_SalesReturn() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT * FROM `sales_return1` INNER JOIN sales_return4  WHERE sales_return4.id=sales_return1.`id` AND cusName='$cus_name' AND svat=0 ORDER BY sales_return1.`id`")->result();
    }

    public function loadAll_SvatReturn() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT * FROM `sales_return1` INNER JOIN sales_return4  WHERE sales_return4.id=sales_return1.`id` AND cusName='$cus_name' AND svat=1 ORDER BY sales_return1.`id`")->result();
    }

    public function loadAll_JobOrder() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT * FROM `joborder1` INNER JOIN joborder4  WHERE joborder4.id=joborder1.`id` AND cusName='$cus_name' ORDER BY joborder1.`id`")->result();
    }

    public function get_TotalOpenInvoices() {

        $from = '1900-01-01';

        $to = date('Y-m-d');


        $Query = "CALL AR_AGING_DETAILS_NEW_2_orderby_Customer('" . $from . "','" . $to . "')"; // order bu customer coment by dilan 2016-04-06

        $result = $this->db->query($Query)->result();
        $this->db->free_db_resource();
        $totalOpenInvoice=0;
        foreach($result as $rows){
            $totalOpenInvoice+=(double)$rows->ForeignBalance;

        }
        return $totalOpenInvoice;
    }

    public function loadAll_svatIncoice() {
        $cus_name =$this->input->post('cus_name');
//        return $this->db->query("SELECT * FROM `invoice1` ORDER BY id")->result();
        return $this->db->query("SELECT `invoice1`.`date`,`invoice1`.`serialNo`,`invoice1`.`cusName`,`invoice1`.`username`,`invoice4`.`totalAmount4`,`invoice1`.`id`
                          FROM invoice1
                               INNER JOIN `invoice4`
                             ON `invoice1`.`id`=`invoice4`.`id`  
INNER JOIN `invoice2`
                             ON `invoice1`.`id`=`invoice2`.`id` WHERE 
							 `invoice2`.`format`='SVAT' AND cusName='$cus_name'")->result();
    }

    public function loadAll_Estimate() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT * FROM `estimate_1` INNER JOIN estimate_4  WHERE estimate_4.id=estimate_1.`id` AND cusName='$cus_name' ORDER BY estimate_1.`id`")->result();
    }

    public function loadAll_ProformaInvoice() {
        $cus_name =$this->input->post('cus_name');
        return $this->db->query("SELECT performainv4.*,performainv1.* FROM `performainv1` INNER JOIN performainv4 WHERE performainv4.id=performainv1.`id` AND cusName='$cus_name'  ORDER BY performainv1.`id`")->result();
    }
}