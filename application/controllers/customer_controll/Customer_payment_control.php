<?php
//server
defined('BASEPATH') OR exit('No direct script access allowed!');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Customer_payment_control extends MY_Controller {

    public $to;

    public function __construct() {
        parent::__construct();


//        $this->load->model('Pay_bill_model');
        $this->load->model('Invoice_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Write_cheques_model');
        $this->load->model('Form_serial_model');
        $this->load->model('Bill_model');
        $this->to = date('Y-m-d');
//         echo 'asdfasfas';
//                exit('vcx');
        $this->load->model('Customer_model/Customer_payment_model');

    }

    public function index() {

//        $data['journals'] = $this->journal_model->loadAllJournals();
//
//        $this->load->view('template/header', $data);
//        $this->load->view('template/navigation');
//        $this->load->view('Company/journal_view');
//        $this->load->view('template/footer');
    }

    public function loadAdd_Customer_payment_view() {
//        echo 'asdfasfas';
//                exit('vcx');
        if($this->saveper[0]->cuspay==1){}else{$this->permissionError();return false;}
        $data['toDay'] = $this->to;
//        echo '<pre>';        print_r($data['homeCurrency']); exit();
        $data['discountAccount'] = $this->Customer_payment_model->loadDiscountAccounts();
         $data['cardAcc'] = $this->Customer_payment_model->loadcardAcc();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['repList'] = $this->Customer_payment_model->loadRep();
        $data['classList'] = $this->Invoice_model->loadClass();
//        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['a_pAccount'] = $this->Bill_model->load_AP_account();
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        $data['homeCurrency'] = $this->Customer_payment_model->loaHomeCurrency();
        $data['depositTo'] = $this->Customer_payment_model->loadDepositTo();
        $data['receivedFrom'] = $this->Customer_payment_model->loadReceivedFrom  ();
        $data['serialNoNew'] = $this->Customer_payment_model->genarateSerialNoNew();
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Customer Payment");
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
//        $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
//        $data['serialNo'] = $this->journal_model->GenarateSerialNo();
//        $data['accountCmbData'] = $this->journal_model->loadAccounts();
//        echo '<pre>';        print_r($data['accountCmbData']); exit();
//        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
//        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
//        $data['currency'] = $this->Customer_List_Model->loadCurrency();
//        $data['to'] = $this->to;

          // $data__ = print_r($data, true);
        // echo '<pre>';
        // echo $data__;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_payment/Customer_payment_add');
        $this->load->view('template/footer');
    }

    public function getCurrencyRate() {
        $this->journal_model->getCurrencyRate();
    }

    public function loadAll_PayBill_toGrid() {
        $this->Pay_bill_model->loadAll_PayBill_toGrid();
    }

    public function selectUpdate($num) {

        if($this->viewper[0]->cuspay==1){}else{$this->permissionError();return false;}

        // $data['bank_reconciled'] = $this->Customer_payment_model->isReconciled_CustomerPay($num); // MHP - 2021/09/23 - Ja000038

        $data['jour1'] = $this->Customer_payment_model->loadPayment1($num);
        $data['jour2'] = $this->Customer_payment_model->loadPayment2($num);

        $data['jour3']=$this->Customer_payment_model->loadPayment3($num);
        $data['credit_amount']=$this->Customer_payment_model->get_credit_amount($data['jour1'][0]->serialNo);

        $data['errorMsg']="";
        if(count($data['jour3'])>0){
            $data['errorMsg']="The payment has been used to pay invoices charges. Deleting it will cause the invoices charges to have unpaid balances. Do you want to delete anyway?";


        }
         $data['toDay'] = $this->to;
//        echo '<pre>';        print_r($data['homeCurrency']); exit();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['repList'] = $this->Customer_payment_model->loadRep();
        $data['classList'] = $this->Invoice_model->loadClass();
//        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['a_pAccount'] = $this->Bill_model->load_AP_account();
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
        $data['homeCurrency'] = $this->Customer_payment_model->loaHomeCurrency();
        $data['depositTo'] = $this->Customer_payment_model->loadDepositTo();
        $data['receivedFrom'] = $this->Customer_payment_model->loadReceivedFrom();
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $data['up_id']=$num;
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        
        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_payment/Customer_payment_update');
        $this->load->view('template/footer');
    }

    public function submitForm() {

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();


        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $delete = $this->input->post('delete');
        //nilmini...........
               $print_preview = $this->input->post('print_preview');
        $print = $this->input->post('print');
        $update_print= $this->input->post('update_print');
        //................

        if (!empty($save_close) && $save_close == 'sv_c') {

            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {

            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            $this->removeData();
        }
        //nilmini..........................
         elseif (!empty($print_preview) && $print_preview == 'print_preview') {
            $this->postSavePrintDataToPrintView();
        }
         elseif (!empty($update_print) && $update_print == 'update_print') {
            $this->postUpdatePrintDataToPrintView();
        }
         elseif (!empty($delete) && $delete == 'delete') {
            $this->Delete();
        }
        //........................
    }

    public function Delete($id){

        if($this->deleteper[0]->cuspay==1){}else{$this->permissionError();return false;}
        $upid   =   $this->input->post("up_id");

        $result = $this->Customer_payment_model->Delete($id);

        if($result){
            $this->session->set_flashdata("success_msg", "Successfully Deleted");
            redirect(base_url('Customer_center_con'));
        }
    }


    public function Delete_OLD($id){
        
        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if($this->deleteper[0]->cuspay==1){}else{$this->permissionError();return false;}
        $upid   =   $this->input->post("up_id");
        if(empty($upid) || $this->Customer_payment_model->isReconciled_CustomerPay($upid)!=0){
            $this->session->set_flashdata("error_msg", "Unable to Update. Used in Bank Reconciliation.");
            redirect(base_url('customer_controll/Customer_payment_control/selectUpdate/'.$upid));
        }else{
            $this->Customer_payment_model->Delete($id);
            $this->session->set_flashdata("success_msg", "Successfully Deleted");
            redirect(base_url('Customer_center_con'));
        }
    }
    //nilmini...................
    public function savePrintData() {
        if($this->saveper[0]->cuspay==1){}else{$this->permissionError();return false;}
		if($this->printper[0]->cuspay==1){}else{$this->permissionError();return false;}
       // exit('fff');
              if ($this->validate_form('insert')) {

        $result = $this->Customer_payment_model->insertData();
            //$result=true;
            if ($result) {
                $data['res1'] = array(
                    'date' => $this->input->post('date'),
                    'receive_from' => $this->input->post('receive_from'),
                    'cheque_or_card' => $this->input->post('cheque_or_card'),
                    'amount' =>(float) str_replace(',', '', $this->input->post('amount' )),
                    'billNo' => $this->input->post('billNo'),
                    'totalamountpaid' => $this->input->post('totalamountpaid'),
                    'memo'=>$this->input->post('memo'),

                );
                $numRow = $this->input->post('rowCount');
                $tebleSice = $this->input->post('tblRWcount');
                if (!empty($tebleSice)) {
                for ($i = 0; $i < $tebleSice; $i++) {
                $ticked = $this->input->post('chk_bx' . $i);
                if ($ticked) {

                    $data['res2'][$i] = array(
                        //'id' => $this->lastInsertID_,
                       // 'chk_bx' => $this->input->post('chk_bx'.$i),
                        'date_txt' => $this->input->post('date_txt' . $i),
                        'number_txt' => $this->input->post('number_txt' . $i),
                        //'origAmt_txt' => $this->input->post('origAmt_txt' . $i),
                        'origAmt_txt' => (float) str_replace(',', '', $this->input->post('origAmt_txt'.$i)),
                        'newPayment_txt' => (float) str_replace(',', '', $this->input->post('newPayment_txt' . $i)),
                        //'5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt')),
                        //'6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                    );




                }
                }
//                $data['res3']= $this->input->post('tblRWcount');
                }
//echo '<pre>';
//print_r( $data);
//exit();
            }
               $this->load->view("cash_receipt_print",$data);

               //redirect(base_url('customer_controll/Customer_payment_control'));

    } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
    }


    }
//    ..................

    public function updateData() {
        if($this->editper[0]->cuspay==1){}else{$this->permissionError();return false;}
        $upid   =   $this->input->post("up_id");
        if(empty($upid) || $this->Customer_payment_model->isReconciled_CustomerPay($upid)!=0){
            $this->session->set_flashdata("error_msg", "Unable to Update. Used in Bank Reconciliation.");
            redirect(base_url('customer_controll/Customer_payment_control/selectUpdate/'.$upid));
        }else{
            $jou_no = $this->input->post('serialno');
            $result = $this->Customer_payment_model->updateDatas();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                redirect(base_url('Customer_center_con'));
            }
        }
    }

    public function SC_insertData() {
         if($this->saveper[0]->cuspay==1){}else{$this->permissionError();return false;}
        if ($this->validate_form('insert')) {
//        exit('SC uv');
            $result = $this->Customer_payment_model->insertData();
            // echo $result;exit();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->index();
                redirect(base_url('Customer_center_con'));
//                redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
            }
        } else {
//            echo validation_errors();
//            exit();
            $this->session->set_flashdata("error_msg", "Form submission error!.");
             $this->loadAdd_Customer_payment_view();
//            $this->LoadCustomerView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
//            redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
        }
    }

    public function SN_insertData() {
         if($this->saveper[0]->cuspay==1){}else{$this->permissionError();return false;}
        if ($this->validate_form('insert')) {
//            exit('SN uv');
            $result = $this->Customer_payment_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->LoadCustomerView();
//                $this->index();
                redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
            }
        } else {
//            echo 'sdsdf';
//            echo validation_errors();
//            exit();
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->loadAdd_Customer_payment_view();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
//            redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
        }
    }

    function validate_form($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

//        if ($status == 'insert' || $status == 'edit') {
        if ($status == 'insert') {
            $this->form_validation->set_rules('receive_from', 'Receive from', 'required|trim');
            $this->form_validation->set_rules('amount', 'Amount', 'required|trim');
            $this->form_validation->set_rules('depositTo', 'Deposit To', 'required|trim');
//            $this->form_validation->set_rules('amount', 'Amount', 'required|trim');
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

    public function getInvoiceAccordingToCustomer() {

        $this->Customer_payment_model->getInvoiceAccordingToCustomer();
    }

    public function getUserOtherDetails() {

        $this->Customer_payment_model->getUserOtherDetails();
    }

    public function get_available_balance() {

        $this->Customer_payment_model->get_available_balance();
    }
    public function genarateSerialNo() {

        $this->Customer_payment_model->genarateSerialNo();
    }
     //nilmini---------------------------------------------------------
    public function postSavePrintDataToPrintView() {
         if($this->saveper[0]->cuspay==1){}else{$this->permissionError();return false;}
		if($this->printper[0]->cuspay==1){}else{$this->permissionError();return false;}
//        $this->print_save1();
        //exit('fff');
        if ($this->validate_form('insert')) {

              $result = $this->Customer_payment_model->insertData();
               $serial =   $this->Customer_payment_model->getSerialNoNew();
         //   $result = true;
            if ($result) {
                $pdIsCheak = 0;
                $pdState = $this->input->post('pd_cheque');
                if (isset($pdState) == 'pdCheque') {
                    $pdIsCheak = 1;
}

                //save1-------------------------------------------------------
                $data['save1'] = array(
                    'up_id'=>$this->input->post("up_id"),
                       'serial_no' => $serial,
                    'tblRWcount' => $this->input->post('tblRWcount'),
                    'allsetoff' => $this->input->post("allsetoff"),
                    'pd_cheque' => $this->input->post('pd_cheque'),
                    //'paybillno' => $this->payBillserialNo,
                    'cusname' => $this->input->post('receive_from'),
                    'cusbalance' => (float) str_replace(',', '', $this->input->post('cus_balance')),
//                    'amount' => (float) str_replace(',', '', $this->input->post('amtDue_txt')),
                    'date' => $this->input->post('date'),
                    'pmtmethod' => $this->input->post('pmt_methord'),
//            'reference' => $this->input->post('email'),
                    'depositto' => $this->input->post('depositTo'),
                    'cardno' => $this->input->post('cheque_or_card'),
                    'expdate1' => $this->input->post('date'),
                    'checkdeposit' => $this->input->post('depositTo'),
                    'rep' => $this->input->post('rep'),
                    'class' => $this->input->post('class'),
                    'site' => $this->input->post('site'),
                    'PD' => $pdIsCheak,
                    'ex_rate' => $this->input->post('ex_rate'),
                    'cus_curncy' => $this->input->post('currency'),
                    'home_curncy' => $this->input->post('home_currency'),
                    'pmttype' => $this->input->post('pmt_type'),
                    'ReceiptNumber' => $this->input->post('rnumber'),
                    'cusname' => $this->input->post('receive_from'),
                    'amount' => (float)str_replace(",","",$this->input->post('amount')),
                    'amount_due_hide'=>  $this->input->post('amount_due_hide'),
                );


//                echo $amount;

                $amount = (float) str_replace(',', '', $this->input->post('amount_due_hide'));
                $amount = (float) str_replace(',', '', $this->input->post('amount'));

                $data['number'] = $this->convert_number_to_words($amount);

//                echo $data['number'];
//                exit();




                //save2-----------------------------------------------------------
                $tebleSice = $this->input->post('tblRWcount');
                if (!empty($tebleSice)) {
                    for ($i = 0; $i < $tebleSice; $i++) {
                        $ticked = $this->input->post('chk_bx' . $i);
                        if (isset($ticked)) {
                            $ticked = 1;
                        } else {
                            $ticked = 0;
                        }
                        $data['save2'][$i] = array(
//                            'tblRWcount' => $this->input->post('tblRWcount'),
                            'chk_bx' => $this->input->post('chk_bx' . $i),
                            'type_txt' => $this->input->post('type_txt' . $i),
                            'cusno' => $this->input->post('cusID'),
                            'date_txt' => $this->input->post('date_txt' . $i),
                            'number_txt' => $this->input->post('number_txt' . $i),
                            // 'payment_no' => (int)$this->payBillserialNo,
                            'orig_payment' => (float) str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
//                            'due_payment' => (float) str_replace(',', '', $this->input->post('amtDue_txt' . $i)),
                            'payment' => ((float) str_replace(',', '', $this->input->post('newPayment_txt' . $i))),
                            'savedate' => date('Y-m-d'),
                            'username' => $_SESSION['session_user_data']['userName'],
                            'type' => $this->input->post('type_txt' . $i),
                            'ticked' => $ticked,
//                        'credit' => $this->input->post('rep'),
                            'newpayment' => (float) str_replace(',', '', $this->input->post('newPayment_txt' . $i)),
//                            'amount' => (float) str_replace(',', '', $this->input->post('amount_due_hide' . $i)),
                        );

//                        $amount = (float) str_replace(',', '', $this->input->post('amount_due_hide' . $i));
//                echo $amount;
//                $data['number']= $this->convert_number_to_words(453.53);
//                        $data['number'] = $this->convert_number_to_words($amount);


                    }
                }
                //save setoff1-----------------------------------------------------------------
                $data['setoff1'] = array(

                    'pd_cheque' => $this->input->post('pd_cheque'),
                    // 'paybillno' => $this->payBillserialNo,
                    'cusname' => $this->input->post('receive_from'),
                    'cusbalance' => (float) str_replace(',', '', $this->input->post('cus_balance')),
//                    'amount' => 0,
                    'date' => $this->input->post('date'),
                    'pmtmethod' => $this->input->post('pmt_methord'),
//            'reference' => $this->input->post('email'),
                    'depositto' => $this->input->post('depositTo'),
                    'cardno' => $this->input->post('cheque_or_card'),
                    'expdate1' => $this->input->post('date'),
                    'checkdeposit' => $this->input->post('depositTo'),
                    'rep' => $this->input->post('rep'),
                    'class' => $this->input->post('class'),
                    'site' => $this->input->post('site'),
                    'PD' => $pdIsCheak,
                    'ex_rate' => $this->input->post('ex_rate'),
                    'cus_curncy' => $this->input->post('currency'),
                    'home_curncy' => $this->input->post('home_currency'),
                    'pmttype' => $this->input->post('pmt_type'),
                );

                $tebleSice = $this->input->post('tblRWcount');
                if (!empty($tebleSice)) {
                    for ($i = 0; $i < $tebleSice; $i++) {

                        $data['setoff_data'][$i] = array(
                            'tblRWcount' => $this->input->post('tblRWcount'),
                            'chk_bx' => $this->input->post('chk_bx' . $i),
                            'type_txt' => $this->input->post('type_txt' . $i),
                            'crinuse_txt' => $this->input->post('crinuse_txt' . $i),
                            'number_txt' => $this->input->post('number_txt' . $i),
                            'cusno' => $this->input->post('cusID'),
                            'date' => $this->input->post('date_txt' . $i),
                            // 'payment_no' => (int)$this->payBillserialNo,
                            'orig_payment' => (float) str_replace(',', '', $this->input->post('origAmt_txt' . $i)),
                            'due_payment' => (float) str_replace(',', '', $this->input->post('amtDue_txt' . $i)),
                            'payment' => ((float) str_replace(',', '', $this->input->post('crinuse_txt' . $i))),
                            'savedate' => date('Y-m-d'),
                            'username' => $_SESSION['session_user_data']['userName'],
                            'type' => $this->input->post('type_txt' . $i),
                                // 'ticked' => $ticked,
                                // 'overPayment_no'=>$overPayId,
//                        'credit' => $this->input->post('rep'),
//                        'newpayment' =>  (float) str_replace(',', '',  $this->input->post('newPayment_txt' . $i)),
                        );
                    }
                }

                //save setoff2----------------------------------------------------
                $numFields = $this->input->post("numFields");
                $data['setoff2']['numFields']=$numFields;
                for ($i = 0; $i < $numFields; $i++) {
                    $data['setoff2'][$i] = array(
                        'numFields' => $this->input->post("numFields"),
                        'setoffstatus' => $this->input->post("setoffstatus" . $i),
                        'setofftotal' => $this->input->post("setofftotal" . $i),
                        'setoffbalance' => $this->input->post("setoffbalance" . $i),
                        'setoffserial' => $this->input->post("setoffserial" . $i),
                    );
                }
//echo '<pre>';}{
//print_r( $data);
//exit();
            }


            $this->session->set_userdata('customer_payment', $data);
 $data['header'] = $this->Customer_payment_model->getHeaderData();


//        $serial = $this->input->post('serialno');
//        $data['print_status'] = $this->Invoice_model->check_duplicate_print($serial);
            $this->load->view("customer_payment_print", $data);

            //redirect(base_url('customer_controll/Customer_payment_control'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

            redirect(base_url('customer_controll/Customer_payment_control/loadAdd_Customer_payment_view'));
        }
    }

    //save printed data---------------------------------------


    //convert number to string--------------------------------
    public function convert_number_to_words($number) {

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

    //------------------------------------------update print------------------------

    public function postUpdatePrintDataToPrintView() {

        $jou_no = $this->input->post('serialno');

        $result = $this->Customer_payment_model->updateDatas();

        if ($result) {

            $data['save1'] = array(
                //'serialno'=>$this->input->post('serialno'),
                'up_id'=>$this->input->post("up_id"),
                'pd_cheque'=> $this->input->post('pd_cheque'),
                // 'paybillno' => $this->payBillserialNo,
                'cusname' => $this->input->post('receive_from'),
                // 'cusbalance' =>(float) str_replace(',', '', $this->input->post('cus_balance')),
                // 'amount' =>  (float) str_replace(',', '',$this->input->post('amount')),
                'date' => $this->input->post('date'),
                'pmtmethod' => $this->input->post('pmt_methord'),
                // 'reference' => $this->input->post('email'),
                'depositto' => $this->input->post('depositTo'),
                'cardno' => $this->input->post('cheque_or_card'),
                'expdate1' => $this->input->post('date'),
                'checkdeposit' => $this->input->post('depositTo'),
                'rep' => $this->input->post('rep'),
                'class' => $this->input->post('class'),
                'site' => $this->input->post('site'),
                'ReceiptNumber' => $this->input->post('rnumber'),
                'amount'=>(float) str_replace(',', '', $this->input->post('amount')),
                //'PD' => $pdIsCheak,
                // 'ex_rate' => $this->input->post('ex_rate'),
                // 'cus_curncy' => $this->input->post('currency'),
                // 'home_curncy' => $this->input->post('home_currency'),
            );

            $amount = (float) str_replace(',', '', $this->input->post('amount'));
            // echo $amount;
            // $data['number']= $this->convert_number_to_words(453.53);
            $data['number'] = $this->convert_number_to_words($amount);

            $data['header'] = $this->Customer_payment_model->getHeaderData();
            $this->session->set_userdata('cus_pay_update', $data);

            // exit();

            // echo '<pre>';
            // print_r($_SESSION['cus_pay_update']);
            // exit('dfssssssssssssssssssssssssssssssss');

            //$serial = $this->input->post("up_id");
            // $data['print_status'] = $this->Customer_payment_model->check_duplicate_print($serial);
            $this->load->view("customer_payment_update_print", $data);

            $this->session->set_flashdata("success_msg", "Update successfully!.");
             //  redirect(base_url('Customer_center_con'));

        } else {

            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
            redirect(base_url('Customer_center_con'));
            // $this->selectUpdate($jou_no);

        }
    
    }

    public function PrintView($id) {

        $data['header'] = $this->Customer_payment_model->getHeaderData();
        $data['jour1'] = $this->Customer_payment_model->loadPayment1($id);
        $data['jour2'] = $this->Customer_payment_model->loadPayment2($id);
        $data['jour3']=$this->Customer_payment_model->loadPayment3($id);

        $amount = (float) str_replace(',', '', $data['jour1'][0]->amount);
        $data['number'] = $this->convert_number_to_words($amount);

        $this->session->set_userdata('cus_pay_update', $data);

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';

        $this->load->view("customer_payment_update_print_2", $data);

    }

}
