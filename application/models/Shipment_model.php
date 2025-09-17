<?php

class Shipment_model extends CI_Model{

    /*get shipment numbers for write check*/
    public function get_selected__bank_values(){

        $id = $this->input->post('bankName');
        echo json_encode($this->db->where('Bank',$id)->get('ship_nums')->result());
    }
    /*end get shipment numbers for write check*/

    public function get_all_shipment_nums(){

        return $this->db->get('ship_nums')->result();
    }
    public function getShipNumForBill()
    {
        $sql="select * from ship_nums where isUsedGRN='0'";
        return $this->db->query($sql)->result();
    }
    public function getShipNumForImportCost()
    {
        $sql="select * from ship_nums where isUsedGRN='0'";
        return $this->db->query($sql)->result();
    }
    public function get_selected_values($id){

        return $this->db->where('id',$id)->get('ship_nums')->result();
    }

    public function insertData(){

        $data =array(
            'Bank' =>NULL,
            'shipment_no' => $this->input->post('ship_no'),
            'currency' => $this->input->post('crrName'),
            'memo' => $this->input->post('memo'),
            'value' => (float) str_replace(',', '', $this->input->post('val_txt')),
        );

        return $this->db->insert('ship_nums',$data);
    }

    public function updateData(){

        $id = $this->input->post('ship_id');
        $data =array(
            'Bank' => NULL,
            'shipment_no' => $this->input->post('ship_no'),
            'memo' => $this->input->post('memo'),
            'currency' => $this->input->post('crrName'),
            'value' => (float) str_replace(',', '', $this->input->post('val_txt')),
        );

        return $this->db->where('id',$id)->update('ship_nums',$data);
    }

    public function deleteData(){

        $id = $this->input->post('ship_id');
        try{
            $this->db->trans_start();
            $where['id'] = $id;
            $this->db->delete('ship_nums', $where);
            return $this->db->trans_complete();
        }catch(Exception $e){
            $this->db->trans_rollback();
            return $e->getCode();
            // return $e->getMessage();
        }
    }
    public function validateShiptentNum()
    {
       $ship_no= $this->input->post('ship_no');
        $sql="Select count(*) as rows from ship_nums where shipment_no='$ship_no'";
       $res= $this->db->query($sql)->result();
       echo $res[0]->rows;
        
    }
}
