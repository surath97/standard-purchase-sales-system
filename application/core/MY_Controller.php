<?php
//echo 'dfgdfg';
//exit();
/*
 * MY_Controller
 *
 * @package    CI
 * @subpackage Controller
 * @author     Kapila Kusumsiri <kapila.kusumsiri@gmail.com>
 */

class MY_Controller extends CI_Controller
{
    public $saveper;
    public $editper;
    public $viewper;
    public $deleteper;
    public $printper;
    public $exportper;
    public $emailper;
    public $unappper;
    public $usertypemain;
    public $lockeddate;
    public $closingdate;
    public $changepassword;
    public $siteValidate;
    public $pricelockminValidate;
    public $pricelocklistValidate;
    public $pricelockactiveValidate;
    public $batch_number_tracking    =   false;
    public $dateControlForm;
    public $companyInfo;
    public $superFrom = '2000-01-01'; // this will change the "All" date filter value
    public $serialTracking    =   false;
    public $highlightedColor    =   '#fc3542';
    public $company_info    =   "";
    public $approves;
    public $sms_validation;
    public $distribute_validation;
    public $import_validation;
    public $fixed_validation;
    public $sys_validation;
    public $class_serial;
    public $currency;
    public $class_serial_form;
    public $homeCurrensyRate;
    public $salesCal_rule;
    public $company_public_info;
    public $SVATrate; // ============== 2022/08/01 - MClod003114 =========== //
    public $SVAT; // ============== 2022/08/01 - MClod003114 =========== //
    public $uses_app = true;
    public $date_range_types = array(
        'all' => 'All',
        'today' => 'Today',
        'this_week' => 'This Week',
        'last_week' => 'Last Week',
        'this_month' => 'This Month',
        'last_month' => 'Last Month',
        'this_financial_year' => 'This Financial Year',
        'last_financial_year' => 'Last Financial Year',
    );

