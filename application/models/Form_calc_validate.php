<?php

class Form_calc_validate extends CI_Model{

    // VALIDATION FOR INVOICE

        function validate_invoice_save(){
            $rowCount           =   $this->input->post("rowCount");

            $totalGridAmount    =   0;

            for($i=0;$i<=$rowCount;$i++){

                $item   =   $this->input->post("itemCode_se".$i);

                if(!empty($item)){

                    $qty    =   $this->input->post("qty_txt".$i);
                }
            }
        }


    //END OF VALIDATION FOR INVOICE

}