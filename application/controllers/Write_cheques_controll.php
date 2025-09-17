<?php

//error_reporting(E_ALL);
//ini_set('display_errors', 1);
//defined('BASEPATH') OR exit('No direct script access allowed');

class Write_cheques_controll extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Customer_list_model'); // using this model get  the currency
        $this->load->model('Write_cheques_model');
        $this->load->model('Purches_requsisition_Model');
    }

    public function index() {
        if ($this->viewper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $data['first_menu'] = 'Bank';
        $data['second_menu'] = 'Write_cheques';
//        $data['thired_menu'] = 'ledger';
        $data['writeChk'] = $this->Write_cheques_model->loadWriteChques();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Write_cheques/Write_cheques_View');
        $this->load->view('template/footer');
    }

    public function submitForm() {
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        //**************
            $print_preview = $this->input->post('print_preview');
           $update_print=$this->input->post('update_print');
        //*******************

        if (!empty($save_close) && $save_close == 'sv_c') {
            if ($this->saveper[0]->writecheques == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if ($this->saveper[0]->writecheques == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->writecheques == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->updateForm();
        } elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->writecheques == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->removeData();
        }
       elseif (!empty($print_preview) && $print_preview == 'print_preview') {
            if ($this->saveper[0]->writecheques == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->postSavePrintDatatoPrintView();
        }elseif (!empty($update_print) && $update_print == 'update_print') {
            if ($this->editper[0]->writecheques == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->postSavePrintDatatoPrintView();
        }
        //*******************************************
    }

    //***********************************************
    public function save_printData() {
        if ($this->saveper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $serialNo=$this->input->post("serialNo");
        
            $result=$this->Write_cheques_model->validateBeforePrint($serialNo);
            
            
            
            if(isset($result[0])){
                $oldId=$result[0]->id;
                 redirect(base_url('Write_cheques_controll/selectUpdate')."/".$oldId);
            }else{
        if ($this->validate_form('insert')) {
            $result = $this->Write_cheques_model->insertData();
             
            if ($result) {
                $data['res1'] = array(
                    'Date' => $this->input->post('date'),
                    'SerialNo' => $this->input->post('serialNo'),
                    'bankAcc' => $this->input->post('bankAcc'),
                    'payTo' => $this->input->post('payTo'),
                    'billNo' => $this->input->post('billNo'),
                    'totalamountpaid' =>(float) str_replace(',', '', $this->input->post('totalamountpaid')),
                    'memo'=>$this->input->post('memo'),
                 
                );
                $numRow = $this->input->post('rowCount');
              
//                $countRow = $this->input->post('account_se');
                //$r= $this->input->post('amount_txt');
//               
//                   for ($i = 0; $i < $numRow; $i++) {
//                          if(!empty($countRow)){
//                   $data['res1'][$i] = array(
//                        'amount_txt' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
//                      );
//                   
//               }
//                else{
//                   continue;
//            }
//               
//                          }
//$data[]
                $account_numbers = $accountName = '';
                for ($i = 0; $i < $numRow; $i++) {
                    $account_se = $this->input->post('account_se' . $i);
                    if ($this->input->post('account_se' . $i) != '') {
                        
                        $account_name = $this->input->post('account_se'.$i);
                        $acc_details = $this->Write_cheques_model->get_account_details($account_name);
                        
                        if (strpos($account_numbers, $acc_details[0]->number ) === false) {
//                            echo 'true';
                            $account_numbers .= $acc_details[0]->number.' / ';
                        }
                        if (strpos($accountName, $acc_details[0]->accountName ) === false) {
//                            echo 'true';
                            $accountName .= $acc_details[0]->accountName.' / ';
                        }
                        
                        
                        $data['tbl_amount'][$i] = array(
                            'amount_txt' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'account_se'=>$this->input->post('account_se'.$i),
                            'account_number'=> $acc_details[0]->number,
                            'accountName'=>$acc_details[0]->accountName,
                        );
                        
                    } else {
                        continue;
                    }

//                    if (!empty($countRow)) {
//                    }
                }

//                $data['rowCount'] = $numRow;
//                echo $account_numbers .'<br>';
//                echo $accountType .'<br>';
//                echo '<pre>';
//                print_r($data['tbl_amount']);
//                exit();
                $data['account_numbers'] = $account_numbers;
                $data['accountName'] = $accountName;

                $amount = (float) str_replace(',', '', $this->input->post('totalamountpaid'));
                $decimals = explode(".",$amount);
                $first_row  =   "";
                $second_row =   "";

                if(isset($decimals[0])){
                    $first_row  =   $this->convert_number_to_words($decimals[0]);
                }

                if(isset($decimals[1])){
                    $second_row  =   $this->convert_number_to_words($decimals[1]);
                }

                $data['number'] = $first_row." ".$second_row;

           
                  $checkaccount=$this->input->post('bankAcc');
                  //echo $checkaccount;exit();
                 
                  if($checkaccount=='Petty Cash'){
                  
                   $this->load->view("petty_cash_payment_print", $data);   
                  }
                  else {
                  $this->load->view("cheque_payment_vouchar_print", $data);
                  }
                //redirect(base_url('Write_cheques_controll'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
            }
        
    
       } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
        }
         }
    } 
    
    public function update_print() {
        if ($this->saveper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('edit')) {
            $result = $this->Write_cheques_model->updateForm();
             
            if ($result) {
                $data['res1'] = array(
                    'Date' => $this->input->post('date'),
                    'SerialNo' => $this->input->post('serialNo'),
                    'bankAcc' => $this->input->post('bankAcc'),
                    'payTo' => $this->input->post('payTo'),
                    'billNo' => $this->input->post('billNo'),
                    'totalamountpaid' =>(float) str_replace(',', '', $this->input->post('totalamountpaid')),
                    'memo'=>$this->input->post('memo'),
                 
                );
                $numRow = $this->input->post('rowCount');
              
                $account_numbers = $accountName = '';
                for ($i = 0; $i < $numRow; $i++) {
                    $account_se = $this->input->post('account_se' . $i);
                    if ($this->input->post('account_se' . $i) != '') {
                        
                        $account_name = $this->input->post('account_se'.$i);
                        $acc_details = $this->Write_cheques_model->get_account_details($account_name);
                        
                        if (strpos($account_numbers, $acc_details[0]->number ) === false) {
                            $account_numbers .= $acc_details[0]->number.' / ';
                        }
                        if (strpos($accountName, $acc_details[0]->accountName ) === false) {
                            $accountName .= $acc_details[0]->accountName.' / ';
                        }
                        
                        
                        $data['tbl_amount'][$i] = array(
                            'amount_txt' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'account_se'=>$this->input->post('account_se'.$i),
                            'account_number'=> $acc_details[0]->number,
                            'accountName'=>$acc_details[0]->accountName,
                        );
                        
                    } else {
                        continue;
                    }

                }

                $data['account_numbers'] = $account_numbers;
                $data['accountName'] = $accountName;

                $amount = (float) str_replace(',', '', $this->input->post('totalamountpaid'));

                $decimals = explode(".",$amount);
                $first_row  =   "";
                $second_row =   "";

                if(isset($decimals[0])){
                    $first_row  =   $this->convert_number_to_words($decimals[0]);
                }

                if(isset($decimals[1])){
                    $second_row  =   $this->convert_number_to_words($decimals[1]);
                }

                $data['number'] = $first_row." ".$second_row;


                  $checkaccount=$this->input->post('bankAcc');
                 
                  if($checkaccount=='Petty Cash'){
                  
                   $this->load->view("petty_cash_payment_print", $data);   
                  }
                  else {
                  $this->load->view("cheque_payment_vouchar_print", $data);
                  }
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
            }
       } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
        }
         
    }

    //********************************************

    public function SC_insertData() {
        if ($this->saveper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Write_cheques_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->index();
                redirect(base_url('Write_cheques_controll'));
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

    public function SN_insertData() {
        if ($this->saveper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Write_cheques_model->insertData();

            if ($result) {
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->LoadCustomerView();
//                $this->index();
                redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
//                $this->LoadCustomerView();
//                redirect(base_url('Customer_List_Control/LoadCustomerView'));
//                $this->index();
                redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->LoadCustomerView();
//            redirect(base_url('Customer_List_Control/LoadCustomerView'));
//            $this->index();
            redirect(base_url('Write_cheques_controll/Load_AddWriteChques_View'));
        }
    }

    public function getVenderORcusDetails() {
        $this->Bill_model->getVenderORcusDetails();
    }

    public function getDataTblOtherDetails() {
        $this->Purches_requsisition_Model->getDataTblOtherDetails();
    }

    public function Load_AddWriteChques_View() {
        if ($this->saveper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $data['currency'] = $this->Customer_list_model->loadCurrency();
        $data['serialNo'] = $this->Write_cheques_model->GenarateSerialNo();
        $data['siteList'] = $this->Write_cheques_model->loadSite();
//        $data['a_pAccount'] = $this->Write_cheques_model->load_AP_account();
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        $data['itemCmbData'] = $this->Write_cheques_model->loadItemCodeCmb();
//        echo "<pre>"; print_r($data['bankAcc']);  exit();
        $data['accountCmbData'] = $this->Write_cheques_model->loadAccountCmb();
        $data['venderList'] = $this->Write_cheques_model->loadVender();
        $data['ven_cusList'] = $this->Write_cheques_model->loadVender_customerList();
        $data['classList'] = $this->Write_cheques_model->loadClass();
        $data['repList'] = $this->Write_cheques_model->loadRep();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Write_cheques/Write_cheques_Add');
        $this->load->view('template/footer');
    }

    public function selectUpdate($id){
        if ($this->viewper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $data['currency'] = $this->Customer_list_model->loadCurrency();
        $data['get_header'] = $this->Write_cheques_model->GetselectUpdateHeadder($id);
        $data['get_Expence_table'] = $this->Write_cheques_model->GetselectUpdateExpencess($id);
        $data['get_Item_table'] = $this->Write_cheques_model->GetselectUpdateItem($id);

		$data['rec']	=	$this->Write_cheques_model->validateRec( $data['get_header'][0]->ID);
        
             
		$data['setoff']	=	$this->Write_cheques_model->validatesetoff( $data['get_header'][0]->ID);
        
		
		$data['wctopaybill']=$this->Write_cheques_model->checkPayBill($id);
//        $data['serialNo'] = $this->Write_cheques_model->GenarateSerialNo();
        $data['siteList'] = $this->Write_cheques_model->loadSite();
//        $data['a_pAccount'] = $this->Write_cheques_model->load_AP_account();
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        $data['itemCmbData'] = $this->Write_cheques_model->loadItemCodeCmb();
//        echo "<pre>"; print_r($data['bankAcc']);  exit();
        $data['accountCmbData'] = $this->Write_cheques_model->loadAccountCmb();
        $data['venderList'] = $this->Write_cheques_model->loadVender();
        $data['ven_cusList'] = $this->Write_cheques_model->loadVender_customerList();
        $data['classList'] = $this->Write_cheques_model->loadClass();
        $data['repList'] = $this->Write_cheques_model->loadRep();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Suppliers/Write_cheques/Write_cheque_update_delete');
        $this->load->view('template/footer');
    }
    
    public function DeleteWC($id){
        $result=$this->Write_cheques_model->deleteWC($id);
        
         if ($result) {
                $this->session->set_flashdata("success_msg", "Deleted successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Delete. Please try again.");
                $this->index();
            }
    }
    public function updateForm() {
        if ($this->editper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('edit')) {
            $id = $this->input->post('bill_id');
            $result = $this->Write_cheques_model->updateForm();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Updated successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
//            $this->selectUpdate($id);
            $this->index();
        }
    }

    public function removeForm() {
        if ($this->deleteper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('remove')) {
            $result = $this->Site_list_model->removeForm();
//            echo "<pre>"; print_r($result);  exit();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Removed successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
                $this->index();
            }
        } else {
            // return to form.
            $this->session->set_flashdata("error_msg", "Form submission rem error!.");
            $this->index();
        }
    }

    function validate_form($status) {
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('bankAcc', 'Bank Account', 'required|trim');
//            $this->form_validation->set_rules('billNo', 'Bill No ', 'required|trim');
//            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
//            $this->form_validation->set_rules('Billdate', 'Bill Date ', 'required|trim');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('bankAcc', 'Bank Account', 'required|trim');
            $this->form_validation->set_rules('date', 'Date', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('id', 'Id', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
        return $this->form_validation->run();
    }

    //*******************************************
    //function to convert number in to text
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

    //**********************************************
    
     //**********************************************nilmini*****************8
    public function postSavePrintDatatoPrintView() {
           if ($this->saveper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
}
        if ($this->validate_form('insert')) {
            $result = true;

            if ($result) {
                //save header data--------------------------------------------------------
              $data['head']=array(
                  'pd_cheque'=> $this->input->post('pd_cheque'),
                  'payTo'=>$this->input->post('payTo'),
                  'rowCount'=>$this->input->post('rowCount'),
                  'txtAccountType'=>$this->input->post('txtAccountType'),
                  //----------------
                 'SerialNo' => $this->input->post('serialNo'),
              //  'Name_Vendor' => $payto,
               // 'Name_Customer' => '',
               // 'Name_Type' => 'Vendor',
                //'Address' => '',
               'Date' => $this->input->post('date'),
                'Save_Date_Time' => date("Y-m-d h:i:s"),
                'Update_Date_Time' => date("Y-m-d h:i:s"),
                //'Save_User' => $userName,
               // 'Update_User' => $userName,
                'Amount' =>(float) str_replace(',', '',   $this->input->post('totalamountpaid')),
//                'Ref' => $this->input->post('rep'),
//                'Class' => $this->input->post('class'),
                'Site' => $this->input->post('site'),
                'Memo' => $this->input->post('memo'),
                'Exchange_Rate' =>(float) str_replace(',', '',   $this->input->post('exRate')),
                'Acc_Name' => $this->input->post('bankAcc'),
                'Acc_Currency' => $this->input->post('currency'),
              //  'Payment_Method' => '',
                'Cheque_No' => $this->input->post('chequNo'),
                'Cheque_Date' => $this->input->post('chqueDate'),
               // 'Type' => 'Write_Cheque',
                'foriegn_currency' => $this->input->post('currency'),
                //'PD' => $PDchk,
                  
              );
               $amount=(float) str_replace(',', '',$this->input->post('totalamountpaid'));
              $data['number']= $this->convert_number_to_words($amount);    
                //save_Expences_TableData-------------------------------------------------------
              $data['ex_h']=array(
                   'serial_no1'=>$this->input->post('serial_no1'),
                  'rowCount'=>$this->input->post('rowCount'),
             );
                 $rows = $this->input->post('rowCount');
        for ($i = 0; $i < $rows; $i++) {
              $data['ex'][$i]=array(
                  'account_se'=>$this->input->post('account_se' . $i),
                  'userType_txt'=>$this->input->post('userType_txt' . $i),
                  'Acc_Name' => $this->input->post('account_se' . $i),
                        'Amount' =>(float) str_replace(',', '',  $this->input->post('amount_txt' . $i)),
                        'Memo' => $this->input->post('memo_td' . $i),
                        'Class' => $this->input->post('class_se' . $i),
                        'vender_cus_se' => $this->input->post('vender_cus_se' . $i),
                  
        );
              
        }
        //-save_write_cheque_item-----------------------------------------
        $data['item_hd']=array(
            'rowCoun_item'=>$this->input->post('rowCoun_item'));
         $rows = $this->input->post('rowCoun_item');
        for ($i = 0; $i < $rows; $i++) {
        $data['item'][$i]=array(
            'itemCode_se'=> $this->input->post('itemCode_se' . $i),
            'amount_itm_txt'=>$this->input->post('amount_itm_txt' . $i),
                'Description' => $this->input->post('desc_td' . $i),
                        'Qty' => (int)$this->input->post('qty_txt' . $i),
                        'Rate' =>(float) str_replace(',', '',   $this->input->post('cost_txt' . $i)),
                        'Amount' =>(float) str_replace(',', '',   $this->input->post('amount_itm_txt' . $i)),
                        'Class' => $this->input->post('class_itm_se' . $i),
                        'Site' => $this->input->post('site_itm_se' . $i),
            
            
        );}
                
         //--------------------------------------------------------       
                
                //--------------------------------------------------------------------------
             $this->session->set_userdata('write_cheque', $data);
//                 echo '<pre>';
//       print_r($_SESSION['write_cheque']);
//                exit('dfssssssssssssssssssssssssssssssss');
//////
//                $serial = $this->input->post('serialno');
//        $data['print_status'] = $this->Grn_model->check_duplicate_print($serial);   
             
              $data['header'] = $this->Write_cheques_model->getHeaderData();

        $this->load->view("Suppliers/Write_cheques/write_cheque_voucher_print", $data);
                
//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
//                $this->index();
               // redirect(base_url('Write_cheques_controll'));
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
    //--------------------------------------------------------------------
  
    
     public function   postUpdatePrintDatatoPrintView() {
        if ($this->saveper[0]->writecheques == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = true;

            if ($result) {
                //--------updatePrint_HeaderData---------------------------------------------
                $data['header']=array(
                   'pd_cheque'=>$this->input->post('pd_cheque'), 
                    'payTo'=>$this->input->post('payTo'),
                    'billNo'=>$this->input->post('billNo'),
                    'rowCount'=>$this->input->post('rowCount'),
                     'txtAccountType'=>$this->input->post('txtAccountType'),
                    'billNo'=>$this->input->post('billNo'),
                      'Date' => $this->input->post('date'),
                         'Amount' => (float) str_replace(',', '', $this->input->post('totalamountpaid')),
                     'Site' => $this->input->post('site'),
                'Memo' => $this->input->post('memo'),
                'Exchange_Rate' => $this->input->post('exRate'),
                'Acc_Name' => $this->input->post('bankAcc'),
                'Acc_Currency' => $this->input->post('currency'),
                'Payment_Method' => '',
                'Cheque_No' => $this->input->post('serialNo'),
                'Cheque_Date' => $this->input->post('chqueDate'),
                //'Type' => 'Write_Cheque',
                'foriegn_currency' => $this->input->post('currency'),
                    
                    
                ); 
                   $amount=(float) str_replace(',', '',$this->input->post('totalamountpaid'));
              $data['number']= $this->convert_number_to_words($amount);   
                //--------------updatePrint_Expences_TableData--------------------------------------
               $data['exp_hd']=array(
                  'serial_no1'=>$this->input->post('serial_no1'),
                   'rowCount'=>$this->input->post('rowCount'),
               );
                    $rows = $this->input->post('rowCount');
        for ($i = 0; $i < $rows; $i++) {
            $data['exp'][$i]=array(
                'account_se'=> $this->input->post('account_se' . $i),
                'userType_txt'=>$this->input->post('userType_txt'.$i),
                'id_txt'=>$this->input->post('id_txt' . $i),
                'Acc_Name' => $this->input->post('account_se' . $i),
                  'Amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                'Memo' => $this->input->post('memo_td' . $i),
                'Class' => $this->input->post('class_se' . $i),
                'vender_cus_se' => $this->input->post('vender_cus_se' . $i),
            );
            
        }
        //-------------------------------updatePrint_write_cheque_item--------------------------------
               $data['item_hd']=array(
                  'serial_no1'=>$this->input->post('serial_no1'),
                   'rowCoun_item'=>$this->input->post('rowCoun_item'),
               );
               
                 $rows = $this->input->post('rowCoun_item');
        for ($i = 0; $i < $rows; $i++) {
            $data['item'][$i]=array(
                'itemCode_se'=>$this->input->post('itemCode_se' . $i),
                'amount_itm_txt'=> $this->input->post('amount_itm_txt' . $i),
                'itemID_txt'=> $this->input->post('itemID_txt' . $i),
                 'M_ID' => $this->input->post('serial_no1'),
                 'Description' => $this->input->post('desc_td' . $i),
                'Qty' => (int)$this->input->post('qty_txt' . $i),
                'Rate' =>(float) str_replace(',', '', $this->input->post('cost_txt' . $i)),
                'Amount' =>(float) str_replace(',', '',  $this->input->post('amount_itm_txt' . $i)),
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
//                   echo '<pre>';
//       print_r($data);
//       exit();
       $this->load->view("Suppliers/Write_cheques/write_cheque_update_print", $data);
                
        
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

    public function generateSerial() {
        $bnk = $this->input->post("bankAcc");
        $data = $this->Write_cheques_model->newSerialNo($bnk);
        $data['nextchqno']= $this->Write_cheques_model->getChequeBookLast($bnk);
        echo json_encode($data);
    }

    public function getNextSerial() {
        $bnk = $this->input->post("bankAcc");
        $data = array();
        $data['nextchqno']= $this->Write_cheques_model->getChequeBookLast($bnk);
        echo json_encode($data);
    }

    public function printView($id){
        if ($this->printper[0]->writecheques == 1) {} else {$this->permissionError();return false;}
        $data['header'] = $this->Write_cheques_model->GetselectUpdateHeadder($id);
        $data['grid'] = $this->Write_cheques_model->GetselectUpdateExpencess($id);
        // $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
    //    $data['loading_data'] = $this->Write_cheques_model->get_loading_data($data['header'][0]->SerialNo);


        $amount=(float) str_replace(',', '',$data['header'][0]->Amount);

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

        $data['title']      =   "Write Cheque Print";

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/wc_print');
        $this->load->view('PrintFormats/footer');
    }
}
