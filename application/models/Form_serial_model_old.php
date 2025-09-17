<?php

/*
******************* DEVELOPER - NUSHKY **********************
******************* OWN SERIAL NUMBERS **********************
******************* Dec 19        2016 **********************
*************************************************************
*/

class Form_serial_model extends CI_Model{

    public function serialData(){
        return $this->db->query("SELECT * FROM form_serial")->result();
    }

    public function classserialData(){
        return $this->db->query("SELECT * FROM class_form_serial")->result();
    }

    public function updateSerialDB(){
        $this->db->trans_start();

            $rowCount   =   $this->input->post("rowCount");

            for($i=0;$i<$rowCount;$i++){

                $form   =   $this->input->post("form".$i);

                if(!empty($form)){
                    $where          =   null;

                    $where['form']  =   $form;

                    $data           =   array("num"=>(float)str_replace(",","",$this->input->post("num".$i)),
                                              "start"=>$this->escapeWrong($this->input->post("start".$i))
                                              );
                    $this->db->update("form_serial",$data,$where);
                }
            }

        return $this->db->trans_complete();
    }

    public function updateClassSerialDB(){
        $this->db->trans_start();

            $rowCount   =   $this->input->post("rowCount2");

            for($i=0;$i<$rowCount;$i++){

                $form   =   $this->input->post("class_w_serial_form".$i);

                if(!empty($form)){
                    $where          =   null;

                    $where['form']  =   $form;

                    $data           =   array("serial_active"=>(float)str_replace(",","",$this->input->post("serial_active".$i))

                                              );
                    $this->db->update("class_form_serial",$data,$where);
                }
            }

        return $this->db->trans_complete();
    }




    public function escapeWrong($str){

        $str    =   str_replace(",","",$str);
        $str    =   str_replace("'","",$str);
        $str    =   str_replace("`","",$str);
        $str    =   str_replace(";","",$str);
        $str    =   str_replace('"',"",$str);
        $str    =   str_replace('~',"",$str);
        $str    =   str_replace('<',"",$str);
        $str    =   str_replace('>',"",$str);
        return $str;
    }

    public function setSerialNumber($form,$num,$sindex){
        if(!empty($form)){
            $this->db->trans_start();

            $where['form']  =   $form;

            $data           =   array("num"=>$num,
                                       "start"=>$sindex);

            $this->db->update("form_serial",$data,$where);

            return $this->db->trans_complete();
        }else{
            return false;
        }
    }

    public function getRealSerialNumber($form){
        $this->db->trans_start();
        $serialNo   =   $this->getSerialNumber($form);

        $realSerial =   $this->validateSerial($serialNo,$form);

        $this->db->trans_complete();

        return $realSerial;
    }

    public function getSerialNumber($form){

        $form2  =   $this->db->escape($form);

        $res    =   $this->db->query("SELECT * FROM form_serial WHERE form=$form2")->result();
        // print_r($res);exit();
        if(isset($res[0])){
            $serial =   $res[0]->start.$res[0]->num;
            return $serial;
        }else{
            return "";
        }



    }

    public function updateSerial($form){
        $form   =   $this->db->escape($form);
        $sql    =   $this->db->query("UPDATE form_serial SET num=num+1 WHERE form=$form");
    }

    public function validateSerial($serialNo,$form){
        $this->db->trans_start();

        while($this->checkSerial($serialNo,$form)==false){

            $this->updateSerial($form);
            $serialNo   =   $this->getSerialNumber($form);
        }

        $this->db->trans_complete();

        return $serialNo;
    }

    public function checkSerial($serialNo,$form){

        if($form=='Invoice'){$func="get_invoiceList";}
        if($form=='Invoice2'){$func="get_invoiceList";}
        if($form=='SVATInvoice'){$func="get_invoiceList";}
        if($form=='Cinvoice'){$func="get_cashinvoiceList";}
        if($form=='GRN'){$func="get_grnList";}
        if($form=='Item Receipt'){$func="get_itrcList";}
        if($form=='GRNRETURN'){$func="get_grnreturnList";}
        if($form=='PR'){$func="get_prList";}
        if($form=='PO'){$func="get_poList";}
        if($form=='Issue Note'){$func="get_issuenoteList";}
        if($form=='Job Order'){$func="get_joborderList";}
        if($form=='Estimate'){$func="get_estimateList";}
        if($form=='Performa Invoice'){$func="get_PIList";}
        if($form=='Sales Return'){$func="get_SRList";}
        if($form=='SVAT Return'){$func="get_SRList";}
        if($form=='Dispatch Note'){$func="get_DNList";}
        if($form=='Gate Pass'){$func="get_GPList";}
        if($form=='Gate Pass Return'){$func="get_GPRList";}
        if($form=='Call Sheet'){$func="get_CSList";}
        if($form=='Stock Transfer'){$func="get_STList";}
        if($form=='Item Transfer'){$func="get_ITList";}
        if($form=='Journal'){$func="get_JournalList";}
        if($form=='OBVendor'){$func="get_vendorOB";}
        if($form=='OBVendorGRN'){$func="get_grnList";}
        if($form=='PreSales Return'){$func="get_PSRList";}

        if($form=='OBCustomer'){$func="get_customerOB";}
        if($form=='OBCustomerGRN'){$func="get_grnList";}
        if($form=='VendorNew'){$func="get_vendorList";}
        if($form=='CustomerNew'){$func="get_customerList";}
        if($form=='WC'){$func="get_wcList";}
        if($form=='PettyCash'){$func="get_wcList";}
        if($form=='Bill'){$func="get_billList";}
        if($form=='CusPayment'){$func="get_CusPaymentList";}
        if($form=='LoadingSheet'){$func="get_STList";}
        if($form=='stage  1'){$func="get_ITList1";}
        if($form=='stage  2'){$func="get_ITList2";}
        if($form=='stage  3'){$func="get_ITList3";}
        if($form=='stage  4'){$func="get_ITList4";}
        if($form=='stage  5'){$func="get_ITList5";}
        if($form=='fund transfer'){$func="get_fundtransferList";}
        if($form=='Service po'){$func="get_ServicepoList";}
        if($form=='Deposit'){$func="get_DepositList";}
        if($form=='Stock Adjustment'){$func="get_StockAdjustmentList";}
        if($form=='Serial Adjustment'){$func="get_SerialAdjustmentList";}
        if($form=='Pay bill'){$func="get_PaybillList";}
        if($form=='MRN'){$func="get_MrnList";}
        if($form=='BN_Price_Change'){$func="get_BNPriceChange";}
        if($form=='PreCosting'){$func="get_PreCosting";}
        if($form=='PostCosting'){$func="get_PostCosting";}

        $res    =   $this->{$func}($serialNo);

        if(count($res)>0){
            return false;
        }else{
            return true;
        }
    }

