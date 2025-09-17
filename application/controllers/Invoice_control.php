<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

defined('BASEPATH') or exit('No direct script access allowed!');
class Invoice_control extends MY_Controller
{

    public $to;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Invoice_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Customer_list_model');
        $this->load->model('Customer_reports_model');
        $this->to = date('Y-m-d');
        $this->load->model('Preference_model');
        $this->load->model('Form_serial_model');
    }

    public function index()
    {
        $data['first_menu'] = 'customer';
        $data['second_menu'] = 'Invoise';

        if ($this->viewper[0]->cuspay == 1) {
            $data['customerPay'] = $this->Invoice_model->loadAll_customerPayment();
        }
        if ($this->viewper[0]->invoice == 1) {
            $data['loadInvoice'] = $this->Invoice_model->loadAll_Incoice();
        }
        if ($this->viewper[0]->dispatchinvoice == 1) {
            $data['loadDispatchNote'] = $this->Invoice_model->loadAll_DispatchNote();
        }
        if ($this->viewper[0]->cashinvoice == 1) {
            $data['loadCashInvoice'] = $this->Invoice_model->loadAll_CashInvoice();
        }
        if ($this->viewper[0]->salesreturn == 1) {
            $data['loadSalesReturn'] = $this->Invoice_model->loadAll_SalesReturn();
        }


        if ($this->viewper[0]->joborder == 1) {
            $data['loadJoborder'] = $this->Invoice_model->loadAll_JobOrder();
        }
        $data['totalopeninvoice'] = $this->Invoice_model->get_TotalOpenInvoices(); // by Nushky
        if ($this->viewper[0]->svatinvoice == 1) {
            $data['loadsvatInvoice'] = $this->Invoice_model->loadAll_svatIncoice();
        }
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("invoice");
        if ($this->viewper[0]->estimate == 1) {
            $data['loadEstimate'] = $this->Invoice_model->loadAll_Estimate();
        }
        if ($this->viewper[0]->proformainvoice == 1) {
            $data['loadProformaInvoice'] = $this->Invoice_model->loadAll_ProformaInvoice();
        }
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Invoise_view');
        $this->load->view('template/footer');
    }

    function getVenderOtherDetails()
    {
        $this->Invoice_model->getVenderOtherDetails();
    }

    public function SVAT_invoice_Add_UI()
    {
        if ($this->saveper[0]->svatinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $data['to1'] = $this->to;
        //        echo $this->to;        exit();
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);

        //        echo '<pre>'; print_r($data);exit();
        $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        //        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/SVAT_Invoice/svat_Invoice_Add');
        $this->load->view('template/footer');
    }

    public function sales_return_Add_UI()
    {
        if ($this->saveper[0]->salesreturn == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $data['to1'] = $this->to;
        //        echo $this->to;        exit();
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);

        //        echo '<pre>'; print_r($data);exit();
        $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        //        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Sales_Returns/sales_returns_Add');
        $this->load->view('template/footer');
    }

    public function submitForm()
    {
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $print_preview = $this->input->post('print_preview');
        $update_print = $this->input->post('update_print');
        $save_print = $this->input->post('save_print');
        $print_preview_new  = $this->input->post('print_preview_new');


        if (!empty($save_close) && $save_close == 'sv_c') {
            if ($this->saveper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if ($this->saveper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->updateData();
        } elseif (!empty($print_preview)) {

            if ($this->saveper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->print_form(1, $print_preview);
        } elseif (!empty($save_print)) {
            if ($this->saveper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            //            $this->Invoice_model->insertData();
            $this->print_form(1, $save_print);
        } elseif (!empty($update_print)) {
            if ($this->editper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }

            $this->print_form(2, $update_print);
            //exit('jghj');

        } elseif (!empty($print_preview_new)) {
            if ($this->editper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->print_form(3, $print_preview_new);
        }
        //--------------------------------------------------
        elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->removeData();
        } else {
            if ($this->saveper[0]->invoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            //            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
            $this->transferPrDataTo_Po();
        }
    }

    public function print_form($type, $type2)
    {
        if ($type == 1) {
            if ($this->validate_form('insert')) {
                $result = $this->Invoice_model->insertData();
                if ($result) {
                    $id =   $this->Invoice_model->getSavedAutoIncrement();
                    $hash   =   sha1($type2 . $id);
                    redirect("Invoice_control/printView/" . $id . "?type=" . $hash);
                }
            }
        }
        if ($type == 2) {
            if ($this->validate_form('edit')) {
                $result = $this->Invoice_model->updateData();
                if ($result) {
                    $id =   $this->Invoice_model->getSavedAutoIncrement();
                    $hash   =   sha1($type2 . $id);
                    redirect("Invoice_control/printView/" . $id . "?type=" . $hash);
                }
            }
        }
        if ($type == 3) {
            if ($this->validate_form('edit')) {
                $id =   $this->Invoice_model->getSavedAutoIncrement();
                $hash   =   sha1($type2 . $id);
                redirect("Invoice_control/printView/" . $id . "?type=" . $hash);
            }
        }
    }


    public function printView($id)
    {
        if ($this->printper[0]->invoice == 1) {} else {$this->permissionError();return false;}
        $data['header'] = $this->Invoice_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Invoice_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Invoice_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Invoice_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        // $data['loading_data'] = $this->Invoice_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Invoice Print";

        $this->load->view('PrintFormats/header', $data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/invoice/invoice_print');
        // if ($this->db->database == 'plus_5f166da317243_trial') { //this for oil mart
        //     // if ($this->companyInfo['comName'] == 'SSD Gadget Shop') {
        //     // $this->load->view('PrintFormats/templates/invoice/invoice_print_oil');
        //     $this->load->view('PrintFormats/templates/invoice/invoice_print_oil_auto_miraj');
        // } else {
            // $this->load->view('PrintFormats/templates/invoice/invoice_print');
            
        // }
        // $this->load->view('PrintFormats/templates/invoice/invoice_print_auto_miraj');
        $this->load->view('PrintFormats/footer');
    }
    public function SC_insertData()
    {
        if ($this->saveper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Invoice_model->insertData();

            if ($result) {
                //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                //                $this->index();
                redirect(base_url('Customer_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                //                $this->LoadCustomerView();
                //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
                //                $this->index();
                redirect(base_url('Invoice_control/LoadAddInvoicetView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddInvoicetView();
            //            redirect(base_url('Customer_List_Control/LoadCustomerView'));
            //            $this->index();
            //            redirect(base_url('Invoice_control/LoadAddInvoicetView'));
        }
    }

    public function DeleteInvoice($id)
    {
        if ($this->deleteper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }

        $result =   $this->Invoice_model->deleteData($id);

        if ($result) {
            $this->session->set_flashdata("success_msg", "Delete successfully!.");
            redirect(base_url('Customer_center_con'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Delete. Please try again.");
            redirect(base_url('Customer_center_con'));
        }
    }

    public function SN_insertData()
    {   
        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if ($this->saveper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Invoice_model->insertData();

            // $data = print_r($this->input->post(), true);
            // echo '<pre>';
            // echo $data;
            // echo '</pre>';
            // echo $result;
            // exit();

            if ($result) {
                //                    $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                //                $this->LoadCustomerView();
                //                $this->index();
                redirect(base_url('Invoice_control/LoadAddInvoicetView'));
                //                redirect(base_url('Invoice_control/LoadAddNewAccountView'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                //                $this->LoadCustomerView();
                //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
                //                $this->index();
                redirect(base_url('Customer_center_con'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddInvoicetView();
            //            redirect(base_url('Customer_List_Control/LoadCustomerView'));
            //            $this->index();
            //            redirect(base_url('Invoice_control/LoadAddInvoicetView'));
        }
    }

    public function updateData()
    {
        if ($this->editper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $id = $this->input->post('id');
        //          echo '<pre>';          print_r($_POST); exit('SDF');
        if ($this->validate_form('edit')) {

            $result = $this->Invoice_model->updateData();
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

    public function printDetails()
    {
        //        echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
        $this->load->view('Suppliers/print_view_PR');
    }

    public function selectUpdate($id)
    {
        if ($this->viewper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $status =   $this->Invoice_model->get_invoice_status($id);

        if ($status[0]->format == "SVAT") {
            redirect(base_url() . "Svat_invoice/selectUpdate/" . $id);
            return;
        }
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $data['get_invoice1_header'] = $this->Invoice_model->GetselectUpdateSave1($id);
        $serialNo = $data['get_invoice1_header'][0]->serialNo;
        $data['get_invoice2_mid'] = $this->Invoice_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Invoice_model->GetselectUpdateSave3($id);
        //        print_r($data['get_invoice3_table']);
        $data['get_invoice4_footer'] = $this->Invoice_model->GetselectUpdateSave4($id);
        // $data['get_invoice6'] = $this->Invoice_model->GetselectUpdateSave6($id);

        $data['checkIsTransToDP_SRTN'] = $this->Invoice_model->checkIsTransToDP_SRTN($id);
        //     echo '<pre>'; print_r($data['get_invoice4_footer']);exit();

        // $data['itemCmbData'] = ''; //$this->Invoice_model->loadAllItemCodeCmb();
       
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        
        $data['to1'] = $this->to;
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("invoice");
        $cusToInvoice   =   $this->Invoice_model->customerPaymentHave($serialNo);
        $data["cusToInvoice"] = "";
        if ($cusToInvoice > 0) {
            $data["cusToInvoice"] = "There are payments applied to this invoice. Deleting it will cause the payments to be unapplied. Do you want to delete it anyway?";
        }
        //        echo $this->to;        exit();
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();

        //        echo '<pre>'; print_r($data);exit();
        $data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        //        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadAllCustomer();
        // $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Invoice_Update');
        $this->load->view('template/footer');
    }
    public function getId()
    {
        $this->Invoice_model->get_newID();
    }

    public function LoadAddInvoicetView()
    {
        //        error_reporting(E_ALL);
        //        ini_set('display_errors', 1);
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("invoice");
        if ($this->saveper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $this->load->model('User_Permission_model');
        //$data['currency'] = $this->Customer_List_Model->loadCurrency();

        // $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
       
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $data['to'] = $this->to;
        //        echo $this->to;        exit('sdfsd');
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        //        echo '<pre>'; print_r($data);exit();

        //$data['serialNo'] = $this->Invoice_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Invoice");

        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        //        echo '<pre>'; print_r($data);exit();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        //        echo '<pre>';
        //        print_r($data);
        //        exit();
        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        // $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();

        // ======================================== ======================================== //
        // $this->Invoice_model->deleteLoadedPI($data['serialNo'],$_SESSION['session_user_data']['userName']);

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Invoice_Add');
        //        $this->load->view('Suppliers/Suppliear_View');
        $this->load->view('template/footer');
    }



    public function getRealSerialNumberAjx()
    {
        //kasun 2018-2-9
        $serail = $this->Form_serial_model->getRealSerialNumber("Invoice");
        echo json_encode($serail);
    }

    public function insert_ImportExcelData()
    {
        if ($this->exportper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert_excell')) {
            //            echo '<pre>';
            //            echo 'sdfsdfgopIuherk,wwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwb';
            //            exit();
            $result = $this->Invoice_model->insert_ImportExcelData();
            //            echo '<pre>';
            //            echo 'asfalkshfwe98ygfsadio';
            //            print_r($result);
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->loadAddExcel_File();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->loadAddExcel_File();
        }
    }

    public function insertData()
    {
        //        $item = $this->input->post('itemCode_se0');
        //          echo '<pre>'; echo $item; exit('SDF');
        if ($this->saveper[0]->invoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {

            $result = $this->Invoice_model->insertData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                $this->LoadAddInvoicetView();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->LoadAddInvoicetView();
        }
    }
    // comment by Lahiru
    //    public function updateData() {
    ////        echo 'poujg;ioerkgh';
    ////        exit();
    ////        $item = $this->input->post('itemCode_se0');
    ////          echo '<pre>'; echo $item; exit('SDF');
    //        if ($this->validate_form('edit')) {
    //
    //            $result = $this->Invoice_model->updateData();
    //            if ($result) {
    //
    //                $this->session->set_flashdata("success_msg", "Update successfully!.");
    //                redirect(base_url('Purches_requsisition_Control'));
    //            } else {
    //                //send error message to view
    //                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
    //                $this->LoadAddNewAccountView();
    //            }
    //        } else {
    //            $this->session->set_flashdata("error_msg", "Form submission error!.");
    //            $this->LoadAddNewAccountView();
    //        }
    //    }

    public function getItemComboWithSpace()
    {
        $this->load->model('Item_List_Model');
        $this->Item_List_Model->getBillItemComboWithSpace();
        //        $this->Purches_requsisition_Model->getItemComboWithSpace();
    }

    public function getRate()
    {
        $this->Invoice_model->getRate();
    }

    public function getOnHand()
    {
        $this->Invoice_model->getOnHand();
    }

    public function saveTermsPopup()
    {
        $this->Purches_requsisition_Model->saveTermsPopup();
    }

    public function saveOrderByPopup()
    {
        $this->Purches_requsisition_Model->saveOrderByPopup();
    }

    public function saveShipViaPopup()
    {
        $this->Purches_requsisition_Model->saveShipViaPopup();
    }

    public function saveByearPopup()
    {
        $this->Purches_requsisition_Model->saveByearPopup();
    }

    public function saveCheakByPopup()
    {
        $this->Purches_requsisition_Model->saveCheakByPopup();
    }

    public function saveJobNoPopup()
    {
        $this->Purches_requsisition_Model->saveJobNoPopup();
    }

    public function savetaxCodePopup()
    {
        $this->Purches_requsisition_Model->savetaxCodePopup();
    }

    public function getDataTblOtherDetails()
    {
        $this->Purches_requsisition_Model->getDataTblOtherDetails();
    }

    public function saveSitePopup()
    {
        $this->Purches_requsisition_Model->saveSitePopup();
    }

    public function saveCustomerPopup()
    {
        $this->Invoice_model->saveCustomerPopup();
    }
    public function getSelectedCurrencyToRate()
    {
        $this->Invoice_model->getSelectedCurrencyToRate();
    }

    public function cheakCustomerExistPopup()
    {
        $this->Invoice_model->cheakCustomerExistPopup();
    }

    public function saveClassPopup()
    {
        $this->Purches_requsisition_Model->saveClassPopup();
    }

    public function getUserOtherDetails()
    {
        $this->Invoice_model->getUserOtherDetails();
    }

    function validate_form($status)
    {
        $this->load->library('form_validation');

        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert_excell') {
            //            exit('sdf');
            $this->form_validation->set_rules('import_excell', 'Import Excell File', 'required|trim');
            //            $table=  $this->input->post('my_data_table_3');
        }
        if ($status == 'insert') {
            //            exit('sdf');
            $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
            //            $table=  $this->input->post('my_data_table_3');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
        //        echo $this->form_validation->run();
        //        exit();
        return $this->form_validation->run();
        //        exit();
    }

    public function loadAddExcel_File()
    {
        $data['first_menu'] = 'master_table'; // first_menu, second_menu CHANGE THE NAVIGATION BAR COLOUR
        $data['second_menu'] = 'Invoice_insert_excell';
        //        $data['thired_menu'] = 'ledger';
        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('Customer/invoice_sl_energy/Invoice_insert_excell_view');
        $this->load->view('template/footer');
    }
    public function Excel_File_test()
    { // this methord for my testin adding process bar
        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('Customer/invoice_sl_energy/invoice_Excel_Insert');
        $this->load->view('template/footer');
    }

    public function LoadInvoiceList()
    {
        $user   =   $this->input->post("user");
        //        echo "A";
        //        $this->db->where("cusName",$user);
        $datas["result"] =   $this->Invoice_model->getInvoiceList2($user);
        $datas['show']   =   "list";
        $this->load->view("invoice_list_for_dispatch", $datas);
    }

    function getJobOrderRows()
    {
        $id   =   $this->input->post("id");

        //        echo $id;
        //        $this->db->where("cusName",$user);
        $datas["get_invoice3_table"] =  $this->Invoice_model->getJobOrder2($id);
        $datas["get_Save1"] =  $this->Invoice_model->getJobOrder3($id);
        $datas["get_Save2"] =  $this->Invoice_model->getJobOrder4($id);
        $datas["get_invoice2_mid"] = $datas["get_Save2"];
        $datas["get_invoice4_footer"] =  $this->Invoice_model->getJobOrder5($id);
        $datas['cusHList'] = $this->Preference_model->getPrefHeaderForm("dnote");
        $datas['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        $datas['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $datas['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $datas['unitList'] = $this->Invoice_model->loadUnitList2();
        //        $datas['serialNo'] = $this->Invoice_model->GenarateSerialNo2();
        $datas['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Dispatch Note");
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
        $this->load->view("invoice_list_for_dispatch", $datas);


        $datas['show']   =   "joborder3";
        $this->load->view("invoice_list_for_dispatch", $datas);
    }

    //-----------------------------------------
    public function postSavePrintDataToPrintView()
    {


        if ($this->validate_form('insert')) {
            $result = $this->Invoice_model->insertData();
            //            $result = true;
            //           echo '<pre>';echo $result;exit();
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
                    'serialNo' => $this->Invoice_model->getSerialNoNew(),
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
                    'cancellingStatus' => $closed,
                );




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
                //exit($numRow );
                for ($i = 0; $i <= ($numRow); $i++) {
                    $count = $this->input->post('itemCode_se' . $i);
                    //if ($this->input->post('itemCode_se' . $i) != '') {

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
                    // } else {
                    //     continue;
                    // }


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
                        'footer_Discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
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
                }


                //                
                //        $tp = $this->input->post('venName');
                //        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);
                $data['header'] = $this->Invoice_model->getHeaderData();

                $this->session->set_userdata('save_update_data', $data);
                $this->load->view("invoice_print_update", $data);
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
    public function postUpdatePrintDataToPrintView()
    {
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
            'cancellingStatus' => $closed,
        );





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
        for ($i = 0; $i < ($numRow); $i++) {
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
                'footer_Discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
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
        $data['header'] = $this->Invoice_model->getHeaderData();
        $this->session->set_userdata('save_update_data', $data);
        //------------------------------------------------get telephone no-------------
        //        $tp = $this->input->post('venName');
        //        $data['telephone'] = $this->Invoice_model->getTelephoneno($tp);

        $this->load->view('invoice_print_update', $data);
    }

    public function getCusCreditAgingDetails()
    {   
        
        $result = $this->Customer_reports_model->unpaid_bills2();
        echo json_encode($result);
    }

    public function test()
    {
        exit('xcvcxv');
    }

    // ========================================  2022/08/08 - Ja000589 ======================================== //
    public function deleteLoadedPI(){
        $Invoice_serialNo = $this->input->post("Invoice_serialNo");
        $userName = $_SESSION['session_user_data']['userName'];
        $result         =   $this->Invoice_model->deleteLoadedPI($Invoice_serialNo,$userName);
    }
    
    // ========================================  2022/08/08 - Ja000719 ======================================== //
    public function duplicateData($id) {

        if($this->viewper[0]->invoice==1){}else{$this->permissionError();return false;}

        $status =   $this->Invoice_model->get_invoice_status($id);

        if($status[0]->format=="SVAT"){
            redirect(base_url()."Svat_invoice/selectUpdate/".$id);
            return;
        }

        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $data['get_invoice1_header'] = $this->Invoice_model->GetselectUpdateSave1($id);
        $serialNo=$data['get_invoice1_header'][0]->serialNo;
        $data['get_invoice2_mid'] = $this->Invoice_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Invoice_model->GetselectUpdateSave3($id);
        $data['get_invoice4_footer'] = $this->Invoice_model->GetselectUpdateSave4($id);
        $data['checkIsTransToDP_SRTN'] = $this->Invoice_model->checkIsTransToDP_SRTN($id);
        // $data['is_loaded'] = $this->Invoice_model->is_loaded($data['get_invoice1_header'][0]->serialNo);
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Invoice");
        $this->load->model('User_Permission_model');
        $data['itemCmbData'] = $this->Invoice_model->loadAllItemCodeCmb();
        $data['to1'] = $this->to;
        $data['cusHList']=$this->Preference_model->getPrefHeaderForm("invoice");
        $cusToInvoice   =   $this->Invoice_model->customerPaymentHave($serialNo);
        $data["cusToInvoice"]="";

        if($cusToInvoice>0){
            $data["cusToInvoice"]="There are payments applied to this invoice. Deleting it will cause the payments to be unapplied. Do you want to delete it anyway?";
        }

        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms(); 
        // $data['area'] = $this->Customer_list_model->loadList();
        // $data['cusCategList'] = $this->Customer_category_model->loadList();
        $data['site_list'] = $this->Customer_list_model->loadsitet();
        // $data['cusTypeList'] = $this->Customer_type_model->loadList();
        $data['class_list'] = $this->Customer_list_model->loadclassList();
        $data['currencylist']=$this->Customer_list_model->gethomeCurrency();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        $data['customerList'] = $this->Invoice_model->loadAllCustomer();
        $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();
        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        // echo "<pre>";
        // echo print_r($data['get_invoice3_table']);
        // echo "<pre>";
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Invoice_Duplicate');
        $this->load->view('template/footer');

    }

    // ======================================== 2023/01/25 - MASC000067 ======================================== //
    public function Memorize(){

        if ($this->saveper[0]->memorize_invoice == 1) { } else {  $this->permissionError(); return false; }
        $id = $this->input->post('form_id');
        $result = $this->Invoice_model->Memorize();
        if ($result==1) {
            $this->session->set_flashdata("success_msg", "Update successfully!.");
            redirect(base_url('Invoice_control/selectUpdate/'.$id));
        } else {
            //send error message to view
            $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
            redirect(base_url('Invoice_control/selectUpdate/'.$id));
        }

    }

}
