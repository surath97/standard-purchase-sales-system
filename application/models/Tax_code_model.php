<?php

 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tax_code_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }
    public function loadList() {
        $sql = $this->db->query("SELECT * FROM taxcodelist WHERE rate !=0 AND rate != 'NULL'");
        return $sql->result();
    }
    
    public function addnewTax_code()
    {
        $this->load->helper('url');

        $taxCode = $this->input->post('code');
        $rate = $this->input->post('rate');

        $data = array(
        'taxCode' =>   $this->input->post('code'),
        'description' => $this->input->post('desc'),
        'taxAble' => $this->input->post('taxable'),
        'rate' => $this->input->post('rate')
        );

    return $this->db->insert('taxcodelist', $data);        
    }

    public function delete_Tax_code($taxNo)
    { 
        try {
    return $this->db->query("DELETE FROM `taxcodelist` WHERE `taxNo`='$taxNo'");   
} catch (Exception $e) {
    
                if ($e->getLine() == 14) {
                    $this->session->set_flashdata("error_msg", "Cannot delete this Data because it is used in at least one transaction");
    
                    redirect(site_url('Tax_code_con/view_tax_table'));
                } else {
                    return FALSE;
                }
            }     
    }

    ////**Validate Tax rate**////
    public function dupliTaxRate(){
        $taxCode = $this->db->escape($this->input->post('code'));
        $rate = $this->db->escape($this->input->post('rate'));
        $taxable = $this->db->escape($this->input->post('taxable'));
        $sql = "SELECT rate FROM taxcodelist WHERE taxCode=$taxCode AND rate=$rate AND taxAble = $taxable";     
        $result =  $this->db->query($sql)->result();

        if(count($result)> 0 ){
            return 'false';
        }else{
            return 'true';
        }
    }
     ////**End Validate Tax rate**////

}