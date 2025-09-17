<?php


//By Lahiru Attanayaka.
//23-02-2016
error_reporting(E_ALL);
ini_set('display_errors', 1);
class Tax_code_con extends MY_Controller {
     function __construct() {
        parent::__construct();
        $this->load->model('Tax_code_model');
    }
 
    public function index()
    {
        if($this->viewper[0]->taxcodes==1){}else{$this->permissionError();return false;} 
        $this->view_tax_table();
    }

    public function view_form() {
        
        if($this->saveper[0]->taxcodes==1){}else{$this->permissionError();return false;} 
        
        $this->load->view('template/header');
        $this->load->view('template/navigation');
//        $this->load->view('Tax_code_table');
        $this->load->view('tax_code_view');
        $this->load->view('template/footer');
    }
    public function view_tax_table()
    {
        if($this->viewper[0]->taxcodes==1){}else{$this->permissionError();return false;} 
        
        $data['list'] = $this->Tax_code_model->loadList();
        $this->load->view('template/header',$data);
        $this->load->view('template/navigation');
        $this->load->view('Tax_code_table');
        $this->load->view('template/footer');
    }
    
    public function addnewTaxcode()
    { 
        
        if($this->saveper[0]->taxcodes==1){}else{$this->permissionError();return false;} 
        
        $save_new = $this->input->post('save_new');
        $submit = $this->input->post('submit'); 
        if (!empty($submit) && $submit == 'submit') { 
            $this->saveClose();
        } else if (!empty($save_new) && $save_new == 'save_new') {
            $this->saveNew(); 
        }   
        
    }
    public function saveNew()
    {
        if($this->saveper[0]->taxcodes==1){}else{$this->permissionError();return false;} 
        
        if ($this->validate_form('insert')) {
            ////***check the duplicate tax code****////
            $validTaxRate = $this->Tax_code_model->dupliTaxRate();
            if($validTaxRate == 'true'){
                $result=$this->Tax_code_model->addnewTax_code();
            }else{
                $this->session->set_flashdata("error_msg", "Unable to Submit. Duplicate Tax Code.");
                redirect(site_url("Tax_code_con/view_form"),'refresh');
                exit();
            }
            ////***end checking of the duplicate tax code****////

            
            if($result )
            {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(site_url("Tax_code_con/view_form"),'refresh');
            }
            else
            {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(site_url("Tax_code_con/view_form"),'refresh');
            }
        
        } else {

            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->view_form();
        }
    }
    public function saveClose()
    {
        if($this->saveper[0]->taxcodes==1){}else{$this->permissionError();return false;} 

        if ($this->validate_form('insert')) {
            ////***check the duplicate tax code****////
            $validTaxRate = $this->Tax_code_model->dupliTaxRate();
            if($validTaxRate == 'true'){
                $result=$this->Tax_code_model->addnewTax_code();
            }else{
                $this->session->set_flashdata("error_msg", "Unable to Submit. Duplicate Tax Code.");
                redirect(site_url("Tax_code_con/view_form"),'refresh');
                exit();
            }
            ////***end checking of the duplicate tax code****/////


            if($result )
            {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(site_url("Tax_code_con/view_tax_table"),'refresh');
            }
            else
            {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(site_url("Tax_code_con/view_form"),'refresh');
            }
        } else {

            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->view_form();
        }
    }
    public function delete_tax_code($taxNo)
    {
        if($this->deleteper[0]->taxcodes==1){}else{$this->permissionError();return false;} 
        $result=$this->Tax_code_model->delete_Tax_code($taxNo);
        if($result )
        {
            $this->session->set_flashdata("success_msg", "Deleted successfully!.");
            redirect(site_url("Tax_code_con/view_tax_table"),'refresh');
        }
         else
        {
            $this->session->set_flashdata("error_msg", "Unable to Delete. Please try again.");
            redirect(site_url("Tax_code_con/view_tax_table"),'refresh');
        }
    }

    function validate_form($status) {

        $this->load->library('form_validation');
    
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');
    
        if ($status == 'insert') {
          $this->form_validation->set_rules('rate', 'Rate', 'required|trim|is_unique[taxcodelist.rate]|is_natural|max_length[2]', array('is_unique' => 'Tax rate already exist..!', 'is_natural' => 'Must contain numbers only',));
          $this->form_validation->set_rules('telophone', 'Telophone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
        }
        if ($status == 'edit') {
          $this->form_validation->set_rules('name', 'Site Name', 'required|trim');
          $this->form_validation->set_rules('telophone', 'Telophone', 'trim|exact_length[10]|is_natural|regex_match[/^0\d*$/]', array('exact_length[10]' => 'Must contain 10 digits', 'is_natural' => 'Must contain numbers only', 'regex_match' => 'Not a valid phone number'));
          $this->form_validation->set_rules('email', 'Email', 'valid_email');
          //            $this->form_validation->set_rules('id', 'Id ', 'required|trim', array('required'=> ' * Id for the Area was not found ! &nbsp; Please Select area and update again.'));
        }
        
        return $this->form_validation->run();
      }
    

}
