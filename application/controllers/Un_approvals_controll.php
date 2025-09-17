<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

defined('BASEPATH') OR exit('No direct script access allowed');

class Un_approvals_controll extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Un_approvals_model');
    }

    public function Bill_Un_approve_sumary() {
        if($this->viewper[0]->unappbill==1){ }else{$this->permissionError();return false;}
        $data['loadBill'] = $this->Un_approvals_model->loadBill_All_Approvals();

        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Unapprovals/Bill_unapprove_summary_view');
        $this->load->view('template/footer');
    }

    public function grn_un_approve_sumary() {
        if($this->viewper[0]->unappgrn==1){ }else{$this->permissionError();return false;}
                $data['loadGrn'] = $this->Un_approvals_model->loadGRNAll_Approvals();
        //         echo '<pre>'; print_r($data);exit();
                $this->load->view('template/header',$data);
        //        $this->load->view('template/header', $data);
                $this->load->view('template/navigation');
                $this->load->view('Unapprovals/Grn_unapprove_summary_view');
                $this->load->view('template/footer');

            }

            public function Purchase_order_unapproval(){
                if($this->viewper[0]->unapppurchaseordervender==1){ }else{$this->permissionError();return false;}

                $data['purchase_order'] = $this->Un_approvals_model->unapprove_porder();
                $this->load->view('template/header',$data);
                $this->load->view('template/navigation');
                $this->load->view('Unapprovals/purchase_order_unapproval');
                $this->load->view('template/footer');

            }

            public function Purchase_requestion_unapproval(){
                if($this->viewper[0]->unapppurchasereq==1){ }else{$this->permissionError();return false;}
                $data['purchase_requestion'] = $this->Un_approvals_model->approve_purchase_requestion();
                $this->load->view('template/header',$data);
                $this->load->view('template/navigation');
                $this->load->view('Unapprovals/purchase_requestion_unapproval');
                $this->load->view('template/footer');

            }

            public function sales_rtn_unapproval(){
                if($this->viewper[0]->unappsalesret==1){ }else{$this->permissionError();return false;}

                  $data['sales_returns'] = $this->Un_approvals_model->get_all_app_sales_return();
                  $this->load->view('template/header',$data);
                  $this->load->view('template/navigation');
                  $this->load->view('Unapprovals/sales_return_unapproval');
                  $this->load->view('template/footer');

              }

              public function pi_unApprove() {
                if($this->viewper[0]->unappprinvoice==1){ }else{$this->permissionError();return false;}
                $data['loadPi'] = $this->Un_approvals_model->loadpi_Approvals();

                $this->load->view('template/header',$data);
                $this->load->view('template/navigation');
                 $this->load->view('Unapprovals/pi_unapprove');
                $this->load->view('template/footer');
            }


            public function WriteCheques_unApprove_sumary() {
                if($this->viewper[0]->unappwritechq==1){ }else{$this->permissionError();return false;}
                $data['writeChk'] = $this->Un_approvals_model->loadWriteChques_Approvals();
        //         $data['loadGrn'] = $this->GRN_Model->loadGRNAll();
                $this->load->view('template/header', $data);
                $this->load->view('template/navigation');
                $this->load->view('Unapprovals/WriteCheques_unapprove_summary_view');
                $this->load->view('template/footer');
            }

            public function invoice_unApprove() {
                if($this->viewper[0]->unappprinvoice==1){ }else{$this->permissionError();return false;}
                $data['loadInvoice'] = $this->Un_approvals_model->loadInvoice_Approvals();

                $this->load->view('template/header',$data);
                $this->load->view('template/navigation');
                $this->load->view('Unapprovals/invoice_unapprove_view');
                $this->load->view('template/footer');
            }

            public function issueNote_unApprove()
            {
                // if($this->viewper[0]->unappprinvoice==1){ }else{$this->permissionError();return false;}
                $data['loadIssn'] = $this->Un_approvals_model->loadIssueNote_Approvals();

                $this->load->view('template/header',$data);
                $this->load->view('template/navigation');
                $this->load->view('Unapprovals/issueNote_unapprove_view');
                $this->load->view('template/footer');
            }

    public function submitForm() {


        $budget_request = $this->input->post('budget_request'); // 2023/03/10 - Ja000746
        $bill_submit = $this->input->post('bill');
        $submit = $this->input->post('submit');
        $purchase_order_approve = $this->input->post('purchase_order');
        $purchase_requestion_approve = $this->input->post('purchase_requestion');
        $sales_return_approve = $this->input->post('sales_return');
        $pi = $this->input->post('pi');
        $write_chk_submit = $this->input->post('write_cheak');
        $invoice = $this->input->post('txtInvoice');
        $issueNote = $this->input->post('txtIssueNote');

      if (!empty($bill_submit) && $bill_submit == 'bill') {
        if($this->saveper[0]->unappbill==1){ }else{$this->permissionError();return false;}
           $this->unapprove_Bill();

        }else  if (!empty($submit) && $submit == 'grn') {
            if($this->saveper[0]->unappgrn==1){ }else{$this->permissionError();return false;}
           $this->unapprove_Grn();
        }else if (!empty($purchase_order_approve) && $purchase_order_approve == 'purchase_order') {
            if($this->saveper[0]->unapppurchaseordervender==1){ }else{$this->permissionError();return false;}
            $this->unapprove_purchase_order();

        } else if (!empty($purchase_requestion_approve) && $purchase_requestion_approve == 'purchase_requestion') {
            if($this->saveper[0]->unapppurchasereq==1){ }else{$this->permissionError();return false;}
           $this->unapprove_purchase_requestion();

        }else if (!empty($sales_return_approve) && $sales_return_approve == 'sales_return') {
            if($this->saveper[0]->unappsalesret==1){ }else{$this->permissionError();return false;}
            $this->unapprove_salesReturn();

        }  else if (!empty($pi) && $pi == 'pi') {
            if($this->saveper[0]->unappprinvoice==1){ }else{$this->permissionError();return false;}
            $this->unapprove_PI();

        }  else if (!empty($write_chk_submit) && $write_chk_submit == 'write_cheak') {
            if($this->saveper[0]->unappwritechq==1){ }else{$this->permissionError();return false;}
            $this->unapprove_Write_chkck();

        } else if (!empty($invoice) && $invoice == 'invoice') {
            if($this->saveper[0]->unappprinvoice==1){ }else{$this->permissionError();return false;}
            $this->unapprove_Invoice();

        } else if (!empty($issueNote) && $issueNote == 'issueNote') {
            // if($this->saveper[0]->unappprinvoice==1){ }else{$this->permissionError();return false;}
            $this->unapprove_issueNote();

        }
        // 2023/03/10 - Ja000746
        else if (!empty($budget_request) && $budget_request == 'budget_request') {
            // if($this->saveper[0]->appwritechq==1){ }else{$this->permissionError();return false;}
            $this->unapprove_budget_request();
        }
    }

    public function unapprove_Bill() {

                $result = $this->Un_approvals_model->approve_Bill();

                if ($result) {

                    $this->session->set_flashdata("success_msg", "UnApproved successfully!.");

                    redirect(base_url('Un_approvals_controll/Bill_Un_approve_sumary'));
                } else {
                    //send error message to view
                    $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
        //                $this->grn_Approve_sumary();
                    redirect(base_url('Un_approvals_controll/Bill_Un_approve_sumary'));
                }

            }

            public function unapprove_Grn() {
                //        if ($this->validate_form('insert')) {
                        $result = $this->Un_approvals_model->addForm();
                //            echo "<pre>"; print_r($result);  exit();
                        if ($result) {

                            $this->session->set_flashdata("success_msg", "UnApproved successfully!.");
                //                $this->grn_Approve_sumary();
                            redirect(base_url('Un_approvals_controll/grn_un_approve_sumary'));
                        } else {
                            //send error message to view
                            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                //                $this->grn_Approve_sumary();
                            redirect(base_url('Un_approvals_controll/grn_un_approve_sumary'));
                        }

            }

                    public function unapprove_purchase_order(){
                        //  exit('from ctrl');
                        $result = $this->Un_approvals_model->unapprove_purchase_order();
                         if($result){

                             $this->session->set_flashdata("success_msg", "UnApproved successfully!.");
                             redirect(base_url('Un_approvals_controll/Purchase_order_unapproval'));

                         }

                    }

                    public function unapprove_purchase_requestion(){
                        //  exit('from ctrl');
                        $result = $this->Un_approvals_model->unapprove_purchase_requestion();
                        if($result){
                            $this->session->set_flashdata("success_msg", "Un Approved successfully!.");
                            redirect(base_url('Un_approvals_controll/Purchase_requestion_unapproval'));
                        }

                       }


                       public function unapprove_salesReturn(){
                        //  exit('from ctrl');
                          $result = $this->Un_approvals_model->unapp_salesReturn();
                          if($result){
                              $this->session->set_flashdata("success_msg", "Un Approved successfully!.");
                              // redirect(base_url('Approvals_controll/Purchase_requestion_approval'));
                              redirect(base_url('Un_approvals_controll/sales_rtn_unapproval'));
                          }

                      }


                      public function unapprove_PI() {

                        $result = $this->Un_approvals_model->unapprove_pi();

                        if ($result) {

                            $this->session->set_flashdata("success_msg", "Un Approved successfully!.");

                            redirect(base_url('Un_approvals_controll/pi_unApprove'));
                        } else {

                            $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");
                            redirect(base_url('Un_approvals_controll/pi_unApprove'));
                        }
                    }

                    public function unapprove_Write_chkck() {

                                $result = $this->Un_approvals_model->unapprove_Write_chkck();

                                if ($result) {

                                    $this->session->set_flashdata("success_msg", "Un Approved successfully!.");

                                    redirect(base_url('Un_approvals_controll/WriteCheques_unApprove_sumary'));
                                } else {

                                    $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                                    redirect(base_url('Un_approvals_controll/WriteCheques_unApprove_sumary'));
                                }

                            }

            public function unapprove_Invoice()
            {
                $result = $this->Un_approvals_model->unapprove_Invoice();

                if ($result) {

                    $this->session->set_flashdata("success_msg", "Un Approved successfully!.");

                    redirect(base_url('Un_approvals_controll/invoice_unApprove'));
                } else {

                    $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                    redirect(base_url('Un_approvals_controll/invoice_unApprove'));
                }
            }

            public function unapprove_issueNote()
            {
                $result = $this->Un_approvals_model->unapprove_issueNote();

                if ($result) {

                    $this->session->set_flashdata("success_msg", "Un Approved successfully!.");

                    redirect(base_url('Un_approvals_controll/issueNote_unApprove'));
                } else {

                    $this->session->set_flashdata("error_msg", "Unable to Submit. Please try again.");

                    redirect(base_url('Un_approvals_controll/issueNote_unApprove'));
                }
            }

    // 2023/03/10 - Ja000746
    public function BudgetRequest_unApproval() {
        // if($this->viewper[0]->appwritechq==1){ }else{$this->permissionError();return false;}
        $data['BudgetRequest'] = $this->Un_approvals_model->loadBudgetRequest_Approvals();
        $this->load->view('template/header', $data);
        $this->load->view('template/navigation');
        $this->load->view('Unapprovals/Budget_request_unapprove_view');
        $this->load->view('template/footer');
    }

    // 2023/03/10 - Ja000746
    public function Unapprove_budget_request(){
        $result = $this->Un_approvals_model->Unapprove_budget_request();

        // $data__ = print_r($result, true);
        // echo '<pre>';
        // echo $data__;
        // echo '</pre>';
        // exit();

        if ($result=="OK") {
            $this->session->set_flashdata("success_msg", "Un Approved successfully!.");
            redirect(base_url('Un_approvals_controll/BudgetRequest_unApproval'));
        } else {
            $this->session->set_flashdata("error_msg_modal", $result);
            redirect(base_url('Un_approvals_controll/BudgetRequest_unApproval'));
        }
    }

}