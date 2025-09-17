<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
 * Developer :Dilan Chathuranga
 * Date : 2015-03-11  
 */
/*ini_set('display_errors', 1);*/
class Preference_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

//  -----------------------------------olemi------------------------------

public function get_site_validation(){
		
		return $this->db->query("SELECT * FROM pref_site LIMIT 1")->result();
	}
	
	public function saveSiteValidation(){
		$site_validation	=	$this->input->post("site_validation");
		
		if($site_validation=="1"){
			$value2=0;
		}else{
			$site_validation=0;
			$value2=1;
		}
		
		$data=array("value"=>$site_validation);
		
		$where['value']=$value2;
		
		$this->db->update("pref_site",$data,$where);
		return true;
		
	}

    public function getcurrencylist(){
        return $this->db->query("SELECT * FROM curancyedit WHERE curanSymble != '' ")->result();
    }
	
	public function getsvatrate(){
        return $this->db->query("SELECT rate FROM svatcodelist WHERE taxCode = 'SVAT' ")->result();
    }

    public function save_item_and_inventory_changes() {
        $chkAdvanceUnitOf_mesure = $this->input->post('advance_unit_mesure');
        if (isset($chkAdvanceUnitOf_mesure)) {
            if($chkAdvanceUnitOf_mesure=="on"){
                $chkAdvanceUnitOf_mesure="T";
            }else{
                $chkAdvanceUnitOf_mesure="F";
            }
        }else{
            $chkAdvanceUnitOf_mesure="F";
            
        }
            $prevVal    =   $this->db->query("SELECT * FROM preferences_unitlist ");
            $prevVals    =   $prevVal->result();
           
            if(count($prevVals)<1){

                $this->db->query("INSERT INTO preferences_unitlist (unit_list) VALUES('$chkAdvanceUnitOf_mesure')");
                return true;
                
            }else{
                $previousVal    =   $prevVals[0]->unit_list;
                $this->db->query("UPDATE preferences_unitlist SET unit_list='$chkAdvanceUnitOf_mesure' WHERE unit_list='$previousVal'");
                return true;
            }
            
            
//
//            $data = array(
//                'unit_list' => 'T',
//            );
//           return $this->db->insert('preferences_unitlist', $data);
//
//            $data = array(
//                'unit_list' => 'F',
//            );
//            return  $this->db->update('preferences_unitlist', $data);
//            
  
        
    }

    public function updateForm() {
        $data = array(
            'name' => $this->input->post('name'),
            'description' => $this->input->post('description'),
        );
        $where['id_areaList'] = $this->input->post('id_areaList');
//        echo '<pre>';
//        print_r($data);
//        print_r($where);
//            exit();
        return $this->db->update('arealist', $data, $where);
    }

    public function removeForm() {
        $data = array(
            'status' => 0,
        );
        $where['id_areaList'] = $this->input->post('id_areaList');
        return $this->db->update('arealist', $data, $where);
    }

    public function loadList() {
        return $res = $this->db->select('*')
                        ->from('arealist')
                        ->get()->result();
    }

