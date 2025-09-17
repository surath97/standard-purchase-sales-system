<?php

class Report_controller_model extends CI_Model{


    public function getReport(){

        $from   =   $this->input->post("from");
        $to     =   $this->input->post("to");

        if(empty($from)){$from  =   '2010-01-01';}
        if(empty($to)){$to  =   date("Y-m-d");}

        $from   =   $this->db->escape($from);
        $to   =   $this->db->escape($to);
        $this->load->model("Average_cost_model");
        $this->Average_cost_model->get_report();
        //$this->db->query("LOCK TABLES AccountTransaction WRITE,average_cost  WRITE,chartaccount as ca2 WRITE,chartaccount as `ca1` WRITE;");

        $sql    =   "
SELECT tbl1.*,ca2.`id` AS 'subof',ca1.`userDifineNo` AS 'acc_no' FROM (

SELECT `accountType`,`accountName`,`date`,`subName2`,`desc`,`subName`,COALESCE(SUM(`Debit`),0)-COALESCE(SUM(`credit`),0) AS 'sum',
                    CASE
                      WHEN accounttype = 'Income'
                      THEN '1'
                      WHEN accounttype = 'Cost of Goods Sold'
                      THEN '1'
                      WHEN accounttype = 'Other Income'
                      THEN '2'
                      WHEN accounttype = 'Expense'
                      THEN '1'
                      WHEN accounttype = 'Other Expense'
                      THEN '2'
                    END AS `other2`,
                    CASE
                      WHEN accounttype = 'Income'
                      THEN '1'
                      WHEN accounttype = 'Cost of Goods Sold'
                      THEN '2'
                      WHEN accounttype = 'Expense'
                      THEN '3'
                      WHEN accounttype = 'Other Income'
                      THEN '4'
                      WHEN accounttype = 'Other Expense'
                      THEN '5'
                    END AS `other3` ,

                    CASE
                      WHEN accounttype = 'Income'
                      THEN (COALESCE(SUM(`Debit`),0)-COALESCE(SUM(`credit`),0))*-1
                      WHEN accounttype = 'Cost of Goods Sold'
                      THEN (COALESCE(SUM(`Debit`),0)-COALESCE(SUM(`credit`),0))
                      WHEN accounttype = 'Expense'
                      THEN (COALESCE(SUM(`Debit`),0)-COALESCE(SUM(`credit`),0))
                      WHEN accounttype = 'Other Income'
                      THEN (COALESCE(SUM(`Debit`),0)-COALESCE(SUM(`credit`),0))*-1
                      WHEN accounttype = 'Other Expense'
                      THEN (COALESCE(SUM(`Debit`),0)-COALESCE(SUM(`credit`),0))
                    END AS `other4`


                    FROM `AccountTransaction`

                    WHERE (
                      accountType = 'Income'
                      OR accountType = 'Cost of Goods Sold'
                      OR accountType = 'Expense'
                      OR accountType = 'Other Income'
                      OR accountType = 'Other Expense'
                    )
                    AND date>=$from AND date<=$to
                    GROUP BY `subName2` HAVING sum<>0
                    ORDER BY `other2`,`other3`,`subName2`

                    ) AS tbl1

                    INNER JOIN chartaccount ca1 ON ca1.subName2=`tbl1`.subName2
                    LEFT JOIN chartaccount ca2 ON ca2.subAccount=ca1.id

                    GROUP BY `tbl1`.`subName2`
                    ORDER BY `tbl1`.`other2`,`tbl1`.`other3`,`tbl1`.`subName2` ;";



        $res= $this->db->query($sql)->result();
       // $this->db->query("UNLOCK TABLES;");
        return $res;
    }

    public  function getcompanyDetails(){
        return $this->db->query("SELECT * FROM `company` WHERE comName != '' ")->result();
    }


