<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

defined('BASEPATH') or exit('No direct script access allowed!');
class Cash_invoice_controll extends MY_Controller
{
    public $to;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Customer_model/Cash_invoice_model');
        $this->load->model('Customer_model/Customer_payment_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Invoice_model');
        $this->load->model('Customer_List_Model');
        $this->load->model('Customer_list_model');
        $this->to = date('Y-m-d');
        $this->load->model('Preference_model');
        $this->load->model('Form_serial_model');
    }

    public function index()
    {
        if ($this->saveper[0]->cashinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }

        $this->load->model('Write_cheques_model');

        // $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
     
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $data['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
        $data['to'] =  $this->to;
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("cinvoice");
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();

        //$data['serialNo'] = $this->Cash_invoice_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Cinvoice");

        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        //        echo '<pre>'; print_r($data);exit();
        //        $data['customerList'] = $this->Cash_invoice_model->loadCustomerOnlyCash();
        $data['customerList'] = $this->Cash_invoice_model->loadCustomer();
        // $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $data['cardAcc'] = $this->Customer_payment_model->loadcardAcc();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();
        

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Cash_Invoice/cash_invoice_Add');
        $this->load->view('template/footer');
    }
    public function submitForm()
    {
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        //nilmini..........
        $update_print = $this->input->post('update_print');
        $save_print = $this->input->post('save_print');

        
        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        //..................

        if (!empty($save_close) && $save_close == 'sv_c') {
            if ($this->saveper[0]->cashinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }

            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if ($this->saveper[0]->cashinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }

            $this->SN_insertData();
        } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->cashinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            //$this->removeData();
        }
        //nilmini...............................
        elseif (!empty($save_print)) {
            if ($this->saveper[0]->cashinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->cashinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            //            $this->Invoice_model->insertData();
            $this->print_form(1, $save_print);
        } elseif (!empty($update_print)) {
            if ($this->saveper[0]->cashinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->editper[0]->cashinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            //            $this->Invoice_model->insertData();
            $this->print_form(2, $update_print);
        }
        //.................................
        else {
            //$this->transferPrDataTo_Po();
        }
    }

    public function print_form($type, $type2)
    {
        if ($type == 1) {
            if ($this->validate_form('insert')) {
                $result = $this->Cash_invoice_model->insertData();
                if ($result) {
                    $id =   $this->Cash_invoice_model->getSavedAutoIncrement();
                    $hash   =   sha1($type2 . $id);
                    redirect("customer_controll/Cash_invoice_controll/printView/" . $id . "?type=" . $hash);
                }
            }
        }
        if ($type == 2) {
            if ($this->validate_form('edit')) {
                $result = $this->Cash_invoice_model->updateData();
                if ($result) {
                    $id =   $this->Cash_invoice_model->getSavedAutoIncrement();
                    $hash   =   sha1($type2 . $id);
                    redirect("customer_controll/Cash_invoice_controll/printView/" . $id . "?type=" . $hash);
                }
            }
        }
        if ($type == 3) {
            if ($this->validate_form('edit')) {
                $id =   $this->Cash_invoice_model->getSavedAutoIncrement();
                $hash   =   sha1($type2 . $id);
                redirect("customer_controll/Cash_invoice_controll/printView/" . $id . "?type=" . $hash);
            }
        }
    }


    public function printView($id)
    {
        if ($this->printper[0]->cashinvoice == 1) {} else {$this->permissionError();return false; }
        $data['header'] = $this->Cash_invoice_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Cash_invoice_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Cash_invoice_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Cash_invoice_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        // $data['loading_data'] = $this->Cash_invoice_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Cash Invoice Print";

        $this->load->view('PrintFormats/header', $data);
        $this->load->view('PrintFormats/mid');
        if ($this->db->database == 'plus_5f166da317243_trial') { //this for oil mart
            // if ($this->companyInfo['comName'] == 'SSD Gadget Shop') {
            $this->load->view('PrintFormats/templates/cash_invoice_print_oil');
        } else {
            $this->load->view('PrintFormats/templates/cash_invoice_print');
        }
        $this->load->view('PrintFormats/footer');
    }

    public function save_printData()
    {
        if ($this->saveper[0]->cashinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {
            $result = $this->Cash_invoice_model->insertData();
            // $result=true;
            if ($result) {

                $data['res1'] = array(
                    'date' => $this->input->post('date'),
                    'serialno' => $this->input->post('serialno'),
                    'venName' => $this->input->post('venName'),
                    'pono' => $this->input->post('pono'),
                    'jobNo' => $this->input->post('jobNo'),
                    'subTot' => (float) str_replace(',', '', $this->input->post('subTot')),
                    'txtTot' => (float) str_replace(',', '', $this->input->post('txtTot')),
                    'address' => $this->input->post('address'),
                );

                $data['num'] = $this->input->post('rowCount');
                $num = $this->input->post('rowCount');
                for ($i = 0; $i < $num; $i++) {
                    //$itemCode_se = $this->input->post('itemCode_se' . $i);
                    if ($this->input->post('itemCode_se' . $i) != '') {
                        $data['res2'][$i] = array(
                            'qty_txt' => $this->input->post('qty_txt' . $i),
                            //  'serialno' => $this->input->post('serialno'.$i),
                            'itemCode_se' => $this->input->post('itemCode_se' . $i),
                            'desc_td' => $this->input->post('deliverDestination' . $i),
                            // 'billNo' => $this->input->post('billNo'),
                            'amount_txt' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                            'rate_txt' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                            'totAmout_td' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i))
                            // 'memo'=>$this->input->post('memo'),   

                        );
                        //echo sizeof( $data['res2']);


                    } else {
                        continue;
                    }
                }

                $this->load->view("Customer/Cash_Invoice/cash_invoice_print", $data);
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('Customer_center_con'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('Customer_center_con'));
        }
    }
    public function SC_insertData()
    {
        //    if($this->saveper[0]->cashinvoice==1){}else{$this->permissionError();return false;} 
        //  if ($this->validate_form('insert')) {

        $result = $this->Cash_invoice_model->insertData();
        if ($result) {
            $this->session->set_flashdata("success_msg", "Submitted successfully!.");
            redirect(base_url('Customer_center_con'));
        } else {
            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
            redirect(base_url('Customer_center_con'));
        }
        //  } else {
        $this->session->set_flashdata("error_msg", "Form submission error!.");
        redirect(base_url('customer_controll/Cash_invoice_controll'));
        //  }
    }

    public function SN_insertData()
    {   
        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        


        if ($this->saveper[0]->cashinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {

            $result = $this->Cash_invoice_model->insertData();
            // exit();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Submitted successfully!.");
                redirect(base_url('customer_controll/Cash_invoice_controll'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                redirect(base_url('customer_controll/Cash_invoice_controll'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            redirect(base_url('customer_controll/Cash_invoice_controll'));
        }
    }

    public function updateData()
    {
        if ($this->editper[0]->cashinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('edit')) {

            $result = $this->Cash_invoice_model->updateData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Update successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Update. Please try again.");
                $this->index();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    public function Delete($id)
    {
        if ($this->deleteper[0]->cashinvoice == 1) {
            $result = $this->Cash_invoice_model->deleteData($id);
            $this->session->set_flashdata("success_msg", "Deleted successfully!.");
            redirect(base_url('Customer_center_con'));
        } else {
            $this->permissionError();
        }
    }

    public function selectUpdate($id)
    {
        if ($this->viewper[0]->cashinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $this->load->model('Write_cheques_model');
        $data['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['get_invoice1_header'] = $this->Cash_invoice_model->GetselectUpdateSave1($id);
        $data['get_invoice2_mid'] = $this->Cash_invoice_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Cash_invoice_model->GetselectUpdateSave3($id);
        $data['get_invoice4_footer'] = $this->Cash_invoice_model->GetselectUpdateSave4($id);
        //     echo '<pre>'; print_r($data);exit();

        // $data['itemCmbData'] = $this->Cash_invoice_model->loadAllItemCodeCmb();
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("cinvoice");
        $data['to1'] = $this->to;
        //        echo $this->to;        exit();
        $data['accountCmbData'] = $this->Cash_invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Cash_invoice_model->load_tax_Nbt();

        //        echo '<pre>'; print_r($data);exit();
        $data['serialNo'] = $this->Cash_invoice_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Cash_invoice_model->load_tax_Vat();
        // $data['orderBy'] = $this->Cash_invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Cash_invoice_model->loadShipVia();
        $data['terms'] = $this->Cash_invoice_model->loadTerms();
        // $data['cheakBy'] = $this->Cash_invoice_model->loadCheakBy();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Cash_invoice_model->loadByer();
        //        echo '<pre>'; print_r($data);exit();
        //        $data['customerList'] = $this->Cash_invoice_model->loadCustomerOnlyCash();
        $data['customerList'] = $this->Cash_invoice_model->loadAllCustomer();
        // $data['jobNo'] = $this->Cash_invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        // $data['classList'] = $this->Cash_invoice_model->loadClass();
        $data['classList'] = $this->Invoice_model->loadClass();
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $data['cardAcc'] = $this->Customer_payment_model->loadcardAcc();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $data['pmt_method'] = array('Cheque', 'Credit / Debit Card', 'Cash');
        $data['p_card_types'] = array('VISA', 'Master Card', 'Americal Express', 'Discover', 'Debit Card');

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Cash_Invoice/cash_invoice_Update');
        $this->load->view('template/footer');
    }

    public function printDetails()
    {
        if ($this->printper[0]->cashinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $this->load->view('Suppliers/print_view_PR');
    }
    function validate_form($status)
    {
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');

        if ($status == 'insert') {
            $this->form_validation->set_rules('venName', 'Customer Name', 'required|trim');
            $this->form_validation->set_rules('dipositTo', 'Diposit To', 'required|trim');
        }
        if ($status == 'edit') {
            $this->form_validation->set_rules('venName', 'Vender Name', 'required|trim');
            $this->form_validation->set_rules('dipositTo', 'Diposit To', 'required|trim');
        }
        if ($status == 'remove') {
            $this->form_validation->set_rules('name', 'Class Name', 'required|trim', array('required' => ' * Class for the Area was not found ! &nbsp; Please Select area and remove again.'));
        }
        return $this->form_validation->run();
    }

    public function getSerialNoFormat()
    {
        $serialNo = $this->Cash_invoice_model->GenarateSerialNoFormat();
        if (isset($serialNo[0])) {
            echo $serialNo[0]->branchCode . $serialNo[0]->SerialNo;
        } else {
            echo "";
        }
    }

    //nilmini----------------------------------------------------

    public function postUpdateDataToPrintView()
    {
        //up1---------------------------------------------------------
        $this->id = $this->input->post('id');
        $state = $this->input->post('status');
        $close = $this->input->post('Close');
        $result = $this->Cash_invoice_model->updateData();

        if (isset($close)) {
            $closed = 'true';
        } else {
            $closed = 'false';
        }
        $data['res1'] = array(
            'status' => $this->input->post('status'),
            'Close' => $this->input->post('Close'),
            'id' => $this->input->post('id'),
            'serialNo' => $this->input->post('serialno'),
            'cusName' => $this->input->post('venName'),
            'Address' => $this->input->post('address'),
            'date' => $this->input->post('date'),
            'crate' => $this->input->post('rate'),
            'memo' => $this->input->post('memo'),
            'up_user' => $_SESSION['session_user_data']['userName'],
            'up_date' => date('Y-m-d H:i:s'),
            'class' => $this->input->post('class'),
        );

        //update2---------------------------------------------------

        $this->id = $this->input->post('id');
        $dueDT = $this->input->post('duedate'); // ($var > 2 ? true : false); 
        $expectedDT = $this->input->post('expectdate');
        $expectedDate = ($expectedDT = '' ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        $data['res2'] = array(
            'rowCount' => $this->input->post('rowCount'),
            'duedate' => $this->input->post('duedate'),
            'expectdate' => $this->input->post('expectdate'),
            'id' => $this->input->post('id'),
            'serialNo' => $this->input->post('serialno'),
            'attent' => $this->input->post('attent'),
            'deliver_to' => $this->input->post('deliverTo'),
            'job_order_no' => $this->input->post('jobOrderNo'),
            'FOB' => $this->input->post('fob'),
            'order_by' => $this->input->post('orderBy'),
            'checked_by' => $this->input->post('chackedBy'),
            'buyer' => $this->input->post('byer'),
            'expected' => $expectedDate,
            'due_date' => $dueDate,
            'terms' => $this->input->post('terms'),
            'job_no' => $this->input->post('jobNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => $this->input->post('rate'),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $this->input->post('dipositTo'),
            'format' => 'Cash Invoice',
        );

        //update3-----------------------------------------------------------------
        $numRow = $this->input->post('rowCount');
        for ($i = 0; $i < $numRow; $i++) {
            $up = $this->input->post('up' . $i);

            //            if ($up =='') {
            //                exit('sdfsdfsdfsdfsd');
            //                $prUp = 'insert';
            //            } else {
            //                $prUp = 'update';
            //            }

            $item = $this->input->post('itemCode_se' . $i);
            if (substr_count($item, ':') > 0) {
                $itemCode = substr($item, strrpos($item, ':') + 1);
            } else {
                $itemCode = $item;
            }



            $data['res3'][$i] = array(
                'id' => $this->input->post('id'),
                'rowCount' => $this->input->post('rowCount'),
                'serialNo' => $this->input->post('serialno'),
                'up' => $this->input->post('up' . $i),
                'itemCode_se' => $this->input->post('itemCode_se' . $i),
                '0_item_code' => $itemCode,

                '1_des' => $this->input->post('desc_td' . $i),
                '2_qty' => $this->input->post('qty_txt' . $i),
                '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                '13_class' => $this->input->post('class_se' . $i),
                '15_unit' => $this->input->post('unit_se' . $i),
                '16_site' => $this->input->post('site_se' . $i),
                'item' => $item,
                'type' => $this->input->post('itm_type_txt' . $i),
            );
            //   }
        }
        //update4--------------------------------------------------------------------------
        $this->id = $this->input->post('id');
        $tot = str_replace(',', '', $this->input->post('totAmount'));
        $sub = str_replace(',', '', $this->input->post('subTot'));
        $txtNbt = $this->input->post('txtNbt');
        $txtVat = $this->input->post('txtVat');
        $fultot = str_replace(',', '', $this->input->post('txtTot'));

        if ($txtNbt != '' && $txtNbt != 0.00) {
            $nbt = $sub - $tot;
        } else {
            $nbt = 0.00;
        }
        if ($txtVat != '' && $txtVat != 0.00) {
            $vat = $fultot - $sub;
        } else {
            $vat = 0.00;
        }
        //        $nbt = $sub - $tot;
        //        $vat = $fultot - $sub;
        $data['res4'] = array(
            'id' =>  $this->input->post('id'),
            'totAmount' => $this->input->post('totAmount'),
            'subTot' => $this->input->post('subTot'),
            'txtNbt' => $this->input->post('txtNbt'),
            'txtVat' => $this->input->post('txtVat'),
            'txtTot' => $this->input->post('txtTot'),
            'serialNo' => $this->input->post('serialno'),
            'qty' => $this->input->post('qty'),
            'amount' => (float) str_replace(',', '', $this->input->post('amount')),
            'discount' => (float) str_replace(',', '', $this->input->post('discount')),
            'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'cmb1' => $this->input->post('vat'),
            'cmb2' => $this->input->post('nbt'),
            //            'totalAmount1' => (float) str_replace(',', '', $nbt),
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
            'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
            //            'totalAmount3' => (float) str_replace(',', '', $vat),
            'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
            'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),

            'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
            'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
            'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
            'footer_cmb' => $this->input->post('site'),
            //            'footer_txt' => $this->input->post(''),
            //            'footer_cmb' => $this->input->post(''),
            'account' => $this->input->post('dipositTo'),
            'totalAmount1' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
            'nbt' => (float) str_replace(',', '', $this->input->post('nbt')),
            'vat' => (float) str_replace(',', '', $this->input->post('vat')),
        );
        //        echo '<pre>';
        //       print_r($data);
        //        exit();



        $this->session->set_userdata('cash_invoice_update', $data);
        //                  echo '<pre>';
        //       print_r($_SESSION['cash_invoice_update']);
        //                exit('dfssssssssssssssssssssssssssssssss');
        //
        //         $tp = $this->input->post('venName');
        $this->load->model('Cash_invoice_model');
        $data['header'] = $this->Cash_invoice_model->getHeaderData();

        $this->load->view('Customer/Cash_Invoice/cash_invoice_update_print', $data);
    }

    //-----------------------------------------
    public function postSavePrintDataToPrintView()
    {

        if ($this->validate_form('insert')) {
            //$result = $this->Invoice_model->insertData();
            $result = $this->Cash_invoice_model->insertData();

            //           echo '<pre>';echo $result;exit();
            if ($result) {
                if (isset($close)) {
                    $closed = 'true';
                } else {
                    $closed = 'false';
                }
                $data['res1'] = array(
                    'status' => $this->input->post('status'),
                    'Close' => $this->input->post('Close'),
                    'id' => $this->input->post('id'),
                    'serialNo' => $this->Cash_invoice_model->getSerialNoNew(),
                    'cusName' => $this->input->post('venName'),
                    'Address' => $this->input->post('address'),
                    'date' => $this->input->post('date'),
                    'crate' => $this->input->post('rate'),
                    'memo' => $this->input->post('memo'),
                    'up_user' => $_SESSION['session_user_data']['userName'],
                    'up_date' => date('Y-m-d H:i:s'),
                    'class' => $this->input->post('class'),
                );

                //update2---------------------------------------------------

                $this->id = $this->input->post('id');
                $dueDT = $this->input->post('duedate'); // ($var > 2 ? true : false); 
                $expectedDT = $this->input->post('expectdate');
                $expectedDate = ($expectedDT = '' ? 1900 - 01 - 01 : $expectedDT);
                $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
                $data['res2'] = array(
                    'rowCount' => $this->input->post('rowCount'),
                    'duedate' => $this->input->post('duedate'),
                    'expectdate' => $this->input->post('expectdate'),
                    'id' => $this->input->post('id'),
                    'serialNo' => $this->input->post('serialno'),
                    'attent' => $this->input->post('attent'),
                    'deliver_to' => $this->input->post('deliverTo'),
                    'job_order_no' => $this->input->post('jobOrderNo'),
                    'FOB' => $this->input->post('fob'),
                    'order_by' => $this->input->post('orderBy'),
                    'checked_by' => $this->input->post('chackedBy'),
                    'buyer' => $this->input->post('byer'),
                    'expected' => $expectedDate,
                    'due_date' => $dueDate,
                    'terms' => $this->input->post('terms'),
                    'job_no' => $this->input->post('jobNo'),
                    'ship_via' => $this->input->post('shipVia'),
                    'po_no' => $this->input->post('pono'),
                    'other1' => $this->input->post('other1'),
                    'other2' => $this->input->post('other2'),
                    'other3' => $this->input->post('other3'),
                    'carancy' => $this->input->post('currency'),
                    'rate' => $this->input->post('rate'),
                    'del_destination' => $this->input->post('deliverDestination'),
                    'acc' => $this->input->post('dipositTo'),
                    'format' => 'Cash Invoice',
                );

                //update3-----------------------------------------------------------------
                $numRow = $this->input->post('rowCount');
                for ($i = 0; $i < $numRow; $i++) {
                    $up = $this->input->post('up' . $i);

                    //            if ($up =='') {
                    //                exit('sdfsdfsdfsdfsd');
                    //                $prUp = 'insert';
                    //            } else {
                    //                $prUp = 'update';
                    //            }

                    $item = $this->input->post('itemCode_se' . $i);
                    if (substr_count($item, ':') > 0) {
                        $itemCode = substr($item, strrpos($item, ':') + 1);
                    } else {
                        $itemCode = $item;
                    }



                    $data['res3'][$i] = array(
                        'id' => $this->input->post('id'),
                        'rowCount' => $this->input->post('rowCount'),
                        'serialNo' => $this->input->post('serialno'),
                        'up' => $this->input->post('up' . $i),
                        'itemCode_se' => $this->input->post('itemCode_se' . $i),
                        '0_item_code' => $itemCode,

                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => $this->input->post('qty_txt' . $i),
                        '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt' . $i)),
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                        '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td' . $i)),
                        '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        'item' => $item,
                        'type' => $this->input->post('itm_type_txt' . $i),
                    );
                    //   }
                }
                //update4--------------------------------------------------------------------------
                $this->id = $this->input->post('id');
                $tot = str_replace(',', '', $this->input->post('totAmount'));
                $sub = str_replace(',', '', $this->input->post('subTot'));
                $txtNbt = $this->input->post('txtNbt');
                $txtVat = $this->input->post('txtVat');
                $fultot = str_replace(',', '', $this->input->post('txtTot'));

                if ($txtNbt != '' && $txtNbt != 0.00) {
                    $nbt = $sub - $tot;
                } else {
                    $nbt = 0.00;
                }
                if ($txtVat != '' && $txtVat != 0.00) {
                    $vat = $fultot - $sub;
                } else {
                    $vat = 0.00;
                }
                //        $nbt = $sub - $tot;
                //        $vat = $fultot - $sub;
                $data['res4'] = array(
                    'id' =>  $this->input->post('id'),
                    'totAmount' => $this->input->post('totAmount'),
                    'subTot' => $this->input->post('subTot'),
                    'txtNbt' => $this->input->post('txtNbt'),
                    'txtVat' => $this->input->post('txtVat'),
                    'txtTot' => $this->input->post('txtTot'),
                    'serialNo' => $this->input->post('serialno'),
                    'qty' => $this->input->post('qty'),
                    'amount' => (float) str_replace(',', '', $this->input->post('amount')),
                    'discount' => (float) str_replace(',', '', $this->input->post('discount')),
                    'subTotal' => (float) str_replace(',', '', $this->input->post('subTot')),
                    'totalAmount3' => (float) str_replace(',', '', $this->input->post('vatAmount')),
                    'totalAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
                    'cmb1' => $this->input->post('vat'),
                    'cmb2' => $this->input->post('nbt'),
                    //            'totalAmount1' => (float) str_replace(',', '', $nbt),
                    'totalAmount1' => (float) str_replace(',', '', $this->input->post('txtNbt')),
                    'totalAmount2' => (float) str_replace(',', '', $this->input->post('subTot')),
                    //            'totalAmount3' => (float) str_replace(',', '', $vat),
                    'totalAmount3' => (float) str_replace(',', '', $this->input->post('txtVat')),
                    'totalAmount4' => (float) str_replace(',', '', $this->input->post('txtTot')),

                    'footer_discount_prsent' => (float) str_replace(',', '', $this->input->post('discount_Prsent')),
                    'footer_discount' => (float) str_replace(',', '', $this->input->post('footer_Discount')),
                    'footer_discount_subTot' => (float) str_replace(',', '', $this->input->post('footer_Discount_Subtotal')),
                    'footer_cmb' => $this->input->post('site'),
                    //            'footer_txt' => $this->input->post(''),
                    //            'footer_cmb' => $this->input->post(''),
                    'account' => $this->input->post('dipositTo'),
                    'totalAmount1' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
                    'nbt' => (float) str_replace(',', '', $this->input->post('nbt')),
                    'vat' => (float) str_replace(',', '', $this->input->post('vat')),
                );
                //        echo '<pre>';
                //       print_r($data);
                //        exit();



                $this->session->set_userdata('cash_invoice_update', $data);
                //                  echo '<pre>';
                //       print_r($_SESSION['cash_invoice_update']);
                //                exit('dfssssssssssssssssssssssssssssssss');
                //
                //         $tp = $this->input->post('venName');
                $this->load->model('Cash_invoice_model');
                $data['header'] = $this->Cash_invoice_model->getHeaderData();

                $this->load->view('Customer/Cash_Invoice/cash_invoice_update_print', $data);
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                //                $this->LoadCustomerView();
                //                redirect(base_url('Customer_List_Control/LoadCustomerView'));
                //                $this->index();
                redirect(base_url('Invoice_control/LoadAddNewAccountView'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            //            $this->LoadCustomerView();
            //            redirect(base_url('Customer_List_Control/LoadCustomerView'));
            //            $this->index();
            redirect(base_url('Invoice_control/LoadAddNewAccountView'));
        }

        //            $data['title'] ="Invoice";
        //        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        //        $data['get_invoice1_header'] = $this->Invoice_model->GetselectUpdateSave1($id);
        //        $data['get_invoice2_mid'] = $this->Invoice_model->GetselectUpdateSave2($id);
        //        $data['get_invoice3_table'] = $this->Invoice_model->GetselectUpdateSave3($id);
        //        $data['get_invoice4_footer'] = $this->Invoice_model->GetselectUpdateSave4($id);
        // $this->load->view("print_preview3");
    }
    // cash invoice to dispatch ================================================================
    function getcashinvoiceList_Multi_toSr()
    {

        $datas["result"] = $this->Cash_invoice_model->load_all_cashInvoices();

        //        echo '<pre>'; 
        //        print_r($datas["result"]);        exit();
        $datas['show'] = "list";
        $this->load->view("Customer/LoadViews/cashSale_to_Sales_return", $datas);
    }
    function getcashinvoice_Rows_toSr()
    {
        //         exit('hhhh');
        $arrSerialNo = $this->input->post("arrSerialNo");

        $get_TableGrid_Data = $this->Cash_invoice_model->getcashInvoice_Rows22($arrSerialNo);
        $get_TableHeader_Data = $this->Cash_invoice_model->getcashInvoice_header22($arrSerialNo);
        $get_TableMid_Data = $this->Cash_invoice_model->getcashInvoice_mid22($arrSerialNo);
        $get_TableFooter_Data = $this->Cash_invoice_model->getcashInvoice_Footer22($arrSerialNo);

        $dataTblFooter = array();
        foreach ($get_TableFooter_Data as $data8) {
            foreach ($data8 as $data9) {
                array_push($dataTblFooter, $data9);
            }
        }
        $dataTblheader = array();
        foreach ($get_TableHeader_Data as $data4) {
            foreach ($data4 as $data2) {
                array_push($dataTblheader, $data2);
            }
        }
        $dataTblMid = array();
        foreach ($get_TableMid_Data as $data5) {
            foreach ($data5 as $data6) {
                array_push($dataTblMid, $data6);
            }
        }
        //        echo "<pre>"; print_r($get_TableFooter_Data); exit();
        $dataTbl3 = array();
        foreach ($get_TableGrid_Data as $data3) {
            foreach ($data3 as $data1) {
                array_push($dataTbl3, $data1);
            }
        }

        $data['jobOrders'] = $dataTbl3;
        $data['headerData'] = $dataTblheader;
        $data['midData'] = $dataTblMid;
        $data['footerData'] = $dataTblFooter;
        //        echo "<pre>"; print_r($data['footerData']); exit();
        $data['jobOrders_gridLecgth'] = count($data['jobOrders']);
        //echo "<pre>"; print_r($data['jobOrders_gridLecgth']); exit();
        $data['home_curancy'] = $this->Purches_requsisition_Model->getHome_curancy();

        if ($this->saveper[0]->purchasereq == 1) {
            $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
            $data['currency'] = $this->Customer_List_Model->loadCurrency();
            $data['terms'] = $this->Customer_List_Model->loadTerms();
            $this->load->model('User_Permission_model');
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadItemCodeCmb();
            $userName = $_SESSION['session_user_data']['userName'];
            $formName = 'pr';
            $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
            $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
            $data['to'] = $this->to1;


            //            $data['serialNo'] = $this->Purches_requsisition_Model->GenarateSerialNo();
            $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
            $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
            $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
            //        $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
            $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
            $data['byer'] = $this->Purches_requsisition_Model->loadByer();
            //        echo '<pre>'; print_r($data);exit();
            $data['venderList'] = $this->Purches_requsisition_Model->loadVender();
            $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
            $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
            $data['classList'] = $this->Purches_requsisition_Model->loadClass();
            $data['customerList'] = $this->Cash_invoice_model->loadCustomer();
            $data['show'] = "header";
            $this->load->view("Customer/LoadViews/cashSale_to_Sales_return", $data);
            $data['show'] = "jobOrder3";
            $this->load->view("Customer/LoadViews/cashSale_to_Sales_return", $data);
            $data['show'] = "footer";
            $this->load->view("Customer/LoadViews/cashSale_to_Sales_return", $data);
            //            $this->load->view('template/header', $data);
            //            $this->load->view('template/navigation');
            //            $this->load->view('Suppliers/Purches_requsisition_Add');
            //            $this->load->view('template/footer');
        } else {
            $this->permissionError();
        }
    }
    // cash invoice load functins ==============================================================

    function getcashinvoiceList_Multi22()
    {
        //        exit('gdfgfgdfgdg');
        //        echo ';PJSDLFSDKFSDKFSDFSDFSDF';
        $datas["result"] = $this->Cash_invoice_model->load_all_cashInvoices();

        //        echo '<pre>'; 
        //        print_r($datas["result"]);        exit();
        $datas['show'] = "list";
        $this->load->view("Customer/LoadViews/cashSale_load_to_dispatch", $datas);
    }

    function getcashinvoice_Rows()
    {
        //         exit('hhhh');
        $arrSerialNo = $this->input->post("arrSerialNo");
        //        echo "<pre>"; print_r($arrSerialNo); exit();
        $get_TableGrid_Data = $this->Cash_invoice_model->getcashInvoice_Rows($arrSerialNo);

        $get_TableHeader_Data = $this->Cash_invoice_model->getcashInvoice_header22($arrSerialNo);
        $get_TableMid_Data = $this->Cash_invoice_model->getcashInvoice_mid22($arrSerialNo);
        $get_TableFooter_Data = $this->Cash_invoice_model->getcashInvoice_Footer22($arrSerialNo);

        $data['headerData'] = $get_TableHeader_Data[0];
        $data['midData'] = $get_TableMid_Data[0];
        $data['footerData'] = $get_TableFooter_Data[0];

        $dataTbl3 = array();
        foreach ($get_TableGrid_Data as $data3) {
            foreach ($data3 as $data1) {
                array_push($dataTbl3, $data1);
            }
        }

        $data['jobOrders'] = $dataTbl3;
        //        echo "<pre>"; print_r($data['jobOrders']); exit();
        $data['jobOrders_gridLecgth'] = count($data['jobOrders']);
        //echo "<pre>"; print_r($data['jobOrders_gridLecgth']); exit();
        $data['home_curancy'] = $this->Purches_requsisition_Model->getHome_curancy();

        // if ($this->saveper[0]->purchasereq == 1) {
            $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
            $data['currency'] = $this->Customer_List_Model->loadCurrency();
            $data['terms'] = $this->Customer_List_Model->loadTerms();
            $this->load->model('User_Permission_model');
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadItemCodeCmb();
            $userName = $_SESSION['session_user_data']['userName'];
            $formName = 'pr';
            $data['tx_nbt'] = $this->Purches_requsisition_Model->load_tax_Nbt();
            $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
            $data['to'] = $this->to1;
            $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Dispatch Note");

            $this->load->model('Preference_model');
            $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("dnote");

            $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
            //            $data['serialNo'] = $this->Purches_requsisition_Model->GenarateSerialNo();
            $data['tx__vat'] = $this->Purches_requsisition_Model->load_tax_Vat();
            $data['orderBy'] = $this->Purches_requsisition_Model->loadOrderBy();
            $data['shipVia'] = $this->Purches_requsisition_Model->loadShipVia();
            //        $data['terms'] = $this->Purches_requsisition_Model->loadTerms();
            $data['cheakBy'] = $this->Purches_requsisition_Model->loadCheakBy();
            $data['byer'] = $this->Purches_requsisition_Model->loadByer();
            //        echo '<pre>'; print_r($data);exit();
            $data['customerList'] = $this->Invoice_model->loadCustomer();
            $data['jobNo'] = $this->Purches_requsisition_Model->loadJobNo();
            $data['siteList'] = $this->Purches_requsisition_Model->loadSite();
            $data['classList'] = $this->Purches_requsisition_Model->loadClass();

            $data['show'] = "header";
            $this->load->view("Customer/LoadViews/cashSale_load_to_dispatch", $data);
            $data['show'] = "jobOrder3";
            $this->load->view("Customer/LoadViews/cashSale_load_to_dispatch", $data);
            $data['show'] = "footer";
            $this->load->view("Customer/LoadViews/cashSale_load_to_dispatch", $data);

            //            $this->load->view('template/header', $data);
            //            $this->load->view('template/navigation');
            //            $this->load->view('Suppliers/Purches_requsisition_Add');
            //            $this->load->view('template/footer');
        // } else {
            // $this->permissionError();
        // }
    }
    
}