    function __construct()
    {
        parent::__construct();

        $this->load->library('session');

        if (!empty($_COOKIE['error_msg'])) {
            $this->session->set_flashdata("error_msg", htmlentities($_COOKIE['error_msg']));
            $_COOKIE['error_msg']   =   "";
        }
        if (!$this->session->userdata('session_user_data')) {
            if ($_SERVER['REQUEST_METHOD'] == "GET" or empty($_SERVER['REQUEST_METHOD'])) {
                $_SESSION['new'] = current_url();
            }

            redirect('Welcome');
        } else {

            $print_preview = $this->input->post('print_preview');
            $update_print = $this->input->post('update_print');
            $save_print = $this->input->post('save_print');
            $print_preview_new  = $this->input->post('print_preview_new');
            if ($print_preview == "print_preview" || $save_print == "save_print" || $update_print == "update_print" || $print_preview_new == "print_preview_new") {
                echo "<script>if ( window.history.replaceState ) {
                window.history.replaceState( null, null, '" . base_url() . "' );
            }</script>";
            }

            $uname = $_SESSION['session_user_data']['userName'];

            $this->load->model("Security_model");

            $this->Security_model->set_last_access($uname);

            $result = $this->db->query("SELECT * FROM useraccount_save_1 WHERE uname='$uname'");
            $this->saveper = $result->result();

            $result = $this->db->query("SELECT * FROM useraccount_edit_1 WHERE uname='$uname'");
            $this->editper = $result->result();

            $result = $this->db->query("SELECT * FROM useraccount_view_1 WHERE uname='$uname'");
            $this->viewper = $result->result();
            // echo '<pre>';
            // print_r($this->viewper);
            // echo '</pre>';
            // exit();
            $result = $this->db->query("SELECT * FROM useraccount_delete_1 WHERE uname='$uname'");
            $this->deleteper = $result->result();

            $result = $this->db->query("SELECT * FROM useraccount_print_1 WHERE uname='$uname'");
            $this->printper = $result->result();

            $result = $this->db->query("SELECT * FROM useraccount_export_1 WHERE uname='$uname'");
            $this->exportper = $result->result();

            $result = $this->db->query("SELECT * FROM useraccount_email_1 WHERE uname='$uname'");
            $this->emailper = $result->result();

            $result = $this->db->query("SELECT * FROM useraccount_unapprove_1 WHERE uname='$uname'");
            $this->unappper = $result->result();

            $result = $this->db->query("SELECT status FROM useracc WHERE userName='$uname'")->result();
            if (isset($result[0])) {
                $this->usertypemain = strtolower($result[0]->status);
            } else {
                $this->usertypemain = "";
            }
            $this->companyInfo = $this->db->query("SELECT *,phone AS 'mobile' FROM `company` LIMIT 1")->result_array()[0];
            //            print_r($this->companyInfo);
            //           echo $this->companyInfo[0]->comName;

            // $this->lockeddate = $this->db->query("SELECT * FROM period_lock")->result();
            // $this->closingdate = $this->db->query("SELECT max(date) AS 'date' FROM itemtransfer_header where rebuild = '1'")->result();
            // $this->changepassword = $this->db->query("SELECT change FROM check_pass where id = '1'")->result();

            $this->siteValidate = $this->db->query("SELECT * FROM pref_site")->result();
            // $result = $this->db->query("SELECT * FROM pricelist_active")->result();
            // $this->pricelockminValidate = $result[0]->minimum;
            // $this->pricelocklistValidate = $result[0]->list;
            // $this->pricelockactiveValidate = $result[0]->active;

            $result = $this->db->query("SELECT tick FROM currency_active");
            $this->currency =  $result->result();


            $this->dateControlForm = $this->db->query("SELECT * FROM pref_date_control")->result();
            // $this->serialTracking = $this->db->query("SELECT * FROM serial_tracking")->result();
            // $this->batch_number_tracking = $this->db->query("SELECT * FROM pref_batch_number_tracking")->result();

            // if ($this->serialTracking[0]->status == 1) {
            //     $this->serialTracking   =   TRUE;
            // } else {
            //     $this->serialTracking   =   FALSE;
            // }

            // if (count($this->batch_number_tracking) > 0) {
            //     $this->batch_number_tracking = $this->batch_number_tracking[0]->value;
            // } else {
            //     $this->batch_number_tracking = 0;
            // }

            // // echo $this->batch_number_tracking;exit();

            if (count($this->dateControlForm) > 0) {
                $this->dateControlForm = $this->dateControlForm;
            } else {
                $this->dateControlForm = 0;
            }

            if (count($this->siteValidate) > 0) {
                $this->siteValidate = $this->siteValidate[0]->value;
            } else {
                $this->siteValidate = 0;
            }   

            // ============== 2022/08/01 - MClod003114 =========== //
            // $this->SVATrate = $this->db->query("SELECT rate FROM svatcodelist where `taxCode`='SVAT'")->result();
            // $this->SVAT = $this->SVATrate[0]->rate;
            // if ($this->SVATrate[0]->rate != '') {
            //     $this->SVATrate   =   1;
            // } else {
            //     $this->SVATrate   =   0;
            // }

            $this->load->model('Notification_center_model');
            //$this->notilist = $this->Notification_center_model->getNotificationList();

            // $this->approves =   $this->Notification_center_model->get_app();

            // $result = $this->db->query("SELECT * FROM setup_sms");
            // $this->sms_validation = $result->result();

            // $result = $this->db->query("SELECT * FROM distribution_status");
            // $this->distribute_validation = $result->result();

            // $result = $this->db->query("SELECT * FROM setup_import");
            // $this->import_validation = $result->result();

            // $result = $this->db->query("SELECT * FROM setup_fixed");
            // $this->fixed_validation = $result->result();

            // $result = $this->db->query("SELECT * FROM setup_synchronize");
            // $this->sys_validation = $result->result();

            // $result = $this->db->query("SELECT value FROM production_module");
            // $this->moduleper = $result->result();

            // $result = $this->db->query("SELECT setup FROM production_module");
            // $this->modulesetupper = $result->result();
            
            // $result = $this->db->query("SELECT value FROM class_serial");
            // $this->class_serial = $result->result(); 

            // $result = $this->db->query("SELECT form,serial_active FROM class_form_serial WHERE serial_active =1");
            // $this->class_serial_form = $result->result(); 

            // $result = $this->db->query("SELECT rate FROM curancyedit WHERE homecurancy='yes'");
            // $this->homeCurrensyRate = $result->result(); 

            // $results = $this->db->query("SELECT rate FROM salesPrice_rule WHERE id='1'")->result();
            // $this->salesCal_rule = $results[0]->rate; 

        }
    }

    public function permissionError(){

        $this->load->view('template/header');
        $this->load->view('template/navigation');
        $this->load->view('permissionError.php');
        $this->load->view('template/footer');
    }
}
