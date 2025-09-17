<?php

if (!defined('BASEPATH'))
    exit(' Directly  Script Access Not Allowed!.');

/*
 * Developer : Dilan Chathuranga
 * Date : 2015-10-14 
 * main_test/
/*
 * Recoded by Lahiru Attanayaka.
 * March 15,2016
 * 
 * ** */

class Item_List_Model extends CI_Model
{

    public $subItemId;
    public $sub1;
    public $LongAccName;
    public $LongAccNameWithSpace;

    public function __construct()
    {
        parent::__construct();
        $this->subItemId = 0;
    }

    //    private static $itemType= $;
    public function getItemList()
    {

        $res    =   $this->db->select("e1.id,e1.itemName,e1.fixassID,e1.subName2,e1.percost,e1.perDescription,e1.itemType,e1.perAccount,e1.blacklisted,
                                    e2.salesAccount,e2.inventyAccount,e2.salesPrice,e2.salesDescription")
            ->from('edititemlist1 e1')
            ->join('edititemlist2 e2', 'e2.id=e1.id')
            ->where('blacklisted', 0)
            ->order_by('e1.subName2')
            ->get()
            ->result();

        //        $res = $this->db->query("CALL on_hand_for_list")->result();
        /* $res = $this->db->query("CALL on_hand_for_list_unblock")->result();
        $this->db->free_db_resource();*/
        return $res;
    }

    public function getItemListByName($item)
    {
        return $this->db->query("SELECT 
                                        e1.id,
                                        e1.itemName,
                                        e1.fixassID,
                                        e1.subName2,
                                        e1.percost,
                                        e1.perDescription,
                                        e1.itemType,
                                        e1.perAccount,
                                        e2.salesAccount,
                                        e2.inventyAccount,
                                        e2.salesPrice,
                                        e2.salesDescription 
                                        FROM edititemlist1 e1
                                        LEFT JOIN edititemlist2 e2 ON e2.id=e1.id
                                        WHERE blacklisted = '0'
                                        AND e1.subName2 = '$item'")->result();
    }

    public function item_sub_item($id)
    {
        return $this->db->query("SELECT * FROM edititemlist1 WHERE subtimeOF=" . $this->db->escape($id))->result();
    }

    public function getItemCategories()
    {
        return $this->db->query("SELECT * FROM item_cat WHERE catName!=''")->result();
    }

    public function getItemList_blocked()
    {

        //        $res= $this->db->query("CALL on_hand_for_list")->result();
        $res = $this->db->query("CALL on_hand_for_list_blockd")->result();
        $this->db->free_db_resource();
        return $res;
    }


    public function getAllItemsList()
    {

        $res    =   $this->db->select("e1.id,e1.itemName,e1.fixassID,e1.subName2,e1.percost,e1.perDescription,e1.itemType,e1.perAccount,e1.blacklisted,
                                    e2.salesAccount,e2.inventyAccount,e2.salesPrice,e2.salesDescription")
            ->from('edititemlist1 e1')
            ->join('edititemlist2 e2', 'e2.id=e1.id')
            ->order_by('e1.subName2')
            ->get()
            ->result();

        //        $res = $this->db->query("CALL on_hand_for_list")->result();
        /* $res = $this->db->query("CALL on_hand_for_list_unblock")->result();
        $this->db->free_db_resource();*/
        return $res;
    }


    public function get_inven_items()
    {
        $res = $this->db->query("CALL on_hand_for_listInventory_unblock")->result();
        $this->db->free_db_resource();
        return $res;
    }
    public function get_service_items()
    {
        $res = $this->db->query("CALL on_hand_for_listInventory_unblock")->result();
        $this->db->free_db_resource();
        return $res;
    }
    public function get_Ninven_items()
    {
        $res = $this->db->query("CALL on_hand_for_listInventory_unblock")->result();
        $this->db->free_db_resource();
        return $res;
    }
    public function get_inven_items_blockd()
    {
        $res = $this->db->query("CALL on_hand_for_listInventory_block")->result();
        $this->db->free_db_resource();
        return $res;
    }
    //    public function getAVGItem(){
    //        $res = $this->db->query("CALL on_hand_for_listInventory_unblock")->result();
    //        $this->db->free_db_resource();
    //        $itemCount = count($res);
    ////        print_r($res[0]->Item_Name);
    //        $avGItem =array();
    //        for ($i=0; $i< $itemCount; $i++){
    //
    //            array_push($avGItem,$this->getAvgCost($res[$i]->Item_Name));
    //        }
    //
    //        return $avGItem;
    //    }

    public function get_assemble_items()
    {
        $res = $this->db->query("CALL on_hand_for_listInventory_unblock")->result();
        $this->db->free_db_resource();
        return $res;
    }

    public function getItemOnHand($itemName)
    {
        $itemName = $this->db->escape($itemName);

        // $res = $this->db->query("CALL on_hand_for_selected_item(".$itemName.")")->result(); // WC ITEM NAME COLUMN ISSUE
        $res = $this->db->query("CALL on_hand_for_selected_item_2(".$itemName.")")->result(); // MHP 2022/02/24
        
        $this->db->free_db_resource();
        return $res;
    }

    public function getSiteList()
    {
        return $this->db->query("SELECT * FROM site WHERE active=1")->result();
    }

    public function getUnitList()
    {
        return $this->db->query("SELECT * FROM unit")->result();
    }

    public function getUnitMList()
    {
        return $this->db->query("SELECT * FROM unit_mearsure1 ")->result();
    }

    public function getClassList()
    {
        return $this->db->query("SELECT * FROM classlist")->result();
    }

    public function getVenderList()
    {
        return $this->db->query("SELECT * FROM customerlist1")->result(); //customerlist1 means load the All Venders
    }

    public function getChartOfAccList()
    {
        return $this->db->query("SELECT * FROM chartaccount")->result();
    }

    public function getsubItem()
    {
        return $this->db->query('SELECT subName2 FROM edititemlist1')->result();
    }

    public function getBill_OtherDetails()
    {
        $sbName2 = $this->input->post('cmbSelectVal');
        $result = $this->db->query("Select * From edititemlist1 Where subName2='$sbName2'")->result();

        echo json_encode($result);
    }

    public function GetselectUpdate($id)
    {
        //        $id=$this->input->post('id_areaList');
        //        exit($id );
        $res = $this->db->query("SELECT * FROM edititemlist1 WHERE `id`='$id'")->result();
        //       echo "<pre>";
        //       print_r($res);
        //       exit();
        return $res;
    }

    public function GetselectUpdateList3($id)
    {
        //        $id=$this->input->post('id_areaList');
        //        exit($id );
        return $this->db->query("SELECT * FROM edititemlist3 WHERE `id`='$id'")->result();
    }

    public function GetselectUpdateList2($id)
    {
        //        $id=$this->input->post('id_areaList');
        //        exit($id );
        return $this->db->query("SELECT * FROM edititemlist2 WHERE `id`='$id'")->result();
    }

    public function setItems()
    {

        $chkBox = $this->input->post('check12');
        $this->sub1 = 'Y';
        if (isset($chkBox) && $chkBox == 'check') {
            //            echo "<pre>";  echo 'ok'; exit();
            //            $LongSubAccName = $this->input->post('subItemOf');
            $AccName = $this->input->post('name');
            $subItem = $this->input->post('subItemOf');
            //            echo "<pre>";  echo $subItem; exit();
            $res = $this->db->query("SELECT id, subName,subName2 FROM edititemlist1 WHERE subName2='$subItem'")->result();
            if (!empty($res)) {
                //                echo "<pre>";
                //                echo 'ok st res';
                //                exit();
                $this->subItemId = $res[0]->id;
                //                 echo "<pre>";  echo $a; exit();
                $LongSubAccName = $res[0]->subName2;

                if (strlen($LongSubAccName) > 0) {
                    $NOColuns = substr_count($LongSubAccName, ':');
                    $this->LongAccNameWithSpace = $AccName;

                    for ($a = 0; $NOColuns >= $a; $a++) {
                        if ($a < 7) {
                            $this->LongAccNameWithSpace = "      " . $this->LongAccNameWithSpace;
                        } else {
                        }
                    }
                    $this->LongAccName = $LongSubAccName . ":" . $AccName;

                    $this->db->trans_start();

                    $this->Save_Clear();
                    return $this->db->trans_complete();
                }
            }
        } else {
            $this->sub1 = 'N';
            $this->LongAccName = $this->input->post('name');
            $this->LongAccNameWithSpace = $this->input->post('name');
            $this->db->trans_start();
            $this->Save_Clear();
            return $this->db->trans_complete();
        }
    }

    public function updateItem()
    {

        $chkBox = $this->input->post('check12');
        //        $this->sub1 = 'Y';
        if (isset($chkBox) && $chkBox == 'check') {
            //            echo "<pre>";  echo 'ok'; exit();
            $this->sub1 = 'Y';
            //            $LongSubAccName = $this->input->post('subItemOf');
            $AccName = $this->input->post('name');
            $subItem = $this->input->post('subItemOf');
            //            echo "<pre>";  echo $subItem; exit();
            $res = $this->db->query("SELECT id, subName,subName2 FROM edititemlist1 WHERE subName2='$subItem'")->result();
            if (!empty($res)) {
                //                echo "<pre>";
                //                echo 'ok st res';
                //                exit();
                $this->subItemId = $res[0]->id;
                //                 echo "<pre>";  echo $a; exit();
                $LongSubAccName = $res[0]->subName2;

                if (strlen($LongSubAccName) > 0) {
                    $NOColuns = substr_count($LongSubAccName, ':');
                    $this->LongAccNameWithSpace = $AccName;

                    for ($a = 0; $NOColuns >= $a; $a++) {
                        if ($a < 7) {
                            $this->LongAccNameWithSpace = "      " . $this->LongAccNameWithSpace;
                        } else {
                        }
                    }
                    $this->LongAccName = $LongSubAccName . ":" . $AccName;

                    $this->db->trans_start();
                    try {
                        echo "AA";
                        $this->Save_Update();
                    } catch (Exception $e) {
                        echo "A";
                        echo $e->getMessage();
                    }

                    return $this->db->trans_complete();
                }
            }
        } else {
            $this->sub1 = 'N';
            $this->LongAccName = $this->input->post('name');
            $this->LongAccNameWithSpace = $this->input->post('name');
            $this->db->trans_start();
            try {
                echo "AA";
                $this->Save_Update();
            } catch (Exception $e) {

                echo $e->getMessage();
            }
            return $this->db->trans_complete();
        }
    }

    public function Save_Update()
    {
        $id1 = $this->input->post('id');
        $subof = $this->input->post('subItemOf');
        //        $this->subItemId = ($subof == '' ?"":$this->subItemId);
        //                 echo "<pre>";  echo $this->subItemId; exit();
        $a = $this->subItemId;

        $tax = $this->input->post('tax_rate');
        $itemType = $this->input->post('Item_type');
        $discount1 = 0;
        $tax_rat = 0;

        if ($itemType == 'Discount') {
            if ($tax == "") {
                $discount1 = 0;
                $tax_rat = 0;
            } else {
                $discount1 = $tax;
            }
        } else {
            if ($tax == "") {
                $discount1 = 0;
                $tax_rat = 0;
            } else {
                $tax_rat = $tax;
            }
        }

        $Unit_Of_Measure = $this->input->post('Unit_Of_Measure');
        if(empty($Unit_Of_Measure) || $Unit_Of_Measure==""){$Unit_Of_Measure=NULL;}

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        $data1 = array(
            //            'itemType' => $this->input->post('Item_type'),
            'itemName' => $this->input->post('name'),
            'subtimeOF' => $a,
            'manuPatNo' => $this->input->post('code'),
            'unitOfMesher' => $Unit_Of_Measure,
            'perDescription' => $this->input->post('PurDescription'),
            'tax_rate' => $tax_rat,
            'tax_agency' => $this->input->post('taxAgency'),
            'discount' => $discount1,
            'percost' => $this->input->post('percost'),
            'perAccount' => $this->input->post('peraccount'),
            'perVender' => $this->input->post('purVendr'),
            'itemCat' => $this->input->post('catName'),
            'onHand' => 0,
            'sub' => $this->sub1,
            'subName' => $this->LongAccNameWithSpace,
            'subName2' => $this->LongAccName,
            'class' => $this->input->post('class1'),
            'site' => $site,
            'serialized' => $this->input->post('serialized'),
            'create_user' => $_SESSION['session_user_data']['userName'],
            'create_time' => date('Y-m-d H:i:s'),
        );
        $where['id'] = $id1;

        $this->db->update('edititemlist1', $data1, $where);
        //        $id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $this->input->post('name'),
            'salesDescription' => $this->input->post('saledescription'),
            'salesPrice' => $this->input->post('SalePrice'),
            'salesDis' => $this->input->post('saledescountCODE'),
            'salesTax' => $this->input->post('taxCode'),
            'salesAccount' => $this->input->post('saleseAccount'),
            'inventyAccount' => $this->input->post('assetAccount'),
            'inventaryLable' => $this->input->post('reOrder_pointMin'),
            'Reorder_Max' => $this->input->post('reOrder_pointMax'),
            //            'id' => $id1,
        );
        $where['id'] = $id1;
        $r = $this->db->query("SELECT * FROM `edititemlist2` WHERE `id`=$id1 ")->result();
        if (!count($r) > 0) {
            $data_save = array(
                'id' => $id1,
                'itemName' => $this->input->post('name'),
                'salesDescription' => $this->input->post('saledescription'),
                'salesPrice' => $this->input->post('SalePrice'),
                'salesDis' => $this->input->post('saledescountCODE'),
                'salesTax' => $this->input->post('taxCode'),
                'salesAccount' => $this->input->post('saleseAccount'),
                'inventyAccount' => $this->input->post('assetAccount'),
                'inventaryLable' => $this->input->post('reOrder_pointMin'),
                'Reorder_Max' => $this->input->post('reOrder_pointMax'),
                //            'id' => $id1,
            );
            $this->db->insert('edititemlist2', $data_save);
        } else {

            $this->db->update('edititemlist2', $data2, $where);
        }

        $data3 = array(
            //            'id' => $id1,
            'item_category' => $this->input->post('itemCategory'),
            'main_type' => $this->input->post('maintype'),
            'batch' => $this->input->post('batch'),
            'Sales_account' => $this->input->post('saleseAccount'),
            'return_account' => $this->input->post('returnAccount'),
            'hs_code' => $this->input->post('hs_code'),
            'valuation' => $this->input->post('valuation'),
            'packing' => $this->input->post('packing'),
        );
        $r2 = $this->db->query("SELECT * FROM `edititemlist3` WHERE `id`=$id1 ")->result();
        if (!count($r2) > 0) {
            $data_save2 = array(
                'id' => $id1,
                'item_category' => $this->input->post('itemCategory'),
                'main_type' => $this->input->post('maintype'),
                'batch' => $this->input->post('batch'),
                'Sales_account' => $this->input->post('saleseAccount'),
                'return_account' => $this->input->post('returnAccount'),
                'hs_code' => $this->input->post('hs_code'),
                'valuation' => $this->input->post('valuation'),
                'packing' => $this->input->post('packing'),
                //            'id' => $id1,
            );
            $this->db->insert('edititemlist3', $data_save2);
        } else {
            $where['id'] = $id1;
            $this->db->update('edititemlist3', $data3, $where);
        }
    }

    public function Save_Clear()
    {
        $subof = $this->input->post('subItemOf');
        //        $this->subItemId = ($subof == '' ?"":$this->subItemId);
        //                 echo "<pre>";  echo $this->subItemId; exit();
        $a = $this->subItemId;

        $tax = $this->input->post('tax_rate');
        $itemType = $this->input->post('Item_type');
        $discount1 = 0;
        $tax_rat = 0;

        if ($itemType == 'Discount') {
            if ($tax == "") {
                $discount1 = 0;
                $tax_rat = 0;
            } else {
                $discount1 = $tax;
            }
        } else {
            if ($tax == "") {
                $discount1 = 0;
                $tax_rat = 0;
            } else {
                $tax_rat = $tax;
            }
        }

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}


        $data1 = array(
            'itemType' => $this->input->post('Item_type'),
            'itemName' => $this->input->post('name'),
            'subtimeOF' => $a,
            'manuPatNo' => $this->input->post('code'),
            'unitOfMesher' => $this->input->post('Unit_Of_Measure'),
            'perDescription' => $this->input->post('PurDescription'),
            'tax_rate' => $tax_rat,
            'tax_agency' => $this->input->post('taxAgency'),
            'discount' => $discount1,
            'percost' => $this->input->post('percost'),
            'perAccount' => $this->input->post('peraccount'),
            'perVender' => $this->input->post('purVendr'),
            'itemCat' => $this->input->post('catName'),
            'onHand' => 0,
            'sub' => $this->sub1,
            'subName' => $this->LongAccNameWithSpace,
            'subName2' => $this->LongAccName,
            'class' => $this->input->post('class1'),
            'site' => $site,
            'serialized' => $this->input->post('serialized'),
            'create_user' => $_SESSION['session_user_data']['userName'],
            'create_time' => date('Y-m-d H:i:s'),
        );

        $this->db->insert('edititemlist1', $data1);
        $id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $this->input->post('name'),
            'salesDescription' => $this->input->post('saledescription'),
            'salesPrice' => $this->input->post('SalePrice'),
            'salesDis' => $this->input->post('saledescountCODE'),
            'salesTax' => $this->input->post('taxCode'),
            'salesAccount' => $this->input->post('saleseAccount'),
            'inventyAccount' => $this->input->post('assetAccount'),
            'inventaryLable' => $this->input->post('reOrder_pointMin'),
            'Reorder_Max' => $this->input->post('reOrder_pointMax'),
            'id' => $id,
        );
        $this->db->insert('edititemlist2', $data2);

        $data3 = array(
            'id' => $id,
            'item_category' => $this->input->post('itemCategory'),
            'main_type' => $this->input->post('maintype'),
            'batch' => $this->input->post('batch'),
            'Sales_account' => $this->input->post('saleseAccount'),
            'return_account' => $this->input->post('returnAccount'),
            'hs_code' => $this->input->post('hs_code'),
            'valuation' => $this->input->post('valuation'),
            'packing' => $this->input->post('packing'),
        );
        $this->db->insert('edititemlist3', $data3);
    }

