<?php
/**
* Created by PhpStorm.
* Dinesh Lakmal: Php
* Date: 11/3/2016
* Time: 4:38 PM
*/

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Bank_con extends MY_Controller {

  public function __construct()
  {
    parent::__construct();

    $this->load->model('Shipment_model'); // using this model get  the shipment numbers
    $this->load->model('Customer_list_model'); // using this model get  the currency
    $this->load->model('Write_cheques_model');
    $this->load->model('Deposits_model');
    $this->load->model('Purches_requsisition_Model');
    $this->load->model('Fund_transfer_model');
    $this->load->model('Form_serial_model');

    $this->load->model('journal_model');
    $this->load->model('Customer_List_Model');
    $this->load->model('Bill_model');
    $this->load->model('Bank_center_model');
    $this->to = date('Y-m-d');
  }

  public function getBankBalance(){
    $bank	=	$this->input->post("bank");

    $balance=$this->Fund_transfer_model->getBalance($bank);

    echo (double)$balance[0]->tot;

  }

  public function validateChequeNo(){
    $chqno  =   $this->input->post("chqno");

    echo (int)$this->Write_cheques_model->validateChequeNo($chqno);
  }

  public function index(){

    $data['first_menu'] = 'Bank';
    $data['second_menu'] = 'Write_cheques';
    
    if($this->viewper[0]->writecheques==1){$data['writeChk'] = $this->Write_cheques_model->loadWriteChques();}
    if($this->viewper[0]->writecheques==1){$data['PettyCash'] = $this->Write_cheques_model->loadPettyCash();}
    if($this->viewper[0]->deposits==1){ $data['deposits'] = $this->Deposits_model->loadAllDeposits();}
    if($this->viewper[0]->deposits==1){ $data['p_to_deposite'] = $this->Write_cheques_model->loadP_to_deposit();}
    // if($this->viewper[0]->ftransfer==1){$data['listCom'] = $this->Fund_transfer_model->listCompany();}
    $data['currency'] = $this->Fund_transfer_model->loadCurrency();
    $data['list'] = $this->Bank_center_model->BankList();

    $this->load->view('template/header',$data);
    $this->load->view('template/navigation');
    $this->load->view('Bank/Bank_view');
    $this->load->view('template/footer');
  }


  public function submitForm() {



    // print_r($_POST);
    $save_close = $this->input->post('save_close');
    $save_new = $this->input->post('save_new');
    $update = $this->input->post('update');
    $remove = $this->input->post('remove');
    $delete = $this->input->post('delete');

    $print_preview = $this->input->post('print');
    $print_preview2 = $this->input->post('print_preview');
    $print_preview_new = $this->input->post('print_preview_new');
    $update_print=$this->input->post('update_print');

    // $data = print_r($this->input->post(), true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';
    // exit();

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
      // $this->removeData();
      $id = $this->input->post('serial_no1');
      $this->DeleteWC($id);
    }
    elseif (!empty($delete) && $delete == 'Delete') {
      if ($this->deleteper[0]->writecheques == 1) {

      } else {
        $this->permissionError();
        return false;
      }
      // $this->removeData();
      $id = $this->input->post('serial_no1');
      $this->DeleteWC($id);
    }
    elseif ((!empty($print_preview) && $print_preview == 'print') ||(!empty($print_preview2) && $print_preview2 == 'print_preview' ) ) {
      if ($this->saveper[0]->writecheques == 1 && $this->printper[0]->writecheques == 1) {

      } else {
        $this->permissionError();
        return false;
      }
//  if ($this->printper[0]->writecheques == 1) {

//       } else {
//         $this->permissionError();
//         return false;
//       }
      $this->print_form(1);

    }elseif (!empty($update_print) && $update_print == 'update_print') {
      if ($this->editper[0]->writecheques == 1 && $this->printper[0]->writecheques == 1) {

      } else {
        $this->permissionError();
        return false;
      }
      // if ($this->printper[0]->writecheques == 1) {

      // } else {
      //   $this->permissionError();
      //   return false;
      // }
      $this->print_form(2);
    }elseif (!empty($print_preview_new) && $print_preview_new == 'print_preview_new') {
       if ($this->printper[0]->writecheques == 1) {

      } else {
        $this->permissionError();
        return false;
      }
      $this->print_form(3);
    }else{
      exit("elseeeee");
    }
    //*******************************************
  }



    public function print_form($type){

        $typ	=	$this->input->post("typ");
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Write_cheques_model->insertData();
                if ($result) {
                    $id =   $this->Write_cheques_model->getSavedAutoIncrement();
                    redirect("Bank_con/printView/".$id."?typ=".$typ);
                }else{
                  exit("else");
                }
            }else{
              exit("else 2");
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Write_cheques_model->updateForm();
                if ($result) {
                    $id =   $this->Write_cheques_model->getSavedAutoIncrement();
                    redirect("Bank_con/printView/".$id."?typ=".$typ);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Write_cheques_model->getSavedAutoIncrement();
                redirect("Bank_con/printView/".$id."?typ=".$typ);
            }

        }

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
      redirect(base_url('Bank_con/selectUpdate')."/".$oldId);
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
            $decimals[1] =   STR_PAD($decimals[1],2,0,STR_PAD_RIGHT);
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
          //redirect(base_url('Bank_con'));
        } else {
          $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

          redirect(base_url('Bank_con/Load_AddWriteChques_View'));
        }


      } else {
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        redirect(base_url('Bank_con/Load_AddWriteChques_View'));
      }
    }
  }

  public function update_print() {
    if ($this->editper[0]->writecheques == 1) {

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
        $data['number'] = $this->convert_number_to_words($amount);


        $checkaccount=$this->input->post('bankAcc');

        if($checkaccount=='Petty Cash'){

          $this->load->view("petty_cash_payment_print", $data);
        }
        else {
          $this->load->view("cheque_payment_vouchar_print", $data);
        }
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

        redirect(base_url('Bank_con/Load_AddWriteChques_View'));
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      redirect(base_url('Bank_con/Load_AddWriteChques_View'));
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
      // echo '<pre>';
      // print_r($_REQUEST);
      // exit();
      $result = $this->Write_cheques_model->insertData();

      if ($result) {
        //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        $this->session->set_flashdata("success_msg", "Submitted successfully!.");
        //                $this->index();
        redirect(base_url('Bank_con'));
      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        //                $this->LoadCustomerView();
        //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
        //                $this->index();
        redirect(base_url('Bank_con/Load_AddWriteChques_View'));
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      redirect(base_url('Bank_con/Load_AddWriteChques_View'));
    }
  }

  public function SN_insertData() {
    $petty = $this->input->post('typ');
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

        if($petty=="petty") {
          redirect(base_url('Bank_con/createPettyCash'));
        } else {
          redirect(base_url('Bank_con/Load_AddWriteChques_View'));
        }

      } else {
        $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        //                $this->LoadCustomerView();
        //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
        //                $this->index();
        if($petty=="petty") {
          redirect(base_url('Bank_con/createPettyCash'));
        } else {
          redirect(base_url('Bank_con/Load_AddWriteChques_View'));
        }
      }
    } else {
      $this->session->set_flashdata("error_msg", "Form submission error!.");
      //            $this->LoadCustomerView();
      //            redirect(base_url('Customer_List_Control/LoadCustomerView'));
      //            $this->index();
      if($petty=="petty") {
        redirect(base_url('Bank_con/createPettyCash'));
      } else {
        redirect(base_url('Bank_con/Load_AddWriteChques_View'));
      }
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
    $data['shiplist'] = $this->Shipment_model->getShipNumForBill();
    $data['currency'] = $this->Customer_list_model->loadCurrency();
    $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("WC");

    // $data['siteList'] = $this->Write_cheques_model->loadSite();
    $data['siteList'] = $this->Purches_requsisition_Model->loadSite();

    //        $data['a_pAccount'] = $this->Write_cheques_model->load_AP_account();
    $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();

    $get_header = array();
    $get_header[0]['pettyc'] = '5';
    $data['get_header'] = $get_header;
   

    // $data['itemCmbData'] = $this->Write_cheques_model->loadItemCodeCmb();
    
    $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
    

    //        echo "<pre>"; print_r($data['bankAcc']);  exit();
    $data['accountCmbData'] = $this->Write_cheques_model->loadAccountCmb();
    $data['venderList'] = $this->Write_cheques_model->loadVender();
    $data['ven_cusList'] = $this->Write_cheques_model->loadVender_customerList();
    $data['classList'] = $this->Write_cheques_model->loadClass();
    $data['repList'] = $this->Write_cheques_model->loadRep();

    // $data__ = print_r($data, true);
    // echo '<pre>';
    // echo $data__;
    // echo '</pre>';
    // exit();

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('template/styles');
    $this->load->view('Suppliers/Write_cheques/Write_cheques_Add');
    $this->load->view('template/footer');
  }

  public function createPettyCash() {

    if ($this->viewper[0]->pettycash == 1) {

    } else {
      $this->permissionError();
      return false;
    }

    $data['currency'] = $this->Customer_list_model->loadCurrency();
    $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("PettyCash");
    // $data['siteList'] = $this->Write_cheques_model->loadSite();
    $data['siteList'] = $this->Purches_requsisition_Model->loadSite();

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
    $this->load->view('template/styles');
    $this->load->view('template/navigation');
    $this->load->view('Suppliers/Write_cheques/petty_cash');
    $this->load->view('template/footer');
  }

  public function selectUpdate($id){

    if ($this->viewper[0]->writecheques == 1) {} else { $this->permissionError(); return false;}
    
    $data['shiplist'] = $this->Shipment_model->getShipNumForBill();
    $data['currency'] = $this->Customer_list_model->loadCurrency();
    $data['get_header'] = $this->Write_cheques_model->GetselectUpdateHeadder($id);
    $data['get_Expence_table'] = $this->Write_cheques_model->GetselectUpdateExpencess($id);
    $data['get_Item_table'] = $this->Write_cheques_model->GetselectUpdateItem($id);
    // echo'<pre>'; print_r($data['get_Item_table']);exit();
    // $data['rec']	=	$this->Write_cheques_model->validateRec( $data['get_header'][0]->ID);
    $data['setoff']	=	$this->Write_cheques_model->validatesetoff( $data['get_header'][0]->ID);
    $data['wctopaybill']=$this->Write_cheques_model->checkPayBill($id);
    // $data['serialNo'] = $this->Write_cheques_model->GenarateSerialNo();
    // $data['siteList'] = $this->Write_cheques_model->loadSite();
    $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
    // $data['a_pAccount'] = $this->Write_cheques_model->load_AP_account();
    $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();

    // $data['itemCmbData'] = $this->Write_cheques_model->loadItemCodeCmb();
    $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

    // echo "<pre>"; print_r($data['bankAcc']);exit();
    $data['accountCmbData'] = $this->Write_cheques_model->loadAccountCmb();
    $data['venderList'] = $this->Write_cheques_model->loadVender();
    $data['ven_cusList'] = $this->Write_cheques_model->loadVender_customerList();
    $data['classList'] = $this->Write_cheques_model->loadClass();
    $data['repList'] = $this->Write_cheques_model->loadRep();

    // $data = print_r($data, true);
    // echo '<pre>';
    // echo $data;
    // echo '</pre>';
    // exit();

    $this->load->view('template/header', $data);
    $this->load->view('template/navigation');
    $this->load->view('template/styles');
    $this->load->view('Suppliers/Write_cheques/Write_cheque_update_delete');
    $this->load->view('template/footer');
  }

  public function SelectUpdate_PC($id){

    if ($this->viewper[0]->pettycash == 1) {} else { $this->permissionError(); return false;}
    $data['shiplist'] = $this->Shipment_model->getShipNumForBill();
    $data['currency'] = $this->Customer_list_model->loadCurrency();
    $data['get_header'] = $this->Write_cheques_model->GetselectUpdateHeadder($id);
    $data['get_Expence_table'] = $this->Write_cheques_model->GetselectUpdateExpencess($id);
    $data['get_Item_table'] = $this->Write_cheques_model->GetselectUpdateItem($id);
    // echo'<pre>'; print_r($data['get_Item_table']);exit();

    $data['setoff']	=	$this->Write_cheques_model->validatesetoff( $data['get_header'][0]->ID);

    $data['wctopaybill']=$this->Write_cheques_model->checkPayBill($id);
    //        $data['serialNo'] = $this->Write_cheques_model->GenarateSerialNo();
    // $data['siteList'] = $this->Write_cheques_model->loadSite();
    $data['siteList'] = $this->Purches_requsisition_Model->loadSite();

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
    $this->load->view('template/styles');
    $this->load->view('Suppliers/Write_cheques/Write_cheque_update_delete');
    $this->load->view('template/footer');
  }

  public function DeleteWC($id){
    if ($this->deleteper[0]->writecheques == 1) {} else {
      $this->permissionError();
      return false;
    }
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
  public function postSavePrintDatatoPrintView($tt) {
    if ($this->saveper[0]->writecheques == 1) {

    } else {
      $this->permissionError();
      return false;
    }
    if ($this->validate_form('insert')) {
      if($tt==1){
        $result = $this->Write_cheques_model->insertData();
        $serial_no  =   $this->Write_cheques_model->get_serial_no();
      }

      if($tt==2){
        $result = $this->Write_cheques_model->updateForm();
        $serial_no  =  $this->input->post('serialNo');
      }

      if ($result) {
        if ((int)$this->input->post('c_date')) {
          $pd_date=$this->input->post('chqueDate');
          $PDchk = 1;
        } else {
          $pd_date=$this->input->post('date');
          $PDchk = 0;
        }
        //save header data--------------------------------------------------------
        $data['head']=array(
          'pd_cheque'=> $this->input->post('pd_cheque'),
          'payTo'=>$this->input->post('payTo'),
          'rowCount'=>$this->input->post('rowCount'),
          'txtAccountType'=>$this->input->post('txtAccountType'),
          //----------------
          'SerialNo' => $serial_no,
          'typ' => $this->input->post('typ'),//petty cash or not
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
          'Cheque_Date' => $pd_date,
          // 'Type' => 'Write_Cheque',
          'foriegn_currency' => $this->input->post('currency'),
          //'PD' => $PDchk,

        );
        $amount=(float) str_replace(',', '',$this->input->post('totalamountpaid'));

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
            'rowCount'=> $rows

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
            // redirect(base_url('Bank_con'));
          } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            //                $this->LoadCustomerView();
            //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
            //                $this->index();
            redirect(base_url('Bank_con/Load_AddWriteChques_View'));
          }
        } else {
          $this->session->set_flashdata("error_msg", "Form submission error!.");
          redirect(base_url('Bank_con/Load_AddWriteChques_View'));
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
          $result =true;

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
            redirect(base_url('Bank_con/Load_AddWriteChques_View'));
          }
        } else {
          $this->session->set_flashdata("error_msg", "Form submission error!.");
          redirect(base_url('Bank_con/Load_AddWriteChques_View'));
        }
      }

      /*==============================Fund Transfer control Starts here=================================*/

      public function LoadFundTransferView() {
        if($this->saveper[0]->ftransfer==1){}else{$this->permissionError();return false;}

        $data['list'] = $this->Fund_transfer_model->listCompany();
        // $data['serialNo'] = $this->Fund_transfer_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Fund Transfer");
        $data['bankAcc'] = $this->Fund_transfer_model->loadBankAcc();
        $data['currency'] = $this->Fund_transfer_model->loadCurrency();
        //      echo "<pre>"; print_r($data); exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Fund_Transfer_Add_View');
        $this->load->view('template/footer');
      }

      public function fundSummery($id) {
        $data['list'] = $this->Fund_transfer_model->fundSummery($id);

            //  echo "<pre>"; print_r($data); exit();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Fund_Transfer_Summery_View');
        $this->load->view('template/footer');
      }

      public function submitForm2() {

        $save_close = $this->input->post('save_close');
        $save_print = $this->input->post('save_print');

        $save_close_pc = $this->input->post('save_close_pc');
        $save_new_pc = $this->input->post('save_new_pc');

        $print_view = $this->input->post('print_view');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');

        $print_preview2 = $this->input->post('print_preview');
        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();


        if (!empty($save_close) && $save_close == 'sv_c') {
          if($this->saveper[0]->ftransfer==1){}else{$this->permissionError();return false;}
          $this->SC_insertData2();
        } elseif (!empty($save_new_pc) && $save_new_pc == 'sv_nw') {
          if($this->saveper[0]->pettycash==1){}else{$this->permissionError();return false;}
          $this->SN_insertData();
        } elseif (!empty($save_close_pc) && $save_close_pc == 'sv_c') {
          if($this->saveper[0]->pettycash==1){}else{$this->permissionError();return false;}
          $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
          if($this->saveper[0]->ftransfer==1){}else{$this->permissionError();return false;}
          $this->SN_insertData2();
        } elseif (!empty($update) && $update == 'update') {
          if($this->editper[0]->ftransfer==1){}else{$this->permissionError();return false;}
         // $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
          if($this->deleteper[0]->ftransfer==1){}else{$this->permissionError();return false;}
          $this->removeData();
        }elseif (!empty($save_print) && $save_print == 'save_print') {
          if($this->saveper[0]->ftransfer==1){}else{$this->permissionError();return false;}
          if($this->printper[0]->ftransfer==1){}else{$this->permissionError();return false;}
          $this->print_formft(1);
        }elseif (!empty($print_view) && $print_view == 'print_view') {
          if($this->printper[0]->ftransfer==1){}else{$this->permissionError();return false;}
          $this->print_formft(3);
        }elseif (!empty($print_preview2) && $print_preview2 == 'print_preview'  ) {
          if ($this->saveper[0]->pettycash == 1 && $this->printper[0]->pettycash == 1) {} else {$this->permissionError();return false;}
          $this->print_form(1);
        }
      }


    public function print_formft($type){
      if($this->printper[0]->ftransfer==1){}else{$this->permissionError();return false;}
        $typ	=	$this->input->post("typ");
        if($type==1){
            if ($this->validate_form2('insert')) {
                $result = $this->Fund_transfer_model->insertData();
                if ($result) {
                    $id =   $this->Fund_transfer_model->getSavedAutoIncrement();
                    redirect("Bank_con/printViewFT/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form2('edit')) {
              //  $result = $this->Fund_transfer_model->updateForm();
                if ($result) {
                    $id =   $this->Fund_transfer_model->getSavedAutoIncrement();
                    redirect("Bank_con/printViewFT/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form2('edit')) {
                $id =   $this->Fund_transfer_model->getSavedAutoIncrement();
                redirect("Bank_con/printViewFT/".$id);
            }
        }

    }

    public function printViewFT($id){
        if($this->printper[0]->ftransfer==1){}else{$this->permissionError();return false;}
        $data['header'] = $this->Fund_transfer_model->fundSummery($id);
        $data['title']      =   "Fund Transfer Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/ft_print');
        $this->load->view('PrintFormats/footer');
    }
      public function balanceFrom() {
        $this->Fund_transfer_model->balanceFrom();
      }

      public function saveAddCurrencyPopup() {
        $this->Fund_transfer_model->saveAddCurrencyPopup();
      }

      public function SC_insertData2() {
        if($this->saveper[0]->ftransfer==1){}else{$this->permissionError();return false;}
        if ($this->validate_form2('insert')) {

          $result = $this->Fund_transfer_model->insertData();

          if ($result) {
            //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            $this->index();
          } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            //                $this->LoadCustomerView();
            redirect(base_url('Fund_Transfer_Controll/LoadFundTransferView'));
          }
        } else {
          $this->session->set_flashdata("error_msg", "Form submission error!.");
          //            $this->LoadCustomerView();
          redirect(base_url('Fund_Transfer_Controll/LoadFundTransferView'));
        }
      }

      public function SN_insertData2() {
        if($this->saveper[0]->ftransfer==1){}else{$this->permissionError();return false;}
        if ($this->validate_form2('insert')) {
          $result = $this->Fund_transfer_model->insertData();

          if ($result) {
            //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            $this->LoadFundTransferView();
          } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            //                $this->LoadCustomerView();
            redirect(base_url('Fund_Transfer_Controll/LoadFundTransferView'));
          }
        } else {
          $this->session->set_flashdata("error_msg", "Form submission error!.");
          //            $this->LoadCustomerView();
          redirect(base_url('Fund_Transfer_Controll/LoadFundTransferView'));
        }
      }



      //    public function updateData() {
      //        $cusID = $this->input->post('comID');
      //       // echo $cusID; exit('sdgfsdfgsdf');
      //        if ($this->validate_form('edit')) {
      //
      //            $result = $this->Fund_transfer_model->updateData($cusID);
      //
      //            if ($result) {
      //                $this->session->set_flashdata("success_msg", "Update successfully!.");
      //                $this->index();
      //            } else {
      //                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
      //                $this->selectUpdate($cusID);
      //            }
      //        } else {
      //            $this->session->set_flashdata("error_msg", "Form submission error!.");
      //            $this->selectUpdate($cusID);
      ////            redirect(base_url('Mycompany_Controll/selectUpdate($cusID")'));
      //        }
      //    }


      //    public function selectUpdate($id) {
      //        $this->load->model('Fund_transfer_model');
      //        $data['currency'] = $this->Fund_transfer_model->loadCurrency();
      //       // $data['terms'] = $this->Mycompany_Model->loadTerms();
      //        //$data['ref'] = $this->Mycompany_Model->loadRef();
      //        $data['company'] = $this->Fund_transfer_model->GetselectUpdate($id);
      //
      //
      ////      echo "<pre>"; print_r($data);  exit();
      //
      //        $this->load->view('template/header', $data);
      //        $this->load->view('template/navigation');
      //        $this->load->view('Mycompany_Update_View');
      //        $this->load->view('template/footer');
      //    }
      //


      function validate_form2($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' || $status == 'edit') {
          // exit('sdf');
          $this->form_validation->set_rules('date_md_txt', 'Date', 'required|trim');
          $this->form_validation->set_rules('number_md_txt', 'Number', 'required|trim');
          $this->form_validation->set_rules('amount_md_txt', 'Amount', 'required|trim');
          $this->form_validation->set_rules('currency_md_txt', 'Currency', 'required|trim');
        }

        $amount1 = $this->input->post('amount_md_txt');
        $amount = (float)str_replace(',', '', $amount1);
        $amountValid = 'true';
        if($amount=='' || $amount==0){
          $amountValid = 'false';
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

        if($this->form_validation->run() && $amountValid=='true'){
          return true;
        }else{
          return false;
        }

      }

      /*============================================Deposits Controll Starts here===========================================*/

      public function loadAdd_Deposit_view() {

        if($this->saveper[0]->deposits==1){}else{$this->permissionError();return false;}
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
        $data['serialNo'] = $this->Deposits_model->GenarateSerialNo();
        $data['accountCmbData'] = $this->journal_model->loadAccounts();
        //        echo '<pre>';        print_r($data['accountCmbData']); exit();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['repList'] = $this->Bill_model->loadRep();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        $data['to'] = $this->to;

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Bank/Deposits_Add');
        $this->load->view('template/footer');
      }

      public function getCurrencyRate() {
        $this->journal_model->getCurrencyRate();
      }

      public function selectUpdate3($num) {

        if($this->viewper[0]->deposits==1){}else{$this->permissionError();return false;}
        $data['jour1'] = $this->Deposits_model->selectDepositeUpdate_1($num);
        $data['jour2'] = $this->Deposits_model->selectDepositeUpdate_2($num);
        $data['bankAcc'] = $this->Write_cheques_model->loadBankAcc();
        $data['customers'] = $this->journal_model->loadCustomerOnly();
        $data['vendors'] = $this->journal_model->loadVendorOnly();
        //         echo '<pre>';        print_r($data['customers']); exit();

        $data['paid']   =   $this->Deposits_model->get_paid($data['jour1'][0]->serialNo);
        $data['ven_cusList'] = $this->Bill_model->loadVender_customerList();
        //        $data['serialNo'] = $this->journal_model->GenarateSerialNo();
        $data['accountCmbData'] = $this->journal_model->loadAccounts();
        //        echo '<pre>';        print_r($data['ven_cusList']); exit();
        $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
        $data['repList'] = $this->Bill_model->loadRep();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['currency'] = $this->Customer_List_Model->loadCurrency();
        //        $data['to'] = $this->to;
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Bank/Deposits_Update');
        $this->load->view('template/footer');
      }

      public function submitForm3() {
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $save_print = $this->input->post('save_print');
        $update_print = $this->input->post('update_print');
        $print_preview = $this->input->post('print_preview');

        if (!empty($save_close) && $save_close == 'sv_c') {
          if($this->saveper[0]->deposits==1){}else{$this->permissionError();return false;}
          $this->SC_insertData3();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
          if($this->saveper[0]->deposits==1){}else{$this->permissionError();return false;}
          $this->SN_insertData3();
        } elseif (!empty($update) && $update == 'update') {
          if($this->editper[0]->deposits==1){}else{$this->permissionError();return false;}
          $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
          if($this->deleteper[0]->deposits==1){}else{$this->permissionError();return false;}
          $this->removeData();
        }elseif (!empty ($save_print) && $save_print=='save_print') {
          if($this->saveper[0]->deposits==1 && $this->printper[0]->deposits==1){}else{$this->permissionError();return false;}
            $this->print_form3(1);
        }elseif (!empty ($update_print) && $update_print=='update_print') {
          if($this->editper[0]->deposits==1 && $this->printper[0]->deposits==1){}else{$this->permissionError();return false;}
         $this->print_form3(2);
        }elseif (!empty ($print_preview) && $print_preview=='print_preview') {
          if($this->printper[0]->deposits==1){}else{$this->permissionError();return false;}
         $this->print_form3(3);
        }
      }


    public function print_form3($type){
        $typ	=	$this->input->post("typ");
        if($type==1){
            if ($this->validate_form3('insert')) {
                $result = $this->Deposits_model->insertData();
                if ($result) {
                    $id =   $this->Deposits_model->getSavedAutoIncrement();
                    redirect("Bank_con/printView3/".$id."?typ=".$typ);
                }
            }
        }
        if($type==2){
            if ($this->validate_form3('edit')) {
                $result = $this->Deposits_model->updateData();
                if ($result) {
                    $id =   $this->Deposits_model->getSavedAutoIncrement();
                    redirect("Bank_con/printView3/".$id."?typ=".$typ);
                }
            }
        }
        if($type==3){
            if ($this->validate_form3('edit')) {
                $id =   $this->Deposits_model->getSavedAutoIncrement();
                redirect("Bank_con/printView3/".$id."?typ=".$typ);
            }
        }

    }


    public function printView3($id){
        if($this->printper[0]->deposits==1){}else{$this->permissionError();return false;}
        $data['header'] = $this->Deposits_model->selectDepositeUpdate_1($id);
        $data['grid'] = $this->Deposits_model->selectDepositeUpdate_2($id);
        // $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        //    $data['loading_data'] = $this->Write_cheques_model->get_loading_data($data['header'][0]->SerialNo);


        $amount=(float) str_replace(',', '',$data['header'][0]->total);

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

        $data['title']      =   "Deposit Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/deposit_print');
        $this->load->view('PrintFormats/footer');
    }


      public function   depostiPrint() {

        $data['save1']=array(
          'serialno'=>$this->input->post('serialno'),
          'depositTo'=>$this->input->post('depositTo'),
          'deposit_total'=>$this->input->post('deposit_total'),
          'memo_hed'=>$this->input->post('memo_hed'),
          'rowCount'=>$this->input->post('rowCount'),
          'date'=>$this->input->post('date'),

        );
        $amount=(float) str_replace(',', '',$this->input->post('deposit_total'));


        $decimals = explode(".",$amount);
        $first_row  =   "";
        $second_row =   "";

        if(isset($decimals[0])){
          $first_row  =   $this->convert_number_to_words($decimals[0]). " rupees";
        }

        if(isset($decimals[1])){
          $decimals[1] =   STR_PAD($decimals[1],2,0,STR_PAD_RIGHT);
          $second_row  =   $this->convert_number_to_words($decimals[1]). " cents";
        }

        $data['number']= $first_row." ".$second_row." only";

        $rows = $this->input->post('rowCount');
        for ($i = 0; $i < $rows; $i++) {
          $data['table'][$i]=array(
            'account'=> $this->input->post('account_se' . $i),
            'name'=>$this->input->post('name_se'.$i),
            'amount'=>$this->input->post('amount_txt' . $i),
            'checkNo_txt' => $this->input->post('checkNo_txt' . $i),
            'payMethod_se' => $this->input->post('payMethod_se' . $i),
          );

        }
        //                print_r($data);
        //                exit();

        $data['header'] = $this->Write_cheques_model->getHeaderData();

        $this->load->view("Bank/deposit_Print", $data);



      }

      public function updateData() {
        if($this->editper[0]->deposits==1){}else{$this->permissionError();return false;}
        $jou_no = $this->input->post('serialno');
        if ($this->validate_form3('edit')) {

          $result = $this->Deposits_model->updateData();
          if ($result) {

            $this->session->set_flashdata("success_msg", "Update successfully!.");
            redirect(base_url('Bank_con'));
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

      public function DeleteDeposit($id){
        if($this->deleteper[0]->deposits==1){}else{$this->permissionError();return false;}

        $result =   $this->Deposits_model->deleteData($id);

        if ($result) {
          $this->session->set_flashdata("success_msg", "Delete successfully!.");
          redirect(base_url('Bank_con'));
        } else {
          $this->session->set_flashdata("error_msg", "Unable to Delete. Please try again.");
          redirect(base_url('Bank_con'));
        }
      }

      public function SC_insertData3() {
        if($this->saveper[0]->deposits==1){}else{$this->permissionError();return false;}
        if ($this->validate_form3('insert')) {
          $result = $this->Deposits_model->insertData();

          if ($result) {

            $this->session->set_flashdata("success_msg", "Submitted successfully!.");

            redirect(base_url('Bank_con'));
          } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

            redirect(base_url('Bank_con/loadAdd_Deposit_view'));
          }
        } else {
          $this->session->set_flashdata("error_msg", "Form submission error!.");

          redirect(base_url('Bank_con/loadAdd_Deposit_view'));
        }
      }

      public function SN_insertData3() {
        if($this->saveper[0]->deposits==1){}else{$this->permissionError();return false;}
        if ($this->validate_form3('insert')) {
          $result = $this->Deposits_model->insertData();

          if ($result) {

            $this->session->set_flashdata("success_msg", "Submitted successfully!.");

            redirect(base_url('Bank_con/loadAdd_Deposit_view'));
          } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

            redirect(base_url('Bank_con/loadAdd_Deposit_view'));
          }
        } else {
          $this->session->set_flashdata("error_msg", "Form submission error!.");

          redirect(base_url('Bank_con/loadAdd_Deposit_view'));
        }
      }

      function validate_form3($status) {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert' || $status == 'edit') {
          $this->form_validation->set_rules('serialno', 'serialno', 'required|trim');
        }

        return $this->form_validation->run();

      }
      public function get_selected__bank_values(){

        $this->Shipment_model->get_selected__bank_values();
      }


    public function printView($id){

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
    public function get_bank_list_ajax(){
      $res    =   $this->Bank_center_model->get_bank_list_ajax();

      $data_ar    =   array();

      $output = array(
          "sEcho" => intval($_GET['sEcho']),
          "iTotalRecords" => $res[0],
          "iTotalDisplayRecords" => $res[0],
          "aaData" => array()
      );

      $i  =   0;
      foreach($res[1] as $row){
          $output["aaData"][]   =   array(
              "0"=> $row->accountName.'<input type="hidden" class="bank_id_sq" value="'.$i.'"/><input type="hidden" name="bank_name'.$i.'" id="bank_name'.$i.'" value="'.$row->accountName.'">',
              // "1"=> 0,
              "1"=> $row->userDifineNo."<span type='hidden' id='bank_num".$i."'>".$row->userDifineNo."</span>",
              "2"=> $row->accountName."<span type='hidden' id='branch".$i."' >".$row->accountName."</span>",
              "3"=> $row->currency."<span type='hidden' id='currancy".$i."' >".$row->currency."</span>",
              "4"=> $row->Description."<span type='hidden' id='description".$i."' >".$row->Description."</span>",
              "5"=> $row->accountNum."<span type='hidden' id='acc_num".$i."'>".$row->accountNum."</span>",
              "6"=> $row->wc_type."<span type='hidden' id='wc_type".$i."' >".$row->wc_type."</span>",
              "7"=> $row->bookName."<spanspan type='hidden' id='cheque_book".$i."' >".$row->bookName."</span>",
              "8"=> $row->number."<span type='hidden' id='bank_id".$i."' >".$row->number."</span>",
          );
          $i++;
      }
      echo json_encode( $output );
  }

  public function loadAll_WC() {

    $result = $this->Bank_center_model->loadAll_WC();

    if ($result != null) {

        echo json_encode($result);
    } else {

        echo 'NV';
    }
}

public function loadAll_Petty() {

    $result = $this->Bank_center_model->loadAll_Petty();

    if ($result != null) {

        echo json_encode($result);
    } else {

        echo 'NV';
    }
}

public function loadAll_FundTransfer() {

  $result = $this->Bank_center_model->loadAll_FundTransfer();

  if ($result != null) {

      echo json_encode($result);
  } else {

      echo 'NV';
  }
}

public function get_subname2()
{
  $result = $this->Bank_center_model->get_subname2();

    if ($result != null) {

      echo json_encode($result);

    } else {

        echo 'NV';
    }

}

public function loadAll_deposit()
{
  $result = $this->Bank_center_model->loadAll_deposit();

  if ($result != null) {

      echo json_encode($result);
  } else {

      echo 'NV';
  }
}




    }
