<?php

date_default_timezone_set("Asia/Colombo");
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Time_sheet_model extends CI_Model {

    public $lastInsertID_ = 0;
    public $serialNoNew;

    public function loadEmployees()
    {
       return $this->db->query("Select * from emp_tbl")->result();
    }

    public function insertData()
    {  
        $this->db->trans_start();
        $this->save1();
        $this->save2();
        return $this->db->trans_complete();
    }

    public function save1()
    {
        $this->load->model("Form_serial_model");
        $this->serialNoNew  =   $this->Form_serial_model->getRealSerialNumber("Time Sheet");

        $checkjobCardSerial = $this->input->post('serial_0');

        if (!empty($checkjobCardSerial)) {
            $jobCardSerial = $this->input->post('serial_0');
        } else {
            $jobCardSerial = NULL;
        }
        

        $data1 = array(
            'SerialNo'=>$this->serialNoNew,
            'cusName'=>$this->input->post('venName'),
            'Class'=>$this->input->post('class'),
            'Site'=>$this->input->post('site'),
            'ship_via'=>$this->input->post('shipVia'),
            'make_model'=>$this->input->post('make_model'),
            'chasis_no'=>$this->input->post('chasis_no'),
            'engine_no'=>$this->input->post('engine_no'),
            'vehicle_color'=>$this->input->post('vehicle_color'),
            'date'=>$this->input->post('date'),
            'jobCardSerial'=>$jobCardSerial,
        );

        $this->db->insert('time_sheet_header', $data1);
        $this->lastInsertID_ = $this->db->insert_id();
    }

    public function save2()
    {
        $numRow = $this->input->post('rowcount');

        for ($i = 0; $i < $numRow; $i++) {
            $data2 = array(
                'M_id'=>$this->lastInsertID_,
                'SerialNo'=>$this->serialNoNew,
                'description'=>$this->input->post('desc_td'.$i),
                'lbr_name'=>$this->input->post('labour_se'.$i),
                'time_in'=>$this->input->post('timeIn_txt'.$i),
                'time_out'=>$this->input->post('timeOut_txt'.$i),
                'total_working_time'=>$this->input->post('total_WTime_txt'.$i),
            );
            $this->db->insert('Time_sheet_grid', $data2);
            $trup= $this->db->insert_id();

            $uptest = $this->input->post('up_' . $i);
            if($uptest != ''){

                $loadedData = array(
                    'item_desc'=>$this->input->post('desc_td'.$i),
                    'date'=>$this->input->post('date'),
                    'serialNo'=>$this->serialNoNew,
                    'jobcard_serialNo'=>$this->input->post('serial_' . $i),
                    'tmSht_up'=>$trup,
                    'jbcard_up'=>$uptest,
                );
                $this->db->insert('jobCard_to_timesheet', $loadedData);
                
            }

            $jobCardSerial = $this->input->post('serial_' . $i);
            if (!empty($jobCardSerial)) {
            $loadedStat = array(
                'isLoadTimeSheet'=>1
            );
            $where['serialNo'] = $jobCardSerial;
            $this->db->update('estimate_1', $loadedStat, $where);
            }
        }
    }


    public function updateData()
    {
        $this->db->trans_start();
        $this->update1();
        $this->update2();
        return $this->db->trans_complete();
    }

    public function update1()
    {
        $id = $this->input->post('formId');
       
        $data1 = array(
            'SerialNo'=>$this->input->post('serialNo'),
            'cusName'=>$this->input->post('venName'),
            'Class'=>$this->input->post('class'),
            'Site'=>$this->input->post('site'),
            'ship_via'=>$this->input->post('shipVia'),
            'make_model'=>$this->input->post('make_model'),
            'chasis_no'=>$this->input->post('chasis_no'),
            'engine_no'=>$this->input->post('engine_no'),
            'vehicle_color'=>$this->input->post('vehicle_color'),
            'date'=>$this->input->post('date'),
        );

        $this->db->where('id', $id);
        $this->db->update('time_sheet_header', $data1);

    }

    public function update2()
    {
        $id = $this->input->post('formId');
        $serialNo = $this->input->post('serialNo');
        $numRow = $this->input->post('rowcount');

        $prUp = '';
        for ($i = 0; $i < $numRow; $i++) {
            $up = $this->input->post('up' . $i);
            $lbr = $this->input->post('labour_se' . $i);
        //    echo '<pre>'; echo $up;    exit();
            if ($up == '') {
                $prUp = 'insert';
            } else {
                $prUp = 'update';
            }

            if ($prUp == 'update') {
                if (!empty($lbr)) {
                    $data2 = array(
                        'M_id'=>$id,
                        'SerialNo'=>$serialNo,
                        'description'=>$this->input->post('desc_td'.$i),
                        'lbr_name'=>$this->input->post('labour_se'.$i),
                        'time_in'=>$this->input->post('timeIn_txt'.$i),
                        'time_out'=>$this->input->post('timeOut_txt'.$i),
                        'total_working_time'=>$this->input->post('total_WTime_txt'.$i),
                    );
                    $where['id'] = $up;
                    $this->db->update('Time_sheet_grid', $data2, $where);
                }else{
                    $this->db->delete('Time_sheet_grid', array('id' => $up));
                }
            }else{
                if (!empty($lbr)) {
                    $data2 = array(
                    'M_id'=>$id,
                    'SerialNo'=>$serialNo,
                    'description'=>$this->input->post('desc_td'.$i),
                    'lbr_name'=>$this->input->post('labour_se'.$i),
                    'time_in'=>$this->input->post('timeIn_txt'.$i),
                    'time_out'=>$this->input->post('timeOut_txt'.$i),
                    'total_working_time'=>$this->input->post('total_WTime_txt'.$i),
                    );
                    $this->db->insert('Time_sheet_grid', $data2);
                }
            }
        }
    }

    public function selectUpdate_1($id) {
        return $this->db->query("SELECT * FROM time_sheet_header WHERE `id`='$id'")->result();
    }

    public function selectUpdate_2($id) {
        return $this->db->query("SELECT * FROM Time_sheet_grid WHERE `M_id`='$id'")->result();
    }

    public function deleteData($id){
        $this->db->trans_start();
        $this->delete2($id);
        $this->delete1($id);
        $this->delete0($id);
        return $this->db->trans_complete();
    }

    public function delete2($id){
        $where['M_id'] = $id;
        $this->db->delete('Time_sheet_grid', $where);
    }
    public function delete1($id){
        $where['id'] = $id;
        $this->db->delete('time_sheet_header', $where);
    }

    public function delete0($id)
    {
        $res = $this->db->query("Select * from time_sheet_header where id='$id'")->result();

        if (!empty($res)) {
            $jobCardNo = $res[0]->jobCardSerial;

            $loadedStat = array(
                'isLoadTimeSheet'=>0
            );
            $where['serialNo'] = $jobCardNo;
            $this->db->update('estimate_1', $loadedStat, $where);
        }
    }
}