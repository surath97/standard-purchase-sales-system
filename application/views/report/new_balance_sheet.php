<div class="content-wrapper">
    <script src="https://cdn.datatables.net/buttons/1.3.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.15/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.3.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.27/build/pdfmake.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.27/build/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.print.min.js"></script>
    <link type="text/css" rel="stylesheet" href="https://cdn.datatables.net/buttons/1.3.1/css/buttons.dataTables.min.css"/>

    <section class="content-header">
        <h1>
            <i class="fa  fa-list -alt fa-fw"></i>
            Balance Sheet
        </h1>
    </section>
    <style>
        .balancesheet td:nth-child(2){
            text-align: right;
        }
        b{
           font-weight: 700;
        }
        body{
            font-size:10pt;
        }

        .dt-button{
            display:none !important;
        }
    </style>

    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                    <?php
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) { ?>
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                        <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                    <?php
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                            <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                        <?php $this->session->set_flashdata("error_msg", "");
                    } ?>
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body well">
                <div class="box box-primary col-sm-10">
                    <div class="box-header with-border"></div>
                    <div class="panel panel-primary">
                        <div class="panel-heading"><h4->Filter Panel</h4-></div>
                        <div class="panel-body">
                            <form class="form-horizontal" action="<?php echo base_url('New_reports_con/balanceSheet'); ?>" method="post">
                                <div class="box-body">

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="from" class="col-sm-4 control-label"> Date: &nbsp;</label>
                                            <div class="col-sm-8 ">
                                                <div class=" input-group">
                                                    <input type="text" class="form-control date-picker required" value="<?php echo $date; ?>"data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                <?php echo form_error('date'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="reset"  class="btn btn-warning pull-right btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</button>
                                        <button type="button"  onclick="$('.dt-button.buttons-pdf.buttons-html5').trigger('click');"  value="create_report" name="create_report" class="btn bg-purple pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
                                        <button type="button"  onclick="$('.dt-button.buttons-excel.buttons-html5').trigger('click');" value="create_excel" name="create_excel" class="btn bg-olive pull-right btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
                                        <button type="button"  onclick="PrintReport();"  value="create_print" name="create_print" class="btn bg-red pull-right btn-flat" ><i class="fa fa-print"></i> Print</button>
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="box-body" id="print_view">

                                <?php
                                   /* echo "<pre>";
                                    print_r($report_data);
                                    echo "</pre>";*/
                                ?>
                                <table class="balancesheet change_order_items table table-striped table-condensed- table-bordered " style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Account</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $space              =   "&nbsp;&nbsp;&nbsp;&nbsp;";
                                        $sub_name           =   "";
                                        $last_sub           =   "";
                                        $last_group         =   "";
                                        $last_group_am      =   0;
                                        $last_type          =   "";
                                        $last_mtype         =   "";
                                        $last_type_am       =   "";
                                        $final_total        =   "";
                                        $last_mtype_amount  =   0;
                                        $last_atype_amount  =   0;
                                        $last_type_spaces   =   "";

                                        $empty_tr       =   "<tr><td></td><td></td><td></td></tr>";

                                        $styles         =   array();
                                        $styles_id      =   0;
                                        $styles_list    =   "";

                                        $showed_sub_id  =   0;
                                        $showed_sub     =   array();
                                        $sub_tot        =   array();
                                        $type_tot       =   array();

                                        $total_fixed_asset              = 0;
                                        $total_other_current_assets     = 0;
                                        $total_other_asset              = 0;
                                        $total_accounts_receviable      = 0;
                                        $total_bank                     = 0;
                                        $total_equity                   = 0;
                                        $total_accounts_payable         = 0;
                                        $total_other_current_liabality  = 0;
                                        $total_long_term_liabality      = 0;

                                        foreach ($report_data as $t_data){

                                            $sub_name   =   $t_data->subName2;

                                            $sub_list   =   explode(":",$sub_name);
                                            $accName    =   $sub_list[count($sub_list)-1];
                                            $y          =   0;
                                            $z          =   count($sub_list);

                                            $spaces     =   "&nbsp;&nbsp;&nbsp;&nbsp;";

                                            $balance    =   $t_data->balance;
                                            $type       =   $t_data->accounttype;

                                            if ($type == "Account Payable" || $type == "Equity" || $type == "Other Current Liability" || $type == "Long Term Liability") {
                                                $balance = $balance * -1;
                                            }

                                            if ($type == 'Fixed Asset') {
                                                $total_fixed_asset += $balance;
                                            }
                                            if ($type == 'Other Current Asset') {
                                                $total_other_current_assets += $balance;
                                            }
                                            if ($type == 'Other Asset') {
                                                $total_other_asset += $balance;
                                            }
                                            if ($type == 'Account Receivable') {
                                                $total_accounts_receviable += $balance;
                                            }
                                            if ($type == 'Bank') {
                                                $total_bank += $balance;
                                            }
                                            if ($type == 'Equity') {
                                                $total_equity += $balance;
                                            }
                                            if ($type == 'Account Payable') {
                                                $total_accounts_payable += $balance;
                                            }
                                            if ($type == 'Other Current Liability') {
                                                $total_other_current_liabality += $balance;
                                            }
                                            if ($type == 'Long Term Liability') {
                                                $total_long_term_liabality += $balance;
                                            }

                                            if(!empty($last_sub)){

                                                for($n=(count($last_sub)-2);$n>=0;$n--){
                                                    $tot_show   =   true;
                                                    $ll         =   0;

                                                    foreach ($sub_list as $sl){
                                                            if($sl==$last_sub[$n]){
                                                                $tot_show   =   false;
                                                            }
                                                            $ll++;
                                                    }

                                                    if($tot_show==true){
                                                        $acc    =   $showed_sub[sha1($last_sub[$n])];
                                                        $tot    =   $showed_sub[sha1($last_sub[$n]."#Total")];
                                                        $spc    =   $showed_sub[sha1($last_sub[$n]."#Space")];
                                                        ?>
                                                        <tr>
                                                            <td><b><?php echo $spc;?>Total <?php echo  $acc; ?></b></td>
                                                            <td><b><?php echo number_format($tot,2);?></b></td>
                                                            <td></td>
                                                        </tr>

                                                        <?php
                                                    }
                                                }
                                            }

                                            if($last_type!=$type){ // If new type then print the name

                                                if(!empty($last_type)){
                                                    ?>
                                                    <tr>
                                                        <td><b><?php echo $last_type_spaces."Total ".$last_type;?></b></td>
                                                        <td><b><?php echo number_format($last_atype_amount,2);?></b></td>
                                                        <td></td>
                                                    </tr>
                                                <?php }
                                                        $last_atype_amount  =   0;
                                            }

                                            if($last_mtype!=$t_data->mainType) {
                                                if (!empty($last_mtype)) {
                                                    ?>
                                                    <tr>
                                                        <td><b>Total <?php echo $last_mtype; ?></b></td>
                                                        <td><b><?php echo number_format($last_mtype_amount, 2); ?></b>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                    <?php
                                                    $last_mtype_amount = 0; //Reset the Amount to 0
                                                    echo $empty_tr;
                                                }
                                            }

                                            if(!empty($last_group)){

                                                if($last_group!=$t_data->typ_group){?>


                                                    <tr style="background: #CCC;">
                                                        <td><b>Total <?php echo $last_group; ?></b></td>
                                                        <td><b><u><?php echo number_format($last_group_am, 2); ?></u></b>
                                                        </td>
                                                        <td></td>
                                                    </tr>

                                                    <?php
                                                    $last_group_am =   0;
                                                    echo $empty_tr;
                                                }

                                            }

                                            $last_group_am +=  $balance;
                                            $last_group     =  $t_data->typ_group;

                                            $spaces.=   $space;
                                        if($last_mtype!=$t_data->mainType){
                                            if(!empty($t_data->mainType)){ //If new Main Type


                                               ?>
                                                    <tr>
                                                        <td><b><?php echo $t_data->mainType;?></b></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>

                                                    <?php
                                                    $last_mtype_amount  =   0; //Reset the Amount to 0
                                                }
                                            }

                                            if($last_type!=$type){ // If new type then print the name
                                                    ?>
                                                <tr>
                                                    <td><b><?php echo $spaces.$type;?></b></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <?php
                                                $last_type_spaces   =   $spaces;
                                                $last_atype_amount  =   0;
                                            }

                                            $last_type          =   $type;
                                            $last_mtype         =   $t_data->mainType; // Set last Main Type as current Main Type

                                            $last_mtype_amount  +=  $balance; // Add to total Last Type Amount

                                            $last_atype_amount  +=  $balance; // Add to total Last Acc Type Amount

                                            $last_sub   =   "";

                                            foreach ($sub_list as $subs) {
                                                $spaces .= $space;
                                                if ($y != ($z - 1)) {
                                                    if (isset($showed_sub[sha1($subs)])) {
                                                        // Ad to the last sub
                                                        $showed_sub[sha1($subs."#Total")] += $balance;
                                                    }
                                                    if (!isset($showed_sub[sha1($subs)])) { // If the account not printed before
                                                        ?>
                                                        <tr>
                                                            <td><b><?php echo $spaces . $subs; ?></b></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <?php
                                                        $showed_sub[sha1($subs)]                = ($subs);
                                                        $showed_sub[sha1($subs."#Total")]   = $balance;
                                                        $showed_sub[sha1($subs."#Space")]   = $spaces;
                                                        //$showed_sub_id++;
                                                    } else if (!in_array(sha1($subs), $styles)) {
                                                        $styles_list .= ".a" . sha1($subs) . "{font-weight:700;}"; //If sub account is then make bold

                                                        $styles[$styles_id] = sha1($subs); //Maintaining styles array to not duplicate
                                                        $styles_id++;
                                                    }


                                                    $y++;

                                                }
                                            }

                                            $last_sub   =   $sub_list; // Keeping last sub list to check whether its available on next time
                                                //Print each rows with spaces
                                            ?>

                                            <tr class="a<?php echo sha1($accName);?>">
                                                <td><?php echo $spaces.$accName;?></td>
                                                <td><?php echo number_format($balance,2);?></td>
                                                <td class="text-blue text-center">
                                                    <form action="<?php echo base_url('Transactionbyacc/submitLedgerReport'); ?>" method="post" target="_blank">
                                                        <input type="hidden" name="view_report" value="view_report" >
                                                        <input type="hidden" name="dates" value="All" >
                                                        <input type="hidden" name="from" value="1900-01-01" >
                                                        <input type="hidden" name="to" value="<?php echo $date; ?>" >
                                                        <input type="hidden" name="filter" value="<?php echo $sub_name; ?>" >
                                                        <button  type="submit" class="btn btn-link fa fa-hand-o-up"></button>
                                                    </form>
                                                </td>
                                            </tr>

                                    <?php
                                            // Add account to showed to not duplicate
                                            $showed_sub[sha1($accName)] =   ($accName);
                                            if(!isset($showed_sub[sha1($accName."#Total")])){
                                                $showed_sub[sha1($accName."#Total")] =   ($balance);
                                                $showed_sub[sha1($accName."#Space")] =   $spaces;
                                            }

                                           // $showed_sub_id++;

                                        }

                                    if(!empty($last_type)){
                                    ?>
                                    <tr>
                                        <td><b><?php echo $last_type_spaces."Total ".$last_type;?></b></td>
                                        <td><b><?php echo number_format($last_atype_amount,2);?></b></td>
                                        <td></td>
                                    </tr>
                                    <?php }

                                        if (!empty($last_mtype)) {
                                            ?>
                                            <tr>
                                                <td><b>Total <?php echo $last_mtype; ?></b></td>
                                                <td><b><?php echo number_format($last_mtype_amount, 2); ?></b>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <?php
                                            $last_mtype_amount = 0; //Reset the Amount to 0
                                            echo $empty_tr;
                                        }

                                    if(!empty($last_group)){

                                        if($last_group_am<>0){?>


                                            <tr style="background: #CCC;">
                                                <td><b>Total <?php echo $last_group; ?></b></td>
                                                <td><b><u><?php echo number_format($last_group_am, 2); ?></u></b>
                                                </td>
                                                <td></td>
                                            </tr>

                                            <?php
                                            $last_group =   0;
                                            echo $empty_tr;
                                        }

                                    }
                                    ?>
                                    </tbody>
                                </table>

                                <?php echo "<style>".$styles_list."</style>";?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="apnel-footer">
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function(){
        $('.balancesheet').DataTable( {
            "filter":   false,
            "paging":   false,
            "ordering": false,
            "info":     false,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excel',
                    title: 'Balance Sheet',
                    exportOptions: {
                        columns: [ 0, 1]
                    }
                },
                {
                    extend: 'pdf',
                    title: 'Balance Sheet',
                    exportOptions: {
                        columns: [ 0, 1]
                    }
                },
                {
                    extend: 'print',
                    title: 'Balance Sheet',
                    exportOptions: {
                        columns: [ 0, 1]
                    }
                }
            ]
        } );
    });
</script>

<div id="print_header" hidden>
    <center><h3>Balance Sheet For <?php echo $date;?></h3></center>
</div>
<script>
    function PrintReport()
    {
        var mywindow = window.open('', 'PRINT', 'height=400,width=600');

        mywindow.document.write('<html><head><title>' + document.title  + '</title>');
        mywindow.document.write('<link href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css');?>" rel="stylesheet" type="text/css" />');
        mywindow.document.write('<style>tr td:last-child{display:none;}tr th:last-child{display:none;}.dt-button{display:none !important;}.balancesheet td:nth-child(2){text-align: right;}</style>');
        mywindow.document.write('</head><body >');
        mywindow.document.write(document.getElementById("print_header").innerHTML);
        mywindow.document.write(document.getElementById("print_view").innerHTML);
        mywindow.document.write("<script>window.onload=function(){window.print();}<\/script><\/body><\/html>");

        mywindow.document.close(); // necessary for IE >= 10
        mywindow.focus(); // necessary for IE >= 10*/



        return true;
    }
</script>