    public function get_invoiceList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM invoice1 WHERE serialNo=$serial")->result();
    }

    public function get_cashinvoiceList($serial){
        $serial =   $this->db->escape($serial);

        return $this->db->query("SELECT * FROM cash_sale1 WHERE serialNo=$serial")->result();
    }
    public function get_grnList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM grnsave1 WHERE serialNo=$serial")->result();
    }

    public function get_grnreturnList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM grn_return1 WHERE serialNo=$serial")->result();
    }

    public function get_prList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM pr_save1 WHERE serialNo=$serial")->result();
    }
    public function get_poList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM posave1 WHERE serialNo=$serial")->result();
    }

    public function get_issuenoteList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM issuenotes1 WHERE serialNo=$serial")->result();
    }

    public function get_joborderList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM joborder1 WHERE serialNo=$serial")->result();
    }
    public function get_estimateList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM estimate_1 WHERE serialNo=$serial")->result();
    }
    public function get_PIList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM performainv1 WHERE serialNo=$serial")->result();
    }

    public function get_SRList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM sales_return1 WHERE serialNo=$serial")->result();
    }

    public function get_PSRList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM presales_return1 WHERE serialNo=$serial")->result();
    }

    public function get_DNList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM deliverynotes_1 WHERE serialNo=$serial")->result();
    }

    public function get_GPList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM gate_pass1 WHERE serialNo=$serial")->result();
    }

    public function get_GPRList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM gate_pass_return1 WHERE serialNo=$serial")->result();
    }
    public function get_CSList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM call_sheet1 WHERE serialNo=$serial")->result();
    }
    public function get_STList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM stand_stock_tout_header WHERE refNumber=$serial")->result();
    }
    public function get_ITList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM itemtransfer_header WHERE serialNo=$serial")->result();
    }
    public function get_JournalList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM jurnal1 WHERE jurnelno=$serial")->result();
    }
    public function get_vendorOB($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM vendor_ob_header WHERE serialNo=$serial")->result();
    }

    public function get_customerOB($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM customer_ob_header WHERE serialNo=$serial")->result();
    }
    public function get_itrcList($serial){
        $serial =   $this->db->escape($serial);
//        return $this->db->query("SELECT serialNo FROM grnsave1  WHERE serialNo=$serial UNION ALL select serialNo FROM grnsave1_temp WHERE serialNo=$serial")->result();
        return $this->db->query("SELECT item_reciept_serial FROM grnsave1  WHERE item_reciept_serial=$serial")->result();
    }

    public function get_vendorList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM customerlist1 WHERE cc=$serial")->result();
    }
    public function get_customerList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM vender1 WHERE cc=$serial")->result();
    }
    public function get_wcList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT SerialNo FROM write_cheque_header WHERE SerialNo=$serial")->result();
    }

    public function get_billList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT SerialNo FROM bill_header WHERE SerialNo=$serial")->result();
    }
  public function get_CusPaymentList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT serialNo FROM cuspayment1 WHERE serialNo=$serial")->result();
    }

    public function get_ITList1($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM itemtransfer_header WHERE serialNo2=$serial")->result();
    }

    public function get_ITList2($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM itemtransfer_header WHERE serialNo2=$serial")->result();
    }

    public function get_ITList3($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM itemtransfer_header WHERE serialNo2=$serial")->result();
    }

    public function get_ITList4($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM itemtransfer_header WHERE serialNo2=$serial")->result();
    }

    public function get_ITList5($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM itemtransfer_header WHERE serialNo2=$serial")->result();
    }

    public function get_fundtransferList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM fund_transfer WHERE serialNo=$serial")->result();
    }

    public function get_ServicepoList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM service_po_header WHERE SerialNo=$serial")->result();
    }

    public function get_DepositList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM deposit_header WHERE serialNo=$serial")->result();
    }

    public function get_StockAdjustmentList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM inv_adjustment WHERE serialNo=$serial")->result();
    }

    public function get_SerialAdjustmentList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM serial_adj_header WHERE serialNo=$serial")->result();
    }

    public function get_PaybillList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM paybill_header WHERE serialNo=$serial")->result();
    }

    public function get_MrnList($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT * FROM mrn_table1 WHERE serialNo=$serial")->result();
    }

    public function get_BNPriceChange($serial) {
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT serial_no FROM bn_price_change_header WHERE serial_no=$serial")->result();
    }

    public function get_PreCosting($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT serial_no FROM pre_costing_header WHERE serial_no=$serial")->result();
    }

    public function get_PostCosting($serial){
        $serial =   $this->db->escape($serial);
        return $this->db->query("SELECT serial_no FROM post_costing_header WHERE serial_no=$serial")->result();
    }

}