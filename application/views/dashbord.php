<!-- Content Wrapper. Contains page content -->
<style>
    .boxdash {
        color: white;
        background-color: #5677fc;
        width: 24%;
        height: 200px;
        padding: 10px;
        display: inline-block;
        margin-top: 10px;
    }

    .boxdash:hover {
        cursor: pointer;
    }

    .boxdash h3 {
        color: white;
        font-weight: 200;
    }

    /* entire container, keeps perspective */
    .flip-container {
        perspective: 1000px;
    }

    /* flip the pane when hovered */
    .flip-container:hover .flipper,
    .flip-container.hover .flipper {
        transform: rotateY(180deg);
        cursor: pointer;
    }

    .flip-container,
    .front,
    .back {}

    /* flip speed goes here */
    .flipper {
        transition: 0.6s;
        transform-style: preserve-3d;

    }

    /* hide back of pane during swap */
    .front {
        backface-visibility: hidden;

        top: 0;
        bottom: 0;
        margin: auto;
        position: absolute;
        left: 0;
        right: 0;

    }

    /* front pane, placed above back */
    .front {
        z-index: 2;
        /* for firefox 31 */
        transform: rotateY(0deg);
    }

    /* back, initially hidden pane */
    .back {
        backface-visibility: hidden;
        color: white;
        font-weight: 200;
        height: 160px;
        overflow: hidden;
        transform: rotateY(180deg);
    }

    .back p {
        font-size: 16px;
        font-weight: 300;
        position: relative;
        top: 40px;
    }

    @media screen and (max-width: 768px) {
        .card i {

            font-size: 100px !important;
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .card h3 {
            font-size: 1.4em !important;
        }
    }

    .card {
        background: #000;
        padding: 10px;
        height: 185px;
        color: #FFF;
        font-weight: 200;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
        transition: all 0.3s cubic-bezier(.25, .8, .25, 1);
    }

    .col-sm-4 {
        padding: 5px;
    }

    .card h3 {
        font-weight: 300 !important;
        font-size: 2vw;
    }

    .card:hover {
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22);
        cursor: pointer;
    }

    .card i {
        font-size: 7vw;
        color: rgba(255, 255, 255, 0.8);
    }

    .moon-purple {
        background: #4e54c8;
        /* fallback for old browsers */
        background: -webkit-linear-gradient(to right, #8f94fb, #4e54c8);
        /* Chrome 10-25, Safari 5.1-6 */
        background: linear-gradient(to right, #8f94fb, #4e54c8);
        /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    }

    .dark-blue {
        background: #0f0c29;
        /* fallback for old browsers */
        background: -webkit-linear-gradient(to right, #24243e, #302b63, #0f0c29);
        /* Chrome 10-25, Safari 5.1-6 */
        background: linear-gradient(to right, #24243e, #302b63, #0f0c29);
        /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    }

    .light-blue {
        background: #373B44;
        /* fallback for old browsers */
        background: -webkit-linear-gradient(to right, #4286f4, #373B44);
        /* Chrome 10-25, Safari 5.1-6 */
        background: linear-gradient(to right, #4286f4, #373B44);
        /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    }

    .royal {
        background: #141E30;
        /* fallback for old browsers */
        background: -webkit-linear-gradient(to right, #243B55, #141E30);
        /* Chrome 10-25, Safari 5.1-6 */
        background: linear-gradient(to right, #243B55, #141E30);
        /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    }

    .bg-lime-new {
        background-color: #68ae00;
    }

    .bg-red-new {
        background-color: #D6523C;
    }

    .bg-blue-new {
        background-color: #2C82C9;
    }

    .bg-green-new {
        background-color: #27AE60;
    }

    .box.box-solid {
        margin-bottom: 7px;
    }

    .nav-stacked li a {
        padding-top: 5px;
    }
</style>


<div class="content-wrapper" style="background: rgb(94, 96, 96) none repeat scroll 0% 0%">

    <!-- Content Header (Page header) -->


    <!-- Main content -->
    <section class="content" style="min-height:800px;">



        <div class="col-sm-7 no-padding">

            <div class="box box-solid" style="padding:0 5px 5px 5px">
                <div class="box-header with-border">
                    <h3 class="box-title">Home Page</h3>

                    <div class="box-tools">
                        <!-- <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i> -->
                        </button>
                    </div>
                </div>
                <div class="box-body no-padding" style="">
                    <!--
                    <div class="col-sm-12">
                        <h1 style="font-weight: 200;">
                            Welcome <?php /*echo htmlentities($_SESSION['session_user_data']['userName']);*/ ?>!
                        </h1>
                    </div>-->

                    <a href="<?php echo base_url(); ?>Home/Dashboard">
                        <div class="col-sm-4">
                            <div class="card" style="background: #5677fc">
                                <i class="fa fa-dashboard"></i>
                                <h3>Dashboard</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Chatof_account_controll">
                        <div class="col-sm-4">
                            <div class="card" style="background: #E6567A;">
                                <i class="fa fa-sitemap"></i>
                                <h3>Account Center</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url("Approval_center"); ?>">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#009900;">
                                <i class="fa fa-thumbs-up"></i>
                                <h3>Approval Center</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Customer_center_con">
                        <div class="col-sm-4">
                            <div class="card" style="background: #48569E;">
                                <i class="fa fa-user-plus"></i>
                                <h3>Customer Center</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Vendor_center_con">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#00587A;">
                                <i class="fa fa-users"></i>
                                <h3>Vendor Center</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Employee_list_control">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#7574A7;">
                                <i class="fa fa-user"></i>
                                <h3>Employee Center</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Home/Purchasing">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#249991;">
                                <i class="fa fa-shopping-cart"></i>
                                <h3>Purchasing</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Home/Sales">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#68ae00;">
                                <i class="fa fa-tags"></i>
                                <h3>Sales</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Home/Expenses">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#D6523C;">
                                <i class="fa fa-credit-card"></i>
                                <h3>Expenses</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Home/Bank">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#2C82C9;">
                                <i class="fa fa-bank"></i>
                                <h3>Bank</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Home/Inventory">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#EB9532;">
                                <i class="fa fa-truck"></i>
                                <h3>Inventory</h3>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo base_url(); ?>Home/Accounting">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#393832;">
                                <i class="fa fa-pie-chart"></i>
                                <h3>Reports</h3>
                            </div>
                        </div>
                    </a>

                    <!-- <a href="<?php //echo base_url(); 
                                    ?>Opening_balance_con">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#27AE60;">
                                <i class="fa fa-share"></i>
                                <h3>Opening Balance</h3>
                            </div>
                        </div>
                    </a> -->

                    <!-- <a href="#">
                        <div class="col-sm-4">
                            <div class="card" style="background-color:#7574A7;">
                                <i class="fa fa-cogs"></i>
                                <h3>Preferences</h3>
                            </div>
                        </div>
                    </a> -->
                </div>
            </div>
        </div>

        <div class="col-sm-5">
            <div class="box box-solid hide">
                <div class="box-header with-border">
                    <h3 class="box-title">Financial Reports</h3>

                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body no-padding" style="">

                </div>
            </div>

            <div class="box box-solid hide" style="margin-bottom: 10px;">
                <div class="box-header with-border">
                    <h3 class="box-title">Accounts Reports</h3>

                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body no-padding" style="">
                    <ul class="nav nav-pills nav-stacked">
                        <li><a href="<?php echo base_url('Report_controller/profitAndLostReport'); ?>"><i class="fa fa fa-line-chart"></i> Profit & Lost Report</a></li>
                        <li><a href="<?php echo base_url('Report/balanceSheetReport'); ?>"><i class="fa fa fa-book"></i> Balance Sheet</a></li>
                        <li><a href="<?php echo base_url('Report/journalReport'); ?>"><i class="fa fa fa-tasks "></i> Journal</a></li>
                        <li><a href="<?php echo base_url('Report/ledgerReport'); ?>"><i class="fa fa fa-bar-chart"></i> General Ledger</a></li>
                    </ul>
                </div>
            </div>

            <div class="box box-solid" style="margin-bottom: 10px;">
                <div class="box-header with-border">
                    <h3 class="box-title">Customer Reports</h3>

                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body no-padding" style="">
                    <ul class="nav nav-pills nav-stacked">
                        <li><a href="<?php echo base_url('Customer_reports/customerBalanceSummary'); ?>"><i class="fa fa fa-user"></i> Customer Balance Summary</a></li>
                        <li><a href="<?php echo base_url('Customer_reports/customerBalanceDetails'); ?>"><i class="fa fa fa-users"></i> Customer Balance Details</a></li>
                        <li><a href="<?php echo base_url('Customer_reports/aging_summary'); ?>"><i class="fa fa-file-text "></i> Customer Aging Summary</a></li>
                        <li><a href="<?php echo base_url('Customer_reports/aging_details'); ?>"><i class="fa fa-file-text-o"></i> Customer Aging Details</a></li>

                    </ul>
                </div>
            </div>

            <div class="box box-solid" style="margin-bottom: 13px;">
                <div class="box-header with-border">
                    <h3 class="box-title">Vendor Reports</h3>

                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body no-padding" style="">
                    <ul class="nav nav-pills nav-stacked">
                        <li><a href="<?php echo base_url('Vendor_reports/venderBalanceSummary'); ?>"><i class="fa fa fa-user"></i> Vendor Balance Summary</a></li>
                        <li><a href="<?php echo base_url('Vendor_reports/venderBalanceDetails'); ?>"><i class="fa fa fa-users"></i> Vendor Balance Details</a></li>
                        <li><a href="<?php echo base_url('Vendor_reports/aging_summary'); ?>"><i class="fa fa-file-text "></i> Vendor Aging Summary</a></li>
                        <li><a href="<?php echo base_url('Vendor_reports/aging_details'); ?>"><i class="fa fa-file-text-o"></i> Vendor Aging Details</a></li>

                    </ul>
                </div>
            </div>

            <div class="box box-solid">
                <div class="box-header with-border">
                    <h3 class="box-title">Stock Reports</h3>

                    <div class="box-tools">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body no-padding" style="">
                    <ul class="nav nav-pills nav-stacked">
                        <li><a href="<?php echo base_url('Reports_con_8'); ?>"><i class="fa fa fa-file-text"></i> Stock Valuation Summary</a></li>
                        <li><a href="<?php echo base_url('Reports_con_9'); ?>"><i class="fa fa fa-file-text-o"></i> Stock Valuation Details</a></li>
                        <li><a href="<?php echo base_url('Reports_con_10'); ?>"><i class="fa fa fa-file-text-o"></i> Stock By Site Summery
                            </a></li>
                        <li><a href="<?php echo base_url('Reports_con_11'); ?>"><i class="fa fa fa-file-text-o"></i> Stock By Site Detail
                            </a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div style="clear: both"></div>

    </section><!-- /.content -->
    <!-- /.content-wrapper -->


</div><!-- ./wrapper -->



<div id="approveModall" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Error</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: left;">
                <p>You donot have permission for this module.</p>
            </div>
            <div class="modal-footer">
                <center>&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">Close</button></center>
            </div>
        </div>

    </div>
</div>