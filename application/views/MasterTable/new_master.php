<style>
    .bg-darkblue{
        background-color:#34495e !important;
        color:white;
    }

    .bg-neworange{
        background-color:#d35400 !important;
        color:white;
    }
    .bg-newgreen{
        background-color:#01b169 !important;
        color:white;
    }
    .bg-newpurple{
        background-color:#8e44ad !important;
        color:white;
    }
    .bg-newpink{
        background-color:#fa6374 !important;
        color:white;
    }
    .bg-newblue1{
        background-color:#6ab1b8 !important;
        color:white;
    }
    .bg-newgray{
        background-color:#5f5e61 !important;
        color:white;
    }

    .wht{

        color:white;
        -webkit-transition: opacity 1s ease-in-out;
        -moz-transition: opacity 1s ease-in-out;
        -ms-transition: opacity 1s ease-in-out;
        -o-transition: opacity 1s ease-in-out;
        transition: opacity 1s ease-in-out;
        border-radius:0px;
    }
    .wht:hover{
        color:white;
    }
    .wht:active{
        color:white;
        opacity:0.7;

    }
    .small-box{
        margin-bottom:30px;
        border-radius: 20px;
    }

    .small-box-footer{
        border-radius: 20px;
    }

</style>

<div class="content-wrapper" style="min-height: 900px;">

    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            Master Files

        </h1>
    </section>

    <section class="content" style="min-height:800px;">


        <!-- NEW MASTER FILE -->
