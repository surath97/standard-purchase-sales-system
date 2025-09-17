<?php

class Form_customization_model extends CI_Model{
    
    public function getPrefHeaderForm($form){
        if($form!=""){
        $form   =   $this->db->escape($form);
        
        $result =   $this->db->query("SELECT * FROM header_pref WHERE frmName=$form")->result();
        
        return $result;
        }else{
            return "Empty Form Name";
        }
    }
    
    public function getPrefFooterForm($form){
        if($form!=""){
        $form   =   $this->db->escape($form);
        
        $result =   $this->db->query("SELECT * FROM footer_pref WHERE frmName=$form")->result();
        
        return $result;
        }else{
            return "Empty Form Name";
        }
    }
    
    public function getPrefGridForm($form){
        if($form!=""){
        $form   =   $this->db->escape($form);
        
        $result =   $this->db->query("SELECT * FROM grid_pref WHERE frmName=$form")->result();
        
        return $result;
        }else{
            return "Empty Form Name";
        }
    }
    
    public function updateHeader(){
        $orderby    =   (int)$this->input->post("orderby");
        $chkby       =   (int)$this->input->post("chkby");
        $buyer       =   (int)$this->input->post("buyer");
        $shipvia       =   (int)$this->input->post("shipvia");
        $pono       =   (int)$this->input->post("pono");
        $other3       =   (int)$this->input->post("other3");
        $expdate       =   (int)$this->input->post("expdate");
        $jobno       =   (int)$this->input->post("jobno");
        $attent       =   (int)$this->input->post("attent");
        $terms       =   (int)$this->input->post("terms");
        $duedate       =   (int)$this->input->post("duedate");
        $delto       =   (int)$this->input->post("delto");
        $other1       =   (int)$this->input->post("other1");
        $other2       =   (int)$this->input->post("other2");
        $fob       =   (int)$this->input->post("fob");
        
        
        //TITLES OF FORM INPUT
        
        $orderbytitle       =   $this->input->post("orderbytitle");
        $chkbytitle         =   $this->input->post("chkbytitle");
        $buyertitle         =   $this->input->post("buyertitle");
        $shipviatitle       =   $this->input->post("shipviatitle");
        $ponotitle          =   $this->input->post("ponotitle");
        $other3title        =   $this->input->post("other3title");
        $expdatetitle       =   $this->input->post("expdatetitle");
        $jobnotitle         =   $this->input->post("jobnotitle");
        $attenttitle        =   $this->input->post("attenttitle");
        $termstitle         =   $this->input->post("termstitle");
        $duedatetitle       =   $this->input->post("duedatetitle");
        $deltotitle         =   $this->input->post("deltotitle");
        $other1title        =   $this->input->post("other1title");
        $other2title        =   $this->input->post("other2title");
        $fobtitle           =   $this->input->post("fobtitle");
        
        $frm           =    $this->input->post("frm");
        
        $data =array(
                    "orderBy"=>$orderby,
                    "checkedBy"=>$chkby,
                    "buyer"=>$buyer,
                    "shipVia"=>$shipvia,
                    "poNo"=>$pono,
                    "other3"=>$other3,
                    "expDate"=>$expdate,
                    "deliverTo"=>$delto,
                    "jobNo"=>$jobno,
                    "attent"=>$attent,
                    "terms"=>$terms,
                    "dueDate"=>$duedate,
                    "fob"=>$fob,
                    "other1"=>$other1,
                    "other2"=>$other2,
                    "orderBytitle"=>$orderbytitle,
                    "checkedBytitle"=>$chkbytitle,
                    "buyertitle"=>$buyertitle,
                    "shipViatitle"=>$shipviatitle,
                    "poNotitle"=>$ponotitle,
                    "other3title"=>$other3title,
                    "expDatetitle"=>$expdatetitle,
                    "deliverTotitle"=>$deltotitle,
                    "jobNotitle"=>$jobnotitle,
                    "attenttitle"=>$attenttitle,
                    "termstitle"=>$termstitle,
                    "dueDatetitle"=>$duedatetitle,
                    "fobtitle"=>$fobtitle,
                    "other1title"=>$other1title,
                    "other2title"=>$other2title,
        );
        
        
        
        $where['frmName']=$frm;
        
        $this->db->update("header_pref",$data,$where);
    }
    
    //
    
        public function updateGrid(){
        $discount           =   (int)$this->input->post("discount");
        $class              =   (int)$this->input->post("class");
        $unit               =   (int)$this->input->post("unit");
        $site               =   (int)$this->input->post("site");
      
        //TITLES OF FORM INPUT
        
        $discounttitle       =   $this->input->post("discounttitle");
        $classtitle          =   $this->input->post("classtitle");
        $unittitle           =   $this->input->post("unittitle");
        $sitetitle           =   $this->input->post("sitetitle");
        
        $frm                 =    $this->input->post("frm");
        
        $data =array(
                    "discount"=>$discount,
                    "class"=>$class,
                    "unit"=>$unit,
                    "site"=>$site,

                    "discounttitle"=>$discounttitle,
                    "classtitle"=>$classtitle,
                    "unittitle"=>$unittitle,
                    "sitetitle"=>$sitetitle,

        );

        $where['frmName']=$frm;
        
        $this->db->update("grid_pref",$data,$where);
    }
    
    
    //
    public function updateFooter(){
        $nbt              =   (int)$this->input->post("nbt");
        $vat              =   (int)$this->input->post("vat");

      
        //TITLES OF FORM INPUT
        
        $nbttitle         =   $this->input->post("nbttitle");
        $vattitle         =   $this->input->post("vattitle");

        
        $frm              =    $this->input->post("frm");
        
        $data =array(
                    "nbt"=>$nbt,
                    "vat"=>$vat,

                    "nbttitle"=>$nbttitle,
                    "vattitle"=>$vattitle,

        );

        $where['frmName']=$frm;
        
        $this->db->update("footer_pref",$data,$where);
    }
}