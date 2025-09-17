<?php
/**
 * Created by PhpStorm.
 * User: Php
 * Date: 11/26/2016
 * Time: 10:21 AM
 */
class Snapshot_model extends CI_Model {

    //  ----------------------------------- saleByItemDetails report ------------------------------
    public function get_saleByItemDetails(  ) {
//    public function get_saleByItemDetails( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');

        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Item= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }
//        $string .= " ItemType = '" . $itemType . "'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "GROUP BY `ItemType,Item`
//        $string .= " ItemType = 'Inventory Part'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to . "' 
                                
                                ORDER BY 
                                ItemType, SUBSTRING_INDEX(Item ,':',0) ASC,SUBSTRING_INDEX(Item ,':',1) ASC, SUBSTRING_INDEX(Item ,':',2) ASC, SUBSTRING_INDEX(Item ,':',3) ASC , SUBSTRING_INDEX(Item ,':',4) ASC, SUBSTRING_INDEX(Item ,':',5) ASC, SUBSTRING_INDEX(Item ,':',6) ASC, SUBSTRING_INDEX(Item ,':',7) ASC, 
                                `date`,`Customer`, `OrderedSerial`";
//        $string .= "GROUP BY `Item`";
//
//        echo '<br>'. $string;        exit();
        $result = $this->db->query($string)->result();
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    //  ----------------------------------- saleByItemDetails report ------------------------------
    public function get_saleByCusItemDetails(  ) {
//    public function get_saleByItemDetails( $itemType ) {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer2');
        $class = $this->input->post('class');
        $site = $this->input->post('site');

        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT SUM(`Qty`) AS 'totalSales',SUM(`ItemTotalAmount`) AS 'totalCost',SUM(`ItemTotalAmount`) AS 'ItemTotalAmount',Item,Customer,Date FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }
//        $string .= " ItemType = '" . $itemType . "'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "GROUP BY `ItemType,Item`
//        $string .= " ItemType = 'Inventory Part'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to;
                                

        $string .= "'GROUP BY Item ORDER BY totalCost DESC LIMIT 5";
//
//        echo '<br>'. $string;        //exit();
        $results = $this->db->query($string)->result();

        return $results;
    }

    //  ----------------------------------- saleByItemDetails report ------------------------------
    public function get_saleByCusItemDetails_ajax(  ) {
//    public function get_saleByItemDetails( $itemType ) {
        $from = urldecode($this->input->get('from'));
        $to = urldecode($this->input->get('to'));
        $customer = urldecode($this->input->get('customer2'));
        $class = urldecode($this->input->get('class'));
        $site = urldecode($this->input->get('site'));

        if (!isset($customer)){

           $customer= $this->input->post('customer');
        }

//        if ($customer=='' || !isset($customer)){
//            $customer =$this->input->post('customer');
//        }
//
//        print_r($this->input->post('customer2'));
        if ($from == ("" || NULL)) {
            $from = '1900-01-01';
        }
        if ($to == ("" || NULL)) {
            $to = date('Y-m-d');
        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT SUM(`Qty`) AS 'totalSales',SUM(`ItemTotalAmount`) AS 'totalCost',Item AS 'Item',Customer FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = 'Unclassified' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }
//        $string .= " ItemType = '" . $itemType . "'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "GROUP BY `ItemType,Item`
//        $string .= " ItemType = 'Inventory Part'  AND  date  BETWEEN '" . $from . "' AND '" . $to . "' GROUP BY `ItemType`,`Item`
        $string .= "  date  BETWEEN '" . $from . "' AND '" . $to;


        $string .= "'GROUP BY Item ORDER BY totalCost DESC LIMIT 5";
//

//        echo '<br>'. $string;        //exit();
        $results = $this->db->query($string)->result();
//        echo $result;
//        echo '<br>'.count($result);
//        echo '<pre>';
//        print_r($result);
//        exit();
        foreach ($results as $result){


//            echo json_encode($result->Item);
        }

//        echo json_encode($results);

        return $results;
    }

    //  ----------------------------------- saleByCustomerDetails report ------------------------------
    public function get_saleByCustomerDetails() {
        $from = $this->input->post('from');
        $to = $this->input->post('to');
        $customer = $this->input->post('customer');
        $class = $this->input->post('class');
        $site = $this->input->post('site');

//        if ($from == ("" | NULL)) {
            $from = '1900-01-01';
//        }
//        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
//        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = '' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "'ORDER BY `Customer`, `date`, `index`,  `OrderedSerial` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }

    public function get_saleByCustomerDetails_for_center() {
//        $from = $this->input->post('from');
//        $to = $this->input->post('to');
//        $customer = $this->input->post('customer');
//        $class = $this->input->post('class');
//        $site = $this->input->post('site');
        $from = urldecode($this->input->get('from'));
        $to = urldecode($this->input->get('to'));
        $customer = urldecode($this->input->get('customer2'));
        $class = urldecode($this->input->get('class'));
        $site = urldecode($this->input->get('site'));

//        if ($from == ("" | NULL)) {
        $from = '1900-01-01';
//        }
//        if ($to == ("" | NULL)) {
        $to = date('Y-m-d');
//        }
        if (($customer == "" )|| ($customer ==  NULL)) {
            $customer = "All";
        }
        if (($class == "" )|| ($class ==  NULL)) {
            $class = "All";
        }
        if (($site == "" )|| ($site ==  NULL)) {
            $site = "All";
        }


//        echo $from . '<br>' . $to;
//        echo $customer . '<br>' . $class;
//        echo $customer . '<br>' . $site;

        $string = "SELECT * FROM sales_by_item_details WHERE ";

        if ($customer != "All") {
            $string .= " Customer= '" . $customer . "' AND ";
        }
        if ($class != "All") {
//            $string .= " Class = '" . $class . "' AND ";
            if ( $class == "Unclassified"){
                $string .= " Class = '' AND ";
            } else {
                $string .= " Class = '" . $class . "' AND ";
            }
        }
        if ($site != "All") {
//            $string .= " Site = '" . $site . "' AND ";
            if ( $site == "Unclassified"){
                $string .= " Site = 'Unclassified' AND ";
            } else {
                $string .= " Site = '" . $site . "' AND ";
            }
        }

        $string .= " date  BETWEEN '" . $from . "' AND '" . $to . "'ORDER BY `Customer`, `date`, `index`,  `OrderedSerial` ";
//        echo '<br>'. $string;
        $result = $this->db->query($string)->result();
//        echo '<pre>';
//        print_r($result);
//        exit();

        return $result;
    }
}