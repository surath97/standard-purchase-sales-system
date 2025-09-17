<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Get_item_data extends CI_Controller{

    function  index(){

        $id=$this->input->post("id");
        
        $id2=$this->db->escape($this->input->post("id"));

        $site1=$this->db->escape($this->input->post("site1"));

        $site2=$this->db->escape($this->input->post("site2"));
        
        $this->db->select('percost,onHand,perDescription,itemType,unitOfMesher,serialized');
        $this->db->where('itemName',$id);
        $result=$this->db->get('edititemlist1');
		
        $row=$result->row_array();

        $onHand1 =  $this->db->query("CALL on_hand_for_site($id2,$site1)")->result();

		if(isset($onHand1[0])){
			$onHand=$onHand1[0]->on_hand;
		}else{
			$onHand=0;
		}
	  
		$this->db->free_db_resource();
		$onHand2 =  $this->db->query("CALL on_hand_for_site($id2,$site2)")->result();
		$this->db->free_db_resource();
		
		if(isset($onHand2[0])){
			$onHand2=$onHand2[0]->on_hand;
		}else{
			$onHand2=0;
		}

  		//      echo $row['percost'].",".$onHand.",".htmlentities($row['perDescription']).",".$onHand2;

        $typ    =   $this->input->post("typ");

        if($typ=="input"){

            $this->load->model("Average_cost_model");
            // $this->Average_cost_model->init_res(); // cannot get backdates
			$this->Average_cost_model->init_res_psheet(); // 2022/08/10 - Ja000727
            $avg_new    =   $this->Average_cost_model->get_avg_value($id);
            $avgCost	=	$avg_new;
            $percost    =   $avgCost;

        }else{

            $percost    =   $row['percost'];

        }

        $gitem=$this->input->post("gitem");

        $group_item ='';

        if($gitem!=""){

          $group_item = $this->db->query("SELECT * FROM editgroupitemlist1 WHERE gName='$gitem'")->result();
          $group_item = $group_item[0]->group_item;

        }
		
        $arr = array('serialized' => $row['serialized'],'cost' => $percost, 'onhand1' => $onHand, 'description' => htmlentities($row['perDescription']), 'onhand2' => $onHand2,'type' => $row['itemType'],'unitOfMesher' => $row['unitOfMesher'],'group_item' => $group_item);

        echo json_encode($arr);

    }
    
    function getInvoiceData(){
        $id=$this->input->get("id");
        $site=$this->input->get("site");
        
        $this->db->select('percost,onHand,perDescription,unitOfMesher');
        $this->db->where('itemName',$id);
        $result=$this->db->get('edititemlist1');
        $row=$result->row_array();
        
        $onHand =  $this->db->query("CALL on_hand_for_site('".$id."','".$site."')");
        $onHand=$onHand->result();
      if(isset($onHand[0])){
        $onHand=$onHand[0]->on_hand;
      }else{
          $onHand=0;
      }
        echo $row['percost'].",".$onHand.",".htmlentities($row['perDescription']).",".htmlentities($row['unitOfMesher']);
        
    }
    
    function getOnHandSite(){

        $id=$this->input->get("id");
        $site=$this->input->get("site");
        
        // $this->db->select('percost,onHand,perDescription');
        // $this->db->where('itemName',$id);
        // $result=$this->db->get('edititemlist1');
        // $row=$result->row_array();
        
        $onHand =  $this->db->query("CALL on_hand_for_site('".$id."','".$site."')");
        $onHand=$onHand->result();

        if(isset($onHand[0])){
            $onHand=$onHand[0]->on_hand;
        }else{
            $onHand=0;
        }
        echo $onHand;
        
    }
    
    
    // ================================ production module ========================================
    
    public function getItemOtherData(){
        $item = $this->input->post('item');
        exit($item);
    }
}
