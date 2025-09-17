<?php

//Developer : SMRM Nushky

//2016 - April - 11
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
class Stock_transfer_model extends CI_Model{
   public $refNum;
	public $serialNoNew;
	
    public function GenarateSerialNo() {
        return $this->db->query("SELECT MAX(`refNumber`) AS max_id FROM `stand_stock_tout_header`")->result();
    }

    public function GenarateSerialNo_1() {

        $id = $this->db->query("SELECT MAX(`refNumber`)AS max_id FROM `stand_stock_tout_header`")->result();
        $this->serialMax = $id[0]->max_id + 1;
    }

        function getItemCode() {
        $name = '';
        $result = $this->db->query("SELECT id, subName,subName2,itemType FROM edititemlist1
        WHERE ISNULL(fixassID) AND itemType='Inventory Part'
                            ORDER BY itemType, 
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC ");

        $count = $result->num_rows();
        $query = $result->result();
        $arrSubItem = array();
        if (!empty($result)) {
            for ($i = 0; $i < $count; $i++) {
                $sb2 = htmlentities($query[$i]->subName2);
                $space = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                $totspaces = '&nbsp;';
                $item = str_replace(':', '', substr($sb2, strrpos($sb2, ':')));
                $NumSpace = substr_count($sb2, ':');

                while ($NumSpace > 0) {
                    $totspaces .=$space;
                    $NumSpace--;
                }
                $name = $totspaces . htmlentities($item);

                $arrSubItem[$i]['value'] = $sb2;
                $arrSubItem[$i]['text'] = $name;
            }
        }
        $arrSubItem['rowCount'] = $count;
        return $arrSubItem;
    }

    function getSites() {
        //  $result=  $this->db->query("SELECT * FROM site WHERE siteName!=''");
         $result    = $this->db->query("SELECT siteName FROM site where siteName!='' AND active=1 ORDER BY siteName");
         return $result->result();
        
        
//        $this->db->select("*");
//        $result = $this->db->get('site');
//
//        return $result->result();
    }
    
    function get_TOSites() {
        // $result=  $this->db->query("SELECT * FROM site WHERE siteName!=''");
        $result    = $this->db->query("SELECT siteName FROM site where siteName!='' AND active=1 ORDER BY siteName");
        return $result->result();
         
//        $this->db->select("*");
//        $result = $this->db->get('site');
//        return $result->result();
    }
    
    function getClass() {
        // $this->db->select("*");
        // $result = $this->db->get('classlist');
        // return $result->result();
        $query = $this->db->query("SELECT className FROM classlist where className!='' AND active=1 ORDER BY className");
        return $query->result();
    }
    
    function AddStockTransfer(){
        $this->db->trans_start();
        if( $this->addHeader()){
        if($this->addStockRows()){
            $this->db->trans_complete();
            return true;
        }else{
         return false;   
        }  
        }else{
            return false;
        }
    }
    
    function addHeader(){
       //$this->serialNoNew=$this->GenarateSerialNo();
		//$this->serialNoNew=$this->serialNoNew[0]->max_id+1;
		
		$this->serialNoNew=$this->Form_serial_model->getRealSerialNumber("Stock Transfer");
		
        $class      =   "";
        
        $dateOutput =   $this->input->post("transfer_date");
        $refNo      =   $this->serialNoNew;
        $fromSite   =   $this->input->post("from_site");
        $toSite     =   $this->input->post("to_site");
        $memo       =   $this->input->post("memo");
        $class      =   $this->input->post("class");
        
        
        $errormsg   =   "";
        
        if($dateOutput==""){$errormsg="Date is empty";}
        if($refNo==""){$errormsg="Refference Number is empty";}
        if($fromSite==""){$errormsg="From Site is empty";}
        if($toSite==""){$errormsg="To Site is empty";}
//        if($memo==""){$errormsg="To Site is empty";}
		$userName = $_SESSION['session_user_data']['userName'];
        if($errormsg==""){
            
            $sql = array('outDate' => $dateOutput,
                'refNumber' => $refNo,
                'from' => $fromSite,
                'to' => $toSite,
                'memo' => $memo,
                'username' => $userName,
                'class'=>$class,
                'datetime' =>date("Y-m-d h:i:s")
            );
            $this->db->insert('stand_stock_tout_header', $sql);
            return true;
            
        }else{
            
            return false;
        }
        
        
        
    }
    
    function addStockRows(){
        
        $numinputs = $this->input->post('tblRWcount');
//echo $numinputs;
        for ($i = 0; $i <= $numinputs; $i++) {
            if ($this->input->post('item_trns' . $i)) {

                $itemcode = $this->input->post('item_trns' . $i);
               
                if (!empty($itemcode)) {
// echo $itemcode."11 >>";
                    $qty = (double) $this->input->post('qty_trns' . $i);
                    $desc = $this->input->post('description_trns' . $i);
//                    $onhand = $this->input->post('onHand_input' . $i);
                    $unit = $this->input->post('unit_trns' . $i);
                    $refNo      =   $this->serialNoNew;
                    $class      =   $this->input->post("class_row". $i);

                        $sql = array('fk_Ref_Number' => $refNo,
                            'item' => $itemcode,
                            'description' => $desc,
                            'transferqty' => $qty,
                            'um' => $unit,
                            'classs' => $class);

                        $this->db->insert('stand_stock_tout_grid', $sql);
                        $up =   $this->db->insert_id();

                    }
                }
            }
        
        return true;
    }


    function ListStockTransfer(){
            $this->db->select("*");
            $this->db->order_by('outDate','desc');
            $result= $this->db->get("stand_stock_tout_header");
            return $result->result();
            
        }
        
    function listStockTransferHeader($serial_code){
        $this->db->select("*");
         $this->db->where("refNumber",$serial_code);
        $this->db->order_by('outDate','desc');
        $result= $this->db->get("stand_stock_tout_header");
        return $result->row_array();

    }

    function listStockList($serial_code){
        $mainsite   =   $this->db->query("SELECT * FROM stand_stock_tout_header WHERE `refNumber`='$serial_code'")->result();
        
        $mainsite   =   $mainsite[0]->from;
//        echo $mainsite;


        $result = $this->db->query("SELECT st.*, e1.itemType FROM stand_stock_tout_grid st
                                    INNER JOIN edititemlist1 e1 ON st.item = e1.subName2
                                    WHERE st.fk_Ref_Number = '$serial_code' ")->result();
        
        for($i=0;$i<count($result);$i++){
            $onHand=$this->db->query("CALL on_hand_for_site('".$result[$i]->item."','".$mainsite."')")->result();
//            print_r($q[$i]->item."   >>".$mainsite);
            if(isset($onHand[0])){
            $result[$i]->on_hand_max=$onHand[0]->on_hand;
            }else{
                
                $result[$i]->on_hand_max="";
            }
            if($result[$i]->itemType=="Service"){$result[$i]->on_hand_max="";}
             $this->db->free_db_resource();
            
        }
        
        return $result;
    }
    
    
    //******************--------------STOCK TRANSFER UPDATE-----------*********************//
    
    function UpdateAll(){
        
        $this->refNo    =   $this->input->post("ref_no");
        
        if($this->UpdateHeader()){
        if($this->UpdateRows()){
                    $result=true;
        }else{
            $result=false;
        }

        }else{
            
            $result=false;
            
        }
        return $result;
    }
    
    function UpdateHeader(){
        
        $transferDate   =   $this->input->post("transfer_date");
        $class          =   $this->input->post("class");
        $from           =   $this->input->post("fromsite");
        $to             =   $this->input->post("tosite");
        $memo           =   $this->input->post("memo");
        
        
        $data = array(
            'memo' => $memo

        );
        $this->db->where('refNumber', $this->refNo);
        $this->db->update('stand_stock_tout_header', $data);
        
        return true;
    }
    
    function Delete($id){

        if($id!=""){
            
            $this->db->query("DELETE  FROM stand_stock_tout_grid WHERE fk_Ref_Number='$id'");
            $this->db->query("DELETE  FROM stand_stock_tout_header WHERE refNumber='$id'");
            
            $this->session->set_flashdata("success_msg", "Stock Transfered deleted!."); 
            Header("Location: ".base_url()."Stock_transfer_con");

        }
    }
    
    function UpdateRows(){
        $numRow = $this->input->post('tblRWcount');
//echo $numRow;
        $upOrNew = '';
        for ($i = 0; $i <= $numRow ; $i++) {
            $id =   $this->input->post("id".$i);
            $itemcode   =   $this->input->post("item_trns".$i);
            $description=   $this->input->post("description_trns".$i);
            $unit       =   $this->input->post("unit_trns".$i);
            $qty        =   $this->input->post("qty_trns".$i);
            $class        =   $this->input->post("class".$i);

            if($id==""){
                $upOrNew="New";
                
            }else{
                $upOrNew="Update";
            }
//echo empty($itemcode);
//            echo $upOrNew;
            //
            if(!empty($itemcode)){
                
            if($upOrNew=="Update"){
                
             $data = array(
                        'item' =>$itemcode,
                        'description' => $description,
                        'transferqty' => $qty,
                        'um' => $unit,
                        'classs' => $class
                    );

                    $where['id'] = $id;
                    $this->db->update('stand_stock_tout_grid', $data, $where);
                
            }
            
            if($upOrNew=="New"){


                        $sql = array('fk_Ref_Number' => $this->refNo,
                            'item' => $itemcode,
                            'description' => $description,
                            'transferqty' => $qty,
                            'um' => $unit,
                            'classs' => $class);

                        $this->db->insert('stand_stock_tout_grid', $sql);

                        $up=    $this->db->insert_id();
                        $this->saveSerial($up,$i);
                
            }
            
            
        }else{
            if($upOrNew=="Update"){
                    $where['id'] = $id;
                    $this->db->delete('stand_stock_tout_grid', $where);
                $this->delSerial($id,$i);
                   
            }

        }
            
            if($upOrNew=="Update" AND $id!="" AND $itemcode==""){
                
                $this->db->query("DELETE  FROM stand_stock_tout_grid WHERE id='$id'");
                $this->delSerial($id,$i);
            }
            // End of loop
        }
   
        return true;
    }
    
     public function getHeaderData() {
         $query=$this->db->query("SELECT * FROM company LIMIT 1");
         return $query->result();
    }
    public function delSerial($up,$i){
        $itemName       =   $this->input->post('item_trns' . $i);
        $serialList     =   $this->input->post('serial_list' . $i);
        $serialSite     =   $this->input->post("from_site");
        $serialSite2    =   $this->input->post("to_site");

        $this->load->model("Serial_add_model");

        $result =   $this->Serial_add_model->del_serial_out($itemName,$serialList,$serialSite,$up,"STOCKTRNS",$serialSite2);


    }
    
    public function get_serial($id){
        $id2 = $this->db->escape($id);
        $res = $this->db->query("SELECT refNumber from stand_stock_tout_header where id = $id2")->result();
        return  $res[0]->refNumber;
    }
    
    //******************---------------END OF STOCK TRANSFER UPDATE------******************//
}