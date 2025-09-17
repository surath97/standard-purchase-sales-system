<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

class Column_customize_con  extends MY_Controller{

    function __construct() {
        parent::__construct();
        $this->load->model('Column_customize_model');
    }

    public function get_columns_active(){
        $formName   =   $this->input->post("formName");

        $data       =   $this->Column_customize_model->get_columns_active($formName);

        echo json_encode($data);
    }
    public function save_columns(){

        $data       =   $this->Column_customize_model->save_columns();

        if($data){
            echo json_encode(array('result'=>true));
        }else{
            echo json_encode(array('result'=>false));
        }
        
    }
}