<div id="header" class="page-header page-header-oil">
    <span class="text-center" style="">
        <img src="<?php echo base_url() . 'assets/uploads/company-images/OilmartInvoiceHeader.jpg'; ?>" class="img img-thumbnail" style="width:100%;    height: 112px;" />
    </span>

    <span class="text-center">

        <?php
        $typ    =   $this->input->get("type");

        if ($typ == sha1("invoice" . $header[0]->id)) {
            $type_new   =   "Invoice";
        }
        if ($typ == sha1("Tax" . $header[0]->id)) {
            $type_new   =   "Tax";
        }
        if ($typ == sha1("Vat" . $header[0]->id)) {
            $type_new   =   "Vat";
        }
        if ($typ == sha1("Incl" . $header[0]->id)) {
            $type_new   =   "Incl";
        }
        ?>
        <?php if ($type_new == "Invoice") { ?><h4>CASH INVOICE</h4><?php } ?>
        <?php if ($type_new == "Tax") { ?><h4>TAX CASH INVOICE</h4><?php } ?>
        <?php if ($type_new == "Vat") { ?><h4>VAT CASH INVOICE</h4><?php } ?>
        <?php if ($type_new == "Incl") { ?><h4>VAT CASH INCLUSIVE INVOICE</h4><?php } ?>


    </span>
</div>

