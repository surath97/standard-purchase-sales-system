<?php  
 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

/*defined('BASEPATH') OR exit('No direct script access allowed!');*/

class Sales_return_controll extends MY_Controller  {
     
        
    public $to;

    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model/Sales_return_model');
        $this->load->model('Purches_requsisition_Model');
        $this->load->model('Invoice_model');
        $this->load->model('Form_serial_model');
        $this->load->model('Customer_list_model'); 
        $this->to = date('Y-m-d');
    }

    public function index() {

        if($this->saveper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
 
        $this->load->model('Write_cheques_model');

        // $data['itemCmbData'] = $this->Invoice_model->loadItemCodeCmb();  
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $data['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
		
		$this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("sreturn");
		
        $data['to']=  $this->to;
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb();  
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'salesere';
        $data['tx_nbt'] = $this->Invoice_model->load_tax_Nbt();
        
        //$data['serialNo'] = $this->Sales_return_model->GenarateSerialNo();
        $data['serialNo'] = $this->Form_serial_model->getRealSerialNumber("Sales Return");
        
        $data['tx__vat'] = $this->Invoice_model->load_tax_Vat();
        $data['orderBy'] = $this->Invoice_model->loadOrderBy();
        $data['shipVia'] = $this->Invoice_model->loadShipVia();
        $data['terms'] = $this->Invoice_model->loadTerms();
        $data['cheakBy'] = $this->Invoice_model->loadCheakBy();
        $data['byer'] = $this->Invoice_model->loadByer();
        $data['customerList'] = $this->Invoice_model->loadCustomer();
        // $data['jobNo'] = $this->Invoice_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        $data['classList'] = $this->Invoice_model->loadClass();
                $data['unitList'] = $this->Invoice_model->loadUnitList2();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header',$data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Sales_Returns/sales_returns_Add');
        $this->load->view('template/footer');
        
        }
    
    public function submitForm() {  
        $save_close = $this->input->post('save_close');
        $save_new = $this->input->post('save_new');
        $update = $this->input->post('update');
        $remove = $this->input->post('remove');
        $print_preview=$this->input->post('print_preview');
        $update_print = $this->input->post('update_print');
        $update_print_preview = $this->input->post('update_print_preview');
        //  $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();


        if (!empty($save_close) && $save_close == 'sv_c') {
            if($this->saveper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
            $this->SC_insertData();
        } elseif (!empty($save_new) && $save_new == 'sv_nw') {
            if($this->saveper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
            $this->SN_insertData();
        } 
         elseif (!empty($print_preview) && $print_preview == 'print_preview') {
            if($this->saveper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
            // $this->postSavePrintDataToPrintView();
            $this->print_form(1);
        } elseif (!empty($update_print_preview) && $update_print_preview == 'update_print_preview') {
            //        echo "huhfu"; exit();
            //            echo "<form id='invoice' class='form-horizontal ' target='_blank'>";
                        // $this->postUpdateDataToPrintView();
                        $this->print_form(3);
                    } 
         elseif (!empty($update_print) && $update_print == 'update_print') {
//        echo "huhfu"; exit();
//            echo "<form id='invoice' class='form-horizontal ' target='_blank'>";
            // $this->postUpdateDataToPrintView();
            $this->print_form(2);
        } 
        elseif (!empty($update) && $update == 'update') {
            if($this->editper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
            $this->updateData();
        } elseif (!empty($remove) && $remove == 'remove') { 
        } else {  
        }
    }

    public function print_form($type){
        if($type==1){
            if ($this->validate_form('insert')) {
                $result = $this->Sales_return_model->insertData();
                if ($result) {
                    $id =   $this->Sales_return_model->getSavedAutoIncrement();
                    redirect("customer_controll/sales_return_controll/PrintView/".$id);
                }
            }
        }
        if($type==2){
            if ($this->validate_form('edit')) {
                $result = $this->Sales_return_model->updateData();
                if ($result) {
                    $id =   $this->Sales_return_model->getSavedAutoIncrement();
                    redirect("customer_controll/sales_return_controll/PrintView/".$id);
                }
            }
        }
        if($type==3){
            if ($this->validate_form('edit')) {
                $id =   $this->Sales_return_model->getSavedAutoIncrement();
                redirect("customer_controll/sales_return_controll/PrintView/".$id);
            }
        }

    }
    
    public function getId(){
 // exit("jghjgj");
        $this->Sales_return_model->get_newID();
    }
    public function SC_insertData() { 
        if($this->saveper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Sales_return_model->insertData();
            if ($result) { 
                $this->session->set_flashdata("success_msg", "Submitted successfully!."); 
                redirect(base_url('Customer_center_con'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again."); 
                redirect(base_url('customer_controll/Sales_return_controll'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!."); 
            redirect(base_url('customer_controll/Sales_return_controll'));
        }
    }

    public function SN_insertData() { 
        if($this->saveper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Sales_return_model->insertData();
            if ($result) { 
                $this->session->set_flashdata("success_msg", "Submitted successfully!."); 
                redirect(base_url('customer_controll/Sales_return_controll'));
            } else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again."); 
                redirect(base_url('customer_controll/Sales_return_controll'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!."); 
            redirect(base_url('customer_controll/Sales_return_controll'));
        }
    }

    public function updateData() { 
        if($this->editper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('edit')) {

            $result = $this->Sales_return_model->updateData();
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
    
    public function Delete($id){
        if($this->deleteper[0]->salesreturn==1){ 
                $result = $this->Sales_return_model->deleteData($id);
                $this->session->set_flashdata("success_msg", "Deleted successfully!.");
                redirect(base_url('Customer_center_con'));
             }else{$this->permissionError(); }

    }
    
    public function selectUpdate($id) {         

        if($this->viewper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
        $this->load->model('Write_cheques_model');
        $data['diposit_to'] = $this->Write_cheques_model->loadBankAcc();
        $data['unitList'] = $this->Purches_requsisition_Model->loadUnitList();
        $data['get_invoice1_header'] = $this->Sales_return_model->GetselectUpdateSave1($id);
        $data['get_invoice2_mid'] = $this->Sales_return_model->GetselectUpdateSave2($id);
        $data['get_invoice3_table'] = $this->Sales_return_model->GetselectUpdateSave3($id);
        $data['get_invoice4_footer'] = $this->Sales_return_model->GetselectUpdateSave4($id); 
		$this->load->model('Preference_model');
		$data['cusHList']=$this->Preference_model->getPrefHeaderForm("sreturn");
        //        echo '<pre>';
        //        print_r($data);
        //        exit();
        $data['accountCmbData'] = $this->Invoice_model->loadAccountCmb(); 
       
        
        // $data['itemCmbData'] = $this->Sales_return_model->loadAllItemCodeCmb();
        $data['itemCmbData'] = $this->Purches_requsisition_Model->loadAllItemCodeCmb();

        $data['to1'] = $this->to; 
      //  $data['accountCmbData'] = $this->Sales_return_model->loadAccountCmb();
        $userName = $_SESSION['session_user_data']['userName'];
        $formName = 'salesere';
        $data['tx_nbt'] = $this->Sales_return_model->load_tax_Nbt();
        $data['serialNo'] = $this->Sales_return_model->GenarateSerialNo();
        $data['tx__vat'] = $this->Sales_return_model->load_tax_Vat();
        // $data['orderBy'] = $this->Sales_return_model->loadOrderBy();
        $data['shipVia'] = $this->Sales_return_model->loadShipVia();
        $data['terms'] = $this->Sales_return_model->loadTerms();
        // $data['cheakBy'] = $this->Sales_return_model->loadCheakBy();
        $data['byer'] = $this->Sales_return_model->loadByer(); 
        $data['customerList'] = $this->Sales_return_model->loadAllCustomer();
        // $data['jobNo'] = $this->Sales_return_model->loadJobNo();
        $data['siteList'] = $this->Invoice_model->loadSite();
        // $data['classList'] = $this->Sales_return_model->loadClass();
        $data['classList'] = $this->Invoice_model->loadClass();
                $data['unitList'] = $this->Invoice_model->loadUnitList2();

        $data['priceLevel'] = $this->Invoice_model->loadPriceLevel();

        $this->load->view('template/header', $data);
        $this->load->view('template/styles');
        $this->load->view('template/navigation');
        $this->load->view('Customer/Customer_create_pop_up_model');
        $this->load->view('Customer/Sales_Returns/sales_returns_update');
        $this->load->view('template/footer');
    }

    public function printDetails() { 
        if($this->printper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
        $this->load->view('Suppliers/print_view_PR');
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
        return $this->form_validation->run(); 
    }
    
    //nilmini--------------------------------------------------------------------
   
     public function postSavePrintDataToPrintView() {
             if($this->saveper[0]->salesreturn==1){}else{$this->permissionError();return false;} 
        if ($this->validate_form('insert')) {
            $result = $this->Sales_return_model->insertData();

        
//          $result=true;
          
                
                if ($result) {
        //savepost1........................................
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
            'cancellingStatus' => $closed,
        );
         
     
        
   

//   Savepost2...........................................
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
        } elseif($format == 'job_order'){
            $frmName = 'Job order';
        }
        else {
            $frmName = 'Dispatch Note';
        }

        $dueDT = $this->input->post('duedate');
        $expectedDT = $this->input->post('expectdate'); 
        $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
        $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
        $data['res2'] = array(
             'dueDT' => $dueDate,
              'expectedDate' => $expectedDate,
            'rowCount'=> $this->input->post('rowCount'),
            'dipositTo'=>$this->input->post('dipositTo'),
            'format'=>$this->input->post('format'),
            'cmbAccount'=>$this->input->post('cmbAccount'),
           // 'id' => $this->lastInsertID_,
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
            //'invoiceNo' => $this->input->post('invoiceNo'),
            'ship_via' => $this->input->post('shipVia'),
            'po_no' => $this->input->post('pono'),
            //Add  $this->input->post('invoiceNo'),
            'other1' => $this->input->post('other1'),
            'other2' => $this->input->post('other2'),
            'other3' => $this->input->post('other3'),
            'carancy' => $this->input->post('currency'),
            'rate' => (float) str_replace(',', '', $this->input->post('rate')),
            'del_destination' => $this->input->post('deliverDestination'),
            'acc' => $AccountName,
            //'format' => $frmName,
        );
       
      
        
  

//Savepost3.......................................................
  $numRow = $this->input->post('rowCount');
       //exit($numRow );
        //$data['rowCount']=>$this->input->post('rowCount');
        for ($i = 0; $i <$numRow; $i++) {
            $count = $this->input->post('itemCode_se' . $i);
           //if ($this->input->post('itemCode_se' . $i) != '') {
       
                    $data['res3'][$i] = array(
                       // 'rowCount'=>$this->input->post('rowCount'),
                      //  'up'=> $this->input->post('up'. $i),
                      //  'id' => $this->id,
                        'serialNo' => $this->input->post('serialno'),
                        '0_item_code' => $this->input->post('itemCode_se' . $i),
                        '1_des' => $this->input->post('desc_td'.$i),
                        '2_qty' => (int)$this->input->post('qty_txt'.$i),
                        '3_rate' => (float) str_replace(',', '', $this->input->post('rate_txt'.$i)),
                        '4_amount' => (float) str_replace(',', '', $this->input->post('amount_txt'.$i)),
                        '5_dis_rate' => (float) str_replace(',', '', $this->input->post('discountRate_txt'.$i)),
                        '6_discount' => (float) str_replace(',', '', $this->input->post('discount_td'.$i)),
                        '7_sub_tot' => (float) str_replace(',', '', $this->input->post('totAmout_td'.$i)), //sub total html tabla total field.
                        '13_class' => $this->input->post('class_se' . $i),
                        '15_unit' => $this->input->post('unit_se' . $i),
                        '16_site' => $this->input->post('site_se' . $i),
                        //'item' => $item,
                        'type' => $this->input->post('itm_type_txt' . $i),
                    );
                   
                 //} 
//            else {
//                continue;
//            }
                    

        }

//    savepost4................................................
             $tot =str_replace(',', '', $this->input->post('totAmount'));
        $sub =str_replace(',', '', $this->input->post('subTot'));
        $nbt = $sub - $tot;
        $fultot = str_replace(',', '', $this->input->post('txtTot'));
        $vat = $fultot-$sub;
        $data['res4'] = array(
          //  'id' => $this->lastInsertID_,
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
            'NBT_Tot' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
                'nbtTotal' => (float) str_replace(',', '', $this->input->post('nbtTotal')),
            'vatAmount' => (float) str_replace(',', '', $this->input->post('vatAmount')),
            'totAmount' => (float) str_replace(',', '', $this->input->post('totAmount')),
            'subTot' => (float) str_replace(',', '', $this->input->post('subTot')),
           
                'txtTot' => (float) str_replace(',', '',  $this->input->post('txtTot')),
        );
        
//
        
//        echo '<pre>';
//        print_r($data);
//        exit();
        
         $this->session->set_userdata('sales_return', $data);
                $data['header'] = $this->Sales_return_model->getHeaderData();
             $this->load->view("Customer/Sales_Returns/sales_return_note_print",$data); 
               
                 
                } 
             else {
                $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again."); 
                redirect(base_url('customer_controll/Sales_return_controll'));
            }
        } else {
            $this->session->set_flashdata("error_msg", "Form submission error!."); 
            redirect(base_url('customer_controll/Sales_return_controll'));
        }
        
}
//..............

//nil update.............................................
    public function postUpdateDataToPrintView() {

        $result = $this->Sales_return_model->updateData();
        if($result) {
            $data['res1'] = array(
                'state' => $this->input->post('status'),
                'id' => $this->input->post('id'),
                'serialNo' => $this->input->post('serialno'),
                'cusName' => $this->input->post('venName'),
                'Address' => $this->input->post('address'),
                'date' => $this->input->post('date'),
                'status' => $this->input->post('status'),
                'crate' => $this->input->post('rate'),
                'memo' => $this->input->post('memo'),
                'up_user' => $_SESSION['session_user_data']['userName'],
                'up_date' => date('Y-m-d H:i:s'),
                'class' => $this->input->post('class'),
//            'close' => $closed,
//            'datetime' => date('Y-m-d H:i:s'),
            );
            //............................

            $dueDT = $this->input->post('duedate');
            $expectedDT = $this->input->post('expectdate');
            $expectedDate = ($expectedDT = "" ? 1900 - 01 - 01 : $expectedDT);
            $dueDate = ($expectedDT = '' ? 1900 - 01 - 01 : $dueDT);
            $data['res2'] = array(
                'rowCount' => $this->input->post('rowCount'),
//            'id' => $this->lastInsertID_,
                'expectdate' => $this->input->post('expectdate'),
                'duedate' => $this->input->post('duedate'),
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
                //Add  $this->input->post('invoiceNo'),
                'other1' => $this->input->post('other1'),
                'other2' => $this->input->post('other2'),
                'other3' => $this->input->post('other3'),
                'carancy' => $this->input->post('currency'),
                'rate' => (float)str_replace(',', '', $this->input->post('rate')),
                'del_destination' => $this->input->post('deliverDestination'),
                'acc' => $this->input->post('cmbAccount'),
            );
            //..........................................
            $numRow = $this->input->post('rowCount');
            //exit($numRow );
            //$data['rowCount']=>$this->input->post('rowCount');
            for ($i = 0; $i < $numRow; $i++) {
                $count = $this->input->post('itemCode_se' . $i);
                //  if ($this->input->post('itemCode_se' . $i) != '') {

                $data['res3'][$i] = array(
                    // 'rowCount'=>$this->input->post('rowCount'),
                    'up' => $this->input->post('up' . $i),
                    //  'id' => $this->id,
                    'serialNo' => $this->input->post('serialno'),
                    '0_item_code' => $this->input->post('itemCode_se' . $i),
                    '1_des' => $this->input->post('desc_td' . $i),
                    '2_qty' => (int)$this->input->post('qty_txt' . $i),
                    '3_rate' => (float)str_replace(',', '', $this->input->post('rate_txt' . $i)),
                    '4_amount' => (float)str_replace(',', '', $this->input->post('amount_txt' . $i)),
                    '5_dis_rate' => (float)str_replace(',', '', $this->input->post('discountRate_txt' . $i)),
                    '6_discount' => (float)str_replace(',', '', $this->input->post('discount_td' . $i)),
                    '7_sub_tot' => (float)str_replace(',', '', $this->input->post('totAmout_td' . $i)), //sub total html tabla total field.
                    '13_class' => $this->input->post('class_se' . $i),
                    '15_unit' => $this->input->post('unit_se' . $i),
                    '16_site' => $this->input->post('site_se' . $i),
                    //'item' => $item,
                    'type' => $this->input->post('itm_type_txt' . $i),
                );

                //2   }
//            else {
//                continue;
//            }


            }
            //...................................


            $data['res4'] = array(
//            'id' => $this->id,
                'id' => $this->input->post('id'),
                'totAmount' => (float)str_replace(',', '', $this->input->post('totAmount')),
                'subTot' => (float)str_replace(',', '', $this->input->post('subTot')),
                'txtTot' => (float)str_replace(',', '', $this->input->post('txtTot')),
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
                'footer_cmb' => $this->input->post('site'),
                'nbtTotal' => (float)str_replace(',', '', $this->input->post('nbtTotal')),
                'vatAmount' => (float)str_replace(',', '', $this->input->post('vatAmount')),

//            'footer_txt' => $this->input->post(''),
//            'footer_cmb' => $this->input->post(''),
                'NBT_Tot' => $this->input->post('nbtTotal'),

            );
            //--------------------
            //
//        echo '<pre>'; print_r($data);    exit();  
//       // }
//                    echo'<pre>';
//                    print_r($data);
//                    exit();

            $this->session->set_userdata('sales_return_update', $data);


            $data['header'] = $this->Sales_return_model->getHeaderData();

            $this->load->view('Customer/Sales_Returns/sales_return_note_update_print', $data);
        }
    }

    public function PrintView($id){
        
        if ($this->printper[0]->salesreturn == 1) {} else {$this->permissionError();return false; }
        $data['header'] = $this->Sales_return_model->GetselectUpdateSave1($id);
        $data['mid'] = $this->Sales_return_model->GetselectUpdateSave2($id);
        $data['grid'] = $this->Sales_return_model->GetselectUpdateSave3($id);
        $data['footer'] = $this->Sales_return_model->GetselectUpdateSave4($id);
        $data['venderData'] = $this->Customer_list_model->get_customer_data($data['header'][0]->cusName);
        // $data['loading_data'] = $this->Sales_return_model->get_loading_data($data['header'][0]->serialNo);
        $data['title']      =   "Sales Return Print";

        // $data = print_r($data, true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

        $this->load->view('PrintFormats/header',$data);
        $this->load->view('PrintFormats/mid');
        $this->load->view('PrintFormats/templates/sales_return');
        $this->load->view('PrintFormats/footer');
    }
    
}