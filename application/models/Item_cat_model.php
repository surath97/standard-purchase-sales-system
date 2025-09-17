<?php

class Item_cat_model extends CI_Model{

     public function loadList(){
         $query =   $this->db->get("item_cat");

         return $query->result();
     }
     public function GetselectUpdate($id){
         $this->db->select("*");
         $this->db->where("id",$id);
         $query =   $this->db->get("item_cat");

         return $query->result();
     }

     public function addForm(){

         $this->db->trans_start();

            $data   =   array(
                                "catName"  =>  $this->input->post("catName"),
                                "createUser"  =>  $_SESSION['session_user_data']['userName'],
                                "createTime"  =>  date("Y-m-d H:i:s"),
                            );

            $this->db->insert("item_cat",$data);

         return $this->db->trans_complete();

     }
     public function updateForm(){

         $this->db->trans_start();
            try {
                $data = array(
                    "catName" => $this->input->post("catName"),
                    "createUser" => $_SESSION['session_user_data']['userName'],
                    "createTime" => date("Y-m-d H:i:s"),
                );

                $id = $this->input->post("id");

                $where['id'] = $id;
                $this->db->update("item_cat", $data, $where);

                return $this->db->trans_complete();
            }catch (Exception $error){
                $id = $this->input->post("id");
                $this->session->set_flashdata("error_msg", "Can not update duplicate entry.");
                redirect("Item_cat_con/selectUpdate/".($id));
            }

     }

     public function removeForm(){
         $this->db->trans_start();

         $id =   $this->input->post("id");
         $this->db->query("DELETE FROM `item_cat` WHERE id=".$this->db->escape($id));

         return $this->db->trans_complete();
     }

}