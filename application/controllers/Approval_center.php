<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

class Approval_center extends MY_Controller{

    public $from;
    public $to;

    function __construct() {
        parent::__construct();
         

        $this->from = $this->superFrom;
        $this->to = date('Y-m-d');
    }

    public function index(){
        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view("Approval_main_home");
        $this->load->view('template/footer');
    }

}