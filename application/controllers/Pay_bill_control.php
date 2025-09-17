<?php
 
error_reporting(E_ALL);
ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed!');

class Pay_bill_control extends MY_Controller {

    public $to; 

    public function __construct() {
        parent::__construct();
        $this->load->model('Pay_bill_model');
        $this->load->model('journal_model');
        $this->load->model('Customer_List_Model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Form_serial_model');
        $this->load->model('Write_cheques_model');
        $this->load->model('Bill_model');
        $this->to = date('Y-m-d');
    }

    public function index() {
        $data['journals'] = $this->journal_model->loadAllJournals();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Company/journal_view');
        $this->load->view('template/footer');
    }

    public function get_vender_balance(){

        $venName    =   $this->input->post("venName");
        $acc        =   $this->input->post("acc");
        $data       =   array();

        $data['balance']    = $this->Pay_bill_model->get_vender_balance($venName,$acc);
        $data['crLimit']    = $this->Pay_bill_model->get_vender_cr_limit($venName);

        echo json_encode($data);
    }

    public function loadAddpayBill_view() {
        if ($this->saveper[0]->paybill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        //$this->accessDenied();
        $data['homeCurrency'] = $this->Pay_bill_model->load_HomeCurrency();
//        echo '<pre>';        print_r($data['homeCurrency']); exit();
        $data['a_pAccount'] = $this->Bill_model->load_AP_account();
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        //$data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        $data['venderList'] = $this->Pay_bill_model->loadVendorOnly(); 
        
      //  $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
        $data['ven_cusList'] = $this->Pay_bill_model->loadVendorOnly();
              $this->load->model('Customer_model/Customer_payment_model');
	  $data['discountAccount'] = $this->Pay_bill_model->loadDiscountAccounts();
        $data['serialNo'] = $this->journal_model->GenarateSerialNo();
        $data['accountCmbData'] = $this->journal_model->loadAccounts();
        $data['voucherNo'] = $this->Form_serial_model->getRealSerialNumber("WC");
//        echo '<pre>';        print_r($data['accountCmbData']); exit(); 
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['to'] = $this->to;
        $data['toDay'] = $this->to;
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Pay_Bill/Pay_bill_Add');
        $this->load->view('template/footer');
    }

    public function getCurrencyRate() {
        $this->journal_model->getCurrencyRate();
    }
    public function loadAll_PayBill_toGrid() {
        $this->Pay_bill_model->loadAll_PayBill_toGrid();
    }
    public function getselectedcurrncy() {
        $this->Pay_bill_model->getselectedcurrncy();
    }
    public function getCreadits() {
        $this->Pay_bill_model->getCreadits();
    }
    public function get_paymetAccountBalance() {
        $this->Pay_bill_model->get_paymetAccountBalance();
    }
    public function getCreaditsToGrid() {
        $this->Pay_bill_model->getCreaditsToGrid();
    }
    public function getVendorAddress() {
        $this->Pay_bill_model->getVendorAddress();
    }

    public function selectUpdate($num) {
        if ($this->viewper[0]->paybill == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $data['pay1'] = $this->Pay_bill_model->get_hederder($num);
        $data['pay2'] = $this->Pay_bill_model->get_details($num);
		$data['rec']	=	$this->Pay_bill_model->validateRec( $data['pay1'][0]->id);
		$data['approved']	=	$this->Pay_bill_model->isapproved( $data['pay1'][0]->id);

        
        //        $data['jour2'] = $this->journal_model->selectJournalUpdate_2($num);
        //        $data['customers'] = $this->journal_model->loadCustomerOnly();
        //        $data['vendors'] = $this->journal_model->loadVendorOnly();
        //         echo '<pre>';        print_r($data['customers']); exit();
        //         echo '<pre>';        print_r($data);
        //         echo "</pre>";
        //         exit();
        //
        //        $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
        ////        $data['serialNo'] = $this->journal_model->GenarateSerialNo();
        //        $data['accountCmbData'] = $this->journal_model->loadAccounts();
        ////        echo '<pre>';        print_r($data['ven_cusList']); exit();
        //        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        //        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        //        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        //        $data['to'] = $this->to;
        
        $data['a_pAccount'] = $this->Bill_model->load_AP_account();
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        
        $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
        $data['serialNo'] = $this->journal_model->GenarateSerialNo();
        $data['accountCmbData'] = $this->journal_model->loadAccounts();
        //        echo '<pre>';        print_r($data['accountCmbData']); exit();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        
        $data['homeCurrency'] = $this->Pay_bill_model->load_HomeCurrency();

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();


        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Pay_Bill/paybill_update');
        $this->load->view('template/footer');
    }

    public function submitForm() {
        $save_payBill = $this->input->post('paySelectBill');
        $paySelectBillNew = $this->input->post('paySelectBillNew');
//        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $print_preview = $this->input->post('print_preview');
        $update_print = $this->input->post('update_print');

        if (!empty($save_payBill) && $save_payBill == 'paySelectBill') {
            if ($this->saveper[0]->paybill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if ($this->saveper[0]->paybill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
//            $this->SN_insertData();
        } elseif (!empty($paySelectBillNew) && $paySelectBillNew == 'paySelectBillNew') {
            if ($this->saveper[0]->paybill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
				$this->insertData2();
        } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->paybill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->paybill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->removeData();
        }  elseif (!empty($print_preview) && $print_preview == 'print_preview') {
            if ($this->saveper[0]->paybill == 1 && $this->printper[0]->paybill == 1 ) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->print_form(1);
        }elseif (!empty($update_print) && $update_print == 'update_print') {
            if ($this->editper[0]->paybill == 1 && $this->printper[0]->paybill == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->print_form(2);
        }
        
    }


    public function print_form($type){

        $typ	=	$this->input->post("typ");
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Pay_bill_model->insertData();
                if ($result) {
                    $id =   $this->Pay_bill_model->getSavedAutoIncrement();
                    redirect("Pay_bill_control/printView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Pay_bill_model->update();

                if ($result) {
                    $id =   $this->Pay_bill_model->getSavedAutoIncrement();

                    redirect("Pay_bill_control/printView/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Pay_bill_model->getSavedAutoIncrement();
                redirect("Pay_bill_control/printView/".$id);
            }
        }

    }


    public function printView($id){
        $data['header'] = $this->Pay_bill_model->get_hederder($id);
        $data['grid'] = $this->Pay_bill_model->get_details($id);
        // $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        //    $data['loading_data'] = $this->Write_cheques_model->get_loading_data($data['header'][0]->SerialNo);


        // $amount=(float) str_replace(',', '',$data['header'][0]->Amount);
        $amount=(float) str_replace(',', '',$data['header'][0]->total_payment); // Ja000671

        $decimals = explode(".",$amount);
        $first_row  =   "";
        $second_row =   "";

        if(isset($decimals[0])){
            $first_row  =   $this->convert_number_to_words($decimals[0]). " rupees";
        }

        if(isset($decimals[1])){
            $decimals[1] =   STR_PAD($decimals[1],2,0,STR_PAD_RIGHT);
            $second_row  =   $this->convert_number_to_words((int)$decimals[1]). " cents";
        }

        $data['number']= $first_row." ".$second_row." only";

        $data['title']      =   "Paybill Print";

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/paybill_print');
        $this->load->view('PrintFormats/footer');
    }
    public function updateData() {
        $jou_no = $this->input->post('serialno');
        if ($this->validate_form('edit')) {

            $result = $this->Pay_bill_model->update();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Vendor_center_con/#items'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->selectUpdate($jou_no);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($jou_no);
        }
    }

  
    public function insertData() {
        if ($this->validate_form('insert')) {
            $result = $this->Pay_bill_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->LoadCustomerView();
//                $this->index();
                redirect(base_url('Vendor_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Data not Saved. Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('Vendor_center_con'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadCustomerView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
            redirect(base_url('Vendor_center_con'));
        }
    }

  
    public function insertData2() {
        if ($this->validate_form('insert')) {
            $result = $this->Pay_bill_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->LoadCustomerView();
//                $this->index();
                redirect(base_url('Pay_bill_control/loadAddpayBill_view'));
            } else {
                $this->session->set_flashdata("error_msg", "Data not Saved. Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('Pay_bill_control/loadAddpayBill_view'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadCustomerView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
            redirect(base_url('Pay_bill_control/loadAddpayBill_view'));
        }
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' || $status == 'edit') {
            $this->form_validation->set_rules('A_P_acc', 'A/p Account', 'required|trim');
            $this->form_validation->set_rules('method_pay', 'Method', 'required|trim');
            $this->form_validation->set_rules('paymentAcc', 'Payment Account', 'required|trim');
        }
//        if ($status == 'edit') {
//            $this->form_validation->set_rules('name', 'Customer Name', 'required|trim');
//            $this->form_validation->set_rules('code', 'Code', 'required|trim');
//            $this->form_validation->set_rules('email', 'Email', 'required|trim');
//            $this->form_validation->set_rules('contact', 'Contact', 'required|trim');
//        }
//        if ($status == 'remove') {
//            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
//        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
//        exit();
    }
    public function PayBill() {
//        echo 'asdfsadddddddddddddddddddd';
        $acc = 'Account Payable';
        $cus = 'All_Venders';
       $answer= $this->Pay_bill_model->PayBill($acc,$cus);
       
    }
	
	public function Delete($id){
		 $result = $this->Pay_bill_model->deleteData($id);
		 
        $this->session->set_flashdata("success_msg", "Deleted successfully!.");
				
        redirect(base_url('Vendor_center_con'));
		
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
    $rettxt = $rettxt."&nbsp;cents"; 
} 
return $rettxt;

    }

    
    public function getcusAddress($pay_name) {

        $address    =   "";

        //$nameE       =   $this->db->escape($head['payTo']);
        $nameE       =   $this->db->escape($pay_name);

        $resAddress  =   $this->db->query("SELECT address FROM vender1 WHERE cusName = $nameE")->result();

        if(count($resAddress)>0){
            $address    =   $resAddress[0]->address;
        }


        $resAddress  =   $this->db->query("SELECT address FROM customerlist1 WHERE venderName = $nameE")->result();

        if(count($resAddress)>0){
            $address    =   $resAddress[0]->address;
        }
        
        return $address;
    }
                                            
                                            
    //**********************************************
    public function postSavePrintDatatoPrintView()
    {
        //$this->insertData();
        if ($this->saveper[0]->writecheques == 1) {

        } else {
            $this->permissionError();
            return false;
        }

        if ($this->validate_form('insert')) {
            $result = $this->Pay_bill_model->insertData();
            if ($result) {
                //save header data--------------------------------------------------------
                $totAm = 0;
                $rowCount = $this->input->post("tblRWcount");
                for ($k = 0; $k < $rowCount; $k++) {
                    $amount = (float)str_replace(",", "", $this->input->post("amtTopay_txt" . $k));
                    $totAm += $amount;
                }

                $rows = $this->input->post("rowCount");
                //get grid items to array
                for($i=0;$i<$rows;$i++){
                    $data['exp'][$i] = array(
                        'refNo' => $this->input->post('refNo_txt'.$i),
                        'dateDue' => $this->input->post('dateDue_txt'.$i),
                        'type' => $this->input->post('type_txt'.$i),
                        'amtDue' => $this->input->post('amtDue_txt'.$i),
                        'discount' => $this->input->post('discount_txt'.$i),
                        'creditUse' => $this->input->post('creditUse_txt'.$i),
                        'amtTopay' => (float)str_replace(',', '', $this->input->post('amtTopay_txt'.$i)),
                        'rowCount' =>$rows
                    );
                }

                $data['head'] = array(
                    'pd_cheque' => $this->input->post('pd_cheque'),
                    'payTo' => $this->input->post('paymentAcc'),
                    'vendor' => $this->input->post('filterBy'),
                    'rowCount' => $this->input->post('rowCount'),
                    'txtAccountType' => $this->input->post('total_Amount'),
                    'billNo' => $this->input->post('billNo'),
                    'SerialNo' => $this->input->post('serialNo'),
                    'Date' => $this->input->post('report_date'),
                    'Save_Date_Time' => date("Y-m-d h:i:s"),
                    'Update_Date_Time' => date("Y-m-d h:i:s"),
                    // 'Amount' =>(float) str_replace(',', '',   $this->input->post('total_Amount')),
                    'Amount' => (float)str_replace(',', '', $totAm),
                    'Site' => $this->input->post('site'),
                    'Memo' => $this->input->post('memo'),
                    'Exchange_Rate' => (float)str_replace(',', '', $this->input->post('exRate')),
                    'Acc_Name' => $this->input->post('paymentAcc'),
                    'Acc_Currency' => $this->input->post('currency'),
                    'Cheque_No' => $this->input->post('chequeno'),
                    'Cheque_Date' => $this->input->post('pd_cheque_date'),
                    'chqserial' => $this->input->post('chqserial'),
                    'method_pay' => $this->input->post('method_pay'),
                );

                $amount = (float)str_replace(',', '', $this->input->post('total_Amount'));
                $amount = (float)str_replace(',', '', $totAm);
                //$data['number']= $this->convert_number_to_words($amount);
                $data['number'] = $this->numtowords($amount);
                $pay_name = $this->input->post('payTo');
                $data['address'] = $this->getcusAddress($pay_name);
                //save_Expences_TableData-------------------------------------------------------
                $data['ex_h'] = array(
                    'serial_no1' => $this->input->post('serial_no1'),
                    'rowCount' => $this->input->post('rowCount'),
                );
                //--------------------------------------------------------------------------
                $this->session->set_userdata('write_cheque', $data);

                $data['header'] = $this->Write_cheques_model->getHeaderData();

                $this->load->view("Suppliers/Pay_Bill/paybillPrint", $data);

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");

            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
        }

    }

    public function postUpdatePrintDatatoPrintView()
    {
        if ($this->saveper[0]->writecheques == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = true;

            if ($result) {
                //--------updatePrint_HeaderData---------------------------------------------

                $totAm = 0;
                $rowCount = $this->input->post("tblRWcount");

                for ($k = 0; $k < $rowCount; $k++) {

                    $amount = (float)str_replace(",", "", $this->input->post("amtTopay_txt" . $k));

                    $totAm += $amount;

                }

                $data['head'] = array(
                    'pd_cheque' => $this->input->post('pd_cheque'),
                    'payTo' => $this->input->post('paymentAcc'),
                    'billNo' => $this->input->post('billNo'),
                    'rowCount' => $this->input->post('rowCount'),
                    'txtAccountType' => $this->input->post('txtAccountType'),
                    'billNo' => $this->input->post('billNo'),
                    'Date' => $this->input->post('date'),
                    //'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                    'Amount' => (float)str_replace(',', '', $totAm),
                    'Site' => $this->input->post('site'),
                    'Memo' => $this->input->post('memo'),
                    'Exchange_Rate' => $this->input->post('exRate'),
                    'Acc_Name' => $this->input->post('paymentAcc'),
                    'Acc_Currency' => $this->input->post('currency'),
                    'Payment_Method' => '',
                    'Cheque_No' => $this->input->post('serialNo'),
                    'Cheque_Date' => $this->input->post('chqueDate'),
                    //'Type' => 'Write_Cheque',
                    'foriegn_currency' => $this->input->post('currency'),


                );

                $amount = (float)str_replace(',', '', $this->input->post('totalamountpaid'));
                $amount = (float)str_replace(',', '', $totAm);

                $pay_name = $this->input->post('payTo');
                $data['address'] = $this->getcusAddress($pay_name);

                //--------------updatePrint_Expences_TableData--------------------------------------
                $data['exp_hd'] = array(
                    'serial_no1' => $this->input->post('serial_no1'),
                    'rowCount' => $this->input->post('rowCount'),
                );


                $rows = $this->input->post('rowCount');

                for ($i = 0; $i < $rows; $i++) {
                    $data['exp'][$i] = array(
                        'bill_type' => $this->input->post('bill_type_' . $i),
                        'serial' => $this->input->post('serial_' . $i),
                        'dateDue_txt' => $this->input->post('dateDue_txt' . $i),
                        'vender_txt' => $this->input->post('vender_txt' . $i),
                        'vender_txt' => $this->input->post('amtTopay_txt' . $i),
                        'totPayment_txt' => (float)str_replace(',', '', $this->input->post('totPayment_txt' . $i)),
                        'amtTopay_txt' => (float)str_replace(',', '', $this->input->post('amtTopay_txt' . $i)),
                        'totPayment_txt' => (float)str_replace(',', '', $this->input->post('totPayment_txt' . $i)),
                        'rowCount' => $rows
                    );

                }
                //-------------------------------updatePrint_write_cheque_item--------------------------------
                $data['item_hd'] = array(
                    'serial_no1' => $this->input->post('serial_no1'),
                    'rowCoun_item' => $this->input->post('rowCoun_item'),
                );

                $rows = $this->input->post('rowCoun_item');

                for ($i = 0; $i < $rows; $i++) {
                    $data['item'][$i] = array(
                        'itemCode_se' => $this->input->post('itemCode_se' . $i),
                        'amount_itm_txt' => $this->input->post('amount_itm_txt' . $i),
                        'itemID_txt' => $this->input->post('itemID_txt' . $i),
                        'M_ID' => $this->input->post('serial_no1'),
                        'Description' => $this->input->post('desc_td' . $i),
                        'Qty' => (int)$this->input->post('qty_txt' . $i),
                        'Rate' => (float)str_replace(',', '', $this->input->post('cost_txt' . $i)),
                        'Amount' => (float)str_replace(',', '', $this->input->post('amount_itm_txt' . $i)),
                        'Class' => $this->input->post('class_itm_se' . $i),
                        'Site' => $this->input->post('site_itm_se' . $i),
                    );
                }
//                   echo '<pre>';
//       print_r($data);
//                exit('dfssssssssssssssssssssssssssssssss');
////--------------------------------------------------
                $this->session->set_userdata('write_cheque_update', $data);
                $data['header'] = $this->Write_cheques_model->getHeaderData();

//      echo '<pre>';
//      print_r($data);
//      exit();

                $data['allData'] = $this->db->query("SELECT paybill_header.* ,IF(paybill_header.`PD_date` IS NOT NULL,paybill_header.`PD_date`,paybill_header.`date`) AS 'due_date',paybill_detail.`vender`, SUM(paybill_detail.`total_amt`) AS 'totalPayment',paybill_detail.`vender` FROM paybill_header
										LEFT JOIN paybill_detail ON M_id=paybill_header.`id`
										WHERE paybill_header.id=" . $this->db->escape($this->input->post('serialNo')))->result();

//        print_r($data['allData']);
                $data['number'] = $this->numtowords($data['allData'][0]->totalPayment);
                //$this->load->view("Suppliers/Pay_Bill/Pay_bill_print", $data);
                //$this->load->view("Suppliers/Write_cheques/write_cheque_update_print", $data);
                $this->load->view("Suppliers/Pay_Bill/paybillPrint_Update", $data);


            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
        }
    }


    public function convert_number_to_words($number) {

        $hyphen = ' ';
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
            40 => 'forty',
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

        if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX, E_USER_WARNING
            );
            return false;
        }

        if ($number < 0) {
            return $negative . $this->convert_number_to_words(abs($number));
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
                $tens = ((int) ($number / 10)) * 10;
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
                    $string .= $conjunction . $this->convert_number_to_words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->convert_number_to_words($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string) $fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }









}
