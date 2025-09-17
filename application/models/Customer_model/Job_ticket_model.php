<?php

// BY NUSHKY
// 2016-MAY-27
// JOB TICKET MODEL

class Job_ticket_model extends CI_Model{
    
    public $lastInsertID_ = 0;
    public $subItemName;
    public $id = 0;
    public $serialNoNew;
	
    public function getColourList(){
        $sql = $this->db->query("SELECT * FROM colourcode");
        return $sql->result();
    }
    
    public function GenarateSerialNo(){
        return $this->db->query("Select MAX(id) AS max_id from jobticket_header")->result();
    }
    public function GenarateSerialNoFormat(){
        $site=$this->input->post("site");
        $site=$this->db->escape($site);
        
        $type=$this->input->post("type");
        $type=$this->db->escape($type);
        
        return $this->db->query("SELECT jobticket_serialNo.`branch`,jobticket_serialNo.`branchCode`,LPAD(jobticket_serialNo.`serialNo`+1,6,'0') AS SerialNo FROM jobticket_serialNo WHERE `type`=$type AND `branch`=$site")->result();
    }
    
    public function UpdateSerialNo(){
        $site=$this->input->post("site");
        $site=$this->db->escape($site);
        
        $type=$this->input->post("jobMethod");
        $type=$this->db->escape($type);
        
        return $this->db->query("UPDATE jobticket_serialNo SET serialNo=serialNo+1 WHERE `type`=$type AND `branch`=$site");
    }
    
    public function removeData(){
        $this->db->trans_start();
        $this->delete3();
        $this->delete2();
        $this->delete1();
        return $this->db->trans_complete();
        
    }
    
    
    public function delete3(){
        $id=(int)$this->input->get("id");
        $id=$this->db->escape($id);
        
        $where['jobTicketID']=$id;
        $this->db->delete('jobticket_footer', $where);
    }
    public function delete2(){
        $id=(int)$this->input->get("id");
        $id=$this->db->escape($id);
        
        $where['jobTicketID']=$id;
        $this->db->delete('jobticket_items', $where);
    }
    public function delete1(){
        $id=(int)$this->input->get("id");
        $id=$this->db->escape($id);
        
        $where['id']=$id;
        $this->db->delete('jobticket_header', $where);
    }
    
    public function insertData() {
        $this->db->trans_start();
        $this->UpdateSerialNo();
        $this->save1();
        $this->save2();
        $this->save3();
        
//        $this->save4();
        return $this->db->trans_complete();
    }
    