<div class="page-content" style="width:100%;">
    <table>
        <thead>
            <tr>
                <td>
                    <div class="page-header-space"></div>
                </td>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    <div class="page" style="">

                        <table style="width: 95%;margin: 0 auto;">
                            <colgroup>
                                <col width="20%" />
                                <col width="5%" />
                                <col width="20%" />
                                <col width="10%" />
                                <col width="15%" />
                                <col width="5%" />
                                <col width="20%" />
                            </colgroup>
                            <tr>
                                <td valign="top">Customer Name</td>
                                <td valign="top">:</td>
                                <td valign="top"><?php echo $header[0]->cusName; ?></td>
                                <td valign="top"></td>
                                <td valign="top">INV No</td>
                                <td valign="top">:</td>
                                <td valign="top"><?php echo $header[0]->serialNo; ?></td>
                            </tr>
                            <tr>
                                <td valign="top" rowspan="3">Customer Address</td>
                                <td valign="top" rowspan="3">:</td>
                                <td valign="top" rowspan="3"><?php echo $header[0]->Address; ?></td>
                                <td valign="top"></td>
                                <td valign="top">INV Date</td>
                                <td valign="top">:</td>
                                <td valign="top"><?php echo $header[0]->date; ?></td>
                            </tr>
                            <tr>

                                <td valign="top"></td>
                                <td valign="top">Expected Date</td>
                                <td valign="top">:</td>
                                <td valign="top"><?php echo $mid[0]->expected; ?></td>
                            </tr>
                            <tr>

                                <td valign="top"></td>
                                <td valign="top">Order No</td>
                                <td valign="top">:</td>
                                <td valign="top"><?php if (isset($loading_data[0])) {
                                                        echo $loading_data[0]->jbID;
                                                    } ?></td>
                            </tr>
                            <tr>
                                <td valign="top">Reference No</td>
                                <td valign="top">:</td>
                                <td valign="top"><?php echo $mid[0]->po_no; ?></td>
                                <td valign="top"></td>
                                <td valign="top">Attent</td>
                                <td valign="top">:</td>
                                <td valign="top"><?php echo $mid[0]->attent; ?></td>
                            </tr>
                            <?php if ($type_new <> "Invoice" && $type_new <> "Tax") { ?>
                                <tr>
                                    <td valign="top">Customer VAT No</td>
                                    <td valign="top">:</td>
                                    <td valign="top"><?php echo $venderData[0]->fild1; ?></td>
                                    <td valign="top"></td>
                                    <td valign="top">Our VAT No</td>
                                    <td valign="top">:</td>
                                    <td valign="top"><?php echo $this->companyInfo['vatNo']; ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                        <br />
                        <?php
                        $discount_available =   false;
                        foreach ($grid['res'] as $row) {
                            if ((float)$row->{"discount_6"} <> 0) {
                                $discount_available =   true;
                            }
                        }
                        ?>
                        <table class="table grid-table" style="width: 95%;margin: 0 auto;">
                            <colgroup>
                                <col width="10%" />
                                <col width="40%" />
                                <col width="15%" />
                                <col width="20%" />
                                <?php if ($discount_available) { ?>
                                    <col width="20%" /><?php } ?>
                                <col width="20%" />
                            </colgroup>
                            <thead>
                                <tr>
                                    <th>Sr. No</th>
                                    <th>Description</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <?php if ($discount_available) { ?><th>Discount</th><?php } ?>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $z = 1;
                                foreach ($grid['res'] as $row) {

                                    $qty    =   $row->{"qty_2"};
                                    $rate   =   $row->{"rate_3"};
                                    $discount   =   $row->{"discount_6"};
                                    $total      =   $row->{"sub_tot_7"};

                                    if ($type_new == "Vat") {
                                        $rate   =   $rate + (($rate / 100) * $footer[0]->cmb2);
                                        $total  =   $rate * $qty;
                                    }
                                    if ($type_new == "Incl") {
                                        $rate   =   $rate + (($rate / 100) * $footer[0]->cmb2);
                                        $rate   =   $rate + (($rate / 100) * $footer[0]->cmb1);
                                        $total  =   $rate * $qty;
                                    }
                                ?>
                                    <tr>
                                        <td style="height: 20px;" class="text-center" valign="top"><?php echo $z++; ?></td>
                                        <td style="height: 20px;" valign="top"><?php echo $row->{"des_1"}; ?></td>
                                        <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($qty, 2); ?></td>
                                        <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($rate, 2); ?></td>
                                        <?php if ($discount_available) { ?><td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($discount, 2); ?></td><?php } ?>
                                        <td style="height: 20px;" valign="top" class="text-right"><?php echo number_format($total, 2); ?></td>
                                    </tr>
                                <?php
                                }

                                $totalAmount   =   $footer[0]->totalAmount;
                                $totalAmount1   =   $footer[0]->totalAmount1;
                                $totalAmount2   =   $footer[0]->totalAmount2;
                                $totalAmount3   =   $footer[0]->totalAmount3;
                                $totalAmount4   =   $footer[0]->totalAmount4;

                                if ($type_new == "Vat") {
                                    $totalAmount   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb2);
                                }
                                if ($type_new == "Incl") {
                                    $totalAmount   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb2);
                                    $totalAmount4   =   $totalAmount + (($totalAmount / 100) * $footer[0]->cmb1);
                                }
                                ?>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <?php if ($discount_available) { ?><td></td><?php } ?>
                                    <td></td>
                                </tr>
                                <?php
                                if ($footer[0]->totalAmount4 <> $footer[0]->totalAmount && $type_new <> 'Incl') {
                                ?>
                                    <tr class="show-border" style="height: 20px">
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <?php if ($discount_available) { ?><td class="no-show-border"></td><?php } ?>
                                        <td class="text-center "><b>Sub Total</b></td>
                                        <td class="text-right"><b><?php echo number_format($totalAmount, 2); ?></b></td>
                                    </tr>
                                <?php } ?>
                                <?php
                                if ($type_new == 'Invoice' ||  $type_new == 'Tax') {
                                ?>
                                    <tr class="show-border" style="height: 20px">
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <?php if ($discount_available) { ?><td class="no-show-border"></td><?php } ?>
                                        <td class="text-center "><b>Discount</b></td>
                                        <td class="text-right"><b><?php echo number_format($footer[0]->footer_discount, 2); ?></b></td>
                                    </tr>
                                <?php } ?>
                                <?php
                                if ($footer[0]->totalAmount1 <> 0 && $type_new <> 'Invoice' && $type_new <> 'Vat' && $type_new <> 'Incl') {
                                ?>
                                    <tr class="show-border" style="height: 20px">
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <?php if ($discount_available) { ?><td class="no-show-border"></td><?php } ?>
                                        <td class="text-center "><b>NBT (<?php echo $footer[0]->cmb2; ?>%)</b></td>
                                        <td class="text-right"><b><?php echo number_format($totalAmount1, 2); ?></b></td>
                                    </tr>
                                <?php } ?>
                                <?php
                                if ($footer[0]->totalAmount3 <> 0 && $type_new <> 'Invoice' && $type_new <> 'Incl') {
                                ?>
                                    <tr class="show-border" style="height: 20px">
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <td class="no-show-border"></td>
                                        <?php if ($discount_available) { ?><td class="no-show-border"></td><?php } ?>
                                        <td class="text-center "><b>VAT (<?php echo $footer[0]->cmb1; ?>%)</b></td>
                                        <td class="text-right"><b><?php echo number_format($totalAmount3, 2); ?></b></td>
                                    </tr>
                                <?php } ?>

                                <tr class="show-border" style="height: 20px">
                                    <td class="no-show-border"></td>
                                    <td class="no-show-border"></td>
                                    <td class="no-show-border"></td>
                                    <?php if ($discount_available) { ?><td class="no-show-border"></td><?php } ?>
                                    <td class="text-center "><b>Total</b></td>
                                    <td class="text-right"><b><?php echo number_format($totalAmount4, 2); ?></b></td>
                                </tr>

                                <tr class="no-show-border" style="height: 20px">
                                    <td colspan="<?php if ($discount_available) { ?>6<?php } else { ?>5<?php } ?>">
                                        <b>Memo</b><br />
                                        <?php echo $header[0]->memo; ?>
                                    </td>


                                </tr>
                            </tbody>
                        </table>

                    </div>
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td>
                    <div class="page-footer-space"></div>
                </td>
            </tr>
        </tfoot>

    </table>
</div>

<div id="footer" class="page-footer text-center">
    <br /><br />

    <div class="col-sm-4">
        ...............................<br />
        Prepared By
    </div>
    <div class="col-sm-4">
        ...............................<br />
        Checked By
    </div>

    <div class="col-sm-4">
        ...............................<br />
        Authorized By
    </div>
    <br />

    <?php
    echo $this->print_footer;
    ?>



</div>
</div>