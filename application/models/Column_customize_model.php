<?php

class Column_customize_model extends CI_Model{

    public function get_columns_enabled($formName){
        return $this->db->where("form_name",$formName)->where('active',1)->where('enable',1)->order_by('priority')->get("column_customize")->result();
    }

    public function get_columns_enabled_multi($formNames){

        $this->db->group_start();
        foreach($formNames as $name){
            $this->db->or_where('form_name',$name);
        }
        $this->db->group_end();
        return $this->db->where('active',1)->where('enable',1)->order_by('priority')->get("column_customize")->result();
    }

    public function get_columns_active($formName){
        return $this->db->where("form_name",$formName)->where('active',1)->order_by('priority')->get("column_customize")->result();
    }

    public function update_columns_enabled($data,$formName){
        $this->db->delete("column_customize",array("form_name"=>$formName,"active"=>1));

        $this->db->insert("column_customize",$data);

    }
    
    public function save_columns(){
        $this->db->trans_start();
        $formName   =   $this->input->post("formName");

        $check_column_cus   =   $this->input->post("check_column_cus");
        $column_cus_id      =   $this->input->post("column_cus_id");

        for($i=0;$i<count($column_cus_id);$i++){
            $check_column_cus       =   $this->input->post("check_column_cus_".$column_cus_id[$i]);
            $check_width_cus        =   $this->input->post("check_width_cus_".$column_cus_id[$i]);
            $colData                =   $this->db->where('id',$column_cus_id[$i])->get('column_customize')->result();
            $data="";
            if($check_column_cus=="1" ){
                $check_column_cus   =   1;
                $data           =   [
                    "enable"=>$check_column_cus,
                    "width"=>$check_width_cus,
                ];
            }else if($colData[0]->locked==1){
                $data           =   [
                    "width"=>$check_width_cus,
                ];
            }else{
                $check_column_cus   =   0;
                $data           =   [
                    "enable"=>$check_column_cus,
                    "width"=>$check_width_cus,
            ];
            } 
           
           
            $this->db->update("column_customize",$data,array("id"=>$column_cus_id[$i],"form_name"=>$formName));

        }
     
        return $this->db->trans_complete();
    }

}