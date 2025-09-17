<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Setup_user_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function viewUser() {
        $sql = $this->db->query("SELECT * FROM useracc where userName!='super admin' ");
        return $sql->result();
    }

    public function viewUser_update($id) {
        $id = $this->db->escape($id);
        // return $this->db->query("SELECT * FROM useracc WHERE id =$id AND active=1")->result();
        return $this->db->query("SELECT * FROM useracc WHERE id =$id")->result();
    }

    public function viewUser_getselectedSites($id) {
        $id = $this->db->escape($id);
        return $this->db->query("SELECT * FROM useracc_site WHERE id =$id")->result();
    }

    public function loadSites() {

        return $this->db->query("SELECT `siteName`  FROM `site` WHERE `siteName`!=''")->result();
    }

    public function countusers(){
        $res = $this->db->query("SELECT count(userName) AS nums FROM useracc WHERE active=1")->result();
        return $res[0]->nums;
    }

    public function insert() {

        $users = $this->countusers();

        // if ($users < 20) {

            $error = "";
            $username = $this->input->post('uname');
            $npass = $this->input->post('npassword');
            $cpass = $this->input->post('cpassword');
            $status = $this->input->post('usertype');
            $siteCheckLength = $this->input->post('checkBoxTblLength');
            $checkSiteName = $this->input->post('checkSite');


            if ($username == "" OR $npass == "" OR $cpass == "" OR $status == "") {
                $error = "1";
                $this->session->set_flashdata("error_msg", "Please Fill All Fields");
            }
            if ($npass != $cpass) {
                $error = "1";
                $this->session->set_flashdata("error_msg", "Password not match");
            }
            $username2 = $this->db->escape($username);
            $result = $this->db->query("SELECT * FROM useracc WHERE userName=$username2")->num_rows();

            if ($result > 0) {
                $error = "1";
                $this->session->set_flashdata("error_msg", "Username already excists please choose another");
            }
            if ($error != "1") {
                if (strtolower($status) == "admin") {
                    $this->checkUserPerTbl2($username);
                    $this->adminPer($username);
                } else {
                    $this->checkUserPerTbl2($username);
                }


                $dataArray = array(
                    'userName' => $this->input->post('uname'),
                    'password' => md5($this->input->post('npassword')),
                    'status' => $this->input->post('usertype'),
                    // 'userrole' => $this->input->post('userole')
                );


                $this->db->insert('useracc', $dataArray);
                $lastInsertId = $this->db->insert_id();

                for ($i = 0; $i < $siteCheckLength; $i++) {
                    $checkBx = $this->input->post('chk_sites' . $i);
                    if (isset($checkBx)) {

                        $dataArray_site = array(
                            'id' => $lastInsertId,
                            'userName' => $this->input->post('uname'),
                            'siteName' => $this->input->post('checkSite' . $i),
                        );
                        $this->db->insert('useracc_site', $dataArray_site);
                    } else {
                        continue;
                    }
                }
                $this->session->set_flashdata("success_msg", "Successfully Created The User");
            }

        //     } else {
        //         $error = "1";
        //        $this->session->set_flashdata("error_msg", "Maximum number of allocated users reached");
        //    }

    }

    public function checkPassword() {

        $password = $this->input->post('password');
        $cpassword = $this->input->post('cpassword');
        if ($password = $cpassword) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function savePwPopup(){

        $userName = $this->input->post('username');
        $password = $this->input->post('password1');
        $cpassword = $this->input->post('cpassword1');
        $prePassword = $this->input->post('prepassword1');
        $prePassword1 = md5($prePassword);
        $que = "SELECT `password`,`id` FROM `useracc` WHERE `userName`='$userName' AND `password`='$prePassword1'";
        $exist = $this->db->query("$que")->result();
        $id = $exist[0]->id;
        $count = count($exist);
        //echo $password.$cpassword;exit();
        
        if ($count < 1) {
            echo 'notexist';
        }elseif ($password != $cpassword) {
            echo 'notmach';
        }
        else {
            if($password = $cpassword){
            $data = array(
                'password' => md5($this->input->post('cpassword1')),
            );

            $this->db->where("id", $id);
           $Result = $this->db->update('useracc', $data);
            }

            if (!empty($Result)) {
                echo 'TRUE';
            } else {
                echo 'FALSE';
            }
        }
    }


    public function UpdateUser($id) {
        if ($this->input->post('usertype1') != "") {

            $siteCheckLength = $this->input->post('checkBoxTblLength');

            $this->db->trans_start();
            $dataArray = array(
              //  'password' => md5($this->input->post('cpassword1')),
                'status' => $this->input->post('usertype1'),
            );

            $this->db->where("id", $id);
            $this->db->update('useracc', $dataArray);

            $id = $this->input->post('id');
            $this->db->where('id', $id);
            $this->db->delete('useracc_site');

            for ($i = 0; $i < $siteCheckLength; $i++) {
                $checkBx = $this->input->post('chk_sites' . $i);
                if (isset($checkBx)) {

                    $dataArray_site = array(
                        'id' => $id,
                        'userName' => $this->input->post('uname'),
                        'siteName' => $this->input->post('checkSite' . $i),
//						'userrole' => $this->input->post('userole')
                    );


                    $this->db->insert('useracc_site', $dataArray_site);
                } else {
                    continue;
                }
            }

            return $this->db->trans_complete();
        }
    }

    public function remove($id) {
        try {
            $id = $this->input->post('id');

            $where['id']    =   $id;
            $data           =   array("active"=>0);

            $this->db->update("useracc",$data,$where);

            $this->session->set_flashdata("success_msg", "Successfully Inactive.");
           /* $this->db->where('id', $id);
            $this->db->delete('useracc');*/
        } catch (Exception $exc) {
//            echo $exc->getMessage();
//            echo '<br>';
//            echo $exc->getCode();
            if ($exc->getCode() == 500) {
                $this->session->set_flashdata("error_msg", "Unable to inactive. Please First delete Transactions");
                redirect(base_url('Setup_user_control/update_view/' . $id));
//                echo 'cnt delete this';
            } else {
                echo $exc->getMessage();
//                echo '<br>';
//                exit();
                return FALSE;
            }
//            exit('s');
        }
    }

    public function permission($id) {
        $id = $this->db->escape($id);
        return $this->db->query("SELECT * FROM useracc WHERE id =$id")->result();
    }

    function getPermissionSave($id) {
        $uname = $id;
        $uname2 = $this->db->escape($uname);
        $result = $this->db->query("SELECT * FROM useraccount_save_1 WHERE uname=$uname2");
        return $result->result();
    }

    function getPermissionEdit($id) {
        $uname = $id;
        $uname2 = $this->db->escape($uname);
        $result = $this->db->query("SELECT * FROM useraccount_edit_1 WHERE uname=$uname2");
        return $result->result();
    }

    function getPermissionView($id) {
        $uname = $id;
        $uname2 = $this->db->escape($uname);
        $result = $this->db->query("SELECT * FROM useraccount_view_1 WHERE uname=$uname2");
        return $result->result();
    }

    function getPermissionDelete($id) {
        $uname = $id;
        $uname2 = $this->db->escape($uname);
        $result = $this->db->query("SELECT * FROM useraccount_delete_1 WHERE uname=$uname2");
        return $result->result();
    }

    function getPermissionPrint($id) {
        $uname = $id;
        $uname2 = $this->db->escape($uname);
        $result = $this->db->query("SELECT * FROM useraccount_print_1 WHERE uname=$uname2");
        return $result->result();
    }

    function getPermissionExport($id) {
        $uname = $id;

        $uname2 = $this->db->escape($uname);
        $result = $this->db->query("SELECT * FROM useraccount_export_1 WHERE uname=$uname2");
        return $result->result();
    }

    function getPermissionEmail($id) {
        $uname = $id;
        $uname2 = $this->db->escape($uname);
        $result = $this->db->query("SELECT * FROM useraccount_email_1 WHERE uname=$uname2");
        return $result->result();
    }

    public function adminPer($userid) {
        $data1 = array("sitelist" => 1,
            "classlist" => 1,
            "vendorlist" => 1,
            "customerlist" => 1,
            "currencylist" => 1,
            "replist" => 1,
            "chartofaccounts" => 1,
            "setupuser" => 1,
            "itemlist" => 1,
            "unitlist" => 1,
            "unitofmeasure" => 1,
        );

        $data2 = array("purchasereq" => 1,
            "purchaseordervender" => 1,
            "grnreturn" => 1,
            "issuenote" => 1,
            "bill" => 1,
            "paybill" => 1,
            "grn" => 1,
            "estimate" => 1,
            "proformainvoice" => 1,
            "invoice" => 1,
            "salesreturn" => 1,
            "cashinvoice" => 1,
            "svatinvoice" => 1,
            "dispatchinvoice" => 1,
            "writecheques" => 1,
            "deposits" => 1,
            "bankreconciliation" => 1,
            "journal" => 1,
            "purchaseordercompany" => 1,
            "stocktransfer" => 1,
            "journalreport" => 1,
            "generalledger" => 1,
            "trialbalance" => 1,
            "profitandloss" => 1,
            "balancesheet" => 1,
            "vendorbalancesummary" => 1,
            "vendorbalancedetails" => 1,
            "vendoragingsummary" => 1,
            "vendoragingdetail" => 1,
            "unpaidbill" => 1,
            "customerbalancesummary" => 1,
            "customerbalancedetail" => 1,
            "openinvoice" => 1,
            "customeragingsummary" => 1,
            "customeragingdetail" => 1,
            "salesbycustomersummary" => 1,
            "salesbycustomerdetail" => 1,
            "salesbyitemsummary" => 1,
            "salesbyitemdetail" => 1,
            "salesbyrepsummary" => 1,
            "salesbyrepdetail" => 1,
            "salesbyclasssummary" => 1,
            "salesbyclassdetail" => 1,
            "salesbysitesummary" => 1,
            "salesbysitedetail" => 1,
            "purchasebyvendorsummary" => 1,
            "purchasebyvendordetail" => 1,
            "purchasebyitemsummary" => 1,
            "purchasebyitemdetail" => 1,
            "purchasebyclasssummary" => 1,
            "purchasebyclassdetail" => 1,
            "purchasebysitesummary" => 1,
            "purchasebysitedetail" => 1,
            "openpurchaseorder" => 1,
            "stockvaluationsummary" => 1,
            "stockvaluationdetail" => 1,
            "stockvaluationdetailbysite" => 1,
            "stocktransferreport" => 1,
            "reconciliationsummary" => 1,
            "reconciliationdetail" => 1,
            "postdatedchequesissued" => 1,
            "postdatedchequesreceived" => 1,
            "servicepo" => 1,
            "gritems" => 1,
            "pricelevel" => 1,
            "find" => 1,
            "othernames" => 1,
            "taxcodes" => 1,
            "obalance" => 1,
            "joblist" => 1,
            "joborder" => 1,
            "ftransfer" => 1,
            "sbudget" => 1,
            "lcosting" => 1,
            "itransfer" => 1,
            "sadjust" => 1,
            "fasset" => 1,
            "notification" => 1,
            "employee" => 1,
            "company" => 1,
            "vatdetailreport" => 1,
            "nbtdetailreprot" => 1);
        $userid = $userid;

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_save_1", $data1);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_edit_1", $data1);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_view_1", $data1);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_delete_1", $data1);



        $this->db->where("uname", $userid);
        $this->db->update("useraccount_save_1", $data2);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_edit_1", $data2);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_view_1", $data2);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_delete_1", $data2);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_email_1", $data2);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_print_1", $data2);

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_export_1", $data2);
    }

    public function confirmPer() {
        /* SETTING PERMISSIONS FOR SAVE */
        $userid = $this->input->post("userid");
        $siteListSave = $this->input->post("Add0");
        $siteListEdit = $this->input->post("Edit0");
        $siteListView = $this->input->post("View0");
        $siteListDelete = $this->input->post("Delete0");

        $classListSave = $this->input->post("Add1");
        $classListEdit = $this->input->post("Edit1");
        $classListView = $this->input->post("View1");
        $classListDelete = $this->input->post("Delete1");

        $venderListSave = $this->input->post("Add2");
        $venderListEdit = $this->input->post("Edit2");
        $venderListView = $this->input->post("View2");
        $venderListDelete = $this->input->post("Delete2");

        $customerListSave = $this->input->post("Add3");
        $customerListEdit = $this->input->post("Edit3");
        $customerListView = $this->input->post("View3");
        $customerListDelete = $this->input->post("Delete3");

        $currencyListSave = $this->input->post("Add4");
        $currencyListEdit = $this->input->post("Edit4");
        $currencyListView = $this->input->post("View4");
        $currencyListDelete = $this->input->post("Delete4");

        $repListSave = $this->input->post("Add5");
        $repListEdit = $this->input->post("Edit5");
        $repListView = $this->input->post("View5");
        $repListDelete = $this->input->post("Delete5");

        $chartofaccountsListSave = $this->input->post("Add6");
        $chartofaccountsListEdit = $this->input->post("Edit6");
        $chartofaccountsListView = $this->input->post("View6");
        $chartofaccountsListDelete = $this->input->post("Delete6");

        $setupuserListSave = $this->input->post("Add7");
        $setupuserListEdit = $this->input->post("Edit7");
        $setupuserListView = $this->input->post("View7");
        $setupuserListDelete = $this->input->post("Delete7");

        $itemListSave = $this->input->post("Add8");
        $itemListEdit = $this->input->post("Edit8");
        $itemListView = $this->input->post("View8");
        $itemListDelete = $this->input->post("Delete8");

        $unitListSave = $this->input->post("Add9");
        $unitListEdit = $this->input->post("Edit9");
        $unitListView = $this->input->post("View9");
        $unitListDelete = $this->input->post("Delete9");

        $unitofmeasureListSave = $this->input->post("Add10");
        $unitofmeasureListEdit = $this->input->post("Edit10");
        $unitofmeasureListView = $this->input->post("View10");
        $unitofmeasureListDelete = $this->input->post("Delete10");

        $groupItemSave = $this->input->post("Add11");
        $groupItemEdit = $this->input->post("Edit11");
        $groupItemView = $this->input->post("View11");
        $groupItemDelete = $this->input->post("Delete11");


        $priceLevelSave = $this->input->post("Add12");
        $priceLevelEdit = $this->input->post("Edit12");
        $priceLevelView = $this->input->post("View12");
        $priceLevelDelete = $this->input->post("Delete12");


        $findSave = $this->input->post("Add13");
        $findEdit = $this->input->post("Edit13");
        $findView = $this->input->post("View13");
        $findDelete = $this->input->post("Delete13");


        $othernamesSave = $this->input->post("Add14");
        $othernamesEdit = $this->input->post("Edit14");
        $othernamesView = $this->input->post("View14");
        $othernamesDelete = $this->input->post("Delete14");

        $taxcodeSave = $this->input->post("Add15");
        $taxcodeEdit = $this->input->post("Edit15");
        $taxcodeView = $this->input->post("View15");
        $taxcodeDelete = $this->input->post("Delete15");

        $openigbalanceSave = $this->input->post("Add16");
        $openigbalanceEdit = $this->input->post("Edit16");
        $openigbalanceView = $this->input->post("View16");
        $openigbalanceDelete = $this->input->post("Delete16");

        $joblistSave = $this->input->post("Add17");
        $joblistEdit = $this->input->post("Edit17");
        $joblistView = $this->input->post("View17");
        $joblistDelete = $this->input->post("Delete17");


        $companySave = $this->input->post("Add18");
        $companyEdit = $this->input->post("Edit18");
        $companyView = $this->input->post("View18");
        $companyDelete = $this->input->post("Delete18");


        $employeeSave = $this->input->post("Add19");
        $employeeEdit = $this->input->post("Edit19");
        $employeeView = $this->input->post("View19");
        $employeeDelete = $this->input->post("Delete19");

        $notificationSave = $this->input->post("Add20");
        $notificationEdit = $this->input->post("Edit20");
        $notificationView = $this->input->post("View20");
        $notificationDelete = $this->input->post("Delete20");

        $userDiagnosisSave = $this->input->post("Add21");
        $userDiagnosisEdit = $this->input->post("Edit21");
        $userDiagnosisView = $this->input->post("View21");
        $userDiagnosisDelete = $this->input->post("Delete21");

        // MHP 2022/02/20
        $ItemCatergorySave = $this->input->post("Add22");
        $ItemCatergoryEdit = $this->input->post("Edit22");
        $ItemCatergoryView = $this->input->post("View22");
        $ItemCatergoryDelete = $this->input->post("Delete22");

        $PaymentTermSave = $this->input->post("Add23");
        $PaymentTermEdit = $this->input->post("Edit23");
        $PaymentTermView = $this->input->post("View23");
        $PaymentTermDelete = $this->input->post("Delete23");

        $ChequeBookSave = $this->input->post("Add24");
        $ChequeBookEdit = $this->input->post("Edit24");
        $ChequeBookView = $this->input->post("View24");
        $ChequeBookDelete = $this->input->post("Delete24");

        $ShipmentSave = $this->input->post("Add25");
        $ShipmentEdit = $this->input->post("Edit25");
        $ShipmentView = $this->input->post("View25");
        $ShipmentDelete = $this->input->post("Delete25");

        $ShipViaSave = $this->input->post("Add26");
        $ShipViaEdit = $this->input->post("Edit26");
        $ShipViaView = $this->input->post("View26");
        $ShipViaDelete = $this->input->post("Delete26");

        $CustomerTypeSave = $this->input->post("Add27");
        $CustomerTypeEdit = $this->input->post("Edit27");
        $CustomerTypeView = $this->input->post("View27");
        $CustomerTypeDelete = $this->input->post("Delete27");

        $FixedAssetsSave = $this->input->post("Add28");
        $FixedAssetsEdit = $this->input->post("Edit28");
        $FixedAssetsView = $this->input->post("View28");
        $FixedAssetsDelete = $this->input->post("Delete28");
        // MHP 2022/02/20

        $BOMItemSave = $this->input->post("Add29");
        $BOMItemEdit = $this->input->post("Edit29");
        $BOMItemView = $this->input->post("View29");
        $BOMItemDelete = $this->input->post("Delete29");

        $NotesSave = $this->input->post("Add30");
        $NotesEdit = $this->input->post("Edit30");
        $NotesView = $this->input->post("View30");
        $NotesDelete = $this->input->post("Delete30");

        //END OF MASTER TABLE PERMISSION
//        print_r( $this->emailper[0]->sitelist)        ;
        /* END OF SETTINGS FOR PERMISSIONS FOR SAVE */

        $this->checkUserPerTbl();

        $data1 = array("sitelist" => $siteListSave,
            "classlist" => $classListSave,
            "vendorlist" => $venderListSave,
            "customerlist" => $customerListSave,
            "currencylist" => $currencyListSave,
            "replist" => $repListSave,
            "chartofaccounts" => $chartofaccountsListSave,
//                     "setupuser"=>$setupuserListSave,
            "itemlist" => $itemListSave,
            "unitlist" => $unitListSave,
            "unitofmeasure" => $unitofmeasureListSave,
            "gritems" => $groupItemSave,
            "pricelevel" => $priceLevelSave,
            "find" => $findSave,
            "othernames" => $othernamesSave,
            "taxcodes" => $taxcodeSave,
            "obalance" => $openigbalanceSave,
            "joblist" => $joblistSave,
            "company" => $companySave,
            "employee" => $employeeSave,
            "notification" => $notificationSave,
            "userDiagnosis" => $userDiagnosisSave
        );

        $data2 = array("sitelist" => $siteListEdit,
            "classlist" => $classListEdit,
            "vendorlist" => $venderListEdit,
            "customerlist" => $customerListEdit,
            "currencylist" => $currencyListEdit,
            "replist" => $repListEdit,
            "chartofaccounts" => $chartofaccountsListEdit,
//                     "setupuser"=>$setupuserListEdit,
            "itemlist" => $itemListEdit,
            "unitlist" => $unitListEdit,
            "unitofmeasure" => $unitofmeasureListEdit,
            "gritems" => $groupItemEdit,
            "pricelevel" => $priceLevelEdit,
            "find" => $findEdit,
            "othernames" => $othernamesEdit,
            "taxcodes" => $taxcodeEdit,
            "obalance" => $openigbalanceEdit,
            "joblist" => $joblistEdit,
            "company" => $companyEdit,
            "employee" => $employeeEdit,
            "notification" => $notificationEdit,
            "userDiagnosis" => $userDiagnosisEdit
        );

        $data3 = array("sitelist" => $siteListView,
            "classlist" => $classListView,
            "vendorlist" => $venderListView,
            "customerlist" => $customerListView,
            "currencylist" => $currencyListView,
            "replist" => $repListView,
            "chartofaccounts" => $chartofaccountsListView,
//                     "setupuser"=>$setupuserListView,
            "itemlist" => $itemListView,
            "unitlist" => $unitListView,
            "gritems" => $groupItemView,
            "unitofmeasure" => $unitofmeasureListView,
            "pricelevel" => $priceLevelView,
            "find" => $findView,
            "othernames" => $othernamesView,
            "taxcodes" => $taxcodeView,
            "obalance" => $openigbalanceView,
            "joblist" => $joblistView,
            "company" => $companyView,
            "employee" => $employeeView,
            "notification" => $notificationView,
            "userDiagnosis" => $userDiagnosisView
        );

        $data4 = array("sitelist" => $siteListDelete,
            "classlist" => $classListDelete,
            "vendorlist" => $venderListDelete,
            "customerlist" => $customerListDelete,
            "currencylist" => $currencyListDelete,
            "replist" => $repListDelete,
            "gritems" => $groupItemDelete,
            "chartofaccounts" => $chartofaccountsListDelete,
//                     "setupuser"=>$setupuserListDelete,
            "itemlist" => $itemListDelete,
            "unitlist" => $unitListDelete,
            "unitofmeasure" => $unitofmeasureListDelete,
            "pricelevel" => $priceLevelDelete,
            "find" => $findDelete,
            "othernames" => $othernamesDelete,
            "taxcodes" => $taxcodeDelete,
            "obalance" => $openigbalanceDelete,
            "joblist" => $joblistDelete,
            "company" => $companyDelete,
            "employee" => $employeeDelete,
            "notification" => $notificationDelete,
            "userDiagnosis" => $userDiagnosisDelete
        );
//        print_r($data4);
        $this->db->where("uname", $userid);
        $this->db->update("useraccount_save_1", $data1);
        //echo $this->db->last_query()."<br/><br/>";
        $this->db->where("uname", $userid);
        $this->db->update("useraccount_edit_1", $data2);
        //echo $this->db->last_query()."<br/><br/>";
        $this->db->where("uname", $userid);
        $this->db->update("useraccount_view_1", $data3);
        //echo $this->db->last_query()."<br/><br/>";
        $this->db->where("uname", $userid);
        $this->db->update("useraccount_delete_1", $data4);
        //echo $this->db->last_query()."<br/><br/>";
        $this->confirmPer2();
    }

    public function confirmPer2() {
        $data1 = array();
        $data1 = NULL;
        $userid = $this->input->post("userid");

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("tvtableAdd" . $i);
            if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
            }
        }
        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("tcustableAdd" . $i);
            if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("tbtableAdd" . $i);
            if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("tcomtableAdd" . $i);
            if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("ractableAdd" . $i);
            if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rvtableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rcustableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rsaltableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rptableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 15; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rintableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rbtableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rtxtableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 17; $i++) {
            if(!empty($item)){
            $item = $this->input->post("otherreportsAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            if(!empty($item)){
            $item = $this->input->post("openreportsAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 9; $i++) {
            if(!empty($item)){
            $item = $this->input->post("rcftableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            if(!empty($item)){
            $item = $this->input->post("apptableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            if(!empty($item)){
            $item = $this->input->post("unapptableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 3; $i++) {
            if(!empty($item)){
            $item = $this->input->post("acttableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 4; $i++) {
            if(!empty($item)){
            $item = $this->input->post("postingtableAdd" . $i);
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_save_1", $data1);
        ////echo $this->db->last_query()."<br/><br/>";

        $data1 = array();
        $data1 = NULL;

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("tvtableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("tcustableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("tbtableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("tcomtableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("ractableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("rvtableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("rcustableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rsaltableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rptableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 15; $i++) {
            $item = $this->input->post("rintableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rbtableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rtxtableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 17; $i++) {
            $item = $this->input->post("otherreportsEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("openreportsEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("apptableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rcftableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 3; $i++) {
            $item = $this->input->post("acttableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 4; $i++) {
            $item = $this->input->post("postingtableEdit" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        $this->db->where("uname", $userid);
        $this->db->update("useraccount_edit_1", $data1);

        //echo $this->db->last_query()."<br/><br/>";

        $data1 = array();
        $data1 = NULL;

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("tvtableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("tcustableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("tbtableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("tcomtableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("ractableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("rvtableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("rcustableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rsaltableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rptableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 15; $i++) {
            $item = $this->input->post("rintableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rbtableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rtxtableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 17; $i++) {
            $item = $this->input->post("otherreportsDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("openreportsDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("apptableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rcftableDelete" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 3; $i++) {
            $item = $this->input->post("acttableDelete" . $i);
            if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_delete_1", $data1);
        //echo $this->db->last_query()."<br/><br/>";
        $data1 = array();
        $data1 = NULL;

        for ($i = 0; $i < 5; $i++) {
            $item = $this->input->post("misreportstblView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("tvtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("tcustableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("tbtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("tcomtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("ractableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("rvtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("rcustableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rsaltableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rptableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 15; $i++) {
            $item = $this->input->post("rintableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rbtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rtxtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 17; $i++) {
            $item = $this->input->post("otherreportsView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("openreportsView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("apptableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 20; $i++) {
            $item = $this->input->post("mrtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rcftableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("unapptableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 3; $i++) {
            $item = $this->input->post("acttableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 2; $i++) {
            $item = $this->input->post("budgetreportsView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 1; $i++) {
            $item = $this->input->post("fixedassetreportsView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 14; $i++) {
            $item = $this->input->post("postingreportsView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 4; $i++) {
            $item = $this->input->post("postingtableView" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        $this->db->where("uname", $userid);
        $this->db->update("useraccount_view_1", $data1);
        //echo $this->db->last_query()."<br/><br/>";

        $data1 = array();
        $data1 = NULL;

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("tvtablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("tcustablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("tbtablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("tcomtablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("ractablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("rvtablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("rcustablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rsaltablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rptablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 15; $i++) {
            $item = $this->input->post("rintablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rbtablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rtxtablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 17; $i++) {
            $item = $this->input->post("otherreportsPrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("openreportsPrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rcftablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("apptablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 3; $i++) {
            $item = $this->input->post("acttablePrint" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }



        $this->db->where("uname", $userid);
        $this->db->update("useraccount_print_1", $data1);
        //echo $this->db->last_query()."<br/><br/>";
        $data1 = array();
        $data1 = NULL;

        for ($i = 0; $i < 5; $i++) {
            $item = $this->input->post("misreportstblExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("tvtableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("tcustableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("tbtableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("tcomtableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("ractableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("rvtableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("rcustableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rsaltableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rptableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 15; $i++) {
            $item = $this->input->post("rintableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rbtableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rtxtableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 17; $i++) {
            $item = $this->input->post("otherreportsExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("openreportsExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rcftableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("apptableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 3; $i++) {
            $item = $this->input->post("acttableExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 2; $i++) {
            $item = $this->input->post("budgetreportsExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 1; $i++) {
            $item = $this->input->post("fixedassetreportsExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 14; $i++) {
            $item = $this->input->post("postingreportsExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("nonpostingreportsExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 4; $i++) {
            $item = $this->input->post("customizecompanyandfiancetblExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 4; $i++) {
            $item = $this->input->post("customizevenderreportstblExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 4; $i++) {
            $item = $this->input->post("customizecustomerreportstblExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 1; $i++) {
            $item = $this->input->post("customizestockreportstblExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 1; $i++) {
            $item = $this->input->post("customizebudgetreportstblExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 2; $i++) {
            $item = $this->input->post("customizeaccounttaxesreportstblExport" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        $this->db->where("uname", $userid);
        $this->db->update("useraccount_export_1", $data1);
        //echo $this->db->last_query()."<br/><br/>";

        $data1 = array();
        $data1 = NULL;

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("tvtableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("tcustableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("tbtableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("tcomtableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 8; $i++) {
            $item = $this->input->post("ractableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("rvtableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("rcustableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rsaltableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rptableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 15; $i++) {
            $item = $this->input->post("rintableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }


        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rbtableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 10; $i++) {
            $item = $this->input->post("rtxtableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 17; $i++) {
            $item = $this->input->post("otherreportsEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 6; $i++) {
            $item = $this->input->post("openreportsEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 9; $i++) {
            $item = $this->input->post("rcftableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }
        for ($i = 0; $i < 7; $i++) {
            $item = $this->input->post("apptableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

        for ($i = 0; $i < 3; $i++) {
            $item = $this->input->post("acttableEmail" . $i);
             if(!empty($item)){
            if (strpos($item, "#") > -1) {
                $items = explode("#", $item);
                if (isset($items[0])) {
                    $data1[$items[0]] = $items[1];
                }
            }
        }
        }

//        print_r($data1);

        $this->db->where("uname", $userid);
        // $this->db->update("useraccount_email_1", $data1);
        //echo $this->db->last_query()."<br/><br/>";
        //
//        print_r($data1);
//
    }

    public function checkUserPerTbl2($userid) {
        $userid2 = $this->db->escape($userid);
        $result = $this->db->query("SELECT * FROM useraccount_save_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_save_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_edit_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_edit_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_delete_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_delete_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_view_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_view_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_export_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_export_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_print_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_print_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_email_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_email_1", $data);
        }
    }

    public function checkUserPerTbl() {
        $userid = $this->input->post("userid");
        $userid2 = $this->db->escape($userid);

        $result = $this->db->query("SELECT * FROM useraccount_save_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_save_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_edit_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_edit_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_delete_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_delete_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_view_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_view_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_export_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_export_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_print_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_print_1", $data);
        }

        $result = $this->db->query("SELECT * FROM useraccount_email_1 WHERE uname=$userid2")->num_rows();

        if ($result < 1) {
            $data = array("uname" => $userid);
            $this->db->insert("useraccount_email_1", $data);
        }
    }


    // Ja000705
    public function ActiveData($id) {

        try {

            if ( $this->checkMaxUserLimit()=="T" ) {
                $id = $this->input->post('id');

                $where['id']    =   $id;
                $data           =   array("active"=>1);

                $this->db->update("useracc",$data,$where);

                $this->session->set_flashdata("success_msg", "Successfully Activated.");
            } else {
                $this->session->set_flashdata("error_msg", "Maximum user limit has exceeded.");
            }



        } catch (Exception $exc) {

            if ($exc->getCode() == 500) {

                $this->session->set_flashdata("error_msg", "Unable to Active");
                redirect(base_url('Setup_user_control/update_view/' . $id));

            } else {
                echo $exc->getMessage();
                return FALSE;
            }

        }

    }

    // Ja000705
    public function checkMaxUserLimit(){

        // $res = $this->db->query("SELECT
        //                             COUNT(useracc.id) ,
        //                             max_user_limit,
        //                             IF(COUNT(useracc.id)<pref_other.max_user_limit , 'T', 'N') AS status
        //                         FROM pref_other
        //                         JOIN useracc
        //                         WHERE useracc.active = 1 AND (useracc.userName NOT IN ('super admin','adminDev','adminqa','admin'))")->result();
        // return $res[0]->status;

        $resu = $this->db->query("SELECT COALESCE(COUNT(id),0) AS 'users'
                                FROM useracc
                                WHERE active = 1 AND (userName NOT IN ('super admin','adminDev','adminqa','admin'))")->result();

        $resm = $this->db->query("SELECT COALESCE(max_user_limit,0) AS 'limits' FROM pref_other")->result();

        if($resu[0]->users < $resm[0]->limits){
            return 'T';
        }else{
            return 'N';
        }
    }

}

?>