<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No Detrct Script Access Allowed!.');

class Preference_control extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Preference_model');
        $this->load->model('Form_serial_model');
        $this->load->model('Form_customization_model');
    }

    public function index()
    {
        $data['cuslist'] = $this->Job_list_model->getCustomerList();
        $data['sitelist'] = $this->Job_list_model->getSiteList();
        $data['list'] = $this->Job_list_model->getJobList();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Job_list_view');
        $this->load->view('template/footer');
    }

    public function setSiteValidation()
    {
        $site_validation = $this->input->post("site_validation");

        $this->Preference_model->saveSiteValidation();
        $this->load_site_validation();

    }


    public function load_site_validation()
    {
        $data['unitChk'] = $this->Preference_model->get_site_validation();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Preferences/site_validation_view');
        $this->load->view('template/footer');
    }


    public function submitForm()
    {
        $save_new = $this->input->post('save_new');
        $insert = $this->input->post('submit');
        $update = $this->input->post('update');
        $delete = $this->input->post('remove');
        if (!empty($insert) && $insert == 'submit') {
            $this->insertData();
        } elseif (!empty($insert) && $insert == 'DateControl') {

            $this->insertDateConData();
        }

        if (!empty($update) && $update == 'update') {
            $this->updatetData();
        }
        if (!empty($delete) && $delete == 'remove') {
            $this->deleteData();
        } elseif (!empty($save_new) && $save_new == 'save_new') {
            $this->SaveAndNew_insert();
        }
    }

    public function load_item_and_inventory()
    {
        $data['unitChk'] = $this->Preference_model->get_advanceunitState();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Preferences/Item_and_inventory_viwe');
        $this->load->view('template/footer');
    }

    public function form_customize($typecus = "", $activetab = "")
    {
        if ($typecus == "") {
            $typecus = "prq";
        }
        if ($activetab == "") {
            $activetab = "home";
        }
        $data['frmCus'] = $this->Form_customization_model->getPrefHeaderForm($typecus);
        $data['typepref'] = $typecus;
        $data['activetab'] = $activetab;

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Preferences/form_customize');
        $this->load->view('template/footer');
    }

    public function form_customize_ajax()
    {
        $frm = $this->input->post("frm");
        $data['frmCus'] = $this->Form_customization_model->getPrefHeaderForm($frm);

        $this->load->view('Preferences/form_cus_ajax', $data);

    }

    public function form_grid_cus_ajax()
    {
        $frm = $this->input->post("frm");

        $data['frmCus'] = $this->Form_customization_model->getPrefGridForm($frm);

        $this->load->view('Preferences/form_grid_cus_ajax', $data);
    }

    public function form_footer_cus_ajax()
    {
        $frm = $this->input->post("frm");

        $data['frmCus'] = $this->Form_customization_model->getPrefFooterForm($frm);

        $this->load->view('Preferences/form_footer_cus_ajax', $data);
    }

    public function form_cus_submit()
    {
        $update = $this->input->post("update");
        $frm = $this->input->post("frm");

        if ($update == "header") {
            $this->UpdateCustomizationHeader();
            $this->form_customize($frm, "home");
        }
        if ($update == "grid") {
            $this->UpdateCustomizationGrid();
            $this->form_customize($frm, "menu2");
        }
        if ($update == "footer") {
            $this->UpdateCustomizationFooter();
            $this->form_customize($frm, "menu3");
        }
    }

    public function UpdateCustomizationHeader()
    {
        $this->Form_customization_model->updateHeader();
        return true;
    }

    public function UpdateCustomizationGrid()
    {
        $this->Form_customization_model->updateGrid();
        return true;
    }

    public function UpdateCustomizationFooter()
    {
        $this->Form_customization_model->updateFooter();
        return true;
    }

    public function SaveAndNew_insert()
    {
        // if ($this->validate_form('insert'))
        if (true) {
            $result = $this->Job_list_model->saveJobList();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Insert Successfully!.");

                $this->loadJobListAdd();
            } else {
                echo 'error form';
                $this->session->set_flashdata("error_msg", "Unable to Insert. Please Try Aggain!.");
                $this->loadJobListAdd();
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submition Error!.");
            $this->loadJobListAdd();
        }
    }

    function validate_form($status)
    {
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="help-block validation_errors" style="color:red;"><i class="fa fa-times-circle-o fa-fw"></i> ', '</div>');
        if ($status == 'insert') {
            $this->form_validation->set_rules('name', 'Name', 'required|trim|is_unique[unit.unitName]');
            //            $this->form_validation->set_rules('code', 'Code', 'required|trim');
        }
//        if ($status == 'edit') {
//        $this->form_validation->set_rules('name', 'Unit Name', 'required|trim|is_unique[unit.unitName]');
//        }
//        if ($status == 'remove') {
//        $this->form_validation->set_rules('id', 'Id', 'required|trim', array('required' => ' * Id for the Area was not found ! &nbsp; Please Select area and remove again.'));
//        }
//        //        echo $this->form_validation->run();
//        //        exit();
        return $this->form_validation->run();
    }

    public function insertData()
    {
        // if ($this->validate_form('insert'))
        if (true) {
            $result = $this->Preference_model->save_item_and_inventory_changes();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Insert Successfully!.");
                $this->load_item_and_inventory();
                redirect(base_url('Preference_control/load_item_and_inventory'));

            } else {
                $this->session->set_flashdata("error_msg", "Unable to Insert. Please Try Aggain!.");
                redirect(base_url('Preference_control/load_item_and_inventory'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submition Error!.");
            redirect(base_url('Preference_control/load_item_and_inventory'));
        }
    }

    public function jobNoIsExists()
    {

        $this->Job_list_model->jobNoisExists();
    }

    public function selectUpdate($id)
    {
        $data['res'] = $this->Job_list_model->getSelectUpdateData($id);
        $data['cuslist'] = $this->Job_list_model->getCustomerList();
        $data['sitelist'] = $this->Job_list_model->getSiteList();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Job_list_update');
        $this->load->view('template/footer');
    }

    public function deleteData()
    {
        $data = $this->input->post('id');
        //if ($this->validate_form('remove'))
        if (true) {
            $result = $this->Job_list_model->deleteData($data);
//            echo '<pre>';
//            print_r($result);
//            exit('fgdfg');
            if ($result) {
                $this->session->set_flashdata("success_msg", "Removed successfully!.");
                $this->index();
            } else {
                //send error message to view
                $this->session->set_flashdata("error_msg", "Unable to remove. Please try again.");
                $this->selectUpdate($data);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!.");
            $this->selectUpdate($data);
        }
    }

    public function updatetData()
    {
        $id = $this->input->post('id');
        //if ($this->validate_form('edit'))
        if (true) {
            $result = $this->Job_list_model->updateData($id);
            if ($result) {
                $this->session->set_flashdata("success_msg", "Update Successfully!.");
                $this->index();
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Update. Please Try Aggain!.");
                $this->selectUpdate($id);
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submision Error!.");
            $this->selectUpdate($id);
        }
    }

    //-------------------------------------------GENERAL PREFERENCE------------------------------------------------------------

    public function general_preference($active = '') {

        $data['site_validation'] = $this->Preference_model->getSiteValidation();
        $data['unit_validation'] = $this->Preference_model->getAdvanceUnit();
        $data['acc_validation'] = $this->Preference_model->getAccValidation();
        $data['serialTracking'] = $this->Preference_model->getSerialStatus();
        $data['cus_code'] = $this->Preference_model->getCusCodeStatus();
        $data['ven_code'] = $this->Preference_model->getVenCodeStatus();
        // $data['lock'] = $this->Preference_model->getPeriodLock();
        $data['serialData'] = $this->Form_serial_model->serialData();
        $data['serial'] = $active;
        // $data['posted_date'] = $this->Preference_model->getLastPostDate();
        // $data['other_preferences'] = $this->Preference_model->getOtherPreferedData();

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Preferences/general_pref');
        $this->load->view('template/footer');

    }

    public function saveGenaral() {

        // $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        // Preference_model
        $form_val = $this->input->post("form_val");
        $serial = $this->input->post("serial");

        $form_val = 'form_val';

        if ($form_val == "form_val") {
            $data['serial'] = "";
            $this->Preference_model->saveSiteValidation_new();
            $this->Preference_model->saveAdvanceUnit_new();
            $this->Preference_model->saveAccValidation_new();
            $this->Preference_model->saveSerialValidation_new();
            $this->Preference_model->saveCusCode_new();
            $this->Preference_model->saveVenCode_new();
            $this->session->set_flashdata("success_msg", "Successfully Updated!.");
            // $this->general_preference();
        }

        if ($serial == "serial") {
            $data['serial'] = "";
            $this->Preference_model->saveSerialValidation_new();
            $this->Form_serial_model->updateSerialDB();
            $this->session->set_flashdata("success_msg", "Successfully Updated!.");
            $this->general_preference('active');
        }
    }

    public function dateConPanel()
    {
        
        // $data['form_names'] = array(
        //     'Purchase Requisition', 'Purchase Order', 'GRN', 'GRN Returns', 'Issue Note', 'Bill', 'Pay Bill',
        //     'Job Order', 'Estimate', 'Proforma Invoice', 'Invoice', 'Cash Invoice', 'SVAT Invoice', 'Sales Return', 'Dispatch Note', 'Customer Payment',
        //     'Write Cheques', 'Petty Cash', 'Fund Transfer', 'Deposits', 'Payment To Deposits', 'Return Check',
        //     'Item Receipt', 'Production Order', 'Inventory Transfer', 'Stock Adjustments',
        //     'Journal'
        // );

        $data['form_names'] = array(
            'GRN', 'GRN Returns', 'Issue Note', 'Bill', 'Pay Bill',
            'Invoice', 'Cash Invoice', 'Sales Return', 'Customer Payment',
            'Write Cheques', 'Petty Cash', 'Deposits', 'Payment To Deposits', 'Return Check',
            'Inventory Transfer', 'Journal'
        );

        $data['numbers'] = array('0', '1', '2', '3', '4', '5','7','14','21');
        $data['DCDetails'] = $this->Preference_model->getDCDetails();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Preferences/DateConPanelAdd');
        $this->load->view('template/footer');
    }

    public function insertDateConData()
    {
        // if ($this->validate_form('insert'))
        if (true) {
            $result = $this->Preference_model->insertDateConData();
            if ($result) {
                $this->session->set_flashdata("success_msg", "Insert Successfully!.");
                $this->load_item_and_inventory();
                redirect(base_url('Preference_control/dateConPanel'));

            } else {
                $this->session->set_flashdata("error_msg", "Unable to Insert. Please Try Aggain!.");
                redirect(base_url('Preference_control/dateConPanel'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form Submition Error!.");
            redirect(base_url('Preference_control/dateConPanel'));
        }
    }

}
