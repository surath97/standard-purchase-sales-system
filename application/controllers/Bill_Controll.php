<?php

defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(E_ALL);
ini_set('display_errors', 1);
//     echo 'submit';
class Bill_Controll extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Bill_model');
        $this->load->model('Customer_list_model');
        $this->load->model('Shipment_model'); //for get shipment numbers
        $this->load->model('Purches_requsisition_Model');
    }

    public function index()
    {
        if ($this->saveper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $data['Billlist'] = $this->Bill_model->loadBill();
//        echo "<pre>"; print_r($data['Billlist']);  exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Bill/Bill_view');
        $this->load->view('template/footer');
    }

    public function submitForm()
    {
//     exit('jhgj');

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $print_preview = $this->input->post('print_preview');
        $update_print = $this->input->post('update_print');
        $print_preview_new = $this->input->post('print_preview_new');

        if (!empty($save_close) && $save_close == 'sv_c') {
//             exit('sc');
            if ($this->saveper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
//              exit('sn');
            if ($this->saveper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->updateForm();
        } elseif (!empty($print_preview) && $print_preview == 'print_preview') {
            if ($this->saveper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            //exit('hjg');
            $this->print_form(1);
        } elseif (!empty($print_preview_new) && $print_preview_new == 'print_preview_new') {
            if ($this->printper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            //exit('hjg');
            $this->print_form(3);
        } elseif (!empty($update_print) && $update_print == 'update_print') {
            if ($this->editper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
//        echo "huhfu"; exit();
//            echo "<form id='invoice' class='form-horizontal ' target='_blank'>";
            $this->print_form(2);
        } elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->removeData();
        }
    }



    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Bill_model->insertData();
                if ($result) {
                    $id =   $this->Bill_model->getSavedAutoIncrement();;
                    redirect("Bill_Controll/printView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Bill_model->updateForm();
                if ($result) {
                    $id =   $this->Bill_model->getSavedAutoIncrement();
                    redirect("Bill_Controll/printView/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Bill_model->getSavedAutoIncrement();
                redirect("Bill_Controll/printView/".$id);
            }
        }

    }
    
    public function removeData()
    {
        $result = $this->Bill_model->deleteBill();
         if ($result) {  $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->index();
         redirect(base_url('Vendor_center_con'));
         
         }else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Vendor_center_con'));
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
//                redirect(base_url('Bill_Controll/Load_AddWriteChques_View'));
            }
    }

    public function SC_insertData()
    {
//           exit('sc m');
        if ($this->saveper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Bill_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->index();
                redirect(base_url('Vendor_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadAddBill_View();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
//                redirect(base_url('Bill_Controll/Load_AddWriteChques_View'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddBill_View();
//            redirect(base_url('Bill_Controll/Load_AddWriteChques_View'));
        }
    }

    public function SN_insertData()
    {
        if ($this->saveper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Bill_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->LoadCustomerView();
//                $this->index();
                redirect(base_url('Bill_Controll/LoadAddBill_View'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('Bill_Controll/LoadAddBill_View'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddBill_View();
//            redirect(base_url('Bill_Controll/LoadAddBill_View'));
        }
    }
//    public function submitForm() {
//        $submit = $this->input->post('submit');
//        $update = $this->input->post('update');
//        $remove = $this->input->post('remove');
//        if (!empty($submit) && $submit == 'submit') {
//            $this->insertData();
//        } else if (!empty($update) && $update == 'update') {
//            $this->updateForm();
////            echo 'update' . $this->input->post('id_areaList');
//        } else if (!empty($remove) && $remove == 'remove') {
//            $this->removeForm();
////            echo 'remove';
//        }
//    }

    public function insertData()
    {
        if ($this->saveper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Bill_model->insertData();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Vendor_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadAddBill_View();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddBill_View();
        }
    }

    public function getVenderORcusDetails()
    {
        $this->Bill_model->getVenderORcusDetails();
    }

    public function LoadAddBill_View()
    {
        if ($this->saveper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $data['currency'] = $this->Customer_list_model->loadCurrency();
        $data['serialNo'] = $this->Bill_model->GenarateSerialNo();
        // $data['siteList'] = $this->Bill_model->loadSite();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();

        $data['a_pAccount'] = $this->Bill_model->load_AP_account();
//        echo "<pre>"; print_r($data['a_pAccount']);  exit();
        $data['accountCmbData'] = $this->Bill_model->loadAccountCmb();
        $data['venderList'] = $this->Bill_model->loadVender();
        $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
        // $data['classList'] = $this->Bill_model->loadClass();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['repList'] = $this->Bill_model->loadRep();
        $data['shiplist'] = $this->Shipment_model->getShipNumForBill();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Bill/Bill_Add');
        $this->load->view('template/footer');
    }

    public function selectUpdate($id)
    {
        if ($this->viewper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }

        $data['currency'] = $this->Customer_list_model->loadCurrency();
        $data['get_header'] = $this->Bill_model->GetselectUpdateHeadder($id);
        $data['get_table'] = $this->Bill_model->GetselectUpdateExpencess($id);

        // $data['rec'] = $this->Bill_model->validateRec($data['get_header'][0]->id);
        $data['billPaid'] = $this->Bill_model->billPaid($data['get_header'][0]->SerialNo);


        $data['serialNo'] = $this->Bill_model->GenarateSerialNo();
        // $data['siteList'] = $this->Bill_model->loadSite();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        
        $data['a_pAccount'] = $this->Bill_model->load_AP_account();
        $data['accountCmbData'] = $this->Bill_model->loadAccountCmb();
        $data['venderList'] = $this->Bill_model->loadAllVender();
        $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['repList'] = $this->Bill_model->loadRep();
        $data['shiplist'] = $this->Shipment_model->getShipNumForBill();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Bill/Bill_update_Delete');
        $this->load->view('template/footer');
    }

    public function updateForm()
    {
        if ($this->editper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('edit')) {
            $id = $this->input->post('bill_id');
            $result = $this->Bill_model->updateForm();

//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Updated successfully!.");
                redirect(base_url('Vendor_center_con/#items'));
//                $url = base_url('site_list_Con');
////                exit ($url);
//                redirect($url);
//                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
//                $this->selectUpdate($id);
//                $this->index();
                redirect(base_url('Vendor_center_con'));
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->selectUpdate($id);
//            $this->index();
            redirect(base_url('Vendor_center_con'));
        }
    }

    public function removeForm()
    {
        if ($this->deleteper[0]->bill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('remove')) {
            $result = $this->Site_list_model->removeForm();
//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Removed successfully!.");
//                $this->index();
                redirect(base_url('Vendor_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
//                $this->index();
                redirect(base_url('Vendor_center_con'));
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->index();
            redirect(base_url('Vendor_center_con'));
        }
    }

    function validate_form($status)
    {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('APacc', 'A/P Account', 'required|trim', array('required' => 'A/P Account required'));
            $this->form_validation->set_rules('duedate', 'Due date', 'required|trim');
//            $this->form_validation->set_rules('billNo', 'Bill No ', 'required|trim',array('required' => 'Bill No required'));
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim', array('required' => 'Vendor name required'));
            $this->form_validation->set_rules('Billdate', 'Bill Date ', 'required|trim');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('APacc', 'A/P Account', 'required|trim');
            $this->form_validation->set_rules('duedate', 'Due date', 'required|trim');
//            $this->form_validation->set_rules('billNo', 'Bill No ', 'required|trim');
//            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
//            $this->form_validation->set_rules('Billdate', 'Bill Date ', 'required|trim');
//            $this->form_validation->set_rules('name', 'Site Name', 'required|trim');
//            $this->form_validation->set_rules('id', 'Id ', 'required|trim', array('required'=> ' * Id for the Area was not found ! &nbsp; Please Select area and update again.'));
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id', 'Id', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
    }


    public function postSavePrintDataToPrintView()
    { 
        if($this->saveper[0]->bill==1){}else{$this->permissionError();return false;}
        if ($this->validate_form('insert')) {

                $result = $this->Bill_model->insertData();
                $serial= $this->Bill_model->getSerialNoNew();

                if ($result) {
                    $data['res1'] = array(
                'billNo' => $this->$serial,
                'Billdate' => $this->input->post('Billdate'),
                'venName' => $this->input->post('venName'),
                'memo' => $this->input->post('memo'),
                'totalamountpaid' => (float)str_replace(',', '', $this->input->post('totalamountpaid')),

            );

            $totalamountpaid = (float)str_replace(',', '', $this->input->post('totalamountpaid'));
            $data['number'] = $this->numtowords($totalamountpaid);

//----------------------------------------------------
            $rows = $this->input->post('rowCount');

            for ($i = 0; $i < $rows; $i++) {
                $item = $this->input->post('account_se' . $i);
                $usrType = $this->input->post('userType_txt' . $i);
                if (!empty($item)) {

//                $vender = 'vender';
                    $data['res3'][$i] = array(
//                        'M_ID' => $this->lastInsertID ,
                        'M_ID' => $this->input->post('serialNo'),
                        'Acc_Name' => $this->input->post('account_se' . $i),
                        'Amount' => (float)str_replace(',', '', $this->input->post('amount_txt' . $i)),

                    );
                }
            }


            $venname = $this->input->post('venName');
            $data['Address'] = $this->Bill_model->getAddressData($venname);

            $data['header'] = $this->Bill_model->getHeaderData();

           
       
                    
                    $this->load->view('Suppliers/Bill/bill_print', $data);
                } else {
                    $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                    $this->LoadAddBill_View();
                }

            
           
          

        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewGRNView();
        }
    }
    
    
    public function postUpdatePrintDataToPrintView()
    {
        if ($this->validate_form('insert')) {

            //post saveprint data--------------------------------------

            $data['res1'] = array(
                'billNo' => $this->input->post('billNo'),
                'Billdate' => $this->input->post('Billdate'),
                'venName' => $this->input->post('venName'),
                'memo' => $this->input->post('memo'),
                'totalamountpaid' => (float)str_replace(',', '', $this->input->post('totalamountpaid')),

            );

            $totalamountpaid = (float)str_replace(',', '', $this->input->post('totalamountpaid'));
            $data['number'] = $this->numtowords($totalamountpaid);

//----------------------------------------------------
            $rows = $this->input->post('rowCount');

            for ($i = 0; $i < $rows; $i++) {
                $item = $this->input->post('account_se' . $i);
                $usrType = $this->input->post('userType_txt' . $i);
                if (!empty($item)) {

//                $vender = 'vender';
                    $data['res3'][$i] = array(
//                        'M_ID' => $this->lastInsertID ,
                        'M_ID' => $this->input->post('serialNo'),
                        'Acc_Name' => $this->input->post('account_se' . $i),
                        'Amount' => (float)str_replace(',', '', $this->input->post('amount_txt' . $i)),

                    );
                }
            }


            $venname = $this->input->post('venName');
            $data['Address'] = $this->Bill_model->getAddressData($venname);

            $data['header'] = $this->Bill_model->getHeaderData();

            if ($this->editper[0]->bill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->validate_form('edit')) {
                $id = $this->input->post('bill_id');
                $result = $this->Bill_model->updateForm();

                if ($result) {

                    $this->load->view('Suppliers/Bill/bill_print', $data);

                } else {
                    //send error message to view
                    $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                    redirect(base_url('Vendor_center_con'));
                }
            } else {
                // return to form.
                $this->session->set_flashdata("error_msg", "Form submission error!.");
                redirect(base_url('Vendor_center_con'));
            }

        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddNewGRNView();
        }
    }


    //-------------------------------------------------------------
    public function numtowords2($number)
    {

        $hyphen = '-';
        $conjunction = ' and ';
        $separator = ', ';
        $negative = 'negative ';
        $decimal = ' point ';
        $dictionary = array(
            0 => 'zero',
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
            11 => 'eleven',
            12 => 'twelve',
            13 => 'thirteen',
            14 => 'fourteen',
            15 => 'fifteen',
            16 => 'sixteen',
            17 => 'seventeen',
            18 => 'eighteen',
            19 => 'nineteen',
            20 => 'twenty',
            30 => 'thirty',
            40 => 'fourty',
            50 => 'fifty',
            60 => 'sixty',
            70 => 'seventy',
            80 => 'eighty',
            90 => 'ninety',
            100 => 'hundred',
            1000 => 'thousand',
            1000000 => 'million',
            1000000000 => 'billion',
            1000000000000 => 'trillion',
            1000000000000000 => 'quadrillion',
            1000000000000000000 => 'quintillion'
        );

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int)$number < 0) || (int)$number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'numtowords only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX, E_USER_WARNING
            );
            return false;
        }

        if ($number < 0) {
            return $negative . $this->numtowords(abs($number));
        }

        $string = $fraction = null;

        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int)($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . $this->numtowords($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int)($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->numtowords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->numtowords($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string)$fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }



    //function to convert number in to text
    function numtowords($num){
        $decones = array(
            '01' => "One",
            '02' => "Two",
            '03' => "Three",
            '04' => "Four",
            '05' => "Five",
            '06' => "Six",
            '07' => "Seven",
            '08' => "Eight",
            '09' => "Nine",
            10 => "Ten",
            11 => "Eleven",
            12 => "Twelve",
            13 => "Thirteen",
            14 => "Fourteen",
            15 => "Fifteen",
            16 => "Sixteen",
            17 => "Seventeen",
            18 => "Eighteen",
            19 => "Nineteen"
        );
        $ones = array(
            0 => " ",
            1 => "One",
            2 => "Two",
            3 => "Three",
            4 => "Four",
            5 => "Five",
            6 => "Six",
            7 => "Seven",
            8 => "Eight",
            9 => "Nine",
            10 => "Ten",
            11 => "Eleven",
            12 => "Twelve",
            13 => "Thirteen",
            14 => "Fourteen",
            15 => "Fifteen",
            16 => "Sixteen",
            17 => "Seventeen",
            18 => "Eighteen",
            19 => "Nineteen"
        );
        $tens = array(
            0 => "",
            2 => "Twenty",
            3 => "Thirty",
            4 => "Forty",
            5 => "Fifty",
            6 => "Sixty",
            7 => "Seventy",
            8 => "Eighty",
            9 => "Ninety"
        );
        $hundreds = array(
            "Hundred",
            "Thousand",
            "Million",
            "Billion",
            "Trillion",
            "Quadrillion"
        ); //limit t quadrillion
        $num = number_format($num,2,".",",");
        $num_arr = explode(".",$num);
        $wholenum = $num_arr[0];
        $decnum = $num_arr[1];
        $whole_arr = array_reverse(explode(",",$wholenum));
        krsort($whole_arr);
        $rettxt = "";
        foreach($whole_arr as $key => $i){
            if($i < 20){
                $rettxt .= $ones[$i];
            }
            elseif($i < 100){
                $rettxt .= $tens[substr($i,0,1)];
                $rettxt .= " ".$ones[substr($i,1,1)];
            }
            else{
                $rettxt .= $ones[substr($i,0,1)]." ".$hundreds[0];
                $rettxt .= " ".$tens[substr($i,1,1)];
                $rettxt .= " ".$ones[substr($i,2,1)];
            }
            if($key > 0){
                $rettxt .= " ".$hundreds[$key]." ";
            }

        }
//$rettxt = $rettxt." peso/s";
        $rettxt = $rettxt." Rupees";

        if($decnum > 0){
            $rettxt .= " and ";
            if($decnum < 20){
                $rettxt .= $decones[$decnum];
            }
            elseif($decnum < 100){
                $rettxt .= $tens[substr($decnum,0,1)];
                $rettxt .= " ".$ones[substr($decnum,1,1)];
            }
            //$rettxt = $rettxt." centavo/s";
            $rettxt = $rettxt." cents";
        }
        return $rettxt;

    }

    public function printView($id){
        if($this->printper[0]->bill==1){}else{$this->permissionError();return false;}
        $data['header'] = $this->Bill_model->GetselectUpdateHeadder($id);
        $data['grid'] = $this->Bill_model->GetselectUpdateExpencess($id);
        // $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        $data['loading_data'] = $this->Bill_model->get_loading_data($data['header'][0]->SerialNo);
        $data['title']      =   "Bill Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/bill_print');
        $this->load->view('PrintFormats/footer');
    }

}

// end of class 
