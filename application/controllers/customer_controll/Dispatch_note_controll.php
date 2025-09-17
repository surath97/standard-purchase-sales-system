<?php
defined('BASEPATH') OR exit('No direct script access allowed!');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Dispatch_note_controll extends MY_Controller
{
    public $to;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Customer_model/Dispatch_note_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Invoice_model');
        $this->load->model('Form_serial_model');
        $this->to = date('Y-m-d');
    }

    public function index()
    {

        if ($this->saveper[0]->dispatchinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $this->load->model('User_Permission_model');

        // $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();
        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }

        $data['to1'] = $this->to;
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);

        $this->load->model('Preference_model');
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("dnote");

        //$data['serialNo'] = $this->Dispatch_note_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Dispatch Note");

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

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Dispatch_Note/dispatch_note_Add');
        $this->load->view('template/footer');
    }

    public function submitForm()
    {
        $submit = $this->input->post('submit');
        $update = $this->input->post('update');
//        $remove = $this->input->post('remove');
        $print = $this->input->post('print');
        //nilmini....................
        $print_preview = $this->input->post('print_preview');
        $update_print = $this->input->post('update_print');


        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if (!empty($submit) && $submit == 'submit') {
            if ($this->saveper[0]->dispatchinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->insertData();
        } elseif (!empty($update) && $update == 'update') {
            if ($this->editper[0]->dispatchinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
//            echo '<pre>';echo 'dhdfhdfjdfhethujtrrtjtr';;exit();
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') {
            if ($this->deleteper[0]->dispatchinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->removeData();
        } elseif (!empty($print_preview) && $print_preview == 'print_preview') {
            if ($this->saveper[0]->dispatchinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->dispatchinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            $this->print_form(1);
        } elseif (!empty($update_print) && $update_print == 'update_print') {
            if ($this->editper[0]->dispatchinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
            if ($this->printper[0]->dispatchinvoice == 1) {
            } else {
                $this->permissionError();
                return false;
            }
//        echo "huhfu"; exit();
//            echo "<form id='invoice' class='form-horizontal ' target='_blank'>";
            $this->print_form(2);
        }
        //.....................

    }


    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Dispatch_note_model->insertData();
                if ($result) {
                    $id =   $this->Dispatch_note_model->getSavedAutoIncrement();
                    redirect("customer_controll/dispatch_note_controll/printView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Dispatch_note_model->updateData();
                if ($result) {
                    $id =   $this->Dispatch_note_model->getSavedAutoIncrement();
                    redirect("customer_controll/dispatch_note_controll/printView/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Dispatch_note_model->getSavedAutoIncrement();
                redirect("customer_controll/dispatch_note_controll/printView/".$id);
            }
        }

    }


    public function printView($id){
        if ($this->printper[0]->dispatchinvoice == 1) {} else {$this->permissionError();return false; }
        $data['header'] = $this->Dispatch_note_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Dispatch_note_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Dispatch_note_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Dispatch_note_model->GetselectUpdateSave4($id);
        //$data['venderData'] = $this->Vender_list_model->get_vendor_data($data['header'][0]->cusName);
        $data['loading_data'] = $this->Dispatch_note_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Delivery Note Print";

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/dispatch_print');
        $this->load->view('PrintFormats/footer');
    }
    public function insertData()
    {
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');
        if ($this->saveper[0]->dispatchinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {

            $result = $this->Dispatch_note_model->insertData();
            // echo $result;exit();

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

    public function updateData()
    {
//        $item = $this->input->post('itemCode_se0');
//          echo '<pre>'; echo $item; exit('SDF');

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        if ($this->editper[0]->dispatchinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        if ($this->validate_form('insert')) {

            $result = $this->Dispatch_note_model->updateData();
            if ($result) {

                $this->session->set_flashdata("success_msg", "Updated successfully!.");
                redirect(base_url('Customer_center_con'));
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to Updat. Please try again.");
                $this->index();

            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->index();
        }
    }

    function validate_form($status)
    {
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

    //By Nushky

    public function Delete($id)
    {
        if ($this->deleteper[0]->dispatchinvoice == 1) {
            $result = $this->Dispatch_note_model->deleteData($id);
            $this->session->set_flashdata("success_msg", "Deleted successfully!.");
            redirect(base_url('Customer_center_con'));
        } else {
            $this->permissionError();
        }

    }

    public function selectUpdate($id)
    {
        if ($this->viewper[0]->dispatchinvoice == 1) {
        } else {
            $this->permissionError();
            return false;
        }
        $data['unitList'] = $this->Invoice_model->loadUnitList2();
        $data['get_invoice1_header'] = $this->Dispatch_note_model->GetselectUpdateSave1($id);
        $data['get_invoice2_mid'] = $this->Dispatch_note_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Dispatch_note_model->GetselectUpdateSave3($id);
        $data['get_invoice4_footer'] = $this->Dispatch_note_model->GetselectUpdateSave4($id);
//     echo '<pre>'; print_r($data['get_invoice4_footer']);exit();
        $this->load->model('User_Permission_model');

        // $data['itemCmbData'] = $this->Invoice_model->loadAllItemCodeCmb();
        if($this->pref_item_advance_search==1){
            $data['itemCmbData'] = '';
        }else{
            $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();
        }

        $data['to1'] = $this->to;
//        echo $this->to;        exit();
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'invoice';

        $this->load->model('Preference_model');
        $data['cusHList'] = $this->Preference_model->getPrefHeaderForm("dnote");

        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        $data['savePremision'] = $this->User_Permission_model->save_permission($userName, $formName);
        $data['id'] = $id;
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
        $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Dispatch_Note/dispatch_note_Update');
        $this->load->view('template/footer');
    }


    public function postUpdatePrintDataToPrintView()
    {
        //save1..................
        if ($this->validate_form('insert')) {

            $result = true;
            if ($result) {
                $state = $this->input->post('status');
//        $close = $this->input->post('Close');
                if ($state = '' || 'Add New') {
                    $status = '';
                } else {
                    $status = $this->input->post('status');
                }

                $data['res1'] = array(

                    'status' => $this->input->post('status'),
                    'deliverDestination' => $this->input->post('deliverDestination'),
                    // .................
                    'serialNo' => $this->input->post('serialno'),
                    'cusName' => $this->input->post('venName'),
                    'Address' => $this->input->post('address'),
                    'date' => $this->input->post('date'),
                    'status' => $status,
                    'username' => $_SESSION['session_user_data']['userName'],
                    'datetime' => date('Y-m-d'),
                    'crate' => $this->input->post('rate'),
                    'memo' => $this->input->post('memo'),
                    'up_date' => date("Y-m-d h:i:s"),
                    'class' => $this->input->post('class'),
//            'cancellingStatus' => $closed,
                );
//save2.........................................
                $AccountName = $this->input->post('cmbAccount');

                $dueDT = $this->input->post('duedate');
                $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
                $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
                $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
                $data['res2'] = array(
                    //'id' => $this->lastInsertID_,
                    'cmbAccount' => $this->input->post('cmbAccount'),
                    'format' => $this->input->post('format'),
                    'dipositTo' => $this->input->post('dipositTo'),
                    'duedate' => $this->input->post('duedate'),
                    'expectdate' => $this->input->post('expectdate'),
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
                    'acc' => $AccountName,
//            'format' => $frmName,
                );
//        save3..................................

                $numRow = $this->input->post('rowCount');
                //echo $numRow;


                for ($i = 0; $i < $numRow; $i++) {
//            $itemType= $this->input->post('itm_type_txt'.$i);
                    $item = $this->input->post('itemCode_se' . $i);
//            $query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;          

                    $itemCode = substr($item, strrpos($item, ':') + 1);
//            echo '<pre>'; echo $itemCode;    exit();          

                    // if (!empty($item)) {
                    $data['res3'][$i] = array(
                        'rowCount' => $this->input->post('rowCount'),
                        'itemCode_se' => $this->input->post('itemCode_se' . $i),
                        //'id' => $this->lastInsertID_,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => $this->input->post('qty_txt' . $i),
                        '3_rate' => (float)str_replace(',', '', $this->input->post('rate_txt' . $i)),
                        '4_amount' => (float)str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => (float)str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                        '6_discount' => (float)str_replace(',', '', $this->input->post('discount_td' . $i)),
                        '7_sub_tot' => (float)str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
//                '8_NBT_Rate'
//                '9_NBT_Amount'
//                '10_sub_tot2'
//                '11_tax_rate'
//                '12_tax_amo'
                        '13_class' => $this->input->post('class_se' . $i),
//                '14_tot_amo'
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
//                '17_job'
//                '18_other1'
//                '19_other2'
//                '20_other3'
//                '21_other4'
//                '22_date1'
//                '23_date2'
                        'item' => $item,
//                'pass_po_no'
                        'type' => $this->input->post('itm_type_txt' . $i),
//                'jobUp'
//                'jobQty'
                    );


                    // $this->db->insert('deliverynotes_3', $data);
//            } else {
////                break;
//                continue;
//            }
                }


//        save4.............................
                $data['res4'] = array(
                    //'id' => $this->lastInsertID_,
                    'serialNo' => $this->input->post('serialno'),
                    'qty' => $this->input->post('qty'),
                    'amount' => (float)str_replace(',', '', $this->input->post('amount')),
                    'discount' => (float)str_replace(',', '', $this->input->post('discount')),
                    'subTotal' => (float)str_replace(',', '', $this->input->post('subTot')),
                    'taxAmount' => (float)str_replace(',', '', $this->input->post('vatAmount')),
                    'totalAmount' => (float)str_replace(',', '', $this->input->post('totAmount')),
                    'cmb1' => $this->input->post('vat'),
                    'cmb2' => $this->input->post('nbt'),
                    'totalAmount1' => (float)str_replace(',', '', $this->input->post('txtNbt')),
                    'totalAmount2' => (float)str_replace(',', '', $this->input->post('subTot')),
                    'totalAmount3' => (float)str_replace(',', '', $this->input->post('txtVat')),
                    'totalAmount4' => (float)str_replace(',', '', $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
                    'footer_cmb' => $this->input->post('site'),
                    'NBT_Tot' => (float)str_replace(',', '', $this->input->post('nbtTotal')),
                );


//                     echo '<pre>'; print_r($data);exit();  

                $data['header'] = $this->Dispatch_note_model->getHeaderData();

                $this->load->view("Customer/Dispatch_Note/dispatch_note_print", $data);

                //..........................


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

    public function postSavePrintDataToPrintView()
    {
        //save1..................
        if ($this->validate_form('insert')) {

//            exit('hjhjhjhjh');

            $result = $this->Dispatch_note_model->insertData();
                    $serial =   $this->Dispatch_note_model->getSerialNoNew();
            if ($result) {
                $state = $this->input->post('status');
//        $close = $this->input->post('Close');
                if ($state = '' || 'Add New') {
                    $status = '';
                } else {
                    $status = $this->input->post('status');
                }

                $data['res1'] = array(

                    'status' => $this->input->post('status'),
                    'deliverDestination' => $this->input->post('deliverDestination'),
                    // .................
                    'serialNo' =>$serial,
                    'cusName' => $this->input->post('venName'),
                    'Address' => $this->input->post('address'),
                    'date' => $this->input->post('date'),
                    'status' => $status,
                    'username' => $_SESSION['session_user_data']['userName'],
                    'datetime' => date('Y-m-d'),
                    'crate' => $this->input->post('rate'),
                    'memo' => $this->input->post('memo'),
                    'up_date' => date("Y-m-d h:i:s"),
                    'class' => $this->input->post('class'),
//            'cancellingStatus' => $closed,
                );
//save2.........................................
                $AccountName = $this->input->post('cmbAccount');

                $dueDT = $this->input->post('duedate');
                $expectedDT = $this->input->post('expectdate');
//        $expectedDate =
                $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
                $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
                $data['res2'] = array(
                    //'id' => $this->lastInsertID_,
                    'cmbAccount' => $this->input->post('cmbAccount'),
                    'format' => $this->input->post('format'),
                    'dipositTo' => $this->input->post('dipositTo'),
                    'duedate' => $this->input->post('duedate'),
                    'expectdate' => $this->input->post('expectdate'),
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
                    'acc' => $AccountName,
//            'format' => $frmName,
                );
//        save3..................................

                $numRow = $this->input->post('rowCount');
                //echo $numRow;


                for ($i = 0; $i < $numRow; $i++) {
//            $itemType= $this->input->post('itm_type_txt'.$i);
                    $item = $this->input->post('itemCode_se' . $i);
//            $query_sp = $this->db->query("call on_hand_for_selected_item($item)")->result();
//            $item = $this->input->post('itemCode_se0');
//            echo '<pre>'; echo $item;          

                    $itemCode = substr($item, strrpos($item, ':') + 1);
//            echo '<pre>'; echo $itemCode;    exit();          

                    // if (!empty($item)) {
                    $data['res3'][$i] = array(
                        'rowCount' => $this->input->post('rowCount'),
                        'itemCode_se' => $this->input->post('itemCode_se' . $i),
                        //'id' => $this->lastInsertID_,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $itemCode,
                        '1_des' => $this->input->post('desc_td' . $i),
                        '2_qty' => $this->input->post('qty_txt' . $i),
                        '3_rate' => (float)str_replace(',', '', $this->input->post('rate_txt' . $i)),
                        '4_amount' => (float)str_replace(',', '', $this->input->post('amount_txt' . $i)),
                        '5_dis_rate' => (float)str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                        '6_discount' => (float)str_replace(',', '', $this->input->post('discount_td' . $i)),
                        '7_sub_tot' => (float)str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
//                '8_NBT_Rate'
//                '9_NBT_Amount'
//                '10_sub_tot2'
//                '11_tax_rate'
//                '12_tax_amo'
                        '13_class' => $this->input->post('class_se' . $i),
//                '14_tot_amo'
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
//                '17_job'
//                '18_other1'
//                '19_other2'
//                '20_other3'
//                '21_other4'
//                '22_date1'
//                '23_date2'
                        'item' => $item,
//                'pass_po_no'
                        'type' => $this->input->post('itm_type_txt' . $i),
//                'jobUp'
//                'jobQty'
                    );


                    // $this->db->insert('deliverynotes_3', $data);
//            } else {
////                break;
//                continue;
//            }
                }


//        save4.............................
                $data['res4'] = array(
                    //'id' => $this->lastInsertID_,
                    'serialNo' => $this->input->post('serialno'),
                    'qty' => $this->input->post('qty'),
                    'amount' => (float)str_replace(',', '', $this->input->post('amount')),
                    'discount' => (float)str_replace(',', '', $this->input->post('discount')),
                    'subTotal' => (float)str_replace(',', '', $this->input->post('subTot')),
                    'taxAmount' => (float)str_replace(',', '', $this->input->post('vatAmount')),
                    'totalAmount' => (float)str_replace(',', '', $this->input->post('totAmount')),
                    'cmb1' => $this->input->post('vat'),
                    'cmb2' => $this->input->post('nbt'),
                    'totalAmount1' => (float)str_replace(',', '', $this->input->post('txtNbt')),
                    'totalAmount2' => (float)str_replace(',', '', $this->input->post('subTot')),
                    'totalAmount3' => (float)str_replace(',', '', $this->input->post('txtVat')),
                    'totalAmount4' => (float)str_replace(',', '', $this->input->post('txtTot')),
//            'footer_txt' => $this->input->post(''),
                    'footer_cmb' => $this->input->post('site'),
                    'NBT_Tot' => (float)str_replace(',', '', $this->input->post('nbtTotal')),
                );


//                     echo '<pre>'; print_r($data);exit();  

                $data['header'] = $this->Dispatch_note_model->getHeaderData();

                $this->load->view("Customer/Dispatch_Note/dispatch_note_print", $data);

                //..........................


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
}