    public function getReportColumnWise() {

        /*Develop By Dinesh Lakmal
        2017-12-11*/
        $from = $this->input->post('from');
        $to = $this->input->post('to');

        if ($from == ("" | NULL)) {
            $from = '2000-01-01';
        }
        if ($to == ("" | NULL)) {
            $to = date('Y-m-d');
        }

        $siteListSql = $this->report_model_three->load_sites();

        $newQue = "SELECT
                      tbl1.*,
                      ca2.`id` AS 'subof'
                    FROM
                      (SELECT
                        `accountType`,`accountName`,`date`,`subName2`,`desc`,`subName`,
                        (SUM(Debit) - SUM(credit)) AS SUM,
                        site ,
                        CASE
                          WHEN accounttype = 'Income'
                          THEN '1'
                          WHEN accounttype = 'Cost of Goods Sold'
                          THEN '1.1'
                          WHEN accounttype = 'Other Income'
                          THEN '2'
                          WHEN accounttype = 'Expense'
                          THEN '1.2'
                          WHEN accounttype = 'Other Expense'
                          THEN '2'
                        END AS `other2`,
                        CASE
                          WHEN accounttype = 'Income'
                          THEN '1'
                          WHEN accounttype = 'Cost of Goods Sold'
                          THEN '2'
                          WHEN accounttype = 'Expense'
                          THEN '2'
                          WHEN accounttype = 'Other Income'
                          THEN '3'
                          WHEN accounttype = 'Other Expense'
                          THEN '4'
                        END AS `other3`,
                        CASE
                          WHEN accounttype = 'Income'
                          THEN (SUM(`Debit`) - SUM(`credit`)) * - 1
                          WHEN accounttype = 'Cost of Goods Sold'
                          THEN (SUM(`Debit`) - SUM(`credit`))
                          WHEN accounttype = 'Expense'
                          THEN (SUM(`Debit`) - SUM(`credit`))
                          WHEN accounttype = 'Other Income'
                          THEN (SUM(`Debit`) - SUM(`credit`)) * - 1
                          WHEN accounttype = 'Other Expense'
                          THEN (SUM(`Debit`) - SUM(`credit`))
                        END AS `other4` ,";
        $k = 0;
        foreach ($siteListSql as $row) {

            if(!empty($row->siteName)){

                $newQue.="SUM(CASE WHEN AccountTransaction_site.site = '".$row->siteName."'AND accounttype = 'Income'  THEN ((Debit) - (credit))*-1 WHEN AccountTransaction_site.site = '".$row->siteName."'AND accounttype <> 'Income' THEN ((Debit) - (credit)) ELSE 0 END) AS '".$row->siteName."',";

                $k++;
            }

        }

        $newQue = rtrim($newQue,",");
        $newQue .=" FROM
                      `AccountTransaction_site`
                    WHERE (
                    accountType = 'Income'
                      OR accountType = 'Cost of Goods Sold'
                      OR accountType = 'Expense'
                      OR accountType = 'Other Income'
                      OR accountType = 'Other Expense'
                          )
                        AND DATE >= '$from' AND DATE <= '$to'
                      GROUP BY subName2
                      ORDER BY other2,other3,subName2) AS tbl1
                      INNER JOIN chartaccount ca1 ON ca1.subName2 = `tbl1`.subName2
                      LEFT JOIN chartaccount ca2 ON ca2.subAccount = ca1.id
                    GROUP BY `tbl1`.subName2
                    ORDER BY `tbl1`.`other2`,`tbl1`.`other3`,`tbl1`.`subName2` ";

//        echo $newQue;

        return $this->db->query($newQue)->result();
    }

    public function get_bank_balances($from,$to,$bank){
        $from   =   $this->db->escape($from);
        $to     =   $this->db->escape($to);
        $bank   =   $this->db->escape($bank);

        $result =   $this->db->query("CALL bank_balances_details($from,$to,$bank)")->result();
        $this->db->free_db_resource();
        return $result;
    }

    public function get_banks(){
        return $this->db->select("subName2")->from("chartaccount")->where("accountType","Bank")->get()->result();
    }

