<?php

//***************************** BY NUSHKY ****************************************

class MY_Model extends CI_Model{
    
     public $superFrom='2000-01-01'; // this will change the "All" date filter value


    public function getCusData($customer){
		$customer2	=	$this->db->escape($customer);
		
		$sql		=	"SELECT v1.*,cu.`curanName`,cu.`rate` FROM vender1 v1 
						INNER JOIN vender2 v2 ON v2.cusnum = v1.`cusnum`
						INNER JOIN curancyedit cu ON v2.`carancy` = cu.`curanName`
						WHERE v1.`cusName`=$customer2";
		
		$res		=	$this->db->query($sql)->result();
		
		return $res;				
	}
	public function getVenData($customer){
		$customer2	=	$this->db->escape($customer);
		
		$sql		=	"SELECT v1.*,cu.`curanName`,cu.`rate` FROM customerlist1 v1 
						INNER JOIN customerlist2 v2 ON v2.`vendernum`= v1.`vendernum`
						INNER JOIN curancyedit cu ON v2.`carancy` = cu.`curanName`
						WHERE v1.`venderName`=$customer2";
		
		$res		=	$this->db->query($sql)->result();
		
		return $res;				
	}
	
	
	public function safeInsert($text){
		
		//Changes unsafe text to safe to insert in to database do not use double or single code in query
		
		$text2	=	htmlentities($text);
		
		$text2	=	$this->db->escape($text2);
		
		return $text2;
	}
	
	
	public function getItemDataSafe($item){
		 
		$item2	=	$this->db->escape(trim($item));
		
		$sql	=	"SELECT * FROM edititemlist1 WHERE subName2=$item2";
		
		$res	=	$this->db->query($sql)->result();
		
		return $res;
		
	}
	
	
	public function realescapeString($string){
		//Alternative function for mysql real escape
		
		$string	=	$this->db->escape($string);
		
		return $string;
	}
	
	public function realescapeInt($string){
		//Alternative function for mysql real escape
		
		$string	=	$this->db->escape((int)$string);
		
		return $string;
		
	}
	
}