    //End save_clear Function 
    //
    //    public function getSubCmbDataWithSpace() {
    //        $selectItem = $this->input->post('itemType');
    //        $result = $this->db->query("SELECT id, subName,subName2 FROM edititemlist1 WHERE itemType='$selectItem'
    //                            ORDER BY itemType, 
    //                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
    //                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
    //                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
    //                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
    //                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
    //                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
    //                            SUBSTRING_INDEX(subName2, ':', 6) ASC ")->result();
    //
    //        echo json_encode($result);
    //    }

    public function getAccountCmbDataWithSpace()
    {
        $result = $this->db->query("SELECT id, subName,subName2 FROM chartaccount
                            ORDER BY accountType, 
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC ")->result();

        echo json_encode($result);
    }

    public function getBillItemComboWithSpace()
    {
        $result = $this->db->query("SELECT id, subName,subName2 FROM edititemlist1
                            ORDER BY itemType, 
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC ")->result();

        echo json_encode($result);
        //         echo "<pre>";         print_r($result); exit();
    }

    public function getsetChartOfAccount()
    {
        $result = $this->db->query("SELECT id, subName,subName2 FROM chartaccount
                            ORDER BY accountType, 
                            SUBSTRING_INDEX(subName2, ':', 0) ASC,
                            SUBSTRING_INDEX(subName2, ':', 1) ASC,
                            SUBSTRING_INDEX(subName2, ':', 2) ASC,
                            SUBSTRING_INDEX(subName2, ':', 3) ASC,
                            SUBSTRING_INDEX(subName2, ':', 4) ASC,
                            SUBSTRING_INDEX(subName2, ':', 5) ASC,
                            SUBSTRING_INDEX(subName2, ':', 6) ASC ")->result();

        echo json_encode($result);
        //         echo "<pre>";         print_r($result); exit();
    }

    function getSubCmbData_update()
    {

        $selectedType = $this->input->post('selectText');
        //$accType=$this->input->post('AcName');
        $accName = $this->input->post('AcName');
        //        $currency = $this->input->post('Curr');
        //        echo $selected;        exit();
        // $res=  $this->db->query("SELECT  subName,  subName2,   LENGTH(subName2) - LENGTH(REPLACE(subName2, ":", "")) AS `number`,  currency FROM chartaccount WHERE accountType= ".$accType.' AND NOT accountName='.$accName.' HAVING `number`<4 AND `currency` ='. $currency ." ORDER BY SUBSTRING_INDEX(subName2 ,":",0) ASC, SUBSTRING_INDEX(subName2 ,":",1) ASC,  SUBSTRING_INDEX(subName2 ,":",2) ASC,    SUBSTRING_INDEX(subName2 ,":",3) ASC ,  SUBSTRING_INDEX(subName2 ,":",4) ASC")->result();
        //        $res=  $this->db->query('SELECT  subName,  subName2,   LENGTH(subName2) - LENGTH(REPLACE(subName2, ":", "")) AS `number`,  currency FROM chartaccount WHERE accountType= '.$accType.'  HAVING `number`<4 ORDER BY SUBSTRING_INDEX(subName2 ,":",0) ASC, SUBSTRING_INDEX(subName2 ,":",1) ASC,  SUBSTRING_INDEX(subName2 ,":",2) ASC,    SUBSTRING_INDEX(subName2 ,":",3) ASC ,  SUBSTRING_INDEX(subName2 ,":",4) ASC')->result();
        //        $res=  $this->db->query("SELECT  subName,  subName2,    currency FROM chartaccount WHERE accountType = '$accType'")->result();

        $res = $this->db->query("SELECT 
                                        subName, 
                                        subName2, 
                                        LENGTH(subName2) - LENGTH(REPLACE(subName2, ':', '')) AS `number`,
                                        currency 
                                        FROM chartaccount WHERE accountType='$selectedType' AND NOT accountName='$accName' 
                                        HAVING `number`<4 
                                        ORDER BY SUBSTRING_INDEX(subName2 ,':',0) ASC,
                                        SUBSTRING_INDEX(subName2 ,':',1) ASC, 
                                        SUBSTRING_INDEX(subName2 ,':',2) ASC, 
                                        SUBSTRING_INDEX(subName2 ,':',3) ASC , 
                                        SUBSTRING_INDEX(subName2 ,':',4) ASC")->result();


        echo json_encode($res);
        //         echo '<PRE>';        print_r( $res->result());        exit();
    }

    /*
     * Updated By Lahiru Attanayaka.
     * March 16 ,2016
     *  
     * ** */

    public function getsub($id)
    {
        $sub['data'] = $this->get_item_by_id($id);
        //        echo "<pre>";
        //        print_r($sub);
        //        exit('exit!');
        $subid = $sub['data'][0]->subtimeOF;
        $result = $this->get_item_by_id($subid);
        //        echo "<pre>";
        //        print_r($result);
        //        exit('exit!');
        return $result;
    }

    public function get_item_by_id($id)
    {
        $res = $this->db->query("SELECT * FROM `edititemlist1` WHERE `id`='$id'")->result();
        return $res;
    }

    public function submitForm_service()
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $rate = $this->input->post('rate');
        $sub = $this->input->post('subItemOf1');
        $check = $this->input->post('check_box1');
        $desc = $this->input->post('desc');
        $acc = $this->input->post('acc');
        $subname = $this->get_item_by_id($sub);
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');

        $um = $this->input->post('Unit_Of_Measure');
        if(empty($um) || $um==""){$um=NULL;}

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        //       echo "<pre>";
        //       print_r($subn);
        //        exit();
        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Service',
                'unitOfMesher' => $um,
                'subtimeOF' => $sub,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'create_user' => $user,
                'create_time' => $time,
                'site' => $site,
                'sub' => 'y'
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Service',
                'unitOfMesher' => $um,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'create_user' => $user,
                'create_time' => $time,
                'subName' => $name,
                'subName2' => $name,
                'site' => $site,
            );
        }
        try {
            $rr2 = $this->db->insert('edititemlist1', $data1);
        } catch (Exception $exc) {
            echo "t1<br>" . $exc->getMessage();
            exit('error');
        }

        $id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist2', $data2);
        } catch (Exception $exc) {
            echo "t2<br>" . $exc->getMessage();
            exit('error');
        }

        $data3 = array(
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist3', $data3);
        } catch (Exception $exc) {
            echo "t3<br>" . $exc->getMessage();
            exit('error');
        }


        return $this->db->trans_complete();
    }