    // 2023/04/08 - Ja000737
    public function get_PnL_noteAllocation(){
      $from   =   $this->input->post("from");
      $to     =   $this->input->post("to");

      if(empty($from)){$from  =   '2010-01-01';}
      if(empty($to)){$to  =   date("Y-m-d");}

      $from   =   $this->db->escape($from);
      $to   =   $this->db->escape($to);

      $this->load->model("Average_cost_model");
      $this->Average_cost_model->get_report();

      $sql    =   "SELECT

          tbl1.`accountType`,
          tbl1.`accountName`,
          tbl1.`date`,
          tbl1.`subName2`,
          tbl1.`desc`,
          tbl1.`subName`,
          sum(tbl1.`sum`) AS `sum`,
          tbl1.other2,
          tbl1.other3,
          sum(tbl1.other4) AS `other4`,
      -- 						ca2.`id` AS 'subof',
          (
            SELECT
              IF(COUNT(id) = 0, NULL, COUNT(id)) AS subof
            FROM chartaccount
            WHERE subAccount = ca1.id
          ) AS subof,
          ca1.`userDifineNo` AS 'acc_no',
          COALESCE (note_allocation_2.noteNo,'') AS note_no ,
          COALESCE (notes.note_name,'') AS note_name

        FROM (

          SELECT `accountType`,`accountName`,`date`,`subName2`,`desc`,`subName`,SUM(`Debit`)-SUM(`credit`) AS 'sum',

            CASE
              WHEN accounttype = 'Income'
                THEN '1'
              WHEN accounttype = 'Cost of Goods Sold'
                THEN '1'
              WHEN accounttype = 'Other Income'
                THEN '2'
              WHEN accounttype = 'Expense'
                THEN '1'
              WHEN accounttype = 'Other Expense'
                THEN '2'
            END AS `other2`,

            CASE
              WHEN accounttype = 'Income'
                THEN '1'
              WHEN accounttype = 'Cost of Goods Sold'
                THEN '2'
              WHEN accounttype = 'Expense'
                THEN '3'
              WHEN accounttype = 'Other Income'
                THEN '4'
              WHEN accounttype = 'Other Expense'
                THEN '5'
            END AS `other3` ,

            CASE
              WHEN accounttype = 'Income'
                THEN (SUM(`Debit`)-SUM(`credit`))*-1
              WHEN accounttype = 'Cost of Goods Sold'
                THEN (SUM(`Debit`)-SUM(`credit`))
              WHEN accounttype = 'Expense'
                THEN (SUM(`Debit`)-SUM(`credit`))
              WHEN accounttype = 'Other Income'
                THEN (SUM(`Debit`)-SUM(`credit`))*-1
              WHEN accounttype = 'Other Expense'
                THEN (SUM(`Debit`)-SUM(`credit`))
            END AS `other4`


          FROM `AccountTransaction`

          WHERE (
              accountType = 'Income'
              OR accountType = 'Cost of Goods Sold'
              OR accountType = 'Expense'
              OR accountType = 'Other Income'
              OR accountType = 'Other Expense'
            )
            AND date>=$from AND date<=$to
          GROUP BY `subName2` HAVING sum<>0
          ORDER BY `other2`,`other3`,`subName2`

        ) AS tbl1

        INNER JOIN chartaccount ca1 ON ca1.subName2=`tbl1`.subName2
      -- 					LEFT JOIN chartaccount ca2 ON ca2.subAccount=ca1.id

        INNER JOIN note_allocation_2 ON note_allocation_2.hidden_accountSubName = tbl1.subName2 AND note_allocation_2.isChecked = 'T'
        LEFT JOIN notes ON notes.note_no = note_allocation_2.noteNo

        GROUP BY note_allocation_2.noteNo
        ORDER BY `tbl1`.`other2`,`tbl1`.`other3`,`tbl1`.`subName2`";



      $res= $this->db->query($sql)->result();
      // $this->db->query("UNLOCK TABLES;");
      return $res;
  }
}
