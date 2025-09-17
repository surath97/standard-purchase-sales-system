<?php
//Develop BY Dinesh Lakmal
//2017-March-08
class Payment_terms_model extends CI_Model{


    public function get_all_terms(){

        return $this->db->get('termslist')->result();
    }

    public function get_selected_term($id){

        return $this->db->where('id',$id)->get('termslist')->result();
    }

    public function insertData(){

        $data =array(
            'terms' => $this->input->post('txtterms_frm'),
            'S_NetDue' => $this->input->post('txtNetDu_frm'),
            'S_Discount' => $this->input->post('txtDisc_prsnt_frm'),
            'S_Paid_Days' => $this->input->post('txtDisc_paid_frm'),
        );

        return $this->db->insert('termslist',$data);
    }

    public function updateData(){

        $id = $this->input->post('termID');

        $data =array(
            'terms' => $this->input->post('txtterms_frm'),
            'S_NetDue' => $this->input->post('txtNetDu_frm'),
            'S_Discount' => $this->input->post('txtDisc_prsnt_frm'),
            'S_Paid_Days' => $this->input->post('txtDisc_paid_frm'),
        );

        return $this->db->where('id',$id)->update('termslist',$data);
    }

    public function deleteData(){
        try {
            $this->db->trans_start();
            $id = $this->input->post('termID');
            $this->db->where('id',$id)->delete('termslist');
            return $this->db->trans_complete();
        } catch(Exception $e) {
            $this->db->trans_rollback();
            return $e->getCode();
        }
    }

    public function get_all_type(){
        return $this->db->get('payment_type')->result();
    }

    public function insert_type(){
        $data = array(
            'name' => $this->input->post('typename'),
        );
        return $this->db->insert('payment_type', $data);
    }

    public function get_selected_type($id){
        return $this->db->where('id',$id)->get('payment_type')->result();
    }

    public function update_type(){
        
        $id=$this->input->post('id');
        $data = array(
            'name' => $this->input->post('typename'),
        );
        $this->db->where("ID",$id);
        return $this->db->update('payment_type', $data);
    }

    public function remove_type(){
        $id=$this->input->post('id');
        $this->db->where("ID",$id);
        return $this->db->delete('payment_type');
    }

    public function get_all_methods(){
        return $this->db->get('payment_method')->result();
    }

    public function insert_method(){
        $data = array(
            'name' => $this->input->post('method'),
        );
        return $this->db->insert('payment_method', $data);
    }

    public function get_selected_method($id){
        return $this->db->where('id',$id)->get('payment_method')->result();
    }

    public function update_method(){
        
        $id=$this->input->post('id');
        $data = array(
            'name' => $this->input->post('method'),
        );
        $this->db->where("ID",$id);
        return $this->db->update('payment_method', $data);
    }

}