    public function submitForm_discount()
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $rate = $this->input->post('rate');
        $sub = $this->input->post('subItemOf1');
        $check = $this->input->post('check_box1');
        $desc = $this->input->post('desc');
        $acc = $this->input->post('acc');
        $subname = $this->get_item_by_id($sub);
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        //       echo "<pre>";
        //       print_r($subn);
        //        exit();
        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Discount',
                'subtimeOF' => $sub,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'create_user' => $user,
                'create_time' => $time,
                'site' => $site,
                'sub' => 'y'
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Discount',
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'create_user' => $user,
                'create_time' => $time,
                'subName' => $name,
                'subName2' => $name,
                'site' => $site,
            );
        }
        try {
            $rr2 = $this->db->insert('edititemlist1', $data1);
        } catch (Exception $exc) {
            echo "t1<br>" . $exc->getMessage();
            exit('error');
        }

        $id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist2', $data2);
        } catch (Exception $exc) {
            echo "t2<br>" . $exc->getMessage();
            exit('error');
        }

        $data3 = array(
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist3', $data3);
        } catch (Exception $exc) {
            echo "t3<br>" . $exc->getMessage();
            exit('error');
        }


        return $this->db->trans_complete();
    }

    public function submitForm_Inventory()
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $rate = $this->input->post('rate');
        $part = $this->input->post('code');
        $sub = $this->input->post('subItemOf2');
        $check = $this->input->post('check_box2');

        $um = $this->input->post('Unit_Of_Measure');
        if(empty($um) || $um==""){$um=NULL;}

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        $class = $this->input->post('class1');
        $desc = $this->input->post('PurDescription'); //$acc    = $this->input->post('acc');
        $subname = $this->get_item_by_id($sub);
        $subn = $subname[0]->subName2 . ': ' . $name;
        $cost = $this->input->post('percost');
        $pur_acc = $this->input->post('costAccount');
        $pur_ven = $this->input->post('purVendr');
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');
        $onhand = $this->input->post('onhand');
        $imgname = date('Y-m-d') . preg_replace('/\s+/', '_', $name) . preg_replace('/\s+/', '_', $_FILES['filePhoto']['name']);

        $itemcat    =   $this->input->post('catName');

        if (empty($itemcat)) {
            $itemcat = null;
        }

        if ($check === 'check') {
            $data1 = array(
                'manuPatNo' => $part,
                'unitOfMesher' => $um,
                'perDescription' => $desc,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                'perAccount' => $pur_acc,
                'perVender' => $pur_ven,
                'onHand' => $onhand,
                'sub' => 'Y',
                'class' => $class,
                'site' => $site,
                'create_user' => $user,
                'create_time' => $time,
                'Image' => $imgname,
                'itemName' => $name,
                'itemCat' => $itemcat,
                'itemType' => 'Inventory Part',
                'subtimeOF' => $sub,
                'serialized' => $this->input->post('serialized'),
                'subName' => '      ' . $name,
                'subName2' => $subn
            );
        } else {
            $data1 = array(
                'manuPatNo' => $part,
                'unitOfMesher' => $um,
                'perDescription' => $desc,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                'perAccount' => $pur_acc,
                'perVender' => $pur_ven,
                'onHand' => $onhand,
                'sub' => 'N',
                'class' => $class,
                'site' => $site,
                'create_user' => $user,
                'create_time' => $time,
                'Image' => $imgname,
                'itemName' => $name,
                'itemCat' => $itemcat,
                'serialized' => $this->input->post('serialized'),
                'itemType' => 'Inventory Part',
                'subName' => $name,
                'subName2' => $name
            );
        }
        try {
            $rr2 = $this->db->insert('edititemlist1', $data1);
        } catch (Exception $exc) {
            echo "t1<br>" . $exc->getMessage();
            exit('error');
        }

        $id = $this->db->insert_id();

        $desc2 = $this->input->post('saledescription');
        $sale = $this->input->post('SalePrice');
        $asset = $this->input->post('assetAccount');
        $income = $this->input->post('incomeAccount');
        $reorder = $this->input->post('reOrder_pointMax');
        $reordermin = $this->input->post('reOrder_pointMin');
        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc2,
            'salesPrice' => preg_replace("/([^0-9\\.])/i", "", $sale),
            'id' => $id,
            'salesAccount' => $income,
            'inventyAccount' => $asset,
            'Reorder_Max' => preg_replace("/([^0-9\\.])/i", "", $reorder),
            'onHand' => preg_replace("/([^0-9\\.])/i", "", $$onhand),
            'inventaryLable' => preg_replace("/([^0-9\\.])/i", "", $reordermin)
        );
        try {
            $rr2 = $this->db->insert('edititemlist2', $data2);
        } catch (Exception $exc) {
            echo "t2<br>" . $exc->getMessage();
            exit('error');
        }

        $data3 = array(
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist3', $data3);
        } catch (Exception $exc) {
            echo "t3<br>" . $exc->getMessage();
            exit('error');
        }


        return $this->db->trans_complete();
    }

    public function submitForm_NVentory()
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $rate = $this->input->post('rate');
        $sub = $this->input->post('subItemOf3');
        $check = $this->input->post('check_box3');
        $desc = $this->input->post('desc');
        $acc = $this->input->post('acc');
        $subname = $this->get_item_by_id($sub);
        $part = $this->input->post('part');
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');

        $um = $this->input->post('Unit_Of_Measure');
        if(empty($um) || $um==""){$um=NULL;}

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        //       echo "<pre>";
        //       print_r($subn);
        //        exit();
        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'manuPatNo' => $part,
                'unitOfMesher' => $um,
                'itemType' => 'Non-Inventory Part',
                'subtimeOF' => $sub,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'create_user' => $user,
                'create_time' => $time,
                'site' => $site,
                'sub' => 'Y'
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'manuPatNo' => $part,
                'unitOfMesher' => $um,
                'itemType' => 'Non-Inventory Part',
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'create_user' => $user,
                'create_time' => $time,
                'subName' => $name,
                'subName2' => $name,
                'site' => $site,
            );
        }
        try {
            $rr2 = $this->db->insert('edititemlist1', $data1);
        } catch (Exception $exc) {
            //            echo "t1<br>" . $exc->getMessage();
            //            exit('error');
            return false;
        }

        $id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist2', $data2);
        } catch (Exception $exc) {
            echo "t2<br>" . $exc->getMessage();
            exit('error');
        }

        $data3 = array(
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist3', $data3);
        } catch (Exception $exc) {
            echo "t3<br>" . $exc->getMessage();
            exit('error');
        }


        return $this->db->trans_complete();
    }

    public function submitForm_Assembly()
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $sub = $this->input->post('subItemOf5');
        $check = $this->input->post('check_box5');
        $desc = $this->input->post('desc');
        $um = $this->input->post('Unit_Of_Measure');
        $subname = $this->get_item_by_id($sub);
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');
        $cost = $this->input->post('cost');
        $sale = $this->input->post('sale');
        $onhand = $this->input->post('onhand');
        $asset = $this->input->post('assetAccount');
        $costacc = $this->input->post('costAccount');
        $income = $this->input->post('incomeAccount');
        $rows = $this->input->post('rows');
        $reordermin = $this->input->post('reOrder_pointMin');
        $reordermax = $this->input->post('reOrder_pointMax');
        $totalcst = $this->input->post('total_all');

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        //       echo "<pre>";
        //       print_r($subn);
        //        exit();
        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'unitOfMesher' => $um,
                'itemType' => 'Assemble',
                'subtimeOF' => $sub,
                'onHand' => $onhand,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                'perAccount' => $costacc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'create_user' => $user,
                'site' => $site,
                'create_time' => $time,
                'sub' => 'Y'
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'unitOfMesher' => $um,
                'itemType' => 'Assemble',
                'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                'perAccount' => $costacc,
                'create_user' => $user,
                'create_time' => $time,
                'subName' => $name,
                'subName2' => $name,
                'site' => $site,
                'onHand' => $onhand,
            );
        }
        try {
            $rr2 = $this->db->insert('edititemlist1', $data1);
        } catch (Exception $exc) {
            echo "t1<br>" . $exc->getMessage();
            exit('error');
        }

        $id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
            'salesPrice' => $sale,
            'id' => $id,
            'salesAccount' => $income,
            'inventyAccount' => $asset,
            'Reorder_Max' => $reordermax,
            'onHand' => $onhand,
            'inventaryLable' => $reordermin
        );
        try {
            $rr2 = $this->db->insert('edititemlist2', $data2);
        } catch (Exception $exc) {
            echo "t2<br>" . $exc->getMessage();
            exit('error');
        }

        $data3 = array(
            'id' => $id,
        );
        try {
            $rr2 = $this->db->insert('edititemlist3', $data3);
        } catch (Exception $exc) {
            echo "t3<br>" . $exc->getMessage();
            exit('error');
        }

        for ($i = 0; $i <= $rows; $i++) {
            $item = $this->input->post('item' . $i);
            $des = $this->input->post('desc' . $i);
            $cost_item = $this->input->post('cost' . $i);
            $qtyy = $this->input->post('qtyy' . $i);
            $total = $this->input->post('tots' . $i);
            $subname = $this->get_item_by_id($item);
            $onhand = $subname[0]->onHand;

            $data_arr = array(
                'mainItem' => $id,
                'assembly' => $item,
                'onhand' => $onhand,
                'qty' => preg_replace("/([^0-9\\.])/i", "", $qtyy),
                'total' => preg_replace("/([^0-9\\.])/i", "", $total),
                'cost' => preg_replace("/([^0-9\\.])/i", "", $cost_item)
            );
            try {
                $rr2 = $this->db->insert('assemblyitems', $data_arr);
            } catch (Exception $exc) {
                echo "t4<br>" . $exc->getMessage();
                exit('error');
            }
        }

        return $this->db->trans_complete();
    }

    public function getService_data()
    {
        $result = $this->db->query("SELECT * FROM edititemlist1 WHERE itemType='Service'")->result();
        return $result;
    }

    public function getData_assemble()
    {
        $id = $this->input->post('id');
        $result = $this->db->query("SELECT * FROM edititemlist1 WHERE id='$id'")->result();
        //echo "<pre>";print_r($result);exit(); 
        echo json_encode($result);
    }

    public function getNinventory_data()
    {
        $result = $this->db->query("SELECT * FROM edititemlist1 WHERE itemType='Non-Inventory Part'")->result();
        return $result;
    }

    public function getInventory_data()
    {
        $result = $this->db->query("SELECT * FROM edititemlist1 WHERE itemType='Inventory Part'")->result();
        return $result;
    }

    public function getAssemble_data()
    {
        $result = $this->db->query("SELECT * FROM edititemlist1 WHERE itemType='Assemble'")->result();
        return $result;
    }

    public function getcoa_cogs_data()
    {
        $result = $this->db->query("SELECT * FROM chartaccount WHERE accountType='Cost of Goods Sold'")->result();
        return $result;
    }

    public function getcoa_assets_data()
    {
        $result = $this->db->query("SELECT * FROM chartaccount WHERE accountType='Other Current Asset' OR accountType='Inventory'")->result();
        return $result;
    }

    public function getcoa_income_data()
    {
        $result = $this->db->query("SELECT * FROM chartaccount WHERE accountType='Income'")->result();
        return $result;
    }

    public function updateForm_service($id)
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $rate = $this->input->post('rate');
        $sub = $this->input->post('subItemOf1');
        $check = $this->input->post('check_box1');
        $desc = $this->input->post('desc');
        $acc = $this->input->post('acc');
        $subname = $this->get_item_by_id($sub);
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');

        $Unit_Of_Measure = $this->input->post('Unit_Of_Measure');
        if(empty($Unit_Of_Measure) || $Unit_Of_Measure==""){$Unit_Of_Measure=NULL;}

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Service',
                'subtimeOF' => $sub,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'up_user' => $user,
                'up_time' => $time,
                'site' => $site,
                'sub' => 'y',
                'unitOfMesher'=> $Unit_Of_Measure
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Service',
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'up_user' => $user,
                'up_time' => $time,
                'site' => $site,
                'subName' => $name,
                'subName2' => $name,
                'unitOfMesher'=> $Unit_Of_Measure
            );
        }
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist1', $data1);
            //$rr2 = $this->db->insert('edititemlist1',$data1);
        } catch (Exception $exc) {
            return "Foreign key error";
        }

        //$id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
        );
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist2', $data2);
            //$rr2 = $this->db->insert('edititemlist2',$data2);
        } catch (Exception $exc) {
            return "Foreign key error";
        }
        return $this->db->trans_complete();
    }

    public function updateForm_discount($id)
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $rate = $this->input->post('rate');
        $sub = $this->input->post('subItemOf1');
        $check = $this->input->post('check_box1');
        $desc = $this->input->post('desc');
        $acc = $this->input->post('acc');
        $subname = $this->get_item_by_id($sub);
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');
        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}
        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Discount',
                'subtimeOF' => $sub,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'up_user' => $user,
                'up_time' => $time,
                'site' => $site,
                'sub' => 'y'
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'itemType' => 'Discount',
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'up_user' => $user,
                'up_time' => $time,
                'subName' => $name,
                'subName2' => $name,
                'site' => $site,
            );
        }
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist1', $data1);
            //$rr2 = $this->db->insert('edititemlist1',$data1);
        } catch (Exception $exc) {
            return "Foreign key error";
        }

        //$id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
        );
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist2', $data2);
            //$rr2 = $this->db->insert('edititemlist2',$data2);
        } catch (Exception $exc) {
            return "Foreign key error";
        }
        return $this->db->trans_complete();
    }

    public function updateForm_Inventory($id)
    {
        try {

            $this->db->trans_start();
            $name = $this->input->post('name');
            //$rate   = $this->input->post('rate');   
            $part = $this->input->post('code');
            $sub = $this->input->post('subItemOf2');
            $check = $this->input->post('check_box2');

            $um = $this->input->post('Unit_Of_Measure');
            if(empty($um) || $um==""){$um=NULL;}

            // echo $um;exit();

            $site = $this->input->post('site');
            if(empty($site) || $site==""){$site=NULL;}

            $class = $this->input->post('class1');
            $desc = $this->input->post('PurDescription'); //$acc    = $this->input->post('acc');
            $subname = $this->get_item_by_id($sub);
            $subn = $subname[0]->subName2 . ': ' . $name;
            $cost = $this->input->post('percost');
            $pur_acc = $this->input->post('costAccount');
            $pur_ven = $this->input->post('purVendr');
            $user = $_SESSION['session_user_data']['userName'];
            $time = date('Y-m-d h:i:s');
            $onhand = $this->input->post('onhand');
            $imgname = date('Y-m-d') . preg_replace('/\s+/', '_', $name) . preg_replace('/\s+/', '_', $_FILES['filePhoto']['name']);
            $itemcat    =   $this->input->post('catName');

            if (empty($itemcat)) {
                $itemcat = null;
            }
            //        echo '<pre>'.$name."<br>".$part."<br>".$sub."<br>".$check."<br>".$um."<br>".$site."<br>".$class."<br>".$desc."<br>".$subname."<br>".$subn."<br>".$cost."<br>".$pur_acc."<br>".$pur_ven."<br>".$user."<br>".$time."<br>".$onhand."<br>".$imgname;
            //        exit();
            if ($_FILES['filePhoto']['name'] === '') {
                if ($check === 'check') {
                    $data1 = array(
                        'manuPatNo' => $part,
                        'unitOfMesher' => $um,
                        'perDescription' => $desc,
                        'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                        'perAccount' => $pur_acc,
                        'perVender' => $pur_ven,
                        'onHand' => $onhand,
                        'itemCat' => $itemcat,
                        'sub' => 'Y',
                        'class' => $class,
                        'site' => $site,
                        'up_user' => $user,
                        'up_time' => $time,
                        'itemName' => $name,
                        'serialized' => $this->input->post('serialized'),
                        'subtimeOF' => $sub,
                        'subName' => '      ' . $name,
                        'subName2' => $subn
                    );
                } else {
                    $data1 = array(
                        'manuPatNo' => $part,
                        'unitOfMesher' => $um,
                        'perDescription' => $desc,
                        'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                        'perAccount' => $pur_acc,
                        'perVender' => $pur_ven,
                        'onHand' => $onhand,
                        'itemCat' => $itemcat,
                        'sub' => 'N',
                        'class' => $class,
                        'site' => $site,
                        'up_user' => $user,
                        'up_time' => $time,
                        'itemName' => $name,
                        'serialized' => $this->input->post('serialized'),
                        'subName' => $name,
                        'subName2' => $name
                    );
                }
            } else {
                if ($check === 'check') {
                    $data1 = array(
                        'manuPatNo' => $part,
                        'unitOfMesher' => $um,
                        'perDescription' => $desc,
                        'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                        'perAccount' => $pur_acc,
                        'perVender' => $pur_ven,
                        'onHand' => $onhand,
                        'itemCat' => $itemcat,
                        'sub' => 'Y',
                        'class' => $class,
                        'site' => $site,
                        'up_user' => $user,
                        'up_time' => $time,
                        'Image' => $imgname,
                        'itemName' => $name,
                        'serialized' => $this->input->post('serialized'),
                        'subtimeOF' => $sub,
                        'subName' => '      ' . $name,
                        'subName2' => $subn
                    );
                } else {
                    $data1 = array(
                        'manuPatNo' => $part,
                        'unitOfMesher' => $um,
                        'perDescription' => $desc,
                        'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                        'perAccount' => $pur_acc,
                        'perVender' => $pur_ven,
                        'onHand' => $onhand,
                        'itemCat' => $itemcat,
                        'sub' => 'N',
                        'class' => $class,
                        'site' => $site,
                        'up_user' => $user,
                        'up_time' => $time,
                        'Image' => $imgname,
                        'serialized' => $this->input->post('serialized'),
                        'itemName' => $name,
                        'subName' => $name,
                        'subName2' => $name
                    );
                }
            }
            //        echo '<pre>';
            //        print_r($data1);
            //exit();

            try {
                $this->db->where('id', $id);
                $this->db->update('edititemlist1', $data1);
                //$rr2 = $this->db->insert('edititemlist1',$data1);
            } catch (Exception $exc) {
                //echo "t1<br>" . $exc->getMessage();
                //exit('error');
                return "Foreign key error";
            }

            $desc2 = $this->input->post('saledescription');
            $sale = $this->input->post('SalePrice');
            $asset = $this->input->post('assetAccount');

            $income = $this->input->post('incomeAccount');
            $reorder = $this->input->post('reOrder_pointMax');
            $reordermin = $this->input->post('reOrder_pointMin');
            $data2 = array(
                'itemName' => $name,
                'salesDescription' => $desc2,
                'salesPrice' => preg_replace("/([^0-9\\.])/i", "", $sale),
                'salesAccount' => $income,
                'inventyAccount' => $asset,
                'Reorder_Max' => $reorder,
                'onHand' => $onhand,
                'inventaryLable' => $reordermin
            );
            //        echo '<pre>';
            //   print_r($data2);
            //  exit("Exit 2");
            try {
                $this->db->where('id', $id);
                $this->db->update('edititemlist2', $data2);

                //$rr2 = $this->db->insert('edititemlist2',$data2);
            } catch (Exception $exc) {
                return "Foreign key error";
            }


            return $this->db->trans_complete();
        } catch (Exception $e) {
            // echo "AA".$e->getMessage();
        }
    }

    public function updateForm_NVentory($id)
    {
        $this->db->trans_start();
        $name = $this->input->post('name');
        $rate = $this->input->post('rate');
        $sub = $this->input->post('subItemOf3');
        $check = $this->input->post('check_box3');
        $desc = $this->input->post('desc');
        $acc = $this->input->post('acc');
        $subname = $this->get_item_by_id($sub);
        $part = $this->input->post('part');
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        $Unit_Of_Measure = $this->input->post('Unit_Of_Measure');
        if(empty($Unit_Of_Measure) || $Unit_Of_Measure==""){$Unit_Of_Measure=NULL;}

        //       echo "<pre>";
        //       print_r($subn);
        //        exit();
        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'manuPatNo' => $part,
                'itemType' => 'Non-Inventory Part',
                'subtimeOF' => $sub,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'up_user' => $user,
                'up_time' => $time,
                'site' => $site,
                'sub' => 'Y',
                'unitOfMesher' => $Unit_Of_Measure
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'manuPatNo' => $part,
                'itemType' => 'Non-Inventory Part',
                'percost' => preg_replace("/([^0-9\\.])/i", "", $rate),
                'perAccount' => $acc,
                'up_user' => $user,
                'up_time' => $time,
                'subName' => $name,
                'subName2' => $name,
                'site' => $site,
                'unitOfMesher' => $Unit_Of_Measure
            );
        }
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist1', $data1);
        } catch (Exception $exc) {
            return "Foreign key error";
        }

        //$id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
        );
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist2', $data2);
        } catch (Exception $exc) {
            return "Foreign key error";
        }

        return $this->db->trans_complete();
    }

    public function updateForm_Assembly($id)
    {

        $this->db->trans_start();
        $name = $this->input->post('name');
        $sub = $this->input->post('subItemOf5');
        $check = $this->input->post('check_box5');
        $desc = $this->input->post('desc');
        $um = $this->input->post('Unit_Of_Measure');
        $subname = $this->get_item_by_id($sub);
        $subn = $subname[0]->subName2 . ': ' . $name;
        $user = $_SESSION['session_user_data']['userName'];
        $time = date('Y-m-d h:i:s');
        $cost = $this->input->post('cost');
        $sale = $this->input->post('sale');
        $onhand = $this->input->post('onhand');
        $asset = $this->input->post('assetAccount');
        $costacc = $this->input->post('costAccount');
        $income = $this->input->post('incomeAccount');
        $rows = $this->input->post('rows');
        $reordermin = $this->input->post('reOrder_pointMin');
        $reordermax = $this->input->post('reOrder_pointMax');
        $totalcst = $this->input->post('total_all');

        $site = $this->input->post('site');
        if(empty($site) || $site==""){$site=NULL;}

        echo "Rows :" . $rows;
        //       echo "<pre>";
        //       print_r($subn);
        //        exit();
        if ($check === 'check') {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'unitOfMesher' => $um,
                'itemType' => 'Assemble',
                'subtimeOF' => $sub,
                'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                'perAccount' => $costacc,
                'subName' => '      ' . $name,
                'subName2' => $subn,
                'up_user' => $user,
                'up_time' => $time,
                'site' => $site,
                'sub' => 'Y',
                'onHand' => $onhand,
            );
        } else {
            $data1 = array(
                'itemName' => $name,
                'perDescription' => $desc,
                'unitOfMesher' => $um,
                'itemType' => 'Assemble',
                'percost' => preg_replace("/([^0-9\\.])/i", "", $cost),
                'perAccount' => $costacc,
                'up_user' => $user,
                'up_time' => $time,
                'subName' => $name,
                'subName2' => $name,
                'site' => $site,
                'onHand' => $onhand,
            );
        }
        echo '<pre>';
        print_r($data1);
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist1', $data1);
        } catch (Exception $exc) {
            echo "t1<br>" . $exc->getMessage();
            exit('error');
        }

        //$id = $this->db->insert_id();

        $data2 = array(
            'itemName' => $name,
            'salesDescription' => $desc,
            'salesPrice' => preg_replace("/([^0-9\\.])/i", "", $sale),
            'salesAccount' => $income,
            'inventyAccount' => $asset,
            'Reorder_Max' => $reordermax,
            'onHand' => $onhand,
            'inventaryLable' => $reordermin
        );
        try {
            $this->db->where('id', $id);
            $this->db->update('edititemlist2', $data2);
        } catch (Exception $exc) {
            echo "t2<br>" . $exc->getMessage();
            exit('error');
        }
        echo '<pre>';
        print_r($data2);

        for ($i = 0; $i <= $rows; $i++) {
            $item = $this->input->post('item' . $i);
            $des = $this->input->post('desc' . $i);
            $cost_item = $this->input->post('cost' . $i);
            $qtyy = $this->input->post('qtyy' . $i);
            $total = $this->input->post('tots' . $i);
            $subname = $this->get_item_by_id($item);
            $onhand1 = $subname[0]->onHand;
            $uid = $this->input->post('uid' . $i);
            $data_arr = array(
                'mainItem' => $id,
                'assembly' => $item,
                'onhand' => $onhand1,
                'qty' => preg_replace("/([^0-9\\.])/i", "", $qtyy),
                'total' => preg_replace("/([^0-9\\.])/i", "", $total),
                'cost' => preg_replace("/([^0-9\\.])/i", "", $cost_item)
            );
            echo '<pre>';
            print_r($data_arr);

            try {
                $this->db->where('Id', $uid);
                $q = $this->db->get('assemblyitems');

                if ($q->num_rows() > 0) {

                    $this->db->where('id', $uid);
                    $this->db->update('assemblyitems', $data_arr);
                } else {

                    $this->db->where('id', $uid);
                    $this->db->insert('assemblyitems', $data_arr);
                    //                            exit('1');
                }
            } catch (Exception $exc) {
                echo "t4<br>" . $exc->getMessage();
                exit('error');
            }
        }

        return $this->db->trans_complete();
    }

    public function load_elements($id)
    {
        $result = $this->db->query("SELECT * FROM assemblyitems WHERE mainItem='$id'")->result();
        return $result;
    }

    public function is_itemName_exist($name, $id)
    {

        $res = $this->db->query("SELECT * FROM `edititemlist1` WHERE  `itemName` ='$name' AND `id`!='$id';");
        if ($res->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function loadItemListprint()
    {
        $res = $this->db->query("CALL on_hand_for_list_new_order_by")->result();

        $this->db->free_db_resource();
        return $res;
    }

    public function checkItemCode($param)
    {
        $res = $this->db->query("SELECT * FROM `edititemlist1` WHERE `itemName`='$param' ")->result();
        if (count($res) > 0) {
            //    exit($param);
            echo json_encode($res);
        } else {
            echo 'no';
        }
    }

    function deleteData($id)
    {
        try {
            $this->db->trans_start();
            $where['id'] = $id;

            $this->db->delete('edititemlist3', $where);
            $this->db->delete('edititemlist2', $where);
            $this->db->delete('edititemlist1', $where);



            return $this->db->trans_complete();
        } catch (Exception $ex) {

            return false;
        }
    }

    public function blackListItem($cusnum)
    {

        $data = array("blacklisted" => "1");

        $where['id'] = $cusnum;

        $this->db->update("edititemlist1", $data, $where);
    }

    public function safeListItem($cusnum)
    {

        $data = array("blacklisted" => "0");

        $where['id'] = $cusnum;

        $this->db->update("edititemlist1", $data, $where);
    }

    public function getAvgCost()
    {

        $itemName = $this->input->post('itemName');
        //        echo $itemName."ghgghj";
        $amt = 0;
        $qty = 0;
        $AssetValue = 0;
        $AVGCost = 0;
        $onHand = 0;
        $TxnType = "";
        $itemName2    =    $this->db->escape($itemName);

        $dt =   $this->db->query("CALL PostingTransactionHistoryForOneItemNew($itemName2)")->result();
        $this->db->free_db_resource();

        $i  =   0;
        foreach ($dt as $row) {
            $dt[$i]->RealAmt = "";
            $dt[$i]->AssetValue = "";
            $dt[$i]->AVGCost = "";

            $i++;
        }

        $allRows    =   count($dt);
        for ($count = 0; $allRows > $count; $count++) {
            if ($count == 0) {
                $qty  =   (float)$dt[$count]->Quantity;
                $txnType    =   $dt[$count]->Status;
                if ($txnType == "IN") {
                    $onHand += $qty;

                    if ($dt[$count]->Type != "ISSURT") {
                        $amt = $dt[$count]->Amount;
                    } else {
                        $amt = $AVGCost;
                    }
                } else {
                    $onHand -= $qty;
                    $amt = $AVGCost * -1;
                }
                $amt = $qty * $amt;
                $AssetValue += $amt;
                if ($onHand != 0) {
                    $AVGCost = (float) ($AssetValue / $onHand);
                }
                $AssetValue = (float) $AssetValue;
                $dt[$count]->RealAmt = $amt;
                $dt[$count]->AssetValue = $AssetValue;
                $dt[$count]->AVGCost = $AVGCost;
            } else {
                if ($dt[$count]->ItemName == $dt[$count - 1]->ItemName) {
                    $qty    =   (float)$dt[$count]->Quantity;
                    $txnType    =   $dt[$count]->Status;

                    if ($txnType == "IN") {

                        $onHand +=   $qty;

                        if ($dt[$count]->Type != "ISSURT") {
                            $amt    =   (float)$dt[$count]->Amount;
                        } else {

                            $amt    =   $AVGCost;
                        }
                    } else {

                        $onHand -=  $qty;
                        $amt    =   $AVGCost * -1;
                    }

                    $amt =   $qty * $amt;
                    $AssetValue  += $amt;

                    if ($onHand != 0) {
                        $AVGCost =   $AssetValue / $onHand;
                    }

                    $AssetValue  =  (float)$AssetValue;
                    $dt[$count]->RealAmnt    =   $amt;
                    $dt[$count]->AssetValue  =   $AssetValue;
                    $dt[$count]->AVGCost     =   $AVGCost;
                } else {

                    $amt        =   0;
                    $qty        =   0;
                    $AssetValue =   0;
                    $AVGCost    =   0;
                    $onHand     =   0;
                    $qty    =   $dt[$count]->Quantity;

                    $txnType    =   $dt[$count]->Status;

                    if ($txnType == "IN") {
                        $onHand += $qty;
                        if ($dt[$count]->Type != "ISSURT") {
                            $amt    =   $dt[$count]->Amount;
                        } else {
                            $amt    =   $AVGCost;
                        }
                    } else {

                        $onHand =   $qty;
                        $amt    =   $AVGCost    *   -1;
                    }

                    $amt    =   $qty    *   $amt;
                    $AssetValue += $amt;

                    if ($onHand != 0) {
                        $AVGCost    =   (float)$AssetValue / $onHand;
                    }

                    $AssetValue =   (float)$AssetValue;

                    $dt[$count]->RealAmt    =   $amt;
                    $dt[$count]->AssetValue =   $AssetValue;
                    $dt[$count]->AVGCost    =   $AVGCost;
                }
            }
        }
        $i = 0;
        $avgCost = 0;
        foreach ($dt as $row) {
            $avgCost = (float)$row->AVGCost;
        }
        //        print_r($avgCost);
        echo $avgCost;
    }

    public function getItemListForExcel()
    {
        $sql = "SELECT
    `edititemlist1`.`subName2`
    , `edititemlist1`.`perDescription`
    , `edititemlist1`.`itemType`
    , `edititemlist1`.`manuPatNo`
    , `edititemlist1`.`unitOfMesher`     
    , `edititemlist1`.`class`
    , `edititemlist1`.`site`
    , `edititemlist2`.`salesPrice`
    , `edititemlist1`.`percost`
FROM
    `edititemlist2`
    INNER JOIN `edititemlist1` 
        ON (`edititemlist2`.`id` = `edititemlist1`.`id`);";
        $res = $this->db->query($sql)->result();

        $this->db->free_db_resource();
        return $res;
    }

    public function checkNonInNum()
    {
        $itemName = $this->input->post('name');
        $itemName = $this->db->escape($itemName);

        $sql = "SELECT * FROM edititemlist1 WHERE itemName =$itemName";
        return $this->db->query($sql)->result();
    }


    public function get_to_export($data = '')
    {
        if (!empty($data)) {
            $this->db->select($data['select_string']);
            $this->db->join('edititemlist2 as item_2', 'item_2.id = item_1.id', 'left');
            if (!empty($data['limit'])) {
                $this->db->limit($data['limit']);
            }
            $this->db->from('edititemlist1 as item_1');
        }

        try {
            $response['data'] = $this->db->get()->result();
            $response['status'] = true;
        } catch (Exception $e) {
            //$this->set_error_message($e);
            $response['status'] = false;
            //$response['message'] = $this->get_error_message();
            return $response;
        }
        return $response;
    }
}