//  ----------------------------------  olemi---------------------------------

    public function get_list() {

        return $res = $this->db->select('*')
                        ->from('maintanance_service')
//            ->where('status = 1')
                        ->get()->result();
    }

    public function update_task_list() {
        try {
            $begining_rows = $this->input->post('begining_rows');
            $total_table_rows = $this->input->post('total_table_rows');
            $i = 1;

            $this->db->trans_start();

            for ($i; $i <= $begining_rows; $i++) {

                if ($this->input->post('status_' . $i) == '1') {
                    $status = 1;
                } else {
                    $status = 0;
                }
                $task = array(
                    'name' => $this->input->post('name_' . $i),
                    'discription' => $this->input->post('discription_' . $i),
                    'status' => $status,
                );
                $where['id_maintanance_service'] = $this->input->post('id_' . $i);
                $this->db->update('maintanance_service', $task, $where);
            }

            if ($total_table_rows > $begining_rows) {
                if ($this->input->post('status_' . $i) == '1') {
                    $status = 1;
                } else {
                    $status = 0;
                }
                for ($i; $i <= $total_table_rows; $i++) {
                    $task = array(
                        'name' => $this->input->post('name_' . $i),
                        'discription' => $this->input->post('discription_' . $i),
                        'status' => $status,
                    );
                    $this->db->insert('maintanance_service', $task);
                }
            }

            return $this->db->trans_complete();
        } catch (Exception $exc) {
//            $this->session->set_flashdata('message', 'error');
//            redirect('security');
            return FALSE;
        }
    }

    public function UpdateJob() {
        try {
            $this->db->trans_start();

            $id_job = $this->input->post('id_job');
            $repair_service = $this->input->post('repair_service');
            $maintanence_service = $this->input->post('maintanence_service');

            $repair_service_val = (!empty($repair_service) && $repair_service == 'repair_service') ? 1 : 0;
            $maintanence_service_val = (!empty($maintanence_service) && $maintanence_service == 'maintanence_service') ? 1 : 0;

            $data = array(
                'job_number' => $this->input->post('job_number'),
                'repair_service' => $repair_service_val,
                'maintanence_service' => $maintanence_service_val,
                'date_start' => $this->input->post('date_start'),
                'date_end' => $this->input->post('date_end'),
                'job_note' => $this->input->post('job_note'),
            );

            $where['id_job'] = $this->input->post('id_job');
//            echo '<pre>';            print_r($where);           
//            exit();
            $this->db->update('job', $data, $where);


            $query = "SELECT * FROM init_item "
                    . " WHERE init_item.status = 1 AND"
                    . " init_item.is_used = 1 AND"
                    . " init_item.used_job_id = " . $id_job;
            $data = $this->db->query($query);
            $reult = $data->result();

            foreach ($reult as $r) {
                $id_array['ItemID'] = $r->ItemID;
                $change_array['is_used'] = '0';
                $final_reult = $this->db->update('init_item', $change_array, $id_array);
            }
//         echo '<pre>';  print_r($reult);  
//         echo '<pre>';  print_r($final_reult);  

            if (isset($_POST['items_used'])) {
                $items_used = $_POST['items_used'];
//                print_r($items_used);
                foreach ($items_used as $item) {
                    $id_item['ItemID'] = $item;
                    $values_array['is_used'] = '1';
                    $values_array['used_job_id'] = $id_job;
                    $values_array['used_date'] = $this->input->post('date_start');
                    $final_reult = $this->db->update('init_item', $values_array, $id_item);
//                    echo '<pre>';  print_r($values_array);  
                }
            }
            /*    if (isset($_POST['items_used'])) {
              if (is_array($_POST['items_used'])) {
              foreach ($_POST['items_used'] as $value) {
              echo $value;
              }
              } else {
              $value = $_POST['items_used'];
              echo $value;
              }
              }
             */
            return $this->db->trans_complete();
        } catch (Exception $exc) {
//            $this->session->set_flashdata('message', 'error');
//            redirect('security');
            return FALSE;
        }
    }

    public function removeJob() {
        try {
            $this->db->trans_start();

            $id_job = $this->input->post('id_job');

            $query = "SELECT * FROM init_item "
                    . " WHERE init_item.status = 1 AND"
                    . " init_item.is_used = 1 AND"
                    . " init_item.used_job_id = " . $id_job;
            $data = $this->db->query($query);
            $reult = $data->result();

            foreach ($reult as $r) {
                $id_array['ItemID'] = $r->ItemID;
                $change_array['is_used'] = '0';
                $this->db->update('init_item', $change_array, $id_array);
            }

            $data = array('status' => 0);

            $where['id_job'] = $this->input->post('id_job');

            $this->db->update('job', $data, $where);

            return $this->db->trans_complete();
        } catch (Exception $exc) {
//            $this->session->set_flashdata('message', 'error');
//            redirect('security');
            return FALSE;
        }
    }

    public function save_new_job() {

        $this->db->trans_start();
//        $vehicle_id = $this->input->post('vehicle_id');
//        $job_number = $this->input->post('job_number');
        $repair_service = $this->input->post('repair_service');
        $maintanence_service = $this->input->post('maintanence_service');
//        $date_start = $this->input->post('date_start');
//        $job_note = $this->input->post('job_note');

        $repair_service_val = (!empty($repair_service) && $repair_service == 'repair_service') ? 1 : 0;
        $maintanence_service_val = (!empty($maintanence_service) && $maintanence_service == 'maintanence_service') ? 1 : 0;

        $data = array(
            'vehicle_id' => $this->input->post('vehicle_id'),
            'job_number' => $this->input->post('job_number'),
            'repair_service' => $repair_service_val,
            'maintanence_service' => $maintanence_service_val,
            'date_start' => $this->input->post('date_start'),
            'job_note' => $this->input->post('job_note'),
        );

//            echo '<pre>';            print_r($data);           
//            exit();
        $this->db->insert('job', $data);
        $job_id = $this->db->insert_id();

        if (!empty($maintanence_service) && $maintanence_service == 'maintanence_service') {
            $task_list = $this->db->select('id_maintanance_service')
                            ->from('maintanance_service')
                            ->where('status = 1')
                            ->get()->result();

            foreach ($task_list as $task_list_item) {
//                    echo $task_list_item->id_maintanance_service;
                $maintanence_data = array(
                    'job_id' => $job_id,
                    'maintanence_service_id' => $task_list_item->id_maintanance_service,
                    'progress_level' => '0',
                    'status' => 1,
                );
                $this->db->insert('job_maintanence_service', $maintanence_data);
            }
//                print_r($task_list);       
//                exit();
        }
        return $this->db->trans_complete();
    }

    public function load_jobs() {
        return $res = $this->db->select('*')
                        ->from('job')
                        ->join('vehicle', 'job.vehicle_id = vehicle.vehicle_id')
                        ->join('customer', 'customer.customer_id = vehicle.customer_id')
                        ->where('job.status = 1')
                        ->get()->result();
//echo '<pre>'; print_r($res); 
// exit();        
    }

    public function load_job_data($job) {
//        echo 'model '.$job;
        return $res = $this->db->select('*')
                        ->from('job')
                        ->join('vehicle', 'job.vehicle_id = vehicle.vehicle_id')
                        ->join('customer', 'customer.customer_id = vehicle.customer_id')
                        ->where('job.status = 1')
                        ->where('job.id_job = ', $job)
                        ->get()->result();
//echo '<pre>'; print_r($res); 
// exit();        
    }

    public function get_advanceunitState() {
        return $res = $this->db->select('*')
                        ->from('preferences_unitlist')
//                        ->join('maintanance_service', 'maintanance_service.id_maintanance_service = job_maintanence_service.maintanence_service_id')
//                        ->where('job_maintanence_service.job_id =', $job)
                        ->get()->result();
//echo '<pre>'; print_r($res); 
// exit();        
    }

    
    function getPrefHeaderForm($form){
        if($form!=""){
        $form   =   $this->db->escape($form);
        
        $result =   $this->db->query("SELECT * FROM header_pref  INNER JOIN grid_pref INNER JOIN footer_pref ON header_pref.`frmName`=grid_pref.`frmName` AND header_pref.`frmName`=footer_pref.`frmName` AND header_pref.`frmName`=$form")->result();
        
        return $result;
        }else{
            return "Empty Form Name";
        }
        
        
    }
    
    
    //---------------------------------------------------PREFERENCE MODEL-----------------------------------------------------------
    
    public function getSiteValidation(){
        return $this->db->query("SELECT * FROM pref_site LIMIT 1")->result();
    }
    
    public function saveSiteValidation_new(){
        $site_val   =   (int)$this->input->post("site_val");
        
        $data       =   array("value"=>$site_val);
        
        $this->db->query("UPDATE pref_site SET value=".$this->db->escape((int)$site_val));
    }
    
    public function getAccValidation(){
        return $this->db->query("SELECT * FROM `acc_num` LIMIT 1")->result();
    }
    public function getSerialStatus(){
        return $this->db->query("SELECT * FROM `serial_tracking` LIMIT 1")->result();
    }
     public function getprice_validation(){
        return $this->db->query("SELECT * FROM `pricelist_active` LIMIT 1")->result();
    } 
    
    public function getcurrency_validation(){
        return $this->db->query("SELECT * FROM `currency_active` LIMIT 1")->result();
    }

    public function getVenCodeStatus(){
        return $this->db->query("SELECT * FROM `ven_code` LIMIT 1")->result();
    }

    public function getBatchNumberTracking(){
        return $this->db->query("SELECT * FROM `pref_batch_number_tracking` LIMIT 1")->result();
    }

    public function getclasSerialCodeStatus(){
        return $this->db->query("SELECT * FROM `class_serial` LIMIT 1")->result();
    }

    public function getCusCodeStatus(){
        return $this->db->query("SELECT * FROM `cus_code` LIMIT 1")->result();
    }

    public function saveAccValidation_new(){
        $site_val   =   (int)$this->input->post("acc_val");
        
        $data       =   array("value"=>$site_val);
        
        $this->db->query("UPDATE `acc_num` SET value=".$this->db->escape((int)$site_val));
    }

    public function saveSerialValidation_new(){
        $site_val   =   (int)$this->input->post("serial_val");

        $data       =   array("status"=>$site_val);

        $this->db->query("UPDATE `serial_tracking` SET status=".$this->db->escape((int)$site_val));
    }

    public function saveVenCode_new(){
        $site_val   =   (int)$this->input->post("ven_code");

        $data       =   array("value"=>$site_val);

        $this->db->query("UPDATE `ven_code` SET value=".$this->db->escape((int)$site_val));
    }

    public function saveBatchNumberTracking(){
        $batch_number_tracking   =   (int)$this->input->post("batch_number_tracking");

        $data       =   array("value"=>$batch_number_tracking);

        $this->db->query("UPDATE `pref_batch_number_tracking` SET value=".$this->db->escape((int)$batch_number_tracking));
    }

    public function saveCusCode_new(){
        $site_val   =   (int)$this->input->post("cus_code");

        $data       =   array("value"=>$site_val);

        $this->db->query("UPDATE `cus_code` SET value=".$this->db->escape((int)$site_val));
    } 
    
    public function saveclassSerialCode_new(){
        $site_val   =   (int)$this->input->post("class_serial");

        $data       =   array("value"=>$site_val);

        $this->db->query("UPDATE `class_serial` SET value=".$this->db->escape((int)$site_val));
    } 
    
    public function updatepricelock(){
        $minimum_p_val   =   (int)$this->input->post("minimum_p_val");
        $list_p_val   =   (int)$this->input->post("list_p_val");
        $active_p_val   =   (int)$this->input->post("active_p_val");

        $minimum =  $this->db->escape((int)$minimum_p_val);
        $list =  $this->db->escape((int)$list_p_val);
        $active =  $this->db->escape((int)$active_p_val);

        $this->db->query("UPDATE `pricelist_active` SET minimum=$minimum,list=$list,active=$active");
    }
    
    public function updatecurrencylock(){
        $currency_val   =   (int)$this->input->post("currency_val");
        $currency   =   $this->input->post("currency");
        

        $currency_val =  $this->db->escape((int)$currency_val);
        $currency =  $this->db->escape($currency);
         

        $this->db->query("UPDATE `currency_active` SET tick=$currency_val");
        $this->db->query("UPDATE `currency_active` SET currency=$currency");
        $this->db->query("UPDATE curancyedit SET homecurancy=yes WHERE curanSymble=$currency");
        
    }

    public function updatesvat(){
        
        $svat   =   $this->input->post("svatrate");
        

        
        $svat =  $this->db->escape($svat);
         

         
        $this->db->query("UPDATE `svatcodelist` SET rate=$svat WHERE taxCode = 'SVAT'");
         
        
    }

    public function updatesales_rule(){
        
        $value   =   $this->input->post("salesruleval");
        $value =  $this->db->escape($value);
         
        $this->db->query("UPDATE `salesPrice_rule` SET rate=$value WHERE id = '1'");
         
    }

    public function getsales_rule(){
        return $this->db->select("*")->from("salesPrice_rule")->get()->result();
    }

    public function getPeriodLock(){
        return $this->db->query("SELECT * FROM `period_lock` LIMIT 1")->result();
    }
    
    
    public function getAdvanceUnit(){
        return $this->db->query("SELECT * FROM preferences_unitlist LIMIT 1")->result();
    }
    
    public function saveAdvanceUnit_new(){
        $site_val   =   $this->input->post("advance_val");
        
        if($site_val=="1"){
            $site_val   =   "T";
        }else{
            $site_val   =   "F";
        }
        
        $this->db->query("UPDATE preferences_unitlist SET unit_list=".$this->db->escape($site_val));
    }

    public function insertDateConData() {
        $this->db->trans_start();
        $table_size = $this->input->post('table_size');
        for ($i = 0; $i < $table_size; $i++) {
            $chk_box = $this->input->post('ckbx' . $i);

            $serialNo = $this->input->post('serial' . $i);
            $formN = $this->input->post('formN' . $i);
            $backDate = $this->input->post('backDate' . $i);
            $forwardDate = $this->input->post('forwardDate' . $i);

            if ($serialNo <= -1) {
                if (isset($chk_box)) {
                        $data =array(
                            'form' => $formN,
                            'backDate' =>$backDate,
                            'forwardDate' => $forwardDate,
                            'isCheckckb' =>'1',
                            'createDate' => date('Y-m-d h:i:s'),
                            'user' => $_SESSION['session_user_data']['userName']
                        );
                        $this->db->insert('pref_date_control',$data);
                }
            }else{

                if (isset($chk_box)) {
                    $sql = $this->db->query("SELECT * FROM pref_date_control WHERE id='$serialNo'");
                    if ($sql->num_rows() > 0) {

                        $sql = $this->db->query("UPDATE  pref_date_control SET backDate='$backDate', forwardDate='$forwardDate', isCheckckb='1' WHERE id='" . $serialNo . "'");
                    }
                }else{

                    $sql = $this->db->query("SELECT * FROM pref_date_control WHERE id='$serialNo'");
                    if ($sql->num_rows() > 0) {

                        $sql = $this->db->query("UPDATE  pref_date_control SET backDate='$backDate', forwardDate='$forwardDate', isCheckckb='0' WHERE id='" . $serialNo . "'");
                    }
                }

            }
        }
        return $this->db->trans_complete();
    }

    public function getDCDetails(){

        $sql = $this->db->query("SELECT * FROM pref_date_control")->result();
        return $sql;
    }
    
}

// end of class