<!-- <br/><br/> -->

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->chartofaccounts==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-green-active">
                <div class="inner">
                    <h3><i class="fa fa-book"></i></h3>
                    <p>Accounts</p>
                </div>
                <div class="icon">
                    <i class="fa fa-book"></i>
                </div>
                <a href="<?php echo base_url('Chatof_account_controll/index'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3 <?php if($this->viewper[0]->sitelist==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-green-active">
                <div class="inner">
                    <h3><i class="fa fa-code-fork"></i></h3>
                    <p>Site</p>
                </div>
                <div class="icon">
                    <i class="fa fa-code-fork"></i>
                </div>
                <a href="<?php echo base_url('Site_list_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>


        <div class="col-lg-3 col-xs-3 hide">
            <!--small box-->
            <div class="small-box bg-green-active">
                <div class="inner">
                    <h3><i class="fa fa-filter"></i></h3>
                    <p>Class</p>
                </div>
                <div class="icon">
                    <i class="fa fa-filter"></i>
                </div>
                <a href="<?php echo base_url('Class_list_control'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->taxcodes==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-green-active">
                <div class="inner">
                    <h3><i class="fa fa-university"></i></h3>
                    <p>Tax Codes</p>
                </div>
                <div class="icon">
                    <i class="fa fa-university"></i>
                </div>
                <a href="<?php echo base_url('Tax_code_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        
        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->customerlist==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-blue-active">
                <div class="inner">
                    <h3><i class="fa fa-user-plus"></i></h3>
                    <p>Customer</p>
                </div>
                <div class="icon">
                    <i class="fa fa-user-plus"></i>
                </div>
                <a href="<?php echo base_url('Customer_list_control'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->customerlist==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-blue-active">
                <div class="inner">
                    <h3><i class="fa fa-users"></i></h3>
                    <p>Vendor</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                </div>
                <a href="<?php echo base_url('Vender_list_control'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->employee==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-blue-active">
                <div class="inner">
                    <h3><i class="fa fa-male"></i></h3>
                    <p>Employee</p>
                </div>
                <div class="icon">
                    <i class="fa fa-male"></i>
                </div>
                <a href="<?php echo base_url('Employee_list_control'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->othernames==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-blue-active">
                <div class="inner">
                    <h3><i class="fa fa-star"></i></h3>
                    <p>Other Names</p>
                </div>
                <div class="icon">
                    <i class="fa fa-star"></i>
                </div>
                <a href="<?php echo base_url('Other_names_controll'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->itemlist==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-teal-active">
                <div class="inner">
                    <h3><i class="fa fa-cube"></i></h3>
                    <p>Items</p>
                </div>
                <div class="icon">
                    <i class="fa fa-cube"></i>
                </div>
                <a href="<?php echo base_url('Item_list_controll'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>


        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->unitlist==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-teal-active">
                <div class="inner">
                    <h3><i class="fa fa-unsorted"></i></h3>
                    <p>Unit list</p>
                </div>
                <div class="icon">
                    <i class="fa fa-unsorted"></i>
                </div>
                <a href="<?php echo base_url('Unit_list_controll'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>


        <div class="col-lg-3 col-xs-3 hide">
            <!--small box-->
            <div class="small-box bg-teal-active">
                <div class="inner">
                    <h3><i class="fa fa-tag"></i></h3>
                    <p>Item Category</p>
                </div>
                <div class="icon">
                    <i class="fa fa-tag"></i>
                </div>
                <a href="<?php echo base_url('Item_cat_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
        

        <div class="col-lg-3 col-xs-3 hide">
            <!--small box-->
            <div class="small-box bg-teal-active">
                <div class="inner">
                    <h3><i class="fa fa-cubes"></i></h3>
                    <p>Group Items</p>
                </div>
                <div class="icon">
                    <i class="fa fa-cubes"></i>
                </div>
                <a href="<?php echo base_url('Group_item_list_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
        


        
        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->employee==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-red-active">
                <div class="inner">
                    <h3><i class="fa fa-gavel"></i></h3>
                    <p>Payment Terms</p>
                </div>
                <div class="icon">
                    <i class="fa fa-gavel"></i>
                </div>
                <a href="<?php echo base_url('Payment_terms_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->employee==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-red-active">
                <div class="inner">
                    <h3><i class="fa fa-file-text-o"></i></h3>
                    <p>Payment Type</p>
                </div>
                <div class="icon">
                    <i class="fa fa-file-text-o"></i>
                </div>
                <a href="<?php echo base_url('Payment_types_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->employee==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-red-active">
                <div class="inner">
                    <h3><i class="fa fa-file-text-o"></i></h3>
                    <p>Payment Method</p>
                </div>
                <div class="icon">
                    <i class="fa fa-file-text-o"></i>
                </div>
                <a href="<?php echo base_url('Payment_method_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3 hide">
            <!--small box-->
            <div class="small-box bg-red-active">
                <div class="inner">
                    <h3><i class="fa fa-credit-card"></i></h3>
                    <p>Cheque Books</p>
                </div>
                <div class="icon">
                    <i class="fa fa-credit-card"></i>
                </div>
                <a href="<?php echo base_url('Cheque_books_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3  <?php if($this->viewper[0]->replist==1){}else{echo 'hide';} ?>">
            <!--small box-->
            <div class="small-box bg-orange-active">
                <div class="inner">
                    <h3><i class="fa fa-user"></i></h3>
                    <p>Rep List</p>
                </div>
                <div class="icon">
                    <i class="fa fa-user"></i>
                </div>
                <a href="<?php echo base_url('Rep_list_control'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3">
            <!--small box-->
            <div class="small-box bg-orange-active">
                <div class="inner">
                    <h3><i class="fa fa-user"></i></h3>
                    <p>Sub Units</p>
                </div>
                <div class="icon">
                    <i class="fa fa-user"></i>
                </div>
                <a href="<?php echo base_url('Unit_sub_con'); ?>" class="small-box-footer">Click Here <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-3 hide">
            <!--small box-->
            <div class="small-box bg-teal-active">
                <div class="inner">
                    <h3><i class="fa fa-money"></i></h3>
                    <p>Currency</p>
                </div>
                <div class="icon">
                    <i class="fa fa-money"></i>
                </div>
                <a href="<?php echo base_url('Currency_list_control'); ?>" class="small-box-footer">Click Here <i
                        class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>



        <a href="<?php echo base_url(); ?>Currency_list_control" <?php if($this->viewper[0]->vendorlist==1){}else{echo 'class="hide"';} ?>/><div  class="col-lg-3 hide" style="padding-right:5px;padding-left:5px;">
            <div style="font-size:42px;padding:0px" class="panel btn bg-newgreen wht col-sm-12 ">
                <div style="background-color: rgba(0, 0, 0, 0.1);width:70px; padding: 5px;" class="col-sm-4 ">
                    <i class="fa fa-money"></i>
                </div>
                <div style="padding-top: 12px; text-align: left;" class="col-sm-8 pull-right">
                    <h4 style="font-size: 20px;">Currency</h4>
                </div>

            </div>
        </div></a>

        
    </section>


</div>