        public function save1() {
			$this->serialNoNew=$this->GenarateSerialNo();
		$this->serialNoNew=$this->serialNoNew[0]->max_id+1;
		
        $data1 = array(
            'serialNo' => $this->serialNoNew,
            'cusName' => $this->input->post('venName'),
            'jobMethod' => $this->input->post('jobMethod'),
            'date' => $this->input->post('date'),
            'memo' => $this->input->post('memo' ),
            'cusAddress' => $this->input->post('address'),
            'footer_cmb' => $this->input->post('site'),
            'jobName' => $this->input->post('jobName'),
           
        );
        $this->db->insert('jobticket_header', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
    }
    
    public function save2() {
        $numRow = $this->input->post('rowCount');
        for ($i = 0; $i <= $numRow; $i++) {

            $item = $this->input->post('itemCode_se' . $i);
            
            $itemCode = substr($item, strrpos($item, ':') + 1);       

            if (!empty($item)) {
                $data = array(
                    'jobTicketID' => $this->lastInsertID_,
                    'serialNo' => $this->serialNoNew,
                    'item' => $item,
                    'description' => str_replace(",","",$this->input->post('desc_td' . $i)),
                    'qty' => (double)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    'qtyToTransfered' => (double)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    'rate' => (double)str_replace(",","",$this->input->post('rate_txt' . $i)),
                    'total' => (double)str_replace(",","",$this->input->post('amount_txt' . $i)),
                    'width' => (double)str_replace(",","",$this->input->post('width_txt' . $i)),
                    'height' => (double)str_replace(",","",$this->input->post('height_txt' . $i)),
                    'jobSize' => (double)str_replace(",","",$this->input->post('jobsize_txt' . $i)), //sub total html tabla total field.
                    'colourCode' => $this->input->post('colourcode_txt' . $i),
                    'type' => $this->input->post('type_txt' . $i),

                    'colourPrice' => (double)str_replace(",","",$this->input->post('colourprice_txt' . $i)),
                    'unitPrice' => (double)str_replace(",","",$this->input->post('unitprice_txt' . $i)),

                );
        

                $this->db->insert('jobticket_items', $data);
            } else {
//                break;
                continue;
            }
        }
    }
    
        public function save3() {
        $data1 = array(
            'serialNo' => $this->serialNoNew,
            'jobTicketID' =>$this->lastInsertID_,
            'totalAmount' => (double)str_replace(",","",$this->input->post('totAmount' . $i)),

           
        );
        $this->db->insert('jobticket_footer', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
    }

    public function getTicketHeader($id){
        $id=$this->db->escape($id);
        return $this->db->query("SELECT * FROM jobticket_header WHERE id=$id")->result();
    }
    public function getTicketItems($id){
        $id=$this->db->escape($id);
        return $this->db->query("SELECT * FROM jobticket_items WHERE jobTicketID=$id")->result();
        
    }
    public function getTicketItems2($id){
        $id=$this->db->escape($id);
        return $this->db->query("SELECT * FROM jobticket_items WHERE jobTicketID=$id AND qtyToTransfered>0")->result();
    }
    public function getTicketFooter($id){
        $id=$this->db->escape($id);
        return $this->db->query("SELECT * FROM jobticket_footer WHERE jobTicketID=$id")->result();
    }
    
    public function updateData() {
        $this->db->trans_start();
        $this->update1();
        $this->update2();
        $this->update3();
//        $this->save4();
        return $this->db->trans_complete();
    }
    
    public function update1() {
        
        $id=(int)$this->input->post("id");
        $id=$this->db->escape($id);

        $data1 = array(
            'cusName' => $this->input->post('venName'),
            'date' => $this->input->post('date'),
            'memo' => $this->input->post('memo' ),
            'cusAddress' => $this->input->post('address'),
            'jobName' => $this->input->post('jobName'),
           
        );
        $where['id']=$id;
        $this->db->update('jobticket_header', $data1,$where);
    }
    
    public function update2() {
        $numRow = $this->input->post('rowCount');
        $id=(int)$this->input->post("id");
        $id=$this->db->escape($id);
        
        for ($i = 0; $i <= $numRow; $i++) {

            $item = $this->input->post('itemCode_se' . $i);
            $up = $this->input->post('up_txt' . $i);
            
            $itemCode = substr($item, strrpos($item, ':') + 1);       
            if($up!=""){
                
            
            if (!empty($item)) {
                $data = array(
                    'item' => $item,
                    'description' => str_replace(",","",$this->input->post('desc_td' . $i)),
                    'qty' => (double)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    'qtyToTransfered' => (double)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    'rate' => (double)str_replace(",","",$this->input->post('rate_txt' . $i)),
                    'total' => (double)str_replace(",","",$this->input->post('amount_txt' . $i)),
                    'width' => (double)str_replace(",","",$this->input->post('width_txt' . $i)),
                    'height' => (double)str_replace(",","",$this->input->post('height_txt' . $i)),
                    'jobSize' => (double)str_replace(",","",$this->input->post('jobsize_txt' . $i)),
                    'colourCode' => $this->input->post('colourcode_txt' . $i),
                    'type' => $this->input->post('type_txt' . $i),

                    'colourPrice' => (double)str_replace(",","",$this->input->post('colourprice_txt' . $i)),
                    'unitPrice' => (double)str_replace(",","",$this->input->post('unitprice_txt' . $i)),
                    
                    

                );
        
                    $where['jobTicketID']=$id;
                    $where['id']=$up;
                    $this->db->update('jobticket_items', $data,$where);
                
                }else{
                    $where=null;
                    $where['jobTicketID']=$id;
                    $where['id']=$up;
                    $this->db->delete('jobticket_items',$where);
                
                }
            } else {
               if (!empty($item)) {
                $data = array(
                    'jobTicketID' => $id,
                    'serialNo' => $this->input->post('serialno'),
                    'item' => $item,
                    'description' => str_replace(",","",$this->input->post('desc_td' . $i)),
                    'qty' => (double)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    'qtyToTransfered' => (double)str_replace(",","",$this->input->post('qty_txt' . $i)),
                    'rate' => (double)str_replace(",","",$this->input->post('rate_txt' . $i)),
                    'total' => (double)str_replace(",","",$this->input->post('amount_txt' . $i)),
                    'width' => (double)str_replace(",","",$this->input->post('width_txt' . $i)),
                    'height' => (double)str_replace(",","",$this->input->post('height_txt' . $i)),
                    'jobSize' => (double)str_replace(",","",$this->input->post('jobsize_txt' . $i)), //sub total html tabla total field.
                    'colourCode' => $this->input->post('colourcode_txt' . $i),
                    'type' => $this->input->post('type_txt' . $i),
                    
                    'colourPrice' => (double)str_replace(",","",$this->input->post('colourprice_txt' . $i)),
                    'unitPrice' => (double)str_replace(",","",$this->input->post('unitprice_txt' . $i)),

                );
        

                $this->db->insert('jobticket_items', $data);
               }
            }
        }
    }
    
    public function update3() {
        $id=(int)$this->input->post("id");
        $id=$this->db->escape($id);
            
        $data1 = array(
            'totalAmount' => (double)str_replace(",","",$this->input->post('totAmount' . $i)),
        );
        
        $where['jobTicketID']=$id;
        $this->db->update('jobticket_footer', $data1,$where);
    }
    
  
    
//public function getJobTicketList2($user){
//$user=$this->db->escape($user);
//return $this->db->query("SELECT jobticket_header.`id`,jobticket_header.`date`,jobticket_header.`jobMethod`,jobticket_header.`cusName`, (jobticket_items.`qty`*jobticket_items.`unitPrice`) AS totalAmount1,(jobticket_items.`qty`*jobticket_items.`rate`) AS totalAmount2, (jobticket_items.`qtyToTransfered`*jobticket_items.`unitPrice`) AS real_cost , (jobticket_items.`qtyToTransfered`*jobticket_items.`rate`) AS real_cost2
//FROM jobticket_header
//INNER JOIN jobticket_items ON jobticket_items.`jobTicketID`=jobticket_header.`id` AND jobticket_items.`qtyToTransfered`>0 AND `jobticket_header`.`cusName`=$user;")->result();
//    }
    
    public function getUserCurrency($user){
         $user=$this->db->escape($user);
        return $this->db->query("SELECT vender1.`cusName`,curancyedit.`rate`,curancyedit.`curanName` FROM vender1 INNER JOIN vender2 ON vender2.`cusnum`=vender1.`cusnum` INNER JOIN curancyedit ON vender2.`carancy`=curancyedit.`curanName` AND vender1.`cusName`=$user")->result();
    }
     public function getJobTicketList2($user){
         $user=$this->db->escape($user);
         return $this->db->query("SELECT jobticket_header.`id`,jobticket_header.`cusName` ,jobticket_footer.`totalAmount` FROM jobticket_header,jobticket_footer WHERE jobticket_footer.`jobTicketID`=jobticket_header.`id` AND `jobticket_header`.`cusName`=$user;")->result();
    }
    
     public function getJobTicketList3($user){
         $user = $this->db->escape($user);
         return $this->db->query("SELECT pih.`id`, pih.`serialNo`, pih.`cusName`, pif.`totalAmount4` FROM performainv1 pih, performainv4 pif, approve_pi appi WHERE pif.`id` = pih.`id` AND appi.`app`='T' AND appi.`serialNo`=pih.`serialNo`  AND `pih`.`cusName`=$user;")->result();
}
}