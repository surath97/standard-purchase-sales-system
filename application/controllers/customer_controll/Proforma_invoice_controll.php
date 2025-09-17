<?php

//exit('SDFSD');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
defined('BASEPATH') OR exit('No direct script access allowed!');

class Proforma_invoice_controll extends MY_Controller {

    public $to;

    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model/Proforma_invoice_model');
        $this->load->model('Invoice_model');
        $this->load->model('Form_serial_model');
        $this->load->model('Customer_list_model');
        $this->to = date('Y-m-d');
    }

    public function index() {
        if ($this->saveper[0]->proformainvoice == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $this->load->model('User_Permission_model');
//         $data['unitList'] = $this->Invoice_model->loadUnitList2();  
//        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();  
//        $data['to1']=  $this->to;
////        echo $this->to;        exit();
//        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();  
//        $userName = $_SESSION['session_user_data']['userName'];
//        $formName = 'invoice';
//        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
//        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
//        
////        echo '<pre>'; print_r($data);exit();
//        $data['serialNo'] = $this->Proforma_invoice_model->GenarateSerialNo();
//        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
//        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
//        $data['shipVia'] = $this->Invoice_model->loadShipVia();
//        $data['terms'] = $this->Invoice_model->loadTerms();
//        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
//        $data['byer'] = $this->Invoice_model->loadByer();
////        echo '<pre>'; print_r($data);exit();
//        $data['customerList'] = $this->Invoice_model->loadCustomer();
//        $data['jobNo'] = $this->Invoice_model->loadJobNo();
//        $data['siteList'] = $this->Invoice_model->loadSite();
//        $data['classList'] = $this->Invoice_model->loadClass();
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('User_Permission_model');
        //$data['currency'] = $this->Customer_List_Model->loadCurrency();
        
        // $data['itemCmbData'] = ''; //$this->Invoice_model->loadItemCodeCmb();
        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }

        $data['to'] = $this->to;
//        echo $this->to;        exit('sdfsd');
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
//        echo '<pre>'; print_r($data);exit();
//        $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();

        $this->load->model('Preference_model');
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("prinvoice");

//        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['siteList'] = $this->Invoice_model->loadSite();
//echo "1";
        
        //$data['serialNo'] = $this->Proforma_invoice_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Performa Invoice");
        
        
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/profoma_invoice/proforma_invoice_Add');
        $this->load->view('template/footer');
    }

    public function submitForm() {
        $submit = $this->input->post('submit');
        $submit2 = $this->input->post('submit2');
        $update = $this->input->post('update');
//        $remove = $this->input->post('remove');


        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $print_preview = $this->input->post('print_preview');
        $update_print = $this->input->post('update_print');
        if (!empty($submit) && $submit == 'submit') {
            if ($this->saveper[0]->proformainvoice == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->insertData();
        } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->proformainvoice == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
//            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->proformainvoice == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->removeData();
        } elseif (!empty($print_preview) && $print_preview == 'print_preview') {
//     exit();
           // $this->postSavePrintDataToPrintView();
            //exit('jghj');
            if ($this->saveper[0]->proformainvoice == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->proformainvoice == 1) {

            } else {
                $this->permissionError();
                return false;
            }
            $this->print_form(1);
        } elseif (!empty($update_print) && $update_print == 'update_print') {
            //   exit('jghj');
            ///$this->postUpdatePrintDataToPrintView();
            //exit('jghj');
            if ($this->saveper[0]->proformainvoice == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->proformainvoice == 1) {

            } else {
                $this->permissionError();
                return false;
            }

            $this->print_form(2);
        } elseif (!empty($print) && $print == 'print') {
            if ($this->printper[0]->proformainvoice == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->printDetails();
        } else if (!empty($submit2) && $submit2 == 'submit2') {
            if ($this->saveper[0]->proformainvoice == 1) {
                
            } else {
                $this->permissionError();
                return false;
            }
            $this->insertData2();
        }
    }


    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Proforma_invoice_model->insertData();
                if ($result) {
                    $id =   $this->Proforma_invoice_model->getSavedAutoIncrement();
                    redirect("customer_controll/proforma_invoice_controll/printView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Proforma_invoice_model->updateData();
                if ($result) {
                    $id =   $this->Proforma_invoice_model->getSavedAutoIncrement();
                    redirect("customer_controll/proforma_invoice_controll/printView/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Proforma_invoice_model->getSavedAutoIncrement();
                redirect("customer_controll/proforma_invoice_controll/printView/".$id);
            }
        }

    }

    public function insertData() {
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->saveper[0]->proformainvoice == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        echo "ADAD";
        if ($this->validate_form('insert')) {

            $result = $this->Proforma_invoice_model->insertData();
            // echo $result();exit();

            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    public function insertData2() {

        if ($this->saveper[0]->proformainvoice == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        echo "ADAD";
        if ($this->validate_form('insert')) {

            $result = $this->Proforma_invoice_model->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('customer_controll/Proforma_invoice_controll'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    function validate_form($status) {
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
//        echo $this->form_validation->run();
//        exit();
        return $this->form_validation->run();
//        exit();
    }

    // BY NUSHKY



    public function Delete($id) {
        $del = $this->Proforma_invoice_model->isTransferdToInvoice($id);
        if (count($del) < 1) {
            if ($this->deleteper[0]->proformainvoice == 1) {
                $result = $this->Proforma_invoice_model->deleteData($id);
                $this->session->set_flashdata("success_msg", "Deleted successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                $this->permissionError();
            }
        }else{
            $this->session->set_flashdata("error_msg", "Unable to Delete. PI transferd to Invoice.");
            redirect(base_url('customer_controll/proforma_invoice_controll/selectUpdate/'.$id));
        }
    }

    public function selectUpdate($id) {
        if ($this->viewper[0]->proformainvoice == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Preference_model');
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("prinvoice");
        $data['get_invoice1_header'] = $this->Proforma_invoice_model->GetselectUpdateSave1($id);
        $data['get_invoice2_mid'] = $this->Proforma_invoice_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Proforma_invoice_model->GetselectUpdateSave3($id);
        $data['get_invoice4_footer'] = $this->Proforma_invoice_model->GetselectUpdateSave4($id);
        $data['serialNo'] = $this->Proforma_invoice_model->GenarateSerialNo();
        $data['del'] = $this->Proforma_invoice_model->isTransferdToInvoice($id);
        $data['App'] = $this->Proforma_invoice_model->getProformaInvoiceList2($id);

        $this->load->model('User_Permission_model');
        //$data['currency'] = $this->Customer_List_Model->loadCurrency();
        //$data['itemCmbData'] = ''; //$this->Invoice_model->loadAllItemCodeCmb();

        // $data['itemCmbData'] = $this->Invoice_model->loadAllItemCodeCmb();
        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }
        
        $data['to'] = $this->to;
        //        echo $this->to;        exit('sdfsd');
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        //        echo '<pre>'; print_r($data);exit();
        //        $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        //        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadAllCustomer();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Purches_requsisition_Model->loadClass();
        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/profoma_invoice/proforma_invoice_Update');
        $this->load->view('template/footer');
    }

    public function updateData() {
        if ($this->editper[0]->proformainvoice == 1) {
            
        } else {
            $this->permissionError();
            return false;
        }
        $id = $this->input->post('id');
//          echo '<pre>';          print_r($_POST); exit('SDF');
        if ($this->validate_form('edit')) {

            $result = $this->Proforma_invoice_model->updateData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($id);
        }
    }

    function getPrfomaInvList() {
        $datas["result"] = $this->Proforma_invoice_model->getPrfomaInvList();
//        print_r($datas);
        $datas['show'] = "list";
//        $this->load->view("Prfoma_inv_for_invoice",$datas);
        $this->load->view("Prfoma_inv_for_invoice");
//        echo '<pre>';
    }

    //-----------------------------------------------------------
    //-----------------------------------------
    public function postSavePrintDataToPrintView() {


        if ($this->validate_form('insert')) {
            //$result = $this->Invoice_model->insertData();
           // $result = true;
//           echo '<pre>';echo $result;exit();
             $result = $this->Proforma_invoice_model->insertData();
            $serial =   $this->Proforma_invoice_model->get_serial_no();
            if ($result) {

//                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                // $this->session->set_flashdata("success_msg", "Submitted successfully!.");


                $state = $this->input->post('status');
                $close = $this->input->post('Close');
                if ($state = '' || 'Add New') {
                    $status = '';
                } else {
                    $status = $this->input->post('status');
                }
                if (isset($close) == 'chk') {
                    $closed = 1;
                } else {
                    $closed = 0;
                }
                $data['res1'] = array(
                    'serialNo' => $serial,
                    'cusName' => $this->input->post('venName'),
                    'Address' => $this->input->post('address'),
                    'date' => $this->input->post('date'),
                    'status' => $status,
                    'close' => $close,
                    'username' => $_SESSION['session_user_data']['userName'],
                    'datetime' => date('Y-m-d'),
                    'crate' => $this->input->post('rate'),
                    'memo' => $this->input->post('memo'),
                    'up_date' => date("Y-m-d h:i:s"),
                    'class' => $this->input->post('class'),
                    'cancellingStatus' => $closed,);




                $AccountName = $this->input->post('cmbAccount');
                $frmName = '';
                $format = $this->input->post('format');
                if ($format == 'estimate') {
                    $frmName = 'estimate';
                } elseif ($format == 'profoma_invoice') {
                    $frmName = 'Profoma Invoice';
                } elseif ($format == 'Invoice') {
                    $frmName = 'Invoice';
                } elseif ($format == 'cash_invoice') {
                    $frmName = 'Cash Invoice';
                    $AccountName = $this->input->post('dipositTo');
                } elseif ($format == 'svat_invoice') {
                    $frmName = 'Svat Invoice';
                } elseif ($format == 'sales_return') {
                    $frmName = 'Sales Return';
                } elseif ($format == 'job_order') {
                    $frmName = 'Job order';
                } else {
                    $frmName = 'Dispatch Note';
                }

                $dueDT = $this->input->post('duedate');
                $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
                $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
                $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
                $data['res2'] = array(
                    'dueDT' => $dueDate,
                    'expectedDate' => $expectedDate,
                    //'id' => $this->lastInsertID_,
                    'serialNo' => $this->input->post('serialno'),
                    'cmbAccount' => $this->input->post('cmbAccount'),
                    'attent' => $this->input->post('attent'),
                    'deliver_to' => $this->input->post('deliverTo'),
                    'job_order_no' => $this->input->post('jobOrderNo'),
                    'FOB' => $this->input->post('fob'),
                    'order_by' => $this->input->post('orderBy'),
                    'checked_by' => $this->input->post('chackedBy'),
                    'buyer' => $this->input->post('byer'),
                    'terms' => $this->input->post('terms'),
                    'job_no' => $this->input->post('jobNo'),
                    'ship_via' => $this->input->post('shipVia'),
                    'po_no' => $this->input->post('pono'),
                    'other1' => $this->input->post('other1'),
                    'other2' => $this->input->post('other2'),
                    'other3' => $this->input->post('other3'),
                    'carancy' => $this->input->post('currency'),
                    'rate' => (float) str_replace(',', '', $this->input->post('rate')),
                    'del_destination' => $this->input->post('deliverDestination'),
                );



                //  $count=$this->input->post('itemCode_se' . $i);
                $numRow = $this->input->post('rowCount');
//                exit($numRow );
                for ($i = 0; $i <= ($numRow); $i++) {
                    $count = $this->input->post('itemCode_se' . $i);
                    if ($this->input->post('itemCode_se' . $i) != '') {

                        $data['res3'][$i] = array(
                            '0_item_code' => $this->input->post('itemCode_se' . $i),
                            '1_des' => $this->input->post('desc_td' . $i),
                            '2_qty' => $this->input->post('qty_txt' . $i),
                            '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                            '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                            '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                            '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),
                            '13_class' => $this->input->post('class_se' . $i),
//                '14_tot_amo'
                            '15_unit' => $this->input->post('unit_se' . $i),
                            '16_site' => $this->input->post('site_se' . $i),
                            //'item' => $item,
//                'pass_po_no'
                            'type' => $this->input->post('itm_type_txt' . $i),
                            //  'item' => $item,
//                'pass_po_no'
                            'type' => $this->input->post('itm_type_txt' . $i),
                        );
                    } else {
                        continue;
                    }
                }

                    $tot = str_replace(',', '', $this->input->post('totAmount'));
                    $sub = str_replace(',', '', $this->input->post('subTot'));

                    $nbt = $sub - $tot;
                    $fultot = str_replace(',', '', $this->input->post('txtTot'));
                    $vat = $fultot - $sub;

                    $data['res4'] = array(
                        //'id' => $this->lastInsertID_,
                        'txtTot' => (float) str_replace(',', '', $this->input->post('txtTot')),
                        'serialNo' => $this->input->post('serialno'),
                        'qty' => $this->input->post('qty'),
                        'amount' => (float) str_replace(',', '', $this->input->post('amount')),
                        'discount' => (float) str_replace(',', '', $this->input->post('discount')),
                        'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
                        'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
                        'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
                        'cmb1' => $this->input->post('vat'),
                        'cmb2' => $this->input->post('nbt'),
                        'totalAmount1' => (float) str_replace(',', '', $nbt),
                        'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
                        'totalAmount3' => (float) str_replace(',', '', $vat),
                        'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
                        'footer_cmb' => $this->input->post('site'),
                        'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
                            //--------------------
                    );
                


//                
//        $tp = $this->input->post('venName');
//        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);
                $data['header'] = $this->Proforma_invoice_model->getHeaderData();


                $this->load->view("Customer/profoma_invoice/Proforma_invoice_print_update", $data);
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                redirect(base_url('Customer_center_con'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddInvoicetView();
        }
    }

    //-------------------------------------------------------------------
    public function postUpdatePrintDataToPrintView() {
        // exit('hfgh');
        // exit('zxczxxxxxxxxxxxxxxx');
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        if ($state = '' || 'Add New') {
            $status = '';
        } else {
            $status = $this->input->post('status');
        }
        if (isset($close) == 'chk') {
            $closed = 1;
        } else {
            $closed = 0;
        }
        if ($this->validate_form('edit')) {
            $res = $this->Proforma_invoice_model->getProformaInvoiceList2($this->input->post('id'));
            if (count($res) < 1) {
                $result = $this->Proforma_invoice_model->updateData();
            }
        }
        $data['res1'] = array(
            'id' => $this->input->post('id'),
            'duedate' => $this->input->post('duedate'),
            'expectdate' => $this->input->post('expectdate'),
            'state' => $this->input->post('status'),
            'close' => $this->input->post('close'),
            //$this->input->post('Close'),
            'serialNo' => $this->input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'status' => $status,
            'close' => $close,
            'username' => $_SESSION['session_user_data']['userName'],
            'datetime' => date('Y-m-d'),
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_date' => date("Y-m-d h:i:s"),
            'class' => $this->input->post('class'),
            'cancellingStatus' => $closed,);





        $AccountName = $this->input->post('cmbAccount');
        $frmName = '';
        $format = $this->input->post('format');
        if ($format == 'estimate') {
            $frmName = 'estimate';
        } elseif ($format == 'profoma_invoice') {
            $frmName = 'Profoma Invoice';
        } elseif ($format == 'Invoice') {
            $frmName = 'Invoice';
        } elseif ($format == 'cash_invoice') {
            $frmName = 'Cash Invoice';
            $AccountName = $this->input->post('dipositTo');
        } elseif ($format == 'svat_invoice') {
            $frmName = 'Svat Invoice';
        } elseif ($format == 'sales_return') {
            $frmName = 'Sales Return';
        } elseif ($format == 'job_order') {
            $frmName = 'Job order';
        } else {
            $frmName = 'Dispatch Note';
        }

        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        $data['res2'] = array(
            'dueDT' => $dueDate,
            'expectedDate' => $expectedDate,
            //'id' => $this->lastInsertID_,
            'cmbAccount' => $this->input->post('cmbAccount'),
            'serialNo' => $this->input->post('serialno'),
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'rowCount' => $this->input->post('rowCount'),
        );



        //  $count=$this->input->post('itemCode_se' . $i);
        $numRow = $this->input->post('rowCount');
        //exit($numRow );
        //$data['rowCount']=>$this->input->post('rowCount');
        for ($i = 0; $i <= ($numRow); $i++) {
            $count = $this->input->post('itemCode_se' . $i);
//            if ($this->input->post('itemCode_se' . $i) != '') {
            $data['res3'][$i] = array(
                'up' => $this->input->post('up' . $i),
                '0_item_code' => $this->input->post('itemCode_se' . $i),
                '1_des' => $this->input->post('desc_td' . $i),
                '2_qty' => (int) $this->input->post('qty_txt' . $i),
                '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)),
                '13_class' => $this->input->post('class_se' . $i),
//                '14_tot_amo'
                '15_unit' => $this->input->post('unit_se' . $i),
                '16_site' => $this->input->post('site_se' . $i),
                //'item' => $item,
//                'pass_po_no'
                'type' => $this->input->post('itm_type_txt' . $i),
                //  'item' => $item,
//                'pass_po_no'
                'type' => $this->input->post('itm_type_txt' . $i),
            );
//            } 
//            else {
//                continue;
//            }
            $tot = str_replace(',', '', $this->input->post('totAmount'));
            $sub = str_replace(',', '', $this->input->post('subTot'));

            $nbt = $sub - $tot;
            $fultot = str_replace(',', '', $this->input->post('txtTot'));
            $vat = $fultot - $sub;

            $data['res4'] = array(
                //'id' => $this->lastInsertID_,
                'txtTot' => (float) str_replace(',', '', $this->input->post('txtTot')),
                'serialNo' => $this->input->post('serialno'),
                'qty' => (int) $this->input->post('qty'),
                'amount' => (float) str_replace(',', '', $this->input->post('amount')),
                'discount' => (float) str_replace(',', '', $this->input->post('discount')),
                'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
                'taxAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
                'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
                'cmb1' => $this->input->post('vat'),
                'cmb2' => $this->input->post('nbt'),
                'totalAmount1' => (float) str_replace(',', '', $nbt),
                'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
                'totalAmount3' => (float) str_replace(',', '', $vat),
                'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
                'footer_cmb' => $this->input->post('site'),
                'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
                    //----------------------
//             'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
//            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
//            'footer_cmb' => $this->input->post('site'),
                    //----------------
            );
        }

//              echo '<pre>'; 
//                print_r($data);
//                exit('ddrt');
//         $tp = $this->input->post('venName');
//        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);
        $data['header'] = $this->Proforma_invoice_model->getHeaderData();

        //------------------------------------------------get telephone no-------------
//        $tp = $this->input->post('venName');
//        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);

        $this->load->view('Customer/profoma_invoice/Proforma_invoice_print_update', $data);
    }

    public function getProforma_invoice_Rows() {
        $this->load->model('Preference_model');
        $arrSerialNo = $this->input->post("arrSerialNo");// this is used for multiload function
        $id = array($this->input->post("id"));


        $get_Pinvoice1_Data = $this->Proforma_invoice_model->getProforma_invoice1($id);
        $get_Pinvoice3_Data = $this->Proforma_invoice_model->getProforma_invoice3($id);
        $dataTbl3 = array();
        foreach ($get_Pinvoice3_Data as $data){
            foreach ($data as $data1){
                 array_push($dataTbl3,$data1);
            }
        }
        $data['perfomaInvoice3']=$dataTbl3;
        
        $get_Pinvoice4_Data= $this->Proforma_invoice_model->getProforma_invoice4($id);
        
        $dataTbl4 = array();
        foreach ($get_Pinvoice4_Data as $data4){
            foreach ($data4 as $dat){
                 array_push($dataTbl4,$dat);
            }
        }
        $data['perfomaInvoice1']= $get_Pinvoice1_Data;
        $data['perfomaInvoice4']= $dataTbl4;

//        $data['get_invoice1_header'] = $this->Proforma_invoice_model->GetselectUpdateSave1($this->input->post("id"));
//        $data['get_invoice2_mid'] = $this->Proforma_invoice_model->GetselectUpdateSave2($this->input->post("id"));
//        $data['get_invoice3_table'] = $this->Proforma_invoice_model->GetselectUpdateSave3($this->input->post("id"));
//        $data['get_invoice4_footer'] = $this->Proforma_invoice_model->GetselectUpdateSave4($this->input->post("id"));

        $data['home_curancy'] =$this->Proforma_invoice_model->getHome_curancy();// $this->db->query("SELECT curanSymble,rate FROM curancyedit WHERE homecurancy='yes' ")->result();
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("invoice");
        if ($this->saveper[0]->invoice == 1) { } else {  $this->permissionError();  return false; }
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $data['to'] = $this->to;
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
//        $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Invoice");
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        
        $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();

//        $data['show']   =   "header";
//        $this->load->view("Customer/JobTicket/pi_to_invoice",$data);

        $data['show']   =   "perfomaInv3";
        $this->load->view("Customer/JobTicket/pi_to_invoice",$data);
    }
    
        public function load_ProformaInvoiceList(){
        $user   =   $this->input->post("user");
//        echo "A";
//        $this->db->where("cusName",$user);
        $datas["result"] =   $this->Proforma_invoice_model->getProformaInvoiceList($user);
        
        $datas['show']   =   "list";
        $this->load->view("performaInv_list_for_cash",$datas);
        
    }

    function getJobOrderRows(){
        $id   =   $this->input->post("id");

         $this->load->model('Purches_requsisition_Model');
        $this->load->model('Preference_model');
        $this->load->model('User_Permission_model');
        $this->load->model('Form_serial_model');
         $datas['cusHList'] = $this->Preference_model->getPrefHeaderForm("prinvoice");
        $datas['get_invoice1_header'] = $this->Proforma_invoice_model->GetselectUpdateSave1($id);
        $datas['get_Save1'] = $this->Proforma_invoice_model->GetselectUpdateSave1($id);
        $datas['get_invoice2_mid'] = $this->Proforma_invoice_model->GetselectUpdateSave2($id);
        $datas['get_Save2'] = $this->Proforma_invoice_model->GetselectUpdateSave2($id);
        $datas['get_invoice3_table'] = $this->Proforma_invoice_model->GetselectUpdateSave3($id);
        $datas['get_invoice4_footer'] = $this->Proforma_invoice_model->GetselectUpdateSave4($id);
        $datas['get_invoice3_table'] = $this->Proforma_invoice_model->getJobOrder2($id);
  //   $datas['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Cinvoice");
   //  $datas['serialNo'] = $this->Proforma_invoice_model->GenarateSerialNo();
        $datas['del'] = $this->Proforma_invoice_model->isTransferdToInvoice($id);
 $this->load->model('Write_cheques_model');
        $datas['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
      
        //$data['currency'] = $this->Customer_List_Model->loadCurrency();
        $datas['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $datas['to'] = $this->to;
//        echo $this->to;        exit('sdfsd');
        $datas['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
      
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
         $datas['cusHList']=$this->Preference_model->getPrefHeaderForm("cinvoice");
        $datas['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $datas['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        
        //$data['serialNo'] = $this->Cash_invoice_model->GenarateSerialNo();
        $datas['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Cinvoice");
        
        $datas['unitList'] = $this->Invoice_model->loadUnitList2();
      //  $datas['serialNo'] = $this->Invoice_model->GenarateSerialNo2();
        $datas['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $datas['orderBy'] = $this->Invoice_model->loadOrderBy();
        $datas['shipVia'] = $this->Invoice_model->loadShipVia();
        $datas['terms'] = $this->Invoice_model->loadTerms();
        $datas['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $datas['byer'] = $this->Invoice_model->loadByer();
        $datas['customerList'] = $this->Invoice_model->loadCustomer();
        $datas['jobNo'] = $this->Invoice_model->loadJobNo();
        $datas['siteList'] = $this->Invoice_model->loadSite();
        $datas['classList'] = $this->Invoice_model->loadClass();
          
        $datas['show']   =   "header";
        $this->load->view("performaInv_list_for_cash",$datas);
        
        $datas['show']   =   "joborder3";
        $this->load->view("performaInv_list_for_cash",$datas);
        }



    public function printView($id){
        if ($this->printper[0]->proformainvoice == 1) {} else {$this->permissionError();return false;}
        $data['header'] = $this->Proforma_invoice_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Proforma_invoice_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Proforma_invoice_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Proforma_invoice_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        $data['loading_data'] = $this->Proforma_invoice_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Performa Invoice Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/pi_print');
        $this->load->view('PrintFormats/footer');
    }
        
}
